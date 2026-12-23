-- Динамика решений и организаций: решение, выборы, проектная команда, переговоры и жизненный цикл организации.
-- Качественные процессы не получают выдуманных числовых параметров; среда исполнения используется в сцене.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dk2soc/20';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk2soc/20';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dk2soc/20';
DELETE FROM rita_domain_member WHERE source = 'world:dynamics/dk2soc/20';
DELETE FROM rita_wordform_exception WHERE lemma = 'переговоры' AND gram = 'gen_sg';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk2soc/20';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2soc/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk2soc/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk2soc/20';

DELETE FROM rita_process_role WHERE process IN (
  'proc:decision_making', 'proc:decision_problem', 'proc:decision_information',
  'proc:decision_evaluation', 'proc:decision_choice', 'proc:decision_implementation',
  'proc:election', 'proc:election_nomination', 'proc:election_campaign',
  'proc:election_voting', 'proc:election_result', 'proc:project_teamwork',
  'proc:project_planning', 'proc:project_execution', 'proc:project_review',
  'proc:negotiation', 'proc:organization_lifecycle', 'proc:organization_formation',
  'proc:organization_growth', 'proc:organization_decline', 'proc:organization_dissolution'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:decision_making', 'proc:decision_problem', 'proc:decision_information',
  'proc:decision_evaluation', 'proc:decision_choice', 'proc:decision_implementation',
  'proc:election', 'proc:election_nomination', 'proc:election_campaign',
  'proc:election_voting', 'proc:election_result', 'proc:project_teamwork',
  'proc:project_planning', 'proc:project_execution', 'proc:project_review',
  'proc:negotiation', 'proc:organization_lifecycle', 'proc:organization_formation',
  'proc:organization_growth', 'proc:organization_decline', 'proc:organization_dissolution'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:decision_making', 'proc:decision_problem', 'proc:decision_information',
  'proc:decision_evaluation', 'proc:decision_choice', 'proc:decision_implementation',
  'proc:election', 'proc:election_nomination', 'proc:election_campaign',
  'proc:election_voting', 'proc:election_result', 'proc:project_teamwork',
  'proc:project_planning', 'proc:project_execution', 'proc:project_review',
  'proc:negotiation', 'proc:organization_lifecycle', 'proc:organization_formation',
  'proc:organization_growth', 'proc:organization_decline', 'proc:organization_dissolution'
);
DELETE FROM rita_process_verb WHERE process IN (
  'proc:decision_making', 'proc:election', 'proc:project_teamwork', 'proc:negotiation',
  'proc:organization_lifecycle', 'proc:organization_growth', 'proc:organization_decline',
  'proc:organization_dissolution'
);

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:negotiation', 'object', 'переговоры', '', '', 'pl', 'kb', 'world:dynamics/dk2soc/20', 'kb', 'переговоры — обсуждение сторонами условий взаимодействия для достижения соглашения');

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:negotiation', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:dynamics/dk2soc/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:negotiation', 1, 'essential', 'is_a', 'obj:activity', 'переговоры — обсуждение сторонами условий взаимодействия для достижения соглашения', 'world:dynamics/dk2soc/20');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:society', 'obj:negotiation', 'world:dynamics/dk2soc/20');

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('переговоры', 'gen_sg', 'переговоров', NULL);

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:decision_making', 'принятие решения', 'social', 'человек или группа проходит путь от постановки проблемы через сбор сведений и сравнение вариантов к выбору и исполнению решения', 'world:dynamics/dk2soc/20'),
  ('proc:decision_problem', 'постановка проблемы', 'social', 'участник выделяет задачу, цель или противоречие, требующее выбора действия', 'world:dynamics/dk2soc/20'),
  ('proc:decision_information', 'сбор сведений для решения', 'social', 'участник получает сведения о ситуации, вариантах и возможных последствиях', 'world:dynamics/dk2soc/20'),
  ('proc:decision_evaluation', 'оценка вариантов решения', 'social', 'участник сопоставляет варианты с целью и ожидаемыми последствиями', 'world:dynamics/dk2soc/20'),
  ('proc:decision_choice', 'выбор решения', 'social', 'участник выбирает один вариант действия из рассмотренных возможностей', 'world:dynamics/dk2soc/20'),
  ('proc:decision_implementation', 'исполнение решения', 'social', 'участник переводит выбранный вариант из замысла в действие', 'world:dynamics/dk2soc/20'),
  ('proc:election', 'выборы', 'social', 'избиратели выдвигают и рассматривают кандидатов, голосуют и устанавливают результат избрания', 'world:dynamics/dk2soc/20'),
  ('proc:election_nomination', 'выдвижение кандидатов', 'social', 'кандидаты становятся участниками установленной процедуры выборов', 'world:dynamics/dk2soc/20'),
  ('proc:election_campaign', 'избирательная кампания', 'social', 'кандидаты представляют избирателям свои цели и предложения', 'world:dynamics/dk2soc/20'),
  ('proc:election_voting', 'голосование на выборах', 'social', 'избиратели выражают предпочтение кандидатам или спискам по правилам выборов', 'world:dynamics/dk2soc/20'),
  ('proc:election_result', 'определение результата выборов', 'social', 'голоса подсчитываются и по установленным правилам определяется избранный кандидат или список', 'world:dynamics/dk2soc/20'),
  ('proc:project_teamwork', 'командная работа над проектом', 'social', 'участники команды согласуют роли и действия, чтобы создать результат проекта', 'world:dynamics/dk2soc/20'),
  ('proc:project_planning', 'планирование проекта', 'social', 'команда определяет цель, задачи, порядок и способы выполнения проекта', 'world:dynamics/dk2soc/20'),
  ('proc:project_execution', 'выполнение проекта', 'social', 'команда выполняет согласованные задачи и объединяет результаты работы', 'world:dynamics/dk2soc/20'),
  ('proc:project_review', 'проверка проекта', 'social', 'команда сопоставляет результат проекта с целью и исправляет обнаруженные недостатки', 'world:dynamics/dk2soc/20'),
  ('proc:negotiation', 'переговоры', 'social', 'стороны излагают интересы, обсуждают условия и ищут взаимоприемлемое соглашение', 'world:dynamics/dk2soc/20'),
  ('proc:organization_lifecycle', 'жизненный цикл организации', 'social', 'организация возникает, развивается, действует, стареет и может прекратить существование', 'world:dynamics/dk2soc/20'),
  ('proc:organization_formation', 'возникновение организации', 'social', 'люди объединяются вокруг общей цели, создают правила и распределяют роли', 'world:dynamics/dk2soc/20'),
  ('proc:organization_growth', 'рост организации', 'social', 'организация расширяет состав участников, задачи или область деятельности', 'world:dynamics/dk2soc/20'),
  ('proc:organization_decline', 'упадок организации', 'social', 'организация теряет способность выполнять общую цель и поддерживать совместную деятельность', 'world:dynamics/dk2soc/20'),
  ('proc:organization_dissolution', 'распад организации', 'social', 'организация прекращает общее устройство и разделяется на самостоятельные части или прекращает деятельность', 'world:dynamics/dk2soc/20');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:decision_making', 'agent', 'obj:human', 'принимающий решение'), ('proc:decision_making', 'object', 'obj:decision', 'решение'),
  ('proc:decision_problem', 'agent', 'obj:human', 'постановщик задачи'), ('proc:decision_problem', 'object', 'obj:decision', 'решение'),
  ('proc:decision_information', 'agent', 'obj:human', 'собирающий сведения'), ('proc:decision_information', 'object', 'obj:information', 'сведения'),
  ('proc:decision_evaluation', 'agent', 'obj:human', 'оценивающий варианты'), ('proc:decision_evaluation', 'object', 'obj:choice', 'варианты выбора'),
  ('proc:decision_choice', 'agent', 'obj:human', 'выбирающий участник'), ('proc:decision_choice', 'object', 'obj:choice', 'выбор'),
  ('proc:decision_implementation', 'agent', 'obj:human', 'исполнитель'), ('proc:decision_implementation', 'object', 'obj:decision', 'решение'),
  ('proc:election', 'agent', 'obj:voter', 'избиратель'), ('proc:election', 'object', 'obj:election', 'выборы'), ('proc:election', 'medium', 'obj:society', 'общество'),
  ('proc:election_nomination', 'agent', 'obj:voter', 'выдвигающий избиратель'), ('proc:election_nomination', 'object', 'obj:candidate', 'кандидат'),
  ('proc:election_campaign', 'agent', 'obj:candidate', 'кандидат'), ('proc:election_campaign', 'object', 'obj:election', 'выборы'),
  ('proc:election_voting', 'agent', 'obj:voter', 'избиратель'), ('proc:election_voting', 'object', 'obj:election', 'выборы'),
  ('proc:election_result', 'agent', 'obj:election', 'избирательная процедура'), ('proc:election_result', 'object', 'obj:candidate', 'кандидат'),
  ('proc:project_teamwork', 'agent', 'obj:team', 'команда'), ('proc:project_teamwork', 'object', 'obj:project', 'проект'),
  ('proc:project_planning', 'agent', 'obj:team', 'команда'), ('proc:project_planning', 'object', 'obj:project', 'проект'),
  ('proc:project_execution', 'agent', 'obj:team', 'команда'), ('proc:project_execution', 'object', 'obj:project', 'проект'),
  ('proc:project_review', 'agent', 'obj:team', 'команда'), ('proc:project_review', 'object', 'obj:project', 'проект'),
  ('proc:negotiation', 'agent', 'obj:human', 'первая сторона'), ('proc:negotiation', 'object', 'obj:human', 'вторая сторона'), ('proc:negotiation', 'medium', 'obj:contract', 'соглашение'),
  ('proc:organization_lifecycle', 'agent', 'obj:human', 'участники организации'), ('proc:organization_lifecycle', 'object', 'obj:social_organization', 'организация'),
  ('proc:organization_formation', 'agent', 'obj:human', 'объединяющиеся люди'), ('proc:organization_formation', 'object', 'obj:social_organization', 'организация'),
  ('proc:organization_growth', 'agent', 'obj:human', 'участники организации'), ('proc:organization_growth', 'object', 'obj:social_organization', 'организация'),
  ('proc:organization_decline', 'agent', 'obj:human', 'участники организации'), ('proc:organization_decline', 'object', 'obj:social_organization', 'организация'),
  ('proc:organization_dissolution', 'agent', 'obj:human', 'участники организации'), ('proc:organization_dissolution', 'object', 'obj:social_organization', 'организация');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:decision_making', 'is_a', 'proc:a_change', 'решение переводит ситуацию от проблемы к выбранному действию', 'world:dynamics/dk2soc/20'),
  ('proc:decision_making', 'concept', 'obj:decision', NULL, 'world:dynamics/dk2soc/20'),
  ('proc:decision_problem', 'is_a', 'proc:a_change', NULL, 'world:dynamics/dk2soc/20'),
  ('proc:decision_problem', 'part_of', 'proc:decision_making', 'постановка проблемы — начало принятия решения', 'world:dynamics/dk2soc/20'),
  ('proc:decision_information', 'is_a', 'proc:a_accumulation', 'сведения накапливаются для выбора', 'world:dynamics/dk2soc/20'),
  ('proc:decision_information', 'part_of', 'proc:decision_making', 'сбор сведений — стадия принятия решения', 'world:dynamics/dk2soc/20'),
  ('proc:decision_evaluation', 'is_a', 'proc:a_interaction', 'оценка сопоставляет варианты с целью', 'world:dynamics/dk2soc/20'),
  ('proc:decision_evaluation', 'part_of', 'proc:decision_making', 'оценка — стадия принятия решения', 'world:dynamics/dk2soc/20'),
  ('proc:decision_choice', 'is_a', 'proc:a_transformation', 'возможность превращается в выбранный вариант', 'world:dynamics/dk2soc/20'),
  ('proc:decision_choice', 'part_of', 'proc:decision_making', 'выбор — стадия принятия решения', 'world:dynamics/dk2soc/20'),
  ('proc:decision_implementation', 'is_a', 'proc:a_transformation', 'решение превращается в действие', 'world:dynamics/dk2soc/20'),
  ('proc:decision_implementation', 'part_of', 'proc:decision_making', 'исполнение — стадия принятия решения', 'world:dynamics/dk2soc/20'),
  ('proc:decision_making', 'causes', 'proc:decision_implementation', 'выбранное решение направляет действие', 'world:dynamics/dk2soc/20'),
  ('proc:election', 'is_a', 'proc:a_interaction', 'выборы координируют выбор участников общества', 'world:dynamics/dk2soc/20'),
  ('proc:election', 'is_a', 'proc:decision_making', 'выборы создают коллективное решение по установленной процедуре', 'world:dynamics/dk2soc/20'),
  ('proc:election', 'concept', 'obj:election', NULL, 'world:dynamics/dk2soc/20'),
  ('proc:election_nomination', 'is_a', 'proc:a_combination', NULL, 'world:dynamics/dk2soc/20'),
  ('proc:election_nomination', 'part_of', 'proc:election', 'выдвижение — стадия выборов', 'world:dynamics/dk2soc/20'),
  ('proc:election_campaign', 'is_a', 'proc:a_interaction', NULL, 'world:dynamics/dk2soc/20'),
  ('proc:election_campaign', 'part_of', 'proc:election', 'кампания — стадия выборов', 'world:dynamics/dk2soc/20'),
  ('proc:election_voting', 'is_a', 'proc:a_interaction', NULL, 'world:dynamics/dk2soc/20'),
  ('proc:election_voting', 'part_of', 'proc:election', 'голосование — стадия выборов', 'world:dynamics/dk2soc/20'),
  ('proc:election_result', 'is_a', 'proc:a_transformation', 'участие и голоса превращаются в установленный результат', 'world:dynamics/dk2soc/20'),
  ('proc:election_result', 'part_of', 'proc:election', 'определение результата — стадия выборов', 'world:dynamics/dk2soc/20'),
  ('proc:project_teamwork', 'is_a', 'proc:a_interaction', 'команда согласует взаимные действия', 'world:dynamics/dk2soc/20'),
  ('proc:project_teamwork', 'is_a', 'proc:a_combination', 'команда объединяет результаты работы', 'world:dynamics/dk2soc/20'),
  ('proc:project_teamwork', 'concept', 'obj:project', NULL, 'world:dynamics/dk2soc/20'),
  ('proc:project_planning', 'is_a', 'proc:a_change', NULL, 'world:dynamics/dk2soc/20'),
  ('proc:project_planning', 'part_of', 'proc:project_teamwork', 'планирование — стадия командной работы', 'world:dynamics/dk2soc/20'),
  ('proc:project_execution', 'is_a', 'proc:a_combination', NULL, 'world:dynamics/dk2soc/20'),
  ('proc:project_execution', 'part_of', 'proc:project_teamwork', 'выполнение — стадия командной работы', 'world:dynamics/dk2soc/20'),
  ('proc:project_review', 'is_a', 'proc:a_feedback', 'проверка результата влияет на дальнейшие действия команды', 'world:dynamics/dk2soc/20'),
  ('proc:project_review', 'part_of', 'proc:project_teamwork', 'проверка — стадия командной работы', 'world:dynamics/dk2soc/20'),
  ('proc:project_teamwork', 'enables', 'proc:decision_making', 'команда создаёт условия для общего решения', 'world:dynamics/dk2soc/20'),
  ('proc:negotiation', 'is_a', 'proc:a_interaction', 'стороны действуют друг на друга речью и предложениями', 'world:dynamics/dk2soc/20'),
  ('proc:negotiation', 'concept', 'obj:negotiation', NULL, 'world:dynamics/dk2soc/20'),
  ('proc:negotiation', 'enables', 'proc:conflict_resolution', 'согласование условий может прекратить противостояние', 'world:dynamics/dk2soc/20'),
  ('proc:conflict', 'enables', 'proc:negotiation', 'конфликт создаёт необходимость обсудить несовместимые интересы', 'world:dynamics/dk2soc/20'),
  ('proc:conflict_resolution', 'causes', 'proc:negotiation', 'разрешение может проходить через переговоры', 'world:dynamics/dk2soc/20'),
  ('proc:organization_lifecycle', 'is_a', 'proc:a_lifecycle', 'стадии организации идут от возникновения к прекращению', 'world:dynamics/dk2soc/20'),
  ('proc:organization_lifecycle', 'concept', 'obj:social_organization', NULL, 'world:dynamics/dk2soc/20'),
  ('proc:organization_formation', 'is_a', 'proc:a_combination', 'люди объединяются в организацию', 'world:dynamics/dk2soc/20'),
  ('proc:organization_formation', 'part_of', 'proc:organization_lifecycle', 'возникновение — начальная стадия жизненного цикла', 'world:dynamics/dk2soc/20'),
  ('proc:organization_growth', 'is_a', 'proc:a_growth', 'организация расширяет деятельность и состав', 'world:dynamics/dk2soc/20'),
  ('proc:organization_growth', 'part_of', 'proc:organization_lifecycle', 'рост — стадия жизненного цикла', 'world:dynamics/dk2soc/20'),
  ('proc:organization_decline', 'is_a', 'proc:a_decay', 'способность организации к совместной деятельности убывает', 'world:dynamics/dk2soc/20'),
  ('proc:organization_decline', 'part_of', 'proc:organization_lifecycle', 'упадок — стадия жизненного цикла', 'world:dynamics/dk2soc/20'),
  ('proc:organization_dissolution', 'is_a', 'proc:a_separation', 'единое устройство организации распадается', 'world:dynamics/dk2soc/20'),
  ('proc:organization_dissolution', 'part_of', 'proc:organization_lifecycle', 'распад — заключительная стадия жизненного цикла', 'world:dynamics/dk2soc/20'),
  ('proc:organization_growth', 'causes', 'proc:project_teamwork', 'расширение организации увеличивает возможность совместных проектов', 'world:dynamics/dk2soc/20'),
  ('proc:organization_decline', 'causes', 'proc:organization_dissolution', 'упадок может привести к прекращению организации', 'world:dynamics/dk2soc/20'),
  ('proc:organization_dissolution', 'opposite', 'proc:organization_formation', 'распад противоположен возникновению организации', 'world:dynamics/dk2soc/20');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:decision', 'неподготовленное', 'выбранное', 'proc:decision_choice', 'участник выбрал один вариант действия', '', 0, 'world:dynamics/dk2soc/20'),
  ('obj:election', 'предстоящее', 'состоявшееся', 'proc:election_result', 'голоса подсчитаны и результат установлен по правилам выборов', '', 0, 'world:dynamics/dk2soc/20'),
  ('obj:project', 'запланированный', 'выполненный', 'proc:project_execution', 'команда выполнила согласованные задачи проекта', '', 0, 'world:dynamics/dk2soc/20'),
  ('obj:negotiation', 'незавершённые', 'завершённые', 'proc:negotiation', 'стороны достигли соглашения или прекратили переговоры', '', 1, 'world:dynamics/dk2soc/20'),
  ('obj:social_organization', 'возникающая', 'устойчивая', 'proc:organization_formation', 'участники создали общую цель, правила и распределение ролей', '', 1, 'world:dynamics/dk2soc/20'),
  ('obj:social_organization', 'устойчивая', 'растущая', 'proc:organization_growth', 'организация расширяет состав участников или область деятельности', '', 1, 'world:dynamics/dk2soc/20'),
  ('obj:social_organization', 'действующая', 'угасающая', 'proc:organization_decline', 'организация теряет способность поддерживать общую деятельность', '', 1, 'world:dynamics/dk2soc/20'),
  ('obj:social_organization', 'угасающая', 'распавшаяся', 'proc:organization_dissolution', 'общее устройство организации прекращено', '', 0, 'world:dynamics/dk2soc/20');

REPLACE INTO rita_process_verb (process, verb) VALUES
  ('proc:decision_making', 'решать'), ('proc:decision_making', 'решить'), ('proc:decision_making', 'принимать'),
  ('proc:election', 'избирать'), ('proc:election', 'избрать'), ('proc:election_voting', 'голосовать'),
  ('proc:project_teamwork', 'работать'), ('proc:project_teamwork', 'сотрудничать'),
  ('proc:negotiation', 'переговариваться'), ('proc:negotiation', 'договариваться'),
  ('proc:organization_lifecycle', 'возникать'), ('proc:organization_lifecycle', 'развиваться'),
  ('proc:organization_growth', 'расти'), ('proc:organization_decline', 'угасать'),
  ('proc:organization_dissolution', 'распадаться');
