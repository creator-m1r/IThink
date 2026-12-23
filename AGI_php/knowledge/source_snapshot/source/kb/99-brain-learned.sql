-- Журнал ворот выученного (Rita/brain/knowledge/world/RitaLearned.php, D-300r): каждая запись выученного в картину мира —
-- строка: когда, основание (told, self, stage, hypothesis, law, human), операция, таблица, значения, сколько строк.
CREATE TABLE IF NOT EXISTS rita_learned_log (
  at     VARCHAR(30) NOT NULL,
  basis  VARCHAR(12) NOT NULL,
  op     VARCHAR(8) NOT NULL,
  tbl    VARCHAR(40) NOT NULL,
  args   TEXT NOT NULL,
  n      INTEGER NOT NULL DEFAULT 0
);
