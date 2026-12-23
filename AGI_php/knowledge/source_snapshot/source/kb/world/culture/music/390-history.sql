-- Музыка: история цифрового распространения и концертной практики после 2003 года.
-- Новых понятий, связей и событий нет: используются понятия предыдущих задач ветви.
-- Метка строк — source = 'world:music/390'.
-- Источники сведений: YouTube, раздел «About YouTube»; Spotify, раздел «Our story»;
-- Apple, пресс-релиз «Apple Music»; IFPI, Global Music Report; UNESCO, материалы о COVID-19 и культуре.

DELETE FROM rita_history WHERE source LIKE 'world:music/390%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:culture.music', 25, 2005, '2005', 'В 2005 году начал работу YouTube, сделавший публикацию и просмотр музыкальных видеозаписей доступными через интернет.', 'obj:music_recording', 'world:music/390 — YouTube, раздел «About YouTube»'),
  ('dom:culture.music', 26, 2006, '2006', 'В 2006 году была основана компания Spotify, разрабатывавшая сервис потокового прослушивания музыки.', 'obj:music_recording', 'world:music/390 — Spotify, раздел «Our story»'),
  ('dom:culture.music', 27, 2008, '2008', 'В 2008 году Spotify запустил свой сервис в нескольких европейских странах и начал развивать потоковое распространение музыки.', 'obj:music_recording', 'world:music/390 — Spotify, раздел «Our story»'),
  ('dom:culture.music', 28, 2011, '2011', 'В 2011 году Spotify стал доступен в США, расширив географию потокового прослушивания музыкальных записей.', 'obj:music_recording', 'world:music/390 — Spotify, раздел «Our story»'),
  ('dom:culture.music', 29, 2015, '2015', 'В 2015 году Apple запустила сервис Apple Music с каталогом потокового прослушивания и радиопрограммами.', 'obj:music_recording', 'world:music/390 — Apple, пресс-релиз «Apple Music»'),
  ('dom:culture.music', 30, 2018, '2018', 'В 2018 году потоковые сервисы стали крупнейшим источником доходов мировой записанной музыки по данным IFPI.', 'obj:music_recording', 'world:music/390 — IFPI, Global Music Report 2019'),
  ('dom:culture.music', 31, 2020, '2020', 'В 2020 году многие музыкальные исполнители и организации перенесли концерты и фестивали в онлайн-формат из-за ограничений, связанных с пандемией COVID-19.', 'obj:musical_performance', 'world:music/390 — UNESCO, материалы о воздействии COVID-19 на культурный сектор'),
  ('dom:culture.music', 32, 2020, '2020', 'В 2020 году музыкальные учреждения расширили цифровые трансляции и архивные показы, чтобы сохранять доступ слушателей к исполнениям.', 'obj:musical_performance', 'world:music/390 — UNESCO, материалы о воздействии COVID-19 на культурный сектор');
