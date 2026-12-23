-- Аппарат с мешалкой, задание dm8-12.
-- Предварительный контракт: объём, вязкость, теплообмен, момент, вал,
-- лопасти, корпус, уплотнение, опоры и ограждение. Коэффициенты требуют
-- проверки инженером по действующим редакциям ГОСТ.
DELETE FROM rita_design_calc WHERE domain = 'agitated_vessel';
DELETE FROM rita_design_limit WHERE domain = 'agitated_vessel';
DELETE FROM rita_design_emit WHERE domain = 'agitated_vessel';
DELETE FROM rita_design_probe WHERE domain = 'agitated_vessel';
DELETE FROM rita_design_norm WHERE domain = 'agitated_vessel';
DELETE FROM rita_design_var WHERE domain = 'agitated_vessel';
DELETE FROM rita_design_domain WHERE domain = 'agitated_vessel';

REPLACE INTO rita_draw_rule (id, code, topic, kind, subject, param, value, unit, cond, action, proc, step, system, standard, clause, sure, note) VALUES
  ('dm8-12-r001','dm8-12.pi','agitated_vessel','value','число пи','константа','3.14159265','','','','',0,'BOTH','геометрия','',1,''),
  ('dm8-12-r002','dm8-12.series.diameter','agitated_vessel','value','ряд диаметров корпуса','ряд','800;1000;1200;1400;1600;1800;2000;2200;2400;2600;2800;3000','mm','','','',0,'ESKD','ГОСТ 34233.1-2017','',0,'сверить с действующим рядом'),
  ('dm8-12-r003','dm8-12.series.thickness','agitated_vessel','value','ряд толщин листа','ряд','4;5;6;8;10;12;14;16;18;20;22;25;28;30;32;36;40','mm','','','',0,'ESKD','ГОСТ 34233.1-2017','',0,'сверить с материалом и поставкой'),
  ('dm8-12-r004','dm8-12.series.shaft','agitated_vessel','value','ряд диаметров вала','ряд','20;25;30;35;40;45;50;55;60;70;80;90;100','mm','','','',0,'BOTH','ГОСТ 25.504-82','',0,'посадки и шпонка не рассчитаны'),
  ('dm8-12-r005','dm8-12.gravity','agitated_vessel','value','ускорение свободного падения','ускорение','9.81','m/s2','','','',0,'BOTH','ГОСТ 14249-89','',1,'справочное значение'),
  ('dm8-12-r006','dm8-12.dynamic_factor','agitated_vessel','value','коэффициент динамичности','коэффициент','1.3','ratio','','','',0,'BOTH','ГОСТ 25.504-82','',0,'спектр вибрации не рассчитан'),
  ('dm8-12-r007','dm8-12.power_factor','agitated_vessel','value','коэффициент запаса мощности','коэффициент','1.2','ratio','','','',0,'BOTH','ГОСТ 25.504-82','',0,'пусковой режим не проверен'),
  ('dm8-12-r008','dm8-12.blade_count','agitated_vessel','value','число лопастей','ряд','2;3;4;6','count','','','',0,'BOTH','ГОСТ 25.504-82','',0,'схема мешалки требует выбора'),
  ('dm8-12-r009','dm8-12.guard_gap','agitated_vessel','value','зазор ограждения','зазор','100','mm','','','',0,'BOTH','ГОСТ 12.2.003-91','',0,'проверить доступность опасной зоны');

REPLACE INTO rita_design_domain (domain, kind, title, goals, note, words) VALUES
  ('agitated_vessel','machine','Аппарат с мешалкой','D H H_cyl t_shell t_head impeller_d shaft_d seal_d jacket_d jacket_area heat_duty torque dynamic_torque support_load guard_d','предварительный расчёт аппарата по объёму, вязкости, теплообмену, моменту, скорости, уплотнению и опорам; не заменяет проект по действующим НД','аппарат,реактор,сосуд,ёмкост,емкост,мешалк,лопаст,перемешив,вал,привод,уплотнен,рубашк,теплообмен,вязкост,огражден');

