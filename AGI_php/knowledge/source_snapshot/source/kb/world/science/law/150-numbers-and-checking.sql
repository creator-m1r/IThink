-- Право: числа для проверки ученика и дополнительные связи учебного графа.
-- Новых понятий, событий и шагов истории нет; используются понятия предыдущих задач.
-- Метка строк — world:law/150. Источники указаны у каждого параметра.

DELETE FROM rita_relation WHERE source = 'world:law/150';
DELETE FROM rita_measure WHERE source LIKE 'world:law/150%';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:legal_subject', 'has_part', 'obj:legal_status', NULL, 1, 'kb', 'world:law/150', 'kb'),
  ('obj:legal_subject', 'has_part', 'obj:legal_interest', NULL, 2, 'kb', 'world:law/150', 'kb'),
  ('obj:legal_regulation', 'has_part', 'obj:legal_prescription', NULL, 1, 'kb', 'world:law/150', 'kb'),
  ('obj:legal_regulation', 'has_part', 'obj:legal_sanction', NULL, 2, 'kb', 'world:law/150', 'kb'),
  ('obj:legal_dispute', 'has_part', 'obj:legal_complaint', NULL, 4, 'kb', 'world:law/150', 'kb'),
  ('obj:legal_dispute', 'has_part', 'obj:legal_representative', NULL, 5, 'kb', 'world:law/150', 'kb'),
  ('obj:legal_status', 'has_part', 'obj:legal_personality', NULL, 4, 'kb', 'world:law/150', 'kb'),
  ('obj:legal_status', 'has_part', 'obj:capacity_to_act', NULL, 5, 'kb', 'world:law/150', 'kb'),
  ('obj:legal_procedure', 'used_for', 'act:reason', NULL, 3, 'kb', 'world:law/150', 'kb'),
  ('obj:legal_remedy', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:law/150', 'kb'),
  ('obj:legality', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:law/150', 'kb'),
  ('obj:judicial_power', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:law/150', 'kb'),
  ('obj:legal_act', 'used_for', 'act:reason', NULL, 4, 'kb', 'world:law/150', 'kb'),
  ('obj:legal_expertise', 'used_for', 'act:reason', NULL, 3, 'kb', 'world:law/150', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:legal_act', 'un_charter_article_count', 'число статей Устава ООН', 111, 1, 'статей', 'Устав Организации Объединённых Наций состоит из ста одиннадцати статей', 'kb', 'world:law/150 — Организация Объединённых Наций, «Charter of the United Nations»'),
  ('obj:legal_act', 'unc_law_of_sea_article_count', 'число статей Конвенции ООН по морскому праву', 320, 1, 'статей', 'Конвенция ООН по морскому праву состоит из трёхсот двадцати статей', 'kb', 'world:law/150 — Организация Объединённых Наций, «United Nations Convention on the Law of the Sea»'),
  ('obj:legal_act', 'vienna_treaties_article_count', 'число статей Венской конвенции о праве международных договоров', 85, 1, 'статей', 'Венская конвенция о праве международных договоров содержит восемьдесят пять статей', 'kb', 'world:law/150 — Организация Объединённых Наций, «Vienna Convention on the Law of Treaties»'),
  ('obj:legal_act', 'vienna_diplomatic_article_count', 'число статей Венской конвенции о дипломатических сношениях', 53, 1, 'статей', 'Венская конвенция о дипломатических сношениях содержит пятьдесят три статьи', 'kb', 'world:law/150 — Организация Объединённых Наций, «Vienna Convention on Diplomatic Relations»'),
  ('obj:legal_act', 'genocide_convention_article_count', 'число статей Конвенции о предупреждении геноцида', 19, 1, 'статей', 'Конвенция о предупреждении преступления геноцида и наказании за него содержит девятнадцать статей', 'kb', 'world:law/150 — Организация Объединённых Наций, «Convention on the Prevention and Punishment of the Crime of Genocide»'),
  ('obj:legal_act', 'torture_convention_article_count', 'число статей Конвенции против пыток', 33, 1, 'статей', 'Конвенция против пыток и других жестоких видов обращения содержит тридцать три статьи', 'kb', 'world:law/150 — Организация Объединённых Наций, «Convention against Torture»'),
  ('obj:legal_act', 'refugee_convention_article_count', 'число статей Конвенции о статусе беженцев', 46, 1, 'статей', 'Конвенция о статусе беженцев содержит сорок шесть статей', 'kb', 'world:law/150 — Организация Объединённых Наций, «Convention relating to the Status of Refugees»'),
  ('obj:legal_act', 'racial_discrimination_convention_article_count', 'число статей Конвенции о ликвидации расовой дискриминации', 25, 1, 'статей', 'Конвенция о ликвидации всех форм расовой дискриминации содержит двадцать пять статей', 'kb', 'world:law/150 — Организация Объединённых Наций, «International Convention on the Elimination of All Forms of Racial Discrimination»'),
  ('obj:legal_act', 'corruption_convention_article_count', 'число статей Конвенции ООН против коррупции', 71, 1, 'статей', 'Конвенция Организации Объединённых Наций против коррупции содержит семьдесят одну статью', 'kb', 'world:law/150 — Организация Объединённых Наций, «United Nations Convention against Corruption»'),
  ('obj:legal_act', 'organized_crime_convention_article_count', 'число статей Конвенции против транснациональной преступности', 41, 1, 'статей', 'Конвенция против транснациональной организованной преступности содержит сорок одну статью', 'kb', 'world:law/150 — Организация Объединённых Наций, «United Nations Convention against Transnational Organized Crime»'),
  ('obj:legal_act', 'us_constitution_article_count', 'число статей Конституции США', 7, 1, 'статей', 'Конституция США состоит из семи статей', 'kb', 'world:law/150 — Национальный архив США, «The Constitution of the United States»'),
  ('obj:legal_act', 'european_social_charter_article_count', 'число статей пересмотренной Европейской социальной хартии', 31, 1, 'статей', 'Пересмотренная Европейская социальная хартия содержит тридцать одну статью', 'kb', 'world:law/150 — Совет Европы, «European Social Charter»'),
  ('obj:legal_act', 'whaling_convention_article_count', 'число статей Международной конвенции по регулированию китобойного промысла', 15, 1, 'статей', 'Международная конвенция по регулированию китобойного промысла содержит пятнадцать статей', 'kb', 'world:law/150 — Международная китобойная комиссия, «International Convention for the Regulation of Whaling»'),
  ('obj:legal_act', 'un_convention_discrimination_women_article_count', 'число статей Конвенции о ликвидации дискриминации женщин', 30, 1, 'статей', 'Конвенция о ликвидации всех форм дискриминации в отношении женщин содержит тридцать статей', 'kb', 'world:law/150 — Организация Объединённых Наций, «Convention on the Elimination of All Forms of Discrimination against Women»');
