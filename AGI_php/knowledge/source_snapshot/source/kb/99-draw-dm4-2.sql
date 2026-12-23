-- Смеситель лопастной: подбор корпуса, лопасти и привода по рабочему объёму.
-- Предварительная методика для цилиндрического корпуса с вертикальным валом.
REPLACE INTO rita_draw_rule (id, code, topic, kind, subject, param, value, unit, cond, action, proc, step, system, standard, clause, sure, note) VALUES
  ('dm4-2-r001','mixer.fill_factor','mixer','value','коэффициент заполнения','коэффициент','0.55..0.70','ratio','','среднее значение применяется для рабочего объёма','',0,'BOTH','Perry, Chemical Engineers Handbook, mixing','',0,'уточнить по свободному объёму и продукту'),
  ('dm4-2-r002','mixer.height_ratio','mixer','value','отношение высоты корпуса к диаметру','отношение','1.0..1.3','ratio','','среднее значение применяется для предварительной геометрии','',0,'BOTH','Perry, Chemical Engineers Handbook, mixing','',0,'геометрию уточнить по продукту'),
  ('dm4-2-r003','mixer.power_number.water','mixer','value','число мощности для маловязкого продукта','число мощности','1.2','ratio','','для выбора по типу продукта','',0,'BOTH','Perry, Chemical Engineers Handbook, mixing','',0,'коэффициент требует проверки испытанием'),
  ('dm4-2-r004','mixer.power_number.granular','mixer','value','число мощности для сыпучего продукта','число мощности','2.5','ratio','','для выбора по типу продукта','',0,'BOTH','Perry, Chemical Engineers Handbook, mixing','',0,'коэффициент требует проверки испытанием'),
  ('dm4-2-r005','mixer.power_number.viscous','mixer','value','число мощности для вязкого продукта','число мощности','3.0','ratio','','для выбора по типу продукта','',0,'BOTH','Perry, Chemical Engineers Handbook, mixing','',0,'коэффициент требует проверки испытанием'),
  ('dm4-2-r006','mixer.service_factor','mixer','value','коэффициент запаса привода','коэффициент','1.3..1.7','ratio','','средний запас учитывает пуск и неравномерность нагрузки','',0,'BOTH','ISO 10816-3; Анурьев. Справочник конструктора','',0,'уточнить по режиму пуска'),
  ('dm4-2-r007','mixer.efficiency','mixer','value','КПД привода','КПД','0.80..0.90','ratio','','среднее значение учитывает редуктор и подшипники','',0,'BOTH','Анурьев. Справочник конструктора-машиностроителя','',0,'зависит от выбранного привода'),
  ('dm4-2-r008','mixer.tau_allow','mixer','value','допускаемое касательное напряжение вала','напряжение','35','MPa','','для предварительного подбора стального вала','',0,'BOTH','Анурьев. Справочник конструктора-машиностроителя','',0,'сверить по марке стали и концентраторам'),
  ('dm4-2-r009','mixer.blade_count','mixer','value','число лопастей','число','2','pcs','','минимальная симметричная пара лопастей','',0,'BOTH','Perry, Chemical Engineers Handbook, mixing','',0,'проверить по требуемой однородности'),
  ('dm4-2-r010','mixer.diameter_series','mixer','value','диаметры корпуса','ряд','400;500;600;700;800;900;1000;1200;1400;1600;1800;2000','mm','','округление диаметра вверх до ряда','',0,'ESKD','ГОСТ 9617-76','',0,'ряд сосудов требует сверки с изготовителем'),
  ('dm4-2-r011','mixer.motor_series','mixer','value','ряд мощностей двигателя','ряд','0.75;1.1;1.5;2.2;3;4;5.5;7.5;11;15;18.5;22;30','kW','','выбор ближайшей большей стандартной мощности','',0,'BOTH','ГОСТ 28330-89','',0,'ряд требует сверки'),
  ('dm4-2-r012','mixer.shaft_series','mixer','value','диаметры валов','ряд','25;30;35;40;45;50;55;60;65;70;75;80;90;100','mm','','округление диаметра вала вверх до ряда','',0,'ESKD','ГОСТ 6636-69','',0,'');

REPLACE INTO rita_design_domain (domain, kind, title, goals, note) VALUES
  ('mixer_paddle','machine','Смеситель лопастной','vessel_volume vessel_diameter vessel_height paddle_length paddle_width power_mix motor_power shaft','вертикальный цилиндрический смеситель; рабочий объём, частота и свойства продукта задаются человеком');

REPLACE INTO rita_design_var (domain, var, kind, title, unit, options, dflt) VALUES
  ('mixer_paddle','volume','input','Рабочий объём продукта','м³','',''),
  ('mixer_paddle','density','input','Плотность продукта','кг/м³','',''),
  ('mixer_paddle','speed','input','Частота вращения','об/мин','',''),
  ('mixer_paddle','material','choice','Тип продукта','','water|granular|viscous','water');

