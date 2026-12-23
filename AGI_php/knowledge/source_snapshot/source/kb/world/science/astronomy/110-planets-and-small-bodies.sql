-- Астрономия: планеты и малые тела — Плутон и карликовые планеты, кольца Сатурна, Большое красное пятно,
-- пояс астероидов и пояс Койпера, облако Оорта, комета Галлея, спутники Ио, Европа и Титан, газовые гиганты.
-- Уже существующие планеты (Меркурий, Венера, Марс, Юпитер, Сатурн, Уран, Нептун) и карликовая планета здесь не
-- повторяются: они получают только связи и членство. Суть, связи и факты. Метка строк — world:astronomy/110.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Плутон», «Карликовая планета», «Сатурн», «Большое красное
-- пятно», «Пояс астероидов», «Пояс Койпера», «Облако Оорта», «Комета Галлея», «Церера», «Ио», «Европа (спутник
-- Юпитера)», «Титан (спутник Сатурна)», «Газовые гиганты»; учебник астрономии для средней школы.

DELETE FROM rita_concept WHERE source = 'world:astronomy/110';
DELETE FROM rita_relation WHERE source = 'world:astronomy/110';
DELETE FROM rita_essence WHERE source = 'world:astronomy/110';
DELETE FROM rita_domain_member WHERE source = 'world:astronomy/110';
DELETE FROM rita_lemma_cand WHERE source = 'world:astronomy/110';

