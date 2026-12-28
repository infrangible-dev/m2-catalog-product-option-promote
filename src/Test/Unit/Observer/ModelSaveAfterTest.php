<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionPromote\Test\Unit\Observer;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionPromote\Model\Promotion;
use Infrangible\CatalogProductOptionPromote\Observer\ModelSaveAfter;
use Magento\Catalog\Model\Product\Option;
use Magento\Framework\Event\Observer;
use PHPUnit\Framework\TestCase;

/**
 * Tests which options are saved.
 */
class ModelSaveAfterTest extends TestCase
{
    /**
     * The setting is saved for the store view.
     *
     * @return void
     */
    public function testOption(): void
    {
        $option = $this->createStub(Option::class);
        $option->method('getId')->willReturn('5');
        $option->method('hasData')->willReturn(true);
        $option->method('getData')->willReturnMap([['store_id', null, '2'], ['promote', null, '1']]);

        $promotion = $this->createMock(Promotion::class);
        $promotion->expects($this->once())->method('save')->with(5, 2, true);

        $this->save($option, $promotion);
    }

    /**
     * Options without a store view belong to all of them.
     *
     * @return void
     */
    public function testOptionWithoutStore(): void
    {
        $option = $this->createStub(Option::class);
        $option->method('getId')->willReturn('5');
        $option->method('hasData')->willReturn(true);
        $option->method('getData')->willReturnMap([['store_id', null, null], ['promote', null, '0']]);

        $promotion = $this->createMock(Promotion::class);
        $promotion->expects($this->once())->method('save')->with(5, 0, false);

        $this->save($option, $promotion);
    }

    /**
     * The setting is kept if other code saves the option without it.
     *
     * @return void
     */
    public function testOptionWithoutSetting(): void
    {
        $option = $this->createStub(Option::class);
        $option->method('hasData')->willReturn(false);

        $promotion = $this->createMock(Promotion::class);
        $promotion->expects($this->never())->method('save');

        $this->save($option, $promotion);
    }

    /**
     * Calls the observer.
     *
     * @param Option $option
     * @param Promotion $promotion
     *
     * @return void
     */
    private function save(Option $option, Promotion $promotion): void
    {
        (new ModelSaveAfter($promotion, new Variables()))->execute(new Observer(['object' => $option]));
    }
}
