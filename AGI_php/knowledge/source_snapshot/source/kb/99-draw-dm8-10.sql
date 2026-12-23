-- Аппарат с мешалкой, задание dm8-10.
-- Предварительный проект: расчёты и коэффициенты требуют проверки инженером по действующим НД.
-- Контракт заменяет предыдущий вариант pressure_vessel, чтобы область загружалась целиком.
DELETE FROM rita_design_calc WHERE domain = 'pressure_vessel';
DELETE FROM rita_design_limit WHERE domain = 'pressure_vessel';
DELETE FROM rita_design_emit WHERE domain = 'pressure_vessel';
DELETE FROM rita_design_probe WHERE domain = 'pressure_vessel';
DELETE FROM rita_design_norm WHERE domain = 'pressure_vessel';
DELETE FROM rita_design_var WHERE domain = 'pressure_vessel';
DELETE FROM rita_design_domain WHERE domain = 'pressure_vessel';

REPLACE INTO rita_draw_rule (id, code, topic, kind, subject, param, value, unit, cond, action, proc, step, system, standard, clause, sure, note) VALUES
  ('dm8-10-r001','dm8-10.pi','pressure_vessel','value','число пи','константа','3.14159265','','','','',0,'BOTH','геометрия','',0,'проверить точность константы'),
  ('dm8-10-r002','dm8-10.design_factor','pressure_vessel','value','коэффициент расчётного давления','коэффициент','1.1','ratio','','','',0,'ESKD','ГОСТ 34233.1-2017','',0,'предварительное значение'),
  ('dm8-10-r003','dm8-10.test_factor','pressure_vessel','value','коэффициент пробного давления','коэффициент','1.25','ratio','','','',0,'ESKD','ГОСТ 34233.2-2015','',0,'предварительное значение'),
  ('dm8-10-r004','dm8-10.allowable','pressure_vessel','value','допускаемое напряжение корпуса','напряжение','120','MPa','','','',0,'ESKD','ГОСТ 34233.1-2017','',0,'уточнить по материалу и температуре'),
  ('dm8-10-r005','dm8-10.weld_factor','pressure_vessel','value','коэффициент прочности сварного шва','коэффициент','0.85','ratio','','','',0,'ESKD','ГОСТ 34233.1-2017','',0,'зависит от контроля сварки'),
  ('dm8-10-r006','dm8-10.head_factor','pressure_vessel','value','коэффициент формы днища','коэффициент','0.9','ratio','','','',0,'ESKD','ГОСТ 34233.1-2017','',0,'предварительная оценка'),
  ('dm8-10-r007','dm8-10.series.diameter','pressure_vessel','value','ряд диаметров корпуса','ряд','800;1000;1200;1400;1600;1800;2000;2200;2400;2600;2800;3000','mm','','','',0,'ESKD','ГОСТ 9617-76','',0,'сверить с действующим сортаментом'),
  ('dm8-10-r008','dm8-10.series.thickness','pressure_vessel','value','ряд толщин листа','ряд','4;5;6;8;10;12;14;16;18;20;22;25;28;30;32;36;40','mm','','','',0,'ESKD','ГОСТ 19903-2015','',0,'сверить с материалом и поставкой'),
  ('dm8-10-r009','dm8-10.series.shaft','pressure_vessel','value','ряд диаметров вала','ряд','20;25;30;35;40;45;50;55;60;70;80;90;100','mm','','','',0,'BOTH','ГОСТ 23360-78','',0,'шпоночный узел отдельно не рассчитан'),
  ('dm8-10-r010','dm8-10.gravity','pressure_vessel','value','ускорение свободного падения','ускорение','9.81','m/s2','','','',0,'BOTH','механика','',0,'проверить принятое значение'),
  ('dm8-10-r011','dm8-10.dynamic_factor','pressure_vessel','value','коэффициент динамичности мешалки','коэффициент','1.3','ratio','','','',0,'BOTH','динамика машин','',0,'спектр вибрации не рассчитан'),
  ('dm8-10-r012','dm8-10.power_factor','pressure_vessel','value','коэффициент запаса мощности','коэффициент','1.2','ratio','','','',0,'BOTH','машиностроительный расчёт','',0,'пусковой режим не проверен'),
  ('dm8-10-r013','dm8-10.jacket_gap','pressure_vessel','value','радиальный зазор рубашки','зазор','50','mm','','','',0,'BOTH','компоновка','',0,'прочность рубашки не рассчитана'),
  ('dm8-10-r014','dm8-10.jacket_height','pressure_vessel','value','доля высоты рубашки','отношение','0.8','ratio','','','',0,'BOTH','теплообмен','',0,'рубашка не покрывает днища'),
  ('dm8-10-r015','dm8-10.heat_transfer','pressure_vessel','value','коэффициент теплопередачи','коэффициент','600','W/m2K','','','',0,'BOTH','теплообмен','',0,'предварительная оценка для жидкости'),
  ('dm8-10-r016','dm8-10.seal_ratio','pressure_vessel','value','отношение диаметра уплотнения к валу','отношение','1.5','ratio','','','',0,'BOTH','ISO 14159','',0,'компоновочная оценка'),
  ('dm8-10-r017','dm8-10.series.blades','pressure_vessel','value','ряд числа лопастей','ряд','2;3;4;6','count','','','',0,'BOTH','мешалки','',0,'выбор схемы требует проверки'),
  ('dm8-10-r018','dm8-10.nozzle','pressure_vessel','value','диаметр штуцера','диаметр','100','mm','','','',0,'ESKD','ГОСТ 28338-89','',0,'отверстие и укрепление не проверены');

