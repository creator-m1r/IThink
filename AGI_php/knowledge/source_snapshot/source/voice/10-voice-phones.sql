-- Голос Риты: звуки русской речи (женский голос). Форманты гласных — по измерениям русской речи
-- (Бондарко, «Фонетика современного русского языка»; Фант, «Акустическая теория речеобразования»), пересчитаны
-- на женский речевой тракт (×1,15…1,2). Для согласных f1..f3 — локусы переходов к соседним гласным.

DELETE FROM rita_voice_phone;
REPLACE INTO rita_voice_phone (id, kind, voiced, soft, pair, f1, f2, f3, b1, b2, b3, av, fric_f, fric_bw, fric_a, fric_f2, fric_a2, burst_f, burst_a, closure, dur, nasal, note) VALUES
-- ударные гласные
('a',  'V',1,0,NULL, 860,1480,2850,  90,110,160, 1.00, NULL,NULL,NULL,NULL,NULL, NULL,NULL,NULL, 120,NULL,'а ударное'),
('o',  'V',1,0,NULL, 570, 960,2800,  80, 90,150, 1.00, NULL,NULL,NULL,NULL,NULL, NULL,NULL,NULL, 120,NULL,'о ударное, с лёгким призвуком у в начале'),
('u',  'V',1,0,NULL, 380, 820,2650,  70, 90,150, 0.92, NULL,NULL,NULL,NULL,NULL, NULL,NULL,NULL, 115,NULL,'у ударное'),
('e',  'V',1,0,NULL, 600,2150,2950,  70,110,160, 1.00, NULL,NULL,NULL,NULL,NULL, NULL,NULL,NULL, 115,NULL,'э ударное'),
('i',  'V',1,0,NULL, 330,2650,3300,  60,120,180, 0.92, NULL,NULL,NULL,NULL,NULL, NULL,NULL,NULL, 110,NULL,'и ударное'),
('y',  'V',1,0,NULL, 390,1720,2650,  70,110,160, 0.95, NULL,NULL,NULL,NULL,NULL, NULL,NULL,NULL, 110,NULL,'ы ударное'),
-- безударные (редуцированные)
('A',  'V',1,0,NULL, 730,1380,2800,  90,110,160, 0.88, NULL,NULL,NULL,NULL,NULL, NULL,NULL,NULL,  78,NULL,'ɐ: первый предударный а/о после твёрдой'),
('@',  'V',1,0,NULL, 540,1500,2750,  95,120,170, 0.78, NULL,NULL,NULL,NULL,NULL, NULL,NULL,NULL,  52,NULL,'ə: прочие безударные а/о'),
('I',  'V',1,0,NULL, 410,2330,3050,  75,120,170, 0.80, NULL,NULL,NULL,NULL,NULL, NULL,NULL,NULL,  58,NULL,'ɪ: безударные после мягкой'),
('U',  'V',1,0,NULL, 420,1000,2650,  80,100,160, 0.82, NULL,NULL,NULL,NULL,NULL, NULL,NULL,NULL,  62,NULL,'ʊ: безударное у'),
('Y',  'V',1,0,NULL, 410,1650,2650,  80,110,160, 0.80, NULL,NULL,NULL,NULL,NULL, NULL,NULL,NULL,  58,NULL,'ɨ: безударное ы, е после ж ш ц'),
-- смычные
('p',  'S',0,0,'b',  250, 900,2400, 120,150,250, 0.00, NULL,NULL,NULL,NULL,NULL, 1100,0.30, 60,  80,NULL,'п'),
('b',  'S',1,0,'p',  250, 900,2400, 120,150,250, 0.30, NULL,NULL,NULL,NULL,NULL, 1100,0.22, 55,  72,NULL,'б'),
('p''','S',0,1,'b''',250,1900,2750, 120,150,250, 0.00, NULL,NULL,NULL,NULL,NULL, 2200,0.32, 60,  82,NULL,'пь'),
('b''','S',1,1,'p''',250,1900,2750, 120,150,250, 0.30, NULL,NULL,NULL,NULL,NULL, 2200,0.24, 55,  74,NULL,'бь'),
('t',  'S',0,0,'d',  250,1700,2700, 120,150,250, 0.00, NULL,NULL,NULL,NULL,NULL, 4600,0.45, 55,  78,NULL,'т зубной'),
('d',  'S',1,0,'t',  250,1700,2700, 120,150,250, 0.30, NULL,NULL,NULL,NULL,NULL, 4400,0.32, 50,  70,NULL,'д'),
('t''','S',0,1,'d''',250,2200,3000, 120,150,250, 0.00, 5600,2400,0.28,NULL,NULL, 5200,0.45, 55,  85,NULL,'ть с лёгкой аффрикацией'),
('d''','S',1,1,'t''',250,2200,3000, 120,150,250, 0.30, 5400,2400,0.18,NULL,NULL, 5000,0.32, 50,  76,NULL,'дь'),
('k',  'S',0,0,'g',  250,1500,2400, 120,150,250, 0.00, NULL,NULL,NULL,NULL,NULL, 2000,0.45, 55,  80,NULL,'к: локус F2 сдвигается к гласной'),
('g',  'S',1,0,'k',  250,1500,2400, 120,150,250, 0.30, NULL,NULL,NULL,NULL,NULL, 2000,0.32, 50,  72,NULL,'г'),
('k''','S',0,1,'g''',250,2400,3100, 120,150,250, 0.00, NULL,NULL,NULL,NULL,NULL, 3300,0.45, 55,  82,NULL,'кь'),
('g''','S',1,1,'k''',250,2400,3100, 120,150,250, 0.30, NULL,NULL,NULL,NULL,NULL, 3300,0.32, 50,  74,NULL,'гь'),
-- щелевые
('f',  'F',0,0,'v',  300,1100,2500, 120,150,250, 0.00, 4200,6000,0.22,NULL,NULL, NULL,NULL,NULL,  88,NULL,'ф: шум ровный и слабый'),
('v',  'F',1,0,'f',  300,1100,2500, 100,140,220, 0.55, 4200,6000,0.06,NULL,NULL, NULL,NULL,NULL,  55,NULL,'в'),
('f''','F',0,1,'v''',300,1900,2800, 120,150,250, 0.00, 4600,6000,0.22,NULL,NULL, NULL,NULL,NULL,  88,NULL,'фь'),
('v''','F',1,1,'f''',300,1900,2800, 100,140,220, 0.55, 4600,6000,0.06,NULL,NULL, NULL,NULL,NULL,  55,NULL,'вь'),
('s',  'F',0,0,'z',  300,1700,2700, 120,150,250, 0.00, 6800,1800,0.70,8600,0.35, NULL,NULL,NULL,  98,NULL,'с'),
('z',  'F',1,0,'s',  300,1700,2700, 100,140,220, 0.45, 6800,1800,0.36,8600,0.18, NULL,NULL,NULL,  78,NULL,'з'),
('s''','F',0,1,'z''',300,2200,3000, 120,150,250, 0.00, 7300,1800,0.70,9000,0.35, NULL,NULL,NULL,  98,NULL,'сь'),
('z''','F',1,1,'s''',300,2200,3000, 100,140,220, 0.45, 7300,1800,0.36,9000,0.18, NULL,NULL,NULL,  78,NULL,'зь'),
('sh', 'F',0,0,'zh', 300,1400,2200, 120,150,250, 0.00, 2400,1000,0.62,4600,0.38, NULL,NULL,NULL, 102,NULL,'ш твёрдый, низкий шум'),
('zh', 'F',1,0,'sh', 300,1400,2200, 100,140,220, 0.45, 2400,1000,0.32,4600,0.20, NULL,NULL,NULL,  82,NULL,'ж'),
('shch','F',0,1,NULL,300,2300,3000, 120,150,250, 0.00, 3600,1300,0.66,6200,0.30, NULL,NULL,NULL, 140,NULL,'щ долгий мягкий'),
('x',  'F',0,0,NULL, 300,1300,2400, 120,150,250, 0.00, 1500, 900,0.42,3000,0.15, NULL,NULL,NULL,  86,NULL,'х: шум у локуса F2'),
('x''','F',0,1,NULL, 300,2300,3000, 120,150,250, 0.00, 2900,1200,0.42,5000,0.15, NULL,NULL,NULL,  86,NULL,'хь'),
-- аффрикаты
('ts', 'A',0,0,NULL, 250,1700,2700, 120,150,250, 0.00, 6800,1800,0.68,8600,0.30, 4600,0.30, 45, 108,NULL,'ц = т + с'),
('ch', 'A',0,1,NULL, 250,2300,3000, 120,150,250, 0.00, 3700,1300,0.66,6000,0.28, 4800,0.30, 45, 108,NULL,'ч = ть + щ'),
-- сонорные
('m',  'N',1,0,NULL, 280,1200,2500, 100,150,250, 0.72, NULL,NULL,NULL,NULL,NULL, NULL,NULL,NULL,  66,1000,'м'),
('m''','N',1,1,NULL, 280,1900,2750, 100,150,250, 0.72, NULL,NULL,NULL,NULL,NULL, NULL,NULL,NULL,  66,1250,'мь'),
('n',  'N',1,0,NULL, 280,1650,2700, 100,150,250, 0.72, NULL,NULL,NULL,NULL,NULL, NULL,NULL,NULL,  62,1600,'н'),
('n''','N',1,1,NULL, 280,2200,3000, 100,150,250, 0.72, NULL,NULL,NULL,NULL,NULL, NULL,NULL,NULL,  62,1900,'нь'),
('l',  'L',1,0,NULL, 380, 900,2600,  80,120,200, 0.82, NULL,NULL,NULL,NULL,NULL, NULL,NULL,NULL,  62,NULL,'л твёрдый, веляризованный'),
('l''','L',1,1,NULL, 320,2000,3000,  80,120,200, 0.84, NULL,NULL,NULL,NULL,NULL, NULL,NULL,NULL,  62,NULL,'ль'),
('r',  'R',1,0,NULL, 460,1300,1850,  90,130,200, 0.80, NULL,NULL,NULL,NULL,NULL, NULL,NULL,NULL,  62,NULL,'р дрожащий: 2 удара кончика языка'),
('r''','R',1,1,NULL, 400,1900,2600,  90,130,200, 0.80, NULL,NULL,NULL,NULL,NULL, NULL,NULL,NULL,  58,NULL,'рь'),
('j',  'J',1,1,NULL, 300,2400,3200,  70,120,180, 0.85, NULL,NULL,NULL,NULL,NULL, NULL,NULL,NULL,  55,NULL,'й'),
('_',  'P',0,0,NULL, 500,1500,2500, 100,100,100, 0.00, NULL,NULL,NULL,NULL,NULL, NULL,NULL,NULL, 200,NULL,'пауза');

