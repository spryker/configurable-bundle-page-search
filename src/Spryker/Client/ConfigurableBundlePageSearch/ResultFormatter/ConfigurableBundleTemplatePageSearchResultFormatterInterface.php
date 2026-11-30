<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Client\ConfigurableBundlePageSearch\ResultFormatter;

interface ConfigurableBundleTemplatePageSearchResultFormatterInterface
{
    /**
     * @param array<array<string, mixed>> $documentSources
     *
     * @return array<\Generated\Shared\Transfer\ConfigurableBundleTemplatePageSearchTransfer>
     */
    public function formatConfigurableBundleTemplatePageSearchResult(array $documentSources): array;
}
