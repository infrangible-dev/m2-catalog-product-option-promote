<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionPromote\Observer;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionPromote\Model\Promotion;
use Magento\Catalog\Model\Product\Option;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Store\Model\Store;

/**
 * Saves with an option if it is promoted.
 */
class ModelSaveAfter implements ObserverInterface
{
    /**
     * @param Promotion $promotion
     * @param Variables $variables
     */
    public function __construct(protected Promotion $promotion, protected Variables $variables)
    {
    }

    /**
     * Saves the setting for the store view, if the option has one: other code can save options without it.
     *
     * @param Observer $observer
     *
     * @return void
     */
    public function execute(Observer $observer): void
    {
        $option = $observer->getData('object');

        if ($option instanceof Option && $option->hasData(Promotion::FIELD_NAME)) {
            $this->promotion->save(
                $this->variables->intValue($option->getId()),
                $this->variables->intValue($option->getData('store_id') ?? Store::DEFAULT_STORE_ID),
                (bool)$option->getData(Promotion::FIELD_NAME)
            );
        }
    }
}
