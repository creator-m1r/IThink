-- Мебель и её производство, задача 4: история области. Шаги идут по времени, n = 1, 2, … — от стула Древнего Египта
-- и средневековых сундуков и лавок через гнутую мебель Тонета, промышленную фанеру и ДСП к МДФ и станкам с числовым
-- программным управлением. Новых понятий нет: в колонке concept — понятия ветви и картины мира, о которых шаг.
-- Метка строк — source = 'world:furniture/40'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Encyclopaedia Britannica (статьи «Chair», «Furniture», «Cabinet», «Michael Thonet», «Upholstery»,
-- «Plywood», «Marcel Breuer», «Adhesive», «Particleboard», «IKEA», «Medium-density fibreboard»); Большая российская
-- энциклопедия (статьи «Мебель», «Стул», «Фанера», «Древесно-стружечная плита»); учебник «Технология
-- деревообработки».

DELETE FROM rita_history WHERE source LIKE 'world:furniture/40%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.furniture', 1, -2600, 'около 2600 года до н. э.', 'Около 2600 года до н. э. в Древнем Египте делали стулья с резными ножками и спинкой; один такой стул найден в гробнице царицы Хетепхерес.', 'obj:chair', 'world:furniture/40 — Encyclopaedia Britannica, статья «Chair»'),
  ('dom:technology.furniture', 2, -500, 'V век до н. э.', 'В V веке до н. э. в Древней Греции появился клисмос — стул с изогнутыми ножками и спинкой, удобный для сидения с опорой.', 'obj:chair', 'world:furniture/40 — Encyclopaedia Britannica, статья «Furniture»'),
  ('dom:technology.furniture', 3, 1200, 'Средние века', 'В Средние века в Европе самой распространённой мебелью были сундук и лавка: сундук служил и хранилищем, и сиденьем.', 'obj:furniture', 'world:furniture/40 — Encyclopaedia Britannica, статья «Furniture»'),
  ('dom:technology.furniture', 4, 1500, 'XVI век', 'В XVI веке в Европе распространились шкафы с дверцами и полками, в которых хранили посуду, книги и одежду.', 'obj:wardrobe', 'world:furniture/40 — Encyclopaedia Britannica, статья «Cabinet»'),
  ('dom:technology.furniture', 5, 1830, '1830', 'В 1830 году Михаэль Тонет начал опыты с гнутой древесиной: полосы шпона склеивали и изгибали в формах.', 'obj:furniture', 'world:furniture/40 — Encyclopaedia Britannica, статья «Michael Thonet»'),
  ('dom:technology.furniture', 6, 1850, 'середина XIX века', 'В середине XIX века в мягкой мебели стали широко применять металлические пружины, которые делали сиденье упругим.', 'obj:upholstered_furniture', 'world:furniture/40 — Encyclopaedia Britannica, статья «Upholstery»'),
  ('dom:technology.furniture', 7, 1859, '1859', 'В 1859 году фирма Тонета выпустила стул № 14 из гнутой древесины, который собирали из немногих деталей и перевозили в разобранном виде.', 'obj:chair', 'world:furniture/40 — Encyclopaedia Britannica, статья «Michael Thonet»'),
  ('dom:technology.furniture', 8, 1900, 'конец XIX века', 'В конце XIX века наладили промышленный выпуск фанеры — листов из склеенных слоёв древесного шпона.', 'obj:plywood', 'world:furniture/40 — Encyclopaedia Britannica, статья «Plywood»'),
  ('dom:technology.furniture', 9, 1925, '1925', 'В 1925 году Марсель Бройер сделал стул из стальных трубок, положив начало мебели из трубчатого металла.', 'obj:chair', 'world:furniture/40 — Encyclopaedia Britannica, статья «Marcel Breuer»'),
  ('dom:technology.furniture', 10, 1930, '1930-е годы', 'В 1930-е годы синтетические клеи сделали фанеру водостойкой, и её стали применять в мебели и строительстве.', 'obj:plywood', 'world:furniture/40 — Encyclopaedia Britannica, статья «Adhesive»'),
  ('dom:technology.furniture', 11, 1940, '1940-е годы', 'В 1940-е годы в Германии наладили производство древесно-стружечных плит из стружек и связующего, которые заменили дорогую фанеру.', 'obj:particleboard', 'world:furniture/40 — Encyclopaedia Britannica, статья «Particleboard»'),
  ('dom:technology.furniture', 12, 1956, '1956', 'В 1956 году шведская компания IKEA начала продавать мебель в разобранном виде, которую покупатель собирал сам.', 'obj:cabinet_furniture', 'world:furniture/40 — Encyclopaedia Britannica, статья «IKEA»'),
  ('dom:technology.furniture', 13, 1965, '1960-е годы', 'В 1960-е годы в США освоили выпуск древесноволокнистой плиты средней плотности — МДФ.', 'obj:mdf', 'world:furniture/40 — Encyclopaedia Britannica, статья «Medium-density fibreboard»'),
  ('dom:technology.furniture', 14, 1970, '1970-е годы', 'В 1970-е годы станки с числовым программным управлением начали применять на мебельных предприятиях для раскроя, присадки и фрезерования деталей.', 'obj:cnc_machine', 'world:furniture/40 — учебник «Технология деревообработки»');
