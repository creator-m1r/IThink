# EXP-234 — проверка AL-AR04-323: Distributed Local Cognition & Cross-Scale Coordination

**Статус:** NOT_STARTED.  
**Тип:** проект независимой проверки архитектурных контрактов.  
**Связанный документ:** AL-AR04-323.  
**Реализация:** NOT_IMPLEMENTED.  
**Fixtures:** NOT_STARTED.  
**Тесты:** NOT_RUN.  
**Benchmark:** NOT_RUN.  
**CI/GitHub Actions:** NOT_INVOKED.

## 1. Цель и гипотезы

Проверить, может ли ограниченная локальная обработка сохранять корректность, происхождение и контекст, снижая избыточную передачу данных и не создавая локальных «карманов истины».

H234-01: локальная обработка уменьшает размер передаваемого контекста без потери критических признаков.
H234-02: явные scope contracts снижают scope leakage и смешение несовместимых данных.
H234-03: выборочное распространение локальных результатов улучшает стоимость/качество по сравнению с полной передачей.
H234-04: сохранение нескольких ориентиров и каналов снижает деградацию при отказе одного источника.
H234-05: cross-scale mapping с semantic preservation report обнаруживает потери, которые незаметны при простом суммировании результатов.
H234-06: векторная навигация полезна в некоторых метрических пространствах, но уступает графовой/символьной в неметрических отношениях.
H234-07: local/central/hybrid выбор должен опираться на фактические измерения, а не на биологическую аналогию.

Ни одна гипотеза не считается подтверждённой до выполнения заранее определённых тестов на фиксированных данных и независимой проверки.

## 2. Общие правила

- Последовательная reference implementation служит baseline.
- Входные данные, source digest, schema, procedure version и environment manifest фиксируются до запуска.
- Разделить development, validation и holdout.
- Не использовать holdout для настройки scope boundaries, thresholds или routing policy.
- Сохранять все отрицательные и неоднозначные результаты.
- Все тесты выполняются без внешних side effects.
- Никакая локальная ветвь не пишет в каноническую память.
- Не запускать GitHub Actions/CI автоматически в ходе промежуточной документационной работы.
- Успех одной группы не компенсирует провал другой.

## 3. Сценарии

### A. Scope и изоляция
T234-001: корректная граница SOURCE scope создаётся с точными входными ссылками.
T234-002: scope boundary не разрывает обязательную причинную связь.
T234-003: scope boundary не разрывает временную последовательность с поздними событиями.
T234-004: чтение вне allowed_input_refs отклоняется.
T234-005: expired scope не используется для нового вычисления.
T234-006: частичный scope возвращает PARTIAL, а не COMPLETE.
T234-007: parent scope и child scope имеют согласованные версии.
T234-008: scope classification сохраняется при локальном преобразовании.

### B. Контракт и provenance
T234-009: процедура без owner/contract/version не запускается.
T234-010: несовместимые единицы блокируют обработку.
T234-011: Local Result Envelope содержит полный input manifest.
T234-012: каждый выходной признак связан с источником.
T234-013: provenance gap блокирует публикацию.
T234-014: UNKNOWN сохраняется при отсутствии поля.
T234-015: digest mismatch выявляется до публикации.
T234-016: local result не получает VERIFIED автоматически.

### C. Pattern distinction и ассоциации
T234-017: похожие, но разные источники сохраняются раздельно.
T234-018: точные дубликаты выявляются с указанием метода и версии.
T234-019: шумовой признак не превращается в различие сущности.
T234-020: недостаточная информация даёт AMBIGUOUS_MATCH.
T234-021: ассоциация не превращается в причинность.
T234-022: контекстная ассоциация сохраняет временные и situational условия.
T234-023: редкий, но критический признак не теряется при sparse encoding.
T234-024: порог сравнения воспроизводим и версионирован.

### D. Мультимодальность и потеря каналов
T234-025: временно несогласованные каналы не объединяются.
T234-026: разные единицы измерения требуют явного преобразования.
T234-027: общий источник ошибки выявляется как возможная confound.
T234-028: отказ одного канала локализует затронутые функции.
T234-029: альтернативный канал не считается эквивалентным без проверки.
T234-030: degraded mode возвращает пересчитанную неопределённость.
T234-031: несовместимые ориентиры не усредняются.
T234-032: отсутствие канала не считается отрицательным наблюдением.

