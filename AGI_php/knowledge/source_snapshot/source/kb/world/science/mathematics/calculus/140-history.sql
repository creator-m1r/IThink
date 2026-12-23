-- Математический анализ: история развития после 1968 года, задача 140.
-- Новых понятий нет: используются понятия предыдущих файлов ветви.
-- Метка строк — source = 'world:calculus/140'.

DELETE FROM rita_history WHERE source LIKE 'world:calculus/140%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.mathematics.calculus', 19, 1983, '1983', 'В 1983 году Майкл Крэндалл и Пьер-Луи Лионс развили метод вязких решений для уравнений Гамильтона — Якоби.', 'obj:differential_equation', 'world:calculus/140 — М. Крэндалл, П.-Л. Лионс, «Two approximations of solutions of Hamilton-Jacobi equations», 1983'),
  ('dom:science.mathematics.calculus', 20, 1992, '1992', 'В 1992 году Ингрид Добеши опубликовала систематическое изложение теории ортогональных вейвлетов, расширившее методы анализа функций.', 'obj:function', 'world:calculus/140 — И. Добеши, «Ten Lectures on Wavelets», 1992'),
  ('dom:science.mathematics.calculus', 21, 1998, '1998', 'В 1998 году Лоренс Эванс опубликовал второе издание книги о дифференциальных уравнениях в частных производных, объединившее аналитические и вариационные методы.', 'obj:differential_equation', 'world:calculus/140 — Л. Эванс, «Partial Differential Equations», 2-е издание, 1998'),
  ('dom:science.mathematics.calculus', 22, 2000, '2000', 'В 2000 году Математический институт Клэя объявил задачи тысячелетия, среди которых находится задача о существовании и гладкости решений уравнений Навье — Стокса.', 'obj:differential_equation', 'world:calculus/140 — Clay Mathematics Institute, «Millennium Prize Problems», 2000'),
  ('dom:science.mathematics.calculus', 23, 2002, '2002', 'В 2002 году Григорий Перельман опубликовал первую работу о потоке Риччи и его применении к геометризации трёхмерных многообразий.', 'obj:derivative', 'world:calculus/140 — Г. Я. Перельман, «The entropy formula for the Ricci flow and its geometric applications», 2002'),
  ('dom:science.mathematics.calculus', 24, 2006, '2006', 'В 2006 году Григорий Перельман получил медаль Филдса за вклад в геометрию и аналитические методы изучения потока Риччи.', 'obj:differential_equation', 'world:calculus/140 — International Mathematical Union, citation for the Fields Medal, 2006'),
  ('dom:science.mathematics.calculus', 25, 2014, '2014', 'В 2014 году Мартин Хайрер ввёл теорию структур регулярности для анализа сингулярных стохастических дифференциальных уравнений.', 'obj:differential_equation', 'world:calculus/140 — М. Хайрер, «A theory of regularity structures», 2014'),
  ('dom:science.mathematics.calculus', 26, 2018, '2018', 'В 2018 году Алессио Фигалли получил медаль Филдса за вклад в исчисление вариаций и теорию оптимального транспорта.', 'obj:integral', 'world:calculus/140 — International Mathematical Union, citation for the Fields Medal, 2018');
