# EXP-133 — Проверка AL-AR04-257 Human Approval Record

**Дата:** 2026-12-22  
**Статус:** PLAN ONLY — все сценарии NOT_STARTED.  
**Связанный алгоритм:** [AL-AR04-257](../architecture/00AR-04_AL-AR04-257_HUMAN_APPROVAL_RECORD.md).  
**Исполнение:** не запускалось; реальные подписи не использовались; GitHub Actions/CI не запускались.

## 1. Цель

Проверить root-pinned Ed25519 certificate chain, identity/role/scope binding, подпись человеческого решения, временные ограничения, одноразовый nonce, AL-182 CAS append и строгое отделение human approval от execution authorization.

## 2. Методика

- Только синтетические ключи, сертификаты и решения.
- Test root private key существует только внутри fixture; он не является production trust anchor.
- Каждый тест сохраняет ожидаемый/фактический статус, error code и event head.
- Отрицательные тесты должны завершаться до append, если подпись, scope, время или source binding некорректны.
- Для конкурентных сценариев используются два конкурирующих append с одинаковым expected head; ровно один может пройти CAS.
- APPROVE не запускает workflow и не устанавливает execution_authorized=true.
- Ни один тест не подменяет revocation check или trusted time доказательством.

## 3. Сценарии

| ID | Область | Проверка | Статус |
|---|---|---|---|
| EXP133-001 | Trust anchor and certificate | Pinned root public key is required and not accepted from request | NOT_STARTED |
| EXP133-002 | Trust anchor and certificate | Malformed trust anchor encoding is rejected | NOT_STARTED |
| EXP133-003 | Trust anchor and certificate | Wrong root public key rejects signer certificate | NOT_STARTED |
| EXP133-004 | Trust anchor and certificate | Valid root signature verifies certificate claims | NOT_STARTED |
| EXP133-005 | Trust anchor and certificate | Tampered certificate claims invalidate root signature | NOT_STARTED |
| EXP133-006 | Trust anchor and certificate | Unsupported certificate schema is rejected | NOT_STARTED |
| EXP133-007 | Trust anchor and certificate | Unsupported key algorithm is rejected | NOT_STARTED |
| EXP133-008 | Trust anchor and certificate | Invalid Ed25519 public key length is rejected | NOT_STARTED |
| EXP133-009 | Trust anchor and certificate | Certificate missing subject ID is rejected | NOT_STARTED |
| EXP133-010 | Trust anchor and certificate | Certificate missing key ID is rejected | NOT_STARTED |
| EXP133-011 | Trust anchor and certificate | Certificate missing validity dates is rejected | NOT_STARTED |
| EXP133-012 | Trust anchor and certificate | Certificate with malformed timezone is rejected | NOT_STARTED |
| EXP133-013 | Trust anchor and certificate | Certificate validity interval with zero duration is rejected | NOT_STARTED |
| EXP133-014 | Trust anchor and certificate | Certificate validity interval over 90 days is rejected | NOT_STARTED |
| EXP133-015 | Trust anchor and certificate | Expired certificate is rejected | NOT_STARTED |
| EXP133-016 | Trust anchor and certificate | Certificate not yet valid is rejected | NOT_STARTED |
| EXP133-017 | Trust anchor and certificate | Missing REPLAY_APPROVER role is rejected | NOT_STARTED |
| EXP133-018 | Trust anchor and certificate | Missing replay permission is rejected | NOT_STARTED |
| EXP133-019 | Trust anchor and certificate | Empty experiment allowlist denies approval | NOT_STARTED |
| EXP133-020 | Trust anchor and certificate | Experiment outside certificate allowlist is rejected | NOT_STARTED |
| EXP133-021 | Admission and source binding | Only HUMAN_REVIEW_REQUIRED admission report is eligible | NOT_STARTED |
| EXP133-022 | Admission and source binding | AL-256 HOLD report cannot be approved | NOT_STARTED |
| EXP133-023 | Admission and source binding | Missing approval request is rejected | NOT_STARTED |
| EXP133-024 | Admission and source binding | AL-256 report digest is independently recomputed | NOT_STARTED |
| EXP133-025 | Admission and source binding | Tampered AL-256 report body is rejected | NOT_STARTED |
| EXP133-026 | Admission and source binding | AL-255 request digest is independently recomputed | NOT_STARTED |
| EXP133-027 | Admission and source binding | Tampered AL-255 request body is rejected | NOT_STARTED |
| EXP133-028 | Admission and source binding | Request digest mismatch between report and request is rejected | NOT_STARTED |
| EXP133-029 | Admission and source binding | Target manifest digest mismatch is rejected | NOT_STARTED |
| EXP133-030 | Admission and source binding | Target environment ID mismatch is rejected | NOT_STARTED |
| EXP133-031 | Admission and source binding | Workflow ID mismatch is rejected | NOT_STARTED |
| EXP133-032 | Admission and source binding | Workflow digest mismatch is rejected | NOT_STARTED |
| EXP133-033 | Admission and source binding | Report with execution authorized claim is rejected | NOT_STARTED |
| EXP133-034 | Admission and source binding | Request with workflow executed claim is rejected | NOT_STARTED |
| EXP133-035 | Admission and source binding | Request with replay attempted claim is rejected | NOT_STARTED |
| EXP133-036 | Admission and source binding | AL-256 report without source request verification claim is rejected | NOT_STARTED |
| EXP133-037 | Admission and source binding | Decision not in AL-256 allowed decisions is rejected | NOT_STARTED |
| EXP133-038 | Admission and source binding | Certificate workflow allowlist mismatch is rejected | NOT_STARTED |
| EXP133-039 | Admission and source binding | Certificate target environment allowlist mismatch is rejected | NOT_STARTED |
| EXP133-040 | Admission and source binding | Certificate experiment allowlist mismatch is rejected | NOT_STARTED |
| EXP133-041 | Decision signature and scope | Valid signer signature verifies exact schema decision claims | NOT_STARTED |
| EXP133-042 | Decision signature and scope | Tampered decision signature is rejected | NOT_STARTED |
| EXP133-043 | Decision signature and scope | Decision subject mismatch is rejected | NOT_STARTED |
| EXP133-044 | Decision signature and scope | Decision key ID mismatch is rejected | NOT_STARTED |
| EXP133-045 | Decision signature and scope | Decision request digest mismatch is rejected | NOT_STARTED |
| EXP133-046 | Decision signature and scope | Decision report digest mismatch is rejected | NOT_STARTED |
| EXP133-047 | Decision signature and scope | Decision target manifest digest mismatch is rejected | NOT_STARTED |
| EXP133-048 | Decision signature and scope | Decision target environment ID mismatch is rejected | NOT_STARTED |
| EXP133-049 | Decision signature and scope | Decision experiment ID mismatch is rejected | NOT_STARTED |
| EXP133-050 | Decision signature and scope | Decision workflow ID mismatch is rejected | NOT_STARTED |
| EXP133-051 | Decision signature and scope | Decision workflow digest mismatch is rejected | NOT_STARTED |
| EXP133-052 | Decision signature and scope | Action other than INDEPENDENT_REPLAY_ONCE is rejected | NOT_STARTED |
| EXP133-053 | Decision signature and scope | max_attempts other than one is rejected | NOT_STARTED |
| EXP133-054 | Decision signature and scope | Decision ID outside identifier grammar is rejected | NOT_STARTED |
| EXP133-055 | Decision signature and scope | Nonce shorter than 256 bits is rejected | NOT_STARTED |
| EXP133-056 | Decision signature and scope | Nonce with non-hex characters is rejected | NOT_STARTED |
| EXP133-057 | Decision signature and scope | Empty decision reason is rejected | NOT_STARTED |
| EXP133-058 | Decision signature and scope | Decision reason over 2000 bytes is rejected | NOT_STARTED |
| EXP133-059 | Decision signature and scope | Unsupported decision value is rejected | NOT_STARTED |
| EXP133-060 | Decision signature and scope | Unknown scope wildcard does not grant access | NOT_STARTED |
| EXP133-061 | Time and replay prevention | Decision issued in future is rejected | NOT_STARTED |
| EXP133-062 | Time and replay prevention | Expired decision is rejected | NOT_STARTED |
| EXP133-063 | Time and replay prevention | Decision TTL zero is rejected | NOT_STARTED |
| EXP133-064 | Time and replay prevention | Decision TTL over 900 seconds is rejected | NOT_STARTED |
| EXP133-065 | Time and replay prevention | Decision validity outside certificate interval is rejected | NOT_STARTED |
| EXP133-066 | Time and replay prevention | Decision timestamp without timezone is rejected | NOT_STARTED |
| EXP133-067 | Time and replay prevention | Duplicate nonce in current experiment is rejected | NOT_STARTED |
| EXP133-068 | Time and replay prevention | Concurrent duplicate nonce append loses AL-182 CAS | NOT_STARTED |
| EXP133-069 | Time and replay prevention | Stale event head is rejected without automatic retry | NOT_STARTED |
| EXP133-070 | Time and replay prevention | Same decision ID cannot be appended twice | NOT_STARTED |
| EXP133-071 | Time and replay prevention | REQUEST_MORE_EVIDENCE consumes nonce after recording | NOT_STARTED |
| EXP133-072 | Time and replay prevention | REJECT consumes nonce after recording | NOT_STARTED |
| EXP133-073 | Time and replay prevention | APPROVE consumes nonce after recording | NOT_STARTED |
| EXP133-074 | Time and replay prevention | Nonce is checked against full experiment event history | NOT_STARTED |
| EXP133-075 | Time and replay prevention | Wall clock rollback risk is documented and deployment-gated | NOT_STARTED |
| EXP133-076 | Ledger and authorization boundary | Invalid AL-182 history blocks approval record | NOT_STARTED |
| EXP133-077 | Ledger and authorization boundary | Valid approval appends REVIEW_DECISION_RECORDED | NOT_STARTED |
| EXP133-078 | Ledger and authorization boundary | Approval record preserves signer certificate and signatures | NOT_STARTED |
| EXP133-079 | Ledger and authorization boundary | Approval record digest is deterministic | NOT_STARTED |
| EXP133-080 | Ledger and authorization boundary | APPROVE yields human status APPROVED_REVOCATION_UNCHECKED only | NOT_STARTED |
| EXP133-081 | Ledger and authorization boundary | REJECT yields human status REJECTED_REVOCATION_UNCHECKED only | NOT_STARTED |
| EXP133-082 | Ledger and authorization boundary | REQUEST_MORE_EVIDENCE yields MORE_EVIDENCE_REQUIRED_REVOCATION_UNCHECKED | NOT_STARTED |
| EXP133-083 | Ledger and authorization boundary | Every decision keeps execution_authorized false | NOT_STARTED |
| EXP133-084 | Ledger and authorization boundary | No process is launched while recording a decision | NOT_STARTED |
| EXP133-085 | Ledger and authorization boundary | AL-182 event chain verifies after decision append | NOT_STARTED |
| EXP133-086 | Ledger and authorization boundary | Failure before append does not create decision event | NOT_STARTED |
| EXP133-087 | Ledger and authorization boundary | Append failure returns no human approval recorded claim | NOT_STARTED |
| EXP133-088 | Ledger and authorization boundary | Root key is not stored in event payload | NOT_STARTED |
| EXP133-089 | Ledger and authorization boundary | Certificate revocation absence is never represented as verified | NOT_STARTED |
| EXP133-090 | Ledger and authorization boundary | AL-257 does not create SQL migrations | NOT_STARTED |

## 4. Критерии завершения

1. Все 90 сценариев имеют фактические результаты.
2. Все отрицательные проверки завершаются fail-closed.
3. Сертификат и решение повторно проверяются независимым verifier.
4. Повторное использование nonce невозможно при конкурирующих append.
5. AL-182 chain сохраняет integrity после записи решения.
6. Approval record однозначно связан с request/report/target/workflow.
7. Execution authorization остаётся false во всех сценариях.
8. Отсутствие revocation service и trusted time остаётся явным blocker для production.
9. Никакие реальные private keys не попадают в тестовые fixtures, Git или репозиторий.
10. Независимый reviewer проверяет криптографическую и правовую модель доверия.

## 5. Текущее состояние

- Сценариев: 90.
- NOT_STARTED: 90.
- PASSED: 0.
- FAILED: 0.
- INCONCLUSIVE: 0.
- Harness: 11 assertion calls authored; NOT RUN.
- PHP lint: NOT RUN.
- Full test suite: NOT RUN.
- Real human signatures: NOT RUN.
- GitHub Actions/CI: NOT RUN.
