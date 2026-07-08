<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Where We Bloom — Where Ideas Bloom. Communities Thrive.</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400;1,500&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&family=Dancing+Script:wght@500;600;700&display=swap" rel="stylesheet">
  <style>
    /* ================================================================
       DESIGN TOKENS  — sage / cream botanical identity
    ================================================================ */
    :root {
      --bg:           oklch(97.5% 0.013 96);
      --bg-alt:       oklch(95.5% 0.016 110);
      --bg-green:     oklch(94%   0.030 132);
      --bg-dark:      oklch(32%   0.052 140);

      --text:         oklch(30%   0.035 142);
      --text-2:       oklch(45%   0.035 140);
      --text-3:       oklch(60%   0.030 138);

      --green:        oklch(62%   0.095 134);
      --green-mid:    oklch(52%   0.100 137);
      --green-dark:   oklch(42%   0.090 140);
      --green-deep:   oklch(36%   0.075 142);
      --green-light:  oklch(90%   0.045 134);
      --green-xlight: oklch(95%   0.024 132);

      --warm:         oklch(64%   0.090 70);
      --warm-light:   oklch(94%   0.030 80);

      /* dusty rose — co-primary accent from poster */
      --pink:         oklch(66%   0.075 25);
      --pink-mid:     oklch(61%   0.090 28);
      --pink-deep:    oklch(54%   0.095 30);
      --pink-light:   oklch(92%   0.035 25);
      --pink-xlight:  oklch(95.5% 0.020 24);

      --border:       oklch(89%   0.018 120);
      --border-dark:  oklch(82%   0.025 125);

      --font-display: 'Cormorant Garamond', Georgia, serif;
      --font-script:  'Dancing Script', 'Cormorant Garamond', cursive;
      --font-body:    'DM Sans', system-ui, sans-serif;

      --ease-out:    cubic-bezier(0.23, 1, 0.32, 1);
      --ease-in-out: cubic-bezier(0.77, 0, 0.175, 1);

      --max-w:       1340px;
      --pad-x:       clamp(20px, 5vw, 80px);
      --section-gap: clamp(80px, 10vw, 150px);
    }

    /* ================================================================ RESET */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; -webkit-font-smoothing: antialiased; text-rendering: optimizeLegibility; }
    body { background: var(--bg); color: var(--text); font-family: var(--font-body); font-size: 16px; line-height: 1.6; overflow-x: hidden; }
    img  { display: block; max-width: 100%; }
    ul   { list-style: none; }
    a    { text-decoration: none; color: inherit; }

    /* ================================================================ UTILITIES */
    .container { max-width: var(--max-w); margin-inline: auto; padding-inline: var(--pad-x); }
    .section { padding-block: var(--section-gap); position: relative; }

    .display-lg { font-family: var(--font-display); font-size: clamp(38px, 5vw, 72px); font-weight: 400; line-height: 1.06; letter-spacing: -0.015em; }
    .display-md { font-family: var(--font-display); font-size: clamp(26px, 3vw, 44px); font-weight: 400; line-height: 1.18; letter-spacing: -0.008em; }
    .eyebrow { font-family: var(--font-body); font-size: 11px; font-weight: 500; letter-spacing: 0.18em; text-transform: uppercase; color: var(--green-mid); }
    .body-lg { font-size: clamp(15px, 1.4vw, 18px); color: var(--text-2); line-height: 1.74; max-width: 64ch; }
    .hl-pink { color: var(--pink-mid); font-weight: 500; }
    .script { font-family: var(--font-script); font-weight: 700; font-style: normal; }

    /* ================================================================ SCROLL REVEAL */
    .reveal { opacity: 0; transform: translateY(30px); transition: opacity 750ms var(--ease-out), transform 750ms var(--ease-out); }
    .reveal-left { opacity: 0; transform: translateX(-36px); transition: opacity 750ms var(--ease-out), transform 750ms var(--ease-out); }
    .reveal.is-visible, .reveal-left.is-visible { opacity: 1; transform: none; }
    .d-1 { transition-delay: 80ms; } .d-2 { transition-delay: 160ms; }
    .d-3 { transition-delay: 240ms; } .d-4 { transition-delay: 320ms; }
    .d-5 { transition-delay: 400ms; }

    /* ================================================================ DECORATIVE LEAF */
    .leaf-accent { position: absolute; pointer-events: none; opacity: 0.5; z-index: 0; }
    .leaf-accent svg { width: 100%; height: 100%; }

    /* ================================================================ NAV */
    .nav { position: fixed; inset: 0 0 auto 0; z-index: 200; padding-block: 20px;
      transition: background 400ms var(--ease-out), border-color 400ms var(--ease-out), padding-block 300ms var(--ease-out); }
    .nav.scrolled { background: oklch(97.5% 0.013 96 / 0.92); border-bottom: 1px solid var(--border);
      padding-block: 13px; backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); }
    .nav-inner { max-width: var(--max-w); margin-inline: auto; padding-inline: var(--pad-x);
      display: flex; align-items: center; justify-content: space-between; }
    .nav-logo { font-family: var(--font-display); font-size: 17px; font-weight: 600;
      letter-spacing: 0.08em; text-transform: uppercase; color: var(--green-deep); display: flex; align-items: baseline; gap: 7px; }
    .nav-logo .script { font-size: 26px; letter-spacing: 0; text-transform: none; color: var(--pink-mid); line-height: 0.8; }
    .nav-links { display: flex; gap: 30px; }
    .nav-links a { font-size: 13.5px; color: var(--text-2); transition: color 180ms ease-out; }
    .nav-links a:hover { color: var(--green-dark); }
    .nav-btn { font-size: 13.5px; font-weight: 500; color: var(--bg); background: var(--green-dark); white-space: nowrap;
      padding: 10px 22px; border-radius: 100px; transition: background 180ms ease-out, transform 140ms ease-out; }
    .nav-btn:hover { background: var(--green-mid); }
    .nav-btn:active { transform: scale(0.97); }
    @media (max-width: 820px) { .nav-links { display: none; } }

    /* ================================================================ HERO */
    .hero { display: grid; grid-template-columns: 1.05fr 0.95fr; min-height: 100dvh; position: relative; }
    .hero-left { display: flex; flex-direction: column; justify-content: center;
      padding: clamp(110px, 14vh, 170px) var(--pad-x) clamp(60px, 8vh, 100px); position: relative; z-index: 2; }
    .hero-eyebrow { font-family: var(--font-body); font-size: 11px; font-weight: 500;
      letter-spacing: 0.18em; text-transform: uppercase; color: var(--green-mid); margin-bottom: 30px;
      display: flex; align-items: center; gap: 12px; }
    .hero-eyebrow::before { content: ''; display: block; width: 28px; height: 1px; background: var(--green); }

    .hero-lockup { margin-bottom: 28px; }
    .hero-lockup .where-we { font-family: var(--font-display); font-weight: 500;
      font-size: clamp(34px, 5vw, 68px); line-height: 1; letter-spacing: 0.14em;
      text-transform: uppercase; color: var(--green-deep); display: block; padding-left: 4px; }
    .hero-lockup .bloom { font-family: var(--font-script); font-weight: 700;
      font-size: clamp(82px, 13vw, 168px); line-height: 0.82; letter-spacing: -0.01em;
      color: var(--pink-mid); display: block; margin-top: -2px; }
    .hero-tagline { font-family: var(--font-display); font-size: clamp(20px, 2.4vw, 32px); font-style: italic;
      font-weight: 400; color: var(--green-dark); letter-spacing: 0.005em; margin-bottom: 28px; line-height: 1.3; }
    .hero-sub { font-size: clamp(15px, 1.4vw, 18px); color: var(--text-2); line-height: 1.72; max-width: 48ch; margin-bottom: 46px; }
    .hero-actions { display: flex; align-items: center; gap: 24px; flex-wrap: wrap; }

    .btn-solid { display: inline-flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 500; white-space: nowrap;
      color: var(--bg); background: var(--green-dark); padding: 14px 30px; border-radius: 100px;
      transition: background 180ms ease-out, transform 140ms ease-out; }
    .btn-solid:hover { background: var(--green-mid); }
    .btn-solid:active { transform: scale(0.97); }
    .btn-ghost { display: inline-flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 400;
      color: var(--text-2); border-bottom: 1px solid var(--border-dark); padding-bottom: 2px;
      transition: color 180ms ease-out, border-color 180ms ease-out; }
    .btn-ghost:hover { color: var(--green-dark); border-color: var(--green-dark); }
    .btn-ghost svg { transition: transform 200ms var(--ease-out); }
    .btn-ghost:hover svg { transform: translateX(4px); }

    .hero-right { background: var(--bg-green); position: relative; display: flex;
      align-items: center; justify-content: center; overflow: hidden; }
    .bloom-wrap { position: relative; width: clamp(260px, 38vw, 480px); height: clamp(260px, 38vw, 480px); }
    .bloom-svg { width: 100%; height: 100%; animation: bloom-rotate 64s linear infinite; }
    .bloom-center-dot { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
      width: 13%; height: 13%; background: var(--green-mid); border-radius: 50%; animation: bloom-pulse 4.5s ease-in-out infinite; }
    @keyframes bloom-rotate { from { transform: rotate(0); } to { transform: rotate(360deg); } }
    @keyframes bloom-pulse { 0%,100% { transform: translate(-50%,-50%) scale(1); opacity: 1; } 50% { transform: translate(-50%,-50%) scale(1.18); opacity: 0.78; } }
    .hero-ghost-word { position: absolute; bottom: -6px; right: -12px; font-family: var(--font-script);
      font-size: clamp(120px, 22vw, 320px); font-weight: 600; color: var(--pink-light);
      line-height: 1; user-select: none; pointer-events: none; opacity: 0.55; }
    .hero-quote { position: absolute; bottom: 38px; left: 38px; right: 38px; z-index: 1; }
    .hero-quote p { font-family: var(--font-display); font-size: clamp(14px, 1.4vw, 17px); font-style: italic;
      color: var(--green-deep); line-height: 1.55; opacity: 0.85; }

    .scroll-cue { position: absolute; bottom: 30px; left: 50%; transform: translateX(-50%);
      display: flex; flex-direction: column; align-items: center; gap: 10px; color: var(--text-3); z-index: 3; }
    .scroll-cue span { font-size: 10px; letter-spacing: 0.14em; text-transform: uppercase; }
    .scroll-line { width: 1px; height: 36px; background: linear-gradient(to bottom, var(--green-mid), transparent);
      animation: scroll-drop 2.2s ease-in-out infinite; transform-origin: top; }
    @keyframes scroll-drop { 0% { transform: scaleY(0); transform-origin: top; opacity: 1; }
      50% { transform: scaleY(1); transform-origin: top; opacity: 1; }
      51% { transform: scaleY(1); transform-origin: bottom; opacity: 1; }
      100% { transform: scaleY(0); transform-origin: bottom; opacity: 0; } }

    @media (max-width: 820px) {
      .hero { grid-template-columns: 1fr; min-height: auto; padding-top: 76px; }
      .hero-left { padding-top: 40px; padding-bottom: 48px; }
      .hero-right { min-height: 74vw; }
      .hero-ghost-word { display: none; }
      .scroll-cue { display: none; }
    }

    /* ================================================================ MARQUEE */
    .marquee-band { background: var(--green-dark); padding-block: 17px; overflow: hidden; }
    .marquee-track { display: flex; width: max-content; animation: marquee-scroll 30s linear infinite; }
    .marquee-item { display: flex; align-items: center; gap: 24px; padding-inline: 20px;
      font-size: 12px; font-weight: 400; letter-spacing: 0.13em; text-transform: uppercase;
      color: var(--green-light); white-space: nowrap; }
    .marquee-item::after { content: ''; width: 3px; height: 3px; border-radius: 50%; background: var(--green); flex-shrink: 0; }
    @keyframes marquee-scroll { from { transform: translateX(0); } to { transform: translateX(-50%); } }

    /* ================================================================ STORY */
    .story-ghost { font-family: var(--font-display); font-size: clamp(88px, 16vw, 220px); font-weight: 300;
      color: var(--green-light); line-height: 1; pointer-events: none; user-select: none;
      margin-bottom: clamp(-44px, -8vw, -110px); }
    .story-grid { display: grid; grid-template-columns: 1fr 1.4fr; gap: clamp(40px, 8vw, 120px); align-items: start; }
    .story-sticky { position: sticky; top: 100px; }
    .story-sticky .eyebrow { margin-bottom: 18px; display: block; }
    .story-lead { font-family: var(--font-display); font-size: clamp(22px, 2.6vw, 36px); font-weight: 400;
      font-style: italic; line-height: 1.4; color: var(--text); margin-bottom: 32px; }
    .story-lead .hl { color: var(--pink-mid); font-style: normal; }
    .story-body p { font-size: clamp(15px, 1.4vw, 18px); color: var(--text-2); line-height: 1.78; margin-bottom: 22px; max-width: 62ch; }
    .story-body p:last-child { margin-bottom: 0; }
    .story-body .emph { font-family: var(--font-script); font-weight: 600; font-size: 1.35em; color: var(--pink-mid); font-style: normal; }
    @media (max-width: 820px) { .story-grid { grid-template-columns: 1fr; gap: 28px; } .story-sticky { position: static; } }

    /* ================================================================ VISION / MISSION / PURPOSE trio */
    .vmp-section { background: var(--bg-green); overflow: hidden; }
    .vmp-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: clamp(20px, 3vw, 36px); }
    .vmp-card { background: var(--bg); border-radius: 24px; padding: clamp(30px, 3.4vw, 46px); position: relative; overflow: hidden;
      display: flex; flex-direction: column; }
    .vmp-card .leaf-accent { bottom: -26px; right: -18px; width: 120px; height: 120px; opacity: 0.14; }
    .vmp-card .num { font-family: var(--font-display); font-style: italic; font-size: 15px; color: var(--green); margin-bottom: 18px; }
    .vmp-card h3 { font-family: var(--font-script); font-weight: 700; font-size: clamp(28px, 3vw, 40px); color: var(--pink-mid); margin-bottom: 16px; }
    .vmp-card p { font-size: 15px; color: var(--text-2); line-height: 1.72; }
    .vmp-card.feature { background: var(--green-dark); }
    .vmp-card.feature h3 { color: var(--green-light); }
    .vmp-card.feature p { color: oklch(88% 0.03 130); }
    .vmp-card.feature .num { color: oklch(80% 0.06 134); }
    .vmp-card.feature .leaf-accent svg path { fill: oklch(88% 0.045 134); }
    @media (max-width: 820px) { .vmp-grid { grid-template-columns: 1fr; } }

    /* ================================================================ HOW WE BLOOM (process) */
    .bloom-header { max-width: 640px; margin-bottom: clamp(48px, 6vw, 80px); }
    .bloom-header .eyebrow { margin-bottom: 16px; display: block; }
    .bloom-header p { margin-top: 20px; }
    .steps { display: grid; grid-template-columns: repeat(3, 1fr); gap: clamp(24px, 3vw, 44px); position: relative; }
    .step { position: relative; }
    .step-num { display: flex; align-items: center; gap: 14px; margin-bottom: 20px; }
    .step-dot { width: 46px; height: 46px; border-radius: 50%; background: var(--green-xlight); border: 1px solid var(--green-light);
      display: flex; align-items: center; justify-content: center; font-family: var(--font-display); font-size: 20px; color: var(--green-mid); flex-shrink: 0; }
    .step:nth-child(even) .step-dot { background: var(--pink-xlight); border-color: var(--pink-light); color: var(--pink-deep); }
    .step-line { flex: 1; height: 1px; background: var(--border); }
    .step h3 { font-family: var(--font-display); font-size: clamp(20px, 2.1vw, 27px); font-weight: 500; color: var(--green-deep); margin-bottom: 10px; }
    .step p { font-size: 14.5px; color: var(--text-2); line-height: 1.68; }
    @media (max-width: 820px) { .steps { grid-template-columns: 1fr; gap: 32px; } .step-line { display: none; } }

    /* ================================================================ HOPE (dark editorial) */
    .hope-section { background: var(--bg-dark); position: relative; overflow: hidden; }
    .hope-section::before { content: ''; position: absolute; top: -180px; right: -180px; width: 520px; height: 520px;
      border-radius: 50%; background: radial-gradient(closest-side, oklch(62% 0.095 134 / 0.22), transparent 70%); pointer-events: none; }
    .hope-editorial { max-width: 980px; margin-inline: auto; position: relative; z-index: 1; }
    .hope-mark { width: clamp(56px, 6vw, 84px); height: clamp(56px, 6vw, 84px); margin-bottom: 32px; }
    .hope-statement { font-family: var(--font-display); font-size: clamp(30px, 4.4vw, 60px); font-weight: 400;
      line-height: 1.14; letter-spacing: -0.012em; color: var(--bg); max-width: 22ch; margin-bottom: clamp(28px, 4vw, 44px); }
    .hope-statement em { font-style: italic; color: oklch(82% 0.075 134); }
    .hope-body { padding-top: 32px; border-top: 1px solid oklch(50% 0.04 140 / 0.4); display: grid; grid-template-columns: 1fr 1fr; gap: clamp(28px, 4vw, 60px); }
    .hope-body p { font-size: clamp(15px, 1.4vw, 17px); line-height: 1.76; color: oklch(86% 0.025 130); }
    @media (max-width: 820px) { .hope-body { grid-template-columns: 1fr; gap: 20px; } }

    /* ================================================================ SUPPORT */
    .support-grid { display: grid; grid-template-columns: 0.85fr 1.15fr; gap: clamp(40px, 7vw, 96px); align-items: start; }
    .support-intro { position: sticky; top: 100px; }
    .support-intro .eyebrow { margin-bottom: 18px; display: block; }
    .support-intro p { margin-top: 20px; }
    .support-list { counter-reset: sup; }
    .support-item { display: grid; grid-template-columns: 44px 1fr; gap: 22px; padding-block: clamp(22px, 3vw, 32px); border-bottom: 1px solid var(--border); }
    .support-item:first-child { border-top: 1px solid var(--border); }
    .support-item-ic { width: 40px; height: 40px; border-radius: 50%; background: var(--green-xlight); display: flex; align-items: center; justify-content: center; color: var(--green-mid); }
    .support-item-ic svg { width: 20px; height: 20px; }
    .support-item h3 { font-family: var(--font-display); font-size: clamp(19px, 2vw, 24px); font-weight: 500; color: var(--green-deep); margin-bottom: 8px; }
    .support-item p { font-size: 14.5px; color: var(--text-2); line-height: 1.66; max-width: 54ch; }
    @media (max-width: 820px) { .support-grid { grid-template-columns: 1fr; gap: 36px; } .support-intro { position: static; } }

    /* ================================================================ CTA */
    .cta-section { background: var(--bg-green); text-align: center; overflow: hidden; }
    .cta-inner { max-width: 720px; margin-inline: auto; position: relative; z-index: 1; }
    .cta-inner .eyebrow { margin-bottom: 22px; display: block; }
    .cta-bloom { font-family: var(--font-script); font-weight: 700; font-size: clamp(48px, 8vw, 104px); line-height: 1; color: var(--pink-mid); margin-bottom: 8px; }
    .cta-inner h2 { font-family: var(--font-display); font-size: clamp(30px, 4vw, 52px); font-weight: 400; line-height: 1.1; color: var(--green-deep); margin-bottom: 22px; }
    .cta-inner p { margin-inline: auto; margin-bottom: 44px; }
    .cta-actions { display: flex; align-items: center; justify-content: center; gap: 24px; flex-wrap: wrap; }

    /* ================================================================ CONNECT + PATIENCE */
    .connect-grid { display: grid; grid-template-columns: 1fr 1fr; gap: clamp(28px, 4vw, 56px); }
    .connect-card { background: var(--bg); border: 1px solid var(--border); border-radius: 24px; padding: clamp(32px, 4vw, 48px); position: relative; overflow: hidden; }
    .connect-card .leaf-accent { bottom: -24px; right: -16px; width: 130px; height: 130px; opacity: 0.16; }
    .connect-card h3 { font-family: var(--font-script); font-weight: 700; font-size: clamp(28px, 3.4vw, 40px); color: var(--pink-mid); margin-bottom: 14px; }
    .connect-pill { display: inline-block; font-size: 11px; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase;
      color: var(--green-deep); background: var(--green-light); padding: 6px 14px; border-radius: 100px; margin-bottom: 22px; }
    .connect-card > p { font-size: 14.5px; color: var(--text-2); line-height: 1.66; margin-bottom: 24px; max-width: 42ch; }
    .connect-line { display: flex; align-items: center; gap: 14px; padding-block: 12px; border-top: 1px solid var(--border); }
    .connect-line:last-of-type { border-bottom: 1px solid var(--border); }
    .connect-line svg { width: 18px; height: 18px; color: var(--green-mid); flex-shrink: 0; }
    .connect-line .ck { font-size: 12px; color: var(--text-3); letter-spacing: 0.04em; width: 70px; flex-shrink: 0; }
    .connect-line .cv { font-size: 15px; color: var(--text); font-weight: 500; }

    .patience-head { display: flex; align-items: center; gap: 12px; margin-bottom: 20px; }
    .patience-head svg { width: 22px; height: 22px; color: var(--green-mid); }
    .patience-head h3 { font-family: var(--font-display); font-size: clamp(20px, 2.2vw, 27px); font-weight: 500; color: var(--green-deep); }
    .patience-card p { font-size: 14.5px; color: var(--text-2); line-height: 1.72; margin-bottom: 16px; }
    .patience-card p:last-child { margin-bottom: 0; }
    @media (max-width: 820px) { .connect-grid { grid-template-columns: 1fr; } }

    /* ================================================================ FOOTER */
    .footer { padding-block: 54px; border-top: 1px solid var(--border); background: var(--bg); }
    .footer-inner { display: flex; align-items: flex-start; justify-content: space-between; flex-wrap: wrap; gap: 24px; }
    .footer-brand { font-family: var(--font-display); font-size: 16px; font-weight: 600; letter-spacing: 0.08em;
      text-transform: uppercase; color: var(--green-deep); display: flex; align-items: baseline; gap: 7px; margin-bottom: 8px; }
    .footer-brand .script { font-size: 24px; letter-spacing: 0; text-transform: none; color: var(--pink-mid); }
    .footer-tagline { font-size: 13px; color: var(--text-3); }
    .footer-motto { font-family: var(--font-script); font-weight: 600; font-size: clamp(20px, 2.4vw, 30px); color: var(--pink-mid); max-width: 20ch; }
    .footer-right { font-size: 13px; color: var(--text-3); text-align: right; }

    /* ================================================================ REDUCED MOTION */
    @media (prefers-reduced-motion: reduce) {
      .bloom-svg, .bloom-center-dot, .marquee-track, .scroll-line { animation: none; }
      .reveal, .reveal-left { opacity: 1; transform: none; transition: none; }
    }
  </style>