REPLACE INTO rita_design_domain (domain, kind, title, goals, note, words) VALUES
  ('pressure_vessel','machine','Аппарат с мешалкой','D H H_cyl t_shell t_head p_test impeller_d shaft_d seal_d jacket_d jacket_area heat_duty torque dynamic_torque','предварительный расчёт корпуса под давлением, вала, лопастной мешалки, привода, уплотнения, рубашки теплообмена, опоры и динамической нагрузки; не заменяет проект по действующим НД','аппарат,реактор,сосуд,ёмкост,емкост,мешалк,лопаст,перемешив,вал,привод,уплотнен,рубашк,теплообмен,давлен');

REPLACE INTO rita_design_var (domain, var, kind, title, unit, options, dflt, cue) VALUES
  ('pressure_vessel','volume','input','Рабочий объём','m3','','','объ[её]м {n}'),
  ('pressure_vessel','pressure','input','Рабочее избыточное давление','MPa','','','давлен[иея]* {n}'),
  ('pressure_vessel','temperature','input','Расчётная температура','C','','','температур[аеы]* {n}'),
  ('pressure_vessel','density','input','Плотность среды','kg/m3','','','плотност[ьи]* сред[ыеы]* {n}'),
  ('pressure_vessel','viscosity','input','Динамическая вязкость среды','mPa.s','','','вязкост[ьи]* {n}'),
  ('pressure_vessel','speed','input','Частота вращения мешалки','rpm','','','частот[аеы]* вращен[ияею]* {n}'),
  ('pressure_vessel','power','input','Мощность привода','kW','','','мощност[ьи]* привод[аеу]* {n}'),
  ('pressure_vessel','test_pressure','input','Пробное давление','MPa','','','пробн[оеому]* давлен[иея]* {n}'),
  ('pressure_vessel','corrosion','input','Прибавка на коррозию','mm','','1.5','коррозионн[аяой]* прибавк[ауы]* {n}'),
  ('pressure_vessel','allowable','input','Допускаемое напряжение корпуса','MPa','','120','допускаем[оеому]* напряжен[иея]* {n}'),
  ('pressure_vessel','weld_factor','input','Коэффициент прочности шва','ratio','','0.85','коэффициент прочност[ьи]* шв[аеу]* {n}'),
  ('pressure_vessel','head_factor','input','Коэффициент формы днища','ratio','','0.9','коэффициент форм[ыые]* днищ[аеу]* {n}'),
  ('pressure_vessel','aspect','input','Отношение высоты цилиндра к диаметру','ratio','','1.2','отношен[иея]* высот[ыеу]* к диаметр[уы]* {n}'),
  ('pressure_vessel','head_ratio','input','Отношение глубины днища к диаметру','ratio','','0.25','отношен[иея]* глубин[ыеу]* днищ[аеу]* {n}'),
  ('pressure_vessel','impeller_ratio','input','Отношение диаметра мешалки к корпусу','ratio','','0.35','отношен[иея]* диаметр[аеу]* мешалк[иуы]* к корпус[уы]* {n}'),
  ('pressure_vessel','clearance_ratio','input','Относительный нижний зазор','ratio','','0.1','зазор[ауы]* мешалк[иуы]* {n}'),
  ('pressure_vessel','shaft_allowable','input','Допускаемое касательное напряжение вала','MPa','','45','допускаем[оеому]* касательн[оеому]* напряжен[иея]* вал[аеу]* {n}'),
  ('pressure_vessel','seal_ratio','input','Отношение диаметра уплотнения к валу','ratio','','1.5','отношен[иея]* диаметр[аеу]* уплотнен[ияию]* к вал[аеу]* {n}'),
  ('pressure_vessel','jacket_gap','input','Радиальный зазор рубашки','mm','','50','зазор[ауы]* рубашк[иуе]* {n}'),
  ('pressure_vessel','jacket_height_ratio','input','Доля высоты рубашки','ratio','','0.8','дол[яи]* высот[ыеу]* рубашк[иуе]* {n}'),
  ('pressure_vessel','heat_transfer_coeff','input','Коэффициент теплопередачи','W/m2K','','600','коэффициент теплопередач[иию]* {n}'),
  ('pressure_vessel','delta_temp','input','Расчётный перепад температур','K','','40','перепад[аеу]* температур[ыоеу]* {n}'),
  ('pressure_vessel','support_ratio','input','Отношение диаметра опоры к корпусу','ratio','','1.3','отношен[иея]* диаметр[аеу]* опор[ыеу]* к корпус[уы]* {n}'),
  ('pressure_vessel','support_count','input','Число опор','count','','4','числ[оае]* опор[аы]* {n}'),
  ('pressure_vessel','blade_count','input','Число лопастей','count','','4','числ[оае]* лопаст[ейия]* {n}'),
  ('pressure_vessel','nozzle_d','input','Диаметр штуцера','mm','','100','диаметр[аеу]* штуцер[аеу]* {n}'),
  ('pressure_vessel','alpha','input','Коэффициент линейного расширения','mm/mC','','0.012','коэффициент линейн[огоым]* расширен[ияию]* {n}'),
  ('pressure_vessel','gravity','input','Ускорение свободного падения','m/s2','','9.81','ускорен[иея]* свободного паден[ияию]* {n}');

