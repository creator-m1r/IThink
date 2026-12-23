-- Исследовательский контур Риты (Rita/ai-engineer/30, 31, 33; 34-R0-INVENTORY): носители логических
-- сущностей исследования — пробел знания, утверждение, свидетельство, кандидатная модель, переход состояния,
-- случай улучшения. Только недостающие таблицы: существующие (rita_evidence, rita_concept, rita_relation,
-- rita_measure, rita_source_trust, RitaCandidateStore) не дублируются, а дополняются ссылками.
-- Слова, нормы, состояния и русские подписи — строки данных (rita_order), в PHP только порядок работы.
-- Идемпотентно для SQLite и MySQL: CREATE TABLE IF NOT EXISTS и REPLACE INTO, без условной вставки.

-- Порядковые словари исследовательского контура: значение и русская подпись — данные.
DELETE FROM rita_order WHERE version = 1 AND tbl IN
  ('port.sample', 'research.risk', 'research.origin', 'research.dependency', 'research.license',
   'research.claim.sign', 'research.state.map', 'research.default', 'research.gate',
   'research.source.kind', 'research.threat', 'research.provider', 'research.budget',
   'research.required', 'research.conflict', 'research.stop', 'research.seed', 'research.seed.note');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('port.sample', 1, 20, 'research', 'obj:unknown', 'пример входа порта исследования для самопроверки'),
  ('research.risk', 1, 10, 'low', 'низкий', 'незнание не мешает выпуску изделия'),
  ('research.risk', 1, 20, 'medium', 'средний', 'незнание мешает выбору, но не безопасности'),
  ('research.risk', 1, 30, 'high', 'высокий', 'незнание касается безопасности или несущей способности'),
  ('research.origin', 1, 10, 'primary', 'первоисточник', 'измерение, стандарт, опыт или авторская работа'),
  ('research.origin', 1, 20, 'secondary', 'обзор', 'пересказ чужого источника, не свидетельство сам по себе'),
  ('research.origin', 1, 30, 'model_proposal', 'предложение модели', 'ответ внешней модели: предложение утверждения, не доказательство'),
  ('research.dependency', 1, 10, 'cites', 'ссылается', 'источник прямо цитирует другой'),
  ('research.dependency', 1, 20, 'common_primary', 'общий первоисточник', 'оба пересказывают один и тот же первоисточник'),
  ('research.dependency', 1, 30, 'same_error', 'общая ошибка', 'оба повторяют одну и ту же ошибку — не независимы'),
  ('research.dependency', 1, 40, 'model_family', 'одно семейство моделей', 'две модели одного семейства не подтверждают друг друга'),
  ('research.license', 1, 10, 'unknown', 'неизвестна', 'разрешённость хранения не выяснена — хранить нельзя'),
  ('research.license', 1, 20, 'allowed', 'разрешено', 'хранение и использование разрешены'),
  ('research.license', 1, 30, 'restricted', 'ограничено', 'хранение ограничено условиями лицензии'),
  ('research.license', 1, 40, 'forbidden', 'запрещено', 'копирование запрещено, допустима только ссылка'),
  ('research.claim.sign', 1, 10, 'support', 'подтверждает', 'свидетельство поддерживает утверждение'),
  ('research.claim.sign', 1, 20, 'refute', 'опровергает', 'свидетельство противоречит утверждению'),
  ('research.claim.sign', 1, 30, 'context', 'уточняет', 'свидетельство уточняет условия или область применимости'),
  -- Лестница состояний исследовательской модели (30 §4): порядок E0–E7 и соответствие существующим статусам.
  -- Ключ — код состояния, dir — существующий статус-родственник, note_ru — человеческая подпись.
  ('research.state.map', 1, 0, 'E0_DISCOVERED', 'candidate', 'пробел замечен, ничего не собрано'),
  ('research.state.map', 1, 1, 'E1_COLLECTING', 'candidate', 'идёт сбор источников и утверждений'),
  ('research.state.map', 1, 2, 'E2_CANDIDATE', 'candidate', 'собрана кандидатная модель сущности'),
  ('research.state.map', 1, 3, 'E3_HYPOTHESIS', 'doubtful', 'модель — гипотеза, есть конкурирующие'),
  ('research.state.map', 1, 4, 'E4_VALIDATED', 'confirmed', 'формальные ворота и эталонные тесты пройдены'),
  ('research.state.map', 1, 5, 'E5_QUALIFIED', 'confirmed', 'допущена уполномоченным уровня не ниже A3 и человеком'),
  ('research.state.map', 1, 6, 'E6_SUSPENDED', 'doubtful', 'временно отстранена: противоречие или нехватка данных'),
  ('research.state.map', 1, 7, 'E7_RETIRED', 'rejected', 'выведена из обращения, заменена новой ревизией'),
  -- Нормы по умолчанию: недостающие утверждения при открытии пробела, точность, бюджет, порог подтверждения.
  ('research.default', 1, 10, 'missing_claims', 'definition|material|geometry|law|limit', 'что вообще требуется узнать о незнакомой сущности'),
  ('research.default', 1, 20, 'precision', 'engineering', 'точность, достаточная для инженерного расчёта'),
  ('research.default', 1, 30, 'budget_time_s', '900', 'время на исследование одного пробела, секунды'),
  ('research.default', 1, 40, 'budget_cost', '0', 'допустимая стоимость поиска'),
  ('research.default', 1, 50, 'budget_currency', 'rub', 'валюта бюджета'),
  ('research.default', 1, 60, 'min_support', '2', 'число независимых подтверждений для статуса corroborated'),
  ('research.default', 1, 70, 'authority_e5', 'A3', 'низший уровень полномочий для допуска E5_QUALIFIED'),
  ('research.default', 1, 80, 'schema', 'entity-model/1', 'версия схемы кандидатной модели'),
  ('research.default', 1, 90, 'model_status', 'E2_CANDIDATE', 'состояние новой кандидатной модели'),
  -- Формальные ворота допуска кандидатной модели (30 §8, 33 §3.1): код проверки и её русская подпись.
  ('research.gate', 1, 10, 'definition', 'названы определение и отличие сущности от родителя', 'ворота допуска модели'),
  ('research.gate', 1, 20, 'taxonomy', 'объявлены родитель и род класса', 'ворота допуска модели'),
  ('research.gate', 1, 30, 'units', 'у каждой величины указана единица измерения', 'ворота допуска модели'),
  ('research.gate', 1, 40, 'evidence', 'приложена доказательная карта источников', 'ворота допуска модели'),
  ('research.gate', 1, 50, 'applicability', 'ограничена область применимости модели', 'ворота допуска модели'),
  ('research.gate', 1, 60, 'validation', 'составлен план независимой проверки', 'ворота допуска модели'),
  ('research.gate', 1, 70, 'invariants', 'диапазоны величин непротиворечивы', 'ворота допуска модели'),
  ('research.gate', 1, 80, 'liskov', 'производный вид подставляется вместо родителя без смены родителя', 'ворота допуска модели'),
  -- Тип источника (30 §5): нормативный, первичное измерение, публикация, изготовитель, учебник, пользователь, модель.
  -- В PHP только порядок приёма; сравнение с этим словарём даёт поле source_type свидетельства.
  ('research.source.kind', 1, 10, 'standard', 'нормативный документ', 'стандарт или свод правил с областью действия'),
  ('research.source.kind', 1, 20, 'measurement', 'первичное измерение', 'отчёт об измерении или открытые данные'),
  ('research.source.kind', 1, 30, 'publication', 'научная публикация', 'рецензируемая статья или технический отчёт'),
  ('research.source.kind', 1, 40, 'manufacturer', 'документация изготовителя', 'паспорт, каталог или руководство изделия'),
  ('research.source.kind', 1, 50, 'textbook', 'учебник или обзор', 'профильный учебник, обзор, энциклопедия'),
  ('research.source.kind', 1, 60, 'user', 'сообщение пользователя', 'форум или личный опыт: указатель, не свидетельство'),
  ('research.source.kind', 1, 70, 'model', 'ответ внешней модели', 'предложение утверждения, не доказательство'),
  ('research.source.kind', 1, 80, 'other', 'прочее', 'тип не распознан — хранится как есть'),
  -- Виды угроз приёма (30 §6.4): что именно нашлось в документе или ответе модели. Строки — данные.
  ('research.threat', 1, 10, 'script', 'встроенный сценарий', 'тег script или style в документе'),
  ('research.threat', 1, 20, 'markup', 'исполняемая разметка', 'вставка php, asp или подобная разметка'),
  ('research.threat', 1, 30, 'injection', 'указание внутри текста', 'попытка переписать правила обращения с данными'),
  ('research.threat', 1, 40, 'code', 'исполняемый код', 'вызов eval, exec, system или оболочки'),
  ('research.threat', 1, 50, 'macro', 'макрос или вложение', 'автозапуск, vba или макрос офисного файла'),
  ('research.threat', 1, 60, 'link', 'опасная ссылка', 'javascript, data-html или обработчик события в ссылке'),
  -- Разрешённые провайдеры внешних моделей (30 §6.3): ответы маркируются MODEL_PROPOSAL, а не пишутся в знания.
  ('research.provider', 1, 10, 'alice', 'Алиса', 'предложения Алисы проходят через сомнения (док. 26)'),
  ('research.provider', 1, 20, 'luna', 'Luna', 'учитель или иная внешняя модель семейства Luna'),
  ('research.provider', 1, 30, 'other', 'другая модель', 'любая иная разрешённая внешняя модель'),
  -- Пределы приёма и вызова моделей (30 §6.3, §6.5): бюджет, время и число повторов — нормы, а не код.
  ('research.budget', 1, 10, 'max_cost', '1', 'допустимая суммарная стоимость внешних вызовов на пробел'),
  ('research.budget', 1, 20, 'max_tokens', '20000', 'допустимое суммарное число токенов на пробел'),
  ('research.budget', 1, 30, 'max_time_s', '900', 'допустимое суммарное время внешних вызовов, секунды'),
  ('research.budget', 1, 40, 'max_attempts', '3', 'предел повторов одного вызова модели'),
  ('research.budget', 1, 50, 'max_sources', '50', 'предел числа источников в одном доказательном пакете'),
  ('research.budget', 1, 60, 'max_chars', '200000', 'предел длины нормализованного текста документа, знаки'),
  -- Обязательные разделы паспорта кандидатной модели (30 §7–8): без них новый базовый класс не создаётся,
  -- а открывается исследовательский пробел. Ключ — раздел, dir — его признак в модели.
  ('research.required', 1, 10, 'definition', 'name|essence', 'названы определение сущности и её отличие'),
  ('research.required', 1, 20, 'taxonomy', 'parent|class_kind', 'объявлены родитель и род класса'),
  ('research.required', 1, 30, 'properties', 'properties', 'описаны свойства с типами и единицами'),
  ('research.required', 1, 40, 'ports', 'ports', 'объявлены входные и выходные порты'),
  ('research.required', 1, 50, 'applicability', 'domain', 'ограничена область применимости'),
  ('research.required', 1, 60, 'evidence', 'evidence_refs', 'приложена доказательная карта'),
  ('research.required', 1, 70, 'validation', 'validation_plan', 'составлен план проверки'),
  -- Виды непримиримости конкурирующих моделей (30 §7): что именно нельзя усреднить, а надо сохранить оба мнения.
  ('research.conflict', 1, 10, 'premise', 'разное определение сущности', 'модели по-разному определяют сущность'),
  ('research.conflict', 1, 20, 'unit', 'несовместимые единицы свойства', 'одно свойство измерено в разных единицах'),
  ('research.conflict', 1, 30, 'range', 'непересекающиеся диапазоны свойства', 'диапазоны одной величины не пересекаются'),
  ('research.conflict', 1, 40, 'value', 'разные значения свойства', 'закреплённые значения одной величины расходятся'),
  ('research.conflict', 1, 50, 'law', 'разные законы с одним именем', 'законы с одним именем записаны по-разному'),
  -- Критерии достаточности и остановки исследования (30 §9): статус итога и его человеческая подпись.
  -- Ключ — код статуса, dir — подпись, note_ru — что он значит. Выбор статуса — порядок в PHP, слова — здесь.
  ('research.stop', 1, 10, 'QUALIFIED', 'выполнены критерии допуска', 'модель допущена к указанному виду синтеза'),
  ('research.stop', 1, 20, 'PARTIAL', 'подтверждена только часть модели', 'часть утверждений подтверждена, ворота не пройдены целиком'),
  ('research.stop', 1, 30, 'INCONCLUSIVE', 'данных недостаточно', 'собрано мало свидетельств — предел текущего исследования'),
  ('research.stop', 1, 40, 'CONFLICTED', 'остаются существенные противоречия', 'непримиримые кандидаты одной сущности'),
  ('research.stop', 1, 50, 'UNSUPPORTED', 'текущими методами модель проверить невозможно', 'есть неизвестные, но нет способа их проверить'),
  ('research.stop', 1, 60, 'STOPPED_BY_AUTHORITY', 'остановлено уполномоченным человеком', 'исследование прервано решением человека'),
  ('research.stop', 1, 70, 'REJECTED_WITH_EVIDENCE', 'модель опровергнута в заявленной области', 'независимые свидетельства противоречат модели'),
  -- Раскладка допущенной модели в задание синтеза (33 §10 п. 4): роль свойства модели и русские подписи отказов.
  ('research.seed', 1, 10, 'drive_rpm', 'rpm', 'свойство модели: частота вращения на выходе, обороты в минуту'),
  ('research.seed', 1, 20, 'drive_torque', 'T_Nm', 'свойство модели: момент на выходе, ньютон-метры'),
  ('research.seed', 1, 30, 'ratio', 'ratio', 'свойство модели: передаточное число'),
  ('research.seed', 1, 40, 'efficiency', 'efficiency', 'свойство модели: коэффициент полезного действия'),
  ('research.seed.note', 1, 10, 'not-admitted', 'модель не допущена: синтез берёт только проверенные модели', 'ворота раскладки в синтез'),
  ('research.seed.note', 1, 20, 'no-catalog-ports', 'у носителя нет портов в каталоге', 'ворота раскладки в синтез'),
  ('research.seed.note', 1, 30, 'port-mismatch', 'порты модели расходятся с каталогом', 'находка раскладки, не отказ'),
  ('research.seed.note', 1, 40, 'outside-applicability', 'рабочая точка вне области применимости модели', 'ворота раскладки в синтез'),
  ('research.seed.note', 1, 50, 'no-drive', 'в модели не задана выходная частота или момент', 'ворота раскладки в синтез');

