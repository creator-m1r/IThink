-- Океаны и моря: вода океана — глубина, гидростатическое давление, прозрачность и свет в толще воды, планктон,
-- морской лёд и океанское дно; связи свойств морской воды с величинами. Метка строк — source = 'world:geography/120'.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Мировой океан», «Морская вода», «Планктон», «Морской лёд»;
-- школьные учебники географии и физики (рельеф океанского дна, гидростатическое давление, свет в толще воды).

DELETE FROM rita_concept WHERE source = 'world:geography/120';
DELETE FROM rita_relation WHERE source = 'world:geography/120';
DELETE FROM rita_essence WHERE source = 'world:geography/120';
DELETE FROM rita_domain_member WHERE source = 'world:geography/120';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:depth', 'object', 'глубина', '', '', 'f', 'kb', 'world:geography/120', 'kb', NULL),
  ('obj:hydrostatic_pressure', 'object', 'давление', 'гидростатический', '', 'n', 'kb', 'world:geography/120', 'kb', NULL),
  ('obj:water_transparency', 'object', 'прозрачность', '', '', 'f', 'kb', 'world:geography/120', 'kb', NULL),
  ('obj:plankton', 'object', 'планктон', '', '', 'm', 'kb', 'world:geography/120', 'kb', NULL),
  ('obj:sea_ice', 'object', 'лёд', 'морской', '', 'm', 'kb', 'world:geography/120', 'kb', NULL),
  ('obj:ocean_floor', 'object', 'дно', 'океанский', '', 'n', 'kb', 'world:geography/120', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:depth', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:geography/120', 'kb'),
  ('obj:hydrostatic_pressure', 'is_a', 'obj:pressure', NULL, 1, 'kb', 'world:geography/120', 'kb'),
  ('obj:water_transparency', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:geography/120', 'kb'),
  ('obj:plankton', 'is_a', 'obj:nat_community', NULL, 1, 'kb', 'world:geography/120', 'kb'),
  ('obj:sea_ice', 'is_a', 'obj:ice', NULL, 1, 'kb', 'world:geography/120', 'kb'),
  ('obj:ocean_floor', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geography/120', 'kb'),
  ('obj:ocean', 'has_quality', 'obj:depth', NULL, 1, 'kb', 'world:geography/120', 'kb'),
  ('obj:world_ocean', 'has_quality', 'obj:depth', NULL, 1, 'kb', 'world:geography/120', 'kb'),
  ('obj:sea_shelf', 'has_quality', 'obj:depth', NULL, 1, 'kb', 'world:geography/120', 'kb'),
  ('obj:sea_water', 'has_quality', 'obj:hydrostatic_pressure', NULL, 1, 'kb', 'world:geography/120', 'kb'),
  ('obj:sea_water', 'has_quality', 'obj:water_transparency', NULL, 1, 'kb', 'world:geography/120', 'kb'),
  ('obj:sea_water', 'has_quality', 'obj:salinity', NULL, 1, 'kb', 'world:geography/120', 'kb'),
  ('obj:sea_water', 'has_quality', 'obj:temperature', NULL, 1, 'kb', 'world:geography/120', 'kb'),
  ('obj:sea_water', 'has_quality', 'obj:density', NULL, 1, 'kb', 'world:geography/120', 'kb'),
  ('obj:sea_ice', 'has_quality', 'obj:temperature', NULL, 1, 'kb', 'world:geography/120', 'kb'),
  ('obj:plankton', 'lives_in', 'obj:sea_water', NULL, 1, 'kb', 'world:geography/120', 'kb'),
  ('obj:plankton', 'has_part', 'obj:algae', NULL, 1, 'kb', 'world:geography/120', 'kb'),
  ('obj:ocean_floor', 'part_of', 'obj:ocean', NULL, 1, 'kb', 'world:geography/120', 'kb'),
  ('obj:ocean_floor', 'made_of', 'obj:rock', NULL, 1, 'kb', 'world:geography/120', 'kb'),
  ('obj:ocean_floor', 'has_quality', 'obj:depth', NULL, 1, 'kb', 'world:geography/120', 'kb'),
  ('obj:sea_ice', 'part_of', 'obj:ocean', NULL, 1, 'kb', 'world:geography/120', 'kb'),
  ('obj:sea_ice', 'made_of', 'obj:water', NULL, 1, 'kb', 'world:geography/120', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:depth', 1, 'essential', 'is_a', 'obj:physical_quantity', 'глубина — расстояние от поверхности воды до дна или до выбранного уровня в её толще', 'world:geography/120'),
  ('obj:depth', 2, 'fact', 'fact', '', 'Глубину измеряют эхолотом, который посылает звуковой сигнал ко дну и принимает его отражение.', 'world:geography/120'),
  ('obj:hydrostatic_pressure', 1, 'essential', 'is_a', 'obj:pressure', 'гидростатическое давление — давление, которое создаёт столб воды на данной глубине', 'world:geography/120'),
  ('obj:hydrostatic_pressure', 2, 'fact', 'fact', '', 'С глубиной гидростатическое давление растёт: примерно на каждые десять метров глубины оно увеличивается на одну атмосферу.', 'world:geography/120'),
  ('obj:water_transparency', 1, 'essential', 'is_a', 'obj:physical_quantity', 'прозрачность — свойство воды пропускать свет; оно зависит от взвешенных частиц и растворённых веществ', 'world:geography/120'),
  ('obj:water_transparency', 2, 'fact', 'fact', '', 'Верхний освещённый слой воды, где возможен фотосинтез, простирается примерно до двухсот метров, а глубже света становится очень мало.', 'world:geography/120'),
  ('obj:plankton', 1, 'essential', 'is_a', 'obj:nat_community', 'планктон — совокупность мелких организмов, которые живут в толще воды и переносятся течением', 'world:geography/120'),
  ('obj:plankton', 2, 'fact', 'fact', '', 'Планктон служит пищей многих морских животных, а фитопланктон выделяет кислород при фотосинтезе.', 'world:geography/120'),
  ('obj:sea_ice', 1, 'essential', 'is_a', 'obj:ice', 'морской лёд — лёд, который образуется при замерзании морской воды', 'world:geography/120'),
  ('obj:sea_ice', 2, 'fact', 'fact', '', 'Морской лёд покрывает значительную часть Северного Ледовитого океана и его морей.', 'world:geography/120'),
  ('obj:ocean_floor', 1, 'essential', 'is_a', 'obj:landform', 'океанское дно — поверхность земной коры под водами океана с хребтами, впадинами и равнинами', 'world:geography/120'),
  ('obj:ocean_floor', 2, 'fact', 'fact', '', 'Рельеф океанского дна изучают эхолотом, который измеряет глубину по отражению звука, и сейсмическими методами.', 'world:geography/120');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geography', 'obj:depth', 'world:geography/120'),
  ('dom:science.geography', 'obj:hydrostatic_pressure', 'world:geography/120'),
  ('dom:science.geography', 'obj:water_transparency', 'world:geography/120'),
  ('dom:science.geography', 'obj:plankton', 'world:geography/120'),
  ('dom:science.geography', 'obj:sea_ice', 'world:geography/120'),
  ('dom:science.geography', 'obj:ocean_floor', 'world:geography/120');
