<?php
/**
 * Pest.php configuration file.
 *
 * @package VmfaFolderExporter\Tests
 */

declare(strict_types=1);

use Brain\Monkey;

/*
|--------------------------------------------------------------------------
| Uses: Brain Monkey for all tests
|--------------------------------------------------------------------------
*/
uses()
	->beforeEach( function () {
		Monkey\setUp();
	} )
	->afterEach( function () {
		// Count Mockery/Brain Monkey expectations as assertions so tests are not flagged as risky.
		$container = \Mockery::getContainer();
		if ( null !== $container ) {
			$this->addToAssertionCount( $container->mockery_getExpectationCount() );
		}
		Monkey\tearDown();
	} )
	->in( 'unit' );
