-- Металлоконструкции: лестницы, ограждения, навесы, заборы и защитные покрытия.
-- Метка строк — source = 'world:steelwork/60'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Новые понятия: металлическая лестница, косоур, тетива, ступень, проступь, забежная ступень, лестничная
-- площадка и марш, эвакуационная лестница, поручень, ограждение, перила, балясина, стойка и заполнение ограждения,
-- ограждение крыши, навес, гофрированный лист (профлист), прогон, металлический забор, ворота (откатные),
-- калитка, монтажная сварка, грунтовка, порошковая окраска.
-- Существующие понятия (obj:truss, obj:steel_upright, obj:welding, obj:powder_coat, obj:steel, obj:strength)
-- не создаются заново, а используются как род, часть или материал.
-- Сведения: ГОСТ 23120-2016 «Лестницы маршевые, площадки и ограждения стальные»;
-- ГОСТ 25772-2021 «Ограждения лестниц, балконов и крыш стальные»; СП 54.13330.2016 «Здания жилые
-- многоквартирные»; СП 16.13330.2017 «Стальные конструкции»; ГОСТ 24045-2016 «Профили стальные листовые
-- гнутые с трапециевидными гофрами для строительства»; ГОСТ 23118-2019 «Конструкции стальные строительные»;
-- ГОСТ 9.402-2004 «Покрытия лакокрасочные. Подготовка металлических поверхностей к окрашиванию»;
-- ГОСТ 9.410-88 «Покрытия порошковые полимерные»; СП 28.13330.2017 «Защита строительных конструкций от коррозии».

