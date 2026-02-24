<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace SprykerTest\Zed\AiFoundation;

use Codeception\Actor;

/**
 * Inherited Methods
 *
 * @method void wantTo($text)
 * @method void wantToTest($text)
 * @method void execute($callable)
 * @method void expectTo($prediction)
 * @method void expect($prediction)
 * @method void amGoingTo($argumentation)
 * @method void am($role)
 * @method void lookForwardTo($achieveValue)
 * @method void comment($description)
 * @method void pause($vars = [])
 * @method \Spryker\Zed\AiFoundation\Business\AiFoundationBusinessFactory getFactory()
 *
 * @SuppressWarnings(PHPMD)
 */
class AiFoundationBusinessTester extends Actor
{
    use _generated\AiFoundationBusinessTesterActions;

    /**
     * Creates a test state machine process and state for AI Workflow testing.
     *
     * @return int The ID of the created state machine item state
     */
    public function haveAiWorkflowStateMachineState(): int
    {
        $stateMachineProcessEntity = $this->haveStateMachineProcess([
            'stateMachineName' => 'AiWorkflow',
            'processName' => sprintf('TestProcess_%s', uniqid()),
        ]);

        $stateMachineItemStateTransfer = $this->haveStateMachineItemState([
            'name' => sprintf('test_state_%s', uniqid()),
            'fkStateMachineProcess' => $stateMachineProcessEntity->getIdStateMachineProcess(),
        ]);

        return (int)$stateMachineItemStateTransfer->getIdStateMachineItemState();
    }
}
