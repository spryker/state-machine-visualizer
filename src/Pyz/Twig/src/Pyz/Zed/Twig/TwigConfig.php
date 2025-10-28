<?php

/**
 * This file is part of the Spryker Suite.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace Pyz\Zed\Twig;

use Spryker\Zed\Twig\TwigConfig as SprykerTwigConfig;

class TwigConfig extends SprykerTwigConfig
{
    /**
     * @project Only needed in Project, not in demoshop
     *
     * @param array<string> $paths
     *
     * @return array<string>
     */
    protected function addCoreTemplatePaths(array $paths): array
    {
        $paths[] = $this->getBundlesDirectory() . '/%2$s/src/Spryker/Zed/%1$s/Presentation/';
        $paths[] = APPLICATION_SOURCE_DIR . '/SprykerFeature/%2$s/src/SprykerFeature/Zed/%1$s/Presentation/';
        $namespaces = $this->getCoreNamespaces();

        foreach (array_diff($namespaces, ['SprykerFeature', 'SprykerShop']) as $namespace) {
            $paths[] = rtrim(APPLICATION_VENDOR_DIR, '/') . '/*/*/src/' . $namespace . '/Zed/%s/Presentation/';
        }

        return $paths;
    }

    /**
     * @project Only needed in Project, not in demoshop
     *
     * @return array<string>
     */
    public function getZedDirectoryPathPatterns(): array
    {
        $directories = array_merge(
            glob('src/Pyz/*/src/Pyz/Zed/*/Presentation', GLOB_NOSORT | GLOB_ONLYDIR) ?: [],
            glob('src/Spryker/*/src/Spryker/Zed/*/Presentation', GLOB_NOSORT | GLOB_ONLYDIR) ?: [],
            glob('src/SprykerFeature/*/src/SprykerFeature/Zed/*/Presentation', GLOB_NOSORT | GLOB_ONLYDIR) ?: [],
            glob('src/SprykerShop/*/src/SprykerShop/Zed/*/Presentation', GLOB_NOSORT | GLOB_ONLYDIR) ?: [],
        );

        $directories = array_merge(
            $directories,
            parent::getZedDirectoryPathPatterns(),
        );

        sort($directories);

        return $directories;
    }

    /**
     * @project Only needed in Project, not in demoshop
     *
     * @return array<string>
     */
    public function getYvesDirectoryPathPatterns(): array
    {
        return array_merge(
            $this->getPyzYvesDirectoryPathPatterns(),
            parent::getYvesDirectoryPathPatterns(),
        );
    }

    /**
     * @project Only needed in Project, not in demoshop
     *
     * @return array<string>
     */
    protected function getPyzYvesDirectoryPathPatterns(): array
    {
        $themeNameDefault = $this->getSharedConfig()->getYvesThemeNameDefault();

        return glob(APPLICATION_SOURCE_DIR . '/Pyz/*/src/Pyz/Yves/*/Theme/' . $themeNameDefault, GLOB_NOSORT | GLOB_ONLYDIR) ?: [];
    }
}
