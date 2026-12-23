-- Опорная рама оборудования, задание dm8-9.
-- Предварительная модель по СП 16.13330.2017: вибрация задана входными
-- амплитудой и частотой. Динамическую модель, усталость и фундамент проверяет инженер.
DELETE FROM rita_design_calc WHERE domain = 'equipment_frame';
DELETE FROM rita_design_limit WHERE domain = 'equipment_frame';
DELETE FROM rita_design_emit WHERE domain = 'equipment_frame';
DELETE FROM rita_design_probe WHERE domain = 'equipment_frame';
DELETE FROM rita_design_norm WHERE domain = 'equipment_frame';
DELETE FROM rita_design_var WHERE domain = 'equipment_frame';
DELETE FROM rita_design_domain WHERE domain = 'equipment_frame';

REPLACE INTO rita_draw_rule (id, code, topic, kind, subject, param, value, unit, cond, action, proc, step, system, standard, clause, sure, note) VALUES
  ('dm8-9-r001','dm8-9.gravity','equipment_frame','value','ускорение свободного падения','ускорение','9.81','m/s2','','','',0,'BOTH','СП 16.13330.2017','',0,'справочное значение для предварительной оценки'),
  ('dm8-9-r002','dm8-9.pi','equipment_frame','value','число пи','константа','3.14159265','','','','',0,'BOTH','геометрия','',1,'геометрическая константа'),
  ('dm8-9-r003','dm8-9.dynamic','equipment_frame','value','коэффициент динамичности','коэффициент','1.30','ratio','','','',0,'BOTH','СП 20.13330.2016','',0,'допущение; спектр вибрации требует отдельного расчёта'),
  ('dm8-9-r004','dm8-9.steel.allowable','equipment_frame','value','допускаемое напряжение стали','напряжение','160','MPa','','','',0,'ESKD','СП 16.13330.2017','',0,'проверить по марке и температуре'),
  ('dm8-9-r005','dm8-9.steel.elastic','equipment_frame','value','модуль упругости стали','модуль','200000','MPa','','','',0,'BOTH','СП 16.13330.2017','',0,'типовое значение'),
  ('dm8-9-r006','dm8-9.weld.allowable','equipment_frame','value','допускаемое напряжение шва','напряжение','90','MPa','','','',0,'ESKD','СП 16.13330.2017; ГОСТ 5264-80','',0,'предварительная оценка углового шва'),
  ('dm8-9-r007','dm8-9.anchor.allowable','equipment_frame','value','допускаемое напряжение анкера','напряжение','100','MPa','','','',0,'ESKD','ГОСТ 24379.1-2012','',0,'без проверки бетона и вырыва'),
  ('dm8-9-r008','dm8-9.anchor.friction','equipment_frame','value','коэффициент трения плиты','коэффициент','0.30','ratio','','','',0,'BOTH','СП 20.13330.2016','',0,'зависит от состояния контакта'),
  ('dm8-9-r009','dm8-9.series.profile','equipment_frame','value','ряд высоты профиля','ряд','100;120;140;160;180;200;220;250;280;315;355;400','mm','','','',0,'ESKD','ГОСТ 30245-2003','',0,'сверить с действующим сортаментом'),
  ('dm8-9-r010','dm8-9.series.thickness','equipment_frame','value','ряд толщины стенки профиля','ряд','6;8;10;12;14;16;20','mm','','','',0,'ESKD','ГОСТ 30245-2003','',0,'сверить с выбранным профилем'),
  ('dm8-9-r011','dm8-9.series.anchor','equipment_frame','value','ряд диаметров анкера','ряд','12;16;20;24;30;36;42','mm','','','',0,'ESKD','ГОСТ 24379.1-2012','',0,'заделка проверяется отдельно'),
  ('dm8-9-r012','dm8-9.series.weld','equipment_frame','value','ряд катетов шва','ряд','4;5;6;8;10;12;14;16','mm','','','',0,'ESKD','ГОСТ 5264-80','',0,'технологический ряд'),
  ('dm8-9-r013','dm8-9.series.plate','equipment_frame','value','ряд толщин опорной плиты','ряд','10;12;16;20;25;30;40','mm','','','',0,'ESKD','ГОСТ 19903-2015','',0,'сверить прокат');

