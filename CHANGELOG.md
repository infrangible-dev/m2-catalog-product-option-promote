# Changelog

## 2.0.0

### Breaking changes

- Requires Magento 2.4.6 or newer and PHP 8.1 or newer. Older versions of Magento and PHP 7.1 to 8.0 are no longer
  supported; use version 1.x for these.
- Requires `infrangible/m2-core` 5.0 and `infrangible/m2-foundation` 3.0.
- The IDs of the fields in the cart contain the ID of the item, and the element around the options only has the class
  `product-options-wrapper`, no longer the ID. Own styles and scripts for them need to be changed.
- The templates and blocks of the options were rewritten. Own copies of the templates need to be compared.

### Fixed

- Duplicating a product lost the setting of all options.
- The setting was only saved in the admin, not through the API or in imports that save options as objects.
- With several items of the same product in the cart, the number of remaining characters was shown for all of them.
- The cart contained the same HTML ID several times.
- Radio buttons and checkboxes showed values that observers had blocked, for example ones that do not fit the variant.
- An option without any available value was shown with an empty list.
- The attribute `data-selector` of radio buttons and checkboxes contained PHP code.
- Shops with a prefix for the database tables could not save the setting.
- `composer.json` did not require all used packages.

### Changed

- The table is declared in `db_schema.xml`, and the settings are kept.

### Added

- Virtual and downloadable products offer the options in the cart, too.
- Translations into 24 languages and regions.
- Unit tests.
