-- Быт: кулинария — понятия ветви. Кулинария как деятельность, способы готовки, продукты и блюда.
-- Метка строк — source = 'world:cooking/10'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- «Рецепт», «суп» и «сахар» уже заведены другими ветвями: здесь только членство и ссылки, без повторного создания.
-- Исполнитель дорожки «Быт: кулинария», задача 1.

DELETE FROM rita_concept WHERE source = 'world:cooking/10';
DELETE FROM rita_relation WHERE source = 'world:cooking/10';
DELETE FROM rita_essence WHERE source = 'world:cooking/10';
DELETE FROM rita_domain_member WHERE source = 'world:cooking/10';
DELETE FROM rita_event WHERE source = 'world:cooking/10';
DELETE FROM rita_causal WHERE source = 'world:cooking/10';
DELETE FROM rita_wordform_exception WHERE lemma IN ('макароны', 'блин');

-- «Макароны» употребляются только во множественном числе: у большого словаря нет единственного числа.
-- У «блина» большой словарь не даёт родительного падежа единственного числа — записываем его отдельно.
REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('блин', 'gen_sg', 'блина', 'родительный падеж единственного числа'),
  ('макароны', 'nom_sg', 'макароны', 'слово употребляется только во множественном числе'),
  ('макароны', 'gen_sg', 'макарон', 'слово употребляется только во множественном числе'),
  ('макароны', 'dat_sg', 'макаронам', 'слово употребляется только во множественном числе'),
  ('макароны', 'acc_sg', 'макароны', 'слово употребляется только во множественном числе'),
  ('макароны', 'ins_sg', 'макаронами', 'слово употребляется только во множественном числе'),
  ('макароны', 'prep_sg', 'макаронах', 'слово употребляется только во множественном числе');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:cooking', 'object', 'кулинария', '', '', 'f', 'kb', 'world:cooking/10', 'kb', NULL),
  ('obj:boiling', 'object', 'варка', '', '', 'f', 'kb', 'world:cooking/10', 'kb', NULL),
  ('obj:frying', 'object', 'жарка', '', '', 'f', 'kb', 'world:cooking/10', 'kb', NULL),
  ('obj:stewing', 'object', 'тушение', '', '', 'n', 'kb', 'world:cooking/10', 'kb', NULL),
  ('obj:baking', 'object', 'выпечка', '', '', 'f', 'kb', 'world:cooking/10', 'kb', NULL),
  ('obj:roasting', 'object', 'запекание', '', '', 'n', 'kb', 'world:cooking/10', 'kb', NULL),
  ('obj:ingredient', 'object', 'ингредиент', '', '', 'm', 'kb', 'world:cooking/10', 'kb', NULL),
  ('obj:spice', 'object', 'специя', '', '', 'f', 'kb', 'world:cooking/10', 'kb', NULL),
  ('obj:table_salt', 'object', 'соль', 'поваренный', '', 'f', 'kb', 'world:cooking/10', 'kb', NULL),
  ('obj:vegetable_oil', 'object', 'масло', 'растительный', '', 'n', 'kb', 'world:cooking/10', 'kb', NULL),
  ('obj:egg', 'object', 'яйцо', '', '', 'n', 'kb', 'world:cooking/10', 'kb', NULL),
  ('obj:meat', 'object', 'мясо', '', '', 'n', 'kb', 'world:cooking/10', 'kb', NULL),
  ('obj:fish_food', 'object', 'рыба', '', '', 'f', 'kb', 'world:cooking/10', 'kb', NULL),
  ('obj:porridge', 'object', 'каша', '', '', 'f', 'kb', 'world:cooking/10', 'kb', NULL),
  ('obj:pasta', 'object', 'макароны', '', '', NULL, 'kb', 'world:cooking/10', 'kb', NULL),
  ('obj:salad', 'object', 'салат', '', '', 'm', 'kb', 'world:cooking/10', 'kb', NULL),
  ('obj:pie', 'object', 'пирог', '', '', 'm', 'kb', 'world:cooking/10', 'kb', NULL),
  ('obj:pancake', 'object', 'блин', '', '', 'm', 'kb', 'world:cooking/10', 'kb', NULL),
  ('obj:compote', 'object', 'компот', '', '', 'm', 'kb', 'world:cooking/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:cooking', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:boiling', 'is_a', 'obj:cooking', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:frying', 'is_a', 'obj:cooking', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:stewing', 'is_a', 'obj:cooking', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:baking', 'is_a', 'obj:cooking', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:roasting', 'is_a', 'obj:cooking', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:ingredient', 'is_a', 'obj:food', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:spice', 'is_a', 'obj:food', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:table_salt', 'is_a', 'obj:food', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:vegetable_oil', 'is_a', 'obj:food', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:egg', 'is_a', 'obj:food', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:meat', 'is_a', 'obj:food', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:fish_food', 'is_a', 'obj:food', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:porridge', 'is_a', 'obj:food', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:pasta', 'is_a', 'obj:food', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:salad', 'is_a', 'obj:food', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:pie', 'is_a', 'obj:food', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:pancake', 'is_a', 'obj:food', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:compote', 'is_a', 'obj:food', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:boiling', 'used_for', 'act:cook_food', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:frying', 'used_for', 'act:cook_food', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:stewing', 'used_for', 'act:cook_food', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:baking', 'used_for', 'act:cook_food', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:roasting', 'used_for', 'act:cook_food', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:ingredient', 'used_for', 'act:cook_food', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:spice', 'used_for', 'act:cook_food', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:table_salt', 'used_for', 'act:cook_food', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:vegetable_oil', 'used_for', 'act:cook_food', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:egg', 'used_for', 'act:cook_food', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:meat', 'used_for', 'act:cook_food', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:fish_food', 'used_for', 'act:cook_food', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:porridge', 'used_for', 'act:eat', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:pasta', 'used_for', 'act:eat', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:salad', 'used_for', 'act:eat', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:pie', 'used_for', 'act:eat', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:pancake', 'used_for', 'act:eat', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:spice', 'made_from', 'obj:plant', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:vegetable_oil', 'made_from', 'obj:sunflower', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:pasta', 'made_from', 'obj:flour', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:pasta', 'made_from', 'obj:water', NULL, 2, 'kb', 'world:cooking/10', 'kb'),
  ('obj:salad', 'made_from', 'obj:vegetable', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:pie', 'made_from', 'obj:flour', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:pie', 'made_from', 'obj:water', NULL, 2, 'kb', 'world:cooking/10', 'kb'),
  ('obj:pancake', 'made_from', 'obj:flour', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:pancake', 'made_from', 'obj:milk', NULL, 2, 'kb', 'world:cooking/10', 'kb'),
  ('obj:pancake', 'made_from', 'obj:egg', NULL, 3, 'kb', 'world:cooking/10', 'kb'),
  ('obj:compote', 'made_from', 'obj:berry', NULL, 1, 'kb', 'world:cooking/10', 'kb'),
  ('obj:compote', 'made_from', 'obj:water', NULL, 2, 'kb', 'world:cooking/10', 'kb'),
  ('obj:compote', 'made_from', 'obj:sugar', NULL, 3, 'kb', 'world:cooking/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:cooking', 1, 'essential', 'is_a', 'obj:activity', 'кулинария — область деятельности, в которой продукты выбирают, обрабатывают и готовят к столу', 'world:cooking/10'),
  ('obj:cooking', 2, 'fact', 'fact', '', 'Кулинарные традиции разных народов складываются из доступных продуктов, способов обработки и правил подачи блюд.', 'world:cooking/10'),
  ('obj:boiling', 1, 'essential', 'is_a', 'obj:cooking', 'варка — способ приготовления пищи в горячей воде или другой жидкости при температуре кипения', 'world:cooking/10'),
  ('obj:boiling', 2, 'fact', 'fact', '', 'При варке вода нагревается и передаёт тепло продукту, а помешивание помогает ему прогреваться равномерно.', 'world:cooking/10'),
  ('obj:frying', 1, 'essential', 'is_a', 'obj:cooking', 'жарка — способ приготовления пищи на нагретой поверхности с небольшим количеством жира', 'world:cooking/10'),
  ('obj:frying', 2, 'fact', 'fact', '', 'При жарке продукт нагревается на поверхности посуды; при достаточном нагреве на его поверхности может образоваться корочка.', 'world:cooking/10'),
  ('obj:stewing', 1, 'essential', 'is_a', 'obj:cooking', 'тушение — способ приготовления пищи в небольшом количестве жидкости под крышкой при невысоком нагреве', 'world:cooking/10'),
  ('obj:stewing', 2, 'fact', 'fact', '', 'При тушении продукты медленно нагреваются в жидкости или собственном соку и обычно становятся мягче.', 'world:cooking/10'),
  ('obj:baking', 1, 'essential', 'is_a', 'obj:cooking', 'выпечка — способ приготовления пищи в печи или духовке при высокой температуре', 'world:cooking/10'),
  ('obj:baking', 2, 'fact', 'fact', '', 'При выпечке тесто прогревается, в нём закрепляется пористая структура, а поверхность становится румяной.', 'world:cooking/10'),
  ('obj:roasting', 1, 'essential', 'is_a', 'obj:cooking', 'запекание — способ приготовления пищи в духовке или печи без воды, горячим воздухом', 'world:cooking/10'),
  ('obj:roasting', 2, 'fact', 'fact', '', 'Запекают овощи, мясо и рыбу; при запекании продукт прогревается со всех сторон и покрывается корочкой.', 'world:cooking/10'),
  ('obj:ingredient', 1, 'essential', 'is_a', 'obj:food', 'ингредиент — продукт, который входит в состав блюда по рецепту', 'world:cooking/10'),
  ('obj:ingredient', 2, 'fact', 'fact', '', 'Количество ингредиента в рецепте указывают по массе, объёму или числу штук.', 'world:cooking/10'),
  ('obj:spice', 1, 'essential', 'is_a', 'obj:food', 'специя — вещество растительного происхождения, которое добавляют в пищу для вкуса и запаха', 'world:cooking/10'),
  ('obj:spice', 2, 'fact', 'fact', '', 'Специи получают из семян, листьев, корней и плодов растений, чаще всего высушивая их.', 'world:cooking/10'),
  ('obj:table_salt', 1, 'essential', 'is_a', 'obj:food', 'поваренная соль — пищевой продукт из хлорида натрия, который добавляют в еду для вкуса и сохранения продуктов', 'world:cooking/10'),
  ('obj:table_salt', 2, 'fact', 'fact', '', 'Поваренную соль добывают из каменных месторождений, морской воды и соляных озёр.', 'world:cooking/10'),
  ('obj:vegetable_oil', 1, 'essential', 'is_a', 'obj:food', 'растительное масло — жидкий жир, который получают из семян и плодов растений и используют в пищу', 'world:cooking/10'),
  ('obj:vegetable_oil', 2, 'fact', 'fact', '', 'Растительное масло получают прессованием или извлечением растворителем из семян подсолнечника, оливы, рапса и других растений.', 'world:cooking/10'),
  ('obj:egg', 1, 'essential', 'is_a', 'obj:food', 'яйцо — пищевой продукт птицы, который варят, жарят и добавляют в тесто', 'world:cooking/10'),
  ('obj:egg', 2, 'fact', 'fact', '', 'Куриное яйцо состоит из белка и желтка, окружённых известковой скорлупой.', 'world:cooking/10'),
  ('obj:meat', 1, 'essential', 'is_a', 'obj:food', 'мясо — пищевой продукт из мышц животных, который содержит белок и жир', 'world:cooking/10'),
  ('obj:meat', 2, 'fact', 'fact', '', 'Мясо варят, жарят, тушат и запекают, а перед приготовлением нарезают.', 'world:cooking/10'),
  ('obj:fish_food', 1, 'essential', 'is_a', 'obj:food', 'рыба — пищевой продукт из рыб, богатая белком; её варят, жарят, запекают и солят', 'world:cooking/10'),
  ('obj:fish_food', 2, 'fact', 'fact', '', 'Рыбу перед приготовлением очищают от чешуи и внутренностей.', 'world:cooking/10'),
  ('obj:porridge', 1, 'essential', 'is_a', 'obj:food', 'каша — блюдо из крупы, сваренной в воде или молоке', 'world:cooking/10'),
  ('obj:porridge', 2, 'fact', 'fact', '', 'Кашу варят из риса, гречихи, пшена, овса и других круп.', 'world:cooking/10'),
  ('obj:pasta', 1, 'essential', 'is_a', 'obj:food', 'макароны — изделия из теста, которые варят в воде и подают с соусом, маслом или сыром', 'world:cooking/10'),
  ('obj:pasta', 2, 'fact', 'fact', '', 'Макароны готовят из пшеничной муки и воды, иногда с добавлением яиц.', 'world:cooking/10'),
  ('obj:salad', 1, 'essential', 'is_a', 'obj:food', 'салат — блюдо из нарезанных овощей, зелени или других продуктов, заправленных маслом или сметаной', 'world:cooking/10'),
  ('obj:salad', 2, 'fact', 'fact', '', 'Салаты подают холодными, а некоторые продукты для них предварительно варят.', 'world:cooking/10'),
  ('obj:pie', 1, 'essential', 'is_a', 'obj:food', 'пирог — печёное изделие из теста с начинкой или без неё', 'world:cooking/10'),
  ('obj:pie', 2, 'fact', 'fact', '', 'Пироги пекут в печи или духовке; начинкой служат мясо, рыба, овощи, ягоды или творог.', 'world:cooking/10'),
  ('obj:pancake', 1, 'essential', 'is_a', 'obj:food', 'блин — тонкое печёное изделие из жидкого теста, которое жарят на сковороде', 'world:cooking/10'),
  ('obj:pancake', 2, 'fact', 'fact', '', 'Блины жарят на разогретой сковороде с маслом и подают с начинкой или со сметаной.', 'world:cooking/10'),
  ('obj:compote', 1, 'essential', 'is_a', 'obj:food', 'компот — напиток из ягод, фруктов или сухофруктов, сваренных в воде с сахаром', 'world:cooking/10'),
  ('obj:compote', 2, 'fact', 'fact', '', 'Компот варят из свежих, сушёных или замороженных плодов и подают охлаждённым.', 'world:cooking/10');

-- Яйцо получило понятие obj:egg; прежняя запись события в химии ссылалась на слово word:яйцо, поэтому здесь
-- событие привязано к понятию. Причина — нагревание белка при варке (событие химии ev:chem_protein_heats80).
REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:cooking_egg_hardens10', 'obj:egg', 'sg', 'твердеть/затвердеть', '', 0, 'твёрдый', 'world:cooking/10');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:chem_protein_heats80', 'ev:cooking_egg_hardens10', 1, 'world:cooking/10');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:everyday.cooking', 'obj:cooking', 'world:cooking/10'),
  ('dom:everyday.cooking', 'obj:boiling', 'world:cooking/10'),
  ('dom:everyday.cooking', 'obj:frying', 'world:cooking/10'),
  ('dom:everyday.cooking', 'obj:stewing', 'world:cooking/10'),
  ('dom:everyday.cooking', 'obj:baking', 'world:cooking/10'),
  ('dom:everyday.cooking', 'obj:roasting', 'world:cooking/10'),
  ('dom:everyday.cooking', 'obj:ingredient', 'world:cooking/10'),
  ('dom:everyday.cooking', 'obj:spice', 'world:cooking/10'),
  ('dom:everyday.cooking', 'obj:table_salt', 'world:cooking/10'),
  ('dom:everyday.cooking', 'obj:vegetable_oil', 'world:cooking/10'),
  ('dom:everyday.cooking', 'obj:egg', 'world:cooking/10'),
  ('dom:everyday.cooking', 'obj:meat', 'world:cooking/10'),
  ('dom:everyday.cooking', 'obj:fish_food', 'world:cooking/10'),
  ('dom:everyday.cooking', 'obj:porridge', 'world:cooking/10'),
  ('dom:everyday.cooking', 'obj:pasta', 'world:cooking/10'),
  ('dom:everyday.cooking', 'obj:salad', 'world:cooking/10'),
  ('dom:everyday.cooking', 'obj:pie', 'world:cooking/10'),
  ('dom:everyday.cooking', 'obj:pancake', 'world:cooking/10'),
  ('dom:everyday.cooking', 'obj:compote', 'world:cooking/10'),
  ('dom:everyday.cooking', 'obj:recipe', 'world:cooking/10'),
  ('dom:everyday.cooking', 'obj:soup', 'world:cooking/10'),
  ('dom:everyday.cooking', 'obj:sugar', 'world:cooking/10');