</head>
<body>

<!-- ═══ NAV ═══ -->
<nav class="nav" id="nav" aria-label="Main navigation">
  <div class="nav-inner">
    <a href="#hero" class="nav-logo">Where We <span class="script">Bloom</span></a>
    <ul class="nav-links">
      <li><a href="#story">Our Story</a></li>
      <li><a href="#purpose">Purpose</a></li>
      <li><a href="#how">How We Bloom</a></li>
      <li><a href="#support">Support</a></li>
    </ul>
    <a href="#connect" class="nav-btn">Get in Touch</a>
  </div>
</nav>

<!-- ═══ HERO ═══ -->
<section class="hero" id="hero" aria-label="Hero">
  <div class="hero-left">
    <p class="hero-eyebrow reveal">A Volunteer-Driven Community Initiative</p>
    <div class="hero-lockup reveal d-1">
      <span class="where-we">Where We</span>
      <span class="bloom">Bloom</span>
    </div>
    <p class="hero-tagline reveal d-2">Where Ideas Bloom.<br>Communities Thrive.</p>
    <p class="hero-sub reveal d-3">
      We turn everyday ideas into action, identifying needs, developing practical
      projects, and bringing volunteers and communities together to make a
      <span class="hl-pink">positive difference.</span>
    </p>
    <div class="hero-actions reveal d-4">
      <a href="#story" class="btn-solid">Our Story</a>
      <a href="#support" class="btn-ghost">
        How to help
        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.5 7h9M7 2.5 11.5 7 7 11.5"></path></svg>
      </a>
    </div>
  </div>

  <div class="hero-right" aria-hidden="true">
    <div class="bloom-wrap">
      <svg class="bloom-svg" viewBox="0 0 400 400" xmlns="http://www.w3.org/2000/svg">
        <circle cx="200" cy="200" r="190" fill="none" stroke="oklch(62% 0.095 134)" stroke-width="0.8" opacity="0.28"></circle>
        <circle cx="200" cy="200" r="165" fill="none" stroke="oklch(62% 0.095 134)" stroke-width="0.6" opacity="0.38"></circle>
        <circle cx="200" cy="200" r="138" fill="none" stroke="oklch(52% 0.100 137)" stroke-width="0.5" opacity="0.48"></circle>
        <ellipse cx="200" cy="120" rx="28" ry="68" fill="oklch(62% 0.095 134)" opacity="0.20" transform="rotate(0 200 200)"></ellipse>
        <ellipse cx="200" cy="120" rx="28" ry="68" fill="oklch(62% 0.095 134)" opacity="0.20" transform="rotate(45 200 200)"></ellipse>
        <ellipse cx="200" cy="120" rx="28" ry="68" fill="oklch(62% 0.095 134)" opacity="0.20" transform="rotate(90 200 200)"></ellipse>
        <ellipse cx="200" cy="120" rx="28" ry="68" fill="oklch(62% 0.095 134)" opacity="0.20" transform="rotate(135 200 200)"></ellipse>
        <ellipse cx="200" cy="120" rx="28" ry="68" fill="oklch(62% 0.095 134)" opacity="0.20" transform="rotate(180 200 200)"></ellipse>
        <ellipse cx="200" cy="120" rx="28" ry="68" fill="oklch(62% 0.095 134)" opacity="0.20" transform="rotate(225 200 200)"></ellipse>
        <ellipse cx="200" cy="120" rx="28" ry="68" fill="oklch(62% 0.095 134)" opacity="0.20" transform="rotate(270 200 200)"></ellipse>
        <ellipse cx="200" cy="120" rx="28" ry="68" fill="oklch(62% 0.095 134)" opacity="0.20" transform="rotate(315 200 200)"></ellipse>
        <circle cx="200" cy="200" r="56" fill="none" stroke="oklch(52% 0.100 137)" stroke-width="1" opacity="0.6"></circle>
        <ellipse cx="200" cy="158" rx="16" ry="38" fill="oklch(52% 0.100 137)" opacity="0.30" transform="rotate(0 200 200)"></ellipse>
        <ellipse cx="200" cy="158" rx="16" ry="38" fill="oklch(52% 0.100 137)" opacity="0.30" transform="rotate(60 200 200)"></ellipse>
        <ellipse cx="200" cy="158" rx="16" ry="38" fill="oklch(52% 0.100 137)" opacity="0.30" transform="rotate(120 200 200)"></ellipse>
        <ellipse cx="200" cy="158" rx="16" ry="38" fill="oklch(52% 0.100 137)" opacity="0.30" transform="rotate(180 200 200)"></ellipse>
        <ellipse cx="200" cy="158" rx="16" ry="38" fill="oklch(52% 0.100 137)" opacity="0.30" transform="rotate(240 200 200)"></ellipse>
        <ellipse cx="200" cy="158" rx="16" ry="38" fill="oklch(52% 0.100 137)" opacity="0.30" transform="rotate(300 200 200)"></ellipse>
      </svg>
      <div class="bloom-center-dot"></div>
    </div>
    <span class="hero-ghost-word">Bloom</span>
    <div class="hero-quote">
      <p>"A single act of kindness can bloom into a project, a movement, or lasting change."</p>
    </div>
  </div>

  <div class="scroll-cue" aria-hidden="true">
    <div class="scroll-line"></div>
    <span>Scroll</span>
  </div>
