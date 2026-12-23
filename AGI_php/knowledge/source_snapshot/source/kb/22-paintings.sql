-- Места хранения и находящиеся на месте исполнения произведения.
REPLACE INTO rita_entity (id, kind, title_ru) VALUES
('louvre','place','Лувр'),('santa_maria_grazie','place','Санта-Мария-делле-Грацие, Милан'),
('accademia_florence','place','Галерея Академии, Флоренция'),('old_masters_dresden','place','Галерея старых мастеров, Дрезден'),
('rijksmuseum','place','Рейксмюсеум'),('marmottan','place','Музей Мармоттан-Моне'),
('orangerie','place','Музей Оранжери'),('moma','place','Музей современного искусства, Нью-Йорк'),
('national_gallery_london','place','Национальная галерея, Лондон'),('reina_sofia','place','Музей королевы Софии'),
('tretyakov','place','Третьяковская галерея'),('russian_museum','place','Русский музей'),
('national_museum_norway','place','Национальный музей, Осло'),('rodin_museum','place','Музей Родена, Париж'),
('vatican_st_peter','place','Собор Святого Петра, Ватикан'),('uffizi','place','Галерея Уффици'),
('prado','place','Музей Прадо'),('orsay','place','Музей Орсе'),('art_institute_chicago','place','Институт искусств Чикаго'),
('hermitage','place','Эрмитаж'),('vatican_sistine','place','Сикстинская капелла'),
('vatican_museums','place','Музеи Ватикана'),('borghese','place','Галерея Боргезе'),
('courtauld','place','Галерея Курто'),('rijksmuseum_van_gogh','place','Музей Ван Гога'),
('philadelphia_art','place','Филадельфийский музей искусств');

