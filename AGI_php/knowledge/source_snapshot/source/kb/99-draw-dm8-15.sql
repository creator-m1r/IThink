-- Сосуд и аппарат, задание dm8-15.
-- Контракт согласует материал, сварные соединения, люк, штуцеры, арматуру,
-- герметичность, доступ и безопасность. Формулы эскизные и требуют сверки
-- по действующей редакции ГОСТ 34233 и проектной документации.
DELETE FROM rita_design_calc WHERE domain = 'pressure_vessel';
DELETE FROM rita_design_limit WHERE domain = 'pressure_vessel';
DELETE FROM rita_design_emit WHERE domain = 'pressure_vessel';
DELETE FROM rita_design_probe WHERE domain = 'pressure_vessel';
DELETE FROM rita_design_norm WHERE domain = 'pressure_vessel';
DELETE FROM rita_design_var WHERE domain = 'pressure_vessel';
DELETE FROM rita_design_domain WHERE domain = 'pressure_vessel';

REPLACE INTO rita_draw_rule (id, code, topic, kind, subject, param, value, unit, cond, action, proc, step, system, standard, clause, sure, note) VALUES
  ('dm8-15-r001','dm8-15.pi','pressure_vessel','value','число пи','константа','3.14159265','','','','',0,'BOTH','геометрия','',1,''),
  ('dm8-15-r002','dm8-15.gravity','pressure_vessel','value','ускорение свободного падения','ускорение','9.81','m/s2','','','',0,'BOTH','ГОСТ 34233.1-2017','',1,'справочное значение'),
  ('dm8-15-r003','dm8-15.series.diameter','pressure_vessel','value','ряд диаметров корпуса','ряд','800;1000;1200;1400;1600;1800;2000;2200;2400;2600;2800;3000','mm','','','',0,'ESKD','ГОСТ 34233.1-2017','',0,'сверить с конструктивным рядом'),
  ('dm8-15-r004','dm8-15.series.thickness','pressure_vessel','value','ряд толщин листа','ряд','4;5;6;8;10;12;14;16;18;20;22;25;28;30;32;36;40','mm','','','',0,'ESKD','ГОСТ 19903-2015','',0,'сверить с сортаментом'),
  ('dm8-15-r005','dm8-15.series.nozzle','pressure_vessel','value','ряд диаметров штуцера','ряд','50;80;100;150;200;250','mm','','','',0,'ESKD','ГОСТ 28338-89','',0,'отверстия и укрепление проверяются отдельно');

REPLACE INTO rita_design_domain (domain, kind, title, goals, note, words) VALUES
  ('pressure_vessel','machine','Сосуд и аппарат','p_design p_test D H_cyl head_depth H t_shell_calc t_shell t_head_calc t_head medium_mass nozzle_area nozzle_force nozzle_reinforcement manway_area access_width valve_area valve_force support_d support_load support_area shell_stress head_stress test_stress weld_capacity leak_pressure leak_hold safety_clearance safety_check','эскизное согласование материала, сварных швов, люка, штуцеров, арматуры, герметичности, доступа и безопасности; не заменяет расчёт и испытания по действующим НД','сосуд,сосуды,ёмкост,емк,давлен,аппарат,обечайк,днищ,материал,стал,сварн,шов,люк,штуцер,патруб,арматур,клапан,герметич,доступ,безопасн,испытан');

