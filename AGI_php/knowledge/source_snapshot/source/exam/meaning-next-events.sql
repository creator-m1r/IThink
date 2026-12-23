-- u-08: искусственная отложенная композиционная проба, не независимый книжный корпус.
-- Повторные учебные эпизоды задают наблюдённые частоты; независимость источников не утверждается.
-- Документы heldout не передаются observeTexts; последняя фраза скрыта до predictText.
CREATE TABLE IF NOT EXISTS rita_meaning_eval_episode (
  id VARCHAR(60) PRIMARY KEY,
  kind VARCHAR(30) NOT NULL,
  partition_id VARCHAR(16) NOT NULL,
  features TEXT NOT NULL,
  examples TEXT NOT NULL,
  counterexamples TEXT NOT NULL,
  source VARCHAR(160) NOT NULL,
  texts TEXT NOT NULL,
  bindings TEXT NOT NULL
);
REPLACE INTO rita_meaning_eval_episode (id,kind,partition_id,features,examples,counterexamples,source,texts,bindings) VALUES
('train-01','synthetic_episode','train','явная кореференция','еда затем сон','причинность не утверждается','u08:training:01','["Кошка ест рыбу.","Кошка спит."]','[{"agent":["cat"],"object":["fish"]},{"agent":["cat"]}]'),
('train-02','synthetic_episode','train','явная кореференция','еда затем сон','не независимый документ','u08:training:02','["Кошка ест рыбу.","Кошка спит."]','[{"agent":["cat"],"object":["fish"]},{"agent":["cat"]}]'),
('train-03','synthetic_episode','train','явная кореференция','повтор еды','не обязательное будущее','u08:training:03','["Кошка ест рыбу.","Кошка ест рыбу."]','[{"agent":["cat"],"object":["fish"]},{"agent":["cat"],"object":["fish"]}]'),
('train-04','synthetic_episode','train','явная кореференция','повтор еды','не обязательное будущее','u08:training:04','["Кошка ест рыбу.","Кошка ест рыбу."]','[{"agent":["cat"],"object":["fish"]},{"agent":["cat"],"object":["fish"]}]'),
('train-05','synthetic_episode','train','явная кореференция','повтор еды','роль не совпадение строки','u08:training:05','["Собака ест рыбу.","Собака ест рыбу."]','[{"agent":["dog"],"object":["fish"]},{"agent":["dog"],"object":["fish"]}]'),
('train-06','synthetic_episode','train','явная кореференция','повтор еды','роль не совпадение строки','u08:training:06','["Собака ест рыбу.","Собака ест рыбу."]','[{"agent":["dog"],"object":["fish"]},{"agent":["dog"],"object":["fish"]}]'),
('heldout-01','synthetic_episode','heldout','предмет не назван; продолжение скрыто','еда затем сон','не учебный эпизод','u08:heldout:01','["Кошка ест.","Кошка спит."]','[{},{}]'),
('heldout-02','synthetic_episode','heldout','предмет не назван; продолжение скрыто','повтор еды','не учебный эпизод','u08:heldout:02','["Собака ест.","Собака ест рыбу."]','[{},{}]'),
('heldout-03','synthetic_episode','heldout','ненаблюдавшееся продолжение сна','сон затем еда','отказ считается промахом','u08:heldout:03','["Кошка спит.","Кошка ест рыбу."]','[{},{}]');
