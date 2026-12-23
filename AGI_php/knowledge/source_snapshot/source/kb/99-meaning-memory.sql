-- u-02. Схема временной памяти; записи создаёт только RitaMeaningMemory
-- в отдельной SQLite, не в базе картины мира. Переноса в постоянную память нет.
CREATE TABLE IF NOT EXISTS rita_meaning_origin (
  id VARCHAR(20) PRIMARY KEY,
  kind VARCHAR(20) NOT NULL,
  features TEXT NOT NULL,
  examples TEXT NOT NULL,
  counterexamples TEXT NOT NULL,
  source VARCHAR(160) NOT NULL
);
REPLACE INTO rita_meaning_origin (id,kind,features,examples,counterexamples,source) VALUES
('utterance','input','реплика; источник не означает истинность','реплика с номером хода','повтор доставки того же хода','Tulving 1972, Episodic and Semantic Memory; П-246'),
('book','input','модель из предложения книги; ссылка с позицией','книга и номер предложения','повторное чтение той же позиции','Schank and Abelson 1977, Scripts, Plans, Goals and Understanding; П-246'),
('world','input','модель по данным картины мира; исходные ID сохраняются','ссылка на событие картины мира','гипотеза не подтверждённый факт','Brachman and Levesque 2004, chapter 9; П-246'),
('knowledge','input','модель из базы знаний; происхождение обязательно','ссылка на запись базы знаний','частота не доказательство истинности','Fillmore 1982, Frame Semantics, section 2; П-246');

CREATE TABLE IF NOT EXISTS rita_meaning_model (
  id VARCHAR(64) PRIMARY KEY,
  kind VARCHAR(20) NOT NULL,
  features TEXT NOT NULL,
  model_json TEXT NOT NULL,
  encounters INTEGER NOT NULL,
  examples TEXT NOT NULL,
  counterexamples TEXT NOT NULL,
  source VARCHAR(160) NOT NULL
);

-- Первичный ключ является индексом по понятию, роли (в том числе action), модели.
-- Повтор одного понятия в нескольких ролях не увеличивает число встреч модели.
CREATE TABLE IF NOT EXISTS rita_meaning_model_role (
  concept_id VARCHAR(120) NOT NULL,
  role_id VARCHAR(20) NOT NULL,
  model_id VARCHAR(64) NOT NULL,
  kind VARCHAR(20) NOT NULL,
  mentions INTEGER NOT NULL,
  features TEXT NOT NULL,
  examples TEXT NOT NULL,
  counterexamples TEXT NOT NULL,
  source VARCHAR(160) NOT NULL,
  PRIMARY KEY (concept_id, role_id, model_id)
);

CREATE TABLE IF NOT EXISTS rita_meaning_observation (
  id VARCHAR(64) PRIMARY KEY,
  model_id VARCHAR(64) NOT NULL,
  kind VARCHAR(20) NOT NULL,
  source_ref TEXT NOT NULL,
  features TEXT NOT NULL,
  examples TEXT NOT NULL,
  counterexamples TEXT NOT NULL,
  source VARCHAR(160) NOT NULL
);
