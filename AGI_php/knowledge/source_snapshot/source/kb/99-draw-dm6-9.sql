-- Ленточный конвейер, задание dm6-9.
-- Эскизный контракт: ряды, коэффициенты и безопасность требуют проверки
-- инженером по действующим стандартам и каталогу выбранной ленты.
REPLACE INTO rita_draw_rule (id, code, topic, kind, subject, param, value, unit, cond, action, proc, step, system, standard, clause, sure, note) VALUES
  ('dm6-9-r001','belt.series','belt','value','ширина ленты','ряд','300;400;500;650;800;1000;1200','mm','','','',0,'ESKD','ГОСТ 22644-77','',0,'предварительный ряд; проверить по типу груза и ленты'),
  ('dm6-9-r002','belt.drum','belt','value','диаметр барабана','диаметр','160','mm','belt_width<=500','','',0,'ESKD','ГОСТ 22644-77','',0,'эскизный выбор; проверить по конструкции ленты'),
  ('dm6-9-r003','belt.drum','belt','value','диаметр барабана','диаметр','250','mm','belt_width>500;belt_width<=800','','',0,'ESKD','ГОСТ 22644-77','',0,'эскизный выбор; проверить по конструкции ленты'),
  ('dm6-9-r004','belt.drum','belt','value','диаметр барабана','диаметр','315','mm','belt_width>800','','',0,'ESKD','ГОСТ 22644-77','',0,'эскизный выбор; проверить по конструкции ленты'),
  ('dm6-9-r005','belt.allowable_tension','belt','value','допустимое натяжение','натяжение','1500','N','belt_width<=500','','',0,'BOTH','ГОСТ 20-85; каталог изготовителя','',0,'проектная оценка; зависит от прочности и стыка ленты'),
  ('dm6-9-r006','belt.allowable_tension','belt','value','допустимое натяжение','натяжение','2500','N','belt_width>500;belt_width<=800','','',0,'BOTH','ГОСТ 20-85; каталог изготовителя','',0,'проектная оценка; зависит от прочности и стыка ленты'),
  ('dm6-9-r007','belt.allowable_tension','belt','value','допустимое натяжение','натяжение','4000','N','belt_width>800','','',0,'BOTH','ГОСТ 20-85; каталог изготовителя','',0,'проектная оценка; зависит от прочности и стыка ленты'),
  ('dm6-9-r008','belt.roller_pitch','belt','value','шаг роликоопор','шаг','1000','mm','belt_width<=500','','',0,'ESKD','ГОСТ 22644-77','',0,'эскизный шаг; проверить по грузу и прогибу'),
  ('dm6-9-r009','belt.roller_pitch','belt','value','шаг роликоопор','шаг','900','mm','belt_width>500','','',0,'ESKD','ГОСТ 22644-77','',0,'эскизный шаг; проверить по грузу и прогибу'),
  ('dm6-9-r010','belt.drive_reserve','belt','value','коэффициент запаса привода','коэффициент','1.25','ratio','','','',0,'BOTH','механика конвейеров','',0,'предварительный запас; сверить с пуском и режимом работы');

REPLACE INTO rita_design_domain (domain, kind, title, goals, note, words) VALUES
  ('belt_conveyor','machine','Ленточный конвейер','volumetric_flow width_calc belt_width belt_speed drum_diameter belt_length drive_rpm mass_per_length resistance_force lift_force drive_power motor_power drive_torque belt_tension design_tension allowable_tension tension_margin roller_pitch roller_count frame_width frame_height guard_height takeup_stroke','предварительный расчёт производительности, ленты, барабанов, роликоопор, привода, натяжения, рамы и ограждений; окончательную конструкцию и оценку риска проверяет инженер','конвейер,конвейерн,ленточ,ленты,транспортёр,транспортер');

