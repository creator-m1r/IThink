# EXP-385 — План исследовательской проверки AL-472

**Статус:** NOT_STARTED. **Тип:** документальный обзор и архитектурная проверка; эмпирическое исследование не выполнялось.  
**Пакет:** AL-AR04-472; 36 алгоритмов, 76 инвариантов, 10 read-only projections.

## Цель

Оценить научные данные о body representation, multisensory integration, body ownership, body schema plasticity, peripersonal/reaching space, coordinate frames, sensorimotor prediction, spatial memory and transfer to robotics. Проверить, что пространственные и телесные сведения интегрируются в единую AL-423 без создания отдельного body/spatial subsystem.

## Правила

1. Все 96 сценариев изначально NOT_STARTED; план не означает выполнения.
2. Для каждого кейса сохранять population/species, task, body construct, modality, coordinate frame, timing, calibration, measure, baseline, uncertainty, causal alternatives and method.
3. Разделять observation, prediction, body ownership, action capability and actual authorization.
4. Не сливать несовместимые сенсорные сигналы без common-cause analysis.
5. Не проводить человеческие/животные эксперименты, клинические процедуры, neural recordings/stimulation.
6. Не запускать CI/GitHub Actions.

## Сценарии — 96 (8 групп × 12)

### G1 — Body constructs, sensory sources and coordinate frames

- **T385-001** — Body schema/image/ownership/awareness construct confusion. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-002** — Personal/peripersonal/extrapersonal space conflation. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-003** — Fixed-radius PPS assumption. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-004** — Reaching space ignores posture and limb geometry. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-005** — Body ownership inferred from motor performance. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-006** — Perceptual report substituted for action measure. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-007** — Short-lived illusion claimed as permanent body change. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-008** — A single body-part result generalized to whole body. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-009** — Body ownership and spatial localization dissociate. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-010** — Body awareness treated as unitary variable. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-011** — PPS and reaching space treated as synonyms. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-012** — Operational definition is missing. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.

### G2 — Multisensory integration and body ownership

- **T385-013** — Visual/proprioceptive conflict averaged without reliability. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-014** — Vision assumed always more reliable. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-015** — Asynchronous signals fused as common cause. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-016** — Missing touch represented as zero. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-017** — Vestibular and visual cues conflict. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-018** — Audio source assigned exact location despite ambiguity. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-019** — Sensor timestamp omits acquisition latency. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-020** — Sensors use incompatible calibration versions. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-021** — Independent sources forced into one cause. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-022** — A contradictory modality is discarded. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-023** — Ownership changes while schema is assumed unchanged. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-024** — Rubber-hand effect generalized beyond its controls. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.

### G3 — Personal/peripersonal space and reachability

- **T385-025** — Defensive and exploratory PPS conflated. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-026** — Approaching object evaluated without velocity. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-027** — Tool extension omits tool geometry. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-028** — Object is geometrically near but unreachable in posture. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-029** — Reachable target has colliding path. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-030** — Limb frame confused with world frame. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-031** — Coordinate transform applied twice. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-032** — PPS treated as static sphere. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-033** — Social context changes but is not recorded. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-034** — Reaching measure mistaken for intention. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-035** — Obstacle uncertainty omitted from collision margin. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-036** — Moving target treated as stationary. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.

### G4 — Sensorimotor prediction, movement and physical interaction

- **T385-037** — Predicted limb position mistaken for observation. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-038** — Stale forward model after sensor recalibration. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-039** — Camera motion interpreted as object motion. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-040** — Optic flow lacks self-motion hypothesis. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-041** — Position and velocity stored as same variable. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-042** — Kinematics substituted for dynamics. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-043** — Contact inferred from proximity only. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-044** — Swept volume omitted. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-045** — Balance estimate ignores external perturbation. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-046** — Reflex correction described as deliberate plan. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-047** — Sensor delay attributed to motor error. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-048** — Actuator command assumed equal to joint motion. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.

### G5 — Plasticity, tools, adaptation and learning

- **T385-049** — Tool use assumed to create biological ownership. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-050** — Practice improvement assumed permanent. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-051** — Adaptation, strategy and aftereffect merged. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-052** — Short-term recalibration assumed to transfer to another limb. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-053** — Retention inferred from immediate performance. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-054** — Intervention lacks baseline. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-055** — PPS changes but task context omitted. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-056** — Motor learning assigned to one brain structure. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-057** — Learned tool effect confused with tool length. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-058** — AL-214 learning owner bypassed. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-059** — Adaptation generalized to untrained movement. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-060** — Robot gripper assumed human proprioception. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.

### G6 — Neural systems, spatial navigation and cognitive maps

- **T385-061** — Place cell described as literal GPS coordinate. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-062** — Grid code assumed to explain all abstract concepts. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-063** — Place-field remapping lacks context. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-064** — Goal-referenced representation ignored. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-065** — Neural activation called unique body-schema center. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-066** — Parietal activation generalized across tasks. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-067** — Cerebellar prediction confused with ownership. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-068** — Animal navigation directly generalized to humans. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-069** — Spatial memory conflated with immediate motor control. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-070** — Single imaging study treated as causal proof. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-071** — Mixed selectivity ignored. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-072** — Null activation treated as proof of absence. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.

### G7 — Robotics transfer, uncertainty and failure modes

- **T385-073** — Robot joints/links omitted. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-074** — Camera frame mixed with robot base frame. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-075** — End-effector pose omits tool-center-point calibration. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-076** — IMU drift treated as actual rotation. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-077** — Force sensor saturation interpreted as zero. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-078** — Missing sensor packet filled confidently. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-079** — Coordinate transform lacks units/handedness. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-080** — Collision check uses endpoint only. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-081** — Software sensor assumed biological reliability. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-082** — Body model created beside AL-423. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-083** — Sensor uncertainty erased by selecting one input. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-084** — Physical action planned without AL-417 authorization. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.

### G8 — Canonical ownership, safety and evidence synthesis

- **T385-085** — Second spatial map created beside AL-423. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-086** — Second forward model created beside AL-247. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-087** — Motor controller created beside AL-441. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-088** — Learning modified outside AL-214. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-089** — External permission issued outside AL-417. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-090** — Read-only projection mutates canonical state. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-091** — Sensor fusion module becomes independent agent. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-092** — Robot analogy claimed to prove subjective body experience. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-093** — Body score used as proof of consciousness. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-094** — Documentary review reported as experiment. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-095** — Spatial coordinate store duplicates canonical World Model. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.
- **T385-096** — Summary removes provenance and uncertainty. **Проверка:** сохранить construct, population/task, modality, coordinate frame, calibration/timing, objective measure, uncertainty, alternatives, source and canonical owner; статус `NOT_STARTED`.

## Критерии приёмки

- 96 уникальных ID T385-001–T385-096, ровно 8 групп по 12.
- Каждый сценарий остаётся NOT_STARTED до фактического выполнения.
- Источники и алгоритмы имеют взаимные ссылки.
- Не создаются новые владельцы World Model, spatial map, body model, sensor fusion, forward prediction, motor control, learning or authorization.
- Функциональная инженерная аналогия не используется как доказательство субъективного телесного опыта.
