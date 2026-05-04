<?php
/**
 * When using LocalWP put this file in "Local Sites" folder and in your site wp-config paste this at the top:
 * require_once  __DIR__ . "/../../../wp-dev-config.php";
 */

// Enable WP_DEBUG mode
define( 'WP_DEBUG', true );

// Enable Debug logging to the /wp-content/debug.log file
define( 'WP_DEBUG_LOG', true );

// Disable display of errors and warnings
define( 'WP_DEBUG_DISPLAY', false );
@ini_set( 'display_errors', 0 );

// Use dev versions of core JS and CSS files
define( 'SCRIPT_DEBUG', true );

// Disable posts revisions
define( 'WP_POST_REVISION', false );

// Helper - log information for debugging purposes 
function l( $data ) {
    if ( true === WP_DEBUG ) {
      $log = "\n";
      $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 1);

      $log .= "---INFO---\n";
      $log .= "> File: " . $trace[0]['file'] . "\n> Line: " . $trace[0]['line'] . "\n";
      $log .= "---BEGIN---\n\n";


        if ( is_null( $data ) ) {
          $log .= 'NULL';
        } elseif ( is_array( $data ) || is_object( $data ) ) {
            $log .= print_r( $data, true );
        } else {
            $log .= $data;
        }

        $log .= "\n\n---END---\n";

        error_log( $log );
    }
}
