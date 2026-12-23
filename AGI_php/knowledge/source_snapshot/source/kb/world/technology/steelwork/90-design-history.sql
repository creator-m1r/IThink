-- Металлоконструкции: проектирование (нагрузки, шаг стоек, анкерное крепление, фундамент, устойчивость)
-- и новейшая история области — стандарты и своды правил после 2015 года.
-- Метка строк — source = 'world:steelwork/90'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Новые понятия: снеговая нагрузка, ветровая нагрузка, расчётная нагрузка, сочетание нагрузок,
-- шаг стоек, анкерное крепление, столбчатый фундамент, устойчивость, пролёт.
-- Существующие понятия (obj:load, obj:notion, obj:quantity, obj:joint, obj:foundation, obj:concrete,
-- obj:strength, prop:property, act:design, act:fasten, act:build_houses) не создаются заново.
-- Сведения: СП 20.13330.2016 «Нагрузки и воздействия»; СП 16.13330.2017 «Стальные конструкции»;
-- СП 260.1325800.2016; СП 294.1325800.2017; ГОСТ 23120-2016; ГОСТ 23118-2019; ГОСТ 34028-2016;
-- ГОСТ 25772-2021.

DELETE FROM rita_concept WHERE source = 'world:steelwork/90';
DELETE FROM rita_relation WHERE source = 'world:steelwork/90';
DELETE FROM rita_essence WHERE source = 'world:steelwork/90';
DELETE FROM rita_domain_member WHERE source = 'world:steelwork/90';
DELETE FROM rita_event WHERE source = 'world:steelwork/90';
DELETE FROM rita_causal WHERE source = 'world:steelwork/90';
DELETE FROM rita_history WHERE source LIKE 'world:steelwork/90%';
DELETE FROM rita_wordform_exception WHERE lemma = 'нагрузка' AND gram = 'gen_pl';
DELETE FROM rita_wordform_exception WHERE lemma = 'стойка' AND gram = 'gen_pl';

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('нагрузка', 'gen_pl', 'нагрузок', 'родительный падеж множественного числа — нагрузок'),
  ('стойка', 'gen_pl', 'стоек', 'родительный падеж множественного числа — стоек');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:snow_load', 'object', 'нагрузка', 'снеговой', '', 'f', 'kb', 'world:steelwork/90', 'kb', NULL),
  ('obj:wind_load', 'object', 'нагрузка', 'ветровой', '', 'f', 'kb', 'world:steelwork/90', 'kb', NULL),
  ('obj:design_load', 'object', 'нагрузка', 'расчётный', '', 'f', 'kb', 'world:steelwork/90', 'kb', NULL),
  ('obj:load_combination', 'object', 'сочетание', '', 'нагрузка:gen_pl', 'n', 'kb', 'world:steelwork/90', 'kb', NULL),
  ('obj:upright_spacing', 'object', 'шаг', '', 'стойка:gen_pl', 'm', 'kb', 'world:steelwork/90', 'kb', NULL),
  ('obj:anchoring', 'object', 'крепление', 'анкерный', '', 'n', 'kb', 'world:steelwork/90', 'kb', NULL),
  ('obj:column_foundation', 'object', 'фундамент', 'столбчатый', '', 'm', 'kb', 'world:steelwork/90', 'kb', NULL),
  ('obj:stability', 'object', 'устойчивость', '', '', 'f', 'kb', 'world:steelwork/90', 'kb', NULL),
  ('obj:span', 'object', 'пролёт', '', '', 'm', 'kb', 'world:steelwork/90', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:snow_load', 'is_a', 'obj:load', NULL, 1, 'kb', 'world:steelwork/90', 'kb'),
  ('obj:snow_load', 'used_for', 'act:design', NULL, 2, 'kb', 'world:steelwork/90', 'kb'),

  ('obj:wind_load', 'is_a', 'obj:load', NULL, 1, 'kb', 'world:steelwork/90', 'kb'),
  ('obj:wind_load', 'used_for', 'act:design', NULL, 2, 'kb', 'world:steelwork/90', 'kb'),

  ('obj:design_load', 'is_a', 'obj:load', NULL, 1, 'kb', 'world:steelwork/90', 'kb'),
  ('obj:design_load', 'used_for', 'act:design', NULL, 2, 'kb', 'world:steelwork/90', 'kb'),

  ('obj:load_combination', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:steelwork/90', 'kb'),
  ('obj:load_combination', 'has_part', 'obj:design_load', 1, 2, 'kb', 'world:steelwork/90', 'kb'),
  ('obj:load_combination', 'used_for', 'act:design', NULL, 3, 'kb', 'world:steelwork/90', 'kb'),

  ('obj:upright_spacing', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:steelwork/90', 'kb'),
  ('obj:upright_spacing', 'used_for', 'act:design', NULL, 2, 'kb', 'world:steelwork/90', 'kb'),

  ('obj:anchoring', 'is_a', 'obj:joint', NULL, 1, 'kb', 'world:steelwork/90', 'kb'),
  ('obj:anchoring', 'used_for', 'act:fasten', NULL, 2, 'kb', 'world:steelwork/90', 'kb'),
  ('obj:anchoring', 'part_of', 'obj:steelwork', NULL, 3, 'kb', 'world:steelwork/90', 'kb'),
  ('obj:anchoring', 'has_quality', 'obj:strength', NULL, 4, 'kb', 'world:steelwork/90', 'kb'),
  ('obj:anchoring', 'has_part', 'obj:anchor_bolt', 1, 5, 'kb', 'world:steelwork/90', 'kb'),

  ('obj:column_foundation', 'is_a', 'obj:foundation', NULL, 1, 'kb', 'world:steelwork/90', 'kb'),
  ('obj:column_foundation', 'made_of', 'obj:concrete', NULL, 2, 'kb', 'world:steelwork/90', 'kb'),
  ('obj:column_foundation', 'used_for', 'act:build_houses', NULL, 3, 'kb', 'world:steelwork/90', 'kb'),
  ('obj:column_foundation', 'has_quality', 'obj:strength', NULL, 4, 'kb', 'world:steelwork/90', 'kb'),

  ('obj:stability', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:steelwork/90', 'kb'),

  ('obj:span', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:steelwork/90', 'kb'),
  ('obj:span', 'used_for', 'act:design', NULL, 2, 'kb', 'world:steelwork/90', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:snow_load', 1, 'essential', 'is_a', 'obj:load', 'снеговая нагрузка — нагрузка от снежного покрова на кровлю и другие поверхности конструкции', 'world:steelwork/90 — СП 20.13330.2016 «Нагрузки и воздействия»'),
  ('obj:snow_load', 2, 'fact', 'fact', '', 'Снеговую нагрузку назначают по снеговому району места строительства и профилю кровли.', 'world:steelwork/90 — СП 20.13330.2016 «Нагрузки и воздействия»'),
  ('obj:wind_load', 1, 'essential', 'is_a', 'obj:load', 'ветровая нагрузка — нагрузка от давления движущегося воздуха на конструкцию', 'world:steelwork/90 — СП 20.13330.2016 «Нагрузки и воздействия»'),
  ('obj:wind_load', 2, 'fact', 'fact', '', 'Ветровую нагрузку определяют по ветровому району и высоте конструкции над поверхностью земли.', 'world:steelwork/90 — СП 20.13330.2016 «Нагрузки и воздействия»'),
  ('obj:design_load', 1, 'essential', 'is_a', 'obj:load', 'расчётная нагрузка — нагрузка с учётом коэффициентов надёжности, которую используют в проверочном расчёте конструкции', 'world:steelwork/90 — СП 20.13330.2016 «Нагрузки и воздействия»'),
  ('obj:load_combination', 1, 'essential', 'is_a', 'obj:notion', 'сочетание нагрузок — совместное действие нескольких нагрузок, которое проверяют для конструкции', 'world:steelwork/90 — СП 20.13330.2016 «Нагрузки и воздействия»'),
  ('obj:upright_spacing', 1, 'essential', 'is_a', 'obj:physical_quantity', 'шаг стоек — расстояние между соседними стойками каркаса', 'world:steelwork/90 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:upright_spacing', 2, 'fact', 'fact', '', 'Шаг стоек выбирают по расчёту так, чтобы прогоны и кровля выдерживали снеговую и ветровую нагрузку.', 'world:steelwork/90 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:anchoring', 1, 'essential', 'is_a', 'obj:joint', 'анкерное крепление — закрепление конструкции в фундаменте или основании анкерными болтами и закладными деталями', 'world:steelwork/90 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:anchoring', 2, 'fact', 'fact', '', 'Анкерное крепление передаёт растягивающие и сдвигающие усилия от конструкции основанию.', 'world:steelwork/90 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:column_foundation', 1, 'essential', 'is_a', 'obj:foundation', 'столбчатый фундамент — фундамент в виде отдельных опор под стойки каркаса', 'world:steelwork/90 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:column_foundation', 2, 'fact', 'fact', '', 'Стойку каркаса закрепляют на столбчатом фундаменте анкерными болтами.', 'world:steelwork/90 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:stability', 1, 'essential', 'is_a', 'prop:property', 'устойчивость — свойство конструкции сохранять положение и форму под действием нагрузки', 'world:steelwork/90 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:stability', 2, 'fact', 'fact', '', 'Устойчивость сжатых элементов проверяют отдельно от проверки прочности.', 'world:steelwork/90 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:span', 1, 'essential', 'is_a', 'obj:physical_quantity', 'пролёт — расстояние между соседними опорами конструкции', 'world:steelwork/90 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:span', 2, 'fact', 'fact', '', 'С увеличением пролёта изгибающий момент в балке и требования к её сечению растут.', 'world:steelwork/90 — СП 16.13330.2017 «Стальные конструкции»');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:snow_load_acts', 'obj:snow_load', 'sg', 'нагружать/нагрузить', 'навес:acc_sg', 0, NULL, 'world:steelwork/90'),
  ('ev:wind_load_acts', 'obj:wind_load', 'sg', 'давить/надавить', 'на забор:acc_sg', 0, NULL, 'world:steelwork/90'),
  ('ev:load_combination_checked', 'word:кто-то', 'sg', 'проверять/проверить', 'сочетание:acc_sg нагрузка:gen_pl', 0, NULL, 'world:steelwork/90'),
  ('ev:design_load_computed', 'word:кто-то', 'sg', 'вычислять/вычислить', 'нагрузка:acc_sg', 0, NULL, 'world:steelwork/90'),
  ('ev:deflection_checked', 'word:кто-то', 'sg', 'проверять/проверить', 'прогиб:acc_sg', 0, NULL, 'world:steelwork/90'),
  ('ev:stability_checked', 'word:кто-то', 'sg', 'проверять/проверить', 'устойчивость:acc_sg', 0, NULL, 'world:steelwork/90'),
  ('ev:foundation_built', 'word:кто-то', 'sg', 'устраивать/устроить', 'фундамент:acc_sg', 0, NULL, 'world:steelwork/90'),
  ('ev:structure_anchored', 'word:кто-то', 'sg', 'закреплять/закрепить', 'конструкция:acc_sg на фундамент:prep_sg', 0, NULL, 'world:steelwork/90');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:snow_lies_on_canopy', 'ev:snow_load_acts', 1, 'world:steelwork/90'),
  ('ev:wind_blows', 'ev:wind_load_acts', 2, 'world:steelwork/90'),
  ('ev:snow_load_acts', 'ev:design_load_computed', 3, 'world:steelwork/90'),
  ('ev:wind_load_acts', 'ev:design_load_computed', 4, 'world:steelwork/90'),
  ('ev:design_load_computed', 'ev:load_combination_checked', 5, 'world:steelwork/90'),
  ('ev:load_combination_checked', 'ev:deflection_checked', 6, 'world:steelwork/90'),
  ('ev:load_combination_checked', 'ev:stability_checked', 7, 'world:steelwork/90'),
  ('ev:load_combination_checked', 'ev:foundation_built', 8, 'world:steelwork/90'),
  ('ev:foundation_built', 'ev:structure_anchored', 9, 'world:steelwork/90'),
  ('ev:structure_anchored', 'ev:steelwork_joint_strengthens', 10, 'world:steelwork/90');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.steelwork', 13, 2016, '2016', 'В 2016 году утвердили ГОСТ 23120-2016 «Лестницы маршевые, площадки и ограждения стальные. Технические условия».', 'obj:metal_stairs', 'world:steelwork/90 — ГОСТ 23120-2016 «Лестницы маршевые, площадки и ограждения стальные»'),
  ('dom:technology.steelwork', 14, 2016, '2016', 'В 2016 году утвердили СП 20.13330.2016 «Нагрузки и воздействия», где установлены правила определения снеговой и ветровой нагрузки.', 'obj:snow_load', 'world:steelwork/90 — СП 20.13330.2016 «Нагрузки и воздействия»'),
  ('dom:technology.steelwork', 15, 2016, '2016', 'В 2016 году утвердили СП 260.1325800.2016 с правилами проектирования тонкостенных стальных конструкций из холодногнутых оцинкованных профилей и гофрированных листов.', 'obj:corrugated_sheet', 'world:steelwork/90 — СП 260.1325800.2016 «Конструкции стальные тонкостенные из холодногнутых оцинкованных профилей и гофрированных листов»'),
  ('dom:technology.steelwork', 16, 2017, '2017', 'В 2017 году утвердили СП 16.13330.2017 «Стальные конструкции», обновив нормы расчёта и проектирования стальных конструкций.', 'obj:steelwork', 'world:steelwork/90 — СП 16.13330.2017 «Стальные конструкции»'),
  ('dom:technology.steelwork', 17, 2017, '2017', 'В 2017 году утвердили СП 294.1325800.2017 «Конструкции стальные. Правила проектирования».', 'obj:steelwork', 'world:steelwork/90 — СП 294.1325800.2017 «Конструкции стальные. Правила проектирования»'),
  ('dom:technology.steelwork', 18, 2018, '2018', 'В 2018 году ввели в действие ГОСТ 34028-2016 «Прокат арматурный для железобетонных конструкций. Технические условия».', 'obj:rebar', 'world:steelwork/90 — ГОСТ 34028-2016 «Прокат арматурный для железобетонных конструкций»'),
  ('dom:technology.steelwork', 19, 2019, '2019', 'В 2019 году утвердили ГОСТ 23118-2019 «Конструкции стальные строительные. Общие технические условия».', 'obj:welded_structure', 'world:steelwork/90 — ГОСТ 23118-2019 «Конструкции стальные строительные»'),
  ('dom:technology.steelwork', 20, 2021, '2021', 'В 2021 году утвердили ГОСТ 25772-2021 «Ограждения лестниц, балконов и крыш стальные. Общие технические условия».', 'obj:guardrail', 'world:steelwork/90 — ГОСТ 25772-2021 «Ограждения лестниц, балконов и крыш стальные»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.steelwork', 'obj:snow_load', 'world:steelwork/90'),
  ('dom:technology.steelwork', 'obj:wind_load', 'world:steelwork/90'),
  ('dom:technology.steelwork', 'obj:design_load', 'world:steelwork/90'),
  ('dom:technology.steelwork', 'obj:load_combination', 'world:steelwork/90'),
  ('dom:technology.steelwork', 'obj:upright_spacing', 'world:steelwork/90'),
  ('dom:technology.steelwork', 'obj:anchoring', 'world:steelwork/90'),
  ('dom:technology.steelwork', 'obj:column_foundation', 'world:steelwork/90'),
  ('dom:technology.steelwork', 'obj:stability', 'world:steelwork/90'),
  ('dom:technology.steelwork', 'obj:span', 'world:steelwork/90');
