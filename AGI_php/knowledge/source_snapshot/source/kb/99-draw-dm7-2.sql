-- Ковшовый нория-элеватор, задание dm7-2.
-- Предварительный проект: коэффициенты, ряды, прочность ленты/цепи и нормы требуют сверки инженером.
-- Область уже имела эскиз dm6-12; перед новой методикой удаляются только её строки,
-- чтобы решатель не смешивал два набора величин с одинаковыми именами.
DELETE FROM rita_design_var WHERE domain = 'bucket_elevator';
DELETE FROM rita_design_calc WHERE domain = 'bucket_elevator';
DELETE FROM rita_design_limit WHERE domain = 'bucket_elevator';
DELETE FROM rita_design_child WHERE domain = 'bucket_elevator';
DELETE FROM rita_design_emit WHERE domain = 'bucket_elevator';
DELETE FROM rita_design_probe WHERE domain = 'bucket_elevator';
DELETE FROM rita_design_norm WHERE domain = 'bucket_elevator';
DELETE FROM rita_design_domain WHERE domain = 'bucket_elevator';
REPLACE INTO rita_draw_rule (id, code, topic, kind, subject, param, value, unit, cond, action, proc, step, system, standard, clause, sure, note) VALUES
  ('dm7-2-r001','elevator.speed.belt','bucket_elevator','value','скорость тягового органа','скорость','2.0','m/s','','','',0,'BOTH','ГОСТ 22644-77','',0,'предварительное значение для ленты'),
  ('dm7-2-r002','elevator.speed.chain','bucket_elevator','value','скорость тягового органа','скорость','1.2','m/s','','','',0,'BOTH','ГОСТ 22644-77','',0,'предварительное значение для цепи'),
  ('dm7-2-r003','elevator.fill','bucket_elevator','value','коэффициент заполнения ковша','коэффициент','0.75','ratio','','','',0,'BOTH','ГОСТ 22644-77','',0,'допущение для сыпучего продукта'),
  ('dm7-2-r004','elevator.size_factor','bucket_elevator','value','коэффициент предварительного размера ковша','коэффициент','8','ratio','','','',0,'BOTH','инженерная методика','',0,'компоновочное допущение'),
  ('dm7-2-r005','elevator.pitch_factor','bucket_elevator','value','отношение шага к высоте ковша','коэффициент','2.5','ratio','','','',0,'BOTH','инженерная методика','',0,'компоновочное допущение'),
  ('dm7-2-r006','elevator.clearance','bucket_elevator','value','боковой зазор кожуха','зазор','100','mm','','','',0,'BOTH','ГОСТ 12.2.003-91','',0,'предварительный монтажный зазор'),
  ('dm7-2-r007','elevator.edge','bucket_elevator','value','запас по краю ковша','запас','50','mm','','','',0,'BOTH','ГОСТ 22644-77','',0,'предварительное расстояние до стенки'),
  ('dm7-2-r008','elevator.resistance','bucket_elevator','value','коэффициент сопротивления','коэффициент','0.12','ratio','','','',0,'BOTH','теория транспортных машин','',0,'сопротивление ходовой части и загрузки'),
  ('dm7-2-r009','elevator.efficiency','bucket_elevator','value','КПД привода','коэффициент','0.90','ratio','','','',0,'BOTH','теория приводов','',0,'предварительное значение'),
  ('dm7-2-r010','elevator.reserve','bucket_elevator','value','коэффициент запаса мощности','коэффициент','1.25','ratio','','','',0,'BOTH','ГОСТ 12.2.003-91','',0,'предварительный запас'),
  ('dm7-2-r011','elevator.tau','bucket_elevator','value','допускаемое напряжение кручения вала','напряжение','25','MPa','','','',0,'BOTH','сопротивление материалов','',0,'проектное допущение'),
  ('dm7-2-r012','series.bucket_width','bucket_elevator','value','ширина ковшей','ряд','200;250;315;400;500;630;800;1000','mm','','','',0,'ESKD','ГОСТ 22644-77','',0,'проектный ряд типоразмеров, сверить'),
  ('dm7-2-r013','series.shaft','bucket_elevator','value','диаметры приводных валов','ряд','30;35;40;45;50;55;60;65;70;75;80;90;100;110;120','mm','','','',0,'ESKD','ГОСТ 6636-69','',0,'ряд нормальных размеров'),
  ('dm7-2-r014','series.bolt','bucket_elevator','value','диаметры болтов крепления','ряд','8;10;12;16;20;24;30','mm','','','',0,'ESKD','ГОСТ 8724-2002','',0,'ряд крепежа, сверить'),
  ('dm7-2-r015','elevator.gravity','bucket_elevator','value','ускорение свободного падения','константа','9.81','m/s2','','','',0,'BOTH','механика','',0,'используется для предварительного тягового расчёта');

