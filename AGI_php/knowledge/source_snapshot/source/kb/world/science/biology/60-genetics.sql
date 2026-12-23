-- Биология: клеточные структуры и основные понятия наследственности.
-- Метка строк — source = 'world:biology/60'.
-- Источники: Encyclopaedia Britannica, статьи «chromosome», «ribosome», «mitochondrion», «cell membrane»,
-- «mutation», «genotype», «phenotype», «cloning»; учебник биологии, раздел «Клетка».

DELETE FROM rita_concept WHERE source = 'world:biology/60';
DELETE FROM rita_relation WHERE source = 'world:biology/60';
DELETE FROM rita_essence WHERE source = 'world:biology/60';
DELETE FROM rita_domain_member WHERE source = 'world:biology/60';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:chromosome', 'object', 'хромосома', '', '', 'f', 'kb', 'world:biology/60', 'kb', NULL),
  ('obj:ribosome', 'object', 'рибосома', '', '', 'f', 'kb', 'world:biology/60', 'kb', NULL),
  ('obj:mitochondrion', 'object', 'митохондрия', '', '', 'f', 'kb', 'world:biology/60', 'kb', NULL),
  ('obj:cell_membrane', 'object', 'мембрана', 'клеточный', '', 'f', 'kb', 'world:biology/60', 'kb', NULL),
  ('obj:cell_division', 'object', 'деление', 'клеточный', '', 'n', 'kb', 'world:biology/60', 'kb', NULL),
  ('obj:mutation', 'object', 'мутация', '', '', 'f', 'kb', 'world:biology/60', 'kb', NULL),
  ('obj:dominant_trait', 'object', 'признак', 'доминантный', '', 'm', 'kb', 'world:biology/60', 'kb', NULL),
  ('obj:recessive_trait', 'object', 'признак', 'рецессивный', '', 'm', 'kb', 'world:biology/60', 'kb', NULL),
  ('obj:genotype', 'object', 'генотип', '', '', 'm', 'kb', 'world:biology/60', 'kb', NULL),
  ('obj:phenotype', 'object', 'фенотип', '', '', 'm', 'kb', 'world:biology/60', 'kb', NULL),
  ('obj:selection', 'object', 'селекция', '', '', 'f', 'kb', 'world:biology/60', 'kb', NULL),
  ('obj:cloning', 'object', 'клонирование', '', '', 'n', 'kb', 'world:biology/60', 'kb', NULL),
  ('obj:immune_cell', 'object', 'клетка', 'иммунный', '', 'f', 'kb', 'world:biology/60', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:chromosome', 'is_a', 'obj:matter', NULL, 1, 'kb', 'world:biology/60', 'kb'),
  ('obj:ribosome', 'is_a', 'obj:organelle', NULL, 1, 'kb', 'world:biology/60', 'kb'),
  ('obj:mitochondrion', 'is_a', 'obj:organelle', NULL, 1, 'kb', 'world:biology/60', 'kb'),
  ('obj:cell_membrane', 'is_a', 'obj:organelle', NULL, 1, 'kb', 'world:biology/60', 'kb'),
  ('obj:cell_division', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:biology/60', 'kb'),
  ('obj:mutation', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:biology/60', 'kb'),
  ('obj:dominant_trait', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:biology/60', 'kb'),
  ('obj:recessive_trait', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:biology/60', 'kb'),
  ('obj:genotype', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:biology/60', 'kb'),
  ('obj:phenotype', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:biology/60', 'kb'),
  ('obj:selection', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:biology/60', 'kb'),
  ('obj:cloning', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:biology/60', 'kb'),
  ('obj:immune_cell', 'is_a', 'obj:cell', NULL, 1, 'kb', 'world:biology/60', 'kb'),
  ('obj:cell', 'has_part', 'obj:organelle', NULL, 2, 'kb', 'world:biology/60', 'kb'),
  ('obj:cell', 'has_part', 'obj:chromosome', NULL, 3, 'kb', 'world:biology/60', 'kb'),
  ('obj:cell', 'has_part', 'obj:ribosome', NULL, 4, 'kb', 'world:biology/60', 'kb'),
  ('obj:cell', 'has_part', 'obj:mitochondrion', NULL, 5, 'kb', 'world:biology/60', 'kb'),
  ('obj:cell', 'has_part', 'obj:cell_membrane', NULL, 6, 'kb', 'world:biology/60', 'kb'),
  ('obj:cell', 'has_part', 'obj:protein', NULL, 7, 'kb', 'world:biology/60', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:chromosome', 1, 'essential', 'is_a', 'obj:matter', 'хромосома — структура из ДНК и белков, в которой организована часть наследственного материала клетки', 'world:biology/60'),
  ('obj:chromosome', 2, 'fact', 'fact', '', 'В клетках эукариот хромосомы находятся в ядре.', 'world:biology/60'),
  ('obj:ribosome', 1, 'essential', 'is_a', 'obj:organelle', 'рибосома — клеточная структура, на которой по информации матричной РНК собирается белок', 'world:biology/60'),
  ('obj:ribosome', 2, 'fact', 'fact', '', 'Рибосомы есть у клеток бактерий и эукариот.', 'world:biology/60'),
  ('obj:mitochondrion', 1, 'essential', 'is_a', 'obj:organelle', 'митохондрия — органелла эукариотической клетки, в которой при клеточном дыхании образуется большая часть АТФ', 'world:biology/60'),
  ('obj:mitochondrion', 2, 'fact', 'fact', '', 'Митохондрии содержат собственную ДНК и рибосомы.', 'world:biology/60'),
  ('obj:cell_membrane', 1, 'essential', 'is_a', 'obj:organelle', 'клеточная мембрана — оболочка клетки, отделяющая её содержимое от окружающей среды и регулирующая обмен веществ', 'world:biology/60'),
  ('obj:cell_membrane', 2, 'fact', 'fact', '', 'Основу клеточной мембраны составляет двойной слой фосфолипидов с встроенными белками.', 'world:biology/60'),
  ('obj:cell_division', 1, 'essential', 'is_a', 'obj:activity', 'клеточное деление — процесс образования из одной клетки двух или более дочерних клеток', 'world:biology/60'),
  ('obj:cell_division', 2, 'fact', 'fact', '', 'Митоз обычно сохраняет число наборов хромосом дочерних клеток.', 'world:biology/60'),
  ('obj:mutation', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'мутация — устойчивое изменение последовательности генетического материала', 'world:biology/60'),
  ('obj:mutation', 2, 'fact', 'fact', '', 'Мутации могут возникать самопроизвольно или под действием мутагенных факторов.', 'world:biology/60'),
  ('obj:dominant_trait', 1, 'essential', 'is_a', 'prop:property', 'доминантный признак — признак, который проявляется у гетерозиготного организма при соответствующем сочетании аллелей', 'world:biology/60'),
  ('obj:dominant_trait', 2, 'fact', 'fact', '', 'Доминантность относится к взаимодействию аллелей и не означает большей полезности признака.', 'world:biology/60'),
  ('obj:recessive_trait', 1, 'essential', 'is_a', 'prop:property', 'рецессивный признак — признак, который обычно не проявляется у гетерозиготы и проявляется при отсутствии доминантного аллеля', 'world:biology/60'),
  ('obj:recessive_trait', 2, 'fact', 'fact', '', 'Рецессивный аллель может передаваться потомкам без проявления признака у носителя.', 'world:biology/60'),
  ('obj:genotype', 1, 'essential', 'is_a', 'prop:property', 'генотип — совокупность генетической информации организма', 'world:biology/60'),
  ('obj:genotype', 2, 'fact', 'fact', '', 'Генотип взаимодействует со средой при формировании признаков организма.', 'world:biology/60'),
  ('obj:phenotype', 1, 'essential', 'is_a', 'prop:property', 'фенотип — совокупность наблюдаемых признаков организма, сформированных генотипом и средой', 'world:biology/60'),
  ('obj:phenotype', 2, 'fact', 'fact', '', 'У организмов с разными генотипами иногда бывает сходный фенотип.', 'world:biology/60'),
  ('obj:selection', 1, 'essential', 'is_a', 'obj:activity', 'селекция — деятельность по созданию и улучшению культурных растений, пород животных и штаммов микроорганизмов', 'world:biology/60'),
  ('obj:selection', 2, 'fact', 'fact', '', 'Селекция использует наследственную изменчивость и отбор.', 'world:biology/60'),
  ('obj:cloning', 1, 'essential', 'is_a', 'obj:activity', 'клонирование — получение генетически одинаковых или почти одинаковых копий биологического объекта', 'world:biology/60'),
  ('obj:cloning', 2, 'fact', 'fact', '', 'Природные клоны возникают, например, при бесполом размножении.', 'world:biology/60'),
  ('obj:immune_cell', 1, 'essential', 'is_a', 'obj:cell', 'иммунная клетка — клетка организма, участвующая в распознавании и защите от чужеродных веществ и инфекционных агентов', 'world:biology/60'),
  ('obj:immune_cell', 2, 'fact', 'fact', '', 'К иммунным клеткам относят разные виды лейкоцитов.', 'world:biology/60');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology', 'obj:cell', 'world:biology/60'),
  ('dom:science.biology', 'obj:dna', 'world:biology/60'),
  ('dom:science.biology', 'obj:gene', 'world:biology/60'),
  ('dom:science.biology', 'obj:nucleus', 'world:biology/60'),
  ('dom:science.biology', 'obj:chloroplast', 'world:biology/60'),
  ('dom:science.biology', 'obj:protein', 'world:biology/60'),
  ('dom:science.biology', 'obj:virus', 'world:biology/60'),
  ('dom:science.biology', 'obj:chromosome', 'world:biology/60'),
  ('dom:science.biology', 'obj:ribosome', 'world:biology/60'),
  ('dom:science.biology', 'obj:mitochondrion', 'world:biology/60'),
  ('dom:science.biology', 'obj:cell_membrane', 'world:biology/60'),
  ('dom:science.biology', 'obj:cell_division', 'world:biology/60'),
  ('dom:science.biology', 'obj:mutation', 'world:biology/60'),
  ('dom:science.biology', 'obj:dominant_trait', 'world:biology/60'),
  ('dom:science.biology', 'obj:recessive_trait', 'world:biology/60'),
  ('dom:science.biology', 'obj:genotype', 'world:biology/60'),
  ('dom:science.biology', 'obj:phenotype', 'world:biology/60'),
  ('dom:science.biology', 'obj:selection', 'world:biology/60'),
  ('dom:science.biology', 'obj:cloning', 'world:biology/60'),
  ('dom:science.biology', 'obj:immune_cell', 'world:biology/60');
