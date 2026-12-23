-- Образец контракта проектирования (D-327r): редуктор, соединение внахлёст, бак, конвейер, линия. Ряды — справочные значения для образца.
REPLACE INTO rita_draw_rule (id, code, topic, kind, subject, param, value, unit, cond, action, proc, step, system, standard, clause, sure, note) VALUES
  ('ref-001','series.module','gear','value','модули','ряд','1;1.25;1.5;2;2.5;3;4;5;6;8;10','mm','','','',0,'BOTH','ГОСТ 9563-60','',1,''),
  ('ref-002','series.center_distance','gear','value','межосевые расстояния','ряд','40;50;63;71;80;90;100;112;125;140;160;180;200;224;250;280;315;355;400','mm','','','',0,'ESKD','ГОСТ 2185-66','',1,''),
  ('ref-series-ext-1','series.extendable','series','value','ряды предпочтительных чисел','стандарт-ряд','ГОСТ 6636-69','','','Ряд этого стандарта продолжается за край любой его строки значениями других строк того же стандарта (П-146, E-66).','',0,'BOTH','ГОСТ 6636-69','',1,''),
  ('ref-003','series.shaft','series','value','диаметры валов','ряд','16;18;20;22;25;28;30;32;36;40;45;50;55;60;63;70;75;80;90;100','mm','','','',0,'ESKD','ГОСТ 6636-69','',1,''),
  ('ref-004','series.bolt','fastener','value','диаметры болтов','ряд','6;8;10;12;16;20;24;30;36;42;48','mm','','','',0,'BOTH','ГОСТ 8724-2002','',1,''),
  ('ref-005','series.rivet','fastener','value','диаметры заклёпок','ряд','3;4;5;6;8;10;12','mm','','','',0,'ESKD','ГОСТ 10299-80','',0,'образец'),
  ('ref-006','series.vessel','series','value','диаметры сосудов','ряд','400;500;600;700;800;900;1000;1200;1400;1600;1800;2000','mm','','','',0,'ESKD','ГОСТ 9617-76','',0,'образец'),
  ('ref-007','series.belt','series','value','ширины лент','ряд','300;400;500;650;800;1000;1200','mm','','','',0,'ESKD','ГОСТ 22644-77','',0,'образец'),
  ('ref-008','gear.stage_ratio','gear','value','цилиндрическая ступень','передаточное число','2..6.3','ratio','','','',0,'ESKD','ГОСТ 2185-66','',0,'образец'),
  ('ref-009','gear.face_ratio','gear','value','ширина венца к межосевому','коэффициент','0.315..0.5','ratio','','','',0,'ESKD','ГОСТ 2185-66','',0,'образец');

REPLACE INTO rita_design_domain (domain, kind, title, goals, note) VALUES
  ('joint_lap', 'joint', 'Соединение листов внахлёст', 'overlap', 'образец контракта: смена joint перестраивает детали'),
  ('tank_vertical', 'machine', 'Бак вертикальный', 'D H', 'образец контракта'),
  ('belt_conveyor', 'machine', 'Ленточный конвейер', 'width', 'образец контракта'),
  ('mix_line', 'line', 'Линия замеса и подачи', 'mix_D feed_width', 'образец: техпроцесс задаёт производительность, она — габариты узлов');

REPLACE INTO rita_design_var (domain, var, kind, title, unit, options, dflt) VALUES
  ('joint_lap','L','input','Длина листа','мм','',''),
  ('joint_lap','W','input','Ширина листа','мм','',''),
  ('joint_lap','t','input','Толщина листа','мм','',''),
  ('joint_lap','joint','choice','Тип соединения','','bolt|rivet|weld',''),
  ('tank_vertical','capacity','input','Производительность','кг/ч','',''),
  ('tank_vertical','density','input','Плотность продукта','кг/м³','',''),
  ('tank_vertical','batch_min','input','Время замеса','мин','',''),
  ('tank_vertical','x0','input','Положение по x','мм','','0'),
  ('belt_conveyor','capacity','input','Производительность','кг/ч','',''),
  ('belt_conveyor','density','input','Плотность продукта','кг/м³','',''),
  ('belt_conveyor','length','input','Длина','мм','','3000'),
  ('belt_conveyor','x0','input','Положение по x','мм','','0'),
  ('mix_line','capacity','input','Производительность линии','кг/ч','',''),
  ('mix_line','density','input','Плотность продукта','кг/м³','',''),
  ('mix_line','batch_min','input','Время замеса','мин','','');

