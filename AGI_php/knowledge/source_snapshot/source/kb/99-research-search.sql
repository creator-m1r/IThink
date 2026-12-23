-- Шлюз исследовательского поиска research.search (Rita/ai-engineer/37 §2, Ф10-L2 f10-2-1):
-- провайдеры открытых справочников и репозиториев, слова перевода запроса (русский и английский),
-- пределы обращений, кэш ответов и журнал вызовов. Слова, адреса, лимиты и доверие — строки данных.
-- Идемпотентно для SQLite и MySQL: CREATE TABLE IF NOT EXISTS и REPLACE INTO, без условной вставки.

CREATE TABLE IF NOT EXISTS rita_search_provider (
  id                VARCHAR(60)  NOT NULL PRIMARY KEY,
  kind              VARCHAR(24)  NOT NULL,
  title_ru          VARCHAR(160) NOT NULL DEFAULT '',
  endpoint          VARCHAR(300) NOT NULL DEFAULT '',
  langs             VARCHAR(16)  NOT NULL DEFAULT 'ru',
  max_results       INTEGER      NOT NULL DEFAULT 5,
  limit_per_minute  INTEGER      NOT NULL DEFAULT 30,
  limit_per_day     INTEGER      NOT NULL DEFAULT 3000,
  trust             VARCHAR(8)   NOT NULL DEFAULT '0.5',
  license           VARCHAR(24)  NOT NULL DEFAULT 'unknown',
  enabled           INTEGER      NOT NULL DEFAULT 1,
  source            VARCHAR(80)  NOT NULL
);

CREATE TABLE IF NOT EXISTS rita_search_term (
  concept VARCHAR(60)  NOT NULL,
  lang    VARCHAR(8)   NOT NULL,
  term    VARCHAR(120) NOT NULL,
  source  VARCHAR(80)  NOT NULL,
  PRIMARY KEY (concept, lang)
);

-- Кэш ответа провайдера: ключ — провайдер, язык и текст запроса; хранится снимок результатов и срок годности.
CREATE TABLE IF NOT EXISTS rita_search_cache (
  cache_key   VARCHAR(64)  NOT NULL PRIMARY KEY,
  provider_id VARCHAR(60)  NOT NULL,
  lang        VARCHAR(8)   NOT NULL,
  query_text  VARCHAR(300) NOT NULL,
  limit_n     INTEGER      NOT NULL DEFAULT 0,
  results     TEXT         NOT NULL,
  hits        INTEGER      NOT NULL DEFAULT 0,
  at          VARCHAR(32)  NOT NULL,
  expires_at  VARCHAR(32)  NOT NULL,
  source      VARCHAR(80)  NOT NULL
);

-- Журнал обращений к провайдерам: окно частоты, суточный предел и вид ответа.
CREATE TABLE IF NOT EXISTS rita_search_call (
  id          VARCHAR(40)  NOT NULL PRIMARY KEY,
  run_id      VARCHAR(40)  NOT NULL DEFAULT '',
  provider_id VARCHAR(60)  NOT NULL,
  lang        VARCHAR(8)   NOT NULL,
  query_hash  VARCHAR(64)  NOT NULL,
  status      VARCHAR(24)  NOT NULL,
  results_n   INTEGER      NOT NULL DEFAULT 0,
  at          VARCHAR(32)  NOT NULL,
  source      VARCHAR(80)  NOT NULL
);

-- Результаты поиска: то, что читает следующий шаг (чтение источника и извлечение утверждений).
CREATE TABLE IF NOT EXISTS rita_search_result (
  id          VARCHAR(40)  NOT NULL PRIMARY KEY,
  run_id      VARCHAR(40)  NOT NULL,
  provider_id VARCHAR(60)  NOT NULL,
  lang        VARCHAR(8)   NOT NULL,
  query_text  VARCHAR(300) NOT NULL,
  title       VARCHAR(300) NOT NULL DEFAULT '',
  locator     VARCHAR(400) NOT NULL,
  snippet     TEXT         NOT NULL,
  kind        VARCHAR(24)  NOT NULL DEFAULT '',
  trust       VARCHAR(8)   NOT NULL DEFAULT '0.5',
  rank        INTEGER      NOT NULL DEFAULT 0,
  at          VARCHAR(32)  NOT NULL,
  source      VARCHAR(80)  NOT NULL
);