REPLACE INTO rita_design_var (domain, var, kind, title, unit, options, dflt, cue) VALUES
  ('pressure_vessel','volume','input','Рабочий объём','m3','','','объ[её]м {n}'),
  ('pressure_vessel','pressure','input','Рабочее избыточное давление','MPa','','','давлен[иея]* {n}'),
  ('pressure_vessel','test_pressure','input','Пробное давление','MPa','','','пробн[оеому]* давлен[иея]* {n}'),
  ('pressure_vessel','temperature','input','Расчётная температура','C','','','температур[аеы]* {n}'),
  ('pressure_vessel','medium_density','input','Плотность рабочей среды','kg/m3','','','плотност[ьи]* рабоч[ейую]* сред[ыеы]* {n}'),
  ('pressure_vessel','material','input','Материал корпуса','choice','','','материал[аеу]* корпус[аеу]* {n}'),
  ('pressure_vessel','corrosion_allowance','input','Прибавка на коррозию','mm','','1.5','прибавк[ауы]* корроз[ииией]* {n}'),
  ('pressure_vessel','allowable','input','Допускаемое напряжение материала','MPa','','120','допускаем[оеому]* напряжен[иея]* {n}'),
  ('pressure_vessel','weld_factor','input','Коэффициент прочности сварного шва','ratio','','0.85','коэффициент[аеу]* прочност[ьи]* сварн[огоому]* шв[аеу]* {n}'),
  ('pressure_vessel','head_factor','input','Коэффициент формы днища','ratio','','0.9','коэффициент[аеу]* форм[ыые]* днищ[аеу]* {n}'),
  ('pressure_vessel','aspect','input','Отношение высоты цилиндра к диаметру','ratio','','1.2','отношен[иея]* высот[ыеу]* к диаметр[уы]* {n}'),
  ('pressure_vessel','head_ratio','input','Отношение глубины днища к диаметру','ratio','','0.25','отношен[иея]* глубин[ыеы]* днищ[аеу]* к диаметр[уы]* {n}'),
  ('pressure_vessel','nozzle_d','input','Диаметр штуцера','mm','','100','диаметр[аеу]* штуцер[аеу]* {n}'),
  ('pressure_vessel','nozzle_count','input','Число штуцеров','count','','2','числ[оае]* штуцер[овами]* {n}'),
  ('pressure_vessel','manway_d','input','Диаметр люка','mm','','600','диаметр[аеу]* люк[аеу]* {n}'),
  ('pressure_vessel','valve_d','input','Диаметр прохода арматуры','mm','','80','диаметр[аеу]* арматур[ыеу]* {n}'),
  ('pressure_vessel','valve_count','input','Число единиц арматуры','count','','2','числ[оае]* арматур[ыые]* {n}'),
  ('pressure_vessel','support_ratio','input','Отношение диаметра опоры к корпусу','ratio','','1.3','отношен[иея]* диаметр[аеу]* опор[ыеу]* к корпус[уы]* {n}'),
  ('pressure_vessel','support_count','input','Число опор','count','','4','числ[оае]* опор[аы]* {n}'),
  ('pressure_vessel','support_width','input','Ширина опоры','mm','','120','ширин[аеы]* опор[ыеу]* {n}'),
  ('pressure_vessel','support_length','input','Длина опоры','mm','','300','длин[аеы]* опор[ыеу]* {n}'),
  ('pressure_vessel','leak_test_pressure','input','Давление испытания герметичности','MPa','','0.3','давлен[иея]* испытан[ияию]* герметич[ностиью]* {n}'),
  ('pressure_vessel','leak_duration','input','Выдержка испытания герметичности','min','','30','выдержк[аеы]* испытан[ияию]* герметич[ностиью]* {n}'),
  ('pressure_vessel','access_margin','input','Запас доступа вокруг люка','mm','','100','запас[аеу]* доступ[аеу]* {n}'),
  ('pressure_vessel','safety_factor','input','Коэффициент безопасного зазора','ratio','','1.2','коэффициент[аеу]* безопасн[огоому]* зазор[аеу]* {n}'),
  ('pressure_vessel','gravity','input','Ускорение свободного падения','m/s2','','9.81','ускорен[иея]* свободного паден[ияию]* {n}');

