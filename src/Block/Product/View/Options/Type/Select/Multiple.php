<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionPromote\Block\Product\View\Options\Type\Select;

use Infrangible\CatalogProductOptionPromote\Block\Product\View\Options\ItemOptionInterface;
use Infrangible\CatalogProductOptionPromote\Traits\ItemOption;
use Magento\Catalog\Api\Data\ProductCustomOptionInterface;
use Magento\Catalog\Block\Product\View\Options\Type\Select\Multiple as MultipleOption;
use Magento\Catalog\Model\Product\Option\Value;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\View\Element\Html\Select;

/**
 * Shows the values of an option as a list in the cart.
 */
class Multiple extends MultipleOption implements ItemOptionInterface
{
    use ItemOption;

    /**
     * Creates the list.
     *
     * @return string
     * @throws LocalizedException
     */
    protected function _toHtml(): string
    {
        $option = $this->getOption();
        $isMultiple = $option->getType() === ProductCustomOptionInterface::OPTION_TYPE_MULTIPLE;
        $name = $this->getFieldName() . ($isMultiple ? '[]' : '');

        /** @var Select $select */
        $select = $this->getLayout()->createBlock(Select::class);

        $select->setData([
            'id'           => $this->getFieldId(),
            'name'         => $name,
            'class'        => ($isMultiple ? 'multiselect admin__control-multiselect' : 'admin__control-select') .
                ($option->getIsRequire() ? ' required' : '') . ' product-custom-option',
            'extra_params' => ($isMultiple ? 'multiple="multiple" ' : '') . sprintf('data-selector="%s"', $name)
        ]);

        if (! $isMultiple) {
            $select->addOption('', __('-- Please Select --')->render());
        }

        /** @var Value $value */
        foreach ($option->getValues() ?? [] as $value) {
            $isPercent = $value->getPriceType() === 'percent';

            $price = $this->_formatPrice(
                ['is_percent' => $isPercent, 'pricing_value' => $value->getPrice($isPercent)],
                false
            );

            $select->addOption((string)$value->getOptionTypeId(), $value->getTitle() . ' ' . strip_tags($price));
        }

        return $select->getHtml();
    }
}
