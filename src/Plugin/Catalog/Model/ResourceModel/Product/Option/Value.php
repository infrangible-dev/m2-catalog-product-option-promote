<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionPromote\Plugin\Catalog\Model\ResourceModel\Product\Option;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionPromote\Model\Promotion;
use Magento\Catalog\Model\Product\Option\Value as OptionValue;
use Magento\Catalog\Model\ResourceModel\Product\Option\Value as OptionValueResource;

/**
 * Copies the settings if a product is duplicated.
 */
class Value
{
    /**
     * @param Promotion $promotion
     * @param Variables $variables
     */
    public function __construct(protected Promotion $promotion, protected Variables $variables)
    {
    }

    /**
     * Copies the settings of the option. Magento calls the method for each option, also for those without values.
     *
     * @param OptionValueResource $subject
     * @param OptionValue $result
     * @param OptionValue $object
     * @param int|string $oldOptionId
     * @param int|string $newOptionId
     *
     * @return OptionValue
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterDuplicate(
        OptionValueResource $subject,
        OptionValue $result,
        OptionValue $object,
        $oldOptionId,
        $newOptionId
    ): OptionValue {
        $this->promotion->duplicate(
            $this->variables->intValue($oldOptionId),
            $this->variables->intValue($newOptionId)
        );

        return $result;
    }
}
