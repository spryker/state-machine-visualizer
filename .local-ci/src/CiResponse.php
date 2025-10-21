<?php
// phpcs:ignoreFile

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace .local-ci\src;

class CiResponse
{
    protected array $errors = [];

    protected array $skippedModuleCommands = [];

    public function addError(string $moduleName, string $commandName, string $command): self
    {
        $this->errors[$moduleName][$commandName] = $command;

        return $this;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}