DELETE FROM rita_voice_letter;
REPLACE INTO rita_voice_letter (letter, kind, hard, soft, vowel, iot, softens, note) VALUES
('б','c','b','b''',NULL,0,0,NULL), ('в','c','v','v''',NULL,0,0,NULL), ('г','c','g','g''',NULL,0,0,NULL),
('д','c','d','d''',NULL,0,0,NULL), ('ж','c','zh','zh',NULL,0,0,'всегда твёрдый'), ('з','c','z','z''',NULL,0,0,NULL),
('й','c','j','j',NULL,0,0,'всегда мягкий'), ('к','c','k','k''',NULL,0,0,NULL), ('л','c','l','l''',NULL,0,0,NULL),
('м','c','m','m''',NULL,0,0,NULL), ('н','c','n','n''',NULL,0,0,NULL), ('п','c','p','p''',NULL,0,0,NULL),
('р','c','r','r''',NULL,0,0,NULL), ('с','c','s','s''',NULL,0,0,NULL), ('т','c','t','t''',NULL,0,0,NULL),
('ф','c','f','f''',NULL,0,0,NULL), ('х','c','x','x''',NULL,0,0,NULL), ('ц','c','ts','ts',NULL,0,0,'всегда твёрдый'),
('ч','c','ch','ch',NULL,0,0,'всегда мягкий'), ('ш','c','sh','sh',NULL,0,0,'всегда твёрдый'), ('щ','c','shch','shch',NULL,0,0,'всегда мягкий'),
('а','v',NULL,NULL,'a',0,0,NULL), ('е','v',NULL,NULL,'e',1,1,'й+э в начале и после гласной'), ('ё','v',NULL,NULL,'o',1,1,'всегда ударная'),
('и','v',NULL,NULL,'i',0,1,'после ж ш ц — ы'), ('о','v',NULL,NULL,'o',0,0,NULL), ('у','v',NULL,NULL,'u',0,0,NULL),
('ы','v',NULL,NULL,'y',0,0,NULL), ('э','v',NULL,NULL,'e',0,0,NULL), ('ю','v',NULL,NULL,'u',1,1,NULL), ('я','v',NULL,NULL,'a',1,1,NULL),
('ь','s',NULL,NULL,NULL,0,1,'мягкий знак'), ('ъ','s',NULL,NULL,NULL,0,0,'твёрдый знак: разделяет');

