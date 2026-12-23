-- Детали машин и передачи, задача 4: история области — шаги от колеса с осью до вариатора. Шаги идут по времени,
-- n = 1, 2, … Метка строк — source = 'world:machines/40'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Encyclopaedia Britannica, статьи «Wheel», «Water wheel», «Clock», «Leonardo da Vinci», «Christiaan Huygens»,
-- «Gear», «Ball bearing», «Factory system», «Bicycle», «Steam turbine», «Charles Parsons», «Continuously variable transmission».

DELETE FROM rita_history WHERE source LIKE 'world:machines/40%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.machines', 1, -3500, 'около 3500 года до н. э.', 'Около 3500 года до н. э. в Месопотамии появились повозки с колёсами, насаженными на ось.', 'obj:wheel', 'world:machines/40 — Encyclopaedia Britannica, статья «Wheel»'),
  ('dom:technology.machines', 2, -25, 'I век до н. э.', 'В I веке до н. э. Витрувий описал водяную мельницу, в которой водяное колесо через зубчатую передачу вращало жёрнов.', 'obj:gear_transmission', 'world:machines/40 — Encyclopaedia Britannica, статья «Water wheel»'),
  ('dom:technology.machines', 3, 1300, 'около 1300 года', 'Около 1300 года в европейских городах появились первые механические часы с зубчатыми передачами и спусковым устройством.', 'obj:gear_transmission', 'world:machines/40 — Encyclopaedia Britannica, статья «Clock»'),
  ('dom:technology.machines', 4, 1500, 'около 1500 года', 'Около 1500 года Леонардо да Винчи зарисовал в записных книжках зубчатые колёса и передачи для своих машин.', 'obj:gear', 'world:machines/40 — Encyclopaedia Britannica, статья «Leonardo da Vinci»'),
  ('dom:technology.machines', 5, 1657, '1657', 'В 1657 году Христиан Гюйгенс построил маятниковые часы с точным спусковым механизмом.', NULL, 'world:machines/40 — Encyclopaedia Britannica, статья «Christiaan Huygens»'),
  ('dom:technology.machines', 6, 1750, 'XVIII век', 'В XVIII веке Леонард Эйлер предложил эвольвентный профиль зуба, при котором передаточное отношение остаётся постоянным.', 'obj:gear', 'world:machines/40 — Encyclopaedia Britannica, статья «Gear»'),
  ('dom:technology.machines', 7, 1794, '1794', 'В 1794 году уэльский изобретатель Филип Вон получил патент на шариковый подшипник для осей экипажей.', 'obj:ball_bearing', 'world:machines/40 — Encyclopaedia Britannica, статья «Ball bearing»'),
  ('dom:technology.machines', 8, 1830, '1830-е годы', 'В 1830-х годах на заводах Европы и Северной Америки ремни передавали вращение от паровой машины через общие трансмиссионные валы к станкам.', 'obj:belt_drive', 'world:machines/40 — Encyclopaedia Britannica, статья «Factory system»'),
  ('dom:technology.machines', 9, 1885, '1885', 'В 1885 году Джон Кемп Старли построил безопасный велосипед с цепной передачей на заднее колесо.', 'obj:chain_drive', 'world:machines/40 — Encyclopaedia Britannica, статья «Bicycle»'),
  ('dom:technology.machines', 10, 1907, '1907', 'В 1907 году Свен Вингквист изобрёл самоустанавливающийся шарикоподшипник, ставший основой фирмы SKF.', 'obj:rolling_bearing', 'world:machines/40 — Encyclopaedia Britannica, статья «Ball bearing»'),
  ('dom:technology.machines', 11, 1910, '1910', 'В 1910 году Чарлз Парсонс применил понижающий зубчатый редуктор в приводе гребного винта паровой турбины, чтобы согласовать её высокую частоту вращения с оборотами винта.', 'obj:reducer', 'world:machines/40 — Encyclopaedia Britannica, статья «Steam turbine»'),
  ('dom:technology.machines', 12, 1958, '1958', 'В 1958 году фирма DAF выпустила автомобиль с вариатором Variomatic — ремённой передачей, плавно меняющей передаточное отношение.', 'obj:belt_drive', 'world:machines/40 — Encyclopaedia Britannica, статья «Continuously variable transmission»');
