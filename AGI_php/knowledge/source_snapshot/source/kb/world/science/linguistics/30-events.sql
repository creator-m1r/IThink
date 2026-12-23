-- Языкознание, задача 30: события и причины в языке и письме — ребёнок слышит речь и учится говорить, звуки и слоги
-- складываются в слова, слова — в предложения, предложения — в текст; люди пишут буквами, складывают алфавит, учатся
-- читать; письменность сохраняет знания, перевод книг разносит их по свету, словарь объясняет значения, пунктуация
-- помогает читать. Ссылки на события истории (ev:writing_appears) и общей картины мира (ev:words_form,
-- ev:knowledge_grows). Метка строк — source = 'world:linguistics/30'; договор данных — Rita/docs/24-WORLD-DOMAINS.md,
-- раздел 7. Сведения: Большая российская энциклопедия, статьи «Язык», «Речь», «Письмо», «Алфавит», «Перевод»,
-- «Словарь», «Пунктуация»; учебник русского языка для средней школы.

DELETE FROM rita_event WHERE source = 'world:linguistics/30';
DELETE FROM rita_causal WHERE source = 'world:linguistics/30';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:child_hears_speech', 'obj:child', 'sg', 'слышать/услышать', 'речь:acc_sg', 0, NULL, 'world:linguistics/30'),
  ('ev:child_learns_talk', 'obj:child', 'sg', 'учиться/научиться', 'говорить:inf', 0, NULL, 'world:linguistics/30'),
  ('ev:child_speaks', 'obj:child', 'sg', 'говорить/сказать', '', 0, NULL, 'world:linguistics/30'),
  ('ev:child_learns_read', 'obj:child', 'sg', 'осваивать/освоить', 'чтение:acc_sg', 0, NULL, 'world:linguistics/30'),
  ('ev:child_reads', 'obj:child', 'sg', 'читать/прочитать', 'книга:acc_sg', 0, NULL, 'world:linguistics/30'),
  ('ev:sounds_form_words', 'obj:speech_sound', 'pl', 'соединяться/соединиться', 'в слово:acc_pl', 0, NULL, 'world:linguistics/30'),
  ('ev:syllables_form_words', 'obj:syllable', 'pl', 'складываться', 'в слово:acc_pl', 0, NULL, 'world:linguistics/30'),
  ('ev:sentences_form_text', 'obj:sentence', 'pl', 'соединяться/соединиться', 'в текст:acc_sg', 0, NULL, 'world:linguistics/30'),
  ('ev:text_forms', 'obj:text', 'sg', 'появляться/появиться', '', 0, NULL, 'world:linguistics/30'),
  ('ev:people_write_letters', 'obj:human', 'pl', 'писать/написать', 'буква:ins_pl', 0, NULL, 'world:linguistics/30'),
  ('ev:letters_form_words', 'obj:letter', 'pl', 'складываться', 'в слово:acc_pl', 0, NULL, 'world:linguistics/30'),
  ('ev:people_arrange_letters', 'obj:human', 'pl', 'располагать/расположить', 'буква:acc_pl', 0, NULL, 'world:linguistics/30'),
  ('ev:letters_form_alphabet', 'obj:letter', 'pl', 'составлять/составить', 'алфавит:acc_sg', 0, NULL, 'world:linguistics/30'),
  ('ev:knowledge_preserved', 'obj:knowledge', 'pl', 'сохраняться', '', 0, NULL, 'world:linguistics/30'),
  ('ev:people_translate_books', 'obj:human', 'pl', 'переводить/перевести', 'книга:acc_pl', 0, NULL, 'world:linguistics/30'),
  ('ev:knowledge_spreads', 'obj:knowledge', 'pl', 'распространяться', '', 0, NULL, 'world:linguistics/30'),
  ('ev:dictionary_explains_words', 'obj:dictionary', 'sg', 'объяснять/объяснить', 'значение:acc_sg слово:gen_sg', 0, NULL, 'world:linguistics/30'),
  ('ev:punctuation_helps_read', 'obj:punctuation', 'sg', 'помогать/помочь', 'понимать:inf текст:acc_sg', 0, NULL, 'world:linguistics/30'),
  ('ev:text_understood', 'obj:text', 'sg', 'пониматься', '', 0, NULL, 'world:linguistics/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:child_hears_speech', 'ev:child_learns_talk', 1, 'world:linguistics/30'),
  ('ev:child_learns_talk', 'ev:child_speaks', 2, 'world:linguistics/30'),
  ('ev:child_speaks', 'ev:words_form', 3, 'world:linguistics/30'),
  ('ev:letters_form_alphabet', 'ev:child_learns_read', 1, 'world:linguistics/30'),
  ('ev:child_learns_read', 'ev:child_reads', 2, 'world:linguistics/30'),
  ('ev:sounds_form_words', 'ev:words_form', 4, 'world:linguistics/30'),
  ('ev:syllables_form_words', 'ev:words_form', 5, 'world:linguistics/30'),
  ('ev:words_form', 'ev:sentences_form_text', 6, 'world:linguistics/30'),
  ('ev:sentences_form_text', 'ev:text_forms', 1, 'world:linguistics/30'),
  ('ev:people_write_letters', 'ev:letters_form_words', 1, 'world:linguistics/30'),
  ('ev:people_arrange_letters', 'ev:letters_form_alphabet', 1, 'world:linguistics/30'),
  ('ev:letters_form_words', 'ev:words_form', 7, 'world:linguistics/30'),
  ('ev:writing_appears', 'ev:knowledge_preserved', 1, 'world:linguistics/30'),
  ('ev:people_translate_books', 'ev:knowledge_spreads', 1, 'world:linguistics/30'),
  ('ev:dictionary_explains_words', 'ev:text_understood', 1, 'world:linguistics/30'),
  ('ev:punctuation_helps_read', 'ev:text_understood', 2, 'world:linguistics/30');
