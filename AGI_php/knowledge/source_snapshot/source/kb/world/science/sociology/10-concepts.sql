-- Социология и политология: понятия области, социальные группы и основы политической жизни.
-- Метка строк — source = 'world:sociology/10'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Социология», «Политология», «Общество», «Социальная группа»,
-- «Население», «Перепись населения», «Социальная роль», «Социальный институт», «Власть», «Выборы», «Политическая партия»,
-- «Парламент», «Президент», «Правительство», «Демократия», «Монархия», «Республика», «Гражданин»; обществознание, 8 класс.

DELETE FROM rita_concept WHERE source = 'world:sociology/10';
DELETE FROM rita_relation WHERE source = 'world:sociology/10';
DELETE FROM rita_essence WHERE source = 'world:sociology/10';
DELETE FROM rita_domain_member WHERE source = 'world:sociology/10';
DELETE FROM rita_wordform_exception WHERE lemma = 'выборы' AND gram = 'gen_sg';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:sociology', 'object', 'социология', '', '', 'f', 'kb', 'world:sociology/10', 'kb', NULL),
  ('obj:political_science', 'object', 'политология', '', '', 'f', 'kb', 'world:sociology/10', 'kb', NULL),
  ('obj:social_group', 'object', 'группа', 'социальный', '', 'f', 'kb', 'world:sociology/10', 'kb', NULL),
  ('obj:population', 'object', 'население', '', '', 'n', 'kb', 'world:sociology/10', 'kb', NULL),
  ('obj:census', 'object', 'перепись', '', 'население:gen_sg', 'f', 'kb', 'world:sociology/10', 'kb', NULL),
  ('obj:social_role', 'object', 'роль', 'социальный', '', 'f', 'kb', 'world:sociology/10', 'kb', NULL),
  ('obj:social_institution', 'object', 'институт', 'общественный', '', 'm', 'kb', 'world:sociology/10', 'kb', NULL),
  ('obj:social_stratification', 'object', 'расслоение', 'социальный', '', 'n', 'kb', 'world:sociology/10', 'kb', NULL),
  ('obj:political_power', 'object', 'власть', 'политический', '', 'f', 'kb', 'world:sociology/10', 'kb', NULL),
  ('obj:election', 'object', 'выборы', '', '', 'pl', 'kb', 'world:sociology/10', 'kb', NULL),
  ('obj:political_party', 'object', 'партия', 'политический', '', 'f', 'kb', 'world:sociology/10', 'kb', NULL),
  ('obj:parliament', 'object', 'парламент', '', '', 'm', 'kb', 'world:sociology/10', 'kb', NULL),
  ('obj:president', 'object', 'президент', '', '', 'm', 'kb', 'world:sociology/10', 'kb', NULL),
  ('obj:government', 'object', 'правительство', '', '', 'n', 'kb', 'world:sociology/10', 'kb', NULL),
  ('obj:monarchy', 'object', 'монархия', '', '', 'f', 'kb', 'world:sociology/10', 'kb', NULL),
  ('obj:republic', 'object', 'республика', '', '', 'f', 'kb', 'world:sociology/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:sociology', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:sociology/10', 'kb'),
  ('obj:political_science', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:sociology/10', 'kb'),
  ('obj:social_group', 'is_a', 'obj:group_people', NULL, 1, 'kb', 'world:sociology/10', 'kb'),
  ('obj:population', 'is_a', 'obj:group_people', NULL, 1, 'kb', 'world:sociology/10', 'kb'),
  ('obj:census', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:sociology/10', 'kb'),
  ('obj:social_role', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sociology/10', 'kb'),
  ('obj:social_institution', 'is_a', 'obj:order', NULL, 1, 'kb', 'world:sociology/10', 'kb'),
  ('obj:social_stratification', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sociology/10', 'kb'),
  ('obj:political_power', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:sociology/10', 'kb'),
  ('obj:election', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:sociology/10', 'kb'),
  ('obj:political_party', 'is_a', 'obj:group_people', NULL, 1, 'kb', 'world:sociology/10', 'kb'),
  ('obj:parliament', 'is_a', 'obj:group_people', NULL, 1, 'kb', 'world:sociology/10', 'kb'),
  ('obj:president', 'is_a', 'obj:human', NULL, 1, 'kb', 'world:sociology/10', 'kb'),
  ('obj:government', 'is_a', 'obj:group_people', NULL, 1, 'kb', 'world:sociology/10', 'kb'),
  ('obj:monarchy', 'is_a', 'obj:order', NULL, 1, 'kb', 'world:sociology/10', 'kb'),
  ('obj:republic', 'is_a', 'obj:order', NULL, 1, 'kb', 'world:sociology/10', 'kb'),
  ('obj:social_group', 'has_part', 'obj:human', NULL, 1, 'kb', 'world:sociology/10', 'kb'),
  ('obj:population', 'has_part', 'obj:human', NULL, 1, 'kb', 'world:sociology/10', 'kb'),
  ('obj:political_party', 'has_part', 'obj:citizen', NULL, 1, 'kb', 'world:sociology/10', 'kb'),
  ('obj:parliament', 'has_part', 'obj:citizen', NULL, 1, 'kb', 'world:sociology/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:sociology', 1, 'essential', 'is_a', 'obj:science', 'социология — наука об обществе, социальных группах, отношениях людей и изменениях совместной жизни', 'world:sociology/10'),
  ('obj:sociology', 2, 'fact', 'fact', '', 'Социология использует наблюдение, опросы, анализ документов и другие методы исследования общества.', 'world:sociology/10'),
  ('obj:political_science', 1, 'essential', 'is_a', 'obj:science', 'политология — наука о политике, власти, государстве и участии людей в управлении обществом', 'world:sociology/10'),
  ('obj:political_science', 2, 'fact', 'fact', '', 'Политология изучает политические институты, процессы и отношения между участниками политики.', 'world:sociology/10'),
  ('obj:social_group', 1, 'essential', 'is_a', 'obj:group_people', 'социальная группа — совокупность людей, связанных общим признаком, взаимодействием или общей целью', 'world:sociology/10'),
  ('obj:social_group', 2, 'fact', 'fact', '', 'Социальные группы бывают большими и малыми, формальными и неформальными.', 'world:sociology/10'),
  ('obj:population', 1, 'essential', 'is_a', 'obj:group_people', 'население — совокупность людей, живущих на определённой территории', 'world:sociology/10'),
  ('obj:population', 2, 'fact', 'fact', '', 'Население территории изменяется из-за рождений, смертей и переселений.', 'world:sociology/10'),
  ('obj:census', 1, 'essential', 'is_a', 'obj:activity', 'перепись населения — организованный сбор сведений обо всех жителях территории на определённую дату', 'world:sociology/10'),
  ('obj:census', 2, 'fact', 'fact', '', 'Перепись населения помогает узнать численность и состав населения.', 'world:sociology/10'),
  ('obj:social_role', 1, 'essential', 'is_a', 'obj:notion', 'социальная роль — ожидаемое поведение человека, связанное с его положением в обществе', 'world:sociology/10'),
  ('obj:social_role', 2, 'fact', 'fact', '', 'Один человек может одновременно выполнять несколько социальных ролей.', 'world:sociology/10'),
  ('obj:social_institution', 1, 'essential', 'is_a', 'obj:order', 'общественный институт — устойчивая форма организации совместной деятельности людей, регулируемая нормами', 'world:sociology/10'),
  ('obj:social_institution', 2, 'fact', 'fact', '', 'К общественным институтам относят семью, образование, государство и религию.', 'world:sociology/10'),
  ('obj:social_stratification', 1, 'essential', 'is_a', 'obj:notion', 'социальное расслоение — разделение общества на слои, различающиеся положением и доступом к ресурсам', 'world:sociology/10'),
  ('obj:social_stratification', 2, 'fact', 'fact', '', 'Социальное расслоение может зависеть от дохода, образования, профессии и власти.', 'world:sociology/10'),
  ('obj:political_power', 1, 'essential', 'is_a', 'obj:activity', 'политическая власть — способность принимать обязательные для общества решения и добиваться их исполнения', 'world:sociology/10'),
  ('obj:political_power', 2, 'fact', 'fact', '', 'Политическая власть действует через государственные органы и установленные правила.', 'world:sociology/10'),
  ('obj:election', 1, 'essential', 'is_a', 'obj:activity', 'выборы — установленная правилами процедура избрания представителей или должностных лиц', 'world:sociology/10'),
  ('obj:election', 2, 'fact', 'fact', '', 'На выборах граждане выражают предпочтение кандидатам или спискам кандидатов.', 'world:sociology/10'),
  ('obj:political_party', 1, 'essential', 'is_a', 'obj:group_people', 'политическая партия — организованная группа людей, объединённых общими политическими целями и программой', 'world:sociology/10'),
  ('obj:political_party', 2, 'fact', 'fact', '', 'Политические партии участвуют в выборах и представляют интересы своих сторонников.', 'world:sociology/10'),
  ('obj:parliament', 1, 'essential', 'is_a', 'obj:group_people', 'парламент — представительный орган, который принимает законы и контролирует работу исполнительной власти', 'world:sociology/10'),
  ('obj:parliament', 2, 'fact', 'fact', '', 'Парламент состоит из представителей, избранных или назначенных по правилам государства.', 'world:sociology/10'),
  ('obj:president', 1, 'essential', 'is_a', 'obj:human', 'президент — глава государства, должность которого предусмотрена конституцией или законами страны', 'world:sociology/10'),
  ('obj:president', 2, 'fact', 'fact', '', 'Полномочия президента определяются конституцией и законами конкретного государства.', 'world:sociology/10'),
  ('obj:government', 1, 'essential', 'is_a', 'obj:group_people', 'правительство — высший коллегиальный орган исполнительной власти государства', 'world:sociology/10'),
  ('obj:government', 2, 'fact', 'fact', '', 'Правительство организует исполнение законов и управляет государственными делами в пределах своих полномочий.', 'world:sociology/10'),
  ('obj:monarchy', 1, 'essential', 'is_a', 'obj:order', 'монархия — форма правления, при которой верховная власть принадлежит монарху и обычно передаётся по наследству', 'world:sociology/10'),
  ('obj:monarchy', 2, 'fact', 'fact', '', 'Монархии бывают абсолютными и конституционными.', 'world:sociology/10'),
  ('obj:republic', 1, 'essential', 'is_a', 'obj:order', 'республика — форма правления, при которой органы власти избираются или формируются на определённый срок', 'world:sociology/10'),
  ('obj:republic', 2, 'fact', 'fact', '', 'В республике порядок формирования органов власти устанавливается конституцией и законами.', 'world:sociology/10');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.sociology', 'obj:sociology', 'world:sociology/10'),
  ('dom:science.sociology', 'obj:political_science', 'world:sociology/10'),
  ('dom:science.sociology', 'obj:social_group', 'world:sociology/10'),
  ('dom:science.sociology', 'obj:population', 'world:sociology/10'),
  ('dom:science.sociology', 'obj:census', 'world:sociology/10'),
  ('dom:science.sociology', 'obj:social_role', 'world:sociology/10'),
  ('dom:science.sociology', 'obj:social_institution', 'world:sociology/10'),
  ('dom:science.sociology', 'obj:social_stratification', 'world:sociology/10'),
  ('dom:science.sociology', 'obj:political_power', 'world:sociology/10'),
  ('dom:science.sociology', 'obj:election', 'world:sociology/10'),
  ('dom:science.sociology', 'obj:political_party', 'world:sociology/10'),
  ('dom:science.sociology', 'obj:parliament', 'world:sociology/10'),
  ('dom:science.sociology', 'obj:president', 'world:sociology/10'),
  ('dom:science.sociology', 'obj:government', 'world:sociology/10'),
  ('dom:science.sociology', 'obj:monarchy', 'world:sociology/10'),
  ('dom:science.sociology', 'obj:republic', 'world:sociology/10'),
  ('dom:science.sociology', 'obj:citizen', 'world:sociology/10'),
  ('dom:science.sociology', 'obj:society', 'world:sociology/10'),
  ('dom:science.sociology', 'obj:family', 'world:sociology/10'),
  ('dom:science.sociology', 'obj:state', 'world:sociology/10'),
  ('dom:science.sociology', 'obj:democracy', 'world:sociology/10'),
  ('dom:science.sociology', 'obj:city', 'world:sociology/10');

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('выборы', 'gen_sg', 'выборов', NULL);
