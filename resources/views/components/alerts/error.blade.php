<div class="blpaczka__components__alert blpaczka__components__alert--error">
    <div class="blpaczka__components__alert__content">
        <div class="blpaczka__components__alert__content__icon"></div>
        <div class="blpaczka__components__alert__content__message">
            <strong>Wystąpił błąd</strong>:
            <p>
                {!! $message !!}
            </p>
        </div>
    </div>
</div>

@if (!empty($details))
    <div class="blpaczka__components__alert__details">
        <div class="blpaczka__components__alert__details__title">Szczegóły:</div>
        <div class="blpaczka__components__alert__details__content">
            <ul class="blpaczka__components__alert__details__content__details">
                @foreach($details as $detailItem)
                    <li class="blpaczka__components__alert__details__content__details__item">
                        <strong>{{ $detailItem['fieldName'] }}</strong>:
                        <ul class="blpaczka__components__alert__details__content__details__item__fields">
                            @foreach($detailItem['fieldValue'] as $detailItemField)
                                <li class="blpaczka__components__alert__details__content__details__item__fields_item">
                                    <i>{{ $detailItemField }}</i>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
@endif