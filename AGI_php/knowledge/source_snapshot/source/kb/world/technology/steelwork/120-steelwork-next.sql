-- Металлоконструкции: узлы каркаса, сборочные единицы и операции изготовления.
-- Метка строк — source = 'world:steelwork/120'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: СП 16.13330.2017 «Стальные конструкции»; ГОСТ 23118-2019 «Конструкции стальные строительные».

DELETE FROM rita_concept WHERE source = 'world:steelwork/120';
DELETE FROM rita_relation WHERE source = 'world:steelwork/120';
DELETE FROM rita_essence WHERE source = 'world:steelwork/120';
DELETE FROM rita_domain_member WHERE source = 'world:steelwork/120';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:steel_roof_frame', 'object', 'каркас', 'стальной кровельный', '', 'm', 'kb', 'world:steelwork/120', 'kb', NULL),
  ('obj:steel_floor_frame', 'object', 'каркас', 'стальной', 'перекрытие:gen_sg', 'm', 'kb', 'world:steelwork/120', 'kb', NULL),
  ('obj:steel_lattice_panel', 'object', 'панель', 'стальной решётчатый', '', 'f', 'kb', 'world:steelwork/120', 'kb', NULL),
  ('obj:steel_shell_roof', 'object', 'оболочка', 'стальной', '', 'f', 'kb', 'world:steelwork/120', 'kb', NULL),
  ('obj:steel_cantilever', 'object', 'элемент', 'стальной консольный', '', 'm', 'kb', 'world:steelwork/120', 'kb', NULL),
  ('obj:steel_joint_plate', 'object', 'накладка', 'соединительный', '', 'f', 'kb', 'world:steelwork/120', 'kb', NULL),
  ('obj:steel_bolted_joint', 'object', 'соединение', 'болтовой', '', 'n', 'kb', 'world:steelwork/120', 'kb', NULL),
  ('obj:steel_welded_joint', 'object', 'соединение', 'сварной', '', 'n', 'kb', 'world:steelwork/120', 'kb', NULL),
  ('obj:steel_assembly_unit', 'object', 'единица', 'сборочный', '', 'f', 'kb', 'world:steelwork/120', 'kb', NULL),
  ('obj:steel_shop_welding', 'object', 'сварка', 'заводской', '', 'f', 'kb', 'world:steelwork/120', 'kb', NULL),
  ('obj:steel_profile_bending', 'object', 'гибка', 'профильный', '', 'f', 'kb', 'world:steelwork/120', 'kb', NULL),
  ('obj:steel_hole_drilling', 'object', 'сверление', '', 'отверстие:gen_pl', 'n', 'kb', 'world:steelwork/120', 'kb', NULL),
  ('obj:steel_surface_inspection', 'object', 'контроль', 'поверхности стальной', '', 'm', 'kb', 'world:steelwork/120', 'kb', NULL),
  ('obj:steel_design_scheme', 'object', 'схема', 'расчётный стальной', '', 'f', 'kb', 'world:steelwork/120', 'kb', NULL),
  ('obj:steel_load_path', 'object', 'путь', 'передачи нагрузки', '', 'm', 'kb', 'world:steelwork/120', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:steel_roof_frame', 'is_a', 'obj:construction', NULL, 1, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_floor_frame', 'is_a', 'obj:construction', NULL, 1, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_lattice_panel', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_shell_roof', 'is_a', 'obj:construction', NULL, 1, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_cantilever', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_joint_plate', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_bolted_joint', 'is_a', 'obj:construction', NULL, 1, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_welded_joint', 'is_a', 'obj:construction', NULL, 1, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_assembly_unit', 'is_a', 'obj:construction', NULL, 1, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_shop_welding', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_profile_bending', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_hole_drilling', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_surface_inspection', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_design_scheme', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_load_path', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_roof_frame', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_floor_frame', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_lattice_panel', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_shell_roof', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_cantilever', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_joint_plate', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_bolted_joint', 'has_part', 'obj:anchor_bolt', NULL, 1, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_welded_joint', 'has_part', 'obj:welded_structure', NULL, 1, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_assembly_unit', 'has_part', 'obj:part', NULL, 1, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_roof_frame', 'has_part', 'obj:purlin', NULL, 1, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_floor_frame', 'has_part', 'obj:steel_girder', NULL, 1, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_lattice_panel', 'part_of', 'obj:steel_roof_frame', NULL, 1, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_cantilever', 'part_of', 'obj:steel_floor_frame', NULL, 1, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_joint_plate', 'part_of', 'obj:steel_bolted_joint', NULL, 1, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_roof_frame', 'used_for', 'act:build_houses', NULL, 3, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_floor_frame', 'used_for', 'act:build_houses', NULL, 3, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_shell_roof', 'used_for', 'act:build_houses', NULL, 3, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_shop_welding', 'used_for', 'act:make_things', NULL, 2, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_profile_bending', 'used_for', 'act:process', NULL, 2, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_hole_drilling', 'used_for', 'act:process', NULL, 2, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_surface_inspection', 'used_for', 'act:test', NULL, 2, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_design_scheme', 'used_for', 'act:design', NULL, 2, 'kb', 'world:steelwork/120', 'kb'),
  ('obj:steel_load_path', 'used_for', 'act:design', NULL, 2, 'kb', 'world:steelwork/120', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:steel_roof_frame', 1, 'essential', 'is_a', 'obj:construction', 'стальной кровельный каркас — система балок, ферм и связей, поддерживающая кровлю здания', 'world:steelwork/120 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:steel_floor_frame', 1, 'essential', 'is_a', 'obj:construction', 'стальной каркас перекрытия — система балок и связей, передающая нагрузку от перекрытия на опоры', 'world:steelwork/120 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:steel_lattice_panel', 1, 'essential', 'is_a', 'obj:part', 'стальная решётчатый панель — плоский элемент из пересекающихся стержней, работающий как часть каркаса', 'world:steelwork/120 — ГОСТ 23118-2019 «Конструкции стальные строительные»'),
  ('obj:steel_shell_roof', 1, 'essential', 'is_a', 'obj:construction', 'стальная оболочка покрытия — тонкостранственная пространственная конструкция, передающая нагрузку по криволинейной поверхности', 'world:steelwork/120 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:steel_cantilever', 1, 'essential', 'is_a', 'obj:part', 'стальной консольный элемент — элемент, закреплённый одним концом и свободный на другом', 'world:steelwork/120 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:steel_joint_plate', 1, 'essential', 'is_a', 'obj:part', 'соединительная накладка — стальная пластина, соединяющая элементы внахлёст болтами или сваркой', 'world:steelwork/120 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:steel_bolted_joint', 1, 'essential', 'is_a', 'obj:construction', 'болтовое соединение — соединение деталей с помощью болтов, гаек и контактных поверхностей', 'world:steelwork/120 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:steel_welded_joint', 1, 'essential', 'is_a', 'obj:construction', 'сварное соединение — неразъёмное соединение деталей, образованное сваркой', 'world:steelwork/120 — ГОСТ 23118-2019 «Конструкции стальные строительные»'),
  ('obj:steel_assembly_unit', 1, 'essential', 'is_a', 'obj:construction', 'сборочная единица металлоконструкции — часть изделия, собранная из деталей и устанавливаемая как одно целое', 'world:steelwork/120 — ГОСТ 23118-2019 «Конструкции стальные строительные»'),
  ('obj:steel_shop_welding', 1, 'essential', 'is_a', 'obj:activity', 'заводская сварка — соединение деталей в цехе до отправки металлоконструкции на монтаж', 'world:steelwork/120 — ГОСТ 23118-2019 «Конструкции стальные строительные»'),
  ('obj:steel_profile_bending', 1, 'essential', 'is_a', 'obj:activity', 'профильная гибка — изменение формы металлического профиля давлением без удаления материала', 'world:steelwork/120 — ГОСТ 23118-2019 «Конструкции стальные строительные»'),
  ('obj:steel_hole_drilling', 1, 'essential', 'is_a', 'obj:activity', 'Сверление отверстий — получение круглых отверстий режущим инструментом в металлической детали', 'world:steelwork/120 — ГОСТ 23118-2019 «Конструкции стальные строительные»'),
  ('obj:steel_surface_inspection', 1, 'essential', 'is_a', 'obj:activity', 'поверхности стальной контроль — проверка поверхности детали на загрязнения, дефекты и подготовку к покрытию', 'world:steelwork/120 — ГОСТ 9.402-2004 «Покрытия лакокрасочные»'),
  ('obj:steel_design_scheme', 1, 'essential', 'is_a', 'obj:notion', 'расчётная стальная схема — упрощённое представление конструкции, по которому определяют усилия и перемещения', 'world:steelwork/120 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:steel_load_path', 1, 'essential', 'is_a', 'obj:notion', 'передачи нагрузки путь — последовательность элементов, по которой нагрузка проходит от места приложения к основанию', 'world:steelwork/120 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:steel_bolted_joint', 2, 'fact', 'fact', '', 'Болтовое соединение можно разобрать без разрушения соединяемых деталей.', 'world:steelwork/120 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:steel_welded_joint', 2, 'fact', 'fact', '', 'Сварное соединение передаёт усилия через сварной шов и прилегающую зону металла.', 'world:steelwork/120 — ГОСТ 23118-2019 «Конструкции стальные строительные»'),
  ('obj:steel_load_path', 2, 'fact', 'fact', '', 'При расчёте конструкции проверяют непрерывность пути передачи нагрузки между элементами и опорами.', 'world:steelwork/120 — СП 16.13330.2017 «Стальные конструкции»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.steelwork', 'obj:steel_roof_frame', 'world:steelwork/120'),
  ('dom:technology.steelwork', 'obj:steel_floor_frame', 'world:steelwork/120'),
  ('dom:technology.steelwork', 'obj:steel_lattice_panel', 'world:steelwork/120'),
  ('dom:technology.steelwork', 'obj:steel_shell_roof', 'world:steelwork/120'),
  ('dom:technology.steelwork', 'obj:steel_cantilever', 'world:steelwork/120'),
  ('dom:technology.steelwork', 'obj:steel_joint_plate', 'world:steelwork/120'),
  ('dom:technology.steelwork', 'obj:steel_bolted_joint', 'world:steelwork/120'),
  ('dom:technology.steelwork', 'obj:steel_welded_joint', 'world:steelwork/120'),
  ('dom:technology.steelwork', 'obj:steel_assembly_unit', 'world:steelwork/120'),
  ('dom:technology.steelwork', 'obj:steel_shop_welding', 'world:steelwork/120'),
  ('dom:technology.steelwork', 'obj:steel_profile_bending', 'world:steelwork/120'),
  ('dom:technology.steelwork', 'obj:steel_hole_drilling', 'world:steelwork/120'),
  ('dom:technology.steelwork', 'obj:steel_surface_inspection', 'world:steelwork/120'),
  ('dom:technology.steelwork', 'obj:steel_design_scheme', 'world:steelwork/120'),
  ('dom:technology.steelwork', 'obj:steel_load_path', 'world:steelwork/120');
