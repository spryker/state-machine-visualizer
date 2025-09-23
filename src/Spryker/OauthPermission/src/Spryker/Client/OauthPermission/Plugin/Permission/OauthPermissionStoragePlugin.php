<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Client\OauthPermission\Plugin\Permission;

use Generated\Shared\Transfer\PermissionCollectionTransfer;
use Spryker\Client\Kernel\AbstractPlugin;
use Spryker\Client\PermissionExtension\Dependency\Plugin\PermissionStoragePluginInterface;

/**
 * @deprecated Use {@link \Spryker\Client\OauthPermission\Plugin\Permission\StoredOauthPermissionStoragePlugin} instead to get permissions from storage.
 *
 * @method \Spryker\Client\OauthPermission\OauthPermissionClientInterface getClient()
 */
class OauthPermissionStoragePlugin extends AbstractPlugin implements PermissionStoragePluginInterface
{
    /**
     * {@inheritDoc}
     *  - Reads permission collection from the authorization header.
     *
     * @api
     *
     * @return \Generated\Shared\Transfer\PermissionCollectionTransfer
     */
    public function getPermissionCollection(): PermissionCollectionTransfer
    {
        return $this->getClient()->getPermissionCollectionFromAuthorizationHeader();
    }
}
