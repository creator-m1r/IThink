-- Рама и металлоконструкция под оборудование, задание dm8-7.
-- Предварительный расчёт: сочетания воздействий, устойчивость, швы и анкеры требуют
-- проверки по рабочей документации и фактическим сортаментам.
REPLACE INTO rita_draw_rule (id, code, topic, kind, subject, param, value, unit, cond, action, proc, step, system, standard, clause, sure, note) VALUES
  ('dm8-7-r001','dm8-7.gravity','equipment_frame','value','ускорение свободного падения','ускорение','9.81','m/s2','','','',0,'BOTH','СП 16.13330.2017','',0,'для предварительной оценки веса'),
  ('dm8-7-r002','dm8-7.dynamic','equipment_frame','value','коэффициент динамичности','коэффициент','1.30','ratio','','','',0,'BOTH','СП 16.13330.2017','',0,'допущение без спектра вибрации'),
  ('dm8-7-r003','dm8-7.steel.allowable','equipment_frame','value','допускаемое напряжение стали','напряжение','160','MPa','','','',0,'ESKD','СП 16.13330.2017','',0,'проверить по марке и температуре'),
  ('dm8-7-r004','dm8-7.steel.elastic','equipment_frame','value','модуль упругости стали','модуль','200000','MPa','','','',0,'BOTH','СП 16.13330.2017','',0,'типовое значение'),
  ('dm8-7-r005','dm8-7.weld.allowable','equipment_frame','value','допускаемое напряжение шва','напряжение','90','MPa','','','',0,'ESKD','СП 16.13330.2017; ГОСТ 5264-80','',0,'для предварительной оценки углового шва'),
  ('dm8-7-r006','dm8-7.anchor.allowable','equipment_frame','value','допускаемое напряжение анкера','напряжение','100','MPa','','','',0,'ESKD','ГОСТ 24379.1-2012','',0,'без проверки бетона и вырыва'),
  ('dm8-7-r007','dm8-7.anchor.friction','equipment_frame','value','коэффициент трения плиты','коэффициент','0.30','ratio','','','',0,'BOTH','СП 20.13330.2016','',0,'зависит от контакта'),
  ('dm8-7-r008','dm8-7.series.profile','equipment_frame','value','ряд высоты профиля','ряд','100;120;140;160;180;200;220;250;280;315;355;400','mm','','','',0,'ESKD','ГОСТ 30245-2003','',0,'сверить с сортаментом'),
  ('dm8-7-r009','dm8-7.series.thickness','equipment_frame','value','ряд толщины стенки профиля','ряд','6;8;10;12;14;16;20','mm','','','',0,'ESKD','ГОСТ 30245-2003','',0,'сверить с выбранным профилем'),
  ('dm8-7-r010','dm8-7.series.anchor','equipment_frame','value','ряд диаметров анкера','ряд','12;16;20;24;30;36;42','mm','','','',0,'ESKD','ГОСТ 24379.1-2012','',0,'заделка отдельно не проверяется'),
  ('dm8-7-r011','dm8-7.series.weld','equipment_frame','value','ряд катетов шва','ряд','4;5;6;8;10;12;14;16','mm','','','',0,'ESKD','ГОСТ 5264-80','',0,'технологический ряд'),
  ('dm8-7-r012','dm8-7.series.plate','equipment_frame','value','ряд толщин опорной плиты','ряд','10;12;16;20;25;30;40','mm','','','',0,'ESKD','ГОСТ 19903-2015','',0,'сверить прокат');

REPLACE INTO rita_design_domain (domain, kind, title, goals, note, words) VALUES
  ('equipment_frame','machine','Рама и металлоконструкция оборудования','frame_length frame_width profile_height profile_width profile_thickness stress deflection buckling_factor weld_leg anchor_diameter','предварительный проект рамы: масса, опоры, профиль, нагрузки, жёсткость, устойчивость, сварные швы и анкеровка; не заменяет полный расчёт','рама,раму,раме,каркас,станин,металлоконструкц,опор,профил,балк,оборудован');

REPLACE INTO rita_design_var (domain, var, kind, title, unit, options, dflt, cue) VALUES
  ('equipment_frame','mass','input','Масса оборудования','kg','','','масс[аеы]* {n}'),
  ('equipment_frame','length','input','Длина оборудования','mm','','','длин[аеы]* {n}'),
  ('equipment_frame','width','input','Ширина оборудования','mm','','','ширин[аеы]* {n}'),
  ('equipment_frame','height','input','Высота опорной рамы','mm','','','высот[аеы]* {n}'),
  ('equipment_frame','support_count','choice','Число опор','','4|6','4','опор[аы]*:4:четыр|6:шест'),
  ('equipment_frame','lateral_load','input','Горизонтальная нагрузка','N','', '0','горизонтальн[аяую]* нагрузк[аеу]* {n}'),
  ('equipment_frame','steel','choice','Материал рамы','','steel','steel','стал[ьи]*'),
  ('equipment_frame','weld_type','choice','Тип сварного шва','','fillet','fillet','углов[ойого]* шов:fillet'),
  ('equipment_frame','anchor_type','choice','Крепление к фундаменту','','anchor','anchor','анкер[аы]*:anchor');