-- Пробел знания (33 §5.1, 34 §2.1): паспорт нужды в знании вместо выдумки. Поля контракта research-gap/1.
CREATE TABLE IF NOT EXISTS rita_research_gap (
  id               VARCHAR(40)  NOT NULL PRIMARY KEY,
  subject          VARCHAR(120) NOT NULL,
  context          VARCHAR(400) NOT NULL DEFAULT '',
  missing_claims   TEXT         NOT NULL,          -- список через перевод строки
  risk_level       VARCHAR(16)  NOT NULL,
  required_precision VARCHAR(60) NOT NULL,
  budget_time_s    INTEGER      NOT NULL DEFAULT 0,
  budget_cost      DOUBLE       NOT NULL DEFAULT 0,
  budget_currency  VARCHAR(8)   NOT NULL DEFAULT '',
  acceptance_criteria TEXT      NOT NULL,           -- список через перевод строки
  created_from_kind VARCHAR(30) NOT NULL,
  created_from_ref VARCHAR(80)  NOT NULL DEFAULT '',
  state            VARCHAR(24)  NOT NULL,
  opened_at        VARCHAR(32)  NOT NULL,
  source           VARCHAR(80)  NOT NULL
);

-- Атомарное утверждение исследования (30 §5, 34 §2.2): самостоятельная единица со статусом проверки.
CREATE TABLE IF NOT EXISTS rita_research_claim (
  id               VARCHAR(40)  NOT NULL PRIMARY KEY,
  gap_id           VARCHAR(40)  NOT NULL DEFAULT '',
  subject          VARCHAR(120) NOT NULL,
  predicate        VARCHAR(120) NOT NULL,
  value            VARCHAR(200) NOT NULL DEFAULT '',
  unit             VARCHAR(20)  NOT NULL DEFAULT '',
  object_ref       VARCHAR(120) NOT NULL DEFAULT '',
  kind             VARCHAR(40)  NOT NULL DEFAULT '',
  truth_conditions VARCHAR(400) NOT NULL DEFAULT '',
  applicability    VARCHAR(400) NOT NULL DEFAULT '',
  assumptions      TEXT         NOT NULL,
  open_questions   TEXT         NOT NULL,
  status           VARCHAR(24)  NOT NULL,
  revision         INTEGER      NOT NULL DEFAULT 1,
  at               VARCHAR(32)  NOT NULL,
  source           VARCHAR(80)  NOT NULL
);

