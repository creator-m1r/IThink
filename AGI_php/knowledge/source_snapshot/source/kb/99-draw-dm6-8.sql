-- Насосная установка, задание dm6-8.
-- Расширение pump_unit: арматура, системный напор, двигатель, NPSH и защита.
-- Коэффициенты, ряды и ссылки на нормы предварительные: sure=0 до сверки инженером.
REPLACE INTO rita_draw_rule (id, code, topic, kind, subject, param, value, unit, cond, action, proc, step, system, standard, clause, sure, note) VALUES
  ('dm6-8-r001','pump.motor_series','pump','value','ряд мощности двигателя','мощность','7.5','kW','motor_power_required<=7.5','','',0,'BOTH','ISO 5199; каталог двигателя','',0,'предварительный выбор двигателя по требуемой мощности'),
  ('dm6-8-r002','pump.motor_series','pump','value','ряд мощности двигателя','мощность','11','kW','motor_power_required>7.5;motor_power_required<=11','','',0,'BOTH','ISO 5199; каталог двигателя','',0,'предварительный выбор двигателя по требуемой мощности'),
  ('dm6-8-r003','pump.motor_series','pump','value','ряд мощности двигателя','мощность','15','kW','motor_power_required>11','','',0,'BOTH','ISO 5199; каталог двигателя','',0,'предварительный выбор двигателя по требуемой мощности'),
  ('dm6-8-r004','pump.valve_count','pump','value','арматура обвязки','число','2','pcs','','','',0,'BOTH','ГОСТ 32569-2013','',0,'две отсечные позиции показаны для эскизной обвязки; состав уточнить по схеме'),
  ('dm6-8-r005','pump.guard_margin','pump','value','запас ограждения муфты','запас','200','mm','','','',0,'BOTH','ISO 12100:2010','',0,'эскизный размер; безопасное расстояние проверяется по опасной зоне'),
  ('dm6-8-r006','pump.pressure_test_factor','pump','value','коэффициент пробного давления','коэффициент','1.5','ratio','','','',0,'BOTH','ГОСТ 32569-2013','',0,'предварительное значение; режим испытания зависит от трубопровода и среды');

REPLACE INTO rita_design_domain (domain, kind, title, goals, note, words) VALUES
  ('pump_unit','machine','Насосная установка','hydraulic_power shaft_power motor_power torque design_torque velocity head_loss total_head npsh_available shaft_d_calc shaft_d base_length base_width pump_diameter service_clearance valve_loss_head system_head hydraulic_power_system motor_power_required motor_power_selected npsh_margin pressure_test guard_height valve_count','предварительный расчёт расхода, напора, насоса, двигателя, трубопровода, арматуры, кавитационного запаса и защиты; окончательную конструкцию и оценку риска проверяет инженер','насос,насосн,насосная,агрегат,установк,напор,расход,перекач,арматур,клапан');

REPLACE INTO rita_design_var (domain, var, kind, title, unit, options, dflt, cue) VALUES
  ('pump_unit','static_head','input','Статическая составляющая напора','m','','0','статическ[ийого]* напор[а-я]* {n}'),
  ('pump_unit','valve_loss_coeff','input','Суммарный коэффициент местных сопротивлений арматуры','ratio','','2','коэффициент[а-я]* сопротивлен[ияью]* арматур[ыау]* {n}'),
  ('pump_unit','npsh_required','input','Требуемый кавитационный запас насоса','m','','3','требуем[ыйого]* кавитационн[ыйого]* запас[а-я]* {n}');

