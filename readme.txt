=== BLPaczka ===

Contributors: BL Logistics sp. z o.o.
Tags: blpaczka, woocommerce, shipping, przesyłki, paczka
Requires at least: 5.3
Tested up to: 6.9
Stable tag: 1.3.8
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

English below.

BLPaczka to wtyczka WooCommerce integrująca z BLPaczka, oferująca szeroki wybór przewoźników i punktów nadawczych dla łatwego zarządzania wysyłkami.

== Description ==

**BLPaczka**

Wtyczka BLPaczka dla WooCommerce umożliwia wycenę przesyłek oraz zamawianie kuriera bezpośrednio z panelu administracyjnego WooCommerce. Dzięki intuicyjnemu interfejsowi, zarządzanie wysyłkami nigdy nie było prostsze.

Korzyści z korzystania z BLPaczka:
- Automatyczna wycena przesyłek oraz generowanie etykiet wysyłkowych.
- Szeroki wybór przewoźników i punktów nadawczych.
- Dostęp do historii zamówień i przesyłek.
- Intuicyjna mapa punktów nadawczo-odbiorczych.
- Prosty proces integracji i konfiguracji.

Aby skorzystać z wtyczki, załóż bezpłatne konto na [BLPaczka](https://blpaczka.com).

== Installation ==

[Szczegółowa instrukcja PDF](https://plugins-instructions.s3.eu-central-1.amazonaws.com/BLPaczka+-+wtyczka+WooCommerce.pdf)

Aby zainstalować wtyczkę BLPaczka w swoim sklepie WooCommerce:

1. Znajdź wtyczkę w sklepie WordPress (zakładka Wtyczki/Pluginy)
2. Zainstaluj i aktywuj wtyczkę.
3. Przejdź do WooCommerce > Ustawienia > BLPaczka, aby skonfigurować wtyczkę.
4. Wygeneruj klucze API na [BLPaczka](https://blpaczka.com) i uzupełnij ustawienia wtyczki.

W razie pytań skontaktuj się z nami poprzez [Formularz kontaktowy](https://blpaczka.com/contact).

== Frequently Asked Questions ==

= Czy potrzebuję konta w BLPaczka, aby korzystać z wtyczki? =

Tak, wymagane jest darmowe konto na [BLPaczka](https://blpaczka.com).



== Screenshots ==

1. Mapa z punktami.
2. Aktywacja wtyczki.
3. Konfiguracja wtyczki.
4. Konfiguracja sposób wysyłki.
5. Wycena przesyłki i generowanie etykiety.


== Changelog ==

= 1.0.0 =
* Pierwsza publiczna wersja pluginu.

= 1.0.1 =
* Poprawki bezpieczeństwa.

= 1.0.2 =
* Dodanie dokumentacji

= 1.0.3 =
* Naprawa mapy
* Dodanie wsparcia dla różnych typów linków (dodanie wp-api)
* Kosmetyczne zmiany

= 1.1.0 =
* Szablony paczek
* Poprawa mapy dla Paczkomat Eco
* Poprawa rozdzielania adresów zamówień
* Drobne poprawki

= 1.1.1 =
* Możliwość wyłączenia mapy dla wybranych przewoźników

= 1.2.0 =
* Dodanie obsługi Flexible Shipping
* Drobne poprawki

= 1.2.1 =
* Umożliwienie działania wtyczki z wyłączonym polem "Dostawa na inny adres"

= 1.2.2 =
* Poprawki trybu sandbox

= 1.2.3 =
* Poprawka w wyświetlaniu mapy
* Poprawka zapisu zamówienia
* Zmiana endpointów API

= 1.2.4 =
* Poprawka w pobieraniu darmowej dostawy
* Poprawka w wyświetlaniu mapy

= 1.2.5 =
* Poprawka w wyświetlaniu przycisku do wyboru punktu odbioru
* Zmiana w walidacji wyboru punktu odbioru

= 1.2.6 =
* Poprawka w aktualizacji mapy w checkout z shortcode
* Poprawka w przekazywaniu do zamówienia kwoty pobrania

= 1.2.7 =
* Zmiana sekcji składania zamówienia
* Dodanie obsługi wielopaków
* Zmiana mechanizmu pobierania listy dostępnych kurierów
* Anulowanie przesyłki z poziomu sklepu
* Możliwość wygenerowania etykiety zwrotnej
* Możliwość zlecenia wysyłki zagranicznej
* Obsługa płaskiej stawki i dynamicznej wyceny

= 1.2.8 =
poprawka w composer dotycząca minimalnej wersji php

= 1.2.9 =
zmiana dotycząca kompatybilności z php 7.4

= 1.3 =
drobne poprawki z zarzadzaniu szablonami

= 1.3.1 =
zmiana w pobieraniu listy dostepnych kurierow

= 1.3.2 =
kompatybilność wsteczna woocommerce boxu składania zamówienia

= 1.3.3 =
zmiana w pobieraniu ustawien dynamicznej wyceny
zmiana w wyświetlaniu listy szablonów

= 1.3.4 =
zmiana w mechanizmie pobierania ustawień
poprawienie responsywności formularza składania zamówienia
poprawki zgłoszonych błędów

= 1.3.5 =
fix pobierania listy kurierow dla niezautoryzowanego uzytkownika

= 1.3.6 =
fix pobierania listy kurierow dla niezautoryzowanego uzytkownika

= 1.3.7 =
* Porządki w komponencie wyboru punktu odbioru w blokowym checkoucie
* Poprawka wersjonowania plików JS/CSS (cache przeglądarki), porządki w integracji z blokowym checkoutem
* Wymagana wersja PHP: 7.4 (zgodnie z wymaganiami zależności od 1.3.6)

= 1.3.8 =
* Poprawka: wybór punktu odbioru - po zmianie dostawy lub adresu klient jest proszony o ponowny wybór punktu
* Poprawka: wyświetlanie mapy punktów odbioru, w tym dla przesyłek zagranicznych
* Poprawka: wyświetlanie stawek dostawy w checkoucie

== English ==

BLPaczka is a WooCommerce plugin integrating with BLPaczka, offering a wide selection of carriers and shipping points for easy shipment management.

== Description ==

**BLPaczka**

The BLPaczka plugin for WooCommerce allows for shipment pricing and courier ordering directly from the WooCommerce admin panel. Thanks to its intuitive interface, managing shipments has never been easier.

Benefits of using BLPaczka:
- Automatic shipment pricing and shipping label generation.
- Wide selection of carriers and shipping points.
- Access to order and shipment history.
- Intuitive map of pick-up and drop-off points.
- Simple integration and configuration process.

To use the plugin, create a free account at [BLPaczka](https://blpaczka.com).

== Installation ==

To install the BLPaczka plugin in your WooCommerce store:

1. Download the plugin from WordPress.org.
2. In the WordPress admin panel, go to "Plugins" > "Add New", then select the downloaded ZIP file.
3. Install and activate the plugin.
4. Go to WooCommerce > Settings > BLPaczka to configure the plugin.
5. Generate API keys at BLPaczka and fill in the plugin settings.

If you have any questions, contact us through the [Contact Form](https://blpaczka.com/contact).

== Frequently Asked Questions ==
= Do I need a BLPaczka account to use the plugin? =

Yes, a free account at [BLPaczka](https://blpaczka.com) is required.

== Screenshots ==

1. Map with PUDO points.
2. Activation of the plugin.
3. Plugin configuration.
4. Shipment configuration.
5. Creating shipment and label generating.

== Changelog ==

= 1.0.0 =
* First public version of the plugin.

= 1.0.1 =
* Security fixes

= 1.0.2 =
* Adding PDF instruction

= 1.0.3 =
* Map fix
* Added support for different types of links (added wp-api)
* Cosmetic changes

= 1.1.0 =
* Package templates
* Map improvement for Paczkomat Eco
* Improved order address separation
* Minor fixes

= 1.1.1 =
* Turning off the map for selected couriers

= 1.2.0 =
* Integrated Flexible Shipping plugin
* Minor fixes

= 1.2.1 =
* Fix the error when checkbox "Ship to another location" is not showed

= 1.2.2 =
* Sandbox mode fix

= 1.2.3 =
* Map display fix
* Order saving fix
* API endpoints change

= 1.2.4 =
* Fix in retrieving free shipping
* Map display fix

= 1.2.5 =
* Fix in displaying the pickup point selection button
* Change in pickup point selection validation

= 1.2.6 =
* Fix in refreshing the map on the shortcode checkout
* Fix in passing the cash on delivery amount to the order

= 1.2.7 =
* Changed order placement section
* Added multi-package support
* Changed the mechanism for retrieving available couriers
* Shipment cancellation from the store
* Return label generation
* International shipping orders
* Flat rate and dynamic pricing support

= 1.2.8 =
* Composer fix for the minimum PHP version

= 1.2.9 =
* PHP 7.4 compatibility change

= 1.3 =
* Minor fixes in template management

= 1.3.1 =
* Change in retrieving available couriers

= 1.3.2 =
* Backward compatibility of the WooCommerce order placement box

= 1.3.3 =
* Change in retrieving dynamic pricing settings
* Change in displaying the template list

= 1.3.4 =
* Change in the settings retrieval mechanism
* Improved responsiveness of the order placement form
* Fixes for reported bugs

= 1.3.5 =
* Fix in retrieving the courier list for unauthorized users

= 1.3.6 =
* Fix in retrieving the courier list for unauthorized users

= 1.3.7 =
* Cleanup of the pickup point selector component in block checkout
* JS/CSS asset versioning fix (browser cache), block checkout integration cleanup
* Required PHP version: 7.4 (required by dependencies since 1.3.6)

= 1.3.8 =
* Fix: pickup point selection - after the delivery method or address changes, the customer is asked to choose a point again
* Fix: pickup point map display, including international shipments
* Fix: delivery rates display at checkout