REPLACE INTO rita_design_calc (id, domain, var, n, expr, code, part, snap, cond, why, source, sure) VALUES
  ('jl-01','joint_lap','d',1,'2*t','','','series.bolt','joint=bolt','диаметр болта около двух толщин','Иванов. Детали машин',0),
  ('jl-02','joint_lap','d',2,'2*t','','','series.rivet','joint=rivet','диаметр заклёпки около двух толщин','Иванов. Детали машин',1),
  ('jl-03','joint_lap','hole',3,'d+1.5','','','','joint=bolt','отверстие под болт со средним зазором','ISO 273',0),
  ('jl-04','joint_lap','hole',4,'d+0.5','','','','joint=rivet','отверстие под заклёпку','Иванов. Детали машин',0),
  ('jl-05','joint_lap','edge',5,'2*hole','','','','joint=bolt|rivet','расстояние от края','Иванов. Детали машин',1),
  ('jl-06','joint_lap','pitch',6,'3*hole','','','','joint=bolt|rivet','шаг крепежа','Иванов. Детали машин',1),
  ('jl-07','joint_lap','n',7,'floor((W-2*edge)/pitch)+1','','','','joint=bolt|rivet','сколько помещается в ряд','геометрия',1),
  ('jl-08','joint_lap','overlap',8,'2*edge','','','','joint=bolt|rivet','нахлёст под один ряд','геометрия',1),
  ('jl-09','joint_lap','leg',9,'t','','','','joint=weld','катет углового шва равен толщине','ГОСТ 5264-80',0),
  ('jl-10','joint_lap','overlap',10,'4*t','','','','joint=weld','нахлёст сварного соединения не меньше четырёх толщин','Иванов. Детали машин',1),
  ('tv-01','tank_vertical','fill',1,'0.75','','','','','коэффициент заполнения','инженерная практика',0),
  ('tv-02','tank_vertical','volume',2,'capacity*batch_min/60/density/fill','','','','','объём под замес: производительность × время','материальный баланс',1),
  ('tv-03','tank_vertical','hd',3,'1.2','','','','','отношение высоты к диаметру','инженерная практика',0),
  ('tv-04','tank_vertical','D',4,'1000*(4*volume/(3.14159*hd))^(1/3)','','','series.vessel','','диаметр из объёма цилиндра','геометрия',1),
  ('tv-05','tank_vertical','H',5,'hd*D','','','','','высота','геометрия',1),
  ('bc-01','belt_conveyor','speed',1,'0.3','','','','','скорость ленты для штучного и мягкого продукта, м/с','инженерная практика',0),
  ('bc-02','belt_conveyor','layer',2,'0.02','','','','','высота слоя продукта, м','инженерная практика',0),
  ('bc-03','belt_conveyor','width',3,'1000*capacity/(3600*density*layer*speed)','','','series.belt','','ширина из потока: Q = b h v ρ','материальный баланс',1);

REPLACE INTO rita_design_limit (id, domain, lhs, op, rhs, cond, why, source) VALUES
  ('jl-11','joint_lap','n','>=','2','joint=bolt|rivet','один крепёж не держит от поворота','Иванов. Детали машин');

REPLACE INTO rita_design_child (domain, n, child, prefix, map, cond, why) VALUES
  ('mix_line', 1, 'tank_vertical', 'mix', 'capacity=capacity; density=density; batch_min=batch_min', '', 'этап техпроцесса: замес'),
  ('mix_line', 2, 'belt_conveyor', 'feed', 'capacity=capacity; density=density; x0=mix_D+500', '', 'этап техпроцесса: подача');

REPLACE INTO rita_design_emit (domain, n, cond, each, line) VALUES
  ('joint_lap', 1, '', '', 'box name=лист_1 size={L},{W},{t} at=0,0,0'),
  ('joint_lap', 2, '', '', 'box name=лист_2 size={L},{W},{t} at={L-overlap},0,{t}'),
  ('joint_lap', 3, 'joint=bolt|rivet', 'i=n', 'hole body=лист_1 d={hole} face=top pos={L-overlap/2},{edge+i*pitch}'),
  ('joint_lap', 4, 'joint=bolt|rivet', 'i=n', 'hole body=лист_2 d={hole} face=top pos={overlap/2},{edge+i*pitch}'),
  ('joint_lap', 5, 'joint=bolt|rivet', 'i=n', 'cylinder name=крепёж_{i+1} d={d} h={4*t} at={L-overlap/2},{edge+i*pitch},{-t}'),
  ('joint_lap', 6, 'joint=weld', '', 'box name=шов size={leg},{W},{leg} at={L-overlap-leg},0,{t}'),
  ('tank_vertical', 1, '', '', 'cylinder name=бак d={D} h={H} at={x0+D/2},0,0'),
  ('belt_conveyor', 1, '', '', 'box name=конвейер size={length},{width},60 at={x0},{-width/2},800');