REPLACE INTO rita_design_domain (domain, kind, title, goals, note, words) VALUES
  ('equipment_frame','machine','Опорная рама оборудования','frame_length frame_width profile_height profile_width profile_thickness stress deflection buckling_factor weld_leg anchor_diameter vibration_factor','предварительный расчёт рамы: нагрузки, профиль, жёсткость, устойчивость, сварные швы, анкеры и вибрация; не заменяет полный расчёт','рама,раму,раме,каркас,станин,металлоконструкц,опор,профил,балк,оборудован');

REPLACE INTO rita_design_var (domain, var, kind, title, unit, options, dflt, cue) VALUES
  ('equipment_frame','mass','input','Масса оборудования','kg','','','масс[аеы]* {n}'),
  ('equipment_frame','length','input','Длина оборудования','mm','','','длин[аеы]* {n}'),
  ('equipment_frame','width','input','Ширина оборудования','mm','','','ширин[аеы]* {n}'),
  ('equipment_frame','height','input','Высота опорной рамы','mm','','','высот[аеы]* {n}'),
  ('equipment_frame','support_count','choice','Число опор','','4|6','4','опор[аы]*:4:четыр|6:шест'),
  ('equipment_frame','lateral_load','input','Горизонтальная нагрузка','N','','0','горизонтальн[аяую]* нагрузк[аеу]* {n}'),
  ('equipment_frame','frequency','input','Частота вибрации','Hz','','','частот[аеы]* вибрац[ииией]* {n}'),
  ('equipment_frame','amplitude','input','Амплитуда вибрации','mm','','0','амплитуд[аеы]* вибрац[ииией]* {n}'),
  ('equipment_frame','steel','choice','Материал рамы','','steel','steel','стал[ьи]*'),
  ('equipment_frame','weld_type','choice','Тип сварного шва','','fillet','fillet','углов[ойого]* шов:fillet'),
  ('equipment_frame','anchor_type','choice','Крепление к фундаменту','','anchor','anchor','анкер[аы]*:anchor');

