-- Детали машин и механика, раунд 19, задача 4: история роботизации и современных машин после 2011 года.
-- Шаги идут по времени, n = 21, 22, ...; метка строк — source = 'world:machines/140'.
-- Сведения: NASA; Rethink Robotics; Amazon; Universal Robots; ISO.

DELETE FROM rita_history WHERE source LIKE 'world:machines/140%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.machines', 21, 2012, '2012', 'В 2012 году марсоход «Кьюриосити» совершил посадку на Марс как крупная роботизированная машина для исследования поверхности планеты.', 'obj:robot', 'world:machines/140 — NASA, материалы миссии Mars Science Laboratory'),
  ('dom:technology.machines', 22, 2013, '2013', 'В 2013 году Rethink Robotics представила робота Baxter, предназначенного для совместной работы с людьми на производстве.', 'obj:industrial_robot', 'world:machines/140 — Rethink Robotics, описание робота Baxter'),
  ('dom:technology.machines', 23, 2014, '2014', 'В 2014 году Amazon расширила применение мобильных складских роботов Kiva для перемещения стеллажей на складах.', 'obj:robot', 'world:machines/140 — Amazon, материалы о роботизации складов'),
  ('dom:technology.machines', 24, 2015, '2015', 'В 2015 году Universal Robots выпустила коллаборативного робота UR3 для лёгких сборочных и обслуживающих операций рядом с человеком.', 'obj:industrial_robot', 'world:machines/140 — Universal Robots, история робота UR3'),
  ('dom:technology.machines', 25, 2016, '2016', 'В 2016 году был опубликован технический стандарт ISO/TS 15066 с требованиями к безопасности коллаборативных роботизированных систем.', NULL, 'world:machines/140 — ISO, ISO/TS 15066:2016 «Robots and robotic devices»'),
  ('dom:technology.machines', 26, 2018, '2018', 'В 2018 году посадочный аппарат InSight доставил на Марс роботизированную станцию для изучения внутреннего строения планеты.', 'obj:robot', 'world:machines/140 — NASA, материалы миссии InSight'),
  ('dom:technology.machines', 27, 2020, '2020', 'В 2020 году NASA запустило марсоход «Персеверанс» с роботизированным манипулятором и приборами для исследования Марса.', 'obj:robot', 'world:machines/140 — NASA, материалы миссии Mars 2020'),
  ('dom:technology.machines', 28, 2021, '2021', 'В 2021 году марсоход «Персеверанс» совершил посадку на Марс и начал работу в кратере Езеро.', 'obj:robot', 'world:machines/140 — NASA, материалы о посадке Perseverance');