REPLACE INTO rita_design_domain (domain, kind, title, goals, note, words) VALUES
  ('bucket_elevator','machine','Ковшовый нория-элеватор','speed bucket_width bucket_pitch bucket_count lift_power drive_power shaft_d casing_width total_height','вертикальный элеватор для сыпучего продукта: ковши на ленте или цепи, головка, башмак, кожух и привод; предварительный проект для проверки инженером','нория,норийн,элеватор,элеваторн,ковш,ковшов,подъемник,подъёмник');

REPLACE INTO rita_design_var (domain, var, kind, title, unit, options, dflt, cue) VALUES
  ('bucket_elevator','capacity','input','Производительность','кг/ч','','','{n} ?(?:кг/ч|кг в час)'),
  ('bucket_elevator','density','input','Насыпная плотность продукта','кг/м3','','','плотност[а-я]* {n}'),
  ('bucket_elevator','lift','input','Высота подъёма','мм','','','подъем[а-я]* {n}|подъ[её]м[а-я]* {n}'),
  ('bucket_elevator','carrier','choice','Тяговый орган','','belt|chain','belt','лент: belt|цеп: chain'),
  ('bucket_elevator','discharge','choice','Способ разгрузки','','centrifugal|continuous','centrifugal','центробежн:centrifugal|непрерывн:continuous'),
  ('bucket_elevator','material','choice','Вид продукта','','bulk|grain','bulk','сыпуч:bulk|зерн:grain'),
  ('bucket_elevator','speed','calc','Скорость тягового органа','м/с','','',''),
  ('bucket_elevator','fill','calc','Коэффициент заполнения ковша','ratio','','',''),
  ('bucket_elevator','bucket_width','calc','Ширина ковша','мм','','',''),
  ('bucket_elevator','bucket_pitch','calc','Шаг ковшей','мм','','',''),
  ('bucket_elevator','bucket_count','calc','Количество ковшей','шт','','',''),
  ('bucket_elevator','drive_type','choice','Тип привода','','motor_reducer|drum_motor','motor_reducer','редуктор:motor_reducer|мотор-барабан:drum_motor');

REPLACE INTO rita_design_var (domain, var, kind, title, unit) VALUES
  ('bucket_elevator','mass_flow','calc','Массовый расход','кг/с'),
  ('bucket_elevator','lift_m','calc','Высота подъёма','м'),
  ('bucket_elevator','size_factor','calc','Коэффициент размера','ratio'),
  ('bucket_elevator','width_calc','calc','Расчётная ширина ковша','мм'),
  ('bucket_elevator','bucket_depth','calc','Глубина ковша','мм'),
  ('bucket_elevator','bucket_height','calc','Высота ковша','мм'),
  ('bucket_elevator','pitch_factor','calc','Коэффициент шага','ratio'),
  ('bucket_elevator','bucket_volume','calc','Объём ковша','м3'),
  ('bucket_elevator','bucket_mass','calc','Масса продукта в ковше','кг'),
  ('bucket_elevator','capacity_available','calc','Расчётная производительность','кг/ч'),
  ('bucket_elevator','head_diameter','calc','Диаметр головочного органа','мм'),
  ('bucket_elevator','leg_height','calc','Высота рабочей части','мм'),
  ('bucket_elevator','total_height','calc','Полная высота','мм'),
  ('bucket_elevator','clearance','calc','Боковой зазор','мм'),
  ('bucket_elevator','edge','calc','Запас по краю','мм'),
  ('bucket_elevator','casing_width','calc','Ширина кожуха','мм'),
  ('bucket_elevator','casing_depth','calc','Глубина кожуха','мм'),
  ('bucket_elevator','gravity','calc','Ускорение свободного падения','м/с2'),
  ('bucket_elevator','resistance_factor','calc','Коэффициент сопротивления','ratio'),
  ('bucket_elevator','lift_force','calc','Сила подъёма','N'),
  ('bucket_elevator','resistance_force','calc','Сила сопротивления','N'),
  ('bucket_elevator','efficiency','calc','КПД привода','ratio'),
  ('bucket_elevator','lift_power','calc','Мощность подъёма','кВт'),
  ('bucket_elevator','power_calc','calc','Расчётная мощность','кВт'),
  ('bucket_elevator','reserve','calc','Коэффициент запаса','ratio'),
  ('bucket_elevator','drive_power','calc','Мощность привода','кВт'),
  ('bucket_elevator','drive_rpm','calc','Частота вращения','об/мин'),
  ('bucket_elevator','torque','calc','Крутящий момент','Нм'),
  ('bucket_elevator','tau','calc','Допускаемое напряжение кручения','МПа'),
  ('bucket_elevator','shaft_d_calc','calc','Расчётный диаметр вала','мм'),
  ('bucket_elevator','shaft_d','calc','Диаметр приводного вала','мм'),
  ('bucket_elevator','bolt_d','calc','Диаметр болтов','мм'),
  ('bucket_elevator','shaft_length','calc','Длина приводного вала','мм');

