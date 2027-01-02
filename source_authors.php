<?php

declare(strict_types=1);

// Ochrana pred priamym prístupom k súboru
if (basename($_SERVER['PHP_SELF']) === basename(__FILE__)) {
    header("HTTP/1.1 403 Forbidden");
    exit("Prístup odmietnutý.");
}

/**
 * Zoznam pôvodných autorov zdrojového článku pre každý článok (podľa slugu).
 * Mená sú vyťažené z odkazu „Zdroj:" cez otvorené bibliografické API
 * (Crossref/PubMed/eutils), z verejných tlačových správ a z bylinu na
 * verejne prístupnej stránke zdroja (napr. Medscape Reference) — nikdy
 * nie obchádzaním paywallu. Doplnkový zdroj identít pre widget „Zúčastnení autori"
 * a filter ?autor= (pozri articleAuthorIdentities() v db_config.php).
 *
 * LEN pre články, ktoré sú spracovaním JEDNÉHO konkrétneho zdrojového článku —
 * uvádzaj jeho pôvodných autorov. NEUVÁDZAJ autorov štúdií/odporúčaní len
 * citovaných v pôvodnom (originálnom) článku; pôvodný text bez konkrétneho
 * zdroja ostáva len pod autorom projektu.
 *
 * @return array<string,array<int,string>>  slug => zoznam mien autorov
 */