REPLACE INTO rita_design_calc (id, domain, var, n, expr, code, part, snap, cond, why, source, sure) VALUES
  ('dm4-2-001','mixer_paddle','fill',1,'','mixer.fill_factor','mid','','','рабочая часть корпуса занимает только долю полного объёма, чтобы оставить свободный объём для перемешивания','Perry, Chemical Engineers Handbook, mixing',0),
  ('dm4-2-002','mixer_paddle','height_ratio',2,'','mixer.height_ratio','mid','','','отношение высоты к диаметру задаёт устойчивую цилиндрическую геометрию рабочего объёма','Perry, Chemical Engineers Handbook, mixing',0),
  ('dm4-2-003','mixer_paddle','vessel_volume',3,'volume/fill','','','','','полный объём корпуса равен рабочему объёму, делённому на коэффициент заполнения','материальный баланс',1),
  ('dm4-2-004','mixer_paddle','diameter_calc',4,'1000*(4*vessel_volume/(3.14159*height_ratio))^(1/3)','','','','','из объёма цилиндра V=πD²H/4 при H=height_ratio·D найден расчётный диаметр','геометрия, объём цилиндра',1),
  ('dm4-2-005','mixer_paddle','vessel_diameter',5,'diameter_calc','','','mixer.diameter_series','','диаметр корпуса округляется вверх по стандартному ряду, чтобы вместимость не была меньше расчётной','ГОСТ 9617-76',0),
  ('dm4-2-006','mixer_paddle','vessel_height',6,'height_ratio*vessel_diameter','','','','','высота корпуса получается из принятого отношения высоты к диаметру','геометрия',1),
  ('dm4-2-007','mixer_paddle','paddle_length',7,'0.8*vessel_diameter','','','','','рабочая длина лопасти принята долей диаметра корпуса, чтобы обеспечить циркуляцию без касания стенки','Perry, Chemical Engineers Handbook, mixing',0),
  ('dm4-2-008','mixer_paddle','paddle_width',8,'0.1*vessel_diameter','','','','','ширина лопасти принята долей диаметра для передачи сдвига потоку','Perry, Chemical Engineers Handbook, mixing',0),
  ('dm4-2-009','mixer_paddle','blade_count',9,'','mixer.blade_count','','','','симметричная пара лопастей обеспечивает осевую уравновешенность узла','Perry, Chemical Engineers Handbook, mixing',0),
  ('dm4-2-010','mixer_paddle','power_number',10,'','mixer.power_number.water','','','material=water','число мощности связывает мощность, плотность, частоту и диаметр мешалки в критериальном законе перемешивания','Perry, Chemical Engineers Handbook, mixing',0),
  ('dm4-2-011','mixer_paddle','power_number',11,'','mixer.power_number.granular','','','material=granular','для сыпучего продукта в критериальном законе применяется отдельное число мощности из справочного диапазона','Perry, Chemical Engineers Handbook, mixing',0),
  ('dm4-2-012','mixer_paddle','power_number',12,'','mixer.power_number.viscous','','','material=viscous','для вязкого продукта в критериальном законе применяется повышенное число мощности','Perry, Chemical Engineers Handbook, mixing',0),
  ('dm4-2-013','mixer_paddle','power_mix',13,'power_number*density*(speed/60)^3*(paddle_length/1000)^5/1000','','','','','мощность перемешивания следует закону P=Np·ρ·n³·D⁵; частота переведена из оборотов в секунду','Perry, Chemical Engineers Handbook, mixing',0),
  ('dm4-2-014','mixer_paddle','service_factor',14,'','mixer.service_factor','mid','','','расчётная мощность привода увеличивается эксплуатационным запасом на пуск и неравномерность нагрузки','Анурьев. Справочник конструктора-машиностроителя',0),
  ('dm4-2-015','mixer_paddle','efficiency',15,'','mixer.efficiency','mid','','','мощность двигателя больше мощности на мешалке из-за потерь в редукторе и опорах','Анурьев. Справочник конструктора-машиностроителя',0),
  ('dm4-2-016','mixer_paddle','power_design',16,'power_mix*service_factor/efficiency','','','','','расчётная мощность двигателя учитывает запас и деление на КПД привода','теория машин и механизмов',1),
  ('dm4-2-017','mixer_paddle','motor_power',17,'power_design','','','mixer.motor_series','','двигатель выбирается ближайшей большей ступенью стандартного ряда','ГОСТ 28330-89',0),
  ('dm4-2-018','mixer_paddle','torque',18,'9550*power_design/speed','','','','','крутящий момент в Н·м равен 9550 умножить мощность в кВт и разделить на обороты в минуту','механика, мощность вращения',1),
  ('dm4-2-019','mixer_paddle','tau_allow',19,'','mixer.tau_allow','','','','допускаемое касательное напряжение ограничивает напряжение вала при кручении','Анурьев. Справочник конструктора-машиностроителя',0),
  ('dm4-2-020','mixer_paddle','shaft_calc',20,'(16*torque*1000/(3.14159*tau_allow))^(1/3)','','','','','диаметр круглого вала найден из условия кручения τ=16T/(πd³)','сопротивление материалов',1),
  ('dm4-2-021','mixer_paddle','shaft',21,'shaft_calc','','','mixer.shaft_series','','диаметр вала округляется вверх до стандартного ряда','ГОСТ 6636-69',0),
  ('dm4-2-022','mixer_paddle','blade_thickness',22,'max(6,0.06*vessel_diameter)','','','','','толщина лопасти ограничена снизу и возрастает с диаметром для жёсткости','Perry, Chemical Engineers Handbook, mixing',0),
  ('dm4-2-023','mixer_paddle','shaft_clearance',23,'0.05*vessel_diameter','','','','','радиальный зазор от конца лопасти до стенки ограничивает риск касания при биении','Perry, Chemical Engineers Handbook, mixing',0),
  ('dm4-2-024','mixer_paddle','hub_diameter',24,'2*shaft','','','','','ступица должна охватить вал и передать момент через соединение','машиностроение, соединения валов',0);

