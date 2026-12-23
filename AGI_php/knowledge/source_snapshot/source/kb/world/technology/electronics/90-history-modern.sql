-- Электроника: история области после появления открытых учебных плат.
-- Метка строк — source = 'world:electronics/90'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Encyclopaedia Britannica; Intel; Raspberry Pi Foundation; Nobel Prize; USB Implementers Forum; Bluetooth SIG; GSMA.

DELETE FROM rita_history WHERE source LIKE 'world:electronics/90%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.electronics', 14, 2007, '2007', 'В 2007 году компания Apple представила первый iPhone, объединивший мобильную связь, вычисления и сенсорный экран в одном электронном устройстве.', 'obj:electronics', 'world:electronics/90 — Encyclopaedia Britannica, статья «iPhone»'),
  ('dom:technology.electronics', 15, 2010, '2010', 'В 2010 году компания Intel начала поставки первых серийных микропроцессоров, изготовленных по технологическому процессу 32 нанометра.', 'obj:microprocessor', 'world:electronics/90 — Intel, «Intel Begins Shipping First 32nm Processors»'),
  ('dom:technology.electronics', 16, 2012, '2012', 'В 2012 году начались поставки компьютера Raspberry Pi, созданного как недорогая плата для обучения программированию и электронике.', 'obj:printed_circuit_board', 'world:electronics/90 — Raspberry Pi Foundation, «The History of Raspberry Pi»'),
  ('dom:technology.electronics', 17, 2014, '2014', 'В 2014 году Нобелевскую премию по физике присудили за создание эффективных синих светодиодов, необходимых для белого светодиодного освещения.', 'obj:led', 'world:electronics/90 — Nobel Prize, «The Nobel Prize in Physics 2014»'),
  ('dom:technology.electronics', 18, 2014, '2014', 'В 2014 году Форум разработчиков USB опубликовал спецификацию USB Type-C с симметричным разъёмом для электронных устройств.', 'obj:connector', 'world:electronics/90 — USB Implementers Forum, «USB Type-C Specification»'),
  ('dom:technology.electronics', 19, 2016, '2016', 'В 2016 году организация Bluetooth SIG опубликовала спецификацию Bluetooth 5 с увеличенными дальностью связи и скоростью передачи данных.', 'obj:antenna', 'world:electronics/90 — Bluetooth SIG, «Bluetooth Core Specification Version 5.0»'),
  ('dom:technology.electronics', 20, 2019, '2019', 'В 2019 году в Южной Корее и США началось коммерческое предоставление услуг мобильной связи пятого поколения.', 'obj:antenna', 'world:electronics/90 — GSMA, «The Mobile Economy 2019»'),
  ('dom:technology.electronics', 21, 2022, '2022', 'В 2022 году Форум разработчиков USB объявил спецификацию USB4 Version 2.0 с пропускной способностью до 80 гигабит в секунду.', 'obj:connector', 'world:electronics/90 — USB Implementers Forum, «USB4 Version 2.0»');