-- Словарь знает «Плутон», «Европа», «Титан» и «Галлей», но имена Цереры, Ио, Оорта и Койпера в нём отсутствуют.
-- «Плутон» и «Европа» есть в большом словаре как имена собственные, и разбор принимал их за имена людей. Заводим
-- леммы по образцу похожих слов, чтобы эти слова читались как названия небесных тел.
REPLACE INTO rita_lemma_cand (lemma, pos, paradigm, gender, anim, status, source, rev) VALUES
  ('церера', 'NOUN', 'lx_db9a7a1b75', 'f', 0, 'confirmed', 'world:astronomy/110', 'kb'),
  ('ио', 'NOUN', 'lx_a00a61089a', 'f', 0, 'confirmed', 'world:astronomy/110', 'kb'),
  ('оорт', 'NOUN', 'lx_c9af2f1dd7', 'm', 1, 'confirmed', 'world:astronomy/110', 'kb'),
  ('койпер', 'NOUN', 'lx_c9af2f1dd7', 'm', 1, 'confirmed', 'world:astronomy/110', 'kb'),
  ('плутон', 'NOUN', 'lx_e673e09e41', 'm', 0, 'confirmed', 'world:astronomy/110', 'kb'),
  ('европа', 'NOUN', 'lx_ed9756a4b6', 'f', 0, 'confirmed', 'world:astronomy/110', 'kb');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:pluto', 'object', 'плутон', '', '', 'm', 'kb', 'world:astronomy/110', 'kb', NULL),
  ('obj:rings_of_saturn', 'object', 'кольцо', '', 'сатурн:gen_sg', 'n', 'kb', 'world:astronomy/110', 'kb', NULL),
  ('obj:great_red_spot', 'object', 'пятно', 'большой красный', '', 'n', 'kb', 'world:astronomy/110', 'kb', NULL),
  ('obj:asteroid_belt', 'object', 'пояс', '', 'астероид:gen_pl', 'm', 'kb', 'world:astronomy/110', 'kb', NULL),
  ('obj:oort_cloud', 'object', 'облако', '', 'оорт:gen_sg', 'n', 'kb', 'world:astronomy/110', 'kb', NULL),
  ('obj:halley_comet', 'object', 'комета', '', 'галлей:gen_sg', 'f', 'kb', 'world:astronomy/110', 'kb', NULL),
  ('obj:ceres', 'object', 'церера', '', '', 'f', 'kb', 'world:astronomy/110', 'kb', NULL),
  ('obj:io', 'object', 'ио', '', '', 'f', 'kb', 'world:astronomy/110', 'kb', NULL),
  ('obj:europa_moon', 'object', 'европа', '', '', 'f', 'kb', 'world:astronomy/110', 'kb', NULL),
  ('obj:titan_moon', 'object', 'титан', '', 'сатурн:gen_sg', 'm', 'kb', 'world:astronomy/110', 'kb', NULL),
  ('obj:gas_giant', 'object', 'гигант', 'газовый', '', 'm', 'kb', 'world:astronomy/110', 'kb', NULL),
  ('obj:kuiper_belt', 'object', 'пояс', '', 'койпер:gen_sg', 'm', 'kb', 'world:astronomy/110', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:pluto', 'is_a', 'obj:dwarf_planet', NULL, 1, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:pluto', 'part_of', 'obj:solar_system', NULL, 2, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:pluto', 'part_of', 'obj:kuiper_belt', NULL, 3, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:rings_of_saturn', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:rings_of_saturn', 'part_of', 'obj:saturn', NULL, 2, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:rings_of_saturn', 'made_of', 'obj:ice', NULL, 3, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:rings_of_saturn', 'made_of', 'obj:rock', NULL, 4, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:great_red_spot', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:great_red_spot', 'part_of', 'obj:jupiter', NULL, 2, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:asteroid_belt', 'is_a', 'obj:space', NULL, 1, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:asteroid_belt', 'part_of', 'obj:solar_system', NULL, 2, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:asteroid_belt', 'has_part', 'obj:asteroid', NULL, 3, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:oort_cloud', 'is_a', 'obj:space', NULL, 1, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:oort_cloud', 'part_of', 'obj:solar_system', NULL, 2, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:oort_cloud', 'made_of', 'obj:ice', NULL, 3, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:halley_comet', 'is_a', 'obj:comet', NULL, 1, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:halley_comet', 'part_of', 'obj:solar_system', NULL, 2, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:ceres', 'is_a', 'obj:dwarf_planet', NULL, 1, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:ceres', 'part_of', 'obj:asteroid_belt', NULL, 2, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:ceres', 'part_of', 'obj:solar_system', NULL, 3, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:io', 'is_a', 'obj:satellite', NULL, 1, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:io', 'part_of', 'obj:jupiter', NULL, 2, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:europa_moon', 'is_a', 'obj:satellite', NULL, 1, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:europa_moon', 'part_of', 'obj:jupiter', NULL, 2, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:titan_moon', 'is_a', 'obj:satellite', NULL, 1, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:titan_moon', 'part_of', 'obj:saturn', NULL, 2, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:gas_giant', 'is_a', 'obj:planet', NULL, 1, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:kuiper_belt', 'is_a', 'obj:space', NULL, 1, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:kuiper_belt', 'part_of', 'obj:solar_system', NULL, 2, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:kuiper_belt', 'has_part', 'obj:pluto', NULL, 3, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:jupiter', 'has_part', 'obj:io', 1, 2, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:jupiter', 'has_part', 'obj:europa_moon', 1, 3, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:jupiter', 'is_a', 'obj:gas_giant', NULL, 2, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:saturn', 'has_part', 'obj:titan_moon', 1, 2, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:saturn', 'has_part', 'obj:rings_of_saturn', 1, 3, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:saturn', 'is_a', 'obj:gas_giant', NULL, 2, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:solar_system', 'has_part', 'obj:asteroid_belt', NULL, 6, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:solar_system', 'has_part', 'obj:kuiper_belt', NULL, 7, 'kb', 'world:astronomy/110', 'kb'),
  ('obj:solar_system', 'has_part', 'obj:oort_cloud', NULL, 8, 'kb', 'world:astronomy/110', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:pluto', 1, 'essential', 'is_a', 'obj:dwarf_planet', 'плутон — карликовая планета Солнечной системы, которая до 2006 года считалась девятой планетой; у Плутона есть крупный спутник Харон', 'world:astronomy/110 — Большая российская энциклопедия, статья «Плутон»'),
  ('obj:pluto', 2, 'fact', 'fact', '', 'Плутон был открыт в 1930 году, а в 2006 году Международный астрономический союз отнёс его к карликовым планетам.', 'world:astronomy/110 — Большая российская энциклопедия, статья «Плутон»'),
  ('obj:rings_of_saturn', 1, 'essential', 'part_of', 'obj:saturn', 'кольцо сатурна — система частиц льда и камня, которая обращается вокруг Сатурна в плоскости его экватора', 'world:astronomy/110 — Большая российская энциклопедия, статья «Сатурн»'),
  ('obj:rings_of_saturn', 2, 'fact', 'fact', '', 'Кольца Сатурна состоят в основном из водяного льда, а их частицы имеют размер от пылинок до крупных глыб.', 'world:astronomy/110 — Большая российская энциклопедия, статья «Сатурн»'),
  ('obj:great_red_spot', 1, 'essential', 'part_of', 'obj:jupiter', 'большое красное пятно — долгоживущий вихрь в атмосфере Юпитера, который по размерам больше Земли', 'world:astronomy/110 — Большая российская энциклопедия, статья «Большое красное пятно»'),
  ('obj:great_red_spot', 2, 'fact', 'fact', '', 'Большое красное пятно наблюдается не менее полутора веков, а возможно, и дольше.', 'world:astronomy/110 — Большая российская энциклопедия, статья «Большое красное пятно»'),
  ('obj:asteroid_belt', 1, 'essential', 'is_a', 'obj:space', 'пояс астероидов — область Солнечной системы между орбитами Марса и Юпитера, в которой обращается множество астероидов', 'world:astronomy/110 — Большая российская энциклопедия, статья «Пояс астероидов»'),
  ('obj:asteroid_belt', 2, 'fact', 'fact', '', 'Самый крупный объект пояса астероидов — карликовая планета Церера.', 'world:astronomy/110 — Большая российская энциклопедия, статья «Пояс астероидов»'),
  ('obj:oort_cloud', 1, 'essential', 'is_a', 'obj:space', 'облако оорта — предполагаемая сферическая область из ледяных тел на окраине Солнечной системы, откуда приходят долгопериодические кометы', 'world:astronomy/110 — Большая российская энциклопедия, статья «Облако Оорта»'),
  ('obj:oort_cloud', 2, 'fact', 'fact', '', 'Облако Оорта не наблюдается напрямую: его существование следует из движения долгопериодических комет.', 'world:astronomy/110 — Большая российская энциклопедия, статья «Облако Оорта»'),
  ('obj:halley_comet', 1, 'essential', 'is_a', 'obj:comet', 'комета галлея — короткопериодическая комета, которая возвращается к Солнцу примерно каждые семьдесят шесть лет', 'world:astronomy/110 — Большая российская энциклопедия, статья «Комета Галлея»'),
  ('obj:halley_comet', 2, 'fact', 'fact', '', 'Последний раз комета Галлея прошла вблизи Солнца в 1986 году, а следующий раз ожидается в 2061 году.', 'world:astronomy/110 — Большая российская энциклопедия, статья «Комета Галлея»'),
  ('obj:ceres', 1, 'essential', 'is_a', 'obj:dwarf_planet', 'церера — карликовая планета и самый крупный объект пояса астероидов', 'world:astronomy/110 — Большая российская энциклопедия, статья «Церера»'),
  ('obj:ceres', 2, 'fact', 'fact', '', 'Церера была открыта в 1801 году итальянским астрономом Джузеппе Пьяцци.', 'world:astronomy/110 — Большая российская энциклопедия, статья «Церера»'),
  ('obj:io', 1, 'essential', 'is_a', 'obj:satellite', 'ио — спутник Юпитера, который известен как самое вулканически активное тело Солнечной системы', 'world:astronomy/110 — Большая российская энциклопедия, статья «Ио»'),
  ('obj:io', 2, 'fact', 'fact', '', 'Вулканы Ио выбрасывают серу и другие вещества на десятки километров над поверхностью.', 'world:astronomy/110 — Большая российская энциклопедия, статья «Ио»'),
  ('obj:europa_moon', 1, 'essential', 'is_a', 'obj:satellite', 'европа — спутник Юпитера, поверхность которого покрыта льдом, а под ним, возможно, находится океан жидкой воды', 'world:astronomy/110 — Большая российская энциклопедия, статья «Европа (спутник Юпитера)»'),
  ('obj:europa_moon', 2, 'fact', 'fact', '', 'Европу открыл Галилео Галилей в 1610 году.', 'world:astronomy/110 — Большая российская энциклопедия, статья «Галилей, Галилео»'),
  ('obj:titan_moon', 1, 'essential', 'is_a', 'obj:satellite', 'титан сатурна — крупнейший спутник Сатурна с плотной атмосферой из азота', 'world:astronomy/110 — Большая российская энциклопедия, статья «Титан (спутник Сатурна)»'),
  ('obj:titan_moon', 2, 'fact', 'fact', '', 'Титан открыл Христиан Гюйгенс в 1655 году.', 'world:astronomy/110 — Большая российская энциклопедия, статья «Гюйгенс, Христиан»'),
  ('obj:gas_giant', 1, 'essential', 'is_a', 'obj:planet', 'газовый гигант — планета, состоящая в основном из водорода и гелия и не имеющая твёрдой поверхности', 'world:astronomy/110 — Большая российская энциклопедия, статья «Газовые гиганты»'),
  ('obj:gas_giant', 2, 'fact', 'fact', '', 'В Солнечной системе к газовым гигантам относят Юпитер и Сатурн.', 'world:astronomy/110 — Большая российская энциклопедия, статья «Газовые гиганты»'),
  ('obj:kuiper_belt', 1, 'essential', 'is_a', 'obj:space', 'пояс койпера — область Солнечной системы за орбитой Нептуна, в которой обращается множество ледяных тел, включая Плутон', 'world:astronomy/110 — Большая российская энциклопедия, статья «Пояс Койпера»'),
  ('obj:kuiper_belt', 2, 'fact', 'fact', '', 'Первый объект пояса Койпера был обнаружен в 1992 году.', 'world:astronomy/110 — Большая российская энциклопедия, статья «Пояс Койпера»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.astronomy', 'obj:pluto', 'world:astronomy/110'),
  ('dom:science.astronomy', 'obj:rings_of_saturn', 'world:astronomy/110'),
  ('dom:science.astronomy', 'obj:great_red_spot', 'world:astronomy/110'),
  ('dom:science.astronomy', 'obj:asteroid_belt', 'world:astronomy/110'),
  ('dom:science.astronomy', 'obj:oort_cloud', 'world:astronomy/110'),
  ('dom:science.astronomy', 'obj:halley_comet', 'world:astronomy/110'),
  ('dom:science.astronomy', 'obj:ceres', 'world:astronomy/110'),
  ('dom:science.astronomy', 'obj:io', 'world:astronomy/110'),
  ('dom:science.astronomy', 'obj:europa_moon', 'world:astronomy/110'),
  ('dom:science.astronomy', 'obj:titan_moon', 'world:astronomy/110'),
  ('dom:science.astronomy', 'obj:gas_giant', 'world:astronomy/110'),
  ('dom:science.astronomy', 'obj:kuiper_belt', 'world:astronomy/110');
