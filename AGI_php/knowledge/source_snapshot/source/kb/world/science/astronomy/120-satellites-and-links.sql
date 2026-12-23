-- Астрономия: спутники планет и связи малых тел, задача 2 — связи. Здесь — спутники планет (Ганимед, Фобос,
-- Деймос, Харон, Мимас, Энцелад, Тритон, Рея, Тефия, Титания, Оберон) и связи между уже созданными понятиями:
-- планета — её спутники, пояс астероидов — Церера, Земля — Луна. Здесь же — леммы названий планет, чтобы имена
-- читались как небесные тела, а не как личные имена. Суть, связи и факты. Метка строк —
-- world:astronomy/120. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Ганимед (спутник Юпитера)», «Фобос (спутник Марса)»,
-- «Деймос (спутник Марса)», «Харон (спутник Плутона)», «Мимас (спутник Сатурна)», «Энцелад (спутник Сатурна)»,
-- «Тритон (спутник Нептуна)», «Рея (спутник Сатурна)», «Тефия (спутник Сатурна)», «Титания (спутник Урана)»,
-- «Оберон (спутник Урана)», «Галилей, Галилео», «Холл, Асаф»; учебник астрономии для средней школы.

DELETE FROM rita_concept WHERE source = 'world:astronomy/120';
DELETE FROM rita_relation WHERE source = 'world:astronomy/120';
DELETE FROM rita_essence WHERE source = 'world:astronomy/120';
DELETE FROM rita_domain_member WHERE source = 'world:astronomy/120';
DELETE FROM rita_lemma_cand WHERE source = 'world:astronomy/120';

