-- Динамика географии: выветривание, эрозия, перенос и формы рельефа.
-- Источники описаний: БРЭ и школьные учебники географии по выветриванию,
-- эрозии, почвообразованию, оползням, лавинам и аккумулятивным формам рельефа.
-- Числовые входы сцен не являются постоянными мира: они передаются через --set.
-- Метка файла: world:dynamics/dgeo/20.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dgeo/20';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dgeo/20';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dgeo/20';
DELETE FROM rita_domain_member WHERE source = 'world:dynamics/dgeo/20';
DELETE FROM rita_process WHERE source = 'world:dynamics/dgeo/20';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dgeo/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dgeo/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dgeo/20';
DELETE FROM rita_process_role WHERE process IN (
  'proc:weathering', 'proc:freeze_thaw_weathering', 'proc:chemical_weathering',
  'proc:water_erosion', 'proc:wind_erosion', 'proc:sediment_transfer',
  'proc:sediment_deposition', 'proc:soil_formation', 'proc:gully_formation',
  'proc:delta_formation', 'proc:dune_formation', 'proc:landslide', 'proc:avalanche'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:weathering', 'proc:freeze_thaw_weathering', 'proc:chemical_weathering',
  'proc:water_erosion', 'proc:wind_erosion', 'proc:sediment_transfer',
  'proc:sediment_deposition', 'proc:soil_formation', 'proc:gully_formation',
  'proc:delta_formation', 'proc:dune_formation', 'proc:landslide', 'proc:avalanche'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:weathering', 'proc:freeze_thaw_weathering', 'proc:chemical_weathering',
  'proc:water_erosion', 'proc:wind_erosion', 'proc:sediment_transfer',
  'proc:sediment_deposition', 'proc:soil_formation', 'proc:gully_formation',
  'proc:delta_formation', 'proc:dune_formation', 'proc:landslide', 'proc:avalanche'
);

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:weathering', 'выветривание', 'failure', 'разрушение и изменение горной породы на поверхности под действием воды, воздуха и колебаний температуры', 'world:dynamics/dgeo/20'),
  ('proc:freeze_thaw_weathering', 'морозное выветривание', 'failure', 'вода входит в трещины породы, замерзает, расширяется и постепенно раскалывает породу', 'world:dynamics/dgeo/20'),
  ('proc:chemical_weathering', 'химическое выветривание', 'chemical', 'вода и растворённые в ней вещества изменяют минералы и состав горной породы', 'world:dynamics/dgeo/20'),
  ('proc:water_erosion', 'водная эрозия', 'motion', 'поток воды отделяет частицы почвы или породы и уносит их по поверхности', 'world:dynamics/dgeo/20'),
  ('proc:wind_erosion', 'ветровая эрозия', 'motion', 'движущийся воздух отделяет и переносит частицы почвы или песка', 'world:dynamics/dgeo/20'),
  ('proc:sediment_transfer', 'перенос наносов', 'motion', 'поток воды или воздуха переносит отделённые частицы от источника к месту накопления', 'world:dynamics/dgeo/20'),
  ('proc:sediment_deposition', 'отложение наносов', 'motion', 'при уменьшении способности потока переносить частицы наносы оседают и накапливаются', 'world:dynamics/dgeo/20'),
  ('proc:soil_formation', 'почвообразование', 'chemical', 'минеральные частицы выветрелой породы соединяются с органическим веществом при участии воды и живых организмов', 'world:dynamics/dgeo/20'),
  ('proc:gully_formation', 'образование оврага', 'motion', 'сосредоточенный сток размывает склон и углубляет промоину до оврага', 'world:dynamics/dgeo/20'),
  ('proc:delta_formation', 'образование дельты', 'motion', 'наносы откладываются при входе реки в спокойный водоём и образуют разветвлённую аккумулятивную форму', 'world:dynamics/dgeo/20'),
  ('proc:dune_formation', 'образование дюны', 'motion', 'ветер переносит песок и откладывает его в песчаный холм', 'world:dynamics/dgeo/20'),
  ('proc:landslide', 'оползень', 'motion', 'масса грунта на склоне переходит порог устойчивости и скользит вниз', 'world:dynamics/dgeo/20'),
  ('proc:avalanche', 'лавина', 'motion', 'масса снега на склоне переходит порог устойчивости и движется вниз с усиливающимся потоком', 'world:dynamics/dgeo/20');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:weathering', 'agent', 'obj:water', 'вода и воздух'), ('proc:weathering', 'object', 'obj:rock', 'горная порода'),
  ('proc:freeze_thaw_weathering', 'agent', 'obj:water', 'вода в трещинах'), ('proc:freeze_thaw_weathering', 'object', 'obj:rock', 'горная порода'), ('proc:freeze_thaw_weathering', 'medium', 'obj:ice', 'лёд'),
  ('proc:chemical_weathering', 'agent', 'obj:water', 'вода'), ('proc:chemical_weathering', 'object', 'obj:rock', 'горная порода'), ('proc:chemical_weathering', 'medium', 'obj:air', 'воздух'),
  ('proc:water_erosion', 'agent', 'obj:soil', 'размываемая почва'), ('proc:water_erosion', 'object', 'obj:sand', 'переносимые частицы'), ('proc:water_erosion', 'medium', 'obj:water', 'поток воды'),
  ('proc:wind_erosion', 'agent', 'obj:soil', 'выдуваемая почва'), ('proc:wind_erosion', 'object', 'obj:sand', 'переносимые частицы'), ('proc:wind_erosion', 'medium', 'obj:wind', 'ветер'),
  ('proc:sediment_transfer', 'agent', 'obj:sand', 'наносы'), ('proc:sediment_transfer', 'object', 'obj:landform', 'место назначения'), ('proc:sediment_transfer', 'medium', 'obj:water', 'переносящий поток'),
  ('proc:sediment_deposition', 'agent', 'obj:sand', 'наносы'), ('proc:sediment_deposition', 'object', 'obj:landform', 'накопитель'), ('proc:sediment_deposition', 'medium', 'obj:water', 'ослабевающий поток'),
  ('proc:soil_formation', 'agent', 'obj:rock', 'выветрелая порода'), ('proc:soil_formation', 'object', 'obj:soil', 'почва'), ('proc:soil_formation', 'medium', 'obj:water', 'вода'),
  ('proc:gully_formation', 'agent', 'obj:water', 'сосредоточенный сток'), ('proc:gully_formation', 'object', 'obj:landform', 'склон'),
  ('proc:delta_formation', 'agent', 'obj:sand', 'наносы'), ('proc:delta_formation', 'object', 'obj:landform', 'дельтовая форма'), ('proc:delta_formation', 'medium', 'obj:water', 'река'),
  ('proc:dune_formation', 'agent', 'obj:wind', 'ветер'), ('proc:dune_formation', 'object', 'obj:dune', 'дюна'), ('proc:dune_formation', 'medium', 'obj:sand', 'песок'),
  ('proc:landslide', 'agent', 'obj:water', 'нагрузка от насыщения'), ('proc:landslide', 'object', 'obj:landform', 'устойчивый склон'),
  ('proc:avalanche', 'agent', 'obj:snow', 'снеговая нагрузка'), ('proc:avalanche', 'object', 'obj:landform', 'снежный склон');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:water_erosion', 1, 'medium.flow', 'medium.k * exec.g', 'кг/с', 'поток вещества задаётся воздействием агента; в сцене коэффициент medium.k передаётся явно, среда меняет масштаб через g; источник закона — второй закон Ньютона и закон сохранения вещества'),
  ('proc:water_erosion', 2, 'agent.q', 'max(0, agent.q - medium.flow * dt)', 'кг', 'запас размываемого материала убывает на перенесённый поток; источник — закон сохранения вещества'),
  ('proc:water_erosion', 3, 'object.q', 'object.q + medium.flow * dt', 'кг', 'переносимая фракция получает столько же, сколько ушло из источника; источник — закон сохранения вещества'),
  ('proc:wind_erosion', 1, 'medium.flow', 'medium.k * exec.g', 'кг/с', 'поток частиц задаётся воздействием ветра; коэффициент medium.k передаётся сценой, масштаб среды задаётся exec.g; источник — закон сохранения вещества'),
  ('proc:wind_erosion', 2, 'agent.q', 'max(0, agent.q - medium.flow * dt)', 'кг', 'запас почвы убывает на выдуваемый поток; источник — закон сохранения вещества'),
  ('proc:wind_erosion', 3, 'object.q', 'object.q + medium.flow * dt', 'кг', 'переносимая фракция получает столько же, сколько ушло из источника; источник — закон сохранения вещества'),
  ('proc:sediment_transfer', 1, 'agent.q', 'max(0, agent.q - medium.flow * dt)', 'кг', 'источник наносов теряет массу потока; источник — закон сохранения вещества'),
  ('proc:sediment_transfer', 2, 'object.q', 'object.q + medium.flow * dt', 'кг', 'приёмник получает перенесённую массу; источник — закон сохранения вещества'),
  ('proc:sediment_deposition', 1, 'object.q', 'object.q + agent.flow * dt', 'кг', 'накопитель увеличивается на осевшие наносы; источник — закон сохранения вещества'),
  ('proc:landslide', 1, 'agent.load', 'agent.load + agent.inflow * exec.g * dt', 'условные единицы', 'нагрузка на склон нарастает с поступлением воды; масштаб тяжести среды задаётся exec.g; источник — закон тяжести F = m*g'),
  ('proc:avalanche', 1, 'agent.load', 'agent.load + agent.inflow * exec.g * dt', 'условные единицы', 'нагрузка снежной массы на склон нарастает с поступлением снега; масштаб тяжести среды задаётся exec.g; источник — закон тяжести F = m*g');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:water_erosion', 1, 'agent.q <= 0', 'agent', 'размыт', '', 1, 'запас почвы размыт: остаток {agent.q} кг'),
  ('proc:wind_erosion', 1, 'agent.q <= 0', 'agent', 'выдут', '', 1, 'запас почвы выдут: остаток {agent.q} кг'),
  ('proc:landslide', 1, 'agent.load > object.limit', 'object', 'неустойчивый', '', 1, 'склон теряет устойчивость: нагрузка {agent.load} больше предела {object.limit}'),
  ('proc:avalanche', 1, 'agent.load > object.limit', 'object', 'неустойчивый', '', 1, 'снежный склон теряет устойчивость: нагрузка {agent.load} больше предела {object.limit}');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:weathering', 'is_a', 'proc:a_failure', 'порода постепенно теряет целостность', 'world:dynamics/dgeo/20'),
  ('proc:weathering', 'concept', 'obj:weathering', NULL, 'world:dynamics/dgeo/20'),
  ('proc:freeze_thaw_weathering', 'is_a', 'proc:weathering', NULL, 'world:dynamics/dgeo/20'),
  ('proc:freeze_thaw_weathering', 'part_of', 'proc:weathering', NULL, 'world:dynamics/dgeo/20'),
  ('proc:freeze_thaw_weathering', 'is_a', 'proc:a_failure', NULL, 'world:dynamics/dgeo/20'),
  ('proc:chemical_weathering', 'is_a', 'proc:weathering', NULL, 'world:dynamics/dgeo/20'),
  ('proc:chemical_weathering', 'part_of', 'proc:weathering', NULL, 'world:dynamics/dgeo/20'),
  ('proc:chemical_weathering', 'is_a', 'proc:a_transformation', 'минералы породы химически изменяются', 'world:dynamics/dgeo/20'),
  ('proc:water_erosion', 'is_a', 'proc:a_transfer', 'вода переносит вещество от почвы к наносам', 'world:dynamics/dgeo/20'),
  ('proc:water_erosion', 'concept', 'obj:erosion', NULL, 'world:dynamics/dgeo/20'),
  ('proc:wind_erosion', 'is_a', 'proc:a_transfer', 'ветер переносит вещество от почвы к песку', 'world:dynamics/dgeo/20'),
  ('proc:wind_erosion', 'concept', 'obj:erosion', NULL, 'world:dynamics/dgeo/20'),
  ('proc:sediment_transfer', 'is_a', 'proc:a_transfer', NULL, 'world:dynamics/dgeo/20'),
  ('proc:sediment_deposition', 'is_a', 'proc:a_accumulation', NULL, 'world:dynamics/dgeo/20'),
  ('proc:sediment_deposition', 'opposite', 'proc:sediment_transfer', 'отложение прекращает перенос', 'world:dynamics/dgeo/20'),
  ('proc:soil_formation', 'is_a', 'proc:a_transformation', NULL, 'world:dynamics/dgeo/20'),
  ('proc:weathering', 'enables', 'proc:soil_formation', 'выветривание создаёт минеральную основу почвы', 'world:dynamics/dgeo/20'),
  ('proc:gully_formation', 'is_a', 'proc:a_change', NULL, 'world:dynamics/dgeo/20'),
  ('proc:gully_formation', 'causes', 'proc:water_erosion', 'сосредоточение стока усиливает размыв', 'world:dynamics/dgeo/20'),
  ('proc:delta_formation', 'is_a', 'proc:a_accumulation', NULL, 'world:dynamics/dgeo/20'),
  ('proc:delta_formation', 'causes', 'proc:sediment_deposition', NULL, 'world:dynamics/dgeo/20'),
  ('proc:dune_formation', 'is_a', 'proc:a_accumulation', NULL, 'world:dynamics/dgeo/20'),
  ('proc:dune_formation', 'causes', 'proc:sediment_deposition', NULL, 'world:dynamics/dgeo/20'),
  ('proc:landslide', 'is_a', 'proc:a_threshold', 'нагрузка переходит предел устойчивости склона', 'world:dynamics/dgeo/20'),
  ('proc:landslide', 'is_a', 'proc:a_feedback', 'смещение уменьшает устойчивость и усиливает движение массы', 'world:dynamics/dgeo/20'),
  ('proc:landslide', 'concept', 'obj:landslide', NULL, 'world:dynamics/dgeo/20'),
  ('proc:avalanche', 'is_a', 'proc:a_threshold', 'снеговая нагрузка переходит предел устойчивости', 'world:dynamics/dgeo/20'),
  ('proc:avalanche', 'is_a', 'proc:a_feedback', 'начавшееся движение вовлекает новую снежную массу', 'world:dynamics/dgeo/20'),
  ('proc:water_erosion', 'causes', 'proc:gully_formation', NULL, 'world:dynamics/dgeo/20'),
  ('proc:wind_erosion', 'causes', 'proc:dune_formation', NULL, 'world:dynamics/dgeo/20'),
  ('proc:sediment_transfer', 'enables', 'proc:delta_formation', NULL, 'world:dynamics/dgeo/20'),
  ('proc:sediment_transfer', 'enables', 'proc:dune_formation', NULL, 'world:dynamics/dgeo/20'),
  ('proc:freeze_thaw_weathering', 'causes', 'proc:water_erosion', 'трещиноватая порода легче размывается', 'world:dynamics/dgeo/20'),
  ('proc:chemical_weathering', 'causes', 'proc:soil_formation', NULL, 'world:dynamics/dgeo/20');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:water_erosion', 'proc:a_transfer', 'agent.q', 'agent.q', 'world:dynamics/dgeo/20'),
  ('proc:water_erosion', 'proc:a_transfer', 'object.q', 'object.q', 'world:dynamics/dgeo/20'),
  ('proc:wind_erosion', 'proc:a_transfer', 'agent.q', 'agent.q', 'world:dynamics/dgeo/20'),
  ('proc:wind_erosion', 'proc:a_transfer', 'object.q', 'object.q', 'world:dynamics/dgeo/20'),
  ('proc:sediment_transfer', 'proc:a_transfer', 'agent.q', 'agent.q', 'world:dynamics/dgeo/20'),
  ('proc:sediment_transfer', 'proc:a_transfer', 'object.q', 'object.q', 'world:dynamics/dgeo/20'),
  ('proc:sediment_deposition', 'proc:a_accumulation', 'object.q', 'object.q', 'world:dynamics/dgeo/20'),
  ('proc:landslide', 'proc:a_threshold', 'object.q', 'agent.load', 'world:dynamics/dgeo/20'),
  ('proc:landslide', 'proc:a_threshold', 'object.q_limit', 'object.limit', 'world:dynamics/dgeo/20'),
  ('proc:avalanche', 'proc:a_threshold', 'object.q', 'agent.load', 'world:dynamics/dgeo/20'),
  ('proc:avalanche', 'proc:a_threshold', 'object.q_limit', 'object.limit', 'world:dynamics/dgeo/20');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:landslide', 'law', 'law:gravity', 'вес насыщенного грунта зависит от g среды', 'world:dynamics/dgeo/20'),
  ('proc:avalanche', 'law', 'law:gravity', 'вес снежной массы зависит от g среды', 'world:dynamics/dgeo/20'),
  ('proc:water_erosion', 'law', 'law:newton2', 'изменение потока связано с действием агента', 'world:dynamics/dgeo/20');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:rock', 'целая', 'выветрелая', 'proc:weathering', 'порода длительно подвергается воде, воздуху и изменению температуры', '', 0, 'world:dynamics/dgeo/20'),
  ('obj:rock', 'целая', 'расколотая', 'proc:freeze_thaw_weathering', 'вода в трещинах замерзает и расширяется', '', 0, 'world:dynamics/dgeo/20'),
  ('obj:rock', 'первичная', 'изменённая', 'proc:chemical_weathering', 'минералы породы вступают в химическое взаимодействие с водой и воздухом', '', 0, 'world:dynamics/dgeo/20'),
  ('obj:landform', 'устойчивый', 'неустойчивый', 'proc:landslide', 'нагрузка на склон превышает предел устойчивости', '', 0, 'world:dynamics/dgeo/20'),
  ('obj:landform', 'устойчивый', 'неустойчивый', 'proc:avalanche', 'снеговая нагрузка превышает предел устойчивости', '', 0, 'world:dynamics/dgeo/20'),
  ('obj:soil', 'порода', 'почва', 'proc:soil_formation', 'выветрелая минеральная основа соединяется с органическим веществом при участии воды', '', 0, 'world:dynamics/dgeo/20');
