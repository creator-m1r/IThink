-- Рита: части речи, грамматические категории и склонение существительных.
-- Алгоритм (PHP, этапы 15–16) берёт основу леммы из rita_lemma и подставляет окончание нужной формы из
-- rita_ending. 12 форм существительного: nom_sg gen_sg dat_sg acc_sg ins_sg prep_sg nom_pl gen_pl dat_pl acc_pl
-- ins_pl prep_pl.
--
-- Винительный падеж зависит от одушевлённости: у неодушевлённых acc = nom, у одушевлённых acc = gen. Поэтому в
-- таблице для неодушевлённого варианта acc_sg задан пустым (там, где именительный тоже без окончания), а выбор
-- «как именительный или как родительный» делает алгоритм по признаку rita_lemma.anim. Это отмечено в note_ru парадигм.

REPLACE INTO rita_pos (code, title_ru) VALUES
  ('NOUN', 'имя существительное'),
  ('ADJ',  'имя прилагательное'),
  ('VERB', 'глагол'),
  ('PRON', 'местоимение'),
  ('NUM',  'имя числительное'),
  ('ADV',  'наречие'),
  ('PREP', 'предлог'),
  ('CONJ', 'союз'),
  ('PART', 'частица'),
  ('INTJ', 'междометие');

REPLACE INTO rita_grammeme (code, title_ru) VALUES
  ('case',    'падеж'),
  ('number',  'число'),
  ('gender',  'род'),
  ('animacy', 'одушевлённость');

REPLACE INTO rita_paradigm (id, pos, title_ru, note_ru) VALUES
  ('noun_m',       'NOUN', 'Существительное мужского рода, твёрдая основа', 'Стол, дом, завод. acc_sg и acc_pl у неодушевлённых совпадают с именительным, у одушевлённых — с родительным; выбор делает алгоритм по признаку anim.'),
  ('noun_m_soft',  'NOUN', 'Существительное мужского рода, мягкая основа', 'Конь, герой, словарь. В таблице окончания для основы на мягкий согласный; acc_sg у неодушевлённых равен именительному, у одушевлённых — родительному (решает алгоритм по anim).'),
  ('noun_f',       'NOUN', 'Существительное женского рода на -а', 'Полка, стена, машина. acc_sg = у, acc_pl у неодушевлённых совпадает с именительным, у одушевлённых — с родительным.'),
  ('noun_f_soft',  'NOUN', 'Существительное женского рода на -я и -ь', 'Неделя, тетрадь, земля. acc_sg = ю; у одушевлённых acc выбирается алгоритмом по признаку anim.'),
  ('noun_n',       'NOUN', 'Существительное среднего рода на -о', 'Окно, дело, кольцо. acc_sg и acc_pl у неодушевлённых совпадают с именительным, у одушевлённых — с родительным.'),
  ('noun_n_mixed', 'NOUN', 'Разносклоняемое существительное на -мя', 'Время, имя, знамя: основа врем-/им-, в косвенных падежах появляется -ен-. acc_sg равен именительному, acc_pl — именительному (для неодушевлённых).'),
  ('indecl',       'NOUN', 'Несклоняемое существительное', 'Пальто, метро, кофе: все 12 форм совпадают с леммой, окончания пустые.'),
  ('plur_tantum',  'NOUN', 'Существительное только множественного числа', 'Ножницы, сани, брюки: форм единственного числа нет (пустые окончания), даны формы множественного числа. У конкретного слова основа и окончания могут уточняться отдельной леммой.');