REPLACE INTO rita_design_var (domain, var, kind, title, unit, options, dflt, cue) VALUES
  ('agitated_vessel','volume','input','Рабочий объём','m3','','','объ[её]м {n}'),
  ('agitated_vessel','pressure','input','Рабочее избыточное давление','MPa','','','давлен[иея]* {n}'),
  ('agitated_vessel','temperature','input','Расчётная температура','C','','','температур[аеы]* {n}'),
  ('agitated_vessel','density','input','Плотность среды','kg/m3','','','плотност[ьи]* сред[ыеы]* {n}'),
  ('agitated_vessel','viscosity','input','Динамическая вязкость среды','mPa.s','','','вязкост[ьи]* {n}'),
  ('agitated_vessel','speed','input','Частота вращения мешалки','rpm','','','частот[аеы]* вращен[ияею]* {n}'),
  ('agitated_vessel','power','input','Мощность привода','kW','','','мощност[ьи]* привод[аеу]* {n}'),
  ('agitated_vessel','power_factor','input','Коэффициент запаса мощности','ratio','','1.2','коэффициент запас[ауы]* мощност[ьи]* {n}'),
  ('agitated_vessel','dynamic_factor','input','Коэффициент динамичности','ratio','','1.3','коэффициент динамичност[ьи]* {n}'),
  ('agitated_vessel','test_pressure','input','Пробное давление','MPa','','','пробн[оеому]* давлен[иея]* {n}'),
  ('agitated_vessel','corrosion','input','Прибавка на коррозию','mm','','1.5','коррозионн[аяой]* прибавк[ауы]* {n}'),
  ('agitated_vessel','allowable','input','Допускаемое напряжение корпуса','MPa','','120','допускаем[оеому]* напряжен[иея]* {n}'),
  ('agitated_vessel','weld_factor','input','Коэффициент прочности шва','ratio','','0.85','коэффициент прочност[ьи]* шв[аеу]* {n}'),
  ('agitated_vessel','head_factor','input','Коэффициент формы днища','ratio','','0.9','коэффициент форм[ыые]* днищ[аеу]* {n}'),
  ('agitated_vessel','aspect','input','Отношение высоты цилиндра к диаметру','ratio','','1.2','отношен[иея]* высот[ыеу]* к диаметр[уы]* {n}'),
  ('agitated_vessel','head_ratio','input','Отношение глубины днища к диаметру','ratio','','0.25','отношен[иея]* глубин[ыеу]* днищ[аеу]* {n}'),
  ('agitated_vessel','impeller_ratio','input','Отношение диаметра мешалки к корпусу','ratio','','0.35','отношен[иея]* диаметр[аеу]* мешалк[иуы]* к корпус[уы]* {n}'),
  ('agitated_vessel','clearance_ratio','input','Относительный нижний зазор','ratio','','0.1','зазор[ауы]* мешалк[иуы]* {n}'),
  ('agitated_vessel','shaft_allowable','input','Допускаемое касательное напряжение вала','MPa','','45','допускаем[оеому]* касательн[оеому]* напряжен[иея]* вал[аеу]* {n}'),
  ('agitated_vessel','seal_ratio','input','Отношение диаметра уплотнения к валу','ratio','','1.5','отношен[иея]* диаметр[аеу]* уплотнен[ияию]* к вал[аеу]* {n}'),
  ('agitated_vessel','jacket_gap','input','Радиальный зазор рубашки','mm','','50','зазор[ауы]* рубашк[иуе]* {n}'),
  ('agitated_vessel','jacket_height_ratio','input','Доля высоты рубашки','ratio','','0.8','дол[яи]* высот[ыеу]* рубашк[иуе]* {n}'),
  ('agitated_vessel','heat_transfer_coeff','input','Коэффициент теплопередачи','W/m2K','','600','коэффициент теплопередач[иию]* {n}'),
  ('agitated_vessel','delta_temp','input','Расчётный перепад температур','K','','40','перепад[аеу]* температур[ыоеу]* {n}'),
  ('agitated_vessel','support_ratio','input','Отношение диаметра опоры к корпусу','ratio','','1.3','отношен[иея]* диаметр[аеу]* опор[ыеу]* к корпус[уы]* {n}'),
  ('agitated_vessel','support_count','input','Число опор','count','','4','числ[оае]* опор[аы]* {n}'),
  ('agitated_vessel','blade_count','input','Число лопастей','count','','4','числ[оае]* лопаст[ейия]* {n}'),
  ('agitated_vessel','nozzle_d','input','Диаметр штуцера','mm','','100','диаметр[аеу]* штуцер[аеу]* {n}'),
  ('agitated_vessel','guard_d','input','Размер ограждения мешалки','mm','','900','размер[аеу]* огражден[ияию]* мешалк[иы]* {n}'),
  ('agitated_vessel','alpha','input','Коэффициент линейного расширения','mm/mC','','0.012','коэффициент линейн[огоым]* расширен[ияию]* {n}'),
  ('agitated_vessel','gravity','input','Ускорение свободного падения','m/s2','','9.81','ускорен[иея]* свободного паден[ияию]* {n}');

