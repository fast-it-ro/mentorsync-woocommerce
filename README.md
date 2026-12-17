# MentorSync pentru WooCommerce (acces anticipat)

Leagă magazinul WooCommerce de contul [MentorSync](https://mentorsync.ro/), care va trimite comenzile magazinului în **WinMENTOR** și va aduce înapoi stocul.

## Stadiu: acces anticipat

Versiunea 0.1.0 face doar două lucruri:

- verifică cheia contului MentorSync și arată starea contului (listă de așteptare sau activ);
- numără, în site, comenzile, rambursările și modificările de stoc care ar fi sincronizate.

**Deocamdată nu trimite comenzi, clienți sau produse nicăieri.** Sincronizarea cu WinMENTOR rulează pe serverul MentorSync și se pornește pentru fiecare cont, împreună cu echipa noastră. Pentru lista de acces anticipat, cere o cheie pe https://mentorsync.ro/.

## Serviciu extern

La salvarea cheii și o dată pe zi, pluginul trimite la `https://api.mentorsync.ro/v1/license/verify`: cheia, adresa magazinului și versiunile WordPress, WooCommerce și ale pluginului. Nimic altceva.

## Instalare

Cu Composer: `composer require mentorsync/mentorsync-woocommerce`, sau descarcă arhiva zip din [Releases](../../releases), încarc-o la Module > Adaugă > Încarcă modul, apoi deschide WooCommerce > MentorSync.

Necesită WordPress 6.4+, WooCommerce 8.9+, PHP 7.4+.

## Vezi și

- [Facturare pe firmă cu CUI din ANAF for WooCommerce](https://github.com/gondas33/facturare-firma-cui-anaf): datele firmei din ANAF, direct la checkout.

## English

Early access: connects WooCommerce to MentorSync, which will send orders to WinMENTOR and sync stock back. Version 0.1.0 only checks the account key and sends no data.

## Licență

GPL-2.0-or-later. Realizat de [MentorSync](https://mentorsync.ro/).
