# AL-621 — Cognitive External-Effect Reconciliation Invariants and Read-Only Views

All invariants are normative design constraints. They are not runtime-enforced or empirically validated. IDs are unique within this stage.

## 1. Invariants

### INV-621-001–INV-621-010 — Identity and intent

- **INV-621-001:** Every assessment pins the exact canonical logical-operation identity, owner and revision; missing identity yields UNKNOWN. No wall-clock timestamp alone establishes causal order or attempt sequence. Domain: Identity and intent.
- **INV-621-002:** Intent, attempt, dispatch, delivery, acceptance, execution, effect and observation remain separate typed facts. Unknown evidence remains explicit and cannot be promoted by optimistic defaulting. Domain: Identity and intent.
- **INV-621-003:** An attempt is never silently merged with another attempt; causal links require explicit evidence. Owner-native statuses are preserved with source and version references. Domain: Identity and intent.
- **INV-621-004:** Idempotency claims include endpoint, operation, caller/key scope, payload rule, retention and contract revision. A new assessment revision preserves every prior assessment and its evidence basis. Domain: Identity and intent.
- **INV-621-005:** A timeout or lost response after possible dispatch never proves that the operation was not applied. No operation may mutate a provider, dispatch a request or schedule a retry through this contract. Domain: Identity and intent.
- **INV-621-006:** Provider acceptance or queueing is not execution completion unless the endpoint contract explicitly says so. Authorization is evaluated independently from technical retry safety. Domain: Identity and intent.
- **INV-621-007:** Terminal execution state is accepted only from evidence whose semantics cover the declared operation. Late evidence changes current knowledge but never rewrites the historical event. Domain: Identity and intent.
- **INV-621-008:** Postcondition observations include target, scope, source, observation time, freshness and limitations. A receipt's conclusion cannot exceed the scope and semantics of its supporting evidence. Domain: Identity and intent.
- **INV-621-009:** Composite operations preserve each component's completed, pending, failed, compensated or unknown state. Privacy and least-disclosure constraints apply to provider payloads and receipts. Domain: Identity and intent.
- **INV-621-010:** Duplicate detection must distinguish same logical intent from two intentionally identical requests. All downstream consumers receive explicit restrictions, expiry and revalidation triggers. Domain: Identity and intent.

### INV-621-011–INV-621-020 — Event-stage separation

- **INV-621-011:** Every assessment pins the exact canonical logical-operation identity, owner and revision; missing identity yields UNKNOWN. No wall-clock timestamp alone establishes causal order or attempt sequence. Domain: Event-stage separation.
- **INV-621-012:** Intent, attempt, dispatch, delivery, acceptance, execution, effect and observation remain separate typed facts. Unknown evidence remains explicit and cannot be promoted by optimistic defaulting. Domain: Event-stage separation.
- **INV-621-013:** An attempt is never silently merged with another attempt; causal links require explicit evidence. Owner-native statuses are preserved with source and version references. Domain: Event-stage separation.
- **INV-621-014:** Idempotency claims include endpoint, operation, caller/key scope, payload rule, retention and contract revision. A new assessment revision preserves every prior assessment and its evidence basis. Domain: Event-stage separation.
- **INV-621-015:** A timeout or lost response after possible dispatch never proves that the operation was not applied. No operation may mutate a provider, dispatch a request or schedule a retry through this contract. Domain: Event-stage separation.
- **INV-621-016:** Provider acceptance or queueing is not execution completion unless the endpoint contract explicitly says so. Authorization is evaluated independently from technical retry safety. Domain: Event-stage separation.
- **INV-621-017:** Terminal execution state is accepted only from evidence whose semantics cover the declared operation. Late evidence changes current knowledge but never rewrites the historical event. Domain: Event-stage separation.
- **INV-621-018:** Postcondition observations include target, scope, source, observation time, freshness and limitations. A receipt's conclusion cannot exceed the scope and semantics of its supporting evidence. Domain: Event-stage separation.
- **INV-621-019:** Composite operations preserve each component's completed, pending, failed, compensated or unknown state. Privacy and least-disclosure constraints apply to provider payloads and receipts. Domain: Event-stage separation.
- **INV-621-020:** Duplicate detection must distinguish same logical intent from two intentionally identical requests. All downstream consumers receive explicit restrictions, expiry and revalidation triggers. Domain: Event-stage separation.

### INV-621-021–INV-621-030 — Attempt lineage

- **INV-621-021:** Every assessment pins the exact canonical logical-operation identity, owner and revision; missing identity yields UNKNOWN. No wall-clock timestamp alone establishes causal order or attempt sequence. Domain: Attempt lineage.
- **INV-621-022:** Intent, attempt, dispatch, delivery, acceptance, execution, effect and observation remain separate typed facts. Unknown evidence remains explicit and cannot be promoted by optimistic defaulting. Domain: Attempt lineage.
- **INV-621-023:** An attempt is never silently merged with another attempt; causal links require explicit evidence. Owner-native statuses are preserved with source and version references. Domain: Attempt lineage.
- **INV-621-024:** Idempotency claims include endpoint, operation, caller/key scope, payload rule, retention and contract revision. A new assessment revision preserves every prior assessment and its evidence basis. Domain: Attempt lineage.
- **INV-621-025:** A timeout or lost response after possible dispatch never proves that the operation was not applied. No operation may mutate a provider, dispatch a request or schedule a retry through this contract. Domain: Attempt lineage.
- **INV-621-026:** Provider acceptance or queueing is not execution completion unless the endpoint contract explicitly says so. Authorization is evaluated independently from technical retry safety. Domain: Attempt lineage.
- **INV-621-027:** Terminal execution state is accepted only from evidence whose semantics cover the declared operation. Late evidence changes current knowledge but never rewrites the historical event. Domain: Attempt lineage.
- **INV-621-028:** Postcondition observations include target, scope, source, observation time, freshness and limitations. A receipt's conclusion cannot exceed the scope and semantics of its supporting evidence. Domain: Attempt lineage.
- **INV-621-029:** Composite operations preserve each component's completed, pending, failed, compensated or unknown state. Privacy and least-disclosure constraints apply to provider payloads and receipts. Domain: Attempt lineage.
- **INV-621-030:** Duplicate detection must distinguish same logical intent from two intentionally identical requests. All downstream consumers receive explicit restrictions, expiry and revalidation triggers. Domain: Attempt lineage.

### INV-621-031–INV-621-040 — Idempotency contract

- **INV-621-031:** Every assessment pins the exact canonical logical-operation identity, owner and revision; missing identity yields UNKNOWN. No wall-clock timestamp alone establishes causal order or attempt sequence. Domain: Idempotency contract.
- **INV-621-032:** Intent, attempt, dispatch, delivery, acceptance, execution, effect and observation remain separate typed facts. Unknown evidence remains explicit and cannot be promoted by optimistic defaulting. Domain: Idempotency contract.
- **INV-621-033:** An attempt is never silently merged with another attempt; causal links require explicit evidence. Owner-native statuses are preserved with source and version references. Domain: Idempotency contract.
- **INV-621-034:** Idempotency claims include endpoint, operation, caller/key scope, payload rule, retention and contract revision. A new assessment revision preserves every prior assessment and its evidence basis. Domain: Idempotency contract.
- **INV-621-035:** A timeout or lost response after possible dispatch never proves that the operation was not applied. No operation may mutate a provider, dispatch a request or schedule a retry through this contract. Domain: Idempotency contract.
- **INV-621-036:** Provider acceptance or queueing is not execution completion unless the endpoint contract explicitly says so. Authorization is evaluated independently from technical retry safety. Domain: Idempotency contract.
- **INV-621-037:** Terminal execution state is accepted only from evidence whose semantics cover the declared operation. Late evidence changes current knowledge but never rewrites the historical event. Domain: Idempotency contract.
- **INV-621-038:** Postcondition observations include target, scope, source, observation time, freshness and limitations. A receipt's conclusion cannot exceed the scope and semantics of its supporting evidence. Domain: Idempotency contract.
- **INV-621-039:** Composite operations preserve each component's completed, pending, failed, compensated or unknown state. Privacy and least-disclosure constraints apply to provider payloads and receipts. Domain: Idempotency contract.
- **INV-621-040:** Duplicate detection must distinguish same logical intent from two intentionally identical requests. All downstream consumers receive explicit restrictions, expiry and revalidation triggers. Domain: Idempotency contract.

