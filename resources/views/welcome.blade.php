<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Where We Bloom — Nurturing Growth. Supporting Minds.</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garant:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400;1,500&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet">
  <style>
    /* ================================================================
       DESIGN TOKENS
    ================================================================ */
    :root {
      /* Colors — OKLCH, warm-tinted neutrals, sage green identity */
      --bg:           oklch(97.5% 0.008 88);
      --bg-alt:       oklch(95%   0.010 88);
      --bg-green:     oklch(93%   0.035 148);
      --bg-dark:      oklch(16%   0.012 65);

      --text:         oklch(17%   0.012 65);
      --text-2:       oklch(42%   0.012 70);
      --text-3:       oklch(62%   0.010 75);

      --green:        oklch(49%   0.135 148);
      --green-mid:    oklch(42%   0.110 148);
      --green-dark:   oklch(33%   0.090 148);
      --green-light:  oklch(89%   0.055 148);
      --green-xlight: oklch(94%   0.028 148);

      --warm:         oklch(62%   0.100 52);
      --warm-light:   oklch(93%   0.035 52);

      --border:       oklch(88%   0.012 80);
      --border-dark:  oklch(80%   0.015 80);

      /* Type */
      --font-display: 'Cormorant Garant', Georgia, serif;
      --font-body:    'DM Sans', system-ui, sans-serif;

      /* Easing */
      --ease-out:    cubic-bezier(0.23, 1, 0.32, 1);
      --ease-in-out: cubic-bezier(0.77, 0, 0.175, 1);

      /* Layout */
      --max-w:       1340px;
      --pad-x:       clamp(20px, 5vw, 80px);
      --section-gap: clamp(80px, 10vw, 152px);
    }

    /* ================================================================
       RESET
    ================================================================ */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; -webkit-font-smoothing: antialiased; text-rendering: optimizeLegibility; }
    body { background: var(--bg); color: var(--text); font-family: var(--font-body); font-size: 16px; line-height: 1.6; overflow-x: hidden; }
    img  { display: block; max-width: 100%; }
    ul   { list-style: none; }
    a    { text-decoration: none; color: inherit; }

    /* ================================================================
       LAYOUT UTILITIES
    ================================================================ */
    .container {
      max-width: var(--max-w);
      margin-inline: auto;
      padding-inline: var(--pad-x);
    }
    .section { padding-block: var(--section-gap); }

    /* ================================================================
       TYPOGRAPHY SCALE
    ================================================================ */
    .display-xl {
      font-family: var(--font-display);
      font-size: clamp(54px, 8.5vw, 116px);
      font-weight: 300;
      line-height: 0.97;
      letter-spacing: -0.025em;
    }
    .display-lg {
      font-family: var(--font-display);
      font-size: clamp(38px, 5vw, 72px);
      font-weight: 400;
      line-height: 1.06;
      letter-spacing: -0.015em;
    }
    .display-md {
      font-family: var(--font-display);
      font-size: clamp(26px, 3vw, 44px);
      font-weight: 400;
      line-height: 1.18;
      letter-spacing: -0.008em;
    }
    .eyebrow {
      font-family: var(--font-body);
      font-size: 11px;
      font-weight: 500;
      letter-spacing: 0.16em;
      text-transform: uppercase;
      color: var(--green-mid);
    }
    .body-lg {
      font-size: clamp(15px, 1.4vw, 18px);
      color: var(--text-2);
      line-height: 1.72;
      max-width: 64ch;
    }

    /* ================================================================
       SCROLL REVEAL — intersection observer driven
    ================================================================ */
    .reveal {
      opacity: 0;
      transform: translateY(30px);
      transition: opacity 750ms var(--ease-out), transform 750ms var(--ease-out);
    }
    .reveal-left {
      opacity: 0;
      transform: translateX(-36px);
      transition: opacity 750ms var(--ease-out), transform 750ms var(--ease-out);
    }
    .reveal.is-visible,
    .reveal-left.is-visible { opacity: 1; transform: none; }

    /* Stagger cascade */
    .d-1 { transition-delay:  80ms; }
    .d-2 { transition-delay: 160ms; }
    .d-3 { transition-delay: 240ms; }
    .d-4 { transition-delay: 320ms; }
    .d-5 { transition-delay: 400ms; }

    /* ================================================================
       NAVIGATION
    ================================================================ */
    .nav {
      position: fixed;
      inset: 0 0 auto 0;
      z-index: 200;
      padding-block: 22px;
      transition: background 400ms var(--ease-out),
                  border-color 400ms var(--ease-out),
                  padding-block 300ms var(--ease-out);
    }
    .nav.scrolled {
      background: oklch(97.5% 0.008 88 / 0.90);
      border-bottom: 1px solid var(--border);
      padding-block: 14px;
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
    }
    .nav-inner {
      max-width: var(--max-w);
      margin-inline: auto;
      padding-inline: var(--pad-x);
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .nav-logo {
      font-family: var(--font-display);
      font-size: 19px;
      font-weight: 500;
      letter-spacing: -0.01em;
      color: var(--text);
    }
    .nav-logo em { font-style: normal; color: var(--green-mid); }
    .nav-links {
      display: flex;
      gap: 32px;
    }
    .nav-links a {
      font-size: 13.5px;
      color: var(--text-2);
      transition: color 180ms ease-out;
    }
    .nav-links a:hover { color: var(--text); }
    .nav-btn {
      font-size: 13.5px;
      font-weight: 500;
      color: var(--bg);
      background: var(--green-dark);
      padding: 10px 22px;
      border-radius: 100px;
      transition: background 180ms ease-out, transform 140ms ease-out;
    }
    .nav-btn:hover  { background: var(--green-mid); }
    .nav-btn:active { transform: scale(0.97); }

    @media (max-width: 740px) {
      .nav-links { display: none; }
    }

    /* ================================================================
       HERO — asymmetric 55 / 45 split screen
    ================================================================ */
    .hero {
      display: grid;
      grid-template-columns: 1fr 1fr;
      min-height: 100dvh;
      position: relative;
    }
    .hero-left {
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: clamp(100px, 14vh, 160px) var(--pad-x) clamp(60px, 8vh, 100px);
      position: relative;
      z-index: 1;
    }
    .hero-eyebrow {
      font-family: var(--font-body);
      font-size: 11px;
      font-weight: 500;
      letter-spacing: 0.16em;
      text-transform: uppercase;
      color: var(--green-mid);
      margin-bottom: 28px;
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .hero-eyebrow::before {
      content: '';
      display: block;
      width: 28px;
      height: 1px;
      background: var(--green);
    }
    .hero-headline {
      font-family: var(--font-display);
      font-size: clamp(52px, 7.5vw, 106px);
      font-weight: 300;
      line-height: 0.96;
      letter-spacing: -0.03em;
      color: var(--text);
      margin-bottom: 36px;
    }
    .hero-headline em {
      font-style: italic;
      color: var(--green-mid);
    }
    .hero-sub {
      font-size: clamp(15px, 1.4vw, 18px);
      color: var(--text-2);
      line-height: 1.70;
      max-width: 50ch;
      margin-bottom: 52px;
    }
    .hero-actions {
      display: flex;
      align-items: center;
      gap: 24px;
      flex-wrap: wrap;
    }
    .btn-solid {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-size: 14px;
      font-weight: 500;
      color: var(--bg);
      background: var(--green-dark);
      padding: 14px 30px;
      border-radius: 100px;
      transition: background 180ms ease-out, transform 140ms ease-out;
    }
    .btn-solid:hover  { background: var(--green-mid); }
    .btn-solid:active { transform: scale(0.97); }
    .btn-ghost {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-size: 14px;
      font-weight: 400;
      color: var(--text-2);
      border-bottom: 1px solid var(--border-dark);
      padding-bottom: 2px;
      transition: color 180ms ease-out, border-color 180ms ease-out;
    }
    .btn-ghost:hover { color: var(--text); border-color: var(--text); }
    .btn-ghost svg   { transition: transform 200ms var(--ease-out); }
    .btn-ghost:hover svg { transform: translateX(4px); }

    /* Hero right — bloom canvas */
    .hero-right {
      background: var(--bg-green);
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
    }

    /* Organic bloom SVG art */
    .bloom-wrap {
      position: relative;
      width: clamp(260px, 38vw, 480px);
      height: clamp(260px, 38vw, 480px);
    }
    .bloom-svg {
      width: 100%;
      height: 100%;
      animation: bloom-rotate 60s linear infinite;
    }
    .bloom-center-dot {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 14%;
      height: 14%;
      background: var(--green-mid);
      border-radius: 50%;
      animation: bloom-pulse 4s ease-in-out infinite;
    }

    @keyframes bloom-rotate {
      from { transform: rotate(0deg); }
      to   { transform: rotate(360deg); }
    }
    @keyframes bloom-pulse {
      0%, 100% { transform: translate(-50%, -50%) scale(1); opacity: 1; }
      50%       { transform: translate(-50%, -50%) scale(1.18); opacity: 0.8; }
    }

    /* Ghost word behind visual */
    .hero-ghost-word {
      position: absolute;
      bottom: -12px;
      right: -16px;
      font-family: var(--font-display);
      font-size: clamp(88px, 18vw, 260px);
      font-weight: 300;
      color: var(--green-light);
      line-height: 1;
      user-select: none;
      pointer-events: none;
      opacity: 0.55;
    }

    /* Quote overlay at bottom of hero-right */
    .hero-quote {
      position: absolute;
      bottom: 36px;
      left: 36px;
      right: 36px;
    }
    .hero-quote p {
      font-family: var(--font-display);
      font-size: clamp(13px, 1.3vw, 16px);
      font-style: italic;
      color: var(--green-dark);
      line-height: 1.55;
      opacity: 0.75;
    }

    /* Scroll indicator */
    .scroll-cue {
      position: absolute;
      bottom: 32px;
      left: 50%;
      transform: translateX(-50%);
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 10px;
      color: var(--text-3);
    }
    .scroll-cue span {
      font-size: 10px;
      letter-spacing: 0.14em;
      text-transform: uppercase;
    }
    .scroll-line {
      width: 1px;
      height: 36px;
      background: linear-gradient(to bottom, var(--green-mid), transparent);
      animation: scroll-drop 2.2s ease-in-out infinite;
      transform-origin: top;
    }
    @keyframes scroll-drop {
      0%   { transform: scaleY(0); transform-origin: top; opacity: 1; }
      50%  { transform: scaleY(1); transform-origin: top; opacity: 1; }
      51%  { transform: scaleY(1); transform-origin: bottom; opacity: 1; }
      100% { transform: scaleY(0); transform-origin: bottom; opacity: 0; }
    }

    @media (max-width: 740px) {
      .hero { grid-template-columns: 1fr; min-height: auto; padding-top: 80px; }
      .hero-left { padding-top: 32px; padding-bottom: 40px; }
      .hero-right { min-height: 72vw; }
      .hero-ghost-word { display: none; }
      .scroll-cue { display: none; }
    }

    /* ================================================================
       MARQUEE BAND
    ================================================================ */
    .marquee-band {
      background: var(--green-dark);
      padding-block: 18px;
      overflow: hidden;
    }
    .marquee-track {
      display: flex;
      width: max-content;
      animation: marquee-scroll 28s linear infinite;
    }
    .marquee-item {
      display: flex;
      align-items: center;
      gap: 24px;
      padding-inline: 20px;
      font-size: 12px;
      font-weight: 400;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--green-light);
      white-space: nowrap;
    }
    .marquee-item::after {
      content: '';
      width: 3px;
      height: 3px;
      border-radius: 50%;
      background: var(--green);
      flex-shrink: 0;
    }
    @keyframes marquee-scroll {
      from { transform: translateX(0); }
      to   { transform: translateX(-50%); }
    }

    /* ================================================================
       SECTION — VISION  (editorial sticky layout)
    ================================================================ */
    .vision-ghost {
      font-family: var(--font-display);
      font-size: clamp(88px, 16vw, 220px);
      font-weight: 300;
      color: var(--border);
      line-height: 1;
      pointer-events: none;
      user-select: none;
      margin-bottom: clamp(-44px, -8vw, -110px);
    }
    .vision-grid {
      display: grid;
      grid-template-columns: 1fr 1.25fr;
      gap: clamp(40px, 8vw, 120px);
      align-items: start;
    }
    .vision-sticky {
      position: sticky;
      top: 100px;
    }
    .vision-sticky .eyebrow { margin-bottom: 18px; }
    .vision-sticky h2 { margin-bottom: 0; }
    .pullquote {
      font-family: var(--font-display);
      font-size: clamp(20px, 2.2vw, 32px);
      font-weight: 300;
      font-style: italic;
      line-height: 1.45;
      color: var(--text);
      border-left: 2px solid var(--green);
      padding-left: 26px;
      margin-bottom: 28px;
    }

    @media (max-width: 740px) {
      .vision-grid { grid-template-columns: 1fr; gap: 28px; }
      .vision-sticky { position: static; }
    }

    /* ================================================================
       SECTION — MISSION  (tinted bg, circle + text)
    ================================================================ */
    .mission-section { background: var(--bg-green); }
    .mission-inner {
      display: grid;
      grid-template-columns: 0.85fr 1fr;
      gap: clamp(40px, 8vw, 100px);
      align-items: center;
    }
    .mission-circle-wrap {
      position: relative;
    }
    .mission-circle {
      width: 100%;
      aspect-ratio: 1;
      border-radius: 50%;
      background: var(--green-mid);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: clamp(28px, 5vw, 52px);
    }
    .mission-circle-text {
      font-family: var(--font-display);
      font-size: clamp(20px, 2.8vw, 38px);
      font-weight: 300;
      font-style: italic;
      color: var(--bg);
      text-align: center;
      line-height: 1.3;
    }
    /* Small orbiting dot */
    .orbit-dot {
      position: absolute;
      top: 8%;
      right: -4%;
      width: clamp(14px, 2.5vw, 22px);
      height: clamp(14px, 2.5vw, 22px);
      background: var(--warm);
      border-radius: 50%;
      animation: orbit 12s linear infinite;
    }
    @keyframes orbit {
      from { transform: rotate(0deg) translateX(clamp(80px, 14vw, 170px)) rotate(0deg); }
      to   { transform: rotate(360deg) translateX(clamp(80px, 14vw, 170px)) rotate(-360deg); }
    }
    .mission-content .eyebrow { margin-bottom: 20px; }
    .mission-content .display-md { margin-bottom: 20px; }

    @media (max-width: 740px) {
      .mission-inner { grid-template-columns: 1fr; }
      .mission-circle-wrap { max-width: 280px; margin-inline: auto; }
    }

    /* ================================================================
       SECTION — VALUES  (numbered list, no cards)
    ================================================================ */
    .values-header {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 40px;
      align-items: end;
      margin-bottom: clamp(44px, 6vw, 72px);
    }
    .values-header .eyebrow { margin-bottom: 16px; }
    .values-list { border-top: 1px solid var(--border); }
    .value-row {
      display: grid;
      grid-template-columns: 72px 1fr;
      gap: 32px;
      padding-block: clamp(24px, 3.5vw, 40px);
      border-bottom: 1px solid var(--border);
      transition: background 240ms ease-out;
    }
    .value-row:hover { background: var(--warm-light); }
    .value-num {
      font-family: var(--font-display);
      font-size: 13px;
      color: var(--text-3);
      padding-top: 6px;
    }
    .value-body {}
    .value-name {
      font-family: var(--font-display);
      font-size: clamp(22px, 2.5vw, 32px);
      font-weight: 400;
      color: var(--text);
      margin-bottom: 10px;
    }
    .value-desc {
      font-size: 15px;
      color: var(--text-2);
      line-height: 1.68;
      max-width: 72ch;
    }

    @media (max-width: 740px) {
      .values-header { grid-template-columns: 1fr; }
      .value-row { grid-template-columns: 40px 1fr; gap: 16px; }
    }

    /* ================================================================
       SECTION — SERVICES  (three alternating full-width strips)
    ================================================================ */
    .services-intro { margin-bottom: clamp(44px, 6vw, 72px); }
    .services-intro .eyebrow { margin-bottom: 16px; }

    .service-strip {
      display: flex;
      gap: clamp(32px, 6vw, 80px);
      align-items: flex-start;
      padding: clamp(36px, 5vw, 72px) var(--pad-x);
      position: relative;
    }
    .service-strip::before {
      content: '';
      position: absolute;
      inset: 0;
      pointer-events: none;
    }
    .service-strip:nth-child(odd) {
      background: var(--bg-alt);
      flex-direction: row;
    }
    .service-strip:nth-child(even) {
      background: var(--green-dark);
      flex-direction: row-reverse;
    }
    .svc-num {
      font-family: var(--font-display);
      font-size: clamp(72px, 11vw, 152px);
      font-weight: 300;
      line-height: 1;
      flex-shrink: 0;
      color: var(--green-light);
      user-select: none;
    }
    .service-strip:nth-child(even) .svc-num {
      color: oklch(88% 0.05 148 / 0.30);
    }
    .svc-body { flex: 1; padding-top: 8px; }
    .svc-tag {
      font-size: 11px;
      font-weight: 500;
      letter-spacing: 0.16em;
      text-transform: uppercase;
      color: var(--green);
      margin-bottom: 14px;
    }
    .service-strip:nth-child(even) .svc-tag { color: var(--green-light); }
    .svc-name {
      font-family: var(--font-display);
      font-size: clamp(28px, 3.2vw, 48px);
      font-weight: 400;
      line-height: 1.1;
      color: var(--text);
      margin-bottom: 14px;
    }
    .service-strip:nth-child(even) .svc-name { color: var(--bg); }
    .svc-desc {
      font-size: 15px;
      color: var(--text-2);
      line-height: 1.70;
      max-width: 54ch;
      margin-bottom: 24px;
    }
    .service-strip:nth-child(even) .svc-desc {
      color: var(--green-light);
      opacity: 0.75;
    }
    .svc-list { display: flex; flex-direction: column; gap: 10px; }
    .svc-list li {
      display: flex;
      align-items: baseline;
      gap: 12px;
      font-size: 14px;
      color: var(--text-2);
      line-height: 1.5;
    }
    .svc-list li::before {
      content: '';
      width: 18px;
      height: 1px;
      background: var(--green);
      flex-shrink: 0;
      margin-top: 9px;
    }
    .service-strip:nth-child(even) .svc-list li { color: oklch(88% 0.04 148 / 0.70); }
    .service-strip:nth-child(even) .svc-list li::before { background: var(--green-light); }

    @media (max-width: 740px) {
      .service-strip,
      .service-strip:nth-child(even) { flex-direction: column; gap: 12px; }
      .svc-num { font-size: 52px; }
    }

    /* ================================================================
       SECTION — WHO WE SERVE
    ================================================================ */
    .serve-header { margin-bottom: clamp(44px, 6vw, 72px); }
    .serve-header .eyebrow { margin-bottom: 16px; }
    .serve-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: clamp(40px, 8vw, 120px);
    }
    .serve-block h3 {
      font-family: var(--font-display);
      font-size: clamp(20px, 2.2vw, 29px);
      font-weight: 400;
      color: var(--text);
      padding-bottom: 16px;
      margin-bottom: 24px;
      border-bottom: 1px solid var(--border);
    }
    .tag-group { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 32px; }
    .tag {
      font-size: 13.5px;
      font-weight: 400;
      padding: 8px 18px;
      border-radius: 100px;
      color: var(--green-dark);
      background: var(--green-xlight);
    }
    .tag.warm { color: var(--warm); background: var(--warm-light); }
    .collab-list li {
      display: flex;
      align-items: center;
      gap: 14px;
      font-size: 15px;
      color: var(--text-2);
      padding-block: 13px;
      border-bottom: 1px solid var(--border);
      transition: color 180ms ease-out, padding-left 200ms ease-out;
    }
    .collab-list li:first-child { border-top: 1px solid var(--border); }
    .collab-list li:hover { color: var(--text); padding-left: 8px; }
    .collab-list li::before {
      content: '';
      width: 5px;
      height: 5px;
      border-radius: 50%;
      background: var(--green-light);
      flex-shrink: 0;
    }

    @media (max-width: 740px) {
      .serve-grid { grid-template-columns: 1fr; }
    }

    /* ================================================================
       SECTION — SAFEGUARDING  (dark bg)
    ================================================================ */
    .safe-section { background: var(--bg-dark); }
    .safe-inner {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: clamp(40px, 8vw, 120px);
      align-items: start;
    }
    .safe-left .eyebrow { color: var(--green-light); margin-bottom: 20px; }
    .safe-left h2 { color: var(--bg); margin-bottom: 20px; }
    .safe-left p { font-size: 15px; color: oklch(72% 0.010 75); line-height: 1.72; }
    .safe-list { border-top: 1px solid oklch(28% 0.010 70); }
    .safe-item {
      padding-block: 22px;
      border-bottom: 1px solid oklch(28% 0.010 70);
    }
    .safe-item-title {
      font-family: var(--font-display);
      font-size: 19px;
      font-weight: 400;
      color: var(--bg);
      margin-bottom: 7px;
    }
    .safe-item p {
      font-size: 14px;
      color: oklch(62% 0.010 75);
      line-height: 1.6;
    }

    @media (max-width: 740px) {
      .safe-inner { grid-template-columns: 1fr; }
    }

    /* ================================================================
       SECTION — PSYCHOSOCIAL NOTE  (warm band)
    ================================================================ */
    .psych-section { background: var(--warm-light); }
    .psych-inner {
      display: grid;
      grid-template-columns: 0.6fr 1fr;
      gap: clamp(40px, 8vw, 100px);
      align-items: center;
    }
    .psych-icon {
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .psych-ring {
      width: clamp(120px, 18vw, 200px);
      height: clamp(120px, 18vw, 200px);
      border-radius: 50%;
      border: 2px solid var(--warm);
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
    }
    .psych-ring::before {
      content: '';
      position: absolute;
      inset: 18%;
      border-radius: 50%;
      border: 1px solid var(--warm);
      opacity: 0.5;
    }
    .psych-ring::after {
      content: '';
      position: absolute;
      inset: 36%;
      border-radius: 50%;
      background: var(--warm);
      opacity: 0.25;
    }
    .psych-body .eyebrow { color: var(--warm); margin-bottom: 16px; }
    .psych-body h2 { color: var(--text); margin-bottom: 16px; }
    .psych-body p { font-size: 15px; color: var(--text-2); line-height: 1.72; max-width: 62ch; }

    @media (max-width: 740px) {
      .psych-inner { grid-template-columns: 1fr; }
      .psych-icon { justify-content: flex-start; }
    }

    /* ================================================================
       SECTION — CTA
    ================================================================ */
    .cta-section { background: var(--bg-green); text-align: center; }
    .cta-inner { max-width: 680px; margin-inline: auto; }
    .cta-inner .eyebrow { margin-bottom: 22px; }
    .cta-inner h2 { margin-bottom: 20px; }
    .cta-inner p { margin-inline: auto; margin-bottom: 48px; }
    .cta-actions { display: flex; align-items: center; justify-content: center; gap: 24px; flex-wrap: wrap; }

    /* ================================================================
       FOOTER
    ================================================================ */
    .footer {
      padding-block: 48px;
      border-top: 1px solid var(--border);
    }
    .footer-inner {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 20px;
    }
    .footer-brand {
      font-family: var(--font-display);
      font-size: 18px;
      font-weight: 400;
      color: var(--text);
      margin-bottom: 5px;
    }
    .footer-brand em { font-style: normal; color: var(--green-mid); }
    .footer-tagline { font-size: 13px; color: var(--text-3); }
    .footer-right { font-size: 13px; color: var(--text-3); text-align: right; }

    /* ================================================================
       REDUCED MOTION
    ================================================================ */
    @media (prefers-reduced-motion: reduce) {
      .bloom-svg, .bloom-center-dot, .orbit-dot,
      .marquee-track, .scroll-line { animation: none; }
      .reveal, .reveal-left {
        opacity: 1; transform: none; transition: none;
      }
    }
  </style>
</head>
<body>

<!-- ═══════════════════════════════════════
     NAVIGATION
══════════════════════════════════════════ -->
<nav class="nav" id="nav" aria-label="Main navigation">
  <div class="nav-inner">
    <a href="#hero" class="nav-logo">Where We <em>Bloom</em></a>
    <ul class="nav-links">
      <li><a href="#vision">Vision</a></li>
      <li><a href="#values">Values</a></li>
      <li><a href="#services">Services</a></li>
      <li><a href="#community">Community</a></li>
    </ul>
    <a href="#connect" class="nav-btn">Get in Touch</a>
  </div>
</nav>


<!-- ═══════════════════════════════════════
     HERO
══════════════════════════════════════════ -->
<section class="hero" id="hero" aria-label="Hero">

  <!-- Left — content -->
  <div class="hero-left">
    <p class="hero-eyebrow reveal">Educational Support &amp; Youth Development</p>
    <h1 class="hero-headline reveal d-1">
      Nurturing<br>
      <em>growth.</em><br>
      Supporting<br>
      minds.
    </h1>
    <p class="hero-sub reveal d-2">
      Where We Bloom integrates social work principles into educational support,
      strengthening learner wellbeing and learning readiness for young people
      across our communities.
    </p>
    <div class="hero-actions reveal d-3">
      <a href="#services" class="btn-solid">Our Services</a>
      <a href="#vision" class="btn-ghost">
        Learn more
        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M2.5 7h9M7 2.5 11.5 7 7 11.5"/>
        </svg>
      </a>
    </div>
  </div>

  <!-- Right — bloom visual -->
  <div class="hero-right" aria-hidden="true">
    <div class="bloom-wrap">
      <!-- SVG Bloom — 8 organic petals + rings -->
      <svg class="bloom-svg" viewBox="0 0 400 400" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <!-- outer rings -->
        <circle cx="200" cy="200" r="190" fill="none" stroke="oklch(49% 0.135 148)" stroke-width="0.8" opacity="0.25"/>
        <circle cx="200" cy="200" r="165" fill="none" stroke="oklch(49% 0.135 148)" stroke-width="0.6" opacity="0.35"/>
        <circle cx="200" cy="200" r="138" fill="none" stroke="oklch(42% 0.110 148)" stroke-width="0.5" opacity="0.45"/>
        <!-- petals — 8 at 45° increments -->
        <ellipse cx="200" cy="120" rx="28" ry="68" fill="oklch(49% 0.135 148)" opacity="0.18" transform="rotate(0   200 200)"/>
        <ellipse cx="200" cy="120" rx="28" ry="68" fill="oklch(49% 0.135 148)" opacity="0.18" transform="rotate(45  200 200)"/>
        <ellipse cx="200" cy="120" rx="28" ry="68" fill="oklch(49% 0.135 148)" opacity="0.18" transform="rotate(90  200 200)"/>
        <ellipse cx="200" cy="120" rx="28" ry="68" fill="oklch(49% 0.135 148)" opacity="0.18" transform="rotate(135 200 200)"/>
        <ellipse cx="200" cy="120" rx="28" ry="68" fill="oklch(49% 0.135 148)" opacity="0.18" transform="rotate(180 200 200)"/>
        <ellipse cx="200" cy="120" rx="28" ry="68" fill="oklch(49% 0.135 148)" opacity="0.18" transform="rotate(225 200 200)"/>
        <ellipse cx="200" cy="120" rx="28" ry="68" fill="oklch(49% 0.135 148)" opacity="0.18" transform="rotate(270 200 200)"/>
        <ellipse cx="200" cy="120" rx="28" ry="68" fill="oklch(49% 0.135 148)" opacity="0.18" transform="rotate(315 200 200)"/>
        <!-- inner ring -->
        <circle cx="200" cy="200" r="56" fill="none" stroke="oklch(42% 0.110 148)" stroke-width="1" opacity="0.6"/>
        <!-- inner petals — slightly different size -->
        <ellipse cx="200" cy="158" rx="16" ry="38" fill="oklch(42% 0.110 148)" opacity="0.28" transform="rotate(0   200 200)"/>
        <ellipse cx="200" cy="158" rx="16" ry="38" fill="oklch(42% 0.110 148)" opacity="0.28" transform="rotate(60  200 200)"/>
        <ellipse cx="200" cy="158" rx="16" ry="38" fill="oklch(42% 0.110 148)" opacity="0.28" transform="rotate(120 200 200)"/>
        <ellipse cx="200" cy="158" rx="16" ry="38" fill="oklch(42% 0.110 148)" opacity="0.28" transform="rotate(180 200 200)"/>
        <ellipse cx="200" cy="158" rx="16" ry="38" fill="oklch(42% 0.110 148)" opacity="0.28" transform="rotate(240 200 200)"/>
        <ellipse cx="200" cy="158" rx="16" ry="38" fill="oklch(42% 0.110 148)" opacity="0.28" transform="rotate(300 200 200)"/>
      </svg>
      <div class="bloom-center-dot"></div>
    </div>

    <span class="hero-ghost-word" aria-hidden="true">Bloom</span>

    <div class="hero-quote">
      <p>"A safe and empowering space where young people can grow
      academically, build confidence, and work toward a brighter future."</p>
    </div>
  </div>

  <div class="scroll-cue" aria-hidden="true">
    <div class="scroll-line"></div>
    <span>Scroll</span>
  </div>
</section>


<!-- ═══════════════════════════════════════
     MARQUEE
══════════════════════════════════════════ -->
<div class="marquee-band" aria-hidden="true">
  <div class="marquee-track">
    <span class="marquee-item">Academic Support</span>
    <span class="marquee-item">Career Guidance</span>
    <span class="marquee-item">Life Skills</span>
    <span class="marquee-item">Mentorship</span>
    <span class="marquee-item">Study Skills</span>
    <span class="marquee-item">Goal Setting</span>
    <span class="marquee-item">Community Outreach</span>
    <span class="marquee-item">Wellbeing</span>
    <span class="marquee-item">Learner Readiness</span>
    <!-- duplicate for seamless loop -->
    <span class="marquee-item">Academic Support</span>
    <span class="marquee-item">Career Guidance</span>
    <span class="marquee-item">Life Skills</span>
    <span class="marquee-item">Mentorship</span>
    <span class="marquee-item">Study Skills</span>
    <span class="marquee-item">Goal Setting</span>
    <span class="marquee-item">Community Outreach</span>
    <span class="marquee-item">Wellbeing</span>
    <span class="marquee-item">Learner Readiness</span>
  </div>
</div>


<!-- ═══════════════════════════════════════
     VISION
══════════════════════════════════════════ -->
<section class="section" id="vision" aria-labelledby="vision-heading">
  <div class="container">
    <p class="vision-ghost reveal" aria-hidden="true">01</p>
    <div class="vision-grid">

      <div class="vision-sticky">
        <p class="eyebrow reveal">Vision</p>
        <h2 class="display-lg reveal d-1" id="vision-heading">
          A brighter future,<br>built together.
        </h2>
      </div>

      <div>
        <blockquote class="pullquote reveal">
          A safe and empowering space where young people can grow
          academically, build confidence, discover opportunities, and
          work toward a brighter future.
        </blockquote>
        <p class="body-lg reveal d-1">
          We believe that every learner, regardless of circumstance, carries
          the capacity to thrive. Our work is to nurture that potential
          through guidance, support, and an unwavering belief in who each
          young person can become.
        </p>
      </div>

    </div>
  </div>
</section>


<!-- ═══════════════════════════════════════
     MISSION
══════════════════════════════════════════ -->
<section class="mission-section section" aria-labelledby="mission-heading">
  <div class="container">
    <div class="mission-inner">

      <div class="mission-circle-wrap reveal-left">
        <div class="mission-circle">
          <p class="mission-circle-text">Strengthening futures, one learner at a time.</p>
        </div>
        <div class="orbit-dot" aria-hidden="true"></div>
      </div>

      <div class="mission-content">
        <p class="eyebrow reveal">Mission</p>
        <h2 class="display-md reveal d-1" id="mission-heading">
          Social work principles, at the heart of learning.
        </h2>
        <p class="body-lg reveal d-2">
          Where We Bloom integrates basic social work principles into
          educational support to strengthen learner wellbeing and learning
          readiness. We recognize that a child's capacity to learn is
          inseparable from their emotional, social, and environmental
          circumstances — and we show up for all of it.
        </p>
      </div>

    </div>
  </div>
</section>


<!-- ═══════════════════════════════════════
     VALUES
══════════════════════════════════════════ -->
<section class="section" id="values" aria-labelledby="values-heading">
  <div class="container">

    <div class="values-header">
      <div>
        <p class="eyebrow reveal">Our Values</p>
        <h2 class="display-lg reveal d-1" id="values-heading">
          What guides everything we do.
        </h2>
      </div>
      <p class="body-lg reveal d-2">
        Five principles shape every interaction, every session, and every
        decision we make in service of the communities and learners we support.
      </p>
    </div>

    <ul class="values-list" aria-label="Core values">

      <li class="value-row reveal">
        <span class="value-num" aria-hidden="true">01</span>
        <div class="value-body">
          <h3 class="value-name">Compassion</h3>
          <p class="value-desc">We approach all individuals and communities with empathy, care, and understanding — meeting each person where they are, without judgment.</p>
        </div>
      </li>

      <li class="value-row reveal d-1">
        <span class="value-num" aria-hidden="true">02</span>
        <div class="value-body">
          <h3 class="value-name">Respect &amp; Dignity</h3>
          <p class="value-desc">We uphold the inherent worth, dignity, and rights of every individual — because every learner deserves to be seen, heard, and valued.</p>
        </div>
      </li>

      <li class="value-row reveal d-2">
        <span class="value-num" aria-hidden="true">03</span>
        <div class="value-body">
          <h3 class="value-name">Empowerment</h3>
          <p class="value-desc">We promote resilience, self-development, informed decision-making, and personal growth within individuals, families, and communities.</p>
        </div>
      </li>

      <li class="value-row reveal d-3">
        <span class="value-num" aria-hidden="true">04</span>
        <div class="value-body">
          <h3 class="value-name">Integrity</h3>
          <p class="value-desc">We are committed to ethical conduct, accountability, honesty, and transparency in all aspects of our work — always.</p>
        </div>
      </li>

      <li class="value-row reveal d-4">
        <span class="value-num" aria-hidden="true">05</span>
        <div class="value-body">
          <h3 class="value-name">Collaboration</h3>
          <p class="value-desc">We believe in working collaboratively with communities, schools, healthcare professionals, and stakeholders to strengthen support systems.</p>
        </div>
      </li>

    </ul>
  </div>
</section>


<!-- ═══════════════════════════════════════
     SERVICES
══════════════════════════════════════════ -->
<section id="services" aria-labelledby="services-heading">
  <div class="container">
    <div class="services-intro section" style="padding-bottom: 0;">
      <p class="eyebrow reveal">What We Offer</p>
      <h2 class="display-lg reveal d-1" id="services-heading">
        Three ways we show up.
      </h2>
    </div>
  </div>

  <!-- Strip 1 — light -->
  <article class="service-strip reveal" aria-label="Service one">
    <div class="svc-num" aria-hidden="true">01</div>
    <div class="svc-body">
      <p class="svc-tag">Individual</p>
      <h3 class="svc-name">One-on-One Educational Support</h3>
      <p class="svc-desc">
        Personalized guidance sessions tailored to each learner's unique
        circumstances, barriers, and aspirations. We work with the whole
        person, not only the student.
      </p>
      <ul class="svc-list" aria-label="Service details">
        <li>Study skills and time management</li>
        <li>Goal-setting linked to personal circumstances</li>
        <li>Motivation, encouragement and problem-solving</li>
        <li>Exam preparation and barrier navigation</li>
      </ul>
    </div>
  </article>

  <!-- Strip 2 — dark -->
  <article class="service-strip reveal" aria-label="Service two">
    <div class="svc-num" aria-hidden="true">02</div>
    <div class="svc-body">
      <p class="svc-tag">Collective</p>
      <h3 class="svc-name">Group Workshops</h3>
      <p class="svc-desc">
        Safe, facilitated group spaces where learners build confidence,
        develop coping strategies, and explore who they are and
        where they want to go.
      </p>
      <ul class="svc-list" aria-label="Service details">
        <li>Identifying stress factors affecting school performance</li>
        <li>Building coping strategies and self-confidence</li>
        <li>Problem-solving and life skills development</li>
        <li>Career opportunity exploration</li>
      </ul>
    </div>
  </article>

  <!-- Strip 3 — light -->
  <article class="service-strip reveal" aria-label="Service three">
    <div class="svc-num" aria-hidden="true">03</div>
    <div class="svc-body">
      <p class="svc-tag">Future-Ready</p>
      <h3 class="svc-name">Educational Support Activities</h3>
      <p class="svc-desc">
        Practical preparation for life after school — helping learners
        navigate applications, understand their options, and chart
        a course toward their potential.
      </p>
      <ul class="svc-list" aria-label="Service details">
        <li>Career research and planning workshops</li>
        <li>University application guidance</li>
        <li>Tertiary educational awareness</li>
        <li>One-on-one career path alignment sessions</li>
      </ul>
    </div>
  </article>

</section>


<!-- ═══════════════════════════════════════
     WHO WE SERVE
══════════════════════════════════════════ -->
<section class="section" id="community" aria-labelledby="serve-heading">
  <div class="container">

    <div class="serve-header">
      <p class="eyebrow reveal">Who We Serve</p>
      <h2 class="display-lg reveal d-1" id="serve-heading" style="max-width: 16ch;">
        The learners and communities at our core.
      </h2>
    </div>

    <div class="serve-grid">

      <div>
        <div class="serve-block reveal">
          <h3>Primary Focus</h3>
          <div class="tag-group">
            <span class="tag">Grade 10&ndash;12 Learners</span>
            <span class="tag">Senior Students</span>
            <span class="tag">Matric Candidates</span>
          </div>
        </div>

        <div class="serve-block reveal d-1">
          <h3>Secondary Focus</h3>
          <div class="tag-group">
            <span class="tag warm">Grade 8&ndash;9 Learners</span>
            <span class="tag warm">Parents &amp; Caregivers</span>
            <span class="tag warm">Youth Groups</span>
          </div>
        </div>
      </div>

      <div class="reveal d-2">
        <h3 style="font-family: var(--font-display); font-size: clamp(20px, 2.2vw, 29px); font-weight: 400; color: var(--text); padding-bottom: 16px; margin-bottom: 0; border-bottom: 1px solid var(--border);">
          We collaborate with
        </h3>
        <ul class="collab-list" aria-label="Collaboration partners">
          <li>Schools and educators</li>
          <li>Community organisations</li>
          <li>NGOs and social services</li>
          <li>Youth development programmes</li>
          <li>Local businesses and sponsors</li>
          <li>Healthcare professionals</li>
        </ul>
      </div>

    </div>
  </div>
</section>


<!-- ═══════════════════════════════════════
     SAFEGUARDING
══════════════════════════════════ -->
<section class="safe-section section" aria-labelledby="safe-heading">
  <div class="container">
    <div class="safe-inner">

      <div class="safe-left">
        <p class="eyebrow reveal">Safeguarding</p>
        <h2 class="display-md reveal d-1" id="safe-heading">
          Safety is never an afterthought.
        </h2>
        <p class="reveal d-2">
          The initiative prioritises the safety and wellbeing of all learners.
          We operate within clear ethical boundaries and a psychosocial
          framework that goes beyond academics to recognise the whole person
          in their full context.
        </p>
      </div>

      <ul class="safe-list" aria-label="Safeguarding principles">
        <li class="safe-item reveal">
          <h4 class="safe-item-title">Confidentiality</h4>
          <p>Maintained within professional limits, so learners can speak freely and feel safe.</p>
        </li>
        <li class="safe-item reveal d-1">
          <h4 class="safe-item-title">Mandatory Reporting</h4>
          <p>Abuse or risk is always reported. We never look away from harm.</p>
        </li>
        <li class="safe-item reveal d-2">
          <h4 class="safe-item-title">Informed Consent</h4>
          <p>Learner assent and informed consent are obtained before any engagement begins.</p>
        </li>
        <li class="safe-item reveal d-3">
          <h4 class="safe-item-title">Professional Boundaries</h4>
          <p>Clear, consistent boundaries protect both learners and practitioners.</p>
        </li>
        <li class="safe-item reveal d-4">
          <h4 class="safe-item-title">Child Protection Compliance</h4>
          <p>Full compliance with child protection legislation and established best practice.</p>
        </li>
      </ul>

    </div>
  </div>
</section>


<!-- ═══════════════════════════════════════
     PSYCHOSOCIAL APPROACH
══════════════════════════════════ -->
<section class="psych-section section" aria-labelledby="psych-heading">
  <div class="container">
    <div class="psych-inner">

      <div class="psych-icon reveal-left" aria-hidden="true">
        <div class="psych-ring"></div>
      </div>

      <div class="psych-body">
        <p class="eyebrow reveal">Our Approach</p>
        <h2 class="display-md reveal d-1" id="psych-heading">
          Beyond academics, into the whole person.
        </h2>
        <p class="reveal d-2">
          Where We Bloom incorporates a social work-informed psychosocial
          approach to understand and support learners in full. This includes
          recognising environmental, emotional, and social factors that may
          affect learning. We do not provide clinical therapy, but offer
          supportive guidance, early identification of barriers, and referral
          to appropriate services when necessary.
        </p>
      </div>

    </div>
  </div>
</section>


<!-- ═══════════════════════════════════════
     CTA
══════════════════════════════════════════ -->
<section class="cta-section section" id="connect" aria-labelledby="cta-heading">
  <div class="container">
    <div class="cta-inner">
      <p class="eyebrow reveal">Get Involved</p>
      <h2 class="display-lg reveal d-1" id="cta-heading">
        Ready to help a learner bloom?
      </h2>
      <p class="body-lg reveal d-2">
        Whether you are a learner seeking support, a school looking to
        collaborate, or an organisation wanting to invest in the next
        generation, we would love to hear from you.
      </p>
      <div class="cta-actions reveal d-3">
        <a href="mailto:info@wherewebloom.org" class="btn-solid">Reach Out</a>
        <a href="#services" class="btn-ghost">
          Explore Our Work
          <svg width="14" height="14" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M2.5 7h9M7 2.5 11.5 7 7 11.5"/>
          </svg>
        </a>
      </div>
    </div>
  </div>
</section>


<!-- ═══════════════════════════════════════
     FOOTER
══════════════════════════════════════════ -->
<footer class="footer">
  <div class="container">
    <div class="footer-inner">
      <div>
        <p class="footer-brand">Where We <em>Bloom</em></p>
        <p class="footer-tagline">Nurturing growth. Supporting minds. Strengthening futures.</p>
      </div>
      <div class="footer-right">
        <p>&copy; 2025 Where We Bloom</p>
        <p style="margin-top: 4px;">All rights reserved.</p>
      </div>
    </div>
  </div>
</footer>


<!-- ═══════════════════════════════════════
     SCRIPTS
══════════════════════════════════════════ -->
<script>
  /* ── Navbar scroll state ── */
  const nav = document.getElementById('nav');
  const onNavScroll = () => {
    nav.classList.toggle('scrolled', window.scrollY > 48);
  };
  window.addEventListener('scroll', onNavScroll, { passive: true });

  /* ── Scroll reveal via IntersectionObserver ── */
  const revealEls = document.querySelectorAll('.reveal, .reveal-left');
  const revealObs = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      entry.target.classList.add('is-visible');
      revealObs.unobserve(entry.target);
    });
  }, {
    threshold: 0.12,
    rootMargin: '0px 0px -56px 0px'
  });
  revealEls.forEach(el => revealObs.observe(el));

  /* ── Soft parallax on bloom art ── */
  const bloomWrap = document.querySelector('.bloom-wrap');
  if (bloomWrap) {
    let ticking = false;
    window.addEventListener('scroll', () => {
      if (ticking) return;
      ticking = true;
      requestAnimationFrame(() => {
        const y = window.scrollY;
        if (y < window.innerHeight) {
          bloomWrap.style.transform = `translateY(${y * 0.10}px)`;
        }
        ticking = false;
      });
    }, { passive: true });
  }

  /* ── Smooth active state on all pressable elements ── */
  document.querySelectorAll('.btn-solid, .btn-ghost, .nav-btn').forEach(btn => {
    btn.addEventListener('pointerdown', () => {
      btn.style.transform = 'scale(0.97)';
    });
    btn.addEventListener('pointerup',   () => { btn.style.transform = ''; });
    btn.addEventListener('pointerout',  () => { btn.style.transform = ''; });
  });
</script>

</body>
</html>
