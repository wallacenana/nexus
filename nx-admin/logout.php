<?php

if (!defined('NEXUS_ROOT')) {
    define('NEXUS_ROOT', dirname(__DIR__));
}

if (!defined('NEXUS_BOOTSTRAP_ONLY')) {
    define('NEXUS_BOOTSTRAP_ONLY', true);
}

require_once NEXUS_ROOT . '/index.php';

use Nexus\Core\Auth;

Auth::logout();
redirect_to('/dash/login');
