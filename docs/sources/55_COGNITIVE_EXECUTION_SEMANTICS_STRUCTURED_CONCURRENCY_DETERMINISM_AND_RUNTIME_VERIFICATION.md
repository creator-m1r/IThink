# Research 55 — Cognitive Execution Semantics, Structured Concurrency, Determinism & Runtime Verification

**Research ID:** 55  
**Related architecture:** AL-AR04-356 — End-to-End Cognitive Execution Semantics & Cross-Owner Conformance Audit  
**Status:** SOURCE_SYNTHESIS / ENGINEERING_TRANSFER_ONLY  
**Rule:** ITHINK_NO_SIMPLIFICATION = TRUE

---

## 1. Research question

How can a unified cognitive runtime specify the meaning of an end-to-end execution independently of any one scheduler, worker pool, state store, reasoning algorithm or language runtime? Which established ideas help verify lifecycle structure, event ordering, cancellation, failure propagation, deterministic replay and temporal properties without creating a second execution engine?

The research is used to design an assurance audit over existing IThink owners. It is not a claim that human cognition is a workflow engine or that a cognitive process can be fully represented by a finite state machine.

## 2. Source 1 — Formal workflow semantics using Event Calculus

**Nihan Kesim Cicekli & Ilyas Cicekli (2006).** *Formalizing the specification and execution of workflows using the event calculus.* Information Sciences, 176(15), 2227–2267.  
DOI: https://doi.org/10.1016/j.ins.2005.10.007  
Publisher: https://www.sciencedirect.com/science/article/pii/S0020025505003002

The paper formalizes workflow control flow with logical formulas and uses Event Calculus rules to define event detection, condition verification and activity scheduling. It addresses sequential and concurrent activities, conditional transitions and iteration.

**Engineering transfer:** an execution contract must distinguish events that occurred, conditions that became true, and activities that are thereby permitted. A workflow transition cannot be inferred merely because a task was requested or because a result arrived.

**Limit:** this is a formal workflow model, not a universal model of cognition; the paper's assumptions and execution model must not be silently generalized.

## 3. Source 2 — Structured concurrency

**Oracle, Java Core Libraries Developer Guide 26 (accessed 2026-12-22).** *Structured Concurrency.*  
https://docs.oracle.com/en/java/javase/26/core/structured-concurrency.html

The guide describes groups of concurrent subtasks as one unit of work. A scope joins subtasks before its owner continues; failure policies can cancel unfinished work; child scopes form a hierarchy; closing a scope prevents new subtasks and waits for unfinished threads to terminate. The guide explicitly identifies the API as a preview feature.

**Engineering transfer:** parent/child execution lifetime, join barriers, cancellation scope, child termination and error propagation must be explicit contracts. A parent cannot claim completion while governed child work remains live.

**Limit:** Java API behavior is implementation-specific. IThink must not depend on Java or assume all cognitive operations should be lexical child tasks. Long-lived services and background processes need explicit ownership contracts.

## 4. Source 3 — Structured concurrency in asynchronous Rust

**Rust Async Book.** *Structured concurrency.*  
https://rust-lang.github.io/async-book/part-reference/structured.html

The reference describes a task tree in which children are created by parents, child lifetimes are constrained by their scope, and cancellation propagates through descendants. It also discusses how unstructured task spawning makes errors and task states harder to reason about.

**Engineering transfer:** execution ownership must be inspectable; detached work must have an explicit lifetime owner; cancellation and error propagation must be specified instead of inferred from process termination.

**Limit:** the book also explains that Rust's ordinary task model does not automatically enforce every structured-concurrency property. This is a design discipline, not a universal runtime guarantee.

## 5. Source 4 — Cooperative cancellation in Swift concurrency

**Swift standard library, Task.swift.**  
https://github.com/swiftlang/swift/blob/main/stdlib/public/Concurrency/Task.swift

The implementation documentation states that cancellation marks a task, runs cancellation handlers, and propagates to child tasks and task groups. Cancellation is cooperative and idempotent: arbitrary synchronous work does not stop automatically; code must check or otherwise react to cancellation.

**Engineering transfer:** a cancellation request, cancellation observation, cancellation acknowledgment, safe stopping point and actual termination are different events. A system must not equate cancel_requested with terminated.

**Limit:** Swift-specific runtime details must be mapped to IThink's actual execution contracts; source inspection alone does not prove runtime behavior.

