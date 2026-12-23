-- Ленточный конвейер, задание dm6-5.
-- Предварительный проект: размеры и коэффициенты требуют сверки с действующими
-- редакциями ГОСТ 22644, ГОСТ 20 и оценкой риска по ISO 12100.
REPLACE INTO rita_draw_rule (id, code, topic, kind, subject, param, value, unit, cond, action, proc, step, system, standard, clause, sure, note) VALUES
  ('dm6-5-r001','belt.series','belt','value','ширина ленты','ряд','300;400;500;650;800;1000;1200','mm','','','',0,'ESKD','ГОСТ 22644-77','',0,'ряд для предварительного выбора; сверить с исполнением ленты'),
  ('dm6-5-r002','belt.drum','belt','value','диаметр приводного барабана','диаметр','160','mm','belt_width<=500','','',0,'ESKD','ГОСТ 22644-77','',0,'эскизный выбор; сверить по конструкции и числу прокладок'),
  ('dm6-5-r003','belt.drum','belt','value','диаметр приводного барабана','диаметр','250','mm','belt_width>500;belt_width<=800','','',0,'ESKD','ГОСТ 22644-77','',0,'эскизный выбор; сверить по конструкции и числу прокладок'),
  ('dm6-5-r004','belt.drum','belt','value','диаметр приводного барабана','диаметр','315','mm','belt_width>800','','',0,'ESKD','ГОСТ 22644-77','',0,'эскизный выбор; сверить по конструкции и числу прокладок'),
  ('dm6-5-r005','belt.allowable_tension','belt','value','допустимое натяжение ленты','натяжение','1500','N','belt_width<=500','','',0,'BOTH','ГОСТ 20; каталог изготовителя','',0,'проектная оценка, зависит от ленты и стыка'),
  ('dm6-5-r006','belt.allowable_tension','belt','value','допустимое натяжение ленты','натяжение','2500','N','belt_width>500;belt_width<=800','','',0,'BOTH','ГОСТ 20; каталог изготовителя','',0,'проектная оценка, зависит от ленты и стыка'),
  ('dm6-5-r007','belt.allowable_tension','belt','value','допустимое натяжение ленты','натяжение','4000','N','belt_width>800','','',0,'BOTH','ГОСТ 20; каталог изготовителя','',0,'проектная оценка, зависит от ленты и стыка'),
  ('dm6-5-r008','belt.roller_pitch','belt','value','шаг роликоопор','шаг','1000','mm','belt_width<=500','','',0,'ESKD','ГОСТ 22644-77','',0,'эскизный шаг; зависит от груза и жёсткости ленты'),
  ('dm6-5-r009','belt.roller_pitch','belt','value','шаг роликоопор','шаг','900','mm','belt_width>500','','',0,'ESKD','ГОСТ 22644-77','',0,'эскизный шаг; зависит от груза и жёсткости ленты');

REPLACE INTO rita_design_domain (domain, kind, title, goals, note, words) VALUES
  ('belt_conveyor','machine','Ленточный конвейер','volumetric_flow belt_speed width_calc belt_width drum_diameter drive_rpm mass_per_length resistance_force drive_power drive_torque belt_tension design_tension allowable_tension tension_margin roller_pitch roller_count frame_width guard_height takeup_stroke','предварительный расчёт производительности, ленты, барабанов, роликоопор, привода, натяжения и ограждения; окончательную конструкцию и оценку риска проверяет инженер','конвейер,конвейерн,ленточ,ленты,транспортёр,транспортер');

