<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AcomTV - International OTT Streaming Platform</title>
  <meta name="description" content="AcomTV delivers premium OTT streaming services with movies, series, live channels and TV shows for US and international audiences.">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root {
      --ink: #111827;
      --muted: #667085;
      --brand: #e50914;
      --brand-dark: #ad0710;
      --gold: #f7b733;
      --teal: #12b886;
      --panel: #ffffff;
      --soft: #f7f8fb;
      --line: rgba(17, 24, 39, .1);
      --shadow: 0 18px 45px rgba(17, 24, 39, .12);
    }

    * {
      box-sizing: border-box;
    }

    body {
      font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
      color: var(--ink);
      background: #fff;
      overflow-x: hidden;
    }

    html {
      scroll-behavior: smooth;
    }

    .navbar {
      background: rgba(255, 255, 255, .88);
      backdrop-filter: blur(18px);
      border-bottom: 1px solid var(--line);
      transition: box-shadow .25s ease, padding .25s ease;
    }

    .navbar.scrolled {
      box-shadow: 0 10px 30px rgba(17, 24, 39, .08);
      padding-top: .35rem;
      padding-bottom: .35rem;
    }

    .navbar-brand {
      font-weight: 900;
      color: var(--ink);
      letter-spacing: 0;
    }

    .brand-mark {
      width: 38px;
      height: 38px;
      display: inline-grid;
      place-items: center;
      color: #fff;
      background: linear-gradient(135deg, var(--brand), var(--gold));
      border-radius: 8px;
      margin-right: .55rem;
      box-shadow: 0 12px 25px rgba(229, 9, 20, .25);
    }

    .nav-link {
      color: #344054;
      font-weight: 700;
    }

    .nav-link:hover,
    .nav-link.active {
      color: var(--brand);
    }

    .btn-brand {
      position: relative;
      overflow: hidden;
      background: var(--brand);
      border-color: var(--brand);
      color: #fff;
      font-weight: 800;
      border-radius: 8px;
      box-shadow: 0 12px 25px rgba(229, 9, 20, .18);
    }

    .btn-brand::after {
      content: "";
      position: absolute;
      top: -60%;
      left: -40%;
      width: 34%;
      height: 220%;
      background: rgba(255, 255, 255, .38);
      transform: rotate(25deg);
      transition: left .55s ease;
    }

    .btn-brand:hover::after {
      left: 120%;
    }

    .btn-brand:hover {
      background: var(--brand-dark);
      border-color: var(--brand-dark);
      color: #fff;
      transform: translateY(-1px);
    }

    .btn-outline-dark {
      border-radius: 8px;
      font-weight: 800;
    }

    .hero-slider {
      margin-top: 72px;
      background: #0b0f1a;
    }

    .carousel-item {
      height: 680px;
      min-height: 680px;
      position: relative;
      color: #fff;
      background-position: center;
      background-size: 105%;
      overflow: hidden;
    }

    .carousel-item.active {
      animation: cinematicZoom 8s ease both;
    }

    .carousel-item::before {
      content: "";
      position: absolute;
      inset: 0;
      background:
        linear-gradient(90deg, rgba(5, 8, 15, .92), rgba(5, 8, 15, .55), rgba(5, 8, 15, .2)),
        linear-gradient(0deg, rgba(5, 8, 15, .4), transparent 48%);
    }

    .carousel-item::after {
      content: "";
      position: absolute;
      inset: 0;
      pointer-events: none;
      background-image:
        linear-gradient(rgba(255, 255, 255, .05) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255, 255, 255, .05) 1px, transparent 1px);
      background-size: 76px 76px;
      mask-image: linear-gradient(90deg, #000, transparent 72%);
      opacity: .38;
    }

    .slide-one {
      background-image: url("https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=1800&q=85");
    }

    .slide-two {
      background-image: url("https://images.unsplash.com/photo-1522869635100-9f4c5e86aa37?auto=format&fit=crop&w=1800&q=85");
    }

    .slide-three {
      background-image: url("https://images.unsplash.com/photo-1593784991095-a205069470b6?auto=format&fit=crop&w=1800&q=85");
    }

    .hero-content {
      position: relative;
      z-index: 2;
      height: 680px;
      min-height: 680px;
      display: flex;
      align-items: center;
      padding-block: 5rem;
    }

    .hero-copy-block {
      animation: heroTextIn .85s ease both;
    }

    .eyebrow {
      display: inline-flex;
      align-items: center;
      gap: .45rem;
      padding: .45rem .7rem;
      border-radius: 999px;
      background: rgba(255, 255, 255, .14);
      border: 1px solid rgba(255, 255, 255, .24);
      color: #fff;
      font-size: .9rem;
      font-weight: 800;
    }

    .hero-title {
      max-width: 780px;
      margin-top: 1.25rem;
      font-size: clamp(2.55rem, 6vw, 5.8rem);
      line-height: .95;
      font-weight: 950;
      letter-spacing: 0;
    }

    .hero-copy {
      max-width: 650px;
      margin-top: 1.35rem;
      color: rgba(255, 255, 255, .82);
      font-size: 1.12rem;
      line-height: 1.8;
    }

    .hero-stats {
      display: flex;
      flex-wrap: wrap;
      gap: .9rem;
      margin-top: 2rem;
    }

    .stat-pill {
      min-width: 142px;
      padding: 1rem;
      border-radius: 8px;
      background: rgba(255, 255, 255, .11);
      border: 1px solid rgba(255, 255, 255, .18);
      backdrop-filter: blur(14px);
      animation: floatSoft 5s ease-in-out infinite;
    }

    .stat-pill:nth-child(2) {
      animation-delay: .35s;
    }

    .stat-pill:nth-child(3) {
      animation-delay: .7s;
    }

    .stat-pill strong {
      display: block;
      font-size: 1.55rem;
      line-height: 1;
    }

    .stat-pill span {
      color: rgba(255, 255, 255, .78);
      font-size: .9rem;
      font-weight: 700;
    }

    .trust-band {
      background: #fff;
      border-bottom: 1px solid var(--line);
      box-shadow: 0 14px 34px rgba(17, 24, 39, .05);
    }

    .trust-item {
      display: flex;
      align-items: center;
      gap: .75rem;
      padding: 1.1rem 0;
      color: #344054;
      font-weight: 800;
    }

    .trust-item i {
      width: 38px;
      height: 38px;
      display: grid;
      place-items: center;
      flex: 0 0 auto;
      border-radius: 8px;
      color: var(--brand);
      background: rgba(229, 9, 20, .08);
      transition: transform .25s ease, background .25s ease;
    }

    .trust-item:hover i {
      background: rgba(229, 9, 20, .14);
      transform: translateY(-3px) rotate(-6deg);
    }

    .content-marquee {
      overflow: hidden;
      background: #0b0f1a;
      color: #fff;
      border-bottom: 1px solid rgba(255, 255, 255, .08);
    }

    .marquee-track {
      display: flex;
      width: max-content;
      animation: marqueeMove 28s linear infinite;
    }

    .marquee-group {
      display: flex;
      align-items: center;
      gap: 1.4rem;
      padding: .85rem 0;
      white-space: nowrap;
    }

    .marquee-group span {
      display: inline-flex;
      align-items: center;
      gap: .55rem;
      color: rgba(255, 255, 255, .78);
      font-weight: 850;
      padding-right: 1.4rem;
    }

    .marquee-group i {
      color: var(--gold);
    }

    .hero-visual {
      position: absolute;
      right: max(5vw, 52px);
      top: 50%;
      z-index: 2;
      width: min(360px, 28vw);
      transform: translateY(-50%);
      display: grid;
      gap: 1rem;
      pointer-events: none;
    }

    .stream-widget {
      border: 1px solid rgba(255, 255, 255, .18);
      border-radius: 8px;
      background: rgba(255, 255, 255, .12);
      backdrop-filter: blur(18px);
      box-shadow: 0 24px 60px rgba(0, 0, 0, .32);
      padding: 1rem;
      animation: floatSoft 6s ease-in-out infinite;
    }

    .stream-widget:nth-child(2) {
      width: 78%;
      justify-self: end;
      animation-delay: .65s;
    }

    .stream-thumb {
      height: 132px;
      border-radius: 8px;
      background:
        linear-gradient(135deg, rgba(229, 9, 20, .65), rgba(247, 183, 51, .6)),
        url("https://images.unsplash.com/photo-1616530940355-351fabd9524b?auto=format&fit=crop&w=700&q=80") center/cover;
      position: relative;
      overflow: hidden;
    }

    .stream-thumb::after {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(110deg, transparent 20%, rgba(255, 255, 255, .35), transparent 70%);
      transform: translateX(-100%);
      animation: shimmer 3.4s ease-in-out infinite;
    }

    .stream-row {
      height: 9px;
      border-radius: 999px;
      margin-top: .8rem;
      background: rgba(255, 255, 255, .22);
      overflow: hidden;
    }

    .stream-row span {
      display: block;
      width: 64%;
      height: 100%;
      border-radius: inherit;
      background: linear-gradient(90deg, var(--brand), var(--gold));
      animation: progressFlow 3.2s ease-in-out infinite alternate;
    }

    .stream-meta {
      display: flex;
      justify-content: space-between;
      gap: 1rem;
      margin-top: .9rem;
      color: rgba(255, 255, 255, .8);
      font-weight: 800;
      font-size: .86rem;
    }

    .section-pad {
      padding: 92px 0;
    }

    .section-label {
      color: var(--brand);
      text-transform: uppercase;
      letter-spacing: .08em;
      font-size: .8rem;
      font-weight: 900;
    }

    .section-title {
      font-weight: 950;
      font-size: clamp(2rem, 4vw, 3.25rem);
      letter-spacing: 0;
      margin-bottom: 1rem;
    }

    .section-copy {
      color: var(--muted);
      line-height: 1.75;
      font-size: 1.05rem;
    }

    .service-card,
    .package-card,
    .contact-box {
      position: relative;
      overflow: hidden;
      background: var(--panel);
      border: 1px solid var(--line);
      border-radius: 8px;
      box-shadow: 0 10px 24px rgba(17, 24, 39, .06);
      height: 100%;
      transition: transform .28s ease, box-shadow .28s ease, border-color .28s ease;
    }

    .service-card::before,
    .package-card::before,
    .contact-box::before {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(135deg, rgba(229, 9, 20, .08), transparent 40%, rgba(18, 184, 134, .08));
      opacity: 0;
      transition: opacity .28s ease;
      pointer-events: none;
    }

    .service-card:hover,
    .package-card:hover {
      transform: translateY(-8px);
      border-color: rgba(229, 9, 20, .28);
      box-shadow: var(--shadow);
    }

    .service-card:hover::before,
    .package-card:hover::before,
    .contact-box:hover::before {
      opacity: 1;
    }

    .service-icon {
      width: 54px;
      height: 54px;
      border-radius: 8px;
      display: grid;
      place-items: center;
      color: #fff;
      font-size: 1.45rem;
      background: linear-gradient(135deg, var(--brand), var(--gold));
      margin-bottom: 1.1rem;
      transition: transform .28s ease;
    }

    .service-card:hover .service-icon {
      transform: scale(1.08) rotate(-5deg);
    }

    .service-card h3,
    .package-card h3 {
      font-size: 1.2rem;
      font-weight: 900;
    }

    .service-card p,
    .package-card p {
      color: var(--muted);
      line-height: 1.7;
    }

    .content-strip {
      background:
        radial-gradient(circle at 12% 15%, rgba(229, 9, 20, .08), transparent 24%),
        radial-gradient(circle at 90% 40%, rgba(18, 184, 134, .1), transparent 22%),
        var(--soft);
      border-block: 1px solid var(--line);
    }

    .poster-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 14px;
    }

    .poster {
      min-height: 220px;
      border-radius: 8px;
      background-size: cover;
      background-position: center;
      position: relative;
      overflow: hidden;
      box-shadow: 0 18px 30px rgba(17, 24, 39, .12);
      transition: transform .32s ease, box-shadow .32s ease;
    }

    .poster:hover {
      transform: translateY(-8px) scale(1.025);
      box-shadow: 0 28px 52px rgba(17, 24, 39, .2);
    }

    .poster::after {
      content: attr(data-title);
      position: absolute;
      inset-inline: 0;
      bottom: 0;
      padding: 2rem .9rem .9rem;
      color: #fff;
      font-weight: 900;
      background: linear-gradient(transparent, rgba(0, 0, 0, .75));
    }

    .poster::before {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(110deg, transparent 15%, rgba(255, 255, 255, .22), transparent 62%);
      transform: translateX(-120%);
      transition: transform .55s ease;
    }

    .poster:hover::before {
      transform: translateX(120%);
    }

    .price {
      display: flex;
      align-items: end;
      gap: .25rem;
      margin: 1.25rem 0;
    }

    .price strong {
      font-size: 2.8rem;
      line-height: 1;
      font-weight: 950;
    }

    .price span {
      color: var(--muted);
      font-weight: 800;
      padding-bottom: .25rem;
    }

    .package-card.featured {
      border-color: rgba(229, 9, 20, .42);
      box-shadow: var(--shadow);
      transform: translateY(-12px);
    }

    .popular-badge {
      display: inline-flex;
      align-items: center;
      gap: .35rem;
      color: #111827;
      background: #fff3cd;
      border: 1px solid #ffe69c;
      border-radius: 999px;
      padding: .35rem .7rem;
      font-size: .78rem;
      font-weight: 900;
      margin-bottom: 1rem;
    }

    .feature-list {
      display: grid;
      gap: .8rem;
      padding: 0;
      margin: 0 0 1.5rem;
      list-style: none;
    }

    .feature-list li {
      display: flex;
      gap: .6rem;
      align-items: flex-start;
      color: #344054;
      font-weight: 650;
    }

    .feature-list i {
      color: var(--teal);
      margin-top: .12rem;
    }

    .plan-modal .modal-content {
      border: 0;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 28px 80px rgba(17, 24, 39, .28);
    }

    .plan-modal .modal-header {
      color: #fff;
      background:
        linear-gradient(135deg, rgba(229, 9, 20, .94), rgba(17, 24, 39, .92)),
        url("https://images.unsplash.com/photo-1616469829581-73993eb86b02?auto=format&fit=crop&w=1200&q=80") center/cover;
      border: 0;
      padding: 1.5rem;
    }

    .plan-modal .btn-close {
      filter: invert(1);
      opacity: .9;
    }

    .modal-plan-price {
      display: inline-flex;
      align-items: end;
      gap: .25rem;
      margin-top: .75rem;
      padding: .55rem .8rem;
      border-radius: 8px;
      background: rgba(255, 255, 255, .13);
      border: 1px solid rgba(255, 255, 255, .2);
      font-weight: 900;
    }

    .modal-plan-price strong {
      font-size: 2rem;
      line-height: 1;
    }

    .modal-feature-list {
      display: grid;
      gap: .7rem;
      padding: 0;
      margin: 0;
      list-style: none;
    }

    .modal-feature-list li {
      display: flex;
      gap: .65rem;
      align-items: flex-start;
      color: #344054;
      font-weight: 700;
    }

    .modal-feature-list i {
      color: var(--teal);
      margin-top: .1rem;
    }

    .payment-summary {
      border: 1px solid var(--line);
      border-radius: 8px;
      padding: 1rem;
      background: var(--soft);
    }

    .payment-total {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 1rem;
      margin-top: .9rem;
      font-weight: 900;
      color: var(--ink);
    }

    .payment-total strong {
      color: var(--brand);
      font-size: 1.65rem;
    }

    .paypal-btn {
      background: #ffc439;
      border-color: #ffc439;
      color: #111827;
      font-weight: 950;
      border-radius: 8px;
      box-shadow: 0 14px 28px rgba(255, 196, 57, .28);
    }

    .paypal-btn:hover {
      background: #f4b72f;
      border-color: #f4b72f;
      color: #111827;
      transform: translateY(-1px);
    }

    .form-control,
    .form-select {
      border-radius: 8px;
      padding: .85rem .95rem;
      border-color: #d0d5dd;
    }

    .form-control:focus,
    .form-select:focus {
      border-color: var(--brand);
      box-shadow: 0 0 0 .2rem rgba(229, 9, 20, .12);
    }

    .contact-panel {
      background:
        linear-gradient(rgba(10, 14, 24, .84), rgba(10, 14, 24, .84)),
        url("https://images.unsplash.com/photo-1601944179066-29786cb9d32a?auto=format&fit=crop&w=1500&q=85") center/cover;
      color: #fff;
      border-radius: 8px;
      min-height: 100%;
      padding: 2rem;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .contact-panel p {
      color: rgba(255, 255, 255, .78);
      line-height: 1.7;
    }

    .contact-line {
      display: flex;
      gap: .8rem;
      align-items: center;
      margin-top: 1rem;
      font-weight: 800;
    }

    .custom-alert {
      position: fixed;
      top: 92px;
      right: 20px;
      width: min(360px, calc(100vw - 40px));
      z-index: 2000;
      transform: translateX(125%);
      transition: transform .35s ease;
    }

    .custom-alert.show {
      transform: translateX(0);
    }

    .alert-card {
      border-radius: 8px;
      background: #111827;
      color: #fff;
      box-shadow: 0 20px 55px rgba(17, 24, 39, .28);
      padding: 1rem;
      display: flex;
      gap: .8rem;
      align-items: flex-start;
      border-left: 5px solid var(--teal);
    }

    .alert-card i {
      color: var(--teal);
      font-size: 1.35rem;
    }

    .site-footer {
      background: #0b0f1a;
      color: #fff;
      padding: 64px 0 24px;
    }

    .site-footer p,
    .site-footer a {
      color: rgba(255, 255, 255, .7);
      text-decoration: none;
    }

    .site-footer a:hover {
      color: #fff;
    }

    .footer-title {
      font-weight: 900;
      margin-bottom: 1rem;
    }

    .social {
      width: 38px;
      height: 38px;
      display: inline-grid;
      place-items: center;
      border-radius: 8px;
      background: rgba(255, 255, 255, .08);
      margin-right: .35rem;
      transition: background .2s ease, transform .2s ease;
    }

    .social:hover {
      background: var(--brand);
      transform: translateY(-2px);
    }

    .reveal {
      opacity: 0;
      transform: translateY(32px) scale(.985);
      transition: opacity .7s ease, transform .7s ease;
      transition-delay: var(--delay, 0ms);
    }

    .reveal.visible {
      opacity: 1;
      transform: translateY(0) scale(1);
    }

    @keyframes cinematicZoom {
      from {
        background-size: 108%;
      }
      to {
        background-size: 116%;
      }
    }

    @keyframes heroTextIn {
      from {
        opacity: 0;
        transform: translateY(24px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes floatSoft {
      0%, 100% {
        transform: translateY(0);
      }
      50% {
        transform: translateY(-10px);
      }
    }

    @keyframes shimmer {
      0%, 45% {
        transform: translateX(-110%);
      }
      100% {
        transform: translateX(110%);
      }
    }

    @keyframes progressFlow {
      from {
        width: 42%;
      }
      to {
        width: 86%;
      }
    }

    @keyframes marqueeMove {
      from {
        transform: translateX(0);
      }
      to {
        transform: translateX(-50%);
      }
    }

    @media (max-width: 991px) {
      .hero-slider,
      .carousel-item,
      .hero-content {
        height: 620px;
        min-height: 620px;
      }

      .poster-grid {
        grid-template-columns: repeat(2, 1fr);
      }

      .package-card.featured {
        transform: none;
      }

      .hero-visual {
        display: none;
      }

      .carousel-item,
      .carousel-item.active {
        animation: none;
        background-size: cover;
      }
    }

    @media (max-width: 575px) {
      .hero-slider {
        margin-top: 66px;
      }

      .carousel-item,
      .hero-content {
        height: 690px;
        min-height: 690px;
      }

      .hero-copy {
        font-size: 1rem;
      }

      .hero-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }

      .stat-pill {
        min-width: 0;
      }

      .poster {
        min-height: 170px;
      }

      .section-pad {
        padding: 68px 0;
      }
    }

    @media (prefers-reduced-motion: reduce) {
      *,
      *::before,
      *::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        scroll-behavior: auto !important;
        transition-duration: .01ms !important;
      }
    }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="#home">
        <span class="brand-mark"><i class="bi bi-play-fill"></i></span>
        AcomTV
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-2">
          <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
          <li class="nav-item"><a class="nav-link" href="#packages">Packages</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
          <li class="nav-item ms-lg-2"><a class="btn btn-brand px-4" href="#packages">Start Free Quote</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div id="home" class="carousel slide hero-slider" data-bs-ride="carousel" data-bs-touch="true">
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#home" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#home" data-bs-slide-to="1" aria-label="Slide 2"></button>
      <button type="button" data-bs-target="#home" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>
    <div class="carousel-inner">
      <div class="carousel-item active slide-one">
        <div class="container hero-content">
          <div class="hero-copy-block">
            <span class="eyebrow"><i class="bi bi-stars"></i> Premium OTT Streaming Platform</span>
            <h1 class="hero-title">AcomTV streaming built for global audiences.</h1>
            <p class="hero-copy">Launch a polished OTT experience with 1,000+ movies, original series, live channels and TV shows, optimized for viewers across the United States and international markets.</p>
            <div class="d-flex flex-wrap gap-3 mt-4">
              <a href="#packages" class="btn btn-brand btn-lg px-4">View Plans</a>
              <a href="#contact" class="btn btn-outline-light btn-lg px-4">Talk to Sales</a>
            </div>
            <div class="hero-stats">
              <div class="stat-pill"><strong>1K+</strong><span>Movies & Shows</span></div>
              <div class="stat-pill"><strong>250+</strong><span>Live Channels</span></div>
              <div class="stat-pill"><strong>4K</strong><span>Ready Playback</span></div>
            </div>
          </div>
        </div>
        <div class="hero-visual" aria-hidden="true">
          <div class="stream-widget">
            <div class="stream-thumb"></div>
            <div class="stream-row"><span></span></div>
            <div class="stream-meta"><span>Now Streaming</span><span>4K</span></div>
          </div>
          <div class="stream-widget">
            <div class="stream-meta"><span>Live Channels</span><span>250+</span></div>
            <div class="stream-row"><span></span></div>
          </div>
        </div>
      </div>
      <div class="carousel-item slide-two">
        <div class="container hero-content">
          <div class="hero-copy-block">
            <span class="eyebrow"><i class="bi bi-broadcast"></i> Live TV, Sports and News</span>
            <h1 class="hero-title">A premium alternative to traditional cable.</h1>
            <p class="hero-copy">Bring live entertainment, breaking news, sports, family programming and on-demand content together in a refined OTT product.</p>
            <div class="d-flex flex-wrap gap-3 mt-4">
              <a href="#services" class="btn btn-brand btn-lg px-4">Explore Services</a>
              <a href="#packages" class="btn btn-outline-light btn-lg px-4">Compare Plans</a>
            </div>
          </div>
        </div>
        <div class="hero-visual" aria-hidden="true">
          <div class="stream-widget">
            <div class="stream-thumb"></div>
            <div class="stream-row"><span></span></div>
            <div class="stream-meta"><span>Sports Live</span><span>HD</span></div>
          </div>
          <div class="stream-widget">
            <div class="stream-meta"><span>News, TV, Movies</span><span>24/7</span></div>
            <div class="stream-row"><span></span></div>
          </div>
        </div>
      </div>
      <div class="carousel-item slide-three">
        <div class="container hero-content">
          <div class="hero-copy-block">
            <span class="eyebrow"><i class="bi bi-phone"></i> Smart TV, Mobile and Web</span>
            <h1 class="hero-title">Stream everywhere your customers watch.</h1>
            <p class="hero-copy">Deliver smooth access across smart TVs, phones, tablets and browsers with scalable packages and a viewing experience made for international households.</p>
            <div class="d-flex flex-wrap gap-3 mt-4">
              <a href="#contact" class="btn btn-brand btn-lg px-4">Request Demo</a>
              <a href="#packages" class="btn btn-outline-light btn-lg px-4">See Pricing</a>
            </div>
          </div>
        </div>
        <div class="hero-visual" aria-hidden="true">
          <div class="stream-widget">
            <div class="stream-thumb"></div>
            <div class="stream-row"><span></span></div>
            <div class="stream-meta"><span>Smart Devices</span><span>5</span></div>
          </div>
          <div class="stream-widget">
            <div class="stream-meta"><span>Global Access</span><span>Ready</span></div>
            <div class="stream-row"><span></span></div>
          </div>
        </div>
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#home" data-bs-slide="prev" aria-label="Previous slide">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#home" data-bs-slide="next" aria-label="Next slide">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
    </button>
  </div>

  <section class="trust-band">
    <div class="container">
      <div class="row g-3">
        <div class="col-md-6 col-lg-3">
          <div class="trust-item"><i class="bi bi-globe2"></i> Global-ready streaming</div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="trust-item"><i class="bi bi-shield-check"></i> Secure user experience</div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="trust-item"><i class="bi bi-router"></i> Adaptive HD and 4K</div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="trust-item"><i class="bi bi-clock-history"></i> 24/7 customer support</div>
        </div>
      </div>
    </div>
  </section>

  <section class="content-marquee" aria-label="AcomTV highlights">
    <div class="marquee-track">
      <div class="marquee-group">
        <span><i class="bi bi-play-circle-fill"></i> 1,000+ Movies and Shows</span>
        <span><i class="bi bi-broadcast-pin"></i> Live Channels</span>
        <span><i class="bi bi-phone"></i> Multi-Device Streaming</span>
        <span><i class="bi bi-badge-4k-fill"></i> 4K Ready Playback</span>
        <span><i class="bi bi-headset"></i> 24/7 Support</span>
      </div>
      <div class="marquee-group" aria-hidden="true">
        <span><i class="bi bi-play-circle-fill"></i> 1,000+ Movies and Shows</span>
        <span><i class="bi bi-broadcast-pin"></i> Live Channels</span>
        <span><i class="bi bi-phone"></i> Multi-Device Streaming</span>
        <span><i class="bi bi-badge-4k-fill"></i> 4K Ready Playback</span>
        <span><i class="bi bi-headset"></i> 24/7 Support</span>
      </div>
    </div>
  </section>

  <section id="services" class="section-pad">
    <div class="container">
      <div class="row justify-content-between align-items-end mb-5">
        <div class="col-lg-6 reveal">
          <div class="section-label">Services</div>
          <h2 class="section-title">OTT services built for premium markets.</h2>
        </div>
        <div class="col-lg-5 reveal">
          <p class="section-copy mb-0">From content access to device-friendly playback, AcomTV helps providers deliver a clean, reliable and international-grade viewing experience.</p>
        </div>
      </div>
      <div class="row g-4">
        <div class="col-md-6 col-lg-3 reveal">
          <div class="service-card p-4">
            <div class="service-icon"><i class="bi bi-film"></i></div>
            <h3>On-Demand Library</h3>
            <p>1,000+ movies and shows across popular categories for households, families and daily entertainment.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 reveal">
          <div class="service-card p-4">
            <div class="service-icon"><i class="bi bi-collection-play"></i></div>
            <h3>Original Series</h3>
            <p>Series and episodic content with clear package access and smooth playback for long viewing sessions.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 reveal">
          <div class="service-card p-4">
            <div class="service-icon"><i class="bi bi-tv"></i></div>
            <h3>Live Channels</h3>
            <p>Entertainment, sports, news and lifestyle channels organized for a simple TV-like experience.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 reveal">
          <div class="service-card p-4">
            <div class="service-icon"><i class="bi bi-headset"></i></div>
            <h3>Global Support</h3>
            <p>Fast assistance for activation, plan selection, demos and service questions across time zones.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="content-strip section-pad">
    <div class="container">
      <div class="row g-5 align-items-center">
        <div class="col-lg-5 reveal">
          <div class="section-label">Content</div>
          <h2 class="section-title">A modern entertainment hub for worldwide viewers.</h2>
          <p class="section-copy">AcomTV gives subscribers a premium streaming destination without confusing choices. Pick a plan, start streaming and enjoy content on the devices people already use every day.</p>
          <div class="d-flex flex-wrap gap-3 mt-4">
            <a class="btn btn-brand px-4" href="#packages">Compare Plans</a>
            <a class="btn btn-outline-dark px-4" href="#contact">Ask Question</a>
          </div>
        </div>
        <div class="col-lg-7 reveal">
          <div class="poster-grid">
            <div class="poster" data-title="Blockbuster Movies" style="background-image:url('https://images.unsplash.com/photo-1512070679279-8988d32161be?auto=format&fit=crop&w=700&q=80')"></div>
            <div class="poster" data-title="Web Series" style="background-image:url('https://images.unsplash.com/photo-1626814026160-2237a95fc5a0?auto=format&fit=crop&w=700&q=80')"></div>
            <div class="poster" data-title="Live Channels" style="background-image:url('https://images.unsplash.com/photo-1578022761797-b8636ac1773c?auto=format&fit=crop&w=700&q=80')"></div>
            <div class="poster" data-title="TV Shows" style="background-image:url('https://images.unsplash.com/photo-1551818255-e6e10975bc17?auto=format&fit=crop&w=700&q=80')"></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="packages" class="section-pad">
    <div class="container">
      <div class="text-center mx-auto mb-5 reveal" style="max-width: 720px;">
        <div class="section-label">Packages</div>
        <h2 class="section-title">Plans designed for international customers.</h2>
        <p class="section-copy">Clear USD pricing, multi-device access and premium features for homes, families and high-volume streamers.</p>
      </div>
      <div class="row g-4 align-items-stretch">
        {{-- <div class="col-lg-4 reveal">
          <div class="package-card p-4">
            <h3>Starter</h3>
            <p>Best for individual viewers and casual entertainment.</p>
            <div class="price"><strong>$9</strong><span>/month</span></div>
            <ul class="feature-list">
              <li><i class="bi bi-check-circle-fill"></i> 500+ movies and TV shows</li>
              <li><i class="bi bi-check-circle-fill"></i> 80+ live channels</li>
              <li><i class="bi bi-check-circle-fill"></i> HD streaming</li>
              <li><i class="bi bi-check-circle-fill"></i> 1 active device</li>
            </ul>
            <button class="btn btn-outline-dark w-100 purchase-btn" data-plan="Starter">Select Starter</button>
          </div>
        </div>
        <div class="col-lg-4 reveal">
          <div class="package-card featured p-4">
            <span class="popular-badge"><i class="bi bi-lightning-charge-fill"></i> Most Popular</span>
            <h3>Plus</h3>
            <p>The best plan for families and everyday streaming.</p>
            <div class="price"><strong>$15</strong><span>/month</span></div>
            <ul class="feature-list">
              <li><i class="bi bi-check-circle-fill"></i> 1000+ movies and web series</li>
              <li><i class="bi bi-check-circle-fill"></i> 250+ live channels</li>
              <li><i class="bi bi-check-circle-fill"></i> Full HD streaming</li>
              <li><i class="bi bi-check-circle-fill"></i> 3 active devices</li>
            </ul>
            <button class="btn btn-brand w-100 purchase-btn" data-plan="Plus">Select Plus</button>
          </div>
        </div>
        <div class="col-lg-4 reveal">
          <div class="package-card p-4">
            <h3>Elite</h3>
            <p>For households that want the complete premium experience.</p>
            <div class="price"><strong>$24</strong><span>/month</span></div>
            <ul class="feature-list">
              <li><i class="bi bi-check-circle-fill"></i> All movies, series and shows</li>
              <li><i class="bi bi-check-circle-fill"></i> 400+ live channels</li>
              <li><i class="bi bi-check-circle-fill"></i> 4K supported content</li>
              <li><i class="bi bi-check-circle-fill"></i> 5 active devices</li>
            </ul>
            <button class="btn btn-outline-dark w-100 purchase-btn" data-plan="Elite">Select Elite</button>
          </div>
        </div> --}}

        {{-- @php
            print_r($packages);exit;
        @endphp --}}

        @foreach ($packages as $key => $item)
            <div class="col-lg-4 reveal">
                <div class="package-card p-4">
                    <h3>{{$item['name']}}</h3>
                    <p>{{$item['short_desc']}}</p>
                    <div class="price"><strong>${{ $item['price'] }}</strong><span>/{{ $item['payment_type'] }}</span></div>
                    <ul class="feature-list">                 
                        @foreach ($item['features'] as $feature)
                            <li><i class="bi bi-check-circle-fill"></i>{{$feature->short_desc}}</li>
                        @endforeach
                    </ul>
                    <button class="btn btn-outline-dark w-100 purchase-btn" data-plan="Starter">Select Starter</button>
                </div>
            </div>
        @endforeach
      </div>
    </div>
  </section>

  <section id="contact" class="content-strip section-pad">
    <div class="container">
      <div class="row g-4 align-items-stretch">
        <div class="col-lg-5 reveal">
          <div class="contact-panel">
            <div>
              <div class="section-label text-white">Contact</div>
              <h2 class="section-title mb-3">Bring AcomTV to your market.</h2>
              <p>Share your requirements and our team will contact you with package details, activation support and a personalized demo.</p>
            </div>
            <div>
              <div class="contact-line"><i class="bi bi-telephone-fill"></i> +1 (888) 555-0198</div>
              <div class="contact-line"><i class="bi bi-envelope-fill"></i> sales@acomtv.com</div>
              <div class="contact-line"><i class="bi bi-geo-alt-fill"></i> United States and global service</div>
            </div>
          </div>
        </div>
        <div class="col-lg-7 reveal">
          <form class="contact-box p-4 p-md-5" id="contactForm">
            <div class="row g-3">
              <div class="col-md-6">
                <label for="name" class="form-label fw-bold">Full Name</label>
                <input type="text" class="form-control" id="name" placeholder="Your name" required>
              </div>
              <div class="col-md-6">
                <label for="phone" class="form-label fw-bold">Phone Number</label>
                <input type="tel" class="form-control" id="phone" placeholder="+1 (555) 123-4567" required>
              </div>
              <div class="col-12">
                <label for="email" class="form-label fw-bold">Email</label>
                <input type="email" class="form-control" id="email" placeholder="you@example.com" required>
              </div>
              <div class="col-12">
                <label for="message" class="form-label fw-bold">Message</label>
                <textarea class="form-control" id="message" rows="5" placeholder="Tell us about your market, audience size or launch timeline"></textarea>
              </div>
              <div class="col-12">
                <button type="submit" class="btn btn-brand btn-lg px-5">Submit Form</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>

  <footer class="site-footer">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-4">
          <a class="navbar-brand d-flex align-items-center text-white mb-3" href="#home">
            <span class="brand-mark"><i class="bi bi-play-fill"></i></span>
            AcomTV
          </a>
          <p>AcomTV provides international OTT streaming services with movies, series, live channels and TV shows for modern digital entertainment brands.</p>
          <div class="mt-3">
            <a class="social" href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
            <a class="social" href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
            <a class="social" href="#" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
          </div>
        </div>
        <div class="col-6 col-lg-2">
          <h5 class="footer-title">Company</h5>
          <p><a href="#services">Services</a></p>
          <p><a href="#packages">Packages</a></p>
          <p><a href="#contact">Contact</a></p>
        </div>
        <div class="col-6 col-lg-3">
          <h5 class="footer-title">Features</h5>
          <p>1,000+ Movies and Shows</p>
          <p>Live TV Channels</p>
          <p>Multi-Device Streaming</p>
        </div>
        <div class="col-lg-3">
          <h5 class="footer-title">Need Help?</h5>
          <p>Email: sales@acomtv.com</p>
          <p>Phone: +1 (888) 555-0198</p>
          <a class="btn btn-brand px-4" href="#contact">Talk to Sales</a>
        </div>
      </div>
      <hr class="border-secondary my-4">
      <div class="d-flex flex-column flex-md-row justify-content-between gap-2">
        <p class="mb-0">&copy; 2026 AcomTV. All rights reserved.</p>
        <p class="mb-0">International OTT Streaming Service</p>
      </div>
    </div>
  </footer>

  <div class="modal fade plan-modal" id="planModal" tabindex="-1" aria-labelledby="planModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header align-items-start">
          <div>
            <div class="section-label text-white">Selected Plan</div>
            <h3 class="modal-title fw-black mt-1" id="planModalTitle">AcomTV Plan</h3>
            <p class="mb-0 mt-2 text-white-50" id="planModalDescription">Plan details will appear here.</p>
            <div class="modal-plan-price">
              <strong id="planMonthlyPrice">$0</strong>
              <span>/month</span>
            </div>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4 p-md-5">
          <div class="row g-4">
            <div class="col-lg-7">
              <h5 class="fw-bold mb-3">Plan Features</h5>
              <ul class="modal-feature-list" id="planFeatureList"></ul>
            </div>
            <div class="col-lg-5">
              <div class="payment-summary">
                <label for="paymentType" class="form-label fw-bold">Payment Type</label>
                <select class="form-select" id="paymentType">
                  <option value="monthly">Monthly</option>
                  <option value="quarterly">Quarterly</option>
                  <option value="half-yearly">Half Yearly</option>
                  <option value="yearly">Yearly</option>
                </select>
                <div class="payment-total">
                  <span>Total</span>
                  <strong id="paymentTotal">$0</strong>
                </div>
                <p class="small text-muted mb-0 mt-2" id="paymentNote">Billed monthly.</p>
              </div>
              <button type="button" class="btn paypal-btn btn-lg w-100 mt-3" id="paypalButton">
                <i class="bi bi-paypal me-2"></i> Pay with PayPal
              </button>
              <p class="small text-muted mb-0 mt-3">PayPal payment integration can be connected here later.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="custom-alert" id="customAlert" role="status" aria-live="polite">
    <div class="alert-card">
      <i class="bi bi-check-circle-fill"></i>
      <div>
        <strong id="alertTitle">Success</strong>
        <div id="alertMessage">Your request has been received.</div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const navbar = document.querySelector(".navbar");
    const alertBox = document.getElementById("customAlert");
    const alertTitle = document.getElementById("alertTitle");
    const alertMessage = document.getElementById("alertMessage");
    const revealItems = document.querySelectorAll(".reveal");
    const planModalElement = document.getElementById("planModal");
    const planModal = new bootstrap.Modal(planModalElement);
    const planModalTitle = document.getElementById("planModalTitle");
    const planModalDescription = document.getElementById("planModalDescription");
    const planMonthlyPrice = document.getElementById("planMonthlyPrice");
    const planFeatureList = document.getElementById("planFeatureList");
    const paymentType = document.getElementById("paymentType");
    const paymentTotal = document.getElementById("paymentTotal");
    const paymentNote = document.getElementById("paymentNote");
    const paypalButton = document.getElementById("paypalButton");
    const planData = {
      Starter: {
        monthly: 9,
        description: "Best for individual viewers and casual entertainment.",
        features: [
          "500+ movies and TV shows",
          "80+ live channels",
          "HD streaming",
          "1 active device"
        ]
      },
      Plus: {
        monthly: 15,
        description: "The best plan for families and everyday streaming.",
        features: [
          "1,000+ movies and web series",
          "250+ live channels",
          "Full HD streaming",
          "3 active devices"
        ]
      },
      Elite: {
        monthly: 24,
        description: "For households that want the complete premium experience.",
        features: [
          "All movies, series and shows",
          "400+ live channels",
          "4K supported content",
          "5 active devices"
        ]
      }
    };
    const billingOptions = {
      monthly: { months: 1, label: "Monthly", note: "Billed monthly." },
      quarterly: { months: 3, label: "Quarterly", note: "Billed every 3 months." },
      "half-yearly": { months: 6, label: "Half yearly", note: "Billed every 6 months." },
      yearly: { months: 12, label: "Yearly", note: "Billed once per year." }
    };
    let selectedPlan = null;
    let alertTimer;

    function showAlert(title, message) {
      alertTitle.textContent = title;
      alertMessage.textContent = message;
      alertBox.classList.add("show");
      clearTimeout(alertTimer);
      alertTimer = setTimeout(() => alertBox.classList.remove("show"), 3600);
    }

    function updateNavbar() {
      navbar.classList.toggle("scrolled", window.scrollY > 20);
    }

    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("visible");
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.16 });

    revealItems.forEach((item, index) => {
      item.style.setProperty("--delay", (index % 4) * 90 + "ms");
      observer.observe(item);
    });

    function updatePlanTotal() {
      if (!selectedPlan) return;
      const billing = billingOptions[paymentType.value];
      const total = selectedPlan.monthly * billing.months;
      paymentTotal.textContent = "$" + total;
      paymentNote.textContent = billing.note;
    }

    function openPlanModal(planName) {
      selectedPlan = planData[planName];
      if (!selectedPlan) return;

      planModalTitle.textContent = planName + " Plan";
      planModalDescription.textContent = selectedPlan.description;
      planMonthlyPrice.textContent = "$" + selectedPlan.monthly;
      planFeatureList.innerHTML = selectedPlan.features
        .map((feature) => '<li><i class="bi bi-check-circle-fill"></i>' + feature + '</li>')
        .join("");
      paymentType.value = "monthly";
      updatePlanTotal();
      planModal.show();
    }

    document.querySelectorAll(".purchase-btn").forEach((button) => {
      button.addEventListener("click", () => openPlanModal(button.dataset.plan));
    });

    paymentType.addEventListener("change", updatePlanTotal);

    paypalButton.addEventListener("click", () => {
      const planName = planModalTitle.textContent.replace(" Plan", "");
      const billing = billingOptions[paymentType.value];
      showAlert("PayPal Coming Soon", planName + " " + billing.label + " payment will be connected with PayPal later.");
    });

    document.getElementById("contactForm").addEventListener("submit", (event) => {
      event.preventDefault();
      const name = document.getElementById("name").value.trim() || "Customer";
      showAlert("Form Submitted", "Thank you " + name + ", AcomTV team will contact you soon.");
      event.currentTarget.reset();
    });

    document.querySelectorAll(".nav-link, .navbar .btn").forEach((link) => {
      link.addEventListener("click", () => {
        const menu = document.getElementById("mainNav");
        const navCollapse = bootstrap.Collapse.getInstance(menu);
        if (navCollapse && menu.classList.contains("show")) {
          navCollapse.hide();
        }
      });
    });

    updateNavbar();
    window.addEventListener("scroll", updateNavbar);
  </script>
</body>
</html>
