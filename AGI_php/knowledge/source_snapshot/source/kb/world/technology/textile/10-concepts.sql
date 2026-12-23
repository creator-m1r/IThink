-- Текстиль и одежда: понятия производства волокнистых материалов, операций и фурнитуры.
-- Метка строк — source = 'world:textile/10'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники сведений: Большая российская энциклопедия, статьи «Текстильная промышленность», «Прядение»,
-- «Ткачество», «Трикотаж», «Шёлк», «Лён», «Джинсовая ткань»; учебник «Технология текстильных материалов».

DELETE FROM rita_concept WHERE source = 'world:textile/10';
DELETE FROM rita_relation WHERE source = 'world:textile/10';
DELETE FROM rita_essence WHERE source = 'world:textile/10';
DELETE FROM rita_domain_member WHERE source = 'world:textile/10';

-- Явная форма устраняет омонимичное чтение «качества» как окончания слова «ткачество».
REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('качество', 'gen_sg', 'качества', 'родительный падеж единственного числа');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:textile_industry', 'object', 'промышленность', 'текстильный', '', 'f', 'kb', 'world:textile/10', 'kb', NULL),
  ('obj:textile_thread', 'object', 'нить', 'текстильный', '', 'f', 'kb', 'world:textile/10', 'kb', NULL),
  ('obj:yarn', 'object', 'пряжа', '', '', 'f', 'kb', 'world:textile/10', 'kb', NULL),
  ('obj:spinning', 'object', 'прядение', '', '', 'n', 'kb', 'world:textile/10', 'kb', NULL),
  ('obj:weaving', 'object', 'ткачество', '', '', 'n', 'kb', 'world:textile/10', 'kb', NULL),
  ('obj:loom', 'object', 'станок', 'ткацкий', '', 'm', 'kb', 'world:textile/10', 'kb', NULL),
  ('obj:knitting', 'object', 'вязание', '', '', 'n', 'kb', 'world:textile/10', 'kb', NULL),
  ('obj:sewing', 'object', 'шитьё', '', '', 'n', 'kb', 'world:textile/10', 'kb', NULL),
  ('obj:sewing_machine', 'object', 'машина', 'швейный', '', 'f', 'kb', 'world:textile/10', 'kb', NULL),
  ('obj:linen', 'object', 'лён', '', '', 'm', 'kb', 'world:textile/10', 'kb', NULL),
  ('obj:silk', 'object', 'шёлк', '', '', 'm', 'kb', 'world:textile/10', 'kb', NULL),
  ('obj:synthetic_fabric', 'object', 'ткань', 'синтетический', '', 'f', 'kb', 'world:textile/10', 'kb', NULL),
  ('obj:denim', 'object', 'ткань', 'джинсовый', '', 'f', 'kb', 'world:textile/10', 'kb', NULL),
  ('obj:knitwear', 'object', 'трикотаж', '', '', 'm', 'kb', 'world:textile/10', 'kb', NULL),
  ('obj:pattern', 'object', 'выкройка', '', '', 'f', 'kb', 'world:textile/10', 'kb', NULL),
  ('obj:seam', 'object', 'шов', 'швейный', '', 'm', 'kb', 'world:textile/10', 'kb', NULL),
  ('obj:button', 'object', 'пуговица', '', '', 'f', 'kb', 'world:textile/10', 'kb', NULL),
  ('obj:zipper', 'object', 'застёжка', 'молния', '', 'f', 'kb', 'world:textile/10', 'kb', NULL),
  ('obj:fabric_dyeing', 'object', 'окраска', '', 'ткань:gen_sg', 'f', 'kb', 'world:textile/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:textile_industry', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/10', 'kb'),
  ('obj:textile_thread', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:textile/10', 'kb'),
  ('obj:yarn', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:textile/10', 'kb'),
  ('obj:spinning', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/10', 'kb'),
  ('obj:weaving', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/10', 'kb'),
  ('obj:loom', 'is_a', 'obj:machine', NULL, 1, 'kb', 'world:textile/10', 'kb'),
  ('obj:knitting', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/10', 'kb'),
  ('obj:sewing', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/10', 'kb'),
  ('obj:sewing_machine', 'is_a', 'obj:machine', NULL, 1, 'kb', 'world:textile/10', 'kb'),
  ('obj:linen', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:textile/10', 'kb'),
  ('obj:silk', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:textile/10', 'kb'),
  ('obj:synthetic_fabric', 'is_a', 'obj:fabric', NULL, 1, 'kb', 'world:textile/10', 'kb'),
  ('obj:denim', 'is_a', 'obj:fabric', NULL, 1, 'kb', 'world:textile/10', 'kb'),
  ('obj:knitwear', 'is_a', 'obj:fabric', NULL, 1, 'kb', 'world:textile/10', 'kb'),
  ('obj:pattern', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:textile/10', 'kb'),
  ('obj:seam', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:textile/10', 'kb'),
  ('obj:button', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:textile/10', 'kb'),
  ('obj:zipper', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:textile/10', 'kb'),
  ('obj:fabric_dyeing', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/10', 'kb'),
  ('obj:textile_industry', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/10', 'kb'),
  ('obj:spinning', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/10', 'kb'),
  ('obj:weaving', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/10', 'kb'),
  ('obj:knitting', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/10', 'kb'),
  ('obj:sewing', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/10', 'kb'),
  ('obj:fabric_dyeing', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/10', 'kb'),
  ('obj:loom', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/10', 'kb'),
  ('obj:sewing_machine', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/10', 'kb'),
  ('obj:textile_thread', 'made_from', 'obj:linen', NULL, 1, 'kb', 'world:textile/10', 'kb'),
  ('obj:yarn', 'made_from', 'obj:textile_thread', NULL, 1, 'kb', 'world:textile/10', 'kb'),
  ('obj:synthetic_fabric', 'made_from', 'obj:yarn', NULL, 1, 'kb', 'world:textile/10', 'kb'),
  ('obj:denim', 'made_from', 'obj:yarn', NULL, 1, 'kb', 'world:textile/10', 'kb'),
  ('obj:knitwear', 'made_from', 'obj:yarn', NULL, 1, 'kb', 'world:textile/10', 'kb'),
  ('obj:seam', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:textile/10', 'kb'),
  ('obj:button', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:textile/10', 'kb'),
  ('obj:zipper', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:textile/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:textile_industry', 1, 'essential', 'is_a', 'obj:activity', 'текстильная промышленность — отрасль промышленности, которая производит волокна, нити, ткани и текстильные изделия', 'world:textile/10'),
  ('obj:textile_thread', 1, 'essential', 'is_a', 'obj:material', 'текстильная нить — тонкое гибкое изделие из волокон, предназначенное для ткачества, шитья или других текстильных операций', 'world:textile/10'),
  ('obj:yarn', 1, 'essential', 'is_a', 'obj:material', 'пряжа — текстильный материал из соединённых и скрученных волокон, предназначенный для изготовления нитей, тканей и трикотажа', 'world:textile/10'),
  ('obj:spinning', 1, 'essential', 'is_a', 'obj:activity', 'прядение — процесс превращения волокон в пряжу или нить путём вытягивания и скручивания', 'world:textile/10'),
  ('obj:weaving', 1, 'essential', 'is_a', 'obj:activity', 'ткачество — изготовление ткани переплетением продольных и поперечных нитей', 'world:textile/10'),
  ('obj:loom', 1, 'essential', 'is_a', 'obj:machine', 'ткацкий станок — машина для образования ткани переплетением нитей основы и утка', 'world:textile/10'),
  ('obj:knitting', 1, 'essential', 'is_a', 'obj:activity', 'вязание — изготовление полотна из петель одной или нескольких нитей', 'world:textile/10'),
  ('obj:sewing', 1, 'essential', 'is_a', 'obj:activity', 'шитьё — соединение деталей материала нитками с помощью иглы или швейной машины', 'world:textile/10'),
  ('obj:sewing_machine', 1, 'essential', 'is_a', 'obj:machine', 'швейная машина — машина для образования строчки и соединения деталей изделия нитками', 'world:textile/10'),
  ('obj:linen', 1, 'essential', 'is_a', 'obj:material', 'лён — волокнистое растение и материал из его волокон, используемый для производства пряжи и тканей', 'world:textile/10'),
  ('obj:silk', 1, 'essential', 'is_a', 'obj:material', 'шёлк — текстильное волокно и материал, получаемый главным образом из коконов тутового шелкопряда', 'world:textile/10'),
  ('obj:synthetic_fabric', 1, 'essential', 'is_a', 'obj:fabric', 'синтетическая ткань — ткань из волокон, полученных химическим синтезом', 'world:textile/10'),
  ('obj:denim', 1, 'essential', 'is_a', 'obj:fabric', 'джинсовая ткань — плотная хлопчатобумажная ткань саржевого переплетения, обычно окрашенная в синий цвет', 'world:textile/10'),
  ('obj:knitwear', 1, 'essential', 'is_a', 'obj:fabric', 'трикотаж — текстильное полотно или изделие, образованное петлями одной или нескольких нитей', 'world:textile/10'),
  ('obj:pattern', 1, 'essential', 'is_a', 'obj:notion', 'выкройка — образец деталей изделия, по которому размечают и вырезают материал', 'world:textile/10'),
  ('obj:seam', 1, 'essential', 'is_a', 'obj:part', 'швейный шов — место соединения деталей изделия строчкой или ручными стежками', 'world:textile/10'),
  ('obj:button', 1, 'essential', 'is_a', 'obj:part', 'пуговица — небольшая деталь одежды с отверстиями или ножкой для застёгивания и отделки', 'world:textile/10'),
  ('obj:zipper', 1, 'essential', 'is_a', 'obj:part', 'молния застёжка — застёжка с двумя рядами зубьев или спиральных элементов, соединяемых бегунком', 'world:textile/10'),
  ('obj:fabric_dyeing', 1, 'essential', 'is_a', 'obj:activity', 'окраска ткани — обработка ткани красителем для получения заданного цвета', 'world:textile/10'),
  ('obj:textile_industry', 2, 'fact', 'fact', '', 'Текстильная промышленность включает прядение, ткачество, трикотажное производство и отделку материалов.', 'world:textile/10'),
  ('obj:textile_thread', 2, 'fact', 'fact', '', 'Текстильные нити бывают из натуральных и химических волокон.', 'world:textile/10'),
  ('obj:weaving', 2, 'fact', 'fact', '', 'При ткачестве нити основы располагают вдоль полотна, а нити утка проводят поперёк.', 'world:textile/10'),
  ('obj:linen', 2, 'fact', 'fact', '', 'Льняное волокно получают из стеблей льна.', 'world:textile/10'),
  ('obj:silk', 2, 'fact', 'fact', '', 'Шёлковую нить получают разматыванием волокна из кокона шелкопряда.', 'world:textile/10'),
  ('obj:denim', 2, 'fact', 'fact', '', 'Джинсовую ткань обычно ткут саржевым переплетением с заметным диагональным рубчиком.', 'world:textile/10'),
  ('obj:knitwear', 2, 'fact', 'fact', '', 'Трикотажное полотно образуется не переплетением двух систем нитей, а соединением петель.', 'world:textile/10');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.textile', 'obj:textile_industry', 'world:textile/10'),
  ('dom:technology.textile', 'obj:textile_thread', 'world:textile/10'),
  ('dom:technology.textile', 'obj:yarn', 'world:textile/10'),
  ('dom:technology.textile', 'obj:spinning', 'world:textile/10'),
  ('dom:technology.textile', 'obj:weaving', 'world:textile/10'),
  ('dom:technology.textile', 'obj:loom', 'world:textile/10'),
  ('dom:technology.textile', 'obj:knitting', 'world:textile/10'),
  ('dom:technology.textile', 'obj:sewing', 'world:textile/10'),
  ('dom:technology.textile', 'obj:sewing_machine', 'world:textile/10'),
  ('dom:technology.textile', 'obj:linen', 'world:textile/10'),
  ('dom:technology.textile', 'obj:silk', 'world:textile/10'),
  ('dom:technology.textile', 'obj:synthetic_fabric', 'world:textile/10'),
  ('dom:technology.textile', 'obj:denim', 'world:textile/10'),
  ('dom:technology.textile', 'obj:knitwear', 'world:textile/10'),
  ('dom:technology.textile', 'obj:pattern', 'world:textile/10'),
  ('dom:technology.textile', 'obj:seam', 'world:textile/10'),
  ('dom:technology.textile', 'obj:button', 'world:textile/10'),
  ('dom:technology.textile', 'obj:zipper', 'world:textile/10'),
  ('dom:technology.textile', 'obj:fabric_dyeing', 'world:textile/10');
