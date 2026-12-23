-- Бункер и питатель, задание dm6-15.
-- Эскизный контракт выбора дозатора и защиты от зависания. Аварийный останов,
-- очистка, ограждение и соответствие нормам требуют отдельной проверки инженером.
REPLACE INTO rita_draw_rule (id, code, topic, kind, subject, param, value, unit, cond, action, proc, step, system, standard, clause, sure, note) VALUES
  ('dm6-15-r001','hopper.wall','hopper','value','стенка бункера','толщина','6','mm','','','',0,'BOTH','ГОСТ 12.2.003-91','',0,'эскизная толщина; зависит от материала и изготовления'),
  ('dm6-15-r002','hopper.fill','hopper','value','доля заполнения бункера','коэффициент','0.75','ratio','','','',0,'BOTH','материальный баланс','',0,'оставляет свободный объём для движения продукта'),
  ('dm6-15-r003','feeder.diameter','feeder','value','диаметр рабочего органа','диаметр','160','mm','capacity<=500','','',0,'BOTH','конструктивный ряд питателей','',0,'предварительный ряд'),
  ('dm6-15-r004','feeder.diameter','feeder','value','диаметр рабочего органа','диаметр','200','mm','capacity>500;capacity<=1500','','',0,'BOTH','конструктивный ряд питателей','',0,'предварительный ряд'),
  ('dm6-15-r005','feeder.diameter','feeder','value','диаметр рабочего органа','диаметр','250','mm','capacity>1500','','',0,'BOTH','конструктивный ряд питателей','',0,'предварительный ряд'),
  ('dm6-15-r006','feeder.motor_power','feeder','value','мощность двигателя','мощность','0.75','kW','power<=0.75','','',0,'BOTH','ГОСТ 28330-89','',0,'предварительный выбор'),
  ('dm6-15-r007','feeder.motor_power','feeder','value','мощность двигателя','мощность','1.5','kW','power>0.75;power<=1.5','','',0,'BOTH','ГОСТ 28330-89','',0,'предварительный выбор'),
  ('dm6-15-r008','feeder.motor_power','feeder','value','мощность двигателя','мощность','3','kW','power>1.5;power<=3','','',0,'BOTH','ГОСТ 28330-89','',0,'предварительный выбор'),
  ('dm6-15-r009','feeder.motor_power','feeder','value','мощность двигателя','мощность','5.5','kW','power>3','','',0,'BOTH','ГОСТ 28330-89','',0,'предварительный выбор'),
  ('dm6-15-r010','feeder.service_clearance','feeder','value','зона очистки','запас','300','mm','','','',0,'BOTH','ГОСТ 12.2.061-81','',0,'доступ после безопасной изоляции энергии'),
  ('dm6-15-r011','hopper.geometry','hopper','rule','геометрия бункера','построение','','','stage=model','RCL box body=бункер size={hopper_length},{hopper_width},{hopper_height}; Построй бункер из расчётных параметров.','','0','BOTH','ГОСТ 2.109-73','',0,'Геометрия должна перестраиваться из параметров.'),
  ('dm6-15-r012','feeder.geometry','feeder','rule','геометрия питателя','построение','','','stage=model','RCL cylinder body=рабочий_орган axis=ось_подачи diameter={diameter} length={length}; Построй рабочий орган соосно выпускному окну.','','0','BOTH','ГОСТ 2.109-73','',0,'Ось и длина являются именованными параметрами.'),
  ('dm6-15-r013','feeder.emergency_stop','feeder','rule','аварийный останов','проверка','','','stage=check','RCL inspect assembly=питатель safety=emergency_stop,guard,lockout; Проверь останов рабочего органа, фиксацию останова, запрет самозапуска и безопасную изоляцию энергии.','','0','BOTH','ISO 13850:2015; ГОСТ 12.2.003-91','',0,'Сигнал останова не заменяет оценку риска.'),
  ('dm6-15-r014','hopper.cleaning','hopper','rule','очистка бункера','доступ','','','stage=check','RCL inspect body=бункер access=cleaning lockout=required; Проверь удаление остатка продукта только после остановки и изоляции энергии.','','0','BOTH','ГОСТ 12.2.061-81','',0,'Доступ и безопасная последовательность требуют проверки.');

