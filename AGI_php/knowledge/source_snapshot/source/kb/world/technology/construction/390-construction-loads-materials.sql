-- Строительство, задача lw-construction-1: нагрузки, материалы и дефекты конструкций.
-- Метка строк — source = 'world:construction/390'. Сведения: СП 20.13330.2016,
-- СП 63.13330.2018, Большая российская энциклопедия и учебные материалы по строительству.

DELETE FROM rita_concept WHERE source = 'world:construction/390';
DELETE FROM rita_relation WHERE source = 'world:construction/390';
DELETE FROM rita_essence WHERE source = 'world:construction/390';
DELETE FROM rita_domain_member WHERE source = 'world:construction/390';
DELETE FROM rita_wordform_exception WHERE lemma = 'геотекстиль' AND gram = 'gen_sg';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:construction_anchor_bolt', 'object', 'болт', 'анкерный', '', 'm', 'kb', 'world:construction/390', 'kb', NULL),
  ('obj:construction_geotextile', 'object', 'текстиль', '', '', 'm', 'kb', 'world:construction/390', 'kb', NULL),
  ('obj:construction_rebar_cage', 'object', 'каркас', 'арматурный', '', 'm', 'kb', 'world:construction/390', 'kb', NULL),
  ('obj:construction_concrete_curing', 'object', 'уход', 'бетонный', '', 'm', 'kb', 'world:construction/390', 'kb', NULL),
  ('obj:construction_concrete_grade', 'object', 'класс', 'бетонный', '', 'm', 'kb', 'world:construction/390', 'kb', NULL),
  ('obj:construction_dead_load', 'object', 'нагрузка', 'постоянный', '', 'f', 'kb', 'world:construction/390', 'kb', NULL),
  ('obj:construction_live_load', 'object', 'нагрузка', 'временный', '', 'f', 'kb', 'world:construction/390', 'kb', NULL),
  ('obj:construction_settlement', 'object', 'осадка', 'строительный', '', 'f', 'kb', 'world:construction/390', 'kb', NULL),
  ('obj:construction_crack', 'object', 'трещина', 'строительный', '', 'f', 'kb', 'world:construction/390', 'kb', NULL),
  ('obj:construction_corrosion', 'object', 'коррозия', 'строительный', '', 'f', 'kb', 'world:construction/390', 'kb', NULL),
  ('obj:construction_shoring', 'object', 'крепление', 'временный', '', 'n', 'kb', 'world:construction/390', 'kb', NULL),
  ('obj:construction_mortar', 'object', 'раствор', 'строительный', '', 'm', 'kb', 'world:construction/390', 'kb', NULL),
  ('obj:construction_cold_joint', 'object', 'шов', 'холодный', '', 'm', 'kb', 'world:construction/390', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:construction_anchor_bolt', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:construction/390', 'kb'),
  ('obj:construction_geotextile', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:construction/390', 'kb'),
  ('obj:construction_rebar_cage', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/390', 'kb'),
  ('obj:construction_concrete_curing', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:construction/390', 'kb'),
  ('obj:construction_concrete_grade', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:construction/390', 'kb'),
  ('obj:construction_dead_load', 'is_a', 'obj:load', NULL, 1, 'kb', 'world:construction/390', 'kb'),
  ('obj:construction_live_load', 'is_a', 'obj:load', NULL, 1, 'kb', 'world:construction/390', 'kb'),
  ('obj:construction_settlement', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:construction/390', 'kb'),
  ('obj:construction_crack', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:construction/390', 'kb'),
  ('obj:construction_corrosion', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:construction/390', 'kb'),
  ('obj:construction_shoring', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/390', 'kb'),
  ('obj:construction_mortar', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:construction/390', 'kb'),
  ('obj:construction_cold_joint', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/390', 'kb'),
  ('obj:construction_anchor_bolt', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/390', 'kb'),
  ('obj:construction_geotextile', 'used_for', 'act:build_houses', NULL, 2, 'kb', 'world:construction/390', 'kb'),
  ('obj:construction_rebar_cage', 'part_of', 'obj:reinforced_concrete', NULL, 1, 'kb', 'world:construction/390', 'kb'),
  ('obj:construction_mortar', 'used_for', 'act:build_houses', NULL, 3, 'kb', 'world:construction/390', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:construction_anchor_bolt', 1, 'essential', 'is_a', 'obj:artifact', 'анкерный болт — крепёжная деталь, закрепляющая конструкцию в основании', 'world:construction/390'),
  ('obj:construction_geotextile', 1, 'essential', 'is_a', 'obj:material', 'текстиль — полотно из синтетических волокон для разделения, фильтрации и армирования грунта', 'world:construction/390'),
  ('obj:construction_rebar_cage', 1, 'essential', 'is_a', 'obj:building_part', 'арматурный каркас — пространственная система стержней внутри железобетонной конструкции', 'world:construction/390'),
  ('obj:construction_concrete_curing', 1, 'essential', 'is_a', 'obj:activity', 'бетонный уход — совокупность мер для сохранения условий твердения бетонной смеси', 'world:construction/390'),
  ('obj:construction_concrete_grade', 1, 'essential', 'is_a', 'obj:notion', 'бетонный класс — обозначение нормируемой прочности бетона на сжатие', 'world:construction/390'),
  ('obj:construction_dead_load', 1, 'essential', 'is_a', 'obj:load', 'постоянная нагрузка — нагрузка, действующая на конструкцию в течение всего расчётного срока', 'world:construction/390'),
  ('obj:construction_live_load', 1, 'essential', 'is_a', 'obj:load', 'временная нагрузка — нагрузка, действующая на конструкцию ограниченное время или меняющаяся по величине', 'world:construction/390'),
  ('obj:construction_settlement', 1, 'essential', 'is_a', 'obj:notion', 'осадка — вертикальное перемещение здания вниз из-за деформации основания', 'world:construction/390'),
  ('obj:construction_crack', 1, 'essential', 'is_a', 'obj:notion', 'строительная трещина — линейный разрыв или разрыв материала конструкции', 'world:construction/390'),
  ('obj:construction_corrosion', 1, 'essential', 'is_a', 'obj:notion', 'строительная коррозия — разрушение материала конструкции под воздействием среды', 'world:construction/390'),
  ('obj:construction_shoring', 1, 'essential', 'is_a', 'obj:building_part', 'временное крепление — конструкция, удерживающая стенки выемки или соседние элементы на время работ', 'world:construction/390'),
  ('obj:construction_mortar', 1, 'essential', 'is_a', 'obj:material', 'строительный раствор — смесь вяжущего, мелкого заполнителя и воды для кладки и отделки', 'world:construction/390'),
  ('obj:construction_cold_joint', 1, 'essential', 'is_a', 'obj:building_part', 'холодный шов — граница между слоями бетона, уложенными с перерывом после начала схватывания', 'world:construction/390'),
  ('obj:construction_anchor_bolt', 2, 'fact', 'fact', '', 'Анкерный болт передаёт усилие от закрепляемой детали в основание.', 'world:construction/390'),
  ('obj:construction_geotextile', 2, 'fact', 'fact', '', 'Геотекстиль пропускает воду и задерживает частицы грунта.', 'world:construction/390'),
  ('obj:construction_rebar_cage', 2, 'fact', 'fact', '', 'Арматурный каркас воспринимает растягивающие усилия в железобетоне.', 'world:construction/390'),
  ('obj:construction_concrete_curing', 2, 'fact', 'fact', '', 'При уходе за бетоном не допускают преждевременного высыхания и замерзания бетона.', 'world:construction/390'),
  ('obj:construction_concrete_grade', 2, 'fact', 'fact', '', 'Класс бетона обозначают буквой B и числовым значением.', 'world:construction/390'),
  ('obj:construction_dead_load', 2, 'fact', 'fact', '', 'Собственный вес конструкции относится к постоянной нагрузке.', 'world:construction/390'),
  ('obj:construction_live_load', 2, 'fact', 'fact', '', 'Нагрузка от людей и временно размещённых предметов относится к временной нагрузке.', 'world:construction/390'),
  ('obj:snow_load', 22, 'fact', 'fact', '', 'Снеговую нагрузку учитывают при расчёте несущих конструкций покрытия.', 'world:construction/390'),
  ('obj:wind_load', 22, 'fact', 'fact', '', 'Ветровая нагрузка зависит от района строительства, высоты и формы здания.', 'world:construction/390'),
  ('obj:construction_settlement', 2, 'fact', 'fact', '', 'Неравномерная осадка может вызвать трещины в стенах и перекрытиях.', 'world:construction/390'),
  ('obj:construction_crack', 2, 'fact', 'fact', '', 'Трещина может возникнуть из-за усадки, перегрузки или неравномерной осадки конструкции.', 'world:construction/390'),
  ('obj:construction_corrosion', 2, 'fact', 'fact', '', 'Коррозия арматуры может уменьшить площадь её сечения и повредить бетон.', 'world:construction/390'),
  ('obj:construction_shoring', 2, 'fact', 'fact', '', 'Временное крепление устанавливают до разработки грунта на опасную глубину.', 'world:construction/390'),
  ('obj:construction_mortar', 2, 'fact', 'fact', '', 'Строительный раствор после твердения соединяет элементы кладки.', 'world:construction/390'),
  ('obj:construction_cold_joint', 2, 'fact', 'fact', '', 'Холодный шов может снизить монолитность бетонной конструкции.', 'world:construction/390'),
  ('obj:construction_anchor_bolt', 3, 'fact', 'fact', '', 'Анкерные болты применяют для крепления оборудования и конструкций к бетону.', 'world:construction/390'),
  ('obj:construction_geotextile', 3, 'fact', 'fact', '', 'Геотекстиль применяют в дорожном строительстве и дренажных системах.', 'world:construction/390'),
  ('obj:construction_rebar_cage', 3, 'fact', 'fact', '', 'Стержни каркаса соединяют вязкой проволокой или сваркой.', 'world:construction/390'),
  ('obj:construction_concrete_curing', 3, 'fact', 'fact', '', 'Уход за бетоном продолжают до достижения бетоном требуемой прочности.', 'world:construction/390'),
  ('obj:construction_concrete_grade', 3, 'fact', 'fact', '', 'Чем выше класс бетона, тем выше его нормируемая прочность на сжатие.', 'world:construction/390'),
  ('obj:construction_dead_load', 3, 'fact', 'fact', '', 'Постоянную нагрузку определяют по массе конструкций и неподвижных частей здания.', 'world:construction/390'),
  ('obj:construction_live_load', 3, 'fact', 'fact', '', 'Временную нагрузку учитывают при выборе сечений и армирования конструкций.', 'world:construction/390'),
  ('obj:snow_load', 23, 'fact', 'fact', '', 'Снеговая нагрузка может быть неравномерной на скатной или сложной кровле.', 'world:construction/390'),
  ('obj:wind_load', 23, 'fact', 'fact', '', 'Ветровое воздействие может вызывать как давление на здание, так и его отсос.', 'world:construction/390'),
  ('obj:construction_settlement', 3, 'fact', 'fact', '', 'Величину осадки определяют по расчёту деформаций грунтового основания.', 'world:construction/390'),
  ('obj:construction_crack', 3, 'fact', 'fact', '', 'Ширина и расположение трещины помогают оценивать состояние конструкции.', 'world:construction/390'),
  ('obj:construction_corrosion', 3, 'fact', 'fact', '', 'Вода и агрессивные вещества ускоряют коррозию строительных материалов.', 'world:construction/390'),
  ('obj:construction_shoring', 3, 'fact', 'fact', '', 'Временное крепление снимают после устройства постоянной конструкции или обратной засыпки.', 'world:construction/390'),
  ('obj:construction_mortar', 3, 'fact', 'fact', '', 'Состав строительного раствора выбирают с учётом назначения кладки и условий эксплуатации.', 'world:construction/390'),
  ('obj:construction_cold_joint', 3, 'fact', 'fact', '', 'Холодный шов устраняют или учитывают в проекте при возобновлении бетонирования.', 'world:construction/390');


REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.construction', 'obj:construction_anchor_bolt', 'world:construction/390'),
  ('dom:technology.construction', 'obj:construction_geotextile', 'world:construction/390'),
  ('dom:technology.construction', 'obj:construction_rebar_cage', 'world:construction/390'),
  ('dom:technology.construction', 'obj:construction_concrete_curing', 'world:construction/390'),
  ('dom:technology.construction', 'obj:construction_concrete_grade', 'world:construction/390'),
  ('dom:technology.construction', 'obj:construction_dead_load', 'world:construction/390'),
  ('dom:technology.construction', 'obj:construction_live_load', 'world:construction/390'),
  ('dom:technology.construction', 'obj:snow_load', 'world:construction/390'),
  ('dom:technology.construction', 'obj:wind_load', 'world:construction/390'),
  ('dom:technology.construction', 'obj:construction_settlement', 'world:construction/390'),
  ('dom:technology.construction', 'obj:construction_crack', 'world:construction/390'),
  ('dom:technology.construction', 'obj:construction_corrosion', 'world:construction/390'),
  ('dom:technology.construction', 'obj:construction_shoring', 'world:construction/390'),
  ('dom:technology.construction', 'obj:construction_mortar', 'world:construction/390'),
  ('dom:technology.construction', 'obj:construction_cold_joint', 'world:construction/390');
