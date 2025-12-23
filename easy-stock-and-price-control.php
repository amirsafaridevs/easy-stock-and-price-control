<?php

/**
 * Plugin Name: Easy Stock and Price Control
 * Description: Easy Stock and Price Control is a lightweight WordPress plugin that allows administrators to quickly manage product stock levels and prices from a single, clean interface - without unnecessary complexity.
 * Version: 1.0.0
 * Author: Amir Safari
 * Author URI: https://amir-safari.com
 * Text Domain: easy-stock-and-price-control
 * Domain Path: /languages
 */


if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/vendor/autoload.php';

\EasyStockAndPriceControl\App\App::get();