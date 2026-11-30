<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Client\ConfigurableBundlePageSearch\ResultFormatter;

use Generated\Shared\Search\PageIndexMap;
use Generated\Shared\Transfer\ConfigurableBundleTemplatePageSearchTransfer;
use Generated\Shared\Transfer\ConfigurableBundleTemplateTransfer;

class ConfigurableBundleTemplatePageSearchResultFormatter implements ConfigurableBundleTemplatePageSearchResultFormatterInterface
{
    /**
     * @param array<array<string, mixed>> $documentSources
     *
     * @return array<\Generated\Shared\Transfer\ConfigurableBundleTemplatePageSearchTransfer>
     */
    public function formatConfigurableBundleTemplatePageSearchResult(array $documentSources): array
    {
        $configurableBundleTemplatePageSearchTransfers = [];

        foreach ($documentSources as $documentSource) {
            $configurableBundleTemplatePageSearchTransfers[] = $this->mapSearchResultDataToConfigurableBundleTemplatePageSearchTransfer(
                $documentSource[PageIndexMap::SEARCH_RESULT_DATA],
            );
        }

        return $configurableBundleTemplatePageSearchTransfers;
    }

    /**
     * @param array<string, mixed> $searchResultData
     */
    protected function mapSearchResultDataToConfigurableBundleTemplatePageSearchTransfer(array $searchResultData): ConfigurableBundleTemplatePageSearchTransfer
    {
        return (new ConfigurableBundleTemplatePageSearchTransfer())
            ->fromArray($searchResultData, true)
            ->setFkConfigurableBundleTemplate($searchResultData[ConfigurableBundleTemplateTransfer::ID_CONFIGURABLE_BUNDLE_TEMPLATE]);
    }
}
