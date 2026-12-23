-- Механизмы ума Ф8-L1 (Rita/ai-engineer/24-MIND-UPGRADE-ARCHITECTURE.md, разделы 3 и 5; D-470r):
-- двумерная уверенность (s, c), защита от ложной точности и абдукция по нескольким симптомам.
-- Код — Rita/brain/core/conscious/RitaEpistemicCalib.php и RitaAbduction.php; здесь только числа и семейства источников.

-- Семейства источников: независимость считается по происхождению, а не по числу пересказов.
-- Самый длинный совпавший префикс источника побеждает; нет совпадения — дорожка источника (RitaEvidence::laneOf).
CREATE TABLE IF NOT EXISTS rita_source_family (
  prefix   VARCHAR(60) PRIMARY KEY,
  family   VARCHAR(30) NOT NULL,
  note_ru  TEXT
);
REPLACE INTO rita_source_family (prefix, family, note_ru) VALUES
  ('gost:',         'standard', 'текст стандарта ГОСТ, ISO, ТР ТС'),
  ('std:',          'standard', 'справочник стандартных изделий'),
  ('law:',          'analytic', 'аналитический закон физики, формула'),
  ('solver:',       'analytic', 'аналитический решатель Риты'),
  ('fea:',          'mesh',     'сетчатый расчёт МКЭ — независим от аналитики'),
  ('lab:',          'experiment','опыт цифровой лаборатории'),
  ('human:',        'customer', 'слова человека, требования заказчика'),
  ('owner:',        'customer', 'слова владельца'),
  ('book:',         'book',     'прочитанная книга'),
  ('model:',        'model_proposal', 'ответ внешней модели — предложение, не знание'),
  ('verdict:world:','world',    'проверка картины мира'),
  ('world:',        'world',    'строки картины мира — одно семейство, сколько бы ветвей их ни пересказывали'),
  ('kb:',           'core',     'ядро знаний');

DELETE FROM rita_order WHERE tbl IN ('mind.epistemic', 'mind.abduction') AND version = 1;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('mind.epistemic', 1, 10, 'k',             '1',    'уверенность c = n / (n + k): одно независимое семейство — 0,5, два — 0,67'),
  ('mind.epistemic', 1, 20, 'chain_decay',   '0.9',  'потеря уверенности за каждое звено цепочки вывода'),
  ('mind.epistemic', 1, 30, 'rel_known',     '0.01', 'разброс известного значения (справочник, измерение)'),
  ('mind.epistemic', 1, 40, 'rel_derived',   '0.05', 'разброс выведенного расчётом'),
  ('mind.epistemic', 1, 50, 'rel_assumed',   '0.3',  'разброс допущения'),
  ('mind.epistemic', 1, 60, 'rel_hypothesis','0.5',  'разброс гипотезы'),
  ('mind.epistemic', 1, 70, 'interval_rel',  '0.05', 'разброс выше — ответ интервалом, а не числом'),
  ('mind.epistemic', 1, 80, 'digits_max',    '6',    'значащих цифр не больше'),
  ('mind.epistemic', 1, 90, 'confident_c',   '0.6',  'уверенность не ниже — утверждение установлено или опровергнуто'),
  ('mind.epistemic', 1, 100,'strong_s',      '0.8',  'сила не ниже — «за», не выше 1 − strong_s — «против»'),
  ('mind.abduction', 1, 10, 'step',          '0.7',  'вероятность, что причина даёт следствие через одно звено; дальше — степень'),
  ('mind.abduction', 1, 20, 'leak',          '0.05', 'вероятность симптома без названной причины (утечка noisy-OR)'),
  ('mind.abduction', 1, 30, 'prior',         '0.1',  'априорная вероятность одной скрытой причины; у пары — квадрат (штраф Оккама)'),
  ('mind.abduction', 1, 40, 'pairs_from',    '8',    'составные гипотезы — из стольких лучших одиночных'),
  ('mind.abduction', 1, 50, 'keep',          '8',    'гипотез в ответе'),
  ('mind.abduction', 1, 60, 'sure_p',        '0.6',  'апостериорная вероятность не ниже — объяснение называется уверенно, иначе — с проверкой');

