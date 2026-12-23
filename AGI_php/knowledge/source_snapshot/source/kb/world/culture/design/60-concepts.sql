-- Дизайн: базовые понятия визуального проектирования и разработки изделия.
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Метка строк — source = 'world:design/60'.

DELETE FROM rita_concept WHERE source = 'world:design/60';
DELETE FROM rita_relation WHERE source = 'world:design/60';
DELETE FROM rita_essence WHERE source = 'world:design/60';
DELETE FROM rita_domain_member WHERE source = 'world:design/60';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:usability', 'object', 'удобство', '', '', 'n', 'kb', 'world:design/60', 'kb', NULL),
  ('obj:visual_hierarchy', 'object', 'иерархия', 'визуальный', '', 'f', 'kb', 'world:design/60', 'kb', NULL),
  ('obj:contrast_design', 'object', 'контраст', '', '', 'm', 'kb', 'world:design/60', 'kb', NULL),
  ('obj:balance_design', 'object', 'равновесие', '', '', 'n', 'kb', 'world:design/60', 'kb', NULL),
  ('obj:layout', 'object', 'макет', '', '', 'm', 'kb', 'world:design/60', 'kb', NULL),
  ('obj:grid_design', 'object', 'сетка', 'модульный', '', 'f', 'kb', 'world:design/60', 'kb', NULL),
  ('obj:icon', 'object', 'иконка', '', '', 'f', 'kb', 'world:design/60', 'kb', NULL),
  ('obj:illustration', 'object', 'иллюстрация', '', '', 'f', 'kb', 'world:design/60', 'kb', NULL),
  ('obj:texture_design', 'object', 'текстура', '', '', 'f', 'kb', 'world:design/60', 'kb', NULL),
  ('obj:ornament_design', 'object', 'орнамент', '', '', 'm', 'kb', 'world:design/60', 'kb', NULL),
  ('obj:prototype_design', 'object', 'прототип', '', '', 'm', 'kb', 'world:design/60', 'kb', NULL),
  ('obj:interface_design', 'object', 'интерфейс', '', '', 'm', 'kb', 'world:design/60', 'kb', NULL),
  ('obj:white_space', 'object', 'пространство', 'пустой', '', 'n', 'kb', 'world:design/60', 'kb', NULL),
  ('obj:visual_accent', 'object', 'акцент', 'визуальный', '', 'm', 'kb', 'world:design/60', 'kb', NULL),
  ('obj:design_process', 'object', 'процесс', '', '', 'm', 'kb', 'world:design/60', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:usability', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/60', 'kb'),
  ('obj:visual_hierarchy', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/60', 'kb'),
  ('obj:contrast_design', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/60', 'kb'),
  ('obj:balance_design', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/60', 'kb'),
  ('obj:layout', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/60', 'kb'),
  ('obj:grid_design', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/60', 'kb'),
  ('obj:icon', 'is_a', 'obj:sign', NULL, 1, 'kb', 'world:design/60', 'kb'),
  ('obj:illustration', 'is_a', 'obj:sign', NULL, 1, 'kb', 'world:design/60', 'kb'),
  ('obj:texture_design', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:design/60', 'kb'),
  ('obj:ornament_design', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/60', 'kb'),
  ('obj:prototype_design', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:design/60', 'kb'),
  ('obj:interface_design', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/60', 'kb'),
  ('obj:white_space', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/60', 'kb'),
  ('obj:visual_accent', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/60', 'kb'),
  ('obj:design_process', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:design/60', 'kb'),
  ('obj:layout', 'has_part', 'obj:composition', NULL, 1, 'kb', 'world:design/60', 'kb'),
  ('obj:layout', 'has_part', 'obj:visual_hierarchy', NULL, 2, 'kb', 'world:design/60', 'kb'),
  ('obj:graphic_design', 'has_part', 'obj:illustration', NULL, 3, 'kb', 'world:design/60', 'kb'),
  ('obj:graphic_design', 'has_part', 'obj:icon', NULL, 4, 'kb', 'world:design/60', 'kb'),
  ('obj:design_process', 'has_part', 'obj:prototype_design', NULL, 1, 'kb', 'world:design/60', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:usability', 1, 'essential', 'is_a', 'obj:notion', 'удобство — свойство предмета или интерфейса, благодаря которому им легко пользоваться для нужной цели', 'world:design/60 — Большая российская энциклопедия, статья «Дизайн»'),
  ('obj:visual_hierarchy', 1, 'essential', 'is_a', 'obj:notion', 'визуальная иерархия — порядок заметности элементов, который показывает, что в сообщении главное, а что второстепенное', 'world:design/60 — учебник графического дизайна'),
  ('obj:contrast_design', 1, 'essential', 'is_a', 'obj:notion', 'контраст — заметное различие элементов по цвету, размеру, форме или светлоте', 'world:design/60 — учебник композиции'),
  ('obj:balance_design', 1, 'essential', 'is_a', 'obj:notion', 'равновесие — такое соотношение частей композиции, при котором изображение воспринимается устойчивым', 'world:design/60 — Большая российская энциклопедия, статья «Композиция»'),
  ('obj:layout', 1, 'essential', 'is_a', 'obj:notion', 'макет — предварительное расположение текста, изображений и других элементов будущего изделия или страницы', 'world:design/60 — учебник графического дизайна'),
  ('obj:grid_design', 1, 'essential', 'is_a', 'obj:notion', 'модульная сетка — система направляющих, которая делит поле на повторяющиеся части для упорядоченного размещения элементов', 'world:design/60 — учебник графического дизайна'),
  ('obj:icon', 1, 'essential', 'is_a', 'obj:sign', 'иконка — небольшой графический знак, который обозначает действие, предмет или раздел', 'world:design/60 — учебник интерфейсного дизайна'),
  ('obj:illustration', 1, 'essential', 'is_a', 'obj:sign', 'иллюстрация — изображение, которое поясняет текст, идею или событие', 'world:design/60 — Большая российская энциклопедия, статья «Иллюстрация»'),
  ('obj:texture_design', 1, 'essential', 'is_a', 'obj:feature', 'текстура — видимая или ощущаемая структура поверхности материала', 'world:design/60 — учебник технологии'),
  ('obj:ornament_design', 1, 'essential', 'is_a', 'obj:notion', 'орнамент — узор из повторяющихся элементов, которым украшают поверхность или предмет', 'world:design/60 — Большая российская энциклопедия, статья «Орнамент»'),
  ('obj:prototype_design', 1, 'essential', 'is_a', 'obj:thing', 'прототип — пробный образец изделия, на котором проверяют форму, устройство и удобство', 'world:design/60 — учебник технологии'),
  ('obj:interface_design', 1, 'essential', 'is_a', 'obj:notion', 'интерфейс — средство взаимодействия человека с устройством, программой или системой', 'world:design/60 — Большая российская энциклопедия, статья «Интерфейс»'),
  ('obj:white_space', 1, 'essential', 'is_a', 'obj:notion', 'пустое пространство — незаполненная часть композиции, которая отделяет элементы и помогает воспринимать их', 'world:design/60 — учебник графического дизайна'),
  ('obj:visual_accent', 1, 'essential', 'is_a', 'obj:notion', 'визуальный акцент — элемент композиции, который сильнее других привлекает внимание', 'world:design/60 — учебник композиции'),
  ('obj:design_process', 1, 'essential', 'is_a', 'obj:activity', 'процесс проектирования — последовательность действий от постановки задачи до проверки готового решения', 'world:design/60 — Большая российская энциклопедия, статья «Дизайн»'),
  ('obj:layout', 2, 'fact', 'fact', '', 'Макет помогает проверить расположение элементов до изготовления или публикации изделия.', 'world:design/60 — учебник графического дизайна'),
  ('obj:prototype_design', 2, 'fact', 'fact', '', 'Прототип позволяет обнаружить недостатки решения до выпуска серийного изделия.', 'world:design/60 — учебник проектирования'),
  ('obj:interface_design', 2, 'fact', 'fact', '', 'Интерфейс может включать органы управления, обозначения и обратную связь системы.', 'world:design/60 — учебник интерфейсного дизайна');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:culture.design', 'obj:usability', 'world:design/60'),
  ('dom:culture.design', 'obj:visual_hierarchy', 'world:design/60'),
  ('dom:culture.design', 'obj:contrast_design', 'world:design/60'),
  ('dom:culture.design', 'obj:balance_design', 'world:design/60'),
  ('dom:culture.design', 'obj:layout', 'world:design/60'),
  ('dom:culture.design', 'obj:grid_design', 'world:design/60'),
  ('dom:culture.design', 'obj:icon', 'world:design/60'),
  ('dom:culture.design', 'obj:illustration', 'world:design/60'),
  ('dom:culture.design', 'obj:texture_design', 'world:design/60'),
  ('dom:culture.design', 'obj:ornament_design', 'world:design/60'),
  ('dom:culture.design', 'obj:prototype_design', 'world:design/60'),
  ('dom:culture.design', 'obj:interface_design', 'world:design/60'),
  ('dom:culture.design', 'obj:white_space', 'world:design/60'),
  ('dom:culture.design', 'obj:visual_accent', 'world:design/60'),
  ('dom:culture.design', 'obj:design_process', 'world:design/60');