-- Номер используется только для устойчивых идентификаторов фактов.
CREATE TEMPORARY TABLE rita_art_seed (n INTEGER, id VARCHAR(60), title_ru VARCHAR(200), author VARCHAR(60), year_ru VARCHAR(40), material_ru VARCHAR(200), place_id VARCHAR(60), style_id VARCHAR(60));
REPLACE INTO rita_art_seed VALUES
(1,'mona_lisa','Мона Лиза','da_vinci','1503–1506','масло, дерево','louvre','renaissance'),
(2,'last_supper','Тайная вечеря','da_vinci','1495–1498','темпера и масло, штукатурка','santa_maria_grazie','renaissance'),
(3,'david_michelangelo','Давид','michelangelo','1501–1504','мрамор','accademia_florence','renaissance'),
(4,'sistine_madonna','Сикстинская мадонна','raphael','1512–1513','масло, холст','old_masters_dresden','renaissance'),
(5,'night_watch','Ночной дозор','rembrandt','1642','масло, холст','rijksmuseum','baroque'),
(6,'impression_sunrise','Впечатление. Восход солнца','monet','1872','масло, холст','marmottan','impressionism'),
(7,'water_lilies','Кувшинки','monet','1914–1926','масло, холст','orangerie','impressionism'),
(8,'starry_night','Звёздная ночь','van_gogh','1889','масло, холст','moma','postimpressionism'),
(9,'sunflowers','Подсолнухи','van_gogh','1888','масло, холст','national_gallery_london','postimpressionism'),
(10,'les_demoiselles','Авиньонские девицы','picasso','1907','масло, холст','moma','avantgarde'),
(11,'guernica','Герника','picasso','1937','масло, холст','reina_sofia','avantgarde'),
(12,'black_square','Чёрный квадрат','malevich','1915','масло, холст','tretyakov','avantgarde'),
(13,'ninth_wave','Девятый вал','aivazovsky','1850','масло, холст','russian_museum','romanticism'),
(14,'barge_haulers','Бурлаки на Волге','repin','1870–1873','масло, холст','russian_museum','realism'),
(15,'morning_pine_forest','Утро в сосновом лесу','shishkin','1889','масло, холст','tretyakov','realism'),
(16,'girl_with_peaches','Девочка с персиками','serov','1887','масло, холст','tretyakov','realism'),
(17,'the_scream','Крик','munch','1893','темпера и пастель, картон','national_museum_norway','expressionism'),
(18,'the_thinker','Мыслитель','rodin','1904','бронза','rodin_museum','realism'),
(19,'the_kiss_rodin','Поцелуй','rodin','1882','мрамор','rodin_museum','realism'),
(20,'pieta','Пьета','michelangelo','1498–1499','мрамор','vatican_st_peter','renaissance'),
(21,'birth_of_venus','Рождение Венеры','botticelli','около 1485','темпера, холст','uffizi','renaissance'),
(22,'primavera','Весна','botticelli','около 1480','темпера, дерево','uffizi','renaissance'),
(23,'las_meninas','Менины','velazquez','1656','масло, холст','prado','baroque'),
(24,'venus_of_urbino','Венера Урбинская','titian','1538','масло, холст','uffizi','renaissance'),
(25,'judith_beheading_holofernes','Юдифь, обезглавливающая Олоферна','artemisia','около 1620','масло, холст','uffizi','baroque'),
(26,'luncheon_on_grass','Завтрак на траве','manet','1863','масло, холст','orsay','realism'),
(27,'olympia','Олимпия','manet','1863','масло, холст','orsay','realism'),
(28,'bal_du_moulin','Бал в Мулен де ла Галетт','renoir','1876','масло, холст','orsay','impressionism'),
(29,'the_ballet_class','Урок танца','degas','1874','масло, холст','orsay','impressionism'),
(30,'sunday_grande_jatte','Воскресный день на острове Гранд-Жатт','seurat','1884–1886','масло, холст','art_institute_chicago','postimpressionism'),
(31,'dance_matisse','Танец','matisse','1910','масло, холст','hermitage','avantgarde'),
(32,'return_prodigal_son','Возвращение блудного сына','rembrandt','около 1668','масло, холст','hermitage','baroque'),
(33,'creation_adam','Сотворение Адама','michelangelo','около 1512','фреска, штукатурка','vatican_sistine','renaissance'),
(34,'school_of_athens','Афинская школа','raphael','1509–1511','фреска, штукатурка','vatican_museums','renaissance'),
(35,'boyarina_morozova','Боярыня Морозова','surikov','1887','масло, холст','tretyakov','realism'),
(36,'demon_seated','Демон сидящий','vrubel','1890','масло, холст','tretyakov','symbolism'),
(37,'eternal_peace','Над вечным покоем','levitan','1894','масло, холст','tretyakov','realism'),
(38,'ivan_grozny_son','Иван Грозный и сын его Иван','repin','1885','масло, холст','tretyakov','realism'),
(39,'persistence_memory','Постоянство памяти','dali','1931','масло, холст','moma','avantgarde'),
(40,'card_players','Игроки в карты','cezanne','1890–1892','масло, холст','orsay','postimpressionism'),
(41,'yellow_christ','Жёлтый Христос','gauguin','1889','масло, холст','albright_knox','postimpressionism'),
(42,'lise_with_parasol','Лиза с зонтиком','renoir','1867','масло, холст','museum_folkwang','impressionism'),
(43,'absinthe_drinker','Любительница абсента','degas','1875–1876','масло, холст','orsay','impressionism'),
(44,'potato_eaters','Едоки картофеля','van_gogh','1885','масло, холст','rijksmuseum_van_gogh','postimpressionism');

REPLACE INTO rita_entity (id, kind, title_ru) VALUES
('albright_knox','place','Художественный музей Олбрайт-Нокс'),('museum_folkwang','place','Музей Фолькванг');
REPLACE INTO rita_entity (id, kind, title_ru) SELECT id, 'work', title_ru FROM rita_art_seed;
REPLACE INTO rita_fact (id, subject, predicate, object) SELECT n + 22000, id, 'year', year_ru FROM rita_art_seed;
REPLACE INTO rita_fact (id, subject, predicate, object) SELECT n + 22100, id, 'material', material_ru FROM rita_art_seed;
REPLACE INTO rita_fact (id, subject, predicate, object) SELECT n + 22200, id, 'location', place_id FROM rita_art_seed;
REPLACE INTO rita_link (from_id, to_id, rel) SELECT author, id, 'author_of' FROM rita_art_seed;
REPLACE INTO rita_link (from_id, to_id, rel) SELECT id, place_id, 'located_in' FROM rita_art_seed;
REPLACE INTO rita_link (from_id, to_id, rel) SELECT id, style_id, 'genre' FROM rita_art_seed;
DROP TABLE rita_art_seed;
