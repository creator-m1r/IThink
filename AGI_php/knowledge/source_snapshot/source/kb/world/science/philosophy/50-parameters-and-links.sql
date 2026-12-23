-- Философия, задача 50: параметры области и её связи с наукой и жизнью. Числа — традиционная дата появления
-- философии, число основных законов классической логики и фигур категорического силлогизма, год «Математических
-- начал натуральной философии», число принципов биоэтики. События показывают, как из философии выросли физика,
-- логика и научный метод, как логика вошла в математику, а этика — в медицину и инженерию. Новых понятий нет:
-- используются понятия задач 10 и 20, картины мира и ветвей физики, математики, медицины и инженерии.
-- Метка строк — world:philosophy/50. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Фалес», «Логика», «Силлогизм», «Ньютон, Исаак», «Биоэтика»,
-- «Этика», «Физика», «Медицина», «Инженерия»; учебник логики для средней школы; учебник обществознания для средней
-- школы; учебное пособие по биоэтике.

DELETE FROM rita_relation WHERE source = 'world:philosophy/50';
DELETE FROM rita_essence WHERE source = 'world:philosophy/50';
DELETE FROM rita_event WHERE source = 'world:philosophy/50';
DELETE FROM rita_causal WHERE source = 'world:philosophy/50';
DELETE FROM rita_measure WHERE source LIKE 'world:philosophy/50%';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:philosophy', 'has_part', 'obj:logic', NULL, 1, 'kb', 'world:philosophy/50', 'kb'),
  ('obj:philosophy', 'has_part', 'obj:ethics', NULL, 2, 'kb', 'world:philosophy/50', 'kb'),
  ('obj:philosophy', 'has_part', 'obj:aesthetics', NULL, 3, 'kb', 'world:philosophy/50', 'kb'),
  ('obj:logic', 'has_part', 'obj:inference', NULL, 1, 'kb', 'world:philosophy/50', 'kb'),
  ('obj:ethics', 'has_quality', 'obj:good', NULL, 1, 'kb', 'world:philosophy/50', 'kb'),
  ('obj:ethics', 'has_quality', 'obj:justice', NULL, 2, 'kb', 'world:philosophy/50', 'kb'),
  ('obj:ethics', 'has_quality', 'obj:responsibility', NULL, 3, 'kb', 'world:philosophy/50', 'kb'),
  ('obj:ethics', 'has_quality', 'obj:freedom_phil', NULL, 4, 'kb', 'world:philosophy/50', 'kb'),
  ('obj:philosophy', 'used_for', 'act:learn_new', NULL, 2, 'kb', 'world:philosophy/50', 'kb'),
  ('obj:ethics', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:philosophy/50', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:philosophy', 3, 'fact', 'fact', '', 'В античности философия охватывала почти все знания о мире, и постепенно из неё выделились отдельные науки.', 'world:philosophy/50'),
  ('obj:philosophy', 4, 'fact', 'fact', '', 'Логика, этика и эстетика оформились как разделы философии, а физика, химия и биология стали самостоятельными науками.', 'world:philosophy/50'),
  ('obj:physics', 2, 'fact', 'fact', '', 'Физика выросла из натурфилософии — учения о природе, которое объясняло мир размышлением и наблюдением.', 'world:philosophy/50'),
  ('obj:logic', 1, 'fact', 'fact', '', 'Логика оформилась как учение о правильном мышлении в трудах Аристотеля.', 'world:philosophy/50'),
  ('obj:mathematics', 2, 'fact', 'fact', '', 'Математика опирается на логику: из определений и исходных положений выводят доказательства.', 'world:philosophy/50'),
  ('obj:ethics', 3, 'fact', 'fact', '', 'Этические нормы применяют в медицине и технике, чтобы оценивать последствия решений для человека.', 'world:philosophy/50'),
  ('obj:medicine', 3, 'fact', 'fact', '', 'В медицине этика помогает учитывать достоинство человека и возможный вред от вмешательства.', 'world:philosophy/50'),
  ('obj:engineering', 3, 'fact', 'fact', '', 'В инженерии этика помогает учитывать безопасность людей и последствия техники для общества.', 'world:philosophy/50');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:phil_natural_philosophy_forms', 'obj:philosophy', 'sg', 'формироваться/сформироваться', '', 0, NULL, 'world:philosophy/50'),
  ('ev:phil_physics_appears', 'obj:physics', 'sg', 'появляться/появиться', '', 0, NULL, 'world:philosophy/50'),
  ('ev:phil_logic_forms', 'obj:logic', 'sg', 'формироваться/сформироваться', '', 0, NULL, 'world:philosophy/50'),
  ('ev:phil_logic_helps_math', 'obj:logic', 'sg', 'помогать', 'математика:dat_sg', 0, NULL, 'world:philosophy/50'),
  ('ev:phil_math_proves', 'obj:mathematics', 'sg', 'доказывать/доказать', 'утверждение:acc_sg', 0, NULL, 'world:philosophy/50'),
  ('ev:phil_science_relies_on_experience', 'obj:science', 'sg', 'опираться', 'на опыт:acc_sg', 0, NULL, 'world:philosophy/50'),
  ('ev:phil_science_checks_hypothesis', 'obj:science', 'sg', 'проверять/проверить', 'гипотеза:acc_sg', 0, NULL, 'world:philosophy/50'),
  ('ev:phil_knowledge_grows', 'obj:knowledge', 'sg', 'расти', '', 0, NULL, 'world:philosophy/50'),
  ('ev:phil_truth_sought', 'obj:human', 'sg', 'искать/найти', 'истина:acc_sg', 0, NULL, 'world:philosophy/50'),
  ('ev:phil_ethics_helps_medicine', 'obj:ethics', 'sg', 'помогать', 'медицина:dat_sg', 0, NULL, 'world:philosophy/50'),
  ('ev:phil_engineering_relies_on_ethics', 'obj:engineering', 'sg', 'опираться', 'на этика:acc_sg', 0, NULL, 'world:philosophy/50'),
  ('ev:phil_ethics_protects_human', 'obj:ethics', 'sg', 'защищать/защитить', 'человек:acc_sg', 0, NULL, 'world:philosophy/50'),
  ('ev:phil_engineering_creates_machine', 'obj:engineering', 'sg', 'строить/построить', 'машина:acc_sg', 0, NULL, 'world:philosophy/50'),
  ('ev:phil_machine_serves_human', 'obj:machine', 'sg', 'помогать', 'человек:dat_sg', 0, NULL, 'world:philosophy/50');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:phil_natural_philosophy_forms', 'ev:phil_physics_appears', 1, 'world:philosophy/50'),
  ('ev:phil_natural_philosophy_forms', 'ev:phil_logic_forms', 2, 'world:philosophy/50'),
  ('ev:phil_logic_forms', 'ev:phil_logic_helps_math', 1, 'world:philosophy/50'),
  ('ev:phil_logic_helps_math', 'ev:phil_math_proves', 1, 'world:philosophy/50'),
  ('ev:phil_physics_appears', 'ev:phil_science_relies_on_experience', 1, 'world:philosophy/50'),
  ('ev:phil_science_relies_on_experience', 'ev:phil_science_checks_hypothesis', 1, 'world:philosophy/50'),
  ('ev:phil_math_proves', 'ev:phil_knowledge_grows', 1, 'world:philosophy/50'),
  ('ev:phil_science_checks_hypothesis', 'ev:phil_knowledge_grows', 2, 'world:philosophy/50'),
  ('ev:phil_natural_philosophy_forms', 'ev:phil_truth_sought', 3, 'world:philosophy/50'),
  ('ev:phil_truth_sought', 'ev:phil_knowledge_grows', 3, 'world:philosophy/50'),
  ('ev:phil_natural_philosophy_forms', 'ev:phil_ethics_helps_medicine', 4, 'world:philosophy/50'),
  ('ev:phil_natural_philosophy_forms', 'ev:phil_engineering_relies_on_ethics', 5, 'world:philosophy/50'),
  ('ev:phil_ethics_helps_medicine', 'ev:phil_ethics_protects_human', 1, 'world:philosophy/50'),
  ('ev:phil_engineering_relies_on_ethics', 'ev:phil_engineering_creates_machine', 1, 'world:philosophy/50'),
  ('ev:phil_engineering_creates_machine', 'ev:phil_machine_serves_human', 1, 'world:philosophy/50');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:philosophy', 'origin_year', 'год появления философии', -585, 1, 'год', 'традиционная дата связывается с деятельностью Фалеса Милетского; дата приблизительная', 'kb', 'world:philosophy/50 — Большая российская энциклопедия, статья «Фалес»'),
  ('obj:logic', 'basic_law_count', 'число основных законов классической логики', 3, 1, 'шт', 'закон тождества, закон непротиворечия и закон исключённого третьего; иногда добавляют закон достаточного основания', 'kb', 'world:philosophy/50 — учебник логики для средней школы, раздел об основных законах мышления'),
  ('obj:inference', 'syllogism_figure_count', 'число фигур категорического силлогизма', 4, 1, 'шт', 'фигуры различаются положением среднего термина в посылках', 'kb', 'world:philosophy/50 — учебник логики для средней школы, раздел о силлогизме'),
  ('obj:physics', 'classical_mechanics_year', 'год выхода «Математических начал натуральной философии»', 1687, 1, 'год', 'труд Исаака Ньютона, в котором изложены законы движения и всемирного тяготения', 'kb', 'world:philosophy/50 — Большая российская энциклопедия, статья «Ньютон, Исаак»'),
  ('obj:medicine', 'bioethics_principle_count', 'число принципов биоэтики', 4, 1, 'шт', 'уважение самостоятельности человека, благодеяние, непричинение вреда и справедливость — принятое в современной биоэтике деление', 'kb', 'world:philosophy/50 — учебное пособие по биоэтике, раздел о четырёх принципах (подход Т. Бошама и Дж. Чилдресса)');
