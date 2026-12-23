-- Гидравлика и пневматика, задача 3: события и причины. Цепочки работы гидросистемы: насос перекачивает масло →
-- давление растёт → гидроцилиндр толкает поршень; нажатие на рукоятку → малый поршень давит на масло → давление
-- передаётся → домкрат поднимает груз (закон Паскаля); резкое закрытие клапана → гидравлический удар → трубопровод
-- лопается; износ уплотнения → утечка → давление снижается; воздух в масле → работа рывками; засорение фильтра →
-- расход падает; густое масло на морозе → кавитация → разрушение насоса. Пневматика: компрессор сжимает воздух →
-- ресивер накапливает воздух → пневмоцилиндр толкает поршень. Новых понятий нет: участники созданы в
-- 10-concepts.sql и 20-liquid-pressure.sql либо принадлежат другим ветвям (давление — физика, воздух — быт,
-- поршень — транспорт, насос и трубопровод — техника пищи); здесь они только участники событий.
-- Метка строк — source = 'world:hydraulics/30'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Гидравлический удар», «Кавитация», «Гидропривод», «Домкрат»,
-- «Гидравлический пресс», «Компрессор», «Пневматика»; учебник физики, 7 класс, раздел «Давление жидкостей и газов»;
-- учебник физики, 8 класс, раздел «Закон Паскаля»; учебник «Технология», раздел «Гидравлические и пневматические
-- устройства».

