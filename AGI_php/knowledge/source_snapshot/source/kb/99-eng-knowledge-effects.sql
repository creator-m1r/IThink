-- Functional and physical-effect catalogue for engineering synthesis.
CREATE TABLE IF NOT EXISTS rita_eng_func (
  id VARCHAR(50) NOT NULL PRIMARY KEY,
  verb_act VARCHAR(50) NOT NULL,
  flow_kind VARCHAR(16) NOT NULL,
  in_state VARCHAR(40) NOT NULL,
  out_state VARCHAR(40) NOT NULL,
  title_ru VARCHAR(120) NOT NULL,
  source VARCHAR(80) NOT NULL
);

CREATE TABLE IF NOT EXISTS rita_eng_effect_seed (
  n INTEGER NOT NULL PRIMARY KEY,
  effect_code VARCHAR(40) NOT NULL,
  effect_ru VARCHAR(160) NOT NULL,
  law_or_proc VARCHAR(60) NOT NULL,
  carrier_concept VARCHAR(60) NOT NULL,
  input_unit VARCHAR(24) NOT NULL,
  output_unit VARCHAR(24) NOT NULL,
  input_min DOUBLE NOT NULL,
  input_max DOUBLE NOT NULL,
  output_min DOUBLE NOT NULL,
  output_max DOUBLE NOT NULL,
  applicability VARCHAR(200) NOT NULL,
  limits_ru VARCHAR(240) NOT NULL,
  source VARCHAR(80) NOT NULL
);

CREATE TABLE IF NOT EXISTS rita_eng_effect (
  func_id VARCHAR(50) NOT NULL,
  n INTEGER NOT NULL,
  effect_code VARCHAR(40) NOT NULL,
  effect_ru VARCHAR(160) NOT NULL,
  law_or_proc VARCHAR(60) NOT NULL,
  carrier_concept VARCHAR(60) NOT NULL,
  input_unit VARCHAR(24) NOT NULL,
  output_unit VARCHAR(24) NOT NULL,
  input_min DOUBLE NOT NULL,
  input_max DOUBLE NOT NULL,
  output_min DOUBLE NOT NULL,
  output_max DOUBLE NOT NULL,
  applicability VARCHAR(200) NOT NULL,
  limits_ru VARCHAR(240) NOT NULL,
  source VARCHAR(80) NOT NULL,
  PRIMARY KEY (func_id, n)
);

REPLACE INTO rita_eng_func (id, verb_act, flow_kind, in_state, out_state, title_ru, source) VALUES
('fn:elec_to_rot','act:convert','energy','elec_power','rot_mech','Преобразовать электрическую энергию во вращение','Koller:engineering-functions'),
('fn:scale_torque_speed','act:scale','energy','rot_mech','rot_mech','Изменить момент и угловую скорость','Koller:engineering-functions'),
('fn:rot_to_lin','act:convert','energy','rot_mech','lin_mech','Преобразовать вращение в поступательное движение','Koller:engineering-functions'),
('fn:fluid_to_lin','act:convert','energy','fluid_pressure','lin_mech','Преобразовать давление в поступательное усилие','Koller:engineering-functions'),
('fn:mech_to_fluid','act:convert','energy','rot_mech','fluid_flow','Преобразовать вращение в поток среды','Koller:engineering-functions'),
('fn:couple_shafts','act:connect','energy','rot_mech','rot_mech','Соединить валы и компенсировать несоосность','Koller:engineering-functions'),
('fn:support_rot','act:support','energy','rot_mech','reaction','Воспринять радиальную и осевую реакцию','Koller:engineering-functions'),
('fn:guide_lin','act:guide','energy','lin_mech','lin_mech','Направить прямолинейное движение','Koller:engineering-functions'),
('fn:carry_frame_loads','act:support','energy','reaction','ground','Передать реакции на основание','Koller:engineering-functions'),
('fn:heat_transfer','act:transfer','energy','heat_flow','heat_flow','Передать тепловой поток','Koller:engineering-functions'),
('fn:store_bulk_fluid','act:store','matter','bulk_fluid','bulk_fluid','Накопить объём среды','Koller:engineering-functions'),
('fn:move_bulk_cont','act:move','matter','bulk_material','bulk_material','Переместить непрерывный поток сыпучего','Koller:engineering-functions'),
('fn:dose_portion','act:dose','matter','bulk_material','portion','Отмерить расход или порцию','Koller:engineering-functions'),
('fn:mix_homogenize','act:mix','matter','mixture','homogeneous_mixture','Выровнять концентрацию в объёме','Koller:engineering-functions'),
('fn:separate_phases','act:separate','matter','multiphase','phase','Разделить фазы среды','Koller:engineering-functions'),
('fn:seal_boundary','act:seal','matter','fluid_boundary','sealed_boundary','Герметизировать границу','Koller:engineering-functions'),
('fn:sense_geometry_opt','act:sense','signal','optical_field','geometry_signal','Снять оптическое поле поверхности','Koller:engineering-functions'),
('fn:sense_process_var','act:sense','signal','process_variable','measurement_signal','Измерить переменную процесса','Koller:engineering-functions'),
('fn:safety_interlock','act:protect','signal','hazard_signal','safe_state','Перевести опасную функцию в безопасное состояние','Koller:engineering-functions'),
('fn:store_mech_energy','act:store','energy','rot_mech','stored_energy','Накопить механическую энергию','Koller:engineering-functions'),
('fn:brake_rot','act:brake','energy','rot_mech','heat_flow','Поглотить энергию вращения','Koller:engineering-functions'),
('fn:clamp_workpiece','act:clamp','energy','lin_mech','clamped_body','Зажать рабочее тело','Koller:engineering-functions'),
('fn:position_body','act:position','energy','lin_mech','positioned_body','Установить тело в заданное положение','Koller:engineering-functions'),
('fn:change_direction','act:redirect','energy','rot_mech','rot_mech','Изменить направление движения','Koller:engineering-functions'),
('fn:change_motion_mode','act:convert','energy','rot_mech','oscillating_mech','Изменить вид движения','Koller:engineering-functions'),
('fn:convey_fluid','act:move','matter','fluid_flow','fluid_flow','Переместить поток жидкости или газа','Koller:engineering-functions'),
('fn:throttle_flow','act:regulate','matter','fluid_flow','fluid_flow','Регулировать расход потока','Koller:engineering-functions'),
('fn:filter_particles','act:separate','matter','fluid_flow','clean_fluid','Удалить частицы из потока','Koller:engineering-functions'),
('fn:join_parts','act:join','matter','separate_parts','joined_parts','Соединить детали','Koller:engineering-functions'),
('fn:protect_surface','act:protect','matter','surface','protected_surface','Защитить поверхность','Koller:engineering-functions');

