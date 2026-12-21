<?php

namespace MediaWiki\Extension\SifterSearch\Tests\Unit;

use MediaWiki\Config\HashConfig;
use MediaWiki\Extension\SifterSearch\Pagefind;
use MediaWikiUnitTestCase;
use Wikimedia\TestingAccessWrapper;

/**
 * @covers \MediaWiki\Extension\SifterSearch\Pagefind
 */
class PagefindTest extends MediaWikiUnitTestCase {

	public function testConfiguredBinaryShortCircuitsPlatformDetection() {
		$config = new HashConfig( [ 'SifterSearchPagefindBinary' => '/opt/pagefind' ] );

		$this->assertSame( '/opt/pagefind', Pagefind::resolveBinaryPath( $config ) );
	}

	public static function provideBinaryNames() {
		return [
			'linux x86_64' => [ 'Linux', 'x86_64', 'pagefind-linux-x64' ],
			'linux aarch64' => [ 'Linux', 'aarch64', 'pagefind-linux-arm64' ],
			'macOS arm64' => [ 'Darwin', 'arm64', 'pagefind-darwin-arm64' ],
			'windows AMD64, upper case as Windows reports it' => [ 'Windows', 'AMD64', 'pagefind-windows-x64.exe' ],
			'an architecture we ship no binary for' => [ 'Linux', 'riscv64', null ],
			'an OS family we ship no binary for' => [ 'BSD', 'amd64', null ],
		];
	}

	/**
	 * @dataProvider provideBinaryNames
	 */
	public function testBinaryNameFor( string $osFamily, string $machine, ?string $expected ) {
		$pagefind = TestingAccessWrapper::newFromClass( Pagefind::class );

		$this->assertSame( $expected, $pagefind->binaryNameFor( $osFamily, $machine ) );
	}
}
