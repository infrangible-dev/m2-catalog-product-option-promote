<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionPromote\Plugin\Catalog\Model\ResourceModel\Product\Option;

use Infrangible\CatalogProductOptionPromote\Helper\Data;
use Infrangible\Core\Helper\Stores;
use Magento\Catalog\Model\ResourceModel\Product\Option\Collection as Subject;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Loads options with the setting of the store view.
 */
class Collection
{
    /**
     * @param Data $helper
     * @param Stores $storeHelper
     */
    public function __construct(protected Data $helper, protected Stores $storeHelper)
    {
    }

    /**
     * Adds the setting before the options of a product are loaded.
     *
     * @param Subject $subject
     * @param int|string $productId
     * @param int|string $storeId
     *
     * @return void
     * @noinspection PhpUnusedParameterInspection
     */
    public function beforeGetProductOptions(Subject $subject, $productId, $storeId): void
    {
        $this->helper->addPromoteToResult($subject, $storeId);
    }

    /**
     * Adds the setting together with the titles and prices.
     *
     * @param Subject $subject
     * @param Subject $result
     * @param int|string $storeId
     *
     * @return Subject
     */
    public function afterGetOptions(Subject $subject, Subject $result, $storeId): Subject
    {
        $this->helper->addPromoteToResult($subject, $storeId);

        return $result;
    }

    /**
     * Adds the setting before the options are loaded for their values.
     *
     * @param Subject $subject
     * @param int|string|null $storeId
     *
     * @return void
     * @throws NoSuchEntityException
     */
    public function beforeAddValuesToResult(Subject $subject, $storeId = null): void
    {
        $this->helper->addPromoteToResult($subject, $storeId ?? $this->storeHelper->getStore()->getId());
    }
}
