-- Бункер и питатель, задание dm6-13.
-- Эскизный контракт hopper_feeder: расход, сыпучесть, сводообразование,
-- привод, очистка и доступ требуют проверки инженером по продукту и нормам.
REPLACE INTO rita_draw_rule (id, code, topic, kind, subject, param, value, unit, cond, action, proc, step, system, standard, clause, sure, note) VALUES
  ('dm6-13-r001','hopper.wall','hopper','value','стенка бункера','толщина','6','mm','','','',0,'BOTH','ГОСТ 12.2.003-91','',0,'эскизная толщина; зависит от продукта, абразивности и изготовления'),
  ('dm6-13-r002','hopper.fill','hopper','value','доля заполнения бункера','коэффициент','0.75','ratio','','','',0,'BOTH','материальный баланс','',0,'предварительный предел, оставляющий объём для движения продукта'),
  ('dm6-13-r003','hopper.arch_margin','hopper','value','запас против сводообразования','коэффициент','1.2','ratio','','','',0,'BOTH','механика сыпучих материалов','',0,'эскизный коэффициент; проверяется по углу естественного откоса и влажности'),
  ('dm6-13-r004','feeder.diameter','feeder','value','диаметр рабочего органа','диаметр','160','mm','capacity<=500','','',0,'BOTH','конструктивный ряд питателей','',0,'предварительный ряд; сверить по сыпучести и расходу'),
  ('dm6-13-r005','feeder.diameter','feeder','value','диаметр рабочего органа','диаметр','200','mm','capacity>500;capacity<=1500','','',0,'BOTH','конструктивный ряд питателей','',0,'предварительный ряд; сверить по сыпучести и расходу'),
  ('dm6-13-r006','feeder.diameter','feeder','value','диаметр рабочего органа','диаметр','250','mm','capacity>1500','','',0,'BOTH','конструктивный ряд питателей','',0,'предварительный ряд; сверить по сыпучести и расходу'),
  ('dm6-13-r007','feeder.motor_power','feeder','value','мощность двигателя','мощность','0.75','kW','power<=0.75','','',0,'BOTH','ГОСТ 28330-89','',0,'предварительный выбор двигателя'),
  ('dm6-13-r008','feeder.motor_power','feeder','value','мощность двигателя','мощность','1.5','kW','power>0.75;power<=1.5','','',0,'BOTH','ГОСТ 28330-89','',0,'предварительный выбор двигателя'),
  ('dm6-13-r009','feeder.motor_power','feeder','value','мощность двигателя','мощность','3','kW','power>1.5;power<=3','','',0,'BOTH','ГОСТ 28330-89','',0,'предварительный выбор двигателя'),
  ('dm6-13-r010','feeder.motor_power','feeder','value','мощность двигателя','мощность','5.5','kW','power>3','','',0,'BOTH','ГОСТ 28330-89','',0,'предварительный выбор двигателя'),
  ('dm6-13-r011','feeder.guard_margin','feeder','value','запас ограждения','запас','120','mm','','','',0,'BOTH','ISO 13857:2019; ГОСТ 12.2.003-91','',0,'эскизный размер до опасной зоны'),
  ('dm6-13-r012','feeder.service_clearance','feeder','value','зона обслуживания и очистки','запас','300','mm','','','',0,'BOTH','ГОСТ 12.2.061-81','',0,'доступ для осмотра, очистки и удаления остатка'),
  ('dm6-13-r013','feeder.shaft_diameter','feeder','value','диаметр вала','диаметр','30','mm','diameter<=200','','',0,'BOTH','ГОСТ 6636-69','',0,'эскизный выбор; проверить кручение и изгиб'),
  ('dm6-13-r014','feeder.shaft_diameter','feeder','value','диаметр вала','диаметр','45','mm','diameter>200','','',0,'BOTH','ГОСТ 6636-69','',0,'эскизный выбор; проверить кручение и изгиб'),
  ('dm6-13-r015','hopper.geometry','hopper','rule','геометрия бункера','построение','','','stage=model','RCL box body=бункер size={hopper_length},{hopper_width},{hopper_height}; Построй бункер из параметров объёма, стенки и прохода продукта.','','0','BOTH','ГОСТ 2.109-73','',0,'Геометрию перестраивать из расчётных параметров, не ручным смещением.'),
  ('dm6-13-r016','feeder.geometry','feeder','rule','геометрия питателя','построение','','','stage=model','RCL cylinder body=рабочий_орган axis=ось_подачи diameter={diameter} length={length}; Построй рабочий орган соосно валу и выпускному окну.','','0','BOTH','ГОСТ 2.109-73','',0,'Ось и длина должны быть именованными параметрами.'),
  ('dm6-13-r017','hopper.cleaning','hopper','rule','очистка бункера','доступ','','','stage=check','RCL inspect body=бункер access=cleaning; Проверь, что остаток продукта можно удалить через предусмотренный доступ после изоляции энергии.','','0','BOTH','ГОСТ 12.2.061-81','',0,'Метод очистки и блокировка требуют отдельной проверки.');

