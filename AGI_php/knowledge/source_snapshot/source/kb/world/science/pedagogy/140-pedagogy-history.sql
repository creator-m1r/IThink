-- Педагогика: история области от повестки образования для всех к цифровому обучению.
-- Новых понятий нет: используются понятия предыдущих задач ветви.
-- Метка строк — source = 'world:pedagogy/140'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: документы и доклады ЮНЕСКО, ОЭСР и Всемирного образовательного форума.

DELETE FROM rita_history WHERE source LIKE 'world:pedagogy/140%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.pedagogy', 19, 2016, '2016', 'В 2016 году ЮНЕСКО опубликовала Рамочную программу действий «Образование 2030», описав направления реализации цели устойчивого развития в области образования.', 'obj:education', 'world:pedagogy/140 — ЮНЕСКО, «Education 2030: Incheon Declaration and Framework for Action»'),
  ('dom:science.pedagogy', 20, 2017, '2017', 'В 2017 году ЮНЕСКО выпустила руководство по обеспечению инклюзии и равенства в образовании, предложив системный подход к устранению препятствий для обучения.', 'obj:inclusive_education', 'world:pedagogy/140 — ЮНЕСКО, «A Guide for Ensuring Inclusion and Equity in Education»'),
  ('dom:science.pedagogy', 21, 2018, '2018', 'В 2018 году ОЭСР начала разработку рамки «Будущее образования и навыков 2030», сосредоточив внимание на знаниях, навыках, установках и ценностях учащегося.', 'obj:education', 'world:pedagogy/140 — ОЭСР, проект «The Future of Education and Skills 2030»'),
  ('dom:science.pedagogy', 22, 2019, '2019', 'В 2019 году ЮНЕСКО приняла рекомендацию об открытых образовательных ресурсах и поддержала их доступное использование, адаптацию и распространение.', 'obj:educational_resource', 'world:pedagogy/140 — ЮНЕСКО, «Recommendation on Open Educational Resources»'),
  ('dom:science.pedagogy', 23, 2020, '2020', 'В 2020 году ЮНЕСКО создала Глобальную образовательную коалицию для поддержки непрерывности обучения во время закрытия учебных заведений из-за пандемии.', 'obj:learning', 'world:pedagogy/140 — ЮНЕСКО, «Global Education Coalition»'),
  ('dom:science.pedagogy', 24, 2021, '2021', 'В 2021 году Международная комиссия ЮНЕСКО опубликовала доклад «Переосмыслить наше будущее вместе», призвав обновить общественный договор об образовании.', 'obj:education', 'world:pedagogy/140 — ЮНЕСКО, «Reimagining our futures together»'),
  ('dom:science.pedagogy', 25, 2022, '2022', 'В 2022 году на Саммите по преобразованию образования государства и международные организации обсудили меры для восстановления и преобразования образовательных систем.', 'obj:education', 'world:pedagogy/140 — ООН, «Transforming Education Summit»'),
  ('dom:science.pedagogy', 26, 2023, '2023', 'В 2023 году ЮНЕСКО опубликовала руководство по генеративному искусственному интеллекту в образовании и исследовании, обозначив условия его безопасного и педагогически обоснованного применения.', 'obj:educational_technology', 'world:pedagogy/140 — ЮНЕСКО, «Guidance for generative AI in education and research»');