### INV-621-041–INV-621-050 — Dispatch evidence

- **INV-621-041:** Every assessment pins the exact canonical logical-operation identity, owner and revision; missing identity yields UNKNOWN. No wall-clock timestamp alone establishes causal order or attempt sequence. Domain: Dispatch evidence.
- **INV-621-042:** Intent, attempt, dispatch, delivery, acceptance, execution, effect and observation remain separate typed facts. Unknown evidence remains explicit and cannot be promoted by optimistic defaulting. Domain: Dispatch evidence.
- **INV-621-043:** An attempt is never silently merged with another attempt; causal links require explicit evidence. Owner-native statuses are preserved with source and version references. Domain: Dispatch evidence.
- **INV-621-044:** Idempotency claims include endpoint, operation, caller/key scope, payload rule, retention and contract revision. A new assessment revision preserves every prior assessment and its evidence basis. Domain: Dispatch evidence.
- **INV-621-045:** A timeout or lost response after possible dispatch never proves that the operation was not applied. No operation may mutate a provider, dispatch a request or schedule a retry through this contract. Domain: Dispatch evidence.
- **INV-621-046:** Provider acceptance or queueing is not execution completion unless the endpoint contract explicitly says so. Authorization is evaluated independently from technical retry safety. Domain: Dispatch evidence.
- **INV-621-047:** Terminal execution state is accepted only from evidence whose semantics cover the declared operation. Late evidence changes current knowledge but never rewrites the historical event. Domain: Dispatch evidence.
- **INV-621-048:** Postcondition observations include target, scope, source, observation time, freshness and limitations. A receipt's conclusion cannot exceed the scope and semantics of its supporting evidence. Domain: Dispatch evidence.
- **INV-621-049:** Composite operations preserve each component's completed, pending, failed, compensated or unknown state. Privacy and least-disclosure constraints apply to provider payloads and receipts. Domain: Dispatch evidence.
- **INV-621-050:** Duplicate detection must distinguish same logical intent from two intentionally identical requests. All downstream consumers receive explicit restrictions, expiry and revalidation triggers. Domain: Dispatch evidence.

### INV-621-051–INV-621-060 — Acceptance semantics

- **INV-621-051:** Every assessment pins the exact canonical logical-operation identity, owner and revision; missing identity yields UNKNOWN. No wall-clock timestamp alone establishes causal order or attempt sequence. Domain: Acceptance semantics.
- **INV-621-052:** Intent, attempt, dispatch, delivery, acceptance, execution, effect and observation remain separate typed facts. Unknown evidence remains explicit and cannot be promoted by optimistic defaulting. Domain: Acceptance semantics.
- **INV-621-053:** An attempt is never silently merged with another attempt; causal links require explicit evidence. Owner-native statuses are preserved with source and version references. Domain: Acceptance semantics.
- **INV-621-054:** Idempotency claims include endpoint, operation, caller/key scope, payload rule, retention and contract revision. A new assessment revision preserves every prior assessment and its evidence basis. Domain: Acceptance semantics.
- **INV-621-055:** A timeout or lost response after possible dispatch never proves that the operation was not applied. No operation may mutate a provider, dispatch a request or schedule a retry through this contract. Domain: Acceptance semantics.
- **INV-621-056:** Provider acceptance or queueing is not execution completion unless the endpoint contract explicitly says so. Authorization is evaluated independently from technical retry safety. Domain: Acceptance semantics.
- **INV-621-057:** Terminal execution state is accepted only from evidence whose semantics cover the declared operation. Late evidence changes current knowledge but never rewrites the historical event. Domain: Acceptance semantics.
- **INV-621-058:** Postcondition observations include target, scope, source, observation time, freshness and limitations. A receipt's conclusion cannot exceed the scope and semantics of its supporting evidence. Domain: Acceptance semantics.
- **INV-621-059:** Composite operations preserve each component's completed, pending, failed, compensated or unknown state. Privacy and least-disclosure constraints apply to provider payloads and receipts. Domain: Acceptance semantics.
- **INV-621-060:** Duplicate detection must distinguish same logical intent from two intentionally identical requests. All downstream consumers receive explicit restrictions, expiry and revalidation triggers. Domain: Acceptance semantics.

### INV-621-061–INV-621-070 — Execution terminality

- **INV-621-061:** Every assessment pins the exact canonical logical-operation identity, owner and revision; missing identity yields UNKNOWN. No wall-clock timestamp alone establishes causal order or attempt sequence. Domain: Execution terminality.
- **INV-621-062:** Intent, attempt, dispatch, delivery, acceptance, execution, effect and observation remain separate typed facts. Unknown evidence remains explicit and cannot be promoted by optimistic defaulting. Domain: Execution terminality.
- **INV-621-063:** An attempt is never silently merged with another attempt; causal links require explicit evidence. Owner-native statuses are preserved with source and version references. Domain: Execution terminality.
- **INV-621-064:** Idempotency claims include endpoint, operation, caller/key scope, payload rule, retention and contract revision. A new assessment revision preserves every prior assessment and its evidence basis. Domain: Execution terminality.
- **INV-621-065:** A timeout or lost response after possible dispatch never proves that the operation was not applied. No operation may mutate a provider, dispatch a request or schedule a retry through this contract. Domain: Execution terminality.
- **INV-621-066:** Provider acceptance or queueing is not execution completion unless the endpoint contract explicitly says so. Authorization is evaluated independently from technical retry safety. Domain: Execution terminality.
- **INV-621-067:** Terminal execution state is accepted only from evidence whose semantics cover the declared operation. Late evidence changes current knowledge but never rewrites the historical event. Domain: Execution terminality.
- **INV-621-068:** Postcondition observations include target, scope, source, observation time, freshness and limitations. A receipt's conclusion cannot exceed the scope and semantics of its supporting evidence. Domain: Execution terminality.
- **INV-621-069:** Composite operations preserve each component's completed, pending, failed, compensated or unknown state. Privacy and least-disclosure constraints apply to provider payloads and receipts. Domain: Execution terminality.
- **INV-621-070:** Duplicate detection must distinguish same logical intent from two intentionally identical requests. All downstream consumers receive explicit restrictions, expiry and revalidation triggers. Domain: Execution terminality.

### INV-621-071–INV-621-080 — Postcondition evidence

