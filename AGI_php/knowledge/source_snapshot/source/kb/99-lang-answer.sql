-- Богатый ответ rita-answer/1 (Rita/ai-engineer/36 §4; подорожка Ф9-L4, задача f9-4-1): вид блока, его заголовок и
-- обязательные поля, а также слова сборки (подписи, столбцы, пороги уверенности). Слова и правила — строки данных:
-- в PHP только порядок сборки. Таблицы новые, чужих строк не трогают.
-- Идемпотентно для SQLite и MySQL: CREATE TABLE IF NOT EXISTS и REPLACE INTO, без условной вставки.

-- Реестр видов блока ответа: порядок (n), заголовок по умолчанию (пусто — заголовок не нужен) и обязательные поля
-- (через запятую). Девять видов контракта rita-answer/1: text, list, table, chart, formula, model3d, code, sources,
-- thought. По этому реестру сборщик проверяет полноту блока и упорядочивает блоки в документе.
CREATE TABLE IF NOT EXISTS rita_answer_block (
  kind     VARCHAR(20)  NOT NULL,
  n        INTEGER      NOT NULL,
  title    VARCHAR(60)  NOT NULL DEFAULT '',
  required VARCHAR(120) NOT NULL,
  note_ru  TEXT,
  source   VARCHAR(40)  NOT NULL DEFAULT 'lang.answer',
  PRIMARY KEY (kind)
);
DELETE FROM rita_answer_block;
REPLACE INTO rita_answer_block (kind, n, title, required, note_ru, source) VALUES
  ('text',     10, '',                'md',              'связный текст ответа',                    'lang.answer'),
  ('list',     20, 'Порядок',         'items',           'последовательность действий или перечень', 'lang.answer'),
  ('table',    30, '',               'columns,rows',    'сравнение нескольких значений',           'lang.answer'),
  ('chart',    40, '',               'type,series',     'ряд величины по параметру или времени',   'lang.answer'),
  ('formula',  50, '',               'tex',             'зависимость с пояснением величин',        'lang.answer'),
  ('model3d',  60, '',               'rcl',             'тело или схема программы RCL-2',          'lang.answer'),
  ('code',     70, '',               'text',            'программа или запись правил',             'lang.answer'),
  ('sources',  80, 'Источники',      'items',           'откуда взяты данные',                     'lang.answer'),
  ('thought',  90, 'Как я думала',   'steps',           'свёрнутый ход мысли',                     'lang.answer');

-- Правила выбора формы ответа rita_answer_form_rule (Rita/ai-engineer/36 §4; подорожка Ф9-L4, задача f9-4-2).
-- Цепочка (rule_trigger) — из какой части результата берётся форма; вид (kind) — какой блок она даёт. Пороги: need —
-- сколько объектов/точек/строк нужно, need2 — второе условие (число свойств/столбцов); want — вес формы при подборе.
-- Готовый блок из результата (путь инженерных решателей Ф5–Ф7) берётся как есть, пороги к нему не применяются: они
-- отсекают вырожденные выведенные формы (список из одного шага, ряд из одной точки, таблица из одной строки).
-- Текстовые правила (условие да/нет, число первым, много чисел — таблица, длинный текст — заголовки) правят связный
-- текст и подсказку отрисовки; в PHP только порядок применения, числа и слова — данные.
CREATE TABLE IF NOT EXISTS rita_answer_form_rule (
  rule_trigger VARCHAR(20) NOT NULL,
  kind         VARCHAR(20) NOT NULL,
  need         INTEGER     NOT NULL DEFAULT 1,
  need2        INTEGER     NOT NULL DEFAULT 0,
  want         INTEGER     NOT NULL DEFAULT 0,
  note_ru      TEXT,
  source       VARCHAR(40) NOT NULL DEFAULT 'lang.answer',
  PRIMARY KEY (rule_trigger)
);
DELETE FROM rita_answer_form_rule;
REPLACE INTO rita_answer_form_rule (rule_trigger, kind, need, need2, want, note_ru, source) VALUES
  ('text',    'text',    1, 0, 10, 'связный текст — всегда, если есть реплика',                     'lang.answer'),
  ('yesno',   'text',    1, 0, 11, 'ответ на «да/нет» — сначала «да» или «нет», потом обоснование',  'lang.answer'),
  ('number',  'text',    1, 0, 12, 'числовой ответ — сначала число с единицей',                      'lang.answer'),
  ('formula', 'formula', 1, 0, 20, 'зависимость, которую человек будет считать сам — формула с пояснением', 'lang.answer'),
  ('table',   'table',   2, 2, 30, 'сравнение нескольких значений — таблица (не меньше двух строк и двух столбцов)', 'lang.answer'),
  ('compare', 'table',   3, 2, 31, 'три и более объектов по двум и более свойствам — таблица',       'lang.answer'),
  ('numbers', 'table',   3, 0, 32, 'больше трёх чисел в абзаце — таблица',                          'lang.answer'),
  ('series',  'chart',   2, 0, 40, 'ряд величины по времени или параметру — график',                'lang.answer'),
  ('plan',    'list',    2, 0, 50, 'последовательность действий — нумерованный список',             'lang.answer'),
  ('rcl',     'model3d', 1, 0, 60, 'деталь, узел, схема расположения — 3D-модель RCL-2',            'lang.answer'),
  ('code',    'code',    1, 0, 70, 'программа или запись правил — блок кода',                       'lang.answer'),
  ('proof',   'sources', 1, 0, 80, 'откуда взяты данные — блок источников',                         'lang.answer'),
  ('trace',   'thought', 1, 0, 90, 'ход мысли — свёрнутый блок',                                    'lang.answer'),
  ('length',  'headings',1, 1,  5, 'больше одного экрана текста — заголовки разделов',              'lang.answer');

