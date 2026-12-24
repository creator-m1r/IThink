# EXP-657 — Recovery Source Object Availability and Integrity

**Status:** implementation and standalone test published; PHP runtime validation not executed.  
**Invariant:** `ITHINK_NO_SIMPLIFICATION=TRUE`.

AL-657 adds a read-only source adapter contract and a verifier that checks AL-656 closure and inventory digests before any read. Every closure object is requested by exact version-specific ID and provenance revision. Returned bytes are independently SHA-256 hashed. Missing, denied, transient, wrong-identity, wrong-revision, malformed and corrupt outcomes remain distinct.

A matching digest proves only that the bytes returned during this read attempt match the inventory's claimed digest. It does not prove durable availability, adapter honesty, cryptographic authenticity of receipts, or recovery readiness. No restore, execution, replay or mutation is authorized.

23 standalone assertions authored. PHP lint/tests and GitHub Actions were not run.
