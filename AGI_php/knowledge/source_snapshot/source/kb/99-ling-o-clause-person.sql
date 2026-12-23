-- Дорожка o: граммемное различение односоставных личных предложений.
CREATE TABLE IF NOT EXISTS rita_ling_o_clause_rule (
  id VARCHAR(64) PRIMARY KEY,
  layer VARCHAR(24) NOT NULL,
  name TEXT NOT NULL,
  condition TEXT NOT NULL,
  effect TEXT NOT NULL,
  example TEXT NOT NULL,
  counter TEXT NOT NULL,
  source TEXT NOT NULL,
  status VARCHAR(16) NOT NULL
);

REPLACE INTO rita_ling_o_clause_rule
(id,layer,name,condition,effect,example,counter,source,status) VALUES
('clause.kind.definite.personal.gram','clause','грамматически определённо-личное','нет названного подлежащего и сказуемое имеет первое или второе лицо','назначает one_part_definite_personal по граммеме лица и числа','Читаю книгу.; Пойдём в лес.','Ребята читают. — названное подлежащее делает предложение двусоставным','Русская грамматика 1980','ready'),
('clause.kind.indefinite.personal.gram','clause','грамматически неопределённо-личное','нет названного подлежащего и сказуемое имеет третье лицо множественного или прошедшее множественное','назначает one_part_indefinite_personal','Стучат в дверь.; Вчера звонили.','Я стучу в дверь. — деятель определён формой подлежащего','Русская грамматика 1980','ready'),
('clause.kind.general.personal.marker','clause','маркеры обобщённо-личного','сказуемое относится к любому лицу в пословичном или наставительном контексте','назначает one_part_general_personal до общей проверки лица','Без труда не вытащишь и рыбку.; Цыплят по осени считают.','Я вытащу рыбку. — сообщение о конкретном деятеле','Русская грамматика 1980','ready'),
('clause.kind.personal.subject.boundary','clause','граница личного односоставного','наличие именной группы с ролью subj отменяет классификацию по лицу глагола','назначает two_part','Ребята читают.','Читаю книгу. — подлежащего нет, первое лицо сохраняет односоставность','Русская грамматика 1980','ready');

REPLACE INTO rita_ling_o_clause_marker (group_name,value,result,source) VALUES
('kind_general','без труда','one_part_general_personal','Русская грамматика 1980'),
('kind_general','по осени считают','one_part_general_personal','Русская грамматика 1980'),
('kind_general','как аукнется','one_part_general_personal','Русская грамматика 1980'),
('kind_general','семь раз отмерь','one_part_general_personal','Русская грамматика 1980');
