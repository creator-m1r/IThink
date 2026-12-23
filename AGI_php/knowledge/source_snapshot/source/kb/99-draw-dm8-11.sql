-- Сушильный аппарат, задание dm8-11.
-- Предварительный контракт: тепловой и материальный баланс, камера,
-- теплоноситель, вентилятор, корпус, изоляция и проверка горячей поверхности.
-- Коэффициенты и конструктивные ряды требуют проверки инженером по действующим НД.

DELETE FROM rita_design_calc WHERE domain = 'dryer';
DELETE FROM rita_design_limit WHERE domain = 'dryer';
DELETE FROM rita_design_emit WHERE domain = 'dryer';
DELETE FROM rita_design_probe WHERE domain = 'dryer';
DELETE FROM rita_design_norm WHERE domain = 'dryer';
DELETE FROM rita_design_var WHERE domain = 'dryer';
DELETE FROM rita_design_domain WHERE domain = 'dryer';

REPLACE INTO rita_draw_rule (id, code, topic, kind, subject, param, value, unit, cond, action, proc, step, system, standard, clause, sure, note) VALUES
  ('dm8-11-r001','dm8-11.pi','dryer','value','число пи','константа','3.14159265','','','','',0,'BOTH','геометрия','',0,'предварительное значение'),
  ('dm8-11-r002','dm8-11.series.diameter','dryer','value','ряд диаметров камеры','ряд','800;1000;1200;1400;1600;1800;2000;2200;2400;2600;2800;3000','mm','','','',0,'ESKD','ГОСТ 2.109-73','',0,'проектный ряд требует сверки'),
  ('dm8-11-r003','dm8-11.series.thickness','dryer','value','ряд толщин корпуса','ряд','3;4;5;6;8;10;12;14;16;20','mm','','','',0,'ESKD','ГОСТ 19903-2015','',0,'ряд листа требует сверки'),
  ('dm8-11-r004','dm8-11.gravity','dryer','value','ускорение свободного падения','ускорение','9.81','m/s2','','','',0,'BOTH','физика','',0,'справочное значение'),
  ('dm8-11-r005','dm8-11.hot_surface_limit','dryer','value','предел доступной горячей поверхности','температура','60','C','','','',0,'ISO','ISO 13732-1:2017','',0,'зависит от времени и части тела');

REPLACE INTO rita_design_domain (domain, kind, title, goals, note, words) VALUES
  ('dryer','machine','Сушильный аппарат','dry_mass product_mass water_evap heat_duty total_duty coolant_mass_flow chamber_d chamber_length body_d outer_d fan_power surface_temp','предварительный расчёт влаги, тепловой нагрузки, расхода теплоносителя, времени пребывания, камеры, вентилятора, корпуса и изоляции; не заменяет проект по действующим НД','сушилк,сушильн,аппарат,сушка,влажност,теплоносител,камера,вентилятор,изол,горяч');

