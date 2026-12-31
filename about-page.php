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
  <title>VITS — About Us</title>
  <meta name="description" content="Three decades of expertise. VITS is a systems integrator specialising in AV and IT solutions.">
  <link rel="icon" href="<?php echo esc_url( $vits ); ?>/assets/logo.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&display=swap" rel="stylesheet">
  <style>
    :root {
      --navy: #212146;
      --ink: #001D42;
      --blue: #667EE5;
      --white: #ffffff;
      --gutter: clamp(20px, 5.38vw, 93px);
      --max: 1728px;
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

    .about-hero {
      position: relative;
      overflow: hidden;
      min-height: min(92vh, 920px);
      background: linear-gradient(105deg, #f7cbb8 0%, #f3d4dc 28%, #e8eefb 52%, #cdd9f6 72%, #f3c8b6 100%);
    }
    .about-wash { display: none; }
    .about-globe {
      position: absolute;
      left: 0;
      right: 0;
      top: 6%;
      z-index: 0;
      display: block;
      width: 100%;
      height: 94%;
      max-width: none;
      margin: 0;
      object-fit: cover;
      object-position: center 38%;
      pointer-events: none;
      filter: none;
      -webkit-mask-image: linear-gradient(180deg, transparent 0%, #000 16%, #000 84%, transparent 100%);
      mask-image: linear-gradient(180deg, transparent 0%, #000 16%, #000 84%, transparent 100%);
    }
    .about-inner {
      position: relative;
      z-index: 2;
      width: min(100%, var(--max));
      margin: 0 auto;
      padding: 48px 0 80px;
      min-height: min(92vh, 920px);
    }
    .about-inner h1 {
      margin: 0;
      padding: 0 var(--gutter);
      text-align: left;
      max-width: 18em;
      font-size: clamp(32px, 2.9vw, 48px);
      font-weight: 600;
      line-height: 1.22;
      letter-spacing: -0.02em;
      color: #212146;
    }
    .about-bottom {
      position: absolute;
      left: 50%;
      top: 58%;
      bottom: auto;
      width: min(1728px, 100%);
      height: auto;
      transform: translateX(-50%);
    }
    .about-card {
      position: absolute;
      left: 6%;
      top: 0;
      width: 58%;
      height: auto;
      border-radius: 29px;
      background: rgba(255, 255, 255, 0.28);
      box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.72);
      padding: 48px 56px;
    }
    .about-card p {
      width: auto;
      max-width: 100%;
      font-family: "DM Sans", sans-serif;
      font-size: clamp(16px, 1.4vw, 24px);
      font-weight: 500;
      line-height: 1.25;
      letter-spacing: 0;
      color: #212146;
      text-align: left;
    }
    .about-card p + p { margin-top: 22px; }
    .about-tag {
      position: absolute;
      left: auto;
      right: 3%;
      top: 8%;
      width: 28%;
      margin: 0;
      font-family: "DM Sans", sans-serif;
      font-size: clamp(28px, 2.8vw, 48px);
      font-weight: 600;
      line-height: 1.05;
      letter-spacing: 0;
      text-align: right;
      color: #212146;
    }

    .industries {
      position: relative;
      background-color: #fff;
      padding: 72px 0 96px;
    }
    .industries-board {
      width: min(100%, var(--max));
      margin: 0 auto;
      padding: 0 var(--gutter);
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 28px 32px;
    }
    .industries-copy {
      grid-column: 1;
      grid-row: 1;
      align-self: start;
      width: 470px;
      max-width: none;
      z-index: 1;
    }
    .industries-copy h2 {
      font-size: 64px;
      font-weight: 600;
      letter-spacing: 0;
      color: #667EE5;
      line-height: 91px;
      white-space: nowrap;
    }
    .industries-copy p {
      width: 344px;
      margin-top: 8px;
      font-size: 16px;
      line-height: 1.45;
      color: #212146;
    }
    .industry-card {
      background: #E9EDF5;
      box-shadow: none;
      border-radius: 29px;
      aspect-ratio: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-end;
      padding: 8% 8% 10%;
      text-align: center;
    }
    .industry-card img {
      width: 68%;
      height: auto;
      margin-bottom: 4%;
      object-fit: contain;
    }
    .industry-card span {
      color: #5d74e2;
      font-size: clamp(13px, 1.05vw, 18px);
      font-weight: 500;
      line-height: 1.2;
    }
    .card-education { grid-column: 3; grid-row: 1; }
    .card-banking { grid-column: 4; grid-row: 1; }
    .card-automotive { grid-column: 2; grid-row: 2; }
    .card-healthcare { grid-column: 3; grid-row: 2; }
    .card-manufacturing { grid-column: 4; grid-row: 2; }
    .card-retail { grid-column: 1; grid-row: 3; }
    .card-it { grid-column: 2; grid-row: 3; }
    .card-media { grid-column: 3; grid-row: 3; }
    .card-startups { grid-column: 4; grid-row: 3; }

    .how-work {
      position: relative;
      overflow: hidden;
      color: #fff;
      padding: 80px 0 88px;
      background:
        url("<?php echo esc_url( $vits ); ?>/assets/about-bg/how-we-work-web.png") center / cover no-repeat,
        #0b1020;
    }
    .how-work h2 {
      text-align: left;
      font-size: clamp(32px, 3.4vw, 52px);
      font-weight: 600;
      color: #667EE5;
      margin-bottom: 40px;
    }
    .phases {
      display: flex;
      gap: 16px;
      min-height: 280px;
      height: clamp(260px, 28vw, 340px);
    }
    .phase {
      flex: 0 0 92px;
      background: rgba(255,255,255,.1);
      border: 1px solid rgba(255,255,255,.22);
      border-radius: 18px;
      padding: 28px 14px;
      -webkit-backdrop-filter: blur(12px);
      backdrop-filter: blur(12px);
      box-shadow: none;
      overflow: hidden;
      cursor: pointer;
      display: flex;
      flex-direction: column;
      justify-content: flex-end;
      transition: flex .45s cubic-bezier(.22,1,.36,1), padding .45s ease;
    }
    .phase.is-open {
      flex: 1 1 auto;
      justify-content: center;
      padding: 40px 48px;
      cursor: default;
    }
    .phase span {
      display: block;
      color: #9aacf5;
      font-size: 15px;
      font-weight: 600;
      letter-spacing: 1.4px;
      text-transform: none;
      margin-bottom: 0;
    }
    .phase:not(.is-open) span {
      writing-mode: vertical-rl;
      transform: rotate(180deg);
      margin: 0 auto;
      white-space: nowrap;
    }
    .phase:not(.is-open) h3,
    .phase:not(.is-open) p { display: none; }
    .phase h3 {
      font-size: clamp(22px, 2vw, 32px);
      font-weight: 600;
      line-height: 1.3;
      margin: 12px 0 16px;
      max-width: 420px;
    }
    .phase p {
      font-size: 15px;
      line-height: 1.45;
      color: rgba(255,255,255,.86);
      max-width: 460px;
    }
    .our-clients {
      position: relative;
      overflow: hidden;
      padding: 72px 0 88px;
      background:
        radial-gradient(ellipse 70% 90% at 0% 40%, #f6c9b8 0%, transparent 58%),
        radial-gradient(ellipse 55% 80% at 100% 70%, #f4a078 0%, transparent 52%),
        linear-gradient(180deg, #f8e6de 0%, #e4ecf8 48%, #f3d2c4 100%);
    }
    .our-clients h2 {
      text-align: left;
      width: min(100%, var(--max));
      margin: 0 auto 28px;
      padding: 0 var(--gutter);
      font-size: clamp(32px, 3.4vw, 52px);
      font-weight: 600;
      color: #667EEA;
    }
    .our-clients .partners-art { display: none; }
    .client-grid {
      display: grid;
      grid-template-columns: repeat(6, minmax(0, 1fr));
      gap: 16px;
      width: min(1546px, calc(100% - 2 * var(--gutter)));
      margin: 0 auto;
    }
    .client-card {
      background: none;
      border: 0;
      border-radius: 0;
      min-height: 0;
      display: block;
      padding: 0;
      box-shadow: none;
    }
    .client-card img {
      display: block;
      width: 100%;
      height: auto;
      max-width: none;
      max-height: none;
      object-fit: contain;
    }
    .affiliations {
      padding: 24px 0 100px;
      background: linear-gradient(180deg, #e7eefb 0%, #fde8df 55%, #fff 100%);
    }
    .affiliations h2 {
      text-align: center;
      font-size: clamp(28px, 2.8vw, 44px);
      font-weight: 600;
      color: var(--blue);
      margin-bottom: 40px;
    }
    .affil-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 22px;
      width: min(1240px, calc(100% - 2 * var(--gutter)));
      margin: 0 auto;
    }
    .affil-card {
      background: #1b1d32;
      border-radius: 24px;
      padding: 36px 32px 40px;
      color: #fff;
      box-shadow: 0 12px 40px rgba(80, 100, 200, .22);
    }
    .affil-card h3 {
      color: #8ea2f5;
      font-size: 18px;
      font-weight: 600;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      line-height: 1.35;
      margin-bottom: 18px;
    }
    .affil-card p,
    .affil-card li {
      font-size: 14px;
      line-height: 1.45;
      color: rgba(255,255,255,.86);
    }
    .affil-card ul { margin-top: 14px; padding-left: 18px; }
    .affil-card li + li { margin-top: 8px; }
    @media (min-width: 861px) {
      .why, .finale { display: none; }
    }
    .finale {
      position: relative;
      overflow: hidden;
      background: #fff;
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


    .why-blob {
      display: none;
      position: absolute;
      left: 50%;
      bottom: -40px;
      width: 2021px;
      height: 1381px;
      max-width: none;
      transform: translateX(calc(-50% + 46px));
      pointer-events: none;
      z-index: 0;
    }
    .why-blob img {
      width: 100%;
      height: 100%;
      max-width: none;
      display: block;
      object-fit: cover;
    }
    .why {
      position: relative;
      z-index: 1;
      scroll-margin-top: 110px;
      background: #fff;
      padding: 72px 0 24px;
      overflow: visible;
    }
    .why h2 {
      position: relative;
      z-index: 2;
      text-align: center;
      font-size: clamp(36px, 3.4vw, 52px);
      font-weight: 600;
      letter-spacing: -0.02em;
      color: var(--blue);
      margin-bottom: 8px;
    }
    .why-stage {
      position: relative;
      width: min(1728px, 100%);
      margin: 0 auto;
      aspect-ratio: 1728 / 760;
    }
    .why-wave {
      position: absolute;
      pointer-events: none;
      z-index: 0;
    }
    .why-wave-left {
      left: 0;
      top: 18%;
      width: 36.4%;
    }
    .why-wave-right {
      left: 65.45%;
      top: 62.4%;
      width: 39.8%;
    }
    .why-circle {
      position: absolute;
      width: 21.686%;
      aspect-ratio: 1;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--navy);
      font-size: clamp(14px, 1.15vw, 20px);
      font-weight: 500;
      text-align: center;
      line-height: 1.2;
    }
    .why-circle.filled {
      background: #E9EDF5;
      z-index: 2;
    }
    .why-circle.outline {
      background: transparent;
      box-shadow: inset 0 0 0 1px #667EE5;
      z-index: 1;
    }
    .why-circle.flexibility { left: 30.68%; top: 8.82%; }
    .why-circle.knowledge { left: 45.6%; top: 5.4%; }
    .why-circle.experience { left: 26.47%; top: 34.64%; }
    .why-circle.quality { left: 48.29%; top: 44.34%; }
    .why-label {
      position: absolute;
      z-index: 3;
      width: 21.686%;
      aspect-ratio: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--navy);
      font-size: clamp(14px, 1.15vw, 20px);
      font-weight: 500;
      pointer-events: none;
    }
    .why-label.flexibility { left: 30.68%; top: 8.82%; }
    .why-label.knowledge { left: 45.6%; top: 5.4%; transform: translate(16%, 2%); }
    .why-label.experience { left: 26.47%; top: 34.64%; transform: translate(-14%, 4%); }
    .why-label.quality { left: 48.29%; top: 44.34%; }

    @media (max-width: 1100px) {
      .why-blob { width: 140%; height: 900px; top: -40px; }
      .client-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
      .industries-board { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      .industries-copy { grid-column: 1 / -1; grid-row: auto; width: auto; max-width: 470px; margin-bottom: 8px; }
      .industries-copy h2 { font-size: 42px; line-height: 1.15; white-space: normal; }
      .industries-copy p { width: auto; }
      .card-education,
      .card-banking,
      .card-automotive,
      .card-healthcare,
      .card-manufacturing,
      .card-retail,
      .card-it,
      .card-media,
      .card-startups { grid-column: auto; grid-row: auto; }
      .why-circle { font-size: 15px; }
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
      body {
        display: flex;
        flex-direction: column;
      }
      header.nav { order: 0; }
      .about-hero { order: 1; }
      .how-work { order: 2; }
      .industries { order: 3; }
      .our-clients { order: 4; }
      .finale { order: 5; }
      .cta-section { order: 6; }
      .about-hero,
      .about-inner { min-height: 0; }
      .about-globe { object-position: center top; }
      .about-inner { padding: 36px var(--gutter) 48px; }
      .about-inner h1 { font-size: 28px; line-height: 1.25; max-width: none; }
      .about-bottom {
        position: relative;
        top: auto;
        left: auto;
        width: 100%;
        height: auto;
        margin-top: 48px;
        display: flex;
        flex-direction: column;
        gap: 28px;
        transform: none;
      }
      .about-card {
        position: relative;
        left: auto;
        top: auto;
        width: 100%;
        height: auto;
        padding: 22px 18px;
      }
      .about-card p { width: auto; font-size: 15px; line-height: 1.4; }
      .about-tag {
        position: relative;
        left: auto;
        top: auto;
        width: auto;
        text-align: left;
        font-size: 28px;
      }
      .industries {
        background-color: #fff;
        padding: 36px 0 56px;
      }
      .industry-card { border-radius: 22px; }
      .how-work {
        background-image: url("<?php echo esc_url( $vits ); ?>/assets/about-bg/how-we-work-mobile.png");
        padding: 48px 0 40px;
      }
      .how-work h2 { margin-bottom: 28px; text-align: center; }
      .phases {
        display: flex;
        flex-direction: column;
        height: auto;
        min-height: 0;
        gap: 12px;
      }
      .phase,
      .phase.is-open {
        flex: none;
        height: auto;
        padding: 18px 20px;
        justify-content: flex-start;
      }
      .phase:not(.is-open) span {
        writing-mode: horizontal-tb;
        transform: none;
        margin: 0;
      }
      .phase:not(.is-open) h3,
      .phase:not(.is-open) p { display: block; }
      .phase h3 { font-size: 18px; margin: 8px 0 8px; }
      .affiliations { display: none; }
      .our-clients {
        background-image: none;
        padding: 48px 0 40px;
      }
      .our-clients h2 { text-align: left; margin-bottom: 20px; }
      .client-grid {
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        width: calc(100% - 2 * var(--gutter));
      }
      .finale { background: transparent; }
      .why { padding: 36px 0 8px; }
      .why-stage {
        aspect-ratio: 1 / 1.05;
        width: min(100%, 420px);
      }
      .why-circle,
      .why-label { width: 46%; }
      .why-circle.flexibility { left: 6%; top: 10%; }
      .why-circle.knowledge { left: 48%; top: 4%; }
      .why-circle.experience { left: 2%; top: 42%; }
      .why-circle.quality { left: 50%; top: 46%; }
      .why-label.flexibility { left: 6%; top: 10%; transform: none; }
      .why-label.knowledge { left: 48%; top: 4%; transform: none; }
      .why-label.experience { left: 2%; top: 42%; transform: none; }
      .why-label.quality { left: 50%; top: 46%; transform: none; }
      .why-label { font-size: 16px; }
    }
    @media (prefers-reduced-motion: reduce) {
      html { scroll-behavior: auto; }
      * { transition: none !important; animation: none !important; }
    }
    @media (max-width: 700px) {
      .footer-inner { flex-direction: column; }
      .footer-logo { height: 90px; }
      .footer-right { align-items: flex-start; text-align: left; font-size: 15px; }
    }
  </style>
<style>
  /* tablet widths: the text card was pushed off the left edge */
  @media (max-width: 1100px) { .about-bottom { transform: none; } }
</style>
<?php include __DIR__ . '/inc/figma-shared.php'; ?>
</head>
<body <?php body_class(); ?>>
  <header class="nav">
    <div class="nav-inner">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo-link">
        <img src="<?php echo esc_url( $vits ); ?>/assets/logo.svg" alt="VITS — Value Innovation Technology Solutions" class="logo-img">
      </a>
      <nav class="links" id="navLinks">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
        <a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>" class="active">About Us</a>
        <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Our Offering</a>
        <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="contact-btn">Contact Us</a>
      </nav>
      <button class="burger" id="burgerBtn" aria-label="Toggle menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </header>

  <section class="about-hero">
    <div class="about-wash" aria-hidden="true"></div>
    <img class="about-globe" src="<?php echo esc_url( $vits ); ?>/assets/about-bg/globe-hero.png" alt="">
    <div class="about-inner">
      <h1>Three Decades Of Expertise.<br>Technology Built Around Your Business.</h1>
      <div class="about-bottom">
        <div class="about-card">
          <p>We are a leading Systems Integrator specialising in AV &amp; IT solutions, helping organisations transform the way they connect, communicate and operate.</p>
          <p>Our journey has been shaped by innovation, reliability and an unwavering commitment to excellence. In partnership with leading global technology brands, we deliver end-to-end solutions from consultation and design to seamless integration and ongoing support.</p>
          <p>With expertise across Corporate, Government, Healthcare, Education and Hospitality, we bring the knowledge and capability required to deliver complex, mission-critical technology environments.</p>
        </div>
        <h2 class="about-tag">Technology Evolves,<br>So Do We.</h2>
      </div>
    </div>
  </section>

  <section class="how-work" aria-labelledby="how-we-work">
    <div class="wrap">
      <h2 id="how-we-work">How We Work</h2>
      <div class="phases">
        <article class="phase is-open">
          <span>Phase 1</span>
          <h3>The Talent And Skill Of Integration</h3>
          <p>Understanding business needs, site conditions and technical constraints before any design begins.</p>
        </article>
        <article class="phase">
          <span>Phase 2</span>
          <h3>Design &amp; Bill of Quantities</h3>
          <p>Detailed scoping, BOQ preparation &amp; solution architecture.</p>
        </article>
        <article class="phase">
          <span>Phase 3</span>
          <h3>Procurement &amp; Supply</h3>
          <p>Sourcing certified products from global technology partners for a reliable, future-ready stack.</p>
        </article>
        <article class="phase">
          <span>Phase 4</span>
          <h3>Installation &amp; Integration</h3>
          <p>On-site deployment, cabling, commissioning and systems integration by experienced engineers.</p>
        </article>
        <article class="phase">
          <span>Phase 5</span>
          <h3>Testing, Handover &amp; Support</h3>
          <p>Quality checks, user training and ongoing maintenance so the system stays ready to perform.</p>
        </article>
      </div>
    </div>
  </section>

  <section class="industries" aria-labelledby="industry-reach">
    <div class="industries-board">
      <div class="industries-copy">
        <h2 id="industry-reach">Industry Reach</h2>
        <p>Our experience across industries, enable us to take on complex, mission-critical projects with confidence.</p>
      </div>
      <article class="industry-card card-education">
        <img src="<?php echo esc_url( $vits ); ?>/assets/industries/education.png" alt="">
        <span>Education</span>
      </article>
      <article class="industry-card card-banking">
        <img src="<?php echo esc_url( $vits ); ?>/assets/industries/banking.png" alt="">
        <span>Banking &amp; Insurance</span>
      </article>
      <article class="industry-card card-automotive">
        <img src="<?php echo esc_url( $vits ); ?>/assets/industries/automotive.png" alt="">
        <span>Automotive</span>
      </article>
      <article class="industry-card card-healthcare">
        <img src="<?php echo esc_url( $vits ); ?>/assets/industries/healthcare.png" alt="">
        <span>Healthcare &amp; Pharma</span>
      </article>
      <article class="industry-card card-manufacturing">
        <img src="<?php echo esc_url( $vits ); ?>/assets/industries/manufacturing.png" alt="">
        <span>Manufacturing</span>
      </article>
      <article class="industry-card card-retail">
        <img src="<?php echo esc_url( $vits ); ?>/assets/industries/retail.png" alt="">
        <span>Retail</span>
      </article>
      <article class="industry-card card-it">
        <img src="<?php echo esc_url( $vits ); ?>/assets/industries/it.png" alt="">
        <span>IT / ITES</span>
      </article>
      <article class="industry-card card-media">
        <img src="<?php echo esc_url( $vits ); ?>/assets/industries/media.png" alt="">
        <span>Media</span>
      </article>
      <article class="industry-card card-startups">
        <img src="<?php echo esc_url( $vits ); ?>/assets/industries/startups.png" alt="">
        <span>Start ups</span>
      </article>
    </div>
  </section>

  <div class="finale">
    <div class="why-blob" aria-hidden="true">
      <img src="<?php echo esc_url( $vits ); ?>/assets/element.svg" alt="">
    </div>
  <section class="why" aria-labelledby="why-choose">
    <h2 id="why-choose">Why Choose Us?</h2>
    <div class="why-stage">
      <img class="why-wave why-wave-left" src="<?php echo esc_url( $vits ); ?>/assets/why/wave-right.svg" alt="">
      <img class="why-wave why-wave-right" src="<?php echo esc_url( $vits ); ?>/assets/why/wave-left.svg" alt="">
      <div class="why-circle outline knowledge"></div>
      <div class="why-circle outline experience"></div>
      <div class="why-circle filled flexibility"></div>
      <div class="why-circle filled quality"></div>
      <span class="why-label flexibility">Flexibility</span>
      <span class="why-label knowledge">Knowledge</span>
      <span class="why-label experience">Experience</span>
      <span class="why-label quality">Work Quality</span>
    </div>
  </section>
  </div>

  <section class="our-clients" aria-labelledby="our-clients">
    <h2 id="our-clients">Our Clients</h2>
    <div class="client-grid">
      <article class="client-card"><img src="<?php echo esc_url( $vits ); ?>/assets/clients/army.png" alt="Indian Army"></article>
      <article class="client-card"><img src="<?php echo esc_url( $vits ); ?>/assets/clients/ntpc.png" alt="NTPC"></article>
      <article class="client-card"><img src="<?php echo esc_url( $vits ); ?>/assets/clients/wagh-bakri.png" alt="Wagh Bakri Tea"></article>
      <article class="client-card"><img src="<?php echo esc_url( $vits ); ?>/assets/clients/aiims.png" alt="AIIMS"></article>
      <article class="client-card"><img src="<?php echo esc_url( $vits ); ?>/assets/clients/pw.png" alt="PW"></article>
      <article class="client-card"><img src="<?php echo esc_url( $vits ); ?>/assets/clients/aakash.png" alt="Aakash"></article>
      <article class="client-card"><img src="<?php echo esc_url( $vits ); ?>/assets/clients/navy.png" alt="Indian Navy"></article>
      <article class="client-card"><img src="<?php echo esc_url( $vits ); ?>/assets/clients/railways.png" alt="Indian Railways"></article>
      <article class="client-card"><img src="<?php echo esc_url( $vits ); ?>/assets/clients/odisha-ssc.png" alt="Odisha SSC"></article>
      <article class="client-card"><img src="<?php echo esc_url( $vits ); ?>/assets/clients/police.png" alt="Police"></article>
      <article class="client-card"><img src="<?php echo esc_url( $vits ); ?>/assets/clients/jay-shree-tea.png" alt="Jay Shree Tea"></article>
      <article class="client-card"><img src="<?php echo esc_url( $vits ); ?>/assets/clients/titagarh.png" alt="Titagarh Rail Systems"></article>
    </div>
  </section>

  <section class="affiliations" aria-labelledby="affiliations">
    <div class="wrap">
      <h2 id="affiliations">Affiliations &amp; Other Credentials</h2>
      <div class="affil-grid">
        <article class="affil-card">
          <h3>Industry<br>Affiliations</h3>
          <p>A strong network of industry affiliations and partnerships that keep delivery standards current.</p>
          <ul>
            <li>AV &amp; IT systems integration practice</li>
            <li>ISO 9001:2015 registered processes</li>
            <li>Certified global technology partners</li>
          </ul>
        </article>
        <article class="affil-card">
          <h3>Retail<br>Presence</h3>
          <p>Serving customers through established retail outlets and a pan-India operations network.</p>
          <ul>
            <li>eMall: 6, Chittaranjan Avenue, Kolkata</li>
            <li>Regional coverage across East, West and North India</li>
          </ul>
        </article>
        <article class="affil-card">
          <h3>Banking &amp;<br>Financial Services</h3>
          <p>Trusted by banks and financial institutions for mission-critical technology environments.</p>
          <ul>
            <li>Branch infrastructure, AV and security</li>
            <li>Networking, data centre and ongoing support</li>
          </ul>
        </article>
      </div>
    </div>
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
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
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
    }));
    const phases = document.querySelectorAll(".phase");
    phases.forEach((phase) => {
      phase.addEventListener("mouseenter", () => {
        if (window.matchMedia("(max-width: 860px)").matches) return;
        phases.forEach((el) => el.classList.remove("is-open"));
        phase.classList.add("is-open");
      });
    });
  </script>
</body>
</html>
