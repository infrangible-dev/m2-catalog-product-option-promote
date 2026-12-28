<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionPromote\Model;

use Infrangible\Core\Helper\Database;
use Magento\Store\Model\Store;

/**
 * Stores which options are promoted.
 */
class Promotion
{
    /** @var string */
    public const FIELD_NAME = 'promote';

    /** @var string */
    public const TABLE_NAME = 'catalog_product_option_promote';

    /**
     * @param Database $databaseHelper
     */
    public function __construct(protected Database $databaseHelper)
    {
    }

    /**
     * Saves if an option is promoted.
     *
     * Store views only keep a setting that differs from the default one, so that they follow its later changes.
     *
     * @param int $optionId
     * @param int $storeId
     * @param bool $isPromoted
     *
     * @return void
     */
    public function save(int $optionId, int $storeId, bool $isPromoted): void
    {
        $connection = $this->databaseHelper->getDefaultConnection();
        $tableName = $this->databaseHelper->getTableName(self::TABLE_NAME);

        $connection->delete($tableName, ['option_id = ?' => $optionId, 'store_id = ?' => $storeId]);

        if ($isPromoted !== ($storeId !== Store::DEFAULT_STORE_ID && $this->isPromotedByDefault($optionId))) {
            $connection->insert(
                $tableName,
                ['option_id' => $optionId, 'store_id' => $storeId, self::FIELD_NAME => (int)$isPromoted]
            );
        }
    }

    /**
     * Copies the settings of all store views to the copy of the option in a duplicated product.
     *
     * @param int $optionId
     * @param int $newOptionId
     *
     * @return void
     */
    public function duplicate(int $optionId, int $newOptionId): void
    {
        $tableName = $this->databaseHelper->getTableName(self::TABLE_NAME);

        $select = $this->databaseHelper->select($tableName, ['store_id', self::FIELD_NAME]);
        $select->where('option_id = ?', $optionId);

        foreach ($this->databaseHelper->fetchAll($select) as $row) {
            $this->databaseHelper->getDefaultConnection()->insert($tableName, ['option_id' => $newOptionId] + $row);
        }
    }

    /**
     * Checks the setting for all store views.
     *
     * @param int $optionId
     *
     * @return bool
     */
    private function isPromotedByDefault(int $optionId): bool
    {
        $select = $this->databaseHelper->select(
            $this->databaseHelper->getTableName(self::TABLE_NAME),
            [self::FIELD_NAME]
        );
        $select->where('option_id = ?', $optionId);
        $select->where('store_id = ?', Store::DEFAULT_STORE_ID);

        return (bool)$this->databaseHelper->fetchOne($select);
    }
}
