<?php

namespace Fo3nix\ShopifyGraphQL\ShopifyAdmin202610;

use Carbon\Carbon;
use Fo3nix\ShopifyGraphQL\ShopifyAdmin202610\ShopifyDiscountNode;

/**
 * A rollout treatment change that makes a discount available to the buyers the treatment serves, regardless of the discount's own `startsAt`, `endsAt`, or `status`. Returned by [`RolloutTreatment.changes`](https://shopify.dev/docs/api/admin-graphql/latest/objects/RolloutTreatment#field-RolloutTreatment.fields.changes).
 */
class ShopifyRolloutDiscountActivateChange implements ShopifyRolloutChange, ShopifyRolloutDiscountChange
{
    protected $createdAt;
    protected $discount;
    protected $id;

    
    /**
     * The date and time when the treatment's record of this change was created. When a later edit of the treatment creates the record again, this is the time of that edit, not the time when the change was first made.
     *
     * @return Carbon
     */
    public function getCreatedAt(): ?Carbon
    {
        return $this->createdAt;
    }

    
    /**
     * The discount that the change applies to. Returns `null` when the discount has been deleted or the caller can't read it.
     *
     * @return ShopifyDiscountNode
     */
    public function getDiscount(): ?ShopifyDiscountNode
    {
        return $this->discount;
    }

    
    /**
     * A globally unique ID for this change, not the resource it affects.
     *
     * @return string
     */
    public function getId(): ?string
    {
        return $this->id;
    }

        /**
         * @param array $data
         * @return self
         */
        public static function fromArray(array $data): self
        {
            $instance = new self();
            if (isset($data['createdAt']) && $data['createdAt'] !== null) {
                $instance->createdAt = new Carbon($data['createdAt']);
            }
            if (isset($data['discount']) && $data['discount'] !== null) {
                $instance->discount = ShopifyDiscountNode::fromArray($data['discount']);
            }
            if (isset($data['id']) && $data['id'] !== null) {
                $instance->id = $data['id'];
            }
            return $instance;
        }

        /**
         * @param string $json
         * @return self
         */
        public static function fromJson(string $json): self
        {
            $data = json_decode($json, true);
            if ($data === null && json_last_error() !== JSON_ERROR_NONE) {
                throw new \InvalidArgumentException('Invalid JSON provided to fromJson method: ' . json_last_error_msg());
            }
            return self::fromArray($data);
        }

        /**
         * Converts this object to an array.
         * @return array
         */
        public function asArray(): array
        {
            $data = [];
            if ($this->createdAt !== null) {
                $data['createdAt'] = $this->createdAt->toIso8601String();
            }
            if ($this->discount !== null) {
                $data['discount'] = $this->discount->asArray();
            }
            if ($this->id !== null) {
                $data['id'] = $this->id;
            }
            return $data;
        }
}
