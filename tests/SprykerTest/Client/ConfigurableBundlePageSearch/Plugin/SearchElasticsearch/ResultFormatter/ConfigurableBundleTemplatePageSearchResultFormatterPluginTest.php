<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace SprykerTest\Client\ConfigurableBundlePageSearch\Plugin\SearchElasticsearch\ResultFormatter;

use Codeception\Test\Unit;
use Elastica\Query;
use Elastica\Response;
use Elastica\Result;
use Elastica\ResultSet;
use Generated\Shared\Search\PageIndexMap;
use Generated\Shared\Transfer\ConfigurableBundleTemplatePageSearchTransfer;
use Generated\Shared\Transfer\ConfigurableBundleTemplateTransfer;
use Spryker\Client\ConfigurableBundlePageSearch\Plugin\SearchElasticsearch\ResultFormatter\ConfigurableBundleTemplatePageSearchResultFormatterPlugin;
use SprykerTest\Client\ConfigurableBundlePageSearch\ConfigurableBundlePageSearchClientTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Client
 * @group ConfigurableBundlePageSearch
 * @group Plugin
 * @group SearchElasticsearch
 * @group ResultFormatter
 * @group ConfigurableBundleTemplatePageSearchResultFormatterPluginTest
 * Add your own group annotations below this line
 */
class ConfigurableBundleTemplatePageSearchResultFormatterPluginTest extends Unit
{
    protected const int ID_CONFIGURABLE_BUNDLE_TEMPLATE = 1001;

    protected const string TEMPLATE_NAME = 'Test configurable bundle template';

    protected ConfigurableBundlePageSearchClientTester $tester;

    public function testFormatResultMapsDocumentsToTransfersWithConfigurableBundleTemplateId(): void
    {
        // Arrange
        $resultSet = $this->createResultSet([[
            ConfigurableBundleTemplateTransfer::ID_CONFIGURABLE_BUNDLE_TEMPLATE => static::ID_CONFIGURABLE_BUNDLE_TEMPLATE,
            ConfigurableBundleTemplatePageSearchTransfer::NAME => static::TEMPLATE_NAME,
        ]]);

        // Act
        $configurableBundleTemplatePageSearchTransfers = (new ConfigurableBundleTemplatePageSearchResultFormatterPlugin())->formatResult($resultSet);

        // Assert
        $this->assertCount(1, $configurableBundleTemplatePageSearchTransfers);
        $this->assertSame(static::ID_CONFIGURABLE_BUNDLE_TEMPLATE, $configurableBundleTemplatePageSearchTransfers[0]->getFkConfigurableBundleTemplate());
        $this->assertSame(static::TEMPLATE_NAME, $configurableBundleTemplatePageSearchTransfers[0]->getName());
    }

    /**
     * @param array<array<string, mixed>> $searchResultData
     */
    protected function createResultSet(array $searchResultData): ResultSet
    {
        $results = array_map(
            fn (array $data): Result => new Result(['_source' => [PageIndexMap::SEARCH_RESULT_DATA => $data]]),
            $searchResultData,
        );

        return new ResultSet(new Response([]), new Query(), $results);
    }
}
