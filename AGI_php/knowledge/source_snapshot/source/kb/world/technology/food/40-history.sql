-- Пищевое производство: история области — шаги от водяной мельницы до международных правил безопасности
-- пищевых продуктов. Шаги идут по времени, n = 1, 2, … Метка строк — source = 'world:food/40'.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Encyclopaedia Britannica (статьи «Water wheel», «Oliver Evans», «Nicolas Appert», «Margarine»,
-- «Carl von Linde», «Gustaf de Laval», «Homogenization», «Clarence Birdseye», «Tetra Pak»); Большая российская
-- энциклопедия (статьи «Пастеризация», «Хлебопечение»); Продовольственная и сельскохозяйственная организация ООН
-- и Всемирная организация здравоохранения, Codex Alimentarius, «Hazard Analysis and Critical Control Point
-- (HACCP) System and Guidelines for its Application», 1993.

DELETE FROM rita_history WHERE source LIKE 'world:food/40%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.food', 1, -300, 'III век до н. э.', 'В III веке до н. э. в эллинистическом мире начали применять водяные мельницы, в которых зерно мололи силой падающей воды.', 'obj:mill', 'world:food/40 — Encyclopaedia Britannica, статья «Water wheel»'),
  ('dom:technology.food', 2, 1785, '1785', 'В 1785 году американский изобретатель Оливер Эванс построил мельницу, где зерно и муку перемещали механизмы без ручного труда.', 'obj:mill', 'world:food/40 — Encyclopaedia Britannica, статья «Oliver Evans»'),
  ('dom:technology.food', 3, 1810, '1810', 'В 1810 году Николя Аппер опубликовал описание сохранения продуктов в закрытых банках после нагревания, что стало одним из оснований промышленного консервирования.', 'obj:food', 'world:food/40 — Encyclopaedia Britannica, статья «Nicolas Appert»'),
  ('dom:technology.food', 4, 1864, '1864', 'В 1864 году Луи Пастер показал, что умеренное нагревание вина подавляет его порчу и сохраняет вкус; этот способ позднее назвали пастеризацией.', 'obj:pasteurization', 'world:food/40 — Большая российская энциклопедия, статья «Пастеризация»'),
  ('dom:technology.food', 5, 1869, '1869', 'В 1869 году французский химик Ипполит Меж-Мурье получил маргарин — заменитель сливочного масла.', NULL, 'world:food/40 — Encyclopaedia Britannica, статья «Margarine»'),
  ('dom:technology.food', 6, 1876, '1876', 'В 1876 году Карл Линде построил аммиачную холодильную машину, которая позволила охлаждать продукты на предприятиях.', 'obj:cooler', 'world:food/40 — Encyclopaedia Britannica, статья «Carl von Linde»'),
  ('dom:technology.food', 7, 1878, '1878', 'В 1878 году Густав де Лаваль создал непрерывно работающий сепаратор, который отделял сливки от молока.', 'obj:separator', 'world:food/40 — Encyclopaedia Britannica, статья «Gustaf de Laval»'),
  ('dom:technology.food', 8, 1899, '1899', 'В 1899 году французский изобретатель Огюст Голен запатентовал гомогенизатор, который измельчал капли жира в молоке.', 'obj:homogenizer', 'world:food/40 — Encyclopaedia Britannica, статья «Homogenization»'),
  ('dom:technology.food', 9, 1924, '1924', 'В 1924 году Кларенс Бёрдсай организовал в США производство быстрозамороженных продуктов.', 'obj:food', 'world:food/40 — Encyclopaedia Britannica, статья «Clarence Birdseye»'),
  ('dom:technology.food', 10, 1949, '1949', 'В 1949 году в Ленинграде начал работу хлебозавод, где замес, расстойка и выпечка шли непрерывно и автоматически.', 'obj:bakehouse', 'world:food/40 — Большая российская энциклопедия, статья «Хлебопечение»'),
  ('dom:technology.food', 11, 1961, '1961', 'В 1961 году шведская фирма «Тетра Пак» начала выпускать асептическую упаковку; после стерилизации продукта и упаковки молоко в закрытой упаковке можно было хранить без холодильника.', 'obj:packaging_machine', 'world:food/40 — Encyclopaedia Britannica, статья «Tetra Pak»'),
  ('dom:technology.food', 12, 1993, '1993', 'В 1993 году Комиссия «Кодекс Алиментариус» включила систему анализа опасностей и критических контрольных точек в международные руководящие принципы гигиены пищевых продуктов.', 'obj:food_industry', 'world:food/40 — Продовольственная и сельскохозяйственная организация ООН и Всемирная организация здравоохранения, Codex Alimentarius, 1993');
