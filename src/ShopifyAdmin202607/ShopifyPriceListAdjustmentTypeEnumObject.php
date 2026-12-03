<?php

namespace Fo3nix\ShopifyGraphQL\ShopifyAdmin202607;

use GraphQL\SchemaObject\EnumObject;

/**
 * Represents the type of a price list adjustment.
 */
class ShopifyPriceListAdjustmentTypeEnumObject extends EnumObject
{
    /**
     * Percentage decrease type. Prices will have a lower value.
     */
    const PERCENTAGE_DECREASE = "PERCENTAGE_DECREASE";
    /**
     * Percentage increase type. Prices will have a higher value.
     */
    const PERCENTAGE_INCREASE = "PERCENTAGE_INCREASE";
}