DELETE FROM rita_concept WHERE source = 'world:steelwork/60';
DELETE FROM rita_relation WHERE source = 'world:steelwork/60';
DELETE FROM rita_essence WHERE source = 'world:steelwork/60';
DELETE FROM rita_domain_member WHERE source = 'world:steelwork/60';
DELETE FROM rita_wordform_exception WHERE lemma IN ('перила', 'ворота', 'марш');

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('перила', 'gen_sg', 'перил', 'слово употребляется во множественном числе; родительный падеж — перил'),
  ('ворота', 'gen_sg', 'ворот', 'слово употребляется во множественном числе; родительный падеж — ворот'),
  ('марш', 'gen_sg', 'марша', 'лестничный марш; родительный падеж — марша');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:metal_stairs', 'object', 'лестница', 'металлический', '', 'f', 'kb', 'world:steelwork/60', 'kb', NULL),
  ('obj:stringer', 'object', 'косоур', '', '', 'm', 'kb', 'world:steelwork/60', 'kb', NULL),
  ('obj:stair_step', 'object', 'ступень', '', '', 'f', 'kb', 'world:steelwork/60', 'kb', NULL),
  ('obj:stair_tread', 'object', 'проступь', '', '', 'f', 'kb', 'world:steelwork/60', 'kb', NULL),
  ('obj:stair_landing', 'object', 'площадка', 'лестничный', '', 'f', 'kb', 'world:steelwork/60', 'kb', NULL),
  ('obj:stair_flight', 'object', 'марш', 'лестничный', '', 'm', 'kb', 'world:steelwork/60', 'kb', NULL),
  ('obj:handrail', 'object', 'поручень', '', '', 'm', 'kb', 'world:steelwork/60', 'kb', NULL),
  ('obj:guardrail', 'object', 'ограждение', '', '', 'n', 'kb', 'world:steelwork/60', 'kb', NULL),
  ('obj:balustrade', 'object', 'перила', '', '', NULL, 'kb', 'world:steelwork/60', 'kb', NULL),
  ('obj:baluster', 'object', 'балясина', '', '', 'f', 'kb', 'world:steelwork/60', 'kb', NULL),
  ('obj:canopy', 'object', 'навес', '', '', 'm', 'kb', 'world:steelwork/60', 'kb', NULL),
  ('obj:corrugated_sheet', 'object', 'лист', 'гофрированный', '', 'm', 'kb', 'world:steelwork/60', 'kb', NULL),
  ('obj:bowstring', 'object', 'тетива', '', '', 'f', 'kb', 'world:steelwork/60', 'kb', NULL),
  ('obj:winder_step', 'object', 'ступень', 'забежной', '', 'f', 'kb', 'world:steelwork/60', 'kb', NULL),
  ('obj:evacuation_stairs', 'object', 'лестница', 'эвакуационный', '', 'f', 'kb', 'world:steelwork/60', 'kb', NULL),
  ('obj:railing_post', 'object', 'стойка', '', 'ограждение:gen_sg', 'f', 'kb', 'world:steelwork/60', 'kb', NULL),
  ('obj:railing_infill', 'object', 'заполнение', '', 'ограждение:gen_sg', 'n', 'kb', 'world:steelwork/60', 'kb', NULL),
  ('obj:roof_guardrail', 'object', 'ограждение', '', 'крыша:gen_sg', 'n', 'kb', 'world:steelwork/60', 'kb', NULL),
  ('obj:purlin', 'object', 'прогон', '', '', 'm', 'kb', 'world:steelwork/60', 'kb', NULL),
  ('obj:steel_fence', 'object', 'забор', 'металлический', '', 'm', 'kb', 'world:steelwork/60', 'kb', NULL),
  ('obj:sliding_gate', 'object', 'ворота', '', '', NULL, 'kb', 'world:steelwork/60', 'kb', NULL),
  ('obj:wicket', 'object', 'калитка', '', '', 'f', 'kb', 'world:steelwork/60', 'kb', NULL),
  ('obj:site_welding', 'object', 'сварка', 'монтажный', '', 'f', 'kb', 'world:steelwork/60', 'kb', NULL),
  ('obj:primer', 'object', 'грунтовка', '', '', 'f', 'kb', 'world:steelwork/60', 'kb', NULL),
  ('obj:powder_coating', 'object', 'окраска', 'порошковый', '', 'f', 'kb', 'world:steelwork/60', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:metal_stairs', 'is_a', 'obj:stairs', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:metal_stairs', 'has_part', 'obj:stair_flight', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:metal_stairs', 'has_part', 'obj:stair_landing', 1, 2, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:metal_stairs', 'has_part', 'obj:guardrail', 2, 3, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:metal_stairs', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:metal_stairs', 'used_for', 'act:move', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:metal_stairs', 'has_quality', 'obj:strength', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),

  ('obj:stringer', 'is_a', 'obj:beam', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:stringer', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:stringer', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:stringer', 'has_quality', 'obj:strength', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),

  ('obj:stair_step', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:stair_step', 'has_part', 'obj:stair_tread', 1, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:stair_step', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:stair_step', 'used_for', 'act:move', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:stair_step', 'has_quality', 'obj:strength', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),

  ('obj:stair_tread', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:stair_tread', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:stair_tread', 'has_quality', 'obj:strength', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),

  ('obj:stair_landing', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:stair_landing', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:stair_landing', 'used_for', 'act:move', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:stair_landing', 'has_quality', 'obj:strength', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),

  ('obj:stair_flight', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:stair_flight', 'has_part', 'obj:stair_step', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:stair_flight', 'has_part', 'obj:stringer', 2, 2, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:stair_flight', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:stair_flight', 'used_for', 'act:move', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),

  ('obj:handrail', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:handrail', 'part_of', 'obj:guardrail', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:handrail', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),

  ('obj:guardrail', 'is_a', 'obj:construction', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:guardrail', 'has_part', 'obj:handrail', 1, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:guardrail', 'has_part', 'obj:baluster', NULL, 2, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:guardrail', 'has_part', 'obj:railing_post', NULL, 3, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:guardrail', 'has_part', 'obj:railing_infill', NULL, 4, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:guardrail', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:guardrail', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:guardrail', 'has_quality', 'obj:strength', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),

  ('obj:balustrade', 'is_a', 'obj:guardrail', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:balustrade', 'has_part', 'obj:handrail', 1, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:balustrade', 'has_part', 'obj:baluster', NULL, 2, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:balustrade', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:balustrade', 'has_quality', 'obj:strength', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),

  ('obj:baluster', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:baluster', 'part_of', 'obj:balustrade', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:baluster', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),

  ('obj:railing_post', 'is_a', 'obj:steel_upright', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:railing_post', 'part_of', 'obj:guardrail', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:railing_post', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:railing_post', 'has_quality', 'obj:strength', NULL, 2, 'kb', 'world:steelwork/60', 'kb'),

  ('obj:railing_infill', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:railing_infill', 'part_of', 'obj:guardrail', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:railing_infill', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),

  ('obj:roof_guardrail', 'is_a', 'obj:guardrail', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:roof_guardrail', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:roof_guardrail', 'has_quality', 'obj:strength', NULL, 2, 'kb', 'world:steelwork/60', 'kb'),

  ('obj:bowstring', 'is_a', 'obj:beam', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:bowstring', 'part_of', 'obj:stair_flight', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:bowstring', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:bowstring', 'has_quality', 'obj:strength', NULL, 2, 'kb', 'world:steelwork/60', 'kb'),

  ('obj:winder_step', 'is_a', 'obj:stair_step', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:winder_step', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:winder_step', 'has_quality', 'obj:strength', NULL, 2, 'kb', 'world:steelwork/60', 'kb'),

  ('obj:evacuation_stairs', 'is_a', 'obj:metal_stairs', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:evacuation_stairs', 'has_part', 'obj:stair_flight', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:evacuation_stairs', 'has_part', 'obj:guardrail', NULL, 2, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:evacuation_stairs', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:evacuation_stairs', 'used_for', 'act:move', NULL, 2, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:evacuation_stairs', 'has_quality', 'obj:strength', NULL, 3, 'kb', 'world:steelwork/60', 'kb'),

  ('obj:canopy', 'is_a', 'obj:construction', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:canopy', 'has_part', 'obj:truss', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:canopy', 'has_part', 'obj:steel_upright', NULL, 2, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:canopy', 'has_part', 'obj:purlin', NULL, 3, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:canopy', 'has_part', 'obj:corrugated_sheet', NULL, 4, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:canopy', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:canopy', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:canopy', 'has_quality', 'obj:strength', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),

  ('obj:corrugated_sheet', 'is_a', 'obj:steel_sheet', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:corrugated_sheet', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:corrugated_sheet', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:corrugated_sheet', 'has_quality', 'obj:strength', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),

  ('obj:purlin', 'is_a', 'obj:beam', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:purlin', 'part_of', 'obj:canopy', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:purlin', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:purlin', 'has_quality', 'obj:strength', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),

  ('obj:steel_fence', 'is_a', 'obj:guardrail', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:steel_fence', 'has_part', 'obj:steel_upright', 2, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:steel_fence', 'has_part', 'obj:purlin', NULL, 2, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:steel_fence', 'has_part', 'obj:corrugated_sheet', NULL, 3, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:steel_fence', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:steel_fence', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:steel_fence', 'has_quality', 'obj:strength', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),

  ('obj:sliding_gate', 'is_a', 'obj:construction', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:sliding_gate', 'has_part', 'obj:steel_upright', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:sliding_gate', 'has_part', 'obj:corrugated_sheet', NULL, 2, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:sliding_gate', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:sliding_gate', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:sliding_gate', 'has_quality', 'obj:strength', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),

  ('obj:wicket', 'is_a', 'obj:construction', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:wicket', 'has_part', 'obj:corrugated_sheet', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:wicket', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:wicket', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:wicket', 'has_quality', 'obj:strength', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),

  ('obj:site_welding', 'is_a', 'obj:welding', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:site_welding', 'used_for', 'act:fasten', NULL, 2, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:site_welding', 'has_quality', 'obj:strength', NULL, 3, 'kb', 'world:steelwork/60', 'kb'),

  ('obj:primer', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:primer', 'used_for', 'act:process', NULL, 2, 'kb', 'world:steelwork/60', 'kb'),

  ('obj:powder_coating', 'is_a', 'obj:processing', NULL, 1, 'kb', 'world:steelwork/60', 'kb'),
  ('obj:powder_coating', 'used_for', 'act:process', NULL, 2, 'kb', 'world:steelwork/60', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:metal_stairs', 1, 'essential', 'is_a', 'obj:stairs', 'металлическая лестница — лестница, несущие элементы которой выполнены из стального проката и соединены сваркой или болтами', 'world:steelwork/60 — ГОСТ 23120-2016 «Лестницы маршевые, площадки и ограждения стальные»'),
  ('obj:metal_stairs', 2, 'fact', 'fact', '', 'Металлические лестницы изготовляют из прокатных профилей, а на монтаже соединяют сваркой или болтами.', 'world:steelwork/60 — ГОСТ 23118-2019 «Конструкции стальные строительные»'),
  ('obj:stringer', 1, 'essential', 'is_a', 'obj:beam', 'косоур — наклонный несущий элемент лестницы, на который опираются ступени', 'world:steelwork/60 — ГОСТ 23120-2016 «Лестницы маршевые, площадки и ограждения стальные»'),
  ('obj:stringer', 2, 'fact', 'fact', '', 'Косоур работает на изгиб и передаёт нагрузку от ступеней на площадку или перекрытие.', 'world:steelwork/60 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:stair_step', 1, 'essential', 'is_a', 'obj:part', 'ступень — элемент лестницы, на который ставят ногу при подъёме или спуске', 'world:steelwork/60 — ГОСТ 23120-2016 «Лестницы маршевые, площадки и ограждения стальные»'),
  ('obj:stair_step', 2, 'fact', 'fact', '', 'У ступени есть горизонтальная проступь, а у закрытых лестниц — ещё и вертикальный подступёнок.', 'world:steelwork/60 — СП 54.13330.2016 «Здания жилые многоквартирные»'),
  ('obj:stair_tread', 1, 'essential', 'is_a', 'obj:part', 'проступь — горизонтальная верхняя поверхность ступени', 'world:steelwork/60 — ГОСТ 23120-2016 «Лестницы маршевые, площадки и ограждения стальные»'),
  ('obj:stair_tread', 2, 'fact', 'fact', '', 'Проступь металлической лестницы делают рифлёной или с противоскользящим покрытием.', 'world:steelwork/60 — ГОСТ 23120-2016 «Лестницы маршевые, площадки и ограждения стальные»'),
  ('obj:stair_landing', 1, 'essential', 'is_a', 'obj:part', 'лестничная площадка — горизонтальная площадка между маршами лестницы или на её выходе', 'world:steelwork/60 — ГОСТ 23120-2016 «Лестницы маршевые, площадки и ограждения стальные»'),
  ('obj:stair_landing', 2, 'fact', 'fact', '', 'Лестничная площадка соединяет марши и служит местом отдыха при подъёме.', 'world:steelwork/60 — СП 54.13330.2016 «Здания жилые многоквартирные»'),
  ('obj:stair_flight', 1, 'essential', 'is_a', 'obj:part', 'лестничный марш — непрерывный ряд ступеней между площадками', 'world:steelwork/60 — ГОСТ 23120-2016 «Лестницы маршевые, площадки и ограждения стальные»'),
  ('obj:stair_flight', 2, 'fact', 'fact', '', 'Марш состоит из ступеней, уложенных по косоурам или тетивам.', 'world:steelwork/60 — ГОСТ 23120-2016 «Лестницы маршевые, площадки и ограждения стальные»'),
  ('obj:handrail', 1, 'essential', 'is_a', 'obj:part', 'поручень — верхняя часть ограждения лестницы, за которую держится человек', 'world:steelwork/60 — ГОСТ 25772-2021 «Ограждения лестниц, балконов и крыш стальные»'),
  ('obj:handrail', 2, 'fact', 'fact', '', 'Поручень закрепляют на стойках ограждения на высоте, удобной для руки.', 'world:steelwork/60 — ГОСТ 25772-2021 «Ограждения лестниц, балконов и крыш стальные»'),
  ('obj:guardrail', 1, 'essential', 'is_a', 'obj:construction', 'ограждение — конструкция по краю лестницы, площадки или проёма, защищающая от падения', 'world:steelwork/60 — ГОСТ 25772-2021 «Ограждения лестниц, балконов и крыш стальные»'),
  ('obj:guardrail', 2, 'fact', 'fact', '', 'Ограждение лестницы состоит из поручня, стоек и заполнения между ними.', 'world:steelwork/60 — ГОСТ 25772-2021 «Ограждения лестниц, балконов и крыш стальные»'),
  ('obj:balustrade', 1, 'essential', 'is_a', 'obj:guardrail', 'перила — ограждение лестницы или площадки из поручня и опор', 'world:steelwork/60 — ГОСТ 25772-2021 «Ограждения лестниц, балконов и крыш стальные»'),
  ('obj:balustrade', 2, 'fact', 'fact', '', 'Перила устанавливают по краям маршей и площадок для опоры и защиты от падения.', 'world:steelwork/60 — СП 54.13330.2016 «Здания жилые многоквартирные»'),
  ('obj:baluster', 1, 'essential', 'is_a', 'obj:part', 'балясина — вертикальный элемент между поручнем и ступенью или полом', 'world:steelwork/60 — ГОСТ 25772-2021 «Ограждения лестниц, балконов и крыш стальные»'),
  ('obj:baluster', 2, 'fact', 'fact', '', 'Балясины поддерживают поручень и заполняют просвет между ним и ступенью.', 'world:steelwork/60 — ГОСТ 25772-2021 «Ограждения лестниц, балконов и крыш стальные»'),
  ('obj:canopy', 1, 'essential', 'is_a', 'obj:construction', 'навес — открытая с боков кровля на опорах, защищающая площадку от осадков и солнца', 'world:steelwork/60 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:canopy', 2, 'fact', 'fact', '', 'Навес опирается на стойки и передаёт нагрузку от кровли на фундамент.', 'world:steelwork/60 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:corrugated_sheet', 1, 'essential', 'is_a', 'obj:steel_sheet', 'гофрированный лист — стальной лист с продольными волнами, применяемый для кровли и ограждений', 'world:steelwork/60 — ГОСТ 24045-2016 «Профили стальные листовые гнутые с трапециевидными гофрами для строительства»'),
  ('obj:corrugated_sheet', 2, 'fact', 'fact', '', 'Гофрированный лист для кровли называют кровельным профлистом; высота и шаг гофра заданы стандартом.', 'world:steelwork/60 — ГОСТ 24045-2016 «Профили стальные листовые гнутые с трапециевидными гофрами для строительства»'),
  ('obj:purlin', 1, 'essential', 'is_a', 'obj:beam', 'прогон — горизонтальная балка, опирающаяся на фермы или рамы и поддерживающая кровлю', 'world:steelwork/60 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:purlin', 2, 'fact', 'fact', '', 'Прогон укладывают по фермам или рамам, и он поддерживает кровельный настил.', 'world:steelwork/60 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:steel_fence', 1, 'essential', 'is_a', 'obj:guardrail', 'металлический забор — ограждение участка из стальных стоек и заполнения', 'world:steelwork/60 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:steel_fence', 2, 'fact', 'fact', '', 'Секции металлического забора крепят к столбам и часто заполняют гофрированным листом, то есть профнастилом.', 'world:steelwork/60 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:sliding_gate', 1, 'essential', 'is_a', 'obj:construction', 'ворота — конструкция в ограждении для проезда, створки которой сдвигаются вдоль забора', 'world:steelwork/60 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:sliding_gate', 2, 'fact', 'fact', '', 'Откатные ворота сдвигаются вдоль забора на роликах, поэтому не требуют места для распашных створок.', 'world:steelwork/60 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:wicket', 1, 'essential', 'is_a', 'obj:construction', 'калитка — небольшая дверь в заборе для прохода людей', 'world:steelwork/60 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:wicket', 2, 'fact', 'fact', '', 'Калитку встраивают в забор рядом с воротами для прохода людей.', 'world:steelwork/60 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:site_welding', 1, 'essential', 'is_a', 'obj:welding', 'монтажная сварка — сварка, выполняемая на месте сборки конструкции', 'world:steelwork/60 — ГОСТ 23118-2019 «Конструкции стальные строительные»'),
  ('obj:site_welding', 2, 'fact', 'fact', '', 'Монтажную сварку выполняют на строительной площадке при сборке конструкций, а качество шва проверяют.', 'world:steelwork/60 — ГОСТ 23118-2019 «Конструкции стальные строительные»'),
  ('obj:primer', 1, 'essential', 'is_a', 'obj:material', 'грунтовка — состав, которым покрывают подготовленную поверхность перед окраской', 'world:steelwork/60 — ГОСТ 9.402-2004 «Покрытия лакокрасочные. Подготовка металлических поверхностей к окрашиванию»'),
  ('obj:primer', 2, 'fact', 'fact', '', 'Грунтовку наносят на очищенную металлическую поверхность для защиты от коррозии и лучшего сцепления с краской.', 'world:steelwork/60 — СП 28.13330.2017 «Защита строительных конструкций от коррозии»'),
  ('obj:powder_coating', 1, 'essential', 'is_a', 'obj:processing', 'порошковая окраска — нанесение порошковой краски на поверхность с последующим отверждением нагревом', 'world:steelwork/60 — ГОСТ 9.410-88 «Покрытия порошковые полимерные»'),
  ('obj:powder_coating', 2, 'fact', 'fact', '', 'Порошковую окраску выполняют нанесением заряженного порошка и последующим отверждением в печи.', 'world:steelwork/60 — ГОСТ 9.410-88 «Покрытия порошковые полимерные»'),
  ('obj:bowstring', 1, 'essential', 'is_a', 'obj:beam', 'тетива — наклонная несущая балка лестницы, к которой прикреплены ступени', 'world:steelwork/60 — ГОСТ 23120-2016 «Лестницы маршевые, площадки и ограждения стальные»'),
  ('obj:bowstring', 2, 'fact', 'fact', '', 'В тетиве ступени крепят к боковой грани, а на косоуре они опираются сверху.', 'world:steelwork/60 — ГОСТ 23120-2016 «Лестницы маршевые, площадки и ограждения стальные»'),
  ('obj:winder_step', 1, 'essential', 'is_a', 'obj:stair_step', 'забежная ступень — ступень с непараллельными кромками, которой поворачивают лестницу', 'world:steelwork/60 — СП 54.13330.2016 «Здания жилые многоквартирные»'),
  ('obj:winder_step', 2, 'fact', 'fact', '', 'Забежные ступени применяют в поворотных лестницах, где ширина проступи меняется по длине.', 'world:steelwork/60 — СП 54.13330.2016 «Здания жилые многоквартирные»'),
  ('obj:evacuation_stairs', 1, 'essential', 'is_a', 'obj:metal_stairs', 'эвакуационная лестница — наружная металлическая лестница для эвакуации людей из здания', 'world:steelwork/60 — СП 1.13130.2020 «Системы противопожарной защиты. Эвакуационные пути и выходы»'),
  ('obj:evacuation_stairs', 2, 'fact', 'fact', '', 'Эвакуационные лестницы размещают снаружи здания для выхода людей и подъёма пожарных.', 'world:steelwork/60 — СП 1.13130.2020 «Системы противопожарной защиты. Эвакуационные пути и выходы»'),
  ('obj:railing_post', 1, 'essential', 'is_a', 'obj:steel_upright', 'стойка ограждения — вертикальная опора, к которой крепят поручень и заполнение', 'world:steelwork/60 — ГОСТ 25772-2021 «Ограждения лестниц, балконов и крыш стальные»'),
  ('obj:railing_post', 2, 'fact', 'fact', '', 'Стойки ограждения ставят с равным шагом и соединяют с поручнем и заполнением.', 'world:steelwork/60 — ГОСТ 25772-2021 «Ограждения лестниц, балконов и крыш стальные»'),
  ('obj:railing_infill', 1, 'essential', 'is_a', 'obj:part', 'заполнение ограждения — элемент между стойками, закрывающий просвет', 'world:steelwork/60 — ГОСТ 25772-2021 «Ограждения лестниц, балконов и крыш стальные»'),
  ('obj:railing_infill', 2, 'fact', 'fact', '', 'Заполнение ограждения делают из прутков, сетки или сплошных листов.', 'world:steelwork/60 — ГОСТ 25772-2021 «Ограждения лестниц, балконов и крыш стальные»'),
  ('obj:roof_guardrail', 1, 'essential', 'is_a', 'obj:guardrail', 'ограждение крыши — конструкция по краю крыши, защищающая от падения', 'world:steelwork/60 — ГОСТ 25772-2021 «Ограждения лестниц, балконов и крыш стальные»'),
  ('obj:roof_guardrail', 2, 'fact', 'fact', '', 'Ограждение крыши устанавливают по её краю для безопасного обслуживания.', 'world:steelwork/60 — ГОСТ 25772-2021 «Ограждения лестниц, балконов и крыш стальные»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.steelwork', 'obj:metal_stairs', 'world:steelwork/60'),
  ('dom:technology.steelwork', 'obj:stringer', 'world:steelwork/60'),
  ('dom:technology.steelwork', 'obj:stair_step', 'world:steelwork/60'),
  ('dom:technology.steelwork', 'obj:stair_tread', 'world:steelwork/60'),
  ('dom:technology.steelwork', 'obj:stair_landing', 'world:steelwork/60'),
  ('dom:technology.steelwork', 'obj:stair_flight', 'world:steelwork/60'),
  ('dom:technology.steelwork', 'obj:handrail', 'world:steelwork/60'),
  ('dom:technology.steelwork', 'obj:guardrail', 'world:steelwork/60'),
  ('dom:technology.steelwork', 'obj:balustrade', 'world:steelwork/60'),
  ('dom:technology.steelwork', 'obj:baluster', 'world:steelwork/60'),
  ('dom:technology.steelwork', 'obj:bowstring', 'world:steelwork/60'),
  ('dom:technology.steelwork', 'obj:winder_step', 'world:steelwork/60'),
  ('dom:technology.steelwork', 'obj:evacuation_stairs', 'world:steelwork/60'),
  ('dom:technology.steelwork', 'obj:railing_post', 'world:steelwork/60'),
  ('dom:technology.steelwork', 'obj:railing_infill', 'world:steelwork/60'),
  ('dom:technology.steelwork', 'obj:roof_guardrail', 'world:steelwork/60'),
  ('dom:technology.steelwork', 'obj:canopy', 'world:steelwork/60'),
  ('dom:technology.steelwork', 'obj:corrugated_sheet', 'world:steelwork/60'),
  ('dom:technology.steelwork', 'obj:purlin', 'world:steelwork/60'),
  ('dom:technology.steelwork', 'obj:steel_fence', 'world:steelwork/60'),
  ('dom:technology.steelwork', 'obj:sliding_gate', 'world:steelwork/60'),
  ('dom:technology.steelwork', 'obj:wicket', 'world:steelwork/60'),
  ('dom:technology.steelwork', 'obj:site_welding', 'world:steelwork/60'),
  ('dom:technology.steelwork', 'obj:primer', 'world:steelwork/60'),
  ('dom:technology.steelwork', 'obj:powder_coating', 'world:steelwork/60');
