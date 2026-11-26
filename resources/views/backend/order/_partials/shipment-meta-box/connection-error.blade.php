@php use BLPaczka\BLPaczkaWoocommerce\Helpers\BLPaczkaHelper; @endphp
<div class="blpaczka-order-metabox__connection-error">
    <div class="blpaczka-order-metabox__connection-error__icon">
        <img src="{{ BLPaczkaHelper::assetUrl('img/connection-error.png') }}"/>
    </div>
    <div class="blpaczka-order-metabox__connection-error__description">
        <h3>Błąd połączenia z Base Courier :-(</h3>
        <p>
            Wystąpił błąd podczas pobierania informacji o koncie w Base Courier.
        </p>
        <p>
            Prosimy zweryfikować poprawność wprowadzonego klucza API.
        </p>
        <p>
            Jeżeli pomimo prawidłowego wprowadzenia klucza problem dalej występuje, prosimy o kontakt z nami:
            <a href="mailto:info@blpaczka.com">info@blpaczka.com</a>.
        </p>
    </div>
</div>