function getSourceArticleAuthors(): array {
    return [
        'ap301-viazac-fosfatov-sevelamer-dialyza' => ['Liangying Gan', 'Guangyu Bi', 'Jinsheng Xu', 'Hong Ye', 'Huijuan Mao', 'Houyong Dai', 'Pei Wang', 'Qing Gao', 'Yuqing Chen', 'Yi Li', 'Jiyi Huang', 'Yan Xu', 'Hongli Lin', 'Aimin Zhong', 'Jiaxiang Ding', 'Jing Chen', 'Yanqing Chi', 'Huixiao Zheng', 'Bin Liu', 'Xiaoliang Zhang', 'Ming Shi', 'Yuehong Li', 'Li Wang', 'Lihua Wang', 'Ping Luo', 'Gang Long', 'Hua Li', 'Hao Zhang', 'Ming Liang', 'Leyi Gu', 'Tongqiang Liu', 'Fang Yuan', 'Kanghui Li', 'Li Zhou', 'Wei Lu', 'Shuxing Liu', 'Qinkai Chen', 'Qiuling Fan', 'Hong Cheng', 'Songyan Wang', 'Dongliang Zhang', 'Bing Liao', 'Kunling Ma', 'Zhiming Ye', 'Weimin Yu', 'Ai Peng', 'Niansong Wang', 'Ling Wu', 'Jianqin Wang', 'Song Wang', 'Glenn M. Chertow', 'Jiajun Hong', 'Ying He', 'Yingxue Cathy Liu', 'Gavin Xia', 'Jin Tian', 'Li Zuo'],
        'ertugliflozin-perfuzia-okyslicenie-obliciek-rockies' => ['Benthe Ariëns', 'Anne C. Hesp', 'Lars I.P. Snel', 'Anneloes de Boer', 'Weena J. Chen', 'Abraham H. Hulst', 'Jeroen Hermanides', 'Merle M. Krebber', 'Daan J. Touw', 'Anand Srivastava', 'Aart J. Nederveen', 'Pierre J. Saulnier', 'Katie L. Tommerdahl', 'Petter Bjornstad', 'Gozewijn D. Laverman', 'Oliver J. Gurney-Champion', 'Daniël H. van Raalte'],
        'rituximab-takrolimus-primarna-membranova-nefropatia' => ['Mingwei Jiang', 'Rui Lu', 'Lei Wei', 'Meilan Zhou', 'Yan Yu', 'Lijuan Zhao', 'Yichen Liu', 'Jin Zhao', 'Shiren Sun'],
        'arteriovenozna-fistula-prietok-srdcove-zlyhavanie' => ['Enrico P. Bertolino', 'Pavel Kibrik', 'Haimanot Wasse', 'Tushar J. Vachharajani', 'Lee Kirksey'],
        'trojkombinacia-diabeticka-choroba-obliciek-albuminuria' => ['Chinese Association of Pathophysiology, Society of Nephrology'],
        'kfre-kreatinin-cystatin-c-riziko-zlyhania-obliciek' => ['Malou Magnani', 'Merel van Diepen', 'Carolien C H M Maas', 'Antoine Créon', 'Aurora Caldinelli', 'Heather Walker', 'William A Russel', 'Friedo W Dekker', 'Juan-Jesus Carrero', 'Edouard L Fu'],
        'albuminuria-pred-prepustenim-z-nemocnice' => ['Elnatan Segal', 'Yael Levy', 'Mohamed Ghosheh', 'Tova Lellouche', 'Iddo Z Ben-Dov', 'Talya Wolak'],
        'finerenon-spironolakton-zachovana-ejekcna-frakcia-diabetes' => ['Ibrahim Kamel', 'Mohamed Doma', 'Ahmed Mahmoud', 'Adham Ramadan', 'Angus Cuthbert', 'Sadaf Esteghamati', 'Ann Pittier', 'Harold Dietzius'],
        'hyperkaliemia-pri-hemodialyze-kontrola-kvality' => ['Chinese Nephrologist Association', 'Nephrology Committee of Chinese Association of Integrative Medicine', 'Working Group on Quality Management and Control Guideline for Hyperkalemia in Patients Undergoing Hemodialysis'],
        'peritonealna-dialyza-obezita-inkretiny-zlozenie-tela' => ['Marta Di Giovanni', 'Andrew Davenport'],
        'presnost-senzorov-glukozy-pocas-hemodialyzy' => ['Elena Gamarra', 'Davide Salera', 'Mariangela Ventresca', 'Martina Bassi', 'Alessandro Torgani', 'Marie-Eve Brodeur', 'Silvia Manuela Teixeira Martins', 'Eleonora Mecatti', 'Silvia Forapianti', 'Davide Giunzioni', 'Pierpaolo Trimboli', 'Antonio Bellasi'],
        'peritonealna-dialyza-nove-roztoky-monitorovanie' => ['Tiantian Ma', 'Huiping Zhao', 'Wen Tang', 'Shuang Gao', 'Yumeng Qiao', 'Jie Dong'],
        'brachiocefalicka-fistula-dozrievanie-priechodnost' => ['Maria Carvalho-Ferreira', 'João Rocha-Neves', 'Lara Dias', 'Adelino Leite-Moreira', 'José Oliveira-Pinto'],
        'radiocefalicka-fistula-predikcia-dozretia' => ['Pin-Chao Feng', 'Pin-Han Chiu', 'Shang-Yu Tsai', 'Yu-Chieh Lu', 'Sheng-Yueh Yu', 'Chi-Hsiao Yeh', 'Ying-Sheng Li'],
        'auskultacia-cievneho-pristupu-po-angioplastike' => ['Yongsang Kim', 'Su Ho Kim', 'Byeong Uk Jeon', 'Jung Suk Oh'],
        'biopsia-darcovskej-oblicky-pred-implantaciou' => ['Hay Me Me', 'Carrie Jadlowiec', 'Bassam G Abu Jawdeh', 'Pooja Budhiraja', 'Hasan Khamash', 'Amit Mathur', 'Kunam S Reddy', 'Duke Butterfield', 'Maxwell Smith', 'Raymond Heilman'],
        'imlifidaza-navrat-protilatok-vcasna-rejekcia' => ['D Kervella', 'F Casanova-Ferrer', 'L Donadeu', 'N Kamar', 'L Couzi', 'M Crespo', 'F Diekmann', 'A Torija', 'A Martínez-Lacalle', 'C Carrera', 'E Crespo', 'M Meneghini', 'I B Torres', 'J Sellares', 'M Perelló', 'J I Zamora', 'N Congy-Jolivet', 'E Wojciechowski', 'M Juvé', 'C Font-Miñarro', 'J Rovira', 'C Arana', 'M J Perez-Saez', 'D Redondo-Pachon', 'J L Caro', 'E Palou', 'F Moreso', 'O Bestard'],
        'eurotransplant-zhoda-hla-cakanie-na-oblicku' => ['Hans C de Ferrante', 'Geert W Haasnoot', 'Sebastiaan Heidt', 'Marissa van der Linden-van Oevelen', 'Bart M L Smeulders', 'Ineke Tieken', 'Rocio Laguna Goya'],
        'new-york-register-darcov-odbery-obliciek' => ['Zachary I Joseph', 'Miko E Yu', 'Sumit Mohan'],
        'esot-imunosupresia-po-transplantacii-oblicky' => ['David Cucchiari', 'Louise Benning', 'Stefan Philip Berger', 'Klemens Budde', 'Caroline Dudreuilh', 'Andreas Kousios', 'Luuk Hilbrands', 'Rainer Oberbauer', 'Fernanda Ortiz', 'Julio Pascual', 'Elvana Rista', 'Olivier Thaunat', 'Rachel Thomas', 'Claire Tinel', 'Maarten Naesens'],
        'oxiris-septicky-sok-aki-studia-pure' => ['Ahmed Mady', 'Waleed Tharwat Aletreby', 'Khaled Sewify', 'Fahad Ali Faqihi', 'Rayan AlShayaa', 'Khaddash N. Issa', 'Saleh Almahwi', 'Jennifer Q. Gano', 'Adel Ali Alkenani', 'Ahmed Shaaban', 'Mohammad Al Odat', 'Abdullah Alquaydheb', 'Abdulrahman Alanazi', 'Basel Almuabbadi', 'Muhammad Asim Rana', 'Basheer Abdelrahman', 'Huda Mhawish', 'Amr El-Husseini', 'Marcus Ewert Broman'],
        'iga-nefropatia-remisia-proteinuria-radar' => ['Vladimír Tesař'],
        'semaglutid-flow-albuminuria-sglt2' => ['Karolína Krátká', 'Ivan Rychlík'],
        'transplantacia-oblicky-mnohopocetny-myelom-remisia' => ['Silvie Rajnochová Bloudíčková'],
        'renalna-denervacia-spyral-tri-roky' => ['Věra Čertíková Chábová'],
        'adpkd-disekcia-aneuryzma-aorty-riziko' => ['Jana Reiterová'],
        'krehkost-sebestacnost-dialyza-v-starobe' => ['Božena Jurašková'],
        'cystatin-c-glukokortikoidy-odhad-filtracie' => ['Marta Kalousová'],
        'pgnmid-depozita-igg-kappa-dokaz-klonu' => ['Martin Tesař', 'Martin Havrda', 'Karolína Krátká', 'Renáta Lažanská', 'Michal Sýkora', 'Eva Honsová', 'Ivan Rychlík'],
        'akutna-hemodialyza-tazka-hyponatriemia' => ['Jakub Štěpán'],
        'dysfunkcia-fistuly-klinicke-monitorovanie' => ['Shuang-Shuang Fu', 'Yao-Hua Luo', 'Xi Fang'],
        'zacatie-dialyzy-v-tehotenstve-mocovina' => ['Ricardo Silvariño', 'Maria Pia Figueroa', 'Lucia Diz', 'Valentina Zubiaurre', 'Paula Parnizari', 'Paula Oholeguy', 'Cecilia Baccino', 'Sofía San Román', 'Oscar Noboa'],
        'odstranovanie-fosfatov-pri-dialyze' => ['Andrew Davenport'],
        'zamestnanost-pri-dialyze' => ['Erwin I. Campos', 'B. Patricia Mosqueda', 'Josefina Méndez', 'Gina Toribio Castillo', 'Sergio Hernández-Ordóñez', 'Yamile Anaya-Jiménez', 'Elianny S. Polanco', 'Zulma Lara', 'Marcia Abreu', 'Juancarlos Durán P.', 'Miguel Angel Cuevas-Budhart', 'J. Emilio Sánchez-Álvarez', 'Alfonso Ramos-Sánchez'],
        'severska-chodza-pri-dialyze-pocet-krokov' => ['Rita Suri', 'Louise Moist', 'Charmaine E Lok', 'Elham Sabri', 'Lauren Elliott', 'Catherine M Clase', 'Deborah Zimmerman'],
        'hemodiafiltracia-giessen-patdesiat-rokov-trvanie-dialyzy' => ['Volker Wizemann', 'Franz Techert', 'Faeq Husain‐Syed', 'Thiago Reis', 'Claudio Ronco'],
        'meditacia-vsimavosti-pocas-hemodialyzy-kvalita-zivota' => ['Hossam Alhawatmeh', 'Anas Shorfat', 'Issa Hweidi', 'Nezam Nusair', 'Sawsan Abuhammad', 'Ibrahim Alasqah'],
        'comet-aki-mikrobubliny-a-mozgove-mikroembolie' => ['Gabor Erdoes', 'Swen Mühlematter', 'Markus Huber', 'Beatrice Kobel', 'Monika P Stucki', 'Joerg C Schefold', 'Dominik E Uehlinger'],
        'peritonealna-dialyza-hemodialyza-riziko-hospitalizacie' => ['Luis Arellan Bravo', 'Marshory Gabriella Nacion Garcia', 'Joshi Acosta Barriga'],
        'prchave-latky-v-dychu-hemodialyza' => ['Xi Yang', 'Bo Zhang', 'Jiarong Ding', 'Tao Huang', 'Xiurong Ju', 'Lingyan Wu', 'Fangren Shi', 'Ping Liu', 'Meihua Guo', 'Jingfang Chen', 'Xiaoyang Tao'],
        'priznaky-po-zacati-hemodialyzy-reset-dialysis' => ['David Collister', 'Rocio Ayala Romero', 'Micheli Bevilacqua', 'Philip Britz-McKibbin', 'Remi Goupil', 'Gregory L. Hundemer', 'Gwen Herrington', 'Shun Fu Lee', 'Adeera Levin', 'Annie-Claire Nadeau-Fredette', 'Guillaume Pare', 'Eugene P. Rhee', 'Rob R. Quinn', 'Samuel A. Silver', 'Rita S. Suri', 'Navdeep Tangri', 'Christie Sathianathan', 'Karthik Tennankore', 'Ann Young', 'Michael Walsh'],
        'kinetika-il-6-ha380-pri-sepse' => ['Xinyue Ma', 'Haichao Zhang', 'Guangting Cong', 'Yunlong Wang', 'Huiwen Sun', 'Jingjing Liang', 'Yuhang Wang', 'Wei Yang'],
        'vycvik-peritonealna-dialyza-audiovizualne-pomocky' => ['Lucile Moisan', 'Clémence Béchade', 'Annabel Boyer', 'Thierry Lobbedez', 'Sonia Guillouët'],
        'ultrazvuk-fistuly-prvy-den' => ['Michael Allon', 'Nora Fino', 'Guo Wei', 'Hannah Northrup', 'Yan-Ting Shiu'],
        'bakterialna-pneumonia-pri-hemodialyze' => ['Kenta Nakayama', 'Futoshi Kawaura', 'Takuya Kishi', 'Tomohiro Imamura', 'Kohei Yamanouchi', 'Ayako Matsuo', 'Naoko Aragane', 'Akira Kitajima', 'Kazuma Fujimoto', 'Ayako Takamori', 'Koichiro Takahashi'],
        'sympatikus-a-kognicia-pri-ckd' => ['Naseem Bazargan'],
        'liecba-obezity-hmotnost-a-oblickove-vysledky' => ['Beverly G. Tchang'],
        'hyperkaliemia-od-odberu-po-patiromer' => ['Matthew F. Watto', 'Paul N. Williams'],
        'kreatin-kreatinin-a-merana-filtracia' => ['Christopher Labos'],
        'apd-capd-remodelacia-srdca' => ['Yuxin Ai', 'Yifan Li', 'Hongtu Hu', 'Yuqi Zhu', 'Wang Xin', 'Shuiqin Gong', 'Mengying Yao', 'Shuangjiang Li', 'Heng Yao', 'Yu Cao', 'Mengda Tang', 'Yinghui Huang'],
        'obinutuzumab-primarna-membranozna-nefropatia-chmp-majesty' => ['Joyani Das'],
        'pmma-an69st-septicke-poskodenie-obliciek' => ['Masafumi Fukuda', 'Nobuhisa Hirayu', 'Yoshihiro Miyazaki', 'Masakazu Nabeta', 'Masahiro Kawamura', 'Osamu Yamaga', 'Kei Fukami', 'Osamu Takasu'],
        'endotelin-proteinuria-a-pokles-filtracie' => ['Fotini Iatridi', 'Marieta Theodorakopoulou', 'Panagiota Anyfanti'],
        'zanoreny-kateter-a-zaciatok-peritonealnej-dialyzy' => ['Shunta Hori', 'Mitsuru Tomizawa', 'Kuniaki Inoue', 'Akira Tachibana', 'Yuki Oda', 'Kenta Onishi', 'Yosuke Morizawa', 'Daisuke Gotoh', 'Yasushi Nakai', 'Makito Miyake', 'Tatsuo Yoneda'],
        'pobyt-v-prirode-a-psychicka-pohoda-pri-chorobe-obliciek' => ['Eleanor M Taylor', 'Noelle Robertson', 'Ella C Ford', 'Gurneet K Sohansoha', 'Roseanne E Billany', 'Alice C Smith', 'Courtney J Lightfoot'],
        'sebestacnost-a-vyber-cvicenia-pri-chorobe-obliciek' => ['Thái Bình Trần', 'Jeanette M Thom', 'Shaundeep Sen', 'Kelly Lambert', 'Ria Arnold'],
        'receptor-vitaminu-d-a-starnutie-podocytov' => ['Jie Gu', 'Hao Wu', 'Xujiao Chen', 'Huaizhou You', 'Mengjing Wang', 'Li Ni', 'Jianping Mao', 'Jing Chen'],
        'amyloid-v-oblicke-od-biopsie-k-modelu' => ['Arjunmohan Mohan', 'Humayra Afrin', 'Jielu Robichaud', 'Muhammad Ibrahim Khan', 'Saad J Kenderian', 'Taxiarchis Kourelis', 'Nelson Leung', 'Navin R Gupta'],
        'liecba-obezity-pred-darcovstvom-oblicky' => ['Macey L Levan', 'Katya Kaplow', 'Kelly Terlizzi', 'Jasmine M Akhtar', 'Karen B Vanterpool', 'Josie Maier', 'Davis Johnstone', 'Daniela Shuman', 'Carolyn N Sidoti', 'Dorry L Segev', 'Allan B Massie', 'Ali B Abbasi', 'Babak J Orandi'],
        'neuplna-obnova-tubulov-po-akutnom-poskodeni-obliciek' => ['Waleed Rahmani', 'Benjamin D Humphreys'],
        'olovo-v-krvi-a-riziko-zlyhania-obliciek' => ['Matthew F Blum', 'Amy A Schultz', 'Ana Navas-Acien', 'Brad C Astor', 'Morgan E Grams'],
        'anti-pla2r-proteinuria-a-relaps-po-remisii-mentor' => ['Sean J Barbour', 'Fernando C Fervenza', 'Dilshani Induruwage', 'Brad Rovin', 'Michelle Hladunewich', 'Heather N Reich', 'Richard Lafayette', 'Nabeel Aslam', 'Gerald B Appel', 'Ladan Zand', 'Daniel C Cattran', 'MENTOR Trial investigators'],
        'fosfatemia-po-dlhej-hemodialyze' => ['John T Daugirdas'],
        'clostridioides-difficile-pri-chorobe-obliciek' => ['Richard R Watkins', 'Troy King', 'Tracy L Lemonovich'],
        'rsv-ockovanie-hemodialyza-renoir-monet' => ['Venkatesh Nadar', 'Jose Cardona', 'Daniel P Eiras', 'William J Towner', 'Farah Rahman', 'Tarek Mikati', 'John Woodside', 'Zaynah Majid-Mahomed', 'Maria Maddalena Lino', 'Elliot DeHaan', 'Michael Patton', 'Kumar Ilangovan', 'Elena V Kalinina', 'David Cooper', 'David Radley', 'Kena A Swanson', 'Annaliesa S Anderson', 'Alejandra C Gurtman', 'Iona Munjal'],
        'punkcia-fistuly-buttonhole-bakteriemia' => ['Edison Vitório de Souza Júnior', 'Diego Alcântara Alves', 'Claudiomiro da Silva Alonso', 'Randson Souza Rosa', 'Namie Okino Sawada'],
        'mocovy-egf-obinutuzumab-lupusova-nefritida' => ['Holly J Clarke', 'Ben Lanza', 'Peiqing Yu', 'William F Pendergraft', 'Theodore A Omachi', 'Harini Raghu', 'Juan M Mejia-Vilet', 'Rachel B Jones', 'Brad H Rovin'],
        'anti-gbm-glomerulonefritida-transplantacia-oblicky-linearne-depozita' => ['Sophie Coche', 'Ben Sprangers', 'Steven Van Laecke', 'Laurent Weekers', 'Vicky De Meyer', 'Rachel Hellemans', 'Diego Castanares', 'Heleen Ameye', 'Eric Goffin', 'Nathalie Demoulin', 'Valentine Gillion', 'Michel Mourad', 'Tom Darius', 'Antoine Buemi', 'Arnaud Devresse', 'Nada Kanaan'],
        'umela-inteligencia-chronicka-choroba-obliciek-diagnoza-alebo-prognoza' => ['Md. Assaduzzaman', 'Nushamd-A-Shawmeem', 'Sourav Saha', 'Masud Rana Nayeem', 'Tapasy Rabeya', 'Md. Mizanur Rahman', 'Md Ali Hossain', 'Ahmed Moustafa', 'Suman Ahmmed', 'Ohidujjaman'],
        'vcasny-zachyt-chronickej-choroby-obliciek-od-nalezu-po-liecbu' => ['Ayana Korsa', 'Wubshet Tesfaye', 'Kamal Sud', 'Ines Krass', 'Ronald L Castelino'],
        'cesta-k-transplantacii-oblicky-xenotransplantacia-a-desenzibilizacia' => ['Kathryn Wood', 'Anantharaman Vathsala'],
        'bioinzinierska-oblicka-organoid-filtracia-a-tubulova-funkcia' => ['Jeremy J Song', 'Jacques P Guyette', 'Sarah E Gilpin', 'Gabriel Gonzalez', 'Joseph P Vacanti', 'Harald C Ott'],
        'pegcetakoplan-proteinuria-dospievajuci-c3-glomerulopatia-valiant' => ['Marina Vivarelli', 'Gema Ariceta', 'Yael Borovitz', 'Bradley P Dixon', 'Larry A Greenbaum', 'Christoph Licht', 'Antonio Mastrangelo', 'Nabil Melhem', 'Naoya Fujita', 'Nicole C A J van de Kar', 'Dean Wallace', 'Eli Khankin', 'Zhongshen Wang', 'Luis López-Lázaro', 'Johan Szamosi', 'Carla M Nester'],
        'voda-a-prevencia-prveho-kamena-a-recidivy-nefrolitiazy' => ['L Borghi', 'T Meschi', 'F Amato', 'A Briganti', 'A Novarini', 'A Giannini'],
        'trojrozmerna-ultrazvukova-lokalizacna-mikroskopia-oblicky' => ['Hannah Plath', 'Nabil Haidour', 'Alexandre Dizeux', 'Lucas Bolliet', 'Alexandre Houdouin', 'Arianna Magna', 'Emmanuel Messas', 'Mathieu Pernot', 'Mickael Tanter', 'Guillaume Goudot', 'Clement Papadacci'],
        'denzita-brusneho-tuku-na-ct-zlyhanie-obliciek-rsna' => ['Ates Fettahoglu', 'Juan Manuel Zambrano Chaves', 'Andrew Johnston', 'Tie Liang', 'Robbie Holland', 'Fatima Rodriguez', 'Alexander Sandhu', 'Robert D. Boutin', 'Akshay Chaudhari'],
        'paroxyzmalna-chladova-hemoglobinuria-akutne-poskodenie-obliciek' => ['Yoshitaka Tatematsu', 'Ryohei Odachi', 'Ryosuke Kubota', 'Joichiro Kato', 'Wakana Kimura', 'Naotake Tsuboi', 'Daijyo Inaguma'],
        'zachyt-nadorov-obliciek-nativne-ct-umela-inteligencia-radar' => ['William C. McGough', 'Stephan Ursprung', 'Hania Paverd', 'Cathal McCague', 'Iztok Caglic', 'Jack Dixon', 'Ander Biguri', 'Sabrina H. Rossi', 'Tristan Barrett', 'James O. Jones', 'Lorena Escudero Sanchez', 'YKST Study Group', 'Jessica Kitt', 'Bethany Shinkins', 'Matthew E. J. Callister', 'Juliet A. Usher-Smith', 'Angela Godoy', 'Fiona Farquhar', 'Jon Cartledge', 'Michael Kimuli', 'Simon Burbidge', 'Sarah W. Burge', 'Emma Collins', 'Claire Eckert', 'Sheila Fraser', 'Neil Hancock', 'Gareth R. Iball', 'Catriona Marshall', 'Golnessa Masson', 'Richard D. Neal', 'Suzanne Rogerson', 'Andrew Smith', 'Irene Simmonds', 'Tom Wallace', 'Matthew Ward', 'Evis Sala', 'Zeyu Gao', 'Grant D. Stewart', 'Mireia Crispin-Ortuzar'],
        'citlivost-na-inzulin-a-kardiovaskularno-renalno-metabolicky-syndrom' => ['Xueyan Li', 'Fuxu Wang', 'Yu Guo', 'Peng Li', 'Rongyao Hou', 'Shiyin Ma', 'Deguo Meng', 'Zhi Mao', 'Ruogu Lu', 'Xudong Pan', 'Xiaoyan Zhu'],
        'darovanie-oblicky-zijuci-darca-absolutne-riziko-a-slobodny-suhlas' => ['Krista L Lentine', 'Bertram L Kasiske', 'Andrew S Levey', 'Patricia L Adams', 'Josefina Alberú', 'Mohamed A Bakr', 'Lorenzo Gallon', 'Catherine A Garvey', 'Sandeep Guleria', 'Philip Kam-Tao Li', 'Dorry L Segev', 'Sandra J Taler', 'Kazunari Tanabe', 'Linda Wright', 'Martin G Zeier', 'Michael Cheung', 'Amit X Garg'],
        'ureterorenoskopia-odsavanie-fragmentov-oblickovych-kamenov' => ['Brian R Matlaga', 'Thomas J Mueller', 'Brett Johnson', 'Jay Page', 'J Stuart Wolf Jr', 'Glenn M Preminger', 'Loren Jones', 'Ilya Sobol', 'Karen Stern', 'David Cuellar', 'Kaitlan Cobb', 'Robert Barsky', 'Robert Medairos', 'Charles Marguet', 'Naren Nimmagadda', 'Mark White', 'Michael Levin', 'Thomas Chi'],
        'funkcia-obliciek-predcasne-narodene-deti-korigovany-vek' => ['Siddhant Negi', 'Sudarsan Krishnasamy', 'Nivedita Mondal', 'Nishad Plakkal', 'Sunita Vellathussery Chakkalakkoombil', 'Medha Rajappa', 'Bobbity Deepthi', 'Darshan Rajatadri', 'Sriram Krishnamurthy'],
        'ubytok-svalstva-oblicky-energeticky-metabolizmus' => ['Mitsuharu Kojima', 'Yuka Sato', 'Akiyoshi Hirayama', 'Akihiro Ryuge', 'Takahiro Imaizumi', 'Kayaho Maeda', 'Noritoshi Kato', 'Yohei Kozaki', 'Masahiro Sugimura', 'Yuhei Noda', 'Katsuaki Shibata', 'Chikao Onogi', 'Kota Tanabe', 'Mikito Takefuji', 'Kenya Terabe', 'Kazuhiro Furuhashi', 'Tomoki Kosugi', 'Naotake Tsuboi', 'Kenji Kadomatsu', 'Shoichi Maruyama'],
        'polycysticka-choroba-obliciek-prudenie-proximalny-tubulus' => ['Cheng Ma', 'Ramin Banan Sadeghian', 'Kazuya Fujimoto', 'Toshikazu Araoka', 'Ryuji Yokokawa'],
        'metylglyoxal-starnutie-filtracna-bariera-nefrocyty' => ['Lie Cheng', 'Wan-Ju Yeh', 'Fan-Chi Chang', 'Hong-Wen Tang', 'Chih-Chiang Chan', 'Shuei-Liong Lin', 'Shu-Yi Huang'],
        'perlive-mineralne-vody-a-kalciumoxalatova-nefrolitiaza' => ['Simone J M Stoots', 'Rob Geraghty', 'Guido M Kamphuis', 'Enakshee Jamnadass', 'Michaël M E L Henderickx', 'Eugenio Ventimiglia', 'Olivier Traxer', 'Etienne X Keller', 'Vincent De Coninck', 'Michele Talso', 'Panagiotis Kallidonis', 'Esteban Emiliani', 'Ewa Bres-Niewada', 'Sadaf S Karim', 'Angela Piccirilli', 'Athanasios Vagionis', 'Bhaskar K Somani'],
        'invazivna-aspergiloza-po-transplantacii-oblicky-profylaxia' => ['M Hong Nguyen', 'Jo-Anne H Young', 'Shahid Husain', 'Nitipong Permpalung', 'David R Andes', 'Miranda So', 'Monica I Ardura', 'Antonio C Arrieta', 'Eric J Bow', 'Pranatharthi H Chandrasekar', 'Sharon C-A Chen', 'Sarah P Hammond', 'Sophia A Koo', 'Thomas F Patterson', 'George R Thompson', 'Mindy G Schuster', 'C Orla Morrissey', 'Valéry Lavergne'],
        'oblickove-zlyhanie-po-intravezikalnej-liecbe-bcg' => ['Kanako Nagaoka', 'Hiroshi Kuji'],
        'hemoperfuzia-ha130-pruritus-hemodialyza' => ['Giuseppe Coppolino', 'Davide Mauro', 'Antonietta Errante', 'Sara Pugliese', 'Francesco Dragone', 'Antonio Castelliti', 'Alessandro F Colombo', 'Federico Ruosi', 'Maria teresa Zicarelli', 'Irma Figlia', 'Antonio Nicoletti', 'Marta Greco', 'Davide Bolignano'],
        'semaglutid-rocny-sklon-egfr-metaanalyza' => ['Peichen Zhang', 'Tianzhi Zang'],
        'vysoko-normalna-albuminuria-a1-diabetes-pokles-egfr' => ['Rawya Ali', 'Nastaran Sharifian', 'Caoimhe Casey', 'Damian Griffin', 'Andrew J Simpkin', 'Matthew D Griffin', 'Tomás P Griffin'],
        'romosozumab-alendronat-kardiovaskularne-riziko-ckd' => ['Chi-Ruei Li', 'Hsu-Tung Lee', 'Tse-Yu Chen', 'Kuan-Kai Tung', 'Ya-Lien Deng', 'Cheng-Ying Lee', 'Tsung-Hsien Lee'],
        'modifikovany-kreatininovy-index-mortalita-peritonealna-dialyza' => ['Kazuhiro Okamura', 'Shunsuke Yamada', 'Shoji Tsuneyoshi', 'Tomoya Hamashoji', 'Kazuhiko Tsuruya', 'Tetsuro Ago', 'Toshiaki Nakano'],
        'citrat-heparin-uzatvaracie-roztoky-dialyzacne-katetre' => ['Khaled Hemdan', 'Abdelrahman Gabr', 'Sara Hamdan', 'Abdelrahman Ghanem', 'Renée Sophia Vallejo', 'Omar Gomaa', 'Ahmed Oun'],
        'kriteria-dozrievania-avf-ultrazvuk-uab-kdoqi' => ['Seung Yun Chae', 'Hanbi Lee', 'Yaeni Kim', 'Hye Eun Yoon', 'Byung Ha Chung', 'Seok Joon Shin', 'Cheol Whee Park', 'Hoon Suk Park'],
        'skorovaci-balon-balon-s-liekom-stenoza-dialyzacneho-pristupu' => ['Aiqiang Zhou', 'Liangzhu Hu', 'Yong Lu', 'Mei Dong', 'Yedong He', 'Chao Wang', 'Yafei Zi', 'Tao Huang', 'Luxiang Wen', 'Yangdong Liu'],
        'lokoregionalna-lokalna-anestezia-zakladanie-avf' => ['Sara Dominijanni', 'Paola Lombardo', 'Paola Tatangelo', 'Miriana Moscatelli', 'Barbara Borzacca', 'Stefano Bartoli', 'Gianluca Smedile', 'Roberto Gabrielli', 'Roberto Cancellieri', 'Dario Patti', 'Massimo Galletti', 'Fabrizio Cristiano', 'Anna Mudoni', 'Paolo Menè', 'Anteo Di Napoli'],
        'znizovanie-krvneho-tlaku-kardiovaskularne-riziko-metaanalyza' => ['Zeinab Bidel', 'Milad Nazarzadeh', 'Borislava Mihaylova', 'Qianqian Yang', 'Johan Sundström', 'Nathalie Conrad', 'Dexter Canoy', 'Guyu Zeng', 'David M Kent', 'William C Cushman', 'John Chalmers', 'Koon K Teo', 'Carl J Pepine', 'Barry R Davis', 'Mark Woodward', 'Kazem Rahimi', 'Blood Pressure Lowering Treatment Trialists’ Collaboration'],
        'belatacept-everolimus-mykofenolat-cmv-transplantacia-obliciek' => ['Holland Stacey', 'Grier Stretch', 'Peyton Crest', 'Puneet Sood', 'Larissa Lauer', 'Piper Stacey', 'Flavio Vincenti', 'John P Roberts'],
        'hemodialyza-dvakrat-tyzdenne-komplikacie-cievneho-pristupu' => ['Thomas S van Lieshout', 'Sanne Roos', 'Alferso C Abrahams', 'Erik L Penne', 'Frans J van Ittersum', 'Aaltje Y Adema', 'Brigit C van Jaarsveld', 'DOMESTICO study group7'],
        'choroba-anti-gbm-turecky-register-tsn-gold' => ['Ece Uk', 'Ahmet Burak Dirim', 'Egemen Cebeci', 'Serap Demir', 'Meltem Gursu', 'Nurhan Seyahi', 'Ozkan Gungor', 'Aysegul Oruc', 'Tuba Elif Ozler', 'Melike Betul Ogutmen', 'Bulent Kaya', 'Kultigin Turkmen', 'Gizem Kumru', 'Onur Tunca', 'Murat Duranay', 'Irem Ozarlı', 'Taner Basturk', 'Feyza Bora', 'Arzu Ozdemir', 'Dilek Torun', 'Mahmud Islam', 'Erhan Tatar', 'Necmi Eren', 'Ahmet Alper Kıykım', 'Sami Uzun', 'Savas Ozturk'],
        'antagonisty-endotelinovych-receptorov-iga-nefropatia-metaanalyza' => ['Xinqi An', 'Kaixin Lei', 'Jiameng Li', 'Jiwen Geng', 'Ruoxi Liao', 'Yupei Li', 'Baihai Su'],
        'daratumumab-recidiva-fsgs-po-transplantacii-obliciek' => ['Andrea Angeletti', 'Margherita Di Naro', 'Carolina Bigatti', 'Benedetta Caporotondi', 'Umberto Maggiore', 'Paolo Cravedi'],
        'armanniho-ebsteinove-lezie-inhibitory-sglt2-biopsia' => ['Megumi Takahashi', 'Ryohei Kaseda', 'Yumi Ito', 'Naofumi Imai', 'Hideyuki Kabasawa', 'Michihiro Hosojima', 'Akihiko Saito', 'Suguru Yamamoto'],
        'gd-iga1-dapagliflozin-iga-nefropatia' => ['Tatsuro Kanazawa', 'Masaya Saito', 'Atsushi Komatsuda', 'Hiroshi Ohtani', 'Masato Sawamura', 'Masatoyo Ozawa', 'Mai Sakaguchi', 'Takuya Kumagai', 'Fumito Abe', 'Ayano Saito', 'Naoto Takahashi'],
        'frakcna-exkrecia-horcika-hypomagneziemia-diagnostika' => ['Aude Ritter', 'Arthur Michon Colin', 'Ludwig Haydock', 'Marion Vallet', 'Anne Blanchard', 'Frank Bienaimé', 'Bertrand Knebelmann', 'Gabriel Morin', 'Marguerite Hureaux', 'Rosa Vargas-Poussou', 'Stéphanie Baron', 'Maude Laney', 'Elise Bouderlique', 'Marie Courbebaisse', 'Pascal Houillier', 'Caroline Prot-Bertoye'],
        'ct-fenotypy-svalov-myosteatoza-hemodialyza' => ['Kazuki Abe', 'Tomohiro Saito', 'Masahide Mizobuchi', 'Tadashi Kato', 'Kiryu Yoshida', 'Hirohito Sugawara', 'Tomonobu Kajio', 'Taro Inaba', 'Tomoki Shimomura', 'Jo Sugiyama', 'Satoshi Tsubata', 'Natsuko Hattori', 'Saki Kawamori', 'Hanami Horiguchi', 'Mitsuru Kawanishi', 'Taichi Nishimura', 'Toshiaki Takezaki', 'Noriyuki Kato', 'Hidetoshi Ito', 'Hiroaki Ogata', 'Fumihiko Koiwa', 'Hirokazu Honda'],
        'd-dimer-fdp-sledovanie-cievneho-pristupu-hemodialyza' => ['Min Li', 'Xiaoli Fan', 'Xinru Du', 'Aihui Li', 'Zhanyun Zhao', 'Jing Du'],
        'chlopnovy-uzaver-arteriovenoznej-fistuly-angioplastika' => ['Xuejing Gao', 'Ling Chen', 'Qiquan Lai', 'Xi Zhang', 'Ziming Wan'],
        'tehotenstvo-na-dialyze-prakticke-odporucania' => ['Dearbháil Ní Catháin', 'Kate Bramham', 'Mairéad Hamill'],
        'dfpp-plazmafereza-ab0-inkompatibilna-transplantacia-obliciek' => ['Xiaochun Zhou', 'Youmin Yang', 'Yingying Yang', 'Yunying Shi', 'Xi Tang', 'Xu Li', 'Fang Wang', 'Ping Fu', 'Xianding Wang', 'Ling Zhang'],
        'kdigo-rizikove-kategorie-iga-nefropatia-j-igacs' => ['Masahiro Okabe', 'Keita Hirano', 'Takaya Sasaki', 'Shinya Yokote', 'Akihiro Shimizu', 'Kentaro Koike', 'Hiroyuki Ueda', 'Nobuo Tsuboi', 'Tetsuya Kawamura', 'Takashi Yokoo', 'Yusuke Suzuki', 'J-IGACS working group'],
        'paricalcitol-mesacna-titracia-sekundarna-hyperparatyreoza' => ['Huishang Wang', 'Shan Wu', 'Hang Xu', 'Shanshan Fan', 'Yuhong Wu', 'Sijia Yang', 'Juan Zhang', 'Xishan Xiong'],
        'esa-rezistencia-tunelizovany-kateter-hemodialyza' => ['Mehmet Mert'],
        'duktalne-zatky-fosforecnan-vapenaty-oxalatove-kamene' => ['Victor Hugo Canela', 'Antonia Costa-Bauzá', 'Felix Grases', 'Sharon B Bledsoe', 'James E Lingeman', 'James C Williams'],
        'desenzibilizacia-hla-inkompatibilna-transplantacia-obliciek' => ['Sidar Copur', 'Mahmut Altindal', 'Hayri K Goren', 'Umit Aslanhan', 'Cihan Karatas', 'Basak Akyollu', 'Mumin Uzunalan', 'Dilek Ertoy Baydar', 'Caner Süsal', 'Burak Kocak', 'Adrian Covic', 'Mehmet Kanbay'],
        'anorexia-hemodialyza-predikcny-model' => ['Xuanbo Zhang', 'Yifan Ma', 'Linlin Li', 'Jinji Wu'],
        'nafamostat-citrat-antikoagulacia-ckrt-riziko-krvacania' => ['Han Yan', 'Jing Xu', 'Mengna Ruan', 'Cheng Xue', 'Chunlai Lu', 'Zhiguo Mao'],
        'tubulova-sekrecia-funkcia-obliciek-mimo-gfr' => ['Isaac Z Karel', 'Milon Mondal', 'Amandeep Bajwa', 'Alex Sparreboom', 'Tammy L Sirich', 'Navjot S Pabla'],
        'finerenon-iga-nefropatia-systematicky-prehlad' => ['Changyuan Yang', 'Pei Chen', 'Jiachuan Xiong'],
        'pomer-apob-apoa1-mortalita-peritonealna-dialyza' => ['Chuchu Zeng', 'Fuhua Chen', 'Na Tian', 'Qingdong Xu', 'Yueqiang Wen', 'Ning Su', 'Xiaoran Feng', 'Juan Wu', 'Xingming Tang', 'Hui Guo', 'Yanzhe Wang', 'Xianfeng Wu', 'Xiaoxia Wang'],
        'fgf23-nekanonicka-regulacia-chronicka-choroba-obliciek' => ['Hooria Khan', 'Heran Cui', 'Ganesh Pathare'],
        'aplazia-cervenej-rady-pegmolesatid-peritonealna-dialyza' => ['Jia Wen', 'Sijia Li', 'Suijing Wu', 'Shuangxin Liu', 'Xingchen Zhao'],
        'postdilucna-hdf-nizsi-prietok-dialyzatu-japonsko' => ['Kenji Sakurai', 'Yoshitaka Kurihara', 'Fumi Yamauchi', 'Hiromi Hosoya', 'Takeshi Saito', 'Toru Hyodo', 'Daisuke Ishii'],
        'crrt-vexus-venozna-kongescia-maveric' => ['Louis Calvel', 'Paul Bousquet', 'Vincent Pey', 'Camille Aitout', 'Thierry Seguin', 'Stein Silva', 'Fanny Vardon', 'Vincent Minville', 'François Labaste'],
        'standardizovana-umrtnost-porovnanie-dialyzacnych-stredisk' => ['Kalli G Koukounas', 'Louis Boyang', 'Christopher H Schmid', 'Rachel E Patzer', 'Adam S Wilk', 'Kelsey M Drewry', 'Rajnish Mehrotra', 'Maricruz Rivera-Hernandez', 'David J Meyers', 'Daeho Kim', 'Ankur D Shah', 'Amal N Trivedi'],
        'posudenie-sebestacnosti-volba-peritonealnej-dialyzy' => ['Jifang Lu', 'Yin Zhou', 'Shiqing Pang', 'Ruohan Lai', 'Xinyu Su', 'Wei Fang', 'Leyi Gu', 'Zhaohui Ni', 'Jiaying Huang', 'Jiangzi Yuan', 'Liang Ying', 'Na Jiang'],
        'b-flow-stenoza-fistuly-pred-angioplastikou' => ['Yayun Ji', 'Chao Wang', 'Binyu Zhang', 'Siyuan Mi', 'Li Xu', 'Tianqi Wang', 'Lujie Meng', 'Cui Pu', 'Jianqiang Fang'],
        'nutricne-riziko-albumin-peritonealna-dialyza' => ['Kazuhiro Okamura', 'Shunsuke Yamada', 'Shoji Tsuneyoshi', 'Tomoya Hamashoji', 'Kazuhiko Tsuruya', 'Tetsuro Ago', 'Toshiaki Nakano'],
        'pokles-egfr-prognoza-iga-nefropatie' => ['Takaya Sasaki', 'Nobuo Tsuboi', 'Kentaro Koike', 'Hiroyuki Ueda', 'Masahiro Okabe', 'Shinya Yokote', 'Akihiro Shimizu', 'Keita Hirano', 'Tetsuya Kawamura', 'Takashi Yokoo', 'Yusuke Suzuki', 'J-IGACS Working Group'],
        'adaptivna-spatna-vazba-klinicke-uvazovanie' => ['Jan Kiesewetter', 'Helene Werl', 'Katharina Nederstigt', 'Sven Sarbu-Rothsching', 'Michael Sailer', 'Elisabeth Bauer', 'Jan M Zottmann', 'Frank Fischer', 'Martin R Fischer'],
        'ultrafiltracia-spatna-vazba-objemovy-stav' => ['Veronica Cucci', 'Veronica Fortunato', 'Salvuccio Siciliano', 'Gabriele Carmelo Morreale', 'Pietro Suriano', 'Maria Eva Sberna', 'Maria Rita Stancanelli', 'Giuseppe Restivo', 'Vincenzo Calabrese'],
        'ubytok-kostnej-hmoty-prvy-rok-po-transplantacii' => ['Antoine Bouquegneau', 'Olivier Malaise', 'Laurence Seidel', 'Clio Ribbens', 'Catherine Bonvoisin', 'Laurent Weekers', 'François Jouret', 'Pierre Delanaye', 'Etienne Cavalier'],
        'fenotyp-rejekcie-banff-prognoza-stepu' => ['Chayanan Santithanmakorn', 'Thunyatorn Wuttiputhanun', 'Aschariya Wipattanakitcharoen', 'Jerasit Surintrspanont', 'Kroonpong Iampenkhae', 'Pajaree Chariyavilaskul', 'Natavudh Townamchai', 'Asada Leelahavanichkul', 'Kearkiat Praditpornsilpa', 'Somchai Eiam-Ong', 'Yingyos Avihingsanon', 'Suwasin Udomkarnjananun'],
        'oblicky-pri-familiarnej-hypercholesterolemii' => ['Leonardo Spatola', 'Alexander C Razavi', 'Rosario Maccarrone', 'Giuseppe Cuttone', 'Nicola Sinatra', 'Roger S Blumenthal', 'Antonio Granata'],
        'inkretinove-receptory-oblickove-vysledky' => ['Pedro Iglesias', 'Inés Iglesias'],
        'vyhorenie-autonomia-sestier-hemodialyza' => ['SeoYeon Park', 'JaeLan Shim'],
        'fosfatove-prisady-skutocny-prijem-hyperfosfatemia' => ['Mona S Calvo', 'Jaime Uribarri'],
        'pneumaticka-kompresia-pocas-hemodialyzy-chodza' => ['Dexuan Xu', 'Yixiu Liu', 'Xiaomei Jiang', 'Qinjuan Xu', 'Mingming Jiang', 'Huagang Hu'],
        'parkinsonova-choroba-pokles-funkcie-obliciek' => ['Ryunosuke Mitsuno', 'Hidehiro Kaneko', 'Yuta Suzuki', 'Toshiyuki Ko', 'Akira Okada', 'Takashin Nakayama', 'Tatsuhiko Azegami', 'Norifumi Takeda', 'Hiroyuki Morita', 'Katsuhito Fujiu', 'Takashi Yokoo', 'Hideo Yasunaga', 'Norihiko Takeda', 'Kaori Hayashi'],
        'porodna-hmotnost-pocet-nefronov-neskorsie-riziko' => ['Lieke A Hoogenboom', 'Jeremy Hughes', 'Victoria A Ilori', 'Sally Woodward', 'Simon J Davies', 'Louise Oni', 'Liz Lightstone', 'Adrian S Woolf'],
        'virtualny-pacient-pamat-opakovane-rozhovory' => ['Marco Cremaschi', 'Erika Fanti', 'Elisa Pisati', 'David La Barbera'],
        'otazky-umelej-inteligencie-odborne-skusky' => ['Mustafa Khan', 'Janak Parikh', 'Nelimar Cruz Centeno', 'Jose Elias Barrera', 'Rehana S Lovely', 'Scott Maddux', 'Augustine Deering', 'Erik Marques', 'Joao Bombardelli'],
        'kardiorenalne-riziko-predtransplantacne-vysetrenie-esc-era' => ['Kaitlin J Mayne', 'Jozine M Ter Maaten', 'Marieta Theodorakopoulou', 'Davide Bolignano', 'Ron Gansevoort', 'Dearbhla Kelly', 'Jennifer S Lees', 'Simon Winther', 'Elizabeth Brown', 'Marie Evans', 'Bruno R da Costa', 'Kevin Damman', 'William G Herrington'],
        'protilatky-proti-nefrinu-strbinova-membrana' => ['Alexandra N Birtasu', 'Felicitas E Hengel', 'Nicola M Tomas', 'Konstantin Wieland', 'Silke Dehde', 'Justus Alves', 'Margot P Scheffer', 'Florian Grahammer', 'Tobias B Huber', 'Achilleas S Frangakis'],
        'riziko-zlyhania-obliciek-trojrocny-model' => ['Michele Provenzano', 'Sok Cin Tye', 'Giulia Capitoli', 'Lilio Hu', 'Tamas Szili-Torok', 'Martin H De Borst', 'Roberta Arena', 'Rosita Greco', 'Chiara Ruotolo', 'Carlo Garofalo', 'Silvio Borrelli', 'Roberto Minutolo', 'Gianluigi Zaza', 'Luca De Nicola'],
        'senzor-glukozy-peritonealna-dialyza-ikodextrin' => ['Gerry George Mathew'],
        'umela-inteligencia-predikcia-progresie-choroby-obliciek' => ['Alberto Arrigoni', 'Matteo Suardi', 'Andrea Remuzzi', 'Anna Caroli'],
        'telitacicept-protilatkami-sprostredkovana-rejekcia' => ['Qianqian Ye', 'Bisong Zhu', 'Changhao Huang', 'Bo Yang', 'Lielin Wu', 'Peng Jin', 'Wei Lin', 'Weiyuan Wang', 'Meng Meng', 'Xiang Ding'],
        'polycysticke-oblicky-objem-sonografia-ct' => ['Satomi Omotehara', 'Takahito Iwai', 'Mutsumi Nishida', 'Fumihiko Hattanda', 'Saori Nishio', 'Yusuke Kudo', 'Naoki Yamashita', 'Takanori Teshima'],
        'tonzilitida-a-riziko-iga-nefropatie' => ['Jong Seung Kim', 'Ji Won Yang', 'Min Gu Kang', 'Jae Seok Jeong', 'Seong Jun Yang', 'Dong Il Choi', 'Hyun Lee', 'Yeon Seok You'],
        'sarkoidoza-granulomatozna-nefritida-dialyza' => ['Ning Ding', 'Jie Zhang', 'Yumei Qiu', 'Yi Fang', 'Weichun He'],
        'revaskularizacia-ohrozena-koncatina-dialyza' => ['Zongtai Li', 'Lefan Hu', 'Yongquan Gu'],
        'fragmentovany-qrs-hemodialyza-kardiovaskularne-prihody' => ['Günkut Arslan', 'Mehmet Ası Oktan', 'Cihan Heybeli', 'Dayimi Kaya', 'Ahmet Aykut Sifil'],
        'anca-vaskulitidy-statisticka-krehkost-studii' => ['Vanja Ivković', 'Annette Bruchfeld', 'Lauren Floyd', 'Sarah Soyeon Oh', 'Peong Gang Park', 'Kate I Stevens', 'Jae Il Shin', 'Andreas Kronbichler'],
        'albuminuria-serove-bielkoviny-diabetes-oblickove-prihody' => ['Balamurugan Tangiisuran', 'Sok Cin Tye', 'Hetal Shah', 'Andrzej Galecki', 'James P Lash', 'Tom H Greene', 'Andrzej S Krolewski', 'Alessandro Doria'],
        'dapagliflozin-zapalove-biomarkery-dapa-ckd' => ['Erik Moedt', 'Hiddo J L Heerspink', 'Pam Gottschal', 'Peter J Greasley', 'Marc S Sabatine', 'Peter Rossing', 'David C Wheeler', 'Stephan J L Bakker', 'Steven G Coca'],
        'zivy-darca-adaptacia-filtracie-velkost-prijemcu' => ['Brian J Nankivell', 'Andrew F P Chicco', 'Meena Shingde', 'Harry Robertson', 'Jennifer Li', 'Simon M Gruenewald'],
        'obavy-z-pohybu-domaca-peritonealna-dialyza' => ['Aimin Qiao', 'Yan Wang', 'Yuanyuan Zhang', 'Guanglei Chen', 'Haihua Bu', 'Zhihao Zhang', 'Yaping Cai', 'Kaifu Zheng'],
        'albuminuria-uacr-workshop-nkf-impact' => ['Hiddo J L Heerspink', 'Lesley Inker', 'Niels Jongs', 'Sean J Barbour', 'Jonathan Barratt', 'J M Beernink', 'Morgan Grams', 'Bengt Fellstrom', 'Kei Fukami', 'William G Herrington', 'W Greg Miller', 'Peter Rossing', 'Joseph Vassalotti', 'Kerry Willis', 'Ron Gansevoort'],
        'prijem-soli-bq123-proteinuria' => ['Dan Pugh', 'Gavin B Chapman', 'Victoria James', 'Alexandra Armstrong', 'Fiona A Chapman', 'Vanessa Melville', 'Lorraine Bruce', 'Jane Goddard', 'David J Webb', 'Matthew A Bailey', 'Neeraj Dhaun'],
        'priechodnost-fistuly-a-stepu-sietova-metaanalyza' => ['Yiwei Shang', 'Danna Zheng', 'Ran He', 'Qikai Luo', 'Shaoting Wang', 'Yourou Zhou', 'Weiye Lin', 'Qing He', 'Juan Jin', 'Qiang He'],
        'zavazny-relaps-anca-vaskulitidy-a-zlyhanie-obliciek' => ['Victor Milon', 'Clément Samoreau', 'Alice Desouche', 'Nicolas Fage', 'Charlotte Boud\'hors', 'Assia Djema', 'Nicolas Henry', 'Samuel Wacrenier', 'Jean-Philippe Coindre', 'Giorgina Barbara Piccoli', 'Elsa Vabret', 'Cécile Martin', 'Philippe Gatault', 'Emeline Vinatier', 'Jérémie Riou', 'Marie-Christine Copin', 'Jean-François Augusto', 'Benoît Brilland', 'Maine-Anjou Registry Research Group'],
        'pgnmid-monotypove-depozita-navrh-klasifikacie' => ['Samih H Nasr', 'Christophe Sirac', 'Vincent Javaugue', 'Lihong Bu', 'Vivette D D\'Agati', 'Angela Dispenzieri', 'Virginie Royal', 'Efstathios Kastritis', 'Nelson Leung', 'behalf of the International Kidney and Monoclonal Gammopathy Research Group'],
        'olej-v-stredomorskej-strave-a-uzivanie-nalacno' => ['Sahar Dadkhah Tehrani', 'Amirhossein Ramezani Ahmadi', 'Narges Sadeghi', 'Mahdi Keshani'],
        'rezistentna-hypertenzia-retencia-sodika-pathway-2' => ['Bryan Williams', 'Thomas M MacDonald', 'Steve V Morant', 'David J Webb', 'Peter Sever', 'Gordon T McInnes', 'Ian Ford', 'J Kennedy Cruickshank', 'Mark J Caulfield', 'Sandosh Padmanabhan', 'Isla S Mackenzie', 'Jackie Salsbury', 'Morris J Brown', 'British Hypertension Society programme of Prevention And Treatment of Hypertension With Algorithm based Therapy (PATHWAY) Study Group'],
        'vzostup-kreatininu-imunitne-kontrolne-body' => ['Sree Manasa Puttamreddy', 'Yumna Khalid', 'Ketki Tendulkar', 'Apar Kishor Ganti'],
        'mykofenolat-zavazna-iga-nefropatia-spanielska-kohorta' => ['Efrain Tatis', 'Sara Nuñez-Delgado', 'Federico Yandian', 'Juan León Román', 'Marina López', 'Sheila Bermejo', 'Irene Agraz', 'Natalia Ramos', 'María Alejandra Gabaldón', 'Laia Sans', 'Tiffany Alvarez', 'Ehimy Suárez Barajas', 'Oriol Bestard', 'María José Soler'],
        'meranie-visceralneho-tuku-opakovane-vysetrenia' => ['A A Olenick', 'E L Melanson', 'P Shanbhag', 'M H Mahi', 'W M Kohrt'],
        'afaticke-zachvaty-hyponatriemia-encefalitida-lgi1' => ['Aima Hameed', 'Jyotsna Kakarla', 'Siddhi A Gaunekar', 'Akshayaa K Aggarawal', 'Ajmal Raoof'],
        'neumyselny-ubytok-hmotnosti-onkologicka-diagnoza' => ['Brian D Nicholson', 'Pradeep Virdee', 'Paul Aveyard', 'Sarah J Price', 'F D Richard Hobbs', 'Constantinos Koshiaris', 'Willie Hamilton'],
        'robin-citrat-predilucna-hemodiafiltracia-krvacanie' => ['Olivier Moranne', 'Marion Gerbal', 'Sihame Chkair', 'Sylvain Cariou', 'Julien Prouvot', 'Pascal Reboul', 'Emilie Pambrun', 'Thierry Chevallier', 'Zihad Messikh'],
        'drenaz-lozka-transplantovanej-oblicky-reoperacie' => ['Josephine Papet', 'Emilien Seizilles de Mazancourt', 'Fayek Taha', 'Anna Goujon', 'Adrien Beretta', 'Lionel Badet', 'Laure Bettler', 'Cécile Champy', 'Pascal Eschwege', 'Agate Escoffier', 'Arthur Galano', 'Tiphaine Ghesthem', 'Charlotte Joncour', 'Clément Larose', 'Alexandre Lemaire', 'Gautier Marcq', 'Xavier Matillon', 'Adrien Panis', 'Arthur Peyrottes', 'Maxime Pues', 'Philippe De Sousa', 'Gautier Stempfer', 'Marc-Olivier Timsit', 'Marine Uhl', 'Thibaut Waeckel', 'Kevin Kaulanjan', 'Guillaume Defortescu', 'Hugo Dupuis'],
        'protidostickova-liecba-tromboza-fistuly' => ['Rizky Andhika', 'Indra Wijaya', 'Rizqa Adinda Syakira'],
        'vzdialene-monitorovanie-detska-peritonealna-dialyza' => ['Ayşe Seda Pınarbaşı', 'Yeşim Özdemir Atikel', 'Beltinge Demircioğlu Kılıç', 'Mehtap Akbalık Kara', 'Aysun Karabay Bayazıt', 'Seha Saygılı', 'Sibel Yel', 'Sevcan A Bakkaloğlu'],
        'postdilucna-hdf-dosiahnuty-konvekcny-objem' => ['X Wang', 'D K Jiang', 'K Y Li', 'N Zhu', 'L L Yang', 'W Zeng', 'X H Yue', 'Y N Deng', 'Y X Niu', 'X H Liang', 'P Wang'],
        'finerenon-spironolakton-oblickove-prihody' => ['Ssu-Yu Pan', 'Fan-Yu Chen', 'Szu-Han Chen', 'Yu-Hsuan Lee', 'Chi-Jung Huang', 'Shu-Mei Yang', 'Yun-Yu Chen', 'Hao-Min Cheng'],
        'finerenon-spironolakton-novovzniknute-srdcove-zlyhavanie' => ['Chih-Ning Chen', 'Chung-An Wang', 'Jui-Yi Chen', 'Vin-Cent Wu'],
        'grapefruit-expozicia-takrolimu-envarsus' => ['Adekunle Alabi', 'Janice S Kerr', 'Mita Shah', 'Adnan Khan', 'Joseph D Ma', 'Raymond T Suhandynata', 'Jeremiah D Momper', 'Shirley M Tsunoda'],
        'dialyzacne-studie-v-klinickych-odporucaniach' => ['Katherine L Hull', 'Sherna Adenwalla', 'Victoria Cluley', 'Laura Gray', 'Matthew P M Graham-Brown', 'Daniel S March', 'Rahma Said', 'James O Burton'],
        'pleuroperitonealny-unik-peritonealna-dialyza' => ['Vincent Li', 'Matthew J Oliver', 'Massimo Nardone', 'Jiayi Bian', 'Alix Clarke', 'Robert R Quinn'],
        'hypomagneziemia-regionalna-citratova-antikoagulacia' => ['Francesca Di Mario', 'Giuseppe Regolisti', 'Maria Chiara Pacchiarini', 'Paolo Greco', 'Caterina Maccari', 'Tommaso Di Motta', 'Brenda Menegazzo', 'Enrico Fiaccadori', 'Umberto Maggiore'],
        'trombocyty-pri-ecmo-a-kontinualnej-nahrade-funkcie-obliciek' => ['Jung Uk Woo', 'YoHan Bae', 'Sungsil Yoon', 'Woo Sung Jang', 'Yun Seok Kim', 'Jae Bum Kim', 'Hee Jeong Lee', 'Jonghoon Yoo', 'Kyungsub Song'],
        'fosfatove-nahradne-roztoky-crrt' => ['Lu Jin', 'Zhifeng Zhou', 'Qing Xu', 'Fang Wang', 'Kun Chen', 'Xiaobo Huang', 'Mengchang Yang', 'Faming He', 'Zhiyong Peng', 'Zhanguo Liu', 'Deliang Wen', 'Youli Tang', 'Ping Feng', 'Ling Zhang'],
        'biotin-hemodialyza-parathormon-vitamin-d' => ['Richard A. Plasse', 'Stephen W. Olson', 'Christina M. Yuan', 'Robert Nee'],
        'prchave-biomarkery-moc-dych-diagnostika' => ['Marta Zaraska'],
        'ai-ekg-monitorovanie-tazkej-hypokaliemie' => ['Nancy A. Melville'],
        'asundexian-fda-sekundarna-prevencia-mozgovej-prihody' => ['Megan Brooks'],
        'diabetes-nad-hba1c-srdce-oblicky-metabolicke-riziko' => ['Kevin Fernando'],
        'po-glp1-liecbe-udrzanie-hmotnosti' => ['Nancy A. Melville'],
        'asn-2026-glomerularne-choroby-predbezne-vysledky' => ['Brad H. Rovin'],
        'asn-2026-iga-nefropatia-komplement-klinicka-prax' => ['Jeffrey M. Turner'],
        'looksmaxxing-mladi-muzi-rizika-klinicky-rozhovor' => ['Alison Palkhivala'],
        'dlhsi-spanok-diabetes-albuminuria-kohorta' => ['Batya Swift Yasgur'],
        'retatrutid-semaglutid-predbezne-vysledky-transcend-t2d-2' => ['Anne L. Peters'],
        'fibrilacia-predsieni-ckd-liecba' => ['Caroline Schneppe', 'Gunnar H Heine', 'Ingo Eitel', 'Marie Evans', 'Lukas Urbanek', 'Wolfgang Winkelmayer', 'An S De Vriese'],
        'egfr-kreatinin-cystatin-c-akutny-koronarny-syndrom' => ['Cristina García Majado', 'Cristina Baldeón Conde', 'Emilio Rodrigo Calabia', 'José Enrique Pasache Chong', 'Gema Fernández Fresnedo', 'Juan Carlos Ruiz', 'José Luis Hernández'],
        'draslik-fosfor-pridavne-latky-ckd' => ['Annabel Biruete', 'Csaba P Kovesdy'],
        'papilarna-nekroza-napodobnujuca-kamen' => ['Parthiban Palanivel', 'Deepak Dubey', 'Mahesha Vankalakunti'],
        'druhe-antihypertenzivum-ckd-tiazid-observacna-studia' => ['L Parker Gregg', 'Aaron Perkins', 'Hui Yang', 'Christine Vu', 'Vijay Nambi', 'Wolfgang C Winkelmayer', 'S Susan Hedayati', 'Sankar D Navaneethan', 'Carlos A Alvarez'],
        'rituximab-iga-nefropatia-rita' => ['Yan Ouyang', 'Hong Ren', 'Weiming Wang', 'Na Liu', 'Beiyan Bao', 'Hua Li', 'Xiaoling Xiong', 'Jian Li', 'Duolao Wang', 'Qinjie Weng', 'Chaohui Wang', 'Jingyuan Xie', 'Nan Chen'],
        'szc-titracia-raasi-ckd-hfref-lift' => ['Debasish Banerjee', 'Mahrukh Ali', 'Ella Tumelty', 'Daniel Murphy', 'Hilary Warrens', 'Simran Parmar', 'Thomas McNally', 'Tony Lopez', 'Sharirose Abat', 'Riny Paul', 'Sabba Hussain', 'Souradip Mookerjee', 'Isaac Chung', 'Irina Chis Ster', 'Lisa Anderson'],
        'ischemia-ckd-extend-osemrocne-prezivanie' => ['Sripal Bangalore', 'David J Maron', 'Rebecca Anthopolos', 'Harmony R Reynolds', 'Yifan Xu', 'Michelle Chang', 'Stephanie Boumakis', 'Jose Lopez-Sendon', 'Roxy Senior', 'Shaun G Goodman', 'Sean M O\'Brien', 'Jerome L Fleg', 'Judith S Hochman', 'ISCHEMIA-CKD EXTEND Research Group'],
        'finerenon-fsgs-find-ckd-podskupina' => ['Hiddo J L Heerspink', 'Brendon L Neuen', 'Rajiv Agarwal', 'David Z I Cherney', 'Carolyn S P Lam', 'Katherine R Tuttle', 'Christoph Wanner', 'Pantelis Sarafidis', 'Glenn M Chertow', 'Tim Friede', 'Jonathan Barratt', 'Jürgen Floege', 'Alfredo Chew-Wong', 'Vladimir Dobronravov', 'Susanne B Nicholas', 'Hirokazu Okada', 'David Packham', 'Pablo E Pergola', 'Marijn M Speeckaert', 'Shuifu Tang', 'Niels Jongs', 'J David Smeijer', 'Carolina Aldworth', 'Mario Berger', 'Meike Brinker', 'Rania Dayoub', 'Marina Yael Finkelsztein', 'Aidan MacNamara', 'Patrick Schloemer', 'Vlado Perkovic', 'FIND-CKD Investigators'],
        'ibuprofen-akutne-poskodenie-obliciek-hospitalizovani' => ['Haedi E. Thelen', 'Luke J. Keele', 'Christina Brotman', 'Michael G. S. Shashaty', 'Todd A. Miano'],
        'semaglutid-oblickove-vysledky-flow' => ['Vlado Perkovic', 'Katherine R Tuttle', 'Peter Rossing', 'Kenneth W Mahaffey', 'Johannes F E Mann', 'George Bakris', 'Florian M M Baeres', 'Thomas Idorn', 'Heidrun Bosch-Traberg', 'Nanna Leonora Lausvig', 'Richard Pratley'],
        'semaglutid-oblickove-vysledky-select' => ['Helen M Colhoun', 'Ildiko Lingvay', 'Paul M Brown', 'John Deanfield', 'Kirstine Brown-Frandsen', 'Steven E Kahn', 'Jorge Plutzky', 'Koichi Node', 'Alexander Parkhomenko', 'Lars Rydén', 'John P H Wilding', 'Johannes F E Mann', 'Katherine R Tuttle', 'Thomas Idorn', 'Naveen Rathor', 'A Michael Lincoff'],
        'peroralny-semaglutid-soul' => ['Johannes F E Mann', 'Nikolaus Marx', 'John E Deanfield', 'Scott S Emerson', 'Silvio E Inzucchi', 'Darren K McGuire', 'Sharon L Mulvagh', 'Rodica Pop-Busui', 'Neil R Poulter', 'Mads D M Engelmann', 'G Kees Hovingh', 'Nicolas Belmar', 'Thomas Idorn', 'Ole Kleist Jeppesen', 'Andreas L Birkenfeld', 'Aslam Amod', 'Boris Mankovsky', 'Cyrus Desouza', 'Juan J Gorgojo-Martinez', 'Rosario Arechavaleta', 'Shih-Te Tu', 'John B Buse', 'SOUL Study Group*'],
        'semaglutid-select-flow-soul' => ['Johannes F E Mann', 'Sunil V Badve', 'Florian M M Baeres', 'Nicolas Belmar', 'Kirstine Brown-Frandsen', 'John B Buse', 'Helen M Colhoun', 'John E Deanfield', 'Mads D M Engelmann', 'G Kees Hovingh', 'Thomas Idorn', 'A Michael Lincoff', 'Ildiko Lingvay', 'Kenneth W Mahaffey', 'Darren K McGuire', 'Richard E Pratley', 'Søren Rasmussen', 'Peter Rossing', 'Naveed Sattar', 'Katherine R Tuttle', 'Vlado Perkovic'],
        'obezita-tukove-tkanivo-ckd' => ['Megan Brooks', 'Harold Edward Bays', 'Catherine Varney', 'Lydia Alexander', 'Jennifer Ng', 'Justin Tondt', 'Christopher Weber', 'Sandra Christensen', 'Karlijn Burridge', 'Carolynn Francavilla', 'Shagun Bindlish', 'Bharti Shetye', 'Marisa Censani'],
        'pots-po-covide-a-ckd' => ['Laurie Tarkan'],
        'hs-crp-riziko-ckd' => ['Faizan Mazhar', 'Minjung Han', 'Katherine R Tuttle', 'Aurora Caldinelli', 'Magnus Fugger', 'Sofia Gerward', 'Jimmi Mathisen', 'Brendon L Neuen', 'Marie Evans', 'Juan-Jesus Carrero'],
        'sglt2-starsi-pacienti-ckd' => ['Nancy A. Melville'],
        'buducnost-dialyzy' => ['Ute Eppinger'],
        'diabetes-2-typu-ckd-regards' => ['Xingsheng Li', 'Javier A Jurado Vélez', 'Nita Kanney', 'Archie Landrum', 'Lloyd J Edwards', 'Orlando M Gutierrez', 'D Leann Long', 'Bertha Hidalgo'],
        'nespavost-denna-spavost-ckd-rein' => ['Bénédicte Stengel', 'Emilie Moutard', 'Marie Metzger', 'Isabelle Jaussent', 'Aghilès Hamroun', 'Solène M Laville', 'Abdou Omorou', 'Denis Fouque', 'Ziad A Massy', 'Roberto Pecoits-Filho', 'Luc Frimat', 'Natalia Alencar de Pinho', 'Sophie Liabeuf'],
        'epimer-vitaminu-d-tuhost-tepien-ckd' => ['Monique O Campos', 'Chien-Yao Sun', 'Heather N Burney', 'Yang Li', 'Gayatri Narayanan', 'Olivia Carlton', 'Tzong-Shi Lu', 'Glenville Jones', 'Martin Kaufmann', 'Stephen M S Ting', 'Daniel Zehnder', 'Thomas Hiemstra', 'Kenneth Lim'],
        'adpkd-kreatinin-cystatin-c-pokles-filtracie' => ['Gopala Rangan'],
        'styri-piliere-diabetes-ckd-g4-g5' => ['Masayuki Yamanouchi', 'Naoki Sawa', 'Kengo Furuichi', 'Takashi Wada'],
        'molekularna-hla-nezhoda-eplety-transplantacia-oblicky' => ['Suzanne Bezstarosti', 'Aleksandar Senev', 'Anna B Morris', 'Sebastiaan Heidt'],
        'osteoporoza-po-transplantacii-oblicky' => ['Aschariya Wipattanakitcharoen', 'Tanun Ngamvichchukorn', 'Sirinatta Prachathai', 'Kullaya Takkavatakarn', 'Kearkiat Praditpornsilpa', 'Paweena Susantitaphong'],
        'peritonealna-dialyza-roztok-sodik-126' => ['Masaaki Nakayama', 'Hiroaki Takahashi', 'Hideka Hosaka', 'Fumiyo Uosaki', 'Yasuhiko Ito', 'Hidetomo Nakamoto'],
        'spironolakton-finerenon-ckd-sietova-metaanalyza' => ['Berfu Korucu', 'Ayse Colak', 'Reem Mustafa', 'Amy Earley', 'David C Wheeler'],
        'implantat-echo-elektricka-regulacia-glykemie-nefrologia' => ['Debasis Maity', 'Preetam Guha Ray', 'Peter Buchmann', 'Ghislaine Charpin-El Hamri', 'Martin Fussenegger'],
        // Pôvodná štúdia Prepare for Kidney Care, Lancet 2026, PMID 42982076.
        'dialyza-konzervativna-starostlivost-starsi-prepare-kidney-care' => ['Fergus J Caskey', 'Jo Worthington', 'Yumeng Liu', 'Stephanie J MacNeill', 'Leila Rooshenas', 'Kirsty Garfield', 'Jessica Frost', 'Alexandra Soundy', 'Helen Winton', 'Karen Alloway', 'Yoav Ben-Shlomo', 'Áine Burns', 'Joseph Chilcot', 'Jos Darling', 'Simon J Davies', 'Ken Farrington', 'Andy Gibson', 'Barnaby Hole', 'Samantha Husbands', 'Rachel Johnson', 'Richard Huxtable', 'Emma Murphy', 'Fliss E M Murtagh', 'Yuta Nakano', 'Hugh Rayner', 'Caoimhe T Rice', 'Paul Roderick', 'Lucy E Selman', 'Jodi Taylor', 'Alba X Realpe', 'Chris Salisbury', 'Joanna Coast', 'Jenny L Donovan', 'J Athene Lane'],
        // JAMA Medical News, DOI 10.1001/jama.2026.19959; autorka overená v PubMed.
        'kidney-week-2026-sglt2-darcovstvo-anemia-hyperkaliemia' => ['Jennifer Abbasi'],
        // Autorka spracovaného článku Medscape Medical News „Physicians Spend More Time
        // on Paperwork Than With Patients: The Squeeze of Invisible Work“ (21. 10. 2026) –
        // byline overený z verejne dostupnej stránky zdroja 2026-10-30.
        'administrativna-zataz-lekarov-dokumentacia-vyhorenie' => ['Lambeth Hochwald'],
        // Autori globálnych odporúčaní ISH 2026, doi 10.1097/HJH.0000000000004451 (PMID 42909506).
        // Trinásť bibliografických autorov z Crossref a PubMed 2026-10-28. Ďalších 24 mien
        // v zázname PubMed sú recenzenti uvedení v abstrakte, nie spoluautori.
        'ish-2026-hypertenzia-chronicka-choroba-obliciek' => ['George S. Stergiou', 'Kazuomi Kario', 'Dagnovar Aristizabal', 'Hind Beheiry', 'Myeong-Chan Cho', 'Débora Simões Almeida Colombari', 'Hiroshi Itoh', 'Tazeen H. Jafar', 'Erika Jones', 'Yan Li', 'Cesar A. Romero', 'U. Muscha Steckelings', 'Bryan Williams'],
        // Autori pilotnej RCT JASN 2026, doi 10.1681/ASN.0000001271 (PMID 42925875) –
        // 12 mien overených cez PubMed eutils a Crossref 2026-10-28.
        'empagliflozin-adpkd-pilotna-studia' => ['Stephen L. Seliger', 'Berenice Gitomer', 'Zhiying You', 'Wei Wang', 'Anna Ostrow', 'Emily Andrews', 'Charalett Diggs', 'Diana George', 'Miranda West', 'Kristen L. Nowak', 'Terry Watnick', 'Michel Chonchol'],
        'hdf-convince-vysledky-hlasene-pacientmi' => ['Krister Cromm', 'Felix Fischer', 'Giovanni Pellegrino', 'Robin W M Vernooij', 'Leili Riazy', 'Claudia Barth', 'Peter J Blankestijn', 'Michiel L Bots', 'Bernard Canaud', 'Andrew Davenport', 'Jörgen Hegbrant', 'Mark Woodward', 'Matthias Rose', 'Giovanni F M Strippoli'],
        // Autor spracovaného redakčného prehľadu Medscape Medical News (14. 10. 2026) –
        // byline overený z verejne dostupnej stránky zdroja 2026-10-19.
        'longevity-normalne-vysledky-cielene-testovanie-ckd' => ['Julie Peck'],
        // Autori primárnej práce Clin Interv Aging 2026, doi 10.2147/CIA.S623634 (PMID 42829622) –
        // 10 mien overených cez Crossref a PubMed 2026-10-20.
        'aki-rizikovy-model-starsi-zlyhavanie-srdca' => ['Mingyu Liu', 'Dongxia Qiu', 'Shuang Qiu', 'Wanqing Huang', 'Lemuge Qi', 'Jinjie Zhou', 'Xiaolan Gong', 'Yongyuan Tao', 'Jiuxu Bai', 'Ning Cao'],
        // Autori primárnej štúdie VIDEO-KD, JAMA Intern Med 2026, doi 10.1001/jamainternmed.2026.5989
        // (PMID 42911803) – 20 mien v pôvodnom poradí, overených cez Crossref a PubMed 2026-10-28.
        'video-kd-podpora-rozhodovania-starsi-pokrocila-ckd' => ['Angelo E. Volandes', 'Joshua R. Lakin', 'Yuchiao Chang', 'Charlotta Lindvall', 'Lisa M. Quintiliani', 'Andrew L. Lundquist', 'Annie Liu', 'Manjula Kurella Tamura', 'Mark Unruh', 'Susan P. Y. Wong', 'Aretha Delight Davis', 'Cynthia Garde', 'Lori Henault', 'Upeka Samarakoon', 'Amresh Hanchate', 'Ernest Mandel', 'Jamie A. Green', 'Kyla Lawson', 'Seth N. Randa', 'Michael K. Paasche-Orlow'],
        // Prednasajuci vzdelavacej aktivity ReachMD / Global Learning Collaborative
        // (uvolnene 31. 8. 2026) – byline overeny priamo z verejneho prepisu 2026-10-20.
        'iga-nefropatia-skryty-priebeh-oneskorena-diagnostika' => ['Jonathan Barratt'],
        // Autori primárnej randomizovanej štúdie SoBic (Sci Rep 2026, doi 10.1038/s41598-026-68492-9) –
        // 10 mien overených z plného textu a metadát vydavateľa 2026-10-18.
        'metabolicka-acidoza-ckd-vyssi-vs-nizsi-ciel-hydrogenuhlicitanu-sobic' => ['Martina Gaggl', 'Christof Aigner', 'Alexandra Repitz', 'Sonja Riesenhuber', 'Christopher Sliber', 'Moritz Madern', 'Andreas Gleiss', 'Melanie Fraunschiel', 'Alice Schmidt', 'Gere Sunder-Plassmann'],
        // Autor spracovaného redakčného komentára CJASN 2026, doi 10.2215/CJN.0000001255
        // (PMID 42853623) – overené cez PubMed eutils 2026-10-15.
        'genomicke-testovanie-nefrologia-vytaznost-implementacia' => ['Xavier F. Vela Parada'],
        'glukozamin-kognitivny-pokles-bezpecnostny-signal-nefrologia' => ['Megan Brooks'],
        'psychicka-tiesen-dusevna-porucha-nefrologia' => ['Temitope Ogundare'],
        'neziaduce-ucinky-statinov-dokazy-nefrologia' => ['Michael van den Heuvel'],
        'periferne-arteriove-ochorenie-prognoza-starsi-prijemcovia-oblicky' => ['Elsa Vabret', 'Juliette Piveteau', 'Mathilde Lassalle', 'Fatouma Dupuytren Toure', 'Jean-Baptiste Beuscart', 'Cécile Couchoud', 'Cécile Vigneau', 'Sahar Bayat-Makoei'],
        'znizenie-antihypertenziv-krehky-senior-retreat-frail' => ['Athanase Benetos', 'Sylvie Gautier', 'Anne Freminet', 'Alice Metz', 'Carlos Labat', 'Ioannis Georgiopoulos', 'François Bertin-Hugault', 'Jean-Baptiste Beuscart', 'Olivier Hanon', 'Patrick Karcher', 'Patrick Manckoundia', 'Jean-Luc Novella', 'Abdourahmane Diallo', 'Eric Vicaut', 'Patrick Rossignol'],
        'claudiny-nefrolitiaza-geneticke-asociacie' => ['Iris Y Liu', 'Jenna Haverfield', 'Elby MacKenzie', 'Line Dufresne', 'Aimee K Ryan', 'James C Engert', 'Indra R Gupta'],
        'uacr-upcr-prognosticka-informacia-ckd' => ['Ashish Verma', 'Insa M Schmidt', 'Sophie E Claudel', 'Sushrut S Waikar'],
        'biopsia-obliciek-glomerularne-ochorenia' => ['Tomasz Stompór', 'Justyna Zbrzeźniak-Suszczewicz'],
        'hydralazin-lupus-vaskulitida-pancytopenia-dic' => ['Yangming Cao'],
        // Autori spracovaného komentára/transkriptu Medscape Psychiatry z 5. 10. 2026.
        'rastuce-pocty-diagnoz-pas-nefrologicka-prax' => ['Stephen M. Strakowski', 'Catherine Lord', 'Fred R. Volkmar'],
        'rosuvastatin-rabdomyolyza-aki-dialyza' => ['Luiza Mendonça Pessoa de Melo', 'Mauro de Deus Passos', 'Dilson Palhares Ferreira'],
        'vysetrenie-hematurie-nefrologicka-prax-algoritmus' => ['Megan Prochaska', 'Luke F. Reynolds', 'Anna Zisman'],
        'esc-era-2026-kardiorenalne-odporucania' => ['Kevin Damman', 'Jozine M ter Maaten', 'Kaitlin J Mayne', 'Davide Bolignano', 'Elizabeth M Brown', 'Bruno R da Costa', 'Anna Dagre', 'Ron T Gansevoort', 'Cristina Gavina', 'Andreas Goette', 'Diana A Gorog', 'Nina Nikolova Gotcheva', 'Marta Kaluzna-Oleksy', 'Dearbhla M Kelly', 'Oleksii Korzh', 'Jennifer S Lees', 'Olivia Manfrini', 'Pieter Martens', 'Julio Nunez', 'Eugenio Stabile', 'Isabella Sudano', 'Marieta P Theodorakopoulou', 'Simon Winther', 'William G Herrington'],
        // Menovaní členovia pracovnej skupiny ESC 2026 pre srdcové zlyhávanie
        // (PMID 42661420, doi 10.1093/eurheartj/ehag100) – 23 mien overených
        // cez PubMed eutils, Crossref a oficiálny súbor snímok ESC 2026-09-24.
        'esc-2026-srdcove-zlyhavanie-nefrologicky-pohlad' => ['Lars Køber', 'Marianna Adamo', 'Anne-Christine Ruwald', 'Daniela Tomasoni', 'Lisa J. Anderson', 'Charlotte Andersson', 'Jasper J. Brugts', 'Ovidiu Chioncel', 'Erwan Donal', 'Peter Ferdinandy', 'Pardeep S. Jhund', 'Francisco Leyva', 'Roberto Lorusso', 'Michael Madigan', 'Wilfried Mullens', 'Stefania Paolillo', 'Nicola Ryan', 'Maggie Simpson', 'Holger Thiele', 'Jens Jakob Thune', 'Emeline M. Van Craenenbroeck', 'Linda W. Van Laake', 'Mariette Verbakel'],
        '12-knih-lekar-choroba-pacient-narativna-medicina' => ['Ted Spiker'],
        '5-kritickych-chyb-manazment-ckm-syndromu-nefrologia' => ['Lisa O\'Mary'],
        // Jediný autor spracovanej práce Federal Practitioner 2026;43(Suppl 3):e1-e5
        // (doi 10.12788/fp.0744), overený cez plný text a Crossref 2026-09-24.
        '60-minutova-infuzia-dextranu-zeleza-bezpecnost-prax' => ['Jay Tieri'],
        'ai-nefrologia-hands-on-primer-klinicka-integracia' => ['Noppawit Aiumtrakul', 'Arjunmohan Mohan', 'Harshil A. Fichadiya', 'Wisit Cheungpasitporn'],
        'ai-scribe-pravne-nastrahy-ambulancia-nefrologia' => ['Ericka L. Adler'],
        'alogliptin-dpp4-inhibitory-oblickove-vysledky-diabetes' => ['Stacey M. Sklepinski', 'Jeph Herrin', 'Joshua J. Neumiller', 'Eric C. Polley', 'Kavya Sindhu Swarna', 'Yihong Deng', 'Rodolfo J. Galindo', 'Guillermo E. Umpierrez', 'Joseph S. Ross', 'Juan P. Brito', 'Victor M. Montori', 'Mindy M. Mickelson', 'Rozalina G. McCoy'],
        'ambulantna-parenteralna-antimikrobialna-liecba-opat' => ['Ann L. Noble', 'Sanjay Patel', 'Ellie Birnie', 'Eileen Dorgan', 'Oyewole C. Durojaiye', 'Caroline Emilie', 'Achyut Guleri', 'Helen Green', 'Sara Hedderwick', 'Lucy Hinds', 'Monica V. Mahoney', 'Katie McIntyre', 'Fekade B. Sime', 'Owen Seddon', 'Julie Statham', 'Marie Woodley', 'Mark Gilchrist', 'R. Andrew Seaton'],
        'anemia-ckd-2026-prakticky-algoritmus-esa-hif-phi' => ['Diana I. Jalal', 'Nisha Bansal', 'Monique E. Cho', 'Steven Fishbane', 'Orlando M. Gutierrez', 'Csaba P. Kovesdy', 'Abhijit Kshirsagar', 'Bruce Spinowitz', 'Jay Wish'],
        'anemia-ckd-checklist-a4-hd-nonhd' => ['Diana I. Jalal', 'Nisha Bansal', 'Monique E. Cho', 'Steven Fishbane', 'Orlando M. Gutierrez', 'Csaba P. Kovesdy', 'Abhijit Kshirsagar', 'Bruce Spinowitz', 'Jay Wish'],
        'anemia-ckd-checklist-kdigo-2026-kdoqi' => ['Diana I. Jalal', 'Nisha Bansal', 'Monique E. Cho', 'Steven Fishbane', 'Orlando M. Gutierrez', 'Csaba P. Kovesdy', 'Abhijit Kshirsagar', 'Bruce Spinowitz', 'Jay Wish'],
        'anemia-ckd-dialyza-ambulancia-checklist' => ['Diana I. Jalal', 'Nisha Bansal', 'Monique E. Cho', 'Steven Fishbane', 'Orlando M. Gutierrez', 'Csaba P. Kovesdy', 'Abhijit Kshirsagar', 'Bruce Spinowitz', 'Jay Wish'],
        'anemia-ckd-kdigo-2026-kdoqi-komentar' => ['Diana I. Jalal', 'Nisha Bansal', 'Monique E. Cho', 'Steven Fishbane', 'Orlando M. Gutierrez', 'Csaba P. Kovesdy', 'Abhijit Kshirsagar', 'Bruce Spinowitz', 'Jay Wish'],
        'atacicept-trutakna-iga-nefropatia-fda-proteinuria' => ['Siddhi Mahatole', 'Puyaan Singh'],
        // Autori spracovanej práce J Nephrol 2026, doi 10.1093/joneph/aajag121 (PMID 42598914) -
        // 10 mien overených cez PubMed eutils a Crossref 2026-08-23.
        'anti-pla2r-trombozy-membranozna-nefropatia-hypoalbuminemia' => ['Ayman Al Jurdi', 'Christopher El Mouhayyar', 'Karim Yatim', 'Orhan Efe', 'Saif A. Muhsin', 'Leonardo V. Riella', 'Reza Zonozi', 'Karen Laliberte', 'John L. Niles', 'Anushya Jeyabalan'],
        'antimikrobialna-rezistencia-infekcie-mocovych-ciest-nefrologia' => ['Sibylle von Vietinghoff', 'Olga Shevchuk', 'Ulrich Dobrindt', 'Daniel Robert Engel', 'Selina K. Jorch', 'Christian Kurts', 'Thomas Miethke', 'Florian Wagenlehner'],
        'bartterov-syndrom-diagnostika-geneticke-formy-liecba' => ['Martin Konrad', 'Tom Nijenhuis', 'Gema Ariceta', 'Aurelia Bertholet-Thomas', 'Lorenzo A. Calò', 'Giovambattista Capasso', 'Francesco Emma', 'Karl P. Schlingmann', 'Mandeep Singh', 'Francesco Trepiccione', 'Stephen B. Walsh', 'Kirsty Whitton', 'Rosa Vargas-Poussou', 'Detlef Bockenhauer'],
        'betablokatory-ckd-bez-kardiovaskularneho-ochorenia' => ['Seung Hyun Han', 'Mina Kim', 'Jungkuk Lee', 'Sang Youb Han'],
        'c3-glomerulopatia-c3g-liecba-inhibicia-komplementu' => ['Manuel Praga', 'Richard J. Smith', 'Andrew S. Bomback'],
        'cas-tlaku-v-cielovom-pasme-srdcove-zlyhavanie-egfr' => ['Bin Wang', 'Jingkuo Li', 'Xinghe Huang', 'Jiamin Liu', 'Xin Zheng', 'Yan Li', 'Mian Li', 'Yu Xu', 'Haibo Zhang'],
        // Autorky spracovanej štúdie J Ren Care 2026;52(3):e70075 (PMID 42522761) - presne dve,
        // overené cez PubMed eutils a Crossref 2026-08-23. Priezvisko druhej autorky je dvojslovné.
        'ckd-ap-pruritus-hemodialyza-prevalencia-meranie' => ['Gülay Turgay', 'Çiğdem Özdemir Eler'],
        'ckd-mozog-kognitivne-poruchy-cievne-poskodenie' => ['Mickaël Bobot'],
        'ckd-pri-diabete-skrining-vrstvena-kardiorenalna-liecba' => ['Paola Fioretto', 'Peter Rossing', 'Hiddo J.L. Heerspink'],
        'ckd-samostatny-faktor-polyfarmacie' => ['Rafael Santamaria', 'Carlos Escobar', 'Ignacio Hernández', 'Beatriz Palacios', 'Unai Aranda', 'Roberto Alcázar'],
        // Autorstvo písacieho výboru usmernenia AHA/ACC/ADA/ASN 2026 (Circulation 2026;154(4):e50-e158,
        // PMID 42263157) — overené v Europe PMC 2026-08-05. Predchádzajúci zoznam obsahoval skomolené
        // krstné mená a šesť mien z iného dokumentu; opravené.
        'ckd-vznik-srdcoveho-zlyhavania-hfpef-svedsky-register' => ['Valeria Valente', 'Lina Benson', 'Carin Corovic Cabrera', 'Raffaele Scorza', 'Felix Lindberg', 'Ida Haugen Löfman', 'Michael Melin', 'Lars H. Lund', 'Giulia Ferrannini', 'Gianluigi Savarese'],
        // Autori spracovaneho prehladu Nature Reviews Nephrology 2026
        // (doi 10.1038/s41581-026-01127-4) - 6 mien overenych cez Crossref
        // a metaudaje vydavatela 2026-09-27; clanok este nemal zaznam v PubMed.
        'ckm-syndrom-mitochondrie-zapal-organy' => ['Shen Li', 'E. Dale Abel', 'Zoltan Arany', 'Joseph A. Baur', 'Liming Pei', 'Katalin Susztak'],
        'ckm-syndrom-stadia-skrining-liecba-usmernenie-2026' => ['Chiadi E. Ndumele', 'Fatima Rodriguez', 'Dave L. Dixon', 'Sadiya S. Khan', 'Debabrata Mukherjee', 'Mandeep Bajaj', 'Sripal Bangalore', 'Biykem Bozkurt', 'Khadijah Breathett', 'Shoa L. Clarke', 'Ian H. de Boer', 'David H. Ellison', 'Lorraine S. Evangelista', 'Sean P. Heffron', 'Dhruv S. Kazi', 'Ambar Kulshreshtha', 'Ildiko Lingvay', 'Cecilia C. Low Wang', 'Claudia A. Mercado', 'John Magaña Morton', 'Ian J. Neeland', 'Neha Pagidipati', 'Tiffany M. Powell-Wiley', 'Janani Rangaswami', 'Goutham Rao', 'Nosheen Reza', 'Anum Saeed', 'Wendy St Peter', 'J. Bradley Starks', 'Madeline Sterling', 'Amy W. Talbot', 'Andrew H. Tran', 'Katherine R. Tuttle', 'Lisa B. VanWagner', 'Amanda R. Vest', 'Salim S. Virani'],
        'ckm-syndrom-usmernenia-acc-aha-ada-asn-nefrologia' => ['Chiadi E. Ndumele', 'Fatima Rodriguez', 'Dave L. Dixon', 'Sadiya S. Khan', 'Debabrata Mukherjee', 'Mandeep Bajaj', 'Sripal Bangalore', 'Biykem Bozkurt', 'Khadijah Breathett', 'Shoa L. Clarke', 'Ian H. de Boer', 'David H. Ellison', 'Lorraine S. Evangelista', 'Sean P. Heffron', 'Dhruv S. Kazi', 'Ambar Kulshreshtha', 'Ildiko Lingvay', 'Cecilia C. Low Wang', 'Claudia A. Mercado', 'John Magaña Morton', 'Ian J. Neeland', 'Neha Pagidipati', 'Tiffany M. Powell-Wiley', 'Janani Rangaswami', 'Goutham Rao', 'Nosheen Reza', 'Anum Saeed', 'Wendy St Peter', 'J. Bradley Starks', 'Madeline Sterling', 'Amy W. Talbot', 'Andrew H. Tran', 'Katherine R. Tuttle', 'Lisa B. VanWagner', 'Amanda R. Vest', 'Salim S. Virani'],
        'cystatin-c-kreatinin-egfr-biomarkery-reumatoidna-artritida' => ['Sho Fukui', 'Lesley A. Inker', 'Leah M. Santacroce', 'Jon T. Giles', 'Katherine P. Liao', 'Joan M. Bathon', 'Daniel H. Solomon'],
        // Menovaní autori štúdie MERCURI-2 (JAMA 2026, doi 10.1001/jama.2026.9268, PMID 42530910) —
        // overené cez PubMed eutils 2026-08-19. Skupinové spoluautorstvo „MERCURI-2 Study Group“
        // nie je v bibliografickom zázname rozvinuté, preto sa jednotliví členovia neuvádzajú.
        'dapagliflozin-kardiochirurgia-aki-mercuri-2' => ['Maartina J. P. Oosterom-Eijmael', 'Abraham H. Hulst', 'Nelson P. Monteiro de Oliveira', 'Ed D. Niesten', 'Nicobert E. Wietsma', 'Bastiaan M. Gerritse', 'Thierry V. Scohy', 'Thijs C. D. Rettig', 'Ferdinand T. F. Snellen', 'Magiel F. Voogd', 'Marc B. Godfried', 'Rients N. de Boer', 'Jeroen Wink', 'Lisa M. M. van der Werff', 'Christa M. Cobbaert', 'L. Renee Ruhaak', 'Susanne Eberl', 'Benedikt Preckel', 'Markus W. Hollmann', 'Jimmy Schenk', 'Jeroen Hermanides', 'Daniel H. van Raalte'],
        // Autori spracovanej sekundárnej analýzy DASH4D (Diabetes Care 2026,
        // doi 10.2337/dc26-1062, PMID 42663510) – 10 mien overených cez PubMed
        // eutils a Crossref 2026-09-24.
        'dash4d-diabetes-2-typu-glykemia-tlak' => ['Michael Fang', 'Dan Wang', 'Casey M. Rebholz', 'Justin B. Echouffo-Tcheugui', 'Christopher Farnsworth', 'Jennifer Powers Carson', 'Christine M. Mitchell', 'Scott J. Pilla', 'Lawrence J. Appel', 'Elizabeth Selvin'],
        'dennik-semafor-objemovy-manazment-hemodialyza-rct' => ['Amin Li', 'Di Zhang', 'Liheng Zhou', 'Wenwen Lu'],
        'dialyzacny-dysekvilibracny-syndrom-zaciatok-hemodialyzy' => ['Théo Servan-Schreiber', 'Guillaume Lano', 'Matthieu Giot', 'Océane Jehel', 'Marion Pelletier', 'Marion Sallée', 'Philippe Brunet', 'Stéphane Burtey', 'Thomas Robert'],
        // Autori spracovanej review Nephron 2026, doi 10.1159/nef/adtag007 (PMID 42731064) —
        // 4 mená overené cez PubMed eutils a Karger 2026-09-14.
        'diurnalna-exkrecia-sodika-nocna-hypertenzia-casovanie-soli' => ['Artemios G. Karagiannidis', 'Marieta Theodorakopoulou', 'Fotini Iatridi', 'Pantelis Sarafidis'],
        'domaca-hemodialyza-kdigo-vychodna-azia-ramec-rozvoja' => ['Ikuto Masakane', 'Paul N. Bennett', 'Chia-Ter Chao', 'Michael Cheung', 'Tsutomu Furuzono', 'Masaki Hara', 'Yung-Ho Hsu', 'Chiu-Ching Huang', 'Sayaka Ishigaki', 'Michel Jadoul', 'Eunjeong Kang', 'Seong Geun Kim', 'Kenichi Kokubo', 'Hirotaka Komaba', 'Huey-Liang Kuo', 'Ki Jeong Kwon', 'Vickie Kwong', 'Wai-Yan Lau', 'Titus Lau', 'Dong Hyung Lee', 'Philip Kam-Tao Li', 'Mark Marshall', 'Sandip Mitra', 'Kojiro Nagai', 'Tomonari Ogawa', 'Hyeong Cheon Park', 'Clara Poon', 'Naoko Tsuji', 'Joseph Wong', 'Po Kwan Wong', 'Sunny Wong', 'Hung-Lai Wu', 'Mei-Yi Wu', 'Kyung Don Yoo', 'Christopher T. Chan'],
        'dress-alopurinol-granulomatozna-ain-pankreatitida' => ['Said Al Zein'],
        'dynamika-kalciemie-hemodialyza' => ['Ken Iseri', 'Taigi Yamazaki', 'Iori Taki', 'Noriko Hida'],
        'dyslipidemia-ckd-acc-aha-2026-nefrologicka-prax' => ['Amaryllis H Van Craenenbroeck', 'Patrick B Mark', 'Jose M Valdivielso', 'EuReCa-m Working Group of the European Renal Association'],
        'egfr-diabetes-ekfc-ckd-epi-stadia-ckd' => ['YuXia Zi', 'WenXing Fan'],
        'ema-zrusenie-povolenia-tavneos-avacopan-anca-vaskulitida' => ['Rob Hicks'],
        'environmentalne-toxiny-poskodenie-obliciek-nefrolog' => ['Anna Strasma', 'Nishad Jayasundara', 'Shuchi Anand'],
        'estop-aki-strojove-ucenie-vcasna-konzultacia-nefrologa' => ['Matthew M. Churpek', 'Aiman Fatima', 'Olasunkanmi Anjorin', 'Ananya Saravanan', 'Benjamin S. Ko', 'Samantha Gunning', 'Megan L. Prochaska', 'Tipu S. Puri', 'Anna L. Zisman', 'Dana P. Edelson', 'Mihai C. Giurcanu', 'Jay L. Koyner'],
        'extremne-horucavy-riziko-ckd-dialyza' => ['Roberta Villa'],
        'farmakologicka-liecba-obezity-pokrocile-ckd-dialyza' => ['Pooja Budhiraja', 'Babak J. Orandi'],
        'finerenon-ckm-syndrom-dm2-ckd-fidelity' => ['Kevin Bryan Lo', 'John W Ostrominski', 'Yasuhiro Hamatani', 'Brian L Claggett', 'Rajiv Agarwal', 'Stefan D Anker', 'Gerasimos Filippatos', 'Peter Rossing', 'Luis M Ruilope', 'Bertram Pitt', 'Alexandros Briasoulis', 'Kimon Stamatelopoulos', 'Meike Brinker', 'Patrick Schloemer', 'Andrea Glasauer', 'Scott D Solomon', 'Muthiah Vaduganathan'],
        // Menovaní autori štúdie FINE-ONE (NEJM 2026;394:947–957, PMID 41780000) –
        // 19 mien overených cez PubMed/Europe PMC, Crossref a vydavateľa 2026-09-24.
        'finerenon-dm1-ckd-fda-fine-one' => ['Hiddo J. L. Heerspink', 'Andreas L. Birkenfeld', 'David Z. I. Cherney', 'Helen M. Colhoun', 'Per-Henrik Groop', 'Linong Ji', 'Niels Jongs', 'Chantal Mathieu', 'Richard E. Pratley', 'Sylvia E. Rosas', 'Peter Rossing', 'Jay S. Skyler', 'Katherine R. Tuttle', 'Robert Lawatscheck', 'Meike Brinker', 'Markus F. Scheerer', 'Julie Russell', 'Patrick Schloemer', 'Janet B. McGill'],
        // Autori prespecifikovanej podskupinovej analýzy FIND-CKD (Eur Heart J 2026,
        // doi 10.1093/eurheartj/ehag729, PMID 42669052) – 26 mien, AuthorList CompleteYN=Y,
        // overené cez PubMed eutils a Crossref 2026-09-13. Kolektív FIND-CKD Investigators
        // sa bez rozvinutého zoznamu jednotlivých členov nepridáva.
        'finerenon-hypertenzna-nefropatia-bez-diabetu-find-ckd' => ['Hiddo J. L. Heerspink', 'Jelle M. Beernink', 'Rajiv Agarwal', 'David Z. I. Cherney', 'Carolyn S. P. Lam', 'Brendon L. Neuen', 'Vlado Perkovic', 'Katherine R. Tuttle', 'Pantelis Sarafidis', 'Rita Birne', 'Xiangmei Chen', 'Mads Hornum', 'Rafael A. Maldonado', 'Masaomi Nangaku', 'Susanne B. Nicholas', 'Atsuki Ohashi', 'Pablo E. Pergola', 'See Cheng Yeo', 'Niels Jongs', 'J. David Smeijer', 'Carolina Aldworth', 'Meike Brinker', 'Peter Kolkhof', 'Juliana D. Reis', 'Andrea Scalise', 'Christoph Wanner'],
        'finerenon-zakladna-liecba-ckd-glomerularne-ochorenia' => ['Brendon L. Neuen', 'Hiddo J.L. Heerspink', 'Vlado Perkovic'],
        'frailty-ckd-vyziva-pohyb-stisk-ruky' => ['Fang-Ru Yueh', 'Dongjuan Xu', 'Huan-Fang Lee', 'Junne-Ming Sung', 'Miaofen Yen'],
        'geneticke-prediktory-glp1-semaglutid-tirzepatid' => ['Qiaojuan Jane Su', 'James R. Ashenhurst', 'Wanwan Xu', 'Vinh Tran', 'R. Ryanne Wu', 'Catherine H. Weldon', 'Jingchunzi Shi', 'Barry Hicks', 'Noura S. Abul-Husn', 'Stella Aslibekyan', 'Michael V. Holmes', 'Bertram L. Koelsch', 'Adam Auton'],
        'genotypizacia-apol1-zivy-darca-oblicky' => ['Chi-Yuan Hsu', 'Ying Gao', 'Barry I Freedman', 'Mitchell R Lunn', 'Anthony N Muiru', 'Mark A Schnitzler', 'Jasmin Divers', 'Roslyn B Mannon', 'Nicholette D Palmer', 'Amy B Karger', 'Krista L Lentine', 'Meyeon Park'],
        // Autori spracovaného editoriálu JACC: Heart Failure 2026;14(8):103114
        // (doi 10.1016/j.jchf.2026.103114), overení z plného znenia 2026-10-16.
        // Autori podkladových štúdií (Zhuo, Tardif, Desai a i.) sa sem neuvádzajú.
        'hyperkaliemia-raasi-mra-viazace-draslika-sodik' => ['Bertram Pitt', 'Javed Butler', 'Matthew R. Weir'],
        // Medscape Medical News z 9. 10. 2026 (verejný byline Scott Harris) + autori
        // spracovaného kongresového abstraktu EADV 2026 o nechtových zmenách pri GLP-1 RA,
        // overení z tlačovej správy EADV (referencia 1 a 3) 2026-10-16. Autori prác
        // citovaných v článku (FLOW, Lee & Lipner a i.) sa sem neuvádzajú.
        'glp1-agonisty-onycholyza-nechty-eadv-2026' => ['Scott Harris', 'Bianca Maria Piraccini', 'Valérie Mengeaud', 'Virginie Ribet', 'Anne Couttet', 'Núria Perez Cullell', 'Charles Taïeb', 'Bruno Halioua'],
        'glp1-era-novy-model-starostlivosti-o-obezitu-nefrologia' => ['Manuela Callari'],
        'glp1-lieky-renalne-benefity-dokazy-prax-nefrologia' => ['Kashif J. Piracha'],
        'glp1-kompulzivne-spravanie-food-noise-nefrologia' => ['Eric Spitznagel'],
        // Autorka spracovaného článku Medscape Medical News „Weight Down, Steps Down: The GLP-1 Catch“
        // (2026); byline overená vo verejnej tiráži 2026-09-03. Nie sú to autori citovaných štúdií
        // (Maharjan/ENDO 2026, Chae et al., Lieberman/JAMA Perspective).
        'glp1-pokles-krokov-fyzicka-aktivita-nefro-kardiometabolicka-prax' => ['Nancy A. Melville'],
        // Autori spracovanej práce Kidney Medicine 2026, doi 10.1016/j.xkme.2026.101476
        // (article 101476, PII S2590-0595(26)00238-4). Sedem mien overených cez Crossref
        // a sekciu Authors’ Full Names v otvorenom plnom texte 2026-09-03. PMID v PubMed
        // k tomuto dátumu ešte nebolo pridelené (journal pre-proof). Medscape (Javed Choudhury)
        // nie je spracovaný zdroj.
        'glp1-zapal-anemia-hemodialyza-real-world-evidencia' => ['Suman Lama', 'Sheetal Chaudhuri', 'Derek Blankenship', 'Andrea Nandorine Ban', 'Len Usvyat', 'Roberto Pecoits-Filho', 'Benjamin E. Hippen'],
        'hypertenzia-v-tehotenstve-a-po-porode-nefrologicka-rola' => ['Line Malha', 'Phyllis August'],
        // Autori spracovanej práce J Nephrol 2026, doi 10.1093/joneph/aajag149 (PMID 42599085) -
        // 16 mien overených cez PubMed eutils a Crossref 2026-08-23.
        'hyperkaliemia-ckd-realna-prax-recidiva-raasi' => ['María Marques', 'Paula López-Sánchez', 'Enrique Morales', 'M. Auxiliadora Bajo', 'Antolina Rodriguez', 'Milagros Fernández Lucas', 'Vicente Paraiso', 'Laura Bucalo', 'Yolanda Hernandez', 'José C. De La Flor', 'Maite Padrón', 'Hanane Bouarich', 'Fabio Procaccini', 'Coraima Nava Chavez', 'Jose Herrero', 'Fernando Tornero'],
        // Autori primárnej štúdie SYMPHONY-2 (NEJM Evidence 2026;5(7):EVIDoa2500317,
        // PMID 42251702) - 17 mien, AuthorList CompleteYN=Y, overené cez PubMed eutils
        // a Crossref 2026-09-05. Autori doplnkových citácií sa nepridávajú.
        'htd1801-berberin-ursodeoxycholat-diabetes-2-typu' => ['Linong Ji', 'Zhifeng Cheng', 'Jianhua Ma', 'Dexue Liu', 'Xin Zhang', 'Xiaolin Dong', 'Yang Lin', 'Mingming Yang', 'Shenglian Gan', 'Hanqing Cai', 'Xiaomei Wang', 'Yan Liu', 'Xiaoguang Shi', 'Kui Liu', 'Leigh MacConell', 'Meng Yu', 'Liping Liu'],
        // Autorka spracovanej spravodajskej analýzy Medscape Medical News z 9. 10. 2026;
        // autori koncepčného rámca eClinicalMedicine 2026;97:104058 sú citovaní v článku.
        'ibd-hojenie-sliznice-renalne-prejavy' => ['Daniela Barros'],
        // Autori spracovanej práce Nephrol Dial Transplant 2026, doi 10.1093/ndt/gfag235
        // (PMID 42852734) – 6 mien overených cez PubMed eutils 2026-10-15.
        'igg4-suvisiace-renalne-ochorenie-liecebny-standard' => ['Francesco Peyronel', 'Giulia Palazzini', 'Riccardo Campi', 'Salvatore Granata', 'Lorenzo Masieri', 'Augusto Vaglio'],
        'iga-nefropatia-algoritmus-kdigo-2025-kdoqi' => ['Isabelle Ayoub', 'Gaia Coppock', 'Shikha Wadhwani', 'Timothy Yau'],
        'implementacia-intenzivnej-kontroly-tlaku-esprit-nefrologia' => ['Yu-Jie Zuo', 'Ji-Guang Wang'],
        // Autorka spracovaného článku Medscape Medical News „APRIL/BAFF-Inhibiting Drugs
        // Show Sustained Benefits in IgA Nephropathy at 2 Years“ (23. 10. 2026).
        // byline overený z verejne dostupnej stránky zdroja 2026-11-01.
        'inhibicia-april-baff-iga-nefropatia-faza-3' => ['Nancy A. Melville'],
        // Autori spracovanej štúdie Nature Communications 2026;17:7581, overení cez Crossref.
        'inhibicia-saga-pghi-4-vankomycin-rezistentny-enterococcus-faecium' => ['Kyong T. Fam', 'Pavan Kumar Chodisetti', 'Zifei Wang', 'Joshua A. Homer', 'Christopher J. Smedley', 'Seiya Kitamura', 'Benjamin Silva', 'Yijun Xiong', 'Althea Hansel-Harris', 'Matthew Holcomb', 'Simeon Babarinde', 'Adrianna M. Turner', 'Daria Van Tyne', 'Ian A. Wilson', 'Stefano Forli', 'Benjamin F. Cravatt', 'Donghyun Park', 'Dennis W. Wolan', 'John E. Moses', 'Howard C. Hang'],
        'inhibicia-tmao-fmc-regresia-fibrozy-ckd-model' => ['Joseph A DiDonato', 'Taylor L Weeks', 'Nilaksh Gupta', 'Deepthi P Mallela', 'Jennifer A Buffa', 'Zeneng Wang', 'Xinmin S Li', 'James T Anderson', 'Xiaoming Fu', 'Naseer Sangwan', 'Ina Nemet', 'Scott J Cameron', 'Stanley L Hazen'],
        // Autori spracovanej práce JAMA Dermatol. 2026, doi 10.1001/jamadermatol.2026.2853
        // (PMID 42584887) — 22 mien, AuthorList CompleteYN=Y, overené cez PubMed eutils 2026-09-03.
        'inhibitor-jak1-upadacitinib-tazka-alopecia-areata-faza-3' => ['Arash Mostaghimi', 'Melinda J. Gooderham', 'Charles Lynde', 'Rodney Sinclair', 'Brett King', 'Maria Hordinsky', 'Lidia Rudnicka', 'Emma Guttman-Yassky', 'Rocco Serrao', 'Manabu Ohyama', 'Xingqi Zhang', 'Nina Magnolo', 'Ohsang Kwon', 'Cristina Oddi', 'Sebastian Meerwein', 'Ahmed M. Soliman', 'Xianwei Bu', 'Chenyang Duan', 'Tianshuang Wu', 'Henrique D. Teixeira', 'Andreas Lazar', 'Thierry Passeron'],
        'iga-nefropatia-kdigo-2025-kdoqi' => ['Isabelle Ayoub', 'Gaia Coppock', 'Shikha Wadhwani', 'Timothy Yau'],
        // Autori spracovanej práce JACC 2026, doi 10.1016/j.jacc.2026.07.014
        // (PMID 42584385, NCT06021613) — 13 mien, AuthorList CompleteYN=Y,
        // overené cez PubMed eutils a Crossref 2026-09-03. Nie sú to novinári Medscape.
        'kanabis-inhalacia-kardialna-ektopia-randomizovana-crossover' => ['Adi Elias', 'Gabrielle C. Montenegro', 'Hannah H. Oo', 'Isabella J. Peña', 'Dylan A. Lowe', 'Catherine Lee', 'Janet Tang', 'Kara L. Lynch', 'Lilly Lim', 'Mirna Maamou', 'Nhung Nguyen', 'Matthew L. Springer', 'Gregory M. Marcus'],
        'ked-sa-citime-chori-co-medicina-prehliada-nefrologia' => ['Arya Anthony Kamyab'],
        'kedy-zacat-krt-pri-aki' => ['Marlies Ostermann', 'Sean M Bagshaw', 'Nuttha Lumlertgul', 'Ron Wald'],
        // Autor spracovanej spravodajskej analýzy Medscape Medical News z 13. 10. 2026;
        // autori primárnej práce JASN (doi 10.1681/ASN.0000001245) sú citovaní v článku.
        'kreatininova-clearance-ukoncenie-dialyzy-aki-d' => ['Nancy A. Melville'],
        // Autori spracovanej práce Clin Gastroenterol Hepatol 2026, doi 10.1016/j.cgh.2026.04.035
        // (PMID 42385787) — 23 mien overených cez PubMed 2026-08-28.
        'kava-pecen-cirhoza-hcc-uk-biobank-nefrologia' => ['Hyun-Seok Kim', 'Mohammad Saeid Rezaee-Zavareh', 'Yufeng Wang', 'Abdelrahman M. Attia', 'Minsun Kwak', 'Seungwon Burm', 'Derin Celtik', 'Daniel Legaspi', 'Osama Khattab', 'Naomy Kim', 'Beza M. Mengistu', 'Kelsey N. Larios', 'David Sooik Kim', 'Walid Ayoub', 'Alexandar Kuo', 'Paul Martin', 'Aarshi Vipani', 'Yun Wang', 'Suthat Liangpunsakul', 'Debiao Li', 'Shelly C. Lu', 'Stephen Pandol', 'Ju Dong Yang'],
        'ketoacidoza-nefrologicka-prax-hladovanie-euglykemicka-dka' => ['Biff F. Palmer', 'Deborah J. Clegg'],
        // Autori spracovanej meta-analýzy Lancet Public Health 2025;10(8):e668-e681
        // (PMID 40713949, doi 10.1016/S2468-2667(25)00164-1) — 20 mien overených cez PubMed eutils 2026-09-03.
        'kolko-krokov-denne-staci-davkovo-odpovedova-analyza-nefrologia' => ['Ding Ding', 'Binh Nguyen', 'Tracy Nau', 'Mengyun Luo', 'Borja Del Pozo Cruz', 'Paddy C. Dempsey', 'Zachary Munn', 'Barbara J. Jefferis', 'Cathie Sherrington', 'Elizabeth A. Calleja', 'Kar Hau Chong', 'Rochelle Davis', 'Monique E. Francois', 'Anne Tiedemann', 'Stuart J. H. Biddle', 'Anthony Okely', 'Adrian Bauman', 'Ulf Ekelund', 'Philip Clare', 'Katherine Owen'],
        'kreatin-ochorenia-obliciek-bezpecnost-benefit' => ['Juliana Paula Pereira', 'Viviane O Leal', 'Pricilla Trigueira', 'Natália A Borges', 'Ludmila F M F Cardozo', 'Denise Mafra'],
        'kreatin-zdravie-mozgu' => ['Heidi Moawad'],
        'krvna-skupina-a-mortalita-hemodialyza' => ['Masafumi Kurajoh', 'Tetsuo Shoji', 'Shinya Nakatani', 'Yuki Nagata', 'Hisako Fujii', 'Yasuo Imanishi', 'Masanori Emoto', 'Tomoaki Morioka'],
        'krce-kostroveho-svalstva-dialyza-prevalencia-metaanalyza' => ['Seda Babroudi', 'Marcelle Tuttle', 'Eduardo K. Lacson Jr.'],
        'kvalitativny-vyskum-nefrologia-rozhodovanie-pacientov-ckd' => ['Lisa O\'Mary'],
        'lekari-cas-autonomia-vyhorenie-pracovne-podmienky' => ['Jennifer Nelson'],
        'liecba-ckd-2026-vrstvena-nefroprotekcia-post-aki' => ['Pranav Garimella', 'Marc Richards', 'Matthew Breeggemann'],
        // Medscape správa ICO 2026 (verejný byline Astrid Rivera) + kompletné autorstvo
        // US Standard of Care (Herbst et al., Phlebology 2021, PMID 34049453, PMC8652358) —
        // 21 mien overených cez PubMed eutils, PMC a Crossref 2026-09-03; klinický rámec
        // článku sa oň opiera. Autori pacientskych stránok Cleveland Clinic sa neuvádzajú.
        'lipedem-multidisciplinarny-manazment-chirurgia' => ['Astrid Rivera', 'Karen L Herbst', 'Linda Anne Kahn', 'Emily Iker', 'Chuck Ehrlich', 'Thomas Wright', 'Lindy McHutchison', 'Jaime Schwartz', 'Molly Sleigh', 'Paula MC Donahue', 'Kathleen H Lisson', 'Tami Faris', 'Janis Miller', 'Erik Lontok', 'Michael S Schwartz', 'Steven M Dean', 'John R Bartholomew', 'Polly Armour', 'Margarita Correa-Perez', 'Nicholas Pennings', 'Edely L Wallace', 'Ethan Larson'],
        'lipoprotein-a-ckd-nla-2026' => ['Marlys Koschinsky', 'Christie Ballantyne'],
        'lipoprotein-a-kardiovaskularne-riziko-primarna-starostlivost' => ['Rajdeep Dhami'],
        // Autor spracovaného komentára Medscape „Lithium: 7 Myths That May Be Keeping It Underused“
        // (28. 8. 2026); byline Nassir Ghaemi overený vo verejnej tiráži 2026-09-03.
        // Nie sú to autori citovaných štúdií (BALANCE, Shine, Aiff, Gomes-da-Costa).
        'litium-sedem-mytov-nefrologicka-perspektiva' => ['Nassir Ghaemi'],
        'lokalny-finasterid-muzska-androgenova-alopecia' => ['Giuseppe Gallo', 'Luca Mastorino', 'Pietro Quaglino', 'Simone Ribero'],
        'malignity-transplantacia-oblicky-skrining-ptld' => ['Christopher D. Blosser', 'Elena-Bianca Barbir', 'Salma Shaikhouni', 'Naoka Murakami'],
        'meduza-hojenie-ran-bez-jaziev-regenerativna-medicina' => ['Jocelyn E. Malamy', 'Maxwell Sassaman', 'Manjula P. Mony'],
        // Autori spracovanej práce Nephrol Dial Transplant 2026, doi 10.1093/ndt/gfag232
        // (PMID 42858001) – 10 mien overených cez PubMed eutils a Crossref 2026-10-15.
        'multimorbidita-discordancia-egfr-kreatinin-cystatin-c' => ['Kaitlin J. Mayne', 'Heather Walker', 'Michael K. Sullivan', 'Bhautesh Jani', 'Paul Welsh', 'Qiaoling Liu', 'Jill P. Pell', 'Frederick K. Ho', 'Patrick B. Mark', 'Jennifer S. Lees'],
        'monoklonalna-gamapatia-klinickeho-vyznamu-mgcs-mimo-mgrs' => ['Patrick Hofmann', 'Sujal I. Shah', 'Helmut G. Rennke', 'Rahel Schwotzer', 'David B. Sykes', 'Nelson Leung', 'Raad B. Chowdhury'],
        'moderne-trendy-v-nefroprotekcii' => ['Hiddo J.L. Heerspink', 'Bergur V. Stefánsson', 'Ricardo Correa-Rotter', 'Glenn M. Chertow', 'Tom Greene', 'Fan-Fan Hou', 'Johannes F.E. Mann', 'John J.V. McMurray', 'Magnus Lindberg', 'Peter Rossing', 'C. David Sjöström', 'Roberto D. Toto', 'Anna-Maria Langkilde', 'David C. Wheeler'],
        'nacasovanie-cievneho-pristupu-avf-avg-pred-hemodialyzou' => ['Jooyeon Yoon', 'Kyungjun Shon', 'Hayne Cho Park', 'Sua Lee', 'Young-Ki Lee', 'Hyungseok Lee', 'Eun Jung Kim', 'Hoon Suk Park', 'Min-Ho Kim', 'Do Hyoung Kim'],
        'nediabeticka-ckd-nehemodynamicke-mechanizmy-nsmra-finerenon' => ['Brendon L. Neuen', 'Beatriz Fernandez-Fernandez'],
        // Autorka spracovanej správy Medscape Medical News (21. 12. 2026), byline overený na stránke zdroja 2026-12-25.
        'lorundrostat-lohypto-schvalenie-fda-hypertenzia-ckd' => ['Mia Sims'],
        'nekontrolovana-rezistentna-hypertenzia-aldosteronova-os' => ['Pam R. Taub', 'Alta Schutte', 'Krzysztof Narkiewicz', 'Reinhold Kreutz'],
        'neochota-zdielat-hodnoty-spolocne-rozhodovanie-krt' => ['Noriaki Kurita', 'Jun Miyashita', 'Mayumi Nishimura', 'Hiroo Kawarazaki', 'Tadashi Sofue', 'Tatsunori Toida', 'Kosuke Inoue', 'Hiroshi Kado', 'Susumu Toda', 'Hiroki Nishiwaki', 'Seita Sugitani', 'Izaya Nakaya', 'Yosuke Yamada', 'Makoto Yamamoto', 'Shigeru Shibata', 'Atsuhiro Maeda', 'Hideaki Oka', 'Tomoya Nishino', 'Tomo Suzuki', 'Daisuke Komukai', 'Masahide Furusho', 'Ryohei Inanaga', 'Keiko Nishi', 'Yasuhiro Taki', 'Hideki Shimizu', 'Shohei Yamada', 'Kenichiro Asano', 'Hitoshi Miyasato', 'Minoru Murakami', 'Takaaki Tsutsui', 'Takayuki Nakamura', 'Takayuki Adachi', 'Hiroaki Asada', 'Keita Uehara', 'Tatsuo Tsukamoto', 'Ryo Zamami', 'Yoshihiko Raita', 'Ken-Ichi Miyoshi', 'Takeshi Okamoto', 'Takafumi Ito', 'Hiroyuki Terawaki', 'Chisato Fukuhara', 'Mari Yamamoto', 'Tsukasa Naganuma', 'Kei Nagai', 'Kojiro Nagai', 'Kiichiro Fujisaki', 'Yukihiro Tamura', 'Hideaki Shimizu', 'Shuma Hirashio', 'Shohei Nakanishi', 'Satoshi Furukata', 'Nobuyuki Nakano', 'Yugo Shibagaki'],
        'neuroimunitna-architektura-uremickeho-pruritu-ckd-ap' => ['Lucas Maciel de Almeida Corrêa', 'Letícia Esteves Dante', 'Laura de Azevedo Catenaccio', 'Thifanny Rodrigues de Oliveira', 'Beatriz Cossini Bonavita Martins', 'Luiggi Kevin Virgino Brandão', 'Alexandre de Assis Barbosa', 'Gabriel Costa de Santana'],
        'nova-ada-vyskumne-granty-politicky-zasah-dopad-na-nefrologiu' => ['Irl B. Hirsch'],
        'obezita-nakladova-diagnoza-glp1-pristup-nefrologia' => ['Amy Faith Ho'],
        'obezita-v-nefrologii-skrining-manazment-dialyza-transplantacia' => ['Holly J. Kramer', 'Linda-Marie Lavenburg', 'Sankar D. Navaneethan'],
        'oblicka-v-centre-ckm-syndromu-kdigo' => ['Adeera Levin', 'Nisha Bansal', 'Ian H de Boer', 'Morgan E Grams', 'Michel Jadoul', 'Jozine M Ter Maaten', 'Reem A Mustafa', 'Peter Rossing', 'Michael Cheung', 'Jennifer M King', 'Amy Earley', 'Paul E Stevens'],
        'occam-hickam-diagnosticke-uvazovanie-nefrologia' => ['Allegra Ferrara', 'Lucy Mason', 'Peter Ruberto', 'Keegan D\'Mello', 'Amrit Kirpalani'],
        'ochorenie-obliciek-tehotenstvo-multidisciplinarna-starostlivost' => ['Manal E Alotaibi', 'Ghada Ankawi'],
        'ockovanie-ckd-transplantacia-oblicky-vakciny-nacasovanie' => ['Matthias Girndt'],
        'online-hemodiafiltracia-mco-dialyzatory-stredne-molekuly' => ['Karin Bergling', 'Peter J. Blankestijn'],
        'paliativna-starostlivost-nefrologia-krehki-starsi-eskd' => ['Judith Böhm', 'Martin Windpessl', 'Matthias Huemer', 'Eva K. Masel', 'Marcus Säemann', 'Andreas Kronbichler', 'Balazs Odler'],
        // Autor spracovaného prehľadového článku Postgraduální nefrologie 2026;24(2):3–8
        // (verejne dostupný na postgradualninefrologie.cz) — meno overené z titulnej stránky článku.
        'preemptivna-transplantacia-optimalny-sposob-nahrady-funkcie-ledvin' => ['Tomáš Reischig'],
        // Autor spracovaného Medscape článku Five Steps to Earlier Heart Failure Detection;
        // meno je verejne uvedené na stránke (overené 2026-09-03). Nie sú to autori ESC task force.
        'pat-krokov-vcasne-odhalenie-srdcoveho-zlyhavania-ps' => ['Michael van den Heuvel'],
        'pentoxifylin-diabeticka-choroba-obliciek-mini-review' => ['David J. Leehey', 'Rajiv Agarwal'],
        'perzistujuca-hyperparatyreoza-po-transplantacii-oblicky' => ['Daniele Vetrano', 'Simona Barbuto', 'Francesco Aguanno', 'Paolo Mastromauro', 'Valeria Grandinetti', 'Giorgia Comai', 'Gaetano La Manna', 'Giuseppe Cianciolo'],
        'perzistujuca-mikroskopicka-hematuria-podocytopatie-prognoza' => ['Gabriel Ștefan', 'Nicoleta Petre', 'Adrian Zugravu', 'Simona Stancu'],
        'pohybova-aktivita-fibrilacia-predsieni-cmp-mortalita' => ['Kristoffer Robin Johansen', 'Bjarne Martens Nes', 'Vegard Malmo', 'Marius Myrstad', 'Dag S Thelle', 'Kim Arne Heitmann', 'Ellisiv Bøgeberg Mathiesen', 'Anne Elise Eggen', 'Tom Wilsgaard', 'Maja-Lisa Løchen', 'Bente Morseth', 'Norwegian Exercise and Atrial Fibrillation Initiative Investigators'],
        'prader-willi-syndrom-genetika-hyperfagia-starostlivost' => ['Jessica Duis', 'Ashley Shoemaker', 'Anthony P. Goldstone'],
        'predialyzacna-edukacia-volba-peritonealnej-dialyzy' => ['Magdalena Mosakowska', 'Ewelina Jędrych', 'Ewa Kotwica-Strzałek', 'Agnieszka Dorywalska', 'Arkadiusz Lubas', 'Stanisław Niemczyk'],
        'predikcia-vhodnosti-peritonealnej-dialyzy-validacia' => ['Emre Cankaya', 'Yang Yang', 'Helen H. Chen', 'Robert R. Quinn', 'Joel A. Dubin', 'Matthew J. Oliver'],
        'prehlad-vyskum-fsgs-diabeticka-nefropatia-2025-2026' => ['Howard Trachtman', 'Sean Eddy', 'Matthias Kretzler'],
        'primarna-alebo-latkou-vyvolana-psychoza-diagnostika' => ['Adjoa Smalls-Mantey'],
        'protein-kreatin-uz-nie-su-len-fitness-tema-nefrologia' => ['Lou Schuler'],
        'prukaloprid-brain-fog-depresia-kognicia-nefrologia' => ['Pauline Anderson'],
        // Autori spracovanej kvalitatívnej štúdie AJKD 2026;88(4):508-520.e1
        // (doi 10.1053/j.ajkd.2026.04.004, PMID 42140343), overené cez PubMed E-utilities 2026-09-27.
        'rady-hemodialyza-starsi-pacienti-partneri-starostlivosti' => ['Nicole DePasquale', 'Casey J. Powell', 'Francisca A. Hammond', 'Jessica M. Alvarez', 'Rasheeda K. Hall', 'C. Barrett Bowling'],
        'rastlinna-strava-nizsia-mortalita-ckd' => ['Guido Gembillo'],
        'recidivujuce-uti-starsie-zeny-gsm' => ['Anne Lenore Ackerman', 'Melissa R. Kaufman'],
        'regulacne-t-lymfocyty-transplantacia-oblicky-tolerancia' => ['Jeffrey A. Bluestone', 'Megan K. Levings', 'Frederick J. Ramsdell', 'Alexander Y. Rudensky', 'Qizhi Tang', 'Piotr Trzonkowski', 'Fadi Issa', 'Kathryn Wood'],
        'renalna-funkcna-rezerva-normalny-egfr-poskodenie-obliciek' => ['Jai Radhakrishnan', 'Leal C. Herlitz'],
        'renalne-riziko-po-preeklampsii-detekcia-albuminuria' => ['Shiuan-Chih Chen', 'Ming-Cheng Lin', 'Jennifer H. Yo', 'Anna Sara Oberg', 'Juan-Jesús Carrero'],
        // Autori zdruzenej analyzy SPRINT MIND + ACCORD MIND (Neurology 2026;107(3):e218302,
        // doi 10.1212/WNL.0000000000218302, PMID 42430676) - overene cez PubMed a Crossref 2026-08-19.
        // Autori spracovanej štúdie PLOS One 2026;21(7):e0347975 (PMID 42490553) - 10 mien
        // overených z otvoreného plného textu, PubMed eutils a Crossref 2026-08-23.
        'urinarny-podocalyxin-diabeticka-nefropatia-biomarker' => ['Md. Sabbir Hossain', 'Shamsia Tasnim Dwipi', 'Nazma Ahmed', 'Khaled Mahbub Murshed', 'Kazi Ali Aftab', 'Abdullah Al Mahdi', 'Md. Mojibul Hoque', 'Md. Jobayer Hossain Taraq', 'Md. Zakir Hussain', 'Md. Abul Kalam Azad'],
        'variabilita-tlaku-lezie-bielej-hmoty-sprint-accord' => ['Wenbo Zhao', 'Yue Qiao', 'Zihan Sun', 'Eric L. Harshfield', 'Lupei Cai', 'Xunming Ji', 'Hugh S. Markus'],
        // Autori studie AL-DON (Kidney360, publikovane online 3.8.2026, doi 10.34067/KID.0000001313,
        // PMID 42545761) - overene cez PubMed eutils a Crossref 2026-08-19.
        // Autori spracovaného editoriálu Braz J Nephrol 2026;48(3):e2026E011 (PMID 42599773) -
        // overené cez PubMed eutils a Crossref 2026-08-23.
        'alopurinol-ckd-asymptomaticka-hyperurikemia-dokazy' => ['Ana Beatriz Vargas-Santos', 'Rosa Weiss Telles', 'Geraldo da Rocha Castelar-Pinheiro'],
        'alopurinol-zivi-darcovia-oblicky-lvm-al-don' => ['Nina Elisabeth Langberg', 'Trond Geir Jenssen', 'Einar Hopp', 'Anders Haugen', 'Anders Åsberg', 'Kåre I. Birkeland', 'Anders Hartmann', 'Dag Olav Dahle'],
        // Autori studie o zavaznosti CKD a vysledkoch na JIS (JAMA Netw Open 2026;9(6):e2620192,
        // doi 10.1001/jamanetworkopen.2026.20192, PMID 42348209) - overene cez PubMed eutils 2026-08-19.
        // Prva autorka je Hajar El Wadia, Gregory L. Hundemer je poslednym (seniornym) autorom.
        'zavaznost-ckd-prognoza-jis-populacna-studia' => ['Hajar El Wadia', 'Nickolas Beauregard', 'Samuel A. Silver', 'Ron Wald', 'Ayub Akbari', 'Deena Fremont', 'Tim Ramsay', 'Gregory A. Knoll', 'Edward G. Clark', 'Gregory L. Hundemer'],
        // Autori studie CREATION (JAMA Netw Open 2026;9(8):e2627376, doi 10.1001/jamanetworkopen.2026.27376,
        // PMID 42560674) - overene cez PubMed eutils 2026-08-19. Skupinovy autor CREATION group
        // nie je v zazname rozvinuty na jednotlivych spolupracovnikov.
        'role-play-vzdelavanie-lekarov-diabetes-creation' => ['Yifei Zhang', 'Ying Peng', 'Yufei Chen', 'Tingyu Ke', 'Fengmei Xu', 'Shengli Wu', 'Yuancheng Dai', 'Lin Sun', 'Qidong Zheng', 'Zhuomeng Hu', 'Qijuan Dong', 'Juan Shi', 'Xueyi Wu', 'Yu Shi', 'Rong Tang', 'Yubo Sha', 'Rongyue Chen', 'Bin Xu', 'Shu Li', 'Lianyong Liu', 'Mingdian Gao', 'Dong Zhao', 'Qinghua Yi', 'Zhiqiang Kang', 'Weiqing Wang'],
        // Autorka spracovaného komentára Medscape Gastroenterology (19. 8. 2026) —
        // Caroline Messer, MD; meno z verejnej sekcie Authors and Disclosures
        // (citácia „Messer C.“), nie obchádzaním paywallu. Autori štúdií o
        // účinnosti retatrutidu sa neuvádzajú — článok spracúva procesný komentár.
        'retatrutid-expanded-access-lekar-pacient-bariery' => ['Caroline Messer'],
        'retatrutid-mimo-schvalenia-neregulovane-pouzivanie' => ['Marilynn Larkin'],
        // Autori spracovaného komentára Medscape Gastroenterology (8. 12. 2026), meno z bylinu
        // a citácie „Etkin JS, McFadyen A.“ na verejnej stránke; overené 2026-12-10.
        'retatrutid-predregistracny-pristup-spravodlivost-etika' => ['Julia S. Etkin', 'Andrew McFadyen'],
        // Autori spracovaného preprintu nference / Preprints.org (doi 10.20944/preprints202608.1193.v1,
        // posted 18. 8. 2026) — 3 mená overené v PDF, na stránke nference a v Crossref 2026-09-03.
        // Novinárka Medscape (Marilynn Larkin) ani Endpoints News sa neuvádzajú: spracovaný zdroj
        // je RWE analýza, nie spravodajský text.
        'retatrutid-sivy-trh-chudnutie-kardiovaskularne-symptomy' => ['Karthik Murugadoss', 'A. J. Venkatakrishnan', 'Venky Soundararajan'],
        // Autori studie TRANSCEND-T2D-1 (Lancet 2026;407(10546):2402-2413, doi 10.1016/S0140-6736(26)00967-0,
        // PMID 42250575) - overene cez PubMed eutils 2026-08-19.
        'retatrutid-transcend-t2d-1-hba1c-hmotnost-nefrologia' => ['Harpreet S. Bajaj', 'Michelle Welch', 'Parag Shah', 'Eduardo Luna', 'Fatima-Zahra Jaouimaa', 'Bing Liu', 'Rong Liu', 'Yanyun Chen', 'Hiren Patel', 'Amy Bartee'],
        'rodove-rozdiely-dialyza-transplantacia-era-usrds' => ['Vianda S Stel', 'Nicholas C Chesnaye', 'Rianne Boenink', 'Brittany A Boerstra', 'Megan E Astley', 'Shona Methven', 'Line Heylen', 'Halima Resic', 'Marc A G J ten Dam', 'Kristine Hommel', 'Marit D Solbu', 'Maria F Slon Roblero', 'Nuria Aresté-Fosalba', 'Danilo Radunovic', 'Héctor García López', 'Lukas Buchwinkler', 'Rebecca Guidotti', 'Mathilde Lassalle', 'Carmen Santiuste', 'Maria Stendahl', 'Olafur S Indridason', 'Almudena Escribá', 'María Encarnación Bouzas-Caamaño', 'Olga Lucía Rodriguez Arévalo', 'George Moustakas', 'Hermann Hernández Vargas', 'Alberto Ortiz', 'Anneke Kramer'],
        // Autorka spracovaného článku Medscape Medical News „Kidney Biopsies Using
        // Standardized Protocol Safe Even in High-Risk Patients“ (24. 10. 2026);
        // byline overený z verejne dostupnej stránky. Autori abstraktu ASN TH-OR001
        // (Roccatello, Fenoglio, Sciascia) sú citovaní v literatúre, nie sú spracovaným
        // zdrojom tohto slovenského článku.
        'rocky-protokol-biopsia-nativnej-oblicky-vysoke-riziko' => ['Nancy A. Melville'],
        'roxadustat-esa-hyporesponzivita-opakovany-ciel-hb' => ['Mehmet Demir', 'Ilyas Ozturk', 'Merve Aktar', 'Cihan Heybeli', 'Can Huzmeli', 'Orhan Ozdemir', 'Seda Safak Ozturk', 'Tulin Akagun', 'Neriman Sila Koc', 'Mehmet Tuncay', 'Ekrem Kara', 'Tuncay Sahutoglu'],
        // Autori spracovanej prierezovej štúdie Neurogastroenterol Motil 2026;38(5):e70335
        // (PMID 42087489, doi 10.1111/nmo.70335) — 7 mien, AuthorList CompleteYN=Y,
        // overené cez PubMed eutils a Crossref 2026-09-03. Nie sú to autori Rome V.
        'rome-kriteria-ibs-dgbi-dalsie-testovanie-medici' => ['Manuel Linares', 'Catalina Grimaldi', 'Natalia Palma', 'Bryan Vintimilla', 'Sofia Candal', 'David Estrella', 'Miguel Saps'],
        // Menovaní diskutujúci spracovanej Medscape aktivity (ADA 2026); nejde o autorov
        // primárnych štúdií citovaných v článku.
        'sekvencna-simultanna-kombinovana-liecba-diabetes-ckd' => ['Ian de Boer', 'Amy Mottl'],
        'semaglutid-ckd-porovnanie-glp1-realna-prax' => ['Joshua J Neumiller', 'Yihong Deng', 'Kavya Sindhu Swarna', 'Eric C Polley', 'Jeph Herrin', 'Rodolfo J Galindo', 'Guillermo E Umpierrez', 'Joseph S Ross', 'Mindy M Mickelson', 'Kate Dryden', 'Katherine R Tuttle', 'Rozalina G McCoy'],
        'semaglutid-chudnutie-egfr-kreatinin-cystatin-c' => ['Hiddo J. L. Heerspink', 'Maria Soler', 'Jelle M. Beernink', 'Niels Jongs', 'Secundino Cigarran', 'Josep M. Cruzado', 'Maria Jesús Puchades', 'Marina López-Martínez', 'Ellen Apperloo', 'Femke Waanders', 'Gozewijn D. Laverman', 'Annemarie van der Aart-van der Beek', 'André P. van Beek', 'Jacobien C. Verhave', 'Sofia B. Ahmed', 'Roland E. Schmieder', 'Christoph Wanner', 'David Z. I. Cherney', 'José L. Górriz'],
        'semaglutid-wernickeho-encefalopatia-deficit-tiaminu' => ['Janice Bidesie', 'Erik Oudman'],
        // Autori spracovanej práce Diabetes Res Clin Pract 2026;239:113476 (PMID 42537913) —
        // 9 mien overených cez PubMed 2026-08-28.
        'serove-ketolatky-oblickove-udalosti-diabetes-2-typu' => ['Soo Myoung Shin', 'Jiyoon Lee', 'Young-Eun Kim', 'Jung A Kim', 'Kyoung Jin Kim', 'Kyeong Jin Kim', 'Hee Young Kim', 'Sin Gon Kim', 'Nam Hoon Kim'],
        // Autori spracovanej práce NDT 2026 gfag211 (PMID 42726023) —
        // 10 mien overených cez PubMed eutils a Crossref 2026-09-14.
        'sparsentan-sglt2-inhibitor-iga-nefropatia-spartacus-protect' => ['Isabelle Ayoub', 'Gabriela Alperovich', 'Radko Komers', 'Laura Ann Kooienga', 'Alex Mercer', 'Stephanie Moody', 'Ingrid Prkačin', 'Brad H. Rovin', 'Hira Siktel', 'Sydney C. W. Tang'],
        // Autori spracovanej multicentrickej kohorty CKJ 2026, DOI 10.1093/ckj/sfag298,
        // overení cez PubMed eutils a Crossref 2026-09-17.
        'sparsentan-realna-prax-iga-nefropatia-12-mesiacov' => ['Clara García-Carro', 'Antolina Rodríguez-Moreno', 'Lucía Cordero', 'María Vanessa Pérez-Gómez', 'Helena Marco Rusiñol', 'Enrique Pasache', 'Alejandro Morales', 'Rocío Zamora', 'Diego Parra', 'Juan Villa', 'Elena Guillén-Olmos', 'Verónica Coll-Brito', 'Álvaro Álvarez', 'Juliana Bordignon', 'Carola Arcal', 'Olga Gracia', 'Patricia Delgado', 'María José Soler', 'Ana I. Sánchez-Fructuoso'],
        'spolupraca-vseobecny-lekar-nefrolog-ckd-g5-joint-kd' => ['Minoru Murakami', 'Takuya Aoki', 'Yoshifumi Sugiyama', 'Sho Sasaki', 'Hiroki Nishiwaki', 'Masahiko Yazawa', 'Yoshihiko Raita', 'Hiroo Kawarazaki', 'Hideaki Shimizu', 'Yoshihiro Nakamura', 'Yosuke Saka', 'Masato Matsushima'],
        // Písací výbor konferenčnej správy KDIGO o HF a CKD (Kidney Int 2026;109:1095–1113,
        // PMID 41791738; súčasne JACC Heart Fail 2026;14:102943, PMID 41793402) — 14 menovaných
        // autorov overených cez PubMed/Europe PMC. Skupinové spoluautorstvo „Conference Participants“
        // sa nerozvíja (účastníci sú v appendixe správy).
        'srdcove-zlyhavanie-ckd-kdigo-kontroverzie-2026' => ['Carolyn S. P. Lam', 'Biykem Bozkurt', 'David Z. I. Cherney', 'Justin A. Ezekowitz', 'Meg J. Jardine', 'Sadiya S. Khan', 'Magdalena Madero', 'Mark J. Sarnak', 'Jozine M. Ter Maaten', 'Michael Cheung', 'Jennifer M. King', 'Morgan E. Grams', 'Michel Jadoul', 'Nisha Bansal'],
        'swam-technika-tromboza-hemodialyzacneho-pristupu' => ['Lin Li', 'Zhongwang Zhang', 'Hongjie Wang', 'Mingdi Zhu', 'Kun Wang', 'Zheng Liu'],
        'subkutanny-furosemid-readyflow-edemy-hf-ckd' => ['Lois Anzelowitz Levine'],
        'synteticke-wnt-organizatory-oblickove-organoidy' => ['Connor C. Fausto', 'Fokion Glykofrydis', 'Navneet Kumar', 'Jack Schnell', 'Reka L. Csipan', 'Faith De Kuyper', 'Minnal Kunnan', 'Brendan Grubbs', 'Matthew Thornton', 'Michael Thompson', 'Enmian Chang', 'Xuduo Wen', 'Manuel Pelayo', 'MaryAnne Achieng', 'Anoothi Seth', 'Kelly Street', 'Leonardo Morsut', 'Nils O. Lindström'],
        'styridsat-rokov-transplantat-oblicky-ultra-dlhodobe-prezivanie' => ['Michelle Madden', 'Gavin Comerford', 'Patrick O\'Kelly', 'Anne Cooney', 'Liam O\'Neill', 'Elhussein A E Elhassan', 'Alaeldin Abdalla', 'Carol Traynor', 'Peter J Conlon', 'Leonard Browne', 'Julio Chevarria', 'Mike Clarkson', 'David Keane', 'Sarah Cormican', 'Catherine Godson', 'Matt Griffin', 'Luke Harris', 'John Holian', 'Conor Judge', 'Mark Little', 'Liam Martin', 'Sarah Moran', 'Eithne Nic An Riogh', 'Conall O\'Seaghdha', 'Michelle O\'Shaughnessy', 'Liam Plant', 'Brendan Reddy', 'Colm Rowan', 'Jennifer Scott', 'Donal Sexton', 'Andrew Smyth', 'Oonagh Smith', 'Austin Stack', 'Sinead Stoneman', 'Vicki Sandys', 'Jia Wei Teh', 'Vladimir Stoyanov'],
        'taurolidin-relapsujuca-peritonitida-peritonealna-dialyza' => ['Jack Rycen', 'Sofia Santagada', 'Vikas Srivastava'],
        'teclistamab-pred-transplantaciou-oblicky-hla-senzibilizacia' => ['Martina Schatzl', 'Katharina A. Mayer', 'Hermine Agis', 'Susanne Haindl', 'Daniela Kriks', 'Gottfried Fischer', 'Markus Exner', 'Gideon Hönger', 'Nikolina Veljancic', 'Daniela M. Allmer', 'Irene Graf', 'Matthias Diebold', 'Philip F. Halloran', 'Anne Halpin', 'Caishun Li', 'Lori West', 'Nicolas Kozakowski', 'Georg A. Böhmig'],
        // Autori spracovanej práce Clin Kidney J 2026, doi 10.1093/ckj/sfag261 — 11 mien overených
        // cez Crossref 2026-08-28.
        'telesne-zlozenie-tukova-hmota-egfr-populacna-studia' => ['Marlene Agnes Günther', 'Till Ittermann', 'Henry Völzke', 'Sylvia Stracke', 'Karlhans Endlich', 'Robin Bülow', 'Matthias Nauck', 'Mats Wiese', 'Ali Aghdassi', 'Marcello Ricardo Paulista Markus', 'Sabrina von Rheinbaben'],
        'telitacicept-iga-nefropatia-teligan-faza-3-interim' => ['Jicheng Lv', 'Lijun Liu', 'Wenxiang Wang', 'Xinyue Wang', 'Qing Zuraw', 'Vlado Perkovic', 'Jianmin Fang', 'Hong Zhang'],
        'terapie-cielene-na-b-bunky-imunitne-ochorenia-obliciek-kdigo' => ['Jürgen Floege', 'Isabelle Ayoub', 'Silke R. Brix', 'Kirk N. Campbell', 'Richard Furie', 'Patrick H. Nachman', 'Sydney C.W. Tang', 'Nicola M. Tomas', 'Marina Vivarelli', 'Michael Cheung', 'Jennifer M. King', 'Morgan E. Grams', 'Michel Jadoul', 'Brad H. Rovin'],
        // Autori spracovanej primárnej práce SURPASS-CVOT, N Engl J Med 2025;393:2409-2420
        // (PMID 41406444, doi 10.1056/NEJMoa2505928) — 27 menovaných autorov z PubMed efetch
        // CompleteYN=Y (bez skupinového spoluautorstva SURPASS-CVOT Investigators). Overené 2026-09-03.
        // Medscape (Larkin) nie je spracovaný vedecký zdroj.
        'tirzepatid-mounjaro-fda-kardiovaskularne-riziko-t2d-surpass-cvot' => ['Stephen J. Nicholls', 'Imre Pavo', 'Deepak L. Bhatt', 'John B. Buse', 'Stefano Del Prato', 'Steven E. Kahn', 'A. Michael Lincoff', 'Darren K. McGuire', 'Debra Miller', 'Michael A. Nauck', 'Hiroshi Nishiyama', 'Steven E. Nissen', 'Naveed Sattar', 'Govinda Weerakkody', 'Russell J. Wiese', 'Bernard Zinman', 'Sophia Zoungas', 'Jan Basile', 'Melanie J. Davies', 'Francesco Giorgino', 'Monika Kellerer', 'Linong Ji', 'Tamas Varkonyi', 'Venu Menon', 'Jonathan C. Broder', 'Alan Herschtal', 'David D\'Alessio'],
        'tirzepatid-oblickove-vysledky-surpass-nefrologia' => ['Stephen J. Nicholls'],
        'trpc6-inhibicia-fsgs-faza-2-precizna-nefrologia' => ['Luis Sanchez-Russo', 'George Vasquez-Rios', 'Kirk N. Campbell'],
        'tukove-tkanivo-obezita-kardiorenalne-riziko-biologia' => ['Yazmín Macotela', 'Marcelo A. Mori', 'Armando R. Tovar'],
        'ttv-biomarker-imunosupresia-transplantacia-oblicky' => ['Gregor Bond', 'Frederik Haupenthal', 'Felix Herkner', 'Sebastian Kapps', 'Konstantin Doberer', 'Jette Rahn', 'Carole Janis', 'Marta del Álamo', 'Georg Melzer-Venturi', 'Fabrizio Maggi', 'Hannes Neuwirt', 'Kathrin Eller', 'Daniel Cejka', 'Christian Hugo', 'Miriam Banas', 'Klemens Budde', 'Ondřej Viklický', 'Paolo Malvezzi', 'Sophie Caillard', 'Joris Rotmans', 'Jip Jonker', 'Isabel Beneyto', 'David Navarro', 'David Rodriguez-Arias', 'Heinz Regele', 'Matthias Vossen', 'Franz König'],
        'udrzatelna-peritonealna-dialyza-pacienti-zelena-nefrologia' => ['Filipa Trigo', 'João Bessa', 'Joana Tavares', 'Rita Alves', 'Maria João Carvalho', 'Hernâni Gonçalves', 'Paulo Santos', 'Anabela Rodrigues'],
        'umela-inteligencia-nefrologia-co-vieme-limity' => ['Prabhat Singh', 'Lokesh Goyal', 'Deobrat C Mallick', 'Salim R Surani', 'Nayanjyoti Kaushik', 'Deepak Chandramohan', 'Prathap K Simhadri'],
        'umela-inteligencia-sucha-hmotnost-hemodialyza' => ['Hae Ri Kim', 'Hong Jin Bae', 'Jae Wan Jeon', 'Young Rok Ham', 'Ki Ryang Na', 'Kang Wook Lee', 'Yun Kyong Hyon', 'Dae Eun Choi'],
        'vasopresin-nezavisla-cesta-regulacie-vody-adpkd' => ['Mohamad Hadla', 'Jean Marc Mardirossian', 'Daniel G. Bichet', 'Abdul Hamid Borghol', 'Georges Abboud', 'Ahmad Ghanem', 'Eduardo N. Chini', 'Peter C. Harris', 'Vicente E. Torres', 'Seth L. Alper', 'Volker Vallon', 'Fouad T. Chebib'],
        // Autori spracovanej práce Sci Rep 2026;16(1), doi 10.1038/s41598-026-62827-2
        // (PMID 42547796) — 8 mien overených cez PubMed eutils 2026-08-28.
        'vegetarianska-strava-riziko-ckd-uk-biobank' => ['Catharina J. Candussi', 'William Bell', 'Marko Mutapcic', 'Alysha S. Thompson', 'Sabine Rohrmann', 'Aedín Cassidy', 'Tilman Kühn', 'Martina Gaggl'],
        'victory-vitamin-c-tazke-popaleniny-nefrologicke-signaly' => ['Christian Stoppe', 'Aileen Hill', 'Leopoldo C. Cancio', 'Andrew G. Day', 'Kaitlin A. Pruskowski', 'Alexis F. Turgeon', 'Daren K. Heyland'],
        'vitamin-d-klinicka-prax-vysetrovanie-suplementacia-rizika' => ['Marie B. Demay', 'Anastassios G. Pittas', 'Daniel D. Bikle', 'Dima L. Diab', 'Mairead E. Kiely', 'Marise Lazaretti-Castro', 'Paul Lips', 'Deborah M. Mitchell', 'M. Hassan Murad', 'Shelley Powers', 'Sudhaker D. Rao', 'Robert Scragg', 'John A. Tayek', 'Amy M. Valent', 'Judith M. E. Walsh', 'Christopher R. McCartney'],
        'vona-cokolady-vykon-pri-silovom-treningu' => ['Xiaohan Fan', 'Hengzhi Deng', 'Jia Yang Ng', 'Ahmad Amirul Hazim bin Ab Aziz', 'Mohamed Nashrudin bin Naharudin'],
        // Autori spracovanej práce Nephrol Dial Transplant 2026, doi 10.1093/ndt/gfag194 (PMID 42627408) —
        // 4 mená overené cez PubMed 2026-08-28.
        'vychodiskova-egfr-biopsia-imputacia-glomerulove-ochorenia' => ['Jialin Han', 'Mark Canney', 'Lee Er', 'Sean J. Barbour'],
        'vyssi-prijem-bielkovin-merana-gfr-renis' => ['Ludvig Balteskard Rinde', 'Laila A Hopstock', 'Marie W Lundblad', 'Nikoline Balteskard Rinde', 'Karl-Marius Brobak', 'Jon Viljar Norvik', 'Inger-Therese Enoksen', 'Marit D Solbu', 'Ole-Martin Fuskevåg', 'Juan-Jesus Carrero', 'Monica Hauger Carlsen', 'Bjørn Odvar Eriksen', 'Toralf Melsom'],
        // Autori spracovaného komentára Medscape z 19.8.2026 - overené vo verejných metadátach článku.
        'vyzivove-odporucania-usa-2025-2030-masld-ckd' => ['Winston Dunn', 'Ashwani K. Singal'],
        'xenotransplantacia-oblicky-prasa-imunologia-zivy-prijemca' => ['Zhouqi Tang', 'Fadi G. Lakkis', 'Guilherme T. Ribas', 'André F. Cunha', 'Jonathan P. Avila', 'Alessia Giarraputo', 'Leela Morena', 'Karina Lima', 'Rodrigo B. Gassen', 'Jia-Yun Chen', 'Jia-Ren Lin', 'Sandro Santagata', 'Claire T. Avillach', 'Birgitta A. Ryback', 'Martin S. Lindner', 'Sivan Bercovici', 'Ivy A. Rosales', 'Tatsuo Kawai', 'Helder I. Nakaya', 'Robert B. Colvin', 'Thiago J. Borges', 'Leonardo V. Riella'],
        // Autori spracovanej prierezovej štúdie Cureus 2026;18(8):e114700 (doi 10.7759/cureus.114700) -
        // overené v metaúdajoch vydavateľa a v registri Crossref 2026-08-23.
        'krehkost-negeriatricki-dialyzovani-pacienti-frail-skala' => ['Arwa Fareah Ansar', 'Nino Tsertsvadze', 'Barbare Kashibadze', 'Tasnim Tabassum Taundra', 'Vasanthapriya Jeevanandam', 'Mariam Giuashvili', 'Irma Tchokhonelidze'],
        // Autorky spracovaného komentára CodeBlue (Galen Centre) z augusta 2026 - lektorky
        // Fakulty ošetrovateľstva Univerzity Malaya, uvedené v tiráži pôvodného textu.
        // Autori spracovaného prehľadu Sensors 2023;23(3):1361 (PMID 36772401).
        // Autori odporúčaní Talianskej nefrologickej spoločnosti (J Nephrol 2026, doi
        // 10.1093/joneph/aajag225, PMID 42614082) - 20 mien overených cez PubMed eutils 2026-08-23.
        'online-hemodiafiltracia-davkovana-liecba-odporucania-sin' => ['Giovanni F. M. Strippoli', 'Giovanni Pellegrino', 'Jörgen Hegbrant', 'Paolo Fabbrini', 'Paolo Luca Maria Lentini', 'Filippo Aucella', 'Vincenzo Panichi', 'Maurizio Gallieni', 'Bernard Canaud', 'Andrew Davenport', 'Alberto Ortiz', 'Rosa Ramos', 'Jolanta Malyszko', 'Rümeyza Kazancıoğlu', 'Martin Kuhlman', 'Ana Carina Ferreira', 'Krister Cromm', 'Sagar Nigwekar', 'Allen R. Nissenson', 'Luca De Nicola'],
        // Autori oboch častí AUA guideline 2026 pre medicínsky manažment nefrolitiázy
        // (doi 10.1097/JU.0000000000005227 a 10.1097/JU.0000000000005228;
        // PMID 42529981 a 42529979) - 19 mien overených cez PubMed a Crossref 2026-09-27.
        'oblickove-kamene-aua-2026-prevencia-liecba' => ['Margaret S. Pearle', 'Brian R. Matlaga', 'Jodi A. Antonelli', 'Gary N. Asher', 'Thomas Chi', 'Ryan S. Hsi', 'Sennett K. Kim', 'Erin Kirkby', 'Bodo Knudsen', 'Kevin Koo', 'Naim M. Maalouf', 'Vernon M. Pais Jr', 'Ann Paris', 'Kristina L. Penniston', 'Kymora B. Scotland', 'Necole Streeper', 'Gregory Tasian', 'Kyle D. Wood', 'Justin B. Ziemba'],
        // Autori spracovanej studie JASN 2026;37(8):1764-1772 (doi 10.1681/ASN.0000001046,
        // PMID 41719070) - 7 mien overenych cez PubMed 2026-09-11.
        'cielovy-systolicky-tlak-120-ckd-kdigo-realna-prax' => ['Hyeok-Hee Lee', 'So Mi Jemma Cho', 'Cian P. McCarthy', 'Tae-Hyun Yoo', 'Rishi K. Wadhera', 'Eric A. Secemsky', 'Pradeep Natarajan'],
        // Autori spracovanej studie Ren Fail 2026;48(1):2687223 (doi 10.1080/0886022X.2026.2687223,
        // PMID 42556871) - 6 mien overenych cez PubMed 2026-09-11.
        'bmi-hematokrit-diabetes-2-typu-riziko-zlyhania-obliciek' => ['Yakun Wang', 'Xinjia Guo', 'Yanhong Li', 'Qiyu Fu', 'Chong Zhang', 'Shoujun Bai'],
        // Autori spracovanej randomizovanej studie Cell Metab 2026 (doi 10.1016/j.cmet.2026.07.020,
        // PMID 42660124, NCT02706262) - 8 mien overenych cez PubMed 2026-09-11.
        'ketogenna-dieta-metabolicke-zdravie-pecen-randomizovana-studia' => ['Max C. Petersen', 'Gordon I. Smith', 'Sarah S. Farabi', 'Hector H. Palacios', 'Mahalakshmi Shankaran', 'Marc K. Hellerstein', 'Bruce W. Patterson', 'Samuel Klein'],
        'wearables-dialyza-nefrologia-dokazy-a-limity' => ['Madelena Stauss', 'Htay Htay', 'Jeroen P. Kooman', 'Thomas Lindsay', 'Alexander Woywodt'],
        // Autori spracovanej studie Ren Fail 2026;48(1):2656545 (doi 10.1080/0886022X.2026.2656545,
        // PMID 42613737) - 12 mien overenych cez PubMed 2026-09-11.
        'transverzalna-koaxialna-biopsia-nativnej-oblicky-vytaznost' => ['Lei Huang', 'Xiaolin Zhan', 'Lin Chen', 'Jing Zhang', 'Nanyan Luo', 'Yangyang Wang', 'Dongmei Wang', 'Jie Liu', 'Lili Ren', 'Mian Li', 'Qi Yang', 'Haiyu Luo'],
        // Autori spracovanej suhrnnej analyzy PLOS ONE 2026;21(8):e0356873
        // (doi 10.1371/journal.pone.0356873) - 5 mien overenych cez Crossref 2026-09-06.
        'tenapanor-vyssia-davka-kostna-resorpcia-crevna-pasaz' => ['Nobuo Nagano', 'Shin Tokunaga', 'Shinji Asada', 'Masafumi Fukagawa', 'Tadao Akizawa'],
        // Autori spracovanej kohortovej studie CJASN 2026;21(7):1198-1206
        // (doi 10.2215/CJN.0000001063, PMID 42133950) - 7 mien overenych cez PubMed 2026-09-06.
        'vysokoobjemova-hdf-mortalita-incidentni-dialyzovani-pacienti' => ['Yan Zhang', 'Anke Winter', 'Linda H. Ficociello', 'Smriti Arya', 'Stefano Stuard', 'Len A. Usvyat', 'Kamyar Kalantar-Zadeh'],
        // Autori spracovaneho prehladu Nature Reviews Nephrology 2026
        // (doi 10.1038/s41581-026-01117-6) - 11 mien overenych cez Crossref 2026-09-06.
        'zapal-terapeuticky-ciel-ckd-renalne-kardiovaskularne-vysledky' => ['Katherine R. Tuttle', 'Mehmet Kanbay', 'Radica Z. Alicic', 'Juan Jesus Carrero', 'Sidar Copur', 'Ann Marie Navar', 'Brendon L. Neuen', 'Vlado Perkovic', 'Peter Rossing', 'Nikolaus Marx', 'Paul M. Ridker'],
        // Autori spracovaneho prehladu Via practica 2026;23(2):62-65 - mena a titul
        // overene na verejnej stranke vydavatela SOLEN 2026-09-13.
        'inkretinove-agonisty-masld-mash-pecen-ckd' => ['Ľubomír Horák', 'Anna Šarocká'],
        // Autori spracovaneho prehladu Curr Opin Nephrol Hypertens 2026
        // (doi 10.1097/MNH.0000000000001225) - mena overene cez PubMed 2026-09-13.
        'steatoticke-ochorenie-pecene-riziko-ckd' => ['William R. Marshall', 'Smeeta Sinha', 'Darren Green', 'Philip A. Kalra'],
        // Autori spracovanej studie Circ Popul Health Outcomes 2026;e013042
        // (doi 10.1161/circoutcomes.125.013042) - 8 mien overenych cez Crossref 2026-09-06.
        'ckm-riziko-mladi-dospeli-79-percent-vyznam' => ['Vaishnavi Krishnan', 'Hongyan Ning', 'Daniel A. Notterman', 'Noreen Goldman', 'Sadiya S. Khan', 'Nilay S. Shah', 'Norrina B. Allen', 'Donald M. Lloyd-Jones'],
        // Autori spracovanej studie REVEAL-CKD (BMJ Open 2023;13:e067386,
        // doi 10.1136/bmjopen-2022-067386, PMID 37217263) - 12 mien overenych cez PubMed 2026-09-06.
        'nerozpoznana-ckd-hypertenzia-kardiovaskularne-ochorenie' => ['Navdeep Tangri', 'Takahito Moriyama', 'Markus P. Schneider', 'Jean Baptiste Virgitti', 'Luca De Nicola', 'Michael Arnold', 'Salvatore Barone', 'Elizabeth Peach', 'Eric Wittbrodt', 'Hungta Chen', 'Krister Jarbrink', 'Pamela Kushner'],
        // Autori spracovanej retrospektívnej štúdie CJASN 2026;21(6):1048-1050
        // (doi 10.2215/CJN.0000001042, PMID 41848790) - 10 mien overených cez
        // PubMed a Crossref 2026-09-13.
        'negativny-geneticky-test-oblicky-sekvenovanie-exomu' => ['Shwetha Bindhu', 'Euyn Lim', 'Chloe Borden', 'Michael George', 'Xin Yee Tan', 'Mary-Beth Roberts', 'Sarah Mazzola', 'Fang Zhao', 'Yu-Wei Cheng', 'Xiangling Wang'],
        // Autori spracovanej post hoc analyzy PROTECT (CJASN 2026;21(4):578-592,
        // doi 10.2215/CJN.0000000961, PMID 41428405) - 8 mien overenych cez Crossref a PubMed 2026-09-06.
        'kompletna-remisia-proteinurie-igan-protect-post-hoc' => ['Hiddo J. L. Heerspink', 'Brad H. Rovin', 'Radko Komers', 'Bruce Hendry', 'Alex Mercer', 'Priscila Preciado', 'Edward Murphy', 'Vladimir Tesar'],
        // Autori spracovanej studie APPLAUSE-IgAN (N Engl J Med 2026;395(5):465-477,
        // doi 10.1056/NEJMoa2600743, PMID 41910396) - 29 mien overenych cez PubMed 2026-09-06.
        'iptakopan-iga-nefropatia-applause-igan-24-mesiacov' => ['Jonathan Barratt', 'Necmi Eren', 'Naoki Kashihara', 'Bart Maes', 'Dana V. Rizk', 'Brad H. Rovin', 'Hernan Trimarchi', 'Hong Zhang', 'Weiming Wang', 'Ismail Kocyigit', 'Chuanming Hao', 'Vladimir Tesar', 'Kenan Turgutalp', 'Li Yang', 'Guangqun Xing', 'Valter Duro Garcia', 'Seung Hyeok Han', 'Wanhong Lu', 'Antonio Pisani', 'Julia Weinmann-Menke', 'Frank Eitner', 'Nicolas Guerard', 'Dmytro Butylin', 'Luca Monaco', 'Emil Scosyrev', 'Annabel Magirr', 'Ronny Renfurm', 'Thomas Hach', 'Vlado Perkovic'],
        // Autori spracovanej studie Bax24 (Lancet 2026;407(10532):988-999,
        // doi 10.1016/S0140-6736(25)02549-8, PMID 41794437) - 14 mien overenych cez PubMed
        // a Crossref 2026-09-06. Spolupracujuci skusajuci (Bax24 investigators) nie su autori.
        'baxdrostat-rezistentna-hypertenzia-bax24' => ['Michel Azizi', 'Jenifer M. Brown', 'Jamie P. Dwyer', 'John M. Flack', 'Erica S. W. Jones', 'Raisa Kurlyandskaya', 'Hongjian Li', 'Filip Birve', 'Aina S. Lihn', 'Shira Perl', 'Markus P. Schlaich', 'Hirotaka Shibata', 'Ji-Guang Wang', 'Bryan Williams'],
        // Autori spracovanej studie Ecotoxicol Environ Saf 2026;309:119529
        // (doi 10.1016/j.ecoenv.2025.119529, PMID 41353804) - 7 mien overenych cez Crossref a PubMed 2026-09-06.
        'mmp2-mmp9-toxicke-kovy-chronicka-choroba-obliciek' => ['Hsi-Hsien Chen', 'Chih-Yin Wu', 'Sheng-Lun Hsu', 'Horng-Sheng Shiue', 'Mei-Chieh Chen', 'Wei-Jen Chen', 'Yu-Mei Hsueh'],
        // Autori spracovanej studie Clin Kidney J 2026;19(4):sfag052
        // (doi 10.1093/ckj/sfag052, PMID 42027896) - 12 mien overenych cez PubMed 2026-09-06.
        'rbv-monitorovanie-intradialyzacna-hypotenzia-predikcia' => ['Julien Aniort', 'Thomas Bachelet', 'Pascal Seris', 'Thibault Dolley-Hitze', 'Marc Bouiller', 'Camilia Beji', 'Valerie Batel', 'Bruno Pereira', 'David Attaf', 'Pascal Kopperschmidt', 'Anne-Elisabeth Heng', 'Bernard Canaud'],
        'zastava-obehu-pocas-hemodialyzy-mimotelovy-okruh' => ['Noor Hanita Zaini', 'Noor Hasliza Che Seman'],
        // Autori spracovanej studie J Antimicrob Chemother 2026;81(10)
        // (doi 10.1093/jac/dkag304, PMID 42683513) - 10 mien overenych cez PubMed a Crossref
        // 2026-09-09. Bibliograficky zaznam uvadza iba iniciialy krstnych mien.
        'flukloxacilin-cefazolin-aki-stafylokokova-bakteriemia' => ['F. S. Sinkeler', 'I. J. E. Kouijzer', 'N. G. L. Jager', 'J. ten Oever', 'E. Leegwater', 'J. Gisolf', 'D. Reuling', 'Z. M. Spoel', 'M. P. M. Hensgens', 'R. J. Brüggemann'],
        // Autori spracovanej studie Kidney Medicine 2026;101510
        // (doi 10.1016/j.xkme.2026.101510) - 8 mien overenych cez Crossref a Semantic Scholar
        // 2026-09-09; praca este nema PMID.
        'klinicka-krehkost-cfs-mortalita-dialyza-validacia' => ['Maxime Ingwiller', 'François Chantrel', 'Thierry Krummel', 'Clotilde Muller', 'Yves Dimitrov', 'Nadia Honoré', 'Sophie Brokhès-Le Calvez', 'Thierry Hannedouche'],
        // Autori spracovanej studie Clin Kidney J 2026;19(8):sfag233
        // (doi 10.1093/ckj/sfag233, PMID 42564550) - 17 mien overenych cez PubMed 2026-09-09.
        'dialyzacna-modalita-prezivanie-oktogenari-pd-hd' => ['Néstor Toapanta', 'María Antonieta Azancot', 'Jordi Comas', 'Natalia Ramos', 'Juan León-Román', 'Marc Patricio-Liébana', 'Jorge Sánchez Olaya', 'Tiffany Alvarez', 'Efraín Tatis', 'Sara Nuñez', 'Natalia Padron', 'Héctor Bedoya', 'Iván Zamora', 'Jaume Tort', 'Oriol Bestard', 'Francesc Moreso', 'María José Soler'],
        // Autori spracovanej post hoc analyzy ACCORD (Am J Kidney Dis 2026,
        // doi 10.1053/j.ajkd.2026.05.009, PMID 42468834) - 17 mien overenych cez PubMed
        // a Crossref 2026-09-09. Prvym autorom je Xi Meng; sekundarny zdroj Medscape
        // nespravne uvadzal ako prveho autora korespondujuceho Guanga Ninga.
        'cas-v-cielovom-rozmedzi-hba1c-tlak-renalne-vysledky-accord' => ['Xi Meng', 'Yueyue Wang', 'Xiaoyun Zhang', 'Siyu Wang', 'Zhiping Tan', 'Kan Wang', 'Xuan Zhao', 'Mian Li', 'Tiange Wang', 'Zhiyun Zhao', 'Jieli Lu', 'Min Xu', 'Jie Zheng', 'Weiqing Wang', 'Guang Ning', 'Yufang Bi', 'Yu Xu'],
        // Autori spracovaneho textu Nat Rev Endocrinol 2026
        // (doi 10.1038/s41574-026-01300-6, PMID 42680831) - 6 mien overenych cez PubMed
        // a Crossref 2026-09-09.
        'obezita-multifaktorialne-ochorenie-skrining-nefrologia' => ['Elisabeth F. C. van Rossum', 'Mariëtte R. Boon', 'Renate E. H. Meeusen', 'Caroline B. Terwee', 'Aart-Jan Boor', 'Erica L. T. van den Akker'],
        // Autorka spracovaneho spravodajskeho textu Medscape Medical News (4. 9. 2026);
        // primarnym dokumentom je diskusny material FDA/CDRH s institucionalnym autorstvom,
        // ktore sa v tomto zozname neuvadza.
        'regulacia-medicinskej-umelej-inteligencie-fda-nefrologia' => ['Steph Weber'],
        // Autori spracovanej studie Hemodial Int 2026 (doi 10.1111/hdi.70122, PMID 42702583) -
        // 6 mien overenych cez PubMed 2026-09-09.
        'cievny-pristup-nemozny-avf-avg-planovanie-dialyzy' => ['Rafael Figueiredo', 'Hugo Diniz', 'Joana Ferreira', 'Jorge Costa Lima', 'Armando Mansilha', 'Luís Coentrão'],
        // Autori spracovanej kazuistiky J Nephrol 2026 (doi 10.1093/joneph/aajag235,
        // PMID 42700380) - 5 mien overenych cez PubMed 2026-09-09. Slovenska praca
        // (Kosice, Martin) v spolupraci s NRL pre mykobakterie v Prahe.
        'mycobacterium-fortuitum-kultivacne-negativna-peritonitida-pd' => ['Eva Schreterová', 'Jaroslav Rosenberger', 'Tatiana Baltesová', 'Matúš Dohál', 'Věra Dvořáková'],
        // Autori spracovanej studie J Nephrol 2026 (doi 10.1093/joneph/aajag186,
        // PMID 42687747) - 5 mien overenych cez PubMed 2026-09-09.
        'porucha-cuchu-hemodialyza-kognicia-albumin' => ['Saliha Yıldırım', 'Gülay Turgay', 'Ayşe Zeynep Bal', 'Emre Tutal', 'Siren Sezer'],
        // Autorky spracovanej studie J Nephrol 2026 (doi 10.1093/joneph/aajag176,
        // PMID 42687760) - presne dve, overene cez PubMed 2026-09-09.
        'ppi-h2-antihistaminika-nsaid-ckd-progresia' => ['Susin Park', 'Pusoon Chun'],
        // Autori ACG guideline 2022, PMID 34807007, a systematickeho prehladu
        // Pharmacol Res Perspect 2020, DOI 10.1002/prp2.651, overeni cez PubMed/PMC 2026-09-17.
        'ppi-dlhodobe-uzivanie-dokazy-prax' => ['Philip O. Katz', 'Kerry Dunbar', 'Felice H. Schnoll-Sussman', 'Katarina B. Greer', 'Rena Yadlapati', 'Stuart Jon Spechler', 'Mohamed Ben-Eltriki', 'Carolyn J. Green', 'Malcolm Maclure', 'Vijaya Musini', 'Ken L. Bassett', 'James M. Wright'],
        // Autori spracovanej meta-analyzy Clinical Obesity 2026, DOI 10.1111/cob.70111,
        // PMID 42670242, overeni cez Crossref/OpenAlex 2026-09-17.
        'tirzepatid-vs-semaglutid-ucinnost-bezpecnost-nefro' => ['Giovanna Pagani Paccola', 'Roberta Fernandes de Oliveira', 'Matheus Menão Mochetti', 'Fernanda Pataro Marsola Razera', 'Rafael Vecchi', 'Renan Canale Peres Montanher'],
        // Autorka spracovaneho pacientskeho komentara CJASN 2026
        // (doi 10.2215/CJN.0000001228, PMID 42709610) - jedina autorka, overene
        // cez PubMed 2026-09-09.
        'retransplantacia-obliciek-po-zlyhani-stepu-prekazky' => ['Kimberly Brown Marsh'],
        // Autori spracovaneho prehladu JASN 2026 (doi 10.1681/ASN.0000001272,
        // PMID 42709582) - 5 mien overenych cez PubMed 2026-09-09.
        'oblicka-na-cipe-organoidy-mechanicke-sily' => ['Abigail Daily', 'Nanditha Anandakrishnan', 'Jonathan Haydak', 'Jonathan Himmelfarb', 'Evren U. Azeloglu'],
        // Autori spracovaneho pracovneho dokumentu The Anthropic Institute
        // Working Paper No. 2026-02 - 5 mien z titulnej strany PDF, overene 2026-09-09.
        // Interaktivny prehliadac uvadza druheho autora ako "Chad Jones", pracovny
        // dokument ako "Charles I. Jones" - ta ista osoba.
        'ai-ekonomicke-scenare-2030-praca-zdravotnictvo' => ['Anton Korinek', 'Charles I. Jones', 'Szymon Sacher', 'Tess Cotter', 'Peter McCrory'],
        // Autori spracovaného Core Curriculum 2026 (Am J Kidney Dis, doi 10.1053/j.ajkd.2026.06.008,
        // PMID 42726032) — presne dvaja, AuthorList CompleteYN=Y, overené cez PubMed eutils 2026-09-14.
        'komplement-oblicky-iga-nefropatia-inhibicia-klinik' => ['Joshua M. Thurman', 'Felix Poppelaars'],
        // Ten istý Core Curriculum 2026 (PMID 42726032), širší prehľad patofyziológie/diagnostiky/terapie;
        // autori overení znova cez PubMed eutils + Crossref 2026-11-01.
        'komplement-nefrologia-patofyziologia-diagnostika-terapia' => ['Joshua M. Thurman', 'Felix Poppelaars'],
        // KÓD-01 (Beh 117): tieto články neboli v kurátorskej mape, preto sa pôvodný autor
        // vyťažoval fallbackom z „Zdroj:“ v skrátenej notácii („Rovin BH“, „Floege J“),
        // čím tá istá osoba dostala dve identity vo widgete aj vo filtri ?autor=.
        // Plné mená z PubMed efetch (AuthorList), overené 2026-09-29.
        'cielenie-b-buniek-imunitne-podmienene-nefropatie-kdigo' => ['Jürgen Floege', 'Isabelle Ayoub', 'Silke R. Brix', 'Kirk N. Campbell', 'Richard Furie', 'Patrick H. Nachman', 'Sydney C.W. Tang', 'Nicola M. Tomas', 'Marina Vivarelli', 'Michael Cheung', 'Jennifer M. King', 'Morgan E. Grams', 'Michel Jadoul', 'Brad H. Rovin'],
        'iga-nefropatia-kdigo-komentar-komplement-b-bunky-endotelin' => ['Brad H. Rovin', 'Jonathan Barratt', 'H. Terence Cook', 'Irene L. Noronha', 'Heather N. Reich', 'Yusuke Suzuki', 'Sydney C.W. Tang', 'Hernán Trimarchi', 'Jürgen Floege'],
        'kdigo-ckm-syndrom-oblicka-v-strede' => ['Adeera Levin', 'Nisha Bansal', 'Ian H. de Boer', 'Morgan E. Grams', 'Michel Jadoul', 'Jozine M. ter Maaten', 'Reem A. Mustafa', 'Peter Rossing', 'Michael Cheung', 'Jennifer M. King', 'Amy Earley', 'Paul E. Stevens'],
        'obezita-kardiometabolicke-zdravie-ckd-ckm-ramec' => ['Roy O. Mathew', 'Annie Hong', 'Yoko Narasaki', 'Enrica Fung', 'Dianne Cheung', 'Jennifer Han', 'Matthew S. Durstenfeld', 'Priscilla Y. Hsue', 'Connie M. Rhee'],
        'umela-inteligencia-adpkd-klinicke-vyuzitie' => ['Niloufar Ebrahimi', 'Wisit Cheungpasitporn', 'Fouad T. Chebib', 'Abdul Hamid Borghol', 'Zohreh Gholizadeh Ghozloujeh', 'Sayna Norouzi', 'Amir Abdipour'],
        // Autor spracovaného obrazového prehľadu Medscape Reference „You've Got Worms!
        // Common Intestinal Macroparasites" (2026-10-02) — jediný uvedený autor; recenzent
        // (Russell W. Steele) ani redaktor (Michael Langberg) sa medzi autorov nepočítajú.
        // Byline načítaný z verejne prístupnej stránky, overené 2026-10-08.
        'crevne-helmintozy-nefrologia-strongyloidoza-imunosupresia' => ['Lars Grimm'],
        // Prednášajúci vzdelávacieho programu NephroLIVE „Rekurrenz der Grundkrankheit
        // nach Transplantation" (streamed-up.com) — tri mená z verejne dostupného
        // programu, overené 2026-10-08. Vedecké vedenie (Mario Schiffer) je redakčná
        // úloha, nie autorstvo prednášky, preto sa medzi autorov neuvádza.
        'rekurencia-glomerularnych-ochoreni-transplantacia-oblicky' => ['Harald Rupprecht', 'Janina Müller-Deile', 'Claudia Seikrit'],
        // Autori odporúčania AAP Pediatrics 2026;158(4):e2026078565
        // (doi 10.1542/peds.2026-078565, PMID 42803578), overení cez PubMed 2026-10-08.
        'infekcie-mocovych-ciest-deti-kratsia-liecba-diagnostika' => ['Brian K. Alverson', 'David S. Hains', 'Stephen M. Downs', 'Rana E. El Feghaly', 'Catherine S. Forster', 'Shabnam Jain', 'Andrea Johnston', 'Tej K. Mattoo', 'Caleb P. Nelson', 'Olusoji Olakanpo', 'Hansel J. Otero', 'Craig A. Peters', 'Nicole M. Poppinga', 'Dipanwita Saha', 'Alan R. Schroeder', 'Emily Senerth', 'Lauren Pilcher', 'Susan K. Flinn', 'Rebecca L. Morgan', 'Reem A. Mustafa'],
        // Autori spracovaného naratívneho prehľadu Clin Kidney J 2026;19(10):sfag288
        // (doi 10.1093/ckj/sfag288, PMID 42824684) — presne traja, overené cez PubMed
        // 2026-10-08. Autori doplnkového zdroja (séria CRRT) sa neuvádzajú, článok je
        // spracovaním prehľadu, nie tejto série.
        'korekcia-hyponatriemie-rychlost-bezpecnost' => ['Kamel S. Kamel', 'Ziv Harel', 'Martin Schreiber'],
        // Autori spracovanej prierezovej štúdie J Emerg Med 2026
        // (doi 10.1016/j.jemermed.2026.09.009) — 7 mien overených cez Crossref
        // a otvorený plný text vydavateľa 2026-10-08; záznam zatiaľ nebol v PubMed.
        'urolitiaza-urgentny-prijem-ct-ultrasonografia' => ['Grace V. Riley', 'Kevin G. Buell', 'Eric Moyer', 'Kyle Bernard', 'Evan J. Panken', 'Richard J. Fantus', 'Michael Gottlieb'],
        // Autorka spracovaného komentára Medscape z 30. septembra 2026;
        // meno a autorstvo overené na verejnom výpise stránky Medscape 2026-10-08.
        'skor-nez-pacienta-oznacime-nespolupracujuceho' => ['Raghda Rashad'],
        // Autori spracovanej kohortovej štúdie RMD Open 2025;11:e005877
        // (doi 10.1136/rmdopen-2025-005877, PMID 41120201), overení cez PubMed/PMC 2026-10-08.
        'vysadenie-glukokortikoidov-lupus-lupusova-nefritida' => ['Ioannis E. Michelakis', 'Alexandros Panagiotopoulos', 'Eleni Kapsia', 'John Boletis', 'Smaragdi Marinaki', 'Petros P. Sfikakis', 'Maria G. Tektonidou'],
        // Účastníci a autori spracovaného odborného rozhovoru Medscape z 2. októbra 2026;
        // mená, úlohy a dátum overené v metadátach a prepise verejne dostupnej stránky 2026-10-08.
        'stitna-zlaza-diabetes-oblicky-hba1c-glykemia' => ['Kaniksha Desai', 'Shashank Joshi'],
        // Autori spracovanej analýzy JACC Heart Fail 2026;14(9):103111
        // (doi 10.1016/j.jchf.2026.103111, PMID 42201301) — 12 mien overených cez
        // PubMed a byline verejne dostupnej stránky Medscape 2026-10-17.
        'renin-aldosteron-dapagliflozin-spironolakton-hfpef' => ['João Pedro Ferreira', 'Pedro Marques', 'João Sérgio Neves', 'Ana Rita Leite', 'Cláudia Teixeira', 'Francisca Saraiva', 'Abhinav Sharma', 'Faiez Zannad', 'Joana Pimenta', 'Ricardo Fontes-Carvalho', 'Adelino Leite-Moreira', 'Francisco Vasques-Nóvoa'],
        // Účastníci spracovaného odborného rozhovoru Medscape Digital Health Pulse
        // zo 16. októbra 2026; mená a úlohy overené v bylinu verejne dostupnej stránky 2026-10-17.
        'ai-klinicka-prax-strategia-zacina-problemom' => ['Nelly Abulata', 'Deepti Pandita'],
        'ai-governance-klinicka-prax-nefrologia' => ['Nelly Abulata', 'Deepti Pandita'],
        // Autorka spracovanej správy Medscape Medical News zo 16. októbra 2026;
        // meno overené v bylinu verejne dostupnej stránky 2026-10-17.
        'automatizovane-podavanie-inzulinu-dm2-dialyza' => ['Miriam E. Tucker'],
        // Autorka spracovanej kongresovej správy Medscape z EASD 2026 (13. 10. 2026);
        // meno overené v bylinu verejne dostupnej stránky 2026-10-17.
        'nizkoenergeticka-dieta-cvicenie-remisia-dm2-reset' => ['Nancy A. Melville'],
        // Autori spracovanej kohortovej štúdie Front Med (Lausanne) 2026;13:1910302
        // (doi 10.3389/fmed.2026.1910302, PMID 42812376) a autorka nadväzujúcej
        // správy Physicians Weekly (14. 10. 2026) – 6 mien overených 2026-10-18.
        'progresia-kalcifikacie-koronarnych-arterii-ckd-horcik-pth' => ['Yutong Chen', 'Wenhao Qiu', 'Yinglan Shu', 'Lifeng Lu', 'Yindeng Luo', 'Jolynn Tumolo'],
        // Hlavní autori kľúčových publikácií spracovaných v prehľade Q3 2026: ORIGIN 3 (NEJM 2026,
        // PMID 41196369), APPEAR-C3G (Lancet 2025, PMID 41016405), FINE-ONE (NEJM 2026, PMID 41780000),
        // MAJESTY (NEJM 2026, PMID 42246654), ESC/ERA 2026 (Eur Heart J 2026, PMID 42661426) a HCPLive.
        'cielena-liecba-glomerulopatii-skrining-ckd-q3-2026' => ['Richard Lafayette', 'Jonathan Barratt', 'David Kavanagh', 'Richard J. H. Smith', 'Hiddo J. L. Heerspink', 'Janet B. McGill', 'Fernando C. Fervenza', 'Ana Malvar', 'Kevin Damman', 'William G. Herrington', 'Alex Hillenbrand'],
        // Všetkých 21 autorov pozičného stanoviska International Alliance for POCUS in Nephrology
        // (Clin Kidney J 2024;17(11):sfae245, doi 10.1093/ckj/sfae245, PMID 39502372) a Kidney360 2021.
        'integracia-pocus-do-nefrologie-klinicky-prinos-skolenie-bezpecnost' => ['Abhilash Koratala', 'Eduardo R. Argaiz', 'Gregorio Romero-González', 'Nathaniel Reisinger', 'Siddiq Anwar', 'William Beaubien-Souligny', 'Bhavna Bhasin-Chhabra', 'Hugo Diniz', 'Marco Vaca Gallardo', 'Fredzzia Graterol Torres', 'Faeq Husain-Syed', 'Jennifer Hanko', 'Aala Jaberi', 'Amir Kazory', 'Rupesh Raina', 'Claudio Ronco', 'Octavio J. Salgado', 'Sidharth Kumar Sethi', 'Vanessa Villavicencio-Cerón', 'Manjusha Yadla', 'Marcus Gomes Bastos'],
        // Všetkých 45 menovaných autorov randomizovanej štúdie ICRAKI (N Engl J Med 2026,
        // doi 10.1056/NEJMoa2608397, PMID 42873070) overených v PubMed zázname 2026-10-18.
        'intermitentna-hemodialyza-vs-crrt-aki-kriticky-chori-icraki' => ['Stéphane Gaudry', 'Marouane Boubaya', 'Guillaume Louis', 'Khalil Chaïbi', 'Etienne de Montmollin', 'Julien Bohé', 'Maxime Desgrouas', 'Clément Devautour', 'Adrien Joseph', 'Bruno Mégarbane', 'Christophe Camus', 'Pierre Bailly', 'Alexis Lambour', 'Romain Arrestier', 'Samir Jaber', 'Adrien Robine', 'Nicolas Chudeau', 'Guillaume Chevrel', 'Béatrice La Combe', 'Jonathan Nicolas', 'Laurent Argaud', 'Côme Bureau', 'Antoine Kimmoun', 'Noémie Zucman', 'Jean-Damien Ricard', 'Guillaume Thiery', 'Stanislas Faguer', 'Mathieu Jozwiak', 'Nathan Ferrand', 'Benjamin Chousterman', 'Mehdi Marzouk', 'Julien Cadiet', 'Alain Combes', 'Arnaud Mari', 'Damien Contou', 'Roland Amathieu', 'Daniel Da Silva', 'Charlotte Salmon Gandonnière', 'Pierre-André Rodie-Talbere', 'Isabelle Durand-Zaleski', 'Patrick Rossignol', 'Jean-Pierre Quenot', 'Lucie Biard', 'Coralie Bloch', 'Didier Dreyfuss'],
        // Všetci šiesti autori spracúvanej pôvodnej práce (PLOS Med 2026;23(9):e1005213,
        // doi 10.1371/journal.pmed.1005213, PMID 42752434), overení v Crossref a PubMed 2026-10-24.
        'rem-spanok-riziko-83-ochoreni-uk-biobank' => ['Jingsong Luo', 'Ruiyi Liu', 'Jie Yin', 'Wangnan Cao', 'Shengzhi Sun', 'Rui Chen'],
        // Všetkých deviť autorov spracúvanej pôvodnej práce (Clin Transl Sci 2026;19(10):e70730,
        // doi 10.1111/cts.70730, PMID 42806593), overení v zázname PubMed 2026-10-24.
        'rituximab-relabujuca-refrakterna-lupus-nefritida-metaanalyza' => ['Xiaolong Wang', 'Shuang Liang', 'Xiaowei Sun', 'Fuling Wang', 'Guichun Tang', 'Weizhu Deng', 'Meng Li', 'Qian Wang', 'Zheyi Dong'],
        // Autor spracúvaného komentára Medscape Family Medicine (22. 10. 2026), byline overený
        // na verejne prístupnej stránke zdroja 2026-10-24.
        'skrining-ckd-mlady-dospely-preventivne-odbery' => ['Charles P. Vega'],
        // Autorka spracúvanej správy Medscape Medical News z UEG Week 2026 (22. 10. 2026),
        // byline overený na verejne prístupnej stránke zdroja 2026-10-24.
        'obefazimod-ulcerozna-kolitida-abtect-maintenance-nefrologicky-pohlad' => ['Becky McCall'],
        // Všetkých sedem autorov spracúvaného Cochranovho prehľadu (Cochrane Database Syst Rev
        // 2026;10(10):CD013423, doi 10.1002/14651858.CD013423.pub3, PMID 42849912),
        // overení v Crossref a PubMed 2026-10-24.
        'farmaceuticky-marketing-predpisovanie-liekov-nefrologia' => ['Barbara Mintzes', 'Joel Lexchin', 'Quinn Grundy', 'Alice Fabbri', 'Geoffrey K. P. Spurling', 'Riaz Qureshi', 'Lisa Bero'],
        // Všetkých 14 autorov spracúvanej pôvodnej práce (J Affect Disord 2026;416:122588,
        // doi 10.1016/j.jad.2026.122588, PMID 42838231), overení v zázname PubMed 2026-10-24.
        'konopa-riziko-bipolarnej-poruchy-metaanalyza' => ['Cecilia Sanjuan-Ortiz', 'Paula Querol', 'Claudia Aymerich', 'Nuria Laherran', 'Fanny Ditlevsen', 'Pablo Navalón', 'Luis M. Rojo-Bofill', 'Allan H. Young', 'Celso Arango', 'Aditya Sharma', 'Marta Di Forti', 'Robin M. Murray', 'Christoph U. Correll', 'Gonzalo Salazar de Pablo'],
        // Autorka spracúvanej správy Medscape News Canada (22. 10. 2026), byline overený
        // na verejne prístupnej stránke zdroja 2026-10-24.
        'ai-zapisovace-zdravotna-dokumentacia-nefrologia' => ['Marilynn Larkin'],
        // Všetkých osem autorov spracúvanej pôvodnej práce (Health Communication 2026,
        // doi 10.1080/10410236.2026.2734167), overení v Crossref 2026-10-24.
        'stigma-glp1-komunikacia-s-pacientom-nefrologia' => ['Braidyn Lazenby', 'Ashley Guidry', 'Sarah Price', 'Md Sazzad Mahmud Shuvo', 'Tursynay Alikhanova', 'Chloe Morrison', 'Nicole Davis', 'Madison Lenard'],
        // Autorka spracúvanej správy Medscape Medical News (20. 10. 2026), byline overený
        // na verejne prístupnej stránke zdroja 2026-10-24.
        'retatrutid-glp1-plateau-trojity-agonista' => ['Julie Peck'],
        // Všetci štyria autori spracúvanej pôvodnej kazuistiky (Fed Pract 2026;43(10):390-393,
        // doi 10.12788/fp.0763), overení v hlavičke článku na verejne prístupnej stránke 2026-10-24.
        'kratom-naltrexon-abstinencna-reakcia-kazuistika' => ['Jennifer L. Cole', 'Leah B. Pittman', 'Jomo C. Osborne', 'Michael N. Osinski'],
        // Všetkých 15 autorov oboch konferenčných abstraktov štúdie SIMPLIFIED (ASN Kidney Week 2026,
        // FR-OR101 a FR-PO0503), overených priamo v abstraktoch 2026-11-01. Spracovaným zdrojom je
        // abstrakt štúdie, preto patria sem; autorka správy Medscape (Nancy A. Melville) nie je
        // autorkou štúdie a neuvádza sa tu.
        'simplified-vitamin-d3-dialyza-mortalita' => ['Rona M. Smith', 'Molly Cui', 'Fergus Caskey', 'Afzal Chaudhry', 'John Cunningham', 'Toby Humphrey', 'Sandip Mitra', 'Inez Schoenmakers', 'Adam P. Wagner', 'David C. Wheeler', 'Ian Wilkinson', 'Edward C. F. Wilson', 'Amer Yahia', 'Simon Bond', 'Thomas Hiemstra'],
        // Finálna analýza ORIGIN 3 (NEJM; doi 10.1056/NEJMoa2510198, PMID 41196369), autori Crossref 2026-11-02.
        'trutakna-atacicept-iga-nefropatia-origin-3-finalna-analyza' => ['Richard Lafayette', 'Sean J. Barbour', 'Robert M. Brenner', 'Kirk N. Campbell', 'Tom Doan', 'Necmi Eren', 'Jürgen Floege', 'Vivekanand Jha', 'Beom Seok Kim', 'Adrian Liew', 'Bart Maes', 'Atanu Pal', 'Roberto Pecoits-Filho', 'Richard K.S. Phoon', 'Dana V. Rizk', 'Hitoshi Suzuki', 'Vladimir Tesař', 'Hernán Trimarchi', 'Xuelian Wei', 'Hong Zhang', 'Jonathan Barratt'],
        // Konsenzus o cystinúrii (J Endourol 2020; doi 10.1089/end.2019.0703), autori Crossref 2026-11-02.
        'cystinuria-genetika-diagnostika-komplexna-liecba' => ['Brian H. Eisner', 'David S. Goldfarb', 'Michelle A. Baum', 'Craig B. Langman', 'Gary C. Curhan', 'Glenn M. Preminger', 'John C. Lieske', 'Gyan Pareek', 'Kay Thomas', 'Anna L. Zisman', 'Dimitri Papagiannopoulos', 'Roger L. Sur'],
        // ESMO klinické odporúčania RCC (Ann Oncol; doi 10.1016/j.annonc.2026.08.006), autori Crossref 2026-11-02.
        'karcinom-oblicky-diagnostika-liecba-nefrologicky-prehlad' => ['N.B. Haas', 'T.B. Powles', 'P. Tomczak', 'S.H. Park', 'B. Venugopal', 'S.N. Symeonides', 'T. Ferguson', 'Y.-H. Chang', 'J.-L. Lee', 'P. Sawrycki', 'N. Sarwar', 'H. Gurney', 'M. Gross-Goupil', 'J.M. Burke', 'G. Doshi', 'J. Cornell', 'J.E. Burgents', 'R.F. Perini', 'T.K. Choueiri'],
        // Komentár AJKD k improvizovanej HD (doi 10.1053/j.ajkd.2020.11.024, PMID 33771393), autori Crossref 2026-11-02.
        'improvizovana-hemodialyza-kvalita-vody-dialyzacneho-roztoku' => ['Keiko I. Greenberg', 'Michael J. Choi'],
        // NEJM AI o digitálnych nerovnostiach (doi 10.1056/AIp2600103), autori Crossref 2026-11-02.
        'digitalne-zdravotnictvo-nerovnosti-who-nefrologia' => ['Yeon-Mi Hwang', 'Brian T. Rice', 'Tina Hernandez-Boussard'],
        // CT myosteatóza pri HD (PMID 42599101), autori PubMed efetch 2026-11-02.
        'myosteatoza-hemodialyza-ct-kvalita-svalstva' => ['Takahiro Yajima', 'Maiko Arao'],
        // Kohorta BPD a somatické riziko (PMID 41843727), autori PubMed efetch 2026-11-02.
        'hranicna-porucha-osobnosti-telesne-zdravie-somaticke-riziko' => ['Joe Kwun Nam Chan', 'Ryan Cheuk Yin Li', 'Corine Sau Man Wong', 'Vanessa Ramesh Mahboobani', 'Kam Ming Ku', 'Wing Chung Chang'],
        // Štúdia JMIR o diagnóze od AI (doi 10.2196/89178), autori Crossref 2026-11-02.
        'pacient-diagnoza-ai-nefrologicka-ambulancia' => ['Cornelia R Karger'],
        // Model 3PM/ABE pri PD (doi 10.1038/s41598-026-53800-0), autori Crossref 2026-11-02.
        'transport-tlmivych-latok-korekcia-acidozy-pd-model-3pm-abe' => ['M. Pietribiasi', 'J. Stachowska-Pietka', 'J. Waniewski', 'B. Lindholm', 'O. Heimbürger'],
        // ERA register KRT CEE (doi 10.1093/ndt/gfaf268), autori Crossref 2026-11-02.
        'nahrada-funkcie-obliciek-stredna-vychodna-europa-era-trendy' => ['Marjolein Bonthuis', 'Anneke Kramer', 'Sevcan A Bakkaloğlu', 'Jaakko Helve', 'Nikola Gjorgjievski', 'Halima Resic', 'Anders Åsberg', 'Nicos Mitsides', 'Alicja M Dębska-Ślizień', 'Kirill S Komissarov', 'Viktorija Kuzema', 'Nurhan Seyahi', 'Belén Ponte', 'Edita Ziginskiene', 'Mirjana Lausevic', 'Ivan Rychlík', 'Mai Ots-Rosenberg', 'Evgueniy Vazelov', 'George Moustakas', 'Adrián Okša', 'Ariana Strakosha', 'Liliana Garneata', 'Dajana Katicic', 'Roser Torra', 'Alberto Ortiz', 'Vianda S Stel'],
        // Observačné údaje ikodextrín/PD/HF (doi 10.1093/ndt/gfaf265), autori Crossref 2026-11-02.
        'ikodextrin-pd-srdcove-zlyhavanie-observacne-udaje' => ['Li-Yi Ma', 'Yi-Ran Tu', 'Ming-Jen Chan', 'Chan Ip Chan', 'Jia-Jin Chen', 'Cheng-Chia Lee', 'Victor Chien-Chia Wu', 'Pao-Hsien Chu', 'Hsiang-Hao Hsu', 'Chih-Hsiang Chang'],
        // Hydratačné prestávky vo futbale (doi 10.1007/s40279-026-02398-4), autori Crossref 2026-11-02.
        'hydratacne-prestavky-futbal-ms-2026' => ['Chris J. Esh', 'Sarah Carter', 'Valérie Bougault', 'Olivier Girard', 'Dina C. Janse van Rensburg', 'Bryna C. R. Chrismas', 'Tim Meyer', 'Lee Taylor'],
        // Validačná práca 4T skóre HIT (doi 10.1111/j.1538-7836.2006.01787.x), autori Crossref 2026-11-02.
        '4t-skore-heparinom-indukovana-trombocytopenia' => ['G.K. LO', 'D. JUHL', 'T.E. WARKENTIN', 'C.S. SIGOUIN', 'P. EICHLER', 'A. GREINACHER'],
        // Najväčšia štúdia mikrobiom–obličky (PMID 42020064), autori PubMed efetch 2026-11-02.
        'mikrobiom-creva-a-zdravie-obliciek-najvacsia-doterajsia-studia' => ['Brandilyn A Peters'],
        // CKD-aP mixed-methods pri HD (J Ren Care; doi 10.1111/jorc.70075), autori Crossref 2026-11-02.
        'svrbenie-pruritus-na-dialyze-preco-sa-udavana-prevalencia-lisi-dvojnasobne-a-co-pacient-sam-nepovie' => ['Gülay Turgay', 'Çiğdem Özdemir Eler'],
        // Konsenzus ADA/EASD 2026 (Diabetes Care; doi 10.2337/dci26-0141), autori Crossref 2026-11-02.
        'hypoglykemia-diabetes-2-typu-pokrocila-ckd' => ['Melanie J. Davies', 'Vanita R. Aroda', 'Mandeep Bajaj', 'Nuha A. ElSayed', 'Francesco Giorgino', 'Jennifer Green', 'Rita R. Kalyani', 'Nisa M. Maruthur', 'Chantal Mathieu', 'Sylvia E. Rosas', 'Peter Rossing', 'Tommy Slater', 'Tsvetalina Tankova', 'Pinar Topsever', 'Apostolos Tsapas', 'John B. Buse'],
        'sglt2-diureza-inkrementalna-hemodialyza' => ['Avinash Chandu Nanwani', 'Celia Rodríguez Tudero', 'Francisco Valga', 'Esperanza Moral Berrio', 'Javier Deira', 'Jesús Hernández Vaquero', 'Gabriel de Arriba'],
        'dapagliflozin-po-transplantacii-srdca-daparht' => ['Stine Holmen', 'Olivier Manintveld', 'Kevin Damman', 'Ida Haugen Löfman', 'Mariusz Szymanski', 'Oscar Braun', 'Martin Lando', 'Elisabeth Bjørkelund', 'Jasper J. Brugts', 'Yannick J. H. J. Taverne', 'Jozine M. Ter Maaten', 'Tonje Thorvaldsen', 'Michael Melin', 'Manon G. van der Meer', 'Morten W. Fagerland', 'Håvard Ravnestad', 'Einar Gude', 'Arne K. Andreassen', 'Lars Gullestad', 'Kaspar Broch'],
        'rejekcia-oblickoveho-stepu-bez-dsa-kotry' => ['Byounghwi Ko', 'Younhee Park', 'Sung Min Kim', 'Young Jin Kim', 'Hee Byung Koh', 'Hyung Woo Kim', 'Honglin Piao', 'Virithy Lon', 'Minsun Jung', 'Hyun Jeong Kim', 'Juhan Lee', 'Kyu Ha Huh', 'Beom Seok Kim', 'Myoung Soo Kim', 'Jin Sug Kim', 'Seungyeup Han', 'Young Joo Kwon', 'Jaeseok Yang'],
        'ekulizumab-prevencia-abmr-transplantacia-oblicky' => ['Chengze Liang', 'Rong Bao', 'Saifu Yin', 'Turun Song', 'Tao Lin'],
        'fotoferaza-bk-polyomavirus-transplantacia-oblicky' => ['Anne-Elisabeth Heng', 'Jean-François Augusto', 'Charlotte Colosio', 'Jean-Philippe Rerolle', 'Arwa Jalal Eddine', 'Nicolas Le-Berre', 'Lionel Rostaing', 'Bruno Pereira', 'Cyril Garrouste', 'Sophie Caillard'],
        'ringerov-laktat-po-transplantacii-oblicky' => ['Kornrawee Sawasdichai', 'Chanyanuch Rakpithayanon', 'Sirihatai Konwai', 'Thunyatorn Wuttiputhanun', 'Nuttha Lumlertgul', 'Kirada Apisutimaitri', 'Rattanaporn Burimsittichai', 'Athaya Vorasittha', 'Pea Pobpan', 'Adis Tasanarong', 'Asada Leelahavanichkul', 'Natavudh Townamchai', 'Kearkiat Praditpornsilpa', 'Somchai Eiam-Ong', 'Yingyos Avihingsanon', 'Suwasin Udomkarnjananun'],
        'tgf-beta-smad-bylinne-pripravky-fibroza-obliciek' => ['Baoyi Shao', 'Ziyun Xu', 'Hao Lu', 'Jianbo Guo', 'Wei Biao', 'Meicen Wu', 'Yifan Wang', 'Shen Chen', 'Huiyao Lan', 'Haiyong Chen'],
        'vyhorenie-peritonealna-dialyza-prechod-na-hemodialyzu' => ['Yung-An Chen', 'Yi-Chih Lin', 'Yu-Hsiang Chou', 'Yi-Ting Chen', 'Shuei-Liong Lin'],
        'bk-polyomavirus-karcinom-mocoveho-mechura-po-transplantacii' => ['Michelle Clince', 'Darragh O\'Donoghue', 'Vicki Sandys', 'Peter Conlon', 'Ciara Magee', 'Patrick O\'Kelly', 'Anne Cooney', 'Caoimhe Brennan', 'Una Sutton-Fitzpatrick', 'Nicholas Kruseman Aretz', 'Eilis Ni Chinneide', 'Jeff Connell', 'Min Yuen Teo', 'Fidelma Fitzpatrick', 'Brendan Doyle', 'Mark Broe', 'Dilly Little', 'Peter J Conlon'],
        'kvalita-darcovskej-oblicky-strojova-perfuzia-biomarkery' => ['You Zuo', 'Veerle A. Lantinga', 'Elizabeth Orozco-García', 'Baran Ogurlu', 'Cyril Moers'],
        'retatrutid-bolest-kolena-obezita-triumph' => ['Miriam E. Tucker'],
        'hba1c-hmotnost-glp1-diabetes-ckd' => ['Julie Peck'],
        'domaca-strediskova-dialyza-vysledky-domestico' => ['Esmee Driehuis', 'Thomas S. van Lieshout', 'Anna A. Bonenkamp', 'Anita van Eck van der Sluijs', 'Roemer J. Janse', 'Emiel W. G. de Bruin', 'Marc A. G. J. ten Dam', 'Marc H. Hemmelder', 'Karen Prantl', 'Frans J. van Ittersum', 'Marianne C. Verhaar', 'Friedo W. Dekker', 'Brigit C. van Jaarsveld', 'Alferso C. Abrahams'],
        'konsenzus-ada-easd-2026-diabetes-2-typu-nefrologia' => ['Melanie J. Davies', 'Vanita R. Aroda', 'Mandeep Bajaj', 'Nuha A. ElSayed', 'Francesco Giorgino', 'Jennifer Green', 'Rita R. Kalyani', 'Nisa M. Maruthur', 'Chantal Mathieu', 'Sylvia E. Rosas', 'Peter Rossing', 'Tommy Slater', 'Tsvetalina Tankova', 'Pinar Topsever', 'Apostolos Tsapas', 'John B. Buse'],
        // SGLT2i a hemoglobín/železo/erytropoéza (JAMA; doi 10.1001/jama.2026.19921), autori Crossref 2026-11-02.
        'inhibitory-sglt2-hemoglobin-anemia-ckd' => ['Yaqin Yang', 'Changyuan Yang', 'Yanmei Wang', 'Pien Rawee', 'Aleix Cases', 'David E. Leaf', 'Lucia del Vecchio', 'Taulant Muka', 'Hiddo J. L. Heerspink', 'Ron T. Gansevoort', 'Michele F. Eisenga'],
        // Dlhé formy cTnT pri CKD (NDT; doi 10.1093/ndt/gfag239), autori Crossref 2026-11-02.
        'dlhe-formy-troponinu-t-chronicka-choroba-obliciek' => ['Tapio Hellman', 'Konsta Teppo', 'Anna Linko-Parvinen', 'Hanna-Mari Pallari', 'Helea Junes', 'Tuulia Tuominen', 'Selma Salonen', 'Tuomas Paana', 'Samuli Jaakkola', 'Marjatta Strandberg', 'Tuija Vasankari', 'K E Juhani Airaksinen', 'Saara Wittfooth'],
        // Úbytok hmotnosti a progresia ADPKD (iScience; doi 10.1016/j.isci.2021.103697), autori Crossref 2026-11-02.
        'kaloricke-obmedzenie-adpkd-pilotna-studia' => ['Katharina Hopp', 'Victoria A. Catenacci', 'Nidhi Dwivedi', 'Timothy L. Kline', 'Wei Wang', 'Zhiying You', 'Dustin T. Nguyen', 'Kristen Bing', 'Bhavya Poudyal', 'Ginger C. Johnson', 'Matthew R. Jackman', 'Marsha Miller', 'Cortney N. Steele', 'Natalie J. Serkova', 'Paul S. MacLean', 'Raphael A. Nemenoff', 'Berenice Gitomer', 'Michel Chonchol', 'Kristen L. Nowak'],
        // Mikroplasty v dialyzačných roztokoch (BMC Nephrol; doi 10.1186/s12882-025-04281-2), autori Crossref 2026-11-02.
        'mikroplasty-nanoplasty-zdravotnictvo-nefrologia-dialyza' => ['Ekrem Kara', 'Kamil Konur', 'Yasemen Şentürk Koca', 'Ülgen Aytan'],
        // Systematický prehľad midodrínu pri IDH (NDT; doi 10.1093/ndt/gfh420), autori Crossref 2026-11-02.
        'midodrin-intradialyzacna-hypotenzia-ucinok-dokazy-bezpecnost' => ['S. Prakash', 'A. X. Garg', 'A. P. Heidenheim', 'A. A. House'],
        // RCT hypertonického manitolu pri IDH (AJKD; doi 10.1053/j.ajkd.2019.03.415), autori Crossref 2026-11-02.
        'manitol-20-intradialyzacna-hypotenzia-dokazy-bezpecnost' => ['Finnian R. Mc Causland', 'Brian Claggett', 'Venkata S. Sabbisetti', 'Petr Jarolim', 'Sushrut S. Waikar'],
        // Metaanalýza bezpečnosti želatíny (J Crit Care; doi 10.1016/j.jcrc.2016.04.011), autori Crossref 2026-11-02.
        'zelatinove-koloidy-gelofusine-intradialyzacna-hypotenzia' => ['Claudia Moeller', 'Carolin Fleischmann', 'Daniel Thomas-Rueddel', 'Vlasislav Vlasakov', 'Bram Rochwerg', 'Philip Theurer', 'Luciano Gattinoni', 'Konrad Reinhart', 'Christiane S. Hartog'],
        // Prehľad prevencie IDH (Int J Nephrol Renovasc Dis; doi 10.2147/IJNRD.S245621), autori Crossref 2026-11-02.
        'intradialyzacna-hypotenzia-prevencia-osetrovatelsky-protokol' => ['Seyed Mehrdad Hamrahian', 'Salem Vilayet', 'Johann Herberth', 'Tibor Fülöp'],
        // Káva a Lawsonibacter (Nat Microbiol; doi 10.1038/s41564-024-01858-9), autori Crossref 2026-11-02.
        'kava-mikrobiota-lawsonibacter-nefrologicka-prax' => ['Paolo Manghi', 'Amrisha Bhosle', 'Kai Wang', 'Roberta Marconi', 'Marta Selma-Royo', 'Liviana Ricci', 'Francesco Asnicar', 'Davide Golzato', 'Wenjie Ma', 'Dong Hang', 'Kelsey N. Thompson', 'Eric A. Franzosa', 'Amir Nabinejad', 'Sabrina Tamburini', 'Eric B. Rimm', 'Wendy S. Garrett', 'Qi Sun', 'Andrew T. Chan', 'Mireia Valles-Colomer', 'Manimozhiyan Arumugam', 'Kate M. Bermingham', 'Francesca Giordano', 'Richard Davies', 'George Hadjigeorgiou', 'Jonathan Wolf', 'Till Strowig', 'Sarah E. Berry', 'Curtis Huttenhower', 'Tim D. Spector', 'Nicola Segata', 'Mingyang Song'],
        // Medzinárodný konsenzus nefropatickej cystinózy (NDT; doi 10.1093/ndt/gfu090), autori Crossref 2026-11-02.
        'cystinoza-fanconiho-syndrom-celozivotna-systemova-starostlivost' => ['F. Emma', 'G. Nesterova', 'C. Langman', 'A. Labbe', 'S. Cherqui', 'P. Goodyer', 'M. C. Janssen', 'M. Greco', 'R. Topaloglu', 'E. Elenberg', 'R. Dohil', 'D. Trauner', 'C. Antignac', 'P. Cochat', 'F. Kaskel', 'A. Servais', 'E. Wuhl', 'P. Niaudet', 'W. Van\'t Hoff', 'W. Gahl', 'E. Levtchenko'],
        // Multimodálna prehabilitácia pred kolorektálnou operáciou (JAMA Surg; doi 10.1001/jamasurg.2023.0198), autori Crossref 2026-11-02.
        'prehabilitacia-velka-brusna-chirurgia-cvicenie-vyziva' => ['Charlotte Johanna Laura Molenaar', 'Enrico Maria Minnella', 'Miquel Coca-Martinez', 'David Wouter Gerard ten Cate', 'Marta Regis', 'Rashami Awasthi', 'Graciela Martínez-Palli', 'Manuel López-Baamonde', 'Raquel Sebio-Garcia', 'Carlo Vittorio Feo', 'Stefanus Johannes van Rooijen', 'Jennifer Marijke Janneke Schreinemakers', 'Rasmus Dahlin Bojesen', 'Ismail Gögenur', 'Edwin R. van den Heuvel', 'Francesco Carli', 'Gerrit Dirk Slooter', 'Rudi M.H. Roumen', 'Loes Janssen', 'Jeanne Dieleman', 'Nicky Rademakers', 'Cathrin Van Erven', 'Goof Schep', 'Suzanne A.L.M. van Lankvelt', 'Sandra Beijer', 'Wout Van der Meij', 'Bhagya Lakshmi Tahasildar', 'Susanne Oksbjerg Dalton', 'Rosa Asbert Sagasti', 'Marta Ubre', 'Betina Campero', 'Marina Siso', 'Raquel Risco', 'Silvia Teres', 'Antonio M Lacy', 'Alessandro De Troia', 'Giovanni Grazzi'],
        // PIVENS: pioglitazón pri NASH (NEJM; doi 10.1056/NEJMoa0907929), autori Crossref 2026-11-02.
        'pioglitazon-masld-mash-diabetes-ckd' => ['Arun J. Sanyal', 'Naga Chalasani', 'Kris V. Kowdley', 'Arthur McCullough', 'Anna Mae Diehl', 'Nathan M. Bass', 'Brent A. Neuschwander-Tetri', 'Joel E. Lavine', 'James Tonascia', 'Aynur Unalp', 'Mark Van Natta', 'Jeanne Clark', 'Elizabeth M. Brunt', 'David E. Kleiner', 'Jay H. Hoofnagle', 'Patricia R. Robuck'],
        // Nutcracker syndrome 2026 (CKJ; doi 10.1093/ckj/sfag124), autori Crossref 2026-11-02.
        'nutcracker-syndrom-lava-renalna-vena-diagnostika-liecba' => ['Ernesta Mačionienė', 'Agnė Kerpauskienė', 'Urtė Žakauskienė', 'Monika Vitkauskaitė', 'Rokas Girčius', 'Marius Miglinas'],
        // Metaanalýza príjmu tekutín a funkcie obličiek (Am J Nephrol; doi 10.1159/ajn/ablag027), autori Crossref 2026-11-02.
        'prijem-tekutin-funkcia-obliciek' => ['Jia-Jin Chen', 'Tao Han Lee', 'Cheng-Chia Lee', 'Ming-Jen Chan', 'Tsung-Yu Tsai', 'Pei-Chun Fan', 'Chieh-Li Yen', 'Huang-Yu Yang', 'Yu-Kang Tu', 'Dmytro Ivanov', 'Yung-Chang Chen', 'Chih-Hsiang Chang'],
        // ACIP odporúčania pneumokokovej vakcíny u dospelých (MMWR; doi 10.15585/mmwr.rr7203a1), autori Crossref 2026-11-02.
        'pneumokokove-ockovanie-ckd-dialyza' => ['Miwako Kobayashi', 'Tamara Pilishvili', 'Jennifer L. Farrar', 'Andrew J. Leidner', 'Ryan Gierke', 'Namrata Prasad', 'Pedro Moro', 'Doug Campos-Outcalt', 'Rebecca L. Morgan', 'Sarah S. Long', 'Katherine A. Poehling', 'Adam L. Cohen'],
        // KDOQI Vascular Access 2019 Update (AJKD; doi 10.1053/j.ajkd.2019.12.001), autori Crossref 2026-11-02.
        'cievne-pristupy-hemodialyza-historia-life-plan' => ['Charmaine E. Lok', 'Thomas S. Huber', 'Timmy Lee', 'Surendra Shenoy', 'Alexander S. Yevzlin', 'Kenneth Abreo', 'Michael Allon', 'Arif Asif', 'Brad C. Astor', 'Marc H. Glickman', 'Janet Graham', 'Louise M. Moist', 'Dheeraj K. Rajan', 'Cynthia Roberts', 'Tushar J. Vachharajani', 'Rudolph P. Valentini'],
        // Xylitol, trombóza a KV riziko (Eur Heart J; doi 10.1093/eurheartj/ehae244), autori Crossref 2026-11-02.
        'xylitol-kardiovaskularne-riziko-nefrologicka-prax' => ['Marco Witkowski', 'Ina Nemet', 'Xinmin S Li', 'Jennifer Wilcox', 'Marc Ferrell', 'Hassan Alamri', 'Nilaksh Gupta', 'Zeneng Wang', 'Wai Hong Wilson Tang', 'Stanley L Hazen'],
        // BSH guideline TTP/TMA (Br J Haematol; doi 10.1111/bjh.19026), autori Crossref 2026-11-02.
        'imunitne-podmienena-ttp-urgentna-diagnoza-nefrologia' => ['M. Scully', 'R. Rayment', 'A. Clark', 'J. P. Westwood', 'T. Cranfield', 'R. Gooding', 'C. N. Bagot', 'A. Taylor', 'V. Sankar', 'D. Gale', 'T. Dutt', 'J. McIntyre', 'W. Lester'],
        // Modifikovaný kreatinínový index pri PD (Perit Dial Int; doi 10.1177/08968608261456380), autori Crossref 2026-11-02.
        'sarkopenia-peritonealna-dialyza-modifikovany-kreatininovy-index' => ['Miłosz Miedziaszczyk', 'Jack Kit-Chung Ng', 'Winston Wing-Shing Fung', 'Gordon Chun-Kau Chan', 'Kai-Ming Chow', 'Cheuk-Chun Szeto'],
        // Gentamycínová ototoxicita a VOR (Acta Otolaryngol; doi 10.1080/00016480600606673), autori Crossref 2026-11-02.
        'gentamycinova-vestibulotoxicita-ckd-dialyza' => ['Gail Ishiyama', 'Akira Ishiyama', 'Kevin Kerber', 'Robert W. Baloh'],
        // Feasibility RCT inkrementálnej HD (Kidney Int; doi 10.1016/j.kint.2021.07.025), autori Crossref 2026-11-02.
        'inkrementalna-hemodialyza-rezidualna-funkcia-obliciek' => ['Enric Vilar', 'Raja M. Kaja Kamal', 'James Fotheringham', 'Amanda Busby', 'Jocelyn Berdeprado', 'Ewa Kislowska', 'David Wellsted', 'Bassam Alchi', 'James O. Burton', 'Andrew Davenport', 'Ken Farrington'],
        // Metaanalýzy kvality sacharidov/vlákniny (Lancet; doi 10.1016/S0140-6736(18)31809-9), autori Crossref 2026-11-02.
        'fibermaxxing-vlaknina-davka-odpoved-ckd' => ['Andrew Reynolds', 'Jim Mann', 'John Cummings', 'Nicola Winter', 'Evelyn Mete', 'Lisa Te Morenga'],
        // Dlhodobá persistencia hormonálnych adaptácií po chudnutí (NEJM; doi 10.1056/NEJMoa1105816), autori Crossref 2026-11-02.
        'glp1-obezita-vysadenie-dlhodoba-liecba-nefrologicky-pohlad' => ['Priya Sumithran', 'Luke A. Prendergast', 'Elizabeth Delbridge', 'Katrina Purcell', 'Arthur Shulkes', 'Adamandia Kriketos', 'Joseph Proietto'],
        // Klesajúci výskyt BSI pri HD (J Nephrol; doi 10.1093/joneph/aajag171), autori Crossref 2026-11-02.
        'infekcie-krvneho-rieciska-hemodialyza-mikrobiologicke-spektrum' => ['Peter Conlon', 'Mairead Skally', 'Eoghan de Barra', 'Patrick O’Kelly', 'Maria Greene', 'Fidelma Fitzpatrick', 'Peter J Conlon'],
        // CDC guideline opioidov pri bolesti (MMWR; doi 10.15585/mmwr.rr7103a1), autori Crossref 2026-11-02.
        'chronicka-bolest-analgetika-bezpecnost-ckd' => ['Deborah Dowell', 'Kathleen R. Ragan', 'Christopher M. Jones', 'Grant T. Baldwin', 'Roger Chou'],
        // Systematický prehľad zneužívania gabapentínu (Addiction; doi 10.1111/add.13324), autori Crossref 2026-11-02.
        'gabapentin-bezpecnost-ckd-hemodialyza-temna-strana' => ['Rachel V. Smith', 'Jennifer R. Havens', 'Sharon L. Walsh'],
        // Toxicita muchotrávky (muscimol/ibotenát) (Clin Toxicol; doi 10.1080/15563650.2018.1497169), autori Crossref 2026-11-02.
        'muchotravka-cervena-gummies-toxikologia-nefrologicky-rozmer' => ['Michael J. Moss', 'Robert G. Hendrickson'],
        // Ketamínom asociovaná deštrukcia močových ciest (BJU Int; doi 10.1111/j.1464-410X.2008.07920.x), autori Crossref 2026-11-02.
        'ketaminom-asociovana-uropatia-deti-adolescenti' => ['Peggy Sau‐Kwan Chu', 'Wai‐Kit Ma', 'Simon Chun‐Wing Wong', 'Ringo Wing‐Hong Chu', 'Cheung‐Hing Cheng', 'Shun Wong', 'Johnny Man‐li Tse', 'Fei‐Lung Lau', 'Ming‐Kwong Yiu', 'Chi‐Wai Man'],
        // CKDu v poľnohospodárskych komunitách (NEJM; doi 10.1056/NEJMra1813869), autori Crossref 2026-11-02.
        'ckdnt-pracovnici-horucava-texas-nejasna-etiologia' => ['Richard J. Johnson', 'Catharina Wesseling', 'Lee S. Newman'],
        // EASL–EASD–EASO CPG pre MASLD (J Hepatol; doi 10.1016/j.jhep.2024.04.031), autori Crossref 2026-11-02.
        'masld-diagnostika-fibroza-nefrologicka-prax' => ['Frank Tacke', 'Paul Horn', 'Vincent Wai-Sun Wong', 'Vlad Ratziu', 'Elisabetta Bugianesi', 'Sven Francque', 'Shira Zelber-Sagi', 'Luca Valenti', 'Michael Roden', 'Fritz Schick', 'Hannele Yki-Järvinen', 'Amalia Gastaldelli', 'Roberto Vettor', 'Gema Frühbeck', 'Dror Dicker'],
        // ASAS-EULAR axSpA 2022 (Ann Rheum Dis; doi 10.1136/ard-2022-223296), autori Crossref 2026-11-02.
        'axialna-spondyloartritida-diagnostika-zobrazovanie-liecba' => ['Sofia Ramiro', 'Elena Nikiphorou', 'Alexandre Sepriano', 'Augusta Ortolan', 'Casper Webers', 'Xenofon Baraliakos', 'Robert B M Landewé', 'Filip E Van den Bosch', 'Boryana Boteva', 'Ann Bremander', 'Philippe Carron', 'Adrian Ciurea', 'Floris A van Gaalen', 'Pál Géher', 'Lianne Gensler', 'Josef Hermann', 'Manouk de Hooge', 'Marketa Husakova', 'Uta Kiltz', 'Clementina López-Medina', 'Pedro M Machado', 'Helena Marzo-Ortega', 'Anna Molto', 'Victoria Navarro-Compán', 'Michael J Nissen', 'Fernando M Pimentel-Santos', 'Denis Poddubnyy', 'Fabian Proft', 'Martin Rudwaleit', 'Mark Telkman', 'Sizheng Steven Zhao', 'Nelly Ziade', 'Désirée van der Heijde'],
        // Metaanalýza THC a ovplyvnenia riadenia (Neurosci Biobehav Rev; doi 10.1016/j.neubiorev.2021.01.003), autori Crossref 2026-11-02.
        'kanabis-polyfarmacia-vedenie-vozidla-starsi-pacienti' => ['Danielle McCartney', 'Thomas R. Arkell', 'Christopher Irwin', 'Iain S. McGregor'],
        // Neurologické komplikácie CKD (JRSM Cardiovasc Dis; doi 10.1177/2048004016677687), autori Crossref 2026-11-02.
        'polyneuropatia-ckd-diagnostika-liecba-bezpecne-davkovanie' => ['Ria Arnold', 'Tushar Issar', 'Arun V Krishnan', 'Bruce A Pussell'],
        // Food noise ako typ myslenia (Diabetes Obes Metab; doi 10.1111/dom.71203), autori Crossref 2026-11-02.
        'vtierave-myslienky-na-jedlo-stigmatizacia-liecba-obezity' => ['Devika Umashanker', 'James Mitchell'],
        // KDIGO 2024 ANCA vasculitis executive summary (Kidney Int; doi 10.1016/j.kint.2023.10.009), autori Crossref 2026-11-02.
        'anca-vaskulitida-renalne-postihnutie-standardy-liecby-2026' => ['Jürgen Floege', 'David R.W. Jayne', 'Jan-Stephan F. Sanders', 'Vladimír Tesar', 'Ethan M. Balk', 'Craig E. Gordon', 'Gaelen Adam', 'Marcello A. Tonelli', 'Michael Cheung', 'Amy Earley', 'Brad H. Rovin'],
        // ERBP komentár ku KDIGO 2026 anémii v CKD (NDT; doi 10.1093/ndt/gfag014), autori Crossref 2026-11-02.
        'zelezo-anemia-ckd-kdigo-2026-erbp' => ['Lucia Del Vecchio', 'Aleix Cases', 'Michele F Eisenga', 'Jolanta Małyszko', 'Jonathan Barratt', 'Davide Bolignano'],
        // ADA Standards of Care 2026 — Diabetes Technology (Diabetes Care; doi 10.2337/dc26-S007), autori Crossref 2026-11-02.
        'integrovane-systemy-cgm-aid-nefrologia' => ['Mandeep Bajaj', 'Rozalina G. McCoy', 'Kirthikaa Balapattabi', 'Raveendhara R. Bannuru', 'Natalie J. Bellini', 'Allison K. Bennett', 'Elizabeth A. Beverly', 'Kathaleen Briggs Early', 'Sathyavathi ChallaSivaKanaka', 'Justin B. Echouffo-Tcheugui', 'Brendan M. Everett', 'Rajesh Garg', 'Lori M. Laffel', 'Rayhan Lal', 'Glenn Matfin', 'Naushira Pandya', 'Elizabeth J. Pekas', 'Anne L. Peters', 'Scott J. Pilla', 'Giulio R. Romeo', 'Sylvia E. Rosas', 'Alissa R. Segal', 'Emily D. Szmuilowicz', 'Nuha A. ElSayed'],
        // Kalkulačka uhlíkovej stopy HD (NDT; doi 10.1093/ndt/gfaf263), autori Crossref 2026-11-02.
        'uhlikova-stopa-hemodialyzy-meranie-znizovanie-emisii' => ['Joachim Beige', 'Susi Knöller', 'Martin Pachmann', 'Falk Sommer', 'Hans Peter Barth', 'Michael Masanneck', 'Werner Kleophas', 'Roman Schaffron', 'Sylvia Stracke', 'Kirsten deGroot', 'Julia Weinmann-Menke', 'Simone Cosima Boedecker-Lips', 'Raymond Vanholder'],
        // CONFIDENCE: finerenón + empagliflozín (NEJM; doi 10.1056/NEJMoa2410659), autori Crossref 2026-11-02.
        'kombinacna-liecba-ckd-styri-piliere-hranice-dokazov' => ['Rajiv Agarwal', 'Jennifer B. Green', 'Hiddo J.L. Heerspink', 'Johannes F.E. Mann', 'Janet B. McGill', 'Amy K. Mottl', 'Julio Rosenstock', 'Peter Rossing', 'Muthiah Vaduganathan', 'Meike Brinker', 'Robert Edfors', 'Na Li', 'Markus F. Scheerer', 'Charlie Scott', 'Masaomi Nangaku'],
        // Prehľad uránovej nefrotoxicity / AOP (Int J Mol Sci; doi 10.3390/ijms23084397), autori Crossref 2026-11-02.
        'uran-a-oblicky-nefrotoxicita-radiacne-poskodenie-kovy' => ['Yann Guéguen', 'Marie Frerejacques'],
        // ESC/EAS 2025 focused update dyslipidémie (Atherosclerosis; doi 10.1016/j.atherosclerosis.2025.120479), autori Crossref 2026-11-02.
        'dyslipidemia-2026-kardiovaskularne-riziko-ldl-ciele-ckd' => ['François Mach', 'Konstantinos C. Koskinas', 'Jeanine E. Roeters van Lennep', 'Lale Tokgözoğlu', 'Lina Badimon', 'Colin Baigent', 'Marianne Benn', 'Christoph J. Binder', 'Alberico L. Catapano', 'Guy G. De Backer', 'Victoria Delgado', 'Natalia Fabin', 'Brian A. Ference', 'Ian M. Graham', 'Ulf Landmesser', 'Ulrich Laufs', 'Borislava Mihaylova', 'Børge Grønne Nordestgaard', 'Dimitrios J. Richter', 'Marc S. Sabatine'],
        // EASL CPG: primárna biliárna cholangitída / UDCA (J Hepatol; doi 10.1016/j.jhep.2017.03.022), autori Crossref 2026-11-02.
        'kyselina-ursodeoxycholova-a-ursolova-rozdiely-klinicky-vyznam' => ['Gideon M. Hirschfield', 'Ulrich Beuers', 'Christophe Corpechot', 'Pietro Invernizzi', 'David Jones', 'Marco Marzioni', 'Christoph Schramm'],
        // L-karnitín, črevná mikrobiota a ateroskleróza (Nat Med; doi 10.1038/nm.3145), autori Crossref 2026-11-02.
        'injekcny-l-karnitin-tmao-hemodialyza' => ['Robert A Koeth', 'Zeneng Wang', 'Bruce S Levison', 'Jennifer A Buffa', 'Elin Org', 'Brendan T Sheehy', 'Earl B Britt', 'Xiaoming Fu', 'Yuping Wu', 'Lin Li', 'Jonathan D Smith', 'Joseph A DiDonato', 'Jun Chen', 'Hongzhe Li', 'Gary D Wu', 'James D Lewis', 'Manya Warrier', 'J Mark Brown', 'Ronald M Krauss', 'W H Wilson Tang', 'Frederic D Bushman', 'Aldons J Lusis', 'Stanley L Hazen'],
        // TMAO dráha a renálna insuficiencia (Circ Res; doi 10.1161/CIRCRESAHA.116.305360), autori Crossref 2026-11-02.
        'cholin-l-karnitin-doplnky-diabeticka-nefropatia-tmao' => ['W.H. Wilson Tang', 'Zeneng Wang', 'David J. Kennedy', 'Yuping Wu', 'Jennifer A. Buffa', 'Brendan Agatisa-Boyle', 'Xinmin S. Li', 'Bruce S. Levison', 'Stanley L. Hazen'],
        // Prechod medzi agonistami GLP-1 (Clin Diabetes; doi 10.2337/cd19-0100), autori Crossref 2026-11-02.
        'prehadzovanie-glp1-agonistov-prakticky-postup-ckd' => ['Jaime P. Almandoz', 'Ildiko Lingvay', 'Javier Morales', 'Carlos Campos'],
        // Cochrane: psychosociálne intervencie pri SMI + substance misuse (doi 10.1002/14651858.CD001088.pub4), autori Crossref 2026-11-02.
        'psychoza-uzivanie-navykovych-latok-integrovana-starostlivost' => ['Glenn E Hunt', 'Nandi Siegfried', 'Kirsten Morley', 'Carrie Brooke-Sumner', 'Michelle Cleary'],
        // Systematický prehľad stiahnutí liekov pre ADR (BMC Med; doi 10.1186/s12916-016-0553-2), autori Crossref 2026-11-02.
        'postmarketingove-bezpecnostne-zlyhania-liekov-fda-ema' => ['Igho J. Onakpoya', 'Carl J. Heneghan', 'Jeffrey K. Aronson'],
        // Validácia DIVA 2.0 pre ADHD u dospelých (J Atten Disord; doi 10.1177/1087054716646451), autori Crossref 2026-11-02.
        'diagnostika-adhd-dospeli-diferencialna-diagnostika' => ['Josep Antoni Ramos-Quiroga', 'Viviana Nasillo', 'Vanesa Richarte', 'Montserrat Corrales', 'Felipe Palma', 'Pol Ibáñez', 'Marieke Michelsen', 'Geurt Van de Glind', 'Miquel Casas', 'J. J. Sandra Kooij'],
        // Alcohol Intake and Health Study (J Stud Alcohol Drugs; doi 10.15288/jsad.25-00435), autori Crossref 2026-11-02.
        'alkohol-zdravy-napoj-medicinske-odporucania' => ['Sinead George', 'Timothy S. Naimi', 'Katherine Keyes', 'Priscilla Martinez-Matyszczyk', 'Adam J. Milam', 'Jürgen Rehm', 'Alvaro Alonso', 'Steven Bell', 'Annie Britton', 'Laura Llamosas-Falcón', 'Erin Hobin', 'Suzanne E. Judd', 'Amy Justice', 'Christopher Kahler', 'Suthat Liangpunsakul', 'Stephanie K. Jones', 'Gregory Marcus', 'Katherine McGlynn', 'Derek Satre', 'Mingyang Song', 'Aaron Peter Thrift', 'Tomoko Udo', 'Ashley Wettlaufer', 'Zuo-Feng Zhang', 'Kevin Shield'],
        // Káva a Lawsonibacter (Nat Microbiol; doi 10.1038/s41564-024-01858-9), autori Crossref 2026-11-02.
        'kava-crevny-mikrobiom-ucinok-presahuje-kofein' => ['Paolo Manghi', 'Amrisha Bhosle', 'Kai Wang', 'Roberta Marconi', 'Marta Selma-Royo', 'Liviana Ricci', 'Francesco Asnicar', 'Davide Golzato', 'Wenjie Ma', 'Dong Hang', 'Kelsey N. Thompson', 'Eric A. Franzosa', 'Amir Nabinejad', 'Sabrina Tamburini', 'Eric B. Rimm', 'Wendy S. Garrett', 'Qi Sun', 'Andrew T. Chan', 'Mireia Valles-Colomer', 'Manimozhiyan Arumugam', 'Kate M. Bermingham', 'Francesca Giordano', 'Richard Davies', 'George Hadjigeorgiou', 'Jonathan Wolf', 'Till Strowig', 'Sarah E. Berry', 'Curtis Huttenhower', 'Tim D. Spector', 'Nicola Segata', 'Mingyang Song'],
        // DAPA-CKD: dapagliflozín pri CKD (NEJM; doi 10.1056/NEJMoa2024816), autori Crossref 2026-11-02.
        'vyber-sglt2-glp1-dualne-agonisty-kardiorenalne-riziko' => ['Hiddo J.L. Heerspink', 'Bergur V. Stefánsson', 'Ricardo Correa-Rotter', 'Glenn M. Chertow', 'Tom Greene', 'Fan-Fan Hou', 'Johannes F.E. Mann', 'John J.V. McMurray', 'Magnus Lindberg', 'Peter Rossing', 'C. David Sjöström', 'Roberto D. Toto', 'Anna-Maria Langkilde', 'David C. Wheeler'],
        // KDIGO CPG: kandidáti na transplantáciu obličky (Transplantation; doi 10.1097/TP.0000000000003136), autori Crossref 2026-11-02.
        'transplantacia-oblicky-standard-inovacie-experimenty' => ['Steven J. Chadban', 'Curie Ahn', 'David A. Axelrod', 'Bethany J. Foster', 'Bertram L. Kasiske', 'Vijah Kher', 'Deepali Kumar', 'Rainer Oberbauer', 'Julio Pascual', 'Helen L. Pilmore', 'James R. Rodrigue', 'Dorry L. Segev', 'Neil S. Sheerin', 'Kathryn J. Tinckam', 'Germaine Wong', 'Gregory A. Knoll'],
        // II. konsenzus SBR pre lupusovú nefritídu (Adv Rheumatol; doi 10.1186/s42358-024-00386-8), autori Crossref 2026-11-02.
        'lupusova-nefritida-liecit-hned-biopsiu-co-najskor' => ['Edgard Torres dos Reis-Neto', 'Luciana Parente Costa Seguro', 'Emília Inoue Sato', 'Eduardo Ferreira Borba', 'Evandro Mendes Klumb', 'Lilian Tereza Lavras Costallat', 'Marta Maria das Chagas Medeiros', 'Eloisa Bonfá', 'Nafice Costa Araújo', 'Simone Appenzeller', 'Ana Carolina de Oliveira e Silva Montandon', 'Emily Figueiredo Neves Yuki', 'Roberto Cordeiro de Andrade Teixeira', 'Rosa Weiss Telles', 'Danielle Christinne Soares do Egypto', 'Francinne Machado Ribeiro', 'Andrese Aline Gasparin', 'Antonio Silaide de Araujo Junior', 'Cláudia Lopes Santoro Neiva', 'Debora Cerqueira Calderaro', 'Odirlei Andre Monticielo'],
        // Autor vzdelávacieho programu Medscape NOW! „Drug Protection for the Kidney: Combining Drug
        // Therapies for Chronic Kidney Disease“ (Medscape Education 2026); CME Author podľa verejnej
        // stránky programu overený 2026-11-03. Recenzenti compliance nie sú autori.
        'kombinovana-nefroprotektivna-liecba-ckd-ras-sglt2-finerenon' => ['Naseem Bazargan'],
        // Autori rámcového prehľadu Nat Rev Nephrol 2026 (doi 10.1038/s41581-026-01146-1, PMID 42995255);
        // overené v PubMed a v registri Crossref 2026-11-08. Autori ďalších citovaných prác sem nepatria.
        'buducnost-nahrady-funkcie-obliciek-nositelna-dialyza-xenotransplantacia' => ['Mari Karoliina H. Winkler', 'Stephen R. Ash', 'Katherine A. Barraclough', 'Christian Bluechel', 'Nicholas Ferrell', 'William Fissell', 'Benjamin S. Freedman', 'Karin G. F. Gerritsen', 'Hatim A. Hassan', 'Dirk M. Hentschel', 'Jamie Hestekin', 'Alex Hughes', 'Dean G. Johnson', 'Mira Krendel', 'Zhongwei Li', 'Jayme E. Locke', 'Nuria Montserrat', 'Ryuichi Nishinakamura', 'Alexa Plisiewicz', 'Buddy D. Ratner', 'Glenda V. Roberts', 'Shuvo Roy', 'Tammy L. Sirich', 'Arohan R. Subramanya', 'Haimanot Wasse', 'Scott Wiener', 'Fokko Wieringa', 'Kayla Wolf', 'Jonathan Himmelfarb'],
        // Prehľad AJKD 2026 o CKDu (doi 10.1053/j.ajkd.2026.05.025, PMID 42772347); autori overení v PubMed a na stránke vydavateľa 2026-11-19.
        'ckdu-neznama-etiologia-2026' => ['Ben Caplin', 'Prabhdeep Kaur', 'Thilanga Ruwanpathirana', 'Neil Pearce', 'Marvin Gonzalez-Quiroz'],
        // RCT AJKD 2026, rastlinné bielkoviny pri pokročilej CKD (doi 10.1053/j.ajkd.2026.07.008, PMID 42767319); autori overení v PubMed 2026-11-19.
        'rastlinne-bielkoviny-pokrocila-ckd-tmao-rct' => ['Ryuta Uwatoko', 'Yusuke Sakaguchi', 'Tatsufumi Oka', 'Yohei Doi', 'Yuki Kawano', 'Hikaru Kadono', 'Shungo Fukuda', 'Ryohei Yamamoto', 'Isao Matsui', 'Masayuki Mizui', 'Jun-Ya Kaimori', 'Yoshitaka Isaka'],
        // Kohortová štúdia AJKD 2026, bezpečnosť inhibítorov SGLT2 (doi 10.1053/j.ajkd.2026.06.013, PMID 42767321); autori overení v PubMed a v plnom texte 2026-11-19.
        'inhibitory-sglt2-bezpecnost-diabetes-ckd-treescan' => ['Janinne Ortega-Montiel', 'Wajd Alkabbani', 'Georg Hahn', 'Jun Liu', 'Caroline F. Byrne', 'Deborah J. Wexler', 'Elisabetta Patorno', 'Julie M. Paik'],
        // Retrospektívna kohorta J Bras Nefrol 2027, PTH počas PD (doi 10.1590/2175-8239-JBN-2026-0107en, PMID 43118387); autori overení v PMC13831653 2026-12-07.
        'parathormon-prve-tri-roky-peritonealnej-dialyzy' => ['Bernardo José Cardoso de Matos Fernandes', 'Mariana Fernandes Diz Lopes', 'Maria Teresa Almeida E Sousa Martins da Rocha', 'Maria Lúcia Carvalho Costa', 'Ana Isabel Gomes Beco Malheiro', 'Ana Patrícia Corte Real do Nascimento E Oliveira', 'Ricardo de Morais Pereira Neto', 'João Miguel Machado Dória Frazão'],
        // Systematický prehľad ACR Open Rheumatol 2026, lupusová nefritída III/IV (doi 10.1002/acr2.90163, PMID 43144691); 31 autorov overených v PubMed a PMC13841191 2026-12-07.
        'lupusova-nefritida-trieda-iii-iv-pociatocna-liecba-metaanalyza-acr' => ['Hassan Kawtharany', 'Gabriel Figueroa-Parra', 'María C. Cuéllar-Gutiérrez', 'Alain Sanchez-Rodriguez', 'Muayad Azzam', 'Christie M. Bartels', 'Joanne S. Cunha', 'Kimberly DeQuattro', 'Andrea Fava', 'Shivani Garg', 'Jessica Greco', 'Priyanka Iyer', 'Andrew S. Johannemann', 'April Jorge', 'Shanthini Kasturi', 'Jana Khawandi', 'Kyriakos A. Kirou', 'Alexandra Legge', 'Kelly V. Liang', 'Megan M. Lockwood', 'Jessica N. Williams', 'Lisa R. Sammaritano', 'Anca Askanase', 'Bonnie L. Bermas', 'Maria Dall\'Era', 'Alí Duarte-García', 'Linda T. Hiraki', 'Brad Rovin', 'Mary Beth F. Son', 'Amy S. Turner', 'Reem A. Mustafa'],
        // Ekonomická analýza Health Econ Rev 2026, štúdia ACCess (doi 10.1186/s13561-026-00829-6, PMID 43108282); autori overení v PubMed a Crossref 2026-12-07, spolupracovníci štúdie vynechaní.
        'blok-plexus-brachialis-avf-ekonomika-access' => ['Alexandru Lucian Gaianu', 'Philip Bennett', 'Roberta Brambilla', 'Emma Aitken'],
        // JAMA Netw Open 2026, doi 10.1001/jamanetworkopen.2026.47251, PMID 43147561; autori overení v PubMed 2026-12-08.
        'eplerenon-transplantacia-obliciek-darca-rozsirene-kriteria' => ['Sophie Girerd', 'Frédéric Jaisser', 'Kévin Duarte', 'Didier Ducloux', 'Sophie Caillard', 'Bruno Moulin', 'Claire Tinel', 'Yannick Le Meur', 'Philippe Rieu', 'Christophe Mariat', 'Patrick Rossignol', 'Luc Frimat', 'Nicolas Girerd'],
        // Am J Nephrol 2026, doi 10.1159/000549804, PMID 43147956; autori overení v PubMed 2026-12-08.
        'vysadenie-inhibitorov-ras-metaanalyza-randomizovanych-studii' => ['Taihei Suzuki', 'Hiroki Nishiwaki', 'Yoshifusa Abe', 'Yoshitaka Watanabe', 'Shunsuke Yoshida', 'Nobuhiro Kanazawa', 'Hisashi Noma', 'Erika Ota', 'Hirokazu Honda', 'Takeshi Hasegawa'],
        // Kidney Med 2026, doi 10.1016/j.xkme.2026.101572, PMID 43106794; autori overení v PubMed 2026-12-08.
        'obinutuzumab-membranozna-nefropatia-metaanalyza' => ['Binxin Wu', 'Yuze Wang', 'Li Guo', 'Yaqing Zhang', 'Yemei Dai', 'Bingjuan Yan', 'Shulei Yao', 'Lihua Wang', 'Xiaole Su'],
        // Am J Nephrol 2026, doi 10.1159/000550311, PMID 43147948; autori overení v PubMed 2026-12-08.
        'finerenon-idiopaticka-membranozna-nefropatia' => ['Jia-Yi Li', 'Yu-Lin Zhu', 'Jian-Peng Zhang', 'Jia-Mei Lu', 'Xiao-Yong Yu', 'Jing E', 'Yang Wei', 'Dan-Na Ma', 'Akhmedova Nilufar Sharipovna', 'Jason Choo', 'Chieh Suai Tan', 'Min Qi', 'Yan Li', 'Xiao-Tao Ma', 'Zhe Kang', 'Zhao Chen', 'Xiang-Hui Chen', 'Rong-Guo Fu'],
        // Am J Nephrol 2026, doi 10.1159/000550352, PMID 43147949; autori overení v PubMed 2026-12-08.
        'trajektorie-protilatok-anti-pla2r-membranozna-nefropatia' => ['Siwen Gong', 'Dacheng Chen', 'Feng Xu', 'Zhe Li', 'Aijuan Li', 'Zhihong Liu', 'Mengyao Zeng'],
        // JAMA Netw Open 2026, doi 10.1001/jamanetworkopen.2026.46985, PMID 43131046; autori overení v PubMed 2026-12-08.
        'objem-a-osmolalita-moca-recidiva-urolitiazy-push' => ['Jonathan D Harper', 'John C Lieske', 'Alana C Desai', 'Gregory E Tasian', 'Miloni Shah', 'Charles D Scales', 'Peter P Reese', 'Sri Sivalingam', 'Hussein R Al-Khalidi', 'Ziya Kirkali', 'Naim M Maalouf'],
        // Kidney Med 2026, doi 10.1016/j.xkme.2026.101570, PMID 43115753; autori overení v PubMed 2026-12-08.
        'cvicenie-pocas-hemodialyzy-mortalita-hospitalizacie' => ['Pedro M Martins', 'Diogo V Leal', 'Aníbal A Ferreira', 'Kenneth R Wilund', 'João L Viana'],
        // Transpl Int 2026, doi 10.3389/ti.2026.17360, PMID 43115352; autori overení v PubMed 2026-12-08.
        'strojova-perfuzia-studene-skladovanie-dcd-5-rokov' => ['Alexandros K Papageorgiou', 'Fabian Kalt', 'Fabian Rössler', 'Marcel Schneider', 'Jan Philipp Jonas', 'Kerstin Hübel', 'Harmacek Dusan', 'Benoît Mesnard', 'Mara Cvijetic', 'Julien Branchereau', 'Sarvar Abdurakhmonov', 'Saydimurad Ismailov', 'Zohidjon Matkarimov', 'Aklrom Akhmedov', 'Lukas Frick', 'Federico Storni', 'Severin Gloor', 'Timothy M Pawlik', 'David Hoessly', 'Michael Koller', 'Déla Golshayan', 'Manuel Pascual', 'Fadi Haidar', 'Christian Kuhn', 'Nicolas J Müller', 'David W Johnson', 'Philipp Houben', 'Andreas Pascher', 'Jose Oberholzer', 'Dilmurodjon Eshmuminov'],
        // Transpl Int 2026, doi 10.3389/ti.2026.17103, PMID 43104957; autori overení v PubMed 2026-12-08.
        'priciny-umrtia-po-transplantacii-obliciek-francuzska-kohorta' => ['Thomas Beaudrey', 'François Séverac', 'Sébastien Loewert', 'Christophe Masset', 'Fanny Buron', 'Philippe Gatault', 'Marie-Pascale Morin', 'Coralie Poulain', 'Antoine Thierry', 'Dominique Bertrand', 'Valérie Chatelet', 'Yannick Le Meur', 'Anne-Elisabeth Heng', 'Jean-Philippe Rerolle', 'Martin Planchais', 'Clément Gosset', 'Emmanuel Morelon', 'Antoine Sicard', 'Bruno Moulin', 'Magali Giral', 'Sophie Caillard'],
        // Am J Nephrol 2026, doi 10.1159/000550047, PMID 43147953; autori overení v PubMed 2026-12-08.
        'febuxostat-ckd-asymptomaticka-hyperurikemia-emulacia' => ['Qi Liu', 'Tao Liu', 'Zihan Fang', 'Ran He', 'Bo Lin', 'Danna Zheng'],
        // Crit Care Resusc 2027, doi 10.1016/j.ccrj.2026.100233, PMID 43115867; autori overení v PubMed 2026-12-08.
        'nahrada-funkcie-obliciek-sepsa-jis-dlhodobe-prezivanie' => ['Brigid Hole', 'Paul J Secombe', 'Michael J Bailey', 'Mark P Plummer', 'Andrew A Udy', 'David V Pilcher'],
        // PLoS Med 2026, doi 10.1371/journal.pmed.1005137, PMID 43131318; autori overení v PubMed 2026-12-08.
        'intravitrealne-anti-vegf-obliciek-kardiovaskularne-udalosti' => ['Ruth E Costello', 'Jennifer S Lees', 'John C Buchan', 'Ninian N Lang', 'James E Neffendorf', 'Fred Martineau', 'Bang Zheng', 'Ian J Douglas', 'Patrick B Mark', 'Laurie A Tomlinson'],
        // Br J Anaesth 2026, doi 10.1016/j.bja.2026.10.017, PMID 43126779; autori overení v PubMed 2026-12-08.
        'predoperacne-inhibitory-sglt2-kardiorenalne-vysledky' => ['Una E Choi', 'Andres Zorrilla-Vaca', 'Ryan C Nicholson', 'Eduardo Mendez', 'BobbieJean Sweitzer', 'Adriana D Oprea', 'David L Hepner'],
        // J Vasc Access 2026, doi 10.1177/11297298261503043, PMID 43095837; autori overení v PubMed 2026-12-08.
        'techniky-punkcie-arteriovenoznej-fistuly-systematicky-prehlad' => ['Suqiong Lei', 'Hang Li', 'Yuanyuan Xiao', 'Junyi Chen', 'Xiaomei Chen'],
        // Diabetes Obes Metab 2026, doi 10.1111/dom.71639, PMID 43128144; autori overení v PubMed 2026-12-08.
        'agonisty-glp1-inhibitory-dpp4-trajektorie-egfr' => ['Gian Paolo Fadini', 'Benedetta Maria Bonora', 'Enrico Longato', 'Giovanni Tubaro', 'Mario Luca Morieri', 'Lucia Frittitta', 'Marco Strazzabosco', 'Marco Giorgio Baroni', 'Frida Leonetti', 'Anna Solini', 'DARWIN‐Renal investigators'],
        // Am J Nephrol 2026, doi 10.1159/ajn/ablag035, PMID 43007857; autori overení v PubMed 2026-12-08.
        'sertralin-intradialyzacna-hypotenzia-skrizene-skusanie' => ['Prit Kusirisin', 'Chidchanok Ruengorn', 'Surapon Nochaiwong', 'Kajohnsak Noppakun'],
        // Am J Transplant 2026, doi 10.1016/j.ajt.2026.11.007, PMID 43035176; autori overení v PubMed 2026-12-08.
        'protilatky-proti-nefrinu-rekurencia-fsgs-transplantacia' => ['Marie-Camille Lafargue', 'Frank Hullekes', 'Juliette Leon', 'Rucháma Verhoeff', 'Rodrigo Gassen', 'Suvra Mitra', 'Antonio M Fontanella', 'Adela D Mattiazzi', 'George W Burke', 'Alessia Fornoni', 'Gianluca Caridi', 'Andrea Angeletti', 'Irfan Moinuddin', 'Gaurav Gupta', 'Roman Reindl-Schwaighofer', 'Edmund Huang', 'Mathilde Bugnazet', 'Thomas Jouve', 'Paolo Malvezzi', 'Juliana Mansur', 'Gianna Mastroianni-Kirsztajn', 'Anna Buxeda', 'María José Pérez-Sáez', 'Saif A Alenizi', 'Fabiana Agena', 'Italo Jose Araujo Silveira de Sa', 'Elias David-Neto', 'William H Kitchens', 'Enver Akalin', 'Luigi Biancone', 'Giorgia Comai', 'Claudia Bini', 'Gaetano La Manna', 'Alexandre Loupy', 'Lorenzo Gallon', 'Nathalie Bodri', 'Elisabeth Samland', 'Harald Seeger', 'Xingxing S Cheng', 'Aditya S Pawar', 'Sambhavi Krishnamoorthy', 'Santhi Voora', 'Felicitas E Hengel', 'Nicola M Tomas', 'Tobias B Huber', 'Audrey Uffing', 'Stefan P Berger', 'Christian Leguern', 'Dany Anglicheau', 'Paolo Cravedi', 'Leonardo V Riella'],
        // Kidney Int 2026, doi 10.1016/j.kint.2026.10.023, PMID 43020183; autori overení v PubMed 2026-12-08.
        'inhibitory-ras-apol1-ckd-cric-sprint' => ['Clara J Fischman', 'Jarcy Zee', 'Yizhe Xu', 'Yuxin Zhao', 'Adam Bress', 'Blessing Ofori-Atta', 'Rachel Shulman', 'Jaden Crump', 'Daniel J Rader', 'Jordana B Cohen', 'CRIC Study Investigators'],
        // Clin Kidney J 2026, doi 10.1093/ckj/sfag386, PMID 43034494; autori overení v PubMed 2026-12-08.
        'pokles-egfr-po-inhibitoroch-sglt2-kratkodoba-mortalita' => ['Qi Gao', 'Zhou Ma', 'Weirong Ren', 'Yaping Yu', 'Lunlun Wu', 'Zhiqin Zhang', 'Zhongcai Wu', 'Shiyu Zhou', 'Licong Su', 'Yanqin Li', 'Fan Luo', 'Yuxin Lin', 'Junwu Dong', 'Honglan Wei'],
        // Clin Kidney J 2026, doi 10.1093/ckj/sfag364, PMID 43032270; autori overení v PubMed 2026-12-08.
        'hypokalciemia-denosumab-romosozumab-dialyza' => ['Takahiro Imaizumi', 'Nobuhiro Nishibori', 'Masaki Okazaki', 'Koya Nagase', 'Yuko Asano', 'Yoshihisa Takada', 'Tomoko Handa', 'Daisuke Ito', 'Atsushi Hashizume', 'Shoichi Maruyama'],
        // Nephrol Dial Transplant 2026, doi 10.1093/ndt/gfag256, PMID 43008308; autori overení v PubMed 2026-12-08.
        'svrbenie-pokrocila-ckd-bez-dialyzy-studia-equal' => ['Enise Çelebi', 'Merel van Diepen', 'Nicholas C Chesnaye', 'Vianda S Stel', 'Marie Evans', 'Maria K Svensson', 'Fergus J Caskey', 'Maria Pippias', 'Claudia Torino', 'Antonio Vilasi', 'Maciej Szymczak', 'Christiane Drechsler', 'Christoph Wanner', 'Friedo W Dekker', 'Ellen K Hoogeveen', 'on be half of the EQUAL study investigators'],
        // Kidney Int 2026, doi 10.1016/j.kint.2026.10.034, PMID 43057619; autori overení v PubMed 2026-12-08.
        'sklon-gfr-fenofibrat-skusanie-field' => ['Alexandra Gallagher', 'Rachel L O\'Connell', 'George Mangos', 'Brendan Smyth', 'Timothy M E Davis', 'Alicia J Jenkins', 'Russell S Scott', 'David Sullivan', 'Marja-Riitta Taskinen', 'Anthony C Keech', 'Meg J Jardine', 'FIELD Investigators'],
        // Clin Transplant 2026, doi 10.1111/ctr.70786, PMID 43145004; autori overení v PubMed 2026-12-08.
        'hepatitida-e-po-transplantacii-solidnych-organov-prehlad' => ['Cybele Lara R Abad', 'Raymund R Razonable'],
        // J Vasc Access 2026, doi 10.1177/11297298261501712, PMID 43012443; autori overení v PubMed 2026-12-08.
        'balon-s-liekom-juxtaanastomoticka-stenoza-radiocefalickej-fistuly' => ['Erturk Ozan', 'Kocaaslan Cemal', 'Bayraktar F Avni', 'Topcu Sen Sebil Merve', 'Atambay Aykan', 'Ture Osman', 'Kocak Burak', 'Aydın Huseyin Bilal', 'Sarıtemur Hatice Hande', 'Aydın Ebuzer'],
        // Clin Transplant 2026, doi 10.1111/ctr.70762, PMID 43084341; autori overení v PubMed 2026-12-08.
        'darca-po-obehovej-smrti-vek-darcu-kdri' => ['Daniel M Kaufman', 'James D Perkins', 'Ramasamy Bakthavatsalam', 'Nicolae Leca', 'Lena Sibulesky'],
        // Am J Kidney Dis 2026, doi 10.1053/j.ajkd.2026.07.024, PMID 43051363; autori overení v PubMed 2026-12-08.
        'prestat-fajcit-akutne-poskodenie-obliciek-korejska-kohorta' => ['Soo-Young Yoon', 'Min-Ho Kim', 'Young Shin Lee', 'Dong Young Lee', 'Eunhee Ha', 'Dosang Cho', 'Yu Ho Lee', 'Jin Sug Kim', 'Hyeon Seok Hwang', 'Kyunghwan Jeong', 'Jae-Hong Ryoo'],
        // Kidney Med 2026, doi 10.1016/j.xkme.2026.101536, PMID 43022805; autori overení v PubMed 2026-12-08.
        'citratova-antikoagulacia-nizka-davka-ckrt' => ['Naga Sumanth R Gopireddy', 'Imran Khawaja', 'Sahil Grover', 'Gwyndolyn M Radford', 'Mony Fraer', 'Jonathan M Nizar', 'Lisa M Antes', 'Benjamin R Griffin'],
        // Kidney360 2026, doi 10.34067/KID.0000001458, PMID 43071488; autori overení v PubMed 2026-12-08.
        'vymena-plazmy-anca-vaskulitida-po-pexivas' => ['Lucy Zheng', 'Jacob Zheng', 'Mrittika Deb', 'Samuel Tan', 'Wenchy Tan', 'Maximillian Lee'],
        // Diabetes Care 2026, doi 10.2337/dc26-1647, PMID 43070923; autori overení v PubMed 2026-12-08.
        'tirzepatid-deti-diabetes-2-typu-hyperfiltracia' => ['Petter Bjornstad', 'Tamara S Hannon', 'Juan M Maldonado', 'Kari Ranta', 'Karthik Chandrasekhar Pamidipati', 'Hiren Patel', 'Brandon K Bergman'],
        // Kidney Int Rep 2027, doi 10.1016/j.ekir.2026.107128, PMID 43032296; autori overení v PubMed 2026-12-08.
        'mezagitamab-anti-cd38-iga-nefropatia-96-tyzdnov' => ['Jonathan Barratt', 'Dong Ki Kim', 'Inwhee Park', 'Jessica Ryan', 'Yosuke Saka', 'Mamiko Shimamoto', 'Yusuke Suzuki', 'Iwona Dobler', 'M K Farmer', 'Cheryl Li', 'Van Anh Nguyen', 'Parth Patwari'],
        // Clin Kidney J 2026, doi 10.1093/ckj/sfag285, PMID 42978858; autori overení v PubMed 2026-12-10.
        'inhibitory-ras-neproteinuricka-ckd-emulacia-skusania' => ['Fan Luo', 'Luhua Jin', 'Shiyu Zhou', 'Ruixuan Chen', 'Mingzhen Pang', 'Yuxin Lin', 'Yanqin Li', 'Licong Su', 'Xin Xu', 'Sheng Nie', 'Fan Fan Hou'],
        // J Am Soc Nephrol 2026, doi 10.1681/ASN.0000001296, PMID 43024395; autori overení v PubMed 2026-12-10.
        'pegcetakoplan-c3g-ic-mpgn-valiant-52-tyzdnov' => ['Carla M Nester', 'Andrew S Bomback', 'Gema Ariceta', 'Yahsou Delmas', 'Bradley P Dixon', 'Daniel P Gale', 'Larry A Greenbaum', 'Seung Hyeok Han', 'Nicole Isbel', 'Christoph Licht', 'Antonio Mastrangelo', 'Masashi Mizuno', 'Maria Izabel Neves de Holanda', 'Matthew C Pickering', 'Giuseppe Remuzzi', 'Nicole C A J Van De Kar', 'Marina Vivarelli', 'Patrick D Walker', 'Dean Wallace', 'Daniel Zecher', 'Moglie Le Quintrec', 'Yael Borovitz', 'Nabil Melhem', 'Eli Khankin', 'Zhongshen Wang', 'Elena Surova', 'Johan Szamosi', 'Fadi Fakhouri'],
        // Clin J Am Soc Nephrol 2026, doi 10.2215/CJN.0000001270, PMID 43159134; autori overení v PubMed 2026-12-10.
        'peritonealna-dialyza-po-hemodialyze-usrds-vysledky' => ['Lawrence Slapcoff', 'Kaitlyn Repeck', 'Brian Bieber', 'Purna Mukhopadhyay', 'Eric Young', 'Ronald L Pisoni', 'Mihran Naljayan', 'Dinesh Chatoth', 'Nupur Gupta', 'Thao Pascual', 'Lauren Stern', 'Jenny Shen', 'Jeffrey Perl'],
        // Kidney360 2026, doi 10.34067/KID.0000001448, PMID 43083837; autori overení v PubMed 2026-12-10.
        'menej-casta-hemodialyza-anzdata-mortalita' => ['Katharine Hegerty', 'Ryan Gately', 'Allison Jaure', 'Martin Wolley', 'Carmel M Hawley', 'David W Johnson', 'Andrea K Viecelli'],
        // Intensive Care Med 2026, doi 10.1007/s00134-026-08602-3, PMID 42970124; autori overení v PubMed 2026-12-10.
        'hydrogenuhlicitan-sodny-metabolicka-acidoza-jis-metaanalyza' => ['Nuanprae Kitisin', 'Humphrey G M Walker', 'Boris Jung', 'Samir Jaber', 'Paul Mouncey', 'Lu Ke', 'Nattaya Raykateeraroj', 'Yukiko Hikasa', 'Alessandro Caroli', 'Ary Serpa Neto'],
        // Kidney Int Rep 2026, doi 10.1016/j.ekir.2026.107118, PMID 42985525; autori overení v PubMed 2026-12-10.
        'skore-k-bit-krvacanie-biopsia-oblicky' => ['Rena Suzukawa', 'Daiei Takahashi', 'Takanori Hasegawa', 'Shunsuke Inaba', 'Ken Ikenouchi', 'Yuta Nakano', 'Yurina Yataka', 'Mizuki Watada', 'Motoki Hoshino', 'Wakana Shoda', 'Tamaki Kuyama', 'Eisei Sohara', 'Kiyohide Fushimi', 'Shinichi Uchida', 'Shintaro Mandai'],
        // Clin Transplant 2026, doi 10.1111/ctr.70775, PMID 43159135; autori overení v PubMed 2026-12-10.
        'transplantacia-oblicky-v-noci-cez-vikend-metaanalyza' => ['Ayham Mohammad Hussein', 'Bara M Hammadeh', 'Ayham Asassfeh', 'Ghina Yaghi', 'Dana Suboh', 'Ahmed Nabhan', 'Anas Albattikhi', 'Yazan Al-Adwan', 'Matthew Cooper', 'Badi Rawashdeh'],
        // Clin Transplant 2026, doi 10.1111/ctr.70733, PMID 42977693; autori overení v PubMed 2026-12-10.
        'transplantacia-oblicky-hbsag-pozitivny-darca-metaanalyza' => ['Dhruv Ahuja', 'Beatrice P Concepcion', 'Yuhong Yuan', 'Rachel Forbes', 'James L Rogers', 'Helen S Te', 'Yvonne El Kassis'],
        // J Nephrol 2026, doi 10.1093/joneph/aajag302, PMID 43153406; autori overení v PubMed 2026-12-10.
        'blokada-baff-april-iga-nefropatia-sietova-metaanalyza' => ['Rohit Vondivillu Srinivasan', 'Adhish Vondivillu Srinivasan', 'Michelle Singh', 'Arjun Anilkumar', 'Vladimír Tesař'],
        // Kidney Int Rep 2026, doi 10.1016/j.ekir.2026.107107, PMID 42985088; autori overení v PubMed 2026-12-10.
        'cervena-kvasnicova-ryza-beni-kodzi-poskodenie-obliciek-priebeh' => ['Yohei Doi', 'Maki Shinzawa', 'Isao Matsui', 'Masaomi Nangaku', 'Yoshitaka Isaka', 'Collaborators'],
        // Kidney360 2026, doi 10.34067/KID.0000001419, PMID 43002475; autori overení v PubMed 2026-12-10.
        'arteriovenozny-pristup-srdcove-komplikacie-medicare' => ['Helena Smith', 'Chien-Yu Huang', 'Brett Salomon', 'Eric A Secemsky', 'Mohamad A Hussain'],
        // Kidney Med 2026, doi 10.1016/j.xkme.2026.101488, PMID 43106802; autori overení v PubMed 2026-12-10.
        'lipozomalne-zelezo-anemia-deti-ckd-rct' => ['Sunil Kushwah', 'Lesa Dawman', 'Nusrat Shafiq', 'Prateek Bhatia', 'Harbir Singh Kohli', 'Karalanglin Tiewsoh'],
        // Ren Fail 2026, doi 10.1080/0886022X.2026.2762580, PMID 43156110; autori overení v PubMed 2026-12-10.
        'konverzia-na-belatacept-metaanalyza-cas-konverzie' => ['Yu Wang', 'Shanbiao Hu', 'Chen Gao', 'Lei Liu', 'Hedong Zhang', 'Xiaoqiong Yuan', 'Chenxi Zhong', 'Shanguang Tang', 'Xiaotian Tang'],
        // Am J Nephrol 2026, doi 10.1159/000550435, PMID 43147952; autori overení v PubMed 2026-12-10.
        'cyklokremicitan-sodno-zirkonicity-akutna-hyperkaliemia-japonsko' => ['Hiroki Shimada', 'Kayoko Mizuno', 'Koji Kawakami'],
        // Perit Dial Int 2026, doi 10.1177/08968608261493217, PMID 42979901; autori overení v PubMed 2026-12-10.
        'kultivacne-negativna-peritonitida-pd-lyza-vodou-16s-rrna' => ['Luxme Nadarajah', 'Ian Butler', 'Holly Ciesielczuk', 'Jonathon Lambourne', 'Stanley Fan'],
        // Am J Transplant 2026, doi 10.1016/j.ajt.2026.04.020, PMID 42061616; autori overení v PubMed 2026-12-10.
        'zivi-darcovia-nad-65-rokov-prezivanie-stepu-vek-prijemcu' => ['Eoghan White', 'Matthew Kadatz', 'James Lan', 'Elizabeth Hendren', 'Gal Avgay', 'Vikas S Sridhar', 'Wanda Rojas', 'Darragh O\'Donoghue', 'Janice Borg', 'Jagbir Gill', 'Deirdre Sawinski', 'John S Gill'],
        // Kidney Int Rep 2026, doi 10.1016/j.ekir.2026.107105, PMID 42999669; autori overení v PubMed 2026-12-10.
        'sparsentan-prva-linia-iga-nefropatia-spartan' => ['Chee Kay Cheung', 'William A Barratt', 'Sulalita Chaki', 'Silpa Chinnakotla', 'Neeraj Dhaun', 'Matthew P M Graham-Brown', 'Siân Griffin', 'Bruce Hendry', 'Alexandra Howson', 'Amal A A Jama', 'Wenjun Ju', 'Ishika Khan', 'Radko Komers', 'Matthias Kretzler', 'Alex Mercer', 'Stephanie Moody', 'Viji Nair', 'Nadia Nawaz', 'Kelly Parke', 'Ian S D Roberts', 'Matthew Sayer', 'Smeeta Sinha', 'Justyna Szklarzewicz', 'Lisa Willcocks', 'Jonathan Barratt'],
        // Nephrol Dial Transplant 2026, doi 10.1093/ndt/gfag275, PMID 43158531; autori overení v PubMed 2026-12-10.
        'mocovy-egf-progresia-ckd-metaanalyza' => ['Yiwei Shang', 'Qikai Luo', 'Ran He', 'Shaoting Wang', 'Yourou Zhou', 'Qing He', 'Juan Jin', 'Qiang He'],
        // Kidney Int Rep 2026, doi 10.1016/j.ekir.2026.107116, PMID 43022087; autori overení v PubMed 2026-12-10.
        'fibraty-niacin-statiny-ckd-kardiovaskularne-prihody' => ['Mohammad Abdullah Al Zubair Naim', 'Fridtjof Thomas', 'Elani Streja', 'Robert Lowell Davis', 'Kamyar Kalantar-Zadeh', 'Keiichi Sumida', 'Csaba P Kovesdy'],
        // Blood Purif 2026, doi 10.1159/000552963, PMID 43160267; autori overení v PubMed 2026-12-10.
        'davka-ckrt-mortalita-mimic-iv' => ['Binh Van Tran', 'Phi Yen Huynh', 'Bao Bui Hoang', 'Chih-Chin Kao', 'Tu Tuan Tran', 'Sejoong Kim'],
        // J Nephrol 2026, doi 10.1093/joneph/aajag024, PMID 43137048; autori overení v PubMed 2026-12-10.
        'ubytok-hmotnosti-ckd-from-j-multidisciplinarna-starostlivost' => ['Mineaki Kitamura', 'Tomoya Nishino', 'Kenta Torigoe', 'Chie Saito', 'Akihiko Kato', 'Jun Wada', 'Shoichi Maruyama', 'Takashi Wada', 'Ichiei Narita', 'Kunihiro Yamagata'],
        // Nephron 2026, doi 10.1159/nef/adtag017, PMID 43094215; autori overení v PubMed 2026-12-10.
        'pohybova-rehabilitacia-ckd-g3-g4-rct' => ['Shiying Cai', 'Xiali Yang', 'Haicheng Ye', 'Zhiping Yang', 'Linghui Zhou', 'Peijin Bai', 'Juan Xu'],
        // Am J Transplant 2026, doi 10.1016/j.ajt.2026.10.029, PMID 43003189; autori overení v PubMed 2026-12-10.
        'indukcia-basiliximab-atg-skore-vysadenie-kortikoidov' => ['E Hendren', 'J Lan', 'M Kadatz', 'V Sridhar', 'G Avgay', 'D O\'Donoghue', 'V Farkas', 'J Borg', 'W Rojas', 'J S Gill'],
        // J Nephrol 2026, doi 10.1093/joneph/aajag278, PMID 43070420; autori overení v PubMed 2026-12-10.
        'periferne-arteriove-ochorenie-hemodialyza-prevalencia-metaanalyza' => ['Xiaodi Lou', 'Lili Wu', 'Jianuo Wei', 'Liyang Chang'],
        // Pediatr Nephrol 2026, doi 10.1007/s00467-026-07611-0, PMID 43024079; autori overení v PubMed 2026-12-10.
        'kofein-aki-novorodenci-perinatalna-asfyxia-rct' => ['Pavanakumar Karigoudar', 'Mayank Priyadarshi', 'Kiran Meena', 'Poonam Singh', 'Suman Chaurasia', 'Sriparna Basu'],
        // Kidney Int Rep 2026, doi 10.1016/j.ekir.2026.107079, PMID 42991662; autori overení v PubMed 2026-12-10.
        'ciele-eular-lupusova-nefritida-oblickove-vysledky' => ['Ryosuke Umeda', 'Shun Minatoguchi', 'Hidekazu Ikeuchi', 'Keiju Hiromura', 'Naotake Tsuboi', 'Yukio Yuzawa', 'Yutaka Kawahito', 'Takahiro Seno', 'Kazuro Kamada', 'Michihito Kono', 'Akiho Iwashita', 'Akira Onishi', 'Kentaro Minowa', 'Naoto Tamura', 'Shinya Kaname', 'Takahisa Kawakami', 'Yoshiya Tanaka', 'Satoshi Kubo', 'Hayato Shimizu', 'Shuji Sumitomo', 'Kazuoto Hiramoto', 'Yuko Kaneko', 'Tomohiro Koga', 'Takuya Tomokawa', 'Hiroko Sato', 'Tomonori Ishii', 'Nobuyuki Yajima', 'Hirofumi Amano', 'Takayuki Kon', 'Shoichi Maruyama', 'Sawako Kato', 'Hiromi Shimada', 'Hiroaki Dobashi', 'Masahiro Ayano', 'Hiroaki Niiro', 'Shinsuke Yasuda', 'Tadashi Hosoya', 'Isao Matsumoto', 'Yuya Kondo', 'Yasunori Iwata', 'Shiori Nakagawa', 'Takahisa Gono', 'Masataka Kuwana', 'Tatsuya Atsumi', 'Koichiro Ohmura', 'Hiroki Hayashi'],
        // Kidney Med 2026, doi 10.1016/j.xkme.2026.101566, PMID 43106767; autori overení v PubMed 2026-12-10.
        'transplantacia-en-bloc-detski-darcovia-dospeli-prijemcovia' => ['Haichen Yan', 'Judith Kal-van Gestel', 'Yitian Fang', 'Jacqueline van de Wetering', 'Luuk B Hilbrands', 'Michiel C Warlé', 'Jan-Stephan F Sanders', 'Cyril Moers', 'Martinus H L Christiaans', 'Jan Willem H C Daemen', 'Hendrikus J A N Kimenai', 'Ron W F de Bruin', 'Robert C Minnee'],
        // Am J Nephrol 2026, doi 10.1159/000550239, PMID 43147955; autori overení v PubMed 2026-12-10.
        'karvedilol-aki-kriticky-chori-mortalita' => ['Yao Meng', 'Jia-Wei Zhang', 'Yu-Jia Zhang', 'Zhi-Liang Jiang', 'Yue-Ming Liu', 'Jian-Guang Gong', 'Xiao-Gang Shen', 'Bo Lin', 'Bin Zhu'],
        // Nephrol Dial Transplant 2026, doi 10.1093/ndt/gfag262, PMID 43021516; autori overení v PubMed 2026-12-10.
        'avakopan-minimalne-kortikoidy-anca-vaskulitida' => ['Azm Ul Hussain', 'Catherine King', 'Jed Ashman', 'Joseph Sturman', 'Helen De Takats', 'Nadya Wall', 'Charlotte Talbot', 'Adam Cunningham', 'Paul Moss', 'Kashif Eqbal', 'Lisha McClelland', 'Anjali Crawshaw', 'Benjamin Rhodes', 'Julie Wessels', 'Lorraine Harper', 'Dimitrios Chanouzas'],
        // Kidney Int Rep 2026, doi 10.1016/j.ekir.2026.107132, PMID 43022100; autori overení v PubMed 2026-12-10.
        'iga-nefropatia-dlhodobe-riziko-zlyhania-obliciek-kanada' => ['Sinead Stoneman', 'Jialin Han', 'Jonathan Barratt', 'Richard Lafayette', 'Mohammad Atiquzzaman', 'Fei Tan Liu', 'Maziar Riazy', 'Sean J Barbour'],
        // J Vasc Access 2026, doi 10.1177/11297298261512584, PMID 43199805; autori overení v PubMed a Crossref 2026-12-18.
        'vasq-externa-opora-distalna-radiocefalicka-fistula' => ['Gaspar Mestres', 'Daniel Gil-Sala', 'Victoria Gamé', 'Xavier Yugueros', 'Valentin Lozano', 'Eduard Casajuana', 'Carla L. Blanco Amil', 'Néstor Fontseré'],
        // Transplantation 2026, doi 10.1097/TP.0000000000005989, PMID 43204763; autori overení v PubMed a Crossref 2026-12-18.
        'hypotermicka-strojova-perfuzia-holandsko-dcd-dbd' => ['Alexander F. M. Schaapherder', 'Wieneke M. Michels', 'Ian P. J. Alwayn', 'Jan H. N. Lindeman'],
        // Nephrol Dial Transplant 2026, doi 10.1093/ndt/gfag285, PMID 43210252; autori overení v PubMed a Crossref 2026-12-18.
        'transplantacia-oblicky-prijemcovia-nad-70-rokov-mortalita' => ['Anna Buxeda', 'Jordi Comas', 'Ignacio Cidraque', 'Almudena Juez', 'Betty Chamoun', 'Carla Burballa', 'Edoardo Melilli', 'Francesc Moreso', 'Fritz Diekmann', 'Anna Vila', 'Carme Facundo', 'Emma Arcos', 'Jaume Tort', 'Marta Crespo', 'Dolores Redondo-Pachón', 'María José Pérez-Sáez'],
        // J Nephrol 2026, doi 10.1093/joneph/aajag310, PMID 43209170; autori overení v PubMed a Crossref 2026-12-18.
        'diabeticka-choroba-obliciek-bez-makroalbuminurie-metaanalyza' => ['Xiaoyan Zhu', 'Yu Ma', 'Liuye Quan', 'Wei Dai', 'Qinghua Zhang', 'Qiongdan Hu', 'Yan Zeng'],
        // J Nephrol 2026, doi 10.1093/joneph/aajag314, PMID 43209180; autori overení v PubMed a Crossref 2026-12-18.
        'hemoperfuzia-mco-membrana-kardiovaskularne-prihody' => ['Ji Ma', 'Fawen Cao'],
        // Nephrol Dial Transplant 2026, doi 10.1093/ndt/gfag279, PMID 43183103; autori overení v PubMed a Crossref 2026-12-18.
        'mikroplasty-polysulfon-krv-hemodialyza-pilotna-studia' => ['Ru-Yu Tan', 'Xiao-Xi Zhang', 'Shan Zhou', 'Li-Li Huang', 'Qin-Ying She', 'Min-Hong Liu', 'Li-Juan Li', 'Yun-Ci Ma', 'Chao Zhang', 'Xiao-Ying Zhu', 'Yi-Wen Zhong', 'Hui-Xin Bi'],
        // Research Square 2026 (preprint), doi 10.21203/rs.3.rs-10940239/v1; autori overení v Crossref a PDF 2026-12-18.
        'heparin-bolus-kontinualne-priprava-okruhu-hemodialyza-preprint' => ['Amene Rastegarpour', 'Fateme Monjazebi', 'Fariba Borhani', 'Malihe Nasiri', 'Vahid Zamanzadeh'],
        // Am J Kidney Dis 2027, doi 10.1053/j.ajkd.2026.06.019, PMID 42965558; autori overení v PubMed/Crossref 2026-12-20.
        'kolchicin-perioperacne-akutne-poskodenie-obliciek-cop-af' => ['Amit X. Garg', 'Meaghan S. Cuerden', 'Jessica M. Sontrop', 'Michael Ke Wang', 'P. J. Devereaux', 'Juan P. Cata', 'Matthew T. V. Chan', 'Edith Fleischmann', 'Ascensión Martín Grande', 'Giovanni Landoni', 'Donna E. Maziak', 'Sean R. McLean', 'Chirag R. Parikh', 'Ekaterine Popova', 'Cara Reimer', 'Juan Carlos Trujillo Reyes', 'Pavel Roshanov', 'Daniel I. Sessler', 'Sadeesh Srinathan', 'Anna Gonzalez Tallada', 'David Conen'],
        // Am J Kidney Dis 2027, doi 10.1053/j.ajkd.2026.06.027, PMID 42913995 (bez spolupracovníkov CRIC); autori overení v PubMed/Crossref 2026-12-20.
        'depresivne-symptomy-periferne-arteriove-ochorenie-ckd-cric' => ['Mohammad Nizamuddin', 'Celestin Missikpode', 'Hsiang-Yu Chen', 'James P. Lash', 'Grace Wang', 'Michael J. Fischer'],
        // Am J Kidney Dis 2027, doi 10.1053/j.ajkd.2026.06.026, PMID 42901297; autori overení v PubMed/Crossref 2026-12-20.
        'upcr-uacr-jednorazova-vzorka-moc-akutne-poskodenie-obliciek' => ['Banpot Suwatronnakorn', 'Aschariya Wipattanakitcharoen', 'Thunyatorn Wuttiputhanun', 'Asada Leelahavanichkul', 'Natavudh Townamchai', 'Yingyos Avihingsanon', 'Suwasin Udomkarnjananun'],
        // Am J Kidney Dis 2027, doi 10.1053/j.ajkd.2026.06.031, PMID 42933785; autori overení v PubMed/Crossref 2026-12-20.
        'egfr-zavedenie-katetra-peritonealna-dialyza-skore-komplikacie' => ['Arti Dhoot', 'Robert R. Quinn', 'Alix Clarke', 'Sean Armstrong', 'Rachel Burdick', 'Arsh K. Jain', 'Sarbjit Vanita Jassal', 'Peter T. Kennealey', 'Scott Liebman', 'Brendan B. McCormick', 'Bogdan Momciu', 'Robert P. Pauly', 'Jeffrey Perl', 'Troy J. Plumb', 'James Pirkle', 'Rebecca Seshasai', 'Ankur Shah', 'Shuchita Sharma', 'Jenny I. Shen', 'Karthik Tennankore', 'Karen C.Y. To', 'Matthew J. Oliver'],
        // Am J Kidney Dis 2027, doi 10.1053/j.ajkd.2026.06.033, PMID 42971273; autori overení v PubMed/Crossref 2026-12-20.
        'albuminuria-uacr-vodidlo-liecby-ckd-prehlad-ajkd' => ['Ishfaq Rashid', 'Hiddo J. L. Heerspink', 'Lesley A. Inker'],
        // Am J Kidney Dis 2027, doi 10.1053/j.ajkd.2026.06.032, PMID 42966593; autori overení v PubMed/Crossref 2026-12-20.
        'krehkost-ckd-post-hoc-analyzy-sglt2-finerenon' => ['Changyuan Yang', 'Da Chen', 'Lynne Chepulis', 'Devika Nair', 'Priya Vart'],
        // Front Immunol 2026, doi 10.3389/fimmu.2026.1918644, PMID 42718519; autori overení v PubMed/Crossref 2026-12-20.
        'feritin-aki-asociovane-so-sepsou-retrospektivna-studia' => ['Pengyi An', 'Gong Gu', 'Zhuang Ge', 'Yingying Dong', 'Feili Liu', 'Xuhan Liu', 'Chuwei Yang'],
        // ACR Convergence 2026, abstrakt 2862, Arthritis Rheumatol 2026;78(suppl 9); autori overení v texte abstraktu 2026-12-20.
        'lupus-zlyhanie-obliciek-optimalny-zaciatok-nahrady-funkcie-usrds' => ['Nejma Wais', 'Maria Dall\'Era', 'Patti Katz', 'Jinoos Yazdany', 'Laura Plantinga'],
        // JAMA Intern Med 2026, doi 10.1001/jamainternmed.2026.6614, PMID 43185201; autori overení v PubMed 2026-12-21.
        'hyperkaliemia-salbutamol-inzulin-urgentny-prijem' => ['Emmanuel Montassier', 'Pierre-Clément Thiebaud', 'Delphine Douillet', 'Quentin Delannoy', 'Morgane Pere', 'Leslie Meresse-Prost', 'Tahar Chouihed', 'Damien Viglino', 'Meïssa Kare', 'Nicolas Marjanovic', 'Nicolas Peschanski', 'Said Laribi', 'Xavier Eyer', 'Julie Contenti', 'Dorian Teissandier', 'Patrick Rossignol', 'Matthieu Legrand'],
        // BMC Nephrol 2026, doi 10.1186/s12882-026-05394-y, PMID 43199910; autori overení v PubMed 2026-12-21.
        'antikoagulacia-vte-pokrocila-ckd-ukka' => ['Kathrine Parker', 'Albert Power', 'Kate Bramham', 'Satarupa Choudhuri', 'Lauren Hall', 'Ed Jenkinson', 'Nicola Lewis', 'Gregory Y. H. Lip', 'Lara Roberts', 'Huw Roswell', 'Hannah Stacey', 'Katherine Stirling', 'Jecko Thachil', 'Jung Yin Tsang', 'Donna Lewis'],
        // Kidney Int 2026, doi 10.1016/j.kint.2026.09.035, PMID 43205836; autori overení v PubMed 2026-12-21.
        'sekundarna-hyperparatyreoza-kortikalna-kost-ciel-pth' => ['Hirotaka Komaba'],
        // J Nephrol 2026, doi 10.1093/joneph/aajag307, PMID 43190328; autori overení v PubMed 2026-12-21.
        'sezonnost-peritonitidy-peritonealna-dialyza' => ['Greta Ghizzardi', 'Arianna Magon', 'Linda Saccomani', 'Filippo Mangione', 'Pier Mario Perrone', 'Silvana Castaldi', 'Silvia Belloni', 'Gianluca Conte', 'Cristina Arrigoni', 'Rosario Caruso'],
        // J Nephrol 2026, doi 10.1093/joneph/aajag311, PMID 43209199; autori overení v PubMed 2026-12-21.
        'hypertenzia-hemodialyza-vyber-antihypertenziv' => ['Paolo Lido', 'Aldo Franculli', 'Andrea Dello Strologo', 'Pasquale Saporito', 'Vincenzo Barbera', 'Paola Peverini', 'Luca Di Lullo'],
        // J Nephrol 2026, doi 10.1093/joneph/aajag316, PMID 43220026; autori overení v PubMed 2026-12-21.
        'iv-zelezo-ckd-bez-dialyzy-sietova-metaanalyza' => ['João Pedro Vieira de Melo', 'Eduardo França Magalhães', 'Luan Portugal Villas Boas', 'José A. Moura-Neto'],
        // Transplant Direct 2027;13(1):e2030, doi 10.1097/TXD.0000000000002030, PMID 43215036; autori overení v PubMed 2026-12-21.
        'zivi-darcovia-oblicky-kontrolovana-hypertenzia-donor' => ['Neil Boudville', 'Jennifer B. Arnold', 'Meaghan S. Cuerden', 'Jessica M. Sontrop', 'Christine Dipchand', 'Liane S. Feldman', 'John S. Gill', 'Martin Karpinski', 'Scott Klarenbach', 'Greg Knoll', 'Charmaine E. Lok', 'Matthew Miller', 'Mauricio Monroy-Cuadros', 'Christopher Nguan', 'G. V. Ramesh Prasad', 'Leroy Storsley', 'Amit X. Garg'],
        // Ther Drug Monit 2026, doi 10.1097/FTD.0000000000001574, PMID 43220074; autori overení v PubMed 2026-12-21.
        'genericky-takrolimus-bioekvivalencia-transplantacia-obliciek' => ['Markus Hovd', 'Ludvig Husby Aftret', 'Andreas Ellingsen', 'Ida Robertsen', 'Nils Tore Vethe', 'Kristian Heldal', 'Karsten Midtvedt', 'Anders Åsberg'],
        // Med Teach 2026, doi 10.1080/0142159X.2026.2775498, PMID 43220063; autori overení v PubMed 2026-12-21.
        'generativna-ai-spatna-vazba-nacvik-zrucnosti-medicinske-vzdelavanie' => ['Marcelo Lima Gonzaga', 'Marcos Kubrusly', 'Juliana Silva Arruda', 'Neusa Goya', 'Diego Bastos Porto', 'Damile Pinheiro Machado', 'Isadora Néri Viana', 'Ana Beatriz Teófilo Macedo Dos Santos', 'David M Harris', 'Hermano Alexandre Lima Rocha'],
        // Hemodial Int 2026, doi 10.1111/hdi.70157, PMID 43198607; autori overení v PubMed 2026-12-21.
        'variabilita-fosfatemie-hemodialyza-prognoza' => ['Kiryu Yoshida', 'Tomohiro Saito', 'Masahide Mizobuchi', 'Toshiaki Takezaki', 'Hirohito Sugawara', 'Tadashi Kato', 'Masahiro Yamamoto', 'Noriyuki Kato', 'Hidetoshi Ito', 'Fumihiko Koiwa', 'Hirokazu Honda'],
        // Clin Kidney J 2026;19(12):sfag412, doi 10.1093/ckj/sfag412, PMID 43201527; autori overení v PubMed 2026-12-21.
        'katastroficky-antifosfolipidovy-syndrom-postihnutie-obliciek' => ['Lucas Jacobs', 'Johann Morelle', 'Savino Sciascia', 'Dario Roccatello', 'Safak Mirioglu', 'Andreas Kronbichler', 'Ignasi Rodriguez Pintó', 'Ricard Cervera', 'Maxime Taghavi'],
        // Kidney Med 2026, doi 10.1016/j.xkme.2026.101613; autori overení v Crossref 2026-12-22.
        'sedenie-pohybova-aktivita-mortalita-ckd-rein' => ['Raphaël Bentegeac', 'Abdou Omorou', 'Natalia Alencar De Pinho', 'Elodie Speyer', 'Marie Metzger', 'Luc Frimat', 'Denis Fouque', 'Maurice Laville', 'Ziad A. Massy', 'Philippe Amouyel', 'Bénédicte Stengel', 'Aghiles Hamroun'],
        // Medscape 10. 4. 2025; byline overený 2026-12-22.
        'metylenova-modra-oblicky-davkovanie-riziko-serotoninovy-syndrom' => ['Michael van den Heuvel'],
        // Medscape 4. 9. 2025, rozhovor; byline overený 2026-12-22.
        'energeticke-napoje-kava-suicidalita-oblicky-krvny-tlak' => ['Veronique Duqueroy', 'Guillaume Davido'],
        // Medscape 29. 7. 2026; byline overený 2026-12-22.
        'kratke-videa-pamat-pozornost-edukacia-pacientov-ckd' => ['Paolo Spriano'],
        // Medscape 6. 8. 2026; byline overený 2026-12-22.
        'klimatizacia-letne-prechladnutie-virusy-horucava-dialyza' => ['Juan Antequera Martín-Portugués'],
        // Medscape 24. 11. 2026, rozhovor; byline overený 2026-12-22.
        'vcasny-zachyt-ici-aki-inhibitory-kontrolnych-bodov' => ['Keith Mulvihill', 'Apar Kishor Ganti'],
        // Medscape MDAngle 3. 12. 2026; byline overený 2026-12-22.
        'hladiny-hydroxychlorochinu-mykofenolatu-lupusova-nefritida-acr-2026' => ['Shivani Garg'],
        // Medscape, december 2026, komentár; byline overený 2026-12-25.
        'standardy-ada-2027-diabetes-ckd-krvny-tlak-nefrologia' => ['Anne L. Peters'],
        // Clin J Am Soc Nephrol 2026, doi 10.2215/CJN.0000001280, PMID 43237248; autori overení v PubMed 2026-12-25.
        'hrs-5965-inhibitor-faktora-b-iga-nefropatia-faza-2' => ['Jicheng Lv', 'Yan Zha', 'Shuxin Liu', 'Dongwen Zheng', 'Xiaowei Li', 'Rui Yan', 'Zengyan Li', 'Yinan Li', 'Deguang Wang', 'Hong Wang', 'Jiangang Wang', 'Hong Jiang', 'Deqiong Xie', 'Yu Xie', 'Yanning Zhang', 'Jie Li', 'Jing Yang', 'Lin Yang', 'Huaying Pei', 'Yanfang Zou', 'Kaiyun Zhang', 'Chang Shu', 'Rong Huang', 'Liuchao Zhang', 'Hong Zhang'],
        // J Am Soc Nephrol 2026, doi 10.1681/ASN.0000001376, PMID 43237257; autori overení v PubMed 2026-12-25.
        'alportov-syndrom-proteinuria-genotyp-zlyhanie-obliciek-radar' => ['Katie Wong', 'David Pitcher', 'Sherry Masoud', 'Konstantinos Tzoumkas', 'Angela Branson', 'Thomas Oates', 'Susie Gear', 'Hannah Russell', 'Klaus Francke', 'Elif Inan-Eroglu', 'Khaled Abdelgawwad', 'Shiguang Liu', 'Pronabesh Dasmahaptra', 'Julie Lin', 'Alex Mercer', 'Bruce Hendry', 'Rachel Lennon', 'A Neil Turner', 'Daniel P Gale'],
        // J Immunother Cancer 2026;14(12):e016432, doi 10.1136/jitc-2026-016432, PMID 43240940; autori overení v PubMed 2026-12-25.
        'imunoterapia-nadorov-progresia-ckd-bez-akutneho-poskodenia' => ['Kavita Mistry', 'Tianqi Ouyang', 'David Synnott', 'Joyita Bharati', 'Sherley Mejia', 'Daiana Moreno', 'Andrew Cao', 'Anna Kirkpatrick', 'Shruti Gupta', 'Api Chewcharat', 'Leyre Zubiri', 'Kerry L Reynolds', 'Dennis G Moledina', 'Meghan Sise'],
        // J Ren Nutr 2026, doi 10.1053/j.jrn.2026.12.004, PMID 43240656; autori overení v PubMed 2026-12-25.
        'bicyklovanie-pocas-hemodialyzy-depresia-uzkost-spanok' => ['Mohamed Mamdouh Elsayed', 'Marwa Mohamed Hassan', 'Heba Essam Abou El Wafa', 'Raghda Ashraf Ali AboTawila', 'Iman Ezzat Elgohary'],
        // Ann Vasc Surg 2026, doi 10.1016/j.avsg.2026.12.102, PMID 43234306; autori overení v PubMed 2026-12-25.
        'rezaci-vysokotlakovy-balon-recidiva-stenozy-fistuly' => ['Guifei Deng', 'Hong Li', 'Chao Huang', 'Mei Wu', 'Xiao Yi Xie', 'Li Tang', 'Cong Wang'],
        // J Ultrasound Med 2026, doi 10.1002/jum.70593, PMID 43213276; autori overení v PubMed 2026-12-25.
        'vektorove-zobrazenie-prietoku-v-flow-stenoza-fistuly' => ['Chen Yingshan', 'Ma Fengyan', 'Ma Haonan', 'Lin Liujing', 'Yu Zhiyuan', 'Wang Jinhong'],
        // Nefrologia (Engl Ed) 2026:501709, doi 10.1016/j.nefroe.2026.501709, PMID 43234637; autori overení v PubMed 2026-12-25.
        'ahus-transplantacia-oblicky-katalansky-konsenzus' => ['Ignacio Revuela', 'Gema Ariceta', 'Carla Burballa', 'Christian Cordoba', 'Álvaro Madrid', 'Anna Manonelles', 'Anna Vila', 'Francesc Moreso'],
        // Transplantation 2026, doi 10.1097/TP.0000000000005948, PMID 43239798; autori overení v PubMed 2026-12-25.
        'best-fluids-vyvazeny-krystaloid-naklady-transplantacia' => ['Winnie Chen', 'Martin Howell', 'Kirsten Howard', 'David W Johnson', 'Carmel Hawley', 'Magid Fahim', 'Elaine M Pascoe', 'Charani Kiriwandeniya', 'Laura E Hickey', 'Liza Vergara', 'Pushparaj Velayudham', 'Andreea Zaharia', 'Hayley Candler', 'Julie Varghese', 'Donna Reidlinger', 'Steven J Chadban', 'Michael G Collins'],
        // Clin Transplant 2026;40(12):e70787, doi 10.1111/ctr.70787, PMID 43159217; autori overení v PubMed 2026-12-26.
        'ldl-cholesterol-statiny-po-transplantacii-oblicky-trinetx' => ['Meron Zeleke', 'Nilang Patel', 'Dhiren Kumar', 'Pawan Sinhmar', 'Sindhura Bobba', 'Amber B Paulus', 'Scott Silvey', 'Sriram Sriperumbuduri', 'Gaurav Gupta'],
        // JAMA Netw Open 2026;9(12):e2648479, doi 10.1001/jamanetworkopen.2026.48479, PMID 43165173; autori overení v PubMed 2026-12-26.
        'normoalbuminuria-acr-pod-3-ckd-mortalita-svedsky-register' => ['Charikleia Chrysostomou', 'Peter Barany', 'Juan-Jesus Carrero', 'Marie Evans', 'Anne-Laure Faucon'],
        // Front Immunol 2026;17:2001430, doi 10.3389/fimmu.2026.2001430, PMID 43162619; autori overení v PubMed 2026-12-26.
        'vzv-bunkova-imunita-elispot-kandidati-transplantacie-oblicky' => ['Seong Hwan Jo', 'Hyeyoung Lee', 'Seo-A Park', 'Hye-Sun Park', 'Byung Ha Chung', 'Sun Cheol Park', 'Young Kyoung You', 'Eun-Jee Oh'],
        // Clin J Am Soc Nephrol 2026, doi 10.2215/CJN.0000001293, PMID 43237258; autori overení v PubMed 2026-12-28.
        'kardiologicka-rehabilitacia-dialyza-mortalita-rein' => ['Stéphane Roueff', 'Alexandre Panico', 'Cécile Couchoud', 'Bénédicte Sautenet', 'Marie Buzzi', 'Marie-Christine Iliou', 'Hélène Lazareth', 'Adrien Flahault'],
        // J Am Soc Nephrol 2026, doi 10.1681/ASN.0000001373, PMID 43222448; autori overení v PubMed 2026-12-28.
        'molekularna-diagnostika-biopsia-transplantovanej-oblicky-mmdx' => ['Gaurav Gupta', 'Stephen R Seelam', 'Niveditha S Girimaji', 'Dhiren Kumar', 'Dipankar Bandyopadhyay', 'Aryan Neupane', 'Irfan Moinuddin', 'Amber Paulus', 'Pawan Sinhmar', 'Miklos Z Molnar', 'Divya Raghavan', 'Sanjiv Anand', 'Georg Bohmig', 'Carsten Herz', 'Vasil Peev', 'Philip Halloran', 'Petra Hrubá', 'Ondrej Viklicky', 'Ambreen Azhar'],
        // J Nephrol 2026, doi 10.1093/joneph/aajag319, PMID 43226075; autori overení v PubMed 2026-12-28.
        'ukoncenie-udrziavacej-imunosupresie-lupusova-nefritida' => ['Young Ho Lee', 'Gwan Gyu Song'],
        // J Intern Med 2026, doi 10.1111/joim.70186, PMID 43229753; autori overení v PubMed 2026-12-28.
        'inhibitory-sglt2-fimoza-muzi-diabetes-2-typu' => ['Christine Ljungberg', 'Peter Bjødstrup Jensen', 'Øystein Karlstad', 'Hanne Løvdal Gulseth', 'Kari Furu', 'Reimar Wernich Thomsen', 'Anton Pottegård'],
        // Hemodial Int 2026, doi 10.1111/hdi.70153, PMID 43231031; autori overení v PubMed 2026-12-29.
        'fosfor-v-strave-dialyza-zdroj-vstrebatelnost-bielkoviny' => ['Adamasco Cupisti'],
        // J Nephrol 2026, doi 10.1093/joneph/aajag320, PMID 43242305; autori overení v PubMed 2026-12-29.
        'adpkd-traviace-tazkosti-uzkost-objem-obliciek-pecene' => ['Seyda Gul Ozcan', 'Yagmur Ersoy', 'Nermin Cansu Tekgol', 'Sabri Sirolu', 'Zeynep Atli', 'Ahmet Murt', 'Mevlut Tamer Dincer', 'Sinan Trabulus', 'Nurhan Seyahi'],
        // J Am Soc Nephrol 2026, doi 10.1681/ASN.0000001375, PMID 43237262; autori overení v PubMed 2026-12-29.
        'hypokaliemia-polyuria-nkcc2-darpp-32-koncentracia-mocu' => ['Wataru Harada', 'Yujiro Maeoka', 'Ryo Yakushiji', 'Hiroaki Ariyoshi', 'Yuho Adachi', 'Yosuke Osaki', 'Naoki Ishiuchi', 'Kensuke Sasaki', 'James A McCormick', 'Takao Masaki'],
        // Nephrol Dial Transplant 2026;42(1):160-175, doi 10.1093/ndt/gfag046, PMID 41773954; autori overení v PubMed 2026-12-29.
        'hemoadsorpcia-s-hemodialyzou-hahd-medzinarodny-konsenzus' => ['Thiago Reis', 'Vincenzo Cantaluppi', 'Marlies Ostermann', 'Alessandra Brendolan', 'Guang-Yan Cai', 'Laurent Juillard', 'Björn Meijers', 'Lynn Gomez', 'Huu Dung Nguyen', 'Gonzalo Ramírez-Guerrero', 'Matteo Floris', 'Rajasekara Chakravarthi', 'Jolanta Małyszko', 'Dimitris Petras', 'Gerasimos Bamihas', 'Xiaoqiang Ding', 'Ghada Ankawi', 'Mario Cozzolino', 'Faeq Husain-Syed', 'Anna Lorenzin', 'Francisco Maduell', 'Hongli Lin', 'Jonny Lau', 'Claudio Ronco'],
        // Nephrol Dial Transplant 2026;42(1):145-159, doi 10.1093/ndt/gfag098, PMID 42080834; autori overení v PubMed 2026-12-29.
        'iga-nefropatia-difuzne-stieranie-pedicel-mcd-kortikoidy' => ['Xiaoli Wen', 'Yang Yang', 'Fang Zeng', 'Xinhua He', 'Daijin Ren', 'Gaosi Xu'],
        // Hemodial Int 2026, doi 10.1111/hdi.70145, PMID 43230850; autori overení v PubMed 2026-12-29.
        'mozgova-hmla-prijem-tekutin-hemodialyza-albumin' => ['Emre Erkal', 'Sultan Çeçen'],
        // Hemodial Int 2026, doi 10.1111/hdi.70139, PMID 43230974; autori overení v PubMed 2026-12-29.
        'skala-klinickej-krehkosti-sila-stisku-ruky-skrining-dialyza' => ['Julia C Klerk-Oude Heuvel', 'Kyra Lamberink', 'Yolande M Vermeeren', 'Arthur D Moes', 'Jeanette Mulderij', 'Paul A Rootjes', 'Tizza P Zomer'],
        // Hemodial Int 2026, doi 10.1111/hdi.70156, PMID 43231035; autori overení v PubMed 2026-12-29.
        'hyperonkoticky-albumin-hypoalbuminemia-hemodialyza-hypotenzia' => ['Yoshitaka Furuto', 'Daiki Yoshino', 'Akio Namikawa', 'Dai Sato', 'Yuko Shibuya'],
        // Medscape, rozhovor zverejnený 17. 12. 2026; byline overený na verejnej stránke 2026-12-29.
        'iga-nefropatia-sedem-liekov-proteinuria-egfr-volba-liecby' => ['Arnold B. Alper'],
        // Medscape News Europe, 17. 12. 2026; autorka podľa bylinu, overené 2026-12-29.
        'bielkovinove-doplnky-srvatka-kreatin-oblickove-kamene' => ['Nathalie Raffier'],
        // Subst Use Addctn J 2026, doi 10.1177/29767342261503910, PMID 43131395; autori overení v PubMed 2026-12-29.
        'agonisty-glp1-zavislost-od-opioidov-buprenorfin-oblicky' => ['Thao Do Vy Le', 'Susan Regan', 'Sarah Elizabeth Wakeman'],
        // Medscape Medical News, 16. 12. 2026; autorka podľa bylinu, overené 2026-12-29.
        'alkohol-kanabis-usmernenie-acc-aha-2026-ckd-transplantacia' => ['Lois Anzelowitz Levine'],
        // Proc Natl Acad Sci U S A 2026, doi 10.1073/pnas.2619192123, PMID 42636373; autori overení v PubMed 2026-12-29.
        'sars-cov-2-unik-t-lymfocytom-hla-transplantacia-dialyza' => ['Ekaterina D Riumina', 'Evgeniia I Alekseeva', 'Galya V Klink', 'Stepan Feigin', 'Iaroslava Vinogradova', 'Natalia Ivanova', 'Dmitry Dianov', 'Ksenia Zornikova', 'Vassa Davydova', 'Apollinariya Bogolyubova', 'Georgii A Bazykin'],
    ];
}
