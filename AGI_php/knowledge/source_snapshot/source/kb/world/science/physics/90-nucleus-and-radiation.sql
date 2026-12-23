-- Физика: ядро и излучение — деление и синтез ядер, цепная реакция, период полураспада, радиоактивный распад,
-- ионизирующее излучение и доза, ядерное топливо, замедлитель, управляющий стержень, теплоноситель, защита от
-- излучения, термоядерная реакция; события и причины цепочки «деление ядра → тепло → пар → турбина».
-- Метка строк — source = 'world:physics/90'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: А. В. Перышкин, «Физика. 9 класс»; Большая российская энциклопедия, статьи «Деление ядра»,
-- «Синтез ядер», «Цепная ядерная реакция», «Радиоактивность», «Период полураспада», «Ядерный реактор»,
-- «Ионизирующее излучение».

DELETE FROM rita_concept WHERE source = 'world:physics/90';
DELETE FROM rita_relation WHERE source = 'world:physics/90';
DELETE FROM rita_essence WHERE source = 'world:physics/90';
DELETE FROM rita_domain_member WHERE source = 'world:physics/90';
DELETE FROM rita_event WHERE source = 'world:physics/90';
DELETE FROM rita_causal WHERE source = 'world:physics/90';
DELETE FROM rita_history WHERE source LIKE 'world:physics/90%';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:nuclear_fission', 'object', 'деление', '', 'ядро:gen_sg', 'n', 'kb', 'world:physics/90', 'kb', NULL),
  ('obj:nuclear_fusion', 'object', 'синтез', '', 'ядро:gen_pl', 'm', 'kb', 'world:physics/90', 'kb', NULL),
  ('obj:half_life', 'object', 'период', '', 'полураспад:gen_sg', 'm', 'kb', 'world:physics/90', 'kb', NULL),
  ('obj:chain_reaction', 'object', 'реакция', 'цепной ядерный', '', 'f', 'kb', 'world:physics/90', 'kb', NULL),
  ('obj:radioactive_decay', 'object', 'распад', 'радиоактивный', '', 'm', 'kb', 'world:physics/90', 'kb', NULL),
  ('obj:ionizing_radiation', 'object', 'излучение', 'ионизирующий', '', 'n', 'kb', 'world:physics/90', 'kb', NULL),
  ('obj:radiation_dose', 'object', 'доза', '', 'излучение:gen_sg', 'f', 'kb', 'world:physics/90', 'kb', NULL),
  ('obj:nuclear_fuel', 'object', 'топливо', 'ядерный', '', 'n', 'kb', 'world:physics/90', 'kb', NULL),
  ('obj:moderator', 'object', 'замедлитель', '', 'нейтрон:gen_pl', 'm', 'kb', 'world:physics/90', 'kb', NULL),
  ('obj:control_rod', 'object', 'стержень', 'управляющий', '', 'm', 'kb', 'world:physics/90', 'kb', NULL),
  ('obj:coolant', 'object', 'теплоноситель', '', '', 'm', 'kb', 'world:physics/90', 'kb', NULL),
  ('obj:radiation_protection', 'object', 'защита', '', 'от излучение:gen_sg', 'f', 'kb', 'world:physics/90', 'kb', NULL),
  ('obj:thermonuclear_reaction', 'object', 'реакция', 'термоядерный', '', 'f', 'kb', 'world:physics/90', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:nuclear_fission', 'is_a', 'obj:nuclear_reaction', NULL, 1, 'kb', 'world:physics/90', 'kb'),
  ('obj:nuclear_fusion', 'is_a', 'obj:nuclear_reaction', NULL, 1, 'kb', 'world:physics/90', 'kb'),
  ('obj:half_life', 'is_a', 'obj:interval', NULL, 1, 'kb', 'world:physics/90', 'kb'),
  ('obj:chain_reaction', 'is_a', 'obj:nuclear_reaction', NULL, 1, 'kb', 'world:physics/90', 'kb'),
  ('obj:radioactive_decay', 'is_a', 'obj:radioactivity', NULL, 1, 'kb', 'world:physics/90', 'kb'),
  ('obj:ionizing_radiation', 'is_a', 'obj:radiation', NULL, 1, 'kb', 'world:physics/90', 'kb'),
  ('obj:radiation_dose', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:physics/90', 'kb'),
  ('obj:nuclear_fuel', 'is_a', 'obj:fuel', NULL, 1, 'kb', 'world:physics/90', 'kb'),
  ('obj:moderator', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:physics/90', 'kb'),
  ('obj:control_rod', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:physics/90', 'kb'),
  ('obj:coolant', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:physics/90', 'kb'),
  ('obj:radiation_protection', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:physics/90', 'kb'),
  ('obj:thermonuclear_reaction', 'is_a', 'obj:nuclear_fusion', NULL, 1, 'kb', 'world:physics/90', 'kb'),
  ('obj:nuclear_reactor', 'has_part', 'obj:nuclear_fuel', 1, 1, 'kb', 'world:physics/90', 'kb'),
  ('obj:nuclear_reactor', 'has_part', 'obj:moderator', 1, 2, 'kb', 'world:physics/90', 'kb'),
  ('obj:nuclear_reactor', 'has_part', 'obj:control_rod', NULL, 3, 'kb', 'world:physics/90', 'kb'),
  ('obj:nuclear_reactor', 'has_part', 'obj:coolant', 1, 4, 'kb', 'world:physics/90', 'kb'),
  ('obj:nuclear_fuel', 'used_for', 'act:process', NULL, 1, 'kb', 'world:physics/90', 'kb'),
  ('obj:moderator', 'used_for', 'act:process', NULL, 1, 'kb', 'world:physics/90', 'kb'),
  ('obj:control_rod', 'used_for', 'act:process', NULL, 1, 'kb', 'world:physics/90', 'kb'),
  ('obj:coolant', 'used_for', 'act:process', NULL, 1, 'kb', 'world:physics/90', 'kb'),
  ('obj:nuclear_fission', 'has_quality', 'obj:energy', NULL, 1, 'kb', 'world:physics/90', 'kb'),
  ('obj:nuclear_fusion', 'has_quality', 'obj:energy', NULL, 1, 'kb', 'world:physics/90', 'kb'),
  ('obj:chain_reaction', 'has_quality', 'obj:energy', NULL, 1, 'kb', 'world:physics/90', 'kb'),
  ('obj:half_life', 'has_quality', 'obj:time', NULL, 1, 'kb', 'world:physics/90', 'kb'),
  ('obj:radiation_dose', 'has_quality', 'obj:energy', NULL, 1, 'kb', 'world:physics/90', 'kb'),
  ('obj:ionizing_radiation', 'has_quality', 'obj:energy', NULL, 1, 'kb', 'world:physics/90', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:nuclear_fission', 1, 'essential', 'is_a', 'obj:nuclear_reaction', 'деление ядра — распад тяжёлого атомного ядра на два осколка с выделением энергии', 'world:physics/90'),
  ('obj:nuclear_fission', 2, 'fact', 'fact', '', 'При делении ядра урана выделяется энергия, которую используют на атомных электростанциях.', 'world:physics/90'),
  ('obj:nuclear_fission', 3, 'fact', 'fact', '', 'Деление ядра вызывают нейтроны, попавшие в ядро.', 'world:physics/90'),
  ('obj:nuclear_fusion', 1, 'essential', 'is_a', 'obj:nuclear_reaction', 'синтез ядер — соединение лёгких атомных ядер в более тяжёлое ядро с выделением энергии', 'world:physics/90'),
  ('obj:nuclear_fusion', 2, 'fact', 'fact', '', 'Синтез ядер идёт в звёздах и служит источником их энергии.', 'world:physics/90'),
  ('obj:half_life', 1, 'essential', 'is_a', 'obj:interval', 'период полураспада — промежуток времени, за который распадается половина атомных ядер радиоактивного образца', 'world:physics/90'),
  ('obj:half_life', 2, 'fact', 'fact', '', 'Период полураспада у разных радиоактивных изотопов различается от долей секунды до миллиардов лет.', 'world:physics/90'),
  ('obj:chain_reaction', 1, 'essential', 'is_a', 'obj:nuclear_reaction', 'цепная ядерная реакция — ядерная реакция, в которой нейтроны вызывают деление всё новых ядер', 'world:physics/90'),
  ('obj:chain_reaction', 2, 'fact', 'fact', '', 'Цепная ядерная реакция идёт в атомном реакторе и в ядерном заряде.', 'world:physics/90'),
  ('obj:radioactive_decay', 1, 'essential', 'is_a', 'obj:radioactivity', 'радиоактивный распад — самопроизвольное превращение неустойчивого атомного ядра с испусканием частиц и излучения', 'world:physics/90'),
  ('obj:radioactive_decay', 2, 'fact', 'fact', '', 'Радиоактивный распад не зависит от температуры и давления в обычных условиях.', 'world:physics/90'),
  ('obj:ionizing_radiation', 1, 'essential', 'is_a', 'obj:radiation', 'ионизирующее излучение — излучение, которое отрывает электроны от атомов и молекул вещества', 'world:physics/90'),
  ('obj:ionizing_radiation', 2, 'fact', 'fact', '', 'Рентгеновское и гамма-излучение относятся к ионизирующему излучению.', 'world:physics/90'),
  ('obj:radiation_dose', 1, 'essential', 'is_a', 'obj:physical_quantity', 'доза излучения — мера энергии ионизирующего излучения, переданной веществу', 'world:physics/90'),
  ('obj:radiation_dose', 2, 'fact', 'fact', '', 'Дозу излучения измеряют дозиметром.', 'world:physics/90'),
  ('obj:nuclear_fuel', 1, 'essential', 'is_a', 'obj:fuel', 'ядерное топливо — вещество, ядра которого при делении выделяют тепло в реакторе', 'world:physics/90'),
  ('obj:nuclear_fuel', 2, 'fact', 'fact', '', 'Ядерное топливо помещают в герметичные тепловыделяющие элементы.', 'world:physics/90'),
  ('obj:moderator', 1, 'essential', 'is_a', 'obj:substance', 'замедлитель нейтронов — вещество, которое уменьшает скорость быстрых нейтронов в реакторе', 'world:physics/90'),
  ('obj:moderator', 2, 'fact', 'fact', '', 'В качестве замедлителя нейтронов применяют воду и графит.', 'world:physics/90'),
  ('obj:control_rod', 1, 'essential', 'is_a', 'obj:part_notion', 'управляющий стержень — стержень из материала, который поглощает нейтроны и управляет цепной реакцией', 'world:physics/90'),
  ('obj:control_rod', 2, 'fact', 'fact', '', 'Управляющие стержни вводят в активную зону реактора, чтобы замедлить цепную реакцию.', 'world:physics/90'),
  ('obj:coolant', 1, 'essential', 'is_a', 'obj:substance', 'теплоноситель — жидкость или газ, который переносит тепло от реактора к парогенератору', 'world:physics/90'),
  ('obj:coolant', 2, 'fact', 'fact', '', 'В качестве теплоносителя в реакторах используют воду.', 'world:physics/90'),
  ('obj:radiation_protection', 1, 'essential', 'is_a', 'obj:thing', 'защита от излучения — экран или материал, который ослабляет ионизирующее излучение', 'world:physics/90'),
  ('obj:radiation_protection', 2, 'fact', 'fact', '', 'Для защиты от излучения применяют свинец и толстые слои бетона.', 'world:physics/90'),
  ('obj:thermonuclear_reaction', 1, 'essential', 'is_a', 'obj:nuclear_fusion', 'термоядерная реакция — синтез лёгких ядер, который идёт при очень высокой температуре', 'world:physics/90'),
  ('obj:thermonuclear_reaction', 2, 'fact', 'fact', '', 'Термоядерные реакции идут в недрах звёзд.', 'world:physics/90');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:chain_reaction_goes', 'obj:chain_reaction', 'sg', 'возникать/возникнуть', '', 0, NULL, 'world:physics/90'),
  ('ev:nuclear_fission_occurs', 'obj:nuclear_fission', 'sg', 'происходить', '', 0, NULL, 'world:physics/90'),
  ('ev:nuclear_fuel_releases_heat', 'obj:nuclear_fuel', 'sg', 'выделять', 'теплота:acc_sg', 0, NULL, 'world:physics/90'),
  ('ev:coolant_carries_heat', 'obj:coolant', 'sg', 'переносить', 'теплота:acc_sg', 0, NULL, 'world:physics/90'),
  ('ev:reactor_heats_water', 'obj:nuclear_reactor', 'sg', 'нагревать', 'вода:acc_sg', 0, NULL, 'world:physics/90'),
  ('ev:control_rod_absorbs_neutrons', 'obj:control_rod', 'sg', 'поглощать', 'нейтрон:acc_pl', 0, NULL, 'world:physics/90'),
  ('ev:moderator_slows_neutrons', 'obj:moderator', 'sg', 'замедлять', 'нейтрон:acc_pl', 0, NULL, 'world:physics/90'),
  ('ev:atomic_nuclei_join', 'obj:atomic_nucleus', 'pl', 'соединяться', '', 0, NULL, 'world:physics/90'),
  ('ev:nuclear_fusion_releases_energy', 'obj:nuclear_fusion', 'sg', 'выделять', 'энергия:acc_sg', 0, NULL, 'world:physics/90'),
  ('ev:radioactive_decay_emits_radiation', 'obj:radioactive_decay', 'sg', 'испускать', 'излучение:acc_sg', 0, NULL, 'world:physics/90'),
  ('ev:ionizing_radiation_appears', 'obj:ionizing_radiation', 'sg', 'появляться', '', 0, NULL, 'world:physics/90'),
  ('ev:radiation_dose_accumulates', 'obj:radiation_dose', 'sg', 'накапливаться', '', 0, NULL, 'world:physics/90'),
  ('ev:radiation_protection_absorbs', 'obj:radiation_protection', 'sg', 'поглощать', 'излучение:acc_sg', 0, NULL, 'world:physics/90'),
  ('ev:ionizing_radiation_damages', 'obj:ionizing_radiation', 'sg', 'повреждать', 'клетка:acc_pl', 0, NULL, 'world:physics/90');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:neutron_hits_nucleus', 'ev:chain_reaction_goes', 1, 'world:physics/90'),
  ('ev:chain_reaction_goes', 'ev:nuclear_fission_occurs', 1, 'world:physics/90'),
  ('ev:nuclear_fission_occurs', 'ev:nuclear_fuel_releases_heat', 1, 'world:physics/90'),
  ('ev:nuclear_fuel_releases_heat', 'ev:coolant_carries_heat', 1, 'world:physics/90'),
  ('ev:coolant_carries_heat', 'ev:reactor_heats_water', 1, 'world:physics/90'),
  ('ev:reactor_heats_water', 'ev:water_boils', 1, 'world:physics/90'),
  ('ev:water_boils', 'ev:steam_turns_turbine', 1, 'world:physics/90'),
  ('ev:chain_reaction_goes', 'ev:control_rod_absorbs_neutrons', 2, 'world:physics/90'),
  ('ev:chain_reaction_goes', 'ev:moderator_slows_neutrons', 3, 'world:physics/90'),
  ('ev:atomic_nuclei_join', 'ev:nuclear_fusion_releases_energy', 1, 'world:physics/90'),
  ('ev:radioactive_decay_emits_radiation', 'ev:ionizing_radiation_appears', 1, 'world:physics/90'),
  ('ev:ionizing_radiation_appears', 'ev:radiation_dose_accumulates', 1, 'world:physics/90'),
  ('ev:ionizing_radiation_appears', 'ev:ionizing_radiation_damages', 2, 'world:physics/90'),
  ('ev:ionizing_radiation_appears', 'ev:radiation_protection_absorbs', 3, 'world:physics/90');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.physics', 23, 2015, '2015', 'В 2015 году Нобелевская премия по физике была присуждена за открытие осцилляций нейтрино, показывающих, что нейтрино имеют массу.', 'obj:particle', 'world:physics/90 — Нобелевская премия по физике 2015 года, NobelPrize.org'),
  ('dom:science.physics', 24, 2022, '2022', 'В 2022 году установка National Ignition Facility впервые сообщила о термоядерном зажигании мишени с энергетическим выходом реакции выше энергии лазерного импульса, достигшей мишени.', 'obj:nuclear_fusion', 'world:physics/90 — U.S. Department of Energy, «NNSA Announces Achievement of Fusion Ignition»'),
  ('dom:science.physics', 25, 2023, '2023', 'В 2023 году в экспериментах JET был получен рекордный выход энергии при управляемом термоядерном синтезе.', 'obj:nuclear_fusion', 'world:physics/90 — EUROfusion, «JET breaks record for fusion energy»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.physics', 'obj:nuclear_fission', 'world:physics/90'),
  ('dom:science.physics', 'obj:nuclear_fusion', 'world:physics/90'),
  ('dom:science.physics', 'obj:half_life', 'world:physics/90'),
  ('dom:science.physics', 'obj:chain_reaction', 'world:physics/90'),
  ('dom:science.physics', 'obj:radioactive_decay', 'world:physics/90'),
  ('dom:science.physics', 'obj:ionizing_radiation', 'world:physics/90'),
  ('dom:science.physics', 'obj:radiation_dose', 'world:physics/90'),
  ('dom:science.physics', 'obj:nuclear_fuel', 'world:physics/90'),
  ('dom:science.physics', 'obj:moderator', 'world:physics/90'),
  ('dom:science.physics', 'obj:control_rod', 'world:physics/90'),
  ('dom:science.physics', 'obj:coolant', 'world:physics/90'),
  ('dom:science.physics', 'obj:radiation_protection', 'world:physics/90'),
  ('dom:science.physics', 'obj:thermonuclear_reaction', 'world:physics/90');
