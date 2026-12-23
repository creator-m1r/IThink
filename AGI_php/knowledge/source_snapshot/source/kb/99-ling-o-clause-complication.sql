-- Дорожка o: осложнения простого предложения и их строки смыслового кода.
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

CREATE TABLE IF NOT EXISTS rita_ling_o_clause_marker (
  group_name VARCHAR(32) NOT NULL,
  value TEXT NOT NULL,
  result VARCHAR(64) NOT NULL,
  source TEXT NOT NULL,
  PRIMARY KEY (group_name, value)
);

REPLACE INTO rita_ling_o_clause_rule
(id,layer,name,condition,effect,example,counter,source,status) VALUES
('clause.complication.homogeneous.conjunction','clause','однородные члены по союзу','два равноправных действия или признака соединены одиночным сочинительным союзом','добавляет homogeneous в осложнения и строку MBR','Он пришёл и сел.; День был тихий, но холодный.','Он хочет читать. — инфинитив входит в составное сказуемое','Русская грамматика 1980','ready'),
('clause.complication.homogeneous.enumeration','clause','однородные члены по перечислению','однородные члены разделены запятыми без признака вводности или обращения','добавляет homogeneous в осложнения и строку MBR','Тихо, спокойно, ровно звучала речь.; Я взял хлеб, сыр.','Конечно, он придёт. — вводное слово, не перечисление','Русская грамматика 1980','ready'),
('clause.complication.detached.participle','clause','обособленный причастный оборот','после определяемого слова стоит выделенный запятыми причастный оборот','добавляет detached в осложнения и строку MBR','Дом, построенный недавно, прочен.; Сад, посаженный дедом, разросся.','Построенный недавно дом прочен. — оборот перед словом не обособлен','Русская грамматика 1980','ready'),
('clause.complication.detached.adjective','clause','обособленное определение','распространённое определение выделено запятыми после существительного','добавляет detached в осложнения и строку MBR','Рабочий, уставший после смены, уснул.; Дорога, длинная и трудная, закончилась.','Уставший рабочий уснул. — определение перед словом не обособлено','Русская грамматика 1980','ready'),
('clause.complication.parenthetical.certainty','clause','вводное слово уверенности','слово выражает оценку достоверности и отделено запятой','добавляет parenthetical в осложнения и строку MBR','Конечно, он придёт.; Несомненно, решение верно.','Он пришёл наверняка. — обстоятельство, не вводное слово','Русская грамматика 1980','ready'),
('clause.complication.parenthetical.uncertainty','clause','вводное слово предположения','слово выражает предположение говорящего и отделено запятой','добавляет parenthetical в осложнения и строку MBR','Вероятно, поезд опоздает.; Кажется, дождь начинается.','Он, вероятно, опоздает. — это всё ещё вводность, а «вероятный поезд» нет','Русская грамматика 1980','ready'),
('clause.complication.address.common','clause','обращение','название адресата отделено запятой и не является подлежащим','добавляет address в осложнения и строку MBR','Мама, послушай.; Друзья, войдём в зал.','Друзья вошли в зал. — слово является подлежащим','Русская грамматика 1980','ready'),
('clause.complication.address.end','clause','обращение в конце','название адресата стоит после сообщения и отделено запятой','добавляет address в осложнения и строку MBR','Послушай, мама.; Войдём в зал, друзья.','Мама послушала. — подлежащее, а не обращение','Русская грамматика 1980','ready');

REPLACE INTO rita_ling_o_clause_marker (group_name,value,result,source) VALUES
('complication',' и ','homogeneous','Русская грамматика 1980'),
('complication',' но ','homogeneous','Русская грамматика 1980'),
('complication',' а ','homogeneous','Русская грамматика 1980'),
('complication',', построенный','detached','Русская грамматика 1980'),
('complication',', построенная','detached','Русская грамматика 1980'),
('complication',', посаженный','detached','Русская грамматика 1980'),
('complication',', уставший','detached','Русская грамматика 1980'),
('complication',', длинная','detached','Русская грамматика 1980'),
('complication','конечно,','parenthetical','Русская грамматика 1980'),
('complication','несомненно,','parenthetical','Русская грамматика 1980'),
('complication','вероятно,','parenthetical','Русская грамматика 1980'),
('complication','кажется,','parenthetical','Русская грамматика 1980'),
('complication','мама,','address','Русская грамматика 1980'),
('complication','друзья,','address','Русская грамматика 1980'),
('complication',', мама','address','Русская грамматика 1980'),
('complication',', друзья','address','Русская грамматика 1980');
