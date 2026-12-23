-- Математика, задача 140: история области после появления теории алгоритмов.
-- Восемь шагов идут после шага 15 (1936 год) файла 40-history.sql; у каждого есть источник.
-- Метка строк — source = 'world:mathematics/140'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.

DELETE FROM rita_history WHERE source LIKE 'world:mathematics/140%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.mathematics', 16, 1944, '1944', 'В 1944 году Джон фон Нейман и Оскар Моргенштерн опубликовали книгу «Теория игр и экономическое поведение», систематизировавшую математическую теорию игр.', 'obj:algebra', 'world:mathematics/140 — Дж. фон Нейман, О. Моргенштерн, «Theory of Games and Economic Behavior», 1944'),
  ('dom:science.mathematics', 17, 1948, '1948', 'В 1948 году Клод Шеннон опубликовал математическую теорию связи, заложившую основы теории информации.', 'obj:number', 'world:mathematics/140 — К. Шеннон, «A Mathematical Theory of Communication», 1948'),
  ('dom:science.mathematics', 18, 1963, '1963', 'В 1963 году Пол Коэн доказал независимость гипотезы континуума от аксиом теории множеств Цермело — Френкеля с аксиомой выбора.', 'obj:number', 'world:mathematics/140 — P. J. Cohen, «The Independence of the Continuum Hypothesis», 1963'),
  ('dom:science.mathematics', 19, 1976, '1976', 'В 1976 году Кеннет Аппель и Вольфганг Хакен опубликовали компьютерно поддержанное доказательство теоремы о четырёх красках.', 'obj:geometry', 'world:mathematics/140 — K. Appel, W. Haken, «Every Planar Map is Four Colorable», 1977'),
  ('dom:science.mathematics', 20, 1994, '1994', 'В 1994 году Эндрю Уайлс сообщил о доказательстве Великой теоремы Ферма; исправленный вариант доказательства был опубликован в 1995 году.', 'obj:number', 'world:mathematics/140 — A. Wiles, «Modular elliptic curves and Fermat’s Last Theorem», 1995'),
  ('dom:science.mathematics', 21, 2002, '2002–2003', 'В 2002–2003 годах Григорий Перельман опубликовал препринты с доказательством гипотезы Пуанкаре.', 'obj:geometry', 'world:mathematics/140 — G. Perelman, препринты «The entropy formula for the Ricci flow» и «Ricci flow with surgery on three-manifolds», 2002–2003'),
  ('dom:science.mathematics', 22, 2005, '2005', 'В 2005 году Жорж Гонтье завершил формализацию доказательства теоремы о четырёх красках в системе Coq.', 'obj:algorithm', 'world:mathematics/140 — G. Gonthier, «A computer-checked proof of the Four Color Theorem», 2008'),
  ('dom:science.mathematics', 23, 2014, '2014', 'В 2014 году проект Flyspeck завершил формальную проверку доказательства гипотезы Кеплера о наиболее плотной упаковке шаров.', 'obj:geometry', 'world:mathematics/140 — T. C. Hales et al., «A formal proof of the Kepler conjecture», 2017');