- **INV-621-071:** Every assessment pins the exact canonical logical-operation identity, owner and revision; missing identity yields UNKNOWN. No wall-clock timestamp alone establishes causal order or attempt sequence. Domain: Postcondition evidence.
- **INV-621-072:** Intent, attempt, dispatch, delivery, acceptance, execution, effect and observation remain separate typed facts. Unknown evidence remains explicit and cannot be promoted by optimistic defaulting. Domain: Postcondition evidence.
- **INV-621-073:** An attempt is never silently merged with another attempt; causal links require explicit evidence. Owner-native statuses are preserved with source and version references. Domain: Postcondition evidence.
- **INV-621-074:** Idempotency claims include endpoint, operation, caller/key scope, payload rule, retention and contract revision. A new assessment revision preserves every prior assessment and its evidence basis. Domain: Postcondition evidence.
- **INV-621-075:** A timeout or lost response after possible dispatch never proves that the operation was not applied. No operation may mutate a provider, dispatch a request or schedule a retry through this contract. Domain: Postcondition evidence.
- **INV-621-076:** Provider acceptance or queueing is not execution completion unless the endpoint contract explicitly says so. Authorization is evaluated independently from technical retry safety. Domain: Postcondition evidence.
- **INV-621-077:** Terminal execution state is accepted only from evidence whose semantics cover the declared operation. Late evidence changes current knowledge but never rewrites the historical event. Domain: Postcondition evidence.
- **INV-621-078:** Postcondition observations include target, scope, source, observation time, freshness and limitations. A receipt's conclusion cannot exceed the scope and semantics of its supporting evidence. Domain: Postcondition evidence.
- **INV-621-079:** Composite operations preserve each component's completed, pending, failed, compensated or unknown state. Privacy and least-disclosure constraints apply to provider payloads and receipts. Domain: Postcondition evidence.
- **INV-621-080:** Duplicate detection must distinguish same logical intent from two intentionally identical requests. All downstream consumers receive explicit restrictions, expiry and revalidation triggers. Domain: Postcondition evidence.

### INV-621-081–INV-621-090 — Partial effects

- **INV-621-081:** Every assessment pins the exact canonical logical-operation identity, owner and revision; missing identity yields UNKNOWN. No wall-clock timestamp alone establishes causal order or attempt sequence. Domain: Partial effects.
- **INV-621-082:** Intent, attempt, dispatch, delivery, acceptance, execution, effect and observation remain separate typed facts. Unknown evidence remains explicit and cannot be promoted by optimistic defaulting. Domain: Partial effects.
- **INV-621-083:** An attempt is never silently merged with another attempt; causal links require explicit evidence. Owner-native statuses are preserved with source and version references. Domain: Partial effects.
- **INV-621-084:** Idempotency claims include endpoint, operation, caller/key scope, payload rule, retention and contract revision. A new assessment revision preserves every prior assessment and its evidence basis. Domain: Partial effects.
- **INV-621-085:** A timeout or lost response after possible dispatch never proves that the operation was not applied. No operation may mutate a provider, dispatch a request or schedule a retry through this contract. Domain: Partial effects.
- **INV-621-086:** Provider acceptance or queueing is not execution completion unless the endpoint contract explicitly says so. Authorization is evaluated independently from technical retry safety. Domain: Partial effects.
- **INV-621-087:** Terminal execution state is accepted only from evidence whose semantics cover the declared operation. Late evidence changes current knowledge but never rewrites the historical event. Domain: Partial effects.
- **INV-621-088:** Postcondition observations include target, scope, source, observation time, freshness and limitations. A receipt's conclusion cannot exceed the scope and semantics of its supporting evidence. Domain: Partial effects.
- **INV-621-089:** Composite operations preserve each component's completed, pending, failed, compensated or unknown state. Privacy and least-disclosure constraints apply to provider payloads and receipts. Domain: Partial effects.
- **INV-621-090:** Duplicate detection must distinguish same logical intent from two intentionally identical requests. All downstream consumers receive explicit restrictions, expiry and revalidation triggers. Domain: Partial effects.

### INV-621-091–INV-621-100 — Duplicate detection

- **INV-621-091:** Every assessment pins the exact canonical logical-operation identity, owner and revision; missing identity yields UNKNOWN. No wall-clock timestamp alone establishes causal order or attempt sequence. Domain: Duplicate detection.
- **INV-621-092:** Intent, attempt, dispatch, delivery, acceptance, execution, effect and observation remain separate typed facts. Unknown evidence remains explicit and cannot be promoted by optimistic defaulting. Domain: Duplicate detection.
- **INV-621-093:** An attempt is never silently merged with another attempt; causal links require explicit evidence. Owner-native statuses are preserved with source and version references. Domain: Duplicate detection.
- **INV-621-094:** Idempotency claims include endpoint, operation, caller/key scope, payload rule, retention and contract revision. A new assessment revision preserves every prior assessment and its evidence basis. Domain: Duplicate detection.
- **INV-621-095:** A timeout or lost response after possible dispatch never proves that the operation was not applied. No operation may mutate a provider, dispatch a request or schedule a retry through this contract. Domain: Duplicate detection.
- **INV-621-096:** Provider acceptance or queueing is not execution completion unless the endpoint contract explicitly says so. Authorization is evaluated independently from technical retry safety. Domain: Duplicate detection.
- **INV-621-097:** Terminal execution state is accepted only from evidence whose semantics cover the declared operation. Late evidence changes current knowledge but never rewrites the historical event. Domain: Duplicate detection.
- **INV-621-098:** Postcondition observations include target, scope, source, observation time, freshness and limitations. A receipt's conclusion cannot exceed the scope and semantics of its supporting evidence. Domain: Duplicate detection.
- **INV-621-099:** Composite operations preserve each component's completed, pending, failed, compensated or unknown state. Privacy and least-disclosure constraints apply to provider payloads and receipts. Domain: Duplicate detection.
- **INV-621-100:** Duplicate detection must distinguish same logical intent from two intentionally identical requests. All downstream consumers receive explicit restrictions, expiry and revalidation triggers. Domain: Duplicate detection.

### INV-621-101–INV-621-110 — Late arrival

- **INV-621-101:** Every assessment pins the exact canonical logical-operation identity, owner and revision; missing identity yields UNKNOWN. No wall-clock timestamp alone establishes causal order or attempt sequence. Domain: Late arrival.
- **INV-621-102:** Intent, attempt, dispatch, delivery, acceptance, execution, effect and observation remain separate typed facts. Unknown evidence remains explicit and cannot be promoted by optimistic defaulting. Domain: Late arrival.
- **INV-621-103:** An attempt is never silently merged with another attempt; causal links require explicit evidence. Owner-native statuses are preserved with source and version references. Domain: Late arrival.
- **INV-621-104:** Idempotency claims include endpoint, operation, caller/key scope, payload rule, retention and contract revision. A new assessment revision preserves every prior assessment and its evidence basis. Domain: Late arrival.
- **INV-621-105:** A timeout or lost response after possible dispatch never proves that the operation was not applied. No operation may mutate a provider, dispatch a request or schedule a retry through this contract. Domain: Late arrival.
- **INV-621-106:** Provider acceptance or queueing is not execution completion unless the endpoint contract explicitly says so. Authorization is evaluated independently from technical retry safety. Domain: Late arrival.
- **INV-621-107:** Terminal execution state is accepted only from evidence whose semantics cover the declared operation. Late evidence changes current knowledge but never rewrites the historical event. Domain: Late arrival.
- **INV-621-108:** Postcondition observations include target, scope, source, observation time, freshness and limitations. A receipt's conclusion cannot exceed the scope and semantics of its supporting evidence. Domain: Late arrival.
- **INV-621-109:** Composite operations preserve each component's completed, pending, failed, compensated or unknown state. Privacy and least-disclosure constraints apply to provider payloads and receipts. Domain: Late arrival.
- **INV-621-110:** Duplicate detection must distinguish same logical intent from two intentionally identical requests. All downstream consumers receive explicit restrictions, expiry and revalidation triggers. Domain: Late arrival.

