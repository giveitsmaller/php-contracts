<?php
/**
 * CreditTransactionSourceBucket
 *
 * PHP version 8.1
 *
 * @category Class
 * @package  Gisl\Generated\OpenApi
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 */

/**
 * GISL Compression API
 *
 * REST API for the GISL (Give It Smaller) file compression and processing service.  **Architecture:** - Upload files to get a `file_id` - Create workflows referencing uploaded files with operations (compress, thumbnail, image_watermark, text_watermark, merge, archive, convert, custom_luma, audio_overlay, audio_watermark) - Poll status, stream SSE events, or receive webhook callbacks - Download results per operation output  **Response envelope:** All mutation and query endpoints return `{ success: true, data: {...} }` on success and `{ success: false, error: \"...\", details: [...] }` on failure. Exceptions: `GET /api/operations/schema` returns raw JSON (per-tier private caching with ETag revalidation per ADR-0002 + I3), health probes return flat objects, and `POST /api/contact` returns 204 with no body on success.  **Availability metadata.** This spec uses the `x-availability` vendor extension as **decorative documentation only**. Per [ADR-0001](../docs/decisions/0001-contract-first-availability.md) §1.5, the runtime endpoint `GET /api/operations/schema` (ticket I3) is the authoritative source; the sidecar `availability.json` (ticket I3b) is the authoritative companion (generated, never hand-edited; CI cross-checks runtime ⇄ sidecar). SDKs MUST NOT depend on `x-availability` reaching generated code — code-generators that surface vendor extensions may emit it as documentation, but consumers read availability from the runtime endpoint, not from the generated bindings.  The 5-value vocabulary (`stable | beta | experimental | planned | deprecated`) is defined in the `AvailabilityValue` schema. See `schemas/FORMAT.md` §Availability Taxonomy for the operational rules (parser obligation: absent = stable; per-enum-value granularity is the `per_value_availability` primitive landed via ticket I17).  **Free-text string fields: `x-string-vocabulary` (ticket [`Q79yjcFF`](https://trello.com/c/Q79yjcFF)).** A `type: string` field with no `enum` that names example values says, as data, what a client may do with them (the same marker is used in the AsyncAPI document): - `open` — a vocabulary that grows. Each published value keeps its   meaning, the SET is not closed: switch on the values you know and   handle an unknown one as the generic case (e.g. `ErrorEnvelope.error`). - `advisory` — explanatory text. Display or log it; **never switch on   it** (e.g. `SseWorkflowTerminalData.reason`). - `none` — not a vocabulary at all (an expression or an identifier,   e.g. `OptionSchema.pattern`). A field whose description hedges with \"common values\" or \"free-form\" must carry the marker; a test enforces it.  **Localisation (per ticket [I26](https://trello.com/c/rcnqwgI4)).**  Error responses + paused/blocked workflow statuses carry a localised human-readable `message` alongside a stable, never-localised `message_key`. Machine-readable fields (`error`, enum values, status codes) stay canonical English.  - **Currently committed locales:** `en-GB` only (per ticket   [`4GKyuYo6`](https://trello.com/c/4GKyuYo6)). The I26 carrier   shape (`Accept-Language` + `Content-Language` + `Vary` headers +   `locale` envelope field + `message_key` + `message_params`) is   stable and exercised; the **catalog** of translated `message`   strings is en-GB-only at runtime today. Additional locales (e.g.   `pt-PT`) will be advertised by name when their catalogs ship —   the request/response carrier shape does NOT change when a new   locale lands. Treat unrequested locales as \"machine-code +   `message_key` path is committed; localised `message` prose is   not\" until this prose enumerates them by name. - **Request:** `Accept-Language` header per RFC 9110 §12.5.4 (q-value   negotiation supported). The server selects the best-match locale   from its supported list; falls back to `en-GB` when no match —   which, until additional catalogs land, is every non-`en-GB`   `Accept-Language`. - **Response:** `Content-Language: <locale>` echo on every localised   response; `Vary: Accept-Language` on every response (CDN/cache   correctness — different `Accept-Language` requests produce   different responses). `Vary` is emitted unconditionally so the   header contract does not flip when a second locale ships. - **Fallback locale:** `en-GB` (also the canonical locale for   `message_key` translations and English `message` prose). - **SDK guidance:** switch on `error` (machine code) for typed   error branches; surface `message_key` to client-side i18n   catalogs (SDK companion work tracked at X19, cross-repo);   display `message` for end-user UI; **never parse `message` for   control flow** — it changes per locale.  Carrier shape lives on `ErrorEnvelope` (envelope-level optional `message_key` + `message` + `locale` + `message_params`) and `ValidationErrorEnvelope` (also per-`details[]` entry). Existing 402 / 403 / 422 envelopes (`BalanceExhaustedResponse`, `FeatureNotAvailableResponse`, `FeatureTierRestrictedResponse`, `WorkflowPausedDetail`) inherit the convention.  **Upload thresholds (per tickets [u0ar7Yye](https://trello.com/c/u0ar7Yye) + [58nBQLWQ](https://trello.com/c/58nBQLWQ)).** Canonical upload constants (single-shot cap, multipart chunk size, multipart concurrency default, multipart first-chunk size) live on the `UploadThresholds` schema with `const:`-pinned values. SDK generators emit these as typed binding constants so frontend / API / SDKs reference one source of truth instead of hardcoding magic numbers. A runtime `GET /api/uploads/limits` endpoint for dynamic discovery (per-tier / per-environment overrides) is a deferred follow-up.
 *
 * The version of the OpenAPI document: 2.262.0
 * Generated by: https://openapi-generator.tech
 * Generator version: 7.21.0
 */