REPLACE INTO rita_design_calc (id, domain, var, n, expr, code, part, snap, cond, why, source, sure) VALUES
  ('dm8-7-001','equipment_frame','g',1,'','dm8-7.gravity','','','','Вес переводится из массы в силу через ускорение свободного падения.','СП 16.13330.2017',0),
  ('dm8-7-002','equipment_frame','dynamic_factor',2,'','dm8-7.dynamic','','','','Динамический коэффициент учитывает нестационарную работу оборудования.','СП 16.13330.2017',0),
  ('dm8-7-003','equipment_frame','vertical_load',3,'mass*g*dynamic_factor/1000','','','','','Расчётная вертикальная сила равна весу с динамическим воздействием.','СП 16.13330.2017',0),
  ('dm8-7-004','equipment_frame','support_load',4,'vertical_load/support_count','','','','','При симметричной схеме вертикальная сила распределяется между опорами.','СП 20.13330.2016',0),
  ('dm8-7-005','equipment_frame','frame_length',5,'length+200','','','','','Монтажный свес по длине обеспечивает установку оборудования на раму.','ГОСТ 2.109-73',0),
  ('dm8-7-006','equipment_frame','frame_width',6,'width+200','','','','','Монтажный свес по ширине обеспечивает опирание и крепление.','ГОСТ 2.109-73',0),
  ('dm8-7-007','equipment_frame','span',7,'max(frame_length,frame_width)','','','','','Расчётный пролёт берётся по большему габариту рамы.','СП 16.13330.2017',0),
  ('dm8-7-008','equipment_frame','bending_moment',8,'support_load*span/8*1000','','','','','Максимальный момент принят для равномерно нагруженной шарнирной балки.','СП 16.13330.2017',0),
  ('dm8-7-009','equipment_frame','allowable',9,'','dm8-7.steel.allowable','','','','Допускаемое напряжение задаётся материалом и нормой расчёта стали.','СП 16.13330.2017',0),
  ('dm8-7-010','equipment_frame','elastic',10,'','dm8-7.steel.elastic','','','','Модуль упругости применяется в расчёте упругого прогиба.','СП 16.13330.2017',0),
  ('dm8-7-011','equipment_frame','section_modulus_req',11,'bending_moment/allowable','','','','','Требуемый момент сопротивления следует из условия прочности при изгибе.','СП 16.13330.2017',1),
  ('dm8-7-012','equipment_frame','profile_height_raw',12,'(12*section_modulus_req)^(1/3)','','','','','Высота коробчатого профиля оценена по требуемому моменту сопротивления.','СП 16.13330.2017; ГОСТ 30245-2003',0),
  ('dm8-7-013','equipment_frame','profile_height',13,'profile_height_raw','','','dm8-7.series.profile','','Высота профиля округляется вверх по сортаменту замкнутых профилей.','ГОСТ 30245-2003',0),
  ('dm8-7-014','equipment_frame','profile_width',14,'profile_height/2','','','','','Ширина профиля принята половиной высоты для предварительной компоновки.','ГОСТ 30245-2003',0),
  ('dm8-7-015','equipment_frame','profile_thickness',15,'0.06*profile_height','','','dm8-7.series.thickness','','Толщина стенки округляется вверх по принятому ряду.','ГОСТ 30245-2003',0),
  ('dm8-7-016','equipment_frame','inertia',16,'(profile_width*profile_height^3-(profile_width-2*profile_thickness)*(profile_height-2*profile_thickness)^3)/12','','','','','Момент инерции коробчатого профиля равен разности наружного и внутреннего прямоугольников.','СП 16.13330.2017',1),
  ('dm8-7-017','equipment_frame','section_modulus',17,'2*inertia/profile_height','','','','','Момент сопротивления равен моменту инерции на расстояние до крайнего волокна.','СП 16.13330.2017',1),
  ('dm8-7-018','equipment_frame','stress',18,'bending_moment/section_modulus','','','','','Изгибающее напряжение определяется по фактическому сечению профиля.','СП 16.13330.2017',1),
  ('dm8-7-019','equipment_frame','deflection_limit',19,'span/300','','','','','Предельный прогиб принят как пролёт, делённый на нормативное отношение.','СП 20.13330.2016',0),
  ('dm8-7-020','equipment_frame','deflection',20,'support_load*1000*span^3/(48*elastic*inertia)','','','','','Упругий прогиб оценивается по формуле балки PL³/(48EI).','СП 20.13330.2016',1),
  ('dm8-7-021','equipment_frame','buckling_load',21,'3.14159^2*elastic*inertia/(span^2)','','','','','Критическая сила Эйлера оценивает потерю устойчивости сжатого элемента.','СП 16.13330.2017',0),
  ('dm8-7-022','equipment_frame','buckling_factor',22,'buckling_load/(support_load*1000)','','','','','Коэффициент устойчивости равен отношению критической силы к расчётной силе опоры.','СП 16.13330.2017',1),
  ('dm8-7-023','equipment_frame','weld_allowable',23,'','dm8-7.weld.allowable','','','','Допускаемое напряжение углового шва задаётся отдельно от металла рамы.','СП 16.13330.2017; ГОСТ 5264-80',0),
  ('dm8-7-024','equipment_frame','weld_force',24,'support_load*1000*1.5','','','','','Сила в шве учитывает запас соединения.','СП 16.13330.2017; ГОСТ 5264-80',0),
  ('dm8-7-025','equipment_frame','weld_length',25,'2*profile_width','','','','','Два продольных шва передают усилие по ширине профиля.','ГОСТ 5264-80',0),
  ('dm8-7-026','equipment_frame','weld_leg',26,'sqrt(weld_force/(weld_length*weld_allowable*0.7))','','','dm8-7.series.weld','','Катет найден из условия прочности эффективного горла углового шва.','СП 16.13330.2017; ГОСТ 5264-80',0),
  ('dm8-7-027','equipment_frame','anchor_force',27,'support_load*1000*1.5','','','','','Расчётная сила анкера принимается с коэффициентом запаса.','ГОСТ 24379.1-2012',0),
  ('dm8-7-028','equipment_frame','anchor_diameter',28,'sqrt(4*anchor_force/(3.14159*100))','','','dm8-7.series.anchor','','Диаметр анкера найден по площади круглого сечения на растяжение.','ГОСТ 24379.1-2012',0),
  ('dm8-7-029','equipment_frame','plate_thickness',29,'anchor_diameter/2','','','dm8-7.series.plate','','Толщина опорной плиты округляется вверх для передачи усилия анкера.','ГОСТ 24379.1-2012; ГОСТ 19903-2015',0),
  ('dm8-7-030','equipment_frame','friction_resistance',30,'support_load*1000*0.3','','','','','Сопротивление сдвигу от трения пропорционально силе прижатия и коэффициенту трения.','СП 20.13330.2016',0);