### INV-621-111–INV-621-120 — Cancellation

- **INV-621-111:** Every assessment pins the exact canonical logical-operation identity, owner and revision; missing identity yields UNKNOWN. No wall-clock timestamp alone establishes causal order or attempt sequence. Domain: Cancellation.
- **INV-621-112:** Intent, attempt, dispatch, delivery, acceptance, execution, effect and observation remain separate typed facts. Unknown evidence remains explicit and cannot be promoted by optimistic defaulting. Domain: Cancellation.
- **INV-621-113:** An attempt is never silently merged with another attempt; causal links require explicit evidence. Owner-native statuses are preserved with source and version references. Domain: Cancellation.
- **INV-621-114:** Idempotency claims include endpoint, operation, caller/key scope, payload rule, retention and contract revision. A new assessment revision preserves every prior assessment and its evidence basis. Domain: Cancellation.
- **INV-621-115:** A timeout or lost response after possible dispatch never proves that the operation was not applied. No operation may mutate a provider, dispatch a request or schedule a retry through this contract. Domain: Cancellation.
- **INV-621-116:** Provider acceptance or queueing is not execution completion unless the endpoint contract explicitly says so. Authorization is evaluated independently from technical retry safety. Domain: Cancellation.
- **INV-621-117:** Terminal execution state is accepted only from evidence whose semantics cover the declared operation. Late evidence changes current knowledge but never rewrites the historical event. Domain: Cancellation.
- **INV-621-118:** Postcondition observations include target, scope, source, observation time, freshness and limitations. A receipt's conclusion cannot exceed the scope and semantics of its supporting evidence. Domain: Cancellation.
- **INV-621-119:** Composite operations preserve each component's completed, pending, failed, compensated or unknown state. Privacy and least-disclosure constraints apply to provider payloads and receipts. Domain: Cancellation.
- **INV-621-120:** Duplicate detection must distinguish same logical intent from two intentionally identical requests. All downstream consumers receive explicit restrictions, expiry and revalidation triggers. Domain: Cancellation.

### INV-621-121–INV-621-130 — Compensation

- **INV-621-121:** Every assessment pins the exact canonical logical-operation identity, owner and revision; missing identity yields UNKNOWN. No wall-clock timestamp alone establishes causal order or attempt sequence. Domain: Compensation.
- **INV-621-122:** Intent, attempt, dispatch, delivery, acceptance, execution, effect and observation remain separate typed facts. Unknown evidence remains explicit and cannot be promoted by optimistic defaulting. Domain: Compensation.
- **INV-621-123:** An attempt is never silently merged with another attempt; causal links require explicit evidence. Owner-native statuses are preserved with source and version references. Domain: Compensation.
- **INV-621-124:** Idempotency claims include endpoint, operation, caller/key scope, payload rule, retention and contract revision. A new assessment revision preserves every prior assessment and its evidence basis. Domain: Compensation.
- **INV-621-125:** A timeout or lost response after possible dispatch never proves that the operation was not applied. No operation may mutate a provider, dispatch a request or schedule a retry through this contract. Domain: Compensation.
- **INV-621-126:** Provider acceptance or queueing is not execution completion unless the endpoint contract explicitly says so. Authorization is evaluated independently from technical retry safety. Domain: Compensation.
- **INV-621-127:** Terminal execution state is accepted only from evidence whose semantics cover the declared operation. Late evidence changes current knowledge but never rewrites the historical event. Domain: Compensation.
- **INV-621-128:** Postcondition observations include target, scope, source, observation time, freshness and limitations. A receipt's conclusion cannot exceed the scope and semantics of its supporting evidence. Domain: Compensation.
- **INV-621-129:** Composite operations preserve each component's completed, pending, failed, compensated or unknown state. Privacy and least-disclosure constraints apply to provider payloads and receipts. Domain: Compensation.
- **INV-621-130:** Duplicate detection must distinguish same logical intent from two intentionally identical requests. All downstream consumers receive explicit restrictions, expiry and revalidation triggers. Domain: Compensation.

### INV-621-131–INV-621-140 — Retry safety

- **INV-621-131:** Every assessment pins the exact canonical logical-operation identity, owner and revision; missing identity yields UNKNOWN. No wall-clock timestamp alone establishes causal order or attempt sequence. Domain: Retry safety.
- **INV-621-132:** Intent, attempt, dispatch, delivery, acceptance, execution, effect and observation remain separate typed facts. Unknown evidence remains explicit and cannot be promoted by optimistic defaulting. Domain: Retry safety.
- **INV-621-133:** An attempt is never silently merged with another attempt; causal links require explicit evidence. Owner-native statuses are preserved with source and version references. Domain: Retry safety.
- **INV-621-134:** Idempotency claims include endpoint, operation, caller/key scope, payload rule, retention and contract revision. A new assessment revision preserves every prior assessment and its evidence basis. Domain: Retry safety.
- **INV-621-135:** A timeout or lost response after possible dispatch never proves that the operation was not applied. No operation may mutate a provider, dispatch a request or schedule a retry through this contract. Domain: Retry safety.
- **INV-621-136:** Provider acceptance or queueing is not execution completion unless the endpoint contract explicitly says so. Authorization is evaluated independently from technical retry safety. Domain: Retry safety.
- **INV-621-137:** Terminal execution state is accepted only from evidence whose semantics cover the declared operation. Late evidence changes current knowledge but never rewrites the historical event. Domain: Retry safety.
- **INV-621-138:** Postcondition observations include target, scope, source, observation time, freshness and limitations. A receipt's conclusion cannot exceed the scope and semantics of its supporting evidence. Domain: Retry safety.
- **INV-621-139:** Composite operations preserve each component's completed, pending, failed, compensated or unknown state. Privacy and least-disclosure constraints apply to provider payloads and receipts. Domain: Retry safety.
- **INV-621-140:** Duplicate detection must distinguish same logical intent from two intentionally identical requests. All downstream consumers receive explicit restrictions, expiry and revalidation triggers. Domain: Retry safety.

### INV-621-141–INV-621-150 — Key lifecycle

- **INV-621-141:** Every assessment pins the exact canonical logical-operation identity, owner and revision; missing identity yields UNKNOWN. No wall-clock timestamp alone establishes causal order or attempt sequence. Domain: Key lifecycle.
- **INV-621-142:** Intent, attempt, dispatch, delivery, acceptance, execution, effect and observation remain separate typed facts. Unknown evidence remains explicit and cannot be promoted by optimistic defaulting. Domain: Key lifecycle.
- **INV-621-143:** An attempt is never silently merged with another attempt; causal links require explicit evidence. Owner-native statuses are preserved with source and version references. Domain: Key lifecycle.
- **INV-621-144:** Idempotency claims include endpoint, operation, caller/key scope, payload rule, retention and contract revision. A new assessment revision preserves every prior assessment and its evidence basis. Domain: Key lifecycle.
- **INV-621-145:** A timeout or lost response after possible dispatch never proves that the operation was not applied. No operation may mutate a provider, dispatch a request or schedule a retry through this contract. Domain: Key lifecycle.
- **INV-621-146:** Provider acceptance or queueing is not execution completion unless the endpoint contract explicitly says so. Authorization is evaluated independently from technical retry safety. Domain: Key lifecycle.
- **INV-621-147:** Terminal execution state is accepted only from evidence whose semantics cover the declared operation. Late evidence changes current knowledge but never rewrites the historical event. Domain: Key lifecycle.
- **INV-621-148:** Postcondition observations include target, scope, source, observation time, freshness and limitations. A receipt's conclusion cannot exceed the scope and semantics of its supporting evidence. Domain: Key lifecycle.
- **INV-621-149:** Composite operations preserve each component's completed, pending, failed, compensated or unknown state. Privacy and least-disclosure constraints apply to provider payloads and receipts. Domain: Key lifecycle.
- **INV-621-150:** Duplicate detection must distinguish same logical intent from two intentionally identical requests. All downstream consumers receive explicit restrictions, expiry and revalidation triggers. Domain: Key lifecycle.

