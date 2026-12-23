-- Главный инженер (RitaChiefEngineer, f7-2-1). Каскады — rita_chief_stage в 99-proto-ops.sql;
-- здесь — нормы бюджета в rita_order (общая схема 80-brain-schema.sql), чтобы 99-proto-ops.sql грузился сам.
-- Нормы бюджета главного инженера: сколько тактов сердца на круг, какой запас считается достаточным и сколько
-- вариантов фронта показывать человеку. Числа — данные; порядок перебора и слияние — код.
DELETE FROM rita_order WHERE version = 1 AND tbl = 'chief.budget';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('chief.budget', 1, 10, 'budget',      '24',  'предел тактов сердца на один круг проектирования'),
  ('chief.budget', 1, 20, 'need',        '1.0', 'наименьший допустимый запас прочности кандидата'),
  ('chief.budget', 1, 30, 'max_exposed', '5',   'сколько вариантов фронта Парето показывать человеку');

DELETE FROM rita_order WHERE version = 1 AND tbl = 'chief.audit';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('chief.audit', 1, 10, 'audit.force_tolerance', '0.0001', 'S3 force residual tolerance'),
  ('chief.audit', 1, 20, 'audit.moment_tolerance', '0.0001', 'S3 moment residual tolerance'),
  ('chief.audit', 1, 30, 'audit.energy_relative_tolerance', '0.000001', 'S3 energy relative tolerance'),
  ('chief.audit', 1, 40, 'audit.mass_relative_tolerance', '0.000001', 'S3 mass relative tolerance'),
  ('chief.audit', 1, 50, 'audit.load_factor', '1.2', 'S3 robustness load multiplier');

-- Алгедонический канал (f7-2-4, Rita/docs/72-VSM-RITA.md, регулятор S5): прямой сигнал владельцу о здоровье круга
-- главного инженера и его мерилах, в обход общего журнала. Нормы тревоги — rita_order; русские названия и советы по
-- каждой причине — данные rita_health_rule; поднятые сигналы копятся в rita_health_signal до прочтения владельцем.
DELETE FROM rita_order WHERE version = 1 AND tbl = 'chief.health';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('chief.health', 1, 10, 'alarm_severity', 'attention', 'с какой важности причина поднимает сигнал владельцу'),
  ('chief.health', 1, 20, 'safety_comfort', '1.15', 'во сколько раз запас выбранного варианта должен быть выше нужного');

CREATE TABLE IF NOT EXISTS rita_health_rule (
  code      VARCHAR(40)  NOT NULL,
  severity  VARCHAR(12)  NOT NULL,
  ord       INTEGER      NOT NULL,
  title_ru  VARCHAR(200) NOT NULL,
  advice_ru VARCHAR(200) NOT NULL DEFAULT '',
  source    VARCHAR(80)  NOT NULL,
  PRIMARY KEY (code)
);
DELETE FROM rita_health_rule;
REPLACE INTO rita_health_rule (code, severity, ord, title_ru, advice_ru, source) VALUES
  ('ok',                'ok',        0,   'круг здоров: годный вариант найден, отказов и тупиков нет', '',                                                              'kb:99-chief-engineer'),
  ('infeasible_norms',  'pain',      100, 'тупик норм: доказана несовместность требований',            'показать владельцу границу осуществимости и наименьшее изменение задания',       'kb:99-chief-engineer'),
  ('port_absent',       'pain',      90,  'не подключена рука расчёта или синтеза',                    'добавить недостающий порт и повторить круг',                                     'kb:99-chief-engineer'),
  ('stage_failed',      'pain',      85,  'обязательный каскад круга сорвался',                        'разобрать ошибку порта и повторить круг',                                        'kb:99-chief-engineer'),
  ('audit_blocked',     'pain',      80,  'независимый аудит не подтвердил решение',                   'разобрать расхождение балансов сил, энергии и масс до выпуска',                  'kb:99-chief-engineer'),
  ('no_viable_candidate','pain',     70,  'ни одна схема не прошла проверки',                          'запустить ремонт отказов или сменить принципиальную схему',                      'kb:99-chief-engineer'),
  ('no_candidates',     'attention', 60,  'схемы не порождены: не хватает задания',                    'уточнить задание в единицах СИ',                                                 'kb:99-chief-engineer'),
  ('budget_exhausted',  'attention', 50,  'круг остановлен пределом тактов сердца',                     'поднять бюджет или упростить задачу',                                            'kb:99-chief-engineer'),
  ('thin_margin',       'attention', 40,  'запас выбранного варианта ниже удобного',                   'добрать сечение или заменить материал на шаг выше',                              'kb:99-chief-engineer'),
  ('unreleased',        'attention', 30,  'выпуск чертежей не состоялся при готовом составе изделия',   'проверить состав изделия и порт выпуска ЕСКД',                                   'kb:99-chief-engineer');

CREATE TABLE IF NOT EXISTS rita_health_signal (
  id           INTEGER      NOT NULL,
  severity     VARCHAR(12)  NOT NULL,
  code         VARCHAR(200) NOT NULL DEFAULT '',
  summary_ru   TEXT         NOT NULL,
  metrics_json TEXT         NOT NULL,
  delivered    INTEGER      NOT NULL DEFAULT 0,
  created_at   INTEGER      NOT NULL,
  source       VARCHAR(80)  NOT NULL,
  PRIMARY KEY (id)
);
