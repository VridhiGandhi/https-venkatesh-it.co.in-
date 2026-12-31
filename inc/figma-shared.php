<?php /* Styles and menu behaviour shared by every page template, sized from the Figma Final_Screens. */ ?>
<style>
  /* ---------- NAV: desktop sizes ---------- */
  @media (min-width: 861px) {
    header.nav .nav-inner { --f: calc(min(100vw, 1728px) / 1728); padding-top: calc(38 * var(--f)); padding-bottom: max(8px, calc(10 * var(--f))); }
    header.nav .logo-img { --f: calc(min(100vw, 1728px) / 1728); height: max(56px, calc(99 * var(--f))); }
    header.nav nav.links { gap: clamp(14px, 2.43vw, 42px); }
    header.nav nav.links a { font-size: clamp(13px, .87vw, 15px); padding: 0 10px; }
    header.nav nav.links a:not(.contact-btn)::after { left: 10px; right: 10px; }
    header.nav nav.links a.contact-btn { padding: 0 26px; margin-left: 12px; }
    .side-back { display: none; }
  }

  /* ---------- NAV: phone side panel ---------- */
  @media (max-width: 860px) {
    header.nav nav.links {
      position: fixed; inset: 0 0 0 auto; width: calc(100% - 50px); max-width: 420px; height: 100vh; height: 100dvh;
      flex-direction: column; align-items: flex-start; gap: 14px; padding: 170px 48px 32px; overflow-y: auto;
      border-radius: 30px 0 0 30px; background: rgba(170,176,212,.86);
      -webkit-backdrop-filter: blur(24px); backdrop-filter: blur(24px); box-shadow: -12px 0 40px rgba(33,33,70,.18);
      transform: translateX(105%); opacity: 1; visibility: hidden; pointer-events: none;
      transition: transform .4s ease, visibility 0s .4s;
    }
    header.nav nav.links.open { transform: none; visibility: visible; pointer-events: auto; transition: transform .4s ease; }
    header.nav nav.links a { font-size: 20px; letter-spacing: 2px; height: 52px; padding: 0; color: #fff; }
    header.nav nav.links a:not(.contact-btn):hover, header.nav nav.links a:not(.contact-btn).active { color: #fff; }
    header.nav nav.links a:not(.contact-btn)::after { left: 0; right: 0; bottom: 10px; background: #fff; }
    header.nav nav.links a.contact-btn { margin-top: 18px; font-size: 14px; padding: 0 30px; background: var(--navy); color: #fff; box-shadow: none; }
    .side-back { position: absolute; top: 96px; left: 48px; width: 41px; height: 41px; border-radius: 50%; background: rgba(33,33,70,.3); color: #fff; font-size: 22px; line-height: 1; }
  }

  /* ---------- Buttons: arrow on hover / click ---------- */
  .pill-solid::after,
  header.nav nav.links a.contact-btn::after {
    content: "\2192";
    display: none;
    margin-left: 10px;
    font-size: 16px;
  }
  .pill-solid:hover::after,
  .pill-solid:active::after,
  .pill-solid:focus-visible::after,
  header.nav nav.links a.contact-btn:hover::after,
  header.nav nav.links a.contact-btn:active::after,
  header.nav nav.links a.contact-btn:focus-visible::after { display: inline; }
  .offer-head .pill-solid:hover,
  .offer-head .pill-solid:active,
  header.nav nav.links a.contact-btn:hover,
  header.nav nav.links a.contact-btn:active,
  header.nav nav.links a.contact-btn:focus-visible {
    background: var(--navy);
    color: #fff;
    box-shadow: none;
  }

  /* ---------- Footer: Figma wash + frosted content (same on Home / About / Services) ---------- */
  .cta-section {
    --fs: calc(min(100vw, 1728px) / 1728);
    margin-top: calc(-48 * var(--fs));
    background:
      linear-gradient(180deg, #ffffff 0%, #ffffff 8%, rgba(255,255,255,.5) 18%, rgba(255,255,255,0) 34%),
      radial-gradient(ellipse 90% 65% at 0% 46%, #e6a894 0%, transparent 56%),
      radial-gradient(ellipse 85% 70% at 100% 58%, #e88862 0%, transparent 54%),
      linear-gradient(180deg, #c9adc0 0%, #6a80b0 38%, #9ea8c4 62%, #e3b29c 100%);
  }
  .cta-blob { display: none; }
  .cta-grid {
    display: block;
    left: 0;
    top: auto;
    bottom: 0;
    width: 100%;
    max-width: none;
    height: 48%;
    transform: none;
    opacity: .16;
    object-fit: cover;
    -webkit-mask-image: linear-gradient(180deg, transparent 0%, #000 30%, #000 100%);
    mask-image: linear-gradient(180deg, transparent 0%, #000 30%, #000 100%);
  }
  .cta-heading {
    width: 100%;
    max-width: none;
    margin: 0;
    min-height: 0;
    padding: calc(150 * var(--fs)) var(--gutter) calc(40 * var(--fs));
    display: flex;
    align-items: flex-end;
    justify-content: center;
    background: none;
    color: rgba(255, 255, 255, .9);
  }
  .footer-card {
    margin-top: 0;
    background: rgba(255, 255, 255, .3);
    -webkit-backdrop-filter: blur(16px);
    backdrop-filter: blur(16px);
  }
  .footer-inner {
    background: rgba(255, 255, 255, .22);
  }
  @media (max-width: 860px) {
    .cta-section { margin-top: -24px; }
    .cta-heading { min-height: 0; padding: 88px var(--gutter) 28px; }
  }

  /* ---------- Home: Why Choose Us background ---------- */
  .why { background: url("<?php echo esc_url( $vits ); ?>/assets/bg/why.webp") center / cover no-repeat, #1e1f24; }
  @media (max-width: 860px) { .why { background: url("<?php echo esc_url( $vits ); ?>/assets/bg/why-m.webp") center / cover no-repeat, #1e1f24; } }

  /* ---------- Home: banner card on phone ---------- */
  @media (max-width: 700px) {
    .banner-card { background: url("<?php echo esc_url( $vits ); ?>/assets/bg/banner-m.webp") center / 100% 100% no-repeat; }
    .banner-card .banner-globe { display: none; }
  }
</style>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    var nav = document.getElementById("navLinks"), burger = document.getElementById("burgerBtn");
    if (!nav || !burger) return;
    var back = document.createElement("button");
    back.type = "button"; back.className = "side-back"; back.setAttribute("aria-label", "Close menu"); back.textContent = "\u2190";
    nav.prepend(back);
    function close() { nav.classList.remove("open"); burger.setAttribute("aria-expanded", "false"); }
    back.addEventListener("click", close);
    document.addEventListener("keydown", function (e) { if (e.key === "Escape") close(); });
    document.addEventListener("click", function (e) { if (!nav.contains(e.target) && !burger.contains(e.target)) close(); });
  });
</script>