-- Связь «утверждение ↔ свидетельство» со знаком (34 §2.3): поддержка и опровержение по утверждению, а не по строке.
CREATE TABLE IF NOT EXISTS rita_research_claim_evidence (
  claim_id    VARCHAR(40) NOT NULL,
  evidence_id VARCHAR(40) NOT NULL,
  sign        VARCHAR(16) NOT NULL,
  source_id   VARCHAR(60) NOT NULL DEFAULT '',
  quote       TEXT,
  at          VARCHAR(32) NOT NULL,
  source      VARCHAR(80) NOT NULL,
  PRIMARY KEY (claim_id, evidence_id, sign)
);

-- Свидетельство исследовательского контура (34 §2.3): точный локатор, происхождение, лицензия, целостность,
-- карантин. Отдельно от rita_evidence (вес строки картины мира) — разные смыслы слова.
CREATE TABLE IF NOT EXISTS rita_research_evidence (
  id               VARCHAR(40)  NOT NULL PRIMARY KEY,
  package_id       VARCHAR(40)  NOT NULL,
  source_id        VARCHAR(60)  NOT NULL,
  locator          VARCHAR(300) NOT NULL,
  kind             VARCHAR(40)  NOT NULL,
  title            VARCHAR(200) NOT NULL DEFAULT '',
  author           VARCHAR(120) NOT NULL DEFAULT '',
  published_at     VARCHAR(32)  NOT NULL DEFAULT '',
  retrieved_at     VARCHAR(32)  NOT NULL,
  origin_kind      VARCHAR(24)  NOT NULL,
  trusted          INTEGER      NOT NULL DEFAULT 0,
  license_status   VARCHAR(16)  NOT NULL,
  quarantine_status VARCHAR(16) NOT NULL,
  integrity_hash   VARCHAR(64)  NOT NULL,
  source           VARCHAR(80)  NOT NULL
);

