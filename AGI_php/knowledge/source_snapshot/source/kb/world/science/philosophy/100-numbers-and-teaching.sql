-- Философия, задача 100: числовые параметры и связи для проверки ученика.
-- Новых понятий нет: используются понятия предыдущих задач этой ветви.
-- Числа — исторические даты и принятые в учебной традиции количества; даты с пометой
-- «приблизительно» не претендуют на точность до года.
-- Источники: Большая российская энциклопедия, статьи «Стоицизм», «Эпикуреизм»,
-- «Скептицизм», «Рационализм», «Эмпиризм», «Прагматизм», «Утилитаризм»,
-- «Деонтология», «Релятивизм», «Детерминизм», «Гуманизм», «Эстетика»;
-- учебник логики для средней школы. Метка строк — world:philosophy/100.

DELETE FROM rita_relation WHERE source = 'world:philosophy/100';
DELETE FROM rita_measure WHERE source LIKE 'world:philosophy/100%';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:truth', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:philosophy/100', 'kb'),
  ('obj:cognition', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:philosophy/100', 'kb'),
  ('obj:reason', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:philosophy/100', 'kb'),
  ('obj:consciousness', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:philosophy/100', 'kb'),
  ('obj:being', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:philosophy/100', 'kb'),
  ('obj:aesthetics', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:philosophy/100', 'kb'),
  ('obj:good', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:philosophy/100', 'kb'),
  ('obj:justice', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:philosophy/100', 'kb'),
  ('obj:freedom_phil', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:philosophy/100', 'kb'),
  ('obj:responsibility', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:philosophy/100', 'kb'),
  ('obj:life_meaning', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:philosophy/100', 'kb'),
  ('obj:dialogue_method', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:philosophy/100', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:skepticism', 'origin_year', 'приблизительный год возникновения античного скептицизма', -360, 1, 'год', 'учение связывают с Пирроном из Элиды, дата приблизительная', 'kb', 'world:philosophy/100 — Большая российская энциклопедия, статья «Скептицизм»'),
  ('obj:rationalism', 'discourse_year', 'год публикации «Рассуждения о методе»', 1637, 1, 'год', 'труд Рене Декарта считается одним из важнейших текстов рационализма', 'kb', 'world:philosophy/100 — Большая российская энциклопедия, статья «Рационализм»'),
  ('obj:empiricism', 'essay_year', 'год публикации «Опыта о человеческом разумении»', 1690, 1, 'год', 'труд Джона Локка изложил классический вариант эмпиризма', 'kb', 'world:philosophy/100 — Большая российская энциклопедия, статья «Эмпиризм»'),
  ('obj:pragmatism', 'term_year', 'год появления термина «прагматизм»', 1878, 1, 'год', 'термин связан со статьёй Чарльза Пирса «Как сделать наши идеи ясными»', 'kb', 'world:philosophy/100 — Большая российская энциклопедия, статья «Прагматизм»'),
  ('obj:utilitarianism', 'principle_year', 'год публикации «Введения в основания нравственности и законодательства»', 1789, 1, 'год', 'книга Иеремии Бентама систематизировала классический утилитаризм', 'kb', 'world:philosophy/100 — Большая российская энциклопедия, статья «Утилитаризм»'),
  ('obj:deontology', 'groundwork_year', 'год публикации «Основоположения метафизики нравов»', 1785, 1, 'год', 'труд Иммануила Канта изложил учение о долге и категорическом императиве', 'kb', 'world:philosophy/100 — Большая российская энциклопедия, статья «Деонтология»'),
  ('obj:relativism', 'protagoras_year', 'приблизительный год деятельности Протагора', -450, 1, 'год', 'Протагор связывал суждение о вещах с человеком как мерой, дата приблизительная', 'kb', 'world:philosophy/100 — Большая российская энциклопедия, статья «Протагор»'),
  ('obj:determinism', 'laplace_year', 'год публикации «Философского опыта о вероятностях»', 1814, 1, 'год', 'Пьер-Симон Лаплас изложил классическую формулировку идеи причинной обусловленности', 'kb', 'world:philosophy/100 — Большая российская энциклопедия, статья «Детерминизм»'),
  ('obj:stoicism', 'school_year', 'приблизительный год основания школы стоиков', -300, 1, 'год', 'Зенон Китийский начал преподавать в Афинах около 300 года до н. э.', 'kb', 'world:philosophy/100 — Большая российская энциклопедия, статья «Стоицизм»'),
  ('obj:epicureanism', 'garden_year', 'год основания школы «Сад»', -306, 1, 'год', 'Эпикур основал школу в Афинах в 306 году до н. э.', 'kb', 'world:philosophy/100 — Большая российская энциклопедия, статья «Эпикур»'),
  ('obj:aesthetics', 'term_year', 'год выхода труда «Эстетика»', 1750, 1, 'год', 'Александр Баумгартен ввёл термин в название своего труда', 'kb', 'world:philosophy/100 — Большая российская энциклопедия, статья «Эстетика»'),
  ('obj:inference', 'valid_mood_count', 'число традиционно выделяемых правильных модусов категорического силлогизма', 24, 1, 'шт', 'в учебной логике учитываются модусы четырёх фигур силлогизма', 'kb', 'world:philosophy/100 — учебник логики для средней школы, раздел о категорическом силлогизме');
