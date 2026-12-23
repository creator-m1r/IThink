# AL-AR04-484 — Нейробиология внимания к ошибкам и распределения когнитивных ресурсов

**Версия:** 1.0. **Статус:** documentary L1 evidence supplement.  
**Правило проекта:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение и границы
AL-484 описывает, как единый цифровой мозг удерживает действующую цель при конкурирующих требованиях, распознаёт событие, заслуживающее переключения, распределяет ограниченные ресурсы внимания, приостанавливает задачу, сохраняет контекст и безопасно возвращается к ней. Спецификация посвящена взаимодействию ошибок, целей и ограничений ресурсов; она не создаёт самостоятельный диспетчер задач.

Внимание к ошибке — не бинарный флаг. Ошибка может быть заметной, но неважной; малозаметной, но опасной; срочной, но обратимой; неопределённой, но требующей остановки. Следовательно, salience, goal relevance, urgency, severity, uncertainty, irreversibility, propagation risk и switching cost должны сохраняться как разные основания.

## 2. Канонические владельцы
- **AL-246 / AL-439:** существующая архитектура внимания, salience, selection history и allocation.
- **AL-440:** рабочая память, активный контекст, удержание и связывание элементов.
- **AL-441:** исполнительный контроль, удержание целей, task coordination, monitoring.
- **AL-483:** классификация ошибок, диагностика, feedback и post-correction verification.
- **AL-438 / AL-468:** обнаружение аномалий, curiosity и information seeking.
- **AL-466:** goal-directed planning and prospective anticipation.
- **AL-247 / AL-095/100:** internal prediction, counterfactual reasoning and causal model revision.
- **AL-423:** единственная World Model.
- **AL-417:** внешняя action authorization; **AL-028/420:** execution and orchestration.
- **AL-434:** hardware/resource budgets and homeostatic throttling.
- **AL-182/183:** provenance; **AL-074/023/177/178/245:** memory and consolidation.
- Остальные владельцы AL-214, AL-435/470, AL-436/437, AL-471/472 и AL-474–482 сохраняют свои области ответственности.

**Запрещено:** создавать второй attention system, executive controller, scheduler, priority ledger, working memory, goal manager, interruption manager, error engine или World Model. AL-484 — документальная надстройка согласования существующих владельцев, а не новый runtime-owner.

