<?php

namespace Fo3nix\ShopifyGraphQL\ShopifyAdmin202610;

use GraphQL\SchemaObject\EnumObject;

/**
 * Possible error codes that can be returned by `InventoryTransferEditUserError`.
 */
class ShopifyInventoryTransferEditUserErrorCodeEnumObject extends EnumObject
{
    /**
     * One or more metafields are not valid.
     */
    const INVALID_METAFIELDS = "INVALID_METAFIELDS";
    /**
     * One or more tags are not valid.
     */
    const INVALID_TAG = "INVALID_TAG";
    /**
     * The location selected is not active.
     */
    const LOCATION_NOT_ACTIVE = "LOCATION_NOT_ACTIVE";
    /**
     * The location selected can't be found.
     */
    const LOCATION_NOT_FOUND = "LOCATION_NOT_FOUND";
    /**
     * The tag exceeds the maximum length.
     */
    const TAG_EXCEEDS_MAX_LENGTH = "TAG_EXCEEDS_MAX_LENGTH";
    /**
     * The location of a transfer cannot be updated. Only Draft Transfers can mutate their locations.
     */
    const TRANSFER_LOCATION_IMMUTABLE = "TRANSFER_LOCATION_IMMUTABLE";
    /**
     * The transfer was not found.
     */
    const TRANSFER_NOT_FOUND = "TRANSFER_NOT_FOUND";
    /**
     * The origin location cannot be the same as the destination location.
     */
    const TRANSFER_ORIGIN_CANNOT_BE_THE_SAME_AS_DESTINATION = "TRANSFER_ORIGIN_CANNOT_BE_THE_SAME_AS_DESTINATION";
    /**
     * Unexpected internal error happened.
     */
    const INTERNAL_ERROR = "INTERNAL_ERROR";
    /**
     * The item is not stocked at the intended location.
     */
    const INVENTORY_STATE_NOT_ACTIVE = "INVENTORY_STATE_NOT_ACTIVE";
}