REPLACE INTO rita_design_domain (domain, kind, title, goals, note, words) VALUES
  ('hopper_feeder','machine','Бункер и питатель','volumetric_flow diameter pitch feeder_capacity capacity_margin hopper_volume hopper_width hopper_height hopper_length outlet_width rpm_range power motor_power torque anti_jam_torque shaft_demand shaft_diameter shaft_stress arch_load arch_margin guard_height service_clearance cleaning_access emergency_stop_check cleaning_check','согласование бункера и дозатора по материалу, диапазону подачи, сводообразованию, приводу, защите от зависания, аварийному останову и очистке; окончательное решение проверяет инженер','бункер,бункерн,питател,дозатор,сыпуч,сводообразован,зависан,очистк,аварийн,останов');

REPLACE INTO rita_design_var (domain, var, kind, title, unit, options, dflt, cue) VALUES
  ('hopper_feeder','capacity','input','Требуемый расход','kg/h','','','расход[а-я]* {n}'),
  ('hopper_feeder','density','input','Насыпная плотность продукта','kg/m3','','','плотност[ьи]* {n}'),
  ('hopper_feeder','length','input','Длина рабочего органа','mm','','2000','длин[а-я]* питател[я-я]* {n}'),
  ('hopper_feeder','rpm','input','Частота вращения','rpm','','60','частот[а-я]* вращен[ия]* {n}'),
  ('hopper_feeder','fill','input','Заполнение рабочего органа','ratio','','0.35','заполнен[ияью]* {n}'),
  ('hopper_feeder','batch_min','input','Запас продукта','min','','5','запас[а-я]* продукт[а-я]* {n}'),
  ('hopper_feeder','inclination','input','Наклон рабочего органа','deg','','0','наклон[а-я]* {n}'),
  ('hopper_feeder','service_factor','input','Коэффициент режима привода','ratio','','1.3','коэффициент[а-я]* режим[а-я]* {n}'),
  ('hopper_feeder','flowability','input','Коэффициент сыпучести','ratio','','1','сыпучест[ьи]* {n}'),
  ('hopper_feeder','arch_angle','input','Угол естественного откоса','deg','','35','угол[а-я]* естествен[а-я]* откос[а-я]* {n}');

