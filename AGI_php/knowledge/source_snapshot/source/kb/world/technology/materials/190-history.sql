-- Материаловедение: развитие области в 2025–2026 годах.
-- Метка строк — source = 'world:materials/190'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Encyclopaedia Britannica, статья «Materials science»; International Energy Agency,
-- отчёты «Global Critical Minerals Outlook»; European Commission, материалы по European Chips Act
-- и Critical Raw Materials Act; International Organization for Standardization, материалы по ISO 14040.

DELETE FROM rita_history WHERE source LIKE 'world:materials/190%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.materials', 31, 2025, '2025', 'В 2025 году материаловедение продолжило развивать материалы для накопителей энергии с уменьшенным расходом критически важных элементов.', NULL, 'world:materials/190 — International Energy Agency, «Global Critical Minerals Outlook»'),
  ('dom:technology.materials', 32, 2025, '2025', 'В 2025 году исследователи продолжили изучать твёрдотельные электролиты и другие материалы для аккумуляторов с повышенной безопасностью.', NULL, 'world:materials/190 — Encyclopaedia Britannica, статья «Materials science»'),
  ('dom:technology.materials', 33, 2025, '2025', 'В 2025 году цифровые методы и машинное обучение стали чаще применять для поиска состава материалов и прогноза их свойств.', NULL, 'world:materials/190 — Encyclopaedia Britannica, статья «Materials science»'),
  ('dom:technology.materials', 34, 2025, '2025', 'В 2025 году аддитивное производство развивало послойное изготовление металлических и керамических деталей с управляемой структурой.', NULL, 'world:materials/190 — Encyclopaedia Britannica, статья «Materials science»'),
  ('dom:technology.materials', 35, 2025, '2025', 'В 2025 году оценка жизненного цикла стала применяться для сопоставления сырья, производства, использования и переработки материалов.', NULL, 'world:materials/190 — International Organization for Standardization, ISO 14040 «Environmental management — Life cycle assessment — Principles and framework»'),
  ('dom:technology.materials', 36, 2026, '2026', 'В 2026 году развитие материаловедения сохраняло связь с обеспечением промышленности критически важным сырьём и расширением его вторичного использования.', NULL, 'world:materials/190 — International Energy Agency, «Global Critical Minerals Outlook»'),
  ('dom:technology.materials', 37, 2026, '2026', 'В 2026 году исследования полупроводниковых материалов продолжили связывать управление дефектами кристаллов с надёжностью электронных компонентов.', NULL, 'world:materials/190 — European Commission, материалы «European Chips Act»'),
  ('dom:technology.materials', 38, 2026, '2026', 'В 2026 году материаловедение продолжило объединять управление составом, строением, обработкой и переработкой материала на всём жизненном цикле изделия.', NULL, 'world:materials/190 — Encyclopaedia Britannica, статья «Materials science»');
