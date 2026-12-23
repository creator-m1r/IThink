-- Экология, раунд 23, задача 5: учебные числа и проверка понятий ветви.
-- Новых понятий и событий файл не создаёт: используются существующие понятия экологии.
-- Метка строк — source = 'world:ecology/200'.
-- Значения с пометой «учебный пример» не являются универсальными порогами природы.

DELETE FROM rita_relation WHERE source = 'world:ecology/200';
DELETE FROM rita_measure WHERE source = 'world:ecology/200';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:ecosystem', 'used_for', 'act:understand_essence', NULL, 21, 'kb', 'world:ecology/200', 'kb'),
  ('obj:biotope', 'used_for', 'act:understand_essence', NULL, 21, 'kb', 'world:ecology/200', 'kb'),
  ('obj:decomposer', 'used_for', 'act:understand_essence', NULL, 21, 'kb', 'world:ecology/200', 'kb'),
  ('obj:invasive_species', 'used_for', 'act:learn_new', NULL, 21, 'kb', 'world:ecology/200', 'kb'),
  ('obj:indicator_species', 'used_for', 'act:learn_new', NULL, 21, 'kb', 'world:ecology/200', 'kb'),
  ('obj:ecological_community', 'used_for', 'act:understand_essence', NULL, 21, 'kb', 'world:ecology/200', 'kb'),
  ('obj:community_structure', 'used_for', 'act:understand_essence', NULL, 21, 'kb', 'world:ecology/200', 'kb'),
  ('obj:species_evenness', 'used_for', 'act:count', NULL, 21, 'kb', 'world:ecology/200', 'kb'),
  ('obj:habitat_quality', 'used_for', 'act:understand_essence', NULL, 21, 'kb', 'world:ecology/200', 'kb'),
  ('obj:ecological_resilience', 'used_for', 'act:understand_essence', NULL, 21, 'kb', 'world:ecology/200', 'kb'),
  ('obj:ecological_threshold', 'used_for', 'act:understand_essence', NULL, 21, 'kb', 'world:ecology/200', 'kb'),
  ('obj:ecological_corridor', 'used_for', 'act:learn_new', NULL, 21, 'kb', 'world:ecology/200', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:ecosystem', 'trophic_levels_example', 'число трофических уровней в учебной экосистеме', 4, 1, 'уровень', 'учебный пример простой экосистемы; в природе число уровней различается', 'kb', 'world:ecology/200 — учебник биологии для 9 класса, раздел «Поток энергии в экосистеме»'),
  ('obj:biotope', 'representative_area_example', 'площадь учебного биотопа', 1, 1, 'км²', 'учебный пример участка с относительно однородными условиями; реальная площадь биотопа различается', 'kb', 'world:ecology/200 — учебник биологии для 9 класса, раздел «Биогеоценоз»'),
  ('obj:decomposer', 'decomposition_temperature_example', 'температура учебного опыта разложения', 20, 1, '°C', 'учебный пример температуры опыта; скорость разложения зависит также от влажности и состава вещества', 'kb', 'world:ecology/200 — учебник биологии для 9 класса, раздел «Круговорот веществ»'),
  ('obj:invasive_species', 'spread_rate_example', 'скорость распространения инвазивного вида в учебном примере', 10, 1, 'км/год', 'пример для моделирования; скорость зависит от вида, ландшафта и переноса человеком', 'kb', 'world:ecology/200 — справочник по экологии, раздел «Инвазивные виды»'),
  ('obj:indicator_species', 'observation_area_example', 'площадь пробной площадки для учёта индикаторного вида', 100, 1, 'м²', 'учебный пример пробной площадки; размер выбирают по виду и местообитанию', 'kb', 'world:ecology/200 — учебник биологии для 9 класса, раздел «Экологические исследования»'),
  ('obj:ecological_community', 'species_count_example', 'число видов в учебном сообществе', 100, 1, 'вид', 'учебный пример; видовое богатство зависит от площади и условий местообитания', 'kb', 'world:ecology/200 — учебник биологии для 9 класса, раздел «Сообщество организмов»'),
  ('obj:community_structure', 'dominant_share_example', 'доля доминирующего вида в учебном сообществе', 50, 100, '%', 'учебный пример распределения численности; это не общий порог доминирования', 'kb', 'world:ecology/200 — учебник биологии для 9 класса, раздел «Структура сообщества»'),
  ('obj:species_evenness', 'evenness_index_example', 'индекс видовой выравненности в учебном примере', 4, 5, 'индекс', 'учебный безразмерный пример; значения индекса зависят от выбранного метода расчёта', 'kb', 'world:ecology/200 — справочник по экологии, раздел «Структура сообщества»'),
  ('obj:habitat_quality', 'quality_index_example', 'индекс качества местообитания в учебном примере', 75, 100, '%', 'учебный пример нормированного индекса; методика и шкала должны быть указаны отдельно', 'kb', 'world:ecology/200 — учебник биологии для 9 класса, раздел «Мониторинг среды»'),
  ('obj:ecological_resilience', 'recovery_period_example', 'срок восстановления экосистемы в учебном примере', 10, 1, 'лет', 'учебный пример после нарушения; срок зависит от типа экосистемы и силы воздействия', 'kb', 'world:ecology/200 — Большая российская энциклопедия, статья «Экологическая устойчивость»'),
  ('obj:ecological_threshold', 'threshold_concentration_example', 'учебная пороговая концентрация вещества', 1, 10, 'мг/л', 'условный пример для модели; экологический порог зависит от вещества и чувствительности организмов', 'kb', 'world:ecology/200 — учебник биологии для 9 класса, раздел «Воздействие загрязнения»'),
  ('obj:ecological_corridor', 'corridor_width_example', 'ширина экологического коридора в учебном примере', 100, 1, 'м', 'учебный пример; необходимая ширина зависит от вида, ландшафта и цели коридора', 'kb', 'world:ecology/200 — Большая российская энциклопедия, статья «Экологический коридор»');
