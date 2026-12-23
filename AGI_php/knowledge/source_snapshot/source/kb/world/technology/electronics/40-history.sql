-- Электроника: история области — от закона Ома до открытых учебных плат.
-- Метка строк — source = 'world:electronics/40'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия; Encyclopaedia Britannica; IEEE History Center.

DELETE FROM rita_history WHERE source LIKE 'world:electronics/40%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.electronics', 1, 1827, '1827', 'В 1827 году Георг Ом опубликовал математическое описание зависимости силы тока от напряжения и сопротивления цепи.', 'obj:ohm_law', 'world:electronics/40 — Большая российская энциклопедия, статья «Ом Георг»'),
  ('dom:technology.electronics', 2, 1845, '1845', 'В 1845 году Густав Кирхгоф сформулировал правила для расчёта токов и напряжений в разветвлённых электрических цепях.', 'obj:electrical_circuit', 'world:electronics/40 — Encyclopaedia Britannica, статья «Kirchhoff’s laws»'),
  ('dom:technology.electronics', 3, 1883, '1883', 'В 1883 году Томас Эдисон наблюдал термоэлектронную эмиссию, ставшую физической основой электронных ламп.', 'obj:electronics', 'world:electronics/40 — Encyclopaedia Britannica, статья «Edison effect»'),
  ('dom:technology.electronics', 4, 1895, '1895', 'В 1895 году Александр Попов продемонстрировал радиоприёмник для обнаружения электромагнитных волн.', 'obj:electronics', 'world:electronics/40 — Большая российская энциклопедия, статья «Попов Александр Степанович»'),
  ('dom:technology.electronics', 5, 1904, '1904', 'В 1904 году Джон Флеминг запатентовал электронную лампу с двумя электродами, ставшую первым практическим вакуумным диодом.', 'obj:diode', 'world:electronics/40 — Encyclopaedia Britannica, статья «John Ambrose Fleming»'),
  ('dom:technology.electronics', 6, 1927, '1927', 'В 1927 году Олег Лосев опубликовал наблюдения электролюминесценции в полупроводниковых кристаллах.', 'obj:led', 'world:electronics/40 — IEEE History Center, статья «Oleg Losev»'),
  ('dom:technology.electronics', 7, 1936, '1936', 'В 1936 году Пауль Эйслер разработал способ изготовления печатных проводников на изоляционной основе для радиоаппаратуры.', 'obj:printed_circuit_board', 'world:electronics/40 — IEEE History Center, статья «Printed Circuit Board»'),
  ('dom:technology.electronics', 8, 1947, '1947', 'В 1947 году Джон Бардин и Уолтер Браттейн создали первый работающий точечный транзистор в лаборатории Bell Telephone Laboratories.', 'obj:transistor', 'world:electronics/40 — Encyclopaedia Britannica, статья «transistor»'),
  ('dom:technology.electronics', 9, 1958, '1958', 'В 1958 году Джек Килби продемонстрировал первую работающую интегральную схему, объединившую несколько электронных элементов на одном кристалле.', 'obj:microchip', 'world:electronics/40 — Nobel Prize, «The Nobel Prize in Physics 2000»'),
  ('dom:technology.electronics', 10, 1962, '1962', 'В 1962 году Ник Холоньяк создал первый практически применимый видимый светодиод.', 'obj:led', 'world:electronics/40 — Encyclopaedia Britannica, статья «Nick Holonyak»'),
  ('dom:technology.electronics', 11, 1971, '1971', 'В 1971 году компания Intel выпустила микропроцессор 4004, в котором центральный процессор был выполнен на одной микросхеме.', 'obj:microchip', 'world:electronics/40 — Intel, «Intel 4004»'),
  ('dom:technology.electronics', 12, 1980, '1980-е годы', 'В 1980-е годы одноплатные микрокомпьютеры стали использоваться в обучении электронике и программированию.', 'obj:printed_circuit_board', 'world:electronics/40 — IEEE History Center, статья «Single-board computer»'),
  ('dom:technology.electronics', 13, 2005, '2005', 'В 2005 году появилась плата Arduino, сделавшая открытые учебные платы доступными для обучения электронике и программированию.', 'obj:printed_circuit_board', 'world:electronics/40 — Arduino, «Arduino History»');
