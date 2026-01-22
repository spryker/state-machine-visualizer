<?php

/**
 * This configuration tells Symfony which services to make available through the Dependency Injection Container.
 * It automatically loads all services from project modules for Yves, Shared, and Client applications.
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

    $moduleFinder = new ModuleFinderFacade();

    $allowedApplications = ['Yves', 'Shared', 'Client'];

    $projectModules = $moduleFinder->getProjectModules();

    foreach ($projectModules as $moduleTransfer) {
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
