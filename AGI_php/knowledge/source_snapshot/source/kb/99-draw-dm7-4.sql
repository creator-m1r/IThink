-- Шнековый конвейер, задание dm7-4.
-- Эскизный расчёт: производительность, шнек, момент, вал, желоб,
-- привод и ограждение требуют инженерной проверки по продукту и режиму.
-- Область уже имела данные dm6-6; удаляются только её строки, чтобы
-- решатель не смешивал две методики с одинаковым адресом области.
DELETE FROM rita_design_var WHERE domain = 'screw_conveyor';
DELETE FROM rita_design_calc WHERE domain = 'screw_conveyor';
DELETE FROM rita_design_limit WHERE domain = 'screw_conveyor';
DELETE FROM rita_design_child WHERE domain = 'screw_conveyor';
DELETE FROM rita_design_emit WHERE domain = 'screw_conveyor';
DELETE FROM rita_design_probe WHERE domain = 'screw_conveyor';
DELETE FROM rita_design_norm WHERE domain = 'screw_conveyor';
DELETE FROM rita_design_domain WHERE domain = 'screw_conveyor';

REPLACE INTO rita_draw_rule (id, code, topic, kind, subject, param, value, unit, cond, action, proc, step, system, standard, clause, sure, note) VALUES
  ('dm7-4-r001','screw.fill','screw_conveyor','value','коэффициент заполнения шнека','коэффициент','0.35','ratio','','','',0,'BOTH','ГОСТ 2037-93','',0,'Эскизное значение; зависит от сыпучести и режима загрузки.'),
  ('dm7-4-r002','screw.pitch_factor','screw_conveyor','value','отношение шага к диаметру','коэффициент','0.80','ratio','','','',0,'BOTH','ГОСТ 2037-93','',0,'Предварительное отношение шага к диаметру.'),
  ('dm7-4-r003','screw.resistance','screw_conveyor','value','коэффициент сопротивления транспортированию','коэффициент','0.04','ratio','','','',0,'BOTH','ГОСТ 2037-93','',0,'Эскизная оценка сопротивления; продукт и наклон требуют проверки.'),
  ('dm7-4-r004','screw.efficiency','screw_conveyor','value','КПД привода','коэффициент','0.90','ratio','','','',0,'BOTH','механика машин','',0,'Предварительный КПД передачи.'),
  ('dm7-4-r005','screw.reserve','screw_conveyor','value','коэффициент запаса мощности','коэффициент','1.25','ratio','','','',0,'BOTH','ГОСТ 12.2.003-91','',0,'Эскизный запас выбора двигателя.'),
  ('dm7-4-r006','screw.tau','screw_conveyor','value','допускаемое напряжение кручения','напряжение','25','MPa','','','',0,'BOTH','сопротивление материалов','',0,'Проектное допущение до выбора материала и проверки усталости.'),
  ('dm7-4-r007','screw.clearance','screw_conveyor','value','радиальный зазор витка','зазор','12','mm','','','',0,'ESKD','ГОСТ 2037-93','',0,'Предварительный зазор между витком и желобом.'),
  ('dm7-4-r008','screw.cover_margin','screw_conveyor','value','запас высоты желоба','запас','40','mm','','','',0,'ESKD','ГОСТ 2037-93','',0,'Запас над вращающимся витком.'),
  ('dm7-4-r009','screw.housing_thickness','screw_conveyor','value','толщина стенки желоба','толщина','8','mm','','','',0,'ESKD','ГОСТ 2037-93','',0,'Эскизная толщина корпуса; прочность не проверена.'),
  ('dm7-4-r010','screw.support_spacing','screw_conveyor','value','шаг промежуточных опор','шаг','1500','mm','','','',0,'BOTH','ГОСТ 2037-93','',0,'Предварительный шаг; прогиб вала не рассчитан.'),
  ('dm7-4-r011','screw.guard_margin','screw_conveyor','value','запас ограждения','запас','120','mm','','','',0,'BOTH','ГОСТ 12.2.003-91','',0,'Эскизный запас перекрытия опасной зоны.'),
  ('dm7-4-r012','screw.seal_width','screw_conveyor','value','ширина уплотнения','ширина','12','mm','','','',0,'ESKD','ГОСТ 8752-79','',0,'Предварительный размер манжеты; каталожная проверка открыта.'),
  ('dm7-4-r013','series.screw.diameter','screw_conveyor','value','ряд диаметров шнека','ряд','100;125;160;200;250;315;355;400;450;500;560;630;710;800;900;1000;1120;1250','mm','','','',0,'ESKD','ГОСТ 2037-93','',0,'Проектный ряд; исполнение шнека сверить.'),
  ('dm7-4-r014','series.screw.pitch','screw_conveyor','value','ряд шагов шнека','ряд','80;100;125;160;200;250;315;355;400;450;500;560;630;710;800;900;1000','mm','','','',0,'ESKD','ГОСТ 2037-93','',0,'Проектный ряд; согласование с диаметром сверить.'),
  ('dm7-4-r015','series.screw.shaft','screw_conveyor','value','ряд диаметров вала','ряд','25;30;35;40;45;50;55;60;65;70;75;80;90;100;110;120','mm','','','',0,'ESKD','ГОСТ 6636-69','',0,'Нормальный ряд для предварительного округления.'),
  ('dm7-4-r016','series.screw.motor','screw_conveyor','value','ряд мощностей двигателя','ряд','0.75;1.1;1.5;2.2;3;4;5.5;7.5;11;15;18.5;22;30','kW','','','',0,'BOTH','ГОСТ 28330-89','',0,'Предварительный ряд номинальных мощностей.'),
  ('dm7-4-r017','screw.speed.grain','screw_conveyor','value','частота вращения для зерна','частота','60','rpm','material=grain','','',0,'BOTH','ГОСТ 2037-93','',0,'Предварительное значение для зернового продукта.'),
  ('dm7-4-r018','screw.speed.powder','screw_conveyor','value','частота вращения для порошка','частота','35','rpm','material=powder','','',0,'BOTH','ГОСТ 2037-93','',0,'Предварительное значение для пылевидного продукта.'),
  ('dm7-4-r019','screw.seal_clearance','screw_conveyor','value','радиальный припуск уплотнения','зазор','2','mm','','','',0,'ESKD','ГОСТ 8752-79','',0,'Эскизный посадочный припуск.'),
  ('dm7-4-r020','screw.guard_width','screw_conveyor','value','боковой запас ограждения','запас','80','mm','','','',0,'BOTH','ISO 12100:2010','',0,'Эскизный запас до опасной вращающейся зоны.'),
  ('dm7-4-r021','screw.pitch_ratio','screw_conveyor','value','отношение шага к диаметру для порошка','коэффициент','0.60','ratio','material=powder','','',0,'BOTH','ГОСТ 2037-93','',0,'Предварительное уменьшение шага для порошкового продукта.');

