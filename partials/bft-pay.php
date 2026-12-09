<?php
/*
 * Checkout popup used only by the Christmas (formerly Black Friday) tutoring sales page. A copy of
 * partials/course-pay.php with every id and class prefixed "bft" so the two can
 * never clash, and with the promo code, recording days and learning-platform
 * parts removed. It sells two products, picked on the page (window.bftPay.open(plan)):
 * "plan" ($99, Mastery id "bf-tutoring") and "assessment" ($27, "bf-tutoring-assessment").
 * The title, summary and price below are placeholders that js/bft-pay.js overwrites.
 * Price and payment run on Mastery; the page never decides a price. Script: js/bft-pay.js.
 */
?>
<div class="bft" id="bftPay" role="dialog" aria-modal="true" aria-labelledby="bftTitle" hidden>
  <div class="bft__backdrop" data-bft-close></div>
  <div class="bft__panel">
    <div class="bft__head">
      <div>
        <h2 id="bftTitle" class="bft__title">Book your 3 sessions</h2>
      </div>
      <button type="button" class="bft__close" data-bft-close aria-label="Close">&times;</button>
    </div>

    <form id="bftForm" novalidate>
      <div class="bft__summary">
        <div><strong id="bftItem">3 one-on-one tutoring sessions</strong><span id="bftSub">3 &times; 1-hour sessions &middot; a team member contacts you within 24 hours</span></div>
        <div class="bft__price"><s id="bftWas">$300</s><b id="bftPrice">$99</b></div>
      </div>

      <div class="bft-field">
        <label for="bftName">Full name</label>
        <input id="bftName" name="name" type="text" autocomplete="name" required>
      </div>
      <div class="bft-field">
        <label for="bftEmail">Email</label>
        <input id="bftEmail" name="email" type="email" autocomplete="email" inputmode="email" required>
        <small>We'll email your receipt here.</small>
      </div>
      <div class="bft-field">
        <label for="bftPhone">WhatsApp number</label>
        <div class="bft-phone">
          <div class="bft-cc">
            <button type="button" class="bft-cc__btn" id="bftCountryBtn" aria-haspopup="listbox" aria-expanded="false" aria-controls="bftCountryMenu"><span class="bft-sr">Country code: </span><span id="bftCountryShow">🇺🇸 +1</span></button>
            <div class="bft-cc__menu" id="bftCountryMenu" hidden>
              <input type="text" id="bftCountrySearch" placeholder="Search country or code" autocomplete="off" spellcheck="false" role="combobox" aria-expanded="true" aria-controls="bftCountryList" aria-autocomplete="list" aria-label="Search country or code">
              <ul id="bftCountryList" role="listbox" aria-label="Countries"></ul>
            </div>
          </div>
          <input id="bftPhone" name="phone" type="tel" autocomplete="tel-national" inputmode="tel" placeholder="Phone number" required>
        </div>
      </div>

      <div class="bft-field">
        <span class="bft-label" id="bftCardNumberLabel">Card number</span>
        <div id="bftCardNumber" class="bft-sel" aria-labelledby="bftCardNumberLabel"></div>
      </div>
      <div class="bft-row">
        <div class="bft-field">
          <span class="bft-label" id="bftCardExpiryLabel">Expiry date</span>
          <div id="bftCardExpiry" class="bft-sel" aria-labelledby="bftCardExpiryLabel"></div>
        </div>
        <div class="bft-field">
          <span class="bft-label" id="bftCardCvcLabel">Security code</span>
          <div id="bftCardCvc" class="bft-sel" aria-labelledby="bftCardCvcLabel"></div>
        </div>
      </div>
      <p class="bft__error" id="bftError" role="alert" aria-live="polite"></p>
      <button class="btn btn--primary bft__submit" id="bftSubmit" type="submit">Pay</button>
      <p class="bft__secure"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg> Secure payment by Stripe. Your card details never touch our servers.</p>
    </form>

    <div class="bft__done" id="bftDone" hidden>
      <div class="bft__tick" aria-hidden="true">&#10003;</div>
      <h3>Payment received</h3>
      <p id="bftDoneText">Payment received.</p>
      <a class="bft-wa" href="https://wa.me/19192015700" target="_blank" rel="noopener"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.5 14.4c-.3-.1-1.7-.8-2-.9-.3-.1-.5-.1-.7.1-.2.3-.8.9-.9 1.1-.2.2-.3.2-.6.1-.3-.1-1.2-.5-2.3-1.4-.9-.8-1.4-1.7-1.6-2-.2-.3 0-.5.1-.6l.4-.5c.2-.2.2-.3.3-.5.1-.2 0-.4 0-.5l-.9-2.2c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.4s1 2.8 1.2 3c.1.2 2 3.1 4.9 4.3 2.4 1 2.9.8 3.4.7.5-.1 1.7-.7 1.9-1.4.2-.7.2-1.2.2-1.4-.1-.1-.3-.2-.6-.3zM12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2c-1.5 0-3-.4-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2z"/></svg>Message us on WhatsApp</a>
    </div>
  </div>