REPLACE INTO rita_design_calc (id, domain, var, n, expr, code, part, snap, cond, why, source, sure, verified) VALUES
  ('dm6-8-001','pump_unit','pipe_area',16,'3.14159265*pipe_diameter^2/4','','','','','Площадь проходного сечения трубопровода равна площади круга по внутреннему диаметру','ГОСТ 32569-2013; гидравлика',0,0),
  ('dm6-8-002','pump_unit','valve_loss_head',17,'valve_loss_coeff*velocity^2/(2*9.81)','','','','','Местные потери напора арматуры оцениваются коэффициентом сопротивления и скоростью потока','ГОСТ 32569-2013; гидравлика',0,0),
  ('dm6-8-003','pump_unit','system_head',18,'total_head+static_head+valve_loss_head','','','','','Системный напор включает требуемый напор, линейные и местные потери и статический подъём','ГОСТ 32569-2013',0,0),
  ('dm6-8-004','pump_unit','hydraulic_power_system',19,'fluid_density*9.81*flow*system_head/1000','','','','','Гидравлическая мощность установки рассчитывается по полному системному напору','гидравлика; ГОСТ 6134-2007',0,0),
  ('dm6-8-005','pump_unit','motor_power_required',20,'hydraulic_power_system/efficiency/motor_efficiency*1.15','','','','','Требуемая мощность двигателя учитывает КПД насоса, КПД двигателя и предварительный режимный запас','ISO 5199; Анурьев. Справочник конструктора',0,0),
  ('dm6-8-006','pump_unit','motor_power_selected',21,'','pump.motor_series','','','','Номинальную мощность двигателя выбирают вверх по предварительному ряду','ISO 5199; каталог двигателя',0,0),
  ('dm6-8-007','pump_unit','npsh_margin',22,'npsh_available-npsh_required','','','','','Запас по кавитации равен разности доступного и требуемого NPSH','ГОСТ 6134-2007; ISO 5199',0,0),
  ('dm6-8-008','pump_unit','pressure_test',23,'suction_pressure*1.5','','','','','Предварительное испытательное давление трубопровода получают умножением исходного абсолютного давления на коэффициент испытания','ГОСТ 32569-2013',0,0),
  ('dm6-8-009','pump_unit','guard_height',24,'pump_diameter+200','','','','','Ограждение закрывает опасную зону муфты и вращающихся частей с эскизным запасом','ISO 12100:2010; ГОСТ 12.2.003-91',0,0),
  ('dm6-8-010','pump_unit','valve_count',25,'','pump.valve_count','','','','Количество отсечных позиций берётся из предварительного правила обвязки','ГОСТ 32569-2013',0,0),
  ('dm6-8-011','pump_unit','suction_margin',26,'suction_pressure-vapor_pressure','','','','','Разность абсолютного давления всасывания и давления пара показывает энергетический запас до кавитации','ГОСТ 6134-2007; ISO 5199',0,0),
  ('dm6-8-012','pump_unit','motor_power_margin',27,'motor_power_selected/motor_power_required','','','','','Запас выбранной мощности равен отношению номинальной мощности двигателя к требуемой','ISO 5199; каталог двигателя',0,0),
  ('dm6-8-013','pump_unit','pipe_reynolds',28,'velocity*pipe_diameter/viscosity','','','','','Число Рейнольдса характеризует режим течения в расчётном трубопроводе','гидравлика; ГОСТ 32569-2013',0,0),
  ('dm6-8-014','pump_unit','valve_force_head',29,'fluid_density*9.81*flow*valve_loss_head/1000','','','','','Эквивалентная мощность потерь арматуры определяется по расходу и местному напору','гидравлика; ГОСТ 32569-2013',0,0),
  ('dm6-8-015','pump_unit','foundation_area',30,'base_length*base_width','','','','','Площадь основания получается произведением его расчётных габаритов','компоновка насосных агрегатов',0,0),
  ('dm6-8-016','pump_unit','shaft_power_system',31,'hydraulic_power_system/efficiency','','','','','Мощность на валу по системному напору учитывает КПД насоса','гидравлика; ISO 5199',0,0);

REPLACE INTO rita_design_limit (id, domain, lhs, op, rhs, cond, why, source) VALUES
  ('dm6-8-l001','pump_unit','pipe_area','>','0','','Площадь проходного сечения должна быть положительной','ГОСТ 32569-2013'),
  ('dm6-8-l002','pump_unit','npsh_margin','>=','0','','Доступный кавитационный запас не должен быть меньше требуемого','ГОСТ 6134-2007; ISO 5199'),
  ('dm6-8-l003','pump_unit','motor_power_margin','>=','1','','Выбранная мощность двигателя не должна быть меньше расчётной','ISO 5199'),
  ('dm6-8-l004','pump_unit','pressure_test','>','suction_pressure','','Испытательное давление должно превышать исходное давление участка','ГОСТ 32569-2013'),
  ('dm6-8-l005','pump_unit','guard_height','>=','pump_diameter','','Ограждение должно перекрывать опасную вращающуюся зону','ISO 12100:2010'),
  ('dm6-8-l006','pump_unit','valve_count','>=','2','','Эскизная обвязка должна иметь отсечение до и после насоса','ГОСТ 32569-2013');

