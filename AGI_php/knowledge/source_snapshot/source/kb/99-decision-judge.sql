-- Общий судья слоя решений и оценки (D-486m): Rita/brain/decision/RitaJudge.php. Оценщики, веса, нормы решения и слова.
-- Пары — «ключ=значение» через черту.
DELETE FROM rita_order WHERE version = 1 AND tbl = 'plan.judge';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('plan.judge', 1, 10, 'evaluators', 'library|model|range|dims|research|world|experience|assumption', 'оценщики по порядку (убрать — выключить)'),
  ('plan.judge', 1, 20, 'weights', 'library=0.85|model=0.45|range=0.4|dims=0.6|dims_repaired=0.35|world_agree=0.6|world_object=0.9|experience=0.3|assumption=0.2', 'вес свидетельства каждого оценщика'),
  ('plan.judge', 1, 30, 'safety_domains', 'dom:science.medicine', 'области, где решение касается безопасности человека'),
  ('plan.judge', 1, 40, 'safety_words', 'давлен|газ|высоковольт|подъём|грузоподъём|взрыв|лекарств|доз|отравл', 'слова задачи, при которых решение касается безопасности'),
  ('plan.judge', 1, 50, 'external_kinds', 'design', 'виды задач, где допущения затрагивают заданное человеком (спросить)'),
  ('plan.judge', 1, 60, 'reversibility', 'engineering=medium|design=medium|procedure=high|comparison=high', 'обратимость решения по виду задачи'),
  ('plan.judge', 1, 70, 'uncertainty', 'engineering=computational|design=goal|procedure=physical|comparison=goal', 'род неопределённости по виду задачи (rita_uncertainty_rule)'),
  ('plan.judge', 1, 80, 'loss', 'low=1|medium=3|high=10', 'потеря при ошибке по цене ошибки задачи'),
  ('plan.judge', 1, 90, 'limits', 'world_sentences=6', 'сколько предложений модели сверять с картиной мира'),
  ('plan.judge', 1, 100, 'line', 'Оценка: уверена примерно на {pct} %; проверки: {checks}.', 'строка оценки в ответе'),
  ('plan.judge', 1, 110, 'check_sep', ', ', 'разделитель проверок'),
  ('plan.judge', 1, 120, 'mark', 'support=✓|refute=✗|context=~', 'знак исхода проверки'),
  ('plan.judge', 1, 130, 'check_name', 'library=метод из библиотеки|model=предложение модели|range=диапазон|dims=размерность|research=источники|world=картина мира|experience=опыт|assumption=допущения', 'имя оценщика для человека'),
  ('plan.judge', 1, 140, 'action', 'block=Это касается безопасности: перед применением проверь расчёт у специалиста и по нормам.|ask=Результат зависит от заданного тобой: уточни допущения, и я пересчитаю.|experiment=Риск ошибки заметный: стоит проверить вторым расчётом или опытом.', 'что сказать по решению судьи');