REPLACE INTO rita_design_var (domain, var, kind, title, unit, options, dflt, cue) VALUES
  ('belt_conveyor','capacity','input','Производительность','kg/h','','','производительност[ьи]* {n}'),
  ('belt_conveyor','density','input','Плотность продукта','kg/m3','','','плотност[ьи]* {n}'),
  ('belt_conveyor','length','input','Длина конвейера','mm','','3000','длин[ауы]* конвейер[ауы]* {n}'),
  ('belt_conveyor','belt_speed','input','Скорость ленты','m/s','','0.5','скорост[ьи]* лент[ыау]* {n}'),
  ('belt_conveyor','layer','input','Высота слоя продукта','m','','0.02','сло[яю]* {n}'),
  ('belt_conveyor','incline','input','Уклон конвейера','percent','','0','уклон[ауы]* {n}'),
  ('belt_conveyor','service_factor','input','Коэффициент режима','ratio','','1.2','коэффициент[а-я]* режим[а-я]* {n}'),
  ('belt_conveyor','x0','input','Положение по x','mm','','0','положени[ея]* {n}');

REPLACE INTO rita_design_calc (id, domain, var, n, expr, code, part, snap, cond, why, source, sure, verified) VALUES
  ('dm6-5-001','belt_conveyor','volumetric_flow',1,'capacity/density','','','','','Объёмный поток равен массовой производительности, делённой на плотность продукта','материальный баланс',1,0),
  ('dm6-5-002','belt_conveyor','width_calc',2,'1000*capacity/(3600*density*layer*belt_speed)','','','','','Расчётная ширина следует из потока материала в слое на движущейся ленте','материальный баланс; ГОСТ 22644-77',0,0),
  ('dm6-5-003','belt_conveyor','belt_width',3,'width_calc','','','belt.series','','Ширину принимают вверх по стандартному ряду, чтобы не уменьшить проходное сечение','ГОСТ 22644-77',0,0),
  ('dm6-5-004','belt_conveyor','drum_diameter',4,'','belt.drum','','','','Диаметр приводного барабана выбирают по ширине ленты и её конструктивному исполнению','ГОСТ 22644-77',0,0),
  ('dm6-5-005','belt_conveyor','drive_rpm',5,'60*belt_speed/(3.14159265*drum_diameter/1000)','','','','','Частота вращения барабана определяется скоростью ленты и длиной окружности барабана','кинематика; ГОСТ 22644-77',1,0),
  ('dm6-5-006','belt_conveyor','mass_per_length',6,'capacity/(3600*belt_speed)','','','','','Масса транспортируемого продукта на погонный метр равна потоку, делённому на скорость','материальный баланс',1,0),
  ('dm6-5-007','belt_conveyor','resistance_force',7,'9.81*mass_per_length*length/1000*(1+incline/100)','','','','','Сопротивление движению предварительно учитывает массу продукта, длину и подъём','механика конвейеров; ГОСТ 22644-77',0,0),
  ('dm6-5-008','belt_conveyor','drive_power',8,'resistance_force*belt_speed/1000','','','','','Мощность привода равна произведению сопротивления на скорость с переводом в киловатты','механика конвейеров; ГОСТ 22644-77',0,0),
  ('dm6-5-009','belt_conveyor','drive_torque',9,'9550*drive_power/drive_rpm','','','','','Момент на барабане связан с мощностью и частотой вращения','механика машин',1,0),
  ('dm6-5-010','belt_conveyor','belt_tension',10,'resistance_force/belt_speed','','','','','Окружное натяжение ленты оценивается по тяговому сопротивлению и скорости','механика конвейеров; ГОСТ 20',0,0),
  ('dm6-5-011','belt_conveyor','design_tension',11,'belt_tension*service_factor','','','','','Расчётное натяжение включает коэффициент режима и пусковую неравномерность','ГОСТ 20; механика конвейеров',0,0),
  ('dm6-5-012','belt_conveyor','allowable_tension',12,'','belt.allowable_tension','','','','Допустимое натяжение берётся для выбранной ширины и исполнения ленты','ГОСТ 20; каталог изготовителя',0,0),
  ('dm6-5-013','belt_conveyor','tension_margin',13,'allowable_tension/design_tension','','','','','Запас по натяжению равен отношению допустимого натяжения к расчётному','сопротивление материалов; ГОСТ 20',1,0),
  ('dm6-5-014','belt_conveyor','roller_pitch',14,'','belt.roller_pitch','','','','Шаг роликоопор выбирается по ширине ленты и предварительной жёсткости пролёта','ГОСТ 22644-77',0,0),
  ('dm6-5-015','belt_conveyor','roller_count',15,'ceil(length/roller_pitch)+1','','','','','Число роликоопор покрывает длину трассы с опорой на обоих концах','компоновка конвейера; ГОСТ 22644-77',0,0),
  ('dm6-5-016','belt_conveyor','frame_width',16,'belt_width+200','','','','','Ширина рамы оставляет монтажный и боковой запас относительно ленты','компоновка конвейера',0,0),
  ('dm6-5-017','belt_conveyor','guard_height',17,'drum_diameter+200','','','','','Высота ограждения перекрывает вращающийся барабан и оставляет безопасный запас','ISO 12100:2010; ГОСТ 22644-77',0,0),
  ('dm6-5-018','belt_conveyor','takeup_stroke',18,'max(100,0.02*length)','','','','','Ход натяжного устройства компенсирует удлинение ленты и монтажный допуск','ГОСТ 20; компоновка конвейера',0,0);

