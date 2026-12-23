-- Литература: связи и события мира эпоса, мифа и народного творчества — как произведение живёт во времени.
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Метка строк — source = 'world:literature/130'.
-- Исполнитель дорожки «Эпос, мифы, легенды», задача 3. Сведения: Большая российская энциклопедия, статьи
-- «Былина», «Миф», «Легенда», «Пословица», «Загадка», «Гомер»; учебник литературы, 5–9 класс.
-- Новых понятий нет: все они созданы задачами 1 и 2 (world:literature/110, /120). Здесь — роли, несовместимые роды,
-- события и причины. Ссылки на события других ветвей: ev:human_learns_new (kb:89).
-- Сказитель и Гомер — слова без понятия в картине мира: сказитель — общее название исполнителя, Гомер — имя
-- древнегреческого поэта, которому приписывают «Илиаду» и «Одиссею». Ребёнок — существующее понятие obj:child (kb:86).

DELETE FROM rita_relation WHERE source = 'world:literature/130';
DELETE FROM rita_event WHERE source = 'world:literature/130';
DELETE FROM rita_causal WHERE source = 'world:literature/130';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:bylina', 'is_a', 'obj:song', NULL, 3, 'kb', 'world:literature/130', 'kb'),
  ('obj:myth', 'disjoint', 'obj:legend', NULL, 1, 'kb', 'world:literature/130', 'kb'),
  ('obj:proverb', 'disjoint', 'obj:saying', NULL, 1, 'kb', 'world:literature/130', 'kb'),
  ('obj:bylina', 'disjoint', 'obj:legend', NULL, 1, 'kb', 'world:literature/130', 'kb'),
  ('obj:riddle', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:literature/130', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:lit130_bogatyr_performs_feat', 'obj:bogatyr', 'sg', 'совершать/совершить', 'подвиг:acc_sg', 0, NULL, 'world:literature/130'),
  ('ev:lit130_people_compose_bylina', 'obj:human', 'pl', 'слагать/сложить', 'былина:acc_sg', 0, NULL, 'world:literature/130'),
  ('ev:lit130_storyteller_retells_bylina', 'word:сказитель', 'sg', 'пересказывать/пересказать', 'былина:acc_sg', 0, NULL, 'world:literature/130'),
  ('ev:lit130_bylina_lives_centuries', 'obj:bylina', 'sg', 'жить', 'век:ins_pl', 0, NULL, 'world:literature/130'),
  ('ev:lit130_homer_writes_poem', 'word:гомер', 'sg', 'записывать/записать', 'поэма:acc_sg', 0, NULL, 'world:literature/130'),
  ('ev:lit130_poem_preserved', 'obj:poem', 'sg', 'сохраняться/сохраниться', '', 0, NULL, 'world:literature/130'),
  ('ev:lit130_human_sings_lullaby', 'obj:human', 'sg', 'петь/спеть', 'колыбельный:acc_sg_f песня:acc_sg', 0, NULL, 'world:literature/130'),
  ('ev:lit130_child_falls_asleep', 'obj:child', 'sg', 'засыпать/заснуть', '', 0, NULL, 'world:literature/130'),
  ('ev:lit130_human_asks_riddle', 'obj:human', 'sg', 'загадывать/загадать', 'загадка:acc_sg', 0, NULL, 'world:literature/130'),
  ('ev:lit130_human_guesses_riddle', 'obj:human', 'sg', 'отгадывать/отгадать', 'загадка:acc_sg', 0, NULL, 'world:literature/130'),
  ('ev:lit130_people_repeat_proverb', 'obj:human', 'pl', 'повторять/повторить', 'пословица:acc_sg', 0, NULL, 'world:literature/130'),
  ('ev:lit130_proverb_remembered', 'obj:proverb', 'sg', 'запоминаться/запомниться', '', 0, NULL, 'world:literature/130'),
  ('ev:lit130_myth_explains_world', 'obj:myth', 'sg', 'объяснять/объяснить', 'мир:acc_sg', 0, NULL, 'world:literature/130'),
  ('ev:lit130_human_understands_world', 'obj:human', 'sg', 'понимать/понять', 'мир:acc_sg', 0, NULL, 'world:literature/130'),
  ('ev:lit130_legend_passed_down', 'obj:legend', 'sg', 'передаваться/передаться', 'из поколение:gen_sg в поколение:acc_sg', 0, NULL, 'world:literature/130'),
  ('ev:lit130_legend_survives', 'obj:legend', 'sg', 'сохраняться/сохраниться', '', 0, NULL, 'world:literature/130'),
  ('ev:lit130_human_reads_epic', 'obj:human', 'pl', 'читать/прочитать', 'эпос:acc_sg', 0, NULL, 'world:literature/130'),
  ('ev:lit130_human_learns_heroes', 'obj:human', 'pl', 'узнавать/узнать', 'герой:acc_pl', 0, NULL, 'world:literature/130'),
  ('ev:lit130_storyteller_tells_tale', 'word:сказитель', 'sg', 'рассказывать/рассказать', 'сказание:acc_sg', 0, NULL, 'world:literature/130'),
  ('ev:lit130_tale_survives', 'obj:tale', 'sg', 'сохраняться/сохраниться', '', 0, NULL, 'world:literature/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:lit130_bogatyr_performs_feat', 'ev:lit130_people_compose_bylina', 1, 'world:literature/130'),
  ('ev:lit130_people_compose_bylina', 'ev:lit130_storyteller_retells_bylina', 2, 'world:literature/130'),
  ('ev:lit130_storyteller_retells_bylina', 'ev:lit130_bylina_lives_centuries', 3, 'world:literature/130'),
  ('ev:lit130_homer_writes_poem', 'ev:lit130_poem_preserved', 4, 'world:literature/130'),
  ('ev:lit130_human_sings_lullaby', 'ev:lit130_child_falls_asleep', 5, 'world:literature/130'),
  ('ev:lit130_human_asks_riddle', 'ev:lit130_human_guesses_riddle', 6, 'world:literature/130'),
  ('ev:lit130_people_repeat_proverb', 'ev:lit130_proverb_remembered', 7, 'world:literature/130'),
  ('ev:lit130_myth_explains_world', 'ev:lit130_human_understands_world', 8, 'world:literature/130'),
  ('ev:lit130_legend_passed_down', 'ev:lit130_legend_survives', 9, 'world:literature/130'),
  ('ev:lit130_human_reads_epic', 'ev:lit130_human_learns_heroes', 10, 'world:literature/130'),
  ('ev:lit130_human_learns_heroes', 'ev:human_learns_new', 11, 'world:literature/130'),
  ('ev:lit130_storyteller_tells_tale', 'ev:lit130_tale_survives', 12, 'world:literature/130'),
  ('ev:lit130_human_guesses_riddle', 'ev:human_learns_new', 13, 'world:literature/130');