REPLACE INTO rita_design_child (domain, n, child, prefix, map, cond, why) VALUES
  ('pump_unit',3,'shaft_unit','pump_shaft','t=design_torque; tau=shaft_tau','','дочерний расчёт вала связывает насос с проверкой кручения'),
  ('pump_unit',4,'bearing_unit','pump_support','radial_load=design_torque*10; axial_load=0; rpm=rpm; life_hours=20000; power=shaft_power_system; shaft_diameter=shaft_d; bearing_bore=40','','дочерний расчёт опоры связывает насос с ресурсом подшипника');

REPLACE INTO rita_design_emit (domain, n, cond, each, line) VALUES
  ('pump_unit',8,'','','box name=ограждение_муфты size={base_length},{base_width},{guard_height} at=0,0,240'),
  ('pump_unit',9,'','','tube name=арматура_всасывания d={pipe_diameter*1000+20} id={pipe_diameter*1000} h=80 axis=x at={base_length/4},{base_width/2},120'),
  ('pump_unit',10,'','','tube name=арматура_нагнетания d={pipe_diameter*1000+20} id={pipe_diameter*1000} h=80 axis=x at={base_length*3/4},{base_width/2},120'),
  ('pump_unit',11,'','','box name=зона_сброса_давления size={service_clearance},{service_clearance},100 at={base_length/2},{base_width/2},240');

REPLACE INTO rita_design_probe (domain, n, given, expect, tol, why) VALUES
  ('pump_unit',3,'{"flow":0.02,"head":25,"efficiency":0.75,"rpm":1500,"fluid_density":1000,"viscosity":0.000001,"suction_pressure":250000,"vapor_pressure":3000,"pipe_length":20,"pipe_diameter":0.1,"motor_efficiency":0.9,"shaft_tau":25,"pump_type":"centrifugal","static_head":5,"valve_loss_coeff":2,"npsh_required":3}','{"system_head":32.644,"hydraulic_power_system":6.402,"motor_power_required":10.892,"motor_power_selected":11,"npsh_margin":22.2,"pressure_test":375000,"guard_height":300.95,"valve_count":2,"motor_power_margin":1.0081}',0.02,'Независимый расчёт расширения: к базовому напору добавлены статический подъём и местные потери двух отсечных позиций; NPSH проверен относительно требуемого запаса.'),
  ('pump_unit',4,'{"flow":0.012,"head":40,"efficiency":0.72,"rpm":1450,"fluid_density":980,"viscosity":0.0000012,"suction_pressure":220000,"vapor_pressure":5000,"pipe_length":15,"pipe_diameter":0.08,"motor_efficiency":0.88,"shaft_tau":25,"pump_type":"centrifugal","static_head":8,"valve_loss_coeff":2,"npsh_required":3}','{"system_head":51.214,"hydraulic_power_system":5.901,"motor_power_required":10.695,"motor_power_selected":11,"npsh_margin":19.37,"pressure_test":330000,"guard_height":278.18,"valve_count":2,"motor_power_margin":1.0462}',0.02,'Независимый расчёт второй точки: изменены расход, напор, диаметр, статический подъём и давление; проверены арматура, двигатель и кавитационный запас.');

REPLACE INTO rita_design_norm (domain, n, standard, covers, kind, state, note, sure) VALUES
  ('pump_unit',7,'ISO 12100:2010','идентификация опасностей, оценка и снижение риска насосной установки','safety','partly','показаны ограждение, зона обслуживания и зона сброса; полный анализ жизненного цикла, остаточного давления и проверка защит не выполнены',0),
  ('pump_unit',8,'ГОСТ 32569-2013','технологические трубопроводы, арматура, испытание и обслуживание','safety','partly','выпущены участки трубопровода и две отсечные позиции; схема, классы арматуры и испытания требуют сверки',0),
  ('pump_unit',9,'ISO 5199','технические требования к центробежным насосам и кавитационный запас','calc','partly','добавлены системный напор, мощность и NPSH margin; рабочие характеристики и испытания насоса не выпускаются',0),
  ('pump_unit',10,'ГОСТ 12.2.003-91','защита вращающихся частей и безопасное обслуживание','safety','partly','ограждение и зона сброса показаны эскизно; блокировка, аварийный останов и LOTO не проверяются',0),
  ('pump_unit',11,'ГОСТ 2.109-73','рабочие чертежи и документация ЕСКД','document','open','чертежи, спецификация и паспорт насосной установки автоматически не выпускаются',0);

-- Живые вопросы Рите были заблокированы разрешениями среды. Ожидания проб не
-- выдаются за её текущую речь: это независимые числовые расчёты по контракту.
