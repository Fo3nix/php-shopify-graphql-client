<?php

namespace Fo3nix\ShopifyGraphQL\ShopifyAdmin202601;

use GraphQL\SchemaObject\ArgumentsObject;

class ShopifyRootMutationCollectionReorderProductsArgumentsObject extends ArgumentsObject
{
    const REQUIRED = ["id", "moves"];

    protected $id;
    protected $moves;

    /**
     * The ID of the collection on which to reorder products.
     */
    public function setId($id): static
    {
        $this->id = $id;

        return $this;
    }

    /**
     * A list of moves to perform, applied one at a time in the order given. Provide only the products that move; don't send the whole list.
     *
     * - `newPosition` is a zero-based index in the list as it is when the move applies, after all earlier moves in the list.
     * - `newPosition` values don't need to be unique. A value greater than or equal to the number of products moves the product to the end.
     * - Products that aren't in `moves` keep their relative order, aside from the displacement that the moves cause.
     *
     * Example:
     * - Initial order: [A, B, C, D, E] (indexes 0 to 4)
     * - Moves, applied in order: E to `newPosition: 1`, then C to `newPosition: 4`
     * - Result: [A, E, B, D, C]
     *
     * Up to 250 moves are supported.
     */
    public function setMoves(array $moves): static
    {
        $this->moves = $moves;

        return $this;
    }
}