REPLACE INTO rita_design_calc (id, domain, var, n, expr, code, snap, cond, why, source, sure, verified) VALUES
  ('dm8-10-001','pressure_vessel','pi',1,'','dm8-10.pi','','','Число пи используется в геометрии корпуса, мешалки и рубашки.','геометрия',0,0),
  ('dm8-10-002','pressure_vessel','p_design',2,'pressure*design_factor','','','','Расчётное давление получают из рабочего с учётом режима расчёта.','ГОСТ 34233.1-2017',0,0),
  ('dm8-10-003','pressure_vessel','design_factor',3,'','dm8-10.design_factor','','','Коэффициент расчётного давления хранится в данных области.','ГОСТ 34233.1-2017',0,0),
  ('dm8-10-004','pressure_vessel','p_test',4,'test_pressure','','','','Пробное давление задаётся входом режима испытания.','ГОСТ 34233.2-2015',0,0),
  ('dm8-10-005','pressure_vessel','D_calc',5,'(4*volume*1000000000/(pi*aspect))^(1/3)','','','', 'Диаметр получают из объёма цилиндрической части при H/D, принятом в компоновке.','геометрия цилиндра',1,0),
  ('dm8-10-006','pressure_vessel','D',6,'D_calc','','dm8-10.series.diameter','', 'Диаметр округляют вверх по проектному ряду, чтобы не уменьшить объём.','ГОСТ 9617-76',0,0),
  ('dm8-10-007','pressure_vessel','H_cyl',7,'aspect*D','','','', 'Высота цилиндрической части следует из отношения высоты к диаметру.','геометрия сосуда',1,0),
  ('dm8-10-008','pressure_vessel','head_depth',8,'head_ratio*D','','','', 'Глубина днища задаётся относительной компоновочной величиной.','ГОСТ 34233.1-2017',0,0),
  ('dm8-10-009','pressure_vessel','H',9,'H_cyl+2*head_depth','','','', 'Габаритная высота включает цилиндрическую часть и два днища.','геометрия сосуда',1,0),
  ('dm8-10-010','pressure_vessel','t_shell_calc',10,'p_design*D/(2*allowable*weld_factor-p_design)+corrosion','','','', 'Толщину обечайки оценивают по мембранному условию с прибавкой на коррозию.','ГОСТ 34233.1-2017',0,0),
  ('dm8-10-011','pressure_vessel','t_shell',11,'t_shell_calc','','dm8-10.series.thickness','', 'Номинальную толщину обечайки округляют вверх по ряду листа.','ГОСТ 19903-2015',0,0),
  ('dm8-10-012','pressure_vessel','t_head_calc',12,'p_design*D/(2*allowable*weld_factor*head_factor-0.2*p_design)+corrosion','','','', 'Толщину днища считают с учётом формы днища и сварного соединения.','ГОСТ 34233.1-2017',0,0),
  ('dm8-10-013','pressure_vessel','t_head',13,'t_head_calc','','dm8-10.series.thickness','', 'Номинальную толщину днища округляют вверх по ряду листа.','ГОСТ 19903-2015',0,0),
  ('dm8-10-014','pressure_vessel','fluid_mass',14,'density*volume','','','', 'Масса рабочей среды равна плотности, умноженной на рабочий объём.','материальный баланс',1,0),
  ('dm8-10-015','pressure_vessel','fluid_weight',15,'fluid_mass*gravity','','','', 'Вес среды получают из массы и ускорения свободного падения.','механика',1,0),
  ('dm8-10-016','pressure_vessel','support_d',16,'support_ratio*D','','','', 'Диаметр юбочной опоры задаётся компоновкой передачи нагрузки.','ГОСТ 34233.5-2017',0,0),
  ('dm8-10-017','pressure_vessel','support_load',17,'fluid_weight/support_count','','','', 'В предварительной симметричной схеме вес среды распределяется между опорами.','ГОСТ 34233.5-2017',0,0),
  ('dm8-10-018','pressure_vessel','impeller_d',18,'impeller_ratio*D','','','', 'Диаметр лопастной мешалки получают из диаметра корпуса и схемного отношения.','перемешивание',0,0),
  ('dm8-10-019','pressure_vessel','clearance',19,'clearance_ratio*D','','','', 'Нижний зазор мешалки задаётся относительно диаметра корпуса.','перемешивание',0,0),
  ('dm8-10-020','pressure_vessel','power_design',20,'power*power_factor','','','', 'Расчётная мощность привода включает предварительный запас.','машиностроительный расчёт',0,0),
  ('dm8-10-021','pressure_vessel','torque',21,'9550*power_design/speed','','','', 'Крутящий момент связан с мощностью привода и частотой вращения.','механика машин',1,0),
  ('dm8-10-022','pressure_vessel','shaft_d_calc',22,'(16*torque*1000/(pi*shaft_allowable))^(1/3)','','','', 'Диаметр сплошного вала оценивают из условия кручения круглого сечения.','сопротивление материалов',1,0),
  ('dm8-10-023','pressure_vessel','shaft_d',23,'shaft_d_calc','','dm8-10.series.shaft','', 'Диаметр вала округляют вверх по проектному ряду.','ГОСТ 23360-78',0,0),
  ('dm8-10-024','pressure_vessel','seal_d',24,'seal_ratio*shaft_d','','','', 'Монтажный диаметр уплотнения получают из диаметра вала.','ISO 14159',0,0),
  ('dm8-10-025','pressure_vessel','dynamic_torque',25,'torque*dynamic_factor','','','', 'Динамический момент учитывает нестационарность и пусковую нагрузку.','динамика машин',0,0),
  ('dm8-10-026','pressure_vessel','blade_force',26,'dynamic_torque*1000/(impeller_d/2)','','','', 'Окружную силу лопастей оценивают по динамическому моменту и радиусу мешалки.','механика машин',0,0),
  ('dm8-10-027','pressure_vessel','jacket_d',27,'D+2*jacket_gap','','','', 'Наружный диаметр рубашки включает два радиальных зазора.','ГОСТ 14249-89',0,0),
  ('dm8-10-028','pressure_vessel','jacket_height',28,'jacket_height_ratio*H_cyl','','','', 'Высота рубашки задаётся долей цилиндрической части корпуса.','ГОСТ 14249-89',0,0),
  ('dm8-10-029','pressure_vessel','jacket_area',29,'pi*D*jacket_height/1000000','','','', 'Площадь теплообмена оценивают по боковой поверхности цилиндра.','теплопередача; ГОСТ 14249-89',1,0),
  ('dm8-10-030','pressure_vessel','heat_duty',30,'heat_transfer_coeff*jacket_area*delta_temp/1000','','','', 'Тепловую нагрузку рубашки оценивают по площади, коэффициенту теплопередачи и перепаду температур.','теплопередача',0,0),
  ('dm8-10-031','pressure_vessel','jacket_volume',31,'pi*((jacket_d/1000)^2-(D/1000)^2)/4*(jacket_height/1000)','','','', 'Объём полости рубашки получают как разность цилиндрических объёмов.','геометрия теплообменника',1,0),
  ('dm8-10-032','pressure_vessel','nozzle_area',32,'pi*nozzle_d^2/4','','','', 'Площадь прохода штуцера нужна для оценки силы давления на присоединение.','ГОСТ 34233.1-2017',0,0),
  ('dm8-10-033','pressure_vessel','nozzle_thrust',33,'p_design*nozzle_area','','','', 'Осевая сила давления на площадь штуцера требует проверки укрепления отверстия.','ГОСТ 34233.1-2017',0,0),
  ('dm8-10-034','pressure_vessel','thermal_expansion',34,'alpha*(D/1000)*(temperature-20)','','','', 'Линейное перемещение диаметра оценивают по температурному расширению.','ГОСТ 25.504-82',0,0);

