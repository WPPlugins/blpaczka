@php use BLPaczka\BLPaczkaWoocommerce\Enums\PackageTypesEnum;use BLPaczka\BLPaczkaWoocommerce\Facades\CouriersFacade;use BLPaczka\BLPaczkaWoocommerce\Facades\SettingsFacade;use BLPaczka\BLPaczkaWoocommerce\Helpers\BLPaczkaHelper; @endphp
<div id="blpaczka-shipment-order-meta-box" class="blpaczka-order-metabox__shipment_form">
    <input type="hidden" name="shopOrderId" value="{{ $shopOrderDto->getShopOrderId() }}"/>

    <template id="blpaczka-html-template-modal-place-order-shipment-order-meta-box">
        <div class="blpaczka-order-metabox__shipment_form__place_order_modal">
            <div class="blpaczka-order-metabox__shipment_form__place_order_modal__icon">
                <img src="{!! BLPaczkaHelper::assetUrl('img/blpaczka-loader.gif') !!}" alt=""/>
            </div>
            <div class="blpaczka-order-metabox__shipment_form__place_order_modal__description">
                Trwa składanie zamówienia...
            </div>
        </div>
    </template>

    <div class="blpaczka-order-metabox__shipment_form__section">
        <div class="blpaczka-order-metabox__shipment_form__section__title">
            Przesyłka
        </div>

        <div class="blpaczka-order-metabox__shipment_form__section__sub">
            <div class="blpaczka-order-metabox__shipment_form__section__sub__content">
                <div class="blpaczka-order-metabox__shipment_form__section__sub__content__package_template">
                    <div class="blpaczka-order-metabox__form_col">
                        <label for="blpaczka-template-package">Wybierz szablon</label>
                        <select id="blpaczka-template-package" class="wp-enhanced-select" name="template_select"
                                @if (!empty($packagesTemplates)) data-templates="{{ json_encode($packagesTemplates) }}" @endif >
                            @if (!empty($packagesTemplates))
                                <option value="">Domyślnie</option>
                                @foreach($packagesTemplates as $slug => $template)
                                    <option value="{{ $slug }}">{{ $template['Nazwa szablonu'] ?? $slug }}</option>
                                @endforeach
                            @else
                                <option value="">Brak stworzonych szablonów</option>
                            @endif
                        </select>
                    </div>
                </div>

                <div class="blpaczka-order-metabox__shipment_form__section__sub__content__courier_code">
                    <div class="blpaczka-order-metabox__form_col">
                        <label for="courier_code">Kurier</label>
                        @if (
	                            $shopOrderDto->getShippingSettings()['blpaczka_settings_courier'] &&
	                            'dowolny' !== $shopOrderDto->getShippingSettings()['blpaczka_settings_courier']
	                        )
                            <input type="text" class="form-control" id="courier_code" data-is-valuated-field="true"
                                   name="CourierSearch.courier_code"
                                   value="{{ $shopOrderDto->getShippingSettings()['blpaczka_settings_courier'] }}"
                                   readonly
                        @else
                            <select id="courier_code" data-is-valuated-field="true"
                                    name="CourierSearch.courier_code">
                                <option value="">Dowolny</option>
                                @foreach(CouriersFacade::getAllAvailableCouriersFromBLPaczka() as $courierCode => $courierName)
                                    <option value="{{ $courierCode }}"
                                            @if ($courierCode === SettingsFacade::get('blpaczka_package_courier')) selected @endif
                                    >{{ $courierName }}</option>
                              @endforeach
                            </select>
                        @endif
                    </div>
                </div>


            </div>
        </div>

        <div class="blpaczka-order-metabox__shipment_form__section__sub">
            <div class="blpaczka-order-metabox__shipment_form__section__sub__content">
                <div class="blpaczka-order-metabox__shipment_form__section__sub__title">
                    Rodzaj przesyłki
                </div>

                <div class="blpaczka-order-metabox__shipment_form__section__sub__content__package_types">
                    @foreach (PackageTypesEnum::values() as $packageTypeEnum)
                        <div class="blpaczka-order-metabox__shipment_form__section__sub__content__package_types__item">
                            <label for="blpaczka_package_type_{{ $packageTypeEnum->getValue() }}">
                                <img src="{{ $packageTypeEnum->iconUrl() }}" alt="{{ $packageTypeEnum->label() }}"/>
                                {{ $packageTypeEnum->label() }}
                            </label>
                            <input id="blpaczka_package_type_{{ $packageTypeEnum->getValue() }}"
                                   type="radio"
                                   data-is-valuated-field="true"
                                   name="CourierSearch.type" value="{{ $packageTypeEnum->getValue() }}"
                                   @if (true === $loop->first)
                                       checked="checked"
                                    @endif
                            >
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="blpaczka-order-metabox__shipment_form__section__sub">
            <div class="blpaczka-order-metabox__shipment_form__section__sub__content">
                <div class="blpaczka-order-metabox__shipment_form__section__sub__title">
                    Parametry paczki
                </div>

                <div class="blpaczka-order-metabox__shipment_form__section__sub__content__package_params">
                    <div class="blpaczka-order-metabox__shipment_form__section__sub__content__package_params__item blpaczka-order-metabox__form_col">
                        <label for="weight">Waga:</label>
                        <div class="blpaczka-order-metabox__form_col__input_group">
                            <input type="number" id="weight" name="CourierSearch.weight"
                                   min="0"
                                   step="0.01" value="{{ (SettingsFacade::get( 'blpaczka_package_weight' )) }}"
                                   required>
                            <span class="blpaczka-order-metabox__form_col__input_group__unit">kg</span>
                        </div>
                    </div>
                    <div class="blpaczka-order-metabox__shipment_form__section__sub__content__package_params__item blpaczka-order-metabox__form_col">
                        <label for="side_x">Długość:</label>
                        <div class="blpaczka-order-metabox__form_col__input_group">
                            <input type="number" id="side_x" name="CourierSearch.side_x"
                                   min="0"
                                   value="{{ (SettingsFacade::get( 'blpaczka_package_length' )) }}"
                                   required>
                            <span class="blpaczka-order-metabox__form_col__input_group__unit">cm</span>
                        </div>
                    </div>
                    <div class="blpaczka-order-metabox__shipment_form__section__sub__content__package_params__item blpaczka-order-metabox__form_col">
                        <label for="side_y">Szerokość:</label>
                        <div class="blpaczka-order-metabox__form_col__input_group">
                            <input type="number" id="side_y" name="CourierSearch.side_y"
                                   min="0"
                                   value="{{ SettingsFacade::get('blpaczka_package_width') }}"
                                   required>
                            <span class="blpaczka-order-metabox__form_col__input_group__unit">cm</span>
                        </div>
                    </div>
                    <div class="blpaczka-order-metabox__shipment_form__section__sub__content__package_params__item blpaczka-order-metabox__form_col">
                        <label for="side_z">Wysokość:</label>
                        <div class="blpaczka-order-metabox__form_col__input_group">
                            <input type="number" id="side_z" name="CourierSearch.side_z"
                                   min="0"
                                   value="{{ SettingsFacade::get('blpaczka_package_height') }}"
                                   required>
                            <span class="blpaczka-order-metabox__form_col__input_group__unit">cm</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <template id="blpaczka-html-template-additional-packages-shipment-order-meta-box">
            <div class="blpaczka-order-metabox__shipment_form__section__sub__content__package_params">
                <div class="blpaczka-order-metabox__shipment_form__section__sub__content__package_params__item blpaczka-order-metabox__form_col">
                    <label for="SearchParcel_%%indexNumber%%_.weight">Waga:</label>
                    <div class="blpaczka-order-metabox__form_col__input_group">
                        <input type="number" id="SearchParcel_%%indexNumber%%_weight"
                               name="SearchParcel.%%indexNumber%%.weight"
                               min="0"
                               step="0.01"
                               data-is-valuated-field="true"
                               value=""
                               required>
                        <span class="blpaczka-order-metabox__form_col__input_group__unit">kg</span>
                    </div>
                </div>
                <div class="blpaczka-order-metabox__shipment_form__section__sub__content__package_params__item blpaczka-order-metabox__form_col">
                    <label for="SearchParcel_%%indexNumber%%_.side_x">Długość:</label>
                    <div class="blpaczka-order-metabox__form_col__input_group">
                        <input type="number" id="SearchParcel_%%indexNumber%%_.side_x"
                               name="SearchParcel.%%indexNumber%%.side_x"
                               min="0"
                               value=""
                               data-is-valuated-field="true"
                               required>
                        <span class="blpaczka-order-metabox__form_col__input_group__unit">cm</span>
                    </div>
                </div>
                <div class="blpaczka-order-metabox__shipment_form__section__sub__content__package_params__item blpaczka-order-metabox__form_col">
                    <label for="SearchParcel_%%indexNumber%%_.side_y">Szerokość:</label>
                    <div class="blpaczka-order-metabox__form_col__input_group">
                        <input type="number" id="SearchParcel_%%indexNumber%%_.side_y"
                               name="SearchParcel.%%indexNumber%%.side_y"
                               min="0"
                               value=""
                               data-is-valuated-field="true"
                               required>
                        <span class="blpaczka-order-metabox__form_col__input_group__unit">cm</span>
                    </div>
                </div>
                <div class="blpaczka-order-metabox__shipment_form__section__sub__content__package_params__item blpaczka-order-metabox__form_col">
                    <label for="SearchParcel_%%indexNumber%%_.side_z">Wysokość:</label>
                    <div class="blpaczka-order-metabox__form_col__input_group">
                        <input type="number" id="SearchParcel_%%indexNumber%%_.side_z"
                               name="SearchParcel.%%indexNumber%%.side_z"
                               min="0"
                               value=""
                               data-is-valuated-field="true"
                               required>
                        <span class="blpaczka-order-metabox__form_col__input_group__unit">cm</span>
                    </div>
                </div>
            </div>
        </template>

        <div class="blpaczka-order-metabox__shipment_form__section__sub">
            <div class="blpaczka-order-metabox__shipment_form__section__sub__content">
                <div id="blpaczka-additional-packages-shipment-order-meta-box"
                     class="metabox__shipment_form__section__sub__content__package_params_additional"></div>
                <div class="blpaczka-order-metabox__shipment_form__section__sub__content__package_params_buttons">
                    <button id="blpaczka-add-package-btn" type="button"
                            class="blpaczka__buttons">
                        Dodaj kolejną paczkę
                    </button>
                    <button type="button"
                            id="blpaczka-delete-package-btn"
                            class="blpaczka__buttons blpaczka__buttons--red blpaczka-order-metabox__shipment_form__section__sub__content__package_params_buttons__delete">
                        Usuń paczkę z zamówienia
                    </button>
                </div>
            </div>
        </div>

        <div class="blpaczka-order-metabox__shipment_form__section__sub">
            <div class="blpaczka-order-metabox__shipment_form__section__sub__title">
                Zawartość
            </div>
            <div class="blpaczka-order-metabox__shipment_form__section__sub__content">
                <div class="blpaczka-order-metabox__form_col">
                    <input type="text" class="form-control" id="blpaczka_package_content"
                           name="Cart.0.Order.package_content" min="0"
                           value="{{ (SettingsFacade::get( 'blpaczka_package_content' ) ?: ('Zamówienie: #'.$shopOrderDto->getShopOrderId())) }}
                                " required/>
                </div>
            </div>
        </div>
    </div>

    <div class="blpaczka-order-metabox__shipment_form__section">
        <div class="blpaczka-order-metabox__shipment_form__section__title">
            Usługi
        </div>
        <div class="blpaczka-order-metabox__shipment_form__section__sub">
            <div class="blpaczka-order-metabox__shipment_form__section__sub__content">
                <div class="blpaczka-order-metabox__shipment_form__section__sub__content__services">
                    <div class="blpaczka-order-metabox__shipment_form__section__sub__content__services__item_form">
                        <div class="blpaczka-order-metabox__form_col">
                            <label for="orderSum">Ubezpieczenie:</label>
                            <div class="blpaczka-order-metabox__form_col__input_group">
                                <input type="text" id="orderSum" name="CourierSearch.cover"
                                       min="0"
                                       data-is-valuated-field="true"
                                       value="{{ $shopOrderDto->getInsuranceAmount() }}"
                                       required>
                                <span class="blpaczka-order-metabox__form_col__input_group__unit">zł</span>
                            </div>
                        </div>
                        <div class="blpaczka-order-metabox__form_col">
                            <label for="uptake">Pobranie:</label>
                            <div class="blpaczka-order-metabox__form_col__input_group">
                                <input type="number" id="uptake" name="CourierSearch.uptake"
                                       min="0"
                                       @if (true === $shopOrderDto->getIsCodPayment())
                                           value="{{ $shopOrderDto->getOrderTotal() }}"
                                       required="required"
                                       data-is-valuated-field="true"
                                        @endif
                                >
                                <span class="blpaczka-order-metabox__form_col__input_group__unit">zł</span>
                            </div>
                        </div>
                    </div>
                    <div class="blpaczka-order-metabox__shipment_form__section__sub__content__services__other">
                        <div class="blpaczka-order-metabox__shipment_form__section__sub__content__services__other__item">
                            <div class="blpaczka-order-metabox__form_col blpaczka-order-metabox__form_col--checkbox">
                                <input type="hidden" name="CourierSearch.sortable" value="false">
                                <input class="form-check-input" type="checkbox" id="sortable"
                                       data-is-valuated-field="true"
                                       name="CourierSearch.sortable" {{ ( SettingsFacade::get( 'blpaczka_package_sortable' ) === 'yes' ? 'checked' : '' ) }}
                                >
                                <label for="sortable">Sortowalne:</label>
                            </div>
                        </div>

                        <div class="blpaczka-order-metabox__shipment_form__section__sub__content__services__other__item">
                            <div class="blpaczka-order-metabox__form_col blpaczka-order-metabox__form_col--checkbox">
                                <input type="hidden" name="CourierSearch.no_pickup" value="false">
                                <input class="form-check-input" type="checkbox" id="no_pickup"
                                       name="CourierSearch.no_pickup" {{ ( SettingsFacade::get( 'blpaczka_package_no_pickup' ) === 'yes' ? 'checked' : '' ) }}
                                >
                                <label for="no_pickup">Bez
                                    podjazdu kuriera:</label>
                            </div>

                            <div id="blpaczka_pickup_data">
                                <div class="blpaczka-order-metabox__form_col">
                                    <label for="pickup_date">Dzień przyjazdu kuriera:</label>
                                    <input class="form-date-input" type="date" id="pickup_date"
                                           name="Cart.0.Order.pickup_date"
                                           value="{{ (gmdate( 'Y-m-d', strtotime( '+ 1 day' ) )) }}"
                                    >
                                </div>

                                <div class="blpaczka-order-metabox__form_col">
                                    <label for="pickup_ready_time">Godzina przyjazdu OD:</label>
                                    <input class="form-control" type="time" id="pickup_ready_time"
                                           name="pickup_ready_time"
                                           value="{{ (SettingsFacade::get( 'blpaczka_package_pickup_ready_time' ) ?: '') }}"
                                    >
                                </div>
                                <div class="blpaczka-order-metabox__form_col">
                                    <label for="pickup_close_time">Godzina przyjazdu DO:</label>
                                    <input class="form-control" type="time" id="pickup_close_time"
                                           name="pickup_close_time"
                                           value="{{ (SettingsFacade::get( 'blpaczka_package_pickup_close_time' ) ?: '') }}"
                                    >
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="blpaczka-order-metabox__shipment_form__section blpaczka-order-metabox__shipment_form__section--two_columns">
        <div class="blpaczka-order-metabox__shipment_form__section--two_columns__col">
            <div class="blpaczka-order-metabox__shipment_form__section__title">
                Nadawca
            </div>
            <div class="blpaczka-order-metabox__shipment_form__section__sub">
                <div class="blpaczka-order-metabox__shipment_form__section__sub__content">
                    <div class="blpaczka-order-metabox__shipment_form__section__sub__content__sender">
                        <div class="blpaczka-order-metabox__form_col">
                            <label for="sender_name">Nazwa
                                nadawcy:</label>
                            <input type="text" class="form-control" id="sender_name" name="Cart.0.Order.name"
                                   value="{{ (SettingsFacade::get( 'blpaczka_sender_name' )) }}"
                                   data-key="company_name"
                                   required>
                        </div>

                        <div class="blpaczka-order-metabox__form_col">
                            <label for="sender_company">Nazwa
                                firmy:</label>
                            <input type="text" class="form-control" id="sender_company"
                                   name="Cart.0.Order.vat_company"
                                   value="{{ (SettingsFacade::get( 'blpaczka_sender_company' )) }}">
                        </div>

                        <div class="blpaczka-order-metabox__form_col">
                            <label for="sender_email"
                                   class="col-sm-4 col-form-label blpaczka-input-label col-form-label blpaczka-input-label-sm">Adres
                                email:</label>
                            <input type="email" class="form-control" id="sender_email" name="Cart.0.Order.email"
                                   value="{{ (SettingsFacade::get( 'blpaczka_sender_email' )) }}" required>
                        </div>

                        <div class="blpaczka-order-metabox__form_col">
                            <label for="sender_street"
                                   class="col-sm-4 col-form-label blpaczka-input-label col-form-label blpaczka-input-label-sm">Ulica:</label>
                            <input type="text" class="form-control" id="sender_street" name="Cart.0.Order.street"
                                   value="{{ (SettingsFacade::get( 'blpaczka_sender_street' )) }}" required>
                        </div>

                        <div class="blpaczka-order-metabox__form_col">
                            <label for="sender_house_no"
                            >Numer
                                domu:</label>
                            <input type="text" class="form-control" id="sender_house_no"
                                   name="Cart.0.Order.house_no"
                                   value="{{ (SettingsFacade::get( 'blpaczka_sender_house_no' )) }}" required>
                        </div>

                        <div class="blpaczka-order-metabox__form_col">
                            <label for="sender_locum_no"
                            >Numer
                                mieszkania:</label>
                            <input type="text" class="form-control" id="sender_locum_no"
                                   name="Cart.0.Order.locum_no"
                                   value="{{ (SettingsFacade::get( 'blpaczka_sender_locum_no' )) }}">
                        </div>

                        <div class="blpaczka-order-metabox__form_col">
                            <label for="sender_postal"
                            >Kod
                                pocztowy:</label>
                            <input type="text" class="form-control" id="sender_postal" name="Cart.0.Order.postal"
                                   value="{{ (SettingsFacade::get( 'blpaczka_sender_postal' )) }}" required>
                        </div>

                        <div class="blpaczka-order-metabox__form_col">
                            <label for="sender_city"
                            >Miasto:</label>
                            <input type="text" class="form-control" id="sender_city" name="Cart.0.Order.city"
                                   value="{{ (SettingsFacade::get( 'blpaczka_sender_city' )) }}"
                                   required>
                        </div>

                        <div class="blpaczka-order-metabox__form_col">
                            <label for="sender_phone"
                            >Nr.
                                telefonu:</label>
                            <input type="text" class="form-control" id="sender_phone" name="Cart.0.Order.phone"
                                   value="{{ (SettingsFacade::get( 'blpaczka_sender_phone' )) }}"
                                   required>
                        </div>

                        <div class="blpaczka-order-metabox__form_col" {{ ( true === $shopOrderDto->getIsCodPayment() ? '' : 'style="display:none;"' ) }}>
                            <label for="sender_account">
                                Nr konta:
                            </label>
                            <input type="text" class="form-control" id="sender_account" name="Cart.0.Order.account"
                                   value="{{ (SettingsFacade::get('blpaczka_sender_account')) }}">
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="blpaczka-order-metabox__shipment_form__section--two_columns__col">
            <div class="blpaczka-order-metabox__shipment_form__section__title">
                Odbiorca
            </div>
            <div class="blpaczka-order-metabox__shipment_form__section__sub">
                <div class="blpaczka-order-metabox__shipment_form__section__sub__content">
                    <div class="blpaczka-order-metabox__shipment_form__section__sub__content__sender">

                        <div class=" blpaczka-order-metabox__form_col">
                            <label for="taker_name"
                            >Nazwa
                                odbiorcy:</label>
                            <input type="text" class="form-control" id="taker_name" name="Cart.0.Order.taker_name"
                                   value="{{ ($shopOrderDto->getShippingAddress()->getFirstName() . ' ' . $shopOrderDto->getShippingAddress()->getLastName()) }}"
                                   required>
                        </div>

                        <div class=" blpaczka-order-metabox__form_col">
                            <label for="taker_company"
                            >Nazwa firmy:</label>
                            <input type="text" class="form-control" id="taker_company"
                                   name="Cart.0.Order.taker_vat_company"
                                   value="{{ ($shopOrderDto->getShippingAddress()->getCompanyName()) ?: '&nbsp;' }}">
                        </div>

                        <div class=" blpaczka-order-metabox__form_col">
                            <label for="taker_phone">Nr.
                                telefonu:</label>
                            <input type="text" class="form-control" id="taker_phone" name="Cart.0.Order.taker_phone"
                                   value="{{ (str_replace(' ', '', $shopOrderDto->getShippingAddress()->getPhone())) }}"
                                   required>
                        </div>

                        <div class=" blpaczka-order-metabox__form_col">
                            <label for="taker_email"
                                   class="col-sm-4 col-form-label blpaczka-input-label col-form-label blpaczka-input-label-sm">Adres
                                email:</label>
                            <input type="text" class="form-control" id="taker_email" name="Cart.0.Order.taker_email"
                                   value="{{ ($shopOrderDto->getShippingAddress()->getEmail()) }}">
                        </div>

                        <div class=" blpaczka-order-metabox__form_col">
                            <label for="receiver_point">Punkt
                                odbioru:</label>
                            <input type="text" class="form-control" id="receiver_point"
                                   name="Cart.0.Order.taker_point"
                                   value="{{ ( $shopOrderDto->getBlPaczkaOrderParams()['blpaczka_selected_point'] ?: '' ) }}">
                        </div>

                        <div class=" blpaczka-order-metabox__form_col">
                            <label>Sprawdź,
                                czy adres jest poprawnie rozdzielony:</label>
                            <p>{{ ( $shopOrderDto->getShippingAddress()->getAddress() . ' ' . $shopOrderDto->getShippingAddress()->getAddress2() ) }}
                                .</p>
                        </div>

                        <div class=" blpaczka-order-metabox__form_col">
                            <label for="receiver_street">Ulica:</label>
                            <input type="text" class="form-control" id="receiver_street"
                                   name="Cart.0.Order.taker_street"
                                   value="{{ $shopOrderDto->getShippingAddress()->getParsedAddress()['street'] }}"
                                   required>
                        </div>

                        <div class=" blpaczka-order-metabox__form_col">
                            <label for="receiver_house_no">Numer
                                domu:</label>
                            <input type="text" class="form-control" id="receiver_house_no"
                                   name="Cart.0.Order.taker_house_no"
                                   value="{{ $shopOrderDto->getShippingAddress()->getParsedAddress()['houseNumber'] }}"
                                   required>
                        </div>

                        <div class=" blpaczka-order-metabox__form_col">
                            <label for="receiver_apartment_no">Numer
                                lokalu:</label>
                            <input type="text" class="form-control" id="receiver_apartment_no"
                                   name="Cart.0.Order.taker_locum_no"
                                   value="{{ $shopOrderDto->getShippingAddress()->getParsedAddress()['apartmentNumber'] }}">
                        </div>

                        <div class=" blpaczka-order-metabox__form_col">
                            <label for="receiver_postal">Kod
                                pocztowy:</label>
                            <input type="text" class="form-control" id="receiver_postal"
                                   name="Cart.0.Order.taker_postal"
                                   value="{{ ($shopOrderDto->getShippingAddress()->getPostCode()) }}" required>
                        </div>

                        <div class=" blpaczka-order-metabox__form_col">
                            <label for="taker_city">Miasto:</label>
                            <input type="text" class="form-control" id="taker_city"
                                   name="Cart.0.Order.taker_city"
                                   value="{{ ($shopOrderDto->getShippingAddress()->getCity()) }}" required>
                        </div>

                        <div class=" blpaczka-order-metabox__form_col">
                            <label for="taker_country">Kraj:</label>

                            <select id="taker_country" name="CourierSearch.country_code">
                                @foreach($countriesList as $continentName => $countries)
                                    <optgroup label="{{ $continentName }}">
                                        @foreach($countries as $countryCode => $countryName)
                                            <option
                                                    value="{{ $countryCode }}"
                                                    @if ($shopOrderDto->getShippingAddress()->getCountry() === $countryCode) selected="selected" @endif
                                            >{{ $countryName }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>


    <template id="blpaczka-html-template-valuated-courier-shipment-order-meta-box">
        <label for="blpaczka_calulated_curier_%%curier_id%%"
               data-courier-price-netto="%%curier_price_netto%%"
               data-courier-price-brutto="%%curier_price_brutto%%"
               class="blpaczka-order-metabox__shipment_form__section__sub__content__couriers__item">
            <div class="blpaczka-order-metabox__shipment_form__section__sub__content__couriers__item__logo">
                <img src="%%curier_logo%%"
                     alt=""/>
            </div>
            <div class="blpaczka-order-metabox__shipment_form__section__sub__content__couriers__item__name">
                %%curier_name%%
            </div>
            <div class="blpaczka-order-metabox__shipment_form__section__sub__content__couriers__item__prices">
                <span class="blpaczka-order-metabox__shipment_form__section__sub__content__couriers__item__prices__netto">%%curier_price_netto%% zł netto</span>
                <span class="blpaczka-order-metabox__shipment_form__section__sub__content__couriers__item__prices__burtto">(%%curier_price_brutto%% zł brutto)</span>
            </div>
            <input id="blpaczka_calulated_curier_%%curier_id%%" type="radio" name="courier_code"
                   value="%%curier_code%%"/>
        </label>
    </template>

    <template id="blpaczka-html-template-not-valuated-courier-shipment-order-meta-box">
        @include ("components.alerts.info", ['message' => 'Wypełnij wszystkie wymagane pola, aby zobaczyć dostępne oferty kuriera.'])
    </template>

    <div class="blpaczka-order-metabox__shipment_form__section">
        <div class="blpaczka-order-metabox__shipment_form__section__title">
            Kurier
        </div>
        <div class="blpaczka-order-metabox__shipment_form__section__sub">
            <div class="blpaczka-order-metabox__shipment_form__section__sub__content">
                <div id="blpaczka-order-metabox__shipment_form-valuated-couriers"
                     class="blpaczka-order-metabox__shipment_form__section__sub__content__couriers"></div>
                <div class="blpaczka-order-metabox__shipment_form__section__sub__content__calculate">
                    <button id="blpaczka-valuation-btn" type="button"
                            class="blpaczka__buttons">
                        Wyceń zamówienie
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="blpaczka-order-metabox__shipment_form__section">
        <div class="blpaczka-order-metabox__shipment_form__section__title">
            Płatność
        </div>

        <div class="blpaczka-order-metabox__shipment_form__section__sub">
            <div class="blpaczka-order-metabox__shipment_form__section__sub__content">
                <div class="blpaczka-order-metabox__shipment_form__section__sub__content__package_template">
                    <div class="blpaczka-order-metabox__form_col">
                        <label for="payment">Wybierz sposób płatności</label>
                        <select id="payment" name="CartOrder.payment" required>
                            <option value="bank"
                                    @if ('bank' === SettingsFacade::get('blpaczka_package_payment')) selected="selected" @endif>
                                Skarbonka
                            </option>
                            <option value="pay_later"
                                    @if ('pay_later' === SettingsFacade::get('blpaczka_package_payment')) selected="selected" @endif>
                                Płatność odroczona
                            </option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="blpaczka-order-metabox__shipment_form__section">
        <div class="blpaczka-order-metabox__shipment_form__section__title">
            Podsumowanie
        </div>

        <div class="blpaczka-order-metabox__shipment_form__section__sub blpaczka-order-metabox__shipment_form__section--two_columns"
             style="align-items: center">
            <div class="blpaczka-order-metabox__shipment_form__section--two_columns__col">
                <div class="blpaczka-order-metabox__shipment_form__section__sub">
                    <div class="blpaczka-order-metabox__shipment_form__section__sub__content">
                        <div class="blpaczka-order-metabox__shipment_form__section__sub__content__price_summary">
                            <div class="blpaczka-order-metabox__shipment_form__section__sub__content__price_summary__netto">
                                Kwota netto: <span
                                        class="blpaczka-order-metabox__shipment_form__section__sub__content__price_summary__netto__price">0.00 zł</span>
                            </div>
                            <div class="blpaczka-order-metabox__shipment_form__section__sub__content__price_summary__brutto">
                                Razem do zapłaty:
                                <span class="blpaczka-order-metabox__shipment_form__section__sub__content__price_summary__brutto__price">0.00 zł</span>
                            </div>
                            <span class="blpaczka-order-metabox__shipment_form__section__sub__content__price_summary__price_text">(Kwota z VAT)</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="blpaczka-order-metabox__shipment_form__section--two_columns__col">
                <div class="blpaczka-order-metabox__shipment_form__section__sub">
                    <div class="blpaczka-order-metabox__shipment_form__section__sub__content">
                        <div class="blpaczka-order-metabox__shipment_form__section__sub__content__buttons_summary">
                            <button type="button"
                                    id="blpaczka-place-order-btn"
                                    class="blpaczka-order-metabox__shipment_form__section__sub__content__buttons_summary__order_button">
                                Złóż zamówienie
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>