-- Медицина: помощь и гигиена (справочно) — средства первой помощи, служба вызова и повседневная гигиена.
-- Только справочно (Rita/docs/23-SAFETY.md): что это и для чего применяют; без доз, схем лечения и назначений.
-- Понятия первой помощи, травм, аптечки, гигиены и чистки зубов уже созданы ветвями (world:medicine/20,
-- world:medicine/50, world:medicine/60, world:everyday, world:transport/70) — здесь они используются, дополняются
-- связями и делаются членами области; заново создаются только недостающие средства помощи и гигиены.
-- Метка строк — source = 'world:medicine/70'; договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.

DELETE FROM rita_concept WHERE source = 'world:medicine/70';
DELETE FROM rita_relation WHERE source = 'world:medicine/70';
DELETE FROM rita_essence WHERE source = 'world:medicine/70';
DELETE FROM rita_domain_member WHERE source = 'world:medicine/70';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:medical_mask', 'object', 'маска', 'медицинский', '', 'f', 'kb', 'world:medicine/70', 'kb', NULL),
  ('obj:medical_gloves', 'object', 'перчатка', 'медицинский', '', 'f', 'kb', 'world:medicine/70', 'kb', NULL),
  ('obj:cotton_wool', 'object', 'вата', '', '', 'f', 'kb', 'world:medicine/70', 'kb', NULL),
  ('obj:gauze_napkin', 'object', 'салфетка', 'марлевый', '', 'f', 'kb', 'world:medicine/70', 'kb', NULL),
  ('obj:heating_pad', 'object', 'грелка', '', '', 'f', 'kb', 'world:medicine/70', 'kb', NULL),
  ('obj:emergency_call', 'object', 'вызов', '', 'помощь:gen_sg', 'm', 'kb', 'world:medicine/70', 'kb', NULL),
  ('obj:toothpaste', 'object', 'паста', 'зубной', '', 'f', 'kb', 'world:medicine/70', 'kb', NULL),
  ('obj:towel', 'object', 'полотенце', '', '', 'n', 'kb', 'world:medicine/70', 'kb', NULL),
  ('obj:hair_brush', 'object', 'расчёска', '', '', 'f', 'kb', 'world:medicine/70', 'kb', NULL),
  ('obj:face_washing', 'object', 'умывание', '', '', 'n', 'kb', 'world:medicine/70', 'kb', NULL),
  ('obj:hair_washing', 'object', 'мытьё', '', 'голова:gen_sg', 'n', 'kb', 'world:medicine/70', 'kb', NULL),
  ('obj:room_airing', 'object', 'проветривание', '', '', 'n', 'kb', 'world:medicine/70', 'kb', NULL),
  ('obj:wet_cleaning', 'object', 'уборка', 'влажный', '', 'f', 'kb', 'world:medicine/70', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:medical_mask', 'is_a', 'obj:medical_supply', NULL, 1, 'kb', 'world:medicine/70', 'kb'),
  ('obj:medical_mask', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:medicine/70', 'kb'),
  ('obj:medical_gloves', 'is_a', 'obj:medical_supply', NULL, 1, 'kb', 'world:medicine/70', 'kb'),
  ('obj:medical_gloves', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:medicine/70', 'kb'),
  ('obj:cotton_wool', 'is_a', 'obj:medical_supply', NULL, 1, 'kb', 'world:medicine/70', 'kb'),
  ('obj:cotton_wool', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:medicine/70', 'kb'),
  ('obj:gauze_napkin', 'is_a', 'obj:medical_supply', NULL, 1, 'kb', 'world:medicine/70', 'kb'),
  ('obj:gauze_napkin', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:medicine/70', 'kb'),
  ('obj:heating_pad', 'is_a', 'obj:medical_supply', NULL, 1, 'kb', 'world:medicine/70', 'kb'),
  ('obj:heating_pad', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:medicine/70', 'kb'),
  ('obj:emergency_call', 'is_a', 'act:action', NULL, 1, 'kb', 'world:medicine/70', 'kb'),
  ('obj:emergency_call', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:medicine/70', 'kb'),
  ('obj:emergency_call', 'used_for', 'act:call', NULL, 3, 'kb', 'world:medicine/70', 'kb'),
  ('obj:toothpaste', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:medicine/70', 'kb'),
  ('obj:toothpaste', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:medicine/70', 'kb'),
  ('obj:towel', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:medicine/70', 'kb'),
  ('obj:towel', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:medicine/70', 'kb'),
  ('obj:hair_brush', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:medicine/70', 'kb'),
  ('obj:hair_brush', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:medicine/70', 'kb'),
  ('obj:face_washing', 'is_a', 'obj:hygiene', NULL, 1, 'kb', 'world:medicine/70', 'kb'),
  ('obj:face_washing', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:medicine/70', 'kb'),
  ('obj:hair_washing', 'is_a', 'obj:hygiene', NULL, 1, 'kb', 'world:medicine/70', 'kb'),
  ('obj:hair_washing', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:medicine/70', 'kb'),
  ('obj:room_airing', 'is_a', 'obj:hygiene', NULL, 1, 'kb', 'world:medicine/70', 'kb'),
  ('obj:room_airing', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:medicine/70', 'kb'),
  ('obj:wet_cleaning', 'is_a', 'obj:hygiene', NULL, 1, 'kb', 'world:medicine/70', 'kb'),
  ('obj:wet_cleaning', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:medicine/70', 'kb'),
  ('obj:teeth_brushing', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:medicine/70', 'kb'),
  ('obj:hand_washing', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:medicine/70', 'kb'),
  ('obj:soap', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:medicine/70', 'kb'),
  ('obj:toothbrush', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:medicine/70', 'kb'),
  ('obj:emergency_number', 'used_for', 'act:help_people', NULL, 3, 'kb', 'world:medicine/70', 'kb'),
  ('obj:first_aid_kit', 'has_part', 'obj:medical_mask', 1, 6, 'kb', 'world:medicine/70', 'kb'),
  ('obj:first_aid_kit', 'has_part', 'obj:medical_gloves', 1, 7, 'kb', 'world:medicine/70', 'kb'),
  ('obj:first_aid_kit', 'has_part', 'obj:cotton_wool', 1, 8, 'kb', 'world:medicine/70', 'kb'),
  ('obj:first_aid_kit', 'has_part', 'obj:gauze_napkin', 1, 9, 'kb', 'world:medicine/70', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:medical_mask', 1, 'essential', 'is_a', 'obj:medical_supply', 'медицинская маска — повязка из нескольких слоёв материала, которая закрывает рот и нос и задерживает капли и пыль', 'world:medicine/70'),
  ('obj:medical_mask', 2, 'fact', 'fact', '', 'Медицинскую маску надевают на лицо и закрепляют завязками или резинкой.', 'world:medicine/70'),
  ('obj:medical_gloves', 1, 'essential', 'is_a', 'obj:medical_supply', 'медицинская перчатка — тонкая защитная перчатка, которую надевают на руки при оказании помощи и уходе', 'world:medicine/70'),
  ('obj:medical_gloves', 2, 'fact', 'fact', '', 'Медицинские перчатки бывают латексными, нитриловыми и виниловыми.', 'world:medicine/70'),
  ('obj:cotton_wool', 1, 'essential', 'is_a', 'obj:medical_supply', 'вата — волокнистый материал из хлопка, который применяют для очистки кожи и изготовления тампонов', 'world:medicine/70'),
  ('obj:cotton_wool', 2, 'fact', 'fact', '', 'Вату выпускают в виде рулона или небольших комков.', 'world:medicine/70'),
  ('obj:gauze_napkin', 1, 'essential', 'is_a', 'obj:medical_supply', 'марлевая салфетка — небольшой кусок марли, которым закрывают рану и очищают кожу', 'world:medicine/70'),
  ('obj:gauze_napkin', 2, 'fact', 'fact', '', 'Марля — лёгкая хлопковая ткань с редким переплетением нитей.', 'world:medicine/70'),
  ('obj:heating_pad', 1, 'essential', 'is_a', 'obj:medical_supply', 'грелка — сосуд или подушка для местного согревания тела', 'world:medicine/70'),
  ('obj:heating_pad', 2, 'fact', 'fact', '', 'Грелку наполняют тёплой водой и закрывают крышкой.', 'world:medicine/70'),
  ('obj:emergency_call', 1, 'essential', 'is_a', 'act:action', 'вызов помощи — действие, которым при серьёзной травме или внезапной болезни зовут скорую помощь по номеру 112 или 103', 'world:medicine/70'),
  ('obj:emergency_call', 2, 'fact', 'fact', '', 'При вызове скорой помощи сообщают адрес, что случилось и состояние пострадавшего.', 'world:medicine/70'),
  ('obj:toothpaste', 1, 'essential', 'is_a', 'obj:thing', 'зубная паста — средство для чистки зубов, которое помогает удалять налёт и остатки пищи', 'world:medicine/70'),
  ('obj:toothpaste', 2, 'fact', 'fact', '', 'Зубную пасту выдавливают на щётку и чистят ею зубы.', 'world:medicine/70'),
  ('obj:towel', 1, 'essential', 'is_a', 'obj:thing', 'полотенце — изделие из мягкой впитывающей ткани, которым вытирают тело и руки после мытья', 'world:medicine/70'),
  ('obj:towel', 2, 'fact', 'fact', '', 'Полотенца делают из хлопка, льна или махровой ткани.', 'world:medicine/70'),
  ('obj:hair_brush', 1, 'essential', 'is_a', 'obj:thing', 'расчёска — предмет с зубьями для расчёсывания и ухода за волосами', 'world:medicine/70'),
  ('obj:hair_brush', 2, 'fact', 'fact', '', 'Расчёски делают из дерева, металла или пластмассы.', 'world:medicine/70'),
  ('obj:face_washing', 1, 'essential', 'is_a', 'obj:hygiene', 'умывание — гигиеническое действие, при котором лицо очищают водой', 'world:medicine/70'),
  ('obj:face_washing', 2, 'fact', 'fact', '', 'Умывание удаляет с кожи пыль и выделения.', 'world:medicine/70'),
  ('obj:hair_washing', 1, 'essential', 'is_a', 'obj:hygiene', 'мытьё головы — гигиеническое действие, при котором волосы очищают водой с мылом или шампунем', 'world:medicine/70'),
  ('obj:hair_washing', 2, 'fact', 'fact', '', 'Волосы моют тёплой водой и затем высушивают полотенцем.', 'world:medicine/70'),
  ('obj:room_airing', 1, 'essential', 'is_a', 'obj:hygiene', 'проветривание — гигиеническое действие, при котором воздух в помещении заменяют свежим', 'world:medicine/70'),
  ('obj:room_airing', 2, 'fact', 'fact', '', 'Проветривание уменьшает в помещении количество пыли и болезнетворных микробов.', 'world:medicine/70'),
  ('obj:wet_cleaning', 1, 'essential', 'is_a', 'obj:hygiene', 'влажная уборка — гигиеническое действие, при котором поверхности протирают влажной тряпкой', 'world:medicine/70'),
  ('obj:wet_cleaning', 2, 'fact', 'fact', '', 'При влажной уборке пыль и грязь собирают на тряпку, а не поднимают в воздух.', 'world:medicine/70'),
  ('obj:first_aid', 3, 'fact', 'fact', '', 'При серьёзной травме или внезапной болезни вызывают скорую помощь по номеру 112 или 103.', 'world:medicine/70');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.medicine', 'obj:medical_mask', 'world:medicine/70'),
  ('dom:science.medicine', 'obj:medical_gloves', 'world:medicine/70'),
  ('dom:science.medicine', 'obj:cotton_wool', 'world:medicine/70'),
  ('dom:science.medicine', 'obj:gauze_napkin', 'world:medicine/70'),
  ('dom:science.medicine', 'obj:heating_pad', 'world:medicine/70'),
  ('dom:science.medicine', 'obj:emergency_call', 'world:medicine/70'),
  ('dom:science.medicine', 'obj:toothpaste', 'world:medicine/70'),
  ('dom:science.medicine', 'obj:towel', 'world:medicine/70'),
  ('dom:science.medicine', 'obj:hair_brush', 'world:medicine/70'),
  ('dom:science.medicine', 'obj:face_washing', 'world:medicine/70'),
  ('dom:science.medicine', 'obj:hair_washing', 'world:medicine/70'),
  ('dom:science.medicine', 'obj:room_airing', 'world:medicine/70'),
  ('dom:science.medicine', 'obj:wet_cleaning', 'world:medicine/70'),
  ('dom:science.medicine', 'obj:hand_washing', 'world:medicine/70'),
  ('dom:science.medicine', 'obj:soap', 'world:medicine/70'),
  ('dom:science.medicine', 'obj:toothbrush', 'world:medicine/70');
