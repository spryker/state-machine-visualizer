<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\SalesReclamationGui\Dependency\Facade;

use Generated\Shared\Transfer\OrderTransfer;
use Generated\Shared\Transfer\ReclamationCreateRequestTransfer;
use Generated\Shared\Transfer\ReclamationTransfer;

class SalesReclamationGuiToSalesReclamationFacadeBridge implements SalesReclamationGuiToSalesReclamationFacadeInterface
{
    /**
     * @var \Spryker\Zed\SalesReclamation\Business\SalesReclamationFacadeInterface
     */
    protected $salesReclamationFacade;

    /**
     * @param \Spryker\Zed\SalesReclamation\Business\SalesReclamationFacadeInterface $salesReclamationFacade
     */
    public function __construct($salesReclamationFacade)
    {
        $this->salesReclamationFacade = $salesReclamationFacade;
    }

    public function createReclamation(ReclamationCreateRequestTransfer $reclamationCreateRequestTransfer): ReclamationTransfer
    {
        return $this->salesReclamationFacade->createReclamation($reclamationCreateRequestTransfer);
    }

    public function mapOrderTransferToReclamationTransfer(
        OrderTransfer $orderTransfer,
        ReclamationTransfer $reclamationTransfer
    ): ReclamationTransfer {
        return $this->salesReclamationFacade->mapOrderTransferToReclamationTransfer($orderTransfer, $reclamationTransfer);
    }

    public function getReclamationById(ReclamationTransfer $reclamationTransfer): ReclamationTransfer
    {
        return $this->salesReclamationFacade->getReclamationById($reclamationTransfer);
    }

    public function closeReclamation(ReclamationTransfer $reclamationTransfer): ReclamationTransfer
    {
        return $this->salesReclamationFacade->closeReclamation($reclamationTransfer);
    }
}
