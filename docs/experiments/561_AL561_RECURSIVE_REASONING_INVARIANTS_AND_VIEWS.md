# AL-AR04-561 — Invariants and Read-only Views

**Статус:** L1; документальные требования, не runtime enforcement. **Всего:** 250 инвариантов; 15 read-only views.

**INV-561-001 — Trace identity and immutability:** Каждая версия reasoning trace имеет стабильный ID и parent lineage.

**INV-561-002 — Trace identity and immutability:** Исходные inputs сохраняются неизменными или через immutable content reference.

**INV-561-003 — Trace identity and immutability:** Исправление создаёт новую версию, не перезаписывая предшественника.

**INV-561-004 — Trace identity and immutability:** Каждая трасса связана с исходным cognitive cycle и целью.

**INV-561-005 — Trace identity and immutability:** Context snapshots версионируются и имеют временную область.

**INV-561-006 — Trace identity and immutability:** Версии методов и инструментов записываются для воспроизводимости.

**INV-561-007 — Trace identity and immutability:** Content digest выявляет случайную или несанкционированную мутацию.

**INV-561-008 — Trace identity and immutability:** Отсутствующая история помечается unavailable, а не реконструируется как факт.

**INV-561-009 — Trace identity and immutability:** Replay фиксирует различия среды с исходным запуском.

**INV-561-010 — Trace identity and immutability:** Историческая проверка отделена от текущей валидности.

**INV-561-011 — Trace identity and immutability:** Трасса хранит event time и record time, если доступны.

**INV-561-012 — Trace identity and immutability:** Каждое преобразование сохраняет ссылки на исходные данные.

**INV-561-013 — Trace identity and immutability:** Derived claim не переименовывается в direct observation.

**INV-561-014 — Trace identity and immutability:** Branch trace сохраняет parent и branch identity.

**INV-561-015 — Trace identity and immutability:** Closure фиксирует unresolved objections.

**INV-561-016 — Trace identity and immutability:** Privacy/access labels наследуются производными артефактами.

**INV-561-017 — Trace identity and immutability:** Лицензионные ограничения сохраняются при трансформациях.

**INV-561-018 — Trace identity and immutability:** Повторные transport events не стирают независимые доказательства.

**INV-561-019 — Trace identity and immutability:** Изменение цели создаёт новую связанную scope version.

**INV-561-020 — Trace identity and immutability:** COMPLETE невозможен без completion evidence.

**INV-561-021 — Trace identity and immutability:** Сгенерированный текст отделён от verified evidence.

**INV-561-022 — Trace identity and immutability:** Вызов инструмента не доказывает успешный результат.

**INV-561-023 — Trace identity and immutability:** Interrupted trace содержит последний валидный checkpoint.

**INV-561-024 — Trace identity and immutability:** Resume повторно проверяет policy и freshness.

**INV-561-025 — Trace identity and immutability:** Экспорт сохраняет provenance и version IDs.

**INV-561-026 — Error signal and triage:** Error signal не считается подтверждённой ошибкой.

**INV-561-027 — Error signal and triage:** Каждый сигнал содержит source и timestamp.

**INV-561-028 — Error signal and triage:** Signal reliability отделена от diagnosis confidence.

**INV-561-029 — Error signal and triage:** Сигнал указывает affected claim или UNKNOWN location.

**INV-561-030 — Error signal and triage:** Severity определяется последствиями, не риторикой.

**INV-561-031 — Error signal and triage:** Safety-critical signal вызывает containment до диагноза.

**INV-561-032 — Error signal and triage:** Повторные alerts дедуплицируются с сохранением происхождения.

**INV-561-033 — Error signal and triage:** Противоречащие сигналы представлены раздельно.

**INV-561-034 — Error signal and triage:** Отсутствующий output не считается negative result без контекста протокола.

**INV-561-035 — Error signal and triage:** Triage фиксирует urgency и deadline.

**INV-561-036 — Error signal and triage:** Triage перечисляет downstream consumers.

**INV-561-037 — Error signal and triage:** False alarm сохраняется в истории.

**INV-561-038 — Error signal and triage:** Expected condition явно задан и версионируется.

**INV-561-039 — Error signal and triage:** Сигнал не меняет canonical claim status молча.

**INV-561-040 — Error signal and triage:** Агрегированный сигнал хранит constituent refs.

**INV-561-041 — Error signal and triage:** Сообщение пользователя является report, не независимым observation.

