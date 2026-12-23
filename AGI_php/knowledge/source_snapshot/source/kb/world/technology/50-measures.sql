-- Техника: ориентировочные механические свойства материалов и история техники.
-- Метка строк: world:technology/50. Числа не заменяют данные конкретной партии материала.
DELETE FROM rita_concept WHERE source = 'world:technology/50';
DELETE FROM rita_relation WHERE source = 'world:technology/50';
DELETE FROM rita_essence WHERE source = 'world:technology/50';
DELETE FROM rita_domain_member WHERE source = 'world:technology/50';
DELETE FROM rita_history WHERE source LIKE 'world:technology/50%';
DELETE FROM rita_measure WHERE source LIKE 'world:technology/50%';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:corrosion', 'object', 'коррозия', '', '', 'f', 'kb', 'world:technology/50', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:corrosion', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:technology/50', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:corrosion', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'коррозия — разрушение материала вследствие химического или электрохимического взаимодействия с окружающей средой', 'world:technology/50'),
  ('obj:corrosion', 2, 'fact', 'fact', '', 'Ржавление железа во влажном воздухе — пример коррозии.', 'world:technology/50');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology', 'obj:aluminium', 'world:technology/50'),
  ('dom:technology', 'obj:copper', 'world:technology/50'),
  ('dom:technology', 'obj:wood', 'world:technology/50'),
  ('dom:technology', 'obj:corrosion', 'world:technology/50');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:steel', 'tensile_strength', 'предел прочности при растяжении', 400, 1, 'МПа', 'ориентировочно, низкоуглеродистая конструкционная сталь, комнатная температура', 'kb', 'world:technology/50 — ASM Handbook, том 1, Properties and Selection: Irons, Steels, and High-Performance Alloys'),
  ('obj:steel', 'yield_strength', 'предел текучести', 250, 1, 'МПа', 'ориентировочно, низкоуглеродистая конструкционная сталь, комнатная температура', 'kb', 'world:technology/50 — ASM Handbook, том 1, Properties and Selection: Irons, Steels, and High-Performance Alloys'),
  ('obj:steel', 'elastic_modulus', 'модуль упругости', 200, 1, 'ГПа', 'ориентировочно, комнатная температура', 'kb', 'world:technology/50 — ASM Handbook, том 1, Properties and Selection: Irons, Steels, and High-Performance Alloys'),
  ('obj:steel', 'hardness_brinell', 'твёрдость по Бринеллю', 120, 1, 'HB', 'ориентировочно, низкоуглеродистая сталь, зависит от состава и состояния', 'kb', 'world:technology/50 — ASM Handbook, том 1, Properties and Selection: Irons, Steels, and High-Performance Alloys'),
  ('obj:cast_iron', 'tensile_strength', 'предел прочности при растяжении', 200, 1, 'МПа', 'ориентировочно, серый чугун, комнатная температура', 'kb', 'world:technology/50 — ASM Handbook, том 1, Properties and Selection: Irons, Steels, and High-Performance Alloys'),
  ('obj:cast_iron', 'elastic_modulus', 'модуль упругости', 120, 1, 'ГПа', 'ориентировочно, серый чугун, зависит от структуры и нагрузки', 'kb', 'world:technology/50 — ASM Handbook, том 1, Properties and Selection: Irons, Steels, and High-Performance Alloys'),
  ('obj:aluminium', 'tensile_strength', 'предел прочности при растяжении', 90, 1, 'МПа', 'ориентировочно, технически чистый алюминий в отожжённом состоянии', 'kb', 'world:technology/50 — ASM Handbook, том 2, Properties and Selection: Nonferrous Alloys and Special-Purpose Materials'),
  ('obj:aluminium', 'elastic_modulus', 'модуль упругости', 70, 1, 'ГПа', 'ориентировочно, комнатная температура', 'kb', 'world:technology/50 — ASM Handbook, том 2, Properties and Selection: Nonferrous Alloys and Special-Purpose Materials'),
  ('obj:copper', 'tensile_strength', 'предел прочности при растяжении', 220, 1, 'МПа', 'ориентировочно, отожжённая медь, комнатная температура', 'kb', 'world:technology/50 — ASM Handbook, том 2, Properties and Selection: Nonferrous Alloys and Special-Purpose Materials'),
  ('obj:copper', 'elastic_modulus', 'модуль упругости', 110, 1, 'ГПа', 'ориентировочно, отожжённая медь, комнатная температура', 'kb', 'world:technology/50 — ASM Handbook, том 2, Properties and Selection: Nonferrous Alloys and Special-Purpose Materials'),
  ('obj:wood', 'tensile_strength_pine', 'предел прочности при растяжении', 80, 1, 'МПа', 'ориентировочно, древесина сосны, вдоль волокон, влажность около 12 процентов', 'kb', 'world:technology/50 — USDA Forest Products Laboratory, Wood Handbook, глава 5: Mechanical Properties of Wood'),
  ('obj:wood', 'elastic_modulus_pine', 'модуль упругости', 10, 1, 'ГПа', 'ориентировочно, древесина сосны, вдоль волокон, влажность около 12 процентов', 'kb', 'world:technology/50 — USDA Forest Products Laboratory, Wood Handbook, глава 5: Mechanical Properties of Wood'),
  ('obj:wood', 'compressive_strength_pine', 'предел прочности при сжатии', 40, 1, 'МПа', 'ориентировочно, древесина сосны, вдоль волокон, влажность около 12 процентов', 'kb', 'world:technology/50 — USDA Forest Products Laboratory, Wood Handbook, глава 5: Mechanical Properties of Wood');

