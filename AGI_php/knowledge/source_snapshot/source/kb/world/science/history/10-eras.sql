-- История: эпохи и первые понятия исторической науки (source = 'world:history/10'). Род эпохи — время, археология —
-- наука; изобретение и открытие — деятельность и знание человека. Хронология — по общепринятой исторической шкале,
-- без политических оценок. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.

DELETE FROM rita_concept WHERE source = 'world:history/10';
DELETE FROM rita_relation WHERE source = 'world:history/10';
DELETE FROM rita_essence WHERE source LIKE 'world:history/10%';
DELETE FROM rita_domain_member WHERE source = 'world:history/10';
DELETE FROM rita_history WHERE source LIKE 'world:history/10%';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:era', 'object', 'эпоха', '', '', 'f', 'kb', 'world:history/10', 'kb', NULL),
  ('obj:stone_age', 'object', 'век', 'каменный', '', NULL, 'kb', 'world:history/10', 'kb', NULL),
  ('obj:bronze_age', 'object', 'век', 'бронзовый', '', NULL, 'kb', 'world:history/10', 'kb', NULL),
  ('obj:iron_age', 'object', 'век', 'железный', '', NULL, 'kb', 'world:history/10', 'kb', NULL),
  ('obj:ancient_world', 'object', 'мир', 'древний', '', NULL, 'kb', 'world:history/10', 'kb', NULL),
  ('obj:middle_ages', 'object', 'средневековье', '', '', 'n', 'kb', 'world:history/10', 'kb', NULL),
  ('obj:modern_times', 'object', 'время', 'новый', '', NULL, 'kb', 'world:history/10', 'kb', NULL),
  ('obj:contemporary', 'object', 'современность', '', '', 'f', 'kb', 'world:history/10', 'kb', NULL),
  ('obj:writing', 'object', 'письменность', '', '', 'f', 'kb', 'world:history/10', 'kb', NULL),
  ('obj:archaeology', 'object', 'археология', '', '', 'f', 'kb', 'world:history/10', 'kb', NULL),
  ('obj:invention', 'object', 'изобретение', '', '', 'n', 'kb', 'world:history/10', 'kb', NULL),
  ('obj:discovery', 'object', 'открытие', '', '', 'n', 'kb', 'world:history/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:era', 'is_a', 'obj:time', NULL, 1, 'kb', 'world:history/10', 'kb'),
  ('obj:stone_age', 'is_a', 'obj:era', NULL, 1, 'kb', 'world:history/10', 'kb'),
  ('obj:bronze_age', 'is_a', 'obj:era', NULL, 1, 'kb', 'world:history/10', 'kb'),
  ('obj:iron_age', 'is_a', 'obj:era', NULL, 1, 'kb', 'world:history/10', 'kb'),
  ('obj:ancient_world', 'is_a', 'obj:era', NULL, 1, 'kb', 'world:history/10', 'kb'),
  ('obj:middle_ages', 'is_a', 'obj:era', NULL, 1, 'kb', 'world:history/10', 'kb'),
  ('obj:modern_times', 'is_a', 'obj:era', NULL, 1, 'kb', 'world:history/10', 'kb'),
  ('obj:contemporary', 'is_a', 'obj:era', NULL, 1, 'kb', 'world:history/10', 'kb'),
  ('obj:writing', 'is_a', 'obj:order', NULL, 1, 'kb', 'world:history/10', 'kb'),
  ('obj:archaeology', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:history/10', 'kb'),
  ('obj:invention', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:history/10', 'kb'),
  ('obj:discovery', 'is_a', 'obj:knowledge', NULL, 1, 'kb', 'world:history/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:era', 1, 'essential', 'is_a', 'obj:time', 'эпоха — длительный отрезок времени в развитии природы или общества, который выделяют по общим признакам', 'world:history/10 — Большая российская энциклопедия, статья «Эпоха»'),
  ('obj:stone_age', 1, 'essential', 'is_a', 'obj:era', 'каменный век — древнейшая эпоха, когда люди изготовляли орудия в основном из камня, дерева и кости', 'world:history/10 — Большая российская энциклопедия, статья «Каменный век»'),
  ('obj:bronze_age', 1, 'essential', 'is_a', 'obj:era', 'бронзовый век — эпоха, характеризующаяся распространением бронзовых орудий и изделий; её даты различаются по регионам', 'world:history/10 — Большая российская энциклопедия, статья «Бронзовый век»'),
  ('obj:iron_age', 1, 'essential', 'is_a', 'obj:era', 'железный век — эпоха, характеризующаяся распространением железных орудий и изделий; её даты различаются по регионам', 'world:history/10 — Большая российская энциклопедия, статья «Железный век»'),
  ('obj:ancient_world', 1, 'essential', 'is_a', 'obj:era', 'древний мир — эпоха древних цивилизаций, которую в принятой европейской периодизации завершают падением Западной Римской империи', 'world:history/10 — Большая российская энциклопедия, статья «Древний мир»'),
  ('obj:middle_ages', 1, 'essential', 'is_a', 'obj:era', 'средневековье — эпоха между древним миром и новым временем, которую в европейской истории отсчитывают с конца пятого века', 'world:history/10 — Большая российская энциклопедия, статья «Средние века»'),
  ('obj:modern_times', 1, 'essential', 'is_a', 'obj:era', 'новое время — эпоха после средневековья, когда выросли города, торговля, науки и промышленность', 'world:history/10 — Большая российская энциклопедия, статья «Новое время»'),
  ('obj:contemporary', 1, 'essential', 'is_a', 'obj:era', 'современность — период, включающий настоящее; понятие новейшего времени в исторической периодизации охватывает и предшествующее ему время', 'world:history/10 — Большая российская энциклопедия, статья «Новейшее время»'),
  ('obj:writing', 1, 'essential', 'is_a', 'obj:order', 'письменность — система знаков, которой записывают речь и сохраняют знания', 'world:history/10 — Большая российская энциклопедия, статья «Письменность»'),
  ('obj:archaeology', 1, 'essential', 'is_a', 'obj:science', 'археология — наука, которая изучает прошлое людей по найденным вещам, постройкам и погребениям', 'world:history/10 — Большая российская энциклопедия, статья «Археология»'),
  ('obj:invention', 1, 'essential', 'is_a', 'obj:activity', 'изобретение — создание нового устройства, способа или материала, которого раньше не было', 'world:history/10 — Большая российская энциклопедия, статья «Изобретение»'),
  ('obj:discovery', 1, 'essential', 'is_a', 'obj:knowledge', 'открытие — установление нового, ранее неизвестного знания о природе или мире', 'world:history/10 — Большая российская энциклопедия, статья «Открытие»'),
  ('obj:stone_age', 2, 'fact', 'fact', '', 'К древнейшим известным каменным орудиям относятся находки из Ломекви в Кении возрастом около 3,3 миллиона лет.', 'world:history/10 — Nature, Harmand и др., Lomekwi 3, 2015'),
  ('obj:writing', 2, 'fact', 'fact', '', 'Самые ранние известные системы письма появились около 3200 года до н. э. в Шумере.', 'world:history/10 — учебник истории, 5 класс'),
  ('obj:archaeology', 2, 'fact', 'fact', '', 'Археологи ведут раскопки и датируют находки по слоям земли, монетам, керамике и письменным источникам.', 'world:history/10 — учебник истории, 5 класс');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.history', 'obj:era', 'world:history/10'),
  ('dom:science.history', 'obj:stone_age', 'world:history/10'),
  ('dom:science.history', 'obj:bronze_age', 'world:history/10'),
  ('dom:science.history', 'obj:iron_age', 'world:history/10'),
  ('dom:science.history', 'obj:ancient_world', 'world:history/10'),
  ('dom:science.history', 'obj:middle_ages', 'world:history/10'),
  ('dom:science.history', 'obj:modern_times', 'world:history/10'),
  ('dom:science.history', 'obj:contemporary', 'world:history/10'),
  ('dom:science.history', 'obj:writing', 'world:history/10'),
  ('dom:science.history', 'obj:archaeology', 'world:history/10'),
  ('dom:science.history', 'obj:invention', 'world:history/10'),
  ('dom:science.history', 'obj:discovery', 'world:history/10');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.history', 1, -3300000, 'около 3,3 млн лет назад', 'Около 3,3 миллиона лет назад были изготовлены каменные орудия, найденные в Ломекви на территории современной Кении.', 'obj:stone_age', 'world:history/10 — Nature, Harmand и др., Lomekwi 3, 2015'),
  ('dom:science.history', 2, -10000, 'около 10 000 лет до н. э.', 'Около десяти тысяч лет до н. э. на Ближнем Востоке началось выращивание растений.', 'obj:stone_age', 'world:history/10 — Большая российская энциклопедия, статья «Земледелие»'),
  ('dom:science.history', 3, -3300, 'около 3300 года до н. э.', 'Около 3300 года до н. э. на Ближнем Востоке начался бронзовый век; в других регионах его датируют иначе.', 'obj:bronze_age', 'world:history/10 — Encyclopaedia Britannica, статья «Bronze Age»'),
  ('dom:science.history', 4, -3200, 'около 3200 года до н. э.', 'Около 3200 года до н. э. в Шумере появилась письменность — знаки на глиняных табличках.', 'obj:writing', 'world:history/10 — Большая российская энциклопедия, статья «Письменность»'),
  ('dom:science.history', 5, -3000, 'около 3000 года до н. э.', 'Около 3000 года до н. э. в южной Месопотамии существовали города и ранние государства.', 'obj:ancient_world', 'world:history/10 — Encyclopaedia Britannica, статья «Mesopotamia»'),
  ('dom:science.history', 6, -1200, 'около 1200 года до н. э.', 'Около 1200 года до н. э. на Ближнем Востоке начался железный век; в других регионах его датируют иначе.', 'obj:iron_age', 'world:history/10 — Encyclopaedia Britannica, статья «Iron Age»'),
  ('dom:science.history', 7, 476, '476', 'В 476 году Западная Римская империя прекратила существование, и в европейской истории с этой даты отсчитывают средние века.', 'obj:middle_ages', 'world:history/10 — Большая российская энциклопедия, статья «Средние века»'),
  ('dom:science.history', 8, 1492, '1492', 'В 1492 году Христофор Колумб достиг берегов Америки, и с великими географическими открытиями в исторической науке часто начинают новое время.', 'obj:modern_times', 'world:history/10 — Большая российская энциклопедия, статья «Новое время»'),
  ('dom:science.history', 9, 1712, '1712', 'В 1712 году Томас Ньюкомен построил паровую машину для откачки воды из шахт.', NULL, 'world:history/10 — Большая российская энциклопедия, статья «Паровая машина»'),
  ('dom:science.history', 10, 1760, 'около 1760 года', 'Около 1760 года в Англии началась промышленная революция: ручной труд на фабриках стал заменяться машинным.', 'obj:modern_times', 'world:history/10 — Большая российская энциклопедия, статья «Промышленная революция»'),
  ('dom:science.history', 11, 1914, '1914', 'В 1914 году началась Первая мировая война, которую иногда рассматривают как рубеж новейшего времени.', 'obj:contemporary', 'world:history/10 — Большая российская энциклопедия, статья «Первая мировая война»'),
  ('dom:science.history', 12, 1957, '1957', 'В 1957 году был запущен первый искусственный спутник Земли, и началось освоение космоса.', NULL, 'world:history/10 — Большая российская энциклопедия, статья «Космонавтика»');
