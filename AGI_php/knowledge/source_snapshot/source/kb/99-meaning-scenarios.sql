-- u-04. Данные профиля и контейнеры временных сценариев; логика только в PHP.
-- Частоты появляются из эпизодов, а не из справочных примеров ниже.
CREATE TABLE IF NOT EXISTS rita_meaning_episode_ending (
 id VARCHAR(40) PRIMARY KEY, kind VARCHAR(30) NOT NULL,
 features TEXT NOT NULL, examples TEXT NOT NULL, counterexamples TEXT NOT NULL,
 source VARCHAR(240) NOT NULL
);
REPLACE INTO rita_meaning_episode_ending
 (id,kind,features,examples,counterexamples,source) VALUES
 ('complete','source_annotation','Источник явно размечает завершение эпизода; не доказательство завершения реального процесса',
 'Разметчик указал последнее событие полного эпизода',
 'Последняя строка файла или точка в предложении не подтверждает полноту эпизода',
 'Schank and Abelson 1977 ch.3; local source-completeness annotation'),
 ('right_censored','source_annotation','Наблюдение оборвано; состояние после последнего события не наблюдалось',
 'Чтение прервано лимитом или конец процесса остался за границей отрывка',
 'Обрезанный отрывок не означает ни завершение процесса, ни наблюдённое продолжение',
 'Klein and Moeschberger 2003 sec.3.2; local discrete episode adaptation'),
 ('unknown','source_annotation','Полнота эпизода не установлена; состояние по умолчанию',
 'Передана последовательность без отдельной разметки завершённости',
 'Отсутствие метки завершения не является подтверждением конца или продолжения',
 'Schank and Abelson 1977 ch.3; local open-world source annotation');

CREATE TABLE IF NOT EXISTS rita_meaning_scenario_profile (
 id VARCHAR(40) PRIMARY KEY, kind VARCHAR(30) NOT NULL,
 features TEXT NOT NULL, examples TEXT NOT NULL, counterexamples TEXT NOT NULL,
 source VARCHAR(240) NOT NULL, max_steps INTEGER NOT NULL, min_episodes INTEGER NOT NULL,
 max_depth INTEGER NOT NULL, alpha REAL NOT NULL, participant_roles TEXT NOT NULL
);
REPLACE INTO rita_meaning_scenario_profile
 (id,kind,features,examples,counterexamples,source,max_steps,min_episodes,max_depth,alpha,participant_roles) VALUES
 ('contiguous','mining_budget','Смежные события; общий участник; явная кореференция; разные эпизоды; временная память',
 'Заказать — оплатить — получить; заболеть — лечиться — выздороветь',
 'Два разных человека одного рода не один участник; отрицание и вопрос не наблюдённое действие',
 'Schank and Abelson 1977 ch.3; Chambers and Jurafsky 2008 sec.3; Manning et al. 2008 sec.13.3; П-246',
 4,2,16,1,'["agent","object","instrument"]');

CREATE TABLE IF NOT EXISTS rita_meaning_scenario_episode (
 id VARCHAR(80) PRIMARY KEY, kind VARCHAR(30) NOT NULL, features TEXT NOT NULL,
 examples TEXT NOT NULL, counterexamples TEXT NOT NULL, source TEXT NOT NULL, payload TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_meaning_scenario_data (
 id VARCHAR(80) PRIMARY KEY, kind VARCHAR(30) NOT NULL, features TEXT NOT NULL,
 examples TEXT NOT NULL, counterexamples TEXT NOT NULL, source TEXT NOT NULL, payload TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_meaning_scenario_step (
 id VARCHAR(80) PRIMARY KEY, kind VARCHAR(30) NOT NULL, features TEXT NOT NULL,
 examples TEXT NOT NULL, counterexamples TEXT NOT NULL, source TEXT NOT NULL, payload TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_meaning_scenario_role (
 id VARCHAR(80) PRIMARY KEY, kind VARCHAR(30) NOT NULL, features TEXT NOT NULL,
 examples TEXT NOT NULL, counterexamples TEXT NOT NULL, source TEXT NOT NULL, payload TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_meaning_scenario_transition (
 id VARCHAR(80) PRIMARY KEY, kind VARCHAR(30) NOT NULL, features TEXT NOT NULL,
 examples TEXT NOT NULL, counterexamples TEXT NOT NULL, source TEXT NOT NULL, payload TEXT NOT NULL
);
