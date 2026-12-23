-- Строительство, задача lw-construction-33: дополнительные значения и связи существующих понятий.
-- Источники: Большая российская энциклопедия, статьи «Строительство», «Лестница», «Бетон»;
-- СП 70.13330.2012 и учебные материалы по технологии строительства.

DELETE FROM rita_relation WHERE source = 'world:construction/710';
DELETE FROM rita_essence WHERE source = 'world:construction/710';
DELETE FROM rita_domain_member WHERE source = 'world:construction/710';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:construction_fire_partition', 'has_quality', 'obj:stability', NULL, 1, 'kb', 'world:construction/710', 'kb'),
  ('obj:construction_seismic_joint', 'has_quality', 'obj:stability', NULL, 2, 'kb', 'world:construction/710', 'kb'),
  ('obj:construction_stair_flight', 'has_quality', 'obj:stability', NULL, 3, 'kb', 'world:construction/710', 'kb'),
  ('obj:construction_concrete_mixer', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:construction/710', 'kb'),
  ('obj:construction_vibrator', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:construction/710', 'kb'),
  ('obj:construction_pile_driver', 'made_of', 'obj:steel', NULL, 3, 'kb', 'world:construction/710', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:construction_fire_partition', 3, 'fact', 'fact', '', 'Противопожарная перегородка сохраняет огнестойкость в течение установленного времени.', 'world:construction/710'),
  ('obj:construction_fire_partition', 4, 'fact', 'fact', '', 'Противопожарная перегородка разделяет помещения внутри здания.', 'world:construction/710'),
  ('obj:construction_seismic_joint', 3, 'fact', 'fact', '', 'Сейсмический шов допускает независимое перемещение частей здания.', 'world:construction/710'),
  ('obj:construction_seismic_joint', 4, 'fact', 'fact', '', 'Сейсмический шов уменьшает передачу деформаций между частями здания.', 'world:construction/710'),
  ('obj:construction_stair_flight', 3, 'fact', 'fact', '', 'Лестничный марш соединяет два уровня здания ступенями.', 'world:construction/710'),
  ('obj:construction_stair_flight', 4, 'fact', 'fact', '', 'Лестничный марш опирается на площадки или несущие стены.', 'world:construction/710'),
  ('obj:construction_concrete_mixer', 3, 'fact', 'fact', '', 'Бетонный смеситель перемешивает вяжущее, заполнители и воду.', 'world:construction/710'),
  ('obj:construction_concrete_mixer', 4, 'fact', 'fact', '', 'Бетонный смеситель подготавливает однородную бетонную смесь.', 'world:construction/710'),
  ('obj:construction_vibrator', 3, 'fact', 'fact', '', 'Строительный вибратор удаляет часть воздуха из уложенной бетонной смеси.', 'world:construction/710'),
  ('obj:construction_vibrator', 4, 'fact', 'fact', '', 'Строительный вибратор повышает плотность бетонной смеси.', 'world:construction/710'),
  ('obj:construction_surveying', 3, 'fact', 'fact', '', 'Геодезическая разбивка задаёт положение осей и отметок будущего здания.', 'world:construction/710'),
  ('obj:construction_surveying', 4, 'fact', 'fact', '', 'Геодезическую разбивку выполняют по проектным данным.', 'world:construction/710'),
  ('obj:construction_site_plan', 3, 'fact', 'fact', '', 'Генеральный план определяет размещение объектов на строительной площадке.', 'world:construction/710'),
  ('obj:construction_site_plan', 4, 'fact', 'fact', '', 'Генеральный план показывает подъездные дороги и инженерные сети.', 'world:construction/710'),
  ('obj:construction_pile_driver', 3, 'fact', 'fact', '', 'Копровая установка удерживает сваю перед её погружением.', 'world:construction/710'),
  ('obj:construction_pile_driver', 4, 'fact', 'fact', '', 'Копровая установка передаёт свае усилие удара, вибрации или вдавливания.', 'world:construction/710'),
  ('obj:construction_anchor_bolt', 4, 'fact', 'fact', '', 'Анкерный болт закрепляют в бетоне или другом основании.', 'world:construction/710'),
  ('obj:construction_anchor_bolt', 5, 'fact', 'fact', '', 'Анкерный болт соединяет закрепляемую деталь с основанием.', 'world:construction/710'),
  ('obj:construction_geotextile', 4, 'fact', 'fact', '', 'Геотекстиль разделяет слои грунта и препятствует их смешению.', 'world:construction/710'),
  ('obj:construction_geotextile', 5, 'fact', 'fact', '', 'Геотекстиль применяют в дренажных и дорожных конструкциях.', 'world:construction/710'),
  ('obj:construction_mortar', 4, 'fact', 'fact', '', 'Строительный раствор заполняет швы между элементами кладки.', 'world:construction/710'),
  ('obj:construction_mortar', 5, 'fact', 'fact', '', 'Строительный раствор после твердения передаёт усилия между элементами кладки.', 'world:construction/710'),
  ('obj:construction_concrete_curing', 4, 'fact', 'fact', '', 'Уход за бетоном поддерживает влажность и температуру, необходимые для твердения.', 'world:construction/710'),
  ('obj:construction_concrete_curing', 5, 'fact', 'fact', '', 'Уход за бетоном начинают после укладки и уплотнения бетонной смеси.', 'world:construction/710');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.construction', 'obj:construction_fire_partition', 'world:construction/710'),
  ('dom:technology.construction', 'obj:construction_seismic_joint', 'world:construction/710'),
  ('dom:technology.construction', 'obj:construction_stair_flight', 'world:construction/710'),
  ('dom:technology.construction', 'obj:construction_concrete_mixer', 'world:construction/710'),
  ('dom:technology.construction', 'obj:construction_vibrator', 'world:construction/710'),
  ('dom:technology.construction', 'obj:construction_surveying', 'world:construction/710'),
  ('dom:technology.construction', 'obj:construction_site_plan', 'world:construction/710'),
  ('dom:technology.construction', 'obj:construction_pile_driver', 'world:construction/710'),
  ('dom:technology.construction', 'obj:construction_anchor_bolt', 'world:construction/710'),
  ('dom:technology.construction', 'obj:construction_geotextile', 'world:construction/710'),
  ('dom:technology.construction', 'obj:construction_mortar', 'world:construction/710'),
  ('dom:technology.construction', 'obj:construction_concrete_curing', 'world:construction/710');
