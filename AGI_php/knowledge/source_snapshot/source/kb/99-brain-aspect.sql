-- Стороны явления (RitaAspect, Rita/docs/53-ASPECTS.md, D-275r): предметная сущность явления и среды, где оно бывает, —
-- отдельный слой поверх дерева родов. Одно явление — несколько сторон: электричество по сущности физическое и бывает в
-- природе (молния), в технике (ток в сети) и в организме (нервный импульс). Дерево родов не трогается: понятие не
-- переносят к другому роду, а добавляют ему стороны.
--   сущность (essence) — что это за явление: физическое, химическое, биологическое, общественное, психическое, математическое;
--   среда (medium)     — где оно бывает: в природе, в технике, в организме, в обществе, в быту.
-- Стороны выводятся правилами (области знания, следствия) и даются источником (Luna, человек) с примером; правила — данные.
CREATE TABLE IF NOT EXISTS rita_aspect_term (
  id       VARCHAR(30) PRIMARY KEY,
  kind     VARCHAR(10) NOT NULL,        -- essence | medium
  n        INTEGER NOT NULL,          -- порядок выбора: от частного к общему (физическое — последним, самое общее)
  name_ru  VARCHAR(60) NOT NULL,
  about_ru TEXT NOT NULL
);
DELETE FROM rita_aspect_term;
INSERT INTO rita_aspect_term (id, kind, n, name_ru, about_ru) VALUES
  ('asp:physical', 'essence', 6, 'физическое', 'движение, силы, поля, энергия, превращения без изменения состава вещества'),
  ('asp:chemical', 'essence', 1, 'химическое', 'превращение веществ с изменением состава'),
  ('asp:biological', 'essence', 2, 'биологическое', 'жизнь организмов и их сообществ'),
  ('asp:social', 'essence', 4, 'общественное', 'отношения и действия людей и их групп'),
  ('asp:mental', 'essence', 3, 'психическое', 'восприятие, память, мышление, чувства'),
  ('asp:mathematical', 'essence', 5, 'математическое', 'отношения величин и форм, отвлечённые от вещества'),
  ('env:nature', 'medium', 1, 'в природе', 'без участия человека'),
  ('env:technology', 'medium', 2, 'в технике', 'в машинах, устройствах, сооружениях, производстве'),
  ('env:organism', 'medium', 3, 'в организме', 'в теле живого'),
  ('env:society', 'medium', 4, 'в обществе', 'среди людей, в хозяйстве, в городе'),
  ('env:everyday', 'medium', 5, 'в быту', 'дома, на кухне, в повседневной жизни');

