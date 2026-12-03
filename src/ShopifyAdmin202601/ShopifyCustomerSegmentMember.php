<?php

namespace Fo3nix\ShopifyGraphQL\ShopifyAdmin202601;

use Fo3nix\ShopifyGraphQL\ShopifyAdmin202601\ShopifyMoneyV2;
use Carbon\Carbon;
use Fo3nix\ShopifyGraphQL\ShopifyAdmin202601\ShopifyMailingAddress;
use Fo3nix\ShopifyGraphQL\ShopifyAdmin202601\ShopifyCustomerEmailAddress;
use Fo3nix\ShopifyGraphQL\ShopifyAdmin202601\ShopifyCustomerPhoneNumber;
use Fo3nix\ShopifyGraphQL\ShopifyAdmin202601\ShopifyCustomerMergeable;
use Fo3nix\ShopifyGraphQL\ShopifyAdmin202601\ShopifyMetafield;
use Fo3nix\ShopifyGraphQL\ShopifyAdmin202601\ShopifyMetafieldConnection;

/**
 * The member of a segment.
 */
class ShopifyCustomerSegmentMember implements ShopifyHasMetafields
{
    protected $amountSpent;
    protected $createdAt;
    protected $defaultAddress;
    protected $defaultEmailAddress;
    protected $defaultPhoneNumber;
    protected $displayName;
    protected $firstName;
    protected $id;
    protected $lastName;
    protected $lastOrderId;
    protected $mergeable;
    protected $metafield;
    protected $metafields;
    protected $note;
    protected $numberOfOrders;

    
    /**
     * The total amount of money that the member has spent on orders.
     *
     * @return ShopifyMoneyV2
     */
    public function getAmountSpent(): ?ShopifyMoneyV2
    {
        return $this->amountSpent;
    }

    
    /**
     * The date and time when the member's customer record was created.
     *
     * @return Carbon
     */
    public function getCreatedAt(): ?Carbon
    {
        return $this->createdAt;
    }

    
    /**
     * The member's default address.
     *
     * @return ShopifyMailingAddress
     */
    public function getDefaultAddress(): ?ShopifyMailingAddress
    {
        return $this->defaultAddress;
    }

    
    /**
     * The member's default email address.
     *
     * @return ShopifyCustomerEmailAddress
     */
    public function getDefaultEmailAddress(): ?ShopifyCustomerEmailAddress
    {
        return $this->defaultEmailAddress;
    }

    
    /**
     * The member's default phone number.
     *
     * @return ShopifyCustomerPhoneNumber
     */
    public function getDefaultPhoneNumber(): ?ShopifyCustomerPhoneNumber
    {
        return $this->defaultPhoneNumber;
    }

    
    /**
     * The full name of the member, which is based on the values of the `first_name` and `last_name` fields. If the member's first name and last name aren't available, then the customer's email address is used. If the customer's email address isn't available, then the customer's phone number is used. An app that isn't approved to read the customer's email address or phone number gets the member's ID instead of that fallback.
     *
     * @return string
     */
    public function getDisplayName(): ?string
    {
        return $this->displayName;
    }

    
    /**
     * The member's first name.
     *
     * @return string
     */
    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    
    /**
     * The member’s ID.
     *
     * @return string
     */
    public function getId(): ?string
    {
        return $this->id;
    }

    
    /**
     * The member's last name.
     *
     * @return string
     */
    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    
    /**
     * The ID of the member's most recent order.
     *
     * @return string
     */
    public function getLastOrderId(): ?string
    {
        return $this->lastOrderId;
    }

    
    /**
     * Whether the customer can be merged with another customer.
     *
     * @return ShopifyCustomerMergeable
     */
    public function getMergeable(): ?ShopifyCustomerMergeable
    {
        return $this->mergeable;
    }

    
    /**
     * A [custom field](https://shopify.dev/docs/apps/build/custom-data),
     * including its `namespace` and `key`, that's associated with a Shopify resource
     * for the purposes of adding and storing additional information.
     *
     * @return ShopifyMetafield
     */
    public function getMetafield(): ?ShopifyMetafield
    {
        return $this->metafield;
    }

    
    /**
     * A list of [custom fields](https://shopify.dev/docs/apps/build/custom-data)
     * that a merchant associates with a Shopify resource.
     *
     * @return ShopifyMetafieldConnection
     */
    public function getMetafields(): ?ShopifyMetafieldConnection
    {
        return $this->metafields;
    }

    
    /**
     * A note about the member.
     *
     * @return string
     */
    public function getNote(): ?string
    {
        return $this->note;
    }

    
    /**
     * The total number of orders that the member has made.
     *
     * @return string
     */
    public function getNumberOfOrders(): mixed
    {
        return $this->numberOfOrders;
    }

