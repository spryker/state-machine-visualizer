<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\MerchantCommission\Communication\Specification\DecisionRuleSpecification;

use Spryker\Shared\Kernel\Transfer\TransferInterface;
use Spryker\Zed\RuleEngineExtension\Communication\Dependency\Specification\DecisionRuleSpecificationInterface;

class DecisionRuleAndSpecification implements DecisionRuleSpecificationInterface
{
    /**
     * @var \Spryker\Zed\RuleEngineExtension\Communication\Dependency\Specification\DecisionRuleSpecificationInterface
     */
    protected DecisionRuleSpecificationInterface $leftNode;

    /**
     * @var \Spryker\Zed\RuleEngineExtension\Communication\Dependency\Specification\DecisionRuleSpecificationInterface
     */
    protected DecisionRuleSpecificationInterface $rightNode;

    public function __construct(
        DecisionRuleSpecificationInterface $leftNode,
        DecisionRuleSpecificationInterface $rightNode
    ) {
        $this->leftNode = $leftNode;
        $this->rightNode = $rightNode;
    }

    public function isSatisfiedBy(TransferInterface $satisfyingTransfer): bool
    {
        return $this->leftNode->isSatisfiedBy($satisfyingTransfer) && $this->rightNode->isSatisfiedBy($satisfyingTransfer);
    }
}
