-- Устройство DeepSeek-R1 как данные (D-597m-3): модули — последовательности операций мозга над ячейками (регистрами).
-- Операции (их знает мозг ds_brain.php): neurons — каждый нейрон слоя: Σ вход·вес → своя ячейка; norm — нормировка RMS;
-- rotate — поворот по месту в тексте (YaRN) в каждой голове; split — часть ячеек; attend — внимание: сходство запроса
-- с ключами прошлых мест, softmax, смесь значений; gate — SiLU(a)·b; add — сложение; call — вызвать модуль;
-- experts — выбрать 8 экспертов из 256 и сложить их ответы с весами.
-- Столбцы: dst — куда, a/b/c — откуда: ячейка, роль связи от текущего узла сети (ds_link: узел —роль→ узел, как связи
-- понятий у Риты; «q_a_layernorm» → его «weight»), модуль. Вход модуля — ячейка x, выход — y.
CREATE TABLE IF NOT EXISTS ds_module (module TEXT, step INTEGER, op TEXT, dst TEXT, a TEXT, b TEXT, c TEXT, note TEXT, PRIMARY KEY (module, step));
DELETE FROM ds_module;
INSERT INTO ds_module (module, step, op, dst, a, b, c, note) VALUES
  ('attn', 1, 'neurons', 'qa', 'x', 'q_a_proj', '', 'сжатие запроса 7168 → 1536'),
  ('attn', 2, 'norm', 'qn', 'qa', 'q_a_layernorm.weight', '', ''),
  ('attn', 3, 'neurons', 'q', 'qn', 'q_b_proj', '', 'запросы 128 голов по 192'),
  ('attn', 4, 'rotate', 'q', 'q', '192:128:192', '', 'поворот последних 64 в каждой голове'),
  ('attn', 5, 'neurons', 'kva', 'x', 'kv_a_proj_with_mqa', '', 'общее сжатие ключей и значений 512 + 64'),
  ('attn', 6, 'split', 'ckv', 'kva', '0:512', '', ''),
  ('attn', 7, 'split', 'kpe', 'kva', '512:576', '', ''),
  ('attn', 8, 'norm', 'ckv', 'ckv', 'kv_a_layernorm.weight', '', ''),
  ('attn', 9, 'rotate', 'kpe', 'kpe', '64:0:64', '', 'поворот общей части ключа'),
  ('attn', 10, 'neurons', 'kv', 'ckv', 'kv_b_proj', '', 'ключи и значения 128 голов по 128 + 128'),
  ('attn', 11, 'attend', 'o', 'q', 'kv', 'kpe', 'внимание к прошлым местам'),
  ('attn', 12, 'neurons', 'y', 'o', 'o_proj', '', 'смесь голов → 7168'),

  ('mlp', 1, 'neurons', 'g', 'x', 'gate_proj', '', ''),
  ('mlp', 2, 'neurons', 'u', 'x', 'up_proj', '', ''),
  ('mlp', 3, 'gate', 'h', 'g', 'u', '', 'SiLU(g)·u'),
  ('mlp', 4, 'neurons', 'y', 'h', 'down_proj', '', ''),

  ('dense', 1, 'norm', 'h', 'x', 'input_layernorm.weight', '', ''),
  ('dense', 2, 'call', 'a', 'attn', 'self_attn', 'h', ''),
  ('dense', 3, 'add', 'x2', 'x', 'a', '', ''),
  ('dense', 4, 'norm', 'h2', 'x2', 'post_attention_layernorm.weight', '', ''),
  ('dense', 5, 'call', 'm', 'mlp', 'mlp', 'h2', 'плотный слой 18432'),
  ('dense', 6, 'add', 'y', 'x2', 'm', '', ''),

  ('moe', 1, 'norm', 'h', 'x', 'input_layernorm.weight', '', ''),
  ('moe', 2, 'call', 'a', 'attn', 'self_attn', 'h', ''),
  ('moe', 3, 'add', 'x2', 'x', 'a', '', ''),
  ('moe', 4, 'norm', 'h2', 'x2', 'post_attention_layernorm.weight', '', ''),
  ('moe', 5, 'call', 's', 'mlp', 'mlp.shared_experts', 'h2', 'общий эксперт'),
  ('moe', 6, 'experts', 'e', 'h2', 'mlp', '', '8 экспертов из 256'),
  ('moe', 7, 'add', 'm', 's', 'e', '', ''),
  ('moe', 8, 'add', 'y', 'x2', 'm', '', '');
