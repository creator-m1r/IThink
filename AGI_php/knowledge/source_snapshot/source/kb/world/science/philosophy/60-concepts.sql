-- Философия, задача 60: основные понятия о строении мира, способах его понимания и философских направлениях.
-- Новые понятия: онтология, гносеология, диалектика, метафизика, мировоззрение, категория, принцип, причинность,
-- необходимость, действительность, материализм, идеализм, экзистенциализм, аксиология, философская антропология,
-- монизм, дуализм и феноменология. Метка строк — world:philosophy/60.
-- Сведения: Большая российская энциклопедия, статьи «Онтология», «Гносеология», «Диалектика», «Метафизика»,
-- «Мировоззрение», «Категория», «Причинность», «Материализм», «Идеализм», «Экзистенциализм», «Аксиология»,
-- «Философская антропология», «Монизм», «Дуализм», «Феноменология»; учебник обществознания для средней школы.

DELETE FROM rita_concept WHERE source = 'world:philosophy/60';
DELETE FROM rita_relation WHERE source = 'world:philosophy/60';
DELETE FROM rita_essence WHERE source = 'world:philosophy/60';
DELETE FROM rita_domain_member WHERE source = 'world:philosophy/60';
DELETE FROM rita_sense WHERE source = 'world:philosophy/60';