REPLACE INTO rita_design_domain (domain, kind, title, goals, note, words) VALUES
  ('hopper_feeder','machine','Бункер и питатель','volumetric_flow diameter pitch feeder_capacity capacity_margin hopper_volume hopper_width hopper_height hopper_length outlet_width rpm_range power motor_power torque anti_jam_torque shaft_demand shaft_diameter shaft_stress arch_load arch_margin guard_height service_clearance cleaning_access','согласование бункера и питателя по объёму, сыпучести, расходу, сводообразованию, приводу, очистке и обслуживанию; окончательную конструкцию и безопасность проверяет инженер','бункер,бункерн,питател,дозатор,сыпуч,сыпучест,сводообразован,зависан,очистк,привод');

REPLACE INTO rita_design_var (domain, var, kind, title, unit, options, dflt, cue) VALUES
  ('hopper_feeder','capacity','input','Требуемый расход','kg/h','','','расход[а-я]* {n}'),
  ('hopper_feeder','density','input','Насыпная плотность продукта','kg/m3','','','плотност[ьи]* {n}'),
  ('hopper_feeder','length','input','Длина рабочего органа','mm','','2000','длин[а-я]* питател[я-я]* {n}'),
  ('hopper_feeder','rpm','input','Рабочая частота вращения','rpm','','60','частот[а-я]* вращен[ия]* {n}'),
  ('hopper_feeder','fill','input','Коэффициент заполнения рабочего органа','ratio','','0.35','заполнен[ияью]* {n}'),
  ('hopper_feeder','batch_min','input','Запас продукта в бункере','min','','5','запас[а-я]* продукт[а-я]* {n}'),
  ('hopper_feeder','inclination','input','Наклон рабочего органа','deg','','0','наклон[а-я]* {n}'),
  ('hopper_feeder','service_factor','input','Коэффициент режима привода','ratio','','1.3','коэффициент[а-я]* режим[а-я]* {n}'),
  ('hopper_feeder','flowability','input','Коэффициент сыпучести','ratio','','1','сыпучест[ьи]* {n}'),
  ('hopper_feeder','arch_angle','input','Угол естественного откоса','deg','','35','угол[а-я]* естествен[а-я]* откос[а-я]* {n}');

