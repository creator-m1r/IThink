-- Слои динамики: бытовые процессы кухни, стирки и сушки.
-- Метка строк: source = 'world:dynamics/dtech/20'. Численные входы изделий задаются сценой.

DELETE FROM rita_process WHERE source = 'world:dynamics/dtech/20';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dtech/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dtech/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dtech/20';
DELETE FROM rita_law WHERE source = 'world:dynamics/dtech/20';
DELETE FROM rita_law_term WHERE source = 'world:dynamics/dtech/20';
DELETE FROM rita_measure WHERE source = 'world:dynamics/dtech/20';

DELETE FROM rita_process_role WHERE process IN (
  'proc:kettle_boiling', 'proc:thermostat_feedback', 'proc:cooking', 'proc:frying',
  'proc:baking', 'proc:freezing_food', 'proc:thawing_food', 'proc:washing',
  'proc:drying_clothes', 'proc:ironing'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:kettle_boiling', 'proc:thermostat_feedback', 'proc:cooking', 'proc:frying',
  'proc:baking', 'proc:freezing_food', 'proc:thawing_food', 'proc:washing',
  'proc:drying_clothes', 'proc:ironing'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:kettle_boiling', 'proc:thermostat_feedback', 'proc:cooking', 'proc:frying',
  'proc:baking', 'proc:freezing_food', 'proc:thawing_food', 'proc:washing',
  'proc:drying_clothes', 'proc:ironing'
);

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:dtech20_heat_capacity', 'нагрев тела', 'T = T + P/C*dt', 'температура растёт на подведённую мощность, делённую на теплоёмкость; учебник общей физики, раздел «Теплота»', 'world:dynamics/dtech/20'),
  ('law:dtech20_balance', 'уравнение баланса', 'q = q + (inflow - outflow)*dt', 'запас меняется на разность притока и оттока; закон сохранения', 'world:dynamics/dtech/20');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:dtech20_heat_capacity', 1, 'obj:temperature', 'T', 'К', 'world:dynamics/dtech/20'),
  ('law:dtech20_balance', 1, 'obj:physical_quantity', 'q', '', 'world:dynamics/dtech/20');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:kettle_boiling', 'кипячение воды в чайнике', 'thermal', 'нагрев воды достигает порога кипения; после порога нагрев отключается термостатом', 'world:dynamics/dtech/20'),
  ('proc:thermostat_feedback', 'обратная связь термостата', 'thermal', 'термостат реагирует на достижение температуры и прекращает нагрев', 'world:dynamics/dtech/20'),
  ('proc:cooking', 'варка продукта', 'thermal', 'продукт нагревается в кипящей жидкости и переходит из сырого состояния в варёное', 'world:dynamics/dtech/20'),
  ('proc:frying', 'жарка продукта', 'thermal', 'продукт получает тепло от нагретой поверхности и становится жареным', 'world:dynamics/dtech/20'),
  ('proc:baking', 'выпечка продукта', 'thermal', 'продукт нагревается горячим воздухом духовки и становится выпеченным', 'world:dynamics/dtech/20'),
  ('proc:freezing_food', 'замораживание продукта', 'phase', 'тепло отводится от продукта, вода в нём переходит в лёд', 'world:dynamics/dtech/20'),
  ('proc:thawing_food', 'размораживание продукта', 'phase', 'тепло поступает к замороженному продукту, лёд в нём переходит в воду', 'world:dynamics/dtech/20'),
  ('proc:washing', 'стирка', 'chemical', 'вода и моющее средство растворяют и уносят загрязнение с ткани', 'world:dynamics/dtech/20'),
  ('proc:drying_clothes', 'сушка белья', 'thermal', 'вода из ткани испаряется и переходит в воздух', 'world:dynamics/dtech/20'),
  ('proc:ironing', 'глажка', 'thermal', 'нагретая подошва утюга размягчает и разглаживает складки ткани', 'world:dynamics/dtech/20');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:kettle_boiling', 'agent', 'obj:device', 'чайник'), ('proc:kettle_boiling', 'object', 'obj:water', 'вода'),
  ('proc:thermostat_feedback', 'agent', 'obj:device', 'термостат'), ('proc:thermostat_feedback', 'object', 'obj:water', 'нагретая вода'),
  ('proc:cooking', 'agent', 'obj:stove', 'плита'), ('proc:cooking', 'object', 'obj:food', 'продукт'),
  ('proc:frying', 'agent', 'obj:stove', 'плита'), ('proc:frying', 'object', 'obj:food', 'продукт'),
  ('proc:baking', 'agent', 'obj:oven', 'духовка'), ('proc:baking', 'object', 'obj:food', 'продукт'),
  ('proc:freezing_food', 'agent', 'obj:fridge', 'морозильник'), ('proc:freezing_food', 'object', 'obj:food', 'продукт'),
  ('proc:thawing_food', 'agent', 'obj:fridge', 'источник тепла'), ('proc:thawing_food', 'object', 'obj:food', 'замороженный продукт'),
  ('proc:washing', 'agent', 'obj:washer', 'стиральная машина'), ('proc:washing', 'object', 'obj:clothing', 'бельё'), ('proc:washing', 'medium', 'obj:soap', 'моющее средство'),
  ('proc:drying_clothes', 'agent', 'obj:air', 'воздух'), ('proc:drying_clothes', 'object', 'obj:clothing', 'мокрое бельё'),
  ('proc:ironing', 'agent', 'obj:clothes_iron', 'утюг'), ('proc:ironing', 'object', 'obj:clothing', 'бельё');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:kettle_boiling', 1, 'object.T', 'object.T + agent.P / object.C * dt', 'К', 'нагрев по мощности и теплоёмкости; учебник общей физики, раздел «Теплота»'),
  ('proc:thermostat_feedback', 1, 'object.T', 'object.T', 'К', 'термостат удерживает температуру после достижения порога; принцип отрицательной обратной связи'),
  ('proc:cooking', 1, 'object.T', 'object.T + agent.P / object.C * dt', 'К', 'нагрев продукта по мощности и теплоёмкости; учебник общей физики, раздел «Теплота»'),
  ('proc:frying', 1, 'object.T', 'object.T + agent.P / object.C * dt', 'К', 'нагрев продукта по мощности и теплоёмкости; учебник общей физики, раздел «Теплота»'),
  ('proc:baking', 1, 'object.T', 'object.T + agent.P / object.C * dt', 'К', 'нагрев продукта по мощности и теплоёмкости; учебник общей физики, раздел «Теплота»'),
  ('proc:freezing_food', 1, 'object.T', 'object.T - agent.Q / object.C * dt', 'К', 'отвод тепла уменьшает температуру; уравнение баланса энергии'),
  ('proc:thawing_food', 1, 'object.T', 'object.T + agent.Q / object.C * dt', 'К', 'подвод тепла увеличивает температуру; уравнение баланса энергии'),
  ('proc:washing', 1, 'object.dirt', 'max(0, object.dirt - agent.rate * dt)', 'кг', 'растворение и вынос загрязнения уменьшают его запас; уравнение баланса'),
  ('proc:drying_clothes', 1, 'object.water', 'max(0, object.water - agent.rate * dt)', 'кг', 'испарение уменьшает запас воды в ткани; уравнение баланса'),
  ('proc:ironing', 1, 'object.wrinkles', 'max(0, object.wrinkles - agent.rate * dt)', '1', 'механическое разглаживание уменьшает условную величину складок');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:kettle_boiling', 1, 'object.T >= object.T_limit', 'object', 'кипит', 'proc:thermostat_feedback', 1, 'вода достигла порога кипения: температура {object.T} К'),
  ('proc:thermostat_feedback', 1, 'object.T >= object.T_limit', 'agent', 'выключен', '', 1, 'термостат отключил нагрев при температуре {object.T} К'),
  ('proc:cooking', 1, 'object.T >= object.T_limit', 'object', 'варёный', '', 1, 'продукт сварился при температуре {object.T} К'),
  ('proc:frying', 1, 'object.T >= object.T_limit', 'object', 'жареный', '', 1, 'продукт прожарился при температуре {object.T} К'),
  ('proc:baking', 1, 'object.T >= object.T_limit', 'object', 'выпеченный', '', 1, 'продукт испёкся при температуре {object.T} К'),
  ('proc:freezing_food', 1, 'object.T <= object.T_limit', 'object', 'замороженный', '', 1, 'продукт заморожен: температура {object.T} К'),
  ('proc:thawing_food', 1, 'object.T >= object.T_limit', 'object', 'размороженный', '', 1, 'продукт разморожен: температура {object.T} К'),
  ('proc:washing', 1, 'object.dirt <= 0', 'object', 'чистое', '', 1, 'грязь растворилась и вымылась'),
  ('proc:drying_clothes', 1, 'object.water <= 0', 'object', 'сухое', '', 1, 'вода испарилась: бельё сухое'),
  ('proc:ironing', 1, 'object.wrinkles <= 0', 'object', 'глаженое', '', 1, 'складки разгладились');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:kettle_boiling', 'is_a', 'proc:a_threshold', 'температура воды переходит порог кипения', 'world:dynamics/dtech/20'),
  ('proc:kettle_boiling', 'is_a', 'proc:a_change', 'нагрев воды', 'world:dynamics/dtech/20'),
  ('proc:kettle_boiling', 'concept', 'obj:boiling', NULL, 'world:dynamics/dtech/20'),
  ('proc:kettle_boiling', 'causes', 'proc:thermostat_feedback', 'достижение порога включает отрицательную обратную связь', 'world:dynamics/dtech/20'),
  ('proc:thermostat_feedback', 'is_a', 'proc:a_feedback', 'результат измерения температуры управляет нагревом', 'world:dynamics/dtech/20'),
  ('proc:cooking', 'is_a', 'proc:a_transformation', 'сырой продукт превращается в варёный', 'world:dynamics/dtech/20'),
  ('proc:cooking', 'concept', 'obj:boiling', NULL, 'world:dynamics/dtech/20'),
  ('proc:frying', 'is_a', 'proc:a_transformation', 'нагрев изменяет продукт', 'world:dynamics/dtech/20'),
  ('proc:frying', 'concept', 'obj:frying', NULL, 'world:dynamics/dtech/20'),
  ('proc:baking', 'is_a', 'proc:a_transformation', 'нагрев изменяет продукт и структуру теста', 'world:dynamics/dtech/20'),
  ('proc:baking', 'concept', 'obj:baking', NULL, 'world:dynamics/dtech/20'),
  ('proc:freezing_food', 'is_a', 'proc:a_phase', 'вода в продукте переходит в твёрдое состояние', 'world:dynamics/dtech/20'),
  ('proc:freezing_food', 'concept', 'obj:freezing', NULL, 'world:dynamics/dtech/20'),
  ('proc:freezing_food', 'opposite', 'proc:thawing_food', NULL, 'world:dynamics/dtech/20'),
  ('proc:thawing_food', 'is_a', 'proc:a_phase', 'лёд в продукте переходит в жидкое состояние', 'world:dynamics/dtech/20'),
  ('proc:thawing_food', 'opposite', 'proc:freezing_food', NULL, 'world:dynamics/dtech/20'),
  ('proc:washing', 'is_a', 'proc:a_depletion', 'запас загрязнения убывает', 'world:dynamics/dtech/20'),
  ('proc:washing', 'causes', 'proc:drying_clothes', 'после стирки мокрое бельё можно сушить', 'world:dynamics/dtech/20'),
  ('proc:drying_clothes', 'is_a', 'proc:a_depletion', 'запас воды в ткани убывает испарением', 'world:dynamics/dtech/20'),
  ('proc:drying_clothes', 'is_a', 'proc:a_transfer', 'вода переходит из ткани в воздух', 'world:dynamics/dtech/20'),
  ('proc:ironing', 'is_a', 'proc:a_change', 'механическое воздействие меняет состояние ткани', 'world:dynamics/dtech/20'),
  ('proc:ironing', 'concept', 'obj:clothes_iron', NULL, 'world:dynamics/dtech/20'),
  ('proc:kettle_boiling', 'law', 'law:dtech20_heat_capacity', NULL, 'world:dynamics/dtech/20'),
  ('proc:cooking', 'law', 'law:dtech20_heat_capacity', NULL, 'world:dynamics/dtech/20'),
  ('proc:frying', 'law', 'law:dtech20_heat_capacity', NULL, 'world:dynamics/dtech/20'),
  ('proc:baking', 'law', 'law:dtech20_heat_capacity', NULL, 'world:dynamics/dtech/20'),
  ('proc:washing', 'law', 'law:dtech20_balance', NULL, 'world:dynamics/dtech/20'),
  ('proc:drying_clothes', 'law', 'law:dtech20_balance', NULL, 'world:dynamics/dtech/20');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:kettle_boiling', 'proc:a_threshold', 'object.q', 'object.T', 'world:dynamics/dtech/20'),
  ('proc:kettle_boiling', 'proc:a_threshold', 'object.q_limit', 'object.T_limit', 'world:dynamics/dtech/20'),
  ('proc:thermostat_feedback', 'proc:a_feedback', 'object.q', 'object.T', 'world:dynamics/dtech/20'),
  ('proc:cooking', 'proc:a_transformation', 'object.q', 'object.T', 'world:dynamics/dtech/20'),
  ('proc:frying', 'proc:a_transformation', 'object.q', 'object.T', 'world:dynamics/dtech/20'),
  ('proc:baking', 'proc:a_transformation', 'object.q', 'object.T', 'world:dynamics/dtech/20'),
  ('proc:freezing_food', 'proc:a_phase', 'object.q', 'object.T', 'world:dynamics/dtech/20'),
  ('proc:thawing_food', 'proc:a_phase', 'object.q', 'object.T', 'world:dynamics/dtech/20'),
  ('proc:washing', 'proc:a_depletion', 'object.q', 'object.dirt', 'world:dynamics/dtech/20'),
  ('proc:drying_clothes', 'proc:a_depletion', 'object.q', 'object.water', 'world:dynamics/dtech/20'),
  ('proc:ironing', 'proc:a_change', 'object.q', 'object.wrinkles', 'world:dynamics/dtech/20');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:food', 'сырой', 'варёный', 'proc:cooking', 'температура продукта достигла порога варки', 'self.T >= self.T_limit', 0, 'world:dynamics/dtech/20'),
  ('obj:food', 'сырой', 'жареный', 'proc:frying', 'температура продукта достигла порога жарки', 'self.T >= self.T_limit', 0, 'world:dynamics/dtech/20'),
  ('obj:food', 'сырой', 'выпеченный', 'proc:baking', 'температура продукта достигла порога выпечки', 'self.T >= self.T_limit', 0, 'world:dynamics/dtech/20'),
  ('obj:food', 'свежий', 'замороженный', 'proc:freezing_food', 'температура продукта достигла порога заморозки', 'self.T <= self.T_limit', 1, 'world:dynamics/dtech/20'),
  ('obj:food', 'замороженный', 'размороженный', 'proc:thawing_food', 'температура продукта достигла порога размораживания', 'self.T >= self.T_limit', 1, 'world:dynamics/dtech/20'),
  ('obj:clothing', 'грязное', 'чистое', 'proc:washing', 'запас загрязнения стал нулевым', 'self.dirt <= 0', 0, 'world:dynamics/dtech/20'),
  ('obj:clothing', 'мокрое', 'сухое', 'proc:drying_clothes', 'запас воды в ткани стал нулевым', 'self.water <= 0', 1, 'world:dynamics/dtech/20'),
  ('obj:clothing', 'со складками', 'глаженое', 'proc:ironing', 'условная величина складок стала нулевой', 'self.wrinkles <= 0', 1, 'world:dynamics/dtech/20');
