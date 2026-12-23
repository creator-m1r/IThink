-- История: продолжение хронологии после существующих шагов 1–15 (source = 'world:history/40').
-- Ранние шаги требуют перенумерации истории в файлах предыдущих задач: ключ таблицы — область и номер.

DELETE FROM rita_history WHERE source LIKE 'world:history/40%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.history', 16, 1993, '1993', 'В 1993 году CERN объявил технологию Всемирной паутины свободной для использования.', 'obj:internet', 'world:history/40 — CERN, The birth of the Web'),
  ('dom:science.history', 17, 1998, '1998', 'В 1998 году был выведен на орбиту первый модуль Международной космической станции «Заря».', 'obj:cosmonautics', 'world:history/40 — NASA, International Space Station facts and figures'),
  ('dom:science.history', 18, 2012, '2012', 'В 2012 году марсоход «Кьюриосити» совершил посадку на Марсе.', 'obj:cosmonautics', 'world:history/40 — NASA, Mars Science Laboratory mission overview');
