<div class="modal" id="driver-modal" role="dialog" aria-modal="true" aria-labelledby="driver-modal-title" hidden>
    <div class="modal__backdrop" data-close-modal></div>
    <div class="modal__dialog">
        <button type="button" class="modal__close" data-close-modal aria-label="Fechar">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
        </button>

        <h2 class="modal__title" id="driver-modal-title">Registo de motoristas // Angola</h2>

        <form id="driver-form" method="POST" action="{{ route('drivers.store') }}" novalidate>
            @csrf

            <div class="field" data-field="name">
                <label for="f-name"><span class="req">*</span> O teu nome</label>
                <input type="text" id="f-name" name="name" value="{{ old('name') }}" autocomplete="name" maxlength="120">
                <p class="field__error" data-error="name">{{ $errors->first('name') }}</p>
            </div>

            <div class="field" data-field="phone">
                <label for="f-phone"><span class="req">*</span> Número de telefone</label>
                <input type="tel" id="f-phone" name="phone" value="{{ old('phone', '+244') }}" autocomplete="tel" inputmode="tel" placeholder="+244">
                <p class="field__hint">+244 #########</p>
                <p class="field__error" data-error="phone">{{ $errors->first('phone') }}</p>
            </div>

            <fieldset class="field" data-field="has_license">
                <legend><span class="req">*</span> Tem carta de condução válida?</legend>
                <label class="option"><input type="radio" name="has_license" value="sim" @checked(old('has_license') === 'sim')><span>Sim</span></label>
                <label class="option"><input type="radio" name="has_license" value="nao" @checked(old('has_license') === 'nao')><span>Não</span></label>
                <p class="field__error" data-error="has_license">{{ $errors->first('has_license') }}</p>
            </fieldset>

            <fieldset class="field" data-field="vehicle_type">
                <legend><span class="req">*</span> Quero conduzir:</legend>
                <label class="option"><input type="radio" name="vehicle_type" value="carro" @checked(old('vehicle_type') === 'carro')><span>Carro</span></label>
                <label class="option"><input type="radio" name="vehicle_type" value="moto" @checked(old('vehicle_type') === 'moto')><span>Moto</span></label>
                <p class="field__error" data-error="vehicle_type">{{ $errors->first('vehicle_type') }}</p>
            </fieldset>

            <fieldset class="field" data-field="owns_vehicle">
                <legend><span class="req">*</span> Tem o seu próprio carro ou motorizada?</legend>
                <label class="option"><input type="radio" name="owns_vehicle" value="sim" @checked(old('owns_vehicle') === 'sim')><span>Sim</span></label>
                <label class="option"><input type="radio" name="owns_vehicle" value="nao" @checked(old('owns_vehicle') === 'nao')><span>Não</span></label>
                <p class="field__error" data-error="owns_vehicle">{{ $errors->first('owns_vehicle') }}</p>
            </fieldset>

            <div class="field" data-field="consent">
                <label class="option option--consent">
                    <span class="req">*</span>
                    <input type="checkbox" name="consent" value="1" @checked(old('consent'))>
                    <span>
                        <span class="consent__p">Ao enviar este formulário, dou o meu consentimento para o tratamento dos meus dados pessoais com a finalidade de gerir o meu pedido e de a eBoleia me contactar a esse respeito.</span>
                        <span class="consent__p">Para obter mais informações sobre o tratamento dos seus dados, consulte a nossa Política de Privacidade.</span>
                    </span>
                </label>
                <p class="field__error" data-error="consent">{{ $errors->first('consent') }}</p>
            </div>

            <p class="form__status" id="form-status" role="status" aria-live="polite"></p>

            <button type="submit" class="btn btn--primary btn--sm" id="form-submit">Enviar</button>
        </form>

        <div class="modal__success" id="form-success" hidden>
            <div class="modal__success-icon">✓</div>
            <h3>Registo recebido!</h3>
            <p>Obrigado por te juntares à eBoleia. Entraremos em contacto muito em breve.</p>
            <button type="button" class="btn btn--primary btn--sm" data-close-modal>Fechar</button>
        </div>
    </div>
</div>
