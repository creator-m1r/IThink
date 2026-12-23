-- Фильтрующая установка, задание dm8-13.
-- Предварительный контракт: расход, перепад давления, загрязнение, площадь,
-- материал элемента, сброс давления и обслуживание. Расчёты требуют сверки
-- с паспортом фильтра, характеристикой элемента и действующими НД.
DELETE FROM rita_design_calc WHERE domain = 'filter_unit';
DELETE FROM rita_design_limit WHERE domain = 'filter_unit';
DELETE FROM rita_design_emit WHERE domain = 'filter_unit';
DELETE FROM rita_design_probe WHERE domain = 'filter_unit';
DELETE FROM rita_design_norm WHERE domain = 'filter_unit';
DELETE FROM rita_design_var WHERE domain = 'filter_unit';
DELETE FROM rita_design_domain WHERE domain = 'filter_unit';

REPLACE INTO rita_draw_rule (id, code, topic, kind, subject, param, value, unit, cond, action, proc, step, system, standard, clause, sure, note) VALUES
  ('dm8-13-r001','dm8-13.pi','filter_unit','value','число пи','константа','3.14159265','','','','',0,'BOTH','геометрия','',1,''),
  ('dm8-13-r002','dm8-13.series.diameter','filter_unit','value','ряд диаметров корпуса','ряд','100;150;200;250;300;400;500;600;800;1000;1200','mm','','','',0,'ESKD','ГОСТ 2.109-73','',0,'ряд требует сверки с изготовителем'),
  ('dm8-13-r003','dm8-13.series.thickness','filter_unit','value','ряд толщин корпуса','ряд','3;4;5;6;8;10;12;16;20','mm','','','',0,'ESKD','ГОСТ 19903-2015','',0,'ряд листа требует сверки'),
  ('dm8-13-r004','dm8-13.gravity','filter_unit','value','ускорение свободного падения','ускорение','9.81','m/s2','','','',0,'BOTH','физика','',1,'справочное значение');

REPLACE INTO rita_design_domain (domain, kind, title, goals, note, words) VALUES
  ('filter_unit','machine','Фильтрующая установка','flow_area filter_area filter_d housing_d housing_length filter_velocity_actual pressure_drop_total filter_mass contamination_factor service_interval relief_area relief_d access_width replacement_length','предварительный выбор фильтра по расходу, перепаду давления, загрязнению, площади, материалу и обслуживанию; сброс давления, доступ и замена элемента обязательны; не заменяет паспортный и нормативный расчёт','фильтр,фильтрац,элемент,загрязнен,расход,перепад,давлен,площад,корпус,материал,сброс,доступ,замен,обслужив');

