-- Быт: кулинария — события тепловой обработки и причинные связи между ними.
-- Жарка мяса и корочка, варка яйца и свёртывание белка, выпечка пирога и румяная корка,
-- растворение соли и солёный суп, варка крупы и густая каша, скисание молока без холодильника,
-- варка макарон и компота, жарка блина, добавление специи.
-- Понятия и часть событий созданы в 10-concepts.sql; здесь события продолжают их цепочки.
-- Метка строк — source = 'world:cooking/30'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники сведений: Большая российская энциклопедия, статьи «Кулинария», «Жарение», «Варка»,
-- «Выпечка», «Денатурация», «Растворение», «Крупа», «Скисание молока»; учебник «Технология
-- приготовления пищи», разделы о тепловой обработке мяса, яиц, каш, макаронных изделий и теста.

DELETE FROM rita_event WHERE source = 'world:cooking/30';
DELETE FROM rita_causal WHERE source = 'world:cooking/30';
DELETE FROM rita_wordform_exception WHERE lemma = 'печь' AND gram = 'acc_sg';

-- Большой словарь не даёт винительного падежа слова «печь» (он совпадает с именительным), а форма нужна
-- событию «кто-то ставит тесто в печь». Родительный и другие падежи словаря не трогаем.
REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('печь', 'acc_sg', 'печь', 'винительный падеж единственного числа совпадает с именительным');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:cooking_meat_on_pan30', 'word:кто-то', 'sg', 'класть/положить', 'мясо:acc_sg на сковорода:acc_sg', 0, NULL, 'world:cooking/30'),
  ('ev:cooking_meat_fries30', 'obj:meat', 'sg', 'жариться/поджариться', 'на сковорода:prep_sg', 0, NULL, 'world:cooking/30'),
  ('ev:cooking_meat_browns30', 'obj:meat', 'sg', 'румяниться/подрумяниться', '', 0, 'румяный', 'world:cooking/30'),
  ('ev:cooking_crust_forms30', 'word:корочка', 'sg', 'появляться/появиться', 'на мясо:prep_sg', 0, NULL, 'world:cooking/30'),
  ('ev:cooking_egg_boils30', 'obj:egg', 'sg', 'вариться/свариться', 'в вода:prep_sg', 0, NULL, 'world:cooking/30'),
  ('ev:cooking_protein_coagulates30', 'obj:protein', 'sg', 'сворачиваться/свернуться', 'при варка:prep_sg', 0, NULL, 'world:cooking/30'),
  ('ev:cooking_dough_into_oven30', 'word:кто-то', 'sg', 'ставить/поставить', 'тесто:acc_sg в печь:acc_sg', 0, NULL, 'world:cooking/30'),
  ('ev:cooking_pie_bakes30', 'obj:pie', 'sg', 'печься/испечься', '', 0, NULL, 'world:cooking/30'),
  ('ev:cooking_pie_browns30', 'obj:pie', 'sg', 'румяниться/подрумяниться', '', 0, 'румяный', 'world:cooking/30'),
  ('ev:cooking_cook_salts_soup30', 'obj:cook', 'sg', 'солить/посолить', 'суп:acc_sg', 0, NULL, 'world:cooking/30'),
  ('ev:cooking_salt_dissolves30', 'obj:table_salt', 'sg', 'растворяться/раствориться', 'в вода:prep_sg', 0, NULL, 'world:cooking/30'),
  ('ev:cooking_soup_salty30', 'obj:soup', 'sg', 'становиться/стать', 'солёный:ins_sg_m', 0, 'солёный', 'world:cooking/30'),
  ('ev:cooking_cereal_boils30', 'word:крупа', 'sg', 'вариться/свариться', 'в вода:prep_sg', 0, NULL, 'world:cooking/30'),
  ('ev:cooking_porridge_thickens30', 'obj:porridge', 'sg', 'густеть/загустеть', '', 0, 'густой', 'world:cooking/30'),
  ('ev:cooking_milk_warm_room30', 'obj:milk', 'sg', 'стоять/простоять', 'без холодильник:gen_sg', 0, NULL, 'world:cooking/30'),
  ('ev:cooking_pasta_boils30', 'obj:pasta', 'pl', 'вариться/свариться', 'в вода:prep_sg', 0, 'мягкий', 'world:cooking/30'),
  ('ev:cooking_compote_boils30', 'obj:compote', 'sg', 'вариться/свариться', 'в вода:prep_sg', 0, NULL, 'world:cooking/30'),
  ('ev:cooking_batter_poured30', 'word:кто-то', 'sg', 'наливать/налить', 'тесто:acc_sg на сковорода:acc_sg', 0, NULL, 'world:cooking/30'),
  ('ev:cooking_pancake_fries30', 'obj:pancake', 'sg', 'жариться/поджариться', 'на сковорода:prep_sg', 0, NULL, 'world:cooking/30'),
  ('ev:cooking_pancake_browns30', 'obj:pancake', 'sg', 'румяниться/подрумяниться', '', 0, 'румяный', 'world:cooking/30'),
  ('ev:cooking_spice_added30', 'word:кто-то', 'sg', 'добавлять/добавить', 'специя:acc_sg в суп:acc_sg', 0, NULL, 'world:cooking/30'),
  ('ev:cooking_soup_aromatic30', 'obj:soup', 'sg', 'становиться/стать', 'ароматный:ins_sg_m', 0, 'ароматный', 'world:cooking/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:cooking_meat_on_pan30', 'ev:cooking_meat_fries30', 1, 'world:cooking/30'),
  ('ev:cooking_meat_fries30', 'ev:cooking_meat_browns30', 1, 'world:cooking/30'),
  ('ev:cooking_meat_fries30', 'ev:cooking_crust_forms30', 2, 'world:cooking/30'),
  ('ev:water_boils', 'ev:cooking_egg_boils30', 1, 'world:cooking/30'),
  ('ev:cooking_egg_boils30', 'ev:chem_protein_heats80', 1, 'world:cooking/30'),
  ('ev:cooking_egg_boils30', 'ev:cooking_protein_coagulates30', 1, 'world:cooking/30'),
  ('ev:chem_protein_heats80', 'ev:cooking_protein_coagulates30', 2, 'world:cooking/30'),
  ('ev:cooking_dough_into_oven30', 'ev:cooking_pie_bakes30', 1, 'world:cooking/30'),
  ('ev:cooking_pie_bakes30', 'ev:cooking_pie_browns30', 1, 'world:cooking/30'),
  ('ev:cooking_cook_salts_soup30', 'ev:cooking_salt_dissolves30', 1, 'world:cooking/30'),
  ('ev:cooking_salt_dissolves30', 'ev:cooking_soup_salty30', 1, 'world:cooking/30'),
  ('ev:water_boils', 'ev:cooking_cereal_boils30', 2, 'world:cooking/30'),
  ('ev:cooking_cereal_boils30', 'ev:cooking_porridge_thickens30', 1, 'world:cooking/30'),
  ('ev:cooking_milk_warm_room30', 'ev:milk_sours', 1, 'world:cooking/30'),
  ('ev:water_boils', 'ev:cooking_pasta_boils30', 3, 'world:cooking/30'),
  ('ev:water_boils', 'ev:cooking_compote_boils30', 4, 'world:cooking/30'),
  ('ev:cooking_batter_poured30', 'ev:cooking_pancake_fries30', 1, 'world:cooking/30'),
  ('ev:cooking_pancake_fries30', 'ev:cooking_pancake_browns30', 1, 'world:cooking/30'),
  ('ev:cooking_spice_added30', 'ev:cooking_soup_aromatic30', 1, 'world:cooking/30');
