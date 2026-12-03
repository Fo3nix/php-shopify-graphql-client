<?php

namespace Fo3nix\ShopifyGraphQL\ShopifyAdmin202610;

use GraphQL\SchemaObject\QueryObject;

/**
 * Return type for `pointOfSaleDevicePaymentSessionClose` mutation.
 */
class ShopifyPointOfSaleDevicePaymentSessionClosePayloadQueryObject extends QueryObject
{
    const OBJECT_NAME = "PointOfSaleDevicePaymentSessionClosePayload";

    /**
     * The closed point of sale device payment session. Returns `null` if the session's location doesn't have a POS Pro subscription, even though the session is closed.
     */
    public function selectPointOfSaleDevicePaymentSession(?ShopifyPointOfSaleDevicePaymentSessionClosePayloadPointOfSaleDevicePaymentSessionArgumentsObject $argsObject = null): ShopifyPointOfSaleDevicePaymentSessionQueryObject
    {
        $object = new ShopifyPointOfSaleDevicePaymentSessionQueryObject("pointOfSaleDevicePaymentSession");
        if ($argsObject !== null) {
            $object->appendArguments($argsObject->toArray());
        }
        $this->selectField($object);

        return $object;
    }

    /**
     * The list of errors that occurred from executing the mutation.
     */
    public function selectUserErrors(?ShopifyPointOfSaleDevicePaymentSessionClosePayloadUserErrorsArgumentsObject $argsObject = null): ShopifyPointOfSaleDevicePaymentSessionCloseUserErrorQueryObject
    {
        $object = new ShopifyPointOfSaleDevicePaymentSessionCloseUserErrorQueryObject("userErrors");
        if ($argsObject !== null) {
            $object->appendArguments($argsObject->toArray());
        }
        $this->selectField($object);

        return $object;
    }
}
