<?php $this->extend('layouts.main'); ?>

<?php $this->section('container_class'); ?>business-container<?php $this->endSection(); ?>

<?php $this->section('styles'); ?>
<style>
/* ── Business Detail: Cover & Logo ──────────────────────────────── */
.detail-thumb.biz-cover-wrap {
  position: relative;
  overflow: visible; /* allow logo badge to bleed out */
}
.biz-cover-img {
  width: 100%;
  height: 260px;
  object-fit: cover;
  border-radius: 16px;
  display: block;
}
.biz-cover-placeholder {
  object-fit: contain;
  background: #F0FDF4;
  padding: 1.5rem;
}
.biz-logo-badge {
  position: absolute;
  bottom: -1.5rem;
  left: 1.5rem;
  width: 72px;
  height: 72px;
  border-radius: 50%;
  border: 3px solid #fff;
  overflow: hidden;
  box-shadow: 0 4px 12px rgba(0, 0, 0, .18);
  background: #fff;
  z-index: 2;
}
.biz-logo-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}
.biz-logo-placeholder {
  object-fit: contain;
  padding: 4px;
}
.btn-follow.following {
  border-color: #e74c3c !important;
  color: #e74c3c !important;
  background: rgba(231, 76, 60, 0.08) !important;
}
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
.biz-edit-modal-overlay.open {
  display: flex;
}
.biz-edit-modal {
  width: 100%;
  max-width: 560px;
  max-height: 90vh;
  overflow-y: auto;
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: 16px;
  padding: 20px;
  box-shadow: 0 24px 60px rgba(0, 0, 0, 0.4);
}
.biz-edit-modal-head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 14px;
}
.biz-edit-modal-head h3 {
  margin: 0;
  font-size: 1.08rem;
  color: var(--text-1);
}
.biz-edit-close {
  width: 32px;
  height: 32px;
  border-radius: 50%;
  border: 1px solid var(--border);
  background: var(--surface-2);
  color: var(--text-1);
  cursor: pointer;
}
.biz-edit-field {
  margin-bottom: 12px;
}
.biz-edit-field label {
  display: block;
  font-size: 0.82rem;
  font-weight: 600;
  color: var(--text-2);
  margin-bottom: 5px;
}
.biz-edit-field input,
.biz-edit-field select,
.biz-edit-field textarea {
  width: 100%;
  padding: 9px 12px;
  border-radius: 10px;
  border: 1px solid var(--border);
  background: var(--surface-2);
  color: var(--text-1);
  font-family: inherit;
  font-size: 0.9rem;
}
</style>
<?php $this->endSection(); ?>

        <div class="business-content">

          <!-- ── Back Button & Hero ───────────────────────────────────── -->
          <section class="business-hero">
            <a href="/businesses" class="back-link">
              <i class="fa-solid fa-arrow-left"></i> Back to Directory
            </a>
            <span class="hero-tag">
              <i class="fa-solid fa-shop"></i> Local Marketplace
            </span>
            <h1><?= e($business->name) ?></h1>
          </section>

          <!-- ── Business Details ─────────────────────────────────────── -->
          <section class="business-details">

            <!-- Cover Image / Hero Thumbnail -->
            <?php $coverSrc = $business->cover_image ?: $business->image ?: null; ?>
            <?php $logoSrc  = $business->logo ?: null; ?>
            <div class="detail-hero">
              <div class="detail-thumb biz-cover-wrap">
                <!-- Cover: uploaded image or SVG placeholder — never Unsplash -->
                <img
                  src="<?= e($coverSrc ?: '/img/placeholder-cover.svg') ?>"
                  alt="<?= e($business->name) ?>"
                  class="biz-cover-img<?= $coverSrc ? '' : ' biz-cover-placeholder' ?>"
                />
                <span class="detail-badge"><?= e($business->category) ?></span>
                <span class="detail-status">
                  <i class="fa-solid fa-circle"></i> <?= e($business->status ?: 'Open Now') ?>
                </span>

                <!-- Logo: always rendered — uploaded image or SVG placeholder -->
                <div class="biz-logo-badge">
                  <img
                    src="<?= e($logoSrc ?: '/img/placeholder-logo.svg') ?>"
                    alt="<?= e($business->name) ?> logo"
                    class="biz-logo-img<?= $logoSrc ? '' : ' biz-logo-placeholder' ?>"
                  />
                </div>
              </div>

              <div class="detail-info" style="padding-top:1.75rem;">
                <div class="detail-rating">
                  <i class="fa-solid fa-star"></i>
                  <span>
                    <strong><?= number_format((float) ($business->rating ?? 5.0), 1) ?></strong>
                    (<?= (int) ($business->reviews_count ?? 0) ?> reviews)
                  </span>
                </div>
                <p class="detail-location">
                  <i class="fa-solid fa-location-dot"></i> <?= e($business->address) ?>
                </p>
                <?php if (!empty($business->price_range)): ?>
                  <p class="detail-location" style="margin-top:.4rem;">
                    <i class="fa-solid fa-tag"></i> <?= e($business->price_range) ?>
                  </p>
                <?php endif; ?>
                <?php if (!empty($business->opening_hours)): ?>
                  <p class="detail-location" style="margin-top:.4rem;">
                    <i class="fa-regular fa-clock"></i> <?= e($business->opening_hours) ?>
                  </p>
                <?php endif; ?>
              </div>
            </div>

            <!-- Action Buttons -->
            <?php
              $bizFollowing   = !empty($isFollowing);
              $followersCount = (int) ($followersCount ?? 0);
              $isBizOwner     = auth()->check() && (int) auth()->id() === (int) ($business->user_id ?? 0);
            ?>
            <div class="detail-actions">
              <button type="button"
                      class="btn-follow js-follow-business<?= $bizFollowing ? ' following' : '' ?>"
                      data-business-id="<?= (int) $business->id ?>"
                      aria-pressed="<?= $bizFollowing ? 'true' : 'false' ?>">
                <i class="fa-solid fa-heart"></i>
                <span class="js-follow-label"><?= $bizFollowing ? 'Following' : 'Follow' ?></span>
                <span id="businessFollowersCount" style="opacity:0.8;font-size:0.85em;">(<?= $followersCount ?>)</span>
              </button>
              <a href="#" class="btn-message">
                <i class="fa-solid fa-message"></i> Message
              </a>
              <?php if ($isBizOwner): ?>
                <button type="button" class="btn-message" id="openBizEditModal">
                  <i class="fa-solid fa-pen-to-square"></i> Update Info
                </button>
              <?php endif; ?>
              <?php $bizSaved = !empty($isSaved); ?>
              <button type="button"
                      class="btn-bookmark-detail js-bookmark-btn<?= $bizSaved ? ' saved is-saved' : '' ?>"
                      data-item-type="business"
                      data-item-id="<?= (int) $business->id ?>"
                      aria-pressed="<?= $bizSaved ? 'true' : 'false' ?>"
                      aria-label="<?= $bizSaved ? 'Remove bookmark' : 'Save Business' ?>">
                <i class="<?= $bizSaved ? 'fa-solid' : 'fa-regular' ?> fa-bookmark"></i>
                <span class="js-bookmark-label"><?= $bizSaved ? 'Saved' : 'Save' ?></span>
              </button>
              <?php if (!empty($business->website)): ?>
                <a href="<?= e($business->website) ?>" target="_blank" rel="noopener noreferrer" class="btn-message">
                  <i class="fa-solid fa-globe"></i> Website
                </a>
              <?php endif; ?>
            </div>

            <!-- About -->
            <?php if (!empty($business->description)): ?>
            <div class="detail-description">
              <h2>About <?= e($business->name) ?></h2>
              <p><?= nl2br(e($business->description)) ?></p>
            </div>
            <?php endif; ?>

            <!-- ── Products & Pricing (only shown when data exists) ──── -->
            <?php if (!empty($products)): ?>
            <div class="detail-section">
              <h2>Products &amp; Pricing</h2>
              <div class="menu-grid">
                <?php foreach ($products as $product): ?>
                  <div class="menu-item">
                    <div style="flex:1;min-width:0;">
                      <span class="menu-name"><?= e($product->name) ?></span>
                      <?php if (!empty($product->description)): ?>
                        <p style="font-size:.8rem;color:var(--text-secondary);margin:.2rem 0 0;line-height:1.4;">
                          <?= e($product->description) ?>
                        </p>
                      <?php endif; ?>
                    </div>
                    <?php if (!empty($product->price)): ?>
                      <span class="menu-price"><?= e($product->price) ?></span>
                    <?php endif; ?>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
            <?php endif; ?>

            <!-- ── Services (only shown when data exists) ─────────────── -->
            <?php if (!empty($services)): ?>
            <div class="detail-section">
              <h2>Our Services</h2>
              <div class="services-list">
                <?php foreach ($services as $srv): ?>
                  <div class="service-item">
                    <i class="fa-solid <?= e($srv->icon ?: 'fa-circle-check') ?>"></i>
                    <div style="flex:1;min-width:0;">
                      <span><?= e($srv->name) ?></span>
                      <?php if (!empty($srv->description)): ?>
                        <p style="font-size:.78rem;color:var(--text-secondary);margin:.15rem 0 0;line-height:1.4;">
                          <?= e($srv->description) ?>
                        </p>
                      <?php endif; ?>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
            <?php endif; ?>

            <!-- ── Opening Hours ───────────────────────────────────────── -->
            <?php $hoursSchedule = $business->getHoursSchedule(); ?>
            <?php if (!empty($hoursSchedule)): ?>
            <div class="detail-section">
              <h2>Opening Hours</h2>
              <div class="hours-grid">
                <?php foreach ($hoursSchedule as $sched): ?>
                  <div class="hour-item">
                    <span><?= e($sched['days']) ?></span>
                    <span><?= e($sched['hours']) ?></span>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
            <?php endif; ?>

            <!-- ── Contact ────────────────────────────────────────────── -->
            <?php $hasContact = !empty($business->phone) || !empty($business->email) || !empty($business->website); ?>
            <?php if ($hasContact): ?>
            <div class="detail-section contact-section">
              <h2>Contact Us</h2>
              <div class="contact-info">
                <?php if (!empty($business->phone)): ?>
                  <div class="contact-item">
                    <i class="fa-solid fa-phone"></i>
                    <a href="tel:<?= e($business->phone) ?>"><?= e($business->phone) ?></a>
                  </div>
                <?php endif; ?>
                <?php if (!empty($business->email)): ?>
                  <div class="contact-item">
                    <i class="fa-solid fa-envelope"></i>
                    <a href="mailto:<?= e($business->email) ?>"><?= e($business->email) ?></a>
                  </div>
                <?php endif; ?>
                <?php if (!empty($business->website)): ?>
                  <div class="contact-item">
                    <i class="fa-solid fa-globe"></i>
                    <a href="<?= e($business->website) ?>" target="_blank" rel="noopener noreferrer">
                      <?= e(preg_replace('#^https?://#', '', $business->website)) ?>
                    </a>
                  </div>
                <?php endif; ?>
              </div>
            </div>
            <?php endif; ?>

          </section>
        </div>

        <?php if (!empty($isBizOwner)): ?>
        <div class="biz-edit-modal-overlay" id="bizEditModalOverlay" role="dialog" aria-modal="true" aria-labelledby="bizEditTitle">
          <div class="biz-edit-modal">
            <div class="biz-edit-modal-head">
              <h3 id="bizEditTitle"><i class="fa-solid fa-pen-to-square" style="color:var(--accent);margin-right:6px;"></i>Update Business Information</h3>
              <button type="button" class="biz-edit-close" id="closeBizEditModal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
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
                <button type="button" class="btn-message" id="cancelBizEditModal">Cancel</button>
                <button type="submit" class="btn-follow" style="background:var(--accent);color:#fff;border-color:var(--accent);cursor:pointer;">Save &amp; Notify Followers</button>
              </div>
            </form>
          </div>
        </div>
        <?php endif; ?>