REPLACE INTO rita_design_limit (id, domain, lhs, op, rhs, cond, why, source) VALUES
  ('dm4-2-r001','mixer_paddle','volume','>','0','','рабочий объём должен быть положительным','материальный баланс'),
  ('dm4-2-r002','mixer_paddle','density','>','0','','плотность продукта должна быть положительной','материальный баланс'),
  ('dm4-2-r003','mixer_paddle','speed','>','0','','частота вращения должна быть положительной','кинематика'),
  ('dm4-2-r004','mixer_paddle','speed','<=','60','','методика предварительного подбора применима до верхней границы рабочего ряда частот','Perry, Chemical Engineers Handbook, mixing'),
  ('dm4-2-r005','mixer_paddle','vessel_diameter','<=','2000','','диаметр ограничен верхней границей принятого ряда корпуса','ГОСТ 9617-76'),
  ('dm4-2-r006','mixer_paddle','shaft_clearance','>=','blade_thickness/2','','зазор должен исключать касание лопасти со стенкой при предварительном учёте жёсткости','Perry, Chemical Engineers Handbook, mixing');

REPLACE INTO rita_design_emit (domain, n, cond, each, line) VALUES
  ('mixer_paddle',1,'','','cylinder name=корпус d={vessel_diameter} h={vessel_height} axis=z at=0,0,0'),
  ('mixer_paddle',2,'','','cylinder name=вал_мешалки d={shaft} h={vessel_height+200} axis=z at=0,0,-100'),
  ('mixer_paddle',3,'','i=blade_count','box name=лопасть_{i+1} size={paddle_length},{paddle_width},{blade_thickness} at={-paddle_length/2},{-paddle_width/2},{vessel_height/2}'),
  ('mixer_paddle',4,'','','cylinder name=ступица d={hub_diameter} h={blade_thickness*2} axis=z at=0,0,{vessel_height/2}');

REPLACE INTO rita_design_probe (domain, n, given, expect, tol, why) VALUES
  ('mixer_paddle',1,'{"volume":1.2,"density":1000,"speed":30,"material":"water"}','{"vessel_volume":1.92,"vessel_diameter":1400,"vessel_height":1610,"power_mix":0.264351,"motor_power":0.75,"shaft":30}',0.02,'Ручной расчёт по закону цилиндрического объёма и мощности перемешивания. Заполнение 0.625, объём 1.2 делится на 0.625 и даёт 1.92 м3. Отношение высоты 1.15, расчётный диаметр 1286 мм округляется вверх до 1400 мм, высота 1610 мм. При Np 1.2, плотности 1000, частоте 30 об/мин и диаметре лопасти 1120 мм мощность по пятой степени диаметра лопасти равна 0.264351 кВт. Запас 1.5 и КПД 0.85 дают расчёт привода 0.466502 кВт, ряд двигателя даёт 0.75 кВт. Момент 148.36 Нм и формула кручения дают диаметр 28.32 мм, ряд вала даёт 30 мм.'),
  ('mixer_paddle',2,'{"volume":2.5,"density":800,"speed":45,"material":"granular"}','{"vessel_volume":4,"vessel_diameter":1800,"vessel_height":2070,"power_mix":5.224278,"motor_power":11,"shaft":70}',0.02,'Ручной расчёт по закону цилиндрического объёма и мощности перемешивания. Заполнение 0.625, объём 2.5 делится на 0.625 и даёт 4.0 м3. Отношение высоты 1.15, расчётный диаметр 1641 мм округляется вверх до 1800 мм, высота 2070 мм. При Np 2.5, плотности 800, частоте 45 об/мин и диаметре лопасти 1440 мм мощность по пятой степени диаметра лопасти равна 5.224278 кВт. Запас 1.5 и КПД 0.85 дают расчёт привода 9.219314 кВт, ряд двигателя даёт 11 кВт. Момент 1957.25 Нм и формула кручения дают диаметр 65.70 мм, ряд вала даёт 70 мм.');
