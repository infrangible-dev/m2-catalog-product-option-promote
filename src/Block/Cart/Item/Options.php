<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionPromote\Block\Cart\Item;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionPromote\Block\Product\View\Options\ItemOptionInterface;
use Infrangible\CatalogProductOptionPromote\Helper\Data;
use LogicException;
use Magento\Catalog\Block\Product\View\Options\AbstractOptions;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Configuration\Item\Option\OptionInterface;
use Magento\Catalog\Model\Product\Option;
use Magento\Checkout\Block\Cart\Item\Renderer;
use Magento\Framework\View\Element\Template;
use Magento\Quote\Model\Quote\Item\AbstractItem;

/**
 * Shows the promoted options of an item in the cart that are not selected yet.
 */
class Options extends Template
{
    /**
     * @param Template\Context $context
     * @param Data $helper
     * @param Variables $variables
     * @param array $data
     *
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(
        Template\Context $context,
        protected Data $helper,
        protected Variables $variables,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Sets the template.
     *
     * @return void
     */
    protected function _construct(): void
    {
        $this->setData('template', $this->getTemplateName());

        parent::_construct();
    }

    /**
     * Returns the name of the template.
     *
     * @return string
     */
    public function getTemplateName(): string
    {
        return 'Infrangible_CatalogProductOptionPromote::cart/item/options.phtml';
    }

    /**
     * Returns the block that renders the item.
     *
     * @return Renderer
     * @throws LogicException
     */
    public function getItemRenderer(): Renderer
    {
        $itemRenderer = $this->getData('item_renderer');

        if (! $itemRenderer instanceof Renderer) {
            throw new LogicException('No item renderer');
        }

        return $itemRenderer;
    }

    /**
     * Returns the item with the options, which is the parent for variants.
     *
     * @return AbstractItem
     * @throws LogicException
     */
    public function getItem(): AbstractItem
    {
        $item = $this->getData('item');

        if (! $item instanceof AbstractItem) {
            throw new LogicException('No item');
        }

        $parentItem = $item->getParentItem();

        return $parentItem instanceof AbstractItem ? $parentItem : $item;
    }

    /**
     * Returns the product with the options.
     *
     * @return Product
     */
    public function getProduct(): Product
    {
        return $this->getItem()->getProduct();
    }

    /**
     * Returns the HTML of the actions of the item.
     *
     * @return string
     */
    public function getActionHtml(): string
    {
        return $this->variables->stringValueOrDefault($this->getData('action_html'));
    }

    /**
     * Returns the promoted options that are not selected yet.
     *
     * @return Option[]
     */
    public function getOptionList(): array
    {
        $item = $this->getItem();

        /** @var OptionInterface|null $itemOption */
        $itemOption = $item->getOptionByCode('option_ids');
        $selectedIds = explode(',', $this->variables->stringValueOrDefault($itemOption?->getValue()));

        return array_filter(
            $this->getProduct()->getOptions() ?? [],
            fn(mixed $option): bool => $option instanceof Option &&
                ! in_array($this->variables->stringValue($option->getId()), $selectedIds, true) &&
                $this->helper->isItemOptionAvailable($item, $option)
        );
    }

    /**
     * Returns the HTML of all options, or nothing if there are none.
     *
     * @return string
     */
    public function getOptionsHtml(): string
    {
        return trim(implode('', array_map($this->getOptionHtml(...), $this->getOptionList())));
    }

    /**
     * Returns the HTML of an option. Its block is a child of the item renderer, named after the group of the type.
     *
     * @param Option $option
     *
     * @return string
     */
    public function getOptionHtml(Option $option): string
    {
        $itemRenderer = $this->getItemRenderer();
        $group = $option->getGroupByType($option->getType());

        $blockName = sprintf('%s.option.%s', $itemRenderer->getNameInLayout(), $group === '' ? 'default' : $group);
        $block = $itemRenderer->getChildBlock($blockName);

        if (! $block instanceof AbstractOptions || ! $block instanceof ItemOptionInterface) {
            return '';
        }

        $block->setProduct($this->getProduct());
        $block->setOption($option);
        $block->setItem($this->getItem());

        return $itemRenderer->getChildHtml($blockName, false);
    }
}