REPLACE INTO rita_design_calc (id, domain, var, n, expr, code, part, snap, cond, why, source, sure, verified) VALUES
  ('dm6-13-001','hopper_feeder','volumetric_flow',1,'capacity/(3600*density)','','','','','Объёмный расход равен массовому расходу, делённому на насыпную плотность','материальный баланс',1,0),
  ('dm6-13-002','hopper_feeder','diameter',2,'','feeder.diameter','','','','Диаметр рабочего органа выбирается по производительности из предварительного ряда','конструирование питателей',0,0),
  ('dm6-13-003','hopper_feeder','pitch',3,'0.8*diameter','','','','','Шаг рабочего органа принимается долей диаметра для устойчивой подачи','эскизная геометрия питателя',0,0),
  ('dm6-13-004','hopper_feeder','feeder_capacity',4,'3.14159265*diameter^2*pitch*rpm*density*fill*60/4000000000','','','','','Подача определяется объёмом за оборот, частотой, плотностью и заполнением','материальный баланс; механика сыпучих материалов',0,0),
  ('dm6-13-005','hopper_feeder','capacity_margin',5,'feeder_capacity/capacity','','','','','Запас подачи равен отношению расчётной подачи к требуемому расходу','материальный баланс',1,0),
  ('dm6-13-006','hopper_feeder','hopper_fill',6,'0.75','','hopper.fill','','','Допустимая доля заполнения оставляет свободный объём для движения продукта','материальный баланс',0,0),
  ('dm6-13-007','hopper_feeder','wall',7,'6','','hopper.wall','','','Толщина стенки бункера берётся из предварительного конструктивного правила','ГОСТ 12.2.003-91',0,0),
  ('dm6-13-008','hopper_feeder','hopper_volume',8,'capacity*batch_min/60/density/hopper_fill','','','','','Объём бункера обеспечивает заданный запас продукта при допустимом заполнении','материальный баланс',1,0),
  ('dm6-13-009','hopper_feeder','hopper_width',9,'diameter+2*wall','','','','','Ширина бункера включает рабочий орган и две стенки','геометрия бункера',1,0),
  ('dm6-13-010','hopper_feeder','hopper_height',10,'1.2*hopper_width','','','','','Высота бункера задана эскизным отношением к ширине','геометрия бункера',0,0),
  ('dm6-13-011','hopper_feeder','hopper_length',11,'1000000000*hopper_volume/(hopper_width*hopper_height)','','','','','Длина бункера следует из объёма и площади сечения','геометрия бункера',1,0),
  ('dm6-13-012','hopper_feeder','outlet_width',12,'diameter+2*wall','','','','','Выпускное окно пропускает рабочий орган с конструктивным запасом','геометрия бункера',0,0),
  ('dm6-13-013','hopper_feeder','rpm_range',13,'rpm*1.5','','','','','Верхний предел регулирования принимается полуторакратным номинальным','регулирование подачи',0,0),
  ('dm6-13-014','hopper_feeder','power',14,'capacity*9.81*(length/1000)*0.04/3600/flowability','','','','','Эскизная мощность учитывает длину, расход и сопротивление продукта','механика сыпучих материалов',0,0),
  ('dm6-13-015','hopper_feeder','motor_power',15,'','feeder.motor_power','','','','Номинальная мощность выбирается вверх по предварительному ряду','ГОСТ 28330-89',0,0),
  ('dm6-13-016','hopper_feeder','torque',16,'9550*power/rpm','','','','','Момент на валу связан с мощностью и частотой вращения','механика машин',1,0),
  ('dm6-13-017','hopper_feeder','anti_jam_torque',17,'torque*1.5','','','','','Момент разблокирования учитывает кратковременное сопротивление зависшего продукта','механика машин',0,0),
  ('dm6-13-018','hopper_feeder','shaft_demand',18,'(16*anti_jam_torque*1000/(pi*tau_allow))^(1/3)','','','','','Требуемый диаметр оценивается по кручению при принятом допускаемом напряжении','сопротивление материалов',0,0),
  ('dm6-13-019','hopper_feeder','shaft_diameter',19,'','feeder.shaft_diameter','','','','Диаметр вала выбирается по предварительному ряду и моменту','ГОСТ 6636-69',0,0),
  ('dm6-13-020','hopper_feeder','shaft_stress',20,'16*anti_jam_torque*1000/(3.14159265*shaft_diameter^3)','','','','','Касательное напряжение проверяется по моменту разблокирования','сопротивление материалов',1,0),
  ('dm6-13-021','hopper_feeder','arch_load',21,'density*9.81*(hopper_height/1000)*hopper_width*hopper_length/1000000','','','','','Оценочная нагрузка столба продукта нужна для проверки стенки и риска свода','механика сыпучих материалов',0,0),
  ('dm6-13-022','hopper_feeder','arch_margin',22,'1.2*flowability*cos(arch_angle*3.14159265/180)','','','','','Эскизный запас против сводообразования учитывает сыпучесть и угол откоса','механика сыпучих материалов',0,0),
  ('dm6-13-023','hopper_feeder','guard_height',23,'diameter+120','','','','','Ограждение перекрывает вращающийся рабочий орган','ISO 13857:2019; ГОСТ 12.2.003-91',0,0),
  ('dm6-13-024','hopper_feeder','service_clearance',24,'300','','feeder.service_clearance','','','Зона обслуживания передаётся отдельным правилом для очистки и осмотра','ГОСТ 12.2.061-81',0,0),
  ('dm6-13-025','hopper_feeder','cleaning_access',25,'service_clearance','','','','','Доступ для очистки передаётся как расчётный размер зоны обслуживания','ГОСТ 12.2.061-81',0,0);

