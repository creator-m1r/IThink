-- Дизайн и стили: стили искусства и дизайна — род, суть с примерами зданий и вещей, факты.
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Метка строк — source = 'world:design/20'.
-- Исполнитель дорожки «Дизайн и стили», задача 2.
-- Понятия obj:art_style (стиль), obj:minimalism, obj:modern_style, obj:constructivism, obj:baroque, obj:hi_tech
-- (ветвь design, файл 10) и obj:classicism_art (классицизм, ветвь painting) уже созданы — здесь они не повторяются;
-- для стилей из файла 10 добавлены примеры зданий и вещей (факты с меткой world:design/20).

DELETE FROM rita_concept WHERE source = 'world:design/20';
DELETE FROM rita_relation WHERE source = 'world:design/20';
DELETE FROM rita_essence WHERE source = 'world:design/20';
DELETE FROM rita_domain_member WHERE source = 'world:design/20';
DELETE FROM rita_sense WHERE source = 'world:design/20';
DELETE FROM rita_wordform_exception WHERE lemma = 'рококо';

-- Словарь даёт у «рококо» только часть форм (слово не склоняется, есть омоним-прилагательное) — формы записаны явно.
REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('рококо', 'gen_sg', 'рококо', 'слово не склоняется: родительный падеж — рококо');

