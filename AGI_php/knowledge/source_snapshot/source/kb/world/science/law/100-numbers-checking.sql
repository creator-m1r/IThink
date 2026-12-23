-- Право: дополнительные числа для проверки ученика и связи понятий, используемые в обучении.
-- Новых понятий нет: применяются понятия предыдущих задач ветви.
-- Метка строк — world:law/100. Источники указаны у каждого параметра.

DELETE FROM rita_relation WHERE source = 'world:law/100';
DELETE FROM rita_measure WHERE source LIKE 'world:law/100%';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:legal_system', 'has_part', 'obj:legal_principle', NULL, 1, 'kb', 'world:law/100', 'kb'),
  ('obj:legal_system', 'has_part', 'obj:legislation', NULL, 2, 'kb', 'world:law/100', 'kb'),
  ('obj:legal_principle', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:law/100', 'kb'),
  ('obj:legal_norm', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:law/100', 'kb'),
  ('obj:legal_act', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:law/100', 'kb'),
  ('obj:legal_relation', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:law/100', 'kb'),
  ('obj:legal_fact', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:law/100', 'kb'),
  ('obj:legal_entity', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:law/100', 'kb'),
  ('obj:legal_procedure', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:law/100', 'kb'),
  ('obj:jurisdiction', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:law/100', 'kb'),
  ('obj:public_law', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:law/100', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:legal_act', 'child_rights_article_count', 'число статей Конвенции о правах ребёнка', 54, 1, 'статей', 'число статей в Конвенции о правах ребёнка, принятой Генеральной Ассамблеей ООН', 'kb', 'world:law/100 — Организация Объединённых Наций, «Convention on the Rights of the Child»'),
  ('obj:legal_act', 'rome_statute_article_count', 'число статей Римского статута', 128, 1, 'статей', 'число статей в Римском статуте Международного уголовного суда', 'kb', 'world:law/100 — Международный уголовный суд, «Rome Statute»'),
  ('obj:legal_act', 'paris_agreement_article_count', 'число статей Парижского соглашения', 29, 1, 'статей', 'число статей в Парижском соглашении по климату', 'kb', 'world:law/100 — Рамочная конвенция ООН об изменении климата, «The Paris Agreement»'),
  ('obj:legal_act', 'gdpr_article_count', 'число статей Общего регламента по защите данных', 99, 1, 'статей', 'число статей в Общем регламенте Европейского союза по защите данных', 'kb', 'world:law/100 — Европейская комиссия, «General Data Protection Regulation»'),
  ('obj:legal_act', 'iccpr_article_count', 'число статей Международного пакта о гражданских и политических правах', 53, 1, 'статей', 'число статей в Международном пакте о гражданских и политических правах', 'kb', 'world:law/100 — Организация Объединённых Наций, «International Covenant on Civil and Political Rights»'),
  ('obj:legal_act', 'icescr_article_count', 'число статей Международного пакта об экономических социальных и культурных правах', 31, 1, 'статей', 'число статей в Международном пакте об экономических, социальных и культурных правах', 'kb', 'world:law/100 — Организация Объединённых Наций, «International Covenant on Economic, Social and Cultural Rights»'),
  ('obj:legal_act', 'crpd_article_count', 'число статей Конвенции о правах инвалидов', 50, 1, 'статей', 'число статей в Конвенции о правах инвалидов без факультативного протокола', 'kb', 'world:law/100 — Организация Объединённых Наций, «Convention on the Rights of Persons with Disabilities»'),
  ('obj:legal_act', 'cedaw_article_count', 'число статей Конвенции о ликвидации дискриминации в отношении женщин', 30, 1, 'статей', 'число статей в Конвенции о ликвидации всех форм дискриминации в отношении женщин', 'kb', 'world:law/100 — Организация Объединённых Наций, «Convention on the Elimination of All Forms of Discrimination against Women»'),
  ('obj:legal_act', 'echr_article_count', 'число статей Европейской конвенции о правах человека', 59, 1, 'статей', 'число статей в Конвенции о защите прав человека и основных свобод', 'kb', 'world:law/100 — Совет Европы, «Convention for the Protection of Human Rights and Fundamental Freedoms»'),
  ('obj:administrative_offense', 'administrative_responsibility_age', 'общий возраст административной ответственности', 16, 1, 'лет', 'административная ответственность по общему правилу наступает с шестнадцати лет', 'kb', 'world:law/100 — Кодекс Российской Федерации об административных правонарушениях, статья 2.3'),
  ('obj:administrative_penalty', 'administrative_arrest_maximum', 'максимальный срок административного ареста', 15, 1, 'суток', 'административный арест по общему правилу назначают на срок до пятнадцати суток', 'kb', 'world:law/100 — Кодекс Российской Федерации об административных правонарушениях, статья 3.9'),
  ('obj:punishment', 'mandatory_work_maximum', 'максимальный срок обязательных работ', 480, 1, 'часов', 'обязательные работы как вид уголовного наказания назначают на срок от шестидесяти до четырёхсот восьмидесяти часов', 'kb', 'world:law/100 — Уголовный кодекс Российской Федерации, статья 49');
