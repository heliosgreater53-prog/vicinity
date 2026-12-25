<?php $this->extend('layouts.main'); ?>

<?php $this->section('container_class'); ?>business-container<?php $this->endSection(); ?>

<?php $this->section('styles'); ?>
<style>
  .store-detail-layout {
    display: grid;
    grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr);
    gap: 24px;
    margin-top: 16px;
  }
  @media (max-width: 860px) { .store-detail-layout { grid-template-columns: 1fr; } }
  .store-gallery-card, .store-info-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r-xl);
    padding: 20px;
    box-shadow: var(--shadow-sm);
  }
  .store-main-img {
    width: 100%;
    height: 360px;
    object-fit: cover;
    border-radius: var(--r-lg);
    background: var(--surface-2);
    display: block;
  }
  .store-thumbs {
    display: flex;
    gap: 10px;
    margin-top: 12px;
    overflow-x: auto;
  }
  .store-thumbs img {
    width: 68px;
    height: 68px;
    object-fit: cover;
    border-radius: var(--r-md);
    border: 2px solid transparent;
    cursor: pointer;
    opacity: 0.78;
    transition: all var(--t-fast);
  }
  .store-thumbs img.active, .store-thumbs img:hover { border-color: var(--accent); opacity: 1; }
  .store-detail-price {
    font-size: 28px;
    font-weight: 800;
    color: var(--accent-dark);
    margin: 8px 0 12px;
  }
  [data-theme="dark"] .store-detail-price { color: #4ade80; }
  .store-pill-row { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 14px; }
  .store-tag {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 11px;
    border-radius: var(--r-full);
    background: var(--surface-2);
    border: 1px solid var(--border);
    font-size: 12px;
    font-weight: 600;
    color: var(--text-2);
  }
  .store-tag.status-active { background: rgba(34,197,94,0.14); color: #16a34a; border-color: rgba(34,197,94,0.3); }
  .store-tag.status-reserved { background: rgba(245,158,11,0.15); color: #d97706; border-color: rgba(245,158,11,0.3); }
  .store-tag.status-sold { background: rgba(239,68,68,0.15); color: #dc2626; border-color: rgba(239,68,68,0.3); }
  .store-seller-box {
    margin-top: 18px;
    padding: 14px;
    border-radius: var(--r-lg);
    background: var(--surface-2);
    border: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
  }
  .store-btn-row { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 16px; }
  .store-action-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 10px 16px;
    border-radius: var(--r-md);
    border: 1.5px solid var(--border);
    background: var(--surface);
    color: var(--text-1);
    font-weight: 600;
    font-size: 13.5px;
    cursor: pointer;
    text-decoration: none;
    font-family: inherit;
    transition: all var(--t-fast);
  }
  .store-action-btn:hover { border-color: var(--accent); color: var(--accent); background: var(--accent-light); }
  .store-action-btn.primary { background: var(--accent); border-color: var(--accent); color: #fff; }
  .store-action-btn.primary:hover { background: var(--accent-dark); color: #fff; }
  .store-action-btn.danger:hover { border-color: #ef4444; color: #ef4444; background: rgba(239,68,68,0.1); }
</style>
<?php $this->endSection(); ?>

<?php
  $images = $item->images();
  $mainImg = $images[0] ?? '/img/placeholder-cover.svg';
  $iid = (int) $item->id;
?>

<div class="business-content">
  <a href="/store" class="back-link" style="display:inline-flex;align-items:center;gap:6px;color:var(--text-2);text-decoration:none;font-weight:600;">
    <i class="fa-solid fa-arrow-left"></i> Back to Vicinity Store
  </a>

  <div class="store-detail-layout">
    <div class="store-gallery-card">
      <img src="<?= e($mainImg) ?>" alt="<?= e($item->title) ?>" class="store-main-img" id="storeMainImg" />
      <?php if (count($images) > 1): ?>
        <div class="store-thumbs">
          <?php foreach ($images as $idx => $src): ?>
            <img src="<?= e($src) ?>" alt="Thumb <?= $idx + 1 ?>" class="<?= $idx === 0 ? 'active' : '' ?>" onclick="document.getElementById('storeMainImg').src=this.src;this.parentElement.querySelectorAll('img').forEach(i=>i.classList.remove('active'));this.classList.add('active');" />
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <div style="margin-top:20px;">
        <h3 style="margin:0 0 8px;color:var(--text-1);font-size:15px;">Description</h3>
        <p style="margin:0;color:var(--text-2);line-height:1.65;white-space:pre-line;"><?= e($item->description) ?></p>
      </div>
    </div>

    <div class="store-info-card">
      <div class="store-pill-row">
        <span class="store-tag status-<?= e($item->status) ?>" id="storeStatusBadge">
          <i class="fa-solid fa-circle" style="font-size:7px;"></i> <?= e(ucfirst($item->status)) ?>
        </span>
        <span class="store-tag"><i class="fa-solid fa-tag"></i> <?= e($item->category) ?></span>
        <span class="store-tag"><?= e($item->conditionLabel()) ?></span>
      </div>

      <h1 style="margin:0;font-size:1.5rem;color:var(--text-1);line-height:1.25;"><?= e($item->title) ?></h1>
      <div class="store-detail-price"><?= e($item->formattedPrice()) ?></div>

      <div style="display:flex;flex-direction:column;gap:8px;font-size:13.5px;color:var(--text-2);">
        <div><i class="fa-solid fa-location-dot" style="color:var(--accent);width:18px;"></i> <?= e($item->location) ?></div>
        <div><i class="fa-regular fa-clock" style="width:18px;"></i> Listed <?= date('M j, Y', strtotime((string) $item->created_at)) ?></div>
        <div><i class="fa-regular fa-eye" style="width:18px;"></i> <?= (int) ($item->views_count ?? 0) ?> views</div>
        <?php if (!empty($item->contact_phone)): ?>
          <div><i class="fa-solid fa-phone" style="color:var(--accent);width:18px;"></i> <a href="tel:<?= e($item->contact_phone) ?>" style="color:inherit;"><?= e($item->contact_phone) ?></a></div>
        <?php endif; ?>
      </div>

      <div class="store-btn-row">
        <?php if (!$isOwner && ($item->status ?? 'active') === 'active' && ($item->listing_type ?? 'sell') !== 'swap'): ?>
          <button type="button" class="store-action-btn primary" id="buyDetailBtn">
            <i class="fa-solid fa-bag-shopping"></i> <?= $item->listing_type === 'free' ? 'Claim Free Item' : 'Buy Now' ?>
          </button>
        <?php elseif ($isOwner): ?>
          <span class="store-action-btn" style="opacity:0.75;cursor:default;">
            <i class="fa-solid fa-circle-info"></i> Your Listing
          </span>
        <?php endif; ?>
        <?php if (!$isOwner && $seller): ?>
          <button type="button" class="store-action-btn" onclick="if(window.VicinityMessenger){window.VicinityMessenger.openChat(<?= (int) $seller->id ?>);}">
            <i class="fa-solid fa-comment-dots"></i> Message Seller
          </button>
        <?php endif; ?>
        <button type="button"
                class="store-action-btn js-bookmark-btn<?= $isSaved ? ' saved is-saved' : '' ?>"
                data-item-type="store"
                data-item-id="<?= $iid ?>"
                aria-pressed="<?= $isSaved ? 'true' : 'false' ?>">
          <i class="<?= $isSaved ? 'fa-solid' : 'fa-regular' ?> fa-bookmark"></i>
          <span class="js-bookmark-label"><?= $isSaved ? 'Saved' : 'Save' ?></span>
        </button>
        <button type="button"
                class="store-action-btn js-external-share"
                data-share-url="/store/<?= $iid ?>"
                data-share-title="<?= e($item->title . ' — ' . $item->formattedPrice() . ' on Vicinity Store') ?>"
                data-share-type="store"
                data-share-id="<?= $iid ?>">
          <i class="fa-solid fa-share-nodes"></i> Share
        </button>
      </div>

      <?php if ($isOwner): ?>
        <div style="margin-top:20px;padding-top:16px;border-top:1px solid var(--border-light);">
          <p style="margin:0 0 8px;font-size:12.5px;font-weight:700;color:var(--text-3);text-transform:uppercase;">Manage Listing Status</p>
          <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <?php foreach (['active' => 'Active', 'reserved' => 'Reserved', 'sold' => 'Mark Sold'] as $stKey => $stLbl): ?>
              <button type="button" class="store-action-btn js-store-status-btn<?= $item->status === $stKey ? ' primary' : '' ?>" data-status="<?= $stKey ?>"><?= $stLbl ?></button>
            <?php endforeach; ?>
            <button type="button" class="store-action-btn danger" id="deleteStoreItemBtn"><i class="fa-solid fa-trash"></i> Delete</button>
          </div>
        </div>
      <?php endif; ?>

      <?php if ($seller): ?>
        <div class="store-seller-box">
          <div style="display:flex;align-items:center;gap:10px;">
            <div style="width:42px;height:42px;border-radius:50%;background:var(--accent);color:#fff;font-weight:700;display:flex;align-items:center;justify-content:center;overflow:hidden;">
              <?php if (!empty($seller->avatar)): ?>
                <img src="<?= e($seller->avatar) ?>" alt="" style="width:100%;height:100%;object-fit:cover;" />
              <?php else: ?>
                <?= e(strtoupper(substr($seller->name, 0, 2))) ?>
              <?php endif; ?>
            </div>
            <div>
              <div style="font-weight:700;color:var(--text-1);display:flex;align-items:center;gap:5px;">
                <?= e($seller->name) ?>
                <?php if ($seller->isVerified()): ?>
                  <i class="fa-solid fa-circle-check" style="color:#0ea5e9;" title="Verified Neighbor"></i>
                <?php endif; ?>
              </div>
              <div style="font-size:12px;color:var(--text-3);"><?= e($seller->communityLabel()) ?></div>
            </div>
          </div>
          <a href="/people/<?= (int) $seller->id ?>" class="store-action-btn" style="padding:7px 12px;font-size:12.5px;">Profile</a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php $this->section('scripts'); ?>
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const csrf = "<?= csrf_token() ?>";
    const itemId = <?= $iid ?>;

    document.getElementById("buyDetailBtn")?.addEventListener("click", async () => {
      if (!confirm("Confirm you want to buy/claim this item?")) return;
      const btn = document.getElementById("buyDetailBtn");
      btn.disabled = true;
      const res = await fetch(`/api/store/${itemId}/buy`, {
        method: "POST",
        credentials: "same-origin",
        headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrf },
        body: JSON.stringify({ _csrf_token: csrf })
      });
      const data = await res.json().catch(() => ({}));
      if (res.ok && data.ok) {
        alert(data.message || "Success!");
        window.location.reload();
      } else {
        alert(data.error || "Could not complete purchase.");
        btn.disabled = false;
      }
    });

    document.querySelectorAll(".js-store-status-btn").forEach(btn => {
      btn.addEventListener("click", async () => {
        const status = btn.dataset.status;
        const res = await fetch(`/api/store/${itemId}/status`, {
          method: "POST",
          credentials: "same-origin",
          headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrf },
          body: JSON.stringify({ _csrf_token: csrf, status })
        });
        const data = await res.json().catch(() => ({}));
        if (res.ok && data.ok) {
          document.querySelectorAll(".js-store-status-btn").forEach(b => b.classList.toggle("primary", b.dataset.status === status));
          const badge = document.getElementById("storeStatusBadge");
          if (badge) {
            badge.className = `store-tag status-${status}`;
            badge.innerHTML = `<i class="fa-solid fa-circle" style="font-size:7px;"></i> ${status.charAt(0).toUpperCase() + status.slice(1)}`;
          }
        }
      });
    });

    document.getElementById("deleteStoreItemBtn")?.addEventListener("click", async () => {
      if (!confirm("Delete this Store listing permanently?")) return;
      const res = await fetch(`/api/store/${itemId}/delete`, {
        method: "POST",
        credentials: "same-origin",
        headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrf },
        body: JSON.stringify({ _csrf_token: csrf })
      });
      const data = await res.json().catch(() => ({}));
      if (res.ok && data.ok) window.location.href = data.redirect || "/store";
    });
  });
</script>
<?php $this->endSection(); ?>
