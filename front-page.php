<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$vits = get_stylesheet_directory_uri();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>VITS — Designed to perform. Built to last.</title>
  <meta name="description" content="For over 30 years, VITS has been integrating AV and IT to help organisations connect, communicate and operate smarter.">
  <link rel="icon" href="<?php echo esc_url( $vits ); ?>/assets/logo.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&display=swap" rel="stylesheet">
  <style>
    :root {
      --navy: #212146;
      --ink: #001D42;
      --blue: #667EE5;
      --card: #E9EDF5;
      --white: #ffffff;
      --orange: #FF9D74;
      --gutter: clamp(20px, 5.38vw, 93px);
      --max: 1728px;
      --content: 1542px;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    html, body { overflow-x: hidden; }
    body {
      font-family: "DM Sans", sans-serif;
      color: var(--navy);
      background: var(--white);
    }
    img { max-width: 100%; display: block; }
    a { text-decoration: none; color: inherit; }
    button { font-family: inherit; cursor: pointer; border: none; background: none; }
    :focus-visible { outline: 3px solid var(--blue); outline-offset: 2px; }

    .wrap {
      width: min(100%, var(--max));
      margin: 0 auto;
      padding: 0 var(--gutter);
    }

    /* ---------- NAV ---------- */
    body.admin-bar header.nav { top: 32px; }
    @media (max-width: 782px) { body.admin-bar header.nav { top: 46px; } }
    header.nav {
      position: sticky;
      top: 0;
      z-index: 50;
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
    .pill-solid {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: var(--navy);
      color: #fff;
      border-radius: 999px;
      height: 51px;
      padding: 0 28px;
      letter-spacing: 1.4px;
      font-size: 12px;
      font-weight: 600;
      text-transform: uppercase;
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

    /* ---------- HERO ---------- */
    .hero { background: linear-gradient(180deg, #1a1b22 0%, #1c2740 45%, #6d5a70 82%, #c98a80 100%); position: relative; overflow: hidden; }
    .hero-bg { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: bottom; -webkit-mask-image: linear-gradient(180deg, #000 60%, transparent); mask-image: linear-gradient(180deg, #000 60%, transparent); }
    .hero-inner { position: relative; z-index: 1; width: min(100%, var(--max)); margin: 0 auto; padding: 60px var(--gutter) 80px; display: grid; grid-template-columns: 1.1fr 1fr; gap: 5%; align-items: center; color: #fff; }
    .hero-art { width: 100%; max-width: 770px; height: auto; }
    .hero h1 { font-size: clamp(28px, 2.78vw, 48px); font-weight: 600; line-height: 1.25; margin-bottom: 28px; }
    .hero p { font-size: clamp(14px, .93vw, 16px); line-height: 1.35; margin-bottom: 20px; max-width: 625px; }
    .btn-outline { display: inline-flex; align-items: center; justify-content: center; height: 51px; padding: 0 30px; border-radius: 999px; border: 1px solid #E9EDF5; color: #fff; font-size: 14px; font-weight: 600; text-transform: uppercase; white-space: nowrap; gap: 10px; transition: background .2s ease, color .2s ease, border-color .2s ease; }
    .btn-outline::after { content: "\2192"; display: none; font-size: 16px; }
    .btn-outline:hover,
    .btn-outline:active,
    .btn-outline:focus-visible {
      background: #fff;
      border-color: #fff;
      color: var(--navy);
    }
    .btn-outline:hover::after,
    .btn-outline:active::after,
    .btn-outline:focus-visible::after { display: inline; }
    .hero .btn-outline { margin-top: 8px; }

    /* ---------- BANNER ---------- */
    .banner { background: linear-gradient(180deg, #c98a80 0%, rgba(255,255,255,0) 100%), linear-gradient(105deg, #8f9bd0 0%, #7a86c4 40%, #f2763f 100%); padding: 64px 0 96px; }
    .banner-card { position: relative; overflow: hidden; border-radius: 29px; background: rgba(50,76,255,.17); min-height: clamp(420px, 40vw, 694px); display: flex; align-items: center; justify-content: center; padding: 48px 24px; color: #fff; }
    .banner-globe { position: absolute; left: 50%; top: -9%; width: 53%; max-width: none; opacity: .28; filter: blur(3px); pointer-events: none; }
    .banner-cluster { position: relative; display: flex; flex-direction: column; gap: 15px; }
    .banner-row { display: flex; align-items: center; gap: clamp(12px, 3vw, 40px); }
    .banner-cluster > .banner-row:first-child {
      align-items: flex-start;
      gap: clamp(24px, 3vw, 48px);
    }
    .banner-card h2 { font-size: clamp(36px, 4.63vw, 80px); font-weight: 600; line-height: 1; white-space: nowrap; }
    .banner-tag {
      max-width: 268px;
      margin-top: 0.12em;
      font-size: clamp(14px, 1.2vw, 20.7px);
      font-weight: 700;
      line-height: 1.15;
    }
    .banner-card .btn-outline { flex: 1; }

    /* ---------- OFFERINGS ---------- */
    .offerings {
      background: #fff;
      padding: 28px 0 80px;
    }
    .offer-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 48px;
    }
    .offer-head h2 {
      font-size: clamp(36px, 3.7vw, 64px);
      font-weight: 600;
      color: var(--blue);
      letter-spacing: -0.03em;
    }
    .offer-head .pill-solid:hover {
      background: #fff;
      color: var(--navy);
      box-shadow: inset 0 0 0 1px var(--navy);
    }
    .offer-track-wrap {
      position: relative;
      overflow: visible;
    }
    .offer-track {
      --offer-gap: 24px;
      display: flex;
      gap: var(--offer-gap);
      overflow-x: auto;
      padding-bottom: 8px;
      scrollbar-width: none;
    }
    .offer-track::-webkit-scrollbar { display: none; }
    .offer-card {
      border-radius: 16px;
      flex: 0 0 calc((100% - 4 * var(--offer-gap)) / 4.5);
      width: calc((100% - 4 * var(--offer-gap)) / 4.5);
      aspect-ratio: 320 / 238;
      height: auto;
      background: var(--card);
      overflow: visible;
      isolation: isolate;
    }
    .offer-card img {
      width: 100%;
      height: 100%;
      object-fit: contain;
      object-position: center;
      display: block;
      border-radius: 16px;
      position: relative;
      z-index: 1;
    }
    .offer-nav {
      display: flex;
      justify-content: center;
      margin-top: 54px;
    }
    .offer-nav .arrows {
      width: 111px;
      height: 39px;
      border-radius: 999px;
      border: 1px solid var(--ink);
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 18px;
    }
    .offer-nav button {
      width: 28px;
      height: 28px;
      display: grid;
      place-items: center;
      color: var(--ink);
    }
    .offer-nav button:hover { opacity: .6; }
    .offer-nav button:disabled,
    .offer-nav button:disabled:hover {
      opacity: .3;
      cursor: default;
    }

    /* ---------- WHY CHOOSE US ---------- */
    .why { background: url("<?php echo esc_url( $vits ); ?>/assets/grid.svg") center bottom / 100% auto no-repeat, linear-gradient(200deg, #1e1f24 25%, #021d45 58%, #1e1f24 85%); padding: 130px var(--gutter); color: #fff; -webkit-mask-image: linear-gradient(180deg, transparent 0%, #000 7%, #000 93%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, #000 7%, #000 93%, transparent 100%); }
    .why h2 { text-align: center; font-size: clamp(32px, 2.78vw, 48px); font-weight: 600; margin-bottom: 64px; }
    .why-grid { max-width: 1250px; margin: 0 auto; display: grid; grid-template-columns: repeat(3, 1fr); grid-template-areas: "industry since service" "industry since trust" "flexible since trust" "flexible end end"; grid-template-rows: 172px 72px 100px 172px; gap: 20px; }
    .why-card { background: rgba(255,255,255,.11); border: 1px solid rgba(255,255,255,.14); border-radius: 16px; padding: 28px 32px; display: flex; flex-direction: column; justify-content: center; }
    .why-card h3 { color: #667EE5; font-size: 24px; font-weight: 500; text-transform: uppercase; line-height: 1.3; margin-bottom: 12px; }
    .why-card p { font-size: 15px; font-weight: 600; line-height: 1.35; }
    .why-industry { grid-area: industry; }
    .why-flexible { grid-area: flexible; }
    .why-service { grid-area: service; }
    .why-trust { grid-area: trust; }
    .why-since { grid-area: since; text-align: center; align-items: center; }
    .why-since h3 { margin: 0; }
    .why-year { color: #667EE5; font-size: 90px; line-height: 1.1; margin-bottom: 18px; }
    .why-iso { margin-top: 18px; background: rgba(102,126,229,.45); border-radius: 8px; padding: 6px 24px; font-size: 15px; }
    .why-end { grid-area: end; flex-direction: row; align-items: center; justify-content: space-around; gap: 24px; }
    .why-end h3 { margin: 0; }

    /* ---------- PARTNERS ---------- */
    .partners {
      background: #fff;
      overflow: hidden;
      line-height: 0;
    }
    .partners img {
      width: 100%;
      height: auto;
      max-width: none;
      display: block;
    }

    /* ---------- CTA / FOOTER ---------- */
    .cta-section {
      position: relative;
      overflow: hidden;
      padding: 0;
      scroll-margin-top: 110px;
      background:
        linear-gradient(180deg, #ffffff 0%, #ffffff 6%, rgba(255,255,255,.7) 16%, rgba(255,255,255,0) 38%),
        linear-gradient(115deg, #FA5304 0%, #c56b8a 22%, #2C75CF 48%, #d9785c 78%, #FA5304 100%);
    }
    .cta-blob {
      position: absolute;
      left: 50%;
      top: 8%;
      width: 140%;
      height: 110%;
      max-width: none;
      transform: translateX(-50%);
      pointer-events: none;
      z-index: 0;
      -webkit-mask-image: linear-gradient(180deg, transparent 0%, #000 22%, #000 100%);
      mask-image: linear-gradient(180deg, transparent 0%, #000 22%, #000 100%);
    }
    .cta-blob svg {
      width: 100%;
      height: 100%;
      max-width: none;
      display: block;
      filter: blur(48px);
    }
    .cta-grid {
      position: absolute;
      left: 50%;
      top: 18%;
      width: min(100%, 1728px);
      height: 603px;
      transform: translateX(-50%);
      object-fit: fill;
      opacity: .62;
      pointer-events: none;
      z-index: 0;
      -webkit-mask-image: linear-gradient(180deg, transparent 0%, #000 24%);
      mask-image: linear-gradient(180deg, transparent 0%, #000 24%);
    }
    .cta-heading {
      position: relative;
      z-index: 1;
      width: min(100%, var(--max));
      margin: 0 auto 16px;
      padding: 140px var(--gutter) 0;
      text-align: center;
      font-size: clamp(32px, 4.63vw, 80px);
      font-weight: 600;
      letter-spacing: 0;
      line-height: 1.05;
      color: rgba(255, 255, 255, 0.78);
    }
    .footer-card { position: relative; z-index: 1; margin-top: 16px; }
    .footer-inner { background: rgba(255,255,255,.2); padding: 40px var(--gutter); display: flex; justify-content: space-between; gap: 40px; max-width: var(--max); margin: 0 auto; }
    .footer-logo { height: 139px; width: auto; margin-bottom: 27px; }
    .footer-menu { display: flex; flex-direction: column; gap: 12px; }
    .footer-menu a { font-size: 15px; font-weight: 500; letter-spacing: 2px; text-transform: uppercase; line-height: 26px; }
    .footer-right { display: flex; flex-direction: column; align-items: flex-end; text-align: right; gap: 16px; font-size: 20px; }
    .footer-right h3 { font-size: clamp(30px, 2.3vw, 40px); font-weight: 600; color: #fff; margin-bottom: 8px; }
    .footer-right address { font-style: normal; }
    .footer-social { display: flex; gap: 30px; margin-top: 8px; }
    .footer-social img { width: 53px; height: 53px; }

    /* ---------- RESPONSIVE ---------- */
    @media (max-width: 1100px) {
      .hero-inner { grid-template-columns: 1fr; padding-top: 24px; padding-bottom: 56px; }
      .hero-art { max-width: 600px; margin: 0 auto; }
      .why-grid { grid-template-columns: 1fr 1fr; grid-template-rows: none; grid-template-areas: none; gap: 12px; }
      .why-card { grid-area: auto; }
      .why-since, .why-end { grid-column: 1 / -1; }
      .why-since { order: 1; } .why-service { order: 2; } .why-trust { order: 3; } .why-end { order: 4; }
      .why { padding: 64px var(--gutter); }
      .why-card { padding: 20px 16px; justify-content: flex-start; }
      .why-since { justify-content: center; }
      .why-card h3 { font-size: clamp(16px, 3.6vw, 22px); }
      .why-end { flex-direction: column; align-items: flex-start; gap: 8px; }
    }
    @media (max-width: 700px) {
      .banner-row, .banner-row:first-child { gap: 14px; justify-content: space-between; }
      .banner-cluster > .banner-row:first-child { align-items: flex-start; }
      .banner-card h2 { white-space: normal; font-size: 34px; max-width: 200px; }
      .banner-row:last-child h2 { text-align: right; }
      .banner-tag { max-width: 150px; font-size: 14px; }
      .banner-card .btn-outline { flex: 0 1 auto; padding: 0 16px; font-size: 12px; height: 42px; }
      .footer-inner { flex-direction: column; }
      .footer-logo { height: 90px; }
      .footer-right { align-items: flex-start; text-align: left; font-size: 15px; }
      .offer-card { flex-basis: 100%; width: 100%; }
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
      .offer-head { flex-wrap: wrap; gap: 16px; }
    }
    @media (prefers-reduced-motion: reduce) {
      html { scroll-behavior: auto; }
      * { transition: none !important; animation: none !important; }
    }

    /* ---------- SCROLL ANIMATIONS ---------- */
    .reveal { opacity: 0; transform: translateY(48px); transition: opacity 1.2s ease var(--d, 0s), transform 1.6s cubic-bezier(.22,1,.36,1) var(--d, 0s); }
    .reveal.in { opacity: 1; transform: none; }
    @media (prefers-reduced-motion: reduce) { .reveal { opacity: 1; transform: none; } }

    /* banner opens out from a small pill, as in the Figma prototype */
    .banner-card.grow { clip-path: inset(46% 46% 46% 46% round 29px); transition: clip-path 2.5s cubic-bezier(.22,1,.36,1); }
    .banner-card.grow > * { opacity: 0; transition: opacity 1.4s ease .9s; }
    .banner-card.grow.in { clip-path: inset(0 0 0 0 round 29px); }
    .banner-card.grow.in > .banner-cluster { opacity: 1; }
    .banner-card.grow.in > .banner-globe { opacity: .28; }

    /* offering cards turn dark with a glow on hover */
    .offer-track { padding: 48px 28px; margin: -48px -28px; scroll-padding: 48px 28px; }
    .offer-card { position: relative; }
    .offer-card img + img { position: absolute; inset: 0; z-index: 2; opacity: 0; transition: opacity .4s ease; border-radius: 16px; }
    .offer-card::after {
      content: "";
      position: absolute;
      inset: 6px;
      border-radius: 20px;
      z-index: 0;
      pointer-events: none;
      opacity: 0;
      background: linear-gradient(135deg, rgba(110, 99, 217, .7), rgba(246, 88, 26, .7));
      filter: blur(22px);
      transition: opacity .4s ease;
    }
    .offer-card:hover::after { opacity: 1; }
    .offer-card:hover img + img { opacity: 1; }
  </style>
<style>
  /* Home: desktop spacing as in Figma */
  @media (min-width: 861px) {
    .banner { padding-bottom: calc(170 * min(100vw, 1728px) / 1728); background: linear-gradient(180deg, rgba(255,255,255,0) 72%, #fff 100%), linear-gradient(180deg, #c98a80 0%, rgba(255,255,255,0) 100%), linear-gradient(105deg, #8f9bd0 0%, #7a86c4 40%, #f2763f 100%); }
    .offer-head { margin-bottom: calc(76 * min(100vw, 1728px) / 1728); }
    .offer-track { --offer-gap: calc(60 * min(100vw, 1728px) / 1728); }
    .offer-card { flex-basis: calc((100% - 3 * var(--offer-gap)) / 4.27); width: calc((100% - 3 * var(--offer-gap)) / 4.27); }
    .offer-nav { margin-top: calc(74 * min(100vw, 1728px) / 1728); }
    .offerings { padding-bottom: calc(200 * min(100vw, 1728px) / 1728); }
    .partners { padding-top: 0; background: #fff; }
  }
  .m-br { display: none; }
  /* Home: phone */
  @media (max-width: 700px) {
    .m-br { display: inline; }
    .banner { background: linear-gradient(180deg, #c98a80 0%, #b59aab 45%, #f3ab8b 100%); }
    .banner-card h2 { font-size: clamp(25px, 8.2vw, 34px); line-height: 1.1; white-space: nowrap; }
    .banner-card .banner-row { justify-content: space-between; gap: 10px; width: 100%; }
    .banner-cluster { width: 100%; }
    .banner-card { padding-left: 16px; padding-right: 16px; }
    .banner-tag { font-size: 13px; text-align: right; }
    .banner-row:last-child h2 { text-align: right; }
    .banner-card .btn-outline { flex: 0 1 auto; padding: 0 14px; font-size: 11px; height: 42px; }
    .offerings { background: linear-gradient(180deg, #f3ab8b 0%, #fbe0d3 45%, #fff 100%); padding-top: 56px; }
    .offerings .wrap { display: flex; flex-direction: column; }
    .offer-head { display: contents; }
    .offer-head h2 { order: 1; text-align: center; margin-bottom: 36px; }
    .offer-track-wrap { order: 2; }
    .offer-head .pill-solid { order: 3; align-self: center; margin-top: 34px; }
    .offer-nav { margin-top: 24px; }
    .partners {
      overflow-x: auto;
      overflow-y: hidden;
      -webkit-overflow-scrolling: touch;
      padding: 0;
      scrollbar-width: thin;
    }
    .partners img {
      width: 1728px;
      max-width: none;
      height: auto;
    }
  }
</style>
<?php include __DIR__ . '/inc/figma-shared.php'; ?>
</head>
<body <?php body_class(); ?>>
  <header class="nav">
    <div class="nav-inner">
      <a href="#top" class="logo-link">
        <img src="<?php echo esc_url( $vits ); ?>/assets/logo.svg" alt="VITS — Value Innovation Technology Solutions" class="logo-img">
      </a>
      <nav class="links" id="navLinks">
        <a href="#top" class="active">Home</a>
        <a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">About Us</a>
        <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Our Offering</a>
        <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="contact-btn">Contact Us</a>
      </nav>
      <button class="burger" id="burgerBtn" aria-label="Toggle menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </header>

  <section class="hero" id="top">
    <img class="hero-bg" src="<?php echo esc_url( $vits ); ?>/assets/home/hero-keyboard.jpg" alt="">
    <div class="hero-inner">
      <img class="hero-art" src="<?php echo esc_url( $vits ); ?>/assets/home/hero-cubes.png" width="770" height="752" alt="Infra, Connect, Systems, Transform, Integrate, Secure">
      <div>
        <h1>Build A business that<br>technology can’t hold back</h1>
        <p>For over 30 years, we have been integrating AV and IT to help organisations connect, communicate and operate smarter.</p>
        <p>From strategy and consultation to design, integration and lifecycle support, we bring together world class technology and deep industry expertise to deliver solutions that work seamlessly and evolve with your business.</p>
        <a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>" class="btn-outline">Explore More</a>
      </div>
    </div>
  </section>

  <section class="banner">
    <div class="wrap">
      <div class="banner-card">
        <img class="banner-globe" src="<?php echo esc_url( $vits ); ?>/assets/home/globe.png" alt="">
        <div class="banner-cluster">
          <div class="banner-row">
            <h2>Designed<br class="m-br"> to perform</h2>
            <p class="banner-tag">Technology that works<br>behind your business.</p>
          </div>
          <div class="banner-row">
            <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="btn-outline">Explore Our Solutions</a>
            <h2>Built<br class="m-br"> to last</h2>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="offerings" id="offerings">
    <div class="wrap">
      <div class="offer-head">
        <h2>Our Offerings</h2>
        <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="pill-solid">Learn More</a>
      </div>
      <div class="offer-track-wrap">
        <div class="offer-track" id="offerTrack">
          <article class="offer-card"><img src="<?php echo esc_url( $vits ); ?>/assets/offerings/retail.svg" alt="Infrastructure Deployment"><img src="<?php echo esc_url( $vits ); ?>/assets/offerings/retail-dark.svg" alt="" aria-hidden="true"></article>
          <article class="offer-card"><img src="<?php echo esc_url( $vits ); ?>/assets/offerings/datacentre.svg" alt="Retail"><img src="<?php echo esc_url( $vits ); ?>/assets/offerings/datacentre-dark.svg" alt="" aria-hidden="true"></article>
          <article class="offer-card"><img src="<?php echo esc_url( $vits ); ?>/assets/offerings/security.svg" alt="Security, Surveillance &amp; Video Analytics"><img src="<?php echo esc_url( $vits ); ?>/assets/offerings/security-dark.svg" alt="" aria-hidden="true"></article>
          <article class="offer-card"><img src="<?php echo esc_url( $vits ); ?>/assets/offerings/infrastructure.svg" alt="Annual Maintenance &amp; FMS Support"><img src="<?php echo esc_url( $vits ); ?>/assets/offerings/infrastructure-dark.svg" alt="" aria-hidden="true"></article>
          <article class="offer-card"><img src="<?php echo esc_url( $vits ); ?>/assets/offerings/av.svg" alt="Audio Visual Solutions"><img src="<?php echo esc_url( $vits ); ?>/assets/offerings/av-dark.svg" alt="" aria-hidden="true"></article>
          <article class="offer-card"><img src="<?php echo esc_url( $vits ); ?>/assets/offerings/networking.svg" alt="Networking"><img src="<?php echo esc_url( $vits ); ?>/assets/offerings/networking-dark.svg" alt="" aria-hidden="true"></article>
          <article class="offer-card"><img src="<?php echo esc_url( $vits ); ?>/assets/offerings/banking.svg" alt="Banking"><img src="<?php echo esc_url( $vits ); ?>/assets/offerings/banking-dark.svg" alt="" aria-hidden="true"></article>
          <article class="offer-card"><img src="<?php echo esc_url( $vits ); ?>/assets/offerings/amc.svg" alt="Modular Data Centres"><img src="<?php echo esc_url( $vits ); ?>/assets/offerings/amc-dark.svg" alt="" aria-hidden="true"></article>
        </div>
        <div class="offer-nav">
          <div class="arrows">
            <button id="offerPrev" aria-label="Previous offerings">
              <svg width="18" height="12" viewBox="0 0 18 12" fill="none"><path d="M6 1L1 6l5 5M1 6h16" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
            <button id="offerNext" aria-label="Next offerings">
              <svg width="18" height="12" viewBox="0 0 18 12" fill="none"><path d="M12 1l5 5-5 5M17 6H1" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="why">
    <h2>Why Choose Us?</h2>
    <div class="why-grid">
      <div class="why-card why-industry"><h3>Industry<br>Partnership</h3><p>Strong Associations With Leading OEMs And Industry Bodies.</p></div>
      <div class="why-card why-flexible"><h3>Flexible &amp;<br>Scalable</h3><p>Tailor-Made Solutions That Adapt To Evolving Business Needs.</p></div>
      <div class="why-card why-since"><h3>Since</h3><div class="why-year">1995</div><p>Three Decades Of Experience In<br>Delivering Technology Solutions.</p><span class="why-iso">ISO 9001:2015 Registered</span></div>
      <div class="why-card why-service"><h3>Committed Service</h3><p>Responsive Support And Dependable Service Throughout The Journey.</p></div>
      <div class="why-card why-trust"><h3>Built On Trust</h3><p>Long-Standing Customer Relationships Built On Reliability &amp; Commitment.</p></div>
      <div class="why-card why-end"><h3>End-To-End Solutions</h3><p>From Consultation And Deployment<br>To Integration And Ongoing Support.</p></div>
    </div>
  </section>

  <section class="partners" id="about" aria-label="Our partners">
    <img src="<?php echo esc_url( $vits ); ?>/assets/partners.svg" width="1728" height="766" alt="Our partners: ASUS, Acer, HP, Wolfvision, Lenovo, Dell, Hewlett Packard Enterprise and Intel">
  </section>

  <section class="cta-section" id="contact">
    <div class="cta-blob" aria-hidden="true">
      <svg width="2021" height="1188" viewBox="0 0 1728 1381" preserveAspectRatio="xMidYMax slice" fill="none" xmlns="http://www.w3.org/2000/svg">
        <g filter="url(#ctaElementBlur)">
          <rect x="-200" y="180" width="2200" height="1400" fill="url(#ctaElementGrad)"/>
        </g>
        <defs>
          <filter id="ctaElementBlur" x="-501" y="0" width="2821" height="1988" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
            <feFlood flood-opacity="0" result="BackgroundImageFix"/>
            <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"/>
            <feGaussianBlur stdDeviation="200" result="effect1_foregroundBlur"/>
          </filter>
          <linearGradient id="ctaElementGrad" x1="41.5" y1="638.5" x2="787.641" y2="2018.45" gradientUnits="userSpaceOnUse">
            <stop stop-color="#FA5304"/>
            <stop offset="0.370192" stop-color="#2C75CF"/>
            <stop offset="0.783654" stop-color="#FA5304"/>
          </linearGradient>
        </defs>
      </svg>
    </div>
    <img class="cta-grid" src="<?php echo esc_url( $vits ); ?>/assets/grid.svg" alt="">
    <h2 class="cta-heading">Ready For A Smarter Tomorrow?</h2>
    <div class="footer-card">
      <div class="footer-inner">
        <div>
          <img src="<?php echo esc_url( $vits ); ?>/assets/logo.svg" alt="VITS" class="footer-logo">
          <nav class="footer-menu" aria-label="Footer">
            <a href="#top">Home</a>
            <a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">About Us</a>
            <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Our Offering</a>
            <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact Us</a>
          </nav>
        </div>
        <div class="footer-right">
          <h3>Reach Out To Us</h3>
          <address>Sati Nivas, Flat 1A, 10 Chowringhee Lane.<br>Kolkata - 700016, West Bengal, India.</address>
          <div>
            <a href="tel:+918100284967">+91 8100284967</a><br>
            <a href="tel:+919830800406">+91 9830800406</a><br>
            <a href="tel:+919830013335">+91 9830013335</a>
          </div>
          <a href="mailto:admin@venkatesh-it.co.in">admin@venkatesh-it.co.in</a>
          <div class="footer-social">
            <a href="https://www.instagram.com/venkatesh_itsolutions?stkn=YTZ5bTV4NXprcGNl" aria-label="Instagram" target="_blank" rel="noopener noreferrer">
              <img src="<?php echo esc_url( $vits ); ?>/assets/icon-instagram.svg" alt="" width="53" height="53">
            </a>
            <a href="https://www.facebook.com/share/1D53y5ibPW/?mibextid=wwXIfr" aria-label="Facebook" target="_blank" rel="noopener noreferrer">
              <img src="<?php echo esc_url( $vits ); ?>/assets/icon-facebook.svg" alt="" width="53" height="53">
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <script>
    const burger = document.getElementById("burgerBtn");
    const navLinks = document.getElementById("navLinks");
    burger.addEventListener("click", () => {
      const open = navLinks.classList.toggle("open");
      burger.setAttribute("aria-expanded", open);
    });
    navLinks.querySelectorAll("a").forEach((a) => a.addEventListener("click", () => {
      navLinks.classList.remove("open");
      burger.setAttribute("aria-expanded", "false");
      if (!a.classList.contains("contact-btn")) {
        navLinks.querySelectorAll("a").forEach((link) => link.classList.remove("active"));
        a.classList.add("active");
      }
    }));

    (() => {
      const track = document.getElementById("offerTrack");
      const prev = document.getElementById("offerPrev");
      const next = document.getElementById("offerNext");
      const pageSize = 4;

      const cardStep = () => {
        const card = track.querySelector(".offer-card");
        const styles = getComputedStyle(track);
        const gap = parseFloat(styles.columnGap || styles.gap) || 24;
        return card.getBoundingClientRect().width + gap;
      };
      const maxScroll = () => Math.max(0, track.scrollWidth - track.clientWidth);
      const updateArrows = () => {
        const max = maxScroll();
        prev.disabled = track.scrollLeft <= 1;
        next.disabled = track.scrollLeft >= max - 1;
      };
      const move = (direction) => {
        const max = maxScroll();
        const target = Math.min(max, Math.max(0, track.scrollLeft + direction * cardStep() * pageSize));
        track.scrollTo({ left: target, behavior: "smooth" });
      };

      next.addEventListener("click", () => move(1));
      prev.addEventListener("click", () => move(-1));
      track.addEventListener("scroll", updateArrows, { passive: true });
      window.addEventListener("resize", updateArrows);
      updateArrows();
    })();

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
      [".hero-inner > *", ".offer-head", ".why h2", ".why-card", ".partners", ".cta-heading", ".footer-inner > div"].forEach((selector) => {
        document.querySelectorAll(selector).forEach((el, i) => {
          el.style.setProperty("--d", (i % 6) * 0.15 + "s");
          el.classList.add("reveal");
          show.observe(el);
        });
      });
      // clipped or sideways-scrolled items never "intersect", so watch their container instead
      const whenSeen = (selector, run) => {
        const watcher = new IntersectionObserver(([entry]) => {
          if (!entry.isIntersecting) return;
          watcher.disconnect();
          run();
        }, { threshold: 0.2 });
        watcher.observe(document.querySelector(selector));
      };
      const card = document.querySelector(".banner-card");
      card.classList.add("grow");
      whenSeen(".banner", () => card.classList.add("in"));
      const offers = [...document.querySelectorAll(".offer-card")];
      offers.forEach((el, i) => { el.style.setProperty("--d", Math.min(i, 5) * 0.15 + "s"); el.classList.add("reveal"); });
      whenSeen(".offer-track", () => {
        offers.forEach((el) => el.classList.add("in"));
        setTimeout(() => offers.forEach((el) => el.classList.remove("reveal", "in")), 2600);
      });
    })();
  </script>
</body>
</html>
