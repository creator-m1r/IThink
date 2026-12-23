<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

/**
 * AL-272-84 — exact immutable owner-revision reader contract.
 *
 * The adapter is selected by trusted application configuration, never by a
 * URL or executable instruction embedded in a knowledge object. It receives
 * one exact ObjectRef and must not silently resolve a missing revision to
 * "latest", another owner, another object type or another stable identifier.
 *
 * The returned envelope is untrusted until the governed registry and the
 * consuming resolver independently verify its identity and canonical hash.
 *
 * A network-backed implementation MUST:
 * - use a preconfigured owner endpoint allow-list; ObjectRef is not an endpoint;
 * - reject redirects (including cross-origin redirects);
 * - validate TLS certificates and the requested hostname;
 * - defend DNS resolution and every connected IP against loopback, private,
 *   link-local, multicast, reserved and metadata-service address ranges;
 * - bind the validated destination to the actual connection to resist DNS
 *   rebinding and time-of-check/time-of-use changes;
 * - enforce connect, TLS handshake, first-byte and total deadlines;
 * - enforce response byte limits while streaming, before buffering the body;
 * - avoid forwarding ambient credentials, cookies or authorization headers;
 * - use a read-only protocol operation and never mutate remote owner state;
 * - return explicit bounded failure codes rather than exception messages,
 *   response bodies, credentials or arbitrary remote diagnostics.
 *
 * PHP cannot safely pre-empt arbitrary synchronous adapter code. Timeouts,
 * cancellation and streaming limits therefore belong inside the adapter
 * transport implementation; the registry applies a second post-return
 * canonical payload bound.
 *
 * A successful exact read is not proof of owner authenticity, authorization,
 * scientific validity or truth. Those are independent verification stages.
 */
interface ExactObjectRevisionReader
{
    /**
     * @param array{owner_id:string,object_type:string,stable_id:string,revision_id:int} $objectRef
     * @return array{status:string,record_id?:string,record_type?:string,version_no?:int,content_hash?:string,content?:array<string,mixed>}
     */
    public function readExact(array $objectRef): array;
}
