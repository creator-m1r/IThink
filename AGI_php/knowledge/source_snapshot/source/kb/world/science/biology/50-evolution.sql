-- Биология: родословная жизни — эволюция, естественный отбор, вид, экосистема, пищевая цепь и цепочка событий от
-- появления жизни до появления человека, с шагами истории в миллионах лет назад.
-- Метка строк — source = 'world:biology/50'.

DELETE FROM rita_concept WHERE source = 'world:biology/50';
DELETE FROM rita_relation WHERE source = 'world:biology/50';
DELETE FROM rita_essence WHERE source = 'world:biology/50';
DELETE FROM rita_domain_member WHERE source = 'world:biology/50';
DELETE FROM rita_event WHERE source = 'world:biology/50';
DELETE FROM rita_causal WHERE source = 'world:biology/50';
DELETE FROM rita_history WHERE source LIKE 'world:biology/50%';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:evolution', 'object', 'эволюция', '', '', 'f', 'kb', 'world:biology/50', 'kb', NULL),
  ('obj:natural_selection', 'object', 'отбор', 'естественный', '', 'm', 'kb', 'world:biology/50', 'kb', NULL),
  ('obj:species', 'object', 'вид', '', '', 'm', 'kb', 'world:biology/50', 'kb', NULL),
  ('obj:taxon', 'object', 'таксон', '', '', 'm', 'kb', 'world:biology/50', 'kb', NULL),
  ('obj:ecosystem', 'object', 'экосистема', '', '', 'f', 'kb', 'world:biology/50', 'kb', NULL),
  ('obj:food_chain', 'object', 'цепь', 'пищевой', '', 'f', 'kb', 'world:biology/50', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:evolution', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:biology/50', 'kb'),
  ('obj:natural_selection', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:biology/50', 'kb'),
  ('obj:natural_selection', 'part_of', 'obj:evolution', NULL, 2, 'kb', 'world:biology/50', 'kb'),
  ('obj:species', 'is_a', 'obj:taxon', NULL, 1, 'kb', 'world:biology/50', 'kb'),
  ('obj:taxon', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:biology/50', 'kb'),
  ('obj:ecosystem', 'is_a', 'obj:nat_community', NULL, 1, 'kb', 'world:biology/50', 'kb'),
  ('obj:food_chain', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:biology/50', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:evolution', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'эволюция — изменение наследственных признаков популяций живых организмов на протяжении поколений', 'world:biology/50'),
  ('obj:evolution', 2, 'fact', 'fact', '', 'Эволюция объясняет, как из общих предков возникло всё разнообразие живого на Земле.', 'world:biology/50'),
  ('obj:natural_selection', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'естественный отбор — различие в выживании и размножении организмов, связанное с их наследственными признаками', 'world:biology/50'),
  ('obj:natural_selection', 2, 'fact', 'fact', '', 'Чарлз Дарвин и Альфред Рассел Уоллес независимо предложили естественный отбор как механизм эволюции.', 'world:biology/50'),
  ('obj:species', 1, 'essential', 'is_a', 'obj:taxon', 'вид — группа родственных организмов; у многих организмов с половым размножением особи одного вида способны скрещиваться и давать плодовитое потомство', 'world:biology/50'),
  ('obj:taxon', 1, 'essential', 'is_a', 'obj:notion', 'таксон — группа организмов в системе живого: вид, род, семейство, отряд, класс; это разряд классификации, а не место и не сообщество.', 'world:biology/50'),
  ('obj:species', 2, 'fact', 'fact', '', 'В научном названии вида обычно указывают название рода и видовой эпитет.', 'world:biology/50'),
  ('obj:ecosystem', 1, 'essential', 'is_a', 'obj:nat_community', 'экосистема — сообщество живых организмов вместе со средой, в которой они живут и обмениваются веществом и энергией', 'world:biology/50'),
  ('obj:ecosystem', 2, 'fact', 'fact', '', 'Лес, озеро и луг — примеры экосистем.', 'world:biology/50'),
  ('obj:food_chain', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'пищевая цепь — последовательность звеньев, по которой вещество и энергия передаются при питании организмов', 'world:biology/50'),
  ('obj:food_chain', 2, 'fact', 'fact', '', 'Пищевые цепи могут начинаться с производителей органического вещества или с мёртвого органического вещества.', 'world:biology/50');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology', 'obj:evolution', 'world:biology/50'),
  ('dom:science.biology', 'obj:natural_selection', 'world:biology/50'),
  ('dom:science.biology', 'obj:species', 'world:biology/50'),
  ('dom:science.biology', 'obj:taxon', 'world:biology/50'),
  ('dom:science.biology', 'obj:ecosystem', 'world:biology/50'),
  ('dom:science.biology', 'obj:food_chain', 'world:biology/50');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:life_appears', 'obj:life', 'sg', 'появляться/появиться', '', 1, NULL, 'world:biology/50'),
  ('ev:first_cells_appear', 'obj:cell', 'pl', 'появляться/появиться', '', 0, NULL, 'world:biology/50'),
  ('ev:cyanobacteria_release_oxygen', 'obj:bacteria', 'pl', 'выделять/выделить', 'кислород:acc_sg', 0, NULL, 'world:biology/50'),
  ('ev:algae_release_oxygen', 'word:водоросль', 'pl', 'выделять/выделить', 'кислород:acc_sg', 0, NULL, 'world:biology/50'),
  ('ev:multicellular_appear', 'obj:organism', 'pl', 'становиться/стать', 'многоклеточный:ins_pl', 0, NULL, 'world:biology/50'),
  ('ev:fish_appear', 'obj:fish', 'pl', 'появляться/появиться', '', 0, NULL, 'world:biology/50'),
  ('ev:life_comes_land', 'obj:vertebrate', 'pl', 'выходить/выйти', 'на суша:acc_sg', 0, NULL, 'world:biology/50'),
  ('ev:reptiles_appear', 'obj:reptile', 'pl', 'появляться/появиться', '', 0, NULL, 'world:biology/50'),
  ('ev:dinosaurs_appear', 'obj:dinosaur', 'pl', 'появляться/появиться', '', 0, NULL, 'world:biology/50'),
  ('ev:dinosaurs_die_out', 'word:катастрофа', 'sg', 'происходить/произойти', '', 0, NULL, 'world:biology/50'),
  ('ev:mammals_spread', 'obj:mammal', 'pl', 'расселяться/расселиться', '', 0, NULL, 'world:biology/50'),
  ('ev:mammals_evolve', 'obj:mammal', 'pl', 'эволюционировать', '', 0, NULL, 'world:biology/50'),
  ('ev:humans_appear', 'obj:human', 'sg', 'появляться/появиться', '', 0, NULL, 'world:biology/50');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:life_appears', 'ev:first_cells_appear', 1, 'world:biology/50'),
  ('ev:first_cells_appear', 'ev:cyanobacteria_release_oxygen', 2, 'world:biology/50'),
  ('ev:first_cells_appear', 'ev:algae_release_oxygen', 12, 'world:biology/50'),
  ('ev:first_cells_appear', 'ev:multicellular_appear', 3, 'world:biology/50'),
  ('ev:multicellular_appear', 'ev:fish_appear', 4, 'world:biology/50'),
  ('ev:fish_appear', 'ev:life_comes_land', 5, 'world:biology/50'),
  ('ev:life_comes_land', 'ev:reptiles_appear', 6, 'world:biology/50'),
  ('ev:reptiles_appear', 'ev:dinosaurs_appear', 7, 'world:biology/50'),
  ('ev:dinosaurs_die_out', 'ev:mammals_spread', 9, 'world:biology/50'),
  ('ev:life_comes_land', 'ev:mammals_evolve', 10, 'world:biology/50'),
  ('ev:mammals_evolve', 'ev:humans_appear', 11, 'world:biology/50');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.biology.life', 1, -3500000000, 'не позднее 3,5 млрд лет назад', 'Не позднее трёх с половиной миллиардов лет назад на Земле уже существовала жизнь; точное время и место её возникновения неизвестны.', 'obj:life', 'world:biology/50 — Encyclopaedia Britannica, статья «Life: The origin of life»'),
  ('dom:science.biology.life', 2, -3500000000, 'не позднее 3,5 млрд лет назад', 'Не позднее трёх с половиной миллиардов лет назад существовали клеточные организмы.', 'obj:cell', 'world:biology/50 — Encyclopaedia Britannica, статья «Life: The origin of life»'),
  ('dom:science.biology.life', 3, -2400000000, 'около 2,4 млрд лет назад', 'Около двух целых четырёх десятых миллиарда лет назад кислород, выделяемый фотосинтезирующими цианобактериями, начал накапливаться в атмосфере.', 'obj:photosynthesis', 'world:biology/50 — Encyclopaedia Britannica, статья «Great Oxidation Event»'),
  ('dom:science.biology.life', 4, -1000000000, 'около 1 млрд лет назад', 'Около миллиарда лет назад уже существовали многоклеточные организмы.', 'obj:organism', 'world:biology/50 — Encyclopaedia Britannica, статья «Multicellular organism»'),
  ('dom:science.biology.life', 5, -1000000000, 'около 1 млрд лет назад', 'Около миллиарда лет назад уже существовали красные водоросли, выделяющие кислород при фотосинтезе.', 'obj:photosynthesis', 'world:biology/50 — Encyclopaedia Britannica, статья «Red algae»'),
  ('dom:science.biology.life', 6, -500000000, 'около 500 млн лет назад', 'Около пятисот миллионов лет назад в морях появились первые рыбы — позвоночные животные с жабрами и плавниками.', 'obj:fish', 'world:biology/50 — Большая российская энциклопедия, статья «Рыбы»'),
  ('dom:science.biology.life', 7, -370000000, 'около 370 млн лет назад', 'Около трёхсот семидесяти миллионов лет назад ранние четвероногие позвоночные осваивали прибрежные местообитания; другие организмы появились на суше раньше.', 'obj:vertebrate', 'world:biology/50 — Encyclopaedia Britannica, статья «Tetrapod»'),
  ('dom:science.biology.life', 8, -310000000, 'около 310 млн лет назад', 'Около трёхсот десяти миллионов лет назад существовали ранние представители линии пресмыкающихся.', 'obj:reptile', 'world:biology/50 — Encyclopaedia Britannica, статья «Reptile: Evolution and classification»'),
  ('dom:science.biology.life', 9, -230000000, 'около 230 млн лет назад', 'Около двухсот тридцати миллионов лет назад появились динозавры, которые затем господствовали на суше более ста миллионов лет.', 'obj:dinosaur', 'world:biology/50 — Большая российская энциклопедия, статья «Динозавры»'),
  ('dom:science.biology.life', 10, -66000000, 'около 66 млн лет назад', 'Около шестидесяти шести миллионов лет назад нептичьи динозавры вымерли.', 'obj:dinosaur', 'world:biology/50 — Большая российская энциклопедия, статья «Массовое вымирание»'),
  ('dom:science.biology.life', 11, -66000000, 'после 66 млн лет назад', 'После вымирания нептичьих динозавров около шестидесяти шести миллионов лет назад млекопитающие значительно разнообразились.', 'obj:mammal', 'world:biology/50 — Encyclopaedia Britannica, статья «Mammal: Evolution and classification»'),
  ('dom:science.biology.life', 12, -65000000, 'после 66 млн лет назад', 'После вымирания нептичьих динозавров около шестидесяти шести миллионов лет назад продолжалась эволюция млекопитающих, к которым относится человек.', 'obj:mammal', 'world:biology/50 — Encyclopaedia Britannica, статья «Mammal: Evolution and classification»'),
  ('dom:science.biology.life', 13, -300000, 'около 300 тысяч лет назад', 'Около трёхсот тысяч лет назад в Африке существовали ранние представители человека разумного.', 'obj:human', 'world:biology/50 — Smithsonian National Museum of Natural History, статья «Homo sapiens»');
