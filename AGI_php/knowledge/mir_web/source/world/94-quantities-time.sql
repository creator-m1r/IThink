-- Рита: сеть величин и устройство времени (Rita/docs/25-MIND.md, раздел 4.12).
--   законы — связи между величинами: «сила равна произведению массы тела на его ускорение» (rita_law, rita_law_term);
--   время — из чего складывается (в сутках 24 часа) и что за чем следует (за зимой — весна; связь next).
-- Пишет руководитель: законы связывают понятия физики, время — понятия мира идей и истории.
-- Источники: А. В. Перышкин, «Физика. 7–9 классы»; Г. Я. Мякишев, «Физика. 10 класс»; Большая российская
-- энциклопедия, статьи «Время», «Календарь», «Каменный век», «Средние века».

DELETE FROM rita_rel_type WHERE id = 'next';
DELETE FROM rita_concept WHERE source = 'world:quantities';
DELETE FROM rita_relation WHERE source = 'world:quantities';
DELETE FROM rita_essence WHERE source = 'world:quantities';
DELETE FROM rita_domain_member WHERE source = 'world:quantities';
DELETE FROM rita_law_term WHERE source = 'world:quantities';
DELETE FROM rita_law WHERE source = 'world:quantities';
DELETE FROM rita_wordform_exception WHERE note_ru = 'world:quantities';
DELETE FROM rita_si_unit;

