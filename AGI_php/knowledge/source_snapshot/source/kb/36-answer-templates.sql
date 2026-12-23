-- Шаблоны ответов для типов вопросов.
REPLACE INTO rita_answer_tpl (id, template, note_ru) VALUES
  ('who', '{title} — {predicate}: {object}.', 'Кто'),
  ('what', 'Это {title}. {fact_line}', 'Что'),
  ('when', '{title} относится к {object}.', 'Когда'),
  ('where', '{title} находится: {object}.', 'Где'),
  ('why', 'Причина: {object}.', 'Почему'),
  ('how', '{object}.', 'Как'),
  ('definition', '{title} — это {object} ({predicate}).', 'Определение'),
  ('compare', 'Общее: {common}. Различия: {different}.', 'Сравнение');
