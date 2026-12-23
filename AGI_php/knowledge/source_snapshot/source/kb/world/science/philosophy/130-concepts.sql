-- Философия, задача 130: логические формы, понятия анализа и философские направления.
-- Источники: Большая российская энциклопедия, статьи «Антиномия», «Софизм», «Силлогизм»,
-- «Суждение», «Метод», «Интерпретация», «Аналитическая философия», «Критический рационализм»,
-- «Неоплатонизм» и «Конфуцианство»; учебник обществознания и учебник логики.
-- Метка строк — world:philosophy/130.

DELETE FROM rita_concept WHERE source = 'world:philosophy/130';
DELETE FROM rita_relation WHERE source = 'world:philosophy/130';
DELETE FROM rita_essence WHERE source = 'world:philosophy/130';
DELETE FROM rita_domain_member WHERE source = 'world:philosophy/130';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:antinomy', 'object', 'антиномия', '', '', 'f', 'kb', 'world:philosophy/130', 'kb', NULL),
  ('obj:sophism', 'object', 'софизм', '', '', 'm', 'kb', 'world:philosophy/130', 'kb', NULL),
  ('obj:syllogism_phil', 'object', 'силлогизм', '', '', 'm', 'kb', 'world:philosophy/130', 'kb', NULL),
  ('obj:judgment_phil', 'object', 'суждение', '', '', 'n', 'kb', 'world:philosophy/130', 'kb', NULL),
  ('obj:method_phil', 'object', 'метод', 'философский', '', 'm', 'kb', 'world:philosophy/130', 'kb', NULL),
  ('obj:theory_phil', 'object', 'теория', 'философский', '', 'f', 'kb', 'world:philosophy/130', 'kb', NULL),
  ('obj:practice_phil', 'object', 'практика', 'общественный', '', 'f', 'kb', 'world:philosophy/130', 'kb', NULL),
  ('obj:interpretation_phil', 'object', 'интерпретация', '', '', 'f', 'kb', 'world:philosophy/130', 'kb', NULL),
  ('obj:philosophical_subject', 'object', 'субъект', 'философский', '', 'm', 'kb', 'world:philosophy/130', 'kb', NULL),
  ('obj:philosophical_object', 'object', 'объект', 'философский', '', 'm', 'kb', 'world:philosophy/130', 'kb', NULL),
  ('obj:universality_phil', 'object', 'всеобщность', '', '', 'f', 'kb', 'world:philosophy/130', 'kb', NULL),
  ('obj:particularity_phil', 'object', 'особенность', '', '', 'f', 'kb', 'world:philosophy/130', 'kb', NULL),
  ('obj:analytical_philosophy', 'object', 'философия', 'аналитический', '', 'f', 'kb', 'world:philosophy/130', 'kb', NULL),
  ('obj:critical_rationalism', 'object', 'рационализм', 'критический', '', 'm', 'kb', 'world:philosophy/130', 'kb', NULL),
  ('obj:neoplatonism', 'object', 'неоплатонизм', '', '', 'm', 'kb', 'world:philosophy/130', 'kb', NULL),
  ('obj:confucianism', 'object', 'конфуцианство', '', '', 'n', 'kb', 'world:philosophy/130', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:antinomy', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/130', 'kb'),
  ('obj:sophism', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/130', 'kb'),
  ('obj:syllogism_phil', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/130', 'kb'),
  ('obj:judgment_phil', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/130', 'kb'),
  ('obj:method_phil', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/130', 'kb'),
  ('obj:theory_phil', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/130', 'kb'),
  ('obj:practice_phil', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/130', 'kb'),
  ('obj:interpretation_phil', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/130', 'kb'),
  ('obj:philosophical_subject', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/130', 'kb'),
  ('obj:philosophical_object', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/130', 'kb'),
  ('obj:universality_phil', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/130', 'kb'),
  ('obj:particularity_phil', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/130', 'kb'),
  ('obj:analytical_philosophy', 'is_a', 'obj:philosophy', NULL, 1, 'kb', 'world:philosophy/130', 'kb'),
  ('obj:critical_rationalism', 'is_a', 'obj:philosophy', NULL, 1, 'kb', 'world:philosophy/130', 'kb'),
  ('obj:neoplatonism', 'is_a', 'obj:philosophy', NULL, 1, 'kb', 'world:philosophy/130', 'kb'),
  ('obj:confucianism', 'is_a', 'obj:philosophy', NULL, 1, 'kb', 'world:philosophy/130', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:antinomy', 1, 'essential', 'is_a', 'obj:notion', 'антиномия — рассуждение, в котором одинаково обоснованно получают два противоречащих друг другу вывода', 'world:philosophy/130'),
  ('obj:sophism', 1, 'essential', 'is_a', 'obj:notion', 'софизм — рассуждение, намеренно использующее внешне убедительную, но ошибочную аргументацию', 'world:philosophy/130'),
  ('obj:syllogism_phil', 1, 'essential', 'is_a', 'obj:notion', 'силлогизм — умозаключение, в котором из двух связанных посылок получают заключение', 'world:philosophy/130'),
  ('obj:judgment_phil', 1, 'essential', 'is_a', 'obj:notion', 'суждение — мысль, в которой что-либо утверждается или отрицается о предмете', 'world:philosophy/130'),
  ('obj:method_phil', 1, 'essential', 'is_a', 'obj:notion', 'философский метод — способ последовательного рассуждения и исследования общих оснований явлений', 'world:philosophy/130'),
  ('obj:theory_phil', 1, 'essential', 'is_a', 'obj:notion', 'философская теория — система связанных понятий и утверждений, объясняющая общий круг явлений', 'world:philosophy/130'),
  ('obj:practice_phil', 1, 'essential', 'is_a', 'obj:notion', 'общественная практика — деятельность людей, в которой изменяются общество и отношения с миром', 'world:philosophy/130'),
  ('obj:interpretation_phil', 1, 'essential', 'is_a', 'obj:notion', 'интерпретация — истолкование смысла текста, действия или другого явления', 'world:philosophy/130'),
  ('obj:philosophical_subject', 1, 'essential', 'is_a', 'obj:notion', 'философский субъект — тот, кто познаёт, мыслит и действует в отношении мира', 'world:philosophy/130'),
  ('obj:philosophical_object', 1, 'essential', 'is_a', 'obj:notion', 'философский объект — то, на что направлены познание, мышление или действие субъекта', 'world:philosophy/130'),
  ('obj:universality_phil', 1, 'essential', 'is_a', 'obj:notion', 'всеобщность — признак, относящийся ко всем предметам данного рода или ко всей области явлений', 'world:philosophy/130'),
  ('obj:particularity_phil', 1, 'essential', 'is_a', 'obj:notion', 'особенность — признак, отличающий отдельный предмет или группу от других предметов того же рода', 'world:philosophy/130'),
  ('obj:analytical_philosophy', 1, 'essential', 'is_a', 'obj:philosophy', 'аналитическая философия — направление, использующее логический и языковой анализ для прояснения философских проблем', 'world:philosophy/130'),
  ('obj:critical_rationalism', 1, 'essential', 'is_a', 'obj:philosophy', 'критический рационализм — направление, считающее проверяемую критикой ошибочность условием развития знания', 'world:philosophy/130'),
  ('obj:neoplatonism', 1, 'essential', 'is_a', 'obj:philosophy', 'неоплатонизм — философское направление поздней античности, объясняющее многообразие мира через исходящее из единого начало', 'world:philosophy/130'),
  ('obj:confucianism', 1, 'essential', 'is_a', 'obj:philosophy', 'конфуцианство — философско-этическое учение, связывающее порядок общества с воспитанием, ритуалом и нравственным отношением', 'world:philosophy/130');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.philosophy', 'obj:antinomy', 'world:philosophy/130'),
  ('dom:science.philosophy', 'obj:sophism', 'world:philosophy/130'),
  ('dom:science.philosophy', 'obj:syllogism_phil', 'world:philosophy/130'),
  ('dom:science.philosophy', 'obj:judgment_phil', 'world:philosophy/130'),
  ('dom:science.philosophy', 'obj:method_phil', 'world:philosophy/130'),
  ('dom:science.philosophy', 'obj:theory_phil', 'world:philosophy/130'),
  ('dom:science.philosophy', 'obj:practice_phil', 'world:philosophy/130'),
  ('dom:science.philosophy', 'obj:interpretation_phil', 'world:philosophy/130'),
  ('dom:science.philosophy', 'obj:philosophical_subject', 'world:philosophy/130'),
  ('dom:science.philosophy', 'obj:philosophical_object', 'world:philosophy/130'),
  ('dom:science.philosophy', 'obj:universality_phil', 'world:philosophy/130'),
  ('dom:science.philosophy', 'obj:particularity_phil', 'world:philosophy/130'),
  ('dom:science.philosophy', 'obj:analytical_philosophy', 'world:philosophy/130'),
  ('dom:science.philosophy', 'obj:critical_rationalism', 'world:philosophy/130'),
  ('dom:science.philosophy', 'obj:neoplatonism', 'world:philosophy/130'),
  ('dom:science.philosophy', 'obj:confucianism', 'world:philosophy/130');
