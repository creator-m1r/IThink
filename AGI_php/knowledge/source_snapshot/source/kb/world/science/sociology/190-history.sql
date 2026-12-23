-- Политология: продолжение истории области после 2020 года.
-- Новых понятий, связей, событий и параметров в файле нет; метка строк — source = 'world:sociology/190'.
-- Источники: European Social Survey, World Values Survey, International Sociological Association,
-- United Nations Department of Economic and Social Affairs.

DELETE FROM rita_history WHERE source LIKE 'world:sociology/190%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.sociology', 27, 2021, '2021', 'В 2021 году Европейское социальное исследование продолжило десятый раунд сбора сопоставимых данных о социальных отношениях, неравенстве и политических установках.', 'obj:sociological_survey', 'world:sociology/190 — European Social Survey, сведения о десятом раунде'),
  ('dom:science.sociology', 28, 2022, '2022', 'В 2022 году Всемирное исследование ценностей представило международные результаты седьмой волны о ценностях и социальных установках населения.', 'obj:sociological_survey', 'world:sociology/190 — World Values Survey, сведения о седьмой волне'),
  ('dom:science.sociology', 29, 2023, '2023', 'В 2023 году в Мельбурне состоялся двадцатый Всемирный конгресс Международной социологической ассоциации, объединивший обсуждение социальных изменений и неравенства.', 'obj:sociology', 'world:sociology/190 — International Sociological Association, программа XX World Congress of Sociology'),
  ('dom:science.sociology', 30, 2023, '2023', 'В 2023 году Европейское социальное исследование начало одиннадцатый раунд, посвящённый сопоставимому изучению социальных отношений и общественных институтов.', 'obj:sociological_survey', 'world:sociology/190 — European Social Survey, сведения об одиннадцатом раунде'),
  ('dom:science.sociology', 31, 2024, '2024', 'В 2024 году Европейское социальное исследование продолжило полевые работы одиннадцатого раунда в участвующих странах Европы.', 'obj:sociological_survey', 'world:sociology/190 — European Social Survey, сведения об одиннадцатом раунде'),
  ('dom:science.sociology', 32, 2024, '2024', 'В 2024 году Организация Объединённых Наций опубликовала Всемирный социальный доклад о социальных последствиях неравенства и необходимости социальной сплочённости.', 'obj:social_stratification', 'world:sociology/190 — United Nations Department of Economic and Social Affairs, World Social Report 2024'),
  ('dom:science.sociology', 33, 2025, '2025', 'В 2025 году международные социологические исследования продолжили сопоставлять изменения социальных отношений и неравенства на основе выборочных обследований населения.', 'obj:sociological_survey', 'world:sociology/190 — European Social Survey и World Values Survey, описания международных исследований'),
  ('dom:science.sociology', 34, 2026, '2026', 'К 2026 году социология продолжила развивать количественные и качественные методы изучения социальных изменений, групп и общественных институтов.', 'obj:sociology', 'world:sociology/190 — International Sociological Association, материалы о направлениях современной социологии');