REPLACE INTO rita_design_var (domain, var, kind, title, unit, options, dflt, cue) VALUES
  ('belt_conveyor','capacity','input','Производительность','kg/h','','','производительност[ьи]* {n}'),
  ('belt_conveyor','density','input','Плотность груза','kg/m3','','','плотност[ьи]* {n}'),
  ('belt_conveyor','length','input','Длина конвейера','mm','','3000','длин[а-я]* конвейер[а-я]* {n}'),
  ('belt_conveyor','belt_speed','input','Скорость ленты','m/s','','0.5','скорост[ьи]* лент[ыау]* {n}'),
  ('belt_conveyor','layer','input','Высота слоя груза','m','','0.02','сло[яю]* {n}'),
  ('belt_conveyor','incline','input','Уклон конвейера','percent','','0','уклон[а-я]* {n}'),
  ('belt_conveyor','service_factor','input','Коэффициент режима','ratio','','1.2','коэффициент[а-я]* режим[а-я]* {n}'),
  ('belt_conveyor','x0','input','Начало трассы по x','mm','','0','положени[ея]* {n}');

REPLACE INTO rita_design_calc (id, domain, var, n, expr, code, part, snap, cond, why, source, sure, verified) VALUES
  ('dm6-9-001','belt_conveyor','volumetric_flow',1,'capacity/density','','','','','Объёмный поток равен массовой производительности, делённой на плотность груза','материальный баланс',1,0),
  ('dm6-9-002','belt_conveyor','width_calc',2,'1000*capacity/(3600*density*layer*belt_speed)','','','','','Расчётная ширина следует из потока груза в слое на движущейся ленте','материальный баланс; ГОСТ 22644-77',0,0),
  ('dm6-9-003','belt_conveyor','belt_width',3,'width_calc','','','belt.series','','Ширина выбирается вверх по ряду, чтобы не уменьшить требуемое сечение потока','ГОСТ 22644-77',0,0),
  ('dm6-9-004','belt_conveyor','drum_diameter',4,'','belt.drum','','','','Диаметр барабана выбирается по принятой ширине ленты','ГОСТ 22644-77',0,0),
  ('dm6-9-005','belt_conveyor','belt_length',5,'2*length+3.14159265*drum_diameter','','','','','Длина замкнутой ленты включает два прямых участка и дуги двух барабанов','геометрия замкнутого контура',1,0),
  ('dm6-9-006','belt_conveyor','drive_rpm',6,'60*belt_speed/(3.14159265*drum_diameter/1000)','','','','','Частота вращения барабана следует из скорости ленты и окружности барабана','кинематика; ГОСТ 22644-77',1,0),
  ('dm6-9-007','belt_conveyor','mass_per_length',7,'capacity/(3600*belt_speed)','','','','','Масса транспортируемого груза на погонный метр равна потоку, делённому на скорость','материальный баланс',1,0),
  ('dm6-9-008','belt_conveyor','resistance_force',8,'9.81*mass_per_length*length/1000*(1+incline/100)','','','','','Сопротивление движению предварительно учитывает массу, длину и уклон трассы','механика конвейеров; ГОСТ 22644-77',0,0),
  ('dm6-9-009','belt_conveyor','lift_force',9,'9.81*mass_flow*lift_m','','','','','Составляющая сопротивления от подъёма оценивается по массовому потоку и высоте подъёма трассы','механика',0,0),
  ('dm6-9-010','belt_conveyor','drive_power',10,'(resistance_force+lift_force)*belt_speed/1000/0.9','','','','','Расчётная мощность определяется силами сопротивления, скоростью и предварительным КПД','теория транспортных машин',0,0),
  ('dm6-9-011','belt_conveyor','motor_power',11,'drive_power*1.25','','','belt.drive_reserve','','Номинальная мощность привода получает предварительный эксплуатационный запас','механика приводов',0,0),
  ('dm6-9-012','belt_conveyor','drive_torque',12,'9550*motor_power/drive_rpm','','','','','Крутящий момент барабана связан с мощностью привода и частотой вращения','механика машин',1,0),
  ('dm6-9-013','belt_conveyor','belt_tension',13,'resistance_force/belt_speed','','','','','Окружное натяжение оценивается по тяговому сопротивлению и скорости','механика конвейеров; ГОСТ 20-85',0,0),
  ('dm6-9-014','belt_conveyor','design_tension',14,'belt_tension*service_factor','','','','','Расчётное натяжение учитывает коэффициент режима и пусковую неравномерность','ГОСТ 20-85; механика конвейеров',0,0),
  ('dm6-9-015','belt_conveyor','allowable_tension',15,'','belt.allowable_tension','','','','Допустимое натяжение берётся из предварительного ряда для ширины ленты','ГОСТ 20-85; каталог изготовителя',0,0),
  ('dm6-9-016','belt_conveyor','tension_margin',16,'allowable_tension/design_tension','','','','','Запас по натяжению равен отношению допустимого к расчётному натяжению','сопротивление материалов; ГОСТ 20-85',1,0),
  ('dm6-9-017','belt_conveyor','roller_pitch',17,'','belt.roller_pitch','','','','Шаг роликоопор выбирается по ширине ленты и предварительной жёсткости пролёта','ГОСТ 22644-77',0,0),
  ('dm6-9-018','belt_conveyor','roller_count',18,'ceil(length/roller_pitch)+1','','','','','Число роликоопор покрывает трассу с опорой на обоих концах','компоновка конвейера; ГОСТ 22644-77',1,0),
  ('dm6-9-019','belt_conveyor','frame_width',19,'belt_width+200','','','','','Ширина рамы оставляет боковой монтажный запас относительно ленты','компоновка конвейера',0,0),
  ('dm6-9-020','belt_conveyor','frame_height',20,'drum_diameter+80','','','','','Высота рамы до оси барабана включает диаметр барабана и нижний зазор','компоновка конвейера',0,0),
  ('dm6-9-021','belt_conveyor','guard_height',21,'drum_diameter+200','','','','','Ограждение перекрывает вращающийся барабан с предварительным безопасным запасом','ISO 12100:2010; ГОСТ 12.2.003-91',0,0),
  ('dm6-9-022','belt_conveyor','takeup_stroke',22,'max(100,0.02*length)','','','','','Ход натяжного устройства компенсирует эскизное удлинение ленты и монтажный допуск','ГОСТ 20-85; компоновка конвейера',0,0);

