-- Слои динамики: обмен веществ и рост.
-- Источники: школьный учебник биологии; Campbell Biology, разделы
-- «Photosynthesis», «Cellular respiration», «Population ecology»;
-- Malthus (1798), Verhulst (1838), Lotka (1925), Volterra (1926).

DELETE FROM rita_concept WHERE source = 'world:dynamics/dbio/20';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dbio/20';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dbio/20';
DELETE FROM rita_process WHERE source = 'world:dynamics/dbio/20';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dbio/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dbio/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dbio/20';
DELETE FROM rita_law WHERE source = 'world:dynamics/dbio/20';
DELETE FROM rita_law_term WHERE source = 'world:dynamics/dbio/20';
DELETE FROM rita_param_sym WHERE sym IN ('rate', 'K', 'flow', 'q', 'attack', 'loss', 'growth');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:respiration', 'object', 'дыхание', '', '', 'n', 'kb', 'world:dynamics/dbio/20', 'kb', NULL),
  ('obj:nutrition', 'object', 'питание', '', '', 'n', 'kb', 'world:dynamics/dbio/20', 'kb', NULL),
  ('obj:digestion', 'object', 'пищеварение', '', '', 'n', 'kb', 'world:dynamics/dbio/20', 'kb', NULL),
  ('obj:logistic_growth', 'object', 'рост', 'логистический', '', 'm', 'kb', 'world:dynamics/dbio/20', 'kb', NULL),
  ('obj:predator_prey', 'object', 'модель', 'хищник-жертва', '', 'f', 'kb', 'world:dynamics/dbio/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:respiration', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dbio/20', 'kb'),
  ('obj:nutrition', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dbio/20', 'kb'),
  ('obj:digestion', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dbio/20', 'kb'),
  ('obj:logistic_growth', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dbio/20', 'kb'),
  ('obj:predator_prey', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dbio/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:respiration', 1, 'essential', 'is_a', 'obj:process', 'дыхание — процесс получения организмом доступной энергии при превращении органического вещества с участием кислорода', 'world:dynamics/dbio/20'),
  ('obj:nutrition', 1, 'essential', 'is_a', 'obj:process', 'питание — процесс получения организмом пищи и веществ, необходимых для энергии, роста и восстановления', 'world:dynamics/dbio/20'),
  ('obj:digestion', 1, 'essential', 'is_a', 'obj:process', 'пищеварение — процесс расщепления пищи до веществ, которые организм может всосать', 'world:dynamics/dbio/20'),
  ('obj:logistic_growth', 1, 'essential', 'is_a', 'obj:process', 'логистический рост — рост численности популяции с замедлением при приближении к ёмкости среды', 'world:dynamics/dbio/20'),
  ('obj:predator_prey', 1, 'essential', 'is_a', 'obj:process', 'модель хищник-жертва — описание совместного изменения численности хищника и жертвы', 'world:dynamics/dbio/20');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:energy_conservation', 'закон сохранения энергии', 'E_in = E_out', 'энергия не возникает и не исчезает, а переходит из одной формы в другую; источник: школьный учебник физики, закон сохранения энергии', 'world:dynamics/dbio/20'),
  ('law:malthus_growth', 'мальтузианский рост', 'dN/dt = r*N', 'при постоянном удельном темпе прироста скорость роста популяции пропорциональна её численности; источник: T. R. Malthus, An Essay on the Principle of Population, 1798', 'world:dynamics/dbio/20'),
  ('law:verhulst_logistic', 'логистический закон роста', 'dN/dt = r*N*(1-N/K)', 'рост ограничивается ёмкостью среды K; источник: P.-F. Verhulst, Notice sur la loi que la population suit dans son accroissement, 1838', 'world:dynamics/dbio/20'),
  ('law:lotka_volterra', 'модель Лотки-Вольтерры', 'dP/dt = gP-aPP; dH/dt = b*a*P*H-lH', 'численности хищника и жертвы связаны потреблением и размножением; источник: A. J. Lotka, 1925; V. Volterra, 1926', 'world:dynamics/dbio/20');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:energy_conservation', 1, 'obj:energy', 'E', 'Дж', 'world:dynamics/dbio/20'),
  ('law:malthus_growth', 1, 'obj:population', 'N', '', 'world:dynamics/dbio/20'),
  ('law:verhulst_logistic', 1, 'obj:population', 'N', '', 'world:dynamics/dbio/20'),
  ('law:lotka_volterra', 1, 'obj:population', 'P', '', 'world:dynamics/dbio/20');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:photosynthesis', 'фотосинтез', 'chemical', 'растение использует энергию света, воду и углекислый газ; энергия света превращается в химическую энергию органического вещества, выделяется кислород', 'world:dynamics/dbio/20'),
  ('proc:respiration', 'дыхание', 'chemical', 'организм получает энергию при превращении органического вещества с участием кислорода; энергия становится доступной для жизнедеятельности', 'world:dynamics/dbio/20'),
  ('proc:nutrition', 'питание', 'life', 'организм получает пищу и вещества, необходимые для энергии, роста и восстановления', 'world:dynamics/dbio/20'),
  ('proc:digestion', 'пищеварение', 'chemical', 'пища механически и химически расщепляется до веществ, которые организм может всосать', 'world:dynamics/dbio/20'),
  ('proc:growth', 'рост организма', 'life', 'организм увеличивает размеры или массу за счёт поступивших веществ и энергии', 'world:dynamics/dbio/20'),
  ('proc:population_exponential', 'экспоненциальный рост популяции', 'life', 'численность популяции растёт пропорционально достигнутой численности при отсутствии ограничивающего предела', 'world:dynamics/dbio/20'),
  ('proc:population_logistic', 'логистический рост популяции', 'life', 'численность популяции растёт с замедлением по мере приближения к ёмкости среды K', 'world:dynamics/dbio/20'),
  ('proc:predator_prey', 'взаимодействие хищника и жертвы', 'life', 'численности хищника и жертвы меняются совместно: потребление уменьшает жертву, доступная жертва поддерживает хищника; возможны колебания', 'world:dynamics/dbio/20');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:photosynthesis', 'agent', 'obj:plant', 'растение'), ('proc:photosynthesis', 'object', 'obj:energy', 'химическая энергия'), ('proc:photosynthesis', 'medium', 'obj:light', 'свет'), ('proc:photosynthesis', 'tool', 'obj:water', 'вода'), ('proc:photosynthesis', 'source', 'obj:carbon_dioxide', 'углекислый газ'),
  ('proc:respiration', 'agent', 'obj:organism', 'организм'), ('proc:respiration', 'object', 'obj:energy', 'доступная энергия'), ('proc:respiration', 'medium', 'obj:oxygen', 'кислород'), ('proc:respiration', 'tool', 'obj:food', 'органическое вещество'),
  ('proc:nutrition', 'agent', 'obj:organism', 'организм'), ('proc:nutrition', 'object', 'obj:food', 'пища'),
  ('proc:digestion', 'agent', 'obj:organism', 'организм'), ('proc:digestion', 'object', 'obj:food', 'пища'), ('proc:digestion', 'medium', 'obj:water', 'вода'),
  ('proc:growth', 'agent', 'obj:organism', 'организм'), ('proc:growth', 'object', 'obj:organism', 'растущий организм'),
  ('proc:population_exponential', 'object', 'obj:population', 'популяция'),
  ('proc:population_logistic', 'object', 'obj:population', 'популяция'), ('proc:population_logistic', 'medium', 'obj:ecosystem', 'среда'),
  ('proc:predator_prey', 'agent', 'obj:predator', 'хищник'), ('proc:predator_prey', 'object', 'obj:animal', 'жертва'), ('proc:predator_prey', 'medium', 'obj:ecosystem', 'экосистема');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:photosynthesis', 1, 'object.q', 'object.q + medium.flow * dt', 'Дж', 'химическая энергия увеличивается на поток энергии света; закон сохранения энергии, источник: школьный учебник физики'),
  ('proc:respiration', 1, 'object.q', 'object.q + medium.flow * dt', 'Дж', 'доступная энергия увеличивается на поток энергии дыхания; закон сохранения энергии, источник: школьный учебник биологии'),
  ('proc:growth', 1, 'object.q', 'object.q + object.rate * object.q * dt', '', 'прирост организма пропорционален достигнутой величине как форма роста; источник: Campbell Biology, раздел Growth'),
  ('proc:population_exponential', 1, 'object.q', 'object.q + object.rate * object.q * dt', '', 'экспоненциальный рост: dN/dt = r*N, закон Мальтуса, источник: Malthus, 1798'),
  ('proc:population_logistic', 1, 'object.q', 'object.q + object.rate * object.q * (1 - object.q / object.K) * dt', '', 'логистический рост: dN/dt = r*N*(1-N/K), закон Ферхюльста, источник: Verhulst, 1838'),
  ('proc:predator_prey', 1, 'agent.q', 'agent.q + (agent.growth * agent.q - agent.attack * agent.q * object.q) * dt', '', 'численность хищника: рост поддерживается жертвой и уменьшается без неё; модель Лотки-Вольтерры, источник: Lotka, 1925; Volterra, 1926'),
  ('proc:predator_prey', 2, 'object.q', 'object.q + (object.growth * object.q - object.loss * agent.q * object.q) * dt', '', 'численность жертвы: собственный рост уменьшается потреблением хищника; модель Лотки-Вольтерры, источник: Lotka, 1925; Volterra, 1926');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:population_logistic', 1, 'object.q >= object.K', 'object', 'достигла ёмкости среды', '', 1, 'популяция достигла ёмкости среды {object.K}'),
  ('proc:predator_prey', 1, 'object.q <= 0', 'object', 'жертва исчезла', '', 1, 'численность жертвы достигла нуля');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:photosynthesis', 'is_a', 'proc:a_transformation', 'световая энергия превращается в химическую', 'world:dynamics/dbio/20'),
  ('proc:photosynthesis', 'concept', 'obj:photosynthesis', NULL, 'world:dynamics/dbio/20'),
  ('proc:photosynthesis', 'law', 'law:energy_conservation', NULL, 'world:dynamics/dbio/20'),
  ('proc:photosynthesis', 'enables', 'proc:growth', 'образованные органические вещества поддерживают рост', 'world:dynamics/dbio/20'),
  ('proc:respiration', 'is_a', 'proc:a_transformation', 'химическая энергия становится доступной организму', 'world:dynamics/dbio/20'),
  ('proc:respiration', 'concept', 'obj:respiration', NULL, 'world:dynamics/dbio/20'),
  ('proc:respiration', 'opposite', 'proc:photosynthesis', 'энергия запасается при фотосинтезе и высвобождается при дыхании', 'world:dynamics/dbio/20'),
  ('proc:respiration', 'law', 'law:energy_conservation', NULL, 'world:dynamics/dbio/20'),
  ('proc:nutrition', 'is_a', 'proc:a_transfer', 'вещества переходят из пищи к организму', 'world:dynamics/dbio/20'),
  ('proc:nutrition', 'concept', 'obj:nutrition', NULL, 'world:dynamics/dbio/20'),
  ('proc:nutrition', 'enables', 'proc:growth', 'питание поставляет вещество для роста', 'world:dynamics/dbio/20'),
  ('proc:digestion', 'is_a', 'proc:a_transformation', 'пища превращается в усваиваемые вещества', 'world:dynamics/dbio/20'),
  ('proc:digestion', 'concept', 'obj:digestion', NULL, 'world:dynamics/dbio/20'),
  ('proc:digestion', 'enables', 'proc:nutrition', 'переваривание делает вещества доступными организму', 'world:dynamics/dbio/20'),
  ('proc:growth', 'is_a', 'proc:a_growth', NULL, 'world:dynamics/dbio/20'),
  ('proc:growth', 'concept', 'obj:growth', NULL, 'world:dynamics/dbio/20'),
  ('proc:population_exponential', 'is_a', 'proc:a_growth', NULL, 'world:dynamics/dbio/20'),
  ('proc:population_exponential', 'concept', 'obj:population_growth', NULL, 'world:dynamics/dbio/20'),
  ('proc:population_exponential', 'law', 'law:malthus_growth', NULL, 'world:dynamics/dbio/20'),
  ('proc:population_logistic', 'is_a', 'proc:a_growth', NULL, 'world:dynamics/dbio/20'),
  ('proc:population_logistic', 'concept', 'obj:logistic_growth', NULL, 'world:dynamics/dbio/20'),
  ('proc:population_logistic', 'law', 'law:verhulst_logistic', NULL, 'world:dynamics/dbio/20'),
  ('proc:population_logistic', 'enables', 'proc:predator_prey', 'ёмкость среды задаёт ограничение для взаимодействующих популяций', 'world:dynamics/dbio/20'),
  ('proc:predator_prey', 'is_a', 'proc:a_interaction', NULL, 'world:dynamics/dbio/20'),
  ('proc:predator_prey', 'concept', 'obj:predator_prey', NULL, 'world:dynamics/dbio/20'),
  ('proc:predator_prey', 'law', 'law:lotka_volterra', NULL, 'world:dynamics/dbio/20'),
  ('proc:predator_prey', 'causes', 'proc:population_logistic', 'изменение численности связано с ограничением среды', 'world:dynamics/dbio/20');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:photosynthesis', 'proc:a_transformation', 'object.q', 'object.q', 'world:dynamics/dbio/20'),
  ('proc:respiration', 'proc:a_transformation', 'object.q', 'object.q', 'world:dynamics/dbio/20'),
  ('proc:growth', 'proc:a_growth', 'object.q', 'object.q', 'world:dynamics/dbio/20'),
  ('proc:population_exponential', 'proc:a_growth', 'object.q', 'object.q', 'world:dynamics/dbio/20'),
  ('proc:population_logistic', 'proc:a_growth', 'object.q', 'object.q', 'world:dynamics/dbio/20'),
  ('proc:population_logistic', 'proc:a_growth', 'object.q_limit', 'object.K', 'world:dynamics/dbio/20'),
  ('proc:predator_prey', 'proc:a_interaction', 'object.q', 'object.q', 'world:dynamics/dbio/20');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:plant', 'нерастущий', 'растущий', 'proc:growth', 'организм получает достаточно вещества и энергии для прироста', '', 0, 'world:dynamics/dbio/20'),
  ('obj:organism', 'голодный', 'насыщенный', 'proc:nutrition', 'организм получил пищу и усвоил её вещества', '', 1, 'world:dynamics/dbio/20'),
  ('obj:population', 'растущая', 'ограниченная', 'proc:population_logistic', 'численность приблизилась к ёмкости среды', 'self.q >= self.K', 1, 'world:dynamics/dbio/20');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('rate', 'growth_rate', 'удельный темп роста', '1/с', 1),
  ('K', 'carrying_capacity', 'ёмкость среды', '', 1),
  ('flow', 'energy_flow', 'поток энергии', 'Дж/с', 1),
  ('q', 'quantity', 'изменяемая величина', '', 1),
  ('attack', 'predation_rate', 'коэффициент потребления', '1/(особь·с)', 1),
  ('loss', 'predation_loss_rate', 'коэффициент потерь жертвы', '1/(особь·с)', 1),
  ('growth', 'prey_growth_rate', 'темп роста популяции', '1/с', 1);
