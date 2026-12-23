-- Медицина: здоровье и болезни — здоровье, болезнь, простуда, грипп, вирус, микроб, иммунитет, прививка,
-- вакцина, лекарство, антибиотик, витамин, гигиена. Только справочно (Rita/docs/23-SAFETY.md): что это и как
-- устроено, без доз, схем и назначений. Метка строк — source = 'world:medicine/20'; договор данных —
-- Rita/docs/24-WORLD-DOMAINS.md, раздел 7.

DELETE FROM rita_concept WHERE source = 'world:medicine/20';
DELETE FROM rita_relation WHERE source = 'world:medicine/20';
DELETE FROM rita_essence WHERE source = 'world:medicine/20';
DELETE FROM rita_domain_member WHERE source = 'world:medicine/20';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:health', 'object', 'здоровье', '', '', 'n', 'kb', 'world:medicine/20', 'kb', NULL),
  ('obj:disease', 'object', 'болезнь', '', '', 'f', 'kb', 'world:medicine/20', 'kb', NULL),
  ('obj:cold', 'object', 'простуда', '', '', 'f', 'kb', 'world:medicine/20', 'kb', NULL),
  ('obj:flu', 'object', 'грипп', '', '', 'm', 'kb', 'world:medicine/20', 'kb', NULL),
  ('obj:virus', 'object', 'вирус', '', '', 'm', 'kb', 'world:medicine/20', 'kb', NULL),
  ('obj:microbe', 'object', 'микроб', '', '', 'm', 'kb', 'world:medicine/20', 'kb', NULL),
  ('obj:immunity', 'object', 'иммунитет', '', '', 'm', 'kb', 'world:medicine/20', 'kb', NULL),
  ('obj:vaccination', 'object', 'прививка', '', '', 'f', 'kb', 'world:medicine/20', 'kb', NULL),
  ('obj:vaccine', 'object', 'вакцина', '', '', 'f', 'kb', 'world:medicine/20', 'kb', NULL),
  ('obj:drug', 'object', 'лекарство', '', '', 'n', 'kb', 'world:medicine/20', 'kb', NULL),
  ('obj:antibiotic', 'object', 'антибиотик', '', '', 'm', 'kb', 'world:medicine/20', 'kb', NULL),
  ('obj:vitamin', 'object', 'витамин', '', '', 'm', 'kb', 'world:medicine/20', 'kb', NULL),
  ('obj:hygiene', 'object', 'гигиена', '', '', 'f', 'kb', 'world:medicine/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:health', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:medicine/20', 'kb'),
  ('obj:disease', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:medicine/20', 'kb'),
  ('obj:cold', 'is_a', 'obj:disease', NULL, 1, 'kb', 'world:medicine/20', 'kb'),
  ('obj:flu', 'is_a', 'obj:disease', NULL, 1, 'kb', 'world:medicine/20', 'kb'),
  ('obj:virus', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:medicine/20', 'kb'),
  ('obj:microbe', 'is_a', 'obj:organism', NULL, 1, 'kb', 'world:medicine/20', 'kb'),
  ('obj:immunity', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:medicine/20', 'kb'),
  ('obj:vaccination', 'is_a', 'act:action', NULL, 1, 'kb', 'world:medicine/20', 'kb'),
  ('obj:vaccine', 'is_a', 'obj:drug', NULL, 1, 'kb', 'world:medicine/20', 'kb'),
  ('obj:drug', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:medicine/20', 'kb'),
  ('obj:antibiotic', 'is_a', 'obj:drug', NULL, 1, 'kb', 'world:medicine/20', 'kb'),
  ('obj:vitamin', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:medicine/20', 'kb'),
  ('obj:hygiene', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:medicine/20', 'kb'),
  ('obj:drug', 'used_for', 'act:treat_people', NULL, 2, 'kb', 'world:medicine/20', 'kb'),
  ('obj:antibiotic', 'used_for', 'act:treat_people', NULL, 2, 'kb', 'world:medicine/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:health', 1, 'essential', 'has_quality', 'obj:human', 'здоровье — состояние физического, психического и социального благополучия, а не только отсутствие болезни', 'world:medicine/20'),
  ('obj:disease', 1, 'essential', 'has_quality', 'obj:human', 'болезнь — нарушение нормальной жизнедеятельности организма, которое может проявляться признаками нездоровья', 'world:medicine/20'),
  ('obj:cold', 1, 'essential', 'has_quality', 'obj:human', 'простуда — обиходное название острых заболеваний верхних дыхательных путей, чаще всего вызванных вирусами', 'world:medicine/20'),
  ('obj:cold', 2, 'fact', 'fact', '', 'Простуда обычно длится несколько дней и проходит без специального лечения.', 'world:medicine/20'),
  ('obj:flu', 1, 'essential', 'has_quality', 'obj:human', 'грипп — острая вирусная болезнь дыхательных путей, которую вызывают вирусы гриппа', 'world:medicine/20'),
  ('obj:flu', 2, 'fact', 'fact', '', 'Вирусы гриппа быстро изменяются, поэтому состав вакцин регулярно обновляют.', 'world:medicine/20'),
  ('obj:virus', 1, 'essential', 'has_quality', 'obj:human', 'вирус — неклеточный инфекционный агент, который размножается только внутри живой клетки', 'world:medicine/20'),
  ('obj:virus', 2, 'fact', 'fact', '', 'Вирусы не имеют клеточного строения; некоторые из них вызывают болезни.', 'world:medicine/20'),
  ('obj:microbe', 1, 'essential', 'has_quality', 'obj:human', 'микроб — очень мелкий организм, видимый только под микроскопом', 'world:medicine/20'),
  ('obj:microbe', 2, 'fact', 'fact', '', 'К микробам относят бактерии, некоторые грибы и простейшие.', 'world:medicine/20'),
  ('obj:immunity', 1, 'essential', 'has_quality', 'obj:organism', 'иммунитет — способность организма распознавать и обезвреживать возбудителей болезней и чужеродные вещества', 'world:medicine/20'),
  ('obj:immunity', 2, 'fact', 'fact', '', 'Иммунитет бывает врождённым и приобретённым.', 'world:medicine/20'),
  ('obj:vaccination', 1, 'essential', 'has_quality', 'obj:human', 'прививка — введение в организм вакцины, чтобы заранее создать защиту от болезни', 'world:medicine/20'),
  ('obj:vaccine', 1, 'essential', 'has_quality', 'obj:human', 'вакцина — препарат, который стимулирует иммунный ответ и помогает защитить от определённой инфекции или болезни', 'world:medicine/20'),
  ('obj:vaccine', 2, 'fact', 'fact', '', 'Вакцинация помогает организму заранее подготовиться к встрече с возбудителем.', 'world:medicine/20'),
  ('obj:drug', 1, 'essential', 'has_quality', 'obj:substance', 'лекарство — вещество или препарат, который применяют для лечения или предупреждения болезни', 'world:medicine/20'),
  ('obj:drug', 2, 'fact', 'fact', '', 'Лекарства назначает врач: их действие и безопасность зависят от болезни и состояния человека.', 'world:medicine/20'),
  ('obj:antibiotic', 1, 'essential', 'has_quality', 'obj:microbe', 'антибиотик — вещество, которое подавляет рост или убивает бактерии', 'world:medicine/20'),
  ('obj:antibiotic', 2, 'fact', 'fact', '', 'Антибиотики действуют на бактерии, но не на вирусы.', 'world:medicine/20'),
  ('obj:vitamin', 1, 'essential', 'has_quality', 'obj:substance', 'витамин — органическое вещество, необходимое организму в малых количествах для нормальной работы', 'world:medicine/20'),
  ('obj:vitamin', 2, 'fact', 'fact', '', 'Витамины участвуют в обмене веществ и во многих реакциях организма.', 'world:medicine/20'),
  ('obj:hygiene', 1, 'essential', 'has_quality', 'obj:human', 'гигиена — правила и действия, которые сохраняют чистоту и защищают от болезней', 'world:medicine/20'),
  ('obj:hygiene', 2, 'fact', 'fact', '', 'Мытьё рук — одна из простых и важных мер гигиены.', 'world:medicine/20');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.medicine', 'obj:health', 'world:medicine/20'),
  ('dom:science.medicine', 'obj:disease', 'world:medicine/20'),
  ('dom:science.medicine', 'obj:cold', 'world:medicine/20'),
  ('dom:science.medicine', 'obj:flu', 'world:medicine/20'),
  ('dom:science.medicine', 'obj:virus', 'world:medicine/20'),
  ('dom:science.medicine', 'obj:microbe', 'world:medicine/20'),
  ('dom:science.medicine', 'obj:immunity', 'world:medicine/20'),
  ('dom:science.medicine', 'obj:vaccination', 'world:medicine/20'),
  ('dom:science.medicine', 'obj:vaccine', 'world:medicine/20'),
  ('dom:science.medicine', 'obj:drug', 'world:medicine/20'),
  ('dom:science.medicine', 'obj:antibiotic', 'world:medicine/20'),
  ('dom:science.medicine', 'obj:vitamin', 'world:medicine/20'),
  ('dom:science.medicine', 'obj:hygiene', 'world:medicine/20');
