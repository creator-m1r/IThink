-- Насосная установка, задание dm6-4.
-- Предварительный проект: числовые коэффициенты и нормы требуют сверки инженером
-- с действующими редакциями ГОСТ 6134, ISO 5199 и ГОСТ 32569.
REPLACE INTO rita_draw_rule (id, code, topic, kind, subject, param, value, unit, cond, action, proc, step, system, standard, clause, sure, note) VALUES
  ('dm6-4-r001','pump.gravity','pump','value','ускорение свободного падения','ускорение','9.81','m/s2','','','',0,'BOTH','физика','',1,''),
  ('dm6-4-r002','pump.pi','pump','value','число пи','константа','3.14159265','','','','',0,'BOTH','геометрия','',1,''),
  ('dm6-4-r003','pump.friction_factor','pump','value','коэффициент трения в трубопроводе','коэффициент','0.03','ratio','','','',0,'BOTH','гидравлика; Анурьев','',0,'предварительное значение для гладкой трубы'),
  ('dm6-4-r004','pump.shaft_series','pump','value','ряд диаметров вала','ряд','16;18;20;22;25;28;30;32;36;40;45;50;55;60;63;70;75;80','mm','','','',0,'ESKD','ГОСТ 6636-69','',1,'нормальный ряд диаметров'),
  ('dm6-4-r005','pump.base_margin','pump','value','монтажный запас основания','запас','200','mm','','','',0,'ESKD','компоновка насосных агрегатов','',0,'предварительное значение'),
  ('dm6-4-r006','pump.coupling_margin','pump','value','коэффициент запаса муфты','коэффициент','1.15','ratio','','','',0,'BOTH','Анурьев. Справочник конструктора','',0,'предварительное значение'),
  ('dm6-4-r007','pump.service_margin','pump','value','коэффициент режима двигателя','коэффициент','1.15','ratio','','','',0,'BOTH','Анурьев. Справочник конструктора','',0,'предварительное значение');

REPLACE INTO rita_design_domain (domain, kind, title, goals, note, words) VALUES
  ('pump_unit','machine','Насосная установка','hydraulic_power shaft_power motor_power torque design_torque velocity head_loss total_head npsh_available shaft_d_calc shaft_d base_length base_width','предварительный расчёт насосного агрегата с насосом, валом, муфтой, опорой, трубопроводами и безопасностью обслуживания','насос,насосн,насосная,агрегат,установк,напор,расход,перекач');

REPLACE INTO rita_design_var (domain, var, kind, title, unit, options, dflt, cue) VALUES
  ('pump_unit','flow','input','Расход','m3/s','','','расход[а-я]* {n}'),
  ('pump_unit','head','input','Требуемый напор','m','','','напор[а-я]* {n}'),
  ('pump_unit','efficiency','input','Коэффициент полезного действия насоса','ratio','','','кпд {n}'),
  ('pump_unit','rpm','input','Частота вращения','rpm','','','частот[а-я]* вращен[ия]* {n}'),
  ('pump_unit','fluid_density','input','Плотность жидкости','kg/m3','','1000','плотност[ьи]* жидкост[ьи]* {n}'),
  ('pump_unit','viscosity','input','Кинематическая вязкость','m2/s','','0.000001','вязкост[ьи]* {n}'),
  ('pump_unit','suction_pressure','input','Абсолютное давление на всасывании','Pa','','','давлен[иея]* всасыван[ия]* {n}'),
  ('pump_unit','vapor_pressure','input','Давление насыщенного пара','Pa','','','давлен[иея]* пар[ауы]* {n}'),
  ('pump_unit','pipe_length','input','Длина расчётного трубопровода','m','','','длин[ауы]* трубопровод[а]* {n}'),
  ('pump_unit','pipe_diameter','input','Внутренний диаметр трубопровода','m','','','диаметр[ауы]* трубопровод[а]* {n}'),
  ('pump_unit','motor_efficiency','input','КПД двигателя','ratio','','0.9','кпд двигател[яе]* {n}'),
  ('pump_unit','shaft_tau','input','Допускаемое напряжение вала','MPa','','25','допускаем[оеий]* напряжен[иея]* вал[ауы]* {n}'),
  ('pump_unit','pump_type','choice','Тип насоса','','centrifugal|positive_displacement','centrifugal','центробежн[ыйого]*:centrifugal|объёмн[ыйого]*:positive_displacement');