REPLACE INTO rita_design_var (domain, var, kind, title, unit, options, dflt, cue) VALUES
  ('dryer','feed_rate','input','Расход влажного материала','kg/h','','','расход[а]* материал[ауы]* {n}'),
  ('dryer','moisture_in','input','Начальная массовая доля влаги','ratio','','','начальн[аяой]* влажност[ьи]* {n}'),
  ('dryer','moisture_out','input','Конечная массовая доля влаги','ratio','','','конечн[аяой]* влажност[ьи]* {n}'),
  ('dryer','temp_in','input','Температура входа теплоносителя','C','','','температур[аеы]* вход[аеу]* теплоносител[яе]* {n}'),
  ('dryer','temp_out','input','Температура выхода теплоносителя','C','','','температур[аеы]* выход[аеу]* теплоносител[яе]* {n}'),
  ('dryer','ambient_temp','input','Температура окружающей среды','C','','20','температур[аеы]* окружающей сред[ыеы]* {n}'),
  ('dryer','material_temp_in','input','Температура материала на входе','C','','20','температур[аеы]* материал[аеу]* вход[аеу]* {n}'),
  ('dryer','material_temp_out','input','Температура материала на выходе','C','','70','температур[аеы]* материал[аеу]* выход[аеу]* {n}'),
  ('dryer','material_cp','input','Удельная теплоёмкость материала','kJ/kgK','','','теплоёмкост[ьи]* материал[аеу]* {n}'),
  ('dryer','latent_heat','input','Удельная теплота испарения','kJ/kg','','','теплот[аеы]* испарен[ияию]* {n}'),
  ('dryer','heat_loss_factor','input','Доля тепловых потерь','ratio','','0.15','потер[ьи]* тепла {n}'),
  ('dryer','coolant_cp','input','Теплоёмкость теплоносителя','kJ/kgK','','1.01','теплоёмкост[ьи]* теплоносител[яе]* {n}'),
  ('dryer','coolant_density','input','Плотность теплоносителя','kg/m3','','0.9','плотност[ьи]* теплоносител[яе]* {n}'),
  ('dryer','coolant_velocity','input','Скорость теплоносителя','m/s','','8','скорост[ьи]* теплоносител[яе]* {n}'),
  ('dryer','residence_time','input','Время пребывания материала','s','','30','врем[яеи]* пребыван[ияию]* {n}'),
  ('dryer','bulk_density','input','Насыпная плотность материала','kg/m3','','500','насыпн[аяой]* плотност[ьи]* материал[аеу]* {n}'),
  ('dryer','fill_factor','input','Коэффициент заполнения камеры','ratio','','0.5','коэффициент заполнен[ияию]* камер[ыые]* {n}'),
  ('dryer','body_clearance','input','Конструктивный зазор корпуса','mm','','100','зазор[ауы]* корпус[аеу]* {n}'),
  ('dryer','insulation_thickness','input','Толщина изоляции','mm','','100','толщин[аеы]* изоляц[ииией]* {n}'),
  ('dryer','insulation_k','input','Теплопроводность изоляции','W/mK','','0.05','теплопроводност[ьи]* изоляц[ииией]* {n}'),
  ('dryer','insulation_efficiency','input','Эффективность изоляции','ratio','','0.85','эффективност[ьи]* изоляц[ииией]* {n}'),
  ('dryer','fan_efficiency','input','КПД вентилятора','ratio','','0.7','кпд вентилятор[ауы]* {n}'),
  ('dryer','fan_reserve','input','Запас мощности вентилятора','ratio','','1.2','запас[ауы]* мощност[ьи]* вентилятор[ауы]* {n}'),
  ('dryer','pressure_drop','input','Потеря давления в тракте','Pa','','800','потер[яи]* давлен[ияию]* {n}'),
  ('dryer','hot_surface_limit','input','Допустимая температура доступной поверхности','C','','60','допустим[аяой]* температур[аеы]* поверхност[ьи]* {n}');