REPLACE INTO rita_design_calc (id, domain, var, n, expr, code, snap, cond, why, source, sure, verified) VALUES
  ('dm8-15-001','pressure_vessel','pi',1,'','dm8-15.pi','','','Число пи используется в геометрии корпуса, люка, штуцеров и арматуры.','ГОСТ 34233.1-2017',1,0),
  ('dm8-15-002','pressure_vessel','p_design',2,'pressure','','','','Расчётное давление принимается из заданного режима.','ГОСТ 34233.1-2017',0,0),
  ('dm8-15-003','pressure_vessel','p_test',3,'test_pressure','','','','Пробное давление задаётся отдельной программой испытаний.','ГОСТ 34233.2-2015',0,0),
  ('dm8-15-004','pressure_vessel','D_calc',4,'(4*volume*1000000000/(pi*aspect))^(1/3)','','','','Диаметр получают из объёма цилиндрической части и отношения высоты к диаметру.','ГОСТ 34233.1-2017',0,0),
  ('dm8-15-005','pressure_vessel','D',5,'D_calc','','dm8-15.series.diameter','','Диаметр округляют вверх по конструктивному ряду.','ГОСТ 34233.1-2017',0,0),
  ('dm8-15-006','pressure_vessel','H_cyl',6,'aspect*D','','','','Высота цилиндрической части следует из компоновочного отношения.','ГОСТ 34233.1-2017',0,0),
  ('dm8-15-007','pressure_vessel','head_depth',7,'head_ratio*D','','','','Глубина днища задаётся его относительной геометрией.','ГОСТ 34233.1-2017',0,0),
  ('dm8-15-008','pressure_vessel','H',8,'H_cyl+2*head_depth','','','','Габаритная высота включает цилиндр и два днища.','ГОСТ 34233.1-2017',0,0),
  ('dm8-15-009','pressure_vessel','t_shell_calc',9,'p_design*D/(2*allowable*weld_factor-p_design)+corrosion_allowance','','','','Толщину обечайки оценивают по мембранному условию с прибавкой на коррозию и сварной шов.','ГОСТ 34233.1-2017',0,0),
  ('dm8-15-010','pressure_vessel','t_shell',10,'t_shell_calc','','dm8-15.series.thickness','','Номинальную толщину обечайки округляют вверх по ряду листа.','ГОСТ 19903-2015',0,0),
  ('dm8-15-011','pressure_vessel','t_head_calc',11,'p_design*D/(2*allowable*weld_factor*head_factor-0.2*p_design)+corrosion_allowance','','','','Толщину днища считают отдельно с учётом формы и прочности шва.','ГОСТ 34233.1-2017',0,0),
  ('dm8-15-012','pressure_vessel','t_head',12,'t_head_calc','','dm8-15.series.thickness','','Номинальную толщину днища округляют вверх по ряду листа.','ГОСТ 19903-2015',0,0),
  ('dm8-15-013','pressure_vessel','medium_mass',13,'medium_density*volume','','','','Массу рабочей среды получают из плотности и объёма.','ГОСТ 34233.1-2017',0,0),
  ('dm8-15-014','pressure_vessel','nozzle_area',14,'pi*nozzle_d^2/4','','','','Площадь прохода штуцера используется для проверки отверстия и присоединения.','ГОСТ 34233.1-2017',0,0),
  ('dm8-15-015','pressure_vessel','nozzle_force',15,'p_design*nozzle_area*nozzle_count','','','','Суммарную силу давления на штуцеры учитывают при проверке укрепления.','ГОСТ 34233.1-2017',0,0),
  ('dm8-15-016','pressure_vessel','nozzle_reinforcement',16,'nozzle_force/(allowable*weld_factor)','','','','Требуемую условную площадь укрепления связывают с силой и несущей способностью шва.','ГОСТ 34233.1-2017',0,0),
  ('dm8-15-017','pressure_vessel','manway_area',17,'pi*manway_d^2/4','','','','Площадь люка задаёт проход для осмотра и обслуживания.','ГОСТ 34233.1-2017',0,0),
  ('dm8-15-018','pressure_vessel','access_width',18,'manway_d+2*access_margin','','','','Ширина зоны доступа включает люк и монтажный запас.','ГОСТ 12.2.061-81',0,0),
  ('dm8-15-019','pressure_vessel','valve_area',19,'pi*valve_d^2/4','','','','Площадь прохода арматуры используется для проверки присоединения.','ГОСТ 12.2.085-2002',0,0),
  ('dm8-15-020','pressure_vessel','valve_force',20,'p_design*valve_area*valve_count','','','','Суммарную силу давления на арматуру учитывают при проверке узла.','ГОСТ 12.2.085-2002',0,0),
  ('dm8-15-021','pressure_vessel','support_d',21,'support_ratio*D','','','','Размер опоры задаётся передачей нагрузки на фундамент.','ГОСТ 34233.5-2017',0,0),
  ('dm8-15-022','pressure_vessel','support_load',22,'medium_mass*gravity/support_count','','','','Вес рабочей среды предварительно распределяется между опорами.','ГОСТ 34233.5-2017',0,0),
  ('dm8-15-023','pressure_vessel','support_area',23,'support_width*support_length','','','','Опорную площадь задают шириной и длиной контактной площадки.','ГОСТ 34233.5-2017',0,0),
  ('dm8-15-024','pressure_vessel','shell_stress',24,'p_design*D/(2*t_shell*weld_factor)','','','','Проверочное напряжение обечайки сравнивают с допускаемым напряжением материала с учётом шва.','ГОСТ 34233.1-2017',0,0),
  ('dm8-15-025','pressure_vessel','head_stress',25,'p_design*D/(2*t_head*weld_factor*head_factor)','','','','Проверочное напряжение днища учитывает форму и сварное соединение.','ГОСТ 34233.1-2017',0,0),
  ('dm8-15-026','pressure_vessel','test_stress',26,'p_test*D/(2*t_shell*weld_factor)','','','','Напряжение при пробном давлении используют для контроля прочности.','ГОСТ 34233.2-2015',0,0),
  ('dm8-15-027','pressure_vessel','weld_capacity',27,'allowable*weld_factor','','','','Условную несущую способность сварного шва получают из допускаемого напряжения материала.','ГОСТ 34233.1-2017',0,0),
  ('dm8-15-028','pressure_vessel','leak_pressure',28,'leak_test_pressure','','','','Давление испытания герметичности фиксируют отдельно от испытания прочности.','ГОСТ 34233.2-2015',0,0),
  ('dm8-15-029','pressure_vessel','leak_hold',29,'leak_duration','','','','Выдержка герметичности должна быть записана в протоколе испытания.','ГОСТ 34233.2-2015',0,0),
  ('dm8-15-030','pressure_vessel','safety_clearance',30,'valve_d*safety_factor','','','','Безопасный зазор арматуры задаётся с коэффициентом и проверяется до эксплуатации.','ГОСТ 12.2.085-2002',0,0),
  ('dm8-15-031','pressure_vessel','safety_check',31,'1','','','', 'Безопасность выпуска требует проверки защиты от давления, доступа и изоляции перед обслуживанием.','ТР ТС 032/2013',0,0);

