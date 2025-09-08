<?php

if ( ! class_exists( 'FP_CLI' ) ) {
	return;
}

$fpcli_find_autoloader = __DIR__ . '/vendor/autoload.php';
if ( file_exists( $fpcli_find_autoloader ) ) {
	require_once $fpcli_find_autoloader;
}

FP_CLI::add_command( 'find', 'Find_Command' );