-- Речь хода «объяснить» (RitaThinkQuery::explainClaims): несколько наблюдений — одна причина, две причины или проверка.
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 9300, 'kind = explain',       'out:explain',       NULL, 'одна причина объясняет все наблюдения (D-470r)', 'human', NULL),
  ('speak.construction', 1, 9301, 'kind = explain_two',   'out:explain_two',   NULL, 'наблюдения объясняют две причины вместе', 'human', NULL),
  ('speak.construction', 1, 9302, 'kind = explain_check', 'out:explain_check', NULL, 'наблюдение, различающее причины', 'human', NULL);

DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('explain', 'explain_two', 'explain_check');
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'explain', 1, 'w:Похоже', 'cap', 'req', 'Похоже, причина одна — деталь много раз нагружается: от этого деталь ломается и трескается'),
  ('ru', 'explain', 2, 'p:,', '', 'req', NULL),
  ('ru', 'explain', 3, 'w:причина', '', 'req', NULL),
  ('ru', 'explain', 4, 'w:одна', '', 'req', NULL),
  ('ru', 'explain', 5, 'p:—', '', 'req', NULL),
  ('ru', 'explain', 6, 'e:cause', '', 'req', NULL),
  ('ru', 'explain', 7, 'p::', '', 'req', NULL),
  ('ru', 'explain', 8, 'w:от', '', 'req', NULL),
  ('ru', 'explain', 9, 'w:этого', '', 'req', NULL),
  ('ru', 'explain', 10, 'e:effects', 'conj=и', 'req', NULL),
  ('ru', 'explain_two', 1, 'w:Похоже', 'cap', 'req', 'Похоже, причин две — нагрузка превышает предел и металл устаёт: вместе они объясняют, что деталь ломается и трескается'),
  ('ru', 'explain_two', 2, 'p:,', '', 'req', NULL),
  ('ru', 'explain_two', 3, 'w:причин', '', 'req', NULL),
  ('ru', 'explain_two', 4, 'w:две', '', 'req', NULL),
  ('ru', 'explain_two', 5, 'p:—', '', 'req', NULL),
  ('ru', 'explain_two', 6, 'e:causes', 'conj=и', 'req', NULL),
  ('ru', 'explain_two', 7, 'p::', '', 'req', NULL),
  ('ru', 'explain_two', 8, 'w:вместе', '', 'req', NULL),
  ('ru', 'explain_two', 9, 'w:они', '', 'req', NULL),
  ('ru', 'explain_two', 10, 'w:объясняют', '', 'req', NULL),
  ('ru', 'explain_two', 11, 'p:,', '', 'req', NULL),
  ('ru', 'explain_two', 12, 'w:что', '', 'req', NULL),
  ('ru', 'explain_two', 13, 'e:effects', 'conj=и', 'req', NULL),
  ('ru', 'explain_check', 1, 'w:Чтобы', 'cap', 'req', 'Чтобы отличить её от других причин, проверь, правда ли, что деталь ослабевает'),
  ('ru', 'explain_check', 2, 'w:отличить', '', 'req', NULL),
  ('ru', 'explain_check', 3, 'w:её', '', 'req', NULL),
  ('ru', 'explain_check', 4, 'w:от', '', 'req', NULL),
  ('ru', 'explain_check', 5, 'w:других', '', 'req', NULL),
  ('ru', 'explain_check', 6, 'w:причин', '', 'req', NULL),
  ('ru', 'explain_check', 7, 'p:,', '', 'req', NULL),
  ('ru', 'explain_check', 8, 'w:проверь', '', 'req', NULL),
  ('ru', 'explain_check', 9, 'p:,', '', 'req', NULL),
  ('ru', 'explain_check', 10, 'w:правда', '', 'req', NULL),
  ('ru', 'explain_check', 11, 'w:ли', '', 'req', NULL),
  ('ru', 'explain_check', 12, 'p:,', '', 'req', NULL),
  ('ru', 'explain_check', 13, 'w:что', '', 'req', NULL),
  ('ru', 'explain_check', 14, 'e:observe', '', 'req', NULL);