REPLACE INTO rita_design_calc (id, domain, var, n, expr, code, snap, cond, why, source, sure, verified) VALUES
  ('dm8-12-001','agitated_vessel','pi',1,'','dm8-12.pi','','','Число пи используется в геометрии корпуса, мешалки и рубашки.','геометрия',1,0),
  ('dm8-12-002','agitated_vessel','p_design',2,'pressure','','','','Расчётное давление принимается из заданного режима.','ГОСТ 34233.1-2017',0,0),
  ('dm8-12-003','agitated_vessel','p_test',3,'test_pressure','','','','Пробное давление задаётся режимом испытания.','ГОСТ 34233.1-2017',0,0),
  ('dm8-12-004','agitated_vessel','D_calc',4,'(4*volume*1000000000/(pi*aspect))^(1/3)','','','','Диаметр получают из объёма цилиндрической части и отношения высоты к диаметру.','ГОСТ 34233.1-2017',1,0),
  ('dm8-12-005','agitated_vessel','D',5,'D_calc','','dm8-12.series.diameter','','Диаметр выбирают вверх по конструктивному ряду.','ГОСТ 34233.1-2017',0,0),
  ('dm8-12-006','agitated_vessel','H_cyl',6,'aspect*D','','','','Высота цилиндрической части следует из компоновочного отношения.','ГОСТ 34233.1-2017',1,0),
  ('dm8-12-007','agitated_vessel','head_depth',7,'head_ratio*D','','','','Глубина днища задаётся его отношением к диаметру.','ГОСТ 34233.1-2017',0,0),
  ('dm8-12-008','agitated_vessel','H',8,'H_cyl+2*head_depth','','','','Габаритная высота включает цилиндр и два днища.','ГОСТ 34233.1-2017',1,0),
  ('dm8-12-009','agitated_vessel','t_shell_calc',9,'p_design*D/(2*allowable*weld_factor-p_design)+corrosion','','','','Толщину обечайки оценивают по мембранному условию с прибавкой.','ГОСТ 34233.1-2017',0,0),
  ('dm8-12-010','agitated_vessel','t_shell',10,'t_shell_calc','','dm8-12.series.thickness','','Номинальную толщину обечайки округляют вверх по ряду листа.','ГОСТ 34233.1-2017',0,0),
  ('dm8-12-011','agitated_vessel','t_head_calc',11,'p_design*D/(2*allowable*weld_factor*head_factor-0.2*p_design)+corrosion','','','','Толщину днища считают отдельно с учётом формы.','ГОСТ 34233.1-2017',0,0),
  ('dm8-12-012','agitated_vessel','t_head',12,'t_head_calc','','dm8-12.series.thickness','','Номинальную толщину днища округляют вверх по ряду.','ГОСТ 34233.1-2017',0,0),
  ('dm8-12-013','agitated_vessel','fluid_mass',13,'density*volume','','','','Массу среды получают из плотности и рабочего объёма.','ГОСТ 34233.1-2017',1,0),
  ('dm8-12-014','agitated_vessel','fluid_weight',14,'fluid_mass*gravity','','','','Вес среды получают из массы и ускорения свободного падения.','ГОСТ 14249-89',1,0),
  ('dm8-12-015','agitated_vessel','support_d',15,'support_ratio*D','','','','Диаметр опоры задаётся передачей нагрузки на фундамент.','ГОСТ 14249-89',0,0),
  ('dm8-12-016','agitated_vessel','support_load',16,'fluid_weight/support_count','','','','Вес среды предварительно распределяется между опорами.','ГОСТ 14249-89',0,0),
  ('dm8-12-017','agitated_vessel','impeller_d',17,'impeller_ratio*D','','','','Диаметр лопастной мешалки получают из диаметра корпуса.','ГОСТ 25.504-82',0,0),
  ('dm8-12-018','agitated_vessel','clearance',18,'clearance_ratio*D','','','','Нижний зазор мешалки задаётся относительно корпуса.','ГОСТ 25.504-82',0,0),
  ('dm8-12-019','agitated_vessel','viscosity_factor',19,'1+viscosity/1000','','','','Вязкость повышает предварительный коэффициент мощности.','ГОСТ 25.504-82',0,0),
  ('dm8-12-020','agitated_vessel','power_design',20,'power*power_factor*viscosity_factor','','','','Расчётная мощность учитывает запас и вязкость среды.','ГОСТ 25.504-82',0,0),
  ('dm8-12-021','agitated_vessel','torque',21,'9550*power_design/speed','','','','Крутящий момент связывает мощность и скорость вращения.','ГОСТ 25.504-82',1,0),
  ('dm8-12-022','agitated_vessel','shaft_d_calc',22,'(16*torque*1000/(pi*shaft_allowable))^(1/3)','','','','Диаметр сплошного вала оценивают по кручению.','ГОСТ 25.504-82',1,0),
  ('dm8-12-023','agitated_vessel','shaft_d',23,'shaft_d_calc','','dm8-12.series.shaft','','Диаметр вала округляют вверх по ряду.','ГОСТ 25.504-82',0,0),
  ('dm8-12-024','agitated_vessel','seal_d',24,'seal_ratio*shaft_d','','','','Диаметр уплотнения получают из диаметра вала.','ГОСТ 34233.1-2017',0,0),
  ('dm8-12-025','agitated_vessel','dynamic_torque',25,'torque*dynamic_factor','','','','Динамический момент учитывает нестационарную нагрузку.','ГОСТ 25.504-82',0,0),
  ('dm8-12-026','agitated_vessel','blade_force',26,'dynamic_torque*1000/(impeller_d/2)','','','','Окружную силу лопастей оценивают по моменту и радиусу.','ГОСТ 25.504-82',0,0),
  ('dm8-12-027','agitated_vessel','jacket_d',27,'D+2*jacket_gap','','','','Наружный диаметр рубашки включает два радиальных зазора.','ГОСТ 14249-89',0,0),
  ('dm8-12-028','agitated_vessel','jacket_height',28,'jacket_height_ratio*H_cyl','','','','Высота рубашки задаётся долей цилиндрической части.','ГОСТ 14249-89',0,0),
  ('dm8-12-029','agitated_vessel','jacket_area',29,'pi*D*jacket_height/1000000','','','','Площадь теплообмена оценивают по цилиндрической поверхности.','ГОСТ 14249-89',1,0),
  ('dm8-12-030','agitated_vessel','heat_duty',30,'heat_transfer_coeff*jacket_area*delta_temp/1000','','','','Тепловую нагрузку оценивают по площади и перепаду температур.','ГОСТ 14249-89',0,0),
  ('dm8-12-031','agitated_vessel','jacket_volume',31,'pi*((jacket_d/1000)^2-(D/1000)^2)/4*(jacket_height/1000)','','','','Объём полости рубашки получают разностью цилиндров.','ГОСТ 14249-89',1,0),
  ('dm8-12-032','agitated_vessel','nozzle_area',32,'pi*nozzle_d^2/4','','','','Площадь штуцера нужна для оценки местной силы давления.','ГОСТ 34233.1-2017',0,0),
  ('dm8-12-033','agitated_vessel','nozzle_thrust',33,'p_design*nozzle_area','','','','Силу давления на штуцер учитывают при проверке укрепления.','ГОСТ 34233.1-2017',0,0),
  ('dm8-12-034','agitated_vessel','thermal_expansion',34,'alpha*(D/1000)*(temperature-20)','','','','Температурное перемещение оценивают по коэффициенту расширения.','ГОСТ 25.504-82',0,0);