REPLACE INTO rita_design_limit (id, domain, lhs, op, rhs, cond, why, source) VALUES
  ('dm8-7-l001','equipment_frame','mass','>','0','','Масса должна быть положительной для существования расчётной нагрузки.','СП 16.13330.2017'),
  ('dm8-7-l002','equipment_frame','length','>','0','','Длина оборудования должна быть положительной для задания пролёта.','ГОСТ 2.109-73'),
  ('dm8-7-l003','equipment_frame','width','>','0','','Ширина оборудования должна быть положительной для задания опор.','ГОСТ 2.109-73'),
  ('dm8-7-l004','equipment_frame','stress','<=','allowable','','Напряжение профиля не должно превышать допускаемое.','СП 16.13330.2017'),
  ('dm8-7-l005','equipment_frame','deflection','<=','deflection_limit','','Прогиб не должен превышать эксплуатационный предел жёсткости.','СП 20.13330.2016'),
  ('dm8-7-l006','equipment_frame','buckling_factor','>=','1.5','','Запас устойчивости сжатого элемента должен быть не меньше принятого.','СП 16.13330.2017'),
  ('dm8-7-l007','equipment_frame','weld_leg','>=','4','','Катет углового шва не должен быть меньше технологического минимума.','ГОСТ 5264-80'),
  ('dm8-7-l008','equipment_frame','anchor_diameter','>=','12','','Диаметр фундаментного анкера должен соответствовать минимальному ряду.','ГОСТ 24379.1-2012'),
  ('dm8-7-l009','equipment_frame','friction_resistance','>=','lateral_load','','Трение опор должно воспринимать заданную горизонтальную нагрузку.','СП 20.13330.2016');

