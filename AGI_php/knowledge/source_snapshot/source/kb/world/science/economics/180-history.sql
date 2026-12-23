-- Экономика: продолжение истории международных экономических институтов, раунд 21, задача 4.
-- Новых понятий, связей, событий и параметров этот файл не создаёт.
-- Метка строк — source = 'world:economics/180'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.

DELETE FROM rita_history WHERE source LIKE 'world:economics/180%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.economics', 29, 2026, '2026 год', 'В 2026 году Соединённые Штаты председательствуют в группе двадцати и координируют её работу по вопросам мировой экономики.', 'obj:economics', 'world:economics/180 — G20, «G20 United States 2026»'),
  ('dom:science.economics', 30, 2026, '2026 год', 'В 2026 году в рамках председательства группы двадцати продолжается работа министров финансов и руководителей центральных банков.', 'obj:public_finance', 'world:economics/180 — U.S. Department of the Treasury, «2026 G20»'),
  ('dom:science.economics', 31, 2026, '2026 год', 'В 2026 году Всемирный банк реализует цикл финансирования Международной ассоциации развития IDA21, рассчитанный на 2025–2028 годы.', 'obj:bank', 'world:economics/180 — World Bank, «IDA21: Building a better future»'),
  ('dom:science.economics', 32, 2026, '2026 год', 'В 2026 году Международная ассоциация развития продолжает предоставлять льготное финансирование и гранты на программы развития беднейших стран.', 'obj:credit', 'world:economics/180 — World Bank, «IDA21 Replenishment»'),
  ('dom:science.economics', 33, 2026, '2026 год', 'В 2026 году Европейский союз применяет основной режим трансграничного углеродного регулирования для охваченных им импортируемых товаров.', 'obj:trade', 'world:economics/180 — European Commission, «Carbon Border Adjustment Mechanism»'),
  ('dom:science.economics', 34, 2026, '2026 год', 'В 2026 году правила глобального минимального налогообложения продолжают применяться к крупным международным группам в странах, принявших их.', 'obj:tax', 'world:economics/180 — OECD, «Pillar Two model rules»'),
  ('dom:science.economics', 35, 2026, '2026 год', 'В 2026 году Всемирная торговая организация продолжает работу по упрощению процедур торговли и снижению задержек при перемещении товаров через границы.', 'obj:trade', 'world:economics/180 — World Trade Organization, «Trade Facilitation Agreement»'),
  ('dom:science.economics', 36, 2026, '2026 год', 'В 2026 году международные финансовые организации продолжают согласовывать меры устойчивого финансирования и поддержки экономического роста.', 'obj:financial_market', 'world:economics/180 — International Monetary Fund, «Global Financial Stability Report»');
