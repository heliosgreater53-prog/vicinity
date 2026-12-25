<?php $this->extend('layouts.main'); ?>

<?php $this->section('container_class'); ?>business-container<?php $this->endSection(); ?>

<?php $this->section('styles'); ?>
<style>
  .pulse-hero {
    background: linear-gradient(135deg, var(--surface) 0%, rgba(245, 158, 11, 0.14) 100%);
    border: 1px solid var(--border);
    border-radius: var(--r-2xl);
    padding: 26px 28px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    flex-wrap: wrap;
  }
  .pulse-live-pill {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 4px 12px;
    border-radius: var(--r-full);
    background: rgba(239, 68, 68, 0.14);
    color: #ef4444;
    font-size: 11.5px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 8px;
  }
  .pulse-live-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #ef4444;
    animation: pulseBlink 1.5s infinite;
  }
  @keyframes pulseBlink { 0%, 100% { opacity: 1; transform: scale(1); } 50% { opacity: 0.45; transform: scale(0.85); } }
  .pulse-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 12px;
    margin-bottom: 18px;
  }
  .pulse-stat-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r-xl);
    padding: 14px 16px;
    display: flex;
    align-items: center;
    gap: 12px;
  }
  .pulse-stat-icon {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
  }
  .pulse-stat-num { font-size: 20px; font-weight: 800; color: var(--text-1); line-height: 1.1; }
  .pulse-stat-lbl { font-size: 12px; color: var(--text-3); }
  .pulse-filters {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 18px;
    align-items: center;
  }
  .pulse-chip {
    padding: 6px 14px;
    border-radius: var(--r-full);
    border: 1px solid var(--border);
    background: var(--surface);
    color: var(--text-2);
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }
  .pulse-chip.active { background: var(--accent); border-color: var(--accent); color: #fff; }
  .pulse-list { display: flex; flex-direction: column; gap: 14px; }
  .pulse-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-left: 5px solid var(--accent);
    border-radius: var(--r-xl);
    padding: 18px 20px;
    box-shadow: var(--shadow-xs);
    display: flex;
    flex-direction: column;
    gap: 10px;
  }
  .pulse-card.sev-critical { border-left-color: #ef4444; }
  .pulse-card.sev-warning { border-left-color: #f59e0b; }
  .pulse-card.sev-info { border-left-color: #0ea5e9; }
  .pulse-card.is-resolved { opacity: 0.72; border-left-color: #22c55e; }
  .pulse-card-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
  }
  .pulse-cat-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 3px 10px;
    border-radius: var(--r-full);
    font-size: 11.5px;
    font-weight: 700;
  }
  .pulse-status-pill {
    padding: 3px 10px;
    border-radius: var(--r-full);
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
  }
  .pulse-status-pill.active { background: rgba(239,68,68,0.14); color: #ef4444; }
  .pulse-status-pill.resolved { background: rgba(34,197,94,0.15); color: #16a34a; }
  .pulse-vote-bar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
    padding-top: 10px;
    border-top: 1px solid var(--border-light);
  }
  .pulse-vote-btn {
    padding: 7px 14px;
    border-radius: var(--r-full);
    border: 1.5px solid var(--border);
    background: var(--surface-2);
    color: var(--text-1);
    font-size: 12.5px;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-family: inherit;
    transition: all var(--t-fast);
  }
  .pulse-vote-btn.still.active { border-color: #f59e0b; background: rgba(245,158,11,0.16); color: #d97706; }
  .pulse-vote-btn.resolved.active { border-color: #22c55e; background: rgba(34,197,94,0.16); color: #16a34a; }
  .pulse-modal-bg {
    position: fixed;
    inset: 0;
    z-index: 1250;
    background: rgba(8,12,10,0.68);
    backdrop-filter: blur(4px);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 16px;
  }
  .pulse-modal-bg.open { display: flex; }
  .pulse-modal {
    width: 100%;
    max-width: 520px;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r-xl);
    padding: 20px;
    box-shadow: var(--shadow-xl);
  }
  .pulse-field { margin-bottom: 12px; }
  .pulse-field label { display: block; font-size: 12.5px; font-weight: 700; color: var(--text-2); margin-bottom: 5px; }
  .pulse-field input, .pulse-field select, .pulse-field textarea {
    width: 100%;
    padding: 9px 12px;
    border-radius: var(--r-md);
    border: 1.5px solid var(--border);
    background: var(--surface-2);
    color: var(--text-1);
    font-family: inherit;
    font-size: 13.5px;
  }
</style>
<?php $this->endSection(); ?>

<?php
  $alerts     = $alerts ?? [];
  $categories = $categories ?? [];
?>

<div class="business-content">
  <section class="pulse-hero">
    <div>
      <span class="pulse-live-pill"><span class="pulse-live-dot"></span> Live Community Pulse</span>
      <h1 style="margin:0 0 6px;font-size:clamp(1.4rem,2.4vw,1.9rem);color:var(--text-1);">Utility &amp; Alert Status Board</h1>
      <p style="margin:0;color:var(--text-2);max-width:560px;font-size:14px;">Real-time tracking for power outages, water interruptions, roadblocks, internet downtime, and neighborhood security alerts. Confirmed by neighbors in real time.</p>
    </div>
    <button type="button" class="store-cta-btn" id="openPulseModalBtn" style="border:none;cursor:pointer;display:inline-flex;align-items:center;gap:8px;padding:11px 20px;border-radius:999px;background:var(--accent);color:#fff;font-weight:700;">
      <i class="fa-solid fa-tower-broadcast"></i> Report Status Update
    </button>
  </section>

  <div class="pulse-stats" id="pulseStatsBar">
    <div class="pulse-stat-card">
      <div class="pulse-stat-icon" style="background:rgba(239,68,68,0.14);color:#ef4444;"><i class="fa-solid fa-triangle-exclamation"></i></div>
      <div><div class="pulse-stat-num" id="statActive">0</div><div class="pulse-stat-lbl">Active Alerts</div></div>
    </div>
    <div class="pulse-stat-card">
      <div class="pulse-stat-icon" style="background:rgba(245,158,11,0.14);color:#f59e0b;"><i class="fa-solid fa-bolt"></i></div>
      <div><div class="pulse-stat-num" id="statPower">0</div><div class="pulse-stat-lbl">Power / Water</div></div>
    </div>
    <div class="pulse-stat-card">
      <div class="pulse-stat-icon" style="background:rgba(34,197,94,0.14);color:#16a34a;"><i class="fa-solid fa-circle-check"></i></div>
      <div><div class="pulse-stat-num" id="statResolved">0</div><div class="pulse-stat-lbl">Resolved</div></div>
    </div>
  </div>

  <div class="pulse-filters">
    <button type="button" class="pulse-chip active" data-cat="all">All</button>
    <?php foreach ($categories as $key => $meta): ?>
      <button type="button" class="pulse-chip" data-cat="<?= e($key) ?>">
        <i class="fa-solid <?= e($meta['icon']) ?>" style="color:<?= e($meta['color']) ?>;"></i> <?= e($meta['label']) ?>
      </button>
    <?php endforeach; ?>
    <span style="margin-left:auto;font-size:12px;color:var(--text-3);" id="pulseSyncLabel">Auto-syncing every 10s</span>
  </div>

  <div class="pulse-list" id="pulseList"></div>
</div>

<!-- Report Alert Modal -->
<div class="pulse-modal-bg" id="pulseModalBg">
  <div class="pulse-modal">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
      <h3 style="margin:0;color:var(--text-1);"><i class="fa-solid fa-tower-broadcast" style="color:var(--accent);margin-right:6px;"></i>Report Utility / Alert Status</h3>
      <button type="button" id="closePulseModalBtn" style="width:32px;height:32px;border-radius:50%;border:1px solid var(--border);background:var(--surface-2);color:var(--text-1);cursor:pointer;"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <form id="pulseReportForm">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
        <div class="pulse-field">
          <label for="paCategory">Category</label>
          <select id="paCategory" required>
            <?php foreach ($categories as $key => $meta): ?>
              <option value="<?= e($key) ?>"><?= e($meta['label']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="pulse-field">
          <label for="paSeverity">Severity</label>
          <select id="paSeverity" required>
            <option value="info">Info / Advisory</option>
            <option value="warning" selected>Warning / Disruption</option>
            <option value="critical">Critical / Urgent</option>
          </select>
        </div>
      </div>
      <div class="pulse-field">
        <label for="paTitle">Headline *</label>
        <input type="text" id="paTitle" maxlength="150" placeholder="e.g., No electricity on Agbebi Street" required />
      </div>
      <div class="pulse-field">
        <label for="paArea">Affected Street / Area *</label>
        <input type="text" id="paArea" maxlength="150" placeholder="e.g., Bode Thomas / Lawanson" required />
      </div>
      <div class="pulse-field">
        <label for="paDesc">Details</label>
        <textarea id="paDesc" rows="3" placeholder="When it started, what you observed, or expected restoration..."></textarea>
      </div>
      <div id="pulseFormErr" style="color:#ef4444;font-size:12.5px;margin-bottom:8px;display:none;"></div>
      <div style="display:flex;justify-content:flex-end;gap:10px;">
        <button type="button" id="cancelPulseBtn" class="pulse-chip">Cancel</button>
        <button type="submit" id="submitPulseBtn" class="pulse-chip active" style="padding:9px 18px;">Publish Alert</button>
      </div>
    </form>
  </div>
</div>

<?php $this->section('scripts'); ?>
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const csrf = "<?= csrf_token() ?>";
    let alerts = <?= json_encode($alerts) ?>;
    let activeCat = "all";

    const listEl = document.getElementById("pulseList");
    const modal = document.getElementById("pulseModalBg");
    const form = document.getElementById("pulseReportForm");
    const errEl = document.getElementById("pulseFormErr");

    const esc = (s) => String(s == null ? "" : s).replace(/[&<>"']/g, c => ({ "&":"&amp;","<":"&lt;",">":"&gt;","\"":"&quot;","'":"&#39;" }[c]));

    function updateStats() {
      const active = alerts.filter(a => a.status === "active");
      const resolved = alerts.filter(a => a.status === "resolved");
      const powerWater = active.filter(a => a.category === "power" || a.category === "water");
      document.getElementById("statActive").textContent = active.length;
      document.getElementById("statPower").textContent = powerWater.length;
      document.getElementById("statResolved").textContent = resolved.length;
    }

    function render() {
      updateStats();
      const filtered = activeCat === "all" ? alerts : alerts.filter(a => a.category === activeCat);
      if (filtered.length === 0) {
        listEl.innerHTML = `<div style="background:var(--surface);border:1.5px dashed var(--border);border-radius:var(--r-xl);padding:2.5rem;text-align:center;color:var(--text-3);"><i class="fa-solid fa-circle-check" style="font-size:2rem;color:var(--accent);margin-bottom:8px;display:block;"></i><strong style="color:var(--text-1);">All clear in this category!</strong><p style="margin:6px 0 0;">No alerts reported right now.</p></div>`;
        return;
      }
      listEl.innerHTML = filtered.map(a => `
        <article class="pulse-card sev-${esc(a.severity)}${a.status === 'resolved' ? ' is-resolved' : ''}" data-id="${a.id}">
          <div class="pulse-card-top">
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
              <span class="pulse-cat-badge" style="background:${esc(a.category_color)}22;color:${esc(a.category_color)};">
                <i class="fa-solid ${esc(a.category_icon)}"></i> ${esc(a.category_label)}
              </span>
              <span class="pulse-status-pill ${esc(a.status)}">${a.status === 'resolved' ? 'Resolved' : esc(a.severity)}</span>
            </div>
            <span style="font-size:12px;color:var(--text-3);">${esc(a.time_ago)}</span>
          </div>
          <h3 style="margin:0;font-size:1.05rem;color:var(--text-1);">${esc(a.title)}</h3>
          <p style="margin:0;color:var(--text-2);font-size:13.5px;line-height:1.5;">${esc(a.description)}</p>
          <div style="font-size:12.5px;color:var(--text-3);display:flex;flex-wrap:wrap;gap:14px;">
            <span><i class="fa-solid fa-location-dot" style="color:var(--accent);"></i> ${esc(a.area)}</span>
            <span><i class="fa-regular fa-user"></i> ${esc(a.reporter_name)} ${a.reporter_verified ? '<i class="fa-solid fa-circle-check" style="color:#0ea5e9;"></i>' : ''}</span>
          </div>
          <div class="pulse-vote-bar">
            <button type="button" class="pulse-vote-btn still${a.my_vote === 'still' ? ' active' : ''}" data-act="confirm" data-vote="still" data-id="${a.id}">
              <i class="fa-solid fa-hand"></i> Still happening (${a.still_count})
            </button>
            <button type="button" class="pulse-vote-btn resolved${a.my_vote === 'resolved' ? ' active' : ''}" data-act="confirm" data-vote="resolved" data-id="${a.id}">
              <i class="fa-solid fa-check"></i> Resolved (${a.resolved_count})
            </button>
            ${a.is_mine ? `<button type="button" class="pulse-vote-btn" data-act="toggle-resolve" data-id="${a.id}" style="margin-left:auto;"><i class="fa-solid ${a.status === 'resolved' ? 'fa-rotate-left' : 'fa-circle-check'}"></i> ${a.status === 'resolved' ? 'Reopen' : 'Mark Resolved'}</button>` : ''}
          </div>
        </article>
      `).join("");
    }

    document.querySelectorAll(".pulse-filters .pulse-chip").forEach(btn => {
      btn.addEventListener("click", () => {
        document.querySelectorAll(".pulse-filters .pulse-chip").forEach(b => b.classList.remove("active"));
        btn.classList.add("active");
        activeCat = btn.dataset.cat || "all";
        render();
      });
    });

    listEl.addEventListener("click", async (e) => {
      const btn = e.target.closest("[data-act]");
      if (!btn) return;
      const id = btn.dataset.id;
      const act = btn.dataset.act;
      btn.disabled = true;
      try {
        const url = act === "confirm" ? `/api/pulse/alerts/${id}/confirm` : `/api/pulse/alerts/${id}/resolve`;
        const body = act === "confirm" ? { _csrf_token: csrf, vote: btn.dataset.vote } : { _csrf_token: csrf };
        const res = await fetch(url, {
          method: "POST",
          credentials: "same-origin",
          headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrf },
          body: JSON.stringify(body)
        });
        const data = await res.json();
        if (res.ok && data.ok && Array.isArray(data.alerts)) {
          alerts = data.alerts;
          render();
        }
      } finally {
        btn.disabled = false;
      }
    });

    document.getElementById("openPulseModalBtn")?.addEventListener("click", () => modal.classList.add("open"));
    document.getElementById("closePulseModalBtn")?.addEventListener("click", () => modal.classList.remove("open"));
    document.getElementById("cancelPulseBtn")?.addEventListener("click", () => modal.classList.remove("open"));
    modal?.addEventListener("click", (e) => { if (e.target === modal) modal.classList.remove("open"); });

    form?.addEventListener("submit", async (e) => {
      e.preventDefault();
      errEl.style.display = "none";
      const submitBtn = document.getElementById("submitPulseBtn");
      submitBtn.disabled = true;
      try {
        const res = await fetch("/api/pulse/alerts", {
          method: "POST",
          credentials: "same-origin",
          headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrf },
          body: JSON.stringify({
            _csrf_token: csrf,
            category: document.getElementById("paCategory").value,
            severity: document.getElementById("paSeverity").value,
            title: document.getElementById("paTitle").value.trim(),
            area: document.getElementById("paArea").value.trim(),
            description: document.getElementById("paDesc").value.trim()
          })
        });
        const data = await res.json();
        if (!res.ok || !data.ok) {
          errEl.textContent = data.error || "Could not submit alert.";
          errEl.style.display = "block";
          return;
        }
        alerts = data.alerts || alerts;
        form.reset();
        modal.classList.remove("open");
        render();
      } finally {
        submitBtn.disabled = false;
      }
    });

    render();
    setInterval(async () => {
      try {
        const res = await fetch("/api/pulse/feed", { credentials: "same-origin" });
        const data = await res.json();
        if (res.ok && data.ok && Array.isArray(data.alerts)) {
          alerts = data.alerts;
          render();
          document.getElementById("pulseSyncLabel").textContent = "Updated " + new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        }
      } catch (e) {}
    }, 10000);
  });
</script>
<?php $this->endSection(); ?>