REPLACE INTO rita_design_limit (id, domain, lhs, op, rhs, cond, why, source) VALUES
  ('dm6-5-l001','belt_conveyor','capacity','>','0','','Производительность должна быть положительной для передачи продукта','материальный баланс'),
  ('dm6-5-l002','belt_conveyor','density','>','0','','Плотность должна быть положительной для перехода от массы к объёму','материальный баланс'),
  ('dm6-5-l003','belt_conveyor','belt_speed','>','0','','Лента должна двигаться с положительной скоростью','кинематика; ГОСТ 22644-77'),
  ('dm6-5-l004','belt_conveyor','belt_width','>=','width_calc','','Принятая ширина не может быть меньше расчётной','ГОСТ 22644-77'),
  ('dm6-5-l005','belt_conveyor','tension_margin','>=','1.2','','Допустимое натяжение должно иметь запас относительно расчётного режима','ГОСТ 20; каталог изготовителя'),
  ('dm6-5-l006','belt_conveyor','guard_height','>=','drum_diameter','','Ограждение должно перекрывать опасную вращающуюся зону барабана','ISO 12100:2010');

REPLACE INTO rita_design_child (domain, n, child, prefix, map, cond, why) VALUES
  ('belt_conveyor',1,'bearing_unit','drive','radial_load=design_tension; axial_load=0; rpm=drive_rpm; life_hours=20000; power=drive_power; shaft_diameter=25; bearing_bore=25','', 'Опора приводного барабана принимает радиальную нагрузку и проверяется по ресурсу'),
  ('belt_conveyor',2,'coupling_muvp','drive','torque=drive_torque; shaft_d1=20; shaft_d2=20; service_factor=service_factor','', 'Муфта соединяет вал двигателя с приводным барабаном и передаёт расчётный момент; диаметр согласован с типоразмером муфты');

REPLACE INTO rita_design_emit (domain, n, cond, each, line) VALUES
  ('belt_conveyor',1,'','','box name=рама_конвейера size={length},{frame_width},100 at={x0},{-frame_width/2},0'),
  ('belt_conveyor',2,'','','box name=лента size={length},{belt_width},12 at={x0},{-belt_width/2},800'),
  ('belt_conveyor',3,'','','cylinder name=приводной_барабан d={drum_diameter} h={belt_width} axis=y at={x0+length},{-belt_width/2},800'),
  ('belt_conveyor',4,'','','cylinder name=натяжной_барабан d={drum_diameter} h={belt_width} axis=y at={x0},{-belt_width/2},800'),
  ('belt_conveyor',5,'','i=roller_count','cylinder name=роликоопора_{i+1} d=60 h={belt_width+40} axis=y at={x0+i*roller_pitch},{-belt_width/2-20},790'),
  ('belt_conveyor',6,'','','box name=ограждение size={length},{frame_width},{guard_height} at={x0},{-frame_width/2},800');

