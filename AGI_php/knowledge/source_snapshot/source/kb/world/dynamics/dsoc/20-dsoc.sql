-- Динамика распространения и роста в обществе.
-- Источник строк: world:dynamics/dsoc/20. Коэффициенты сцен задаются явно через --set.

DELETE FROM rita_process WHERE source = 'world:dynamics/dsoc/20';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dsoc/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dsoc/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dsoc/20';
DELETE FROM rita_concept WHERE source = 'world:dynamics/dsoc/20';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dsoc/20';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dsoc/20';
DELETE FROM rita_law WHERE source = 'world:dynamics/dsoc/20';

DELETE FROM rita_process_role WHERE process IN (
  'proc:rumor_spread', 'proc:news_spread', 'proc:fashion_spread',
  'proc:epidemic_sir', 'proc:sir_infection', 'proc:sir_recovery',
  'proc:population_growth', 'proc:city_growth', 'proc:deposit_compounding'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:epidemic_sir', 'proc:population_growth', 'proc:city_growth', 'proc:deposit_compounding'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:epidemic_sir', 'proc:population_growth', 'proc:city_growth', 'proc:deposit_compounding'
);

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:fashion', 'object', 'мода', '', '', 'f', 'kb', 'world:dynamics/dsoc/20', 'world:dynamics/dsoc/20', 'мода — распространённый в обществе образец одежды, поведения или вкуса');
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:fashion', 'is_a', 'obj:information', NULL, 1, 'kb', 'world:dynamics/dsoc/20', 'kb');
REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:fashion', 1, 'essential', 'is_a', 'obj:information', 'мода — образец одежды, поведения или вкуса, распространённый в обществе', 'world:dynamics/dsoc/20');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:sir', 'модель эпидемии SIR', 'dS/dt = -beta*S*I; dI/dt = beta*S*I-gamma*I; dR/dt = gamma*I', 'модель восприимчивых, заражённых и выздоровевших; Kermack и McKendrick, 1927, A Contribution to the Mathematical Theory of Epidemics', 'world:dynamics/dsoc/20'),
  ('law:population_growth', 'экспоненциальный рост', 'dq/dt = rate*q', 'прирост пропорционален достигнутой величине; Мальтус, 1798, An Essay on the Principle of Population', 'world:dynamics/dsoc/20'),
  ('law:compound_interest', 'сложные проценты', 'q(t+dt) = q(t) + rate*q(t)*dt', 'непрерывная форма сложного процентного роста; правило процента применяется к уже достигнутой сумме', 'world:dynamics/dsoc/20');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:rumor_spread', 'распространение слуха', 'social', 'слух передаётся от человека к человеку и расходится по социальной среде', 'world:dynamics/dsoc/20'),
  ('proc:news_spread', 'распространение новости', 'social', 'новость передаётся между людьми и каналами связи по социальной среде', 'world:dynamics/dsoc/20'),
  ('proc:fashion_spread', 'распространение моды', 'social', 'образец одежды, поведения или вкуса принимается людьми и распространяется в обществе', 'world:dynamics/dsoc/20'),
  ('proc:epidemic_sir', 'эпидемия по модели SIR', 'social', 'население разделено на восприимчивых, заражённых и выздоровевших; заражение переводит восприимчивых в заражённые, выздоровление — заражённых в выздоровевших', 'world:dynamics/dsoc/20'),
  ('proc:sir_infection', 'заражение', 'social', 'стадия эпидемии: восприимчивые становятся заражёнными', 'world:dynamics/dsoc/20'),
  ('proc:sir_recovery', 'выздоровление', 'life', 'стадия эпидемии: заражённые становятся выздоровевшими', 'world:dynamics/dsoc/20'),
  ('proc:population_growth', 'рост населения', 'social', 'численность населения увеличивается; конкретные темпы зависят от рождений, смертей и переселений', 'world:dynamics/dsoc/20'),
  ('proc:city_growth', 'рост города', 'social', 'город увеличивает население и освоенную городскую среду', 'world:dynamics/dsoc/20'),
  ('proc:deposit_compounding', 'начисление сложных процентов по вкладу', 'social', 'сумма вклада растёт, потому что процент начисляется на уже увеличенную сумму', 'world:dynamics/dsoc/20');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:rumor_spread', 'agent', 'obj:human', 'передающий человек'), ('proc:rumor_spread', 'object', 'obj:rumor', 'слух'), ('proc:rumor_spread', 'medium', 'obj:society', 'общество'),
  ('proc:news_spread', 'agent', 'obj:human', 'передающий человек'), ('proc:news_spread', 'object', 'obj:news', 'новость'), ('proc:news_spread', 'medium', 'obj:society', 'общество'),
  ('proc:fashion_spread', 'agent', 'obj:human', 'человек, принимающий образец'), ('proc:fashion_spread', 'object', 'obj:fashion', 'мода'), ('proc:fashion_spread', 'medium', 'obj:society', 'общество'),
  ('proc:epidemic_sir', 'object', 'obj:population', 'популяция модели'), ('proc:epidemic_sir', 'susceptible', 'obj:population', 'восприимчивые'), ('proc:epidemic_sir', 'infected', 'obj:population', 'заражённые'), ('proc:epidemic_sir', 'recovered', 'obj:population', 'выздоровевшие'), ('proc:epidemic_sir', 'medium', 'obj:society', 'общество'),
  ('proc:sir_infection', 'object', 'obj:population', 'восприимчивые'), ('proc:sir_recovery', 'object', 'obj:population', 'заражённые'),
  ('proc:population_growth', 'object', 'obj:population', 'население'),
  ('proc:city_growth', 'object', 'obj:city_population', 'городское население'),
  ('proc:deposit_compounding', 'object', 'obj:deposit', 'вклад');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:epidemic_sir', 1, 'susceptible.S', 'susceptible.S - object.rate * susceptible.S * infected.I * dt', 'чел.', 'число восприимчивых убывает из-за контакта с заражёнными; закон SIR, Kermack и McKendrick, 1927'),
  ('proc:epidemic_sir', 2, 'infected.I', 'infected.I + object.rate * susceptible.S * infected.I * dt - object.recovery * infected.I * dt', 'чел.', 'число заражённых получает новые заражения и теряет выздоровевших; закон SIR, Kermack и McKendrick, 1927'),
  ('proc:epidemic_sir', 3, 'recovered.R', 'recovered.R + object.recovery * infected.I * dt', 'чел.', 'число выздоровевших растёт за счёт выздоровления заражённых; закон SIR, Kermack и McKendrick, 1927'),
  ('proc:population_growth', 1, 'object.q', 'object.q + object.rate * object.q * dt', 'чел.', 'экспоненциальная форма роста: прирост пропорционален численности; Мальтус, 1798'),
  ('proc:city_growth', 1, 'object.q', 'object.q + object.rate * object.q * dt', 'чел.', 'экспоненциальная форма роста численности городской популяции; Мальтус, 1798 как абстрактная модель'),
  ('proc:deposit_compounding', 1, 'object.q', 'object.q + object.rate * object.q * dt', 'руб.', 'непрерывная форма сложного процентного роста; правило сложных процентов');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:epidemic_sir', 1, 'infected.I <= 0', 'infected', 'заражение прекращено', '', 1, 'заражённых не осталось'),
  ('proc:population_growth', 1, 'object.q >= object.q_limit', 'object', 'достигло предела', '', 1, 'численность достигла {object.q}'),
  ('proc:city_growth', 1, 'object.q >= object.q_limit', 'object', 'достигло предела', '', 1, 'городское население достигло {object.q}'),
  ('proc:deposit_compounding', 1, 'object.q >= object.q_limit', 'object', 'достигло цели', '', 1, 'сумма вклада достигла {object.q}');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:rumor_spread', 'is_a', 'proc:a_spread', 'слух распространяется по социальной среде', 'world:dynamics/dsoc/20'),
  ('proc:rumor_spread', 'concept', 'obj:rumor', NULL, 'world:dynamics/dsoc/20'),
  ('proc:news_spread', 'is_a', 'proc:a_spread', 'новость распространяется по социальной среде', 'world:dynamics/dsoc/20'),
  ('proc:news_spread', 'concept', 'obj:news', NULL, 'world:dynamics/dsoc/20'),
  ('proc:fashion_spread', 'is_a', 'proc:a_spread', 'мода распространяется через принятие образца людьми', 'world:dynamics/dsoc/20'),
  ('proc:fashion_spread', 'concept', 'obj:fashion', NULL, 'world:dynamics/dsoc/20'),
  ('proc:epidemic_sir', 'is_a', 'proc:a_spread', 'инфекция распространяется по населению', 'world:dynamics/dsoc/20'),
  ('proc:epidemic_sir', 'is_a', 'proc:a_feedback', 'число заражённых влияет на новые заражения', 'world:dynamics/dsoc/20'),
  ('proc:epidemic_sir', 'concept', 'obj:population', NULL, 'world:dynamics/dsoc/20'),
  ('proc:epidemic_sir', 'law', 'law:sir', 'модель SIR', 'world:dynamics/dsoc/20'),
  ('proc:sir_infection', 'is_a', 'proc:a_spread', NULL, 'world:dynamics/dsoc/20'),
  ('proc:sir_infection', 'part_of', 'proc:epidemic_sir', 'заражение — стадия эпидемии', 'world:dynamics/dsoc/20'),
  ('proc:sir_recovery', 'is_a', 'proc:a_change', NULL, 'world:dynamics/dsoc/20'),
  ('proc:sir_recovery', 'part_of', 'proc:epidemic_sir', 'выздоровление — стадия эпидемии', 'world:dynamics/dsoc/20'),
  ('proc:population_growth', 'is_a', 'proc:a_growth', 'рост численности населения', 'world:dynamics/dsoc/20'),
  ('proc:population_growth', 'concept', 'obj:population', NULL, 'world:dynamics/dsoc/20'),
  ('proc:population_growth', 'law', 'law:population_growth', 'абстрактная модель роста Мальтуса', 'world:dynamics/dsoc/20'),
  ('proc:city_growth', 'is_a', 'proc:a_growth', 'рост городского населения', 'world:dynamics/dsoc/20'),
  ('proc:city_growth', 'concept', 'obj:city_population', NULL, 'world:dynamics/dsoc/20'),
  ('proc:city_growth', 'causes', 'proc:population_growth', 'рост города включает рост его населения', 'world:dynamics/dsoc/20'),
  ('proc:deposit_compounding', 'is_a', 'proc:a_growth', 'рост суммы вклада сложными процентами', 'world:dynamics/dsoc/20'),
  ('proc:deposit_compounding', 'concept', 'obj:deposit', NULL, 'world:dynamics/dsoc/20'),
  ('proc:deposit_compounding', 'law', 'law:compound_interest', 'правило сложных процентов', 'world:dynamics/dsoc/20');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:epidemic_sir', 'proc:a_spread', 'object.q', 'infected.I', 'world:dynamics/dsoc/20'),
  ('proc:epidemic_sir', 'proc:a_spread', 'object.flow', 'object.rate', 'world:dynamics/dsoc/20'),
  ('proc:population_growth', 'proc:a_growth', 'object.q', 'object.q', 'world:dynamics/dsoc/20'),
  ('proc:population_growth', 'proc:a_growth', 'object.rate', 'object.rate', 'world:dynamics/dsoc/20'),
  ('proc:city_growth', 'proc:a_growth', 'object.q', 'object.q', 'world:dynamics/dsoc/20'),
  ('proc:city_growth', 'proc:a_growth', 'object.rate', 'object.rate', 'world:dynamics/dsoc/20'),
  ('proc:deposit_compounding', 'proc:a_growth', 'object.q', 'object.q', 'world:dynamics/dsoc/20'),
  ('proc:deposit_compounding', 'proc:a_growth', 'object.rate', 'object.rate', 'world:dynamics/dsoc/20');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:population', 'восприимчивые', 'заражённые', 'proc:sir_infection', 'восприимчивые вступили в контакт с заражёнными', 'self.S > 0 and exec.g >= 0', 0, 'world:dynamics/dsoc/20'),
  ('obj:population', 'заражённые', 'выздоровевшие', 'proc:sir_recovery', 'заражённые выздоровели', 'self.I > 0 and exec.g >= 0', 0, 'world:dynamics/dsoc/20');

REPLACE INTO rita_process_verb (process, verb) VALUES
  ('proc:rumor_spread', 'распространяться'), ('proc:rumor_spread', 'распространиться'),
  ('proc:news_spread', 'распространяться'), ('proc:news_spread', 'передаваться'),
  ('proc:fashion_spread', 'входить'), ('proc:fashion_spread', 'распространяться'),
  ('proc:epidemic_sir', 'заражать'), ('proc:epidemic_sir', 'заражаться'),
  ('proc:population_growth', 'расти'), ('proc:population_growth', 'увеличиваться'),
  ('proc:city_growth', 'расти'), ('proc:deposit_compounding', 'начисляться');
