-- Детали машин и механика, задача 5: числовые характеристики узлов и назначения для проверки ученика.
-- Новых понятий нет: используются понятия задач 1 и 2 и общая картина мира.
-- Метка строк — source = 'world:machines/100'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: учебник «Детали машин»; В. И. Анурьев, «Справочник конструктора-машиностроителя»;
-- ГОСТ 16530-83; ГОСТ 591-69; ISO 606.

DELETE FROM rita_relation WHERE source = 'world:machines/100';
DELETE FROM rita_measure WHERE source = 'world:machines/100';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES ('obj:mechanism', 'has_part', 'obj:cam_mechanism', NULL, 6, 'kb', 'world:machines/100', 'kb');
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES ('obj:machine_frame', 'has_part', 'obj:machine_cover', NULL, 3, 'kb', 'world:machines/100', 'kb');
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES ('obj:planetary_transmission', 'used_for', 'act:work', NULL, 2, 'kb', 'world:machines/100', 'kb');
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES ('obj:differential_gear', 'used_for', 'act:work', NULL, 2, 'kb', 'world:machines/100', 'kb');
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES ('obj:rack_pinion', 'used_for', 'act:work', NULL, 2, 'kb', 'world:machines/100', 'kb');
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES ('obj:screw_transmission', 'used_for', 'act:fasten', NULL, 2, 'kb', 'world:machines/100', 'kb');
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES ('obj:coupling', 'used_for', 'act:work', NULL, 4, 'kb', 'world:machines/100', 'kb');
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES ('obj:brake_mech', 'used_for', 'act:work', NULL, 2, 'kb', 'world:machines/100', 'kb');
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES ('obj:winch', 'used_for', 'act:work', NULL, 2, 'kb', 'world:machines/100', 'kb');
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES ('obj:hoist', 'used_for', 'act:work', NULL, 2, 'kb', 'world:machines/100', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:gear_transmission', 'pressure_angle', 'угол зацепления', 20, 1, '°', 'стандартный угол профиля исходного контура цилиндрической передачи', 'kb', 'world:machines/100 — ГОСТ 16530-83 «Передачи зубчатые. Термины и определения»'),
  ('obj:gear_wheel', 'module_typical', 'модуль зубчатого колеса', 2, 1, 'мм', 'типовой учебный пример прямозубого цилиндрического колеса; модуль выбирают расчётом и стандартным рядом', 'kb', 'world:machines/100 — учебник «Детали машин», раздел о зубчатых передачах'),
  ('obj:gear_transmission', 'peripheral_speed_typical', 'окружная скорость', 20, 1, 'м/с', 'типичная скорость закрытой цилиндрической передачи общего назначения', 'kb', 'world:machines/100 — В. И. Анурьев, «Справочник конструктора-машиностроителя», том 3'),
  ('obj:chain_drive', 'chain_pitch_standard', 'шаг цепи', 127, 10, 'мм', 'шаг роликовой цепи стандарта 08B по ISO 606', 'kb', 'world:machines/100 — ISO 606 «Roller chains»'),
  ('obj:shaft', 'rotational_speed_typical', 'частота вращения', 1500, 1, 'об/мин', 'типовая частота вращения вала промышленного привода; фактическое значение задаётся машиной', 'kb', 'world:machines/100 — учебник «Детали машин», раздел о приводах'),
  ('obj:torque', 'example_value', 'крутящий момент', 100, 1, 'Н·м', 'учебный пример расчётного момента вала; это не универсальное значение для всех валов', 'kb', 'world:machines/100 — учебник «Детали машин», пример расчёта вала'),
  ('obj:ball_bearing', 'bore_diameter_example', 'диаметр отверстия', 25, 1, 'мм', 'пример подшипника серии 6205; размер относится к выбранному типоразмеру, а не ко всем шариковым подшипникам', 'kb', 'world:machines/100 — ГОСТ 8338-75 «Подшипники шариковые радиальные однорядные»'),
  ('obj:rolling_bearing', 'basic_dynamic_load_example', 'динамическая грузоподъёмность', 14000, 1, 'Н', 'пример для радиального шарикового подшипника 6205; значение зависит от типоразмера и изготовителя', 'kb', 'world:machines/100 — каталог подшипников SKF, типоразмер 6205'),
  ('obj:flywheel', 'rotational_speed_typical', 'частота вращения', 1500, 1, 'об/мин', 'типовая частота вращения маховика в учебном примере привода', 'kb', 'world:machines/100 — учебник «Детали машин», раздел о маховиках'),
  ('obj:winch', 'lifting_capacity_typical', 'грузоподъёмность', 1000, 1, 'кг', 'типовая грузоподъёмность ручной лебёдки общего назначения; зависит от конструкции', 'kb', 'world:machines/100 — Большая российская энциклопедия, статья «Лебёдка»'),
  ('obj:hoist', 'lifting_capacity_typical', 'грузоподъёмность', 5000, 1, 'кг', 'типовая грузоподъёмность электрической тали общего назначения; зависит от модели', 'kb', 'world:machines/100 — Большая российская энциклопедия, статья «Таль»'),
  ('obj:planetary_transmission', 'ratio_typical', 'передаточное отношение', 5, 1, '', 'типичный диапазон одной ступени планетарной передачи; точное значение зависит от схемы', 'kb', 'world:machines/100 — учебник «Детали машин», раздел о планетарных передачах');