</section>

<!-- ═══ MARQUEE ═══ -->
<div class="marquee-band" aria-hidden="true">
  <div class="marquee-track">
    <span class="marquee-item">Ideas Into Action</span>
    <span class="marquee-item">Community-Driven</span>
    <span class="marquee-item">Volunteer Powered</span>
    <span class="marquee-item">Practical Projects</span>
    <span class="marquee-item">Partnerships</span>
    <span class="marquee-item">Positive Change</span>
    <span class="marquee-item">Small Steps, Big Impact</span>
    <span class="marquee-item">Ideas Into Action</span>
    <span class="marquee-item">Community-Driven</span>
    <span class="marquee-item">Volunteer Powered</span>
    <span class="marquee-item">Practical Projects</span>
    <span class="marquee-item">Partnerships</span>
    <span class="marquee-item">Positive Change</span>
    <span class="marquee-item">Small Steps, Big Impact</span>
  </div>
</div>

<!-- ═══ OUR STORY ═══ -->
<section class="section" id="story" aria-labelledby="story-heading">
  <div class="container">
    <p class="story-ghost reveal" aria-hidden="true">Our Story</p>
    <div class="story-grid">
      <div class="story-sticky">
        <span class="eyebrow reveal">Our Story</span>
        <h2 class="display-lg reveal d-1" id="story-heading">From idea<br>to action.</h2>
      </div>
      <div class="story-body">
        <p class="story-lead reveal">
          Where We Bloom was created because, as a young social worker, I constantly
          had ideas about ways to give back but they always remained just that:
          <span class="hl">ideas.</span>
        </p>
        <p class="reveal">
          I finally decided that instead of waiting for the perfect opportunity, I
          wanted to start implementing at least one idea every now and then. Where We
          Bloom is currently a voluntary community initiative, with the hope of one day
          becoming a registered organisation with a strong structure and lasting impact.
        </p>
        <p class="reveal">
          For now, it serves as a platform where people like myself can bring their ideas
          to life and work together to make a positive difference in their communities.
          Many of us notice needs around us and think, <em>"Someone should do something
          about that."</em> Where We Bloom exists to help turn those ideas into action.
        </p>
        <p class="reveal">
          Rather than focusing on one specific cause, we identify needs, develop practical
          solutions, and bring together volunteers, organisations, and community members to
          make those ideas a reality. We believe that a single act of kindness can
          <span class="emph">bloom</span> into a project, a movement, or lasting change.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- ═══ VISION / MISSION / PURPOSE ═══ -->