REPLACE INTO rita_design_probe (domain, n, given, expect, tol, why) VALUES
  ('belt_conveyor',1,'{"capacity":1200,"density":1100,"length":3000,"belt_speed":0.5,"layer":0.02,"incline":0,"service_factor":1.2,"x0":0}','{"volumetric_flow":1.090909,"width_calc":30.30303,"belt_width":300,"drum_diameter":160,"drive_rpm":59.683,"mass_per_length":0.666667,"resistance_force":19.62,"drive_power":0.00981,"drive_torque":1.569,"belt_tension":39.24,"design_tension":47.088,"allowable_tension":1500,"tension_margin":31.855,"roller_pitch":1000,"roller_count":4,"frame_width":500,"guard_height":360,"takeup_stroke":100}',0.02,'Ручной расчёт: объёмный поток 1200/1100; ширина потока около 30.3 мм, принята 300 мм; барабан 160 мм; сопротивление 9.81×0.6667×3; натяжение 19.62/0.5, затем запас 1.2.'),
  ('belt_conveyor',2,'{"capacity":8000,"density":1000,"length":12000,"belt_speed":1.2,"layer":0.03,"incline":5,"service_factor":1.3,"x0":100}','{"volumetric_flow":8,"width_calc":61.7284,"belt_width":300,"drum_diameter":160,"drive_rpm":143.239,"mass_per_length":1.85185,"resistance_force":228.179,"drive_power":0.273815,"drive_torque":18.256,"belt_tension":190.149,"design_tension":247.194,"allowable_tension":1500,"tension_margin":6.069,"roller_pitch":1000,"roller_count":13,"frame_width":500,"guard_height":360,"takeup_stroke":240}',0.02,'Ручной расчёт: для 8 т/ч и уклона 5 процентов поток даёт ширину около 61.7 мм, стандартный ряд даёт 300 мм; далее проверены барабан, мощность, натяжение и ход натяжителя.');

REPLACE INTO rita_design_norm (domain, n, standard, covers, kind, state, note, sure) VALUES
  ('belt_conveyor',1,'ГОСТ 22644-77','ленточные конвейеры: основные параметры, размеры и компоновка','geometry','partly','внесены ширина ленты, барабаны и шаг опор; полные типоразмеры и исполнения требуют сверки',0),
  ('belt_conveyor',2,'ГОСТ 20-85','конвейерные ленты: технические требования и натяжение','calc','partly','введено предварительное натяжение и запас; конструкцию ленты, стык и рабочие режимы нужно сверить',0),
  ('belt_conveyor',3,'ГОСТ 22644-77','производительность и параметры транспортирования','calc','partly','производительность связана с шириной, слоем и скоростью; коэффициенты заполнения не разложены',0),
  ('belt_conveyor',4,'ISO 12100:2010','идентификация опасностей и снижение риска машины','safety','partly','выпущено ограждение барабанов; анализ жизненного цикла, доступов, блокировки и остаточного риска открыт',0),
  ('belt_conveyor',5,'ГОСТ 12.2.003-91','общие требования безопасности производственного оборудования','safety','open','ограждение показано эскизно, блокировка, аварийный останов и обслуживание не проверяются',1),
  ('belt_conveyor',6,'ГОСТ 2.109-73','рабочие чертежи и требования ЕСКД','document','open','рабочие чертежи, посадки и спецификация автоматически не выпускаются',1),
  ('belt_conveyor',7,'ТР ТС 010/2011','безопасность машин и оборудования','safety','open','обоснование безопасности и оценка соответствия не составляются',1);

-- Пробы сначала заданы Рите в живом чате. Первая дала состав конвейера и пригодна
-- как смысловая ручная проверка; вторая ответила про шнековое питательное ограждение,
-- что неверно: речь шла о назначении ограждения ленточного конвейера, поэтому ожидание
-- не фиксируется как правильное.
-- Числа и нормы предварительные: инженер сверяет действующие ГОСТ 22644 и ГОСТ 20,
-- каталог ленты, тяговую способность, стык, ролики, привод и полный анализ риска ISO 12100.