-- Внешние модели исследования (f10-2-4): провайдер, модель, версия, вид, адрес, языки, пределы и разрешённость.
-- Ответ модели — предложение MODEL_PROPOSAL, а не доказательство; строки — данные, не код.
CREATE TABLE IF NOT EXISTS rita_search_model (
  id                VARCHAR(60)  NOT NULL PRIMARY KEY,
  provider          VARCHAR(40)  NOT NULL,
  model             VARCHAR(80)  NOT NULL,
  model_version     VARCHAR(40)  NOT NULL DEFAULT '',
  kind              VARCHAR(16)  NOT NULL DEFAULT 'local',
  endpoint          VARCHAR(300) NOT NULL DEFAULT '',
  langs             VARCHAR(16)  NOT NULL DEFAULT 'ru',
  max_tokens        INTEGER      NOT NULL DEFAULT 2000,
  limit_per_minute  INTEGER      NOT NULL DEFAULT 6,
  limit_per_day     INTEGER      NOT NULL DEFAULT 200,
  enabled           INTEGER      NOT NULL DEFAULT 1,
  source            VARCHAR(80)  NOT NULL
);

-- Журнал обращений к внешним моделям: отпечатки запроса и ответа, вид ответа, длина и время.
-- Статус fixture/live — настоящий ответ; unavailable/rate-limited/refused — честный отказ.
CREATE TABLE IF NOT EXISTS rita_search_model_call (
  id            VARCHAR(40)  NOT NULL PRIMARY KEY,
  run_id        VARCHAR(40)  NOT NULL DEFAULT '',
  model_id      VARCHAR(60)  NOT NULL,
  provider      VARCHAR(40)  NOT NULL,
  model         VARCHAR(80)  NOT NULL,
  lang          VARCHAR(8)   NOT NULL DEFAULT 'ru',
  prompt_hash   VARCHAR(64)  NOT NULL,
  response_hash VARCHAR(64)  NOT NULL DEFAULT '',
  status        VARCHAR(24)  NOT NULL,
  chars         INTEGER      NOT NULL DEFAULT 0,
  at            VARCHAR(32)  NOT NULL,
  source        VARCHAR(80)  NOT NULL
);

