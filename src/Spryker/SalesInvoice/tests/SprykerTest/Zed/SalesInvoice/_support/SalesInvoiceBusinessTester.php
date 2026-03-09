<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\SalesInvoice;

use Codeception\Actor;
use Generated\Shared\Transfer\OrderInvoiceTransfer;
use Generated\Shared\Transfer\OrderTransfer;
use Spryker\Zed\SalesInvoice\Business\SalesInvoiceFacade;

/**
 * @method void wantToTest($text)
 * @method void wantTo($text)
 * @method void execute($callable)
 * @method void expectTo($prediction)
 * @method void expect($prediction)
 * @method void amGoingTo($argumentation)
 * @method void am($role)
 * @method void lookForwardTo($achieveValue)
 * @method void comment($description)
 * @method void pause()
 *
 * @SuppressWarnings(PHPMD)
 */
class SalesInvoiceBusinessTester extends Actor
{
    use _generated\SalesInvoiceBusinessTesterActions;

    /**
     * @var string
     */
    protected const DEFAULT_OMS_PROCESS_NAME = 'Test01';

    public function prepareTestStateMachine(): void
    {
        $this->configureTestStateMachine([static::DEFAULT_OMS_PROCESS_NAME]);
    }

    public function getMockedFacade(): SalesInvoiceFacade
    {
        $factory = $this->getFactory();
        $factory->setConfig(new SalesInvoiceConfigMock());

        $facade = $this->getFacade();
        $facade->setFactory($factory);

        return $facade;
    }

    public function createInvoice(): OrderInvoiceTransfer
    {
        return $this->haveOrderInvoice($this->createOrder()->getIdSalesOrder());
    }

    /**
     * @param int $number
     *
     * @return array<\Generated\Shared\Transfer\OrderInvoiceTransfer>
     */
    public function createInvoiceCollection(int $number): array
    {
        $invoiceCollection = [];
        for ($i = 1; $i <= $number; $i++) {
            $invoiceCollection[] = $this->createInvoice();
        }

        return $invoiceCollection;
    }

    public function createOrder(): OrderTransfer
    {
        $saveOrderTransfer = $this->haveOrder([], static::DEFAULT_OMS_PROCESS_NAME);

        return (new OrderTransfer())
            ->fromArray($saveOrderTransfer->toArray(), true);
    }
}