REPLACE INTO rita_design_domain (domain, kind, title, goals, note, words) VALUES
  ('screw_conveyor','machine','Шнековый конвейер','capacity_actual diameter pitch speed torque shaft shaft_shear shaft_safety trough_width trough_height trough_length motor_power guard_height support_count seal_diameter','производительность, диаметр и шаг шнека, скорость, момент, вал, желоб, привод и ограждение; предварительный проект требует проверки инженером','шнек,шнеков,винтов,конвейер,транспортёр,транспортер');

REPLACE INTO rita_design_var (domain, var, kind, title, unit, options, dflt, cue) VALUES
  ('screw_conveyor','capacity','input','Требуемая производительность','кг/ч','','','производительност[ьи]* {n}'),
  ('screw_conveyor','density','input','Насыпная плотность продукта','кг/м3','','','плотност[ьи]* {n}'),
  ('screw_conveyor','length','input','Длина транспортирования','мм','','','длин[аы]* {n}'),
  ('screw_conveyor','material','choice','Вид продукта','','grain|powder','grain','зерн:grain|порош:powder'),
  ('screw_conveyor','inclination','input','Наклон конвейера','град','','0','наклон[а-я]* {n}'),
  ('screw_conveyor','drive','choice','Тип привода','','motor_reducer|direct','motor_reducer','редуктор:motor_reducer|прям:direct');

