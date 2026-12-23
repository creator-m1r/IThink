-- Сельское хозяйство: продолжение истории области от «зелёной революции» к генетическим технологиям,
-- точному земледелию и цифровому управлению. Новых понятий и связей в этом файле нет.
-- Метка строк — source = 'world:agriculture/90'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Encyclopaedia Britannica, статьи «Green Revolution», «Genetically modified organism»,
-- «Precision agriculture»; Продовольственная и сельскохозяйственная организация ООН, «Conservation Agriculture»;
-- NASA, «Landsat»; учебник «Точное земледелие».

DELETE FROM rita_history WHERE source LIKE 'world:agriculture/90%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.agriculture', 16, 1970, '1970-е годы', 'В 1970-е годы после успехов «зелёной революции» научные программы стали уделять больше внимания сохранению почвы, воды и генетического разнообразия культур.', 'obj:agriculture', 'world:agriculture/90 — Продовольственная и сельскохозяйственная организация ООН, «Conservation Agriculture»'),
  ('dom:technology.agriculture', 17, 1983, '1983', 'В 1983 году учёные получили первые генетически модифицированные растения, что открыло новое направление селекции сельскохозяйственных культур.', 'obj:crop_variety', 'world:agriculture/90 — Encyclopaedia Britannica, статья «Genetically modified organism»'),
  ('dom:technology.agriculture', 18, 1994, '1994', 'В 1994 году в США разрешили продажу томата Flavr Savr — первой генетически модифицированной пищевой культуры, поступившей на рынок.', 'obj:crop_variety', 'world:agriculture/90 — Encyclopaedia Britannica, статья «Genetically modified organism»'),
  ('dom:technology.agriculture', 19, 1995, '1995', 'В 1995 году спутник Landsat 5 начал работать в составе системы наблюдения Земли, данные которой применяют для изучения сельскохозяйственных угодий.', 'obj:agroecosystem', 'world:agriculture/90 — NASA, «Landsat 5»'),
  ('dom:technology.agriculture', 20, 2000, '2000-е годы', 'В 2000-е годы спутниковое позиционирование, датчики и карты полей стали основой точного земледелия, которое учитывает различия участков поля.', 'obj:agriculture', 'world:agriculture/90 — Encyclopaedia Britannica, статья «Precision agriculture»'),
  ('dom:technology.agriculture', 21, 2010, '2010-е годы', 'В 2010-е годы сельскохозяйственные беспилотные устройства стали применять для наблюдения за посевами и оценки состояния растений.', 'obj:agri_drone', 'world:agriculture/90 — учебник «Точное земледелие»'),
  ('dom:technology.agriculture', 22, 2015, '2015', 'В 2015 году развитие методов редактирования генома расширило возможности получения сельскохозяйственных культур с заданными признаками.', 'obj:crop_variety', 'world:agriculture/90 — Encyclopaedia Britannica, статья «Genetically modified organism»'),
  ('dom:technology.agriculture', 23, 2020, '2020-е годы', 'В 2020-е годы цифровые карты, дистанционное наблюдение и автоматизированные машины стали объединять в системах управления сельскохозяйственным производством.', 'obj:agriculture', 'world:agriculture/90 — учебник «Точное земледелие»');