REPLACE INTO rita_design_calc (id, domain, var, n, expr, code, part, snap, cond, why, source, sure) VALUES
  ('dm7-2-001','bucket_elevator','speed',1,'','elevator.speed.belt','','','carrier=belt','Скорость тягового органа ленты выбирается из справочного правила, а не задаётся произвольно.','ГОСТ 22644-77',0),
  ('dm7-2-002','bucket_elevator','speed',2,'','elevator.speed.chain','','','carrier=chain','Скорость тягового органа цепи выбирается из справочного правила, а не задаётся произвольно.','ГОСТ 22644-77',0),
  ('dm7-2-003','bucket_elevator','fill',3,'','elevator.fill','','','','Рабочий объём ковша уменьшается коэффициентом заполнения, чтобы продукт не выпадал до разгрузки.','ГОСТ 22644-77',0),
  ('dm7-2-004','bucket_elevator','mass_flow',4,'capacity/3600','','','','','Массовый расход получают переводом часовой производительности в секунды.','материальный баланс',1),
  ('dm7-2-005','bucket_elevator','lift_m',5,'lift/1000','','','','','Высоту подъёма переводят из миллиметров в метры перед энергетическим расчётом.','геометрия',1),
  ('dm7-2-005a','bucket_elevator','size_factor',5,'','elevator.size_factor','','','','Коэффициент предварительного размера хранится правилом, чтобы компоновочное допущение было видимым.','инженерная методика',0),
  ('dm7-2-006','bucket_elevator','width_calc',6,'1000*sqrt(capacity/(density*speed*fill*3600))*size_factor','','','','','Предварительная ширина ковша возрастает с требуемым потоком и уменьшается с плотностью, скоростью и заполнением.','материальный баланс; компоновочная оценка',0),
  ('dm7-2-007','bucket_elevator','bucket_width',7,'width_calc','','','series.bucket_width','','Ширину ковша округляют вверх по проектному ряду, чтобы не уменьшить требуемый поток.','ГОСТ 22644-77',0),
  ('dm7-2-008','bucket_elevator','bucket_depth',8,'0.35*bucket_width','','','','','Глубину ковша принимают долей ширины для предварительного объёма.','геометрия ковша; инженерное допущение',0),
  ('dm7-2-009','bucket_elevator','bucket_height',9,'0.6*bucket_width','','','','','Высоту ковша принимают долей ширины для однотипной компоновки ковшей.','геометрия ковша; инженерное допущение',0),
  ('dm7-2-010','bucket_elevator','pitch_factor',10,'','elevator.pitch_factor','','','','Отношение шага ковшей к их высоте задаётся отдельным правилом, чтобы исключить столкновение соседних ковшей.','инженерная методика',0),
  ('dm7-2-011','bucket_elevator','bucket_pitch',11,'pitch_factor*bucket_height','','','','','Шаг ковшей равен высоте ковша, умноженной на принятый межковшовый коэффициент.','геометрия ковшовой цепи',0),
  ('dm7-2-012','bucket_elevator','bucket_volume',12,'bucket_width*bucket_depth*bucket_height/1000000000','','','','','Объём ковша получают как произведение трёх размеров с переводом кубических миллиметров в кубические метры.','геометрия',1),
  ('dm7-2-013','bucket_elevator','bucket_mass',13,'density*bucket_volume*fill','','','','','Масса продукта в ковше равна плотности, объёму и фактической доле заполнения.','материальный баланс',1),
  ('dm7-2-014','bucket_elevator','capacity_available',14,'bucket_mass*speed*3600/(bucket_pitch/1000)','','','','','Производительность ковшей равна массе одного ковша, числу ковшей в секунду и времени в часе.','материальный баланс; кинематика',1),
  ('dm7-2-015','bucket_elevator','head_diameter',15,'2*bucket_width+200','','','','','Диаметр головочного барабана или приводной звёздочки принимают по ширине ковша и монтажному запасу.','компоновка нории; инженерное допущение',0),
  ('dm7-2-016','bucket_elevator','leg_height',16,'lift+head_diameter','','','','','Высота рабочей башмачно-головочной части равна подъёму плюс один головочный габарит.','геометрия нории',1),
  ('dm7-2-017','bucket_elevator','total_height',17,'lift+2*head_diameter','','','','','Полная высота складывается из высоты подъёма и габаритов головки и башмака.','компоновка оборудования',1),
  ('dm7-2-018','bucket_elevator','bucket_count',18,'ceil((2*lift+3.14159*head_diameter)/bucket_pitch)+1','','','','','Количество ковшей округляют вверх для двух вертикальных ветвей и дуги головочного барабана, добавляя замыкающий ковш.','геометрия замкнутого контура',1),
  ('dm7-2-019','bucket_elevator','clearance',19,'','elevator.clearance','','','','Боковой зазор кожуха выбирается справочным правилом и отделяет движущиеся ковши от стенки.','ГОСТ 12.2.003-91',0),
  ('dm7-2-020','bucket_elevator','edge',20,'','elevator.edge','','','','Запас по краю оставляет место между ковшом, лентой или цепью и кожухом.','ГОСТ 22644-77',0),
  ('dm7-2-021','bucket_elevator','casing_width',21,'bucket_width+2*clearance','','','','','Ширина кожуха равна ширине ковша с двумя боковыми зазорами.','компоновка оборудования',1),
  ('dm7-2-022','bucket_elevator','casing_depth',22,'bucket_depth+2*clearance','','','','','Глубина кожуха равна глубине ковша с двумя монтажными зазорами.','компоновка оборудования',1),
  ('dm7-2-023','bucket_elevator','gravity',23,'','elevator.gravity','','','','Ускорение свободного падения берётся из справочного правила, а не скрывается в формуле мощности.','механика',0),
  ('dm7-2-024','bucket_elevator','resistance_factor',24,'','elevator.resistance','','','','Коэффициент сопротивления ходовой части выбирается отдельным правилом для прозрачности запаса.','теория транспортных машин',0),
  ('dm7-2-025','bucket_elevator','lift_force',25,'mass_flow*gravity*lift_m','','','','','Сила подъёма определяется весовым расходом продукта и высотой подъёма.','механика',1),
  ('dm7-2-026','bucket_elevator','resistance_force',26,'lift_force*resistance_factor','','','','','Сопротивление принимают долей силы подъёма в предварительной тяговой модели.','теория транспортных машин',0),
  ('dm7-2-027','bucket_elevator','efficiency',27,'','elevator.efficiency','','','','КПД передачи берётся из справочного правила и уменьшает полезную мощность на приводе.','теория приводов',0),
  ('dm7-2-028','bucket_elevator','lift_power',28,'lift_force*speed/1000/efficiency','','','','','Мощность подъёма оценивается по силе, скорости и КПД; скорость связывает поток ковшей с работой привода.','механика подъёмных машин',0),
  ('dm7-2-029','bucket_elevator','power_calc',29,'(lift_force+resistance_force)*speed/1000/efficiency','','','','','Расчётная мощность равна тяговой силе, умноженной на скорость и делённой на КПД.','теория транспортных машин',0),
  ('dm7-2-030','bucket_elevator','reserve',30,'','elevator.reserve','','','','Коэффициент запаса привода хранится правилом и применяется после определения расчётной мощности.','ГОСТ 12.2.003-91',0),
  ('dm7-2-031','bucket_elevator','drive_power',31,'power_calc*reserve','','','','','Номинальную мощность привода принимают с запасом относительно расчётной мощности.','ГОСТ 12.2.003-91; теория приводов',0),
  ('dm7-2-032','bucket_elevator','drive_rpm',32,'60*speed/(3.14159*head_diameter/1000)','','','','','Частота вращения головочного органа следует из окружной скорости и диаметра.','кинематика вращения',1),
  ('dm7-2-033','bucket_elevator','torque',33,'9550*drive_power/drive_rpm','','','','','Крутящий момент связан с мощностью и частотой вращения законом T=9550P/n.','механика машин',1),
  ('dm7-2-034','bucket_elevator','tau',34,'','elevator.tau','','','','Допускаемое напряжение кручения задаётся справочным правилом до проверки материала и режима нагрузки.','сопротивление материалов',0),
  ('dm7-2-035','bucket_elevator','shaft_d_calc',35,'(16*torque*1000/(3.14159*tau))^(1/3)','','','','','Диаметр вала получают из условия кручения tau=16T/(pi*d^3).','сопротивление материалов',0),
  ('dm7-2-036','bucket_elevator','shaft_d',36,'shaft_d_calc','','','series.shaft','','Диаметр приводного вала округляют вверх по ряду нормальных размеров.','ГОСТ 6636-69',0),
  ('dm7-2-037','bucket_elevator','bolt_d',37,'','series.bolt','','','','Диаметр болтов кожуха берётся из ряда крепежа, а не произвольным значением.','ГОСТ 8724-2002',0),
  ('dm7-2-038','bucket_elevator','shaft_length',38,'casing_width+2*edge','','','','','Длина вала включает ширину кожуха и два выхода под опоры и крепление.','компоновка привода',0);

