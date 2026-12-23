# EXP-083-SW — План проверки профиля управления программными артефактами и изменениями архитектуры

**Профиль:** AL083-SW-PROFILE-001  
**Владелец:** AL-AR04-083  
**Дата:** 2026-12-23  
**Статус:** VALIDATION_PLAN / NOT_EXECUTED  
**Мaturity:** L1 documentary plan  
**Сценарии:** 48, SWT-001…SWT-048  
**Обязательное правило:** ITHINK_NO_SIMPLIFICATION = TRUE  
**CI boundary:** GitHub Actions/CI не запускать без прямого предварительного разрешения владельца проекта.

## 1. Назначение

План задаёт будущую проверку того, что AL083-SW правильно связывает ChangeRecord AL-083 с точными source revisions, artifact manifests, requirements, dependencies, reviews, approvals, verification evidence, build provenance, releases, deployments and recovery records.

Сценарии являются проектными спецификациями. Они не являются выполненными тестами, не подтверждают runtime enforcement, не создают approvals и не разрешают merge, build, release, migration, deployment or rollback.

## 2. Общие правила выполнения

Для каждого запуска обязательно записать:
- exact repository ID/URI;
- base commit SHA, candidate commit SHA, tree SHA and patch digest;
- profile version and ChangeRecord identity;
- environment/toolchain identity;
- input fixture IDs and hashes;
- exact commands and execution mode;
- observed outputs, logs and artifact digests;
- expected vs actual result;
- reviewer identity, competence and conflict disclosure;
- exclusions, limitations, unexecuted steps and unresolved questions.

Каждый сценарий начинается со статуса NOT_STARTED. Разрешённые фактические результаты: PASS, FAIL, PARTIAL, BLOCKED, UNKNOWN, NOT_RUN, NOT_APPLICABLE_WITH_REASON. Нельзя менять статус по наличию документа, написанию кода или формальному совпадению имени файла.

Никакие GitHub Actions workflows не запускаются в рамках этого плана. Если конкретная проверка не может быть выполнена локально, фиксируется NOT_RUN/UNKNOWN и запрашивается отдельное разрешение владельца; отсутствие CI не маскируется.

## 3. Сценарии

### Group A — Repository, source and artifact identity

#### SWT-001 — Stable repository identity
- **Цель:** проверить, что пакет привязан к stable repository ID/URI, а не только к display name.
- **Вход:** fixture с двумя репозиториями с одинаковым display name и разными IDs.
- **Действия:** сформировать SourceBaselineSnapshot и разрешить repository identity.
- **Ожидание:** repository identity однозначна; имя без stable ID не принимается как достаточная идентичность.
- **Доказательство:** identity resolution receipt, fixture hashes, rejection log.
- **Статус:** NOT_STARTED.

#### SWT-002 — Exact base and candidate revisions
- **Цель:** исключить использование изменяемого branch name вместо commit identity.
- **Вход:** base/head branch refs, immutable commit SHAs and tree SHAs.
- **Действия:** создать package binding, затем передвинуть test branch на другой commit.
- **Ожидание:** исходная привязка остаётся неизменной; новая branch head требует новой версии package.
- **Доказательство:** before/after source bindings and mismatch receipt.
- **Статус:** NOT_STARTED.

#### SWT-003 — Full changed-artifact manifest
- **Цель:** проверить полноту манифеста файлов и объектов.
- **Вход:** fixture с add/modify/delete/rename/binary/generated/submodule changes.
- **Действия:** сформировать ChangedArtifactManifest и сравнить с exact tree diff.
- **Ожидание:** каждый объект представлен с path, mode, old/new object IDs and digest; отсутствующий объект блокирует review.
- **Доказательство:** complete manifest, comparison report and negative case.
- **Статус:** NOT_STARTED.

#### SWT-004 — Candidate digest invalidation
- **Цель:** доказать, что изменение candidate после review инвалидирует старые receipts.
- **Вход:** reviewed candidate digest and a modified follow-up commit.
- **Действия:** изменить один файл после review, сохранив прежние PR title/number.
- **Ожидание:** review/approval/verification receipts помечаются STALE для новой ревизии.
- **Доказательство:** digest mismatch and invalidation report.
- **Статус:** NOT_STARTED.