-- Значения слов: у названий стилей прямое значение — само понятие стиля (для распознавания в речи).
REPLACE INTO rita_sense (lemma, n, concept, class, register, status, source, note_ru) VALUES
  ('ампир', 1, 'obj:empire_style', 'object', 'common', 'kb', 'world:design/20', NULL),
  ('рококо', 1, 'obj:rococo', 'object', 'common', 'kb', 'world:design/20', NULL),
  ('готика', 1, 'obj:gothic_style', 'object', 'common', 'kb', 'world:design/20', NULL),
  ('ренессанс', 1, 'obj:renaissance_style', 'object', 'common', 'kb', 'world:design/20', NULL),
  ('эклектика', 1, 'obj:eclecticism', 'object', 'common', 'kb', 'world:design/20', NULL),
  ('функционализм', 1, 'obj:functionalism', 'object', 'common', 'kb', 'world:design/20', NULL),
  ('барокко', 1, 'obj:baroque', 'object', 'common', 'kb', 'world:design/20', NULL);

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:empire_style', 'object', 'ампир', '', '', 'm', 'kb', 'world:design/20', 'kb', NULL),
  ('obj:rococo', 'object', 'рококо', '', '', 'n', 'kb', 'world:design/20', 'kb', NULL),
  ('obj:gothic_style', 'object', 'готика', '', '', 'f', 'kb', 'world:design/20', 'kb', NULL),
  ('obj:renaissance_style', 'object', 'ренессанс', '', '', 'm', 'kb', 'world:design/20', 'kb', NULL),
  ('obj:eclecticism', 'object', 'эклектика', '', '', 'f', 'kb', 'world:design/20', 'kb', NULL),
  ('obj:functionalism', 'object', 'функционализм', '', '', 'm', 'kb', 'world:design/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:empire_style', 'is_a', 'obj:art_style', NULL, 1, 'kb', 'world:design/20', 'kb'),
  ('obj:rococo', 'is_a', 'obj:art_style', NULL, 1, 'kb', 'world:design/20', 'kb'),
  ('obj:gothic_style', 'is_a', 'obj:art_style', NULL, 1, 'kb', 'world:design/20', 'kb'),
  ('obj:renaissance_style', 'is_a', 'obj:art_style', NULL, 1, 'kb', 'world:design/20', 'kb'),
  ('obj:eclecticism', 'is_a', 'obj:art_style', NULL, 1, 'kb', 'world:design/20', 'kb'),
  ('obj:functionalism', 'is_a', 'obj:art_style', NULL, 1, 'kb', 'world:design/20', 'kb'),
  ('obj:empire_style', 'is_a', 'obj:classicism_art', NULL, 2, 'kb', 'world:design/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:empire_style', 1, 'essential', 'is_a', 'obj:art_style', 'ампир — художественный стиль в архитектуре и декоративном искусстве первой трети девятнадцатого века, поздняя ступень классицизма с парадными формами и военными мотивами', 'world:design/20 — Большая российская энциклопедия, статья «Ампир»'),
  ('obj:empire_style', 2, 'fact', 'fact', '', 'Ампир сложился во Франции при Наполеоне I, а затем распространился в других странах Европы.', 'world:design/20 — Большая российская энциклопедия, статья «Ампир»'),
  ('obj:empire_style', 3, 'fact', 'fact', '', 'В стиле ампир построены Триумфальная арка на площади Каррузель в Париже и Александровская колонна в Санкт-Петербурге.', 'world:design/20 — Большая российская энциклопедия, статья «Ампир»'),
  ('obj:rococo', 1, 'essential', 'is_a', 'obj:art_style', 'рококо — художественный стиль восемнадцатого века с изящными асимметричными орнаментами, пастельными тонами и лёгкими изогнутыми линиями', 'world:design/20 — Большая российская энциклопедия, статья «Рококо»'),
  ('obj:rococo', 2, 'fact', 'fact', '', 'Рококо возникло во Франции в 1720-е годы и распространилось в европейских дворцах и интерьерах.', 'world:design/20 — Большая российская энциклопедия, статья «Рококо»'),
  ('obj:rococo', 3, 'fact', 'fact', '', 'Для рококо характерны лепной орнамент, зеркала и светлые оттенки; примеры — интерьеры дворца Сан-Суси и павильона Амалиенбург.', 'world:design/20 — Большая российская энциклопедия, статья «Рококо»'),
  ('obj:gothic_style', 1, 'essential', 'is_a', 'obj:art_style', 'готика — художественный стиль западноевропейского искусства двенадцатого — шестнадцатого веков со стрельчатыми арками, каркасными конструкциями и витражами', 'world:design/20 — Большая российская энциклопедия, статья «Готика»'),
  ('obj:gothic_style', 2, 'fact', 'fact', '', 'Готика зародилась во Франции в двенадцатом веке и достигла расцвета в архитектуре соборов.', 'world:design/20 — Большая российская энциклопедия, статья «Готика»'),
  ('obj:gothic_style', 3, 'fact', 'fact', '', 'В готическом стиле построены Собор Парижской Богоматери и Кёльнский собор.', 'world:design/20 — Большая российская энциклопедия, статья «Готика»'),
  ('obj:renaissance_style', 1, 'essential', 'is_a', 'obj:art_style', 'ренессанс — художественный стиль эпохи Возрождения четырнадцатого — шестнадцатого веков, который обращается к античным формам, симметрии и пропорциям', 'world:design/20 — Большая российская энциклопедия, статья «Возрождение»'),
  ('obj:renaissance_style', 2, 'fact', 'fact', '', 'Ренессанс начался в Италии, а его мастера изучали античную архитектуру и скульптуру.', 'world:design/20 — Большая российская энциклопедия, статья «Возрождение»'),
  ('obj:renaissance_style', 3, 'fact', 'fact', '', 'К ренессансу относятся купол собора Санта-Мария-дель-Фьоре во Флоренции и дворцы-палаццо итальянских городов.', 'world:design/20 — Большая российская энциклопедия, статья «Возрождение»'),
  ('obj:eclecticism', 1, 'essential', 'is_a', 'obj:art_style', 'эклектика — художественный стиль девятнадцатого века, который соединяет мотивы разных исторических стилей в одном произведении', 'world:design/20 — Большая российская энциклопедия, статья «Эклектика»'),
  ('obj:eclecticism', 2, 'fact', 'fact', '', 'Эклектика стала распространённой в европейской архитектуре второй половины девятнадцатого века.', 'world:design/20 — Большая российская энциклопедия, статья «Эклектика»'),
  ('obj:eclecticism', 3, 'fact', 'fact', '', 'В духе эклектики построены здание Гранд-Опера в Париже и Исторический музей в Москве.', 'world:design/20 — Большая российская энциклопедия, статья «Эклектика»'),
  ('obj:functionalism', 1, 'essential', 'is_a', 'obj:art_style', 'функционализм — художественный стиль архитектуры и дизайна двадцатого века, в котором форму здания или вещи подчиняют их назначению', 'world:design/20 — Большая российская энциклопедия, статья «Функционализм»'),
  ('obj:functionalism', 2, 'fact', 'fact', '', 'Функционализм сложился в двадцатые годы двадцатого века; его принцип — польза, прочность и красота простой конструкции.', 'world:design/20 — Большая российская энциклопедия, статья «Функционализм»'),
  ('obj:functionalism', 3, 'fact', 'fact', '', 'К функционализму относятся здание школы Баухауса в Дессау и мебель Марселя Бройера из стальных труб.', 'world:design/20 — Большая российская энциклопедия, статья «Функционализм»'),
  ('obj:baroque', 3, 'fact', 'fact', '', 'В стиле барокко построены церковь Сан-Карло алле Куатро Фонтане в Риме и Зимний дворец в Санкт-Петербурге.', 'world:design/20 — Большая российская энциклопедия, статья «Барокко»'),
  ('obj:modern_style', 3, 'fact', 'fact', '', 'В стиле модерн построены дом Бальо в Барселоне и особняк Рябушинского в Москве.', 'world:design/20 — Большая российская энциклопедия, статья «Модерн»'),
  ('obj:constructivism', 3, 'fact', 'fact', '', 'В стиле конструктивизма построены Дом культуры имени Русакова и дом Мельникова в Москве.', 'world:design/20 — Большая российская энциклопедия, статья «Конструктивизм»'),
  ('obj:minimalism', 3, 'fact', 'fact', '', 'К минимализму в архитектуре относят павильон Барселона в Барселоне и дом Адзума в Осаке.', 'world:design/20 — учебник по истории архитектуры'),
  ('obj:hi_tech', 3, 'fact', 'fact', '', 'К хай-теку относят Центр Помпиду в Париже и здание страховой компании «Ллойд» в Лондоне.', 'world:design/20 — Encyclopaedia Britannica, статья «High-tech architecture»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:culture.design', 'obj:empire_style', 'world:design/20'),
  ('dom:culture.design', 'obj:rococo', 'world:design/20'),
  ('dom:culture.design', 'obj:gothic_style', 'world:design/20'),
  ('dom:culture.design', 'obj:renaissance_style', 'world:design/20'),
  ('dom:culture.design', 'obj:eclecticism', 'world:design/20'),
  ('dom:culture.design', 'obj:functionalism', 'world:design/20');