REPLACE INTO rita_design_var (domain, var, kind, title, unit, options, dflt, cue) VALUES
  ('filter_unit','flow_rate','input','Расход среды','m3/h','','','расход[ауы]* {n}'),
  ('filter_unit','pressure_drop_clean','input','Перепад давления чистого элемента','kPa','','','перепад[аеу]* давлен[ияею]* чист[огоому]* элемент[аеу]* {n}'),
  ('filter_unit','pressure_drop_limit','input','Допустимый предельный перепад давления','kPa','','','предельн[ыйого]* перепад[аеу]* давлен[ияею]* {n}'),
  ('filter_unit','contamination','input','Степень загрязнения элемента','ratio','','','загрязнен[иея]* элемент[аеу]* {n}'),
  ('filter_unit','particle_load','input','Массовая нагрузка загрязнения','kg/h','','','нагрузк[аеу]* загрязнен[ияию]* {n}'),
  ('filter_unit','filtration_velocity','input','Допустимая скорость фильтрации','m/s','','','скорост[ьи]* фильтрац[ииией]* {n}'),
  ('filter_unit','element_area','input','Площадь одного элемента','m2','','','площад[ьи]* одн[огоому]* элемент[аеу]* {n}'),
  ('filter_unit','element_count','input','Число элементов','count','','','числ[оае]* элемент[овами]* {n}'),
  ('filter_unit','housing_allowable','input','Допускаемое напряжение корпуса','MPa','','120','допускаем[оеому]* напряжен[иея]* корпус[аеу]* {n}'),
  ('filter_unit','housing_weld_factor','input','Коэффициент прочности шва','ratio','','0.85','коэффициент прочност[ьи]* шв[аеу]* {n}'),
  ('filter_unit','design_pressure','input','Расчётное давление корпуса','MPa','','','расчётн[оеому]* давлен[иея]* корпус[аеу]* {n}'),
  ('filter_unit','corrosion_allowance','input','Прибавка на коррозию','mm','','1','прибавк[ауы]* корроз[ииией]* {n}'),
  ('filter_unit','housing_aspect','input','Отношение длины корпуса к диаметру','ratio','','2','отношен[иея]* длин[ыеы]* корпус[аеу]* к диаметр[уы]* {n}'),
  ('filter_unit','element_diameter','input','Диаметр элемента','mm','','100','диаметр[аеу]* элемент[аеу]* {n}'),
  ('filter_unit','material_density','input','Плотность материала элемента','kg/m3','','900','плотност[ьи]* материал[аеу]* элемент[аеу]* {n}'),
  ('filter_unit','material','input','Материал элемента','','','полипропилен','материал[аеу]* элемент[аеу]* {n}'),
  ('filter_unit','service_base_interval','input','Базовый интервал обслуживания','h','','2000','интервал[аеу]* обслуживан[ияию]* {n}'),
  ('filter_unit','access_margin','input','Запас доступа','mm','','150','запас[аеу]* доступ[аеу]* {n}'),
  ('filter_unit','element_length','input','Длина элемента','mm','','500','длин[аеы]* элемент[аеу]* {n}'),
  ('filter_unit','relief_coefficient','input','Коэффициент площади сброса','ratio','','1.2','коэффициент[аеу]* площад[ьи]* сброс[ауы]* {n}'),
  ('filter_unit','relief_velocity','input','Допустимая скорость сброса','m/s','','2','скорост[ьи]* сброс[ауы]* {n}');

REPLACE INTO rita_design_calc (id, domain, var, n, expr, code, snap, cond, why, source, sure, verified) VALUES
  ('dm8-13-001','filter_unit','pi',1,'','dm8-13.pi','','','Число пи используется в площадях и диаметрах.','геометрия',1,0),
  ('dm8-13-002','filter_unit','flow_area',2,'flow_rate/3600/filtration_velocity','','','','Площадь проходного сечения следует из расхода и допустимой скорости.','уравнение расхода; характеристика элемента',0,0),
  ('dm8-13-003','filter_unit','filter_area_raw',3,'flow_rate/3600/filtration_velocity','','','','Требуемая активная площадь элемента определяется режимом фильтрации.','характеристика элемента',0,0),
  ('dm8-13-004','filter_unit','filter_area',4,'filter_area_raw','','','','Рабочую площадь округляют к фактически установленной площади элементов.','характеристика элемента',0,0),
  ('dm8-13-005','filter_unit','element_area_total',5,'element_area*element_count','','','','Суммарная площадь равна площади одного элемента, умноженной на их число.','характеристика элемента',1,0),
  ('dm8-13-006','filter_unit','filter_velocity_actual',6,'flow_rate/3600/element_area_total','','','','Фактическую скорость проверяют по установленной площади.','характеристика элемента',0,0),
  ('dm8-13-007','filter_unit','contamination_factor',7,'1+contamination','','','','Загрязнение увеличивает расчётный перепад давления.','характеристика элемента',0,0),
  ('dm8-13-008','filter_unit','pressure_drop_dirty',8,'pressure_drop_clean*contamination_factor','','','','Перепад загрязнённого элемента оценивают через заданный коэффициент загрязнения.','характеристика элемента',0,0),
  ('dm8-13-009','filter_unit','pressure_drop_total',9,'pressure_drop_dirty+pressure_drop_limit*0.1','','','','Суммарный перепад включает оценку элемента и резерв на арматуру.','гидравлическая схема',0,0),
  ('dm8-13-010','filter_unit','filter_d_raw',10,'sqrt(4*flow_area/pi)*1000','','','','Эквивалентный диаметр прохода получают из площади.','геометрия',1,0),
  ('dm8-13-011','filter_unit','filter_d',11,'filter_d_raw','','dm8-13.series.diameter','','Диаметр выбирают вверх по конструктивному ряду.','ГОСТ 2.109-73',0,0),
  ('dm8-13-012','filter_unit','housing_d',12,'filter_d+2*element_diameter*0.1','','','','Диаметр корпуса включает монтажный кольцевой зазор элемента.','компоновка',0,0),
  ('dm8-13-013','filter_unit','housing_length',13,'element_length+2*access_margin','','','','Длина корпуса включает элемент и монтажные зоны.','компоновка; обслуживание',0,0),
  ('dm8-13-014','filter_unit','housing_thickness_raw',14,'design_pressure*housing_d/(2*housing_allowable*housing_weld_factor-design_pressure)+corrosion_allowance','','','','Толщину корпуса оценивают по мембранному условию с прибавкой.','ГОСТ 34233.1-2017',0,0),
  ('dm8-13-015','filter_unit','housing_thickness',15,'housing_thickness_raw','','dm8-13.series.thickness','','Номинальную толщину корпуса округляют вверх по ряду листа.','ГОСТ 34233.1-2017; ГОСТ 19903-2015',0,0),
  ('dm8-13-016','filter_unit','housing_volume',16,'pi*(housing_d/1000)^2/4*(housing_length/1000)','','','','Оценивают внутренний объём корпуса для дренирования и промывки.','геометрия',1,0),
  ('dm8-13-017','filter_unit','contaminant_mass',17,'particle_load*service_base_interval','','','','Масса накопленного загрязнения связывает нагрузку с интервалом обслуживания.','обслуживание; характеристика среды',0,0),
  ('dm8-13-018','filter_unit','service_interval',18,'service_base_interval/contamination_factor','','','','Интервал обслуживания сокращают пропорционально загрязнению.','обслуживание',0,0),
  ('dm8-13-019','filter_unit','relief_area',19,'flow_rate/3600/relief_velocity*relief_coefficient','','','','Площадь сброса определяют по расходу и допустимой скорости истечения.','гидравлическая безопасность',0,0),
  ('dm8-13-020','filter_unit','relief_d',20,'sqrt(4*relief_area/pi)*1000','','','','Диаметр условного сбросного прохода получают из площади.','гидравлическая безопасность',1,0),
  ('dm8-13-021','filter_unit','access_width',21,'element_diameter+2*access_margin','','','','Ширина проёма должна позволять извлечь элемент с монтажным запасом.','обслуживание; эргономика',0,0),
  ('dm8-13-022','filter_unit','replacement_length',22,'element_length+access_margin','','','','Траектория замены включает длину элемента и запас для извлечения.','обслуживание',0,0),
  ('dm8-13-023','filter_unit','filter_mass',23,'housing_volume*material_density','','','','Оценка массы корпуса с заданной плотностью материала служит компоновочной проверкой.','материал; компоновка',0,0);

