-- Логика из книг папки «Логика»: формулы хранятся данными, а проверяются булевой машиной.
CREATE TABLE IF NOT EXISTS rita_logic_law (
  id INTEGER PRIMARY KEY,
  law TEXT NOT NULL,
  formula TEXT NOT NULL,
  book TEXT NOT NULL,
  chapter TEXT NOT NULL,
  meaning TEXT NOT NULL
);
REPLACE INTO rita_logic_law (id, law, formula, book, chapter, meaning) VALUES
  (1, 'identity', '!P|P', 'Челпанов, 1915', 'законы мышления', 'Из истинного следует то же самое.'),
  (2, 'noncontradiction', '!(P&!P)', 'Челпанов, 1915', 'законы мышления', 'Суждение и его отрицание не бывают истинными вместе.'),
  (3, 'excluded_middle', 'P|!P', 'Челпанов, 1915', 'законы мышления', 'Для суждения и его отрицания нет третьего значения в классической логике.'),
  (4, 'double_negation', '(!P|!!P)&(!!!P|P)', 'Булева Алгебра', 'отрицание', 'Двойное отрицание возвращает исходное значение.'),
  (5, 'de_morgan_or', '!((!(P|Q))^(!P&!Q))', 'Булева Алгебра', 'законы отрицания', 'Отрицание дизъюнкции равно конъюнкции отрицаний.'),
  (6, 'de_morgan_and', '!((!(P&Q))^(!P|!Q))', 'Булева Алгебра', 'законы отрицания', 'Отрицание конъюнкции равно дизъюнкции отрицаний.'),
  (7, 'contraposition', '!((!P|Q)^(Q|!P))', 'Булева Алгебра', 'следование', 'Импликация равносильна контрапозиции.'),
  (8, 'modus_ponens', '!(P&(!P|Q))|Q', 'Ивин, 1988', 'умозаключения', 'Из условия и его основания следует заключение.'),
  (9, 'modus_tollens', '!(!Q&(!P|Q))|!P', 'Ивин, 1988', 'умозаключения', 'Из условия и отрицания следствия следует отрицание основания.'),
  (10, 'conditional_syllogism', '!((!P|Q)&(!Q|R))|(!P|R)', 'Ивин, 1988', 'умозаключения', 'Два последовательных условия дают составное условие.'),
  (11, 'dilemma', '!((P|Q)&(!P|R)&(!Q|S))|(R|S)', 'Ивин, 1988', 'умозаключения', 'Из альтернативных оснований и двух следствий следует одно из следствий.');

CREATE TABLE IF NOT EXISTS rita_logic_square (
  source TEXT NOT NULL,
  target TEXT NOT NULL,
  relation TEXT NOT NULL,
  meaning TEXT NOT NULL,
  PRIMARY KEY (source, target)
);
REPLACE INTO rita_logic_square (source, target, relation, meaning) VALUES
  ('A', 'O', 'contradiction', 'Общеутвердительное и частноотрицательное суждения не могут быть вместе истинными или вместе ложными.'),
  ('O', 'A', 'contradiction', 'Частноотрицательное и общеутвердительное суждения не могут быть вместе истинными или вместе ложными.'),
  ('E', 'I', 'contradiction', 'Общеотрицательное и частноутвердительное суждения не могут быть вместе истинными или вместе ложными.'),
  ('I', 'E', 'contradiction', 'Частноутвердительное и общеотрицательное суждения не могут быть вместе истинными или вместе ложными.'),
  ('A', 'E', 'contrary', 'Общеутвердительное и общеотрицательное суждения не могут быть вместе истинными.'),
  ('E', 'A', 'contrary', 'Общеотрицательное и общеутвердительное суждения не могут быть вместе истинными.'),
  ('I', 'O', 'subcontrary', 'Частноутвердительное и частноотрицательное суждения не могут быть вместе ложными.'),
  ('O', 'I', 'subcontrary', 'Частноотрицательное и частноутвердительное суждения не могут быть вместе ложными.'),
  ('A', 'I', 'subordination', 'Истинность общеутвердительного суждения влечёт истинность частноутвердительного.'),
  ('E', 'O', 'subordination', 'Истинность общеотрицательного суждения влечёт истинность частноотрицательного.');

