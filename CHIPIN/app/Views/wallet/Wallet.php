<?php
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CreativeHub — Wallet</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../../../public/css/Style.css" />
  <style>
    .wallet-grid {
      display: grid;
      grid-template-columns: 1fr 300px;
      gap: var(--space-6);
      align-items: start;
    }

    .balance-card {
      background: white;
      border: 1px solid var(--color-border);
      border-radius: var(--radius-xl);
      padding: var(--space-6);
      margin-bottom: var(--space-6);
    }

    .balance-header {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      margin-bottom: var(--space-5);
    }

    .balance-label {
      font-size: var(--text-xs);
      font-weight: 600;
      letter-spacing: 0.06em;
      text-transform: uppercase;
      color: var(--color-ink-faint);
      margin-bottom: var(--space-2);
    }

    .balance-value {
      font-size: 2.5rem;
      font-weight: 800;
      letter-spacing: -0.03em;
      color: var(--color-ink);
    }

    .sub-balances {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: var(--space-3);
      margin-bottom: var(--space-5);
    }

    .sub-balance {
      background: var(--color-surface-alt);
      border: 1px solid var(--color-border);
      border-radius: var(--radius-lg);
      padding: var(--space-4) var(--space-5);
    }

    .sub-balance__label {
      font-size: var(--text-xs);
      color: var(--color-ink-faint);
      margin-bottom: var(--space-1);
    }

    .sub-balance__value {
      font-size: var(--text-xl);
      font-weight: 700;
      color: var(--color-accent);
    }

    .sub-balance__value--muted { color: var(--color-ink-muted); }

    .bank-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .bank-info {
      display: flex;
      align-items: center;
      gap: var(--space-3);
    }

    .visa-badge {
      background: #1a1f71;
      color: white;
      font-weight: 800;
      font-size: 12px;
      padding: 3px 8px;
      border-radius: 4px;
      letter-spacing: 0.04em;
    }

    .bank-details {
      font-size: var(--text-sm);
      font-weight: 600;
      color: var(--color-ink);
    }

    .bank-details__account {
      font-size: var(--text-xs);
      color: var(--color-ink-faint);
    }

    /* Txn card */
    .txn-card {
      background: white;
      border: 1px solid var(--color-border);
      border-radius: var(--radius-xl);
      padding: var(--space-6);
    }

    .txn-card__header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: var(--space-5);
    }

    .txn-card__title {
      font-size: var(--text-xl);
      font-weight: 700;
    }

    .view-all-link {
      font-size: var(--text-sm);
      font-weight: 600;
      color: var(--color-ink-muted);
    }

    .view-all-link:hover { color: var(--color-ink); }

    /* Right sidebar */
    .right-col { display: flex; flex-direction: column; gap: var(--space-5); }

    .overlay-card {
      background: white;
      border: 1px solid var(--color-border);
      border-radius: var(--radius-xl);
      padding: var(--space-6);
    }

    .overlay-card__title {
      font-size: var(--text-lg);
      font-weight: 700;
      display: flex;
      align-items: center;
      gap: var(--space-2);
      margin-bottom: var(--space-4);
    }

    .overlay-preview-box {
      background: #1a1a2a;
      border-radius: var(--radius-lg);
      padding: var(--space-4);
      margin-bottom: var(--space-4);
    }

    .overlay-preview-label {
      font-size: 10px;
      font-weight: 700;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: rgba(255,255,255,0.4);
      margin-bottom: var(--space-3);
    }

    .overlay-tip-card {
      background: white;
      border-radius: var(--radius-lg);
      padding: var(--space-3) var(--space-4);
      display: flex;
      align-items: center;
      gap: var(--space-3);
    }

    .overlay-tip-avatar {
      width: 36px;
      height: 36px;
      border-radius: var(--radius-full);
      background: #e0e0e0;
      overflow: hidden;
      flex-shrink: 0;
    }

    .overlay-tip-avatar img { width: 100%; height: 100%; object-fit: cover; }

    .overlay-tip-amount {
      font-weight: 700;
      font-size: var(--text-sm);
      color: var(--color-ink);
    }

    .overlay-tip-msg {
      font-size: var(--text-xs);
      color: var(--color-ink-faint);
    }

    .overlay-btns {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: var(--space-2);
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
        <button class="navbar__alerts">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>
          </svg>
          3 Alerts
        </button>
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
          <a href="../../../app/Views/dashboard/Creator Dashboar.html">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
            Dashboard
          </a>
        </li>
        <li>
          <a href="../../../app/Views/wallet/Wallet.html" class="active">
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
      <div class="sidebar__verified-badge">
        <span class="badge-verified">Verified Creator</span>
      </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
      <div class="page-header">
        <h1 class="page-header__title">Wallet</h1>
        <p class="page-header__subtitle">Manage your earnings, pending balances, and stream overlays.</p>
      </div>

      <div class="wallet-grid">
        <!-- Left Column -->
        <div>
          <!-- Balance Card -->
          <div class="balance-card">
            <div class="balance-header">
              <div>
                <div class="balance-label">Total Balance</div>
                <div class="balance-value">$12,450.80</div>
              </div>
              <span class="stat-card__badge">📈 +12%</span>
            </div>

            <div class="sub-balances">
              <div class="sub-balance">
                <div class="sub-balance__label">Available for Withdrawal</div>
                <div class="sub-balance__value">$9,820.00</div>
              </div>
              <div class="sub-balance">
                <div class="sub-balance__label">Money Pending</div>
                <div class="sub-balance__value sub-balance__value--muted">$2,630.80</div>
              </div>
            </div>

            <div class="bank-row">
              <div class="bank-info">
                <span class="visa-badge">VISA</span>
                <div>
                  <div class="bank-details">Bann Central Asia</div>
                  <div class="bank-details__account">Account: **** **** 4291</div>
                </div>
              </div>
              <button class="btn btn--primary btn--sm">Withdraw Funds</button>
            </div>
          </div>

          <!-- Transaction History -->
          <div class="txn-card">
            <div class="txn-card__header">
              <h2 class="txn-card__title">Transaction History</h2>
              <a class="view-all-link" href="#">View All</a>
            </div>
            <ul class="txn-list">
              <li class="txn-item">
                <div class="txn-icon txn-icon--green">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm0 18a8 8 0 1 1 8-8 8 8 0 0 1-8 8zm-.5-13H13v6l5.25 3.15-.75 1.23L12 14.5z"/></svg>
                </div>
                <div class="txn-info">
                  <div class="txn-info__title">Donation from @SarahJ</div>
                  <div class="txn-info__meta">24 Oct, 2024 · 14:20</div>
                </div>
                <div class="txn-amount txn-amount--positive">+$50.00</div>
              </li>
              <li class="txn-item">
                <div class="txn-icon txn-icon--blue">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                </div>
                <div class="txn-info">
                  <div class="txn-info__title">Monthly Subscription Payout</div>
                  <div class="txn-info__meta">20 Oct, 2024 · 09:00</div>
                </div>
                <div class="txn-amount txn-amount--positive">+$1,240.00</div>
              </li>
              <li class="txn-item">
                <div class="txn-icon txn-icon--red">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg>
                </div>
                <div class="txn-info">
                  <div class="txn-info__title">Withdrawal to BCA</div>
                  <div class="txn-info__meta">15 Oct, 2024 · 16:45</div>
                </div>
                <div class="txn-amount txn-amount--negative">-$2,000.00</div>
              </li>
            </ul>
          </div>
        </div>

        <!-- Right Column -->
        <div class="right-col">
          <!-- Insights card -->
          <div class="insights-card">
            <div class="insights-card__title">Creator Insights</div>
            <div class="insights-card__desc">You've reached your monthly goal of 50 new subscribers!</div>
            <button class="btn btn--outline btn--sm" style="border-color:rgba(255,255,255,.3);color:white;">View Analytics</button>
          </div>

          <!-- Stream Overlay card -->
          <div class="overlay-card">
            <div class="overlay-card__title">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
              Stream Overlay
            </div>

            <div class="form-group" style="margin-bottom:var(--space-4);">
              <label class="form-label">Donation Link</label>
              <div class="copy-link">
                <input class="form-input form-input--sm" type="text" value="creativehub.com/alexcreator/donate" readonly />
                <button class="btn btn--outline btn--sm">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                </button>
              </div>
            </div>

            <!-- Preview box -->
            <div class="overlay-preview-box">
              <div class="overlay-preview-label">Overlay Preview</div>
              <div class="overlay-tip-card">
                <div class="overlay-tip-avatar">
                  <div style="width:100%;height:100%;background:#c8d4e0;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:#57606a;">S</div>
                </div>
                <div>
                  <div class="overlay-tip-amount">$50 from SarahJ</div>
                  <div class="overlay-tip-msg">"Love the content, keep going!"</div>
                </div>
              </div>
            </div>

            <div class="overlay-btns">
              <button class="btn btn--outline btn--sm">Update Overlay</button>
              <button class="btn btn--outline btn--sm">Test Alert</button>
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