<?php $this->section('scripts'); ?>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const bizCsrf = '<?= csrf_token() ?>';
    const backLink = document.querySelector('.back-link');
    if (backLink) {
      backLink.addEventListener('click', (e) => {
        if (window.history.length > 1) {
          e.preventDefault();
          window.history.back();
        }
      });
    }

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
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': bizCsrf,
              'Accept': 'application/json'
            },
            body: JSON.stringify({ _csrf_token: bizCsrf })
          });
          const data = await res.json().catch(() => ({}));
          if (!res.ok || !data.ok) return;

          const following = !!data.following;
          followBtn.classList.toggle('following', following);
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

    if (openEditBtn && editOverlay) {
      openEditBtn.addEventListener('click', () => editOverlay.classList.add('open'));
    }
    if (closeEditBtn) closeEditBtn.addEventListener('click', closeEditModal);
    if (cancelEditBtn) cancelEditBtn.addEventListener('click', closeEditModal);
    if (editOverlay) {
      editOverlay.addEventListener('click', (e) => {
        if (e.target === editOverlay) closeEditModal();
      });
    }
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && editOverlay && editOverlay.classList.contains('open')) {
        closeEditModal();
      }
    });

    const messageBtn = document.querySelector('.btn-message:not(#openBizEditModal):not(#cancelBizEditModal)');
    if (messageBtn) {
      messageBtn.addEventListener('click', (e) => {
        if (messageBtn.href && messageBtn.href !== '#') return; // let website links pass
        e.preventDefault();
        const messengerToggle = document.getElementById('messengerToggle');
        if (messengerToggle) messengerToggle.click();
      });
    }
  });
</script>
<?php $this->endSection(); ?>
