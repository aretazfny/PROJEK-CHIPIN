<?php
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CreativeHub — Account Settings</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../../../public/css/Style.css" />
  <style>
    .settings-layout {
      display: grid;
      grid-template-columns: 320px 1fr;
      gap: var(--space-6);
      align-items: start;
    }

    .settings-photo-card {
      background: white;
      border: 1px solid var(--color-border);
      border-radius: var(--radius-xl);
      overflow: hidden;
    }

    .settings-section {
      background: white;
      border: 1px solid var(--color-border);
      border-radius: var(--radius-xl);
      padding: var(--space-6);
      margin-bottom: var(--space-5);
    }

    .settings-section:last-of-type { margin-bottom: 0; }

    .form-grid-2 {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: var(--space-4);
    }

    .form-grid-full { grid-column: 1 / -1; }

    .settings-actions {
      display: flex;
      align-items: center;
      justify-content: flex-end;
      gap: var(--space-3);
      padding-top: var(--space-6);
      border-top: 1px solid var(--color-border);
      margin-top: var(--space-6);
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
      <ul class="navbar__nav">
        <li><a href="../../../app/Views/wallet/Wallet.html">Dashboard</a></li>
        <li><a href="#">Marketplace</a></li>
        <li><a href="#">Community</a></li>
      </ul>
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
        <span class="badge-verified">Verified</span>
      </div>
      <ul class="sidebar__nav">
        <li>
          <a href="../../../app/Views/dashboard/Creator Dashboar.html">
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
          <a href="../../../app/Views/profile/User Profile.html" class="active">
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
      <div class="page-header">
        <h1 class="page-header__title">Account Settings</h1>
        <p class="page-header__subtitle">Manage your creative profile, security preferences, and global configurations.</p>
      </div>

      <div class="settings-layout">

        <!-- Left: Photo card -->
        <div class="settings-photo-card">
          <div class="profile-photo">
            <div class="profile-photo__img">
              <div style="width:100%;height:100%;background:linear-gradient(135deg,#c8d4e0,#a0b4c8);display:flex;align-items:center;justify-content:center;font-size:40px;font-weight:800;color:#57606a;">A</div>
            </div>
            <div class="profile-photo__name">Alex Creator</div>
            <div class="profile-photo__email">alex.design@creativehub.com</div>
            <div class="profile-photo__btns">
              <button class="btn btn--primary btn--full">Upload New Photo</button>
              <button class="btn btn--outline btn--full">Remove Photo</button>
            </div>
            <div class="profile-photo__meta">
              <div class="profile-photo__meta-row">
                <span>Member since</span>
                <span>Jan 2024</span>
              </div>
              <div class="profile-photo__meta-row">
                <span>Profile completion</span>
                <span style="color:var(--color-accent);font-weight:700;">85%</span>
              </div>
              <div class="progress-bar">
                <div class="progress-bar__fill" style="width:85%;"></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Right: Forms -->
        <div>
          <!-- Profile Details -->
          <div class="settings-section">
            <h2 class="section-heading">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
              Profile Details
            </h2>
            <div class="form-grid-2">
              <div class="form-group">
                <label class="form-label" for="p-username">Username</label>
                <input id="p-username" class="form-input" type="text" value="alex_creator_99" />
              </div>
              <div class="form-group">
                <label class="form-label" for="p-display">Public Display Name</label>
                <input id="p-display" class="form-input" type="text" value="Alex Creator" />
              </div>
              <div class="form-group form-grid-full">
                <label class="form-label" for="p-email">Email Address</label>
                <input id="p-email" class="form-input" type="email" value="alex.design@creativehub.com" />
              </div>
              <div class="form-group form-grid-full">
                <label class="form-label" for="p-tz">Timezone</label>
                <select id="p-tz" class="form-input">
                  <option selected>Eastern Standard Time (EST) - New York</option>
                  <option>Pacific Standard Time (PST) - Los Angeles</option>
                  <option>Western Indonesia Time (WIB) - Jakarta</option>
                  <option>Coordinated Universal Time (UTC)</option>
                </select>
              </div>
            </div>
          </div>

          <!-- Security & Password -->
          <div class="settings-section">
            <h2 class="section-heading">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
              Security &amp; Password
            </h2>
            <div style="display:flex;flex-direction:column;gap:var(--space-4);">
              <div class="form-group">
                <label class="form-label" for="p-curpass">Current Password</label>
                <input id="p-curpass" class="form-input" type="password" value="currentpassword" />
              </div>
              <div class="form-grid-2">
                <div class="form-group">
                  <label class="form-label" for="p-newpass">New Password</label>
                  <input id="p-newpass" class="form-input" type="password" placeholder="Min. 8 characters" />
                </div>
                <div class="form-group">
                  <label class="form-label" for="p-confpass">Confirm New Password</label>
                  <input id="p-confpass" class="form-input" type="password" placeholder="Repeat new password" />
                </div>
              </div>

              <!-- 2FA Row -->
              <div class="twofa-row">
                <div>
                  <div class="twofa-row__title">Two-Factor Authentication</div>
                  <div class="twofa-row__desc">Add an extra layer of security to your creative account.</div>
                </div>
                <button class="btn btn--outline btn--sm">Enable 2FA</button>
              </div>
            </div>
          </div>

          <!-- Save / Discard -->
          <div class="settings-actions">
            <button class="btn btn--ghost">Discard Changes</button>
            <button class="btn btn--accent">Save Profile Settings</button>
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