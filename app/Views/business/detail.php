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
            <h1>
              <?= e($business->name) ?>
              <?php if ($business->isVerified()): ?>
                <i class="fa-solid fa-circle-check" style="color:#0ea5e9;font-size:0.75em;vertical-align:middle;" title="Verified Local Business"></i>
              <?php endif; ?>
            </h1>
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
                <div class="detail-rating" id="bizHeaderRating">
                  <i class="fa-solid fa-star"></i>
                  <span>
                    <strong id="bizRatingAvg"><?= number_format((float) ($reviewsPayload['average'] ?? $business->rating ?? 0), 1) ?></strong>
                    (<span id="bizRatingCnt"><?= (int) ($reviewsPayload['count'] ?? $business->reviews_count ?? 0) ?></span> reviews)
                  </span>
                  <?php if ($business->isVerified()): ?>
                    <span style="margin-left:10px;display:inline-flex;align-items:center;gap:5px;padding:3px 9px;border-radius:999px;background:rgba(14,165,233,0.15);color:#0ea5e9;font-size:11.5px;font-weight:700;">
                      <i class="fa-solid fa-circle-check"></i> Verified
                    </span>
                  <?php endif; ?>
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
                <?php if (!$business->isVerified()): ?>
                  <a href="/verification" class="btn-message" style="border-color:#0ea5e9;color:#0ea5e9;">
                    <i class="fa-solid fa-shield-check"></i> <?= !empty($hasPendingVerify) ? 'Verification Pending' : 'Get Verified' ?>
                  </a>
                <?php endif; ?>
              <?php endif; ?>
              <button type="button"
                      class="btn-bookmark-detail js-external-share"
                      data-share-url="/businesses/<?= (int) $business->id ?>"
                      data-share-title="<?= e($business->name . ' on Vicinity') ?>"
                      data-share-type="business"
                      data-share-id="<?= (int) $business->id ?>">
                <i class="fa-solid fa-share-nodes"></i> Share
              </button>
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

            <!-- ── Customer Reviews & Ratings (Real-Time) ─────────────── -->
            <div class="detail-section" id="reviews">
              <h2>Customer Reviews &amp; Ratings</h2>
              <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:18px;margin-bottom:20px;align-items:center;">
                <div style="text-align:center;padding:18px;border-radius:14px;background:var(--surface-2);border:1px solid var(--border);">
                  <div style="font-size:2.4rem;font-weight:800;color:var(--text-1);line-height:1;" id="revAvgBig">0.0</div>
                  <div id="revStarsBig" style="color:#f59e0b;font-size:15px;margin:6px 0;"></div>
                  <div style="font-size:12.5px;color:var(--text-3);" id="revCountBig">0 reviews</div>
                </div>
                <div id="revDistBars" style="display:flex;flex-direction:column;gap:6px;"></div>
              </div>

              <?php if (!$isBizOwner): ?>
                <form id="bizReviewForm" style="background:var(--surface-2);border:1px solid var(--border);border-radius:14px;padding:16px;margin-bottom:20px;">
                  <div style="font-weight:700;color:var(--text-1);margin-bottom:8px;">Write or update your review</div>
                  <div id="starPicker" style="display:flex;gap:6px;font-size:22px;color:var(--text-3);cursor:pointer;margin-bottom:10px;">
                    <?php for ($s = 1; $s <= 5; $s++): ?>
                      <i class="fa-solid fa-star" data-star="<?= $s ?>"></i>
                    <?php endfor; ?>
                  </div>
                  <input type="text" id="revTitle" maxlength="120" placeholder="Short headline (optional)" style="width:100%;padding:9px 12px;border-radius:10px;border:1px solid var(--border);background:var(--surface);color:var(--text-1);font-family:inherit;margin-bottom:8px;" />
                  <textarea id="revBody" rows="3" maxlength="1500" placeholder="Share your experience with neighbors..." required style="width:100%;padding:9px 12px;border-radius:10px;border:1px solid var(--border);background:var(--surface);color:var(--text-1);font-family:inherit;margin-bottom:8px;"></textarea>
                  <div id="revFormMsg" style="font-size:12.5px;margin-bottom:8px;display:none;"></div>
                  <button type="submit" id="revSubmitBtn" style="padding:9px 18px;border:none;border-radius:999px;background:var(--accent);color:#fff;font-weight:700;cursor:pointer;font-family:inherit;">
                    <i class="fa-solid fa-paper-plane"></i> Submit Review
                  </button>
                </form>
              <?php endif; ?>

              <div id="revList" style="display:flex;flex-direction:column;gap:12px;"></div>
            </div>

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
        <div style="background:var(--surface-2);border:1px solid var(--border);border-radius:14px;padding:14px 16px;">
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
