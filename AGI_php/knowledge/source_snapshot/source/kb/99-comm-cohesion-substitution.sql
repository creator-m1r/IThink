-- Evidence for subject repetition substitution; applicability remains PHP logic.
-- The schema is repeated because this file can load before 99-comm-cohesion.sql.
CREATE TABLE IF NOT EXISTS rita_comm_cohesion (
 id VARCHAR(60) PRIMARY KEY, kind VARCHAR(40) NOT NULL,
 relation_code VARCHAR(60) NOT NULL, expression TEXT NOT NULL, alternative TEXT NOT NULL,
 number_code VARCHAR(8) NOT NULL, gender_code VARCHAR(8) NOT NULL, reading_code VARCHAR(40) NOT NULL,
 applicability TEXT NOT NULL, connects TEXT NOT NULL, features TEXT NOT NULL,
 examples TEXT NOT NULL, counterexamples TEXT NOT NULL, source TEXT NOT NULL
);

REPLACE INTO rita_comm_cohesion
 (id,kind,relation_code,expression,alternative,number_code,gender_code,reading_code,
  applicability,connects,features,examples,counterexamples,source) VALUES
 ('anaphoric_subject_substitution','substitution','entity','','','','','anaphoric',
  'Повторное подлежащее в именительном падеже называет тот же предмет в том же значении, что и доступный антецедент. Полный набор кандидатов оставляет единственный предмет, совместимый с местоимением третьего лица по числу и, в единственном числе, по роду.',
  'Повторную именную группу и её установленный антецедент в соседних либо связанных предложениях.',
  'Замена убирает лексический повтор, но сохраняет референт. Она не применяется при конкурирующем доступном предмете того же числа и рода, при смене значения, к дополнению, событию, указательному или возвратному употреблению. Терминологически необходимый повтор допустимо сохранить.',
  'Опора треснула. Опора требует замены. → Опора треснула. Она требует замены. Болты ослабли. Болты требуют замены. → Болты ослабли. Они требуют замены.',
  'Балка касается опоры. Опора повреждена: формы женского рода недостаточно для безопасной замены при двух доступных кандидатах. Температура вала выросла. Вал проверен: повторной леммы нет. Инженер проверил опору: дополнение не заменяется этим правилом.',
  'Розенталь, Практическая стилистика русского языка, раздел Употребление местоимений; Валгина, Теория текста, разделы Местоименная связь и Лексический повтор; примеры авторские, не цитаты');