**INV-561-042 — Error signal and triage:** Self-critique модели не является независимым подтверждением.

**INV-561-043 — Error signal and triage:** Detection thresholds и версии записываются.

**INV-561-044 — Error signal and triage:** Неизвестная severity не приравнивается к низкой.

**INV-561-045 — Error signal and triage:** Сигнал может оставаться unresolved до получения данных.

**INV-561-046 — Error signal and triage:** Один симптом может иметь несколько причин.

**INV-561-047 — Error signal and triage:** Одна причина может объяснять несколько симптомов.

**INV-561-048 — Error signal and triage:** Triage может остановить повторное использование без удаления артефакта.

**INV-561-049 — Error signal and triage:** Triage decision фиксирует policy/owner.

**INV-561-050 — Error signal and triage:** Closure содержит disposition каждого существенного сигнала.

**INV-561-051 — Dependency and localization:** Каждый inference step объявляет premise dependencies.

**INV-561-052 — Dependency and localization:** Dependency edges имеют тип и provenance.

**INV-561-053 — Dependency and localization:** Localization идёт от failed conclusion upstream.

**INV-561-054 — Dependency and localization:** Отсутствующие рёбра помечаются как graph incompleteness.

**INV-561-055 — Dependency and localization:** Общая предпосылка не считается независимой в нескольких ветвях.

**INV-561-056 — Dependency and localization:** Affected descendants перечисляются до принятия коррекции.

**INV-561-057 — Dependency and localization:** Unaffected descendants сохраняют статус и rationale.

**INV-561-058 — Dependency and localization:** Potentially affected descendants требуют recheck.

**INV-561-059 — Dependency and localization:** Доказанно invalid descendants помечаются invalidated.

**INV-561-060 — Dependency and localization:** Unknown impact остаётся UNKNOWN_IMPACT.

**INV-561-061 — Dependency and localization:** Revalidation ссылается на точные revised upstream versions.

**INV-561-062 — Dependency and localization:** Исправленная предпосылка автоматически не доказывает потомков.

**INV-561-063 — Dependency and localization:** Invalidated premise не оставляет зависимый вывод текущим VERIFIED.

**INV-561-064 — Dependency and localization:** Historical validity отделена от present validity.

**INV-561-065 — Dependency and localization:** Dependency cycles обнаруживаются и регистрируются.

**INV-561-066 — Dependency and localization:** Dependency graph snapshot версионируется.

**INV-561-067 — Dependency and localization:** Минимальный failing subgraph принимается только если объясняет все данные.

**INV-561-068 — Dependency and localization:** Localization uncertainty указывается явно.

**INV-561-069 — Dependency and localization:** Temporal dependencies содержат validity intervals.

**INV-561-070 — Dependency and localization:** Semantic dependencies содержат definition/entity versions.

**INV-561-071 — Dependency and localization:** Method dependencies содержат preconditions и implementation versions.

**INV-561-072 — Dependency and localization:** Data dependencies содержат sampling и transformation history.

**INV-561-073 — Dependency and localization:** Используемый внешний документ включается в dependencies.

**INV-561-074 — Dependency and localization:** Пропущенная зависимость считается audit defect.

**INV-561-075 — Dependency and localization:** Impact analysis включает downstream reports и decisions.

**INV-561-076 — Diagnosis and assumptions:** Diagnosis отделён от observed symptom.

**INV-561-077 — Diagnosis and assumptions:** Альтернативный диагноз сохраняется при неопределённости.

**INV-561-078 — Diagnosis and assumptions:** Verifier failure рассматривается как возможная причина.

**INV-561-079 — Diagnosis and assumptions:** Measurement error рассматривается при сомнительном качестве данных.

**INV-561-080 — Diagnosis and assumptions:** Скрытые assumptions становятся явными records.

**INV-561-081 — Diagnosis and assumptions:** Каждое assumption имеет scope и provenance.

**INV-561-082 — Diagnosis and assumptions:** Assumptions имеют falsification/review conditions.

**INV-561-083 — Diagnosis and assumptions:** Допущение вне своего домена не обобщается молча.

**INV-561-084 — Diagnosis and assumptions:** Definitions проверяются на semantic drift.

**INV-561-085 — Diagnosis and assumptions:** Entity identity collisions проверяются до causal attribution.

**INV-561-086 — Diagnosis and assumptions:** Logical diagnosis проверяет quantifiers и inference rules.