REPLACE INTO rita_design_limit (id, domain, lhs, op, rhs, cond, why, source) VALUES
  ('dm8-13-l001','filter_unit','flow_rate','>','0','','Расход должен быть положительным.','уравнение расхода'),
  ('dm8-13-l002','filter_unit','pressure_drop_clean','>','0','','Перепад чистого элемента должен быть положительным.','характеристика элемента'),
  ('dm8-13-l003','filter_unit','pressure_drop_dirty','<=','pressure_drop_limit','','Загрязнённый элемент нельзя эксплуатировать выше предельного перепада.','характеристика элемента'),
  ('dm8-13-l004','filter_unit','filter_velocity_actual','<=','filtration_velocity','','Фактическая скорость не должна превышать допустимую.','характеристика элемента'),
  ('dm8-13-l005','filter_unit','housing_thickness','>=','housing_thickness_raw','','Номинальная стенка не может быть тоньше расчётной.','ГОСТ 34233.1-2017'),
  ('dm8-13-l006','filter_unit','relief_d','>','0','','Сброс давления должен иметь положительное проходное сечение.','гидравлическая безопасность'),
  ('dm8-13-l007','filter_unit','access_width','>=','element_diameter','','Проём должен пропускать элемент при замене.','обслуживание'),
  ('dm8-13-l008','filter_unit','replacement_length','>','element_length','','За корпусом нужен запас для извлечения элемента.','обслуживание');

