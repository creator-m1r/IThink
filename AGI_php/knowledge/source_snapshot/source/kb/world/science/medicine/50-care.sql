-- Медицина: профилактика и помощь — сон, режим дня, первая помощь, здоровый образ жизни (спорт и крепкое сердце,
-- сон и память, режим и здоровье) и справочные параметры тела. Больница, медсестра и спорт уже заведены в
-- 30-events.sql и здесь используются как члены области. Только справочно (Rita/docs/23-SAFETY.md): без доз, схем и
-- назначений. Метка строк — source = 'world:medicine/50'; договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.

DELETE FROM rita_concept WHERE source = 'world:medicine/50';
DELETE FROM rita_relation WHERE source = 'world:medicine/50';
DELETE FROM rita_essence WHERE source = 'world:medicine/50';
DELETE FROM rita_event WHERE source = 'world:medicine/50';
DELETE FROM rita_causal WHERE source = 'world:medicine/50';
DELETE FROM rita_measure WHERE source LIKE 'world:medicine/50%';
DELETE FROM rita_domain_member WHERE source = 'world:medicine/50';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:sleep', 'object', 'сон', '', '', 'm', 'kb', 'world:medicine/50', 'kb', NULL),
  ('obj:daily_routine', 'object', 'режим', '', 'день:gen_sg', 'm', 'kb', 'world:medicine/50', 'kb', NULL),
  ('obj:first_aid', 'object', 'помощь', 'первый', '', 'f', 'kb', 'world:medicine/50', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:sleep', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:medicine/50', 'kb'),
  ('obj:sleep', 'used_for', 'act:rest', NULL, 2, 'kb', 'world:medicine/50', 'kb'),
  ('obj:daily_routine', 'is_a', 'obj:order', NULL, 1, 'kb', 'world:medicine/50', 'kb'),
  ('obj:first_aid', 'is_a', 'act:action', NULL, 1, 'kb', 'world:medicine/50', 'kb'),
  ('obj:first_aid', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:medicine/50', 'kb'),
  ('obj:hospital', 'used_for', 'act:treat_people', NULL, 3, 'kb', 'world:medicine/50', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:sleep', 1, 'essential', 'has_quality', 'obj:organism', 'сон — периодическое состояние организма с изменённой активностью мозга и сниженной реакцией на окружающее', 'world:medicine/50'),
  ('obj:sleep', 2, 'fact', 'fact', '', 'Во время сна мозг перерабатывает сведения, полученные за день.', 'world:medicine/50'),
  ('obj:sleep', 3, 'fact', 'fact', '', 'Сон нужен человеку для восстановления сил и хорошего самочувствия.', 'world:medicine/50'),
  ('obj:daily_routine', 1, 'essential', 'has_quality', 'obj:human', 'режим дня — порядок труда, отдыха, сна и приёма пищи в течение суток', 'world:medicine/50'),
  ('obj:daily_routine', 2, 'fact', 'fact', '', 'Постоянный режим дня помогает организму легче перестраиваться между делами и отдыхом.', 'world:medicine/50'),
  ('obj:first_aid', 1, 'essential', 'has_quality', 'obj:human', 'первая помощь — первоначальные действия в помощь человеку при травме или внезапной болезни до получения медицинской помощи', 'world:medicine/50'),
  ('obj:first_aid', 2, 'fact', 'fact', '', 'При первой помощи важно не навредить пострадавшему.', 'world:medicine/50');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:heart_strong', 'obj:heart', 'sg', 'укрепляться/укрепиться', '', 0, 'крепкий', 'world:medicine/50'),
  ('ev:memory_better', 'obj:memory', 'sg', 'улучшаться/улучшиться', '', 0, NULL, 'world:medicine/50'),
  ('ev:sleep_restores', 'obj:sleep', 'sg', 'восстанавливать/восстановить', 'сила:acc_pl', 0, NULL, 'world:medicine/50'),
  ('ev:health_kept', 'obj:health', 'sg', 'поддерживаться', '', 0, NULL, 'world:medicine/50'),
  ('ev:daily_routine_followed', 'word:кто-то', 'sg', 'соблюдать/соблюсти', 'режим:acc_sg', 0, NULL, 'world:medicine/50');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:sport_activity', 'ev:heart_strong', 3, 'world:medicine/50'),
  ('ev:heart_strong', 'ev:health_kept', 2, 'world:medicine/50'),
  ('ev:human_sleeps', 'ev:memory_better', 2, 'world:medicine/50'),
  ('ev:human_sleeps', 'ev:sleep_restores', 3, 'world:medicine/50'),
  ('ev:daily_routine_followed', 'ev:health_kept', 1, 'world:medicine/50'),
  ('ev:sport_activity', 'ev:health_kept', 4, 'world:medicine/50');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:skeleton', 'bone_count', 'число костей', 206, 1, 'шт', 'обычно у взрослого человека; возможны индивидуальные различия', 'kb', 'world:medicine/50 — OpenStax, Anatomy and Physiology 2e, раздел 7.1'),
  ('obj:blood', 'volume', 'объём крови', 5, 1, 'л', 'примерно у взрослого человека; зависит от размеров тела', 'kb', 'world:medicine/50 — OpenStax, Anatomy and Physiology 2e, раздел 18.1'),
  ('obj:heart', 'pulse_rest', 'частота пульса в покое', 70, 1, 'уд/мин', 'примерное значение для взрослого в покое, не граница нормы', 'kb', 'world:medicine/50 — OpenStax, Anatomy and Physiology 2e, раздел 19.4'),
  ('obj:heart', 'mass', 'масса сердца', 300, 1, 'г', 'примерно у взрослого человека', 'kb', 'world:medicine/50 — OpenStax, Anatomy and Physiology 2e, раздел 19.1'),
  ('obj:lung', 'breathing_rate', 'частота дыхания в покое', 16, 1, 'вдох/мин', 'примерное значение для взрослого в покое, не граница нормы', 'kb', 'world:medicine/50 — OpenStax, Anatomy and Physiology 2e, раздел 22.3'),
  ('obj:sleep', 'duration', 'продолжительность сна', 8, 1, 'ч', 'примерная продолжительность сна взрослого за сутки; потребность индивидуальна', 'kb', 'world:medicine/50 — MedlinePlus, Sleep and Your Health'),
  ('obj:skin', 'area', 'площадь кожи', 2, 1, 'м²', 'примерно у взрослого человека; зависит от размеров тела', 'kb', 'world:medicine/50 — OpenStax, Anatomy and Physiology 2e, раздел 5.1'),
  ('obj:body_temperature', 'typical_temperature', 'температура тела', 37, 1, '°C', 'приблизительное среднее значение; зависит от времени суток и способа измерения', 'kb', 'world:medicine/50 — MedlinePlus, Vital signs'),
  ('obj:brain', 'mass', 'масса мозга', 1400, 1, 'г', 'примерно у взрослого человека; масса индивидуальна', 'kb', 'world:medicine/50 — OpenStax, Anatomy and Physiology 2e, раздел 13.1'),
  ('obj:hand', 'bone_count', 'число костей кисти', 27, 1, 'шт', 'обычно в одной кисти взрослого человека', 'kb', 'world:medicine/50 — OpenStax, Anatomy and Physiology 2e, раздел 8.2');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.medicine', 'obj:sleep', 'world:medicine/50'),
  ('dom:science.medicine', 'obj:daily_routine', 'world:medicine/50'),
  ('dom:science.medicine', 'obj:first_aid', 'world:medicine/50');
