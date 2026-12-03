<?php

namespace Fo3nix\ShopifyGraphQL\ShopifyAdmin202610;

use Fo3nix\ShopifyGraphQL\ShopifyAdmin202610\ShopifySubscriptionContract;
use Carbon\Carbon;
use Fo3nix\ShopifyGraphQL\ShopifyAdmin202610\ShopifyMoneyV2;
use Fo3nix\ShopifyGraphQL\ShopifyAdmin202610\ShopifyAttribute;
use Fo3nix\ShopifyGraphQL\ShopifyAdmin202610\ShopifySubscriptionDiscountAllocation;
use Fo3nix\ShopifyGraphQL\ShopifyAdmin202610\ShopifySubscriptionPricingPolicy;
use Fo3nix\ShopifyGraphQL\ShopifyAdmin202610\ShopifyImage;
use Fo3nix\ShopifyGraphQL\ShopifyAdmin202610\ShopifyWeight;

/**
 * A product line item within a [`SubscriptionContract`](https://shopify.dev/docs/api/admin-graphql/latest/objects/SubscriptionContract). Each line represents a specific product variant that the customer subscribes to, including its quantity, pricing, and whether shipping is required.
 *
 * The line maintains references to the [`ProductVariant`](https://shopify.dev/docs/api/admin-graphql/latest/objects/ProductVariant), [`SellingPlan`](https://shopify.dev/docs/api/admin-graphql/latest/objects/SellingPlan), and custom [`Attribute`](https://shopify.dev/docs/api/admin-graphql/latest/objects/Attribute) objects. It tracks the current price and any scheduled price changes through its [`pricingPolicy`](https://shopify.dev/docs/api/admin-graphql/latest/objects/SubscriptionPricingPolicy). You can modify lines through [`SubscriptionDraft`](https://shopify.dev/docs/api/admin-graphql/latest/objects/SubscriptionDraft) objects without affecting the original contract until you commit changes.
 *
 * Learn more about [subscription contracts](https://shopify.dev/docs/apps/build/purchase-options/subscriptions/contracts) and [selling plans](https://shopify.dev/docs/apps/build/purchase-options/subscriptions/selling-plans).
 */
