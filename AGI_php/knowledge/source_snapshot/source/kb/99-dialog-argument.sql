-- Argument entities and wording only. Processing and acceptance are PHP methods.
CREATE TABLE IF NOT EXISTS rita_dialog_argument_cue (
 id VARCHAR(60) PRIMARY KEY, kind VARCHAR(24) NOT NULL, form VARCHAR(120) NOT NULL,
 features TEXT NOT NULL, example TEXT NOT NULL, counterexample TEXT NOT NULL, source TEXT NOT NULL
);
REPLACE INTO rita_dialog_argument_cue (id,kind,form,features,example,counterexample,source) VALUES
('reason.because','reason','потому что','тезис слева; основание справа; истинность не установлена','Нужна проверка, потому что изменились условия.','Он спросил, потому что не знал.','99-dialog-argument; Розенталь, Практическая стилистика, раздел Причинные конструкции; авторские примеры'),
('reason.since','reason','так как','тезис слева; основание справа','Нужен пересчёт, так как нагрузка выросла.','Так как же поступить?','99-dialog-argument; Розенталь, Практическая стилистика, раздел Причинные конструкции; авторские примеры'),
('conclusion.therefore','conclusion','следовательно','основание слева; тезис справа','Условия изменились, следовательно, нужен пересчёт.','Слово «следовательно» вводное.','99-dialog-argument; Ивин, Логика, раздел Аргументация; авторские примеры'),
('conclusion.hence','conclusion','поэтому','основание слева; следствие справа; не доказательство','Нагрузка выросла, поэтому нужен пересчёт.','Поэтому?','99-dialog-argument; Розенталь, Практическая стилистика, раздел Причинные конструкции; авторские примеры'),
('exception.not.because','exception','не потому что','отрицание причинной связи; не обычное обоснование','Отказ не потому что дорого.','Отказ потому что дорого.','99-dialog-argument; Русская грамматика, том второй, раздел Отрицание; авторский пример'),
('exception.not.since','exception','не так как','возможное сравнение или отрицание; требуется разбор','Сделано не так как прежде.','Нужен расчёт, так как условия новые.','99-dialog-argument; Русская грамматика, том второй, раздел Сравнительные конструкции; авторский пример');

CREATE TABLE IF NOT EXISTS rita_dialog_argument_type (
 id VARCHAR(60) PRIMARY KEY, kind VARCHAR(24) NOT NULL, features TEXT NOT NULL,
 example TEXT NOT NULL, counterexample TEXT NOT NULL, source TEXT NOT NULL
);
REPLACE INTO rita_dialog_argument_type (id,kind,features,example,counterexample,source) VALUES
('fact','empirical','проверяемое утверждение с происхождением; запись не равна независимой проверке','Зафиксирован результат измерения.','Мне просто кажется.','99-dialog-argument; Ивин, Логика, раздел Эмпирическая аргументация'),
('cause','causal','требуется отдельно установленная причинная связь','Нагрев вызвал расширение.','После этого значит вследствие этого.','99-dialog-argument; Ивин, Логика, раздел Причинное объяснение'),
('example','illustrative','единичный случай; не доказывает всеобщность','В этом образце найден дефект.','Значит дефектны все образцы.','99-dialog-argument; Ивин, Логика, раздел Индукция'),
('analogy','comparative','сходство по существенным признакам; не тождество','Сходная конструкция даёт гипотезу.','Похожие вещи во всём одинаковы.','99-dialog-argument; Ивин, Логика, раздел Аналогия'),
('authority','testimonial','источник компетентен в конкретной области; не доказательство сам по себе','В справочнике указан диапазон применимости.','Все так говорят.','99-dialog-argument; Ивин, Логика, раздел Аргумент к авторитету');

CREATE TABLE IF NOT EXISTS rita_dialog_argument_frame (
 id VARCHAR(60) PRIMARY KEY, kind VARCHAR(24) NOT NULL, text TEXT NOT NULL,
 features TEXT NOT NULL, example TEXT NOT NULL, counterexample TEXT NOT NULL, source TEXT NOT NULL
);
REPLACE INTO rita_dialog_argument_frame (id,kind,text,features,example,counterexample,source) VALUES
('thesis','composition','Тезис: {content}','авторство тезиса у вызывающего','Тезис: нужен пересчёт.','Доказано без доводов.','99-dialog-argument; Ивин, Логика, раздел Тезис и аргументы; авторская формулировка'),
('ground','composition','Довод: {content}','основание из памяти; релевантность разрешена вызывающим','Довод: известен результат.','Любой факт доказывает любой тезис.','99-dialog-argument; Toulmin, The Uses of Argument, chapter III; авторская формулировка'),
('reservation','composition','Контрдовод: {content}','сохранить возражение; не скрывать','Контрдовод: есть ограничение.','Возражений не бывает.','99-dialog-argument; Toulmin, The Uses of Argument, chapter III, Rebuttal; авторская формулировка'),
('conclusion.supported','conclusion','Вывод: приведённые доводы поддерживают тезис в указанных условиях; это ещё не строгое доказательство.','не подменять релевантность логическим следованием','Тезис поддержан.','Безусловно доказано.','99-dialog-argument; Toulmin, The Uses of Argument, chapter III, Qualifier; авторская формулировка'),
('conclusion.qualified','conclusion','Вывод: у тезиса есть основания, но возражения или непроверенные доводы требуют отдельной проверки.','смешанные и неполные основания','Нужна проверка ограничений.','Возражение можно скрыть.','99-dialog-argument; Toulmin, The Uses of Argument, chapter III, Rebuttal; авторская формулировка'),
('conclusion.unknown','conclusion','Вывод: имеющихся оснований недостаточно, чтобы поддержать тезис.','неизвестное не ложно','Недостаточно оснований.','Тезис опровергнут отсутствием данных.','99-dialog-argument; Ивин, Логика, раздел Достаточное основание; авторская формулировка'),
('agree','response','Этот довод согласуется с имеющимися знаниями: {content}','согласие только с посылкой','Посылка подтверждается памятью.','Всё рассуждение доказано.','99-dialog-argument; Ивин, Логика, раздел Спор; авторская формулировка'),
('counter','response','С этим доводом есть противоречие в имеющихся знаниях: {content}','только явное отрицание записанного факта; не окончательный вердикт','Нужно сверить противоположные утверждения.','Незнакомое заведомо ложно.','99-dialog-argument; Ивин, Логика, раздел Противоречие; авторская формулировка'),
('clarify','response','Уточни основание и условия этого довода: пока не хватает данных для согласия или возражения.','не выдумывать подтверждение','Нужны условия.','Согласие из вежливости.','99-dialog-argument; Ивин, Логика, раздел Спор; авторская формулировка'),
('predicate.type','predicate','{subject}: тип — {object}.','нейтральная подпись без склонения','Самолёт: тип — воздушный.','Самолёт всегда безопасен.','99-dialog-argument; схема rita_fact, predicate=type; авторская формулировка'),
('predicate.place','predicate','{subject}: место работы в справочнике — {object}.','не универсальное утверждение обо всех представителях','Врач: место работы в справочнике — больница.','Все врачи работают только в больнице.','99-dialog-argument; схема rita_fact, predicate=place; авторская формулировка'),
('predicate.category','predicate','{subject}: категория — {object}.','справочная классификация','Яблоко: категория — фрукты.','Любое яблоко съедобно.','99-dialog-argument; схема rita_fact, predicate=category; авторская формулировка');