-- Порядковые словари шлюза поиска: значения и русские подписи — данные, порядок — в PHP.
DELETE FROM rita_order WHERE version = 1 AND tbl IN
  ('research.search.kind', 'research.search.lang', 'research.search.limit',
   'research.search.pattern', 'research.search.skip', 'research.search.stop',
   'research.search.ask', 'research.search.prompt');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('research.search.kind', 1, 10, 'wiki', 'энциклопедия', 'открытая энциклопедия со свободной лицензией'),
  ('research.search.kind', 1, 20, 'wikidata', 'связные данные', 'машиночитаемые утверждения и связи понятий'),
  ('research.search.kind', 1, 30, 'catalog', 'каталог', 'каталог стандартов или изделий изготовителя'),
  ('research.search.kind', 1, 40, 'repository', 'научный репозиторий', 'публикации, препринты и метаданные работ'),
  ('research.search.lang', 1, 10, 'ru', 'русский', 'язык запроса и ответа'),
  ('research.search.lang', 1, 20, 'en', 'английский', 'язык запроса и ответа'),
  -- Пределы одного поискового прогона: сколько запросов, сколько результатов и как долго живёт кэш.
  ('research.search.limit', 1, 10, 'max_queries', '24', 'предел числа запросов в одном прогоне'),
  ('research.search.limit', 1, 20, 'max_results_per_query', '5', 'предел числа результатов одного запроса'),
  ('research.search.limit', 1, 30, 'cache_ttl_s', '86400', 'срок годности кэша ответа, секунды'),
  ('research.search.limit', 1, 40, 'max_providers', '6', 'предел числа провайдеров одного прогона'),
  ('research.search.limit', 1, 50, 'http_timeout_s', '8', 'предел ожидания ответа сети, секунды'),
  ('research.search.limit', 1, 60, 'user_agent', 'MIR-Rita/1.0 (research)', 'представление при обращении к открытому источнику'),
  -- Образцы запроса по языку: подстановка понятия вместо знака подстановки.
  ('research.search.pattern', 1, 10, 'ru', '%s', 'понятие как есть'),
  ('research.search.pattern', 1, 20, 'ru', '%s характеристики', 'характеристики изделия или величины'),
  ('research.search.pattern', 1, 30, 'ru', '%s ГОСТ', 'нормативные значения и требования'),
  ('research.search.pattern', 1, 40, 'en', '%s', 'понятие как есть'),
  ('research.search.pattern', 1, 50, 'en', '%s specifications', 'технические характеристики'),
  ('research.search.pattern', 1, 60, 'en', '%s standard', 'нормативные значения и требования'),
  -- Причины пропуска провайдера: код и русская подпись.
  ('research.search.skip', 1, 10, 'provider-disabled', 'провайдер выключен', 'строка провайдера закрыта данными'),
  ('research.search.skip', 1, 20, 'provider-rate-limited', 'предел обращений провайдера', 'частота или суточный предел исчерпаны'),
  ('research.search.skip', 1, 30, 'provider-unavailable', 'провайдер недоступен', 'нет сети, фикстур или ответ отрицательный'),
  ('research.search.skip', 1, 40, 'provider-filtered', 'провайдер не выбран', 'прогон ограничен списком провайдеров'),
  ('research.search.skip', 1, 50, 'language-mismatch', 'язык не подходит', 'у провайдера нет запроса на этом языке'),
  ('research.search.skip', 1, 60, 'provider-budget', 'предел провайдеров прогона', 'достигнут предел числа провайдеров');
-- Служебные слова вопроса, которые не идут в поисковый запрос: список по языку.
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('research.search.stop', 1, 10, 'ru', 'и,в,во,на,для,что,как,это,какой,какая,какие,чем,при,из,от,до,по,с,со,не,ли,или,а,но,его,её,их,она,они,оно,мы,вы,я,ты,быть,есть,можно,нужно,про,над,под,без,у,к,ко,о,об,обо,же,бы,то,такой,такая,такие', 'служебные слова русского вопроса'),
  ('research.search.stop', 1, 20, 'en', 'the,a,an,and,or,of,to,in,on,for,with,is,are,was,were,be,been,this,that,these,those,what,which,how,why,when,where,it,its,as,at,by,from,can,could,should,would,do,does,did,not,no,yes,about', 'служебные слова английского вопроса');
-- Виды ответа на запрос к другой модели: настоящий ответ, честный пропуск или именованный отказ.
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('research.search.ask', 1, 10, 'model-answered', 'ответ модели получен', 'ответ записан как предложение MODEL_PROPOSAL'),
  ('research.search.ask', 1, 20, 'model-disabled', 'модель выключена', 'строка модели закрыта данными'),
  ('research.search.ask', 1, 30, 'model-rate-limited', 'предел обращений к модели', 'частота или суточный предел исчерпаны'),
  ('research.search.ask', 1, 40, 'model-unavailable', 'модель недоступна', 'нет ответа, фикстуры или сети'),
  ('research.search.ask', 1, 50, 'budget-exceeded', 'бюджет внешних вызовов исчерпан', 'сумма стоимости, токенов или времени выше нормы'),
  ('research.search.ask', 1, 60, 'retry-limit', 'предел повторов вызова', 'число повторов выше нормы');
-- Образец запроса к другой модели: вопрос, поисковые запросы, требование оговорок.
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('research.search.prompt', 1, 10, 'ru', 'Вопрос: {question}. Поисковые запросы: {queries}. Дай краткий инженерный ответ, отдельно назови допущения и оговорки.', 'образец запроса к внешней модели на русском'),
  ('research.search.prompt', 1, 20, 'en', 'Question: {question}. Searches: {queries}. Give a brief engineering answer and name assumptions and caveats separately.', 'образец запроса к внешней модели на английском');

