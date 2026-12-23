-- Экология, задача 5: новые понятия для числовых параметров и обучения ученика.
-- Метка строк — source = 'world:ecology/100'.
-- Источники: Большая российская энциклопедия, статьи «Экосистемные услуги», «Фенология»;
-- учебник биологии для 9 класса; Межправительственная научно-политическая платформа
-- по биоразнообразию и экосистемным услугам; Global Carbon Project; справочник по экологии.

DELETE FROM rita_concept WHERE source = 'world:ecology/100';
DELETE FROM rita_relation WHERE source = 'world:ecology/100';
DELETE FROM rita_essence WHERE source = 'world:ecology/100';
DELETE FROM rita_domain_member WHERE source = 'world:ecology/100';
DELETE FROM rita_measure WHERE source = 'world:ecology/100';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:ecosystem_service', 'object', 'услуга', '', 'экосистема:gen_sg', 'f', 'kb', 'world:ecology/100', 'kb', NULL),
  ('obj:ecological_resilience', 'object', 'устойчивость', 'экологический', '', 'f', 'kb', 'world:ecology/100', 'kb', NULL),
  ('obj:ecological_threshold', 'object', 'порог', 'экологический', '', 'm', 'kb', 'world:ecology/100', 'kb', NULL),
  ('obj:habitat_connectivity', 'object', 'связность', '', 'местообитание:gen_sg', 'f', 'kb', 'world:ecology/100', 'kb', NULL),
  ('obj:ecological_corridor', 'object', 'коридор', 'экологический', '', 'm', 'kb', 'world:ecology/100', 'kb', NULL),
  ('obj:ecosystem_stability', 'object', 'устойчивость', '', 'экосистема:gen_sg', 'f', 'kb', 'world:ecology/100', 'kb', NULL),
  ('obj:phenology', 'object', 'фенология', '', '', 'f', 'kb', 'world:ecology/100', 'kb', NULL),
  ('obj:primary_productivity', 'object', 'продуктивность', 'первичный', '', 'f', 'kb', 'world:ecology/100', 'kb', NULL),
  ('obj:trophic_efficiency', 'object', 'эффективность', 'трофический', '', 'f', 'kb', 'world:ecology/100', 'kb', NULL),
  ('obj:species_abundance', 'object', 'обилие', 'видовой', '', 'n', 'kb', 'world:ecology/100', 'kb', NULL),
  ('obj:ecological_risk', 'object', 'риск', 'экологический', '', 'm', 'kb', 'world:ecology/100', 'kb', NULL),
  ('obj:ecological_status', 'object', 'состояние', 'экологический', '', 'n', 'kb', 'world:ecology/100', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:ecosystem_service', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:ecology/100', 'kb'),
  ('obj:ecological_resilience', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/100', 'kb'),
  ('obj:ecological_threshold', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/100', 'kb'),
  ('obj:habitat_connectivity', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/100', 'kb'),
  ('obj:ecological_corridor', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:ecology/100', 'kb'),
  ('obj:ecosystem_stability', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/100', 'kb'),
  ('obj:phenology', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:ecology/100', 'kb'),
  ('obj:primary_productivity', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/100', 'kb'),
  ('obj:trophic_efficiency', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/100', 'kb'),
  ('obj:species_abundance', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/100', 'kb'),
  ('obj:ecological_risk', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:ecology/100', 'kb'),
  ('obj:ecological_status', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:ecology/100', 'kb'),
  ('obj:ecosystem_service', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:ecology/100', 'kb'),
  ('obj:ecological_resilience', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:ecology/100', 'kb'),
  ('obj:ecological_threshold', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:ecology/100', 'kb'),
  ('obj:habitat_connectivity', 'used_for', 'act:learn_new', NULL, 1, 'kb', 'world:ecology/100', 'kb'),
  ('obj:ecological_corridor', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:ecology/100', 'kb'),
  ('obj:ecosystem_stability', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:ecology/100', 'kb'),
  ('obj:phenology', 'used_for', 'act:learn_new', NULL, 1, 'kb', 'world:ecology/100', 'kb'),
  ('obj:primary_productivity', 'used_for', 'act:count', NULL, 1, 'kb', 'world:ecology/100', 'kb'),
  ('obj:trophic_efficiency', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:ecology/100', 'kb'),
  ('obj:species_abundance', 'used_for', 'act:count', NULL, 1, 'kb', 'world:ecology/100', 'kb'),
  ('obj:ecological_risk', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:ecology/100', 'kb'),
  ('obj:ecological_status', 'used_for', 'act:learn_new', NULL, 1, 'kb', 'world:ecology/100', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:ecosystem_service', 1, 'essential', 'is_a', 'obj:notion', 'услуга экосистемы — польза, которую люди получают от процессов и свойств экосистем', 'world:ecology/100'),
  ('obj:ecological_resilience', 1, 'essential', 'is_a', 'obj:feature', 'экологическая устойчивость — способность экосистемы сохранять или восстанавливать состояние после нарушения', 'world:ecology/100'),
  ('obj:ecological_threshold', 1, 'essential', 'is_a', 'obj:feature', 'экологический порог — граница воздействия, после которой состояние экосистемы меняется особенно быстро или необратимо', 'world:ecology/100'),
  ('obj:habitat_connectivity', 1, 'essential', 'is_a', 'obj:feature', 'связность местообитания — степень соединённости участков среды, между которыми могут перемещаться организмы', 'world:ecology/100'),
  ('obj:ecological_corridor', 1, 'essential', 'is_a', 'obj:place', 'экологический коридор — участок среды, соединяющий раздельные местообитания и облегчающий перемещение организмов', 'world:ecology/100'),
  ('obj:ecosystem_stability', 1, 'essential', 'is_a', 'obj:feature', 'устойчивость экосистемы — способность экосистемы сохранять структуру и функции при изменениях условий', 'world:ecology/100'),
  ('obj:phenology', 1, 'essential', 'is_a', 'obj:science', 'фенология — наука о сезонных явлениях в жизни организмов и об их сроках', 'world:ecology/100'),
  ('obj:primary_productivity', 1, 'essential', 'is_a', 'obj:feature', 'первичная продуктивность — скорость образования органического вещества производителями в экосистеме', 'world:ecology/100'),
  ('obj:trophic_efficiency', 1, 'essential', 'is_a', 'obj:feature', 'трофическая эффективность — доля энергии, переходящая с одного трофического уровня на следующий', 'world:ecology/100'),
  ('obj:species_abundance', 1, 'essential', 'is_a', 'obj:feature', 'видовое обилие — число особей определённого вида на заданной территории или в заданном объёме', 'world:ecology/100'),
  ('obj:ecological_risk', 1, 'essential', 'is_a', 'obj:notion', 'экологический риск — вероятность вредного изменения живых систем или среды из-за определённого воздействия', 'world:ecology/100'),
  ('obj:ecological_status', 1, 'essential', 'is_a', 'obj:feature', 'экологическое состояние — совокупность признаков, по которым оценивают состояние экосистемы или среды', 'world:ecology/100');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.ecology', 'obj:ecosystem_service', 'world:ecology/100'),
  ('dom:science.biology.ecology', 'obj:ecological_resilience', 'world:ecology/100'),
  ('dom:science.biology.ecology', 'obj:ecological_threshold', 'world:ecology/100'),
  ('dom:science.biology.ecology', 'obj:habitat_connectivity', 'world:ecology/100'),
  ('dom:science.biology.ecology', 'obj:ecological_corridor', 'world:ecology/100'),
  ('dom:science.biology.ecology', 'obj:ecosystem_stability', 'world:ecology/100'),
  ('dom:science.biology.ecology', 'obj:phenology', 'world:ecology/100'),
  ('dom:science.biology.ecology', 'obj:primary_productivity', 'world:ecology/100'),
  ('dom:science.biology.ecology', 'obj:trophic_efficiency', 'world:ecology/100'),
  ('dom:science.biology.ecology', 'obj:species_abundance', 'world:ecology/100'),
  ('dom:science.biology.ecology', 'obj:ecological_risk', 'world:ecology/100'),
  ('dom:science.biology.ecology', 'obj:ecological_status', 'world:ecology/100');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:ecosystem_service', 'global_value_low', 'нижняя оценка глобальной ценности опыления', 235, 1, 'млрд долл/год', 'оценка экономической ценности опыления сельскохозяйственных культур', 'kb', 'world:ecology/100 — Межправительственная научно-политическая платформа по биоразнообразию и экосистемным услугам, глобальный доклад 2019 года'),
  ('obj:ecosystem_service', 'global_value_high', 'верхняя оценка глобальной ценности опыления', 577, 1, 'млрд долл/год', 'оценка экономической ценности опыления сельскохозяйственных культур', 'kb', 'world:ecology/100 — Межправительственная научно-политическая платформа по биоразнообразию и экосистемным услугам, глобальный доклад 2019 года'),
  ('obj:primary_productivity', 'global_npp', 'глобальная первичная продуктивность', 105, 1, 'млрд т C/год', 'округлённая оценка суммарного образования углерода растениями и водорослями', 'kb', 'world:ecology/100 — Global Carbon Project, Global Carbon Budget'),
  ('obj:primary_productivity', 'land_npp', 'первичная продуктивность суши', 55, 1, 'млрд т C/год', 'округлённая глобальная оценка для наземных экосистем', 'kb', 'world:ecology/100 — Global Carbon Project, Global Carbon Budget'),
  ('obj:primary_productivity', 'ocean_npp', 'первичная продуктивность океана', 50, 1, 'млрд т C/год', 'округлённая глобальная оценка для океанических экосистем', 'kb', 'world:ecology/100 — Global Carbon Project, Global Carbon Budget'),
  ('obj:trophic_efficiency', 'energy_transfer', 'типичная передача энергии между уровнями', 10, 100, '%', 'приближённое правило для сравнения трофических уровней; фактическая доля меняется по экосистемам', 'kb', 'world:ecology/100 — учебник биологии для 9 класса, раздел «Поток энергии в экосистеме»'),
  ('obj:phenology', 'temperate_growing_season', 'примерная продолжительность вегетационного периода', 180, 1, 'сут', 'пример для умеренной зоны; срок зависит от климата и вида', 'kb', 'world:ecology/100 — Большая российская энциклопедия, статья «Фенология»'),
  ('obj:species_abundance', 'soil_fauna_example', 'примерная плотность почвенной фауны', 100, 1, 'особей/м²', 'порядок величины для отдельных групп почвенных беспозвоночных; зависит от почвы и сезона', 'kb', 'world:ecology/100 — справочник по экологии почвы'),
  ('obj:biosphere', 'biomass_carbon', 'углерод в живой биомассе Земли', 550, 1, 'млрд т C', 'округлённая оценка всей живой биомассы в пересчёте на углерод', 'kb', 'world:ecology/100 — Bar-On, Phillips, Milo, «The biomass distribution on Earth», 2018'),
  ('obj:forest', 'biomass_carbon', 'углерод в лесной биомассе', 662, 1, 'млрд т C', 'оценка углерода в живой и мёртвой лесной биомассе', 'kb', 'world:ecology/100 — Продовольственная и сельскохозяйственная организация ООН, «Глобальная оценка лесных ресурсов 2020»'),
  ('obj:soil', 'organic_carbon', 'органический углерод в почве', 1500, 1, 'млрд т C', 'оценка в верхнем слое почвы примерно до одного метра', 'kb', 'world:ecology/100 — Межправительственная группа экспертов по изменению климата, специальный доклад о землепользовании'),
  ('obj:air', 'oxygen_share', 'доля кислорода в сухом воздухе', 2095, 100, '%', 'среднее объёмное содержание кислорода в сухом атмосферном воздухе', 'kb', 'world:ecology/100 — учебник химии, раздел «Состав воздуха»'),
  ('obj:water', 'ocean_share', 'доля воды в океанах Земли', 97, 100, '%', 'округлённая доля всей воды Земли, находящаяся в океанах и морях', 'kb', 'world:ecology/100 — Большая российская энциклопедия, статья «Мировой океан»'),
  ('obj:greenhouse_effect', 'atmospheric_lifetime_co2', 'время сохранения части углекислого газа в атмосфере', 100, 1, 'лет', 'порядок величины; часть выброса остаётся в атмосфере дольше из-за медленного обмена с океаном и сушей', 'kb', 'world:ecology/100 — Межправительственная группа экспертов по изменению климата, шестой оценочный доклад');
