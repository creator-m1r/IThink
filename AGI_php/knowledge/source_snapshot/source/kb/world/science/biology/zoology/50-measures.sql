-- Зоология: параметры животных — масса, скорость, высота, продолжительность жизни и число ног.
-- Метка строк — world:zoology/50. Значения ориентировочные и предназначены для сравнения.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Большая российская энциклопедия и Encyclopaedia Britannica, статьи о китах, слонах,
-- жирафах, пчёлах, пауках, домашних животных, волке, льве, тигре, медведе, зайце, олене,
-- страусе, дельфине и акуле.

DELETE FROM rita_measure WHERE source LIKE 'world:zoology/50%';
DELETE FROM rita_measure WHERE source = 'world:zoology/50';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:whale', 'mass', 'масса', 150000, 1, 'кг', 'синий кит, наибольшая масса взрослой особи, оценка', 'kb', 'world:zoology/50 — Encyclopaedia Britannica, статья «Blue whale»'),
  ('obj:whale', 'lifespan', 'продолжительность жизни', 80, 1, 'лет', 'синий кит, оценка продолжительности жизни', 'kb', 'world:zoology/50 — Encyclopaedia Britannica, статья «Blue whale»'),
  ('obj:elephant', 'lifespan', 'продолжительность жизни', 60, 1, 'лет', 'африканский слон в природе, оценка', 'kb', 'world:zoology/50 — Encyclopaedia Britannica, статья «African elephant»'),
  ('obj:elephant', 'mass', 'масса', 5000, 1, 'кг', 'африканский слон, взрослый самец, оценка', 'kb', 'world:zoology/50 — Encyclopaedia Britannica, статья «African elephant»'),
  ('obj:giraffe', 'height', 'высота', 11, 2, 'м', 'взрослый самец, высота до макушки, оценка', 'kb', 'world:zoology/50 — Encyclopaedia Britannica, статья «Giraffe»'),
  ('obj:giraffe', 'mass', 'масса', 1200, 1, 'кг', 'взрослый самец, оценка', 'kb', 'world:zoology/50 — Encyclopaedia Britannica, статья «Giraffe»'),
  ('obj:spider', 'leg_count', 'число ног', 8, 1, 'шт', 'число ног у паука', 'kb', 'world:zoology/50 — Encyclopaedia Britannica, статья «Spider»'),
  ('obj:bee', 'leg_count', 'число ног', 6, 1, 'шт', 'число ног у насекомого, медоносная пчела', 'kb', 'world:zoology/50 — Encyclopaedia Britannica, статья «Honeybee»'),
  ('obj:bee', 'mass', 'масса', 1, 10, 'г', 'рабочая медоносная пчела, оценка', 'kb', 'world:zoology/50 — Encyclopaedia Britannica, статья «Honeybee»'),
  ('obj:cow', 'mass', 'масса', 600, 1, 'кг', 'взрослая корова, оценка', 'kb', 'world:zoology/50 — Encyclopaedia Britannica, статья «Cattle»'),
  ('obj:horse', 'mass', 'масса', 500, 1, 'кг', 'взрослая лошадь, оценка', 'kb', 'world:zoology/50 — Encyclopaedia Britannica, статья «Horse»'),
  ('obj:horse', 'speed', 'скорость бега', 15, 1, 'м/с', 'галоп, оценка', 'kb', 'world:zoology/50 — Encyclopaedia Britannica, статья «Horse»'),
  ('obj:pig', 'mass', 'масса', 150, 1, 'кг', 'взрослая домашняя свинья, оценка', 'kb', 'world:zoology/50 — Encyclopaedia Britannica, статья «Pig»'),
  ('obj:sheep', 'mass', 'масса', 60, 1, 'кг', 'взрослая овца, оценка', 'kb', 'world:zoology/50 — Encyclopaedia Britannica, статья «Sheep»'),
  ('obj:chicken', 'mass', 'масса', 2, 1, 'кг', 'взрослая курица, оценка', 'kb', 'world:zoology/50 — Encyclopaedia Britannica, статья «Chicken»'),
  ('obj:wolf', 'mass', 'масса', 40, 1, 'кг', 'взрослый волк, оценка', 'kb', 'world:zoology/50 — Encyclopaedia Britannica, статья «Gray wolf»'),
  ('obj:lion', 'mass', 'масса', 190, 1, 'кг', 'взрослый самец, оценка', 'kb', 'world:zoology/50 — Encyclopaedia Britannica, статья «Lion»'),
  ('obj:tiger', 'mass', 'масса', 220, 1, 'кг', 'взрослый самец, оценка', 'kb', 'world:zoology/50 — Encyclopaedia Britannica, статья «Tiger»'),
  ('obj:bear', 'mass', 'масса', 300, 1, 'кг', 'бурый медведь, взрослый самец, оценка', 'kb', 'world:zoology/50 — Encyclopaedia Britannica, статья «Brown bear»'),
  ('obj:rabbit', 'mass', 'масса', 4, 1, 'кг', 'заяц-русак, взрослая особь, оценка', 'kb', 'world:zoology/50 — Encyclopaedia Britannica, статья «Hare»'),
  ('obj:deer', 'mass', 'масса', 150, 1, 'кг', 'благородный олень, взрослый самец, оценка', 'kb', 'world:zoology/50 — Encyclopaedia Britannica, статья «Red deer»'),
  ('obj:ostrich', 'speed', 'скорость бега', 20, 1, 'м/с', 'бег, кратковременно, оценка', 'kb', 'world:zoology/50 — Encyclopaedia Britannica, статья «Ostrich»'),
  ('obj:dolphin', 'speed', 'скорость плавания', 8, 1, 'м/с', 'плавание, оценка', 'kb', 'world:zoology/50 — Encyclopaedia Britannica, статья «Bottlenose dolphin»'),
  ('obj:shark', 'length', 'длина', 4, 1, 'м', 'белая акула, взрослая особь, оценка', 'kb', 'world:zoology/50 — Encyclopaedia Britannica, статья «Great white shark»');
