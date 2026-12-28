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
  .store-offers-box {
    margin-top: 18px;
    padding: 15px;
    border-radius: var(--r-lg);
    background: var(--surface-2);
    border: 1px solid var(--border);
  }
  .store-offer-row {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 10px;
    padding: 10px 12px;
    border-radius: var(--r-md);
    background: var(--surface);
    border: 1px solid var(--border-light);
    margin-top: 8px;
    flex-wrap: wrap;
  }
  .store-offer-pill {
    font-size: 10.5px;
    font-weight: 800;
    text-transform: uppercase;
    padding: 2px 8px;
    border-radius: 999px;
  }
  .store-offer-pill.pending  { background: rgba(245,158,11,0.15); color: #b45309; }
  .store-offer-pill.accepted { background: rgba(34,197,94,0.15); color: #15803d; }
  .store-offer-pill.declined { background: rgba(239,68,68,0.14); color: #dc2626; }
  [data-theme="dark"] .store-offer-pill.accepted { color: #4ade80; }
  [data-theme="dark"] .store-offer-pill.pending  { color: #fbbf24; }
  .store-modal-bg {
    position: fixed;
    inset: 0;
    z-index: 1250;
    background: rgba(15, 23, 42, 0.52);
    backdrop-filter: blur(3px);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 16px;
  }
  .store-modal-bg.open { display: flex; }
  .store-modal {
    width: 100%;
    max-width: 460px;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r-xl);
    padding: 22px;
    box-shadow: var(--shadow-xl);
  }
  .store-modal label {
    display: block;
    font-size: 12px;
    font-weight: 700;
    color: var(--text-2);
    margin-bottom: 4px;
  }
  .store-modal input, .store-modal textarea {
    width: 100%;
    padding: 9px 12px;
    border-radius: var(--r-md);
    border: 1.5px solid var(--border);
    background: var(--surface-2);
    color: var(--text-1);
    font-size: 13.5px;
    font-family: inherit;
    outline: none;
  }
  .store-modal input:focus, .store-modal textarea:focus { border-color: var(--accent); background: var(--surface); }
  .store-toast {
    position: fixed;
    top: 84px;
    right: 24px;
    z-index: 9700;
    background: var(--accent);
    color: #fff;
    padding: 11px 16px;
    border-radius: var(--r-md);
    font-size: 13px;
    font-weight: 700;
    box-shadow: var(--shadow-lg);
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .store-toast.error { background: var(--danger); }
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
          <?php if (($item->listing_type ?? 'sell') === 'sell' && (float) ($item->price ?? 0) > 0): ?>
            <button type="button" class="store-action-btn" id="openOfferModalBtn">
              <i class="fa-solid fa-handshake" style="color:var(--accent);"></i> Make Offer
            </button>
          <?php endif; ?>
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
          <p style="margin:0 0 8px;font-size:12.5px;font-weight:700;color:var(--text-3);text-transform:uppercase;">Manage Listing</p>
          <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <?php foreach (['active' => 'Active', 'reserved' => 'Reserved', 'sold' => 'Mark Sold'] as $stKey => $stLbl): ?>
              <button type="button" class="store-action-btn js-store-status-btn<?= $item->status === $stKey ? ' primary' : '' ?>" data-status="<?= $stKey ?>"><?= $stLbl ?></button>
            <?php endforeach; ?>
            <button type="button" class="store-action-btn" id="openEditItemModalBtn"><i class="fa-solid fa-pen"></i> Edit</button>
            <button type="button" class="store-action-btn danger" id="deleteStoreItemBtn"><i class="fa-solid fa-trash"></i> Delete</button>
          </div>
        </div>
      <?php endif; ?>

      <div id="storeOffersWrap"></div>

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

<!-- Make an Offer Modal -->
<div class="store-modal-bg" id="offerModal" role="dialog" aria-modal="true" aria-labelledby="offerModalTitle">
  <div class="store-modal">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
      <h3 id="offerModalTitle" style="margin:0;color:var(--text-1);"><i class="fa-solid fa-handshake" style="color:var(--accent);margin-right:6px;"></i>Make an Offer</h3>
      <button type="button" id="closeOfferModalBtn" style="width:30px;height:30px;border-radius:50%;border:1px solid var(--border);background:var(--surface-2);color:var(--text-1);cursor:pointer;"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <p style="margin:0 0 12px;font-size:12.5px;color:var(--text-3);">Asking price: <strong style="color:var(--text-1);"><?= e($item->formattedPrice()) ?></strong>. Your offer will also appear in your chat with the seller.</p>
    <form id="makeOfferForm" style="display:flex;flex-direction:column;gap:11px;">
      <div>
        <label for="offerAmount">Your Offer (₦) *</label>
        <input type="number" id="offerAmount" name="amount" min="1" step="100" value="<?= max(100, (int) round(((float) ($item->price ?? 0)) * 0.9 / 100) * 100) ?>" required />
      </div>
      <div>
        <label for="offerMessage">Message (optional)</label>
        <textarea id="offerMessage" name="message" rows="2" maxlength="500" placeholder="e.g., Can pick up today around 5pm!"></textarea>
      </div>
      <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:4px;">
        <button type="button" class="store-action-btn" id="cancelOfferModalBtn">Cancel</button>
        <button type="submit" class="store-action-btn primary" id="submitOfferBtn"><i class="fa-solid fa-paper-plane"></i> Send Offer</button>
      </div>
    </form>
  </div>
</div>

<!-- Edit Listing Modal (Owner) -->
<?php if ($isOwner): ?>
<div class="store-modal-bg" id="editItemModal" role="dialog" aria-modal="true" aria-labelledby="editItemModalTitle">
  <div class="store-modal">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
      <h3 id="editItemModalTitle" style="margin:0;color:var(--text-1);"><i class="fa-solid fa-pen" style="color:var(--accent);margin-right:6px;"></i>Edit Listing</h3>
      <button type="button" id="closeEditItemModalBtn" style="width:30px;height:30px;border-radius:50%;border:1px solid var(--border);background:var(--surface-2);color:var(--text-1);cursor:pointer;"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <form id="editItemForm" style="display:flex;flex-direction:column;gap:11px;">
      <div>
        <label for="editTitle">Title *</label>
        <input type="text" id="editTitle" name="title" maxlength="160" value="<?= e($item->title) ?>" required />
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
        <div>
          <label for="editPrice">Price (₦)</label>
          <input type="number" id="editPrice" name="price" min="0" step="100" value="<?= (float) ($item->price ?? 0) ?>" />
        </div>
        <div>
          <label for="editPhone">Phone (optional)</label>
          <input type="text" id="editPhone" name="contact_phone" maxlength="40" value="<?= e($item->contact_phone ?? '') ?>" />
        </div>
      </div>
      <div>
        <label for="editLocation">Location</label>
        <input type="text" id="editLocation" name="location" maxlength="255" value="<?= e($item->location ?? '') ?>" />
      </div>
      <div>
        <label for="editDesc">Description</label>
        <textarea id="editDesc" name="description" rows="3"><?= e($item->description ?? '') ?></textarea>
      </div>
      <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:4px;">
        <button type="button" class="store-action-btn" id="cancelEditItemModalBtn">Cancel</button>
        <button type="submit" class="store-action-btn primary" id="saveEditItemBtn"><i class="fa-solid fa-check"></i> Save Changes</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<?php $this->section('scripts'); ?>
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const csrf = "<?= csrf_token() ?>";
    const itemId = <?= $iid ?>;
    const isOwner = <?= $isOwner ? 'true' : 'false' ?>;
    let offers = <?= json_encode($offers ?? [], JSON_UNESCAPED_SLASHES) ?>;

    const esc = (s) => String(s == null ? "" : s).replace(/[&<>"']/g, c => ({ "&":"&amp;","<":"&lt;",">":"&gt;","\"":"&quot;","'":"&#39;" }[c]));

    function toast(msg, isErr = false) {
      const el = document.createElement("div");
      el.className = "store-toast" + (isErr ? " error" : "");
      el.innerHTML = `<i class="fa-solid ${isErr ? 'fa-triangle-exclamation' : 'fa-circle-check'}"></i><span>${esc(msg)}</span>`;
      document.body.appendChild(el);
      setTimeout(() => { el.style.opacity = "0"; el.style.transition = "opacity .25s ease"; setTimeout(() => el.remove(), 260); }, 3400);
    }

    function renderOffers() {
      const wrap = document.getElementById("storeOffersWrap");
      if (!wrap) return;
      if (!Array.isArray(offers) || offers.length === 0) {
        wrap.innerHTML = "";
        return;
      }
      wrap.innerHTML = `
        <div class="store-offers-box">
          <p style="margin:0 0 4px;font-size:12px;font-weight:800;color:var(--text-3);text-transform:uppercase;letter-spacing:0.05em;">
            <i class="fa-solid fa-handshake" style="color:var(--accent);margin-right:5px;"></i>
            ${isOwner ? `Incoming Offers (${offers.length})` : `Your Offers (${offers.length})`}
          </p>
          ${offers.map(o => `
            <div class="store-offer-row">
              <div style="min-width:0;flex:1;">
                <div style="display:flex;align-items:center;gap:7px;flex-wrap:wrap;">
                  <strong style="font-size:15px;color:var(--accent-dark);">${esc(o.formatted_amt)}</strong>
                  <span class="store-offer-pill ${esc(o.status)}">${esc(o.status)}</span>
                  ${isOwner ? `<span style="font-size:12.5px;font-weight:600;color:var(--text-1);">from <a href="/people/${o.buyer_id}" style="color:inherit;text-decoration:none;">${esc(o.buyer_name)}</a></span>` : ''}
                </div>
                ${o.message ? `<div style="font-size:12.5px;color:var(--text-2);margin-top:3px;">&ldquo;${esc(o.message)}&rdquo;</div>` : ''}
                <div style="font-size:11px;color:var(--text-3);margin-top:2px;">${esc(o.created_label)}</div>
              </div>
              ${isOwner && o.status === "pending" ? `
                <div style="display:flex;gap:6px;flex-shrink:0;">
                  <button type="button" class="store-action-btn primary js-respond-offer" data-id="${o.id}" data-action="accept" style="padding:6px 12px;font-size:12px;">Accept</button>
                  <button type="button" class="store-action-btn danger js-respond-offer" data-id="${o.id}" data-action="decline" style="padding:6px 12px;font-size:12px;">Decline</button>
                </div>
              ` : ''}
            </div>
          `).join("")}
        </div>
      `;
    }
    renderOffers();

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
        toast(data.message || "Success!");
        setTimeout(() => window.location.reload(), 900);
      } else {
        toast(data.error || "Could not complete purchase.", true);
        btn.disabled = false;
      }
    });

    // Make an Offer modal
    const offerModal = document.getElementById("offerModal");
    document.getElementById("openOfferModalBtn")?.addEventListener("click", () => offerModal.classList.add("open"));
    document.getElementById("closeOfferModalBtn")?.addEventListener("click", () => offerModal.classList.remove("open"));
    document.getElementById("cancelOfferModalBtn")?.addEventListener("click", () => offerModal.classList.remove("open"));
    offerModal?.addEventListener("click", (e) => { if (e.target === offerModal) offerModal.classList.remove("open"); });

    document.getElementById("makeOfferForm")?.addEventListener("submit", async (e) => {
      e.preventDefault();
      const btn = document.getElementById("submitOfferBtn");
      btn.disabled = true;
      try {
        const res = await fetch(`/api/store/${itemId}/offer`, {
          method: "POST",
          credentials: "same-origin",
          headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrf },
          body: JSON.stringify({
            _csrf_token: csrf,
            amount: Number(document.getElementById("offerAmount").value || 0),
            message: document.getElementById("offerMessage").value.trim()
          })
        });
        const data = await res.json().catch(() => ({}));
        if (res.ok && data.ok) {
          offers = data.offers || [];
          renderOffers();
          offerModal.classList.remove("open");
          document.getElementById("offerMessage").value = "";
          toast(data.message || "Offer sent!");
        } else {
          toast(data.error || "Could not send offer.", true);
        }
      } finally {
        btn.disabled = false;
      }
    });

    // Respond to Offer (Seller)
    document.addEventListener("click", async (e) => {
      const btn = e.target.closest(".js-respond-offer");
      if (!btn) return;
      const oid = btn.dataset.id;
      const action = btn.dataset.action;
      btn.disabled = true;
      const res = await fetch(`/api/store/offers/${oid}/respond`, {
        method: "POST",
        credentials: "same-origin",
        headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrf },
        body: JSON.stringify({ _csrf_token: csrf, action })
      });
      const data = await res.json().catch(() => ({}));
      if (res.ok && data.ok) {
        offers = data.offers || [];
        renderOffers();
        if (data.item_status) {
          const badge = document.getElementById("storeStatusBadge");
          if (badge) {
            badge.className = `store-tag status-${data.item_status}`;
            badge.innerHTML = `<i class="fa-solid fa-circle" style="font-size:7px;"></i> ${data.item_status.charAt(0).toUpperCase() + data.item_status.slice(1)}`;
          }
          document.querySelectorAll(".js-store-status-btn").forEach(b => b.classList.toggle("primary", b.dataset.status === data.item_status));
        }
        toast(data.message || "Updated!");
      } else {
        toast(data.error || "Could not respond to offer.", true);
        btn.disabled = false;
      }
    });

    // Edit Listing modal (Seller)
    const editModal = document.getElementById("editItemModal");
    document.getElementById("openEditItemModalBtn")?.addEventListener("click", () => editModal?.classList.add("open"));
    document.getElementById("closeEditItemModalBtn")?.addEventListener("click", () => editModal?.classList.remove("open"));
    document.getElementById("cancelEditItemModalBtn")?.addEventListener("click", () => editModal?.classList.remove("open"));
    editModal?.addEventListener("click", (e) => { if (e.target === editModal) editModal.classList.remove("open"); });

    document.getElementById("editItemForm")?.addEventListener("submit", async (e) => {
      e.preventDefault();
      const btn = document.getElementById("saveEditItemBtn");
      btn.disabled = true;
      try {
        const res = await fetch(`/api/store/${itemId}/edit`, {
          method: "POST",
          credentials: "same-origin",
          headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrf },
          body: JSON.stringify({
            _csrf_token: csrf,
            title: document.getElementById("editTitle").value.trim(),
            price: Number(document.getElementById("editPrice").value || 0),
            contact_phone: document.getElementById("editPhone").value.trim(),
            location: document.getElementById("editLocation").value.trim(),
            description: document.getElementById("editDesc").value.trim(),
          })
        });
        const data = await res.json().catch(() => ({}));
        if (res.ok && data.ok) {
          toast("Listing updated!");
          setTimeout(() => window.location.reload(), 650);
        } else {
          toast(data.error || "Could not update listing.", true);
        }
      } finally {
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
          toast(`Listing marked as ${status}.`);
        } else {
          toast(data.error || "Could not update status.", true);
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
      else toast(data.error || "Could not delete listing.", true);
    });
  });
</script>
<?php $this->endSection(); ?>
