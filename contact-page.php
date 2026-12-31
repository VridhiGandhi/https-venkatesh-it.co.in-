<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$vits = get_stylesheet_directory_uri();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>VITS — Contact</title>
  <link rel="icon" href="<?php echo esc_url( $vits ); ?>/assets/logo.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&display=swap" rel="stylesheet">
  <style>
    :root {
      --navy: #212146;
      --blue: #667EE5;
      --gutter: clamp(20px, 5.38vw, 93px);
      --max: 1728px;
      --grid-img: url("data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTcyOCIgaGVpZ2h0PSI2MDMiIHZpZXdCb3g9IjAgMCAxNzI4IDYwMyIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggb3BhY2l0eT0iMC4wOSIgZD0iTTM0MS44NTcgMFY2MDNNNDY0LjEwOCAwVjYwM001ODYuMzU5IDBWNjAzTTcwOC42MSAwVjYwM004MzAuODYgMFY2MDNNOTUzLjExMSAwVjYwM00xMDc1LjM2IDBWNjAzTTAgNy44MzExN0gxNzI4TTAgMTI1LjI5OUgxNzI4TTAgMjQyLjc2Nkg4NjRIMTcyOE0wIDM2MC4yMzRIMTcyOE0wIDQ3Ny43MDFIMTcyOE0wIDU5NS4xNjlIMTcyOE0yMDQuNDg5IDBWNjAzTTY3LjEyMDQgMFY2MDNNMTE5Ny45NiAwVjYwM00xMzIwLjIxIDBWNjAzTTE0NDIuNDYgMFY2MDNNMTU2NC43MSAwVjYwM00xNjg2Ljk2IDBWNjAzIiBzdHJva2U9IiMyMTIxNDYiIHN0cm9rZS13aWR0aD0iMiIvPgo8L3N2Zz4K");
      --s: calc(min(100vw, 1728px) / 1728); /* 1 Figma px */
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    html, body { overflow-x: hidden; }
    body {
      position: relative;
      font-family: "DM Sans", sans-serif;
      color: var(--navy);
      background: #fff;
      min-height: 100vh;
    }
    a { color: inherit; text-decoration: none; }
    button, input, textarea { font-family: inherit; }
    button { cursor: pointer; border: none; background: none; }
    img { max-width: 100%; display: block; }

    /* ---------- Background (exact Figma export) ---------- */
    .bg-wrap { position: absolute; inset: 0; overflow: hidden; pointer-events: none; z-index: 0; }
    .bg-gradient, .bg-grid { position: absolute; left: 0; width: 100%; pointer-events: none; z-index: 0; }
    .bg-gradient {
      top: calc(226 * var(--s));
      height: calc(1953 * var(--s));
      background: url("data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTcyOCIgaGVpZ2h0PSIxOTUzIiB2aWV3Qm94PSIwIDAgMTcyOCAxOTUzIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPgo8ZyBmaWx0ZXI9InVybCgjZikiPjxwYXRoIGQ9Ik04MjYuNDEzIDQwMEwxNzI4IDQwMFYxNTYxSDBMMCA0MDBIODI2LjQxM1oiIGZpbGw9InVybCgjcCkiLz48L2c+CjxkZWZzPgo8ZmlsdGVyIGlkPSJmIiB4PSItNDAwIiB5PSIwIiB3aWR0aD0iMjUyOCIgaGVpZ2h0PSIxOTYxIiBmaWx0ZXJVbml0cz0idXNlclNwYWNlT25Vc2UiIGNvbG9yLWludGVycG9sYXRpb24tZmlsdGVycz0ic1JHQiI+PGZlRmxvb2QgZmxvb2Qtb3BhY2l0eT0iMCIgcmVzdWx0PSJiIi8+PGZlQmxlbmQgaW49IlNvdXJjZUdyYXBoaWMiIGluMj0iYiIgcmVzdWx0PSJzIi8+PGZlR2F1c3NpYW5CbHVyIHN0ZERldmlhdGlvbj0iMjAwIi8+PC9maWx0ZXI+CjxsaW5lYXJHcmFkaWVudCBpZD0icCIgeDE9Ii0xMDIuNzM4IiB5MT0iMTAxMS44OCIgeDI9IjE1NzMuNTciIHkyPSItNzguOTkxOSIgZ3JhZGllbnRVbml0cz0idXNlclNwYWNlT25Vc2UiPjxzdG9wIG9mZnNldD0iMC4yMzg4MiIgc3RvcC1jb2xvcj0iI0ZGOUQ3NCIvPjxzdG9wIG9mZnNldD0iMC44MjMwOTMiIHN0b3AtY29sb3I9IiMyQzc1Q0YiIHN0b3Atb3BhY2l0eT0iMC45Ii8+PHN0b3Agb2Zmc2V0PSIxIiBzdG9wLWNvbG9yPSIjRkE1MzA0Ii8+PC9saW5lYXJHcmFkaWVudD4KPC9kZWZzPjwvc3ZnPgo=") center top / 100% 100% no-repeat;
      transition: top .4s;
    }
    .bg-grid { top: calc(531 * var(--s)); height: calc(1190.4 * var(--s)); }
    .bg-grid::before, .bg-grid::after {
      content: ""; position: absolute; left: 0; right: 0;
      background: var(--grid-img) left top / 100% auto no-repeat;
    }
    /* two Figma grid tiles overlap by 15.6px so line spacing stays even */
    .bg-grid::before { top: 0; height: calc(591 * var(--s)); }
    .bg-grid::after { top: calc(587.4 * var(--s)); height: calc(603 * var(--s)); }
    body.is-done .bg-gradient { top: calc(-120 * var(--s)); }
    body.is-done .bg-grid {
      top: calc(120 * var(--s));
      height: calc(603 * var(--s));
      background: url("<?php echo esc_url( $vits ); ?>/assets/thankyou-grid.png") center center / 100% 100% no-repeat;
      mix-blend-mode: screen;
    }
    body.is-done .bg-grid::before,
    body.is-done .bg-grid::after { display: none; }

    /* ---------- NAV ---------- */
    header.nav {
      position: sticky;
      top: 0;
      z-index: 50;
      width: 100%;
      background: #fff;
    }
    .nav-inner {
      width: min(100%, var(--max));
      margin: 0 auto;
      padding: 28px var(--gutter) 22px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 24px;
    }
    .logo-img { height: 48px; width: auto; }
    nav.links {
      display: flex;
      align-items: center;
      gap: 42px;
    }
    nav.links a {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 13px;
      font-weight: 500;
      letter-spacing: 1.6px;
      text-transform: uppercase;
      color: var(--navy);
      height: 51px;
      padding: 0 26px;
      border-radius: 999px;
      background: transparent;
      position: relative;
      transition: background .2s ease, color .2s ease;
    }
    nav.links a:not(.contact-btn):hover,
    nav.links a:not(.contact-btn):active,
    nav.links a:not(.contact-btn).active {
      background: transparent;
      color: var(--navy);
    }
    nav.links a:not(.contact-btn):hover::after,
    nav.links a:not(.contact-btn):active::after,
    nav.links a:not(.contact-btn).active::after {
      content: "";
      position: absolute;
      left: 26px;
      right: 26px;
      bottom: 12px;
      height: 1px;
      background: var(--navy);
    }
    nav.links a.contact-btn {
      background: var(--navy);
      color: #fff;
    }
    nav.links a.contact-btn:hover,
    nav.links a.contact-btn:active,
    nav.links a.contact-btn:focus-visible {
      background: var(--navy);
      color: #fff;
      box-shadow: none;
    }
    .burger {
      display: none;
      flex-direction: column;
      gap: 5px;
      padding: 8px;
    }
    .burger span {
      width: 22px;
      height: 2px;
      background: var(--navy);
      border-radius: 2px;
    }
    @media (max-width: 860px) {
      nav.links {
        position: fixed;
        inset: 76px 16px auto;
        background: #fff;
        flex-direction: column;
        align-items: flex-start;
        gap: 18px;
        padding: 24px;
        border-radius: 16px;
        box-shadow: 0 16px 40px rgba(33,33,70,.12);
        transform: translateY(-12px);
        opacity: 0;
        pointer-events: none;
        transition: .25s ease;
      }
      nav.links.open {
        opacity: 1;
        pointer-events: auto;
        transform: none;
      }
      .burger { display: flex; }
      nav.links span.contact-btn {
        margin-top: 18px;
        font-size: 14px;
        padding: 0 30px;
        background: var(--navy);
      }
    }

    /* ---------- Content ---------- */
    nav.links a.contact-btn { background: #536589; }
    nav.links span.contact-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 13px;
      font-weight: 500;
      letter-spacing: 1.6px;
      text-transform: uppercase;
      height: 51px;
      padding: 0 26px;
      border-radius: 999px;
      background: #536589;
      color: #fff;
      pointer-events: none;
      cursor: default;
    }
    .contact-hero { position: relative; z-index: 1; }
    .contact-inner { width: min(1542px, calc(100% - 2 * var(--gutter))); margin: 0 auto; padding: 100px 0 140px; }
    .contact-title { text-align: center; color: var(--blue); font-size: clamp(28px, 2.78vw, 48px); font-weight: 600; line-height: 1.3; margin-bottom: clamp(80px, 8.1vw, 140px); }
    .form-label, .presence h2 { display: block; text-align: center; color: #fff; font-size: clamp(22px, 2.08vw, 36px); font-weight: 600; }
    .presence h2 { font-size: clamp(28px, 2.6vw, 44px); }
    .form-label { margin-bottom: 62px; }
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 40px 47px; }
    .field, .message, .card { border: 1px solid rgba(255,255,255,.45); border-radius: 16px; background: rgba(255,255,255,.2); -webkit-backdrop-filter: blur(12px); backdrop-filter: blur(12px); }
    .field { display: flex; align-items: center; gap: 20px; min-height: 61px; padding: 0 20px; cursor: text; }
    .field span { color: #536589; font-size: 16px; white-space: nowrap; }
    .field input { flex: 1; min-width: 0; height: 59px; border: 0; background: transparent; outline: none; color: var(--navy); font-size: 16px; font-weight: 500; }
    .message { display: block; width: 100%; height: 274px; margin-top: 40px; padding: 20px; resize: none; outline: none; color: var(--navy); font-size: 16px; font-weight: 500; }
    .message::placeholder { color: #536589; font-weight: 400; }
    .field:focus-within, .message:focus { border-color: var(--blue); }
    .field.invalid, .message.invalid { border-color: #c0392b; background: rgba(255,255,255,.55); }
    .field-error { display: none; margin: 8px 4px 0; font-size: 14px; color: #8d1d1d; }
    .field-error.show { display: block; }
    .form-actions { display: flex; justify-content: flex-end; margin-top: 40px; }
    .submit {
      position: relative;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: #536589;
      color: #fff;
      border-radius: 999px;
      height: 51px;
      padding: 0 30px;
      font-size: 14.5px;
      font-weight: 600;
      text-transform: uppercase;
      transition: background .25s ease, opacity .25s ease;
    }
    .submit::after {
      content: "\2192";
      display: none;
      margin-left: 10px;
      font-size: 16px;
    }
    .submit:disabled {
      opacity: .45;
      cursor: not-allowed;
      pointer-events: none;
    }
    form.is-ready .submit:not(:disabled) {
      background: var(--navy);
      opacity: 1;
      cursor: pointer;
    }
    form.is-ready .submit:not(:disabled):hover,
    form.is-ready .submit:not(:disabled):active,
    form.is-ready .submit:not(:disabled):focus-visible {
      background: var(--navy);
      color: #fff;
    }
    form.is-ready .submit:not(:disabled):hover::after,
    form.is-ready .submit:not(:disabled):active::after,
    form.is-ready .submit:not(:disabled):focus-visible::after {
      display: inline;
    }
    form.is-sending .submit { color: transparent; cursor: progress; pointer-events: none; }
    form.is-sending .submit::after { content: ""; position: absolute; left: 50%; top: 50%; width: 16px; height: 16px; margin: -8px 0 0 -8px; border: 2px solid rgba(255,255,255,.35); border-top-color: #fff; border-radius: 50%; animation: vits-spin .7s linear infinite; }
    @keyframes vits-spin { to { transform: rotate(360deg); } }

    /* ---------- Completed state ---------- */
    .done { display: none; text-align: center; padding-top: 40px; }
    .done p { color: #fff; font-size: clamp(24px, 2.78vw, 48px); line-height: 1.3; }
    .heart { width: clamp(180px, 16vw, 280px); height: auto; margin: 0 auto 28px; mix-blend-mode: screen; }
    body.is-done .done { display: block; }
    body.is-done form, body.is-done .contact-title { display: none; }

    /* ---------- Our presence ---------- */
    .presence { margin-top: 140px; }
    body.is-done .presence { margin-top: 220px; }
    .presence > p { max-width: 821px; margin: 16px auto 62px; text-align: center; color: #fff; font-size: 16px; font-weight: 500; line-height: 1.35; }
    .cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 28px; }
    .card { padding: 40px; font-size: 16px; line-height: 1.35; box-shadow: none; }
    .card h3 { font-size: 20px; font-weight: 500; margin-bottom: 16px; }
    .card p + p { margin-top: 1.35em; }
    .card.regional p { line-height: 1.85; }
    .contact-bar { margin-top: 28px; padding: 20px; display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 8px 16px; font-size: 16px; }
    .contact-bar .mail { text-decoration: underline; }
    .social { display: flex; gap: 16px; }
    .social a, .social svg { width: 34px; height: 34px; display: block; }

    @media (max-width: 800px) {
      .contact-inner { width: calc(100% - 40px); padding: 40px 0 64px; }
      .contact-title { margin-bottom: 80px; }
      .form-label { margin-bottom: 32px; }
      .form-grid, .cards { grid-template-columns: minmax(0, 1fr); gap: 16px; }
      .contact-title br { display: none; }
      .message { margin-top: 16px; }
      .form-actions { justify-content: center; margin-top: 16px; }
      .presence > p { margin-bottom: 32px; }
      .card { padding: 32px; }
      .social { flex-basis: 100%; justify-content: center; margin-top: 8px; }
      .sep { display: none; }
      .bg-gradient { top: -260px; height: 2600px; background-size: auto 100%; background-position: 30% top; }
      .bg-grid { top: 340px; height: 1100px; }
      .bg-grid::before { height: 100%; background-size: 1200px auto; background-position: 30% 0; background-repeat: repeat-y; }
      .bg-grid::after { display: none; }
      body.is-done .bg-gradient { top: -320px; }
      body.is-done .bg-grid { top: 90px; height: 603px; background: url("<?php echo esc_url( $vits ); ?>/assets/thankyou-grid.png") center center / 100% 100% no-repeat; mix-blend-mode: screen; }
      body.is-done .bg-grid::before, body.is-done .bg-grid::after { display: none; }
    }

    /* ---------- SCROLL ANIMATIONS ---------- */
    .reveal { opacity: 0; transform: translateY(48px); transition: opacity 1.2s ease var(--d, 0s), transform 1.6s cubic-bezier(.22,1,.36,1) var(--d, 0s); }
    .reveal.in { opacity: 1; transform: none; }
    @media (prefers-reduced-motion: reduce) { .reveal { opacity: 1; transform: none; } }
    body.is-done .done > * { animation: vits-rise 1.6s cubic-bezier(.22,1,.36,1) both; }
    body.is-done .done p { animation-delay: .25s; }
    @keyframes vits-rise { from { opacity: 0; transform: translateY(48px); } }
    @media (prefers-reduced-motion: reduce) { body.is-done .done > * { animation: none; } }
  </style>
<style>
  /* Contact: designer's exported backgrounds */
  .bg-gradient, .bg-grid { display: none !important; }
  .bg-wrap {
    background: url("<?php echo esc_url( $vits ); ?>/assets/bg/contact.webp") center top / 100% 100% no-repeat;
    -webkit-mask-image: linear-gradient(180deg, transparent 0%, #000 10%, #000 90%, transparent 100%);
    mask-image: linear-gradient(180deg, transparent 0%, #000 10%, #000 90%, transparent 100%);
  }
  body.is-done .bg-wrap { background: url("<?php echo esc_url( $vits ); ?>/assets/bg/thanks.webp") center top / 100% 100% no-repeat; }
  @media (max-width: 800px) {
    .bg-wrap { background: url("<?php echo esc_url( $vits ); ?>/assets/bg/contact-m.webp") center top / 100% 100% no-repeat; }
    body.is-done .bg-wrap { background: url("<?php echo esc_url( $vits ); ?>/assets/bg/thanks-m.webp") center top / 100% 100% no-repeat; }
  }

  /* Contact: as in Figma */
  @media (min-width: 801px) {
    .contact-inner { padding-bottom: calc(245 * var(--s)); }
    body:not(.is-done) .bg-grid { opacity: .55; }
    .form-label { text-shadow: 0 1px 12px rgba(33,33,70,.45); }
  }
  @media (min-width: 801px) and (max-width: 1500px) {
    .form-label { color: var(--blue); text-shadow: none; }
    body:not(.is-done) .bg-gradient { height: calc(100% - 226 * var(--s)); }
  }
  @media (max-width: 800px) {
    body:not(.is-done) .bg-gradient { top: 70px; height: calc(100% - 70px); background: linear-gradient(180deg, #fde0d3 0%, #fca680 13%, #ec9c83 27%, #b99398 43%, #8d92b4 58%, #5c86c6 82%, #8c7f9b 100%); }
    body:not(.is-done) .bg-grid { opacity: .5; }
    .presence h2 { font-size: 36px; }
    .contact-bar .sep { display: inline; }
    .contact-bar .sep ~ .sep { display: none; }
  }
</style>
<?php include __DIR__ . '/inc/figma-shared.php'; ?>
</head>
<body>
  <div class="bg-wrap" aria-hidden="true"><div class="bg-gradient"></div><div class="bg-grid"></div></div>

  <header class="nav">
    <div class="nav-inner">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo-link">
        <img src="<?php echo esc_url( $vits ); ?>/assets/logo.svg" alt="VITS — Value Innovation Technology Solutions" class="logo-img">
      </a>
      <nav class="links" id="navLinks">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
        <a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">About Us</a>
        <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Our Offering</a>
        <span class="contact-btn is-current" aria-current="page">Contact Us</span>
      </nav>
      <button class="burger" id="burgerBtn" aria-label="Toggle menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </header>

  <main class="contact-hero">
    <div class="contact-inner">
      <h1 class="contact-title">Our Team Is Here To Provide <br>Prompt &amp; Helpful Assistance!</h1>

      <form id="contactForm" novalidate>
        <label class="form-label" for="name">Drop In Your Details</label>
        <div class="form-grid">
          <label class="field"><span>Name*</span><input id="name" name="name" type="text" autocomplete="name" required></label>
          <label class="field"><span>Phone no.*</span><input id="phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" required></label>
          <label class="field"><span>Email Address*</span><input id="email" name="email" type="email" inputmode="email" autocomplete="email" required></label>
          <label class="field"><span>Job Title*</span><input id="job" name="job" type="text" autocomplete="organization-title" required></label>
          <label class="field"><span>Company*</span><input id="company" name="company" type="text" autocomplete="organization" required></label>
          <label class="field"><span>City*</span><input id="city" name="city" type="text" autocomplete="address-level2" required></label>
        </div>
        <textarea class="message" id="message" name="message" placeholder="Enter your message..." aria-label="Your message" required></textarea>
        <p class="field-error" id="formError" role="alert"></p>
        <div class="form-actions"><button class="submit" type="submit" disabled>Submit</button></div>
      </form>

      <div class="done" id="done">
        <img class="heart" src="<?php echo esc_url( $vits ); ?>/assets/thankyou-heart.png" alt="">
        <p>Thank You For Reaching Out!<br>Our Team Will Review Your Request<br>And Provide Prompt Assistance.</p>
      </div>

      <footer class="presence">
        <h2>Our Presence</h2>
        <p>With a strong presence across multiple regions in India, Venkatesh IT Solutions continues to serve its customers through an established network, retail outlets and business operations across the country.</p>
        <div class="cards">
          <div class="card"><h3>Registered Office</h3><p>Sati Nivas, Flat 1A, 10 Chowringhee Lane.<br>Kolkata - 700016, West Bengal, India.</p></div>
          <div class="card"><h3>Retail presence</h3><p>eMall: 6, Chittaranjan Avenue (Central Avenue),<br>Kolkata – 700072, West Bengal, India.</p></div>
          <div class="card regional"><h3>Regional Offices</h3><p>Our business presence extends across the following states and regions:</p><p>West Bengal | Odisha | Jharkhand | Maharashtra | Gujarat | Goa | Rajasthan | New Delhi | North Eastern States</p></div>
        </div>
        <div class="card contact-bar">
          <a href="tel:+918100284967">+91 8100284967</a> <span class="sep" aria-hidden="true">|</span>
          <a href="tel:+919830800406">+91 9830800406</a> <span class="sep" aria-hidden="true">|</span>
          <a href="tel:+919830013335">+91 9830013335</a> <span class="sep" aria-hidden="true">|</span>
          <a class="mail" href="mailto:admin@venkatesh-it.co.in">admin@venkatesh-it.co.in</a>
          <div class="social">
            <a href="https://www.instagram.com/venkatesh_itsolutions?stkn=YTZ5bTV4NXprcGNl" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><svg viewBox="0 0 53 53" aria-hidden="true"><path fill="currentColor" d="M36.1025 7.16511C38.6586 7.17274 41.1078 8.19151 42.9152 9.99893C44.7226 11.8063 45.7414 14.2555 45.749 16.8116V36.1025C45.7414 38.6586 44.7226 41.1078 42.9152 42.9152C41.1078 44.7226 38.6586 45.7414 36.1025 45.749H16.8116C14.2555 45.7414 11.8063 44.7226 9.99893 42.9152C8.19151 41.1078 7.17274 38.6586 7.16511 36.1025V16.8116C7.17274 14.2555 8.19151 11.8063 9.99893 9.99893C11.8063 8.19151 14.2555 7.17274 16.8116 7.16511H36.1025ZM36.1025 3.30713H16.8116C9.38398 3.30713 3.30713 9.38398 3.30713 16.8116V36.1025C3.30713 43.5301 9.38398 49.607 16.8116 49.607H36.1025C43.5301 49.607 49.607 43.5301 49.607 36.1025V16.8116C49.607 9.38398 43.5301 3.30713 36.1025 3.30713Z"/><path fill="currentColor" d="M38.9963 16.8114C38.424 16.8114 37.8645 16.6417 37.3886 16.3237C36.9127 16.0058 36.5418 15.5538 36.3228 15.0251C36.1038 14.4963 36.0465 13.9145 36.1581 13.3531C36.2698 12.7918 36.5454 12.2762 36.9501 11.8715C37.3548 11.4668 37.8704 11.1912 38.4317 11.0795C38.9931 10.9679 39.5749 11.0252 40.1037 11.2442C40.6324 11.4632 41.0844 11.8341 41.4023 12.31C41.7203 12.7859 41.89 13.3453 41.89 13.9177C41.8908 14.2979 41.8165 14.6746 41.6714 15.026C41.5263 15.3775 41.3132 15.6968 41.0443 15.9657C40.7754 16.2345 40.4561 16.4477 40.1046 16.5928C39.7532 16.7379 39.3765 16.8122 38.9963 16.8114Z"/><path fill="currentColor" d="M26.4573 18.7398C27.9836 18.7398 29.4756 19.1924 30.7446 20.0404C32.0137 20.8883 33.0028 22.0935 33.5869 23.5036C34.1709 24.9137 34.3238 26.4654 34.026 27.9623C33.7282 29.4593 32.9933 30.8343 31.914 31.9135C30.8348 32.9928 29.4597 33.7277 27.9628 34.0255C26.4658 34.3233 24.9142 34.1704 23.5041 33.5864C22.094 33.0023 20.8888 32.0132 20.0409 30.7441C19.1929 29.4751 18.7403 27.9831 18.7403 26.4568C18.7425 24.4108 19.5562 22.4492 21.003 21.0025C22.4497 19.5557 24.4113 18.742 26.4573 18.7398ZM26.4573 14.8818C24.168 14.8818 21.9301 15.5607 20.0266 16.8326C18.1231 18.1044 16.6395 19.9122 15.7634 22.0273C14.8873 24.1423 14.6581 26.4696 15.1047 28.715C15.5514 30.9603 16.6538 33.0227 18.2726 34.6415C19.8913 36.2603 21.9538 37.3627 24.1991 37.8093C26.4445 38.256 28.7718 38.0267 30.8868 37.1507C33.0019 36.2746 34.8096 34.791 36.0815 32.8875C37.3534 30.984 38.0323 28.7461 38.0323 26.4568C38.0323 23.3869 36.8128 20.4428 34.642 18.2721C32.4713 16.1013 29.5272 14.8818 26.4573 14.8818Z"/></svg></a>
            <a href="https://www.facebook.com/share/1D53y5ibPW/?mibextid=wwXIfr" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><svg viewBox="0 0 53 53" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" d="M49.607 26.5967C49.607 13.8126 39.2412 3.44678 26.4571 3.44678C13.6729 3.44678 3.30713 13.8126 3.30713 26.5967C3.30713 38.151 11.7713 47.7282 22.8399 49.4665V33.2905H16.9604V26.5967H22.8399V21.4965C22.8399 15.6956 26.2969 12.4887 31.5841 12.4887C34.1172 12.4887 36.767 12.9413 36.767 12.9413V18.6389H33.8464C30.9723 18.6389 30.0732 20.4227 30.0732 22.2561V26.5967H36.4932L35.468 33.2905H30.0742V49.4686C41.1428 47.7313 49.607 38.1541 49.607 26.5967Z"/></svg></a>
          </div>
        </div>
      </footer>
    </div>
  </main>
  <script>
window.VITS_AJAX_URL = <?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>;
window.VITS_AJAX_NONCE = <?php echo wp_json_encode( wp_create_nonce( 'vits_enquiry' ) ); ?>;
</script>
<script>
    const burger = document.getElementById("burgerBtn");
    const navLinks = document.getElementById("navLinks");
    burger.addEventListener("click", () => {
      const open = navLinks.classList.toggle("open");
      burger.setAttribute("aria-expanded", open);
    });
    const form = document.getElementById("contactForm");
    const submitBtn = form.querySelector(".submit");
    let sending = false;
    const syncSubmit = (event) => {
      if (event && event.target) {
        (event.target.closest(".field") || event.target).classList.remove("invalid");
      }
      document.getElementById("formError").classList.remove("show");
      const ready = [...form.elements].filter((el) => el.required).every((el) => el.value.trim());
      form.classList.toggle("is-ready", ready);
      submitBtn.disabled = !ready || sending;
    };
    form.addEventListener("input", syncSubmit);
    form.addEventListener("change", syncSubmit);
    form.addEventListener("submit", (event) => {
      event.preventDefault();
      if (sending) return;
      const name = form.elements["name"].value.trim();
      const phone = form.phone.value.trim();
      const email = form.email.value.trim();
      const message = form.message.value.trim();
      const phoneOk = /^(?:\+91[\s-]?)?[6-9]\d{9}$/.test(phone.replace(/\s/g, ""));
      const emailOk = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/i.test(email);
      form.querySelectorAll(".invalid").forEach((el) => el.classList.remove("invalid"));
      const error = document.getElementById("formError");
      const problems = [];
      if (!name) { form.elements["name"].closest(".field").classList.add("invalid"); problems.push("Name is required."); }
      if (!phoneOk) { form.phone.closest(".field").classList.add("invalid"); problems.push("Enter a valid 10-digit phone number."); }
      if (!emailOk) { form.email.closest(".field").classList.add("invalid"); problems.push("Enter a valid email address."); }
      [["job", "Job title"], ["company", "Company"], ["city", "City"]].forEach(([key, label]) => {
        if (!form.elements[key].value.trim()) { form.elements[key].closest(".field").classList.add("invalid"); problems.push(label + " is required."); }
      });
      if (!message) { form.message.classList.add("invalid"); problems.push("Message is required."); }
      if (problems.length) {
        error.textContent = problems[0];
        error.classList.add("show");
        return;
      }
      error.classList.remove("show");
      sending = true;
      submitBtn.disabled = true;
      form.classList.add("is-sending");
      const stopSending = () => {
        sending = false;
        const ready = [...form.elements].filter((el) => el.required).every((el) => el.value.trim());
        submitBtn.disabled = !ready;
        form.classList.remove("is-sending");
      };
      const finish = () => {
        document.body.classList.add("is-done");
        window.scrollTo({ top: 0, behavior: "smooth" });
      };
      if (!window.VITS_AJAX_URL) {
        finish();
        return;
      }
      const data = new FormData(form);
      data.append("action", "vits_enquiry");
      data.append("nonce", window.VITS_AJAX_NONCE || "");
      fetch(window.VITS_AJAX_URL, { method: "POST", body: data, credentials: "same-origin" })
        .then((res) => res.json())
        .then((json) => {
          if (!json.success) {
            stopSending();
            error.textContent = (json.data && json.data.message) || "Could not send the form.";
            error.classList.add("show");
            return;
          }
          finish();
        })
        .catch(() => {
          stopSending();
          error.textContent = "Could not send your message. Please try again, or email admin@venkatesh-it.co.in.";
          error.classList.add("show");
        });
    });
  </script>
  <script>
    (() => {
      if (!("IntersectionObserver" in window) || matchMedia("(prefers-reduced-motion: reduce)").matches) return;
      const show = new IntersectionObserver((entries) => entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        const el = entry.target;
        show.unobserve(el);
        el.classList.add("in");
        // drop the helper classes afterwards so hover effects behave normally
        if (el.classList.contains("reveal")) setTimeout(() => el.classList.remove("reveal", "in"), 2400);
      }), { threshold: 0.15 });
      [".contact-title", ".form-label", ".field", ".message", ".form-actions", ".presence h2", ".presence > p", ".cards .card", ".contact-bar"].forEach((selector) => {
        document.querySelectorAll(selector).forEach((el, i) => {
          el.style.setProperty("--d", (i % 6) * 0.15 + "s");
          el.classList.add("reveal");
          show.observe(el);
        });
      });
    })();
  </script>
</body>
</html>
