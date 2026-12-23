-- Экономика: история экономических институтов и экономической науки после 2007 года.
-- Метка строк — source = 'world:economics/90'. Новых понятий этот файл не создаёт.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.

DELETE FROM rita_history WHERE source LIKE 'world:economics/90%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.economics', 13, 2008, '2008', 'В 2008 году мировой финансовый кризис перешёл в острую фазу и вызвал глубокий спад экономической активности во многих странах.', 'obj:economics', 'world:economics/90 — Encyclopaedia Britannica, статья «Financial crisis of 2007–08»'),
  ('dom:science.economics', 14, 2009, '2009', 'В 2009 году была создана сеть Bitcoin, в которой цифровые записи о переводах проверяются распределённой сетью участников.', 'obj:money', 'world:economics/90 — Encyclopaedia Britannica, статья «Bitcoin»'),
  ('dom:science.economics', 15, 2010, '2010', 'В 2010 году Базельский комитет по банковскому надзору согласовал международные правила Basel III для повышения устойчивости банков.', 'obj:bank', 'world:economics/90 — Bank for International Settlements, документ «Basel III: A global regulatory framework for more resilient banks and banking systems»'),
  ('dom:science.economics', 16, 2015, '2015', 'В 2015 году было подписано соглашение об учреждении Азиатского банка инфраструктурных инвестиций.', 'obj:bank', 'world:economics/90 — Asian Infrastructure Investment Bank, раздел «About AIIB»'),
  ('dom:science.economics', 17, 2017, '2017', 'В 2017 году вступило в силу Соглашение Всемирной торговой организации об упрощении процедур торговли.', 'obj:trade', 'world:economics/90 — Всемирная торговая организация, раздел «Trade Facilitation Agreement»'),
  ('dom:science.economics', 18, 2020, '2020', 'В 2020 году пандемия COVID-19 вызвала резкое сокращение мировой экономической активности, получившее название «Великая изоляция».', 'obj:economics', 'world:economics/90 — Международный валютный фонд, «World Economic Outlook, April 2020»'),
  ('dom:science.economics', 19, 2021, '2021', 'В 2021 году Международный валютный фонд осуществил общее распределение специальных прав заимствования для пополнения международных резервов стран.', 'obj:currency', 'world:economics/90 — Международный валютный фонд, «General SDR Allocation»'),
  ('dom:science.economics', 20, 2022, '2022', 'В 2022 году на конференции Всемирной торговой организации было принято соглашение о субсидиях в рыболовстве.', 'obj:trade', 'world:economics/90 — Всемирная торговая организация, раздел «Agreement on Fisheries Subsidies»');
