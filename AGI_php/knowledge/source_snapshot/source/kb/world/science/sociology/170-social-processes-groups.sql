-- Социология: социальные процессы, типы групп и понятия общественной организации.
-- Метка строк — source = 'world:sociology/170'. События, история и параметры не добавляются.
-- Источники: Большая российская энциклопедия, статьи «Социальная санкция», «Социальный конфликт»,
-- «Социальная сплочённость», «Социальное изменение», «Социальное действие», «Социальное взаимодействие»,
-- «Референтная группа», «Социальная организация»; учебник социологии под редакцией В. А. Ядова.

DELETE FROM rita_concept WHERE source = 'world:sociology/170';
DELETE FROM rita_relation WHERE source = 'world:sociology/170';
DELETE FROM rita_essence WHERE source = 'world:sociology/170';
DELETE FROM rita_domain_member WHERE source = 'world:sociology/170';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:social_sanction', 'object', 'санкция', 'социальный', '', 'f', 'kb', 'world:sociology/170', 'kb', NULL),
  ('obj:social_conflict', 'object', 'конфликт', 'социальный', '', 'm', 'kb', 'world:sociology/170', 'kb', NULL),
  ('obj:social_cohesion', 'object', 'сплочённость', 'социальный', '', 'f', 'kb', 'world:sociology/170', 'kb', NULL),
  ('obj:social_change', 'object', 'изменение', 'социальный', '', 'n', 'kb', 'world:sociology/170', 'kb', NULL),
  ('obj:social_action', 'object', 'действие', 'социальный', '', 'n', 'kb', 'world:sociology/170', 'kb', NULL),
  ('obj:social_interaction', 'object', 'взаимодействие', 'социальный', '', 'n', 'kb', 'world:sociology/170', 'kb', NULL),
  ('obj:reference_group', 'object', 'группа', 'референтный', '', 'f', 'kb', 'world:sociology/170', 'kb', NULL),
  ('obj:primary_social_group', 'object', 'группа', 'первичный социальный', '', 'f', 'kb', 'world:sociology/170', 'kb', NULL),
  ('obj:secondary_social_group', 'object', 'группа', 'вторичный социальный', '', 'f', 'kb', 'world:sociology/170', 'kb', NULL),
  ('obj:formal_social_group', 'object', 'группа', 'формальный социальный', '', 'f', 'kb', 'world:sociology/170', 'kb', NULL),
  ('obj:informal_social_group', 'object', 'группа', 'неформальный социальный', '', 'f', 'kb', 'world:sociology/170', 'kb', NULL),
  ('obj:social_capital', 'object', 'капитал', 'социальный', '', 'm', 'kb', 'world:sociology/170', 'kb', NULL),
  ('obj:social_problem', 'object', 'проблема', 'социальный', '', 'f', 'kb', 'world:sociology/170', 'kb', NULL),
  ('obj:social_movement', 'object', 'движение', 'социальный', '', 'n', 'kb', 'world:sociology/170', 'kb', NULL),
  ('obj:social_organization', 'object', 'организация', 'социальный', '', 'f', 'kb', 'world:sociology/170', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:social_sanction', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sociology/170', 'kb'),
  ('obj:social_conflict', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sociology/170', 'kb'),
  ('obj:social_cohesion', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sociology/170', 'kb'),
  ('obj:social_change', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sociology/170', 'kb'),
  ('obj:social_action', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:sociology/170', 'kb'),
  ('obj:social_interaction', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:sociology/170', 'kb'),
  ('obj:reference_group', 'is_a', 'obj:social_group', NULL, 1, 'kb', 'world:sociology/170', 'kb'),
  ('obj:primary_social_group', 'is_a', 'obj:social_group', NULL, 1, 'kb', 'world:sociology/170', 'kb'),
  ('obj:secondary_social_group', 'is_a', 'obj:social_group', NULL, 1, 'kb', 'world:sociology/170', 'kb'),
  ('obj:formal_social_group', 'is_a', 'obj:social_group', NULL, 1, 'kb', 'world:sociology/170', 'kb'),
  ('obj:informal_social_group', 'is_a', 'obj:social_group', NULL, 1, 'kb', 'world:sociology/170', 'kb'),
  ('obj:social_capital', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sociology/170', 'kb'),
  ('obj:social_problem', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sociology/170', 'kb'),
  ('obj:social_movement', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:sociology/170', 'kb'),
  ('obj:social_organization', 'is_a', 'obj:social_institution', NULL, 1, 'kb', 'world:sociology/170', 'kb'),
  ('obj:social_sanction', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:sociology/170', 'kb'),
  ('obj:social_conflict', 'part_of', 'obj:society', NULL, 1, 'kb', 'world:sociology/170', 'kb'),
  ('obj:social_cohesion', 'part_of', 'obj:society', NULL, 2, 'kb', 'world:sociology/170', 'kb'),
  ('obj:social_change', 'part_of', 'obj:society', NULL, 3, 'kb', 'world:sociology/170', 'kb'),
  ('obj:social_action', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:sociology/170', 'kb'),
  ('obj:social_interaction', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:sociology/170', 'kb'),
  ('obj:reference_group', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:sociology/170', 'kb'),
  ('obj:social_capital', 'used_for', 'act:reason', NULL, 3, 'kb', 'world:sociology/170', 'kb'),
  ('obj:social_problem', 'used_for', 'act:reason', NULL, 4, 'kb', 'world:sociology/170', 'kb'),
  ('obj:social_movement', 'part_of', 'obj:society', NULL, 4, 'kb', 'world:sociology/170', 'kb'),
  ('obj:social_organization', 'part_of', 'obj:society', NULL, 5, 'kb', 'world:sociology/170', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:social_sanction', 1, 'essential', 'is_a', 'obj:notion', 'социальная санкция — мера одобрения или наказания, поддерживающая соблюдение общественных норм', 'world:sociology/170 — Большая российская энциклопедия, статья «Социальная санкция»'),
  ('obj:social_sanction', 2, 'fact', 'fact', '', 'Социальные санкции бывают формальными и неформальными, положительными и отрицательными.', 'world:sociology/170 — учебник обществознания, 8 класс'),
  ('obj:social_conflict', 1, 'essential', 'is_a', 'obj:notion', 'социальный конфликт — столкновение интересов, целей или ценностей людей и групп', 'world:sociology/170 — Большая российская энциклопедия, статья «Социальный конфликт»'),
  ('obj:social_conflict', 2, 'fact', 'fact', '', 'Социальный конфликт может возникать из-за различий в доступе к ресурсам и власти.', 'world:sociology/170 — учебник обществознания, 8 класс'),
  ('obj:social_cohesion', 1, 'essential', 'is_a', 'obj:notion', 'социальная сплочённость — степень единства и взаимной связанности людей в обществе или группе', 'world:sociology/170 — Большая российская энциклопедия, статья «Социальная сплочённость»'),
  ('obj:social_cohesion', 2, 'fact', 'fact', '', 'Социальную сплочённость поддерживают общие нормы, доверие и совместная деятельность.', 'world:sociology/170 — учебник социологии под редакцией В. А. Ядова'),
  ('obj:social_change', 1, 'essential', 'is_a', 'obj:notion', 'социальное изменение — изменение структуры, институтов, отношений или образа жизни общества', 'world:sociology/170 — Большая российская энциклопедия, статья «Социальное изменение»'),
  ('obj:social_change', 2, 'fact', 'fact', '', 'Социальные изменения могут происходить постепенно или быстро и затрагивать разные стороны общества.', 'world:sociology/170 — учебник социологии под редакцией В. А. Ядова'),
  ('obj:social_action', 1, 'essential', 'is_a', 'obj:activity', 'социальное действие — действие человека, ориентированное на других людей и наделённое для него смыслом', 'world:sociology/170 — Большая российская энциклопедия, статья «Социальное действие»'),
  ('obj:social_action', 2, 'fact', 'fact', '', 'Социальное действие учитывает возможную реакцию других людей.', 'world:sociology/170 — учебник социологии под редакцией В. А. Ядова'),
  ('obj:social_interaction', 1, 'essential', 'is_a', 'obj:activity', 'социальное взаимодействие — процесс взаимного влияния людей или групп друг на друга', 'world:sociology/170 — Большая российская энциклопедия, статья «Социальное взаимодействие»'),
  ('obj:social_interaction', 2, 'fact', 'fact', '', 'Социальное взаимодействие включает действия участников и их ответные реакции.', 'world:sociology/170 — учебник социологии под редакцией В. А. Ядова'),
  ('obj:reference_group', 1, 'essential', 'is_a', 'obj:social_group', 'референтная группа — группа, с которой человек соотносит свои оценки, нормы или поведение', 'world:sociology/170 — Большая российская энциклопедия, статья «Референтная группа»'),
  ('obj:reference_group', 2, 'fact', 'fact', '', 'Референтная группа может быть группой, к которой человек не принадлежит.', 'world:sociology/170 — учебник социологии под редакцией В. А. Ядова'),
  ('obj:primary_social_group', 1, 'essential', 'is_a', 'obj:social_group', 'первичная социальная группа — небольшая группа с непосредственными и эмоционально близкими отношениями участников', 'world:sociology/170 — учебник социологии под редакцией В. А. Ядова'),
  ('obj:primary_social_group', 2, 'fact', 'fact', '', 'К первичным социальным группам обычно относят семью и близкий круг друзей.', 'world:sociology/170 — учебник социологии под редакцией В. А. Ядова'),
  ('obj:secondary_social_group', 1, 'essential', 'is_a', 'obj:social_group', 'вторичная социальная группа — группа, в которой отношения участников в основном деловые и ориентированы на общую задачу', 'world:sociology/170 — учебник социологии под редакцией В. А. Ядова'),
  ('obj:secondary_social_group', 2, 'fact', 'fact', '', 'Во вторичной социальной группе личные отношения обычно не являются главным основанием объединения.', 'world:sociology/170 — учебник социологии под редакцией В. А. Ядова'),
  ('obj:formal_social_group', 1, 'essential', 'is_a', 'obj:social_group', 'формальная социальная группа — группа с установленными правилами, составом и распределением ролей', 'world:sociology/170 — учебник социологии под редакцией В. А. Ядова'),
  ('obj:formal_social_group', 2, 'fact', 'fact', '', 'Формальная социальная группа действует по правилам, закреплённым её участниками или внешней организацией.', 'world:sociology/170 — учебник социологии под редакцией В. А. Ядова'),
  ('obj:informal_social_group', 1, 'essential', 'is_a', 'obj:social_group', 'неформальная социальная группа — группа, возникающая на основе личных связей и не имеющая официально закреплённой структуры', 'world:sociology/170 — учебник социологии под редакцией В. А. Ядова'),
  ('obj:informal_social_group', 2, 'fact', 'fact', '', 'Неформальная социальная группа поддерживается общими интересами, симпатиями или привычками участников.', 'world:sociology/170 — учебник социологии под редакцией В. А. Ядова'),
  ('obj:social_capital', 1, 'essential', 'is_a', 'obj:notion', 'социальный капитал — ресурсы, доступные человеку или группе благодаря отношениям, доверию и взаимным связям', 'world:sociology/170 — Большая российская энциклопедия, статья «Социальный капитал»'),
  ('obj:social_capital', 2, 'fact', 'fact', '', 'Социальный капитал может облегчать обмен информацией и совместные действия.', 'world:sociology/170 — учебник социологии под редакцией В. А. Ядова'),
  ('obj:social_problem', 1, 'essential', 'is_a', 'obj:notion', 'социальная проблема — общественно значимое противоречие, требующее осмысления и совместного решения', 'world:sociology/170 — учебник социологии под редакцией В. А. Ядова'),
  ('obj:social_problem', 2, 'fact', 'fact', '', 'Социальная проблема затрагивает интересы значительной части людей или важные условия совместной жизни.', 'world:sociology/170 — учебник социологии под редакцией В. А. Ядова'),
  ('obj:social_movement', 1, 'essential', 'is_a', 'obj:activity', 'социальное движение — коллективное действие людей, объединённых общей целью изменения общественной жизни', 'world:sociology/170 — Большая российская энциклопедия, статья «Социальное движение»'),
  ('obj:social_movement', 2, 'fact', 'fact', '', 'Социальное движение может использовать публичные обращения, собрания и другие формы коллективного действия.', 'world:sociology/170 — учебник социологии под редакцией В. А. Ядова'),
  ('obj:social_organization', 1, 'essential', 'is_a', 'obj:social_institution', 'социальная организация — объединение людей с устойчивой структурой, правилами и общей целью деятельности', 'world:sociology/170 — Большая российская энциклопедия, статья «Социальная организация»'),
  ('obj:social_organization', 2, 'fact', 'fact', '', 'Социальная организация распределяет между участниками роли, задачи и ответственность.', 'world:sociology/170 — учебник социологии под редакцией В. А. Ядова');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.sociology', 'obj:social_sanction', 'world:sociology/170'),
  ('dom:science.sociology', 'obj:social_conflict', 'world:sociology/170'),
  ('dom:science.sociology', 'obj:social_cohesion', 'world:sociology/170'),
  ('dom:science.sociology', 'obj:social_change', 'world:sociology/170'),
  ('dom:science.sociology', 'obj:social_action', 'world:sociology/170'),
  ('dom:science.sociology', 'obj:social_interaction', 'world:sociology/170'),
  ('dom:science.sociology', 'obj:reference_group', 'world:sociology/170'),
  ('dom:science.sociology', 'obj:primary_social_group', 'world:sociology/170'),
  ('dom:science.sociology', 'obj:secondary_social_group', 'world:sociology/170'),
  ('dom:science.sociology', 'obj:formal_social_group', 'world:sociology/170'),
  ('dom:science.sociology', 'obj:informal_social_group', 'world:sociology/170'),
  ('dom:science.sociology', 'obj:social_capital', 'world:sociology/170'),
  ('dom:science.sociology', 'obj:social_problem', 'world:sociology/170'),
  ('dom:science.sociology', 'obj:social_movement', 'world:sociology/170'),
  ('dom:science.sociology', 'obj:social_organization', 'world:sociology/170');
