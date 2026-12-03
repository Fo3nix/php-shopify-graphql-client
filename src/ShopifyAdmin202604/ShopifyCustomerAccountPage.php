<?php

namespace Fo3nix\ShopifyGraphQL\ShopifyAdmin202604;

use Carbon\Carbon;

/**
 * A customer account page.
 */
interface ShopifyCustomerAccountPage extends ShopifyNavigable, ShopifyNode
{
    
    /**
     * The date and time when the customer account page was created.
     *
     * @return Carbon
     */
    public function getCreatedAt(): ?Carbon;

    
    /**
     * A default [cursor](https://shopify.dev/api/usage/pagination-graphql) that returns the single next record, sorted ascending by ID.
     *
     * @return string
     */
    public function getDefaultCursor(): ?string;

    
    /**
     * A unique, human-friendly string for the customer account page.
     *
     * @return string
     */
    public function getHandle(): ?string;

    
    /**
     * The unique ID for the customer account page.
     *
     * @return string
     */
    public function getId(): ?string;

    
    /**
     * The title of the customer account page.
     *
     * @return string
     */
    public function getTitle(): ?string;

    /**
     * Converts this object to an array.
     * @return array
     */
    public function asArray(): array;
}
