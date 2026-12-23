-- Repair topology: verified design moves and Orlov's wrong-to-right examples.
CREATE TABLE IF NOT EXISTS rita_repair_topology (
  id           VARCHAR(50) NOT NULL PRIMARY KEY,
  failure_kind VARCHAR(40) NOT NULL,
  guard_cond   VARCHAR(160) NOT NULL DEFAULT '',
  op_code      VARCHAR(40) NOT NULL,
  params_json  TEXT NOT NULL,
  why_ru       TEXT NOT NULL,
  source       VARCHAR(80) NOT NULL
);

REPLACE INTO rita_repair_topology
  (id, failure_kind, guard_cond, op_code, params_json, why_ru, source) VALUES
  ('repair:deflection:add_strut', 'deflection', 'deflection_mm > limit_mm AND access = clear', 'add_strut',
   '{"group":"topology","member":"strut","direction":"along_deflection","min_angle_deg":30,"max_angle_deg":60}',
   'Добавить подкос по направлению наибольшего прогиба, если есть свободное место для узлов и не нарушается рабочая зона.',
   'Орлов; инженерная практика: подкос разгружает изгиб передачей части усилия в ось элемента'),
  ('repair:stress:add_ribs', 'stress', 'local_stress_mpa > limit_mpa AND thickness_mm >= 3', 'add_ribs',
   '{"group":"topology","member":"rib","placement":"at_load_path","min_thickness_mm":3,"max_spacing_mm":120}',
   'Добавить рёбра у пути передачи сосредоточенной нагрузки, если местное усиление не создаёт резкого концентратора напряжений.',
   'Орлов; инженерная практика: ребро повышает местную жёсткость без утолщения всей стенки'),
  ('repair:buckling:split_stage', 'buckling', 'slenderness > limit AND length_mm > 0', 'split_stage',
   '{"group":"topology","member":"intermediate_support","preserve":"clearance","min_segments":2}',
   'Разбить длинный гибкий участок промежуточной опорой или ступенью, если она не блокирует ход и сохраняет расчётную схему.',
   'Орлов; инженерная практика: уменьшение расчётной длины повышает устойчивость'),
  ('repair:strength:change_profile', 'strength', 'utilization > 1 AND profile_area_mm2 > 0', 'change_profile',
   '{"group":"topology","member":"profile","selection":"next_verified_section","preserve":"interfaces","reserve_ratio":1.1}',
   'Заменить профиль на следующий проверенный типоразмер, когда усиление узла сохраняет габариты сопряжений и технологичность.',
   'Орлов; инженерная практика: увеличение момента сопротивления снижает напряжения и прогиб'),
  ('repair:wear:change_material', 'wear', 'wear_rate > limit AND replacement_available = true', 'change_material',
   '{"group":"topology","member":"material","selection":"verified_compatible","preserve":"dimensions","check":"corrosion_and_friction"}',
   'Заменить материал на совместимый проверенный вариант, если причина отказа связана с износом, а изменение геометрии не требуется.',
   'Орлов; инженерная практика: материал меняют после проверки совместимости, трения и коррозии'),
  ('orlov:deflection:wrong-to-right', 'deflection', 'deflection_mm > limit_mm', 'add_strut',
   '{"group":"orlov_wrong_to_right","wrong_ru":"Увеличить толщину всей детали","right_ru":"Добавить подкос по пути нагрузки","rule":"локальный подкос вместо избыточного утяжеления"}',
   'Неправильно: утяжелять всю деталь ради прогиба. Правильно: добавить подкос по пути нагрузки при сохранении доступа.',
   'Орлов; группа «Неправильно → Правильно»'),
  ('orlov:stress:wrong-to-right', 'stress', 'local_stress_mpa > limit_mpa', 'add_ribs',
   '{"group":"orlov_wrong_to_right","wrong_ru":"Утолщить всю стенку","right_ru":"Поставить ребро у нагрузки","rule":"локальное ребро вместо сплошного утолщения"}',
   'Неправильно: утолщать всю стенку. Правильно: поставить ребро в месте передачи нагрузки и проверить концентрацию.',
   'Орлов; группа «Неправильно → Правильно»'),
  ('orlov:buckling:wrong-to-right', 'buckling', 'slenderness > limit', 'split_stage',
   '{"group":"orlov_wrong_to_right","wrong_ru":"Увеличить сечение без проверки опор","right_ru":"Добавить промежуточную опору","rule":"сначала уменьшить расчётную длину"}',
   'Неправильно: увеличивать сечение без проверки закреплений. Правильно: уменьшить расчётную длину промежуточной опорой.',
   'Орлов; группа «Неправильно → Правильно»'),
  ('orlov:profile:wrong-to-right', 'strength', 'utilization > 1', 'change_profile',
   '{"group":"orlov_wrong_to_right","wrong_ru":"Менять материал без проверки жёсткости","right_ru":"Выбрать следующий профиль","rule":"сначала сохранить сопряжения и жёсткость"}',
   'Неправильно: менять материал как средство повышения жёсткости без расчёта. Правильно: выбрать следующий профиль и проверить сопряжения.',
   'Орлов; группа «Неправильно → Правильно»'),
  ('orlov:material:wrong-to-right', 'wear', 'wear_rate > limit', 'change_material',
   '{"group":"orlov_wrong_to_right","wrong_ru":"Поставить более твёрдый материал без проверки пары","right_ru":"Подобрать совместимый материал","rule":"проверить трение, коррозию и доступность"}',
   'Неправильно: ставить более твёрдый материал без проверки пары трения. Правильно: подобрать совместимый материал по условиям работы.',
   'Орлов; группа «Неправильно → Правильно»');

CREATE INDEX IF NOT EXISTS idx_repair_topology_pick
  ON rita_repair_topology (failure_kind, op_code);
