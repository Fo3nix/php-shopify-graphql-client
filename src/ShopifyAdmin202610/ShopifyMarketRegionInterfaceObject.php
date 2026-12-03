<?php

namespace Fo3nix\ShopifyGraphQL\ShopifyAdmin202610;

use GraphQL\SchemaObject\InterfaceObject;

/**
 * A geographic region which comprises a market.
 */
class ShopifyMarketRegionInterfaceObject extends InterfaceObject
{
    const OBJECT_NAME = "MarketRegion";

    /**
     * The date and time when the region was created.
     */
    public function selectCreatedAt(): static
    {
        $this->selectField("createdAt");

        return $this;
    }

    /**
     * A globally-unique ID.
     */
    public function selectId(): static
    {
        $this->selectField("id");

        return $this;
    }

    /**
     * The name of the region.
     */
    public function selectName(): static
    {
        $this->selectField("name");

        return $this;
    }

    public function onMarketRegionCountry(): ShopifyMarketRegionCountryQueryObject
    {
        $object = new ShopifyMarketRegionCountryQueryObject();
        $this->addPossibleType($object);

        return $object;
    }

    public function onMarketRegionSubdivision(): ShopifyMarketRegionSubdivisionQueryObject
    {
        $object = new ShopifyMarketRegionSubdivisionQueryObject();
        $this->addPossibleType($object);

        return $object;
    }
}
