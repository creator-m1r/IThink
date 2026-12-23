-- Рита: дерево областей мира — корень и первые уровни (Rita/docs/24-WORLD-DOMAINS.md). Узел — папка указателя
-- Rita/brain/competences/domains/<path>/index.php и данных Rita/kb/world/<path>/*.sql. Ветви наполняют свои файлы.

DELETE FROM rita_domain WHERE source = 'world:00';
DELETE FROM rita_domain_member WHERE source = 'world:00';

REPLACE INTO rita_domain (id, parent, n, path, class, concept, source) VALUES
  ('dom:world', NULL, 1, '', 'RitaDomainWorld', 'obj:world', 'world:00'),
  ('dom:science', 'dom:world', 1, 'science', 'RitaDomainScience', 'obj:science', 'world:00'),
  ('dom:technology', 'dom:world', 2, 'technology', 'RitaDomainTechnology', 'obj:artifact', 'world:00'),
  ('dom:inner', 'dom:world', 3, 'inner', 'RitaDomainInner', 'obj:inner_world', 'world:00'),
  ('dom:science.physics', 'dom:science', 1, 'science/physics', 'RitaDomainPhysics', 'obj:physics', 'world:00'),
  ('dom:science.chemistry', 'dom:science', 2, 'science/chemistry', 'RitaDomainChemistry', 'obj:chemistry', 'world:00'),
  ('dom:science.biology', 'dom:science', 3, 'science/biology', 'RitaDomainBiology', 'obj:biology', 'world:00'),
  ('dom:science.medicine', 'dom:science', 4, 'science/medicine', 'RitaDomainMedicine', 'obj:medicine', 'world:00'),
  ('dom:science.history', 'dom:science', 5, 'science/history', 'RitaDomainHistory', 'obj:history', 'world:00'),
  ('dom:science.mathematics', 'dom:science', 6, 'science/mathematics', 'RitaDomainMathematics', 'obj:mathematics', 'world:00'),
  -- История жизни на Земле — не история науки биологии: «как развивалась жизнь?» и «как развивалась биология?» — разное.
  ('dom:science.biology.life', 'dom:science.biology', 1, 'science/biology/life', 'RitaDomain', 'obj:life', 'world:00'),
  -- Круг 2 конвейера (31.10.2026): новые ветви.
  ('dom:science.astronomy', 'dom:science', 7, 'science/astronomy', 'RitaDomain', 'obj:astronomy', 'world:00'),
  ('dom:science.geography', 'dom:science', 8, 'science/geography', 'RitaDomain', 'obj:geography', 'world:00'),
  ('dom:science.biology.botany', 'dom:science.biology', 2, 'science/biology/botany', 'RitaDomain', 'obj:botany', 'world:00'),
  ('dom:science.biology.zoology', 'dom:science.biology', 3, 'science/biology/zoology', 'RitaDomain', 'obj:zoology', 'world:00'),
  ('dom:science.medicine.anatomy', 'dom:science.medicine', 1, 'science/medicine/anatomy', 'RitaDomain', 'obj:anatomy', 'world:00'),
  ('dom:technology.transport', 'dom:technology', 1, 'technology/transport', 'RitaDomain', 'obj:vehicle', 'world:00'),
  ('dom:technology.computing', 'dom:technology', 2, 'technology/computing', 'RitaDomain', 'obj:computer', 'world:00'),
  ('dom:technology.materials', 'dom:technology', 3, 'technology/materials', 'RitaDomain', 'obj:material', 'world:00'),
  ('dom:everyday', 'dom:world', 3, 'everyday', 'RitaDomain', 'obj:household', 'world:00'),
  -- Круг 3 конвейера (31.10.2026).
  ('dom:science.biology.ecology', 'dom:science.biology', 4, 'science/biology/ecology', 'RitaDomain', 'obj:ecology', 'world:00'),
  ('dom:science.linguistics', 'dom:science', 9, 'science/linguistics', 'RitaDomain', 'obj:linguistics', 'world:00'),
  ('dom:science.psychology', 'dom:science', 10, 'science/psychology', 'RitaDomain', 'obj:psychology', 'world:00'),
  ('dom:society', 'dom:world', 4, 'society', 'RitaDomain', 'obj:society', 'world:00'),
  ('dom:culture', 'dom:world', 5, 'culture', 'RitaDomain', 'obj:culture', 'world:00'),
  ('dom:technology.engineering', 'dom:technology', 4, 'technology/engineering', 'RitaDomain', 'obj:engineering', 'world:00'),
  ('dom:technology.food', 'dom:technology', 5, 'technology/food', 'RitaDomain', 'obj:food_industry', 'world:00'),
  ('dom:technology.construction', 'dom:technology', 6, 'technology/construction', 'RitaDomain', 'obj:construction_work', 'world:00'),
  -- Круг 4 конвейера (31.10.2026).
  ('dom:technology.agriculture', 'dom:technology', 7, 'technology/agriculture', 'RitaDomain', 'obj:agriculture_ind', 'world:00'),
  ('dom:everyday.cooking', 'dom:everyday', 1, 'everyday/cooking', 'RitaDomain', 'obj:cooking', 'world:00'),
  -- Круг 5 конвейера (31.10.2026): ближе к САПР МИР 4D.
  ('dom:technology.machines', 'dom:technology', 8, 'technology/machines', 'RitaDomain', 'obj:machine_elements', 'world:00'),
  ('dom:technology.hydraulics', 'dom:technology', 9, 'technology/hydraulics', 'RitaDomain', 'obj:hydraulics', 'world:00'),
  ('dom:technology.electronics', 'dom:technology', 10, 'technology/electronics', 'RitaDomain', 'obj:electronics', 'world:00'),
  ('dom:technology.furniture', 'dom:technology', 11, 'technology/furniture', 'RitaDomain', 'obj:furniture_making', 'world:00'),
  ('dom:technology.steelwork', 'dom:technology', 12, 'technology/steelwork', 'RitaDomain', 'obj:steelwork', 'world:00'),
  ('dom:technology.textile', 'dom:technology', 13, 'technology/textile', 'RitaDomain', 'obj:textile_industry', 'world:00'),
  -- Круг 6 конвейера (31.10.2026).
  ('dom:culture.sport', 'dom:culture', 1, 'culture/sport', 'RitaDomain', 'obj:physical_culture', 'world:00'),
  ('dom:science.philosophy', 'dom:science', 11, 'science/philosophy', 'RitaDomain', 'obj:philosophy', 'world:00'),
  -- Круг 7 конвейера (31.10.2026).
  ('dom:culture.painting', 'dom:culture', 2, 'culture/painting', 'RitaDomain', 'obj:painting', 'world:00'),
  ('dom:culture.music', 'dom:culture', 3, 'culture/music', 'RitaDomain', 'obj:music', 'world:00'),
  ('dom:culture.literature', 'dom:culture', 4, 'culture/literature', 'RitaDomain', 'obj:literature', 'world:00'),
  ('dom:culture.mythology', 'dom:culture', 5, 'culture/mythology', 'RitaDomain', 'obj:mifologiya', 'world:00'),
  -- Круг 10 конвейера (02.11.2026): дисциплины карты знаний, которых у Риты ещё не было (Rita/docs/49-TEACHING.md).
  ('dom:science.economics', 'dom:science', 12, 'science/economics', 'RitaDomain', 'obj:economics', 'world:00'),
  ('dom:science.law', 'dom:science', 13, 'science/law', 'RitaDomain', 'obj:jurisprudence', 'world:00'),
  ('dom:science.geology', 'dom:science', 14, 'science/geology', 'RitaDomain', 'obj:geology', 'world:00'),
  ('dom:science.sociology', 'dom:science', 15, 'science/sociology', 'RitaDomain', 'obj:sociology', 'world:00'),
  ('dom:science.pedagogy', 'dom:science', 16, 'science/pedagogy', 'RitaDomain', 'obj:pedagogy', 'world:00'),
  ('dom:science.mathematics.calculus', 'dom:science.mathematics', 1, 'science/mathematics/calculus', 'RitaDomain', 'obj:calculus', 'world:00'),
  ('dom:science.mathematics.probability', 'dom:science.mathematics', 2, 'science/mathematics/probability', 'RitaDomain', 'obj:probability_theory', 'world:00'),
  ('dom:science.biology.genetics', 'dom:science.biology', 5, 'science/biology/genetics', 'RitaDomain', 'obj:genetics', 'world:00'),
  -- Технические науки (D-293r, слово владельца 03.11.2026): механика, аналитическая механика, машиностроение, проектирование.
  ('dom:science.physics.mechanics', 'dom:science.physics', 1, 'science/physics/mechanics', 'RitaDomain', 'obj:mechanics', 'world:00'),
  ('dom:science.physics.analytical_mechanics', 'dom:science.physics.mechanics', 1, 'science/physics/mechanics/analytical', 'RitaDomain', 'obj:analytical_mechanics', 'world:00'),
  ('dom:technology.mechanical_engineering', 'dom:technology', 14, 'technology/mechanical_engineering', 'RitaDomain', 'obj:mechanical_engineering', 'world:00'),
  ('dom:technology.design_engineering', 'dom:technology', 15, 'technology/design_engineering', 'RitaDomain', 'obj:design_engineering', 'world:00'),
  -- База проектирования оборудования (D-332r): технологическое оборудование, его части, величины и связи с областями решателя.
  ('dom:technology.equipment', 'dom:technology', 16, 'technology/equipment', 'RitaDomain', 'obj:process_equipment', 'world:00');

-- Техника — всё, что сделал человек (сфера «изделие» с её родами).
REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology', 'obj:artifact', 'world:00');
