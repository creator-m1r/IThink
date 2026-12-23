# Research 217 — Cross-Owner Causal Lineage Propagation and Dependency-Closed Visibility

This dossier supports AL-AR04-629. The focus is end-to-end causal dependencies across independently owned services and stores, including the distinction between local consistency, causal visibility, provenance and tracing. These sources do not demonstrate that IThink implements these guarantees.

1. **Loff et al. (2023), “Antipode: Enforcing Cross-Service Causal Consistency in Distributed Applications,” SOSP 2023.** Studies cross-service inconsistencies where request flows span independent and mutually unaware datastores; proposes propagating datastore-operation lineages across service boundaries and within stores. https://doi.org/10.1145/3600006.3613176
2. **Lloyd et al. (2011), “Don’t Settle for Eventual: Scalable Causal Consistency for Wide-Area Storage with COPS,” SOSP 2011.** Defines causal consistency and checking causal dependencies before exposing writes; COPS-GT supports consistent multi-key reads. https://sns.cs.princeton.edu/assets/papers/2011-sosp-lloyd.pdf
3. **Lloyd et al. (2013), “Stronger Semantics for Low-Latency Geo-Replicated Storage,” NSDI 2013 (Eiger).** Demonstrates causal consistency and read-only/write-only transactional support across keys and servers. https://www.usenix.org/conference/nsdi13/technical-sessions/presentation/lloyd
4. **Du, Iorgulescu, Roy & Zwaenepoel (2014), “GentleRain: Cheap and Scalable Causal Consistency with Physical Clocks,” SoCC 2014.** Defines causal dependency using program order, reads-from and transitivity; dependent versions are not exposed before their dependencies. https://doi.org/10.1145/2670979.2670983
5. **Akkoorath et al. (2016), “Cure: Strong Semantics Meets High Availability and Low Latency,” ICDCS 2016.** Combines causal consistency, multi-key atomicity and safe concurrent-update convergence; supports separating causality, atomicity and conflict handling. https://doi.org/10.1109/ICDCS.2016.98
6. **Bailis, Ghodsi, Hellerstein & Stoica (2013), “Bolt-on Causal Consistency,” SIGMOD 2013.** Separates consistency-related safety from availability, replication, durability and convergence; presents a causal layer above heterogeneous stores. https://db.cs.berkeley.edu/papers/sigmod13-bolton.pdf
7. **Lamport (1978), “Time, Clocks, and the Ordering of Events in a Distributed System,” Communications of the ACM 21(7).** Defines happened-before and logical clocks, grounding the distinction between causal order and physical timestamp order. https://doi.org/10.1145/359545.359563
8. **Bravo et al. (2021), “UniStore: A Fault-Tolerant Marriage of Causal and Strong Consistency,” USENIX ATC 2021.** Studies coexistence of causal and strong transactions and the risk that a strong transaction depends on a causal transaction later lost through failure. https://www.usenix.org/conference/atc21/presentation/bravo
9. **W3C Trace Context, Recommendation.** Standardizes trace-context propagation across services for distributed tracing. It is a boundary reference: trace correlation supports observability but is not proof of reads-from or causal visibility. https://www.w3.org/TR/trace-context/
10. **W3C PROV-O, Recommendation.** Provides an ontology for interoperable provenance descriptions. Provenance can identify derivation and responsibility, but provenance relations are not automatically consistency-enforcing causal edges. https://www.w3.org/TR/prov-o/

## Synthesis and limitations

Causal consistency preserves happens-before dependencies: program order, reads-from and transitive closure. A version that depends on a predecessor must not become visible before that predecessor is visible. This differs from eventual convergence, local consistency, global serializability and transaction atomicity.

Antipode is especially relevant because it addresses cross-service workflows spanning independent and mutually unaware datastores. Its central insight is that end-to-end operations establish dependencies across services even when each datastore sees only local activity. AL-629 adapts this architectural concern as a specification boundary for IThink's canonical owners, without copying Antipode's implementation or adding middleware.

COPS, Eiger, GentleRain and Cure demonstrate different ways to represent dependencies, preserve causal visibility and support multi-key operations. They also show that causality, atomicity, availability, durability and convergence are distinct design dimensions. Lamport's happened-before relation prevents the common mistake of using wall-clock order as a substitute for causality.

W3C Trace Context is a tracing propagation standard, not a causal consistency protocol. W3C PROV-O is a provenance model, not an enforcement mechanism. IThink must preserve canonical event/provenance ownership while separately checking whether a relation is genuinely causal and whether the target owner enforces predecessor visibility.

AL-629 remains L1 documentary architecture. It does not implement causal metadata propagation, target-side admission, a broker, a global sequencer or production integration. Its validation scenarios are proposed tests, not completed experiments.
