-- История: технологические перевороты как цепь общественных процессов.
-- Качественные процессы, стадии и причинные связи; численные правила не заданы.
-- Метка строк: world:dynamics/dk3hist/30.

DELETE FROM rita_process WHERE source = 'world:dynamics/dk3hist/30';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3hist/30';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3hist/30';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3hist/30';
DELETE FROM rita_concept WHERE source = 'world:dynamics/dk3hist/30';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk3hist/30';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dk3hist/30';
DELETE FROM rita_domain_member WHERE source = 'world:dynamics/dk3hist/30';

DELETE FROM rita_process_role WHERE process IN (
  'proc:neolithic_revolution', 'proc:neolithic_revolution_emergence', 'proc:neolithic_revolution_spread',
  'proc:writing_invention', 'proc:writing_invention_emergence', 'proc:writing_invention_spread',
  'proc:printing_revolution', 'proc:printing_revolution_emergence', 'proc:printing_revolution_spread',
  'proc:industrial_revolution', 'proc:industrial_revolution_emergence', 'proc:industrial_revolution_spread',
  'proc:electrification', 'proc:electrification_emergence', 'proc:electrification_spread',
  'proc:digital_revolution', 'proc:digital_revolution_emergence', 'proc:digital_revolution_spread'
);
DELETE FROM rita_process_verb WHERE process IN (
  'proc:neolithic_revolution', 'proc:writing_invention', 'proc:printing_revolution',
  'proc:industrial_revolution', 'proc:electrification', 'proc:digital_revolution'
);

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:digital_revolution', 'object', 'революция', 'цифровой', '', 'f', 'kb', 'world:dynamics/dk3hist/30', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:digital_revolution', 'is_a', 'obj:era', NULL, 1, 'kb', 'world:dynamics/dk3hist/30', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:digital_revolution', 1, 'essential', 'is_a', 'obj:era', 'цифровая революция — преобразование производства, связи и распространения информации на основе цифровых вычислений и сетей', 'world:dynamics/dk3hist/30 — Encyclopaedia Britannica, статьи «Digital technology» и «Information age»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.history', 'obj:digital_revolution', 'world:dynamics/dk3hist/30');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:neolithic_revolution', 'неолитическая революция', 'social', 'люди переходят от преимущественно присваивающего хозяйства к земледелию и связанным с ним оседлым формам жизни', 'world:dynamics/dk3hist/30'),
  ('proc:neolithic_revolution_emergence', 'возникновение неолитической революции', 'social', 'освоение выращивания растений и одомашнивания животных создаёт производящее хозяйство', 'world:dynamics/dk3hist/30'),
  ('proc:neolithic_revolution_spread', 'распространение неолитической революции', 'social', 'земледелие и оседлость распространяются между обществами в разных регионах', 'world:dynamics/dk3hist/30'),
  ('proc:writing_invention', 'возникновение письменности', 'social', 'общество создаёт систему знаков для записи речи, учёта и сохранения сведений', 'world:dynamics/dk3hist/30'),
  ('proc:writing_invention_emergence', 'возникновение письма', 'social', 'знаки начинают использоваться для устойчивой записи речи и сведений', 'world:dynamics/dk3hist/30'),
  ('proc:writing_invention_spread', 'распространение письменности', 'social', 'письменные системы осваиваются учреждениями и обществами как средство памяти и управления', 'world:dynamics/dk3hist/30'),
  ('proc:printing_revolution', 'революция книгопечатания', 'social', 'многократное воспроизведение текстов печатью расширяет доступ к записанным знаниям', 'world:dynamics/dk3hist/30'),
  ('proc:printing_revolution_emergence', 'возникновение книгопечатания', 'social', 'печатная технология соединяет наборный текст, форму и повторяемое изготовление изданий', 'world:dynamics/dk3hist/30'),
  ('proc:printing_revolution_spread', 'распространение книгопечатания', 'social', 'печатные издания распространяются шире рукописных копий и поддерживают обучение', 'world:dynamics/dk3hist/30'),
  ('proc:industrial_revolution', 'промышленная революция', 'social', 'производство переходит от преимущественно ручного труда к машинному и фабричному', 'world:dynamics/dk3hist/30'),
  ('proc:industrial_revolution_emergence', 'возникновение промышленной революции', 'social', 'машины, источники энергии и организация фабрики соединяются в новом производственном укладе', 'world:dynamics/dk3hist/30'),
  ('proc:industrial_revolution_spread', 'распространение промышленной революции', 'social', 'машинное производство, фабричный труд и транспорт распространяются между регионами', 'world:dynamics/dk3hist/30'),
  ('proc:electrification', 'электрификация', 'social', 'электричество внедряется в производство, быт, освещение, связь и транспорт', 'world:dynamics/dk3hist/30'),
  ('proc:electrification_emergence', 'возникновение электрификации', 'social', 'генерация, передача и использование электрической энергии образуют техническую систему', 'world:dynamics/dk3hist/30'),
  ('proc:electrification_spread', 'распространение электрификации', 'social', 'электрические сети и устройства входят в разные области общественной жизни', 'world:dynamics/dk3hist/30'),
  ('proc:digital_revolution', 'цифровая революция', 'social', 'цифровые вычисления и сети преобразуют производство, связь, хранение и обработку информации', 'world:dynamics/dk3hist/30'),
  ('proc:digital_revolution_emergence', 'возникновение цифровой революции', 'social', 'вычислительные устройства начинают представлять и обрабатывать сведения в цифровой форме', 'world:dynamics/dk3hist/30'),
  ('proc:digital_revolution_spread', 'распространение цифровой революции', 'social', 'цифровые устройства и сети соединяют процессы производства, связи и доступа к сведениям', 'world:dynamics/dk3hist/30');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:neolithic_revolution', 'agent', 'obj:society', 'общество'), ('proc:neolithic_revolution', 'object', 'obj:agriculture', 'земледелие'), ('proc:neolithic_revolution', 'medium', 'obj:settlement', 'оседлое поселение'),
  ('proc:neolithic_revolution_emergence', 'agent', 'obj:human', 'люди'), ('proc:neolithic_revolution_emergence', 'object', 'obj:agriculture', 'земледелие'),
  ('proc:neolithic_revolution_spread', 'agent', 'obj:society', 'общество'), ('proc:neolithic_revolution_spread', 'object', 'obj:agriculture', 'земледелие'),
  ('proc:writing_invention', 'agent', 'obj:society', 'общество'), ('proc:writing_invention', 'object', 'obj:writing', 'письменность'), ('proc:writing_invention', 'medium', 'obj:information', 'сведения'),
  ('proc:writing_invention_emergence', 'agent', 'obj:human', 'люди'), ('proc:writing_invention_emergence', 'object', 'obj:writing', 'письменность'),
  ('proc:writing_invention_spread', 'agent', 'obj:society', 'общество'), ('proc:writing_invention_spread', 'object', 'obj:writing', 'письменность'),
  ('proc:printing_revolution', 'agent', 'obj:society', 'общество'), ('proc:printing_revolution', 'object', 'obj:printing', 'книгопечатание'), ('proc:printing_revolution', 'medium', 'obj:book', 'книга'),
  ('proc:printing_revolution_emergence', 'agent', 'obj:human', 'люди'), ('proc:printing_revolution_emergence', 'object', 'obj:printing', 'книгопечатание'),
  ('proc:printing_revolution_spread', 'agent', 'obj:society', 'общество'), ('proc:printing_revolution_spread', 'object', 'obj:book', 'книга'),
  ('proc:industrial_revolution', 'agent', 'obj:society', 'общество'), ('proc:industrial_revolution', 'object', 'obj:industrial_revolution', 'промышленная революция'), ('proc:industrial_revolution', 'medium', 'obj:machine', 'машина'),
  ('proc:industrial_revolution_emergence', 'agent', 'obj:human', 'люди'), ('proc:industrial_revolution_emergence', 'object', 'obj:machine', 'машина'),
  ('proc:industrial_revolution_spread', 'agent', 'obj:society', 'общество'), ('proc:industrial_revolution_spread', 'object', 'obj:machine', 'машина'),
  ('proc:electrification', 'agent', 'obj:society', 'общество'), ('proc:electrification', 'object', 'obj:electrification', 'электрификация'), ('proc:electrification', 'medium', 'obj:electricity', 'электричество'),
  ('proc:electrification_emergence', 'agent', 'obj:human', 'люди'), ('proc:electrification_emergence', 'object', 'obj:electricity', 'электричество'),
  ('proc:electrification_spread', 'agent', 'obj:society', 'общество'), ('proc:electrification_spread', 'object', 'obj:electricity', 'электричество'),
  ('proc:digital_revolution', 'agent', 'obj:society', 'общество'), ('proc:digital_revolution', 'object', 'obj:digital_revolution', 'цифровая революция'), ('proc:digital_revolution', 'medium', 'obj:information', 'информация'),
  ('proc:digital_revolution_emergence', 'agent', 'obj:human', 'люди'), ('proc:digital_revolution_emergence', 'object', 'obj:computer', 'компьютер'),
  ('proc:digital_revolution_spread', 'agent', 'obj:society', 'общество'), ('proc:digital_revolution_spread', 'object', 'obj:information', 'информация');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:neolithic_revolution', 'is_a', 'proc:a_transformation', 'хозяйственный уклад и образ жизни общества преобразуются', 'world:dynamics/dk3hist/30'),
  ('proc:neolithic_revolution', 'concept', 'obj:agriculture', NULL, 'world:dynamics/dk3hist/30'),
  ('proc:neolithic_revolution', 'event', 'ev:agriculture_begins', NULL, 'world:dynamics/dk3hist/30'),
  ('proc:neolithic_revolution', 'causes', 'proc:writing_invention', 'оседлое хозяйство и учёт запасов создают потребность в записи', 'world:dynamics/dk3hist/30'),
  ('proc:neolithic_revolution_emergence', 'is_a', 'proc:a_transformation', NULL, 'world:dynamics/dk3hist/30'), ('proc:neolithic_revolution_emergence', 'part_of', 'proc:neolithic_revolution', 'стадия возникновения', 'world:dynamics/dk3hist/30'),
  ('proc:neolithic_revolution_spread', 'is_a', 'proc:a_spread', NULL, 'world:dynamics/dk3hist/30'), ('proc:neolithic_revolution_spread', 'part_of', 'proc:neolithic_revolution', 'стадия распространения', 'world:dynamics/dk3hist/30'),
  ('proc:writing_invention', 'is_a', 'proc:a_transfer', 'письменность переносит сведения во времени и между людьми', 'world:dynamics/dk3hist/30'),
  ('proc:writing_invention', 'concept', 'obj:writing', NULL, 'world:dynamics/dk3hist/30'), ('proc:writing_invention', 'event', 'ev:writing_appears', NULL, 'world:dynamics/dk3hist/30'),
  ('proc:writing_invention', 'enables', 'proc:printing_revolution', 'записанный текст становится основой многократной печати', 'world:dynamics/dk3hist/30'),
  ('proc:writing_invention_emergence', 'is_a', 'proc:a_transformation', NULL, 'world:dynamics/dk3hist/30'), ('proc:writing_invention_emergence', 'part_of', 'proc:writing_invention', 'стадия возникновения', 'world:dynamics/dk3hist/30'),
  ('proc:writing_invention_spread', 'is_a', 'proc:a_spread', NULL, 'world:dynamics/dk3hist/30'), ('proc:writing_invention_spread', 'part_of', 'proc:writing_invention', 'стадия распространения', 'world:dynamics/dk3hist/30'),
  ('proc:printing_revolution', 'is_a', 'proc:a_transfer', 'печатные издания передают сведения широкой аудитории', 'world:dynamics/dk3hist/30'),
  ('proc:printing_revolution', 'concept', 'obj:printing', NULL, 'world:dynamics/dk3hist/30'), ('proc:printing_revolution', 'event', 'ev:printing_appears', NULL, 'world:dynamics/dk3hist/30'),
  ('proc:printing_revolution', 'causes', 'proc:industrial_revolution', 'распространение знаний и инструкций поддерживает техническое преобразование производства', 'world:dynamics/dk3hist/30'),
  ('proc:printing_revolution_emergence', 'is_a', 'proc:a_transformation', NULL, 'world:dynamics/dk3hist/30'), ('proc:printing_revolution_emergence', 'part_of', 'proc:printing_revolution', 'стадия возникновения', 'world:dynamics/dk3hist/30'),
  ('proc:printing_revolution_spread', 'is_a', 'proc:a_spread', NULL, 'world:dynamics/dk3hist/30'), ('proc:printing_revolution_spread', 'part_of', 'proc:printing_revolution', 'стадия распространения', 'world:dynamics/dk3hist/30'),
  ('proc:industrial_revolution', 'is_a', 'proc:a_transformation', 'производственный уклад общества преобразуется', 'world:dynamics/dk3hist/30'),
  ('proc:industrial_revolution', 'concept', 'obj:industrial_revolution', NULL, 'world:dynamics/dk3hist/30'), ('proc:industrial_revolution', 'event', 'ev:industrial_revolution_begins', NULL, 'world:dynamics/dk3hist/30'),
  ('proc:industrial_revolution', 'enables', 'proc:electrification', 'машинное производство создаёт инфраструктурный спрос на новые источники энергии', 'world:dynamics/dk3hist/30'),
  ('proc:industrial_revolution_emergence', 'is_a', 'proc:a_transformation', NULL, 'world:dynamics/dk3hist/30'), ('proc:industrial_revolution_emergence', 'part_of', 'proc:industrial_revolution', 'стадия возникновения', 'world:dynamics/dk3hist/30'),
  ('proc:industrial_revolution_spread', 'is_a', 'proc:a_spread', NULL, 'world:dynamics/dk3hist/30'), ('proc:industrial_revolution_spread', 'part_of', 'proc:industrial_revolution', 'стадия распространения', 'world:dynamics/dk3hist/30'),
  ('proc:electrification', 'is_a', 'proc:a_transformation', 'электрическая инфраструктура преобразует производство и быт', 'world:dynamics/dk3hist/30'),
  ('proc:electrification', 'concept', 'obj:electrification', NULL, 'world:dynamics/dk3hist/30'), ('proc:electrification', 'event', 'ev:electrification_begins', NULL, 'world:dynamics/dk3hist/30'),
  ('proc:electrification', 'causes', 'proc:digital_revolution', 'электрические вычислительные устройства и сети становятся основой цифрового преобразования', 'world:dynamics/dk3hist/30'),
  ('proc:electrification_emergence', 'is_a', 'proc:a_combination', NULL, 'world:dynamics/dk3hist/30'), ('proc:electrification_emergence', 'part_of', 'proc:electrification', 'стадия возникновения', 'world:dynamics/dk3hist/30'),
  ('proc:electrification_spread', 'is_a', 'proc:a_spread', NULL, 'world:dynamics/dk3hist/30'), ('proc:electrification_spread', 'part_of', 'proc:electrification', 'стадия распространения', 'world:dynamics/dk3hist/30'),
  ('proc:digital_revolution', 'is_a', 'proc:a_transformation', 'цифровая форма меняет обработку и передачу информации', 'world:dynamics/dk3hist/30'),
  ('proc:digital_revolution', 'concept', 'obj:digital_revolution', NULL, 'world:dynamics/dk3hist/30'),
  ('proc:digital_revolution_emergence', 'is_a', 'proc:a_transformation', NULL, 'world:dynamics/dk3hist/30'), ('proc:digital_revolution_emergence', 'part_of', 'proc:digital_revolution', 'стадия возникновения', 'world:dynamics/dk3hist/30'),
  ('proc:digital_revolution_spread', 'is_a', 'proc:a_spread', NULL, 'world:dynamics/dk3hist/30'), ('proc:digital_revolution_spread', 'part_of', 'proc:digital_revolution', 'стадия распространения', 'world:dynamics/dk3hist/30');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:society', 'присваивающее хозяйство', 'производящее хозяйство', 'proc:neolithic_revolution', 'общество освоило устойчивое выращивание растений и разведение животных', '', 1, 'world:dynamics/dk3hist/30'),
  ('obj:book', 'рукописная', 'печатная', 'proc:printing_revolution', 'текст стал воспроизводиться печатным способом', '', 1, 'world:dynamics/dk3hist/30'),
  ('obj:society', 'ручное производство', 'машинное производство', 'proc:industrial_revolution', 'машины и фабричная организация стали основой производства', '', 1, 'world:dynamics/dk3hist/30'),
  ('obj:society', 'неэлектрифицированное', 'электрифицированное', 'proc:electrification', 'электрическая энергия стала доступна производству, быту или транспорту', '', 1, 'world:dynamics/dk3hist/30'),
  ('obj:information', 'аналоговое представление', 'цифровое представление', 'proc:digital_revolution', 'сведения стали представляться и обрабатываться цифровыми вычислительными системами', '', 1, 'world:dynamics/dk3hist/30');

REPLACE INTO rita_process_verb (process, verb) VALUES
  ('proc:neolithic_revolution', 'возникать'), ('proc:neolithic_revolution', 'осваивать'),
  ('proc:writing_invention', 'возникать'), ('proc:writing_invention', 'записывать'),
  ('proc:printing_revolution', 'печатать'), ('proc:printing_revolution', 'распространяться'),
  ('proc:industrial_revolution', 'индустриализироваться'), ('proc:industrial_revolution', 'механизировать'),
  ('proc:electrification', 'электрифицировать'), ('proc:electrification', 'электрифицироваться'),
  ('proc:digital_revolution', 'оцифровывать'), ('proc:digital_revolution', 'цифровизировать');
