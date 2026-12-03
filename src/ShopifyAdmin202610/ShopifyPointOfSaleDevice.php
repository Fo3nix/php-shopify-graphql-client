<?php

namespace Fo3nix\ShopifyGraphQL\ShopifyAdmin202610;

use Fo3nix\ShopifyGraphQL\ShopifyAdmin202610\ShopifyPointOfSaleDevicePaymentSession;
use Fo3nix\ShopifyGraphQL\ShopifyAdmin202610\ShopifyCashDrawer;
use Carbon\Carbon;

/**
 * Represents a mobile device that Shopify Point of Sale has been installed on.
 */
class ShopifyPointOfSaleDevice implements ShopifyNode
{
    protected $activePaymentSession;
    protected $cashDrawer;
    protected $createdAt;
    protected $fiscalDeviceIdentifier;
    protected $id;

    
    /**
     * The currently open payment session for this device. Data is returned only if the device's location has a POS Pro subscription.
     *
     * @return ShopifyPointOfSaleDevicePaymentSession
     */
    public function getActivePaymentSession(): ?ShopifyPointOfSaleDevicePaymentSession
    {
        return $this->activePaymentSession;
    }

    
    /**
     * The cash drawer that this device is currently assigned to. Data is returned only if the device's location has a POS Pro subscription.
     *
     * @return ShopifyCashDrawer
     */
    public function getCashDrawer(): ?ShopifyCashDrawer
    {
        return $this->cashDrawer;
    }

    
    /**
     * The date and time when the point of sale device was created.
     *
     * @return Carbon
     */
    public function getCreatedAt(): ?Carbon
    {
        return $this->createdAt;
    }

    
    /**
     * The Shopify-assigned fiscal register identifier for the device, such as Sweden's manufacturing number (tillverkningsnummer). Only present for devices at locations in countries whose fiscal regulations require registering the device with the tax authority.
     *
     * @return string
     */
    public function getFiscalDeviceIdentifier(): ?string
    {
        return $this->fiscalDeviceIdentifier;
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
         * @param array $data
         * @return self
         */
        public static function fromArray(array $data): self
        {
            $instance = new self();
            if (isset($data['activePaymentSession']) && $data['activePaymentSession'] !== null) {
                $instance->activePaymentSession = ShopifyPointOfSaleDevicePaymentSession::fromArray($data['activePaymentSession']);
            }
            if (isset($data['cashDrawer']) && $data['cashDrawer'] !== null) {
                $instance->cashDrawer = ShopifyCashDrawer::fromArray($data['cashDrawer']);
            }
            if (isset($data['createdAt']) && $data['createdAt'] !== null) {
                $instance->createdAt = new Carbon($data['createdAt']);
            }
            if (isset($data['fiscalDeviceIdentifier']) && $data['fiscalDeviceIdentifier'] !== null) {
                $instance->fiscalDeviceIdentifier = $data['fiscalDeviceIdentifier'];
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
            if ($this->activePaymentSession !== null) {
                $data['activePaymentSession'] = $this->activePaymentSession->asArray();
            }
            if ($this->cashDrawer !== null) {
                $data['cashDrawer'] = $this->cashDrawer->asArray();
            }
            if ($this->createdAt !== null) {
                $data['createdAt'] = $this->createdAt->toIso8601String();
            }
            if ($this->fiscalDeviceIdentifier !== null) {
                $data['fiscalDeviceIdentifier'] = $this->fiscalDeviceIdentifier;
            }
            if ($this->id !== null) {
                $data['id'] = $this->id;
            }
            return $data;
        }
}