### E. Карты и навигация
T234-033: локальная карта хранит provenance каждого узла и ребра.
T234-034: типы рёбер не смешиваются.
T234-035: векторный маршрут требует явного coordinate frame.
T234-036: физические и семантические расстояния не смешиваются.
T234-037: неметрический граф корректно отклоняет vector-only routing.
T234-038: unreachable goal получает отдельный статус.
T234-039: альтернативные маршруты сохраняются при значимом различии.
T234-040: локальная карта не переписывает глобальную World Model.

### F. Межмасштабное согласование
T234-041: cross-scale mapping сохраняет ссылки на локальные исходники.
T234-042: mapping loss выявляется по semantic preservation report.
T234-043: локальный результат не повышает verification status.
T234-044: разные scopes не объявляются противоречивыми без проверки условий.
T234-045: реальные конфликты передаются AL-129.
T234-046: version mismatch блокирует merge.
T234-047: глобальная публикация проходит владельца AL-321.
T234-048: публикация сохраняет data classification и purpose limitation.

### G. Обучение и обратная связь
T234-049: локальная обратная связь не изменяет нормативный алгоритм.
T234-050: candidate learning proposal содержит counterexamples.
T234-051: holdout не используется для настройки.
T234-052: negative transfer блокирует promotion.
T234-053: repeated success не повышает evidence status автоматически.
T234-054: изменение правила требует human approval.
T234-055: исходные эпизоды остаются неизменными после предложения обобщения.

### H. Отказ, ресурсы и воспроизведение
T234-056: retry требует проверенного idempotency contract.
T234-057: неизвестный исход запрещает blind retry.
T234-058: local failure не уничтожает независимые scope results.
T234-059: replay использует фиксированные inputs, versions, seeds и environment.
T234-060: replay mismatch диагностируется, а не скрывается.
T234-061: resource comparison учитывает serialization и synchronization costs.
T234-062: local execution не признаётся более эффективным без benchmark.
T234-063: последовательная reference semantics совпадает с допустимым параллельным исполнением.
T234-064: starvation локальных задач обнаруживается и ограничивается политикой AL-322.

## 4. Метрики

- scope leakage count;
- provenance completeness;
- critical-feature retention;
- false merge rate / false split rate;
- ambiguous match calibration;
- cross-scale semantic preservation;
- local result publication rejection precision/recall;
- degraded-mode accuracy and coverage;
- route success by representation family;
- replay determinism;
- local-vs-central CPU time, peak RAM, I/O, serialization cost, synchronization overhead;
- latency and throughput under fixed workload;
- fairness and starvation by scope class;
- negative transfer rate;
- frequency of false confidence increase after repeated observations.

Каждая метрика должна иметь формулу, единицу, dataset manifest, label policy, evaluator version, baseline и доверительный интервал, если применимо.

## 5. Контрольные сравнения

1. Full-context central processing.
2. Local processing without cross-scale mapping.
3. Local processing with explicit provenance envelope.
4. Hybrid processing with AL-322 resource allocation.
5. Graph navigation vs vector navigation vs sequence navigation.
6. Single-channel vs multi-channel with correlated-error controls.
7. Sparse vs dense feature representation under critical rare-feature tests.

## 6. Критерии остановки

Остановить сценарий при:
- несанкционированном чтении за scope;
- потере provenance;
- повышении статуса evidence без проверки;
- смешении local factual state и simulation;
- записи локального результата в каноническую память в обход владельца;
- внешнем side effect;
- повреждении исходного события;
- использовании holdout для настройки.

## 7. Отчётность

Каждый сценарий получает PASS, FAIL, BLOCKED, NOT_RUN или NOT_APPLICABLE, точную версию входов, трассу, причину, измерения и reviewer. Итог не скрывает отдельные провалы агрегированным процентом.

**Текущий статус:** 64 сценария спроектированы; выполнение не заявляется. Код, fixtures, benchmarks и независимая валидация отсутствуют до фактического подтверждения.