REPLACE INTO rita_design_var (domain, var, kind, title, unit) VALUES
  ('screw_conveyor','speed','calc','Частота вращения шнека','об/мин'),
  ('screw_conveyor','fill','calc','Коэффициент заполнения','ratio'),
  ('screw_conveyor','pitch_factor','calc','Отношение шага к диаметру','ratio'),
  ('screw_conveyor','diameter_calc','calc','Расчётный диаметр шнека','мм'),
  ('screw_conveyor','diameter','calc','Наружный диаметр шнека','мм'),
  ('screw_conveyor','pitch_calc','calc','Расчётный шаг шнека','мм'),
  ('screw_conveyor','pitch','calc','Шаг шнека','мм'),
  ('screw_conveyor','capacity_actual','calc','Фактическая производительность','кг/ч'),
  ('screw_conveyor','speed_linear','calc','Окружная скорость витка','м/с'),
  ('screw_conveyor','power_calc','calc','Расчётная мощность','кВт'),
  ('screw_conveyor','motor_power','calc','Номинальная мощность двигателя','кВт'),
  ('screw_conveyor','torque','calc','Момент на валу','Нм'),
  ('screw_conveyor','shaft_calc','calc','Расчётный диаметр вала','мм'),
  ('screw_conveyor','shaft','calc','Диаметр вала','мм'),
  ('screw_conveyor','shaft_shear','calc','Касательное напряжение вала','МПа'),
  ('screw_conveyor','tau','calc','Допускаемое напряжение кручения вала','МПа'),
  ('screw_conveyor','support_spacing','calc','Шаг промежуточных опор','мм'),
  ('screw_conveyor','shaft_safety','calc','Запас прочности вала','ratio'),
  ('screw_conveyor','trough_width','calc','Ширина желоба','мм'),
  ('screw_conveyor','trough_height','calc','Высота желоба','мм'),
  ('screw_conveyor','trough_length','calc','Габаритная длина желоба','мм'),
  ('screw_conveyor','support_count','calc','Количество промежуточных опор','шт'),
  ('screw_conveyor','seal_diameter','calc','Наружный диаметр уплотнения','мм'),
  ('screw_conveyor','guard_height','calc','Высота ограждения','мм');

REPLACE INTO rita_design_calc (id, domain, var, n, expr, code, part, snap, cond, why, source, sure, verified) VALUES
  ('dm7-4-001','screw_conveyor','speed',1,'','screw.speed.grain','','','material=grain','Частота вращения выбирается по продукту, потому что хрупкий и пылевидный материал требуют разных режимов.','ГОСТ 2037-93',0,0),
  ('dm7-4-002','screw_conveyor','speed',2,'','screw.speed.powder','','','material=powder','Для порошкового продукта применяется отдельное предварительное правило скорости.','ГОСТ 2037-93',0,0),
  ('dm7-4-003','screw_conveyor','fill',3,'','screw.fill','','','', 'Рабочее сечение уменьшается коэффициентом заполнения, чтобы продукт не переполнял желоб.','ГОСТ 2037-93',0,0),
  ('dm7-4-004','screw_conveyor','pitch_factor',4,'','screw.pitch_factor','','','material=grain','Для зерна шаг задаётся долей диаметра по предварительной схеме шнека.','ГОСТ 2037-93',0,0),
  ('dm7-4-005','screw_conveyor','pitch_factor',5,'','screw.pitch_ratio','','','material=powder','Для порошка шаг уменьшается отдельным правилом, чтобы ограничить просыпание и пыление.','ГОСТ 2037-93',0,0),
  ('dm7-4-006','screw_conveyor','diameter_calc',6,'(capacity*4000000000/(3.14159265*pitch_factor*speed*density*fill*60))^(1/3)','','','','','Диаметр найден из материального баланса при предварительном отношении шага к диаметру.','ГОСТ 2037-93; материальный баланс',0,0),
  ('dm7-4-007','screw_conveyor','diameter',7,'diameter_calc','','','series.screw.diameter','','Диаметр округляется вверх по проектному ряду, чтобы фактическая подача не уменьшилась.','ГОСТ 2037-93',0,0),
  ('dm7-4-008','screw_conveyor','pitch_calc',8,'diameter*pitch_factor','','','','','Расчётный шаг связан с диаметром и выбранным режимом транспортирования.','ГОСТ 2037-93',0,0),
  ('dm7-4-009','screw_conveyor','pitch',9,'pitch_calc','','','series.screw.pitch','','Шаг округляется вверх по ряду типоразмеров шнека.','ГОСТ 2037-93',0,0),
  ('dm7-4-010','screw_conveyor','capacity_actual',10,'3.14159265*diameter^2*pitch*speed*density*fill*60/4000000000','','','','','Фактическая подача равна объёму материала за оборот, частоте, плотности и заполнению.','ГОСТ 2037-93; материальный баланс',1,0),
  ('dm7-4-011','screw_conveyor','speed_linear',11,'3.14159265*diameter*speed/60000','','','','','Окружная скорость витка следует из диаметра и частоты вращения.','кинематика вращения',1,0),
  ('dm7-4-012','screw_conveyor','power_calc',12,'capacity*9.81*(length/1000)*0.04/3600/0.9','','','','','Мощность оценивается по массовому расходу, длине, сопротивлению и КПД передачи.','механика транспортных машин; ГОСТ 2037-93',0,0),
  ('dm7-4-013','screw_conveyor','motor_power',13,'power_calc*1.25','','','series.screw.motor','','Номинальная мощность выбирается вверх по ряду с эксплуатационным запасом.','ГОСТ 28330-89',0,0),
  ('dm7-4-014t','screw_conveyor','tau',14,'','screw.tau','','','','Допускаемое напряжение кручения — из правила, а не числом в формуле (П-88, E-65).','сопротивление материалов',0,0),
  ('dm7-4-022s','screw_conveyor','support_spacing',21,'','screw.support_spacing','','','','Шаг промежуточных опор — из правила (П-88, E-65).','ГОСТ 2037-93',0,0),
  ('dm7-4-014','screw_conveyor','torque',14,'9550*motor_power/speed','','','','','Момент связан с номинальной мощностью двигателя и частотой вращения.','механика машин',1,0),
  ('dm7-4-015','screw_conveyor','shaft_calc',15,'(16*torque*1000/(pi*tau))^(1/3)','','','','','Расчётный диаметр получен из условия кручения при предварительном допускаемом напряжении 25 МПа.','сопротивление материалов',0,0),
  ('dm7-4-016','screw_conveyor','shaft',16,'shaft_calc','','','series.screw.shaft','','Диаметр вала округляется вверх по нормальному ряду.','ГОСТ 6636-69',0,0),
  ('dm7-4-017','screw_conveyor','shaft_shear',17,'16*torque*1000/(3.14159265*shaft^3)','','','','','Касательное напряжение проверяется по моменту и диаметру круглого вала.','сопротивление материалов',1,0),
  ('dm7-4-018','screw_conveyor','shaft_safety',18,'tau/shaft_shear','','','','','Предварительный запас равен отношению допускаемого напряжения к расчётному.','сопротивление материалов',0,0),
  ('dm7-4-019','screw_conveyor','trough_width',19,'diameter+2*12+2*8','','','','','Ширина желоба включает виток, два радиальных зазора и две стенки.','ГОСТ 2037-93',0,0),
  ('dm7-4-020','screw_conveyor','trough_height',20,'diameter+40+8','','','','','Высота желоба оставляет запас над витком и толщину стенки.','ГОСТ 2037-93',0,0),
  ('dm7-4-021','screw_conveyor','trough_length',21,'length+2*12','','','','','Габаритная длина включает транспортную часть и два места уплотнения.','компоновка машины; ГОСТ 2037-93',0,0),
  ('dm7-4-022','screw_conveyor','support_count',22,'ceil(length/support_spacing)+1','','','','','Число промежуточных опор ограничивает пролёт вала по длине желоба.','ГОСТ 2037-93; сопротивление материалов',0,0),
  ('dm7-4-023','screw_conveyor','seal_diameter',23,'shaft+2*2','','','','','Наружный диаметр уплотнения оставляет посадочный припуск относительно вала.','ГОСТ 8752-79',0,0),
  ('dm7-4-024','screw_conveyor','guard_height',24,'diameter+120','','','','','Ограждение перекрывает опасную зону вращающегося витка с эскизным запасом.','ГОСТ 12.2.003-91; ISO 12100:2010',0,0);