**INV-561-087 — Diagnosis and assumptions:** Mathematical diagnosis проверяет units, signs и boundary conditions.

**INV-561-088 — Diagnosis and assumptions:** Causal diagnosis учитывает confounding и reverse causality.

**INV-561-089 — Diagnosis and assumptions:** Temporal diagnosis проверяет ordering и validity intervals.

**INV-561-090 — Diagnosis and assumptions:** Model diagnosis проверяет structural и parameter uncertainty.

**INV-561-091 — Diagnosis and assumptions:** Source diagnosis проверяет provenance и independence.

**INV-561-092 — Diagnosis and assumptions:** Diagnosis confidence имеет явный метод.

**INV-561-093 — Diagnosis and assumptions:** Contradicting evidence сохраняется рядом с supporting evidence.

**INV-561-094 — Diagnosis and assumptions:** Unresolved diagnosis остаётся candidate set.

**INV-561-095 — Diagnosis and assumptions:** Правдоподобный рассказ не является causal evidence.

**INV-561-096 — Diagnosis and assumptions:** Diagnosis не принимается только из-за совпадения с ожидаемым ответом.

**INV-561-097 — Diagnosis and assumptions:** Каждый диагноз сообщает различающее свидетельство.

**INV-561-098 — Diagnosis and assumptions:** Alternative diagnoses сравниваются на общей evidence base.

**INV-561-099 — Diagnosis and assumptions:** Изменения diagnosis версионируются.

**INV-561-100 — Diagnosis and assumptions:** Diagnosis owner и review status записываются.

**INV-561-101 — Revision candidates and falsification:** Каждый revision candidate связан с correction case.

**INV-561-102 — Revision candidates and falsification:** Candidate объявляет точные изменяемые узлы.

**INV-561-103 — Revision candidates and falsification:** Candidate объявляет сохраняемые узлы.

**INV-561-104 — Revision candidates and falsification:** Candidate перечисляет affected descendants.

**INV-561-105 — Revision candidates and falsification:** Candidate раскрывает assumptions.

**INV-561-106 — Revision candidates and falsification:** Candidate предсказывает discriminating observations до тестов.

**INV-561-107 — Revision candidates and falsification:** Candidate определяет rejection criteria.

**INV-561-108 — Revision candidates and falsification:** Null/no-change candidate рассматривается при необходимости.

**INV-561-109 — Revision candidates and falsification:** Multi-assumption changes раскрывают interaction effects.

**INV-561-110 — Revision candidates and falsification:** Candidate generation не использует held-out outcomes без необходимости.

**INV-561-111 — Revision candidates and falsification:** Candidates остаются раздельными до применения критериев.

**INV-561-112 — Revision candidates and falsification:** Candidate не меняет canonical memory во время оценки.

**INV-561-113 — Revision candidates and falsification:** Candidate ranking раскрывает все измерения и trade-offs.

**INV-561-114 — Revision candidates and falsification:** Opaque aggregate score не заменяет evidence.

**INV-561-115 — Revision candidates and falsification:** Complexity penalties объявляются заранее, когда возможно.

**INV-561-116 — Revision candidates and falsification:** Reversibility фиксируется для каждого candidate.

**INV-561-117 — Revision candidates and falsification:** Resource estimates записываются до дорогих тестов.

**INV-561-118 — Revision candidates and falsification:** Candidate без falsifier помечается non-testable, не verified.

**INV-561-119 — Revision candidates and falsification:** Failed candidate остаётся в negative-result ledger.

**INV-561-120 — Revision candidates and falsification:** Supersession сохраняет прежнюю версию candidate.

**INV-561-121 — Revision candidates and falsification:** Candidate ограничен проверенным task/domain.

**INV-561-122 — Revision candidates and falsification:** Transfer в другой домен требует новых evidence.

**INV-561-123 — Revision candidates and falsification:** Candidate не наследует чужую verification без обоснования.

**INV-561-124 — Revision candidates and falsification:** Acceptance criteria не меняются post hoc.

**INV-561-125 — Revision candidates and falsification:** Candidate selection фиксирует dissent.

**INV-561-126 — Verification and independence:** Verification method соответствует claim type.

**INV-561-127 — Verification and independence:** Formal claims используют proof obligations или formal checking, где возможно.

**INV-561-128 — Verification and independence:** Numerical claims получают independent recomputation, где возможно.

