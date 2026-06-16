<?php
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CreativeHub — Create Account</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../../../public/css/Style.css" />
  <style>
    body {
      background: #dce8f5;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .register-nav {
      background: white;
      border-bottom: 1px solid var(--color-border);
    }

    .register-main {
      flex: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: var(--space-10) var(--space-4);
    }

    .register-card {
      background: white;
      border: 1px solid var(--color-border);
      border-radius: var(--radius-xl);
      padding: var(--space-10) var(--space-8);
      width: 100%;
      max-width: 480px;
      box-shadow: var(--shadow-card);
    }

    .register-card__title {
      font-size: var(--text-3xl);
      font-weight: 800;
      text-align: center;
      letter-spacing: -0.02em;
      margin-bottom: var(--space-2);
    }

    .register-card__sub {
      text-align: center;
      font-size: var(--text-sm);
      color: var(--color-ink-muted);
      margin-bottom: var(--space-8);
    }

    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: var(--space-4);
    }

    .register-stack { display: flex; flex-direction: column; gap: var(--space-5); }

    .register-footer-note {
      text-align: center;
      font-size: var(--text-sm);
      color: var(--color-ink-muted);
      margin-top: var(--space-6);
    }

    .register-footer-note a { font-weight: 700; color: var(--color-ink); }
    .register-footer-note a:hover { text-decoration: underline; }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar register-nav">
    <div class="navbar__inner">
      <a class="navbar__brand" href="../../../app/Views/wallet/Landing.html">
        <div class="navbar__brand-icon">
          <span></span><span></span><span></span><span></span>
        </div>
        CreativeHub
      </a>
      <ul class="navbar__nav">
        <li><a href="#">Products</a></li>
        <li><a href="#">Solutions</a></li>
        <li><a href="#">Pricing</a></li>
      </ul>
      <div class="navbar__actions">
        <a href="../../../app/Views/auth/Login.html" class="btn btn--ghost btn--sm">Log In</a>
        <a href="../../../app/Views/auth/Register.html" class="btn btn--primary btn--sm">Get Started</a>
      </div>
    </div>
  </nav>

  <!-- Main -->
  <main class="register-main">
    <div class="register-card">
      <h1 class="register-card__title">Create your account</h1>
      <p class="register-card__sub">Join the community of 50k+ elite creators and professionals.</p>

      <div class="register-stack">

        <!-- Username -->
        <div class="form-group">
          <label class="form-label" for="reg-username">Username</label>
          <div class="input-wrap">
            <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
            </svg>
            <input id="reg-username" class="form-input has-icon-left" type="text" placeholder="alex_creator" />
          </div>
        </div>

        <!-- Email -->
        <div class="form-group">
          <label class="form-label" for="reg-email">Email Address</label>
          <div class="input-wrap">
            <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
              <polyline points="22,6 12,13 2,6"/>
            </svg>
            <input id="reg-email" class="form-input has-icon-left" type="email" placeholder="alex@creativehub.com" />
          </div>
        </div>

        <!-- Password row -->
        <div class="form-row">
          <div class="form-group">
            <label class="form-label" for="reg-pass">Password</label>
            <div class="input-wrap">
              <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
              </svg>
              <input id="reg-pass" class="form-input has-icon-left" type="password" placeholder="••••••••" />
            </div>
          </div>
          <div class="form-group">
            <label class="form-label" for="reg-confirm">Confirm</label>
            <div class="input-wrap">
              <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/>
              </svg>
              <input id="reg-confirm" class="form-input has-icon-left" type="password" placeholder="••••••••" />
            </div>
          </div>
        </div>

        <!-- Terms checkbox -->
        <label class="form-checkbox">
          <input type="checkbox" />
          I agree to the <a href="#" style="margin:0 3px;">Terms of Service</a> and <a href="#" style="margin:0 3px;">Privacy Policy</a>.
        </label>

        <!-- Submit -->
        <button class="btn btn--primary btn--full btn--lg">
          Register Account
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
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0 0 24 12c0-6.63-5.37-12-12-12z"/></svg>
            GitHub
          </button>
        </div>

        <p class="register-footer-note">
          Already have an account? <a href="../../../app/Views/auth/Login.html">Log in</a>
        </p>
      </div>
    </div>

    <!-- Trust badges -->
    <div class="trust-badges">
      <div class="trust-badge">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
          <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
        </svg>
        Secure AES-256
      </div>
      <div class="trust-badge">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
          <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/>
          <polyline points="17 6 23 6 23 12"/>
        </svg>
        Auto-sync
      </div>
      <div class="trust-badge">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
          <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 1.18h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L7.91 9a16 16 0 0 0 6.08 6.08l1.17-1.17a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
        </svg>
        24/7 Support
      </div>
    </div>
  </main>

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