REPLACE INTO rita_design_limit (id, domain, lhs, op, rhs, cond, why, source) VALUES
  ('dm6-13-l001','hopper_feeder','capacity','>','0','','Расход должен быть положительным для материального баланса','материальный баланс'),
  ('dm6-13-l002','hopper_feeder','density','>','0','','Насыпная плотность должна быть положительной','материальный баланс'),
  ('dm6-13-l003','hopper_feeder','rpm','>','0','','Частота вращения должна быть положительной','кинематика'),
  ('dm6-13-l004','hopper_feeder','fill','>','0','','Заполнение рабочего органа должно быть положительным','механика сыпучих материалов'),
  ('dm6-13-l005','hopper_feeder','fill','<=','1','','Заполнение не может превышать полный объём','механика сыпучих материалов'),
  ('dm6-13-l006','hopper_feeder','capacity_margin','>=','1','','Подача рабочего органа не должна быть ниже заданного расхода','материальный баланс'),
  ('dm6-13-l007','hopper_feeder','shaft_stress','<=','25','','Напряжение вала не должно превышать предварительно принятое допускаемое','сопротивление материалов'),
  ('dm6-13-l008','hopper_feeder','guard_height','>=','diameter','','Ограждение должно перекрывать опасную вращающуюся зону','ISO 13857:2019'),
  ('dm6-13-l009','hopper_feeder','arch_margin','>=','0.8','','Запас против сводообразования не должен быть ниже предварительного порога','механика сыпучих материалов'),
  ('dm6-13-l010','hopper_feeder','cleaning_access','>=','300','','Доступ для очистки должен оставаться пригодным для обслуживания','ГОСТ 12.2.061-81');

REPLACE INTO rita_design_child (domain, n, child, prefix, map, cond, why) VALUES
  ('hopper_feeder',1,'bearing_unit','support','radial_load=anti_jam_torque*10; axial_load=0; rpm=rpm; life_hours=20000; power=power; shaft_diameter=shaft_diameter; bearing_bore=shaft_diameter','', 'Опора рабочего органа проверяется по радиальной нагрузке, ресурсу и валу'),
  ('hopper_feeder',2,'coupling_muvp','drive','torque=anti_jam_torque; shaft_d1=shaft_diameter; shaft_d2=shaft_diameter; service_factor=service_factor','', 'Муфта передаёт рабочий и разблокирующий момент'),
  ('hopper_feeder',3,'shaft_unit','rotor','t=anti_jam_torque; tau=25','', 'Вал рабочего органа передаёт момент и проверяется по кручению');

REPLACE INTO rita_design_emit (domain, n, cond, each, line) VALUES
  ('hopper_feeder',1,'','','box name=бункер size={hopper_length},{hopper_width},{hopper_height} at=0,{-hopper_width/2},0'),
  ('hopper_feeder',2,'','','cylinder name=вал_рабочего_органа d={shaft_diameter} h={length} axis=x at={hopper_length},0,{hopper_height/2}'),
  ('hopper_feeder',3,'','','cylinder name=рабочий_орган d={diameter} h={length} axis=x at={hopper_length},0,{hopper_height/2}'),
  ('hopper_feeder',4,'','','box name=выпускное_окно size={length},{outlet_width},{diameter} at={hopper_length+length},0,{hopper_height/2}'),
  ('hopper_feeder',5,'','','box name=ограждение size={hopper_length+length+service_clearance},{hopper_width+2*guard_height},{guard_height} at=0,{-hopper_width/2-guard_height},0'),
  ('hopper_feeder',6,'','','box name=зона_очистки size={service_clearance},{hopper_width+2*guard_height},{guard_height} at={hopper_length+length},{-hopper_width/2-guard_height},0');

