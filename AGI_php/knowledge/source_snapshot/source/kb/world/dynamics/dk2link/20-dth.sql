-- Мосты undergoes -> процессы: сущность претерпевает действие, а процесс
-- уже описан владельцем своей динамической дорожки.
-- Метка строк: world:dynamics/dk2link/20.

DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2link/20';

-- В rita_relation undergoes сохранены понятия действий act:*. Связь concept
-- с тем же понятием делает процесс видимым для RitaProcessAbstract::entityDynamics.
REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:melting', 'concept', 'act:melt', 'лёд претерпевает плавление', 'world:dynamics/dk2link/20'),
  ('proc:forging', 'concept', 'act:process', 'ковка является обработкой заготовки', 'world:dynamics/dk2link/20'),
  ('proc:fermentation', 'concept', 'act:process', 'брожение является химической обработкой вещества', 'world:dynamics/dk2link/20'),
  ('proc:kettle_boiling', 'concept', 'act:process', 'кипячение является тепловой обработкой воды', 'world:dynamics/dk2link/20'),
  ('proc:baking', 'concept', 'act:process', 'выпечка является тепловой обработкой продукта', 'world:dynamics/dk2link/20');