## 3. Научные основания и ограничения
1. Мета-анализ нейровизуализационных исследований показывает, что обработка ошибочных и успешных ответов частично опирается на общие сети контроля значимости, но также имеет различимые error-specific и success-related паттерны. Это аргумент против отождествления «заметности события» с его приоритетом. [Cieslik et al., 2024](https://doi.org/10.1016/j.neubiorev.2023.105468).
2. Обзор когнитивного контроля различает устойчивое удержание task focus и готовность к переключению; стабильность и гибкость нужны одновременно. [Egner, 2023](https://doi.org/10.1038/s44159-023-00234-4).
3. Обзор attentional capture рассматривает взаимодействие top-down, bottom-up и selection-history влияний. Салентное событие может захватить внимание вопреки текущей цели. [Theeuwes, 2025](https://doi.org/10.1146/annurev-psych-011624-025340).
4. EEG/ERP-обзоры описывают не один универсальный «сигнал ошибки», а связанные процессы мониторинга и преобразования feedback в адаптацию. Нейрофизиологические корреляты не являются готовыми программными командами. [2024 review](https://doi.org/10.1111/psyp.14553).
5. Систематический обзор наблюдения чужих ошибок показывает неоднородность механизмов социального мониторинга; внимание, моторное сопоставление и релевантность чужой цели могут вносить различный вклад. [Musco et al., 2023](https://doi.org/10.1016/j.neubiorev.2023.105077).
6. Обзор error monitoring у людей и приматов подчёркивает нейрофизиологическую основу performance monitoring, но различия анатомии и экспериментальных условий ограничивают прямой перенос выводов между видами. [Nature Reviews Neuroscience, 2022](https://doi.org/10.1038/s41583-022-00670-w).
7. Исследования адаптивного контроля рабочей памяти связывают конфликт и регулирование top-down контроля, однако конкретная нейронная реализация зависит от парадигмы. [Psychophysiology, 2024](https://doi.org/10.1111/psyp.14457).
8. Модель памяти целей объясняет возобновление задач через активацию целей, ассоциативное праймирование и cue-dependent retrieval; это не доказывает существование отдельного программного goal stack. [Altmann & Trafton, 2002](https://doi.org/10.1207/s15516709cog2601_2).
9. Обзор task switching показывает устойчивые switch costs: после переключения ответы могут становиться медленнее и менее точными; подготовка уменьшает, но не устраняет стоимость переключения. [Monsell, 2003](https://doi.org/10.1016/S1364-6613(03)00028-7).
10. Эксперименты по прерыванию показывают, что намерение вернуться к прерванной задаче требует prospective-memory процессов; прерывание может ухудшить кодирование намерения и использование подсказки для возобновления. [Dodhia & Dismukes, 2008/2009](https://doi.org/10.1002/acp.1441).
11. Задержка и когнитивная нагрузка прерывания влияют на время возобновления целей; контекст после паузы нельзя считать неизменным. [Monk et al., 2008](https://doi.org/10.1037/a0014402).
12. Теория множественных ресурсов описывает интерференцию задач через стадии обработки, модальности, коды и каналы; это полезная модель ограничений, а не универсальная формула многозадачности. [Wickens, 2002](https://doi.org/10.1080/14639220210123806).
13. Обзор системы внимания мозга различает сети alerting, orienting и executive control, что предостерегает от сведения внимания к одному нейронному центру. [Petersen & Posner, 2012](https://doi.org/10.1146/annurev-neuro-062111-150525).
14. Модель conflict monitoring связывает обнаружение конкурирующих тенденций с последующей адаптацией контроля; модель не должна переноситься как буквальная карта программных модулей. [Botvinick et al., 2001](https://doi.org/10.1037/0033-295X.108.3.624).
15. Проспективная память позволяет удерживать намерение выполнить действие позднее, когда появляется подходящий контекст; она особенно важна при чередовании текущей и отложенной деятельности. [Smith, 2017](https://doi.org/10.1016/bs.plm.2016.11.003).
16. Систематический обзор показывает, что высокая когнитивная нагрузка текущей задачи может снижать вероятность своевременного выполнения отложенного намерения. [Prospective-memory systematic review](https://pmc.ncbi.nlm.nih.gov/articles/PMC7594016/).

## 4. Модель приоритизации без универсального score
Для каждой конкурирующей задачи или ошибки сохраняются отдельные признаки:
- связь с действующей целью и её критическими ограничениями;
- возможный ущерб, вероятность, обратимость и радиус распространения;
- временное окно и стоимость задержки;
- качество источника и неопределённость оценки;
- цена переключения, цена прерывания и цена восстановления контекста;
- наличие безопасной возможности отложить проверку;
- владелец, условия эскалации и требуемая внешняя авторизация.

Допускается вычисление контекстного ранжирования, но итоговый scalar не должен скрывать исходные факторы, несопоставимость величин или неизвестные данные. Никакой фиксированный набор весов не объявляется универсальным. Критические safety constraints требуют stop/review, а не просто большого score.

## 5. Сорок алгоритмов
### AL484.01 — Preserve active goal

Назначение: Preserve active goal. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.02 — Register competing demands

Назначение: Register competing demands. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.03 — Detect goal-relevant error

Назначение: Detect goal-relevant error. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.04 — Estimate task relevance

Назначение: Estimate task relevance. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.05 — Estimate consequence severity

Назначение: Estimate consequence severity. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.06 — Estimate irreversibility

Назначение: Estimate irreversibility. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.07 — Estimate time sensitivity

Назначение: Estimate time sensitivity. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.08 — Estimate propagation risk

Назначение: Estimate propagation risk. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.09 — Estimate uncertainty

Назначение: Estimate uncertainty. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.10 — Estimate evidence quality

Назначение: Estimate evidence quality. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.11 — Separate salience from priority

Назначение: Separate salience from priority. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.12 — Separate urgency from importance

Назначение: Separate urgency from importance. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.13 — Compare competing errors

Назначение: Compare competing errors. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.14 — Detect priority inversion

Назначение: Detect priority inversion. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.15 — Protect critical task focus

Назначение: Protect critical task focus. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.16 — Evaluate interruption threshold

Назначение: Evaluate interruption threshold. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.17 — Evaluate safe deferral

Назначение: Evaluate safe deferral. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.18 — Select review order

Назначение: Select review order. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.19 — Allocate bounded attention

Назначение: Allocate bounded attention. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.20 — Allocate verification effort

Назначение: Allocate verification effort. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.21 — Maintain task-set context

Назначение: Maintain task-set context. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.22 — Record interruption context

Назначение: Record interruption context. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.23 — Capture current cognitive state

Назначение: Capture current cognitive state. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.24 — Suspend task safely

Назначение: Suspend task safely. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.25 — Resume interrupted task

Назначение: Resume interrupted task. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.26 — Reconstruct pending subgoal

Назначение: Reconstruct pending subgoal. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.27 — Verify context before resumption

Назначение: Verify context before resumption. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.28 — Detect attentional capture

Назначение: Detect attentional capture. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.29 — Suppress irrelevant distraction

Назначение: Suppress irrelevant distraction. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.30 — Permit justified task switching

Назначение: Permit justified task switching. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.31 — Detect switching cost

Назначение: Detect switching cost. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.32 — Limit repeated switching

Назначение: Limit repeated switching. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.33 — Coordinate working-memory load

Назначение: Coordinate working-memory load. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.34 — Escalate unresolved conflict

Назначение: Escalate unresolved conflict. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.35 — Reassess after new evidence

Назначение: Reassess after new evidence. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.36 — Reassess after context change

Назначение: Reassess after context change. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.37 — Monitor resource exhaustion

Назначение: Monitor resource exhaustion. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.38 — Preserve deferred-work obligations

Назначение: Preserve deferred-work obligations. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.39 — Explain allocation decision

Назначение: Explain allocation decision. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

### AL484.40 — Return control to canonical owners

Назначение: Return control to canonical owners. Алгоритм получает только данные, доступные от действующих владельцев; сохраняет основания, uncertainty, контекст, временную метку и provenance; возвращает решение соответствующему каноническому владельцу. Не исполняет внешние действия и не изменяет World Model самостоятельно.

## 6. Цикл удержания цели и переключения
1. Получить активную цель, подцели, ограничения и текущий task-set от AL-441/440/466.
2. Получить события, ошибки и provenance от AL-483, AL-438, AL-468 и других владельцев.
3. Разложить salience, relevance, urgency, severity, uncertainty, irreversibility и propagation risk на отдельные факторы.
4. Оценить стоимость продолжения текущей задачи, переключения, прерывания и безопасной отсрочки.
5. Если переключение не оправдано — удержать task focus, зафиксировать отложенный элемент и условие повторной оценки.
6. Если переключение оправдано — запросить у AL-441 координацию и у AL-440 фиксацию состояния; не выполнять действие самостоятельно.
7. Перед возобновлением проверить свежесть контекста, актуальность цели и незавершённые зависимости.
8. Если цель стала неактуальной — не возобновлять её механически; вернуть решение владельцу цели/планирования.
9. Если затронуто внешнее действие — AL-417 остаётся обязательной точкой разрешения.
10. После завершения проверки вернуть внимание исходной задаче либо обновлённому плану, сохранив provenance и причины переключения.

## 7. Сто тринадцать инвариантов
1. Active goal has an explicit identity and provenance.
2. Goal priority is not inferred solely from recency.
3. Goal relevance is assessed against the active task context.
4. A detected error is not automatically the highest-priority demand.
5. Salience and task relevance remain separate dimensions.
6. Urgency and importance remain separate dimensions.
7. Severity and probability are not collapsed without preserving inputs.
8. Irreversibility is represented explicitly.
9. Time sensitivity requires an evidence-based deadline or window.
10. Propagation risk is distinguished from immediate local impact.
11. Uncertainty is not treated as low severity.
12. Evidence quality influences confidence, not the existence of an error.
13. Missing evidence is not silently interpreted as absence of risk.
14. Competing demands are compared on a common declared basis.
15. Incomparable dimensions remain visible rather than hidden in one score.
16. Priority scores retain component values and provenance.
17. Priority is revisable when context changes.
18. Priority inversion is detectable.
19. Critical safety conditions override ordinary productivity preferences.
20. Action authorization remains exclusively with AL-417.
21. Attention capture does not establish importance.
22. Bottom-up salience does not automatically override top-down goals.
23. Top-down focus does not suppress credible emergency signals.
24. Selection history can bias current priority and must be inspectable.
25. Repeated exposure does not by itself increase objective importance.
26. Novelty does not automatically mean danger.
27. Familiarity does not guarantee safety.
28. Observed errors in others are assessed for relevance to the current goal.
29. Socially observed errors are not assumed equivalent to self-generated errors.
30. The system records whether a demand is self-, tool-, environment- or other-originated.
31. Task focus is protected while switching remains possible.
32. Switching requires an explicit trigger and reason.
33. Switching cost is included in allocation decisions.
34. Repeated rapid switching is detected as a potential control failure.
35. A switch does not erase the suspended task state.
36. Suspension preserves the active goal, subgoal, assumptions and pending evidence.
37. Resumption verifies context freshness before continuation.
38. Resumption does not assume the environment remained unchanged.
39. A stale instruction is not resumed blindly.
40. Interruption recovery restores the correct point, not merely the last textual position.
41. Working-memory capacity is finite and load is represented.
42. The active context does not silently grow without bound.
43. Critical constraints remain accessible during interruption.
44. Deferred items retain owner, reason, urgency and review condition.
45. Deferral is not equivalent to resolution.
46. Every deferred critical item has a revisit condition.
47. Expired deferrals trigger reassessment.
48. Resource exhaustion is detected before silent quality collapse.
49. Allocation can reduce optional work when resources are constrained.
50. No task receives infinite attention by default.
51. Attention allocation and executive control remain owned by AL-246/439/441.
52. Working-memory state remains owned by AL-440.
53. Error classification and correction remain owned by AL-483.
54. Prediction-error processing remains owned by AL-247 and AL-095/100.
55. Curiosity and information seeking remain owned by AL-468.
56. Anomaly detection remains with AL-438 and its existing owners.
57. Goal-directed planning remains with AL-466 and existing planning owners.
58. Learning trajectories remain owned by AL-214.
59. Memory retrieval and consolidation remain owned by AL-074/023/177/178/245.
60. The World Model remains uniquely owned by AL-423.
61. Semantic integration remains owned by AL-436.
62. Abstraction remains owned by AL-437.
63. Confidence and metacognition remain owned by AL-435/470.
64. Agency and action authorship remain owned by AL-471.
65. Sensorimotor representation remains owned by AL-472.
66. Temporal event representation remains owned by AL-474/449.
67. Associative retrieval remains owned by AL-475.
68. Insight and restructuring remain owned by AL-476.
69. Scientific reasoning remains owned by AL-477.
70. Experimental reasoning remains owned by AL-478.
71. Evidence accumulation and belief revision remain owned by AL-479.
72. Scientific memory integration remains owned by AL-480.
73. Continual learning remains owned by AL-481.
74. Procedural skill learning remains owned by AL-482.
75. No second attention system is introduced.
76. No second executive controller is introduced.
77. No second task scheduler or priority ledger is introduced.
78. No second working-memory store is introduced.
79. No new goal manager is introduced.
80. No new interruption manager is introduced.
81. Priority decisions are explainable from their input factors.
82. Allocation records retain timestamps and context.
83. Allocation decisions can be audited after the fact.
84. The system distinguishes a proposed switch from an authorized real-world action.
85. Tools do not silently acquire authority through attention selection.
86. A human instruction is not assumed to be safe merely because it is salient.
87. External feedback is weighted by provenance and reliability.
88. Independent sources are not assumed independent without checking.
89. Conflicting demands remain represented until adjudicated.
90. A high-confidence estimate can still be wrong.
91. One successful prioritization does not establish general validity.
92. No universal fixed priority formula is presumed.
93. Weights are context-dependent and evidence-backed.
94. The same priority score can have different consequences in different contexts.
95. The cost of delay is considered alongside cost of interruption.
96. The cost of missing a critical error is represented explicitly.
97. The cost of unnecessary switching is represented explicitly.
98. Attention is allocated to verification as well as action.
99. A proposed correction is not executed by the attention allocator.
100. The allocator cannot bypass AL-417 or AL-028/420.
101. Unresolved high-impact conflict triggers escalation.
102. Uncertain safety-critical state triggers a stop or review path.
103. The active goal is restored after an interruption when still valid.
104. If the goal is obsolete, it is not resumed merely to preserve continuity.
105. A context change triggers priority recalculation.
106. A new emergency can preempt a lower-priority task.
107. Preemption preserves enough state for safe resumption.
108. Repeated interruptions are analyzed as a pattern, not isolated events.
109. Resource budgets include cognitive, temporal and computational constraints.
110. Hardware throttling remains under AL-434.
111. Neural correlates are not treated as direct software instructions.
112. Structural validation is not scientific validation.
113. No CI or GitHub Actions run is required or permitted by this task.

## 8. Десять read-only evidence views
### EV484-V01 — Active goal and task-set snapshot

Read-only; отображение не меняет приоритеты, цели, память, разрешения или execution state.

### EV484-V02 — Competing demand register

Read-only; отображение не меняет приоритеты, цели, память, разрешения или execution state.

### EV484-V03 — Priority factor breakdown

Read-only; отображение не меняет приоритеты, цели, память, разрешения или execution state.

### EV484-V04 — Salience versus goal relevance

Read-only; отображение не меняет приоритеты, цели, память, разрешения или execution state.

### EV484-V05 — Switching and interruption history

Read-only; отображение не меняет приоритеты, цели, память, разрешения или execution state.

### EV484-V06 — Deferred-work register

Read-only; отображение не меняет приоритеты, цели, память, разрешения или execution state.

### EV484-V07 — Working-memory load view

Read-only; отображение не меняет приоритеты, цели, память, разрешения или execution state.

### EV484-V08 — Attention allocation audit

Read-only; отображение не меняет приоритеты, цели, память, разрешения или execution state.

### EV484-V09 — Escalation and safety view

Read-only; отображение не меняет приоритеты, цели, память, разрешения или execution state.

### EV484-V10 — Canonical owner boundary map

Read-only; отображение не меняет приоритеты, цели, память, разрешения или execution state.

## 9. EXP-397 и критерии L1
- 40 уникальных алгоритмов AL484.01–AL484.40.
- 113 инвариантов.
- 10 read-only evidence views EV484-V01–V10.
- EXP-397: 96 уникальных сценариев T397-001–T397-096, ровно 8 групп × 12, все NOT_STARTED.
- Research 72: 16 библиографических записей и 3 синтезирующие записи.
- Все сценарии документальные; их наличие не означает выполнение.
- Нет runtime, SQL, hardware/robot execution, clinical procedures, human/animal experiments, neural recordings/stimulation, CI или GitHub Actions.
- Структурная проверка не доказывает нейробиологическую точность, эффективность алгоритмов или готовность к production.