-- «Что будет, если …?» (D-471r): условие — событие случится или узел исчезнет; ответ по причинной сети
-- (RitaCounterfactual::ripple / knockout). Слова условия — данные; if — союз, gone — глагол исчезновения,
-- be — бытие (с отрицанием — исчезновение: «не будет дождя»).
DELETE FROM rita_order WHERE tbl = 'whatif.cue' AND version = 1;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('whatif.cue', 1, 10, 'если', 'if', 'союз условия'),
  ('whatif.cue', 1, 20, 'исчезнуть', 'gone', NULL), ('whatif.cue', 1, 21, 'исчезать', 'gone', NULL),
  ('whatif.cue', 1, 22, 'пропасть', 'gone', NULL), ('whatif.cue', 1, 23, 'пропадать', 'gone', NULL),
  ('whatif.cue', 1, 24, 'кончиться', 'gone', NULL), ('whatif.cue', 1, 25, 'закончиться', 'gone', NULL),
  ('whatif.cue', 1, 26, 'вымереть', 'gone', NULL), ('whatif.cue', 1, 27, 'исчезнуть', 'gone', NULL),
  ('whatif.cue', 1, 30, 'быть', 'be', NULL), ('whatif.cue', 1, 31, 'стать', 'be', NULL), ('whatif.cue', 1, 32, 'остаться', 'be', NULL);

REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('think.query', 1, 46, 'qword = q:what and has(whatif)', 'out:what_if', NULL, 'что будет, если спрос упадёт? / если исчезнут пчёлы? — последствия по причинной сети (D-471r)', 'human', NULL),
  ('speak.construction', 1, 9303, 'kind = whatif_lost', 'out:whatif_lost', NULL, 'без узла не будет следствий, державшихся только на нём', 'human', NULL),
  ('speak.construction', 1, 9304, 'kind = whatif_weak', 'out:whatif_weak', NULL, 'следствие останется, но только от других причин', 'human', NULL),
  ('speak.construction', 1, 9305, 'kind = whatif_none', 'out:whatif_none', NULL, 'на исчезнувшем ничего не держится', 'human', NULL),
  ('speak.construction', 1, 9306, 'kind = whatif_cascade', 'out:whatif_cascade', NULL, 'второй шаг каскада пропаж', 'human', NULL);

DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('whatif_lost', 'whatif_weak', 'whatif_none', 'whatif_cascade');
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'whatif_lost', 1, 'w:Тогда', 'cap', 'req', 'Тогда люди не намокают, дорога не мокнет и матч не отменяют'),
  ('ru', 'whatif_lost', 2, 'e:lost', 'conj=и', 'req', NULL),
  ('ru', 'whatif_cascade', 1, 'w:А', 'cap', 'req', 'А значит, цветок не оплодотворяется и плод не завязывается'),
  ('ru', 'whatif_cascade', 2, 'w:значит', '', 'req', NULL),
  ('ru', 'whatif_cascade', 3, 'p:,', '', 'req', NULL),
  ('ru', 'whatif_cascade', 4, 'e:lost', 'conj=и', 'req', NULL),
  ('ru', 'whatif_weak', 1, 'w:А', 'cap', 'req', 'А лужи появляются, только когда тает снег или кто-то разливает воду'),
  ('ru', 'whatif_weak', 2, 'e:weak', '', 'req', NULL),
  ('ru', 'whatif_weak', 3, 'p:,', '', 'req', NULL),
  ('ru', 'whatif_weak', 4, 'w:только', '', 'req', NULL),
  ('ru', 'whatif_weak', 5, 'w:когда', '', 'req', NULL),
  ('ru', 'whatif_weak', 6, 'e:others', 'conj=или', 'req', NULL),
  ('ru', 'whatif_none', 1, 'w:На', 'cap', 'req', 'На этом, насколько я знаю, ничего другое не держится'),
  ('ru', 'whatif_none', 2, 'w:этом', '', 'req', NULL),
  ('ru', 'whatif_none', 3, 'p:,', '', 'req', NULL),
  ('ru', 'whatif_none', 4, 'w:насколько', '', 'req', NULL),
  ('ru', 'whatif_none', 5, 'w:я', '', 'req', NULL),
  ('ru', 'whatif_none', 6, 'w:знаю', '', 'req', NULL),
  ('ru', 'whatif_none', 7, 'p:,', '', 'req', NULL),
  ('ru', 'whatif_none', 8, 'w:ничего', '', 'req', NULL),
  ('ru', 'whatif_none', 9, 'w:другое', '', 'req', NULL),
  ('ru', 'whatif_none', 10, 'w:не', '', 'req', NULL),
  ('ru', 'whatif_none', 11, 'w:держится', '', 'req', NULL);

