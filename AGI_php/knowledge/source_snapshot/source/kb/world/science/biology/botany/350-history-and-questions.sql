-- Ботаника: продолжение истории области после расшифровки геномов культурных растений.
-- Метка строк — source = 'world:botany/350'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Nature, Nature Plants и материалы Darwin Tree of Life и Earth BioGenome Project.

DELETE FROM rita_history WHERE source LIKE 'world:botany/350%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.biology.botany', 23, 2019, '2019', 'В 2019 году начал работу проект Darwin Tree of Life, направленный на получение геномных последовательностей видов Великобритании и Ирландии.', 'obj:plant', 'world:botany/350 — Nature, материалы о проекте Darwin Tree of Life'),
  ('dom:science.biology.botany', 24, 2019, '2019', 'В 2019 году исследования пангенома показали, что геномы разных сортов одного растения содержат общие и изменяющиеся участки.', 'obj:plant', 'world:botany/350 — Nature Plants, обзор пангеномов растений'),
  ('dom:science.biology.botany', 25, 2020, '2020', 'В 2020 году была опубликована хромосомная сборка генома кофейного растения арабика, что расширило применение геномики к культурным растениям.', NULL, 'world:botany/350 — Nature Plants, статья о геноме Coffea arabica'),
  ('dom:science.biology.botany', 26, 2020, '2020', 'В 2020 году длинные чтения ДНК стали широко применять для получения более полных сборок геномов растений.', 'obj:plant', 'world:botany/350 — Nature Plants, обзор методов секвенирования геномов растений'),
  ('dom:science.biology.botany', 27, 2021, '2021', 'В 2021 году геномные исследования стали связывать разнообразие сортов растений с признаками урожайности, устойчивости и сроками созревания.', 'obj:wheat', 'world:botany/350 — Nature Reviews Genetics, обзор геномики сельскохозяйственных растений'),
  ('dom:science.biology.botany', 28, 2022, '2022', 'В 2022 году проекты Earth BioGenome Project и Darwin Tree of Life ускорили накопление эталонных геномов растений и других организмов.', 'obj:plant', 'world:botany/350 — материалы Earth BioGenome Project и Darwin Tree of Life'),
  ('dom:science.biology.botany', 29, 2023, '2023', 'В 2023 году пангеномные данные начали использовать вместе с классическими коллекциями растений для поиска наследуемых признаков.', 'obj:rice', 'world:botany/350 — Nature Plants, обзор пангеномики культурных растений'),
  ('dom:science.biology.botany', 30, 2024, '2024', 'В 2024 году точные геномные сборки и сравнение геномов продолжили применять для изучения происхождения и селекции культурных растений.', 'obj:wheat', 'world:botany/350 — Nature Reviews Genetics, обзор геномики и селекции растений');
