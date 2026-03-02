<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Glue\PriceProductVolumesRestApi\Processor\Mapper;

use ArrayObject;
use Generated\Shared\Transfer\CurrentProductPriceTransfer;
use Generated\Shared\Transfer\MoneyValueTransfer;
use Generated\Shared\Transfer\PriceProductTransfer;
use Generated\Shared\Transfer\RestProductPriceAttributesTransfer;
use Generated\Shared\Transfer\RestProductPriceVolumesAttributesTransfer;
use Spryker\Glue\PriceProductVolumesRestApi\Dependency\Client\PriceProductVolumesRestApiToPriceProductVolumeClientInterface;

class PriceProductVolumeMapper implements PriceProductVolumeMapperInterface
{
    /**
     * @var \Spryker\Glue\PriceProductVolumesRestApi\Dependency\Client\PriceProductVolumesRestApiToPriceProductVolumeClientInterface
     */
    protected $priceProductVolumeClient;

    public function __construct(PriceProductVolumesRestApiToPriceProductVolumeClientInterface $priceProductVolumeClient)
    {
        $this->priceProductVolumeClient = $priceProductVolumeClient;
    }

    public function mapPriceProductVolumeDataToRestProductPricesAttributes(
        CurrentProductPriceTransfer $currentProductPriceTransfer,
        RestProductPriceAttributesTransfer $restProductPriceAttributesTransfer
    ): RestProductPriceAttributesTransfer {
        if (!$currentProductPriceTransfer->getPriceData()) {
            return $restProductPriceAttributesTransfer;
        }

        $priceProductTransfer = $this->createPriceProductTransfer($currentProductPriceTransfer);

        $productPriceTransfers = $this->priceProductVolumeClient->extractProductPricesForProductAbstract([$priceProductTransfer]);
        $restProductPriceVolumesAttributesTransfers = $this->mapProductPriceTransfersToRestProductPriceVolumesAttributesTransfers(
            $productPriceTransfers,
            [],
            $restProductPriceAttributesTransfer->getPriceTypeName(),
        );

        return $restProductPriceAttributesTransfer->setVolumePrices(new ArrayObject($restProductPriceVolumesAttributesTransfers));
    }

    protected function createPriceProductTransfer(CurrentProductPriceTransfer $currentProductPriceTransfer): PriceProductTransfer
    {
        $moneyValueTransfer = (new MoneyValueTransfer())
            ->setPriceData($currentProductPriceTransfer->getPriceDataOrFail())
            ->setPriceDataByPriceType($currentProductPriceTransfer->getPriceDataByPriceType());

        return (new PriceProductTransfer())->setMoneyValue($moneyValueTransfer);
    }

    /**
     * @param array<\Generated\Shared\Transfer\PriceProductTransfer> $priceProductTransfers
     * @param array<\Generated\Shared\Transfer\RestProductPriceVolumesAttributesTransfer> $restProductPriceVolumesAttributesTransfers
     * @param string|null $priceTypeName
     *
     * @return array<\Generated\Shared\Transfer\RestProductPriceVolumesAttributesTransfer>
     */
    protected function mapProductPriceTransfersToRestProductPriceVolumesAttributesTransfers(
        array $priceProductTransfers,
        array $restProductPriceVolumesAttributesTransfers,
        ?string $priceTypeName
    ): array {
        foreach ($priceProductTransfers as $priceProductTransfer) {
            if ($priceProductTransfer->getPriceTypeName() === null || $priceProductTransfer->getPriceTypeName() === $priceTypeName) {
                $restProductPriceVolumesAttributesTransfers[] = $this->mapPriceProductTransferToRestProductPriceVolumesAttributesTransfer(
                    $priceProductTransfer,
                    new RestProductPriceVolumesAttributesTransfer(),
                );
            }
        }

        return $restProductPriceVolumesAttributesTransfers;
    }

    protected function mapPriceProductTransferToRestProductPriceVolumesAttributesTransfer(
        PriceProductTransfer $priceProductTransfer,
        RestProductPriceVolumesAttributesTransfer $restProductPriceVolumesAttributesTransfer
    ): RestProductPriceVolumesAttributesTransfer {
        $restProductPriceVolumesAttributesTransfer->fromArray($priceProductTransfer->getMoneyValueOrFail()->toArray(), true);
        $restProductPriceVolumesAttributesTransfer->setQuantity($priceProductTransfer->getVolumeQuantity());

        return $restProductPriceVolumesAttributesTransfer;
    }
}
