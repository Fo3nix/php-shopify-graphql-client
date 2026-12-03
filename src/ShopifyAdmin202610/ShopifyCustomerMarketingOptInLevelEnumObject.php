<?php

namespace Fo3nix\ShopifyGraphQL\ShopifyAdmin202610;

use GraphQL\SchemaObject\EnumObject;

/**
 * The possible values for the marketing subscription opt-in level enabled at the time the customer consented to receive marketing information.
 *
 * The levels are defined by [the M3AAWG best practices guideline
 *   document](https://www.m3aawg.org/sites/maawg/files/news/M3AAWG_Senders_BCP_Ver3-2015-02.pdf).
 */
class ShopifyCustomerMarketingOptInLevelEnumObject extends EnumObject
{
    /**
     * After providing their information, the customer receives marketing information without any
     * intermediate steps.
     */
    const SINGLE_OPT_IN = "SINGLE_OPT_IN";
    /**
     * After providing their information, the customer receives a confirmation and is required to
     * perform an intermediate step before receiving marketing information.
     */
    const CONFIRMED_OPT_IN = "CONFIRMED_OPT_IN";
    /**
     * The customer receives marketing information but how they were opted in is unknown.
     */
    const UNKNOWN = "UNKNOWN";
}
