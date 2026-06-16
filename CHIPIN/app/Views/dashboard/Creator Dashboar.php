<?php 
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CreativeHub — Creator Dashboard</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../../../public/css/Style.css" />
  <style>
    .dashboard-grid {
      display: flex;
      flex-direction: column;
      gap: var(--space-5);
    }

    /* Overlay card */
    .overlay-settings-card {
      background: white;
      border: 1px solid var(--color-border);
      border-radius: var(--radius-xl);
      padding: var(--space-6);
    }

    .overlay-settings-card__title {
      font-size: var(--text-2xl);
      font-weight: 700;
      margin-bottom: var(--space-4);
    }

    .overlay-link-row {
      display: flex;
      align-items: center;
      gap: var(--space-3);
      margin-bottom: var(--space-4);
    }

    .overlay-link-row .form-label {
      white-space: nowrap;
      min-width: 110px;
    }

    .overlay-link-input {
      flex: 1;
    }

    .overlay-action-btns {
      display: flex;
      gap: var(--space-3);
    }

    /* Stats row */
    .stats-row-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: var(--space-4);
    }

    /* Broadcast */
    .broadcast-card {
      background: white;
      border: 1px solid var(--color-border);
      border-radius: var(--radius-xl);
      padding: var(--space-5) var(--space-6);
    }

    .broadcast-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: var(--space-4);
    }

    .broadcast-label {
      font-size: var(--text-xs);
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: var(--color-ink-faint);
    }

    .broadcast-area {
      width: 100%;
      aspect-ratio: 16/9;
      background: #0f1923;
      border-radius: var(--radius-lg);
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
    }

    .broadcast-area__qr {
      opacity: 0.25;
    }

    /* Tip form card */
    .tip-form-card {
      background: white;
      border: 1px solid var(--color-border);
      border-radius: var(--radius-xl);
      padding: var(--space-8);
    }

    .tip-form-inner {
      display: grid;
      grid-template-columns: 1fr 200px;
      gap: var(--space-8);
      align-items: start;
    }

    .tip-form-title {
      font-size: var(--text-2xl);
      font-weight: 800;
      letter-spacing: -0.02em;
      margin-bottom: var(--space-2);
    }

    .tip-form-desc {
      font-size: var(--text-sm);
      color: var(--color-ink-muted);
      margin-bottom: var(--space-5);
    }

    .tip-pills-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: var(--space-2);
      margin-bottom: var(--space-5);
    }

    .tip-form-stack { display: flex; flex-direction: column; gap: var(--space-4); }

    .qr-side {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: var(--space-3);
    }

    .qr-side__text {
      font-size: var(--text-xs);
      color: var(--color-ink-faint);
      text-align: center;
      line-height: 1.5;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar">
    <div class="navbar__inner">
      <a class="navbar__brand" href="../../../app/Views/wallet/Landing.html">
        <div class="navbar__brand-icon">
          <span></span><span></span><span></span><span></span>
        </div>
        CreativeHub
      </a>
      <div class="navbar__actions">
        <div class="navbar__avatar">
          <div style="width:100%;height:100%;background:#c8d4e0;display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;color:#57606a;">A</div>
        </div>
      </div>
    </div>
  </nav>

  <div class="app-layout">

    <!-- Sidebar -->
    <aside class="sidebar">
      <div class="sidebar__user">
        <div class="sidebar__avatar">
          <div style="width:100%;height:100%;background:#c8d4e0;display:flex;align-items:center;justify-content:center;font-size:18px;font-weight:700;color:#57606a;">A</div>
        </div>
        <div class="sidebar__name">Alex Creator</div>
        <div class="sidebar__role">Pro Member</div>
      </div>
      <ul class="sidebar__nav">
        <li>
          <a href="../../../app/Views/dashboard/Creator Dashboar.html" class="active">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
            Dashboard
          </a>
        </li>
        <li>
          <a href="../../../app/Views/wallet/Wallet.html">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
            Wallet
          </a>
        </li>
        <li>
          <a href="#">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            Tips History
          </a>
        </li>
        <li>
          <a href="../../../app/Views/dashboard/Creator Dashboar.html">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
            Overlay Settings
          </a>
        </li>
      </ul>
      <div class="sidebar__footer">
        <button class="sidebar__logout">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
          Logout
        </button>
      </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
      <div class="dashboard-grid">

        <!-- Overlay Settings -->
        <div class="overlay-settings-card">
          <h1 class="overlay-settings-card__title">Overlay Settings</h1>

          <div style="margin-bottom:var(--space-3);">
            <label class="form-label">Donation Link</label>
          </div>
          <div class="overlay-link-row">
            <input class="form-input overlay-link-input" type="text" value="creativehub.io/alex/tip" readonly />
            <button class="btn btn--primary btn--sm">Copy</button>
          </div>
          <div class="overlay-action-btns">
            <button class="btn btn--outline">Update Overlay</button>
            <button class="btn btn--accent">
              ▶ Test Overlay
            </button>
          </div>
        </div>

        <!-- Stats -->
        <div class="stats-row-grid">
          <div class="stat-card">
            <div class="stat-card__label">Balance</div>
            <div class="stat-card__value">$1,240.50</div>
          </div>
          <div class="stat-card">
            <div class="stat-card__label">Goal</div>
            <div class="stat-card__value stat-card__value--accent">82%</div>
          </div>
        </div>

        <!-- Broadcast Area -->
        <div class="broadcast-card">
          <div class="broadcast-header">
            <span class="broadcast-label">Live Preview (Broadcast Area)</span>
            <span class="live-dot">Live Preview</span>
          </div>
          <div class="broadcast-area">
            <!-- QR code SVG placeholder representing dark broadcast scene -->
            <svg class="broadcast-area__qr" width="120" height="120" viewBox="0 0 21 21" fill="white" xmlns="http://www.w3.org/2000/svg">
              <rect x="0" y="0" width="9" height="9" fill="white" rx="1"/>
              <rect x="1" y="1" width="7" height="7" fill="#0f1923" rx="0.5"/>
              <rect x="2" y="2" width="5" height="5" fill="white"/>
              <rect x="12" y="0" width="9" height="9" fill="white" rx="1"/>
              <rect x="13" y="1" width="7" height="7" fill="#0f1923" rx="0.5"/>
              <rect x="14" y="2" width="5" height="5" fill="white"/>
              <rect x="0" y="12" width="9" height="9" fill="white" rx="1"/>
              <rect x="1" y="13" width="7" height="7" fill="#0f1923" rx="0.5"/>
              <rect x="2" y="14" width="5" height="5" fill="white"/>
              <rect x="12" y="12" width="3" height="3" fill="white"/>
              <rect x="16" y="12" width="3" height="3" fill="white"/>
              <rect x="12" y="16" width="3" height="3" fill="white"/>
              <rect x="16" y="16" width="3" height="3" fill="white"/>
            </svg>
          </div>
        </div>

        <!-- Tip Form Preview -->
        <div class="tip-form-card">
          <div class="tip-form-inner">
            <div>
              <h2 class="tip-form-title">Send a Tip</h2>
              <p class="tip-form-desc">Support Alex Creator's journey directly.</p>

              <div class="tip-pills-grid">
                <button class="amount-pill">10л</button>
                <button class="amount-pill">25л</button>
                <button class="amount-pill active">50л</button>
                <button class="amount-pill">100л</button>
              </div>

              <div class="tip-form-stack">
                <div class="form-group">
                  <label class="form-label" for="tip-username">Username</label>
                  <input id="tip-username" class="form-input" type="text" placeholder="Your name" />
                </div>
                <div class="form-group">
                  <label class="form-label" for="tip-msg">Message</label>
                  <textarea id="tip-msg" class="form-input" placeholder="Write a supportive message..."></textarea>
                </div>
                <button class="btn btn--primary btn--full btn--lg">Send Donation</button>
              </div>
            </div>

            <!-- QR Side -->
            <div class="qr-side">
              <div class="qr-box" style="padding:var(--space-4);">
                <div class="qr-code qr-code-sm">
                  <svg viewBox="0 0 21 21" fill="#0d1117" xmlns="http://www.w3.org/2000/svg" style="width:100%;height:100%;">
                    <rect x="0" y="0" width="9" height="9" rx="1"/>
                    <rect x="1" y="1" width="7" height="7" fill="white" rx="0.5"/>
                    <rect x="2" y="2" width="5" height="5"/>
                    <rect x="12" y="0" width="9" height="9" rx="1"/>
                    <rect x="13" y="1" width="7" height="7" fill="white" rx="0.5"/>
                    <rect x="14" y="2" width="5" height="5"/>
                    <rect x="0" y="12" width="9" height="9" rx="1"/>
                    <rect x="1" y="13" width="7" height="7" fill="white" rx="0.5"/>
                    <rect x="2" y="14" width="5" height="5"/>
                    <rect x="12" y="12" width="3" height="3"/>
                    <rect x="16" y="12" width="3" height="3"/>
                    <rect x="12" y="16" width="3" height="3"/>
                    <rect x="16" y="16" width="3" height="3"/>
                  </svg>
                </div>
              </div>
              <p class="qr-side__text">Scan to pay instantly with your preferred wallet app.</p>
            </div>
          </div>
        </div>

      </div>
    </main>
  </div>

  <!-- Footer -->
  <footer class="footer">
    <div class="footer__inner">
      <div>
        <div class="footer__brand">CreativeHub</div>
        <div class="footer__copy">© 2024 CreativeHub Inc.</div>
      </div>
      <ul class="footer__links">
        <li><a href="#">Support</a></li>
        <li><a href="#">Privacy Policy</a></li>
        <li><a href="#">Terms of Service</a></li>
      </ul>
    </div>
  </footer>

</body>
</html>