REPLACE INTO rita_sense (lemma, n, concept, class, register, status, source, note_ru) VALUES
  ('мировоззрение', 1, 'obj:worldview', 'object', 'common', 'kb', 'world:philosophy/60', NULL);

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:ontology', 'object', 'онтология', '', '', 'f', 'kb', 'world:philosophy/60', 'kb', NULL),
  ('obj:epistemology', 'object', 'гносеология', '', '', 'f', 'kb', 'world:philosophy/60', 'kb', NULL),
  ('obj:dialectics', 'object', 'диалектика', '', '', 'f', 'kb', 'world:philosophy/60', 'kb', NULL),
  ('obj:metaphysics', 'object', 'метафизика', '', '', 'f', 'kb', 'world:philosophy/60', 'kb', NULL),
  ('obj:worldview', 'object', 'мировоззрение', '', '', 'n', 'kb', 'world:philosophy/60', 'kb', NULL),
  ('obj:category', 'object', 'категория', '', '', 'f', 'kb', 'world:philosophy/60', 'kb', NULL),
  ('obj:principle', 'object', 'принцип', '', '', 'm', 'kb', 'world:philosophy/60', 'kb', NULL),
  ('obj:causality', 'object', 'причинность', '', '', 'f', 'kb', 'world:philosophy/60', 'kb', NULL),
  ('obj:necessity', 'object', 'необходимость', '', '', 'f', 'kb', 'world:philosophy/60', 'kb', NULL),
  ('obj:actuality', 'object', 'действительность', '', '', 'f', 'kb', 'world:philosophy/60', 'kb', NULL),
  ('obj:materialism', 'object', 'материализм', '', '', 'm', 'kb', 'world:philosophy/60', 'kb', NULL),
  ('obj:idealism', 'object', 'идеализм', '', '', 'm', 'kb', 'world:philosophy/60', 'kb', NULL),
  ('obj:existentialism', 'object', 'экзистенциализм', '', '', 'm', 'kb', 'world:philosophy/60', 'kb', NULL),
  ('obj:axiology', 'object', 'аксиология', '', '', 'f', 'kb', 'world:philosophy/60', 'kb', NULL),
  ('obj:anthropology_phil', 'object', 'антропология', 'философский', '', 'f', 'kb', 'world:philosophy/60', 'kb', NULL),
  ('obj:monism', 'object', 'монизм', '', '', 'm', 'kb', 'world:philosophy/60', 'kb', NULL),
  ('obj:dualism', 'object', 'дуализм', '', '', 'm', 'kb', 'world:philosophy/60', 'kb', NULL),
  ('obj:phenomenology', 'object', 'феноменология', '', '', 'f', 'kb', 'world:philosophy/60', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:ontology', 'is_a', 'obj:philosophy', NULL, 1, 'kb', 'world:philosophy/60', 'kb'),
  ('obj:epistemology', 'is_a', 'obj:philosophy', NULL, 1, 'kb', 'world:philosophy/60', 'kb'),
  ('obj:dialectics', 'is_a', 'obj:philosophy', NULL, 1, 'kb', 'world:philosophy/60', 'kb'),
  ('obj:metaphysics', 'is_a', 'obj:philosophy', NULL, 1, 'kb', 'world:philosophy/60', 'kb'),
  ('obj:worldview', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/60', 'kb'),
  ('obj:category', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/60', 'kb'),
  ('obj:principle', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/60', 'kb'),
  ('obj:causality', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/60', 'kb'),
  ('obj:necessity', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/60', 'kb'),
  ('obj:actuality', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/60', 'kb'),
  ('obj:materialism', 'is_a', 'obj:philosophy', NULL, 1, 'kb', 'world:philosophy/60', 'kb'),
  ('obj:idealism', 'is_a', 'obj:philosophy', NULL, 1, 'kb', 'world:philosophy/60', 'kb'),
  ('obj:existentialism', 'is_a', 'obj:philosophy', NULL, 1, 'kb', 'world:philosophy/60', 'kb'),
  ('obj:axiology', 'is_a', 'obj:philosophy', NULL, 1, 'kb', 'world:philosophy/60', 'kb'),
  ('obj:anthropology_phil', 'is_a', 'obj:philosophy', NULL, 1, 'kb', 'world:philosophy/60', 'kb'),
  ('obj:monism', 'is_a', 'obj:philosophy', NULL, 1, 'kb', 'world:philosophy/60', 'kb'),
  ('obj:dualism', 'is_a', 'obj:philosophy', NULL, 1, 'kb', 'world:philosophy/60', 'kb'),
  ('obj:phenomenology', 'is_a', 'obj:philosophy', NULL, 1, 'kb', 'world:philosophy/60', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:ontology', 1, 'essential', 'is_a', 'obj:philosophy', 'онтология — раздел философии, изучающий бытие и наиболее общие основания существующего', 'world:philosophy/60'),
  ('obj:ontology', 2, 'fact', 'fact', '', 'Онтология рассматривает вопросы о том, что существует и в каких формах оно существует.', 'world:philosophy/60'),
  ('obj:epistemology', 1, 'essential', 'is_a', 'obj:philosophy', 'гносеология — раздел философии, изучающий возможности, источники и границы познания', 'world:philosophy/60'),
  ('obj:epistemology', 2, 'fact', 'fact', '', 'Гносеология сопоставляет чувственный опыт, мышление и проверку знания.', 'world:philosophy/60'),
  ('obj:dialectics', 1, 'essential', 'is_a', 'obj:philosophy', 'диалектика — способ рассуждения о развитии через взаимосвязь и противоречия', 'world:philosophy/60'),
  ('obj:dialectics', 2, 'fact', 'fact', '', 'Диалектика рассматривает явления не изолированно, а в изменении и связи с другими явлениями.', 'world:philosophy/60'),
  ('obj:metaphysics', 1, 'essential', 'is_a', 'obj:philosophy', 'метафизика — раздел философии, исследующий наиболее общие основания и предельные принципы бытия', 'world:philosophy/60'),
  ('obj:metaphysics', 2, 'fact', 'fact', '', 'Метафизика задаёт вопросы о первых основаниях мира, которые нельзя свести к описанию одного опыта.', 'world:philosophy/60'),
  ('obj:worldview', 1, 'essential', 'is_a', 'obj:notion', 'мировоззрение — целостная система общих представлений человека о мире и своём месте в нём', 'world:philosophy/60'),
  ('obj:worldview', 2, 'fact', 'fact', '', 'Мировоззрение складывается из знаний, ценностей и убеждений и влияет на выбор поступков.', 'world:philosophy/60'),
  ('obj:category', 1, 'essential', 'is_a', 'obj:notion', 'категория — наиболее общее понятие, которое упорядочивает описание действительности', 'world:philosophy/60'),
  ('obj:category', 2, 'fact', 'fact', '', 'К философским категориям относят бытие, качество, количество, отношение и возможность.', 'world:philosophy/60'),
  ('obj:principle', 1, 'essential', 'is_a', 'obj:notion', 'принцип — общее исходное положение, которым руководствуются в рассуждении или деятельности', 'world:philosophy/60'),
  ('obj:principle', 2, 'fact', 'fact', '', 'Принцип задаёт направление рассуждения, но его применение требует учёта конкретных условий.', 'world:philosophy/60'),
  ('obj:causality', 1, 'essential', 'is_a', 'obj:notion', 'причинность — связь, при которой одно явление порождает или изменяет другое', 'world:philosophy/60'),
  ('obj:causality', 2, 'fact', 'fact', '', 'Причинность отличают от простой последовательности событий: событие после причины должно быть связано с ней.', 'world:philosophy/60'),
  ('obj:necessity', 1, 'essential', 'is_a', 'obj:notion', 'необходимость — связь или возможность, при которой событие должно произойти при данных условиях', 'world:philosophy/60'),
  ('obj:necessity', 2, 'fact', 'fact', '', 'Необходимость в философии сопоставляют со случайностью как другим способом связи событий.', 'world:philosophy/60'),
  ('obj:actuality', 1, 'essential', 'is_a', 'obj:notion', 'действительность — существующее состояние мира во всей его конкретности и изменчивости', 'world:philosophy/60'),
  ('obj:actuality', 2, 'fact', 'fact', '', 'Действительность включает то, что уже существует, в отличие от одной возможности.', 'world:philosophy/60'),
  ('obj:materialism', 1, 'essential', 'is_a', 'obj:philosophy', 'материализм — философское направление, считающее материю первичной по отношению к сознанию', 'world:philosophy/60'),
  ('obj:materialism', 2, 'fact', 'fact', '', 'Материализм объясняет сознание как связанное с материальным миром и деятельностью человека.', 'world:philosophy/60'),
  ('obj:idealism', 1, 'essential', 'is_a', 'obj:philosophy', 'идеализм — философское направление, считающее идеальное или духовное первичным в объяснении мира', 'world:philosophy/60'),
  ('obj:idealism', 2, 'fact', 'fact', '', 'В философии различают объективный и субъективный идеализм.', 'world:philosophy/60'),
  ('obj:existentialism', 1, 'essential', 'is_a', 'obj:philosophy', 'экзистенциализм — философское направление, исследующее существование человека, свободу выбора и ответственность', 'world:philosophy/60'),
  ('obj:existentialism', 2, 'fact', 'fact', '', 'Экзистенциализм рассматривает личный выбор человека в ситуации неопределённости.', 'world:philosophy/60'),
  ('obj:axiology', 1, 'essential', 'is_a', 'obj:philosophy', 'аксиология — раздел философии, изучающий ценности, их виды и основания оценки', 'world:philosophy/60'),
  ('obj:axiology', 2, 'fact', 'fact', '', 'Аксиология исследует нравственные, эстетические и познавательные ценности.', 'world:philosophy/60'),
  ('obj:anthropology_phil', 1, 'essential', 'is_a', 'obj:philosophy', 'философская антропология — раздел философии, изучающий человека и его положение в мире', 'world:philosophy/60'),
  ('obj:anthropology_phil', 2, 'fact', 'fact', '', 'Философская антропология рассматривает человека как природное, общественное и сознательное существо.', 'world:philosophy/60'),
  ('obj:monism', 1, 'essential', 'is_a', 'obj:philosophy', 'монизм — философское учение, объясняющее мир одним первоначалом или основой', 'world:philosophy/60'),
  ('obj:monism', 2, 'fact', 'fact', '', 'Монизм может считать такой основой материю, дух или другое первоначало.', 'world:philosophy/60'),
  ('obj:dualism', 1, 'essential', 'is_a', 'obj:philosophy', 'дуализм — философское учение, объясняющее мир двумя независимыми началами', 'world:philosophy/60'),
  ('obj:dualism', 2, 'fact', 'fact', '', 'В философии сознания дуализм часто различает материальное тело и нематериальное сознание.', 'world:philosophy/60'),
  ('obj:phenomenology', 1, 'essential', 'is_a', 'obj:philosophy', 'феноменология — философское направление, описывающее сознательный опыт и явления так, как они даны переживанию', 'world:philosophy/60'),
  ('obj:phenomenology', 2, 'fact', 'fact', '', 'Феноменология стремится описывать структуру опыта до объяснения его внешними теориями.', 'world:philosophy/60');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.philosophy', 'obj:ontology', 'world:philosophy/60'),
  ('dom:science.philosophy', 'obj:epistemology', 'world:philosophy/60'),
  ('dom:science.philosophy', 'obj:dialectics', 'world:philosophy/60'),
  ('dom:science.philosophy', 'obj:metaphysics', 'world:philosophy/60'),
  ('dom:science.philosophy', 'obj:worldview', 'world:philosophy/60'),
  ('dom:science.philosophy', 'obj:category', 'world:philosophy/60'),
  ('dom:science.philosophy', 'obj:principle', 'world:philosophy/60'),
  ('dom:science.philosophy', 'obj:causality', 'world:philosophy/60'),
  ('dom:science.philosophy', 'obj:necessity', 'world:philosophy/60'),
  ('dom:science.philosophy', 'obj:actuality', 'world:philosophy/60'),
  ('dom:science.philosophy', 'obj:materialism', 'world:philosophy/60'),
  ('dom:science.philosophy', 'obj:idealism', 'world:philosophy/60'),
  ('dom:science.philosophy', 'obj:existentialism', 'world:philosophy/60'),
  ('dom:science.philosophy', 'obj:axiology', 'world:philosophy/60'),
  ('dom:science.philosophy', 'obj:anthropology_phil', 'world:philosophy/60'),
  ('dom:science.philosophy', 'obj:monism', 'world:philosophy/60'),
  ('dom:science.philosophy', 'obj:dualism', 'world:philosophy/60'),
  ('dom:science.philosophy', 'obj:phenomenology', 'world:philosophy/60');