REPLACE INTO rita_design_limit (id, domain, lhs, op, rhs, cond, why, source) VALUES
  ('dm8-12-l001','agitated_vessel','volume','>','0','','Рабочий объём должен быть положительным.','геометрия'),
  ('dm8-12-l002','agitated_vessel','pressure','>','0','','Рабочее избыточное давление должно быть положительным.','ГОСТ 34233.1-2017'),
  ('dm8-12-l003','agitated_vessel','temperature','>','-60','','Ниже предела нужна отдельная проверка материала.','ГОСТ 34233.1-2017'),
  ('dm8-12-l004','agitated_vessel','speed','>','0','','Скорость нужна для расчёта момента.','ГОСТ 25.504-82'),
  ('dm8-12-l005','agitated_vessel','viscosity','>','0','','Вязкость должна быть положительной.','ГОСТ 25.504-82'),
  ('dm8-12-l006','agitated_vessel','p_test','>','pressure','','Пробное давление должно превышать рабочее.','ГОСТ 34233.1-2017'),
  ('dm8-12-l007','agitated_vessel','t_shell','>=','t_shell_calc','','Номинальная обечайка не может быть тоньше расчётной.','ГОСТ 34233.1-2017'),
  ('dm8-12-l008','agitated_vessel','t_head','>=','t_head_calc','','Номинальное днище не может быть тоньше расчётного.','ГОСТ 34233.1-2017'),
  ('dm8-12-l009','agitated_vessel','shaft_d','>=','shaft_d_calc','','Номинальный вал не может быть меньше диаметра по кручению.','ГОСТ 25.504-82'),
  ('dm8-12-l010','agitated_vessel','jacket_d','>','D','','Рубашка должна иметь полость вокруг корпуса.','ГОСТ 14249-89'),
  ('dm8-12-l011','agitated_vessel','heat_duty','>','0','','Тепловая нагрузка должна быть положительной.','ГОСТ 14249-89'),
  ('dm8-12-l012','agitated_vessel','guard_d','>','impeller_d','','Ограждение должно выходить за габарит лопастей.','ГОСТ 12.2.003-91');

