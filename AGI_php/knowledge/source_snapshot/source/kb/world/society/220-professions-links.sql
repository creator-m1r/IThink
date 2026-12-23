-- Профессии: связи и факты области — профессии науки и искусства, общие признаки профессии и члены области.
-- Метка строк — source = 'world:society/220'. Номера 110–150 в папке заняты дорожкой «Семья и праздники»,
-- 210 — первой задачей дорожки «Профессии», поэтому вторая задача пишет в 220 (диапазон профессий 210–250).
-- Понятия уже заведены в 210-professions.sql и в ветвях-владельцах (профессия, музыкант, писатель, портной,
-- повар, пилот, программист) — здесь только новые связи, факты, членство и одно новое понятие — переводчик.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия (статьи «Профессия», «Перевод», «Портной», «Повар», «Программист»,
-- «Учёный», «Архитектура», «Ветеринария», «Пожарная охрана»); толковые словари русского языка;
-- обществознание, 6–8 класс. Нейтрально: без политики, оценок государств и религий (Rita/docs/23-SAFETY.md).

DELETE FROM rita_concept WHERE source = 'world:society/220';
DELETE FROM rita_relation WHERE source = 'world:society/220';
DELETE FROM rita_essence WHERE source = 'world:society/220';
DELETE FROM rita_domain_member WHERE source = 'world:society/220';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:translator', 'object', 'переводчик', '', '', 'm', 'kb', 'world:society/220', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  -- Профессия требует знаний и умений: это её составные части.
  ('obj:profession', 'has_part', 'obj:knowledge', NULL, 1, 'kb', 'world:society/220', 'kb'),
  ('obj:profession', 'has_part', 'obj:skill', NULL, 2, 'kb', 'world:society/220', 'kb'),
  ('obj:translator', 'is_a', 'obj:specialist', NULL, 1, 'kb', 'world:society/220', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:profession', 2, 'fact', 'fact', '', 'Профессией называют род занятий, который требует специальной подготовки.', 'world:society/220'),
  ('obj:profession', 3, 'fact', 'fact', '', 'Люди одной профессии объединены общими знаниями и умениями.', 'world:society/220'),
  ('obj:translator', 1, 'essential', 'is_a', 'obj:specialist', 'переводчик — специалист, который передаёт текст или речь с одного языка на другой', 'world:society/220'),
  ('obj:translator', 2, 'fact', 'fact', '', 'Переводчик должен хорошо знать оба языка и передавать смысл, а не переводить слово в слово.', 'world:society/220'),
  ('obj:translator', 3, 'fact', 'fact', '', 'Перевод бывает письменным и устным: письменный делают с текстом, а устный — на слух.', 'world:society/220'),
  ('obj:artist', 3, 'fact', 'fact', '', 'Художник учится передавать на плоскости форму, свет и цвет.', 'world:society/220'),
  ('obj:scientist', 3, 'fact', 'fact', '', 'Учёные работают в университетах, институтах и лабораториях.', 'world:society/220'),
  ('obj:musician', 4, 'fact', 'fact', '', 'Музыкант может играть один, в ансамбле или в оркестре.', 'world:society/220'),
  ('obj:writer', 3, 'fact', 'fact', '', 'Писатель работает с редактором и издателем, чтобы книга вышла в свет.', 'world:society/220'),
  ('obj:librarian', 3, 'fact', 'fact', '', 'Библиотекарь ведёт каталог и помогает читателям подобрать книги по теме.', 'world:society/220'),
  ('obj:salesperson', 3, 'fact', 'fact', '', 'Продавец должен знать свойства товара, принимать оплату и оформлять покупку.', 'world:society/220'),
  ('obj:tailor', 2, 'fact', 'fact', '', 'Портной снимает мерки, строит выкройку, кроит ткань и сшивает детали.', 'world:society/220'),
  ('obj:tailor', 3, 'fact', 'fact', '', 'Портной подгоняет одежду по фигуре заказчика.', 'world:society/220'),
  ('obj:cook', 2, 'fact', 'fact', '', 'Повар знает приёмы обработки продуктов: варку, жарку, тушение и запекание.', 'world:society/220'),
  ('obj:cook', 3, 'fact', 'fact', '', 'Повар соблюдает правила хранения продуктов и чистоты на кухне.', 'world:society/220'),
  ('obj:programmer', 2, 'fact', 'fact', '', 'Программист записывает алгоритм на языке программирования, чтобы его выполнил компьютер.', 'world:society/220'),
  ('obj:programmer', 3, 'fact', 'fact', '', 'Программист проверяет программу на ошибки и исправляет их.', 'world:society/220'),
  ('obj:pilot', 3, 'fact', 'fact', '', 'Перед полётом пилот проверяет самолёт, изучает маршрут и погоду.', 'world:society/220'),
  ('obj:architect', 3, 'fact', 'fact', '', 'Архитектор учитывает назначение здания, прочность конструкции и удобство для людей.', 'world:society/220'),
  ('obj:veterinarian', 3, 'fact', 'fact', '', 'Ветеринар делает прививки и объясняет владельцам, как ухаживать за животным.', 'world:society/220'),
  ('obj:firefighter', 3, 'fact', 'fact', '', 'Пожарные не только тушат огонь, но и помогают при наводнениях и авариях.', 'world:society/220'),
  ('obj:baker', 3, 'fact', 'fact', '', 'Пекарь работает с мукой, водой, солью, дрожжами или закваской.', 'world:society/220'),
  ('obj:welder', 3, 'fact', 'fact', '', 'Сварщик работает в защитной маске и спецодежде, чтобы не пострадать от искр и излучения.', 'world:society/220'),
  ('obj:turner', 3, 'fact', 'fact', '', 'Токарь проверяет размеры готовой детали измерительным инструментом.', 'world:society/220'),
  ('obj:design_engineer', 3, 'fact', 'fact', '', 'Конструктор начинает с технического задания и эскиза, затем готовит чертежи и расчёты.', 'world:society/220'),
  ('obj:mariner', 3, 'fact', 'fact', '', 'Моряки обслуживают судно, следят за порядком и безопасностью на борту.', 'world:society/220'),
  ('obj:farmer', 3, 'fact', 'fact', '', 'Фермер использует машины и орудия для обработки земли.', 'world:society/220'),
  ('obj:police_officer', 3, 'fact', 'fact', '', 'Полицейский принимает заявления о происшествиях и помогает людям.', 'world:society/220');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:society', 'obj:translator', 'world:society/220'),
  ('dom:society', 'obj:doctor', 'world:society/220'),
  ('dom:society', 'obj:teacher', 'world:society/220'),
  ('dom:society', 'obj:engineer', 'world:society/220'),
  ('dom:society', 'obj:builder', 'world:society/220'),
  ('dom:society', 'obj:driver', 'world:society/220'),
  ('dom:society', 'obj:nurse', 'world:society/220'),
  ('dom:society', 'obj:captain', 'world:society/220'),
  ('dom:society', 'obj:sailor', 'world:society/220'),
  ('dom:society', 'obj:actor', 'world:society/220'),
  ('dom:society', 'obj:coach', 'world:society/220'),
  ('dom:society', 'obj:astronaut', 'world:society/220'),
  ('dom:society', 'obj:blacksmith', 'world:society/220'),
  ('dom:society', 'obj:cloth_cutter', 'world:society/220'),
  ('dom:society', 'obj:sports_judge', 'world:society/220');
