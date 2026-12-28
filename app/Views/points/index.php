<?php $this->extend('layouts.main'); ?>

<?php $this->section('container_class'); ?>business-container<?php $this->endSection(); ?>

<?php
  $summary      = $summary ?? [];
  $perks        = $perks ?? [];
  $rules        = $rules ?? [];
  $myStoreItems = $myStoreItems ?? [];
  $myPosts      = $myPosts ?? [];
  $myGiveaways  = $myGiveaways ?? [];
  $myPendingVer = $myPendingVer ?? null;
  $isVerified   = !empty($isVerified);
  $tier         = $summary['tier'] ?? ['label' => 'New Neighbor', 'icon' => 'fa-seedling', 'tone' => 'slate', 'progress_pct' => 0, 'next_label' => 'Active Neighbor', 'next_min' => 50];
  $balance      = (int) ($summary['balance'] ?? 0);
  $lifetime     = (int) ($summary['lifetime'] ?? 0);
  $weekly       = (int) ($summary['weekly'] ?? 0);
  $spent        = (int) ($summary['spent'] ?? 0);
  $unlocked     = $summary['unlocked_flairs'] ?? [];
  $activeFlair  = $summary['active_flair'] ?? null;
  $redemptions  = $summary['redemptions'] ?? [];
?>

