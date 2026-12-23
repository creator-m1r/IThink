-- Сосуд и аппарат, задание dm8-14.
-- Предварительный контракт выбора стенки, днища, штуцеров и опор по давлению,
-- температуре и рабочей среде. Полный проект требует проверки по действующим НД.
DELETE FROM rita_design_calc WHERE domain = 'pressure_vessel';
DELETE FROM rita_design_limit WHERE domain = 'pressure_vessel';
DELETE FROM rita_design_emit WHERE domain = 'pressure_vessel';
DELETE FROM rita_design_probe WHERE domain = 'pressure_vessel';
DELETE FROM rita_design_norm WHERE domain = 'pressure_vessel';
DELETE FROM rita_design_var WHERE domain = 'pressure_vessel';
DELETE FROM rita_design_domain WHERE domain = 'pressure_vessel';

REPLACE INTO rita_draw_rule (id, code, topic, kind, subject, param, value, unit, cond, action, proc, step, system, standard, clause, sure, note) VALUES
  ('dm8-14-r001','dm8-14.pi','pressure_vessel','value','число пи','константа','3.14159265','','','','',0,'BOTH','геометрия','',0,'проверить точность константы'),
  ('dm8-14-r002','dm8-14.design_factor','pressure_vessel','value','коэффициент расчётного давления','коэффициент','1.1','ratio','','','',0,'ESKD','ГОСТ 34233.1-2017','',0,'уточнить по режиму'),
  ('dm8-14-r003','dm8-14.series.diameter','pressure_vessel','value','ряд диаметров корпуса','ряд','800;1000;1200;1400;1600;1800;2000;2200;2400;2600;2800;3000','mm','','','',0,'ESKD','ГОСТ 34233.1-2017','',0,'сверить с конструктивным рядом'),
  ('dm8-14-r004','dm8-14.series.thickness','pressure_vessel','value','ряд толщин листа','ряд','4;5;6;8;10;12;14;16;18;20;22;25;28;30;32;36;40','mm','','','',0,'ESKD','ГОСТ 34233.1-2017','',0,'сверить с сортаментом'),
  ('dm8-14-r005','dm8-14.gravity','pressure_vessel','value','ускорение свободного падения','ускорение','9.81','m/s2','','','',0,'BOTH','ГОСТ 34233.1-2017','',0,'справочное значение');

REPLACE INTO rita_design_domain (domain, kind, title, goals, note, words) VALUES
  ('pressure_vessel','machine','Сосуд и аппарат','D H H_cyl head_depth p_design p_test t_shell t_head nozzle_d nozzle_area nozzle_force support_d support_load support_area shell_stress head_stress stability_pressure stability_margin control_stress','предварительный выбор стенки, днища, штуцеров и опор по давлению, температуре и среде; включает проверки прочности, устойчивости и контроля; не заменяет расчёт по действующим НД','сосуд,аппарат,ёмкост,емк,давлен,температур,сред,стенк,обечайк,днищ,штуцер,опор,прочност,устойчив,контрол');

REPLACE INTO rita_design_var (domain, var, kind, title, unit, options, dflt, cue) VALUES
  ('pressure_vessel','volume','input','Рабочий объём','m3','','','объ[её]м {n}'),
  ('pressure_vessel','pressure','input','Рабочее избыточное давление','MPa','','','давлен[иея]* {n}'),
  ('pressure_vessel','temperature','input','Расчётная температура','C','','','температур[аеы]* {n}'),
  ('pressure_vessel','medium_density','input','Плотность рабочей среды','kg/m3','','','плотност[ьи]* рабоч[ейую]* сред[ыеы]* {n}'),
  ('pressure_vessel','corrosion_allowance','input','Прибавка на коррозию','mm','','1.5','прибавк[ауы]* корроз[ииией]* {n}'),
  ('pressure_vessel','allowable','input','Допускаемое напряжение материала','MPa','','120','допускаем[оеому]* напряжен[иея]* {n}'),
  ('pressure_vessel','weld_factor','input','Коэффициент прочности шва','ratio','','0.85','коэффициент[аеу]* прочност[ьи]* шв[аеу]* {n}'),
  ('pressure_vessel','head_factor','input','Коэффициент формы днища','ratio','','0.9','коэффициент[аеу]* форм[ыые]* днищ[аеу]* {n}'),
  ('pressure_vessel','test_pressure','input','Пробное давление','MPa','','','пробн[оеому]* давлен[иея]* {n}'),
  ('pressure_vessel','aspect','input','Отношение высоты цилиндра к диаметру','ratio','','1.2','отношен[иея]* высот[ыеу]* к диаметр[уы]* {n}'),
  ('pressure_vessel','head_ratio','input','Отношение глубины днища к диаметру','ratio','','0.25','отношен[иея]* глубин[ыеы]* днищ[аеу]* к диаметр[уы]* {n}'),
  ('pressure_vessel','nozzle_d','input','Диаметр штуцера','mm','','100','диаметр[аеу]* штуцер[аеу]* {n}'),
  ('pressure_vessel','nozzle_count','input','Число штуцеров','count','','2','числ[оае]* штуцер[овами]* {n}'),
  ('pressure_vessel','support_ratio','input','Отношение диаметра опоры к корпусу','ratio','','1.3','отношен[иея]* диаметр[аеу]* опор[ыеу]* к корпус[уы]* {n}'),
  ('pressure_vessel','support_count','input','Число опор','count','','4','числ[оае]* опор[аы]* {n}'),
  ('pressure_vessel','support_width','input','Ширина опоры','mm','','120','ширин[аеы]* опор[ыеу]* {n}'),
  ('pressure_vessel','support_length','input','Длина опоры','mm','','300','длин[аеы]* опор[ыеу]* {n}'),
  ('pressure_vessel','stability_factor','input','Коэффициент устойчивости','ratio','','0.6','коэффициент[аеу]* устойчив[остиью]* {n}'),
  ('pressure_vessel','control_factor','input','Коэффициент контроля шва','ratio','','1.1','коэффициент[аеу]* контрол[яю]* шв[аеу]* {n}'),
  ('pressure_vessel','gravity','input','Ускорение свободного падения','m/s2','','9.81','ускорен[иея]* свободного паден[ияию]* {n}');