<section class="vmp-section section" id="purpose" aria-labelledby="vmp-heading">
  <div class="container">
    <div class="vmp-grid">
      <div class="vmp-card reveal" aria-labelledby="vmp-heading">
        <span class="num" aria-hidden="true">i</span>
        <h3 id="vmp-heading">Vision</h3>
        <p>To inspire others to become agents of positive change within their communities.</p>
        <div class="leaf-accent" aria-hidden="true"><svg viewBox="0 0 100 100" fill="none"><path d="M50 95 C50 60 20 40 12 12 C45 18 70 40 70 78 Z" fill="oklch(62% 0.095 134)"></path></svg></div>
      </div>
      <div class="vmp-card feature reveal d-1">
        <span class="num" aria-hidden="true">ii</span>
        <h3>Mission</h3>
        <p>A volunteer-driven community initiative that nurtures ideas from concept to implementation. Through collaboration, creativity, and community partnerships, we identify needs, develop practical projects, and work alongside volunteers to create opportunities that improve lives and strengthen communities.</p>
        <div class="leaf-accent" aria-hidden="true"><svg viewBox="0 0 100 100" fill="none"><path d="M50 95 C50 60 20 40 12 12 C45 18 70 40 70 78 Z" fill="oklch(88% 0.045 134)"></path></svg></div>
      </div>
      <div class="vmp-card reveal d-2">
        <span class="num" aria-hidden="true">iii</span>
        <h3>Purpose</h3>
        <p>To create a space where ideas, talents, and time can make a meaningful difference in communities.</p>
        <div class="leaf-accent" aria-hidden="true"><svg viewBox="0 0 100 100" fill="none"><path d="M50 95 C50 60 20 40 12 12 C45 18 70 40 70 78 Z" fill="oklch(62% 0.095 134)"></path></svg></div>
      </div>
    </div>
  </div>
