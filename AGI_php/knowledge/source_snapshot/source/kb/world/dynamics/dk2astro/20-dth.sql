-- Динамика космоса: жизненный цикл звезды.
-- Пороговые массы приблизительны и не являются временем эволюции; сцена получает массу и пороги через --set.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dk2astro/20';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk2astro/20';
DELETE FROM rita_measure WHERE source LIKE 'world:dynamics/dk2astro/20%';
DELETE FROM rita_essence WHERE source LIKE 'world:dynamics/dk2astro/20%';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk2astro/20';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2astro/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk2astro/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk2astro/20';
DELETE FROM rita_process_role WHERE process IN ('proc:stellar_lifecycle', 'proc:star_formation', 'proc:protostar_contraction', 'proc:main_sequence_fusion', 'proc:red_giant_expansion', 'proc:stellar_collapse', 'proc:supernova_explosion', 'proc:white_dwarf_cooling', 'proc:neutron_star_formation', 'proc:black_hole_formation');
DELETE FROM rita_process_rule WHERE process IN ('proc:stellar_lifecycle', 'proc:star_formation', 'proc:protostar_contraction', 'proc:main_sequence_fusion', 'proc:red_giant_expansion', 'proc:stellar_collapse', 'proc:supernova_explosion', 'proc:white_dwarf_cooling', 'proc:neutron_star_formation', 'proc:black_hole_formation');
DELETE FROM rita_process_trigger WHERE process IN ('proc:stellar_lifecycle', 'proc:star_formation', 'proc:protostar_contraction', 'proc:main_sequence_fusion', 'proc:red_giant_expansion', 'proc:stellar_collapse', 'proc:supernova_explosion', 'proc:white_dwarf_cooling', 'proc:neutron_star_formation', 'proc:black_hole_formation');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:protostar', 'object', 'звезда', 'протозвезда', '', 'f', 'kb', 'world:dynamics/dk2astro/20', 'kb', NULL),
  ('obj:red_giant', 'object', 'гигант', 'красный', '', 'm', 'kb', 'world:dynamics/dk2astro/20', 'kb', NULL),
  ('obj:white_dwarf', 'object', 'карлик', 'белый', '', 'm', 'kb', 'world:dynamics/dk2astro/20', 'kb', NULL),
  ('obj:neutron_star', 'object', 'звезда', 'нейтронная', '', 'f', 'kb', 'world:dynamics/dk2astro/20', 'kb', NULL),
  ('obj:stellar_lifecycle', 'object', 'цикл', 'жизненный', 'звезда:gen_sg', 'm', 'kb', 'world:dynamics/dk2astro/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:protostar', 'is_a', 'obj:star', NULL, 1, 'kb', 'world:dynamics/dk2astro/20', 'kb'),
  ('obj:red_giant', 'is_a', 'obj:star', NULL, 1, 'kb', 'world:dynamics/dk2astro/20', 'kb'),
  ('obj:white_dwarf', 'is_a', 'obj:celestial_body', NULL, 1, 'kb', 'world:dynamics/dk2astro/20', 'kb'),
  ('obj:neutron_star', 'is_a', 'obj:celestial_body', NULL, 1, 'kb', 'world:dynamics/dk2astro/20', 'kb'),
  ('obj:stellar_lifecycle', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk2astro/20', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:star', 'mass_supernova_threshold', 'порог массы для коллапса и сверхновой', 8, 1, 'масса Солнца', 'приблизительная граница: звёзды начальной массой больше примерно восьми масс Солнца заканчивают жизнь коллапсом ядра; NASA, Imagine the Universe!, Stellar Evolution', 'kb', 'world:dynamics/dk2astro/20 — NASA, Imagine the Universe!, Stellar Evolution'),
  ('obj:star', 'mass_black_hole_threshold', 'ориентир массы для образования чёрной дыры', 25, 1, 'масса Солнца', 'приблизительный ориентир для массивной звезды; исход зависит от потери массы и модели коллапса; NASA, Imagine the Universe!, Stellar Evolution', 'kb', 'world:dynamics/dk2astro/20 — NASA, Imagine the Universe!, Stellar Evolution');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:protostar', 1, 'essential', 'is_a', 'obj:star', 'протозвезда — сжимающееся небесное тело, которое ещё не стало звездой главной последовательности', 'world:dynamics/dk2astro/20 — NASA, Imagine the Universe!, Stellar Evolution'),
  ('obj:red_giant', 1, 'essential', 'is_a', 'obj:star', 'красный гигант — звезда, расширившаяся после исчерпания водорода в ядре', 'world:dynamics/dk2astro/20 — NASA, Imagine the Universe!, Stellar Evolution'),
  ('obj:white_dwarf', 1, 'essential', 'is_a', 'obj:celestial_body', 'белый карлик — плотный горячий остаток маломассивной звезды после сброса внешних слоёв', 'world:dynamics/dk2astro/20 — NASA, Imagine the Universe!, Stellar Evolution'),
  ('obj:neutron_star', 1, 'essential', 'is_a', 'obj:celestial_body', 'нейтронная звезда — сверхплотный остаток коллапса ядра массивной звезды', 'world:dynamics/dk2astro/20 — NASA, Imagine the Universe!, Stellar Evolution'),
  ('obj:stellar_lifecycle', 1, 'essential', 'is_a', 'obj:process', 'жизненный цикл звезды — последовательность стадий от облака и протозвезды до конечного звёздного остатка', 'world:dynamics/dk2astro/20 — NASA, Imagine the Universe!, Stellar Evolution');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:stellar_lifecycle', 'жизненный цикл звезды', 'life', 'облако сжимается в протозвезду; зажигается звезда главной последовательности; после исчерпания водорода звезда расширяется в красного гиганта; маломассивная звезда оставляет белый карлик, массивная проходит коллапс и сверхновую, оставляя нейтронную звезду или чёрную дыру', 'world:dynamics/dk2astro/20'),
  ('proc:star_formation', 'образование звезды из облака', 'life', 'гравитационное сжатие облака создаёт протозвезду', 'world:dynamics/dk2astro/20'),
  ('proc:protostar_contraction', 'сжатие протозвезды', 'life', 'протозвезда сжимается и нагревается до начала устойчивого синтеза', 'world:dynamics/dk2astro/20'),
  ('proc:main_sequence_fusion', 'горение водорода в звезде', 'life', 'в ядре звезды главной последовательности водород превращается в гелий с выделением энергии', 'world:dynamics/dk2astro/20'),
  ('proc:red_giant_expansion', 'расширение красного гиганта', 'life', 'после исчерпания водорода в ядре звезда расширяется и становится красным гигантом', 'world:dynamics/dk2astro/20'),
  ('proc:stellar_collapse', 'коллапс ядра звезды', 'failure', 'у массивной звезды ядро коллапсирует после исчерпания ядерного топлива', 'world:dynamics/dk2astro/20'),
  ('proc:supernova_explosion', 'вспышка сверхновой', 'failure', 'коллапс массивной звезды может сопровождаться взрывом сверхновой и выбросом вещества', 'world:dynamics/dk2astro/20'),
  ('proc:white_dwarf_cooling', 'остывание белого карлика', 'thermal', 'остаток маломассивной звезды постепенно остывает', 'world:dynamics/dk2astro/20'),
  ('proc:neutron_star_formation', 'образование нейтронной звезды', 'transformation', 'после коллапса ядра остаётся сверхплотная нейтронная звезда', 'world:dynamics/dk2astro/20'),
  ('proc:black_hole_formation', 'образование чёрной дыры', 'transformation', 'при достаточно массивном коллапсе образуется чёрная дыра', 'world:dynamics/dk2astro/20');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:stellar_lifecycle', 'object', 'obj:star', 'звезда'),
  ('proc:star_formation', 'object', 'obj:cloud', 'облако'),
  ('proc:protostar_contraction', 'object', 'obj:protostar', 'протозвезда'),
  ('proc:main_sequence_fusion', 'object', 'obj:star', 'звезда главной последовательности'),
  ('proc:red_giant_expansion', 'object', 'obj:red_giant', 'красный гигант'),
  ('proc:stellar_collapse', 'object', 'obj:star', 'ядро звезды'),
  ('proc:supernova_explosion', 'object', 'obj:supernova', 'сверхновая'),
  ('proc:white_dwarf_cooling', 'object', 'obj:white_dwarf', 'белый карлик'),
  ('proc:neutron_star_formation', 'object', 'obj:neutron_star', 'нейтронная звезда'),
  ('proc:black_hole_formation', 'object', 'obj:black_hole', 'чёрная дыра');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:stellar_lifecycle', 1, 'object.mass < object.mass_supernova_threshold', 'object', 'белый карлик', 'proc:white_dwarf_cooling', 1, 'звезда малой массы проходит стадии до белого карлика: масса {object.mass} масс Солнца меньше порога {object.mass_supernova_threshold}'),
  ('proc:stellar_lifecycle', 2, 'object.mass >= object.mass_black_hole_threshold', 'object', 'чёрная дыра', 'proc:black_hole_formation', 1, 'после сверхновой и коллапса образуется чёрная дыра: масса {object.mass} масс Солнца не меньше ориентира {object.mass_black_hole_threshold}'),
  ('proc:stellar_lifecycle', 3, 'object.mass >= object.mass_supernova_threshold and object.mass < object.mass_black_hole_threshold', 'object', 'нейтронная звезда', 'proc:neutron_star_formation', 1, 'массивная звезда проходит сверхновую и оставляет нейтронную звезду: масса {object.mass} масс Солнца');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:stellar_lifecycle', 'is_a', 'proc:a_lifecycle', 'стадии звезды идут по порядку от облака до конечного остатка', 'world:dynamics/dk2astro/20'),
  ('proc:stellar_lifecycle', 'is_a', 'proc:a_threshold', 'масса определяет пороговую ветвь конечного остатка', 'world:dynamics/dk2astro/20'),
  ('proc:stellar_lifecycle', 'concept', 'obj:stellar_lifecycle', 'понятие жизненного цикла звезды называет процесс', 'world:dynamics/dk2astro/20'),
  ('proc:stellar_lifecycle', 'concept', 'obj:star', 'звезда проходит этот жизненный цикл', 'world:dynamics/dk2astro/20'),
  ('proc:stellar_lifecycle', 'law', 'law:universal_gravitation', 'сжатие облака и коллапс определяются тяготением', 'world:dynamics/dk2astro/20'),
  ('proc:star_formation', 'part_of', 'proc:stellar_lifecycle', NULL, 'world:dynamics/dk2astro/20'),
  ('proc:protostar_contraction', 'part_of', 'proc:stellar_lifecycle', NULL, 'world:dynamics/dk2astro/20'),
  ('proc:main_sequence_fusion', 'part_of', 'proc:stellar_lifecycle', NULL, 'world:dynamics/dk2astro/20'),
  ('proc:red_giant_expansion', 'part_of', 'proc:stellar_lifecycle', NULL, 'world:dynamics/dk2astro/20'),
  ('proc:stellar_collapse', 'part_of', 'proc:stellar_lifecycle', NULL, 'world:dynamics/dk2astro/20'),
  ('proc:supernova_explosion', 'part_of', 'proc:stellar_lifecycle', NULL, 'world:dynamics/dk2astro/20'),
  ('proc:white_dwarf_cooling', 'part_of', 'proc:stellar_lifecycle', NULL, 'world:dynamics/dk2astro/20'),
  ('proc:neutron_star_formation', 'part_of', 'proc:stellar_lifecycle', NULL, 'world:dynamics/dk2astro/20'),
  ('proc:black_hole_formation', 'part_of', 'proc:stellar_lifecycle', NULL, 'world:dynamics/dk2astro/20'),
  ('proc:star_formation', 'is_a', 'proc:a_transformation', NULL, 'world:dynamics/dk2astro/20'),
  ('proc:protostar_contraction', 'is_a', 'proc:a_change', NULL, 'world:dynamics/dk2astro/20'),
  ('proc:main_sequence_fusion', 'is_a', 'proc:a_transformation', NULL, 'world:dynamics/dk2astro/20'),
  ('proc:red_giant_expansion', 'is_a', 'proc:a_change', NULL, 'world:dynamics/dk2astro/20'),
  ('proc:stellar_collapse', 'is_a', 'proc:a_failure', NULL, 'world:dynamics/dk2astro/20'),
  ('proc:supernova_explosion', 'is_a', 'proc:a_failure', NULL, 'world:dynamics/dk2astro/20'),
  ('proc:white_dwarf_cooling', 'is_a', 'proc:a_decay', NULL, 'world:dynamics/dk2astro/20'),
  ('proc:neutron_star_formation', 'is_a', 'proc:a_transformation', NULL, 'world:dynamics/dk2astro/20'),
  ('proc:black_hole_formation', 'is_a', 'proc:a_transformation', NULL, 'world:dynamics/dk2astro/20'),
  ('proc:star_formation', 'causes', 'proc:protostar_contraction', NULL, 'world:dynamics/dk2astro/20'),
  ('proc:protostar_contraction', 'causes', 'proc:main_sequence_fusion', NULL, 'world:dynamics/dk2astro/20'),
  ('proc:main_sequence_fusion', 'causes', 'proc:red_giant_expansion', NULL, 'world:dynamics/dk2astro/20'),
  ('proc:red_giant_expansion', 'enables', 'proc:stellar_collapse', 'ветвление зависит от массы звезды', 'world:dynamics/dk2astro/20'),
  ('proc:stellar_collapse', 'causes', 'proc:supernova_explosion', NULL, 'world:dynamics/dk2astro/20'),
  ('proc:red_giant_expansion', 'causes', 'proc:white_dwarf_cooling', 'ветвь малой массы', 'world:dynamics/dk2astro/20'),
  ('proc:supernova_explosion', 'causes', 'proc:neutron_star_formation', 'ветвь промежуточной массы', 'world:dynamics/dk2astro/20'),
  ('proc:supernova_explosion', 'causes', 'proc:black_hole_formation', 'ветвь очень большой массы', 'world:dynamics/dk2astro/20');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:stellar_lifecycle', 'proc:a_lifecycle', 'object.q', 'object.mass', 'world:dynamics/dk2astro/20'),
  ('proc:stellar_lifecycle', 'proc:a_lifecycle', 'object.q_limit', 'object.mass_supernova_threshold', 'world:dynamics/dk2astro/20');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:star', 'облако', 'протозвезда', 'proc:star_formation', 'облако сжимается под действием тяготения', 'self.mass > 0', 0, 'world:dynamics/dk2astro/20'),
  ('obj:star', 'протозвезда', 'главная последовательность', 'proc:protostar_contraction', 'в ядре начинается устойчивый синтез водорода', 'self.mass > 0', 0, 'world:dynamics/dk2astro/20'),
  ('obj:star', 'главная последовательность', 'красный гигант', 'proc:red_giant_expansion', 'водород в ядре исчерпан и звезда расширяется', 'self.mass > 0', 0, 'world:dynamics/dk2astro/20'),
  ('obj:star', 'красный гигант', 'белый карлик', 'proc:white_dwarf_cooling', 'начальная масса меньше приблизительного порога сверхновой', 'self.mass < self.mass_supernova_threshold', 0, 'world:dynamics/dk2astro/20'),
  ('obj:star', 'красный гигант', 'сверхновая', 'proc:supernova_explosion', 'начальная масса достигает порога коллапса ядра', 'self.mass >= self.mass_supernova_threshold', 0, 'world:dynamics/dk2astro/20'),
  ('obj:star', 'сверхновая', 'нейтронная звезда', 'proc:neutron_star_formation', 'после коллапса остаётся нейтронная звезда', 'self.mass < self.mass_black_hole_threshold', 0, 'world:dynamics/dk2astro/20'),
  ('obj:star', 'сверхновая', 'чёрная дыра', 'proc:black_hole_formation', 'коллапс достаточно массивного ядра образует чёрную дыру', 'self.mass >= self.mass_black_hole_threshold', 0, 'world:dynamics/dk2astro/20');

DELETE FROM rita_param_sym WHERE (sym, param) IN
  (('mass_supernova_threshold', 'mass_supernova_threshold'), ('mass_black_hole_threshold', 'mass_black_hole_threshold'));
REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('mass_supernova_threshold', 'mass_supernova_threshold', 'порог массы сверхновой', 'масса Солнца', 1),
  ('mass_black_hole_threshold', 'mass_black_hole_threshold', 'ориентир массы чёрной дыры', 'масса Солнца', 1);
