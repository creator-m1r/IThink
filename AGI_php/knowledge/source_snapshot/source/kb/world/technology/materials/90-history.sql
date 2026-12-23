-- Материаловедение: продолжение истории области после первых образцов графена.
-- Метка строк — source = 'world:materials/90'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Encyclopaedia Britannica, статьи «Perovskite solar cell», «Graphene» и «Materials science»;
-- Nature Photonics, статья «Perovskite solar cells: an emerging photovoltaic technology»;
-- Advanced Materials, статьи «Two-Dimensional Nanomaterials Produced by Exfoliation of Ti3AlC2» и «Optically Transparent Wood from a Nanoporous Cellulose Template».

DELETE FROM rita_history WHERE source LIKE 'world:materials/90%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.materials', 15, 2009, '2009', 'В 2009 году исследователи показали, что перовскитные соединения могут работать как светопоглощающий слой солнечного элемента.', NULL, 'world:materials/90 — Encyclopaedia Britannica, статья «Perovskite solar cell»'),
  ('dom:technology.materials', 16, 2010, '2010', 'В 2010 году Андрей Гейм и Константин Новосёлов получили Нобелевскую премию по физике за исследования графена.', NULL, 'world:materials/90 — Нобелевская премия по физике 2010 года, пресс-релиз'),
  ('dom:technology.materials', 17, 2011, '2011', 'В 2011 году была опубликована работа о двумерных карбидах и нитридах переходных металлов, позднее получивших общее название максенов.', NULL, 'world:materials/90 — Advanced Materials, статья «Two-Dimensional Nanomaterials Produced by Exfoliation of Ti3AlC2»'),
  ('dom:technology.materials', 18, 2012, '2012', 'В 2012 году исследователи сообщили о твёрдотельных перовскитных солнечных элементах с заметно повышенной эффективностью.', NULL, 'world:materials/90 — Nature Photonics, статья «Perovskite solar cells: an emerging photovoltaic technology»'),
  ('dom:technology.materials', 19, 2014, '2014', 'В 2014 году были опубликованы результаты о прозрачной древесине, полученной удалением лигнина и заполнением пор прозрачным полимером.', NULL, 'world:materials/90 — Advanced Materials, статья «Optically Transparent Wood from a Nanoporous Cellulose Template»'),
  ('dom:technology.materials', 20, 2016, '2016', 'В 2016 году исследования двумерных материалов расширили применение слоистых структур для электроники, сенсоров и накопителей энергии.', NULL, 'world:materials/90 — Encyclopaedia Britannica, статья «Materials science»'),
  ('dom:technology.materials', 21, 2019, '2019', 'В 2019 году материаловедение активно развивало аддитивное производство металлических и керамических деталей с управляемой структурой.', NULL, 'world:materials/90 — Encyclopaedia Britannica, статья «Materials science»'),
  ('dom:technology.materials', 22, 2022, '2022', 'В 2022 году исследования материаловедения уделяли большое внимание переработке, снижению расхода сырья и созданию материалов с меньшим воздействием на окружающую среду.', NULL, 'world:materials/90 — Encyclopaedia Britannica, статья «Materials science»');
