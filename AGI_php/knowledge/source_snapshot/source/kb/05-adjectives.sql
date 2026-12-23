-- Рита: склонение прилагательных и причастий, краткие формы и степени сравнения.
-- Прилагательное изменяется по родам, числам и падежам, поэтому граммема формы содержит род: nom_sg_m, gen_sg_f,
-- ins_pl и т. д. Полная парадигма — 18 форм единственного числа (6 падежей × 3 рода) и 6 форм множественного.
-- Причастие склоняется как прилагательное, поэтому берёт те же парадигмы (adj_full, adj_full_soft, adj_mixed);
-- причастия на -ший/-вший идут по мягкой основе. Выбор винительного падежа по одушевлённости (у одушевлённых
-- acc = gen) делает алгоритм по признаку rita_lemma.anim — об этом сказано в note_ru парадигм.
--
-- Краткие прилагательные не склоняются: только род и число (m, f, n, pl) — у них пустой именительный мужского рода,
-- поэтому m задан пустой строкой.

REPLACE INTO rita_paradigm (id, pos, title_ru, note_ru) VALUES
  ('adj_full',       'ADJ', 'Полное прилагательное, твёрдая основа', 'Новый, красный, красивый. 18 форм единственного числа (с родом) и 6 форм множественного. acc_sg_m и acc_sg_n у неодушевлённых совпадают с именительным, у одушевлённых — с родительным (ого/его); выбор делает алгоритм по признаку anim.'),
  ('adj_full_oy',    'ADJ', 'Полное прилагательное с ударным окончанием -ой', 'Стальной, большой, дорогой (E-102, L-165): как твёрдая основа, но именительный и винительный мужского рода на -ой; после к/г/х/ш — правописание (дорогие, большие).'),
  ('adj_full_soft',  'ADJ', 'Полное прилагательное, мягкая основа', 'Синий, последний, летний. Мягкая основа: им (не ым), его (не ого), ем (не ом). Так же склоняются причастия на -ший/-вший (прочитавший, несущий). acc_sg_m у одушевлённых — как родительный (его).'),
  ('adj_short',      'ADJ', 'Краткое прилагательное', 'Нов, нова, ново, новы. Не склоняется: только род и число. Форма m без окончания, f -а, n -о, pl -ы. Краткие причастия (сделан, сделана, сделано, сделаны) идут по этой же парадигме.'),
  ('adj_mixed',      'ADJ', 'Прилагательное со смешанной основой на -к/-г/-х', 'Русский, строгий, тихий. Именительный мужского рода на -ий (русский), но косвенные падежи твёрдые: русского, русскому, русским, русском; множественное — русские, русских. Сюда же притяжательные на -ский.'),
  ('adj_possess',    'ADJ', 'Притяжательное прилагательное на -ий', 'Лисий, ли́сья, лисье; медвежий. Основа на -j-: в женском и среднем роде и во множественном числе появляется ь (лисья, лисье, лисьи), в косвенных падежах — ь перед окончанием. Склоняется мягко.');

