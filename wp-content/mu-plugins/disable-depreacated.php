<?php
/**
 * Ultra-light MU plugin to suppress deprecated + notice errors.
 */

 if ( ! defined( 'ABSPATH' ) ) return;

 // Early PHP error reporting adjustment
 @error_reporting( E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED & ~E_NOTICE & ~E_USER_NOTICE );
 
 // Stop WordPress from triggering deprecated notices
 add_filter( 'deprecated_function_trigger_error', '__return_false' );
 add_filter( 'deprecated_constructor_trigger_error', '__return_false' );
 add_filter( 'deprecated_file_trigger_error', '__return_false' );
 add_filter( 'deprecated_argument_trigger_error', '__return_false' );
 add_filter( 'deprecated_hook_trigger_error', '__return_false' );