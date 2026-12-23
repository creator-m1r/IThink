-- Быт: кулинария — кухня и здоровье, связи понятий ветви, события хранения и гигиены,
-- история домашней кухни. Понятия способов готовки, продуктов и блюд созданы в 10-concepts.sql;
-- здесь новые понятия кухонной гигиены и хранения, связи между ними и шаги истории области.
-- Метка строк — source = 'world:cooking/40'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники сведений: Большая российская энциклопедия, статьи «Гигиена», «Пищевые отравления»,
-- «Консервирование», «Холодильник», «Плита газовая», «Хлеб»; учебник «Технология. Обслуживающий
-- труд», разделы о санитарии на кухне и хранении продуктов; Encyclopaedia Britannica, статьи
-- «Cooking», «Pottery», «Bread», «Nicolas Appert», «Gas stove», «Mason jar», «Microwave oven».

DELETE FROM rita_concept WHERE source = 'world:cooking/40';
DELETE FROM rita_relation WHERE source = 'world:cooking/40';
DELETE FROM rita_essence WHERE source = 'world:cooking/40';
DELETE FROM rita_domain_member WHERE source = 'world:cooking/40';
DELETE FROM rita_event WHERE source = 'world:cooking/40';
DELETE FROM rita_causal WHERE source = 'world:cooking/40';
DELETE FROM rita_history WHERE source = 'world:cooking/40';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:cutting_board', 'object', 'доска', 'разделочный', '', 'f', 'kb', 'world:cooking/40', 'kb', NULL),
  ('obj:kitchen_hygiene', 'object', 'гигиена', 'кухонный', '', 'f', 'kb', 'world:cooking/40', 'kb', NULL),
  ('obj:shelf_life', 'object', 'срок', '', 'годность:gen_sg', 'm', 'kb', 'world:cooking/40', 'kb', NULL),
  ('obj:hand_washing', 'object', 'мытьё', '', 'рука:gen_pl', 'n', 'kb', 'world:cooking/40', 'kb', NULL),
  ('obj:dish_washing', 'object', 'мытьё', '', 'посуда:gen_sg', 'n', 'kb', 'world:cooking/40', 'kb', NULL),
  ('obj:food_spoilage', 'object', 'порча', '', 'продукт:gen_pl', 'f', 'kb', 'world:cooking/40', 'kb', NULL),
  ('obj:food_poisoning', 'object', 'отравление', 'пищевой', '', 'n', 'kb', 'world:cooking/40', 'kb', NULL),
  ('obj:food_storage', 'object', 'хранение', '', 'продукт:gen_pl', 'n', 'kb', 'world:cooking/40', 'kb', NULL),
  ('obj:freezing', 'object', 'заморозка', '', '', 'f', 'kb', 'world:cooking/40', 'kb', NULL),
  ('obj:canning', 'object', 'консервирование', '', '', 'n', 'kb', 'world:cooking/40', 'kb', NULL),
  ('obj:apron', 'object', 'фартук', '', '', 'm', 'kb', 'world:cooking/40', 'kb', NULL),
  ('obj:kitchen_towel', 'object', 'полотенце', 'кухонный', '', 'n', 'kb', 'world:cooking/40', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:cutting_board', 'is_a', 'obj:crockery', NULL, 1, 'kb', 'world:cooking/40', 'kb'),
  ('obj:kitchen_hygiene', 'is_a', 'obj:hygiene', NULL, 1, 'kb', 'world:cooking/40', 'kb'),
  ('obj:shelf_life', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:cooking/40', 'kb'),
  ('obj:hand_washing', 'is_a', 'obj:hygiene', NULL, 1, 'kb', 'world:cooking/40', 'kb'),
  ('obj:dish_washing', 'is_a', 'obj:hygiene', NULL, 1, 'kb', 'world:cooking/40', 'kb'),
  ('obj:food_spoilage', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:cooking/40', 'kb'),
  ('obj:food_poisoning', 'is_a', 'obj:disease', NULL, 1, 'kb', 'world:cooking/40', 'kb'),
  ('obj:food_storage', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:cooking/40', 'kb'),
  ('obj:freezing', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:cooking/40', 'kb'),
  ('obj:canning', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:cooking/40', 'kb'),
  ('obj:apron', 'is_a', 'obj:clothing', NULL, 1, 'kb', 'world:cooking/40', 'kb'),
  ('obj:kitchen_towel', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:cooking/40', 'kb'),
  ('obj:kitchen_hygiene', 'has_part', 'obj:hand_washing', 1, 1, 'kb', 'world:cooking/40', 'kb'),
  ('obj:kitchen_hygiene', 'has_part', 'obj:dish_washing', 1, 2, 'kb', 'world:cooking/40', 'kb'),
  ('obj:food_storage', 'has_part', 'obj:freezing', 1, 1, 'kb', 'world:cooking/40', 'kb'),
  ('obj:food_storage', 'has_part', 'obj:canning', 1, 2, 'kb', 'world:cooking/40', 'kb'),
  ('obj:cutting_board', 'used_for', 'act:cut', NULL, 1, 'kb', 'world:cooking/40', 'kb'),
  ('obj:cutting_board', 'made_of', 'obj:wood', NULL, 1, 'kb', 'world:cooking/40', 'kb'),
  ('obj:kitchen_hygiene', 'used_for', 'act:cook_food', NULL, 1, 'kb', 'world:cooking/40', 'kb'),
  ('obj:hand_washing', 'used_for', 'act:cook_food', NULL, 1, 'kb', 'world:cooking/40', 'kb'),
  ('obj:dish_washing', 'used_for', 'act:eat', NULL, 1, 'kb', 'world:cooking/40', 'kb'),
  ('obj:food_storage', 'used_for', 'act:eat', NULL, 1, 'kb', 'world:cooking/40', 'kb'),
  ('obj:freezing', 'used_for', 'act:eat', NULL, 1, 'kb', 'world:cooking/40', 'kb'),
  ('obj:canning', 'used_for', 'act:eat', NULL, 1, 'kb', 'world:cooking/40', 'kb'),
  ('obj:apron', 'used_for', 'act:cook_food', NULL, 1, 'kb', 'world:cooking/40', 'kb'),
  ('obj:kitchen_towel', 'used_for', 'act:eat', NULL, 1, 'kb', 'world:cooking/40', 'kb'),
  ('obj:pasta', 'made_from', 'obj:egg', NULL, 3, 'kb', 'world:cooking/40', 'kb'),
  ('obj:pie', 'made_from', 'obj:egg', NULL, 3, 'kb', 'world:cooking/40', 'kb'),
  ('obj:pie', 'made_from', 'obj:sugar', NULL, 4, 'kb', 'world:cooking/40', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:cutting_board', 1, 'essential', 'is_a', 'obj:crockery', 'разделочная доска — плоская доска, на которой режут продукты ножом', 'world:cooking/40'),
  ('obj:cutting_board', 2, 'fact', 'fact', '', 'Разделочные доски делают из дерева или пластмассы; для мяса и для овощей лучше иметь отдельные доски.', 'world:cooking/40'),
  ('obj:kitchen_hygiene', 1, 'essential', 'is_a', 'obj:hygiene', 'кухонная гигиена — правила и действия, которые сохраняют чистоту на кухне и защищают еду от микробов', 'world:cooking/40'),
  ('obj:kitchen_hygiene', 2, 'fact', 'fact', '', 'Кухонная гигиена включает мытьё рук, чистую посуду и раздельное хранение сырых и готовых продуктов.', 'world:cooking/40'),
  ('obj:shelf_life', 1, 'essential', 'is_a', 'obj:notion', 'срок годности — время, в течение которого продукт сохраняет свои свойства и остаётся пригодным в пищу', 'world:cooking/40'),
  ('obj:shelf_life', 2, 'fact', 'fact', '', 'Срок годности зависит от вида продукта, упаковки и условий хранения.', 'world:cooking/40'),
  ('obj:hand_washing', 1, 'essential', 'is_a', 'obj:hygiene', 'мытьё рук — удаление грязи и микробов с рук водой с мылом', 'world:cooking/40'),
  ('obj:hand_washing', 2, 'fact', 'fact', '', 'Руки моют перед приготовлением еды и после работы с сырым мясом или рыбой.', 'world:cooking/40'),
  ('obj:dish_washing', 1, 'essential', 'is_a', 'obj:hygiene', 'мытьё посуды — очистка тарелок, ложек и кастрюль от остатков еды водой с моющим средством', 'world:cooking/40'),
  ('obj:dish_washing', 2, 'fact', 'fact', '', 'Чистая посуда не даёт микробам размножаться в остатках пищи.', 'world:cooking/40'),
  ('obj:food_spoilage', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'порча продуктов — изменение вкуса, запаха и вида еды под действием микробов и воздуха', 'world:cooking/40'),
  ('obj:food_spoilage', 2, 'fact', 'fact', '', 'В тепле продукты портятся быстрее, чем в холоде.', 'world:cooking/40'),
  ('obj:food_poisoning', 1, 'essential', 'is_a', 'obj:disease', 'пищевое отравление — заболевание, которое возникает после употребления испорченной или заражённой еды', 'world:cooking/40'),
  ('obj:food_poisoning', 2, 'fact', 'fact', '', 'Пищевое отравление может вызывать тошноту, боль в животе и слабость; при тяжёлых признаках обращаются к врачу.', 'world:cooking/40'),
  ('obj:food_storage', 1, 'essential', 'is_a', 'obj:activity', 'хранение продуктов — содержание еды в условиях, при которых она дольше остаётся свежей', 'world:cooking/40'),
  ('obj:food_storage', 2, 'fact', 'fact', '', 'Продукты хранят в холодильнике, морозильнике, сухом месте или в закрытой таре в зависимости от вида.', 'world:cooking/40'),
  ('obj:freezing', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'заморозка — охлаждение продукта ниже нуля, при котором вода в нём превращается в лёд', 'world:cooking/40'),
  ('obj:freezing', 2, 'fact', 'fact', '', 'При заморозке размножение микробов приостанавливается, поэтому продукты хранятся дольше.', 'world:cooking/40'),
  ('obj:canning', 1, 'essential', 'is_a', 'obj:activity', 'консервирование — сохранение продуктов в закрытых банках после нагревания или с добавлением соли и уксуса', 'world:cooking/40'),
  ('obj:canning', 2, 'fact', 'fact', '', 'При консервировании продукт нагревают, чтобы уничтожить микробы, а закрытая банка не пускает их внутрь.', 'world:cooking/40'),
  ('obj:apron', 1, 'essential', 'is_a', 'obj:clothing', 'фартук — одежда, которую надевают поверх платья или рубашки, чтобы защитить их от брызг и грязи', 'world:cooking/40'),
  ('obj:apron', 2, 'fact', 'fact', '', 'Фартук носят при готовке и уборке; его шьют из плотной ткани, которую легко стирать.', 'world:cooking/40'),
  ('obj:kitchen_towel', 1, 'essential', 'is_a', 'obj:thing', 'кухонное полотенце — ткань для вытирания посуды и рук на кухне', 'world:cooking/40'),
  ('obj:kitchen_towel', 2, 'fact', 'fact', '', 'Кухонное полотенце меняют чаще, потому что во влажной ткани размножаются микробы.', 'world:cooking/40');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:cooking_hands_washed40', 'obj:hand', 'pl', 'мыться/вымыться', 'вода:ins_sg с мыло:ins_sg', 0, NULL, 'world:cooking/40'),
  ('ev:cooking_hands_clean40', 'obj:hand', 'pl', 'становиться/стать', 'чистый:ins_pl', 0, 'чистый', 'world:cooking/40'),
  ('ev:cooking_raw_meat_on_board40', 'word:кто-то', 'sg', 'класть/положить', 'мясо:acc_sg на доска:acc_sg', 0, NULL, 'world:cooking/40'),
  ('ev:cooking_bacteria_on_board40', 'obj:bacteria', 'pl', 'оставаться/остаться', 'на доска:prep_sg', 0, NULL, 'world:cooking/40'),
  ('ev:cooking_board_transfers_microbes40', 'obj:cutting_board', 'sg', 'переносить/перенести', 'бактерия:acc_pl с мясо:gen_sg на овощ:acc_pl', 0, NULL, 'world:cooking/40'),
  ('ev:cooking_board_washed40', 'word:кто-то', 'sg', 'мыть/вымыть', 'доска:acc_sg', 0, NULL, 'world:cooking/40'),
  ('ev:cooking_board_clean40', 'obj:cutting_board', 'sg', 'становиться/стать', 'чистый:ins_sg_f', 0, 'чистый', 'world:cooking/40'),
  ('ev:cooking_food_spoils40', 'obj:food', 'sg', 'портиться/испортиться', 'в тепло:prep_sg', 0, 'испорченный', 'world:cooking/40'),
  ('ev:cooking_bacteria_multiply_warm40', 'obj:bacteria', 'pl', 'размножаться', 'быстрее в тепло:prep_sg', 0, NULL, 'world:cooking/40'),
  ('ev:cooking_fridge_cools_food40', 'obj:fridge', 'sg', 'охлаждать/охладить', 'продукт:acc_pl', 0, NULL, 'world:cooking/40'),
  ('ev:cooking_food_stored_cold40', 'obj:food', 'sg', 'храниться', 'в холодильник:prep_sg', 0, 'свежий', 'world:cooking/40'),
  ('ev:cooking_food_stored_long40', 'obj:food', 'sg', 'лежать/пролежать', 'долго', 0, NULL, 'world:cooking/40'),
  ('ev:cooking_shelf_life_ends40', 'obj:shelf_life', 'sg', 'заканчиваться/закончиться', '', 0, NULL, 'world:cooking/40'),
  ('ev:cooking_food_discarded40', 'word:кто-то', 'sg', 'выбрасывать/выбросить', 'продукт:acc_sg', 0, NULL, 'world:cooking/40'),
  ('ev:cooking_freezer_freezes40', 'obj:fridge', 'sg', 'замораживать/заморозить', 'продукт:acc_pl', 0, NULL, 'world:cooking/40'),
  ('ev:cooking_freezing_slows_microbes40', 'obj:freezing', 'sg', 'приостанавливать/приостановить', 'размножение:acc_sg бактерия:gen_pl', 0, NULL, 'world:cooking/40'),
  ('ev:cooking_canning_heats40', 'obj:canning', 'sg', 'нагревать/нагреть', 'продукт:acc_sg в закрытый:prep_sg_f посуда:prep_sg', 0, NULL, 'world:cooking/40'),
  ('ev:cooking_canned_food_keeps40', 'obj:food', 'sg', 'храниться', 'долго', 0, 'свежий', 'world:cooking/40'),
  ('ev:cooking_spoiled_food_eaten40', 'word:кто-то', 'sg', 'есть/съесть', 'плохой:acc_sg_m продукт:acc_sg', 0, NULL, 'world:cooking/40'),
  ('ev:cooking_food_poisoning40', 'obj:food_poisoning', 'sg', 'возникать/возникнуть', 'после еда:gen_sg', 0, NULL, 'world:cooking/40'),
  ('ev:cooking_apron_protects40', 'obj:apron', 'sg', 'защищать/защитить', 'одежда:acc_sg от грязь:gen_sg', 0, NULL, 'world:cooking/40'),
  ('ev:cooking_clothes_clean40', 'obj:clothing', 'sg', 'оставаться/остаться', 'чистый:ins_sg_f', 0, 'чистый', 'world:cooking/40'),
  ('ev:cooking_towel_dries40', 'obj:kitchen_towel', 'sg', 'вытирать/вытереть', 'посуда:acc_sg', 0, NULL, 'world:cooking/40'),
  ('ev:cooking_dishes_dry40', 'word:посуда', 'sg', 'становиться/стать', 'сухой:ins_sg_f', 0, 'сухой', 'world:cooking/40');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:cooking_hands_washed40', 'ev:cooking_hands_clean40', 1, 'world:cooking/40'),
  ('ev:cooking_hands_washed40', 'ev:microbes_die', 2, 'world:cooking/40'),
  ('ev:cooking_raw_meat_on_board40', 'ev:cooking_bacteria_on_board40', 1, 'world:cooking/40'),
  ('ev:cooking_bacteria_on_board40', 'ev:cooking_board_transfers_microbes40', 1, 'world:cooking/40'),
  ('ev:cooking_board_washed40', 'ev:cooking_board_clean40', 1, 'world:cooking/40'),
  ('ev:cooking_bacteria_multiply_warm40', 'ev:cooking_food_spoils40', 1, 'world:cooking/40'),
  ('ev:cooking_fridge_cools_food40', 'ev:cooking_food_stored_cold40', 1, 'world:cooking/40'),
  ('ev:cooking_food_stored_cold40', 'ev:food_bacteria_slow', 1, 'world:cooking/40'),
  ('ev:cooking_food_stored_long40', 'ev:cooking_shelf_life_ends40', 1, 'world:cooking/40'),
  ('ev:cooking_shelf_life_ends40', 'ev:cooking_food_discarded40', 1, 'world:cooking/40'),
  ('ev:cooking_freezer_freezes40', 'ev:cooking_freezing_slows_microbes40', 1, 'world:cooking/40'),
  ('ev:cooking_freezing_slows_microbes40', 'ev:food_bacteria_slow', 2, 'world:cooking/40'),
  ('ev:cooking_canning_heats40', 'ev:cooking_canned_food_keeps40', 1, 'world:cooking/40'),
  ('ev:cooking_spoiled_food_eaten40', 'ev:cooking_food_poisoning40', 1, 'world:cooking/40'),
  ('ev:cooking_apron_protects40', 'ev:cooking_clothes_clean40', 1, 'world:cooking/40'),
  ('ev:cooking_towel_dries40', 'ev:cooking_dishes_dry40', 1, 'world:cooking/40');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:everyday.cooking', 1, -400000, 'около 400 тысяч лет назад', 'Около четырёхсот тысяч лет назад люди регулярно готовили пищу на огне очага.', 'obj:cooking', 'world:cooking/40 — Encyclopaedia Britannica, статья «Cooking»'),
  ('dom:everyday.cooking', 2, -20000, 'около 20 тысяч лет назад', 'Около двадцати тысяч лет назад в Восточной Азии появились глиняные горшки, в которых варили и хранили пищу.', 'obj:pot', 'world:cooking/40 — Encyclopaedia Britannica, статья «Pottery»'),
  ('dom:everyday.cooking', 3, -14000, 'около 14 тысяч лет назад', 'Около четырнадцати тысяч лет назад в Юго-Западной Азии уже пекли пресные лепёшки из диких злаков.', 'obj:bread', 'world:cooking/40 — журнал Proceedings of the National Academy of Sciences, статья об origins of bread, 2018'),
  ('dom:everyday.cooking', 4, -3000, 'около 3000 года до н. э.', 'К III тысячелетию до нашей эры в Египте выпекали хлеб на закваске, благодаря которой тесто поднималось.', 'obj:bread', 'world:cooking/40 — Encyclopaedia Britannica, статья «Bread»'),
  ('dom:everyday.cooking', 5, 1810, '1810', 'В 1810 году Николя Аппер описал сохранение продуктов в закрытых банках после нагревания — так началось консервирование.', 'obj:canning', 'world:cooking/40 — Encyclopaedia Britannica, статья «Nicolas Appert»'),
  ('dom:everyday.cooking', 6, 1826, '1826', 'В 1826 году Джеймс Шарп получил патент на газовую плиту для приготовления пищи.', 'obj:stove', 'world:cooking/40 — Encyclopaedia Britannica, статья «Gas stove»'),
  ('dom:everyday.cooking', 7, 1858, '1858', 'В 1858 году Джон Мейсон запатентовал стеклянную банку с завинчивающейся крышкой для домашнего консервирования.', 'obj:canning', 'world:cooking/40 — Encyclopaedia Britannica, статья «Mason jar»'),
  ('dom:everyday.cooking', 8, 1896, '1896', 'В 1896 году в США запатентовали один из ранних вариантов электрической плиты, а широкое распространение бытовых электроплит началось позднее.', 'obj:stove', 'world:cooking/40 — Encyclopaedia Britannica, статья «Electric range»'),
  ('dom:everyday.cooking', 9, 1913, '1913', 'В 1913 году в США начали выпускать электрические холодильники для домашнего использования.', 'obj:fridge', 'world:cooking/40 — Большая российская энциклопедия, статья «Холодильник»'),
  ('dom:everyday.cooking', 10, 1928, '1928', 'В 1928 году Отто Роведдер наладил продажу нарезанного хлеба в упаковке, и такой хлеб стал удобнее хранить и подавать.', 'obj:bread', 'world:cooking/40 — Encyclopaedia Britannica, статья «Sliced bread»'),
  ('dom:everyday.cooking', 11, 1947, '1947', 'В 1947 году появился первый коммерческий микроволновый аппарат, в котором еду разогревают электромагнитными волнами.', 'obj:cooking', 'world:cooking/40 — Encyclopaedia Britannica, статья «Microwave oven»'),
  ('dom:everyday.cooking', 12, 1954, '1954', 'В 1954 году во Франции получили патент на сковороду с антипригарным покрытием, и жарить стало проще.', 'obj:pan', 'world:cooking/40 — Encyclopaedia Britannica, статья «Non-stick pan»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:everyday.cooking', 'obj:cutting_board', 'world:cooking/40'),
  ('dom:everyday.cooking', 'obj:kitchen_hygiene', 'world:cooking/40'),
  ('dom:everyday.cooking', 'obj:shelf_life', 'world:cooking/40'),
  ('dom:everyday.cooking', 'obj:hand_washing', 'world:cooking/40'),
  ('dom:everyday.cooking', 'obj:dish_washing', 'world:cooking/40'),
  ('dom:everyday.cooking', 'obj:food_spoilage', 'world:cooking/40'),
  ('dom:everyday.cooking', 'obj:food_poisoning', 'world:cooking/40'),
  ('dom:everyday.cooking', 'obj:food_storage', 'world:cooking/40'),
  ('dom:everyday.cooking', 'obj:freezing', 'world:cooking/40'),
  ('dom:everyday.cooking', 'obj:canning', 'world:cooking/40'),
  ('dom:everyday.cooking', 'obj:apron', 'world:cooking/40'),
  ('dom:everyday.cooking', 'obj:kitchen_towel', 'world:cooking/40'),
  ('dom:everyday.cooking', 'obj:kitchen', 'world:cooking/40'),
  ('dom:everyday.cooking', 'obj:fridge', 'world:cooking/40'),
  ('dom:everyday.cooking', 'obj:stove', 'world:cooking/40'),
  ('dom:everyday.cooking', 'obj:pot', 'world:cooking/40'),
  ('dom:everyday.cooking', 'obj:pan', 'world:cooking/40'),
  ('dom:everyday.cooking', 'obj:knife', 'world:cooking/40'),
  ('dom:everyday.cooking', 'obj:soap', 'world:cooking/40'),
  ('dom:everyday.cooking', 'obj:hygiene', 'world:cooking/40'),
  ('dom:everyday.cooking', 'obj:microbe', 'world:cooking/40'),
  ('dom:everyday.cooking', 'obj:bacteria', 'world:cooking/40'),
  ('dom:everyday.cooking', 'obj:hand', 'world:cooking/40'),
  ('dom:everyday.cooking', 'obj:bread', 'world:cooking/40'),
  ('dom:everyday.cooking', 'obj:cheese', 'world:cooking/40'),
  ('dom:everyday.cooking', 'obj:butter', 'world:cooking/40');
