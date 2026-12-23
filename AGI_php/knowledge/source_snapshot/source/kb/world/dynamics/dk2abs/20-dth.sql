-- Сверка выведенной абстракции процессов с их объявленными родами.
-- Метка строк: world:dynamics/dk2abs/20.
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2abs/20';

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:surface_fall', 'is_a', 'proc:a_depletion', 'высота убывает до нуля при падении на поверхность', 'world:dynamics/dk2abs/20'),
  ('proc:altitude_fall', 'is_a', 'proc:a_depletion', 'высота убывает до нуля при падении', 'world:dynamics/dk2abs/20'),
  ('proc:avalanche', 'is_a', 'proc:a_accumulation', 'нагрузка на склон накапливается до срыва', 'world:dynamics/dk2abs/20'),
  ('proc:car_acceleration', 'is_a', 'proc:a_threshold', 'скорость нарастает до заданного предела', 'world:dynamics/dk2abs/20'),
  ('proc:car_braking', 'is_a', 'proc:a_accumulation', 'скорость изменяется последовательным добавлением ускорения за шаг', 'world:dynamics/dk2abs/20'),
  ('proc:engine_overheating', 'is_a', 'proc:a_accumulation', 'температура двигателя накапливает подведённую теплоту', 'world:dynamics/dk2abs/20'),
  ('proc:fall_drag', 'is_a', 'proc:a_depletion', 'высота падающего тела убывает до земли', 'world:dynamics/dk2abs/20'),
  ('proc:free_fall', 'is_a', 'proc:a_depletion', 'запас высоты исчерпывается при падении', 'world:dynamics/dk2abs/20'),
  ('proc:friction_braking', 'is_a', 'proc:a_depletion', 'скорость убывает под действием тормозящего трения', 'world:dynamics/dk2abs/20'),
  ('proc:friction_heating', 'is_a', 'proc:a_threshold', 'накопленная теплота может перейти предел нагрева', 'world:dynamics/dk2abs/20'),
  ('proc:landslide', 'is_a', 'proc:a_accumulation', 'нагрузка на склон накапливается до срыва', 'world:dynamics/dk2abs/20'),
  ('proc:pump_operation', 'is_a', 'proc:a_accumulation', 'объём в приёмнике растёт на приток', 'world:dynamics/dk2abs/20'),
  ('proc:pump_operation', 'is_a', 'proc:a_threshold', 'накопленный объём достигает предела заполнения', 'world:dynamics/dk2abs/20'),
  ('proc:resistive_heating', 'is_a', 'proc:a_threshold', 'теплота накапливается до предела нагрева', 'world:dynamics/dk2abs/20'),
  ('proc:rolling_motion', 'is_a', 'proc:a_depletion', 'скорость уменьшается из-за сопротивления качению', 'world:dynamics/dk2abs/20'),
  ('proc:sliding_friction', 'is_a', 'proc:a_depletion', 'скорость уменьшается из-за трения скольжения', 'world:dynamics/dk2abs/20'),
  ('proc:stress_accumulation', 'is_a', 'proc:a_threshold', 'накопленное напряжение переходит предел разрушения', 'world:dynamics/dk2abs/20'),
  ('proc:thermal_expansion', 'is_a', 'proc:a_threshold', 'расширение достигает заданного предела', 'world:dynamics/dk2abs/20'),
  ('proc:geyser_eruption', 'is_a', 'proc:a_accumulation', 'давление нагретой воды и пара накапливается до выброса', 'world:dynamics/dk2abs/20'),
  ('proc:volcanic_eruption', 'is_a', 'proc:a_accumulation', 'давление магмы и газов накапливается до извержения', 'world:dynamics/dk2abs/20'),
  ('proc:water_erosion', 'is_a', 'proc:a_depletion', 'поток уносит часть материала с поверхности', 'world:dynamics/dk2abs/20'),
  ('proc:water_erosion', 'is_a', 'proc:a_accumulation', 'уносимый материал накапливается в отложениях', 'world:dynamics/dk2abs/20'),
  ('proc:wind_erosion', 'is_a', 'proc:a_depletion', 'ветер уносит часть материала с поверхности', 'world:dynamics/dk2abs/20'),
  ('proc:wind_erosion', 'is_a', 'proc:a_accumulation', 'переносимый материал накапливается в отложениях', 'world:dynamics/dk2abs/20'),
  ('proc:yielding', 'is_a', 'proc:a_accumulation', 'деформация накапливается при нагружении до текучести', 'world:dynamics/dk2abs/20');