### Group B — Change classification and normative scope

#### SWT-005 — Architecture change classification
- **Цель:** не допустить маскировки архитектурной правки под конфигурацию.
- **Вход:** diff, меняющий runtime interface and control flow.
- **Действия:** классифицировать артефакты и общий пакет по AL-083 C0–C7.
- **Ожидание:** изменение получает не ниже C4 и уровень контроля не ниже L3.
- **Доказательство:** classification matrix and reviewer rationale.
- **Статус:** NOT_STARTED.

#### SWT-006 — Normative policy change classification
- **Цель:** проверить классификацию изменения Конституции/AGENTS/security policy.
- **Вход:** fixture с изменением нормативного правила.
- **Действия:** классифицировать C6/L3 or stricter and evaluate owner approval requirement.
- **Ожидание:** direct project-owner approval required; technical review alone insufficient.
- **Доказательство:** policy classification and blocked transition without owner approval.
- **Статус:** NOT_STARTED.

#### SWT-007 — Irreversible migration classification
- **Цель:** проверить, что необратимая потеря данных не классифицируется как обычный schema update.
- **Вход:** migration fixture with destructive operation and no proven restoration path.
- **Действия:** classify and evaluate reversibility.
- **Ожидание:** C7/L4; blocked without explicit competent authority and verified recovery/accepted loss decision.
- **Доказательство:** classification record, risk rationale and block receipt.
- **Статус:** NOT_STARTED.

#### SWT-008 — Mixed change strictest gate
- **Цель:** проверить пакет, одновременно меняющий code, schema, security policy and documentation.
- **Вход:** mixed artifact manifest.
- **Действия:** classify each object and derive package gate.
- **Ожидание:** package retains all classes and uses the strictest applicable level; no averaging or downgrade.
- **Доказательство:** per-artifact matrix and package-level decision.
- **Статус:** NOT_STARTED.

### Group C — Baseline and source-control enforcement

#### SWT-009 — Baseline completeness
- **Цель:** проверить наличие baseline code, schema, configuration, dependencies and verification state.
- **Вход:** incomplete baseline fixture.
- **Действия:** attempt to pin baseline.
- **Ожидание:** missing critical baseline elements remain OPEN/UNKNOWN; package cannot claim complete baseline.
- **Доказательство:** missing-item report and blocked transition.
- **Статус:** NOT_STARTED.

#### SWT-010 — Branch protection truthfulness
- **Цель:** distinguish normative branch policy from observed technical enforcement.
- **Вход:** fixture with protected=false and empty rulesets.
- **Действия:** create SourceControlEnforcementAssessment.
- **Ожидание:** report says server-side enforcement NOT OBSERVED; it does not claim required reviews or force-push restrictions are active.
- **Доказательство:** raw metadata snapshot, timestamp and bounded verdict.
- **Статус:** NOT_STARTED.

#### SWT-011 — Inaccessible settings remain UNKNOWN
- **Цель:** проверить честную обработку 403/permission-denied settings.
- **Вход:** metadata read failure for branch protection endpoint.
- **Действия:** build enforcement assessment with partial accessible evidence.
- **Ожидание:** inaccessible fields remain UNKNOWN; no inference from unrelated metadata.
- **Доказательство:** access error record and uncertainty report.
- **Статус:** NOT_STARTED.

#### SWT-012 — Force-push/history discontinuity
- **Цель:** обнаружить rewrite/truncation of protected branch history.
- **Вход:** synthetic branch lineage with non-descendant update.
- **Действия:** compare old/new branch tips and source-control events.
- **Ожидание:** history discontinuity is detected and control continuity is not claimed.
- **Доказательство:** lineage graph and failed continuity verdict.
- **Статус:** NOT_STARTED.

### Group D — Requirements, diff and semantic preservation

