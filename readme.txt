=== MentorSync pentru WooCommerce ===
Contributors: mentorsync
Tags: woocommerce, winmentor, contabilitate, romania
Requires at least: 6.4
Requires PHP: 7.4
Stable tag: 0.1.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Leagă magazinul de contul MentorSync, care va trimite comenzile în WinMENTOR.

== Description ==

Acces anticipat. Versiunea 0.1.0 face două lucruri:

* verifică cheia contului MentorSync și arată starea contului (listă de așteptare sau activ);
* numără, în acest site, comenzile, rambursările și modificările de stoc care ar fi sincronizate.

Nu trimite comenzi, clienți sau produse nicăieri. Sincronizarea cu WinMENTOR rulează pe serverul MentorSync și este pornită pentru fiecare cont, împreună cu echipa.

= Serviciu extern =

La salvarea cheii și o dată pe zi, pluginul trimite la `https://api.mentorsync.ro/v1/license/verify`: cheia, adresa magazinului și versiunile WordPress, WooCommerce și ale pluginului. Nimic altceva.

== Changelog ==

= 0.1.2 =
* Pachetul Composer este acum fast-it/mentorsync-woocommerce; sursa s-a mutat la github.com/fast-it-ro.

= 0.1.1 =
* Se poate instala cu Composer (mentorsync/mentorsync-woocommerce).

= 0.1.0 =
* Verificarea cheii de cont și numărarea evenimentelor din magazin.