REPLACE INTO rita_design_calc (id, domain, var, n, expr, code, part, snap, cond, why, source, sure, verified) VALUES
  ('dm6-4-001','pump_unit','hydraulic_power',1,'fluid_density*9.81*flow*head/1000','','','','','Гидравлическая мощность равна произведению плотности, ускорения, расхода и напора','гидравлика; ГОСТ 6134-2007',0,0),
  ('dm6-4-002','pump_unit','shaft_power',2,'hydraulic_power/efficiency','','','','','Мощность на валу учитывает полезный коэффициент действия насоса','гидравлика; ISO 5199',0,0),
  ('dm6-4-003','pump_unit','motor_power',3,'shaft_power/motor_efficiency*1.15','','','','','Номинальная мощность двигателя включает потери двигателя и запас режима','ISO 5199; Анурьев. Справочник конструктора',0,0),
  ('dm6-4-004','pump_unit','torque',4,'9550*shaft_power/rpm','','','','','Момент на валу связан с мощностью и частотой вращения','механика машин',1,0),
  ('dm6-4-005','pump_unit','design_torque',5,'torque*1.15','','','','','Расчётный момент учитывает запас муфты и пусковые нагрузки','ISO 5199; Анурьев. Справочник конструктора',0,0),
  ('dm6-4-006','pump_unit','velocity',6,'4*flow/(3.14159265*pipe_diameter^2)','','','','','Средняя скорость в трубе определяется расходом и площадью проходного сечения','гидравлика; ГОСТ 32569-2013',0,0),
  ('dm6-4-007','pump_unit','head_loss',7,'0.03*pipe_length/pipe_diameter*velocity^2/(2*9.81)','','','','','Потери напора оцениваются по формуле Дарси для расчётного участка трубопровода','гидравлика; ГОСТ 32569-2013',0,0),
  ('dm6-4-008','pump_unit','total_head',8,'head+head_loss','','','','','Полный расчётный напор складывается из требуемого напора и потерь в трубопроводе','ГОСТ 32569-2013',0,0),
  ('dm6-4-009','pump_unit','npsh_available',9,'(suction_pressure-vapor_pressure)/(fluid_density*9.81)','','','','','Доступный кавитационный запас определяется разностью абсолютного давления и давления пара','ГОСТ 6134-2007; ISO 5199',0,0),
  ('dm6-4-010','pump_unit','shaft_d_calc',10,'(design_torque*1000/(0.2*shaft_tau))^(1/3)','','','','','Диаметр круглого вала получают из условия кручения при допускаемом напряжении','сопротивление материалов; ГОСТ 6636-69',0,0),
  ('dm6-4-011','pump_unit','shaft_d',11,'shaft_d_calc','','','pump.shaft_series','','Диаметр вала округляют вверх до нормального ряда','ГОСТ 6636-69',0,0),
  ('dm6-4-012','pump_unit','base_length',12,'pipe_diameter*1000+2*shaft_d+200','','','','','Длина основания включает диаметр трубопровода, два вылета вала и монтажный запас','компоновка насосного агрегата',0,0),
  ('dm6-4-013','pump_unit','base_width',13,'max(300,2*pipe_diameter*1000+100)','','','','','Ширина основания выбирается по трубопроводу и минимальному монтажному размеру','компоновка насосного агрегата',0,0),
  ('dm6-4-014','pump_unit','pump_diameter',14,'1000*sqrt(4*flow/(3.14159265*2.5))','','','','','Оценочный диаметр рабочего колеса получен из расхода и принятой окружной скорости','гидравлика; предварительное проектирование',0,0),
  ('dm6-4-015','pump_unit','service_clearance',15,'max(300,2*pipe_diameter*1000)','','','','','Зона обслуживания принимается не меньше двух диаметров трубопровода и 300 мм','ГОСТ 32569-2013',0,0);

REPLACE INTO rita_design_limit (id, domain, lhs, op, rhs, cond, why, source) VALUES
  ('dm6-4-l001','pump_unit','flow','>','0','','Расход должен быть положительным для передачи жидкости насосом','ISO 5199'),
  ('dm6-4-l002','pump_unit','efficiency','>','0','','Коэффициент полезного действия должен быть положительным','ГОСТ 6134-2007'),
  ('dm6-4-l003','pump_unit','npsh_available','>=','2','','Доступный кавитационный запас должен иметь минимальный предварительный резерв','ГОСТ 6134-2007; ISO 5199');

REPLACE INTO rita_design_child (domain, n, child, prefix, map, cond, why) VALUES
  ('pump_unit',1,'shaft_unit','shaft','t=design_torque; tau=shaft_tau','','вал насосной установки передаёт расчётный момент и имеет опоры'),
  ('pump_unit',2,'bearing_unit','support','radial_load=design_torque*10; axial_load=0; rpm=rpm; life_hours=20000; power=shaft_power; shaft_diameter=shaft_d; bearing_bore=40','','опора проверяется по ресурсу подшипника и диаметру вала');

