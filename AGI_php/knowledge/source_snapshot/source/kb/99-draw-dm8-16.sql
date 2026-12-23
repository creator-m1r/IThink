-- Сосуд и аппарат, задание dm8-16.
-- Контракт выпускает расчётную записку, чертежи, испытания, маркировку и паспорт.
-- Все формулы эскизные; выпуск блокируется до закрытия обязательного контроля.
DELETE FROM rita_design_calc WHERE domain = 'pressure_vessel';
DELETE FROM rita_design_limit WHERE domain = 'pressure_vessel';
DELETE FROM rita_design_emit WHERE domain = 'pressure_vessel';
DELETE FROM rita_design_probe WHERE domain = 'pressure_vessel';
DELETE FROM rita_design_norm WHERE domain = 'pressure_vessel';
DELETE FROM rita_design_var WHERE domain = 'pressure_vessel';
DELETE FROM rita_design_domain WHERE domain = 'pressure_vessel';

REPLACE INTO rita_draw_rule (id, code, topic, kind, subject, param, value, unit, cond, action, proc, step, system, standard, clause, sure, note) VALUES
  ('dm8-16-r001','dm8-16.pi','pressure_vessel','value','число пи','константа','3.14159265','','','','',0,'BOTH','геометрия','',1,''),
  ('dm8-16-r002','dm8-16.series.diameter','pressure_vessel','value','ряд диаметров корпуса','ряд','800;1000;1200;1400;1600;1800;2000;2200;2400;2600;2800;3000','mm','','','',0,'ESKD','ГОСТ 34233.1-2017','',0,'эскизный ряд, сверить инженеру'),
  ('dm8-16-r003','dm8-16.series.thickness','pressure_vessel','value','ряд толщин листа','ряд','4;5;6;8;10;12;14;16;18;20;22;25;28;30;32;36;40','mm','','','',0,'ESKD','ГОСТ 19903-2015','',0,'эскизный ряд, сверить сортамент'),
  ('dm8-16-r004','dm8-16.drawing','pressure_vessel','rule','чертежи сосуда','комплект','','','stage=drawing','RCL inspect body=сосуд documents=drawing,calculation_note; Сформируй комплект чертежей из одной ревизии расчётной модели.','','0','BOTH','ГОСТ 2.109-73','',0,'чертёж требует нормоконтроля'),
  ('dm8-16-r005','dm8-16.test','pressure_vessel','rule','испытания сосуда','протокол','','','stage=check','RCL inspect body=сосуд tests=strength,leak,tightness; Свяжи испытания с давлением, выдержкой и результатом контроля.','','0','BOTH','ГОСТ 34233.2-2015','',0,'критерии сверить по программе испытаний'),
  ('dm8-16-r006','dm8-16.release','pressure_vessel','rule','выпуск сосуда','блокировка','','','stage=release','RCL inspect body=сосуд release=calculation,drawing,test,marking,passport,control; Запрети выпуск при незакрытом обязательном контроле.','','0','BOTH','ТР ТС 032/2013','',1,'финальное решение принимает человек');

REPLACE INTO rita_design_domain (domain, kind, title, goals, note, words) VALUES
  ('pressure_vessel','machine','Сосуд и аппарат','p_design p_test D H_cyl head_depth H t_shell_calc t_shell t_head_calc t_head medium_mass shell_stress head_stress test_stress drawing_check calculation_record test_record marking_pressure marking_temperature passport_check release_check','эскизный выпуск сосуда с расчётной запиской, чертежами, испытаниями, маркировкой и паспортом; выпуск запрещён при незакрытом контроле','сосуд,сосуды,ёмкост,емкост,давлен,аппарат,обечайк,днищ,чертеж,испытан,маркировк,паспорт,контрол,выпуск');

