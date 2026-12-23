-- Информатика и вычислительная техника: поздняя история области, задача 240.
-- Новых понятий, связей и чисел нет: история продолжает шаги n = 30...43 из задачи 140.
-- Метка строк — source = 'world:computing/240'.
-- Источники: официальные сообщения Python Software Foundation, Linux kernel, Kubernetes,
-- Git, PostgreSQL, Canonical, Node.js и Android.

DELETE FROM rita_history WHERE source = 'world:computing/240';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.computing', 44, 2025, '2025', 'В 2025 году вышел Python 3.14 с обновлениями языка и стандартной библиотеки.', 'obj:programming_language', 'world:computing/240 — Python Software Foundation, «Python 3.14.0», 2025'),
  ('dom:technology.computing', 45, 2025, '2025', 'В 2025 году вышла версия ядра Linux 6.14 с новыми возможностями операционной системы.', 'obj:operating_system', 'world:computing/240 — Linux kernel, «Linux 6.14», 2025'),
  ('dom:technology.computing', 46, 2025, '2025', 'В 2025 году вышла версия Kubernetes 1.33 для управления приложениями в контейнерах.', 'obj:program', 'world:computing/240 — Kubernetes Blog, «Kubernetes v1.33: Upleveling the Platform Engineering Experience», 2025'),
  ('dom:technology.computing', 47, 2025, '2025', 'В 2025 году вышла версия системы управления версиями Git 2.50.', 'obj:version_control', 'world:computing/240 — Git project, «Git 2.50.0», 2025'),
  ('dom:technology.computing', 48, 2025, '2025', 'В 2025 году вышла система управления базами данных PostgreSQL 18.', 'obj:database', 'world:computing/240 — PostgreSQL Global Development Group, «PostgreSQL 18 Released», 2025'),
  ('dom:technology.computing', 49, 2025, '2025', 'В 2025 году вышла операционная система Ubuntu 25.04.', 'obj:operating_system', 'world:computing/240 — Canonical, «Ubuntu 25.04 released», 2025'),
  ('dom:technology.computing', 50, 2025, '2025', 'В 2025 году вышла версия среды выполнения Node.js 24 с обновлениями платформы для программ.', 'obj:program', 'world:computing/240 — Node.js, «Node.js 24 is now available», 2025'),
  ('dom:technology.computing', 51, 2025, '2025', 'В 2025 году вышла операционная система Android 16 для поддерживаемых мобильных устройств.', 'obj:operating_system', 'world:computing/240 — Android Developers Blog, «Android 16 is here», 2025');
