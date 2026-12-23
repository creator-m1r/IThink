-- Социология: продолжение истории области после 2002 года.
-- Новых понятий, связей, событий и параметров в файле нет; метка строк — source = 'world:sociology/140'.
-- Источники: каталоги издательств Polity и Allen Lane; Encyclopaedia Britannica;
-- European Social Survey; World Values Survey.

DELETE FROM rita_history WHERE source LIKE 'world:sociology/140%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.sociology', 19, 2005, '2005', 'В 2005 году Зигмунт Бауман опубликовал книгу «Текучая жизнь», продолжив исследование изменений социальных связей и институтов в современном обществе.', 'obj:sociology', 'world:sociology/140 — Polity, каталог книги «Liquid Life»'),
  ('dom:science.sociology', 20, 2008, '2008', 'В 2008 году Ричард Уилкинсон и Кейт Пикетт опубликовали книгу «Уровень духа», сопоставив социальное неравенство с показателями здоровья и общественного благополучия.', 'obj:social_stratification', 'world:sociology/140 — Allen Lane, каталог книги «The Spirit Level»'),
  ('dom:science.sociology', 21, 2010, '2010', 'В 2010 году Мануэль Кастельс опубликовал третье издание книги «Возникновение сетевого общества», обобщившее исследования информационных сетей и социальных изменений.', 'obj:sociology', 'world:sociology/140 — Encyclopaedia Britannica, статья «Manuel Castells»'),
  ('dom:science.sociology', 22, 2012, '2012', 'В 2012 году начался шестой раунд Всемирного исследования ценностей, собравший сопоставимые сведения о ценностях и социальных установках жителей разных стран.', 'obj:sociological_survey', 'world:sociology/140 — World Values Survey, сведения о шестом раунде'),
  ('dom:science.sociology', 23, 2014, '2014', 'В 2014 году начался седьмой раунд Европейского социального исследования, продолживший сбор сопоставимых данных о социальных отношениях и установках населения Европы.', 'obj:sociological_survey', 'world:sociology/140 — European Social Survey, сведения о седьмом раунде'),
  ('dom:science.sociology', 24, 2016, '2016', 'В 2016 году начался восьмой раунд Европейского социального исследования, включивший новые сопоставимые данные о социальных установках и общественных институтах.', 'obj:sociological_survey', 'world:sociology/140 — European Social Survey, сведения о восьмом раунде'),
  ('dom:science.sociology', 25, 2018, '2018', 'В 2018 году начался девятый раунд Европейского социального исследования, изучавший социальные отношения, общественные установки и доверие к институтам.', 'obj:sociological_survey', 'world:sociology/140 — European Social Survey, сведения о девятом раунде'),
  ('dom:science.sociology', 26, 2020, '2020', 'В 2020 году Европейское социальное исследование организовало специальный дистанционный раунд о социальных последствиях пандемии и изменениях повседневной жизни.', 'obj:sociological_survey', 'world:sociology/140 — European Social Survey, сведения о проекте «ESS COVID-19»');