### INV-621-151–INV-621-160 — Payload drift

- **INV-621-151:** Every assessment pins the exact canonical logical-operation identity, owner and revision; missing identity yields UNKNOWN. No wall-clock timestamp alone establishes causal order or attempt sequence. Domain: Payload drift.
- **INV-621-152:** Intent, attempt, dispatch, delivery, acceptance, execution, effect and observation remain separate typed facts. Unknown evidence remains explicit and cannot be promoted by optimistic defaulting. Domain: Payload drift.
- **INV-621-153:** An attempt is never silently merged with another attempt; causal links require explicit evidence. Owner-native statuses are preserved with source and version references. Domain: Payload drift.
- **INV-621-154:** Idempotency claims include endpoint, operation, caller/key scope, payload rule, retention and contract revision. A new assessment revision preserves every prior assessment and its evidence basis. Domain: Payload drift.
- **INV-621-155:** A timeout or lost response after possible dispatch never proves that the operation was not applied. No operation may mutate a provider, dispatch a request or schedule a retry through this contract. Domain: Payload drift.
- **INV-621-156:** Provider acceptance or queueing is not execution completion unless the endpoint contract explicitly says so. Authorization is evaluated independently from technical retry safety. Domain: Payload drift.
- **INV-621-157:** Terminal execution state is accepted only from evidence whose semantics cover the declared operation. Late evidence changes current knowledge but never rewrites the historical event. Domain: Payload drift.
- **INV-621-158:** Postcondition observations include target, scope, source, observation time, freshness and limitations. A receipt's conclusion cannot exceed the scope and semantics of its supporting evidence. Domain: Payload drift.
- **INV-621-159:** Composite operations preserve each component's completed, pending, failed, compensated or unknown state. Privacy and least-disclosure constraints apply to provider payloads and receipts. Domain: Payload drift.
- **INV-621-160:** Duplicate detection must distinguish same logical intent from two intentionally identical requests. All downstream consumers receive explicit restrictions, expiry and revalidation triggers. Domain: Payload drift.

### INV-621-161–INV-621-170 — Authorization continuity

- **INV-621-161:** Every assessment pins the exact canonical logical-operation identity, owner and revision; missing identity yields UNKNOWN. No wall-clock timestamp alone establishes causal order or attempt sequence. Domain: Authorization continuity.
- **INV-621-162:** Intent, attempt, dispatch, delivery, acceptance, execution, effect and observation remain separate typed facts. Unknown evidence remains explicit and cannot be promoted by optimistic defaulting. Domain: Authorization continuity.
- **INV-621-163:** An attempt is never silently merged with another attempt; causal links require explicit evidence. Owner-native statuses are preserved with source and version references. Domain: Authorization continuity.
- **INV-621-164:** Idempotency claims include endpoint, operation, caller/key scope, payload rule, retention and contract revision. A new assessment revision preserves every prior assessment and its evidence basis. Domain: Authorization continuity.
- **INV-621-165:** A timeout or lost response after possible dispatch never proves that the operation was not applied. No operation may mutate a provider, dispatch a request or schedule a retry through this contract. Domain: Authorization continuity.
- **INV-621-166:** Provider acceptance or queueing is not execution completion unless the endpoint contract explicitly says so. Authorization is evaluated independently from technical retry safety. Domain: Authorization continuity.
- **INV-621-167:** Terminal execution state is accepted only from evidence whose semantics cover the declared operation. Late evidence changes current knowledge but never rewrites the historical event. Domain: Authorization continuity.
- **INV-621-168:** Postcondition observations include target, scope, source, observation time, freshness and limitations. A receipt's conclusion cannot exceed the scope and semantics of its supporting evidence. Domain: Authorization continuity.
- **INV-621-169:** Composite operations preserve each component's completed, pending, failed, compensated or unknown state. Privacy and least-disclosure constraints apply to provider payloads and receipts. Domain: Authorization continuity.
- **INV-621-170:** Duplicate detection must distinguish same logical intent from two intentionally identical requests. All downstream consumers receive explicit restrictions, expiry and revalidation triggers. Domain: Authorization continuity.

### INV-621-171–INV-621-180 — Temporal validity

- **INV-621-171:** Every assessment pins the exact canonical logical-operation identity, owner and revision; missing identity yields UNKNOWN. No wall-clock timestamp alone establishes causal order or attempt sequence. Domain: Temporal validity.
- **INV-621-172:** Intent, attempt, dispatch, delivery, acceptance, execution, effect and observation remain separate typed facts. Unknown evidence remains explicit and cannot be promoted by optimistic defaulting. Domain: Temporal validity.
- **INV-621-173:** An attempt is never silently merged with another attempt; causal links require explicit evidence. Owner-native statuses are preserved with source and version references. Domain: Temporal validity.
- **INV-621-174:** Idempotency claims include endpoint, operation, caller/key scope, payload rule, retention and contract revision. A new assessment revision preserves every prior assessment and its evidence basis. Domain: Temporal validity.
- **INV-621-175:** A timeout or lost response after possible dispatch never proves that the operation was not applied. No operation may mutate a provider, dispatch a request or schedule a retry through this contract. Domain: Temporal validity.
- **INV-621-176:** Provider acceptance or queueing is not execution completion unless the endpoint contract explicitly says so. Authorization is evaluated independently from technical retry safety. Domain: Temporal validity.
- **INV-621-177:** Terminal execution state is accepted only from evidence whose semantics cover the declared operation. Late evidence changes current knowledge but never rewrites the historical event. Domain: Temporal validity.
- **INV-621-178:** Postcondition observations include target, scope, source, observation time, freshness and limitations. A receipt's conclusion cannot exceed the scope and semantics of its supporting evidence. Domain: Temporal validity.
- **INV-621-179:** Composite operations preserve each component's completed, pending, failed, compensated or unknown state. Privacy and least-disclosure constraints apply to provider payloads and receipts. Domain: Temporal validity.
- **INV-621-180:** Duplicate detection must distinguish same logical intent from two intentionally identical requests. All downstream consumers receive explicit restrictions, expiry and revalidation triggers. Domain: Temporal validity.

### INV-621-181–INV-621-190 — Concurrent state drift