REPLACE INTO rita_design_var (domain, var, kind, title, unit, options, dflt, cue) VALUES
  ('pressure_vessel','volume','input','Рабочий объём','m3','','','объ[её]м {n}'),
  ('pressure_vessel','pressure','input','Рабочее избыточное давление','MPa','','','давлен[иея]* {n}'),
  ('pressure_vessel','test_pressure','input','Пробное давление','MPa','','','пробн[оеому]* давлен[иея]* {n}'),
  ('pressure_vessel','temperature','input','Расчётная температура','C','','','температур[аеы]* {n}'),
  ('pressure_vessel','medium_density','input','Плотность рабочей среды','kg/m3','','','плотност[ьи]* рабоч[ейую]* сред[ыеы]* {n}'),
  ('pressure_vessel','corrosion_allowance','input','Прибавка на коррозию','mm','','1.5','прибавк[ауы]* корроз[ииией]* {n}'),
  ('pressure_vessel','allowable','input','Допускаемое напряжение','MPa','','120','допускаем[оеому]* напряжен[иея]* {n}'),
  ('pressure_vessel','weld_factor','input','Коэффициент прочности сварного шва','ratio','','0.85','коэффициент[аеу]* прочност[ьи]* сварн[огоому]* шв[аеу]* {n}'),
  ('pressure_vessel','head_factor','input','Коэффициент формы днища','ratio','','0.9','коэффициент[аеу]* форм[ыые]* днищ[аеу]* {n}'),
  ('pressure_vessel','aspect','input','Отношение высоты цилиндра к диаметру','ratio','','1.2','отношен[иея]* высот[ыеу]* к диаметр[уы]* {n}'),
  ('pressure_vessel','head_ratio','input','Отношение глубины днища к диаметру','ratio','','0.25','отношен[иея]* глубин[ыеы]* днищ[аеу]* к диаметр[уы]* {n}'),
  ('pressure_vessel','test_passed','input','Испытания закрыты положительно','flag','','0','результат[аы]* испытан[ияию]* закрыт[ыо]* {n}'),
  ('pressure_vessel','control_closed','input','Обязательный контроль закрыт','flag','','0','контрол[ьея]* закрыт[ыо]* {n}'),
  ('pressure_vessel','drawing_approved','input','Чертежи согласованы','flag','','0','чертеж[иеа]* согласован[ыо]* {n}'),
  ('pressure_vessel','calculation_approved','input','Расчётная записка согласована','flag','','0','расчётн[аяой]* запис[какеу]* согласован[ыо]* {n}');

