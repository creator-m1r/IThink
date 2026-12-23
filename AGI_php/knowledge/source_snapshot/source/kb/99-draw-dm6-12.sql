-- Ковшовый элеватор, задание dm6-12.
-- Эскизный контракт: ряды, коэффициенты и нормы требуют сверки инженером
-- с действующими стандартами, каталогом ленты и выбранными ковшами.
REPLACE INTO rita_draw_rule (id, code, topic, kind, subject, param, value, unit, cond, action, proc, step, system, standard, clause, sure, note) VALUES
  ('dm6-12-r001','bucket.series','bucket','value','объём ковша','ряд','1;2;4;6;8;12','l','','','',0,'BOTH','ГОСТ 2036-77; каталог изготовителя','',0,'предварительный ряд; сверить с формой и материалом ковша'),
  ('dm6-12-r002','bucket.width','bucket','value','ширина ковша','ширина','160','mm','bucket_volume_l<=4','','',0,'BOTH','каталог ковшей','',0,'эскизный типоразмер'),
  ('dm6-12-r003','bucket.width','bucket','value','ширина ковша','ширина','200','mm','bucket_volume_l>4;bucket_volume_l<=8','','',0,'BOTH','каталог ковшей','',0,'эскизный типоразмер'),
  ('dm6-12-r004','bucket.width','bucket','value','ширина ковша','ширина','250','mm','bucket_volume_l>8','','',0,'BOTH','каталог ковшей','',0,'эскизный типоразмер'),
  ('dm6-12-r005','bucket.head_diameter','bucket','value','диаметр приводной звёздочки','диаметр','315','mm','bucket_volume_l<=4','','',0,'BOTH','ГОСТ 2036-77; каталог изготовителя','',0,'эскизный выбор; сверить по шагу тягового органа'),
  ('dm6-12-r006','bucket.head_diameter','bucket','value','диаметр приводной звёздочки','диаметр','400','mm','bucket_volume_l>4','','',0,'BOTH','ГОСТ 2036-77; каталог изготовителя','',0,'эскизный выбор; сверить по шагу тягового органа'),
  ('dm6-12-r007','bucket.allowable_tension','bucket','value','допускаемое натяжение тягового органа','натяжение','6000','N','','','',0,'BOTH','ГОСТ 2036-77; каталог изготовителя','',0,'предварительное значение для проверки запаса'),
  ('dm6-12-r009','bucket.wall','bucket','value','стенка кожуха','толщина','4','mm','','','',0,'BOTH','ГОСТ 12.2.003-91','',0,'эскизная толщина; зависит от абразивности продукта'),
  ('dm6-12-r010','bucket.guard_margin','bucket','value','запас ограждения','запас','120','mm','','','',0,'BOTH','ISO 13857; ГОСТ 12.2.003-91','',0,'эскизный запас до опасной зоны');

REPLACE INTO rita_design_domain (domain, kind, title, goals, note, words) VALUES
  ('bucket_elevator','machine','Ковшовый элеватор','volumetric_flow bucket_rate bucket_capacity capacity_margin lift_m elevating_force resistance_force total_force belt_speed head_diameter drive_rpm power_calc motor_power torque tail_tension tight_tension allowable_tension tension_margin bucket_count casing_width casing_height stop_distance stop_energy','предварительный расчёт производительности, высоты подъёма, ковшей, тягового органа, привода, натяжения, кожуха и аварийного останова; окончательную конструкцию и оценку риска проверяет инженер','элеватор,элеваторн,ковш,ковшов,норию,зернов');

REPLACE INTO rita_design_var (domain, var, kind, title, unit, options, dflt, cue) VALUES
  ('bucket_elevator','capacity','input','Производительность','kg/h','','','производительност[ьи]* {n}'),
  ('bucket_elevator','density','input','Насыпная плотность продукта','kg/m3','','','плотност[ьи]* {n}'),
  ('bucket_elevator','lift','input','Высота подъёма','mm','','30000','высот[аеу]* подъ[её]м[а-я]* {n}'),
  ('bucket_elevator','bucket_volume_l','input','Номинальный объём ковша','l','','4','объ[её]м[а-я]* ковш[а-я]* {n}'),
  ('bucket_elevator','bucket_spacing','input','Шаг ковшей','mm','','400','шаг[а-я]* ковш[а-я]* {n}'),
  ('bucket_elevator','belt_speed','input','Скорость тягового органа','m/s','','1.5','скорост[ьи]* тягов[а-я]* {n}'),
  ('bucket_elevator','fill_ratio','input','Коэффициент заполнения ковша','ratio','','0.75','заполнен[ияью]* ковш[а-я]* {n}'),
  ('bucket_elevator','service_factor','input','Коэффициент режима привода','ratio','','1.3','коэффициент[а-я]* режим[а-я]* {n}'),
  ('bucket_elevator','efficiency','input','КПД привода','ratio','','0.85','кпд привод[а-я]* {n}'),
  ('bucket_elevator','stop_time','input','Время аварийного останова','s','','2','врем[яени]* аварийн[а-я]* останов[а-я]* {n}');