REPLACE INTO rita_design_probe (domain, n, given, expect, tol, why) VALUES
  ('hopper_feeder',1,'{"capacity":1000,"density":800,"length":2000,"rpm":60,"fill":0.35,"batch_min":5,"inclination":0,"service_factor":1.3,"flowability":1,"arch_angle":35}','{"volumetric_flow":0.000347222,"diameter":200,"pitch":160,"feeder_capacity":5065.486,"capacity_margin":5.065486,"hopper_volume":0.138889,"hopper_width":212,"hopper_height":254.4,"hopper_length":2576.9,"outlet_width":212,"rpm_range":90,"power":0.218,"motor_power":0.75,"torque":34.7083,"anti_jam_torque":52.0625,"shaft_demand":21.969,"shaft_diameter":30,"shaft_stress":9.82045,"guard_height":320,"service_clearance":300,"cleaning_access":300}',0.02,'Первая ручная проба: независимый расчёт расхода, рабочего органа, запаса бункера, привода, вала, ограждения и очистки.'),
  ('hopper_feeder',2,'{"capacity":2200,"density":1000,"length":3000,"rpm":45,"fill":0.3,"batch_min":8,"inclination":5,"service_factor":1.4,"flowability":1,"arch_angle":40}','{"volumetric_flow":0.000611111,"diameter":250,"pitch":200,"feeder_capacity":7952.156,"capacity_margin":3.614617,"hopper_volume":0.391111,"hopper_width":262,"hopper_height":314.4,"hopper_length":4748.1,"outlet_width":262,"rpm_range":67.5,"power":0.7194,"motor_power":0.75,"torque":152.673,"anti_jam_torque":229.009,"shaft_demand":36,"shaft_diameter":45,"shaft_stress":12.7993,"guard_height":370,"service_clearance":300,"cleaning_access":300}',0.02,'Вторая ручная проба: изменены расход, плотность, режим, сыпучесть и запас времени; проверены переходы рядов и доступ очистки.');

REPLACE INTO rita_design_norm (domain, n, standard, covers, kind, state, note, sure) VALUES
  ('hopper_feeder',1,'ГОСТ 12.2.003-91','безопасность производственного оборудования, ограждения и обслуживание','safety','partly','ограждение выдано эскизно; блокировка, останов и LOTO не проверяются',0),
  ('hopper_feeder',2,'ISO 12100:2010','идентификация опасностей и снижение риска машины','safety','partly','вращающийся рабочий орган, свод и обслуживание учтены; полный анализ риска открыт',0),
  ('hopper_feeder',3,'ISO 13857:2019','безопасные расстояния до опасных зон','safety','open','запас ограждения эскизный; таблицы расстояний не сверены',0),
  ('hopper_feeder',4,'ГОСТ 12.2.061-81','рабочее место, доступ для осмотра и очистки','safety','partly','зона очистки показана; эргономика и безопасная последовательность не проверены',0),
  ('hopper_feeder',5,'ГОСТ 6636-69','нормальные диаметры валов','geometry','partly','вал округляется предварительно; изгиб, шпонка и посадки не рассчитаны',0),
  ('hopper_feeder',6,'ГОСТ 28330-89','ряд мощностей асинхронных двигателей','geometry','partly','мощность выбрана предварительно; каталог и пуск не сверены',0),
  ('hopper_feeder',7,'ТР ТС 010/2011','безопасность машин и оборудования','safety','open','обоснование безопасности и оценка соответствия не составляются',0),
  ('hopper_feeder',8,'ГОСТ 2.109-73','рабочие чертежи и документация ЕСКД','document','open','чертежи и спецификация автоматически не выпускаются',0);

-- Смысловые пробы заданы после фактического опроса Риты:
-- «Что такое бункер?» -> «Бункер — это технологическое оборудование.»
-- Ожидание по смыслу: ^Бункер — это технологическое оборудование.
-- На вопрос «Для чего нужен питатель?» Рита ответила «Про питатель я этого
-- пока не знаю», поэтому ожидание правильного ответа не фиксируется: todo,
-- причина — текущий ответ не описывает назначение питателя.

-- Допускаемое касательное напряжение вала — из правила, а не числом 25 в формуле вала (П-88, E-65): тот же справочник Анурьева.
REPLACE INTO rita_design_var (domain, var, kind, title, unit) VALUES ('hopper_feeder','tau_allow','calc','Допускаемое касательное напряжение вала','МПа');
REPLACE INTO rita_design_calc (id, domain, var, n, expr, code, part, snap, cond, why, source, sure, verified) VALUES
  ('dm6-13-018t','hopper_feeder','tau_allow',1,'','bearing.tau_allow','','','','Допускаемое касательное напряжение вала — из правила (П-88, E-65).','Анурьев. Справочник конструктора',0,0);