CREATE TABLE IF NOT EXISTS rita_logic_judgement (
  mood TEXT PRIMARY KEY,
  label TEXT NOT NULL,
  region_mask TEXT NOT NULL,
  condition_mask TEXT NOT NULL,
  meaning TEXT NOT NULL
);
REPLACE INTO rita_logic_judgement (mood, label, region_mask, condition_mask, meaning) VALUES
  ('A', 'universal affirmative', '1000', '0100=0', 'Весь объём субъекта входит в объём предиката.'),
  ('E', 'universal negative', '0100', '1000=0', 'Объёмы субъекта и предиката не пересекаются.'),
  ('I', 'particular affirmative', '1000', '1000>0', 'В объёмах субъекта и предиката есть общий элемент.'),
  ('O', 'particular negative', '0100', '0100>0', 'В объёме субъекта есть элемент вне объёма предиката.');

CREATE TABLE IF NOT EXISTS rita_logic_syllogism (
  figure INTEGER NOT NULL,
  mood TEXT NOT NULL,
  name TEXT NOT NULL,
  conclusion TEXT NOT NULL,
  PRIMARY KEY (figure, mood)
);
REPLACE INTO rita_logic_syllogism (figure, mood, name, conclusion) VALUES
  (1, 'AAA', 'Barbara', 'A'), (1, 'EAE', 'Celarent', 'E'), (1, 'AII', 'Darii', 'I'), (1, 'EIO', 'Ferio', 'O'),
  (2, 'EAE', 'Cesare', 'E'), (2, 'AEE', 'Camestres', 'E'), (2, 'EIO', 'Festino', 'O'), (2, 'AOO', 'Baroco', 'O'),
  (3, 'AAI', 'Darapti', 'I'), (3, 'IAI', 'Disamis', 'I'), (3, 'AII', 'Datisi', 'I'), (3, 'EAO', 'Felapton', 'O'), (3, 'OAO', 'Bocardo', 'O'), (3, 'EIO', 'Ferison', 'O'),
  (4, 'AAI', 'Bramantip', 'I'), (4, 'AEE', 'Camenes', 'E'), (4, 'IAI', 'Dimaris', 'I'), (4, 'EAO', 'Fesapo', 'O'), (4, 'EIO', 'Fresison', 'O'),
  (1, 'AAI', 'Barbari', 'I'), (1, 'EAO', 'Celaront', 'O'), (2, 'AEO', 'Camestros', 'O'), (2, 'EAO', 'Cesaro', 'O'), (4, 'AEO', 'Camenop', 'O');

CREATE TABLE IF NOT EXISTS rita_logic_dialogue (
  id INTEGER PRIMARY KEY,
  pattern TEXT NOT NULL,
  prog TEXT NOT NULL,
  reply TEXT NOT NULL
);
REPLACE INTO rita_logic_dialogue (id, pattern, prog, reply) VALUES
  (1, 'сократ', 'SYLLOGISM 1 AAA', 'Сократ смертен: все люди смертны, Сократ человек, значит Сократ смертен.');

CREATE TABLE IF NOT EXISTS rita_a2_logic_op (
  op TEXT PRIMARY KEY,
  operands TEXT NOT NULL,
  result TEXT NOT NULL,
  meaning TEXT NOT NULL
);
REPLACE INTO rita_a2_logic_op (op, operands, result, meaning) VALUES
  ('SET', 'r formula', 'r=formula', 'записать суждение или формулу в регистр'),
  ('AND', 'r1 r2', 'r1=r1 и r2', 'конъюнкция двух регистров'),
  ('OR', 'r1 r2', 'r1=r1 или r2', 'дизъюнкция двух регистров'),
  ('NOT', 'r', 'r=не r', 'отрицание регистра'),
  ('IMP', 'r1 r2', 'r1=r1 следует r2', 'импликация двух регистров'),
  ('EQV', 'r1 r2', 'r1=r1 равносильно r2', 'эквиваленция двух регистров'),
  ('TEST', 'r', 'свидетельство', 'проверка регистра на тавтологию'),
  ('PROVE', 'r', 'доказательство', 'доказать формулу полным перебором наборов'),
  ('REFUTE', 'r', 'опровержение', 'найти булев контрпример к формуле'),
  ('INFER', 'rc r1 r2 ...', 'следование', 'проверить заключение по всем посылкам и найти контрпример'),
  ('SYL', 'rf rm', 'вывод', 'силлогизм по регистру фигуры и регистру модуса'),
  ('BR', 'label', 'переход', 'переход к метке программы'),
  ('RTN', '', 'остановка', 'возврат из программы рассуждения');

