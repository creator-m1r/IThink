-- Экономика: новые понятия и связи, задача lw-economics-49.
-- Источники: OECD Glossary of Statistical Terms; Всемирный банк; МВФ; ООН.
-- Метка строк — source = 'world:economics/680'.

DELETE FROM rita_concept WHERE source = 'world:economics/680';
DELETE FROM rita_relation WHERE source = 'world:economics/680';
DELETE FROM rita_essence WHERE source = 'world:economics/680';
DELETE FROM rita_domain_member WHERE source = 'world:economics/680';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:core_inflation', 'object', 'инфляция', 'базовый', '', 'f', 'kb', 'world:economics/680', 'kb', NULL),
  ('obj:tax_rate', 'object', 'ставка', 'налоговый', '', 'f', 'kb', 'world:economics/680', 'kb', NULL),
  ('obj:tax_evasion', 'object', 'уклонение', 'налоговый', '', 'n', 'kb', 'world:economics/680', 'kb', NULL),
  ('obj:tax_avoidance', 'object', 'оптимизация', 'налоговый', '', 'f', 'kb', 'world:economics/680', 'kb', NULL),
  ('obj:debt_to_gdp', 'object', 'отношение', 'долговой', 'выпуск:gen_sg', 'n', 'kb', 'world:economics/680', 'kb', NULL),
  ('obj:nowcasting', 'object', 'оценка', 'оперативный экономический', '', 'f', 'kb', 'world:economics/680', 'kb', NULL),
  ('obj:fiscal_rule', 'object', 'правило', 'бюджетный', '', 'n', 'kb', 'world:economics/680', 'kb', NULL),
  ('obj:economic_complexity', 'object', 'сложность', 'экономический', '', 'f', 'kb', 'world:economics/680', 'kb', NULL),
  ('obj:circular_economy', 'object', 'экономика', 'циркулярный', '', 'f', 'kb', 'world:economics/680', 'kb', NULL),
  ('obj:green_economy', 'object', 'экономика', 'зелёный', '', 'f', 'kb', 'world:economics/680', 'kb', NULL),
  ('obj:deindustrialization', 'object', 'деиндустриализация', '', '', 'f', 'kb', 'world:economics/680', 'kb', NULL),
  ('obj:informal_economy', 'object', 'экономика', 'неформальный', '', 'f', 'kb', 'world:economics/680', 'kb', NULL),
  ('obj:shadow_economy', 'object', 'экономика', 'теневой', '', 'f', 'kb', 'world:economics/680', 'kb', NULL),
  ('obj:platform_economy', 'object', 'экономика', 'платформенный', '', 'f', 'kb', 'world:economics/680', 'kb', NULL),
  ('obj:credit_risk_premium', 'object', 'премия', 'кредитный риск', '', 'f', 'kb', 'world:economics/680', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:core_inflation', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/680', 'kb'),
  ('obj:tax_rate', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/680', 'kb'),
  ('obj:tax_evasion', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:economics/680', 'kb'),
  ('obj:tax_avoidance', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:economics/680', 'kb'),
  ('obj:debt_to_gdp', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/680', 'kb'),
  ('obj:nowcasting', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/680', 'kb'),
  ('obj:fiscal_rule', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/680', 'kb'),
  ('obj:economic_complexity', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/680', 'kb'),
  ('obj:circular_economy', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/680', 'kb'),
  ('obj:green_economy', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/680', 'kb'),
  ('obj:deindustrialization', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:economics/680', 'kb'),
  ('obj:informal_economy', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/680', 'kb'),
  ('obj:shadow_economy', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/680', 'kb'),
  ('obj:platform_economy', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/680', 'kb'),
  ('obj:credit_risk_premium', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/680', 'kb'),
  ('obj:core_inflation', 'used_for', 'act:count', NULL, 1, 'kb', 'world:economics/680', 'kb'),
  ('obj:tax_rate', 'used_for', 'act:count', NULL, 1, 'kb', 'world:economics/680', 'kb'),
  ('obj:debt_to_gdp', 'used_for', 'act:count', NULL, 1, 'kb', 'world:economics/680', 'kb'),
  ('obj:nowcasting', 'used_for', 'act:count', NULL, 1, 'kb', 'world:economics/680', 'kb'),
  ('obj:economic_complexity', 'used_for', 'act:count', NULL, 1, 'kb', 'world:economics/680', 'kb'),
  ('obj:fiscal_rule', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/680', 'kb'),
  ('obj:circular_economy', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/680', 'kb'),
  ('obj:green_economy', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/680', 'kb'),
  ('obj:platform_economy', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/680', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:core_inflation', 1, 'essential', 'is_a', 'obj:quantity', 'Базовая инфляция — изменение общего уровня цен без наиболее волатильных компонентов.', 'world:economics/680'),
  ('obj:core_inflation', 2, 'fact', 'fact', '', 'Базовую инфляцию используют для оценки устойчивой части ценовой динамики.', 'world:economics/680'),
  ('obj:tax_rate', 1, 'essential', 'is_a', 'obj:quantity', 'Налоговая ставка — величина налога на единицу налоговой базы.', 'world:economics/680'),
  ('obj:tax_rate', 2, 'fact', 'fact', '', 'Налоговую ставку выражают суммой или долей налоговой базы.', 'world:economics/680'),
  ('obj:tax_evasion', 1, 'essential', 'is_a', 'obj:activity', 'Налоговое уклонение — незаконное уменьшение налоговых обязательств или сокрытие дохода.', 'world:economics/680'),
  ('obj:tax_evasion', 2, 'fact', 'fact', '', 'Налоговое уклонение нарушает установленное налоговое законодательство.', 'world:economics/680'),
  ('obj:tax_avoidance', 1, 'essential', 'is_a', 'obj:activity', 'Налоговая оптимизация — законное уменьшение налоговых обязательств с использованием предусмотренных правил.', 'world:economics/680'),
  ('obj:tax_avoidance', 2, 'fact', 'fact', '', 'Налоговая оптимизация отличается от налогового уклонения законностью способов.', 'world:economics/680'),
  ('obj:debt_to_gdp', 1, 'essential', 'is_a', 'obj:quantity', 'Долговое отношение к выпуску — отношение государственного долга к годовому валовому внутреннему продукту.', 'world:economics/680'),
  ('obj:debt_to_gdp', 2, 'fact', 'fact', '', 'Долговое отношение к выпуску сопоставляет обязательства государства с размером экономики.', 'world:economics/680'),
  ('obj:nowcasting', 1, 'essential', 'is_a', 'obj:notion', 'Оперативная экономическая оценка — оценка текущего состояния экономики до публикации всех итоговых данных.', 'world:economics/680'),
  ('obj:nowcasting', 2, 'fact', 'fact', '', 'Оперативная экономическая оценка использует часто обновляемые показатели.', 'world:economics/680'),
  ('obj:fiscal_rule', 1, 'essential', 'is_a', 'obj:notion', 'Бюджетное правило — постоянное ограничение для государственных доходов, расходов, дефицита или долга.', 'world:economics/680'),
  ('obj:fiscal_rule', 2, 'fact', 'fact', '', 'Бюджетное правило предназначено ограничивать произвольное изменение государственных финансов.', 'world:economics/680'),
  ('obj:economic_complexity', 1, 'essential', 'is_a', 'obj:quantity', 'Экономическая сложность — характеристика разнообразия и технологической глубины производимых экономикой продуктов.', 'world:economics/680'),
  ('obj:economic_complexity', 2, 'fact', 'fact', '', 'Экономическую сложность оценивают по структуре экспорта и связанным с ней знаниям.', 'world:economics/680'),
  ('obj:circular_economy', 1, 'essential', 'is_a', 'obj:notion', 'Циркулярная экономика — хозяйственная система, которая сокращает отходы повторным использованием, ремонтом и переработкой ресурсов.', 'world:economics/680'),
  ('obj:circular_economy', 2, 'fact', 'fact', '', 'Циркулярная экономика стремится продлевать срок использования продуктов и материалов.', 'world:economics/680'),
  ('obj:green_economy', 1, 'essential', 'is_a', 'obj:notion', 'Зелёная экономика — экономика, повышающая благосостояние при снижении экологических рисков и дефицита природных ресурсов.', 'world:economics/680'),
  ('obj:green_economy', 2, 'fact', 'fact', '', 'Зелёная экономика учитывает экологические последствия производства и потребления.', 'world:economics/680'),
  ('obj:deindustrialization', 1, 'essential', 'is_a', 'obj:activity', 'Деиндустриализация — длительное уменьшение роли промышленности в выпуске и занятости экономики.', 'world:economics/680'),
  ('obj:deindustrialization', 2, 'fact', 'fact', '', 'Деиндустриализация может сопровождаться ростом доли услуг в выпуске и занятости.', 'world:economics/680'),
  ('obj:informal_economy', 1, 'essential', 'is_a', 'obj:notion', 'Неформальная экономика — часть хозяйственной деятельности, которая не регулируется полностью официальными институтами.', 'world:economics/680'),
  ('obj:informal_economy', 2, 'fact', 'fact', '', 'Неформальная экономика может включать незарегистрированную занятость и малые предприятия.', 'world:economics/680'),
  ('obj:shadow_economy', 1, 'essential', 'is_a', 'obj:notion', 'Теневая экономика — деятельность по производству или обмену, скрываемая от государства полностью или частично.', 'world:economics/680'),
  ('obj:shadow_economy', 2, 'fact', 'fact', '', 'Теневая экономика уменьшает полноту официальной статистики и налоговых поступлений.', 'world:economics/680'),
  ('obj:platform_economy', 1, 'essential', 'is_a', 'obj:notion', 'Платформенная экономика — часть экономики, в которой цифровые платформы соединяют независимых участников обмена.', 'world:economics/680'),
  ('obj:platform_economy', 2, 'fact', 'fact', '', 'Платформенная экономика использует цифровые сети для координации спроса и предложения.', 'world:economics/680'),
  ('obj:credit_risk_premium', 1, 'essential', 'is_a', 'obj:quantity', 'Премия за кредитный риск — дополнительная доходность, требуемая заёмщику с большей вероятностью неплатежа.', 'world:economics/680'),
  ('obj:credit_risk_premium', 2, 'fact', 'fact', '', 'Премия за кредитный риск обычно увеличивается при ухудшении оценки заёмщика.', 'world:economics/680');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.economics', 'obj:core_inflation', 'world:economics/680'),
  ('dom:science.economics', 'obj:tax_rate', 'world:economics/680'),
  ('dom:science.economics', 'obj:tax_evasion', 'world:economics/680'),
  ('dom:science.economics', 'obj:tax_avoidance', 'world:economics/680'),
  ('dom:science.economics', 'obj:debt_to_gdp', 'world:economics/680'),
  ('dom:science.economics', 'obj:nowcasting', 'world:economics/680'),
  ('dom:science.economics', 'obj:fiscal_rule', 'world:economics/680'),
  ('dom:science.economics', 'obj:economic_complexity', 'world:economics/680'),
  ('dom:science.economics', 'obj:circular_economy', 'world:economics/680'),
  ('dom:science.economics', 'obj:green_economy', 'world:economics/680'),
  ('dom:science.economics', 'obj:deindustrialization', 'world:economics/680'),
  ('dom:science.economics', 'obj:informal_economy', 'world:economics/680'),
  ('dom:science.economics', 'obj:shadow_economy', 'world:economics/680'),
  ('dom:science.economics', 'obj:platform_economy', 'world:economics/680'),
  ('dom:science.economics', 'obj:credit_risk_premium', 'world:economics/680');
