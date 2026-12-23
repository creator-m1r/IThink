-- Физика: история акустики — шаги от опыта Бойля со звуком в безвоздушном пространстве до ультразвуковой
-- дефектоскопии. Метка строк — source = 'world:physics/140'.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- История области dom:science.physics уже доходит до 2025 года (шаги n = 1…35), поэтому шаги акустики n = 36…46
-- продолжают нумерацию, а год в колонке year оставлен пустым: иначе более ранние даты шли бы после 2025 года и
-- нарушали порядок. Дата каждого шага названа в when_ru и в самом предложении note_ru; в будущем историю области
-- нужно перенумеровать по времени или перенести ранние вехи в факты к понятиям.
-- Сведения: Encyclopaedia Britannica, статьи «Robert Boyle», «Joseph Sauveur», «Ernst Chladni», «Daniel Colladon»,
-- «Christian Doppler», «Hermann von Helmholtz», «Alexander Graham Bell», «Phonograph», «Piezoelectricity»,
-- «Paul Langevin», «Ultrasonic testing»; Большая российская энциклопедия, статья «Акустика».

DELETE FROM rita_history WHERE source LIKE 'world:physics/140%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.physics', 36, NULL, '1660', 'В 1660 году Роберт Бойль показал, что звук не распространяется в безвоздушном пространстве.', 'obj:sound', 'world:physics/140 — Encyclopaedia Britannica, статья «Robert Boyle»'),
  ('dom:science.physics', 37, NULL, '1701', 'В 1701 году Жозеф Савёр предложил название «акустика» для учения о звуке и исследовал обертоны.', 'obj:acoustics', 'world:physics/140 — Encyclopaedia Britannica, статья «Joseph Sauveur»'),
  ('dom:science.physics', 38, NULL, '1787', 'В 1787 году Эрнст Хладни описал картины, которые песок образует на колеблющейся пластине.', 'obj:oscillation', 'world:physics/140 — Encyclopaedia Britannica, статья «Ernst Chladni»'),
  ('dom:science.physics', 39, NULL, '1827', 'В 1827 году Даниэль Колладон и Шарль Штурм измерили скорость звука в воде на Женевском озере.', 'obj:sound_wave', 'world:physics/140 — Encyclopaedia Britannica, статья «Daniel Colladon»'),
  ('dom:science.physics', 40, NULL, '1842', 'В 1842 году Кристиан Доплер объяснил, что частота звука, которую слышит наблюдатель, зависит от движения источника и наблюдателя.', 'obj:oscillation_frequency', 'world:physics/140 — Encyclopaedia Britannica, статья «Christian Doppler»'),
  ('dom:science.physics', 41, NULL, '1863', 'В 1863 году Герман Гельмгольц издал труд о физиологических основах теории музыки, где связал звук, слух и музыкальные тоны.', 'obj:acoustics', 'world:physics/140 — Encyclopaedia Britannica, статья «Hermann von Helmholtz»'),
  ('dom:science.physics', 42, NULL, '1876', 'В 1876 году Александр Грейам Белл получил патент на телефон, который передавал речь электрическими сигналами.', 'obj:microphone', 'world:physics/140 — Encyclopaedia Britannica, статья «Alexander Graham Bell»'),
  ('dom:science.physics', 43, NULL, '1877', 'В 1877 году Томас Эдисон создал фонограф — первый прибор для записи и воспроизведения звука.', 'obj:sound', 'world:physics/140 — Encyclopaedia Britannica, статья «Phonograph»'),
  ('dom:science.physics', 44, NULL, '1880', 'В 1880 году братья Пьер и Жак Кюри обнаружили пьезоэлектрический эффект, который позже стал основой ультразвуковых излучателей и приёмников.', 'obj:ultrasound', 'world:physics/140 — Encyclopaedia Britannica, статья «Piezoelectricity»'),
  ('dom:science.physics', 45, NULL, '1915', 'В 1915 году Поль Ланжевен начал разрабатывать гидролокатор для обнаружения подводных лодок с помощью ультразвука.', 'obj:sonar', 'world:physics/140 — Encyclopaedia Britannica, статья «Paul Langevin»'),
  ('dom:science.physics', 46, NULL, '1928', 'В 1928 году Сергей Яковлевич Соколов предложил применять ультразвук для обнаружения дефектов внутри металлических изделий.', 'obj:ultrasonic_defectoscope', 'world:physics/140 — Encyclopaedia Britannica, статья «Ultrasonic testing»');
