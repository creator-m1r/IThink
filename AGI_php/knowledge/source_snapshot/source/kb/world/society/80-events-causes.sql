-- Общество: информация и связь людей — события и причины. Как проверка источника уменьшает ошибки, как слух
-- искажается при передаче, как книгопечатание делает знание доступным многим, как повторная реклама запоминается,
-- как газета, библиотека и социальная сеть разносят новости, как человек читает и передаёт новость дальше, как автор
-- пишет и публикует текст, как ссылка ведёт к источнику, а авторское право защищает созданное произведение.
-- Метка строк — source = 'world:society/80'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия (статьи «Информация», «Слух», «Реклама», «Книгопечатание»,
-- «Авторское право», «Ссылка», «Средства массовой информации»); обществознание, 8 класс; учебник информатики,
-- раздел «Информация и её свойства». Нейтрально, без названий изданий и политики (Rita/docs/23-SAFETY.md).
-- Понятия уже заведены в 60-information.sql и 70-information-concepts.sql; здесь только события и причинные связи.

DELETE FROM rita_event WHERE source = 'world:society/80';
DELETE FROM rita_causal WHERE source = 'world:society/80';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:society80_human_checks_source', 'obj:human', 'sg', 'проверять/проверить', 'источник:acc_sg', 0, NULL, 'world:society/80'),
  ('ev:society80_human_errs_less', 'obj:human', 'sg', 'ошибаться/ошибиться', 'реже', 0, NULL, 'world:society/80'),
  ('ev:society80_rumor_passed', 'word:кто-то', 'sg', 'передавать/передать', 'слух:acc_sg дальше', 0, NULL, 'world:society/80'),
  ('ev:society80_rumor_distorts', 'obj:rumor', 'sg', 'искажаться/исказиться', '', 0, NULL, 'world:society/80'),
  ('ev:society80_human_believes_rumor', 'obj:human', 'sg', 'верить/поверить', 'слух:dat_sg', 0, NULL, 'world:society/80'),
  ('ev:society80_knowledge_available', 'obj:knowledge', 'sg', 'распространяться/распространиться', 'среди людей', 0, NULL, 'world:society/80'),
  ('ev:society80_advertising_repeated', 'obj:advertising', 'sg', 'повторяться/повториться', '', 0, NULL, 'world:society/80'),
  ('ev:society80_advertising_remembered', 'obj:advertising', 'sg', 'запоминаться/запомниться', '', 0, NULL, 'world:society/80'),
  ('ev:society80_newspaper_published', 'obj:newspaper', 'sg', 'выходить/выйти', '', 0, NULL, 'world:society/80'),
  ('ev:society80_human_reads_news', 'obj:human', 'sg', 'читать', 'новость:acc_pl', 0, NULL, 'world:society/80'),
  ('ev:society80_human_shares_news', 'obj:human', 'sg', 'делиться/поделиться', 'новость:ins_pl', 0, NULL, 'world:society/80'),
  ('ev:society80_human_reads_book', 'obj:human', 'sg', 'читать', 'книга:acc_pl', 0, NULL, 'world:society/80'),
  ('ev:society80_author_writes_text', 'obj:author', 'sg', 'писать/написать', 'текст:acc_sg', 0, NULL, 'world:society/80'),
  ('ev:society80_text_published', 'obj:author', 'sg', 'публиковать/опубликовать', 'текст:acc_sg', 0, NULL, 'world:society/80'),
  ('ev:society80_author_cites_source', 'obj:author', 'sg', 'цитировать/процитировать', 'источник:acc_sg', 0, NULL, 'world:society/80'),
  ('ev:society80_citation_points_source', 'obj:citation_link', 'sg', 'указывать/указать', 'путь:acc_sg', 0, NULL, 'world:society/80'),
  ('ev:society80_reader_finds_source', 'obj:human', 'sg', 'находить/найти', 'источник:acc_sg', 0, NULL, 'world:society/80'),
  ('ev:society80_copyright_protects_work', 'obj:copyright', 'sg', 'защищать/защитить', 'произведение:acc_sg', 0, NULL, 'world:society/80'),
  ('ev:society80_misinformation_spreads', 'obj:misinformation', 'sg', 'распространяться/распространиться', 'быстро', 0, NULL, 'world:society/80'),
  ('ev:society80_social_network_spreads_news', 'obj:social_network', 'sg', 'распространять/распространить', 'новость:acc_pl', 0, NULL, 'world:society/80'),
  ('ev:society80_library_gives_books', 'obj:library', 'sg', 'выдавать/выдать', 'книга:acc_pl', 0, NULL, 'world:society/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:society80_human_checks_source', 'ev:society80_human_errs_less', 1, 'world:society/80'),
  ('ev:society80_rumor_passed', 'ev:society80_rumor_distorts', 1, 'world:society/80'),
  ('ev:society80_rumor_passed', 'ev:society80_human_believes_rumor', 2, 'world:society/80'),
  ('ev:society80_human_believes_rumor', 'ev:society80_misinformation_spreads', 1, 'world:society/80'),
  ('ev:printing_appears', 'ev:society80_knowledge_available', 1, 'world:society/80'),
  ('ev:books_available', 'ev:society80_knowledge_available', 2, 'world:society/80'),
  ('ev:society80_text_published', 'ev:society80_knowledge_available', 3, 'world:society/80'),
  ('ev:society80_advertising_repeated', 'ev:society80_advertising_remembered', 1, 'world:society/80'),
  ('ev:society80_newspaper_published', 'ev:society80_human_reads_news', 1, 'world:society/80'),
  ('ev:society80_human_reads_news', 'ev:society80_human_shares_news', 2, 'world:society/80'),
  ('ev:society80_human_shares_news', 'ev:society80_social_network_spreads_news', 1, 'world:society/80'),
  ('ev:society80_human_reads_news', 'ev:human_learns_new', 1, 'world:society/80'),
  ('ev:society80_human_reads_book', 'ev:human_learns_new', 2, 'world:society/80'),
  ('ev:society80_knowledge_available', 'ev:human_learns_new', 3, 'world:society/80'),
  ('ev:society80_library_gives_books', 'ev:society80_human_reads_book', 1, 'world:society/80'),
  ('ev:writing_appears', 'ev:society80_author_writes_text', 1, 'world:society/80'),
  ('ev:society80_author_writes_text', 'ev:society80_copyright_protects_work', 3, 'world:society/80'),
  ('ev:society80_author_writes_text', 'ev:society80_text_published', 1, 'world:society/80'),
  ('ev:society80_author_writes_text', 'ev:society80_author_cites_source', 2, 'world:society/80'),
  ('ev:society80_author_cites_source', 'ev:society80_citation_points_source', 1, 'world:society/80'),
  ('ev:society80_citation_points_source', 'ev:society80_reader_finds_source', 1, 'world:society/80'),
  ('ev:society80_reader_finds_source', 'ev:society80_human_checks_source', 1, 'world:society/80'),
  ('ev:society80_misinformation_spreads', 'ev:society80_human_checks_source', 2, 'world:society/80');
