-- Режим обучения в окне Риты (D-677m): Алиса учит Риту, человек только запускает и останавливает.
-- Самый результативный из прошлых режимов — «Алиса учит Риту» (D-482m, quality): Рита сама выбирает, о чём спросить, по
-- пробелам своей картины мира. Слово владельца (29.11.2026): все знания Риты должны стать картиной мира и быть с ней
-- связаны — сначала спрашиваются понятия, которые у Риты уже есть, но без места в картине мира (нет рода is_a: знания из
-- разговоров, книг, прошлых уроков Алисы), затем понятия картины мира без сути; вопрос просит род, часть, состав и связи. Каждый шаг: вопрос Риты → ответ Алисы (alice.reply, alice_first) →
-- Рита читает ответ своим чтением во временную память (непроверенное) и пишет урок в rita_alice_lesson.
-- Окно (RitaChatController) берёт отсюда вопрос, запрос выбора понятия и паузу; код — порядок, слова — здесь.
DELETE FROM rita_order WHERE tbl = 'alice.teach';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('alice.teach', 1, 1, 'question', 'Что такое {x}? Начни ответ так: «{x} — это …» и назови более общий род. Затем коротко: частью чего это является, из чего состоит, для чего нужно и с чем связано.', 'вопрос Риты Алисе; {x} — понятие; ответ раскладывается по картине мира: род, часть, состав, назначение, связи'),
  ('alice.teach', 1, 2, 'next_sql', 'SELECT trim(c.mods || '' '' || c.head) FROM rita_concept c WHERE c.class = ''object'' AND c.status IN (''kb'', ''confirmed'', ''self'', ''given'') AND NOT EXISTS (SELECT 1 FROM rita_essence e WHERE e.concept = c.id AND e.rel = ''is_a'') AND NOT EXISTS (SELECT 1 FROM rita_alice_lesson l WHERE instr(l.question, '' '' || trim(c.mods || '' '' || c.head) || ''?'') > 0) ORDER BY (c.source LIKE ''world:%''), random() LIMIT 1', 'сначала: понятия, которые у Риты есть, но без места в картине мира (нет рода), из знаний не картины мира — первыми'),
  ('alice.teach', 1, 3, 'next_sql_2', 'SELECT trim(c.mods || '' '' || c.head) FROM rita_concept c WHERE c.status = ''kb'' AND c.class = ''object'' AND c.tail = '''' AND NOT EXISTS (SELECT 1 FROM rita_essence e WHERE e.concept = c.id AND e.n = 1) AND NOT EXISTS (SELECT 1 FROM rita_alice_lesson l WHERE instr(l.question, '' '' || trim(c.mods || '' '' || c.head) || ''?'') > 0) ORDER BY random() LIMIT 1', 'потом: понятия картины мира без сути'),
  ('alice.teach', 1, 4, 'pause', '2', 'пауза между шагами, с'),
  ('alice.teach', 1, 5, 'title', 'Обучение: Рита ↔ Алиса', 'название разговора обучения');
