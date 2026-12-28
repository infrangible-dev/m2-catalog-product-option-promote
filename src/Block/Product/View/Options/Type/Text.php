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
use Magento\Catalog\Block\Product\View\Options\Type\Text as TextOption;

/**
 * Shows an option for a text in the cart.
 */
class Text extends TextOption implements ItemOptionInterface
{
    use ItemOption;

    /**
     * Returns the rules for the validation as JSON.
     *
     * @return string
     */
    public function getValidationJson(): string
    {
        $rules = ['validate-no-utf8mb4-characters' => true];

        if ($this->getOption()->getIsRequire()) {
            $rules['required'] = true;
        }

        if ($this->getOption()->getMaxCharacters()) {
            $rules['maxlength'] = (int)$this->getOption()->getMaxCharacters();
        }

        return (string)json_encode($rules);
    }
}