REPLACE INTO rita_design_limit (id, domain, lhs, op, rhs, cond, why, source) VALUES
  ('dm7-2-l001','bucket_elevator','capacity','>','0','','Производительность должна быть положительной для материального баланса.','ГОСТ 22644-77'),
  ('dm7-2-l002','bucket_elevator','density','>','0','','Насыпная плотность должна быть положительной для определения массы в ковше.','материальный баланс'),
  ('dm7-2-l003','bucket_elevator','lift','>','0','','Высота подъёма должна быть положительной для вертикального элеватора.','ГОСТ 22644-77'),
  ('dm7-2-l004','bucket_elevator','capacity_available','>=','capacity','','Расчётная вместимость ковшей должна быть не меньше заданной производительности.','материальный баланс'),
  ('dm7-2-l005','bucket_elevator','bucket_count','>=','4','','Замкнутый тяговый контур должен иметь несколько ковшей для устойчивой подачи.','ГОСТ 22644-77'),
  ('dm7-2-l006','bucket_elevator','shaft_d','>','0','','Диаметр приводного вала должен быть положительным после расчёта кручения.','ГОСТ 6636-69'),
  ('dm7-2-l007','bucket_elevator','drive_power','>','0','','Мощность привода должна быть положительной после учёта подъёма, сопротивления и КПД.','ГОСТ 12.2.003-91');

