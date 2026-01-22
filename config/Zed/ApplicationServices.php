<?php

/**
 * This configuration tells Symfony which services to make available through the Dependency Injection Container.
 * It automatically loads all services from project modules for Zed, Shared, Service, and Client applications.
 */

declare(strict_types = 1);

use Spryker\Service\Container\ProxyFactory;
use Spryker\Zed\ModuleFinder\Business\ModuleFinderFacade;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return static function (ContainerConfigurator $configurator): void {
    $services = $configurator->services()
        ->defaults()
        ->autowire()
        ->public()
        ->autoconfigure();

    $services->set(ProxyFactory::class)->public();

    /**
     * Configuration array to exclude specific modules or specific applications within modules from being loaded into the DIC.
     * If a module is fully excluded, it will not be loaded at all. If only specific applications within a module are to be excluded,
     * the module name is the key and the value is an array with application names as keys and exclusion patterns as values.
     */
    $excludedModuleConfiguration = [
        'DataImport' => true,
        'ProductPageSearch' => true,
        'ProductStorage' => true,
        'PriceProductStorage' => true,
        'UrlStorage' => true,
        'DocumentationGeneratorRestApi' => true,
        'DevelopmentCore' => true,
    ];

    /**
     * Find all on the project level defined modules, including code bucket ones as well. The ModuleFinder also takes care of
     * filtering out modules that are not relevant for the current environment.
     *
     * F.e. In a dev environment you want to include all modules (composer:require-dev is installed), while in a production
     * environment you don't have all modules available but code in your project that extends it for such cases the compilation
     * process would fail if those modules are not found.
     */
    $moduleFinder = new ModuleFinderFacade();

    $allowedApplications = ['Zed', 'Shared', 'Service', 'Client'];

    $projectModules = $moduleFinder->getProjectModules();

    foreach ($projectModules as $moduleTransfer) {
        /**
         * Skip excluded modules entirely when configured in the `$excludedModuleConfiguration`.
         */
        if (isset($excludedModuleConfiguration[$moduleTransfer->getName()]) && !is_array($excludedModuleConfiguration[$moduleTransfer->getName()])) {
            continue;
        }

        $organization = $moduleTransfer->getOrganization()->getName();

        foreach ($moduleTransfer->getApplications() as $applicationTransfer) {
            if (!in_array($applicationTransfer->getName(), $allowedApplications, true)) {
                continue;
            }

            $path = sprintf(
                '../src/%1$s/%2$s/src/%1$s/%3$s/',
                $organization,
                $moduleTransfer->getName(),
                $applicationTransfer->getName(),
            );

            $absolutePath = __DIR__ . '/' . $path;
            if (!is_dir($absolutePath)) {
                continue;
            }

            $namespace = sprintf('%s\\%s\\', $organization, $applicationTransfer->getName());
            $services->load($namespace, $path);
        }
    }
};
