-- Химия: фундаментальные понятия о частицах, связях, катализе и количественных характеристиках.
-- Метка строк: world:chemistry/160. Источники: IUPAC Gold Book; учебник химии для 8–9 класса.

DELETE FROM rita_concept WHERE source = 'world:chemistry/160';
DELETE FROM rita_relation WHERE source = 'world:chemistry/160';
DELETE FROM rita_essence WHERE source = 'world:chemistry/160';
DELETE FROM rita_domain_member WHERE source = 'world:chemistry/160';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:ion', 'object', 'ион', '', '', 'm', 'kb', 'world:chemistry/160', 'kb', NULL),
  ('obj:cation', 'object', 'катион', '', '', 'm', 'kb', 'world:chemistry/160', 'kb', NULL),
  ('obj:anion', 'object', 'анион', '', '', 'm', 'kb', 'world:chemistry/160', 'kb', NULL),
  ('obj:chemical_bond', 'object', 'связь', 'химический', '', 'f', 'kb', 'world:chemistry/160', 'kb', NULL),
  ('obj:covalent_bond', 'object', 'связь', 'ковалентный', '', 'f', 'kb', 'world:chemistry/160', 'kb', NULL),
  ('obj:ionic_bond', 'object', 'связь', 'ионный', '', 'f', 'kb', 'world:chemistry/160', 'kb', NULL),
  ('obj:metallic_bond', 'object', 'связь', 'металлический', '', 'f', 'kb', 'world:chemistry/160', 'kb', NULL),
  ('obj:valence', 'object', 'валентность', '', '', 'f', 'kb', 'world:chemistry/160', 'kb', NULL),
  ('obj:catalyst', 'object', 'катализатор', '', '', 'm', 'kb', 'world:chemistry/160', 'kb', NULL),
  ('obj:indicator', 'object', 'индикатор', 'химический', '', 'm', 'kb', 'world:chemistry/160', 'kb', NULL),
  ('obj:periodic_system', 'object', 'система', 'периодический', 'элемент:gen_pl', 'f', 'kb', 'world:chemistry/160', 'kb', NULL),
  ('obj:atomic_mass', 'object', 'масса', 'атомный', '', 'f', 'kb', 'world:chemistry/160', 'kb', NULL),
  ('obj:molar_mass', 'object', 'масса', 'молярный', '', 'f', 'kb', 'world:chemistry/160', 'kb', NULL),
  ('obj:amount_of_substance', 'object', 'количество', '', 'вещество:gen_sg', 'n', 'kb', 'world:chemistry/160', 'kb', NULL),
  ('obj:reaction_rate', 'object', 'скорость', '', 'реакция:gen_sg', 'f', 'kb', 'world:chemistry/160', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:ion', 'is_a', 'obj:particle', NULL, 1, 'kb', 'world:chemistry/160', 'kb'),
  ('obj:cation', 'is_a', 'obj:ion', NULL, 1, 'kb', 'world:chemistry/160', 'kb'),
  ('obj:anion', 'is_a', 'obj:ion', NULL, 1, 'kb', 'world:chemistry/160', 'kb'),
  ('obj:chemical_bond', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:chemistry/160', 'kb'),
  ('obj:covalent_bond', 'is_a', 'obj:chemical_bond', NULL, 1, 'kb', 'world:chemistry/160', 'kb'),
  ('obj:ionic_bond', 'is_a', 'obj:chemical_bond', NULL, 1, 'kb', 'world:chemistry/160', 'kb'),
  ('obj:metallic_bond', 'is_a', 'obj:chemical_bond', NULL, 1, 'kb', 'world:chemistry/160', 'kb'),
  ('obj:valence', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:chemistry/160', 'kb'),
  ('obj:catalyst', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:chemistry/160', 'kb'),
  ('obj:indicator', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:chemistry/160', 'kb'),
  ('obj:periodic_system', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:chemistry/160', 'kb'),
  ('obj:atomic_mass', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:chemistry/160', 'kb'),
  ('obj:molar_mass', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:chemistry/160', 'kb'),
  ('obj:amount_of_substance', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:chemistry/160', 'kb'),
  ('obj:reaction_rate', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:chemistry/160', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:ion', 1, 'essential', 'is_a', 'obj:particle', 'ион — электрически заряженная частица, образовавшаяся из атома или группы атомов при отдаче или присоединении электронов', 'world:chemistry/160 — IUPAC Gold Book, статья «ion»'),
  ('obj:cation', 1, 'essential', 'is_a', 'obj:ion', 'катион — положительно заряженный ион, образовавшийся при потере одного или нескольких электронов', 'world:chemistry/160 — IUPAC Gold Book, статья «cation»'),
  ('obj:anion', 1, 'essential', 'is_a', 'obj:ion', 'анион — отрицательно заряженный ион, образовавшийся при присоединении одного или нескольких электронов', 'world:chemistry/160 — IUPAC Gold Book, статья «anion»'),
  ('obj:chemical_bond', 1, 'essential', 'is_a', 'obj:notion', 'химическая связь — взаимодействие, удерживающее атомы или ионы вместе в веществе', 'world:chemistry/160 — IUPAC Gold Book, статья «chemical bond»'),
  ('obj:covalent_bond', 1, 'essential', 'is_a', 'obj:chemical_bond', 'ковалентная связь — химическая связь, возникающая благодаря общей электронной паре атомов', 'world:chemistry/160 — IUPAC Gold Book, статья «covalent bond»'),
  ('obj:ionic_bond', 1, 'essential', 'is_a', 'obj:chemical_bond', 'ионная связь — химическая связь, обусловленная электростатическим притяжением противоположно заряженных ионов', 'world:chemistry/160 — IUPAC Gold Book, статья «ionic bond»'),
  ('obj:metallic_bond', 1, 'essential', 'is_a', 'obj:chemical_bond', 'металлическая связь — химическая связь между атомами металла, возникающая при общем движении валентных электронов', 'world:chemistry/160 — IUPAC Gold Book, статья «metallic bond»'),
  ('obj:valence', 1, 'essential', 'is_a', 'obj:quantity', 'валентность — способность атома образовывать определённое число химических связей с другими атомами', 'world:chemistry/160 — учебник химии для 8 класса, раздел «Валентность»'),
  ('obj:catalyst', 1, 'essential', 'is_a', 'obj:substance', 'катализатор — вещество, изменяющее скорость химической реакции и не расходующееся в её суммарном уравнении', 'world:chemistry/160 — IUPAC Gold Book, статья «catalyst»'),
  ('obj:indicator', 1, 'essential', 'is_a', 'obj:substance', 'химический индикатор — вещество, изменяющее наблюдаемое свойство, обычно цвет, при изменении состава среды', 'world:chemistry/160 — IUPAC Gold Book, статья «indicator»'),
  ('obj:periodic_system', 1, 'essential', 'is_a', 'obj:notion', 'периодическая система элементов — таблица, в которой элементы расположены по возрастанию заряда ядра и сходству свойств', 'world:chemistry/160 — Большая российская энциклопедия, статья «Периодическая система элементов»'),
  ('obj:atomic_mass', 1, 'essential', 'is_a', 'obj:quantity', 'атомная масса — масса атома, выраженная в атомных единицах массы или в другой согласованной единице', 'world:chemistry/160 — IUPAC Gold Book, статья «atomic mass»'),
  ('obj:molar_mass', 1, 'essential', 'is_a', 'obj:quantity', 'молярная масса — физическая величина, равная отношению массы вещества к количеству вещества', 'world:chemistry/160 — учебник химии для 8 класса, раздел «Молярная масса»'),
  ('obj:amount_of_substance', 1, 'essential', 'is_a', 'obj:quantity', 'количество вещества — физическая величина, характеризующая число структурных частиц в порции вещества', 'world:chemistry/160 — Бюро международных мер и весов, брошюра СИ, раздел «Количество вещества»'),
  ('obj:reaction_rate', 1, 'essential', 'is_a', 'obj:quantity', 'скорость реакции — изменение концентрации реагента или продукта за единицу времени', 'world:chemistry/160 — IUPAC Gold Book, статья «rate of reaction»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.chemistry', 'obj:ion', 'world:chemistry/160'),
  ('dom:science.chemistry', 'obj:cation', 'world:chemistry/160'),
  ('dom:science.chemistry', 'obj:anion', 'world:chemistry/160'),
  ('dom:science.chemistry', 'obj:chemical_bond', 'world:chemistry/160'),
  ('dom:science.chemistry', 'obj:covalent_bond', 'world:chemistry/160'),
  ('dom:science.chemistry', 'obj:ionic_bond', 'world:chemistry/160'),
  ('dom:science.chemistry', 'obj:metallic_bond', 'world:chemistry/160'),
  ('dom:science.chemistry', 'obj:valence', 'world:chemistry/160'),
  ('dom:science.chemistry', 'obj:catalyst', 'world:chemistry/160'),
  ('dom:science.chemistry', 'obj:indicator', 'world:chemistry/160'),
  ('dom:science.chemistry', 'obj:periodic_system', 'world:chemistry/160'),
  ('dom:science.chemistry', 'obj:atomic_mass', 'world:chemistry/160'),
  ('dom:science.chemistry', 'obj:molar_mass', 'world:chemistry/160'),
  ('dom:science.chemistry', 'obj:amount_of_substance', 'world:chemistry/160'),
  ('dom:science.chemistry', 'obj:reaction_rate', 'world:chemistry/160');