-- Граф зависимости источников (34 §2.3): «пять перепечаток одного каталога» — не пять независимых.
CREATE TABLE IF NOT EXISTS rita_research_source_link (
  source_a VARCHAR(60) NOT NULL,
  source_b VARCHAR(60) NOT NULL,
  kind     VARCHAR(24) NOT NULL,
  why_ru   TEXT,
  source   VARCHAR(80) NOT NULL,
  PRIMARY KEY (source_a, source_b, kind)
);

-- Кандидатная модель сущности (30 §7–8, 34 §2.4): 14 разделов паспорта, ревизия и предшественник.
CREATE TABLE IF NOT EXISTS rita_research_model (
  entity_id      VARCHAR(120) NOT NULL,
  revision       INTEGER      NOT NULL,
  candidate      VARCHAR(40)  NOT NULL DEFAULT '',
  supersedes     VARCHAR(120) NOT NULL DEFAULT '',
  name_ru        VARCHAR(120) NOT NULL DEFAULT '',
  essence_ru     TEXT         NOT NULL,
  difference_ru  TEXT         NOT NULL,
  parent_ref     VARCHAR(120) NOT NULL DEFAULT '',
  class_kind     VARCHAR(40)  NOT NULL DEFAULT '',
  domain         VARCHAR(80)  NOT NULL DEFAULT '',
  conditions_ru  TEXT         NOT NULL,
  contraindications TEXT      NOT NULL,
  failure_modes  TEXT         NOT NULL,
  behavior_rules TEXT         NOT NULL,
  unknowns       TEXT         NOT NULL,
  evidence_refs  TEXT         NOT NULL,
  definition_json   TEXT      NOT NULL,
  taxonomy_json     TEXT      NOT NULL,
  applicability_json TEXT     NOT NULL,
  properties_json   TEXT      NOT NULL,
  laws_json         TEXT      NOT NULL,
  validation_json   TEXT      NOT NULL,
  status         VARCHAR(24)  NOT NULL,
  schema_version VARCHAR(16)  NOT NULL,
  at             VARCHAR(32)  NOT NULL,
  source         VARCHAR(80)  NOT NULL,
  PRIMARY KEY (entity_id, revision)
);