REPLACE INTO rita_design_emit (domain, n, cond, each, line) VALUES
  ('pump_unit',1,'','','box name=основание_насоса size={base_length},{base_width},120 at=0,0,0'),
  ('pump_unit',2,'','','cylinder name=насос d={pump_diameter} h={base_width/2} axis=x at={base_length/3},{base_width/2},120'),
  ('pump_unit',3,'','','cylinder name=вал d={shaft_d} h={base_length} axis=x at=0,{base_width/2},120'),
  ('pump_unit',4,'','','cylinder name=муфта d={shaft_d*2} h={shaft_d*2} axis=x at={base_length/2},{base_width/2},120'),
  ('pump_unit',5,'','','tube name=всасывающий_трубопровод d={pipe_diameter*1000} id={pipe_diameter*1000-8} h={base_length/2} axis=x at=0,{base_width/2},120'),
  ('pump_unit',6,'','','tube name=нагнетательный_трубопровод d={pipe_diameter*1000} id={pipe_diameter*1000-8} h={base_length/2} axis=x at={base_length/2},{base_width/2},120'),
  ('pump_unit',7,'','','box name=зона_обслуживания size={service_clearance},{service_clearance},80 at={base_length/2},{base_width/2},240');

REPLACE INTO rita_design_probe (domain, n, given, expect, tol, why) VALUES
  ('pump_unit',1,'{"flow":0.02,"head":25,"efficiency":0.75,"rpm":1500,"fluid_density":1000,"viscosity":0.000001,"suction_pressure":250000,"vapor_pressure":3000,"pipe_length":20,"pipe_diameter":0.1,"motor_efficiency":0.9,"shaft_tau":25,"pump_type":"centrifugal"}','{"hydraulic_power":4.905,"shaft_power":6.54,"motor_power":8.3567,"torque":41.622,"design_torque":47.8653,"velocity":2.54648,"head_loss":1.985,"total_head":26.985,"npsh_available":25.2,"shaft_d_calc":21.226,"shaft_d":22,"base_length":344,"base_width":300,"pump_diameter":100.95,"service_clearance":300}',0.02,'Ручной расчёт по мощности потока, Дарси, доступному кавитационному запасу и кручению вала; округление диаметра выполнено по ряду ГОСТ 6636-69.'),
  ('pump_unit',2,'{"flow":0.012,"head":40,"efficiency":0.72,"rpm":1450,"fluid_density":980,"viscosity":0.0000012,"suction_pressure":220000,"vapor_pressure":5000,"pipe_length":15,"pipe_diameter":0.08,"motor_efficiency":0.88,"shaft_tau":25,"pump_type":"centrifugal"}','{"hydraulic_power":4.6146,"shaft_power":6.4092,"motor_power":8.3757,"torque":42.22,"design_torque":48.553,"velocity":2.387,"head_loss":1.632,"total_head":41.632,"npsh_available":22.37,"shaft_d_calc":21.33,"shaft_d":22,"base_length":324,"base_width":300,"pump_diameter":78.18,"service_clearance":300}',0.02,'Ручной расчёт по материальному балансу жидкости, потерям напора, NPSH и диаметру вала; значения стандартов считаются предварительными.');

REPLACE INTO rita_design_norm (domain, n, standard, covers, kind, state, note, sure) VALUES
  ('pump_unit',1,'ГОСТ 6134-2007','динамические насосы и методы испытаний','calc','partly','мощность и предварительный NPSH заведены; рабочая характеристика и испытания не выпускаются',0),
  ('pump_unit',2,'ISO 5199','технические требования к центробежным насосам','geometry','partly','насос, вал, муфта и опора представлены эскизно; полная конструктивная проверка не выполнена',0),
  ('pump_unit',3,'ГОСТ 32569-2013','технологические трубопроводы и безопасность обслуживания','safety','partly','выпущены всасывающая, нагнетательная линии и зона обслуживания; арматура и испытания открыты',0),
  ('pump_unit',4,'ГОСТ 12.2.003-91','безопасность производственного оборудования','safety','open','ограждения, блокировки и процедура безопасного обслуживания не рассчитываются',0),
  ('pump_unit',5,'ГОСТ 2.109-73','рабочие чертежи и требования ЕСКД','document','open','рабочие чертежи и спецификация автоматически не выпускаются',0),
  ('pump_unit',6,'ГОСТ 6636-69','нормальные диаметры валов','geometry','applied','диаметр вала округляется вверх по стандартному ряду',1);

-- Пробы рассчитаны отдельно от решателя; числовые коэффициенты и нормы намеренно sure=0,
-- пока не сверены с действующими текстами стандартов и каталогом конкретного насоса.