REPLACE INTO rita_design_limit (id, domain, lhs, op, rhs, cond, why, source) VALUES
  ('dm8-10-l001','pressure_vessel','volume','>','0','','Рабочий объём должен быть положительным.','геометрия сосуда'),
  ('dm8-10-l002','pressure_vessel','pressure','>','0','','Избыточное давление должно быть положительным.','ГОСТ 34233.1-2017'),
  ('dm8-10-l003','pressure_vessel','temperature','>','-60','','Ниже предела требуется отдельная проверка хладостойкости материала.','ГОСТ 34233.1-2017'),
  ('dm8-10-l004','pressure_vessel','speed','>','0','','Частота вращения нужна для расчёта момента привода.','машиностроительный расчёт'),
  ('dm8-10-l005','pressure_vessel','viscosity','>','0','','Вязкость среды должна быть положительной для расчёта режима перемешивания.','гидромеханика'),
  ('dm8-10-l006','pressure_vessel','p_test','>','pressure','','Пробное давление должно превышать рабочее при испытании.','ГОСТ 34233.2-2015'),
  ('dm8-10-l007','pressure_vessel','t_shell','>=','t_shell_calc','','Номинальная толщина обечайки не может быть меньше расчётной.','ГОСТ 34233.1-2017'),
  ('dm8-10-l008','pressure_vessel','t_head','>=','t_head_calc','','Номинальная толщина днища не может быть меньше расчётной.','ГОСТ 34233.1-2017'),
  ('dm8-10-l009','pressure_vessel','shaft_d','>=','shaft_d_calc','','Номинальный вал не может быть меньше диаметра по кручению.','сопротивление материалов'),
  ('dm8-10-l010','pressure_vessel','jacket_d','>','D','','Рубашка должна иметь полость вокруг корпуса.','ГОСТ 14249-89'),
  ('dm8-10-l011','pressure_vessel','dynamic_factor','>=','1','','Динамический коэффициент не может уменьшать статическую нагрузку.','динамика машин'),
  ('dm8-10-l012','pressure_vessel','heat_duty','>','0','','Тепловая нагрузка должна быть положительной при заданном теплообмене.','теплопередача');

