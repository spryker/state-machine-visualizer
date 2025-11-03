<?php

/**
 * This file is part of the Spryker Suite.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace Pyz\Glue\DocumentationGeneratorOpenApi;

use Spryker\Glue\DocumentationGeneratorOpenApi\DocumentationGeneratorOpenApiConfig as SprykerDocumentationGeneratorOpenApiConfig;

class DocumentationGeneratorOpenApiConfig extends SprykerDocumentationGeneratorOpenApiConfig
{
    /**
     * @project Only needed in Project, not in demoshop
     *
     * @api
     *
     * @return array<string>
     */
    public function getAnnotationSourceDirectories(): array
    {
        return array_merge(
            parent::getAnnotationSourceDirectories(),
            $this->getNonSplitCoreAnnotationSourceDirectoryPatterns(),
        );
    }

    /**
     * @project Only needed in Project, not in demoshop
     *
     * @return array<string>
     */
    protected function getNonSplitCoreAnnotationSourceDirectoryPatterns(): array
    {
        return [
            APPLICATION_SOURCE_DIR . '/*/*/src/*/Glue/%1$s/Controller/',
            APPLICATION_SOURCE_DIR . '/*/*/src/*/Glue/%1$s/Plugin/',
            APPLICATION_SOURCE_DIR . '/*/*/src/*/Glue/%1$s/Controller/StorefrontApi/',
            APPLICATION_SOURCE_DIR . '/*/*/src/*/Glue/%1$s/Controller/BackendApi/',
        ];
    }
}
