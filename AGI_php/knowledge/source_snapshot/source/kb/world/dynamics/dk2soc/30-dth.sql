-- Динамика обучения и карьеры: ступени школы и вуза, освоение профессии,
-- стадии карьеры и передача знаний между поколениями.
-- Числовые правила не заданы: для этих процессов нет единого темпа,
-- применимого к любому человеку, программе обучения или профессии.
-- Метка строк: world:dynamics/dk2soc/30.

DELETE FROM rita_process WHERE source = 'world:dynamics/dk2soc/30';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2soc/30';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk2soc/30';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk2soc/30';
DELETE FROM rita_concept WHERE source = 'world:dynamics/dk2soc/30';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk2soc/30';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dk2soc/30';
DELETE FROM rita_domain_member WHERE source = 'world:dynamics/dk2soc/30';

DELETE FROM rita_process_role WHERE process IN (
  'proc:school_education', 'proc:primary_school_learning',
  'proc:basic_school_learning', 'proc:secondary_school_learning',
  'proc:university_learning', 'proc:professional_mastery',
  'proc:career_progression', 'proc:career_entry', 'proc:career_growth',
  'proc:career_change', 'proc:career_completion',
  'proc:generation_knowledge_transfer'
);

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:career', 'object', 'карьера', '', '', 'f', 'kb', 'world:dynamics/dk2soc/30', 'kb', 'карьера — последовательность изменений профессионального положения и деятельности человека');

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:career', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:dynamics/dk2soc/30', 'kb'),
  ('obj:career', 'part_of', 'obj:society', NULL, 1, 'kb', 'world:dynamics/dk2soc/30', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:career', 1, 'essential', 'is_a', 'obj:activity', 'карьера — последовательность изменений профессионального положения и деятельности человека', 'world:dynamics/dk2soc/30');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:society', 'obj:career', 'world:dynamics/dk2soc/30');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:school_education', 'школьное обучение', 'social', 'учащийся последовательно осваивает содержание общего образования в школе через ступени обучения', 'world:dynamics/dk2soc/30'),
  ('proc:primary_school_learning', 'начальное школьное обучение', 'social', 'учащийся осваивает начальную ступень общего образования', 'world:dynamics/dk2soc/30'),
  ('proc:basic_school_learning', 'основное школьное обучение', 'social', 'учащийся осваивает основную ступень общего образования', 'world:dynamics/dk2soc/30'),
  ('proc:secondary_school_learning', 'среднее школьное обучение', 'social', 'учащийся осваивает среднюю ступень общего образования', 'world:dynamics/dk2soc/30'),
  ('proc:university_learning', 'обучение в вузе', 'social', 'студент осваивает программу высшего образования и готовится к профессиональной деятельности', 'world:dynamics/dk2soc/30'),
  ('proc:professional_mastery', 'освоение профессии', 'social', 'человек соединяет знания, умения и практику, чтобы стать специалистом профессии', 'world:dynamics/dk2soc/30'),
  ('proc:career_progression', 'развитие карьеры', 'social', 'профессиональное положение человека меняется через начало деятельности, рост, смену роли и завершение карьеры', 'world:dynamics/dk2soc/30'),
  ('proc:career_entry', 'начало карьеры', 'social', 'человек начинает выполнять работу по профессии или специальности', 'world:dynamics/dk2soc/30'),
  ('proc:career_growth', 'рост карьеры', 'social', 'человек расширяет профессиональную ответственность, опыт или область деятельности', 'world:dynamics/dk2soc/30'),
  ('proc:career_change', 'смена карьерной стадии', 'social', 'человек переходит к другой профессиональной роли или направлению деятельности', 'world:dynamics/dk2soc/30'),
  ('proc:career_completion', 'завершение карьеры', 'social', 'человек прекращает прежнюю профессиональную деятельность или выходит из неё', 'world:dynamics/dk2soc/30'),
  ('proc:generation_knowledge_transfer', 'передача знаний поколениям', 'social', 'люди старшего поколения передают сведения и способы действия людям младшего поколения', 'world:dynamics/dk2soc/30');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:school_education', 'agent', 'obj:human', 'учащийся'),
  ('proc:school_education', 'object', 'obj:knowledge', 'осваиваемое знание'),
  ('proc:school_education', 'medium', 'obj:school', 'школа'),
  ('proc:primary_school_learning', 'agent', 'obj:human', 'учащийся'),
  ('proc:primary_school_learning', 'object', 'obj:knowledge', 'осваиваемое знание'),
  ('proc:primary_school_learning', 'medium', 'obj:school', 'школа'),
  ('proc:basic_school_learning', 'agent', 'obj:human', 'учащийся'),
  ('proc:basic_school_learning', 'object', 'obj:knowledge', 'осваиваемое знание'),
  ('proc:basic_school_learning', 'medium', 'obj:school', 'школа'),
  ('proc:secondary_school_learning', 'agent', 'obj:human', 'учащийся'),
  ('proc:secondary_school_learning', 'object', 'obj:knowledge', 'осваиваемое знание'),
  ('proc:secondary_school_learning', 'medium', 'obj:school', 'школа'),
  ('proc:university_learning', 'agent', 'obj:human', 'студент'),
  ('proc:university_learning', 'object', 'obj:knowledge', 'осваиваемое знание'),
  ('proc:university_learning', 'medium', 'obj:university', 'университет'),
  ('proc:professional_mastery', 'agent', 'obj:human', 'осваивающий профессию'),
  ('proc:professional_mastery', 'object', 'obj:skill', 'осваиваемое умение'),
  ('proc:professional_mastery', 'medium', 'obj:profession', 'профессия'),
  ('proc:career_progression', 'agent', 'obj:human', 'строящий карьеру человек'),
  ('proc:career_progression', 'object', 'obj:career', 'карьера'),
  ('proc:career_entry', 'agent', 'obj:human', 'начинающий работник'),
  ('proc:career_entry', 'object', 'obj:career', 'карьера'),
  ('proc:career_growth', 'agent', 'obj:specialist', 'специалист'),
  ('proc:career_growth', 'object', 'obj:career', 'карьера'),
  ('proc:career_change', 'agent', 'obj:human', 'меняющий профессию человек'),
  ('proc:career_change', 'object', 'obj:career', 'карьера'),
  ('proc:career_completion', 'agent', 'obj:human', 'завершающий карьеру человек'),
  ('proc:career_completion', 'object', 'obj:career', 'карьера'),
  ('proc:generation_knowledge_transfer', 'agent', 'obj:human', 'передающий знания человек'),
  ('proc:generation_knowledge_transfer', 'object', 'obj:human', 'принимающий знания человек'),
  ('proc:generation_knowledge_transfer', 'medium', 'obj:knowledge', 'передаваемое знание');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:school_education', 'is_a', 'proc:education', 'школьное обучение является формой образования', 'world:dynamics/dk2soc/30'),
  ('proc:school_education', 'is_a', 'proc:a_transfer', 'знания передаются учащемуся', 'world:dynamics/dk2soc/30'),
  ('proc:school_education', 'concept', 'obj:education', NULL, 'world:dynamics/dk2soc/30'),
  ('proc:primary_school_learning', 'is_a', 'proc:school_education', NULL, 'world:dynamics/dk2soc/30'),
  ('proc:primary_school_learning', 'part_of', 'proc:school_education', 'начальная ступень школьного обучения', 'world:dynamics/dk2soc/30'),
  ('proc:basic_school_learning', 'is_a', 'proc:school_education', NULL, 'world:dynamics/dk2soc/30'),
  ('proc:basic_school_learning', 'part_of', 'proc:school_education', 'основная ступень школьного обучения', 'world:dynamics/dk2soc/30'),
  ('proc:secondary_school_learning', 'is_a', 'proc:school_education', NULL, 'world:dynamics/dk2soc/30'),
  ('proc:secondary_school_learning', 'part_of', 'proc:school_education', 'средняя ступень школьного обучения', 'world:dynamics/dk2soc/30'),
  ('proc:university_learning', 'is_a', 'proc:education', 'обучение в вузе является формой образования', 'world:dynamics/dk2soc/30'),
  ('proc:university_learning', 'is_a', 'proc:a_transfer', 'знания передаются студенту', 'world:dynamics/dk2soc/30'),
  ('proc:university_learning', 'concept', 'obj:higher_education', NULL, 'world:dynamics/dk2soc/30'),
  ('proc:professional_mastery', 'is_a', 'proc:a_growth', 'профессиональное умение развивается практикой', 'world:dynamics/dk2soc/30'),
  ('proc:professional_mastery', 'is_a', 'proc:education', 'освоение профессии продолжает образование', 'world:dynamics/dk2soc/30'),
  ('proc:professional_mastery', 'enables', 'proc:career_entry', 'освоенная профессия позволяет начать профессиональную деятельность', 'world:dynamics/dk2soc/30'),
  ('proc:professional_mastery', 'concept', 'obj:profession', NULL, 'world:dynamics/dk2soc/30'),
  ('proc:career_progression', 'is_a', 'proc:a_lifecycle', 'карьера имеет последовательные стадии', 'world:dynamics/dk2soc/30'),
  ('proc:career_progression', 'is_a', 'proc:a_growth', 'карьерное развитие может расширять профессиональную деятельность', 'world:dynamics/dk2soc/30'),
  ('proc:career_progression', 'concept', 'obj:career', NULL, 'world:dynamics/dk2soc/30'),
  ('proc:career_entry', 'part_of', 'proc:career_progression', 'начальная стадия карьеры', 'world:dynamics/dk2soc/30'),
  ('proc:career_growth', 'part_of', 'proc:career_progression', 'стадия роста карьеры', 'world:dynamics/dk2soc/30'),
  ('proc:career_change', 'part_of', 'proc:career_progression', 'стадия изменения карьерного пути', 'world:dynamics/dk2soc/30'),
  ('proc:career_completion', 'part_of', 'proc:career_progression', 'заключительная стадия прежней карьеры', 'world:dynamics/dk2soc/30'),
  ('proc:career_entry', 'causes', 'proc:career_growth', 'начало деятельности создаёт путь для накопления опыта', 'world:dynamics/dk2soc/30'),
  ('proc:career_growth', 'enables', 'proc:career_change', 'расширенный опыт создаёт возможность смены роли', 'world:dynamics/dk2soc/30'),
  ('proc:generation_knowledge_transfer', 'is_a', 'proc:a_transfer', 'сведения переходят от одного человека к другому', 'world:dynamics/dk2soc/30'),
  ('proc:generation_knowledge_transfer', 'is_a', 'proc:communication', 'передача знаний требует сообщения и понимания', 'world:dynamics/dk2soc/30'),
  ('proc:generation_knowledge_transfer', 'enables', 'proc:school_education', 'переданные поколениям знания становятся содержанием обучения', 'world:dynamics/dk2soc/30'),
  ('proc:generation_knowledge_transfer', 'enables', 'proc:professional_mastery', 'переданные знания поддерживают освоение профессии', 'world:dynamics/dk2soc/30'),
  ('proc:generation_knowledge_transfer', 'concept', 'obj:knowledge', NULL, 'world:dynamics/dk2soc/30');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:school_education', 'proc:a_transfer', 'object.q', 'object.q', 'world:dynamics/dk2soc/30'),
  ('proc:university_learning', 'proc:a_transfer', 'object.q', 'object.q', 'world:dynamics/dk2soc/30'),
  ('proc:generation_knowledge_transfer', 'proc:a_transfer', 'object.q', 'medium.q', 'world:dynamics/dk2soc/30');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:human', 'ребёнок', 'учащийся начальной школы', 'proc:primary_school_learning', 'человек начал начальную ступень школьного обучения', '', 0, 'world:dynamics/dk2soc/30'),
  ('obj:human', 'учащийся начальной школы', 'учащийся основной школы', 'proc:basic_school_learning', 'человек завершил начальную ступень и перешёл к основной', '', 0, 'world:dynamics/dk2soc/30'),
  ('obj:human', 'учащийся основной школы', 'учащийся средней школы', 'proc:secondary_school_learning', 'человек перешёл к средней ступени общего образования', '', 0, 'world:dynamics/dk2soc/30'),
  ('obj:human', 'учащийся средней школы', 'студент', 'proc:university_learning', 'человек поступил и начал осваивать программу высшего образования', '', 0, 'world:dynamics/dk2soc/30'),
  ('obj:skill', 'несформированный', 'сформированный', 'proc:professional_mastery', 'практика закрепила умение выполнять действия профессии', '', 0, 'world:dynamics/dk2soc/30'),
  ('obj:human', 'неопытный', 'специалист', 'proc:professional_mastery', 'человек освоил знания и умения профессии', '', 0, 'world:dynamics/dk2soc/30'),
  ('obj:career', 'начинающаяся', 'развивающаяся', 'proc:career_entry', 'человек начал профессиональную деятельность', '', 1, 'world:dynamics/dk2soc/30'),
  ('obj:career', 'развивающаяся', 'изменившаяся', 'proc:career_change', 'человек перешёл к другой профессиональной роли или области', '', 1, 'world:dynamics/dk2soc/30'),
  ('obj:career', 'развивающаяся', 'завершённая', 'proc:career_completion', 'человек прекратил прежнюю профессиональную деятельность', '', 0, 'world:dynamics/dk2soc/30'),
  ('obj:knowledge', 'непереданное', 'переданное', 'proc:generation_knowledge_transfer', 'сведения стали доступными принимающему поколению', '', 1, 'world:dynamics/dk2soc/30');
