-- Общество: информация и связь людей — понятия об информации, её источниках и изданиях, о новостях и рекламе,
-- о поиске и социальных сетях, о достоверности, проверке фактов, цитатах, ссылках и авторском праве.
-- Метка строк — source = 'world:society/60'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия (статьи «Информация», «Газета», «Журнал», «Энциклопедия»,
-- «Реклама», «Средства массовой информации», «Авторское право», «Цитата»); обществознание, 8 класс;
-- школьный учебник информатики, раздел «Информация». Нейтрально, без названий изданий и политики
-- (Rita/docs/23-SAFETY.md).

DELETE FROM rita_concept WHERE source = 'world:society/60';
DELETE FROM rita_relation WHERE source = 'world:society/60';
DELETE FROM rita_essence WHERE source = 'world:society/60';
DELETE FROM rita_domain_member WHERE source = 'world:society/60';
DELETE FROM rita_wordform_exception WHERE lemma = 'право' AND gram = 'gen_sg';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:information', 'object', 'информация', '', '', 'f', 'kb', 'world:society/60', 'kb', NULL),
  ('obj:information_source', 'object', 'источник', '', 'информация:gen_sg', 'm', 'kb', 'world:society/60', 'kb', NULL),
  ('obj:newspaper', 'object', 'газета', '', '', 'f', 'kb', 'world:society/60', 'kb', NULL),
  ('obj:magazine', 'object', 'журнал', '', '', 'm', 'kb', 'world:society/60', 'kb', NULL),
  ('obj:encyclopedia', 'object', 'энциклопедия', '', '', 'f', 'kb', 'world:society/60', 'kb', NULL),
  ('obj:news', 'object', 'новость', '', '', 'f', 'kb', 'world:society/60', 'kb', NULL),
  ('obj:advertising', 'object', 'реклама', '', '', 'f', 'kb', 'world:society/60', 'kb', NULL),
  ('obj:social_network', 'object', 'сеть', 'социальный', '', 'f', 'kb', 'world:society/60', 'kb', NULL),
  ('obj:web_search', 'object', 'поиск', '', 'в интернет:prep_sg', 'm', 'kb', 'world:society/60', 'kb', NULL),
  ('obj:reliability', 'object', 'достоверность', '', '', 'f', 'kb', 'world:society/60', 'kb', NULL),
  ('obj:fact_checking', 'object', 'проверка', '', 'факт:gen_pl', 'f', 'kb', 'world:society/60', 'kb', NULL),
  ('obj:copyright', 'object', 'право', 'авторский', '', 'n', 'kb', 'world:society/60', 'kb', NULL),
  ('obj:quote', 'object', 'цитата', '', '', 'f', 'kb', 'world:society/60', 'kb', NULL),
  ('obj:citation_link', 'object', 'ссылка', '', 'на источник:acc_sg', 'f', 'kb', 'world:society/60', 'kb', NULL),
  ('obj:journalism', 'object', 'журналистика', '', '', 'f', 'kb', 'world:society/60', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:information', 'is_a', 'obj:knowledge', NULL, 1, 'kb', 'world:society/60', 'kb'),
  ('obj:information_source', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:society/60', 'kb'),
  ('obj:newspaper', 'is_a', 'obj:edition', NULL, 1, 'kb', 'world:society/60', 'kb'),
  ('obj:magazine', 'is_a', 'obj:edition', NULL, 1, 'kb', 'world:society/60', 'kb'),
  ('obj:encyclopedia', 'is_a', 'obj:book', NULL, 1, 'kb', 'world:society/60', 'kb'),
  ('obj:news', 'is_a', 'obj:information', NULL, 1, 'kb', 'world:society/60', 'kb'),
  ('obj:advertising', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:society/60', 'kb'),
  ('obj:social_network', 'is_a', 'obj:website', NULL, 1, 'kb', 'world:society/60', 'kb'),
  ('obj:web_search', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:society/60', 'kb'),
  ('obj:reliability', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:society/60', 'kb'),
  ('obj:fact_checking', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:society/60', 'kb'),
  ('obj:copyright', 'is_a', 'obj:law', NULL, 1, 'kb', 'world:society/60', 'kb'),
  ('obj:quote', 'is_a', 'obj:text', NULL, 1, 'kb', 'world:society/60', 'kb'),
  ('obj:citation_link', 'is_a', 'obj:information', NULL, 1, 'kb', 'world:society/60', 'kb'),
  ('obj:journalism', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:society/60', 'kb'),
  ('obj:information', 'has_quality', 'obj:reliability', NULL, 1, 'kb', 'world:society/60', 'kb'),
  ('obj:newspaper', 'used_for', 'act:read', NULL, 1, 'kb', 'world:society/60', 'kb'),
  ('obj:magazine', 'used_for', 'act:read', NULL, 1, 'kb', 'world:society/60', 'kb'),
  ('obj:encyclopedia', 'used_for', 'act:learn_new', NULL, 1, 'kb', 'world:society/60', 'kb'),
  ('obj:news', 'used_for', 'act:learn_new', NULL, 1, 'kb', 'world:society/60', 'kb'),
  ('obj:social_network', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:society/60', 'kb'),
  ('obj:web_search', 'used_for', 'act:learn_new', NULL, 2, 'kb', 'world:society/60', 'kb'),
  ('obj:fact_checking', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:society/60', 'kb'),
  ('obj:citation_link', 'used_for', 'act:learn_new', NULL, 1, 'kb', 'world:society/60', 'kb'),
  ('obj:journalism', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:society/60', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:information', 1, 'essential', 'is_a', 'obj:knowledge', 'информация — сведения об окружающем мире, которые люди передают, получают и обрабатывают', 'world:society/60'),
  ('obj:information', 2, 'fact', 'fact', '', 'Информацию можно записывать, хранить, передавать и обрабатывать.', 'world:society/60'),
  ('obj:information_source', 1, 'essential', 'is_a', 'obj:thing', 'источник информации — то, откуда получают сведения: предмет, человек, документ или издание', 'world:society/60'),
  ('obj:information_source', 2, 'fact', 'fact', '', 'Источником информации могут быть книга, газета, сайт, документ или очевидец события.', 'world:society/60'),
  ('obj:newspaper', 1, 'essential', 'is_a', 'obj:edition', 'газета — периодическое издание на листах, где публикуют новости и другие материалы', 'world:society/60'),
  ('obj:newspaper', 2, 'fact', 'fact', '', 'Газеты выходят через определённые промежутки времени, например ежедневно или еженедельно.', 'world:society/60'),
  ('obj:magazine', 1, 'essential', 'is_a', 'obj:edition', 'журнал — периодическое издание в виде книжки, где публикуют статьи, рассказы и иллюстрации', 'world:society/60'),
  ('obj:magazine', 2, 'fact', 'fact', '', 'Журналы бывают научными, литературными, детскими и посвящёнными разным занятиям.', 'world:society/60'),
  ('obj:encyclopedia', 1, 'essential', 'is_a', 'obj:book', 'энциклопедия — книга или издание, где в сжатом виде собраны сведения по всем или отдельным областям знания', 'world:society/60'),
  ('obj:encyclopedia', 2, 'fact', 'fact', '', 'Статьи в энциклопедии расположены в определённом порядке, часто по алфавиту.', 'world:society/60'),
  ('obj:news', 1, 'essential', 'is_a', 'obj:information', 'новость — сведения о недавно произошедшем событии', 'world:society/60'),
  ('obj:news', 2, 'fact', 'fact', '', 'Новости сообщают о событиях вскоре после того, как они произошли.', 'world:society/60'),
  ('obj:advertising', 1, 'essential', 'is_a', 'obj:activity', 'реклама — распространение сведений о товарах, услугах или событиях, чтобы привлечь внимание людей', 'world:society/60'),
  ('obj:advertising', 2, 'fact', 'fact', '', 'Реклама бывает в газетах и журналах, на улице, по радио, на телевидении и в интернете.', 'world:society/60'),
  ('obj:social_network', 1, 'essential', 'is_a', 'obj:website', 'социальная сеть — сайт, где люди создают страницы, обмениваются сообщениями и делятся сведениями', 'world:society/60'),
  ('obj:social_network', 2, 'fact', 'fact', '', 'В социальной сети люди могут общаться с теми, кто находится далеко.', 'world:society/60'),
  ('obj:web_search', 1, 'essential', 'is_a', 'obj:activity', 'поиск в интернете — нахождение сведений в сети с помощью поисковой системы', 'world:society/60'),
  ('obj:web_search', 2, 'fact', 'fact', '', 'Для поиска в интернете вводят запрос, а поисковая система показывает подходящие страницы.', 'world:society/60'),
  ('obj:reliability', 1, 'essential', 'is_a', 'obj:feature', 'достоверность — свойство сведений соответствовать действительности', 'world:society/60'),
  ('obj:reliability', 2, 'fact', 'fact', '', 'Достоверность сведений проверяют по нескольким независимым источникам.', 'world:society/60'),
  ('obj:fact_checking', 1, 'essential', 'is_a', 'obj:activity', 'проверка фактов — сопоставление сведений с другими источниками и документами', 'world:society/60'),
  ('obj:fact_checking', 2, 'fact', 'fact', '', 'При проверке фактов уточняют даты, имена, числа и то, кто первым сообщил сведения.', 'world:society/60'),
  ('obj:copyright', 1, 'essential', 'is_a', 'obj:law', 'авторское право — правила, которые закрепляют за автором права на созданное им произведение и порядок его использования другими людьми', 'world:society/60'),
  ('obj:copyright', 2, 'fact', 'fact', '', 'Авторское право распространяется на книги, статьи, музыку, рисунки, фотографии и программы.', 'world:society/60'),
  ('obj:quote', 1, 'essential', 'is_a', 'obj:text', 'цитата — дословная часть чужого текста или речи, которую приводят со ссылкой на автора', 'world:society/60'),
  ('obj:quote', 2, 'fact', 'fact', '', 'Цитату выделяют кавычками, а рядом указывают, кому она принадлежит.', 'world:society/60'),
  ('obj:citation_link', 1, 'essential', 'is_a', 'obj:information', 'ссылка на источник — указание, откуда взяты сведения: автор, название, год и место публикации', 'world:society/60'),
  ('obj:citation_link', 2, 'fact', 'fact', '', 'Ссылка на источник позволяет читателю найти исходный текст и проверить сведения.', 'world:society/60'),
  ('obj:journalism', 1, 'essential', 'is_a', 'obj:activity', 'журналистика — сбор, проверка и распространение сведений о событиях для общества', 'world:society/60'),
  ('obj:journalism', 2, 'fact', 'fact', '', 'Журналисты работают в газетах, журналах, на телевидении, радио и в интернете.', 'world:society/60');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:society', 'obj:information', 'world:society/60'),
  ('dom:society', 'obj:information_source', 'world:society/60'),
  ('dom:society', 'obj:newspaper', 'world:society/60'),
  ('dom:society', 'obj:magazine', 'world:society/60'),
  ('dom:society', 'obj:encyclopedia', 'world:society/60'),
  ('dom:society', 'obj:news', 'world:society/60'),
  ('dom:society', 'obj:advertising', 'world:society/60'),
  ('dom:society', 'obj:social_network', 'world:society/60'),
  ('dom:society', 'obj:web_search', 'world:society/60'),
  ('dom:society', 'obj:reliability', 'world:society/60'),
  ('dom:society', 'obj:fact_checking', 'world:society/60'),
  ('dom:society', 'obj:copyright', 'world:society/60'),
  ('dom:society', 'obj:quote', 'world:society/60'),
  ('dom:society', 'obj:citation_link', 'world:society/60'),
  ('dom:society', 'obj:journalism', 'world:society/60'),
  ('dom:society', 'obj:book', 'world:society/60');

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('право', 'gen_sg', 'права', NULL);
