<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionPromote\Test\Unit\Helper;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionPromote\Helper\Data;
use Magento\Catalog\Model\Product\Option;
use Magento\Catalog\Model\Product\Option\Value;
use Magento\Framework\Event\ManagerInterface;
use Magento\Quote\Model\Quote\Item;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests which options and values are offered for an item.
 */
class DataTest extends TestCase
{
    /**
     * Promoted options are offered, unless an observer changes this.
     *
     * @dataProvider getOptions
     *
     * @param string|null $promote
     * @param bool|null $observerResult
     * @param bool $expectedResult
     *
     * @return void
     */
    #[DataProvider('getOptions')]
    public function testOption(?string $promote, ?bool $observerResult, bool $expectedResult): void
    {
        $option = $this->createStub(Option::class);
        $option->method('getData')->willReturn($promote);

        $this->assertSame(
            $expectedResult,
            $this->getHelper('catalog_product_option_promote_item_option_available', $observerResult)
                ->isItemOptionAvailable($this->createStub(Item::class), $option)
        );
    }

    /**
     * Returns options with the result of an observer and the expected one.
     *
     * @return array<string, array{string|null, bool|null, bool}>
     */
    public static function getOptions(): array
    {
        return [
            'promoted'     => ['1', null, true],
            'not promoted' => ['0', null, false],
            'no setting'   => [null, null, false],
            'blocked'      => ['1', false, false],
            'added'        => ['0', true, true]
        ];
    }

    /**
     * Values are offered, unless an observer blocks them.
     *
     * @return void
     */
    public function testValue(): void
    {
        $eventName = 'catalog_product_option_promote_item_option_value_available';
        $item = $this->createStub(Item::class);
        $value = $this->createStub(Value::class);

        $this->assertTrue($this->getHelper($eventName, null)->isItemOptionValueAvailable($item, $value));
        $this->assertFalse($this->getHelper($eventName, false)->isItemOptionValueAvailable($item, $value));
    }

    /**
     * Creates the helper with an observer for an event.
     *
     * @param string $expectedEventName
     * @param bool|null $observerResult
     *
     * @return Data
     */
    private function getHelper(string $expectedEventName, ?bool $observerResult): Data
    {
        $eventManager = $this->createStub(ManagerInterface::class);
        $eventManager->method('dispatch')->willReturnCallback(
            static function (string $eventName, array $data) use ($expectedEventName, $observerResult): void {
                if ($eventName === $expectedEventName && $observerResult !== null) {
                    $data['result']->setData('is_available', $observerResult);
                }
            }
        );

        return new Data($eventManager, new Variables());
    }
}