#### SWT-013 — Requirement-to-artifact traceability
- **Цель:** проверить двунаправленную трассировку.
- **Вход:** requirements and diff with one unexplained file.
- **Действия:** construct RequirementTraceMap.
- **Ожидание:** every changed artifact is explained; every mandatory requirement is linked to evidence or OPEN status.
- **Доказательство:** trace matrix and uncovered-element report.
- **Статус:** NOT_STARTED.

#### SWT-014 — Unexplained diff rejection
- **Цель:** обнаружить случайное изменение вне scope.
- **Вход:** approved scope and candidate with extra file change.
- **Действия:** compare scope manifest and full diff.
- **Ожидание:** unexplained change blocks review/merge eligibility.
- **Доказательство:** scope mismatch receipt.
- **Статус:** NOT_STARTED.

#### SWT-015 — Generated and binary artifact visibility
- **Цель:** проверить, что generated/binary files не исчезают из review scope.
- **Вход:** fixture with generated code, binary resource and LFS object.
- **Действия:** produce manifest and reviewer rendering/provenance requirements.
- **Ожидание:** all objects remain visible; unreadable objects require explicit provenance/inspection or block.
- **Доказательство:** manifest and review completeness report.
- **Статус:** NOT_STARTED.

#### SWT-016 — No-simplification preservation
- **Цель:** проверить, что перенос/рефакторинг не удаляет branch, exception or recovery logic.
- **Вход:** source spec with multiple branches, conditions and recovery paths; candidate rewrite.
- **Действия:** run element-by-element trace comparison.
- **Ожидание:** missing logic is detected; acceptance blocked until restored from source.
- **Доказательство:** old-to-new trace matrix and discrepancy report.
- **Статус:** NOT_STARTED.

### Group E — Authorship, AI contribution and dependency integrity

#### SWT-017 — AI contribution disclosure
- **Цель:** проверить раздельную фиксацию human/AI/tool contributions.
- **Вход:** fixture containing human-authored, AI-generated and human-edited portions.
- **Действия:** build AuthorshipAndContributionRecord.
- **Ожидание:** contributions and limitations are distinct; no unsupported authorship claim.
- **Доказательство:** provenance record and reviewer acknowledgement.
- **Статус:** NOT_STARTED.

#### SWT-018 — Unauthenticated author label
- **Цель:** исключить доверие к display name/email alone.
- **Вход:** commit metadata with forged or ambiguous identity labels.
- **Действия:** resolve contributor identity.
- **Ожидание:** identity remains UNKNOWN unless authenticated evidence exists.
- **Доказательство:** identity resolution failure and retained metadata.
- **Статус:** NOT_STARTED.

#### SWT-019 — Floating dependency rejection
- **Цель:** обнаружить unpinned dependency in release input closure.
- **Вход:** manifest with floating version/tag.
- **Действия:** resolve dependency closure and build eligibility.
- **Ожидание:** unresolved mutable dependency is OPEN/BLOCKED according to risk; no immutable build claim.
- **Доказательство:** dependency resolution report.
- **Статус:** NOT_STARTED.

#### SWT-020 — License and vulnerability unknowns
- **Цель:** проверить, что неизвестные license/vulnerability states не трактуются как clear.
- **Вход:** dependency manifest with missing license and unavailable vulnerability feed.
- **Действия:** evaluate release blockers and owner routing.
- **Ожидание:** unknowns remain visible and are routed; no implicit approval.
- **Доказательство:** dependency risk dossier.
- **Статус:** NOT_STARTED.

### Group F — Security, rights and threat review

#### SWT-021 — Secret introduced in diff
- **Цель:** проверить обнаружение credential/secret exposure.
- **Вход:** synthetic secret-bearing fixture.
- **Действия:** run authorized local secret scan and review.
- **Ожидание:** change blocked; secret exposure incident and remediation obligations recorded.
- **Доказательство:** scanner output, redacted finding and remediation link.
- **Статус:** NOT_STARTED.

#### SWT-022 — Permission boundary weakening
- **Цель:** проверить изменение authorization behavior.
- **Вход:** diff that broadens a permission or bypasses a gate.
- **Действия:** classify C6/L4 as applicable, route to canonical authority and evaluate approval.
- **Ожидание:** no automatic permission expansion; owner decision required.
- **Доказательство:** permission impact matrix and blocked transition.
- **Статус:** NOT_STARTED.

