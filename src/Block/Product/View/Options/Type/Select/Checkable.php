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
use Magento\Catalog\Block\Product\View\Options\Type\Select\Checkable as CheckableOption;

/**
 * Shows the values of an option as radio buttons or checkboxes in the cart.
 */
class Checkable extends CheckableOption implements ItemOptionInterface
{
    use ItemOption;

    /** @var string */
    protected $_template = 'Infrangible_CatalogProductOptionPromote::product/view/options/type/select/checkable.phtml';

    /**
     * Checks if the values are radio buttons.
     *
     * @return bool
     */
    public function isRadio(): bool
    {
        return $this->getOption()->getType() === ProductCustomOptionInterface::OPTION_TYPE_RADIO;
    }
}