REPLACE INTO rita_design_calc (id, domain, var, n, expr, code, snap, cond, why, source, sure, verified) VALUES
  ('dm8-14-001','pressure_vessel','pi',1,'','dm8-14.pi','','','Число пи используется в геометрии сосуда и штуцеров.','ГОСТ 34233.1-2017',0,0),
  ('dm8-14-002','pressure_vessel','p_design',2,'pressure*design_factor','','','','Расчётное давление учитывает рабочий режим и коэффициент расчёта.','ГОСТ 34233.1-2017',0,0),
  ('dm8-14-003','pressure_vessel','design_factor',3,'','dm8-14.design_factor','','','Коэффициент расчётного давления берётся из правил области.','ГОСТ 34233.1-2017',0,0),
  ('dm8-14-004','pressure_vessel','p_test',4,'test_pressure','','','','Пробное давление задаётся режимом испытания.','ГОСТ 34233.2-2015',0,0),
  ('dm8-14-005','pressure_vessel','D_calc',5,'(4*volume*1000000000/(pi*aspect))^(1/3)','','','','Диаметр получают из объёма цилиндрической части и отношения высоты к диаметру.','ГОСТ 34233.1-2017',0,0),
  ('dm8-14-006','pressure_vessel','D',6,'D_calc','','dm8-14.series.diameter','','Диаметр округляют вверх по конструктивному ряду.','ГОСТ 34233.1-2017',0,0),
  ('dm8-14-007','pressure_vessel','H_cyl',7,'aspect*D','','','','Высота цилиндрической части следует из компоновочного отношения.','ГОСТ 34233.1-2017',0,0),
  ('dm8-14-008','pressure_vessel','head_depth',8,'head_ratio*D','','','','Глубина днища задаётся относительной геометрией.','ГОСТ 34233.1-2017',0,0),
  ('dm8-14-009','pressure_vessel','H',9,'H_cyl+2*head_depth','','','','Габаритная высота включает цилиндр и два днища.','ГОСТ 34233.1-2017',0,0),
  ('dm8-14-010','pressure_vessel','t_shell_calc',10,'p_design*D/(2*allowable*weld_factor-p_design)+corrosion_allowance','','','','Толщину обечайки оценивают по мембранному условию с прибавкой.','ГОСТ 34233.1-2017',0,0),
  ('dm8-14-011','pressure_vessel','t_shell',11,'t_shell_calc','','dm8-14.series.thickness','','Номинальную толщину стенки округляют вверх по ряду.','ГОСТ 34233.1-2017',0,0),
  ('dm8-14-012','pressure_vessel','t_head_calc',12,'p_design*D/(2*allowable*weld_factor*head_factor-0.2*p_design)+corrosion_allowance','','','','Толщину днища считают отдельно с учётом его формы.','ГОСТ 34233.1-2017',0,0),
  ('dm8-14-013','pressure_vessel','t_head',13,'t_head_calc','','dm8-14.series.thickness','','Номинальную толщину днища округляют вверх по ряду.','ГОСТ 34233.1-2017',0,0),
  ('dm8-14-014','pressure_vessel','medium_mass',14,'medium_density*volume','','','','Массу рабочей среды получают из плотности и объёма.','ГОСТ 34233.1-2017',0,0),
  ('dm8-14-015','pressure_vessel','medium_weight',15,'medium_mass*gravity','','','','Вес среды получают из массы и ускорения свободного падения.','ГОСТ 34233.1-2017',0,0),
  ('dm8-14-016','pressure_vessel','nozzle_area',16,'pi*nozzle_d^2/4','','','','Площадь прохода штуцера используется для местной проверки.','ГОСТ 34233.1-2017',0,0),
  ('dm8-14-017','pressure_vessel','nozzle_force',17,'p_design*nozzle_area*nozzle_count','','','','Суммарную силу давления на штуцеры учитывают при проверке присоединений.','ГОСТ 34233.1-2017',0,0),
  ('dm8-14-018','pressure_vessel','nozzle_reinforcement',18,'nozzle_force/(allowable*weld_factor)','','','','Требуемую условную площадь укрепления связывают с силой и допускаемым напряжением.','ГОСТ 34233.1-2017',0,0),
  ('dm8-14-019','pressure_vessel','support_d',19,'support_ratio*D','','','','Размер опоры задаётся передачей нагрузки на фундамент.','ГОСТ 34233.5-2017',0,0),
  ('dm8-14-020','pressure_vessel','support_load',20,'medium_weight/support_count','','','','Вес среды предварительно распределяется между опорами.','ГОСТ 34233.5-2017',0,0),
  ('dm8-14-021','pressure_vessel','support_area',21,'support_width*support_length','','','','Опорную площадь задают шириной и длиной контактной площадки.','ГОСТ 34233.5-2017',0,0),
  ('dm8-14-022','pressure_vessel','support_stress',22,'support_load/support_area','','','','Напряжение в опоре оценивают по нагрузке и площади.','ГОСТ 34233.5-2017',0,0),
  ('dm8-14-023','pressure_vessel','shell_stress',23,'p_design*D/(2*t_shell*weld_factor)','','','','Проверочное мембранное напряжение стенки сравнивают с допускаемым.','ГОСТ 34233.1-2017',0,0),
  ('dm8-14-024','pressure_vessel','head_stress',24,'p_design*D/(2*t_head*weld_factor*head_factor)','','','','Проверочное напряжение днища учитывает форму и шов.','ГОСТ 34233.1-2017',0,0),
  ('dm8-14-025','pressure_vessel','stability_pressure',25,'allowable*stability_factor*t_shell/(D/100)','','','','Критическое условное давление устойчивости оценивают по приведённой гибкости оболочки; коэффициент требует нормативной сверки.','ГОСТ 34233.1-2017',0,0),
  ('dm8-14-026','pressure_vessel','stability_margin',26,'stability_pressure/p_design','','','','Запас устойчивости получают отношением условного критического давления к расчётному.','ГОСТ 34233.1-2017',0,0),
  ('dm8-14-027','pressure_vessel','control_stress',27,'p_test*D/(2*t_shell*weld_factor)','','','','Напряжение при пробе используют для контрольной проверки стенки.','ГОСТ 34233.2-2015',0,0);