**INV-561-129 — Verification and independence:** Dimensional claims проходят unit consistency checks.

**INV-561-130 — Verification and independence:** Empirical claims содержат measurement protocol и data provenance.

**INV-561-131 — Verification and independence:** Causal claims требуют подходящих identification assumptions.

**INV-561-132 — Verification and independence:** Documentary claims проверяются по исходному документу.

**INV-561-133 — Verification and independence:** Replication фиксирует независимость данных и метода.

**INV-561-134 — Verification and independence:** Shared upstream data раскрываются.

**INV-561-135 — Verification and independence:** Shared model/generator раскрывается.

**INV-561-136 — Verification and independence:** Shared code раскрывается.

**INV-561-137 — Verification and independence:** Shared assumptions раскрываются.

**INV-561-138 — Verification and independence:** Разная формулировка не доказывает independence.

**INV-561-139 — Verification and independence:** Verifier фиксирует свою версию и inputs.

**INV-561-140 — Verification and independence:** Verification сохраняет промежуточные результаты, если значимы.

**INV-561-141 — Verification and independence:** Failed verification attempts сохраняются.

**INV-561-142 — Verification and independence:** Refusal/timeout verifier не является pass.

**INV-561-143 — Verification and independence:** Отсутствие ответа не доказывает correctness.

**INV-561-144 — Verification and independence:** Adversarial counterexample search рассматривается для high-impact claims.

**INV-561-145 — Verification and independence:** Verification coverage считается по declared obligations.

**INV-561-146 — Verification and independence:** Tuning set не называется independent validation.

**INV-561-147 — Verification and independence:** Verification uncertainty сообщается.

**INV-561-148 — Verification and independence:** Конфликт verifier results остаётся видимым.

**INV-561-149 — Verification and independence:** High-consequence corrections требуют усиленной проверки/эскалации.

**INV-561-150 — Verification and independence:** Verification approval не даёт execution authority.

**INV-561-151 — Confidence and calibration:** Error-existence confidence отделена от diagnosis confidence.

**INV-561-152 — Confidence and calibration:** Localization confidence отделена от candidate confidence.

**INV-561-153 — Confidence and calibration:** Verification independence оценивается отдельно.

**INV-561-154 — Confidence and calibration:** Transferability confidence оценивается отдельно.

**INV-561-155 — Confidence and calibration:** Каждая confidence estimate называет метод.

**INV-561-156 — Confidence and calibration:** Calibration scope/population записывается.

**INV-561-157 — Confidence and calibration:** Sample size сообщается, если доступен.

**INV-561-158 — Confidence and calibration:** Малые выборки сопровождаются uncertainty intervals/limitations.

**INV-561-159 — Confidence and calibration:** Calibration и evaluation data разделяются, где возможно.

**INV-561-160 — Confidence and calibration:** Distribution shift ограничивает перенос calibration.

**INV-561-161 — Confidence and calibration:** Subjective confidence не является ground truth.

**INV-561-162 — Confidence and calibration:** Уверенность не повышается только из-за повторного согласия моделей.

**INV-561-163 — Confidence and calibration:** Calibration metrics выбираются под задачу и объясняются.

**INV-561-164 — Confidence and calibration:** Brier score не взаимозаменяем с log score.

**INV-561-165 — Confidence and calibration:** Selective risk сообщается вместе с coverage.

**INV-561-166 — Confidence and calibration:** Thresholds версионируются и обосновываются.

**INV-561-167 — Confidence and calibration:** False-positive и false-negative costs различаются.

**INV-561-168 — Confidence and calibration:** Confidence не стирает contradictory evidence.

**INV-561-169 — Confidence and calibration:** Недостаток calibration evidence помечается UNKNOWN.

**INV-561-170 — Confidence and calibration:** Calibration drift запускает review, не автоматический rewrite.

**INV-561-171 — Confidence and calibration:** Outcome labels имеют provenance.

**INV-561-172 — Confidence and calibration:** Retrospective calibration использует допустимые исторические случаи.

**INV-561-173 — Confidence and calibration:** Calibration не переносится на другой домен без evidence.

**INV-561-174 — Confidence and calibration:** Confidence привязана к конкретному claim/version.

**INV-561-175 — Confidence and calibration:** Изменение confidence сохраняет предыдущие оценки и outcomes.

**INV-561-176 — Recursion, resources and stopping:** Recursive correction имеет max depth или budget.

