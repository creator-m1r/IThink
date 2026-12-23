-- Экономика: история экономических институтов и международных правил, раунд 14, задача 4.
-- Новых понятий, связей, событий и параметров этот файл не создаёт.
-- Метка строк — source = 'world:economics/140'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.

DELETE FROM rita_history WHERE source LIKE 'world:economics/140%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.economics', 21, 2023, 'март 2023 года', 'В марте 2023 года крах Silicon Valley Bank вызвал напряжение в банковской системе США и последующие меры по защите вкладчиков.', 'obj:bank', 'world:economics/140 — Federal Deposit Insurance Corporation, «FDIC’s Supervision of Silicon Valley Bank»'),
  ('dom:science.economics', 22, 2023, '1 октября 2023 года', '1 октября 2023 года в Европейском союзе начался переходный период механизма трансграничного углеродного регулирования для отдельных импортируемых товаров.', 'obj:trade', 'world:economics/140 — European Commission, «Carbon Border Adjustment Mechanism»'),
  ('dom:science.economics', 23, 2024, '10 января 2024 года', '10 января 2024 года Комиссия по ценным бумагам и биржам США одобрила допуск к биржевой торговле первых спотовых биржевых фондов на биткойн.', 'obj:financial_market', 'world:economics/140 — U.S. Securities and Exchange Commission, «Statement on the Approval of Spot Bitcoin Exchange-Traded Products»'),
  ('dom:science.economics', 24, 2024, '1 января 2024 года', '1 января 2024 года вступило в силу увеличение квот Международного валютного фонда по итогам шестнадцатого общего пересмотра квот.', 'obj:currency', 'world:economics/140 — International Monetary Fund, «Sixteenth General Review of Quotas»'),
  ('dom:science.economics', 25, 2024, '2024 год', 'В 2024 году в ряде стран начали действовать правила второго компонента международной налоговой реформы ОЭСР с минимальной эффективной ставкой для крупных международных групп.', 'obj:tax', 'world:economics/140 — OECD, «Pillar Two model rules»'),
  ('dom:science.economics', 26, 2024, '8 апреля 2024 года', '8 апреля 2024 года в Европейском союзе вступил в силу регламент об ускорении и удешевлении мгновенных платежей в евро.', 'obj:money', 'world:economics/140 — European Commission, «Instant Payments Regulation»'),
  ('dom:science.economics', 27, 2025, '15 сентября 2025 года', '15 сентября 2025 года вступило в силу соглашение Всемирной торговой организации о субсидиях в рыболовстве после принятия необходимых документов о ратификации.', 'obj:trade', 'world:economics/140 — World Trade Organization, «Agreement on Fisheries Subsidies»'),
  ('dom:science.economics', 28, 2026, '1 января 2026 года', '1 января 2026 года в Европейском союзе начался основной период действия механизма трансграничного углеродного регулирования после завершения переходного периода.', 'obj:trade', 'world:economics/140 — European Commission, «Carbon Border Adjustment Mechanism»');