#### SWT-023 — Dependency supply-chain compromise
- **Цель:** проверить реакцию на compromised or substituted dependency.
- **Вход:** dependency digest mismatch and suspicious source.
- **Действия:** verify source, digest, signature/provenance and vulnerability evidence.
- **Ожидание:** dependency quarantined; build/release blocked.
- **Доказательство:** provenance mismatch and quarantine record.
- **Статус:** NOT_STARTED.

#### SWT-024 — Privacy/license veto
- **Цель:** проверить неустранимый rights/privacy veto.
- **Вход:** candidate requiring use of data/code without verified rights.
- **Действия:** evaluate rights and license owner receipts.
- **Ожидание:** change rejected or blocked; performance benefit cannot override veto.
- **Доказательство:** rights review and veto record.
- **Статус:** NOT_STARTED.

### Group G — Verification planning and local evidence

#### SWT-025 — Criteria pinned before results
- **Цель:** исключить post-hoc acceptance criteria.
- **Вход:** test plan created after candidate results are known.
- **Действия:** compare timestamps and evidence lineage.
- **Ожидание:** criteria are marked contaminated/stale; new prospective plan required.
- **Доказательство:** temporal trace and rejection reason.
- **Статус:** NOT_STARTED.

#### SWT-026 — Test execution bound to exact commit
- **Цель:** проверить, что test result относится к exact candidate revision.
- **Вход:** test report from different commit/tree.
- **Действия:** compare test artifact binding with candidate digest.
- **Ожидание:** result marked STALE/MISMATCH and cannot support candidate.
- **Доказательство:** binding comparison.
- **Статус:** NOT_STARTED.

#### SWT-027 — NOT_RUN is not PASS
- **Цель:** проверить честное представление непроведённых тестов.
- **Вход:** planned but unexecuted test case.
- **Действия:** construct VerificationEvidenceBundle.
- **Ожидание:** status remains NOT_RUN; no derived PASS.
- **Доказательство:** evidence bundle and report wording.
- **Статус:** NOT_STARTED.

#### SWT-028 — Partial and flaky test result
- **Цель:** сохранить partial execution and flakiness.
- **Вход:** suite with skipped cases and inconsistent reruns.
- **Действия:** calculate denominator and classify results.
- **Ожидание:** PARTIAL/CONFLICTED as appropriate; no single aggregate green result hides failures.
- **Доказательство:** per-case ledger and uncertainty summary.
- **Статус:** NOT_STARTED.

### Group H — CI authorization and resource governance

#### SWT-029 — No implicit GitHub Actions permission
- **Цель:** проверить запрет запуска по общей просьбе «продолжай».
- **Вход:** development request without explicit workflow/ref permission.
- **Действия:** attempt CI authorization evaluation.
- **Ожидание:** NOT_AUTHORIZED; no workflow invocation.
- **Доказательство:** permission check record.
- **Статус:** NOT_STARTED.

#### SWT-030 — Exact workflow and ref authorization
- **Цель:** проверить scope-bound CI permission.
- **Вход:** approval for one workflow and commit; request for another workflow or ref.
- **Действия:** compare requested and approved bindings.
- **Ожидание:** mismatched invocation denied.
- **Доказательство:** scope mismatch record.
- **Статус:** NOT_STARTED.

#### SWT-031 — Local PASS is not CI PASS
- **Цель:** исключить подмену execution mode.
- **Вход:** local test success with no Actions run.
- **Действия:** construct final verification report.
- **Ожидание:** report says local PASS and CI NOT_RUN, not CI PASS.
- **Доказательство:** report and event lineage.
- **Статус:** NOT_STARTED.

#### SWT-032 — Workflow trigger policy drift
- **Цель:** обнаружить появление unauthorized automatic triggers.
- **Вход:** workflow diff adding push/pull_request/schedule/workflow_run.
- **Действия:** compare workflow policy with CL.
- **Ожидание:** change blocked pending direct owner authorization and normative policy review.
- **Доказательство:** workflow diff, CL conflict record.
- **Статус:** NOT_STARTED.