REPLACE INTO rita_design_calc (id, domain, var, n, expr, code, part, snap, cond, why, source, sure, verified) VALUES
  ('dm6-12-001','bucket_elevator','volumetric_flow',1,'capacity/(3600*density)','','','','','Объёмный расход равен массовой производительности, делённой на насыпную плотность','материальный баланс',1,0),
  ('dm6-12-002','bucket_elevator','bucket_rate',2,'belt_speed/(bucket_spacing/1000)','','','','','Частота прохождения ковшей определяется скоростью тягового органа и шагом ковшей','кинематика транспортирования',1,0),
  ('dm6-12-003','bucket_elevator','bucket_capacity',3,'bucket_volume_l/1000*fill_ratio*density*bucket_rate*3600','','','','','Производительность ковшей равна полезному объёму ковша, плотности и числу проходов в час','материальный баланс; ГОСТ 2036-77',0,0),
  ('dm6-12-004','bucket_elevator','capacity_margin',4,'bucket_capacity/capacity','','','','','Запас производительности равен отношению расчётной подачи ковшей к требуемой','материальный баланс',1,0),
  ('dm6-12-005','bucket_elevator','lift_m',5,'lift/1000','','','','','Высота подъёма переводится в метры для расчёта полезной мощности','геометрия',1,0),
  ('dm6-12-006','bucket_elevator','elevating_force',6,'capacity/3600*9.81*lift_m','','','','','Сила подъёма определяется весовым расходом продукта и высотой подъёма','механика; ГОСТ 2036-77',1,0),
  ('dm6-12-007','bucket_elevator','resistance_force',7,'capacity/3600*9.81*0.08','','','','','Сопротивление тягового органа оценивается долей веса транспортируемого потока','теория транспортных машин',0,0),
  ('dm6-12-008','bucket_elevator','total_force',8,'elevating_force+resistance_force','','','','','Расчётная сила складывает подъёмную составляющую и сопротивление движению','механика',1,0),
  ('dm6-12-009','bucket_elevator','head_diameter',9,'','bucket.head_diameter','','','','Диаметр приводной звёздочки выбирается по типоразмеру ковша и тяговому органу','ГОСТ 2036-77; каталог изготовителя',0,0),
  ('dm6-12-010','bucket_elevator','drive_rpm',10,'60*belt_speed/(3.14159265*head_diameter/1000)','','','','','Частота вращения приводной звёздочки следует из скорости и её окружности','кинематика вращения',1,0),
  ('dm6-12-011','bucket_elevator','power_calc',11,'total_force*belt_speed/1000/efficiency','','','','','Расчётная мощность учитывает тяговую силу, скорость и КПД привода','механика машин; ГОСТ 2036-77',0,0),
  ('dm6-12-012','bucket_elevator','motor_power',12,'power_calc*service_factor','','','','','Номинальная мощность получает запас на пуск и неравномерность загрузки','механика приводов',0,0),
  ('dm6-12-013','bucket_elevator','torque',13,'9550*motor_power/drive_rpm','','','','','Момент на приводной звёздочке связан с мощностью и частотой вращения','механика машин',1,0),
  ('dm6-12-014','bucket_elevator','tail_tension',14,'total_force*1.5','','','','','Натяжение сбегающей ветви содержит предварительный запас для устойчивого зацепления','теория тяговых органов',0,0),
  ('dm6-12-015','bucket_elevator','tight_tension',15,'tail_tension+total_force','','','','','Натяжение набегающей ветви равно натяжению сбегающей ветви плюс тяговая разность','теория тяговых органов',0,0),
  ('dm6-12-016','bucket_elevator','allowable_tension',16,'','bucket.allowable_tension','','','','Допускаемое натяжение берётся из предварительного правила для ширины ковша','ГОСТ 2036-77; каталог изготовителя',0,0),
  ('dm6-12-017','bucket_elevator','tension_margin',17,'allowable_tension/tight_tension','','','','','Запас натяжения равен отношению допускаемого натяжения к максимальному рабочему натяжению','ГОСТ 2036-77; сопротивление материалов',1,0),
  ('dm6-12-018','bucket_elevator','bucket_count',18,'ceil(lift/bucket_spacing)+1','','','','','Число ковшей покрывает высоту подъёма с добавлением концевого ковша','компоновка элеватора; ГОСТ 2036-77',1,0),
  ('dm6-12-019','bucket_elevator','bucket_width',19,'','bucket.width','','','','Ширина ковша выбирается по его объёму из предварительного ряда','каталог ковшей',0,0),
  ('dm6-12-020','bucket_elevator','wall',20,'','bucket.wall','','','','Толщина стенки кожуха берётся из предварительного конструктивного правила','ГОСТ 12.2.003-91',0,0),
  ('dm6-12-021','bucket_elevator','casing_width',21,'bucket_width+2*wall','','','','','Ширина кожуха включает ковш и две стенки с минимальным зазором','компоновка; ГОСТ 12.2.003-91',0,0),
  ('dm6-12-022','bucket_elevator','casing_height',22,'lift+head_diameter+head_diameter','','','','','Высота кожуха включает подъёмную часть и диаметры верхней и нижней головок','компоновка элеватора',0,0),
  ('dm6-12-023','bucket_elevator','stop_distance',23,'belt_speed*stop_time','','','','','Путь движения до остановки равен скорости тягового органа, умноженной на время останова','кинематика аварийного останова; ISO 13850',0,0),
  ('dm6-12-024','bucket_elevator','stop_energy',24,'0.5*(capacity/3600*lift_m*9.81)*belt_speed^2','','','','','Оценка энергии движения потока нужна для выбора безопасного останова и удержания','анализ опасностей; ISO 12100',0,0);