</section>

<!-- ═══ HOW WE PLAN TO BLOOM ═══ -->
<section class="section" id="how" aria-labelledby="how-heading">
  <div class="container">
    <div class="bloom-header">
      <span class="eyebrow reveal">How We Plan to Bloom</span>
      <h2 class="display-lg reveal d-1" id="how-heading">Every project<br>grows in stages.</h2>
      <p class="body-lg reveal d-2">Our approach is simple and grounded, we let each idea take root, grow, and flower into something the community can feel.</p>
    </div>
    <div class="steps">
      <div class="step reveal">
        <div class="step-num"><span class="step-dot">01</span><span class="step-line"></span></div>
        <h3>Identify the need</h3>
        <p>We begin by listening, spotting a real need within the community that an idea could answer.</p>
      </div>
      <div class="step reveal d-1">
        <div class="step-num"><span class="step-dot">02</span><span class="step-line"></span></div>
        <h3>Brainstorm solutions</h3>
        <p>We shape practical, achievable solutions and think carefully about what would truly help.</p>
      </div>
      <div class="step reveal d-2">
        <div class="step-num"><span class="step-dot">03</span><span class="step-line"></span></div>
        <h3>Connect resources</h3>
        <p>We bring together volunteers, partners, donors, and other resources to make it possible.</p>
      </div>
      <div class="step reveal d-1">
        <div class="step-num"><span class="step-dot">04</span><span class="step-line"></span></div>
        <h3>Put ideas into action</h3>
        <p>We roll up our sleeves and put the plan to work, turning intention into real impact.</p>
      </div>
      <div class="step reveal d-2">
        <div class="step-num"><span class="step-dot">05</span><span class="step-line"></span></div>
        <h3>Celebrate &amp; reflect</h3>
        <p>We celebrate every success and reflect honestly on what we have learned.</p>
      </div>
      <div class="step reveal d-3">
        <div class="step-num"><span class="step-dot">06</span><span class="step-line"></span></div>
        <h3>Grow forward</h3>
        <p>We evaluate our impact and use those lessons to inspire the next project.</p>
      </div>
    </div>
  </div>
