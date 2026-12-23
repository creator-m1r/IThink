-- Биология: новейшие шаги истории систематики и классификации живого после 2023 года, а также ключевые вехи
-- классификации в фактах о виде.
-- Метка строк — source = 'world:biology/140'.
-- Источники: Catalogue of Life, ежегодные контрольные списки 2024–2025 годов; International Association for Plant
-- Taxonomy, материалы XX Международного ботанического конгресса (Мадрид, 2024); International Mycological
-- Association, материалы XII Международного микологического конгресса (Маастрихт, 2024); International Committee
-- on Taxonomy of Viruses, обновления классификации вирусов 2024–2025 годов; Global Biodiversity Information
-- Facility, таксономическая основа 2024–2025 годов; Encyclopaedia Britannica, статьи «Robert Whittaker»,
-- «Carl Woese», «Ernst Haeckel».
-- Шаги идут по времени: годы n не убывают и продолжают историю области после последнего шага (2023).

DELETE FROM rita_history WHERE source LIKE 'world:biology/140%';
DELETE FROM rita_essence WHERE source LIKE 'world:biology/140%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.biology', 24, 2024, '2024', 'В 2024 году международный проект «Каталог жизни» опубликовал ежегодный контрольный список видов, объединяющий сведения о миллионах организмов.', 'obj:species', 'world:biology/140 — Catalogue of Life, 2024 Annual Checklist'),
  ('dom:science.biology', 25, 2024, '2024', 'В июле 2024 года в Мадриде прошёл XX Международный ботанический конгресс, на котором номенклатурная секция рассмотрела поправки к Международному кодексу номенклатуры водорослей, грибов и растений.', 'obj:species', 'world:biology/140 — International Association for Plant Taxonomy, XX International Botanical Congress, Madrid, 2024'),
  ('dom:science.biology', 26, 2024, '2024', 'В августе 2024 года в Маастрихте прошёл XII Международный микологический конгресс, где обсуждали классификацию и номенклатуру грибов.', 'obj:fungus', 'world:biology/140 — International Mycological Association, XII International Mycological Congress, Maastricht, 2024'),
  ('dom:science.biology', 27, 2024, '2024', 'В 2024 году Международный комитет по таксономии вирусов опубликовал очередное обновление единой классификации вирусов.', 'obj:virus', 'world:biology/140 — International Committee on Taxonomy of Viruses, обновление таксономии вирусов 2024 года'),
  ('dom:science.biology', 28, 2024, '2024', 'В 2024 году Глобальный информационный фонд по биоразнообразию выпустил обновлённую таксономическую основу для сопоставления названий организмов.', 'obj:species', 'world:biology/140 — Global Biodiversity Information Facility, таксономическая основа 2024 года'),
  ('dom:science.biology', 29, 2025, '2025', 'В 2025 году международный проект «Каталог жизни» опубликовал очередной ежегодный контрольный список видов.', 'obj:species', 'world:biology/140 — Catalogue of Life, 2025 Annual Checklist'),
  ('dom:science.biology', 30, 2025, '2025', 'В 2025 году Международный комитет по таксономии вирусов опубликовал очередное обновление классификации вирусов.', 'obj:virus', 'world:biology/140 — International Committee on Taxonomy of Viruses, обновление таксономии вирусов 2025 года'),
  ('dom:science.biology', 31, 2025, '2025', 'В 2025 году Глобальный информационный фонд по биоразнообразию выпустил очередную обновлённую таксономическую основу для сопоставления названий организмов.', 'obj:species', 'world:biology/140 — Global Biodiversity Information Facility, таксономическая основа 2025 года');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:species', 3, 'fact', 'fact', '', 'В 1866 году немецкий биолог Эрнст Геккель предложил третье царство — протисты — для организмов, которые не относятся ни к растениям, ни к животным.', 'world:biology/140 — Encyclopaedia Britannica, статья «Ernst Haeckel»'),
  ('obj:species', 4, 'fact', 'fact', '', 'В 1969 году американский биолог Роберт Уиттекер предложил делить живое на пять царств: монеры, протисты, грибы, растения и животные.', 'world:biology/140 — Encyclopaedia Britannica, статья «Robert Whittaker»'),
  ('obj:species', 5, 'fact', 'fact', '', 'В 1977 году Карл Вёзе с сотрудниками по сравнению последовательностей рибосомной РНК разделил прокариот на бактерий и архебактерий, которых позже стали называть археями.', 'world:biology/140 — Encyclopaedia Britannica, статья «Carl Woese»'),
  ('obj:species', 6, 'fact', 'fact', '', 'В 1990 году Карл Вёзе предложил делить живое на три домена: бактерии, археи и эукариоты.', 'world:biology/140 — Encyclopaedia Britannica, статья «Carl Woese»');