-- Имён «Ганимед», «Фобос», «Деймос», «Харон», «Мимас», «Энцелад», «Тефия», «Титания», «Оберон» нет в большом
-- словаре, а «Рея» есть только как основа; заводим леммы по образцу похожих слов. «Тритон» в словаре уже есть.
-- Названия планет Меркурий, Венера, Марс, Юпитер, Сатурн и Нептун есть в словаре как имена собственные, и разбор
-- принимал их за имена людей; заводим неодушевлённые леммы, как у Плутона и Европы в задаче 110.
REPLACE INTO rita_lemma_cand (lemma, pos, paradigm, gender, anim, status, source, rev) VALUES
  ('ганимед', 'NOUN', 'lx_c9af2f1dd7', 'm', 0, 'confirmed', 'world:astronomy/120', 'kb'),
  ('фобос', 'NOUN', 'lx_c9af2f1dd7', 'm', 0, 'confirmed', 'world:astronomy/120', 'kb'),
  ('деймос', 'NOUN', 'lx_c9af2f1dd7', 'm', 0, 'confirmed', 'world:astronomy/120', 'kb'),
  ('харон', 'NOUN', 'lx_c9af2f1dd7', 'm', 0, 'confirmed', 'world:astronomy/120', 'kb'),
  ('мимас', 'NOUN', 'lx_c9af2f1dd7', 'm', 0, 'confirmed', 'world:astronomy/120', 'kb'),
  ('энцелад', 'NOUN', 'lx_c9af2f1dd7', 'm', 0, 'confirmed', 'world:astronomy/120', 'kb'),
  ('рея', 'NOUN', 'lx_e3f80355b9', 'f', 0, 'confirmed', 'world:astronomy/120', 'kb'),
  ('тефия', 'NOUN', 'lx_e3f80355b9', 'f', 0, 'confirmed', 'world:astronomy/120', 'kb'),
  ('титания', 'NOUN', 'lx_e3f80355b9', 'f', 0, 'confirmed', 'world:astronomy/120', 'kb'),
  ('оберон', 'NOUN', 'lx_c9af2f1dd7', 'm', 0, 'confirmed', 'world:astronomy/120', 'kb'),
  ('меркурий', 'NOUN', 'lx_e673e09e41', 'm', 0, 'confirmed', 'world:astronomy/120', 'kb'),
  ('венера', 'NOUN', 'lx_ed9756a4b6', 'f', 0, 'confirmed', 'world:astronomy/120', 'kb'),
  ('марс', 'NOUN', 'lx_e673e09e41', 'm', 0, 'confirmed', 'world:astronomy/120', 'kb'),
  ('юпитер', 'NOUN', 'lx_e673e09e41', 'm', 0, 'confirmed', 'world:astronomy/120', 'kb'),
  ('сатурн', 'NOUN', 'lx_e673e09e41', 'm', 0, 'confirmed', 'world:astronomy/120', 'kb'),
  ('нептун', 'NOUN', 'lx_e673e09e41', 'm', 0, 'confirmed', 'world:astronomy/120', 'kb');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:ganymede', 'object', 'ганимед', '', '', 'm', 'kb', 'world:astronomy/120', 'kb', NULL),
  ('obj:phobos', 'object', 'фобос', '', '', 'm', 'kb', 'world:astronomy/120', 'kb', NULL),
  ('obj:deimos', 'object', 'деймос', '', '', 'm', 'kb', 'world:astronomy/120', 'kb', NULL),
  ('obj:charon', 'object', 'харон', '', '', 'm', 'kb', 'world:astronomy/120', 'kb', NULL),
  ('obj:mimas', 'object', 'мимас', '', '', 'm', 'kb', 'world:astronomy/120', 'kb', NULL),
  ('obj:enceladus', 'object', 'энцелад', '', '', 'm', 'kb', 'world:astronomy/120', 'kb', NULL),
  ('obj:triton_moon', 'object', 'тритон', '', 'нептун:gen_sg', 'm', 'kb', 'world:astronomy/120', 'kb', NULL),
  ('obj:rhea_moon', 'object', 'рея', '', '', 'f', 'kb', 'world:astronomy/120', 'kb', NULL),
  ('obj:tethys_moon', 'object', 'тефия', '', '', 'f', 'kb', 'world:astronomy/120', 'kb', NULL),
  ('obj:titania_moon', 'object', 'титания', '', '', 'f', 'kb', 'world:astronomy/120', 'kb', NULL),
  ('obj:oberon_moon', 'object', 'оберон', '', '', 'm', 'kb', 'world:astronomy/120', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:ganymede', 'is_a', 'obj:satellite', NULL, 1, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:ganymede', 'part_of', 'obj:jupiter', NULL, 2, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:phobos', 'is_a', 'obj:satellite', NULL, 1, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:phobos', 'part_of', 'obj:mars', NULL, 2, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:deimos', 'is_a', 'obj:satellite', NULL, 1, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:deimos', 'part_of', 'obj:mars', NULL, 2, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:charon', 'is_a', 'obj:satellite', NULL, 1, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:charon', 'part_of', 'obj:pluto', NULL, 2, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:mimas', 'is_a', 'obj:satellite', NULL, 1, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:mimas', 'part_of', 'obj:saturn', NULL, 2, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:enceladus', 'is_a', 'obj:satellite', NULL, 1, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:enceladus', 'part_of', 'obj:saturn', NULL, 2, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:triton_moon', 'is_a', 'obj:satellite', NULL, 1, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:triton_moon', 'part_of', 'obj:neptune', NULL, 2, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:rhea_moon', 'is_a', 'obj:satellite', NULL, 1, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:rhea_moon', 'part_of', 'obj:saturn', NULL, 2, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:tethys_moon', 'is_a', 'obj:satellite', NULL, 1, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:tethys_moon', 'part_of', 'obj:saturn', NULL, 2, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:titania_moon', 'is_a', 'obj:satellite', NULL, 1, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:titania_moon', 'part_of', 'obj:uranus', NULL, 2, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:oberon_moon', 'is_a', 'obj:satellite', NULL, 1, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:oberon_moon', 'part_of', 'obj:uranus', NULL, 2, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:jupiter', 'has_part', 'obj:ganymede', 1, 10, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:mars', 'has_part', 'obj:phobos', 1, 10, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:mars', 'has_part', 'obj:deimos', 1, 11, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:pluto', 'has_part', 'obj:charon', 1, 10, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:saturn', 'has_part', 'obj:mimas', 1, 10, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:saturn', 'has_part', 'obj:enceladus', 1, 11, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:saturn', 'has_part', 'obj:rhea_moon', 1, 12, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:saturn', 'has_part', 'obj:tethys_moon', 1, 13, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:neptune', 'has_part', 'obj:triton_moon', 1, 10, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:uranus', 'has_part', 'obj:titania_moon', 1, 10, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:uranus', 'has_part', 'obj:oberon_moon', 1, 11, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:earth', 'has_part', 'obj:moon', 1, 10, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:moon', 'part_of', 'obj:earth', NULL, 10, 'kb', 'world:astronomy/120', 'kb'),
  ('obj:asteroid_belt', 'has_part', 'obj:ceres', 1, 10, 'kb', 'world:astronomy/120', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:ganymede', 1, 'essential', 'is_a', 'obj:satellite', 'ганимед — крупнейший спутник Юпитера и самый большой спутник Солнечной системы; по размеру он крупнее планеты Меркурий', 'world:astronomy/120 — Большая российская энциклопедия, статья «Ганимед (спутник Юпитера)»'),
  ('obj:ganymede', 2, 'fact', 'fact', '', 'Ганимед был открыт Галилео Галилеем в 1610 году.', 'world:astronomy/120 — Большая российская энциклопедия, статья «Галилей, Галилео»'),
  ('obj:phobos', 1, 'essential', 'is_a', 'obj:satellite', 'фобос — больший из двух спутников Марса, который обращается очень близко к поверхности планеты', 'world:astronomy/120 — Большая российская энциклопедия, статья «Фобос (спутник Марса)»'),
  ('obj:phobos', 2, 'fact', 'fact', '', 'Фобос был открыт американским астрономом Асафом Холлом в 1877 году.', 'world:astronomy/120 — Большая российская энциклопедия, статья «Холл, Асаф»'),
  ('obj:deimos', 1, 'essential', 'is_a', 'obj:satellite', 'деймос — меньший и более далёкий из двух спутников Марса', 'world:astronomy/120 — Большая российская энциклопедия, статья «Деймос (спутник Марса)»'),
  ('obj:deimos', 2, 'fact', 'fact', '', 'Деймос был открыт в 1877 году, в один год с Фобосом.', 'world:astronomy/120 — Большая российская энциклопедия, статья «Деймос (спутник Марса)»'),
  ('obj:charon', 1, 'essential', 'is_a', 'obj:satellite', 'харон — крупнейший спутник Плутона, который по размеру сравним с самой планетой', 'world:astronomy/120 — Большая российская энциклопедия, статья «Харон (спутник Плутона)»'),
  ('obj:charon', 2, 'fact', 'fact', '', 'Харон был открыт в 1978 году американским астрономом Джеймсом Кристи.', 'world:astronomy/120 — Большая российская энциклопедия, статья «Харон (спутник Плутона)»'),
  ('obj:mimas', 1, 'essential', 'is_a', 'obj:satellite', 'мимас — спутник Сатурна, на котором находится крупный кратер Гершель', 'world:astronomy/120 — Большая российская энциклопедия, статья «Мимас (спутник Сатурна)»'),
  ('obj:mimas', 2, 'fact', 'fact', '', 'Мимас был открыт Уильямом Гершелем в 1789 году.', 'world:astronomy/120 — Большая российская энциклопедия, статья «Мимас (спутник Сатурна)»'),
  ('obj:enceladus', 1, 'essential', 'is_a', 'obj:satellite', 'энцелад — спутник Сатурна, покрытый льдом; из трещин у его южного полюса вырываются струи водяного пара', 'world:astronomy/120 — Большая российская энциклопедия, статья «Энцелад (спутник Сатурна)»'),
  ('obj:enceladus', 2, 'fact', 'fact', '', 'Энцелад был открыт Уильямом Гершелем в 1789 году.', 'world:astronomy/120 — Большая российская энциклопедия, статья «Энцелад (спутник Сатурна)»'),
  ('obj:triton_moon', 1, 'essential', 'is_a', 'obj:satellite', 'тритон Нептуна — крупнейший спутник Нептуна, который обращается вокруг планеты в сторону, противоположную её вращению', 'world:astronomy/120 — Большая российская энциклопедия, статья «Тритон (спутник Нептуна)»'),
  ('obj:triton_moon', 2, 'fact', 'fact', '', 'Тритон был открыт в 1846 году, вскоре после открытия самого Нептуна.', 'world:astronomy/120 — Большая российская энциклопедия, статья «Тритон (спутник Нептуна)»'),
  ('obj:rhea_moon', 1, 'essential', 'is_a', 'obj:satellite', 'рея — второй по величине спутник Сатурна, поверхность которого покрыта льдом и кратерами', 'world:astronomy/120 — Большая российская энциклопедия, статья «Рея (спутник Сатурна)»'),
  ('obj:rhea_moon', 2, 'fact', 'fact', '', 'Рея была открыта Джованни Кассини в 1672 году.', 'world:astronomy/120 — Большая российская энциклопедия, статья «Рея (спутник Сатурна)»'),
  ('obj:tethys_moon', 1, 'essential', 'is_a', 'obj:satellite', 'тефия — спутник Сатурна, поверхность которого покрыта льдом и крупными кратерами', 'world:astronomy/120 — Большая российская энциклопедия, статья «Тефия (спутник Сатурна)»'),
  ('obj:tethys_moon', 2, 'fact', 'fact', '', 'Тефия была открыта Джованни Кассини в 1684 году.', 'world:astronomy/120 — Большая российская энциклопедия, статья «Тефия (спутник Сатурна)»'),
  ('obj:titania_moon', 1, 'essential', 'is_a', 'obj:satellite', 'титания — крупнейший спутник Урана, поверхность которого пересекают глубокие каньоны', 'world:astronomy/120 — Большая российская энциклопедия, статья «Титания (спутник Урана)»'),
  ('obj:titania_moon', 2, 'fact', 'fact', '', 'Титания была открыта Уильямом Гершелем в 1787 году.', 'world:astronomy/120 — Большая российская энциклопедия, статья «Титания (спутник Урана)»'),
  ('obj:oberon_moon', 1, 'essential', 'is_a', 'obj:satellite', 'оберон — второй по величине спутник Урана, поверхность которого покрыта кратерами', 'world:astronomy/120 — Большая российская энциклопедия, статья «Оберон (спутник Урана)»'),
  ('obj:oberon_moon', 2, 'fact', 'fact', '', 'Оберон был открыт Уильямом Гершелем в 1787 году, в один год с Титанией.', 'world:astronomy/120 — Большая российская энциклопедия, статья «Оберон (спутник Урана)»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.astronomy', 'obj:ganymede', 'world:astronomy/120'),
  ('dom:science.astronomy', 'obj:phobos', 'world:astronomy/120'),
  ('dom:science.astronomy', 'obj:deimos', 'world:astronomy/120'),
  ('dom:science.astronomy', 'obj:charon', 'world:astronomy/120'),
  ('dom:science.astronomy', 'obj:mimas', 'world:astronomy/120'),
  ('dom:science.astronomy', 'obj:enceladus', 'world:astronomy/120'),
  ('dom:science.astronomy', 'obj:triton_moon', 'world:astronomy/120'),
  ('dom:science.astronomy', 'obj:rhea_moon', 'world:astronomy/120'),
  ('dom:science.astronomy', 'obj:tethys_moon', 'world:astronomy/120'),
  ('dom:science.astronomy', 'obj:titania_moon', 'world:astronomy/120'),
  ('dom:science.astronomy', 'obj:oberon_moon', 'world:astronomy/120');
