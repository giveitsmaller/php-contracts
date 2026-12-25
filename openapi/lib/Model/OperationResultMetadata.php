<?php
/**
 * OperationResultMetadata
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
 * The version of the OpenAPI document: 2.263.0
 * Generated by: https://openapi-generator.tech
 * Generator version: 7.21.0
 */

/**
 * NOTE: This class is auto generated by OpenAPI Generator (https://openapi-generator.tech).
 * https://openapi-generator.tech
 * Do not edit the class manually.
 */

namespace Gisl\Generated\OpenApi\Model;

use \ArrayAccess;
use \Gisl\Generated\OpenApi\ObjectSerializer;

/**
 * OperationResultMetadata Class Doc Comment
 *
 * @category Class
 * @description Whitelisted, named operation-level result metadata — a **CLOSED** set of declared keys. The API serves ONLY these declared keys (a whitelist projection), never the raw stored metadata bag, so internal diagnostics never leak. New keys are **additive named cuts** (the &#x60;additionalProperties: false&#x60; closure is the point — an unmodelled key is a coordinated contract change, not a silent rollout). Twin of the AsyncAPI &#x60;OperationResultMetadata&#x60; (wire ↔ read parity), except &#x60;already_optimal&#x60; / &#x60;estimated_saving_pct&#x60;, which the API projects from the wire &#x60;OperationMetrics&#x60; where the worker emits them. Distinct from &#x60;OperationResult&#x60; (the deliverable output file): this carries small per-operation metadata, not the output. Per &#x60;EurbZLMH&#x60; (B1).
 * @package  Gisl\Generated\OpenApi
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 * @implements \ArrayAccess<string, mixed>
 */
class OperationResultMetadata implements ModelInterface, ArrayAccess, \JsonSerializable
{
    public const DISCRIMINATOR = null;