</section>

<!-- ═══ OUR HOPE ═══ -->
<section class="hope-section section" aria-labelledby="hope-heading">
  <div class="container">
    <div class="hope-editorial">
      <div class="hope-mark reveal-left" aria-hidden="true">
        <svg viewBox="0 0 80 80" width="100%" height="100%">
          <circle cx="40" cy="40" r="38" fill="none" stroke="oklch(82% 0.075 134)" stroke-width="0.6" opacity="0.4"></circle>
          <circle cx="40" cy="40" r="28" fill="none" stroke="oklch(82% 0.075 134)" stroke-width="0.6" opacity="0.6"></circle>
          <path d="M40 18 L48 36 L40 52 L32 36 Z" fill="oklch(82% 0.075 134)" opacity="0.55"></path>
        </svg>
      </div>
      <span class="eyebrow reveal" style="color: oklch(82% 0.075 134); margin-bottom: 28px; display: block;">Our Hope for the Future</span>
      <h2 class="hope-statement reveal d-1" id="hope-heading">We dream of transforming ideas into <em>meaningful action.</em></h2>
      <div class="hope-body">
        <p class="reveal">
          Although Where We Bloom is only just beginning, we hope to encourage ideas, bring
          volunteers together, build partnerships with organisations and businesses, respond
          to community needs, and ultimately inspire others to become agents of positive change.
        </p>
        <p class="reveal d-1">
          We know that every journey starts with a single step, and ours is no different. We are
          intentionally starting small, learning as we grow, and building one project at a time.
          There is so much more to come and we cannot wait to share it.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- ═══ HOW YOU CAN SUPPORT ═══ -->
