<?php $this->extend('layouts.main'); ?>

<?php $this->section('container_class'); ?>business-container<?php $this->endSection(); ?>

<?php $this->section('styles'); ?>
<style>
  .ver-tabs {
    display: flex;
    gap: 8px;
    margin-bottom: 22px;
    border-bottom: 1.5px solid var(--border-light);
    padding-bottom: 4px;
    overflow-x: auto;
  }
  .ver-tab-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    border-radius: var(--r-md);
    border: none;
    background: transparent;
    color: var(--text-2);
    font-weight: 600;
    font-size: 14px;
    cursor: pointer;
    position: relative;
    white-space: nowrap;
    font-family: inherit;
    transition: all var(--t-fast);
  }
  .ver-tab-btn:hover { color: var(--accent); background: var(--surface-2); }
  .ver-tab-btn.active { color: var(--accent-dark); font-weight: 700; background: var(--accent-light); }
  [data-theme="dark"] .ver-tab-btn.active { color: #4ade80; }
  .ver-tab-btn.active::after {
    content: "";
    position: absolute;
    bottom: -5px;
    left: 16px;
    right: 16px;
    height: 3px;
    background: var(--accent);
    border-radius: 3px 3px 0 0;
  }
  .ver-tab-count {
    background: rgba(0,0,0,0.06);
    padding: 2px 7px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
  }
  [data-theme="dark"] .ver-tab-count { background: rgba(255,255,255,0.1); }
  .ver-tab-btn.active .ver-tab-count { background: var(--accent); color: #fff; }
  .ver-pane { display: none; }
  .ver-pane.active { display: block; }

  .ver-panel {
    background: var(--surface);
    border: 1px solid var(--border-light);
    border-radius: var(--r-xl);
    padding: 24px 26px;
    box-shadow: var(--shadow-sm);
    margin-bottom: 18px;
  }
  .ver-panel-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 18px;
    padding-bottom: 14px;
    border-bottom: 1px solid var(--border-light);
    flex-wrap: wrap;
  }
  .ver-panel-header h2 {
    margin: 0 0 4px;
    font-size: 17px;
    font-weight: 700;
    color: var(--text-1);
  }
  .ver-panel-header p {
    margin: 0;
    font-size: 13.5px;
    color: var(--text-3);
  }
  .ver-form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 16px;
  }
  @media (max-width: 720px) { .ver-form-grid { grid-template-columns: 1fr; } }
  .ver-field label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: var(--text-2);
    margin-bottom: 6px;
  }
  .ver-field input, .ver-field select, .ver-field textarea {
    width: 100%;
    padding: 10px 13px;
    border: 1.5px solid var(--border);
    border-radius: var(--r-md);
    background: var(--surface-2);
    color: var(--text-1);
    font-family: inherit;
    font-size: 13.5px;
  }
  .ver-field input:focus, .ver-field select:focus, .ver-field textarea:focus {
    outline: none;
    border-color: var(--accent);
    background: var(--surface);
    box-shadow: 0 0 0 3px var(--accent-light);
  }
  .ver-list { display: flex; flex-direction: column; gap: 12px; }
  .ver-item-card {
    background: var(--surface-2);
    border: 1px solid var(--border-light);
    border-radius: var(--r-lg);
    padding: 16px 18px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    transition: border-color var(--t-fast);
  }
  .ver-item-card:hover { border-color: var(--accent-muted); }
  .ver-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 12px;
    border-radius: var(--r-full);
    font-size: 11.5px;
    font-weight: 700;
  }
  .ver-pill.verified { background: var(--info-light); color: var(--info); }
  .ver-pill.pending { background: var(--warning-light); color: hsl(36, 90%, 36%); }
  .ver-pill.rejected { background: var(--danger-light); color: var(--danger); }
  .ver-pill.none { background: var(--surface-3); color: var(--text-3); }
  [data-theme="dark"] .ver-pill.verified { background: rgba(14,165,233,0.16); color: #38bdf8; }
  [data-theme="dark"] .ver-pill.pending { background: rgba(245,158,11,0.16); color: #fbbf24; }
  [data-theme="dark"] .ver-pill.rejected { background: rgba(239,68,68,0.16); color: #f87171; }
  .ver-btn-sm {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 15px;
    border-radius: var(--r-md);
    border: 1.5px solid var(--border);
    background: var(--surface);
    color: var(--text-1);
    font-size: 12.5px;
    font-weight: 700;
    cursor: pointer;
    font-family: inherit;
    text-decoration: none;
    transition: all var(--t-fast);
  }
  .ver-btn-sm.approve { background: var(--accent); border-color: var(--accent); color: #fff; }
  .ver-btn-sm.approve:hover { background: var(--accent-dark); }
  .ver-btn-sm.reject:hover { border-color: var(--danger); color: var(--danger); background: var(--danger-light); }
  .ver-summary-stats {
    display: flex;
    flex-wrap: wrap;
    gap: 14px;
    margin-top: 6px;
  }
  .ver-hero-stat {
    background: rgba(255,255,255,0.16);
    border: 1px solid rgba(255,255,255,0.22);
    border-radius: var(--r-lg);
    padding: 10px 16px;
    min-width: 112px;
  }
  .ver-hero-stat strong { display: block; font-size: 1.3rem; font-weight: 800; line-height: 1.15; }
  .ver-hero-stat span { font-size: 11.5px; opacity: 0.88; }
</style>
<?php $this->endSection(); ?>

<?php
  $myBusinesses = $myBusinesses ?? [];
  $allRequests  = $allRequests ?? [];
  $me           = $me ?? [];
  $pendingCount = count(array_filter($allRequests, fn($r) => ($r['status'] ?? '') === 'pending'));
  $approvedCount = count(array_filter($allRequests, fn($r) => ($r['status'] ?? '') === 'approved'));
?>

<div class="business-content">
  <!-- Native Vicinity Emerald Hero Banner -->
  <section class="business-hero">
    <span class="hero-tag">
      <i class="fa-solid fa-shield-halved"></i> Trust &amp; Safety
    </span>
    <h1>Vicinity Verification Center</h1>
    <p>
      Badges across Vicinity are real and earned — never hardcoded. Apply to verify your personal profile or business ownership, and manage pending verification requests here.
    </p>
    <div class="ver-summary-stats">
      <div class="ver-hero-stat">
        <strong><?= $approvedCount ?></strong>
        <span>Verified Badges</span>
      </div>
      <div class="ver-hero-stat">
        <strong><?= $pendingCount ?></strong>
        <span>Pending Review</span>
      </div>
      <div class="ver-hero-stat">
        <strong><?= count($myBusinesses) ?></strong>
        <span>Your Businesses</span>
      </div>
    </div>
  </section>

  <!-- Native Underline Tabs -->
  <nav class="ver-tabs" aria-label="Verification sections">
    <button type="button" class="ver-tab-btn active" data-ver-tab="apply">
      <i class="fa-solid fa-circle-check"></i> Request Verification
    </button>
    <button type="button" class="ver-tab-btn" data-ver-tab="listings">
      <i class="fa-solid fa-store"></i> My Listings
      <span class="ver-tab-count"><?= count($myBusinesses) ?></span>
    </button>
    <button type="button" class="ver-tab-btn" data-ver-tab="queue">
      <i class="fa-solid fa-list-check"></i> <?= !empty($isStaff) ? 'Review Queue' : 'My Requests' ?>
      <span class="ver-tab-count" id="verPendingTabCount"><?= $pendingCount ?></span>
    </button>
  </nav>

  <!-- Tab 1: Apply -->
  <section class="ver-pane active" id="ver-pane-apply">
    <div class="ver-panel">
      <div class="ver-panel-header">
        <div>
          <h2>Submit a Verification Request</h2>
          <p>Provide accurate proof of identity or business ownership to earn the verified badge. Want faster review? Use <strong>Fast-Track Priority</strong> in the <a href="/points" style="color:var(--accent);font-weight:700;text-decoration:none;">Point Shop</a>.</p>
        </div>
        <?php if (!empty($me['is_verified'])): ?>
          <span class="ver-pill verified"><i class="fa-solid fa-circle-check"></i> Your Profile is Verified</span>
        <?php else: ?>
          <span class="ver-pill none">Profile Unverified</span>
        <?php endif; ?>
      </div>
      <form id="verRequestForm">
        <div class="ver-form-grid">
          <div class="ver-field">
            <label for="vrEntity">What are you verifying?</label>
            <select id="vrEntity">
              <?php if (empty($me['is_verified'])): ?>
                <option value="user:<?= (int) ($me['id'] ?? 0) ?>">My Profile — <?= e($me['name'] ?? '') ?></option>
              <?php endif; ?>
              <?php foreach ($myBusinesses as $b): ?>
                <?php if (empty($b['is_verified'])): ?>
                  <option value="business:<?= (int) $b['id'] ?>">Business — <?= e($b['name']) ?></option>
                <?php endif; ?>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="ver-field">
            <label for="vrContact">Contact / Business Reference</label>
            <input type="text" id="vrContact" placeholder="Phone, street address, website, or CAC number" />
          </div>
        </div>
        <div class="ver-field" style="margin-bottom:16px;">
          <label for="vrNote">Proof of Identity or Ownership *</label>
          <textarea id="vrNote" rows="4" placeholder="Share helpful details confirming your identity or that you operate this business in your community..." required></textarea>
        </div>
        <div id="verMsg" style="font-size:13px;font-weight:600;margin-bottom:12px;display:none;"></div>
        <button type="submit" class="btn-primary" style="display:inline-flex;align-items:center;gap:8px;">
          <i class="fa-solid fa-paper-plane"></i> Submit Request
        </button>
      </form>
    </div>
  </section>

  <!-- Tab 2: My Listings -->
  <section class="ver-pane" id="ver-pane-listings">
    <div class="ver-panel">
      <div class="ver-panel-header">
        <div>
          <h2>Your Businesses Verification Status</h2>
          <p>Track which of your listed businesses currently display the official verified checkmark.</p>
        </div>
        <a href="/businesses/create" class="ver-btn-sm approve"><i class="fa-solid fa-plus"></i> List Business</a>
      </div>
      <?php if (empty($myBusinesses)): ?>
        <div style="padding:2.5rem 1.5rem;text-align:center;border:1.5px dashed var(--border);border-radius:var(--r-lg);color:var(--text-3);">
          <i class="fa-solid fa-store" style="font-size:2rem;color:var(--accent);opacity:0.65;margin-bottom:8px;display:block;"></i>
          <strong style="color:var(--text-1);display:block;margin-bottom:4px;">No businesses listed yet</strong>
          <p style="margin:0 0 12px;font-size:13.5px;">Register your neighborhood business to earn a verified badge.</p>
          <a href="/businesses/create" class="ver-btn-sm approve">List Your Business</a>
        </div>
      <?php else: ?>
        <div class="ver-list">
          <?php foreach ($myBusinesses as $b): ?>
            <div class="ver-item-card" style="flex-direction:row;align-items:center;justify-content:space-between;flex-wrap:wrap;">
              <div>
                <a href="/businesses/<?= (int) $b['id'] ?>" style="font-weight:700;font-size:15px;color:var(--text-1);text-decoration:none;"><?= e($b['name']) ?></a>
                <div style="font-size:12.5px;color:var(--text-3);margin-top:2px;"><?= e($b['category']) ?></div>
              </div>
              <?php if (!empty($b['is_verified'])): ?>
                <span class="ver-pill verified"><i class="fa-solid fa-circle-check"></i> Verified</span>
              <?php else: ?>
                <span class="ver-pill none">Unverified</span>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- Tab 3: Review Queue (Staff) / My Requests (Members) -->
  <section class="ver-pane" id="ver-pane-queue">
    <div class="ver-panel">
      <div class="ver-panel-header">
        <div>
          <h2><?= !empty($isStaff) ? 'Verification Review Queue' : 'My Submitted Requests' ?></h2>
          <p><?= !empty($isStaff)
            ? 'Approve or decline pending requests. Decisions update badges immediately and notify applicants (also available in <a href="/admin" style="color:var(--accent);font-weight:700;text-decoration:none;">Admin Dashboard</a>).'
            : 'Track the status of your profile and business verification submissions.' ?></p>
        </div>
      </div>
      <?php if (empty($allRequests)): ?>
        <div style="padding:2.5rem 1.5rem;text-align:center;border:1.5px dashed var(--border);border-radius:var(--r-lg);color:var(--text-3);">
          <i class="fa-solid fa-check-double" style="font-size:2rem;color:var(--accent);opacity:0.65;margin-bottom:8px;display:block;"></i>
          <strong style="color:var(--text-1);">Queue is clear</strong>
          <p style="margin:4px 0 0;font-size:13.5px;">No verification requests have been submitted yet.</p>
        </div>
      <?php else: ?>
        <div class="ver-list" id="verQueueList">
          <?php foreach ($allRequests as $r): ?>
            <div class="ver-item-card" id="vr-row-<?= (int) $r['id'] ?>">
              <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;">
                <div>
                  <strong style="color:var(--text-1);font-size:14.5px;">
                    <?= $r['entity_type'] === 'business' ? ('Business: ' . e($r['business_name'] ?: '#' . $r['entity_id'])) : ('Neighbor: ' . e($r['requester_name'])) ?>
                  </strong>
                  <span style="font-size:12px;color:var(--text-3);margin-left:8px;">submitted by <?= e($r['requester_name']) ?></span>
                </div>
                <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
                  <?php if (!empty($r['is_priority'])): ?>
                    <span class="ver-pill" style="background:rgba(245,158,11,0.16);color:#b45309;border:1px solid rgba(245,158,11,0.38);">
                      <i class="fa-solid fa-bolt"></i> Fast-Track Priority
                    </span>
                  <?php endif; ?>
                  <span class="ver-pill <?= e($r['status'] === 'approved' ? 'verified' : $r['status']) ?>"><?= e(ucfirst($r['status'])) ?></span>
                </div>
              </div>
              <p style="margin:0;color:var(--text-2);font-size:13.5px;line-height:1.55;"><?= e($r['evidence_note']) ?></p>
              <?php if (!empty($r['contact_info'])): ?>
                <div style="font-size:12px;color:var(--text-3);"><i class="fa-solid fa-address-card" style="color:var(--accent);margin-right:4px;"></i><?= e($r['contact_info']) ?></div>
              <?php endif; ?>
              <?php if ($r['status'] === 'pending' && !empty($isStaff)): ?>
                <div style="display:flex;gap:8px;padding-top:6px;">
                  <button type="button" class="ver-btn-sm approve js-ver-decide" data-id="<?= (int) $r['id'] ?>" data-decision="approved">
                    <i class="fa-solid fa-circle-check"></i> Approve &amp; Grant Badge
                  </button>
                  <button type="button" class="ver-btn-sm reject js-ver-decide" data-id="<?= (int) $r['id'] ?>" data-decision="rejected">
                    <i class="fa-solid fa-xmark"></i> Reject
                  </button>
                </div>
              <?php elseif (!empty($r['reviewer_note'])): ?>
                <div style="font-size:12px;color:var(--text-3);padding-top:4px;"><strong style="color:var(--text-2);">Reviewer note:</strong> <?= e($r['reviewer_note']) ?></div>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>
</div>

<?php $this->section('scripts'); ?>
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const csrf = "<?= csrf_token() ?>";

    document.querySelectorAll(".ver-tab-btn").forEach(btn => {
      btn.addEventListener("click", () => {
        const key = btn.dataset.verTab;
        document.querySelectorAll(".ver-tab-btn").forEach(b => b.classList.remove("active"));
        btn.classList.add("active");
        document.querySelectorAll(".ver-pane").forEach(p => p.classList.toggle("active", p.id === `ver-pane-${key}`));
      });
    });

    const form = document.getElementById("verRequestForm");
    const msgEl = document.getElementById("verMsg");
    form?.addEventListener("submit", async (e) => {
      e.preventDefault();
      const raw = document.getElementById("vrEntity")?.value || "";
      if (!raw.includes(":")) {
        msgEl.textContent = "All your eligible items are already verified!";
        msgEl.style.color = "var(--accent)";
        msgEl.style.display = "block";
        return;
      }
      const [entity_type, entity_id] = raw.split(":");
      const res = await fetch("/api/verification/request", {
        method: "POST",
        credentials: "same-origin",
        headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrf },
        body: JSON.stringify({
          _csrf_token: csrf,
          entity_type,
          entity_id: Number(entity_id),
          contact_info: document.getElementById("vrContact").value.trim(),
          evidence_note: document.getElementById("vrNote").value.trim()
        })
      });
      const data = await res.json();
      msgEl.style.display = "block";
      msgEl.style.color = res.ok ? "var(--success)" : "var(--danger)";
      msgEl.textContent = data.message || data.error || "Done";
      if (res.ok) setTimeout(() => window.location.reload(), 800);
    });

    document.querySelectorAll(".js-ver-decide").forEach(btn => {
      btn.addEventListener("click", async () => {
        btn.disabled = true;
        const res = await fetch(`/api/verification/${btn.dataset.id}/review`, {
          method: "POST",
          credentials: "same-origin",
          headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrf },
          body: JSON.stringify({ _csrf_token: csrf, decision: btn.dataset.decision })
        });
        if (res.ok) window.location.reload();
        else btn.disabled = false;
      });
    });
  });
</script>
<?php $this->endSection(); ?>
