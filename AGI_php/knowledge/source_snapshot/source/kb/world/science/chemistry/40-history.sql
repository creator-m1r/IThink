-- Химия: история развития области — шаги rita_history по времени (source = 'world:chemistry/40').
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Шаги идут от выплавки меди до полимеров; более ранние
-- записи области (world:chemistry/20) заменяются этими же номерами n, чтобы хронология была единой и полной.

DELETE FROM rita_history WHERE source LIKE 'world:chemistry/40%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.chemistry', 1, -5000, 'V тысячелетие до н. э.', 'В V тысячелетии до н. э. на Ближнем Востоке люди выплавляли медь из руды.', 'obj:copper', 'world:chemistry/40 — Encyclopaedia Britannica, статья «Copper processing»'),
  ('dom:science.chemistry', 2, -3000, 'III тысячелетие до н. э.', 'В III тысячелетии до н. э. на Ближнем Востоке применяли оловянную бронзу — сплав меди с оловом.', 'obj:copper', 'world:chemistry/40 — Encyclopaedia Britannica, статья «Bronze Age»'),
  ('dom:science.chemistry', 3, -1200, 'около 1200 года до н. э.', 'Около 1200 года до н. э. на Ближнем Востоке начался железный век, когда железо постепенно получило широкое применение.', 'obj:iron', 'world:chemistry/40 — Encyclopaedia Britannica, статья «Iron Age»'),
  ('dom:science.chemistry', 4, 300, 'около III века', 'Около III века в Египте развивалась алхимия, в том числе представления о превращении металлов.', 'obj:gold', 'world:chemistry/40 — Encyclopaedia Britannica, статья «Alchemy»'),
  ('dom:science.chemistry', 5, 1661, '1661', 'В 1661 году Роберт Бойль в книге «Химик-скептик» предложил считать элементами вещества, которые нельзя разложить на более простые.', 'obj:chemical_element', 'world:chemistry/40 — Большая российская энциклопедия, статья «Бойль»'),
  ('dom:science.chemistry', 6, 1748, '1748', 'В 1748 году Михаил Ломоносов в письме Леонарду Эйлеру сформулировал общий принцип сохранения материи и движения.', 'obj:chemical_reaction', 'world:chemistry/40 — Большая российская энциклопедия, статья «Ломоносов Михаил Васильевич»'),
  ('dom:science.chemistry', 7, 1774, '1774', 'В 1774 году Джозеф Пристли получил кислород, нагревая оксид ртути.', 'obj:oxygen', 'world:chemistry/40 — Большая российская энциклопедия, статья «Кислород»'),
  ('dom:science.chemistry', 8, 1789, '1789', 'В 1789 году Антуан Лавуазье опубликовал «Элементарный учебник химии», изложив свою кислородную теорию горения.', 'obj:combustion', 'world:chemistry/40 — А. Лавуазье, «Элементарный учебник химии», 1789'),
  ('dom:science.chemistry', 9, 1803, '1803', 'В 1803 году Джон Дальтон изложил атомную теорию, согласно которой атомы разных элементов соединяются в определённых соотношениях.', 'obj:atom', 'world:chemistry/40 — Encyclopaedia Britannica, статья «John Dalton»'),
  ('dom:science.chemistry', 10, 1861, '1861', 'В 1861 году Александр Бутлеров создал теорию химического строения: свойства вещества зависят от порядка связей атомов в молекуле.', 'obj:molecule', 'world:chemistry/40 — Большая российская энциклопедия, статья «Бутлеров»'),
  ('dom:science.chemistry', 11, 1869, '1869', 'В 1869 году Дмитрий Менделеев открыл периодический закон химических элементов.', 'obj:chemical_element', 'world:chemistry/40 — Большая российская энциклопедия, статья «Менделеев»'),
  ('dom:science.chemistry', 12, 1896, '1896', 'В 1896 году Анри Беккерель обнаружил самопроизвольное излучение солей урана, открыв радиоактивность.', 'obj:atom', 'world:chemistry/40 — Encyclopaedia Britannica, статья «Henri Becquerel»'),
  ('dom:science.chemistry', 13, 1907, '1907', 'В 1907 году Лео Бакеланд разработал бакелит, одну из первых полностью синтетических пластмасс.', NULL, 'world:chemistry/40 — Encyclopaedia Britannica, статья «Bakelite»'),
  ('dom:science.chemistry', 14, 1913, '1913', 'В 1913 году Фредерик Содди ввёл термин «изотоп» для разновидностей одного элемента с различной атомной массой.', 'obj:atom', 'world:chemistry/40 — Encyclopaedia Britannica, статья «Frederick Soddy»'),
  ('dom:science.chemistry', 15, 1920, '1920', 'В 1920 году Герман Штаудингер предложил, что полимеры содержат длинные цепные молекулы с атомами, соединёнными химическими связями.', 'obj:molecule', 'world:chemistry/40 — Nobel Foundation, биография Германа Штаудингера');