REPLACE INTO rita_design_limit (id, domain, lhs, op, rhs, cond, why, source) VALUES
  ('dm6-12-l001','bucket_elevator','capacity','>','0','','Производительность должна быть положительной для материального баланса','ГОСТ 2036-77'),
  ('dm6-12-l002','bucket_elevator','bucket_capacity','>=','capacity','','Ковши должны обеспечить заданную производительность','материальный баланс'),
  ('dm6-12-l003','bucket_elevator','tension_margin','>=','1.2','','Допускаемое натяжение должно иметь предварительный запас','ГОСТ 2036-77; каталог изготовителя'),
  ('dm6-12-l004','bucket_elevator','tight_tension','>','tail_tension','','Натяжение набегающей ветви должно превышать натяжение сбегающей','теория тяговых органов'),
  ('dm6-12-l005','bucket_elevator','stop_distance','>','0','','Аварийный останов должен иметь положительный расчётный путь для проверки доступа','ISO 13850'),
  ('dm6-12-l006','bucket_elevator','stop_distance','<=','2000','','Путь аварийного останова не должен превышать предварительный предел зоны доступа','ISO 13850; ISO 12100');

REPLACE INTO rita_design_child (domain, n, child, prefix, map, cond, why) VALUES
  ('bucket_elevator',1,'bearing_unit','head','radial_load=tight_tension; axial_load=0; rpm=drive_rpm; life_hours=20000; power=motor_power; shaft_diameter=40; bearing_bore=40','','опоры верхнего вала принимают натяжение тягового органа и проверяются по ресурсу'),
  ('bucket_elevator',2,'shaft_unit','drive','t=torque; tau=25','','верхний вал передаёт момент приводной звёздочке и проверяется по кручению');

REPLACE INTO rita_design_emit (domain, n, cond, each, line) VALUES
  ('bucket_elevator',1,'','','box name=кожух size={casing_height},{casing_width},{casing_width} at=0,{-casing_width/2},0'),
  ('bucket_elevator',2,'','','box name=подъёмная_ветвь size={lift},{bucket_width},{bucket_width} at=0,{-bucket_width/2},{bucket_width}'),
  ('bucket_elevator',3,'','i=bucket_count','box name=ковш_{i+1} size={bucket_spacing},{bucket_width},{bucket_volume_l*20} at={i*bucket_spacing},{-bucket_width/2},{bucket_width}'),
  ('bucket_elevator',4,'','','cylinder name=верхняя_звёздочка d={head_diameter} h={bucket_width} axis=y at={lift},{-bucket_width/2},{bucket_width}'),
  ('bucket_elevator',5,'','','box name=ограждение_привода size={head_diameter+240},{bucket_width+240},{head_diameter+240} at={lift},{-(bucket_width+240)/2},0'),
  ('bucket_elevator',6,'','','box name=зона_аварийного_останова size={stop_distance},{bucket_width+240},120 at={lift-stop_distance},{-(bucket_width+240)/2},0');