</div>
<style>
  /* The popup stays light in dark mode so it matches Stripe's card field. */
  .bft{position:fixed;inset:0;z-index:1000;display:flex;align-items:center;justify-content:center;padding:16px;color-scheme:light}
  .bft[hidden]{display:none}
  .bft__backdrop{position:absolute;inset:0;background:rgba(20,21,28,.55)}
  .bft__panel{position:relative;width:100%;max-width:480px;max-height:calc(100vh - 32px);overflow:auto;background:#fff;color:#14151c;border-radius:16px;padding:24px;box-shadow:0 24px 60px rgba(20,21,28,.3);font-family:var(--font-sans);text-align:left}
  .bft__head{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:16px}
  .bft__title{font-family:var(--font-display);font-size:28px;line-height:1.15;margin:0;color:#14151c;font-weight:400}
  .bft__close{border:0;background:#f5f5f7;color:#14151c;width:36px;height:36px;border-radius:50%;font-size:22px;line-height:1;cursor:pointer;flex:none}
  .bft__summary{display:flex;align-items:center;justify-content:space-between;gap:12px;background:#f5f5f7;border-radius:10px;padding:12px 14px;margin-bottom:12px}
  .bft__summary strong{display:block;font-size:15px;color:#14151c}
  .bft__summary span{font-size:13px;color:#6d7080}
  .bft__price{display:flex;align-items:baseline;gap:8px;flex:none}
  .bft__price b{font-family:var(--font-display);font-size:26px;font-weight:600;color:#14151c}
  .bft__price s{font-size:15px;color:#9a9ca8}
  .bft-field{margin-bottom:12px}
  .bft-field label,.bft-label{display:block;font-size:14px;font-weight:500;color:#32343f;margin-bottom:6px}
  .bft-field input{width:100%;box-sizing:border-box;font:inherit;font-size:15px;color:#14151c;background:#fff;border:1px solid #d4d4cf;border-radius:8px;padding:11px 12px;transition:border-color .15s,box-shadow .15s}
  .bft-field input::placeholder{color:#9a9ca8}
  .bft-field input:focus{outline:none;border-color:#2c3386;box-shadow:0 0 0 3px rgba(44,51,134,.18)}
  .bft-field input[aria-invalid="true"]{border-color:#e32124;box-shadow:0 0 0 3px rgba(227,33,36,.12)}
  .bft-field small{display:block;margin-top:5px;font-size:12.5px;color:#6d7080}
  .bft-sel{box-sizing:border-box;min-height:45px;background:#fff;border:1px solid #d4d4cf;border-radius:8px;padding:12px;transition:border-color .15s,box-shadow .15s}
  .bft-sel.StripeElement--focus{border-color:#2c3386;box-shadow:0 0 0 3px rgba(44,51,134,.18)}
  .bft-sel.StripeElement--invalid{border-color:#e32124;box-shadow:0 0 0 3px rgba(227,33,36,.12)}
  .bft-row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
  .bft-phone{display:flex;gap:8px}
  .bft-phone input{flex:1;min-width:0}
  .bft-cc{position:relative;flex:none;width:112px;box-sizing:border-box;border:1px solid #d4d4cf;border-radius:8px;background:#fff;transition:border-color .15s,box-shadow .15s}
  .bft-cc:focus-within{border-color:#2c3386;box-shadow:0 0 0 3px rgba(44,51,134,.18)}
  .bft-cc__btn{all:unset;box-sizing:border-box;display:flex;align-items:center;width:100%;height:100%;min-height:45px;padding:0 26px 0 12px;font-size:15px;color:#14151c;white-space:nowrap;cursor:pointer;border-radius:8px}
  .bft-sr{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap}
  .bft-cc__menu{position:absolute;left:-1px;top:calc(100% + 6px);z-index:5;width:300px;max-width:calc(100vw - 48px);background:#fff;border:1px solid #d4d4cf;border-radius:10px;box-shadow:0 12px 32px rgba(20,21,28,.18);padding:8px}
  .bft-cc__menu[hidden]{display:none}
  .bft-cc__menu input{width:100%;box-sizing:border-box;font:inherit;font-size:15px;border:1px solid #d4d4cf;border-radius:8px;padding:9px 11px;margin:0 0 6px}
  .bft-cc__menu input:focus{outline:none;border-color:#2c3386;box-shadow:0 0 0 3px rgba(44,51,134,.18)}
  .bft-cc__menu ul{list-style:none;margin:0;padding:0;max-height:240px;overflow:auto}
  .bft-cc__menu li{display:flex;align-items:center;gap:8px;padding:8px 10px;border-radius:6px;font-size:14.5px;color:#14151c;cursor:pointer}
  .bft-cc__menu li b{margin-left:auto;font-weight:500;color:#6d7080}
  .bft-cc__menu li.is-active{background:#eef0fb}
  .bft-cc__menu li[aria-selected="true"]{font-weight:600}
  .bft-cc__menu li.bft-cc__empty{color:#6d7080;cursor:default}
  .bft-cc__menu li.bft-cc__sep{padding:0;margin:4px 0;height:1px;background:#e6e6e2;cursor:default}
  .bft-cc::after{content:"";position:absolute;right:11px;top:50%;width:7px;height:7px;margin-top:-6px;border-right:1.5px solid #6d7080;border-bottom:1.5px solid #6d7080;transform:rotate(45deg);pointer-events:none}
  .bft__error{margin:4px 0 10px;font-size:14px;color:#a01517}
  .bft__error:empty{display:none}
  .bft__submit{width:100%;justify-content:center;font-size:16px;padding:14px 18px;margin-top:4px}
  .bft__submit[disabled]{opacity:.65;cursor:progress}
  .bft__secure{display:flex;align-items:center;justify-content:center;gap:6px;margin:12px 0 0;font-size:12.5px;color:#6d7080;text-align:center}
  .bft__done{text-align:center;padding:8px 4px 4px}
  .bft__tick{width:56px;height:56px;border-radius:50%;background:#2f8a5a;color:#fff;font-size:30px;line-height:56px;margin:0 auto 12px}
  .bft__done h3{font-family:var(--font-display);font-size:26px;margin:0 0 8px;color:#14151c}
  .bft__done p{color:#32343f;margin:0 0 16px}
  .bft-wa{display:flex;align-items:center;justify-content:center;gap:8px;width:100%;box-sizing:border-box;margin:0 0 10px;padding:13px 18px;border-radius:8px;background:#25D366;color:#fff;font-weight:600;font-size:15.5px;text-decoration:none}
  .bft-wa:hover{background:#1DB954}
  body.bft-open{overflow:hidden}
  @media (max-width:480px){.bft{padding:0;align-items:flex-end}.bft__panel{border-radius:16px 16px 0 0;max-height:94vh;padding:20px 16px}}
</style>
<script src="/js/bft-pay.js?v=<?php echo @filemtime($_SERVER['DOCUMENT_ROOT'] . '/js/bft-pay.js') ?: '1'; ?>" defer></script>