REPLACE INTO rita_rel_type (id, ord, inherit, transitive, title_ru, note_ru) VALUES
  ('next', 19, 0, 0, 'следует за', 'Смена по порядку: за зимой — весна, за бронзовым веком — железный.');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:path_length', 'object', 'путь', '', '', 'm', 'kb', 'world:quantities', 'kb', NULL),
  ('obj:power', 'object', 'мощность', '', '', 'f', 'kb', 'world:quantities', 'kb', NULL),
  ('obj:mech_work', 'object', 'работа', 'механический', '', 'f', 'kb', 'world:quantities', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:path_length', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:quantities', 'kb'),
  ('obj:power', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:quantities', 'kb'),
  ('obj:mech_work', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:quantities', 'kb'),
  -- Из чего складывается время: точные календарные отношения.
  ('obj:year', 'has_part', 'obj:month', 12, 1, 'kb', 'world:quantities', 'kb'),
  ('obj:year', 'has_part', 'obj:season', 4, 2, 'kb', 'world:quantities', 'kb'),
  ('obj:week', 'has_part', 'obj:day', 7, 1, 'kb', 'world:quantities', 'kb'),
  ('obj:day', 'has_part', 'obj:hour', 24, 1, 'kb', 'world:quantities', 'kb'),
  ('obj:hour', 'has_part', 'obj:minute', 60, 1, 'kb', 'world:quantities', 'kb'),
  -- Что за чем следует.
  ('obj:winter', 'next', 'obj:spring', NULL, 1, 'kb', 'world:quantities', 'kb'),
  ('obj:spring', 'next', 'obj:summer', NULL, 1, 'kb', 'world:quantities', 'kb'),
  ('obj:summer', 'next', 'obj:autumn', NULL, 1, 'kb', 'world:quantities', 'kb'),
  ('obj:autumn', 'next', 'obj:winter', NULL, 1, 'kb', 'world:quantities', 'kb'),
  ('obj:morning', 'next', 'obj:evening', NULL, 1, 'kb', 'world:quantities', 'kb'),
  ('obj:evening', 'next', 'obj:night', NULL, 1, 'kb', 'world:quantities', 'kb'),
  ('obj:night', 'next', 'obj:morning', NULL, 1, 'kb', 'world:quantities', 'kb'),
  ('obj:stone_age', 'next', 'obj:bronze_age', NULL, 1, 'kb', 'world:quantities', 'kb'),
  ('obj:bronze_age', 'next', 'obj:iron_age', NULL, 1, 'kb', 'world:quantities', 'kb'),
  ('obj:ancient_world', 'next', 'obj:middle_ages', NULL, 1, 'kb', 'world:quantities', 'kb'),
  ('obj:middle_ages', 'next', 'obj:modern_times', NULL, 1, 'kb', 'world:quantities', 'kb'),
  ('obj:modern_times', 'next', 'obj:contemporary', NULL, 1, 'kb', 'world:quantities', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:path_length', 1, 'essential', 'is_a', 'obj:physical_quantity', 'путь — длина линии, по которой двигалось тело; измеряют в метрах', 'world:quantities'),
  ('obj:power', 1, 'essential', 'is_a', 'obj:physical_quantity', 'мощность — быстрота совершения работы; измеряют в ваттах', 'world:quantities'),
  ('obj:mech_work', 1, 'essential', 'is_a', 'obj:physical_quantity', 'механическая работа — мера действия силы, которая перемещает тело; измеряют в джоулях', 'world:quantities');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.physics', 'obj:path_length', 'world:quantities'),
  ('dom:science.physics', 'obj:power', 'world:quantities'),
  ('dom:science.physics', 'obj:mech_work', 'world:quantities');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:newton2', 'второй закон Ньютона', 'F = m*a', 'сила равна произведению массы тела на его ускорение', 'world:quantities'),
  ('law:density', 'определение плотности', 'rho = m/V', 'плотность равна массе, делённой на объём', 'world:quantities'),
  ('law:speed', 'определение скорости', 'v = s/t', 'скорость равна пройденному пути, делённому на время', 'world:quantities'),
  ('law:pressure', 'определение давления', 'p = F/S', 'давление равно силе, делённой на площадь, на которую она действует', 'world:quantities'),
  ('law:momentum', 'определение импульса', 'p = m*v', 'импульс равен произведению массы на скорость', 'world:quantities'),
  ('law:kinetic', 'кинетическая энергия', 'E = m*v^2/2', 'кинетическая энергия равна половине произведения массы на квадрат скорости', 'world:quantities'),
  ('law:ohm', 'закон Ома', 'I = U/R', 'сила тока равна напряжению, делённому на сопротивление', 'world:quantities'),
  ('law:work', 'механическая работа', 'A = F*s', 'работа равна силе, умноженной на пройденный путь', 'world:quantities'),
  ('law:power', 'определение мощности', 'N = A/t', 'мощность равна работе, делённой на время', 'world:quantities'),
  ('law:gravity', 'сила тяжести', 'F = m*g', 'сила тяжести равна массе тела, умноженной на ускорение свободного падения', 'world:quantities');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:newton2', 1, 'obj:force', 'F', 'Н', 'world:quantities'), ('law:newton2', 2, 'obj:mass', 'm', 'кг', 'world:quantities'), ('law:newton2', 3, 'obj:acceleration', 'a', 'м/с²', 'world:quantities'),
  ('law:density', 1, 'obj:density', 'rho', 'кг/м³', 'world:quantities'), ('law:density', 2, 'obj:mass', 'm', 'кг', 'world:quantities'), ('law:density', 3, 'obj:volume', 'V', 'м³', 'world:quantities'),
  ('law:speed', 1, 'obj:speed', 'v', 'м/с', 'world:quantities'), ('law:speed', 2, 'obj:path_length', 's', 'м', 'world:quantities'), ('law:speed', 3, 'obj:time', 't', 'с', 'world:quantities'),
  ('law:pressure', 1, 'obj:pressure', 'p', 'Па', 'world:quantities'), ('law:pressure', 2, 'obj:force', 'F', 'Н', 'world:quantities'), ('law:pressure', 3, 'obj:area', 'S', 'м²', 'world:quantities'),
  ('law:momentum', 1, 'obj:momentum', 'p', 'кг·м/с', 'world:quantities'), ('law:momentum', 2, 'obj:mass', 'm', 'кг', 'world:quantities'), ('law:momentum', 3, 'obj:speed', 'v', 'м/с', 'world:quantities'),
  ('law:kinetic', 1, 'obj:energy', 'E', 'Дж', 'world:quantities'), ('law:kinetic', 2, 'obj:mass', 'm', 'кг', 'world:quantities'), ('law:kinetic', 3, 'obj:speed', 'v', 'м/с', 'world:quantities'),
  ('law:ohm', 1, 'obj:current_strength', 'I', 'А', 'world:quantities'), ('law:ohm', 2, 'obj:voltage', 'U', 'В', 'world:quantities'), ('law:ohm', 3, 'obj:resistance', 'R', 'Ом', 'world:quantities'),
  ('law:work', 1, 'obj:mech_work', 'A', 'Дж', 'world:quantities'), ('law:work', 2, 'obj:force', 'F', 'Н', 'world:quantities'), ('law:work', 3, 'obj:path_length', 's', 'м', 'world:quantities'),
  ('law:gravity', 1, 'obj:force', 'F', 'Н', 'world:quantities'), ('law:gravity', 2, 'obj:mass', 'm', 'кг', 'world:quantities'), ('law:gravity', 3, 'obj:gravity', 'g', 'м/с²', 'world:quantities'),
  ('law:power', 1, 'obj:power', 'N', 'Вт', 'world:quantities'), ('law:power', 2, 'obj:mech_work', 'A', 'Дж', 'world:quantities'), ('law:power', 3, 'obj:time', 't', 'с', 'world:quantities');

-- Путь — особое склонение: пути, путём.
REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('путь', 'gen_sg', 'пути', 'world:quantities'),
  ('путь', 'dat_sg', 'пути', 'world:quantities'),
  ('путь', 'prep_sg', 'пути', 'world:quantities'),
  ('путь', 'ins_sg', 'путём', 'world:quantities');

-- Единицы для вычислений по законам (RitaCalc): запись → единица СИ, множитель num/den.
REPLACE INTO rita_si_unit (form, base, num, den) VALUES
  ('Н', 'Н', 1, 1),
  ('ньютон', 'Н', 1, 1),
  ('ньютона', 'Н', 1, 1),
  ('ньютонов', 'Н', 1, 1),
  ('кН', 'Н', 1000, 1),
  ('кг', 'кг', 1, 1),
  ('килограмм', 'кг', 1, 1),
  ('килограмма', 'кг', 1, 1),
  ('килограммов', 'кг', 1, 1),
  ('г', 'кг', 1, 1000),
  ('грамм', 'кг', 1, 1000),
  ('граммов', 'кг', 1, 1000),
  ('т', 'кг', 1000, 1),
  ('тонн', 'кг', 1000, 1),
  ('тонны', 'кг', 1000, 1),
  ('м', 'м', 1, 1),
  ('метр', 'м', 1, 1),
  ('метра', 'м', 1, 1),
  ('метров', 'м', 1, 1),
  ('см', 'м', 1, 100),
  ('мм', 'м', 1, 1000),
  ('км', 'м', 1000, 1),
  ('километров', 'м', 1000, 1),
  ('километра', 'м', 1000, 1),
  ('с', 'с', 1, 1),
  ('секунд', 'с', 1, 1),
  ('секунды', 'с', 1, 1),
  ('секунду', 'с', 1, 1),
  ('мин', 'с', 60, 1),
  ('минут', 'с', 60, 1),
  ('минуты', 'с', 60, 1),
  ('ч', 'с', 3600, 1),
  ('час', 'с', 3600, 1),
  ('часа', 'с', 3600, 1),
  ('часов', 'с', 3600, 1),
  ('м/с', 'м/с', 1, 1),
  ('км/ч', 'м/с', 5, 18),
  ('м/с²', 'м/с²', 1, 1),
  ('м²', 'м²', 1, 1),
  ('см²', 'м²', 1, 10000),
  ('мм²', 'м²', 1, 1000000),
  ('м³', 'м³', 1, 1),
  ('см³', 'м³', 1, 1000000),
  ('л', 'м³', 1, 1000),
  ('литров', 'м³', 1, 1000),
  ('литра', 'м³', 1, 1000),
  ('кг/м³', 'кг/м³', 1, 1),
  ('г/см³', 'кг/м³', 1000, 1),
  ('Па', 'Па', 1, 1),
  ('кПа', 'Па', 1000, 1),
  ('МПа', 'Па', 1000000, 1),
  ('В', 'В', 1, 1),
  ('вольт', 'В', 1, 1),
  ('А', 'А', 1, 1),
  ('ампер', 'А', 1, 1),
  ('Ом', 'Ом', 1, 1),
  ('ом', 'Ом', 1, 1),
  ('Дж', 'Дж', 1, 1),
  ('кДж', 'Дж', 1000, 1),
  ('Вт', 'Вт', 1, 1),
  ('кВт', 'Вт', 1000, 1),
  -- Внесистемные единицы: множитель к СИ — точной дробью. Единицы со смещением (градус Цельсия, Фаренгейт) сюда
  -- не годятся: множителя мало, нужен сдвиг — их разбор пока не поддерживается.
  ('кгс', 'Н', 196133, 20000),          -- килограмм-сила: 9,80665 Н точно
  ('килограмм-сила', 'Н', 196133, 20000),
  ('килограмм-силы', 'Н', 196133, 20000),
  ('атм', 'Па', 101325, 1),             -- физическая атмосфера, точно
  ('атмосфера', 'Па', 101325, 1),
  ('атмосферы', 'Па', 101325, 1),
  ('бар', 'Па', 100000, 1),
  ('мбар', 'Па', 100, 1),
  ('дюйм', 'м', 127, 5000),             -- 25,4 мм точно
  ('дюйма', 'м', 127, 5000),
  ('дюймов', 'м', 127, 5000),
  ('фут', 'м', 381, 1250),              -- 304,8 мм точно
  ('фута', 'м', 381, 1250),
  ('футов', 'м', 381, 1250),
  ('миля', 'м', 201168, 125),           -- 1609,344 м точно
  ('мили', 'м', 201168, 125),
  ('миль', 'м', 201168, 125),
  ('узел', 'м/с', 463, 900),            -- морская миля в час: 1852/3600
  ('узла', 'м/с', 463, 900),
  ('узлов', 'м/с', 463, 900),
  ('фунт', 'кг', 45359237, 100000000),  -- фунт массы, точно
  ('фунта', 'кг', 45359237, 100000000),
  ('фунтов', 'кг', 45359237, 100000000);
