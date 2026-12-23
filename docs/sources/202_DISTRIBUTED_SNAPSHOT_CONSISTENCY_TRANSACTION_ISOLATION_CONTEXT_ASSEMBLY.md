# Research 202 — Distributed snapshot consistency, transaction isolation and versioned context assembly

**Purpose:** Ground AL-614's read-only consistency contract in established work on transaction snapshots, distributed global state, temporal event ordering, RDF dataset querying and provenance. These sources motivate constraints; they do not prove IThink implements or can guarantee distributed atomic snapshots.

## 1. Design conclusions

1. A stable local database snapshot is not the same as a coherent snapshot across independent owners.
2. Successive reads may observe different committed states; a task assembling several reads can therefore experience read skew.
3. Snapshot isolation and serializability are different guarantees; even repeatable snapshots do not automatically prove a cross-system serializable view.
4. Distributed global snapshots require explicit assumptions about process states and communication channels. IThink owner APIs may not expose those assumptions or channel state.
5. Causal closure is stronger than timestamp sorting. Wall-clock time, logical order and owner sequence counters must not be conflated.
6. RDF named graphs can partition data and preserve graph identity, but graph structure alone does not provide transactional synchronization across independent sources.
7. Provenance must identify the exact source entity/activity/agent and version used in an assembled context.
8. When required metadata is absent, architecture must return UNVERIFIABLE rather than assume a common cut.

## 2. External references

1. PostgreSQL Documentation, **Transaction Isolation** (PostgreSQL 18): https://www.postgresql.org/docs/18/transaction-iso.html — Read Committed gives each statement a snapshot; successive statements may see different commits; Repeatable Read uses a stable transaction snapshot; Serializable adds anomaly detection.
2. PostgreSQL Documentation, **SET TRANSACTION** (PostgreSQL 16): https://www.postgresql.org/docs/16/sql-set-transaction.html — isolation, read-only mode and explicit snapshot import are scoped to a transaction; snapshot tokens are not a global cross-owner protocol.
3. PostgreSQL Documentation, **Data Consistency Checks at the Application Level**: https://www.postgresql.org/docs/15/applevel-consistency.html — application-level consistency checks can be unsafe under weaker isolation; snapshot stability alone does not establish all business invariants.
4. Chandy, K. M.; Lamport, L. (1985), **Distributed Snapshots: Determining Global States of Distributed Systems**, ACM Transactions on Computer Systems 3(1), 63–75. DOI: https://doi.org/10.1145/214451.214456 — distributed global-state recording and consistent cuts under explicit communication/process assumptions.
5. Lamport, L. (1978), **Time, Clocks, and the Ordering of Events in a Distributed System**, Communications of the ACM 21(7), 558–565. DOI: https://doi.org/10.1145/359545.359563 — happened-before partial order; physical timestamps alone do not fully represent causal order.
6. W3C, **SPARQL 1.1 Query Language**: https://www.w3.org/TR/sparql11-query/ — queries can address RDF datasets and named graphs; dataset selection does not itself establish cross-source transactional consistency.
7. W3C, **SPARQL 1.1 Protocol for RDF**: https://www.w3.org/TR/rdf-sparql-protocol/ — query request and dataset description are separate protocol inputs; protocol does not guarantee a common snapshot across arbitrary endpoints.
8. W3C, **PROV-DM: The PROV Data Model**: https://www.w3.org/TR/prov-dm/ — provenance model for entities, activities, agents, usage, generation and derivation.
9. W3C, **PROV-O: The PROV Ontology**: https://www.w3.org/TR/prov-o/ — interoperable provenance vocabulary; does not provide distributed transaction semantics.
10. W3C, **RDF 1.1 Concepts and Abstract Syntax**: https://www.w3.org/TR/rdf11-concepts/ — RDF graph and dataset model; data model semantics must not be confused with storage isolation guarantees.

## 3. Application limits

- PostgreSQL transaction guarantees are examples of one database's contract, not universal assumptions for IThink owners.
- Chandy–Lamport assumes a message-passing model with specified channel behavior. AL-614 must not claim to implement that algorithm unless actual runtime channels satisfy its assumptions.
- Lamport clocks establish partial ordering constraints, not physical duration or truth.
- SPARQL is a query language, not a distributed consistency protocol.
- PROV records lineage; provenance completeness does not imply source correctness.
- AL-614 specifies owner receipts, explicit cut semantics, consistency downgrade and replay manifests, but no global transaction manager.