-- Перенос приёма (f8-1-2, D-472r): вредные процессы. Связь prevents бывает и вредной («перетренированность прерывает
-- тренировочный цикл», «засуха предотвращает наводнение»); средство — только то, что защищает от вредного, и само
-- не вредно. Вредное — строки этой таблицы и процессы вида failure (rita_process.kind).
CREATE TABLE IF NOT EXISTS rita_process_harm (
  process  VARCHAR(80) PRIMARY KEY,
  note_ru  TEXT
);
REPLACE INTO rita_process_harm (process, note_ru) VALUES
  ('proc:corrosion', 'разрушает металл'), ('proc:iron_rusting', 'разрушает железо'), ('proc:rotting', 'портит пищу и материалы'),
  ('proc:common_cold', 'болезнь'), ('proc:infection', 'болезнь'), ('proc:disease_course', 'болезнь'), ('proc:pathogen_replication', 'болезнь'),
  ('proc:drug_overdose', 'отравление'), ('proc:engine_overheating', 'выводит двигатель из строя'), ('proc:product_depletion', 'износ'),
  ('proc:product_failure', 'поломка'), ('proc:fatigue', 'снижает силы'), ('proc:forgetting', 'потеря знания'),
  ('proc:house_cooling', 'потеря тепла зимой'), ('proc:conflict', 'вред людям'), ('proc:signal_attenuation', 'потеря сигнала'),
  ('proc:overtraining', 'вред здоровью'), ('proc:psych_stress', 'вред здоровью'), ('proc:traffic_jam', 'потеря времени'),
  ('proc:state_decline', 'вред обществу'), ('proc:vehicle_skid', 'авария'), ('proc:flood_onset', 'стихийное бедствие'),
  ('proc:drought_onset', 'стихийное бедствие'), ('proc:cell_senescence', 'старение'), ('proc:abrasive_wear', 'износ');

-- Вопрос о средстве против вредного (RitaThinkOne::preventAsk, D-472r): verb — глагол вопроса, neg_verb — глагол
-- с отрицанием («не допустить»), from — предлог вредного («защитить железо от ржавчины»), and — союз перечисления.
DELETE FROM rita_order WHERE tbl IN ('prevent.cue', 'mind.analogy') AND version = 1;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('mind.analogy', 1, 10, 'analog_min', '0.4', 'сходство схем не ниже — аналогия называется рядом со своим средством');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('prevent.cue', 1, 10, 'предотвратить', 'verb', NULL), ('prevent.cue', 1, 11, 'предотвращать', 'verb', NULL),
  ('prevent.cue', 1, 12, 'предупредить', 'verb', NULL), ('prevent.cue', 1, 13, 'остановить', 'verb', NULL),
  ('prevent.cue', 1, 14, 'останавливать', 'verb', NULL), ('prevent.cue', 1, 15, 'защитить', 'verb', NULL),
  ('prevent.cue', 1, 16, 'защищать', 'verb', NULL), ('prevent.cue', 1, 17, 'уберечь', 'verb', NULL),
  ('prevent.cue', 1, 18, 'избежать', 'verb', NULL), ('prevent.cue', 1, 19, 'избегать', 'verb', NULL),
  ('prevent.cue', 1, 20, 'бороться', 'verb', NULL), ('prevent.cue', 1, 21, 'побороть', 'verb', NULL),
  ('prevent.cue', 1, 22, 'замедлить', 'verb', NULL), ('prevent.cue', 1, 23, 'победить', 'verb', NULL),
  ('prevent.cue', 1, 30, 'допустить', 'neg_verb', 'как не допустить…'), ('prevent.cue', 1, 31, 'допускать', 'neg_verb', NULL),
  ('prevent.cue', 1, 40, 'от', 'from', NULL),
  ('prevent.cue', 1, 50, 'и', 'and', NULL);

REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('think.query', 1, 47, 'qword = q:how and has(prevent)', 'out:prevent', NULL, 'как предотвратить коррозию? — средства, свои и по аналогии (D-472r)', 'human', NULL),
  ('speak.construction', 1, 9307, 'kind = remedy_one', 'out:remedy_one', NULL, 'одно своё средство', 'human', NULL),
  ('speak.construction', 1, 9308, 'kind = remedy_many', 'out:remedy_many', NULL, 'несколько своих средств', 'human', NULL),
  ('speak.construction', 1, 9309, 'kind = remedy_none', 'out:remedy_none', NULL, 'своего средства нет', 'human', NULL),
  ('speak.construction', 1, 9310, 'kind = remedy_analog', 'out:remedy_analog', NULL, 'приём из другой отрасли', 'human', NULL),
  ('speak.construction', 1, 9311, 'kind = remedy_analog_more', 'out:remedy_analog_more', NULL, 'ещё приём из другой отрасли', 'human', NULL),
  ('speak.construction', 1, 9312, 'kind = remedy_check', 'out:remedy_check', NULL, 'аналогия — догадка', 'human', NULL);

DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('remedy_one', 'remedy_many', 'remedy_none', 'remedy_analog', 'remedy_analog_more', 'remedy_check');
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'remedy_one', 1, 'w:Против', 'cap', 'req', 'Против этого помогает отдых'),
  ('ru', 'remedy_one', 2, 'w:этого', '', 'req', NULL), ('ru', 'remedy_one', 3, 'w:помогает', '', 'req', NULL),
  ('ru', 'remedy_one', 4, 's:items', '', 'req', NULL),
  ('ru', 'remedy_many', 1, 'w:Против', 'cap', 'req', 'Против этого помогают защита окраской, защита цинкованием и окисление алюминия'),
  ('ru', 'remedy_many', 2, 'w:этого', '', 'req', NULL), ('ru', 'remedy_many', 3, 'w:помогают', '', 'req', NULL),
  ('ru', 'remedy_many', 4, 's:items', '', 'req', NULL),
  ('ru', 'remedy_none', 1, 'w:Прямого', 'cap', 'req', 'Прямого средства я не знаю'),
  ('ru', 'remedy_none', 2, 'w:средства', '', 'req', NULL), ('ru', 'remedy_none', 3, 'w:я', '', 'req', NULL),
  ('ru', 'remedy_none', 4, 'w:не', '', 'req', NULL), ('ru', 'remedy_none', 5, 'w:знаю', '', 'req', NULL),
  ('ru', 'remedy_analog', 1, 'w:Похожий', 'cap', 'req', 'Похожий приём есть в другой области: против «коррозия» помогает окисление алюминия — это тоже убыль'),
  ('ru', 'remedy_analog', 2, 'w:приём', '', 'req', NULL), ('ru', 'remedy_analog', 3, 'w:есть', '', 'req', NULL),
  ('ru', 'remedy_analog', 4, 'w:в', '', 'req', NULL), ('ru', 'remedy_analog', 5, 'w:другой', '', 'req', NULL),
  ('ru', 'remedy_analog', 6, 'w:области', '', 'req', NULL), ('ru', 'remedy_analog', 7, 'p::', '', 'req', NULL),
  ('ru', 'remedy_analog', 8, 'w:против', '', 'req', NULL), ('ru', 'remedy_analog', 9, 'q:against', '', 'req', NULL),
  ('ru', 'remedy_analog', 10, 'w:помогает', '', 'req', NULL), ('ru', 'remedy_analog', 11, 's:remedy', '', 'req', NULL),
  ('ru', 'remedy_analog', 12, 'p:—', '', 'req', NULL), ('ru', 'remedy_analog', 13, 'w:это', '', 'req', NULL),
  ('ru', 'remedy_analog', 14, 'w:тоже', '', 'req', NULL), ('ru', 'remedy_analog', 15, 's:schema', '', 'req', NULL),
  ('ru', 'remedy_analog_more', 1, 'w:Можно', 'cap', 'req', 'Можно перенести и приём из другой области: против «передозировка лекарства» помогает затухание концентрации — это тоже переход через порог'),
  ('ru', 'remedy_analog_more', 2, 'w:перенести', '', 'req', NULL), ('ru', 'remedy_analog_more', 3, 'w:и', '', 'req', NULL),
  ('ru', 'remedy_analog_more', 4, 'w:приём', '', 'req', NULL), ('ru', 'remedy_analog_more', 5, 'w:из', '', 'req', NULL),
  ('ru', 'remedy_analog_more', 6, 'w:другой', '', 'req', NULL), ('ru', 'remedy_analog_more', 7, 'w:области', '', 'req', NULL),
  ('ru', 'remedy_analog_more', 8, 'p::', '', 'req', NULL), ('ru', 'remedy_analog_more', 9, 'w:против', '', 'req', NULL),
  ('ru', 'remedy_analog_more', 10, 'q:against', '', 'req', NULL), ('ru', 'remedy_analog_more', 11, 'w:помогает', '', 'req', NULL),
  ('ru', 'remedy_analog_more', 12, 's:remedy', '', 'req', NULL), ('ru', 'remedy_analog_more', 13, 'p:—', '', 'req', NULL),
  ('ru', 'remedy_analog_more', 14, 'w:это', '', 'req', NULL), ('ru', 'remedy_analog_more', 15, 'w:тоже', '', 'req', NULL),
  ('ru', 'remedy_analog_more', 16, 's:schema', '', 'req', NULL),
  ('ru', 'remedy_check', 1, 'w:Это', 'cap', 'req', 'Это догадка по аналогии: её надо проверить расчётом или опытом'),
  ('ru', 'remedy_check', 2, 'w:догадка', '', 'req', NULL), ('ru', 'remedy_check', 3, 'w:по', '', 'req', NULL),
  ('ru', 'remedy_check', 4, 'w:аналогии', '', 'req', NULL), ('ru', 'remedy_check', 5, 'p::', '', 'req', NULL),
  ('ru', 'remedy_check', 6, 'w:её', '', 'req', NULL), ('ru', 'remedy_check', 7, 'w:надо', '', 'req', NULL),
  ('ru', 'remedy_check', 8, 'w:проверить', '', 'req', NULL), ('ru', 'remedy_check', 9, 'w:расчётом', '', 'req', NULL),
  ('ru', 'remedy_check', 10, 'w:или', '', 'req', NULL), ('ru', 'remedy_check', 11, 'w:опытом', '', 'req', NULL);

