-- Динамика климата и сезонов: сезонный цикл, полярный день и ночь,
-- накопление тепла парниковым эффектом, таяние ледника, засуха и наводнение.
-- Существующие понятия и proc:season_cycle принадлежат другим ветвям;
-- здесь добавляются только связи к ним и процессы, которых в картине мира нет.
-- Источники: БРЭ, статьи «Климат», «Атмосфера», «Ледник», «Засуха»,
-- «Наводнение»; школьные учебники географии и физики; IPCC AR6.
-- Метка строк: world:dynamics/dk2wx/30.

DELETE FROM rita_process WHERE source = 'world:dynamics/dk2wx/30';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2wx/30';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk2wx/30';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk2wx/30';
DELETE FROM rita_process_role WHERE process IN (
  'proc:polar_day_night', 'proc:greenhouse_heat_accumulation',
  'proc:glacier_melting', 'proc:drought_onset', 'proc:flood_onset'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:greenhouse_heat_accumulation', 'proc:glacier_melting'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:greenhouse_heat_accumulation', 'proc:glacier_melting'
);

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:polar_day_night', 'смена полярного дня и ночи', 'phase', 'из-за наклона оси Земли и её обращения вокруг Солнца в полярных областях сменяются длительное освещение и длительная темнота', 'world:dynamics/dk2wx/30'),
  ('proc:greenhouse_heat_accumulation', 'накопление тепла парниковым эффектом', 'thermal', 'атмосфера задерживает часть уходящего теплового излучения, поэтому запас тепла климатической системы изменяется разностью притока и оттока', 'world:dynamics/dk2wx/30'),
  ('proc:glacier_melting', 'таяние ледника', 'phase', 'ледник получает тепло, лёд переходит в воду, масса ледника уменьшается', 'world:dynamics/dk2wx/30'),
  ('proc:drought_onset', 'возникновение засухи', 'phase', 'длительный недостаток осадков и усиленная потеря воды иссушают почву и приводят к засухе', 'world:dynamics/dk2wx/30'),
  ('proc:flood_onset', 'возникновение наводнения', 'phase', 'приток воды или подъём уровня воды превышает способность русла или низкой местности вместить воду', 'world:dynamics/dk2wx/30');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:polar_day_night', 'agent', 'obj:earth', 'Земля с наклонённой осью'),
  ('proc:polar_day_night', 'object', 'obj:arctic', 'полярная область'),
  ('proc:greenhouse_heat_accumulation', 'agent', 'obj:greenhouse_effect', 'парниковый эффект'),
  ('proc:greenhouse_heat_accumulation', 'object', 'obj:climate', 'климатическая система'),
  ('proc:greenhouse_heat_accumulation', 'medium', 'obj:atmosphere', 'атмосфера'),
  ('proc:glacier_melting', 'agent', 'obj:heat', 'тепло'),
  ('proc:glacier_melting', 'object', 'obj:glacier', 'ледник'),
  ('proc:glacier_melting', 'medium', 'obj:atmosphere', 'атмосфера'),
  ('proc:drought_onset', 'agent', 'obj:climate', 'сухой климат'),
  ('proc:drought_onset', 'object', 'obj:drought', 'засуха'),
  ('proc:drought_onset', 'medium', 'obj:soil', 'почва'),
  ('proc:flood_onset', 'agent', 'obj:water', 'избыток воды'),
  ('proc:flood_onset', 'object', 'obj:flood', 'наводнение'),
  ('proc:flood_onset', 'medium', 'obj:place', 'местность');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:greenhouse_heat_accumulation', 1, 'object.heat', 'object.heat + (object.inflow - object.outflow) * dt', 'Дж', 'запас тепла меняется на разность притока и оттока; источник: уравнение теплового баланса и закон сохранения энергии'),
  ('proc:glacier_melting', 1, 'object.ice_mass', 'max(0, object.ice_mass - object.melt_rate * dt)', 'кг', 'масса льда уменьшается на скорость таяния за время; источник: уравнение баланса массы');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:greenhouse_heat_accumulation', 1, 'object.heat >= object.heat_limit', 'object', 'потеплел', '', 1, 'запас тепла достиг предела: {object.heat} Дж'),
  ('proc:glacier_melting', 1, 'object.ice_mass <= 0', 'object', 'растаял', '', 1, 'ледник растаял: масса льда достигла {object.ice_mass} кг');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:polar_day_night', 'is_a', 'proc:a_cycle', 'полярное освещение возвращается при повторении годового движения Земли', 'world:dynamics/dk2wx/30'),
  ('proc:polar_day_night', 'part_of', 'proc:season_cycle', 'полярная смена освещения является проявлением сезонного цикла', 'world:dynamics/dk2wx/30'),
  ('proc:polar_day_night', 'concept', 'obj:arctic', 'полярная область испытывает этот процесс', 'world:dynamics/dk2wx/30'),
  ('proc:greenhouse_heat_accumulation', 'is_a', 'proc:a_accumulation', 'тепло накапливается при превышении притока над оттоком', 'world:dynamics/dk2wx/30'),
  ('proc:greenhouse_heat_accumulation', 'is_a', 'proc:a_transfer', 'тепловое излучение переносит энергию между поверхностью и атмосферой', 'world:dynamics/dk2wx/30'),
  ('proc:greenhouse_heat_accumulation', 'concept', 'obj:greenhouse_effect', 'парниковый эффект называет задержку теплового излучения', 'world:dynamics/dk2wx/30'),
  ('proc:greenhouse_heat_accumulation', 'law', 'law:energy_conservation', 'тепловой баланс подчиняется сохранению энергии', 'world:dynamics/dk2wx/30'),
  ('proc:greenhouse_heat_accumulation', 'causes', 'proc:glacier_melting', 'длительное увеличение запаса тепла способствует таянию ледников', 'world:dynamics/dk2wx/30'),
  ('proc:glacier_melting', 'is_a', 'proc:a_depletion', 'запас льда убывает', 'world:dynamics/dk2wx/30'),
  ('proc:glacier_melting', 'is_a', 'proc:a_phase', 'твёрдая вода переходит в жидкое состояние', 'world:dynamics/dk2wx/30'),
  ('proc:glacier_melting', 'concept', 'obj:glacier', 'ледник является объектом таяния', 'world:dynamics/dk2wx/30'),
  ('proc:glacier_melting', 'law', 'law:energy_conservation', 'подведённая энергия меняет состояние вещества', 'world:dynamics/dk2wx/30'),
  ('proc:glacier_melting', 'opposite', 'proc:crystallization', 'таянию противоположна кристаллизация воды', 'world:dynamics/dk2wx/30'),
  ('proc:drought_onset', 'is_a', 'proc:a_threshold', 'недостаток влаги достигает порога засухи', 'world:dynamics/dk2wx/30'),
  ('proc:drought_onset', 'concept', 'obj:drought', 'засуха называет состояние длительного недостатка влаги', 'world:dynamics/dk2wx/30'),
  ('proc:flood_onset', 'is_a', 'proc:a_threshold', 'приток воды достигает вместимости местности', 'world:dynamics/dk2wx/30'),
  ('proc:flood_onset', 'concept', 'obj:flood', 'наводнение называет затопление местности', 'world:dynamics/dk2wx/30'),
  ('proc:flood_onset', 'opposite', 'proc:drought_onset', 'избыток воды противоположен длительному недостатку воды', 'world:dynamics/dk2wx/30'),
  ('proc:drought_onset', 'opposite', 'proc:flood_onset', 'недостаток воды противоположен избытку воды', 'world:dynamics/dk2wx/30'),
  ('proc:season_cycle', 'causes', 'proc:polar_day_night', 'годовое обращение Земли и наклон оси вызывают полярную смену освещения', 'world:dynamics/dk2wx/30'),
  ('proc:season_cycle', 'enables', 'proc:glacier_melting', 'сезонное потепление может создать условия для таяния ледника', 'world:dynamics/dk2wx/30'),
  ('proc:glacier_melting', 'causes', 'proc:flood_onset', 'быстрое таяние льда увеличивает приток воды и может вызвать наводнение', 'world:dynamics/dk2wx/30'),
  ('proc:drought_onset', 'prevents', 'proc:flood_onset', 'недостаток осадков уменьшает вероятность переполнения водой', 'world:dynamics/dk2wx/30');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:greenhouse_heat_accumulation', 'proc:a_accumulation', 'object.q', 'object.heat', 'world:dynamics/dk2wx/30'),
  ('proc:greenhouse_heat_accumulation', 'proc:a_accumulation', 'object.inflow', 'object.inflow', 'world:dynamics/dk2wx/30'),
  ('proc:greenhouse_heat_accumulation', 'proc:a_accumulation', 'object.outflow', 'object.outflow', 'world:dynamics/dk2wx/30'),
  ('proc:glacier_melting', 'proc:a_depletion', 'object.q', 'object.ice_mass', 'world:dynamics/dk2wx/30'),
  ('proc:glacier_melting', 'proc:a_phase', 'object.q', 'object.ice_mass', 'world:dynamics/dk2wx/30');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:arctic', 'полярная ночь', 'полярный день', 'proc:polar_day_night', 'полярная область получает непрерывное освещение из-за сезонного положения Земли', '', 1, 'world:dynamics/dk2wx/30'),
  ('obj:arctic', 'полярный день', 'полярная ночь', 'proc:polar_day_night', 'полярная область перестаёт получать прямое солнечное освещение из-за сезонного положения Земли', '', 1, 'world:dynamics/dk2wx/30'),
  ('obj:climate', 'обычный', 'потеплевший', 'proc:greenhouse_heat_accumulation', 'запас тепла достиг заданного предела', 'self.heat >= self.heat_limit', 1, 'world:dynamics/dk2wx/30'),
  ('obj:glacier', 'сохранившийся', 'растаявший', 'proc:glacier_melting', 'масса льда исчерпалась', 'self.ice_mass <= 0', 1, 'world:dynamics/dk2wx/30'),
  ('obj:drought', 'отсутствующая', 'возникшая', 'proc:drought_onset', 'почва длительно испытывает недостаток влаги', '', 1, 'world:dynamics/dk2wx/30'),
  ('obj:flood', 'отсутствующее', 'возникшее', 'proc:flood_onset', 'вода вышла за пределы вместимости местности', '', 1, 'world:dynamics/dk2wx/30');
