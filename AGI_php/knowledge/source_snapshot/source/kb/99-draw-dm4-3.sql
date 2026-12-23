-- Туннельная печь: материальный баланс, время пребывания, длина пода и тепловая мощность.
-- Коэффициенты предварительные и непроверенные: их следует сверить по продукту и тепловым испытаниям.
REPLACE INTO rita_draw_rule (id, code, topic, kind, subject, param, value, unit, cond, action, proc, step, system, standard, clause, sure, note) VALUES
  ('dm4-3-001','oven.fill_factor','oven','value','заполнение поперечного сечения пода','коэффициент','0.6..0.8','ratio','','среднее значение применяется для равномерного слоя продукта','',0,'BOTH','VDI Heat Atlas, conveyor ovens','',0,'сверить с продуктом'),
  ('dm4-3-002','oven.heat_efficiency','oven','value','КПД передачи теплоты от электрического нагревателя продукту','коэффициент','0.9','ratio','','для предварительной пробы принята верхняя оценка передачи электрической теплоты','',0,'BOTH','VDI Heat Atlas, industrial furnaces','',0,'сверить конструкцией'),
  ('dm4-3-003','oven.heat_loss','oven','value','коэффициент тепловых потерь','коэффициент','1.2','ratio','','запас покрывает потери через корпус, дверцы и утечки воздуха','',0,'BOTH','VDI Heat Atlas, industrial furnaces','',0,'сверить тепловым балансом'),
  ('dm4-3-004','oven.service_factor','oven','value','эксплуатационный запас нагревателя','коэффициент','1.15','ratio','','запас покрывает пуски, загрузку и колебания температуры','',0,'BOTH','EN 746-2','',0,'уточнить по режиму'),
  ('dm4-3-005','oven.side_clearance','oven','value','боковой зазор продукта до стенки','зазор','50','mm','','оставляется технологический зазор для направляющих и теплового расширения','',0,'BOTH','EN 746-2','',0,'предварительная оценка'),
  ('dm4-3-006','oven.width_series','oven','value','ряд ширины пода','ряд','400;500;600;700;800;900;1000;1200;1400;1600;1800;2000','mm','','ширина пода выбирается вверх по ряду изготовления','',0,'ESKD','ГОСТ 24741-81','',0,'сверить с изготовителем'),
  ('dm4-3-007','oven.length_series','oven','value','ряд длины пода','ряд','2;4;6;8;10;12;14;16;18;20;24;28;32;36;40','m','','длина пода выбирается вверх по ряду секций','',0,'BOTH','EN 746-2','',0,'ряд компоновочный'),
  ('dm4-3-008','oven.heater_series','oven','value','ряд установленной тепловой мощности','ряд','5;7.5;11;15;18.5;22;30;37;45;55;75;90;110;132;160;200','kW','','мощность нагревателей выбирается вверх по стандартному ряду','',0,'BOTH','IEC 60034-1','',0,'сверить для источника теплоты'),
  ('dm4-3-009','oven.insulation_series','oven','value','толщина теплоизоляции','ряд','50;75;100;125;150;200','mm','','толщина выбирается по тепловому сопротивлению ограждения','',0,'BOTH','EN 746-2','',0,'нужен расчёт теплопередачи'),
  ('dm4-3-010','oven.zone_series','oven','value','число зон регулирования','ряд','2;3;4;5;6;8;10','pcs','','зоны позволяют вести температурный профиль вдоль туннеля','',0,'BOTH','EN 746-2','',0,'зависит от рецептуры');

REPLACE INTO rita_design_domain (domain, kind, title, goals, note) VALUES
  ('oven_tunnel','machine','Туннельная печь','hearth_width hearth_length residence_actual thermal_power heater_power zone_count insulation_thickness','предварительный расчёт непрерывной печи по времени пребывания, длине пода и тепловому балансу');

REPLACE INTO rita_design_var (domain, var, kind, title, unit, options, dflt) VALUES
  ('oven_tunnel','capacity','input','Производительность продукта','кг/ч','',''),
  ('oven_tunnel','density','input','Плотность продукта в слое','кг/м³','',''),
  ('oven_tunnel','product_width','input','Ширина продукта','мм','',''),
  ('oven_tunnel','bed_height','input','Высота слоя продукта','мм','',''),
  ('oven_tunnel','residence_time','input','Требуемое время пребывания','мин','',''),
  ('oven_tunnel','temp_in','input','Температура продукта на входе','град C','',''),
  ('oven_tunnel','temp_out','input','Температура продукта на выходе','град C','',''),
  ('oven_tunnel','heat_capacity','input','Удельная теплоёмкость продукта','кДж/(кг K)','',''),
  ('oven_tunnel','heat_source','choice','Источник теплоты','','electric|gas','electric');

