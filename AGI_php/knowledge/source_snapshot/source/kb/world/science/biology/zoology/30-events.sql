-- Зоология: события жизни животных и их причины (source = 'world:zoology/30').
-- Спячка медведя, сбор нектара и мёд пчёл, превращение гусеницы в бабочку, охота волка и бегство зайцев,
-- икра и головастики лягушки, дыхание кита, молоко коровы, паутина паука, рыхление почвы червями, линька змеи.
-- Метка строк — world:zoology/30. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия (статьи «Медведи», «Пчёлы», «Бабочки», «Волк», «Лягушки», «Киты»,
-- «Корова», «Пауки», «Дождевые черви», «Змеи»), учебник биологии, раздел о животных.

DELETE FROM rita_event WHERE source = 'world:zoology/30';
DELETE FROM rita_causal WHERE source = 'world:zoology/30';
DELETE FROM rita_wordform_exception WHERE lemma = 'давать';

-- Словарь даёт у «давать» основу настоящего времени «дава-»; правильная форма — «даёт».
REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('давать', '3s', 'даёт', 'настоящее время: основа «даj-», а не «дава-»');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:bear_eats_autumn', 'obj:bear', 'sg', 'есть/съесть', 'много осенью', 0, NULL, 'world:zoology/30'),
  ('ev:bee_collects_nectar', 'obj:bee', 'sg', 'собирать/собрать', 'нектар:acc_sg', 0, NULL, 'world:zoology/30'),
  ('ev:bee_makes_honey', 'obj:bee', 'sg', 'делать/сделать', 'мёд', 0, NULL, 'world:zoology/30'),
  ('ev:caterpillar_eats_leaf', 'word:гусеница', 'sg', 'есть/съесть', 'лист:acc_sg', 0, NULL, 'world:zoology/30'),
  ('ev:caterpillar_forms_pupa', 'word:гусеница', 'sg', 'образовывать/образовать', 'куколка:acc_sg', 0, NULL, 'world:zoology/30'),
  ('ev:pupa_becomes_butterfly', 'word:куколка', 'sg', 'превращаться/превратиться', 'в бабочка:acc_sg', 0, NULL, 'world:zoology/30'),
  ('ev:butterfly_flies', 'obj:butterfly', 'sg', 'летать/полететь', '', 0, NULL, 'world:zoology/30'),
  ('ev:wolf_hunts', 'obj:wolf', 'sg', 'охотиться', '', 0, NULL, 'world:zoology/30'),
  ('ev:rabbits_run_away', 'obj:rabbit', 'sg', 'убегать/убежать', 'от волк:gen_sg', 0, NULL, 'world:zoology/30'),
  ('ev:frog_lays_eggs', 'obj:frog', 'sg', 'метать', 'икра:acc_sg', 0, NULL, 'world:zoology/30'),
  ('ev:tadpoles_appear', 'word:головастики', 'pl', 'появляться/появиться', 'из икра:gen_sg', 0, NULL, 'world:zoology/30'),
  ('ev:tadpoles_become_frogs', 'word:головастики', 'pl', 'превращаться/превратиться', 'в лягушка:acc_sg', 0, NULL, 'world:zoology/30'),
  ('ev:whale_surfaces', 'obj:whale', 'sg', 'всплывать/всплыть', 'на поверхность:acc_sg', 0, NULL, 'world:zoology/30'),
  ('ev:whale_breathes_air', 'obj:whale', 'sg', 'дышать', 'воздух:ins_sg', 0, NULL, 'world:zoology/30'),
  ('ev:dolphin_surfaces', 'obj:dolphin', 'sg', 'всплывать/всплыть', 'на поверхность:acc_sg', 0, NULL, 'world:zoology/30'),
  ('ev:dolphin_breathes_air', 'obj:dolphin', 'sg', 'дышать', 'воздух:ins_sg', 0, NULL, 'world:zoology/30'),
  ('ev:cow_eats_grass', 'obj:cow', 'sg', 'есть/съесть', 'трава:acc_sg', 0, NULL, 'world:zoology/30'),
  ('ev:cow_gives_milk', 'obj:cow', 'sg', 'давать/дать', 'молоко:acc_sg', 0, NULL, 'world:zoology/30'),
  ('ev:spider_weaves_web', 'obj:spider', 'sg', 'плести/сплести', 'паутина:acc_sg', 0, NULL, 'world:zoology/30'),
  ('ev:fly_caught_web', 'obj:fly', 'sg', 'попадать/попасть', 'в паутина:acc_sg', 0, NULL, 'world:zoology/30'),
  ('ev:lion_hunts', 'obj:lion', 'sg', 'охотиться', '', 0, NULL, 'world:zoology/30'),
  ('ev:worm_loosens_soil', 'obj:worm', 'pl', 'рыхлить/разрыхлить', 'почва:acc_sg', 0, NULL, 'world:zoology/30'),
  ('ev:snake_grows', 'obj:snake', 'sg', 'расти', '', 0, NULL, 'world:zoology/30'),
  ('ev:snake_sheds_skin', 'obj:snake', 'sg', 'сбрасывать/сбросить', 'кожа:acc_sg', 0, NULL, 'world:zoology/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:bear_eats_autumn', 'ev:bear_sleeps_winter', 1, 'world:zoology/30'),
  ('ev:bee_collects_nectar', 'ev:bee_makes_honey', 1, 'world:zoology/30'),
  ('ev:caterpillar_eats_leaf', 'ev:caterpillar_forms_pupa', 1, 'world:zoology/30'),
  ('ev:caterpillar_forms_pupa', 'ev:pupa_becomes_butterfly', 1, 'world:zoology/30'),
  ('ev:pupa_becomes_butterfly', 'ev:butterfly_flies', 1, 'world:zoology/30'),
  ('ev:wolf_hunts', 'ev:rabbits_run_away', 1, 'world:zoology/30'),
  ('ev:frog_lays_eggs', 'ev:tadpoles_appear', 1, 'world:zoology/30'),
  ('ev:tadpoles_appear', 'ev:tadpoles_become_frogs', 1, 'world:zoology/30'),
  ('ev:whale_surfaces', 'ev:whale_breathes_air', 1, 'world:zoology/30'),
  ('ev:dolphin_surfaces', 'ev:dolphin_breathes_air', 1, 'world:zoology/30'),
  ('ev:cow_eats_grass', 'ev:cow_gives_milk', 1, 'world:zoology/30'),
  ('ev:spider_weaves_web', 'ev:fly_caught_web', 1, 'world:zoology/30'),
  ('ev:lion_hunts', 'ev:rabbits_run_away', 1, 'world:zoology/30'),
  ('ev:worm_loosens_soil', 'ev:plants_grow', 1, 'world:zoology/30'),
  ('ev:snake_grows', 'ev:snake_sheds_skin', 1, 'world:zoology/30');
