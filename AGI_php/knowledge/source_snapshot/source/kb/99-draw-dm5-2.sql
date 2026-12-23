-- Линия хлеба, задание dm5-2 (D-327r). Этапный процесс из dm5-1 является частью линии:
-- производительность спускается в process_bread, его габариты и узкое звено поднимаются сюда.
REPLACE INTO rita_draw_rule (id, code, topic, kind, subject, param, value, unit, cond, action, proc, step, system, standard, clause, sure, note) VALUES
  ('dm5-2-r001','bread.line.stage_count','bread','value','число этапов линии','число','7','шт','','','',0,'ESKD','технологическая схема хлеба','',0,'дозирование, замес, брожение, деление, расстойка, выпечка, охлаждение'),
  ('dm5-2-r002','bread.line.clearance_factor','bread','value','число поперечных проходов','число','2','шт','','','',0,'ESKD','компоновочный расчёт','',0,'по одному проходу с каждой стороны'),
  ('dm5-2-r003','bread.line.height','bread','value','минимальная высота печной зоны','высота','2200','mm','','','',0,'ESKD','компоновочный расчёт','',0,'допущение до сверки с каталогом печи'),
  ('dm5-2-r004','bread.series.line_width','bread','value','ряды ширины линии','ряд','800;1000;1200;1400;1600;1800;2000;2200','mm','','','',0,'ESKD','ГОСТ 21.404-85','',0,'ряд компоновочных размеров'),
  ('dm5-2-r005','bread.line.reserve','bread','value','коэффициент резерва линии','коэффициент','1.10','ratio','','','',0,'ESKD','технологический расчёт','',0,'допущение для неравномерности потока');

REPLACE INTO rita_design_domain (domain, kind, title, goals, note) VALUES
  ('line_bread','line','Линия хлеба','line_capacity line_length line_width line_height stages working_area envelope_volume','этапы как части: производительность вниз, габариты вверх; процесс берётся из process_bread');

REPLACE INTO rita_design_var (domain, var, kind, title, unit, options, dflt) VALUES
  ('line_bread','target_capacity','input','Заданная производительность линии','кг/ч','',''),
  ('line_bread','dough_yield','input','Выход теста к муке','ratio','',''),
  ('line_bread','dough_density','input','Плотность теста','кг/м3','',''),
  ('line_bread','piece_mass','input','Масса штуки','кг','',''),
  ('line_bread','dose_time','input','Время дозирования сменной порции','мин','',''),
  ('line_bread','mix_time','input','Время замеса','мин','',''),
  ('line_bread','ferment_time','input','Время брожения','мин','',''),
  ('line_bread','divide_cycle','input','Цикл делителя','мин','',''),
  ('line_bread','proof_time','input','Время расстойки','мин','',''),
  ('line_bread','bake_time','input','Время выпечки','мин','',''),
  ('line_bread','cool_time','input','Время охлаждения','мин','',''),
  ('line_bread','mixer_fill','input','Доля заполнения смесителя','ratio','',''),
  ('line_bread','ferment_fill','input','Доля заполнения бродильной ёмкости','ratio','',''),
  ('line_bread','proof_fill','input','Доля заполнения расстойки','ratio','',''),
  ('line_bread','divider_pieces','input','Штук за цикл делителя','шт/цикл','',''),
  ('line_bread','pieces_per_tray','input','Штук на листе печи','шт','',''),
  ('line_bread','oven_trays','input','Листов в печи','шт','',''),
  ('line_bread','tray_width','input','Ширина листа','мм','',''),
  ('line_bread','tray_length','input','Длина листа','мм','',''),
  ('line_bread','oven_columns','input','Листов в ряду печи','шт','',''),
  ('line_bread','wall','input','Технологический зазор','мм','',''),
  ('line_bread','cooler_load','input','Нагрузка охлаждения','кг/м2','','');

