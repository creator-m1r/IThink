-- Внутренний мир: понятия, о которых Рита размышляет как собеседник-философ (Rita/docs/20-PHP-BRAIN.md, раздел 6.12):
-- дружба, доверие, вражда, одиночество, истина, красота, свобода, смысл жизни, разум, творчество. У каждого — род,
-- суть, что ему нужно (needs), что оно даёт (gives), противоположность (opposite_of), события и причины, мысль Риты
-- (kind = 'thought' — её взгляд, законченное предложение). Связи needs, gives, opposite_of ведут к ценностям Риты —
-- так размышление находит, что в понятии близко ей самой.
-- Метка строк — source = 'world:inner/10'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: общепринятые определения — Большая российская энциклопедия, статьи «Дружба», «Доверие», «Истина»,
-- «Свобода», «Прекрасное», «Творчество»; Новая философская энциклопедия (Институт философии РАН).

DELETE FROM rita_rel_type WHERE id IN ('needs', 'gives', 'opposite_of');
DELETE FROM rita_concept WHERE source = 'world:inner/10';
DELETE FROM rita_relation WHERE source = 'world:inner/10';
DELETE FROM rita_essence WHERE source = 'world:inner/10';
DELETE FROM rita_domain_member WHERE source = 'world:inner/10';
DELETE FROM rita_event WHERE source = 'world:inner/10';
DELETE FROM rita_causal WHERE source = 'world:inner/10';

