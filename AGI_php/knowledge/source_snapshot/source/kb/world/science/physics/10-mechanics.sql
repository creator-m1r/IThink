-- Физика: понятия механики и тепла — сила, движение, скорость, масса, давление, трение, инерция, гравитация,
-- температура, тепло и связанные с ними величины. Метка строк — source = 'world:physics/10'.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: А. В. Перышкин, «Физика. 7 класс»; И. В. Савельев, «Курс общей физики», том 1.

DELETE FROM rita_concept WHERE source = 'world:physics/10';
DELETE FROM rita_relation WHERE source = 'world:physics/10';
DELETE FROM rita_essence WHERE source = 'world:physics/10';
DELETE FROM rita_domain_member WHERE source = 'world:physics/10';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:force', 'object', 'сила', '', '', 'f', 'kb', 'world:physics/10', 'kb', NULL),
  ('obj:motion', 'object', 'движение', '', '', 'n', 'kb', 'world:physics/10', 'kb', NULL),
  ('obj:speed', 'object', 'скорость', '', '', 'f', 'kb', 'world:physics/10', 'kb', NULL),
  ('obj:mass', 'object', 'масса', '', '', 'f', 'kb', 'world:physics/10', 'kb', NULL),
  ('obj:pressure', 'object', 'давление', '', '', 'n', 'kb', 'world:physics/10', 'kb', NULL),
  ('obj:friction', 'object', 'трение', '', '', 'n', 'kb', 'world:physics/10', 'kb', NULL),
  ('obj:inertia', 'object', 'инерция', '', '', 'f', 'kb', 'world:physics/10', 'kb', NULL),
  ('obj:gravity', 'object', 'гравитация', '', '', 'f', 'kb', 'world:physics/10', 'kb', NULL),
  ('obj:temperature', 'object', 'температура', '', '', 'f', 'kb', 'world:physics/10', 'kb', NULL),
  ('obj:heat', 'object', 'тепло', '', '', 'n', 'kb', 'world:physics/10', 'kb', NULL),
  ('obj:acceleration', 'object', 'ускорение', '', '', 'n', 'kb', 'world:physics/10', 'kb', NULL),
  ('obj:density', 'object', 'плотность', '', '', 'f', 'kb', 'world:physics/10', 'kb', NULL),
  ('obj:momentum', 'object', 'импульс', '', '', 'm', 'kb', 'world:physics/10', 'kb', NULL),
  ('obj:wave', 'object', 'волна', '', '', 'f', 'kb', 'world:physics/10', 'kb', NULL),
  ('obj:sound', 'object', 'звук', '', '', 'm', 'kb', 'world:physics/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:force', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:physics/10', 'kb'),
  ('obj:motion', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:physics/10', 'kb'),
  ('obj:speed', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:physics/10', 'kb'),
  ('obj:mass', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:physics/10', 'kb'),
  ('obj:pressure', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:physics/10', 'kb'),
  ('obj:friction', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:physics/10', 'kb'),
  ('obj:inertia', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:physics/10', 'kb'),
  ('obj:gravity', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:physics/10', 'kb'),
  ('obj:temperature', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:physics/10', 'kb'),
  ('obj:heat', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:physics/10', 'kb'),
  ('obj:acceleration', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:physics/10', 'kb'),
  ('obj:density', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:physics/10', 'kb'),
  ('obj:momentum', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:physics/10', 'kb'),
  ('obj:wave', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:physics/10', 'kb'),
  ('obj:sound', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:physics/10', 'kb'),
  ('obj:motion', 'has_quality', 'obj:speed', NULL, 1, 'kb', 'world:physics/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:force', 1, 'essential', 'has_quality', 'obj:motion', 'сила — векторная физическая величина, мера взаимодействия тел, способного изменить их движение или вызвать деформацию', 'world:physics/10'),
  ('obj:force', 2, 'fact', 'fact', '', 'В классической механике равнодействующая сила в один ньютон придаёт телу массой один килограмм ускорение один метр в секунду за секунду.', 'world:physics/10'),
  ('obj:motion', 1, 'essential', 'has_quality', 'obj:speed', 'движение — изменение положения тела относительно других тел с течением времени', 'world:physics/10'),
  ('obj:motion', 2, 'fact', 'fact', '', 'Движение относительно: одно и то же тело может покоиться относительно одного тела и двигаться относительно другого.', 'world:physics/10'),
  ('obj:speed', 1, 'essential', 'has_quality', 'obj:motion', 'скорость — векторная физическая величина, характеризующая быстроту и направление изменения положения тела', 'world:physics/10'),
  ('obj:speed', 2, 'fact', 'fact', '', 'Скорость измеряют в метрах в секунду; свет в пустоте движется со скоростью около трёхсот тысяч километров в секунду.', 'world:physics/10'),
  ('obj:mass', 1, 'essential', 'has_quality', 'obj:inertia', 'масса — физическая величина, характеризующая инертность тела и его участие в гравитационном взаимодействии', 'world:physics/10'),
  ('obj:mass', 2, 'fact', 'fact', '', 'Массу измеряют в килограммах; килограмм — одна из основных единиц Международной системы единиц.', 'world:physics/10'),
  ('obj:pressure', 1, 'essential', 'has_quality', 'obj:force', 'давление — физическая величина, характеризующая действие силы по нормали к поверхности на единицу площади', 'world:physics/10'),
  ('obj:pressure', 2, 'fact', 'fact', '', 'Давление измеряют в паскалях; один паскаль равен одному ньютону на квадратный метр.', 'world:physics/10'),
  ('obj:friction', 1, 'essential', 'has_quality', 'obj:heat', 'трение — взаимодействие соприкасающихся тел, препятствующее их относительному движению или его возникновению', 'world:physics/10'),
  ('obj:friction', 2, 'fact', 'fact', '', 'Смазка часто уменьшает трение между поверхностями.', 'world:physics/10'),
  ('obj:inertia', 1, 'essential', 'has_quality', 'obj:motion', 'инерция — явление сохранения телом постоянной скорости в инерциальной системе отсчёта, когда равнодействующая внешних сил равна нулю', 'world:physics/10'),
  ('obj:inertia', 2, 'fact', 'fact', '', 'Инерция проявляется, когда пассажир при резком торможении наклоняется вперёд.', 'world:physics/10'),
  ('obj:gravity', 1, 'essential', 'has_quality', 'obj:force', 'гравитация — явление притяжения тел друг к другу, самое известное проявление которого — падение тел на Землю', 'world:physics/10'),
  ('obj:gravity', 2, 'fact', 'fact', '', 'Приливы и отливы в океанах связаны с гравитационным действием Луны и Солнца.', 'world:physics/10'),
  ('obj:temperature', 1, 'essential', 'has_quality', 'obj:heat', 'температура — физическая величина, характеризующая степень нагретости тела', 'world:physics/10'),
  ('obj:temperature', 2, 'fact', 'fact', '', 'При нормальном атмосферном давлении температура равновесия чистой воды и льда близка к нулю градусов Цельсия, а температура кипения воды близка к ста градусам Цельсия.', 'world:physics/10'),
  ('obj:heat', 1, 'essential', 'has_quality', 'obj:temperature', 'тепло — энергия, передаваемая при теплообмене вследствие разности температур', 'world:physics/10'),
  ('obj:heat', 2, 'fact', 'fact', '', 'При непосредственном теплообмене энергия самопроизвольно переходит от более нагретого тела к менее нагретому; количество теплоты измеряют в джоулях.', 'world:physics/10'),
  ('obj:acceleration', 1, 'essential', 'has_quality', 'obj:speed', 'ускорение — векторная физическая величина, характеризующая изменение скорости тела за единицу времени', 'world:physics/10'),
  ('obj:acceleration', 2, 'fact', 'fact', '', 'Ускорение свободного падения у поверхности Земли примерно равно девяти целым восьми десятым метра в секунду за секунду.', 'world:physics/10'),
  ('obj:density', 1, 'essential', 'has_quality', 'obj:mass', 'плотность — физическая величина, равная массе единицы объёма вещества', 'world:physics/10'),
  ('obj:density', 2, 'fact', 'fact', '', 'Плотность воды примерно тысяча килограммов на кубический метр, а льда меньше, поэтому лёд плавает.', 'world:physics/10'),
  ('obj:momentum', 1, 'essential', 'has_quality', 'obj:mass', 'импульс — векторная физическая величина, равная в классической механике произведению массы тела на его скорость', 'world:physics/10'),
  ('obj:momentum', 2, 'fact', 'fact', '', 'Суммарный импульс замкнутой системы тел сохраняется.', 'world:physics/10'),
  ('obj:wave', 1, 'essential', 'has_quality', 'obj:motion', 'волна — распространяющееся в пространстве изменение состояния среды или поля', 'world:physics/10'),
  ('obj:wave', 2, 'fact', 'fact', '', 'Волны переносят энергию.', 'world:physics/10'),
  ('obj:sound', 1, 'essential', 'has_quality', 'obj:wave', 'звук — механические колебания, распространяющиеся в упругой среде в виде волн', 'world:physics/10'),
  ('obj:sound', 2, 'fact', 'fact', '', 'Звук не распространяется в вакууме.', 'world:physics/10');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.physics', 'obj:force', 'world:physics/10'),
  ('dom:science.physics', 'obj:motion', 'world:physics/10'),
  ('dom:science.physics', 'obj:speed', 'world:physics/10'),
  ('dom:science.physics', 'obj:mass', 'world:physics/10'),
  ('dom:science.physics', 'obj:pressure', 'world:physics/10'),
  ('dom:science.physics', 'obj:friction', 'world:physics/10'),
  ('dom:science.physics', 'obj:inertia', 'world:physics/10'),
  ('dom:science.physics', 'obj:gravity', 'world:physics/10'),
  ('dom:science.physics', 'obj:temperature', 'world:physics/10'),
  ('dom:science.physics', 'obj:heat', 'world:physics/10'),
  ('dom:science.physics', 'obj:acceleration', 'world:physics/10'),
  ('dom:science.physics', 'obj:density', 'world:physics/10'),
  ('dom:science.physics', 'obj:momentum', 'world:physics/10'),
  ('dom:science.physics', 'obj:wave', 'world:physics/10'),
  ('dom:science.physics', 'obj:sound', 'world:physics/10');

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('тепло', 'gen_sg', 'тепла', NULL);