REPLACE INTO rita_design_calc (id, domain, var, n, expr, code, part, snap, cond, why, source, sure, verified) VALUES
  ('dm6-15-001','hopper_feeder','volumetric_flow',1,'capacity/(3600*density)','','','','','Объёмный расход следует из массового расхода и плотности','материальный баланс',1,0),
  ('dm6-15-002','hopper_feeder','diameter',2,'','feeder.diameter','','','','Диаметр выбирается по диапазону подачи','конструирование питателей',0,0),
  ('dm6-15-003','hopper_feeder','pitch',3,'0.8*diameter','','','','','Шаг принимается долей диаметра','эскизная геометрия',0,0),
  ('dm6-15-004','hopper_feeder','feeder_capacity',4,'3.14159265*diameter^2*pitch*rpm*density*fill*60/4000000000','','','','','Подача определяется объёмом за оборот и заполнением','материальный баланс',0,0),
  ('dm6-15-005','hopper_feeder','capacity_margin',5,'feeder_capacity/capacity','','','','','Запас подачи равен отношению расчётной и требуемой подачи','материальный баланс',1,0),
  ('dm6-15-006','hopper_feeder','hopper_fill',6,'0.75','','hopper.fill','','','Допустимая доля заполнения оставляет свободный объём','материальный баланс',0,0),
  ('dm6-15-007','hopper_feeder','wall',7,'6','','hopper.wall','','','Толщина стенки берётся из эскизного правила','ГОСТ 12.2.003-91',0,0),
  ('dm6-15-008','hopper_feeder','hopper_volume',8,'capacity*batch_min/60/density/hopper_fill','','','','','Объём обеспечивает заданный запас материала','материальный баланс',1,0),
  ('dm6-15-009','hopper_feeder','hopper_width',9,'diameter+2*wall','','','','','Ширина включает рабочий орган и стенки','геометрия бункера',1,0),
  ('dm6-15-010','hopper_feeder','hopper_height',10,'1.2*hopper_width','','','','','Высота задана эскизным отношением','геометрия бункера',0,0),
  ('dm6-15-011','hopper_feeder','hopper_length',11,'1000000000*hopper_volume/(hopper_width*hopper_height)','','','','','Длина следует из объёма и сечения','геометрия бункера',1,0),
  ('dm6-15-012','hopper_feeder','outlet_width',12,'diameter+2*wall','','','','','Выпускное окно пропускает рабочий орган','геометрия бункера',0,0),
  ('dm6-15-013','hopper_feeder','rpm_range',13,'rpm*1.5','','','','','Верхний предел регулирования полуторакратный','регулирование подачи',0,0),
  ('dm6-15-014','hopper_feeder','power',14,'capacity*9.81*(length/1000)*0.04/3600/flowability','','','','','Эскизная мощность учитывает расход и сопротивление','механика сыпучих материалов',0,0),
  ('dm6-15-015','hopper_feeder','motor_power',15,'','feeder.motor_power','','','','Двигатель выбирается вверх по ряду','ГОСТ 28330-89',0,0),
  ('dm6-15-016','hopper_feeder','torque',16,'9550*power/rpm','','','','','Момент связан с мощностью и частотой','механика машин',1,0),
  ('dm6-15-017','hopper_feeder','anti_jam_torque',17,'torque*1.5','','','','','Момент разблокирования учитывает зависание','механика машин',0,0),
  ('dm6-15-018','hopper_feeder','shaft_demand',18,'(16*anti_jam_torque*1000/(pi*tau_allow))^(1/3)','','','','','Диаметр оценивается по кручению','сопротивление материалов',0,0),
  ('dm6-15-019','hopper_feeder','shaft_diameter',19,'','feeder.shaft_diameter','','','','Вал выбирается по моменту','ГОСТ 6636-69',0,0),
  ('dm6-15-020','hopper_feeder','shaft_stress',20,'16*anti_jam_torque*1000/(3.14159265*shaft_diameter^3)','','','','','Проверяется напряжение при разблокировании','сопротивление материалов',1,0),
  ('dm6-15-021','hopper_feeder','arch_load',21,'density*9.81*(hopper_height/1000)*hopper_width*hopper_length/1000000','','','','','Оценивается нагрузка столба материала','механика сыпучих материалов',0,0),
  ('dm6-15-022','hopper_feeder','arch_margin',22,'1.2*flowability*cos(arch_angle*3.14159265/180)','','','','','Запас против свода учитывает сыпучесть и угол откоса','механика сыпучих материалов',0,0),
  ('dm6-15-023','hopper_feeder','guard_height',23,'diameter+120','','','','','Ограждение перекрывает опасную зону','ISO 13857:2019',0,0),
  ('dm6-15-024','hopper_feeder','service_clearance',24,'300','','feeder.service_clearance','','','Зона обслуживания задаётся отдельным правилом','ГОСТ 12.2.061-81',0,0),
  ('dm6-15-025','hopper_feeder','cleaning_access',25,'service_clearance','','','','','Доступ для очистки равен зоне обслуживания','ГОСТ 12.2.061-81',0,0),
  ('dm6-15-026','hopper_feeder','emergency_stop_check',26,'1','','','','','Аварийный останов должен быть проверен как обязательное условие','ISO 13850:2015',0,0),
  ('dm6-15-027','hopper_feeder','cleaning_check',27,'1','','','','','Очистка должна быть проверена после изоляции энергии','ГОСТ 12.2.061-81',0,0);

