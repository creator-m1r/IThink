-- Экономика: издержки переключения, межвременной выбор, финансовые механизмы и сигналы.
-- Метка строк — source = 'world:economics/560'.

DELETE FROM rita_concept WHERE source = 'world:economics/560';
DELETE FROM rita_relation WHERE source = 'world:economics/560';
DELETE FROM rita_essence WHERE source = 'world:economics/560';
DELETE FROM rita_domain_member WHERE source = 'world:economics/560';
DELETE FROM rita_wordform_exception WHERE note_ru = 'world:economics/560';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:switching_cost', 'object', 'издержка', 'переключение', '', 'f', 'kb', 'world:economics/560', 'kb', NULL),
  ('obj:bank_run', 'object', 'паника', 'банковский', '', 'f', 'kb', 'world:economics/560', 'kb', NULL),
  ('obj:intertemporal_choice', 'object', 'выбор', 'межвременной', '', 'm', 'kb', 'world:economics/560', 'kb', NULL),
  ('obj:discount_factor', 'object', 'коэффициент', 'дисконтный', '', 'm', 'kb', 'world:economics/560', 'kb', NULL),
  ('obj:time_preference', 'object', 'предпочтение', 'временной', '', 'n', 'kb', 'world:economics/560', 'kb', NULL),
  ('obj:sunk_cost', 'object', 'издержка', 'безвозвратный', '', 'f', 'kb', 'world:economics/560', 'kb', NULL),
  ('obj:credit_crunch', 'object', 'сжатие', 'кредитный', '', 'n', 'kb', 'world:economics/560', 'kb', NULL),
  ('obj:debt_deflation', 'object', 'дефляция', 'долговой', '', 'f', 'kb', 'world:economics/560', 'kb', NULL),
  ('obj:secular_stagnation', 'object', 'стагнация', 'вековой', '', 'f', 'kb', 'world:economics/560', 'kb', NULL),
  ('obj:fisher_effect', 'object', 'эффект', 'фишера', '', 'm', 'kb', 'world:economics/560', 'kb', NULL),
  ('obj:wealth_effect', 'object', 'эффект', 'богатства', '', 'm', 'kb', 'world:economics/560', 'kb', NULL),
  ('obj:matching_market', 'object', 'рынок', 'сопоставления', '', 'm', 'kb', 'world:economics/560', 'kb', NULL),
  ('obj:reservation_wage', 'object', 'зарплата', 'резервный', '', 'f', 'kb', 'world:economics/560', 'kb', NULL),
  ('obj:bid', 'object', 'заявка', 'аукционный', '', 'f', 'kb', 'world:economics/560', 'kb', NULL),
  ('obj:search_cost', 'object', 'издержка', 'поисковый', '', 'f', 'kb', 'world:economics/560', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:switching_cost', 'is_a', 'obj:cost', NULL, 1, 'kb', 'world:economics/560', 'kb'),
  ('obj:bank_run', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/560', 'kb'),
  ('obj:intertemporal_choice', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/560', 'kb'),
  ('obj:discount_factor', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/560', 'kb'),
  ('obj:time_preference', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/560', 'kb'),
  ('obj:sunk_cost', 'is_a', 'obj:cost', NULL, 1, 'kb', 'world:economics/560', 'kb'),
  ('obj:credit_crunch', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/560', 'kb'),
  ('obj:debt_deflation', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/560', 'kb'),
  ('obj:secular_stagnation', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/560', 'kb'),
  ('obj:fisher_effect', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/560', 'kb'),
  ('obj:wealth_effect', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/560', 'kb'),
  ('obj:matching_market', 'is_a', 'obj:market', NULL, 1, 'kb', 'world:economics/560', 'kb'),
  ('obj:reservation_wage', 'is_a', 'obj:wage', NULL, 1, 'kb', 'world:economics/560', 'kb'),
  ('obj:bid', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/560', 'kb'),
  ('obj:search_cost', 'is_a', 'obj:cost', NULL, 1, 'kb', 'world:economics/560', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:switching_cost', 1, 'essential', 'is_a', 'obj:cost', 'Издержка переключения — затрата ресурсов при переходе от одного поставщика, технологии или продукта к другому.', 'world:economics/560'),
  ('obj:switching_cost', 2, 'fact', 'fact', '', 'Высокие издержки переключения могут удерживать покупателя у прежнего поставщика.', 'world:economics/560'),
  ('obj:bank_run', 1, 'essential', 'is_a', 'obj:notion', 'Банковская паника — массовое изъятие вкладов из банка из-за ожидания его неплатёжеспособности.', 'world:economics/560'),
  ('obj:bank_run', 2, 'fact', 'fact', '', 'Массовое изъятие вкладов может вызвать нехватку ликвидности даже у банка с качественными активами.', 'world:economics/560'),
  ('obj:intertemporal_choice', 1, 'essential', 'is_a', 'obj:notion', 'Межвременной выбор — решение о распределении потребления, дохода или ресурсов между разными периодами.', 'world:economics/560'),
  ('obj:intertemporal_choice', 2, 'fact', 'fact', '', 'Процентная ставка влияет на выбор между текущим потреблением и сбережением.', 'world:economics/560'),
  ('obj:discount_factor', 1, 'essential', 'is_a', 'obj:quantity', 'Дисконтный коэффициент — множитель, переводящий будущую величину в её оценку в настоящем периоде.', 'world:economics/560'),
  ('obj:discount_factor', 2, 'fact', 'fact', '', 'При положительной ставке дисконтный коэффициент будущего периода обычно меньше единицы.', 'world:economics/560'),
  ('obj:time_preference', 1, 'essential', 'is_a', 'obj:notion', 'Временное предпочтение — относительная оценка человеком благ, доступных сейчас и в будущем.', 'world:economics/560'),
  ('obj:time_preference', 2, 'fact', 'fact', '', 'Более сильное предпочтение настоящего обычно повышает склонность к текущему потреблению.', 'world:economics/560'),
  ('obj:sunk_cost', 1, 'essential', 'is_a', 'obj:cost', 'Безвозвратная издержка — уже понесённая затрата, которую нельзя вернуть изменением будущего решения.', 'world:economics/560'),
  ('obj:sunk_cost', 2, 'fact', 'fact', '', 'Рациональное решение не должно зависеть от безвозвратных издержек, если они не меняют будущие результаты.', 'world:economics/560'),
  ('obj:credit_crunch', 1, 'essential', 'is_a', 'obj:notion', 'Кредитное сжатие — резкое сокращение доступности кредитов для заёмщиков.', 'world:economics/560'),
  ('obj:credit_crunch', 2, 'fact', 'fact', '', 'Кредитное сжатие может уменьшить инвестиции и потребительские расходы.', 'world:economics/560'),
  ('obj:debt_deflation', 1, 'essential', 'is_a', 'obj:notion', 'Долговая дефляция — спад цен, который увеличивает реальное бремя долгов и усиливает сокращение расходов.', 'world:economics/560'),
  ('obj:debt_deflation', 2, 'fact', 'fact', '', 'Падение цен повышает реальную стоимость фиксированного номинального долга.', 'world:economics/560'),
  ('obj:secular_stagnation', 1, 'essential', 'is_a', 'obj:notion', 'Вековая стагнация — длительное состояние слабого роста при недостаточном спросе на инвестиции относительно сбережений.', 'world:economics/560'),
  ('obj:secular_stagnation', 2, 'fact', 'fact', '', 'Вековая стагнация может сопровождаться длительно низкими процентными ставками.', 'world:economics/560'),
  ('obj:fisher_effect', 1, 'essential', 'is_a', 'obj:notion', 'Эффект Фишера — связь номинальной процентной ставки с реальной ставкой и ожидаемой инфляцией.', 'world:economics/560'),
  ('obj:fisher_effect', 2, 'fact', 'fact', '', 'При неизменной реальной ставке рост ожидаемой инфляции обычно повышает номинальную ставку.', 'world:economics/560'),
  ('obj:wealth_effect', 1, 'essential', 'is_a', 'obj:notion', 'Эффект богатства — изменение спроса, вызванное изменением реальной стоимости имущества или финансовых активов.', 'world:economics/560'),
  ('obj:wealth_effect', 2, 'fact', 'fact', '', 'Рост реального богатства домохозяйства может увеличить его потребительские расходы.', 'world:economics/560'),
  ('obj:matching_market', 1, 'essential', 'is_a', 'obj:market', 'Рынок сопоставления — рынок, на котором распределение участников по парам или местам является частью сделки.', 'world:economics/560'),
  ('obj:matching_market', 2, 'fact', 'fact', '', 'На рынке труда сопоставление работников и рабочих мест влияет на занятость.', 'world:economics/560'),
  ('obj:reservation_wage', 1, 'essential', 'is_a', 'obj:wage', 'Резервная зарплата — наименьшая оплата, при которой работник согласен принять работу.', 'world:economics/560'),
  ('obj:reservation_wage', 2, 'fact', 'fact', '', 'Предложение труда может увеличиться, если предлагаемая зарплата превышает резервную зарплату работника.', 'world:economics/560'),
  ('obj:bid', 1, 'essential', 'is_a', 'obj:notion', 'Аукционная заявка — предложение участника аукциона о цене или условиях покупки либо продажи.', 'world:economics/560'),
  ('obj:bid', 2, 'fact', 'fact', '', 'В конкурентном аукционе изменение заявок участников влияет на итоговую цену.', 'world:economics/560'),
  ('obj:search_cost', 1, 'essential', 'is_a', 'obj:cost', 'Поисковая издержка — затрата времени или ресурсов на поиск подходящего товара, работника, работы или контрагента.', 'world:economics/560'),
  ('obj:search_cost', 2, 'fact', 'fact', '', 'Высокие поисковые издержки могут уменьшить число сделок на рынке.', 'world:economics/560');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:switching_cost', 3, 'fact', 'fact', '', 'Издержки переключения особенно значимы, когда новый поставщик требует обучения или переноса данных.', 'world:economics/560'),
  ('obj:bank_run', 3, 'fact', 'fact', '', 'Система страхования вкладов может уменьшать вероятность банковской паники.', 'world:economics/560'),
  ('obj:intertemporal_choice', 3, 'fact', 'fact', '', 'Сбережение переносит часть ресурсов текущего периода для использования в будущем.', 'world:economics/560'),
  ('obj:discount_factor', 3, 'fact', 'fact', '', 'Чем дальше будущий период, тем меньше его текущая оценка при постоянном положительном дисконтировании.', 'world:economics/560'),
  ('obj:time_preference', 3, 'fact', 'fact', '', 'Временное предпочтение влияет на решения о сбережениях и займах.', 'world:economics/560'),
  ('obj:sunk_cost', 3, 'fact', 'fact', '', 'Безвозвратная издержка отличается от будущей издержки тем, что уже не зависит от выбора.', 'world:economics/560'),
  ('obj:credit_crunch', 3, 'fact', 'fact', '', 'Кредитное сжатие может возникнуть после ухудшения качества банковских активов.', 'world:economics/560'),
  ('obj:debt_deflation', 3, 'fact', 'fact', '', 'Долговая дефляция может приводить к сокращению инвестиций и занятости.', 'world:economics/560'),
  ('obj:secular_stagnation', 3, 'fact', 'fact', '', 'Слабый рост производительности может поддерживать условия вековой стагнации.', 'world:economics/560'),
  ('obj:fisher_effect', 3, 'fact', 'fact', '', 'Реальная процентная ставка примерно равна номинальной ставке за вычетом ожидаемой инфляции.', 'world:economics/560'),
  ('obj:wealth_effect', 3, 'fact', 'fact', '', 'Падение стоимости активов может уменьшить потребление через эффект богатства.', 'world:economics/560'),
  ('obj:matching_market', 3, 'fact', 'fact', '', 'Качество сопоставления на рынке влияет на производительность и продолжительность занятости.', 'world:economics/560'),
  ('obj:reservation_wage', 3, 'fact', 'fact', '', 'Резервная зарплата зависит от дохода без работы и привлекательности доступных рабочих мест.', 'world:economics/560'),
  ('obj:bid', 3, 'fact', 'fact', '', 'Заявка может быть отклонена, если её условия хуже установленного правила аукциона.', 'world:economics/560'),
  ('obj:search_cost', 3, 'fact', 'fact', '', 'Интернет-поиск и посредники могут снижать поисковые издержки участников рынка.', 'world:economics/560');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.economics', 'obj:switching_cost', 'world:economics/560'),
  ('dom:science.economics', 'obj:bank_run', 'world:economics/560'),
  ('dom:science.economics', 'obj:intertemporal_choice', 'world:economics/560'),
  ('dom:science.economics', 'obj:discount_factor', 'world:economics/560'),
  ('dom:science.economics', 'obj:time_preference', 'world:economics/560'),
  ('dom:science.economics', 'obj:sunk_cost', 'world:economics/560'),
  ('dom:science.economics', 'obj:credit_crunch', 'world:economics/560'),
  ('dom:science.economics', 'obj:debt_deflation', 'world:economics/560'),
  ('dom:science.economics', 'obj:secular_stagnation', 'world:economics/560'),
  ('dom:science.economics', 'obj:fisher_effect', 'world:economics/560'),
  ('dom:science.economics', 'obj:wealth_effect', 'world:economics/560'),
  ('dom:science.economics', 'obj:matching_market', 'world:economics/560'),
  ('dom:science.economics', 'obj:reservation_wage', 'world:economics/560'),
  ('dom:science.economics', 'obj:bid', 'world:economics/560'),
  ('dom:science.economics', 'obj:search_cost', 'world:economics/560');