CREATE TABLE IF NOT EXISTS rita_a2_logic_prog (
  id TEXT PRIMARY KEY,
  name TEXT NOT NULL,
  prog TEXT NOT NULL,
  meaning TEXT NOT NULL
);
REPLACE INTO rita_a2_logic_prog (id, name, prog, meaning) VALUES
  ('a2_i_contrary', 'доказательство от противного', 'SET R0 P;SET R1 !P;AND R0 R1;TEST R0;RTN', 'противоречие между суждением и его отрицанием'),
  ('a2_i_dilemma', 'разбор дилеммы', 'SET R0 P;SET R1 Q;IMP R0 R1;EQV R0 R1;TEST R0;RTN', 'сверка двух альтернатив и их следования'),
  ('a2_i_proof', 'проверка закона исключённого третьего', 'SET R0 P|!P;PROVE R0;RTN', 'полное доказательство тавтологии вентилями'),
  ('a2_i_refute', 'опровержение ошибочного следования', 'SET R0 P|Q;REFUTE R0;RTN', 'контрпример показывает набор, где формула ложна');

CREATE TABLE IF NOT EXISTS rita_logic_inference (
  id TEXT PRIMARY KEY,
  name TEXT NOT NULL,
  premises TEXT NOT NULL,
  conclusion TEXT NOT NULL,
  formula TEXT NOT NULL,
  meaning TEXT NOT NULL
);
REPLACE INTO rita_logic_inference (id, name, premises, conclusion, formula, meaning) VALUES
  ('a2_i_affirm_consequent', 'утверждение следствия', '!P|Q;Q', 'P', '!((!P|Q)&Q)|P', 'Следствие само по себе не доказывает основание.'),
  ('a2_i_deny_antecedent', 'отрицание основания', '!P|Q;!P', '!Q', '!((!P|Q)&!P)|!Q', 'Отрицание основания не опровергает следствие без дополнительных условий.');

CREATE TABLE IF NOT EXISTS rita_logic_fallacy (
  id TEXT PRIMARY KEY,
  name TEXT NOT NULL,
  meaning TEXT NOT NULL
);
REPLACE INTO rita_logic_fallacy (id, name, meaning) VALUES
  ('affirm_consequent', 'утверждение следствия', 'Из истинности следствия нельзя заключить истинность основания.'),
  ('deny_antecedent', 'отрицание основания', 'Из отрицания основания нельзя заключить отрицание следствия.');

REPLACE INTO rita_a2_logic_prog (id, name, prog, meaning) VALUES
  ('a2_i_inference_valid', 'проверка следования', 'SET R0 P|!P;SET R1 P;INFER R0 R1;RTN', 'истинное заключение проверяется по всем наборам'),
  ('a2_i_affirm_consequent', 'ошибка утверждения следствия', 'SET R0 !P|Q;SET R1 Q;SET R2 P;INFER R2 R0 R1;RTN', 'контрпример показывает, что следствие не доказывает основание'),
  ('a2_i_deny_antecedent', 'ошибка отрицания основания', 'SET R0 !P|Q;SET R1 !P;SET R2 !Q;INFER R2 R0 R1;RTN', 'контрпример показывает, что отрицание основания не доказывает отрицание следствия');

REPLACE INTO rita_a2_logic_op (op, operands, result, meaning) VALUES
  ('FALLACY', 'rc r1 r2 ...', 'ошибка и контрпример', 'проверить следование и назвать тип известной ошибки');

