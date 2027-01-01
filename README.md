# Infrangible Catalog Product Option Promote

Offers custom options of a product again in the cart if the shopper has not selected them yet, for example gift
wrapping or a longer warranty.

## Features

- A checkbox "Promote" for each custom option, also per store view.
- The cart shows the promoted options below the item, until they are selected.
- All types of options are supported: text, file, drop-down, radio buttons, checkboxes, multiple select and date.
- The options are added to the item with "Update Shopping Cart", and the price is calculated again.
- Works with simple, configurable, bundle, virtual and downloadable products.
- The setting is copied if a product is duplicated.

## Configuration

- Product > Customizable Options > "Promote": offers the option in the cart.
- Stores > Configuration > Infrangible Solutions > Catalog Product Option Promote > Cart > "Show Options": shows the
  options in the cart (default: yes).

## For developers

Two events decide what is offered for an item. Observers set `is_available` of the object `result`:

| Event | Data |
|---|---|
| `catalog_product_option_promote_item_option_available` | `item`, `product_option`, `result` |
| `catalog_product_option_promote_item_option_value_available` | `item`, `product_option_value`, `result` |

`infrangible/m2-catalog-product-option-composite` uses them to only offer options that fit the variant or the bundle
selection.

The blocks for the options are children of the item renderers in `checkout_cart_item_renderers.xml`. A renderer of
another product type shows the options if it gets the same blocks, named `<renderer>.option.<group>`.

## Hyvä

For stores with a Hyvä theme, install
[Infrangible Catalog Product Option Promote Hyvä](https://www.infrangible.dev/modules/catalog-product-option-promote-hyva)
(`infrangible/m2-catalog-product-option-promote-hyva`) as well.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-catalog-product-option-promote
bin/magento module:enable Infrangible_CatalogProductOptionPromote
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile` and `bin/magento setup:static-content:deploy`.

## License

Infrangible Catalog Product Option Promote is licensed under the MIT License - see the LICENSE file for details.
