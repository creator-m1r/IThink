-- Зоология: группы и сообщества животных, их поведение и связи, а также продолжение истории зоологии после 1973 года
-- (source = 'world:zoology/90'). Метка строк — world:zoology/90.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия (статьи о колониях, косяках, выводках, отарах, территории животных,
-- социобиологии, когнитивной этологии, гидротермальных источниках, зеркальных нейронах, овце Долли, ДНК-баркодинге,
-- геноме шимпанзе, северном белом носороге), Encyclopaedia Britannica, материалы IPBES и Конвенции о биологическом
-- разнообразии.

DELETE FROM rita_concept WHERE source = 'world:zoology/90';
DELETE FROM rita_relation WHERE source = 'world:zoology/90';
DELETE FROM rita_essence WHERE source = 'world:zoology/90';
DELETE FROM rita_domain_member WHERE source = 'world:zoology/90';
DELETE FROM rita_event WHERE source = 'world:zoology/90';
DELETE FROM rita_causal WHERE source = 'world:zoology/90';
DELETE FROM rita_history WHERE source LIKE 'world:zoology/90%';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:colony', 'object', 'колония', '', '', 'f', 'kb', 'world:zoology/90', 'kb', NULL),
  ('obj:fish_school', 'object', 'косяк', '', '', 'm', 'kb', 'world:zoology/90', 'kb', NULL),
  ('obj:brood', 'object', 'выводок', '', '', 'm', 'kb', 'world:zoology/90', 'kb', NULL),
  ('obj:flock_sheep', 'object', 'отара', '', '', 'f', 'kb', 'world:zoology/90', 'kb', NULL),
  ('obj:territory', 'object', 'территория', '', '', 'f', 'kb', 'world:zoology/90', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:colony', 'is_a', 'obj:nat_community', NULL, 1, 'kb', 'world:zoology/90', 'kb'),
  ('obj:fish_school', 'is_a', 'obj:nat_community', NULL, 1, 'kb', 'world:zoology/90', 'kb'),
  ('obj:brood', 'is_a', 'obj:nat_community', NULL, 1, 'kb', 'world:zoology/90', 'kb'),
  ('obj:flock_sheep', 'is_a', 'obj:herd', NULL, 1, 'kb', 'world:zoology/90', 'kb'),
  ('obj:territory', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:zoology/90', 'kb'),
  ('obj:fish_school', 'lives_in', 'obj:water', NULL, 1, 'kb', 'world:zoology/90', 'kb'),
  ('obj:brood', 'has_part', 'obj:young', NULL, 1, 'kb', 'world:zoology/90', 'kb'),
  ('obj:flock_sheep', 'has_part', 'obj:sheep', NULL, 1, 'kb', 'world:zoology/90', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:colony', 1, 'essential', 'is_a', 'obj:nat_community', 'колония — группа животных одного вида, которые живут вместе на общей территории и часто устраивают общие гнёзда или постройки', 'world:zoology/90 — Большая российская энциклопедия, статья «Колония (биологическая)»'),
  ('obj:colony', 2, 'fact', 'fact', '', 'Колонии образуют многие птицы, морские котики и общественные насекомые.', 'world:zoology/90 — учебник биологии, раздел о животных'),

  ('obj:fish_school', 1, 'essential', 'is_a', 'obj:nat_community', 'косяк — группа рыб одного вида, которые плывут вместе в одном направлении', 'world:zoology/90 — Большая российская энциклопедия, статья «Косяк рыб»'),
  ('obj:fish_school', 2, 'fact', 'fact', '', 'Косяками плывут многие рыбы, например сельдь, треска и ставрида.', 'world:zoology/90 — учебник биологии, раздел о рыбах'),

  ('obj:brood', 1, 'essential', 'is_a', 'obj:nat_community', 'выводок — группа детёнышей одной матери, которые держатся вместе и находятся при ней', 'world:zoology/90 — Большая российская энциклопедия, статья «Выводок»'),
  ('obj:brood', 2, 'fact', 'fact', '', 'Выводок обычно держится с матерью, пока детёныши не подрастут и не станут самостоятельными.', 'world:zoology/90 — учебник биологии, раздел о млекопитающих'),

  ('obj:flock_sheep', 1, 'essential', 'is_a', 'obj:herd', 'отара — стадо овец, которое пасут вместе', 'world:zoology/90 — Большая российская энциклопедия, статья «Отара»'),
  ('obj:flock_sheep', 2, 'fact', 'fact', '', 'Отару составляют овцы, которых пасут на пастбище под присмотром чабана.', 'world:zoology/90 — учебник биологии, раздел о млекопитающих'),

  ('obj:territory', 1, 'essential', 'is_a', 'obj:place', 'территория — участок местности, который животное или группа животных занимает и защищает от соперников', 'world:zoology/90 — Большая российская энциклопедия, статья «Территория (у животных)»'),
  ('obj:territory', 2, 'fact', 'fact', '', 'Животное метит территорию запахом и защищает её от соперников своего вида.', 'world:zoology/90 — учебник биологии, раздел о поведении животных');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:fish_form_school', 'obj:fish', 'pl', 'собираться/собраться', 'в косяк:acc_sg', 0, NULL, 'world:zoology/90'),
  ('ev:school_swims_together', 'obj:fish_school', 'sg', 'плыть', 'вместе', 0, NULL, 'world:zoology/90'),
  ('ev:school_finds_food', 'obj:fish_school', 'sg', 'находить/найти', 'корм:acc_sg', 0, NULL, 'world:zoology/90'),
  ('ev:birds_form_flock', 'obj:bird', 'pl', 'собираться/собраться', 'вместе', 0, NULL, 'world:zoology/90'),
  ('ev:wolf_pack_hunts', 'obj:pack', 'sg', 'охотиться', '', 0, NULL, 'world:zoology/90'),
  ('ev:pack_gets_food', 'obj:pack', 'sg', 'получать/получить', 'корм:acc_sg', 0, NULL, 'world:zoology/90'),
  ('ev:pack_feeds_young', 'obj:pack', 'sg', 'кормить/накормить', 'детёныш:acc_pl', 0, NULL, 'world:zoology/90'),
  ('ev:herd_moves_together', 'obj:herd', 'sg', 'двигаться', 'вместе', 0, NULL, 'world:zoology/90'),
  ('ev:herd_finds_grass', 'obj:herd', 'sg', 'находить/найти', 'трава:acc_sg', 0, NULL, 'world:zoology/90'),
  ('ev:colony_nests', 'obj:colony', 'sg', 'гнездиться', '', 0, NULL, 'world:zoology/90'),
  ('ev:colony_raises_chicks', 'obj:colony', 'sg', 'выращивать/вырастить', 'птенец:acc_pl', 0, NULL, 'world:zoology/90'),
  ('ev:animal_marks_territory', 'obj:animal', 'sg', 'метить/пометить', 'территория:acc_sg', 0, NULL, 'world:zoology/90'),
  ('ev:animal_defends_territory', 'obj:animal', 'sg', 'защищать/защитить', 'территория:acc_sg', 0, NULL, 'world:zoology/90'),
  ('ev:animal_drives_off_rival', 'obj:animal', 'sg', 'прогонять/прогнать', 'соперник:acc_sg', 0, NULL, 'world:zoology/90'),
  ('ev:migration_begins', 'obj:migration', 'sg', 'начинаться/начаться', '', 0, NULL, 'world:zoology/90'),
  ('ev:hibernation_begins', 'obj:hibernation', 'sg', 'начинаться/начаться', '', 0, NULL, 'world:zoology/90'),
  ('ev:molt_begins', 'obj:molt', 'sg', 'начинаться/начаться', '', 0, NULL, 'world:zoology/90'),
  ('ev:animal_changes_coat', 'obj:animal', 'sg', 'менять/сменить', 'шерсть:acc_sg', 0, NULL, 'world:zoology/90'),
  ('ev:hunting_feeds_predator', 'obj:hunting', 'sg', 'давать/дать', 'корм:acc_sg', 0, NULL, 'world:zoology/90'),
  ('ev:predator_survives', 'obj:predator', 'sg', 'выживать/выжить', 'зимой', 0, NULL, 'world:zoology/90');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:fish_form_school', 'ev:school_swims_together', 1, 'world:zoology/90'),
  ('ev:school_swims_together', 'ev:school_finds_food', 1, 'world:zoology/90'),
  ('ev:autumn_comes', 'ev:birds_form_flock', 9, 'world:zoology/90'),
  ('ev:birds_form_flock', 'ev:flock_flies_south', 4, 'world:zoology/90'),
  ('ev:wolf_pack_hunts', 'ev:pack_gets_food', 1, 'world:zoology/90'),
  ('ev:pack_gets_food', 'ev:pack_feeds_young', 1, 'world:zoology/90'),
  ('ev:herd_moves_together', 'ev:herd_finds_grass', 1, 'world:zoology/90'),
  ('ev:spring_comes', 'ev:colony_nests', 12, 'world:zoology/90'),
  ('ev:colony_nests', 'ev:colony_raises_chicks', 1, 'world:zoology/90'),
  ('ev:spring_comes', 'ev:animal_marks_territory', 13, 'world:zoology/90'),
  ('ev:animal_marks_territory', 'ev:animal_defends_territory', 1, 'world:zoology/90'),
  ('ev:animal_defends_territory', 'ev:animal_drives_off_rival', 1, 'world:zoology/90'),
  ('ev:autumn_comes', 'ev:migration_begins', 14, 'world:zoology/90'),
  ('ev:migration_begins', 'ev:birds_fly_south', 4, 'world:zoology/90'),
  ('ev:winter_comes', 'ev:hibernation_begins', 15, 'world:zoology/90'),
  ('ev:hibernation_begins', 'ev:bear_sleeps_winter', 5, 'world:zoology/90'),
  ('ev:spring_comes', 'ev:molt_begins', 6, 'world:zoology/90'),
  ('ev:molt_begins', 'ev:animal_changes_coat', 1, 'world:zoology/90'),
  ('ev:wolf_hunts', 'ev:hunting_feeds_predator', 2, 'world:zoology/90'),
  ('ev:hunting_feeds_predator', 'ev:predator_survives', 1, 'world:zoology/90');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.biology.zoology', 16, 1975, '1975', 'В 1975 году Эдвард Уилсон издал книгу «Социобиология», в которой объяснял общественное поведение животных с точки зрения эволюции.', 'obj:zoology', 'world:zoology/90 — Encyclopaedia Britannica, статья «Sociobiology»'),
  ('dom:science.biology.zoology', 17, 1976, '1976', 'В 1976 году Дональд Гриффин опубликовал книгу «Вопрос о сознании животных», с которой началось изучение мышления и сознания животных.', 'obj:zoology', 'world:zoology/90 — Encyclopaedia Britannica, статья «Donald Griffin»'),
  ('dom:science.biology.zoology', 18, 1977, '1977', 'В 1977 году у Галапагосского рифта на дне Тихого океана обнаружили гидротермальные источники с сообществами неизвестных ранее животных.', 'obj:animal', 'world:zoology/90 — Encyclopaedia Britannica, статья «Hydrothermal vent»'),
  ('dom:science.biology.zoology', 19, 1992, '1992', 'В 1992 году итальянские исследователи описали у обезьян зеркальные нейроны, которые возбуждаются и при собственном действии, и при наблюдении за чужим.', 'obj:mammal', 'world:zoology/90 — Encyclopaedia Britannica, статья «Mirror neuron»'),
  ('dom:science.biology.zoology', 20, 1996, '1996', 'В 1996 году родилась овца Долли — первое млекопитающее, полученное клонированием из клетки взрослого животного.', 'obj:sheep', 'world:zoology/90 — Encyclopaedia Britannica, статья «Dolly»'),
  ('dom:science.biology.zoology', 21, 2003, '2003', 'В 2003 году Пол Хеберт с сотрудниками предложил ДНК-баркодинг — опознание видов животных по короткому участку их ДНК.', 'obj:species', 'world:zoology/90 — Encyclopaedia Britannica, статья «DNA barcoding»'),
  ('dom:science.biology.zoology', 22, 2005, '2005', 'В 2005 году международный коллектив учёных опубликовал последовательность генома шимпанзе и сравнил её с геномом человека.', 'obj:mammal', 'world:zoology/90 — Nature, Chimpanzee Sequencing and Analysis Consortium, 2005'),
  ('dom:science.biology.zoology', 23, 2018, '2018', 'В 2018 году умер Судан — последний самец северного белого носорога, и этот вид оказался на грани полного исчезновения.', 'obj:wild_animal', 'world:zoology/90 — Encyclopaedia Britannica, статья «Northern white rhinoceros»'),
  ('dom:science.biology.zoology', 24, 2019, '2019', 'В 2019 году Межправительственная научно-политическая платформа по биоразнообразию и экосистемным услугам опубликовала глобальную оценку состояния природы и животного мира.', 'obj:wild_animal', 'world:zoology/90 — IPBES, Global Assessment Report on Biodiversity and Ecosystem Services, 2019'),
  ('dom:science.biology.zoology', 25, 2022, '2022', 'В 2022 году в Куньмине и Монреале приняли глобальную рамочную программу по сохранению биоразнообразия до 2030 года.', 'obj:wild_animal', 'world:zoology/90 — Convention on Biological Diversity, Kunming-Montreal Global Biodiversity Framework, 2022');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.zoology', 'obj:pack', 'world:zoology/90'),
  ('dom:science.biology.zoology', 'obj:herd', 'world:zoology/90'),
  ('dom:science.biology.zoology', 'obj:swarm', 'world:zoology/90'),
  ('dom:science.biology.zoology', 'obj:migration', 'world:zoology/90'),
  ('dom:science.biology.zoology', 'obj:hibernation', 'world:zoology/90'),
  ('dom:science.biology.zoology', 'obj:molt', 'world:zoology/90'),
  ('dom:science.biology.zoology', 'obj:camouflage', 'world:zoology/90'),
  ('dom:science.biology.zoology', 'obj:hunting', 'world:zoology/90'),
  ('dom:science.biology.zoology', 'obj:colony', 'world:zoology/90'),
  ('dom:science.biology.zoology', 'obj:fish_school', 'world:zoology/90'),
  ('dom:science.biology.zoology', 'obj:brood', 'world:zoology/90'),
  ('dom:science.biology.zoology', 'obj:flock_sheep', 'world:zoology/90'),
  ('dom:science.biology.zoology', 'obj:territory', 'world:zoology/90');