REPLACE INTO rita_design_calc (id, domain, var, n, expr, code, part, snap, why, source, sure) VALUES
  ('dm8-9-001','equipment_frame','g',1,'','dm8-9.gravity','','','Ускорение переводит массу оборудования в силу веса.','СП 16.13330.2017',0),
  ('dm8-9-002','equipment_frame','pi',2,'','dm8-9.pi','','','Число пи используется в гармоническом вибрационном ускорении и геометрии сечения.','геометрия',1),
  ('dm8-9-003','equipment_frame','dynamic_factor',3,'','dm8-9.dynamic','','','Коэффициент учитывает нестационарность работы оборудования.','СП 20.13330.2016',0),
  ('dm8-9-004','equipment_frame','vertical_load',4,'mass*g/1000','','','','Статическая вертикальная сила равна весу оборудования.','СП 16.13330.2017',0),
  ('dm8-9-005','equipment_frame','frame_length',5,'length+200','','','','Монтажный свес по длине обеспечивает опирание оборудования.','ГОСТ 2.109-73',0),
  ('dm8-9-006','equipment_frame','frame_width',6,'width+200','','','','Монтажный свес по ширине обеспечивает крепление.','ГОСТ 2.109-73',0),
  ('dm8-9-007','equipment_frame','span',7,'max(frame_length,frame_width)','','','','Расчётный пролёт берётся по большему габариту рамы.','СП 16.13330.2017',0),
  ('dm8-9-008','equipment_frame','vibration_accel',8,'amplitude/1000*(2*pi*frequency)^2','','','','Гармоническое перемещение задаёт ускорение через амплитуду и частоту.','СП 20.13330.2016',0),
  ('dm8-9-009','equipment_frame','vibration_factor',9,'1+vibration_accel/g','','','','Безразмерный коэффициент вибрации учитывает отношение ускорения к g.','СП 20.13330.2016',0),
  ('dm8-9-010','equipment_frame','total_load',10,'vertical_load*dynamic_factor*vibration_factor','','','','Суммарная вертикальная нагрузка включает динамический и вибрационный множители.','СП 20.13330.2016',0),
  ('dm8-9-011','equipment_frame','support_load',11,'total_load/support_count','','','','При предварительной симметричной схеме нагрузка распределяется между опорами.','СП 20.13330.2016',0),
  ('dm8-9-012','equipment_frame','bending_moment',12,'support_load*span/8*1000','','','','Момент принят для предварительной оценки равномерно нагруженной балки.','СП 16.13330.2017',0),
  ('dm8-9-013','equipment_frame','allowable',13,'','dm8-9.steel.allowable','','','Допускаемое напряжение задаётся материалом и нормой стали.','СП 16.13330.2017',0),
  ('dm8-9-014','equipment_frame','elastic',14,'','dm8-9.steel.elastic','','','Модуль упругости применяется в упругом прогибе.','СП 16.13330.2017',0),
  ('dm8-9-015','equipment_frame','section_modulus_req',15,'bending_moment/allowable','','','','Требуемый момент сопротивления следует из условия прочности.','СП 16.13330.2017',1),
  ('dm8-9-016','equipment_frame','profile_height_raw',16,'(12*section_modulus_req)^(1/3)','','','','Оценочная высота коробчатого профиля связана с требуемым моментом сопротивления.','СП 16.13330.2017; ГОСТ 30245-2003',0),
  ('dm8-9-017','equipment_frame','profile_height',17,'profile_height_raw','','','dm8-9.series.profile','Высота профиля выбирается вверх по сортаменту.','ГОСТ 30245-2003',0),
  ('dm8-9-018','equipment_frame','profile_width',18,'profile_height/2','','','','Ширина профиля принята для предварительной компоновки.','ГОСТ 30245-2003',0),
  ('dm8-9-019','equipment_frame','profile_thickness',19,'0.06*profile_height','','','dm8-9.series.thickness','Толщина стенки выбирается вверх по принятому ряду.','ГОСТ 30245-2003',0),
  ('dm8-9-020','equipment_frame','inertia',20,'(profile_width*profile_height^3-(profile_width-2*profile_thickness)*(profile_height-2*profile_thickness)^3)/12','','','','Момент инерции коробчатого профиля равен разности прямоугольников.','СП 16.13330.2017',1),
  ('dm8-9-021','equipment_frame','section_modulus',21,'2*inertia/profile_height','','','','Момент сопротивления равен моменту инерции на крайнее волокно.','СП 16.13330.2017',1),
  ('dm8-9-022','equipment_frame','stress',22,'bending_moment/section_modulus','','','','Изгибающее напряжение определяется по фактической геометрии профиля.','СП 16.13330.2017',1),
  ('dm8-9-023','equipment_frame','deflection_limit',23,'span/300','','','','Предел эксплуатационного прогиба задан отношением пролёта.','СП 20.13330.2016',0),
  ('dm8-9-024','equipment_frame','deflection',24,'support_load*1000*span^3/(48*elastic*inertia)','','','','Упругий прогиб оценивается по формуле балки PL³/(48EI).','СП 20.13330.2016',1),
  ('dm8-9-025','equipment_frame','buckling_load',25,'3.14159^2*elastic*inertia/(span^2)','','','','Критическая сила Эйлера оценивает устойчивость сжатого элемента.','СП 16.13330.2017',0),
  ('dm8-9-026','equipment_frame','buckling_factor',26,'buckling_load/(support_load*1000)','','','','Коэффициент устойчивости равен отношению критической силы к опорной силе.','СП 16.13330.2017',1),
  ('dm8-9-027','equipment_frame','weld_allowable',27,'','dm8-9.weld.allowable','','','Допускаемое напряжение шва отделено от напряжения основного металла.','СП 16.13330.2017; ГОСТ 5264-80',0),
  ('dm8-9-028','equipment_frame','weld_force',28,'support_load*1000*1.5','','','','Расчётная сила шва включает предварительный коэффициент запаса.','СП 16.13330.2017; ГОСТ 5264-80',0),
  ('dm8-9-029','equipment_frame','weld_length',29,'2*profile_width','','','','Два продольных шва передают усилие по ширине профиля.','ГОСТ 5264-80',0),
  ('dm8-9-030','equipment_frame','weld_leg',30,'sqrt(weld_force/(weld_length*weld_allowable*0.7))','','','dm8-9.series.weld','Катет найден из условия прочности эффективного горла углового шва.','СП 16.13330.2017; ГОСТ 5264-80',0),
  ('dm8-9-031','equipment_frame','anchor_force',31,'support_load*1000*1.5','','','','Расчётная сила анкера включает предварительный коэффициент запаса.','ГОСТ 24379.1-2012',0),
  ('dm8-9-032','equipment_frame','anchor_diameter',32,'sqrt(4*anchor_force/(3.14159*100))','','','dm8-9.series.anchor','Диаметр анкера выбирается по площади круглого сечения.','ГОСТ 24379.1-2012',0),
  ('dm8-9-033','equipment_frame','plate_thickness',33,'anchor_diameter/2','','','dm8-9.series.plate','Толщина опорной плиты выбирается по диаметру анкера.','ГОСТ 24379.1-2012; ГОСТ 19903-2015',0),
  ('dm8-9-034','equipment_frame','friction_resistance',34,'support_load*1000*0.3','','','','Сопротивление сдвигу от трения зависит от опорной реакции.','СП 20.13330.2016',0);