REPLACE INTO rita_design_emit (domain, n, cond, each, line) VALUES
  ('pressure_vessel',1,'','','tube name=корпус d={D} id={D-2*t_shell} h={H_cyl} at={D/2},0,{head_depth}'),
  ('pressure_vessel',2,'','','cylinder name=днище_нижнее d={D} h={t_head} at={D/2},0,0'),
  ('pressure_vessel',3,'','','cylinder name=днище_верхнее d={D} h={t_head} at={D/2},0,{head_depth+H_cyl}'),
  ('pressure_vessel',4,'','','cylinder name=вал d={shaft_d} h={H} at={D/2},0,0'),
  ('pressure_vessel',5,'','','cylinder name=ступица_мешалки d={shaft_d*2} h={t_shell} at={D/2-shaft_d},0,{head_depth+clearance}'),
  ('pressure_vessel',6,'','i=blade_count','box name=лопасть_{i+1} size={impeller_d/2},{t_shell},{t_shell} at={D/2+shaft_d/2},{0},{head_depth+clearance}'),
  ('pressure_vessel',7,'','','tube name=рубашка d={jacket_d} id={D} h={jacket_height} at={jacket_d/2},0,{head_depth}'),
  ('pressure_vessel',8,'','','tube name=уплотнение d={seal_d} id={shaft_d} h={2*t_shell} at={D/2},0,{head_depth+H_cyl}'),
  ('pressure_vessel',9,'','','tube name=юбочная_опора d={support_d} id={support_d-2*t_shell} h={support_d/2} at={D/2},0,{0-support_d/2}'),
  ('pressure_vessel',10,'','','tube name=штуцер d={nozzle_d} id={nozzle_d-2*t_shell} h={2*t_shell+80} axis=z at={D/2},0,{head_depth+H_cyl}');