REPLACE INTO rita_design_calc (id, domain, var, n, expr, code, snap, cond, why, source, sure, verified) VALUES
  ('dm8-11-001','dryer','pi',1,'','dm8-11.pi','','','Число пи используется в площади и диаметре камеры.','геометрия',0,0),
  ('dm8-11-002','dryer','dry_mass',2,'feed_rate*(1-moisture_in)','','','','Масса сухого вещества сохраняется при сушке.','материальный баланс',1,0),
  ('dm8-11-003','dryer','product_mass',3,'dry_mass/(1-moisture_out)','','','','Масса готового продукта определяется сухим веществом и конечной влажностью.','материальный баланс',1,0),
  ('dm8-11-004','dryer','water_evap',4,'feed_rate-product_mass','','','','Испарившаяся вода равна разности входной и выходной массы продукта.','материальный баланс',1,0),
  ('dm8-11-005','dryer','latent_duty',5,'water_evap*latent_heat/3600','','','','Скрытая теплота испарения переводит расход воды из кг/ч в кВт.','тепловой баланс',1,0),
  ('dm8-11-006','dryer','sensible_duty',6,'feed_rate*material_cp*(material_temp_out-material_temp_in)/3600','','','','Теплота нагрева материала определяется расходом, теплоёмкостью и перепадом температуры.','тепловой баланс',1,0),
  ('dm8-11-007','dryer','heat_duty',7,'latent_duty+sensible_duty','','','','Полезная тепловая нагрузка складывает испарение и нагрев материала.','тепловой баланс',1,0),
  ('dm8-11-008','dryer','total_duty',8,'heat_duty*(1+heat_loss_factor)','','','','Полная нагрузка учитывает заданную долю потерь.','тепловой баланс',0,0),
  ('dm8-11-009','dryer','coolant_mass_flow',9,'total_duty*3600/(coolant_cp*(temp_in-temp_out))','','','','Расход теплоносителя следует из теплового баланса и его теплоёмкости.','тепловой баланс',0,0),
  ('dm8-11-010','dryer','coolant_vol_flow',10,'coolant_mass_flow/coolant_density/3600','','','','Объёмный расход получают делением массового расхода на плотность.','уравнение расхода',1,0),
  ('dm8-11-011','dryer','flow_area',11,'coolant_vol_flow/coolant_velocity','','','','Площадь прохода определяется уравнением неразрывности потока.','механика жидкости',1,0),
  ('dm8-11-012','dryer','chamber_area',12,'flow_area/fill_factor','','','','Рабочее сечение камеры увеличивается с учётом неполного заполнения.','компоновка сушильной камеры',0,0),
  ('dm8-11-013','dryer','chamber_d_raw',13,'sqrt(4*chamber_area/pi)*1000','','','','Диаметр круглой камеры получают из её площади.','геометрия',1,0),
  ('dm8-11-014','dryer','chamber_d',14,'chamber_d_raw','','dm8-11.series.diameter','','Диаметр камеры округляют вверх по проектному ряду.','ГОСТ 2.109-73',0,0),
  ('dm8-11-015','dryer','chamber_volume',15,'feed_rate/3600/bulk_density*residence_time/fill_factor','','','','Объём камеры определяется запасом материала на заданное время пребывания.','материальный баланс; компоновка',0,0),
  ('dm8-11-016','dryer','chamber_length',16,'chamber_volume/chamber_area*1000','','','','Длина камеры следует из требуемого объёма и рабочего сечения.','геометрия',0,0),
  ('dm8-11-017','dryer','body_d',17,'chamber_d+2*body_clearance','','','','Наружный диаметр корпуса включает камеру и конструктивные зазоры.','компоновка',0,0),
  ('dm8-11-018','dryer','body_thickness',18,'body_d/200+2','','dm8-11.series.thickness','','Толщину корпуса предварительно выбирают с запасом по диаметру и округляют по ряду листа.','ГОСТ 19903-2015',0,0),
  ('dm8-11-019','dryer','outer_d',19,'body_d+2*insulation_thickness','','','','Наружный диаметр включает корпус и два слоя изоляции.','теплоизоляция',0,0),
  ('dm8-11-020','dryer','surface_area',20,'pi*body_d*chamber_length/1000000','','','','Площадь цилиндрической поверхности корпуса нужна для оценки теплопотерь.','теплопередача',1,0),
  ('dm8-11-021','dryer','insulation_loss',21,'insulation_k*surface_area*(temp_in-ambient_temp)/(insulation_thickness/1000)/1000','','','','Теплопотери через цилиндрическую поверхность оценивают по теплопроводности изоляции.','теплопередача',0,0),
  ('dm8-11-022','dryer','surface_temp',22,'ambient_temp+(temp_in-ambient_temp)*(1-insulation_efficiency)','','','','Температуру поверхности оценивают по доле перепада, не удержанной изоляцией.','ISO 13732-1:2017',0,0),
  ('dm8-11-023','dryer','fan_d',23,'sqrt(4*coolant_vol_flow/(pi*coolant_velocity))*1000','','','','Диаметр прохода вентилятора получают из расхода и допустимой скорости.','аэродинамика',0,0),
  ('dm8-11-024','dryer','fan_power',24,'pressure_drop*coolant_vol_flow/fan_efficiency/1000*fan_reserve','','','','Мощность вентилятора определяется потерей давления, расходом, КПД и запасом.','аэродинамика',0,0);

REPLACE INTO rita_design_limit (id, domain, lhs, op, rhs, cond, why, source) VALUES
  ('dm8-11-l001','dryer','feed_rate','>','0','','Расход материала должен быть положительным.','материальный баланс'),
  ('dm8-11-l002','dryer','moisture_in','>','moisture_out','','Начальная влажность должна быть выше конечной.','материальный баланс'),
  ('dm8-11-l003','dryer','moisture_in','<','1','','Массовая доля влаги не может достигать или превышать единицу.','материальный баланс'),
  ('dm8-11-l004','dryer','temp_in','>','temp_out','','Теплоноситель должен охлаждаться в аппарате.','тепловой баланс'),
  ('dm8-11-l005','dryer','surface_temp','<=','hot_surface_limit','','Доступная поверхность не должна превышать заданный предел контакта.','ISO 13732-1:2017'),
  ('dm8-11-l006','dryer','body_thickness','>=','3','','Минимальная предварительная толщина корпуса задана технологическим рядом.','ГОСТ 19903-2015'),
  ('dm8-11-l007','dryer','fan_power','>','0','','Мощность вентилятора должна быть положительной.','аэродинамика');