## 6. Source 5 — Deterministic state-machine replication

**Parisa Jalili Marandi, Carlos Eduardo Bezerra & Fernando Pedone (2013).** *Rethinking State-Machine Replication for Parallelism.*  
arXiv: https://arxiv.org/abs/1311.6183

The paper describes deterministic state-machine execution as requiring replicas to produce the same output for the same ordered command sequence. It explores parallel execution of independent commands while retaining the necessary determinism constraints.

**Engineering transfer:** deterministic replay requires explicit ordering for causally conflicting operations and a defensible independence relation for concurrent operations. Parallelism is safe only when the runtime's conflict and ordering semantics justify it.

**Limit:** deterministic replication of a state machine is not equivalent to deterministic reasoning in an open, stochastic or externally connected cognitive system. External observations, nondeterministic models and side effects must be recorded or bounded.

## 7. Source 6 — Runtime verification with deterministic event calculus

**Davide Ancona, Luca Franceschini, Angelo Ferrando & Viviana Mascardi (2019).** *A Deterministic Event Calculus for Effective Runtime Verification.*  
CEUR Workshop Proceedings, paper 28.  
https://ceur-ws.org/Vol-2504/paper28.pdf

The paper presents an event calculus with deterministic reduction semantics for monitoring properties at runtime.

**Engineering transfer:** some lifecycle properties can be monitored from event streams with deterministic rules, provided event meanings, ordering and observation completeness are specified.

**Limit:** runtime monitoring proves properties only relative to the events and monitor semantics it receives. Missing or reordered events limit the verdict.

## 8. Synthesis for IThink

The research yields these design constraints:

1. **Request is not execution.** A requested operation, accepted operation, started operation, completed operation and committed result are distinct lifecycle facts.
2. **State transition needs a guard.** Transition is permitted only when its required predecessor state, event, condition, authority and version are satisfied.
3. **Ownership is explicit.** Every child operation has a parent or a declared durable owner; detached work cannot become ownerless.
4. **Join is semantic.** A parent waits for exactly the child outcomes required by its declared join policy; it must not wait for irrelevant work or omit required work.
5. **Cancellation is multi-stage.** Requested, propagated, observed, acknowledged, stopped and cleaned-up states are distinct.
6. **Failure is typed.** A task failure, cancellation, timeout, lost worker, invalid result, stale result and infrastructure outage are not interchangeable.
7. **Partial results need explicit policy.** They are not silently promoted to complete results.
8. **Ordering is semantic.** Causally conflicting state changes need an owner-defined order; independent operations may run concurrently only under a valid independence contract.
9. **Replay requires environmental closure.** Inputs, versions, event order, configuration, policy, random seeds where applicable, external observations and side-effect receipts must be captured or declared non-replayable.
10. **Monitor verdicts are bounded.** A monitor cannot certify events it did not observe.
11. **Exactly-once effects are not assumed.** Retries can duplicate external side effects unless the external operation supports idempotency, deduplication or reconciliation.
12. **Cognitive identity remains unified.** Internal executors and parallel workers are functional components of one IThink identity, not separate internal minds.

## 9. Research-to-specification mapping

| Research concept | AL-356 audit concern |
|---|---|
| Event Calculus workflow semantics | Event/condition/transition consistency |
| Structured task scopes | Parent-child ownership and lifetime closure |
| Cooperative cancellation | Request/acknowledgment/termination distinction |
| Deterministic state machine replication | Ordering, conflict freedom and replay preconditions |
| Runtime verification | Monitor coverage, event completeness and bounded verdict |
| Workflow control-flow semantics | Guarded transition, loop, join and terminal-state integrity |

## 10. References and reuse

This document records research synthesis for AL-356. It does not duplicate existing AL-028, AL-029, AL-076, AL-129, AL-130, AL-187 or AL-322. Those specifications remain canonical owners of orchestration, synchronization, scheduling, branch reconciliation, trace/replay, recursive cycle runtime and cognitive control.

The AL-356 role is cross-owner conformance assurance: determine whether the existing owners' contracts compose without semantic gaps or contradictions.

## 11. Evidence boundary

Sources 1, 2, 5 and 6 are research/publisher or official documentation pages; Sources 3 and 4 are language ecosystem references. Their findings justify explicit execution contracts and monitoring discipline. They do not prove that IThink currently implements these properties. No IThink runtime tests, benchmarks, code execution or independent validation were performed as part of this source synthesis.
