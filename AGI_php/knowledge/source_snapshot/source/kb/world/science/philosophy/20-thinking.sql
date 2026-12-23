-- Философия, задача 20: как философы думают — сомнение, аргумент, вывод, умозаключение, посылка, гипотеза,
-- опровержение, контрпример, определение, рефлексия, предположение, парадокс. Понятия задачи 10 (философский вопрос,
-- сократический диалог) уже есть: здесь к ним добавлены связи, а доказательство взято у математики (obj:proof) и
-- сделано членом области. Суть нейтральна, без религии и политики; школы мысли упоминаются без выбора «правильной».
-- Метка строк — world:philosophy/20. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Сомнение», «Аргумент», «Умозаключение», «Гипотеза»,
-- «Опровержение», «Определение», «Рефлексия», «Парадокс», «Логика»; учебник логики для средней школы.

DELETE FROM rita_concept WHERE source = 'world:philosophy/20';
DELETE FROM rita_relation WHERE source = 'world:philosophy/20';
DELETE FROM rita_essence WHERE source = 'world:philosophy/20';
DELETE FROM rita_domain_member WHERE source = 'world:philosophy/20';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:doubt', 'object', 'сомнение', '', '', 'n', 'kb', 'world:philosophy/20', 'kb', NULL),
  ('obj:argument_phil', 'object', 'аргумент', '', '', 'm', 'kb', 'world:philosophy/20', 'kb', NULL),
  ('obj:conclusion', 'object', 'вывод', '', '', 'm', 'kb', 'world:philosophy/20', 'kb', NULL),
  ('obj:inference', 'object', 'умозаключение', '', '', 'n', 'kb', 'world:philosophy/20', 'kb', NULL),
  ('obj:premise', 'object', 'посылка', '', '', 'f', 'kb', 'world:philosophy/20', 'kb', NULL),
  ('obj:hypothesis', 'object', 'гипотеза', '', '', 'f', 'kb', 'world:philosophy/20', 'kb', NULL),
  ('obj:refutation', 'object', 'опровержение', '', '', 'n', 'kb', 'world:philosophy/20', 'kb', NULL),
  ('obj:counterexample', 'object', 'контрпример', '', '', 'm', 'kb', 'world:philosophy/20', 'kb', NULL),
  ('obj:definition_phil', 'object', 'определение', '', '', 'n', 'kb', 'world:philosophy/20', 'kb', NULL),
  ('obj:reflection_phil', 'object', 'рефлексия', '', '', 'f', 'kb', 'world:philosophy/20', 'kb', NULL),
  ('obj:assumption', 'object', 'предположение', '', '', 'n', 'kb', 'world:philosophy/20', 'kb', NULL),
  ('obj:paradox', 'object', 'парадокс', '', '', 'm', 'kb', 'world:philosophy/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:doubt', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/20', 'kb'),
  ('obj:argument_phil', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/20', 'kb'),
  ('obj:conclusion', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/20', 'kb'),
  ('obj:inference', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/20', 'kb'),
  ('obj:premise', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/20', 'kb'),
  ('obj:hypothesis', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/20', 'kb'),
  ('obj:refutation', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/20', 'kb'),
  ('obj:counterexample', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/20', 'kb'),
  ('obj:definition_phil', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/20', 'kb'),
  ('obj:reflection_phil', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/20', 'kb'),
  ('obj:assumption', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/20', 'kb'),
  ('obj:paradox', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:philosophy/20', 'kb'),
  ('obj:inference', 'has_part', 'obj:premise', NULL, 1, 'kb', 'world:philosophy/20', 'kb'),
  ('obj:inference', 'has_part', 'obj:conclusion', NULL, 2, 'kb', 'world:philosophy/20', 'kb'),
  ('obj:argument_phil', 'has_part', 'obj:premise', NULL, 1, 'kb', 'world:philosophy/20', 'kb'),
  ('obj:argument_phil', 'has_part', 'obj:conclusion', NULL, 2, 'kb', 'world:philosophy/20', 'kb'),
  ('obj:proof', 'has_part', 'obj:argument_phil', NULL, 1, 'kb', 'world:philosophy/20', 'kb'),
  ('obj:dialogue_method', 'has_part', 'obj:philosophical_question', NULL, 1, 'kb', 'world:philosophy/20', 'kb'),
  ('obj:doubt', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:philosophy/20', 'kb'),
  ('obj:argument_phil', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:philosophy/20', 'kb'),
  ('obj:conclusion', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:philosophy/20', 'kb'),
  ('obj:premise', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:philosophy/20', 'kb'),
  ('obj:inference', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:philosophy/20', 'kb'),
  ('obj:refutation', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:philosophy/20', 'kb'),
  ('obj:counterexample', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:philosophy/20', 'kb'),
  ('obj:assumption', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:philosophy/20', 'kb'),
  ('obj:paradox', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:philosophy/20', 'kb'),
  ('obj:definition_phil', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:philosophy/20', 'kb'),
  ('obj:reflection_phil', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:philosophy/20', 'kb'),
  ('obj:hypothesis', 'used_for', 'act:learn_new', NULL, 1, 'kb', 'world:philosophy/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:doubt', 1, 'essential', 'is_a', 'obj:notion', 'сомнение — состояние мысли, при котором человек не считает утверждение доказанным и ищет основания за и против', 'world:philosophy/20'),
  ('obj:doubt', 2, 'fact', 'fact', '', 'Сомнение как путь к знанию обсуждали уже античные скептики, а в новое время его сделал исходной точкой рассуждения Рене Декарт.', 'world:philosophy/20'),
  ('obj:argument_phil', 1, 'essential', 'is_a', 'obj:notion', 'аргумент — утверждение, которое приводят как основание для принятия другого утверждения', 'world:philosophy/20'),
  ('obj:argument_phil', 2, 'fact', 'fact', '', 'Аргумент опирается на посылки, а из них делают вывод.', 'world:philosophy/20'),
  ('obj:conclusion', 1, 'essential', 'is_a', 'obj:notion', 'вывод — суждение, которое получают из посылок по правилам рассуждения', 'world:philosophy/20'),
  ('obj:conclusion', 2, 'fact', 'fact', '', 'Вывод считают обоснованным, если он следует из посылок по правилам логики.', 'world:philosophy/20'),
  ('obj:inference', 1, 'essential', 'is_a', 'obj:notion', 'умозаключение — форма мышления, в которой из одного или нескольких суждений выводят новое суждение', 'world:philosophy/20'),
  ('obj:inference', 2, 'fact', 'fact', '', 'В логике различают дедуктивные и индуктивные умозаключения.', 'world:philosophy/20'),
  ('obj:premise', 1, 'essential', 'is_a', 'obj:notion', 'посылка — исходное суждение, из которого по правилам логики делают вывод', 'world:philosophy/20'),
  ('obj:premise', 2, 'fact', 'fact', '', 'Истинность посылок ещё не гарантирует истинности вывода: важно и то, следует ли вывод из них по правилам логики.', 'world:philosophy/20'),
  ('obj:hypothesis', 1, 'essential', 'is_a', 'obj:notion', 'гипотеза — предположение, которое выдвигают для объяснения явления и проверяют опытом или рассуждением', 'world:philosophy/20'),
  ('obj:hypothesis', 2, 'fact', 'fact', '', 'Гипотеза, подтверждённая многими проверками, может стать научной теорией.', 'world:philosophy/20'),
  ('obj:refutation', 1, 'essential', 'is_a', 'obj:notion', 'опровержение — рассуждение, которое показывает ложность или необоснованность утверждения', 'world:philosophy/20'),
  ('obj:refutation', 2, 'fact', 'fact', '', 'Опровержение не доказывает обратного утверждения: оно показывает лишь, что прежнее неверно.', 'world:philosophy/20'),
  ('obj:counterexample', 1, 'essential', 'is_a', 'obj:notion', 'контрпример — пример, который показывает, что общее утверждение неверно', 'world:philosophy/20'),
  ('obj:counterexample', 2, 'fact', 'fact', '', 'Одного контрпримера достаточно, чтобы опровергнуть общее утверждение.', 'world:philosophy/20'),
  ('obj:definition_phil', 1, 'essential', 'is_a', 'obj:notion', 'определение — объяснение значения понятия через другие понятия: в нём называют род и отличительные признаки', 'world:philosophy/20'),
  ('obj:definition_phil', 2, 'fact', 'fact', '', 'Определение не должно быть круглым: понятие нельзя определять через само себя.', 'world:philosophy/20'),
  ('obj:reflection_phil', 1, 'essential', 'is_a', 'obj:notion', 'рефлексия — обращение мысли к собственным основаниям, действиям и состояниям', 'world:philosophy/20'),
  ('obj:reflection_phil', 2, 'fact', 'fact', '', 'Понятие рефлексии развивали философы нового времени, в том числе Рене Декарт и Джон Локк.', 'world:philosophy/20'),
  ('obj:assumption', 1, 'essential', 'is_a', 'obj:notion', 'предположение — мысль, которую принимают без полного доказательства для дальнейшей проверки', 'world:philosophy/20'),
  ('obj:assumption', 2, 'fact', 'fact', '', 'Предположение проверяют рассуждением или опытом и по итогам принимают либо отвергают.', 'world:philosophy/20'),
  ('obj:paradox', 1, 'essential', 'is_a', 'obj:notion', 'парадокс — рассуждение, которое приводит к противоречию или к выводу, противоречащему очевидному', 'world:philosophy/20'),
  ('obj:paradox', 2, 'fact', 'fact', '', 'Некоторые парадоксы указывают на недостатки определений и потому полезны для науки.', 'world:philosophy/20');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.philosophy', 'obj:doubt', 'world:philosophy/20'),
  ('dom:science.philosophy', 'obj:argument_phil', 'world:philosophy/20'),
  ('dom:science.philosophy', 'obj:conclusion', 'world:philosophy/20'),
  ('dom:science.philosophy', 'obj:inference', 'world:philosophy/20'),
  ('dom:science.philosophy', 'obj:premise', 'world:philosophy/20'),
  ('dom:science.philosophy', 'obj:hypothesis', 'world:philosophy/20'),
  ('dom:science.philosophy', 'obj:refutation', 'world:philosophy/20'),
  ('dom:science.philosophy', 'obj:counterexample', 'world:philosophy/20'),
  ('dom:science.philosophy', 'obj:definition_phil', 'world:philosophy/20'),
  ('dom:science.philosophy', 'obj:reflection_phil', 'world:philosophy/20'),
  ('dom:science.philosophy', 'obj:assumption', 'world:philosophy/20'),
  ('dom:science.philosophy', 'obj:paradox', 'world:philosophy/20'),
  ('dom:science.philosophy', 'obj:proof', 'world:philosophy/20'),
  ('dom:science.philosophy', 'val:truth', 'world:philosophy/20');
