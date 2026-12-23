-- Дизайн: новые базовые понятия проектной задачи, аудитории и жизненного цикла решения.
-- Метка строк — source = 'world:design/150'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.

DELETE FROM rita_concept WHERE source = 'world:design/150';
DELETE FROM rita_relation WHERE source = 'world:design/150';
DELETE FROM rita_essence WHERE source = 'world:design/150';
DELETE FROM rita_domain_member WHERE source = 'world:design/150';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:design_problem', 'object', 'проблема', 'проектный', '', 'f', 'kb', 'world:design/150', 'kb', NULL),
  ('obj:design_audience', 'object', 'аудитория', 'целевой', '', 'f', 'kb', 'world:design/150', 'kb', NULL),
  ('obj:design_stakeholder', 'object', 'участник', 'проектный', '', 'm', 'kb', 'world:design/150', 'kb', NULL),
  ('obj:design_goal', 'object', 'цель', 'проектный', '', 'f', 'kb', 'world:design/150', 'kb', NULL),
  ('obj:design_function', 'object', 'функция', 'проектный', '', 'f', 'kb', 'world:design/150', 'kb', NULL),
  ('obj:design_mockup', 'object', 'макет', 'визуальный', '', 'm', 'kb', 'world:design/150', 'kb', NULL),
  ('obj:design_pattern', 'object', 'шаблон', 'дизайнерский', '', 'm', 'kb', 'world:design/150', 'kb', NULL),
  ('obj:design_variant', 'object', 'вариант', 'дизайнерский', '', 'm', 'kb', 'world:design/150', 'kb', NULL),
  ('obj:design_quality', 'object', 'качество', 'дизайнерский', '', 'n', 'kb', 'world:design/150', 'kb', NULL),
  ('obj:design_sustainability', 'object', 'устойчивость', 'дизайнерский', '', 'f', 'kb', 'world:design/150', 'kb', NULL),
  ('obj:design_lifecycle', 'object', 'цикл', 'дизайнерский жизненный', '', 'm', 'kb', 'world:design/150', 'kb', NULL),
  ('obj:design_innovation', 'object', 'инновация', 'дизайнерский', '', 'f', 'kb', 'world:design/150', 'kb', NULL),
  ('obj:design_context', 'object', 'контекст', 'проектный', '', 'm', 'kb', 'world:design/150', 'kb', NULL),
  ('obj:design_need', 'object', 'потребность', 'пользовательский', '', 'f', 'kb', 'world:design/150', 'kb', NULL),
  ('obj:design_material', 'object', 'материал', 'дизайнерский', '', 'm', 'kb', 'world:design/150', 'kb', NULL),
  ('obj:design_reuse', 'object', 'использование', 'повторный', '', 'n', 'kb', 'world:design/150', 'kb', NULL),
  ('obj:service_blueprint', 'object', 'схема', 'сервисный', '', 'f', 'kb', 'world:design/150', 'kb', NULL),
  ('obj:design_user_flow', 'object', 'поток', 'пользовательский', '', 'm', 'kb', 'world:design/150', 'kb', NULL),
  ('obj:design_evaluation', 'object', 'оценка', 'дизайнерский', '', 'f', 'kb', 'world:design/150', 'kb', NULL),
  ('obj:design_scenario_map', 'object', 'карта', 'сценарный', '', 'f', 'kb', 'world:design/150', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:design_problem', 'is_a', 'obj:task', NULL, 1, 'kb', 'world:design/150', 'kb'),
  ('obj:design_audience', 'is_a', 'obj:group_people', NULL, 1, 'kb', 'world:design/150', 'kb'),
  ('obj:design_stakeholder', 'is_a', 'obj:human', NULL, 1, 'kb', 'world:design/150', 'kb'),
  ('obj:design_goal', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/150', 'kb'),
  ('obj:design_function', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/150', 'kb'),
  ('obj:design_mockup', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:design/150', 'kb'),
  ('obj:design_pattern', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/150', 'kb'),
  ('obj:design_variant', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/150', 'kb'),
  ('obj:design_quality', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:design/150', 'kb'),
  ('obj:design_sustainability', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:design/150', 'kb'),
  ('obj:design_lifecycle', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/150', 'kb'),
  ('obj:design_innovation', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/150', 'kb'),
  ('obj:design_context', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/150', 'kb'),
  ('obj:design_need', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/150', 'kb'),
  ('obj:design_material', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:design/150', 'kb'),
  ('obj:design_reuse', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:design/150', 'kb'),
  ('obj:service_blueprint', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/150', 'kb'),
  ('obj:design_user_flow', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/150', 'kb'),
  ('obj:design_evaluation', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:design/150', 'kb'),
  ('obj:design_scenario_map', 'is_a', 'obj:sign', NULL, 1, 'kb', 'world:design/150', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:design_problem', 1, 'essential', 'is_a', 'obj:task', 'проектная проблема — затруднение или противоречие, для которого нужно найти проектное решение', 'world:design/150 — учебник проектирования'),
  ('obj:design_audience', 1, 'essential', 'is_a', 'obj:group_people', 'целевая аудитория — группа людей, для которой создают продукт, услугу или сообщение', 'world:design/150 — учебник маркетинга и дизайна'),
  ('obj:design_stakeholder', 1, 'essential', 'is_a', 'obj:human', 'проектный участник — человек, который влияет на проект или испытывает последствия его решения', 'world:design/150 — учебник управления проектами'),
  ('obj:design_goal', 1, 'essential', 'is_a', 'obj:notion', 'проектная цель — желаемый результат, к которому должно привести проектное решение', 'world:design/150 — учебник проектирования'),
  ('obj:design_function', 1, 'essential', 'is_a', 'obj:notion', 'проектная функция — действие или результат, который изделие, услуга или интерфейс должны обеспечивать', 'world:design/150 — учебник промышленного дизайна'),
  ('obj:design_mockup', 1, 'essential', 'is_a', 'obj:thing', 'визуальный макет — изображение или модель, показывающая предполагаемый вид решения без полной реализации', 'world:design/150 — учебник графического дизайна'),
  ('obj:design_pattern', 1, 'essential', 'is_a', 'obj:notion', 'дизайнерский шаблон — повторяемый способ решать типовую проектную задачу', 'world:design/150 — справочник по проектированию'),
  ('obj:design_variant', 1, 'essential', 'is_a', 'obj:notion', 'дизайнерский вариант — один из нескольких способов выполнить одну проектную задачу', 'world:design/150 — учебник проектирования'),
  ('obj:design_quality', 1, 'essential', 'is_a', 'obj:feature', 'дизайнерское качество — признак решения, по которому оценивают его соответствие цели и требованиям', 'world:design/150 — учебник оценки дизайна'),
  ('obj:design_sustainability', 1, 'essential', 'is_a', 'obj:feature', 'дизайнерская устойчивость — свойство решения уменьшать расход ресурсов и вред окружающей среде в течение срока службы', 'world:design/150 — материалы ООН по устойчивому дизайну'),
  ('obj:design_lifecycle', 1, 'essential', 'is_a', 'obj:notion', 'дизайнерский жизненный цикл — последовательность этапов существования решения от замысла до использования и завершения службы', 'world:design/150 — учебник экологического дизайна'),
  ('obj:design_innovation', 1, 'essential', 'is_a', 'obj:notion', 'дизайнерская инновация — новое или существенно улучшенное решение, создающее полезное изменение', 'world:design/150 — руководство Oslo Manual'),
  ('obj:design_context', 1, 'essential', 'is_a', 'obj:notion', 'проектный контекст — условия, место, время и обстоятельства, в которых используют решение', 'world:design/150 — учебник проектирования'),
  ('obj:design_need', 1, 'essential', 'is_a', 'obj:notion', 'пользовательская потребность — необходимый человеку результат или условие, которое проект помогает получить', 'world:design/150 — учебник пользовательского дизайна'),
  ('obj:design_material', 1, 'essential', 'is_a', 'obj:material', 'дизайнерский материал — вещество или сочетание веществ, выбранное для формы, функции и восприятия изделия', 'world:design/150 — учебник материаловедения для дизайна'),
  ('obj:design_reuse', 1, 'essential', 'is_a', 'obj:activity', 'повторное использование — применение изделия или его части снова вместо одноразового выбрасывания', 'world:design/150 — учебник устойчивого дизайна'),
  ('obj:service_blueprint', 1, 'essential', 'is_a', 'obj:notion', 'сервисная схема — карта действий пользователя и процессов организации, которые вместе образуют услугу', 'world:design/150 — учебник сервис-дизайна'),
  ('obj:design_user_flow', 1, 'essential', 'is_a', 'obj:notion', 'пользовательский поток — последовательность шагов, через которые человек проходит в интерфейсе или услуге', 'world:design/150 — учебник интерфейсного дизайна'),
  ('obj:design_evaluation', 1, 'essential', 'is_a', 'obj:activity', 'дизайнерская оценка — систематическая проверка решения по заданным критериям и свидетельствам использования', 'world:design/150 — учебник оценки дизайна'),
  ('obj:design_scenario_map', 1, 'essential', 'is_a', 'obj:sign', 'сценарная карта — схема, которая показывает этапы ситуации, действия человека и его опыт во времени', 'world:design/150 — учебник сервис-дизайна');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:culture.design', 'obj:design_problem', 'world:design/150'),
  ('dom:culture.design', 'obj:design_audience', 'world:design/150'),
  ('dom:culture.design', 'obj:design_stakeholder', 'world:design/150'),
  ('dom:culture.design', 'obj:design_goal', 'world:design/150'),
  ('dom:culture.design', 'obj:design_function', 'world:design/150'),
  ('dom:culture.design', 'obj:design_mockup', 'world:design/150'),
  ('dom:culture.design', 'obj:design_pattern', 'world:design/150'),
  ('dom:culture.design', 'obj:design_variant', 'world:design/150'),
  ('dom:culture.design', 'obj:design_quality', 'world:design/150'),
  ('dom:culture.design', 'obj:design_sustainability', 'world:design/150'),
  ('dom:culture.design', 'obj:design_lifecycle', 'world:design/150'),
  ('dom:culture.design', 'obj:design_innovation', 'world:design/150'),
  ('dom:culture.design', 'obj:design_context', 'world:design/150'),
  ('dom:culture.design', 'obj:design_need', 'world:design/150'),
  ('dom:culture.design', 'obj:design_material', 'world:design/150'),
  ('dom:culture.design', 'obj:design_reuse', 'world:design/150'),
  ('dom:culture.design', 'obj:service_blueprint', 'world:design/150'),
  ('dom:culture.design', 'obj:design_user_flow', 'world:design/150'),
  ('dom:culture.design', 'obj:design_evaluation', 'world:design/150'),
  ('dom:culture.design', 'obj:design_scenario_map', 'world:design/150');