REPLACE INTO rita_ending (paradigm, gram, ending) VALUES
  ('noun_m', 'nom_sg', ''),  ('noun_m', 'gen_sg', 'а'),  ('noun_m', 'dat_sg', 'у'),  ('noun_m', 'acc_sg', ''),
  ('noun_m', 'ins_sg', 'ом'), ('noun_m', 'prep_sg', 'е'),
  ('noun_m', 'nom_pl', 'ы'),  ('noun_m', 'gen_pl', 'ов'), ('noun_m', 'dat_pl', 'ам'), ('noun_m', 'acc_pl', 'ы'),
  ('noun_m', 'ins_pl', 'ами'), ('noun_m', 'prep_pl', 'ах'),

  ('noun_m_soft', 'nom_sg', 'ь'),  ('noun_m_soft', 'gen_sg', 'я'),  ('noun_m_soft', 'dat_sg', 'ю'),
  ('noun_m_soft', 'acc_sg', ''),   ('noun_m_soft', 'ins_sg', 'ем'), ('noun_m_soft', 'prep_sg', 'е'),
  ('noun_m_soft', 'nom_pl', 'и'),  ('noun_m_soft', 'gen_pl', 'ей'), ('noun_m_soft', 'dat_pl', 'ям'),
  ('noun_m_soft', 'acc_pl', 'и'),  ('noun_m_soft', 'ins_pl', 'ями'), ('noun_m_soft', 'prep_pl', 'ях'),

  ('noun_f', 'nom_sg', 'а'),  ('noun_f', 'gen_sg', 'ы'),  ('noun_f', 'dat_sg', 'е'),  ('noun_f', 'acc_sg', 'у'),
  ('noun_f', 'ins_sg', 'ой'), ('noun_f', 'prep_sg', 'е'),
  ('noun_f', 'nom_pl', 'и'),  ('noun_f', 'gen_pl', ''),   ('noun_f', 'dat_pl', 'ам'), ('noun_f', 'acc_pl', 'и'),
  ('noun_f', 'ins_pl', 'ами'), ('noun_f', 'prep_pl', 'ах'),

  ('noun_f_soft', 'nom_sg', 'я'),  ('noun_f_soft', 'gen_sg', 'и'),  ('noun_f_soft', 'dat_sg', 'е'),
  ('noun_f_soft', 'acc_sg', 'ю'),  ('noun_f_soft', 'ins_sg', 'ей'), ('noun_f_soft', 'prep_sg', 'е'),
  ('noun_f_soft', 'nom_pl', 'и'),  ('noun_f_soft', 'gen_pl', ''),   ('noun_f_soft', 'dat_pl', 'ям'),
  ('noun_f_soft', 'acc_pl', 'и'),  ('noun_f_soft', 'ins_pl', 'ями'), ('noun_f_soft', 'prep_pl', 'ях'),

  ('noun_n', 'nom_sg', 'о'),  ('noun_n', 'gen_sg', 'а'),  ('noun_n', 'dat_sg', 'у'),  ('noun_n', 'acc_sg', ''),
  ('noun_n', 'ins_sg', 'ом'), ('noun_n', 'prep_sg', 'е'),
  ('noun_n', 'nom_pl', 'а'),  ('noun_n', 'gen_pl', ''),   ('noun_n', 'dat_pl', 'ам'), ('noun_n', 'acc_pl', 'а'),
  ('noun_n', 'ins_pl', 'ами'), ('noun_n', 'prep_pl', 'ах'),

  ('noun_n_mixed', 'nom_sg', 'я'),   ('noun_n_mixed', 'gen_sg', 'ени'),  ('noun_n_mixed', 'dat_sg', 'ени'),
  ('noun_n_mixed', 'acc_sg', 'я'),   ('noun_n_mixed', 'ins_sg', 'енем'), ('noun_n_mixed', 'prep_sg', 'ени'),
  ('noun_n_mixed', 'nom_pl', 'ена'), ('noun_n_mixed', 'gen_pl', 'ён'),   ('noun_n_mixed', 'dat_pl', 'енам'),
  ('noun_n_mixed', 'acc_pl', 'ена'), ('noun_n_mixed', 'ins_pl', 'енами'), ('noun_n_mixed', 'prep_pl', 'енах'),

  ('indecl', 'nom_sg', ''),  ('indecl', 'gen_sg', ''),  ('indecl', 'dat_sg', ''),  ('indecl', 'acc_sg', ''),
  ('indecl', 'ins_sg', ''),  ('indecl', 'prep_sg', ''),
  ('indecl', 'nom_pl', ''),  ('indecl', 'gen_pl', ''),  ('indecl', 'dat_pl', ''),  ('indecl', 'acc_pl', ''),
  ('indecl', 'ins_pl', ''),  ('indecl', 'prep_pl', ''),

  ('plur_tantum', 'nom_sg', ''),  ('plur_tantum', 'gen_sg', ''),  ('plur_tantum', 'dat_sg', ''),
  ('plur_tantum', 'acc_sg', ''),  ('plur_tantum', 'ins_sg', ''),  ('plur_tantum', 'prep_sg', ''),
  ('plur_tantum', 'nom_pl', 'ы'), ('plur_tantum', 'gen_pl', ''),  ('plur_tantum', 'dat_pl', 'ам'),
  ('plur_tantum', 'acc_pl', 'ы'), ('plur_tantum', 'ins_pl', 'ами'), ('plur_tantum', 'prep_pl', 'ах');

REPLACE INTO rita_lemma (lemma, pos, paradigm, stem, gender, anim, aspect, trans, note_ru) VALUES
  ('стол',  'NOUN', 'noun_m', 'стол', 'm', 0, NULL, NULL, 'Неодушевлённое: acc = nom.'),
  ('полка', 'NOUN', 'noun_f', 'полк', 'f', 0, NULL, NULL, 'Неодушевлённое: acc = nom, основа полк-.'),
  ('окно',  'NOUN', 'noun_n', 'окн',  'n', 0, NULL, NULL, 'Неодушевлённое: acc = nom, основа окн-.'),
  ('пальто', 'NOUN', 'indecl', 'пальто', NULL, NULL, NULL, NULL, 'Несклоняемое существительное.');