class ShopifySubscriptionLine
{
    protected $concatenatedOriginContract;
    protected $createdAt;
    protected $currentPrice;
    protected $customAttributes;
    protected $discountAllocations;
    protected $id;
    protected $lineDiscountedPrice;
    protected $pricingPolicy;
    protected $productId;
    protected $quantity;
    protected $requiresShipping;
    protected $sellingPlanId;
    protected $sellingPlanName;
    protected $sku;
    protected $taxable;
    protected $title;
    protected $variantId;
    protected $variantImage;
    protected $variantTitle;
    protected $weight;

    
    /**
     * The origin contract of the line if it was concatenated from another contract.
     *
     * @return ShopifySubscriptionContract
     */
    public function getConcatenatedOriginContract(): ?ShopifySubscriptionContract
    {
        return $this->concatenatedOriginContract;
    }

    
    /**
     * The date and time when the subscription line was created.
     *
     * @return Carbon
     */
    public function getCreatedAt(): ?Carbon
    {
        return $this->createdAt;
    }

    
    /**
     * The price per unit for the subscription line in the contract's currency.
     *
     * @return ShopifyMoneyV2
     */
    public function getCurrentPrice(): ?ShopifyMoneyV2
    {
        return $this->currentPrice;
    }

    
    /**
     * List of custom attributes associated to the line item.
     *
     * @return ShopifyAttribute[]
     */
    public function getCustomAttributes(): ?array
    {
        return $this->customAttributes;
    }

    
    /**
     * Discount allocations.
     *
     * @return ShopifySubscriptionDiscountAllocation[]
     */
    public function getDiscountAllocations(): ?array
    {
        return $this->discountAllocations;
    }

    
    /**
     * The unique ID.
     *
     * @return string
     */
    public function getId(): ?string
    {
        return $this->id;
    }

    
    /**
     * Total line price including all discounts.
     *
     * @return ShopifyMoneyV2
     */
    public function getLineDiscountedPrice(): ?ShopifyMoneyV2
    {
        return $this->lineDiscountedPrice;
    }

    
    /**
     * Describe the price changes of the line over time.
     *
     * @return ShopifySubscriptionPricingPolicy
     */
    public function getPricingPolicy(): ?ShopifySubscriptionPricingPolicy
    {
        return $this->pricingPolicy;
    }

    
    /**
     * The product ID associated with the subscription line.
     *
     * @return string
     */
    public function getProductId(): ?string
    {
        return $this->productId;
    }

    
    /**
     * The quantity of the unit selected for the subscription line.
     *
     * @return int
     */
    public function getQuantity(): ?int
    {
        return $this->quantity;
    }

    
    /**
     * Whether physical shipping is required for the variant.
     *
     * @return bool
     */
    public function getRequiresShipping(): ?bool
    {
        return $this->requiresShipping;
    }

    
    /**
     * The selling plan ID associated to the line.
     *
     * Indicates which selling plan was used to create this
     * contract line initially. The selling plan ID is also used to
     * find the associated delivery profile.
     *
     * The subscription contract, subscription line, or selling plan might have
     * changed. As a result, the selling plan's attributes might not
     * match the information on the contract.
     *
     * @return string
     */
    public function getSellingPlanId(): ?string
    {
        return $this->sellingPlanId;
    }

    
    /**
     * The selling plan name associated to the line. This name describes
     * the order line items created from this subscription line
     * for both merchants and customers.
     *
     * The value can be different from the selling plan's name, because both
     * the selling plan's name and the subscription line's selling_plan_name
     * attribute can be updated independently.
     *
     * @return string
     */
    public function getSellingPlanName(): ?string
    {
        return $this->sellingPlanName;
    }

    
    /**
     * Variant SKU number of the item associated with the subscription line.
     *
     * @return string
     */
    public function getSku(): ?string
    {
        return $this->sku;
    }

    
    /**
     * Whether the variant is taxable.
     *
     * @return bool
     */
    public function getTaxable(): ?bool
    {
        return $this->taxable;
    }

    
    /**
     * Product title of the item associated with the subscription line.
     *
     * @return string
     */
    public function getTitle(): ?string
    {
        return $this->title;
    }

    
    /**
     * The product variant ID associated with the subscription line.
     *
     * @return string
     */
    public function getVariantId(): ?string
    {
        return $this->variantId;
    }

    
    /**
     * The image associated with the line item's variant or product.
     *
     * @return ShopifyImage
     */
    public function getVariantImage(): ?ShopifyImage
    {
        return $this->variantImage;
    }

    
    /**
     * Product variant title of the item associated with the subscription line.
     *
     * @return string
     */
    public function getVariantTitle(): ?string
    {
        return $this->variantTitle;
    }

    
    /**
     * The weight of one unit of the item associated with the subscription line.
     *
     * @return ShopifyWeight
     */
    public function getWeight(): ?ShopifyWeight
    {
        return $this->weight;
    }