REPLACE INTO rita_design_calc (id, domain, var, n, expr, code, part, snap, cond, why, source, sure) VALUES
  ('dm4-3-011','oven_tunnel','fill',1,'','oven.fill_factor','mid','','','слой занимает не всё сечение: свободное пространство нужно для циркуляции горячего газа','VDI Heat Atlas, industrial furnaces',0),
  ('dm4-3-012','oven_tunnel','heat_efficiency',2,'','oven.heat_efficiency','mid','','heat_source=electric','часть электрической мощности передаётся продукту после учёта теплообмена','VDI Heat Atlas, industrial furnaces',0),
  ('dm4-3-013','oven_tunnel','heat_efficiency',3,'0.8','','','','heat_source=gas','газовая печь передаёт продукту только часть химической теплоты из-за дымовых газов и потерь','VDI Heat Atlas, industrial furnaces',0),
  ('dm4-3-014','oven_tunnel','heat_loss',4,'','oven.heat_loss','mid','','','тепловой баланс увеличивается на потери ограждения и утечки','VDI Heat Atlas, industrial furnaces',0),
  ('dm4-3-015','oven_tunnel','service_factor',5,'','oven.service_factor','mid','','','установленная мощность должна иметь запас для пуска и колебаний загрузки','EN 746-2',0),
  ('dm4-3-016','oven_tunnel','side_clearance',6,'','oven.side_clearance','','','','боковой зазор нужен для направляющих, расширения и равномерного обдува','EN 746-2',0),
  ('dm4-3-017','oven_tunnel','hearth_width_calc',7,'product_width+2*side_clearance','','','','','ширина пода складывается из ширины продукта и двух боковых технологических зазоров','геометрия компоновки',1),
  ('dm4-3-018','oven_tunnel','hearth_width',8,'hearth_width_calc','','','oven.width_series','','ширина округляется вверх по ряду, чтобы продукт не выступал за под','ГОСТ 24741-81',0),
  ('dm4-3-019','oven_tunnel','mass_flow',9,'capacity/3600','','','','','массовая производительность переводится из кг/ч в кг/с','материальный баланс',1),
  ('dm4-3-020','oven_tunnel','volume_flow',10,'mass_flow/density','','','','','объёмный поток равен массовому потоку, делённому на плотность','материальный баланс',1),
  ('dm4-3-021','oven_tunnel','bed_area',11,'hearth_width*bed_height/1000000','','','','','площадь поперечного сечения слоя получается из ширины и высоты в миллиметрах','геометрия',1),
  ('dm4-3-022','oven_tunnel','belt_speed',12,'volume_flow/(bed_area*fill)','','','','','скорость пода определяется равенством объёмного потока и объёма слоя за секунду','материальный баланс',1),
  ('dm4-3-023','oven_tunnel','residence_seconds',13,'residence_time*60','','','','','время пребывания переводится из минут в секунды для кинематической связи','кинематика',1),
  ('dm4-3-024','oven_tunnel','hearth_length_calc',14,'belt_speed*residence_seconds','','','','','длина активного пода равна скорости перемещения, умноженной на время пребывания','кинематика',1),
  ('dm4-3-025','oven_tunnel','hearth_length',15,'hearth_length_calc','','','oven.length_series','','длина округляется вверх по ряду секций, чтобы не уменьшить время термообработки','EN 746-2',0),
  ('dm4-3-026','oven_tunnel','residence_actual',16,'hearth_length/belt_speed/60','','','','','фактическое время после округления длины проверяется обратным расчётом','кинематика',1),
  ('dm4-3-027','oven_tunnel','delta_temp',17,'temp_out-temp_in','','','','','нагрев продукта определяется разностью температур выхода и входа','термодинамика',1),
  ('dm4-3-028','oven_tunnel','thermal_power_product',18,'mass_flow*heat_capacity*delta_temp','','','','','полезная теплота равна массовому расходу, теплоёмкости и повышению температуры','первый закон термодинамики',1),
  ('dm4-3-029','oven_tunnel','thermal_power_loss',19,'thermal_power_product*heat_loss/heat_efficiency','','','','','мощность источника получают из полезной теплоты с учётом КПД и потерь','тепловой баланс, VDI Heat Atlas',0),
  ('dm4-3-030','oven_tunnel','thermal_power_design',20,'thermal_power_loss*service_factor','','','','','расчётная мощность включает эксплуатационный запас','EN 746-2',0),
  ('dm4-3-030a','oven_tunnel','thermal_power',21,'thermal_power_design','','','','','итоговая тепловая мощность печи равна расчётной мощности источника','тепловой баланс, EN 746-2',0),
  ('dm4-3-031','oven_tunnel','heater_power',21,'thermal_power_design','','','oven.heater_series','','нагреватели выбираются ближайшей большей ступенью ряда','IEC 60034-1',0),
  ('dm4-3-032','oven_tunnel','zone_count',22,'ceil(hearth_length/4)','','','oven.zone_series','','число зон округляет длину по условному шагу регулирования четыре метра','EN 746-2',0),
  ('dm4-3-033','oven_tunnel','zone_length',23,'hearth_length/zone_count','','','','','средняя длина зоны равна длине пода, делённой на число зон','геометрия компоновки',1),
  ('dm4-3-034','oven_tunnel','insulation_thickness',24,'100','','','oven.insulation_series','','предварительная толщина выбирается из ряда для горячего ограждения','EN 746-2',0),
  ('dm4-3-035','oven_tunnel','shell_width',25,'hearth_width+2*insulation_thickness','','','','','наружная ширина складывается из пода и двух слоёв теплоизоляции','геометрия компоновки',1),
  ('dm4-3-036','oven_tunnel','shell_height',26,'bed_height+2*insulation_thickness+300','','','','','наружная высота включает слой продукта, изоляцию и конструктивный просвет','геометрия компоновки',0);

