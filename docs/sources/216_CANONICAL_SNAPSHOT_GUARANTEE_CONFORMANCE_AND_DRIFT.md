# Research 216 — Canonical Snapshot Guarantee Conformance and Drift Assurance

This dossier supports AL-AR04-628. It focuses on precise consistency-model definitions, histories, model-specific checking and independent conformance evidence. It does not claim that IThink or any of its current owners has passed these tests.

1. **Jepsen — Consistency Models.** Defines consistency models in terms of sets of operation histories and explains that some models are incomparable; a single scalar strength ranking is not generally valid. https://jepsen.io/consistency/models
2. **Jepsen — Framework and Design Overview.** Describes generating concurrent operations, recording invocation/completion histories, injecting faults and checking observed histories against correctness models. https://github.com/jepsen-io/jepsen
3. **Jepsen — Analysis Service.** Describes fault classes and the range of safety/liveness properties that can be checked, including linearizability, serializability, snapshot isolation, replication lag and convergence. https://jepsen.io/services/analysis
4. **Bouajjani, Enea, Guerraoui & Hamza (2017), “On Verifying Causal Consistency,” POPL.** Studies automatic verification of causal consistency for executions and implementations, including complexity boundaries. https://www.lix.polytechnique.fr/~cenea/papers/popl2017.pdf
5. **Herlihy & Wing (1990), “Linearizability: A Correctness Condition for Concurrent Objects,” ACM TOPLAS 12(3).** Defines linearizability as a correctness condition for concurrent objects and provides the formal foundation for operation-history checking. https://doi.org/10.1145/78969.78972
6. **Lamport (1978), “Time, Clocks, and the Ordering of Events in a Distributed System,” Communications of the ACM 21(7).** Establishes the happened-before relation and logical clocks; useful for distinguishing causal order from raw wall-clock order. https://doi.org/10.1145/359545.359563
7. **Chandy & Lamport (1985), “Distributed Snapshots: Determining Global States of Distributed Systems,” ACM TOCS 3(1).** Defines distributed global-state recording and consistent snapshots under asynchronous communication. https://doi.org/10.1145/214451.214456
8. **Gray & Reuter (1992), “Transaction Processing: Concepts and Techniques.”** Provides transaction, isolation, recovery and concurrency-control foundations for distinguishing read consistency from durability and transaction atomicity. https://www.sciencedirect.com/book/9781558601901/transaction-processing
9. **Kleppmann (2017), “Designing Data-Intensive Applications,” Chapter 9: Consistency and Consensus.** Explains linearizability, ordering, replication, consensus and the limits of distributed guarantees. https://dataintensive.net/
10. **CNCF (2024), “Analysis of Xline Jepsen tests.”** Provides an applied comparison of serializability, linearizability and strict serializability, and explains how history checking can reveal differences between documented guarantees and observed behavior. https://www.cncf.io/blog/2024/02/19/analysis-of-xline-jepsen-tests/

## Synthesis and limitations

A consistency model is best understood as a set of histories that an implementation is allowed to produce. A conformance assessment therefore needs an exact model, operation scope, history representation and checker. Model labels are not interchangeable, and some consistency models are incomparable. The owner must declare not only the name of the guarantee but also the operations, objects, sessions, transactions, topology and failure assumptions to which it applies.

Jepsen-style testing illustrates a useful evidence pattern: generate concurrent operations, preserve invocation/completion histories, introduce controlled faults and analyze the resulting history against a named model. A passing finite history set is evidence within that workload and environment, not a universal proof. A valid counterexample, by contrast, can refute a universal claim within its exact scope.

Lamport's happened-before relation and Chandy–Lamport snapshots explain why causal order and consistent global state cannot be inferred from wall-clock timestamps alone. Herlihy–Wing linearizability adds real-time constraints for concurrent object histories. These foundations support AL-628's separation of consistency dimensions, clock assumptions, model-specific legal histories and explicit conclusion ceilings.

AL-628 is an assessment contract only. It does not implement a Jepsen-like test framework, run tests, inject production faults or assert that existing IThink owners satisfy any particular consistency model.
