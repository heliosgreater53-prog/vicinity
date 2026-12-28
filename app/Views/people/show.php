<?php $this->extend('layouts.main'); ?>

<?php $this->section('container_class'); ?>profile-container<?php $this->endSection(); ?>

<?php
  $profile       = $profile ?? [];
  $badges        = $badges ?? [];
  $storeListings = $storeListings ?? [];
  $giveawayWins  = $giveawayWins ?? [];
  $businesses    = $businesses ?? [];
  $hostedEvents  = $hostedEvents ?? [];
  $communities   = $communities ?? [];
  $targetFriends = $targetFriends ?? [];
  $today         = $today ?? date('Y-m-d');
  $targetId      = (int) ($profile['id'] ?? 0);
  $isSelf        = !empty($profile['is_self']);
?>

<?php $this->section('styles'); ?>
<style>
  .profile-container {
    flex: 1;
    min-width: 0;
  }
  .profile-content {
    max-width: 1080px;
    margin: 0 auto;
    padding: 22px 20px 64px;
  }
  .profile-back-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 16px;
  }
  .profile-back-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--text-2);
    text-decoration: none;
    font-size: 13.5px;
    font-weight: 600;
    padding: 6px 12px;
    border-radius: 999px;
    background: var(--surface);
    border: 1px solid var(--border-light);
    transition: all 0.16s ease;
  }
  .profile-back-link:hover {
    color: var(--accent);
    border-color: var(--accent);
  }

  /* Hero Card */
  .profile-hero-card {
    background: var(--surface);
    border: 1.5px solid var(--border-light);
    border-radius: var(--r-xl, 18px);
    overflow: hidden;
    box-shadow: var(--shadow-sm);
    margin-bottom: 22px;
  }
  .profile-hero-banner {
    height: 112px;
    background: linear-gradient(135deg, rgba(54, 160, 54, 0.22), rgba(43, 122, 120, 0.18) 55%, rgba(224, 122, 95, 0.14));
    border-bottom: 1px solid var(--border-light);
  }
  .profile-hero-body {
    padding: 0 24px 22px;
  }
  .profile-hero-top {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin-top: -42px;
    margin-bottom: 16px;
  }
  .profile-identity-wrap {
    display: flex;
    align-items: flex-end;
    gap: 16px;
    min-width: 0;
  }
  .profile-avatar-lg-wrap {
    position: relative;
    width: 88px;
    height: 88px;
    flex-shrink: 0;
  }
  .profile-avatar-lg {
    width: 88px;
    height: 88px;
    border-radius: 50%;
    border: 4px solid var(--surface);
    background: linear-gradient(135deg, var(--accent-light), var(--accent-muted));
    color: var(--accent-dark);
    font-size: 28px;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    box-shadow: var(--shadow-md);
  }
  .profile-avatar-lg img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }
  .profile-status-dot-lg {
    position: absolute;
    bottom: 4px;
    right: 4px;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    border: 3px solid var(--surface);
    background: #9ca3af;
  }
  .profile-status-dot-lg.online {
    background: #22c55e;
  }
  .profile-title-col {
    padding-top: 44px;
    min-width: 0;
  }
  .profile-name-row {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
  }
  .profile-name-row h1 {
    margin: 0;
    font-size: 24px;
    font-weight: 800;
    color: var(--text-1);
    line-height: 1.2;
  }
  .profile-handle {
    font-size: 14px;
    font-weight: 600;
    color: var(--text-3);
  }
  .profile-presence-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 12px;
    font-weight: 600;
    padding: 3px 9px;
    border-radius: 999px;
    background: var(--surface-2);
    color: var(--text-3);
  }
  .profile-presence-pill.online {
    background: rgba(34, 197, 94, 0.14);
    color: #22c55e;
  }
  .profile-actions-bar {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    padding-top: 8px;
  }
  .btn-prof {
    padding: 8px 16px;
    border-radius: 999px;
    border: 1.5px solid var(--border);
    background: var(--surface-2);
    color: var(--text-1);
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    text-decoration: none;
    font-family: inherit;
    transition: all 0.16s ease;
  }
  .btn-prof:disabled {
    opacity: 0.6;
    cursor: wait;
  }
  .btn-prof-primary {
    background: var(--accent);
    border-color: var(--accent);
    color: #fff;
  }
  .btn-prof-primary:hover:not(:disabled) {
    background: var(--accent-dark);
    border-color: var(--accent-dark);
  }
  .btn-prof-subtle:hover:not(:disabled) {
    border-color: var(--accent);
    color: var(--accent);
  }
  .btn-prof-danger {
    background: transparent;
    border-color: rgba(239, 68, 68, 0.35);
    color: #ef4444;
  }
  .btn-prof-danger:hover:not(:disabled) {
    background: rgba(239, 68, 68, 0.1);
    border-color: #ef4444;
  }

  .profile-bio {
    margin: 0 0 14px;
    font-size: 14.5px;
    line-height: 1.55;
    color: var(--text-2);
    max-width: 720px;
  }
  .profile-bio-muted {
    color: var(--text-3);
    font-style: italic;
    font-size: 13.5px;
  }
  .profile-meta-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 10px 18px;
    font-size: 13px;
    color: var(--text-2);
    margin-bottom: 16px;
  }
  .profile-meta-item {
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }
  .profile-meta-item i {
    color: var(--accent);
  }
  .profile-mutual-summary {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 3px 10px;
    border-radius: 999px;
    background: var(--accent-light);
    color: var(--accent-dark);
    font-weight: 700;
    font-size: 12px;
  }
  .profile-stats-strip {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 10px;
    padding-top: 14px;
    border-top: 1px solid var(--border-light);
  }
  .profile-stat-box {
    background: var(--surface-2);
    border: 1px solid var(--border-light);
    border-radius: 12px;
    padding: 10px 12px;
    text-align: center;
  }
  .profile-stat-num {
    display: block;
    font-size: 18px;
    font-weight: 800;
    color: var(--text-1);
    line-height: 1.2;
  }
  .profile-stat-lbl {
    font-size: 11.5px;
    color: var(--text-3);
    font-weight: 600;
  }

  /* Two-Column Content Grid */
  .profile-sections-grid {
    display: grid;
    grid-template-columns: 1.25fr 0.95fr;
    gap: 20px;
    align-items: start;
  }
  .profile-col {
    display: flex;
    flex-direction: column;
    gap: 20px;
  }
  .profile-section-card {
    background: var(--surface);
    border: 1.5px solid var(--border-light);
    border-radius: var(--r-xl, 16px);
    overflow: hidden;
    box-shadow: var(--shadow-sm);
  }
  .profile-section-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 18px;
    border-bottom: 1px solid var(--border-light);
  }
  .profile-section-head h2 {
    margin: 0;
    font-size: 15px;
    font-weight: 700;
    color: var(--text-1);
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .profile-section-head h2 i {
    color: var(--accent);
  }
  .profile-section-count {
    font-size: 12px;
    font-weight: 700;
    padding: 2px 9px;
    border-radius: 999px;
    background: var(--surface-2);
    color: var(--text-2);
    border: 1px solid var(--border-light);
  }

  /* Subtle Empty Row */
  .profile-empty-subtle {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 16px 18px;
    color: var(--text-3);
    font-size: 13.5px;
  }
  .profile-empty-subtle i {
    opacity: 0.7;
    font-size: 14px;
  }

  /* List Rows inside Sections */
  .profile-entity-list {
    display: flex;
    flex-direction: column;
  }
  .profile-entity-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 13px 18px;
    border-bottom: 1px solid var(--border-light);
    text-decoration: none;
    color: inherit;
    transition: background 0.15s ease;
  }
  .profile-entity-row:last-child {
    border-bottom: none;
  }
  a.profile-entity-row:hover {
    background: var(--surface-2);
  }
  .profile-entity-left {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
    flex: 1;
  }
  .profile-entity-thumb {
    width: 46px;
    height: 46px;
    border-radius: 11px;
    overflow: hidden;
    background: var(--surface-2);
    border: 1px solid var(--border-light);
    flex-shrink: 0;
  }
  .profile-entity-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }
  .profile-entity-info {
    min-width: 0;
    flex: 1;
  }
  .profile-entity-title {
    font-size: 14px;
    font-weight: 700;
    color: var(--text-1);
    display: flex;
    align-items: center;
    gap: 7px;
    flex-wrap: wrap;
  }
  .profile-entity-sub {
    font-size: 12.5px;
    color: var(--text-3);
    margin-top: 2px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .profile-chip {
    font-size: 11px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 999px;
    background: var(--surface-2);
    border: 1px solid var(--border-light);
    color: var(--text-2);
    white-space: nowrap;
  }
  .profile-chip.accent {
    background: var(--accent-light);
    border-color: transparent;
    color: var(--accent-dark);
  }
  .profile-chip.mutual-friend-badge {
    background: rgba(54, 160, 54, 0.16);
    border-color: rgba(54, 160, 54, 0.35);
    color: var(--accent-dark);
  }
  .profile-friend-link {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 0;
    flex: 1;
    text-decoration: none;
    color: inherit;
  }
  .profile-friend-link:hover .profile-friend-name {
    color: var(--accent);
    text-decoration: underline;
  }
  .profile-friend-av-wrap {
    position: relative;
    width: 40px;
    height: 40px;
    flex-shrink: 0;
  }
  .profile-friend-av {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--accent-light), var(--accent-muted));
    color: var(--accent-dark);
    font-weight: 800;
    font-size: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border: 1px solid var(--border-light);
  }
  .profile-friend-av img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }
  .profile-friend-dot {
    position: absolute;
    bottom: 0;
    right: 0;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    border: 2px solid var(--surface);
    background: #9ca3af;
  }
  .profile-friend-dot.online {
    background: #22c55e;
  }
  .btn-friend-sm {
    padding: 6px 12px;
    border-radius: 999px;
    border: 1.5px solid var(--border);
    background: var(--surface-2);
    color: var(--text-1);
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    flex-shrink: 0;
    font-family: inherit;
    text-decoration: none;
    transition: all 0.15s ease;
  }
  .btn-friend-sm.primary {
    background: var(--accent);
    border-color: var(--accent);
    color: #fff;
  }
  .btn-friend-sm.primary:hover:not(:disabled) {
    background: var(--accent-dark);
  }
  .btn-friend-sm.is-friend {
    background: var(--accent-light);
    border-color: var(--accent);
    color: var(--accent-dark);
  }
  #profileToastStack {
    position: fixed;
    top: 84px;
    right: 24px;
    z-index: 9400;
    display: flex;
    flex-direction: column;
    gap: 8px;
    pointer-events: none;
  }
  .profile-toast {
    pointer-events: auto;
    background: var(--surface);
    color: var(--text-1);
    border: 1px solid var(--accent);
    border-left: 4px solid var(--accent);
    border-radius: 10px;
    padding: 10px 14px;
    font-size: 13px;
    font-weight: 600;
    box-shadow: 0 10px 26px rgba(0, 0, 0, 0.22);
  }
  .profile-toast.error {
    border-color: #ef4444;
    border-left-color: #ef4444;
    color: #fca5a5;
  }

  @media (max-width: 860px) {
    .profile-sections-grid {
      grid-template-columns: 1fr;
    }
    .profile-stats-strip {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }
  .profile-badges-row {
    display: flex;
    flex-wrap: wrap;
    gap: 7px;
    margin: 0 0 12px;
  }
  .profile-badge-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 700;
    border: 1px solid var(--border);
    background: var(--surface-2);
    color: var(--text-1);
  }
  .profile-badge-pill.tone-sky     { background: rgba(14,165,233,0.12); color: #0369a1; border-color: rgba(14,165,233,0.28); }
  .profile-badge-pill.tone-amber   { background: rgba(245,158,11,0.13); color: #b45309; border-color: rgba(245,158,11,0.3); }
  .profile-badge-pill.tone-gold    { background: rgba(234,179,8,0.14);  color: #a16207; border-color: rgba(234,179,8,0.32); }
  .profile-badge-pill.tone-emerald { background: var(--accent-light); color: var(--accent-dark); border-color: transparent; }
  .profile-badge-pill.tone-indigo  { background: rgba(99,102,241,0.12); color: #4338ca; border-color: rgba(99,102,241,0.28); }
  .profile-badge-pill.tone-slate   { background: rgba(100,116,139,0.13); color: #475569; border-color: rgba(100,116,139,0.28); }
  [data-theme="dark"] .profile-badge-pill.tone-sky     { color: #38bdf8; }
  [data-theme="dark"] .profile-badge-pill.tone-amber   { color: #fbbf24; }
  [data-theme="dark"] .profile-badge-pill.tone-gold    { color: #facc15; }
  [data-theme="dark"] .profile-badge-pill.tone-emerald { color: #4ade80; }
  [data-theme="dark"] .profile-badge-pill.tone-indigo  { color: #a5b4fc; }
  [data-theme="dark"] .profile-badge-pill.tone-slate   { color: #cbd5e1; }
</style>
<?php $this->endSection(); ?>

<div id="profileToastStack" aria-live="polite"></div>

<div class="profile-content">
  <div class="profile-back-bar">
    <a href="/people" class="profile-back-link">
      <i class="fa-solid fa-arrow-left"></i> Back to People
    </a>
  </div>

  <!-- Profile Header / Summary Card -->
  <section class="profile-hero-card">
    <div class="profile-hero-banner"></div>
    <div class="profile-hero-body">
      <div class="profile-hero-top">
        <div class="profile-identity-wrap">
          <div class="profile-avatar-lg-wrap">
            <?php $pFlairCls = !empty($profile['profile_flair']) ? ' flair-ring-' . preg_replace('/[^a-z0-9_-]/', '', (string) $profile['profile_flair']) : ''; ?>
            <div class="profile-avatar-lg<?= e($pFlairCls) ?>">
              <?php if (!empty($profile['avatar'])): ?>
                <img src="<?= e($profile['avatar']) ?>" alt="<?= e($profile['name']) ?>" />
              <?php else: ?>
                <?= e($profile['initials']) ?>
              <?php endif; ?>
            </div>
            <span class="profile-status-dot-lg <?= !empty($profile['is_online']) ? 'online' : '' ?>" title="<?= e($profile['status_label']) ?>"></span>
          </div>
          <div class="profile-title-col">
            <div class="profile-name-row">
              <h1><?= e($profile['name']) ?></h1>
              <?php if (!empty($profile['is_verified'])): ?>
                <i class="fa-solid fa-circle-check" style="color:#0ea5e9;font-size:18px;" title="Verified Neighbor"></i>
              <?php endif; ?>
              <?php if (!empty($profile['handle'])): ?>
                <span class="profile-handle">@<?= e($profile['handle']) ?></span>
              <?php endif; ?>
              <span class="profile-presence-pill <?= !empty($profile['is_online']) ? 'online' : '' ?>">
                <i class="fa-solid fa-circle" style="font-size:7px;"></i>
                <?= e($profile['status_label']) ?>
              </span>
            </div>
          </div>
        </div>

        <div class="profile-actions-bar" id="profileMainActions" data-target-id="<?= $targetId ?>">
          <?php if ($isSelf): ?>
            <a href="/points" class="btn-prof btn-prof-subtle">
              <i class="fa-solid fa-coins" style="color:#f59e0b;"></i> <?= (int) ($pointsSummary['balance'] ?? 0) ?> pts &middot; Point Shop
            </a>
            <a href="/settings" class="btn-prof btn-prof-primary">
              <i class="fa-solid fa-pen"></i> Edit Profile
            </a>
          <?php elseif (!empty($profile['is_blocked'])): ?>
            <span class="profile-chip">Blocked</span>
            <a href="/settings#privacy" class="btn-prof btn-prof-subtle">Manage Blocked</a>
          <?php elseif ($profile['relation'] === 'friend'): ?>
            <button type="button" class="btn-prof btn-prof-primary js-prof-chat" data-user-id="<?= $targetId ?>">
              <i class="fa-solid fa-comment-dots"></i> Chat
            </button>
            <button type="button" class="btn-prof btn-prof-danger js-prof-unfriend" data-user-id="<?= $targetId ?>">
              <i class="fa-solid fa-user-minus"></i> Unfriend
            </button>
            <button type="button" class="btn-prof btn-prof-danger js-prof-block" data-user-id="<?= $targetId ?>">
              <i class="fa-solid fa-ban"></i> Block
            </button>
          <?php elseif ($profile['relation'] === 'outgoing_pending'): ?>
            <button type="button" class="btn-prof btn-prof-subtle js-prof-cancel" data-user-id="<?= $targetId ?>">
              <i class="fa-solid fa-clock"></i> Requested
            </button>
            <button type="button" class="btn-prof btn-prof-danger js-prof-block" data-user-id="<?= $targetId ?>">
              <i class="fa-solid fa-ban"></i> Block
            </button>
          <?php elseif ($profile['relation'] === 'incoming_pending'): ?>
            <button type="button" class="btn-prof btn-prof-primary js-prof-accept" data-request-id="<?= (int) $profile['request_id'] ?>">
              <i class="fa-solid fa-check"></i> Accept Request
            </button>
            <button type="button" class="btn-prof btn-prof-danger js-prof-decline" data-request-id="<?= (int) $profile['request_id'] ?>">
              <i class="fa-solid fa-xmark"></i> Decline
            </button>
            <button type="button" class="btn-prof btn-prof-danger js-prof-block" data-user-id="<?= $targetId ?>">
              <i class="fa-solid fa-ban"></i> Block
            </button>
          <?php else: ?>
            <button type="button" class="btn-prof btn-prof-primary js-prof-add" data-user-id="<?= $targetId ?>">
              <i class="fa-solid fa-user-plus"></i> Add Friend
            </button>
            <button type="button" class="btn-prof btn-prof-danger js-prof-block" data-user-id="<?= $targetId ?>">
              <i class="fa-solid fa-ban"></i> Block
            </button>
          <?php endif; ?>
        </div>
      </div>

      <?php $tier = $pointsSummary['tier'] ?? null; ?>
      <?php if ($tier || !empty($badges)): ?>
        <div class="profile-badges-row" aria-label="Trust Tier and Neighborhood Badges">
          <?php if ($tier): ?>
            <span class="profile-badge-pill tone-<?= e($tier['tone'] ?? 'slate') ?>" title="Automatic Trust Tier (<?= (int) ($pointsSummary['lifetime'] ?? 0) ?> lifetime pts)">
              <i class="fa-solid <?= e($tier['icon'] ?? 'fa-seedling') ?>"></i>
              <?= e($tier['label'] ?? 'New Neighbor') ?>
            </span>
          <?php endif; ?>
          <?php foreach ($badges as $b): ?>
            <span class="profile-badge-pill tone-<?= e($b['tone']) ?>">
              <i class="fa-solid <?= e($b['icon']) ?>"></i>
              <?= e($b['label']) ?>
            </span>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($profile['bio'])): ?>
        <p class="profile-bio"><?= e($profile['bio']) ?></p>
      <?php else: ?>
        <p class="profile-bio profile-bio-muted">No bio added yet.</p>
      <?php endif; ?>

      <div class="profile-meta-pills">
        <span class="profile-meta-item">
          <i class="fa-solid fa-location-dot"></i>
          <?= e($profile['community_label'] ?? 'No community set') ?>
        </span>
        <span class="profile-meta-item">
          <i class="fa-regular fa-calendar"></i>
          Joined <?= e($profile['member_since']) ?>
        </span>
        <?php if (!empty($profile['email'])): ?>
          <span class="profile-meta-item">
            <i class="fa-regular fa-envelope"></i>
            <?= e($profile['email']) ?>
          </span>
        <?php endif; ?>
        <?php if (!empty($profile['phone'])): ?>
          <span class="profile-meta-item">
            <i class="fa-solid fa-phone"></i>
            <?= e($profile['phone']) ?>
          </span>
        <?php endif; ?>
        <?php if (!$isSelf && (int) ($profile['mutual_count'] ?? 0) > 0): ?>
          <span class="profile-mutual-summary">
            <i class="fa-solid fa-user-group"></i>
            <?= (int) $profile['mutual_count'] ?> mutual <?= (int) $profile['mutual_count'] === 1 ? 'friend' : 'friends' ?>
          </span>
        <?php endif; ?>
      </div>

      <div class="profile-stats-strip">
        <div class="profile-stat-box">
          <span class="profile-stat-num" style="color:var(--accent);"><?= (int) ($pointsSummary['lifetime'] ?? 0) ?></span>
          <span class="profile-stat-lbl">Vicinity Pts</span>
        </div>
        <div class="profile-stat-box">
          <span class="profile-stat-num"><?= count($businesses) ?></span>
          <span class="profile-stat-lbl"><?= count($businesses) === 1 ? 'Business' : 'Businesses' ?></span>
        </div>
        <div class="profile-stat-box">
          <span class="profile-stat-num"><?= count($hostedEvents) ?></span>
          <span class="profile-stat-lbl">Events Hosted</span>
        </div>
        <div class="profile-stat-box">
          <span class="profile-stat-num"><?= count($communities) ?></span>
          <span class="profile-stat-lbl"><?= count($communities) === 1 ? 'Community' : 'Communities' ?></span>
        </div>
        <div class="profile-stat-box">
          <span class="profile-stat-num"><?= count($targetFriends) ?></span>
          <span class="profile-stat-lbl"><?= count($targetFriends) === 1 ? 'Friend' : 'Friends' ?></span>
        </div>
      </div>
    </div>
  </section>

  <!-- Main Two-Column Details -->
  <div class="profile-sections-grid">
    <!-- Left Column: Recent Posts, Businesses, Hosted Events, Communities -->
    <div class="profile-col">
      <!-- Recent Public Posts -->
      <section class="profile-section-card">
        <div class="profile-section-head">
          <h2><i class="fa-solid fa-message"></i> Recent Posts</h2>
          <span class="profile-section-count"><?= count($userPosts ?? []) ?></span>
        </div>
        <?php if (!empty($userPosts)): ?>
          <div class="profile-entity-list">
            <?php foreach ($userPosts as $up): ?>
              <a class="profile-entity-row" href="/home?post=<?= (int) $up['id'] ?>" style="align-items:flex-start;">
                <div class="profile-entity-left" style="align-items:flex-start;">
                  <?php if (!empty($up['media_url'])): ?>
                    <div class="profile-entity-thumb">
                      <img src="<?= e($up['media_url']) ?>" alt="Post media" />
                    </div>
                  <?php else: ?>
                    <div class="profile-entity-thumb" style="display:flex;align-items:center;justify-content:center;color:var(--accent);background:var(--accent-light);">
                      <i class="fa-solid fa-pen-to-square"></i>
                    </div>
                  <?php endif; ?>
                  <div class="profile-entity-info">
                    <div class="profile-entity-title">
                      <?php if (!empty($up['title'])): ?>
                        <span><?= e($up['title']) ?></span>
                      <?php endif; ?>
                      <span class="profile-chip"><?= e($up['type_label']) ?></span>
                      <?php if (!empty($up['is_boosted'])): ?>
                        <span class="profile-chip" style="background:rgba(245,158,11,0.14);color:#b45309;border-color:transparent;"><i class="fa-solid fa-bolt"></i> Boosted</span>
                      <?php endif; ?>
                    </div>
                    <?php if (!empty($up['excerpt'])): ?>
                      <div style="font-size:13px;color:var(--text-2);margin-top:4px;line-height:1.45;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                        <?= e($up['excerpt']) ?>
                      </div>
                    <?php endif; ?>
                    <div class="profile-entity-sub" style="margin-top:5px;">
                      <?= e($up['date_label']) ?> &bull;
                      <i class="fa-regular fa-thumbs-up"></i> <?= (int) $up['likes_count'] ?> &bull;
                      <i class="fa-regular fa-comment"></i> <?= (int) $up['comments_count'] ?>
                    </div>
                  </div>
                </div>
                <i class="fa-solid fa-chevron-right" style="color:var(--text-3);font-size:12px;margin-top:4px;"></i>
              </a>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="profile-empty-subtle">
            <i class="fa-regular fa-message"></i>
            <span>No public posts shared yet.</span>
          </div>
        <?php endif; ?>
      </section>

      <!-- Businesses -->
      <section class="profile-section-card">
        <div class="profile-section-head">
          <h2><i class="fa-solid fa-store"></i> Businesses</h2>
          <span class="profile-section-count"><?= count($businesses) ?></span>
        </div>
        <?php if (!empty($businesses)): ?>
          <div class="profile-entity-list">
            <?php foreach ($businesses as $biz): ?>
              <?php
                $bizId    = (int) $biz['id'];
                $bizThumb = $biz['logo'] ?: $biz['cover_image'] ?: $biz['image'] ?: '/img/placeholder-logo.svg';
              ?>
              <a class="profile-entity-row" href="/businesses/<?= $bizId ?>">
                <div class="profile-entity-left">
                  <div class="profile-entity-thumb">
                    <img src="<?= e($bizThumb) ?>" alt="<?= e($biz['name']) ?>" />
                  </div>
                  <div class="profile-entity-info">
                    <div class="profile-entity-title">
                      <span><?= e($biz['name']) ?></span>
                      <span class="profile-chip"><?= e($biz['category'] ?? 'Local') ?></span>
                    </div>
                    <div class="profile-entity-sub">
                      <i class="fa-solid fa-location-dot" style="color:var(--accent);margin-right:4px;"></i>
                      <?= e($biz['address'] ?? '') ?> &bull; <?= e($biz['status'] ?? 'Open Now') ?>
                    </div>
                  </div>
                </div>
                <i class="fa-solid fa-chevron-right" style="color:var(--text-3);font-size:12px;"></i>
              </a>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="profile-empty-subtle">
            <i class="fa-solid fa-store"></i>
            <span>No businesses listed yet.</span>
          </div>
        <?php endif; ?>
      </section>

      <!-- Events Hosted -->
      <section class="profile-section-card">
        <div class="profile-section-head">
          <h2><i class="fa-solid fa-calendar-days"></i> Hosted Events</h2>
          <span class="profile-section-count"><?= count($hostedEvents) ?></span>
        </div>
        <?php if (!empty($hostedEvents)): ?>
          <div class="profile-entity-list">
            <?php foreach ($hostedEvents as $ev): ?>
              <?php
                $evId     = (int) $ev->id;
                $evBanner = $ev->banner ?: '/img/placeholder-event.svg';
                $isPast   = !empty($ev->event_date) && $ev->event_date < $today;
              ?>
              <a class="profile-entity-row" href="/events?event=<?= $evId ?>">
                <div class="profile-entity-left">
                  <div class="profile-entity-thumb">
                    <img src="<?= e($evBanner) ?>" alt="<?= e($ev->title) ?>" />
                  </div>
                  <div class="profile-entity-info">
                    <div class="profile-entity-title">
                      <span><?= e($ev->title) ?></span>
                      <span class="profile-chip <?= $isPast ? '' : 'accent' ?>"><?= $isPast ? 'Past' : 'Upcoming' ?></span>
                    </div>
                    <div class="profile-entity-sub">
                      <?= !empty($ev->event_date) ? date('D, M j', strtotime($ev->event_date)) : 'TBD' ?>
                      &bull; <?= e($ev->formattedTime()) ?>
                      &bull; <?= e($ev->displayLocation()) ?>
                      &bull; <?= (int) ($ev->attendees_count ?? 0) ?> going
                    </div>
                  </div>
                </div>
                <i class="fa-solid fa-chevron-right" style="color:var(--text-3);font-size:12px;"></i>
              </a>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="profile-empty-subtle">
            <i class="fa-regular fa-calendar"></i>
            <span>No events hosted yet.</span>
          </div>
        <?php endif; ?>
      </section>

      <!-- Communities -->
      <section class="profile-section-card">
        <div class="profile-section-head">
          <h2><i class="fa-solid fa-people-roof"></i> Communities</h2>
          <span class="profile-section-count"><?= count($communities) ?></span>
        </div>
        <?php if (!empty($communities)): ?>
          <div class="profile-entity-list">
            <?php foreach ($communities as $comm): ?>
              <?php
                $commId     = (int) $comm['id'];
                $commBanner = $comm['banner'] ?: '/img/placeholder-community.svg';
                $roleLabel  = (($comm['member_role'] ?? '') === 'admin' || (int) ($comm['user_id'] ?? 0) === $targetId) ? 'Admin' : 'Member';
              ?>
              <a class="profile-entity-row" href="/community?group=<?= $commId ?>">
                <div class="profile-entity-left">
                  <div class="profile-entity-thumb">
                    <img src="<?= e($commBanner) ?>" alt="<?= e($comm['name']) ?>" />
                  </div>
                  <div class="profile-entity-info">
                    <div class="profile-entity-title">
                      <span><?= e($comm['name']) ?></span>
                      <span class="profile-chip <?= $roleLabel === 'Admin' ? 'accent' : '' ?>"><?= e($roleLabel) ?></span>
                    </div>
                    <div class="profile-entity-sub">
                      <?= e($comm['category'] ?? 'Group') ?> &bull; <?= (int) ($comm['members_count'] ?? 1) ?> <?= ((int) ($comm['members_count'] ?? 1)) === 1 ? 'member' : 'members' ?>
                    </div>
                  </div>
                </div>
                <i class="fa-solid fa-chevron-right" style="color:var(--text-3);font-size:12px;"></i>
              </a>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="profile-empty-subtle">
            <i class="fa-solid fa-people-roof"></i>
            <span>Not in any community groups yet.</span>
          </div>
        <?php endif; ?>
      </section>
    </div>

    <!-- Right Column: News Reports, Active Store Listings, Giveaway Wins & Friends -->
    <div class="profile-col">
      <!-- Published News Reports -->
      <?php if (!empty($userNews) || $isSelf): ?>
      <section class="profile-section-card">
        <div class="profile-section-head">
          <h2><i class="fa-solid fa-newspaper"></i> News Reports</h2>
          <span class="profile-section-count"><?= count($userNews ?? []) ?></span>
        </div>
        <?php if (!empty($userNews)): ?>
          <div class="profile-entity-list">
            <?php foreach ($userNews as $un): ?>
              <a class="profile-entity-row" href="/news?article=<?= (int) $un['id'] ?>">
                <div class="profile-entity-left">
                  <div class="profile-entity-thumb" style="display:flex;align-items:center;justify-content:center;color:var(--accent);background:var(--accent-light);">
                    <i class="fa-solid fa-newspaper"></i>
                  </div>
                  <div class="profile-entity-info">
                    <div class="profile-entity-title">
                      <span><?= e($un['headline']) ?></span>
                      <?php if (!empty($un['is_breaking'])): ?>
                        <span class="profile-chip" style="background:rgba(239,68,68,0.14);color:#dc2626;border-color:transparent;"><i class="fa-solid fa-bolt"></i> Breaking</span>
                      <?php endif; ?>
                    </div>
                    <div class="profile-entity-sub">
                      <?= e($un['category']) ?><?= !empty($un['area']) ? ' &bull; ' . e($un['area']) : '' ?> &bull; <?= e($un['date_label']) ?> &bull; <?= (int) $un['helpful_count'] ?> helpful
                    </div>
                  </div>
                </div>
                <i class="fa-solid fa-chevron-right" style="color:var(--text-3);font-size:12px;"></i>
              </a>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="profile-empty-subtle">
            <i class="fa-regular fa-newspaper"></i>
            <span>No news reports published yet. <a href="/news" style="color:var(--accent);font-weight:700;text-decoration:none;">Write one</a></span>
          </div>
        <?php endif; ?>
      </section>
      <?php endif; ?>

      <!-- Active Store Listings -->
      <section class="profile-section-card">
        <div class="profile-section-head">
          <h2><i class="fa-solid fa-bag-shopping"></i> Active Store Listings</h2>
          <span class="profile-section-count"><?= count($storeListings) ?></span>
        </div>
        <?php if (!empty($storeListings)): ?>
          <div class="profile-entity-list">
            <?php foreach ($storeListings as $sl): ?>
              <a class="profile-entity-row" href="/store/<?= (int) $sl['id'] ?>">
                <div class="profile-entity-left">
                  <div class="profile-entity-thumb">
                    <img src="<?= e($sl['thumb']) ?>" alt="<?= e($sl['title']) ?>" />
                  </div>
                  <div class="profile-entity-info">
                    <div class="profile-entity-title">
                      <span><?= e($sl['title']) ?></span>
                      <span class="profile-chip accent"><?= e($sl['price_label']) ?></span>
                    </div>
                    <div class="profile-entity-sub">
                      <i class="fa-solid fa-location-dot" style="color:var(--accent);margin-right:4px;"></i>
                      <?= e($sl['location']) ?> &bull; <?= e(ucfirst($sl['status'])) ?>
                    </div>
                  </div>
                </div>
                <i class="fa-solid fa-chevron-right" style="color:var(--text-3);font-size:12px;"></i>
              </a>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="profile-empty-subtle">
            <i class="fa-solid fa-bag-shopping"></i>
            <span>No active store listings right now.</span>
          </div>
        <?php endif; ?>
      </section>

      <!-- Giveaway Wins -->
      <?php if (!empty($giveawayWins)): ?>
      <section class="profile-section-card">
        <div class="profile-section-head">
          <h2><i class="fa-solid fa-trophy" style="color:#f59e0b;"></i> Giveaway Wins</h2>
          <span class="profile-section-count"><?= count($giveawayWins) ?></span>
        </div>
        <div class="profile-entity-list">
          <?php foreach ($giveawayWins as $gw): ?>
            <a class="profile-entity-row" href="/store?tab=giveaways&amp;past=1">
              <div class="profile-entity-left">
                <div class="profile-entity-thumb" style="display:flex;align-items:center;justify-content:center;background:rgba(245,158,11,0.14);color:#f59e0b;">
                  <?php if (!empty($gw['image_url'])): ?>
                    <img src="<?= e($gw['image_url']) ?>" alt="<?= e($gw['prize_name']) ?>" />
                  <?php else: ?>
                    <i class="fa-solid fa-trophy"></i>
                  <?php endif; ?>
                </div>
                <div class="profile-entity-info">
                  <div class="profile-entity-title">
                    <span><?= e($gw['prize_name']) ?></span>
                    <span class="profile-chip" style="background:rgba(245,158,11,0.15);color:#b45309;border-color:transparent;">Winner</span>
                  </div>
                  <div class="profile-entity-sub">
                    <?= e($gw['title']) ?> &bull; Hosted by <?= e($gw['host_name']) ?> &bull; <?= e($gw['ended_label']) ?>
                  </div>
                </div>
              </div>
              <i class="fa-solid fa-chevron-right" style="color:var(--text-3);font-size:12px;"></i>
            </a>
          <?php endforeach; ?>
        </div>
      </section>
      <?php endif; ?>

      <section class="profile-section-card">
        <div class="profile-section-head">
          <h2><i class="fa-solid fa-user-group"></i> Friends</h2>
          <span class="profile-section-count">
            <?= count($targetFriends) ?><?= (!$isSelf && (int) ($profile['mutual_count'] ?? 0) > 0) ? ' &bull; ' . (int) $profile['mutual_count'] . ' mutual' : '' ?>
          </span>
        </div>
        <?php if (!empty($targetFriends)): ?>
          <div class="profile-entity-list" id="profileFriendsList">
            <?php foreach ($targetFriends as $fr): ?>
              <?php $fid = (int) $fr['id']; ?>
              <div class="profile-entity-row" data-friend-id="<?= $fid ?>">
                <a href="/people/<?= $fid ?>" class="profile-friend-link">
                  <div class="profile-friend-av-wrap">
                    <div class="profile-friend-av">
                      <?php if (!empty($fr['avatar'])): ?>
                        <img src="<?= e($fr['avatar']) ?>" alt="<?= e($fr['name']) ?>" />
                      <?php else: ?>
                        <?= e($fr['initials']) ?>
                      <?php endif; ?>
                    </div>
                    <span class="profile-friend-dot <?= !empty($fr['is_online']) ? 'online' : '' ?>" title="<?= e($fr['status_label']) ?>"></span>
                  </div>
                  <div class="profile-entity-info">
                    <div class="profile-entity-title">
                      <span class="profile-friend-name"><?= e($fr['name']) ?></span>
                      <?php if (!empty($fr['is_mutual'])): ?>
                        <span class="profile-chip mutual-friend-badge" title="You are also friends with <?= e($fr['name']) ?>">
                          <i class="fa-solid fa-user-group"></i> Mutual
                        </span>
                      <?php endif; ?>
                    </div>
                    <div class="profile-entity-sub">
                      <?= !empty($fr['handle']) ? '@' . e($fr['handle']) . ' &bull; ' : '' ?><?= e($fr['community_label']) ?>
                    </div>
                  </div>
                </a>

                <div class="js-friend-action-slot" data-friend-id="<?= $fid ?>">
                  <?php if ($fr['viewer_relation'] === 'self'): ?>
                    <span class="profile-chip">You</span>
                  <?php elseif ($fr['viewer_relation'] === 'friend'): ?>
                    <button type="button" class="btn-friend-sm is-friend js-friend-chat" data-user-id="<?= $fid ?>">
                      <i class="fa-solid fa-check"></i> Friends
                    </button>
                  <?php elseif ($fr['viewer_relation'] === 'outgoing_pending'): ?>
                    <button type="button" class="btn-friend-sm js-friend-cancel" data-user-id="<?= $fid ?>" title="Click to cancel request">
                      <i class="fa-solid fa-clock"></i> Requested
                    </button>
                  <?php elseif ($fr['viewer_relation'] === 'incoming_pending'): ?>
                    <button type="button" class="btn-friend-sm primary js-friend-accept" data-request-id="<?= (int) $fr['viewer_req_id'] ?>" data-user-id="<?= $fid ?>">
                      <i class="fa-solid fa-check"></i> Accept
                    </button>
                  <?php else: ?>
                    <button type="button" class="btn-friend-sm primary js-friend-add" data-user-id="<?= $fid ?>">
                      <i class="fa-solid fa-user-plus"></i> Add
                    </button>
                  <?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="profile-empty-subtle">
            <i class="fa-regular fa-handshake"></i>
            <span>No friends connected yet.</span>
          </div>
        <?php endif; ?>
      </section>
    </div>
  </div>
</div>

<?php $this->section('scripts'); ?>
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const csrfToken = "<?= csrf_token() ?>";
    const targetId  = <?= $targetId ?>;

    function showProfileToast(msg, isError = false) {
      const stack = document.getElementById("profileToastStack");
      if (!stack) return;
      const el = document.createElement("div");
      el.className = "profile-toast" + (isError ? " error" : "");
      el.textContent = msg;
      stack.appendChild(el);
      setTimeout(() => el.remove(), 3400);
    }

    async function postJson(url) {
      const res = await fetch(url, {
        method: "POST",
        credentials: "same-origin",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": csrfToken,
          "Accept": "application/json"
        },
        body: JSON.stringify({ _csrf_token: csrfToken })
      });
      const data = await res.json().catch(() => ({}));
      return { ok: res.ok && !!data.ok, data };
    }

    // Main Profile Header Actions
    const mainActions = document.getElementById("profileMainActions");
    if (mainActions) {
      mainActions.addEventListener("click", async (e) => {
        const btn = e.target.closest("button");
        if (!btn || btn.disabled) return;

        if (btn.classList.contains("js-prof-chat")) {
          if (window.VicinityMessenger) window.VicinityMessenger.openChat(targetId);
          return;
        }
        if (btn.classList.contains("js-prof-add")) {
          btn.disabled = true;
          const { ok, data } = await postJson(`/api/people/${targetId}/add`);
          if (!ok) {
            btn.disabled = false;
            showProfileToast(data.error || "Could not send friend request.", true);
            return;
          }
          if (data.relation === "friend") {
            mainActions.innerHTML = `
              <button type="button" class="btn-prof btn-prof-primary js-prof-chat" data-user-id="${targetId}"><i class="fa-solid fa-comment-dots"></i> Chat</button>
              <button type="button" class="btn-prof btn-prof-danger js-prof-unfriend" data-user-id="${targetId}"><i class="fa-solid fa-user-minus"></i> Unfriend</button>
              <button type="button" class="btn-prof btn-prof-danger js-prof-block" data-user-id="${targetId}"><i class="fa-solid fa-ban"></i> Block</button>
            `;
          } else {
            mainActions.innerHTML = `
              <button type="button" class="btn-prof btn-prof-subtle js-prof-cancel" data-user-id="${targetId}"><i class="fa-solid fa-clock"></i> Requested</button>
              <button type="button" class="btn-prof btn-prof-danger js-prof-block" data-user-id="${targetId}"><i class="fa-solid fa-ban"></i> Block</button>
            `;
          }
          showProfileToast(data.message || "Friend request sent.");
          return;
        }
        if (btn.classList.contains("js-prof-cancel")) {
          btn.disabled = true;
          const { ok, data } = await postJson(`/api/people/${targetId}/cancel`);
          if (!ok) {
            btn.disabled = false;
            showProfileToast(data.error || "Could not cancel request.", true);
            return;
          }
          mainActions.innerHTML = `
            <button type="button" class="btn-prof btn-prof-primary js-prof-add" data-user-id="${targetId}"><i class="fa-solid fa-user-plus"></i> Add Friend</button>
            <button type="button" class="btn-prof btn-prof-danger js-prof-block" data-user-id="${targetId}"><i class="fa-solid fa-ban"></i> Block</button>
          `;
          showProfileToast(data.message || "Request cancelled.");
          return;
        }
        if (btn.classList.contains("js-prof-accept")) {
          const rid = btn.dataset.requestId;
          btn.disabled = true;
          const { ok, data } = await postJson(`/api/people/requests/${encodeURIComponent(rid)}/accept`);
          if (!ok) {
            btn.disabled = false;
            showProfileToast(data.error || "Could not accept request.", true);
            return;
          }
          mainActions.innerHTML = `
            <button type="button" class="btn-prof btn-prof-primary js-prof-chat" data-user-id="${targetId}"><i class="fa-solid fa-comment-dots"></i> Chat</button>
            <button type="button" class="btn-prof btn-prof-danger js-prof-unfriend" data-user-id="${targetId}"><i class="fa-solid fa-user-minus"></i> Unfriend</button>
            <button type="button" class="btn-prof btn-prof-danger js-prof-block" data-user-id="${targetId}"><i class="fa-solid fa-ban"></i> Block</button>
          `;
          showProfileToast(data.message || "Friend request accepted!");
          if (window.VicinityMessenger) window.VicinityMessenger.refreshContacts();
          return;
        }
        if (btn.classList.contains("js-prof-decline")) {
          const rid = btn.dataset.requestId;
          btn.disabled = true;
          const { ok, data } = await postJson(`/api/people/requests/${encodeURIComponent(rid)}/decline`);
          if (!ok) {
            btn.disabled = false;
            showProfileToast(data.error || "Could not decline request.", true);
            return;
          }
          mainActions.innerHTML = `
            <button type="button" class="btn-prof btn-prof-primary js-prof-add" data-user-id="${targetId}"><i class="fa-solid fa-user-plus"></i> Add Friend</button>
            <button type="button" class="btn-prof btn-prof-danger js-prof-block" data-user-id="${targetId}"><i class="fa-solid fa-ban"></i> Block</button>
          `;
          showProfileToast(data.message || "Request declined.");
          return;
        }
        if (btn.classList.contains("js-prof-unfriend")) {
          btn.disabled = true;
          const { ok, data } = await postJson(`/api/people/${targetId}/unfriend`);
          if (!ok) {
            btn.disabled = false;
            showProfileToast(data.error || "Could not remove friend.", true);
            return;
          }
          mainActions.innerHTML = `
            <button type="button" class="btn-prof btn-prof-primary js-prof-add" data-user-id="${targetId}"><i class="fa-solid fa-user-plus"></i> Add Friend</button>
            <button type="button" class="btn-prof btn-prof-danger js-prof-block" data-user-id="${targetId}"><i class="fa-solid fa-ban"></i> Block</button>
          `;
          showProfileToast(data.message || "Removed from friends.");
          if (window.VicinityMessenger) window.VicinityMessenger.refreshContacts();
          return;
        }
        if (btn.classList.contains("js-prof-block")) {
          btn.disabled = true;
          const { ok, data } = await postJson(`/api/people/${targetId}/block`);
          if (!ok) {
            btn.disabled = false;
            showProfileToast(data.error || "Could not block user.", true);
            return;
          }
          showProfileToast(data.message || "User blocked.");
          setTimeout(() => { window.location.href = "/people"; }, 900);
        }
      });
    }

    // Add / Cancel / Accept / Chat Actions directly inside User's Friends List
    const friendsList = document.getElementById("profileFriendsList");
    if (friendsList) {
      friendsList.addEventListener("click", async (e) => {
        const btn = e.target.closest("button");
        if (!btn || btn.disabled) return;
        const uid  = Number(btn.dataset.userId);
        const slot = btn.closest(".js-friend-action-slot");

        if (btn.classList.contains("js-friend-chat")) {
          if (window.VicinityMessenger) window.VicinityMessenger.openChat(uid);
          return;
        }
        if (btn.classList.contains("js-friend-add")) {
          btn.disabled = true;
          const { ok, data } = await postJson(`/api/people/${uid}/add`);
          if (!ok) {
            btn.disabled = false;
            showProfileToast(data.error || "Could not send friend request.", true);
            return;
          }
          if (slot) {
            slot.innerHTML = data.relation === "friend"
              ? `<button type="button" class="btn-friend-sm is-friend js-friend-chat" data-user-id="${uid}"><i class="fa-solid fa-check"></i> Friends</button>`
              : `<button type="button" class="btn-friend-sm js-friend-cancel" data-user-id="${uid}" title="Click to cancel request"><i class="fa-solid fa-clock"></i> Requested</button>`;
          }
          showProfileToast(data.message || "Friend request sent.");
          return;
        }
        if (btn.classList.contains("js-friend-cancel")) {
          btn.disabled = true;
          const { ok, data } = await postJson(`/api/people/${uid}/cancel`);
          if (!ok) {
            btn.disabled = false;
            showProfileToast(data.error || "Could not cancel request.", true);
            return;
          }
          if (slot) {
            slot.innerHTML = `<button type="button" class="btn-friend-sm primary js-friend-add" data-user-id="${uid}"><i class="fa-solid fa-user-plus"></i> Add</button>`;
          }
          showProfileToast(data.message || "Request cancelled.");
          return;
        }
        if (btn.classList.contains("js-friend-accept")) {
          const rid = btn.dataset.requestId;
          btn.disabled = true;
          const { ok, data } = await postJson(`/api/people/requests/${encodeURIComponent(rid)}/accept`);
          if (!ok) {
            btn.disabled = false;
            showProfileToast(data.error || "Could not accept request.", true);
            return;
          }
          if (slot) {
            slot.innerHTML = `<button type="button" class="btn-friend-sm is-friend js-friend-chat" data-user-id="${uid}"><i class="fa-solid fa-check"></i> Friends</button>`;
          }
          showProfileToast(data.message || "Friend added!");
          if (window.VicinityMessenger) window.VicinityMessenger.refreshContacts();
        }
      });
    }
  });
</script>
<?php $this->endSection(); ?>
