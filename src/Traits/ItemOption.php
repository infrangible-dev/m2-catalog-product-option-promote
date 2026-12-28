<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionPromote\Traits;

use LogicException;
use Magento\Quote\Model\Quote\Item\AbstractItem;

/**
 * Block for an option of an item in the cart. The names and IDs of its fields contain the ID of the item.
 */
trait ItemOption
{
    /** @var AbstractItem|null */
    private ?AbstractItem $item = null;

    /**
     * Returns the item.
     *
     * @return AbstractItem
     * @throws LogicException
     */
    public function getItem(): AbstractItem
    {
        if ($this->item === null) {
            throw new LogicException('No item');
        }

        return $this->item;
    }

    /**
     * Sets the item.
     *
     * @param AbstractItem $item
     *
     * @return void
     */
    public function setItem(AbstractItem $item): void
    {
        $this->item = $item;
    }

    /**
     * Returns the name of the field for the option.
     *
     * @return string
     */
    public function getFieldName(): string
    {
        return sprintf('cart[%s][options][%s]', $this->getItemId(), $this->getOptionId());
    }

    /**
     * Returns the ID of the field for the option.
     *
     * @return string
     */
    public function getFieldId(): string
    {
        return sprintf('cart_%s_options_%s', $this->getItemId(), $this->getOptionId());
    }

    /**
     * Returns the ID of the item.
     *
     * @return string
     */
    private function getItemId(): string
    {
        return $this->getScalarValue($this->getItem()->getId());
    }

    /**
     * Returns the ID of the option.
     *
     * @return string
     */
    private function getOptionId(): string
    {
        return $this->getScalarValue($this->getOption()->getId());
    }

    /**
     * Returns a value as text.
     *
     * @param mixed $value
     *
     * @return string
     */
    private function getScalarValue(mixed $value): string
    {
        return is_scalar($value) ? (string)$value : '';
    }
}