REPLACE INTO rita_design_emit (domain, n, cond, each, line) VALUES
  ('equipment_frame',1,'','','box name=продольная_балка size={frame_length},{profile_width},{profile_height} at=0,0,0'),
  ('equipment_frame',2,'','','box name=поперечная_балка size={profile_width},{frame_width},{profile_height} at=0,0,0'),
  ('equipment_frame',3,'','i=2','box name=продольная_балка_{i+1} size={frame_length},{profile_width},{profile_height} at=0,{(frame_width-profile_width)*i},0'),
  ('equipment_frame',4,'','i=2','box name=поперечная_балка_{i+1} size={profile_width},{frame_width},{profile_height} at={(frame_length-profile_width)*i/2},0,0'),
  ('equipment_frame',5,'','i=4','box name=опорная_плита_{i+1} size=150,150,{plate_thickness} at={(i-2*floor(i/2))*(frame_length-150)},{floor(i/2)*(frame_width-150)},-{plate_thickness}'),
  ('equipment_frame',6,'','i=4','cylinder name=анкер_{i+1} d={anchor_diameter} h={plate_thickness+120} at={(i-2*floor(i/2))*(frame_length-150)+75},{floor(i/2)*(frame_width-150)+75},-{plate_thickness+120}'),
  ('equipment_frame',7,'','','box name=оборудование size={length},{width},100 at=100,100,{profile_height}');

REPLACE INTO rita_design_probe (domain, n, given, expect, tol, why) VALUES
  ('equipment_frame',1,'{"mass":1200,"length":1800,"width":1000,"height":800,"support_count":"4","lateral_load":1000,"steel":"steel","weld_type":"fillet","anchor_type":"anchor"}','{"vertical_load":15.296,"profile_height":100,"profile_width":50,"profile_thickness":6,"stress":23.8086,"deflection":1.58724,"buckling_factor":259.0863,"weld_leg":4,"anchor_diameter":12,"plate_thickness":10}',0.03,'Ручной расчёт: 1200×9,81×1,3=15,296 кН; габарит рамы 2000×1200; профиль выбран по моменту; прогиб и устойчивость проверены; четыре опоры, два шва и четыре анкера.'),
  ('equipment_frame',2,'{"mass":3000,"length":2400,"width":1400,"height":900,"support_count":"6","lateral_load":1800,"steel":"steel","weld_type":"fillet","anchor_type":"anchor"}','{"vertical_load":38.259,"profile_height":100,"profile_width":50,"profile_thickness":6,"stress":51.5854,"deflection":5.81195,"buckling_factor":91.9833,"weld_leg":4,"anchor_diameter":12,"plate_thickness":10}',0.03,'Ручной расчёт: 3000×9,81×1,3=38,259 кН; габарит рамы 2600×1600; нагрузка распределена на шесть опор; трение 1,913 кН превышает горизонтальную нагрузку 1,8 кН; проверены изгиб, жёсткость, устойчивость, шов и анкеровка.');

REPLACE INTO rita_design_norm (domain, n, standard, covers, kind, state, note, sure) VALUES
  ('equipment_frame',1,'СП 16.13330.2017','расчёт стальных элементов, прочность и устойчивость','calc','partly','введены изгиб, прогиб и оценка Эйлера; местная устойчивость, усталость и сочетания открыты',0),
  ('equipment_frame',2,'СП 20.13330.2016','нагрузки, воздействия и предельные состояния','calc','partly','введены вертикальная и горизонтальная нагрузки; спектр вибрации и сочетания открыты',0),
  ('equipment_frame',3,'ГОСТ 30245-2003','замкнутые сварные профили','geometry','partly','проектный ряд высот и толщин используется для геометрии; сортамент требует сверки',0),
  ('equipment_frame',4,'ГОСТ 5264-80','ручная дуговая сварка, угловые швы','geometry','partly','катет и расчётная длина шва заведены; технология и контроль не проверяются',0),
  ('equipment_frame',5,'ГОСТ 24379.1-2012','фундаментные болты и анкеры','geometry','partly','диаметр и сила анкера заведены; бетон, заделка, вырыв и срез открыты',0),
  ('equipment_frame',6,'ГОСТ 19903-2015','листовой прокат для опорных плит','geometry','partly','толщина плиты округляется по проектному ряду',0),
  ('equipment_frame',7,'ГОСТ 2.109-73','чертежи общего вида и размеры конструкции','document','open','рабочие чертежи и спецификация автоматически не выпускаются',1),
  ('equipment_frame',8,'ГОСТ 2.312-72','условные изображения сварных соединений','document','open','условные обозначения швов на чертеже не выпускаются',1),
  ('equipment_frame',9,'ГОСТ 12.2.003-91','безопасность производственного оборудования','safety','open','ограждения, подъём, обслуживание и оценка риска не проверяются',1);

-- Отчёт: 30 расчётов охватывают массу, опоры, габариты, профиль, прочность,
-- жёсткость, устойчивость, сварные швы, плиты, анкеры и сдвиг от горизонтальной нагрузки.
