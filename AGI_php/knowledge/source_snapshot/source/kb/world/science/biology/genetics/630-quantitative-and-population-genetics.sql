-- Генетика, задача lw-genetics-43: количественная, популяционная и медицинская генетика.
-- Метка строк — source = 'world:genetics/630'.

DELETE FROM rita_concept WHERE source = 'world:genetics/630';
DELETE FROM rita_relation WHERE source = 'world:genetics/630';
DELETE FROM rita_essence WHERE source = 'world:genetics/630';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/630';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:genetic_differentiation_index', 'object', 'индекс', '', '', 'm', 'kb', 'world:genetics/630', 'kb', NULL),
  ('obj:coancestry', 'object', 'родство', 'генетический', '', 'n', 'kb', 'world:genetics/630', 'kb', NULL),
  ('obj:inbreeding_depression', 'object', 'депрессия', 'инбредная', '', 'f', 'kb', 'world:genetics/630', 'kb', NULL),
  ('obj:genetic_draft', 'object', 'дрейф', 'генетический', '', 'm', 'kb', 'world:genetics/630', 'kb', NULL),
  ('obj:selective_sweep', 'object', 'след', '', '', 'm', 'kb', 'world:genetics/630', 'kb', NULL),
  ('obj:local_adaptation', 'object', 'адаптация', 'локальный', '', 'f', 'kb', 'world:genetics/630', 'kb', NULL),
  ('obj:maternal_effect', 'object', 'эффект', 'материнский', '', 'm', 'kb', 'world:genetics/630', 'kb', NULL),
  ('obj:mutation_load', 'object', 'груз', 'мутационный', '', 'm', 'kb', 'world:genetics/630', 'kb', NULL),
  ('obj:outcrossing', 'object', 'скрещивание', 'неродственное', '', 'n', 'kb', 'world:genetics/630', 'kb', NULL),
  ('obj:migration_selection_balance', 'object', 'равновесие', 'миграционно-селекционное', '', 'n', 'kb', 'world:genetics/630', 'kb', NULL),
  ('obj:fitness_landscape', 'object', 'ландшафт', 'приспособленности', '', 'm', 'kb', 'world:genetics/630', 'kb', NULL),
  ('obj:genetic_rescue', 'object', 'спасение', 'генетический', '', 'n', 'kb', 'world:genetics/630', 'kb', NULL),
  ('obj:epigenetic_variance', 'object', 'изменчивость', 'эпигенетический', '', 'f', 'kb', 'world:genetics/630', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:genetic_differentiation_index', 'is_a', 'obj:property', NULL, 1, 'kb', 'world:genetics/630', 'kb'),
  ('obj:coancestry', 'is_a', 'obj:property', NULL, 1, 'kb', 'world:genetics/630', 'kb'),
  ('obj:inbreeding_depression', 'is_a', 'obj:property', NULL, 1, 'kb', 'world:genetics/630', 'kb'),
  ('obj:genetic_draft', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/630', 'kb'),
  ('obj:selective_sweep', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/630', 'kb'),
  ('obj:local_adaptation', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/630', 'kb'),
  ('obj:maternal_effect', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/630', 'kb'),
  ('obj:mutation_load', 'is_a', 'obj:property', NULL, 1, 'kb', 'world:genetics/630', 'kb'),
  ('obj:outcrossing', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/630', 'kb'),
  ('obj:migration_selection_balance', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/630', 'kb'),
  ('obj:fitness_landscape', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/630', 'kb'),
  ('obj:genetic_rescue', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/630', 'kb'),
  ('obj:epigenetic_variance', 'is_a', 'obj:property', NULL, 1, 'kb', 'world:genetics/630', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:genetic_differentiation_index', 1, 'essential', 'is_a', 'obj:property', 'Индекс генетической дифференциации — свойство различия частот аллелей между популяциями.', 'world:genetics/630'),
  ('obj:genetic_differentiation_index', 2, 'fact', 'fact', '', 'Индекс генетической дифференциации используют для сравнения популяций.', 'world:genetics/630'),
  ('obj:coancestry', 1, 'essential', 'is_a', 'obj:property', 'Генетическое родство — вероятность происхождения двух аллелей от общей предковой копии.', 'world:genetics/630'),
  ('obj:coancestry', 2, 'fact', 'fact', '', 'Генетическое родство учитывают при оценке инбридинга.', 'world:genetics/630'),
  ('obj:inbreeding_depression', 1, 'essential', 'is_a', 'obj:property', 'Инбредная депрессия — снижение приспособленности потомства при повышении гомозиготности из-за инбридинга.', 'world:genetics/630'),
  ('obj:inbreeding_depression', 2, 'fact', 'fact', '', 'Инбредная депрессия часто связана с проявлением вредных рецессивных вариантов.', 'world:genetics/630'),
  ('obj:genetic_draft', 1, 'essential', 'is_a', 'obj:process', 'Генетический дрейф отбора — процесс изменения частоты нейтрального варианта из-за сцепления с отбираемым вариантом.', 'world:genetics/630'),
  ('obj:genetic_draft', 2, 'fact', 'fact', '', 'Генетический дрейф отбора зависит от силы отбора и рекомбинации.', 'world:genetics/630'),
  ('obj:selective_sweep', 1, 'essential', 'is_a', 'obj:process', 'Селекционный след — процесс уменьшения генетического разнообразия вокруг варианта, быстро увеличившего частоту под действием отбора.', 'world:genetics/630'),
  ('obj:selective_sweep', 2, 'fact', 'fact', '', 'Селекционный след может сохранять участок сцепления с отобранным вариантом.', 'world:genetics/630'),
  ('obj:local_adaptation', 1, 'essential', 'is_a', 'obj:process', 'Локальная адаптация — процесс приспособления популяции к условиям среды своего места обитания.', 'world:genetics/630'),
  ('obj:local_adaptation', 2, 'fact', 'fact', '', 'Локальная адаптация может создавать различия между популяциями одного вида.', 'world:genetics/630'),
  ('obj:maternal_effect', 1, 'essential', 'is_a', 'obj:notion', 'Материнский эффект — влияние свойств матери на признак потомка помимо генотипа потомка.', 'world:genetics/630'),
  ('obj:maternal_effect', 2, 'fact', 'fact', '', 'Материнский эффект может возникать из-за веществ, переданных яйцеклетке.', 'world:genetics/630'),
  ('obj:mutation_load', 1, 'essential', 'is_a', 'obj:property', 'Мутационный груз — часть генетического груза, обусловленная вредными мутациями.', 'world:genetics/630'),
  ('obj:mutation_load', 2, 'fact', 'fact', '', 'Мутационный груз поддерживается возникновением новых мутаций и удаляется отбором.', 'world:genetics/630'),
  ('obj:outcrossing', 1, 'essential', 'is_a', 'obj:process', 'Неродственное скрещивание — процесс размножения между генетически менее родственными особями.', 'world:genetics/630'),
  ('obj:outcrossing', 2, 'fact', 'fact', '', 'Неродственное скрещивание обычно увеличивает гетерозиготность потомства.', 'world:genetics/630'),
  ('obj:migration_selection_balance', 1, 'essential', 'is_a', 'obj:notion', 'Миграционно-селекционное равновесие — состояние, при котором поток аллелей миграцией уравновешивается действием отбора.', 'world:genetics/630'),
  ('obj:migration_selection_balance', 2, 'fact', 'fact', '', 'Миграция может поддерживать вредный аллель в популяции, если он постоянно поступает извне.', 'world:genetics/630'),
  ('obj:fitness_landscape', 1, 'essential', 'is_a', 'obj:notion', 'Ландшафт приспособленности — модель соответствия генотипов или фенотипов их репродуктивному успеху.', 'world:genetics/630'),
  ('obj:fitness_landscape', 2, 'fact', 'fact', '', 'Вершины ландшафта приспособленности соответствуют относительно успешным генотипам.', 'world:genetics/630'),
  ('obj:genetic_rescue', 1, 'essential', 'is_a', 'obj:process', 'Генетическое спасение — процесс восстановления популяции после притока генетического материала извне.', 'world:genetics/630'),
  ('obj:genetic_rescue', 2, 'fact', 'fact', '', 'Генетическое спасение может увеличить генетическое разнообразие малой популяции.', 'world:genetics/630'),
  ('obj:epigenetic_variance', 1, 'essential', 'is_a', 'obj:property', 'Эпигенетическая изменчивость — изменчивость наследуемых состояний регуляции генов без изменения последовательности ДНК.', 'world:genetics/630'),
  ('obj:epigenetic_variance', 2, 'fact', 'fact', '', 'Эпигенетическая изменчивость может зависеть от условий среды.', 'world:genetics/630');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.genetics', 'obj:genetic_differentiation_index', 'world:genetics/630'),
  ('dom:science.biology.genetics', 'obj:coancestry', 'world:genetics/630'),
  ('dom:science.biology.genetics', 'obj:inbreeding_depression', 'world:genetics/630'),
  ('dom:science.biology.genetics', 'obj:genetic_draft', 'world:genetics/630'),
  ('dom:science.biology.genetics', 'obj:selective_sweep', 'world:genetics/630'),
  ('dom:science.biology.genetics', 'obj:local_adaptation', 'world:genetics/630'),
  ('dom:science.biology.genetics', 'obj:maternal_effect', 'world:genetics/630'),
  ('dom:science.biology.genetics', 'obj:mutation_load', 'world:genetics/630'),
  ('dom:science.biology.genetics', 'obj:outcrossing', 'world:genetics/630'),
  ('dom:science.biology.genetics', 'obj:migration_selection_balance', 'world:genetics/630'),
  ('dom:science.biology.genetics', 'obj:fitness_landscape', 'world:genetics/630'),
  ('dom:science.biology.genetics', 'obj:genetic_rescue', 'world:genetics/630'),
  ('dom:science.biology.genetics', 'obj:epigenetic_variance', 'world:genetics/630');