REPLACE INTO rita_design_emit (domain, n, cond, each, line) VALUES
  ('agitated_vessel',1,'','','tube name=корпус d={D} id={D-2*t_shell} h={H_cyl} at={D/2},0,{head_depth}'),
  ('agitated_vessel',2,'','','cylinder name=днище_нижнее d={D} h={t_head} at={D/2},0,0'),
  ('agitated_vessel',3,'','','cylinder name=днище_верхнее d={D} h={t_head} at={D/2},0,{head_depth+H_cyl}'),
  ('agitated_vessel',4,'','','cylinder name=вал d={shaft_d} h={H} at={D/2},0,0'),
  ('agitated_vessel',5,'','','cylinder name=ступица_мешалки d={shaft_d*2} h={t_shell} at={D/2-shaft_d},0,{head_depth+clearance}'),
  ('agitated_vessel',6,'','i=blade_count','box name=лопасть_{i+1} size={impeller_d/2},{t_shell},{t_shell} at={D/2+shaft_d/2},0,{head_depth+clearance}'),
  ('agitated_vessel',7,'','','tube name=рубашка d={jacket_d} id={D} h={jacket_height} at={jacket_d/2},0,{head_depth}'),
  ('agitated_vessel',8,'','','tube name=уплотнение d={seal_d} id={shaft_d} h={2*t_shell} at={D/2},0,{head_depth+H_cyl}'),
  ('agitated_vessel',9,'','','tube name=опора d={support_d} id={support_d-2*t_shell} h={support_d/2} at={D/2},0,{0-support_d/2}'),
  ('agitated_vessel',10,'','','box name=ограждение_мешалки size={guard_d},{guard_d},{t_shell} at={D/2-guard_d/2},0,{head_depth+clearance}'),
  ('agitated_vessel',11,'','','tube name=штуцер d={nozzle_d} id={nozzle_d-2*t_shell} h={2*t_shell+80} axis=z at={D/2},0,{head_depth+H_cyl}');

