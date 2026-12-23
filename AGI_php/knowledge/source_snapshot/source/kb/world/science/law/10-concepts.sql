-- Право: понятие области и основные юридические понятия — конституция, кодекс, суд,
-- участники правовых отношений, права и обязанности, правонарушение, ответственность,
-- собственность, наследство и паспорт. Метка строк — world:law/10.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Право», «Конституция», «Кодекс»,
-- «Суд», «Адвокатура», «Прокуратура», «Гражданство», «Правонарушение», «Преступление»,
-- «Наказание», «Собственность», «Наследование»; учебник обществознания для средней школы.

DELETE FROM rita_concept WHERE source = 'world:law/10';
DELETE FROM rita_relation WHERE source = 'world:law/10';
DELETE FROM rita_essence WHERE source = 'world:law/10';
DELETE FROM rita_domain_member WHERE source = 'world:law/10';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:jurisprudence', 'object', 'право', '', '', 'n', 'kb', 'world:law/10', 'kb', NULL),
  ('obj:constitution', 'object', 'конституция', '', '', 'f', 'kb', 'world:law/10', 'kb', NULL),
  ('obj:code', 'object', 'кодекс', '', '', 'm', 'kb', 'world:law/10', 'kb', NULL),
  ('obj:judge', 'object', 'судья', '', '', 'm', 'kb', 'world:law/10', 'kb', NULL),
  ('obj:lawyer', 'object', 'адвокат', '', '', 'm', 'kb', 'world:law/10', 'kb', NULL),
  ('obj:prosecutor', 'object', 'прокурор', '', '', 'm', 'kb', 'world:law/10', 'kb', NULL),
  ('obj:citizen', 'object', 'гражданин', '', '', 'm', 'kb', 'world:law/10', 'kb', NULL),
  ('obj:human_right', 'object', 'право', '', 'человек:gen_sg', 'n', 'kb', 'world:law/10', 'kb', NULL),
  ('obj:duty', 'object', 'обязанность', '', '', 'f', 'kb', 'world:law/10', 'kb', NULL),
  ('obj:offense', 'object', 'правонарушение', '', '', 'n', 'kb', 'world:law/10', 'kb', NULL),
  ('obj:crime', 'object', 'преступление', '', '', 'n', 'kb', 'world:law/10', 'kb', NULL),
  ('obj:punishment', 'object', 'наказание', '', '', 'n', 'kb', 'world:law/10', 'kb', NULL),
  ('obj:fine', 'object', 'штраф', '', '', 'm', 'kb', 'world:law/10', 'kb', NULL),
  ('obj:property', 'object', 'собственность', '', '', 'f', 'kb', 'world:law/10', 'kb', NULL),
  ('obj:inheritance', 'object', 'наследство', '', '', 'n', 'kb', 'world:law/10', 'kb', NULL),
  ('obj:passport', 'object', 'паспорт', '', '', 'm', 'kb', 'world:law/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:jurisprudence', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:law/10', 'kb'),
  ('obj:constitution', 'is_a', 'obj:law', NULL, 1, 'kb', 'world:law/10', 'kb'),
  ('obj:code', 'is_a', 'obj:law', NULL, 1, 'kb', 'world:law/10', 'kb'),
  ('obj:judge', 'is_a', 'obj:specialist', NULL, 1, 'kb', 'world:law/10', 'kb'),
  ('obj:lawyer', 'is_a', 'obj:specialist', NULL, 1, 'kb', 'world:law/10', 'kb'),
  ('obj:prosecutor', 'is_a', 'obj:specialist', NULL, 1, 'kb', 'world:law/10', 'kb'),
  ('obj:citizen', 'is_a', 'obj:human', NULL, 1, 'kb', 'world:law/10', 'kb'),
  ('obj:human_right', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:law/10', 'kb'),
  ('obj:duty', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:law/10', 'kb'),
  ('obj:offense', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:law/10', 'kb'),
  ('obj:crime', 'is_a', 'obj:offense', NULL, 1, 'kb', 'world:law/10', 'kb'),
  ('obj:punishment', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:law/10', 'kb'),
  ('obj:fine', 'is_a', 'obj:punishment', NULL, 1, 'kb', 'world:law/10', 'kb'),
  ('obj:property', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:law/10', 'kb'),
  ('obj:inheritance', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:law/10', 'kb'),
  ('obj:passport', 'is_a', 'obj:edition', NULL, 1, 'kb', 'world:law/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:jurisprudence', 1, 'essential', 'is_a', 'obj:science', 'право — наука о государстве, правовых нормах и отношениях людей, которые регулируются этими нормами', 'world:law/10'),
  ('obj:jurisprudence', 2, 'fact', 'fact', '', 'Право использует понятия прав, обязанностей, ответственности и правосудия.', 'world:law/10'),
  ('obj:constitution', 1, 'essential', 'is_a', 'obj:law', 'конституция — основной закон государства, который закрепляет основы его устройства и права человека', 'world:law/10'),
  ('obj:constitution', 2, 'fact', 'fact', '', 'Другие законы государства не должны противоречить конституции.', 'world:law/10'),
  ('obj:code', 1, 'essential', 'is_a', 'obj:law', 'кодекс — закон, в котором системно собраны нормы одной области права', 'world:law/10'),
  ('obj:code', 2, 'fact', 'fact', '', 'Кодексы объединяют связанные между собой правила и обычно делятся на части и статьи.', 'world:law/10'),
  ('obj:judge', 1, 'essential', 'is_a', 'obj:specialist', 'судья — специалист, который рассматривает дело и выносит решение по закону', 'world:law/10'),
  ('obj:judge', 2, 'fact', 'fact', '', 'Судья должен изучить доводы и доказательства участников дела.', 'world:law/10'),
  ('obj:lawyer', 1, 'essential', 'is_a', 'obj:specialist', 'адвокат — специалист, который оказывает юридическую помощь и защищает права доверителя', 'world:law/10'),
  ('obj:lawyer', 2, 'fact', 'fact', '', 'Адвокат может представлять доверителя в суде.', 'world:law/10'),
  ('obj:prosecutor', 1, 'essential', 'is_a', 'obj:specialist', 'прокурор — должностное лицо, которое осуществляет надзор за соблюдением закона и участвует в предусмотренных законом делах', 'world:law/10'),
  ('obj:prosecutor', 2, 'fact', 'fact', '', 'Прокуратура представляет государство в случаях, установленных законом.', 'world:law/10'),
  ('obj:citizen', 1, 'essential', 'is_a', 'obj:human', 'гражданин — человек, который имеет устойчивую правовую связь с государством и взаимные права и обязанности', 'world:law/10'),
  ('obj:citizen', 2, 'fact', 'fact', '', 'Гражданство может подтверждаться документом и прекращается или приобретается по установленным правилам.', 'world:law/10'),
  ('obj:human_right', 1, 'essential', 'is_a', 'obj:notion', 'право человека — признанная законом возможность человека действовать, получать защиту или требовать определённого поведения', 'world:law/10'),
  ('obj:human_right', 2, 'fact', 'fact', '', 'Права человека принадлежат каждому от рождения и должны быть защищены законом.', 'world:law/10'),
  ('obj:duty', 1, 'essential', 'is_a', 'obj:notion', 'обязанность — установленное законом или соглашением требование совершить действие или воздержаться от него', 'world:law/10'),
  ('obj:duty', 2, 'fact', 'fact', '', 'Обязанности одного участника правового отношения могут соответствовать правам другого.', 'world:law/10'),
  ('obj:offense', 1, 'essential', 'is_a', 'obj:activity', 'правонарушение — виновное противоправное деяние, за которое законом установлена ответственность', 'world:law/10'),
  ('obj:offense', 2, 'fact', 'fact', '', 'Правонарушения бывают административными, гражданскими и дисциплинарными.', 'world:law/10'),
  ('obj:crime', 1, 'essential', 'is_a', 'obj:offense', 'преступление — общественно опасное правонарушение, запрещённое уголовным законом под угрозой наказания', 'world:law/10'),
  ('obj:crime', 2, 'fact', 'fact', '', 'Преступление устанавливается судом в порядке, предусмотренном уголовным законом.', 'world:law/10'),
  ('obj:punishment', 1, 'essential', 'is_a', 'obj:activity', 'наказание — мера государственного принуждения, назначаемая за правонарушение или преступление', 'world:law/10'),
  ('obj:punishment', 2, 'fact', 'fact', '', 'Наказание назначается только уполномоченным органом по правилам закона.', 'world:law/10'),
  ('obj:fine', 1, 'essential', 'is_a', 'obj:punishment', 'штраф — денежное взыскание, назначаемое за правонарушение или преступление', 'world:law/10'),
  ('obj:fine', 2, 'fact', 'fact', '', 'Размер штрафа и порядок его уплаты устанавливаются законом или решением уполномоченного органа.', 'world:law/10'),
  ('obj:property', 1, 'essential', 'is_a', 'obj:notion', 'собственность — отношения людей по поводу владения, пользования и распоряжения имуществом', 'world:law/10'),
  ('obj:property', 2, 'fact', 'fact', '', 'Собственность может принадлежать человеку, организации или государству.', 'world:law/10'),
  ('obj:inheritance', 1, 'essential', 'is_a', 'obj:thing', 'наследство — имущество и связанные с ним права и обязанности, переходящие после смерти человека к наследникам', 'world:law/10'),
  ('obj:inheritance', 2, 'fact', 'fact', '', 'Наследство принимают по завещанию или по правилам наследования по закону.', 'world:law/10'),
  ('obj:passport', 1, 'essential', 'is_a', 'obj:edition', 'паспорт — официальный документ, удостоверяющий личность и гражданство человека', 'world:law/10'),
  ('obj:passport', 2, 'fact', 'fact', '', 'Паспорт содержит сведения о человеке и используется для подтверждения его личности.', 'world:law/10');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.law', 'obj:jurisprudence', 'world:law/10'),
  ('dom:science.law', 'obj:constitution', 'world:law/10'),
  ('dom:science.law', 'obj:code', 'world:law/10'),
  ('dom:science.law', 'obj:court', 'world:law/10'),
  ('dom:science.law', 'obj:judge', 'world:law/10'),
  ('dom:science.law', 'obj:lawyer', 'world:law/10'),
  ('dom:science.law', 'obj:prosecutor', 'world:law/10'),
  ('dom:science.law', 'obj:contract', 'world:law/10'),
  ('dom:science.law', 'obj:citizen', 'world:law/10'),
  ('dom:science.law', 'obj:human_right', 'world:law/10'),
  ('dom:science.law', 'obj:duty', 'world:law/10'),
  ('dom:science.law', 'obj:offense', 'world:law/10'),
  ('dom:science.law', 'obj:crime', 'world:law/10'),
  ('dom:science.law', 'obj:punishment', 'world:law/10'),
  ('dom:science.law', 'obj:fine', 'world:law/10'),
  ('dom:science.law', 'obj:property', 'world:law/10'),
  ('dom:science.law', 'obj:inheritance', 'world:law/10'),
  ('dom:science.law', 'obj:passport', 'world:law/10'),
  ('dom:science.law', 'obj:law', 'world:law/10'),
  ('dom:science.law', 'obj:state', 'world:law/10');