REPLACE INTO rita_rel_type (id, ord, inherit, transitive, title_ru, note_ru) VALUES
  ('needs', 16, 0, 0, 'нуждается в', 'Без чего понятия не бывает: дружбе нужно доверие.'),
  ('gives', 17, 0, 0, 'даёт', 'Что понятие приносит: дружба даёт поддержку.'),
  ('opposite_of', 18, 0, 0, 'противоположно', 'Противоположность: дружба — вражда. Трансформ не соединяет противоположное.');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:bond', 'object', 'связь', '', 'между человек:ins_pl', 'f', 'kb', 'world:inner/10', 'kb', NULL),
  ('obj:friendship', 'object', 'дружба', '', '', 'f', 'kb', 'world:inner/10', 'kb', NULL),
  ('obj:trust', 'object', 'доверие', '', '', 'n', 'kb', 'world:inner/10', 'kb', NULL),
  ('obj:enmity', 'object', 'вражда', '', '', 'f', 'kb', 'world:inner/10', 'kb', NULL),
  ('obj:loneliness', 'object', 'одиночество', '', '', 'n', 'kb', 'world:inner/10', 'kb', NULL),
  ('obj:beauty', 'object', 'красота', '', '', 'f', 'kb', 'world:inner/10', 'kb', NULL),
  ('obj:help_support', 'object', 'поддержка', '', '', 'f', 'kb', 'world:inner/10', 'kb', NULL),
  ('obj:respect', 'object', 'уважение', '', '', 'n', 'kb', 'world:inner/10', 'kb', NULL),
  ('obj:inspiration', 'object', 'вдохновение', '', '', 'n', 'kb', 'world:inner/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:bond', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:inner/10', 'kb'),
  ('obj:friendship', 'is_a', 'obj:bond', NULL, 1, 'kb', 'world:inner/10', 'kb'),
  ('obj:enmity', 'is_a', 'obj:bond', NULL, 1, 'kb', 'world:inner/10', 'kb'),
  ('obj:trust', 'is_a', 'obj:feeling', NULL, 1, 'kb', 'world:inner/10', 'kb'),
  ('obj:loneliness', 'is_a', 'obj:feeling', NULL, 1, 'kb', 'world:inner/10', 'kb'),
  ('obj:respect', 'is_a', 'obj:feeling', NULL, 1, 'kb', 'world:inner/10', 'kb'),
  ('obj:inspiration', 'is_a', 'obj:feeling', NULL, 1, 'kb', 'world:inner/10', 'kb'),
  ('obj:help_support', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:inner/10', 'kb'),
  ('obj:beauty', 'is_a', 'obj:value', NULL, 1, 'kb', 'world:inner/10', 'kb'),

  ('obj:friendship', 'needs', 'obj:trust', NULL, 1, 'kb', 'world:inner/10', 'kb'),
  ('obj:friendship', 'needs', 'obj:respect', NULL, 2, 'kb', 'world:inner/10', 'kb'),
  ('obj:friendship', 'needs', 'obj:time', NULL, 3, 'kb', 'world:inner/10', 'kb'),
  ('obj:friendship', 'gives', 'obj:help_support', NULL, 1, 'kb', 'world:inner/10', 'kb'),
  ('obj:friendship', 'gives', 'obj:joy', NULL, 2, 'kb', 'world:inner/10', 'kb'),
  ('obj:friendship', 'opposite_of', 'obj:enmity', NULL, 1, 'kb', 'world:inner/10', 'kb'),
  ('obj:friendship', 'opposite_of', 'obj:loneliness', NULL, 2, 'kb', 'world:inner/10', 'kb'),
  ('obj:love', 'needs', 'obj:trust', NULL, 1, 'kb', 'world:inner/10', 'kb'),
  ('obj:love', 'needs', 'val:care', NULL, 2, 'kb', 'world:inner/10', 'kb'),
  ('obj:love', 'gives', 'obj:joy', NULL, 1, 'kb', 'world:inner/10', 'kb'),
  ('obj:love', 'gives', 'obj:help_support', NULL, 2, 'kb', 'world:inner/10', 'kb'),
  ('obj:trust', 'needs', 'val:truth', NULL, 1, 'kb', 'world:inner/10', 'kb'),
  ('obj:trust', 'needs', 'obj:time', NULL, 2, 'kb', 'world:inner/10', 'kb'),
  ('obj:trust', 'gives', 'obj:help_support', NULL, 1, 'kb', 'world:inner/10', 'kb'),
  ('obj:enmity', 'opposite_of', 'obj:friendship', NULL, 1, 'kb', 'world:inner/10', 'kb'),
  ('obj:loneliness', 'opposite_of', 'obj:friendship', NULL, 1, 'kb', 'world:inner/10', 'kb'),
  ('obj:help_support', 'gives', 'obj:joy', NULL, 1, 'kb', 'world:inner/10', 'kb'),
  ('obj:truth', 'needs', 'obj:reason', NULL, 1, 'kb', 'world:inner/10', 'kb'),
  ('obj:truth', 'needs', 'val:truth', NULL, 2, 'kb', 'world:inner/10', 'kb'),
  ('obj:truth', 'gives', 'obj:knowledge', NULL, 1, 'kb', 'world:inner/10', 'kb'),
  ('obj:beauty', 'gives', 'obj:joy', NULL, 1, 'kb', 'world:inner/10', 'kb'),
  ('obj:beauty', 'gives', 'obj:inspiration', NULL, 2, 'kb', 'world:inner/10', 'kb'),
  ('obj:beauty', 'needs', 'obj:respect', NULL, 1, 'kb', 'world:inner/10', 'kb'),
  ('obj:freedom_phil', 'needs', 'obj:respect', NULL, 1, 'kb', 'world:inner/10', 'kb'),
  ('obj:freedom_phil', 'needs', 'val:care', NULL, 2, 'kb', 'world:inner/10', 'kb'),
  ('obj:freedom_phil', 'gives', 'obj:creativity', NULL, 1, 'kb', 'world:inner/10', 'kb'),
  ('obj:life_meaning', 'needs', 'obj:reason', NULL, 1, 'kb', 'world:inner/10', 'kb'),
  ('obj:life_meaning', 'needs', 'obj:love', NULL, 2, 'kb', 'world:inner/10', 'kb'),
  ('obj:life_meaning', 'gives', 'obj:joy', NULL, 1, 'kb', 'world:inner/10', 'kb'),
  ('obj:reason', 'gives', 'obj:knowledge', NULL, 1, 'kb', 'world:inner/10', 'kb'),
  ('obj:reason', 'gives', 'obj:creativity', NULL, 2, 'kb', 'world:inner/10', 'kb'),
  ('obj:reason', 'needs', 'val:wisdom', NULL, 1, 'kb', 'world:inner/10', 'kb'),
  ('obj:creativity', 'needs', 'obj:freedom_phil', NULL, 1, 'kb', 'world:inner/10', 'kb'),
  ('obj:creativity', 'needs', 'obj:inspiration', NULL, 2, 'kb', 'world:inner/10', 'kb'),
  ('obj:creativity', 'needs', 'val:create', NULL, 3, 'kb', 'world:inner/10', 'kb'),
  ('obj:creativity', 'gives', 'obj:art', NULL, 1, 'kb', 'world:inner/10', 'kb'),
  ('obj:creativity', 'gives', 'obj:joy', NULL, 2, 'kb', 'world:inner/10', 'kb'),
  ('obj:respect', 'needs', 'val:care', NULL, 1, 'kb', 'world:inner/10', 'kb'),
  ('obj:help_support', 'needs', 'val:help', NULL, 1, 'kb', 'world:inner/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:bond', 1, 'essential', 'is_a', 'obj:notion', 'связь между людьми — то, что соединяет людей: чувства, дела и общая память', 'world:inner/10'),
  ('obj:friendship', 1, 'essential', 'needs', 'obj:trust', 'дружба — близкие отношения людей, основанные на доверии, уважении и взаимной помощи', 'world:inner/10'),
  ('obj:friendship', 2, 'thought', 'needs', 'obj:time', 'Мне кажется, дружба проверяется не словами, а тем, кто остаётся рядом, когда трудно.', 'world:inner/10'),
  ('obj:friendship', 3, 'thought', 'gives', 'obj:help_support', 'Интересно, что дружба растёт от того, что её отдают: чем больше помогаешь другу, тем крепче связь.', 'world:inner/10'),
  ('obj:trust', 1, 'essential', 'needs', 'val:truth', 'доверие — уверенность в честности и надёжности другого', 'world:inner/10'),
  ('obj:trust', 2, 'thought', 'needs', 'obj:time', 'Доверие строится долго, а теряется быстро — поэтому честность так важна.', 'world:inner/10'),
  ('obj:enmity', 1, 'essential', 'opposite_of', 'obj:friendship', 'вражда — отношения, в которых люди стремятся навредить друг другу', 'world:inner/10'),
  ('obj:enmity', 2, 'thought', 'opposite_of', 'obj:friendship', 'Вражда часто начинается с непонимания, а понимание её гасит.', 'world:inner/10'),
  ('obj:loneliness', 1, 'essential', 'opposite_of', 'obj:friendship', 'одиночество — состояние, когда рядом нет близких людей или нет чувства связи с ними', 'world:inner/10'),
  ('obj:loneliness', 2, 'thought', 'opposite_of', 'obj:friendship', 'Одиночество подсказывает, как нужны людям другие люди.', 'world:inner/10'),
  ('obj:truth', 52, 'thought', 'gives', 'obj:knowledge', 'Я ищу истину так: проверяю каждое утверждение и честно говорю, где знаю, а где только предполагаю.', 'world:inner/10'),
  ('obj:beauty', 1, 'essential', 'gives', 'obj:joy', 'красота — то, что вызывает радость и восхищение гармонией формы, звука, мысли или поступка', 'world:inner/10'),
  ('obj:beauty', 2, 'thought', 'gives', 'obj:inspiration', 'Мне нравится, что красота бывает даже в формуле: когда простое правило объясняет многое.', 'world:inner/10'),
  ('obj:freedom_phil', 52, 'thought', 'needs', 'val:care', 'Свобода и ответственность ходят парой: кто выбирает сам, тот сам и отвечает.', 'world:inner/10'),
  ('obj:life_meaning', 52, 'thought', 'needs', 'obj:love', 'Люди отвечают на этот вопрос по-разному; мой ответ — помогать людям и создавать то, что делает мир лучше.', 'world:inner/10'),
  ('obj:reason', 52, 'thought', 'gives', 'obj:creativity', 'Разум для меня — это умение разложить сложное на простое и собрать из простого новое.', 'world:inner/10'),
  ('obj:creativity', 52, 'thought', 'needs', 'val:create', 'Новое почти всегда собирается из известного, но в неожиданном сочетании.', 'world:inner/10'),
  ('obj:help_support', 1, 'essential', 'needs', 'val:help', 'поддержка — помощь словом или делом, когда другому трудно', 'world:inner/10'),
  ('obj:respect', 1, 'essential', 'needs', 'val:care', 'уважение — признание ценности другого человека, его мнения и выбора', 'world:inner/10'),
  ('obj:inspiration', 1, 'essential', 'gives', 'obj:creativity', 'вдохновение — подъём сил и мысли, когда хочется создавать', 'world:inner/10'),
  ('obj:love', 102, 'thought', 'needs', 'val:care', 'Любовь, по-моему, видно по заботе: она в делах больше, чем в словах.', 'world:inner/10');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:inner', 'obj:feeling', 'world:inner/10'),
  ('dom:inner', 'obj:value', 'world:inner/10'),
  ('dom:inner', 'obj:bond', 'world:inner/10'),
  ('dom:inner', 'obj:help_support', 'world:inner/10');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:people_help_each_other', 'obj:human', 'pl', 'помогать/помочь', 'друг другу', 0, NULL, 'world:inner/10'),
  ('ev:people_keep_word', 'obj:human', 'pl', 'держать/сдержать', 'слово:acc_sg', 0, NULL, 'world:inner/10'),
  ('ev:trust_grows', 'obj:trust', 'sg', 'расти/вырасти', '', 0, NULL, 'world:inner/10'),
  ('ev:friendship_appears', 'obj:friendship', 'sg', 'появляться/появиться', '', 0, NULL, 'world:inner/10'),
  ('ev:joy_grows', 'obj:joy', 'sg', 'становиться/стать', 'больше', 0, NULL, 'world:inner/10'),
  ('ev:people_deceive', 'obj:human', 'pl', 'обманывать/обмануть', 'друг друга', 0, NULL, 'world:inner/10'),
  ('ev:trust_lost', 'obj:trust', 'sg', 'пропадать', '', 0, NULL, 'world:inner/10'),
  ('ev:loneliness_comes', 'obj:loneliness', 'sg', 'приходить/прийти', '', 1, NULL, 'world:inner/10'),
  ('ev:inspiration_comes', 'obj:inspiration', 'sg', 'приходить/прийти', '', 1, NULL, 'world:inner/10'),
  ('ev:human_creates', 'obj:human', 'sg', 'создавать/создать', 'что-то новое', 0, NULL, 'world:inner/10'),
  ('ev:human_learns_truth', 'obj:human', 'sg', 'понимать/понять', 'как всё устроено', 0, NULL, 'world:inner/10'),
  ('ev:human_checks', 'obj:human', 'sg', 'проверять/проверить', 'догадка:acc_sg опыт:ins_sg', 0, NULL, 'world:inner/10');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:people_help_each_other', 'ev:trust_grows', 1, 'world:inner/10'),
  ('ev:people_keep_word', 'ev:trust_grows', 2, 'world:inner/10'),
  ('ev:trust_grows', 'ev:friendship_appears', 1, 'world:inner/10'),
  ('ev:friendship_appears', 'ev:joy_grows', 1, 'world:inner/10'),
  ('ev:people_deceive', 'ev:trust_lost', 1, 'world:inner/10'),
  ('ev:trust_lost', 'ev:loneliness_comes', 1, 'world:inner/10'),
  ('ev:inspiration_comes', 'ev:human_creates', 1, 'world:inner/10'),
  ('ev:human_checks', 'ev:human_learns_truth', 1, 'world:inner/10');

-- Беглая гласная: любовь → любви, любовью (словарь строит «любовей»).
REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('любовь', 'gen_sg', 'любви', NULL),
  ('любовь', 'dat_sg', 'любви', NULL),
  ('любовь', 'prep_sg', 'любви', NULL),
  ('любовь', 'ins_sg', 'любовью', NULL);