-- Редукция (Аванесов, «Русское литературное произношение»): аканье и иканье. * — любое место или окружение.
DELETE FROM rita_voice_reduce;
REPLACE INTO rita_voice_reduce (id, vowel, place, after, result, note) VALUES
('a-s','a','s','*','a',NULL), ('o-s','o','s','*','o',NULL), ('u-s','u','s','*','u',NULL),
('e-s','e','s','*','e',NULL), ('i-s','i','s','*','i',NULL), ('y-s','y','s','*','y',NULL),
('a-p1-h','a','p1','h','A','аканье: вода [вɐда]'), ('a-p1-b','a','p1','b','A','окно [ɐкно]'), ('a-p1-w','a','p1','w','A','жара [жɐра]'),
('a-p1-s','a','p1','s','I','иканье: часы [ч’ɪсы], язык [йɪзык]'),
('a-o-h','a','o','h','@','молоко [мəлɐко]'), ('a-o-b','a','o','b','A','начальное а/о всегда ɐ'), ('a-o-w','a','o','w','@',NULL), ('a-o-s','a','o','s','I',NULL),
('a-f-h','a','f','h','@','мама [мамə]'), ('a-f-w','a','f','w','@',NULL), ('a-f-s','a','f','s','@','тётя [т’от’ə]'), ('a-f-b','a','f','b','@',NULL),
('o-p1-h','o','p1','h','A',NULL), ('o-p1-b','o','p1','b','A',NULL), ('o-p1-w','o','p1','w','A',NULL), ('o-p1-s','o','p1','s','I',NULL),
('o-o-h','o','o','h','@',NULL), ('o-o-b','o','o','b','A',NULL), ('o-o-w','o','o','w','@',NULL), ('o-o-s','o','o','s','I',NULL),
('o-f-h','o','f','h','@','слово [словə]'), ('o-f-w','o','f','w','@',NULL), ('o-f-s','o','f','s','@',NULL), ('o-f-b','o','f','b','@',NULL),
('e-p1-s','e','p1','s','I','лесник [л’ɪсн’ик]'), ('e-o-s','e','o','s','I',NULL), ('e-f-s','e','f','s','I','поле [пол’ɪ]'),
('e-p1-w','e','p1','w','Y','жена [жɨна]'), ('e-o-w','e','o','w','Y',NULL), ('e-f-w','e','f','w','@',NULL),
('e-p1-h','e','p1','h','Y','заимствования: тема'), ('e-o-h','e','o','h','Y',NULL), ('e-f-h','e','f','h','@',NULL),
('e-p1-b','e','p1','b','I','этаж [ɪташ]'), ('e-o-b','e','o','b','I',NULL), ('e-f-b','e','f','b','I',NULL),
('i-p1-w','i','*','w','Y','жила, цифра'), ('i-p1-h','i','*','h','Y',NULL), ('i-x','i','*','*','I',NULL),
('y-x','y','*','*','Y',NULL), ('u-x','u','*','*','U',NULL);