- **INV-621-181:** Every assessment pins the exact canonical logical-operation identity, owner and revision; missing identity yields UNKNOWN. No wall-clock timestamp alone establishes causal order or attempt sequence. Domain: Concurrent state drift.
- **INV-621-182:** Intent, attempt, dispatch, delivery, acceptance, execution, effect and observation remain separate typed facts. Unknown evidence remains explicit and cannot be promoted by optimistic defaulting. Domain: Concurrent state drift.
- **INV-621-183:** An attempt is never silently merged with another attempt; causal links require explicit evidence. Owner-native statuses are preserved with source and version references. Domain: Concurrent state drift.
- **INV-621-184:** Idempotency claims include endpoint, operation, caller/key scope, payload rule, retention and contract revision. A new assessment revision preserves every prior assessment and its evidence basis. Domain: Concurrent state drift.
- **INV-621-185:** A timeout or lost response after possible dispatch never proves that the operation was not applied. No operation may mutate a provider, dispatch a request or schedule a retry through this contract. Domain: Concurrent state drift.
- **INV-621-186:** Provider acceptance or queueing is not execution completion unless the endpoint contract explicitly says so. Authorization is evaluated independently from technical retry safety. Domain: Concurrent state drift.
- **INV-621-187:** Terminal execution state is accepted only from evidence whose semantics cover the declared operation. Late evidence changes current knowledge but never rewrites the historical event. Domain: Concurrent state drift.
- **INV-621-188:** Postcondition observations include target, scope, source, observation time, freshness and limitations. A receipt's conclusion cannot exceed the scope and semantics of its supporting evidence. Domain: Concurrent state drift.
- **INV-621-189:** Composite operations preserve each component's completed, pending, failed, compensated or unknown state. Privacy and least-disclosure constraints apply to provider payloads and receipts. Domain: Concurrent state drift.
- **INV-621-190:** Duplicate detection must distinguish same logical intent from two intentionally identical requests. All downstream consumers receive explicit restrictions, expiry and revalidation triggers. Domain: Concurrent state drift.

### INV-621-191–INV-621-200 — Provider query bounds

- **INV-621-191:** Every assessment pins the exact canonical logical-operation identity, owner and revision; missing identity yields UNKNOWN. No wall-clock timestamp alone establishes causal order or attempt sequence. Domain: Provider query bounds.
- **INV-621-192:** Intent, attempt, dispatch, delivery, acceptance, execution, effect and observation remain separate typed facts. Unknown evidence remains explicit and cannot be promoted by optimistic defaulting. Domain: Provider query bounds.
- **INV-621-193:** An attempt is never silently merged with another attempt; causal links require explicit evidence. Owner-native statuses are preserved with source and version references. Domain: Provider query bounds.
- **INV-621-194:** Idempotency claims include endpoint, operation, caller/key scope, payload rule, retention and contract revision. A new assessment revision preserves every prior assessment and its evidence basis. Domain: Provider query bounds.
- **INV-621-195:** A timeout or lost response after possible dispatch never proves that the operation was not applied. No operation may mutate a provider, dispatch a request or schedule a retry through this contract. Domain: Provider query bounds.
- **INV-621-196:** Provider acceptance or queueing is not execution completion unless the endpoint contract explicitly says so. Authorization is evaluated independently from technical retry safety. Domain: Provider query bounds.
- **INV-621-197:** Terminal execution state is accepted only from evidence whose semantics cover the declared operation. Late evidence changes current knowledge but never rewrites the historical event. Domain: Provider query bounds.
- **INV-621-198:** Postcondition observations include target, scope, source, observation time, freshness and limitations. A receipt's conclusion cannot exceed the scope and semantics of its supporting evidence. Domain: Provider query bounds.
- **INV-621-199:** Composite operations preserve each component's completed, pending, failed, compensated or unknown state. Privacy and least-disclosure constraints apply to provider payloads and receipts. Domain: Provider query bounds.
- **INV-621-200:** Duplicate detection must distinguish same logical intent from two intentionally identical requests. All downstream consumers receive explicit restrictions, expiry and revalidation triggers. Domain: Provider query bounds.

### INV-621-201–INV-621-210 — Owner evidence semantics

- **INV-621-201:** Every assessment pins the exact canonical logical-operation identity, owner and revision; missing identity yields UNKNOWN. No wall-clock timestamp alone establishes causal order or attempt sequence. Domain: Owner evidence semantics.
- **INV-621-202:** Intent, attempt, dispatch, delivery, acceptance, execution, effect and observation remain separate typed facts. Unknown evidence remains explicit and cannot be promoted by optimistic defaulting. Domain: Owner evidence semantics.
- **INV-621-203:** An attempt is never silently merged with another attempt; causal links require explicit evidence. Owner-native statuses are preserved with source and version references. Domain: Owner evidence semantics.
- **INV-621-204:** Idempotency claims include endpoint, operation, caller/key scope, payload rule, retention and contract revision. A new assessment revision preserves every prior assessment and its evidence basis. Domain: Owner evidence semantics.
- **INV-621-205:** A timeout or lost response after possible dispatch never proves that the operation was not applied. No operation may mutate a provider, dispatch a request or schedule a retry through this contract. Domain: Owner evidence semantics.
- **INV-621-206:** Provider acceptance or queueing is not execution completion unless the endpoint contract explicitly says so. Authorization is evaluated independently from technical retry safety. Domain: Owner evidence semantics.
- **INV-621-207:** Terminal execution state is accepted only from evidence whose semantics cover the declared operation. Late evidence changes current knowledge but never rewrites the historical event. Domain: Owner evidence semantics.
- **INV-621-208:** Postcondition observations include target, scope, source, observation time, freshness and limitations. A receipt's conclusion cannot exceed the scope and semantics of its supporting evidence. Domain: Owner evidence semantics.
- **INV-621-209:** Composite operations preserve each component's completed, pending, failed, compensated or unknown state. Privacy and least-disclosure constraints apply to provider payloads and receipts. Domain: Owner evidence semantics.
- **INV-621-210:** Duplicate detection must distinguish same logical intent from two intentionally identical requests. All downstream consumers receive explicit restrictions, expiry and revalidation triggers. Domain: Owner evidence semantics.

### INV-621-211–INV-621-220 — Disposition integrity

- **INV-621-211:** Every assessment pins the exact canonical logical-operation identity, owner and revision; missing identity yields UNKNOWN. No wall-clock timestamp alone establishes causal order or attempt sequence. Domain: Disposition integrity.
- **INV-621-212:** Intent, attempt, dispatch, delivery, acceptance, execution, effect and observation remain separate typed facts. Unknown evidence remains explicit and cannot be promoted by optimistic defaulting. Domain: Disposition integrity.
- **INV-621-213:** An attempt is never silently merged with another attempt; causal links require explicit evidence. Owner-native statuses are preserved with source and version references. Domain: Disposition integrity.
- **INV-621-214:** Idempotency claims include endpoint, operation, caller/key scope, payload rule, retention and contract revision. A new assessment revision preserves every prior assessment and its evidence basis. Domain: Disposition integrity.
- **INV-621-215:** A timeout or lost response after possible dispatch never proves that the operation was not applied. No operation may mutate a provider, dispatch a request or schedule a retry through this contract. Domain: Disposition integrity.
- **INV-621-216:** Provider acceptance or queueing is not execution completion unless the endpoint contract explicitly says so. Authorization is evaluated independently from technical retry safety. Domain: Disposition integrity.
- **INV-621-217:** Terminal execution state is accepted only from evidence whose semantics cover the declared operation. Late evidence changes current knowledge but never rewrites the historical event. Domain: Disposition integrity.
- **INV-621-218:** Postcondition observations include target, scope, source, observation time, freshness and limitations. A receipt's conclusion cannot exceed the scope and semantics of its supporting evidence. Domain: Disposition integrity.
- **INV-621-219:** Composite operations preserve each component's completed, pending, failed, compensated or unknown state. Privacy and least-disclosure constraints apply to provider payloads and receipts. Domain: Disposition integrity.
- **INV-621-220:** Duplicate detection must distinguish same logical intent from two intentionally identical requests. All downstream consumers receive explicit restrictions, expiry and revalidation triggers. Domain: Disposition integrity.

