<?php

namespace Fo3nix\ShopifyGraphQL\ShopifyAdmin202610;

use GraphQL\SchemaObject\InterfaceObject;

/**
 * A rollout treatment change that applies to a catalog. The concrete type identifies the operation applied to the buyers the treatment serves.
 */
class ShopifyRolloutCatalogChangeInterfaceObject extends InterfaceObject
{
    const OBJECT_NAME = "RolloutCatalogChange";

    /**
     * The catalog that the change applies to. Returns `null` when the catalog has been deleted or the caller can't read it.
     */
    public function selectCatalog(?ShopifyRolloutCatalogChangeCatalogArgumentsObject $argsObject = null): ShopifyCatalogInterfaceObject
    {
        $object = new ShopifyCatalogInterfaceObject("catalog");
        if ($argsObject !== null) {
            $object->appendArguments($argsObject->toArray());
        }
        $this->selectField($object);

        return $object;
    }

    /**
     * The date and time when the treatment's record of this change was created. When a later edit of the treatment creates the record again, this is the time of that edit, not the time when the change was first made.
     */
    public function selectCreatedAt(): static
    {
        $this->selectField("createdAt");

        return $this;
    }

    /**
     * A globally unique ID for this change, not the resource it affects.
     */
    public function selectId(): static
    {
        $this->selectField("id");

        return $this;
    }

    public function onRolloutCatalogActivateChange(): ShopifyRolloutCatalogActivateChangeQueryObject
    {
        $object = new ShopifyRolloutCatalogActivateChangeQueryObject();
        $this->addPossibleType($object);

        return $object;
    }

    public function onRolloutCatalogDraftChange(): ShopifyRolloutCatalogDraftChangeQueryObject
    {
        $object = new ShopifyRolloutCatalogDraftChangeQueryObject();
        $this->addPossibleType($object);

        return $object;
    }
}
