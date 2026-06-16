<?php
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CreativeHub — Log In</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../../../public/css/Style.css" />
  <style>
    body { background: var(--color-bg-dark); }

    .login-page {
      min-height: 100vh;
      display: grid;
      grid-template-columns: 1fr 1fr;
    }

    /* Left hero side */
    .login-left {
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: var(--space-16) var(--space-12);
      position: relative;
    }

    .login-left__logo {
      position: absolute;
      top: var(--space-6);
      left: var(--space-8);
      display: flex;
      align-items: center;
      gap: var(--space-2);
      font-weight: 700;
      font-size: var(--text-lg);
      color: white;
      text-decoration: none;
    }

    .login-left__title {
      font-size: 3.5rem;
      font-weight: 900;
      color: white;
      line-height: 1.05;
      letter-spacing: -0.04em;
      margin-bottom: var(--space-5);
    }

    .login-left__desc {
      font-size: var(--text-base);
      color: rgba(255,255,255,0.55);
      max-width: 340px;
      margin-bottom: var(--space-10);
      line-height: 1.7;
    }

    .login-left__img {
      width: 100%;
      max-width: 560px;
      border-radius: var(--radius-xl);
      overflow: hidden;
      border: 1px solid rgba(255,255,255,0.08);
      background: #111820;
      aspect-ratio: 16/11;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .login-left__img svg { opacity: 0.3; }

    /* Right panel */
    .login-right {
      background: white;
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: var(--space-16) var(--space-12);
    }

    .login-right__inner { max-width: 420px; width: 100%; }

    .login-right__title {
      font-size: var(--text-3xl);
      font-weight: 800;
      color: var(--color-ink);
      letter-spacing: -0.02em;
      margin-bottom: var(--space-1);
    }

    .login-right__subtitle {
      font-size: var(--text-sm);
      color: var(--color-ink-muted);
      margin-bottom: var(--space-8);
    }

    .form-stack { display: flex; flex-direction: column; gap: var(--space-5); }

    .forgot-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .forgot-row .form-label { margin-bottom: 0; }
    .forgot-link {
      font-size: var(--text-xs);
      font-weight: 600;
      color: var(--color-ink-muted);
      text-decoration: none;
    }
    .forgot-link:hover { color: var(--color-ink); }

    .login-footer-note {
      text-align: center;
      font-size: var(--text-sm);
      color: var(--color-ink-muted);
      margin-top: var(--space-6);
    }

    .login-footer-note a {
      font-weight: 700;
      color: var(--color-ink);
    }

    .login-footer-note a:hover { text-decoration: underline; }

    /* Page bottom footer */
    .login-page-footer {
      position: fixed;
      bottom: 0; left: 0; right: 0;
      background: var(--color-bg-dark);
      border-top: 1px solid rgba(255,255,255,0.08);
      padding: var(--space-4) var(--space-8);
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .login-page-footer__brand {
      font-weight: 700;
      font-size: var(--text-sm);
      color: rgba(255,255,255,0.5);
    }

    .login-page-footer__links {
      display: flex;
      gap: var(--space-5);
      list-style: none;
    }

    .login-page-footer__links a {
      font-size: var(--text-xs);
      color: rgba(255,255,255,0.4);
    }

    .login-page-footer__links a:hover { color: rgba(255,255,255,0.8); }

    @media (max-width: 900px) {
      .login-page { grid-template-columns: 1fr; }
      .login-left { display: none; }
      .login-right {
        padding: var(--space-10) var(--space-6);
        min-height: 100vh;
      }
    }
  </style>
</head>
<body>

  <div class="login-page">

    <!-- Left: Hero -->
    <div class="login-left">
      <a class="login-left__logo" href="../../../app/Views/wallet/Landing.html">
        <div class="navbar__brand-icon" style="width:20px;height:20px;">
          <span></span><span></span><span></span><span></span>
        </div>
        CreativeHub
      </a>

      <h1 class="login-left__title">Powering<br>the next<br>generation<br>of creators.</h1>
      <p class="login-left__desc">Experience a professional-grade suite designed for precision and absolute creative control.</p>

      <!-- Desk image placeholder -->
      <div class="login-left__img">
        <svg width="160" height="120" viewBox="0 0 160 120" fill="none">
          <rect x="20" y="20" width="120" height="80" rx="6" fill="white"/>
          <rect x="30" y="30" width="100" height="55" rx="3" fill="#1a1a2e"/>
          <rect x="60" y="90" width="40" height="6" rx="3" fill="#ccc"/>
          <rect x="35" y="38" width="45" height="4" rx="2" fill="#1a7f64" opacity="0.7"/>
          <rect x="35" y="48" width="30" height="3" rx="2" fill="#444" opacity="0.5"/>
          <rect x="85" y="38" width="40" height="4" rx="2" fill="#444" opacity="0.4"/>
          <rect x="85" y="48" width="25" height="3" rx="2" fill="#444" opacity="0.3"/>
        </svg>
      </div>
    </div>

    <!-- Right: Login Form -->
    <div class="login-right">
      <div class="login-right__inner">
        <h2 class="login-right__title">Welcome back</h2>
        <p class="login-right__subtitle">Access your creative dashboard</p>

        <div class="form-stack">
          <!-- Username / Email -->
          <div class="form-group">
            <label class="form-label" for="login-email">Username or Email</label>
            <input
              id="login-email"
              class="form-input"
              type="text"
              placeholder="alex.creator@hub.com"
              value="alex.creator@hub.com"
            />
          </div>

          <!-- Password -->
          <div class="form-group">
            <div class="forgot-row">
              <label class="form-label" for="login-password">Password</label>
              <a class="forgot-link" href="#">Forgot Password?</a>
            </div>
            <div class="input-wrap">
              <input
                id="login-password"
                class="form-input has-icon-right"
                type="password"
                value="password"
              />
              <svg class="input-icon-right" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                <circle cx="12" cy="12" r="3"/>
              </svg>
            </div>
          </div>

          <!-- Stay signed in -->
          <label class="form-checkbox">
            <input type="checkbox" />
            Stay signed in for 30 days
          </label>

          <!-- Submit -->
          <button class="btn btn--primary btn--full btn--lg" style="margin-top:var(--space-2);">
            Login
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
              <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
            </svg>
          </button>

          <!-- Divider -->
          <div class="divider">Or continue with</div>

          <!-- Social -->
          <div class="social-btns">
            <button class="btn btn--social">
              <svg width="18" height="18" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
              Google
            </button>
            <button class="btn btn--social">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.8-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z"/></svg>
              Apple
            </button>
          </div>

          <p class="login-footer-note">
            Don't have an account? <a href="../../../app/Views/auth/Register.html">Sign Up</a>
          </p>
        </div>
      </div>
    </div>

  </div>

  <!-- Bottom footer -->
  <footer class="login-page-footer">
    <span class="login-page-footer__brand">CreativeHub &nbsp;©&nbsp;2024 CreativeHub Inc.</span>
    <ul class="login-page-footer__links">
      <li><a href="#">Support</a></li>
      <li><a href="#">Privacy Policy</a></li>
      <li><a href="#">Terms of Service</a></li>
    </ul>
  </footer>

</body>
</html>