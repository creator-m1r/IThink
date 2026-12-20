-- Рита: семантические роли и подсказки ролей — мост от слоя слов к слою смысла.
-- rita_role называет элементы смысловой конструкции предложения: кто/что делает (action, agent), над чем
-- (object), чем (tool, material), куда (direction), где (location), зачем (goal), при каком условии (condition).
-- rita_role_hint говорит, какое понятие Риты играет какую роль: понятие из словаря (cmd:, part:, cue:, cnt:,
-- shape:, dir:, lay:, plane:, prep:, mat:, flag:, intent:) → роль. Алгоритм семантического разбора (этап 18)
-- берёт понятие разобранного слова и по подсказке назначает ему роль в смысловой конструкции.
--
-- Подсказки заданы двумя слоями. Категория (concept = 'cmd:') — общее правило для всего префикса: подходит любому
-- понятию вида cmd:box, cmd:hole, cmd:move, пока для него нет своей строки. Конкретное понятие (concept =
-- 'cmd:box') — уточнение: при совпадении оно сильнее категории. Так новое слово словаря получает роль без правки
-- этого файла, а частные случаи можно поправить точечно.
--
-- Понятие noise роль не получает: это шум речи («пожалуйста», «мне», «давай»), семантический разбор его пропускает.
-- Вес w — сила подсказки (1 по умолчанию): категория и конкретное понятие равны, при споре решает порядок разбора.
-- Заполнение — REPLACE INTO, повторный запуск не плодит дублей.

REPLACE INTO rita_role (code, title_ru) VALUES
  ('action',    'действие'),
  ('object',    'объект'),
  ('param',     'параметр'),
  ('value',     'значение'),
  ('modifier',  'признак'),
  ('location',  'место'),
  ('direction', 'направление'),
  ('tool',      'инструмент'),
  ('material',  'материал'),
  ('condition', 'условие'),
  ('goal',      'цель'),
  ('agent',     'деятель');

REPLACE INTO rita_role_hint (concept, role, w) VALUES
  -- Категории понятий: правило для всего префикса.
  ('cmd:',    'action',    1),
  ('part:',   'object',    1),
  ('cue:',    'param',     1),
  ('cnt:',    'value',     1),
  ('shape:',  'modifier',  1),
  ('dir:',    'direction', 1),
  ('lay:',    'direction', 1),
  ('plane:',  'location',  1),
  ('prep:',   'location',  1),
  ('mat:',    'material',  1),
  ('flag:',   'modifier',  1),
  ('intent:', 'goal',      1),

  -- Конкретные понятия: уточнение поверх категории.
  ('cmd:create', 'action',  1),
  ('cmd:box',    'action',  1),
  ('cmd:hole',   'action',  1),
  ('cmd:move',   'action',  1),
  ('cmd:color',  'action',  1),
  ('part:стол',  'object',  1),
  ('part:плита', 'object',  1),
  ('part:вал',   'object',  1),
  ('cue:diameter', 'param', 1),
  ('cue:diam',   'param',   1),
  ('cue:height', 'param',   1),
  ('cnt:count',  'value',   1),
  ('dir:top',    'direction', 1),
  ('dir:bottom', 'direction', 1),
  ('prep:on',    'location', 1),
  ('prep:below', 'location', 1),
  ('mat:steel',  'material', 1),
  ('mat:wood',   'material', 1),
  ('plane:xy',   'location', 1),
  ('shape:round', 'modifier', 1),
  ('intent:design', 'goal',  1);