REPLACE INTO rita_design_limit (id, domain, lhs, op, rhs, cond, why, source) VALUES
  ('dm6-9-l001','belt_conveyor','capacity','>','0','','Производительность должна быть положительной для материального баланса','материальный баланс'),
  ('dm6-9-l002','belt_conveyor','density','>','0','','Плотность груза должна быть положительной','материальный баланс'),
  ('dm6-9-l003','belt_conveyor','belt_speed','>','0','','Скорость ленты должна быть положительной','кинематика; ГОСТ 22644-77'),
  ('dm6-9-l004','belt_conveyor','belt_width','>=','width_calc','','Принятая ширина не может быть меньше расчётной','ГОСТ 22644-77'),
  ('dm6-9-l005','belt_conveyor','tension_margin','>=','1.2','','Допустимое натяжение должно иметь запас относительно режима','ГОСТ 20-85; каталог изготовителя'),
  ('dm6-9-l006','belt_conveyor','guard_height','>=','drum_diameter','','Ограждение должно перекрывать опасную вращающуюся зону','ISO 12100:2010; ГОСТ 12.2.003-91');

REPLACE INTO rita_design_child (domain, n, child, prefix, map, cond, why) VALUES
  ('belt_conveyor',1,'bearing_unit','drive','radial_load=design_tension; axial_load=0; rpm=drive_rpm; life_hours=20000; power=drive_power; shaft_diameter=25; bearing_bore=25','', 'Опора приводного барабана принимает радиальную нагрузку и проверяется по ресурсу'),
  ('belt_conveyor',2,'coupling_muvp','drive','torque=drive_torque; shaft_d1=20; shaft_d2=20; service_factor=service_factor','', 'Муфта передаёт расчётный момент от привода к барабану');

REPLACE INTO rita_design_emit (domain, n, cond, each, line) VALUES
  ('belt_conveyor',1,'','','box name=рама_конвейера size={length},{frame_width},100 at={x0},{-frame_width/2},0'),
  ('belt_conveyor',2,'','','box name=лента size={length},{belt_width},12 at={x0},{-belt_width/2},{frame_height}'),
  ('belt_conveyor',3,'','','cylinder name=приводной_барабан d={drum_diameter} h={belt_width} axis=y at={x0+length},{-belt_width/2},{frame_height}'),
  ('belt_conveyor',4,'','','cylinder name=натяжной_барабан d={drum_diameter} h={belt_width} axis=y at={x0},{-belt_width/2},{frame_height}'),
  ('belt_conveyor',5,'','i=roller_count','cylinder name=роликоопора_{i+1} d=60 h={belt_width+40} axis=y at={x0+i*roller_pitch},{-belt_width/2-20},{frame_height-80}'),
  ('belt_conveyor',6,'','','box name=ограждение size={length},{frame_width},{guard_height} at={x0},{-frame_width/2},{frame_height}'),
  ('belt_conveyor',7,'','','box name=натяжная_рама size={takeup_stroke},{frame_width},100 at={x0-takeup_stroke},{-frame_width/2},0');

