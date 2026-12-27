<?php

/**
 * Plugin Name: Dynamic Field for Elementor Forms - Populate Anything
 * Description: Pull data from URL Query Parameter, posts, users, terms, Database, CSV, or custom sources and display them directly inside your forms.
 * Version: 2.0.5
 * Requires Plugins: elementor
 * Author: add-ons.org
 * Author URI: https://add-ons.org/
 * Elementor tested up to: 4.4
 * Elementor Pro tested up to: 4.4
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */
if (! defined('ABSPATH')) exit; // Exit if accessed directly
define('YEEKIT_EL_DY_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('YEEKIT_EL_DY_PLUGIN_URL', plugin_dir_url(__FILE__));
define('YEEKIT_EL_DY_VERSION', '2.0.5');
class Yeekit_EL_DY_Init
{
    function __construct()
    {
        include YEEKIT_EL_DY_PLUGIN_PATH . "frontend/index.php";
        include YEEKIT_EL_DY_PLUGIN_PATH . "backend/index.php";
        add_action("elementor/controls/register", array($this, 'register_controls'));
        include YEEKIT_EL_DY_PLUGIN_PATH . "yeekit/document.php";
    }
    public function register_controls($controls_manager)
    {
        include YEEKIT_EL_DY_PLUGIN_PATH . 'backend/select.php';
        $controls_manager->register(new \Yeekit_EL_Dynamic_Control_Select());
    }
}
new Yeekit_EL_DY_Init;
