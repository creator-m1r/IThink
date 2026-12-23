-- u-01: контейнеры ролей и соответствий; алгоритм выбора находится в PHP.
-- rita_frame_role уже хранит предлоги и падежи. Его n — порядок, не частота.
CREATE TABLE IF NOT EXISTS rita_meaning_role (
  id VARCHAR(20) PRIMARY KEY,
  kind VARCHAR(20) NOT NULL,
  frame_role VARCHAR(20) NOT NULL,
  features TEXT NOT NULL,
  examples TEXT NOT NULL,
  counterexamples TEXT NOT NULL,
  source VARCHAR(160) NOT NULL
);
REPLACE INTO rita_meaning_role (id, kind, frame_role, features, examples, counterexamples, source) VALUES
('action','predicate','','действие; только понятие картины мира','Инженер строит мост: строить','неизвестный глагол не заменяется известным','Fillmore 1968, The Case for Case, section 3'),
('agent','participant','agent','деятель; не тождествен подлежащему во всех залогах','Инженер строит мост','мост построен инженером','Fillmore 1968, section 3'),
('object','participant','patient','предмет действия','Инженер строит мост: мост','родительный принадлежности не предмет действия','Fillmore 1968, section 3'),
('instrument','participant','instrument','средство действия','Режет ножом','ночью: время, а не средство','Fillmore 1968, section 3'),
('place','circumstance','place','место действия','Работает в цехе','в мае: время','FrameNet Book 2016, Frame Elements'),
('time','circumstance','time','время действия','Работает после обеда','после дома: пространственная последовательность','FrameNet Book 2016, Frame Elements'),
('purpose','circumstance','','цель; не пространственное направление','Работает ради результата','идёт в цех: направление не цель-намерение','FrameNet Book 2016, Purpose'),
('cause','circumstance','cause','причина действия','Остановился из-за поломки','работает для результата: цель','FrameNet Book 2016, Cause'),
('unknown','knowledge','','роль или понятие неизвестны; без подмены','Незнакомое слово без смысла','слово с единственным подтверждённым понятием','u-01; закон неизвестного');

CREATE TABLE IF NOT EXISTS rita_meaning_binding (
  id VARCHAR(60) PRIMARY KEY,
  kind VARCHAR(20) NOT NULL,
  input_role VARCHAR(20) NOT NULL,
  prep VARCHAR(16) NOT NULL,
  gram VARCHAR(8) NOT NULL,
  root VARCHAR(60) NOT NULL,
  role_id VARCHAR(20) NOT NULL,
  features TEXT NOT NULL,
  examples TEXT NOT NULL,
  counterexamples TEXT NOT NULL,
  source VARCHAR(160) NOT NULL
);
REPLACE INTO rita_meaning_binding (id,kind,input_role,prep,gram,root,role_id,features,examples,counterexamples,source) VALUES
('sentence.subject','general','subj','','*','','agent','управление существующего разбора','Инженер строит','пассив требует рамки залога','Fillmore 1968, section 3'),
('sentence.object','general','obj','','*','','object','управление существующего разбора','строит мост','мост инженера','Fillmore 1968, section 3'),
('purpose.for','exception','*','для','gen','','purpose','назначение','для ремонта','к заводу','РГ-1980, т. II, целевые отношения'),
('purpose.sake','exception','*','ради','gen','','purpose','цель','ради результата','в цех','РГ-1980, т. II, целевые отношения'),
('instrument.uncertain','general','other','','ins','','unknown','творительный неоднозначен без рамки','руководит заводом','режет ножом','Fillmore 1968, section 3'),
('instrument.tool','exception','other','','ins','obj:tool','instrument','орудие по роду; отдельно от общего творительного','режет ножом','руководит заводом','Fillmore 1968, section 3'),
('time.genus.place','exception','place','*','*','obj:time','time','временная сущность по is_a в обстоятельстве','в мае','строит часы','FrameNet Book 2016, Time'),
('time.genus.other','exception','other','','ins','obj:time','time','время в творительном','ночью','ножом','FrameNet Book 2016, Time'),
('time.period.place','exception','place','*','*','obj:period_of_time','time','временной промежуток по is_a','в мае','строит часы','FrameNet Book 2016, Time'),
('time.period.other','exception','other','','ins','obj:period_of_time','time','временной промежуток в творительном','ночью','ножом','FrameNet Book 2016, Time');

CREATE TABLE IF NOT EXISTS rita_meaning_question (
  id VARCHAR(60) PRIMARY KEY,
  kind VARCHAR(20) NOT NULL,
  question VARCHAR(60) NOT NULL,
  role_id VARCHAR(20) NOT NULL,
  features TEXT NOT NULL,
  examples TEXT NOT NULL,
  counterexamples TEXT NOT NULL,
  source VARCHAR(160) NOT NULL
);
REPLACE INTO rita_meaning_question (id,kind,question,role_id,features,examples,counterexamples,source) VALUES
('question.action','question','что делает','action','вопрос к действию','что делает инженер','что строит инженер','РГ-1980, т. II, члены предложения'),
('question.agent','question','кто','agent','вопрос к деятелю','кто строит','кто он: именная связка','РГ-1980, т. II, члены предложения'),
('question.object','question','что','object','вопрос к предмету','что строит','что случилось: событие','РГ-1980, т. II, члены предложения'),
('question.instrument','question','чем','instrument','вопрос к средству','чем режет','чем стал: предикатив','РГ-1980, т. II, члены предложения'),
('question.place','question','где','place','место','где работает','когда работает','РГ-1980, т. II, члены предложения'),
('question.time','question','когда','time','время','когда работает','где работает','РГ-1980, т. II, члены предложения'),
('question.purpose','question','зачем','purpose','цель','зачем работает','почему остановился','РГ-1980, т. II, члены предложения'),
('question.cause','question','почему','cause','причина','почему остановился','зачем работает','РГ-1980, т. II, члены предложения');
