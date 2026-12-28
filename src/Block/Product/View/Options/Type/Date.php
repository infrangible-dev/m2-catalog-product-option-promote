<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionPromote\Block\Product\View\Options\Type;

use Infrangible\CatalogProductOptionPromote\Block\Product\View\Options\ItemOptionInterface;
use Infrangible\CatalogProductOptionPromote\Traits\ItemOption;
use Magento\Catalog\Block\Product\View\Options\Type\Date as DateOption;
use Magento\Framework\View\Element\Html\Select;

/**
 * Shows an option for a date in the cart. Only the names and IDs of the fields differ from the product page.
 */
class Date extends DateOption implements ItemOptionInterface
{
    use ItemOption;

    /**
     * Returns the field with the calendar.
     *
     * @return string
     */
    public function getCalendarDateHtml(): string
    {
        return $this->replaceNames(parent::getCalendarDateHtml());
    }

    /**
     * Returns the list for a part of the date.
     *
     * @param string $name
     * @param int|null $value
     *
     * @return Select
     */
    protected function _getHtmlSelect($name, $value = null): Select
    {
        /** @var Select $select */
        $select = parent::_getHtmlSelect($name, $value);

        foreach (['id', 'name', 'extra_params'] as $key) {
            $select->setData($key, $this->replaceNames($this->getScalarValue($select->getData($key))));
        }

        return $select;
    }

    /**
     * Replaces the names and IDs of the product page.
     *
     * @param string $html
     *
     * @return string
     */
    private function replaceNames(string $html): string
    {
        $optionId = $this->getOptionId();

        return str_replace(
            [sprintf('options[%s]', $optionId), sprintf('options_%s_', $optionId)],
            [$this->getFieldName(), $this->getFieldId() . '_'],
            $html
        );
    }
}