REPLACE INTO rita_design_calc (id, domain, var, n, expr, code, part, snap, cond, why, source, sure) VALUES
  ('dm5-2-001','line_bread','stages',1,'','bread.line.stage_count','','','','Число этапов равно числу операций технологической цепочки от дозирования до охлаждения','технология хлебопечения; технологическая схема',0),
  ('dm5-2-002','line_bread','line_capacity',2,'proc_line_capacity','','','','','Пропускная способность линии равна производительности её этапа-ограничителя, переданной частью процесса','теория ограничивающего звена; баланс линии',0),
  ('dm5-2-003','line_bread','line_length',3,'proc_line_length','','','','','Продольный габарит линии поднимается из суммы последовательных зон процесса','компоновка технологической линии; расчёт по этапам',0),
  ('dm5-2-004','line_bread','line_width_raw',4,'max(proc_line_width,tray_width)','','','','','Поперечный габарит берётся по наибольшей рабочей зоне или листу','геометрия компоновки; расчёт огибающего габарита',0),
  ('dm5-2-005','line_bread','line_width',5,'line_width_raw','','','bread.series.line_width','','Рабочая ширина округляется вверх до ближайшего размера ряда компоновки','ЕСКД; ГОСТ 21.404-85',0),
  ('dm5-2-006','line_bread','line_height',6,'max(proc_line_height,2200)','','','','','Высота линии не ниже высоты самой высокой части и печной зоны','компоновочная геометрия; каталог оборудования требует сверки',0),
  ('dm5-2-007','line_bread','capacity_reserve',7,'line_capacity-target_capacity','','','','','Абсолютный резерв равен фактической пропускной способности минус заданный поток','материальный баланс линии; расчёт резерва',0),
  ('dm5-2-008','line_bread','capacity_factor',8,'line_capacity/target_capacity','','','','','Относительная обеспеченность потока равна пропускной способности, делённой на заданную','теория производительности; коэффициент обеспеченности',0),
  ('dm5-2-009','line_bread','reserve_factor',9,'','bread.line.reserve','','','','Коэффициент запаса берётся из справочного правила, а не выбирается решателем','технологический расчёт; коэффициент запаса допущен',0),
  ('dm5-2-010','line_bread','required_capacity',10,'target_capacity*reserve_factor','','','','','Требуемая мощность с запасом равна заданному потоку, увеличенному на резерв неравномерности','технологический расчёт; коэффициент запаса допущен',0),
  ('dm5-2-011','line_bread','capacity_margin',11,'line_capacity/required_capacity','','','','','Запас по мощности проверяется отношением фактической способности к требуемой с запасом','материальный баланс; проверка резерва',0),
  ('dm5-2-012','line_bread','mix_zone_length',12,'proc_mix_D+2*wall','','','','','Зона замеса включает диаметр оборудования и два технологических зазора','компоновка оборудования; проход задан входом',0),
  ('dm5-2-013','line_bread','ferment_zone_length',13,'proc_ferment_D+2*wall','','','','','Зона брожения включает диаметр ёмкости и два технологических зазора','компоновка оборудования; проход задан входом',0),
  ('dm5-2-014','line_bread','proof_zone_length',14,'proc_proof_D+2*wall','','','','','Зона расстойки включает диаметр ёмкости и два технологических зазора','компоновка оборудования; проход задан входом',0),
  ('dm5-2-015','line_bread','oven_zone_length',15,'proc_oven_length+2*wall','','','','','Зона печи включает длину печи и два торцевых технологических зазора','компоновка печи; проход задан входом',0),
  ('dm5-2-016','line_bread','cooler_zone_length',16,'proc_cooler_length+2*wall','','','','','Зона охлаждения включает длину охладителя и два торцевых технологических зазора','компоновка охладителя; проход задан входом',0),
  ('dm5-2-017','line_bread','working_area',17,'line_length*line_width/1000000','','','','','Площадь основания равна произведению длины и ширины с переводом из мм2 в м2','геометрия прямоугольника; ЕСКД',0),
  ('dm5-2-018','line_bread','envelope_volume',18,'line_length*line_width*line_height/1000000000','','','','','Габаритный объём равен произведению трёх внешних размеров с переводом из мм3 в м3','геометрия прямоугольного параллелепипеда; ЕСКД',0),
  ('dm5-2-019','line_bread','line_load_density',19,'target_capacity/working_area','','','','','Удельная производительность равна потоку, отнесённому к площади основания линии','производственный расчёт; показатель компоновки',0);

REPLACE INTO rita_design_child (domain, n, child, prefix, map, cond, why) VALUES
  ('line_bread',1,'process_bread','proc','target_capacity=target_capacity; dough_yield=dough_yield; dough_density=dough_density; piece_mass=piece_mass; dose_time=dose_time; mix_time=mix_time; ferment_time=ferment_time; divide_cycle=divide_cycle; proof_time=proof_time; bake_time=bake_time; cool_time=cool_time; mixer_fill=mixer_fill; ferment_fill=ferment_fill; proof_fill=proof_fill; divider_pieces=divider_pieces; pieces_per_tray=pieces_per_tray; oven_trays=oven_trays; tray_width=tray_width; tray_length=tray_length; oven_columns=oven_columns; wall=wall; cooler_load=cooler_load','','Производительность и габариты линии выводятся из её этапов как частей системы');

