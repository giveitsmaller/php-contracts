<?php
/**
 * OperationResponse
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

use \ArrayAccess;
use \Gisl\Generated\OpenApi\ObjectSerializer;

/**
 * OperationResponse Class Doc Comment
 *
 * @category Class
 * @description Operation status within a job response
 * @package  Gisl\Generated\OpenApi
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 * @implements \ArrayAccess<string, mixed>
 */
class OperationResponse implements ModelInterface, ArrayAccess, \JsonSerializable
{
    public const DISCRIMINATOR = null;

    /**
     * The original name of the model.
     *
     * @var string
     */
    protected static $openAPIModelName = 'OperationResponse';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var string[]
     */
    protected static $openAPITypes = [
        'id' => 'string',
        'type' => '\Gisl\Generated\OpenApi\Model\OperationType',
        'status' => '\Gisl\Generated\OpenApi\Model\OperationStatus',
        'queued_at' => '\DateTime',
        'started_at' => '\DateTime',
        'completed_at' => '\DateTime',
        'progress' => 'int',
        'result' => '\Gisl\Generated\OpenApi\Model\OperationResult',
        'result_metadata' => '\Gisl\Generated\OpenApi\Model\OperationResultMetadata',
        'error_code' => 'string',
        'error_message' => 'string',
        'message_key' => 'string',
        'message_params' => 'array<string,mixed>',
        'attempt_count' => 'int',
        'attempt_budget' => 'int',
        'failure_attribution' => '\Gisl\Generated\OpenApi\Model\FailureAttribution',
        'requested_operations' => '\Gisl\Generated\OpenApi\Model\OperationType[]'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var string[]
     * @phpstan-var array<string, string|null>
     * @psalm-var array<string, string|null>
     */
    protected static $openAPIFormats = [
        'id' => 'uuid',
        'type' => null,
        'status' => null,
        'queued_at' => 'date-time',
        'started_at' => 'date-time',
        'completed_at' => 'date-time',
        'progress' => null,
        'result' => null,
        'result_metadata' => null,
        'error_code' => null,
        'error_message' => null,
        'message_key' => null,
        'message_params' => null,
        'attempt_count' => null,
        'attempt_budget' => null,
        'failure_attribution' => null,
        'requested_operations' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var boolean[]
     */
    protected static array $openAPINullables = [
        'id' => false,
        'type' => false,
        'status' => false,
        'queued_at' => false,
        'started_at' => false,
        'completed_at' => false,
        'progress' => false,
        'result' => false,
        'result_metadata' => false,
        'error_code' => false,
        'error_message' => false,
        'message_key' => false,
        'message_params' => false,
        'attempt_count' => false,
        'attempt_budget' => false,
        'failure_attribution' => false,
        'requested_operations' => false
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
        'id' => 'id',
        'type' => 'type',
        'status' => 'status',
        'queued_at' => 'queued_at',
        'started_at' => 'started_at',
        'completed_at' => 'completed_at',
        'progress' => 'progress',
        'result' => 'result',
        'result_metadata' => 'result_metadata',
        'error_code' => 'error_code',
        'error_message' => 'error_message',
        'message_key' => 'message_key',
        'message_params' => 'message_params',
        'attempt_count' => 'attempt_count',
        'attempt_budget' => 'attempt_budget',
        'failure_attribution' => 'failure_attribution',
        'requested_operations' => 'requested_operations'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'id' => 'setId',
        'type' => 'setType',
        'status' => 'setStatus',
        'queued_at' => 'setQueuedAt',
        'started_at' => 'setStartedAt',
        'completed_at' => 'setCompletedAt',
        'progress' => 'setProgress',
        'result' => 'setResult',
        'result_metadata' => 'setResultMetadata',
        'error_code' => 'setErrorCode',
        'error_message' => 'setErrorMessage',
        'message_key' => 'setMessageKey',
        'message_params' => 'setMessageParams',
        'attempt_count' => 'setAttemptCount',
        'attempt_budget' => 'setAttemptBudget',
        'failure_attribution' => 'setFailureAttribution',
        'requested_operations' => 'setRequestedOperations'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'id' => 'getId',
        'type' => 'getType',
        'status' => 'getStatus',
        'queued_at' => 'getQueuedAt',
        'started_at' => 'getStartedAt',
        'completed_at' => 'getCompletedAt',
        'progress' => 'getProgress',
        'result' => 'getResult',
        'result_metadata' => 'getResultMetadata',
        'error_code' => 'getErrorCode',
        'error_message' => 'getErrorMessage',
        'message_key' => 'getMessageKey',
        'message_params' => 'getMessageParams',
        'attempt_count' => 'getAttemptCount',
        'attempt_budget' => 'getAttemptBudget',
        'failure_attribution' => 'getFailureAttribution',
        'requested_operations' => 'getRequestedOperations'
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
        $this->setIfExists('id', $data ?? [], null);
        $this->setIfExists('type', $data ?? [], null);
        $this->setIfExists('status', $data ?? [], null);
        $this->setIfExists('queued_at', $data ?? [], null);
        $this->setIfExists('started_at', $data ?? [], null);
        $this->setIfExists('completed_at', $data ?? [], null);
        $this->setIfExists('progress', $data ?? [], null);
        $this->setIfExists('result', $data ?? [], null);
        $this->setIfExists('result_metadata', $data ?? [], null);
        $this->setIfExists('error_code', $data ?? [], null);
        $this->setIfExists('error_message', $data ?? [], null);
        $this->setIfExists('message_key', $data ?? [], null);
        $this->setIfExists('message_params', $data ?? [], null);
        $this->setIfExists('attempt_count', $data ?? [], null);
        $this->setIfExists('attempt_budget', $data ?? [], null);
        $this->setIfExists('failure_attribution', $data ?? [], null);
        $this->setIfExists('requested_operations', $data ?? [], null);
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

        if ($this->container['id'] === null) {
            $invalidProperties[] = "'id' can't be null";
        }
        if (!preg_match("/^[0-9a-f]{8}-[0-9a-f]{4}-7[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/", $this->container['id'])) {
            $invalidProperties[] = "invalid value for 'id', must be conform to the pattern /^[0-9a-f]{8}-[0-9a-f]{4}-7[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/.";
        }

        if ($this->container['type'] === null) {
            $invalidProperties[] = "'type' can't be null";
        }
        if ($this->container['status'] === null) {
            $invalidProperties[] = "'status' can't be null";
        }
        if (!is_null($this->container['progress']) && ($this->container['progress'] > 100)) {
            $invalidProperties[] = "invalid value for 'progress', must be smaller than or equal to 100.";
        }

        if (!is_null($this->container['progress']) && ($this->container['progress'] < 0)) {
            $invalidProperties[] = "invalid value for 'progress', must be bigger than or equal to 0.";
        }

        if (!is_null($this->container['message_key']) && !preg_match("/^[a-z][a-z0-9_]*(\\.[a-z][a-z0-9_]*)+$/", $this->container['message_key'])) {
            $invalidProperties[] = "invalid value for 'message_key', must be conform to the pattern /^[a-z][a-z0-9_]*(\\.[a-z][a-z0-9_]*)+$/.";
        }

        if (!is_null($this->container['attempt_count']) && ($this->container['attempt_count'] < 1)) {
            $invalidProperties[] = "invalid value for 'attempt_count', must be bigger than or equal to 1.";
        }

        if (!is_null($this->container['attempt_budget']) && ($this->container['attempt_budget'] < 1)) {
            $invalidProperties[] = "invalid value for 'attempt_budget', must be bigger than or equal to 1.";
        }

        if (!is_null($this->container['requested_operations']) && (count($this->container['requested_operations']) < 1)) {
            $invalidProperties[] = "invalid value for 'requested_operations', number of items must be greater than or equal to 1.";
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
     * Gets id
     *
     * @return string
     */
    public function getId()
    {
        return $this->container['id'];
    }

    /**
     * Sets id
     *
     * @param string $id UUID v7 format identifier (time-ordered)
     *
     * @return self
     */
    public function setId($id)
    {
        if (is_null($id)) {
            throw new \InvalidArgumentException('non-nullable id cannot be null');
        }

        if ((!preg_match("/^[0-9a-f]{8}-[0-9a-f]{4}-7[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/", ObjectSerializer::toString($id)))) {
            throw new \InvalidArgumentException("invalid value for \$id when calling OperationResponse., must conform to the pattern /^[0-9a-f]{8}-[0-9a-f]{4}-7[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/.");
        }

        $this->container['id'] = $id;

        return $this;
    }

    /**
     * Gets type
     *
     * @return \Gisl\Generated\OpenApi\Model\OperationType
     */
    public function getType()
    {
        return $this->container['type'];
    }

    /**
     * Sets type
     *
     * @param \Gisl\Generated\OpenApi\Model\OperationType $type type
     *
     * @return self
     */
    public function setType($type)
    {
        if (is_null($type)) {
            throw new \InvalidArgumentException('non-nullable type cannot be null');
        }
        $this->container['type'] = $type;

        return $this;
    }

    /**
     * Gets status
     *
     * @return \Gisl\Generated\OpenApi\Model\OperationStatus
     */
    public function getStatus()
    {
        return $this->container['status'];
    }

    /**
     * Sets status
     *
     * @param \Gisl\Generated\OpenApi\Model\OperationStatus $status status
     *
     * @return self
     */
    public function setStatus($status)
    {
        if (is_null($status)) {
            throw new \InvalidArgumentException('non-nullable status cannot be null');
        }
        $this->container['status'] = $status;

        return $this;
    }

    /**
     * Gets queued_at
     *
     * @return \DateTime|null
     */
    public function getQueuedAt()
    {
        return $this->container['queued_at'];
    }

    /**
     * Sets queued_at
     *
     * @param \DateTime|null $queued_at OPTIONAL. When the operation was published to its worker queue, on the server clock (card [`da4IzsTO`](https://trello.com/c/da4IzsTO)). Absent while the operation waits on an upstream one, and until the API records it; treat absence as \"not recorded\".
     *
     * @return self
     */
    public function setQueuedAt($queued_at)
    {
        if (is_null($queued_at)) {
            throw new \InvalidArgumentException('non-nullable queued_at cannot be null');
        }
        $this->container['queued_at'] = $queued_at;

        return $this;
    }

    /**
     * Gets started_at
     *
     * @return \DateTime|null
     */
    public function getStartedAt()
    {
        return $this->container['started_at'];
    }

    /**
     * Sets started_at
     *
     * @param \DateTime|null $started_at OPTIONAL. When the operation's worker first reported processing, on the server clock. `started_at - queued_at` is queue wait. Absent until it starts, and until the API records it.
     *
     * @return self
     */
    public function setStartedAt($started_at)
    {
        if (is_null($started_at)) {
            throw new \InvalidArgumentException('non-nullable started_at cannot be null');
        }
        $this->container['started_at'] = $started_at;

        return $this;
    }

    /**
     * Gets completed_at
     *
     * @return \DateTime|null
     */
    public function getCompletedAt()
    {
        return $this->container['completed_at'];
    }

    /**
     * Sets completed_at
     *
     * @param \DateTime|null $completed_at OPTIONAL. When the operation reached a terminal status, on the server clock. `completed_at - started_at` is the operation's execution span. Two operations of one workflow ran IN PARALLEL when their `[started_at, completed_at]` intervals overlap, which is how a dashboard proves a `[compress, thumbnail]` chain's steps ran side by side. Absent until terminal, and until the API records it. Contract-first: the API populates all three in a follow-up (`da4IzsTO`); the job-level `started_at` / `completed_at` are unchanged.
     *
     * @return self
     */
    public function setCompletedAt($completed_at)
    {
        if (is_null($completed_at)) {
            throw new \InvalidArgumentException('non-nullable completed_at cannot be null');
        }
        $this->container['completed_at'] = $completed_at;

        return $this;
    }

    /**
     * Gets progress
     *
     * @return int|null
     */
    public function getProgress()
    {
        return $this->container['progress'];
    }

    /**
     * Sets progress
     *
     * @param int|null $progress Progress percentage (0-100). Present when in_progress or completed.
     *
     * @return self
     */
    public function setProgress($progress)
    {
        if (is_null($progress)) {
            throw new \InvalidArgumentException('non-nullable progress cannot be null');
        }

        if (($progress > 100)) {
            throw new \InvalidArgumentException('invalid value for $progress when calling OperationResponse., must be smaller than or equal to 100.');
        }
        if (($progress < 0)) {
            throw new \InvalidArgumentException('invalid value for $progress when calling OperationResponse., must be bigger than or equal to 0.');
        }

        $this->container['progress'] = $progress;

        return $this;
    }

    /**
     * Gets result
     *
     * @return \Gisl\Generated\OpenApi\Model\OperationResult|null
     */
    public function getResult()
    {
        return $this->container['result'];
    }

    /**
     * Sets result
     *
     * @param \Gisl\Generated\OpenApi\Model\OperationResult|null $result result
     *
     * @return self
     */
    public function setResult($result)
    {
        if (is_null($result)) {
            throw new \InvalidArgumentException('non-nullable result cannot be null');
        }
        $this->container['result'] = $result;

        return $this;
    }

    /**
     * Gets result_metadata
     *
     * @return \Gisl\Generated\OpenApi\Model\OperationResultMetadata|null
     */
    public function getResultMetadata()
    {
        return $this->container['result_metadata'];
    }

    /**
     * Sets result_metadata
     *
     * @param \Gisl\Generated\OpenApi\Model\OperationResultMetadata|null $result_metadata Whitelisted operation-level metadata (the read projection — what `GET /api/workflows/{id}/status` emits per operation). Optional; present once an operation produces a whitelisted key. Distinct from `result` (the deliverable output): this carries small per-operation metadata, not the file. The `/status` read carries ONLY this `result_metadata` for op-level detail — the output `result` (`download_url`/`size_bytes`) is read via `GET /api/workflows/{id}/downloads` per the rmP7ndhK/ZjVXHkYK narrowing. Per ticket `dw048NKk` (A2) / `EurbZLMH` (B1).
     *
     * @return self
     */
    public function setResultMetadata($result_metadata)
    {
        if (is_null($result_metadata)) {
            throw new \InvalidArgumentException('non-nullable result_metadata cannot be null');
        }
        $this->container['result_metadata'] = $result_metadata;

        return $this;
    }

    /**
     * Gets error_code
     *
     * @return string|null
     */
    public function getErrorCode()
    {
        return $this->container['error_code'];
    }

    /**
     * Sets error_code
     *
     * @param string|null $error_code Machine-readable operation failure code. Present when `status` is `failed`; absent otherwise. Mirrors `SseOperationFailedData.error_code` (same diagnostic the SSE `operation.failed` event carries) and the AsyncAPI `OperationResult.error_code` / `ErrorCode` enum (the source of truth). The worker emits a CLOSED, curated set; consumers SHOULD map known values to a friendly reason and MUST degrade an unknown value to a generic reason (a future contract version MAY add a variant). Left `type: string` (not a strict enum) deliberately: this same field rides the `WebhookPayload.workflow` callback, where a strict enum would read as a request-narrowing, and tolerate-unknown is the intended consumer behaviour.  Distinct from the workflow/API create-time `ErrorEnvelope.error` vocabulary — this is the per-operation processing failure.  **Retry semantics — DERIVE THEM FROM THIS FIELD.** Retryability is a property OF THE ERROR CODE, not an independent fact about an occurrence: the same code is always equally retryable, so there is no per-response boolean on this surface to read. The transient codes are `out_of_memory`, `timeout`, `s3_download_failed`, `s3_upload_failed` and `worker_interrupted`; the AsyncAPI `ErrorCode` enum groups every value under **Retryable** / **Non-retryable** headings and is the source of truth for that mapping.  Note a reported failure is **always terminal** regardless: transient codes are auto-redriven (SQS) and exhausted before a failure ever surfaces here, so retryability only tells the caller whether **re-submitting** is worthwhile.  **This docstring previously referred to \"the sibling `is_retryable`\". There is no such field on the OpenAPI surface** — it exists only on the AsyncAPI worker→API channel, so no generated REST client could ever carry it, and the contract was describing to consumers something it does not deliver (ticket `wdOF3ol4`). Deliberately corrected by REMOVING the promise rather than by adding the field: a per-response boolean would be a second source of truth for a fact the code already determines, free to drift from it, and it would break again when the `retryable` boolean→enum change lands.  **Codes** (closed set; meaning): `invalid_options` (options invalid for this op — most common), `invalid_request` (malformed OperationRequest), `invalid_format` (input type unsupported), `format_mismatch` (declared MIME ≠ content), `decode_failed` (input unreadable/corrupt), `output_too_large` (output exceeded the size limit; NOT for a same-format `compress`, which returns the original with `already_optimal` instead — owner decision 645(4) — but only when the original satisfies EVERY option the request set; see `OperationMetrics.already_optimal` in the AsyncAPI contract), `missing_source` (source not found — fail-fast), `invalid_key` (storage key invalid), `processing_failed` (non-specific processing failure), `s3_access_denied` (storage access denied — fail-fast, non-retryable), `input_too_large` (input exceeds our PROCESSING limits — deterministic, user-actionable via downscaling or a higher tier; distinct from the byte caps, which are refused at create and never reach a worker), `never_started` (the operation was terminated without ever running because its job reached a terminal state first — an upstream failure OR a cancellation; API-derived, never worker-emitted), `processing_limit_exceeded` (a processing tool was killed at a budget set from this input — deterministic, non-retryable; a transient deadline is `timeout`), `unknown` (unclassified), `out_of_memory` (retryable), `timeout` (retryable), `s3_download_failed` (retryable), `s3_upload_failed` (retryable), `worker_interrupted` (retryable; the platform stopped the worker, e.g. a Fargate Spot reclaim — never counts against the customer).
     *
     * @return self
     */
    public function setErrorCode($error_code)
    {
        if (is_null($error_code)) {
            throw new \InvalidArgumentException('non-nullable error_code cannot be null');
        }
        $this->container['error_code'] = $error_code;

        return $this;
    }

    /**
     * Gets error_message
     *
     * @return string|null
     */
    public function getErrorMessage()
    {
        return $this->container['error_message'];
    }

    /**
     * Sets error_message
     *
     * @param string|null $error_message Human-readable failure detail. Present when `status` is `failed`; absent otherwise. Mirrors `SseOperationFailedData.error_message`.
     *
     * @return self
     */
    public function setErrorMessage($error_message)
    {
        if (is_null($error_message)) {
            throw new \InvalidArgumentException('non-nullable error_message cannot be null');
        }
        $this->container['error_message'] = $error_message;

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
     * @param string|null $message_key Stable, never-localised key REFINING `error_code` on a failed operation, so a client can show specific, localised copy (e.g. `thumbnail.epub.no_cover`). OPTIONAL, failed only. Every value is declared, with the codes it may accompany and its parameters, in `schemas/operation-message-keys.yaml` (the one registry). Passed through unchanged from the worker's OperationResult. A client that does not know a key, or receives one whose registry `error_codes` do not include this `error_code`, ignores the key and falls back to the `error_code` headline; retry is still decided from the code. Ticket U7GQhjhX.
     *
     * @return self
     */
    public function setMessageKey($message_key)
    {
        if (is_null($message_key)) {
            throw new \InvalidArgumentException('non-nullable message_key cannot be null');
        }

        if ((!preg_match("/^[a-z][a-z0-9_]*(\\.[a-z][a-z0-9_]*)+$/", ObjectSerializer::toString($message_key)))) {
            throw new \InvalidArgumentException("invalid value for \$message_key when calling OperationResponse., must conform to the pattern /^[a-z][a-z0-9_]*(\\.[a-z][a-z0-9_]*)+$/.");
        }

        $this->container['message_key'] = $message_key;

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
     * @param array<string,mixed>|null $message_params Interpolation values for `message_key`, named and typed in `schemas/operation-message-keys.yaml`. JSON scalars only (string, integer, number, boolean) — no nested objects. Absent when the key declares no parameters (`params: {}`), and carries exactly the registry's parameters otherwise. Never carries free-text diagnostics; those stay in `error_message`.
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
     * Gets attempt_count
     *
     * @return int|null
     */
    public function getAttemptCount()
    {
        return $this->container['attempt_count'];
    }

    /**
     * Sets attempt_count
     *
     * @param int|null $attempt_count OPTIONAL. How many attempts have been made at THIS POSITION in the job's operation chain, counting the first run and every retry (1-based: `1` = the first attempt). **Counted per position, not per `id`:** a retry creates a new operation with a new `id`, and `/status` lists that clone in place of the original, so the count carries across the clones that have occupied the position. Read with `attempt_budget` to say \"attempt N of M\".  **DECLARED, NOT YET EMITTED** (contract-first, card [`HqOrxYkr`](https://trello.com/c/HqOrxYkr)): absent until the API ships it; treat absence as \"not reported\", never as `1`.
     *
     * @return self
     */
    public function setAttemptCount($attempt_count)
    {
        if (is_null($attempt_count)) {
            throw new \InvalidArgumentException('non-nullable attempt_count cannot be null');
        }

        if (($attempt_count < 1)) {
            throw new \InvalidArgumentException('invalid value for $attempt_count when calling OperationResponse., must be bigger than or equal to 1.');
        }

        $this->container['attempt_count'] = $attempt_count;

        return $this;
    }

    /**
     * Gets attempt_budget
     *
     * @return int|null
     */
    public function getAttemptBudget()
    {
        return $this->container['attempt_budget'];
    }

    /**
     * Sets attempt_budget
     *
     * @param int|null $attempt_budget OPTIONAL. The total number of attempts allowed at this position: retries allowed + 1. The value is the API's policy and is NOT a contract constant; read it from here, never from prose or a hard-coded number. When `attempt_count` equals `attempt_budget`, `POST /api/operations/{id}/retry` will not start another attempt and refuses with `RETRY_BUDGET_EXHAUSTED` (a Conflict response).  **DECLARED, NOT YET EMITTED** (`HqOrxYkr`): absent until the API ships it.
     *
     * @return self
     */
    public function setAttemptBudget($attempt_budget)
    {
        if (is_null($attempt_budget)) {
            throw new \InvalidArgumentException('non-nullable attempt_budget cannot be null');
        }

        if (($attempt_budget < 1)) {
            throw new \InvalidArgumentException('invalid value for $attempt_budget when calling OperationResponse., must be bigger than or equal to 1.');
        }

        $this->container['attempt_budget'] = $attempt_budget;

        return $this;
    }

    /**
     * Gets failure_attribution
     *
     * @return \Gisl\Generated\OpenApi\Model\FailureAttribution|null
     */
    public function getFailureAttribution()
    {
        return $this->container['failure_attribution'];
    }

    /**
     * Sets failure_attribution
     *
     * @param \Gisl\Generated\OpenApi\Model\FailureAttribution|null $failure_attribution failure_attribution
     *
     * @return self
     */
    public function setFailureAttribution($failure_attribution)
    {
        if (is_null($failure_attribution)) {
            throw new \InvalidArgumentException('non-nullable failure_attribution cannot be null');
        }
        $this->container['failure_attribution'] = $failure_attribution;

        return $this;
    }

    /**
     * Gets requested_operations
     *
     * @return \Gisl\Generated\OpenApi\Model\OperationType[]|null
     */
    public function getRequestedOperations()
    {
        return $this->container['requested_operations'];
    }

    /**
     * Sets requested_operations
     *
     * @param \Gisl\Generated\OpenApi\Model\OperationType[]|null $requested_operations OPTIONAL. The operation types the caller submitted that THIS ONE operation runs, in canonical chain order. Present only when that is not just this operation's own `type`: - an image `[convert, compress]` fold runs both as one encode; its   row reads `type: convert`, `requested_operations: [convert, compress]`; - a `compress` with an `output_format` that the API runs as a   `convert`; its row reads `type: convert`, `requested_operations: [compress]`. Absent on every other operation: absent means the operation runs only its own `type`. Never `[]` and never only its own `type`; both would say the same as absent. A retry's new operation carries the same list.  **This is what ONE operation runs, not the plan.** `CompositionPlanOperation.requested_operations` (on the create response's `composition_plan`) uses the same name for a canonical node, and lists `[convert, compress]` whether one operation or two run them. Only this field shows that one encode ran both. `type` stays this operation's own type, so for a fold it can differ from the plan's encode node `type` (`compress`).  **DECLARED, NOT YET EMITTED** (contract-first, card [`hjFfLaSD`](https://trello.com/c/hjFfLaSD); producer api card `sJRchIFi`): until the API ships it, absence means \"not reported\", not \"not folded\".
     *
     * @return self
     */
    public function setRequestedOperations($requested_operations)
    {
        if (is_null($requested_operations)) {
            throw new \InvalidArgumentException('non-nullable requested_operations cannot be null');
        }


        if ((count($requested_operations) < 1)) {
            throw new \InvalidArgumentException('invalid length for $requested_operations when calling OperationResponse., number of items must be greater than or equal to 1.');
        }
        $this->container['requested_operations'] = $requested_operations;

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