REPLACE INTO rita_design_emit (domain, n, cond, each, line) VALUES
  ('filter_unit',1,'','','tube name=корпус_фильтра d={housing_d} id={filter_d} h={housing_length} at={housing_d/2},0,0'),
  ('filter_unit',2,'','','cylinder name=фильтрующий_элемент d={element_diameter} h={element_length} at={housing_d/2},0,{access_margin}'),
  ('filter_unit',3,'','','tube name=входной_патрубок d={filter_d/2} id={filter_d/3} h=200 axis=x at=0,0,{housing_length/2}'),
  ('filter_unit',4,'','','tube name=выходной_патрубок d={filter_d/2} id={filter_d/3} h=200 axis=x at={housing_d},0,{housing_length/2}'),
  ('filter_unit',5,'','','tube name=сброс_давления d={relief_d} id={relief_d/2} h=180 axis=z at={housing_d/2},0,{housing_length}'),
  ('filter_unit',6,'','','box name=съёмная_крышка size={housing_d},{housing_d},{housing_thickness} at=0,0,{housing_length}'),
  ('filter_unit',7,'','','box name=зона_доступа size={access_width},{access_width},{replacement_length} at={housing_d/2},0,{housing_length+replacement_length/2}');

REPLACE INTO rita_design_probe (domain, n, given, expect, tol, why) VALUES
  ('filter_unit',1,'{"flow_rate":36,"pressure_drop_clean":8,"pressure_drop_limit":30,"contamination":0.5,"particle_load":0.002,"filtration_velocity":0.02,"element_area":0.5,"element_count":2,"design_pressure":0.6,"material":"полипропилен","housing_allowable":120,"housing_weld_factor":0.85,"corrosion_allowance":1,"housing_aspect":2,"element_diameter":100,"material_density":900,"service_base_interval":2000,"access_margin":150,"element_length":500,"relief_coefficient":1.2,"relief_velocity":2}', '{"filter_area_raw":0.5,"element_area_total":1,"filter_velocity_actual":0.01,"pressure_drop_dirty":12,"pressure_drop_total":15,"filter_d":800,"housing_d":820,"housing_length":800,"housing_thickness":4,"service_interval":1333.3333,"relief_d":87.635,"access_width":400,"replacement_length":650}', '0.03', 'Проба чистого и загрязнённого режима: площадь, перепад, корпус, сброс и доступ пересчитаны независимо.');
  
REPLACE INTO rita_design_probe (domain, n, given, expect, tol, why) VALUES
  ('filter_unit',2,'{"flow_rate":72,"pressure_drop_clean":12,"pressure_drop_limit":45,"contamination":1,"particle_load":0.004,"filtration_velocity":0.025,"element_area":0.6,"element_count":2,"design_pressure":0.9,"material":"нержавеющая сталь","housing_allowable":120,"housing_weld_factor":0.85,"corrosion_allowance":1,"housing_aspect":2,"element_diameter":150,"material_density":7800,"service_base_interval":1600,"access_margin":200,"element_length":700,"relief_coefficient":1.2,"relief_velocity":2}', '{"filter_area_raw":0.8,"element_area_total":1.2,"filter_velocity_actual":0.016667,"pressure_drop_dirty":24,"pressure_drop_total":28.5,"filter_d":1200,"housing_d":1230,"housing_length":1100,"housing_thickness":8,"service_interval":800,"relief_d":123.937,"access_width":550,"replacement_length":900}', '0.03', 'Проба повышенного расхода и другого материала: проверены увеличение площади, корпуса, сбросного прохода и сокращение интервала обслуживания.');

REPLACE INTO rita_design_norm (domain, n, standard, covers, kind, state, note, sure) VALUES
  ('filter_unit',1,'ГОСТ 34233.1-2017','корпус под давлением, стенка и местные нагрузки','calc','partly','мембранная оценка заведена; устойчивость, отверстия и циклическая прочность открыты',0),
  ('filter_unit',2,'ГОСТ 12.2.003-91','безопасность оборудования, сброс и доступ','safety','partly','сброс, крышка и зона доступа выданы в RCL; блокировка перед открытием не рассчитана',0),
  ('filter_unit',3,'ГОСТ 2.109-73','общий вид и конструктивные размеры','document','open','рабочий чертёж и спецификация автоматически не выпускаются',0),
  ('filter_unit',4,'ISO 16889','характеристика фильтрующего элемента и загрязнение','calc','open','модель пропускной способности и тестовая жидкость требуют паспортных данных',0),
  ('filter_unit',5,'ГОСТ 19903-2015','листовой материал и ряд толщин','geometry','partly','ряд толщин используется предварительно; марка и технология сварки требуют выбора',0);
