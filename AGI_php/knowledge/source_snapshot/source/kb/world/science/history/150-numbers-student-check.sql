-- История: числа, системы счёта и проверка исторического знания учеником.
-- Метка строк — source = 'world:history/150'. Источники — Большая российская энциклопедия,
-- Encyclopaedia Britannica, ЮНЕСКО и школьные учебники истории.

DELETE FROM rita_concept WHERE source = 'world:history/150';
DELETE FROM rita_relation WHERE source = 'world:history/150';
DELETE FROM rita_essence WHERE source = 'world:history/150';
DELETE FROM rita_event WHERE source = 'world:history/150';
DELETE FROM rita_causal WHERE source = 'world:history/150';
DELETE FROM rita_domain_member WHERE source = 'world:history/150';
DELETE FROM rita_history WHERE source LIKE 'world:history/150%';
DELETE FROM rita_measure WHERE source LIKE 'world:history/150%';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:historical_numeral_system', 'object', 'система', 'исторический счётный', '', 'f', 'kb', 'world:history/150', 'kb', NULL),
  ('obj:historical_zero', 'object', 'ноль', 'исторический', '', 'm', 'kb', 'world:history/150', 'kb', NULL),
  ('obj:historical_calendar', 'object', 'календарь', 'исторический', '', 'm', 'kb', 'world:history/150', 'kb', NULL),
  ('obj:historical_census', 'object', 'перепись', 'исторический', '', 'f', 'kb', 'world:history/150', 'kb', NULL),
  ('obj:historical_register', 'object', 'реестр', 'исторический', '', 'm', 'kb', 'world:history/150', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:historical_numeral_system', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:history/150', 'kb'),
  ('obj:historical_zero', 'is_a', 'obj:number', NULL, 1, 'kb', 'world:history/150', 'kb'),
  ('obj:historical_calendar', 'is_a', 'obj:historical_document', NULL, 1, 'kb', 'world:history/150', 'kb'),
  ('obj:historical_census', 'is_a', 'obj:historical_process', NULL, 1, 'kb', 'world:history/150', 'kb'),
  ('obj:historical_register', 'is_a', 'obj:historical_document', NULL, 1, 'kb', 'world:history/150', 'kb'),
  ('obj:historical_numeral_system', 'used_for', 'act:count', NULL, 1, 'kb', 'world:history/150', 'kb'),
  ('obj:historical_calendar', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:history/150', 'kb'),
  ('obj:historical_census', 'used_for', 'act:count', NULL, 1, 'kb', 'world:history/150', 'kb'),
  ('obj:historical_register', 'used_for', 'act:count', NULL, 1, 'kb', 'world:history/150', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:historical_numeral_system', 1, 'essential', 'is_a', 'obj:notion', 'историческая счётная система — способ обозначать и записывать числа, принятый в определённом обществе и времени', 'world:history/150 — Большая российская энциклопедия, статья «Системы счисления»'),
  ('obj:historical_zero', 1, 'essential', 'is_a', 'obj:number', 'исторический ноль — знак и понятие, которыми в истории обозначали отсутствие единиц или пустой разряд', 'world:history/150 — Encyclopaedia Britannica, статья «zero»'),
  ('obj:historical_calendar', 1, 'essential', 'is_a', 'obj:historical_document', 'исторический календарь — система счёта длительных промежутков времени с правилами дней, месяцев и лет', 'world:history/150 — Большая российская энциклопедия, статья «Календарь»'),
  ('obj:historical_census', 1, 'essential', 'is_a', 'obj:historical_process', 'историческая перепись — организованный подсчёт населения или хозяйственных объектов в определённое время', 'world:history/150 — Encyclopaedia Britannica, статья «census»'),
  ('obj:historical_register', 1, 'essential', 'is_a', 'obj:historical_document', 'исторический реестр — упорядоченная запись людей, имущества или событий для учёта в прошлом', 'world:history/150 — Большая российская энциклопедия, статья «Реестр»');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:historical_zero_spreads_150', 'obj:historical_zero', 'sg', 'распространяться/распространиться', '', 0, NULL, 'world:history/150'),
  ('ev:historical_census_recorded_150', 'obj:historical_census', 'sg', 'проводиться/проводить', '', 0, NULL, 'world:history/150');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:historical_zero_spreads_150', 'ev:historical_census_recorded_150', 1, 'world:history/150');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:historical_numeral_system', 'base', 'основание десятичной системы счисления', 10, 1, 'ед.', 'современная позиционная система записи чисел', 'kb', 'world:history/150 — Encyclopaedia Britannica, статья «decimal system»'),
  ('obj:historical_zero', 'first_known_use', 'век первого известного нуля как числа', 7, 1, 'век', 'Индия, по сохранившимся математическим источникам', 'kb', 'world:history/150 — Encyclopaedia Britannica, статья «zero»'),
  ('obj:historical_calendar', 'days_in_week', 'число дней в неделе', 7, 1, 'день', 'семидневная неделя, закрепившаяся в календарных традициях', 'kb', 'world:history/150 — Большая российская энциклопедия, статья «Неделя»'),
  ('obj:historical_calendar', 'days_in_year', 'число дней в обычном году юлианского календаря', 365, 1, 'день', 'обычный год без дополнительного високосного дня', 'kb', 'world:history/150 — Encyclopaedia Britannica, статья «Julian calendar»'),
  ('obj:historical_census', 'population_1897', 'население Российской империи по переписи 1897 года', 125640000, 1, 'чел.', 'суммарная численность по первой всеобщей переписи населения Российской империи', 'kb', 'world:history/150 — Большая российская энциклопедия, статья «Первая всеобщая перепись населения Российской империи 1897»'),
  ('obj:historical_register', 'domesday_entries', 'число поселений в Книге Страшного суда', 13000, 1, 'запись', 'округлённая оценка числа поселений и поместий в английском обследовании 1086 года', 'kb', 'world:history/150 — Encyclopaedia Britannica, статья «Domesday Book»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.history', 'obj:historical_numeral_system', 'world:history/150'),
  ('dom:science.history', 'obj:historical_zero', 'world:history/150'),
  ('dom:science.history', 'obj:historical_calendar', 'world:history/150'),
  ('dom:science.history', 'obj:historical_census', 'world:history/150'),
  ('dom:science.history', 'obj:historical_register', 'world:history/150');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.history', 24, 628, '628', 'В 628 году Брахмагупта описал правила действий с нулём и положительными и отрицательными числами.', 'obj:historical_zero', 'world:history/150 — Encyclopaedia Britannica, статья «Brahmagupta»'),
  ('dom:science.history', 25, 1086, '1086', 'В 1086 году в Англии провели обследование земель и населения, сведения которого вошли в Книгу Страшного суда.', 'obj:historical_register', 'world:history/150 — Encyclopaedia Britannica, статья «Domesday Book»'),
  ('dom:science.history', 26, 1582, '1582', 'В 1582 году папа Григорий XIII ввёл календарную реформу, создавшую григорианский календарь.', 'obj:historical_calendar', 'world:history/150 — Encyclopaedia Britannica, статья «Gregorian calendar»'),
  ('dom:science.history', 27, 1897, '1897', 'В 1897 году в Российской империи прошла первая всеобщая перепись населения.', 'obj:historical_census', 'world:history/150 — Большая российская энциклопедия, статья «Первая всеобщая перепись населения Российской империи 1897»');
