@extends('templates.base::layouts.master')

@section('head')
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&display=swap">
<style>
    body.Pricing .navigation-holder,
    body.Pricing .footer-background { display: none !important; }
    .pr-page { font-family: Manrope, sans-serif; background: #0d0f14; color: #f4f6fb; }
    .pr-page h1, .pr-page h2, .pr-page h3, .pr-page p, .pr-page a, .pr-page label { color: #f4f6fb; }
    .pr-page a { text-decoration: none; }
    .pr-wrap { max-width: 1120px; margin: 0 auto; padding: 0 24px; }
    .pr-header { background: #07080c; display: flex; align-items: center; gap: 18px; padding: 14px 28px; flex-wrap: wrap; }
    .pr-page a.pr-mark { color: #fff; font-weight: 800; font-size: 22px; display: inline-flex; align-items: center; gap: 10px; }
    .pr-hex { width: 28px; height: 32px; background: #7c5cff; clip-path: polygon(50% 0, 100% 25%, 100% 75%, 50% 100%, 0 75%, 0 25%); display: inline-block; }
    .pr-burger { width: 42px; height: 42px; border: 1px solid #2a2e3a; border-radius: 10px; display: inline-flex; flex-direction: column; justify-content: center; gap: 5px; padding: 0 10px; cursor: pointer; }
    .pr-burger span { display: block; height: 2px; background: #fff; }
    .pr-nav-toggle { position: absolute; opacity: 0; pointer-events: none; }
    .pr-nav { display: flex; gap: 18px; flex-wrap: wrap; margin-right: auto; }
    .pr-page .pr-header a { color: #f4f6fb; font-weight: 600; }
    .pr-page a.pr-cta { color: #111; background: #fff; border-radius: 999px; padding: 10px 18px; font-weight: 800; }
    .pr-hero { padding: 64px 0 20px; }
    .pr-page .pr-hero h1 { font-size: 48px; margin: 0; max-width: 740px; }
    .pr-switch { display: flex; gap: 10px; align-items: center; margin: 28px 0; }
    #pr-year, #pr-month { position: absolute; opacity: 0; pointer-events: none; }
    .pr-page .pr-switch label { border: 1px solid #2a2e3a; border-radius: 999px; padding: 8px 16px; cursor: pointer; }
    #pr-year:checked ~ .pr-hero label[for="pr-year"],
    #pr-month:checked ~ .pr-hero label[for="pr-month"] { background: #7c5cff; color: #fff; }
    .pr-save { color: #b9a8ff; font-weight: 700; }
    .pr-plans { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; padding-bottom: 48px; }
    .pr-month-plans { display: none; }
    #pr-month:checked ~ .pr-year-plans { display: none; }
    #pr-month:checked ~ .pr-month-plans { display: grid; }
    .pr-card { background: #171a21; border: 1px solid #2a2e3a; border-radius: 22px; padding: 24px; }
    .pr-card.pop { border-color: #7c5cff; }
    .pr-page .pr-card h2 { margin: 0 0 8px; font-size: 28px; }
    .pr-page .pr-card .pr-price { color: #fff; font-size: 36px; font-weight: 800; margin: 0 0 8px; }
    .pr-page .pr-card p { margin: 0 0 8px; }
    .pr-page a.pr-buy { color: #111; background: #fff; border-radius: 999px; display: inline-block; padding: 10px 16px; font-weight: 800; margin: 8px 0 14px; }
    .pr-page .pop a.pr-buy { color: #fff; background: #7c5cff; }
    .pr-badge { color: #fff; background: #7c5cff; border-radius: 999px; display: inline-block; padding: 4px 10px; font-size: 13px; font-weight: 700; }
    .pr-trusted, .pr-faq, .pr-analysis { padding: 28px 0 56px; }
    .pr-logos { display: flex; flex-wrap: wrap; gap: 16px; }
    .pr-logos img { width: 74px; height: 74px; border-radius: 50%; object-fit: contain; background: #fff; padding: 12px; }
    .pr-ask { border-bottom: 1px solid #2a2e3a; padding: 14px 0; }
    .pr-page .pr-ask h3 { margin: 0 0 6px; }
    .pr-analysis { background: #171a21; }
    .pr-page .pr-analysis h2 { margin-top: 0; }
    .pr-footer { padding: 24px; text-align: center; }
    .pr-page .pr-footer p { color: #c8cdd8; margin: 0; }
    @media (max-width: 800px) {
        .pr-nav { display: none; width: 100%; }
        .pr-nav-toggle:checked ~ .pr-nav { display: flex; flex-direction: column; }
        .pr-plans, #pr-month:checked ~ .pr-month-plans { grid-template-columns: 1fr; }
        .pr-page .pr-hero h1 { font-size: 34px; }
    }
</style>
@endsection

@section('content')
<div class="pr-page">
    <input id="pr-year" type="radio" name="pr-bill" checked>
    <input id="pr-month" type="radio" name="pr-bill">
    <header class="pr-header">
        <a class="pr-mark" href="{{ site_url() }}"><span class="pr-hex" aria-hidden="true"></span>Pricing</a>
        <input class="pr-nav-toggle" id="pr-nav-toggle" type="checkbox">
        <label class="pr-burger" for="pr-nav-toggle" aria-label="Menu"><span></span><span></span><span></span></label>
        <nav class="pr-nav" aria-label="Primary">
            <a href="{{ site_url() }}">Home</a>
            <a href="#plans">Services</a>
            <a href="#plans">How it works</a>
            <a href="#trusted">Testimonials</a>
            <a href="#plans">Pricing</a>
            <a href="#faq">FAQ</a>
        </nav>
        <a class="pr-cta" href="#analysis">Contact</a>
    </header>

    <section class="pr-hero" id="plans">
        <div class="pr-wrap">
            <h1>Pricing - Why to buy/How it helps</h1>
            <div class="pr-switch">
                <label for="pr-year">Bill yearly</label>
                <span class="pr-save">Save 30%</span>
                <label for="pr-month">Monthly</label>
            </div>
        </div>
    </section>

    <div class="pr-wrap pr-plans pr-year-plans">
        <article class="pr-card">
            <h2>Starter</h2>
            <p class="pr-price">$960/year</p>
            <a class="pr-buy" href="#analysis">CTA Yearly</a>
            <p>Yearly Feature 1</p>
            <p>Yearly Feature 2</p>
            <p>Yearly Feature 3</p>
            <p>Yearly Feature 4</p>
            <p>Yearly Feature 5</p>
        </article>
        <article class="pr-card pop">
            <span class="pr-badge">Most Popular</span>
            <h2>Pro</h2>
            <p class="pr-price">$1920/year</p>
            <a class="pr-buy" href="#analysis">CTA Yearly</a>
            <p>Everything in Starter yearly plus:</p>
            <p>Yearly Feature 1</p>
            <p>Yearly Feature 2</p>
            <p>Yearly Feature 3</p>
            <p>Yearly Feature 4</p>
        </article>
        <article class="pr-card">
            <h2>Advanced</h2>
            <p class="pr-price">$2880/year</p>
            <a class="pr-buy" href="#analysis">CTA Yearly</a>
            <p>Everything in Pro yearly plus:</p>
            <p>Yearly Feature 1</p>
            <p>Yearly Feature 2</p>
            <p>Yearly Feature 3</p>
            <p>Yearly Feature 4</p>
        </article>
    </div>

    <div class="pr-wrap pr-plans pr-month-plans">
        <article class="pr-card">
            <h2>Starter</h2>
            <p class="pr-price">$100/month</p>
            <a class="pr-buy" href="#analysis">CTA Monthly</a>
            <p>Monthly Feature 1</p>
            <p>Monthly Feature 2</p>
            <p>Monthly Feature 3</p>
            <p>Monthly Feature 4</p>
            <p>Monthly Feature 5</p>
        </article>
        <article class="pr-card pop">
            <span class="pr-badge">Most Popular</span>
            <h2>Pro</h2>
            <p class="pr-price">$200/month</p>
            <a class="pr-buy" href="#analysis">CTA Monthly</a>
            <p>Everything in Starter monthly plus:</p>
        </article>
        <article class="pr-card">
            <h2>Advanced</h2>
            <p class="pr-price">$300/month</p>
            <a class="pr-buy" href="#analysis">CTA Monthly</a>
            <p>Everything in Pro monthly plus:</p>
        </article>
    </div>

    <section class="pr-trusted" id="trusted">
        <div class="pr-wrap">
            <h2>Trusted by employees at:</h2>
            <div class="pr-logos">
                <img src="{{ template_asset('img/layouts/logo_google.png') }}" alt="Google">
                <img src="{{ template_asset('img/layouts/logo_amazon.png') }}" alt="Amazon">
                <img src="{{ template_asset('img/layouts/logo_facebook.png') }}" alt="Facebook">
                <img src="{{ template_asset('img/layouts/logo_linkedin.png') }}" alt="LinkedIn">
                <img src="{{ template_asset('img/layouts/logo_logitech.png') }}" alt="Logitech">
                <img src="{{ template_asset('img/layouts/logo_philips.png') }}" alt="Philips">
            </div>
        </div>
    </section>

    <section class="pr-faq" id="faq">
        <div class="pr-wrap">
            <h2>Friquently asked Questions</h2>
            <div class="pr-ask">
                <h3>Question 1</h3>
                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s.</p>
            </div>
            <div class="pr-ask"><h3>Question 2</h3></div>
            <div class="pr-ask"><h3>Question 3</h3></div>
            <div class="pr-ask"><h3>Question 4</h3></div>
        </div>
    </section>

    <section class="pr-analysis" id="analysis">
        <div class="pr-wrap">
            <h2>Get Free Marketing Analysis</h2>
            <p>Amet minim mallit non desnit Lorem Ipsum ast sit aliqua dolor do amet sit velit lorem ipsum velit</p>
            <a class="pr-cta" href="#analysis">Contact</a>
        </div>
    </section>

    <footer class="pr-footer">
        <p>&copy; {{ date('Y') }} Pricing. All Rights Reserved.</p>
    </footer>
</div>
@endsection

