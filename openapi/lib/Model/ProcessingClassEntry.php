<?php
/**
 * ProcessingClassEntry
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
 * The version of the OpenAPI document: 2.255.0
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
 * ProcessingClassEntry Class Doc Comment
 *
 * @category Class
 * @description Single processing-class entry within a mime_group&#39;s &#x60;processing_class&#x60; map (per ticket [I15-CONS &#x60;YZpBKzOM&#x60;](https://trello.com/c/YZpBKzOM)). Mirrors &#x60;PerValueAvailabilityEntry&#x60; (availability + optional tier / eta / documentation_url) plus per-class &#x60;constraints&#x60; and an optional &#x60;per_tier_constraints&#x60; overlay. Surfaced on the typed getSchema model per ticket [&#x60;yWeBr81O&#x60;](https://trello.com/c/yWeBr81O). See &#x60;schemas/FORMAT.md&#x60; §&#x60;processing_class:&#x60; block.
 * @package  Gisl\Generated\OpenApi
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 * @implements \ArrayAccess<string, mixed>
 */
class ProcessingClassEntry implements ModelInterface, ArrayAccess, \JsonSerializable
{
    public const DISCRIMINATOR = null;

    /**
     * The original name of the model.
     *
     * @var string
     */
    protected static $openAPIModelName = 'ProcessingClassEntry';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var string[]
     */
    protected static $openAPITypes = [
        'availability' => '\Gisl\Generated\OpenApi\Model\AvailabilityValue',
        'required_tier' => '\Gisl\Generated\OpenApi\Model\UserTier',
        'eta' => 'string',
        'documentation_url' => 'string',
        'long_form_size_floor_bytes' => 'int',
        'constraints' => '\Gisl\Generated\OpenApi\Model\ProcessingClassConstraints',
        'input_uniformity' => '\Gisl\Generated\OpenApi\Model\ProcessingClassEntryInputUniformity',
        'ceiling_basis' => 'array<string,\Gisl\Generated\OpenApi\Model\CeilingBasisValue>',
        'resolution_bands' => '\Gisl\Generated\OpenApi\Model\ProcessingClassEntryResolutionBands',
        'per_tier_constraints' => 'array<string,\Gisl\Generated\OpenApi\Model\ProcessingClassConstraints>'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var string[]
     * @phpstan-var array<string, string|null>
     * @psalm-var array<string, string|null>
     */
    protected static $openAPIFormats = [
        'availability' => null,
        'required_tier' => null,
        'eta' => null,
        'documentation_url' => 'uri',
        'long_form_size_floor_bytes' => 'int64',
        'constraints' => null,
        'input_uniformity' => null,
        'ceiling_basis' => null,
        'resolution_bands' => null,
        'per_tier_constraints' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var boolean[]
     */
    protected static array $openAPINullables = [
        'availability' => false,
        'required_tier' => true,
        'eta' => false,
        'documentation_url' => false,
        'long_form_size_floor_bytes' => false,
        'constraints' => false,
        'input_uniformity' => false,
        'ceiling_basis' => false,
        'resolution_bands' => false,
        'per_tier_constraints' => false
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
        'availability' => 'availability',
        'required_tier' => 'required_tier',
        'eta' => 'eta',
        'documentation_url' => 'documentation_url',
        'long_form_size_floor_bytes' => 'long_form_size_floor_bytes',
        'constraints' => 'constraints',
        'input_uniformity' => 'input_uniformity',
        'ceiling_basis' => 'ceiling_basis',
        'resolution_bands' => 'resolution_bands',
        'per_tier_constraints' => 'per_tier_constraints'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'availability' => 'setAvailability',
        'required_tier' => 'setRequiredTier',
        'eta' => 'setEta',
        'documentation_url' => 'setDocumentationUrl',
        'long_form_size_floor_bytes' => 'setLongFormSizeFloorBytes',
        'constraints' => 'setConstraints',
        'input_uniformity' => 'setInputUniformity',
        'ceiling_basis' => 'setCeilingBasis',
        'resolution_bands' => 'setResolutionBands',
        'per_tier_constraints' => 'setPerTierConstraints'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'availability' => 'getAvailability',
        'required_tier' => 'getRequiredTier',
        'eta' => 'getEta',
        'documentation_url' => 'getDocumentationUrl',
        'long_form_size_floor_bytes' => 'getLongFormSizeFloorBytes',
        'constraints' => 'getConstraints',
        'input_uniformity' => 'getInputUniformity',
        'ceiling_basis' => 'getCeilingBasis',
        'resolution_bands' => 'getResolutionBands',
        'per_tier_constraints' => 'getPerTierConstraints'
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
        $this->setIfExists('availability', $data ?? [], null);
        $this->setIfExists('required_tier', $data ?? [], null);
        $this->setIfExists('eta', $data ?? [], null);
        $this->setIfExists('documentation_url', $data ?? [], null);
        $this->setIfExists('long_form_size_floor_bytes', $data ?? [], null);
        $this->setIfExists('constraints', $data ?? [], null);
        $this->setIfExists('input_uniformity', $data ?? [], null);
        $this->setIfExists('ceiling_basis', $data ?? [], null);
        $this->setIfExists('resolution_bands', $data ?? [], null);
        $this->setIfExists('per_tier_constraints', $data ?? [], null);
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

        if ($this->container['availability'] === null) {
            $invalidProperties[] = "'availability' can't be null";
        }
        if (!is_null($this->container['long_form_size_floor_bytes']) && ($this->container['long_form_size_floor_bytes'] < 1)) {
            $invalidProperties[] = "invalid value for 'long_form_size_floor_bytes', must be bigger than or equal to 1.";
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
     * Gets availability
     *
     * @return \Gisl\Generated\OpenApi\Model\AvailabilityValue
     */
    public function getAvailability()
    {
        return $this->container['availability'];
    }

    /**
     * Sets availability
     *
     * @param \Gisl\Generated\OpenApi\Model\AvailabilityValue $availability Per-class availability tag.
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
     * @param \Gisl\Generated\OpenApi\Model\UserTier|null $required_tier required_tier
     *
     * @return self
     */
    public function setRequiredTier($required_tier)
    {
        if (is_null($required_tier)) {
            array_push($this->openAPINullablesSetToNull, 'required_tier');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('required_tier', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['required_tier'] = $required_tier;

        return $this;
    }

    /**
     * Gets eta
     *
     * @return string|null
     */
    public function getEta()
    {
        return $this->container['eta'];
    }

    /**
     * Sets eta
     *
     * @param string|null $eta ISO-8601 date (`2026-09-15`) or quarter (`2026-Q3`) when this class is expected to ship. Only meaningful for `availability: planned`.
     *
     * @return self
     */
    public function setEta($eta)
    {
        if (is_null($eta)) {
            throw new \InvalidArgumentException('non-nullable eta cannot be null');
        }
        $this->container['eta'] = $eta;

        return $this;
    }

    /**
     * Gets documentation_url
     *
     * @return string|null
     */
    public function getDocumentationUrl()
    {
        return $this->container['documentation_url'];
    }

    /**
     * Sets documentation_url
     *
     * @param string|null $documentation_url Optional link to processing-class documentation.
     *
     * @return self
     */
    public function setDocumentationUrl($documentation_url)
    {
        if (is_null($documentation_url)) {
            throw new \InvalidArgumentException('non-nullable documentation_url cannot be null');
        }
        $this->container['documentation_url'] = $documentation_url;

        return $this;
    }

    /**
     * Gets long_form_size_floor_bytes
     *
     * @return int|null
     */
    public function getLongFormSizeFloorBytes()
    {
        return $this->container['long_form_size_floor_bytes'];
    }

    /**
     * Sets long_form_size_floor_bytes
     *
     * @param int|null $long_form_size_floor_bytes Only on a `long_form` entry. An input of at least this many bytes routes to `long_form` whatever its duration; below it, routing is by duration (and resolution band). Absent means no size-based route. Card `3iogIQYD`; see `schemas/FORMAT.md` §`long_form_size_floor_bytes`. **It binds only an AVAILABLE class**: while the class is `planned` (today `convert.video`) the floor is advertised and routes nothing, and an input above it stays on the class it would otherwise take.
     *
     * @return self
     */
    public function setLongFormSizeFloorBytes($long_form_size_floor_bytes)
    {
        if (is_null($long_form_size_floor_bytes)) {
            throw new \InvalidArgumentException('non-nullable long_form_size_floor_bytes cannot be null');
        }

        if (($long_form_size_floor_bytes < 1)) {
            throw new \InvalidArgumentException('invalid value for $long_form_size_floor_bytes when calling ProcessingClassEntry., must be bigger than or equal to 1.');
        }

        $this->container['long_form_size_floor_bytes'] = $long_form_size_floor_bytes;

        return $this;
    }

    /**
     * Gets constraints
     *
     * @return \Gisl\Generated\OpenApi\Model\ProcessingClassConstraints|null
     */
    public function getConstraints()
    {
        return $this->container['constraints'];
    }

    /**
     * Sets constraints
     *
     * @param \Gisl\Generated\OpenApi\Model\ProcessingClassConstraints|null $constraints Baseline caps for the lowest tier this class's `required_tier` permits. Overlaid per-caller by `per_tier_constraints` (see below).
     *
     * @return self
     */
    public function setConstraints($constraints)
    {
        if (is_null($constraints)) {
            throw new \InvalidArgumentException('non-nullable constraints cannot be null');
        }
        $this->container['constraints'] = $constraints;

        return $this;
    }

    /**
     * Gets input_uniformity
     *
     * @return \Gisl\Generated\OpenApi\Model\ProcessingClassEntryInputUniformity|null
     */
    public function getInputUniformity()
    {
        return $this->container['input_uniformity'];
    }

    /**
     * Sets input_uniformity
     *
     * @param \Gisl\Generated\OpenApi\Model\ProcessingClassEntryInputUniformity|null $input_uniformity input_uniformity
     *
     * @return self
     */
    public function setInputUniformity($input_uniformity)
    {
        if (is_null($input_uniformity)) {
            throw new \InvalidArgumentException('non-nullable input_uniformity cannot be null');
        }
        $this->container['input_uniformity'] = $input_uniformity;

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
     * Gets resolution_bands
     *
     * @return \Gisl\Generated\OpenApi\Model\ProcessingClassEntryResolutionBands|null
     */
    public function getResolutionBands()
    {
        return $this->container['resolution_bands'];
    }

    /**
     * Sets resolution_bands
     *
     * @param \Gisl\Generated\OpenApi\Model\ProcessingClassEntryResolutionBands|null $resolution_bands resolution_bands
     *
     * @return self
     */
    public function setResolutionBands($resolution_bands)
    {
        if (is_null($resolution_bands)) {
            throw new \InvalidArgumentException('non-nullable resolution_bands cannot be null');
        }
        $this->container['resolution_bands'] = $resolution_bands;

        return $this;
    }

    /**
     * Gets per_tier_constraints
     *
     * @return array<string,\Gisl\Generated\OpenApi\Model\ProcessingClassConstraints>|null
     */
    public function getPerTierConstraints()
    {
        return $this->container['per_tier_constraints'];
    }

    /**
     * Sets per_tier_constraints
     *
     * @param array<string,\Gisl\Generated\OpenApi\Model\ProcessingClassConstraints>|null $per_tier_constraints Optional per-tier numeric-cap override map (per [ADR-0011](../docs/decisions/0011-per-tier-processing-class-constraints.md), ticket [`z4GDTUMx`](https://trello.com/c/z4GDTUMx)). Keys MUST be a subset of the `UserTier` enum and SHOULD name only tiers HIGHER than the class baseline (CI-enforced by `scripts/check-per-tier-constraints.py`). Each value overrides `constraints` field-by-field for callers of that tier. A consumer that ignores this map reads `constraints` and sees the smallest permitted-tier cap — it can never over-promise. `per_tier_constraints` sizes caps, it does NOT grant access (eligibility stays governed by `availability` + `required_tier`).
     *
     * @return self
     */
    public function setPerTierConstraints($per_tier_constraints)
    {
        if (is_null($per_tier_constraints)) {
            throw new \InvalidArgumentException('non-nullable per_tier_constraints cannot be null');
        }
        $this->container['per_tier_constraints'] = $per_tier_constraints;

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