REPLACE INTO rita_design_child (domain, n, child, prefix, map, cond, why) VALUES
  ('bucket_elevator',1,'shaft_unit','drive','t=torque; tau=tau','','приводной вал является узлом элеватора и проверяется по кручению');

REPLACE INTO rita_design_emit (domain, n, cond, each, line) VALUES
  ('bucket_elevator',1,'','','box name=башмак size={casing_width},{casing_depth},300 at=0,{-casing_depth/2},0'),
  ('bucket_elevator',2,'','','box name=кожух_левая_ветвь size={casing_width},{casing_depth},{leg_height} at=0,{-casing_depth/2},300'),
  ('bucket_elevator',3,'','','cylinder name=головочный_орган d={head_diameter} h={casing_depth} axis=y at={0},{-casing_depth/2},{leg_height}'),
  ('bucket_elevator',4,'','','cylinder name=башмачный_орган d={head_diameter} h={casing_depth} axis=y at={0},{-casing_depth/2},300'),
  ('bucket_elevator',5,'','i=bucket_count','box name=ковш_{i+1} size={bucket_width},{bucket_depth},{bucket_height} at=0,{-bucket_depth/2},{300+i*bucket_pitch}'),
  ('bucket_elevator',6,'carrier=belt','','box name=лента size={bucket_width-2*edge},20,{2*lift+head_diameter} at={edge},{-10},300'),
  ('bucket_elevator',7,'carrier=chain','','box name=цепь_левая size={30},30,{2*lift+head_diameter} at={edge},{-15},300'),
  ('bucket_elevator',8,'carrier=chain','','box name=цепь_правая size={30},30,{2*lift+head_diameter} at={casing_width-edge-30},{-15},300'),
  ('bucket_elevator',9,'','','cylinder name=приводной_вал d={shaft_d} h={shaft_length} axis=y at=0,{-edge},{leg_height}'),
  ('bucket_elevator',10,'','','box name=разгрузочный_патрубок size={bucket_width},{bucket_width},{bucket_width} at={-bucket_width/2},0,{leg_height+head_diameter/2}');

