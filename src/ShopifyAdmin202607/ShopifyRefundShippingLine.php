<?php

namespace Fo3nix\ShopifyGraphQL\ShopifyAdmin202607;

use Carbon\Carbon;
use Fo3nix\ShopifyGraphQL\ShopifyAdmin202607\ShopifyShippingLine;
use Fo3nix\ShopifyGraphQL\ShopifyAdmin202607\ShopifyMoneyBag;

/**
 * A shipping line item that's included in a refund.
 */
class ShopifyRefundShippingLine implements ShopifyNode
{
    protected $createdAt;
    protected $id;
    protected $shippingLine;
    protected $subtotalAmountSet;
    protected $taxAmountSet;

    
    /**
     * The date and time when the refund shipping line was created.
     *
     * @return Carbon
     */
    public function getCreatedAt(): ?Carbon
    {
        return $this->createdAt;
    }

    
    /**
     * A globally-unique ID.
     *
     * @return string
     */
    public function getId(): ?string
    {
        return $this->id;
    }

    
    /**
     * The `ShippingLine` resource associated to the refunded shipping line item.
     *
     * @return ShopifyShippingLine
     */
    public function getShippingLine(): ?ShopifyShippingLine
    {
        return $this->shippingLine;
    }

    
    /**
     * The subtotal amount of the refund shipping line in shop and presentment currencies.
     *
     * @return ShopifyMoneyBag
     */
    public function getSubtotalAmountSet(): ?ShopifyMoneyBag
    {
        return $this->subtotalAmountSet;
    }

    
    /**
     * The tax amount of the refund shipping line in shop and presentment currencies.
     *
     * @return ShopifyMoneyBag
     */
    public function getTaxAmountSet(): ?ShopifyMoneyBag
    {
        return $this->taxAmountSet;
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
            if (isset($data['id']) && $data['id'] !== null) {
                $instance->id = $data['id'];
            }
            if (isset($data['shippingLine']) && $data['shippingLine'] !== null) {
                $instance->shippingLine = ShopifyShippingLine::fromArray($data['shippingLine']);
            }
            if (isset($data['subtotalAmountSet']) && $data['subtotalAmountSet'] !== null) {
                $instance->subtotalAmountSet = ShopifyMoneyBag::fromArray($data['subtotalAmountSet']);
            }
            if (isset($data['taxAmountSet']) && $data['taxAmountSet'] !== null) {
                $instance->taxAmountSet = ShopifyMoneyBag::fromArray($data['taxAmountSet']);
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
            if ($this->id !== null) {
                $data['id'] = $this->id;
            }
            if ($this->shippingLine !== null) {
                $data['shippingLine'] = $this->shippingLine->asArray();
            }
            if ($this->subtotalAmountSet !== null) {
                $data['subtotalAmountSet'] = $this->subtotalAmountSet->asArray();
            }
            if ($this->taxAmountSet !== null) {
                $data['taxAmountSet'] = $this->taxAmountSet->asArray();
            }
            return $data;
        }
}