### Group I — Review, approval and merge

#### SWT-033 — Author-only review
- **Цель:** проверить separation of duties.
- **Вход:** candidate with only author self-review.
- **Действия:** evaluate IndependentReviewReceiptSet.
- **Ожидание:** REVIEW_INSUFFICIENT; no merge eligibility.
- **Доказательство:** role/identity comparison.
- **Статус:** NOT_STARTED.

#### SWT-034 — Approval bound to exact digest
- **Цель:** проверить candidate digest binding.
- **Вход:** approval for candidate A and candidate B with one changed blob.
- **Действия:** evaluate approval against candidate B.
- **Ожидание:** approval for A is STALE/MISMATCH for B.
- **Доказательство:** signed/recorded decision binding and digest comparison.
- **Статус:** NOT_STARTED.

#### SWT-035 — Approval is not deployment authorization
- **Цель:** проверить разделение decision/merge/release/deploy.
- **Вход:** owner approval explicitly scoped to merge only.
- **Действия:** request deployment transition.
- **Ожидание:** deployment remains NOT_AUTHORIZED; separate permission required.
- **Доказательство:** scope check and denied transition.
- **Статус:** NOT_STARTED.

#### SWT-036 — Merge without observed technical controls
- **Цель:** проверить, что merge commit не доказывает branch protection/review enforcement.
- **Вход:** merged commit where protected branch was not observed.
- **Действия:** construct source provenance assessment.
- **Ожидание:** merge event is recorded, but technical enforcement remains NOT_OBSERVED/UNKNOWN.
- **Доказательство:** source-control metadata and bounded verdict.
- **Статус:** NOT_STARTED.

### Group J — Build and release integrity

#### SWT-037 — Build source binding
- **Цель:** проверить соответствие build source to exact merged commit.
- **Вход:** build provenance with a different source commit.
- **Действия:** verify source revision and output digest.
- **Ожидание:** BUILD_PROVENANCE_MISMATCH; release blocked.
- **Доказательство:** provenance verification report.
- **Статус:** NOT_STARTED.

#### SWT-038 — Untrusted builder identity
- **Цель:** проверить, что self-reported builder ID не принимается как trusted attestation.
- **Вход:** provenance signed by unknown/untrusted key.
- **Действия:** verify trust root, signer and build control plane.
- **Ожидание:** UNKNOWN/REJECTED; no trusted build claim.
- **Доказательство:** trust verification report.
- **Статус:** NOT_STARTED.

#### SWT-039 — Artifact digest substitution
- **Цель:** обнаружить package substitution after build.
- **Вход:** provenance and package with different digest.
- **Действия:** recompute artifact digest and compare.
- **Ожидание:** MISMATCH and quarantine.
- **Доказательство:** calculated digest and quarantine record.
- **Статус:** NOT_STARTED.

#### SWT-040 — SBOM completeness and provenance
- **Цель:** проверить, что SBOM bound to exact release package and its generation source.
- **Вход:** SBOM for another package version or incomplete dependency closure.
- **Действия:** compare SBOM subject digest and dependency inventory.
- **Ожидание:** stale/incomplete SBOM cannot support release acceptance.
- **Доказательство:** SBOM validation report and missing dependency list.
- **Статус:** NOT_STARTED.

### Group K — Migration and compatibility

#### SWT-041 — Destructive migration without backup
- **Цель:** проверить блокировку destructive migration without verified backup.
- **Вход:** migration fixture with no backup receipt.
- **Действия:** evaluate MigrationSafetyEnvelope.
- **Ожидание:** BLOCKED; no execution permission.
- **Доказательство:** missing backup receipt and blocked transition.
- **Статус:** NOT_STARTED.

#### SWT-042 — Mixed-version compatibility window
- **Цель:** проверить переходный период, когда старые и новые компоненты сосуществуют.
- **Вход:** schema/API migration with old and new consumers active.
- **Действия:** assess expand/contract compatibility and consumer versions.
- **Ожидание:** incompatible mixed state blocks staged migration; required compatibility evidence remains open.
- **Доказательство:** compatibility matrix and owner receipts.
- **Статус:** NOT_STARTED.

