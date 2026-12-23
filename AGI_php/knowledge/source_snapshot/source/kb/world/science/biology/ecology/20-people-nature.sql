-- Экология, задача 2: связи «человек и природа» — части и назначение понятий, дополнительные проверенные факты,
-- события с причинами и следствиями (загрязнение воздуха и почвы, кислотный дождь, утрата местообитаний, вымирание,
-- переработка, компостирование, очистка воды, парниковый эффект, лесовосстановление). Сами понятия созданы в
-- 10-concepts.sql (одно понятие — один владелец), здесь — только связи, суть-факты, события и членство.
-- Метка строк — source = 'world:ecology/20'.
-- Источники: Большая российская энциклопедия, статьи «Экология», «Загрязнение окружающей среды», «Отходы»,
-- «Переработка отходов», «Вторичное сырьё», «Заповедник», «Охрана природы», «Красная книга», «Вымирание»,
-- «Парниковый эффект», «Озоновый слой», «Кислотные дожди», «Круговорот веществ», «Биоразнообразие»,
-- «Лесовосстановление»; учебник биологии для 9 класса, разделы об экологии и охране природы.

DELETE FROM rita_relation WHERE source = 'world:ecology/20';
DELETE FROM rita_essence WHERE source = 'world:ecology/20';
DELETE FROM rita_event WHERE source = 'world:ecology/20';
DELETE FROM rita_causal WHERE source = 'world:ecology/20';
DELETE FROM rita_domain_member WHERE source = 'world:ecology/20';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:ecology', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:ecology/20', 'kb'),
  ('obj:habitat', 'has_part', 'obj:water', NULL, 1, 'kb', 'world:ecology/20', 'kb'),
  ('obj:habitat', 'has_part', 'obj:air', NULL, 2, 'kb', 'world:ecology/20', 'kb'),
  ('obj:habitat', 'has_part', 'obj:soil', NULL, 3, 'kb', 'world:ecology/20', 'kb'),
  ('obj:organism', 'lives_in', 'obj:habitat', NULL, 1, 'kb', 'world:ecology/20', 'kb'),
  ('obj:secondary_raw_material', 'made_from', 'obj:waste', NULL, 1, 'kb', 'world:ecology/20', 'kb'),
  ('obj:secondary_raw_material', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:ecology/20', 'kb'),
  ('obj:nature_reserve', 'used_for', 'act:learn_new', NULL, 1, 'kb', 'world:ecology/20', 'kb'),
  ('obj:nature_protection', 'has_part', 'obj:nature_reserve', 1, 1, 'kb', 'world:ecology/20', 'kb'),
  ('obj:nature_protection', 'has_part', 'obj:reforestation', 2, 2, 'kb', 'world:ecology/20', 'kb'),
  ('obj:nature_protection', 'has_part', 'obj:treatment_facility', 3, 3, 'kb', 'world:ecology/20', 'kb'),
  ('obj:nature_protection', 'has_part', 'obj:waste_sorting', 4, 4, 'kb', 'world:ecology/20', 'kb'),
  ('obj:nature_protection', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:ecology/20', 'kb'),
  ('obj:red_book', 'part_of', 'obj:nature_protection', NULL, 1, 'kb', 'world:ecology/20', 'kb'),
  ('obj:red_book', 'used_for', 'act:learn_new', NULL, 1, 'kb', 'world:ecology/20', 'kb'),
  ('obj:extinction', 'part_of', 'obj:evolution', NULL, 1, 'kb', 'world:ecology/20', 'kb'),
  ('obj:greenhouse_effect', 'part_of', 'obj:nature', NULL, 1, 'kb', 'world:ecology/20', 'kb'),
  ('obj:ozone_layer', 'part_of', 'obj:nature', NULL, 1, 'kb', 'world:ecology/20', 'kb'),
  ('obj:reforestation', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:ecology/20', 'kb'),
  ('obj:compost', 'made_from', 'obj:waste', NULL, 1, 'kb', 'world:ecology/20', 'kb'),
  ('obj:compost', 'used_for', 'act:grow', NULL, 1, 'kb', 'world:ecology/20', 'kb'),
  ('obj:compost', 'part_of', 'obj:substance_cycle', NULL, 1, 'kb', 'world:ecology/20', 'kb'),
  ('obj:substance_cycle', 'has_part', 'obj:photosynthesis', NULL, 1, 'kb', 'world:ecology/20', 'kb'),
  ('obj:biodiversity', 'has_part', 'obj:species', NULL, 1, 'kb', 'world:ecology/20', 'kb'),
  ('obj:waste_sorting', 'part_of', 'obj:recycling', NULL, 1, 'kb', 'world:ecology/20', 'kb'),
  ('obj:treatment_facility', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:ecology/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:ecology', 3, 'fact', 'fact', '', 'Экология опирается на наблюдения, измерения и опыты в природе и в лаборатории.', 'world:ecology/20 — Большая российская энциклопедия, статья «Экология»'),
  ('obj:habitat', 3, 'fact', 'fact', '', 'Среда обитания даёт организму воду, воздух, пищу и место для жизни.', 'world:ecology/20 — Большая российская энциклопедия, статья «Среда обитания»'),
  ('obj:pollution', 3, 'fact', 'fact', '', 'Загрязнение бывает химическим, физическим и биологическим.', 'world:ecology/20 — Большая российская энциклопедия, статья «Загрязнение окружающей среды»'),
  ('obj:waste', 3, 'fact', 'fact', '', 'Опасные отходы требуют особого сбора и обезвреживания.', 'world:ecology/20 — Большая российская энциклопедия, статья «Отходы»'),
  ('obj:recycling', 3, 'fact', 'fact', '', 'Переработка экономит сырьё и уменьшает площадь свалок.', 'world:ecology/20 — Большая российская энциклопедия, статья «Переработка отходов»'),
  ('obj:secondary_raw_material', 3, 'fact', 'fact', '', 'Использование вторичного сырья сокращает расход природных ресурсов.', 'world:ecology/20 — Большая российская энциклопедия, статья «Вторичное сырьё»'),
  ('obj:nature_reserve', 3, 'fact', 'fact', '', 'В заповедниках запрещены охота, рубка леса и другие виды хозяйственной деятельности.', 'world:ecology/20 — Большая российская энциклопедия, статья «Заповедник»'),
  ('obj:nature_protection', 3, 'fact', 'fact', '', 'Охрана природы опирается на законы, научные исследования и работу заповедников.', 'world:ecology/20 — Большая российская энциклопедия, статья «Охрана природы»'),
  ('obj:red_book', 3, 'fact', 'fact', '', 'Международную Красную книгу ведёт Всемирный союз охраны природы.', 'world:ecology/20 — Большая российская энциклопедия, статья «Красная книга»'),
  ('obj:extinction', 3, 'fact', 'fact', '', 'После вымирания вида его нельзя восстановить.', 'world:ecology/20 — Большая российская энциклопедия, статья «Вымирание»'),
  ('obj:greenhouse_effect', 3, 'fact', 'fact', '', 'Углекислый газ, метан и водяной пар усиливают парниковый эффект.', 'world:ecology/20 — Большая российская энциклопедия, статья «Парниковый эффект»'),
  ('obj:ozone_layer', 3, 'fact', 'fact', '', 'Озоновый слой поглощает большую часть жёсткого ультрафиолетового излучения Солнца.', 'world:ecology/20 — Большая российская энциклопедия, статья «Озоновый слой»'),
  ('obj:acid_rain', 3, 'fact', 'fact', '', 'Кислотные дожди повреждают листья растений и повышают кислотность водоёмов.', 'world:ecology/20 — Большая российская энциклопедия, статья «Кислотные дожди»'),
  ('obj:treatment_facility', 3, 'fact', 'fact', '', 'Очистные сооружения строят для сточных вод и для промышленных выбросов.', 'world:ecology/20 — Большая российская энциклопедия, статья «Очистные сооружения»'),
  ('obj:compost', 3, 'fact', 'fact', '', 'Компост созревает под действием бактерий и грибов.', 'world:ecology/20 — учебник биологии, 9 класс'),
  ('obj:substance_cycle', 3, 'fact', 'fact', '', 'Круговорот веществ возвращает химические элементы в почву, воду и воздух.', 'world:ecology/20 — Большая российская энциклопедия, статья «Круговорот веществ»'),
  ('obj:biodiversity', 3, 'fact', 'fact', '', 'Биоразнообразие включает разнообразие видов, генов и сообществ живых организмов.', 'world:ecology/20 — Большая российская энциклопедия, статья «Биоразнообразие»'),
  ('obj:reforestation', 3, 'fact', 'fact', '', 'Для лесовосстановления высаживают саженцы и создают условия для естественного возобновления леса.', 'world:ecology/20 — Большая российская энциклопедия, статья «Лесовосстановление»'),
  ('obj:waste_sorting', 3, 'fact', 'fact', '', 'Раздельный сбор требует отдельных контейнеров для разных видов отходов.', 'world:ecology/20 — Большая российская энциклопедия, статья «Раздельный сбор мусора»');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:eco_factory_emits_smoke', 'obj:factory', 'sg', 'выбрасывать/выбросить', 'дым:acc_sg', 0, NULL, 'world:ecology/20'),
  ('ev:eco_pollution_spreads', 'obj:pollution', 'sg', 'распространяться', '', 0, NULL, 'world:ecology/20'),
  ('ev:eco_air_dirty', 'obj:air', 'sg', 'становиться/стать', 'грязный:ins_sg_m', 0, 'грязный', 'world:ecology/20'),
  ('ev:eco_acid_rain_falls', 'obj:acid_rain', 'sg', 'выпадать/выпасть', '', 1, NULL, 'world:ecology/20'),
  ('ev:eco_forest_damaged', 'obj:forest', 'sg', 'страдать/пострадать', '', 0, NULL, 'world:ecology/20'),
  ('ev:eco_forest_cut', 'word:кто-то', 'sg', 'вырубать/вырубить', 'лес:acc_sg', 0, NULL, 'world:ecology/20'),
  ('ev:eco_habitat_lost', 'obj:habitat', 'sg', 'исчезать/исчезнуть', '', 0, NULL, 'world:ecology/20'),
  ('ev:eco_species_disappears', 'obj:species', 'pl', 'исчезать/исчезнуть', '', 0, NULL, 'world:ecology/20'),
  ('ev:eco_biodiversity_falls', 'obj:biodiversity', 'sg', 'уменьшаться/уменьшиться', '', 0, NULL, 'world:ecology/20'),
  ('ev:eco_waste_accumulates', 'obj:waste', 'sg', 'накапливаться', '', 0, NULL, 'world:ecology/20'),
  ('ev:eco_soil_dirty', 'obj:soil', 'sg', 'становиться/стать', 'грязный:ins_sg_f', 0, 'грязный', 'world:ecology/20'),
  ('ev:eco_waste_sorted', 'word:кто-то', 'sg', 'сортировать/отсортировать', 'мусор:acc_sg', 0, NULL, 'world:ecology/20'),
  ('ev:eco_waste_recycled', 'word:кто-то', 'sg', 'перерабатывать/переработать', 'отход:acc_pl', 0, NULL, 'world:ecology/20'),
  ('ev:eco_secondary_appears', 'word:кто-то', 'sg', 'получать/получить', 'сырьё:acc_sg', 0, NULL, 'world:ecology/20'),
  ('ev:eco_waste_decomposes', 'obj:waste', 'sg', 'разлагаться/разложиться', '', 0, NULL, 'world:ecology/20'),
  ('ev:eco_compost_forms', 'obj:compost', 'sg', 'образовываться/образоваться', '', 0, NULL, 'world:ecology/20'),
  ('ev:eco_water_cleaned', 'obj:treatment_facility', 'sg', 'очищать/очистить', 'вода:acc_sg', 0, NULL, 'world:ecology/20'),
  ('ev:eco_water_clean', 'obj:water', 'sg', 'становиться/стать', 'чистый:ins_sg_f', 0, 'чистый', 'world:ecology/20'),
  ('ev:eco_greenhouse_worsens', 'obj:greenhouse_effect', 'sg', 'усиливаться/усилиться', '', 0, NULL, 'world:ecology/20'),
  ('ev:eco_trees_planted', 'word:кто-то', 'sg', 'сажать/посадить', 'дерево:acc_pl', 0, NULL, 'world:ecology/20'),
  ('ev:eco_forest_restored', 'obj:forest', 'sg', 'восстанавливаться/восстановиться', '', 0, NULL, 'world:ecology/20');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:eco_factory_emits_smoke', 'ev:eco_pollution_spreads', 1, 'world:ecology/20'),
  ('ev:eco_pollution_spreads', 'ev:eco_air_dirty', 1, 'world:ecology/20'),
  ('ev:eco_pollution_spreads', 'ev:eco_acid_rain_falls', 1, 'world:ecology/20'),
  ('ev:eco_acid_rain_falls', 'ev:eco_forest_damaged', 1, 'world:ecology/20'),
  ('ev:eco_forest_cut', 'ev:eco_habitat_lost', 1, 'world:ecology/20'),
  ('ev:eco_soil_dirty', 'ev:eco_habitat_lost', 2, 'world:ecology/20'),
  ('ev:eco_habitat_lost', 'ev:eco_species_disappears', 1, 'world:ecology/20'),
  ('ev:eco_species_disappears', 'ev:eco_biodiversity_falls', 1, 'world:ecology/20'),
  ('ev:eco_waste_accumulates', 'ev:eco_soil_dirty', 1, 'world:ecology/20'),
  ('ev:eco_waste_sorted', 'ev:eco_waste_recycled', 1, 'world:ecology/20'),
  ('ev:eco_waste_recycled', 'ev:eco_secondary_appears', 1, 'world:ecology/20'),
  ('ev:eco_waste_decomposes', 'ev:eco_compost_forms', 1, 'world:ecology/20'),
  ('ev:eco_water_cleaned', 'ev:eco_water_clean', 1, 'world:ecology/20'),
  ('ev:fuel_burns', 'ev:eco_greenhouse_worsens', 1, 'world:ecology/20'),
  ('ev:eco_greenhouse_worsens', 'ev:ice_melts', 1, 'world:ecology/20'),
  ('ev:eco_trees_planted', 'ev:eco_forest_restored', 1, 'world:ecology/20');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.ecology', 'obj:water', 'world:ecology/20'),
  ('dom:science.biology.ecology', 'obj:air', 'world:ecology/20'),
  ('dom:science.biology.ecology', 'obj:soil', 'world:ecology/20'),
  ('dom:science.biology.ecology', 'obj:forest', 'world:ecology/20'),
  ('dom:science.biology.ecology', 'obj:species', 'world:ecology/20'),
  ('dom:science.biology.ecology', 'obj:human', 'world:ecology/20'),
  ('dom:science.biology.ecology', 'obj:factory', 'world:ecology/20'),
  ('dom:science.biology.ecology', 'obj:oxygen', 'world:ecology/20'),
  ('dom:science.biology.ecology', 'obj:photosynthesis', 'world:ecology/20');
