<?php
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CreativeHub — Unleash Your Creative Potential</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../../../public/css/Style.css" />
  <style>
    /* Page-specific tweaks */
    .landing-navbar {
      background: var(--color-bg-dark);
      border-bottom: 1px solid rgba(255,255,255,0.08);
      height: 52px;
    }
    .landing-navbar .navbar__inner { justify-content: space-between; }
    .dashboard-preview {
      width: 100%;
      max-width: 720px;
      margin: var(--space-12) auto 0;
      background: var(--color-bg-dark-2);
      border: 1px solid rgba(255,255,255,0.1);
      border-radius: var(--radius-xl);
      overflow: hidden;
      box-shadow: 0 32px 64px rgba(0,0,0,.5);
    }
    .dashboard-preview img { width: 100%; display: block; opacity: 0.9; }
    .dashboard-preview-placeholder {
      width: 100%;
      aspect-ratio: 16/10;
      background: linear-gradient(135deg, #1a2030 0%, #0d1420 100%);
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .features-section .features-grid { grid-template-columns: repeat(3,1fr); }
    .tools-section {
      padding: var(--space-16) 0;
      background: var(--color-bg-white);
    }
    .tools-section .tools-grid { grid-template-columns: 1fr 1fr; margin-top: var(--space-8); }
    .bottom-cards {
      display: flex;
      flex-direction: column;
      gap: var(--space-3);
      margin-top: var(--space-8);
    }
    .how-layout {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: var(--space-16);
      align-items: start;
    }
    .creators-section .section-title { font-size: var(--text-2xl); }
    .testimonials-section .testimonials-list { max-width: 100%; }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar landing-navbar">
    <div class="navbar__inner">
      <a class="navbar__brand" href="../../../app/Views/wallet/Landing.html">
        <div class="navbar__brand-icon">
          <span></span><span></span><span></span><span></span>
        </div>
        CreativeHub
      </a>
      <ul class="navbar__nav" style="margin-left:0;">
        <li><a href="#">Features</a></li>
        <li><a href="#">Pricing</a></li>
        <li><a href="#">Creators</a></li>
        <li><a href="#">Support</a></li>
        <li><a href="#">Privacy</a></li>
      </ul>
    </div>
  </nav>

  <!-- Hero -->
  <section class="hero-section">
    <div class="container--md" style="text-align:center;">
      <span class="hero-eyebrow">Platform for Visionaries</span>
      <h1 class="hero-title">Unleash Your Creative Potential</h1>
      <p class="hero-subtitle">The all-in-one platform for creators to build, grow, and monetize their work.</p>
      <a href="../../../app/Views/auth/Register.html" class="btn btn--accent btn--lg">Get Started for Free</a>

      <div class="stats-row" style="margin-top: var(--space-10);">
        <div class="stats-row__item">
          <div class="stats-row__value">10k+</div>
          <div class="stats-row__label">Creators</div>
        </div>
        <div class="stats-row__divider"></div>
        <div class="stats-row__item">
          <div class="stats-row__value">500k+</div>
          <div class="stats-row__label">Fans</div>
        </div>
        <div class="stats-row__divider"></div>
        <div class="stats-row__item">
          <div class="stats-row__value">99%</div>
          <div class="stats-row__label">Success</div>
        </div>
      </div>

      <!-- Dashboard Preview Placeholder -->
      <div class="dashboard-preview">
        <div class="dashboard-preview-placeholder">
          <svg width="80" height="80" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="8" y="8" width="28" height="28" rx="4" fill="rgba(255,255,255,0.08)"/>
            <rect x="44" y="8" width="28" height="28" rx="4" fill="rgba(255,255,255,0.08)"/>
            <rect x="8" y="44" width="28" height="28" rx="4" fill="rgba(255,255,255,0.08)"/>
            <rect x="44" y="44" width="28" height="28" rx="4" fill="rgba(26,127,100,0.4)"/>
          </svg>
        </div>
      </div>
    </div>
  </section>

  <!-- Core Benefits -->
  <section class="features-section">
    <div class="container">
      <p class="section-eyebrow">Core Benefits</p>
      <h2 class="section-title">Everything you need to succeed<br>in the digital economy.</h2>

      <div class="features-grid">
        <div class="feature-card">
          <div class="feature-card__icon">⚡</div>
          <h3 class="feature-card__title">Empower</h3>
          <p class="feature-card__desc">Direct-to-fan monetization tools that bypass traditional gatekeepers.</p>
        </div>
        <div class="feature-card">
          <div class="feature-card__icon">📈</div>
          <h3 class="feature-card__title">Scale</h3>
          <p class="feature-card__desc">Advanced algorithms designed to help your content reach the right audience.</p>
        </div>
        <div class="feature-card">
          <div class="feature-card__icon">🤝</div>
          <h3 class="feature-card__title">Connect</h3>
          <p class="feature-card__desc">Build meaningful relationships with your core community worldwide.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Professional Tools -->
  <section class="tools-section">
    <div class="container">
      <p class="section-eyebrow">Professional Tools</p>

      <div class="tools-grid">
        <div class="tool-card">
          <div class="tool-card__icon">📊</div>
          <span class="tool-card__name">Analytics</span>
        </div>
        <div class="tool-card">
          <div class="tool-card__icon">💰</div>
          <span class="tool-card__name">Monetization</span>
        </div>
        <div class="tool-card">
          <div class="tool-card__icon">🔗</div>
          <span class="tool-card__name">Networking</span>
        </div>
        <div class="tool-card">
          <div class="tool-card__icon">🛠</div>
          <span class="tool-card__name">Tools</span>
        </div>
      </div>

      <div class="bottom-cards">
        <div class="reach-card">
          <div class="reach-card__icon">🌐</div>
          <div>
            <div class="reach-card__title">Global Reach</div>
            <div class="reach-card__desc">Expand across 150+ countries effortlessly.</div>
          </div>
        </div>
        <div class="reach-card">
          <div class="reach-card__icon">🎧</div>
          <div>
            <div class="reach-card__title">24/7 Support</div>
            <div class="reach-card__desc">Expert guidance at every step.</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- How it Works -->
  <section class="how-section">
    <div class="container">
      <div class="how-layout">
        <div>
          <p class="section-eyebrow">How it Works</p>
          <div class="how-steps">
            <div class="how-step">
              <div class="how-step__num">1</div>
              <div>
                <div class="how-step__title">Join</div>
                <div class="how-step__desc">Sign up in seconds and customize your creator profile.</div>
              </div>
            </div>
            <div class="how-step">
              <div class="how-step__num">2</div>
              <div>
                <div class="how-step__title">Create</div>
                <div class="how-step__desc">Upload your work using our powerful publishing tools.</div>
              </div>
            </div>
            <div class="how-step">
              <div class="how-step__num">3</div>
              <div>
                <div class="how-step__title">Earn</div>
                <div class="how-step__desc">Collect payments directly from your global fan base.</div>
              </div>
            </div>
          </div>
        </div>
        <!-- Creator Spotlight -->
        <div>
          <p class="section-eyebrow">Creator Spotlight</p>
          <p class="section-subtitle" style="margin-bottom:var(--space-6);">Meet the visionaries building on CreativeHub.</p>
          <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:var(--space-4);">
            <div class="creator-card">
              <div class="creator-card__img" style="aspect-ratio:1;background:#c8d4e0;"></div>
              <div class="creator-card__info">
                <div class="creator-card__name">Marcus Chen</div>
                <div class="creator-card__role">Digital Artist</div>
              </div>
            </div>
            <div class="creator-card">
              <div class="creator-card__img" style="aspect-ratio:1;background:#d4b8a0;"></div>
              <div class="creator-card__info">
                <div class="creator-card__name">Elena Rodriguez</div>
                <div class="creator-card__role">Podcaster</div>
              </div>
            </div>
            <div class="creator-card">
              <div class="creator-card__img" style="aspect-ratio:1;background:#b8c8d4;"></div>
              <div class="creator-card__info">
                <div class="creator-card__name">Jameson Smith</div>
                <div class="creator-card__role">UX Designer</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Testimonials -->
  <section class="testimonials-section">
    <div class="container--md">
      <p class="section-eyebrow">What Our Creators Say</p>
      <div class="testimonials-list">
        <div class="testimonial">
          <p class="testimonial__quote">"This platform changed my career. I went from struggling to find clients to a fully sustainable subscription model in months."</p>
          <div class="testimonial__author">
            <div class="testimonial__avatar"></div>
            <div>
              <div class="testimonial__name">Sarah Jennins, Illustrator</div>
            </div>
          </div>
        </div>
        <div class="testimonial">
          <p class="testimonial__quote">"The analytics tools are better than anything else I've used. I finally understand what my fans actually want."</p>
          <div class="testimonial__author">
            <div class="testimonial__avatar"></div>
            <div>
              <div class="testimonial__name">David Ye, Musician</div>
            </div>
          </div>
        </div>
        <div class="testimonial">
          <p class="testimonial__quote">"The global payout system is seamless. I can receive money from my fans in Europe and Asia without any hassle."</p>
          <div class="testimonial__author">
            <div class="testimonial__avatar"></div>
            <div>
              <div class="testimonial__name">Naima Shafer, Writer</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="cta-section">
    <div class="container--narrow" style="text-align:center;">
      <h2 class="hero-title" style="font-size:var(--text-4xl);">Ready to Start?</h2>
      <p style="color:rgba(255,255,255,.65);margin-bottom:var(--space-8);">Join thousands of creators who are already growing their business on CreativeHub.</p>
      <a href="../../../app/Views/auth/Register.html" class="btn btn--accent btn--lg">Sign Up Now</a>
    </div>
  </section>

  <!-- Footer -->
  <footer class="landing-footer">
    <div class="landing-footer__inner">
      <div class="landing-footer__brand">
        <div class="navbar__brand-icon" style="width:18px;height:18px;">
          <span style="background:white;border-radius:2px;"></span>
          <span style="background:white;border-radius:2px;"></span>
          <span style="background:white;border-radius:2px;"></span>
          <span style="background:white;border-radius:2px;"></span>
        </div>
        CreativeHub
      </div>
      <div class="landing-footer__copy">© 2024 CreativeHub. All rights reserved.</div>
      <ul class="landing-footer__links">
        <li><a href="#">Features</a></li>
        <li><a href="#">Pricing</a></li>
        <li><a href="#">Creators</a></li>
        <li><a href="#">Support</a></li>
        <li><a href="#">Privacy</a></li>
      </ul>
    </div>
  </footer>

</body>
</html>