-- Слова сборки ответа: подписи, столбцы таблиц, пороги уверенности. Один словарь lang.answer.
DELETE FROM rita_order WHERE version = 1 AND tbl = 'lang.answer';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('lang.answer', 1, 10, 'list_plan_title',  'Порядок действий',        'подпись списка шагов, которых нет в тексте'),
  ('lang.answer', 1, 20, 'table_solvers_title', 'Способы решения',     'подпись таблицы испробованных решателей'),
  ('lang.answer', 1, 30, 'columns_solvers',  'Способ|Итог|Чисел|Ответ', 'столбцы таблицы решателей'),
  ('lang.answer', 1, 40, 'yes_answer',       'решил',                   'значение столбца «Итог», когда решатель справился'),
  ('lang.answer', 1, 50, 'no_answer',        'не решил',                'значение столбца «Итог», когда решатель не справился'),
  ('lang.answer', 1, 60, 'sources_title',    'Источники',               'заголовок блока источников'),
  ('lang.answer', 1, 70, 'thought_title',    'Как я думала',            'заголовок свёрнутого хода мысли'),
  ('lang.answer', 1, 80, 'formula_explain',  'по этой зависимости считаю величину', 'пояснение к формуле, когда своего нет'),
  ('lang.answer', 1, 90, 'code_lang',        'text',                    'язык блока кода по умолчанию'),
  ('lang.answer', 1, 100, 'chart_default_type', 'line',                 'вид графика по умолчанию'),
  ('lang.answer', 1, 110, 'max_thought',     '7',                       'сколько шагов хода мысли показывать свёрнуто'),
  ('lang.answer', 1, 120, 'trust_default',   '1',                       'доверие к источнику, когда оно неизвестно'),
  ('lang.answer', 1, 130, 'conf_solution',   '0.9',                     'уверенность, когда ответ получен расчётом'),
  ('lang.answer', 1, 140, 'conf_known',      '0.9',                     'уверенность утверждения со статусом known'),
  ('lang.answer', 1, 150, 'conf_assumed',    '0.6',                     'уверенность утверждения со статусом assumed'),
  ('lang.answer', 1, 160, 'conf_hypothesis', '0.4',                     'уверенность утверждения со статусом hypothesis'),
  ('lang.answer', 1, 170, 'conf_unknown',    '0.1',                     'уверенность утверждения со статусом unknown');