    /**
     * The original name of the model.
     *
     * @var string
     */
    protected static $openAPIModelName = 'OperationResultMetadata';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var string[]
     */
    protected static $openAPITypes = [
        'watermark_id' => 'string',
        'already_optimal' => 'bool',
        'already_optimal_kind' => 'string',
        'estimated_saving_pct' => 'float'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var string[]
     * @phpstan-var array<string, string|null>
     * @psalm-var array<string, string|null>
     */
    protected static $openAPIFormats = [
        'watermark_id' => 'uuid',
        'already_optimal' => null,
        'already_optimal_kind' => null,
        'estimated_saving_pct' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var boolean[]
     */
    protected static array $openAPINullables = [
        'watermark_id' => false,
        'already_optimal' => false,
        'already_optimal_kind' => false,
        'estimated_saving_pct' => false
    ];

    /**
     * If a nullable field gets set to null, insert it here
     *
     * @var boolean[]
     */
    protected array $openAPINullablesSetToNull = [];

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @return array
     */
    public static function openAPITypes()
    {
        return self::$openAPITypes;
    }

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @return array
     */
    public static function openAPIFormats()
    {
        return self::$openAPIFormats;
    }

    /**
     * Array of nullable properties
     *
     * @return array
     */
    protected static function openAPINullables(): array
    {
        return self::$openAPINullables;
    }

    /**
     * Array of nullable field names deliberately set to null
     *
     * @return boolean[]
     */
    private function getOpenAPINullablesSetToNull(): array
    {
        return $this->openAPINullablesSetToNull;
    }

    /**
     * Setter - Array of nullable field names deliberately set to null
     *
     * @param boolean[] $openAPINullablesSetToNull
     */
    private function setOpenAPINullablesSetToNull(array $openAPINullablesSetToNull): void
    {
        $this->openAPINullablesSetToNull = $openAPINullablesSetToNull;
    }

    /**
     * Checks if a property is nullable
     *
     * @param string $property
     * @return bool
     */
    public static function isNullable(string $property): bool
    {
        return self::openAPINullables()[$property] ?? false;
    }

    /**
     * Checks if a nullable property is set to null.
     *
     * @param string $property
     * @return bool
     */
    public function isNullableSetToNull(string $property): bool
    {
        return in_array($property, $this->getOpenAPINullablesSetToNull(), true);
    }

    /**
     * Array of attributes where the key is the local name,
     * and the value is the original name
     *
     * @var string[]
     */
    protected static $attributeMap = [
        'watermark_id' => 'watermark_id',
        'already_optimal' => 'already_optimal',
        'already_optimal_kind' => 'already_optimal_kind',
        'estimated_saving_pct' => 'estimated_saving_pct'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'watermark_id' => 'setWatermarkId',
        'already_optimal' => 'setAlreadyOptimal',
        'already_optimal_kind' => 'setAlreadyOptimalKind',
        'estimated_saving_pct' => 'setEstimatedSavingPct'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'watermark_id' => 'getWatermarkId',
        'already_optimal' => 'getAlreadyOptimal',
        'already_optimal_kind' => 'getAlreadyOptimalKind',
        'estimated_saving_pct' => 'getEstimatedSavingPct'
    ];

    /**
     * Array of attributes where the key is the local name,
     * and the value is the original name
     *
     * @return array
     */
    public static function attributeMap()
    {
        return self::$attributeMap;
    }

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @return array
     */
    public static function setters()
    {
        return self::$setters;
    }

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @return array
     */
    public static function getters()
    {
        return self::$getters;
    }

    /**
     * The original name of the model.
     *
     * @return string
     */
    public function getModelName()
    {
        return self::$openAPIModelName;
    }

    public const ALREADY_OPTIMAL_KIND_NOT_SMALLER = 'not_smaller';

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getAlreadyOptimalKindAllowableValues()
    {
        return [
            self::ALREADY_OPTIMAL_KIND_NOT_SMALLER,
        ];
    }

    /**
     * Associative array for storing property values
     *
     * @var mixed[]
     */
    protected $container = [];

    /**
     * Constructor
     *
     * @param mixed[]|null $data Associated array of property values
     *                      initializing the model
     */
    public function __construct(?array $data = null)
    {
        $this->setIfExists('watermark_id', $data ?? [], null);
        $this->setIfExists('already_optimal', $data ?? [], null);
        $this->setIfExists('already_optimal_kind', $data ?? [], null);
        $this->setIfExists('estimated_saving_pct', $data ?? [], null);
    }

    /**
     * Sets $this->container[$variableName] to the given data or to the given default Value; if $variableName
     * is nullable and its value is set to null in the $fields array, then mark it as "set to null" in the
     * $this->openAPINullablesSetToNull array
     *
     * @param string $variableName
     * @param array  $fields
     * @param mixed  $defaultValue
     */
    private function setIfExists(string $variableName, array $fields, $defaultValue): void
    {
        if (self::isNullable($variableName) && array_key_exists($variableName, $fields) && is_null($fields[$variableName])) {
            $this->openAPINullablesSetToNull[] = $variableName;
        }

        $this->container[$variableName] = $fields[$variableName] ?? $defaultValue;
    }

    /**
     * Show all the invalid properties with reasons.
     *
     * @return array invalid properties with reasons
     */
    public function listInvalidProperties()
    {
        $invalidProperties = [];

        $allowedValues = $this->getAlreadyOptimalKindAllowableValues();
        if (!is_null($this->container['already_optimal_kind']) && !in_array($this->container['already_optimal_kind'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'already_optimal_kind', must be one of '%s'",
                $this->container['already_optimal_kind'],
                implode("', '", $allowedValues)
            );
        }

        if (!is_null($this->container['estimated_saving_pct']) && ($this->container['estimated_saving_pct'] > 100)) {
            $invalidProperties[] = "invalid value for 'estimated_saving_pct', must be smaller than or equal to 100.";
        }

        if (!is_null($this->container['estimated_saving_pct']) && ($this->container['estimated_saving_pct'] < 0)) {
            $invalidProperties[] = "invalid value for 'estimated_saving_pct', must be bigger than or equal to 0.";
        }

        return $invalidProperties;
    }

    /**
     * Validate all the properties in the model
     * return true if all passed
     *
     * @return bool True if all properties are valid
     */
    public function valid()
    {
        return count($this->listInvalidProperties()) === 0;
    }


    /**
     * Gets watermark_id
     *
     * @return string|null
     */
    public function getWatermarkId()
    {
        return $this->container['watermark_id'];
    }

    /**
     * Sets watermark_id
     *
     * @param string|null $watermark_id UUIDv7 of the watermark embedded by an `audio_watermark` operation (for later decode/verify). **Display-only / not yet populated** — gated on the audio_watermark Lambda (`EvPl5fkH`, B3) + the watermark registry (B2, deferred). The field + whitelist ship now (additive) so the result_metadata pipeline + read projection land without a later contract bump; absent in practice until B3 is live.
     *
     * @return self
     */
    public function setWatermarkId($watermark_id)
    {
        if (is_null($watermark_id)) {
            throw new \InvalidArgumentException('non-nullable watermark_id cannot be null');
        }
        $this->container['watermark_id'] = $watermark_id;

        return $this;
    }

    /**
     * Gets already_optimal
     *
     * @return bool|null
     */
    public function getAlreadyOptimal()
    {
        return $this->container['already_optimal'];
    }

    /**
     * Sets already_optimal
     *
     * @param bool|null $already_optimal `true` when the operation completed by returning the ORIGINAL file unchanged, because compressing it would not have made it smaller (or the source was already efficiently encoded). The operation is a success, not a failure: `result` is the original. Show it as \"already optimised\", not as \"same size\". On an ordinary result it is absent or `false`; treat the two the same. Projected by the API from the wire `OperationMetrics.already_optimal` (ticket `roNRMilt`). **Charged nothing** (owner decision 645(4), `schemas/pricing-policy.yaml` `charge.not_charged`): the operation's cost is refunded; other operations in the job are charged as usual. Applies to a completed `compress` on the resolved `same_format` route (`output_format` original or absent, or, for an image or video input only, equal to the input's format, for video its container as the option's `same_format_inputs` lists it; NOT the audio format-change facade, which serves every explicit audio `output_format`, even the input's own, as one convert pass, where the original is not what was asked for). A same-format compress that cannot shrink the file returns this, not `output_too_large` — but ONLY when the original satisfies EVERY option the request set (e.g. not when it asks for a trim, a different channel count, sample rate or bitrate, or new image dimensions); otherwise the failure is `output_too_large` (CvaZWNzO). ⚠️ **Today this holds for SHORT-FORM compress only.** Long-form compress still fails `output_too_large` until lambdas ships its long-form copy path; do not promise \"already optimised\" or \"no charge\" for a long-form file before then. The no-charge rule is live on the API (code + deployed flag, 2026-10-16; no refunded prod row observed yet) except for a long-form fan-out compress and reservations made before per-job pricing (`charge.not_charged_api_today`). `already_optimal_kind` says which kind of \"already optimised\" it was.
     *
     * @return self
     */
    public function setAlreadyOptimal($already_optimal)
    {
        if (is_null($already_optimal)) {
            throw new \InvalidArgumentException('non-nullable already_optimal cannot be null');
        }
        $this->container['already_optimal'] = $already_optimal;

        return $this;
    }

    /**
     * Gets already_optimal_kind
     *
     * @return string|null
     */
    public function getAlreadyOptimalKind()
    {
        return $this->container['already_optimal_kind'];
    }

    /**
     * Sets already_optimal_kind
     *
     * @param string|null $already_optimal_kind OPTIONAL, only with `already_optimal: true`: WHY the original was returned. `not_smaller` — the file was compressed and the result was not smaller, so there is no quality trade-off to explain. It is the only kind any worker produces today (no production path declines to encode an efficient source). Absent, or a value you do not know: show neutral \"already optimised\" copy. Contract-first (card `cDZuuyg8`): projected from the wire `OperationMetrics.already_optimal_kind` once workers emit it.
     *
     * @return self
     */
    public function setAlreadyOptimalKind($already_optimal_kind)
    {
        if (is_null($already_optimal_kind)) {
            throw new \InvalidArgumentException('non-nullable already_optimal_kind cannot be null');
        }
        $allowedValues = $this->getAlreadyOptimalKindAllowableValues();
        if (!in_array($already_optimal_kind, $allowedValues, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'already_optimal_kind', must be one of '%s'",
                    $already_optimal_kind,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['already_optimal_kind'] = $already_optimal_kind;

        return $this;
    }

    /**
     * Gets estimated_saving_pct
     *
     * @return float|null
     */
    public function getEstimatedSavingPct()
    {
        return $this->container['estimated_saving_pct'];
    }

    /**
     * Sets estimated_saving_pct
     *
     * @param float|null $estimated_saving_pct OPTIONAL, only with `already_optimal: true`: the worker's ESTIMATE of how much smaller, as a percentage of the input size, a re-encode would have made the file, when it declined before encoding. Absent when no estimate was made. An estimate, not a guarantee. Projected from the wire `OperationMetrics.estimated_saving_pct`.
     *
     * @return self
     */
    public function setEstimatedSavingPct($estimated_saving_pct)
    {
        if (is_null($estimated_saving_pct)) {
            throw new \InvalidArgumentException('non-nullable estimated_saving_pct cannot be null');
        }

        if (($estimated_saving_pct > 100)) {
            throw new \InvalidArgumentException('invalid value for $estimated_saving_pct when calling OperationResultMetadata., must be smaller than or equal to 100.');
        }
        if (($estimated_saving_pct < 0)) {
            throw new \InvalidArgumentException('invalid value for $estimated_saving_pct when calling OperationResultMetadata., must be bigger than or equal to 0.');
        }

        $this->container['estimated_saving_pct'] = $estimated_saving_pct;

        return $this;
    }
    /**
     * Returns true if offset exists. False otherwise.
     *
     * @param integer|string $offset Offset
     *
     * @return boolean
     */
    public function offsetExists(mixed $offset): bool
    {
        return isset($this->container[$offset]);
    }

    /**
     * Gets offset.
     *
     * @param integer|string $offset Offset
     *
     * @return mixed|null
     */
    #[\ReturnTypeWillChange]
    public function offsetGet(mixed $offset)
    {
        return $this->container[$offset] ?? null;
    }

    /**
     * Sets value based on offset.
     *
     * @param int|null $offset Offset
     * @param mixed    $value  Value to be set
     *
     * @return void
     */
    public function offsetSet($offset, $value): void
    {
        if (is_null($offset)) {
            $this->container[] = $value;
        } else {
            $this->container[$offset] = $value;
        }
    }

    /**
     * Unsets offset.
     *
     * @param integer|string $offset Offset
     *
     * @return void
     */
    public function offsetUnset(mixed $offset): void
    {
        unset($this->container[$offset]);
    }

    /**
     * Serializes the object to a value that can be serialized natively by json_encode().
     * @link https://www.php.net/manual/en/jsonserializable.jsonserialize.php
     *
     * @return mixed Returns data which can be serialized by json_encode(), which is a value
     * of any type other than a resource.
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize()
    {
       return ObjectSerializer::sanitizeForSerialization($this);
    }

    /**
     * Gets the string presentation of the object
     *
     * @return string
     */
    public function __toString()
    {
        return json_encode(
            ObjectSerializer::sanitizeForSerialization($this),
            JSON_PRETTY_PRINT
        );
    }

    /**
     * Gets a header-safe presentation of the object
     *
     * @return string
     */
    public function toHeaderValue()
    {
        return json_encode(ObjectSerializer::sanitizeForSerialization($this));
    }
}


