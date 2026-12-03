<?php

namespace Fo3nix\ShopifyGraphQL\ShopifyAdmin202610;

use GraphQL\SchemaObject\InterfaceObject;

/**
 * A rollout treatment change that applies to a theme. The concrete type identifies the operation applied to the buyers the treatment serves.
 */
class ShopifyRolloutThemeChangeInterfaceObject extends InterfaceObject
{
    const OBJECT_NAME = "RolloutThemeChange";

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

    /**
     * The theme that the change applies to. Returns `null` when the theme has been deleted or the caller can't read it.
     */
    public function selectTheme(?ShopifyRolloutThemeChangeThemeArgumentsObject $argsObject = null): ShopifyOnlineStoreThemeQueryObject
    {
        $object = new ShopifyOnlineStoreThemeQueryObject("theme");
        if ($argsObject !== null) {
            $object->appendArguments($argsObject->toArray());
        }
        $this->selectField($object);

        return $object;
    }

    public function onRolloutThemePublishChange(): ShopifyRolloutThemePublishChangeQueryObject
    {
        $object = new ShopifyRolloutThemePublishChangeQueryObject();
        $this->addPossibleType($object);

        return $object;
    }
}