REPLACE INTO rita_design_emit (domain, n, cond, each, line) VALUES
  ('dryer',1,'','','tube name=камера d={body_d} id={chamber_d} h={chamber_length} at={body_d/2},0,0'),
  ('dryer',2,'','','tube name=изоляция d={outer_d} id={body_d} h={chamber_length} at={outer_d/2},0,0'),
  ('dryer',3,'','','cylinder name=вентилятор d={fan_d} h=300 axis=y at={body_d/2},0,{chamber_length/2}'),
  ('dryer',4,'','','box name=загрузочный_узел size=300,300,300 at=0,0,{chamber_length/2}'),
  ('dryer',5,'','','box name=выгрузочный_узел size=300,300,300 at={chamber_length-300},0,{chamber_length/2}'),
  ('dryer',6,'','','box name=ограждение_горячей_поверхности size={outer_d+100},100,{chamber_length} at={outer_d/2+50},0,0');

REPLACE INTO rita_design_probe (domain, n, given, expect, tol, why) VALUES
  ('dryer',1,'{"feed_rate":1000,"moisture_in":0.30,"moisture_out":0.10,"temp_in":180,"temp_out":90,"ambient_temp":20,"material_temp_in":20,"material_temp_out":70,"material_cp":1.8,"latent_heat":2257,"heat_loss_factor":0.15,"coolant_cp":1.01,"coolant_density":0.9,"coolant_velocity":8,"residence_time":30,"bulk_density":500,"fill_factor":0.5,"body_clearance":100,"insulation_thickness":100,"insulation_k":0.05,"insulation_efficiency":0.85,"fan_efficiency":0.7,"fan_reserve":1.2,"pressure_drop":800,"hot_surface_limit":60}','{"dry_mass":700,"product_mass":777.7778,"water_evap":222.2222,"heat_duty":164.3210,"total_duty":188.9691,"coolant_mass_flow":7483.9262,"chamber_d":1000,"chamber_length":57.7237,"surface_temp":44}',0.03,'Независимый материальный и тепловой баланс: испарение равно разности масс при влажности на влажной основе; поверхность проверена по заданной эффективности изоляции.'),
  ('dryer',2,'{"feed_rate":2400,"moisture_in":0.22,"moisture_out":0.08,"temp_in":200,"temp_out":100,"ambient_temp":25,"material_temp_in":25,"material_temp_out":75,"material_cp":2.1,"latent_heat":2300,"heat_loss_factor":0.18,"coolant_cp":1.01,"coolant_density":0.85,"coolant_velocity":10,"residence_time":45,"bulk_density":650,"fill_factor":0.55,"body_clearance":120,"insulation_thickness":120,"insulation_k":0.045,"insulation_efficiency":0.88,"fan_efficiency":0.72,"fan_reserve":1.25,"pressure_drop":1100,"hot_surface_limit":60}','{"dry_mass":1872,"product_mass":2034.7826,"water_evap":365.2174,"heat_duty":303.3333,"total_duty":357.9333,"coolant_mass_flow":12758.0198,"chamber_d":1000,"chamber_length":110.6996,"surface_temp":46,"fan_power":7.9622}',0.03,'Независимая проба для большей производительности: пересчитаны влага, теплота, расход теплоносителя, камера, вентилятор и горячая поверхность.');

REPLACE INTO rita_design_norm (domain, n, standard, covers, kind, state, note, sure) VALUES
  ('dryer',1,'ГОСТ 12.2.003-91','безопасность производственного оборудования','safety','partly','предусмотрено ограждение горячей поверхности; блокировки, аварийный останов и доступ к обслуживанию открыты',0),
  ('dryer',2,'ISO 13732-1:2017','оценка ожога от доступных горячих поверхностей','safety','partly','предел поверхности введён входом и проверяется; табличная зависимость от времени контакта не рассчитана',0),
  ('dryer',3,'ГОСТ 15150-69','климатическое исполнение и условия эксплуатации','quality','open','климатическое исполнение, влажность окружающей среды и размещение не выбраны',0),
  ('dryer',4,'ГОСТ 19903-2015','листовой прокат и ряд толщин корпуса','geometry','partly','ряд толщин используется для предварительного округления; марка стали и поставка открыты',0),
  ('dryer',5,'ГОСТ 2.109-73','чертежи общего вида и размеры','document','open','рабочие чертежи и спецификация автоматически не выпускаются',0),
  ('dryer',6,'ГОСТ 12.1.005-88','воздух рабочей зоны и нагревающий микроклимат','safety','open','выбросы, вентиляция помещения и микроклимат рабочей зоны не проверяются',0),
  ('dryer',7,'ГОСТ 12.1.010-76','взрывобезопасность пылевоздушной смеси','safety','open','взрывоопасность пыли, заземление и взрывная защита не определены',0),
  ('dryer',8,'ISO 14159:2002','гигиеническая конструкция оборудования','safety','open','мойка, дренирование и санитарная валидация не рассчитаны',0);
