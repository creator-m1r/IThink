-- История: цифровые и глобальные изменения конца XX и начала XXI века.
-- Метка строк — source = 'world:history/140'. Источники — Encyclopaedia Britannica,
-- ООН, CERN, Human Genome Project и учебные материалы по новейшей истории.

DELETE FROM rita_concept WHERE source = 'world:history/140';
DELETE FROM rita_relation WHERE source = 'world:history/140';
DELETE FROM rita_essence WHERE source = 'world:history/140';
DELETE FROM rita_event WHERE source = 'world:history/140';
DELETE FROM rita_causal WHERE source = 'world:history/140';
DELETE FROM rita_domain_member WHERE source = 'world:history/140';
DELETE FROM rita_history WHERE source LIKE 'world:history/140%';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:historical_globalization', 'object', 'глобализация', 'исторический', '', 'f', 'kb', 'world:history/140', 'kb', NULL),
  ('obj:historical_digitalization', 'object', 'оцифровывание', 'исторический', '', 'n', 'kb', 'world:history/140', 'kb', NULL),
  ('obj:historical_genome_project', 'object', 'проект', 'исторический геномный', '', 'm', 'kb', 'world:history/140', 'kb', NULL),
  ('obj:historical_space_station', 'object', 'станция', 'исторический космический', '', 'f', 'kb', 'world:history/140', 'kb', NULL),
  ('obj:historical_european_integration', 'object', 'интеграция', 'европейский исторический', '', 'f', 'kb', 'world:history/140', 'kb', NULL),
  ('obj:historical_climate_agreement', 'object', 'соглашение', 'исторический климатический', '', 'n', 'kb', 'world:history/140', 'kb', NULL),
  ('obj:historical_financial_crisis', 'object', 'кризис', 'исторический финансовый', '', 'm', 'kb', 'world:history/140', 'kb', NULL),
  ('obj:historical_pandemic', 'object', 'пандемия', 'исторический', '', 'f', 'kb', 'world:history/140', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:historical_globalization', 'is_a', 'obj:historical_process', NULL, 1, 'kb', 'world:history/140', 'kb'),
  ('obj:historical_digitalization', 'is_a', 'obj:historical_process', NULL, 1, 'kb', 'world:history/140', 'kb'),
  ('obj:historical_genome_project', 'is_a', 'obj:historical_process', NULL, 1, 'kb', 'world:history/140', 'kb'),
  ('obj:historical_space_station', 'is_a', 'obj:historical_document', NULL, 1, 'kb', 'world:history/140', 'kb'),
  ('obj:historical_european_integration', 'is_a', 'obj:historical_process', NULL, 1, 'kb', 'world:history/140', 'kb'),
  ('obj:historical_climate_agreement', 'is_a', 'obj:treaty', NULL, 1, 'kb', 'world:history/140', 'kb'),
  ('obj:historical_financial_crisis', 'is_a', 'obj:historical_event', NULL, 1, 'kb', 'world:history/140', 'kb'),
  ('obj:historical_pandemic', 'is_a', 'obj:historical_event', NULL, 1, 'kb', 'world:history/140', 'kb'),
  ('obj:historical_space_station', 'part_of', 'obj:history', NULL, 4, 'kb', 'world:history/140', 'kb'),
  ('obj:historical_climate_agreement', 'part_of', 'obj:history', NULL, 6, 'kb', 'world:history/140', 'kb'),
  ('obj:historical_globalization', 'has_part', 'obj:historical_cultural_exchange', NULL, 1, 'kb', 'world:history/140', 'kb'),
  ('obj:historical_digitalization', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:history/140', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:historical_globalization', 1, 'essential', 'is_a', 'obj:historical_process', 'историческая глобализация — усиление взаимосвязей между регионами мира в хозяйстве, политике, культуре и обмене информацией', 'world:history/140 — Большая российская энциклопедия, статья «Глобализация»'),
  ('obj:historical_digitalization', 1, 'essential', 'is_a', 'obj:historical_process', 'историческое оцифровывание — переход общества и его организаций к использованию цифровых технологий для хранения, обработки и передачи сведений', 'world:history/140 — Encyclopaedia Britannica, статья «digital technology»'),
  ('obj:historical_genome_project', 1, 'essential', 'is_a', 'obj:historical_process', 'исторический геномный проект — международная научная программа по определению последовательности ДНК человека', 'world:history/140 — National Human Genome Research Institute, статья «Human Genome Project»'),
  ('obj:historical_space_station', 1, 'essential', 'is_a', 'obj:historical_document', 'историческая космическая станция — орбитальное сооружение, на котором люди проводят длительные научные и технические работы', 'world:history/140 — NASA, справка «International Space Station»'),
  ('obj:historical_european_integration', 1, 'essential', 'is_a', 'obj:historical_process', 'европейская историческая интеграция — сближение европейских государств через общие институты, правила и экономическое сотрудничество', 'world:history/140 — Encyclopaedia Britannica, статья «European Union»'),
  ('obj:historical_climate_agreement', 1, 'essential', 'is_a', 'obj:treaty', 'историческое климатическое соглашение — международный договор о совместных мерах по ограничению изменения климата', 'world:history/140 — ООН, статья «Paris Agreement»'),
  ('obj:historical_financial_crisis', 1, 'essential', 'is_a', 'obj:historical_event', 'исторический финансовый кризис — резкое нарушение работы финансовой системы, которое может вызвать спад хозяйственной активности', 'world:history/140 — Encyclopaedia Britannica, статья «financial crisis»'),
  ('obj:historical_pandemic', 1, 'essential', 'is_a', 'obj:historical_event', 'историческая пандемия — эпидемия инфекционной болезни, распространившаяся по многим странам или континентам', 'world:history/140 — Всемирная организация здравоохранения, статья «pandemic»'),
  ('obj:historical_globalization', 2, 'fact', 'fact', '', 'Глобализация ускорила перемещение товаров, людей, капитала и сведений между регионами.', 'world:history/140 — Encyclopaedia Britannica, статья «globalization»'),
  ('obj:historical_digitalization', 2, 'fact', 'fact', '', 'Цифровизация изменила способы общения, работы, хранения документов и доступа к знаниям.', 'world:history/140 — Encyclopaedia Britannica, статья «digital technology»'),
  ('obj:historical_genome_project', 2, 'fact', 'fact', '', 'Проект завершился публикацией рабочего варианта последовательности генома человека в две тысячи третьем году.', 'world:history/140 — National Human Genome Research Institute, статья «Human Genome Project»'),
  ('obj:historical_space_station', 2, 'fact', 'fact', '', 'Строительство Международной космической станции началось в тысяча девятьсот девяносто восьмом году.', 'world:history/140 — NASA, справка «International Space Station»'),
  ('obj:historical_european_integration', 2, 'fact', 'fact', '', 'Европейская интеграция привела к созданию общих органов и единого рынка государств-участников.', 'world:history/140 — Encyclopaedia Britannica, статья «European Union»'),
  ('obj:historical_climate_agreement', 2, 'fact', 'fact', '', 'Парижское соглашение было принято в две тысячи пятнадцатом году в рамках Рамочной конвенции ООН об изменении климата.', 'world:history/140 — ООН, статья «Paris Agreement»'),
  ('obj:historical_financial_crisis', 2, 'fact', 'fact', '', 'Мировой финансовый кризис две тысячи восьмого года начался после проблем на рынке ипотечного кредитования США и распространился на другие экономики.', 'world:history/140 — Международный валютный фонд, материал «The Great Recession»'),
  ('obj:historical_pandemic', 2, 'fact', 'fact', '', 'Всемирная организация здравоохранения объявила вспышку COVID-19 пандемией одиннадцатого марта две тысячи двадцатого года.', 'world:history/140 — Всемирная организация здравоохранения, заявление от 11 марта 2020 года');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:european_integration_grows_140', 'obj:historical_european_integration', 'sg', 'развиваться/развиться', '', 0, NULL, 'world:history/140'),
  ('ev:internet_public_140', 'obj:historical_digitalization', 'sg', 'распространяться/распространиться', '', 0, NULL, 'world:history/140'),
  ('ev:space_station_built_140', 'obj:historical_space_station', 'sg', 'строиться/построиться', '', 0, NULL, 'world:history/140'),
  ('ev:genome_project_completes_140', 'obj:historical_genome_project', 'sg', 'завершаться/завершиться', '', 0, NULL, 'world:history/140'),
  ('ev:financial_crisis_spreads_140', 'obj:historical_financial_crisis', 'sg', 'распространяться/распространиться', '', 0, NULL, 'world:history/140'),
  ('ev:climate_agreement_adopts_140', 'obj:historical_climate_agreement', 'sg', 'приниматься/приняться', '', 0, NULL, 'world:history/140'),
  ('ev:pandemic_spreads_140', 'obj:historical_pandemic', 'sg', 'распространяться/распространиться', '', 0, NULL, 'world:history/140'),
  ('ev:globalization_accelerates_140', 'obj:historical_globalization', 'sg', 'ускоряться/ускориться', '', 0, NULL, 'world:history/140');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:european_integration_grows_140', 'ev:globalization_accelerates_140', 1, 'world:history/140'),
  ('ev:internet_public_140', 'ev:globalization_accelerates_140', 2, 'world:history/140'),
  ('ev:globalization_accelerates_140', 'ev:financial_crisis_spreads_140', 3, 'world:history/140'),
  ('ev:financial_crisis_spreads_140', 'ev:pandemic_spreads_140', 4, 'world:history/140'),
  ('ev:space_station_built_140', 'ev:genome_project_completes_140', 5, 'world:history/140'),
  ('ev:genome_project_completes_140', 'ev:climate_agreement_adopts_140', 6, 'world:history/140'),
  ('ev:climate_agreement_adopts_140', 'ev:pandemic_spreads_140', 7, 'world:history/140');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.history', 'obj:historical_globalization', 'world:history/140'),
  ('dom:science.history', 'obj:historical_digitalization', 'world:history/140'),
  ('dom:science.history', 'obj:historical_genome_project', 'world:history/140'),
  ('dom:science.history', 'obj:historical_space_station', 'world:history/140'),
  ('dom:science.history', 'obj:historical_european_integration', 'world:history/140'),
  ('dom:science.history', 'obj:historical_climate_agreement', 'world:history/140'),
  ('dom:science.history', 'obj:historical_financial_crisis', 'world:history/140'),
  ('dom:science.history', 'obj:historical_pandemic', 'world:history/140');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.history', 16, 1993, '1993', 'В 1993 году вступил в силу Маастрихтский договор, учредивший Европейский союз и углубивший европейскую интеграцию.', 'obj:historical_european_integration', 'world:history/140 — Encyclopaedia Britannica, статья «Maastricht Treaty»'),
  ('dom:science.history', 17, 1998, '1998', 'В 1998 году началось строительство Международной космической станции с запуском первого модуля «Заря».', 'obj:historical_space_station', 'world:history/140 — NASA, справка «International Space Station»'),
  ('dom:science.history', 18, 2000, '2000', 'В 2000 году был опубликован рабочий вариант последовательности генома человека в рамках международного геномного проекта.', 'obj:historical_genome_project', 'world:history/140 — National Human Genome Research Institute, статья «Human Genome Project»'),
  ('dom:science.history', 19, 2001, '2001', 'В 2001 году страны запустили Международную космическую станцию как постоянно обитаемый исследовательский объект на орбите.', 'obj:historical_space_station', 'world:history/140 — NASA, справка «International Space Station»'),
  ('dom:science.history', 20, 2008, '2008', 'В 2008 году мировой финансовый кризис распространился от проблем ипотечного кредитования США на финансовые рынки и экономики других стран.', 'obj:historical_financial_crisis', 'world:history/140 — Международный валютный фонд, материал «The Great Recession»'),
  ('dom:science.history', 21, 2015, '2015', 'В 2015 году государства приняли Парижское соглашение об ограничении изменения климата.', 'obj:historical_climate_agreement', 'world:history/140 — ООН, статья «Paris Agreement»'),
  ('dom:science.history', 22, 2020, '2020', 'В 2020 году Всемирная организация здравоохранения объявила распространение COVID-19 пандемией.', 'obj:historical_pandemic', 'world:history/140 — Всемирная организация здравоохранения, заявление от 11 марта 2020 года'),
  ('dom:science.history', 23, 2022, '2022', 'В 2022 году число пользователей интернета в мире превысило пять миллиардов по оценке Международного союза электросвязи.', 'obj:historical_digitalization', 'world:history/140 — Международный союз электросвязи, Facts and Figures 2022');
