<?php

namespace Fo3nix\ShopifyGraphQL\ShopifyAdmin202610;

use Carbon\Carbon;
use Fo3nix\ShopifyGraphQL\ShopifyAdmin202610\ShopifyDiscountNode;

/**
 * A rollout treatment change that applies to a discount. The concrete type (`RolloutDiscountActivateChange` or `RolloutDiscountExpireChange`) tells you whether the treatment activates or expires the discount for the buyers it serves.
 */
interface ShopifyRolloutDiscountChange extends ShopifyRolloutChange
{
    
    /**
     * The date and time when the treatment's record of this change was created. When a later edit of the treatment creates the record again, this is the time of that edit, not the time when the change was first made.
     *
     * @return Carbon
     */
    public function getCreatedAt(): ?Carbon;

    
    /**
     * The discount that the change applies to. Returns `null` when the discount has been deleted or the caller can't read it.
     *
     * @return ShopifyDiscountNode
     */
    public function getDiscount(): ?ShopifyDiscountNode;

    
    /**
     * A globally unique ID for this change, not the resource it affects.
     *
     * @return string
     */
    public function getId(): ?string;

    /**
     * Converts this object to an array.
     * @return array
     */
    public function asArray(): array;
}