REPLACE INTO rita_design_limit (id, domain, lhs, op, rhs, cond, why, source) VALUES
  ('dm4-3-r001','oven_tunnel','capacity','>','0','','массовый поток должен быть положительным для непрерывного процесса','материальный баланс'),
  ('dm4-3-r002','oven_tunnel','density','>','0','','плотность продукта должна быть положительной','материальный баланс'),
  ('dm4-3-r003','oven_tunnel','residence_time','>','0','','время пребывания должно быть положительным','кинематика'),
  ('dm4-3-r004','oven_tunnel','temp_out','>','temp_in','','для режима нагрева выходная температура должна превышать входную','термодинамика'),
  ('dm4-3-r005','oven_tunnel','hearth_width','<=','2000','','ширина ограничена верхней границей принятого ряда пода','ГОСТ 24741-81'),
  ('dm4-3-r006','oven_tunnel','hearth_length','<=','40','','длина ограничена верхней границей принятого ряда туннельных секций','EN 746-2');

REPLACE INTO rita_design_emit (domain, n, cond, each, line) VALUES
  ('oven_tunnel',1,'','','box name=под size={hearth_length*1000},{hearth_width},{bed_height+100} at=0,{-hearth_width/2},0'),
  ('oven_tunnel',2,'','','box name=корпус size={hearth_length*1000},{shell_width},{shell_height} at=0,{-shell_width/2},{-insulation_thickness}'),
  ('oven_tunnel',3,'','i=zone_count','box name=зона_{i+1} size={zone_length*1000},{hearth_width},{bed_height+50} at={i*zone_length*1000},{-hearth_width/2},100'),
  ('oven_tunnel',4,'','','box name=нагреватель size={hearth_length*1000},{hearth_width},{heater_power} at=0,{-hearth_width/2},{bed_height+150}');

REPLACE INTO rita_design_probe (domain, n, given, expect, tol, why) VALUES
  ('oven_tunnel',1,'{"capacity":300,"density":600,"product_width":600,"bed_height":30,"residence_time":20,"temp_in":20,"temp_out":180,"heat_capacity":2.5,"heat_source":"electric"}','{"hearth_width":700,"hearth_length":12,"residence_actual":21.17,"thermal_power_product":33.3333,"heater_power":55,"zone_count":3}','0.02','Ручной расчёт: заполнение 0.7, зазор 50 мм, ширина 600+2×50=700 мм. Поток 300/(3600×600)=0.000138889 м³/с; площадь слоя 700×30/10^6=0.021 м²; скорость 0.000138889/(0.021×0.7)=0.009448 м/с. Длина 0.009448×1200=11.34 м, вверх по ряду 12 м; фактическое время 12000/0.009448/60=21.17 мин. Полезная теплота (300/3600)×2.5×(180-20)=33.333 кВт; с потерями 1.2 и КПД 0.9: 44.444 кВт; запас 1.15 даёт 51.111 кВт, ряд нагревателя даёт 55 кВт.'),
  ('oven_tunnel',2,'{"capacity":600,"density":800,"product_width":800,"bed_height":40,"residence_time":30,"temp_in":25,"temp_out":220,"heat_capacity":2.8,"heat_source":"gas"}','{"hearth_width":900,"hearth_length":16,"residence_actual":32.26,"thermal_power_product":91,"heater_power":160,"zone_count":4}','0.02','Ручной расчёт: ширина 800+2×50=900 мм; поток 600/(3600×800)=0.000208333 м³/с; площадь 900×40/10^6=0.036 м²; скорость 0.000208333/(0.036×0.7)=0.008267 м/с. Длина 0.008267×1800=14.88 м, вверх по ряду 16 м; фактическое время 16000/0.008267/60=32.26 мин. Полезная теплота (600/3600)×2.8×(220-25)=91 кВт; газовый КПД 0.8 и потери 1.2 дают 136.5 кВт; запас 1.15 даёт 156.975 кВт, ряд нагревателя даёт 160 кВт.');
