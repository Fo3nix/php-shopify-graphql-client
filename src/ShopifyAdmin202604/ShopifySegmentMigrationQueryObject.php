<?php

namespace Fo3nix\ShopifyGraphQL\ShopifyAdmin202604;

use GraphQL\SchemaObject\QueryObject;

/**
 * A segment and its corresponding saved search.
 * For example, you can use `SegmentMigration` to retrieve the segment ID that corresponds to a saved search ID.
 */
class ShopifySegmentMigrationQueryObject extends QueryObject
{
    const OBJECT_NAME = "SegmentMigration";

    /**
     * The date and time when the segment migration was created. This isn't the creation time of the segment or the saved search.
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
     * The ID of the saved search.
     */
    public function selectSavedSearchId(): static
    {
        $this->selectField("savedSearchId");

        return $this;
    }

    /**
     * The ID of the segment.
     */
    public function selectSegmentId(): static
    {
        $this->selectField("segmentId");

        return $this;
    }
}