        /**
         * @param array $data
         * @return self
         */
        public static function fromArray(array $data): self
        {
            $instance = new self();
            if (isset($data['amountSpent']) && $data['amountSpent'] !== null) {
                $instance->amountSpent = ShopifyMoneyV2::fromArray($data['amountSpent']);
            }
            if (isset($data['createdAt']) && $data['createdAt'] !== null) {
                $instance->createdAt = new Carbon($data['createdAt']);
            }
            if (isset($data['defaultAddress']) && $data['defaultAddress'] !== null) {
                $instance->defaultAddress = ShopifyMailingAddress::fromArray($data['defaultAddress']);
            }
            if (isset($data['defaultEmailAddress']) && $data['defaultEmailAddress'] !== null) {
                $instance->defaultEmailAddress = ShopifyCustomerEmailAddress::fromArray($data['defaultEmailAddress']);
            }
            if (isset($data['defaultPhoneNumber']) && $data['defaultPhoneNumber'] !== null) {
                $instance->defaultPhoneNumber = ShopifyCustomerPhoneNumber::fromArray($data['defaultPhoneNumber']);
            }
            if (isset($data['displayName']) && $data['displayName'] !== null) {
                $instance->displayName = $data['displayName'];
            }
            if (isset($data['firstName']) && $data['firstName'] !== null) {
                $instance->firstName = $data['firstName'];
            }
            if (isset($data['id']) && $data['id'] !== null) {
                $instance->id = $data['id'];
            }
            if (isset($data['lastName']) && $data['lastName'] !== null) {
                $instance->lastName = $data['lastName'];
            }
            if (isset($data['lastOrderId']) && $data['lastOrderId'] !== null) {
                $instance->lastOrderId = $data['lastOrderId'];
            }
            if (isset($data['mergeable']) && $data['mergeable'] !== null) {
                $instance->mergeable = ShopifyCustomerMergeable::fromArray($data['mergeable']);
            }
            if (isset($data['metafield']) && $data['metafield'] !== null) {
                $instance->metafield = ShopifyMetafield::fromArray($data['metafield']);
            }
            if (isset($data['metafields']) && $data['metafields'] !== null) {
                $instance->metafields = ShopifyMetafieldConnection::fromArray($data['metafields']);
            }
            if (isset($data['note']) && $data['note'] !== null) {
                $instance->note = $data['note'];
            }
            if (isset($data['numberOfOrders']) && $data['numberOfOrders'] !== null) {
                $instance->numberOfOrders = $data['numberOfOrders'];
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
            if ($this->amountSpent !== null) {
                $data['amountSpent'] = $this->amountSpent->asArray();
            }
            if ($this->createdAt !== null) {
                $data['createdAt'] = $this->createdAt->toIso8601String();
            }
            if ($this->defaultAddress !== null) {
                $data['defaultAddress'] = $this->defaultAddress->asArray();
            }
            if ($this->defaultEmailAddress !== null) {
                $data['defaultEmailAddress'] = $this->defaultEmailAddress->asArray();
            }
            if ($this->defaultPhoneNumber !== null) {
                $data['defaultPhoneNumber'] = $this->defaultPhoneNumber->asArray();
            }
            if ($this->displayName !== null) {
                $data['displayName'] = $this->displayName;
            }
            if ($this->firstName !== null) {
                $data['firstName'] = $this->firstName;
            }
            if ($this->id !== null) {
                $data['id'] = $this->id;
            }
            if ($this->lastName !== null) {
                $data['lastName'] = $this->lastName;
            }
            if ($this->lastOrderId !== null) {
                $data['lastOrderId'] = $this->lastOrderId;
            }
            if ($this->mergeable !== null) {
                $data['mergeable'] = $this->mergeable->asArray();
            }
            if ($this->metafield !== null) {
                $data['metafield'] = $this->metafield->asArray();
            }
            if ($this->metafields !== null) {
                $data['metafields'] = $this->metafields->asArray();
            }
            if ($this->note !== null) {
                $data['note'] = $this->note;
            }
            if ($this->numberOfOrders !== null) {
                $data['numberOfOrders'] = $this->numberOfOrders;
            }
            return $data;
        }
}
