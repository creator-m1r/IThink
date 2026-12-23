-- Слои динамики: горение. Источники: учебник «Химия. 8 класс», раздел «Горение»;
-- А. Лавуазье, «Элементарный учебник химии» (1789); Rita/docs/59-DYNAMICS.md.
-- Численные температуры воспламенения намеренно не записаны: они зависят от вещества
-- и требуют отдельного источника. В сцене порог задаётся явно через --set.

DELETE FROM rita_process WHERE source = 'world:dynamics/dch/10';
DELETE FROM rita_process_role WHERE process IN ('proc:combustion', 'proc:ignition', 'proc:combustion_products', 'proc:extinguishing');
DELETE FROM rita_process_rule WHERE process IN ('proc:combustion', 'proc:ignition', 'proc:combustion_products', 'proc:extinguishing');
DELETE FROM rita_process_trigger WHERE process IN ('proc:combustion', 'proc:ignition', 'proc:combustion_products', 'proc:extinguishing');
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dch/10';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dch/10';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dch/10';
DELETE FROM rita_law_term WHERE source = 'world:dynamics/dch/10';
DELETE FROM rita_law WHERE source = 'world:dynamics/dch/10';

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:combustion', 'условие горения', 'fuel + oxidizer -> products + heat + light',
   'Горение — быстрое окисление горючего окислителем с образованием продуктов и выделением тепла и света; без кислорода горение не идёт. Источник: учебник «Химия. 8 класс», раздел «Горение»; А. Лавуазье, 1789.',
   'world:dynamics/dch/10');
REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:combustion', 1, 'obj:fuel', 'fuel', '', 'world:dynamics/dch/10'),
  ('law:combustion', 2, 'obj:oxygen', 'oxidizer', '', 'world:dynamics/dch/10'),
  ('law:combustion', 3, 'obj:substance', 'products', '', 'world:dynamics/dch/10'),
  ('law:combustion', 4, 'obj:heat', 'heat', '', 'world:dynamics/dch/10'),
  ('law:combustion', 5, 'obj:light', 'light', '', 'world:dynamics/dch/10');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:combustion', 'горение', 'chemical',
   'Горючее соединяется с окислителем, обычно кислородом, после достижения температуры воспламенения; образуются продукты горения и выделяются тепло и свет. Так горят дерево, бумага, уголь, газ и бензин.',
   'world:dynamics/dch/10'),
  ('proc:ignition', 'воспламенение', 'thermal',
   'Стадия достижения горючим температуры воспламенения при наличии окислителя.',
   'world:dynamics/dch/10'),
  ('proc:combustion_products', 'образование продуктов горения', 'chemical',
   'Окисление превращает исходное горючее и окислитель в новые вещества; состав продуктов зависит от вещества и условий.',
   'world:dynamics/dch/10'),
  ('proc:extinguishing', 'тушение', 'chemical',
   'Тушение прекращает горение удалением или уменьшением доступа окислителя либо снижением температуры ниже порога.',
   'world:dynamics/dch/10');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:combustion', 'fuel', 'obj:substance', 'горючее'),
  ('proc:combustion', 'oxidizer', 'obj:oxygen', 'окислитель'),
  ('proc:combustion', 'product', 'obj:substance', 'продукты горения'),
  ('proc:ignition', 'fuel', 'obj:substance', 'горючее'),
  ('proc:ignition', 'oxidizer', 'obj:oxygen', 'окислитель'),
  ('proc:combustion_products', 'fuel', 'obj:substance', 'исходное горючее'),
  ('proc:combustion_products', 'product', 'obj:substance', 'продукт'),
  ('proc:extinguishing', 'agent', 'obj:thing', 'средство тушения'),
  ('proc:extinguishing', 'object', 'obj:fire', 'горение');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:combustion', 1, 'oxidizer.O2 <= 0', 'fuel', 'не горит', '', 1,
   'горения нет: без кислорода окисление не поддерживается'),
  ('proc:combustion', 2, 'fuel.T > fuel.T_ignition and oxidizer.O2 > 0', 'fuel', 'горит', 'proc:combustion_products', 1,
   'горение началось: температура {fuel.T} выше порога воспламенения {fuel.T_ignition}, кислород есть');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:combustion', 'is_a', 'proc:a_threshold', 'температура переходит порог воспламенения', 'world:dynamics/dch/10'),
  ('proc:combustion', 'is_a', 'proc:a_transformation', 'горючее превращается в продукты горения', 'world:dynamics/dch/10'),
  ('proc:combustion', 'concept', 'obj:combustion', 'понятие дерева горение', 'world:dynamics/dch/10'),
  ('proc:combustion', 'law', 'law:combustion', 'условие окисления с выделением тепла и света', 'world:dynamics/dch/10'),
  ('proc:combustion', 'causes', 'proc:combustion_products', 'реакция образует новые вещества', 'world:dynamics/dch/10'),
  ('proc:ignition', 'is_a', 'proc:a_threshold', 'достижение порога воспламенения', 'world:dynamics/dch/10'),
  ('proc:ignition', 'part_of', 'proc:combustion', 'воспламенение — начальная стадия', 'world:dynamics/dch/10'),
  ('proc:extinguishing', 'is_a', 'proc:a_change', 'тушение меняет состояние горения', 'world:dynamics/dch/10'),
  ('proc:extinguishing', 'prevents', 'proc:combustion', 'тушение прекращает горение', 'world:dynamics/dch/10'),
  ('proc:combustion', 'opposite', 'proc:extinguishing', 'горение и тушение направлены противоположно', 'world:dynamics/dch/10'),
  ('proc:extinguishing', 'opposite', 'proc:combustion', 'тушение и горение направлены противоположно', 'world:dynamics/dch/10'),
  ('proc:combustion_products', 'is_a', 'proc:a_transformation', 'исходные вещества превращаются в новые', 'world:dynamics/dch/10');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:combustion', 'proc:a_threshold', 'object.q', 'fuel.T', 'world:dynamics/dch/10'),
  ('proc:combustion', 'proc:a_threshold', 'object.q_limit', 'fuel.T_ignition', 'world:dynamics/dch/10');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:wood', 'дерево', 'уголь', 'proc:combustion', 'дерево нагрето выше порога воспламенения и есть кислород', '', 0, 'world:dynamics/dch/10'),
  ('obj:coal', 'уголь', 'пепел', 'proc:combustion', 'уголь окисляется при наличии кислорода', '', 0, 'world:dynamics/dch/10');
