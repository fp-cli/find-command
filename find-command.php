<?php

if ( ! class_exists( 'FIN_CLI' ) ) {
	return;
}

$fincli_find_autoloader = __DIR__ . '/vendor/autoload.php';
if ( file_exists( $fincli_find_autoloader ) ) {
	require_once $fincli_find_autoloader;
}

FIN_CLI::add_command( 'find', 'Find_Command' );
