-- Динамика распространения сведений: новость в социальной сети, вирусное
-- распространение, слух и передача знания между поколениями.
-- Численные коэффициенты не записываются: они зависят от аудитории,
-- канала, доверия и содержания конкретного сообщения.

DELETE FROM rita_process WHERE source = 'world:dynamics/dk3info/30';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3info/30';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3info/30';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3info/30';

DELETE FROM rita_process_role WHERE process IN (
  'proc:viral_spread', 'proc:generational_teaching'
);

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:viral_spread', 'вирусное распространение сведений', 'social',
   'сведения быстро переходят от одного участника сети к другим и каждый новый получатель может стать передающим',
   'world:dynamics/dk3info/30'),
  ('proc:generational_teaching', 'обучение поколений', 'social',
   'старшее поколение передаёт знание младшему через объяснение, пример и практику, а младшее усваивает и сохраняет его',
   'world:dynamics/dk3info/30');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:viral_spread', 'agent', 'obj:human', 'передающий участник сети'),
  ('proc:viral_spread', 'object', 'obj:information', 'распространяемые сведения'),
  ('proc:viral_spread', 'medium', 'obj:social_network', 'социальная сеть'),
  ('proc:generational_teaching', 'agent', 'obj:human', 'старшее поколение'),
  ('proc:generational_teaching', 'object', 'obj:knowledge', 'передаваемое знание'),
  ('proc:generational_teaching', 'medium', 'obj:society', 'общество');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:news_spread', 'enables', 'proc:viral_spread', 'доступная в сети новость может перейти в быстрое распространение', 'world:dynamics/dk3info/30'),
  ('proc:rumor_spread', 'causes', 'proc:viral_spread', 'повторение слуха может ускорить его распространение по сети', 'world:dynamics/dk3info/30'),
  ('proc:viral_spread', 'is_a', 'proc:a_spread', 'каждый новый получатель становится возможным источником для следующего', 'world:dynamics/dk3info/30'),
  ('proc:viral_spread', 'causes', 'proc:learning', 'полученные сведения могут стать материалом для обучения', 'world:dynamics/dk3info/30'),
  ('proc:viral_spread', 'concept', 'obj:information', 'распространяется существующее понятие сведений', 'world:dynamics/dk3info/30'),
  ('proc:generational_teaching', 'is_a', 'proc:a_spread', 'знание переходит от старшего поколения к младшему', 'world:dynamics/dk3info/30'),
  ('proc:generational_teaching', 'enables', 'proc:learning', 'переданные знания создают условия для обучения младшего поколения', 'world:dynamics/dk3info/30'),
  ('proc:generational_teaching', 'causes', 'proc:memory_consolidation', 'усвоенное знание может закрепиться в памяти', 'world:dynamics/dk3info/30'),
  ('proc:generational_teaching', 'concept', 'obj:knowledge', 'передаётся существующее понятие знания', 'world:dynamics/dk3info/30');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:news_spread', 'proc:a_spread', 'object.q', 'object.q', 'world:dynamics/dk3info/30'),
  ('proc:viral_spread', 'proc:a_spread', 'object.q', 'object.q', 'world:dynamics/dk3info/30'),
  ('proc:viral_spread', 'proc:a_spread', 'object.flow', 'medium.flow', 'world:dynamics/dk3info/30'),
  ('proc:generational_teaching', 'proc:a_spread', 'object.q', 'object.q', 'world:dynamics/dk3info/30'),
  ('proc:generational_teaching', 'proc:a_spread', 'object.flow', 'medium.flow', 'world:dynamics/dk3info/30');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:news', 'локальная', 'вирусная', 'proc:viral_spread',
   'новость многократно передана участниками социальной сети', '', 0, 'world:dynamics/dk3info/30');

-- Качественные сцены: среда исполнения не меняет смысл процесса, но должна
-- быть проверена на обеих средах по общему договору динамики.
-- php Rita/tools/dynamics.php --process=proc:viral_spread --env=exec:earth_surface --roles=agent:obj:human,object:obj:information,medium:obj:social_network
-- php Rita/tools/dynamics.php --process=proc:viral_spread --env=exec:moon_surface --roles=agent:obj:human,object:obj:information,medium:obj:social_network
-- php Rita/tools/dynamics.php --process=proc:generational_teaching --env=exec:earth_surface --roles=agent:obj:human,object:obj:knowledge,medium:obj:society
-- php Rita/tools/dynamics.php --process=proc:generational_teaching --env=exec:moon_surface --roles=agent:obj:human,object:obj:knowledge,medium:obj:society
