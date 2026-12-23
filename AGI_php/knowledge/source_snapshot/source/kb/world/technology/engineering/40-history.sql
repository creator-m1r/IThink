-- Инженерное проектирование: история области — шаги от купола Брунеллески и машин Леонардо до начертательной
-- геометрии Монжа, сетчатых оболочек Шухова, Эйфелевой башни, Единой системы конструкторской документации,
-- первых программ черчения на экране (Sketchpad) и твердотельного моделирования. Шаги идут по времени, n = 1, 2, …
-- Метка строк — source = 'world:engineering/40'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Encyclopaedia Britannica, статьи «Filippo Brunelleschi», «Leonardo da Vinci», «Gaspard Monge»,
-- «Crystal Palace», «Eiffel Tower», «Vladimir Grigoryevich Shukhov», «Golden Gate Bridge»,
-- «Finite element method», «Computer graphics», «Computer-aided design», «AutoCAD», «SolidWorks»;
-- ГОСТ 2.001-2013 «Единая система конструкторской документации. Общие положения».

DELETE FROM rita_history WHERE source LIKE 'world:engineering/40%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.engineering', 1, 1436, '1436', 'В 1436 году во Флоренции завершили купол собора Санта-Мария-дель-Фьоре, построенный по проекту Филиппо Брунеллески без внутренних лесов.', 'obj:construction', 'world:engineering/40 — Encyclopaedia Britannica, статья «Filippo Brunelleschi»'),
  ('dom:technology.engineering', 2, 1480, 'около 1480 года', 'Около 1480 года Леонардо да Винчи выполнил множество технических рисунков и проектов машин, включая летательные аппараты и подъёмные устройства.', 'obj:engineering', 'world:engineering/40 — Encyclopaedia Britannica, статья «Leonardo da Vinci»'),
  ('dom:technology.engineering', 3, 1799, '1799', 'В 1799 году Гаспар Монж опубликовал «Начертательную геометрию» — науку об изображении пространственных фигур на плоскости, ставшую основой инженерного черчения.', 'obj:drawing', 'world:engineering/40 — Encyclopaedia Britannica, статья «Gaspard Monge»'),
  ('dom:technology.engineering', 4, 1851, '1851', 'В 1851 году в Лондоне для Всемирной выставки построили Хрустальный дворец — сборное сооружение из чугуна и стекла по проекту Джозефа Пакстона.', 'obj:construction', 'world:engineering/40 — Encyclopaedia Britannica, статья «Crystal Palace»'),
  ('dom:technology.engineering', 5, 1889, '1889', 'В 1889 году в Париже к Всемирной выставке возвели Эйфелеву башню высотой около трёхсот метров — решётчатую металлическую конструкцию по проекту Гюстава Эйфеля.', 'obj:construction', 'world:engineering/40 — Encyclopaedia Britannica, статья «Eiffel Tower»'),
  ('dom:technology.engineering', 6, 1896, '1896', 'В 1896 году Владимир Шухов построил для Всероссийской выставки в Нижнем Новгороде первую сетчатую гиперболоидную башню и применил сетчатые оболочки в покрытиях.', 'obj:construction', 'world:engineering/40 — Encyclopaedia Britannica, статья «Vladimir Grigoryevich Shukhov»'),
  ('dom:technology.engineering', 7, 1937, '1937', 'В 1937 году открыли мост Золотые Ворота в Сан-Франциско — висячий мост с главным пролётом около тысячи двухсот восьмидесяти метров.', 'obj:construction', 'world:engineering/40 — Encyclopaedia Britannica, статья «Golden Gate Bridge»'),
  ('dom:technology.engineering', 8, 1956, '1956', 'В 1956 году группа американских инженеров опубликовала работу, положившую начало методу конечных элементов — численному расчёту сложных конструкций.', 'obj:calculation', 'world:engineering/40 — Encyclopaedia Britannica, статья «Finite element method»'),
  ('dom:technology.engineering', 9, 1963, '1963', 'В 1963 году Айвен Сазерленд создал Sketchpad — первую программу для черчения на экране, в которой рисунок строили световым пером.', 'obj:cad', 'world:engineering/40 — Encyclopaedia Britannica, статья «Computer graphics»'),
  ('dom:technology.engineering', 10, 1968, '1968', 'В 1968 году в СССР ввели Единую систему конструкторской документации — свод государственных стандартов на оформление чертежей и других конструкторских документов.', 'obj:drawing', 'world:engineering/40 — ГОСТ 2.001-2013 «Единая система конструкторской документации. Общие положения»'),
  ('dom:technology.engineering', 11, 1973, '1973', 'В 1973 году в Кембриджском университете под руководством Яна Брейда создали систему BUILD — одну из первых программ трёхмерного твердотельного моделирования.', 'obj:model_3d', 'world:engineering/40 — Encyclopaedia Britannica, статья «Computer-aided design»'),
  ('dom:technology.engineering', 12, 1982, '1982', 'В 1982 году фирма Autodesk выпустила программу AutoCAD — систему автоматизированного черчения для персональных компьютеров.', 'obj:cad', 'world:engineering/40 — Encyclopaedia Britannica, статья «AutoCAD»'),
  ('dom:technology.engineering', 13, 1995, '1995', 'В 1995 году фирма SolidWorks выпустила одноимённую систему, в которой трёхмерную модель детали строят из параметрических элементов.', 'obj:model_3d', 'world:engineering/40 — Encyclopaedia Britannica, статья «SolidWorks»');