-- Самомодель навыков (f8-3-4, D-473r): «умеешь ли ты …?» — навык из этой таблицы, но «умею» говорится только при
-- живом порте в коде (RitaPorts::MAP). cue — группы начальных форм через «;», варианты через «|»; task — класс задач
-- калибровки (task:<task>); note_ru — что именно умеет, словами для ответа.
CREATE TABLE IF NOT EXISTS rita_self_skill (
  id       VARCHAR(40) PRIMARY KEY,
  n        INTEGER NOT NULL,
  cue      VARCHAR(300) NOT NULL,
  port     VARCHAR(40) NOT NULL,
  task     VARCHAR(40) NOT NULL,
  note_ru  TEXT NOT NULL
);
REPLACE INTO rita_self_skill (id, n, cue, port, task, note_ru) VALUES
  ('skill.shaft',   10, 'рассчитать|рассчитывать|посчитать|считать|расчёт|проверить|проверять;вал|валы', 'solver.shaft', 'shaft', 'считать ступенчатые валы: реакции опор, напряжения по Мизесу, усталостный запас, эпюры, прогибы и ресурс подшипников'),
  ('skill.frame',   20, 'рассчитать|рассчитывать|посчитать|считать|расчёт;рама|рамы|ферма|балка|балки|стержень', 'solver.frame', 'frame', 'считать стержневые рамы и балки, плоские и пространственные: перемещения, реакции, усилия, проверки прочности, прогиба и устойчивости'),
  ('skill.section', 30, 'рассчитать|рассчитывать|посчитать|считать|найти|определить;сечение|момент инерции|инерция', 'solver.section', 'section', 'находить площадь, моменты инерции и сопротивления простых сечений'),
  ('skill.joint',   40, 'рассчитать|рассчитывать|посчитать|считать|проверить;болт|болты|шов|сварной|стык|соединение', 'solver.joint', 'joint', 'считать болтовые стыки и сварные швы: усилия в болтах, затяжку, напряжения в шве и запасы'),
  ('skill.vessel',  50, 'рассчитать|рассчитывать|посчитать|считать|проверить;сосуд|обечайка|днище|давление|аппарат', 'solver.vessel', 'vessel', 'считать сосуды под давлением по ГОСТ 34233: обечайки, днища, вакуум и укрепление отверстий'),
  ('skill.eskd',    60, 'выпустить|выпускать|составить|оформить|сделать;спецификация|документация|чертёж|чертежи|ескд', 'eng.eskd', 'eskd', 'составлять комплект ЕСКД: спецификацию по ГОСТ 2.106, позиции и сверку масс'),
  ('skill.spec',    70, 'разобрать|понять|понимать|составить;задание|тз|требование|требования', 'eng.spec', 'spec', 'разбирать инженерное задание: цель, величины, границы, среду, противоречия и вопросы к тебе'),
  ('skill.design',  80, 'спроектировать|проектировать|придумать|синтезировать|сконструировать;редуктор|привод|механизм|узел|конструкция|машина', 'eng.synth', 'synth', 'подбирать схему по функциям и физическим эффектам; готовое изделие целиком — пока с твоей помощью и проверкой расчётом'),
  ('skill.equation',90, 'решить|решать|решение;уравнение|уравнения|задача|задачи|пример', 'solver.mind', 'solve', 'решать арифметику, уравнения и задачи о предметах'),
  ('skill.proof',  100, 'доказать|доказывать|проверить;теорема|утверждение|формула', 'solver.formal', 'formal', 'проверять утверждения точным аппаратом: доказано, опровергнуто или открыто'),
  ('skill.code',   110, 'написать|писать|программировать|сделать;программа|код|скрипт', 'code', 'code', 'писать небольшие программы: план, код и тесты'),
  ('skill.talk',   130, 'говорить|разговаривать|общаться|отвечать|объяснять|понимать', 'think', 'talk', 'разговаривать с тобой по-русски, понимать вопросы и объяснять, на чём держится мой ответ'),
  ('skill.physics',120, 'решить|решать|посчитать|рассчитать;физика|скорость|сила|энергия|мощность', 'problem', 'problem', 'решать физические задачи по сети законов с величинами в СИ');

REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 9313, 'kind = self_can', 'out:self_can', NULL, 'навык есть (порт в коде)', 'human', NULL),
  ('speak.construction', 1, 9314, 'kind = self_can_exp', 'out:self_can_exp', NULL, 'опыт по навыку', 'human', NULL),
  ('speak.construction', 1, 9315, 'kind = self_can_new', 'out:self_can_new', NULL, 'опыта по навыку мало', 'human', NULL);

DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('self_can', 'self_can_exp', 'self_can_new');
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'self_can', 1, 'w:Да', 'cap', 'req', 'Да, умею считать ступенчатые валы: реакции опор, …'),
  ('ru', 'self_can', 2, 'p:,', '', 'req', NULL), ('ru', 'self_can', 3, 'w:умею', '', 'req', NULL),
  ('ru', 'self_can', 4, 's:note', '', 'req', NULL),
  ('ru', 'self_can_exp', 1, 'w:По', 'cap', 'req', 'По опыту — 12 случаев, надёжность 83 %'),
  ('ru', 'self_can_exp', 2, 'w:опыту', '', 'req', NULL), ('ru', 'self_can_exp', 3, 'p:—', '', 'req', NULL),
  ('ru', 'self_can_exp', 4, 's:n', '', 'req', NULL), ('ru', 'self_can_exp', 5, 'w:случаев', '', 'req', NULL),
  ('ru', 'self_can_exp', 6, 'p:,', '', 'req', NULL), ('ru', 'self_can_exp', 7, 'w:надёжность', '', 'req', NULL),
  ('ru', 'self_can_exp', 8, 's:pct', '', 'req', NULL), ('ru', 'self_can_exp', 9, 'w:%', '', 'req', NULL),
  ('ru', 'self_can_new', 1, 'w:Опыта', 'cap', 'req', 'Опыта таких задач у меня пока мало: я ещё учусь, и каждый свой итог проверяю'),
  ('ru', 'self_can_new', 2, 'w:таких', '', 'req', NULL), ('ru', 'self_can_new', 3, 'w:задач', '', 'req', NULL),
  ('ru', 'self_can_new', 4, 'w:у', '', 'req', NULL), ('ru', 'self_can_new', 5, 'w:меня', '', 'req', NULL),
  ('ru', 'self_can_new', 6, 'w:пока', '', 'req', NULL), ('ru', 'self_can_new', 7, 'w:мало', '', 'req', NULL),
  ('ru', 'self_can_new', 8, 'p::', '', 'req', NULL), ('ru', 'self_can_new', 9, 'w:я', '', 'req', NULL),
  ('ru', 'self_can_new', 10, 'w:ещё', '', 'req', NULL), ('ru', 'self_can_new', 11, 'w:учусь', '', 'req', NULL),
  ('ru', 'self_can_new', 12, 'p:,', '', 'req', NULL), ('ru', 'self_can_new', 13, 'w:и', '', 'req', NULL),
  ('ru', 'self_can_new', 14, 'w:каждый', '', 'req', NULL), ('ru', 'self_can_new', 15, 'w:свой', '', 'req', NULL),
  ('ru', 'self_can_new', 16, 'w:итог', '', 'req', NULL), ('ru', 'self_can_new', 17, 'w:проверяю', '', 'req', NULL);

