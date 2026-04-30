# AimaneCouissi_NegotiableQuoteDeleteAdminUi

[![Latest Stable Version](http://poser.pugx.org/aimanecouissi/module-negotiable-quote-delete-admin-ui/v)](https://packagist.org/packages/aimanecouissi/module-negotiable-quote-delete-admin-ui) [![Total Downloads](http://poser.pugx.org/aimanecouissi/module-negotiable-quote-delete-admin-ui/downloads)](https://packagist.org/packages/aimanecouissi/module-negotiable-quote-delete-admin-ui) [![Magento Version](https://img.shields.io/badge/magento-2.4.x-E68718)](https://packagist.org/packages/aimanecouissi/module-negotiable-quote-delete-admin-ui) [![License](http://poser.pugx.org/aimanecouissi/module-negotiable-quote-delete-admin-ui/license)](https://packagist.org/packages/aimanecouissi/module-negotiable-quote-delete-admin-ui) [![PHP Version Require](http://poser.pugx.org/aimanecouissi/module-negotiable-quote-delete-admin-ui/require/php)](https://packagist.org/packages/aimanecouissi/module-negotiable-quote-delete-admin-ui)

Adds **Delete** actions to negotiable quote views and the **Admin → Sales → Quotes** grid. The module provides both a
quote view button and a grid mass action for deleting negotiable quote data from the Admin.

## Installation

```bash
composer require aimanecouissi/module-negotiable-quote-delete-admin-ui
bin/magento module:enable AimaneCouissi_NegotiableQuoteDeleteAdminUi
bin/magento setup:upgrade
bin/magento cache:flush
```

## Usage

Open a negotiable quote from the **Admin → Sales → Quotes** grid. The **Delete** button appears on the quote view page
when the current Admin user has the **Delete** permission.

The **Delete** mass action appears in the **Admin → Sales → Quotes** grid and deletes selected negotiable quotes.
Deleted negotiable quotes also remove the base quote when no order references it.

## Uninstall

```bash
bin/magento module:disable AimaneCouissi_NegotiableQuoteDeleteAdminUi
composer remove aimanecouissi/module-negotiable-quote-delete-admin-ui
bin/magento setup:upgrade
bin/magento cache:flush
```

## Changelog

See [CHANGELOG](CHANGELOG.md) for all recent changes.

## License

[MIT](LICENSE)