-- Провайдеры поиска: адрес, вид, языки, пределы, доверие и разрешённость. Строки — данные, не код.
DELETE FROM rita_search_provider WHERE source = 'research-search';
REPLACE INTO rita_search_provider (id, kind, title_ru, endpoint, langs, max_results, limit_per_minute, limit_per_day, trust, license, enabled, source) VALUES
  ('wikipedia-ru', 'wiki', 'Википедия, русский раздел', 'https://ru.wikipedia.org/w/api.php', 'ru', 10, 30, 5000, '0.55', 'cc-by-sa', 1, 'research-search'),
  ('wikipedia-en', 'wiki', 'Википедия, английский раздел', 'https://en.wikipedia.org/w/api.php', 'en', 10, 30, 5000, '0.55', 'cc-by-sa', 1, 'research-search'),
  ('wikidata', 'wikidata', 'Викиданные', 'https://www.wikidata.org/w/api.php', 'ru,en', 10, 30, 5000, '0.60', 'cc0', 1, 'research-search'),
  ('gost-catalog', 'catalog', 'Каталог ГОСТ', 'https://docs.cntd.ru/search?q=', 'ru', 10, 2, 1000, '0.80', 'unknown', 1, 'research-search'),
  ('manufacturer-catalog', 'catalog', 'Каталог изготовителей', 'https://www.skf.com/group/search?query=', 'ru,en', 10, 10, 1000, '0.65', 'unknown', 1, 'research-search'),
  ('openalex', 'repository', 'OpenAlex', 'https://api.openalex.org/works?search=', 'en', 10, 20, 3000, '0.70', 'cc0', 1, 'research-search'),
  ('crossref', 'repository', 'Crossref', 'https://api.crossref.org/works?query=', 'en', 10, 20, 3000, '0.70', 'unknown', 1, 'research-search');

-- Слова перевода запроса: одно понятие — русское и английское написание. Ключ — concept (латиницей).
DELETE FROM rita_search_term WHERE source = 'research-search';
REPLACE INTO rita_search_term (concept, lang, term, source) VALUES
  ('valve', 'ru', 'клапан', 'research-search'),
  ('valve', 'en', 'valve', 'research-search'),
  ('gear', 'ru', 'зубчатое колесо', 'research-search'),
  ('gear', 'en', 'gear', 'research-search'),
  ('bearing', 'ru', 'подшипник', 'research-search'),
  ('bearing', 'en', 'bearing', 'research-search'),
  ('motor', 'ru', 'двигатель', 'research-search'),
  ('motor', 'en', 'motor', 'research-search'),
  ('conveyor', 'ru', 'конвейер', 'research-search'),
  ('conveyor', 'en', 'conveyor', 'research-search'),
  ('gearbox', 'ru', 'редуктор', 'research-search'),
  ('gearbox', 'en', 'gearbox', 'research-search'),
  ('strength', 'ru', 'прочность', 'research-search'),
  ('strength', 'en', 'strength', 'research-search');

-- Внешние модели: Алиса (местная), Luna и DeepSeek. Ответ — предложение, не доказательство; пределы — данные.
DELETE FROM rita_search_model WHERE source = 'research-search';
REPLACE INTO rita_search_model (id, provider, model, model_version, kind, endpoint, langs, max_tokens, limit_per_minute, limit_per_day, enabled, source) VALUES
  ('alice-local', 'alice', 'alice', 'yandexgpt-5-lite-8b-instruct-q4km', 'local', 'http://127.0.0.1:8081/v1/chat/completions', 'ru,en', 1500, 30, 5000, 1, 'research-search'),
  ('gptoss-local', 'other', 'gpt-oss', '20b', 'local', 'http://127.0.0.1:11434/v1/chat/completions', 'ru,en', 1200, 30, 2000, 0, 'research-search'),
  ('luna-teacher', 'luna', 'gpt-6-luna', 'luna', 'remote', '', 'ru,en', 4000, 6, 200, 1, 'research-search'),
  ('deepseek-reviewer', 'other', 'deepseek-v4.1-flash', 'reviewer', 'remote', '', 'ru,en', 4000, 6, 200, 1, 'research-search');
