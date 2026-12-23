-- Программирование и данные: связи ветви с остальной картиной мира и поздняя история области после 2007 года.
-- Новых понятий нет: связи соединяют уже созданные понятия (программа, программный код, данные, компьютер,
-- интернет, сайт, шифрование) с миром и уточняют части и назначение. История продолжает нумерацию шагов
-- dom:technology.computing (последний записанный шаг — 2007 год, n = 17). Метка строк — source = 'world:computing/90'.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: школьные учебники информатики, разделы «Программы и данные», «Компьютер», «Компьютерные сети»;
-- документация проектов Python, Android, Go, TypeScript, Swift, Kubernetes, Rust; публикации DeepMind и OpenAI.

DELETE FROM rita_relation WHERE source = 'world:computing/90';
DELETE FROM rita_history WHERE source LIKE 'world:computing/90%';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:program', 'has_part', 'obj:source_code', 1, 1, 'kb', 'world:computing/90', 'kb'),
  ('obj:program', 'used_for', 'act:work', NULL, 1, 'kb', 'world:computing/90', 'kb'),
  ('obj:program', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:computing/90', 'kb'),
  ('obj:programming', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:computing/90', 'kb'),
  ('obj:programming', 'has_part', 'obj:program_test', NULL, 3, 'kb', 'world:computing/90', 'kb'),
  ('obj:data', 'used_for', 'act:work', NULL, 1, 'kb', 'world:computing/90', 'kb'),
  ('obj:data', 'used_for', 'act:learn_new', NULL, 2, 'kb', 'world:computing/90', 'kb'),
  ('obj:website', 'has_part', 'obj:source_code', 1, 2, 'kb', 'world:computing/90', 'kb'),
  ('obj:website', 'used_for', 'act:read', NULL, 2, 'kb', 'world:computing/90', 'kb'),
  ('obj:internet', 'has_part', 'obj:server', 1, 1, 'kb', 'world:computing/90', 'kb'),
  ('obj:internet', 'has_part', 'obj:website', 1, 2, 'kb', 'world:computing/90', 'kb'),
  ('obj:internet', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:computing/90', 'kb'),
  ('obj:internet', 'used_for', 'act:learn_new', NULL, 2, 'kb', 'world:computing/90', 'kb'),
  ('obj:computer', 'has_part', 'obj:operating_system', 1, 7, 'kb', 'world:computing/90', 'kb'),
  ('obj:computer', 'used_for', 'act:count', NULL, 1, 'kb', 'world:computing/90', 'kb'),
  ('obj:computer', 'used_for', 'act:write_programs', NULL, 2, 'kb', 'world:computing/90', 'kb'),
  ('obj:computer', 'used_for', 'act:learn_new', NULL, 3, 'kb', 'world:computing/90', 'kb'),
  ('obj:computer', 'made_of', 'obj:metal', NULL, 1, 'kb', 'world:computing/90', 'kb'),
  ('obj:computer', 'made_of', 'obj:plastic', NULL, 2, 'kb', 'world:computing/90', 'kb'),
  ('obj:computer', 'made_of', 'obj:glass', NULL, 3, 'kb', 'world:computing/90', 'kb'),
  ('obj:computer', 'made_of', 'obj:silicon', NULL, 4, 'kb', 'world:computing/90', 'kb'),
  ('obj:encryption', 'has_part', 'obj:encryption_key', 1, 1, 'kb', 'world:computing/90', 'kb');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.computing', 18, 2008, '2008', 'В 2008 году вышла версия языка Python 3.0, в которой разработчики изменили ряд правил языка ради стройности и совместимости на будущее.', 'obj:programming_language', 'world:computing/90 — Python Software Foundation, сообщение о выпуске Python 3.0, 2008'),
  ('dom:technology.computing', 19, 2008, '2008', 'В 2008 году вышла первая версия операционной системы Android для смартфонов, и для неё начали писать приложения на языке Java.', 'obj:operating_system', 'world:computing/90 — Open Handset Alliance, сообщение о выпуске Android 1.0, 2008'),
  ('dom:technology.computing', 20, 2009, '2009', 'В 2009 году фирма Google представила язык программирования Go, рассчитанный на простую и быструю разработку сетевых программ.', 'obj:programming_language', 'world:computing/90 — Google Open Source Blog, «Introducing Go», 2009'),
  ('dom:technology.computing', 21, 2012, '2012', 'В 2012 году фирма Microsoft представила язык TypeScript — расширение языка JavaScript со строгими типами.', 'obj:programming_language', 'world:computing/90 — Microsoft, анонс языка TypeScript, 2012'),
  ('dom:technology.computing', 22, 2014, '2014', 'В 2014 году фирма Apple представила язык программирования Swift для создания приложений для её устройств.', 'obj:programming_language', 'world:computing/90 — Apple, анонс языка Swift на конференции WWDC, 2014'),
  ('dom:technology.computing', 23, 2014, '2014', 'В 2014 году фирма Google представила систему Kubernetes для управления множеством контейнеров с программами на серверах.', 'obj:program', 'world:computing/90 — Google Cloud Blog, анонс Kubernetes, 2014'),
  ('dom:technology.computing', 24, 2015, '2015', 'В 2015 году вышел первый стабильный выпуск языка программирования Rust, который проверяет безопасность работы с памятью ещё при сборке программы.', 'obj:programming_language', 'world:computing/90 — Rust Blog, «Announcing Rust 1.0», 2015'),
  ('dom:technology.computing', 25, 2016, '2016', 'В 2016 году программа AlphaGo, построенная на искусственных нейронных сетях, выиграла матч у южнокорейского мастера игры в го Ли Седоля.', 'obj:artificial_intelligence', 'world:computing/90 — DeepMind, сообщение о матче AlphaGo и Ли Седоля, 2016'),
  ('dom:technology.computing', 26, 2017, '2017', 'В 2017 году исследователи описали архитектуру нейронной сети Transformer, которая стала основой многих современных языковых моделей.', 'obj:artificial_intelligence', 'world:computing/90 — Vaswani et al., «Attention Is All You Need», arXiv, 2017'),
  ('dom:technology.computing', 27, 2020, '2020', 'В 2020 году завершилась поддержка второй ветви языка Python: разработчики перешли на Python 3.', 'obj:programming_language', 'world:computing/90 — Python Software Foundation, «Python 2.7.18 released», 2020'),
  ('dom:technology.computing', 28, 2022, '2022', 'В 2022 году фирма OpenAI открыла доступ к диалоговой программе ChatGPT, которая отвечает на вопросы на обычном языке.', 'obj:artificial_intelligence', 'world:computing/90 — OpenAI, «Introducing ChatGPT», 2022'),
  ('dom:technology.computing', 29, 2023, '2023', 'В 2023 году фирма OpenAI представила языковую модель GPT-4, которая решает задачи на тексте и изображениях.', 'obj:artificial_intelligence', 'world:computing/90 — OpenAI, «GPT-4», 2023');