REPLACE INTO rita_design_limit (id, domain, lhs, op, rhs, cond, why, source) VALUES
  ('dm8-9-l001','equipment_frame','mass','>','0','','Масса должна быть положительной для существования нагрузки.','СП 16.13330.2017'),
  ('dm8-9-l002','equipment_frame','length','>','0','','Длина оборудования должна быть положительной для задания пролёта.','ГОСТ 2.109-73'),
  ('dm8-9-l003','equipment_frame','width','>','0','','Ширина оборудования должна быть положительной для задания опор.','ГОСТ 2.109-73'),
  ('dm8-9-l004','equipment_frame','stress','<=','allowable','','Напряжение профиля не должно превышать допускаемое.','СП 16.13330.2017'),
  ('dm8-9-l005','equipment_frame','deflection','<=','deflection_limit','','Прогиб не должен превышать предел жёсткости.','СП 20.13330.2016'),
  ('dm8-9-l006','equipment_frame','buckling_factor','>=','1.5','','Запас устойчивости сжатого элемента должен быть не меньше принятого.','СП 16.13330.2017'),
  ('dm8-9-l007','equipment_frame','weld_leg','>=','4','','Катет углового шва не должен быть меньше технологического минимума.','ГОСТ 5264-80'),
  ('dm8-9-l008','equipment_frame','anchor_diameter','>=','12','','Диаметр фундаментного анкера должен соответствовать минимальному ряду.','ГОСТ 24379.1-2012'),
  ('dm8-9-l009','equipment_frame','friction_resistance','>=','lateral_load','','Трение опор должно воспринимать горизонтальную нагрузку.','СП 20.13330.2016'),
  ('dm8-9-l010','equipment_frame','frequency','>','0','','Частота нужна для определения вибрационного ускорения.','СП 20.13330.2016');

REPLACE INTO rita_design_emit (domain, n, cond, each, line) VALUES
  ('equipment_frame',1,'','','box name=продольная_балка size={frame_length},{profile_width},{profile_height} at=0,0,0'),
  ('equipment_frame',2,'','','box name=поперечная_балка size={profile_width},{frame_width},{profile_height} at=0,0,0'),
  ('equipment_frame',3,'','i=2','box name=продольная_балка_{i+1} size={frame_length},{profile_width},{profile_height} at=0,{(frame_width-profile_width)*i},0'),
  ('equipment_frame',4,'','i=2','box name=поперечная_балка_{i+1} size={profile_width},{frame_width},{profile_height} at={(frame_length-profile_width)*i/2},0,0'),
  ('equipment_frame',5,'','i=4','box name=опорная_плита_{i+1} size=150,150,{plate_thickness} at={(i-2*floor(i/2))*(frame_length-150)},{floor(i/2)*(frame_width-150)},-{plate_thickness}'),
  ('equipment_frame',6,'','i=4','cylinder name=анкер_{i+1} d={anchor_diameter} h={plate_thickness+120} at={(i-2*floor(i/2))*(frame_length-150)+75},{floor(i/2)*(frame_width-150)+75},-{plate_thickness+120}'),
  ('equipment_frame',7,'','','box name=оборудование size={length},{width},100 at=100,100,{profile_height}');

