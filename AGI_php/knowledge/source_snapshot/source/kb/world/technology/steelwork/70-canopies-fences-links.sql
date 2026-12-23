-- Металлоконструкции: навесы, заборы и откатные ворота — части, крепление и назначение.
-- Метка строк — source = 'world:steelwork/70'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Новые понятия: закладная деталь, обрешётка, водосток, нащельник, столб забора, поперечина забора,
-- секция забора, заглушка столба, штакетник, рама ворот, створка ворот, ролик ворот, шина ворот,
-- замок ворот, петля калитки.
-- Существующие понятия (obj:canopy, obj:corrugated_sheet, obj:purlin, obj:steel_fence, obj:sliding_gate,
-- obj:wicket, obj:steel_upright, obj:truss, obj:site_welding) не создаются заново, а получают связи и факты.
-- Сведения: СП 16.13330.2017 «Стальные конструкции»; ГОСТ 23118-2019 «Конструкции стальные строительные»;
-- ГОСТ 24045-2016 «Профили стальные листовые гнутые с трапециевидными гофрами для строительства»;
-- ГОСТ 25772-2021 «Ограждения лестниц, балконов и крыш стальные».

DELETE FROM rita_concept WHERE source = 'world:steelwork/70';
DELETE FROM rita_relation WHERE source = 'world:steelwork/70';
DELETE FROM rita_essence WHERE source = 'world:steelwork/70';
DELETE FROM rita_domain_member WHERE source = 'world:steelwork/70';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:embedded_part', 'object', 'закладная', '', '', 'f', 'kb', 'world:steelwork/70', 'kb', NULL),
  ('obj:roof_batten', 'object', 'обрешётка', '', '', 'f', 'kb', 'world:steelwork/70', 'kb', NULL),
  ('obj:gutter', 'object', 'водосток', '', '', 'm', 'kb', 'world:steelwork/70', 'kb', NULL),
  ('obj:roof_flashing', 'object', 'нащельник', '', '', 'm', 'kb', 'world:steelwork/70', 'kb', NULL),
  ('obj:fence_post', 'object', 'столб', '', 'забор:gen_sg', 'm', 'kb', 'world:steelwork/70', 'kb', NULL),
  ('obj:fence_crossbar', 'object', 'поперечина', '', 'забор:gen_sg', 'f', 'kb', 'world:steelwork/70', 'kb', NULL),
  ('obj:fence_section', 'object', 'секция', '', 'забор:gen_sg', 'f', 'kb', 'world:steelwork/70', 'kb', NULL),
  ('obj:fence_cap', 'object', 'заглушка', '', 'столб:gen_sg', 'f', 'kb', 'world:steelwork/70', 'kb', NULL),
  ('obj:picket_fence', 'object', 'штакетник', '', '', 'm', 'kb', 'world:steelwork/70', 'kb', NULL),
  ('obj:gate_frame', 'object', 'рама', '', 'ворота:gen_sg', 'f', 'kb', 'world:steelwork/70', 'kb', NULL),
  ('obj:gate_leaf', 'object', 'створка', '', 'ворота:gen_sg', 'f', 'kb', 'world:steelwork/70', 'kb', NULL),
  ('obj:gate_roller', 'object', 'ролик', '', 'ворота:gen_sg', 'm', 'kb', 'world:steelwork/70', 'kb', NULL),
  ('obj:gate_guide', 'object', 'шина', '', 'ворота:gen_sg', 'f', 'kb', 'world:steelwork/70', 'kb', NULL),
  ('obj:gate_lock', 'object', 'замок', '', 'ворота:gen_sg', 'm', 'kb', 'world:steelwork/70', 'kb', NULL),
  ('obj:wicket_hinge', 'object', 'петля', '', 'калитка:gen_sg', 'f', 'kb', 'world:steelwork/70', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:embedded_part', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:embedded_part', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:embedded_part', 'part_of', 'obj:foundation', NULL, 2, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:embedded_part', 'used_for', 'act:fasten', NULL, 3, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:embedded_part', 'has_quality', 'obj:strength', NULL, 4, 'kb', 'world:steelwork/70', 'kb'),

  ('obj:roof_batten', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:roof_batten', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:roof_batten', 'part_of', 'obj:canopy', NULL, 2, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:roof_batten', 'used_for', 'act:build_houses', NULL, 3, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:roof_batten', 'has_quality', 'obj:strength', NULL, 4, 'kb', 'world:steelwork/70', 'kb'),

  ('obj:gutter', 'is_a', 'obj:pipe', NULL, 1, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:gutter', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:gutter', 'part_of', 'obj:canopy', NULL, 2, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:gutter', 'used_for', 'act:move', NULL, 3, 'kb', 'world:steelwork/70', 'kb'),

  ('obj:roof_flashing', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:roof_flashing', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:roof_flashing', 'part_of', 'obj:canopy', NULL, 2, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:roof_flashing', 'used_for', 'act:build_houses', NULL, 3, 'kb', 'world:steelwork/70', 'kb'),

  ('obj:fence_post', 'is_a', 'obj:steel_upright', NULL, 1, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:fence_post', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:fence_post', 'part_of', 'obj:fence_section', NULL, 2, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:fence_post', 'used_for', 'act:guard_house', NULL, 3, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:fence_post', 'has_quality', 'obj:strength', NULL, 4, 'kb', 'world:steelwork/70', 'kb'),

  ('obj:fence_crossbar', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:fence_crossbar', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:fence_crossbar', 'part_of', 'obj:fence_section', NULL, 2, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:fence_crossbar', 'used_for', 'act:guard_house', NULL, 3, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:fence_crossbar', 'has_quality', 'obj:strength', NULL, 4, 'kb', 'world:steelwork/70', 'kb'),

  ('obj:fence_section', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:fence_section', 'has_part', 'obj:fence_post', 2, 1, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:fence_section', 'has_part', 'obj:fence_crossbar', 2, 2, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:fence_section', 'has_part', 'obj:corrugated_sheet', 1, 3, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:fence_section', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:fence_section', 'part_of', 'obj:steel_fence', NULL, 2, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:fence_section', 'used_for', 'act:guard_house', NULL, 3, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:fence_section', 'has_quality', 'obj:strength', NULL, 4, 'kb', 'world:steelwork/70', 'kb'),

  ('obj:fence_cap', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:fence_cap', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:fence_cap', 'part_of', 'obj:fence_post', NULL, 2, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:fence_cap', 'used_for', 'act:build_houses', NULL, 3, 'kb', 'world:steelwork/70', 'kb'),

  ('obj:picket_fence', 'is_a', 'obj:steel_fence', NULL, 1, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:picket_fence', 'has_part', 'obj:fence_post', NULL, 1, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:picket_fence', 'has_part', 'obj:fence_crossbar', NULL, 2, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:picket_fence', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:picket_fence', 'used_for', 'act:guard_house', NULL, 3, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:picket_fence', 'has_quality', 'obj:strength', NULL, 4, 'kb', 'world:steelwork/70', 'kb'),

  ('obj:gate_frame', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:gate_frame', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:gate_frame', 'part_of', 'obj:gate_leaf', NULL, 2, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:gate_frame', 'used_for', 'act:guard_house', NULL, 3, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:gate_frame', 'has_quality', 'obj:strength', NULL, 4, 'kb', 'world:steelwork/70', 'kb'),

  ('obj:gate_leaf', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:gate_leaf', 'has_part', 'obj:gate_frame', 1, 1, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:gate_leaf', 'has_part', 'obj:corrugated_sheet', 1, 2, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:gate_leaf', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:gate_leaf', 'part_of', 'obj:sliding_gate', NULL, 2, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:gate_leaf', 'used_for', 'act:guard_house', NULL, 3, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:gate_leaf', 'has_quality', 'obj:strength', NULL, 4, 'kb', 'world:steelwork/70', 'kb'),

  ('obj:gate_roller', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:gate_roller', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:gate_roller', 'part_of', 'obj:sliding_gate', NULL, 2, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:gate_roller', 'used_for', 'act:move', NULL, 3, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:gate_roller', 'has_quality', 'obj:strength', NULL, 4, 'kb', 'world:steelwork/70', 'kb'),

  ('obj:gate_guide', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:gate_guide', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:gate_guide', 'part_of', 'obj:sliding_gate', NULL, 2, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:gate_guide', 'used_for', 'act:move', NULL, 3, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:gate_guide', 'has_quality', 'obj:strength', NULL, 4, 'kb', 'world:steelwork/70', 'kb'),

  ('obj:gate_lock', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:gate_lock', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:gate_lock', 'part_of', 'obj:sliding_gate', NULL, 2, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:gate_lock', 'used_for', 'act:guard_house', NULL, 3, 'kb', 'world:steelwork/70', 'kb'),

  ('obj:wicket_hinge', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:wicket_hinge', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:wicket_hinge', 'part_of', 'obj:wicket', NULL, 2, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:wicket_hinge', 'used_for', 'act:move', NULL, 3, 'kb', 'world:steelwork/70', 'kb'),

  ('obj:canopy', 'has_part', 'obj:roof_batten', NULL, 21, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:canopy', 'has_part', 'obj:gutter', 1, 22, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:canopy', 'has_part', 'obj:roof_flashing', NULL, 23, 'kb', 'world:steelwork/70', 'kb'),

  ('obj:steel_fence', 'has_part', 'obj:fence_section', NULL, 20, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:purlin', 'used_for', 'act:build_houses', NULL, 20, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:sliding_gate', 'has_part', 'obj:gate_frame', 1, 20, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:sliding_gate', 'has_part', 'obj:gate_leaf', 1, 21, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:sliding_gate', 'has_part', 'obj:gate_roller', 2, 22, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:sliding_gate', 'has_part', 'obj:gate_guide', 1, 23, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:sliding_gate', 'has_part', 'obj:gate_lock', 1, 24, 'kb', 'world:steelwork/70', 'kb'),
  ('obj:wicket', 'has_part', 'obj:wicket_hinge', 2, 20, 'kb', 'world:steelwork/70', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:embedded_part', 1, 'essential', 'is_a', 'obj:part', 'закладная — стальная деталь, заложенная в бетон фундамента или стены, к которой прикрепляют конструкцию', 'world:steelwork/70 — ГОСТ 23118-2019 «Конструкции стальные строительные»'),
  ('obj:embedded_part', 2, 'fact', 'fact', '', 'Закладную деталь ставят до бетонирования, а её открытую часть приваривают к металлоконструкции.', 'world:steelwork/70 — ГОСТ 23118-2019 «Конструкции стальные строительные»'),
  ('obj:roof_batten', 1, 'essential', 'is_a', 'obj:part', 'обрешётка — основание из балок или досок, уложенное по прогонам и поддерживающее кровельный лист', 'world:steelwork/70 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:roof_batten', 2, 'fact', 'fact', '', 'Шаг обрешётки выбирают по несущей способности кровельного листа и нагрузке от снега.', 'world:steelwork/70 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:gutter', 1, 'essential', 'is_a', 'obj:pipe', 'водосток — устройство для сбора и отвода воды с кровли', 'world:steelwork/70 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:gutter', 2, 'fact', 'fact', '', 'Водосток отводит воду от стен и фундамента, чтобы они меньше намокали.', 'world:steelwork/70 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:roof_flashing', 1, 'essential', 'is_a', 'obj:part', 'нащельник — узкая накладка, закрывающая стык листов кровли или панелей', 'world:steelwork/70 — ГОСТ 24045-2016 «Профили стальные листовые гнутые с трапециевидными гофрами для строительства»'),
  ('obj:roof_flashing', 2, 'fact', 'fact', '', 'Нащельник защищает стык от дождя и снега и придаёт кровле законченный вид.', 'world:steelwork/70 — ГОСТ 24045-2016 «Профили стальные листовые гнутые с трапециевидными гофрами для строительства»'),
  ('obj:fence_post', 1, 'essential', 'is_a', 'obj:steel_upright', 'столб забора — вертикальная опора забора, которую закрепляют в грунте или фундаменте', 'world:steelwork/70 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:fence_post', 2, 'fact', 'fact', '', 'Столб забора передаёт нагрузку от секций и ветра на грунт.', 'world:steelwork/70 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:fence_crossbar', 1, 'essential', 'is_a', 'obj:part', 'поперечина забора — горизонтальный элемент забора, на который крепят заполнение', 'world:steelwork/70 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:fence_crossbar', 2, 'fact', 'fact', '', 'Поперечины соединяют столбы и держат гофрированный лист или планки заполнения.', 'world:steelwork/70 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:fence_section', 1, 'essential', 'is_a', 'obj:part', 'секция забора — участок забора между двумя столбами', 'world:steelwork/70 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:fence_section', 2, 'fact', 'fact', '', 'Секцию забора собирают из столбов, поперечин и заполнения и ставят на фундамент.', 'world:steelwork/70 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:fence_cap', 1, 'essential', 'is_a', 'obj:part', 'заглушка столба — деталь, закрывающая верхний торец столба забора', 'world:steelwork/70 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:fence_cap', 2, 'fact', 'fact', '', 'Заглушка мешает воде попадать внутрь столба и защищает его от коррозии.', 'world:steelwork/70 — СП 28.13330.2017 «Защита строительных конструкций от коррозии»'),
  ('obj:picket_fence', 1, 'essential', 'is_a', 'obj:steel_fence', 'штакетник — забор из отдельных узких планок, прикреплённых к поперечинам', 'world:steelwork/70 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:picket_fence', 2, 'fact', 'fact', '', 'Штакетник пропускает свет и воздух, поэтому его часто ставят на границе участка.', 'world:steelwork/70 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:gate_frame', 1, 'essential', 'is_a', 'obj:part', 'рама ворот — несущая основа створки ворот', 'world:steelwork/70 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:gate_frame', 2, 'fact', 'fact', '', 'Раму ворот сваривают из профильных труб и обшивают гофрированным листом.', 'world:steelwork/70 — ГОСТ 23118-2019 «Конструкции стальные строительные»'),
  ('obj:gate_leaf', 1, 'essential', 'is_a', 'obj:part', 'створка ворот — подвижная часть ворот, закрывающая проезд', 'world:steelwork/70 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:gate_leaf', 2, 'fact', 'fact', '', 'Створку откатных ворот ставят на ролики, которые катятся по направляющей.', 'world:steelwork/70 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:gate_roller', 1, 'essential', 'is_a', 'obj:part', 'ролик ворот — деталь откатных ворот, которая перекатывается по направляющей', 'world:steelwork/70 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:gate_roller', 2, 'fact', 'fact', '', 'Ролики принимают массу створки и позволяют ей двигаться вдоль забора с малым усилием.', 'world:steelwork/70 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:gate_guide', 1, 'essential', 'is_a', 'obj:part', 'шина ворот — направляющая, по которой катятся ролики откатных ворот', 'world:steelwork/70 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:gate_guide', 2, 'fact', 'fact', '', 'Шину ворот закрепляют на фундаменте или на столбах и выставляют по уровню.', 'world:steelwork/70 — ГОСТ 23118-2019 «Конструкции стальные строительные»'),
  ('obj:gate_lock', 1, 'essential', 'is_a', 'obj:part', 'замок ворот — устройство, запирающее створку ворот', 'world:steelwork/70 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:gate_lock', 2, 'fact', 'fact', '', 'Замок ворот ставят на створку и ответную часть, чтобы ворота нельзя было открыть снаружи.', 'world:steelwork/70 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:wicket_hinge', 1, 'essential', 'is_a', 'obj:part', 'петля калитки — шарнирная деталь, на которой калитка поворачивается', 'world:steelwork/70 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:wicket_hinge', 2, 'fact', 'fact', '', 'Петли калитки приваривают к столбу и к раме створки.', 'world:steelwork/70 — ГОСТ 23118-2019 «Конструкции стальные строительные»'),

  ('obj:corrugated_sheet', 3, 'fact', 'fact', '', 'Кровельный профлист — это гофрированный лист, который укладывают на прогоны или обрешётку кровли.', 'world:steelwork/70 — ГОСТ 24045-2016 «Профили стальные листовые гнутые с трапециевидными гофрами для строительства»'),
  ('obj:steel_fence', 3, 'fact', 'fact', '', 'Забор, заполненный гофрированным листом, называют забором из профнастила.', 'world:steelwork/70 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:sliding_gate', 3, 'fact', 'fact', '', 'Откатные ворота — ворота, створка которых сдвигается вдоль забора по направляющей.', 'world:steelwork/70 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:site_welding', 3, 'fact', 'fact', '', 'Сварку на монтаже выполняют на месте установки конструкции, а шов проверяют после остывания.', 'world:steelwork/70 — ГОСТ 23118-2019 «Конструкции стальные строительные»'),
  ('obj:truss', 3, 'fact', 'fact', '', 'Ферму навеса ставят на стойки, а по её верхнему поясу укладывают прогоны.', 'world:steelwork/70 — СП 16.13330.2017 «Стальные конструкции»'),
  ('obj:steel_upright', 3, 'fact', 'fact', '', 'Стойку навеса закрепляют на фундаменте анкерными болтами или закладными деталями.', 'world:steelwork/70 — СП 16.13330.2017 «Стальные конструкции»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.steelwork', 'obj:embedded_part', 'world:steelwork/70'),
  ('dom:technology.steelwork', 'obj:roof_batten', 'world:steelwork/70'),
  ('dom:technology.steelwork', 'obj:gutter', 'world:steelwork/70'),
  ('dom:technology.steelwork', 'obj:roof_flashing', 'world:steelwork/70'),
  ('dom:technology.steelwork', 'obj:fence_post', 'world:steelwork/70'),
  ('dom:technology.steelwork', 'obj:fence_crossbar', 'world:steelwork/70'),
  ('dom:technology.steelwork', 'obj:fence_section', 'world:steelwork/70'),
  ('dom:technology.steelwork', 'obj:fence_cap', 'world:steelwork/70'),
  ('dom:technology.steelwork', 'obj:picket_fence', 'world:steelwork/70'),
  ('dom:technology.steelwork', 'obj:gate_frame', 'world:steelwork/70'),
  ('dom:technology.steelwork', 'obj:gate_leaf', 'world:steelwork/70'),
  ('dom:technology.steelwork', 'obj:gate_roller', 'world:steelwork/70'),
  ('dom:technology.steelwork', 'obj:gate_guide', 'world:steelwork/70'),
  ('dom:technology.steelwork', 'obj:gate_lock', 'world:steelwork/70'),
  ('dom:technology.steelwork', 'obj:wicket_hinge', 'world:steelwork/70');
