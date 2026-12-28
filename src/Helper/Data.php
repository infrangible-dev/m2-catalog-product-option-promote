<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionPromote\Helper;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionPromote\Model\Promotion;
use Magento\Catalog\Api\Data\ProductCustomOptionValuesInterface;
use Magento\Catalog\Model\Product\Option;
use Magento\Catalog\Model\ResourceModel\Product\Option\Collection;
use Magento\Framework\DataObject;
use Magento\Framework\Event\ManagerInterface;
use Magento\Quote\Model\Quote\Item\AbstractItem;
use Magento\Store\Model\Store;

/**
 * Loads which options are promoted, and checks which of them fit to an item of the cart.
 */
class Data
{
    /**
     * @param ManagerInterface $eventManager
     * @param Variables $variables
     */
    public function __construct(protected ManagerInterface $eventManager, protected Variables $variables)
    {
    }

    /**
     * Adds the setting for the store view to a collection of options.
     *
     * @param Collection $collection
     * @param int|string $storeId
     *
     * @return void
     */
    public function addPromoteToResult(Collection $collection, int|string $storeId): void
    {
        if ($collection->isLoaded() || $collection->hasFlag(Promotion::FIELD_NAME)) {
            return;
        }

        $select = $collection->getSelect();
        $tables = ['default' => Store::DEFAULT_STORE_ID, 'store' => $this->variables->intValue($storeId)];

        foreach ($tables as $prefix => $tableStoreId) {
            $alias = $prefix . '_option_promote';

            $select->joinLeft(
                [$alias => $collection->getTable(Promotion::TABLE_NAME)],
                sprintf(
                    '%s.option_id = main_table.option_id AND %s.store_id = %d',
                    $alias,
                    $alias,
                    $tableStoreId
                ),
                [$prefix . '_promote' => Promotion::FIELD_NAME]
            );
        }

        $select->columns([
            Promotion::FIELD_NAME => $collection->getConnection()->getIfNullSql(
                'store_option_promote.' . Promotion::FIELD_NAME,
                'default_option_promote.' . Promotion::FIELD_NAME
            )
        ]);

        $collection->setFlag(Promotion::FIELD_NAME, true);
    }

    /**
     * Checks if an option is offered for an item. Observers can change the result.
     *
     * @param AbstractItem $item
     * @param Option $productOption
     *
     * @return bool
     */
    public function isItemOptionAvailable(AbstractItem $item, Option $productOption): bool
    {
        return $this->isAvailable(
            'catalog_product_option_promote_item_option_available',
            ['item' => $item, 'product_option' => $productOption],
            (bool)$productOption->getData(Promotion::FIELD_NAME)
        );
    }

    /**
     * Checks if a value of an option is offered for an item. Observers can change the result.
     *
     * @param AbstractItem $item
     * @param ProductCustomOptionValuesInterface $productOptionValue
     *
     * @return bool
     */
    public function isItemOptionValueAvailable(
        AbstractItem $item,
        ProductCustomOptionValuesInterface $productOptionValue
    ): bool {
        return $this->isAvailable(
            'catalog_product_option_promote_item_option_value_available',
            ['item' => $item, 'product_option_value' => $productOptionValue],
            true
        );
    }

    /**
     * Asks the observers of an event.
     *
     * @param string $eventName
     * @param array $eventData
     * @param bool $isAvailable
     *
     * @phpstan-param array<string, object> $eventData
     *
     * @return bool
     */
    private function isAvailable(string $eventName, array $eventData, bool $isAvailable): bool
    {
        $result = new DataObject(['is_available' => $isAvailable]);

        $this->eventManager->dispatch($eventName, $eventData + ['result' => $result]);

        return (bool)$result->getData('is_available');
    }
}
