-- Шаблоны рассказов и описания типов задач.
REPLACE INTO rita_story_tpl (id, kind, template) VALUES
  ('fact_line', 'fact', '{subject_title} — {predicate}: {object}.'),
  ('bio_artist', 'bio', '{name} — художник. Родился в {born} году в {country}, умер в {died} году.'),
  ('work_desc', 'work', '«{title}» — произведение {author}, {year} год, {material}.'),
  ('book_desc', 'book', '«{title}» — {genre} {author} ({year} год). {plot} Темы: {themes}.'),
  ('movement_desc', 'bio', '{name} — направление в искусстве, {period}, {country}.'),
  ('science_fact', 'science', '{subject_title}: {object}.'),
  ('influence', 'fact', '{name} испытал влияние: {list}.'),
  ('works_list', 'work', 'Основные работы: {list}.');

REPLACE INTO rita_solver (id, kind, name_ru) VALUES
  ('arithmetic', 'math', 'Арифметика'),
  ('equation', 'math', 'Уравнения и алгебра'),
  ('geometry', 'math', 'Геометрия'),
  ('physics', 'physics', 'Физика'),
  ('chemistry', 'chemistry', 'Химия'),
  ('graph_query', 'knowledge', 'Запрос к графу знаний'),
  ('story', 'story', 'Рассказ'),
  ('book_summary', 'story', 'Описание книги');
