@extends('layouts.app')

@section('content')
<header class="header">
    <div class="container header__inner">
        <a href="{{ route('home') }}" class="header__logo" aria-label="eBoleia">
            <img src="{{ asset('images/logo.jpg') }}" alt="eBoleia — Transportes & Entregas" width="738" height="338">
        </a>
        <nav class="nav" aria-label="Principal">
            <a href="#motoristas" class="is-active">Motorista</a>
            <a href="#como-funciona">Como funciona</a>
            <a href="#parceiro">Parceiro</a>
            <a href="#brevemente">Passageiro</a>
            <a href="#brevemente">Entregas</a>
        </nav>
        <div class="header__actions">
            <span class="pill pill--soon">Brevemente</span>
            <button type="button" class="btn btn--accent btn--sm" data-open-modal>Preenche o formulário</button>
        </div>
    </div>
</header>

<main>
    @if (session('success'))
        <div class="flash" role="status">{{ session('success') }}</div>
    @endif

    {{-- HERO --}}
    <section class="hero" id="motoristas">
        <div class="hero__glow hero__glow--1"></div>
        <div class="hero__glow hero__glow--2"></div>
        <div class="container hero__inner">
            <div class="hero__text">
                <nav class="crumbs" aria-label="Localização"><a href="{{ route('home') }}">Início</a><span>/</span><strong>Motoristas</strong></nav>
                <span class="pill pill--light">🚀 Brevemente em Angola</span>
                <h1>Torna-te um motorista com a app <span class="hl">eBoleia</span></h1>
                <p class="lead">Levamos mais que encomendas, levamos confiança. Começa a ganhar nos teus próprios termos com transportes e entregas em Angola, com suporte próximo e uma app fácil de utilizar.</p>
                <p class="sub">Deixa os teus contactos e a nossa equipa vai ajudar-te a começar com a eBoleia. Em breve entraremos em contacto para te orientar.</p>

                <div class="hero__cta">
                    <button type="button" class="btn btn--accent" data-open-modal>Preenche o formulário</button>
                    <a href="#brevemente" class="btn btn--ghost">Baixa a app · Brevemente</a>
                </div>

                <div class="stores">
                    <span class="store" aria-disabled="true">
                        <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="2" width="12" height="20" rx="3"/><path d="M10 18h4"/></svg>
                        <span><small>Brevemente na</small>App Store</span>
                    </span>
                    <span class="store" aria-disabled="true">
                        <svg viewBox="0 0 24 24" width="26" height="26"><path fill="#34a853" d="M3.600 2.400c-.2.200-.3.600-.3 1v17.200c0 .4.100.8.300 1l9.600-9.600z"/><path fill="#fbbc04" d="M16.400 15.200l-3.200-3.200 3.200-3.200 3.900 2.200c1.100.6 1.100 1.600 0 2.200z"/><path fill="#ea4335" d="M16.400 15.200L13.200 12 3.600 21.600c.4.400 1 .4 1.700.1z"/><path fill="#4285f4" d="M16.400 8.800L5.300 2.300c-.7-.4-1.300-.3-1.700.1L13.200 12z"/></svg>
                        <span><small>Brevemente no</small>Google Play</span>
                    </span>
                </div>
            </div>

            <div class="hero__visual" aria-hidden="true">
                <div class="phone">
                    <div class="phone__notch"></div>
                    <div class="phone__screen">
                        <div class="phone__top"><span class="dot"></span> eBoleia</div>
                        <div class="map">
                            <svg viewBox="0 0 240 150" preserveAspectRatio="none"><path d="M10 130 C60 120 70 60 120 70 S190 30 230 20" fill="none" stroke="#f5a300" stroke-width="4" stroke-linecap="round" stroke-dasharray="2 9"/></svg>
                            <span class="pin pin--a"></span><span class="pin pin--b">📦</span>
                        </div>
                        <div class="ride">
                            <div class="ride__row"><strong>Entrega expresso</strong><span>~ 15 min</span></div>
                            <div class="ride__bar"><i></i></div>
                            <div class="ride__btn">Brevemente</div>
                        </div>
                    </div>
                </div>
                <div class="float float--1"><span>🏍️</span> Moto <em>ou</em> Carro</div>
                <div class="float float--2"><span>💰</span> Ganhos reais</div>
                <div class="float float--3"><span>🛡️</span> Confiança</div>
            </div>
        </div>
    </section>

    {{-- BENEFÍCIOS --}}
    <section class="section" id="como-funciona">
        <div class="container split">
            <h2 class="split__title">Escolhe como conduzes — ganhos reais para cada viagem</h2>
            <div class="cards">
                <article class="card">
                    <div class="card__icon">🕒</div>
                    <h3>Horário flexível</h3>
                    <p>Tu decides quando e quanto queres trabalhar. Liga-te à app quando for conveniente.</p>
                </article>
                <article class="card">
                    <div class="card__icon">🚗</div>
                    <h3>Carro ou moto</h3>
                    <p>Faz transportes e entregas com o veículo que tens, seja um carro ou uma motorizada.</p>
                </article>
                <article class="card">
                    <div class="card__icon">📲</div>
                    <h3>App simples</h3>
                    <p>Recebe pedidos, acompanha os teus ganhos e fala com o suporte, tudo num só lugar.</p>
                </article>
            </div>
        </div>
    </section>

    {{-- PASSOS --}}
    <section class="section section--tint">
        <div class="container">
            <h2 class="section__title">Começar é fácil</h2>
            <ol class="steps">
                <li><span class="steps__n">1</span><h3>Preenche o formulário</h3><p>Diz-nos o teu nome, telefone e o veículo com que queres conduzir.</p></li>
                <li><span class="steps__n">2</span><h3>Falamos contigo</h3><p>A nossa equipa entra em contacto para validar os dados e orientar-te.</p></li>
                <li><span class="steps__n">3</span><h3>Começa a ganhar</h3><p>Assim que a app estiver disponível, começas a receber pedidos.</p></li>
            </ol>
        </div>
    </section>

    {{-- PARCEIRO --}}
    <section class="section" id="parceiro">
        <div class="container split">
            <h2 class="split__title">Torna-te nosso parceiro</h2>
            <div class="partner">
                <p>Tens uma frota, uma empresa de transportes ou um negócio que precisa de entregas fiáveis? Junta-te à eBoleia e cresce connosco.</p>
                <div class="partner__tags">
                    <span class="pill pill--soon">Brevemente</span>
                    <span class="pill">Frotas</span>
                    <span class="pill">Empresas</span>
                    <span class="pill">Lojas online</span>
                </div>
            </div>
        </div>
    </section>

    {{-- BREVEMENTE --}}
    <section class="soon" id="brevemente">
        <div class="container soon__inner">
            <div>
                <span class="pill pill--light">Em breve</span>
                <h2>A eBoleia está a chegar</h2>
                <p>Estamos a preparar uma nova forma de transportar e entregar em Angola. Regista-te agora e sê dos primeiros a conduzir connosco.</p>
            </div>
            <button type="button" class="btn btn--accent" data-open-modal>Quero ser motorista</button>
        </div>
    </section>
</main>

<footer class="footer">
    <div class="container footer__inner">
        <img src="{{ asset('images/logo.jpg') }}" alt="eBoleia" width="738" height="338" class="footer__logo">
        <p>Levamos mais que encomendas, levamos confiança.</p>
        <small>© {{ date('Y') }} eBoleia · Transportes &amp; Entregas · Angola</small>
    </div>
</footer>

@include('partials.driver-form')
@endsection