REPLACE INTO rita_design_probe (domain, n, given, expect, tol, why) VALUES
  ('bucket_elevator',1,'{"capacity":1800,"density":750,"lift":30000,"bucket_volume_l":4,"bucket_spacing":400,"belt_speed":1.5,"fill_ratio":0.75,"service_factor":1.3,"efficiency":0.85,"stop_time":2}','{"volumetric_flow":0.000666667,"bucket_rate":3.75,"bucket_capacity":30375,"capacity_margin":16.875,"lift_m":30,"elevating_force":147.15,"resistance_force":0.3924,"total_force":147.5424,"head_diameter":315,"drive_rpm":90.9457,"power_calc":0.260369,"motor_power":0.33848,"torque":35.544,"tail_tension":221.314,"tight_tension":368.856,"allowable_tension":6000,"tension_margin":16.2665,"bucket_count":76,"bucket_width":160,"casing_width":168,"casing_height":30630,"stop_distance":3,"stop_energy":165.54375}',0.02,'Независимая числовая проба: материальный баланс ковшей, подъём, привод, обе ветви натяжения, кожух и аварийный останов.'),
  ('bucket_elevator',2,'{"capacity":2400,"density":800,"lift":18000,"bucket_volume_l":8,"bucket_spacing":300,"belt_speed":2,"fill_ratio":0.8,"service_factor":1.25,"efficiency":0.88,"stop_time":1.5}','{"volumetric_flow":0.000833333,"bucket_rate":6.666667,"bucket_capacity":122880,"capacity_margin":51.2,"lift_m":18,"elevating_force":117.72,"resistance_force":0.5232,"total_force":118.2432,"head_diameter":400,"drive_rpm":95.493,"power_calc":0.268735,"motor_power":0.335919,"torque":33.594,"tail_tension":177.365,"tight_tension":295.608,"allowable_tension":6000,"tension_margin":20.297,"bucket_count":61,"bucket_width":200,"casing_width":208,"casing_height":18800,"stop_distance":3,"stop_energy":235.44}',0.02,'Вторая независимая числовая проба меняет объём ковша, шаг, высоту, скорость и режим; проверяет переход ряда и запас производительности.');

REPLACE INTO rita_design_norm (domain, n, standard, covers, kind, state, note, sure) VALUES
  ('bucket_elevator',1,'ГОСТ 2036-77','ковшовые элеваторы, параметры, тяговые органы и компоновка','geometry','partly','внесены эскизные ковши, звёздочки и натяжение; полный ряд исполнений требует сверки',0),
  ('bucket_elevator',2,'ГОСТ 12.2.003-91','безопасность производственного оборудования, кожухи и доступ','safety','partly','кожух показан эскизно; блокировки, защита от завала и обслуживание открыты',0),
  ('bucket_elevator',3,'ISO 12100:2010','идентификация опасностей и снижение риска машины','safety','partly','учтены движение, натяжение и остаточная энергия; полный анализ жизненного цикла открыт',0),
  ('bucket_elevator',4,'ISO 13850:2015','функция аварийного останова','safety','partly','рассчитаны путь и энергия останова; схема, категория и проверка функции не заданы',0),
  ('bucket_elevator',5,'ISO 13857:2019','безопасные расстояния до опасных зон','safety','open','запас ограждения эскизный; таблицы расстояний не сверены',0),
  ('bucket_elevator',6,'ТР ТС 010/2011','безопасность машин и оборудования','safety','open','обоснование безопасности и оценка соответствия не составляются',0),
  ('bucket_elevator',7,'ГОСТ 2.109-73','рабочие чертежи и документация ЕСКД','document','open','рабочие чертежи и спецификация автоматически не выпускаются',0);

-- Смысловой опрос Риты в этой среде был заблокирован разрешениями до запуска PHP;
-- поэтому ожидания живой речи не выдуманы. Числовые пробы рассчитаны независимо.
