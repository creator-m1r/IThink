-- u-03: параметры проектной меры, не вероятности и не корпусные частоты.
CREATE TABLE IF NOT EXISTS rita_meaning_similarity_profile (
 id VARCHAR(40) PRIMARY KEY,
 kind VARCHAR(24) NOT NULL,
 max_depth INTEGER NOT NULL,
 features TEXT NOT NULL,
 examples TEXT NOT NULL,
 counterexamples TEXT NOT NULL,
 source VARCHAR(200) NOT NULL
);
REPLACE INTO rita_meaning_similarity_profile (id,kind,max_depth,features,examples,counterexamples,source) VALUES
('role_taxonomy','metric_profile',16,'Горизонт обхода каждого понятия вверх; кратчайший путь через общий род; симметричная мера, не вероятность. Глубина — ограничение поиска, не частота.','кот ест рыбу; кошка поедает корм: сравниваются установленные понятия','Без связи в картине мира сходство слов не считается доказательством','u-03: проектная мера; Rada et al. 1989, section III; Fillmore 1982, section 2');

CREATE TABLE IF NOT EXISTS rita_meaning_similarity_weight (
 id VARCHAR(20) PRIMARY KEY,
 kind VARCHAR(24) NOT NULL,
 weight REAL NOT NULL,
 features TEXT NOT NULL,
 examples TEXT NOT NULL,
 counterexamples TEXT NOT NULL,
 source VARCHAR(200) NOT NULL
);
-- Равные единичные веса — нейтральный профиль без обученной важности ролей.
-- Действие дополнительно служит структурным множителем в PHP, а не SQL-правилом.
REPLACE INTO rita_meaning_similarity_weight (id,kind,weight,features,examples,counterexamples,source) VALUES
('action','role_weight',1,'Равный вес; действие также ограничивает итоговое сходство','ест; поедает при едином понятии','одинаковый деятель с несвязанным действием','u-03: равновесный проектный профиль; Fillmore 1982, section 2'),
('agent','role_weight',1,'Сравнение деятелей только с деятелями','кот; кошка','рыба как предмет не совпадает с деятелем','u-03; Fillmore 1968, section 3'),
('object','role_weight',1,'Сравнение предметов только с предметами','рыба; корм при подтверждённом роде','подмена предмета деятелем','u-03; Fillmore 1968, section 3'),
('instrument','role_weight',1,'Сравнение средств действия','нож; резак','место работы не средство','u-03; Fillmore 1968, section 3'),
('place','role_weight',1,'Сравнение мест','цех; помещение','неназванное место не совпадение','u-03; FrameNet Book 2016, Frame Elements'),
('time','role_weight',1,'Сравнение временных сущностей','май; месяц','неизвестное время не совпадение','u-03; FrameNet Book 2016, Frame Elements'),
('purpose','role_weight',1,'Сравнение целей','ремонт; восстановление','причина не цель','u-03; FrameNet Book 2016, Purpose'),
('cause','role_weight',1,'Сравнение причин','поломка; неисправность','цель не причина','u-03; FrameNet Book 2016, Cause');