REPLACE INTO rita_design_probe (domain, n, given, expect, tol, why) VALUES
  ('bucket_elevator',1,'{"capacity":5000,"density":750,"lift":6000,"carrier":"belt","discharge":"centrifugal","material":"bulk","drive_type":"motor_reducer"}','{"speed":2,"bucket_width":315,"bucket_pitch":472.5,"bucket_count":32,"capacity_available":56260.575,"drive_power":0.254333,"shaft_d":25,"casing_width":515,"total_height":7660}',0.02,'Ручной расчёт: ширина до ряда 281.1 мм, принято 315; ковш 315x110.25x189 мм, шаг 472.5 мм; число ковшей ceil((12000+3.14159*830)/472.5)+1=32; доступная производительность 56260.6 кг/ч; мощность с сопротивлением и запасом около 0.254 кВт; вал по кручению округлён до 25 мм.'),
  ('bucket_elevator',2,'{"capacity":12000,"density":600,"lift":10000,"carrier":"chain","discharge":"continuous","material":"grain","drive_type":"motor_reducer"}','{"speed":1.2,"bucket_width":630,"bucket_pitch":945,"bucket_count":28,"capacity_available":108020.304,"drive_power":0.6104,"shaft_d":45,"casing_width":830,"total_height":12920}',0.02,'Ручной расчёт: ширина до ряда 628.5 мм, принято 630; ковш 630x220.5x378 мм, шаг 945 мм; число ковшей ceil((20000+3.14159*1460)/945)+1=28; доступная производительность 108020.3 кг/ч; мощность с сопротивлением и запасом около 0.610 кВт; вал по кручению округлён до 45 мм.');

REPLACE INTO rita_design_norm (domain, n, standard, covers, kind, state, note, sure) VALUES
  ('bucket_elevator',1,'ГОСТ 22644-77','ленточные конвейеры и общие проектные параметры транспортирования','calc','partly','скорости и проектный ряд использованы предварительно; методика нории и тяговый расчёт требуют сверки',0),
  ('bucket_elevator',2,'ГОСТ 20-85','конвейерные ленты','quality','open','прочность, стык, огнестойкость и совместимость ленты не проверяются',0),
  ('bucket_elevator',3,'ГОСТ 4268-80','цепи приводные роликовые','geometry','open','цепь выбирается как вариант, но типоразмер, прочность и ресурс не рассчитываются',0),
  ('bucket_elevator',4,'ГОСТ 6636-69','нормальные диаметры приводного вала','geometry','partly','вал округляется по предварительному ряду; изгиб, усталость и посадки не проверяются',0),
  ('bucket_elevator',5,'ГОСТ 12.2.003-91','общие требования безопасности производственного оборудования','safety','open','ограждения, аварийный останов, блокировки, пылевзрывозащита и зоны защемления не проверяются',0),
  ('bucket_elevator',6,'ГОСТ 12.1.010-76','взрывобезопасность и предотвращение взрыва пыли','safety','open','категория пылевоздушной смеси, заземление и взрывная защита не определяются',0),
  ('bucket_elevator',7,'ТР ТС 010/2011','безопасность машин и оборудования','safety','open','оценка соответствия, защитные меры и обоснование безопасности не составляются',0),
  ('bucket_elevator',8,'ГОСТ 2.109-73','чертежи деталей и сборочных единиц ЕСКД','document','open','рабочие чертежи и спецификация автоматически не выпускаются',0),
  ('bucket_elevator',9,'ГОСТ 2.106-2019','спецификация и текстовые документы','document','open','паспорт, расчёт и ведомость элементов не выпускаются',0),
  ('bucket_elevator',10,'ISO 5048','расчёт ленточных конвейеров и тягового усилия','calc','open','полный расчёт натяжений и тяговой способности ленты не выполнен',0);

-- Отчёт: считаются скорость, поток, размеры и производительность ковша, шаг и число ковшей,
-- габариты кожуха и трассы, тяговые силы, мощность, частота, момент, вал и крепёж.
-- Допущены коэффициенты заполнения, размера, шага, сопротивления, КПД, запаса, форма ковша,
-- одинаковые головочный и башмачный органы и упрощённая геометрия ленты/цепи.
-- Сверить первыми: ГОСТ 22644-77, ГОСТ 20-85 и ГОСТ 4268-80 по типоразмерам,
-- скорости, прочности тягового органа, ковшам и соединениям; затем ISO 5048,
-- взрывозащиту по ГОСТ 12.1.010-76, ограждения и ТР ТС 010/2011.
