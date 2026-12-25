<?php $this->extend('layouts.main'); ?>

<?php $this->section('container_class'); ?>about-container<?php $this->endSection(); ?>

        <div class="about-content">
          <!-- Hero Section -->
          <section class="about-hero">
            <div class="about-hero-icon">
              <i class="fa-solid fa-users"></i>
            </div>
            <h1>About Vicinity</h1>
            <p class="about-tagline">Your Community, Connected</p>
            <p class="about-description">
              Vicinity is a hyperlocal community platform that helps neighbors
              connect, share information, discover local businesses, and
              participate in community events — all in one place.
            </p>
            <div class="about-version">
              <span>Version 2.4.0</span>
              <span>Released September 2026</span>
            </div>
          </section>

          <!-- Mission Section -->
          <section class="about-section">
            <h2>Our Mission</h2>
            <div class="mission-content">
              <p>
                We believe that strong communities are built on connection.
                Vicinity was created to bridge the gap between neighbors who
                live on the same street but have never met, between local
                business owners and the customers who need them, and between
                community organizers and the volunteers who want to help.
              </p>
              <p>
                Whether it's finding a trusted mechanic, joining a weekend
                running group, getting alerts about water supply interruptions,
                or organizing a neighborhood cleanup — Vicinity makes it
                effortless to stay informed and engaged with the place you call
                home.
              </p>
            </div>
          </section>

          <!-- Values Section -->
          <section class="about-section">
            <h2>Our Values</h2>
            <div class="values-grid">
              <article class="value-card">
                <div class="value-icon">
                  <i class="fa-solid fa-handshake"></i>
                </div>
                <h3>Trust First</h3>
                <p>
                  Verified profiles, community moderation, and transparent
                  reviews build trust between neighbors.
                </p>
              </article>
              <article class="value-card">
                <div class="value-icon">
                  <i class="fa-solid fa-location-dot"></i>
                </div>
                <h3>Hyperlocal Focus</h3>
                <p>
                  Content is organized by LGA and neighborhood — you only see
                  what's relevant to your area.
                </p>
              </article>
              <article class="value-card">
                <div class="value-icon">
                  <i class="fa-solid fa-users"></i>
                </div>
                <h3>Community Owned</h3>
                <p>
                  Groups are created and managed by residents. Vicinity provides
                  the tools, you provide the community.
                </p>
              </article>
              <article class="value-card">
                <div class="value-icon">
                  <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h3>Safety & Privacy</h3>
                <p>
                  Granular privacy controls, secure messaging, and proactive
                  safety features protect every member.
                </p>
              </article>
              <article class="value-card">
                <div class="value-icon">
                  <i class="fa-solid fa-seedling"></i>
                </div>
                <h3>Local Economy</h3>
                <p>
                  Supporting neighborhood businesses keeps money circulating in
                  the community.
                </p>
              </article>
              <article class="value-card">
                <div class="value-icon">
                  <i class="fa-solid fa-globe"></i>
                </div>
                <h3>Inclusive by Design</h3>
                <p>
                  Multi-language support, accessibility features, and low-data
                  mode ensure everyone can participate.
                </p>
              </article>
            </div>
          </section>

          <!-- Features Section -->
          <section class="about-section">
            <h2>Key Features</h2>
            <div class="features-grid">
              <article class="feature-card">
                <div class="feature-icon">
                  <i class="fa-solid fa-newspaper"></i>
                </div>
                <h3>Community Feed</h3>
                <p>
                  Real-time posts from your neighbors — announcements,
                  recommendations, lost & found, discussions.
                </p>
              </article>
              <article class="feature-card">
                <div class="feature-icon">
                  <i class="fa-solid fa-people-roof"></i>
                </div>
                <h3>Groups & Communities</h3>
                <p>
                  Join or create groups for security watches, hobbies, markets,
                  faith groups, and more.
                </p>
              </article>
              <article class="feature-card">
                <div class="feature-icon">
                  <i class="fa-solid fa-calendar-days"></i>
                </div>
                <h3>Local Events</h3>
                <p>
                  Discover and RSVP to neighborhood events — markets, festivals,
                  workshops, cleanups, meetings.
                </p>
              </article>
              <article class="feature-card">
                <div class="feature-icon">
                  <i class="fa-solid fa-store"></i>
                </div>
                <h3>Business Directory</h3>
                <p>
                  Verified local businesses with reviews, hours, photos, and
                  direct contact options.
                </p>
              </article>
              <article class="feature-card">
                <div class="feature-icon">
                  <i class="fa-solid fa-bookmark"></i>
                </div>
                <h3>Save for Later</h3>
                <p>
                  Bookmark posts, businesses, and events to revisit anytime from
                  your Saved page.
                </p>
              </article>
              <article class="feature-card">
                <div class="feature-icon">
                  <i class="fa-solid fa-bell"></i>
                </div>
                <h3>Smart Notifications</h3>
                <p>
                  Customizable alerts for posts, events, security updates, and
                  group activity.
                </p>
              </article>
            </div>
          </section>

          <!-- Stats Section (LIVE from DB) -->
          <?php $liveStats = $stats ?? ['users' => 0, 'communities' => 0, 'businesses' => 0, 'events' => 0, 'posts' => 0, 'store_items' => 0]; ?>
          <section class="about-section stats-section">
            <div style="display:flex;align-items:center;justify-content:center;gap:8px;margin-bottom:14px;font-size:12px;font-weight:700;color:var(--accent);">
              <span style="width:8px;height:8px;border-radius:50%;background:#22c55e;display:inline-block;"></span>
              <span>LIVE COMMUNITY STATS</span>
            </div>
            <div class="stats-grid" id="liveAboutStats">
              <div class="stat-item">
                <span class="stat-number" data-stat="users"><?= number_format((int) $liveStats['users']) ?></span>
                <span class="stat-label">Registered Neighbors</span>
              </div>
              <div class="stat-item">
                <span class="stat-number" data-stat="communities"><?= number_format((int) $liveStats['communities']) ?></span>
                <span class="stat-label">Community Groups</span>
              </div>
              <div class="stat-item">
                <span class="stat-number" data-stat="businesses"><?= number_format((int) $liveStats['businesses']) ?></span>
                <span class="stat-label">Local Businesses</span>
              </div>
              <div class="stat-item">
                <span class="stat-number" data-stat="events"><?= number_format((int) $liveStats['events']) ?></span>
                <span class="stat-label">Events Hosted</span>
              </div>
              <div class="stat-item">
                <span class="stat-number" data-stat="posts"><?= number_format((int) $liveStats['posts']) ?></span>
                <span class="stat-label">Community Posts</span>
              </div>
              <div class="stat-item">
                <span class="stat-number" data-stat="store_items"><?= number_format((int) $liveStats['store_items']) ?></span>
                <span class="stat-label">Store Listings</span>
              </div>
            </div>
          </section>

          <!-- Team/Credits Section -->
          <section class="about-section">
            <h2>Built With Care</h2>
            <div class="credits-content">
              <p>
                Vicinity is developed by a passionate team dedicated to
                strengthening local communities across Nigeria.
              </p>
            </div>
          </section>

          <!-- Legal Links -->
          <section class="about-section legal-links">
            <h2>Legal & Support</h2>
            <div class="legal-grid">
              <a href="/terms" class="legal-card">
                <i class="fa-solid fa-file-contract"></i>
                <div>
                  <h4>Terms of Service</h4>
                  <p>Guidelines for using Vicinity</p>
                </div>
              </a>
              <a href="/privacy" class="legal-card">
                <i class="fa-solid fa-user-shield"></i>
                <div>
                  <h4>Privacy Policy</h4>
                  <p>How we protect your data</p>
                </div>
              </a>
              <a href="/guidelines" class="legal-card">
                <i class="fa-solid fa-gavel"></i>
                <div>
                  <h4>Community Guidelines</h4>
                  <p>Rules for respectful interaction</p>
                </div>
              </a>
              <a href="/help" class="legal-card">
                <i class="fa-solid fa-circle-question"></i>
                <div>
                  <h4>Help Center</h4>
                  <p>FAQs and troubleshooting</p>
                </div>
              </a>
              <a href="/contact" class="legal-card">
                <i class="fa-solid fa-envelope"></i>
                <div>
                  <h4>Contact Us</h4>
                  <p>Get in touch with our team</p>
                </div>
              </a>
              <a href="/report-bug" class="legal-card">
                <i class="fa-solid fa-bug"></i>
                <div>
                  <h4>Report a Bug</h4>
                  <p>Help us improve Vicinity</p>
                </div>
              </a>
            </div>
          </section>

          <!-- Footer Note -->
          <section class="about-footer">
            <p>&copy; 2026 Vicinity. All rights reserved.</p>
            <p>
              Made with
              <i class="fa-solid fa-heart" style="color: #c0392b"></i> for
              communities across Nigeria
            </p>
          </section>
        </div>

<?php $this->section('scripts'); ?>
<script>
  (function () {
    async function refreshStats() {
      try {
        const res = await fetch("/api/stats/live");
        const data = await res.json();
        if (!res.ok || !data.ok) return;
        document.querySelectorAll("#liveAboutStats [data-stat]").forEach((el) => {
          const key = el.getAttribute("data-stat");
          if (key && typeof data[key] === "number") {
            el.textContent = data[key].toLocaleString();
          }
        });
      } catch (e) {}
    }
    setInterval(refreshStats, 15000);
  })();
</script>
<?php $this->endSection(); ?>