REPLACE INTO rita_ending (paradigm, gram, ending) VALUES
  -- Полное, твёрдая основа: новый, новая, новое.
  ('adj_full', 'nom_sg_m', 'ый'), ('adj_full', 'nom_sg_f', 'ая'), ('adj_full', 'nom_sg_n', 'ое'),
  ('adj_full', 'gen_sg_m', 'ого'), ('adj_full', 'gen_sg_f', 'ой'), ('adj_full', 'gen_sg_n', 'ого'),
  ('adj_full', 'dat_sg_m', 'ому'), ('adj_full', 'dat_sg_f', 'ой'), ('adj_full', 'dat_sg_n', 'ому'),
  ('adj_full', 'acc_sg_m', 'ый'),  ('adj_full', 'acc_sg_f', 'ую'), ('adj_full', 'acc_sg_n', 'ое'),
  ('adj_full', 'ins_sg_m', 'ым'),  ('adj_full', 'ins_sg_f', 'ой'), ('adj_full', 'ins_sg_n', 'ым'),
  ('adj_full', 'prep_sg_m', 'ом'), ('adj_full', 'prep_sg_f', 'ой'), ('adj_full', 'prep_sg_n', 'ом'),
  ('adj_full', 'nom_pl', 'ые'), ('adj_full', 'gen_pl', 'ых'), ('adj_full', 'dat_pl', 'ым'),
  ('adj_full', 'acc_pl', 'ые'), ('adj_full', 'ins_pl', 'ыми'), ('adj_full', 'prep_pl', 'ых'),

  -- Полное с ударным -ой: стальной, стальная, стальное (E-102).
  ('adj_full_oy', 'nom_sg_m', 'ой'), ('adj_full_oy', 'nom_sg_f', 'ая'), ('adj_full_oy', 'nom_sg_n', 'ое'),
  ('adj_full_oy', 'gen_sg_m', 'ого'), ('adj_full_oy', 'gen_sg_f', 'ой'), ('adj_full_oy', 'gen_sg_n', 'ого'),
  ('adj_full_oy', 'dat_sg_m', 'ому'), ('adj_full_oy', 'dat_sg_f', 'ой'), ('adj_full_oy', 'dat_sg_n', 'ому'),
  ('adj_full_oy', 'acc_sg_m', 'ой'),  ('adj_full_oy', 'acc_sg_f', 'ую'), ('adj_full_oy', 'acc_sg_n', 'ое'),
  ('adj_full_oy', 'ins_sg_m', 'ым'),  ('adj_full_oy', 'ins_sg_f', 'ой'), ('adj_full_oy', 'ins_sg_n', 'ым'),
  ('adj_full_oy', 'prep_sg_m', 'ом'), ('adj_full_oy', 'prep_sg_f', 'ой'), ('adj_full_oy', 'prep_sg_n', 'ом'),
  ('adj_full_oy', 'nom_pl', 'ые'), ('adj_full_oy', 'gen_pl', 'ых'), ('adj_full_oy', 'dat_pl', 'ым'),
  ('adj_full_oy', 'acc_pl', 'ые'), ('adj_full_oy', 'ins_pl', 'ыми'), ('adj_full_oy', 'prep_pl', 'ых'),

  -- Полное, мягкая основа: синий, синяя, синее.
  ('adj_full_soft', 'nom_sg_m', 'ий'), ('adj_full_soft', 'nom_sg_f', 'яя'), ('adj_full_soft', 'nom_sg_n', 'ее'),
  ('adj_full_soft', 'gen_sg_m', 'его'), ('adj_full_soft', 'gen_sg_f', 'ей'), ('adj_full_soft', 'gen_sg_n', 'его'),
  ('adj_full_soft', 'dat_sg_m', 'ему'), ('adj_full_soft', 'dat_sg_f', 'ей'), ('adj_full_soft', 'dat_sg_n', 'ему'),
  ('adj_full_soft', 'acc_sg_m', 'ий'),  ('adj_full_soft', 'acc_sg_f', 'юю'), ('adj_full_soft', 'acc_sg_n', 'ее'),
  ('adj_full_soft', 'ins_sg_m', 'им'),  ('adj_full_soft', 'ins_sg_f', 'ей'), ('adj_full_soft', 'ins_sg_n', 'им'),
  ('adj_full_soft', 'prep_sg_m', 'ем'), ('adj_full_soft', 'prep_sg_f', 'ей'), ('adj_full_soft', 'prep_sg_n', 'ем'),
  ('adj_full_soft', 'nom_pl', 'ие'), ('adj_full_soft', 'gen_pl', 'их'), ('adj_full_soft', 'dat_pl', 'им'),
  ('adj_full_soft', 'acc_pl', 'ие'), ('adj_full_soft', 'ins_pl', 'ими'), ('adj_full_soft', 'prep_pl', 'их'),

  -- Смешанная основа: русский, русская, русское.
  ('adj_mixed', 'nom_sg_m', 'ий'), ('adj_mixed', 'nom_sg_f', 'ая'), ('adj_mixed', 'nom_sg_n', 'ое'),
  ('adj_mixed', 'gen_sg_m', 'ого'), ('adj_mixed', 'gen_sg_f', 'ой'), ('adj_mixed', 'gen_sg_n', 'ого'),
  ('adj_mixed', 'dat_sg_m', 'ому'), ('adj_mixed', 'dat_sg_f', 'ой'), ('adj_mixed', 'dat_sg_n', 'ому'),
  ('adj_mixed', 'acc_sg_m', 'ий'),  ('adj_mixed', 'acc_sg_f', 'ую'), ('adj_mixed', 'acc_sg_n', 'ое'),
  ('adj_mixed', 'ins_sg_m', 'им'),  ('adj_mixed', 'ins_sg_f', 'ой'), ('adj_mixed', 'ins_sg_n', 'им'),
  ('adj_mixed', 'prep_sg_m', 'ом'), ('adj_mixed', 'prep_sg_f', 'ой'), ('adj_mixed', 'prep_sg_n', 'ом'),
  ('adj_mixed', 'nom_pl', 'ие'), ('adj_mixed', 'gen_pl', 'их'), ('adj_mixed', 'dat_pl', 'им'),
  ('adj_mixed', 'acc_pl', 'ие'), ('adj_mixed', 'ins_pl', 'ими'), ('adj_mixed', 'prep_pl', 'их'),

  -- Притяжательное на -ий: лисий, лисья, лисье (основа лис-).
  ('adj_possess', 'nom_sg_m', 'ий'), ('adj_possess', 'nom_sg_f', 'ья'), ('adj_possess', 'nom_sg_n', 'ье'),
  ('adj_possess', 'gen_sg_m', 'ьего'), ('adj_possess', 'gen_sg_f', 'ьей'), ('adj_possess', 'gen_sg_n', 'ьего'),
  ('adj_possess', 'dat_sg_m', 'ьему'), ('adj_possess', 'dat_sg_f', 'ьей'), ('adj_possess', 'dat_sg_n', 'ьему'),
  ('adj_possess', 'acc_sg_m', 'ий'),   ('adj_possess', 'acc_sg_f', 'ью'),  ('adj_possess', 'acc_sg_n', 'ье'),
  ('adj_possess', 'ins_sg_m', 'ьим'),  ('adj_possess', 'ins_sg_f', 'ьей'), ('adj_possess', 'ins_sg_n', 'ьим'),
  ('adj_possess', 'prep_sg_m', 'ьем'), ('adj_possess', 'prep_sg_f', 'ьей'), ('adj_possess', 'prep_sg_n', 'ьем'),
  ('adj_possess', 'nom_pl', 'ьи'), ('adj_possess', 'gen_pl', 'ьих'), ('adj_possess', 'dat_pl', 'ьим'),
  ('adj_possess', 'acc_pl', 'ьи'), ('adj_possess', 'ins_pl', 'ьими'), ('adj_possess', 'prep_pl', 'ьих'),

  -- Краткое: нов, нова, ново, новы. Не склоняется, поэтому только род и число.
  ('adj_short', 'm', ''), ('adj_short', 'f', 'а'), ('adj_short', 'n', 'о'), ('adj_short', 'pl', 'ы');

