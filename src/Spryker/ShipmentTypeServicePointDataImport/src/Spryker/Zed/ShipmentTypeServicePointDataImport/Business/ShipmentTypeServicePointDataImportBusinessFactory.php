<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace Spryker\Zed\ShipmentTypeServicePointDataImport\Business;

use Spryker\Zed\DataImport\Business\DataImportBusinessFactory;
use Spryker\Zed\DataImport\Business\Model\DataImporterInterface;
use Spryker\Zed\DataImport\Business\Model\DataImportStep\DataImportStepInterface;
use Spryker\Zed\ShipmentTypeServicePointDataImport\Business\DataImportStep\ShipmentTypeServiceType\ServiceTypeKeyToIdServiceTypeStep;
use Spryker\Zed\ShipmentTypeServicePointDataImport\Business\DataImportStep\ShipmentTypeServiceType\ShipmentTypeKeyToIdShipmentTypeStep;
use Spryker\Zed\ShipmentTypeServicePointDataImport\Business\DataImportStep\ShipmentTypeServiceType\ShipmentTypeServiceTypeWriterStep;

/**
 * @method \Spryker\Zed\ShipmentTypeServicePointDataImport\ShipmentTypeServicePointDataImportConfig getConfig()
 */
class ShipmentTypeServicePointDataImportBusinessFactory extends DataImportBusinessFactory
{
    public function getShipmentTypeServiceTypeDataImporter(): DataImporterInterface
    {
        $dataImporter = $this->getCsvDataImporterFromConfig(
            $this->getConfig()->getShipmentTypeServiceTypeDataImporterConfiguration(),
        );

        $dataSetStepBroker = $this->createTransactionAwareDataSetStepBroker();
        $dataSetStepBroker
            ->addStep($this->createShipmentTypeKeyToIdShipmentTypeStep())
            ->addStep($this->createServiceTypeKeyToIdServiceTypeStep())
            ->addStep($this->createShipmentTypeServiceTypeWriterStep());
        $dataImporter->addDataSetStepBroker($dataSetStepBroker);

        return $dataImporter;
    }

    public function createShipmentTypeKeyToIdShipmentTypeStep(): DataImportStepInterface
    {
        return new ShipmentTypeKeyToIdShipmentTypeStep();
    }

    public function createServiceTypeKeyToIdServiceTypeStep(): DataImportStepInterface
    {
        return new ServiceTypeKeyToIdServiceTypeStep();
    }

    public function createShipmentTypeServiceTypeWriterStep(): DataImportStepInterface
    {
        return new ShipmentTypeServiceTypeWriterStep();
    }
}
