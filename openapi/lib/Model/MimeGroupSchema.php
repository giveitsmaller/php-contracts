<?php
/**
 * MimeGroupSchema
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
 * MimeGroupSchema Class Doc Comment
 *
 * @category Class
 * @description MIME-group-specific option schema
 * @package  Gisl\Generated\OpenApi
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 * @implements \ArrayAccess<string, mixed>
 */
class MimeGroupSchema implements ModelInterface, ArrayAccess, \JsonSerializable
{
    public const DISCRIMINATOR = null;

    /**
     * The original name of the model.
     *
     * @var string
     */
    protected static $openAPIModelName = 'MimeGroupSchema';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var string[]
     */
    protected static $openAPITypes = [
        'mimes' => 'string[]',
        'availability' => '\Gisl\Generated\OpenApi\Model\AvailabilityValue',
        'required_tier' => '\Gisl\Generated\OpenApi\Model\UserTier',
        'per_mime_availability' => 'array<string,\Gisl\Generated\OpenApi\Model\PerValueAvailabilityEntry>',
        'ceiling_basis' => 'array<string,\Gisl\Generated\OpenApi\Model\CeilingBasisValue>',
        'max_input_pixels' => 'int',
        'max_input_size_bytes' => 'int',
        'max_output_pixels' => 'int',
        'input_size_bound' => 'string',
        'max_input_duration' => 'string',
        'max_total_duration' => 'string',
        'processing_class' => 'array<string,\Gisl\Generated\OpenApi\Model\ProcessingClassEntry>',
        'options' => 'array<string,\Gisl\Generated\OpenApi\Model\OptionSchema>',
        'per_input_options' => 'array<string,\Gisl\Generated\OpenApi\Model\OptionSchema>'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var string[]
     * @phpstan-var array<string, string|null>
     * @psalm-var array<string, string|null>
     */
    protected static $openAPIFormats = [
        'mimes' => null,
        'availability' => null,
        'required_tier' => null,
        'per_mime_availability' => null,
        'ceiling_basis' => null,
        'max_input_pixels' => 'int64',
        'max_input_size_bytes' => 'int64',
        'max_output_pixels' => 'int64',
        'input_size_bound' => null,
        'max_input_duration' => null,
        'max_total_duration' => null,
        'processing_class' => null,
        'options' => null,
        'per_input_options' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var boolean[]
     */
    protected static array $openAPINullables = [
        'mimes' => false,
        'availability' => false,
        'required_tier' => false,
        'per_mime_availability' => false,
        'ceiling_basis' => false,
        'max_input_pixels' => false,
        'max_input_size_bytes' => false,
        'max_output_pixels' => false,
        'input_size_bound' => false,
        'max_input_duration' => false,
        'max_total_duration' => false,
        'processing_class' => false,
        'options' => false,
        'per_input_options' => false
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
        'mimes' => 'mimes',
        'availability' => 'availability',
        'required_tier' => 'required_tier',
        'per_mime_availability' => 'per_mime_availability',
        'ceiling_basis' => 'ceiling_basis',
        'max_input_pixels' => 'max_input_pixels',
        'max_input_size_bytes' => 'max_input_size_bytes',
        'max_output_pixels' => 'max_output_pixels',
        'input_size_bound' => 'input_size_bound',
        'max_input_duration' => 'max_input_duration',
        'max_total_duration' => 'max_total_duration',
        'processing_class' => 'processing_class',
        'options' => 'options',
        'per_input_options' => 'per_input_options'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'mimes' => 'setMimes',
        'availability' => 'setAvailability',
        'required_tier' => 'setRequiredTier',
        'per_mime_availability' => 'setPerMimeAvailability',
        'ceiling_basis' => 'setCeilingBasis',
        'max_input_pixels' => 'setMaxInputPixels',
        'max_input_size_bytes' => 'setMaxInputSizeBytes',
        'max_output_pixels' => 'setMaxOutputPixels',
        'input_size_bound' => 'setInputSizeBound',
        'max_input_duration' => 'setMaxInputDuration',
        'max_total_duration' => 'setMaxTotalDuration',
        'processing_class' => 'setProcessingClass',
        'options' => 'setOptions',
        'per_input_options' => 'setPerInputOptions'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'mimes' => 'getMimes',
        'availability' => 'getAvailability',
        'required_tier' => 'getRequiredTier',
        'per_mime_availability' => 'getPerMimeAvailability',
        'ceiling_basis' => 'getCeilingBasis',
        'max_input_pixels' => 'getMaxInputPixels',
        'max_input_size_bytes' => 'getMaxInputSizeBytes',
        'max_output_pixels' => 'getMaxOutputPixels',
        'input_size_bound' => 'getInputSizeBound',
        'max_input_duration' => 'getMaxInputDuration',
        'max_total_duration' => 'getMaxTotalDuration',
        'processing_class' => 'getProcessingClass',
        'options' => 'getOptions',
        'per_input_options' => 'getPerInputOptions'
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

    public const INPUT_SIZE_BOUND_PROCESSING_TIME = 'processing_time';

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getInputSizeBoundAllowableValues()
    {
        return [
            self::INPUT_SIZE_BOUND_PROCESSING_TIME,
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
        $this->setIfExists('mimes', $data ?? [], null);
        $this->setIfExists('availability', $data ?? [], null);
        $this->setIfExists('required_tier', $data ?? [], null);
        $this->setIfExists('per_mime_availability', $data ?? [], null);
        $this->setIfExists('ceiling_basis', $data ?? [], null);
        $this->setIfExists('max_input_pixels', $data ?? [], null);
        $this->setIfExists('max_input_size_bytes', $data ?? [], null);
        $this->setIfExists('max_output_pixels', $data ?? [], null);
        $this->setIfExists('input_size_bound', $data ?? [], null);
        $this->setIfExists('max_input_duration', $data ?? [], null);
        $this->setIfExists('max_total_duration', $data ?? [], null);
        $this->setIfExists('processing_class', $data ?? [], null);
        $this->setIfExists('options', $data ?? [], null);
        $this->setIfExists('per_input_options', $data ?? [], null);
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

        if ($this->container['mimes'] === null) {
            $invalidProperties[] = "'mimes' can't be null";
        }
        if (!is_null($this->container['max_input_pixels']) && ($this->container['max_input_pixels'] < 1)) {
            $invalidProperties[] = "invalid value for 'max_input_pixels', must be bigger than or equal to 1.";
        }

        if (!is_null($this->container['max_input_size_bytes']) && ($this->container['max_input_size_bytes'] < 1)) {
            $invalidProperties[] = "invalid value for 'max_input_size_bytes', must be bigger than or equal to 1.";
        }

        if (!is_null($this->container['max_output_pixels']) && ($this->container['max_output_pixels'] < 1)) {
            $invalidProperties[] = "invalid value for 'max_output_pixels', must be bigger than or equal to 1.";
        }

        $allowedValues = $this->getInputSizeBoundAllowableValues();
        if (!is_null($this->container['input_size_bound']) && !in_array($this->container['input_size_bound'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'input_size_bound', must be one of '%s'",
                $this->container['input_size_bound'],
                implode("', '", $allowedValues)
            );
        }

        if ($this->container['options'] === null) {
            $invalidProperties[] = "'options' can't be null";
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
     * Gets mimes
     *
     * @return string[]
     */
    public function getMimes()
    {
        return $this->container['mimes'];
    }

    /**
     * Sets mimes
     *
     * @param string[] $mimes List of MIME types in this group
     *
     * @return self
     */
    public function setMimes($mimes)
    {
        if (is_null($mimes)) {
            throw new \InvalidArgumentException('non-nullable mimes cannot be null');
        }
        $this->container['mimes'] = $mimes;

        return $this;
    }

    /**
     * Gets availability
     *
     * @return \Gisl\Generated\OpenApi\Model\AvailabilityValue|null
     */
    public function getAvailability()
    {
        return $this->container['availability'];
    }

    /**
     * Sets availability
     *
     * @param \Gisl\Generated\OpenApi\Model\AvailabilityValue|null $availability Mime-group-level availability tag. Optional — absent ≡ `stable`. See `OperationSchemaDefinition.availability` for the runtime emission timeline (lands with I3).
     *
     * @return self
     */
    public function setAvailability($availability)
    {
        if (is_null($availability)) {
            throw new \InvalidArgumentException('non-nullable availability cannot be null');
        }
        $this->container['availability'] = $availability;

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
     * @param \Gisl\Generated\OpenApi\Model\UserTier|null $required_tier Mime-group-level minimum subscription tier. Optional — absent means no tier restriction at this level. Same semantics as `OperationSchemaDefinition.required_tier` but scoped to a single MIME group (e.g. an operation may be free-tier for `image/jpeg` and `pro`-tier for `image/heic` via two parallel mime_groups).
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
     * Gets per_mime_availability
     *
     * @return array<string,\Gisl\Generated\OpenApi\Model\PerValueAvailabilityEntry>|null
     */
    public function getPerMimeAvailability()
    {
        return $this->container['per_mime_availability'];
    }

    /**
     * Sets per_mime_availability
     *
     * @param array<string,\Gisl\Generated\OpenApi\Model\PerValueAvailabilityEntry>|null $per_mime_availability CLOSED TO NEW DECLARATIONS since 2026-09-18, ticket [`DquOfy7f`](https://trello.com/c/DquOfy7f). No mime_group declares this field and none may: `scripts/check-per-mime-availability.py` REFUSES any declaration, anywhere, at any depth. Expect this map to be absent or empty on every group.  USE A PARALLEL `mime_group` INSTEAD. A group-level `planned` is enforced at create by the API's 422 gate; this map is NOT enforced anywhere. `compression_api` round-trips it raw; the SDK generators parse and publish it but nothing gates on it (`sdk_exposure` composes op/group/option/value and has no per-MIME level); only the frontend UI resolves it. So a declared value would be served by the API, published to SDK consumers as metadata their own gating ignores, and honoured only in one UI.  The field itself is RETAINED, not removed: the shape is already published and deleting it would break the four consuming repos. Keys, if any were ever present, MUST be a subset of `mimes[]`, and absent keys mean `availability: stable`. Runtime emission was to land with [I3](https://trello.com/c/eCWIpug8); that roadmap is closed. See `schemas/FORMAT.md` §`per_mime_availability`.
     *
     * @return self
     */
    public function setPerMimeAvailability($per_mime_availability)
    {
        if (is_null($per_mime_availability)) {
            throw new \InvalidArgumentException('non-nullable per_mime_availability cannot be null');
        }
        $this->container['per_mime_availability'] = $per_mime_availability;

        return $this;
    }

    /**
     * Gets ceiling_basis
     *
     * @return array<string,\Gisl\Generated\OpenApi\Model\CeilingBasisValue>|null
     */
    public function getCeilingBasis()
    {
        return $this->container['ceiling_basis'];
    }

    /**
     * Sets ceiling_basis
     *
     * @param array<string,\Gisl\Generated\OpenApi\Model\CeilingBasisValue>|null $ceiling_basis Whether each declared INPUT ceiling beside it is PROVEN (owner decision 607(d), 2026-09-26: advertise only limits we have proven). Keys name the ceilings declared on the same object: `max_input_size_bytes`, `max_input_duration`, `max_total_input_size_bytes`, `max_total_duration`, and for a processing class also `per_tier.<tier>.<key>` for each `per_tier_constraints` override. CI requires an entry for EVERY declared ceiling (`scripts/check-ceiling-basis.py`).  - `proven`: a recorded run passed at 95% or more of the declared value   on every axis the object declares (FORMAT.md §`ceiling_basis`). - `unproven`: not yet. The value is still what the API enforces, but   no run at it has been recorded; a consumer SHOULD present it as   \"up to X (not yet verified)\". Each becomes `proven`, or is   lowered to the largest passing value, after its staging corner run.
     *
     * @return self
     */
    public function setCeilingBasis($ceiling_basis)
    {
        if (is_null($ceiling_basis)) {
            throw new \InvalidArgumentException('non-nullable ceiling_basis cannot be null');
        }
        $this->container['ceiling_basis'] = $ceiling_basis;

        return $this;
    }

    /**
     * Gets max_input_pixels
     *
     * @return int|null
     */
    public function getMaxInputPixels()
    {
        return $this->container['max_input_pixels'];
    }

    /**
     * Sets max_input_pixels
     *
     * @param int|null $max_input_pixels The largest INPUT image, in decoded pixels (width x height), that this group's worker is declared to process (owner decision 607(d), 2026-09-26: decode memory, not bytes, binds for raster images). Present only where the group's worker enforces a pixel limit (measured, or read from its decode check; `ceiling_basis` says which).  WHICH PIXEL CEILING BINDS WHEN. There are three, at three stages: 1. UPLOAD, single-shot: `limits.max_upload_image_pixels`    (default 16 MP; API setting `UPLOAD_MAX_IMAGE_PIXELS`), 413    `IMAGE_DIMENSIONS_TOO_LARGE`. 2. UPLOAD, multipart: `limits.max_multipart_upload_image_pixels`    (default 50 MP; admits a 24 MP phone photo), same 413. 3. OPERATION: this field, the worker's declared decode ceiling. The    worker refuses above it (`input_too_large`; header-only, before    decoding, where the worker reads the header first); the API is    to check it at workflow create too (api card, co-land), after    which it refuses before any job runs. An uploaded image passes its upload gate first, so it meets `min(upload ceiling, this field)`. Every value declared here is at least 75 MP, above both upload defaults, so today the UPLOAD ceiling binds for uploads, and this field binds for inputs that did not come through an upload gate (another job's output, an import), or if an upload ceiling is raised past it. A 24 MP photo passes all three.  THE VALUE IS AN UPPER BOUND, NOT A GUARANTEE FOR EVERY IMAGE. Where the worker's real limit is a decode-memory budget, images with more bytes per pixel (alpha, 16-bit channels) hit it at fewer pixels, and the worker refuses them with `input_too_large` (typed, not retryable, before any billed work) below this field. PNG is the measured case: 100 MP is the 8-bit RGBA value; 16-bit RGB reaches the budget near 67 MP and 16-bit RGBA near 50 MP. A pre-flight check against this field therefore cannot promise acceptance.
     *
     * @return self
     */
    public function setMaxInputPixels($max_input_pixels)
    {
        if (is_null($max_input_pixels)) {
            throw new \InvalidArgumentException('non-nullable max_input_pixels cannot be null');
        }

        if (($max_input_pixels < 1)) {
            throw new \InvalidArgumentException('invalid value for $max_input_pixels when calling MimeGroupSchema., must be bigger than or equal to 1.');
        }

        $this->container['max_input_pixels'] = $max_input_pixels;

        return $this;
    }

    /**
     * Gets max_input_size_bytes
     *
     * @return int|null
     */
    public function getMaxInputSizeBytes()
    {
        return $this->container['max_input_size_bytes'];
    }

    /**
     * Sets max_input_size_bytes
     *
     * @param int|null $max_input_size_bytes Optional mime-group-level INPUT-file size ceiling in BYTES (ticket [`uKsFzORi`](https://trello.com/c/uKsFzORi)). Sibling of `max_output_pixels` (declared below). **Applies to the enclosing operation's input**, and a consumer MUST scope it to the operation whose schema carries it — **the same MIME can carry different ceilings under different operations, because different workers process it.** ⚠️ This line previously said the ceilings were authored on `compress` only; they are not, and reading a `compress` number as the binding one for a `[compress, thumbnail]` chain is what let a 128 MB EPUB upload succeed and then be refused (`jLxWpQEZ`). **Do not enumerate the values here** — a restated table is one nothing re-measures; read them from the operation's own schema.  On a MULTI-INPUT operation (`merge`, `image_watermark`) the value bounds EACH input (the base and every overlay, separately), never their sum.  🔴 **A GROUP WITH NO `max_input_size_bytes` HAS NOT SAID THERE IS NO LIMIT.** It has said nothing. A group whose worker imposes no byte ceiling declares `input_size_bound: processing_time` instead, and exactly one of the two keys is present when either is. An oversize input is rejected at create-time (ADR-0012 band-ceiling 422 family).  **XOR with `processing_class` caps (ADR-0011):** a group carries this group-level cap ONLY when it has NO `processing_class` band. Banded media (e.g. `video`) put input caps in `processing_class.<class>.constraints.max_input_size_bytes` instead — never both, so the input ceiling lives in exactly one place per group. CI-enforced by `scripts/check-per-tier-constraints.py`.
     *
     * @return self
     */
    public function setMaxInputSizeBytes($max_input_size_bytes)
    {
        if (is_null($max_input_size_bytes)) {
            throw new \InvalidArgumentException('non-nullable max_input_size_bytes cannot be null');
        }

        if (($max_input_size_bytes < 1)) {
            throw new \InvalidArgumentException('invalid value for $max_input_size_bytes when calling MimeGroupSchema., must be bigger than or equal to 1.');
        }

        $this->container['max_input_size_bytes'] = $max_input_size_bytes;

        return $this;
    }

    /**
     * Gets max_output_pixels
     *
     * @return int|null
     */
    public function getMaxOutputPixels()
    {
        return $this->container['max_output_pixels'];
    }

    /**
     * Sets max_output_pixels
     *
     * @param int|null $max_output_pixels Optional mime-group-level OUTPUT area cap: a request is valid on this axis iff `width × height <= max_output_pixels`, read from the two option values. Declared here since 2026-09-23 (`gACSVjiK`): it was named as a \"sibling\" of `max_input_size_bytes` while existing only in the operation schemas and the availability sidecar, and a consumer diffing the served schema reported it as a missing key. ⚠️ **Optional, and not yet round-tripped by `GET /api/operations/schema`** — the operation schemas under `schemas/` and `availability/availability.json` carry it today. See `schemas/FORMAT.md` §`max_output_pixels`.
     *
     * @return self
     */
    public function setMaxOutputPixels($max_output_pixels)
    {
        if (is_null($max_output_pixels)) {
            throw new \InvalidArgumentException('non-nullable max_output_pixels cannot be null');
        }

        if (($max_output_pixels < 1)) {
            throw new \InvalidArgumentException('invalid value for $max_output_pixels when calling MimeGroupSchema., must be bigger than or equal to 1.');
        }

        $this->container['max_output_pixels'] = $max_output_pixels;

        return $this;
    }

    /**
     * Gets input_size_bound
     *
     * @return string|null
     */
    public function getInputSizeBound()
    {
        return $this->container['input_size_bound'];
    }

    /**
     * Sets input_size_bound
     *
     * @param string|null $input_size_bound Declares that the group has **no byte ceiling on purpose**: the worker is bounded by processing time instead. XOR with `max_input_size_bytes` — exactly one is present when either is, so an absent pair means \"nothing declared\", never \"unlimited\". Declared here since 2026-09-23 (`gACSVjiK`) for the same reason as `max_output_pixels`, with the same round-trip caveat. See `schemas/FORMAT.md` §`input_size_bound`.
     *
     * @return self
     */
    public function setInputSizeBound($input_size_bound)
    {
        if (is_null($input_size_bound)) {
            throw new \InvalidArgumentException('non-nullable input_size_bound cannot be null');
        }
        $allowedValues = $this->getInputSizeBoundAllowableValues();
        if (!in_array($input_size_bound, $allowedValues, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'input_size_bound', must be one of '%s'",
                    $input_size_bound,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['input_size_bound'] = $input_size_bound;

        return $this;
    }

    /**
     * Gets max_input_duration
     *
     * @return string|null
     */
    public function getMaxInputDuration()
    {
        return $this->container['max_input_duration'];
    }

    /**
     * Sets max_input_duration
     *
     * @param string|null $max_input_duration Optional mime-group-level INPUT duration ceiling as an ISO-8601 duration string (ticket [`KzrquIX7`](https://trello.com/c/KzrquIX7)) — e.g. `\"PT2H\"`. Sibling of `max_output_pixels`; same XOR-with-`processing_class` rule as `max_input_size_bytes` (group-level ONLY where no `processing_class` band; banded media use `processing_class.<class>.constraints.max_input_duration`). Read it from each group in the operations schema; do not assume which groups carry one. Over-cap inputs are rejected at create-time.
     *
     * @return self
     */
    public function setMaxInputDuration($max_input_duration)
    {
        if (is_null($max_input_duration)) {
            throw new \InvalidArgumentException('non-nullable max_input_duration cannot be null');
        }
        $this->container['max_input_duration'] = $max_input_duration;

        return $this;
    }

    /**
     * Gets max_total_duration
     *
     * @return string|null
     */
    public function getMaxTotalDuration()
    {
        return $this->container['max_total_duration'];
    }

    /**
     * Sets max_total_duration
     *
     * @param string|null $max_total_duration Optional mime-group-level ceiling on the COMBINED duration of a multi-input operation, as an ISO-8601 duration string (e.g. `\"PT5M\"`). Same XOR-with-`processing_class` rule as `max_input_duration`: group-level ONLY where no `processing_class` band exists (banded media declare `processing_class.<class>.constraints.max_total_duration`).  **What is summed (the one normative copy):** every input's full probed duration, before any per-input trim, PLUS the silence the operation inserts at each join (merge.audio: the join's resolved `gap_duration`, a per-input value on the later input, else `options.gap_duration`). Transitions and crossfades do not reduce the total. The total is refused only when it is strictly greater than the value. The worker applies the same rule. The API refuses a create over it with `422 MERGE_OVER_LIMIT` (`POST /api/workflows`), and `GET /api/operations/schema` serves it. See `schemas/FORMAT.md` §Group-level input caps.
     *
     * @return self
     */
    public function setMaxTotalDuration($max_total_duration)
    {
        if (is_null($max_total_duration)) {
            throw new \InvalidArgumentException('non-nullable max_total_duration cannot be null');
        }
        $this->container['max_total_duration'] = $max_total_duration;

        return $this;
    }

    /**
     * Gets processing_class
     *
     * @return array<string,\Gisl\Generated\OpenApi\Model\ProcessingClassEntry>|null
     */
    public function getProcessingClass()
    {
        return $this->container['processing_class'];
    }

    /**
     * Sets processing_class
     *
     * @param array<string,\Gisl\Generated\OpenApi\Model\ProcessingClassEntry>|null $processing_class Optional per-mime-group processing-class block (per ticket [I15-CONS `YZpBKzOM`](https://trello.com/c/YZpBKzOM) + plan v5 §F8 long-form routing). Keyed by `ProcessingClass` enum value (`short_form` / `long_form` / `short_form_concat` / `long_form_re_encode`); each entry advertises that routing class's availability, tier gate, and size/duration caps.  Present only on mime_groups subject to short-form vs long-form routing — typically `video`; per F8 also `audio` for `audio_overlay` / `audio_watermark`. Absence means \"no per-class routing exposed\": consumers MUST treat absent as \"no routing decision exposed\" and MUST NOT coerce it to `short_form` (FORMAT.md §`processing_class` parser obligation 2 / ADR-0001 §1.4).  The runtime endpoint (`GET /api/operations/schema`) and the `availability/availability.json` sidecar emit this block verbatim from the source operation YAML (including any `per_tier_constraints` overlay — copied through as an opaque subtree). SDK + frontend consumers gate UI on the per-class `availability` + `required_tier` and surface the caller's effective caps as the binding limits. Surfacing this on the typed model retires the raw-ops-schema HTTP workaround per ticket [`yWeBr81O`](https://trello.com/c/yWeBr81O). See `schemas/FORMAT.md` §`processing_class:` block.
     *
     * @return self
     */
    public function setProcessingClass($processing_class)
    {
        if (is_null($processing_class)) {
            throw new \InvalidArgumentException('non-nullable processing_class cannot be null');
        }
        $this->container['processing_class'] = $processing_class;

        return $this;
    }

    /**
     * Gets options
     *
     * @return array<string,\Gisl\Generated\OpenApi\Model\OptionSchema>
     */
    public function getOptions()
    {
        return $this->container['options'];
    }

    /**
     * Sets options
     *
     * @param array<string,\Gisl\Generated\OpenApi\Model\OptionSchema> $options Options specific to this MIME group, keyed by option name
     *
     * @return self
     */
    public function setOptions($options)
    {
        if (is_null($options)) {
            throw new \InvalidArgumentException('non-nullable options cannot be null');
        }
        $this->container['options'] = $options;

        return $this;
    }

    /**
     * Gets per_input_options
     *
     * @return array<string,\Gisl\Generated\OpenApi\Model\OptionSchema>|null
     */
    public function getPerInputOptions()
    {
        return $this->container['per_input_options'];
    }

    /**
     * Sets per_input_options
     *
     * @param array<string,\Gisl\Generated\OpenApi\Model\OptionSchema>|null $per_input_options Per-input overrides for this MIME group, keyed by option name (multi-input only)
     *
     * @return self
     */
    public function setPerInputOptions($per_input_options)
    {
        if (is_null($per_input_options)) {
            throw new \InvalidArgumentException('non-nullable per_input_options cannot be null');
        }
        $this->container['per_input_options'] = $per_input_options;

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