REPLACE INTO rita_design_probe (domain, n, given, expect, tol, why) VALUES
  ('joint_lap', 1, '{"L":200,"W":120,"t":6,"joint":"bolt"}', '{"d":12,"n":2,"overlap":54}', 0.001, 'ручной расчёт D-327r'),
  ('joint_lap', 2, '{"L":200,"W":120,"t":6,"joint":"weld"}', '{"leg":6,"overlap":24}', 0.001, 'ручной расчёт D-327r'),
  ('tank_vertical', 1, '{"capacity":1200,"density":1100,"batch_min":20}', '{"D":900,"H":1080}', 0.001, 'ручной расчёт D-327r'),
  ('belt_conveyor', 1, '{"capacity":1200,"density":1100}', '{"width":300}', 0.001, 'ручной расчёт D-327r'),
  ('mix_line', 1, '{"capacity":1200,"density":1100,"batch_min":20}', '{"mix_D":900,"feed_width":300}', 0.001, 'ручной расчёт D-327r');

UPDATE rita_design_domain SET words = 'редуктор,цилиндрическ' WHERE domain = 'gearbox_cyl';
UPDATE rita_design_domain SET words = 'соединени,внахлест,лист' WHERE domain = 'joint_lap';
UPDATE rita_design_domain SET words = 'бак,емкост' WHERE domain = 'tank_vertical';
UPDATE rita_design_domain SET words = 'конвейер,лент' WHERE domain = 'belt_conveyor';
UPDATE rita_design_domain SET words = 'линия,линию,линии,замес' WHERE domain = 'mix_line';
UPDATE rita_design_var SET cue = '(?:с|вход[а-я]*) {n}' WHERE domain = 'gearbox_cyl' AND var = 'rpm_in';
UPDATE rita_design_var SET cue = '(?:на|выход[а-я]*) {n}(?! ?(?:квт|киловатт))' WHERE domain = 'gearbox_cyl' AND var = 'rpm_out';
UPDATE rita_design_var SET cue = '{n} ?(?:квт|киловатт)' WHERE domain = 'gearbox_cyl' AND var = 'power';
UPDATE rita_design_var SET cue = 'длин[а-я]* {n}' WHERE domain = 'joint_lap' AND var = 'L';
UPDATE rita_design_var SET cue = 'ширин[а-я]* {n}' WHERE domain = 'joint_lap' AND var = 'W';
UPDATE rita_design_var SET cue = 'толщин[а-я]* {n}' WHERE domain = 'joint_lap' AND var = 't';
UPDATE rita_design_var SET cue = 'bolt:болт|rivet:заклеп|weld:свар' WHERE domain = 'joint_lap' AND var = 'joint';
UPDATE rita_design_var SET cue = '{n} ?(?:кг/ч|кг в час|килограмм[а-я]* в час)' WHERE var = 'capacity';
UPDATE rita_design_var SET cue = 'плотност[а-я]* {n}' WHERE var = 'density';
UPDATE rita_design_var SET cue = '{n} ?мин' WHERE var = 'batch_min';
UPDATE rita_design_var SET cue = '1:одноступ|2:двухступ|3:трехступ|4:четырехступ|2:две ступ|3:три ступ|4:четыре ступ' WHERE domain = 'gearbox_cyl' AND var = 'stages';