-- Правила вывода сторон. kind:
--   domain  — понятие в области, начало адреса которой pattern (dom:science.physics…), получает сторону aspect;
--   implies — у понятия есть сторона pattern и нет ни одной из unless_any — получает aspect (среда «техника» без своей
--             сущности — явление физическое: техника — среда, а не природа явления);
--   genus   — понятие — вид pattern (is_a) — получает aspect.
-- Правило, ставшее неверным, не удаляют, а выключают (on_ = 0) с пометкой.
CREATE TABLE IF NOT EXISTS rita_aspect_rule (
  n          INTEGER PRIMARY KEY,
  kind       VARCHAR(10) NOT NULL,
  pattern    VARCHAR(80) NOT NULL,
  aspect     VARCHAR(30) NOT NULL,
  unless_any VARCHAR(200) NOT NULL DEFAULT '',
  on_        INTEGER NOT NULL DEFAULT 1,
  about_ru   TEXT NOT NULL
);
DELETE FROM rita_aspect_rule;
INSERT INTO rita_aspect_rule (n, kind, pattern, aspect, unless_any, on_, about_ru) VALUES
  (1, 'domain', 'dom:science.physics', 'asp:physical', '', 1, 'физика изучает физические явления'),
  (2, 'domain', 'dom:science.physics', 'env:nature', '', 1, 'явления физики бывают в природе (свет, звук, электричество, тяготение)'),
  (3, 'domain', 'dom:science.astronomy', 'asp:physical', '', 1, 'небесные тела и излучение'),
  (4, 'domain', 'dom:science.astronomy', 'env:nature', '', 1, 'космос — природа'),
  (5, 'domain', 'dom:science.geography', 'env:nature', '', 1, 'география — природа Земли'),
  (6, 'domain', 'dom:science.geology', 'env:nature', '', 1, 'геология — недра и рельеф'),
  (7, 'domain', 'dom:science.geology', 'asp:physical', '', 1, 'процессы в недрах — физические'),
  (8, 'domain', 'dom:science.chemistry', 'asp:chemical', '', 1, 'химия изучает превращения веществ'),
  (9, 'domain', 'dom:science.biology', 'asp:biological', '', 1, 'биология — живое'),
  (10, 'domain', 'dom:science.biology', 'env:nature', '', 1, 'живое — часть природы'),
  (11, 'domain', 'dom:science.medicine', 'asp:biological', '', 1, 'медицина — тело и болезни'),
  (12, 'domain', 'dom:science.medicine', 'env:organism', '', 1, 'болезни и процессы — в организме'),
  (13, 'domain', 'dom:technology', 'env:technology', '', 1, 'техника — среда'),
  (14, 'domain', 'dom:everyday', 'env:everyday', '', 1, 'быт — среда'),
  (15, 'domain', 'dom:society', 'asp:social', '', 1, 'общество'),
  (16, 'domain', 'dom:society', 'env:society', '', 1, 'общество — среда'),
  (17, 'domain', 'dom:science.economics', 'asp:social', '', 1, 'хозяйство — отношения людей'),
  (18, 'domain', 'dom:science.economics', 'env:society', '', 1, 'хозяйство — в обществе'),
  (19, 'domain', 'dom:science.sociology', 'asp:social', '', 1, 'социология'),
  (20, 'domain', 'dom:science.sociology', 'env:society', '', 1, 'социология'),
  (21, 'domain', 'dom:science.psychology', 'asp:mental', '', 1, 'психология — психика'),
  (22, 'domain', 'dom:science.mathematics', 'asp:mathematical', '', 1, 'математика'),
  (23, 'domain', 'dom:science.law', 'asp:social', '', 1, 'право — отношения людей'),
  (24, 'domain', 'dom:science.history', 'asp:social', '', 1, 'история — жизнь обществ'),
  (25, 'genus', 'obj:chemical_reaction', 'asp:chemical', '', 1, 'реакция — химическое явление'),
  (26, 'genus', 'obj:disease', 'env:organism', '', 1, 'болезнь — в организме'),
  (27, 'genus', 'obj:disease', 'asp:biological', '', 1, 'болезнь — биологическое явление'),
  (28, 'implies', 'env:technology', 'asp:physical', 'asp:chemical,asp:biological,asp:social,asp:mental,asp:mathematical', 1, 'явление в технике без своей сущности — физическое'),
  (29, 'implies', 'env:everyday', 'asp:physical', 'asp:chemical,asp:biological,asp:social,asp:mental,asp:mathematical', 1, 'явление в быту без своей сущности — физическое'),
  (30, 'implies', 'asp:biological', 'env:nature', 'env:organism,env:technology,env:everyday,env:society', 1, 'биологическое без своей среды — в природе');

