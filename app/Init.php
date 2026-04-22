<?php

namespace SmartOrderBump;

use SmartOrderBump\Traits\SingletonTrait;
use SmartOrderBump\Admin\AdminMenu;
use SmartOrderBump\Api\Api;
use SmartOrderBump\Frontend\Frontend;

if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * Class Init
 *
 * Initializes the Smart Order Bump plugin.
 */
class Init {

    use SingletonTrait;

    public function __construct() {
        Assets::instance();
        AdminMenu::instance();
        Api::instance();
        Frontend::instance();
    }

}