<?php $this->section('styles'); ?>
<style>
  .pts-wrap {
    max-width: 1140px;
    margin: 0 auto;
    padding: 20px 20px 60px;
  }
  .pts-hero {
    position: relative;
    overflow: hidden;
    border-radius: var(--r-2xl, 20px);
    background: linear-gradient(135deg, hsl(140, 56%, 20%) 0%, hsl(140, 62%, 32%) 55%, hsl(154, 54%, 38%) 100%);
    color: #fff;
    padding: 26px 28px;
    margin-bottom: 22px;
    display: grid;
    grid-template-columns: 1.35fr 0.9fr;
    gap: 22px;
    align-items: center;
    box-shadow: 0 14px 36px hsla(140, 60%, 16%, 0.24);
  }
  .pts-hero::before {
    content: "";
    position: absolute;
    width: 280px;
    height: 280px;
    right: -60px;
    top: -100px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(250, 204, 21, 0.22), transparent 70%);
    pointer-events: none;
  }
  .pts-hero-left, .pts-hero-right { position: relative; z-index: 1; }
  .pts-kicker {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 4px 12px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.16);
    border: 1px solid rgba(255, 255, 255, 0.22);
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 10px;
  }
  .pts-hero h1 { margin: 0 0 6px; font-size: 1.75rem; font-weight: 800; line-height: 1.18; }
  .pts-hero p { margin: 0 0 14px; font-size: 14px; color: rgba(255, 255, 255, 0.88); line-height: 1.5; max-width: 540px; }
  .pts-tier-bar-wrap {
    background: rgba(255, 255, 255, 0.14);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 14px;
    padding: 12px 14px;
    max-width: 480px;
  }
  .pts-progress-track {
    height: 8px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.2);
    overflow: hidden;
    margin-top: 7px;
  }
  .pts-progress-fill {
    height: 100%;
    border-radius: 999px;
    background: linear-gradient(90deg, #fde047, #4ade80);
    transition: width 0.35s ease;
  }
  .pts-stats-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
  }
  .pts-stat-box {
    background: rgba(255, 255, 255, 0.14);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 14px;
    padding: 12px 14px;
    backdrop-filter: blur(6px);
  }
  .pts-stat-num { font-size: 1.45rem; font-weight: 800; line-height: 1.1; }
  .pts-stat-lbl { font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.85; font-weight: 700; margin-top: 3px; }
  @media (max-width: 860px) { .pts-hero { grid-template-columns: 1fr; padding: 20px; } }

  /* Tabs */
  .pts-tabs {
    display: flex;
    gap: 8px;
    margin-bottom: 20px;
    border-bottom: 1.5px solid var(--border-light);
    padding-bottom: 4px;
    overflow-x: auto;
  }
  .pts-tab-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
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
  .pts-tab-btn:hover { color: var(--accent); background: var(--surface-2); }
  .pts-tab-btn.active { color: var(--accent-dark); font-weight: 700; background: var(--accent-light); }
  [data-theme="dark"] .pts-tab-btn.active { color: #4ade80; }
  .pts-tab-btn.active::after {
    content: "";
    position: absolute;
    bottom: -5px;
    left: 16px;
    right: 16px;
    height: 3px;
    background: var(--accent);
    border-radius: 3px 3px 0 0;
  }
  .pts-pane { display: none; }
  .pts-pane.active { display: block; }

  /* Shop Grid */
  .pts-shop-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
    gap: 18px;
  }
  .pts-perk-card {
    background: var(--surface);
    border: 1px solid var(--border-light);
    border-radius: var(--r-xl, 16px);
    padding: 18px;
    display: flex;
    flex-direction: column;
    gap: 12px;
    box-shadow: var(--shadow-sm);
    transition: border-color var(--t-fast), transform var(--t-fast);
  }
  .pts-perk-card:hover { border-color: var(--accent); transform: translateY(-2px); }
  .pts-perk-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
  }
  .pts-perk-icon {
    width: 44px;
    height: 44px;
    border-radius: 13px;
    background: var(--accent-light);
    color: var(--accent-dark);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
  }
  [data-theme="dark"] .pts-perk-icon { color: #4ade80; }
  .pts-cost-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 11px;
    border-radius: 999px;
    background: rgba(245, 158, 11, 0.14);
    color: #b45309;
    font-size: 12px;
    font-weight: 800;
    white-space: nowrap;
  }
  [data-theme="dark"] .pts-cost-pill { color: #fbbf24; }
  .pts-perk-title { margin: 0 0 4px; font-size: 15.5px; font-weight: 800; color: var(--text-1); }
  .pts-perk-desc { margin: 0; font-size: 13px; color: var(--text-2); line-height: 1.5; }
  .pts-perk-select {
    width: 100%;
    padding: 8px 11px;
    border-radius: var(--r-md);
    border: 1.5px solid var(--border);
    background: var(--surface-2);
    color: var(--text-1);
    font-size: 12.5px;
    font-family: inherit;
  }
  .pts-perk-footer {
    margin-top: auto;
    padding-top: 10px;
    border-top: 1px solid var(--border-light);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
  }
  .pts-btn {
    padding: 8px 16px;
    border-radius: 999px;
    border: 1.5px solid var(--border);
    background: var(--surface-2);
    color: var(--text-1);
    font-size: 12.5px;
    font-weight: 700;
    cursor: pointer;
    font-family: inherit;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all var(--t-fast);
  }
  .pts-btn.primary { background: var(--accent); border-color: var(--accent); color: #fff; }
  .pts-btn.primary:hover:not(:disabled) { background: var(--accent-dark); }
  .pts-btn:disabled { opacity: 0.55; cursor: not-allowed; }

  /* Rules & History Panels */
  .pts-panel {
    background: var(--surface);
    border: 1px solid var(--border-light);
    border-radius: var(--r-xl);
    padding: 20px;
    box-shadow: var(--shadow-sm);
    margin-bottom: 18px;
  }
  .pts-rules-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 10px;
  }
  .pts-rule-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 10px 12px;
    border-radius: 12px;
    background: var(--surface-2);
    border: 1px solid var(--border-light);
  }
  .pts-tiers-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
    gap: 12px;
  }
  .pts-tier-box {
    padding: 14px;
    border-radius: 14px;
    background: var(--surface-2);
    border: 1.5px solid var(--border-light);
  }
  .pts-tier-box.is-current {
    border-color: var(--accent);
    background: var(--accent-light);
  }
  .pts-toast {
    position: fixed;
    top: 84px;
    right: 24px;
    z-index: 9700;
    background: var(--accent);
    color: #fff;
    padding: 10px 16px;
    border-radius: var(--r-md);
    font-size: 13px;
    font-weight: 700;
    box-shadow: var(--shadow-lg);
  }
  .pts-toast.error { background: var(--danger); }
</style>
<?php $this->endSection(); ?>

