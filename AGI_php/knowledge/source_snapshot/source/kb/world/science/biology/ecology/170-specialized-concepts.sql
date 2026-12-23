-- Экология, раунд 23, задача 2: специализированные понятия о популяциях,
-- взаимодействиях видов, функциях экосистем и методах исследования.
-- Метка строк — source = 'world:ecology/170'.
-- Источники: Большая российская энциклопедия; учебник биологии для 9 класса;
-- Encyclopaedia Britannica, статьи «Metapopulation» и «Ecological trap».

DELETE FROM rita_concept WHERE source = 'world:ecology/170';
DELETE FROM rita_relation WHERE source = 'world:ecology/170';
DELETE FROM rita_essence WHERE source = 'world:ecology/170';
DELETE FROM rita_domain_member WHERE source = 'world:ecology/170';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:ecosystem_engineering', 'object', 'инженерия', 'экосистемный', '', 'f', 'kb', 'world:ecology/170', 'kb', NULL),
  ('obj:umbrella_species', 'object', 'вид', 'зонтичный', '', 'm', 'kb', 'world:ecology/170', 'kb', NULL),
  ('obj:flagship_species', 'object', 'вид', 'флаговый', '', 'm', 'kb', 'world:ecology/170', 'kb', NULL),
  ('obj:ecological_trap', 'object', 'ловушка', 'экологический', '', 'f', 'kb', 'world:ecology/170', 'kb', NULL),
  ('obj:source_sink_dynamics', 'object', 'динамика', 'источниково-стоковый', '', 'f', 'kb', 'world:ecology/170', 'kb', NULL),
  ('obj:metapopulation', 'object', 'совокупность', '', 'популяция:gen_pl', 'f', 'kb', 'world:ecology/170', 'kb', NULL),
  ('obj:minimum_viable_population', 'object', 'численность', 'минимальный жизнеспособный', '', 'f', 'kb', 'world:ecology/170', 'kb', NULL),
  ('obj:allee_effect', 'object', 'эффект', '', 'Аллее:gen_sg', 'm', 'kb', 'world:ecology/170', 'kb', NULL),
  ('obj:ecological_release', 'object', 'высвобождение', 'экологический', '', 'n', 'kb', 'world:ecology/170', 'kb', NULL),
  ('obj:priority_effect', 'object', 'эффект', 'приоритетный', '', 'm', 'kb', 'world:ecology/170', 'kb', NULL),
  ('obj:phenotypic_plasticity', 'object', 'пластичность', 'фенотипический', '', 'f', 'kb', 'world:ecology/170', 'kb', NULL),
  ('obj:genetic_diversity', 'object', 'разнообразие', 'генетический', '', 'n', 'kb', 'world:ecology/170', 'kb', NULL),
  ('obj:ecosystem_function', 'object', 'функция', 'экосистемный', '', 'f', 'kb', 'world:ecology/170', 'kb', NULL),
  ('obj:landscape_ecology', 'object', 'экология', 'ландшафтный', '', 'f', 'kb', 'world:ecology/170', 'kb', NULL),
  ('obj:restoration_ecology', 'object', 'экология', 'восстановительный', '', 'f', 'kb', 'world:ecology/170', 'kb', NULL),
  ('obj:population_viability_analysis', 'object', 'жизнеспособность', '', 'популяция:gen_sg', 'f', 'kb', 'world:ecology/170', 'kb', NULL),
  ('obj:ecological_stoichiometry', 'object', 'стехиометрия', 'экологический', '', 'f', 'kb', 'world:ecology/170', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:ecosystem_engineering', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:ecology/170', 'kb'),
  ('obj:umbrella_species', 'is_a', 'obj:species', NULL, 1, 'kb', 'world:ecology/170', 'kb'),
  ('obj:flagship_species', 'is_a', 'obj:species', NULL, 1, 'kb', 'world:ecology/170', 'kb'),
  ('obj:ecological_trap', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/170', 'kb'),
  ('obj:source_sink_dynamics', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:ecology/170', 'kb'),
  ('obj:metapopulation', 'is_a', 'obj:ecological_population', NULL, 1, 'kb', 'world:ecology/170', 'kb'),
  ('obj:minimum_viable_population', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/170', 'kb'),
  ('obj:allee_effect', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:ecology/170', 'kb'),
  ('obj:ecological_release', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:ecology/170', 'kb'),
  ('obj:priority_effect', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:ecology/170', 'kb'),
  ('obj:phenotypic_plasticity', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/170', 'kb'),
  ('obj:genetic_diversity', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/170', 'kb'),
  ('obj:ecosystem_function', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/170', 'kb'),
  ('obj:landscape_ecology', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:ecology/170', 'kb'),
  ('obj:restoration_ecology', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:ecology/170', 'kb'),
  ('obj:population_viability_analysis', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:ecology/170', 'kb'),
  ('obj:ecological_stoichiometry', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:ecology/170', 'kb'),
  ('obj:umbrella_species', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:ecology/170', 'kb'),
  ('obj:flagship_species', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:ecology/170', 'kb'),
  ('obj:ecosystem_engineering', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:ecology/170', 'kb'),
  ('obj:landscape_ecology', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:ecology/170', 'kb'),
  ('obj:restoration_ecology', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:ecology/170', 'kb'),
  ('obj:population_viability_analysis', 'used_for', 'act:learn_new', NULL, 1, 'kb', 'world:ecology/170', 'kb'),
  ('obj:ecosystem_function', 'part_of', 'obj:ecosystem', NULL, 1, 'kb', 'world:ecology/170', 'kb'),
  ('obj:genetic_diversity', 'has_quality', 'obj:biodiversity', NULL, 1, 'kb', 'world:ecology/170', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:ecosystem_engineering', 1, 'essential', 'is_a', 'obj:activity', 'экосистемная инженерия — изменение организмами физических условий среды, влияющее на структуру экосистемы', 'world:ecology/170'),
  ('obj:umbrella_species', 1, 'essential', 'is_a', 'obj:species', 'зонтичный вид — вид, охрана которого помогает сохранять многих других организмов и их местообитания', 'world:ecology/170'),
  ('obj:flagship_species', 1, 'essential', 'is_a', 'obj:species', 'флаговый вид — заметный вид, выбранный для привлечения внимания к охране природы', 'world:ecology/170'),
  ('obj:ecological_trap', 1, 'essential', 'is_a', 'obj:feature', 'экологическая ловушка — место или условие, которое привлекает организм, но снижает его выживание или размножение', 'world:ecology/170'),
  ('obj:source_sink_dynamics', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'источниково-стоковая динамика — изменение численности популяции, связанное с участками, где рождение превышает смертность, и участками, где смертность выше рождения', 'world:ecology/170'),
  ('obj:metapopulation', 1, 'essential', 'is_a', 'obj:ecological_population', 'совокупность популяций — совокупность пространственно разделённых популяций одного вида, связанных перемещением особей', 'world:ecology/170'),
  ('obj:minimum_viable_population', 1, 'essential', 'is_a', 'obj:feature', 'минимальная жизнеспособная численность — наименьшая численность популяции, при которой она с заданной вероятностью сохраняется в указанное время', 'world:ecology/170'),
  ('obj:allee_effect', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'эффект Аллее — снижение выживания или размножения при слишком малой плотности популяции', 'world:ecology/170'),
  ('obj:ecological_release', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'экологическое высвобождение — расширение использования ресурсов видом после ослабления конкуренции или хищничества', 'world:ecology/170'),
  ('obj:priority_effect', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'приоритетный эффект — влияние порядка заселения на состав и свойства формирующегося сообщества', 'world:ecology/170'),
  ('obj:phenotypic_plasticity', 1, 'essential', 'is_a', 'obj:feature', 'фенотипическая пластичность — способность одного генотипа формировать разные признаки в разных условиях среды', 'world:ecology/170'),
  ('obj:genetic_diversity', 1, 'essential', 'is_a', 'obj:feature', 'генетическое разнообразие — различия наследственного материала между особями и популяциями вида', 'world:ecology/170'),
  ('obj:ecosystem_function', 1, 'essential', 'is_a', 'obj:feature', 'экосистемная функция — процесс экосистемы, связанный с потоками энергии и круговоротами веществ', 'world:ecology/170'),
  ('obj:landscape_ecology', 1, 'essential', 'is_a', 'obj:science', 'ландшафтная экология — наука о пространственной структуре ландшафтов и её влиянии на живые системы', 'world:ecology/170'),
  ('obj:restoration_ecology', 1, 'essential', 'is_a', 'obj:science', 'восстановительная экология — научная область о восстановлении нарушенных экосистем и их функций', 'world:ecology/170'),
  ('obj:population_viability_analysis', 1, 'essential', 'is_a', 'obj:activity', 'жизнеспособность популяции — оценка вероятности сохранения популяции по её численности, динамике и угрозам', 'world:ecology/170'),
  ('obj:ecological_stoichiometry', 1, 'essential', 'is_a', 'obj:science', 'экологическая стехиометрия — наука о соотношениях химических элементов в организмах, ресурсах и экосистемах', 'world:ecology/170');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.ecology', 'obj:ecosystem_engineering', 'world:ecology/170'),
  ('dom:science.biology.ecology', 'obj:umbrella_species', 'world:ecology/170'),
  ('dom:science.biology.ecology', 'obj:flagship_species', 'world:ecology/170'),
  ('dom:science.biology.ecology', 'obj:ecological_trap', 'world:ecology/170'),
  ('dom:science.biology.ecology', 'obj:source_sink_dynamics', 'world:ecology/170'),
  ('dom:science.biology.ecology', 'obj:metapopulation', 'world:ecology/170'),
  ('dom:science.biology.ecology', 'obj:minimum_viable_population', 'world:ecology/170'),
  ('dom:science.biology.ecology', 'obj:allee_effect', 'world:ecology/170'),
  ('dom:science.biology.ecology', 'obj:ecological_release', 'world:ecology/170'),
  ('dom:science.biology.ecology', 'obj:priority_effect', 'world:ecology/170'),
  ('dom:science.biology.ecology', 'obj:phenotypic_plasticity', 'world:ecology/170'),
  ('dom:science.biology.ecology', 'obj:genetic_diversity', 'world:ecology/170'),
  ('dom:science.biology.ecology', 'obj:ecosystem_function', 'world:ecology/170'),
  ('dom:science.biology.ecology', 'obj:landscape_ecology', 'world:ecology/170'),
  ('dom:science.biology.ecology', 'obj:restoration_ecology', 'world:ecology/170'),
  ('dom:science.biology.ecology', 'obj:population_viability_analysis', 'world:ecology/170'),
  ('dom:science.biology.ecology', 'obj:ecological_stoichiometry', 'world:ecology/170');