/**
 * NOTE: This class is auto generated by OpenAPI Generator (https://openapi-generator.tech).
 * https://openapi-generator.tech
 * Do not edit the class manually.
 */

namespace Gisl\Generated\OpenApi\Model;
use \Gisl\Generated\OpenApi\ObjectSerializer;

/**
 * CreditTransactionSourceBucket Class Doc Comment
 *
 * @category Class
 * @description Which credit pool a transaction debited / credited. - &#x60;monthly&#x60;: tier allowance pool (refreshed each billing cycle). With   no subscription the allowance is 0 (D277), so this pool gains no new   monthly grant. It holds free credits: the one-off sign-up grant, or a   balance kept from before D277. The sign-up grant enters this pool only at   the event &#x60;schemas/pricing-policy.yaml&#x60; &#x60;credits.signup_grant.applied_on&#x60;   names (&#x60;email_verified&#x60;). A subscription&#39;s monthly grant replaces   unused sign-up credits (&#x60;schemas/pricing-policy.yaml&#x60; &#x60;credits.signup_grant&#x60;). - &#x60;purchased&#x60;: top-up pool (no expiry; survives renewal). - &#x60;mixed&#x60;: a single transaction split across both buckets   (e.g. a job whose cost exceeded the remaining monthly   balance and drew the difference from purchased credits).   When &#x60;mixed&#x60;, both &#x60;monthly_amount&#x60; and &#x60;purchased_amount&#x60;   on &#x60;CreditTransaction&#x60; are populated with non-zero values. - &#x60;overdraft&#x60;: drawn entirely against the overdraft pool   (&#x60;overdraft_limit&#x60; / &#x60;overdraft_debt&#x60; on   &#x60;CreditsBalanceResponse&#x60;) when both monthly and purchased   balances are exhausted. Per &#x60;CreditAccount::resolveSourceBucket()&#x60;   precedence, this value is set only when neither bucket   contributed — &#x60;monthly_amount&#x60; and &#x60;purchased_amount&#x60; on   &#x60;CreditTransaction&#x60; are both &#x60;null&#x60; when this value is   set (per the &#x60;null&#x60;-when-not-applicable convention; never   normalised to &#x60;0&#x60;). The overdraft contribution can be   reconstructed from the transaction &#x60;amount&#x60; (the entire   signed amount drew from the overdraft pool). Overdraft is   dropped (owner decision 832): once api ships the removal no NEW   BORROWING carries this value. It still appears on historical rows   and on rows that settle what was borrowed before — e.g. the   &#x60;reservation_release&#x60; of a reservation funded from overdraft   before the removal, which reduces existing debt.
 * @package  Gisl\Generated\OpenApi
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 */
class CreditTransactionSourceBucket
{
    /**
     * Possible values of this enum
     */
    public const MONTHLY = 'monthly';

    public const PURCHASED = 'purchased';

    public const MIXED = 'mixed';

    public const OVERDRAFT = 'overdraft';

    /**
     * Gets allowable values of the enum
     * @return string[]
     */
    public static function getAllowableEnumValues()
    {
        return [
            self::MONTHLY,
            self::PURCHASED,
            self::MIXED,
            self::OVERDRAFT
        ];
    }
}


