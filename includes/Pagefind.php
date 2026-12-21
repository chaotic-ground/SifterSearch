<?php

namespace MediaWiki\Extension\SifterSearch;

use MediaWiki\Config\Config;
use RuntimeException;

/**
 * Locates the Pagefind binary used to build the index.
 *
 * Like Scribunto's LuaStandalone engine, the binary platform is fixed at
 * deploy time, so we auto-detect the bundled binary for the running platform
 * and let an admin override the path for platforms we do not ship by default.
 */
class Pagefind {

	/**
	 * @param Config $config
	 * @return string Absolute path to the Pagefind binary.
	 * @throws RuntimeException when no binary can be resolved.
	 */
	public static function resolveBinaryPath( Config $config ): string {
		$override = $config->get( 'SifterSearchPagefindBinary' );
		if ( $override !== '' ) {
			return $override;
		}

		$name = self::platformBinaryName();
		if ( $name === null ) {
			throw new RuntimeException(
				'SifterSearch: no bundled Pagefind binary for this platform; '
				. 'set $wgSifterSearchPagefindBinary to a Pagefind binary path.'
			);
		}

		$path = __DIR__ . '/../bin/' . $name;
		if ( !is_file( $path ) ) {
			throw new RuntimeException(
				"SifterSearch: the bundled Pagefind binary '$name' was not found in bin/. "
				. 'Download the Pagefind binary for this platform into bin/, '
				. 'or set $wgSifterSearchPagefindBinary.'
			);
		}
		return $path;
	}

	/**
	 * @return string|null Expected binary filename for the running platform, or
	 *   null if we have no naming for it.
	 */
	private static function platformBinaryName(): ?string {
		return self::binaryNameFor( PHP_OS_FAMILY, php_uname( 'm' ) );
	}

	/**
	 * Kept apart from platformBinaryName() so the naming can be tested for
	 * platforms other than the one running the tests.
	 *
	 * @param string $osFamily A PHP_OS_FAMILY value.
	 * @param string $machine A php_uname( 'm' ) value.
	 * @return string|null Expected binary filename, or null if we have no naming for it.
	 */
	private static function binaryNameFor( string $osFamily, string $machine ): ?string {
		$arch = match ( strtolower( $machine ) ) {
			'x86_64', 'amd64' => 'x64',
			'aarch64', 'arm64' => 'arm64',
			default => null,
		};
		if ( $arch === null ) {
			return null;
		}

		return match ( $osFamily ) {
			'Linux' => "pagefind-linux-$arch",
			'Darwin' => "pagefind-darwin-$arch",
			'Windows' => "pagefind-windows-$arch.exe",
			default => null,
		};
	}
}
