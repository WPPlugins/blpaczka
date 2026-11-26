=== Base Courier ===

Contributors: blpaczka
Tags: woocommerce, courier, pickup point
Requires at least: 5.3
Tested up to: 6.9
Stable tag: 1.3.10
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Wtyczka WooCommerce do wyceny i nadawania przesyłek przez Base Courier: wielu przewoźników, punkty odbioru i etykiety z panelu.

== Description ==

**Base Courier**

Wtyczka Base Courier dla WooCommerce umożliwia wycenę przesyłek oraz zamawianie kuriera bezpośrednio z panelu administracyjnego WooCommerce. Dzięki intuicyjnemu interfejsowi, zarządzanie wysyłkami nigdy nie było prostsze.

Korzyści z korzystania z Base Courier:

* Automatyczna wycena przesyłek oraz generowanie etykiet wysyłkowych.
* Szeroki wybór przewoźników i punktów nadawczych.
* Dostęp do historii zamówień i przesyłek.
* Intuicyjna mapa punktów nadawczo-odbiorczych.
* Prosty proces integracji i konfiguracji.

Aby skorzystać z wtyczki, załóż konto w [Base Courier](https://basecourier.com/panel/rejestracja).

= English =

The Base Courier plugin for WooCommerce allows for shipment pricing and courier ordering directly from the WooCommerce admin panel. Thanks to its intuitive interface, managing shipments has never been easier.

Benefits of using Base Courier:

* Automatic shipment pricing and shipping label generation.
* Wide selection of carriers and shipping points.
* Access to order and shipment history.
* Intuitive map of pick-up and drop-off points.
* Simple integration and configuration process.

To use the plugin, create an account at [Base Courier](https://basecourier.com/panel/rejestracja).

== Installation ==

[Szczegółowa instrukcja PDF](https://plugins-instructions.s3.eu-central-1.amazonaws.com/BLPaczka+-+wtyczka+WooCommerce.pdf)

Aby zainstalować wtyczkę Base Courier w swoim sklepie WooCommerce:

1. W panelu WordPress przejdź do Wtyczki > Dodaj nową i wyszukaj "Base Courier".
2. Zainstaluj i aktywuj wtyczkę.
3. Przejdź do WooCommerce > Ustawienia > Base Courier, aby skonfigurować wtyczkę.
4. Wygeneruj klucze API w [Base Courier](https://basecourier.com) i uzupełnij ustawienia wtyczki.

W razie pytań skontaktuj się z nami poprzez [formularz kontaktowy](https://basecourier.com/kontakt).

= English =

To install the Base Courier plugin in your WooCommerce store:

1. In the WordPress admin panel, go to Plugins > Add New and search for "Base Courier".
2. Install and activate the plugin.
3. Go to WooCommerce > Settings > Base Courier to configure the plugin.
4. Generate API keys at [Base Courier](https://basecourier.com) and fill in the plugin settings.

If you have any questions, contact us through the [contact form](https://basecourier.com/kontakt).

== Frequently Asked Questions ==

= Czy potrzebuję konta w Base Courier, aby korzystać z wtyczki? =

Tak, wymagane jest konto w [Base Courier](https://basecourier.com/panel/rejestracja).

= Do I need a Base Courier account to use the plugin? =

Yes, an account at [Base Courier](https://basecourier.com/panel/rejestracja) is required.

== Screenshots ==

1. Mapa z punktami. / Map with PUDO points.
2. Aktywacja wtyczki. / Activation of the plugin.
3. Konfiguracja wtyczki. / Plugin configuration.
4. Konfiguracja sposobu wysyłki. / Shipment configuration.
5. Wycena przesyłki i generowanie etykiety. / Creating shipment and label generating.

== Changelog ==

Każda wersja: najpierw pozycje po polsku, potem po angielsku. / Each version: Polish items first, then English.

= 1.0.0 =
* Pierwsza publiczna wersja pluginu.
* First public version of the plugin.

= 1.0.1 =
* Poprawki bezpieczeństwa.
* Security fixes.

= 1.0.2 =
* Dodanie dokumentacji
* Adding PDF instruction

= 1.0.3 =
* Naprawa mapy
* Dodanie wsparcia dla różnych typów linków (dodanie wp-api)
* Kosmetyczne zmiany
* Map fix
* Added support for different types of links (added wp-api)
* Cosmetic changes

= 1.1.0 =
* Szablony paczek
* Poprawa mapy dla Paczkomat Eco
* Poprawa rozdzielania adresów zamówień
* Drobne poprawki
* Package templates
* Map improvement for Paczkomat Eco
* Improved order address separation
* Minor fixes

= 1.1.1 =
* Możliwość wyłączenia mapy dla wybranych przewoźników
* Turning off the map for selected couriers

= 1.2.0 =
* Dodanie obsługi Flexible Shipping
* Drobne poprawki
* Integrated Flexible Shipping plugin
* Minor fixes

= 1.2.1 =
* Umożliwienie działania wtyczki z wyłączonym polem "Dostawa na inny adres"
* Fix the error when checkbox "Ship to another location" is not showed

= 1.2.2 =
* Poprawki trybu sandbox
* Sandbox mode fix

= 1.2.3 =
* Poprawka w wyświetlaniu mapy
* Poprawka zapisu zamówienia
* Zmiana endpointów API
* Map display fix
* Order saving fix
* API endpoints change

= 1.2.4 =
* Poprawka w pobieraniu darmowej dostawy
* Poprawka w wyświetlaniu mapy
* Fix in retrieving free shipping
* Map display fix

= 1.2.5 =
* Poprawka w wyświetlaniu przycisku do wyboru punktu odbioru
* Zmiana w walidacji wyboru punktu odbioru
* Fix in displaying the pickup point selection button
* Change in pickup point selection validation

= 1.2.6 =
* Poprawka w aktualizacji mapy w checkout z shortcode
* Poprawka w przekazywaniu do zamówienia kwoty pobrania
* Fix in refreshing the map on the shortcode checkout
* Fix in passing the cash on delivery amount to the order

= 1.2.7 =
* Zmiana sekcji składania zamówienia
* Dodanie obsługi wielopaków
* Zmiana mechanizmu pobierania listy dostępnych kurierów
* Anulowanie przesyłki z poziomu sklepu
* Możliwość wygenerowania etykiety zwrotnej
* Możliwość zlecenia wysyłki zagranicznej
* Obsługa płaskiej stawki i dynamicznej wyceny
* Changed order placement section
* Added multi-package support
* Changed the mechanism for retrieving available couriers
* Shipment cancellation from the store
* Return label generation
* International shipping orders
* Flat rate and dynamic pricing support

= 1.2.8 =
* Poprawka w composer dotycząca minimalnej wersji PHP
* Composer fix for the minimum PHP version

= 1.2.9 =
* Zmiana dotycząca kompatybilności z PHP 7.4
* PHP 7.4 compatibility change

= 1.3 =
* Drobne poprawki w zarządzaniu szablonami
* Minor fixes in template management

= 1.3.1 =
* Zmiana w pobieraniu listy dostępnych kurierów
* Change in retrieving available couriers

= 1.3.2 =
* Kompatybilność wsteczna WooCommerce boxu składania zamówienia
* Backward compatibility of the WooCommerce order placement box

= 1.3.3 =
* Zmiana w pobieraniu ustawień dynamicznej wyceny
* Zmiana w wyświetlaniu listy szablonów
* Change in retrieving dynamic pricing settings
* Change in displaying the template list

= 1.3.4 =
* Zmiana w mechanizmie pobierania ustawień
* Poprawienie responsywności formularza składania zamówienia
* Poprawki zgłoszonych błędów
* Change in the settings retrieval mechanism
* Improved responsiveness of the order placement form
* Fixes for reported bugs

= 1.3.5 =
* Poprawka pobierania listy kurierów dla niezautoryzowanego użytkownika
* Fix in retrieving the courier list for unauthorized users

= 1.3.6 =
* Poprawka pobierania listy kurierów dla niezautoryzowanego użytkownika
* Fix in retrieving the courier list for unauthorized users

= 1.3.7 =
* Porządki w komponencie wyboru punktu odbioru w blokowym checkoucie
* Poprawka wersjonowania plików JS/CSS (cache przeglądarki), porządki w integracji z blokowym checkoutem
* Wymagana wersja PHP: 7.4 (zgodnie z wymaganiami zależności od 1.3.6)
* Cleanup of the pickup point selector component in block checkout
* JS/CSS asset versioning fix (browser cache), block checkout integration cleanup
* Required PHP version: 7.4 (required by dependencies since 1.3.6)

= 1.3.8 =
* Poprawka: wybór punktu odbioru - po zmianie dostawy lub adresu klient jest proszony o ponowny wybór punktu
* Poprawka: wyświetlanie mapy punktów odbioru, w tym dla przesyłek zagranicznych
* Poprawka: wyświetlanie stawek dostawy w checkoucie
* Fix: pickup point selection - after the delivery method or address changes, the customer is asked to choose a point again
* Fix: pickup point map display, including international shipments
* Fix: delivery rates display at checkout

= 1.3.9 =
* Zmiana nazwy i logo wtyczki na Base Courier, aktualizacja opisu i linków
* Plugin name and logo changed to Base Courier, updated description and links

= 1.3.10 =
* Nazwa Base Courier w panelu: zakładki ustawień, integracja Flexible Shipping, ustawienia metody wysyłki i komunikaty w szczegółach zamówienia
* Ujednolicona instrukcja instalacji
* Czytelne nazwy przewoźników (np. „InPost Paczkomat” zamiast „paczkomaty”) w ustawieniach metody wysyłki, przy domyślnym przewoźniku i w formularzu przesyłki
* Base Courier name in the admin panel: settings tabs, Flexible Shipping integration, shipping method settings and messages on the order screen
* Unified installation instructions
* Readable carrier names (e.g. "InPost Paczkomat" instead of "paczkomaty") in the shipping method settings, the default carrier setting and the shipment form
