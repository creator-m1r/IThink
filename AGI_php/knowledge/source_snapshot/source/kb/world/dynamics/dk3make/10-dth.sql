-- Динамика обработки металла: существующие процессы dlink дополнены связями,
-- а точение, фрезерование, сверление и штамповка записаны как специальные процессы.
-- Численные режимы резания и усилия штамповки не заданы: для них нужны паспортные
-- данные станка, инструмента, материала и оснастки с отдельными источниками.
-- Метка строк: source = 'world:dynamics/dk3make/10'.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dk3make/10';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk3make/10';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dk3make/10';
DELETE FROM rita_domain_member WHERE source = 'world:dynamics/dk3make/10';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk3make/10';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3make/10';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3make/10';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3make/10';
DELETE FROM rita_process_role WHERE process IN (
  'proc:stamping', 'proc:turning', 'proc:milling', 'proc:drilling'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:stamping', 'proc:turning', 'proc:milling', 'proc:drilling'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:stamping', 'proc:turning', 'proc:milling', 'proc:drilling'
);

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:stamping', 'object', 'штамповка', '', '', 'f', 'kb', 'world:dynamics/dk3make/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:stamping', 'is_a', 'obj:processing', NULL, 1, 'kb', 'world:dynamics/dk3make/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:stamping', 1, 'essential', 'is_a', 'obj:processing', 'штамповка — обработка металла давлением между рабочими поверхностями штампа для получения заданной формы', 'world:dynamics/dk3make/10 — Большая российская энциклопедия, статья «Штамповка»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology', 'obj:stamping', 'world:dynamics/dk3make/10');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:stamping', 'штамповка', 'load', 'заготовка пластически деформируется давлением между рабочими частями штампа и принимает их форму', 'world:dynamics/dk3make/10'),
  ('proc:turning', 'точение', 'load', 'вращающаяся заготовка обрабатывается резцом, который снимает слой металла', 'world:dynamics/dk3make/10'),
  ('proc:milling', 'фрезерование', 'load', 'вращающаяся фреза снимает слой металла с заготовки при относительном перемещении', 'world:dynamics/dk3make/10'),
  ('proc:drilling', 'сверление', 'load', 'вращающееся сверло снимает металл и формирует отверстие в заготовке', 'world:dynamics/dk3make/10');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:stamping', 'agent', 'obj:machine_tool', 'штамповочный станок'),
  ('proc:stamping', 'object', 'obj:workpiece', 'заготовка'),
  ('proc:stamping', 'tool', 'obj:tool', 'штамп'),
  ('proc:turning', 'agent', 'obj:lathe', 'токарный станок'),
  ('proc:turning', 'object', 'obj:workpiece', 'заготовка'),
  ('proc:turning', 'tool', 'obj:cutter', 'резец'),
  ('proc:milling', 'agent', 'obj:milling_machine', 'фрезерный станок'),
  ('proc:milling', 'object', 'obj:workpiece', 'заготовка'),
  ('proc:milling', 'tool', 'obj:fraise', 'фреза'),
  ('proc:drilling', 'agent', 'obj:drilling_machine', 'сверлильный станок'),
  ('proc:drilling', 'object', 'obj:workpiece', 'заготовка'),
  ('proc:drilling', 'tool', 'obj:drill_bit', 'сверло');

