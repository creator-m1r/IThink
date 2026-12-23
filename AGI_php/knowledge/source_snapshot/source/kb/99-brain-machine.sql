-- Рита: минимальная машина — программы-данные, их шаги и примеры (Rita/docs/03-MACHINE.md, раздел 3; D-235q).
-- Файл собирает php Rita/tools/machine-build.php из Rita/machine/programs/*.rmp — правьте тексты программ, а не этот файл.
-- Машина исполняет только команды закрытого набора в бюджете шагов и ячеек (Rita/brain/knowledge/rules/RitaMachine.php);
-- PHP из базы не исполняется. Включение новой версии — через реестр: кандидат → проверка → подтверждение → активация.

-- M1. Программа (заголовок). mem_reads / mem_writes — таблицы, которые программа читает и пишет.
CREATE TABLE IF NOT EXISTS rita_mprog (
  id            VARCHAR(80) NOT NULL,
  version       INTEGER NOT NULL,
  kind          VARCHAR(16) NOT NULL,
  title_ru      VARCHAR(200) NOT NULL,
  inputs        TEXT NOT NULL,
  outputs       TEXT NOT NULL,
  mem_reads     TEXT NOT NULL,
  mem_writes    TEXT NOT NULL,
  budget_steps  INTEGER NOT NULL,
  budget_cells  INTEGER NOT NULL,
  status        VARCHAR(16) NOT NULL,
  origin        VARCHAR(16) NOT NULL,
  source        VARCHAR(80) NOT NULL DEFAULT 'kb',
  rev           VARCHAR(40) NOT NULL,
  hash          VARCHAR(64) NOT NULL,
  PRIMARY KEY (id, version)
);

-- M2. Шаги программы: метка, команда, операнды в канонической записи, примечание.
CREATE TABLE IF NOT EXISTS rita_mstep (
  prog     VARCHAR(80) NOT NULL,
  version  INTEGER NOT NULL,
  n        INTEGER NOT NULL,
  label    VARCHAR(40) NOT NULL DEFAULT '',
  op       VARCHAR(12) NOT NULL,
  args     TEXT NOT NULL,
  note_ru  TEXT,
  PRIMARY KEY (prog, version, n)
);

-- M3. Проверочные примеры программы: вход и ожидаемые выходы (JSON).
CREATE TABLE IF NOT EXISTS rita_mtest (
  prog     VARCHAR(80) NOT NULL,
  version  INTEGER NOT NULL,
  id       VARCHAR(40) NOT NULL,
  input    TEXT NOT NULL,
  expect   TEXT NOT NULL,
  note_ru  TEXT,
  PRIMARY KEY (prog, version, id)
);

-- Прежние строки этого файла.
DELETE FROM rita_mtest WHERE EXISTS (SELECT 1 FROM rita_mprog p WHERE p.id = rita_mtest.prog AND p.version = rita_mtest.version AND p.source = 'kb:99-brain-machine');
DELETE FROM rita_mstep WHERE EXISTS (SELECT 1 FROM rita_mprog p WHERE p.id = rita_mstep.prog AND p.version = rita_mstep.version AND p.source = 'kb:99-brain-machine');
DELETE FROM rita_mprog WHERE source = 'kb:99-brain-machine';

-- math.div@1 — целое деление вычитанием — эталон команды div (a ≥ 0, b > 0)
REPLACE INTO rita_mprog (id, version, kind, title_ru, inputs, outputs, mem_reads, mem_writes, budget_steps, budget_cells, status, origin, source, rev, hash) VALUES ('math.div', 1, 'base', 'целое деление вычитанием — эталон команды div (a ≥ 0, b > 0)', 'a:int b:int', 'q:int', '', '', 1000000, 8, 'active', 'human', 'kb:99-brain-machine', 'kb', '5ea5a56ac5969736905621c3c9df00245d9cf399d557750689e26f3535ab0213');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.div', 1, 1, '', 'cmp', 'b 0', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.div', 1, 2, '', 'jgt', 'go', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.div', 1, 3, '', 'fail', '"b_not_positive"', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.div', 1, 4, 'go', 'cmp', 'a 0', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.div', 1, 5, '', 'jlt', 'neg', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.div', 1, 6, '', 'mov', 'q 0', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.div', 1, 7, '', 'mov', 'r1 a', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.div', 1, 8, 'loop', 'cmp', 'r1 b', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.div', 1, 9, '', 'jlt', 'done', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.div', 1, 10, '', 'sub', 'r1 r1 b', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.div', 1, 11, '', 'add', 'q q 1', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.div', 1, 12, '', 'jmp', 'loop', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.div', 1, 13, 'done', 'ret', '', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.div', 1, 14, 'neg', 'fail', '"a_negative"', '');
REPLACE INTO rita_mtest (prog, version, id, input, expect, note_ru) VALUES ('math.div', 1, 't17_5', '{"a":17,"b":5}', '{"q":3}', '');
REPLACE INTO rita_mtest (prog, version, id, input, expect, note_ru) VALUES ('math.div', 1, 't4_9', '{"a":4,"b":9}', '{"q":0}', '');

-- math.gcd@1 — наибольший общий делитель — алгоритм Евклида
REPLACE INTO rita_mprog (id, version, kind, title_ru, inputs, outputs, mem_reads, mem_writes, budget_steps, budget_cells, status, origin, source, rev, hash) VALUES ('math.gcd', 1, 'base', 'наибольший общий делитель — алгоритм Евклида', 'a:int b:int', 'g:int', '', '', 10000, 16, 'active', 'human', 'kb:99-brain-machine', 'kb', '14d736686add030286c4ef9cd95e18f889eb03ab88b8a1cd3bc3433e32336b1c');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.gcd', 1, 1, '', 'mov', 'r1 a', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.gcd', 1, 2, '', 'cmp', 'r1 0', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.gcd', 1, 3, '', 'jgt', 'pa', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.gcd', 1, 4, '', 'sub', 'r1 0 r1', 'знак не важен');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.gcd', 1, 5, 'pa', 'mov', 'r2 b', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.gcd', 1, 6, '', 'cmp', 'r2 0', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.gcd', 1, 7, '', 'jgt', 'loop', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.gcd', 1, 8, '', 'sub', 'r2 0 r2', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.gcd', 1, 9, 'loop', 'cmp', 'r2 0', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.gcd', 1, 10, '', 'jz', 'done', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.gcd', 1, 11, '', 'mod', 'r3 r1 r2', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.gcd', 1, 12, '', 'mov', 'r1 r2', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.gcd', 1, 13, '', 'mov', 'r2 r3', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.gcd', 1, 14, '', 'jmp', 'loop', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.gcd', 1, 15, 'done', 'mov', 'g r1', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.gcd', 1, 16, '', 'ret', '', '');
REPLACE INTO rita_mtest (prog, version, id, input, expect, note_ru) VALUES ('math.gcd', 1, 't48_18', '{"a":48,"b":18}', '{"g":6}', '');
REPLACE INTO rita_mtest (prog, version, id, input, expect, note_ru) VALUES ('math.gcd', 1, 'tneg', '{"a":-21,"b":14}', '{"g":7}', '');
REPLACE INTO rita_mtest (prog, version, id, input, expect, note_ru) VALUES ('math.gcd', 1, 'tzero', '{"a":0,"b":9}', '{"g":9}', '');

-- math.mod@1 — остаток от деления неотрицательных целых вычитанием — эталон команды mod
REPLACE INTO rita_mprog (id, version, kind, title_ru, inputs, outputs, mem_reads, mem_writes, budget_steps, budget_cells, status, origin, source, rev, hash) VALUES ('math.mod', 1, 'base', 'остаток от деления неотрицательных целых вычитанием — эталон команды mod', 'a:int b:int', 'r:int', '', '', 1000000, 8, 'active', 'human', 'kb:99-brain-machine', 'kb', 'e3bdb26b46397556f883806381a9de96bd737da20e2381f7de729bf0031a22a0');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.mod', 1, 1, '', 'cmp', 'b 0', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.mod', 1, 2, '', 'jgt', 'go', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.mod', 1, 3, '', 'fail', '"b_not_positive"', 'делитель должен быть больше нуля');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.mod', 1, 4, 'go', 'mov', 'r a', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.mod', 1, 5, 'loop', 'cmp', 'r b', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.mod', 1, 6, '', 'jlt', 'done', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.mod', 1, 7, '', 'sub', 'r r b', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.mod', 1, 8, '', 'jmp', 'loop', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.mod', 1, 9, 'done', 'ret', '', '');
REPLACE INTO rita_mtest (prog, version, id, input, expect, note_ru) VALUES ('math.mod', 1, 't0_5', '{"a":0,"b":5}', '{"r":0}', '');
REPLACE INTO rita_mtest (prog, version, id, input, expect, note_ru) VALUES ('math.mod', 1, 't12_4', '{"a":12,"b":4}', '{"r":0}', '');
REPLACE INTO rita_mtest (prog, version, id, input, expect, note_ru) VALUES ('math.mod', 1, 't7_3', '{"a":7,"b":3}', '{"r":1}', '');

-- math.mul@1 — умножение повторным сложением — эталон команды mul (b ≥ 0)
REPLACE INTO rita_mprog (id, version, kind, title_ru, inputs, outputs, mem_reads, mem_writes, budget_steps, budget_cells, status, origin, source, rev, hash) VALUES ('math.mul', 1, 'base', 'умножение повторным сложением — эталон команды mul (b ≥ 0)', 'a:int b:int', 'r:int', '', '', 1000000, 8, 'active', 'human', 'kb:99-brain-machine', 'kb', '80ad507d653a6b1e4d1ec3c116079995b2c0ec6bd48d819caf00c875ef31e1db');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.mul', 1, 1, '', 'cmp', 'b 0', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.mul', 1, 2, '', 'jlt', 'neg', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.mul', 1, 3, '', 'mov', 'r 0', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.mul', 1, 4, '', 'mov', 'r1 b', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.mul', 1, 5, 'loop', 'cmp', 'r1 0', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.mul', 1, 6, '', 'jz', 'done', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.mul', 1, 7, '', 'add', 'r r a', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.mul', 1, 8, '', 'sub', 'r1 r1 1', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.mul', 1, 9, '', 'jmp', 'loop', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.mul', 1, 10, 'done', 'ret', '', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.mul', 1, 11, 'neg', 'fail', '"b_negative"', '');
REPLACE INTO rita_mtest (prog, version, id, input, expect, note_ru) VALUES ('math.mul', 1, 't6_7', '{"a":6,"b":7}', '{"r":42}', '');
REPLACE INTO rita_mtest (prog, version, id, input, expect, note_ru) VALUES ('math.mul', 1, 'tneg', '{"a":-3,"b":4}', '{"r":-12}', '');
REPLACE INTO rita_mtest (prog, version, id, input, expect, note_ru) VALUES ('math.mul', 1, 'tzero', '{"a":5,"b":0}', '{"r":0}', '');

-- math.tostr@1 — десятичная запись целого — эталон команды tostr
REPLACE INTO rita_mprog (id, version, kind, title_ru, inputs, outputs, mem_reads, mem_writes, budget_steps, budget_cells, status, origin, source, rev, hash) VALUES ('math.tostr', 1, 'base', 'десятичная запись целого — эталон команды tostr', 'v:int', 's:str', '', '', 2000, 64, 'active', 'human', 'kb:99-brain-machine', 'kb', '23942101a3cfbd486753ef15056bebed9ec45e0c44139f29fbc12d5a5c5da20f');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.tostr', 1, 1, '', 'mov', 's ""', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.tostr', 1, 2, '', 'mov', 'r1 v', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.tostr', 1, 3, '', 'cmp', 'r1 0', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.tostr', 1, 4, '', 'jnz', 'sign', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.tostr', 1, 5, '', 'mov', 's "0"', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.tostr', 1, 6, '', 'ret', '', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.tostr', 1, 7, 'sign', 'mov', 'r3 0', '1 — число отрицательное (признак сравнения ещё от cmp r1 0)');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.tostr', 1, 8, '', 'jgt', 'digits', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.tostr', 1, 9, '', 'mov', 'r3 1', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.tostr', 1, 10, '', 'sub', 'r1 0 r1', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.tostr', 1, 11, 'digits', 'mod', 'r2 r1 10', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.tostr', 1, 12, '', 'add', 'r2 r2 48', 'код цифры «0» — 48');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.tostr', 1, 13, '', 'chr', 'r4 r2', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.tostr', 1, 14, '', 'concat', 's r4 s', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.tostr', 1, 15, '', 'div', 'r1 r1 10', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.tostr', 1, 16, '', 'cmp', 'r1 0', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.tostr', 1, 17, '', 'jgt', 'digits', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.tostr', 1, 18, '', 'cmp', 'r3 1', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.tostr', 1, 19, '', 'jnz', 'end', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.tostr', 1, 20, '', 'concat', 's "-" s', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('math.tostr', 1, 21, 'end', 'ret', '', '');
REPLACE INTO rita_mtest (prog, version, id, input, expect, note_ru) VALUES ('math.tostr', 1, 't0', '{"v":0}', '{"s":"0"}', '');
REPLACE INTO rita_mtest (prog, version, id, input, expect, note_ru) VALUES ('math.tostr', 1, 't507', '{"v":507}', '{"s":"507"}', '');
REPLACE INTO rita_mtest (prog, version, id, input, expect, note_ru) VALUES ('math.tostr', 1, 'tneg', '{"v":-42}', '{"s":"-42"}', '');

-- speak.count_form@1 — грамматическая форма существительного после целого числа: 1 болт, 2 болта, 5 болтов
REPLACE INTO rita_mprog (id, version, kind, title_ru, inputs, outputs, mem_reads, mem_writes, budget_steps, budget_cells, status, origin, source, rev, hash) VALUES ('speak.count_form', 1, 'speak', 'грамматическая форма существительного после целого числа: 1 болт, 2 болта, 5 болтов', 'n:int', 'gram:str', '', '', 64, 16, 'active', 'human', 'kb:99-brain-machine', 'kb', '0e6c2008c582357c465280a0d2fb1771d680e6d0f53584dd1ad2c8a8f3ea3805');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_form', 1, 1, '', 'mod', 'r1 n 100', 'две последние цифры');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_form', 1, 2, '', 'cmp', 'r1 0', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_form', 1, 3, '', 'jgt', 'pos', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_form', 1, 4, '', 'sub', 'r1 0 r1', 'отрицательное число — по модулю');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_form', 1, 5, 'pos', 'cmp', 'r1 11', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_form', 1, 6, '', 'jlt', 'units', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_form', 1, 7, '', 'cmp', 'r1 14', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_form', 1, 8, '', 'jgt', 'units', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_form', 1, 9, '', 'mov', 'gram "gen_pl"', '11…14 — «болтов»');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_form', 1, 10, '', 'ret', '', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_form', 1, 11, 'units', 'mod', 'r2 r1 10', 'последняя цифра');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_form', 1, 12, '', 'cmp', 'r2 1', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_form', 1, 13, '', 'jnz', 'few', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_form', 1, 14, '', 'mov', 'gram "nom_sg"', '1, 21, 101 — «болт»');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_form', 1, 15, '', 'ret', '', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_form', 1, 16, 'few', 'cmp', 'r2 2', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_form', 1, 17, '', 'jlt', 'many', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_form', 1, 18, '', 'cmp', 'r2 4', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_form', 1, 19, '', 'jgt', 'many', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_form', 1, 20, '', 'mov', 'gram "gen_sg"', '2…4 — «болта»');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_form', 1, 21, '', 'ret', '', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_form', 1, 22, 'many', 'mov', 'gram "gen_pl"', '0, 5…9 — «болтов»');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_form', 1, 23, '', 'ret', '', '');
REPLACE INTO rita_mtest (prog, version, id, input, expect, note_ru) VALUES ('speak.count_form', 1, 'n1', '{"n":1}', '{"gram":"nom_sg"}', '');
REPLACE INTO rita_mtest (prog, version, id, input, expect, note_ru) VALUES ('speak.count_form', 1, 'n104', '{"n":104}', '{"gram":"gen_sg"}', '');
REPLACE INTO rita_mtest (prog, version, id, input, expect, note_ru) VALUES ('speak.count_form', 1, 'n11', '{"n":11}', '{"gram":"gen_pl"}', '');
REPLACE INTO rita_mtest (prog, version, id, input, expect, note_ru) VALUES ('speak.count_form', 1, 'n112', '{"n":112}', '{"gram":"gen_pl"}', '');
REPLACE INTO rita_mtest (prog, version, id, input, expect, note_ru) VALUES ('speak.count_form', 1, 'n2', '{"n":2}', '{"gram":"gen_sg"}', '');
REPLACE INTO rita_mtest (prog, version, id, input, expect, note_ru) VALUES ('speak.count_form', 1, 'n21', '{"n":21}', '{"gram":"nom_sg"}', '');
REPLACE INTO rita_mtest (prog, version, id, input, expect, note_ru) VALUES ('speak.count_form', 1, 'n5', '{"n":5}', '{"gram":"gen_pl"}', '');

-- speak.count_noun@1 — число и существительное в нужной форме: «5 болтов», «2 плиты»
REPLACE INTO rita_mprog (id, version, kind, title_ru, inputs, outputs, mem_reads, mem_writes, budget_steps, budget_cells, status, origin, source, rev, hash) VALUES ('speak.count_noun', 1, 'speak', 'число и существительное в нужной форме: «5 болтов», «2 плиты»', 'n:int lemma:str', 'text:str', 'rita_lemma rita_ending', '', 400, 256, 'active', 'human', 'kb:99-brain-machine', 'kb', 'b5b26478b7af4685bb70b1f40565aa97d2961938c287f4a7ad2ba355ae64d0e2');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_noun', 1, 1, '', 'find', 'r1 rita_lemma lemma', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_noun', 1, 2, '', 'cmp', 'r1 nil', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_noun', 1, 3, '', 'jnz', 'known', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_noun', 1, 4, '', 'fail', '"unknown_lemma"', 'слова нет в словаре — сказать об этом, а не угадывать');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_noun', 1, 5, 'known', 'call', 'speak.count_form n -> r2 else broken', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_noun', 1, 6, '', 'load', 'r3 r1.paradigm', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_noun', 1, 7, '', 'concat', 'r4 r3 "/"', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_noun', 1, 8, '', 'concat', 'r4 r4 r2', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_noun', 1, 9, '', 'find', 'r5 rita_ending r4', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_noun', 1, 10, '', 'cmp', 'r5 nil', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_noun', 1, 11, '', 'jnz', 'form', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_noun', 1, 12, '', 'fail', '"no_ending"', 'у парадигмы нет такой формы — дефект таблиц');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_noun', 1, 13, 'form', 'load', 'r6 r1.stem', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_noun', 1, 14, '', 'cmp', 'r6 nil', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_noun', 1, 15, '', 'jnz', 'stem', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_noun', 1, 16, '', 'fail', '"no_stem"', 'у леммы не записана основа — дефект словаря');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_noun', 1, 17, 'stem', 'load', 'r7 r5.ending', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_noun', 1, 18, '', 'concat', 'r8 r6 r7', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_noun', 1, 19, '', 'tostr', 'r9 n', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_noun', 1, 20, '', 'concat', 'text r9 " "', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_noun', 1, 21, '', 'concat', 'text text r8', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_noun', 1, 22, '', 'ret', '', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('speak.count_noun', 1, 23, 'broken', 'fail', '"count_form_failed"', '');

-- word.split_ending@1 — основа и граммема формы: самое длинное окончание парадигмы, которым кончается форма
REPLACE INTO rita_mprog (id, version, kind, title_ru, inputs, outputs, mem_reads, mem_writes, budget_steps, budget_cells, status, origin, source, rev, hash) VALUES ('word.split_ending', 1, 'language', 'основа и граммема формы: самое длинное окончание парадигмы, которым кончается форма', 'form:str paradigm:str', 'stem:str gram:str', 'rita_ending', '', 5000, 256, 'active', 'human', 'kb:99-brain-machine', 'kb', 'c73c2a0fbc1a6d60f8cbd4eb4d8aba63f243ec6413bf974452ffa5e58cce2096');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('word.split_ending', 1, 1, '', 'scan', 'r1 rita_ending paradigm paradigm', 'окончания парадигмы (и парадигм с тем же началом имени)');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('word.split_ending', 1, 2, '', 'len', 'r2 r1', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('word.split_ending', 1, 3, '', 'mov', 'r3 0', 'индекс в списке');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('word.split_ending', 1, 4, '', 'mov', 'r4 -1', 'длина лучшего окончания; −1 — не найдено');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('word.split_ending', 1, 5, 'loop', 'cmp', 'r3 r2', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('word.split_ending', 1, 6, '', 'jz', 'done', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('word.split_ending', 1, 7, '', 'char', 'r5 r1 r3', 'ссылка на строку окончания');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('word.split_ending', 1, 8, '', 'add', 'r3 r3 1', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('word.split_ending', 1, 9, '', 'load', 'r6 r5.paradigm', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('word.split_ending', 1, 10, '', 'cmp', 'r6 paradigm', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('word.split_ending', 1, 11, '', 'jnz', 'loop', 'другая парадигма с тем же началом имени');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('word.split_ending', 1, 12, '', 'load', 'r7 r5.ending', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('word.split_ending', 1, 13, '', 'ends', 'r8 form r7', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('word.split_ending', 1, 14, '', 'cmp', 'r8 1', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('word.split_ending', 1, 15, '', 'jnz', 'loop', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('word.split_ending', 1, 16, '', 'len', 'r9 r7', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('word.split_ending', 1, 17, '', 'cmp', 'r9 r4', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('word.split_ending', 1, 18, '', 'jgt', 'better', 'при равной длине остаётся первое по ключу');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('word.split_ending', 1, 19, '', 'jmp', 'loop', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('word.split_ending', 1, 20, 'better', 'mov', 'r4 r9', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('word.split_ending', 1, 21, '', 'load', 'gram r5.gram', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('word.split_ending', 1, 22, '', 'jmp', 'loop', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('word.split_ending', 1, 23, 'done', 'cmp', 'r4 0', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('word.split_ending', 1, 24, '', 'jlt', 'none', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('word.split_ending', 1, 25, '', 'len', 'r10 form', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('word.split_ending', 1, 26, '', 'sub', 'r10 r10 r4', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('word.split_ending', 1, 27, '', 'slice', 'stem form 0 r10', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('word.split_ending', 1, 28, '', 'ret', '', '');
REPLACE INTO rita_mstep (prog, version, n, label, op, args, note_ru) VALUES ('word.split_ending', 1, 29, 'none', 'fail', '"no_ending"', '');
