-- Исполнитель ТЗ (D-603m, шифр Rita/learn/mind/83-task): вид шага → умение Риты. Данные, не код: новый вид — строка.
CREATE TABLE IF NOT EXISTS rita_task_kind (ord INTEGER PRIMARY KEY, kind TEXT, port TEXT, ask TEXT, pattern TEXT);
REPLACE INTO rita_task_kind (ord, kind, port, ask, pattern) VALUES
  (10, 'code', 'code', 'make', '(?i)(напиши|сделай|создай|собери|разработай).{0,40}(программ|скрипт|сайт|функци|класс|модул|проект|код|приложени|бот)'),
  (20, 'calc', 'think', '', '(?i)(реши|вычисли|посчитай|найди значение|сколько будет|рассчитай)|[0-9]+ *[-+*/×÷=] *[0-9]+'),
  (90, 'question', 'think', '', '.');
-- Регистрация модуля и ворота — в реестре Rita/kb/99-mind-hooks.sql (php Rita/tools/mind-hook.php).
