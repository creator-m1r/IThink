-- Намерения в контексте, перенесённые из связей used_for (D-275r, LIMITS.md L-31): дорожки Luna записали их как назначение
-- («лес — чтобы считать»), а это действие в контексте ради намерения. Источник — исходная дорожка; «question» — неясно,
-- что имелось в виду, на проверку. Исходные дорожки: ecology/70, ecology/150, city/100, linguistics/200, music/320–350.
DELETE FROM rita_intent WHERE source = 'world:intent/10';
REPLACE INTO rita_intent (subj, act, context, where_ru, intent, example, status, source) VALUES
  ('obj:forest', 'act:count', 'dom:science.biology.ecology', 'в экологии', 'int:measure', 'учёт деревьев на пробной площади', 'kb', 'world:intent/10'),
  ('obj:ecological_population', 'act:count', 'dom:science.biology.ecology', 'в экологии', 'int:measure', 'подсчёт особей вида на участке', 'kb', 'world:intent/10'),
  ('obj:carbon_footprint', 'act:count', 'dom:science.biology.ecology', 'в экологии', 'int:measure', 'подсчёт выбросов углекислого газа', 'kb', 'world:intent/10'),
  ('obj:city_density', 'act:reason', 'dom:society.city', 'в изучении города', 'int:research', 'по плотности судят о застройке и нагрузке на транспорт', 'kb', 'world:intent/10'),
  ('obj:city_indicator', 'act:reason', 'dom:society.city', 'в изучении города', 'int:research', 'по показателям сравнивают районы', 'kb', 'world:intent/10'),
  ('obj:city_statistic', 'act:learn', 'dom:society.city', 'в изучении города', 'int:study', 'изучают перепись и отчёты о жителях', 'kb', 'world:intent/10'),
  ('obj:city_survey', 'act:learn', 'dom:society.city', 'в изучении города', 'int:research', 'опрос жителей о транспорте', 'kb', 'world:intent/10'),
  ('obj:orthographic_error', 'act:check', 'dom:science.pedagogy', 'в учёбе', 'int:study', 'учитель проверяет диктант', 'kb', 'world:intent/10'),
  ('obj:punctuation_error', 'act:check', 'dom:science.pedagogy', 'в учёбе', 'int:study', 'учитель проверяет запятые в изложении', 'kb', 'world:intent/10'),
  ('obj:music_recording', 'act:read', 'dom:culture.music', 'в музыке', 'int:study', 'неясно: прочитать запись — разобрать или прослушать?', 'question', 'world:intent/10'),
  ('obj:music_studio', 'act:read', 'dom:culture.music', 'в музыке', 'int:study', 'неясно: читать в студии — партитуру с листа?', 'question', 'world:intent/10');
