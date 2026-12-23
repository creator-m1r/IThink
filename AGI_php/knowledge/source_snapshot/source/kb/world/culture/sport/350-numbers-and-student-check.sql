-- Спорт и физическая культура: нормативные числа и связи дисциплин с инвентарём.
-- Метка строк — source = 'world:sport/350'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.

DELETE FROM rita_relation WHERE source = 'world:sport/350';
DELETE FROM rita_measure WHERE source = 'world:sport/350';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:football', 'has_part', 'obj:soccer_ball', 1, 4, 'kb', 'world:sport/350', 'kb'),
  ('obj:basketball', 'has_part', 'obj:basketball_ball', 1, 4, 'kb', 'world:sport/350', 'kb'),
  ('obj:volleyball', 'has_part', 'obj:volleyball_ball', 1, 4, 'kb', 'world:sport/350', 'kb'),
  ('obj:tennis', 'has_part', 'obj:tennis_ball', 1, 4, 'kb', 'world:sport/350', 'kb'),
  ('obj:hockey', 'has_part', 'obj:puck', 1, 3, 'kb', 'world:sport/350', 'kb'),
  ('obj:weightlifting', 'has_part', 'obj:barbell', 1, 2, 'kb', 'world:sport/350', 'kb'),
  ('obj:boxing', 'has_part', 'obj:punching_bag', 1, 2, 'kb', 'world:sport/350', 'kb'),
  ('obj:athletics', 'has_part', 'obj:starting_line', 1, 3, 'kb', 'world:sport/350', 'kb'),
  ('obj:gymnastics', 'has_part', 'obj:sports_mat', 1, 3, 'kb', 'world:sport/350', 'kb'),
  ('obj:stadium', 'has_part', 'obj:track_lane', NULL, 3, 'kb', 'world:sport/350', 'kb'),
  ('obj:relay_race', 'has_part', 'obj:relay_baton', 1, 3, 'kb', 'world:sport/350', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:football', 'goal_height', 'высота футбольных ворот', 244, 100, 'м', 'расстояние от поверхности поля до нижнего края перекладины по правилам ФИФА', 'kb', 'world:sport/350 — ФИФА, Правила игры в футбол'),
  ('obj:football', 'penalty_mark_distance', 'расстояние от футбольных ворот до одиннадцатиметровой отметки', 11, 1, 'м', 'расстояние от точки пенальти до линии ворот по правилам ФИФА', 'kb', 'world:sport/350 — ФИФА, Правила игры в футбол'),
  ('obj:football', 'penalty_area_length', 'длина футбольной штрафной площади', 165, 10, 'м', 'протяжённость штрафной площади от линии ворот в поле по правилам ФИФА', 'kb', 'world:sport/350 — ФИФА, Правила игры в футбол'),
  ('obj:basketball', 'court_length', 'длина баскетбольной площадки', 28, 1, 'м', 'размер площадки для соревнований по правилам ФИБА', 'kb', 'world:sport/350 — ФИБА, Официальные правила баскетбола'),
  ('obj:basketball', 'court_width', 'ширина баскетбольной площадки', 15, 1, 'м', 'размер площадки для соревнований по правилам ФИБА', 'kb', 'world:sport/350 — ФИБА, Официальные правила баскетбола'),
  ('obj:volleyball', 'net_height_women', 'высота волейбольной сетки для женщин', 224, 100, 'м', 'верхний край сетки на соревнованиях женских команд по правилам ФИВБ', 'kb', 'world:sport/350 — ФИВБ, Официальные правила волейбола'),
  ('obj:tennis', 'court_width_doubles', 'ширина теннисного корта для парной игры', 1097, 100, 'м', 'ширина корта между линиями парной игры по правилам Международной федерации тенниса', 'kb', 'world:sport/350 — Международная федерация тенниса, Правила игры в теннис'),
  ('obj:hockey', 'goal_width', 'ширина хоккейных ворот', 183, 100, 'м', 'внутренняя ширина ворот по правилам Международной федерации хоккея', 'kb', 'world:sport/350 — Международная федерация хоккея, Правила игры в хоккей'),
  ('obj:hockey', 'goal_height', 'высота хоккейных ворот', 122, 100, 'м', 'внутренняя высота ворот по правилам Международной федерации хоккея', 'kb', 'world:sport/350 — Международная федерация хоккея, Правила игры в хоккей'),
  ('obj:shot_put', 'men_shot_mass', 'масса ядра для мужчин', 726, 100, 'кг', 'масса снаряда в мужском толкании ядра по правилам World Athletics', 'kb', 'world:sport/350 — World Athletics, правила соревнований по лёгкой атлетике'),
  ('obj:shot_put', 'women_shot_mass', 'масса ядра для женщин', 4, 1, 'кг', 'масса снаряда в женском толкании ядра по правилам World Athletics', 'kb', 'world:sport/350 — World Athletics, правила соревнований по лёгкой атлетике'),
  ('obj:balance_beam', 'apparatus_length', 'длина гимнастического бревна', 5, 1, 'м', 'длина бревна для спортивной гимнастики по требованиям Международной федерации гимнастики', 'kb', 'world:sport/350 — Международная федерация гимнастики, правила по спортивной гимнастике');