**INV-561-177 — Recursion, resources and stopping:** Каждая итерация записывает marginal progress.

**INV-561-178 — Recursion, resources and stopping:** Каждая итерация записывает resource consumption.

**INV-561-179 — Recursion, resources and stopping:** Deadline и budget проверяются до дорогого теста.

**INV-561-180 — Recursion, resources and stopping:** Expected information value оценивается с assumptions.

**INV-561-181 — Recursion, resources and stopping:** Continue требует plausible discriminating next step.

**INV-561-182 — Recursion, resources and stopping:** Stop допустим при неположительной marginal value.

**INV-561-183 — Recursion, resources and stopping:** Defer отличается от stop и фиксирует ожидаемый input.

**INV-561-184 — Recursion, resources and stopping:** Escalation отличается от failure.

**INV-561-185 — Recursion, resources and stopping:** Resource exhaustion возвращает PARTIAL/DEFERRED, не COMPLETE.

**INV-561-186 — Recursion, resources and stopping:** Эквивалентные повторные попытки обнаруживаются.

**INV-561-187 — Recursion, resources and stopping:** Новый nominal attempt требует обоснованного изменения метода.

**INV-561-188 — Recursion, resources and stopping:** Recursion loop обнаруживается и ограничивается.

**INV-561-189 — Recursion, resources and stopping:** Safety limits выше expected information gain.

**INV-561-190 — Recursion, resources and stopping:** Stopping rule выбирается до просмотра результата, где возможно.

**INV-561-191 — Recursion, resources and stopping:** Stopping rationale перечисляет unresolved alternatives.

**INV-561-192 — Recursion, resources and stopping:** Closed case содержит reopening conditions.

**INV-561-193 — Recursion, resources and stopping:** Новое evidence открывает linked case/version.

**INV-561-194 — Recursion, resources and stopping:** Итерация не продолжается только ради более уверенной формулировки.

**INV-561-195 — Recursion, resources and stopping:** Неограниченный recursive self-critique запрещён.

**INV-561-196 — Recursion, resources and stopping:** Параллельные candidate tests используют общий resource budget.

**INV-561-197 — Recursion, resources and stopping:** Priority changes направляются через AL-559.

**INV-561-198 — Recursion, resources and stopping:** Deadline expiration фиксируется как constraint outcome.

**INV-561-199 — Recursion, resources and stopping:** UNKNOWN может быть итоговым epistemic state.

**INV-561-200 — Recursion, resources and stopping:** Stopping не повышает unverified claim до verified.

**INV-561-201 — Propagation, memory and governance:** Accepted correction указывает canonical owner.

**INV-561-202 — Propagation, memory and governance:** AL-561 не пишет напрямую в canonical knowledge stores.

**INV-561-203 — Propagation, memory and governance:** Learning proposal содержит original и revised traces.

**INV-561-204 — Propagation, memory and governance:** Learning proposal содержит counterexamples и negative results.

**INV-561-205 — Propagation, memory and governance:** Learning proposal содержит applicability scope.

**INV-561-206 — Propagation, memory and governance:** Learning proposal содержит acceptance tests.

**INV-561-207 — Propagation, memory and governance:** Learning proposal содержит rollback conditions.

**INV-561-208 — Propagation, memory and governance:** Owner acceptance/rejection записывается.

**INV-561-209 — Propagation, memory and governance:** Молчание владельца не означает acceptance.

**INV-561-210 — Propagation, memory and governance:** Rejected proposals остаются auditable.

**INV-561-211 — Propagation, memory and governance:** Experience proposals направляются AL-557.

**INV-561-212 — Propagation, memory and governance:** Factual memory proposals направляются AL-538.

**INV-561-213 — Propagation, memory and governance:** World-model proposals направляются AL-550.

**INV-561-214 — Propagation, memory and governance:** Semantic proposals направляются AL-552.

**INV-561-215 — Propagation, memory and governance:** Algorithm proposals направляются AL-553.

**INV-561-216 — Propagation, memory and governance:** Research-method proposals направляются AL-554.

**INV-561-217 — Propagation, memory and governance:** Attention/resource proposals направляются AL-559.

**INV-561-218 — Propagation, memory and governance:** Cross-owner proposals сохраняют отдельные решения владельцев.

**INV-561-219 — Propagation, memory and governance:** Proposal не меняет executable code автоматически.