REPLACE INTO rita_design_calc (id, domain, var, n, expr, code, snap, cond, why, source, sure, verified) VALUES
  ('dm8-16-001','pressure_vessel','pi',1,'','dm8-16.pi','','','Число пи применяется в геометрии корпуса и отверстий.','геометрия',1,0),
  ('dm8-16-002','pressure_vessel','p_design',2,'pressure','','','','Расчётное давление принимается из заданного рабочего режима.','ГОСТ 34233.1-2017',0,0),
  ('dm8-16-003','pressure_vessel','p_test',3,'test_pressure','','','','Пробное давление передаётся в программу испытаний.','ГОСТ 34233.2-2015',0,0),
  ('dm8-16-004','pressure_vessel','D_calc',4,'(4*volume*1000000000/(pi*aspect))^(1/3)','','','','Диаметр получают из объёма цилиндрической части и отношения высоты к диаметру.','ГОСТ 34233.1-2017',0,0),
  ('dm8-16-005','pressure_vessel','D',5,'D_calc','','dm8-16.series.diameter','','Диаметр округляют вверх по эскизному ряду.','ГОСТ 34233.1-2017',0,0),
  ('dm8-16-006','pressure_vessel','H_cyl',6,'aspect*D','','','','Высота цилиндрической части следует из компоновочного отношения.','геометрия сосуда',0,0),
  ('dm8-16-007','pressure_vessel','head_depth',7,'head_ratio*D','','','','Глубина днища задаётся относительной геометрией.','геометрия сосуда',0,0),
  ('dm8-16-008','pressure_vessel','H',8,'H_cyl+2*head_depth','','','','Габаритная высота включает цилиндр и два днища.','геометрия сосуда',0,0),
  ('dm8-16-009','pressure_vessel','t_shell_calc',9,'p_design*D/(2*allowable*weld_factor-p_design)+corrosion_allowance','','','','Толщину обечайки оценивают по мембранному условию с прибавкой.','ГОСТ 34233.1-2017',0,0),
  ('dm8-16-010','pressure_vessel','t_shell',10,'t_shell_calc','','dm8-16.series.thickness','','Номинальную толщину обечайки округляют вверх по ряду листа.','ГОСТ 19903-2015',0,0),
  ('dm8-16-011','pressure_vessel','t_head_calc',11,'p_design*D/(2*allowable*weld_factor*head_factor-0.2*p_design)+corrosion_allowance','','','','Толщину днища считают с учётом формы и сварного шва.','ГОСТ 34233.1-2017',0,0),
  ('dm8-16-012','pressure_vessel','t_head',12,'t_head_calc','','dm8-16.series.thickness','','Номинальную толщину днища округляют вверх по ряду листа.','ГОСТ 19903-2015',0,0),
  ('dm8-16-013','pressure_vessel','medium_mass',13,'medium_density*volume','','','','Масса рабочей среды получается из плотности и объёма.','материальный баланс',0,0),
  ('dm8-16-014','pressure_vessel','shell_stress',14,'p_design*D/(2*t_shell*weld_factor)','','','','Проверочное напряжение обечайки сравнивают с несущей способностью шва.','ГОСТ 34233.1-2017',0,0),
  ('dm8-16-015','pressure_vessel','head_stress',15,'p_design*D/(2*t_head*weld_factor*head_factor)','','','','Проверочное напряжение днища учитывает форму.','ГОСТ 34233.1-2017',0,0),
  ('dm8-16-016','pressure_vessel','test_stress',16,'p_test*D/(2*t_shell*weld_factor)','','','','Напряжение при пробном давлении передаётся в контроль прочности.','ГОСТ 34233.2-2015',0,0),
  ('dm8-16-017','pressure_vessel','drawing_check',17,'drawing_approved','','','','Чертежи должны быть согласованы до выпуска комплекта.','ГОСТ 2.109-73',0,0),
  ('dm8-16-018','pressure_vessel','calculation_record',18,'calculation_approved','','','','Согласование расчётной записки фиксирует расчётное основание.','ГОСТ 2.106-2019',0,0),
  ('dm8-16-019','pressure_vessel','test_record',19,'test_passed','','','','Положительный протокол испытаний фиксирует результат пробы.','ГОСТ 34233.2-2015',0,0),
  ('dm8-16-020','pressure_vessel','marking_pressure',20,'pressure','','','','Маркировка должна содержать рабочее давление из актуальной модели.','ГОСТ 12971-67',0,0),
  ('dm8-16-021','pressure_vessel','marking_temperature',21,'temperature','','','','Маркировка должна содержать расчётную температуру.','ГОСТ 12971-67',0,0),
  ('dm8-16-022','pressure_vessel','passport_check',22,'drawing_check*calculation_record*test_record','','','','Паспорт выпускают только при наличии чертежей, расчётной записки и протокола испытаний.','ГОСТ 2.610-2006',0,0),
  ('dm8-16-023','pressure_vessel','release_check',23,'passport_check*control_closed','','','','Выпуск разрешается только после закрытия обязательного контроля.','ТР ТС 032/2013',1,0);

REPLACE INTO rita_design_limit (id, domain, lhs, op, rhs, cond, why, source) VALUES
  ('dm8-16-l001','pressure_vessel','pressure','>','0','','Рабочее избыточное давление должно быть положительным.','ГОСТ 34233.1-2017'),
  ('dm8-16-l002','pressure_vessel','p_test','>','pressure','','Пробное давление должно превышать рабочее давление.','ГОСТ 34233.2-2015'),
  ('dm8-16-l003','pressure_vessel','t_shell','>=','t_shell_calc','','Номинальная обечайка не может быть тоньше расчётной.','ГОСТ 34233.1-2017'),
  ('dm8-16-l004','pressure_vessel','t_head','>=','t_head_calc','','Номинальное днище не может быть тоньше расчётного.','ГОСТ 34233.1-2017'),
  ('dm8-16-l005','pressure_vessel','shell_stress','<=','allowable*weld_factor','','Напряжение обечайки не должно превышать несущую способность шва.','ГОСТ 34233.1-2017'),
  ('dm8-16-l006','pressure_vessel','head_stress','<=','allowable*weld_factor*head_factor','','Напряжение днища не должно превышать допускаемое значение.','ГОСТ 34233.1-2017'),
  ('dm8-16-l007','pressure_vessel','test_stress','<=','allowable*weld_factor','','Напряжение при испытании не должно превышать несущую способность шва.','ГОСТ 34233.2-2015'),
  ('dm8-16-l008','pressure_vessel','release_check','>=','1','','Незакрытый обязательный контроль блокирует выпуск комплекта.','ТР ТС 032/2013');

