-- Каркас: грани понятия (D-174). Автопилот — и устройство (бортовой компьютер с датчиками), и способ управления
-- (автоматическое управление вместо ручного): у понятия несколько родов, нужный выбирает область разговора (D-157).
-- Пишет руководитель. Метка строк — source = 'world:computing/200'. Сведения: БРЭ, статья «Автопилот».

DELETE FROM rita_concept WHERE source = 'world:computing/200';
DELETE FROM rita_relation WHERE source = 'world:computing/200';
DELETE FROM rita_essence WHERE source = 'world:computing/200';
DELETE FROM rita_domain_member WHERE source = 'world:computing/200';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:control_mode', 'object', 'управление', '', '', 'n', 'kb', 'world:computing/200', 'kb', NULL),
  ('obj:automatic_control', 'object', 'управление', 'автоматический', '', 'n', 'kb', 'world:computing/200', 'kb', NULL),
  ('obj:manual_control', 'object', 'управление', 'ручной', '', 'n', 'kb', 'world:computing/200', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:control_mode', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:computing/200', 'kb'),
  ('obj:automatic_control', 'is_a', 'obj:control_mode', NULL, 1, 'kb', 'world:computing/200', 'kb'),
  ('obj:manual_control', 'is_a', 'obj:control_mode', NULL, 1, 'kb', 'world:computing/200', 'kb'),
  ('obj:autopilot', 'is_a', 'obj:computer', NULL, 2, 'kb', 'world:computing/200', 'kb'),
  ('obj:autopilot', 'is_a', 'obj:automatic_control', NULL, 3, 'kb', 'world:computing/200', 'kb'),
  ('obj:autopilot', 'part_of', 'obj:vehicle', NULL, 1, 'kb', 'world:computing/200', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:control_mode', 1, 'essential', 'is_a', 'obj:process', 'управление — то, как направляют движение или работу: вручную человеком или автоматически устройством', 'world:computing/200 — БРЭ'),
  ('obj:automatic_control', 1, 'essential', 'is_a', 'obj:control_mode', 'автоматическое управление — управление без постоянного участия человека: устройство само держит курс или режим по датчикам', 'world:computing/200 — БРЭ'),
  ('obj:manual_control', 1, 'essential', 'is_a', 'obj:control_mode', 'ручное управление — управление, при котором человек сам направляет движение или работу', 'world:computing/200 — БРЭ');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.computing', 'obj:control_mode', 'world:computing/200'),
  ('dom:technology.computing', 'obj:automatic_control', 'world:computing/200'),
  ('dom:technology.computing', 'obj:manual_control', 'world:computing/200');