<section class="section" id="support" aria-labelledby="support-heading">
  <div class="container">
    <div class="support-grid">
      <div class="support-intro">
        <span class="eyebrow reveal">How You Can Support</span>
        <h2 class="display-md reveal d-1" id="support-heading">Support with clarity and care.</h2>
        <p class="body-lg reveal d-2">As a growing, volunteer-driven initiative, we keep giving simple, transparent, and tied to real needs.</p>
      </div>
      <div class="support-list">
        <div class="support-item reveal">
          <div class="support-item-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="8" width="18" height="12" rx="2"></rect><path d="M3 8l3-4h12l3 4M12 8v12" stroke-linejoin="round"></path></svg></div>
          <div>
            <h3>Item donations only</h3>
            <p>As we are not yet a registered organisation, we do not accept cash or monetary donations. When a project calls for it, we request specific item donations instead.</p>
          </div>
        </div>
        <div class="support-item reveal d-1">
          <div class="support-item-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 21s-7-4.5-7-10a4 4 0 017-2.5A4 4 0 0119 11c0 5.5-7 10-7 10Z" stroke-linejoin="round"></path></svg></div>
          <div>
            <h3>Transparent by design</h3>
            <p>To ensure complete transparency, we only ever request donations for a specific, named project, never for general funds.</p>
          </div>
        </div>
        <div class="support-item reveal d-2">
          <div class="support-item-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="10" r="3"></circle><path d="M12 13c-4 0-6 2.5-6 6h12c0-3.5-2-6-6-6ZM12 2v3" stroke-linecap="round" stroke-linejoin="round"></path></svg></div>
          <div>
            <h3>Clear collection points</h3>
            <p>When a project launches, we'll share exactly what is needed and communicate a collection or drop-off point for donations.</p>
          </div>
        </div>
        <div class="support-item reveal d-3">
          <div class="support-item-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M17 20a5 5 0 00-10 0M12 12a4 4 0 100-8 4 4 0 000 8Z" stroke-linecap="round" stroke-linejoin="round"></path></svg></div>
          <div>
            <h3>Volunteer your time</h3>
            <p>Ideas, talents, and time are our greatest resource. Reach out to volunteer, collaborate, or bring an idea of your own to life.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══ CTA ═══ -->
