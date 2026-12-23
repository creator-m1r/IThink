-- Строительство, задача 2: связи и факты о строительных машинах, инструментах, частях здания и работах.
-- Понятия задачи уже созданы в 10-concepts.sql, поэтому здесь только связи (used_for, has_part, has_quality)
-- и факты (rita_essence, kind = 'fact'). Метка строк — source = 'world:construction/20'.
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Строительство», «Кран грузоподъёмный», «Экскаватор»,
-- «Бульдозер», «Бетоносмеситель», «Леса строительные», «Отвес», «Уровень», «Небоскрёб», «Кладка»,
-- «Фундамент», «Пучение грунтов»; учебник «Технология» для основной школы, раздел «Строительство».

DELETE FROM rita_relation WHERE source = 'world:construction/20';
DELETE FROM rita_essence WHERE source = 'world:construction/20';
DELETE FROM rita_domain_member WHERE source = 'world:construction/20';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:construction_crane', 'has_part', 'obj:engine', 1, 1, 'kb', 'world:construction/20', 'kb'),
  ('obj:excavator', 'has_part', 'obj:engine', 1, 1, 'kb', 'world:construction/20', 'kb'),
  ('obj:bulldozer', 'has_part', 'obj:engine', 1, 1, 'kb', 'world:construction/20', 'kb'),
  ('obj:concrete_mixer', 'has_part', 'obj:engine', 1, 1, 'kb', 'world:construction/20', 'kb'),
  ('obj:skyscraper', 'has_part', 'obj:frame', 1, 1, 'kb', 'world:construction/20', 'kb'),
  ('obj:skyscraper', 'has_part', 'obj:foundation', 1, 2, 'kb', 'world:construction/20', 'kb'),
  ('obj:foundation', 'has_quality', 'obj:strength', NULL, 1, 'kb', 'world:construction/20', 'kb'),
  ('obj:frame', 'has_quality', 'obj:strength', NULL, 1, 'kb', 'world:construction/20', 'kb'),
  ('obj:masonry', 'has_quality', 'obj:strength', NULL, 1, 'kb', 'world:construction/20', 'kb'),
  ('obj:arch', 'has_quality', 'obj:strength', NULL, 1, 'kb', 'world:construction/20', 'kb'),
  ('obj:construction_crane', 'used_for', 'act:carry_cargo', NULL, 2, 'kb', 'world:construction/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:construction_work', 2, 'fact', 'is_a', 'obj:activity', 'Строительство ведут по проекту: сначала готовят основание, затем возводят несущие конструкции, стены и крышу, потом выполняют отделку.', 'world:construction/20'),
  ('obj:foundation', 2, 'fact', 'part_of', 'obj:building', 'При проектировании фундамента учитывают свойства грунта, уровень грунтовых вод и морозное пучение, чтобы нагрузка здания передавалась на основание безопасно.', 'world:construction/20'),
  ('obj:floor_slab', 2, 'fact', 'part_of', 'obj:building', 'Перекрытия бывают деревянными, железобетонными и стальными; железобетонное перекрытие работает на изгиб вместе с арматурой.', 'world:construction/20'),
  ('obj:column', 2, 'fact', 'part_of', 'obj:building', 'Колонны передают нагрузку от перекрытий и крыши на фундамент, поэтому их ставят по расчётной сетке осей.', 'world:construction/20'),
  ('obj:arch', 2, 'fact', 'part_of', 'obj:building', 'В арке основная часть нагрузки передаётся на опоры сжатием; её форму и материал выбирают расчётом.', 'world:construction/20'),
  ('obj:pile', 2, 'fact', 'part_of', 'obj:building', 'Сваи погружают через слабый грунт до прочного слоя; они держат нагрузку за счёт трения о грунт и опирания на плотное основание.', 'world:construction/20'),
  ('obj:frame', 2, 'fact', 'part_of', 'obj:building', 'Каркас принимает на себя вес здания, а стены между его стойками могут быть лёгкими и не несущими.', 'world:construction/20'),
  ('obj:masonry', 2, 'fact', 'part_of', 'obj:building', 'Кладку ведут с перевязкой швов, чтобы вертикальные швы не совпадали в соседних рядах и стена работала как целое.', 'world:construction/20'),
  ('obj:plaster', 2, 'fact', 'part_of', 'obj:building', 'Штукатурка защищает стену от влаги и выравнивает поверхность перед окраской или оклейкой.', 'world:construction/20'),
  ('obj:insulation', 2, 'fact', 'part_of', 'obj:building', 'Утеплитель уменьшает теплопередачу через ограждающую конструкцию благодаря низкой теплопроводности материала.', 'world:construction/20'),
  ('obj:waterproofing', 2, 'fact', 'part_of', 'obj:building', 'Гидроизоляцию укладывают в подземных частях здания и в мокрых помещениях, чтобы вода не проникала в конструкцию.', 'world:construction/20'),
  ('obj:stairs', 2, 'fact', 'part_of', 'obj:building', 'Лестницу рассчитывают по соотношению высоты подступёнка и ширины проступи, чтобы подъём и спуск были удобными и безопасными.', 'world:construction/20'),
  ('obj:balcony', 2, 'fact', 'part_of', 'obj:building', 'Балкон опирают на выступы стен или на отдельные балки, а ограждение ставят по нормам безопасности.', 'world:construction/20'),
  ('obj:construction_crane', 2, 'fact', 'used_for', 'act:build_houses', 'Строительный кран поднимает груз на крюке и перемещает его изменением положения стрелы и тележки или поворотом платформы.', 'world:construction/20'),
  ('obj:excavator', 2, 'fact', 'used_for', 'act:build_houses', 'Экскаватор копает грунт ковшом на рукояти и грузит его в транспорт или в отвал.', 'world:construction/20'),
  ('obj:bulldozer', 2, 'fact', 'used_for', 'act:build_houses', 'Бульдозер срезает и перемещает грунт отвалом, закреплённым на толкающей раме.', 'world:construction/20'),
  ('obj:concrete_mixer', 2, 'fact', 'used_for', 'act:build_houses', 'Бетономешалка перемешивает цемент, воду и заполнители, пока смесь не станет однородной.', 'world:construction/20'),
  ('obj:scaffolding', 2, 'fact', 'used_for', 'act:build_houses', 'Строительные леса собирают из стоек, связей и настила, а устойчивость обеспечивают анкеры или опоры.', 'world:construction/20'),
  ('obj:plumb_bob', 2, 'fact', 'used_for', 'act:measure', 'Отвес показывает вертикаль по направлению нити с грузом, потому что груз висит вдоль силы тяжести.', 'world:construction/20'),
  ('obj:spirit_level', 2, 'fact', 'used_for', 'act:measure', 'Пузырёк уровня остаётся между метками, когда поверхность горизонтальна; поворот инструмента проверяет его точность.', 'world:construction/20'),
  ('obj:skyscraper', 2, 'fact', 'has_part', 'obj:frame', 'Небоскрёб держится на стальном или железобетонном каркасе, а ветровую нагрузку воспринимают связи и ядро жёсткости.', 'world:construction/20'),
  ('obj:frost_heaving', 2, 'fact', 'is_a', 'obj:natural_phenomenon', 'Пучение грунта происходит, когда вода в порах замерзает и увеличивается в объёме, поднимая поверхность.', 'world:construction/20');
