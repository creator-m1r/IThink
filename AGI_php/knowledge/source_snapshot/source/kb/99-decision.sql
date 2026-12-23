-- Автономные проектные решения (Ф8-L3, D-424m; Rita/ai-engineer/26-AUTONOMOUS-DECISION-MAKING.md):
-- род неопределённости, кто её разрешает, и нормы цены информации. Слова, роды и нормы — данные, не строки PHP.
-- Совместимость MySQL/SQLite: только CREATE TABLE IF NOT EXISTS, REPLACE INTO и составные первичные ключи.

-- Род неопределённости → кто её разрешает: законы природы и расчёт проверяются опытом самой Риты,
-- целевые и внешние вопросы заказчика выносятся человеку. Слова в коде нет — есть строка данных.
CREATE TABLE IF NOT EXISTS rita_uncertainty_rule (
  kind        VARCHAR(16) NOT NULL PRIMARY KEY,
  resolves_by VARCHAR(16) NOT NULL,
  note_ru     TEXT,
  source      VARCHAR(40) NOT NULL
);

DELETE FROM rita_uncertainty_rule;
REPLACE INTO rita_uncertainty_rule (kind, resolves_by, note_ru, source) VALUES
  ('physical',      'lab',   'истина зависит от законов природы и геометрии: проверяется опытом', 'D-424m'),
  ('computational', 'lab',   'истина зависит от расчёта, сетки и модели: проверяется опытом',     'D-424m'),
  ('goal',          'human', 'истина зависит от воли и площадки заказчика: выносится человеку',  'D-424m');

-- Нормы цены информации: надёжность проверочного опыта по умолчанию (доля от полной ценности сведения).
-- Пороги риска auto_risk, ask_risk и цена опыта lab_cost — в 99-conscious-v2.sql (тот же tbl conscious.evi).
DELETE FROM rita_order WHERE version = 1 AND tbl = 'conscious.evi' AND key_name = 'lab_reliability';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('conscious.evi', 1, 40, 'lab_reliability', '0.85', 'надёжность проверочного опыта по умолчанию');
