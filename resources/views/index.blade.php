@extends('templates.base::layouts.master')

@section('head')
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap">
<style>
    body.Pricing { background: rgb(26, 26, 26); }
    body.Pricing .main.mw-main { background: rgb(26, 26, 26); padding: 0; margin: 0; max-width: none; }
    .pr-page { font-family: Jost, sans-serif; background: rgb(26, 26, 26); color: #fff; overflow-x: hidden; }
    .pr-page h3, .pr-page h4, .pr-page h5, .pr-page p, .pr-page a, .pr-page li, .pr-page small, .pr-page label, .pr-page span { font-family: Jost, sans-serif; }
    .pr-wrap { max-width: 1160px; margin: 0 auto; padding: 0 24px; }
    .navigation-holder { display: block; background: transparent; }
    .pr-bar {
        margin: 48px;
        background: rgb(74, 74, 74);
        border-radius: 10px;
        min-height: 80px;
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        align-items: center;
        padding: 8px 54px 8px 30px;
        position: sticky;
        top: 0;
        z-index: 5;
    }
    .pr-chain { justify-self: start; width: 41px; height: 38px; display: inline-flex; }
    .pr-chain svg { width: 41px; height: 38px; display: block; }
    .pr-burger {
        width: 25px; height: 25px; padding: 0; border: 0; background: transparent;
        display: inline-flex; flex-direction: column; justify-content: center; gap: 4px; cursor: pointer;
        transform: translateX(-58px);
    }
    .pr-burger span { display: block; height: 2px; background: #fff; border-radius: 1px; }
    body.Pricing .navigation-holder a.pr-head-cta {
        justify-self: end;
        color: rgb(0, 0, 0) !important;
        background: rgb(255, 255, 255);
        border: 2px solid rgb(255, 255, 255);
        border-radius: 10px;
        min-width: 157px;
        min-height: 50px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        font-weight: 400;
        text-decoration: none;
    }
    .pr-hero { padding: 120px 0 8px; }
    .pr-page h3.pr-title {
        color: rgb(255, 255, 255);
        font-size: 44px;
        font-weight: 400;
        text-align: center;
        margin: 0 0 8px;
        line-height: 1.5;
    }
    .pr-page #faq h3.pr-title { font-weight: 700; }
    .pr-page h4.pr-dots {
        color: rgb(255, 255, 255);
        font-size: 32px;
        font-weight: 400;
        text-align: center;
        margin: 0 0 8px;
        line-height: 1.5;
    }
    .pr-switch { display: flex; justify-content: center; align-items: center; gap: 0; margin: 28px 0 12px; }
    #pr-year, #pr-month { position: absolute; opacity: 0; pointer-events: none; }
    .pr-page label.pr-year, .pr-page label.pr-month {
        border-radius: 800px;
        padding: 8px 20px;
        min-height: 38px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        font-size: 14.4px;
        border: 0;
        background: transparent;
        color: rgb(160, 160, 160);
        font-weight: 400;
    }
    #pr-year:checked ~ .pr-hero label.pr-year {
        background: rgb(255, 255, 255);
        color: rgb(18, 18, 18);
        font-weight: 700;
    }
    #pr-month:checked ~ .pr-hero label.pr-month {
        background: rgb(255, 255, 255);
        color: rgb(18, 18, 18);
        font-weight: 700;
    }
    .pr-page span.pr-save {
        color: rgb(255, 255, 255);
        background: rgb(92, 184, 92);
        border-radius: 800px;
        font-size: 10px;
        font-weight: 700;
        padding: 1px 6px;
        line-height: 1.4;
    }
    .pr-plans { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; align-items: end; padding: 36px 0 56px; }
    .pr-month-plans { display: none; }
    #pr-month:checked ~ .pr-year-plans { display: none; }
    #pr-month:checked ~ .pr-month-plans { display: grid; }
    .pr-card {
        background: rgb(37, 37, 37);
        border: 1px solid rgb(37, 37, 37);
        border-radius: 10px;
        padding: 24px;
        position: relative;
    }
    .pr-card.pop { border-color: rgb(74, 74, 74); padding-top: 28px; min-height: 430px; }
    .pr-page span.pr-chip {
        position: absolute;
        top: 0;
        right: 22px;
        transform: translateY(-50%);
        color: rgb(0, 0, 0);
        background: rgb(255, 255, 255);
        border-radius: 5px;
        font-size: 12px;
        font-weight: 700;
        padding: 2px 8px;
        line-height: 1.4;
    }
    .pr-page h5.pr-name {
        color: rgb(224, 224, 224);
        font-size: 16px;
        font-weight: 500;
        text-align: left;
        margin: 0 0 8px;
    }
    .pr-page p.pr-price {
        color: rgb(255, 255, 255);
        font-size: 32px;
        font-weight: 600;
        line-height: 1.5;
        margin: 0 0 16px;
    }
    .pr-page a.pr-buy {
        display: block;
        width: 100%;
        box-sizing: border-box;
        text-align: center;
        color: rgb(26, 26, 26);
        background: rgb(255, 255, 255);
        border: 2px solid rgb(255, 255, 255);
        border-radius: 10px;
        min-height: 50px;
        line-height: 46px;
        font-size: 16px;
        font-weight: 400;
        text-decoration: none;
        margin: 0 0 16px;
    }
    .pr-feats { list-style: none; margin: 0; padding: 0; }
    .pr-page li.pr-feat { color: rgb(160, 160, 160); font-size: 14.4px; line-height: 1.5; margin: 0 0 4px; }
    .pr-page li.pr-plus { color: rgb(208, 208, 208); font-size: 14.4px; font-weight: 500; margin: 0 0 6px; }
    .pr-band { padding: 36px 0 48px; }
    .pr-page h4.pr-center {
        color: rgb(255, 255, 255);
        font-size: 32px;
        font-weight: 400;
        text-align: center;
        margin: 0 0 28px;
    }
    .pr-circles { display: flex; flex-wrap: wrap; justify-content: center; gap: 18px; }
    .pr-circles i {
        width: 60px; height: 60px; border-radius: 50%; background: rgb(255, 255, 255); display: block;
    }
    .pr-page h5.pr-compare-h {
        color: rgb(248, 249, 250);
        font-size: 24px;
        font-weight: 600;
        text-align: left;
        margin: 0;
        padding: 16px 8px;
    }
    .pr-compare-head, .pr-compare-row {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0;
    }
    .pr-col { background: rgb(37, 37, 37); padding: 16px; text-align: center; border-radius: 10px 10px 0 0; }
    .pr-page h3.pr-col-name { color: rgb(255, 255, 255); font-size: 16px; font-weight: 600; margin: 0 0 12px; text-align: center; }
    .pr-page a.pr-try {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 180px;
        min-height: 50px;
        padding: 0 16px;
        color: rgb(26, 26, 26);
        background: rgb(255, 255, 255);
        border: 2px solid rgb(255, 255, 255);
        border-radius: 10px;
        text-decoration: none;
        font-size: 16px;
    }
    .pr-page p.pr-cat {
        color: rgb(255, 255, 255);
        font-size: 16px;
        font-weight: 600;
        margin: 18px 0 8px;
        padding-left: 8px;
    }
    .pr-compare-row div {
        color: rgb(160, 160, 160);
        background: rgb(32, 32, 32);
        min-height: 55px;
        display: flex;
        align-items: center;
        padding: 8px 16px;
        border-top: 1px solid rgb(48, 48, 48);
    }
    .pr-compare-row .pr-yes, .pr-compare-row .pr-no { justify-content: center; }
    .pr-compare-row .pr-yes::before, .pr-compare-row .pr-no::before {
        content: "";
        width: 19px;
        height: 19px;
        background: center / 19px 19px no-repeat;
    }
    .pr-compare-row .pr-yes::before {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath fill='none' stroke='%23ffffff' stroke-width='3' stroke-linecap='round' stroke-linejoin='round' d='M5 13 l5 5 L20 7'/%3E%3C/svg%3E");
    }
    .pr-compare-row .pr-no::before {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath fill='none' stroke='%23e07b7b' stroke-width='3' stroke-linecap='round' d='M6 6 l12 12 M18 6 L6 18'/%3E%3C/svg%3E");
    }
    .pr-loved { display: flex; gap: 18px; overflow: hidden; }
    .pr-quote { flex: 0 0 317px; background: rgb(37, 37, 37); border-radius: 10px; padding: 20px; text-align: center; }
    .pr-face { width: 80px; height: 80px; border-radius: 50%; object-fit: cover; display: block; margin: 0 auto 16px; }
    .pr-page p.pr-quote-t { color: rgb(200, 200, 200); font-size: 15px; margin: 0 0 12px; }
    .pr-page h5.pr-who { color: rgb(255, 255, 255); font-size: 18px; font-weight: 600; margin: 0; }
    .pr-page p.pr-role { color: rgb(160, 160, 160); font-size: 14px; margin: 4px 0 0; }
    .pr-faq-list { max-width: 743px; margin: 0 auto; }
    .pr-q {
        background: rgb(38, 38, 38);
        border-radius: 6px;
        min-height: 77px;
        margin: 0 0 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 18px;
    }
    .pr-page h5.pr-q-t { color: rgb(255, 255, 255); font-size: 24px; font-weight: 400; margin: 0; }
    .pr-page span.pr-plus { color: rgb(255, 255, 255); font-size: 24px; font-weight: 400; line-height: 1; }
    .pr-q-body { display: none; }
    .pr-analysis-panel {
        width: 1004px;
        max-width: 100%;
        margin: 0 auto;
        box-sizing: border-box;
        background: rgb(38, 38, 38);
        padding: 48px;
    }
    .pr-analysis-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }
    .pr-analysis-copy { max-width: 581px; }
    .pr-page h3.pr-analysis-h {
        color: rgb(255, 255, 255);
        font-size: 44px;
        font-weight: 400;
        text-align: left;
        margin: 0 0 8px;
        line-height: 1.5;
    }
    .pr-page p.pr-analysis-p { color: rgb(255, 255, 255); font-size: 16px; margin: 0; text-align: left; }
    .pr-page a.pr-wide {
        flex: 0 0 279px;
        min-height: 50px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: rgb(26, 26, 26);
        background: rgb(255, 255, 255);
        border: 2px solid rgb(255, 255, 255);
        border-radius: 10px;
        text-decoration: none;
        font-size: 16px;
    }
    .pr-foot { padding: 36px 0 28px; }
    .pr-foot-links { display: flex; justify-content: center; gap: 28px; flex-wrap: wrap; list-style: none; margin: 0 0 28px; padding: 0; }
    .pr-page .pr-foot-links a {
        color: rgb(255, 255, 255);
        font-size: 16px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        box-sizing: border-box;
        height: 44px;
        padding: 10px;
    }
    .pr-foot-bottom { display: grid; grid-template-columns: 1fr 1fr; align-items: center; padding: 0 30px; }
    .pr-foot-end { text-align: right; }
    .pr-page small.pr-copy, .pr-page small.mw-powered-by { color: rgb(255, 255, 255); font-size: 14px; display: inline; }
    @media (max-width: 800px) {
        .pr-plans, #pr-month:checked ~ .pr-month-plans { grid-template-columns: 1fr; }
        .pr-compare-head, .pr-compare-row { grid-template-columns: 1fr; }
        .pr-quote { flex-basis: 100%; }
        .pr-hero { padding-top: 168px; }
        .pr-analysis-row { flex-direction: column; align-items: stretch; }
        .pr-page a.pr-wide { flex-basis: auto; width: 100%; }
        .pr-page h3.pr-title, .pr-page h3.pr-analysis-h { font-size: 23px; }
        .pr-page h4.pr-dots, .pr-page h4.pr-center { font-size: 22px; }
        .pr-page h5.pr-compare-h { font-size: 20px; }
        .pr-col { border-radius: 10px; margin-bottom: 12px; }
    }
    @media (max-width: 576px) {
        .pr-bar {
            margin: 48px 48px 0;
            min-height: 113px;
            height: 113px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 14px;
            padding: 0;
        }
        .pr-chain { justify-self: center; }
        .pr-burger { transform: none; position: relative; top: 14px; left: -12px; }
        body.Pricing .navigation-holder a.pr-head-cta { display: none !important; }
        .pr-foot-bottom { grid-template-columns: 1fr; justify-items: center; }
        .pr-foot-end { text-align: center; }
        .pr-wrap { padding: 0 12px; }
    }
