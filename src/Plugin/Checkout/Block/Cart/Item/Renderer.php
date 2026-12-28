<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionPromote\Plugin\Checkout\Block\Cart\Item;

use Infrangible\CatalogProductOptionPromote\Block\Cart\Item\Options;
use Infrangible\Core\Helper\Block;
use Infrangible\Core\Helper\Stores;
use Magento\Checkout\Block\Cart\Item\Renderer as ItemRenderer;
use Magento\Quote\Model\Quote\Item\AbstractItem;

/**
 * Shows the promoted options before the actions of an item in the cart.
 */
class Renderer
{
    /**
     * @param Block $blockHelper
     * @param Stores $storeHelper
     */
    public function __construct(protected Block $blockHelper, protected Stores $storeHelper)
    {
    }

    /**
     * Adds the options.
     *
     * @param ItemRenderer $subject
     * @param string $result
     * @param AbstractItem $item
     *
     * @return string
     */
    public function afterGetActions(ItemRenderer $subject, string $result, AbstractItem $item): string
    {
        if (! $this->storeHelper->getStoreConfigFlag('infrangible_catalogproductoptionpromote/cart/show')) {
            return $result;
        }

        return $this->blockHelper->renderChildBlock(
            $subject,
            Options::class,
            ['item_renderer' => $subject, 'item' => $item, 'action_html' => $result]
        );
    }
}
