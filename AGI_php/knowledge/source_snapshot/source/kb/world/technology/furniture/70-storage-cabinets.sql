-- Мебель: кухня и шкафы, задача 2 — шкафы и хранение. Понятия шкафов и открытой мебели для хранения
-- (антресоль, обувница, стеллаж, комод, сервант, буфет, витрина, тумба, книжный, платяной, бельевой, посудный и
-- угловой шкаф, картотека, секретер), их части, материалы и назначение.
-- Столы, стулья, кухонный гарнитур и его части созданы в файлах 10 и 60 и здесь только используются связями.
-- Метка строк — source = 'world:furniture/70'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники сведений: Большая российская энциклопедия, статья «Мебель»; толковый словарь русского языка;
-- справочник конструктора мебели.

DELETE FROM rita_concept WHERE source = 'world:furniture/70';
DELETE FROM rita_relation WHERE source = 'world:furniture/70';
DELETE FROM rita_essence WHERE source = 'world:furniture/70';
DELETE FROM rita_domain_member WHERE source = 'world:furniture/70';
DELETE FROM rita_lemma_cand WHERE source = 'world:furniture/70';

-- «Обувница» есть в словаре изделий инженерной ветви только как форма без полной парадигмы, а в большом словаре
-- её нет. Заводим лемму по образцу «витрина» и «гардеробная», чтобы работали все падежи.
REPLACE INTO rita_lemma_cand (lemma, pos, paradigm, gender, anim, status, source, rev) VALUES
  ('обувница', 'NOUN', 'noun_f', 'f', 0, 'confirmed', 'world:furniture/70', 'kb');