DELETE FROM rita_voice_respell;
REPLACE INTO rita_voice_respell (id, kind, src, dst, note) VALUES
('w-chto','word','что','шт+о',NULL), ('w-chtoby','word','чтобы','шт+обы',NULL), ('w-nichto','word','ничто','ништ+о',NULL),
('w-koe-chto','word','кое-что','к+ое-шт+о',NULL), ('w-chto-to','word','что-то','шт+о-то',NULL), ('w-chto-nibud','word','что-нибудь','шт+о-нибудь',NULL),
('w-konechno','word','конечно','кон+ешно',NULL), ('w-skuchno','word','скучно','ск+ушно',NULL), ('w-narochno','word','нарочно','нар+ошно',NULL),
('w-skvorechnik','word','скворечник','скворешник',NULL), ('w-yaichnica','word','яичница','яишница',NULL), ('w-pustyachnyj','word','пустячный','пустяшный',NULL),
('w-ego','word','его','йив+о',NULL), ('w-nego','word','него','нив+о',NULL), ('w-segodnya','word','сегодня','сив+одня',NULL),
('w-segodnyashnij','word','сегодняшний','сив+одняшний',NULL), ('w-nichego','word','ничего','ничив+о',NULL), ('w-chego','word','чего','чив+о',NULL),
('w-kogo','word','кого','кав+о',NULL), ('w-togo','word','того','тав+о',NULL), ('w-vsego','word','всего','фсив+о',NULL),
('w-moego','word','моего','маив+о',NULL), ('w-tvoego','word','твоего','тваив+о',NULL), ('w-svoego','word','своего','сваив+о',NULL),
('w-nashego','word','нашего','н+ашева',NULL), ('w-vashego','word','вашего','в+ашева',NULL), ('w-odnogo','word','одного','аднав+о',NULL),
('w-solnce','word','солнце','с+онце',NULL), ('w-serdce','word','сердце','с+ерце',NULL), ('w-zdravstvuj','word','здравствуй','здр+аствуй',NULL),
('w-zdravstvujte','word','здравствуйте','здр+аствуйте',NULL), ('w-chuvstvo','word','чувство','ч+уство',NULL), ('w-lestnica','word','лестница','л+есница',NULL),
('w-prazdnik','word','праздник','пр+азник',NULL), ('w-bog','word','бог','бох',NULL), ('w-legko','word','легко','лихк+о',NULL),
('w-myagkij','word','мягкий','м+яхкий',NULL), ('w-rita','word','рита','р+ита',NULL), ('w-mir','word','мир','мир',NULL),
('w-sejchas','word','сейчас','сич+ас','разговорная норма'), ('w-zdorovo','word','здорово','зд+орова',NULL),
('k-mnogo','keep','много','',NULL), ('k-nemnogo','keep','немного','',NULL), ('k-strogo','keep','строго','',NULL),
('k-dorogo','keep','дорого','',NULL), ('k-nedorogo','keep','недорого','',NULL), ('k-ubogo','keep','убого','',NULL), ('k-pologo','keep','полого','',NULL),
('k-mnogoe','keep','многое','',NULL), ('k-ogo','keep','ого','',NULL),
('s-ogo','suffix','ого','ово','родительный прилагательных: красного [красныва]'), ('s-ego','suffix','его','ево',NULL),
('s-tsya','suffix','ться','ца','учиться [уч’ицə]'), ('s-tsya2','suffix','тся','ца','учится'),
('i-sch','infix','сч','щ','счёт [щот]'), ('i-zch','infix','зч','щ','извозчик'), ('i-zhch','infix','жч','щ','мужчина'),
('i-stn','infix','стн','сн','честный'), ('i-zdn','infix','здн','зн','поздно'), ('i-vstv','infix','вств','ств','чувствовать'),
('i-lnc','infix','лнц','нц',NULL), ('i-rdc','infix','рдц','рц',NULL), ('i-ndsk','infix','ндск','нск','голландский'),
('i-ntsk','infix','нтск','нск','гигантский'), ('i-stl','infix','стл','сл','счастливый'), ('i-gk','infix','гк','хк','мягкий'),
('i-gch','infix','гч','хч','мягче'), ('i-tch','infix','тч','ч','отчёт'), ('i-dch','infix','дч','ч','подчеркнуть'),
('i-ssh','infix','сш','ш','сшить'), ('i-zsh','infix','зш','ш','без шума'), ('i-szh','infix','сж','ж','сжать'), ('i-zzh','infix','зж','ж','позже'),
('i-tsya','infix','тс','ц','детский [д’эцкий]'), ('i-ds','infix','дс','ц','городской'), ('i-ts2','infix','тьс','ц','учиться'),
('i-chn-ch','infix','шн','шн',NULL);
