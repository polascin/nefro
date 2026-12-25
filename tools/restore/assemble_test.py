"""Offline checks of assemble.py with a synthetic snapshot and repository (git required)."""

import hashlib
import io
import json
from pathlib import Path
import subprocess
import sys
import tarfile
import tempfile

TOOL = Path(__file__).with_name("assemble.py")


def git(repo, *arguments, data=None):
    return subprocess.run(["git", f"--git-dir={repo}", *arguments], input=data, check=True, capture_output=True).stdout


def write_snapshot(root, entries, result="complete"):
    root.mkdir()
    with tarfile.open(root / "files.tar", "w") as archive:
        info = tarfile.TarInfo("pdf/mimo gitu.pdf")
        info.size = 4
        archive.addfile(info, io.BytesIO(b"novy"))
    (root / "git-files.tsv").write_text("".join("\t".join(e) + "\n" for e in entries), encoding="utf-8")
    sums = [f"{hashlib.sha256((root / n).read_bytes()).hexdigest()}  {n}\n" for n in ("files.tar", "git-files.tsv")]
    (root / "SHA256SUMS").write_text("".join(sums))
    (root / "manifest.json").write_text(json.dumps({"result": result, "git": {"commit": "x", "count": len(entries)}}))


def assemble(snapshot, repo, destination):
    return subprocess.run([sys.executable, str(TOOL), "--snapshot", str(snapshot), "--git-dir", str(repo),
                           "--dest", str(destination)], capture_output=True, text=True)


with tempfile.TemporaryDirectory() as temporary:
    base = Path(temporary)
    repo = base / "repo.git"
    git(repo, "init", "-q", "--bare")
    content = "obsah\r\n\0".encode()
    oid = git(repo, "hash-object", "-w", "--stdin", data=content).decode().strip()
    good = (oid, str(len(content)), "0644", "1700000000", "img/obrázok 1.png")

    write_snapshot(base / "good", [good])
    outcome = assemble(base / "good", repo, base / "out")
    assert outcome.returncode == 0, outcome.stderr
    restored = base / "out/img/obrázok 1.png"
    assert restored.read_bytes() == content and int(restored.stat().st_mtime) == 1700000000
    assert (base / "out/pdf/mimo gitu.pdf").read_bytes() == b"novy"
    assert assemble(base / "good", repo, base / "out").returncode != 0, "An existing destination must be refused."

    cases = {
        "missing": [("0" * 40, *good[1:])],
        "traversal": [(*good[:4], "../mimo.png")],
        "absolute": [(*good[:4], "/tmp/mimo.png")],
        "duplicate": [good, good],
        "collision": [(*good[:4], "pdf/mimo gitu.pdf")],
    }
    for name, entries in cases.items():
        write_snapshot(base / name, entries)
        assert assemble(base / name, repo, base / f"out-{name}").returncode != 0, name
    write_snapshot(base / "incomplete", [good], result="incomplete")
    assert assemble(base / "incomplete", repo, base / "out-incomplete").returncode != 0
    write_snapshot(base / "tampered", [good])
    (base / "tampered/files.tar").write_bytes(b"x")
    assert assemble(base / "tampered", repo, base / "out-tampered").returncode != 0
    assert not (base / "mimo.png").exists()

print("Snapshot assembly: restore and 8 rejection cases PASS")
