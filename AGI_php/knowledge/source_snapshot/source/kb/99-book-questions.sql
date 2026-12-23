-- Речевые основания вопросов чтения. Временная очередь хранит только порт, не Rita/kb.
CREATE TABLE IF NOT EXISTS rita_book_question_rule (
  reason VARCHAR(40) PRIMARY KEY,
  template TEXT NOT NULL
);
REPLACE INTO rita_book_question_rule (reason, template) VALUES
 ('unparsed', 'В книге «{book}», глава «{chapter}», страница «{page}» не разобрано предложение: «{quote}». Какое действие или связь здесь описаны?'),
 ('missing_entity', 'В книге «{book}», глава «{chapter}», страница «{page}» в цитате «{quote}» названо «{term}», но этого понятия нет в картине мира. Что это такое?'),
 ('missing_link', 'В книге «{book}», глава «{chapter}», страница «{page}» в цитате «{quote}» не определена связь между «{subject}» и «{object}». Какую связь утверждает книга?'),
 ('ambiguous_word', 'В книге «{book}», глава «{chapter}», страница «{page}» слово в цитате «{quote}» разобрано неоднозначно. Какое значение слова «{term}» нужно здесь использовать?'),
 ('ambiguous_role', 'В книге «{book}», глава «{chapter}», страница «{page}» роль понятия в цитате «{quote}» разобрана неоднозначно. Кто или что здесь действует и над чем?'),
 ('contradiction', 'В книге «{book}», глава «{chapter}», страница «{page}» цитата «{quote}» расходится с уже имеющимся утверждением. Какое из утверждений следует считать верным?');

-- Слова определения в ответе на вопрос разговора (RitaConversationQuestions::meaningfulDefinition):
-- связки пропускаются при поиске главного слова, отрицание в начале — не определение.
DELETE FROM rita_order WHERE version = 1 AND tbl = 'learn.definition';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('learn.definition', 1, 10, 'это', 'copula', NULL),
  ('learn.definition', 1, 20, 'есть', 'copula', NULL),
  ('learn.definition', 1, 30, 'является', 'copula', NULL),
  ('learn.definition', 1, 40, 'представляет', 'copula', NULL),
  ('learn.definition', 1, 50, 'собой', 'copula', NULL),
  ('learn.definition', 1, 60, 'не', 'neg', 'отрицание в начале: «не металл» — не определение'),
  ('learn.definition', 1, 70, 'ни', 'neg', NULL);