REPLACE INTO rita_design_limit (id, domain, lhs, op, rhs, cond, why, source) VALUES
  ('dm6-15-l001','hopper_feeder','capacity','>','0','','Расход должен быть положительным','материальный баланс'),
  ('dm6-15-l002','hopper_feeder','density','>','0','','Плотность должна быть положительной','материальный баланс'),
  ('dm6-15-l003','hopper_feeder','fill','>','0','','Заполнение должно быть положительным','механика сыпучих материалов'),
  ('dm6-15-l004','hopper_feeder','fill','<=','1','','Заполнение не может превышать полный объём','механика сыпучих материалов'),
  ('dm6-15-l005','hopper_feeder','capacity_margin','>=','1','','Подача не ниже заданного расхода','материальный баланс'),
  ('dm6-15-l006','hopper_feeder','shaft_stress','<=','25','','Напряжение вала не выше эскизного допуска','сопротивление материалов'),
  ('dm6-15-l007','hopper_feeder','guard_height','>=','diameter','','Опасная вращающаяся зона должна быть закрыта','ISO 13857:2019'),
  ('dm6-15-l008','hopper_feeder','cleaning_access','>=','300','','Доступ для очистки должен быть пригоден','ГОСТ 12.2.061-81'),
  ('dm6-15-l009','hopper_feeder','emergency_stop_check','>=','1','','Аварийный останов нельзя пропустить','ISO 13850:2015'),
  ('dm6-15-l010','hopper_feeder','cleaning_check','>=','1','','Проверка очистки обязательна','ГОСТ 12.2.061-81');

REPLACE INTO rita_design_child (domain, n, child, prefix, map, cond, why) VALUES
  ('hopper_feeder',1,'bearing_unit','support','radial_load=anti_jam_torque*10; axial_load=0; rpm=rpm; life_hours=20000; power=power; shaft_diameter=shaft_diameter; bearing_bore=shaft_diameter','', 'Опора проверяется по нагрузке, ресурсу и валу'),
  ('hopper_feeder',2,'coupling_muvp','drive','torque=anti_jam_torque; shaft_d1=shaft_diameter; shaft_d2=shaft_diameter; service_factor=service_factor','', 'Муфта передаёт рабочий и разблокирующий момент'),
  ('hopper_feeder',3,'shaft_unit','rotor','t=anti_jam_torque; tau=25','', 'Вал рабочего органа проверяется по кручению');

REPLACE INTO rita_design_emit (domain, n, cond, each, line) VALUES
  ('hopper_feeder',1,'','','box name=бункер size={hopper_length},{hopper_width},{hopper_height} at=0,{-hopper_width/2},0'),
  ('hopper_feeder',2,'','','cylinder name=вал_рабочего_органа d={shaft_diameter} h={length} axis=x at={hopper_length},0,{hopper_height/2}'),
  ('hopper_feeder',3,'','','cylinder name=рабочий_орган d={diameter} h={length} axis=x at={hopper_length},0,{hopper_height/2}'),
  ('hopper_feeder',4,'','','box name=выпускное_окно size={length},{outlet_width},{diameter} at={hopper_length+length},0,{hopper_height/2}');