-- Форма «угловой» — просторечная; верная форма — «угловой» с безударным окончанием -ой.
REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('угловой', 'nom_sg_m', 'угловой', 'верная форма — с безударным окончанием -ой: угловой шкаф, а не угловой'),
  ('угловой', 'acc_sg_m', 'угловой', 'винительный неодушевлённого совпадает с именительным');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:mezzanine', 'object', 'антресоль', '', '', 'f', 'kb', 'world:furniture/70', 'kb', NULL),
  ('obj:shoe_cabinet', 'object', 'обувница', '', '', 'f', 'kb', 'world:furniture/70', 'kb', NULL),
  ('obj:shelving', 'object', 'стеллаж', '', '', 'm', 'kb', 'world:furniture/70', 'kb', NULL),
  ('obj:chest_of_drawers', 'object', 'комод', '', '', 'm', 'kb', 'world:furniture/70', 'kb', NULL),
  ('obj:sideboard', 'object', 'сервант', '', '', 'm', 'kb', 'world:furniture/70', 'kb', NULL),
  ('obj:buffet', 'object', 'буфет', '', '', 'm', 'kb', 'world:furniture/70', 'kb', NULL),
  ('obj:display_cabinet', 'object', 'витрина', '', '', 'f', 'kb', 'world:furniture/70', 'kb', NULL),
  ('obj:pedestal_cabinet', 'object', 'тумба', '', '', 'f', 'kb', 'world:furniture/70', 'kb', NULL),
  ('obj:bookcase', 'object', 'шкаф', 'книжный', '', 'm', 'kb', 'world:furniture/70', 'kb', NULL),
  ('obj:clothes_cabinet', 'object', 'шкаф', 'платяной', '', 'm', 'kb', 'world:furniture/70', 'kb', NULL),
  ('obj:linen_cabinet', 'object', 'шкаф', 'бельевой', '', 'm', 'kb', 'world:furniture/70', 'kb', NULL),
  ('obj:dish_cabinet', 'object', 'шкаф', 'посудный', '', 'm', 'kb', 'world:furniture/70', 'kb', NULL),
  ('obj:corner_cabinet', 'object', 'шкаф', 'угловой', '', 'm', 'kb', 'world:furniture/70', 'kb', NULL),
  ('obj:file_cabinet', 'object', 'картотека', '', '', 'f', 'kb', 'world:furniture/70', 'kb', NULL),
  ('obj:secretary', 'object', 'секретер', '', '', 'm', 'kb', 'world:furniture/70', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:mezzanine', 'is_a', 'obj:cabinet_furniture', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:shoe_cabinet', 'is_a', 'obj:cabinet_furniture', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:shelving', 'is_a', 'obj:cabinet_furniture', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:chest_of_drawers', 'is_a', 'obj:cabinet_furniture', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:sideboard', 'is_a', 'obj:cabinet_furniture', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:buffet', 'is_a', 'obj:cabinet_furniture', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:display_cabinet', 'is_a', 'obj:cabinet_furniture', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:pedestal_cabinet', 'is_a', 'obj:cabinet_furniture', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:bookcase', 'is_a', 'obj:cabinet_furniture', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:clothes_cabinet', 'is_a', 'obj:wardrobe', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:linen_cabinet', 'is_a', 'obj:cabinet_furniture', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:dish_cabinet', 'is_a', 'obj:cabinet_furniture', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:corner_cabinet', 'is_a', 'obj:cabinet_furniture', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:file_cabinet', 'is_a', 'obj:cabinet_furniture', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:secretary', 'is_a', 'obj:cabinet_furniture', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:mezzanine', 'has_part', 'obj:shelf', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:mezzanine', 'has_part', 'obj:door', NULL, 2, 'kb', 'world:furniture/70', 'kb'),
  ('obj:mezzanine', 'has_part', 'obj:furniture_handle', NULL, 3, 'kb', 'world:furniture/70', 'kb'),
  ('obj:shoe_cabinet', 'has_part', 'obj:shelf', 3, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:shoe_cabinet', 'has_part', 'obj:door', NULL, 2, 'kb', 'world:furniture/70', 'kb'),
  ('obj:shelving', 'has_part', 'obj:shelf', 4, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:shelving', 'has_part', 'obj:support', NULL, 2, 'kb', 'world:furniture/70', 'kb'),
  ('obj:chest_of_drawers', 'has_part', 'obj:drawer', 4, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:chest_of_drawers', 'has_part', 'obj:drawer_slide', 4, 2, 'kb', 'world:furniture/70', 'kb'),
  ('obj:chest_of_drawers', 'has_part', 'obj:furniture_handle', 4, 3, 'kb', 'world:furniture/70', 'kb'),
  ('obj:sideboard', 'has_part', 'obj:shelf', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:sideboard', 'has_part', 'obj:drawer', NULL, 2, 'kb', 'world:furniture/70', 'kb'),
  ('obj:sideboard', 'has_part', 'obj:door', NULL, 3, 'kb', 'world:furniture/70', 'kb'),
  ('obj:sideboard', 'has_part', 'obj:furniture_handle', NULL, 4, 'kb', 'world:furniture/70', 'kb'),
  ('obj:buffet', 'has_part', 'obj:shelf', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:buffet', 'has_part', 'obj:door', NULL, 2, 'kb', 'world:furniture/70', 'kb'),
  ('obj:buffet', 'has_part', 'obj:furniture_handle', NULL, 3, 'kb', 'world:furniture/70', 'kb'),
  ('obj:display_cabinet', 'has_part', 'obj:shelf', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:display_cabinet', 'has_part', 'obj:door', NULL, 2, 'kb', 'world:furniture/70', 'kb'),
  ('obj:pedestal_cabinet', 'has_part', 'obj:shelf', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:pedestal_cabinet', 'has_part', 'obj:door', NULL, 2, 'kb', 'world:furniture/70', 'kb'),
  ('obj:pedestal_cabinet', 'has_part', 'obj:drawer', NULL, 3, 'kb', 'world:furniture/70', 'kb'),
  ('obj:bookcase', 'has_part', 'obj:shelf', 5, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:bookcase', 'has_part', 'obj:door', 2, 2, 'kb', 'world:furniture/70', 'kb'),
  ('obj:clothes_cabinet', 'has_part', 'obj:clothes_rod', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:clothes_cabinet', 'has_part', 'obj:shelf', NULL, 2, 'kb', 'world:furniture/70', 'kb'),
  ('obj:clothes_cabinet', 'has_part', 'obj:door', 2, 3, 'kb', 'world:furniture/70', 'kb'),
  ('obj:clothes_cabinet', 'has_part', 'obj:furniture_handle', NULL, 4, 'kb', 'world:furniture/70', 'kb'),
  ('obj:linen_cabinet', 'has_part', 'obj:shelf', 3, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:linen_cabinet', 'has_part', 'obj:drawer', 2, 2, 'kb', 'world:furniture/70', 'kb'),
  ('obj:dish_cabinet', 'has_part', 'obj:shelf', 3, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:dish_cabinet', 'has_part', 'obj:door', 2, 2, 'kb', 'world:furniture/70', 'kb'),
  ('obj:corner_cabinet', 'has_part', 'obj:shelf', 3, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:corner_cabinet', 'has_part', 'obj:door', 2, 2, 'kb', 'world:furniture/70', 'kb'),
  ('obj:file_cabinet', 'has_part', 'obj:drawer', 4, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:file_cabinet', 'has_part', 'obj:furniture_handle', 4, 2, 'kb', 'world:furniture/70', 'kb'),
  ('obj:secretary', 'has_part', 'obj:tabletop', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:secretary', 'has_part', 'obj:drawer', 3, 2, 'kb', 'world:furniture/70', 'kb'),
  ('obj:secretary', 'has_part', 'obj:shelf', NULL, 3, 'kb', 'world:furniture/70', 'kb'),
  ('obj:mezzanine', 'made_of', 'obj:laminated_particleboard', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:shoe_cabinet', 'made_of', 'obj:laminated_particleboard', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:shelving', 'made_of', 'obj:laminated_particleboard', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:shelving', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:furniture/70', 'kb'),
  ('obj:chest_of_drawers', 'made_of', 'obj:laminated_particleboard', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:sideboard', 'made_of', 'obj:laminated_particleboard', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:sideboard', 'made_of', 'obj:glass', NULL, 2, 'kb', 'world:furniture/70', 'kb'),
  ('obj:buffet', 'made_of', 'obj:laminated_particleboard', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:display_cabinet', 'made_of', 'obj:glass', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:display_cabinet', 'made_of', 'obj:laminated_particleboard', NULL, 2, 'kb', 'world:furniture/70', 'kb'),
  ('obj:pedestal_cabinet', 'made_of', 'obj:laminated_particleboard', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:bookcase', 'made_of', 'obj:laminated_particleboard', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:clothes_cabinet', 'made_of', 'obj:laminated_particleboard', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:clothes_cabinet', 'made_of', 'obj:mdf', NULL, 2, 'kb', 'world:furniture/70', 'kb'),
  ('obj:linen_cabinet', 'made_of', 'obj:laminated_particleboard', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:dish_cabinet', 'made_of', 'obj:laminated_particleboard', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:dish_cabinet', 'made_of', 'obj:glass', NULL, 2, 'kb', 'world:furniture/70', 'kb'),
  ('obj:corner_cabinet', 'made_of', 'obj:laminated_particleboard', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:file_cabinet', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:secretary', 'made_of', 'obj:laminated_particleboard', NULL, 1, 'kb', 'world:furniture/70', 'kb'),
  ('obj:secretary', 'used_for', 'act:work', NULL, 1, 'kb', 'world:furniture/70', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:mezzanine', 1, 'essential', 'is_a', 'obj:cabinet_furniture', 'антресоль — верхняя часть шкафа или навесной шкаф у потолка, в котором хранят редко нужные вещи', 'world:furniture/70 — толковый словарь русского языка'),
  ('obj:mezzanine', 2, 'fact', 'fact', '', 'Антресоль обычно располагают выше уровня глаз, поэтому в ней хранят сезонные и редкие вещи.', 'world:furniture/70 — справочник конструктора мебели'),
  ('obj:shoe_cabinet', 1, 'essential', 'is_a', 'obj:cabinet_furniture', 'обувница — низкий шкаф или стеллаж с полками, в котором хранят обувь', 'world:furniture/70 — справочник конструктора мебели'),
  ('obj:shoe_cabinet', 2, 'fact', 'fact', '', 'Обувницу ставят в прихожей или в гардеробной, рядом с местом, где снимают обувь.', 'world:furniture/70 — справочник конструктора мебели'),
  ('obj:shelving', 1, 'essential', 'is_a', 'obj:cabinet_furniture', 'стеллаж — мебель из полок на стойках или в корпусе, открытая или с дверцами, для хранения книг, посуды и других вещей', 'world:furniture/70 — Большая российская энциклопедия, статья «Мебель»'),
  ('obj:shelving', 2, 'fact', 'fact', '', 'Полки стеллажа опираются на стойки или на боковины корпуса.', 'world:furniture/70 — справочник конструктора мебели'),
  ('obj:chest_of_drawers', 1, 'essential', 'is_a', 'obj:cabinet_furniture', 'комод — низкий шкаф с несколькими выдвижными ящиками для белья, одежды и мелких вещей', 'world:furniture/70 — толковый словарь русского языка'),
  ('obj:chest_of_drawers', 2, 'fact', 'fact', '', 'Ящики комода двигаются по направляющим и удерживаются от полного выпадения упором.', 'world:furniture/70 — каталоги мебельной фурнитуры'),
  ('obj:sideboard', 1, 'essential', 'is_a', 'obj:cabinet_furniture', 'сервант — шкаф для посуды, обычно с полками, ящиками и застеклёнными дверцами', 'world:furniture/70 — Большая российская энциклопедия, статья «Мебель»'),
  ('obj:sideboard', 2, 'fact', 'fact', '', 'Застеклённые дверцы серванта позволяют видеть посуду и защищают её от пыли.', 'world:furniture/70 — справочник конструктора мебели'),
  ('obj:buffet', 1, 'essential', 'is_a', 'obj:cabinet_furniture', 'буфет — шкаф для посуды и продуктов, обычно с закрытой нижней частью и верхней частью с полками или застеклёнными дверцами', 'world:furniture/70 — толковый словарь русского языка'),
  ('obj:buffet', 2, 'fact', 'fact', '', 'Нижнюю часть буфета обычно делают закрытой, а верхнюю — с полками или застеклёнными дверцами.', 'world:furniture/70 — справочник конструктора мебели'),
  ('obj:display_cabinet', 1, 'essential', 'is_a', 'obj:cabinet_furniture', 'витрина — шкаф или прилавок со стеклянными стенками и полками для показа товаров и посуды', 'world:furniture/70 — толковый словарь русского языка'),
  ('obj:display_cabinet', 2, 'fact', 'fact', '', 'Стекло витрины закрепляют в дверцах и боковых стенках, чтобы содержимое было видно.', 'world:furniture/70 — справочник конструктора мебели'),
  ('obj:pedestal_cabinet', 1, 'essential', 'is_a', 'obj:cabinet_furniture', 'тумба — низкий шкаф с дверцами или ящиками, который ставят у стены, кровати или под технику', 'world:furniture/70 — справочник конструктора мебели'),
  ('obj:pedestal_cabinet', 2, 'fact', 'fact', '', 'Тумба ниже шкафа и обычно имеет одну-две дверцы или несколько ящиков.', 'world:furniture/70 — справочник конструктора мебели'),
  ('obj:bookcase', 1, 'essential', 'is_a', 'obj:cabinet_furniture', 'книжный шкаф — шкаф с полками для хранения книг', 'world:furniture/70 — Большая российская энциклопедия, статья «Шкаф»'),
  ('obj:bookcase', 2, 'fact', 'fact', '', 'Полки книжного шкафа рассчитывают на вес книг, поэтому их делают достаточно жёсткими.', 'world:furniture/70 — справочник конструктора мебели'),
  ('obj:clothes_cabinet', 1, 'essential', 'is_a', 'obj:wardrobe', 'платяной шкаф — шкаф для одежды со штангой для плечиков и полками', 'world:furniture/70 — Большая российская энциклопедия, статья «Шкаф»'),
  ('obj:clothes_cabinet', 2, 'fact', 'fact', '', 'В платяном шкафу штангу крепят поперёк корпуса на высоте, удобной для плечиков.', 'world:furniture/70 — справочник конструктора мебели'),
  ('obj:linen_cabinet', 1, 'essential', 'is_a', 'obj:cabinet_furniture', 'бельевой шкаф — шкаф с полками и ящиками для хранения белья и постельных принадлежностей', 'world:furniture/70 — справочник конструктора мебели'),
  ('obj:linen_cabinet', 2, 'fact', 'fact', '', 'Бельевой шкаф обычно делают с несколькими полками и выдвижными ящиками.', 'world:furniture/70 — справочник конструктора мебели'),
  ('obj:dish_cabinet', 1, 'essential', 'is_a', 'obj:cabinet_furniture', 'посудный шкаф — шкаф с полками и дверцами для хранения посуды', 'world:furniture/70 — Большая российская энциклопедия, статья «Шкаф»'),
  ('obj:dish_cabinet', 2, 'fact', 'fact', '', 'Полки посудного шкафа делают из древесной плиты или стекла.', 'world:furniture/70 — справочник конструктора мебели'),
  ('obj:corner_cabinet', 1, 'essential', 'is_a', 'obj:cabinet_furniture', 'угловой шкаф — шкаф, корпус которого приспособлен для установки в углу помещения', 'world:furniture/70 — справочник конструктора мебели'),
  ('obj:corner_cabinet', 2, 'fact', 'fact', '', 'Угловой шкаф позволяет использовать место в углу комнаты.', 'world:furniture/70 — справочник конструктора мебели'),
  ('obj:file_cabinet', 1, 'essential', 'is_a', 'obj:cabinet_furniture', 'картотека — шкаф с выдвижными ящиками для хранения карточек и документов', 'world:furniture/70 — справочник конструктора мебели'),
  ('obj:file_cabinet', 2, 'fact', 'fact', '', 'Ящики картотеки выдвигают по одному, поэтому карточки удобно перебирать.', 'world:furniture/70 — справочник конструктора мебели'),
  ('obj:secretary', 1, 'essential', 'is_a', 'obj:cabinet_furniture', 'секретер — шкаф-стол с откидной крышкой-столешницей, ящиками и полками для бумаг', 'world:furniture/70 — толковый словарь русского языка'),
  ('obj:secretary', 2, 'fact', 'fact', '', 'Крышка секретера в откинутом положении служит рабочей поверхностью.', 'world:furniture/70 — справочник конструктора мебели');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.furniture', 'obj:mezzanine', 'world:furniture/70'),
  ('dom:technology.furniture', 'obj:shoe_cabinet', 'world:furniture/70'),
  ('dom:technology.furniture', 'obj:shelving', 'world:furniture/70'),
  ('dom:technology.furniture', 'obj:chest_of_drawers', 'world:furniture/70'),
  ('dom:technology.furniture', 'obj:sideboard', 'world:furniture/70'),
  ('dom:technology.furniture', 'obj:buffet', 'world:furniture/70'),
  ('dom:technology.furniture', 'obj:display_cabinet', 'world:furniture/70'),
  ('dom:technology.furniture', 'obj:pedestal_cabinet', 'world:furniture/70'),
  ('dom:technology.furniture', 'obj:bookcase', 'world:furniture/70'),
  ('dom:technology.furniture', 'obj:clothes_cabinet', 'world:furniture/70'),
  ('dom:technology.furniture', 'obj:linen_cabinet', 'world:furniture/70'),
  ('dom:technology.furniture', 'obj:dish_cabinet', 'world:furniture/70'),
  ('dom:technology.furniture', 'obj:corner_cabinet', 'world:furniture/70'),
  ('dom:technology.furniture', 'obj:file_cabinet', 'world:furniture/70'),
  ('dom:technology.furniture', 'obj:secretary', 'world:furniture/70');