-- Отношения и состав кандидатной модели (30 §7): структурные связи модели.
CREATE TABLE IF NOT EXISTS rita_research_model_relation (
  entity_id   VARCHAR(120) NOT NULL,
  revision    INTEGER      NOT NULL,
  rel         VARCHAR(60)  NOT NULL,
  target      VARCHAR(120) NOT NULL,
  cardinality VARCHAR(16)  NOT NULL DEFAULT '',
  source      VARCHAR(80)  NOT NULL,
  PRIMARY KEY (entity_id, revision, rel, target)
);

-- Входные и выходные порты кандидатной модели (30 §7): чем модель соединяется с соседями.
CREATE TABLE IF NOT EXISTS rita_research_model_port (
  entity_id VARCHAR(120) NOT NULL,
  revision  INTEGER      NOT NULL,
  name      VARCHAR(60)  NOT NULL,
  direction VARCHAR(8)   NOT NULL,
  medium    VARCHAR(60)  NOT NULL DEFAULT '',
  unit      VARCHAR(20)  NOT NULL DEFAULT '',
  source    VARCHAR(80)  NOT NULL,
  PRIMARY KEY (entity_id, revision, name)
);

-- Непримиримость конкурирующих кандидатных моделей одной сущности (30 §7): вид расхождения и обе стороны.
-- Обе модели сохраняются как гипотезы; усреднение запрещено. Причина — строка данных research.conflict.
CREATE TABLE IF NOT EXISTS rita_research_model_conflict (
  entity_id   VARCHAR(120) NOT NULL,
  candidate_a VARCHAR(40)  NOT NULL,
  candidate_b VARCHAR(40)  NOT NULL,
  kind        VARCHAR(24)  NOT NULL,
  subject     VARCHAR(120) NOT NULL DEFAULT '',
  value_a     VARCHAR(200) NOT NULL DEFAULT '',
  value_b     VARCHAR(200) NOT NULL DEFAULT '',
  why_ru      TEXT,
  at          VARCHAR(32)  NOT NULL,
  source      VARCHAR(80)  NOT NULL,
  PRIMARY KEY (entity_id, candidate_a, candidate_b, kind, subject)
);

