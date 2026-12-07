<?php

// SPDX-FileCopyrightText: 2018 Icinga GmbH <https://icinga.com>
// SPDX-License-Identifier: GPL-3.0-or-later

use Icinga\Authentication\Auth;
use Icinga\Module\Nagvis\MapOptionsGuard;

set_include_path(dirname(__FILE__) . PATH_SEPARATOR . get_include_path());

// NagVis permissions cannot tell map options apart from map objects, so only admins may change them
if (! Auth::getInstance()->hasPermission('nagvis/admin')) {
    if (MapOptionsGuard::isMapOptionsChange($_GET, $_POST, $_REQUEST)) {
        $message = 'You are not permitted to change the map options. Please contact your administrator.';
        if (class_exists('NagVisException')) {
            throw new NagVisException($message, 'Error');
        }

        http_response_code(403);
        exit($message);
    }

    ob_start(array(MapOptionsGuard::class, 'hideMenuEntry'));
}