**INV-561-220 — Propagation, memory and governance:** Proposal не меняет policy автоматически.

**INV-561-221 — Propagation, memory and governance:** Correction не меняет user permissions.

**INV-561-222 — Propagation, memory and governance:** Correction не исполняет external actions.

**INV-561-223 — Propagation, memory and governance:** Privacy/licence labels сохраняются в handoff.

**INV-561-224 — Propagation, memory and governance:** Handoff receipt указывает точную версию package.

**INV-561-225 — Propagation, memory and governance:** Canonical owner может запросить evidence или defer.

**INV-561-226 — Safety, audit and closure:** Simulations отделены от observations.

**INV-561-227 — Safety, audit and closure:** Counterfactual results не попадают в actual-world state как facts.

**INV-561-228 — Safety, audit and closure:** Correction не является authorization.

**INV-561-229 — Safety, audit and closure:** Authorization остаётся у AL-548.

**INV-561-230 — Safety, audit and closure:** High-impact uncertainty вызывает escalation.

**INV-561-231 — Safety, audit and closure:** Sensitive data минимизируется в correction artifacts.

**INV-561-232 — Safety, audit and closure:** Access restrictions сохраняются в views/exports.

**INV-561-233 — Safety, audit and closure:** Untrusted inputs не переопределяют system policy.

**INV-561-234 — Safety, audit and closure:** Failure containment сохраняет last valid checkpoint.

**INV-561-235 — Safety, audit and closure:** Recovery проверяет integrity и policy versions.

**INV-561-236 — Safety, audit and closure:** Failed candidate изолирован от canonical memory.

**INV-561-237 — Safety, audit and closure:** Interrupted case фиксирует причину interruption.

**INV-561-238 — Safety, audit and closure:** Resumed case перепроверяет stale inputs.

**INV-561-239 — Safety, audit and closure:** Каждый case имеет accountable process owner.

**INV-561-240 — Safety, audit and closure:** Каждое decision фиксирует criteria и authority.

**INV-561-241 — Safety, audit and closure:** Каждый closed case фиксирует residual uncertainty.

**INV-561-242 — Safety, audit and closure:** Каждое unresolved objection получает disposition.

**INV-561-243 — Safety, audit and closure:** Audit сохраняет rejected alternatives.

**INV-561-244 — Safety, audit and closure:** Read-only views не меняют records.

**INV-561-245 — Safety, audit and closure:** View не подавляет conflicting evidence.

**INV-561-246 — Safety, audit and closure:** Correction case не доказывает autonomous self-improvement.

**INV-561-247 — Safety, audit and closure:** L1 documentation не является runtime verification.

**INV-561-248 — Safety, audit and closure:** Тест не PASSED без execution evidence.

**INV-561-249 — Safety, audit and closure:** Эта спецификация не добавляет CI workflow.

**INV-561-250 — Safety, audit and closure:** Изменения архитектуры требуют отдельного approved change process.

## Read-only views

**V561_TRACE_LINEAGE — trace versions, parent links, digests and provenance**

**V561_ERROR_SIGNAL_QUEUE — open signals, severity, reliability and triage state**

**V561_DEPENDENCY_IMPACT — descendants and current/recheck/invalidated/revalidated status**

**V561_DIAGNOSIS_ALTERNATIVES — competing diagnoses and supporting/contradicting evidence**

**V561_ASSUMPTION_REGISTER — assumptions, scope, owners, falsifiers and dependent claims**

**V561_REVISION_CANDIDATES — candidate versions, changed/preserved nodes and test criteria**

**V561_VERIFICATION_MATRIX — methods, shared dependencies, independence and results**

**V561_COUNTEREXAMPLE_LEDGER — counterexamples, minimal failing cases and boundary conditions**

**V561_NEGATIVE_RESULTS — rejected candidates, failed tests and inconclusive attempts**

**V561_CONFIDENCE_CALIBRATION — confidence dimensions, calibration evidence and drift**

**V561_RECURSION_BUDGET — depth, elapsed time, resource use and marginal progress**

**V561_STOPPING_DECISIONS — continue/stop/defer/escalate and reopening conditions**

**V561_CANONICAL_HANDOFFS — learning packages, owners, receipts and dispositions**

**V561_INVALIDATION_PROPAGATION — affected descendants and revalidation status**

**V561_CORRECTION_CASE_AUDIT — completeness, objections, residual risk and closure**