REPLACE INTO rita_a2_logic_prog (id, name, prog, meaning) VALUES
  ('a2_i_fallacy_consequent', 'распознавание утверждения следствия', 'SET R0 !P|Q;SET R1 Q;SET R2 P;FALLACY R2 R0 R1;RTN', 'название ошибки и булев контрпример'),
  ('a2_i_fallacy_antecedent', 'распознавание отрицания основания', 'SET R0 !P|Q;SET R1 !P;SET R2 !Q;FALLACY R2 R0 R1;RTN', 'название ошибки и булев контрпример');

CREATE TABLE IF NOT EXISTS rita_logic_induction (
  method TEXT PRIMARY KEY,
  formula TEXT NOT NULL,
  meaning TEXT NOT NULL
);
REPLACE INTO rita_logic_induction (method, formula, meaning) VALUES
  ('agreement', 'C&X', 'Метод сходства: общий фактор C сопровождает наблюдаемый результат X.'),
  ('difference', 'X&N', 'Метод различия: результат X есть при факторе и отсутствует в отрицательном случае N.'),
  ('joint', 'C&X&N', 'Совместный метод сходства и различия соединяет общий фактор с контрастом случаев.'),
  ('residue', 'Q&X', 'Метод остатков: учтённый остаток Q связан с наблюдаемым результатом X.'),
  ('variation', 'V&X', 'Метод сопутствующих изменений: изменение V сопровождает изменение результата X.');

CREATE TABLE IF NOT EXISTS rita_circuit (
  id VARCHAR(32) PRIMARY KEY,
  title TEXT NOT NULL,
  inputs TEXT NOT NULL,
  outputs TEXT NOT NULL,
  note TEXT NOT NULL DEFAULT ''
);
CREATE TABLE IF NOT EXISTS rita_circuit_gate (
  circuit VARCHAR(32) NOT NULL,
  ord INTEGER NOT NULL,
  out VARCHAR(24) NOT NULL,
  op VARCHAR(6) NOT NULL,
  a VARCHAR(24) NOT NULL,
  b VARCHAR(24) NOT NULL DEFAULT '',
  PRIMARY KEY (circuit, ord)
);
CREATE TABLE IF NOT EXISTS rita_circuit_formula (
  circuit VARCHAR(32) NOT NULL,
  out VARCHAR(24) NOT NULL,
  expr TEXT NOT NULL,
  PRIMARY KEY (circuit, out)
);
REPLACE INTO rita_circuit (id, title, inputs, outputs, note) VALUES
  ('a2_i_mill', 'Mill induction', 'C,X,N,Q,V', 'agreement,difference,joint,residue,variation', 'Boolean evidence gates for five Mill methods');
REPLACE INTO rita_circuit_gate (circuit, ord, out, op, a, b) VALUES
  ('a2_i_mill', 1, 'agreement', 'AND', 'C', 'X'),
  ('a2_i_mill', 2, 'difference', 'AND', 'X', 'N'),
  ('a2_i_mill', 3, 'joint0', 'AND', 'C', 'X'),
  ('a2_i_mill', 4, 'joint', 'AND', 'joint0', 'N'),
  ('a2_i_mill', 5, 'residue', 'AND', 'Q', 'X'),
  ('a2_i_mill', 6, 'variation', 'AND', 'V', 'X');
REPLACE INTO rita_circuit_formula (circuit, out, expr) VALUES
  ('a2_i_mill', 'agreement', 'C&X'),
  ('a2_i_mill', 'difference', 'X&N'),
  ('a2_i_mill', 'joint', 'C&X&N'),
  ('a2_i_mill', 'residue', 'Q&X'),
  ('a2_i_mill', 'variation', 'V&X');

REPLACE INTO rita_a2_logic_op (op, operands, result, meaning) VALUES
  ('INDUCT', 'method', 'evidence', 'проверить метод индукции Милля вентильной схемой');

REPLACE INTO rita_a2_logic_op (op, operands, result, meaning) VALUES
  ('LAWS', '', 'audit', 'проверить все законы и показать доказательство или контрпример');

REPLACE INTO rita_a2_logic_prog (id, name, prog, meaning) VALUES
  ('a2_i_law_audit', 'аудит законов мышления', 'LAWS;RTN', 'для каждого закона вывести формулу, смысл и свидетельство проверки');
