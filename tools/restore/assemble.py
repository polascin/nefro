"""Rebuild the complete file tree from a snapshot made with backup_snapshot.php --git-dir."""

import argparse
import hashlib
import json
import os
from pathlib import Path, PurePosixPath
import re
import subprocess
import sys
import tarfile

ENTRY = re.compile(r"([0-9a-f]{40})\t(\d+)\t(0[0-7]{3})\t(\d+)\t([^\x00-\x1f\x7f]+)")


def verify_checksums(snapshot):
    sums = {}
    for line in (snapshot / "SHA256SUMS").read_text(encoding="utf-8").splitlines():
        value, name = line.split("  ", 1)
        if PurePosixPath(name).name != name:
            raise RuntimeError("Unexpected path in SHA256SUMS.")
        # No hashlib.file_digest: the hosting server has Python 3.10.
        checksum = hashlib.sha256()
        with (snapshot / name).open("rb") as stream:
            while chunk := stream.read(1024 * 1024):
                checksum.update(chunk)
        if checksum.hexdigest() != value:
            raise RuntimeError(f"Checksum mismatch: {name}")
        sums[name] = value
    return sums


def read_entries(path):
    entries = []
    seen = set()
    for line in path.read_bytes().decode("utf-8", "surrogateescape").split("\n")[:-1]:
        match = ENTRY.fullmatch(line)
        name = match[5] if match else ""
        pure = PurePosixPath(name)
        if not match or pure.is_absolute() or ".." in pure.parts or pure.as_posix() != name or name in seen:
            raise RuntimeError("Invalid, unsafe or duplicate entry in git-files.tsv.")
        seen.add(name)
        entries.append((match[1], int(match[2]), int(match[3], 8), int(match[4]), name))
    return entries


def restore_from_git(git_dir, entries, destination):
    process = subprocess.Popen(
        ["git", f"--git-dir={git_dir}", "cat-file", "--batch"], stdin=subprocess.PIPE, stdout=subprocess.PIPE)
    try:
        for oid, size, mode, mtime, name in entries:
            process.stdin.write(oid.encode() + b"\n")
            process.stdin.flush()
            if process.stdout.readline() != f"{oid} blob {size}\n".encode():
                raise RuntimeError(f"Git object is missing or differs: {name}")
            data = process.stdout.read(size)
            process.stdout.read(1)
            if len(data) != size or hashlib.sha1(b"blob %d\0" % size + data).hexdigest() != oid:
                raise RuntimeError(f"Git object is corrupt: {name}")
            target = destination / name
            if not target.parent.resolve().is_relative_to(destination):
                raise RuntimeError(f"Path leaves the destination: {name}")
            target.parent.mkdir(parents=True, exist_ok=True)
            with target.open("xb") as stream:
                stream.write(data)
            target.chmod(mode)
            os.utime(target, (mtime, mtime))
    finally:
        process.stdin.close()
        process.stdout.close()
        process.wait()


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--snapshot", type=Path, required=True, help="Directory private/backups/<UTC>/ (read only).")
    parser.add_argument("--git-dir", type=Path, help="Any clone containing the commit named in manifest.json.")
    parser.add_argument("--dest", type=Path, required=True, help="New directory for the restored files.")
    args = parser.parse_args()
    snapshot = args.snapshot.resolve(strict=True)
    manifest = json.loads((snapshot / "manifest.json").read_text(encoding="utf-8"))
    if manifest.get("result") != "complete":
        raise RuntimeError("The snapshot is not complete.")
    sums = verify_checksums(snapshot)
    source = manifest.get("git")
    if "files.tar" not in sums or (source and "git-files.tsv" not in sums):
        raise RuntimeError("SHA256SUMS does not cover the whole snapshot.")
    entries = read_entries(snapshot / "git-files.tsv") if source else []
    if source and len(entries) != source["count"]:
        raise RuntimeError("git-files.tsv does not match the manifest.")
    if entries and not args.git_dir:
        raise RuntimeError(f"This snapshot needs --git-dir with commit {source['commit']}.")
    args.dest.mkdir(parents=True)
    destination = args.dest.resolve()
    with tarfile.open(snapshot / "files.tar") as archive:
        archive.extractall(destination, filter="data")
    if entries:
        restore_from_git(args.git_dir, entries, destination)
    print(f"Restored: {len(entries)} files from git, the rest from files.tar -> {destination}")


if __name__ == "__main__":
    try:
        main()
    except (RuntimeError, OSError, ValueError, KeyError, tarfile.TarError) as error:
        sys.exit(f"FAIL: {error}")