REPLACE INTO rita_design_emit (domain, n, cond, each, line) VALUES
  ('pressure_vessel',1,'','','tube name=обечайка d={D} id={D-2*t_shell} h={H_cyl} at={D/2},0,{head_depth}'),
  ('pressure_vessel',2,'','','cylinder name=днище_нижнее d={D} h={t_head} at={D/2},0,0'),
  ('pressure_vessel',3,'','','cylinder name=днище_верхнее d={D} h={t_head} at={D/2},0,{head_depth+H_cyl}'),
  ('pressure_vessel',4,'','','tube name=штуцер d={D/10} id={D/10-2*t_shell} h={2*t_shell+80} axis=z at={D/2},0,{head_depth+H_cyl}'),
  ('pressure_vessel',5,'','','box name=маркировка size={D/4},{t_shell},{t_shell} at={D/2-D/8},0,{H}');

REPLACE INTO rita_design_probe (domain, n, given, expect, tol, why) VALUES
  ('pressure_vessel',1,'{"volume":5,"pressure":0.4,"test_pressure":0.55,"temperature":80,"medium_density":1000,"corrosion_allowance":2,"allowable":120,"weld_factor":0.85,"head_factor":0.9,"aspect":1.2,"head_ratio":0.25,"test_passed":1,"control_closed":1,"drawing_approved":1,"calculation_approved":1}','{"D":1800,"H_cyl":2160,"head_depth":450,"H":3060,"t_shell":6,"t_head":6,"medium_mass":5000,"shell_stress":70.5882,"head_stress":78.4314,"test_stress":97.0588,"drawing_check":1,"calculation_record":1,"test_record":1,"marking_pressure":0.4,"marking_temperature":80,"passport_check":1,"release_check":1}',0.03,'Независимая проба: расчётная записка, чертежи, испытания, маркировка и паспорт выпущены при закрытом контроле.'),
  ('pressure_vessel',2,'{"volume":2,"pressure":0.8,"test_pressure":1.1,"temperature":140,"medium_density":850,"corrosion_allowance":2,"allowable":120,"weld_factor":0.85,"head_factor":0.9,"aspect":1.2,"head_ratio":0.25,"test_passed":1,"control_closed":1,"drawing_approved":1,"calculation_approved":1}','{"D":1400,"H_cyl":1680,"head_depth":350,"H":2380,"t_shell":8,"t_head":10,"medium_mass":1700,"shell_stress":82.3529,"head_stress":91.5033,"test_stress":113.2353,"drawing_check":1,"calculation_record":1,"test_record":1,"marking_pressure":0.8,"marking_temperature":140,"passport_check":1,"release_check":1}',0.03,'Вторая независимая проба проверяет другой объём, давление, температуру, толщины и полный комплект выпуска.');

REPLACE INTO rita_design_norm (domain, n, standard, covers, kind, state, note, sure) VALUES
  ('pressure_vessel',1,'ГОСТ 34233.1-2017','расчёт оболочки, днищ и сварных соединений','calc','partly','эскизные формулы заведены; устойчивость, отверстия и местные напряжения открыты',0),
  ('pressure_vessel',2,'ГОСТ 34233.2-2015','испытания прочности и герметичности','calc','partly','давление и положительный результат заведены; программа и критерии требуют сверки',0),
  ('pressure_vessel',3,'ТР ТС 032/2013','безопасность оборудования под давлением','safety','open','категория и оценка соответствия не определены',0),
  ('pressure_vessel',4,'ГОСТ 2.109-73','рабочие чертежи','document','partly','состав чертежей связан с моделью; нормоконтроль открыт',0),
  ('pressure_vessel',5,'ГОСТ 2.106-2019','расчётная записка и паспорт','document','partly','документы перечислены; оформление и подписи не выпускаются автоматически',0),
  ('pressure_vessel',6,'ГОСТ 2.610-2006','паспорт изделия','document','open','форма паспорта и комплект записей требуют сверки',0),
  ('pressure_vessel',7,'ГОСТ 12971-67','маркировка изделия','quality','partly','давление и температура передаются из модели; состав маркировки открыт',0);

-- Смысловые пробы не добавлены: живой опрос был заблокирован разрешениями среды.