REPLACE INTO rita_design_limit (id, domain, lhs, op, rhs, cond, why, source) VALUES
  ('dm7-4-l001','screw_conveyor','capacity','>','0','','Требуемая производительность должна быть положительной для материального баланса.','ГОСТ 2037-93'),
  ('dm7-4-l002','screw_conveyor','inclination','<=','15','','При большем наклоне эта предварительная методика производительности недействительна.','ГОСТ 2037-93'),
  ('dm7-4-l003','screw_conveyor','capacity_actual','>=','capacity','','Фактическая подача после округления диаметра и шага не может быть ниже заданной.','ГОСТ 2037-93; материальный баланс'),
  ('dm7-4-l004','screw_conveyor','shaft_safety','>=','1','','Предварительный запас вала должен быть не меньше единицы.','сопротивление материалов'),
  ('dm7-4-l005','screw_conveyor','guard_height','>=','diameter','','Ограждение должно перекрывать вращающуюся опасную зону.','ISO 12100:2010');

REPLACE INTO rita_design_emit (domain, n, cond, each, line) VALUES
  ('screw_conveyor',1,'','','cylinder name=вал_шнека d={shaft} h={length} axis=x at=0,0,0'),
  ('screw_conveyor',2,'','','cylinder name=виток_шнека d={diameter} h={length} axis=x at=0,0,0'),
  ('screw_conveyor',3,'','','box name=желоб size={trough_length},{trough_width},{trough_height} at=0,{-trough_width/2},{-trough_height/2}'),
  ('screw_conveyor',4,'','','tube name=уплотнение_левое d={seal_diameter} id={shaft} h=12 axis=x at=0,0,0'),
  ('screw_conveyor',5,'','','tube name=уплотнение_правое d={seal_diameter} id={shaft} h=12 axis=x at={length-12},0,0'),
  ('screw_conveyor',6,'','','box name=ограждение size={trough_length},{trough_width+160},{guard_height} at=0,{-(trough_width+160)/2},{-guard_height/2}'),
  ('screw_conveyor',7,'','i=support_count','cylinder name=опора_{i+1} d={shaft} h={trough_width} axis=y at={i*support_spacing},{-trough_width/2},0');

