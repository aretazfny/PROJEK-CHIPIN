<?php
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CreativeHub — Support Alex Creator</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../../../public/css/Style.css" />
  <style>
    body { background: var(--color-bg); }

    .donation-page-nav {
      background: white;
      border-bottom: 1px solid var(--color-border);
    }

    .donation-main {
      max-width: 540px;
      margin: 0 auto;
      padding: var(--space-10) var(--space-4) var(--space-16);
    }

    /* Creator header */
    .creator-header {
      text-align: center;
      margin-bottom: var(--space-8);
    }

    .creator-header__avatar {
      width: 80px;
      height: 80px;
      border-radius: var(--radius-full);
      overflow: hidden;
      margin: 0 auto var(--space-4);
      border: 3px solid white;
      box-shadow: var(--shadow-md);
      background: #c8d4e0;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 28px;
      font-weight: 800;
      color: #57606a;
    }

    .creator-header__name {
      font-size: var(--text-2xl);
      font-weight: 800;
      letter-spacing: -0.02em;
      margin-bottom: var(--space-2);
    }

    .creator-header__desc {
      font-size: var(--text-sm);
      color: var(--color-ink-muted);
      max-width: 360px;
      margin: 0 auto;
      line-height: 1.6;
    }

    /* Main tip card */
    .tip-card {
      background: white;
      border: 1px solid var(--color-border);
      border-radius: var(--radius-xl);
      padding: var(--space-6);
      margin-bottom: var(--space-5);
    }

    .tip-card__section-label {
      font-size: var(--text-xs);
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: var(--color-ink-faint);
      margin-bottom: var(--space-3);
    }

    .tip-form-stack { display: flex; flex-direction: column; gap: var(--space-4); }

    .nominal-input-wrap {
      display: flex;
      align-items: center;
      border: 1px solid var(--color-border);
      border-radius: var(--radius-md);
      overflow: hidden;
    }

    .nominal-input-wrap__prefix {
      padding: 0 var(--space-3);
      font-size: var(--text-sm);
      font-weight: 600;
      color: var(--color-ink-muted);
      background: var(--color-surface-alt);
      border-right: 1px solid var(--color-border);
      height: 42px;
      display: flex;
      align-items: center;
    }

    .nominal-input-wrap input {
      flex: 1;
      border: none;
      border-radius: 0;
      outline: none;
      font-family: var(--font-sans);
      font-size: var(--text-sm);
      font-weight: 600;
      padding: 0 var(--space-3);
      height: 42px;
      color: var(--color-ink);
    }

    /* QR / Instant Payment Card */
    .payment-card {
      background: white;
      border: 1px solid var(--color-border);
      border-radius: var(--radius-xl);
      padding: var(--space-6);
      margin-bottom: var(--space-5);
    }

    .qr-large-box {
      background: var(--color-surface-alt);
      border: 1px solid var(--color-border);
      border-radius: var(--radius-lg);
      padding: var(--space-10);
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: var(--space-3);
    }

    .qr-large {
      width: 160px;
      height: 160px;
      background: white;
      border: 4px solid white;
      border-radius: var(--radius-md);
      box-shadow: var(--shadow-sm);
      padding: 4px;
    }

    .payment-secure {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: var(--space-2);
      font-size: var(--text-xs);
      color: var(--color-ink-faint);
    }

    .payment-secure svg { width: 13px; height: 13px; }

    /* Top Supporters */
    .supporters-card {
      background: white;
      border: 1px solid var(--color-border);
      border-radius: var(--radius-xl);
      padding: var(--space-5) var(--space-6);
      margin-bottom: var(--space-5);
    }

    /* Live Alert Preview */
    .alert-preview-section { margin-top: var(--space-2); }

    .alert-preview-label {
      font-size: var(--text-xs);
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: var(--color-ink-faint);
      margin-bottom: var(--space-3);
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar donation-page-nav">
    <div class="navbar__inner">
      <a class="navbar__brand" href="../../../app/Views/wallet/Landing.html">
        <div class="navbar__brand-icon">
          <span></span><span></span><span></span><span></span>
        </div>
        CreativeHub
      </a>
      <ul class="navbar__nav">
        <li><a href="#">Explore</a></li>
        <li><a href="#">Support</a></li>
      </ul>
      <div class="navbar__actions">
        <a href="../../../app/Views/auth/Login.html" class="btn btn--primary btn--sm">Sign In</a>
      </div>
    </div>
  </nav>

  <main class="donation-main">

    <!-- Creator Header -->
    <div class="creator-header">
      <div class="creator-header__avatar">A</div>
      <h1 class="creator-header__name">Support Alex Creator</h1>
      <p class="creator-header__desc">Your support helps me continue creating high-quality design tutorials and open-source resources for the community.</p>
    </div>

    <!-- Tip Card -->
    <div class="tip-card">
      <div class="tip-form-stack">
        <div>
          <div class="tip-card__section-label">Quick Select Amount</div>
          <div class="amount-pills">
            <button class="amount-pill">10л</button>
            <button class="amount-pill">20л</button>
            <button class="amount-pill active">50л</button>
            <button class="amount-pill">100л</button>
            <button class="amount-pill">300л</button>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" for="nom-amount">Nominal Amount</label>
          <div class="nominal-input-wrap">
            <span class="nominal-input-wrap__prefix">Rp</span>
            <input id="nom-amount" type="text" value="50.000" />
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" for="don-from">Username / From</label>
          <input id="don-from" class="form-input" type="text" placeholder="Enter your name or stay anonymous" />
        </div>

        <div class="form-group">
          <label class="form-label" for="don-msg">Message</label>
          <textarea id="don-msg" class="form-input" placeholder="Write a supportive message..." style="min-height:90px;"></textarea>
        </div>

        <button class="btn btn--primary btn--full btn--lg">
          ▶ Send Tip
        </button>
      </div>
    </div>

    <!-- Instant Payment / QR -->
    <div class="payment-card">
      <div class="tip-card__section-label">Instant Payment</div>
      <div class="qr-large-box">
        <div class="qr-large">
          <svg viewBox="0 0 21 21" fill="#0d1117" xmlns="http://www.w3.org/2000/svg" style="width:100%;height:100%;">
            <rect x="0" y="0" width="9" height="9" rx="1"/>
            <rect x="1" y="1" width="7" height="7" fill="white" rx="0.5"/>
            <rect x="2" y="2" width="5" height="5"/>
            <rect x="3" y="3" width="3" height="3" fill="white"/>
            <rect x="12" y="0" width="9" height="9" rx="1"/>
            <rect x="13" y="1" width="7" height="7" fill="white" rx="0.5"/>
            <rect x="14" y="2" width="5" height="5"/>
            <rect x="15" y="3" width="3" height="3" fill="white"/>
            <rect x="0" y="12" width="9" height="9" rx="1"/>
            <rect x="1" y="13" width="7" height="7" fill="white" rx="0.5"/>
            <rect x="2" y="14" width="5" height="5"/>
            <rect x="3" y="15" width="3" height="3" fill="white"/>
            <rect x="12" y="12" width="2" height="2"/>
            <rect x="15" y="12" width="2" height="2"/>
            <rect x="18" y="12" width="2" height="2"/>
            <rect x="12" y="15" width="2" height="2"/>
            <rect x="15" y="15" width="2" height="2"/>
            <rect x="18" y="15" width="2" height="2"/>
            <rect x="12" y="18" width="2" height="2"/>
            <rect x="15" y="18" width="2" height="2"/>
            <rect x="18" y="18" width="2" height="2"/>
            <!-- Extra data dots -->
            <rect x="4" y="12" width="2" height="2"/>
            <rect x="7" y="14" width="2" height="2"/>
            <rect x="4" y="17" width="2" height="2"/>
            <rect x="12" y="5" width="2" height="2"/>
            <rect x="15" y="4" width="2" height="2"/>
            <rect x="18" y="6" width="2" height="2"/>
          </svg>
        </div>
      </div>
      <div class="payment-secure">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        Secure HRIS Payment
      </div>
    </div>

    <!-- Top Supporters -->
    <div class="supporters-card">
      <div class="tip-card__section-label">Top Supporters</div>
      <ul class="supporters-list">
        <li class="supporter-item">
          <div>
            <div class="supporter-item__name">Sarah Jennins</div>
            <div class="supporter-item__msg">"Amazing content!"</div>
          </div>
          <div class="supporter-item__amount">Rp 200л</div>
        </li>
        <li class="supporter-item">
          <div>
            <div class="supporter-item__name">DevDesign</div>
            <div class="supporter-item__msg">"Keep it up!"</div>
          </div>
          <div class="supporter-item__amount">Rp 150л</div>
        </li>
      </ul>
    </div>

    <!-- Live Alert Preview -->
    <div class="alert-preview-section">
      <div class="alert-preview-label">Live Alert Preview</div>
      <div class="donation-alert">
        <div class="donation-alert__icon">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
          </svg>
        </div>
        <div>
          <div class="donation-alert__title">Rp 50.000 from Sarah</div>
          <div class="donation-alert__msg">"Thanks for the design tokens video! Super helpful."</div>
        </div>
      </div>
    </div>

  </main>

  <!-- Footer -->
  <footer class="footer" style="margin-top:var(--space-8);">
    <div class="footer__inner">
      <div class="footer__copy">© 2024 CreativeHub Inc.</div>
      <ul class="footer__links">
        <li><a href="#">Support</a></li>
        <li><a href="#">Privacy Policy</a></li>
        <li><a href="#">Terms of Service</a></li>
      </ul>
    </div>
  </footer>

</body>
</html>