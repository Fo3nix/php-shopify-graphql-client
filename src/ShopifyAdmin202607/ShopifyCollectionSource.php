<?php

namespace Fo3nix\ShopifyGraphQL\ShopifyAdmin202607;

use Fo3nix\ShopifyGraphQL\ShopifyAdmin202607\ShopifyApp;
use Carbon\Carbon;

/**
 * A source that provides products for a collection.
 */
interface ShopifyCollectionSource extends ShopifyNode
{
    
    /**
     * The app that created this source, if applicable. In the case of shareable sources, this app manages this source's conditions and selections exclusively.
     *
     * @return ShopifyApp
     */
    public function getApp(): ?ShopifyApp;

    
    /**
     * The date and time when the source was created. For a storefront slot source, the date and time when its storefront slot was created.
     *
     * @return Carbon
     */
    public function getCreatedAt(): ?Carbon;

    
    /**
     * An optional description of the source.
     *
     * @return string
     */
    public function getDescription(): ?string;

    
    /**
     * The unique identifier for this source.
     *
     * @return string
     */
    public function getId(): ?string;

    
    /**
     * The title of the source.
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
