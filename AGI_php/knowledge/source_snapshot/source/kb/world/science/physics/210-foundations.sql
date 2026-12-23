-- Физика: недостающие базовые понятия термодинамики, электричества, волн и квантов.
-- Метка строк: world:physics/210. Написано руководителем по поручению владельца (D-372r); определения — школьный и вузовский курс.

DELETE FROM rita_concept WHERE source = 'world:physics/210';
DELETE FROM rita_relation WHERE source = 'world:physics/210';
DELETE FROM rita_essence WHERE source = 'world:physics/210';
DELETE FROM rita_domain_member WHERE source = 'world:physics/210';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:entropy', 'object', 'энтропия', '', '', 'f', 'kb', 'world:physics/210', 'kb', NULL),
  ('obj:enthalpy', 'object', 'энтальпия', '', '', 'f', 'kb', 'world:physics/210', 'kb', NULL),
  ('obj:heat_transfer_amount', 'object', 'теплота', '', '', 'f', 'kb', 'world:physics/210', 'kb', NULL),
  ('obj:heat_capacity', 'object', 'теплоёмкость', '', '', 'f', 'kb', 'world:physics/210', 'kb', NULL),
  ('obj:internal_energy', 'object', 'энергия', 'внутренний', '', 'f', 'kb', 'world:physics/210', 'kb', NULL),
  ('obj:electric_field', 'object', 'поле', 'электрический', '', 'n', 'kb', 'world:physics/210', 'kb', NULL),
  ('obj:dielectric', 'object', 'диэлектрик', '', '', 'm', 'kb', 'world:physics/210', 'kb', NULL),
  ('obj:diffraction', 'object', 'дифракция', '', '', 'f', 'kb', 'world:physics/210', 'kb', NULL),
  ('obj:interference', 'object', 'интерференция', '', '', 'f', 'kb', 'world:physics/210', 'kb', NULL),
  ('obj:thermonuclear_fusion', 'object', 'синтез', 'термоядерный', '', 'm', 'kb', 'world:physics/210', 'kb', NULL),
  ('obj:relativity_theory', 'object', 'относительность', '', '', 'f', 'kb', 'world:physics/210', 'kb', NULL),
  ('obj:quantum', 'object', 'квант', '', '', 'm', 'kb', 'world:physics/210', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:entropy', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:physics/210', 'kb'),
  ('obj:enthalpy', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:physics/210', 'kb'),
  ('obj:heat_transfer_amount', 'is_a', 'obj:energy', NULL, 1, 'kb', 'world:physics/210', 'kb'),
  ('obj:heat_capacity', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:physics/210', 'kb'),
  ('obj:internal_energy', 'is_a', 'obj:energy', NULL, 1, 'kb', 'world:physics/210', 'kb'),
  ('obj:electric_field', 'is_a', 'obj:field', NULL, 1, 'kb', 'world:physics/210', 'kb'),
  ('obj:dielectric', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:physics/210', 'kb'),
  ('obj:diffraction', 'is_a', 'obj:physical_phenomenon', NULL, 1, 'kb', 'world:physics/210', 'kb'),
  ('obj:interference', 'is_a', 'obj:physical_phenomenon', NULL, 1, 'kb', 'world:physics/210', 'kb'),
  ('obj:thermonuclear_fusion', 'is_a', 'obj:nuclear_reaction', NULL, 1, 'kb', 'world:physics/210', 'kb'),
  ('obj:relativity_theory', 'is_a', 'obj:theory', NULL, 1, 'kb', 'world:physics/210', 'kb'),
  ('obj:quantum', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:physics/210', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:entropy', 1, 'essential', 'is_a', 'obj:physical_quantity', 'энтропия — мера беспорядка системы, показывающая, какая часть энергии недоступна для работы', 'world:physics/210'),
  ('obj:entropy', 2, 'fact', 'fact', '', 'В замкнутой системе энтропия не убывает.', 'world:physics/210'),
  ('obj:enthalpy', 1, 'essential', 'is_a', 'obj:physical_quantity', 'энтальпия — величина, равная внутренней энергии системы плюс произведение давления на объём', 'world:physics/210'),
  ('obj:enthalpy', 2, 'fact', 'fact', '', 'Изменение энтальпии равно теплоте реакции при постоянном давлении.', 'world:physics/210'),
  ('obj:heat_transfer_amount', 1, 'essential', 'is_a', 'obj:energy', 'теплота — энергия, которую тело получает или отдаёт при теплообмене без совершения работы', 'world:physics/210'),
  ('obj:heat_transfer_amount', 2, 'fact', 'fact', '', 'Теплота измеряется в джоулях.', 'world:physics/210'),
  ('obj:heat_capacity', 1, 'essential', 'is_a', 'obj:physical_quantity', 'теплоёмкость — количество теплоты, нужное для нагрева тела на один кельвин', 'world:physics/210'),
  ('obj:heat_capacity', 2, 'fact', 'fact', '', 'Удельная теплоёмкость воды около 4200 Дж/(кг·К).', 'world:physics/210'),
  ('obj:internal_energy', 1, 'essential', 'is_a', 'obj:energy', 'внутренняя энергия — сумма кинетической энергии движения частиц тела и потенциальной энергии их взаимодействия', 'world:physics/210'),
  ('obj:internal_energy', 2, 'fact', 'fact', '', 'Внутреннюю энергию меняют работа и теплообмен.', 'world:physics/210'),
  ('obj:electric_field', 1, 'essential', 'is_a', 'obj:field', 'электрическое поле — поле, через которое заряды действуют друг на друга', 'world:physics/210'),
  ('obj:electric_field', 2, 'fact', 'fact', '', 'Напряжённость поля равна силе, действующей на единичный заряд.', 'world:physics/210'),
  ('obj:dielectric', 1, 'essential', 'is_a', 'obj:material', 'диэлектрик — вещество, которое плохо проводит электрический ток', 'world:physics/210'),
  ('obj:dielectric', 2, 'fact', 'fact', '', 'Стекло, резина и фарфор — диэлектрики.', 'world:physics/210'),
  ('obj:diffraction', 1, 'essential', 'is_a', 'obj:physical_phenomenon', 'дифракция — огибание волнами препятствий, сравнимых с длиной волны', 'world:physics/210'),
  ('obj:diffraction', 2, 'fact', 'fact', '', 'Из-за дифракции звук слышен за углом.', 'world:physics/210'),
  ('obj:interference', 1, 'essential', 'is_a', 'obj:physical_phenomenon', 'интерференция — сложение волн, при котором они усиливают или ослабляют друг друга', 'world:physics/210'),
  ('obj:interference', 2, 'fact', 'fact', '', 'Радужная плёнка мыльного пузыря возникает из-за интерференции света.', 'world:physics/210'),
  ('obj:thermonuclear_fusion', 1, 'essential', 'is_a', 'obj:nuclear_reaction', 'термоядерный синтез — слияние лёгких ядер в более тяжёлое с выделением энергии', 'world:physics/210'),
  ('obj:thermonuclear_fusion', 2, 'fact', 'fact', '', 'Термоядерный синтез питает Солнце.', 'world:physics/210'),
  ('obj:relativity_theory', 1, 'essential', 'is_a', 'obj:theory', 'относительность — теория Эйнштейна о связи пространства, времени и движения', 'world:physics/210'),
  ('obj:relativity_theory', 2, 'fact', 'fact', '', 'Скорость света одинакова для всех наблюдателей.', 'world:physics/210'),
  ('obj:quantum', 1, 'essential', 'is_a', 'obj:physical_quantity', 'квант — наименьшая неделимая порция физической величины, например энергии света', 'world:physics/210'),
  ('obj:quantum', 2, 'fact', 'fact', '', 'Энергия кванта света равна постоянной Планка, умноженной на частоту.', 'world:physics/210');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.physics', 'obj:entropy', 'world:physics/210'),
  ('dom:science.physics', 'obj:enthalpy', 'world:physics/210'),
  ('dom:science.physics', 'obj:heat_transfer_amount', 'world:physics/210'),
  ('dom:science.physics', 'obj:heat_capacity', 'world:physics/210'),
  ('dom:science.physics', 'obj:internal_energy', 'world:physics/210'),
  ('dom:science.physics', 'obj:electric_field', 'world:physics/210'),
  ('dom:science.physics', 'obj:dielectric', 'world:physics/210'),
  ('dom:science.physics', 'obj:diffraction', 'world:physics/210'),
  ('dom:science.physics', 'obj:interference', 'world:physics/210'),
  ('dom:science.physics', 'obj:thermonuclear_fusion', 'world:physics/210'),
  ('dom:science.physics', 'obj:relativity_theory', 'world:physics/210'),
  ('dom:science.physics', 'obj:quantum', 'world:physics/210');