<section class="cta-section section" id="connect" aria-labelledby="cta-heading">
  <div class="container">
    <div class="cta-inner">
      <span class="eyebrow reveal">Get Involved</span>
      <p class="cta-bloom reveal d-1">Ready to bloom?</p>
      <h2 class="reveal d-2" id="cta-heading">Bring an idea to life with us.</h2>
      <p class="body-lg reveal d-3">
        For enquiries, collaborations, volunteering opportunities, or future project
        updates, we would love to hear from you.
      </p>
      <div class="cta-actions reveal d-4">
        <a href="mailto:wwbsupport@gmail.com" class="btn-solid">Reach Out</a>
      </div>
    </div>
  </div>
</section>

<!-- ═══ CONNECT + PATIENCE ═══ -->
<section class="section" style="padding-top: 0;" aria-label="Contact details">
  <div class="container">
    <div class="connect-grid">
      <div class="connect-card reveal">
        <div class="leaf-accent" aria-hidden="true"><svg viewBox="0 0 100 100" fill="none"><path d="M50 95 C50 60 20 40 12 12 C45 18 70 40 70 78 Z" fill="oklch(62% 0.095 134)"></path></svg></div>
        <h3>Connect With Us</h3>
        <span class="connect-pill">Enquiries &amp; Collaborations</span>
        <p>For enquiries, collaborations, volunteering opportunities, or future project updates, please reach out.</p>
        <div class="connect-line">
          <span class="ck">Email</span>
          <span class="cv">wwbsupport@gmail.com</span>
        </div>
        <div class="connect-line">
          <span class="ck">Reach</span>
          <span class="cv">Community-based</span>
        </div>
      </div>

      <div class="connect-card reveal d-1" style="background: var(--pink-xlight); border-color: var(--pink-light);">
        <div class="patience-head">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
          <h3>Please Allow Time</h3>
        </div>
        <div class="patience-card">
          <p>Where We Bloom is a volunteer-driven initiative that is currently starting out, and everything is managed after hours.</p>
          <p>We kindly ask for your patience while we respond to enquiries and messages. We truly appreciate your support and understanding as we continue to grow.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══ FOOTER ═══ -->
<footer class="footer">
  <div class="container">
    <div class="footer-inner">
      <div>
        <p class="footer-brand">Where We <span class="script">Bloom</span></p>
        <p class="footer-tagline">Where Ideas Bloom. Communities Thrive.</p>
      </div>
      <p class="footer-motto">Thank you for being part of the beginning of our journey.</p>
      <div class="footer-right">
        <p>&copy; 2026 Where We Bloom</p>
        <p style="margin-top: 4px;">A voluntary community initiative.</p>
      </div>
    </div>
  </div>
</footer>

<script>
  const nav = document.getElementById('nav');
  window.addEventListener('scroll', () => { nav.classList.toggle('scrolled', window.scrollY > 48); }, { passive: true });

  const revealObs = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      entry.target.classList.add('is-visible');
      revealObs.unobserve(entry.target);
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -56px 0px' });
  document.querySelectorAll('.reveal, .reveal-left').forEach(el => revealObs.observe(el));

  const bloomWrap = document.querySelector('.bloom-wrap');
  if (bloomWrap) {
    let ticking = false;
    window.addEventListener('scroll', () => {
      if (ticking) return; ticking = true;
      requestAnimationFrame(() => {
        const y = window.scrollY;
        if (y < window.innerHeight) bloomWrap.style.transform = `translateY(${y * 0.10}px)`;
        ticking = false;
      });
    }, { passive: true });
  }
</script>

</body>
</html>
