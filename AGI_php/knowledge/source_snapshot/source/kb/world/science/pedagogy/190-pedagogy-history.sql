-- Педагогика: развитие области после Инчхонской декларации.
-- Новых понятий, связей, событий и параметров нет: используются понятия предыдущих задач.
-- Метка строк — source = 'world:pedagogy/190'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: ЮНЕСКО, ОЭСР, Европейская комиссия.

DELETE FROM rita_history WHERE source LIKE 'world:pedagogy/190%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.pedagogy', 27, 2024, '2024', 'В 2024 году ЮНЕСКО опубликовала рамку компетенций в области искусственного интеллекта для учителей, описав необходимые знания, умения и ценности педагогов.', 'obj:competence', 'world:pedagogy/190 — ЮНЕСКО, «AI competency framework for teachers»'),
  ('dom:science.pedagogy', 28, 2024, '2024', 'В 2024 году ЮНЕСКО опубликовала рамку компетенций в области искусственного интеллекта для учащихся, связав её с ответственным и человекоориентированным использованием технологии.', 'obj:competence', 'world:pedagogy/190 — ЮНЕСКО, «AI competency framework for students»'),
  ('dom:science.pedagogy', 29, 2024, '2024', 'В 2024 году ЮНЕСКО представила глобальный доклад мониторинга образования о лидерстве в образовании и роли руководителей в улучшении обучения.', 'obj:education', 'world:pedagogy/190 — ЮНЕСКО, «Global Education Monitoring Report 2024/5: Leadership in education»'),
  ('dom:science.pedagogy', 30, 2024, '2024', 'В 2024 году ОЭСР выпустила обзор образования с международными показателями доступа к образованию, учебных результатов и условий работы педагогов.', 'obj:education', 'world:pedagogy/190 — ОЭСР, «Education at a Glance 2024»'),
  ('dom:science.pedagogy', 31, 2024, '2024', 'В 2024 году Европейская комиссия опубликовала обзор образования и подготовки кадров, сопоставив прогресс стран по европейским целям образования.', 'obj:education', 'world:pedagogy/190 — Европейская комиссия, «Education and Training Monitor 2024»'),
  ('dom:science.pedagogy', 32, 2024, '2024', 'В 2024 году ОЭСР опубликовала обзор образовательной политики о преобразовании преподавания и поддержке профессии учителя.', 'obj:teacher_training', 'world:pedagogy/190 — ОЭСР, «Education Policy Outlook 2024»'),
  ('dom:science.pedagogy', 33, 2025, '2025', 'В 2025 году ОЭСР продолжила ежегодный сравнительный обзор образования и обновила международные показатели образовательных систем.', 'obj:education', 'world:pedagogy/190 — ОЭСР, «Education at a Glance 2025»'),
  ('dom:science.pedagogy', 34, 2025, '2025', 'В 2025 году международная педагогическая повестка продолжила связывать цифровые технологии с подготовкой учителей, доступностью образования и защитой прав учащихся.', 'obj:educational_technology', 'world:pedagogy/190 — ЮНЕСКО, «AI competency framework for teachers» и «AI competency framework for students»');
