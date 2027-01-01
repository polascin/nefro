<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať popularizačný článok');
}
require_once __DIR__ . '/db_config.php';
require_once __DIR__ . '/article_publisher.php';

/** @var PDO $pdo */
$articles = [[
    'title' => 'Ako si overiť zdravotné rady z internetu a odpovede umelej inteligencie',
    'slug' => 'ako-overit-zdravotne-rady-umelej-inteligencie',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'V dialyzačnom stredisku vám odporučili piť menej, na internete čítate opak. Ako zistíte, ktorá rada sa vás týka a čo si treba overiť u lekára?',
    'content' => <<<'HTML'
<p>„V dialyzačnom stredisku mi povedali, aby som pil menej. Na internete som sa dočítal, že obličkám prospieva, keď človek veľa pije. Čím sa mám riadiť?“</p>
<p>Skúsme sa pri tejto otázke na chvíľu pristaviť. Článok na internete možno písal lekár. Možno ho aj nedávno aktualizoval. Ak však písal pre zdravých ľudí, jeho rada vám pri liečbe dialýzou nemusí pomôcť. Pri čítaní zdravotných informácií sa preto oplatí zistiť dve veci. <strong>Odkiaľ autor čerpal a pre koho jeho rada platí?</strong></p>
<figure><img src="img/ako-overit-zdravotne-rady-umelej-inteligencie.webp" alt="Pacient ukazuje lekárovi v ambulancii informáciu na obrazovke telefónu." loading="lazy" decoding="async"></figure>
<h2>Čo o vás nevie telefón</h2>
<p>Predstavte si dvoch ľudí, ktorí chodia na hemodialýzu. Jeden z nich ešte močí, druhý už takmer vôbec. Obaja sa v telefóne opýtajú umelej inteligencie, koľko môžu denne vypiť. Ak napíšu len „chodím na dialýzu“, v otázke bude chýbať údaj, ktorý môže podstatne zmeniť odpoveď.</p>
<p>Pri určovaní množstva tekutín záleží aj na tom, koľko moču ešte vylúčite a ako sa vám mení hmotnosť medzi dialýzami. Do denného príjmu tekutín sa ráta aj polievka či ľad, ktorý si dávate do úst, keď ste smädní. V dialyzačnom stredisku sa preto môžete opýtať aj celkom prakticky. „Keď si dám na obed polievku, ako ju mám započítať do množstva tekutín, na ktorom sme sa dohodli?“ [1]</p>
<p>Ak vám internetový poradca navrhne iné množstvo tekutín, ako ste si dohodli v stredisku, <strong>nemeňte pitný režim podľa tejto odpovede</strong>. Ukážte ju sestre alebo lekárovi. Ak sa vám v poslednom čase zmenilo množstvo moču alebo vás trápi smäd, povedzte im aj to. Práve táto informácia môže byť pre ďalší rozhovor dôležitejšia než číslo na obrazovke.</p>
<h2>Na čo sa dá využiť umelá inteligencia</h2>
<p>Program, s ktorým si píšete a ktorý vám odpovedá na otázky, sa často nazýva chatbot. Rozhovor s ním môže byť užitočný napríklad večer po návrate z ambulancie, keď si znovu čítate lekársku správu. Pri vyšetrení ste lekárovi rozumeli, doma si už pri niektorom výraze nie ste istí, čo znamená.</p>
<p>Ak v správe čítate „reziduálna diuréza“, môžete sa opýtať, čo tieto slová znamenajú. Jednoducho povedané, ide o množstvo moču, ktoré vaše obličky ešte tvoria. Na vysvetlenie výrazu stačia tie dve slová. Celú správu do rozhovoru vkladať nemusíte.</p>
<p>Chatbotu môžete napísať napríklad toto.</p>
<blockquote><p>„Vysvetli mi bežnými slovami, čo je reziduálna diuréza. Prečo sa na ňu pýtajú pri dialýze? Pomôž mi pripraviť otázky pre lekára. Množstvo tekutín mi neurčuj.“</p></blockquote>
<p>Užitočným výsledkom môže byť aj otázka, ktorá vám predtým nenapadla. Napríklad či máte doma merať množstvo moču, ako dlho a kam si ho máte zapisovať. Takto si môžete na najbližšiu dialýzu pripraviť krátky zoznam toho, čo si chcete ujasniť.</p>
<h2>Prečo nemusí stačiť ani správna odpoveď</h2>
<p>Keď skúšajú umelú inteligenciu lekári, môžu jej predložiť starostlivo pripravený opis ťažkostí. Človek, ktorému je zle, nevie vždy odhadnúť, čo všetko má spomenúť. Niektorú okolnosť pokladá za nepodstatnú. Inú opíše celkom inými slovami, než by použil lekár. A keď dostane viacero možných vysvetlení, musí sa v nich ešte vyznať.</p>
<p>Vo Veľkej Británii skúmali, ako sa v takej situácii rozhodujú ľudia. Do výskumu sa zapojilo <strong>1 298 dospelých</strong>. Vedci pripravili desať modelových situácií so zdravotnými ťažkosťami. Účastníkov náhodne rozdelili do skupín. Niektorým pri riešení pomáhal jeden z troch chatbotov, ostatní si mohli vybrať zdroj informácií sami. [2, 3]</p>
<p>Úlohou bolo okrem iného posúdiť, ako súrne potrebuje opísaný človek pomoc. Pri niektorých ťažkostiach stačilo ostať doma, pri iných bolo potrebné privolať záchrannú službu. Medzi týmito krajnými možnosťami boli aj ďalšie stupne naliehavosti. <strong>Ľudia s pomocou chatbotov neposúdili naliehavosť ťažkostí presnejšie</strong> ako tí, ktorí si zdroj vybrali sami. Menej často uviedli aspoň jednu z možných príčin ťažkostí, ktoré podľa lekárov prichádzali do úvahy. [2]</p>
<p>Účastníci riešili vymyslené situácie v angličtine. Výskumníci nesledovali, ako sa darilo skutočným pacientom po liečbe. Výsledok preto nehovorí, ako často sa dnešný chatbot pomýli pri otázke v slovenčine. Ukazuje však, prečo pri hodnotení takéhoto programu záleží aj na tom, ako sa podľa jeho odpovede dokáže rozhodnúť človek. [2]</p>
<h2>Keď odpoveď obsahuje odkaz na vedeckú prácu</h2>
<p>V ďalšej štúdii nefrológovia kontrolovali odpovede chatbotov na otázky o stravovaní a životospráve pri chronickej chorobe obličiek. Mnohé odpovede boli správne. Našli však aj zavádzajúce tvrdenia a odkazy, ktoré s otázkou priamo nesúviseli. Hodnotili verzie programov z roku 2023. Odvtedy sa zmenili, no spôsob, ako si odkaz preveriť, môžete použiť aj dnes. [4]</p>
<p>Predstavte si, že odpoveď o pitnom režime odkazuje na stránku nemocnice. Po otvorení odkazu zistíte, že ide o poučenie pre ľudí, ktorí už mali obličkový kameň a chcú predísť ďalšiemu. Stránka môže byť dôveryhodná. Na vašu otázku o množstve tekutín pri hemodialýze však neodpovedá.</p>
<p>Na prvé overenie nemusíte vedieť čítať vedecké štúdie. Pri článku, videu aj správe, ktorú vám preposlal blízky človek, si skúste všimnúť niekoľko vecí. [5]</p>
<ul>
<li><strong>Kto za informáciou stojí?</strong> Dá sa zistiť meno autora, jeho odbornosť alebo názov pracoviska, ktoré za text zodpovedá? Ak stránka zároveň predáva prípravok, o ktorom píše, vyhľadajte si aj nezávislý zdroj.</li>
<li><strong>Kedy text naposledy skontrolovali?</strong> Dnešný dátum pri príspevku na sociálnej sieti môže znamenať iba to, že niekto dnes zdieľal starší článok.</li>
<li><strong>Čo sa v pôvodnom texte skutočne píše?</strong> Otvorte odkaz a skúste nájsť vetu, o ktorú sa rada opiera. Všimnite si aj slová ako „u niektorých pacientov“ alebo „po dohode s lekárom“. V krátkom zhrnutí sa ľahko stratia.</li>
<li><strong>Koho sa rada týka?</strong> Hľadajte, či autor píše o ľuďoch s vaším ochorením a rovnakým spôsobom liečby. Ak to neviete zistiť, pokojne si túto otázku poznačte na kontrolu.</li>
</ul>
<h2>Čo si nechať pre seba a čo ukázať lekárovi</h2>
<p>Do verejne dostupného chatbota neposielajte fotografiu celej lekárskej správy s menom, rodným číslom, adresou či čiarovým kódom. Aj po zakrytí mena môžu v texte zostať údaje, podľa ktorých vás možno spoznať. Pri všeobecnej otázke o zdraví osobné údaje vynechajte. Svetová zdravotnícka organizácia upozorňuje pri používaní umelej inteligencie v zdravotníctve aj na riziká pre súkromie a na to, že odpovede môžu byť nepresné alebo neúplné. [6]</p>
<p><strong>Pri náhlom vážnom zhoršení zdravotného stavu nečakajte na odpoveď chatbota.</strong> Pri ohrození života volajte na Slovensku tiesňovú linku 155. [7]</p>
<p>Ak vás zneistila rada o lieku, nemeňte si podľa nej dávku ani liek svojvoľne nevysadzujte. Obráťte sa na lekára, ktorý vám ho predpísal. [8] Pri rozhovore pomôže, keď mu ukážete aj presné znenie otázky, ktorú ste položili, a odpoveď, ktorú ste dostali. Niekedy až z otázky vyplynie, čo program o vašej liečbe nevedel.</p>
<p>Na začiatku sme sa pýtali, čo urobiť s dvoma protichodnými radami o pití. V ambulancii sa môžete opýtať aj takto.</p>
<blockquote><p>„Toto som si prečítal. Vzťahuje sa to aj na mňa, keď chodím na dialýzu? A podľa čoho spoznáme, že množstvo tekutín, na ktorom sme sa dohodli, treba zmeniť?“</p></blockquote>
<p>Ak vás zaujíma, prečo priechodná fistula ešte nemusí byť použiteľná na dialýzu a ako sa kontrolujú údaje vo vedeckých prácach, viac sa dočítate v odbornom článku <a href="article.php?slug=doveryhodnost-udajov-nefrologia-umela-inteligencia">Dôveryhodnosť vedeckých údajov v nefrológii</a>.</p>
<h2>Zdroje</h2>
<ol>
<li><small><em><a href="https://www.kidney.org/news-stories/water-water-everywhere-and-not-drop-to-drink" target="_blank" rel="noopener noreferrer">Wilkens K. Expert Tips on Managing Thirst and Fluid Intake on Dialysis.</a> National Kidney Foundation, 10. 10. 2017.</em></small></li>
<li><small><em>Bean AM, Payne RE, Parsons G, Kirk HR, Ciro J, Mosquera-Gómez R, Hincapié M S, Ekanayaka AS, Tarassenko L, Rocher L, Mahdi A. Reliability of LLMs as medical assistants for the general public: a randomized preregistered study. Nature Medicine. 2026, 32(2), 609-615. <a href="https://doi.org/10.1038/s41591-025-04074-y" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41591-025-04074-y</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41663592/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nature.com/articles/s41591-025-04074-y" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Bean AM, Payne RE, Parsons G, Kirk HR, Ciro J, Mosquera-Gómez R, Hincapié M S, Ekanayaka AS, Tarassenko L, Rocher L, Mahdi A. Publisher Correction: Reliability of LLMs as medical assistants for the general public: a randomized preregistered study. Nature Medicine. 2026, 32(5), 1937. <a href="https://doi.org/10.1038/s41591-026-04404-8" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41591-026-04404-8</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41998345/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nature.com/articles/s41591-026-04404-8" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Acharya PC, Alba R, Krisanapan P, Acharya CM, Suppadungsuk S, Csongradi E, Mao MA, Craici IM, Miao J, Thongprayoon C, Cheungpasitporn W. AI-Driven Patient Education in Chronic Kidney Disease: Evaluating Chatbot Responses against Clinical Guidelines. Diseases. 2024, 12(8), 185. <a href="https://doi.org/10.3390/diseases12080185" target="_blank" rel="noopener noreferrer">DOI 10.3390/diseases12080185</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39195184/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.mdpi.com/2079-9721/12/8/185" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em><a href="https://medlineplus.gov/evaluatinghealthinformation.html" target="_blank" rel="noopener noreferrer">National Library of Medicine. Evaluating Health Information.</a> MedlinePlus.</em></small></li>
<li><small><em><a href="https://www.who.int/news/item/18-01-2024-who-releases-ai-ethics-and-governance-guidance-for-large-multi-modal-models" target="_blank" rel="noopener noreferrer">World Health Organization. WHO releases AI ethics and governance guidance for large multi-modal models.</a> 18. 1. 2024.</em></small></li>
<li><small><em><a href="https://155.sk/kontakty/" target="_blank" rel="noopener noreferrer">Operačné stredisko záchrannej zdravotnej služby Slovenskej republiky. Kontakty.</a></em></small></li>
<li><small><em><a href="https://medlineplus.gov/ency/patientinstructions/000616.htm" target="_blank" rel="noopener noreferrer">When you feel like changing your medicine.</a> MedlinePlus Medical Encyclopedia. Aktualizoval Frank D. Brodkey. Recenzovali David C. Dugdale, Brenda Conaway a redakcia A.D.A.M.</em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'popularne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_ako-overit-zdravotne-rady-umelej-inteligencie_article',
]);
echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) . PHP_EOL;
exit(empty($result['errors']) && $result['queued'] === 0 ? 0 : 1);
