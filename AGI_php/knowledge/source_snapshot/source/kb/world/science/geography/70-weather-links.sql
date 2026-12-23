-- География: явления погоды — понятия, их место в мире, вещество и принадлежность области. Метка строк —
-- source = 'world:geography/70'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Изморозь», «Морось», «Ливень», «Снегопад», «Позёмка»,
-- «Циклон», «Антициклон», «Тропический циклон», «Муссон», «Бриз»; школьные учебники географии.

DELETE FROM rita_concept WHERE source = 'world:geography/70';
DELETE FROM rita_relation WHERE source = 'world:geography/70';
DELETE FROM rita_essence WHERE source = 'world:geography/70';
DELETE FROM rita_domain_member WHERE source = 'world:geography/70';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:rime', 'object', 'изморозь', '', '', 'f', 'kb', 'world:geography/70', 'kb', NULL),
  ('obj:drizzle', 'object', 'морось', '', '', 'f', 'kb', 'world:geography/70', 'kb', NULL),
  ('obj:downpour', 'object', 'ливень', '', '', 'm', 'kb', 'world:geography/70', 'kb', NULL),
  ('obj:snowfall', 'object', 'снегопад', '', '', 'm', 'kb', 'world:geography/70', 'kb', NULL),
  ('obj:drifting_snow', 'object', 'позёмка', '', '', 'f', 'kb', 'world:geography/70', 'kb', NULL),
  ('obj:cyclone', 'object', 'циклон', '', '', 'm', 'kb', 'world:geography/70', 'kb', NULL),
  ('obj:anticyclone', 'object', 'антициклон', '', '', 'm', 'kb', 'world:geography/70', 'kb', NULL),
  ('obj:typhoon', 'object', 'тайфун', '', '', 'm', 'kb', 'world:geography/70', 'kb', NULL),
  ('obj:monsoon', 'object', 'муссон', '', '', 'm', 'kb', 'world:geography/70', 'kb', NULL),
  ('obj:breeze', 'object', 'бриз', '', '', 'm', 'kb', 'world:geography/70', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:rime', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geography/70', 'kb'),
  ('obj:drizzle', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geography/70', 'kb'),
  ('obj:downpour', 'is_a', 'obj:rain', NULL, 1, 'kb', 'world:geography/70', 'kb'),
  ('obj:snowfall', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geography/70', 'kb'),
  ('obj:drifting_snow', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geography/70', 'kb'),
  ('obj:cyclone', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geography/70', 'kb'),
  ('obj:anticyclone', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geography/70', 'kb'),
  ('obj:typhoon', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geography/70', 'kb'),
  ('obj:typhoon', 'is_a', 'obj:cyclone', NULL, 2, 'kb', 'world:geography/70', 'kb'),
  ('obj:monsoon', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geography/70', 'kb'),
  ('obj:monsoon', 'is_a', 'obj:wind', NULL, 2, 'kb', 'world:geography/70', 'kb'),
  ('obj:breeze', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geography/70', 'kb'),
  ('obj:breeze', 'is_a', 'obj:wind', NULL, 2, 'kb', 'world:geography/70', 'kb'),
  ('obj:rime', 'made_of', 'obj:ice', NULL, 1, 'kb', 'world:geography/70', 'kb'),
  ('obj:drizzle', 'made_of', 'obj:water', NULL, 1, 'kb', 'world:geography/70', 'kb'),
  ('obj:downpour', 'made_of', 'obj:water', NULL, 1, 'kb', 'world:geography/70', 'kb'),
  ('obj:snowfall', 'made_of', 'obj:snow', NULL, 1, 'kb', 'world:geography/70', 'kb'),
  ('obj:drifting_snow', 'made_of', 'obj:snow', NULL, 1, 'kb', 'world:geography/70', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:rime', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'изморозь — рыхлый слой ледяных кристаллов, который образуется на ветвях, проводах и других предметах при морозе из переохлаждённых капель тумана', 'world:geography/70'),
  ('obj:rime', 2, 'fact', 'fact', '', 'Изморозь нарастает при слабом ветре и морозе, когда в воздухе много переохлаждённых капель.', 'world:geography/70'),
  ('obj:drizzle', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'морось — очень мелкий дождь из капель небольшого размера, которые медленно падают', 'world:geography/70'),
  ('obj:drizzle', 2, 'fact', 'fact', '', 'Морось часто выпадает из слоистых облаков и снижает видимость.', 'world:geography/70'),
  ('obj:downpour', 1, 'essential', 'is_a', 'obj:rain', 'ливень — сильный дождь, при котором за короткое время выпадает много воды', 'world:geography/70'),
  ('obj:downpour', 2, 'fact', 'fact', '', 'Ливни обычно связаны с мощными кучево-дождевыми облаками.', 'world:geography/70'),
  ('obj:snowfall', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'снегопад — выпадение снега из облаков', 'world:geography/70'),
  ('obj:snowfall', 2, 'fact', 'fact', '', 'Снегопад создаёт снежный покров, который защищает почву от сильного промерзания.', 'world:geography/70'),
  ('obj:drifting_snow', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'позёмка — перенос снега ветром над самой поверхностью земли', 'world:geography/70'),
  ('obj:drifting_snow', 2, 'fact', 'fact', '', 'Позёмка поднимает снег невысоко, но ухудшает видимость на дорогах.', 'world:geography/70'),
  ('obj:cyclone', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'циклон — область низкого атмосферного давления, в которой воздух движется по спирали к центру', 'world:geography/70'),
  ('obj:cyclone', 2, 'fact', 'fact', '', 'С циклонами связаны облачность, осадки и усиление ветра.', 'world:geography/70'),
  ('obj:anticyclone', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'антициклон — область высокого атмосферного давления с нисходящим движением воздуха', 'world:geography/70'),
  ('obj:anticyclone', 2, 'fact', 'fact', '', 'В антициклоне обычно стоит ясная и сухая погода.', 'world:geography/70'),
  ('obj:typhoon', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'тайфун — тропический циклон над тёплым океаном, который сопровождается сильным ветром и ливнями', 'world:geography/70'),
  ('obj:typhoon', 2, 'fact', 'fact', '', 'Название «тайфун» принято для тропических циклонов в западной части Тихого океана.', 'world:geography/70'),
  ('obj:monsoon', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'муссон — сезонный ветер, который два раза в год меняет направление на противоположное', 'world:geography/70'),
  ('obj:monsoon', 2, 'fact', 'fact', '', 'Летний муссон приносит влажный воздух с океана, а зимний — сухой воздух с суши.', 'world:geography/70'),
  ('obj:breeze', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'бриз — слабый ветер, который днём дует с моря на сушу, а ночью — с суши на море', 'world:geography/70'),
  ('obj:breeze', 2, 'fact', 'fact', '', 'Бриз возникает потому, что суша и вода нагреваются и остывают с разной скоростью.', 'world:geography/70');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geography', 'obj:rime', 'world:geography/70'),
  ('dom:science.geography', 'obj:drizzle', 'world:geography/70'),
  ('dom:science.geography', 'obj:downpour', 'world:geography/70'),
  ('dom:science.geography', 'obj:snowfall', 'world:geography/70'),
  ('dom:science.geography', 'obj:drifting_snow', 'world:geography/70'),
  ('dom:science.geography', 'obj:cyclone', 'world:geography/70'),
  ('dom:science.geography', 'obj:anticyclone', 'world:geography/70'),
  ('dom:science.geography', 'obj:typhoon', 'world:geography/70'),
  ('dom:science.geography', 'obj:monsoon', 'world:geography/70'),
  ('dom:science.geography', 'obj:breeze', 'world:geography/70'),
  ('dom:science.geography', 'obj:rain', 'world:geography/70'),
  ('dom:science.geography', 'obj:snow', 'world:geography/70'),
  ('dom:science.geography', 'obj:wind', 'world:geography/70'),
  ('dom:science.geography', 'obj:storm', 'world:geography/70'),
  ('dom:science.geography', 'obj:thunder', 'world:geography/70'),
  ('dom:science.geography', 'obj:lightning', 'world:geography/70'),
  ('dom:science.geography', 'obj:rainbow', 'world:geography/70'),
  ('dom:science.geography', 'obj:cloud', 'world:geography/70');
