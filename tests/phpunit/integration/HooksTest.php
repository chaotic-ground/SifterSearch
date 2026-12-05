<?php

namespace MediaWiki\Extension\SifterSearch\Tests\Integration;

use MediaWiki\Config\HashConfig;
use MediaWiki\Content\WikitextContent;
use MediaWiki\Extension\SifterSearch\Hooks;
use MediaWiki\JobQueue\JobQueueGroup;
use MediaWiki\Parser\ParserOutput;
use MediaWiki\Title\Title;
use MediaWikiIntegrationTestCase;

/**
 * @covers \MediaWiki\Extension\SifterSearch\Hooks::onContentAlterParserOutput
 */
class HooksTest extends MediaWikiIntegrationTestCase {

	private function alter( string $page ): array {
		$hooks = new Hooks(
			$this->createMock( JobQueueGroup::class ),
			new HashConfig( [ 'SifterSearchResultsPage' => 'Search results' ] )
		);
		$parserOutput = new ParserOutput();
		$parserOutput->addCategory( 'Noindexed_pages' );
		$hooks->onContentAlterParserOutput(
			new WikitextContent( '__NOINDEX__' ),
			Title::newFromText( $page ),
			$parserOutput
		);
		return $parserOutput->getCategoryNames();
	}

	public function testTheResultsPageKeepsNoCategories() {
		$this->assertSame( [], $this->alter( 'Search results' ) );
	}

	public function testOtherPagesKeepTheirCategories() {
		$this->assertSame( [ 'Noindexed_pages' ], $this->alter( 'Main Page' ) );
	}
}
