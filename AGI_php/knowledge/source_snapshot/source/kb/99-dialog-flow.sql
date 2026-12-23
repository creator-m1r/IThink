-- Data entities only. Selection, priority and state transitions live in PHP.
CREATE TABLE IF NOT EXISTS rita_dialog_flow_cue (
    id VARCHAR(96) PRIMARY KEY,
    kind VARCHAR(32) NOT NULL,
    move_code VARCHAR(32) NOT NULL,
    form TEXT NOT NULL,
    features TEXT NOT NULL,
    examples TEXT NOT NULL,
    counterexamples TEXT NOT NULL,
    source TEXT NOT NULL
);

REPLACE INTO rita_dialog_flow_cue
    (id, kind, move_code, form, features, examples, counterexamples, source) VALUES
('flow.close.bye', 'cue', 'finish', 'До свидания', 'whole_turn;explicit_close', 'До свидания!', 'Он сказал: до свидания.', 'Levinson, Pragmatics, 1983, ch. 6: closing sequences'),
('flow.close.enough', 'cue', 'finish', 'На сегодня всё', 'whole_turn;explicit_close', 'На сегодня всё.', 'На сегодня всё рассчитано?', 'Levinson, Pragmatics, 1983, ch. 6: closing sequences'),
('flow.close.thanks', 'cue', 'finish', 'Спасибо, на этом закончим', 'whole_turn;explicit_close', 'Спасибо, на этом закончим.', 'Спасибо, а теперь проверь вал.', 'Levinson, Pragmatics, 1983, ch. 6: closing sequences'),
('flow.close.stop', 'cue', 'finish', 'Давай закончим', 'whole_turn;explicit_close', 'Давай закончим.', 'Давай закончим расчёт и продолжим.', 'Levinson, Pragmatics, 1983, ch. 6: closing sequences'),
('flow.return.previous', 'cue', 'return', 'Вернёмся к предыдущей теме', 'whole_turn;recent_suspended_topic', 'Вернёмся к предыдущей теме.', 'Не вернёмся к предыдущей теме.', 'Levinson, Pragmatics, 1983, ch. 6: topic organization'),
('flow.return.back', 'cue', 'return', 'Вернёмся назад', 'whole_turn;recent_suspended_topic', 'Вернёмся назад.', 'Можем ли мы вернуться назад?', 'Levinson, Pragmatics, 1983, ch. 6: topic organization'),
('flow.transition.other', 'cue', 'transition', 'Давай о другом', 'whole_turn;requires_topic', 'Давай о другом.', 'Он предложил поговорить о другом.', 'Levinson, Pragmatics, 1983, ch. 6: topic organization'),
('flow.transition.change', 'cue', 'transition', 'Сменим тему', 'whole_turn;requires_topic', 'Сменим тему.', 'Не сменим тему.', 'Levinson, Pragmatics, 1983, ch. 6: topic organization'),
('flow.continue.next', 'cue', 'continue', 'Что дальше', 'whole_turn;requires_next_step', 'Что дальше?', 'Я знаю, что дальше делать.', 'Levinson, Pragmatics, 1983, ch. 6: adjacency pairs'),
('flow.continue.go', 'cue', 'continue', 'Продолжим', 'whole_turn;requires_next_step', 'Продолжим.', 'Продолжим завтра?', 'Levinson, Pragmatics, 1983, ch. 6: adjacency pairs'),
('flow.exception.notclose', 'exception', 'unknown', 'Не будем заканчивать', 'negated_closure', 'Не будем заканчивать.', 'Будем заканчивать.', 'Levinson, Pragmatics, 1983, ch. 6: context and repair'),
('flow.exception.thanks', 'exception', 'unknown', 'Спасибо', 'gratitude_not_closure', 'Спасибо!', 'Спасибо, на этом закончим.', 'Levinson, Pragmatics, 1983, ch. 6: pre-closing versus closing'),
('flow.exception.notchange', 'exception', 'unknown', 'Не будем менять тему', 'negated_transition', 'Не будем менять тему.', 'Сменим тему.', 'Levinson, Pragmatics, 1983, ch. 6: context and repair');

REPLACE INTO rita_dialog_flow_cue
    (id, kind, move_code, form, features, examples, counterexamples, source) VALUES
