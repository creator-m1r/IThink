-- Осадки и атмосферные явления: связи динамики погоды.
-- Существующие процессы осадков, росы, тумана, снега, града, инея и грозового
-- порога принадлежат своим владельцам; здесь добавляются только связи и недостающие процессы.
-- Источники описаний: БРЭ, статьи «Осадки», «Туман», «Роса», «Иней», «Гололёд»,
-- «Радуга», «Гроза», «Молния», «Гром»; школьные учебники физики и географии.
-- Метка строк: world:dynamics/dk2wx/20.

DELETE FROM rita_process WHERE source = 'world:dynamics/dk2wx/20';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2wx/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk2wx/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk2wx/20';
DELETE FROM rita_process_role WHERE process IN ('proc:glaze_ice_formation', 'proc:rainbow_formation', 'proc:thunder_generation');
DELETE FROM rita_process_rule WHERE process IN ('proc:glaze_ice_formation', 'proc:rainbow_formation', 'proc:thunder_generation');
DELETE FROM rita_process_trigger WHERE process IN ('proc:glaze_ice_formation', 'proc:rainbow_formation', 'proc:thunder_generation');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:glaze_ice_formation', 'образование гололёда', 'phase', 'переохлаждённые капли дождя или мороси замерзают на поверхности и образуют слой льда', 'world:dynamics/dk2wx/20'),
  ('proc:rainbow_formation', 'образование радуги', 'transformation', 'солнечный свет преломляется, отражается и разлагается на цвета в каплях воды', 'world:dynamics/dk2wx/20'),
  ('proc:thunder_generation', 'образование грома', 'motion', 'молния резко нагревает воздух, воздух расширяется и распространяет звуковую волну', 'world:dynamics/dk2wx/20');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:glaze_ice_formation', 'agent', 'obj:rain', 'переохлаждённые капли'),
  ('proc:glaze_ice_formation', 'object', 'obj:glaze_ice', 'поверхность с гололёдом'),
  ('proc:glaze_ice_formation', 'medium', 'obj:surface', 'поверхность'),
  ('proc:rainbow_formation', 'agent', 'obj:light', 'солнечный свет'),
  ('proc:rainbow_formation', 'object', 'obj:rainbow', 'радуга'),
  ('proc:rainbow_formation', 'medium', 'obj:water', 'капли воды'),
  ('proc:thunder_generation', 'agent', 'obj:lightning', 'молния'),
  ('proc:thunder_generation', 'object', 'obj:air', 'воздух'),
  ('proc:thunder_generation', 'medium', 'obj:atmosphere', 'атмосфера');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:glaze_ice_formation', 'is_a', 'proc:a_phase', 'жидкая вода переходит в твёрдый лёд на поверхности', 'world:dynamics/dk2wx/20'),
  ('proc:glaze_ice_formation', 'concept', 'obj:glaze_ice', NULL, 'world:dynamics/dk2wx/20'),
  ('proc:glaze_ice_formation', 'opposite', 'proc:melting', 'ледяной слой тает при нагревании', 'world:dynamics/dk2wx/20'),
  ('proc:rainbow_formation', 'is_a', 'proc:a_transformation', 'свет преобразуется в наблюдаемую цветовую дугу', 'world:dynamics/dk2wx/20'),
  ('proc:rainbow_formation', 'is_a', 'proc:a_spread', 'свет распространяется и меняет направление в каплях', 'world:dynamics/dk2wx/20'),
  ('proc:rainbow_formation', 'concept', 'obj:rainbow', NULL, 'world:dynamics/dk2wx/20'),
  ('proc:thunder_generation', 'is_a', 'proc:a_spread', 'звуковое возмущение распространяется в воздухе', 'world:dynamics/dk2wx/20'),
  ('proc:thunder_generation', 'is_a', 'proc:a_transformation', 'нагрев и расширение воздуха порождают звуковое явление', 'world:dynamics/dk2wx/20'),
  ('proc:thunder_generation', 'concept', 'obj:thunder', NULL, 'world:dynamics/dk2wx/20'),
  ('proc:thunderstorm_threshold', 'causes', 'proc:thunder_generation', 'электрический пробой воздуха создаёт резкое расширение и звук', 'world:dynamics/dk2wx/20'),
  ('proc:rainfall', 'enables', 'proc:rainbow_formation', 'капли дождя рассеивают солнечный свет', 'world:dynamics/dk2wx/20'),
  ('proc:snowfall', 'part_of', 'proc:precipitation_weather', 'снегопад является разновидностью осадков', 'world:dynamics/dk2wx/20'),
  ('proc:hailfall', 'part_of', 'proc:precipitation_weather', 'выпадение града является разновидностью осадков', 'world:dynamics/dk2wx/20'),
  ('proc:dew_formation', 'is_a', 'proc:a_phase', 'роса возникает при конденсации водяного пара на поверхности', 'world:dynamics/dk2wx/20'),
  ('proc:fog_formation', 'is_a', 'proc:a_phase', 'туман возникает при конденсации водяного пара в приземном воздухе', 'world:dynamics/dk2wx/20'),
  ('proc:fog_formation', 'enables', 'proc:rainbow_formation', 'капли воды в воздухе могут рассеивать солнечный свет', 'world:dynamics/dk2wx/20');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:glaze_ice', 'отсутствующий', 'образовавшийся', 'proc:glaze_ice_formation', 'переохлаждённые капли замёрзли на поверхности', '', 1, 'world:dynamics/dk2wx/20'),
  ('obj:rainbow', 'невидимая', 'видимая', 'proc:rainbow_formation', 'солнечный свет попадает в капли воды под подходящим углом наблюдения', '', 1, 'world:dynamics/dk2wx/20'),
  ('obj:air', 'обычный', 'расширенный', 'proc:thunder_generation', 'молния резко нагрела воздух и вызвала его расширение', '', 0, 'world:dynamics/dk2wx/20');
