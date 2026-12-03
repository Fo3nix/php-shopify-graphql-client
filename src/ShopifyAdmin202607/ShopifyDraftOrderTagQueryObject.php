<?php

namespace Fo3nix\ShopifyGraphQL\ShopifyAdmin202607;

use GraphQL\SchemaObject\QueryObject;

/**
 * Represents a draft order tag.
 */
class ShopifyDraftOrderTagQueryObject extends QueryObject
{
    const OBJECT_NAME = "DraftOrderTag";

    /**
     * The date and time when the draft order tag was created.
     */
    public function selectCreatedAt(): static
    {
        $this->selectField("createdAt");

        return $this;
    }

    /**
     * Handle of draft order tag.
     */
    public function selectHandle(): static
    {
        $this->selectField("handle");

        return $this;
    }

    /**
     * ID of draft order tag.
     */
    public function selectId(): static
    {
        $this->selectField("id");

        return $this;
    }

    /**
     * Title of draft order tag.
     */
    public function selectTitle(): static
    {
        $this->selectField("title");

        return $this;
    }
}
