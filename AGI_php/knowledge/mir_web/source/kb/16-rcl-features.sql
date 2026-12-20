-- RCL-функции редактора: косметическая метрическая резьба хранится в документе и отображается на чертеже.
REPLACE INTO rita_command (name, kind, title_ru, help_ru, kernel, ord) VALUES
  ('thread', 'feature', 'Резьба', 'метрическая ISO: косметическая на чертеже или реальная наружная на отдельном валу (mode=modeled)', 'createThread / modeledThread', 27);
REPLACE INTO rita_value_type (name, help_ru) VALUES ('enum:threadmode', 'вид резьбы: cosmetic или modeled'), ('enum:threadhand', 'направление резьбы: right или left');
REPLACE INTO rita_enum_value (enum, value, title_ru) VALUES ('threadmode', 'cosmetic', 'косметическая'), ('threadmode', 'modeled', 'модельная');
REPLACE INTO rita_enum_value (enum, value, title_ru) VALUES ('threadhand', 'right', 'правая'), ('threadhand', 'left', 'левая');
REPLACE INTO rita_slot (command, slot, type, need, dflt, ord, title_ru) VALUES
  ('thread', 'body', 'body', 'body', NULL, 0, 'тело вала'), ('thread', 'size', 'thread', 'size', NULL, 1, 'номинальный размер M'),
  ('thread', 'd', 'len', 'size', NULL, 2, 'диаметр, если номинальный размер не указан'), ('thread', 'pitch', 'len', NULL, NULL, 3, 'шаг (нет — крупный шаг ISO)'),
  ('thread', 'length', 'len', NULL, NULL, 4, 'длина резьбы'), ('thread', 'from', 'enum:face', NULL, 'top', 5, 'от какого торца: top или bottom'),
  ('thread', 'mode', 'enum:threadmode', NULL, 'cosmetic', 6, 'cosmetic или modeled'), ('thread', 'handed', 'enum:threadhand', NULL, 'right', 7, 'направление витка');
REPLACE INTO rita_lexeme (form, concept, w, mode, lang) VALUES
  ('резьба', 'cmd:thread', 3.5, 'stem', 'ru'), ('нарезать', 'cmd:thread', 3, 'prefix', 'ru'),
  ('нарежь', 'cmd:thread', 3, 'prefix', 'ru'), ('косметическая резьба', 'cmd:thread', 4, 'stem', 'ru');
REPLACE INTO rita_lexeme (form, concept, w, mode, lang) VALUES
  ('модельная резьба', 'threadmode:modeled', 3, 'stem', 'ru'), ('настоящая резьба', 'threadmode:modeled', 2, 'stem', 'ru'),
  ('левая резьба', 'handed:left', 2, 'stem', 'ru');
REPLACE INTO rita_enum_map (concept, enum, value) VALUES ('threadmode:modeled', 'threadmode', 'modeled'), ('handed:left', 'threadhand', 'left');
REPLACE INTO rita_cue_slot (cue, command, slot, w) VALUES
  ('cue:diam', 'thread', 'd', 2.5), ('cue:len', 'thread', 'length', 3), ('cue:depth', 'thread', 'length', 2), ('cue:thread', 'thread', 'size', 3);
REPLACE INTO rita_weight (feature, target, w) VALUES ('cmd:thread', 'cmd:thread', 3.5);
UPDATE rita_command SET example_ru = 'Резьба M10 длиной 20 на валу', example_rcl = 'thread body=вал size=M10 length=20' WHERE name = 'thread';
