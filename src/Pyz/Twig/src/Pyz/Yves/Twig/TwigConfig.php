<?php

/**
 * This file is part of the Spryker Suite.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace Pyz\Yves\Twig;

use Spryker\Yves\Twig\TwigConfig as SprykerTwigConfig;

class TwigConfig extends SprykerTwigConfig
{
    /**
     * @param array<string> $paths
     *
     * @return array<string>
     */
    protected function addProjectTemplatePaths(array $paths): array
    {
        $namespaces = $this->getProjectNamespaces();

        $themeName = $this->getThemeName();
        $themeNameDefault = $this->getThemeNameDefault();

        foreach ($namespaces as $namespace) {
            if ($themeName !== '' && $themeName !== $themeNameDefault) {
                $paths[] = rtrim(APPLICATION_SOURCE_DIR, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $namespace . '/%1$s/src/' . $namespace . '/Yves/%1$s' . APPLICATION_CODE_BUCKET . '/Theme/' . $themeName;
                $paths[] = rtrim(APPLICATION_SOURCE_DIR, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $namespace . '/%1$s/src/' . $namespace . '/Yves/%1$s/Theme/' . $themeName;
                $paths[] = rtrim(APPLICATION_SOURCE_DIR, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $namespace . '/%1$s/src/' . $namespace . '/Shared/%1$s' . APPLICATION_CODE_BUCKET . '/Theme/' . $themeName;
                $paths[] = rtrim(APPLICATION_SOURCE_DIR, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $namespace . '/%1$s/src/' . $namespace . '/Shared/%1$s/Theme/' . $themeName;
            }

            $paths[] = rtrim(APPLICATION_SOURCE_DIR, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $namespace . '/%1$s/src/' . $namespace . '/Yves/%1$s' . APPLICATION_CODE_BUCKET . '/Theme/' . $themeNameDefault;
            $paths[] = rtrim(APPLICATION_SOURCE_DIR, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $namespace . '/%1$s/src/' . $namespace . '/Yves/%1$s/Theme/' . $themeNameDefault;
            $paths[] = rtrim(APPLICATION_SOURCE_DIR, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $namespace . '/%1$s/src/' . $namespace . '/Shared/%1$s' . APPLICATION_CODE_BUCKET . '/Theme/' . $themeNameDefault;
            $paths[] = rtrim(APPLICATION_SOURCE_DIR, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $namespace . '/%1$s/src/' . $namespace . '/Shared/%1$s/Theme/' . $themeNameDefault;
        }

        return $paths;
    }

    /**
     * @project Only needed in Project, not in demoshop
     *
     * @param array<string> $paths
     *
     * @return array<string>
     */
    protected function addCoreTemplatePaths(array $paths): array
    {
        $namespaces = $this->getCoreNamespaces();

        $paths[] = APPLICATION_ROOT_DIR . '/src/Spryker/%1$s/src/Spryker/Yves/%1$s/Theme/' . $this->getThemeNameDefault();
        $paths[] = APPLICATION_ROOT_DIR . '/src/SprykerFeature/%1$s/src/SprykerFeature/Yves/%1$s/Theme/' . $this->getThemeNameDefault();
        $paths[] = APPLICATION_ROOT_DIR . '/src/SprykerShop/%1$s/src/SprykerShop/Yves/%1$s/Theme/' . $this->getThemeNameDefault();
        $paths[] = APPLICATION_ROOT_DIR . '/src/SprykerShop/%1$s/src/SprykerShop/Shared/%1$s/Theme/' . $this->getThemeNameDefault();
        $paths[] = APPLICATION_VENDOR_DIR . '/spryker-eco/%1$s/src/SprykerEco/Yves/%1$s/Theme/' . $this->getThemeNameDefault();

        foreach (array_diff($namespaces, ['SprykerFeature', 'SprykerShop']) as $namespace) {
            $paths[] = rtrim(APPLICATION_VENDOR_DIR, DIRECTORY_SEPARATOR) . '/*/*/src/' . $namespace . '/Yves/%s/Theme/' . $this->getThemeNameDefault();
            $paths[] = rtrim(APPLICATION_VENDOR_DIR, DIRECTORY_SEPARATOR) . '/*/*/src/' . $namespace . '/Shared/%s/Theme/' . $this->getThemeNameDefault();
        }

        return $paths;
    }
}