REPLACE INTO rita_design_norm (domain, n, standard, covers, kind, state, note, sure) VALUES
  ('gearbox_cyl',1,'ГОСТ 2185-66','передачи цилиндрические: межосевые расстояния, передаточные числа, ширина венца','calc','applied','ряды межосевых, предел ступени, допуск передаточного числа',1),
  ('gearbox_cyl',2,'ГОСТ 9563-60','модули зубчатых колёс','calc','applied','ряд модулей',1),
  ('gearbox_cyl',3,'ГОСТ 13755-2015','исходный контур зубчатых колёс','geometry','partly','профиль зуба строит ядро; смещение не задаётся',1),
  ('gearbox_cyl',4,'ГОСТ 21354-87','расчёт цилиндрических передач на прочность','calc','partly','проектная формула контактной прочности; нет проверочного расчёта и изгиба',1),
  ('gearbox_cyl',5,'ISO 6336','расчёт несущей способности зубчатых передач','calc','open','для системы ISO не считается',1),
  ('gearbox_cyl',6,'ГОСТ 1643-81','допуски цилиндрических зубчатых передач','quality','open','степень точности не назначается',1),
  ('gearbox_cyl',7,'ISO 1328-1','точность цилиндрических зубчатых колёс','quality','open','степень точности не назначается',1),
  ('gearbox_cyl',8,'ГОСТ 8338-75','шариковые радиальные подшипники','calc','applied','серия 200: размеры по таблице',1),
  ('gearbox_cyl',9,'ГОСТ 18855-2013','динамическая грузоподъёмность и ресурс подшипников, ISO 281','calc','open','ресурс не считается',1),
  ('gearbox_cyl',10,'ГОСТ 6636-69','нормальные линейные размеры','geometry','applied','диаметры валов',1),
  ('gearbox_cyl',11,'ГОСТ 12080-66','цилиндрические концы валов','geometry','partly','диаметр по ряду; длина конца приближённая',1),
  ('gearbox_cyl',12,'ГОСТ 23360-78','призматические шпонки','geometry','open','шпонок нет',1),
  ('gearbox_cyl',13,'ГОСТ 8752-79','манжеты резиновые для валов','geometry','open','уплотнений нет',1),
  ('gearbox_cyl',14,'ГОСТ 18511-73','крышки торцовые глухие','geometry','partly','форма упрощена',0),
  ('gearbox_cyl',15,'ГОСТ 18512-73','крышки торцовые с отверстием для манжеты','geometry','partly','форма упрощена',0),
  ('gearbox_cyl',16,'ГОСТ Р 50891-96','редукторы общемашиностроительного применения: общие технические условия','quality','open','ресурс, КПД, нагрев, шум, испытания не проверяются',0),
  ('gearbox_cyl',17,'ГОСТ 12.2.003-91','общие требования безопасности оборудования','safety','open','ограждения и подъём не проверяются',1),
  ('gearbox_cyl',18,'ТР ТС 010/2011','безопасность машин и оборудования','safety','open','обоснование безопасности не составляется',1),
  ('gearbox_cyl',19,'ГОСТ 2.109-73','требования к чертежам ЕСКД','document','open','чертежи редуктора не выпускаются',1),
  ('gearbox_cyl',20,'ГОСТ 2.106-2019','спецификация и текстовые документы','document','open','спецификация не выпускается',0);
REPLACE INTO rita_design_norm (domain, n, standard, covers, kind, state, note, sure) VALUES
  ('tank_vertical',1,'ТР ТС 010/2011','безопасность машин и оборудования','safety','open','образец: не проверяется',1),
  ('belt_conveyor',1,'ТР ТС 010/2011','безопасность машин и оборудования','safety','open','образец: не проверяется',1),
  ('mix_line',1,'ТР ТС 010/2011','безопасность машин и оборудования','safety','open','образец: не проверяется',1);

REPLACE INTO rita_design_norm (domain, n, standard, covers, kind, state, note, sure) VALUES
  ('screw_conveyor',1,'ТР ТС 010/2011','безопасность машин и оборудования','safety','open','не проверяется',1),
  ('mixer_paddle',1,'ТР ТС 010/2011','безопасность машин и оборудования','safety','open','не проверяется',1),
  ('oven_tunnel',1,'ТР ТС 010/2011','безопасность машин и оборудования','safety','open','не проверяется',1),
  ('line_bread',1,'ТР ТС 010/2011','безопасность машин и оборудования','safety','open','не проверяется',1);

UPDATE rita_design_domain SET words = 'шпонк,шпоноч' WHERE domain = 'joint_key';
UPDATE rita_design_domain SET words = 'стыков,сварной шов,сварн' WHERE domain = 'joint_weld_butt';
UPDATE rita_design_domain SET words = 'шнек,шнеков' WHERE domain = 'screw_conveyor';
UPDATE rita_design_domain SET words = 'смесител,мешалк' WHERE domain = 'mixer_paddle';
UPDATE rita_design_domain SET words = 'печь,печи,туннельн' WHERE domain = 'oven_tunnel';
UPDATE rita_design_domain SET words = 'техпроцесс хлеб,технологи,хлебопек' WHERE domain = 'process_bread';
UPDATE rita_design_domain SET words = 'линия,линию,линии,хлеб' WHERE domain = 'line_bread';
UPDATE rita_design_domain SET words = 'идея,идею,от идеи' WHERE domain = 'idea_to_solution';