REPLACE INTO rita_design_probe (domain, n, given, expect, tol, why) VALUES
  ('equipment_frame',1,'{"mass":1200,"length":1800,"width":1000,"height":800,"support_count":"4","lateral_load":1000,"frequency":3,"amplitude":0.8,"steel":"steel","weld_type":"fillet","anchor_type":"anchor"}','{"frame_length":2000,"frame_width":1200,"profile_height":100,"profile_width":50,"profile_thickness":6,"vibration_factor":1.0088,"stress":23.969,"deflection":1.598,"buckling_factor":257.8,"weld_leg":4,"anchor_diameter":12,"plate_thickness":10}',0.03,'Ручная проба: вибрационное ускорение добавлено к статической нагрузке до подбора сечения; размеры выпуска совпадают с расчётными.'),
  ('equipment_frame',2,'{"mass":3000,"length":2400,"width":1400,"height":900,"support_count":"6","lateral_load":1800,"frequency":5,"amplitude":0.5,"steel":"steel","weld_type":"fillet","anchor_type":"anchor"}','{"frame_length":2600,"frame_width":1600,"profile_height":100,"profile_width":50,"profile_thickness":6,"vibration_factor":1.0503,"stress":54.1803,"deflection":6.1043,"buckling_factor":87.5778,"weld_leg":4,"anchor_diameter":12,"plate_thickness":10}',0.03,'Ручная проба: шесть опор распределяют вибрационную нагрузку; проверены изгиб, жёсткость, устойчивость, шов, анкеры и соответствие RCL.');

REPLACE INTO rita_design_norm (domain, n, standard, covers, kind, state, note, sure) VALUES
  ('equipment_frame',1,'СП 16.13330.2017','расчёт стальных элементов, прочность и устойчивость','calc','partly','введены изгиб и оценка Эйлера; местная устойчивость, усталость и сочетания открыты',0),
  ('equipment_frame',2,'СП 20.13330.2016','нагрузки, воздействия и предельные состояния','calc','partly','введены вертикальная, горизонтальная и упрощённая гармоническая нагрузки; спектр требует расчёта',0),
  ('equipment_frame',3,'ГОСТ 30245-2003','замкнутые сварные профили','geometry','partly','ряд высот и толщин связан с расчётной геометрией; сортамент требует сверки',0),
  ('equipment_frame',4,'ГОСТ 5264-80','ручная дуговая сварка, угловые швы','geometry','partly','катет и расчётная длина заведены; технология и контроль не проверяются',0),
  ('equipment_frame',5,'ГОСТ 24379.1-2012','фундаментные болты и анкеры','geometry','partly','диаметр и сила анкера заведены; бетон, заделка, вырыв и срез открыты',0),
  ('equipment_frame',6,'ГОСТ 19903-2015','листовой прокат для опорных плит','geometry','partly','толщина плиты округляется по проектному ряду',0),
  ('equipment_frame',7,'ГОСТ 2.109-73','чертежи общего вида и размеры конструкции','document','open','рабочие чертежи и спецификация автоматически не выпускаются',1),
  ('equipment_frame',8,'ГОСТ 2.312-72','условные изображения сварных соединений','document','open','условные обозначения швов на чертеже не выпускаются',1),
  ('equipment_frame',9,'ГОСТ 12.2.003-91','безопасность производственного оборудования','safety','open','ограждения, подъём, обслуживание и оценка риска не проверяются',1);
