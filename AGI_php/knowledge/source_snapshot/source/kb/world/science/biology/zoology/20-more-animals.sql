-- Зоология: птицы, рыбы, пресмыкающиеся, земноводные и беспозвоночные — понятия, их место в группах биологии,
-- части и умения (source = 'world:zoology/20'). Метка строк — world:zoology/20.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия (статьи о птицах, рыбах, пресмыкающихся, земноводных, насекомых,
-- ракообразных, моллюсках и кишечнополостных), учебник биологии, раздел о животных.

DELETE FROM rita_concept WHERE source = 'world:zoology/20';
DELETE FROM rita_relation WHERE source = 'world:zoology/20';
DELETE FROM rita_essence WHERE source = 'world:zoology/20';
DELETE FROM rita_domain_member WHERE source = 'world:zoology/20';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:eagle', 'object', 'орёл', '', '', 'm', 'kb', 'world:zoology/20', 'kb', NULL),
  ('obj:penguin', 'object', 'пингвин', '', '', 'm', 'kb', 'world:zoology/20', 'kb', NULL),
  ('obj:pigeon', 'object', 'голубь', '', '', 'm', 'kb', 'world:zoology/20', 'kb', NULL),
  ('obj:owl', 'object', 'сова', '', '', 'f', 'kb', 'world:zoology/20', 'kb', NULL),
  ('obj:ostrich', 'object', 'страус', '', '', 'm', 'kb', 'world:zoology/20', 'kb', NULL),
  ('obj:pike', 'object', 'щука', '', '', 'f', 'kb', 'world:zoology/20', 'kb', NULL),
  ('obj:carp', 'object', 'карп', '', '', 'm', 'kb', 'world:zoology/20', 'kb', NULL),
  ('obj:perch', 'object', 'окунь', '', '', 'm', 'kb', 'world:zoology/20', 'kb', NULL),
  ('obj:crocodile', 'object', 'крокодил', '', '', 'm', 'kb', 'world:zoology/20', 'kb', NULL),
  ('obj:turtle', 'object', 'черепаха', '', '', 'f', 'kb', 'world:zoology/20', 'kb', NULL),
  ('obj:lizard', 'object', 'ящерица', '', '', 'f', 'kb', 'world:zoology/20', 'kb', NULL),
  ('obj:toad', 'object', 'жаба', '', '', 'f', 'kb', 'world:zoology/20', 'kb', NULL),
  ('obj:newt', 'object', 'тритон', '', '', 'm', 'kb', 'world:zoology/20', 'kb', NULL),
  ('obj:dragonfly', 'object', 'стрекоза', '', '', 'f', 'kb', 'world:zoology/20', 'kb', NULL),
  ('obj:grasshopper', 'object', 'кузнечик', '', '', 'm', 'kb', 'world:zoology/20', 'kb', NULL),
  ('obj:beetle', 'object', 'жук', '', '', 'm', 'kb', 'world:zoology/20', 'kb', NULL),
  ('obj:fly', 'object', 'муха', '', '', 'f', 'kb', 'world:zoology/20', 'kb', NULL),
  ('obj:mosquito', 'object', 'комар', '', '', 'm', 'kb', 'world:zoology/20', 'kb', NULL),
  ('obj:wasp', 'object', 'оса', '', '', 'f', 'kb', 'world:zoology/20', 'kb', NULL),
  ('obj:bumblebee', 'object', 'шмель', '', '', 'm', 'kb', 'world:zoology/20', 'kb', NULL),
  ('obj:crab', 'object', 'краб', '', '', 'm', 'kb', 'world:zoology/20', 'kb', NULL),
  ('obj:octopus', 'object', 'осьминог', '', '', 'm', 'kb', 'world:zoology/20', 'kb', NULL),
  ('obj:jellyfish', 'object', 'медуза', '', '', 'f', 'kb', 'world:zoology/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:eagle', 'is_a', 'obj:bird', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:eagle', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:eagle', 'is_a', 'obj:predator', NULL, 3, 'kb', 'world:zoology/20', 'kb'),
  ('obj:eagle', 'has_part', 'obj:wing', 2, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:eagle', 'has_part', 'obj:eye', 2, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:eagle', 'can', 'act:fly', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:eagle', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/20', 'kb'),

  ('obj:penguin', 'is_a', 'obj:bird', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:penguin', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:penguin', 'has_part', 'obj:wing', 2, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:penguin', 'has_part', 'obj:eye', 2, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:penguin', 'can', 'act:swim', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:penguin', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/20', 'kb'),

  ('obj:pigeon', 'is_a', 'obj:bird', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:pigeon', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:pigeon', 'has_part', 'obj:wing', 2, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:pigeon', 'has_part', 'obj:eye', 2, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:pigeon', 'can', 'act:fly', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:pigeon', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/20', 'kb'),

  ('obj:owl', 'is_a', 'obj:bird', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:owl', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:owl', 'is_a', 'obj:predator', NULL, 3, 'kb', 'world:zoology/20', 'kb'),
  ('obj:owl', 'has_part', 'obj:wing', 2, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:owl', 'has_part', 'obj:eye', 2, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:owl', 'can', 'act:fly', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:owl', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/20', 'kb'),

  ('obj:ostrich', 'is_a', 'obj:bird', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:ostrich', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:ostrich', 'has_part', 'obj:wing', 2, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:ostrich', 'has_part', 'obj:leg', 2, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:ostrich', 'has_part', 'obj:eye', 2, 3, 'kb', 'world:zoology/20', 'kb'),
  ('obj:ostrich', 'can', 'act:eat', NULL, 1, 'kb', 'world:zoology/20', 'kb'),

  ('obj:pike', 'is_a', 'obj:fish', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:pike', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:pike', 'is_a', 'obj:predator', NULL, 3, 'kb', 'world:zoology/20', 'kb'),
  ('obj:pike', 'has_part', 'obj:eye', 2, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:pike', 'can', 'act:swim', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:pike', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/20', 'kb'),

  ('obj:carp', 'is_a', 'obj:fish', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:carp', 'has_part', 'obj:eye', 2, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:carp', 'can', 'act:swim', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:carp', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/20', 'kb'),

  ('obj:perch', 'is_a', 'obj:fish', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:perch', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:perch', 'is_a', 'obj:predator', NULL, 3, 'kb', 'world:zoology/20', 'kb'),
  ('obj:perch', 'has_part', 'obj:eye', 2, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:perch', 'can', 'act:swim', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:perch', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/20', 'kb'),

  ('obj:crocodile', 'is_a', 'obj:reptile', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:crocodile', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:crocodile', 'is_a', 'obj:predator', NULL, 3, 'kb', 'world:zoology/20', 'kb'),
  ('obj:crocodile', 'has_part', 'obj:leg', 4, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:crocodile', 'has_part', 'obj:eye', 2, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:crocodile', 'can', 'act:swim', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:crocodile', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/20', 'kb'),

  ('obj:turtle', 'is_a', 'obj:reptile', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:turtle', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:turtle', 'has_part', 'obj:leg', 4, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:turtle', 'has_part', 'obj:eye', 2, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:turtle', 'can', 'act:eat', NULL, 1, 'kb', 'world:zoology/20', 'kb'),

  ('obj:lizard', 'is_a', 'obj:reptile', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:lizard', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:lizard', 'has_part', 'obj:leg', 4, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:lizard', 'has_part', 'obj:eye', 2, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:lizard', 'can', 'act:eat', NULL, 1, 'kb', 'world:zoology/20', 'kb'),

  ('obj:toad', 'is_a', 'obj:amphibian', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:toad', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:toad', 'has_part', 'obj:leg', 4, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:toad', 'has_part', 'obj:eye', 2, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:toad', 'can', 'act:swim', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:toad', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/20', 'kb'),

  ('obj:newt', 'is_a', 'obj:amphibian', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:newt', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:newt', 'has_part', 'obj:leg', 4, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:newt', 'has_part', 'obj:eye', 2, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:newt', 'can', 'act:swim', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:newt', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/20', 'kb'),

  ('obj:dragonfly', 'is_a', 'obj:insect', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:dragonfly', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:dragonfly', 'is_a', 'obj:predator', NULL, 3, 'kb', 'world:zoology/20', 'kb'),
  ('obj:dragonfly', 'has_part', 'obj:wing', 4, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:dragonfly', 'has_part', 'obj:leg', 6, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:dragonfly', 'has_part', 'obj:eye', 2, 3, 'kb', 'world:zoology/20', 'kb'),
  ('obj:dragonfly', 'can', 'act:fly', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:dragonfly', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/20', 'kb'),

  ('obj:grasshopper', 'is_a', 'obj:insect', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:grasshopper', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:grasshopper', 'is_a', 'obj:herbivore', NULL, 3, 'kb', 'world:zoology/20', 'kb'),
  ('obj:grasshopper', 'has_part', 'obj:leg', 6, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:grasshopper', 'has_part', 'obj:eye', 2, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:grasshopper', 'can', 'act:eat', NULL, 1, 'kb', 'world:zoology/20', 'kb'),

  ('obj:beetle', 'is_a', 'obj:insect', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:beetle', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:beetle', 'has_part', 'obj:wing', 4, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:beetle', 'has_part', 'obj:leg', 6, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:beetle', 'has_part', 'obj:eye', 2, 3, 'kb', 'world:zoology/20', 'kb'),
  ('obj:beetle', 'can', 'act:fly', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:beetle', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/20', 'kb'),

  ('obj:fly', 'is_a', 'obj:insect', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:fly', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:fly', 'has_part', 'obj:wing', 2, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:fly', 'has_part', 'obj:leg', 6, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:fly', 'has_part', 'obj:eye', 2, 3, 'kb', 'world:zoology/20', 'kb'),
  ('obj:fly', 'can', 'act:fly', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:fly', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/20', 'kb'),

  ('obj:mosquito', 'is_a', 'obj:insect', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:mosquito', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:mosquito', 'has_part', 'obj:wing', 2, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:mosquito', 'has_part', 'obj:leg', 6, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:mosquito', 'has_part', 'obj:eye', 2, 3, 'kb', 'world:zoology/20', 'kb'),
  ('obj:mosquito', 'can', 'act:fly', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:mosquito', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/20', 'kb'),

  ('obj:wasp', 'is_a', 'obj:insect', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:wasp', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:wasp', 'has_part', 'obj:wing', 4, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:wasp', 'has_part', 'obj:leg', 6, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:wasp', 'has_part', 'obj:eye', 2, 3, 'kb', 'world:zoology/20', 'kb'),
  ('obj:wasp', 'can', 'act:fly', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:wasp', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/20', 'kb'),

  ('obj:bumblebee', 'is_a', 'obj:insect', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:bumblebee', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:bumblebee', 'has_part', 'obj:wing', 4, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:bumblebee', 'has_part', 'obj:leg', 6, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:bumblebee', 'has_part', 'obj:eye', 2, 3, 'kb', 'world:zoology/20', 'kb'),
  ('obj:bumblebee', 'can', 'act:fly', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:bumblebee', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/20', 'kb'),

  ('obj:crab', 'is_a', 'obj:invertebrate', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:crab', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:crab', 'has_part', 'obj:leg', 10, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:crab', 'has_part', 'obj:eye', 2, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:crab', 'can', 'act:eat', NULL, 1, 'kb', 'world:zoology/20', 'kb'),

  ('obj:octopus', 'is_a', 'obj:invertebrate', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:octopus', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:octopus', 'is_a', 'obj:predator', NULL, 3, 'kb', 'world:zoology/20', 'kb'),
  ('obj:octopus', 'has_part', 'obj:eye', 2, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:octopus', 'can', 'act:swim', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:octopus', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/20', 'kb'),

  ('obj:jellyfish', 'is_a', 'obj:invertebrate', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:jellyfish', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/20', 'kb'),
  ('obj:jellyfish', 'can', 'act:swim', NULL, 1, 'kb', 'world:zoology/20', 'kb'),
  ('obj:jellyfish', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:eagle', 1, 'essential', 'is_a', 'obj:bird', 'орёл — крупная хищная птица с мощным клювом, острыми когтями и широкими крыльями', 'world:zoology/20 — Большая российская энциклопедия, статья «Орлы»'),
  ('obj:eagle', 2, 'fact', 'fact', '', 'Орлы строят гнёзда на высоких деревьях или скалах и подолгу парят в небе.', 'world:zoology/20 — Большая российская энциклопедия, статья «Орлы»'),

  ('obj:penguin', 1, 'essential', 'is_a', 'obj:bird', 'пингвин — морская нелетающая птица, крылья которой устроены как ласты', 'world:zoology/20 — Большая российская энциклопедия, статья «Пингвины»'),
  ('obj:penguin', 2, 'fact', 'fact', '', 'Пингвины не летают, но хорошо плавают и ныряют за рыбой.', 'world:zoology/20 — Большая российская энциклопедия, статья «Пингвины»'),

  ('obj:pigeon', 1, 'essential', 'is_a', 'obj:bird', 'голубь — птица с плотным телом, которая хорошо летает и часто живёт рядом с человеком', 'world:zoology/20 — Большая российская энциклопедия, статья «Голуби»'),
  ('obj:pigeon', 2, 'fact', 'fact', '', 'Голуби ориентируются в пространстве и способны возвращаться к своему дому.', 'world:zoology/20 — Большая российская энциклопедия, статья «Голуби»'),

  ('obj:owl', 1, 'essential', 'is_a', 'obj:bird', 'сова — хищная птица с крупными глазами, которая охотится ночью', 'world:zoology/20 — Большая российская энциклопедия, статья «Совы»'),
  ('obj:owl', 2, 'fact', 'fact', '', 'Сова летает почти бесшумно, а её крупные глаза приспособлены к зрению при слабом освещении.', 'world:zoology/20 — учебник биологии, раздел о птицах'),

  ('obj:ostrich', 1, 'essential', 'is_a', 'obj:bird', 'страус — крупная нелетающая птица с длинными ногами и длинной шеей', 'world:zoology/20 — Большая российская энциклопедия, статья «Страусы»'),
  ('obj:ostrich', 2, 'fact', 'fact', '', 'Страус не летает, но быстро бегает и откладывает самые крупные яйца среди птиц.', 'world:zoology/20 — Большая российская энциклопедия, статья «Страусы»'),

  ('obj:pike', 1, 'essential', 'is_a', 'obj:fish', 'щука — хищная пресноводная рыба с вытянутым телом и большой пастью', 'world:zoology/20 — Большая российская энциклопедия, статья «Щука»'),
  ('obj:pike', 2, 'fact', 'fact', '', 'Щука подстерегает добычу в зарослях и хватает её быстрым броском.', 'world:zoology/20 — учебник биологии, раздел о рыбах'),

  ('obj:carp', 1, 'essential', 'is_a', 'obj:fish', 'карп — пресноводная рыба семейства карповых, которую разводят в прудах', 'world:zoology/20 — Большая российская энциклопедия, статья «Карп»'),
  ('obj:carp', 2, 'fact', 'fact', '', 'Карп всеяден и хорошо растёт в прудах, поэтому его разводят как промысловую рыбу.', 'world:zoology/20 — Большая российская энциклопедия, статья «Карп»'),

  ('obj:perch', 1, 'essential', 'is_a', 'obj:fish', 'окунь — пресноводная рыба с полосатыми боками и колючими плавниками', 'world:zoology/20 — Большая российская энциклопедия, статья «Окунь»'),
  ('obj:perch', 2, 'fact', 'fact', '', 'Окунь держится у берега и охотится на мелкую рыбу.', 'world:zoology/20 — учебник биологии, раздел о рыбах'),

  ('obj:crocodile', 1, 'essential', 'is_a', 'obj:reptile', 'крокодил — крупное хищное пресмыкающееся с длинной мордой и мощным хвостом', 'world:zoology/20 — Большая российская энциклопедия, статья «Крокодилы»'),
  ('obj:crocodile', 2, 'fact', 'fact', '', 'Крокодил подстерегает добычу у воды и может долго оставаться под водой.', 'world:zoology/20 — учебник биологии, раздел о пресмыкающихся'),

  ('obj:turtle', 1, 'essential', 'is_a', 'obj:reptile', 'черепаха — пресмыкающееся, тело которого защищено твёрдым панцирем', 'world:zoology/20 — Большая российская энциклопедия, статья «Черепахи»'),
  ('obj:turtle', 2, 'fact', 'fact', '', 'Черепаха может втягивать голову и ноги под панцирь, а морские черепахи хорошо плавают.', 'world:zoology/20 — учебник биологии, раздел о пресмыкающихся'),

  ('obj:lizard', 1, 'essential', 'is_a', 'obj:reptile', 'ящерица — небольшое пресмыкающееся с длинным хвостом и четырьмя ногами', 'world:zoology/20 — Большая российская энциклопедия, статья «Ящерицы»'),
  ('obj:lizard', 2, 'fact', 'fact', '', 'Ящерица может отбрасывать хвост, чтобы спастись от хищника, а потом отращивает новый.', 'world:zoology/20 — учебник биологии, раздел о пресмыкающихся'),

  ('obj:toad', 1, 'essential', 'is_a', 'obj:amphibian', 'жаба — земноводное с бугристой кожей, которое живёт на суше и в воде', 'world:zoology/20 — Большая российская энциклопедия, статья «Жабы»'),
  ('obj:toad', 2, 'fact', 'fact', '', 'Жаба охотится на насекомых и слизней, а её кожа выделяет защитную слизь.', 'world:zoology/20 — учебник биологии, раздел о земноводных'),

  ('obj:newt', 1, 'essential', 'is_a', 'obj:amphibian', 'тритон — небольшое земноводное с хвостом, которое живёт в воде и на суше', 'world:zoology/20 — Большая российская энциклопедия, статья «Тритоны»'),
  ('obj:newt', 2, 'fact', 'fact', '', 'Тритоны проводят часть жизни в воде, а на суше прячутся во влажных местах.', 'world:zoology/20 — учебник биологии, раздел о земноводных'),

  ('obj:dragonfly', 1, 'essential', 'is_a', 'obj:insect', 'стрекоза — насекомое с двумя парами прозрачных крыльев и большими глазами, которое летает у воды', 'world:zoology/20 — Большая российская энциклопедия, статья «Стрекозы»'),
  ('obj:dragonfly', 2, 'fact', 'fact', '', 'Стрекоза ловит добычу прямо в воздухе и может неподвижно зависать.', 'world:zoology/20 — учебник биологии, раздел о насекомых'),

  ('obj:grasshopper', 1, 'essential', 'is_a', 'obj:insect', 'кузнечик — насекомое с длинными задними ногами, которое прыгает и стрекочет', 'world:zoology/20 — Большая российская энциклопедия, статья «Кузнечики»'),
  ('obj:grasshopper', 2, 'fact', 'fact', '', 'Кузнечик стрекочет с помощью крыльев и длинных задних ног.', 'world:zoology/20 — учебник биологии, раздел о насекомых'),

  ('obj:beetle', 1, 'essential', 'is_a', 'obj:insect', 'жук — насекомое с твёрдыми надкрыльями, которые защищают тело и крылья', 'world:zoology/20 — Большая российская энциклопедия, статья «Жуки»'),
  ('obj:beetle', 2, 'fact', 'fact', '', 'Жёсткие надкрылья жука защищают его тело и крылья, которыми он летает.', 'world:zoology/20 — учебник биологии, раздел о насекомых'),

  ('obj:fly', 1, 'essential', 'is_a', 'obj:insect', 'муха — насекомое с одной парой крыльев, которое быстро летает', 'world:zoology/20 — Большая российская энциклопедия, статья «Мухи»'),
  ('obj:fly', 2, 'fact', 'fact', '', 'Муха различает движение с помощью крупных глаз и часто переносит микроорганизмы.', 'world:zoology/20 — учебник биологии, раздел о насекомых'),

  ('obj:mosquito', 1, 'essential', 'is_a', 'obj:insect', 'комар — мелкое насекомое с тонким телом, самки которого питаются кровью', 'world:zoology/20 — Большая российская энциклопедия, статья «Комары»'),
  ('obj:mosquito', 2, 'fact', 'fact', '', 'Самка комара пьёт кровь животных, а самец питается соком растений.', 'world:zoology/20 — учебник биологии, раздел о насекомых'),

  ('obj:wasp', 1, 'essential', 'is_a', 'obj:insect', 'оса — насекомое с полосатым брюшком и тонкой талией, которое строит бумажные гнёзда', 'world:zoology/20 — Большая российская энциклопедия, статья «Осы»'),
  ('obj:wasp', 2, 'fact', 'fact', '', 'Оса строит гнездо из разжёванной древесины, которая превращается в подобие бумаги.', 'world:zoology/20 — Большая российская энциклопедия, статья «Осы»'),

  ('obj:bumblebee', 1, 'essential', 'is_a', 'obj:insect', 'шмель — крупное мохнатое насекомое, которое собирает нектар и опыляет растения', 'world:zoology/20 — Большая российская энциклопедия, статья «Шмели»'),
  ('obj:bumblebee', 2, 'fact', 'fact', '', 'Шмель выдерживает холод лучше многих насекомых и опыляет растения в прохладную погоду.', 'world:zoology/20 — учебник биологии, раздел о насекомых'),

  ('obj:crab', 1, 'essential', 'is_a', 'obj:invertebrate', 'краб — ракообразное с твёрдым панцирем и клешнями', 'world:zoology/20 — Большая российская энциклопедия, статья «Крабы»'),
  ('obj:crab', 2, 'fact', 'fact', '', 'Краб ходит боком, а клешнями захватывает пищу и защищается.', 'world:zoology/20 — учебник биологии, раздел о беспозвоночных'),

  ('obj:octopus', 1, 'essential', 'is_a', 'obj:invertebrate', 'осьминог — морской моллюск с восемью щупальцами', 'world:zoology/20 — Большая российская энциклопедия, статья «Осьминоги»'),
  ('obj:octopus', 2, 'fact', 'fact', '', 'Осьминог выпускает чернильное облако, чтобы скрыться от хищника.', 'world:zoology/20 — учебник биологии, раздел о беспозвоночных'),

  ('obj:jellyfish', 1, 'essential', 'is_a', 'obj:invertebrate', 'медуза — морское животное со студенистым телом и щупальцами', 'world:zoology/20 — Большая российская энциклопедия, статья «Медузы»'),
  ('obj:jellyfish', 2, 'fact', 'fact', '', 'Медуза движется, сокращая своё студенистое тело, а щупальца помогают ей ловить добычу.', 'world:zoology/20 — учебник биологии, раздел о беспозвоночных');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.zoology', 'obj:eagle', 'world:zoology/20'),
  ('dom:science.biology.zoology', 'obj:penguin', 'world:zoology/20'),
  ('dom:science.biology.zoology', 'obj:pigeon', 'world:zoology/20'),
  ('dom:science.biology.zoology', 'obj:owl', 'world:zoology/20'),
  ('dom:science.biology.zoology', 'obj:ostrich', 'world:zoology/20'),
  ('dom:science.biology.zoology', 'obj:pike', 'world:zoology/20'),
  ('dom:science.biology.zoology', 'obj:carp', 'world:zoology/20'),
  ('dom:science.biology.zoology', 'obj:perch', 'world:zoology/20'),
  ('dom:science.biology.zoology', 'obj:crocodile', 'world:zoology/20'),
  ('dom:science.biology.zoology', 'obj:turtle', 'world:zoology/20'),
  ('dom:science.biology.zoology', 'obj:lizard', 'world:zoology/20'),
  ('dom:science.biology.zoology', 'obj:toad', 'world:zoology/20'),
  ('dom:science.biology.zoology', 'obj:newt', 'world:zoology/20'),
  ('dom:science.biology.zoology', 'obj:dragonfly', 'world:zoology/20'),
  ('dom:science.biology.zoology', 'obj:grasshopper', 'world:zoology/20'),
  ('dom:science.biology.zoology', 'obj:beetle', 'world:zoology/20'),
  ('dom:science.biology.zoology', 'obj:fly', 'world:zoology/20'),
  ('dom:science.biology.zoology', 'obj:mosquito', 'world:zoology/20'),
  ('dom:science.biology.zoology', 'obj:wasp', 'world:zoology/20'),
  ('dom:science.biology.zoology', 'obj:bumblebee', 'world:zoology/20'),
  ('dom:science.biology.zoology', 'obj:crab', 'world:zoology/20'),
  ('dom:science.biology.zoology', 'obj:octopus', 'world:zoology/20'),
  ('dom:science.biology.zoology', 'obj:jellyfish', 'world:zoology/20');
