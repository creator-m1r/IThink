-- Общество: история информации и связи людей — продолжение истории области после 2007 года, а также
-- исторические вехи информации, которые раньше последнего шага области и потому записаны фактами к понятиям.
-- Метка строк — source = 'world:society/90'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- История области в 40-history.sql уже доходит до 2007 года, поэтому шаги n = 15…27 продолжают нумерацию
-- и не убывают по времени: они рассказывают о средствах связи и информации после 2007 года. Более ранние вехи
-- (первая газета, журнал, энциклопедия Дидро, телеграфные агентства, радио, Википедия 2001 года) записаны
-- фактами к уже существующим понятиям: в rita_history их год был бы раньше последнего шага области.
-- Сведения: Большая российская энциклопедия (статьи «Газета», «Журнал», «Энциклопедия», «Википедия»,
-- «Интернет», «Авторское право»); Encyclopaedia Britannica (статьи «Newspaper», «Reuters», «Wikipedia»,
-- «WhatsApp», «Instagram», «Telegram», «General Data Protection Regulation»); Международный союз электросвязи,
-- отчёты о числе пользователей интернета. Нейтрально, без оценок и политики (Rita/docs/23-SAFETY.md).

DELETE FROM rita_history WHERE source LIKE 'world:society/90%';
DELETE FROM rita_essence WHERE source = 'world:society/90';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:society', 15, 2009, '2009', 'В 2009 году начал работать мессенджер WhatsApp для обмена сообщениями через интернет.', 'obj:information', 'world:society/90 — Encyclopaedia Britannica, статья «WhatsApp»'),
  ('dom:society', 16, 2010, '2010', 'В 2010 году появилось приложение Instagram для обмена фотографиями и короткими сообщениями.', 'obj:social_network', 'world:society/90 — Encyclopaedia Britannica, статья «Instagram»'),
  ('dom:society', 17, 2011, '2011', 'В 2011 году появилось приложение Snapchat для обмена сообщениями с исчезающими фотографиями.', 'obj:social_network', 'world:society/90 — Encyclopaedia Britannica, статья «Snapchat»'),
  ('dom:society', 18, 2012, '2012', 'В 2012 году социальная сеть Facebook сообщила о миллиарде активных пользователей в месяц.', 'obj:social_network', 'world:society/90 — Encyclopaedia Britannica, статья «Facebook»'),
  ('dom:society', 19, 2013, '2013', 'В 2013 году начал работать мессенджер Telegram для обмена сообщениями через интернет.', 'obj:information', 'world:society/90 — Encyclopaedia Britannica, статья «Telegram»'),
  ('dom:society', 20, 2014, '2014', 'В 2014 году компания Facebook приобрела мессенджер WhatsApp.', 'obj:social_network', 'world:society/90 — Encyclopaedia Britannica, статья «WhatsApp»'),
  ('dom:society', 21, 2015, '2015', 'В 2015 году число статей в английской Википедии превысило пять миллионов.', 'obj:encyclopedia', 'world:society/90 — Encyclopaedia Britannica, статья «Wikipedia»'),
  ('dom:society', 22, 2016, '2016', 'В 2016 году, по данным Международного союза электросвязи, интернетом пользовались три с половиной миллиарда человек.', 'obj:internet', 'world:society/90 — Международный союз электросвязи, отчёт «ICT Facts and Figures 2016»'),
  ('dom:society', 23, 2017, '2017', 'В 2017 году, по данным Международного союза электросвязи, интернетом пользовались около половины жителей Земли.', 'obj:internet', 'world:society/90 — Международный союз электросвязи, отчёт «Измерение информационного общества», 2017'),
  ('dom:society', 24, 2018, '2018', 'В 2018 году в Европейском союзе начал применяться Общий регламент по защите данных, который установил правила обращения со сведениями о людях.', 'obj:information', 'world:society/90 — Encyclopaedia Britannica, статья «General Data Protection Regulation»'),
  ('dom:society', 25, 2019, '2019', 'В 2019 году исполнилось тридцать лет со дня, когда Тим Бернерс-Ли предложил проект Всемирной паутины.', 'obj:internet', 'world:society/90 — CERN, статья «The birth of the Web»'),
  ('dom:society', 26, 2020, '2020', 'В 2020 году, по оценкам, число пользователей социальных сетей в мире превысило три с половиной миллиарда.', 'obj:social_network', 'world:society/90 — We Are Social и Hootsuite, отчёт «Digital 2020»'),
  ('dom:society', 27, 2021, '2021', 'В 2021 году, по данным Международного союза электросвязи, число пользователей интернета в мире превысило четыре с половиной миллиарда.', 'obj:internet', 'world:society/90 — Международный союз электросвязи, отчёт о подключении к интернету, 2021');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:newspaper', 3, 'fact', 'fact', '', 'Первой регулярной газетой считают еженедельное издание Relation, которое начали выпускать в Страсбурге в 1605 году.', 'world:society/90 — Encyclopaedia Britannica, статья «Newspaper»'),
  ('obj:newspaper', 4, 'fact', 'fact', '', 'В 1702 году в Англии начала выходить ежедневная газета The Daily Courant.', 'world:society/90 — Encyclopaedia Britannica, статья «Newspaper»'),
  ('obj:magazine', 3, 'fact', 'fact', '', 'В 1665 году во Франции начал выходить «Журнал учёных», один из первых научных журналов.', 'world:society/90 — Encyclopaedia Britannica, статья «Journal des savants»'),
  ('obj:encyclopedia', 3, 'fact', 'fact', '', 'В 1751 году во Франции вышел первый том «Энциклопедии» Дени Дидро и Жана Лерона Д’Аламбера.', 'world:society/90 — Большая российская энциклопедия, статья «Энциклопедия»'),
  ('obj:news', 3, 'fact', 'fact', '', 'В 1851 году в Лондоне основано телеграфное агентство Reuters, которое передавало новости между городами и странами.', 'world:society/90 — Encyclopaedia Britannica, статья «Reuters»'),
  ('obj:information', 3, 'fact', 'fact', '', 'В 1895 году Александр Попов показал прибор, который принимал электрические сигналы без проводов.', 'world:society/90 — Большая российская энциклопедия, статья «Попов, Александр Степанович»'),
  ('obj:encyclopedia', 4, 'fact', 'fact', '', 'В 2001 году начал работать сайт Википедии — свободной энциклопедии, которую пишут добровольцы.', 'world:society/90 — Encyclopaedia Britannica, статья «Wikipedia»'),
  ('obj:web_search', 3, 'fact', 'fact', '', 'В 1998 году заработала поисковая система Google, основанная Ларри Пейджем и Сергеем Брином.', 'world:society/90 — Encyclopaedia Britannica, статья «Google»'),
  ('obj:copyright', 3, 'fact', 'fact', '', 'В 1886 году в Берне приняли конвенцию об охране литературных и художественных произведений.', 'world:society/90 — Большая российская энциклопедия, статья «Бернская конвенция»'),
  ('obj:social_network', 3, 'fact', 'fact', '', 'В 2004 году начала работать социальная сеть Facebook, созданная Марком Цукербергом.', 'world:society/90 — Encyclopaedia Britannica, статья «Facebook»'),
  ('obj:social_network', 4, 'fact', 'fact', '', 'В 2006 году начал работать сервис коротких сообщений Twitter.', 'world:society/90 — Encyclopaedia Britannica, статья «Twitter»');