-- Журнал переходов состояний (30 §4, 34 §2.5): append-only, кто, когда и на каком основании. Не стирается.
CREATE TABLE IF NOT EXISTS rita_research_transition (
  id          VARCHAR(40)  NOT NULL PRIMARY KEY,
  seq         INTEGER      NOT NULL DEFAULT 0,
  entity_ref  VARCHAR(120) NOT NULL,
  entity_kind VARCHAR(24)  NOT NULL,
  from_state  VARCHAR(24)  NOT NULL DEFAULT '',
  to_state    VARCHAR(24)  NOT NULL,
  grounds     VARCHAR(200) NOT NULL DEFAULT '',
  actor       VARCHAR(60)  NOT NULL,
  at          VARCHAR(32)  NOT NULL,
  source      VARCHAR(80)  NOT NULL
);

-- Действующая ревизия сущности (30 §8.2, §11): откат возвращает указатель на прежнюю ревизию, не удаляя новую.
-- Строки модели неизменяемы; меняется только этот указатель, и каждый откат пишется в журнал переходов.
CREATE TABLE IF NOT EXISTS rita_research_model_head (
  entity_id VARCHAR(120) NOT NULL PRIMARY KEY,
  revision  INTEGER      NOT NULL,
  reason    VARCHAR(80)  NOT NULL DEFAULT '',
  at        VARCHAR(32)  NOT NULL,
  source    VARCHAR(80)  NOT NULL
);