### INV-621-221–INV-621-230 — Retry receipt

- **INV-621-221:** Every assessment pins the exact canonical logical-operation identity, owner and revision; missing identity yields UNKNOWN. No wall-clock timestamp alone establishes causal order or attempt sequence. Domain: Retry receipt.
- **INV-621-222:** Intent, attempt, dispatch, delivery, acceptance, execution, effect and observation remain separate typed facts. Unknown evidence remains explicit and cannot be promoted by optimistic defaulting. Domain: Retry receipt.
- **INV-621-223:** An attempt is never silently merged with another attempt; causal links require explicit evidence. Owner-native statuses are preserved with source and version references. Domain: Retry receipt.
- **INV-621-224:** Idempotency claims include endpoint, operation, caller/key scope, payload rule, retention and contract revision. A new assessment revision preserves every prior assessment and its evidence basis. Domain: Retry receipt.
- **INV-621-225:** A timeout or lost response after possible dispatch never proves that the operation was not applied. No operation may mutate a provider, dispatch a request or schedule a retry through this contract. Domain: Retry receipt.
- **INV-621-226:** Provider acceptance or queueing is not execution completion unless the endpoint contract explicitly says so. Authorization is evaluated independently from technical retry safety. Domain: Retry receipt.
- **INV-621-227:** Terminal execution state is accepted only from evidence whose semantics cover the declared operation. Late evidence changes current knowledge but never rewrites the historical event. Domain: Retry receipt.
- **INV-621-228:** Postcondition observations include target, scope, source, observation time, freshness and limitations. A receipt's conclusion cannot exceed the scope and semantics of its supporting evidence. Domain: Retry receipt.
- **INV-621-229:** Composite operations preserve each component's completed, pending, failed, compensated or unknown state. Privacy and least-disclosure constraints apply to provider payloads and receipts. Domain: Retry receipt.
- **INV-621-230:** Duplicate detection must distinguish same logical intent from two intentionally identical requests. All downstream consumers receive explicit restrictions, expiry and revalidation triggers. Domain: Retry receipt.

### INV-621-231–INV-621-240 — Escalation

- **INV-621-231:** Every assessment pins the exact canonical logical-operation identity, owner and revision; missing identity yields UNKNOWN. No wall-clock timestamp alone establishes causal order or attempt sequence. Domain: Escalation.
- **INV-621-232:** Intent, attempt, dispatch, delivery, acceptance, execution, effect and observation remain separate typed facts. Unknown evidence remains explicit and cannot be promoted by optimistic defaulting. Domain: Escalation.
- **INV-621-233:** An attempt is never silently merged with another attempt; causal links require explicit evidence. Owner-native statuses are preserved with source and version references. Domain: Escalation.
- **INV-621-234:** Idempotency claims include endpoint, operation, caller/key scope, payload rule, retention and contract revision. A new assessment revision preserves every prior assessment and its evidence basis. Domain: Escalation.
- **INV-621-235:** A timeout or lost response after possible dispatch never proves that the operation was not applied. No operation may mutate a provider, dispatch a request or schedule a retry through this contract. Domain: Escalation.
- **INV-621-236:** Provider acceptance or queueing is not execution completion unless the endpoint contract explicitly says so. Authorization is evaluated independently from technical retry safety. Domain: Escalation.
- **INV-621-237:** Terminal execution state is accepted only from evidence whose semantics cover the declared operation. Late evidence changes current knowledge but never rewrites the historical event. Domain: Escalation.
- **INV-621-238:** Postcondition observations include target, scope, source, observation time, freshness and limitations. A receipt's conclusion cannot exceed the scope and semantics of its supporting evidence. Domain: Escalation.
- **INV-621-239:** Composite operations preserve each component's completed, pending, failed, compensated or unknown state. Privacy and least-disclosure constraints apply to provider payloads and receipts. Domain: Escalation.
- **INV-621-240:** Duplicate detection must distinguish same logical intent from two intentionally identical requests. All downstream consumers receive explicit restrictions, expiry and revalidation triggers. Domain: Escalation.

### INV-621-241–INV-621-250 — Consumer handoff

- **INV-621-241:** Every assessment pins the exact canonical logical-operation identity, owner and revision; missing identity yields UNKNOWN. No wall-clock timestamp alone establishes causal order or attempt sequence. Domain: Consumer handoff.
- **INV-621-242:** Intent, attempt, dispatch, delivery, acceptance, execution, effect and observation remain separate typed facts. Unknown evidence remains explicit and cannot be promoted by optimistic defaulting. Domain: Consumer handoff.
- **INV-621-243:** An attempt is never silently merged with another attempt; causal links require explicit evidence. Owner-native statuses are preserved with source and version references. Domain: Consumer handoff.
- **INV-621-244:** Idempotency claims include endpoint, operation, caller/key scope, payload rule, retention and contract revision. A new assessment revision preserves every prior assessment and its evidence basis. Domain: Consumer handoff.
- **INV-621-245:** A timeout or lost response after possible dispatch never proves that the operation was not applied. No operation may mutate a provider, dispatch a request or schedule a retry through this contract. Domain: Consumer handoff.
- **INV-621-246:** Provider acceptance or queueing is not execution completion unless the endpoint contract explicitly says so. Authorization is evaluated independently from technical retry safety. Domain: Consumer handoff.
- **INV-621-247:** Terminal execution state is accepted only from evidence whose semantics cover the declared operation. Late evidence changes current knowledge but never rewrites the historical event. Domain: Consumer handoff.
- **INV-621-248:** Postcondition observations include target, scope, source, observation time, freshness and limitations. A receipt's conclusion cannot exceed the scope and semantics of its supporting evidence. Domain: Consumer handoff.
- **INV-621-249:** Composite operations preserve each component's completed, pending, failed, compensated or unknown state. Privacy and least-disclosure constraints apply to provider payloads and receipts. Domain: Consumer handoff.
- **INV-621-250:** Duplicate detection must distinguish same logical intent from two intentionally identical requests. All downstream consumers receive explicit restrictions, expiry and revalidation triggers. Domain: Consumer handoff.

### INV-621-251–INV-621-260 — Assessment closure

- **INV-621-251:** Every assessment pins the exact canonical logical-operation identity, owner and revision; missing identity yields UNKNOWN. No wall-clock timestamp alone establishes causal order or attempt sequence. Domain: Assessment closure.
- **INV-621-252:** Intent, attempt, dispatch, delivery, acceptance, execution, effect and observation remain separate typed facts. Unknown evidence remains explicit and cannot be promoted by optimistic defaulting. Domain: Assessment closure.
- **INV-621-253:** An attempt is never silently merged with another attempt; causal links require explicit evidence. Owner-native statuses are preserved with source and version references. Domain: Assessment closure.
- **INV-621-254:** Idempotency claims include endpoint, operation, caller/key scope, payload rule, retention and contract revision. A new assessment revision preserves every prior assessment and its evidence basis. Domain: Assessment closure.
- **INV-621-255:** A timeout or lost response after possible dispatch never proves that the operation was not applied. No operation may mutate a provider, dispatch a request or schedule a retry through this contract. Domain: Assessment closure.
- **INV-621-256:** Provider acceptance or queueing is not execution completion unless the endpoint contract explicitly says so. Authorization is evaluated independently from technical retry safety. Domain: Assessment closure.
- **INV-621-257:** Terminal execution state is accepted only from evidence whose semantics cover the declared operation. Late evidence changes current knowledge but never rewrites the historical event. Domain: Assessment closure.
- **INV-621-258:** Postcondition observations include target, scope, source, observation time, freshness and limitations. A receipt's conclusion cannot exceed the scope and semantics of its supporting evidence. Domain: Assessment closure.
- **INV-621-259:** Composite operations preserve each component's completed, pending, failed, compensated or unknown state. Privacy and least-disclosure constraints apply to provider payloads and receipts. Domain: Assessment closure.
- **INV-621-260:** Duplicate detection must distinguish same logical intent from two intentionally identical requests. All downstream consumers receive explicit restrictions, expiry and revalidation triggers. Domain: Assessment closure.