-- Отрицательные номера не перезаписывают историю задачи 20; общей истории нужна перенумерация.
REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology', 1, -2600000, 'около 2,6 млн лет назад', 'Около двух миллионов шестисот тысяч лет назад древние представители рода человек изготовляли каменные орудия.', 'obj:tool', 'world:technology/50 — Encyclopaedia Britannica, статья «Stone Age»'),
  ('dom:technology', 2, -3000, 'III тысячелетие до н. э.', 'В третьем тысячелетии до нашей эры на Ближнем Востоке применяли оловянную бронзу.', NULL, 'world:technology/50 — Encyclopaedia Britannica, статья «Bronze Age»'),
  ('dom:technology', 3, -1000, 'I тысячелетие до н. э.', 'В первом тысячелетии до нашей эры железные орудия получили широкое распространение в ряде областей Евразии.', 'obj:iron', 'world:technology/50 — Encyclopaedia Britannica, статья «Iron Age»'),
  ('dom:technology', 4, -100, 'I век до н. э.', 'В первом веке до нашей эры Витрувий описал водяную мельницу с водяным колесом.', NULL, 'world:technology/50 — Encyclopaedia Britannica, статья «Waterwheel»'),
  ('dom:technology', 5, 1300, 'около 1300 года', 'Около 1300 года в Европе появились механические часы с гиревым приводом.', NULL, 'world:technology/50 — Encyclopaedia Britannica, статья «Clock»'),
  ('dom:technology', 7, 1769, '1769', 'В 1769 году Джеймс Уатт получил патент на паровую машину с отдельным конденсатором.', NULL, 'world:technology/50 — Encyclopaedia Britannica, статья «James Watt»'),
  ('dom:technology', 8, 1797, 'около 1797 года', 'Около 1797 года Генри Модсли построил токарный станок с механическим суппортом для нарезания резьбы.', 'obj:lathe', 'world:technology/50 — Encyclopaedia Britannica, статья «Henry Maudslay»'),
  ('dom:technology', 11, 1913, '1913', 'В 1913 году на заводе Генри Форда ввели подвижную сборочную линию для автомобиля «Модель Т».', 'obj:factory', 'world:technology/50 — Encyclopaedia Britannica, статья «Henry Ford»'),
  ('dom:technology', 12, 1952, '1952', 'В 1952 году в Массачусетском технологическом институте продемонстрировали фрезерный станок с числовым программным управлением.', 'obj:machine_tool', 'world:technology/50 — MIT News, статья «The history of numerical control»'),
  ('dom:technology', 13, 1984, '1984', 'В 1984 году Чак Халл разработал стереолитографию для послойного изготовления изделий из фотополимера.', NULL, 'world:technology/50 — Encyclopaedia Britannica, статья «3D printing»');
