<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionPromote\Block\Product\View\Options\Type;

use Infrangible\CatalogProductOptionPromote\Block\Product\View\Options\ItemOptionInterface;
use Infrangible\CatalogProductOptionPromote\Block\Product\View\Options\Type\Select\Checkable;
use Infrangible\CatalogProductOptionPromote\Block\Product\View\Options\Type\Select\CheckableFactory;
use Infrangible\CatalogProductOptionPromote\Block\Product\View\Options\Type\Select\Multiple;
use Infrangible\CatalogProductOptionPromote\Block\Product\View\Options\Type\Select\MultipleFactory;
use Infrangible\CatalogProductOptionPromote\Helper\Data as PromoteHelper;
use Infrangible\CatalogProductOptionPromote\Traits\ItemOption;
use Magento\Catalog\Api\Data\ProductCustomOptionInterface;
use Magento\Catalog\Api\Data\ProductCustomOptionValuesInterface;
use Magento\Catalog\Block\Product\View\Options\Type\Select as SelectOption;
use Magento\Catalog\Helper\Data as CatalogHelper;
use Magento\Framework\Pricing\Helper\Data as PricingHelper;
use Magento\Framework\View\Element\Template\Context;

/**
 * Shows an option with values in the cart.
 */
class Select extends SelectOption implements ItemOptionInterface
{
    use ItemOption;

    /**
     * @param Context $context
     * @param PricingHelper $pricingHelper
     * @param CatalogHelper $catalogData
     * @param CheckableFactory $checkableFactory
     * @param MultipleFactory $multipleFactory
     * @param PromoteHelper $helper
     * @param array $data
     *
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(
        Context $context,
        PricingHelper $pricingHelper,
        CatalogHelper $catalogData,
        protected CheckableFactory $checkableFactory,
        protected MultipleFactory $multipleFactory,
        protected PromoteHelper $helper,
        array $data = []
    ) {
        parent::__construct($context, $pricingHelper, $catalogData, $data);
    }

    /**
     * Returns the values that fit to the item, or nothing if there are none.
     *
     * @return string
     */
    public function getValuesHtml(): string
    {
        $values = array_filter(
            $this->getOption()->getValues() ?? [],
            fn(ProductCustomOptionValuesInterface $value): bool =>
                $this->helper->isItemOptionValueAvailable($this->getItem(), $value)
        );

        if (! $values) {
            return '';
        }

        $block = $this->createValuesBlock();

        $option = clone $this->getOption();
        $option->setValues($values);

        $block->setItem($this->getItem());
        $block->setProduct($this->getProduct());
        $block->setOption($option);

        return $block->toHtml();
    }

    /**
     * Checks if the values are radio buttons or checkboxes.
     *
     * @return bool
     */
    public function isCheckable(): bool
    {
        return in_array(
            $this->getOption()->getType(),
            [
                ProductCustomOptionInterface::OPTION_TYPE_RADIO,
                ProductCustomOptionInterface::OPTION_TYPE_CHECKBOX
            ],
            true
        );
    }

    /**
     * Creates the block for the values.
     *
     * @return Checkable|Multiple
     */
    private function createValuesBlock(): Checkable|Multiple
    {
        return $this->isCheckable() ? $this->checkableFactory->create() : $this->multipleFactory->create();
    }
}
