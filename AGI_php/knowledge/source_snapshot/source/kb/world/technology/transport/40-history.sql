-- Транспорт и связь: история области — шаги от колеса и паруса до спутниковой навигации. Шаги идут по времени,
-- n = 1, 2, … Метка строк — source = 'world:transport/40'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Encyclopaedia Britannica (статьи «Wheel», «Sailing», «Appian Way», «Robert Fulton», «Stockton and
-- Darlington Railway», «Samuel Morse», «London Underground», «Alexander Graham Bell», «Tram», «Carl Benz»,
-- «Alexander Popov», «Wright brothers», «Moscow Metro», «BBC», «Sputnik», «Mobile telephone», «GPS»);
-- Большая российская энциклопедия (статьи «Метрополитен», «Телефон», «Радио», «Ракета-носитель», «Спутниковая связь»).

DELETE FROM rita_history WHERE source LIKE 'world:transport/40%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.transport', 1, -3500, 'около 3500 года до н. э.', 'Около 3500 года до н. э. в Месопотамии начали применять колесо для повозок.', 'obj:wheel', 'world:transport/40 — Encyclopaedia Britannica, статья «Wheel»'),
  ('dom:technology.transport', 2, -3000, 'около 3000 года до н. э.', 'Около 3000 года до н. э. в Древнем Египте на судах начали ставить парус.', 'obj:ship', 'world:transport/40 — Encyclopaedia Britannica, статья «Sailing»'),
  ('dom:technology.transport', 3, -312, '312 год до н. э.', 'В 312 году до н. э. в Риме начали строить Аппиеву дорогу с твёрдым каменным покрытием.', 'obj:road', 'world:transport/40 — Encyclopaedia Britannica, статья «Appian Way»'),
  ('dom:technology.transport', 4, 1807, '1807', 'В 1807 году пароход «Клермонт» Роберта Фултона совершил первое длительное плавание по реке Гудзон.', 'obj:steamship', 'world:transport/40 — Encyclopaedia Britannica, статья «Robert Fulton»'),
  ('dom:technology.transport', 5, 1825, '1825', 'В 1825 году открылась железная дорога Стоктон — Дарлингтон, на которой Джордж Стефенсон применил паровоз.', 'obj:steam_locomotive', 'world:transport/40 — Encyclopaedia Britannica, статья «Stockton and Darlington Railway»'),
  ('dom:technology.transport', 6, 1844, '1844', 'В 1844 году телеграфная линия Сэмюэла Морзе связала Вашингтон и Балтимор.', 'obj:telegraph', 'world:transport/40 — Encyclopaedia Britannica, статья «Samuel Morse»'),
  ('dom:technology.transport', 7, 1863, '1863', 'В 1863 году в Лондоне открылась первая в мире линия метро.', 'obj:metro', 'world:transport/40 — Encyclopaedia Britannica, статья «London Underground»'),
  ('dom:technology.transport', 8, 1876, '1876', 'В 1876 году Александр Белл получил патент на телефон.', 'obj:phone', 'world:transport/40 — Encyclopaedia Britannica, статья «Alexander Graham Bell»'),
  ('dom:technology.transport', 9, 1881, '1881', 'В 1881 году в Берлине пустили первый электрический трамвай.', 'obj:tram', 'world:transport/40 — Encyclopaedia Britannica, статья «Tram»'),
  ('dom:technology.transport', 10, 1886, '1886', 'В 1886 году Карл Бенц построил первый автомобиль с бензиновым двигателем.', 'obj:car', 'world:transport/40 — Encyclopaedia Britannica, статья «Carl Benz»'),
  ('dom:technology.transport', 11, 1895, '1895', 'В 1895 году Александр Попов продемонстрировал прибор для приёма электромагнитных волн, ставший основой радио.', 'obj:radio', 'world:transport/40 — Большая российская энциклопедия, статья «Попов, Александр Степанович»'),
  ('dom:technology.transport', 12, 1903, '1903', 'В 1903 году братья Райт совершили первый полёт на самолёте с двигателем.', 'obj:airplane', 'world:transport/40 — Encyclopaedia Britannica, статья «Wright brothers»'),
  ('dom:technology.transport', 13, 1935, '1935', 'В 1935 году открылась первая линия Московского метрополитена.', 'obj:metro', 'world:transport/40 — Большая российская энциклопедия, статья «Метрополитен»'),
  ('dom:technology.transport', 14, 1936, '1936', 'В 1936 году Би-би-си начала регулярное телевизионное вещание.', 'obj:television', 'world:transport/40 — Encyclopaedia Britannica, статья «BBC»'),
  ('dom:technology.transport', 15, 1957, '1957', 'В 1957 году ракета, созданная под руководством Сергея Королёва, вывела на орбиту первый искусственный спутник Земли.', 'obj:rocket', 'world:transport/40 — Большая российская энциклопедия, статья «Ракета-носитель»'),
  ('dom:technology.transport', 16, 1973, '1973', 'В 1973 году Мартин Купер совершил первый звонок с ручного сотового телефона.', 'obj:mobile_comm', 'world:transport/40 — Encyclopaedia Britannica, статья «Mobile telephone»'),
  ('dom:technology.transport', 17, 1978, '1978', 'В 1978 году на орбиту вывели первый спутник системы глобального позиционирования GPS.', 'obj:satellite_comm', 'world:transport/40 — Encyclopaedia Britannica, статья «GPS»');
