-- Зоология: числа жизни животных — сроки беременности, длительность спячки, кладки и приплод,
-- дальность миграции, скорость и размеры (source = 'world:zoology/100'). Метка строк — world:zoology/100.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Encyclopaedia Britannica, статьи о еже, кошке, собаке, крупном рогатом скоте, слоне, лошади,
-- свинье, овце, льве, тигре, волке, курице, полярной крачке, бобре, осьминоге, крабе, морской звезде,
-- тюлене, морже, белом медведе, пингвине, сове, белке, медоносной пчеле и синем ките; учебник биологии,
-- раздел о размножении и поведении животных.

DELETE FROM rita_measure WHERE source = 'world:zoology/100';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:hedgehog', 'hibernation_duration', 'длительность зимней спячки', 6, 1, 'мес', 'европейский ёж, с октября по апрель, оценка', 'kb', 'world:zoology/100 — Encyclopaedia Britannica, статья «European hedgehog»'),
  ('obj:hedgehog', 'mass', 'масса', 1, 1, 'кг', 'взрослый европейский ёж, оценка', 'kb', 'world:zoology/100 — Encyclopaedia Britannica, статья «European hedgehog»'),
  ('obj:hedgehog', 'spine_count', 'число игл', 6000, 1, 'шт', 'взрослый ёж, оценка', 'kb', 'world:zoology/100 — Encyclopaedia Britannica, статья «European hedgehog»'),

  ('obj:cat', 'gestation', 'срок беременности', 64, 1, 'дней', 'кошка домашняя, среднее значение', 'kb', 'world:zoology/100 — Encyclopaedia Britannica, статья «Cat»'),
  ('obj:dog', 'gestation', 'срок беременности', 63, 1, 'дней', 'собака домашняя, среднее значение', 'kb', 'world:zoology/100 — Encyclopaedia Britannica, статья «Dog»'),
  ('obj:cow', 'gestation', 'срок беременности', 283, 1, 'дней', 'корова домашняя, среднее значение', 'kb', 'world:zoology/100 — Encyclopaedia Britannica, статья «Cattle»'),
  ('obj:elephant', 'gestation', 'срок беременности', 22, 1, 'мес', 'африканский слон, среднее значение', 'kb', 'world:zoology/100 — Encyclopaedia Britannica, статья «African elephant»'),
  ('obj:horse', 'gestation', 'срок беременности', 340, 1, 'дней', 'лошадь домашняя, среднее значение', 'kb', 'world:zoology/100 — Encyclopaedia Britannica, статья «Horse»'),
  ('obj:pig', 'gestation', 'срок беременности', 114, 1, 'дней', 'свинья домашняя, среднее значение', 'kb', 'world:zoology/100 — Encyclopaedia Britannica, статья «Pig»'),
  ('obj:sheep', 'gestation', 'срок беременности', 147, 1, 'дней', 'овца домашняя, среднее значение', 'kb', 'world:zoology/100 — Encyclopaedia Britannica, статья «Sheep»'),
  ('obj:lion', 'gestation', 'срок беременности', 110, 1, 'дней', 'львица, среднее значение', 'kb', 'world:zoology/100 — Encyclopaedia Britannica, статья «Lion»'),
  ('obj:tiger', 'gestation', 'срок беременности', 105, 1, 'дней', 'тигрица, среднее значение', 'kb', 'world:zoology/100 — Encyclopaedia Britannica, статья «Tiger»'),
  ('obj:wolf', 'gestation', 'срок беременности', 63, 1, 'дней', 'волчица, среднее значение', 'kb', 'world:zoology/100 — Encyclopaedia Britannica, статья «Gray wolf»'),
  ('obj:whale', 'gestation', 'срок беременности', 11, 1, 'мес', 'синий кит, среднее значение', 'kb', 'world:zoology/100 — Encyclopaedia Britannica, статья «Blue whale»'),

  ('obj:chicken', 'egg_count_year', 'число яиц в год', 250, 1, 'шт', 'домашняя курица яичной породы, оценка', 'kb', 'world:zoology/100 — Encyclopaedia Britannica, статья «Chicken»'),
  ('obj:chicken', 'incubation', 'срок насиживания', 21, 1, 'дней', 'куриное яйцо, среднее значение', 'kb', 'world:zoology/100 — Encyclopaedia Britannica, статья «Chicken»'),
  ('obj:penguin', 'incubation', 'срок насиживания', 65, 1, 'дней', 'императорский пингвин, среднее значение', 'kb', 'world:zoology/100 — Encyclopaedia Britannica, статья «Emperor penguin»'),

  ('obj:migration', 'distance_arctic_tern', 'дальность миграции', 70000, 1, 'км', 'полярная крачка, путь за год туда и обратно, оценка', 'kb', 'world:zoology/100 — Encyclopaedia Britannica, статья «Arctic tern»'),

  ('obj:beaver', 'swim_speed', 'скорость плавания', 8, 1, 'км/ч', 'бобёр, кратковременно, оценка', 'kb', 'world:zoology/100 — Encyclopaedia Britannica, статья «Beaver»'),
  ('obj:beaver', 'mass', 'масса', 20, 1, 'кг', 'взрослый бобёр, оценка', 'kb', 'world:zoology/100 — Encyclopaedia Britannica, статья «Beaver»'),
  ('obj:beaver', 'body_length', 'длина тела', 1, 1, 'м', 'взрослый бобёр без хвоста, оценка', 'kb', 'world:zoology/100 — Encyclopaedia Britannica, статья «Beaver»'),

  ('obj:octopus', 'arm_count', 'число рук', 8, 1, 'шт', 'у осьминога восемь рук; щупальца у него отсутствуют', 'kb', 'world:zoology/100 — Encyclopaedia Britannica, статья «Octopus»'),
  ('obj:crab', 'appendage_count', 'число конечностей', 10, 1, 'шт', 'у краба десять конечностей; первая пара преобразована в клешни', 'kb', 'world:zoology/100 — Encyclopaedia Britannica, статья «Crab»'),
  ('obj:starfish', 'ray_count', 'число лучей', 5, 1, 'шт', 'у многих морских звёзд обычно пять лучей, но число лучей зависит от вида', 'kb', 'world:zoology/100 — Encyclopaedia Britannica, статья «Sea star»'),

  ('obj:seal', 'mass', 'масса', 150, 1, 'кг', 'обыкновенный тюлень, взрослая особь, оценка', 'kb', 'world:zoology/100 — Encyclopaedia Britannica, статья «Harbor seal»'),
  ('obj:walrus', 'mass', 'масса', 1200, 1, 'кг', 'взрослый самец, оценка', 'kb', 'world:zoology/100 — Encyclopaedia Britannica, статья «Walrus»'),
  ('obj:polar_bear', 'mass', 'масса', 450, 1, 'кг', 'взрослый самец, оценка', 'kb', 'world:zoology/100 — Encyclopaedia Britannica, статья «Polar bear»'),
  ('obj:polar_bear', 'speed', 'скорость бега', 40, 1, 'км/ч', 'бег на короткой дистанции, оценка', 'kb', 'world:zoology/100 — Encyclopaedia Britannica, статья «Polar bear»'),
  ('obj:penguin', 'mass', 'масса', 30, 1, 'кг', 'императорский пингвин, взрослая особь, оценка', 'kb', 'world:zoology/100 — Encyclopaedia Britannica, статья «Emperor penguin»'),
  ('obj:penguin', 'swim_speed', 'скорость плавания', 9, 1, 'км/ч', 'императорский пингвин, оценка', 'kb', 'world:zoology/100 — Encyclopaedia Britannica, статья «Emperor penguin»'),

  ('obj:owl', 'wingspan', 'размах крыльев', 3, 2, 'м', 'серая сова, оценка', 'kb', 'world:zoology/100 — Encyclopaedia Britannica, статья «Great gray owl»'),
  ('obj:squirrel', 'mass', 'масса', 3, 10, 'кг', 'белка обыкновенная, оценка', 'kb', 'world:zoology/100 — Encyclopaedia Britannica, статья «Red squirrel»'),
  ('obj:bee', 'colony_size', 'число пчёл в семье', 50000, 1, 'шт', 'медоносная пчела, летом, оценка', 'kb', 'world:zoology/100 — Encyclopaedia Britannica, статья «Honeybee»');