REPLACE INTO rita_design_probe (domain, n, given, expect, tol, why) VALUES
  ('screw_conveyor',1,'{"capacity":6000,"density":800,"length":6000,"material":"grain","inclination":0,"drive":"motor_reducer"}','{"speed":60,"diameter":250,"pitch":200,"capacity_actual":9896.017,"speed_linear":0.785398,"motor_power":5.5,"torque":875.417,"shaft":60,"shaft_shear":20.641,"shaft_safety":1.21118,"trough_width":290,"trough_height":298,"trough_length":6024,"support_count":5,"seal_diameter":64,"guard_height":370}',0.03,'Ручной расчёт: для зерна приняты 60 об/мин и заполнение 0,35; расчётный диаметр около 212 мм округлён до 250 мм, шаг 0,8D округлён до 200 мм; далее проверены подача, момент, вал, желоб и ограждение.'),
  ('screw_conveyor',2,'{"capacity":3500,"density":600,"length":4000,"material":"powder","inclination":10,"drive":"direct"}','{"speed":35,"diameter":315,"pitch":200,"capacity_actual":6873.526,"speed_linear":0.577268,"motor_power":2.2,"torque":600.286,"shaft":50,"shaft_shear":24.458,"shaft_safety":1.02217,"trough_width":355,"trough_height":363,"trough_length":4024,"support_count":4,"seal_diameter":54,"guard_height":435}',0.03,'Ручной расчёт: для порошка приняты 35 об/мин и отношение шага 0,6; расчётный диаметр около 256 мм округлён до 315 мм, шаг 189 мм округлён до 200 мм, затем проверены привод, вал и габариты.' );

REPLACE INTO rita_design_norm (domain, n, standard, covers, kind, state, note, sure) VALUES
  ('screw_conveyor',1,'ГОСТ 2037-93','винтовые конвейеры: параметры, размеры, производительность и конструкция','calc','partly','внесены предварительные формулы, ряды, желоб и подача; таблицы исполнений и коэффициенты продукта требуют сверки',0),
  ('screw_conveyor',2,'ГОСТ 2037-93','диаметр, шаг, частота и компоновка шнека','geometry','partly','геометрия соответствует расчётным диаметру, шагу и длине; прочность витка и прогиб не проверены',0),
  ('screw_conveyor',3,'ГОСТ 6636-69','нормальные диаметры валов','geometry','partly','вал округлён по предварительному ряду; изгиб, усталость, шпонка и посадки не рассчитаны',0),
  ('screw_conveyor',4,'ГОСТ 8752-79','манжетные уплотнения валов','geometry','open','выпущены эскизные кольца; профиль, материал и посадки манжеты не выбраны',0),
  ('screw_conveyor',5,'ГОСТ 12.2.003-91','ограждение вращающихся частей машины','safety','partly','ограждение показано с запасом по габариту; блокировка, останов и зоны защемления не проверены',0),
  ('screw_conveyor',6,'ISO 12100:2010','идентификация опасностей и снижение риска','safety','open','вращение и обслуживание отмечены; полный анализ риска и остаточные риски не составляются',0),
  ('screw_conveyor',7,'ГОСТ 2.109-73','рабочие чертежи и требования ЕСКД','document','open','рабочие чертежи, посадки и спецификация автоматически не выпускаются',0),
  ('screw_conveyor',8,'ТР ТС 010/2011','безопасность машин и оборудования','safety','open','оценка соответствия и обоснование безопасности не составляются',0);

-- Отчёт: считаются подача, частота, диаметр и шаг, скорость, мощность и момент,
-- вал и его напряжение, желоб, опоры, уплотнения и ограждение.
-- Допущены коэффициенты заполнения, сопротивления, КПД, запаса, ряды,
-- упрощённая модель витка цилиндром и постоянные монтажные зазоры.
-- Сверить первыми: ГОСТ 2037-93 по режиму, рядам и производительности;
-- затем расчёты вала и витка, уплотнения, ISO 12100, ограждение и ЕСКД.
