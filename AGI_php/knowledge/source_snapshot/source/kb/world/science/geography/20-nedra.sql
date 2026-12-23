-- География и геология: недра Земли — связи пород, минералов и полезных ископаемых, суть и факты о строении
-- земной коры; руда (понятие химии) входит в область как член и связана с минералами и полезными ископаемыми.
-- Метка строк — source = 'world:geography/20'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Геология», «Горная порода», «Минерал», «Гранит», «Песок»,
-- «Глина», «Известняк», «Нефть», «Природный газ», «Уголь», «Почва», «Полезные ископаемые», «Руда»;
-- школьные учебники географии и геологии.

DELETE FROM rita_relation WHERE source = 'world:geography/20';
DELETE FROM rita_essence WHERE source = 'world:geography/20';
DELETE FROM rita_domain_member WHERE source = 'world:geography/20';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:ore', 'is_a', 'obj:mineral_resources', NULL, 2, 'kb', 'world:geography/20', 'kb'),
  ('obj:oil', 'is_a', 'obj:mineral_resources', NULL, 2, 'kb', 'world:geography/20', 'kb'),
  ('obj:natural_gas', 'is_a', 'obj:mineral_resources', NULL, 2, 'kb', 'world:geography/20', 'kb'),
  ('obj:coal', 'is_a', 'obj:mineral_resources', NULL, 2, 'kb', 'world:geography/20', 'kb'),
  ('obj:sand', 'is_a', 'obj:mineral_resources', NULL, 2, 'kb', 'world:geography/20', 'kb'),
  ('obj:clay', 'is_a', 'obj:mineral_resources', NULL, 2, 'kb', 'world:geography/20', 'kb'),
  ('obj:limestone', 'is_a', 'obj:mineral_resources', NULL, 2, 'kb', 'world:geography/20', 'kb'),
  ('obj:ore', 'made_of', 'obj:mineral', NULL, 1, 'kb', 'world:geography/20', 'kb'),
  ('obj:granite', 'made_of', 'obj:mineral', NULL, 1, 'kb', 'world:geography/20', 'kb'),
  ('obj:sand', 'made_of', 'obj:mineral', NULL, 1, 'kb', 'world:geography/20', 'kb'),
  ('obj:clay', 'made_of', 'obj:mineral', NULL, 1, 'kb', 'world:geography/20', 'kb'),
  ('obj:limestone', 'made_of', 'obj:mineral', NULL, 1, 'kb', 'world:geography/20', 'kb'),
  ('obj:soil', 'has_part', 'obj:water', NULL, 2, 'kb', 'world:geography/20', 'kb'),
  ('obj:soil', 'has_part', 'obj:air', NULL, 3, 'kb', 'world:geography/20', 'kb'),
  ('obj:coal', 'used_for', 'act:keep_warm', NULL, 1, 'kb', 'world:geography/20', 'kb'),
  ('obj:natural_gas', 'used_for', 'act:cook', NULL, 1, 'kb', 'world:geography/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:geology', 3, 'fact', 'fact', '', 'Геологи определяют возраст горных пород по остаткам организмов и по радиоактивному распаду минералов.', 'world:geography/20'),
  ('obj:rock', 3, 'fact', 'fact', '', 'Магматические породы образуются при застывании магмы, осадочные — при накоплении и уплотнении осадков, метаморфические — при изменении пород под действием давления и температуры.', 'world:geography/20'),
  ('obj:mineral', 3, 'fact', 'fact', '', 'Твёрдость минерала определяют по шкале Мооса: тальк занимает в ней первое место, а алмаз — десятое.', 'world:geography/20'),
  ('obj:granite', 4, 'fact', 'fact', '', 'Гранит образуется при медленном застывании магмы в глубине земной коры, поэтому его зёрна крупные.', 'world:geography/20'),
  ('obj:sand', 3, 'fact', 'fact', '', 'Песок состоит в основном из мелких зёрен кварца и других устойчивых к разрушению минералов.', 'world:geography/20'),
  ('obj:clay', 3, 'fact', 'fact', '', 'Глина образуется при выветривании горных пород и уплотнении их мелких частиц.', 'world:geography/20'),
  ('obj:limestone', 4, 'fact', 'fact', '', 'Известняк часто образуется из остатков морских организмов с известковым скелетом.', 'world:geography/20'),
  ('obj:oil', 3, 'fact', 'fact', '', 'Нефть залегает в порах и трещинах горных пород и часто встречается вместе с природным газом.', 'world:geography/20'),
  ('obj:natural_gas', 3, 'fact', 'fact', '', 'Основной компонент природного газа — метан; поэтому большинство природных газов легче воздуха и при утечке поднимается вверх.', 'world:geography/20'),
  ('obj:coal', 3, 'fact', 'fact', '', 'Уголь залегает пластами среди осадочных горных пород.', 'world:geography/20'),
  ('obj:soil', 3, 'fact', 'fact', '', 'Почва состоит из минеральных частиц, органического вещества, воды и воздуха.', 'world:geography/20'),
  ('obj:mineral_resources', 3, 'fact', 'fact', '', 'Полезные ископаемые делят на горючие, рудные и строительные.', 'world:geography/20'),
  ('obj:ore', 3, 'fact', 'fact', '', 'Руду добывают в шахтах и карьерах, а затем обогащают, отделяя полезный минерал от пустой породы.', 'world:geography/20');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geography', 'obj:ore', 'world:geography/20'),
  ('dom:science.geography', 'obj:mineral_resources', 'world:geography/20'),
  ('dom:science.geography', 'obj:mineral', 'world:geography/20'),
  ('dom:science.geography', 'obj:rock', 'world:geography/20'),
  ('dom:science.geography', 'obj:granite', 'world:geography/20'),
  ('dom:science.geography', 'obj:sand', 'world:geography/20'),
  ('dom:science.geography', 'obj:clay', 'world:geography/20'),
  ('dom:science.geography', 'obj:limestone', 'world:geography/20'),
  ('dom:science.geography', 'obj:oil', 'world:geography/20'),
  ('dom:science.geography', 'obj:natural_gas', 'world:geography/20'),
  ('dom:science.geography', 'obj:coal', 'world:geography/20'),
  ('dom:science.geography', 'obj:soil', 'world:geography/20');
