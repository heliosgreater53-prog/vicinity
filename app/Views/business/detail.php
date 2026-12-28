<?php $this->extend('layouts.main'); ?>

<?php $this->section('container_class'); ?>business-container<?php $this->endSection(); ?>

<?php
  $coverSrc       = $business->cover_image ?: $business->image ?: null;
  $logoSrc        = $business->logo ?: null;
  $ownerUser      = $business->user();
  $bizFollowing   = !empty($isFollowing);
  $followersCount = (int) ($followersCount ?? 0);
  $isBizOwner     = auth()->check() && (int) auth()->id() === (int) ($business->user_id ?? 0);
  $bizSaved       = !empty($isSaved);
  $statusStr      = (string) ($business->status ?: 'Open Now');
  $isClosed       = stripos($statusStr, 'closed') !== false;
  $avgRating      = (float) ($reviewsPayload['average'] ?? $business->rating ?? 0);
  $revCount       = (int) ($reviewsPayload['count'] ?? $business->reviews_count ?? 0);
  $hoursSchedule  = $business->getHoursSchedule();
  $hasContact     = !empty($business->phone) || !empty($business->email) || !empty($business->website);
?>

<?php $this->section('styles'); ?>
<style>
  .biz-detail-wrap {
    max-width: 1120px;
    margin: 0 auto;
    padding: 18px 20px 60px;
  }
  .biz-back-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 14px;
    gap: 10px;
  }
  .biz-back-link {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 14px;
    border-radius: 999px;
    background: var(--surface);
    border: 1px solid var(--border-light);
    color: var(--text-2);
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    transition: all var(--t-fast);
  }
  .biz-back-link:hover { border-color: var(--accent); color: var(--accent); }

  /* ── Unified Business Identity Hero Card ── */
  .biz-profile-card {
    background: var(--surface);
    border: 1px solid var(--border-light);
    border-radius: var(--r-2xl, 20px);
    overflow: hidden;
    box-shadow: var(--shadow-sm);
    margin-bottom: 22px;
  }
  .biz-cover-band {
    position: relative;
    height: 230px;
    background: linear-gradient(135deg, hsl(140, 56%, 22%), hsl(140, 62%, 34%));
    overflow: hidden;
  }
  .biz-cover-band img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }
  .biz-cover-band img.is-placeholder {
    object-fit: contain;
    padding: 1.5rem;
    background: var(--surface-2);
  }
  .biz-cover-scrim {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(15, 23, 42, 0.28) 0%, transparent 45%, rgba(15, 23, 42, 0.55) 100%);
    pointer-events: none;
  }
  .biz-cover-top-pills {
    position: absolute;
    top: 14px;
    left: 14px;
    right: 14px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    z-index: 2;
  }
  .biz-pill-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 999px;
    background: rgba(15, 23, 42, 0.72);
    color: #fff;
    font-size: 11.5px;
    font-weight: 700;
    backdrop-filter: blur(6px);
  }
  .biz-pill-badge .dot { width: 7px; height: 7px; border-radius: 50%; background: #4ade80; }
  .biz-pill-badge.is-closed .dot { background: #f87171; }

  .biz-profile-body {
    padding: 0 24px 22px;
  }
  .biz-identity-row {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 18px;
    flex-wrap: wrap;
    margin-top: -38px;
    margin-bottom: 16px;
    position: relative;
    z-index: 3;
  }
  .biz-identity-left {
    display: flex;
    align-items: flex-end;
    gap: 16px;
    min-width: 0;
    flex: 1 1 320px;
  }
  .biz-logo-box {
    width: 86px;
    height: 86px;
    border-radius: 20px;
    border: 4px solid var(--surface);
    background: var(--surface);
    box-shadow: var(--shadow-md);
    overflow: hidden;
    flex-shrink: 0;
  }
  .biz-logo-box img { width: 100%; height: 100%; object-fit: cover; display: block; }
  .biz-logo-box img.is-placeholder { object-fit: contain; padding: 6px; background: var(--surface-2); }
  .biz-title-block {
    padding-top: 44px;
    min-width: 0;
    flex: 1;
  }
  .biz-title-line {
    display: flex;
    align-items: center;
    gap: 9px;
    flex-wrap: wrap;
  }
  .biz-title-line h1 {
    margin: 0;
    font-size: 1.65rem;
    font-weight: 800;
    color: var(--text-1);
    line-height: 1.2;
  }
  .biz-verified-tag {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3px 10px;
    border-radius: 999px;
    background: rgba(14, 165, 233, 0.13);
    color: #0284c7;
    font-size: 11.5px;
    font-weight: 700;
  }
  [data-theme="dark"] .biz-verified-tag { color: #38bdf8; }
  .biz-sub-meta {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: 6px;
    font-size: 13px;
    color: var(--text-2);
  }
  .biz-sub-meta span { display: inline-flex; align-items: center; gap: 5px; }
  .biz-actions-bar {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    padding-top: 8px;
  }
  .biz-act-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 15px;
    border-radius: 999px;
    border: 1.5px solid var(--border);
    background: var(--surface-2);
    color: var(--text-1);
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    font-family: inherit;
    transition: all var(--t-fast);
  }
  .biz-act-btn:hover { border-color: var(--accent); color: var(--accent); background: var(--accent-light); }
  .biz-act-btn.primary { background: var(--accent); border-color: var(--accent); color: #fff; }
  .biz-act-btn.primary:hover { background: var(--accent-dark); color: #fff; }
  .biz-act-btn.following {
    border-color: #ef4444;
    color: #ef4444;
    background: rgba(239, 68, 68, 0.1);
  }
  .biz-act-btn.is-saved {
    border-color: var(--accent);
    color: var(--accent-dark);
    background: var(--accent-light);
  }
  [data-theme="dark"] .biz-act-btn.is-saved { color: #4ade80; }

  /* ── 2-Column Content Grid ── */
  .biz-detail-grid {
    display: grid;
    grid-template-columns: 1.38fr 0.88fr;
    gap: 20px;
    align-items: start;
  }
  @media (max-width: 900px) {
    .biz-detail-grid { grid-template-columns: 1fr; }
    .biz-profile-body { padding: 0 16px 18px; }
  }
  .biz-col { display: flex; flex-direction: column; gap: 18px; }
  .biz-card-panel {
    background: var(--surface);
    border: 1px solid var(--border-light);
    border-radius: var(--r-xl, 16px);
    padding: 18px 20px;
    box-shadow: var(--shadow-sm);
  }
  .biz-card-panel h2 {
    margin: 0 0 12px;
    font-size: 15.5px;
    font-weight: 800;
    color: var(--text-1);
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .biz-card-panel h2 i { color: var(--accent); }
  .biz-menu-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
    gap: 10px;
  }
  .biz-menu-item {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 10px;
    padding: 11px 13px;
    border-radius: 12px;
    background: var(--surface-2);
    border: 1px solid var(--border-light);
  }
  .biz-menu-price {
    font-weight: 800;
    color: var(--accent-dark);
    font-size: 13px;
    white-space: nowrap;
  }
  [data-theme="dark"] .biz-menu-price { color: #4ade80; }
  .biz-services-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
    gap: 10px;
  }
  .biz-service-chip {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 11px 13px;
    border-radius: 12px;
    background: var(--surface-2);
    border: 1px solid var(--border-light);
  }
  .biz-service-chip i { color: var(--accent); margin-top: 2px; }
  .biz-info-row {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 9px 0;
    border-bottom: 1px solid var(--border-light);
    font-size: 13.5px;
    color: var(--text-2);
  }
  .biz-info-row:last-child { border-bottom: none; padding-bottom: 0; }
  .biz-info-row i { color: var(--accent); width: 18px; text-align: center; margin-top: 2px; flex-shrink: 0; }
  .biz-info-row a { color: var(--text-1); font-weight: 600; text-decoration: none; }
  .biz-info-row a:hover { color: var(--accent); text-decoration: underline; }
  .biz-hour-row {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    padding: 7px 0;
    border-bottom: 1px solid var(--border-light);
    font-size: 13px;
  }
  .biz-hour-row:last-child { border-bottom: none; }
  .biz-owner-link {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 10px 12px;
    border-radius: 12px;
    background: var(--surface-2);
    border: 1px solid var(--border-light);
    text-decoration: none;
    color: inherit;
    transition: border-color var(--t-fast);
  }
  .biz-owner-link:hover { border-color: var(--accent); }

  /* Edit Modal */
  .biz-edit-modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 1200;
    background: rgba(8, 12, 10, 0.72);
    backdrop-filter: blur(4px);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 16px;
  }
  .biz-edit-modal-overlay.open { display: flex; }
  .biz-edit-modal {
    width: 100%;
    max-width: 540px;
    max-height: 90vh;
    overflow-y: auto;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r-xl);
    padding: 20px;
    box-shadow: var(--shadow-xl);
  }
  .biz-edit-field { margin-bottom: 12px; }
  .biz-edit-field label { display: block; font-size: 12px; font-weight: 700; color: var(--text-2); margin-bottom: 4px; }
  .biz-edit-field input,
  .biz-edit-field select,
  .biz-edit-field textarea {
    width: 100%;
    padding: 9px 12px;
    border-radius: var(--r-md);
    border: 1.5px solid var(--border);
    background: var(--surface-2);
    color: var(--text-1);
    font-family: inherit;
    font-size: 13.5px;
    outline: none;
  }
  .biz-edit-field input:focus,
  .biz-edit-field select:focus,
  .biz-edit-field textarea:focus { border-color: var(--accent); background: var(--surface); }
</style>
<?php $this->endSection(); ?>

<div class="biz-detail-wrap">
  <div class="biz-back-bar">
    <a href="/businesses" class="biz-back-link">
      <i class="fa-solid fa-arrow-left"></i> Back to Businesses
    </a>
  </div>

  <!-- ── Unified Cover & Identity Card ── -->
  <section class="biz-profile-card">
    <div class="biz-cover-band">
      <img src="<?= e($coverSrc ?: '/img/placeholder-cover.svg') ?>"
           alt="<?= e($business->name) ?>"
           class="<?= $coverSrc ? '' : 'is-placeholder' ?>" />
      <div class="biz-cover-scrim"></div>
      <div class="biz-cover-top-pills">
        <span class="biz-pill-badge"><i class="fa-solid fa-tag"></i> <?= e($business->category) ?></span>
        <span class="biz-pill-badge<?= $isClosed ? ' is-closed' : '' ?>"><span class="dot"></span> <?= e($statusStr) ?></span>
      </div>
    </div>

    <div class="biz-profile-body">
      <div class="biz-identity-row">
        <div class="biz-identity-left">
          <div class="biz-logo-box">
            <img src="<?= e($logoSrc ?: '/img/placeholder-logo.svg') ?>"
                 alt="<?= e($business->name) ?> logo"
                 class="<?= $logoSrc ? '' : 'is-placeholder' ?>" />
          </div>
          <div class="biz-title-block">
            <div class="biz-title-line">
              <h1><?= e($business->name) ?></h1>
              <?php if ($business->isVerified()): ?>
                <span class="biz-verified-tag"><i class="fa-solid fa-circle-check"></i> Verified</span>
              <?php endif; ?>
            </div>
            <div class="biz-sub-meta">
              <span id="bizHeaderRating">
                <i class="fa-solid fa-star" style="color:#f59e0b;"></i>
                <strong id="bizRatingAvg"><?= number_format($avgRating, 1) ?></strong>
                (<span id="bizRatingCnt"><?= $revCount ?></span> reviews)
              </span>
              <span><i class="fa-solid fa-location-dot" style="color:var(--accent);"></i> <?= e($business->address) ?></span>
              <?php if (!empty($business->price_range)): ?>
                <span><i class="fa-solid fa-wallet" style="color:var(--accent);"></i> <?= e($business->price_range) ?></span>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <div class="biz-actions-bar">
          <button type="button"
                  class="biz-act-btn js-follow-business<?= $bizFollowing ? ' following' : ' primary' ?>"
                  data-business-id="<?= (int) $business->id ?>"
                  aria-pressed="<?= $bizFollowing ? 'true' : 'false' ?>">
            <i class="fa-solid fa-heart"></i>
            <span class="js-follow-label"><?= $bizFollowing ? 'Following' : 'Follow' ?></span>
            <span id="businessFollowersCount" style="opacity:0.85;">(<?= $followersCount ?>)</span>
          </button>

          <?php if (!$isBizOwner): ?>
            <button type="button" class="biz-act-btn" id="msgBizOwnerBtn" data-owner-id="<?= (int) ($business->user_id ?? 0) ?>">
              <i class="fa-solid fa-comment-dots"></i> Message
            </button>
          <?php else: ?>
            <button type="button" class="biz-act-btn" id="openBizEditModal">
              <i class="fa-solid fa-pen-to-square"></i> Update Info
            </button>
            <?php if (!$business->isVerified()): ?>
              <a href="/verification" class="biz-act-btn" style="border-color:#0ea5e9;color:#0284c7;">
                <i class="fa-solid fa-shield-halved"></i> <?= !empty($hasPendingVerify) ? 'Pending Review' : 'Get Verified' ?>
              </a>
            <?php endif; ?>
          <?php endif; ?>

          <button type="button"
                  class="biz-act-btn js-bookmark-btn<?= $bizSaved ? ' saved is-saved' : '' ?>"
                  data-item-type="business"
                  data-item-id="<?= (int) $business->id ?>"
                  aria-pressed="<?= $bizSaved ? 'true' : 'false' ?>">
            <i class="<?= $bizSaved ? 'fa-solid' : 'fa-regular' ?> fa-bookmark"></i>
            <span class="js-bookmark-label"><?= $bizSaved ? 'Saved' : 'Save' ?></span>
          </button>

          <button type="button"
                  class="biz-act-btn js-external-share"
                  data-share-url="/businesses/<?= (int) $business->id ?>"
                  data-share-title="<?= e($business->name . ' on Vicinity') ?>"
                  data-share-type="business"
                  data-share-id="<?= (int) $business->id ?>">
            <i class="fa-solid fa-share-nodes"></i> Share
          </button>
        </div>
      </div>
    </div>
  </section>

  <!-- ── 2-Column Business Content ── -->
  <div class="biz-detail-grid">
    <!-- Left Column: About, Products, Services, Reviews -->
    <div class="biz-col">
      <?php if (!empty($business->description)): ?>
      <section class="biz-card-panel">
        <h2><i class="fa-solid fa-circle-info"></i> About <?= e($business->name) ?></h2>
        <p style="margin:0;color:var(--text-2);font-size:14px;line-height:1.65;"><?= nl2br(e($business->description)) ?></p>
      </section>
      <?php endif; ?>

      <?php if (!empty($products)): ?>
      <section class="biz-card-panel">
        <h2><i class="fa-solid fa-tags"></i> Products &amp; Pricing</h2>
        <div class="biz-menu-list">
          <?php foreach ($products as $product): ?>
            <div class="biz-menu-item">
              <div style="min-width:0;flex:1;">
                <div style="font-weight:700;font-size:13.5px;color:var(--text-1);"><?= e($product->name) ?></div>
                <?php if (!empty($product->description)): ?>
                  <div style="font-size:12px;color:var(--text-3);margin-top:2px;line-height:1.4;"><?= e($product->description) ?></div>
                <?php endif; ?>
              </div>
              <?php if (!empty($product->price)): ?>
                <span class="biz-menu-price"><?= e($product->price) ?></span>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </section>
      <?php endif; ?>

      <?php if (!empty($services)): ?>
      <section class="biz-card-panel">
        <h2><i class="fa-solid fa-screwdriver-wrench"></i> Our Services</h2>
        <div class="biz-services-grid">
          <?php foreach ($services as $srv): ?>
            <div class="biz-service-chip">
              <i class="fa-solid <?= e($srv->icon ?: 'fa-circle-check') ?>"></i>
              <div style="min-width:0;flex:1;">
                <div style="font-weight:700;font-size:13.5px;color:var(--text-1);"><?= e($srv->name) ?></div>
                <?php if (!empty($srv->description)): ?>
                  <div style="font-size:12px;color:var(--text-3);margin-top:2px;line-height:1.4;"><?= e($srv->description) ?></div>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </section>
      <?php endif; ?>

      <!-- Customer Reviews & Ratings -->
      <section class="biz-card-panel" id="reviews">
        <h2><i class="fa-solid fa-star" style="color:#f59e0b;"></i> Customer Reviews &amp; Ratings</h2>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin-bottom:18px;align-items:center;">
          <div style="text-align:center;padding:16px;border-radius:14px;background:var(--surface-2);border:1px solid var(--border-light);">
            <div style="font-size:2.3rem;font-weight:800;color:var(--text-1);line-height:1;" id="revAvgBig">0.0</div>
            <div id="revStarsBig" style="color:#f59e0b;font-size:15px;margin:6px 0;"></div>
            <div style="font-size:12.5px;color:var(--text-3);" id="revCountBig">0 reviews</div>
          </div>
          <div id="revDistBars" style="display:flex;flex-direction:column;gap:6px;"></div>
        </div>

        <?php if (!$isBizOwner): ?>
          <form id="bizReviewForm" style="background:var(--surface-2);border:1px solid var(--border-light);border-radius:14px;padding:15px;margin-bottom:18px;">
            <div style="font-weight:700;font-size:13.5px;color:var(--text-1);margin-bottom:8px;">Write or update your review</div>
            <div id="starPicker" style="display:flex;gap:6px;font-size:22px;color:var(--text-3);cursor:pointer;margin-bottom:10px;">
              <?php for ($s = 1; $s <= 5; $s++): ?>
                <i class="fa-solid fa-star" data-star="<?= $s ?>"></i>
              <?php endfor; ?>
            </div>
            <input type="text" id="revTitle" maxlength="120" placeholder="Short headline (optional)" style="width:100%;padding:9px 12px;border-radius:10px;border:1.5px solid var(--border);background:var(--surface);color:var(--text-1);font-family:inherit;font-size:13.5px;margin-bottom:8px;" />
            <textarea id="revBody" rows="3" maxlength="1500" placeholder="Share your experience with neighbors..." required style="width:100%;padding:9px 12px;border-radius:10px;border:1.5px solid var(--border);background:var(--surface);color:var(--text-1);font-family:inherit;font-size:13.5px;margin-bottom:8px;"></textarea>
            <div id="revFormMsg" style="font-size:12.5px;margin-bottom:8px;display:none;"></div>
            <button type="submit" id="revSubmitBtn" class="biz-act-btn primary" style="border:none;">
              <i class="fa-solid fa-paper-plane"></i> Submit Review
            </button>
          </form>
        <?php endif; ?>

        <div id="revList" style="display:flex;flex-direction:column;gap:12px;"></div>
      </section>
    </div>

    <!-- Right Column: Sticky Info, Hours & Owner -->
    <div class="biz-col" style="position:sticky;top:calc(var(--header-h, 72px) + 16px);">
      <section class="biz-card-panel">
        <h2><i class="fa-solid fa-address-card"></i> Contact &amp; Details</h2>
        <div class="biz-info-row">
          <i class="fa-solid fa-location-dot"></i>
          <span><?= e($business->address) ?></span>
        </div>
        <?php if (!empty($business->opening_hours)): ?>
          <div class="biz-info-row">
            <i class="fa-regular fa-clock"></i>
            <span><?= e($business->opening_hours) ?></span>
          </div>
        <?php endif; ?>
        <?php if (!empty($business->phone)): ?>
          <div class="biz-info-row">
            <i class="fa-solid fa-phone"></i>
            <a href="tel:<?= e($business->phone) ?>"><?= e($business->phone) ?></a>
          </div>
        <?php endif; ?>
        <?php if (!empty($business->email)): ?>
          <div class="biz-info-row">
            <i class="fa-solid fa-envelope"></i>
            <a href="mailto:<?= e($business->email) ?>"><?= e($business->email) ?></a>
          </div>
        <?php endif; ?>
        <?php if (!empty($business->website)): ?>
          <div class="biz-info-row">
            <i class="fa-solid fa-globe"></i>
            <a href="<?= e($business->website) ?>" target="_blank" rel="noopener noreferrer">
              <?= e(preg_replace('#^https?://#', '', $business->website)) ?>
            </a>
          </div>
        <?php endif; ?>
      </section>

      <?php if (!empty($hoursSchedule)): ?>
      <section class="biz-card-panel">
        <h2><i class="fa-regular fa-calendar-check"></i> Opening Hours</h2>
        <?php foreach ($hoursSchedule as $sched): ?>
          <div class="biz-hour-row">
            <span style="font-weight:700;color:var(--text-1);"><?= e($sched['days']) ?></span>
            <span style="color:var(--text-2);"><?= e($sched['hours']) ?></span>
          </div>
        <?php endforeach; ?>
      </section>
      <?php endif; ?>

      <?php if ($ownerUser): ?>
      <section class="biz-card-panel">
        <h2><i class="fa-solid fa-user-tie"></i> Listed By</h2>
        <a href="/people/<?= (int) $ownerUser->id ?>" class="biz-owner-link">
          <div style="display:flex;align-items:center;gap:10px;min-width:0;">
            <div style="width:40px;height:40px;border-radius:50%;background:var(--accent);color:#fff;font-weight:700;font-size:13px;display:flex;align-items:center;justify-content:center;overflow:hidden;flex-shrink:0;">
              <?php if (!empty($ownerUser->avatar)): ?>
                <img src="<?= e($ownerUser->avatar) ?>" alt="<?= e($ownerUser->name) ?>" style="width:100%;height:100%;object-fit:cover;" />
              <?php else: ?>
                <?= e(strtoupper(substr($ownerUser->name, 0, 2))) ?>
              <?php endif; ?>
            </div>
            <div style="min-width:0;">
              <div style="font-weight:700;font-size:13.5px;color:var(--text-1);display:flex;align-items:center;gap:5px;">
                <?= e($ownerUser->name) ?>
                <?php if ($ownerUser->isVerified()): ?>
                  <i class="fa-solid fa-circle-check" style="color:#0ea5e9;font-size:12px;" title="Verified Neighbor"></i>
                <?php endif; ?>
              </div>
              <div style="font-size:12px;color:var(--text-3);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                <?= e($ownerUser->communityLabel()) ?>
              </div>
            </div>
          </div>
          <i class="fa-solid fa-chevron-right" style="color:var(--text-3);font-size:12px;"></i>
        </a>
      </section>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php if ($isBizOwner): ?>
<div class="biz-edit-modal-overlay" id="bizEditModalOverlay" role="dialog" aria-modal="true" aria-labelledby="bizEditTitle">
  <div class="biz-edit-modal">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
      <h3 id="bizEditTitle" style="margin:0;color:var(--text-1);"><i class="fa-solid fa-pen-to-square" style="color:var(--accent);margin-right:6px;"></i>Update Business Info</h3>
      <button type="button" id="closeBizEditModal" aria-label="Close" style="width:32px;height:32px;border-radius:50%;border:1px solid var(--border);background:var(--surface-2);color:var(--text-1);cursor:pointer;"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <form action="/businesses/<?= (int) $business->id ?>/update" method="POST">
      <?= csrf_field() ?>
      <div class="biz-edit-field">
        <label for="bizStatus">Status</label>
        <select id="bizStatus" name="status">
          <?php foreach (['Open Now', 'Closed Today', 'Temporarily Closed', 'By Appointment'] as $st): ?>
            <option value="<?= e($st) ?>" <?= ($business->status ?? '') === $st ? 'selected' : '' ?>><?= e($st) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="biz-edit-field">
        <label for="bizHours">Opening Hours</label>
        <input type="text" id="bizHours" name="opening_hours" value="<?= e($business->opening_hours ?? '') ?>" />
      </div>
      <div class="biz-edit-field">
        <label for="bizPrice">Price Range</label>
        <input type="text" id="bizPrice" name="price_range" value="<?= e($business->price_range ?? '') ?>" />
      </div>
      <div class="biz-edit-field">
        <label for="bizAddress">Address</label>
        <input type="text" id="bizAddress" name="address" value="<?= e($business->address ?? '') ?>" required />
      </div>
      <div class="biz-edit-field">
        <label for="bizPhone">Phone</label>
        <input type="text" id="bizPhone" name="phone" value="<?= e($business->phone ?? '') ?>" />
      </div>
      <div class="biz-edit-field">
        <label for="bizDescription">Description</label>
        <textarea id="bizDescription" name="description" rows="3"><?= e($business->description ?? '') ?></textarea>
      </div>
      <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:16px;">
        <button type="button" class="biz-act-btn" id="cancelBizEditModal">Cancel</button>
        <button type="submit" class="biz-act-btn primary">Save &amp; Notify Followers</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<?php $this->section('scripts'); ?>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const bizCsrf = '<?= csrf_token() ?>';

    const followBtn = document.querySelector('.js-follow-business');
    if (followBtn) {
      followBtn.addEventListener('click', async (e) => {
        e.preventDefault();
        if (followBtn.disabled) return;
        const bizId = followBtn.dataset.businessId;
        if (!bizId) return;

        followBtn.disabled = true;
        try {
          const res = await fetch(`/api/businesses/${encodeURIComponent(bizId)}/follow`, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': bizCsrf, 'Accept': 'application/json' },
            body: JSON.stringify({ _csrf_token: bizCsrf })
          });
          const data = await res.json().catch(() => ({}));
          if (!res.ok || !data.ok) return;

          const following = !!data.following;
          followBtn.classList.toggle('following', following);
          followBtn.classList.toggle('primary', !following);
          followBtn.setAttribute('aria-pressed', following ? 'true' : 'false');
          const lbl = followBtn.querySelector('.js-follow-label');
          if (lbl) lbl.textContent = following ? 'Following' : 'Follow';
          const cnt = document.getElementById('businessFollowersCount');
          if (cnt && typeof data.followers_count === 'number') {
            cnt.textContent = `(${data.followers_count})`;
          }
        } finally {
          followBtn.disabled = false;
        }
      });
    }

    const editOverlay = document.getElementById('bizEditModalOverlay');
    const openEditBtn = document.getElementById('openBizEditModal');
    const closeEditBtn = document.getElementById('closeBizEditModal');
    const cancelEditBtn = document.getElementById('cancelBizEditModal');
    const closeEditModal = () => editOverlay && editOverlay.classList.remove('open');

    openEditBtn?.addEventListener('click', () => editOverlay?.classList.add('open'));
    closeEditBtn?.addEventListener('click', closeEditModal);
    cancelEditBtn?.addEventListener('click', closeEditModal);
    editOverlay?.addEventListener('click', (e) => { if (e.target === editOverlay) closeEditModal(); });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && editOverlay?.classList.contains('open')) closeEditModal();
    });

    const msgOwnerBtn = document.getElementById('msgBizOwnerBtn');
    msgOwnerBtn?.addEventListener('click', () => {
      const oid = Number(msgOwnerBtn.dataset.ownerId || 0);
      if (window.VicinityMessenger && oid > 0) {
        window.VicinityMessenger.openChat(oid);
      } else {
        window.VicinityMessenger?.toggleDock?.();
      }
    });

    // ── Real-Time Business Reviews ────────────────────────────────────
    const bizId = <?= (int) $business->id ?>;
    let revData = <?= json_encode($reviewsPayload ?? ['average' => 0, 'count' => 0, 'distribution' => [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0], 'is_owner' => false, 'my_review' => null, 'reviews' => []]) ?>;
    let selectedStar = revData.my_review ? Number(revData.my_review.rating) : 5;
    const escR = (s) => String(s == null ? "" : s).replace(/[&<>"']/g, c => ({ "&":"&amp;","<":"&lt;",">":"&gt;","\"":"&quot;","'":"&#39;" }[c]));

    function paintStars(rating) {
      document.querySelectorAll("#starPicker i").forEach(i => {
        i.style.color = Number(i.dataset.star) <= rating ? "#f59e0b" : "var(--text-3)";
      });
    }

    function starsHtml(n) {
      let out = "";
      for (let i = 1; i <= 5; i++) {
        out += `<i class="fa-solid fa-star" style="color:${i <= Math.round(n) ? '#f59e0b' : 'var(--border)'};font-size:12px;"></i>`;
      }
      return out;
    }

    function renderReviews() {
      const avg = Number(revData.average || 0);
      const cnt = Number(revData.count || 0);
      const hAvg = document.getElementById("bizRatingAvg");
      const hCnt = document.getElementById("bizRatingCnt");
      if (hAvg) hAvg.textContent = avg.toFixed(1);
      if (hCnt) hCnt.textContent = String(cnt);

      const bigAvg = document.getElementById("revAvgBig");
      const bigStars = document.getElementById("revStarsBig");
      const bigCnt = document.getElementById("revCountBig");
      if (bigAvg) bigAvg.textContent = avg.toFixed(1);
      if (bigStars) bigStars.innerHTML = starsHtml(avg);
      if (bigCnt) bigCnt.textContent = `${cnt} review${cnt === 1 ? "" : "s"}`;

      const distEl = document.getElementById("revDistBars");
      if (distEl) {
        const dist = revData.distribution || {};
        distEl.innerHTML = [5,4,3,2,1].map(s => {
          const c = Number(dist[s] || 0);
          const pct = cnt > 0 ? Math.round((c / cnt) * 100) : 0;
          return `<div style="display:flex;align-items:center;gap:8px;font-size:12px;color:var(--text-2);">
            <span style="width:28px;font-weight:700;">${s} ★</span>
            <div style="flex:1;height:8px;border-radius:999px;background:var(--surface-3);overflow:hidden;">
              <div style="width:${pct}%;height:100%;background:#f59e0b;border-radius:999px;transition:width .25s ease;"></div>
            </div>
            <span style="width:24px;text-align:right;color:var(--text-3);">${c}</span>
          </div>`;
        }).join("");
      }

      const listEl = document.getElementById("revList");
      if (!listEl) return;
      const list = Array.isArray(revData.reviews) ? revData.reviews : [];
      if (list.length === 0) {
        listEl.innerHTML = `<div style="padding:20px;text-align:center;color:var(--text-3);background:var(--surface-2);border:1px dashed var(--border);border-radius:12px;">No reviews yet. Be the first neighbor to review ${escR(<?= json_encode($business->name) ?>)}!</div>`;
        return;
      }
      listEl.innerHTML = list.map(r => `
        <div style="background:var(--surface-2);border:1px solid var(--border-light);border-radius:14px;padding:14px 16px;">
          <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-bottom:6px;">
            <div style="display:flex;align-items:center;gap:10px;">
              <div style="width:36px;height:36px;border-radius:50%;background:var(--accent);color:#fff;font-weight:700;font-size:12px;display:flex;align-items:center;justify-content:center;">${escR(r.initials)}</div>
              <div>
                <div style="font-weight:700;color:var(--text-1);display:flex;align-items:center;gap:5px;">
                  ${escR(r.author_name)}
                  ${r.author_verified ? '<i class="fa-solid fa-circle-check" style="color:#0ea5e9;font-size:12px;" title="Verified Neighbor"></i>' : ''}
                </div>
                <div style="font-size:11.5px;color:var(--text-3);">${escR(r.created_label)}</div>
              </div>
            </div>
            <div style="display:flex;align-items:center;gap:8px;">
              <span>${starsHtml(r.rating)}</span>
              ${r.is_mine ? `<button type="button" class="js-del-rev" data-id="${r.id}" style="border:none;background:transparent;color:#ef4444;cursor:pointer;font-size:12px;font-weight:600;">Delete</button>` : ''}
            </div>
          </div>
          ${r.title ? `<div style="font-weight:700;color:var(--text-1);margin-bottom:4px;">${escR(r.title)}</div>` : ''}
          <p style="margin:0;color:var(--text-2);font-size:13.5px;line-height:1.55;">${escR(r.body)}</p>
          ${r.owner_reply ? `
            <div style="margin-top:10px;padding:10px 12px;border-left:3px solid var(--accent);background:var(--surface);border-radius:8px;font-size:13px;">
              <strong style="color:var(--accent);">Owner reply</strong> <span style="color:var(--text-3);font-size:11px;">&bull; ${escR(r.owner_replied_at || "")}</span>
              <div style="color:var(--text-2);margin-top:3px;">${escR(r.owner_reply)}</div>
            </div>
          ` : (revData.is_owner ? `
            <form class="js-owner-reply-form" data-id="${r.id}" style="margin-top:10px;display:flex;gap:8px;">
              <input type="text" name="reply" placeholder="Reply as the business owner..." required style="flex:1;padding:7px 11px;border-radius:999px;border:1px solid var(--border);background:var(--surface);color:var(--text-1);font-family:inherit;font-size:12.5px;" />
              <button type="submit" style="padding:7px 14px;border:none;border-radius:999px;background:var(--accent);color:#fff;font-size:12px;font-weight:700;cursor:pointer;">Reply</button>
            </form>
          ` : '')}
        </div>
      `).join("");
    }

    const starPicker = document.getElementById("starPicker");
    if (starPicker) {
      paintStars(selectedStar);
      starPicker.addEventListener("click", (e) => {
        const star = e.target.closest("[data-star]");
        if (!star) return;
        selectedStar = Number(star.dataset.star);
        paintStars(selectedStar);
      });
    }

    if (revData.my_review) {
      const t = document.getElementById("revTitle");
      const b = document.getElementById("revBody");
      if (t) t.value = revData.my_review.title || "";
      if (b) b.value = revData.my_review.body || "";
    }

    document.getElementById("bizReviewForm")?.addEventListener("submit", async (e) => {
      e.preventDefault();
      const msgEl = document.getElementById("revFormMsg");
      const btn = document.getElementById("revSubmitBtn");
      btn.disabled = true;
      try {
        const res = await fetch(`/api/businesses/${bizId}/reviews`, {
          method: "POST",
          credentials: "same-origin",
          headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": bizCsrf },
          body: JSON.stringify({
            _csrf_token: bizCsrf,
            rating: selectedStar,
            title: document.getElementById("revTitle").value.trim(),
            body: document.getElementById("revBody").value.trim()
          })
        });
        const data = await res.json();
        msgEl.style.display = "block";
        msgEl.style.color = res.ok ? "#16a34a" : "#ef4444";
        msgEl.textContent = data.message || data.error || "Saved";
        if (res.ok && data.ok) {
          revData = data;
          renderReviews();
        }
      } finally {
        btn.disabled = false;
      }
    });

    document.getElementById("revList")?.addEventListener("click", async (e) => {
      const del = e.target.closest(".js-del-rev");
      if (!del) return;
      if (!confirm("Delete your review?")) return;
      const res = await fetch(`/api/businesses/${bizId}/reviews/${del.dataset.id}/delete`, {
        method: "POST",
        credentials: "same-origin",
        headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": bizCsrf },
        body: JSON.stringify({ _csrf_token: bizCsrf })
      });
      const data = await res.json();
      if (res.ok && data.ok) { revData = data; renderReviews(); }
    });

    document.getElementById("revList")?.addEventListener("submit", async (e) => {
      const form = e.target.closest(".js-owner-reply-form");
      if (!form) return;
      e.preventDefault();
      const input = form.querySelector("input[name='reply']");
      const res = await fetch(`/api/businesses/${bizId}/reviews/${form.dataset.id}/reply`, {
        method: "POST",
        credentials: "same-origin",
        headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": bizCsrf },
        body: JSON.stringify({ _csrf_token: bizCsrf, reply: input.value.trim() })
      });
      const data = await res.json();
      if (res.ok && data.ok) { revData = data; renderReviews(); }
    });

    renderReviews();
  });
</script>
<?php $this->endSection(); ?>