-- Слова связного текста для голоса и простого текста (деградация ответа) и правила начала ответа (f9-4-2): слова
-- согласия/отказа, начала блоков и разделители. Тот же словарь lang.answer, продолжение нумерации. Числа в связном
-- тексте остаются как есть — слова только обрамляют их.
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('lang.answer', 1, 180, 'yes_word',   'да',  'слово согласия — ответ на вопрос да/нет начинается с него'),
  ('lang.answer', 1, 190, 'no_word',    'нет', 'слово отказа — ответ на вопрос да/нет начинается с него'),
  ('lang.answer', 1, 200, 'voice_list_intro',    'По порядку:', 'начало перечня в связном тексте'),
  ('lang.answer', 1, 210, 'voice_table_intro',   'Таблица:',    'начало таблицы в связном тексте'),
  ('lang.answer', 1, 220, 'voice_chart_intro',   'График:',     'начало графика в связном тексте'),
  ('lang.answer', 1, 230, 'voice_formula_intro', 'Формула:',    'начало формулы в связном тексте'),
  ('lang.answer', 1, 240, 'voice_model_intro',   'Модель:',     'начало 3D-модели в связном тексте'),
  ('lang.answer', 1, 250, 'voice_model_hint',    'её можно открыть в МИР 4D', 'приглашение открыть модель в редакторе'),
  ('lang.answer', 1, 260, 'voice_code_intro',    'Программа:',  'начало блока кода в связном тексте'),
  ('lang.answer', 1, 270, 'voice_sources_intro', 'Источники:', 'начало списка источников в связном тексте'),
  ('lang.answer', 1, 280, 'voice_item_sep',  '; ', 'разделитель пунктов перечня и источников'),
  ('lang.answer', 1, 290, 'voice_ord_sep',   '. ', 'разделитель номера пункта и его текста'),
  ('lang.answer', 1, 300, 'voice_col_sep',   ': ', 'разделитель столбца таблицы и значения'),
  ('lang.answer', 1, 310, 'voice_value_sep', ', ', 'разделитель значений в строке таблицы'),
  ('lang.answer', 1, 320, 'voice_row_sep',   '; ', 'разделитель строк таблицы'),
  ('lang.answer', 1, 330, 'voice_point_sep', ', ', 'разделитель точек ряда графика'),
  ('lang.answer', 1, 340, 'voice_series_sep','; ', 'разделитель рядов графика'),
  ('lang.answer', 1, 350, 'voice_screen_chars','600','сколько знаков считается одним экраном текста');

-- Слепое сравнение богатого ответа с внешней языковой моделью (Rita/ai-engineer/36 §4; подорожка Ф9-L4, задача
-- f9-4-4). Слепое значит: судья оценивает документ ответа, не зная, чей он; подписи «Рита» и «модель» расставляет
-- только подсчёт пар. Критерии, их порядок (n) и вес — данные rita_answer_vs_llm_rule; пороги ясности, допуск
-- равенства и цель по доле пар — слова lang.answer. В PHP только порядок подсчёта, числа и слова — данные.
CREATE TABLE IF NOT EXISTS rita_answer_vs_llm_rule (
  criterion VARCHAR(20) NOT NULL,
  n         INTEGER     NOT NULL,
  weight    REAL        NOT NULL DEFAULT 1,
  note_ru   TEXT,
  source    VARCHAR(40) NOT NULL DEFAULT 'lang.answer',
  PRIMARY KEY (criterion)
);
DELETE FROM rita_answer_vs_llm_rule;
REPLACE INTO rita_answer_vs_llm_rule (criterion, n, weight, note_ru, source) VALUES
  ('correctness',  10, 1, 'правильность: все ожидаемые значения на месте и нет ошибочных', 'lang.answer'),
  ('completeness', 20, 1, 'полнота: какая доля ожидаемых значений и пояснений покрыта',      'lang.answer'),
  ('clarity',      30, 1, 'ясность: длина предложений и доля повторов связного текста',      'lang.answer'),
  ('formatting',   40, 1, 'оформление: нужные виды блоков в документе ответа',               'lang.answer');

REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('lang.answer', 1, 360, 'cmp_sent_min',    '1',        'меньше стольких предложений — ясность падает'),
  ('lang.answer', 1, 370, 'cmp_avg_lo',      '2',        'нижняя граница средней длины предложения'),
  ('lang.answer', 1, 380, 'cmp_avg_hi',      '40',       'верхняя граница средней длины предложения'),
  ('lang.answer', 1, 390, 'cmp_repeat_max',  '0.7',      'доля повторов слов, выше которой ясность падает'),
  ('lang.answer', 1, 400, 'cmp_target_share','0.8',      'доля пар, где Рита не хуже модели, — цель фазы'),
  ('lang.answer', 1, 410, 'cmp_epsilon',     '0.000001', 'насколько оценки считать равными'),
  ('lang.answer', 1, 420, 'cmp_judge_name',  'rita-answer-vs-llm', 'имя судьи в протоколе сравнения');