<div class="pts-wrap">
  <!-- Hero -->
  <section class="pts-hero">
    <div class="pts-hero-left">
      <span class="pts-kicker">
        <i class="fa-solid <?= e($tier['icon']) ?>"></i>
        <?= e($tier['label']) ?>
      </span>
      <h1>Vicinity Point Shop</h1>
      <p>Earn points automatically from helpful posts, news reports, reviews, events, and giveaways — then spend them on boosts, lucky multipliers, and profile flair.</p>
      <div class="pts-tier-bar-wrap">
        <div style="display:flex;align-items:center;justify-content:space-between;font-size:12.5px;font-weight:700;">
          <span>Trust Tier: <?= e($tier['label']) ?></span>
          <?php if (!empty($tier['next_label'])): ?>
            <span><?= max(0, (int) $tier['next_min'] - $lifetime) ?> pts to <?= e($tier['next_label']) ?></span>
          <?php else: ?>
            <span>Max Tier Reached!</span>
          <?php endif; ?>
        </div>
        <div class="pts-progress-track">
          <div class="pts-progress-fill" id="ptsProgressFill" style="width:<?= (int) ($tier['progress_pct'] ?? 0) ?>%;"></div>
        </div>
      </div>
    </div>

    <div class="pts-hero-right">
      <div class="pts-stats-grid">
        <div class="pts-stat-box">
          <div class="pts-stat-num" id="ptsBalanceNum"><?= $balance ?></div>
          <div class="pts-stat-lbl">Available Pts</div>
        </div>
        <div class="pts-stat-box">
          <div class="pts-stat-num" id="ptsWeeklyNum"><?= $weekly ?></div>
          <div class="pts-stat-lbl">This Week (7d)</div>
        </div>
        <div class="pts-stat-box">
          <div class="pts-stat-num" id="ptsLifetimeNum"><?= $lifetime ?></div>
          <div class="pts-stat-lbl">Lifetime Earned</div>
        </div>
        <div class="pts-stat-box">
          <div class="pts-stat-num" id="ptsSpentNum"><?= $spent ?></div>
          <div class="pts-stat-lbl">Total Spent</div>
        </div>
      </div>
    </div>
  </section>

  <!-- Tabs -->
  <div class="pts-tabs">
    <button type="button" class="pts-tab-btn active" data-tab="shop"><i class="fa-solid fa-wand-magic-sparkles"></i> Point Shop</button>
    <button type="button" class="pts-tab-btn" data-tab="earn"><i class="fa-solid fa-circle-info"></i> How Points &amp; Tiers Work</button>
    <button type="button" class="pts-tab-btn" data-tab="history"><i class="fa-solid fa-clock-rotate-left"></i> Redemption History <span style="opacity:0.7;">(<?= count($redemptions) ?>)</span></button>
  </div>

  <!-- TAB 1: POINT SHOP -->
  <section class="pts-pane active" id="pts-pane-shop">
    <div class="pts-shop-grid">
      <?php foreach ($perks as $pk => $perk): ?>
        <?php
          $cost       = (int) $perk['cost'];
          $eff        = (string) ($perk['effect_type'] ?? $pk);
          $flairVal   = $perk['flair_value'] ?? null;
          $isUnlocked = $flairVal !== null && in_array($flairVal, $unlocked, true);
          $isEquipped = $flairVal !== null && $activeFlair === $flairVal;
          $remStock   = $perk['remaining_stock'] ?? null;
          $outOfStock = $remStock !== null && (int) $remStock <= 0;
          $canAfford  = $balance >= $cost && !$outOfStock;
        ?>
        <article class="pts-perk-card" data-perk-key="<?= e($pk) ?>">
          <div class="pts-perk-top">
            <div class="pts-perk-icon">
              <i class="fa-solid <?= e($perk['icon']) ?>"></i>
            </div>
            <span class="pts-cost-pill"><i class="fa-solid fa-coins"></i> <?= $cost ?> pts</span>
          </div>
          <div>
            <div style="display:flex;align-items:center;justify-content:space-between;gap:6px;margin-bottom:3px;">
              <span style="font-size:11px;font-weight:700;text-transform:uppercase;color:var(--accent);letter-spacing:0.04em;"><?= e($perk['category']) ?></span>
              <?php if ($remStock !== null): ?>
                <span style="font-size:11px;font-weight:700;color:<?= $outOfStock ? 'var(--danger)' : 'var(--text-3)' ?>;">
                  <?= $outOfStock ? 'Out of stock' : ((int) $remStock . ' left') ?>
                </span>
              <?php endif; ?>
            </div>
            <h3 class="pts-perk-title"><?= e($perk['title']) ?></h3>
            <p class="pts-perk-desc"><?= e($perk['description']) ?></p>
          </div>

          <?php if ($eff === 'boost_store'): ?>
            <?php if (!empty($myStoreItems)): ?>
              <select class="pts-perk-select js-perk-target" data-perk="<?= e($pk) ?>">
                <?php foreach ($myStoreItems as $si): ?>
                  <option value="<?= (int) $si['id'] ?>"><?= e($si['title']) ?><?= !empty($si['boosted_until']) && strtotime((string) $si['boosted_until']) > time() ? ' (Already Boosted)' : '' ?></option>
                <?php endforeach; ?>
              </select>
            <?php else: ?>
              <div style="font-size:12px;color:var(--text-3);">No active Store listings yet — <a href="/store?tab=sell" style="color:var(--accent);font-weight:600;">create one first</a>.</div>
            <?php endif; ?>
          <?php elseif ($eff === 'boost_post'): ?>
            <?php if (!empty($myPosts)): ?>
              <select class="pts-perk-select js-perk-target" data-perk="<?= e($pk) ?>">
                <?php foreach ($myPosts as $mp): ?>
                  <?php $lbl = trim((string) ($mp['title'] ?: mb_substr((string) $mp['content'], 0, 52))); ?>
                  <option value="<?= (int) $mp['id'] ?>"><?= e($lbl) ?><?= !empty($mp['boosted_until']) && strtotime((string) $mp['boosted_until']) > time() ? ' (Boosted)' : '' ?></option>
                <?php endforeach; ?>
              </select>
            <?php else: ?>
              <div style="font-size:12px;color:var(--text-3);">No posts yet — <a href="/posts/create" style="color:var(--accent);font-weight:600;">share a post first</a>.</div>
            <?php endif; ?>
          <?php elseif ($eff === 'giveaway_multiplier'): ?>
            <?php if (!empty($myGiveaways)): ?>
              <select class="pts-perk-select js-perk-target" data-perk="<?= e($pk) ?>">
                <?php foreach ($myGiveaways as $mg): ?>
                  <option value="<?= (int) $mg['id'] ?>"><?= e($mg['prize_name']) ?> — <?= e($mg['title']) ?><?= !empty($mg['has_multiplier']) ? ' (2× Active)' : '' ?></option>
                <?php endforeach; ?>
              </select>
            <?php else: ?>
              <div style="font-size:12px;color:var(--text-3);">Join an active giveaway on <a href="/store?tab=giveaways" style="color:var(--accent);font-weight:600;">Store Giveaways</a> first.</div>
            <?php endif; ?>
          <?php elseif ($eff === 'verify_fast_track'): ?>
            <?php if ($isVerified): ?>
              <div style="font-size:12px;color:#16a34a;font-weight:700;"><i class="fa-solid fa-circle-check"></i> Your profile is already Verified!</div>
            <?php elseif ($myPendingVer && !empty($myPendingVer['is_priority'])): ?>
              <div style="font-size:12px;color:var(--accent);font-weight:700;"><i class="fa-solid fa-bolt"></i> Priority Fast-Track is active on your pending request!</div>
            <?php elseif ($myPendingVer): ?>
              <div style="font-size:12px;color:var(--text-2);">Applies to your pending <?= e($myPendingVer['entity_type']) ?> verification request.</div>
            <?php else: ?>
              <div style="font-size:12px;color:var(--text-3);">Submit a request in <a href="/verification" style="color:var(--accent);font-weight:600;">Verification Center</a> first.</div>
            <?php endif; ?>
          <?php endif; ?>

          <div class="pts-perk-footer">
            <?php if ($eff === 'avatar_flair' && $flairVal !== null): ?>
              <?php if ($isUnlocked): ?>
                <span style="font-size:12px;font-weight:700;color:var(--accent);"><i class="fa-solid fa-check"></i> Unlocked</span>
                <button type="button"
                        class="pts-btn <?= $isEquipped ? '' : 'primary' ?> js-equip-flair"
                        data-flair="<?= $isEquipped ? '' : e($flairVal) ?>">
                  <?= $isEquipped ? 'Unequip' : 'Equip Flair' ?>
                </button>
              <?php else: ?>
                <span style="font-size:12px;color:var(--text-3);"><?= $outOfStock ? 'Unavailable' : ($canAfford ? 'Ready to unlock' : 'Need ' . ($cost - $balance) . ' more pts') ?></span>
                <button type="button" class="pts-btn primary js-redeem-perk" data-perk="<?= e($pk) ?>" <?= $canAfford ? '' : 'disabled' ?>>
                  Unlock Flair
                </button>
              <?php endif; ?>
            <?php else: ?>
              <span style="font-size:12px;color:var(--text-3);"><?= $outOfStock ? 'Sold out' : ($canAfford ? 'Ready to redeem' : 'Need ' . ($cost - $balance) . ' more pts') ?></span>
              <button type="button" class="pts-btn primary js-redeem-perk" data-perk="<?= e($pk) ?>" <?= $canAfford ? '' : 'disabled' ?>>
                <?= $eff === 'custom_reward' ? 'Claim Reward' : 'Redeem' ?>
              </button>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- TAB 2: HOW POINTS & TIERS WORK -->
  <section class="pts-pane" id="pts-pane-earn">
    <div class="pts-panel">
      <h2 style="margin:0 0 6px;font-size:16.5px;color:var(--text-1);">Automatic Trust Tiers (Lifetime Points)</h2>
      <p style="margin:0 0 14px;font-size:13px;color:var(--text-3);">Spending points in the Point Shop never lowers your Trust Tier — tiers are based on your lifetime earned score.</p>
      <div class="pts-tiers-grid">
        <?php
          $tierList = [
            ['key' => 'new',    'label' => 'New Neighbor',        'range' => '0 – 49 pts',   'icon' => 'fa-seedling', 'desc' => 'Welcome to Vicinity! Start posting and connecting.'],
            ['key' => 'active', 'label' => 'Active Neighbor',     'range' => '50 – 199 pts', 'icon' => 'fa-bolt',     'desc' => 'Recognized contributor in neighborhood threads.'],
            ['key' => 'guide',  'label' => 'Local Guide',         'range' => '200 – 499 pts','icon' => 'fa-compass',  'desc' => 'Trusted local voice on business reviews & news.'],
            ['key' => 'pillar', 'label' => 'Neighborhood Pillar', 'range' => '500+ pts',     'icon' => 'fa-crown',    'desc' => 'Top community builder & mentor in your area.'],
          ];
        ?>
        <?php foreach ($tierList as $t): ?>
          <div class="pts-tier-box<?= ($tier['key'] ?? 'new') === $t['key'] ? ' is-current' : '' ?>">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
              <strong style="font-size:13.5px;color:var(--text-1);"><i class="fa-solid <?= $t['icon'] ?>" style="color:var(--accent);margin-right:5px;"></i><?= e($t['label']) ?></strong>
              <span style="font-size:11px;font-weight:700;color:var(--accent);"><?= e($t['range']) ?></span>
            </div>
            <p style="margin:0;font-size:12px;color:var(--text-2);line-height:1.45;"><?= e($t['desc']) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="pts-panel">
      <h2 style="margin:0 0 6px;font-size:16.5px;color:var(--text-1);">How You Earn Points</h2>
      <p style="margin:0 0 14px;font-size:13px;color:var(--text-3);">Contributions have daily caps to keep things fair; neighbor likes, helpful votes, and RSVPs earn unlimited quality points.</p>
      <div class="pts-rules-grid">
        <?php foreach ($rules as $rl): ?>
          <div class="pts-rule-row">
            <div style="display:flex;align-items:center;gap:9px;min-width:0;">
              <i class="fa-solid <?= e($rl['icon']) ?>" style="color:var(--accent);width:18px;text-align:center;"></i>
              <div style="min-width:0;">
                <div style="font-size:13px;font-weight:700;color:var(--text-1);"><?= e($rl['label']) ?></div>
                <div style="font-size:11px;color:var(--text-3);"><?= e($rl['cap']) ?></div>
              </div>
            </div>
            <span style="font-size:12.5px;font-weight:800;color:var(--accent);white-space:nowrap;">+<?= (int) $rl['pts'] ?> pts</span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- TAB 3: HISTORY -->
  <section class="pts-pane" id="pts-pane-history">
    <div class="pts-panel">
      <h2 style="margin:0 0 12px;font-size:16.5px;color:var(--text-1);">Recent Redemptions</h2>
      <?php if (empty($redemptions)): ?>
        <div style="padding:2rem;text-align:center;color:var(--text-3);font-size:13.5px;">No perks redeemed yet. Pick a boost or flair in the Point Shop!</div>
      <?php else: ?>
        <div style="display:flex;flex-direction:column;gap:8px;">
          <?php foreach ($redemptions as $rd): ?>
            <div class="pts-rule-row">
              <div>
                <div style="font-weight:700;font-size:13.5px;color:var(--text-1);display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
                  <span><?= e($rd['title']) ?></span>
                  <?php if (!empty($rd['meta']['label']) && $rd['meta']['label'] !== $rd['title']): ?>
                    <span style="font-weight:500;color:var(--text-3);">— <?= e($rd['meta']['label']) ?></span>
                  <?php endif; ?>
                  <?php if (($rd['status'] ?? 'fulfilled') === 'pending'): ?>
                    <span style="font-size:10.5px;padding:1px 7px;border-radius:999px;background:rgba(245,158,11,0.14);color:#b45309;font-weight:700;">Pending Delivery</span>
                  <?php elseif (($rd['status'] ?? '') === 'cancelled'): ?>
                    <span style="font-size:10.5px;padding:1px 7px;border-radius:999px;background:rgba(239,68,68,0.14);color:#dc2626;font-weight:700;">Refunded</span>
                  <?php endif; ?>
                </div>
                <?php if (!empty($rd['meta']['reward_code'])): ?>
                  <div style="font-size:12px;font-weight:700;color:var(--accent);margin-top:2px;">Code: <code><?= e($rd['meta']['reward_code']) ?></code></div>
                <?php endif; ?>
                <div style="font-size:11.5px;color:var(--text-3);"><?= e($rd['created_at']) ?></div>
              </div>
              <span style="font-weight:800;font-size:12.5px;color:<?= ($rd['status'] ?? '') === 'cancelled' ? '#16a34a' : '#b45309' ?>;">
                <?= ($rd['status'] ?? '') === 'cancelled' ? ('+' . (int) $rd['cost'] . ' pts refunded') : ('-' . (int) $rd['cost'] . ' pts') ?>
              </span>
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

    function showPtsToast(msg, isErr = false) {
      const el = document.createElement("div");
      el.className = "pts-toast" + (isErr ? " error" : "");
      el.textContent = msg;
      document.body.appendChild(el);
      setTimeout(() => el.remove(), 3400);
    }

    document.querySelectorAll(".pts-tab-btn").forEach((btn) => {
      btn.addEventListener("click", () => {
        const t = btn.dataset.tab;
        document.querySelectorAll(".pts-tab-btn").forEach((b) => b.classList.toggle("active", b === btn));
        document.querySelectorAll(".pts-pane").forEach((p) => p.classList.toggle("active", p.id === `pts-pane-${t}`));
      });
    });

    if (window.location.hash === "#earn") {
      document.querySelector('.pts-tab-btn[data-tab="earn"]')?.click();
    } else if (window.location.hash === "#history") {
      document.querySelector('.pts-tab-btn[data-tab="history"]')?.click();
    }

    document.addEventListener("click", async (e) => {
      const redeemBtn = e.target.closest(".js-redeem-perk");
      if (redeemBtn) {
        const pk = redeemBtn.dataset.perk;
        const card = redeemBtn.closest(".pts-perk-card");
        const sel = card?.querySelector(".js-perk-target");
        const targetId = sel ? Number(sel.value || 0) : 0;

        redeemBtn.disabled = true;
        try {
          const res = await fetch("/api/points/redeem", {
            method: "POST",
            credentials: "same-origin",
            headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrf },
            body: JSON.stringify({ _csrf_token: csrf, perk_key: pk, target_id: targetId }),
          });
          const data = await res.json().catch(() => ({}));
          if (res.ok && data.ok) {
            showPtsToast(data.message || "Perk unlocked!");
            setTimeout(() => window.location.reload(), 850);
          } else {
            showPtsToast(data.error || "Could not redeem perk.", true);
            redeemBtn.disabled = false;
          }
        } catch (err) {
          showPtsToast("Network error while redeeming perk.", true);
          redeemBtn.disabled = false;
        }
        return;
      }

      const eqBtn = e.target.closest(".js-equip-flair");
      if (eqBtn) {
        eqBtn.disabled = true;
        const res = await fetch("/api/points/flair", {
          method: "POST",
          credentials: "same-origin",
          headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrf },
          body: JSON.stringify({ _csrf_token: csrf, flair: eqBtn.dataset.flair || "" }),
        });
        const data = await res.json().catch(() => ({}));
        if (res.ok && data.ok) {
          showPtsToast(data.message || "Updated flair!");
          setTimeout(() => window.location.reload(), 650);
        } else {
          showPtsToast(data.error || "Could not equip flair.", true);
          eqBtn.disabled = false;
        }
      }
    });
  });
</script>
<?php $this->endSection(); ?>
