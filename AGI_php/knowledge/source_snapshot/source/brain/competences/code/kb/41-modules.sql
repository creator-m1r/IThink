-- Модули библиотеки по семействам: алгоритмы одного семейства — в одном файле проекта.
REPLACE INTO rc_code_module (kind, module, title_ru) VALUES
  ('search', 'searching', 'Поиск'),
  ('sort', 'sorting', 'Сортировки'),
  ('math', 'maths', 'Числовые алгоритмы'),
  ('string', 'strings', 'Алгоритмы над строками'),
  ('array', 'lists', 'Алгоритмы над списками'),
  ('dp', 'dynamic', 'Динамическое программирование'),
  ('graph', 'graphs', 'Алгоритмы на графах'),
  ('struct', 'structures', 'Структуры данных'),
  ('legacy', 'legacy', 'Алгоритмы из прежней базы RCX'),
  ('custom', 'custom', 'Свои блоки (написаны в студии, проверены Ритой)');
