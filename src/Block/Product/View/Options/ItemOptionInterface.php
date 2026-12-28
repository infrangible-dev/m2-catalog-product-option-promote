<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionPromote\Block\Product\View\Options;

use Magento\Quote\Model\Quote\Item\AbstractItem;

/**
 * Block that shows an option of an item in the cart.
 */
interface ItemOptionInterface
{
    /**
     * Returns the item.
     *
     * @return AbstractItem
     */
    public function getItem(): AbstractItem;

    /**
     * Sets the item.
     *
     * @param AbstractItem $item
     *
     * @return void
     */
    public function setItem(AbstractItem $item): void;
}
