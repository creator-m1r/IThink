# Research 209 — Distributed side-effect semantics, idempotency and uncertain outcome reconciliation

This research set supports AL-AR04-621. It informs bounded semantic contracts only; it does not establish that arbitrary endpoints provide exactly-once effects.

1. **RFC 9110 — HTTP Semantics, §9.2.2 Idempotent Methods.** Defines idempotent intended effect and cautions against automatically retrying non-idempotent requests without additional knowledge. https://www.rfc-editor.org/rfc/rfc9110.html
2. **Featonby, Malcolm — Making retries safe with idempotent APIs, AWS Builders' Library.** Caller-provided request identity, semantic replay responses, late arrivals, same-key/different-intent hazards. https://aws.amazon.com/builders-library/making-retries-safe-with-idempotent-APIs/
3. **AWS Well-Architected Framework — REL04-BP04 Make mutating operations idempotent.** Stable idempotency tokens, deduplication, anti-patterns and scope. https://docs.aws.amazon.com/wellarchitected/latest/framework/rel04-bp04.html
4. **AWS Well-Architected Framework — REL05-BP03 Control and limit retry calls.** Retry budgets, backoff, jitter, amplification and one retry-owning layer. https://docs.aws.amazon.com/wellarchitected/latest/framework/rel05-bp03.html
5. **Google Cloud Spanner — Exactly-once processing and at-most-once acknowledgment.** Unknown commit status when connection failure occurs before client learns whether commit succeeded. https://docs.cloud.google.com/spanner/docs/queues/queues-at-most-once
6. **Microsoft Azure Architecture Center — Idempotent Consumer pattern.** At-least-once delivery, duplicate delivery, consumer deduplication and limits around external side effects. https://learn.microsoft.com/en-us/azure/architecture/patterns/idempotent-consumer
7. **Manning — Think Distributed Systems, Chapter 4: Message delivery and processing.** Delivery versus processing, failure ambiguity, idempotence and end-to-end semantic equivalence. https://www.manning.com/preview/think-distributed-systems/chapter-4
8. **Google Cloud — Exactly-once processing and at-most-once acknowledgment (transaction outcome ambiguity).** Illustrates why automatic retry after unknown commit can duplicate business effects. https://docs.cloud.google.com/spanner/docs/queues/queues-at-most-once
9. **Harvard Edge — Agentic Machine Learning Systems, Tool Calling chapter.** Treats timed-out mutating tool calls as unsettled/unknown rather than failed; useful application context, not a normative standard. https://harvard-edge.github.io/cs249r_book_dev/vol3/07_tool_calling/07_tool_calling.html
10. **Microsoft Learn — Idempotent Consumer pattern (duplicate causes and atomic deduplication).** Describes producer retry, lost acknowledgment and consumer crash windows. https://learn.microsoft.com/en-us/azure/architecture/patterns/idempotent-consumer

## Synthesis and limitations

Across these sources, retry safety is an end-to-end property bounded by operation semantics and receiver cooperation. Stable request identity can support deduplication, but only under a defined endpoint contract and retention window. A timeout does not reveal whether the remote side effect occurred. The receiving system may have committed the effect while the response was lost; duplicate delivery can also occur after consumer work succeeds but acknowledgement fails. Therefore, the caller needs explicit unknown-outcome semantics, owner-native reconciliation, and a distinct retry decision. Idempotency of the requested resource effect does not necessarily make every audit, notification, billing or downstream side effect idempotent. Compensation is not erasure; it is another operation with its own failure and authorization semantics.

These sources are engineering references, not proof that any specific IThink provider, integration, or physical actuator supports idempotent execution. Each endpoint must declare and evidence its own contract.