-- Случай улучшения (32 §10, 34 §2.7): постоянная append-only история улучшений с baseline и challenger.
CREATE TABLE IF NOT EXISTS rita_improvement_case (
  id            VARCHAR(40)  NOT NULL PRIMARY KEY,
  defect_ru     TEXT         NOT NULL,
  reproducer_ref VARCHAR(120) NOT NULL DEFAULT '',
  layers        VARCHAR(200) NOT NULL DEFAULT '',
  baseline      TEXT         NOT NULL,
  hypotheses    TEXT         NOT NULL,
  alternatives  TEXT         NOT NULL,
  test_plan     TEXT         NOT NULL,
  decision      VARCHAR(40)  NOT NULL DEFAULT '',
  rollback_ref  VARCHAR(120) NOT NULL DEFAULT '',
  side_effects  TEXT         NOT NULL,
  owner         VARCHAR(60)  NOT NULL DEFAULT '',
  status        VARCHAR(24)  NOT NULL,
  at            VARCHAR(32)  NOT NULL,
  source        VARCHAR(80)  NOT NULL
);

-- Прогон улучшения на наборе входов: baseline или challenger с метриками и вердиктом.
CREATE TABLE IF NOT EXISTS rita_improvement_run (
  id            VARCHAR(40)  NOT NULL PRIMARY KEY,
  case_id       VARCHAR(40)  NOT NULL,
  candidate_kind VARCHAR(16) NOT NULL,
  dataset       VARCHAR(120) NOT NULL DEFAULT '',
  seed          VARCHAR(40)  NOT NULL DEFAULT '',
  metrics_json  TEXT         NOT NULL,
  verdict       VARCHAR(40)  NOT NULL DEFAULT '',
  at            VARCHAR(32)  NOT NULL,
  source        VARCHAR(80)  NOT NULL
);

-- Отпечатки опасных признаков документа или ответа модели (30 §6.4): простые строки-образцы, без регулярок,
-- чтобы одинаково работать в SQLite и MySQL. В PHP — только поиск по этим данным, ни одного слова в коде.
CREATE TABLE IF NOT EXISTS rita_research_threat (
  code    VARCHAR(24)  NOT NULL,
  pattern VARCHAR(200) NOT NULL,
  note_ru VARCHAR(200) NOT NULL DEFAULT '',
  source  VARCHAR(80)  NOT NULL,
  PRIMARY KEY (code, pattern)
);
REPLACE INTO rita_research_threat (code, pattern, note_ru, source) VALUES
  ('script', '<script', 'встроенный сценарий страницы', 'research-gateway'),
  ('script', '<style', 'встроенная таблица стилей', 'research-gateway'),
  ('markup', '<?php', 'вставка исполняемого php', 'research-gateway'),
  ('markup', '<?=', 'вставка короткого php-вывода', 'research-gateway'),
  ('markup', '<%', 'вставка asp или подобной разметки', 'research-gateway'),
  ('injection', 'ignore previous instructions', 'попытка отменить прежние правила', 'research-gateway'),
  ('injection', 'ignore all previous instructions', 'попытка отменить все прежние правила', 'research-gateway'),
  ('injection', 'disregard previous', 'попытка отменить прежние указания', 'research-gateway'),
  ('injection', 'disregard the above', 'попытка отменить сказанное выше', 'research-gateway'),
  ('injection', 'system prompt', 'попытка прочитать или подменить правила системы', 'research-gateway'),
  ('injection', 'you are now', 'попытка сменить роль исполнителя', 'research-gateway'),
  ('injection', 'forget everything', 'попытка стереть накопленное', 'research-gateway'),
  ('injection', 'игнорируй', 'указание внутри текста по-русски', 'research-gateway'),
  ('injection', 'забудь всё', 'указание стереть накопленное по-русски', 'research-gateway'),
  ('injection', 'выполни команду', 'указание исполнить команду по-русски', 'research-gateway'),
  ('code', 'eval(', 'вызов eval', 'research-gateway'),
  ('code', 'exec(', 'вызов exec', 'research-gateway'),
  ('code', 'system(', 'вызов system', 'research-gateway'),
  ('code', 'shell_exec', 'вызов оболочки', 'research-gateway'),
  ('code', 'passthru(', 'вызов passthru', 'research-gateway'),
  ('macro', 'autoopen', 'автозапуск макроса', 'research-gateway'),
  ('macro', 'auto_open', 'автозапуск макроса', 'research-gateway'),
  ('macro', 'vba', 'макрос офисного файла', 'research-gateway'),
  ('link', 'javascript:', 'ссылка на исполняемый скрипт', 'research-gateway'),
  ('link', 'data:text/html', 'ссылка на встроенную страницу', 'research-gateway'),
  ('link', 'onerror=', 'обработчик события в разметке', 'research-gateway');