REPLACE INTO rita_design_probe (domain, n, given, expect, tol, why) VALUES
  ('pressure_vessel',1,'{"volume":5,"pressure":0.4,"temperature":80,"density":1000,"viscosity":1,"speed":120,"power":7.5,"test_pressure":0.55,"corrosion":2,"allowable":120,"weld_factor":0.85,"head_factor":0.9,"aspect":1.2,"head_ratio":0.25,"impeller_ratio":0.35,"clearance_ratio":0.1,"shaft_allowable":45,"seal_ratio":1.5,"jacket_gap":50,"jacket_height_ratio":0.8,"heat_transfer_coeff":600,"delta_temp":40,"support_ratio":1.3,"support_count":4,"blade_count":4,"nozzle_d":100,"alpha":0.012,"dynamic_factor":1.3,"power_factor":1.2,"gravity":9.81}','{"D":1800,"H_cyl":2160,"H":3060,"t_shell":6,"t_head":6,"impeller_d":630,"shaft_d":45,"seal_d":67.5,"jacket_d":1900,"jacket_area":9.766,"heat_duty":234.4,"p_test":0.55,"dynamic_torque":931.125}',0.03,'Ручной расчёт: корпус и вал округлены вверх по рядам; момент рассчитан с запасом мощности; площадь рубашки и тепловая нагрузка пересчитаны по цилиндрической поверхности.'),
  ('pressure_vessel',2,'{"volume":2,"pressure":0.8,"temperature":140,"density":850,"viscosity":120,"speed":60,"power":11,"test_pressure":1.1,"corrosion":2,"allowable":120,"weld_factor":0.85,"head_factor":0.9,"aspect":1.2,"head_ratio":0.25,"impeller_ratio":0.35,"clearance_ratio":0.1,"shaft_allowable":45,"seal_ratio":1.5,"jacket_gap":50,"jacket_height_ratio":0.8,"heat_transfer_coeff":600,"delta_temp":60,"support_ratio":1.3,"support_count":4,"blade_count":6,"nozzle_d":100,"alpha":0.012,"dynamic_factor":1.3,"power_factor":1.2,"gravity":9.81}','{"D":1400,"H_cyl":1680,"H":2380,"t_shell":10,"t_head":10,"impeller_d":490,"shaft_d":70,"seal_d":105,"jacket_d":1500,"jacket_area":5.91,"heat_duty":212.8,"p_test":1.1,"dynamic_torque":2731.3}',0.03,'Ручной расчёт для вязкой среды: толщина корпуса и диаметр вала выбраны вверх по рядам; шесть лопастей и повышенный перепад температур дают расчётную нагрузку рубашки.' );

