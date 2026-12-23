-- Детали машин и механика, задача 4: история автоматизации и современных машин после 1958 года.
-- Шаги идут по времени, n = 13, 14, ...; метка строк — source = 'world:machines/90'.
-- Сведения: Encyclopaedia Britannica, статьи «Unimate», «Robot» и «3D printing»; NASA;
-- Computer History Museum; KUKA; RepRap; International Federation of Robotics.

DELETE FROM rita_history WHERE source LIKE 'world:machines/90%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.machines', 13, 1961, '1961', 'В 1961 году на заводе General Motors в США начал работать «Юнимейт», первый промышленный робот, применявшийся в производстве.', 'obj:industrial_robot', 'world:machines/90 — Encyclopaedia Britannica, статья «Unimate»'),
  ('dom:technology.machines', 14, 1968, '1968', 'В 1968 году появился первый программируемый логический контроллер, предназначенный для замены релейных систем управления промышленными машинами.', NULL, 'world:machines/90 — Computer History Museum, статья «Programmable Logic Controller»'),
  ('dom:technology.machines', 15, 1973, '1973', 'В 1973 году компания KUKA представила промышленного робота Famulus с электрическим приводом и шестью управляемыми осями.', 'obj:industrial_robot', 'world:machines/90 — KUKA, история робота Famulus'),
  ('dom:technology.machines', 16, 1984, '1984', 'В 1984 году Чак Халл разработал стереолитографию — способ послойного изготовления изделий отверждением жидкого полимера светом.', NULL, 'world:machines/90 — Encyclopaedia Britannica, статья «3D printing»'),
  ('dom:technology.machines', 17, 1997, '1997', 'В 1997 году марсоход «Соджорнер» начал работать на поверхности Марса и стал первым планетоходом, управляемым с Земли.', 'obj:robot', 'world:machines/90 — NASA, материалы о миссии Mars Pathfinder'),
  ('dom:technology.machines', 18, 2005, '2005', 'В 2005 году был запущен проект RepRap, направленный на создание самовоспроизводящегося трёхмерного принтера с открытой конструкцией.', NULL, 'world:machines/90 — RepRap, официальный сайт проекта'),
  ('dom:technology.machines', 19, 2008, '2008', 'В 2008 году компания Universal Robots выпустила первый промышленный коллаборативный робот, рассчитанный на работу рядом с человеком.', 'obj:robot', 'world:machines/90 — Universal Robots, история компании'),
  ('dom:technology.machines', 20, 2011, '2011', 'В 2011 году на промышленной ярмарке в Ганновере была представлена концепция «Индустрия 4.0», объединившая автоматизацию, датчики и цифровые системы производства.', NULL, 'world:machines/90 — Plattform Industrie 4.0, история Industrie 4.0');