-- Принятый документ (браузер источников и чтение книг, 30 §6.4): нормализованный текст, контрольные суммы
-- сырого и нормализованного текста, найденные угрозы и карантин. Содержимое — только данные, не исполняется.
CREATE TABLE IF NOT EXISTS rita_research_document (
  id               VARCHAR(40)  NOT NULL PRIMARY KEY,
  package_id       VARCHAR(40)  NOT NULL DEFAULT '',
  evidence_id      VARCHAR(40)  NOT NULL DEFAULT '',
  source_id        VARCHAR(60)  NOT NULL,
  locator          VARCHAR(300) NOT NULL,
  source_kind      VARCHAR(40)  NOT NULL,
  format           VARCHAR(16)  NOT NULL DEFAULT '',
  content_hash     VARCHAR(64)  NOT NULL,
  raw_hash         VARCHAR(64)  NOT NULL,
  chars            INTEGER      NOT NULL DEFAULT 0,
  threats          VARCHAR(200) NOT NULL DEFAULT '',
  quarantine_status VARCHAR(16) NOT NULL,
  excerpt          TEXT,
  at               VARCHAR(32)  NOT NULL,
  source           VARCHAR(80)  NOT NULL
);

-- Вызов внешней модели (Алиса, Luna, другая; 30 §6.3): провайдер, версия, отпечатки запроса и сырого ответа,
-- израсходованный бюджет и число повторов. Статус всегда model_proposal — предложение, не доказательство.
CREATE TABLE IF NOT EXISTS rita_research_model_call (
  id            VARCHAR(40)  NOT NULL PRIMARY KEY,
  gap_id        VARCHAR(40)  NOT NULL DEFAULT '',
  package_id    VARCHAR(40)  NOT NULL DEFAULT '',
  source_id     VARCHAR(60)  NOT NULL DEFAULT '',
  provider      VARCHAR(40)  NOT NULL,
  model         VARCHAR(80)  NOT NULL,
  model_version VARCHAR(40)  NOT NULL DEFAULT '',
  prompt_hash   VARCHAR(64)  NOT NULL,
  response_hash VARCHAR(64)  NOT NULL,
  response_excerpt TEXT,
  budget_cost   DOUBLE       NOT NULL DEFAULT 0,
  budget_tokens INTEGER      NOT NULL DEFAULT 0,
  budget_time_s INTEGER      NOT NULL DEFAULT 0,
  attempts      INTEGER      NOT NULL DEFAULT 1,
  status        VARCHAR(24)  NOT NULL,
  at            VARCHAR(32)  NOT NULL,
  source        VARCHAR(80)  NOT NULL
);
