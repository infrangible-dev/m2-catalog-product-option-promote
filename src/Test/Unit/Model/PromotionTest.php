<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionPromote\Test\Unit\Model;

use Infrangible\CatalogProductOptionPromote\Model\Promotion;
use Infrangible\Core\Helper\Database;
use Magento\Framework\DB\Adapter\AdapterInterface;
use Magento\Framework\DB\Select;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\MockObject\Stub;
use PHPUnit\Framework\TestCase;

/**
 * Tests which settings are stored.
 */
class PromotionTest extends TestCase
{
    /**
     * Only settings that differ from the default one are stored.
     *
     * @dataProvider getSettings
     *
     * @param int $storeId
     * @param bool $isPromoted
     * @param string|null $default
     * @param int|null $expectedValue
     *
     * @return void
     */
    #[DataProvider('getSettings')]
    public function testSave(int $storeId, bool $isPromoted, ?string $default, ?int $expectedValue): void
    {
        $connection = $this->createMock(AdapterInterface::class);
        $connection->expects($this->once())->method('delete')->with(
            'prefix_catalog_product_option_promote',
            ['option_id = ?' => 5, 'store_id = ?' => $storeId]
        );
        $connection->expects($expectedValue === null ? $this->never() : $this->once())->method('insert')->with(
            'prefix_catalog_product_option_promote',
            ['option_id' => 5, 'store_id' => $storeId, 'promote' => $expectedValue]
        );

        $databaseHelper = $this->createDatabaseHelper($connection);
        $databaseHelper->method('fetchOne')->willReturn($default);

        (new Promotion($databaseHelper))->save(5, $storeId, $isPromoted);
    }

    /**
     * Returns settings with the stored value.
     *
     * @return array<string, array{int, bool, string|null, int|null}>
     */
    public static function getSettings(): array
    {
        return [
            'promoted'                  => [0, true, null, 1],
            'not promoted'              => [0, false, '1', null],
            'store view like default'   => [2, true, '1', null],
            'store view not promoted'   => [2, false, '1', 0],
            'store view only'           => [2, true, null, 1],
            'store view without either' => [2, false, null, null]
        ];
    }

    /**
     * The settings of all store views are copied.
     *
     * @return void
     */
    public function testDuplicate(): void
    {
        $rows = [];

        $connection = $this->createStub(AdapterInterface::class);
        $connection->method('insert')->willReturnCallback(
            static function (string $tableName, array $row) use (&$rows): int {
                $rows[] = [$tableName => $row];

                return 1;
            }
        );

        $databaseHelper = $this->createDatabaseHelper($connection);
        $databaseHelper->method('fetchAll')->willReturn([
            ['store_id' => '0', 'promote' => '1'],
            ['store_id' => '2', 'promote' => '0']
        ]);

        (new Promotion($databaseHelper))->duplicate(5, 9);

        $this->assertSame(
            [
                ['prefix_catalog_product_option_promote' => ['option_id' => 9, 'store_id' => '0', 'promote' => '1']],
                ['prefix_catalog_product_option_promote' => ['option_id' => 9, 'store_id' => '2', 'promote' => '0']]
            ],
            $rows
        );
    }

    /**
     * Creates the database helper.
     *
     * @param AdapterInterface $connection
     *
     * @return Database&Stub
     */
    private function createDatabaseHelper(AdapterInterface $connection): Database
    {
        $databaseHelper = $this->createStub(Database::class);
        $databaseHelper->method('getDefaultConnection')->willReturn($connection);
        $databaseHelper->method('getTableName')->willReturnCallback(
            static fn(string $tableName): string => 'prefix_' . $tableName
        );
        $databaseHelper->method('select')->willReturn($this->createStub(Select::class));

        return $databaseHelper;
    }
}
