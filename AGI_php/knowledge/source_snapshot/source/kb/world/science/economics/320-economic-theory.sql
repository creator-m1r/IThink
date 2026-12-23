-- Экономика: новые понятия экономической теории, задача lw-economics-13.
-- Метка строк — source = 'world:economics/320'.

DELETE FROM rita_concept WHERE source = 'world:economics/320';
DELETE FROM rita_relation WHERE source = 'world:economics/320';
DELETE FROM rita_essence WHERE source = 'world:economics/320';
DELETE FROM rita_domain_member WHERE source = 'world:economics/320';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:economic_development', 'object', 'развитие', 'экономический', '', 'n', 'kb', 'world:economics/320', 'kb', NULL),
  ('obj:poverty_line', 'object', 'линия', 'бедность', '', 'f', 'kb', 'world:economics/320', 'kb', NULL),
  ('obj:lorenz_curve', 'object', 'кривая', 'лоренц', '', 'f', 'kb', 'world:economics/320', 'kb', NULL),
  ('obj:game_theory', 'object', 'теория', 'игровой', '', 'f', 'kb', 'world:economics/320', 'kb', NULL),
  ('obj:nash_equilibrium', 'object', 'равновесие', 'нешевский', '', 'n', 'kb', 'world:economics/320', 'kb', NULL),
  ('obj:social_welfare', 'object', 'благосостояние', 'общественный', '', 'n', 'kb', 'world:economics/320', 'kb', NULL),
  ('obj:cost_benefit_analysis', 'object', 'анализ', 'затратно-выгодный', '', 'm', 'kb', 'world:economics/320', 'kb', NULL),
  ('obj:economic_institution', 'object', 'институт', 'экономический', '', 'm', 'kb', 'world:economics/320', 'kb', NULL),
  ('obj:economic_innovation', 'object', 'инновация', 'экономический', '', 'f', 'kb', 'world:economics/320', 'kb', NULL),
  ('obj:technological_progress', 'object', 'прогресс', 'технологический', '', 'm', 'kb', 'world:economics/320', 'kb', NULL),
  ('obj:labor_supply', 'object', 'предложение', 'трудовой', '', 'n', 'kb', 'world:economics/320', 'kb', NULL),
  ('obj:labor_demand', 'object', 'спрос', 'трудовой', '', 'm', 'kb', 'world:economics/320', 'kb', NULL),
  ('obj:economic_shock', 'object', 'шок', 'экономический', '', 'm', 'kb', 'world:economics/320', 'kb', NULL),
  ('obj:social_cost', 'object', 'издержка', 'общественный', '', 'f', 'kb', 'world:economics/320', 'kb', NULL),
  ('obj:social_benefit', 'object', 'выгода', 'общественный', '', 'f', 'kb', 'world:economics/320', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:economic_development', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:economics/320', 'kb'),
  ('obj:poverty_line', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/320', 'kb'),
  ('obj:lorenz_curve', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/320', 'kb'),
  ('obj:game_theory', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/320', 'kb'),
  ('obj:nash_equilibrium', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/320', 'kb'),
  ('obj:social_welfare', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/320', 'kb'),
  ('obj:cost_benefit_analysis', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:economics/320', 'kb'),
  ('obj:economic_institution', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/320', 'kb'),
  ('obj:economic_innovation', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:economics/320', 'kb'),
  ('obj:technological_progress', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:economics/320', 'kb'),
  ('obj:labor_supply', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/320', 'kb'),
  ('obj:labor_demand', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/320', 'kb'),
  ('obj:economic_shock', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/320', 'kb'),
  ('obj:social_cost', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/320', 'kb'),
  ('obj:social_benefit', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/320', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:economic_development', 1, 'essential', 'is_a', 'obj:activity', 'Экономическое развитие — процесс долгосрочного повышения производственных возможностей и уровня жизни общества.', 'world:economics/320'),
  ('obj:poverty_line', 1, 'essential', 'is_a', 'obj:quantity', 'Бедность линия — установленный уровень дохода или потребления, ниже которого человека относят к бедным.', 'world:economics/320'),
  ('obj:lorenz_curve', 1, 'essential', 'is_a', 'obj:quantity', 'Лоренц кривая — график, показывающий накопленную долю дохода, приходящуюся на накопленную долю населения.', 'world:economics/320'),
  ('obj:game_theory', 1, 'essential', 'is_a', 'obj:notion', 'Игровая теория — раздел экономики, изучающий решения участников, зависящие от действий друг друга.', 'world:economics/320'),
  ('obj:nash_equilibrium', 1, 'essential', 'is_a', 'obj:notion', 'Нешевское равновесие — ситуация, в которой участник не улучшит свой результат односторонней сменой стратегии.', 'world:economics/320'),
  ('obj:social_welfare', 1, 'essential', 'is_a', 'obj:notion', 'Общественное благосостояние — совокупный уровень удовлетворения потребностей и возможностей членов общества.', 'world:economics/320'),
  ('obj:cost_benefit_analysis', 1, 'essential', 'is_a', 'obj:activity', 'Затратно-выгодный анализ — сопоставление ожидаемых выгод и издержек решения.', 'world:economics/320'),
  ('obj:economic_institution', 1, 'essential', 'is_a', 'obj:notion', 'Экономический институт — устойчивое правило или организация, регулирующая экономическое взаимодействие.', 'world:economics/320'),
  ('obj:economic_innovation', 1, 'essential', 'is_a', 'obj:activity', 'Экономическая инновация — внедрение нового продукта, процесса или способа организации экономической деятельности.', 'world:economics/320'),
  ('obj:technological_progress', 1, 'essential', 'is_a', 'obj:activity', 'Технологический прогресс — улучшение способов производства, повышающее их эффективность или возможности.', 'world:economics/320'),
  ('obj:labor_supply', 1, 'essential', 'is_a', 'obj:quantity', 'Трудовое предложение — количество труда, которое люди готовы предоставить при данных условиях оплаты.', 'world:economics/320'),
  ('obj:labor_demand', 1, 'essential', 'is_a', 'obj:quantity', 'Трудовой спрос — количество труда, которое работодатели готовы нанять при данных условиях оплаты.', 'world:economics/320'),
  ('obj:economic_shock', 1, 'essential', 'is_a', 'obj:notion', 'Экономический шок — неожиданное воздействие, быстро меняющее производство, цены или занятость.', 'world:economics/320'),
  ('obj:social_cost', 1, 'essential', 'is_a', 'obj:quantity', 'Общественная издержка — сумма частных издержек и внешнего ущерба от деятельности.', 'world:economics/320'),
  ('obj:social_benefit', 1, 'essential', 'is_a', 'obj:quantity', 'Общественная выгода — сумма частной выгоды и внешнего положительного эффекта от деятельности.', 'world:economics/320');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:economic_development', 2, 'fact', 'fact', '', 'Экономическое развитие обычно сопровождается изменением структуры производства и занятости.', 'world:economics/320'),
  ('obj:poverty_line', 2, 'fact', 'fact', '', 'Черта бедности может быть абсолютной или относительной.', 'world:economics/320'),
  ('obj:lorenz_curve', 2, 'fact', 'fact', '', 'Чем дальше кривая Лоренца от линии полного равенства, тем выше неравенство распределения.', 'world:economics/320'),
  ('obj:game_theory', 2, 'fact', 'fact', '', 'Теория игр различает кооперативные и некооперативные взаимодействия.', 'world:economics/320'),
  ('obj:nash_equilibrium', 2, 'fact', 'fact', '', 'Равновесие Нэша может существовать в чистых или смешанных стратегиях.', 'world:economics/320'),
  ('obj:social_welfare', 2, 'fact', 'fact', '', 'Оценка общественного благосостояния требует выбора правила сравнения положения людей.', 'world:economics/320'),
  ('obj:cost_benefit_analysis', 2, 'fact', 'fact', '', 'Затратно-выгодный анализ учитывает выгоды и издержки в сопоставимых единицах.', 'world:economics/320'),
  ('obj:economic_institution', 2, 'fact', 'fact', '', 'Права собственности и договоры являются экономическими институтами.', 'world:economics/320'),
  ('obj:economic_innovation', 2, 'fact', 'fact', '', 'Инновация может повысить производительность и изменить структуру конкуренции.', 'world:economics/320'),
  ('obj:technological_progress', 2, 'fact', 'fact', '', 'Технологический прогресс может увеличить выпуск при прежнем количестве ресурсов.', 'world:economics/320'),
  ('obj:labor_supply', 2, 'fact', 'fact', '', 'Предложение труда зависит от численности рабочей силы и решения людей о занятости.', 'world:economics/320'),
  ('obj:labor_demand', 2, 'fact', 'fact', '', 'Спрос на труд является производным от спроса на товары и услуги предприятия.', 'world:economics/320'),
  ('obj:economic_shock', 2, 'fact', 'fact', '', 'Отрицательный шок может одновременно снизить выпуск и занятость.', 'world:economics/320'),
  ('obj:social_cost', 2, 'fact', 'fact', '', 'Загрязнение воздуха может увеличить общественные издержки производства.', 'world:economics/320'),
  ('obj:social_benefit', 2, 'fact', 'fact', '', 'Вакцинация может создавать общественную выгоду, превышающую частную выгоду получателя.', 'world:economics/320');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.economics', 'obj:economic_development', 'world:economics/320'),
  ('dom:science.economics', 'obj:poverty_line', 'world:economics/320'),
  ('dom:science.economics', 'obj:lorenz_curve', 'world:economics/320'),
  ('dom:science.economics', 'obj:game_theory', 'world:economics/320'),
  ('dom:science.economics', 'obj:nash_equilibrium', 'world:economics/320'),
  ('dom:science.economics', 'obj:social_welfare', 'world:economics/320'),
  ('dom:science.economics', 'obj:cost_benefit_analysis', 'world:economics/320'),
  ('dom:science.economics', 'obj:economic_institution', 'world:economics/320'),
  ('dom:science.economics', 'obj:economic_innovation', 'world:economics/320'),
  ('dom:science.economics', 'obj:technological_progress', 'world:economics/320'),
  ('dom:science.economics', 'obj:labor_supply', 'world:economics/320'),
  ('dom:science.economics', 'obj:labor_demand', 'world:economics/320'),
  ('dom:science.economics', 'obj:economic_shock', 'world:economics/320'),
  ('dom:science.economics', 'obj:social_cost', 'world:economics/320'),
  ('dom:science.economics', 'obj:social_benefit', 'world:economics/320');