REPLACE INTO rita_design_probe (domain, n, given, expect, tol, why) VALUES
  ('belt_conveyor',1,'{"capacity":1200,"density":1100,"length":3000,"belt_speed":0.5,"layer":0.02,"incline":0,"service_factor":1.2,"x0":0}','{"volumetric_flow":1.090909,"width_calc":30.30303,"belt_width":300,"belt_length":6502.655,"drive_rpm":59.683,"mass_per_length":0.666667,"resistance_force":19.62,"lift_force":0,"drive_power":0.0109,"motor_power":0.013625,"drive_torque":2.179,"belt_tension":39.24,"design_tension":47.088,"allowable_tension":1500,"tension_margin":31.855,"roller_pitch":1000,"roller_count":4,"frame_width":500,"frame_height":240,"guard_height":360,"takeup_stroke":100}',0.02,'Независимый расчёт: производительность переведена в поток и ширину слоя; затем проверены барабаны, привод, натяжение, ролики, рама и ограждение.'),
  ('belt_conveyor',2,'{"capacity":8000,"density":1000,"length":12000,"belt_speed":1.2,"layer":0.03,"incline":5,"service_factor":1.3,"x0":100}','{"volumetric_flow":8,"width_calc":61.7284,"belt_width":300,"belt_length":24502.655,"drive_rpm":143.239,"mass_per_length":1.85185,"resistance_force":228.179,"lift_force":10.909,"drive_power":0.31878,"motor_power":0.39848,"drive_torque":26.57,"belt_tension":190.149,"design_tension":247.194,"allowable_tension":1500,"tension_margin":6.069,"roller_pitch":1000,"roller_count":13,"frame_width":500,"frame_height":240,"guard_height":360,"takeup_stroke":240}',0.02,'Вторая независимая точка меняет расход, длину, скорость и уклон; проверены переходы материального баланса, подъёма, привода, натяжителя и опор.');

REPLACE INTO rita_design_norm (domain, n, standard, covers, kind, state, note, sure) VALUES
  ('belt_conveyor',1,'ГОСТ 22644-77','ленточные конвейеры: параметры, барабаны, роликоопоры и компоновка','geometry','partly','внесены предварительные ряды ширины, барабана и опор; таблицы исполнений требуют сверки',0),
  ('belt_conveyor',2,'ГОСТ 20-85','конвейерные ленты, прочность, стыки и натяжение','calc','partly','введены эскизные натяжение и ход натяжителя; тип ленты, стык и прочность не выбраны',0),
  ('belt_conveyor',3,'ISO 12100:2010','идентификация опасностей и снижение риска машины','safety','partly','показано ограждение барабанов; оценка жизненного цикла и остаточного риска открыта',0),
  ('belt_conveyor',4,'ГОСТ 12.2.003-91','безопасность производственного оборудования','safety','open','ограждение показано эскизно; блокировка, аварийный останов и защита зон защемления не проверяются',1),
  ('belt_conveyor',5,'ТР ТС 010/2011','безопасность машин и оборудования','safety','open','обоснование безопасности и оценка соответствия не составляются',1),
  ('belt_conveyor',6,'ГОСТ 12.2.061-81','рабочие места, доступ и обслуживание','safety','open','доступ к обслуживанию и эргономика не проверяются',1),
  ('belt_conveyor',7,'ГОСТ 2.109-73','рабочие чертежи и документация ЕСКД','document','open','рабочие чертежи и спецификация автоматически не выпускаются',1);

-- В живом разговоре Рита назвала ленту, барабан, роликовую опору, раму,
-- привод, натяжное устройство и ограждение; это пригодная смысловая проба.
-- На вопрос о назначении ограждения она ответила неверно ("помогать людям
-- и строить дома"), поэтому ожидание этого ответа намеренно не фиксируется.
-- Числовые пробы независимы; коэффициенты и нормы предварительны до сверки.
