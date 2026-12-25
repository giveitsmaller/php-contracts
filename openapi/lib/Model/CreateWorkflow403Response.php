<?php
/**
 * CreateWorkflow403Response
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
 * CreateWorkflow403Response Class Doc Comment
 *
 * @category Class
 * @package  Gisl\Generated\OpenApi
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 * @implements \ArrayAccess<string, mixed>
 */
class CreateWorkflow403Response implements ModelInterface, ArrayAccess, \JsonSerializable
{
    public const DISCRIMINATOR = 'error_type';

    /**
     * The original name of the model.
     *
     * @var string
     */
    protected static $openAPIModelName = 'createWorkflow_403_response';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var string[]
     */
    protected static $openAPITypes = [
        'success' => 'bool',
        'error' => 'string',
        'message' => 'string',
        'message_key' => 'string',
        'locale' => 'string',
        'message_params' => 'array<string,mixed>',
        'error_type' => 'string',
        'restriction_kind' => '\Gisl\Generated\OpenApi\Model\TierRestrictionKind',
        'current_tier' => '\Gisl\Generated\OpenApi\Model\UserTier',
        'required_tier' => '\Gisl\Generated\OpenApi\Model\UserTier',
        'violations' => '\Gisl\Generated\OpenApi\Model\FeatureViolation[]',
        'operation' => '\Gisl\Generated\OpenApi\Model\OperationType',
        'allowance' => 'int',
        'remaining' => 'int',
        'cost' => 'int',
        'limit' => 'string',
        'actual' => 'int',
        'maximum' => 'int'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var string[]
     * @phpstan-var array<string, string|null>
     * @psalm-var array<string, string|null>
     */
    protected static $openAPIFormats = [
        'success' => null,
        'error' => null,
        'message' => null,
        'message_key' => null,
        'locale' => null,
        'message_params' => null,
        'error_type' => null,
        'restriction_kind' => null,
        'current_tier' => null,
        'required_tier' => null,
        'violations' => null,
        'operation' => null,
        'allowance' => null,
        'remaining' => null,
        'cost' => null,
        'limit' => null,
        'actual' => null,
        'maximum' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var boolean[]
     */
    protected static array $openAPINullables = [
        'success' => false,
        'error' => false,
        'message' => false,
        'message_key' => false,
        'locale' => false,
        'message_params' => false,
        'error_type' => false,
        'restriction_kind' => false,
        'current_tier' => false,
        'required_tier' => false,
        'violations' => false,
        'operation' => false,
        'allowance' => false,
        'remaining' => false,
        'cost' => false,
        'limit' => false,
        'actual' => false,
        'maximum' => false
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
        'success' => 'success',
        'error' => 'error',
        'message' => 'message',
        'message_key' => 'message_key',
        'locale' => 'locale',
        'message_params' => 'message_params',
        'error_type' => 'error_type',
        'restriction_kind' => 'restriction_kind',
        'current_tier' => 'current_tier',
        'required_tier' => 'required_tier',
        'violations' => 'violations',
        'operation' => 'operation',
        'allowance' => 'allowance',
        'remaining' => 'remaining',
        'cost' => 'cost',
        'limit' => 'limit',
        'actual' => 'actual',
        'maximum' => 'maximum'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'success' => 'setSuccess',
        'error' => 'setError',
        'message' => 'setMessage',
        'message_key' => 'setMessageKey',
        'locale' => 'setLocale',
        'message_params' => 'setMessageParams',
        'error_type' => 'setErrorType',
        'restriction_kind' => 'setRestrictionKind',
        'current_tier' => 'setCurrentTier',
        'required_tier' => 'setRequiredTier',
        'violations' => 'setViolations',
        'operation' => 'setOperation',
        'allowance' => 'setAllowance',
        'remaining' => 'setRemaining',
        'cost' => 'setCost',
        'limit' => 'setLimit',
        'actual' => 'setActual',
        'maximum' => 'setMaximum'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'success' => 'getSuccess',
        'error' => 'getError',
        'message' => 'getMessage',
        'message_key' => 'getMessageKey',
        'locale' => 'getLocale',
        'message_params' => 'getMessageParams',
        'error_type' => 'getErrorType',
        'restriction_kind' => 'getRestrictionKind',
        'current_tier' => 'getCurrentTier',
        'required_tier' => 'getRequiredTier',
        'violations' => 'getViolations',
        'operation' => 'getOperation',
        'allowance' => 'getAllowance',
        'remaining' => 'getRemaining',
        'cost' => 'getCost',
        'limit' => 'getLimit',
        'actual' => 'getActual',
        'maximum' => 'getMaximum'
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

    public const ERROR_ABUSE_DETECTED = 'ABUSE_DETECTED';
    public const ERROR_TYPE_ABUSE_DETECTED = 'abuse_detected';
    public const ERROR_TYPE_TIER_RESTRICTION = 'tier_restriction';
    public const ERROR_TYPE_FEATURE_TIER_RESTRICTED = 'feature_tier_restricted';
    public const ERROR_TYPE_ANONYMOUS_OPERATION_NOT_ALLOWED = 'anonymous_operation_not_allowed';
    public const ERROR_TYPE_ANONYMOUS_QUOTA_EXHAUSTED = 'anonymous_quota_exhausted';
    public const ERROR_TYPE_ANONYMOUS_LIMIT_EXCEEDED = 'anonymous_limit_exceeded';
    public const LIMIT_VIDEO_DURATION_SECONDS = 'video_duration_seconds';

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getErrorTypeAllowableValues()
    {
        return [
            self::ERROR_TYPE_ABUSE_DETECTED,
            self::ERROR_TYPE_TIER_RESTRICTION,
            self::ERROR_TYPE_FEATURE_TIER_RESTRICTED,
            self::ERROR_TYPE_ANONYMOUS_OPERATION_NOT_ALLOWED,
            self::ERROR_TYPE_ANONYMOUS_QUOTA_EXHAUSTED,
            self::ERROR_TYPE_ANONYMOUS_LIMIT_EXCEEDED,
        ];
    }

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getLimitAllowableValues()
    {
        return [
            self::LIMIT_VIDEO_DURATION_SECONDS,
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
        $this->setIfExists('success', $data ?? [], null);
        $this->setIfExists('error', $data ?? [], null);
        $this->setIfExists('message', $data ?? [], null);
        $this->setIfExists('message_key', $data ?? [], null);
        $this->setIfExists('locale', $data ?? [], null);
        $this->setIfExists('message_params', $data ?? [], null);
        $this->setIfExists('error_type', $data ?? [], null);
        $this->setIfExists('restriction_kind', $data ?? [], null);
        $this->setIfExists('current_tier', $data ?? [], null);
        $this->setIfExists('required_tier', $data ?? [], null);
        $this->setIfExists('violations', $data ?? [], null);
        $this->setIfExists('operation', $data ?? [], null);
        $this->setIfExists('allowance', $data ?? [], null);
        $this->setIfExists('remaining', $data ?? [], null);
        $this->setIfExists('cost', $data ?? [], null);
        $this->setIfExists('limit', $data ?? [], null);
        $this->setIfExists('actual', $data ?? [], null);
        $this->setIfExists('maximum', $data ?? [], null);

        // Initialize discriminator property with the model name.
        $this->container['error_type'] ??= static::$openAPIModelName;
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

        if ($this->container['success'] === null) {
            $invalidProperties[] = "'success' can't be null";
        }

        if ($this->container['error'] === null) {
            $invalidProperties[] = "'error' can't be null";
        }

        if ($this->container['error_type'] === null) {
            $invalidProperties[] = "'error_type' can't be null";
        }
        $allowedValues = $this->getErrorTypeAllowableValues();
        if (!is_null($this->container['error_type']) && !in_array($this->container['error_type'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'error_type', must be one of '%s'",
                $this->container['error_type'],
                implode("', '", $allowedValues)
            );
        }

        if (!is_null($this->container['violations']) && ((count($this->container['violations']) < 1))) {
            $invalidProperties[] = "invalid value for 'violations', number of items must be greater than or equal to 1.";
        }

        if (!is_null($this->container['allowance']) && (($this->container['allowance'] < 0))) {
            $invalidProperties[] = "invalid value for 'allowance', must be bigger than or equal to 0.";
        }

        if (!is_null($this->container['remaining']) && (($this->container['remaining'] < 0))) {
            $invalidProperties[] = "invalid value for 'remaining', must be bigger than or equal to 0.";
        }

        if (!is_null($this->container['cost']) && (($this->container['cost'] < 1))) {
            $invalidProperties[] = "invalid value for 'cost', must be bigger than or equal to 1.";
        }

        $allowedValues = $this->getLimitAllowableValues();
        if (!is_null($this->container['limit']) && !in_array($this->container['limit'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'limit', must be one of '%s'",
                $this->container['limit'],
                implode("', '", $allowedValues)
            );
        }

        if (!is_null($this->container['actual']) && (($this->container['actual'] < 0))) {
            $invalidProperties[] = "invalid value for 'actual', must be bigger than or equal to 0.";
        }

        if (!is_null($this->container['maximum']) && (($this->container['maximum'] < 0))) {
            $invalidProperties[] = "invalid value for 'maximum', must be bigger than or equal to 0.";
        }

        // oneOf (HMvRivg8): the value must complete at least one branch -
        // all its required fields, and its fixed (discriminator) values.
        $matchesABranch = false;
        foreach ([[['current_tier', 'error', 'error_type', 'restriction_kind', 'success'], ['error_type' => 'tier_restriction', 'success' => false]], [['error', 'error_type', 'success', 'violations'], ['error_type' => 'feature_tier_restricted', 'success' => false]], [['error', 'error_type', 'operation', 'success'], ['error' => 'ANONYMOUS_OPERATION_NOT_ALLOWED', 'error_type' => 'anonymous_operation_not_allowed', 'success' => false]], [['allowance', 'cost', 'error', 'error_type', 'remaining', 'success'], ['error' => 'ANONYMOUS_QUOTA_EXHAUSTED', 'error_type' => 'anonymous_quota_exhausted', 'success' => false]], [['actual', 'error', 'error_type', 'limit', 'maximum', 'success'], ['error' => 'ANONYMOUS_LIMIT_EXCEEDED', 'error_type' => 'anonymous_limit_exceeded', 'limit' => 'video_duration_seconds', 'success' => false]], [['error', 'error_type', 'success'], ['error' => 'ABUSE_DETECTED', 'error_type' => 'abuse_detected', 'success' => false]]] as [$branchRequired, $branchFixed]) {
            if (array_filter($branchRequired, fn (string $key): bool => $this->container[$key] === null && !$this->isNullableSetToNull($key)) === []
                && array_filter($branchFixed, fn ($value, string $key): bool => $this->container[$key] !== $value, ARRAY_FILTER_USE_BOTH) === []) {
                $matchesABranch = true;
                break;
            }
        }
        if (!$matchesABranch) {
            $invalidProperties[] = "matches no oneOf branch: needs all of {current_tier, error, error_type=tier_restriction, restriction_kind, success=False} or {error, error_type=feature_tier_restricted, success=False, violations} or {error=ANONYMOUS_OPERATION_NOT_ALLOWED, error_type=anonymous_operation_not_allowed, operation, success=False} or {allowance, cost, error=ANONYMOUS_QUOTA_EXHAUSTED, error_type=anonymous_quota_exhausted, remaining, success=False} or {actual, error=ANONYMOUS_LIMIT_EXCEEDED, error_type=anonymous_limit_exceeded, limit=video_duration_seconds, maximum, success=False} or {error=ABUSE_DETECTED, error_type=abuse_detected, success=False}";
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
     * Gets success
     *
     * @return bool
     */
    public function getSuccess()
    {
        return $this->container['success'];
    }

    /**
     * Sets success
     *
     * @param bool $success success
     *
     * @return self
     */
    public function setSuccess($success)
    {
        if (is_null($success)) {
            throw new \InvalidArgumentException('non-nullable success cannot be null');
        }
        $this->container['success'] = $success;

        return $this;
    }

    /**
     * Gets error
     *
     * @return string
     */
    public function getError()
    {
        return $this->container['error'];
    }

    /**
     * Sets error
     *
     * @param string $error error
     *
     * @return self
     */
    public function setError($error)
    {
        if (is_null($error)) {
            throw new \InvalidArgumentException('non-nullable error cannot be null');
        }
        $this->container['error'] = $error;

        return $this;
    }

    /**
     * Gets message
     *
     * @return string|null
     */
    public function getMessage()
    {
        return $this->container['message'];
    }

    /**
     * Sets message
     *
     * @param string|null $message Human-readable error message, localised per the request's `Accept-Language` header (fallback locale `en-GB`). The response carries `Content-Language: <locale>` + `Vary: Accept-Language` headers. **Never parse this field for control flow** — it changes per locale.
     *
     * @return self
     */
    public function setMessage($message)
    {
        if (is_null($message)) {
            throw new \InvalidArgumentException('non-nullable message cannot be null');
        }
        $this->container['message'] = $message;

        return $this;
    }

    /**
     * Gets message_key
     *
     * @return string|null
     */
    public function getMessageKey()
    {
        return $this->container['message_key'];
    }

    /**
     * Sets message_key
     *
     * @param string|null $message_key Stable canonical lookup key for the message (e.g. `error.balance_exhausted.add_credits`, `error.upload_size_exceeds_tier`). Never localised. SDK + frontend translation layers gate on this for client-side i18n catalogs (per ticket X19, cross-repo SDK companion work). Stable across server message-prose updates.
     *
     * @return self
     */
    public function setMessageKey($message_key)
    {
        if (is_null($message_key)) {
            throw new \InvalidArgumentException('non-nullable message_key cannot be null');
        }
        $this->container['message_key'] = $message_key;

        return $this;
    }

    /**
     * Gets locale
     *
     * @return string|null
     */
    public function getLocale()
    {
        return $this->container['locale'];
    }

    /**
     * Sets locale
     *
     * @param string|null $locale BCP 47 locale tag echoing the resolved `Content-Language` response header value. Currently always `en-GB` (the only committed locale per `info.description` Localisation block + ticket [`4GKyuYo6`](https://trello.com/c/4GKyuYo6)); additional values will appear here when their catalogs ship. Lets the SDK confirm which locale the server selected when the request used q-value negotiation across multiple `Accept-Language` values.
     *
     * @return self
     */
    public function setLocale($locale)
    {
        if (is_null($locale)) {
            throw new \InvalidArgumentException('non-nullable locale cannot be null');
        }
        $this->container['locale'] = $locale;

        return $this;
    }

    /**
     * Gets message_params
     *
     * @return array<string,mixed>|null
     */
    public function getMessageParams()
    {
        return $this->container['message_params'];
    }

    /**
     * Sets message_params
     *
     * @param array<string,mixed>|null $message_params Optional interpolation values for the localised `message`. Keys are stable parameter names referenced by the translation table (e.g. `{ \"filename\": \"photo.heic\", \"max_size_mb\": 100 }`). **Excludes cost / monetary numbers** per plan v5 §F11 round-13 narrowing — pricing-related localisation reads numeric state from `GET /api/v2/credits/balance`, not from this field. Values are JSON-native scalars (`string` / `integer` / `number` / `boolean` / `null`) — no nested objects, to keep translation-table integration simple.
     *
     * @return self
     */
    public function setMessageParams($message_params)
    {
        if (is_null($message_params)) {
            throw new \InvalidArgumentException('non-nullable message_params cannot be null');
        }
        $this->container['message_params'] = $message_params;

        return $this;
    }

    /**
     * Gets error_type
     *
     * @return string
     */
    public function getErrorType()
    {
        return $this->container['error_type'];
    }

    /**
     * Sets error_type
     *
     * @param string $error_type Discriminator for the 403 oneOf. Always `abuse_detected` for this envelope.
     *
     * @return self
     */
    public function setErrorType($error_type)
    {
        if (is_null($error_type)) {
            throw new \InvalidArgumentException('non-nullable error_type cannot be null');
        }
        $allowedValues = $this->getErrorTypeAllowableValues();
        if (!in_array($error_type, $allowedValues, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'error_type', must be one of '%s'",
                    $error_type,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['error_type'] = $error_type;

        return $this;
    }

    /**
     * Gets restriction_kind
     *
     * @return \Gisl\Generated\OpenApi\Model\TierRestrictionKind
     */
    public function getRestrictionKind()
    {
        return $this->container['restriction_kind'];
    }

    /**
     * Sets restriction_kind
     *
     * @param \Gisl\Generated\OpenApi\Model\TierRestrictionKind $restriction_kind restriction_kind
     *
     * @return self
     */
    public function setRestrictionKind($restriction_kind)
    {
        if (is_null($restriction_kind)) {
            throw new \InvalidArgumentException('non-nullable restriction_kind cannot be null');
        }
        $this->container['restriction_kind'] = $restriction_kind;

        return $this;
    }

    /**
     * Gets current_tier
     *
     * @return \Gisl\Generated\OpenApi\Model\UserTier
     */
    public function getCurrentTier()
    {
        return $this->container['current_tier'];
    }

    /**
     * Sets current_tier
     *
     * @param \Gisl\Generated\OpenApi\Model\UserTier $current_tier current_tier
     *
     * @return self
     */
    public function setCurrentTier($current_tier)
    {
        if (is_null($current_tier)) {
            throw new \InvalidArgumentException('non-nullable current_tier cannot be null');
        }
        $this->container['current_tier'] = $current_tier;

        return $this;
    }

    /**
     * Gets required_tier
     *
     * @return \Gisl\Generated\OpenApi\Model\UserTier|null
     */
    public function getRequiredTier()
    {
        return $this->container['required_tier'];
    }

    /**
     * Sets required_tier
     *
     * @param \Gisl\Generated\OpenApi\Model\UserTier|null $required_tier required_tier
     *
     * @return self
     */
    public function setRequiredTier($required_tier)
    {
        if (is_null($required_tier)) {
            throw new \InvalidArgumentException('non-nullable required_tier cannot be null');
        }
        $this->container['required_tier'] = $required_tier;

        return $this;
    }

    /**
     * Gets violations
     *
     * @return \Gisl\Generated\OpenApi\Model\FeatureViolation[]
     */
    public function getViolations()
    {
        return $this->container['violations'];
    }

    /**
     * Sets violations
     *
     * @param \Gisl\Generated\OpenApi\Model\FeatureViolation[] $violations One entry per tier-gated feature. Each `FeatureViolation` MUST set `required_tier` to the tier that would satisfy the request.
     *
     * @return self
     */
    public function setViolations($violations)
    {
        if (is_null($violations)) {
            throw new \InvalidArgumentException('non-nullable violations cannot be null');
        }


        if ((count($violations) < 1)) {
            throw new \InvalidArgumentException('invalid length for $violations when calling CreateWorkflow403Response., number of items must be greater than or equal to 1.');
        }
        $this->container['violations'] = $violations;

        return $this;
    }

    /**
     * Gets operation
     *
     * @return \Gisl\Generated\OpenApi\Model\OperationType
     */
    public function getOperation()
    {
        return $this->container['operation'];
    }

    /**
     * Sets operation
     *
     * @param \Gisl\Generated\OpenApi\Model\OperationType $operation The first operation in the request body that an anonymous caller may not run.
     *
     * @return self
     */
    public function setOperation($operation)
    {
        if (is_null($operation)) {
            throw new \InvalidArgumentException('non-nullable operation cannot be null');
        }
        $this->container['operation'] = $operation;

        return $this;
    }

    /**
     * Gets allowance
     *
     * @return int
     */
    public function getAllowance()
    {
        return $this->container['allowance'];
    }

    /**
     * Sets allowance
     *
     * @param int $allowance Credits per rolling 24 h for this IP (the policy value).
     *
     * @return self
     */
    public function setAllowance($allowance)
    {
        if (is_null($allowance)) {
            throw new \InvalidArgumentException('non-nullable allowance cannot be null');
        }

        if (($allowance < 0)) {
            throw new \InvalidArgumentException('invalid value for $allowance when calling CreateWorkflow403Response., must be bigger than or equal to 0.');
        }

        $this->container['allowance'] = $allowance;

        return $this;
    }

    /**
     * Gets remaining
     *
     * @return int
     */
    public function getRemaining()
    {
        return $this->container['remaining'];
    }

    /**
     * Sets remaining
     *
     * @param int $remaining Credits left in the window when the request was refused.
     *
     * @return self
     */
    public function setRemaining($remaining)
    {
        if (is_null($remaining)) {
            throw new \InvalidArgumentException('non-nullable remaining cannot be null');
        }

        if (($remaining < 0)) {
            throw new \InvalidArgumentException('invalid value for $remaining when calling CreateWorkflow403Response., must be bigger than or equal to 0.');
        }

        $this->container['remaining'] = $remaining;

        return $this;
    }

    /**
     * Gets cost
     *
     * @return int
     */
    public function getCost()
    {
        return $this->container['cost'];
    }

    /**
     * Sets cost
     *
     * @param int $cost What this request would have charged. When it exceeds `allowance`, the request can never fit and `Retry-After` is absent.
     *
     * @return self
     */
    public function setCost($cost)
    {
        if (is_null($cost)) {
            throw new \InvalidArgumentException('non-nullable cost cannot be null');
        }

        if (($cost < 1)) {
            throw new \InvalidArgumentException('invalid value for $cost when calling CreateWorkflow403Response., must be bigger than or equal to 1.');
        }

        $this->container['cost'] = $cost;

        return $this;
    }

    /**
     * Gets limit
     *
     * @return string
     */
    public function getLimit()
    {
        return $this->container['limit'];
    }

    /**
     * Sets limit
     *
     * @param string $limit Which guest limit was exceeded. OPEN: a consumer that does not know a value shows the envelope's localised message. `video_duration_seconds` is only ever sent for a MEASURED duration: a guest video whose duration is unknown (the probe could not measure one, or had not landed within `video.probe_wait_bound_seconds` of the upload) is allowed, not refused, as an ordinary guest create that reserves allowance credits and counts against the guest create rate limits (owner decision 648, `schemas/anonymous-policy.yaml` `video.unknown_duration`).
     *
     * @return self
     */
    public function setLimit($limit)
    {
        if (is_null($limit)) {
            throw new \InvalidArgumentException('non-nullable limit cannot be null');
        }
        $allowedValues = $this->getLimitAllowableValues();
        if (!in_array($limit, $allowedValues, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'limit', must be one of '%s'",
                    $limit,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['limit'] = $limit;

        return $this;
    }

    /**
     * Gets actual
     *
     * @return int
     */
    public function getActual()
    {
        return $this->container['actual'];
    }

    /**
     * Sets actual
     *
     * @param int $actual The input's value, in the unit `limit` names (seconds, rounded up).
     *
     * @return self
     */
    public function setActual($actual)
    {
        if (is_null($actual)) {
            throw new \InvalidArgumentException('non-nullable actual cannot be null');
        }

        if (($actual < 0)) {
            throw new \InvalidArgumentException('invalid value for $actual when calling CreateWorkflow403Response., must be bigger than or equal to 0.');
        }

        $this->container['actual'] = $actual;

        return $this;
    }

    /**
     * Gets maximum
     *
     * @return int
     */
    public function getMaximum()
    {
        return $this->container['maximum'];
    }

    /**
     * Sets maximum
     *
     * @param int $maximum The guest limit, from `schemas/anonymous-policy.yaml`.
     *
     * @return self
     */
    public function setMaximum($maximum)
    {
        if (is_null($maximum)) {
            throw new \InvalidArgumentException('non-nullable maximum cannot be null');
        }

        if (($maximum < 0)) {
            throw new \InvalidArgumentException('invalid value for $maximum when calling CreateWorkflow403Response., must be bigger than or equal to 0.');
        }

        $this->container['maximum'] = $maximum;

        return $this;
    }
    /**
     * Keys this value carries that no oneOf arm declares (A1YdQY5Q). Kept verbatim so a
     * newer server's additive arm is not dropped on hydrate. Not part of openAPITypes,
     * attributeMap, setters or getters, and it does not change valid().
     *
     * @var array<string, mixed>
     */
    protected array $undeclaredProperties = [];

    /**
     * Returns the keys this value carries that no oneOf arm declares.
     *
     * @return array<string, mixed>
     */
    public function getUndeclaredProperties(): array
    {
        return $this->undeclaredProperties;
    }

    /**
     * Sets the keys this value carries that no oneOf arm declares.
     *
     * @param array<string, mixed> $undeclaredProperties Wire key => raw value
     *
     * @return self
     */
    public function setUndeclaredProperties(array $undeclaredProperties): self
    {
        $this->undeclaredProperties = $undeclaredProperties;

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


