<?php /** @noinspection PhpDeprecationInspection The plugin changes the update of the cart model. */

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionPromote\Plugin\Checkout\Model;

use Exception;
use Infrangible\Core\Helper\Cart as CartHelper;
use Magento\Checkout\Model\Cart as CheckoutCart;

/**
 * Saves the options that were selected in the cart.
 */
class Cart
{
    /**
     * @param CartHelper $cartHelper
     */
    public function __construct(protected CartHelper $cartHelper)
    {
    }

    /**
     * Adds the options to the items.
     *
     * @param CheckoutCart $subject
     * @param CheckoutCart $result
     * @param array $data
     *
     * @phpstan-param array<int|string, mixed> $data
     *
     * @return CheckoutCart
     * @throws Exception
     *
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterUpdateItems(CheckoutCart $subject, CheckoutCart $result, array $data): CheckoutCart
    {
        return $this->cartHelper->addItemCustomOptions($result, $data);
    }
}
