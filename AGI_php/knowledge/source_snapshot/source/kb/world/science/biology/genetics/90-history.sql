-- Генетика, задача 4 раунда 11: история исследований после проекта «Геном человека».
-- Метка строк — source = 'world:genetics/90'.
-- Источники: статьи Nature и Science о геномах шимпанзе, «Тысяче геномов», синтетическом геноме,
-- CRISPR-Cas9, а также материалы Nobel Prize, Telomere-to-Telomere Consortium и Human Pangenome Reference Consortium.

DELETE FROM rita_history WHERE source LIKE 'world:genetics/90%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.biology.genetics', 9, 2005, '2005', 'В 2005 году международный консорциум опубликовал черновую последовательность генома шимпанзе и сравнил её с геномом человека.', 'obj:genome', 'world:genetics/90 — The Chimpanzee Sequencing and Analysis Consortium, «Initial sequence of the chimpanzee genome and comparison with the human genome», Nature, 2005'),
  ('dom:science.biology.genetics', 10, 2008, '2008', 'В 2008 году начался международный проект «Тысяча геномов» для изучения генетического разнообразия человека.', 'obj:genetic_variation', 'world:genetics/90 — The 1000 Genomes Project, материалы о запуске проекта, 2008'),
  ('dom:science.biology.genetics', 11, 2010, '2010', 'В 2010 году исследователи сообщили о бактериальной клетке, жизнедеятельность которой контролировалась синтетическим геномом.', 'obj:genome', 'world:genetics/90 — Gibson et al., «Creation of a Bacterial Cell Controlled by a Chemically Synthesized Genome», Science, 2010'),
  ('dom:science.biology.genetics', 12, 2012, '2012', 'В 2012 году была описана возможность системы CRISPR-Cas9 направленно разрезать заданный участок ДНК.', 'obj:gene_editing', 'world:genetics/90 — Jinek et al., «A Programmable Dual-RNA-Guided DNA Endonuclease in Adaptive Bacterial Immunity», Science, 2012'),
  ('dom:science.biology.genetics', 13, 2013, '2013', 'В 2013 году были опубликованы работы о применении CRISPR-Cas9 для редактирования генома клеток млекопитающих.', 'obj:gene_editing', 'world:genetics/90 — Cong et al., «Multiplex Genome Engineering Using CRISPR/Cas Systems», Science, 2013'),
  ('dom:science.biology.genetics', 14, 2020, '2020', 'В 2020 году Эмманюэль Шарпантье и Дженнифер Дудна получили Нобелевскую премию по химии за разработку метода редактирования генома с помощью CRISPR-Cas9.', 'obj:gene_editing', 'world:genetics/90 — Nobel Prize, «The Nobel Prize in Chemistry 2020», 2020'),
  ('dom:science.biology.genetics', 15, 2022, '2022', 'В 2022 году международный консорциум опубликовал почти полную последовательность генома человека без ранее остававшихся крупных пробелов.', 'obj:genome_sequencing', 'world:genetics/90 — Telomere-to-Telomere Consortium, «The complete sequence of a human genome», Science, 2022'),
  ('dom:science.biology.genetics', 16, 2023, '2023', 'В 2023 году международный консорциум опубликовал первый проект человеческого пангенома, представляющий генетическое разнообразие нескольких популяций.', 'obj:genome', 'world:genetics/90 — Human Pangenome Reference Consortium, «A draft human pangenome reference», Nature, 2023');
