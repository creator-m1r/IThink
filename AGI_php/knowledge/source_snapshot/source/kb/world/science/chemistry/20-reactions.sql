-- Химия: реакции, состояния вещества и классы соединений — понятия, место в мире, суть, факты, связи, события,
-- история и параметры (source = 'world:chemistry/20'). Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.

DELETE FROM rita_concept WHERE source = 'world:chemistry/20';
DELETE FROM rita_relation WHERE source = 'world:chemistry/20';
DELETE FROM rita_essence WHERE source = 'world:chemistry/20';
DELETE FROM rita_domain_member WHERE source = 'world:chemistry/20';
DELETE FROM rita_event WHERE source = 'world:chemistry/20';
DELETE FROM rita_causal WHERE source = 'world:chemistry/20';
DELETE FROM rita_history WHERE source LIKE 'world:chemistry/20%';
DELETE FROM rita_measure WHERE source LIKE 'world:chemistry/20%';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:chemical_reaction', 'object', 'реакция', 'химический', '', 'f', 'kb', 'world:chemistry/20', 'kb', NULL),
  ('obj:combustion', 'object', 'горение', '', '', 'n', 'kb', 'world:chemistry/20', 'kb', NULL),
  ('obj:oxidation', 'object', 'окисление', '', '', 'n', 'kb', 'world:chemistry/20', 'kb', NULL),
  ('obj:acid', 'object', 'кислота', '', '', 'f', 'kb', 'world:chemistry/20', 'kb', NULL),
  ('obj:alkali', 'object', 'щёлочь', '', '', 'f', 'kb', 'world:chemistry/20', 'kb', NULL),
  ('obj:salt', 'object', 'соль', '', '', 'f', 'kb', 'world:chemistry/20', 'kb', NULL),
  ('obj:oxide', 'object', 'оксид', '', '', 'm', 'kb', 'world:chemistry/20', 'kb', NULL),
  ('obj:solution', 'object', 'раствор', '', '', 'm', 'kb', 'world:chemistry/20', 'kb', NULL),
  ('obj:crystal', 'object', 'кристалл', '', '', 'm', 'kb', 'world:chemistry/20', 'kb', NULL),
  ('obj:gas', 'object', 'газ', '', '', 'm', 'kb', 'world:chemistry/20', 'kb', NULL),
  ('obj:liquid', 'object', 'жидкость', '', '', 'f', 'kb', 'world:chemistry/20', 'kb', NULL),
  ('obj:solid_body', 'object', 'тело', 'твёрдый', '', 'n', 'kb', 'world:chemistry/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:chemical_reaction', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:chemistry/20', 'kb'),
  ('obj:combustion', 'is_a', 'obj:chemical_reaction', NULL, 1, 'kb', 'world:chemistry/20', 'kb'),
  ('obj:oxidation', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:chemistry/20', 'kb'),
  ('obj:acid', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:chemistry/20', 'kb'),
  ('obj:alkali', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:chemistry/20', 'kb'),
  ('obj:salt', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:chemistry/20', 'kb'),
  ('obj:oxide', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:chemistry/20', 'kb'),
  ('obj:solution', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:chemistry/20', 'kb'),
  ('obj:crystal', 'is_a', 'obj:solid_body', NULL, 1, 'kb', 'world:chemistry/20', 'kb'),
  ('obj:gas', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:chemistry/20', 'kb'),
  ('obj:liquid', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:chemistry/20', 'kb'),
  ('obj:solid_body', 'is_a', 'obj:matter', NULL, 1, 'kb', 'world:chemistry/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:chemical_reaction', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'химическая реакция — превращение одних веществ в другие: атомы перестраиваются, а их общее число сохраняется', 'world:chemistry/20'),
  ('obj:chemical_reaction', 2, 'fact', 'fact', '', 'В замкнутой системе масса веществ до и после обычной химической реакции сохраняется.', 'world:chemistry/20'),
  ('obj:combustion', 1, 'essential', 'is_a', 'obj:chemical_reaction', 'горение — быстро протекающая химическая реакция, сопровождающаяся выделением тепла и обычно свечением', 'world:chemistry/20'),
  ('obj:combustion', 2, 'fact', 'fact', '', 'При горении на воздухе окислителем обычно служит кислород.', 'world:chemistry/20'),
  ('obj:oxidation', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'окисление — процесс отдачи электронов частицей или повышения степени окисления атома в реакции', 'world:chemistry/20'),
  ('obj:oxidation', 2, 'fact', 'fact', '', 'Ржавление железа и горение угля — примеры окисления.', 'world:chemistry/20'),
  ('obj:acid', 1, 'essential', 'is_a', 'obj:substance', 'кислота — вещество, способное отдавать протоны при взаимодействии с основанием', 'world:chemistry/20'),
  ('obj:acid', 2, 'fact', 'fact', '', 'Кислые водные растворы окрашивают лакмус в красный цвет.', 'world:chemistry/20'),
  ('obj:alkali', 1, 'essential', 'is_a', 'obj:substance', 'щёлочь — растворимое основание: вещество, которое в воде даёт гидроксид-ионы и нейтрализует кислоту', 'world:chemistry/20'),
  ('obj:alkali', 2, 'fact', 'fact', '', 'Водные растворы щелочей окрашивают лакмус в синий цвет.', 'world:chemistry/20'),
  ('obj:salt', 1, 'essential', 'is_a', 'obj:substance', 'соль — ионное соединение, состоящее из катионов и анионов кислотного остатка', 'world:chemistry/20'),
  ('obj:salt', 2, 'fact', 'fact', '', 'Поваренная соль — это хлорид натрия.', 'world:chemistry/20'),
  ('obj:oxide', 1, 'essential', 'is_a', 'obj:substance', 'оксид — соединение двух элементов, один из которых кислород со степенью окисления минус два', 'world:chemistry/20'),
  ('obj:oxide', 2, 'fact', 'fact', '', 'Вода — оксид водорода, а углекислый газ — оксид углерода.', 'world:chemistry/20'),
  ('obj:solution', 1, 'essential', 'is_a', 'obj:substance', 'раствор — однородная смесь растворителя и растворённых веществ', 'world:chemistry/20'),
  ('obj:solution', 2, 'fact', 'fact', '', 'Растворы могут быть жидкими, газообразными или твёрдыми.', 'world:chemistry/20'),
  ('obj:crystal', 1, 'essential', 'is_a', 'obj:solid_body', 'кристалл — твёрдое тело с упорядоченным расположением частиц, обладающее дальним порядком', 'world:chemistry/20'),
  ('obj:crystal', 2, 'fact', 'fact', '', 'Поваренная соль и кварц могут образовывать кристаллы с плоскими гранями.', 'world:chemistry/20'),
  ('obj:gas', 1, 'essential', 'is_a', 'obj:substance', 'газ — вещество, частицы которого свободно движутся и заполняют весь сосуд', 'world:chemistry/20'),
  ('obj:gas', 2, 'fact', 'fact', '', 'Газ легко сжимается, потому что между его частицами много свободного места.', 'world:chemistry/20'),
  ('obj:liquid', 1, 'essential', 'is_a', 'obj:substance', 'жидкость — вещество, которое сохраняет объём, но принимает форму сосуда', 'world:chemistry/20'),
  ('obj:liquid', 2, 'fact', 'fact', '', 'Жидкость почти не сжимается, поэтому её применяют в гидравлических машинах.', 'world:chemistry/20'),
  ('obj:solid_body', 1, 'essential', 'is_a', 'obj:matter', 'твёрдое тело — тело, которое сохраняет форму и объём при отсутствии значительных внешних воздействий', 'world:chemistry/20'),
  ('obj:solid_body', 2, 'fact', 'fact', '', 'Твёрдые тела могут быть кристаллическими или аморфными.', 'world:chemistry/20');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.chemistry', 'obj:chemical_reaction', 'world:chemistry/20'),
  ('dom:science.chemistry', 'obj:combustion', 'world:chemistry/20'),
  ('dom:science.chemistry', 'obj:oxidation', 'world:chemistry/20'),
  ('dom:science.chemistry', 'obj:acid', 'world:chemistry/20'),
  ('dom:science.chemistry', 'obj:alkali', 'world:chemistry/20'),
  ('dom:science.chemistry', 'obj:salt', 'world:chemistry/20'),
  ('dom:science.chemistry', 'obj:oxide', 'world:chemistry/20'),
  ('dom:science.chemistry', 'obj:solution', 'world:chemistry/20'),
  ('dom:science.chemistry', 'obj:crystal', 'world:chemistry/20'),
  ('dom:science.chemistry', 'obj:gas', 'world:chemistry/20'),
  ('dom:science.chemistry', 'obj:liquid', 'world:chemistry/20'),
  ('dom:science.chemistry', 'obj:solid_body', 'world:chemistry/20');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:chem_saltwater_evaporates', 'obj:water', 'sg', 'испаряться', 'из насыщенный:gen_sg_m раствор:gen_sg соль:gen_sg', 0, NULL, 'world:chemistry/20'),
  ('ev:chem_salt_crystallizes', 'obj:salt', 'sg', 'кристаллизоваться', 'из насыщенный:gen_sg_m раствор:gen_sg', 0, NULL, 'world:chemistry/20');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:chem_saltwater_evaporates', 'ev:chem_salt_crystallizes', 1, 'world:chemistry/20');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.chemistry', 1, 1661, '1661', 'В 1661 году Роберт Бойль в книге «Химик-скептик» предложил считать элементами вещества, которые нельзя разложить на более простые.', 'obj:chemical_element', 'world:chemistry/20 — Большая российская энциклопедия, статья «Бойль»'),
  ('dom:science.chemistry', 2, 1774, '1774', 'В 1774 году Джозеф Пристли получил кислород, нагревая оксид ртути.', 'obj:oxygen', 'world:chemistry/20 — Большая российская энциклопедия, статья «Кислород»'),
  ('dom:science.chemistry', 3, 1789, '1789', 'В 1789 году Антуан Лавуазье опубликовал «Элементарный учебник химии», изложив свою кислородную теорию горения.', 'obj:combustion', 'world:chemistry/20 — А. Лавуазье, «Элементарный учебник химии», 1789'),
  ('dom:science.chemistry', 4, 1869, '1869', 'В 1869 году Дмитрий Менделеев открыл периодический закон химических элементов.', 'obj:chemical_element', 'world:chemistry/20 — Большая российская энциклопедия, статья «Менделеев»');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:water', 'melting_point', 'температура плавления', 0, 1, '°C', 'приближённо для чистой воды при нормальном атмосферном давлении', 'kb', 'world:chemistry/20 — А. В. Пёрышкин, «Физика. 8 класс», плавление и кипение'),
  ('obj:water', 'boiling_point', 'температура кипения', 100, 1, '°C', 'приближённо для чистой воды при нормальном атмосферном давлении', 'kb', 'world:chemistry/20 — А. В. Пёрышкин, «Физика. 8 класс», плавление и кипение');