REPLACE INTO rita_design_limit (id, domain, lhs, op, rhs, cond, why, source) VALUES
  ('dm8-14-l001','pressure_vessel','volume','>','0','','Рабочий объём должен быть положительным.','ГОСТ 34233.1-2017'),
  ('dm8-14-l002','pressure_vessel','pressure','>','0','','Рабочее избыточное давление должно быть положительным.','ГОСТ 34233.1-2017'),
  ('dm8-14-l003','pressure_vessel','temperature','>','-60','','За пределом требуется отдельная проверка материала.','ГОСТ 34233.1-2017'),
  ('dm8-14-l004','pressure_vessel','medium_density','>','0','','Плотность рабочей среды должна быть положительной.','ГОСТ 34233.1-2017'),
  ('dm8-14-l005','pressure_vessel','p_test','>','pressure','','Пробное давление должно превышать рабочее.','ГОСТ 34233.2-2015'),
  ('dm8-14-l006','pressure_vessel','t_shell','>=','t_shell_calc','','Номинальная стенка не может быть тоньше расчётной.','ГОСТ 34233.1-2017'),
  ('dm8-14-l007','pressure_vessel','t_head','>=','t_head_calc','','Номинальное днище не может быть тоньше расчётного.','ГОСТ 34233.1-2017'),
  ('dm8-14-l008','pressure_vessel','shell_stress','<=','allowable','','Проверочное напряжение стенки не должно превышать допускаемое.','ГОСТ 34233.1-2017'),
  ('dm8-14-l009','pressure_vessel','head_stress','<=','allowable','','Проверочное напряжение днища не должно превышать допускаемое.','ГОСТ 34233.1-2017'),
  ('dm8-14-l010','pressure_vessel','p_design','<=','stability_pressure','','Расчётное давление не должно превышать условное давление устойчивости.','ГОСТ 34233.1-2017'),
  ('dm8-14-l011','pressure_vessel','support_stress','<=','allowable','','Напряжение в опоре не должно превышать допускаемое.','ГОСТ 34233.5-2017'),
  ('dm8-14-l012','pressure_vessel','control_stress','<=','allowable*control_factor','','Контрольная проба шва должна проходить по допускаемому напряжению.','ГОСТ 34233.2-2015');

