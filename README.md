# MentorSync pentru WooCommerce (early access)

Connects a WooCommerce shop to a [MentorSync](https://mentorsync.ro/) account, which will send the shop's orders to **WinMENTOR** and bring stock back.

*Leagă magazinul WooCommerce de contul MentorSync, care va trimite comenzile în WinMENTOR și va aduce înapoi stocul.*

## Status: early access

Version 0.1.0 does two things only:

- checks the MentorSync account key and shows the account status (waiting list or active);
- counts, on the site itself, the orders, refunds and stock changes that would be synced.

**It does not send orders, customers or products anywhere yet.** The WinMENTOR sync runs on the MentorSync server and is switched on per account, together with our team. To join the early-access list, request a key at https://mentorsync.ro/.

## External service

When the key is saved, and once a day, the plugin sends the key, the shop address and the WordPress, WooCommerce and plugin versions to `https://api.mentorsync.ro/v1/license/verify`. Nothing else.

## Install

Download the zip from [Releases](../../releases), upload it under Plugins > Add New > Upload, then open WooCommerce > MentorSync.

Requires WordPress 6.4+, WooCommerce 8.9+, PHP 7.4+.

## Related

- [Facturare pe firmă cu CUI din ANAF for WooCommerce](https://github.com/gondas33/facturare-firma-cui-anaf): company details from ANAF at checkout.

## License

GPL-2.0-or-later. Made by [MentorSync](https://mentorsync.ro/).