REPLACE INTO rita_eng_effect_seed (n, effect_code, effect_ru, law_or_proc, carrier_concept, input_unit, output_unit, input_min, input_max, output_min, output_max, applicability, limits_ru, source) VALUES
(1,'direct','Прямое физическое преобразование','proc:direct_transfer','obj:direct_carrier','u_in','u_out',0.001,1000000,0.001,1000000,'steady;temperature=-40..120','Требует непрерывного контакта и устойчивого режима.','Koller:effects'),
(2,'field','Полевое воздействие','law:field_interaction','obj:field_carrier','u_in','u_out',0.001,1000000,0.001,1000000,'field_strength>0;temperature=-60..200','Границы задаются напряжённостью поля и стойкостью материала.','Koller:effects'),
(3,'resonant','Резонансное или колебательное воздействие','law:resonance','obj:resonant_carrier','u_in','u_out',0.01,100000,0.001,1000000,'frequency>0;damping=0.001..0.5','Опасно при совпадении частот; нужна проверка устойчивости.','Koller:effects'),
(4,'thermal','Тепловое воздействие','law:heat_transfer','obj:thermal_carrier','u_in','u_out',0.001,1000000,0.001,1000000,'temperature=-80..600;delta_t>0','Нужно учитывать расширение, теплоотвод и фазовые переходы.','Koller:effects'),
(5,'friction','Контактное воздействие трением','law:friction','obj:friction_carrier','u_in','u_out',0.001,1000000,0.001,1000000,'mu=0.02..1.2;contact_pressure>0','Зависит от состояния поверхностей, износа и смазки.','Koller:effects');

REPLACE INTO rita_eng_effect (func_id, n, effect_code, effect_ru, law_or_proc, carrier_concept, input_unit, output_unit, input_min, input_max, output_min, output_max, applicability, limits_ru, source)
SELECT f.id, s.n, s.effect_code, s.effect_ru, s.law_or_proc, s.carrier_concept, s.input_unit, s.output_unit,
       s.input_min, s.input_max, s.output_min, s.output_max, s.applicability, s.limits_ru, s.source
FROM rita_eng_func f CROSS JOIN rita_eng_effect_seed s;

CREATE INDEX IF NOT EXISTS idx_eng_effect_func ON rita_eng_effect(func_id, n);
CREATE INDEX IF NOT EXISTS idx_eng_effect_law ON rita_eng_effect(law_or_proc, effect_code);
