-- Внутренний мир: эмоциональные состояния и понятия самонаблюдения.
-- Метка строк — source = 'world:inner/40'. Источники — Большая российская энциклопедия
-- и учебник обществознания; определения справочные и нейтральные.

DELETE FROM rita_concept WHERE source = 'world:inner/40';
DELETE FROM rita_relation WHERE source = 'world:inner/40';
DELETE FROM rita_essence WHERE source = 'world:inner/40';
DELETE FROM rita_domain_member WHERE source = 'world:inner/40';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:calm', 'object', 'спокойствие', '', '', 'n', 'kb', 'world:inner/40', 'kb', NULL),
  ('obj:anger', 'object', 'гнев', '', '', 'm', 'kb', 'world:inner/40', 'kb', NULL),
  ('obj:regret', 'object', 'сожаление', '', '', 'n', 'kb', 'world:inner/40', 'kb', NULL),
  ('obj:gratitude', 'object', 'благодарность', '', '', 'f', 'kb', 'world:inner/40', 'kb', NULL),
  ('obj:shame', 'object', 'стыд', '', '', 'm', 'kb', 'world:inner/40', 'kb', NULL),
  ('obj:guilt', 'object', 'вина', '', '', 'f', 'kb', 'world:inner/40', 'kb', NULL),
  ('obj:envy', 'object', 'зависть', '', '', 'f', 'kb', 'world:inner/40', 'kb', NULL),
  ('obj:pride', 'object', 'гордость', '', '', 'f', 'kb', 'world:inner/40', 'kb', NULL),
  ('obj:disgust', 'object', 'отвращение', '', '', 'n', 'kb', 'world:inner/40', 'kb', NULL),
  ('obj:anxiety', 'object', 'тревога', '', '', 'f', 'kb', 'world:inner/40', 'kb', NULL),
  ('obj:intention', 'object', 'намерение', '', '', 'n', 'kb', 'world:inner/40', 'kb', NULL),
  ('obj:desire', 'object', 'желание', '', '', 'n', 'kb', 'world:inner/40', 'kb', NULL),
  ('obj:aspiration', 'object', 'стремление', '', '', 'n', 'kb', 'world:inner/40', 'kb', NULL),
  ('obj:conviction', 'object', 'убеждение', '', '', 'n', 'kb', 'world:inner/40', 'kb', NULL),
  ('obj:self_awareness', 'object', 'самосознание', '', '', 'n', 'kb', 'world:inner/40', 'kb', NULL),
  ('obj:introspection', 'object', 'самонаблюдение', '', '', 'n', 'kb', 'world:inner/40', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:calm', 'is_a', 'obj:mood_state', NULL, 1, 'kb', 'world:inner/40', 'kb'),
  ('obj:anger', 'is_a', 'obj:feeling', NULL, 1, 'kb', 'world:inner/40', 'kb'),
  ('obj:regret', 'is_a', 'obj:feeling', NULL, 1, 'kb', 'world:inner/40', 'kb'),
  ('obj:gratitude', 'is_a', 'obj:feeling', NULL, 1, 'kb', 'world:inner/40', 'kb'),
  ('obj:shame', 'is_a', 'obj:feeling', NULL, 1, 'kb', 'world:inner/40', 'kb'),
  ('obj:guilt', 'is_a', 'obj:feeling', NULL, 1, 'kb', 'world:inner/40', 'kb'),
  ('obj:envy', 'is_a', 'obj:feeling', NULL, 1, 'kb', 'world:inner/40', 'kb'),
  ('obj:pride', 'is_a', 'obj:feeling', NULL, 1, 'kb', 'world:inner/40', 'kb'),
  ('obj:disgust', 'is_a', 'obj:feeling', NULL, 1, 'kb', 'world:inner/40', 'kb'),
  ('obj:anxiety', 'is_a', 'obj:feeling', NULL, 1, 'kb', 'world:inner/40', 'kb'),
  ('obj:intention', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:inner/40', 'kb'),
  ('obj:desire', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:inner/40', 'kb'),
  ('obj:aspiration', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:inner/40', 'kb'),
  ('obj:conviction', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:inner/40', 'kb'),
  ('obj:self_awareness', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:inner/40', 'kb'),
  ('obj:introspection', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:inner/40', 'kb'),
  ('obj:calm', 'part_of', 'obj:inner_world', NULL, 1, 'kb', 'world:inner/40', 'kb'),
  ('obj:self_awareness', 'has_part', 'obj:thought', NULL, 1, 'kb', 'world:inner/40', 'kb'),
  ('obj:self_awareness', 'has_part', 'obj:inner_decision', NULL, 2, 'kb', 'world:inner/40', 'kb'),
  ('obj:introspection', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:inner/40', 'kb'),
  ('obj:intention', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:inner/40', 'kb'),
  ('obj:aspiration', 'used_for', 'act:learn_new', NULL, 1, 'kb', 'world:inner/40', 'kb'),
  ('obj:gratitude', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:inner/40', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:calm', 1, 'essential', 'is_a', 'obj:mood_state', 'спокойствие — ровное внутреннее состояние без сильного волнения', 'world:inner/40 — Большая российская энциклопедия, статья «Эмоции»'),
  ('obj:anger', 1, 'essential', 'is_a', 'obj:feeling', 'гнев — сильное чувство неудовольствия, возникающее при препятствии или обиде', 'world:inner/40 — Большая российская энциклопедия, статья «Гнев»'),
  ('obj:regret', 1, 'essential', 'is_a', 'obj:feeling', 'сожаление — переживание из-за нежелательного события или собственного поступка', 'world:inner/40 — учебник обществознания'),
  ('obj:gratitude', 1, 'essential', 'is_a', 'obj:feeling', 'благодарность — чувство признательности за помощь, заботу или добро', 'world:inner/40 — учебник обществознания'),
  ('obj:shame', 1, 'essential', 'is_a', 'obj:feeling', 'стыд — переживание из-за поступка, который человек считает недостойным', 'world:inner/40 — Большая российская энциклопедия, статья «Стыд»'),
  ('obj:guilt', 1, 'essential', 'is_a', 'obj:feeling', 'вина — осознание своей ответственности за нарушение правила или причинённый вред', 'world:inner/40 — учебник обществознания'),
  ('obj:envy', 1, 'essential', 'is_a', 'obj:feeling', 'зависть — чувство огорчения из-за чужого преимущества или блага', 'world:inner/40 — Большая российская энциклопедия, статья «Зависть»'),
  ('obj:pride', 1, 'essential', 'is_a', 'obj:feeling', 'гордость — чувство удовлетворения своими или общими достижениями', 'world:inner/40 — учебник обществознания'),
  ('obj:disgust', 1, 'essential', 'is_a', 'obj:feeling', 'отвращение — сильное неприятие предмета, запаха, действия или ситуации', 'world:inner/40 — Большая российская энциклопедия, статья «Эмоции»'),
  ('obj:anxiety', 1, 'essential', 'is_a', 'obj:feeling', 'тревога — беспокойное ожидание возможной опасности или неопределённости', 'world:inner/40 — Большая российская энциклопедия, статья «Тревога»'),
  ('obj:intention', 1, 'essential', 'is_a', 'obj:notion', 'намерение — осознанное решение выполнить действие или достичь результата', 'world:inner/40 — учебник обществознания'),
  ('obj:desire', 1, 'essential', 'is_a', 'obj:notion', 'желание — переживаемая потребность в определённом предмете или результате', 'world:inner/40 — Большая российская энциклопедия, статья «Желание»'),
  ('obj:aspiration', 1, 'essential', 'is_a', 'obj:notion', 'стремление — направленное желание достичь значимой цели', 'world:inner/40 — учебник обществознания'),
  ('obj:conviction', 1, 'essential', 'is_a', 'obj:notion', 'убеждение — устойчивое представление, которое человек считает верным и использует в поступках', 'world:inner/40 — Большая российская энциклопедия, статья «Убеждение»'),
  ('obj:self_awareness', 1, 'essential', 'is_a', 'obj:notion', 'самосознание — осознание человеком себя, своих свойств, мыслей и места среди других', 'world:inner/40 — Большая российская энциклопедия, статья «Самосознание»'),
  ('obj:introspection', 1, 'essential', 'is_a', 'obj:notion', 'самонаблюдение — наблюдение человека за собственными мыслями, чувствами и действиями', 'world:inner/40 — учебник обществознания');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:inner', 'obj:calm', 'world:inner/40'),
  ('dom:inner', 'obj:anger', 'world:inner/40'),
  ('dom:inner', 'obj:regret', 'world:inner/40'),
  ('dom:inner', 'obj:gratitude', 'world:inner/40'),
  ('dom:inner', 'obj:shame', 'world:inner/40'),
  ('dom:inner', 'obj:guilt', 'world:inner/40'),
  ('dom:inner', 'obj:envy', 'world:inner/40'),
  ('dom:inner', 'obj:pride', 'world:inner/40'),
  ('dom:inner', 'obj:disgust', 'world:inner/40'),
  ('dom:inner', 'obj:anxiety', 'world:inner/40'),
  ('dom:inner', 'obj:intention', 'world:inner/40'),
  ('dom:inner', 'obj:desire', 'world:inner/40'),
  ('dom:inner', 'obj:aspiration', 'world:inner/40'),
  ('dom:inner', 'obj:conviction', 'world:inner/40'),
  ('dom:inner', 'obj:self_awareness', 'world:inner/40'),
  ('dom:inner', 'obj:introspection', 'world:inner/40');