REPLACE INTO rita_design_norm (domain, n, standard, covers, kind, state, note, sure) VALUES
  ('pressure_vessel',1,'ГОСТ 34233.1-2017','обечайка, днища, отверстия и местные нагрузки','calc','partly','мембранные формулы корпуса и днища заведены; отверстия, устойчивость и циклическая прочность открыты',0),
  ('pressure_vessel',2,'ГОСТ 34233.2-2015','пробное давление и испытания','calc','partly','пробное давление задано входом; полный порядок испытаний открыт',0),
  ('pressure_vessel',3,'ГОСТ 14249-89','сосуды, опоры и теплообменная рубашка','calc','partly','компоновка рубашки и опоры заведена; прочность рубашки и устойчивость юбки открыты',0),
  ('pressure_vessel',4,'ISO 14159','гигиеническая конструкция машин и оборудования','safety','partly','тип уплотнения и отсутствие внутренних острых деталей отражены компоновочно; мойка и санитарная валидация открыты',0),
  ('pressure_vessel',5,'ГОСТ 23360-78','соединение вала и стандартные диаметры','geometry','partly','ряд вала используется; шпонка, посадки и усталость не рассчитаны',0),
  ('pressure_vessel',6,'ГОСТ 12.2.085-2002','предохранительные устройства сосудов','safety','open','предохранительный клапан и защита от превышения давления не проектируются',0),
  ('pressure_vessel',7,'ГОСТ 12.2.003-91','безопасность производственного оборудования','safety','open','ограждение мешалки, блокировки, аварийный останов и безопасное обслуживание не проверяются',0),
  ('pressure_vessel',8,'ТР ТС 032/2013','безопасность оборудования под избыточным давлением','safety','open','категория, оценка соответствия и комплект документов не определены',0),
  ('pressure_vessel',9,'ГОСТ 2.109-73','чертежи общего вида и требования ЕСКД','document','open','рабочие чертежи и спецификация автоматически не выпускаются',0),
  ('pressure_vessel',10,'ГОСТ 19903-2015','сортамент листовой стали','quality','partly','ряд толщин использован для округления; марка и поставка не проверены',0);