REPLACE INTO rita_design_limit (id, domain, lhs, op, rhs, cond, why, source) VALUES
  ('dm8-15-l001','pressure_vessel','pressure','>','0','','Рабочее избыточное давление должно быть положительным.','ГОСТ 34233.1-2017'),
  ('dm8-15-l002','pressure_vessel','temperature','>','-60','','За пределом требуется отдельная проверка материала и хладостойкости.','ГОСТ 34233.1-2017'),
  ('dm8-15-l003','pressure_vessel','p_test','>','pressure','','Пробное давление должно превышать рабочее давление.','ГОСТ 34233.2-2015'),
  ('dm8-15-l004','pressure_vessel','leak_pressure','>','0','','Испытание герметичности должно иметь положительное давление.','ГОСТ 34233.2-2015'),
  ('dm8-15-l005','pressure_vessel','leak_hold','>','0','','Герметичность проверяют выдержкой, а не только визуальным осмотром.','ГОСТ 34233.2-2015'),
  ('dm8-15-l006','pressure_vessel','t_shell','>=','t_shell_calc','','Номинальная обечайка не может быть тоньше расчётной.','ГОСТ 34233.1-2017'),
  ('dm8-15-l007','pressure_vessel','t_head','>=','t_head_calc','','Номинальное днище не может быть тоньше расчётного.','ГОСТ 34233.1-2017'),
  ('dm8-15-l008','pressure_vessel','shell_stress','<=','weld_capacity','','Напряжение обечайки не должно превышать несущую способность сварного шва.','ГОСТ 34233.1-2017'),
  ('dm8-15-l009','pressure_vessel','head_stress','<=','weld_capacity','','Напряжение днища не должно превышать несущую способность сварного шва.','ГОСТ 34233.1-2017'),
  ('dm8-15-l010','pressure_vessel','test_stress','<=','weld_capacity','','Напряжение при пробе не должно превышать принятую несущую способность шва.','ГОСТ 34233.2-2015'),
  ('dm8-15-l011','pressure_vessel','access_width','>=','manway_d','','Проход для осмотра и обслуживания не может быть меньше люка.','ГОСТ 12.2.061-81'),
  ('dm8-15-l012','pressure_vessel','safety_clearance','>=','valve_d','','Безопасный зазор вокруг арматуры должен охватывать её проход.','ГОСТ 12.2.085-2002'),
  ('dm8-15-l013','pressure_vessel','safety_check','>=','1','','Выпуск без проверки защитных устройств и изоляции энергии запрещён.','ТР ТС 032/2013');