REPLACE INTO rita_design_emit (domain, n, cond, each, line) VALUES
  ('pressure_vessel',1,'','','tube name=корпус d={D} id={D-2*t_shell} h={H_cyl} at={D/2},0,{head_depth}'),
  ('pressure_vessel',2,'','','cylinder name=днище_нижнее d={D} h={t_head} at={D/2},0,0'),
  ('pressure_vessel',3,'','','cylinder name=днище_верхнее d={D} h={t_head} at={D/2},0,{head_depth+H_cyl}'),
  ('pressure_vessel',4,'','','tube name=штуцер d={nozzle_d} id={nozzle_d-2*t_shell} h={2*t_shell+80} axis=z at={D/2},0,{head_depth+H_cyl}'),
  ('pressure_vessel',5,'','','tube name=опора d={support_d} id={support_d-2*t_shell} h={support_d/2} at={D/2},0,{0-support_d/2}');

REPLACE INTO rita_design_probe (domain, n, given, expect, tol, why) VALUES
  ('pressure_vessel',1,'{"volume":5,"pressure":0.4,"temperature":80,"medium_density":1000,"corrosion_allowance":2,"allowable":120,"weld_factor":0.85,"head_factor":0.9,"test_pressure":0.55,"aspect":1.2,"head_ratio":0.25,"nozzle_d":100,"nozzle_count":2,"support_ratio":1.3,"support_count":4,"support_width":120,"support_length":300,"stability_factor":0.6,"control_factor":1.1,"gravity":9.81}','{"D":1800,"H_cyl":2160,"H":3060,"t_shell":6,"t_head":6,"nozzle_force":6911.5,"support_load":12262.5,"shell_stress":77.6471,"head_stress":86.2745,"stability_pressure":24,"stability_margin":54.5455,"control_stress":97.0588}','0.03','Проба рабочей среды и давления: стенка, днище, штуцеры, опоры и проверки прочности, устойчивости и контроля рассчитаны независимо.'),
  ('pressure_vessel',2,'{"volume":2,"pressure":0.8,"temperature":140,"medium_density":850,"corrosion_allowance":2,"allowable":120,"weld_factor":0.85,"head_factor":0.9,"test_pressure":1.1,"aspect":1.2,"head_ratio":0.25,"nozzle_d":150,"nozzle_count":3,"support_ratio":1.3,"support_count":4,"support_width":150,"support_length":350,"stability_factor":0.6,"control_factor":1.1,"gravity":9.81}','{"D":1400,"H_cyl":1680,"H":2380,"t_shell":8,"t_head":10,"nozzle_force":46652.4,"support_load":4169.25,"shell_stress":90.5882,"head_stress":80.5229,"stability_pressure":41.1429,"stability_margin":46.752,"control_stress":113.2353}','0.03','Проба повышенного давления и плотности: выбранные толщины, нагрузка штуцеров и опор, прочность, устойчивость и контроль изменяются вместе с режимом.');

REPLACE INTO rita_design_norm (domain, n, standard, covers, kind, state, note, sure) VALUES
  ('pressure_vessel',1,'ГОСТ 34233.1-2017','расчёт стенки, днища, отверстий и устойчивости','calc','partly','мембранные оценки и условная проверка устойчивости заведены; полный расчёт оболочки и отверстий открыт',0),
  ('pressure_vessel',2,'ГОСТ 34233.2-2015','пробное давление и контроль при испытании','calc','partly','напряжение пробного режима заведено; порядок испытаний требует проверки',0),
  ('pressure_vessel',3,'ГОСТ 34233.5-2017','опоры и нагрузка на фундамент','calc','partly','нагрузка и контактное напряжение оценены; местная прочность опоры открыта',0),
  ('pressure_vessel',4,'ТР ТС 032/2013','безопасность оборудования под избыточным давлением','safety','open','категория, арматура безопасности и оценка соответствия не определены',0),
  ('pressure_vessel',5,'ГОСТ 2.109-73','чертёж общего вида и ЕСКД','document','open','рабочие чертежи и спецификация автоматически не выпускаются',0),
  ('pressure_vessel',6,'ГОСТ 19903-2015','сортамент листовой стали','quality','partly','ряд толщин использован для округления; марка и поставка не проверены',0);