-- Уже принадлежащие dlink процессы получают только связи этой темы: их роли и
-- количественные правила остаются у владельца процесса.
REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:manufacturing', 'enables', 'proc:stamping', 'изготовление делает штамповку стадией получения изделия', 'world:dynamics/dk3make/10'),
  ('proc:manufacturing', 'enables', 'proc:turning', 'изготовление делает точение стадией получения изделия', 'world:dynamics/dk3make/10'),
  ('proc:manufacturing', 'enables', 'proc:milling', 'изготовление делает фрезерование стадией получения изделия', 'world:dynamics/dk3make/10'),
  ('proc:manufacturing', 'enables', 'proc:drilling', 'изготовление делает сверление стадией получения изделия', 'world:dynamics/dk3make/10'),
  ('proc:forging', 'enables', 'proc:stamping', 'ковка может подготовить форму и состояние заготовки для штамповки', 'world:dynamics/dk3make/10'),
  ('proc:rolling_process', 'enables', 'proc:stamping', 'прокатка может подготовить листовую заготовку для штамповки', 'world:dynamics/dk3make/10'),
  ('proc:casting', 'enables', 'proc:forging', 'отливка может стать заготовкой для последующей ковки', 'world:dynamics/dk3make/10'),
  ('proc:casting', 'enables', 'proc:turning', 'отливка может стать заготовкой для последующего точения', 'world:dynamics/dk3make/10'),
  ('proc:casting', 'enables', 'proc:milling', 'отливка может стать заготовкой для последующего фрезерования', 'world:dynamics/dk3make/10'),
  ('proc:casting', 'enables', 'proc:drilling', 'отливка может стать заготовкой для последующего сверления', 'world:dynamics/dk3make/10'),
  ('proc:turning', 'is_a', 'proc:cutting', 'точение является частным видом резания', 'world:dynamics/dk3make/10'),
  ('proc:milling', 'is_a', 'proc:cutting', 'фрезерование является частным видом резания', 'world:dynamics/dk3make/10'),
  ('proc:drilling', 'is_a', 'proc:cutting', 'сверление является частным видом резания', 'world:dynamics/dk3make/10'),
  ('proc:grinding', 'enables', 'proc:turning', 'шлифование может завершать или уточнять поверхность после точения', 'world:dynamics/dk3make/10'),
  ('proc:grinding', 'enables', 'proc:milling', 'шлифование может завершать или уточнять поверхность после фрезерования', 'world:dynamics/dk3make/10'),
  ('proc:stamping', 'is_a', 'proc:a_transformation', 'давление превращает форму заготовки в форму штампа', 'world:dynamics/dk3make/10'),
  ('proc:stamping', 'is_a', 'proc:a_threshold', 'штамповка завершается достижением требуемой формы', 'world:dynamics/dk3make/10'),
  ('proc:stamping', 'concept', 'obj:stamping', 'дерево техники называет процесс штамповкой', 'world:dynamics/dk3make/10'),
  ('proc:turning', 'concept', 'obj:turning', 'дерево техники называет процесс точением', 'world:dynamics/dk3make/10'),
  ('proc:milling', 'concept', 'obj:milling', 'дерево техники называет процесс фрезерованием', 'world:dynamics/dk3make/10'),
  ('proc:drilling', 'concept', 'obj:drilling', 'дерево техники называет процесс сверлением', 'world:dynamics/dk3make/10'),
  ('proc:turning', 'part_of', 'proc:manufacturing', 'точение является операцией изготовления', 'world:dynamics/dk3make/10'),
  ('proc:milling', 'part_of', 'proc:manufacturing', 'фрезерование является операцией изготовления', 'world:dynamics/dk3make/10'),
  ('proc:drilling', 'part_of', 'proc:manufacturing', 'сверление является операцией изготовления', 'world:dynamics/dk3make/10'),
  ('proc:stamping', 'part_of', 'proc:manufacturing', 'штамповка является операцией изготовления', 'world:dynamics/dk3make/10');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:workpiece', 'заготовка', 'кованая', 'proc:forging', 'заготовка получила форму ударами или давлением инструмента', '', 0, 'world:dynamics/dk3make/10'),
  ('obj:material', 'слиток', 'прокат', 'proc:rolling_process', 'металл прошёл между вращающимися валками и изменил форму', '', 0, 'world:dynamics/dk3make/10'),
  ('obj:workpiece', 'заготовка', 'разрезанная', 'proc:cutting', 'режущий инструмент отделил часть материала от заготовки', '', 0, 'world:dynamics/dk3make/10'),
  ('obj:workpiece', 'заготовка', 'отшлифованная', 'proc:grinding', 'абразивный инструмент изменил поверхность заготовки', '', 0, 'world:dynamics/dk3make/10'),
  ('obj:workpiece', 'заготовка', 'штампованная', 'proc:stamping', 'заготовка пластически деформирована рабочими поверхностями штампа', '', 0, 'world:dynamics/dk3make/10'),
  ('obj:workpiece', 'заготовка', 'точёная', 'proc:turning', 'с заготовки снят слой металла резцом на токарном станке', '', 0, 'world:dynamics/dk3make/10'),
  ('obj:workpiece', 'заготовка', 'фрезерованная', 'proc:milling', 'с заготовки снят слой металла вращающейся фрезой', '', 0, 'world:dynamics/dk3make/10'),
  ('obj:workpiece', 'заготовка', 'просверленная', 'proc:drilling', 'в заготовке получено отверстие сверлом', '', 0, 'world:dynamics/dk3make/10'),
  ('obj:workpiece', 'точёная', 'шлифованная', 'proc:grinding', 'обработанная поверхность доведена абразивным инструментом', '', 0, 'world:dynamics/dk3make/10');
