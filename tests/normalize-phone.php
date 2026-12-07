<?php
/**
 * Standalone test for Client::normalize_phone().
 *
 * Run with: php tests/normalize-phone.php
 *
 * @package Lulgusta_Order_Status_Messages
 */

define( 'ABSPATH', __DIR__ . '/' );

require __DIR__ . '/../includes/class-kirimwa-client.php';

use KirimwaWC\Client;

$cases = array(
	'0812-3456-7890'      => '6281234567890',
	'+62 812 3456 7890'   => '6281234567890',
	'81234567890'         => '6281234567890',
	'006281234567890'     => '6281234567890',
	'6281234567890'       => '6281234567890',
	'(0812) 3456 7890'    => '6281234567890',
	'  0812.3456.7890  '  => '6281234567890',
	''                    => '',
	'abc'                 => '',
);

$failures = 0;

foreach ( $cases as $input => $expected ) {
	$got = Client::normalize_phone( $input );
	if ( $got !== $expected ) {
		fwrite( STDERR, sprintf( "FAIL: %s => %s (expected %s)\n", var_export( $input, true ), var_export( $got, true ), var_export( $expected, true ) ) );
		++$failures;
	}
}

if ( $failures > 0 ) {
	fwrite( STDERR, sprintf( "%d failure(s)\n", $failures ) );
	exit( 1 );
}

echo "OK: all normalize_phone cases passed\n";
exit( 0 );
