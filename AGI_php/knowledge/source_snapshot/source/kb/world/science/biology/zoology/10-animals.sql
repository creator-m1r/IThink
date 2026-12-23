-- Зоология: понятия области (source = 'world:zoology/10').
-- Зоология — наука о животных; ниже — её основные понятия: домашние и дикие звери, птицы, рыбы,
-- пресмыкающиеся, земноводные и беспозвоночные, их части и умения. События, история и параметры — в других файлах.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.

DELETE FROM rita_concept WHERE source = 'world:zoology/10';
DELETE FROM rita_relation WHERE source = 'world:zoology/10';
DELETE FROM rita_essence WHERE source = 'world:zoology/10';
DELETE FROM rita_domain_member WHERE source = 'world:zoology/10';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:zoology', 'object', 'зоология', '', '', 'f', 'kb', 'world:zoology/10', 'kb', NULL),
  ('obj:cow', 'object', 'корова', '', '', 'f', 'kb', 'world:zoology/10', 'kb', NULL),
  ('obj:horse', 'object', 'лошадь', '', '', 'f', 'kb', 'world:zoology/10', 'kb', NULL),
  ('obj:pig', 'object', 'свинья', '', '', 'f', 'kb', 'world:zoology/10', 'kb', NULL),
  ('obj:sheep', 'object', 'овца', '', '', 'f', 'kb', 'world:zoology/10', 'kb', NULL),
  ('obj:chicken', 'object', 'курица', '', '', 'f', 'kb', 'world:zoology/10', 'kb', NULL),
  ('obj:wolf', 'object', 'волк', '', '', 'm', 'kb', 'world:zoology/10', 'kb', NULL),
  ('obj:fox', 'object', 'лиса', '', '', 'f', 'kb', 'world:zoology/10', 'kb', NULL),
  ('obj:bear', 'object', 'медведь', '', '', 'm', 'kb', 'world:zoology/10', 'kb', NULL),
  ('obj:rabbit', 'object', 'заяц', '', '', 'm', 'kb', 'world:zoology/10', 'kb', NULL),
  ('obj:deer', 'object', 'олень', '', '', 'm', 'kb', 'world:zoology/10', 'kb', NULL),
  ('obj:lion', 'object', 'лев', '', '', 'm', 'kb', 'world:zoology/10', 'kb', NULL),
  ('obj:tiger', 'object', 'тигр', '', '', 'm', 'kb', 'world:zoology/10', 'kb', NULL),
  ('obj:elephant', 'object', 'слон', '', '', 'm', 'kb', 'world:zoology/10', 'kb', NULL),
  ('obj:giraffe', 'object', 'жираф', '', '', 'm', 'kb', 'world:zoology/10', 'kb', NULL),
  ('obj:whale', 'object', 'кит', '', '', 'm', 'kb', 'world:zoology/10', 'kb', NULL),
  ('obj:dolphin', 'object', 'дельфин', '', '', 'm', 'kb', 'world:zoology/10', 'kb', NULL),
  ('obj:shark', 'object', 'акула', '', '', 'f', 'kb', 'world:zoology/10', 'kb', NULL),
  ('obj:snake', 'object', 'змея', '', '', 'f', 'kb', 'world:zoology/10', 'kb', NULL),
  ('obj:frog', 'object', 'лягушка', '', '', 'f', 'kb', 'world:zoology/10', 'kb', NULL),
  ('obj:butterfly', 'object', 'бабочка', '', '', 'f', 'kb', 'world:zoology/10', 'kb', NULL),
  ('obj:bee', 'object', 'пчела', '', '', 'f', 'kb', 'world:zoology/10', 'kb', NULL),
  ('obj:ant', 'object', 'муравей', '', '', 'm', 'kb', 'world:zoology/10', 'kb', NULL),
  ('obj:spider', 'object', 'паук', '', '', 'm', 'kb', 'world:zoology/10', 'kb', NULL),
  ('obj:worm', 'object', 'червь', '', '', 'm', 'kb', 'world:zoology/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:zoology', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:zoology/10', 'kb'),

  ('obj:cow', 'is_a', 'obj:mammal', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:cow', 'is_a', 'obj:domestic_animal', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:cow', 'is_a', 'obj:herbivore', NULL, 3, 'kb', 'world:zoology/10', 'kb'),
  ('obj:cow', 'has_part', 'obj:leg', 4, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:cow', 'has_part', 'obj:fur', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:cow', 'has_part', 'obj:eye', 2, 3, 'kb', 'world:zoology/10', 'kb'),
  ('obj:cow', 'can', 'act:eat', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:cow', 'can', 'act:sleep', NULL, 2, 'kb', 'world:zoology/10', 'kb'),

  ('obj:horse', 'is_a', 'obj:mammal', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:horse', 'is_a', 'obj:domestic_animal', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:horse', 'is_a', 'obj:herbivore', NULL, 3, 'kb', 'world:zoology/10', 'kb'),
  ('obj:horse', 'has_part', 'obj:leg', 4, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:horse', 'has_part', 'obj:fur', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:horse', 'has_part', 'obj:eye', 2, 3, 'kb', 'world:zoology/10', 'kb'),
  ('obj:horse', 'can', 'act:eat', NULL, 1, 'kb', 'world:zoology/10', 'kb'),

  ('obj:pig', 'is_a', 'obj:mammal', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:pig', 'is_a', 'obj:domestic_animal', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:pig', 'has_part', 'obj:leg', 4, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:pig', 'has_part', 'obj:fur', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:pig', 'has_part', 'obj:eye', 2, 3, 'kb', 'world:zoology/10', 'kb'),
  ('obj:pig', 'can', 'act:eat', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:pig', 'can', 'act:sleep', NULL, 2, 'kb', 'world:zoology/10', 'kb'),

  ('obj:sheep', 'is_a', 'obj:mammal', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:sheep', 'is_a', 'obj:domestic_animal', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:sheep', 'is_a', 'obj:herbivore', NULL, 3, 'kb', 'world:zoology/10', 'kb'),
  ('obj:sheep', 'has_part', 'obj:leg', 4, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:sheep', 'has_part', 'obj:fur', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:sheep', 'has_part', 'obj:eye', 2, 3, 'kb', 'world:zoology/10', 'kb'),
  ('obj:sheep', 'can', 'act:eat', NULL, 1, 'kb', 'world:zoology/10', 'kb'),

  ('obj:chicken', 'is_a', 'obj:bird', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:chicken', 'is_a', 'obj:domestic_animal', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:chicken', 'has_part', 'obj:wing', 2, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:chicken', 'has_part', 'obj:eye', 2, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:chicken', 'can', 'act:fly', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:chicken', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/10', 'kb'),

  ('obj:wolf', 'is_a', 'obj:mammal', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:wolf', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:wolf', 'is_a', 'obj:predator', NULL, 3, 'kb', 'world:zoology/10', 'kb'),
  ('obj:wolf', 'has_part', 'obj:paw', 4, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:wolf', 'has_part', 'obj:fur', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:wolf', 'has_part', 'obj:eye', 2, 3, 'kb', 'world:zoology/10', 'kb'),
  ('obj:wolf', 'can', 'act:eat', NULL, 1, 'kb', 'world:zoology/10', 'kb'),

  ('obj:fox', 'is_a', 'obj:mammal', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:fox', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:fox', 'is_a', 'obj:predator', NULL, 3, 'kb', 'world:zoology/10', 'kb'),
  ('obj:fox', 'has_part', 'obj:paw', 4, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:fox', 'has_part', 'obj:fur', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:fox', 'has_part', 'obj:eye', 2, 3, 'kb', 'world:zoology/10', 'kb'),
  ('obj:fox', 'can', 'act:eat', NULL, 1, 'kb', 'world:zoology/10', 'kb'),

  ('obj:bear', 'is_a', 'obj:mammal', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:bear', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:bear', 'is_a', 'obj:predator', NULL, 3, 'kb', 'world:zoology/10', 'kb'),
  ('obj:bear', 'has_part', 'obj:paw', 4, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:bear', 'has_part', 'obj:fur', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:bear', 'has_part', 'obj:eye', 2, 3, 'kb', 'world:zoology/10', 'kb'),
  ('obj:bear', 'can', 'act:eat', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:bear', 'can', 'act:swim', NULL, 2, 'kb', 'world:zoology/10', 'kb'),

  ('obj:rabbit', 'is_a', 'obj:mammal', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:rabbit', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:rabbit', 'is_a', 'obj:herbivore', NULL, 3, 'kb', 'world:zoology/10', 'kb'),
  ('obj:rabbit', 'has_part', 'obj:paw', 4, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:rabbit', 'has_part', 'obj:fur', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:rabbit', 'has_part', 'obj:eye', 2, 3, 'kb', 'world:zoology/10', 'kb'),
  ('obj:rabbit', 'can', 'act:eat', NULL, 1, 'kb', 'world:zoology/10', 'kb'),

  ('obj:deer', 'is_a', 'obj:mammal', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:deer', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:deer', 'is_a', 'obj:herbivore', NULL, 3, 'kb', 'world:zoology/10', 'kb'),
  ('obj:deer', 'has_part', 'obj:leg', 4, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:deer', 'has_part', 'obj:fur', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:deer', 'has_part', 'obj:eye', 2, 3, 'kb', 'world:zoology/10', 'kb'),
  ('obj:deer', 'can', 'act:eat', NULL, 1, 'kb', 'world:zoology/10', 'kb'),

  ('obj:lion', 'is_a', 'obj:mammal', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:lion', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:lion', 'is_a', 'obj:predator', NULL, 3, 'kb', 'world:zoology/10', 'kb'),
  ('obj:lion', 'has_part', 'obj:paw', 4, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:lion', 'has_part', 'obj:fur', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:lion', 'has_part', 'obj:eye', 2, 3, 'kb', 'world:zoology/10', 'kb'),
  ('obj:lion', 'can', 'act:eat', NULL, 1, 'kb', 'world:zoology/10', 'kb'),

  ('obj:tiger', 'is_a', 'obj:mammal', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:tiger', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:tiger', 'is_a', 'obj:predator', NULL, 3, 'kb', 'world:zoology/10', 'kb'),
  ('obj:tiger', 'has_part', 'obj:paw', 4, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:tiger', 'has_part', 'obj:fur', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:tiger', 'has_part', 'obj:eye', 2, 3, 'kb', 'world:zoology/10', 'kb'),
  ('obj:tiger', 'can', 'act:eat', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:tiger', 'can', 'act:swim', NULL, 2, 'kb', 'world:zoology/10', 'kb'),

  ('obj:elephant', 'is_a', 'obj:mammal', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:elephant', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:elephant', 'is_a', 'obj:herbivore', NULL, 3, 'kb', 'world:zoology/10', 'kb'),
  ('obj:elephant', 'has_part', 'obj:leg', 4, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:elephant', 'has_part', 'obj:eye', 2, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:elephant', 'can', 'act:eat', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:elephant', 'can', 'act:swim', NULL, 2, 'kb', 'world:zoology/10', 'kb'),

  ('obj:giraffe', 'is_a', 'obj:mammal', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:giraffe', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:giraffe', 'is_a', 'obj:herbivore', NULL, 3, 'kb', 'world:zoology/10', 'kb'),
  ('obj:giraffe', 'has_part', 'obj:leg', 4, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:giraffe', 'has_part', 'obj:eye', 2, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:giraffe', 'can', 'act:eat', NULL, 1, 'kb', 'world:zoology/10', 'kb'),

  ('obj:whale', 'is_a', 'obj:mammal', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:whale', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:whale', 'has_part', 'obj:eye', 2, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:whale', 'can', 'act:swim', NULL, 1, 'kb', 'world:zoology/10', 'kb'),

  ('obj:dolphin', 'is_a', 'obj:mammal', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:dolphin', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:dolphin', 'has_part', 'obj:eye', 2, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:dolphin', 'can', 'act:swim', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:dolphin', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/10', 'kb'),

  ('obj:shark', 'is_a', 'obj:fish', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:shark', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:shark', 'is_a', 'obj:predator', NULL, 3, 'kb', 'world:zoology/10', 'kb'),
  ('obj:shark', 'has_part', 'obj:eye', 2, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:shark', 'can', 'act:swim', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:shark', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/10', 'kb'),

  ('obj:snake', 'is_a', 'obj:reptile', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:snake', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:snake', 'is_a', 'obj:predator', NULL, 3, 'kb', 'world:zoology/10', 'kb'),
  ('obj:snake', 'has_part', 'obj:eye', 2, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:snake', 'can', 'act:eat', NULL, 1, 'kb', 'world:zoology/10', 'kb'),

  ('obj:frog', 'is_a', 'obj:amphibian', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:frog', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:frog', 'has_part', 'obj:leg', 4, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:frog', 'has_part', 'obj:eye', 2, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:frog', 'can', 'act:swim', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:frog', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/10', 'kb'),

  ('obj:butterfly', 'is_a', 'obj:insect', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:butterfly', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:butterfly', 'has_part', 'obj:wing', 4, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:butterfly', 'has_part', 'obj:eye', 2, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:butterfly', 'can', 'act:fly', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:butterfly', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/10', 'kb'),

  ('obj:bee', 'is_a', 'obj:insect', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:bee', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:bee', 'has_part', 'obj:wing', 4, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:bee', 'has_part', 'obj:leg', 6, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:bee', 'has_part', 'obj:eye', 2, 3, 'kb', 'world:zoology/10', 'kb'),
  ('obj:bee', 'can', 'act:fly', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:bee', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/10', 'kb'),

  ('obj:ant', 'is_a', 'obj:insect', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:ant', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:ant', 'has_part', 'obj:leg', 6, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:ant', 'has_part', 'obj:eye', 2, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:ant', 'can', 'act:eat', NULL, 1, 'kb', 'world:zoology/10', 'kb'),

  ('obj:spider', 'is_a', 'obj:invertebrate', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:spider', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:spider', 'is_a', 'obj:predator', NULL, 3, 'kb', 'world:zoology/10', 'kb'),
  ('obj:spider', 'has_part', 'obj:leg', 8, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:spider', 'has_part', 'obj:eye', 2, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:spider', 'can', 'act:eat', NULL, 1, 'kb', 'world:zoology/10', 'kb'),

  ('obj:worm', 'is_a', 'obj:invertebrate', NULL, 1, 'kb', 'world:zoology/10', 'kb'),
  ('obj:worm', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/10', 'kb'),
  ('obj:worm', 'can', 'act:eat', NULL, 1, 'kb', 'world:zoology/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:zoology', 1, 'essential', 'is_a', 'obj:science', 'зоология — наука о животных: их строении, поведении, распространении и родственных связях', 'world:zoology/10 — Большая российская энциклопедия, статья «Зоология»'),
  ('obj:zoology', 2, 'fact', 'fact', '', 'Зоология делится на разделы: одни изучают птиц, другие — насекомых, рыб или млекопитающих.', 'world:zoology/10 — Большая российская энциклопедия, статья «Зоология»'),

  ('obj:cow', 1, 'essential', 'is_a', 'obj:mammal', 'корова — домашнее парнокопытное млекопитающее, которое держат ради молока и мяса', 'world:zoology/10 — Большая российская энциклопедия, статья «Корова»'),
  ('obj:cow', 2, 'fact', 'fact', '', 'У коровы четыре отдела желудка, и она отрыгивает пищу, чтобы пережёвывать её снова.', 'world:zoology/10 — учебник биологии, раздел о млекопитающих'),

  ('obj:horse', 1, 'essential', 'is_a', 'obj:mammal', 'лошадь — крупное домашнее млекопитающее, которое человек использует для езды, перевозки грузов и работы', 'world:zoology/10 — Большая российская энциклопедия, статья «Лошадь»'),
  ('obj:horse', 2, 'fact', 'fact', '', 'Лошади спят стоя, но для глубокого сна ложатся.', 'world:zoology/10 — учебник биологии, раздел о млекопитающих'),

  ('obj:pig', 1, 'essential', 'is_a', 'obj:mammal', 'свинья — домашнее всеядное млекопитающее, которое разводят ради мяса и сала', 'world:zoology/10 — Большая российская энциклопедия, статья «Свинья»'),
  ('obj:pig', 2, 'fact', 'fact', '', 'Свиньи находят пищу с помощью тонкого обоняния.', 'world:zoology/10 — учебник биологии, раздел о млекопитающих'),

  ('obj:sheep', 1, 'essential', 'is_a', 'obj:mammal', 'овца — домашнее жвачное млекопитающее, которое держат ради шерсти и мяса', 'world:zoology/10 — Большая российская энциклопедия, статья «Овца»'),
  ('obj:sheep', 2, 'fact', 'fact', '', 'Шерсть овцы стригут, а из неё делают пряжу и ткани.', 'world:zoology/10 — учебник биологии, раздел о млекопитающих'),

  ('obj:chicken', 1, 'essential', 'is_a', 'obj:bird', 'курица — домашняя птица, которую разводят ради яиц и мяса', 'world:zoology/10 — Большая российская энциклопедия, статья «Курица»'),
  ('obj:chicken', 2, 'fact', 'fact', '', 'Курица откладывает яйца и насиживает их, обогревая своим телом.', 'world:zoology/10 — учебник биологии, раздел о птицах'),

  ('obj:wolf', 1, 'essential', 'is_a', 'obj:mammal', 'волк — хищное млекопитающее семейства псовых, которое живёт и охотится стаями', 'world:zoology/10 — Большая российская энциклопедия, статья «Волк»'),
  ('obj:wolf', 2, 'fact', 'fact', '', 'Волки живут и охотятся стаями, в которых обычно главенствует пара вожаков.', 'world:zoology/10 — учебник биологии, раздел о млекопитающих'),

  ('obj:fox', 1, 'essential', 'is_a', 'obj:mammal', 'лиса — хищное млекопитающее семейства псовых с пушистым хвостом', 'world:zoology/10 — Большая российская энциклопедия, статья «Лисица»'),
  ('obj:fox', 2, 'fact', 'fact', '', 'Лиса роет нору или занимает чужую, а охотится чаще в одиночку.', 'world:zoology/10 — учебник биологии, раздел о млекопитающих'),

  ('obj:bear', 1, 'essential', 'is_a', 'obj:mammal', 'медведь — крупное млекопитающее с мощным телом и густой шерстью; большинство видов всеядны', 'world:zoology/10 — Большая российская энциклопедия, статья «Медведи»'),
  ('obj:bear', 2, 'fact', 'fact', '', 'Медведь хорошо лазает по деревьям и плавает, а многие виды на зиму впадают в спячку.', 'world:zoology/10 — учебник биологии, раздел о млекопитающих'),

  ('obj:rabbit', 1, 'essential', 'is_a', 'obj:mammal', 'заяц — небольшое млекопитающее с длинными ушами и сильными задними лапами', 'world:zoology/10 — Большая российская энциклопедия, статья «Зайцы»'),
  ('obj:rabbit', 2, 'fact', 'fact', '', 'Заяц спасается от хищников быстрым бегом и запутывает след.', 'world:zoology/10 — учебник биологии, раздел о млекопитающих'),

  ('obj:deer', 1, 'essential', 'is_a', 'obj:mammal', 'олень — млекопитающее, у самцов многих видов которого есть рога', 'world:zoology/10 — Большая российская энциклопедия, статья «Олени»'),
  ('obj:deer', 2, 'fact', 'fact', '', 'У оленей рога сбрасываются и вырастают заново.', 'world:zoology/10 — учебник биологии, раздел о млекопитающих'),

  ('obj:lion', 1, 'essential', 'is_a', 'obj:mammal', 'лев — крупное хищное млекопитающее семейства кошачьих, у самцов которого есть грива', 'world:zoology/10 — Большая российская энциклопедия, статья «Лев»'),
  ('obj:lion', 2, 'fact', 'fact', '', 'Львы живут прайдами, а охотятся чаще самки.', 'world:zoology/10 — учебник биологии, раздел о млекопитающих'),

  ('obj:tiger', 1, 'essential', 'is_a', 'obj:mammal', 'тигр — крупное хищное млекопитающее семейства кошачьих с полосатым мехом', 'world:zoology/10 — Большая российская энциклопедия, статья «Тигр»'),
  ('obj:tiger', 2, 'fact', 'fact', '', 'Тигр — самый крупный из диких кошек.', 'world:zoology/10 — Большая российская энциклопедия, статья «Тигр»'),

  ('obj:elephant', 1, 'essential', 'is_a', 'obj:mammal', 'слон — крупное млекопитающее с хоботом и бивнями', 'world:zoology/10 — Большая российская энциклопедия, статья «Слоны»'),
  ('obj:elephant', 2, 'fact', 'fact', '', 'Слон пьёт и берёт пищу хоботом, а его бивни — это видоизменённые зубы.', 'world:zoology/10 — Большая российская энциклопедия, статья «Слоны»'),

  ('obj:giraffe', 1, 'essential', 'is_a', 'obj:mammal', 'жираф — млекопитающее с очень длинной шеей и длинными ногами, самое высокое наземное животное', 'world:zoology/10 — Большая российская энциклопедия, статья «Жираф»'),
  ('obj:giraffe', 2, 'fact', 'fact', '', 'Длинная шея помогает жирафу доставать листья с высоких деревьев.', 'world:zoology/10 — Большая российская энциклопедия, статья «Жираф»'),

  ('obj:whale', 1, 'essential', 'is_a', 'obj:mammal', 'кит — крупное морское млекопитающее, которое дышит воздухом через дыхало', 'world:zoology/10 — Большая российская энциклопедия, статья «Киты»'),
  ('obj:whale', 2, 'fact', 'fact', '', 'Кит — млекопитающее: он дышит воздухом, а детёнышей кормит молоком.', 'world:zoology/10 — учебник биологии, раздел о млекопитающих'),

  ('obj:dolphin', 1, 'essential', 'is_a', 'obj:mammal', 'дельфин — морское млекопитающее из группы зубатых китов, которое ориентируется с помощью эхолокации', 'world:zoology/10 — Большая российская энциклопедия, статья «Дельфины»'),
  ('obj:dolphin', 2, 'fact', 'fact', '', 'Дельфины общаются звуками и ориентируются с помощью эхолокации.', 'world:zoology/10 — Большая российская энциклопедия, статья «Дельфины»'),

  ('obj:shark', 1, 'essential', 'is_a', 'obj:fish', 'акула — хищная хрящевая рыба с обтекаемым телом и острыми зубами', 'world:zoology/10 — Большая российская энциклопедия, статья «Акулы»'),
  ('obj:shark', 2, 'fact', 'fact', '', 'Скелет акулы состоит из хряща, а не из кости.', 'world:zoology/10 — учебник биологии, раздел о рыбах'),

  ('obj:snake', 1, 'essential', 'is_a', 'obj:reptile', 'змея — пресмыкающееся с вытянутым телом без ног', 'world:zoology/10 — Большая российская энциклопедия, статья «Змеи»'),
  ('obj:snake', 2, 'fact', 'fact', '', 'Змея сбрасывает старую кожу, а её челюсти позволяют заглатывать добычу целиком.', 'world:zoology/10 — учебник биологии, раздел о пресмыкающихся'),

  ('obj:frog', 1, 'essential', 'is_a', 'obj:amphibian', 'лягушка — земноводное с гладкой кожей, которое прыгает и плавает', 'world:zoology/10 — Большая российская энциклопедия, статья «Лягушки»'),
  ('obj:frog', 2, 'fact', 'fact', '', 'Лягушка начинает жизнь головастиком, а взрослая дышит кожей и лёгкими.', 'world:zoology/10 — учебник биологии, раздел о земноводных'),

  ('obj:butterfly', 1, 'essential', 'is_a', 'obj:insect', 'бабочка — насекомое с двумя парами крупных чешуйчатых крыльев', 'world:zoology/10 — Большая российская энциклопедия, статья «Бабочки»'),
  ('obj:butterfly', 2, 'fact', 'fact', '', 'Бабочка проходит превращение: из яйца выходит гусеница, затем куколка и взрослое насекомое.', 'world:zoology/10 — учебник биологии, раздел о насекомых'),

  ('obj:bee', 1, 'essential', 'is_a', 'obj:insect', 'пчела — насекомое, которое собирает нектар и делает мёд', 'world:zoology/10 — Большая российская энциклопедия, статья «Пчёлы»'),
  ('obj:bee', 2, 'fact', 'fact', '', 'Пчела находит цветы по запаху и передаёт другим пчёлам направление танцем.', 'world:zoology/10 — учебник биологии, раздел о насекомых'),

  ('obj:ant', 1, 'essential', 'is_a', 'obj:insect', 'муравей — мелкое общественное насекомое, которое живёт большой семьёй', 'world:zoology/10 — Большая российская энциклопедия, статья «Муравьи»'),
  ('obj:ant', 2, 'fact', 'fact', '', 'Муравьи живут большой семьёй, в которой есть матка и рабочие.', 'world:zoology/10 — учебник биологии, раздел о насекомых'),

  ('obj:spider', 1, 'essential', 'is_a', 'obj:invertebrate', 'паук — беспозвоночное животное с восемью ногами, выделяющее шёлковую нить', 'world:zoology/10 — Большая российская энциклопедия, статья «Пауки»'),
  ('obj:spider', 2, 'fact', 'fact', '', 'Некоторые пауки используют шёлковые нити для построения ловчих сетей.', 'world:zoology/10 — Большая российская энциклопедия, статья «Пауки»'),

  ('obj:worm', 1, 'essential', 'is_a', 'obj:invertebrate', 'червь — беспозвоночное животное с вытянутым мягким телом без ног', 'world:zoology/10 — Большая российская энциклопедия, статья «Черви»'),
  ('obj:worm', 2, 'fact', 'fact', '', 'Дождевые черви прокладывают ходы в почве и участвуют в её перемешивании.', 'world:zoology/10 — учебник биологии, раздел о беспозвоночных');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.zoology', 'obj:zoology', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:cow', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:horse', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:pig', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:sheep', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:chicken', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:wolf', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:fox', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:bear', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:rabbit', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:deer', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:lion', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:tiger', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:elephant', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:giraffe', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:whale', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:dolphin', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:shark', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:snake', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:frog', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:butterfly', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:bee', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:ant', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:spider', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:worm', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:vertebrate', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:invertebrate', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:mammal', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:bird', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:fish', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:reptile', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:amphibian', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:insect', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:predator', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:herbivore', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:wild_animal', 'world:zoology/10'),
  ('dom:science.biology.zoology', 'obj:domestic_animal', 'world:zoology/10');
