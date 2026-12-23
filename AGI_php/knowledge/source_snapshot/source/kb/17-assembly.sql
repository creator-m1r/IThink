-- RCL-сборка: компоненты документа и простые сопряжения граней; геометрию и ограничения строит редактор МИР 4D.
REPLACE INTO rita_value_type (name, help_ru) VALUES ('enum:mate', 'тип сопряжения: coincident или coaxial');
REPLACE INTO rita_enum_value (enum, value, title_ru) VALUES ('mate', 'coincident', 'совпадение плоских граней'), ('mate', 'coaxial', 'соосность цилиндрических граней');
REPLACE INTO rita_command (name, kind, title_ru, help_ru, kernel, ord) VALUES
  ('group', 'scene', 'Компонент сборки', 'сгруппировать уже построенные тела в компонент сборки', 'defineScene.components', 53),
  ('mate', 'transform', 'Сопряжение', 'посадить подвижное тело на неподвижное: coincident или coaxial', 'createMove + live mate', 43);
UPDATE rita_command SET example_ru = 'Компонент: основание, вал', example_rcl = 'group parts=основание,вал' WHERE name = 'group';
UPDATE rita_command SET example_ru = 'Сопряжение вала с втулкой, соосно', example_rcl = 'mate body=вал with=втулка type=coaxial' WHERE name = 'mate';
REPLACE INTO rita_slot (command, slot, type, need, dflt, ord, title_ru) VALUES
  ('group', 'name', 'name', NULL, NULL, 0, 'имя компонента'), ('group', 'parts', 'bodies', 'parts', NULL, 1, 'тела компонента'),
  ('mate', 'body', 'body', 'body', NULL, 0, 'подвижное тело'), ('mate', 'with', 'body', 'with', NULL, 1, 'неподвижное тело'),
  ('mate', 'type', 'enum:mate', 'type', NULL, 2, 'coincident или coaxial'), ('mate', 'face', 'enum:face', NULL, 'top', 3, 'грань неподвижного тела'),
  ('mate', 'other', 'enum:face', NULL, 'bottom', 4, 'грань подвижного тела'), ('mate', 'offset', 'len', NULL, '0', 5, 'зазор вдоль нормали или оси');
REPLACE INTO rita_lexeme (form, concept, w, mode, lang) VALUES
  ('сборка', 'cmd:group', 3.5, 'stem', 'ru'), ('компонент', 'cmd:group', 2, 'stem', 'ru'), ('сгруппируй', 'cmd:group', 3, 'prefix', 'ru'), ('createcomponent', 'cmd:group', 3, 'exact', 'en'),
  ('сопряжение', 'cmd:mate', 3, 'stem', 'ru'), ('посади', 'cmd:mate', 3, 'prefix', 'ru'),
  ('соосно', 'mate:coaxial', 2.5, 'stem', 'ru'), ('совпадение', 'mate:coincident', 2.5, 'stem', 'ru'), ('совмести', 'mate:coincident', 1.5, 'prefix', 'ru');
REPLACE INTO rita_enum_map (concept, enum, value) VALUES ('mate:coaxial', 'mate', 'coaxial'), ('mate:coincident', 'mate', 'coincident');
REPLACE INTO rita_ref_role (command, prep, slot, w) VALUES ('group', 'none', 'parts', 2), ('mate', 'none', 'body', 1), ('mate', 'with', 'with', 2),
  ('mate', 'in', 'with', 2); -- «посади вал в корпус»: неподвижное тело — после «в»
REPLACE INTO rita_weight (feature, target, w) VALUES ('cmd:group', 'cmd:group', 3.5), ('cmd:mate', 'cmd:mate', 3);
