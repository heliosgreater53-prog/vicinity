<?php $this->extend('layouts.main'); ?>
<?php
  $me            = $me ?? auth()->user();
  $isFullAdmin   = $me && method_exists($me, 'isAdmin') && $me->isAdmin();
  $stats         = $stats ?? [];
  $lgaBreakdown  = $lgaBreakdown ?? [];
  $reports       = $reports ?? [];
  $verifications = $verifications ?? [];
  $users         = $users ?? [];
  $perks         = $perks ?? [];
  $redemptions   = $redemptions ?? [];
  $tickets       = $tickets ?? [];
  $newsItems     = $newsItems ?? [];
  $pulseAlerts   = $pulseAlerts ?? [];
  $storeItems    = $storeItems ?? [];
  $giveaways     = $giveaways ?? [];
  $auditLogs     = $auditLogs ?? [];
  $lgaOptions    = $lgaOptions ?? [];
  $maxLgaCnt     = max(1, (int) ($lgaBreakdown[0]['cnt'] ?? 1));
?>

<?php $this->section('styles'); ?>
<style>
  .adm-wrap {
    max-width: 1180px;
    margin: 0 auto;
    padding: 4px 0 48px;
  }
  .adm-hero {
    background: linear-gradient(135deg, hsl(140, 56%, 21%) 0%, hsl(140, 62%, 34%) 100%);
    color: #fff;
    border-radius: var(--r-xl);
    padding: 24px 26px;
    box-shadow: var(--shadow-md);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    flex-wrap: wrap;
    margin-bottom: 18px;
  }
  .adm-hero-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 11px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.16);
    font-size: 11.5px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 8px;
  }
  .adm-hero h1 { margin: 0 0 6px; font-size: 1.55rem; font-weight: 800; }
  .adm-hero p { margin: 0; font-size: 13.5px; opacity: 0.92; max-width: 580px; line-height: 1.5; }
  .adm-hero-kpis {
    display: grid;
    grid-template-columns: repeat(3, minmax(96px, 1fr));
    gap: 10px;
  }
  .adm-hkpi {
    background: rgba(255, 255, 255, 0.13);
    border: 1px solid rgba(255, 255, 255, 0.22);
    border-radius: 12px;
    padding: 10px 12px;
    text-align: center;
  }
  .adm-hkpi strong { display: block; font-size: 1.3rem; font-weight: 800; line-height: 1.15; }
  .adm-hkpi span { font-size: 11px; opacity: 0.9; font-weight: 600; }

  .adm-tabs {
    display: flex;
    gap: 7px;
    flex-wrap: wrap;
    margin-bottom: 18px;
  }
  .adm-tab-btn {
    border: 1px solid var(--border);
    background: var(--surface);
    color: var(--text-2);
    padding: 8px 14px;
    border-radius: 999px;
    font-family: inherit;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    transition: all var(--t-fast);
  }
  .adm-tab-btn:hover { border-color: var(--accent); color: var(--accent-dark); }
  [data-theme="dark"] .adm-tab-btn:hover { color: #4ade80; }
  .adm-tab-btn.active { background: var(--accent); border-color: var(--accent); color: #fff; }
  .adm-cnt {
    font-size: 11px;
    padding: 1px 7px;
    border-radius: 999px;
    background: rgba(15, 23, 42, 0.08);
  }
  .adm-tab-btn.active .adm-cnt { background: rgba(255, 255, 255, 0.24); color: #fff; }
  .adm-cnt.alert { background: rgba(239, 68, 68, 0.16); color: #dc2626; }
  .adm-tab-btn.active .adm-cnt.alert { background: #fff; color: #dc2626; }

  .adm-pane { display: none; }
  .adm-pane.active { display: block; }

  .adm-kpi-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(185px, 1fr));
    gap: 12px;
    margin-bottom: 18px;
  }
  .adm-stat-card {
    background: var(--surface);
    border: 1px solid var(--border-light);
    border-radius: var(--r-xl);
    padding: 16px;
    box-shadow: var(--shadow-sm);
  }
  .adm-stat-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 12px;
    font-weight: 700;
    color: var(--text-3);
    margin-bottom: 8px;
  }
  .adm-stat-top i {
    width: 30px;
    height: 30px;
    border-radius: 9px;
    background: var(--accent-light);
    color: var(--accent-dark);
    display: flex;
    align-items: center;
    justify-content: center;
  }
  [data-theme="dark"] .adm-stat-top i { color: #4ade80; }
  .adm-stat-val { font-size: 1.6rem; font-weight: 800; color: var(--text-1); line-height: 1.1; }
  .adm-stat-sub { font-size: 11.5px; color: var(--text-3); margin-top: 4px; }

  .adm-grid-2 {
    display: grid;
    grid-template-columns: 1.25fr 1fr;
    gap: 16px;
    align-items: start;
  }
  @media (max-width: 920px) { .adm-grid-2 { grid-template-columns: 1fr; } }

  .adm-card {
    background: var(--surface);
    border: 1px solid var(--border-light);
    border-radius: var(--r-xl);
    padding: 18px 20px;
    box-shadow: var(--shadow-sm);
    margin-bottom: 16px;
  }
  .adm-card-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    padding-bottom: 12px;
    margin-bottom: 14px;
    border-bottom: 1px solid var(--border-light);
  }
  .adm-card-head h2 {
    margin: 0;
    font-size: 15.5px;
    font-weight: 800;
    color: var(--text-1);
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .adm-card-head h2 i { color: var(--accent); }

  .adm-list { display: flex; flex-direction: column; gap: 10px; }
  .adm-row {
    border: 1px solid var(--border-light);
    background: var(--surface-2);
    border-radius: 14px;
    padding: 13px 15px;
    display: flex;
    flex-direction: column;
    gap: 8px;
  }
  .adm-row-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
  }
  .adm-pill {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 2px 9px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    background: var(--surface);
    border: 1px solid var(--border);
    color: var(--text-2);
  }
  .adm-pill.green { background: var(--accent-light); color: var(--accent-dark); border-color: transparent; }
  .adm-pill.amber { background: rgba(245, 158, 11, 0.15); color: #b45309; border-color: rgba(245, 158, 11, 0.35); }
  .adm-pill.red   { background: rgba(239, 68, 68, 0.14); color: #dc2626; border-color: rgba(239, 68, 68, 0.3); }
  .adm-pill.sky   { background: rgba(14, 165, 233, 0.14); color: #0369a1; border-color: rgba(14, 165, 233, 0.3); }
  [data-theme="dark"] .adm-pill.green { color: #4ade80; }
  [data-theme="dark"] .adm-pill.amber { color: #fbbf24; }
  [data-theme="dark"] .adm-pill.red   { color: #f87171; }
  [data-theme="dark"] .adm-pill.sky   { color: #38bdf8; }

  .adm-actions {
    display: flex;
    align-items: center;
    gap: 7px;
    flex-wrap: wrap;
  }
  .adm-btn {
    border: 1px solid var(--border);
    background: var(--surface);
    color: var(--text-1);
    padding: 6px 11px;
    border-radius: 9px;
    font-family: inherit;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all var(--t-fast);
  }
  .adm-btn:hover:not(:disabled) { border-color: var(--accent); color: var(--accent); }
  .adm-btn.primary { background: var(--accent); border-color: var(--accent); color: #fff; }
  .adm-btn.primary:hover:not(:disabled) { background: var(--accent-dark); color: #fff; }
  .adm-btn.danger { color: #dc2626; border-color: rgba(239, 68, 68, 0.35); }
  .adm-btn.danger:hover:not(:disabled) { background: rgba(239, 68, 68, 0.12); color: #dc2626; }
  .adm-btn:disabled { opacity: 0.55; cursor: not-allowed; }

  .adm-input, .adm-select, .adm-textarea {
    padding: 8px 11px;
    border-radius: 10px;
    border: 1.5px solid var(--border);
    background: var(--surface);
    color: var(--text-1);
    font-family: inherit;
    font-size: 13px;
  }
  .adm-input:focus, .adm-select:focus, .adm-textarea:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 3px var(--accent-light);
  }

  .adm-table-wrap { overflow-x: auto; }
  .adm-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
  }
  .adm-table th {
    text-align: left;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: var(--text-3);
    padding: 10px 10px;
    border-bottom: 1.5px solid var(--border-light);
    white-space: nowrap;
  }
  .adm-table td {
    padding: 11px 10px;
    border-bottom: 1px solid var(--border-light);
    vertical-align: middle;
  }
  .adm-form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 12px;
  }
  .adm-field { display: flex; flex-direction: column; gap: 5px; }
  .adm-field label { font-size: 12px; font-weight: 700; color: var(--text-2); }
  .adm-bar-track {
    height: 7px;
    border-radius: 999px;
    background: var(--surface);
    border: 1px solid var(--border-light);
    overflow: hidden;
    margin-top: 5px;
  }
  .adm-bar-fill { height: 100%; background: var(--accent); border-radius: 999px; }

  .adm-toast {
    position: fixed;
    top: 84px;
    right: 24px;
    z-index: 9700;
    background: var(--accent);
    color: #fff;
    padding: 10px 16px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 700;
    box-shadow: var(--shadow-lg);
  }
  .adm-toast.error { background: var(--danger); }
  .adm-empty {
    padding: 26px 16px;
    text-align: center;
    border: 1.5px dashed var(--border);
    border-radius: 14px;
    color: var(--text-3);
    font-size: 13.5px;
  }
</style>
<?php $this->endSection(); ?>

<div class="adm-wrap">
  <!-- Admin Hero -->
  <section class="adm-hero">
    <div>
      <span class="adm-hero-tag">
        <i class="fa-solid fa-shield-halved"></i>
        <?= $isFullAdmin ? 'Vicinity Administrator' : 'Neighborhood Moderator' ?>
      </span>
      <h1>Vicinity Admin Dashboard</h1>
      <p>Moderate reported content, review verifications, manage neighbor roles and points, customize Point Shop perks, handle support tickets, and broadcast announcements.</p>
    </div>
    <div class="adm-hero-kpis">
      <div class="adm-hkpi">
        <strong><?= (int) ($stats['total_users'] ?? 0) ?></strong>
        <span>Neighbors</span>
      </div>
      <div class="adm-hkpi">
        <strong><?= (int) ($stats['online_now'] ?? 0) ?></strong>
        <span>Online Now</span>
      </div>
      <div class="adm-hkpi">
        <strong><?= (int) ($stats['pending_reports'] ?? 0) + (int) ($stats['pending_verifications'] ?? 0) + (int) ($stats['open_tickets'] ?? 0) ?></strong>
        <span>Pending Actions</span>
      </div>
    </div>
  </section>

  <!-- Navigation Tabs -->
  <nav class="adm-tabs" id="admTabsBar" aria-label="Admin sections">
    <button type="button" class="adm-tab-btn active" data-tab="overview"><i class="fa-solid fa-chart-line"></i> Overview</button>
    <button type="button" class="adm-tab-btn" data-tab="moderation">
      <i class="fa-solid fa-flag"></i> Reports &amp; Content
      <?php if ((int) ($stats['pending_reports'] ?? 0) > 0): ?>
        <span class="adm-cnt alert"><?= (int) $stats['pending_reports'] ?></span>
      <?php endif; ?>
    </button>
    <button type="button" class="adm-tab-btn" data-tab="verifications">
      <i class="fa-solid fa-circle-check"></i> Verifications
      <?php if ((int) ($stats['pending_verifications'] ?? 0) > 0): ?>
        <span class="adm-cnt alert"><?= (int) $stats['pending_verifications'] ?></span>
      <?php endif; ?>
    </button>
    <button type="button" class="adm-tab-btn" data-tab="users">
      <i class="fa-solid fa-users-gear"></i> Users &amp; Roles
      <span class="adm-cnt"><?= count($users) ?></span>
    </button>
    <button type="button" class="adm-tab-btn" data-tab="perks">
      <i class="fa-solid fa-coins"></i> Point Shop
      <?php if ((int) ($stats['pending_rewards'] ?? 0) > 0): ?>
        <span class="adm-cnt alert"><?= (int) $stats['pending_rewards'] ?></span>
      <?php endif; ?>
    </button>
    <button type="button" class="adm-tab-btn" data-tab="support">
      <i class="fa-solid fa-headset"></i> Support Inbox
      <?php if ((int) ($stats['open_tickets'] ?? 0) > 0): ?>
        <span class="adm-cnt alert"><?= (int) $stats['open_tickets'] ?></span>
      <?php endif; ?>
    </button>
    <button type="button" class="adm-tab-btn" data-tab="announcements"><i class="fa-solid fa-bullhorn"></i> Announcements</button>
    <button type="button" class="adm-tab-btn" data-tab="audit"><i class="fa-solid fa-clock-rotate-left"></i> Audit Log</button>
  </nav>

  <!-- 1. OVERVIEW -->
  <section class="adm-pane active" id="adm-pane-overview">
    <div class="adm-kpi-grid">
      <div class="adm-stat-card">
        <div class="adm-stat-top"><span>Total Neighbors</span><i class="fa-solid fa-users"></i></div>
        <div class="adm-stat-val"><?= (int) ($stats['total_users'] ?? 0) ?></div>
        <div class="adm-stat-sub">+<?= (int) ($stats['new_7d'] ?? 0) ?> joined last 7 days</div>
      </div>
      <div class="adm-stat-card">
        <div class="adm-stat-top"><span>Active Posts</span><i class="fa-solid fa-message"></i></div>
        <div class="adm-stat-val"><?= (int) ($stats['total_posts'] ?? 0) ?></div>
        <div class="adm-stat-sub"><?= (int) ($stats['pending_reports'] ?? 0) ?> open post reports</div>
      </div>
      <div class="adm-stat-card">
        <div class="adm-stat-top"><span>Store &amp; Giveaways</span><i class="fa-solid fa-bag-shopping"></i></div>
        <div class="adm-stat-val"><?= (int) ($stats['active_store'] ?? 0) ?> / <?= (int) ($stats['active_giveaways'] ?? 0) ?></div>
        <div class="adm-stat-sub">Active listings / live giveaways</div>
      </div>
      <div class="adm-stat-card">
        <div class="adm-stat-top"><span>Verifications</span><i class="fa-solid fa-circle-check"></i></div>
        <div class="adm-stat-val"><?= (int) ($stats['pending_verifications'] ?? 0) ?></div>
        <div class="adm-stat-sub">Awaiting staff review</div>
      </div>
      <div class="adm-stat-card">
        <div class="adm-stat-top"><span>Support Inbox</span><i class="fa-solid fa-headset"></i></div>
        <div class="adm-stat-val"><?= (int) ($stats['open_tickets'] ?? 0) ?></div>
        <div class="adm-stat-sub">Open contact &amp; bug reports</div>
      </div>
      <div class="adm-stat-card">
        <div class="adm-stat-top"><span>Pulse Alerts</span><i class="fa-solid fa-triangle-exclamation"></i></div>
        <div class="adm-stat-val"><?= (int) ($stats['active_pulse'] ?? 0) ?></div>
        <div class="adm-stat-sub">Active neighborhood utility alerts</div>
      </div>
    </div>

    <div class="adm-grid-2">
      <div class="adm-card">
        <div class="adm-card-head">
          <h2><i class="fa-solid fa-map-location-dot"></i> Neighborhood Breakdown (LGAs)</h2>
        </div>
        <div class="adm-list">
          <?php foreach ($lgaBreakdown as $lg): ?>
            <?php
              $slug = strtolower((string) $lg['lga_slug']);
              $lbl  = $lgaOptions[$slug] ?? ($slug === 'other' ? 'Other / Unspecified' : ucwords(str_replace('-', ' ', $slug)));
              $pct  = (int) round(((int) $lg['cnt'] / $maxLgaCnt) * 100);
            ?>
            <div>
              <div style="display:flex;justify-content:space-between;font-size:12.5px;font-weight:700;">
                <span><?= e($lbl) ?></span>
                <span style="color:var(--accent);"><?= (int) $lg['cnt'] ?> member<?= (int) $lg['cnt'] === 1 ? '' : 's' ?></span>
              </div>
              <div class="adm-bar-track"><div class="adm-bar-fill" style="width:<?= $pct ?>%;"></div></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="adm-card">
        <div class="adm-card-head">
          <h2><i class="fa-solid fa-bolt"></i> Recent Admin Actions</h2>
          <button type="button" class="adm-btn js-jump-tab" data-tab="audit">View All</button>
        </div>
        <?php if (empty($auditLogs)): ?>
          <div class="adm-empty">No administrative actions recorded yet.</div>
        <?php else: ?>
          <div class="adm-list">
            <?php foreach (array_slice($auditLogs, 0, 6) as $al): ?>
              <div class="adm-row" style="padding:10px 12px;">
                <div style="font-size:13px;font-weight:600;color:var(--text-1);"><?= e($al['summary']) ?></div>
                <div style="font-size:11.5px;color:var(--text-3);">By <?= e($al['admin_name'] ?? 'Admin') ?> &bull; <?= e(date('M j, g:i A', strtotime((string) $al['created_at']))) ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- 2. MODERATION & CONTENT -->
  <section class="adm-pane" id="adm-pane-moderation">
    <div class="adm-card">
      <div class="adm-card-head">
        <h2><i class="fa-solid fa-flag"></i> Reported Posts (<?= count($reports) ?>)</h2>
      </div>
      <?php if (empty($reports)): ?>
        <div class="adm-empty"><i class="fa-solid fa-check-double" style="color:var(--accent);margin-right:6px;"></i>No reported posts right now.</div>
      <?php else: ?>
        <div class="adm-list">
          <?php foreach ($reports as $rp): ?>
            <div class="adm-row" id="adm-report-<?= (int) $rp['id'] ?>">
              <div class="adm-row-top">
                <div>
                  <strong style="color:var(--text-1);">Post #<?= (int) $rp['post_id'] ?> by <?= e($rp['author_name']) ?></strong>
                  <span style="font-size:12px;color:var(--text-3);margin-left:6px;">Reported by <?= e($rp['reporter_name']) ?> &bull; <?= e(date('M j, g:i A', strtotime((string) $rp['created_at']))) ?></span>
                </div>
                <span class="adm-pill red"><?= e(ucfirst((string) $rp['reason'])) ?></span>
              </div>
              <?php if (!empty($rp['details'])): ?>
                <div style="font-size:12.5px;color:var(--text-2);"><strong>Reporter note:</strong> <?= e($rp['details']) ?></div>
              <?php endif; ?>
              <div style="padding:10px 12px;border-radius:10px;background:var(--surface);border:1px solid var(--border-light);font-size:13px;color:var(--text-1);">
                <?php if (!empty($rp['post_title'])): ?><div style="font-weight:700;margin-bottom:4px;"><?= e($rp['post_title']) ?></div><?php endif; ?>
                <div><?= e(mb_substr((string) $rp['post_content'], 0, 260)) ?></div>
              </div>
              <div class="adm-actions">
                <button type="button" class="adm-btn js-resolve-report" data-id="<?= (int) $rp['id'] ?>" data-action="dismiss"><i class="fa-solid fa-check"></i> Dismiss Report</button>
                <button type="button" class="adm-btn danger js-resolve-report" data-id="<?= (int) $rp['id'] ?>" data-action="delete_post"><i class="fa-solid fa-trash"></i> Remove Post</button>
                <button type="button" class="adm-btn danger js-resolve-report" data-id="<?= (int) $rp['id'] ?>" data-action="suspend_author"><i class="fa-solid fa-ban"></i> Remove &amp; Suspend Author (7d)</button>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <div class="adm-grid-2">
      <!-- News & Pulse Oversight -->
      <div class="adm-card">
        <div class="adm-card-head">
          <h2><i class="fa-solid fa-newspaper"></i> News &amp; Utility Alerts</h2>
        </div>
        <div class="adm-list">
          <?php foreach (array_slice($newsItems, 0, 8) as $nw): ?>
            <div class="adm-row" id="adm-news-<?= (int) $nw['id'] ?>">
              <div class="adm-row-top">
                <div style="min-width:0;flex:1;">
                  <strong style="font-size:13.5px;"><?= e($nw['headline']) ?></strong>
                  <div style="font-size:11.5px;color:var(--text-3);"><?= e($nw['category']) ?> &bull; By <?= e($nw['author_name']) ?></div>
                </div>
                <?php if (!empty($nw['is_breaking'])): ?><span class="adm-pill red">Breaking</span><?php endif; ?>
              </div>
              <div class="adm-actions">
                <?php if (!empty($nw['is_breaking'])): ?>
                  <button type="button" class="adm-btn js-mod-news" data-id="<?= (int) $nw['id'] ?>" data-action="unbreak">Remove Breaking</button>
                <?php endif; ?>
                <button type="button" class="adm-btn danger js-mod-news" data-id="<?= (int) $nw['id'] ?>" data-action="delete"><i class="fa-solid fa-trash"></i> Delete</button>
              </div>
            </div>
          <?php endforeach; ?>
          <?php foreach (array_slice($pulseAlerts, 0, 6) as $pa): ?>
            <div class="adm-row" id="adm-pulse-<?= (int) $pa['id'] ?>">
              <div class="adm-row-top">
                <div style="min-width:0;flex:1;">
                  <strong style="font-size:13px;"><i class="fa-solid fa-bolt" style="color:#f59e0b;"></i> <?= e($pa['title']) ?></strong>
                  <div style="font-size:11.5px;color:var(--text-3);"><?= e(ucfirst($pa['category'])) ?> &bull; <?= e($pa['area']) ?></div>
                </div>
                <span class="adm-pill <?= $pa['status'] === 'active' ? 'amber' : 'green' ?>"><?= e(ucfirst($pa['status'])) ?></span>
              </div>
              <div class="adm-actions">
                <?php if ($pa['status'] === 'active'): ?>
                  <button type="button" class="adm-btn js-mod-pulse" data-id="<?= (int) $pa['id'] ?>" data-action="resolve">Mark Resolved</button>
                <?php endif; ?>
                <button type="button" class="adm-btn danger js-mod-pulse" data-id="<?= (int) $pa['id'] ?>" data-action="delete">Delete</button>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Store & Giveaways Oversight -->
      <div class="adm-card">
        <div class="adm-card-head">
          <h2><i class="fa-solid fa-gift"></i> Store &amp; Giveaways Oversight</h2>
        </div>
        <div class="adm-list">
          <?php foreach (array_slice($giveaways, 0, 6) as $ga): ?>
            <div class="adm-row" id="adm-ga-<?= (int) $ga['id'] ?>">
              <div class="adm-row-top">
                <div>
                  <strong style="font-size:13.5px;"><?= e($ga['prize_name']) ?></strong>
                  <div style="font-size:11.5px;color:var(--text-3);"><?= e($ga['title']) ?> &bull; Host: <?= e($ga['host_name']) ?> &bull; <?= (int) $ga['entries_count'] ?> entries</div>
                </div>
                <span class="adm-pill <?= $ga['status'] === 'active' ? 'green' : '' ?>"><?= e(ucfirst($ga['status'])) ?></span>
              </div>
              <div class="adm-actions">
                <?php if ($ga['status'] === 'active'): ?>
                  <button type="button" class="adm-btn js-mod-ga" data-id="<?= (int) $ga['id'] ?>" data-action="end">End Early</button>
                <?php endif; ?>
                <button type="button" class="adm-btn danger js-mod-ga" data-id="<?= (int) $ga['id'] ?>" data-action="delete">Delete</button>
              </div>
            </div>
          <?php endforeach; ?>
          <?php foreach (array_slice($storeItems, 0, 8) as $si): ?>
            <div class="adm-row" id="adm-store-<?= (int) $si['id'] ?>">
              <div class="adm-row-top">
                <div>
                  <strong style="font-size:13.5px;"><?= e($si['title']) ?></strong>
                  <div style="font-size:11.5px;color:var(--text-3);"><?= e($si['category']) ?> &bull; Seller: <?= e($si['seller_name']) ?></div>
                </div>
                <span class="adm-pill <?= $si['status'] === 'active' ? 'green' : '' ?>"><?= e(ucfirst($si['status'])) ?></span>
              </div>
              <div class="adm-actions">
                <a href="/store/<?= (int) $si['id'] ?>" class="adm-btn" style="text-decoration:none;">View</a>
                <?php if ($si['status'] === 'active'): ?>
                  <button type="button" class="adm-btn js-mod-store" data-id="<?= (int) $si['id'] ?>" data-action="mark_sold">Close / Sold</button>
                <?php endif; ?>
                <button type="button" class="adm-btn danger js-mod-store" data-id="<?= (int) $si['id'] ?>" data-action="delete">Delete</button>
              </div>
            </div>
          <?php endforeach; ?>
          <?php if (empty($giveaways) && empty($storeItems)): ?>
            <div class="adm-empty">No Store listings or giveaways yet.</div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- 3. VERIFICATIONS -->
  <section class="adm-pane" id="adm-pane-verifications">
    <div class="adm-card">
      <div class="adm-card-head">
        <h2><i class="fa-solid fa-circle-check"></i> Verification Requests Queue</h2>
        <span style="font-size:12px;color:var(--text-3);">Fast-Track Priority requests appear first.</span>
      </div>
      <?php if (empty($verifications)): ?>
        <div class="adm-empty">No verification requests yet.</div>
      <?php else: ?>
        <div class="adm-list">
          <?php foreach ($verifications as $vr): ?>
            <div class="adm-row" id="adm-ver-<?= (int) $vr['id'] ?>">
              <div class="adm-row-top">
                <div>
                  <strong><?= $vr['entity_type'] === 'business' ? ('Business: ' . e($vr['business_name'] ?: '#' . $vr['entity_id'])) : ('Neighbor: ' . e($vr['requester_name'])) ?></strong>
                  <span style="font-size:12px;color:var(--text-3);margin-left:8px;">submitted by <?= e($vr['requester_name']) ?> (<?= e($vr['requester_email']) ?>)</span>
                </div>
                <div style="display:flex;gap:6px;align-items:center;">
                  <?php if (!empty($vr['is_priority'])): ?>
                    <span class="adm-pill amber"><i class="fa-solid fa-bolt"></i> Fast-Track</span>
                  <?php endif; ?>
                  <span class="adm-pill <?= $vr['status'] === 'approved' ? 'green' : ($vr['status'] === 'rejected' ? 'red' : 'amber') ?>"><?= e(ucfirst($vr['status'])) ?></span>
                </div>
              </div>
              <div style="font-size:13px;color:var(--text-2);"><?= e($vr['evidence_note']) ?></div>
              <?php if (!empty($vr['contact_info'])): ?>
                <div style="font-size:12px;color:var(--text-3);"><i class="fa-solid fa-address-card" style="color:var(--accent);margin-right:4px;"></i><?= e($vr['contact_info']) ?></div>
              <?php endif; ?>
              <?php if ($vr['status'] === 'pending'): ?>
                <div class="adm-actions">
                  <input type="text" class="adm-input js-ver-note" data-id="<?= (int) $vr['id'] ?>" placeholder="Optional reviewer note..." style="flex:1;min-width:180px;" />
                  <button type="button" class="adm-btn primary js-adm-ver" data-id="<?= (int) $vr['id'] ?>" data-decision="approved"><i class="fa-solid fa-check"></i> Approve</button>
                  <button type="button" class="adm-btn danger js-adm-ver" data-id="<?= (int) $vr['id'] ?>" data-decision="rejected"><i class="fa-solid fa-xmark"></i> Reject</button>
                </div>
              <?php elseif (!empty($vr['reviewer_note'])): ?>
                <div style="font-size:12px;color:var(--text-3);">Reviewer note: <?= e($vr['reviewer_note']) ?></div>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- 4. USERS & ROLES -->
  <section class="adm-pane" id="adm-pane-users">
    <div class="adm-card">
      <div class="adm-card-head">
        <h2><i class="fa-solid fa-users-gear"></i> Neighbors, Roles &amp; Moderation</h2>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
          <input type="search" id="admUserSearch" class="adm-input" placeholder="Search name, email, handle..." style="min-width:220px;" />
          <select id="admUserFilter" class="adm-select">
            <option value="all">All Users</option>
            <option value="staff">Staff (Admins &amp; Mods)</option>
            <option value="verified">Verified Only</option>
            <option value="suspended">Suspended Only</option>
          </select>
        </div>
      </div>
      <div class="adm-table-wrap">
        <table class="adm-table" id="admUsersTable">
          <thead>
            <tr>
              <th>Neighbor</th>
              <th>Community</th>
              <th>Points / Tier</th>
              <th>Role</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($users as $u): ?>
              <?php
                $uid   = (int) $u['id'];
                $role  = (string) ($u['role'] ?? 'member');
                $isMe  = $me && (int) $me->id === $uid;
                $isSus = !empty($u['is_suspended']) && (empty($u['suspended_until']) || strtotime((string) $u['suspended_until']) > time());
              ?>
              <tr data-search="<?= e(strtolower($u['name'] . ' ' . $u['email'] . ' ' . ($u['handle'] ?? '') . ' ' . $u['community_label'])) ?>"
                  data-role="<?= e($role) ?>"
                  data-verified="<?= !empty($u['is_verified']) ? '1' : '0' ?>"
                  data-suspended="<?= $isSus ? '1' : '0' ?>">
                <td>
                  <div style="font-weight:700;color:var(--text-1);display:flex;align-items:center;gap:5px;">
                    <a href="/people/<?= $uid ?>" style="color:inherit;text-decoration:none;"><?= e($u['name']) ?></a>
                    <?php if (!empty($u['is_verified'])): ?><i class="fa-solid fa-circle-check" style="color:#0ea5e9;font-size:11px;"></i><?php endif; ?>
                    <?php if ($isMe): ?><span class="adm-pill green">You</span><?php endif; ?>
                  </div>
                  <div style="font-size:11.5px;color:var(--text-3);"><?= e($u['email']) ?><?= !empty($u['handle']) ? ' &bull; @' . e(ltrim((string) $u['handle'], '@')) : '' ?></div>
                </td>
                <td style="font-size:12.5px;color:var(--text-2);"><?= e($u['community_label']) ?></td>
                <td>
                  <strong style="color:var(--accent);"><?= (int) $u['lifetime_points'] ?> pts</strong>
                  <div style="font-size:11px;color:var(--text-3);"><?= e($u['tier']['label']) ?></div>
                </td>
                <td>
                  <?php if ($isFullAdmin && !$isMe): ?>
                    <select class="adm-select js-user-role" data-id="<?= $uid ?>" style="padding:5px 8px;font-size:12px;">
                      <option value="member" <?= $role === 'member' ? 'selected' : '' ?>>Member</option>
                      <option value="moderator" <?= $role === 'moderator' ? 'selected' : '' ?>>Moderator</option>
                      <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>Admin</option>
                    </select>
                  <?php else: ?>
                    <span class="adm-pill <?= $role === 'admin' ? 'green' : ($role === 'moderator' ? 'sky' : '') ?>"><?= e(ucfirst($role)) ?></span>
                  <?php endif; ?>
                </td>
                <td>
                  <?php if ($isSus): ?>
                    <span class="adm-pill red" title="<?= e($u['ban_reason'] ?? '') ?>">Suspended</span>
                  <?php elseif (!empty($u['is_online'])): ?>
                    <span class="adm-pill green">Online</span>
                  <?php else: ?>
                    <span class="adm-pill">Active</span>
                  <?php endif; ?>
                </td>
                <td>
                  <div class="adm-actions">
                    <button type="button" class="adm-btn js-user-verify" data-id="<?= $uid ?>" title="Toggle Verified badge">
                      <i class="fa-solid fa-circle-check"></i> <?= !empty($u['is_verified']) ? 'Unverify' : 'Verify' ?>
                    </button>
                    <button type="button" class="adm-btn js-user-points" data-id="<?= $uid ?>" data-name="<?= e($u['name']) ?>" title="Award or deduct points">
                      <i class="fa-solid fa-coins" style="color:#f59e0b;"></i> +/- Pts
                    </button>
                    <?php if (!$isMe): ?>
                      <?php if ($isSus): ?>
                        <button type="button" class="adm-btn primary js-user-suspend" data-id="<?= $uid ?>" data-action="unban">Unban</button>
                      <?php else: ?>
                        <button type="button" class="adm-btn danger js-user-suspend" data-id="<?= $uid ?>" data-action="suspend" data-name="<?= e($u['name']) ?>">Suspend</button>
                      <?php endif; ?>
                    <?php endif; ?>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- 5. POINT SHOP & REWARD FULFILLMENT -->
  <section class="adm-pane" id="adm-pane-perks">
    <div class="adm-grid-2">
      <!-- Add / Edit Perk Form -->
      <div class="adm-card">
        <div class="adm-card-head">
          <h2><i class="fa-solid fa-plus-circle"></i> <span id="perkFormHeading">Add Point Shop Perk</span></h2>
          <button type="button" class="adm-btn" id="resetPerkFormBtn">New / Reset</button>
        </div>
        <form id="admPerkForm" style="display:flex;flex-direction:column;gap:12px;">
          <input type="hidden" id="perkIdInput" value="0" />
          <div class="adm-form-grid">
            <div class="adm-field">
              <label for="perkTitleInput">Perk Title *</label>
              <input type="text" id="perkTitleInput" class="adm-input" placeholder="e.g., ₦1,000 Bakery Voucher" required />
            </div>
            <div class="adm-field">
              <label for="perkCostInput">Point Cost *</label>
              <input type="number" id="perkCostInput" class="adm-input" min="1" value="100" required />
            </div>
          </div>
          <div class="adm-field">
            <label for="perkDescInput">Description *</label>
            <textarea id="perkDescInput" class="adm-textarea" rows="2" placeholder="Explain clearly what neighbors get when redeeming this perk..." required></textarea>
          </div>
          <div class="adm-form-grid">
            <div class="adm-field">
              <label for="perkEffectInput">Effect Type</label>
              <select id="perkEffectInput" class="adm-select">
                <option value="custom_reward">Custom Reward / Voucher</option>
                <option value="boost_post">Boost Feed Post</option>
                <option value="boost_store">Boost Store Listing</option>
                <option value="giveaway_multiplier">Giveaway 2× Lucky Entry</option>
                <option value="verify_fast_track">Verification Fast-Track</option>
                <option value="avatar_flair">Profile Avatar Flair</option>
              </select>
            </div>
            <div class="adm-field">
              <label for="perkCatInput">Category Label</label>
              <input type="text" id="perkCatInput" class="adm-input" value="Rewards" placeholder="Visibility, Rewards, Flair..." />
            </div>
            <div class="adm-field">
              <label for="perkIconInput">FontAwesome Icon</label>
              <input type="text" id="perkIconInput" class="adm-input" value="fa-gift" placeholder="fa-gift, fa-ticket, fa-rocket" />
            </div>
          </div>
          <div class="adm-form-grid">
            <div class="adm-field">
              <label for="perkDurationInput">Boost Duration (Hours, optional)</label>
              <input type="number" id="perkDurationInput" class="adm-input" min="1" placeholder="e.g., 24 or 48" />
            </div>
            <div class="adm-field">
              <label for="perkFlairInput">Flair Key (optional)</label>
              <select id="perkFlairInput" class="adm-select">
                <option value="">None</option>
                <option value="emerald">emerald</option>
                <option value="star">star</option>
                <option value="gold">gold</option>
              </select>
            </div>
            <div class="adm-field">
              <label for="perkStockInput">Stock Limit (blank = unlimited)</label>
              <input type="number" id="perkStockInput" class="adm-input" min="1" placeholder="Unlimited" />
            </div>
          </div>
          <div class="adm-field">
            <label for="perkCodeInput">Instant Voucher Code (optional — for Custom Rewards)</label>
            <input type="text" id="perkCodeInput" class="adm-input" placeholder="Leave blank if admin delivers manually after claim" />
          </div>
          <label style="display:inline-flex;align-items:center;gap:8px;font-size:13px;font-weight:700;">
            <input type="checkbox" id="perkActiveInput" checked /> Active in Point Shop
          </label>
          <button type="submit" class="adm-btn primary" style="width:fit-content;padding:9px 18px;">
            <i class="fa-solid fa-floppy-disk"></i> Save Perk
          </button>
        </form>
      </div>

      <!-- Pending Fulfillment Queue -->
      <div class="adm-card">
        <div class="adm-card-head">
          <h2><i class="fa-solid fa-box-open"></i> Redemptions &amp; Fulfillment</h2>
        </div>
        <?php if (empty($redemptions)): ?>
          <div class="adm-empty">No perk redemptions yet.</div>
        <?php else: ?>
          <div class="adm-list" style="max-height:460px;overflow-y:auto;">
            <?php foreach ($redemptions as $rd): ?>
              <?php $st = (string) ($rd['status'] ?? 'fulfilled'); ?>
              <div class="adm-row" id="adm-red-<?= (int) $rd['id'] ?>">
                <div class="adm-row-top">
                  <div>
                    <strong style="font-size:13px;"><?= e($rd['perk_title'] ?: $rd['perk_key']) ?></strong>
                    <div style="font-size:11.5px;color:var(--text-3);"><?= e($rd['user_name']) ?> &bull; -<?= (int) $rd['cost'] ?> pts &bull; <?= e(date('M j, g:i A', strtotime((string) $rd['created_at']))) ?></div>
                  </div>
                  <span class="adm-pill <?= $st === 'pending' ? 'amber' : ($st === 'cancelled' ? 'red' : 'green') ?>"><?= e(ucfirst($st)) ?></span>
                </div>
                <?php if ($st === 'pending'): ?>
                  <div class="adm-actions">
                    <button type="button" class="adm-btn primary js-red-fulfill" data-id="<?= (int) $rd['id'] ?>" data-action="fulfill"><i class="fa-solid fa-check"></i> Mark Fulfilled</button>
                    <button type="button" class="adm-btn danger js-red-fulfill" data-id="<?= (int) $rd['id'] ?>" data-action="cancel">Cancel &amp; Refund</button>
                  </div>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- All Shop Perks Table -->
    <div class="adm-card">
      <div class="adm-card-head">
        <h2><i class="fa-solid fa-store"></i> Current Point Shop Perks (<?= count($perks) ?>)</h2>
        <a href="/points" class="adm-btn" style="text-decoration:none;"><i class="fa-solid fa-arrow-up-right-from-square"></i> Preview Shop</a>
      </div>
      <div class="adm-table-wrap">
        <table class="adm-table">
          <thead>
            <tr>
              <th>Perk</th>
              <th>Category / Effect</th>
              <th>Cost</th>
              <th>Used / Stock</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($perks as $pk): ?>
              <tr>
                <td>
                  <strong><i class="fa-solid <?= e($pk['icon']) ?>" style="color:var(--accent);margin-right:5px;"></i><?= e($pk['title']) ?></strong>
                  <div style="font-size:11.5px;color:var(--text-3);max-width:340px;"><?= e($pk['description']) ?></div>
                </td>
                <td>
                  <span class="adm-pill"><?= e($pk['category']) ?></span>
                  <div style="font-size:11px;color:var(--text-3);margin-top:3px;"><?= e($pk['effect_type']) ?></div>
                </td>
                <td><strong style="color:var(--accent);"><?= (int) $pk['cost'] ?> pts</strong></td>
                <td><?= (int) ($pk['used_count'] ?? 0) ?> / <?= $pk['stock_limit'] !== null ? (int) $pk['stock_limit'] : '&infin;' ?></td>
                <td>
                  <span class="adm-pill <?= !empty($pk['is_active']) ? 'green' : 'red' ?>"><?= !empty($pk['is_active']) ? 'Active' : 'Paused' ?></span>
                </td>
                <td>
                  <div class="adm-actions">
                    <button type="button" class="adm-btn js-edit-perk" data-perk='<?= e(json_encode($pk, JSON_UNESCAPED_UNICODE)) ?>'>Edit</button>
                    <button type="button" class="adm-btn js-toggle-perk" data-id="<?= (int) $pk['id'] ?>"><?= !empty($pk['is_active']) ? 'Pause' : 'Enable' ?></button>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- 6. SUPPORT INBOX -->
  <section class="adm-pane" id="adm-pane-support">
    <div class="adm-card">
      <div class="adm-card-head">
        <h2><i class="fa-solid fa-headset"></i> Support &amp; Bug Reports Inbox (<?= count($tickets) ?>)</h2>
      </div>
      <?php if (empty($tickets)): ?>
        <div class="adm-empty">No support tickets or bug reports submitted yet.</div>
      <?php else: ?>
        <div class="adm-list">
          <?php foreach ($tickets as $tk): ?>
            <div class="adm-row" id="adm-ticket-<?= (int) $tk['id'] ?>">
              <div class="adm-row-top">
                <div>
                  <strong><?= e($tk['subject']) ?></strong>
                  <div style="font-size:12px;color:var(--text-3);margin-top:2px;">
                    From <?= e($tk['name']) ?> (<?= e($tk['email']) ?>) &bull; <?= e(date('M j, g:i A', strtotime((string) $tk['created_at']))) ?>
                  </div>
                </div>
                <div style="display:flex;gap:6px;align-items:center;">
                  <span class="adm-pill <?= $tk['type'] === 'bug' ? 'amber' : 'sky' ?>"><?= $tk['type'] === 'bug' ? 'Bug Report' : 'Contact' ?></span>
                  <?php if (!empty($tk['severity'])): ?><span class="adm-pill red"><?= e(ucfirst((string) $tk['severity'])) ?></span><?php endif; ?>
                  <span class="adm-pill <?= $tk['status'] === 'closed' ? 'green' : ($tk['status'] === 'in_review' ? 'amber' : 'red') ?>"><?= e(str_replace('_', ' ', ucfirst($tk['status']))) ?></span>
                </div>
              </div>
              <p style="margin:0;font-size:13px;color:var(--text-1);white-space:pre-line;"><?= e($tk['message']) ?></p>
              <?php if (!empty($tk['page_url'])): ?>
                <div style="font-size:11.5px;color:var(--text-3);">Page URL: <code><?= e($tk['page_url']) ?></code></div>
              <?php endif; ?>
              <div class="adm-actions">
                <select class="adm-select js-tk-status" data-id="<?= (int) $tk['id'] ?>">
                  <option value="open" <?= $tk['status'] === 'open' ? 'selected' : '' ?>>Open</option>
                  <option value="in_review" <?= $tk['status'] === 'in_review' ? 'selected' : '' ?>>In Review</option>
                  <option value="closed" <?= $tk['status'] === 'closed' ? 'selected' : '' ?>>Closed / Resolved</option>
                </select>
                <input type="text" class="adm-input js-tk-note" data-id="<?= (int) $tk['id'] ?>" value="<?= e($tk['admin_note'] ?? '') ?>" placeholder="Resolution note (sent to logged-in user)..." style="flex:1;min-width:200px;" />
                <button type="button" class="adm-btn primary js-tk-save" data-id="<?= (int) $tk['id'] ?>">Save Update</button>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- 7. ANNOUNCEMENTS -->
  <section class="adm-pane" id="adm-pane-announcements">
    <div class="adm-card" style="max-width:740px;">
      <div class="adm-card-head">
        <h2><i class="fa-solid fa-bullhorn"></i> Broadcast Neighborhood Announcement</h2>
      </div>
      <form id="admBroadcastForm" style="display:flex;flex-direction:column;gap:14px;">
        <div class="adm-form-grid">
          <div class="adm-field">
            <label for="bcTarget">Target Audience</label>
            <select id="bcTarget" class="adm-select">
              <option value="all">All Active Neighbors across Vicinity</option>
              <?php foreach ($lgaOptions as $slug => $label): ?>
                <option value="<?= e($slug) ?>"><?= e($label) ?> Only</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="adm-field">
            <label for="bcLink">Destination Link</label>
            <input type="text" id="bcLink" class="adm-input" value="/home" placeholder="/home, /news, /store, /events" />
          </div>
        </div>
        <div class="adm-field">
          <label for="bcTitle">Announcement Title *</label>
          <input type="text" id="bcTitle" class="adm-input" placeholder="e.g., Monthly Neighborhood Sanitation Reminder" required />
        </div>
        <div class="adm-field">
          <label for="bcMessage">Message *</label>
          <textarea id="bcMessage" class="adm-textarea" rows="4" placeholder="Write clear details for your neighborhood notification..." required></textarea>
        </div>
        <button type="submit" class="adm-btn primary" style="width:fit-content;padding:10px 20px;">
          <i class="fa-solid fa-paper-plane"></i> Send Broadcast Notification
        </button>
      </form>
    </div>
  </section>

  <!-- 8. AUDIT LOG -->
  <section class="adm-pane" id="adm-pane-audit">
    <div class="adm-card">
      <div class="adm-card-head">
        <h2><i class="fa-solid fa-clock-rotate-left"></i> Admin Audit Log (<?= count($auditLogs) ?>)</h2>
      </div>
      <?php if (empty($auditLogs)): ?>
        <div class="adm-empty">No administrative actions recorded yet.</div>
      <?php else: ?>
        <div class="adm-list">
          <?php foreach ($auditLogs as $al): ?>
            <div class="adm-row">
              <div class="adm-row-top">
                <strong style="font-size:13.5px;"><?= e($al['summary']) ?></strong>
                <span class="adm-pill"><?= e($al['action']) ?></span>
              </div>
              <div style="font-size:11.5px;color:var(--text-3);">
                Performed by <strong><?= e($al['admin_name'] ?? 'Admin') ?></strong> &bull; <?= e(date('M j, Y \a\t g:i A', strtotime((string) $al['created_at']))) ?>
              </div>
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

    function showAdmToast(msg, isErr = false) {
      const t = document.createElement("div");
      t.className = "adm-toast" + (isErr ? " error" : "");
      t.textContent = msg;
      document.body.appendChild(t);
      setTimeout(() => t.remove(), 3400);
    }

    async function postJson(url, payload) {
      const res = await fetch(url, {
        method: "POST",
        credentials: "same-origin",
        headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrf },
        body: JSON.stringify(Object.assign({ _csrf_token: csrf }, payload || {}))
      });
      const data = await res.json().catch(() => ({}));
      if (!res.ok || !data.ok) {
        throw new Error(data.error || "Action failed.");
      }
      return data;
    }

    // Tab switching + URL ?tab= sync
    const tabBtns = document.querySelectorAll(".adm-tab-btn");
    const panes   = document.querySelectorAll(".adm-pane");
    function openTab(key) {
      tabBtns.forEach(b => b.classList.toggle("active", b.dataset.tab === key));
      panes.forEach(p => p.classList.toggle("active", p.id === `adm-pane-${key}`));
      const u = new URL(window.location.href);
      if (key === "overview") u.searchParams.delete("tab");
      else u.searchParams.set("tab", key);
      window.history.replaceState({}, "", u.toString());
    }
    tabBtns.forEach(b => b.addEventListener("click", () => openTab(b.dataset.tab)));
    document.querySelectorAll(".js-jump-tab").forEach(b => b.addEventListener("click", () => openTab(b.dataset.tab)));
    const initTab = new URLSearchParams(window.location.search).get("tab");
    if (initTab && document.getElementById(`adm-pane-${initTab}`)) openTab(initTab);

    // Moderation: Post Reports
    document.querySelectorAll(".js-resolve-report").forEach(btn => {
      btn.addEventListener("click", async () => {
        const id = btn.dataset.id;
        const action = btn.dataset.action;
        if (action !== "dismiss" && !confirm("Are you sure you want to remove this post?")) return;
        btn.disabled = true;
        try {
          const data = await postJson(`/api/admin/reports/${id}/resolve`, { action });
          showAdmToast(data.message || "Updated!");
          document.getElementById(`adm-report-${id}`)?.remove();
        } catch (err) {
          showAdmToast(err.message, true);
          btn.disabled = false;
        }
      });
    });

    // News, Pulse, Store, Giveaways moderation
    document.querySelectorAll(".js-mod-news").forEach(btn => {
      btn.addEventListener("click", async () => {
        const id = btn.dataset.id, action = btn.dataset.action;
        if (action === "delete" && !confirm("Delete this news article?")) return;
        btn.disabled = true;
        try {
          const data = await postJson(`/api/admin/news/${id}/action`, { action });
          showAdmToast(data.message);
          if (action === "delete") document.getElementById(`adm-news-${id}`)?.remove();
          else setTimeout(() => window.location.reload(), 650);
        } catch (err) { showAdmToast(err.message, true); btn.disabled = false; }
      });
    });

    document.querySelectorAll(".js-mod-pulse").forEach(btn => {
      btn.addEventListener("click", async () => {
        const id = btn.dataset.id, action = btn.dataset.action;
        if (action === "delete" && !confirm("Delete this utility alert?")) return;
        btn.disabled = true;
        try {
          const data = await postJson(`/api/admin/pulse/${id}/action`, { action });
          showAdmToast(data.message);
          if (action === "delete") document.getElementById(`adm-pulse-${id}`)?.remove();
          else setTimeout(() => window.location.reload(), 650);
        } catch (err) { showAdmToast(err.message, true); btn.disabled = false; }
      });
    });

    document.querySelectorAll(".js-mod-store").forEach(btn => {
      btn.addEventListener("click", async () => {
        const id = btn.dataset.id, action = btn.dataset.action;
        if (action === "delete" && !confirm("Delete this Store listing?")) return;
        btn.disabled = true;
        try {
          const data = await postJson(`/api/admin/store/${id}/action`, { action });
          showAdmToast(data.message);
          if (action === "delete") document.getElementById(`adm-store-${id}`)?.remove();
          else setTimeout(() => window.location.reload(), 650);
        } catch (err) { showAdmToast(err.message, true); btn.disabled = false; }
      });
    });

    document.querySelectorAll(".js-mod-ga").forEach(btn => {
      btn.addEventListener("click", async () => {
        const id = btn.dataset.id, action = btn.dataset.action;
        if (!confirm(`Confirm ${action} giveaway #${id}?`)) return;
        btn.disabled = true;
        try {
          const data = await postJson(`/api/admin/giveaways/${id}/action`, { action });
          showAdmToast(data.message);
          if (action === "delete") document.getElementById(`adm-ga-${id}`)?.remove();
          else setTimeout(() => window.location.reload(), 650);
        } catch (err) { showAdmToast(err.message, true); btn.disabled = false; }
      });
    });

    // Verifications
    document.querySelectorAll(".js-adm-ver").forEach(btn => {
      btn.addEventListener("click", async () => {
        const id = btn.dataset.id, decision = btn.dataset.decision;
        const noteEl = document.querySelector(`.js-ver-note[data-id="${id}"]`);
        btn.disabled = true;
        try {
          const data = await postJson(`/api/admin/verifications/${id}/review`, {
            decision,
            reviewer_note: noteEl ? noteEl.value.trim() : ""
          });
          showAdmToast(data.message);
          setTimeout(() => window.location.reload(), 700);
        } catch (err) { showAdmToast(err.message, true); btn.disabled = false; }
      });
    });

    // Users table search & filter
    const uSearch = document.getElementById("admUserSearch");
    const uFilter = document.getElementById("admUserFilter");
    function filterUsers() {
      const q = (uSearch?.value || "").trim().toLowerCase();
      const f = uFilter?.value || "all";
      document.querySelectorAll("#admUsersTable tbody tr").forEach(tr => {
        const hay = tr.dataset.search || "";
        const okQ = !q || hay.includes(q);
        let okF = true;
        if (f === "staff") okF = tr.dataset.role === "admin" || tr.dataset.role === "moderator";
        else if (f === "verified") okF = tr.dataset.verified === "1";
        else if (f === "suspended") okF = tr.dataset.suspended === "1";
        tr.style.display = (okQ && okF) ? "" : "none";
      });
    }
    uSearch?.addEventListener("input", filterUsers);
    uFilter?.addEventListener("change", filterUsers);

    // User role change
    document.querySelectorAll(".js-user-role").forEach(sel => {
      sel.addEventListener("change", async () => {
        const id = sel.dataset.id;
        try {
          const data = await postJson(`/api/admin/users/${id}/role`, { role: sel.value });
          showAdmToast(data.message);
        } catch (err) {
          showAdmToast(err.message, true);
        }
      });
    });

    // User verify toggle
    document.querySelectorAll(".js-user-verify").forEach(btn => {
      btn.addEventListener("click", async () => {
        const id = btn.dataset.id;
        btn.disabled = true;
        try {
          const data = await postJson(`/api/admin/users/${id}/verify`, {});
          showAdmToast(data.message);
          setTimeout(() => window.location.reload(), 650);
        } catch (err) { showAdmToast(err.message, true); btn.disabled = false; }
      });
    });

    // Adjust points
    document.querySelectorAll(".js-user-points").forEach(btn => {
      btn.addEventListener("click", async () => {
        const id = btn.dataset.id, name = btn.dataset.name || "user";
        const raw = prompt(`Enter points adjustment for ${name} (e.g., 50 to award or -25 to deduct):`, "50");
        if (raw === null) return;
        const delta = parseInt(raw, 10);
        if (!delta || isNaN(delta)) { showAdmToast("Please enter a valid non-zero number.", true); return; }
        const reason = prompt("Reason for points adjustment:", delta > 0 ? "Helpful neighborhood contribution" : "Point deduction");
        if (reason === null) return;
        btn.disabled = true;
        try {
          const data = await postJson(`/api/admin/users/${id}/points`, { delta, reason });
          showAdmToast(data.message);
          setTimeout(() => window.location.reload(), 700);
        } catch (err) { showAdmToast(err.message, true); btn.disabled = false; }
      });
    });

    // Suspend / Unban user
    document.querySelectorAll(".js-user-suspend").forEach(btn => {
      btn.addEventListener("click", async () => {
        const id = btn.dataset.id, action = btn.dataset.action, name = btn.dataset.name || "this user";
        let payload = { action };
        if (action === "suspend") {
          const daysRaw = prompt(`Suspend ${name} for how many days? (Enter 0 for permanent)`, "7");
          if (daysRaw === null) return;
          const reason = prompt("Suspension reason:", "Violation of Vicinity Community Guidelines");
          if (reason === null) return;
          payload.days = parseInt(daysRaw, 10) || 0;
          payload.reason = reason;
        }
        btn.disabled = true;
        try {
          const data = await postJson(`/api/admin/users/${id}/suspend`, payload);
          showAdmToast(data.message);
          setTimeout(() => window.location.reload(), 700);
        } catch (err) { showAdmToast(err.message, true); btn.disabled = false; }
      });
    });

    // Point Shop: Add/Edit Perk
    const perkForm = document.getElementById("admPerkForm");
    function resetPerkForm() {
      document.getElementById("perkFormHeading").textContent = "Add Point Shop Perk";
      document.getElementById("perkIdInput").value = "0";
      perkForm?.reset();
      document.getElementById("perkCostInput").value = "100";
      document.getElementById("perkCatInput").value = "Rewards";
      document.getElementById("perkIconInput").value = "fa-gift";
      document.getElementById("perkActiveInput").checked = true;
    }
    document.getElementById("resetPerkFormBtn")?.addEventListener("click", resetPerkForm);

    document.querySelectorAll(".js-edit-perk").forEach(btn => {
      btn.addEventListener("click", () => {
        const pk = JSON.parse(btn.dataset.perk || "{}");
        document.getElementById("perkFormHeading").textContent = "Edit Perk: " + (pk.title || "");
        document.getElementById("perkIdInput").value = pk.id || 0;
        document.getElementById("perkTitleInput").value = pk.title || "";
        document.getElementById("perkCostInput").value = pk.cost || 50;
        document.getElementById("perkDescInput").value = pk.description || "";
        document.getElementById("perkEffectInput").value = pk.effect_type || "custom_reward";
        document.getElementById("perkCatInput").value = pk.category || "Rewards";
        document.getElementById("perkIconInput").value = pk.icon || "fa-gift";
        document.getElementById("perkDurationInput").value = pk.duration_hours || "";
        document.getElementById("perkFlairInput").value = pk.flair_value || "";
        document.getElementById("perkStockInput").value = pk.stock_limit || "";
        document.getElementById("perkCodeInput").value = pk.reward_code || "";
        document.getElementById("perkActiveInput").checked = Boolean(pk.is_active);
        perkForm?.scrollIntoView({ behavior: "smooth", block: "center" });
      });
    });

    perkForm?.addEventListener("submit", async (e) => {
      e.preventDefault();
      try {
        const data = await postJson("/api/admin/perks/save", {
          id: Number(document.getElementById("perkIdInput").value || 0),
          title: document.getElementById("perkTitleInput").value.trim(),
          cost: Number(document.getElementById("perkCostInput").value || 50),
          description: document.getElementById("perkDescInput").value.trim(),
          effect_type: document.getElementById("perkEffectInput").value,
          category: document.getElementById("perkCatInput").value.trim(),
          icon: document.getElementById("perkIconInput").value.trim(),
          duration_hours: document.getElementById("perkDurationInput").value,
          flair_value: document.getElementById("perkFlairInput").value,
          stock_limit: document.getElementById("perkStockInput").value,
          reward_code: document.getElementById("perkCodeInput").value.trim(),
          is_active: document.getElementById("perkActiveInput").checked ? 1 : 0
        });
        showAdmToast(data.message);
        setTimeout(() => window.location.reload(), 700);
      } catch (err) {
        showAdmToast(err.message, true);
      }
    });

    document.querySelectorAll(".js-toggle-perk").forEach(btn => {
      btn.addEventListener("click", async () => {
        btn.disabled = true;
        try {
          const data = await postJson(`/api/admin/perks/${btn.dataset.id}/toggle`, {});
          showAdmToast(data.message);
          setTimeout(() => window.location.reload(), 650);
        } catch (err) { showAdmToast(err.message, true); btn.disabled = false; }
      });
    });

    document.querySelectorAll(".js-red-fulfill").forEach(btn => {
      btn.addEventListener("click", async () => {
        btn.disabled = true;
        try {
          const data = await postJson(`/api/admin/redemptions/${btn.dataset.id}/fulfill`, { action: btn.dataset.action });
          showAdmToast(data.message);
          setTimeout(() => window.location.reload(), 650);
        } catch (err) { showAdmToast(err.message, true); btn.disabled = false; }
      });
    });

    // Support Tickets
    document.querySelectorAll(".js-tk-save").forEach(btn => {
      btn.addEventListener("click", async () => {
        const id = btn.dataset.id;
        const st = document.querySelector(`.js-tk-status[data-id="${id}"]`)?.value || "open";
        const note = document.querySelector(`.js-tk-note[data-id="${id}"]`)?.value || "";
        btn.disabled = true;
        try {
          const data = await postJson(`/api/admin/tickets/${id}/update`, { status: st, admin_note: note });
          showAdmToast(data.message);
          setTimeout(() => window.location.reload(), 650);
        } catch (err) { showAdmToast(err.message, true); btn.disabled = false; }
      });
    });

    // Broadcast Announcements
    document.getElementById("admBroadcastForm")?.addEventListener("submit", async (e) => {
      e.preventDefault();
      try {
        const data = await postJson("/api/admin/announcements", {
          target: document.getElementById("bcTarget").value,
          link: document.getElementById("bcLink").value.trim(),
          title: document.getElementById("bcTitle").value.trim(),
          message: document.getElementById("bcMessage").value.trim()
        });
        showAdmToast(data.message);
        e.target.reset();
        document.getElementById("bcLink").value = "/home";
      } catch (err) {
        showAdmToast(err.message, true);
      }
    });
  });
</script>
<?php $this->endSection(); ?>