('flow.close.informal', 'cue', 'finish', 'До встречи', 'whole_turn;explicit_close', 'До встречи!', 'Расскажи о подготовке до встречи.', 'Levinson, Pragmatics, 1983, ch. 6: closing sequences'),
('flow.close.done', 'cue', 'finish', 'На этом закончим', 'whole_turn;explicit_close', 'На этом закончим.', 'На этом закончим?', 'Levinson, Pragmatics, 1983, ch. 6: closing sequences'),
('flow.exception.notreturn', 'exception', 'unknown', 'Не будем возвращаться', 'negated_return', 'Не будем возвращаться.', 'Вернёмся назад.', 'Levinson, Pragmatics, 1983, ch. 6: context and repair'),
('flow.exception.homonym', 'exception', 'unknown', 'Пока', 'ambiguous_farewell_or_temporal_fragment', 'Пока!', 'Пока расчёт выполняется, обсудим раму.', 'Levinson, Pragmatics, 1983, ch. 6: context and closing sequences');

CREATE TABLE IF NOT EXISTS rita_dialog_move_frame (
    id VARCHAR(96) PRIMARY KEY,
    kind VARCHAR(32) NOT NULL,
    features TEXT NOT NULL,
    template TEXT NOT NULL,
    examples TEXT NOT NULL,
    counterexamples TEXT NOT NULL,
    source TEXT NOT NULL
);

REPLACE INTO rita_dialog_move_frame
    (id, kind, features, template, examples, counterexamples, source) VALUES
('flow.frame.missing', 'clarify.missing', 'required_slot;label', 'Нужно уточнение: {label}. Какое значение использовать?', 'Нужно уточнение: длина вала. Какое значение использовать?', 'Необязательный цвет детали не мешает расчёту.', 'Levinson, Pragmatics, 1983, ch. 6: repair; Rita ai-engineer/36, section 0'),
('flow.frame.ambiguity', 'clarify.ambiguity', 'answer_depends_on_choice;label;options', 'Уточним: {label}. Какой вариант имеется в виду: {options}?', 'Уточним: ключ. Какой вариант имеется в виду: инструмент; родник?', 'Если вопрос о различии значений, выбирать одно не требуется.', 'Levinson, Pragmatics, 1983, ch. 6: repair; Rita ai-engineer/36, section 0'),
('flow.frame.wait', 'wait', 'same_blocker;no_repeated_question', 'Без этого уточнения пока нельзя продолжить выбранный шаг.', 'Вопрос уже задан, значение ещё неизвестно.', 'Не выдавать предположение за ответ собеседника.', 'Levinson, Pragmatics, 1983, ch. 6: repair sequences'),
('flow.frame.topic', 'clarify.topic', 'transition_without_target', 'Какую тему обсудим?', 'Сменим тему.', 'Не угадывать новую тему.', 'Levinson, Pragmatics, 1983, ch. 6: topic organization'),
('flow.frame.pickup', 'pickup', 'resolved_active_topic;no_agreement_claim', 'Продолжим обсуждение темы «{topic}».', 'Продолжим обсуждение темы «расчёт вала».', 'Подхват темы не означает согласия с утверждением.', 'Levinson, Pragmatics, 1983, ch. 6: topical coherence'),
('flow.frame.transition', 'transition', 'user_selected_topic;suspend_old', 'Перейдём к теме «{topic}».', 'Перейдём к теме «рама».', 'Не переходить без выбранной темы.', 'Levinson, Pragmatics, 1983, ch. 6: topic organization'),
('flow.frame.return', 'return', 'recorded_suspended_topic', 'Вернёмся к теме «{topic}».', 'Вернёмся к теме «расчёт вала».', 'Не объявлять новую тему ранее обсуждавшейся.', 'Levinson, Pragmatics, 1983, ch. 6: topic organization'),
('flow.frame.offer', 'offer', 'caller_supplied_step;optional;no_execution', 'Можно продолжить: {step}. Перейдём к этому шагу?', 'Можно продолжить: проверить прогиб. Перейдём к этому шагу?', 'Предложение не считается согласием и не запускает расчёт.', 'Levinson, Pragmatics, 1983, ch. 6: adjacency pairs'),
('flow.frame.closeoffer', 'offer.close', 'task_complete;conversation_not_closed', 'Этот шаг завершён. Продолжим обсуждение или на этом закончим?', 'Расчёт завершён, но собеседник ещё не попрощался.', 'Не завершать разговор по одному факту готовности расчёта.', 'Levinson, Pragmatics, 1983, ch. 6: pre-closing sequences'),
('flow.frame.finish', 'finish', 'explicit_close;retain_history', 'На этом закончим. До встречи!', 'На сегодня всё.', 'Спасибо само по себе не завершает разговор.', 'Levinson, Pragmatics, 1983, ch. 6: closing sequences');
