-- Музыка: история области от послевоенной звукозаписи до цифрового распространения.
-- Метка строк — source = 'world:music/340'. Понятия принадлежат предыдущим задачам.
-- Источники сведений: Encyclopaedia Britannica, статьи «Musique concrète», «Electronic music»,
-- «The Beatles» и «MIDI»; Smithsonian Institution, статья «The Sony Walkman»;
-- Audio Engineering Society, материалы об истории компакт-диска; Apple, пресс-релиз iTunes Music Store.

DELETE FROM rita_history WHERE source LIKE 'world:music/340%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:culture.music', 17, 1948, '1948', 'В 1948 году Пьер Шеффер начал во Франции эксперименты с конкретной музыкой, создавая произведения из записанных и преобразованных звуков.', 'obj:music_work', 'world:music/340 — Encyclopaedia Britannica, статья «Musique concrète»'),
  ('dom:culture.music', 18, 1953, '1953', 'В 1953 году Карлхайнц Штокхаузен создал «Studie II», одно из ранних произведений электронной музыки.', 'obj:music_work', 'world:music/340 — Encyclopaedia Britannica, статья «Electronic music»'),
  ('dom:culture.music', 19, 1967, '1967', 'В 1967 году группа The Beatles выпустила альбом «Sgt. Pepper''s Lonely Hearts Club Band», ставший заметным событием в истории звукозаписи.', 'obj:music_recording', 'world:music/340 — Encyclopaedia Britannica, статья «The Beatles»'),
  ('dom:culture.music', 20, 1979, '1979', 'В 1979 году компания Sony выпустила портативный кассетный проигрыватель Walkman, изменивший привычку слушать записанную музыку.', 'obj:music_recording', 'world:music/340 — Smithsonian Institution, статья «The Sony Walkman»'),
  ('dom:culture.music', 21, 1982, '1982', 'В 1982 году в продаже появились первые музыкальные компакт-диски и проигрыватели для них.', 'obj:music_recording', 'world:music/340 — Audio Engineering Society, материалы об истории компакт-диска'),
  ('dom:culture.music', 22, 1983, '1983', 'В 1983 году на выставке NAMM была представлена спецификация MIDI, общего цифрового протокола для связи музыкальных инструментов и устройств.', 'obj:music_recording', 'world:music/340 — Encyclopaedia Britannica, статья «MIDI»'),
  ('dom:culture.music', 23, 1999, '1999', 'В 1999 году начал работу Napster, один из первых широко известных сервисов обмена музыкальными файлами через интернет.', 'obj:music_recording', 'world:music/340 — Encyclopaedia Britannica, статья «Napster»'),
  ('dom:culture.music', 24, 2003, '2003', 'В 2003 году Apple запустила iTunes Music Store, где пользователи могли покупать отдельные музыкальные записи через интернет.', 'obj:music_recording', 'world:music/340 — Apple, пресс-релиз «Apple Launches the iTunes Music Store»');
