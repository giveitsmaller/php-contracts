<?php
/**
 * ProcessingClassRejectReason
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
 * ProcessingClassRejectReason Class Doc Comment
 *
 * @category Class
 * @description D215 (2026-11-12): every &#x60;*_duration_*&#x60; reason is a technical ceiling (&#x60;schemas/pricing-policy.yaml&#x60; &#x60;refusals.technical_ceiling&#x60;), never per-tier, so its &#x60;required_tier&#x60; is null. Ceilings here are never a price: length is priced by &#x60;duration_pricing&#x60;.  Why a job cannot be classified: an input exceeds the ceiling of the last class it could reach — the &#x60;long_form&#x60; (or &#x60;long_form_re_encode&#x60;) ceiling, or the &#x60;short_form&#x60; ceiling when &#x60;long_form&#x60; is not available — or its resolution band is not served. Ceilings are the caller&#39;s effective per-tier caps (per [ADR-0011](../docs/decisions/0011-per-tier-processing-class-constraints.md) &#x60;per_tier_constraints&#x60;). Distinct from &#x60;ProcessingClassReason&#x60; (which describes WHY a job got its assigned class — success- path advisory).  Reasons are split by the violated constraint key on the processing-class block (per &#x60;schemas/FORMAT.md&#x60; §\&quot;&#x60;processing_class:&#x60; block\&quot;):  - &#x60;input_size_exceeds_long_form&#x60; /   &#x60;input_duration_exceeds_long_form&#x60;: a **single input**   exceeds the per-input ceiling (&#x60;max_input_size_bytes&#x60; /   &#x60;max_input_duration&#x60;). Applies to single-input operations   (compress, convert, thumbnail, text_watermark,   audio_watermark, transform) AND per-input checks on multi-input   operations with per-input caps (image_watermark,   custom_luma, audio_overlay). - &#x60;combined_size_exceeds_long_form&#x60; /   &#x60;combined_duration_exceeds_long_form&#x60;: the **summed** inputs   exceed the multi-input combined ceiling   (&#x60;max_total_input_size_bytes&#x60; / &#x60;max_total_duration&#x60;).   Applies to operations whose &#x60;processing_class.&lt;class&gt;.   constraints&#x60; carries &#x60;max_total_*&#x60; — merge today. - &#x60;input_size_exceeds_short_form_no_long_form&#x60; /   &#x60;input_duration_exceeds_short_form_no_long_form&#x60;: a single input exceeds the   &#x60;short_form&#x60; ceiling (the band&#39;s, when the class declares   &#x60;resolution_bands&#x60;) AND the job cannot escalate to &#x60;long_form&#x60;   because that class is not available. &#x60;processing_class&#x60; on the   violation is &#x60;short_form&#x60;. Added 2026-09-25 for api &#x60;nslA1V1S&#x60;;   before, such a refusal had to borrow a &#x60;*_long_form&#x60; reason.   The &#x60;_no_long_form&#x60; suffix keeps these distinct from   &#x60;ProcessingClassReason&#x60;&#39;s &#x60;*_exceeds_short_form&#x60;, which means   the job ESCALATED (the two enums are kept disjoint on purpose). - &#x60;resolution_band_not_served&#x60;: the input&#39;s resolution band is   &#x60;basis: not_served&#x60; on the class (FORMAT.md §&#x60;resolution_bands&#x60;),   so no duration or size fits. &#x60;actual&#x60; is the input&#39;s FRAME   PIXELS (width x height) and &#x60;ceiling&#x60; is the &#x60;max_frame_pixels&#x60;   of the highest band the class DOES serve; &#x60;resolution_band&#x60;   names the band. The &#x60;unknown&#x60; band is never &#x60;not_served&#x60; (CI),   so this reason always has a measured &#x60;actual&#x60;.
 * @package  Gisl\Generated\OpenApi
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 */
class ProcessingClassRejectReason
{
    /**
     * Possible values of this enum
     */
    public const INPUT_SIZE_EXCEEDS_LONG_FORM = 'input_size_exceeds_long_form';

    public const INPUT_DURATION_EXCEEDS_LONG_FORM = 'input_duration_exceeds_long_form';

    public const COMBINED_SIZE_EXCEEDS_LONG_FORM = 'combined_size_exceeds_long_form';

    public const COMBINED_DURATION_EXCEEDS_LONG_FORM = 'combined_duration_exceeds_long_form';

    public const INPUT_SIZE_EXCEEDS_SHORT_FORM_NO_LONG_FORM = 'input_size_exceeds_short_form_no_long_form';

    public const INPUT_DURATION_EXCEEDS_SHORT_FORM_NO_LONG_FORM = 'input_duration_exceeds_short_form_no_long_form';

    public const RESOLUTION_BAND_NOT_SERVED = 'resolution_band_not_served';

    /**
     * Gets allowable values of the enum
     * @return string[]
     */
    public static function getAllowableEnumValues()
    {
        return [
            self::INPUT_SIZE_EXCEEDS_LONG_FORM,
            self::INPUT_DURATION_EXCEEDS_LONG_FORM,
            self::COMBINED_SIZE_EXCEEDS_LONG_FORM,
            self::COMBINED_DURATION_EXCEEDS_LONG_FORM,
            self::INPUT_SIZE_EXCEEDS_SHORT_FORM_NO_LONG_FORM,
            self::INPUT_DURATION_EXCEEDS_SHORT_FORM_NO_LONG_FORM,
            self::RESOLUTION_BAND_NOT_SERVED
        ];
    }
}