REPLACE INTO rita_design_limit (id, domain, lhs, op, rhs, cond, why, source) VALUES
  ('dm5-2-020','line_bread','line_capacity','>','0','','Производительность линии должна быть положительной','материальный баланс производственной линии'),
  ('dm5-2-021','line_bread','capacity_margin','>','0','','Даже линия с узким звеном должна иметь положительную относительную способность','теория ограничивающего звена'),
  ('dm5-2-022','line_bread','line_width','>=','line_width_raw','','Округлённая ширина не должна быть меньше рабочего огибающего габарита','ЕСКД; ряд компоновочных размеров'),
  ('dm5-2-023','line_bread','line_height','>=','2200','','Печной этап требует минимальной принятой высоты зоны','компоновочный расчёт; значение требует сверки');

REPLACE INTO rita_design_emit (domain, n, cond, each, line) VALUES
  ('line_bread',1,'','','box name=дозирование size=800,{line_width},400 at=0,0,0'),
  ('line_bread',2,'','','box name=замес size={mix_zone_length},{line_width},{proc_mix_H} at=800,0,0'),
  ('line_bread',3,'','','box name=брожение size={ferment_zone_length},{line_width},{proc_ferment_H} at={800+mix_zone_length},0,0'),
  ('line_bread',4,'','','box name=деление size=1000,{line_width},1200 at={800+mix_zone_length+ferment_zone_length},0,0'),
  ('line_bread',5,'','','box name=расстойка size={proof_zone_length},{line_width},{proc_proof_H} at={1800+mix_zone_length+ferment_zone_length},0,0'),
  ('line_bread',6,'','','box name=выпечка size={oven_zone_length},{line_width},2200 at={1800+mix_zone_length+ferment_zone_length+proof_zone_length},0,0'),
  ('line_bread',7,'','','box name=охлаждение size={cooler_zone_length},{line_width},1000 at={1800+mix_zone_length+ferment_zone_length+proof_zone_length+oven_zone_length},0,0');

REPLACE INTO rita_design_probe (domain, n, given, expect, tol, why) VALUES
  ('line_bread',1,'{"target_capacity":600,"dough_yield":1.65,"dough_density":450,"piece_mass":0.5,"dose_time":10,"mix_time":8,"ferment_time":60,"divide_cycle":0.2,"proof_time":45,"bake_time":30,"cool_time":40,"mixer_fill":0.65,"ferment_fill":0.75,"proof_fill":0.7,"divider_pieces":6,"pieces_per_tray":12,"oven_trays":60,"tray_width":600,"tray_length":800,"oven_columns":4,"wall":100,"cooler_load":180}','{"line_capacity":400,"line_length":22203.7037,"line_width":1600,"line_height":2200,"stages":7,"working_area":35.5259}',0.001,'Ручной расчёт: процесс из dm5-1 даёт мощности 400, 80, 600, 900, 600, 720, 600 кг/ч, поэтому минимум 400; его длина 22203.7037 мм; ширина max(1600,600) округляется до 1600 по ряду; высота max(2200,2200)=2200; число этапов 7; площадь 22203.7037*1600/1000000=35.5259 м2.'),
  ('line_bread',2,'{"target_capacity":900,"dough_yield":1.6,"dough_density":500,"piece_mass":0.45,"dose_time":12,"mix_time":10,"ferment_time":90,"divide_cycle":0.25,"proof_time":50,"bake_time":35,"cool_time":50,"mixer_fill":0.65,"ferment_fill":0.75,"proof_fill":0.7,"divider_pieces":8,"pieces_per_tray":8,"oven_trays":80,"tray_width":700,"tray_length":900,"oven_columns":5,"wall":100,"cooler_load":200}','{"line_capacity":493.7143,"line_length":26757.1429,"line_width":1800,"line_height":2200,"stages":7,"working_area":48.1629}',0.001,'Ручной расчёт: мощности этапов 618.75, 150, 900, 864, 900, 493.7143, 900 кг/ч дают минимум печи 493.7143; длина этапов и зон даёт 26757.1429 мм; ширина max(1800,700) округляется до 1800; высота 2200; площадь 26757.1429*1800/1000000=48.1629 м2.');
