# Research 210 — TOCTOU, conditional mutation, authorization consistency and fencing

This source set informs AL-AR04-622. It supports bounded architectural reasoning and does not establish that IThink integrations or devices implement these mechanisms.

1. **MITRE CWE-367 — Time-of-check Time-of-use (TOCTOU) Race Condition.** Defines state changes between validation and use that invalidate the earlier check. https://cwe.mitre.org/data/definitions/367.html
2. **RFC 9110 — HTTP Semantics, §13.1.1 If-Match and §13.2 Evaluation of Preconditions.** Defines strong entity-tag matching and target-side evaluation before state-changing method execution; conditional requests can prevent lost updates. https://www.rfc-editor.org/rfc/rfc9110.html
3. **Pang et al. — Zanzibar: Google's Consistent, Global Authorization System (USENIX ATC 2019).** Authorization decisions respect causal ordering of ACL and object changes. https://www.usenix.org/conference/atc19/presentation/pang
4. **Martin Kleppmann — How to do distributed locking (2016).** Explains fencing tokens and why protected resource must reject stale generations; a lease alone is insufficient. https://martin.kleppmann.com/2016/02/08/how-to-do-distributed-locking.html
5. **RFC 7232 — HTTP/1.1 Conditional Requests.** Earlier standards-track specification of conditional mutation and strong If-Match comparison; superseded by RFC 9110, retained for historical protocol context. https://www.rfc-editor.org/rfc/rfc7232.html
6. **MITRE CAPEC-29 — Leveraging Time-of-Check and Time-of-Use (TOCTOU) Race Conditions.** Attack-pattern perspective on exploiting state changes between validation and use. https://capec.mitre.org/data/definitions/29.html
7. **Google Cloud Spanner — Transactions.** Documents transaction isolation and read-write transaction semantics; guarantees are specific to Spanner's implementation and transaction boundary. https://cloud.google.com/spanner/docs/transactions
8. **AWS S3 — Conditional writes.** Describes conditional requests for preventing overwrites and enforcing object-version expectations in S3; provider-specific semantics only. https://docs.aws.amazon.com/AmazonS3/latest/userguide/conditional-writes.html
9. **Kleppmann — Designing Data-Intensive Applications, Chapter 8 (fencing tokens).** Provides distributed-systems rationale for monotonic fencing and receiver-side stale-token rejection. https://dataintensive.net/
10. **Google Zanzibar paper (full paper).** Details consistency tokens and causal ordering between authorization changes and object updates; not a universal authorization protocol. https://www.usenix.org/system/files/atc19-pang.pdf

## Synthesis and limitations

The sources establish a recurring boundary problem: a correct observation or authorization can become stale before the protected state transition. RFC 9110 offers a concrete target-enforced conditional request mechanism, but only when the origin server implements and evaluates the precondition. Zanzibar illustrates causal consistency for authorization state, while fencing-token literature demonstrates that stale lease holders must be rejected by the resource that receives writes. Transaction guarantees remain bounded by each database or provider's documented transaction domain. These mechanisms cannot be assumed across independent services or physical devices.

AL-622 therefore consumes owner-native validators, authorization consistency evidence, conditional mutation semantics and safety interlocks. It does not implement them. When a target cannot enforce a mandatory precondition, architecture must expose residual race risk and require a policy-compatible alternative, human review or refusal rather than pretending a client-side check is atomic.
