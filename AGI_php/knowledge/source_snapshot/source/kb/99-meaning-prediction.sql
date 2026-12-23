-- u-05. Данные оценки, не исполняемые правила; частоты берутся только из эпизодов u-04.
CREATE TABLE IF NOT EXISTS rita_meaning_prediction_profile (
 id VARCHAR(40) PRIMARY KEY, kind VARCHAR(30) NOT NULL,
 features TEXT NOT NULL, examples TEXT NOT NULL, counterexamples TEXT NOT NULL,
 source VARCHAR(240) NOT NULL, alpha REAL NOT NULL, scope VARCHAR(120) NOT NULL,
 limitations TEXT NOT NULL
);
REPLACE INTO rita_meaning_prediction_profile
 (id,kind,features,examples,counterexamples,source,alpha,scope,limitations) VALUES
 ('observed','predictive_estimate',
 'Частоты уникальных позиций эпизодов; точное действие; род запроса покрывает наблюдённый вид; явная пустая роль',
 'После заказа возможны оплата и отмена; у оплаты может быть неназванная цель',
 'Последнее событие не обязательно цель; одинаковый вид не тождество участников; неизвестное слово не пустая роль',
 'Fillmore 1982 sec.2; Schank and Abelson 1977 ch.3; Chambers and Jurafsky 2008 sec.3; Manning et al. 2008 sec.13.3',
 1,'observed_outcomes_given_single_event_and_supported_scenario',
  '["single_event_context","observed_alternatives_only","no_unseen_or_end_mass","source_positions_not_independent_trials","concept_templates_not_entity_identity","goal_only_from_explicit_observed_purpose","prediction_not_truth_or_causality"]');

-- u-free-001: дополнительная сущность контекста в существующем контейнере, не таблица правил.
REPLACE INTO rita_meaning_prediction_profile
 (id,kind,features,examples,counterexamples,source,alpha,scope,limitations) VALUES
 ('observed_history','predictive_estimate',
 'Упорядоченная смежная история целиком внутри поддержанного сценария; все действия и названные роли; без отката к последнему событию',
 'Одинаковое текущее действие после разных предшествующих событий может иметь разные наблюдённые продолжения',
 'Совпадение только последнего события не подтверждает всю историю; одинаковый вид участника не доказывает кореференцию',
 'Schank and Abelson 1977 ch.3; Chambers and Jurafsky 2008 sec.3; Manning et al. 2008 sec.13.3; local contiguous-history variant',
 1,'observed_outcomes_given_contiguous_history_and_supported_scenario',
  '["contiguous_history_within_one_supported_script","no_context_backoff","query_coreference_not_inferred","observed_alternatives_only","no_unseen_or_end_mass","source_positions_not_independent_trials","concept_templates_not_entity_identity","goal_only_from_explicit_observed_purpose","prediction_not_truth_or_causality"]');

-- u-free-002: отдельная оценка границы, не изменение условного распределения next_models.
REPLACE INTO rita_meaning_prediction_profile
 (id,kind,features,examples,counterexamples,source,alpha,scope,limitations) VALUES
 ('episode_boundary','predictive_estimate',
  'Два исхода: явно подтверждённый конец исходного эпизода и поддержанное продолжение; обрезанные и неизвестные конечные позиции исключаются; уникальные позиции; сглаживание Лапласа по обоим исходам, включая нулевую частоту',
 'После последнего события размеченного эпизода наблюдается граница; после внутреннего события с поддержанным следующим шагом наблюдается продолжение',
 'Конец окна сценария не конец эпизода; неподдержанный следующий шаг не завершение; конец отрывка не доказывает конец реального процесса',
  'Schank and Abelson 1977 ch.3; Manning et al. 2008 sec.13.3; Klein and Moeschberger 2003 sec.3.2; local binary estimator, not survival estimation',
 1,'annotated_episode_end_vs_supported_continuation_given_eligible_matched_positions',
  '["caller_supplies_completion_annotation","missing_ending_is_unknown","censored_and_unknown_endpoints_excluded_with_evidence","source_truncation_not_detected_automatically","not_a_survival_estimator","unsupported_successors_excluded_with_evidence","conditional_on_eligible_positions","binary_add_alpha_includes_zero_count_outcomes","next_models_remain_conditional_on_supported_continuation","no_unseen_event_mass","source_positions_not_independent_trials","not_real_world_completion_or_causality"]');