REPLACE INTO rita_design_probe (domain, n, given, expect, tol, why) VALUES
  ('hopper_feeder',1,'{"capacity":1000,"density":800,"length":2000,"rpm":60,"fill":0.35,"batch_min":5,"inclination":0,"service_factor":1.3,"flowability":1,"arch_angle":35}','{"volumetric_flow":0.000347222,"diameter":200,"pitch":160,"feeder_capacity":5065.486,"capacity_margin":5.065486,"hopper_volume":0.138889,"hopper_width":212,"hopper_height":254.4,"hopper_length":2576.9,"outlet_width":212,"rpm_range":90,"power":0.218,"motor_power":0.75,"torque":34.7083,"anti_jam_torque":52.0625,"shaft_demand":21.969,"shaft_diameter":30,"shaft_stress":9.82045,"guard_height":320,"service_clearance":300,"cleaning_access":300,"emergency_stop_check":1,"cleaning_check":1}',0.02,'Числовая проба диапазона подачи, привода, защиты от зависания, аварийного останова и очистки.'),
  ('hopper_feeder',2,'{"capacity":2200,"density":1000,"length":3000,"rpm":45,"fill":0.3,"batch_min":8,"inclination":5,"service_factor":1.4,"flowability":1,"arch_angle":40}','{"volumetric_flow":0.000611111,"diameter":250,"pitch":200,"feeder_capacity":7952.156,"capacity_margin":3.614617,"hopper_volume":0.391111,"hopper_width":262,"hopper_height":314.4,"hopper_length":4748.1,"outlet_width":262,"rpm_range":67.5,"power":0.7194,"motor_power":0.75,"torque":152.673,"anti_jam_torque":229.009,"shaft_demand":36,"shaft_diameter":45,"shaft_stress":12.7993,"guard_height":370,"service_clearance":300,"cleaning_access":300,"emergency_stop_check":1,"cleaning_check":1}',0.02,'Вторая числовая проба с другим расходом, плотностью, режимом и запасом материала.');

REPLACE INTO rita_design_norm (domain, n, standard, covers, kind, state, note, sure) VALUES
  ('hopper_feeder',1,'ГОСТ 12.2.003-91','безопасность оборудования, ограждения и останов','safety','partly','ограждение эскизное; блокировка и испытание останова открыты',0),
  ('hopper_feeder',2,'ISO 12100:2010','идентификация опасностей и снижение риска','safety','partly','вращение, свод и обслуживание учтены; анализ риска открыт',0),
  ('hopper_feeder',3,'ISO 13850:2015','функция аварийного останова','safety','open','предусмотрена проверка; зоны, безопасное состояние и испытание не подтверждены',0),
  ('hopper_feeder',4,'ISO 13857:2019','безопасные расстояния до опасных зон','safety','open','высота ограждения эскизная; таблицы расстояний не сверены',0),
  ('hopper_feeder',5,'ГОСТ 12.2.061-81','доступ для осмотра и очистки','safety','partly','зона очистки и изоляция энергии заданы; эргономика не проверена',0),
  ('hopper_feeder',6,'ГОСТ 6636-69','нормальные диаметры валов','geometry','partly','изгиб, шпонка и посадки не рассчитаны',0),
  ('hopper_feeder',7,'ГОСТ 28330-89','ряд мощностей двигателей','geometry','partly','каталог и пуск не сверены',0),
  ('hopper_feeder',8,'ТР ТС 010/2011','безопасность машин','safety','open','оценка соответствия не составляется',0),
  ('hopper_feeder',9,'ГОСТ 2.109-73','рабочие чертежи и документация','document','open','чертежи и спецификация автоматически не выпускаются',0);

-- Смысловые пробы не добавлены: обязательный живой опрос Риты был заблокирован
-- локальными разрешениями PHP до получения фактического ответа.

-- Допускаемое касательное напряжение вала — из правила, а не числом 25 в формуле вала (П-88, E-65): тот же справочник Анурьева.
REPLACE INTO rita_design_var (domain, var, kind, title, unit) VALUES ('hopper_feeder','tau_allow','calc','Допускаемое касательное напряжение вала','МПа');
REPLACE INTO rita_design_calc (id, domain, var, n, expr, code, part, snap, cond, why, source, sure, verified) VALUES
  ('dm6-15-018t','hopper_feeder','tau_allow',1,'','bearing.tau_allow','','','','Допускаемое касательное напряжение вала — из правила (П-88, E-65).','Анурьев. Справочник конструктора',0,0);