## 2. Read-only projections

- **VIEW-621-01 — Operation identity and intent binding:** read-only projection over canonical owner references; includes exact revision, scope, freshness, provenance, uncertainty and unavailable fields. It has no write path and cannot execute, authorize, retry or close an external operation.
- **VIEW-621-02 — Attempt lineage and causal ordering:** read-only projection over canonical owner references; includes exact revision, scope, freshness, provenance, uncertainty and unavailable fields. It has no write path and cannot execute, authorize, retry or close an external operation.
- **VIEW-621-03 — Dispatch/delivery uncertainty:** read-only projection over canonical owner references; includes exact revision, scope, freshness, provenance, uncertainty and unavailable fields. It has no write path and cannot execute, authorize, retry or close an external operation.
- **VIEW-621-04 — Provider acceptance and queue status:** read-only projection over canonical owner references; includes exact revision, scope, freshness, provenance, uncertainty and unavailable fields. It has no write path and cannot execute, authorize, retry or close an external operation.
- **VIEW-621-05 — Execution terminality:** read-only projection over canonical owner references; includes exact revision, scope, freshness, provenance, uncertainty and unavailable fields. It has no write path and cannot execute, authorize, retry or close an external operation.
- **VIEW-621-06 — External postcondition freshness:** read-only projection over canonical owner references; includes exact revision, scope, freshness, provenance, uncertainty and unavailable fields. It has no write path and cannot execute, authorize, retry or close an external operation.
- **VIEW-621-07 — Endpoint idempotency contract scope:** read-only projection over canonical owner references; includes exact revision, scope, freshness, provenance, uncertainty and unavailable fields. It has no write path and cannot execute, authorize, retry or close an external operation.
- **VIEW-621-08 — Idempotency-key lifecycle:** read-only projection over canonical owner references; includes exact revision, scope, freshness, provenance, uncertainty and unavailable fields. It has no write path and cannot execute, authorize, retry or close an external operation.
- **VIEW-621-09 — Payload and semantic drift:** read-only projection over canonical owner references; includes exact revision, scope, freshness, provenance, uncertainty and unavailable fields. It has no write path and cannot execute, authorize, retry or close an external operation.
- **VIEW-621-10 — Duplicate versus distinct intent:** read-only projection over canonical owner references; includes exact revision, scope, freshness, provenance, uncertainty and unavailable fields. It has no write path and cannot execute, authorize, retry or close an external operation.
- **VIEW-621-11 — Late-arrival impact:** read-only projection over canonical owner references; includes exact revision, scope, freshness, provenance, uncertainty and unavailable fields. It has no write path and cannot execute, authorize, retry or close an external operation.
- **VIEW-621-12 — Partial-effect component matrix:** read-only projection over canonical owner references; includes exact revision, scope, freshness, provenance, uncertainty and unavailable fields. It has no write path and cannot execute, authorize, retry or close an external operation.
- **VIEW-621-13 — Cancellation effectiveness:** read-only projection over canonical owner references; includes exact revision, scope, freshness, provenance, uncertainty and unavailable fields. It has no write path and cannot execute, authorize, retry or close an external operation.
- **VIEW-621-14 — Compensation and residual divergence:** read-only projection over canonical owner references; includes exact revision, scope, freshness, provenance, uncertainty and unavailable fields. It has no write path and cannot execute, authorize, retry or close an external operation.
- **VIEW-621-15 — Authorization continuity:** read-only projection over canonical owner references; includes exact revision, scope, freshness, provenance, uncertainty and unavailable fields. It has no write path and cannot execute, authorize, retry or close an external operation.
- **VIEW-621-16 — Deadline and expiry admissibility:** read-only projection over canonical owner references; includes exact revision, scope, freshness, provenance, uncertainty and unavailable fields. It has no write path and cannot execute, authorize, retry or close an external operation.
- **VIEW-621-17 — Concurrent target-state drift:** read-only projection over canonical owner references; includes exact revision, scope, freshness, provenance, uncertainty and unavailable fields. It has no write path and cannot execute, authorize, retry or close an external operation.
- **VIEW-621-18 — Provider query capability and limits:** read-only projection over canonical owner references; includes exact revision, scope, freshness, provenance, uncertainty and unavailable fields. It has no write path and cannot execute, authorize, retry or close an external operation.
- **VIEW-621-19 — Cross-owner evidence revision vector:** read-only projection over canonical owner references; includes exact revision, scope, freshness, provenance, uncertainty and unavailable fields. It has no write path and cannot execute, authorize, retry or close an external operation.
- **VIEW-621-20 — Unknown and disputed interval register:** read-only projection over canonical owner references; includes exact revision, scope, freshness, provenance, uncertainty and unavailable fields. It has no write path and cannot execute, authorize, retry or close an external operation.
- **VIEW-621-21 — Operation Effect Reconciliation Assessment:** read-only projection over canonical owner references; includes exact revision, scope, freshness, provenance, uncertainty and unavailable fields. It has no write path and cannot execute, authorize, retry or close an external operation.
- **VIEW-621-22 — Retry-admissibility decision matrix:** read-only projection over canonical owner references; includes exact revision, scope, freshness, provenance, uncertainty and unavailable fields. It has no write path and cannot execute, authorize, retry or close an external operation.
- **VIEW-621-23 — Owner-routed discrepancy register:** read-only projection over canonical owner references; includes exact revision, scope, freshness, provenance, uncertainty and unavailable fields. It has no write path and cannot execute, authorize, retry or close an external operation.
- **VIEW-621-24 — Consumer-specific handoff restrictions:** read-only projection over canonical owner references; includes exact revision, scope, freshness, provenance, uncertainty and unavailable fields. It has no write path and cannot execute, authorize, retry or close an external operation.
- **VIEW-621-25 — Revalidation trigger projection:** read-only projection over canonical owner references; includes exact revision, scope, freshness, provenance, uncertainty and unavailable fields. It has no write path and cannot execute, authorize, retry or close an external operation.
- **VIEW-621-26 — Assessment history and closure state:** read-only projection over canonical owner references; includes exact revision, scope, freshness, provenance, uncertainty and unavailable fields. It has no write path and cannot execute, authorize, retry or close an external operation.

## 3. Global invariants

- No timeout-to-failure coercion.
- No blind retry of a materially consequential operation with unknown prior effect.
- No universal exactly-once claim.
- No payload-hash-only deduplication.
- No implicit authorization from idempotency.
- No assumption that cancellation stops in-flight work.
- No erasure of partial effects or compensation history.
- No mutation of canonical owner records by a read-only reconciliation projection.
