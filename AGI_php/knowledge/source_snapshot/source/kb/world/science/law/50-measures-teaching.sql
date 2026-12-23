-- Право: числовые параметры и связи для уроков и проверки ученика.
-- Метка строк — world:law/50. Источники указаны у каждого параметра.

DELETE FROM rita_relation WHERE source = 'world:law/50';
DELETE FROM rita_measure WHERE source LIKE 'world:law/50%';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:constitution', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:law/50', 'kb'),
  ('obj:code', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:law/50', 'kb'),
  ('obj:judge', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:law/50', 'kb'),
  ('obj:lawyer', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:law/50', 'kb'),
  ('obj:prosecutor', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:law/50', 'kb'),
  ('obj:citizen', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:law/50', 'kb'),
  ('obj:human_right', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:law/50', 'kb'),
  ('obj:duty', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:law/50', 'kb'),
  ('obj:offense', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:law/50', 'kb'),
  ('obj:crime', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:law/50', 'kb'),
  ('obj:punishment', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:law/50', 'kb'),
  ('obj:property', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:law/50', 'kb'),
  ('obj:inheritance', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:law/50', 'kb'),
  ('obj:passport', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:law/50', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:citizen', 'majority_age', 'возраст совершеннолетия', 18, 1, 'лет', 'общий возраст наступления совершеннолетия в Российской Федерации', 'kb', 'world:law/50 — Гражданский кодекс Российской Федерации, статья 21'),
  ('obj:passport', 'first_replacement_age', 'возраст первой замены паспорта', 20, 1, 'лет', 'паспорт гражданина Российской Федерации заменяют при достижении этого возраста', 'kb', 'world:law/50 — Постановление Правительства Российской Федерации от 8 июля 1997 года N 828'),
  ('obj:passport', 'second_replacement_age', 'возраст второй замены паспорта', 45, 1, 'лет', 'паспорт гражданина Российской Федерации заменяют при достижении этого возраста', 'kb', 'world:law/50 — Постановление Правительства Российской Федерации от 8 июля 1997 года N 828'),
  ('obj:constitution', 'article_count', 'число статей Конституции Российской Федерации', 137, 1, 'статей', 'число статей в действующей Конституции Российской Федерации', 'kb', 'world:law/50 — Конституция Российской Федерации, официальный текст'),
  ('obj:constitution', 'chapter_count', 'число глав Конституции Российской Федерации', 9, 1, 'глав', 'Конституция Российской Федерации состоит из девяти глав', 'kb', 'world:law/50 — Конституция Российской Федерации, официальный текст'),
  ('obj:human_right', 'declaration_article_count', 'число статей Всеобщей декларации прав человека', 30, 1, 'статей', 'число статей во Всеобщей декларации прав человека', 'kb', 'world:law/50 — Организация Объединённых Наций, Всеобщая декларация прав человека'),
  ('obj:law', 'general_limitation_period', 'общий срок исковой давности', 3, 1, 'лет', 'общий срок исковой давности по гражданским требованиям, если законом не установлен иной срок', 'kb', 'world:law/50 — Гражданский кодекс Российской Федерации, статья 196'),
  ('obj:inheritance', 'acceptance_period', 'срок принятия наследства', 6, 1, 'месяцев', 'наследство принимают в течение шести месяцев со дня открытия наследства', 'kb', 'world:law/50 — Гражданский кодекс Российской Федерации, статья 1154'),
  ('obj:appeal', 'civil_appeal_period', 'срок апелляционного обжалования решения суда', 1, 1, 'месяц', 'общий срок подачи апелляционной жалобы на решение суда по гражданскому делу', 'kb', 'world:law/50 — Гражданский процессуальный кодекс Российской Федерации, статья 321'),
  ('obj:appeal', 'cassation_period', 'срок кассационного обжалования', 3, 1, 'месяца', 'общий срок подачи кассационной жалобы на вступившие в силу судебные постановления по гражданскому делу', 'kb', 'world:law/50 — Гражданский процессуальный кодекс Российской Федерации, статья 376.1'),
  ('obj:crime', 'general_criminal_responsibility_age', 'общий возраст уголовной ответственности', 16, 1, 'лет', 'уголовная ответственность по общему правилу наступает с шестнадцати лет', 'kb', 'world:law/50 — Уголовный кодекс Российской Федерации, статья 20'),
  ('obj:crime', 'serious_criminal_responsibility_age', 'возраст уголовной ответственности за отдельные преступления', 14, 1, 'лет', 'за перечисленные в законе преступления уголовная ответственность наступает с четырнадцати лет', 'kb', 'world:law/50 — Уголовный кодекс Российской Федерации, статья 20');