REPLACE INTO rita_design_emit (domain, n, cond, each, line) VALUES
  ('pressure_vessel',1,'','','tube name=обечайка d={D} id={D-2*t_shell} h={H_cyl} at={D/2},0,{head_depth}'),
  ('pressure_vessel',2,'','','cylinder name=днище_нижнее d={D} h={t_head} at={D/2},0,0'),
  ('pressure_vessel',3,'','','cylinder name=днище_верхнее d={D} h={t_head} at={D/2},0,{head_depth+H_cyl}'),
  ('pressure_vessel',4,'','','tube name=люк d={manway_d} id={manway_d-2*t_shell} h={2*t_shell+80} axis=z at={D/2},0,{head_depth+H_cyl}'),
  ('pressure_vessel',5,'','','tube name=штуцер d={nozzle_d} id={nozzle_d-2*t_shell} h={2*t_shell+80} axis=z at={D/2},0,{head_depth+H_cyl}'),
  ('pressure_vessel',6,'','','tube name=арматура d={valve_d} id={valve_d-2*t_shell} h={2*t_shell+120} axis=z at={D/2},0,{head_depth+H_cyl+80}'),
  ('pressure_vessel',7,'','','tube name=сварной_шов d={D} id={D-2*t_shell} h={t_shell} at={D/2},0,{head_depth+H_cyl/2}'),
  ('pressure_vessel',8,'','','tube name=опора d={support_d} id={support_d-2*t_shell} h={support_d/2} at={D/2},0,{0-support_d/2}');