DELETE FROM rita_event WHERE source = 'world:hydraulics/30';
DELETE FROM rita_causal WHERE source = 'world:hydraulics/30';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:hyd_pump_pumps_oil', 'obj:hydraulic_pump', 'sg', 'перекачивать/перекачать', 'масло:acc_sg', 0, NULL, 'world:hydraulics/30'),
  ('ev:hyd_pressure_rises', 'obj:pressure', 'sg', 'расти/вырасти', 'в гидросистема:prep_sg', 0, 'высокий', 'world:hydraulics/30'),
  ('ev:hyd_cylinder_pushes_piston', 'obj:hydraulic_cylinder', 'sg', 'толкать', 'поршень:acc_sg', 0, NULL, 'world:hydraulics/30'),
  ('ev:hyd_piston_moves', 'obj:piston', 'sg', 'двигаться', 'в гидроцилиндр:prep_sg', 0, NULL, 'world:hydraulics/30'),
  ('ev:hyd_handle_pressed', 'word:кто-то', 'sg', 'нажимать/нажать', 'на рукоятка:acc_sg', 0, NULL, 'world:hydraulics/30'),
  ('ev:hyd_small_piston_presses', 'obj:piston', 'sg', 'давить', 'на масло:acc_sg', 0, NULL, 'world:hydraulics/30'),
  ('ev:hyd_pressure_transfers', 'obj:pressure', 'sg', 'передаваться', 'на поршень:acc_sg', 0, NULL, 'world:hydraulics/30'),
  ('ev:hyd_jack_lifts_load', 'obj:jack', 'sg', 'поднимать/поднять', 'груз:acc_sg', 0, NULL, 'world:hydraulics/30'),
  ('ev:hyd_jack_holds_load', 'obj:jack', 'sg', 'удерживать', 'груз:acc_sg', 0, NULL, 'world:hydraulics/30'),
  ('ev:hyd_valve_closed', 'word:кто-то', 'sg', 'закрывать/закрыть', 'клапан:acc_sg резко', 0, NULL, 'world:hydraulics/30'),
  ('ev:hyd_water_hammer', 'obj:water_hammer', 'sg', 'возникать/возникнуть', 'в трубопровод:prep_sg', 0, NULL, 'world:hydraulics/30'),
  ('ev:hyd_line_bursts', 'obj:hydraulic_line', 'sg', 'лопаться/лопнуть', '', 0, NULL, 'world:hydraulics/30'),
  ('ev:hyd_seal_worn', 'obj:seal_mech', 'sg', 'изнашиваться/износиться', '', 0, 'изношенный', 'world:hydraulics/30'),
  ('ev:hyd_leak_appears', 'obj:leak', 'sg', 'появляться', 'в соединение:prep_sg', 0, NULL, 'world:hydraulics/30'),
  ('ev:hyd_pressure_drops', 'obj:pressure', 'sg', 'снижаться/снизиться', 'в гидросистема:prep_sg', 0, 'низкий', 'world:hydraulics/30'),
  ('ev:hyd_air_enters_oil', 'obj:air', 'sg', 'попадать/попасть', 'в масло:acc_sg', 0, NULL, 'world:hydraulics/30'),
  ('ev:hyd_system_jerks', 'obj:hydraulic_system', 'sg', 'работать', 'рывками', 0, NULL, 'world:hydraulics/30'),
  ('ev:hyd_filter_clogs', 'obj:filter', 'sg', 'засоряться/засориться', '', 0, 'засорённый', 'world:hydraulics/30'),
  ('ev:hyd_flow_drops', 'obj:liquid_flow', 'sg', 'снижаться/снизиться', '', 0, 'низкий', 'world:hydraulics/30'),
  ('ev:hyd_oil_thickens', 'obj:hydraulic_oil', 'sg', 'густеть/загустеть', '', 0, 'густой', 'world:hydraulics/30'),
  ('ev:hyd_cavitation_appears', 'obj:cavitation', 'sg', 'возникать/возникнуть', 'в насос:prep_sg', 0, NULL, 'world:hydraulics/30'),
  ('ev:hyd_cavitation_destroys', 'obj:cavitation', 'sg', 'разрушать/разрушить', 'насос:acc_sg', 0, NULL, 'world:hydraulics/30'),
  ('ev:hyd_compressor_compresses_air', 'obj:compressor', 'sg', 'сжимать/сжать', 'воздух:acc_sg', 0, NULL, 'world:hydraulics/30'),
  ('ev:hyd_receiver_stores_air', 'obj:receiver', 'sg', 'накапливать', 'воздух:acc_sg', 0, NULL, 'world:hydraulics/30'),
  ('ev:hyd_pneumatic_cylinder_pushes_piston', 'obj:pneumatic_cylinder', 'sg', 'толкать', 'поршень:acc_sg', 0, NULL, 'world:hydraulics/30'),
  ('ev:hyd_gate_valve_closes', 'obj:gate_valve', 'sg', 'закрываться/закрыться', '', 0, NULL, 'world:hydraulics/30'),
  ('ev:hyd_flow_stops', 'word:поток', 'sg', 'останавливаться', '', 0, NULL, 'world:hydraulics/30'),
  ('ev:hyd_flow_reverses', 'word:поток', 'sg', 'менять/сменить', 'направление:acc_sg', 0, NULL, 'world:hydraulics/30'),
  ('ev:hyd_check_valve_closes', 'obj:check_valve', 'sg', 'закрываться/закрыться', 'при обратный:prep_sg_m поток:prep_sg', 0, NULL, 'world:hydraulics/30'),
  ('ev:hyd_manometer_shows_pressure', 'obj:manometer', 'sg', 'показывать/показать', 'давление:acc_sg', 0, NULL, 'world:hydraulics/30'),
  ('ev:hyd_press_presses_part', 'obj:hydraulic_press', 'sg', 'давить', 'на деталь:acc_sg', 0, NULL, 'world:hydraulics/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:hyd_pump_pumps_oil', 'ev:hyd_pressure_rises', 1, 'world:hydraulics/30'),
  ('ev:hyd_pressure_rises', 'ev:hyd_cylinder_pushes_piston', 2, 'world:hydraulics/30'),
  ('ev:hyd_cylinder_pushes_piston', 'ev:hyd_piston_moves', 3, 'world:hydraulics/30'),
  ('ev:hyd_pressure_rises', 'ev:hyd_manometer_shows_pressure', 4, 'world:hydraulics/30'),
  ('ev:hyd_pressure_rises', 'ev:hyd_press_presses_part', 5, 'world:hydraulics/30'),
  ('ev:hyd_handle_pressed', 'ev:hyd_small_piston_presses', 6, 'world:hydraulics/30'),
  ('ev:hyd_small_piston_presses', 'ev:hyd_pressure_transfers', 7, 'world:hydraulics/30'),
  ('ev:hyd_pressure_transfers', 'ev:hyd_jack_lifts_load', 8, 'world:hydraulics/30'),
  ('ev:hyd_jack_lifts_load', 'ev:hyd_jack_holds_load', 9, 'world:hydraulics/30'),
  ('ev:hyd_valve_closed', 'ev:hyd_water_hammer', 10, 'world:hydraulics/30'),
  ('ev:hyd_water_hammer', 'ev:hyd_line_bursts', 11, 'world:hydraulics/30'),
  ('ev:hyd_seal_worn', 'ev:hyd_leak_appears', 12, 'world:hydraulics/30'),
  ('ev:hyd_leak_appears', 'ev:hyd_pressure_drops', 13, 'world:hydraulics/30'),
  ('ev:hyd_air_enters_oil', 'ev:hyd_system_jerks', 14, 'world:hydraulics/30'),
  ('ev:hyd_filter_clogs', 'ev:hyd_flow_drops', 15, 'world:hydraulics/30'),
  ('ev:winter_comes', 'ev:hyd_oil_thickens', 16, 'world:hydraulics/30'),
  ('ev:hyd_oil_thickens', 'ev:hyd_cavitation_appears', 17, 'world:hydraulics/30'),
  ('ev:hyd_cavitation_appears', 'ev:hyd_cavitation_destroys', 18, 'world:hydraulics/30'),
  ('ev:hyd_compressor_compresses_air', 'ev:hyd_receiver_stores_air', 19, 'world:hydraulics/30'),
  ('ev:hyd_receiver_stores_air', 'ev:hyd_pneumatic_cylinder_pushes_piston', 20, 'world:hydraulics/30'),
  ('ev:hyd_gate_valve_closes', 'ev:hyd_flow_stops', 21, 'world:hydraulics/30'),
  ('ev:hyd_flow_reverses', 'ev:hyd_check_valve_closes', 22, 'world:hydraulics/30'),
  ('ev:hyd_check_valve_closes', 'ev:hyd_flow_stops', 23, 'world:hydraulics/30');