-- Леммы-примеры: проверка paradigm → окончание → форма.
REPLACE INTO rita_lemma (lemma, pos, paradigm, stem, gender, anim, aspect, trans, note_ru) VALUES
  ('новый',     'ADJ', 'adj_full',      'нов',   'm', 0, NULL, NULL, 'Твёрдая основа: новый, новая, новое, новые.'),
  ('красный',   'ADJ', 'adj_full',      'красн', 'm', 0, NULL, NULL, 'Твёрдая основа с основой на -н: красный, красная.'),
  ('синий',     'ADJ', 'adj_full_soft', 'син',   'm', 0, NULL, NULL, 'Мягкая основа: синий, синяя, синее.'),
  ('русский',   'ADJ', 'adj_mixed',     'русск', 'm', 0, NULL, NULL, 'Смешанная основа на -ск: русский, русская, но русского.'),
  ('лисий',     'ADJ', 'adj_possess',   'лис',   'm', 0, NULL, NULL, 'Притяжательное на -ий: лисий, лисья, лисье.'),
  ('прочитавший', 'ADJ', 'adj_full_soft', 'прочитавш', 'm', 0, NULL, NULL, 'Причастие склоняется как мягкое прилагательное.');

-- Степени сравнения — словообразование, а не словоизменение: суффиксы присоединяются к основе прилагательного.
-- Привязка к парадигмам и разбор конкретных слов уточняются на этапе 8.
REPLACE INTO rita_affix (affix, kind, meaning, pos_from, pos_to, model, note_ru) VALUES
  ('-ее',  'suffix', 'сравнительная степень', 'ADJ', 'ADJ', NULL, 'Новее, красивее: основа прилагательного + -ее.'),
  ('-ей',  'suffix', 'сравнительная степень (вариант)', 'ADJ', 'ADJ', NULL, 'Сильней, скорей: вариант -ей после шипящих и в разговорной форме.'),
  ('-ейш', 'suffix', 'превосходная степень', 'ADJ', 'ADJ', NULL, 'Новейший, красивейший: основа + -ейш- + окончание прилагательного.'),
  ('-айш', 'suffix', 'превосходная степень (после шипящих)', 'ADJ', 'ADJ', NULL, 'Величайший, тишайший: основа на шипящий + -айш- + окончание.');
