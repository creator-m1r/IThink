-- Дизайн: новые понятия видов и средств проектирования. Метка строк — world:design/110.
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.

DELETE FROM rita_concept WHERE source = 'world:design/110';
DELETE FROM rita_relation WHERE source = 'world:design/110';
DELETE FROM rita_essence WHERE source = 'world:design/110';
DELETE FROM rita_domain_member WHERE source = 'world:design/110';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:service_design', 'object', 'дизайн', 'сервисный', '', 'm', 'kb', 'world:design/110', 'kb', NULL),
  ('obj:interaction_design', 'object', 'дизайн', 'интерактивный', '', 'm', 'kb', 'world:design/110', 'kb', NULL),
  ('obj:experience_design', 'object', 'дизайн', '', 'опыт:gen_sg', 'm', 'kb', 'world:design/110', 'kb', NULL),
  ('obj:packaging_design', 'object', 'дизайн', '', 'упаковка:gen_sg', 'm', 'kb', 'world:design/110', 'kb', NULL),
  ('obj:environmental_design', 'object', 'дизайн', '', 'среда:gen_sg', 'm', 'kb', 'world:design/110', 'kb', NULL),
  ('obj:motion_design', 'object', 'дизайн', 'анимационный', '', 'm', 'kb', 'world:design/110', 'kb', NULL),
  ('obj:brand_design', 'object', 'дизайн', '', 'бренд:gen_sg', 'm', 'kb', 'world:design/110', 'kb', NULL),
  ('obj:brand_identity', 'object', 'образ', 'брендовый', '', 'm', 'kb', 'world:design/110', 'kb', NULL),
  ('obj:information_architecture', 'object', 'архитектура', 'информационный', '', 'f', 'kb', 'world:design/110', 'kb', NULL),
  ('obj:spatial_navigation', 'object', 'навигация', 'пространственный', '', 'f', 'kb', 'world:design/110', 'kb', NULL),
  ('obj:design_language', 'object', 'язык', 'дизайнерский', '', 'm', 'kb', 'world:design/110', 'kb', NULL),
  ('obj:design_principle', 'object', 'принцип', 'дизайнерский', '', 'm', 'kb', 'world:design/110', 'kb', NULL),
  ('obj:design_system', 'object', 'система', 'дизайнерский', '', 'f', 'kb', 'world:design/110', 'kb', NULL),
  ('obj:affordance_design', 'object', 'возможность', 'проектный', '', 'f', 'kb', 'world:design/110', 'kb', NULL),
  ('obj:design_feedback', 'object', 'отклик', 'интерфейсный', '', 'm', 'kb', 'world:design/110', 'kb', NULL),
  ('obj:user_journey', 'object', 'путь', 'пользовательский', '', 'm', 'kb', 'world:design/110', 'kb', NULL),
  ('obj:design_specification', 'object', 'спецификация', 'проектный', '', 'f', 'kb', 'world:design/110', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:service_design', 'is_a', 'obj:design', NULL, 1, 'kb', 'world:design/110', 'kb'),
  ('obj:interaction_design', 'is_a', 'obj:design', NULL, 1, 'kb', 'world:design/110', 'kb'),
  ('obj:experience_design', 'is_a', 'obj:design', NULL, 1, 'kb', 'world:design/110', 'kb'),
  ('obj:packaging_design', 'is_a', 'obj:design', NULL, 1, 'kb', 'world:design/110', 'kb'),
  ('obj:environmental_design', 'is_a', 'obj:design', NULL, 1, 'kb', 'world:design/110', 'kb'),
  ('obj:motion_design', 'is_a', 'obj:design', NULL, 1, 'kb', 'world:design/110', 'kb'),
  ('obj:brand_design', 'is_a', 'obj:design', NULL, 1, 'kb', 'world:design/110', 'kb'),
  ('obj:brand_identity', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/110', 'kb'),
  ('obj:information_architecture', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/110', 'kb'),
  ('obj:spatial_navigation', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/110', 'kb'),
  ('obj:design_language', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/110', 'kb'),
  ('obj:design_principle', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/110', 'kb'),
  ('obj:design_system', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/110', 'kb'),
  ('obj:affordance_design', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:design/110', 'kb'),
  ('obj:design_feedback', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/110', 'kb'),
  ('obj:user_journey', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/110', 'kb'),
  ('obj:design_specification', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:design/110', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:service_design', 1, 'essential', 'is_a', 'obj:design', 'сервисный дизайн — область дизайна, которая проектирует последовательность действий и контактов человека с услугой', 'world:design/110 — учебник сервис-дизайна'),
  ('obj:interaction_design', 1, 'essential', 'is_a', 'obj:design', 'интерактивный дизайн — область дизайна, которая проектирует действия человека и отклики системы', 'world:design/110 — учебник интерактивного дизайна'),
  ('obj:experience_design', 1, 'essential', 'is_a', 'obj:design', 'дизайн опыта — область дизайна, которая формирует целостное впечатление человека от продукта или услуги', 'world:design/110 — учебник пользовательского дизайна'),
  ('obj:packaging_design', 1, 'essential', 'is_a', 'obj:design', 'дизайн упаковки — область дизайна, которая проектирует защиту, открывание и внешний вид упаковки товара', 'world:design/110 — учебник промышленного дизайна'),
  ('obj:environmental_design', 1, 'essential', 'is_a', 'obj:design', 'дизайн среды — область дизайна, которая организует предметы, пространство и знаки вокруг человека', 'world:design/110 — Большая российская энциклопедия, статья «Дизайн»'),
  ('obj:motion_design', 1, 'essential', 'is_a', 'obj:design', 'анимационный дизайн — область дизайна, которая создаёт движущиеся изображения, переходы и титры', 'world:design/110 — учебник цифрового дизайна'),
  ('obj:brand_design', 1, 'essential', 'is_a', 'obj:design', 'дизайн бренда — область дизайна, которая создаёт узнаваемый образ организации, товара или услуги', 'world:design/110 — учебник графического дизайна'),
  ('obj:brand_identity', 1, 'essential', 'is_a', 'obj:notion', 'брендовый образ — система визуальных признаков, по которым узнают организацию или товар', 'world:design/110 — учебник графического дизайна'),
  ('obj:information_architecture', 1, 'essential', 'is_a', 'obj:notion', 'информационная архитектура — способ организовать содержание, названия и переходы в информационной системе', 'world:design/110 — учебник информационной архитектуры'),
  ('obj:spatial_navigation', 1, 'essential', 'is_a', 'obj:notion', 'пространственная навигация — система знаков и ориентиров, помогающая найти путь в пространстве', 'world:design/110 — учебник дизайна среды'),
  ('obj:design_language', 1, 'essential', 'is_a', 'obj:notion', 'дизайнерский язык — согласованный набор форм, цветов и приёмов, выражающий характер изделий или системы', 'world:design/110 — учебник промышленного дизайна'),
  ('obj:design_principle', 1, 'essential', 'is_a', 'obj:notion', 'дизайнерский принцип — общее правило, которым руководствуются при создании проектного решения', 'world:design/110 — учебник проектирования'),
  ('obj:design_system', 1, 'essential', 'is_a', 'obj:notion', 'дизайнерская система — набор правил, компонентов и шаблонов для согласованного оформления продукта', 'world:design/110 — учебник цифрового дизайна'),
  ('obj:affordance_design', 1, 'essential', 'is_a', 'obj:feature', 'проектная возможность — свойство формы, подсказывающее человеку допустимое действие с предметом или интерфейсом', 'world:design/110 — учебник интерактивного дизайна'),
  ('obj:design_feedback', 1, 'essential', 'is_a', 'obj:notion', 'интерфейсный отклик — сообщение системы о результате действия человека', 'world:design/110 — учебник интерактивного дизайна'),
  ('obj:user_journey', 1, 'essential', 'is_a', 'obj:notion', 'пользовательский путь — последовательность этапов и контактов человека с продуктом или услугой', 'world:design/110 — учебник сервис-дизайна'),
  ('obj:design_specification', 1, 'essential', 'is_a', 'obj:notion', 'проектная спецификация — документ с точным описанием свойств и ограничений будущего решения', 'world:design/110 — учебник проектирования'),
  ('obj:service_design', 2, 'fact', 'fact', '', 'Сервисный дизайн учитывает действия пользователя и работу организации за пределами одного экрана или предмета.', 'world:design/110 — учебник сервис-дизайна'),
  ('obj:interaction_design', 2, 'fact', 'fact', '', 'Интерактивный дизайн описывает не только внешний вид элемента, но и его поведение после действия человека.', 'world:design/110 — учебник интерактивного дизайна'),
  ('obj:information_architecture', 2, 'fact', 'fact', '', 'Информационная архитектура помогает находить нужное содержание по понятным названиям и разделам.', 'world:design/110 — учебник информационной архитектуры'),
  ('obj:design_system', 2, 'fact', 'fact', '', 'Дизайнерская система помогает сохранять единый вид нескольких экранов и продуктов.', 'world:design/110 — учебник цифрового дизайна'),
  ('obj:design_feedback', 2, 'fact', 'fact', '', 'Интерфейсный отклик может быть текстовым, звуковым, световым или тактильным.', 'world:design/110 — учебник интерактивного дизайна');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:culture.design', 'obj:service_design', 'world:design/110'),
  ('dom:culture.design', 'obj:interaction_design', 'world:design/110'),
  ('dom:culture.design', 'obj:experience_design', 'world:design/110'),
  ('dom:culture.design', 'obj:packaging_design', 'world:design/110'),
  ('dom:culture.design', 'obj:environmental_design', 'world:design/110'),
  ('dom:culture.design', 'obj:motion_design', 'world:design/110'),
  ('dom:culture.design', 'obj:brand_design', 'world:design/110'),
  ('dom:culture.design', 'obj:brand_identity', 'world:design/110'),
  ('dom:culture.design', 'obj:information_architecture', 'world:design/110'),
  ('dom:culture.design', 'obj:spatial_navigation', 'world:design/110'),
  ('dom:culture.design', 'obj:design_language', 'world:design/110'),
  ('dom:culture.design', 'obj:design_principle', 'world:design/110'),
  ('dom:culture.design', 'obj:design_system', 'world:design/110'),
  ('dom:culture.design', 'obj:affordance_design', 'world:design/110'),
  ('dom:culture.design', 'obj:design_feedback', 'world:design/110'),
  ('dom:culture.design', 'obj:user_journey', 'world:design/110'),
  ('dom:culture.design', 'obj:design_specification', 'world:design/110');
