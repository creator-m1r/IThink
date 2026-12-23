-- Инженерное дело: числа для обучения и связи проверки инженерного решения.
-- Новых понятий нет: используются понятия предыдущих задач ветви.
-- Метка строк — source = 'world:engineering/150'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: ГОСТ 2.102-2013, ISO/IEC/IEEE 15288:2015, ISO 9001:2015,
-- учебники по проектированию, инженерному анализу и испытаниям технических систем.

DELETE FROM rita_relation WHERE source = 'world:engineering/150';
DELETE FROM rita_measure WHERE source LIKE 'world:engineering/150%';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:engineering_verification', 'has_part', 'obj:engineering_requirement', NULL, 1, 'kb', 'world:engineering/150', 'kb'),
  ('obj:engineering_verification', 'has_part', 'obj:calculation', NULL, 2, 'kb', 'world:engineering/150', 'kb'),
  ('obj:engineering_verification', 'has_part', 'obj:test', NULL, 3, 'kb', 'world:engineering/150', 'kb'),
  ('obj:engineering_validation', 'has_part', 'obj:engineering_experiment', NULL, 1, 'kb', 'world:engineering/150', 'kb'),
  ('obj:acceptance_test', 'has_part', 'obj:engineering_requirement', NULL, 1, 'kb', 'world:engineering/150', 'kb'),
  ('obj:acceptance_test', 'has_part', 'obj:engineering_report', NULL, 2, 'kb', 'world:engineering/150', 'kb'),
  ('obj:qualification_test', 'has_part', 'obj:load_case', NULL, 1, 'kb', 'world:engineering/150', 'kb'),
  ('obj:qualification_test', 'has_part', 'obj:engineering_report', NULL, 2, 'kb', 'world:engineering/150', 'kb'),
  ('obj:engineering_simulation', 'used_for', 'act:test', NULL, 1, 'kb', 'world:engineering/150', 'kb'),
  ('obj:engineering_experiment', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:engineering/150', 'kb'),
  ('obj:engineering_report', 'used_for', 'act:check', NULL, 1, 'kb', 'world:engineering/150', 'kb'),
  ('obj:design_alternative', 'used_for', 'act:compare', NULL, 1, 'kb', 'world:engineering/150', 'kb'),
  ('obj:engineering_metric', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:engineering/150', 'kb'),
  ('obj:engineering_requirement', 'used_for', 'act:test', NULL, 1, 'kb', 'world:engineering/150', 'kb'),
  ('obj:engineering_change', 'has_part', 'obj:engineering_report', NULL, 1, 'kb', 'world:engineering/150', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:engineering_verification', 'main_methods', 'число основных способов инженерной проверки', 4, 1, 'шт.', 'расчёт, измерение, анализ и испытание; способы выбирают по требованию и доступным данным', 'kb', 'world:engineering/150 — ISO/IEC/IEEE 15288:2015, процессы верификации; учебник по инженерному проектированию'),
  ('obj:engineering_validation', 'evidence_types', 'число основных типов подтверждения пригодности изделия', 3, 1, 'шт.', 'анализ, демонстрация и испытание; конкретный набор зависит от назначения изделия', 'kb', 'world:engineering/150 — ISO/IEC/IEEE 15288:2015, процессы валидации; учебник по испытаниям технических систем'),
  ('obj:acceptance_test', 'result_states', 'число основных исходов приёмочного испытания', 2, 1, 'шт.', 'изделие принимают или отклоняют по заранее установленным критериям', 'kb', 'world:engineering/150 — ГОСТ 15.309-98, порядок приёмки и испытаний продукции'),
  ('obj:qualification_test', 'stages', 'число основных этапов квалификационного испытания', 3, 1, 'шт.', 'подготовка, воздействие и оценка результатов; программа конкретного изделия может быть подробнее', 'kb', 'world:engineering/150 — ГОСТ 15.309-98; учебник по испытаниям технических систем'),
  ('obj:engineering_report', 'minimum_sections', 'минимальное учебное число разделов инженерного отчёта', 4, 1, 'шт.', 'условия, методика, результаты и выводы; состав отчёта зависит от задачи', 'kb', 'world:engineering/150 — учебник по инженерному эксперименту и оформлению результатов'),
  ('obj:design_alternative', 'comparison_criteria', 'минимальное учебное число критериев сравнения проектных вариантов', 3, 1, 'шт.', 'пример: выполнение требований, безопасность и сложность изготовления', 'kb', 'world:engineering/150 — учебник по инженерному проектированию'),
  ('obj:engineering_metric', 'recommended_precision', 'рекомендуемая точность учебного инженерного показателя', 3, 1, '%', 'для предварительного сравнения вариантов; рабочую точность назначают по назначению показателя', 'kb', 'world:engineering/150 — учебник по инженерным расчётам и оценке погрешности'),
  ('obj:engineering_requirement', 'verification_fields', 'минимальное учебное число полей проверяемого требования', 3, 1, 'поле', 'условие, измеряемый результат и критерий соответствия', 'kb', 'world:engineering/150 — ISO/IEC/IEEE 15288:2015, требования и верификация'),
  ('obj:engineering_simulation', 'model_checks', 'минимальное учебное число проверок инженерной модели', 3, 1, 'шт.', 'геометрия, исходные данные и граничные условия проверяются до использования результата', 'kb', 'world:engineering/150 — учебник по компьютерному инженерному моделированию'),
  ('obj:engineering_experiment', 'repeat_count', 'минимальное учебное число повторов инженерного эксперимента', 3, 1, 'повтор', 'повторение помогает заметить случайное рассеяние результата; точное число задаёт программа эксперимента', 'kb', 'world:engineering/150 — учебник по планированию инженерного эксперимента'),
  ('obj:engineering_change', 'impact_checks', 'минимальное учебное число проверок влияния инженерного изменения', 3, 1, 'шт.', 'проверяют требования, безопасность и связанные части изделия', 'kb', 'world:engineering/150 — ISO/IEC/IEEE 15288:2015, управление изменениями; учебник по управлению конфигурацией'),
  ('obj:engineering_metric', 'quality_dimensions', 'число базовых измерений инженерного показателя', 2, 1, 'измерение', 'значение и единица измерения образуют минимальную запись числового показателя', 'kb', 'world:engineering/150 — Международная система единиц; учебник по инженерным измерениям');
