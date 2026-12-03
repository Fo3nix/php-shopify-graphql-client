<?php

namespace Fo3nix\ShopifyGraphQL\ShopifyAdmin202610;

use Fo3nix\ShopifyGraphQL\ShopifyAdmin202610\ShopifyCheckoutAndAccountsConfiguration;
use Carbon\Carbon;

/**
 * A rollout treatment change that applies to a checkout and accounts configuration.
 */
interface ShopifyRolloutCheckoutAndAccountsConfigurationChange extends ShopifyRolloutChange
{
    
    /**
     * The configuration that the change applies to. Returns `null` when the configuration has been deleted or the caller can't read it.
     *
     * @return ShopifyCheckoutAndAccountsConfiguration
     */
    public function getCheckoutAndAccountsConfiguration(): ?ShopifyCheckoutAndAccountsConfiguration;

    
    /**
     * The date and time when the treatment's record of this change was created. When a later edit of the treatment creates the record again, this is the time of that edit, not the time when the change was first made.
     *
     * @return Carbon
     */
    public function getCreatedAt(): ?Carbon;

    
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
