-- Рита: маркеры САПР-смысла (для RitaCadSense).
-- Встроенный набор в PHP работает без этой таблицы; строки ниже расширяют и переопределяют.
-- kind: op | feat | std

CREATE TABLE IF NOT EXISTS rita_cad_marker (
  id         VARCHAR(40) PRIMARY KEY,
  kind       VARCHAR(8)  NOT NULL,   -- op feat std
  lemma      VARCHAR(48) NOT NULL,   -- нормализованная лемма
  confidence REAL        NOT NULL,
  status     VARCHAR(12) NOT NULL DEFAULT 'verified',
  note_ru    TEXT
);

REPLACE INTO rita_cad_marker (id, kind, lemma, confidence, status, note_ru) VALUES
  -- операции
  ('m_op_fillet',  'op',  'скругление',   0.9,  'verified', 'Fillet'),
  ('m_op_chamfer', 'op',  'фаска',        0.9,  'verified', 'Chamfer'),
  ('m_op_extrude', 'op',  'выдавливание', 0.88, 'verified', 'Extrude'),
  ('m_op_cut',     'op',  'вырезание',    0.88, 'verified', 'Cut'),
  ('m_op_revolve', 'op',  'вращение',     0.85, 'verified', 'Revolve'),
  ('m_op_shell',   'op',  'оболочка',     0.85, 'verified', 'Shell'),
  ('m_op_pattern', 'op',  'массив',       0.85, 'verified', 'Pattern'),
  ('m_op_mirror',  'op',  'зеркало',      0.85, 'verified', 'Mirror'),
  ('m_op_constrain','op', 'ограничение',  0.85, 'verified', 'Constraint'),
  ('m_op_mate',    'op',  'сопряжение',   0.85, 'verified', 'Mate'),
  ('m_op_sketch',  'op',  'эскиз',        0.88, 'verified', 'Sketch'),
  ('m_op_boss',    'op',  'бобышка',      0.85, 'verified', 'Boss'),
  ('m_op_pocket',  'op',  'карман',       0.85, 'verified', 'Pocket'),
  ('m_op_draft',   'op',  'уклон',        0.8,  'verified', 'Draft'),
  ('m_op_rib',     'op',  'ребро',        0.8,  'verified', 'Rib'),
  ('m_op_section', 'op',  'сечение',      0.8,  'verified', 'Section'),
  ('m_op_unfold',  'op',  'развёртка',    0.8,  'verified', 'Unfold'),
  ('m_op_weld',    'op',  'сварка',       0.8,  'verified', 'Weld'),
  -- признаки
  ('m_ft_edge',    'feat', 'кромка',      0.85, 'verified', 'Edge'),
  ('m_ft_face',    'feat', 'грань',       0.85, 'verified', 'Face'),
  ('m_ft_body',    'feat', 'тело',        0.85, 'verified', 'Body'),
  ('m_ft_surf',    'feat', 'поверхность', 0.8,  'verified', 'Surface'),
  ('m_ft_hole',    'feat', 'отверстие',   0.88, 'verified', 'Hole'),
  ('m_ft_slot',    'feat', 'паз',         0.85, 'verified', 'Slot'),
  ('m_ft_axis',    'feat', 'ось',         0.85, 'verified', 'Axis'),
  ('m_ft_plane',   'feat', 'плоскость',   0.85, 'verified', 'Plane'),
  ('m_ft_point',   'feat', 'точка',       0.8,  'verified', 'Point'),
  ('m_ft_contour', 'feat', 'контур',      0.85, 'verified', 'Contour'),
  ('m_ft_profile', 'feat', 'профиль',     0.85, 'verified', 'Profile'),
  -- стандарты / форматы
  ('m_st_eskd',    'std',  'ескд',        0.92, 'verified', 'ЕСКД'),
  ('m_st_gost',    'std',  'гост',        0.9,  'verified', 'ГОСТ'),
  ('m_st_gdt',     'std',  'гдт',         0.9,  'verified', 'ГДТ / GD&T'),
  ('m_st_iso',     'std',  'iso',         0.9,  'verified', 'ISO'),
  ('m_st_step',    'std',  'step',        0.92, 'verified', 'STEP'),
  ('m_st_stl',     'std',  'stl',         0.92, 'verified', 'STL'),
  ('m_st_dxf',     'std',  'dxf',         0.9,  'verified', 'DXF'),
  ('m_st_dwg',     'std',  'dwg',         0.9,  'verified', 'DWG');
