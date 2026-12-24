# AL-AR04-660 — Recovery Source Domain Coverage Auditor

**Invariant:** `ITHINK_NO_SIMPLIFICATION=TRUE`.  
**Component:** `RecoverySourceDomainCoverageAuditor`.

## Purpose and strict boundary

AL-660 audits whether inventory-domain identifiers have explicitly declared mappings to configured AL-659 reader prefixes. It is a control-plane coverage audit only. It never invokes `readExact()`, fetches payloads, validates hashes, or proves that a source store is durable.

The required domain set defaults to `DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS`. The caller supplies an explicit mapping `domain => exact reader prefix`; the auditor does not infer a storage namespace from a domain name.

## Algorithm

1. Validate inventory format and node-list structure.
2. Validate the required-domain policy as a non-empty list of unique non-empty strings.
3. Validate each declared domain-to-prefix mapping. Mapping keys must belong to the required-domain policy; prefixes must be exact, non-empty and whitespace-normalized.
4. Read the router's configured prefix list without invoking a reader.
5. For every required domain, distinguish `DOMAIN_PREFIX_NOT_DECLARED`, `READER_ROUTE_NOT_CONFIGURED`, and `ROUTE_CONFIGURED`.
6. Reject one exact prefix assigned to multiple domains.
7. For every inventory node, find all declared matching prefixes and select the longest. If no prefix matches, record the exact node ID as unmapped. If equally specific matches belong to multiple domains, block the report.
8. Reject duplicate node identifiers and malformed node descriptors.
9. Count mapped objects by domain. A route configured with zero observed objects remains distinguishable from a domain that has objects but no configured route.
10. Preserve upstream inventory incompleteness, unresolved records, and findings as limitations.
11. Emit a canonical SHA-256 report fingerprint and explicit non-claims.

## Report semantics

`ALL_REQUIRED_DOMAINS_AND_NODES_ROUTED_REVIEW_REQUIRED` means only that every required domain has a declared mapping to an installed router prefix and every observed inventory node matches exactly one domain mapping. It does not mean that any source object was read.

The report always states:
- `source_objects_read=false`;
- `source_object_availability=NOT_VERIFIED`;
- `source_object_integrity=NOT_VERIFIED`;
- `historical_completeness=NOT_ESTABLISHED`;
- `durability=NOT_ESTABLISHED`;
- `recovery_readiness=NOT_ESTABLISHED`;
- no restore/execution authorization and automatic replay forbidden.

## Validation

Fifteen standalone assertions cover complete and incomplete domain routing, missing mapping versus missing configured route, object-level unmapped detection, domain counts, duplicate identifiers, prefix ownership ambiguity, no source reads, and non-authority semantics. Test registered in the common runner.

PHP lint/runtime tests and GitHub Actions have not been executed.