-- Пересмотр решений при правке ТЗ (f8-3-3, D-474r): append-only журнал, решение не меняется — его заменяет новое.
CREATE TABLE IF NOT EXISTS rita_decision_revisit (
  id          INTEGER PRIMARY KEY AUTOINCREMENT,
  session_id  VARCHAR(40) NOT NULL,
  seq         INTEGER NOT NULL,
  reasons     TEXT NOT NULL,
  changed     TEXT NOT NULL,
  at          INTEGER NOT NULL
);

-- Внутренний совет четырёх ролей (f8-3-1, D-475r; док. 24, раздел 7). Признаки досье — словарь RitaInnerCouncil::features.
-- force: absolute — абсолютное вето (кандидат отвергнут), veto — вето (ремонт уровня 3), note — замечание без вето.
-- fix — приём исправления для главного инженера. Нет признака в досье — у роли «нет свидетельства», не «за».
CREATE TABLE IF NOT EXISTS rita_council_rule (
  role     VARCHAR(16) NOT NULL,
  n        INTEGER NOT NULL,
  feature  VARCHAR(30) NOT NULL,
  op       VARCHAR(2) NOT NULL,
  value    DOUBLE NOT NULL,
  force    VARCHAR(10) NOT NULL,
  fix      VARCHAR(30) NOT NULL DEFAULT '',
  code     VARCHAR(40) NOT NULL,
  note_ru  TEXT,
  PRIMARY KEY (role, n)
);
DELETE FROM rita_council_rule;
REPLACE INTO rita_council_rule (role, n, feature, op, value, force, fix, code, note_ru) VALUES
  ('inventor',     10, 'functions_open', '>',  0,    'veto',     'repair_function', 'function_open',   'не закрыта функция ТЗ'),
  ('inventor',     20, 'stages',         '>',  3,    'note',     '',                'extra_stages',    'больше трёх передаточных звеньев — схема тяжела'),
  ('inventor',     30, 'efficiency',     '<',  0.7,  'note',     '',                'low_efficiency',  'КПД ниже 0,7'),
  ('analyst',      10, 'check_failed',   '>',  0,    'absolute', 'repair_strength', 'check_failed',    'проверка решателя не пройдена'),
  ('analyst',      20, 'min_safety',     '<',  1.5,  'absolute', 'repair_strength', 'low_margin',      'запас ниже нормативного 1,5'),
  ('analyst',      30, 'fea_safety',     '<',  1.5,  'absolute', 'repair_strength', 'low_margin_fea',  'запас по сеточному расчёту ниже 1,5'),
  ('technologist', 10, 'clash',          '>',  0,    'veto',     'repair_layout',   'clash',           'тела пересекаются'),
  ('technologist', 20, 'trapped',        '>',  0,    'veto',     'repair_topology', 'trapped_part',    'деталь не вынуть при разборке'),
  ('technologist', 30, 'no_access',      '>',  0,    'veto',     'repair_layout',   'no_tool_access',  'к крепежу не подлезть ключом'),
  ('technologist', 40, 'unmachinable',   '>',  0,    'veto',     'repair_shape',    'unmachinable',    'элемент не обработать'),
  ('technologist', 50, 'setups',         '>',  3,    'note',     '',                'many_setups',     'больше трёх переустановов'),
  ('technologist', 60, 'nonstandard',    '>',  2,    'note',     '',                'nonstandard',     'больше двух нестандартных изделий'),
  ('safety',       10, 'risks_open',     '>',  0,    'absolute', 'repair_safety',   'risk_open',       'не закрыт риск травмы или аварии'),
  ('safety',       20, 'load_fall',      '>',  0,    'absolute', 'add_brake',       'load_falls',      'груз падает при обесточивании — нужен нормально-замкнутый тормоз или самоторможение');
