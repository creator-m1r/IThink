-- Психология: новые базовые понятия психики, поведения, личности и общения.
-- Суть и факты — общепринятые сведения; метка строк — world:psychology/60.
-- Источники: Большая российская энциклопедия, статьи «Психика», «Личность»,
-- «Поведение», «Ощущение», «Способности», «Эмпатия»; учебник общей психологии.

DELETE FROM rita_concept WHERE source = 'world:psychology/60';
DELETE FROM rita_relation WHERE source = 'world:psychology/60';
DELETE FROM rita_essence WHERE source = 'world:psychology/60';
DELETE FROM rita_domain_member WHERE source = 'world:psychology/60';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:psyche', 'object', 'психика', '', '', 'f', 'kb', 'world:psychology/60', 'kb', NULL),
  ('obj:behavior', 'object', 'поведение', '', '', 'n', 'kb', 'world:psychology/60', 'kb', NULL),
  ('obj:personality', 'object', 'личность', '', '', 'f', 'kb', 'world:psychology/60', 'kb', NULL),
  ('obj:sensation', 'object', 'ощущение', '', '', 'n', 'kb', 'world:psychology/60', 'kb', NULL),
  ('obj:mental_image', 'object', 'образ', 'психический', '', 'm', 'kb', 'world:psychology/60', 'kb', NULL),
  ('obj:decision', 'object', 'решение', '', '', 'n', 'kb', 'world:psychology/60', 'kb', NULL),
  ('obj:aptitude', 'object', 'способность', '', '', 'f', 'kb', 'world:psychology/60', 'kb', NULL),
  ('obj:giftedness', 'object', 'одарённость', '', '', 'f', 'kb', 'world:psychology/60', 'kb', NULL),
  ('obj:socialization', 'object', 'социализация', '', '', 'f', 'kb', 'world:psychology/60', 'kb', NULL),
  ('obj:communication', 'object', 'общение', '', '', 'n', 'kb', 'world:psychology/60', 'kb', NULL),
  ('obj:dream', 'object', 'сновидение', '', '', 'n', 'kb', 'world:psychology/60', 'kb', NULL),
  ('obj:subconscious', 'object', 'подсознание', '', '', 'n', 'kb', 'world:psychology/60', 'kb', NULL),
  ('obj:association', 'object', 'ассоциация', '', '', 'f', 'kb', 'world:psychology/60', 'kb', NULL),
  ('obj:development', 'object', 'развитие', '', '', 'n', 'kb', 'world:psychology/60', 'kb', NULL),
  ('obj:frustration', 'object', 'фрустрация', '', '', 'f', 'kb', 'world:psychology/60', 'kb', NULL),
  ('obj:empathy', 'object', 'эмпатия', '', '', 'f', 'kb', 'world:psychology/60', 'kb', NULL),
  ('obj:adaptation', 'object', 'адаптация', '', '', 'f', 'kb', 'world:psychology/60', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:psyche', 'is_a', 'obj:inner_world', NULL, 1, 'kb', 'world:psychology/60', 'kb'),
  ('obj:behavior', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:psychology/60', 'kb'),
  ('obj:personality', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:psychology/60', 'kb'),
  ('obj:sensation', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:psychology/60', 'kb'),
  ('obj:mental_image', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:psychology/60', 'kb'),
  ('obj:decision', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:psychology/60', 'kb'),
  ('obj:aptitude', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:psychology/60', 'kb'),
  ('obj:giftedness', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:psychology/60', 'kb'),
  ('obj:socialization', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:psychology/60', 'kb'),
  ('obj:communication', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:psychology/60', 'kb'),
  ('obj:dream', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:psychology/60', 'kb'),
  ('obj:subconscious', 'is_a', 'obj:inner_world', NULL, 1, 'kb', 'world:psychology/60', 'kb'),
  ('obj:association', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:psychology/60', 'kb'),
  ('obj:development', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:psychology/60', 'kb'),
  ('obj:frustration', 'is_a', 'obj:mood_state', NULL, 1, 'kb', 'world:psychology/60', 'kb'),
  ('obj:empathy', 'is_a', 'obj:feeling', NULL, 1, 'kb', 'world:psychology/60', 'kb'),
  ('obj:adaptation', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:psychology/60', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:psyche', 1, 'essential', 'is_a', 'obj:inner_world', 'психика — способность живого существа отражать мир, переживать его и регулировать своё поведение', 'world:psychology/60'),
  ('obj:psyche', 2, 'fact', 'fact', '', 'Психика человека формируется и изменяется в деятельности и общении.', 'world:psychology/60'),
  ('obj:behavior', 1, 'essential', 'is_a', 'obj:activity', 'поведение — система действий человека или животного во взаимодействии с окружающей средой', 'world:psychology/60'),
  ('obj:behavior', 2, 'fact', 'fact', '', 'Поведение зависит от потребностей, целей, ситуации и прошлого опыта.', 'world:psychology/60'),
  ('obj:personality', 1, 'essential', 'is_a', 'prop:property', 'личность — человек как носитель устойчивых психологических свойств, целей и отношений', 'world:psychology/60'),
  ('obj:personality', 2, 'fact', 'fact', '', 'Личность формируется в обществе и проявляется в деятельности и общении.', 'world:psychology/60'),
  ('obj:sensation', 1, 'essential', 'is_a', 'obj:activity', 'ощущение — психический процесс отражения отдельных свойств предмета при непосредственном воздействии на органы чувств', 'world:psychology/60'),
  ('obj:sensation', 2, 'fact', 'fact', '', 'Ощущения дают сведения о цвете, звуке, температуре и других свойствах предметов.', 'world:psychology/60'),
  ('obj:mental_image', 1, 'essential', 'is_a', 'obj:notion', 'психический образ — целостное представление о предмете или событии в сознании', 'world:psychology/60'),
  ('obj:mental_image', 2, 'fact', 'fact', '', 'Психический образ может сохраняться после того, как предмет перестал действовать на органы чувств.', 'world:psychology/60'),
  ('obj:decision', 1, 'essential', 'is_a', 'obj:activity', 'решение — выбор одного действия или варианта из нескольких возможных', 'world:psychology/60'),
  ('obj:decision', 2, 'fact', 'fact', '', 'Решение обычно опирается на цель, сведения о ситуации и оценку возможных последствий.', 'world:psychology/60'),
  ('obj:aptitude', 1, 'essential', 'is_a', 'prop:property', 'способность — индивидуальное свойство, от которого зависит успешность выполнения деятельности', 'world:psychology/60'),
  ('obj:aptitude', 2, 'fact', 'fact', '', 'Способности развиваются в деятельности и не сводятся к уже имеющимся знаниям и навыкам.', 'world:psychology/60'),
  ('obj:giftedness', 1, 'essential', 'is_a', 'prop:property', 'одарённость — сочетание способностей, которое позволяет особенно успешно выполнять деятельность', 'world:psychology/60'),
  ('obj:giftedness', 2, 'fact', 'fact', '', 'Одарённость проявляется в определённой области и может развиваться при обучении и практике.', 'world:psychology/60'),
  ('obj:socialization', 1, 'essential', 'is_a', 'obj:activity', 'социализация — усвоение человеком норм, ценностей и способов поведения, принятых в обществе', 'world:psychology/60'),
  ('obj:socialization', 2, 'fact', 'fact', '', 'Социализация продолжается на протяжении жизни и происходит в общении и деятельности.', 'world:psychology/60'),
  ('obj:communication', 1, 'essential', 'is_a', 'obj:activity', 'общение — взаимодействие людей, в котором они обмениваются сведениями, чувствами и действиями', 'world:psychology/60'),
  ('obj:communication', 2, 'fact', 'fact', '', 'Общение бывает непосредственным и опосредованным, устным и письменным.', 'world:psychology/60'),
  ('obj:dream', 1, 'essential', 'is_a', 'obj:activity', 'сновидение — переживаемая во время сна последовательность образов, мыслей и чувств', 'world:psychology/60'),
  ('obj:dream', 2, 'fact', 'fact', '', 'Сновидения чаще всего вспоминаются сразу после пробуждения и затем быстро забываются.', 'world:psychology/60'),
  ('obj:subconscious', 1, 'essential', 'is_a', 'obj:inner_world', 'подсознание — психические процессы и состояния, которые не осознаются человеком в данный момент', 'world:psychology/60'),
  ('obj:subconscious', 2, 'fact', 'fact', '', 'Подсознательные процессы могут влиять на переживания и поведение человека.', 'world:psychology/60'),
  ('obj:association', 1, 'essential', 'is_a', 'obj:notion', 'ассоциация — связь между психическими явлениями, из-за которой одно из них вызывает другое', 'world:psychology/60'),
  ('obj:association', 2, 'fact', 'fact', '', 'Ассоциации могут возникать по сходству, контрасту или близости событий во времени.', 'world:psychology/60'),
  ('obj:development', 1, 'essential', 'is_a', 'obj:process', 'развитие — процесс закономерного изменения психики и поведения в течение жизни', 'world:psychology/60'),
  ('obj:development', 2, 'fact', 'fact', '', 'Психическое развитие связано с созреванием организма, обучением, деятельностью и общением.', 'world:psychology/60'),
  ('obj:frustration', 1, 'essential', 'is_a', 'obj:mood_state', 'фрустрация — состояние напряжения и переживания из-за невозможности достичь значимой цели', 'world:psychology/60'),
  ('obj:frustration', 2, 'fact', 'fact', '', 'Сила фрустрации зависит от значимости цели и от того, насколько непреодолимым кажется препятствие.', 'world:psychology/60'),
  ('obj:empathy', 1, 'essential', 'is_a', 'obj:feeling', 'эмпатия — способность понимать переживания другого человека и откликаться на них', 'world:psychology/60'),
  ('obj:empathy', 2, 'fact', 'fact', '', 'Эмпатия помогает учитывать состояние другого человека в общении.', 'world:psychology/60'),
  ('obj:adaptation', 1, 'essential', 'is_a', 'obj:process', 'адаптация — процесс приспособления психики и поведения к изменившимся условиям', 'world:psychology/60'),
  ('obj:adaptation', 2, 'fact', 'fact', '', 'Адаптация может включать изменение поведения и освоение новых способов действия.', 'world:psychology/60');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.psychology', 'obj:psyche', 'world:psychology/60'),
  ('dom:science.psychology', 'obj:behavior', 'world:psychology/60'),
  ('dom:science.psychology', 'obj:personality', 'world:psychology/60'),
  ('dom:science.psychology', 'obj:sensation', 'world:psychology/60'),
  ('dom:science.psychology', 'obj:mental_image', 'world:psychology/60'),
  ('dom:science.psychology', 'obj:decision', 'world:psychology/60'),
  ('dom:science.psychology', 'obj:aptitude', 'world:psychology/60'),
  ('dom:science.psychology', 'obj:giftedness', 'world:psychology/60'),
  ('dom:science.psychology', 'obj:self_awareness', 'world:psychology/60'),
  ('dom:science.psychology', 'obj:socialization', 'world:psychology/60'),
  ('dom:science.psychology', 'obj:communication', 'world:psychology/60'),
  ('dom:science.psychology', 'obj:dream', 'world:psychology/60'),
  ('dom:science.psychology', 'obj:subconscious', 'world:psychology/60'),
  ('dom:science.psychology', 'obj:association', 'world:psychology/60'),
  ('dom:science.psychology', 'obj:development', 'world:psychology/60'),
  ('dom:science.psychology', 'obj:frustration', 'world:psychology/60'),
  ('dom:science.psychology', 'obj:empathy', 'world:psychology/60'),
  ('dom:science.psychology', 'obj:adaptation', 'world:psychology/60');
