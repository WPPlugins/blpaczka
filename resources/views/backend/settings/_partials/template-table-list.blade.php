@php use BLPaczka\BLPaczkaWoocommerce\Helpers\BLPaczkaHelper; @endphp
@if (empty($templates) && empty($templates['list']))
    <div class="blpaczka__settings__template__table__empty">
        <div class="blpaczka__settings__template__table__empty__content">
            <div class="blpaczka__settings__template__table__empty__content__icon">
                <img src="{{ BLPaczkaHelper::assetUrl('img/empty-list.png') }}" alt=""/>
            </div>
            <div class="blpaczka__settings__template__table__empty__content__description">
                <h3>Brak zdefiniowanych szablonów</h3>
                <div class="blpaczka__settings__template__table__empty__content__description__short">
                    Nie posiadasz zdefiniowanych własnych szablonów. <br>
                    Kliknij poniżej, aby dodać pierwszy szablon.
                </div>
                <button class="add" type="button">Utwórz szablon</button>
            </div>
        </div>
    </div>

@else

    <table>
        <thead>
        @foreach($templates['header'] as $headerLabel)
            <th>{{ $headerLabel }}</th>
        @endforeach
        <th>Akcja</th>
        </thead>
        <tbody>
        @foreach($templates['list'] as $templateName => $templateItems)
            <tr>
                @foreach($templateItems as $templateItem)
                    <td>{{ $templateItem }}</td>
                @endforeach
                <td class="blpaczka__settings__template__table__td__actions">
                    <button type="button" class="blpaczka__buttons" data-edit-item="{{ $templateName }}">edytuj</button>
                    <button type="button" class="blpaczka__buttons blpaczka__buttons--red"
                            data-delete-item="{{ $templateName }}">usuń
                    </button>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

@endif