REPLACE INTO rita_design_probe (domain, n, given, expect, tol, why) VALUES
  ('agitated_vessel',1,'{"volume":5,"pressure":0.4,"temperature":80,"density":1000,"viscosity":1,"speed":120,"power":7.5,"test_pressure":0.55,"corrosion":2,"allowable":120,"weld_factor":0.85,"head_factor":0.9,"aspect":1.2,"head_ratio":0.25,"impeller_ratio":0.35,"clearance_ratio":0.1,"shaft_allowable":45,"seal_ratio":1.5,"jacket_gap":50,"jacket_height_ratio":0.8,"heat_transfer_coeff":600,"delta_temp":40,"support_ratio":1.3,"support_count":4,"blade_count":4,"nozzle_d":100,"alpha":0.012,"dynamic_factor":1.3,"power_factor":1.2,"gravity":9.81,"guard_d":900}','{"D":1800,"H_cyl":2160,"H":3060,"t_shell":6,"t_head":6,"impeller_d":630,"shaft_d":45,"seal_d":67.5,"jacket_d":1900,"jacket_area":9.766,"heat_duty":234.4,"p_test":0.55,"dynamic_torque":932.056}','0.03','Ручной расчёт корпуса, вала, лопастей, рубашки и динамического момента; вязкость включена в коэффициент мощности.'),
  ('agitated_vessel',2,'{"volume":2,"pressure":0.8,"temperature":140,"density":850,"viscosity":120,"speed":60,"power":11,"test_pressure":1.1,"corrosion":2,"allowable":120,"weld_factor":0.85,"head_factor":0.9,"aspect":1.2,"head_ratio":0.25,"impeller_ratio":0.35,"clearance_ratio":0.1,"shaft_allowable":45,"seal_ratio":1.5,"jacket_gap":50,"jacket_height_ratio":0.8,"heat_transfer_coeff":600,"delta_temp":60,"support_ratio":1.3,"support_count":4,"blade_count":6,"nozzle_d":100,"alpha":0.012,"dynamic_factor":1.3,"power_factor":1.2,"gravity":9.81,"guard_d":700}','{"D":1400,"H_cyl":1680,"H":2380,"t_shell":8,"t_head":10,"impeller_d":490,"shaft_d":70,"seal_d":105,"jacket_d":1500,"jacket_area":5.91,"heat_duty":212.8,"p_test":1.1,"dynamic_torque":3059.1}','0.03','Проба вязкой среды: повышенная вязкость увеличивает расчётную мощность и динамический момент.');

REPLACE INTO rita_design_norm (domain, n, standard, covers, kind, state, note, sure) VALUES
  ('agitated_vessel',1,'ГОСТ 34233.1-2017','обечайка, днища, отверстия и местные нагрузки','calc','partly','мембранные оценки заведены; укрепление отверстий, устойчивость и циклическая прочность открыты',0),
  ('agitated_vessel',2,'ГОСТ 14249-89','корпус, опоры и теплообменная рубашка','calc','partly','компоновка рубашки и опор заведена; полная прочность узлов открыта',0),
  ('agitated_vessel',3,'ГОСТ 25.504-82','расчёты на прочность при температурных воздействиях','calc','partly','момент, кручение и температурное перемещение оценены; усталость и вибрация открыты',0),
  ('agitated_vessel',4,'ГОСТ 12.2.003-91','безопасность производственного оборудования и ограждение','safety','partly','ограждение выдано в RCL; блокировки и аварийный останов открыты',0),
  ('agitated_vessel',5,'ГОСТ 2.109-73','чертёж общего вида и ЕСКД','document','open','рабочие чертежи и спецификация автоматически не выпускаются',0);