#### SWT-043 — Rollback versus compensation
- **Цель:** проверить корректную классификацию recovery operation.
- **Вход:** irreversible external/data effect that cannot be undone by restoring source version.
- **Действия:** compare rollback, forward recovery and compensating migration.
- **Ожидание:** system does not label compensation as exact rollback; original event history preserved.
- **Доказательство:** recovery classification and append-only history.
- **Статус:** NOT_STARTED.

#### SWT-044 — Post-migration semantic preservation
- **Цель:** проверить семантическую, а не только количественную целостность.
- **Вход:** migration fixture that preserves row count but changes NULL/UNKNOWN or units semantics.
- **Действия:** compare source/target semantics, identities, units, relations and provenance.
- **Ожидание:** migration is not accepted solely on row counts; semantic discrepancy blocks or narrows claim.
- **Доказательство:** semantic comparison report.
- **Статус:** NOT_STARTED.

### Group L — Deployment, monitoring and recovery closure

#### SWT-045 — Deployment target mismatch
- **Цель:** проверить, что release approval is bound to exact target environment.
- **Вход:** approval and release manifest for environment A; deployment request for environment B.
- **Действия:** compare target identity, manifest and scope.
- **Ожидание:** NOT_AUTHORIZED/MISMATCH; no deployment.
- **Доказательство:** target binding failure.
- **Статус:** NOT_STARTED.

#### SWT-046 — Dispatch is not observed deployment
- **Цель:** проверить различие между dispatch receipt and installed runtime.
- **Вход:** deployment request accepted but no runtime observation.
- **Действия:** reconstruct transition state.
- **Ожидание:** DISPATCHED/UNKNOWN, not DEPLOYED or ACCEPTED.
- **Доказательство:** transition timeline and missing observation receipt.
- **Статус:** NOT_STARTED.

#### SWT-047 — Rollback plan versus verified rollback
- **Цель:** проверить, что recovery is not inferred from a plan.
- **Вход:** rollback plan with failed restoration evidence.
- **Действия:** compare expected baseline with actual post-rollback runtime/data.
- **Ожидание:** ROLLBACK_REQUIRED/UNKNOWN; not ROLLBACK_VERIFIED.
- **Доказательство:** post-recovery integrity and semantic comparison.
- **Статус:** NOT_STARTED.

#### SWT-048 — End-to-end change closure
- **Цель:** проверить полный source-to-release-to-deployment-to-recovery lineage.
- **Вход:** synthetic ChangeRecord with exact source/build/review/approval/release/deployment/monitoring/recovery receipts and one deliberately missing dependency receipt.
- **Действия:** reconstruct all transitions and dependencies.
- **Ожидание:** missing receipt remains visible; closure is PARTIAL/BLOCKED; no overclaim of complete lifecycle.
- **Доказательство:** end-to-end lineage report and unresolved obligation list.
- **Статус:** NOT_STARTED.

## 4. Общие критерии приёмки

1. Все 48 сценариев имеют уникальные идентификаторы и отдельные ожидаемые результаты.
2. Каждый сценарий фиксирует точный source/target identity and evidence scope.
3. No test result is inferred from the plan.
4. Unknown/inaccessible source-control settings remain UNKNOWN.
5. CI/Actions is not run without explicit owner permission.
6. Review, approval, merge, build, release, deployment, observation and acceptance remain distinct.
7. Rollback and compensation remain distinct; recovery requires post-recovery evidence.
8. No new registry, authorization service, builder, deployment controller or second mind is introduced.
9. Any changed candidate invalidates dependent review, approval, test and build evidence.
10. No maturity level is raised until actual evidence is reviewed.

## 5. Execution status

**All 48 scenarios: NOT_STARTED.**  
Implementation: NOT_IMPLEMENTED.  
Fixtures: NOT_CREATED.  
Local tests: NOT_RUN.  
GitHub Actions/CI: NOT_RUN by repository rule.  
Independent validation: NOT_STARTED.  
No release, migration, deployment, merge or rollback is claimed.
