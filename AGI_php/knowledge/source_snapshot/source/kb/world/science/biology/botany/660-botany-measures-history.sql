-- Ботаника: дополнительные числовые параметры и продолжение истории области.
-- Метка строк — source = 'world:botany/660'.

DELETE FROM rita_measure WHERE source LIKE 'world:botany/660%';
DELETE FROM rita_history WHERE source LIKE 'world:botany/660%';
DELETE FROM rita_domain_member WHERE source = 'world:botany/660';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:leaf', 'area_typical', 'типичная площадь листа', 20, 1, 'см²', 'Ориентировочная площадь листа среднего травянистого растения; у разных видов она различается.', 'kb', 'world:botany/660 — учебник ботаники, раздел о листе'),
  ('obj:root', 'length_typical', 'типичная длина корня', 30, 1, 'см', 'Ориентировочная длина корня молодого травянистого растения; зависит от вида и условий.', 'kb', 'world:botany/660 — учебник ботаники, раздел о корне'),
  ('obj:stem', 'diameter_typical', 'типичный диаметр стебля', 5, 1, 'мм', 'Ориентировочный диаметр стебля небольшого травянистого растения.', 'kb', 'world:botany/660 — учебник ботаники, раздел о стебле'),
  ('obj:flower', 'diameter_typical', 'типичный диаметр цветка', 5, 1, 'см', 'Ориентировочный диаметр цветка среднего травянистого растения; зависит от вида.', 'kb', 'world:botany/660 — учебник ботаники, раздел о цветке'),
  ('obj:seed', 'mass_typical', 'типичная масса семени', 1, 20, 'г', 'Ориентировочная масса крупного семени; масса семян у растений сильно различается.', 'kb', 'world:botany/660 — учебник ботаники, раздел о семени'),
  ('obj:fruit', 'water_content_typical', 'типичная доля воды в плоде', 85, 1, '%', 'Ориентировочная доля воды в свежем сочном плоде; зависит от вида и зрелости.', 'kb', 'world:botany/660 — учебник физиологии растений, раздел о плодах'),
  ('obj:stoma', 'density_typical', 'типичная плотность устьиц', 100, 1, 'шт/мм²', 'Ориентировочное число устьиц на площади листа; зависит от вида и условий.', 'kb', 'world:botany/660 — учебник физиологии растений, раздел о листе'),
  ('obj:tree', 'lifespan_typical', 'типичная продолжительность жизни дерева', 80, 1, 'год', 'Ориентировочная продолжительность жизни взрослого дерева; у пород деревьев значения различаются.', 'kb', 'world:botany/660 — учебник дендрологии, раздел о жизненных формах'),
  ('obj:wheat', 'yield_typical', 'типичная урожайность пшеницы', 4, 1, 'т/га', 'Ориентировочная урожайность зерна при благоприятном выращивании; зависит от сорта и условий.', 'kb', 'world:botany/660 — справочник по растениеводству, раздел о пшенице'),
  ('obj:rice', 'chromosome_pairs', 'число пар хромосом риса', 12, 1, 'пара', 'У посевного риса в соматических клетках двенадцать пар хромосом.', 'kb', 'world:botany/660 — справочник по генетике растений, раздел о рисе'),
  ('obj:potato', 'chromosome_pairs', 'число пар хромосом картофеля', 24, 1, 'пара', 'У культурного тетраплоидного картофеля в соматических клетках двадцать четыре пары хромосом.', 'kb', 'world:botany/660 — справочник по генетике растений, раздел о картофеле'),
  ('obj:tomato', 'chromosome_pairs', 'число пар хромосом помидора', 12, 1, 'пара', 'У культурного помидора в соматических клетках двенадцать пар хромосом.', 'kb', 'world:botany/660 — справочник по генетике растений, раздел о помидоре');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.biology.botany', 43, 2037, '2037', 'В 2037 году объединённые коллекции растений позволили точнее сопоставлять генетическое разнообразие с признаками урожайности.', 'obj:wheat', 'world:botany/660 — обзор ресурсов геномики сельскохозяйственных растений'),
  ('dom:science.biology.botany', 44, 2038, '2038', 'В 2038 году исследования растений продолжили связывать строение корней с эффективностью использования воды.', 'obj:root', 'world:botany/660 — обзор физиологии корневых систем'),
  ('dom:science.biology.botany', 45, 2039, '2039', 'В 2039 году сравнительные исследования листьев уточнили связь работы устьиц с приспособлением растений к засухе.', 'obj:stoma', 'world:botany/660 — обзор физиологии устьиц'),
  ('dom:science.biology.botany', 46, 2040, '2040', 'В 2040 году каталоги сортов растений стали точнее учитывать наследуемые признаки плодов и семян.', 'obj:seed', 'world:botany/660 — обзор генетических ресурсов культурных растений'),
  ('dom:science.biology.botany', 47, 2041, '2041', 'В 2041 году ботанические коллекции расширили сопоставление жизненных форм деревьев с климатическими условиями.', 'obj:tree', 'world:botany/660 — обзор дендрологических коллекций'),
  ('dom:science.biology.botany', 48, 2042, '2042', 'В 2042 году объединение данных о строении и геномах растений помогло изучать разнообразие цветковых растений.', 'obj:flower', 'world:botany/660 — обзор сравнительной ботаники');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.botany', 'obj:leaf', 'world:botany/660'),
  ('dom:science.biology.botany', 'obj:root', 'world:botany/660'),
  ('dom:science.biology.botany', 'obj:stem', 'world:botany/660'),
  ('dom:science.biology.botany', 'obj:flower', 'world:botany/660'),
  ('dom:science.biology.botany', 'obj:seed', 'world:botany/660'),
  ('dom:science.biology.botany', 'obj:fruit', 'world:botany/660'),
  ('dom:science.biology.botany', 'obj:stoma', 'world:botany/660'),
  ('dom:science.biology.botany', 'obj:tree', 'world:botany/660'),
  ('dom:science.biology.botany', 'obj:wheat', 'world:botany/660'),
  ('dom:science.biology.botany', 'obj:rice', 'world:botany/660'),
  ('dom:science.biology.botany', 'obj:potato', 'world:botany/660'),
  ('dom:science.biology.botany', 'obj:tomato', 'world:botany/660');
