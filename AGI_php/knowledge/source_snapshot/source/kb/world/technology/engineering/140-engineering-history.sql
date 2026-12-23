-- Инженерное дело: история цифрового проектирования, аддитивного производства и системного подхода.
-- Метка строк — source = 'world:engineering/140'. Источники указаны у каждого шага.

DELETE FROM rita_history WHERE source LIKE 'world:engineering/140%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.engineering', 14, 2002, '2002', 'В 2002 году в Университете Бата начали проект RepRap, направленный на создание доступного самовоспроизводящегося трёхмерного принтера.', 'obj:model_3d', 'world:engineering/140 — University of Bath, история проекта RepRap'),
  ('dom:technology.engineering', 15, 2006, '2006', 'В 2006 году в Корнеллском университете запустили проект Fab@Home, опубликовавший открытые конструкции и программное обеспечение для аддитивного изготовления.', 'obj:engineering', 'world:engineering/140 — Cornell University, история проекта Fab@Home'),
  ('dom:technology.engineering', 16, 2009, '2009', 'В 2009 году ASTM International создала комитет F42 для разработки стандартов аддитивного производства.', 'obj:engineering', 'world:engineering/140 — ASTM International, комитет F42 Additive Manufacturing'),
  ('dom:technology.engineering', 17, 2011, '2011', 'В 2011 году на промышленной ярмарке в Ганновере представили концепцию «Индустрия 4.0», связанную с цифровизацией производства и соединением технических систем.', 'obj:engineering', 'world:engineering/140 — Plattform Industrie 4.0, история инициативы'),
  ('dom:technology.engineering', 18, 2013, '2013', 'В 2013 году специалисты НАСА испытали камеру ракетного двигателя с инжектором, изготовленным методом аддитивного производства.', 'obj:test', 'world:engineering/140 — NASA, статья о применении трёхмерной печати для ракетного двигателя'),
  ('dom:technology.engineering', 19, 2015, '2015', 'В 2015 году Международная организация по стандартизации опубликовала ISO 9001:2015, закрепивший требования к системе менеджмента качества организаций.', 'obj:engineering', 'world:engineering/140 — ISO, стандарт ISO 9001:2015'),
  ('dom:technology.engineering', 20, 2019, '2019', 'В 2019 году ISO и ASTM International опубликовали ISO/ASTM 52900 с основными терминами и понятиями аддитивного производства.', 'obj:engineering', 'world:engineering/140 — ISO/ASTM 52900:2019, Additive manufacturing — General principles'),
  ('dom:technology.engineering', 21, 2021, '2021', 'В 2021 году ISO опубликовала ISO 23247 — рамочную модель цифрового двойника для производства.', 'obj:engineering', 'world:engineering/140 — ISO 23247-1:2021, Automation systems and integration — Digital twin framework for manufacturing');
