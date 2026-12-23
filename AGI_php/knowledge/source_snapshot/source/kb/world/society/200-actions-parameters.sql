-- Действия человека, задача 5: численные параметры действий и причины, от которых действие удаётся лучше или
-- хуже. Параметры — обычный темп ходьбы, бега и спокойного плавания, высота прыжка с места, температура
-- жидкости при варке, погрешность измерения ученической линейкой, длина стежка швейной машины и температура
-- хранения скоропортящихся продуктов.
-- События и причины: тренировка и повторение закрепляют навык, износ лезвия тупит инструмент, тупой инструмент
-- режет хуже и утомляет, заточка ножа возвращает лёгкий рез, обучение у мастера и удачный выбор инструмента
-- ускоряют работу.
-- Метка строк — source = 'world:society/200'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Новых понятий нет: все действия заведены в world:society/160–170 и Rita/kb/82, 86; участники событий —
-- obj:human, obj:teacher, obj:tool, obj:knife, obj:blade, obj:work, obj:skill (world:psychology) —
-- тоже уже есть в картине мира. Действия уже входят в dom:society по файлам 160–170.
-- Сведения о параметрах — учебники физики (7 и 8 класс), технологии и физической культуры; причины явлений —
-- учебник технологии (раздел «Резание») и Encyclopaedia Britannica (статьи «Sharpening», «Skill»).
-- Нейтрально, без оценок и политики (Rita/docs/23-SAFETY.md).

DELETE FROM rita_measure WHERE source = 'world:society/200';
DELETE FROM rita_event WHERE source = 'world:society/200';
DELETE FROM rita_causal WHERE source = 'world:society/200';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('act:walk', 'speed_typical', 'средняя скорость ходьбы взрослого человека', 5, 1, 'км/ч', 'ориентировочное значение для обычной ходьбы по ровной местности; скорость зависит от человека и условий', 'kb', 'world:society/200 — учебник физики, 7 класс, раздел «Механическое движение»'),
  ('act:run', 'speed_typical', 'средняя скорость лёгкого бега человека', 10, 1, 'км/ч', 'ориентировочное значение для лёгкого бега; спортивная скорость значительно выше, скорость зависит от человека и условий', 'kb', 'world:society/200 — учебник физики, 7 класс, раздел «Механическое движение»'),
  ('act:jump', 'height_standing', 'высота прыжка вверх с места у взрослого человека', 2, 5, 'м', 'ориентировочное значение для взрослого человека без специальной подготовки; у тренированных людей выше, высота зависит от возраста и массы тела', 'kb', 'world:society/200 — учебник физической культуры, раздел «Прыжки»'),
  ('act:swim', 'speed_typical', 'средняя скорость спокойного плавания человека', 2, 1, 'км/ч', 'ориентировочное значение для спокойного плавания; спортивная скорость значительно выше', 'kb', 'world:society/200 — учебник физической культуры, раздел «Плавание»'),
  ('act:boil', 'boiling_temperature', 'температура жидкости при варке', 100, 1, '°C', 'вода при нормальном атмосферном давлении кипит при ста градусах; в кипящей воде варят продукты', 'kb', 'world:society/200 — учебник физики, 8 класс, раздел «Тепловые явления»'),
  ('act:measure', 'measurement_error', 'погрешность измерения ученической линейкой', 1, 2, 'мм', 'принимают равной половине цены деления, то есть половине миллиметра', 'kb', 'world:society/200 — учебник физики, 7 класс, раздел «Измерения»'),
  ('act:sew', 'stitch_length_typical', 'типичная длина стежка швейной машины', 3, 1, 'мм', 'в бытовой швейной машине длину стежка обычно выбирают от двух до четырёх миллиметров', 'kb', 'world:society/200 — учебник технологии, раздел «Швейная машина»'),
  ('act:store', 'storage_temperature', 'температура хранения скоропортящихся продуктов', 4, 1, '°C', 'скоропортящиеся продукты хранят в холодильнике около четырёх градусов тепла; срок хранения зависит от продукта', 'kb', 'world:society/200 — учебник технологии, раздел «Хранение продуктов»');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:soc200_human_trains', 'obj:human', 'sg', 'тренироваться/потренироваться', '', 0, NULL, 'world:society/200'),
  ('ev:soc200_human_repeats_movement', 'obj:human', 'sg', 'повторять/повторить', 'движение:acc_sg', 0, NULL, 'world:society/200'),
  ('ev:soc200_skill_grows', 'obj:skill', 'sg', 'расти', '', 0, NULL, 'world:society/200'),
  ('ev:soc200_blade_wears', 'obj:blade', 'sg', 'изнашиваться/износиться', '', 0, 'изношенный', 'world:society/200'),
  ('ev:soc200_tool_blunts', 'obj:tool', 'sg', 'тупиться/затупиться', '', 0, 'тупой', 'world:society/200'),
  ('ev:soc200_cut_harder', 'obj:knife', 'sg', 'резать/нарезать', 'хуже', 0, NULL, 'world:society/200'),
  ('ev:soc200_human_sharpens_knife', 'obj:human', 'sg', 'точить/наточить', 'нож:acc_sg', 0, NULL, 'world:society/200'),
  ('ev:soc200_cut_easier', 'obj:knife', 'sg', 'резать/нарезать', 'легче', 0, NULL, 'world:society/200'),
  ('ev:soc200_work_faster', 'obj:work', 'sg', 'выполняться/выполниться', 'быстрее', 0, NULL, 'world:society/200'),
  ('ev:soc200_human_chooses_tool', 'obj:human', 'sg', 'выбирать/выбрать', 'инструмент:acc_sg', 0, NULL, 'world:society/200'),
  ('ev:soc200_teacher_teaches_skill', 'obj:teacher', 'sg', 'учить/научить', 'ученик:acc_sg', 0, NULL, 'world:society/200');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:soc200_human_trains', 'ev:soc200_skill_grows', 1, 'world:society/200'),
  ('ev:soc200_human_repeats_movement', 'ev:soc200_skill_grows', 2, 'world:society/200'),
  ('ev:soc200_skill_grows', 'ev:soc200_work_faster', 1, 'world:society/200'),
  ('ev:psy_skill_eases', 'ev:soc200_work_faster', 2, 'world:society/200'),
  ('ev:soc200_blade_wears', 'ev:soc200_tool_blunts', 1, 'world:society/200'),
  ('ev:soc200_tool_blunts', 'ev:soc200_cut_harder', 1, 'world:society/200'),
  ('ev:soc200_cut_harder', 'ev:human_tired', 1, 'world:society/200'),
  ('ev:soc200_cut_harder', 'ev:soc200_human_chooses_tool', 2, 'world:society/200'),
  ('ev:soc200_tool_blunts', 'ev:soc200_human_sharpens_knife', 2, 'world:society/200'),
  ('ev:soc200_human_sharpens_knife', 'ev:knife_cuts', 1, 'world:society/200'),
  ('ev:soc200_human_sharpens_knife', 'ev:soc200_cut_easier', 2, 'world:society/200'),
  ('ev:soc200_cut_easier', 'ev:soc200_work_faster', 2, 'world:society/200'),
  ('ev:soc200_human_chooses_tool', 'ev:soc200_work_faster', 3, 'world:society/200'),
  ('ev:soc200_teacher_teaches_skill', 'ev:human_learns_new', 1, 'world:society/200');