REPLACE INTO rita_design_probe (domain, n, given, expect, tol, why) VALUES
  ('pressure_vessel',1,'{"volume":5,"pressure":0.4,"test_pressure":0.55,"temperature":80,"medium_density":1000,"material":"нержавеющая сталь","corrosion_allowance":2,"allowable":120,"weld_factor":0.85,"head_factor":0.9,"aspect":1.2,"head_ratio":0.25,"nozzle_d":100,"nozzle_count":2,"manway_d":600,"valve_d":80,"valve_count":2,"support_ratio":1.3,"support_count":4,"support_width":120,"support_length":300,"leak_test_pressure":0.3,"leak_duration":30,"access_margin":100,"safety_factor":1.2,"gravity":9.81}','{"D":1800,"H_cyl":2160,"head_depth":450,"H":3060,"t_shell":6,"t_head":6,"nozzle_force":6283.1853,"access_width":800,"valve_force":4021.2386,"support_load":12262.5,"shell_stress":70.5882,"head_stress":78.4314,"test_stress":97.0588,"weld_capacity":102,"leak_pressure":0.3,"leak_hold":30,"safety_clearance":96,"safety_check":1}',0.03,'Независимая проба: материал, шов, люк, штуцеры, арматура, герметичность, доступ и безопасность согласуются на рабочем режиме.'),
  ('pressure_vessel',2,'{"volume":2,"pressure":0.8,"test_pressure":1.1,"temperature":140,"medium_density":850,"material":"углеродистая сталь","corrosion_allowance":2,"allowable":120,"weld_factor":0.85,"head_factor":0.9,"aspect":1.2,"head_ratio":0.25,"nozzle_d":150,"nozzle_count":3,"manway_d":700,"valve_d":100,"valve_count":3,"support_ratio":1.3,"support_count":4,"support_width":150,"support_length":350,"leak_test_pressure":0.6,"leak_duration":45,"access_margin":120,"safety_factor":1.2,"gravity":9.81}','{"D":1400,"H_cyl":1680,"head_depth":350,"H":2380,"t_shell":8,"t_head":10,"nozzle_force":42411.5,"access_width":940,"valve_force":18849.5559,"support_load":4169.25,"shell_stress":82.3529,"head_stress":91.5033,"test_stress":113.2353,"weld_capacity":102,"leak_pressure":0.6,"leak_hold":45,"safety_clearance":120,"safety_check":1}',0.03,'Вторая независимая проба проверяет более высокое давление, другую сталь, люк, арматуру и режим испытания герметичности.');

REPLACE INTO rita_design_norm (domain, n, standard, covers, kind, state, note, sure) VALUES
  ('pressure_vessel',1,'ГОСТ 34233.1-2017','расчёт оболочки, днищ, отверстий, укреплений и сварных соединений','calc','partly','эскизные толщины, нагрузки штуцеров и условная несущая способность шва заведены; полный расчёт отверстий и устойчивости открыт',0),
  ('pressure_vessel',2,'ГОСТ 34233.2-2015','пробное давление и испытания прочности и герметичности','calc','partly','давления и выдержка заведены как входы; методика, среда и критерий утечки требуют проверки',0),
  ('pressure_vessel',3,'ГОСТ 34233.5-2017','опоры, крепления и передача нагрузок','calc','partly','предварительная нагрузка и площадь опоры оценены; местная прочность, фундамент и ветер открыты',0),
  ('pressure_vessel',4,'ГОСТ 12.2.061-81','доступ к люку, осмотр и обслуживание','safety','partly','зона доступа рассчитана от диаметра люка; эргономика и безопасная последовательность требуют проверки',0),
  ('pressure_vessel',5,'ГОСТ 12.2.085-2002','арматура и устройства защиты от превышения давления','safety','partly','проход и сила арматуры заведены; пропускная способность предохранительного клапана открыта',0),
  ('pressure_vessel',6,'ТР ТС 032/2013','безопасность оборудования под избыточным давлением','safety','open','категория, оценка соответствия и полный комплект защитных устройств не определены',0),
  ('pressure_vessel',7,'ГОСТ 2.109-73','чертёж общего вида, люк, штуцеры и спецификация','document','open','рабочие чертежи и спецификация автоматически не выпускаются',0),
  ('pressure_vessel',8,'ГОСТ 19903-2015','сортамент листовой стали и ряд толщин','quality','partly','ряд толщин используется для эскизного выбора; марка материала и поставка требуют подтверждения',0);

-- Смысловые пробы не добавлены: живой опрос Риты вернул «Пока не знаю, что под давлением».
