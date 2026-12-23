-- Решения опираются на худший статус оснований (гипотеза H-РЕШ-1, Rita/docs/64-HYPOTHESES-JOURNEY.md, D-302r).
-- Слова-маркеры, по которым видно, что ответ честно говорит о предположении или незнании (аудит —
-- php Rita/tools/decision-audit.php). Метка строк — имя файла.
DELETE FROM rita_order WHERE tbl = 'decision.hedge' AND version = 1;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('decision.hedge', 1, 1, 'не знаю', 'unknown', 'прямое незнание'),
  ('decision.hedge', 1, 2, 'пока не знаю', 'unknown', 'незнание с обещанием'),
  ('decision.hedge', 1, 3, 'предполагаю', 'hypothesis', 'предположение'),
  ('decision.hedge', 1, 4, 'похоже', 'hypothesis', 'догадка'),
  ('decision.hedge', 1, 5, 'возможно', 'hypothesis', 'возможность'),
  ('decision.hedge', 1, 6, 'наверное', 'hypothesis', 'неуверенность'),
  ('decision.hedge', 1, 7, 'не уверена', 'hypothesis', 'неуверенность'),
  ('decision.hedge', 1, 8, 'по-видимому', 'hypothesis', 'вывод с оговоркой'),
  ('decision.hedge', 1, 9, 'кажется', 'hypothesis', 'впечатление'),
  ('decision.hedge', 1, 10, 'расскажи', 'unknown', 'просьба рассказать — признание незнания'),
  ('decision.hedge', 1, 11, 'о какой', 'unknown', 'уточняющий вопрос'),
  ('decision.hedge', 1, 12, 'может быть', 'hypothesis', 'причина-догадка («Может быть, шёл дождь…»)'),
  ('decision.hedge', 1, 13, 'не поняла', 'unknown', 'не поняла вопроса — просьба сказать иначе'),
  ('decision.hedge', 1, 14, 'не могу', 'unknown', 'нет метода или образа'),
  ('decision.hedge', 1, 15, 'обычно', 'assumed', 'допущение по роду («обычно у стола 4 ножки»)'),
  ('decision.hedge', 1, 16, 'как правило', 'assumed', 'допущение');
