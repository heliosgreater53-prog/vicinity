<?php $this->extend('layouts.main'); ?>

<?php $this->section('container_class'); ?>about-container<?php $this->endSection(); ?>

<?php $this->section('styles'); ?>
<style>
  .legal-doc-wrap {
    max-width: 820px;
    margin: 0 auto;
    padding: 20px 10px 40px;
  }
  .legal-doc-hero {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r-2xl);
    padding: 28px 30px;
    margin-bottom: 20px;
    box-shadow: var(--shadow-sm);
  }
  .legal-doc-icon {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    background: var(--accent-light);
    color: var(--accent);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    margin-bottom: 12px;
  }
  .legal-doc-body {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r-2xl);
    padding: 26px 30px;
    box-shadow: var(--shadow-sm);
    color: var(--text-2);
    line-height: 1.75;
  }
  .legal-doc-body h2 {
    color: var(--text-1);
    font-size: 1.15rem;
    margin: 22px 0 8px;
  }
  .legal-doc-body h2:first-child { margin-top: 0; }
  .legal-doc-body ul { margin: 8px 0 12px 20px; }
  .legal-doc-nav {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 16px;
  }
  .legal-doc-pill {
    padding: 6px 13px;
    border-radius: var(--r-full);
    border: 1px solid var(--border);
    background: var(--surface-2);
    color: var(--text-2);
    font-size: 12.5px;
    font-weight: 600;
    text-decoration: none;
  }
  .legal-doc-pill.active, .legal-doc-pill:hover {
    background: var(--accent);
    border-color: var(--accent);
    color: #fff;
  }
</style>
<?php $this->endSection(); ?>

<div class="legal-doc-wrap">
  <div class="legal-doc-hero">
    <div class="legal-doc-icon"><i class="fa-solid <?= e($icon ?? 'fa-file-contract') ?>"></i></div>
    <h1 style="margin:0 0 6px;color:var(--text-1);"><?= e($heading ?? 'Legal') ?></h1>
    <p style="margin:0;color:var(--text-2);"><?= e($subtitle ?? '') ?></p>
    <p style="margin:10px 0 0;font-size:12px;color:var(--text-3);">Last updated: <?= e($updated ?? 'December 25, 2026') ?></p>
    <div class="legal-doc-nav">
      <a href="/terms" class="legal-doc-pill<?= ($pageKey ?? '') === 'terms' ? ' active' : '' ?>">Terms of Service</a>
      <a href="/privacy" class="legal-doc-pill<?= ($pageKey ?? '') === 'privacy' ? ' active' : '' ?>">Privacy Policy</a>
      <a href="/guidelines" class="legal-doc-pill<?= ($pageKey ?? '') === 'guidelines' ? ' active' : '' ?>">Community Guidelines</a>
      <a href="/help" class="legal-doc-pill">Help Center</a>
      <a href="/contact" class="legal-doc-pill">Contact Us</a>
    </div>
  </div>

  <div class="legal-doc-body">
    <?php if (($pageKey ?? '') === 'terms'): ?>
      <h2>1. Welcome to Vicinity</h2>
      <p>Vicinity connects neighbors, local businesses, community groups, events, and peer-to-peer listings in the Vicinity Store. By accessing or using Vicinity, you agree to abide by these terms and our Community Guidelines.</p>
      <h2>2. Your Account &amp; Responsibility</h2>
      <ul>
        <li>Provide accurate profile details and represent your neighborhood honestly.</li>
        <li>You are responsible for the posts, polls, reviews, Store listings, events, and messages published from your account.</li>
        <li>Do not impersonate neighbors, businesses, or emergency officials.</li>
      </ul>
      <h2>3. Vicinity Store &amp; Local Transactions</h2>
      <p>Vicinity Store helps neighbors buy, sell, swap, and give away items directly. Transactions happen between neighbors; please inspect items in person and meet in safe, well-lit public areas.</p>
      <h2>4. Reviews &amp; Verification</h2>
      <p>Reviews should reflect genuine experiences. Verified badges represent confirmed identity or business ownership submitted through our Verification Center and may be revoked if information becomes inaccurate or abused.</p>
      <h2>5. Content Moderation &amp; Availability</h2>
      <p>We reserve the right to remove content that violates these terms or harms community safety. Features may evolve over time to better serve your neighborhood.</p>
    <?php elseif (($pageKey ?? '') === 'privacy'): ?>
      <h2>1. Information You Share</h2>
      <p>We store the information you choose to provide: profile name, handle, neighborhood/LGA, posts, comments, polls, reviews, Store items, events, utility status reports, and messages.</p>
      <h2>2. Visibility Controls</h2>
      <p>Your <a href="/settings#privacy" style="color:var(--accent);font-weight:600;">Privacy Settings</a> let you decide who can see your email, phone number, online status, and blocked users list, as well as export or delete your account anytime.</p>
      <h2>3. How We Use Your Data</h2>
      <ul>
        <li>To personalize your local feed, Store listings, Community Pulse alerts, and events.</li>
        <li>To deliver real-time notifications for replies, friend requests, reviews, and group invites.</li>
        <li>To maintain trust and safety across communities.</li>
      </ul>
      <h2>4. Anonymous Posts</h2>
      <p>When you publish an anonymous post, your name and handle are hidden from neighbors across the feed and search results.</p>
      <h2>5. Questions or Data Requests</h2>
      <p>Reach out anytime via our <a href="/contact" style="color:var(--accent);font-weight:600;">Contact Us</a> page.</p>
    <?php else: ?>
      <h2>1. Be a Good Neighbor</h2>
      <p>Treat everyone with respect—even when you disagree. Constructive feedback helps neighborhoods thrive; personal attacks, harassment, and discrimination do not.</p>
      <h2>2. Keep It Local &amp; Honest</h2>
      <ul>
        <li>Share accurate alerts on Community Pulse—only mark an issue resolved once it actually is.</li>
        <li>Write honest, firsthand business reviews.</li>
        <li>Use clear photos and fair descriptions in the Vicinity Store.</li>
      </ul>
      <h2>3. Respect Privacy &amp; Safety</h2>
      <p>Do not post another neighbor's private phone number, home address, or photos without consent. Report suspicious or harmful content using the post menu's <strong>Report</strong> option.</p>
      <h2>4. Zero Tolerance for Scams &amp; Spam</h2>
      <p>Fraudulent listings, repetitive promotional spam, and misleading links will be removed to protect the neighborhood.</p>
    <?php endif; ?>
  </div>
</div>
