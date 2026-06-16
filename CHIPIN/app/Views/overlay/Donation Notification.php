<?php
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CreativeHub — Donation Notification</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../../../public/css/Style.css" />
  <style>
    /* Full overlay demo page */
    body {
      background: #10141c;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: var(--space-12);
    }

    .demo-label {
      font-size: var(--text-xs);
      font-weight: 700;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: rgba(255,255,255,0.3);
      text-align: center;
      margin-bottom: var(--space-4);
    }

    /* ---- Notification Card ---- */
    .notif-card {
      width: 520px;
      background: white;
      border-radius: var(--radius-xl);
      box-shadow: 0 20px 60px rgba(0,0,0,.5);
      overflow: hidden;
      animation: slideIn 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
    }

    @keyframes slideIn {
      from { opacity: 0; transform: translateY(30px) scale(0.96); }
      to   { opacity: 1; transform: translateY(0) scale(1); }
    }

    .notif-card__top {
      background: var(--color-ink);
      padding: var(--space-5) var(--space-6);
      display: flex;
      align-items: center;
      gap: var(--space-4);
    }

    .notif-card__top-icon {
      width: 52px;
      height: 52px;
      border-radius: var(--radius-lg);
      background: rgba(255,255,255,0.12);
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .notif-card__top-icon svg { width: 26px; height: 26px; color: white; }

    .notif-card__amount {
      font-size: var(--text-2xl);
      font-weight: 800;
      color: white;
      letter-spacing: -0.02em;
    }

    .notif-card__from {
      font-size: var(--text-sm);
      color: rgba(255,255,255,0.6);
    }

    .notif-card__body {
      padding: var(--space-5) var(--space-6);
      border-top: 1px solid var(--color-border);
    }

    .notif-card__msg {
      font-size: var(--text-base);
      color: var(--color-ink-muted);
      font-style: italic;
      margin-bottom: var(--space-4);
    }

    .notif-card__meta {
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-size: var(--text-xs);
      color: var(--color-ink-faint);
    }

    .notif-card__creator {
      display: flex;
      align-items: center;
      gap: var(--space-2);
    }

    .notif-card__creator-avatar {
      width: 24px;
      height: 24px;
      border-radius: var(--radius-full);
      background: #c8d4e0;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 10px;
      font-weight: 700;
      color: #57606a;
    }

    .notif-progress {
      height: 3px;
      background: var(--color-border);
      width: 100%;
    }

    .notif-progress__fill {
      height: 100%;
      background: var(--color-accent);
      animation: progress 4s linear forwards;
    }

    @keyframes progress {
      from { width: 100%; }
      to   { width: 0%; }
    }

    /* ---- Dark overlay version (like a stream overlay) ---- */
    .overlay-notif {
      width: 440px;
      background: rgba(13, 17, 23, 0.92);
      backdrop-filter: blur(12px);
      border: 1px solid rgba(255,255,255,0.1);
      border-radius: var(--radius-xl);
      padding: var(--space-4) var(--space-5);
      display: flex;
      align-items: center;
      gap: var(--space-4);
      box-shadow: 0 8px 32px rgba(0,0,0,.6);
    }

    .overlay-notif__icon {
      width: 56px;
      height: 56px;
      border-radius: var(--radius-lg);
      background: rgba(26,127,100,0.2);
      border: 1px solid rgba(26,127,100,0.3);
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .overlay-notif__icon svg { width: 26px; height: 26px; color: var(--color-accent); }

    .overlay-notif__title {
      font-size: var(--text-xl);
      font-weight: 700;
      color: white;
    }

    .overlay-notif__msg {
      font-size: var(--text-sm);
      color: rgba(255,255,255,0.6);
    }

    .overlay-notif__accent {
      color: var(--color-accent);
    }

    /* ---- Small toast variant ---- */
    .toast-notif {
      width: 360px;
      background: white;
      border: 1px solid var(--color-border);
      border-left: 4px solid var(--color-accent);
      border-radius: var(--radius-lg);
      padding: var(--space-4) var(--space-5);
      display: flex;
      align-items: center;
      gap: var(--space-3);
      box-shadow: var(--shadow-lg);
    }

    .toast-notif__icon {
      width: 36px;
      height: 36px;
      border-radius: var(--radius-full);
      background: var(--color-accent-light);
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .toast-notif__icon svg { width: 18px; height: 18px; color: var(--color-accent); }

    .toast-notif__title {
      font-size: var(--text-sm);
      font-weight: 700;
      color: var(--color-ink);
    }

    .toast-notif__sub {
      font-size: var(--text-xs);
      color: var(--color-ink-faint);
    }

    .toast-notif__amount {
      margin-left: auto;
      font-size: var(--text-base);
      font-weight: 800;
      color: var(--color-accent);
      white-space: nowrap;
    }

    /* section wrappers */
    .notif-section { display: flex; flex-direction: column; align-items: center; }
  </style>
</head>
<body>

  <!-- Main notification card -->
  <div class="notif-section">
    <div class="demo-label">Main Notification Card</div>
    <div class="notif-card">
      <div class="notif-card__top">
        <div class="notif-card__top-icon">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
          </svg>
        </div>
        <div>
          <div class="notif-card__amount">Rp 50.000 from Sarah</div>
          <div class="notif-card__from">via CreativeHub · just now</div>
        </div>
      </div>

      <div class="notif-card__body">
        <p class="notif-card__msg">"Thanks for the design tokens video! Super helpful."</p>
        <div class="notif-card__meta">
          <div class="notif-card__creator">
            <div class="notif-card__creator-avatar">A</div>
            Supporting Alex Creator
          </div>
          <span>creativehub.io/alex/tip</span>
        </div>
      </div>

      <div class="notif-progress">
        <div class="notif-progress__fill"></div>
      </div>
    </div>
  </div>

  <!-- Stream Overlay (dark) -->
  <div class="notif-section">
    <div class="demo-label">Stream Overlay Variant</div>
    <div class="overlay-notif">
      <div class="overlay-notif__icon">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
          <polyline points="20 12 20 22 4 22 4 12"/>
          <rect x="2" y="7" width="20" height="5"/>
          <line x1="12" y1="22" x2="12" y2="7"/>
          <path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/>
          <path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/>
        </svg>
      </div>
      <div>
        <div class="overlay-notif__title">
          <span class="overlay-notif__accent">Rp 50.000</span> from Sarah
        </div>
        <div class="overlay-notif__msg">"Thanks for the design tokens video! Super helpful."</div>
      </div>
    </div>
  </div>

  <!-- Toast variant -->
  <div class="notif-section">
    <div class="demo-label">Toast Notification</div>
    <div class="toast-notif">
      <div class="toast-notif__icon">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
        </svg>
      </div>
      <div>
        <div class="toast-notif__title">New tip from Sarah</div>
        <div class="toast-notif__sub">"Thanks for the design tokens video!"</div>
      </div>
      <div class="toast-notif__amount">Rp 50k</div>
    </div>
  </div>

  <!-- Navigation hint -->
  <div style="text-align:center;">
    <a href="../../../app/Views/tips/Donation.html" class="btn btn--outline" style="border-color:rgba(255,255,255,.2);color:rgba(255,255,255,.5);margin-right:var(--space-3);">← Donation Page</a>
    <a href="../../../app/Views/dashboard/Creator Dashboar.html" class="btn btn--outline" style="border-color:rgba(255,255,255,.2);color:rgba(255,255,255,.5);">Dashboard →</a>
  </div>

</body>
</html>