-- Стороны от источника: Luna, человек. Пример обязателен — сторона без примера не принимается проверкой.
CREATE TABLE IF NOT EXISTS rita_aspect (
  concept  VARCHAR(60) NOT NULL,
  aspect   VARCHAR(30) NOT NULL,
  example  TEXT NOT NULL,
  source   VARCHAR(80) NOT NULL,
  PRIMARY KEY (concept, aspect, source)
);
REPLACE INTO rita_aspect (concept, aspect, example, source) VALUES
  ('obj:electricity', 'asp:physical', 'движение заряженных частиц', 'kb:99-aspect'),
  ('obj:electricity', 'env:nature', 'молния', 'kb:99-aspect'),
  ('obj:electricity', 'env:technology', 'ток в электросети', 'kb:99-aspect'),
  ('obj:electricity', 'env:organism', 'нервный импульс', 'kb:99-aspect'),
  ('obj:diffusion', 'asp:physical', 'перемешивание молекул без внешней силы', 'kb:99-aspect'),
  ('obj:diffusion', 'env:nature', 'запах цветов расходится в воздухе', 'kb:99-aspect'),
  ('obj:freezing', 'asp:physical', 'переход воды в лёд', 'kb:99-aspect'),
  ('obj:freezing', 'env:nature', 'лёд на реке зимой', 'kb:99-aspect'),
  ('obj:frost_heaving', 'asp:physical', 'вода в грунте замерзает и расширяется', 'kb:99-aspect'),
  ('obj:frost_heaving', 'env:nature', 'вспучивание почвы зимой', 'kb:99-aspect'),
  ('obj:absorption_spectrum', 'asp:physical', 'атомы поглощают свет определённых длин волн', 'kb:99-aspect'),
  ('obj:absorption_spectrum', 'env:nature', 'тёмные линии в спектре Солнца', 'kb:99-aspect'),
  ('obj:smoke', 'asp:physical', 'мелкие частицы горения в воздухе', 'kb:99-aspect'),
  ('obj:smoke', 'env:nature', 'дым лесного пожара и вулкана', 'kb:99-aspect'),
  ('obj:urban_heat_island', 'asp:physical', 'асфальт и стены накапливают тепло', 'kb:99-aspect'),
  ('obj:contact_corrosion', 'asp:chemical', 'окисление металла в паре с более благородным металлом', 'kb:99-aspect'),
  ('obj:food_spoilage', 'asp:biological', 'размножение микробов в пище', 'kb:99-aspect'),
  ('obj:food_spoilage', 'env:everyday', 'прокисшее молоко', 'kb:99-aspect'),
  ('obj:contact_corrosion', 'env:technology', 'стальной болт в алюминиевой детали', 'kb:99-aspect'),
  ('obj:urban_heat_island', 'env:society', 'в городе теплее, чем в пригороде', 'kb:99-aspect'),
  ('obj:laminar_flow', 'asp:physical', 'слои жидкости текут не перемешиваясь', 'kb:99-aspect'),
  ('obj:laminar_flow', 'env:nature', 'медленное течение вязкой лавы', 'kb:99-aspect'),
  ('obj:laminar_flow', 'env:organism', 'кровь в мелких сосудах', 'kb:99-aspect'),
  ('obj:laminar_flow', 'env:technology', 'масло в тонком зазоре подшипника', 'kb:99-aspect');

-- Показ рода по сторонам: род genus называет среду lacks («природное» — в природе); у понятия этой среды нет, а сущность
-- aspect есть — в ответе «что такое» род называется shown (короткое замыкание — физическое, а не природное явление).
-- lacks = '*' — частная сущность (химическая, биологическая…) называет род всегда: «коррозия — химическое явление», даже если
-- бывает в природе; физическое явление в природе остаётся природным (электричество, молния). Сомнение d:r:essence-over-nature.
CREATE TABLE IF NOT EXISTS rita_aspect_genus (
  genus  VARCHAR(60) NOT NULL,
  lacks  VARCHAR(30) NOT NULL,
  aspect VARCHAR(30) NOT NULL,
  shown  VARCHAR(60) NOT NULL,
  PRIMARY KEY (genus, aspect)
);
DELETE FROM rita_aspect_genus;
INSERT INTO rita_aspect_genus (genus, lacks, aspect, shown) VALUES
  ('obj:natural_phenomenon', 'env:nature', 'asp:physical', 'obj:physical_phenomenon'),
  ('obj:natural_phenomenon', '*', 'asp:chemical', 'obj:chemical_phenomenon'),
  ('obj:natural_phenomenon', '*', 'asp:biological', 'obj:biological_phenomenon'),
  ('obj:natural_phenomenon', '*', 'asp:social', 'obj:social_phenomenon'),
  ('obj:natural_phenomenon', '*', 'asp:mental', 'obj:mental_phenomenon');