</style>
@endsection

@section('content')
<div class="pr-page">
    <input id="pr-year" type="radio" name="pr-bill" checked>
    <input id="pr-month" type="radio" name="pr-bill">

    <div class="navigation-holder">
        <section class="pr-bar header-background" id="mw-header-background">
            <a class="pr-chain" href="{{ site_url() }}" aria-label="Home">
                <svg viewBox="0 0 41 38" aria-hidden="true">
                    <g fill="none" stroke="#ffffff" stroke-width="3">
                        <rect x="2" y="8" width="20" height="14" rx="7"></rect>
                        <rect x="18" y="16" width="20" height="14" rx="7"></rect>
                    </g>
                </svg>
            </a>
            <button class="pr-burger" type="button" aria-label="Menu"><span></span><span></span><span></span></button>
            <a class="pr-head-cta" href="#analysis">CTA</a>
        </section>
    </div>

    <section class="pr-hero" id="plans">
        <div class="pr-wrap">
            <h3 class="pr-title">Pricing - Why to buy/How it helps</h3>
            <h4 class="pr-dots">.................................</h4>
            <h4 class="pr-dots">....................</h4>
            <div class="pr-switch">
                <label class="pr-year" for="pr-year">Bill yearly <span class="pr-save">Save 30%</span></label>
                <label class="pr-month" for="pr-month">Monthly</label>
            </div>
        </div>
    </section>

    <div class="pr-wrap pr-plans pr-year-plans">
        <article class="pr-card">
            <h5 class="pr-name">Starter</h5>
            <p class="pr-price">$960/year</p>
            <a class="pr-buy" href="#analysis">CTA Yearly</a>
            <ul class="pr-feats">
                <li class="pr-feat">Yearly Feature 1</li>
                <li class="pr-feat">Yearly Feature 2</li>
                <li class="pr-feat">Yearly Feature 3</li>
                <li class="pr-feat">Yearly Feature 4</li>
                <li class="pr-feat">Yearly Feature 5</li>
            </ul>
        </article>
        <article class="pr-card pop">
            <span class="pr-chip">Most Popular</span>
            <h5 class="pr-name">Pro</h5>
            <p class="pr-price">$1920/year</p>
            <a class="pr-buy" href="#analysis">CTA Yearly</a>
            <ul class="pr-feats">
                <li class="pr-plus">Everything in Starter yearly plus:</li>
                <li class="pr-feat">Yearly Feature 1</li>
                <li class="pr-feat">Yearly Feature 2</li>
                <li class="pr-feat">Yearly Feature 3</li>
                <li class="pr-feat">Yearly Feature 4</li>
                <li class="pr-feat">Yearly Feature 5</li>
            </ul>
        </article>
        <article class="pr-card">
            <h5 class="pr-name">Advanced</h5>
            <p class="pr-price">$2880/year</p>
            <a class="pr-buy" href="#analysis">CTA Yearly</a>
            <ul class="pr-feats">
                <li class="pr-plus">Everything in Pro yearly plus:</li>
                <li class="pr-feat">Yearly Feature 1</li>
                <li class="pr-feat">Yearly Feature 2</li>
                <li class="pr-feat">Yearly Feature 3</li>
                <li class="pr-feat">Yearly Feature 4</li>
                <li class="pr-feat">Yearly Feature 5</li>
            </ul>
        </article>
    </div>

    <div class="pr-wrap pr-plans pr-month-plans">
        <article class="pr-card">
            <h5 class="pr-name">Starter</h5>
            <p class="pr-price">$100/month</p>
            <a class="pr-buy" href="#analysis">CTA Monthly</a>
            <ul class="pr-feats">
                <li class="pr-feat">Monthly Feature 1</li>
                <li class="pr-feat">Monthly Feature 2</li>
                <li class="pr-feat">Monthly Feature 3</li>
                <li class="pr-feat">Monthly Feature 4</li>
                <li class="pr-feat">Monthly Feature 5</li>
            </ul>
        </article>
        <article class="pr-card pop">
            <span class="pr-chip">Most Popular</span>
            <h5 class="pr-name">Pro</h5>
            <p class="pr-price">$200/month</p>
            <a class="pr-buy" href="#analysis">CTA Monthly</a>
            <ul class="pr-feats">
                <li class="pr-plus">Everything in Starter monthly plus:</li>
                <li class="pr-feat">Monthly Feature 1</li>
                <li class="pr-feat">Monthly Feature 2</li>
                <li class="pr-feat">Monthly Feature 3</li>
                <li class="pr-feat">Monthly Feature 4</li>
                <li class="pr-feat">Monthly Feature 5</li>
            </ul>
        </article>
        <article class="pr-card">
            <h5 class="pr-name">Advanced</h5>
            <p class="pr-price">$300/month</p>
            <a class="pr-buy" href="#analysis">CTA Monthly</a>
            <ul class="pr-feats">
                <li class="pr-plus">Everything in Pro monthly plus:</li>
                <li class="pr-feat">Monthly Feature 1</li>
                <li class="pr-feat">Monthly Feature 2</li>
                <li class="pr-feat">Monthly Feature 3</li>
                <li class="pr-feat">Monthly Feature 4</li>
                <li class="pr-feat">Monthly Feature 5</li>
            </ul>
        </article>
    </div>

    <section class="pr-band" id="trusted">
        <div class="pr-wrap">
            <h4 class="pr-center">Trusted by employees at:</h4>
            <div class="pr-circles" aria-hidden="true">
                <i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i>
            </div>
        </div>
    </section>

    <section class="pr-band" id="compare">
        <div class="pr-wrap">
            <div class="pr-compare-head">
                <div><h5 class="pr-compare-h">Compare our plans</h5></div>
                <div class="pr-col">
                    <h3 class="pr-col-name">Startup</h3>
                    <a class="pr-try" href="#analysis">Try for Free</a>
                </div>
                <div class="pr-col">
                    <h3 class="pr-col-name">Business</h3>
                    <a class="pr-try" href="#analysis">Try for Free</a>
                </div>
                <div class="pr-col">
                    <h3 class="pr-col-name">Custom</h3>
                    <a class="pr-try" href="#analysis">Contact Us</a>
                </div>
            </div>
            <p class="pr-cat">Category</p>
            <div class="pr-compare-row"><div>...........</div><div class="pr-no"></div><div class="pr-yes"></div><div class="pr-yes"></div></div>
            <div class="pr-compare-row"><div>...........</div><div class="pr-yes"></div><div class="pr-yes"></div><div class="pr-yes"></div></div>
            <p class="pr-cat">Category</p>
            <div class="pr-compare-row"><div>...........</div><div class="pr-yes"></div><div class="pr-yes"></div><div class="pr-yes"></div></div>
            <div class="pr-compare-row"><div>...........</div><div class="pr-yes"></div><div class="pr-yes"></div><div class="pr-yes"></div></div>
            <p class="pr-cat">Category</p>
            <div class="pr-compare-row"><div>...........</div><div class="pr-yes"></div><div class="pr-yes"></div><div class="pr-yes"></div></div>
            <div class="pr-compare-row"><div>...........</div><div class="pr-yes"></div><div class="pr-yes"></div><div class="pr-yes"></div></div>
            <div class="pr-compare-row"><div>...........</div><div class="pr-yes"></div><div class="pr-yes"></div><div class="pr-yes"></div></div>
            <div class="pr-compare-row"><div>...........</div><div class="pr-yes"></div><div class="pr-yes"></div><div class="pr-yes"></div></div>
            <div class="pr-compare-row"><div>...........</div><div class="pr-no"></div><div class="pr-yes"></div><div class="pr-yes"></div></div>
            <div class="pr-compare-row"><div>...........</div><div class="pr-no"></div><div class="pr-yes"></div><div class="pr-yes"></div></div>
        </div>
    </section>

    <section class="pr-band" id="loved">
        <div class="pr-wrap">
            <h4 class="pr-center">Loved by people worldwide</h4>
            <div class="pr-loved">
                <article class="pr-quote">
                    <img class="pr-face" src="{{ template_asset('resources/assets/img/loved/wilma.webp') }}" alt="Wilma Hover" width="80" height="80">
                    <p class="pr-quote-t">There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable.</p>
                    <h5 class="pr-who">Wilma Hover</h5>
                    <p class="pr-role">Example Inc.</p>
                    <p class="pr-role">Creator</p>
                </article>
                <article class="pr-quote">
                    <img class="pr-face" src="{{ template_asset('resources/assets/img/loved/hattie.webp') }}" alt="Hattie Nelson" width="80" height="80">
                    <p class="pr-quote-t">There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable.</p>
                    <h5 class="pr-who">Hattie Nelson</h5>
                    <p class="pr-role">Example Inc.</p>
                    <p class="pr-role">Game Designer</p>
                </article>
                <article class="pr-quote">
                    <img class="pr-face" src="{{ template_asset('resources/assets/img/loved/john.webp') }}" alt="John Doe" width="80" height="80">
                    <p class="pr-quote-t">There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable.</p>
                    <h5 class="pr-who">John Doe</h5>
                    <p class="pr-role">Example Inc.</p>
                    <p class="pr-role">Social Media Ninja</p>
                </article>
                <article class="pr-quote">
                    <img class="pr-face" src="{{ template_asset('resources/assets/img/loved/mark.webp') }}" alt="Mark Brown" width="80" height="80">
                    <p class="pr-quote-t">There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable.</p>
                    <h5 class="pr-who">Mark Brown</h5>
                    <p class="pr-role">Example Inc.</p>
                    <p class="pr-role">Social Media Ninja</p>
                </article>
            </div>
        </div>
    </section>

    <section class="pr-band" id="faq">
        <div class="pr-wrap">
            <h3 class="pr-title">Friquently asked Questions</h3>
            <div class="pr-faq-list">
                <div class="pr-q"><h5 class="pr-q-t">Question 1</h5><span class="pr-plus">+</span></div>
                <div class="pr-q-body"><p class="pr-quote-t">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s.</p></div>
                <div class="pr-q"><h5 class="pr-q-t">Question 2</h5><span class="pr-plus">+</span></div>
                <div class="pr-q"><h5 class="pr-q-t">Question 3</h5><span class="pr-plus">+</span></div>
                <div class="pr-q"><h5 class="pr-q-t">Question 4</h5><span class="pr-plus">+</span></div>
            </div>
        </div>
    </section>

    <section class="pr-band" id="analysis">
        <div class="pr-wrap">
            <div class="pr-analysis-panel">
                <div class="pr-analysis-row">
                    <div class="pr-analysis-copy">
                        <h3 class="pr-analysis-h">Get Free Marketing Analysis</h3>
                        <p class="pr-analysis-p">Amet minim mallit non desnit Lorem Ipsum ast sit aliqua dolor do amet sit velit lorem ipsum velit</p>
                    </div>
                    <a class="pr-wide" href="#analysis">Contact</a>
                </div>
            </div>
        </div>
    </section>

    <section class="pr-foot footer-background" id="footer-layout">
        <ul class="pr-foot-links">
            <li><a href="#plans">Services</a></li>
            <li><a href="#plans">How it works</a></li>
            <li><a href="#loved">Testimonials</a></li>
            <li><a href="#plans">Pricing</a></li>
            <li><a href="#faq">FAQ</a></li>
        </ul>
        <div class="pr-foot-bottom">
            <div><small class="pr-copy">&copy; All Rights Reserved.</small></div>
            <div class="pr-foot-end"><small class="mw-powered-by">Create a website with Microweber</small></div>
        </div>
    </section>
</div>
@endsection
