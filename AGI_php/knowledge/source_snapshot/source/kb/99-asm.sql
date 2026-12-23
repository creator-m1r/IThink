-- Knowledge assembler vocabulary and machine form.
CREATE TABLE IF NOT EXISTS rita_asm_op (
  mnem VARCHAR(16) PRIMARY KEY,
  code INTEGER NOT NULL,
  operands INTEGER NOT NULL,
  meaning TEXT NOT NULL,
  example TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_asm_mode (
  sign VARCHAR(4) PRIMARY KEY,
  role TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_asm_code (
  file TEXT NOT NULL,
  addr INTEGER NOT NULL,
  label TEXT NOT NULL,
  mnem VARCHAR(16) NOT NULL,
  code INTEGER NOT NULL,
  flags TEXT NOT NULL,
  operands TEXT NOT NULL,
  modes TEXT NOT NULL,
  source TEXT NOT NULL,
  PRIMARY KEY (file, addr)
);
CREATE TABLE IF NOT EXISTS rita_asm_block (
  file TEXT PRIMARY KEY,
  row_count INTEGER NOT NULL,
  checksum TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_asm_source (
  file TEXT PRIMARY KEY,
  source TEXT NOT NULL,
  expanded TEXT NOT NULL
);
REPLACE INTO rita_asm_op (mnem, code, operands, meaning, example) VALUES
  ('DEF', 1, 2, 'род', 'DEF кошка, животное'),
  ('HAS', 2, 2, 'часть', 'HAS кошка, хвост'),
  ('PROP', 3, 2, 'признак', 'PROP рыба, свежий'),
  ('NAME', 4, 2, 'имя', 'NAME объект, имя'),
  ('EQ', 5, 2, 'тождество', 'EQ она, кошка'),
  ('ACT', 16, 3, 'деятель, действие, предмет', 'ACT кошка, украсть, рыба @кухня #ночь'),
  ('SEQ', 17, 1, 'следующее событие', 'SEQ сцена2'),
  ('JMP', 18, 1, 'переход к сценарию', 'JMP сцена2'),
  ('CAU', 19, 2, 'причина и следствие', 'CAU сцена1, сцена2'),
  ('IF', 20, 1, 'условие', 'IF сцена1'),
  ('BEQ', 21, 1, 'переход при равенстве', 'BEQ сцена2'),
  ('BNE', 22, 1, 'переход при неравенстве', 'BNE сцена2'),
  ('JSR', 32, 1, 'вложенный сценарий', 'JSR сцена1'),
  ('RTS', 33, 0, 'возврат', 'RTS'),
  ('AND', 48, 2, 'логическое и', 'AND сцена1, сцена2'),
  ('ORA', 49, 2, 'логическое или', 'ORA сцена1, сцена2'),
  ('EOR', 50, 2, 'исключающее или', 'EOR сцена1, сцена2'),
  ('NOT', 51, 1, 'отрицание', 'NOT сцена1'),
  ('IMP', 52, 2, 'импликация', 'IMP сцена1, сцена2'),
  ('NOP', 240, 0, 'пусто', 'NOP'),
  ('BRK', 255, 0, 'стоп или неизвестно дальше', 'BRK'),
  ('.SRC', 128, 1, 'источник', '.SRC Толстой, «Кошка и рыба»'),
  ('.ORG', 129, 1, 'тема блока', '.ORG кошка'),
  ('.EQU', 130, 2, 'синоним', '.EQU она = кошка'),
  ('.INCLUDE', 131, 1, 'включить файл', '.INCLUDE книга.asm'),
  ('.END', 132, 0, 'конец блока', '.END');
REPLACE INTO rita_asm_mode (sign, role) VALUES
  ('@', 'место'), ('#', 'время'), ('>', 'получатель'), ('~', 'средство'),
  ('!', 'цель'), ('(', 'указатель'), (')', 'конец указателя'), (',X', 'номер в цепочке');
CREATE TABLE IF NOT EXISTS rita_mind_say (
  key_name VARCHAR(40) NOT NULL,
  n INTEGER NOT NULL DEFAULT 1,
  say TEXT NOT NULL,
  note_ru TEXT,
  PRIMARY KEY (key_name, n)
);
REPLACE INTO rita_mind_say (key_name, n, say, note_ru) VALUES
  ('asm.found', 1, 'Ассемблер для «{term}»: {lines}', 'строки знания, дизассемблер'),
  ('asm.none', 1, 'Строк знания для «{term}» нет.', 'ассемблер: нет совпадений'),
  ('asm.empty', 1, 'Назови понятие после «ассемблер:».', 'ассемблер: нет понятия'),
  ('asm.load_bad', 1, 'Не удалось загрузить часть исходников знаний: {errors}.', 'ошибка загрузки исходника'),
  ('asm.understood', 1, 'Понято: {line}', 'строка знания принята'),
  ('asm.bad', 1, 'Ошибка в строке: {error}.', 'ошибка строки знания');
