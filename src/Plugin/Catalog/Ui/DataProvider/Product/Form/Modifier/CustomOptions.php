<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionPromote\Plugin\Catalog\Ui\DataProvider\Product\Form\Modifier;

use FeWeDev\Base\Arrays;
use Infrangible\CatalogProductOptionPromote\Model\Promotion;
use Magento\Catalog\Ui\DataProvider\Product\Form\Modifier\CustomOptions as CustomOptionsModifier;
use Magento\Ui\Component\Form\Element\Checkbox;
use Magento\Ui\Component\Form\Element\DataType\Text;
use Magento\Ui\Component\Form\Field;

/**
 * Adds the checkbox to the options in the product form.
 */
class CustomOptions
{
    /**
     * @param Arrays $arrays
     */
    public function __construct(protected Arrays $arrays)
    {
    }

    /**
     * Adds the checkbox.
     *
     * @param CustomOptionsModifier $subject
     * @param array $meta
     *
     * @phpstan-param array<int|string, mixed> $meta
     *
     * @return array
     * @phpstan-return array<int|string, mixed>
     *
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterModifyMeta(CustomOptionsModifier $subject, array $meta): array
    {
        return $this->arrays->addDeepValue(
            $meta,
            [
                CustomOptionsModifier::GROUP_CUSTOM_OPTIONS_NAME,
                'children',
                CustomOptionsModifier::GRID_OPTIONS_NAME,
                'children',
                'record',
                'children',
                CustomOptionsModifier::CONTAINER_OPTION,
                'children',
                CustomOptionsModifier::CONTAINER_COMMON_NAME,
                'children',
                Promotion::FIELD_NAME
            ],
            $this->getPromoteFieldConfig(140)
        );
    }

    /**
     * Returns the configuration of the checkbox.
     *
     * @param int $sortOrder
     *
     * @return array<string, mixed>
     */
    protected function getPromoteFieldConfig(int $sortOrder): array
    {
        return [
            'arguments' => [
                'data' => [
                    'config' => [
                        'label'         => __('Promote'),
                        'componentType' => Field::NAME,
                        'formElement'   => Checkbox::NAME,
                        'dataScope'     => Promotion::FIELD_NAME,
                        'dataType'      => Text::NAME,
                        'sortOrder'     => $sortOrder,
                        'value'         => '0',
                        'valueMap'      => ['true' => '1', 'false' => '0']
                    ]
                ]
            ]
        ];
    }
}
