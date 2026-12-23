-- Генетика, задача lw-genetics-37: дополнительные понятия генетической изменчивости и анализа.
-- Метка строк — source = 'world:genetics/570'.

DELETE FROM rita_concept WHERE source = 'world:genetics/570';
DELETE FROM rita_relation WHERE source = 'world:genetics/570';
DELETE FROM rita_essence WHERE source = 'world:genetics/570';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/570';
DELETE FROM rita_lemma_cand WHERE source = 'world:genetics/570';
DELETE FROM rita_wordform_exception WHERE note_ru = 'world:genetics/570';
DELETE FROM rita_event WHERE source = 'world:genetics/570';
DELETE FROM rita_causal WHERE source = 'world:genetics/570';
DELETE FROM rita_history WHERE source LIKE 'world:genetics/570%';
DELETE FROM rita_measure WHERE source LIKE 'world:genetics/570%';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:gene_dosage', 'object', 'доза', 'генный', '', 'f', 'kb', 'world:genetics/570', 'kb', NULL),
  ('obj:codon_usage_bias', 'object', 'смещение', 'кодонный', '', 'n', 'kb', 'world:genetics/570', 'kb', NULL),
  ('obj:linkage_phase', 'object', 'фаза', 'сцепление', '', 'f', 'kb', 'world:genetics/570', 'kb', NULL),
  ('obj:haploinsufficiency', 'object', 'недостаточность', 'гаплонная', '', 'f', 'kb', 'world:genetics/570', 'kb', NULL),
  ('obj:loss_of_heterozygosity', 'object', 'потеря', 'гетерозиготность', '', 'f', 'kb', 'world:genetics/570', 'kb', NULL),
  ('obj:somatic_mosaicism', 'object', 'мозаицизм', 'соматический', '', 'm', 'kb', 'world:genetics/570', 'kb', NULL),
  ('obj:uniparental_disomy', 'object', 'дисомия', 'однородительский', '', 'f', 'kb', 'world:genetics/570', 'kb', NULL),
  ('obj:genomic_conflict', 'object', 'конфликт', 'геномный', '', 'm', 'kb', 'world:genetics/570', 'kb', NULL),
  ('obj:meiotic_nondisjunction', 'object', 'расхождение', 'неправильный мейотический', '', 'n', 'kb', 'world:genetics/570', 'kb', NULL),
  ('obj:mutational_signature', 'object', 'подпись', 'мутационный', '', 'f', 'kb', 'world:genetics/570', 'kb', NULL),
  ('obj:pharmacogenomics', 'object', 'фармакогеномика', '', '', 'f', 'kb', 'world:genetics/570', 'kb', NULL),
  ('obj:systems_genetics', 'object', 'генетика', 'системный', '', 'f', 'kb', 'world:genetics/570', 'kb', NULL),
  ('obj:single_cell_genomics', 'object', 'геномика', 'одноклеточный', '', 'f', 'kb', 'world:genetics/570', 'kb', NULL),
  ('obj:spatial_genomics', 'object', 'геномика', 'пространственный', '', 'f', 'kb', 'world:genetics/570', 'kb', NULL),
  ('obj:ancient_dna', 'object', 'ДНК', 'древний', '', 'f', 'kb', 'world:genetics/570', 'kb', NULL),
  ('obj:environmental_dna', 'object', 'ДНК', 'экологический', '', 'f', 'kb', 'world:genetics/570', 'kb', NULL),
  ('obj:gene_essentiality', 'object', 'необходимость', 'генный', '', 'f', 'kb', 'world:genetics/570', 'kb', NULL),
  ('obj:epigenetic_inheritance', 'object', 'наследование', 'эпигенетический', '', 'n', 'kb', 'world:genetics/570', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:gene_dosage', 'is_a', 'obj:property', NULL, 1, 'kb', 'world:genetics/570', 'kb'),
  ('obj:codon_usage_bias', 'is_a', 'obj:property', NULL, 2, 'kb', 'world:genetics/570', 'kb'),
  ('obj:linkage_phase', 'is_a', 'obj:notion', NULL, 3, 'kb', 'world:genetics/570', 'kb'),
  ('obj:haploinsufficiency', 'is_a', 'obj:property', NULL, 4, 'kb', 'world:genetics/570', 'kb'),
  ('obj:loss_of_heterozygosity', 'is_a', 'obj:process', NULL, 5, 'kb', 'world:genetics/570', 'kb'),
  ('obj:somatic_mosaicism', 'is_a', 'obj:notion', NULL, 6, 'kb', 'world:genetics/570', 'kb'),
  ('obj:uniparental_disomy', 'is_a', 'obj:notion', NULL, 7, 'kb', 'world:genetics/570', 'kb'),
  ('obj:genomic_conflict', 'is_a', 'obj:notion', NULL, 8, 'kb', 'world:genetics/570', 'kb'),
  ('obj:meiotic_nondisjunction', 'is_a', 'obj:process', NULL, 9, 'kb', 'world:genetics/570', 'kb'),
  ('obj:mutational_signature', 'is_a', 'obj:notion', NULL, 10, 'kb', 'world:genetics/570', 'kb'),
  ('obj:pharmacogenomics', 'is_a', 'obj:genetics', NULL, 11, 'kb', 'world:genetics/570', 'kb'),
  ('obj:systems_genetics', 'is_a', 'obj:genetics', NULL, 12, 'kb', 'world:genetics/570', 'kb'),
  ('obj:single_cell_genomics', 'is_a', 'obj:genetics', NULL, 13, 'kb', 'world:genetics/570', 'kb'),
  ('obj:spatial_genomics', 'is_a', 'obj:genetics', NULL, 14, 'kb', 'world:genetics/570', 'kb'),
  ('obj:ancient_dna', 'is_a', 'obj:dna', NULL, 15, 'kb', 'world:genetics/570', 'kb'),
  ('obj:environmental_dna', 'is_a', 'obj:dna', NULL, 16, 'kb', 'world:genetics/570', 'kb'),
  ('obj:gene_essentiality', 'is_a', 'obj:property', NULL, 17, 'kb', 'world:genetics/570', 'kb'),
  ('obj:epigenetic_inheritance', 'is_a', 'obj:process', NULL, 18, 'kb', 'world:genetics/570', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:gene_dosage', 1, 'essential', 'is_a', 'obj:property', 'генная доза — число функциональных копий гена в клетке и уровень их суммарного действия', 'world:genetics/570'),
  ('obj:codon_usage_bias', 1, 'essential', 'is_a', 'obj:property', 'кодонное смещение — неравномерное использование синонимичных кодонов в геноме или группе генов', 'world:genetics/570'),
  ('obj:linkage_phase', 1, 'essential', 'is_a', 'obj:notion', 'сцепление фаза — расположение аллелей относительно друг друга на гомологичных хромосомах', 'world:genetics/570'),
  ('obj:haploinsufficiency', 1, 'essential', 'is_a', 'obj:property', 'гаплонная недостаточность — состояние, при котором одной функциональной копии гена недостаточно для обычного признака', 'world:genetics/570'),
  ('obj:loss_of_heterozygosity', 1, 'essential', 'is_a', 'obj:process', 'гетерозиготность потеря — исчезновение одного из двух разных аллелей в участке генома клетки', 'world:genetics/570'),
  ('obj:somatic_mosaicism', 1, 'essential', 'is_a', 'obj:notion', 'мозаицизм соматический — наличие в организме соматических клеток с различающимися генотипами', 'world:genetics/570'),
  ('obj:uniparental_disomy', 1, 'essential', 'is_a', 'obj:notion', 'однородительская дисомия — наличие двух гомологичных хромосом или их участков, унаследованных от одного родителя', 'world:genetics/570'),
  ('obj:genomic_conflict', 1, 'essential', 'is_a', 'obj:notion', 'конфликт геномный — противодействие генетических интересов разных геномов или генов в одном организме', 'world:genetics/570'),
  ('obj:meiotic_nondisjunction', 1, 'essential', 'is_a', 'obj:process', 'неправильное мейотическое расхождение — нерасхождение хромосом или хроматид при мейозе', 'world:genetics/570'),
  ('obj:mutational_signature', 1, 'essential', 'is_a', 'obj:notion', 'мутационная подпись — характерный набор и частоты типов мутаций, связанный с действием источника повреждения', 'world:genetics/570'),
  ('obj:pharmacogenomics', 1, 'essential', 'is_a', 'obj:genetics', 'фармакогеномика — раздел генетики, изучающий влияние генетических вариантов на действие лекарственных веществ', 'world:genetics/570'),
  ('obj:systems_genetics', 1, 'essential', 'is_a', 'obj:genetics', 'системная генетика — раздел генетики, изучающий совместное действие генов и их сетей на признаки', 'world:genetics/570'),
  ('obj:single_cell_genomics', 1, 'essential', 'is_a', 'obj:genetics', 'одноклеточная геномика — изучение геномов отдельных клеток', 'world:genetics/570'),
  ('obj:spatial_genomics', 1, 'essential', 'is_a', 'obj:genetics', 'пространственная геномика — изучение генетической информации с сохранением положения клеток или участков ткани', 'world:genetics/570'),
  ('obj:ancient_dna', 1, 'essential', 'is_a', 'obj:dna', 'древняя ДНК — генетический материал из древних биологических останков или археологических образцов', 'world:genetics/570'),
  ('obj:environmental_dna', 1, 'essential', 'is_a', 'obj:dna', 'экологическая ДНК — генетический материал организмов, выделенный из окружающей среды', 'world:genetics/570'),
  ('obj:gene_essentiality', 1, 'essential', 'is_a', 'obj:property', 'генная необходимость — степень зависимости жизнеспособности клетки или организма от функции гена', 'world:genetics/570'),
  ('obj:epigenetic_inheritance', 1, 'essential', 'is_a', 'obj:process', 'эпигенетическое наследование — передача потомкам состояния регуляции генов без изменения последовательности ДНК', 'world:genetics/570'),
  ('obj:gene_dosage', 2, 'fact', 'fact', '', 'Доза генная изменяется при делеции или дупликации участка генома.', 'world:genetics/570'),
  ('obj:codon_usage_bias', 2, 'fact', 'fact', '', 'Смещение кодонное может различаться между видами и генами.', 'world:genetics/570'),
  ('obj:linkage_phase', 2, 'fact', 'fact', '', 'Фаза сцепления влияет на сочетания аллелей, передаваемые при рекомбинации.', 'world:genetics/570'),
  ('obj:haploinsufficiency', 2, 'fact', 'fact', '', 'Недостаточность гаплонная может быть причиной доминантного наследования признака.', 'world:genetics/570'),
  ('obj:loss_of_heterozygosity', 2, 'fact', 'fact', '', 'Потеря гетерозиготности может удалить нормальную копию гена в опухолевой клетке.', 'world:genetics/570'),
  ('obj:somatic_mosaicism', 2, 'fact', 'fact', '', 'Мозаицизм соматический возникает после мутации в клетке развивающегося организма.', 'world:genetics/570'),
  ('obj:uniparental_disomy', 2, 'fact', 'fact', '', 'Дисомия однородительская может нарушить импринтинг или скрыть рецессивный вариант.', 'world:genetics/570'),
  ('obj:genomic_conflict', 2, 'fact', 'fact', '', 'Конфликт геномный может проявляться в различии интересов материнского и отцовского происхождения генов.', 'world:genetics/570'),
  ('obj:meiotic_nondisjunction', 2, 'fact', 'fact', '', 'Расхождение неправильное мейотическое может образовать гаметы с лишней или недостающей хромосомой.', 'world:genetics/570'),
  ('obj:mutational_signature', 2, 'fact', 'fact', '', 'Подпись мутационная помогает сопоставлять набор вариантов с процессом повреждения ДНК.', 'world:genetics/570'),
  ('obj:pharmacogenomics', 2, 'fact', 'fact', '', 'Фармакогеномика учитывает генетические различия метаболизма и мишеней лекарственных веществ.', 'world:genetics/570'),
  ('obj:systems_genetics', 2, 'fact', 'fact', '', 'Генетика системная объединяет данные о вариантах, экспрессии и признаках.', 'world:genetics/570'),
  ('obj:single_cell_genomics', 2, 'fact', 'fact', '', 'Геномика одноклеточная выявляет различия геномов между клетками одной ткани.', 'world:genetics/570'),
  ('obj:spatial_genomics', 2, 'fact', 'fact', '', 'Геномика пространственная связывает молекулярные данные с расположением клеток в ткани.', 'world:genetics/570'),
  ('obj:ancient_dna', 2, 'fact', 'fact', '', 'ДНК древняя обычно фрагментирована и подвержена загрязнению современным материалом.', 'world:genetics/570'),
  ('obj:environmental_dna', 2, 'fact', 'fact', '', 'ДНК экологическая позволяет обнаруживать присутствие организмов по пробам воды, почвы или воздуха.', 'world:genetics/570'),
  ('obj:gene_essentiality', 2, 'fact', 'fact', '', 'Необходимость генная зависит от типа клетки и условий, в которых она живёт.', 'world:genetics/570'),
  ('obj:epigenetic_inheritance', 2, 'fact', 'fact', '', 'Наследование эпигенетическое не меняет последовательность оснований ДНК.', 'world:genetics/570');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.genetics', 'obj:gene_dosage', 'world:genetics/570'),
  ('dom:science.biology.genetics', 'obj:codon_usage_bias', 'world:genetics/570'),
  ('dom:science.biology.genetics', 'obj:linkage_phase', 'world:genetics/570'),
  ('dom:science.biology.genetics', 'obj:haploinsufficiency', 'world:genetics/570'),
  ('dom:science.biology.genetics', 'obj:loss_of_heterozygosity', 'world:genetics/570'),
  ('dom:science.biology.genetics', 'obj:somatic_mosaicism', 'world:genetics/570'),
  ('dom:science.biology.genetics', 'obj:uniparental_disomy', 'world:genetics/570'),
  ('dom:science.biology.genetics', 'obj:genomic_conflict', 'world:genetics/570'),
  ('dom:science.biology.genetics', 'obj:meiotic_nondisjunction', 'world:genetics/570'),
  ('dom:science.biology.genetics', 'obj:mutational_signature', 'world:genetics/570'),
  ('dom:science.biology.genetics', 'obj:pharmacogenomics', 'world:genetics/570'),
  ('dom:science.biology.genetics', 'obj:systems_genetics', 'world:genetics/570'),
  ('dom:science.biology.genetics', 'obj:single_cell_genomics', 'world:genetics/570'),
  ('dom:science.biology.genetics', 'obj:spatial_genomics', 'world:genetics/570'),
  ('dom:science.biology.genetics', 'obj:ancient_dna', 'world:genetics/570'),
  ('dom:science.biology.genetics', 'obj:environmental_dna', 'world:genetics/570'),
  ('dom:science.biology.genetics', 'obj:gene_essentiality', 'world:genetics/570'),
  ('dom:science.biology.genetics', 'obj:epigenetic_inheritance', 'world:genetics/570');

REPLACE INTO rita_lemma_cand (lemma, pos, paradigm, gender, anim, status, source, rev) VALUES
  ('мозаицизм', 'NOUN', 'noun_m', 'm', 0, 'confirmed', 'world:genetics/570', 'kb'),
  ('дисомия', 'NOUN', 'noun_f', 'f', 0, 'confirmed', 'world:genetics/570', 'kb'),
  ('фармакогеномика', 'NOUN', 'noun_f', 'f', 0, 'confirmed', 'world:genetics/570', 'kb'),
  ('ДНК', 'NOUN', 'noun_f', 'f', 0, 'confirmed', 'world:genetics/570', 'kb'),
  ('однородительский', 'ADJ', 'adj_full', NULL, NULL, 'confirmed', 'world:genetics/570', 'kb');

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('однородительский', 'gen_sg_f', 'однородительской', 'world:genetics/570');