        /**
         * @param array $data
         * @return self
         */
        public static function fromArray(array $data): self
        {
            $instance = new self();
            if (isset($data['concatenatedOriginContract']) && $data['concatenatedOriginContract'] !== null) {
                $instance->concatenatedOriginContract = ShopifySubscriptionContract::fromArray($data['concatenatedOriginContract']);
            }
            if (isset($data['createdAt']) && $data['createdAt'] !== null) {
                $instance->createdAt = new Carbon($data['createdAt']);
            }
            if (isset($data['currentPrice']) && $data['currentPrice'] !== null) {
                $instance->currentPrice = ShopifyMoneyV2::fromArray($data['currentPrice']);
            }
            if (isset($data['customAttributes']) && $data['customAttributes'] !== null) {
                $instance->customAttributes = array_map(function($item) { return ShopifyAttribute::fromArray($item); }, $data['customAttributes']);
            }
            if (isset($data['discountAllocations']) && $data['discountAllocations'] !== null) {
                $instance->discountAllocations = array_map(function($item) { return ShopifySubscriptionDiscountAllocation::fromArray($item); }, $data['discountAllocations']);
            }
            if (isset($data['id']) && $data['id'] !== null) {
                $instance->id = $data['id'];
            }
            if (isset($data['lineDiscountedPrice']) && $data['lineDiscountedPrice'] !== null) {
                $instance->lineDiscountedPrice = ShopifyMoneyV2::fromArray($data['lineDiscountedPrice']);
            }
            if (isset($data['pricingPolicy']) && $data['pricingPolicy'] !== null) {
                $instance->pricingPolicy = ShopifySubscriptionPricingPolicy::fromArray($data['pricingPolicy']);
            }
            if (isset($data['productId']) && $data['productId'] !== null) {
                $instance->productId = $data['productId'];
            }
            if (isset($data['quantity']) && $data['quantity'] !== null) {
                $instance->quantity = $data['quantity'];
            }
            if (isset($data['requiresShipping']) && $data['requiresShipping'] !== null) {
                $instance->requiresShipping = $data['requiresShipping'];
            }
            if (isset($data['sellingPlanId']) && $data['sellingPlanId'] !== null) {
                $instance->sellingPlanId = $data['sellingPlanId'];
            }
            if (isset($data['sellingPlanName']) && $data['sellingPlanName'] !== null) {
                $instance->sellingPlanName = $data['sellingPlanName'];
            }
            if (isset($data['sku']) && $data['sku'] !== null) {
                $instance->sku = $data['sku'];
            }
            if (isset($data['taxable']) && $data['taxable'] !== null) {
                $instance->taxable = $data['taxable'];
            }
            if (isset($data['title']) && $data['title'] !== null) {
                $instance->title = $data['title'];
            }
            if (isset($data['variantId']) && $data['variantId'] !== null) {
                $instance->variantId = $data['variantId'];
            }
            if (isset($data['variantImage']) && $data['variantImage'] !== null) {
                $instance->variantImage = ShopifyImage::fromArray($data['variantImage']);
            }
            if (isset($data['variantTitle']) && $data['variantTitle'] !== null) {
                $instance->variantTitle = $data['variantTitle'];
            }
            if (isset($data['weight']) && $data['weight'] !== null) {
                $instance->weight = ShopifyWeight::fromArray($data['weight']);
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
            if ($this->concatenatedOriginContract !== null) {
                $data['concatenatedOriginContract'] = $this->concatenatedOriginContract->asArray();
            }
            if ($this->createdAt !== null) {
                $data['createdAt'] = $this->createdAt->toIso8601String();
            }
            if ($this->currentPrice !== null) {
                $data['currentPrice'] = $this->currentPrice->asArray();
            }
            if ($this->customAttributes !== null) {
                $data['customAttributes'] = array_map(function($item) { return $item->asArray(); }, $this->customAttributes);
            }
            if ($this->discountAllocations !== null) {
                $data['discountAllocations'] = array_map(function($item) { return $item->asArray(); }, $this->discountAllocations);
            }
            if ($this->id !== null) {
                $data['id'] = $this->id;
            }
            if ($this->lineDiscountedPrice !== null) {
                $data['lineDiscountedPrice'] = $this->lineDiscountedPrice->asArray();
            }
            if ($this->pricingPolicy !== null) {
                $data['pricingPolicy'] = $this->pricingPolicy->asArray();
            }
            if ($this->productId !== null) {
                $data['productId'] = $this->productId;
            }
            if ($this->quantity !== null) {
                $data['quantity'] = $this->quantity;
            }
            if ($this->requiresShipping !== null) {
                $data['requiresShipping'] = $this->requiresShipping;
            }
            if ($this->sellingPlanId !== null) {
                $data['sellingPlanId'] = $this->sellingPlanId;
            }
            if ($this->sellingPlanName !== null) {
                $data['sellingPlanName'] = $this->sellingPlanName;
            }
            if ($this->sku !== null) {
                $data['sku'] = $this->sku;
            }
            if ($this->taxable !== null) {
                $data['taxable'] = $this->taxable;
            }
            if ($this->title !== null) {
                $data['title'] = $this->title;
            }
            if ($this->variantId !== null) {
                $data['variantId'] = $this->variantId;
            }
            if ($this->variantImage !== null) {
                $data['variantImage'] = $this->variantImage->asArray();
            }
            if ($this->variantTitle !== null) {
                $data['variantTitle'] = $this->variantTitle;
            }
            if ($this->weight !== null) {
                $data['weight'] = $this->weight->asArray();
            }
            return $data;
        }
}
