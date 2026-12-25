<?php $this->extend('layouts.main'); ?>

<?php $this->section('container_class'); ?>store-page-container<?php $this->endSection(); ?>

<?php $this->section('styles'); ?>
<style>
  .store-page-container {
    max-width: 100%;
    padding: 20px 22px 44px;
  }
  .store-wrap {
    width: 100%;
    max-width: 1580px;
    margin: 0 auto;
  }
  .store-hero-compact {
    padding: 26px 32px;
    margin-bottom: 20px;
  }
  .store-hero-compact p {
    margin-bottom: 0;
  }

  /* Native Vicinity Underline Tabs */
  .store-tabs {
    display: flex;
    gap: 8px;
    margin-bottom: 20px;
    border-bottom: 1.5px solid var(--border-light);
    padding-bottom: 4px;
    overflow-x: auto;
  }
  .store-tab-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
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
  .store-tab-btn:hover { color: var(--accent); background: var(--surface-2); }
  .store-tab-btn.active { color: var(--accent-dark); font-weight: 700; background: var(--accent-light); }
  [data-theme="dark"] .store-tab-btn.active { color: #4ade80; }
  .store-tab-btn.active::after {
    content: "";
    position: absolute;
    bottom: -5px;
    left: 16px;
    right: 16px;
    height: 3px;
    background: var(--accent);
    border-radius: 3px 3px 0 0;
  }
  .store-tab-count {
    background: rgba(0,0,0,0.06);
    padding: 2px 7px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
  }
  [data-theme="dark"] .store-tab-count { background: rgba(255,255,255,0.1); }
  .store-tab-btn.active .store-tab-count { background: var(--accent); color: #fff; }
  .store-pane { display: none; }
  .store-pane.active { display: block; }

  /* Clean, Uncluttered Buy Filter Bar */
  .buy-filter-bar {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    background: var(--surface);
    border: 1px solid var(--border-light);
    border-radius: var(--r-xl);
    padding: 12px 16px;
    margin-bottom: 20px;
    box-shadow: var(--shadow-xs);
  }
  .buy-search-box {
    flex: 1.4;
    min-width: 220px;
    position: relative;
  }
  .buy-search-box i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-3);
    font-size: 13px;
    pointer-events: none;
  }
  .buy-search-input {
    width: 100%;
    padding: 9px 14px 9px 38px;
    border: 1.5px solid var(--border);
    border-radius: var(--r-md);
    background: var(--surface-2);
    color: var(--text-1);
    font-size: 13.5px;
    font-family: inherit;
    transition: border-color var(--t-fast), background var(--t-fast);
  }
  .buy-search-input:focus,
  .buy-select:focus,
  .buy-budget-input:focus {
    outline: none;
    border-color: var(--accent);
    background: var(--surface);
    box-shadow: 0 0 0 3px var(--accent-light);
  }
  .buy-select {
    min-width: 195px;
    padding: 9px 12px;
    border: 1.5px solid var(--border);
    border-radius: var(--r-md);
    background: var(--surface-2);
    color: var(--text-1);
    font-size: 13.5px;
    font-weight: 500;
    font-family: inherit;
    cursor: pointer;
  }
  .buy-budget-wrap {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--surface-2);
    border: 1.5px solid var(--border);
    border-radius: var(--r-md);
    padding: 4px 10px 4px 12px;
  }
  .buy-budget-wrap:focus-within {
    border-color: var(--accent);
    background: var(--surface);
    box-shadow: 0 0 0 3px var(--accent-light);
  }
  .buy-budget-label {
    font-size: 12.5px;
    font-weight: 700;
    color: var(--text-2);
    white-space: nowrap;
  }
  .buy-budget-input {
    width: 112px;
    padding: 5px 6px;
    border: none;
    background: transparent;
    color: var(--text-1);
    font-size: 13.5px;
    font-weight: 600;
    font-family: inherit;
  }
  .buy-budget-input:focus { outline: none; box-shadow: none; background: transparent; }
  .buy-count-label {
    margin-left: auto;
    font-size: 12.5px;
    font-weight: 700;
    color: var(--text-3);
    white-space: nowrap;
  }

  /* 7 Cards Per Row Grid */
  .store-grid-7 {
    display: grid;
    grid-template-columns: repeat(7, minmax(0, 1fr));
    gap: 14px;
  }
  @media (max-width: 1420px) { .store-grid-7 { grid-template-columns: repeat(5, minmax(0, 1fr)); } }
  @media (max-width: 1120px) { .store-grid-7 { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
  @media (max-width: 860px)  { .store-grid-7 { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
  @media (max-width: 620px)  { .store-grid-7 { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; } }
  @media (max-width: 380px)  { .store-grid-7 { grid-template-columns: 1fr; } }

  .scard {
    background: var(--surface);
    border: 1px solid var(--border-light);
    border-radius: var(--r-lg);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    box-shadow: var(--shadow-xs);
    transition: transform var(--t-fast), box-shadow var(--t-fast), border-color var(--t-fast);
  }
  .scard:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
    border-color: var(--accent);
  }
  .scard.is-sold { opacity: 0.7; }
  .scard-media {
    position: relative;
    aspect-ratio: 4 / 3;
    background: var(--surface-2);
    overflow: hidden;
  }
  .scard-media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.28s ease;
  }
  .scard:hover .scard-media img { transform: scale(1.04); }
  .scard-save-btn {
    position: absolute;
    top: 7px;
    right: 7px;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    border: none;
    background: rgba(15, 23, 42, 0.58);
    color: #fff;
    font-size: 11.5px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(4px);
    transition: background var(--t-fast);
  }
  .scard-save-btn:hover,
  .scard-save-btn.is-saved { background: var(--accent); }
  .scard-status-tag {
    position: absolute;
    top: 7px;
    left: 7px;
    padding: 2px 7px;
    border-radius: var(--r-sm);
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.03em;
    background: rgba(15, 23, 42, 0.78);
    color: #fff;
  }
  .scard-status-tag.free { background: var(--info); }
  .scard-status-tag.swap { background: #7c3aed; }
  .scard-status-tag.sold { background: var(--danger); }
  .scard-body {
    padding: 10px 10px 11px;
    display: flex;
    flex-direction: column;
    gap: 4px;
    flex: 1;
  }
  .scard-price {
    font-size: 14.5px;
    font-weight: 800;
    color: var(--accent-dark);
    line-height: 1.2;
  }
  [data-theme="dark"] .scard-price { color: #4ade80; }
  .scard-title {
    font-size: 12.5px;
    font-weight: 700;
    color: var(--text-1);
    text-decoration: none;
    line-height: 1.3;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 2.6em;
  }
  .scard-title:hover { color: var(--accent); }
  .scard-loc {
    font-size: 11px;
    color: var(--text-3);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .scard-footer {
    margin-top: auto;
    padding-top: 8px;
  }
  .scard-btn {
    width: 100%;
    padding: 6px 8px;
    border-radius: var(--r-sm);
    border: none;
    background: var(--accent);
    color: #fff;
    font-size: 11.5px;
    font-weight: 700;
    cursor: pointer;
    font-family: inherit;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    text-decoration: none;
    transition: background var(--t-fast);
  }
  .scard-btn:hover { background: var(--accent-dark); }
  .scard-btn.own {
    background: var(--surface-2);
    color: var(--text-3);
    border: 1px solid var(--border);
    cursor: default;
  }
  .scard-btn.sold {
    background: var(--surface-3);
    color: var(--text-3);
    cursor: default;
  }

  /* Sell Tab Styling */
  .sell-card {
    background: var(--surface);
    border: 1px solid var(--border-light);
    border-radius: var(--r-xl);
    padding: 24px 26px;
    box-shadow: var(--shadow-sm);
    margin-bottom: 24px;
    max-width: 880px;
  }
  .sell-type-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
    margin-bottom: 16px;
  }
  .sell-type-opt {
    border: 1.5px solid var(--border);
    border-radius: var(--r-md);
    padding: 11px 10px;
    text-align: center;
    cursor: pointer;
    background: var(--surface-2);
    font-size: 13px;
    font-weight: 700;
    color: var(--text-2);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    transition: all var(--t-fast);
  }
  .sell-type-opt input { display: none; }
  .sell-type-opt.active {
    border-color: var(--accent);
    background: var(--accent-light);
    color: var(--accent-dark);
  }
  [data-theme="dark"] .sell-type-opt.active { color: #4ade80; }
  .sell-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 14px;
  }
  @media (max-width: 680px) { .sell-grid { grid-template-columns: 1fr; } }
  .sfield label {
    display: block;
    font-size: 12.5px;
    font-weight: 700;
    color: var(--text-2);
    margin-bottom: 5px;
  }
  .sfield input, .sfield select, .sfield textarea {
    width: 100%;
    padding: 10px 12px;
    border: 1.5px solid var(--border);
    border-radius: var(--r-md);
    background: var(--surface-2);
    color: var(--text-1);
    font-family: inherit;
    font-size: 13.5px;
  }
  .sfield input:focus, .sfield select:focus, .sfield textarea:focus {
    outline: none;
    border-color: var(--accent);
    background: var(--surface);
  }
  .sell-preview-row { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 8px; }
  .sell-preview-row img { width: 72px; height: 72px; object-fit: cover; border-radius: var(--r-sm); border: 1px solid var(--border); }

  /* Giveaways Tab Styling */
  .ga-topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 18px;
  }
  .ga-section-title {
    font-size: 15px;
    font-weight: 800;
    color: var(--text-1);
    margin: 22px 0 12px;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .ga-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
    gap: 16px;
  }
  .ga-card {
    background: var(--surface);
    border: 1px solid var(--border-light);
    border-radius: var(--r-xl);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    box-shadow: var(--shadow-xs);
    transition: border-color var(--t-fast), box-shadow var(--t-fast);
  }
  .ga-topbar-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
  }
  .ga-past-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 9px 16px;
    border-radius: 999px;
    border: 1.5px solid var(--border);
    background: var(--surface);
    color: var(--text-1);
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    font-family: inherit;
    transition: all var(--t-fast);
  }
  .ga-past-btn:hover {
    border-color: var(--accent);
    background: var(--accent-light);
    color: var(--accent-dark);
  }
  [data-theme="dark"] .ga-past-btn:hover { color: #4ade80; }
  .ga-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 20px;
  }
  .ga-card {
    background: var(--surface);
    border: 1px solid var(--border-light);
    border-radius: var(--r-2xl);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    box-shadow: var(--shadow-sm);
    cursor: pointer;
    transition: transform var(--t-fast), border-color var(--t-fast), box-shadow var(--t-fast);
  }
  .ga-card:hover {
    transform: translateY(-3px);
    border-color: var(--accent);
    box-shadow: var(--shadow-lg);
  }
  .ga-banner {
    aspect-ratio: 16 / 9;
    background: linear-gradient(135deg, hsl(140, 56%, 24%) 0%, hsl(140, 62%, 37%) 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
  }
  .ga-banner img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.32s ease;
  }
  .ga-card:hover .ga-banner img { transform: scale(1.04); }
  .ga-banner-scrim {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(15, 23, 42, 0.25) 0%, rgba(15, 23, 42, 0.05) 45%, rgba(15, 23, 42, 0.62) 100%);
    pointer-events: none;
  }
  .ga-banner-top {
    position: absolute;
    top: 12px;
    left: 12px;
    right: 12px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    z-index: 2;
  }
  .ga-banner-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: var(--r-full);
    font-size: 10.5px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #fff;
  }
  .ga-banner-pill.active { background: var(--accent); box-shadow: 0 3px 10px hsla(140, 62%, 25%, 0.4); }
  .ga-banner-pill.ended { background: rgba(15, 23, 42, 0.72); backdrop-filter: blur(6px); }
  .ga-entrants-chip {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: var(--r-full);
    background: rgba(15, 23, 42, 0.68);
    backdrop-filter: blur(6px);
    color: #fff;
    font-size: 11px;
    font-weight: 700;
  }
  .ga-banner-prize {
    position: absolute;
    bottom: 12px;
    left: 12px;
    right: 12px;
    z-index: 2;
    color: #fff;
    display: flex;
    align-items: center;
    gap: 7px;
    font-size: 12.5px;
    font-weight: 700;
    text-shadow: 0 1px 6px rgba(0, 0, 0, 0.45);
  }
  .ga-banner-prize i { color: #fbbf24; }
  .ga-body {
    padding: 16px 18px 16px;
    display: flex;
    flex-direction: column;
    gap: 9px;
    flex: 1;
  }
  .ga-title {
    margin: 0;
    font-size: 16.5px;
    font-weight: 800;
    color: var(--text-1);
    line-height: 1.28;
    letter-spacing: -0.015em;
  }
  .ga-desc {
    margin: 0;
    font-size: 13px;
    color: var(--text-2);
    line-height: 1.5;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }
  .ga-host-row {
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 8px 10px;
    border-radius: var(--r-md);
    background: var(--surface-2);
    border: 1px solid var(--border-light);
    font-size: 12px;
  }
  .ga-host-avatar {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--accent), var(--accent-dark));
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    flex-shrink: 0;
  }
  .ga-host-avatar img { width: 100%; height: 100%; object-fit: cover; display: block; }
  .ga-meta { font-size: 12px; color: var(--text-3); display: flex; flex-direction: column; gap: 4px; }
  .ga-winners-box {
    margin-top: 6px;
    padding: 10px 12px;
    border-radius: var(--r-md);
    background: var(--warning-light);
    border: 1px solid hsla(36, 90%, 50%, 0.25);
  }
  [data-theme="dark"] .ga-winners-box { background: rgba(245, 158, 11, 0.14); }
  .ga-winner-row {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 700;
    color: var(--text-1);
    margin-top: 5px;
  }
  .ga-footer {
    margin-top: auto;
    padding-top: 12px;
    border-top: 1px solid var(--border-light);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
  }
  .ga-detail-link {
    font-size: 12.5px;
    font-weight: 700;
    color: var(--accent-dark);
    display: inline-flex;
    align-items: center;
    gap: 5px;
  }
  [data-theme="dark"] .ga-detail-link { color: #4ade80; }

  /* Giveaway Participants List (inside Detail Overlay) */
  .ga-participant-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-top: 8px;
  }
  .ga-participant-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 10px 12px;
    border-radius: var(--r-md);
    background: var(--surface-2);
    border: 1px solid var(--border-light);
  }
  .ga-participant-row.is-winner {
    background: var(--warning-light);
    border-color: hsla(36, 90%, 50%, 0.35);
  }
  [data-theme="dark"] .ga-participant-row.is-winner {
    background: rgba(245, 158, 11, 0.14);
  }
  .ga-participant-left {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
  }
  .ga-pick-winner-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 13px;
    border-radius: 999px;
    border: none;
    background: var(--accent);
    color: #fff;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    font-family: inherit;
    flex-shrink: 0;
    transition: background var(--t-fast), transform var(--t-fast);
  }
  .ga-pick-winner-btn:hover:not(:disabled) {
    background: var(--accent-dark);
    transform: translateY(-1px);
  }
  .ga-pick-winner-btn:disabled { opacity: 0.55; cursor: wait; }
  .ga-winner-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 999px;
    background: #f59e0b;
    color: #fff;
    font-size: 11px;
    font-weight: 800;
    flex-shrink: 0;
  }

  /* Modal */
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
    max-width: 540px;
    max-height: 90vh;
    overflow-y: auto;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r-xl);
    padding: 22px;
    box-shadow: var(--shadow-xl);
  }
  .store-empty-box {
    grid-column: 1 / -1;
    background: var(--surface);
    border: 1.5px dashed var(--border);
    border-radius: var(--r-xl);
    padding: 3rem 1.5rem;
    text-align: center;
    color: var(--text-3);
  }
  .store-toast {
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
  .store-toast.error { background: var(--danger); }
</style>
<?php $this->endSection(); ?>

<?php
  $items           = $items ?? [];
  $myListings      = $myListings ?? [];
  $activeGiveaways = $activeGiveaways ?? [];
  $pastGiveaways   = $pastGiveaways ?? [];
  $savedStoreIds   = $savedStoreIds ?? [];
  $categories      = $categories ?? [];
  $conditions      = $conditions ?? [];
  $activeTab       = $activeTab ?? 'buy';
  $currentUserId   = (int) ($currentUserId ?? (auth()->id() ?? 0));
?>

<div class="store-wrap">
  <!-- Clean Native Vicinity Hero -->
  <section class="business-hero store-hero-compact">
    <span class="hero-tag"><i class="fa-solid fa-bag-shopping"></i> Vicinity Store</span>
    <h1>Buy, Sell &amp; Join Neighborhood Giveaways</h1>
    <p>Shop local items within your budget, list things you no longer need, or win prizes hosted by neighbors.</p>
  </section>

  <!-- 3 Switchable Section Tabs -->
  <nav class="store-tabs" id="storeTabs" aria-label="Store sections">
    <button type="button" class="store-tab-btn<?= $activeTab === 'buy' ? ' active' : '' ?>" data-tab="buy">
      <i class="fa-solid fa-cart-shopping"></i> Buy
      <span class="store-tab-count" id="tabBuyCount"><?= count($items) ?></span>
    </button>
    <button type="button" class="store-tab-btn<?= $activeTab === 'sell' ? ' active' : '' ?>" data-tab="sell">
      <i class="fa-solid fa-tag"></i> Sell
      <span class="store-tab-count"><?= count($myListings) ?></span>
    </button>
    <button type="button" class="store-tab-btn<?= $activeTab === 'giveaways' ? ' active' : '' ?>" data-tab="giveaways">
      <i class="fa-solid fa-gift"></i> Giveaways
      <span class="store-tab-count" id="tabGaCount"><?= count($activeGiveaways) ?></span>
    </button>
  </nav>

  <!-- ═══════════════ TAB 1: BUY ═══════════════ -->
  <section class="store-pane<?= $activeTab === 'buy' ? ' active' : '' ?>" id="pane-buy">
    <div class="buy-filter-bar">
      <div class="buy-search-box">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" class="buy-search-input" id="buySearchInput" placeholder="Search items, locations, or sellers..." value="<?= e($search ?? '') ?>" />
      </div>
      <select class="buy-select" id="buyFilterSelect" aria-label="Filter listings">
        <option value="all">All Listings</option>
        <option value="type:sell">For Sale Only</option>
        <option value="type:swap">Open to Swap</option>
        <option value="type:free">Free Items</option>
        <option value="status:active">Available Only</option>
        <optgroup label="Categories">
          <?php foreach ($categories as $cat): ?>
            <option value="cat:<?= e(strtolower($cat)) ?>"<?= strtolower((string) ($category ?? '')) === strtolower($cat) ? ' selected' : '' ?>><?= e($cat) ?></option>
          <?php endforeach; ?>
        </optgroup>
      </select>
      <div class="buy-budget-wrap">
        <label for="buyBudgetInput" class="buy-budget-label">Budget for: ₦</label>
        <input type="number" class="buy-budget-input" id="buyBudgetInput" min="0" step="100" placeholder="Any" aria-label="Maximum budget in Naira" />
      </div>
      <span class="buy-count-label" id="buyCountLabel"><?= count($items) ?> item<?= count($items) === 1 ? '' : 's' ?></span>
    </div>

    <div class="store-grid-7" id="buyGrid">
      <?php if (!empty($items)): ?>
        <?php foreach ($items as $it): ?>
          <?php
            $sid      = (int) $it['id'];
            $isOwner  = $currentUserId > 0 && (int) $it['user_id'] === $currentUserId;
            $imgs     = !empty($it['images_json']) ? (json_decode((string) $it['images_json'], true) ?: []) : [];
            $img      = $imgs[0] ?? '/img/placeholder-cover.svg';
            $ltype    = (string) ($it['listing_type'] ?? 'sell');
            $status   = (string) ($it['status'] ?? 'active');
            $numPrice = $ltype === 'free' ? 0 : ($it['price'] !== null ? (float) $it['price'] : -1);
            $priceTxt = match ($ltype) {
              'free'  => 'Free',
              'swap'  => 'Swap',
              default => $it['price'] !== null ? '₦' . number_format((float) $it['price'], 0) : 'Contact',
            };
            $isSaved  = isset($savedStoreIds[$sid]);
          ?>
          <article class="scard<?= $status === 'sold' ? ' is-sold' : '' ?>"
                   data-id="<?= $sid ?>"
                   data-type="<?= e($ltype) ?>"
                   data-cat="<?= e(strtolower((string) $it['category'])) ?>"
                   data-status="<?= e($status) ?>"
                   data-price="<?= e((string) $numPrice) ?>"
                   data-search="<?= e(strtolower($it['title'] . ' ' . $it['description'] . ' ' . $it['location'] . ' ' . $it['category'] . ' ' . $it['seller_name'])) ?>">
            <div class="scard-media">
              <a href="/store/<?= $sid ?>"><img src="<?= e($img) ?>" alt="<?= e($it['title']) ?>" loading="lazy" /></a>
              <?php if ($status === 'sold'): ?>
                <span class="scard-status-tag sold">Sold</span>
              <?php elseif ($ltype === 'free'): ?>
                <span class="scard-status-tag free">Free</span>
              <?php elseif ($ltype === 'swap'): ?>
                <span class="scard-status-tag swap">Swap</span>
              <?php endif; ?>
              <button type="button"
                      class="scard-save-btn js-bookmark-btn<?= $isSaved ? ' saved is-saved' : '' ?>"
                      data-item-type="store"
                      data-item-id="<?= $sid ?>"
                      aria-pressed="<?= $isSaved ? 'true' : 'false' ?>"
                      title="<?= $isSaved ? 'Saved' : 'Save' ?>">
                <i class="<?= $isSaved ? 'fa-solid' : 'fa-regular' ?> fa-bookmark"></i>
              </button>
            </div>
            <div class="scard-body">
              <div class="scard-price"><?= e($priceTxt) ?></div>
              <a href="/store/<?= $sid ?>" class="scard-title" title="<?= e($it['title']) ?>"><?= e($it['title']) ?></a>
              <div class="scard-loc"><i class="fa-solid fa-location-dot" style="color:var(--accent);font-size:10px;"></i> <?= e($it['location']) ?></div>
              <div class="scard-footer">
                <?php if ($status !== 'active'): ?>
                  <span class="scard-btn sold"><?= e(ucfirst($status)) ?></span>
                <?php elseif ($isOwner): ?>
                  <span class="scard-btn own" title="You cannot buy your own listing">Your listing</span>
                <?php elseif ($ltype === 'swap'): ?>
                  <a href="/store/<?= $sid ?>" class="scard-btn"><i class="fa-solid fa-arrows-rotate"></i> Offer Swap</a>
                <?php else: ?>
                  <button type="button" class="scard-btn js-buy-item-btn" data-id="<?= $sid ?>" data-title="<?= e($it['title']) ?>" data-price="<?= e($priceTxt) ?>">
                    <i class="fa-solid fa-bag-shopping"></i> <?= $ltype === 'free' ? 'Claim' : 'Buy' ?>
                  </button>
                <?php endif; ?>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="store-empty-box">
          <i class="fa-solid fa-bag-shopping" style="font-size:2.2rem;color:var(--accent);opacity:0.65;margin-bottom:8px;display:block;"></i>
          <h3 style="margin:0 0 6px;color:var(--text-1);">No items listed yet</h3>
          <p style="margin:0;">Switch to the <strong>Sell</strong> tab to list the first item.</p>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- ═══════════════ TAB 2: SELL ═══════════════ -->
  <section class="store-pane<?= $activeTab === 'sell' ? ' active' : '' ?>" id="pane-sell">
    <div class="sell-card">
      <div style="margin-bottom:18px;padding-bottom:12px;border-bottom:1px solid var(--border-light);">
        <h2 style="margin:0 0 4px;font-size:18px;color:var(--text-1);">List an Item for Sale</h2>
        <p style="margin:0;font-size:13px;color:var(--text-3);">Post directly to the Buy tab. You can manage status or remove your listing anytime.</p>
      </div>

      <form action="/store" method="POST" enctype="multipart/form-data" id="inlineSellForm">
        <?= csrf_field() ?>
        <div class="sell-type-row" id="sellTypeSelector">
          <label class="sell-type-opt active" data-type="sell">
            <input type="radio" name="listing_type" value="sell" checked />
            <i class="fa-solid fa-naira-sign"></i> For Sale
          </label>
          <label class="sell-type-opt" data-type="swap">
            <input type="radio" name="listing_type" value="swap" />
            <i class="fa-solid fa-arrows-rotate"></i> Swap
          </label>
          <label class="sell-type-opt" data-type="free">
            <input type="radio" name="listing_type" value="free" />
            <i class="fa-solid fa-gift"></i> Free
          </label>
        </div>

        <div class="sfield" style="margin-bottom:14px;">
          <label for="sellTitle">Item Title *</label>
          <input type="text" id="sellTitle" name="title" maxlength="150" value="<?= e(old('title')) ?>" placeholder="e.g., Samsung 43&quot; Smart TV, Standing Fan" required />
        </div>

        <div class="sell-grid">
          <div class="sfield">
            <label for="sellCategory">Category *</label>
            <select id="sellCategory" name="category" required>
              <?php foreach ($categories as $cat): ?>
                <option value="<?= e($cat) ?>"><?= e($cat) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="sfield">
            <label for="sellCondition">Condition *</label>
            <select id="sellCondition" name="condition_state" required>
              <?php foreach ($conditions as $key => $lbl): ?>
                <option value="<?= e($key) ?>"><?= e($lbl) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="sfield" id="sellPriceGroup">
            <label for="sellPrice">Price (₦) *</label>
            <input type="number" id="sellPrice" name="price" min="0" step="100" value="<?= e(old('price')) ?>" placeholder="e.g., 25000" required />
          </div>
          <div class="sfield">
            <label for="sellLocation">Pickup Street / Area *</label>
            <input type="text" id="sellLocation" name="location" value="<?= e(old('location') ?: (auth()->user() ? auth()->user()->communityLabel() : '')) ?>" placeholder="e.g., Bode Thomas, Surulere" required />
          </div>
        </div>

        <div class="sfield" style="margin-bottom:14px;">
          <label for="sellDesc">Description *</label>
          <textarea id="sellDesc" name="description" rows="4" placeholder="Condition details, age, dimensions, pickup availability..." required><?= e(old('description')) ?></textarea>
        </div>

        <div class="sell-grid">
          <div class="sfield">
            <label for="sellPhone">Contact Phone (optional)</label>
            <input type="text" id="sellPhone" name="contact_phone" value="<?= e(old('contact_phone')) ?>" placeholder="e.g., 0801 234 5678" />
          </div>
          <div class="sfield">
            <label for="sellImages">Photos (up to 5)</label>
            <input type="file" id="sellImages" name="images[]" accept="image/jpeg,image/png,image/gif,image/webp" multiple />
            <div class="sell-preview-row" id="sellPreviewRow"></div>
          </div>
        </div>

        <button type="submit" class="btn-primary" style="display:inline-flex;align-items:center;gap:8px;padding:10px 22px;border-radius:999px;">
          <i class="fa-solid fa-paper-plane"></i> Publish Listing
        </button>
      </form>
    </div>

    <h3 style="margin:0 0 12px;font-size:15.5px;color:var(--text-1);">My Listings (<?= count($myListings) ?>)</h3>
    <?php if (empty($myListings)): ?>
      <div class="store-empty-box" style="padding:2rem;">
        <p style="margin:0;">You haven't posted any Store listings yet.</p>
      </div>
    <?php else: ?>
      <div class="store-grid-7">
        <?php foreach ($myListings as $ml): ?>
          <?php
            $mid  = (int) $ml['id'];
            $mImg = !empty($ml['images_json']) ? ((json_decode((string) $ml['images_json'], true) ?: [])[0] ?? '/img/placeholder-cover.svg') : '/img/placeholder-cover.svg';
            $mPrice = $ml['listing_type'] === 'free' ? 'Free' : ($ml['listing_type'] === 'swap' ? 'Swap' : ('₦' . number_format((float) ($ml['price'] ?? 0), 0)));
          ?>
          <article class="scard<?= $ml['status'] === 'sold' ? ' is-sold' : '' ?>">
            <div class="scard-media">
              <a href="/store/<?= $mid ?>"><img src="<?= e($mImg) ?>" alt="<?= e($ml['title']) ?>" /></a>
              <span class="scard-status-tag <?= e($ml['status']) ?>"><?= e(ucfirst($ml['status'])) ?></span>
            </div>
            <div class="scard-body">
              <div class="scard-price"><?= e($mPrice) ?></div>
              <a href="/store/<?= $mid ?>" class="scard-title"><?= e($ml['title']) ?></a>
              <div class="scard-footer">
                <a href="/store/<?= $mid ?>" class="scard-btn">Manage</a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

  <!-- ═══════════════ TAB 3: GIVEAWAYS ═══════════════ -->
  <section class="store-pane<?= $activeTab === 'giveaways' ? ' active' : '' ?>" id="pane-giveaways">
    <div class="ga-topbar">
      <div>
        <h2 style="margin:0 0 3px;font-size:19px;font-weight:800;color:var(--text-1);">Active Giveaways</h2>
        <p style="margin:0;font-size:13px;color:var(--text-3);">Click any giveaway to view full details, participants, or pick a winner.</p>
      </div>
      <div class="ga-topbar-actions">
        <button type="button" class="ga-past-btn" id="openPastGaBtn">
          <i class="fa-solid fa-clock-rotate-left" style="color:var(--accent);"></i>
          <span>Past Giveaways</span>
          <span class="store-tab-count" id="pastGaBadge"><?= count($pastGiveaways) ?></span>
        </button>
        <button type="button" class="btn-primary" id="openHostGaBtn" style="display:inline-flex;align-items:center;gap:8px;padding:10px 18px;border-radius:999px;">
          <i class="fa-solid fa-gift"></i> Host a Giveaway
        </button>
      </div>
    </div>

    <div class="ga-grid" id="activeGiveawaysGrid"></div>
  </section>
</div>

<!-- Giveaway Details & Participants Overlay -->
<div class="store-modal-bg" id="gaDetailModal" role="dialog" aria-modal="true" aria-labelledby="gaDetailTitle">
  <div class="store-modal" style="max-width:620px;padding:0;overflow:hidden;">
    <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 20px;border-bottom:1px solid var(--border-light);">
      <h3 id="gaDetailTitle" style="margin:0;font-size:15.5px;color:var(--text-1);display:flex;align-items:center;gap:8px;">
        <i class="fa-solid fa-gift" style="color:var(--accent);"></i> Giveaway Details
      </h3>
      <button type="button" id="closeGaDetailBtn" style="width:30px;height:30px;border-radius:50%;border:1px solid var(--border);background:var(--surface-2);color:var(--text-1);cursor:pointer;"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div id="gaDetailBody" style="padding:20px;max-height:78vh;overflow-y:auto;"></div>
  </div>
</div>

<!-- Past Giveaways Overlay -->
<div class="store-modal-bg" id="pastGaModal" role="dialog" aria-modal="true" aria-labelledby="pastGaModalTitle">
  <div class="store-modal" style="max-width:920px;padding:0;overflow:hidden;">
    <div style="display:flex;align-items:center;justify-content:space-between;padding:16px 22px;border-bottom:1px solid var(--border-light);">
      <h3 id="pastGaModalTitle" style="margin:0;font-size:16.5px;color:var(--text-1);display:flex;align-items:center;gap:8px;">
        <i class="fa-solid fa-trophy" style="color:#f59e0b;"></i> Past Giveaways &amp; Winners
      </h3>
      <button type="button" id="closePastGaBtn" style="width:30px;height:30px;border-radius:50%;border:1px solid var(--border);background:var(--surface-2);color:var(--text-1);cursor:pointer;"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div style="padding:20px 22px;max-height:78vh;overflow-y:auto;">
      <div class="ga-grid" id="pastGiveawaysGrid"></div>
    </div>
  </div>
</div>

<!-- Host a Giveaway Modal -->
<div class="store-modal-bg" id="hostGaModal" role="dialog" aria-modal="true">
  <div class="store-modal">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
      <h3 style="margin:0;color:var(--text-1);"><i class="fa-solid fa-gift" style="color:var(--accent);margin-right:6px;"></i>Host a Giveaway</h3>
      <button type="button" id="closeHostGaBtn" style="width:30px;height:30px;border-radius:50%;border:1px solid var(--border);background:var(--surface-2);color:var(--text-1);cursor:pointer;"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <form id="hostGaForm" enctype="multipart/form-data">
      <div class="sfield" style="margin-bottom:11px;">
        <label for="gaTitle">Giveaway Title *</label>
        <input type="text" id="gaTitle" name="title" maxlength="160" placeholder="e.g., New Year Kitchen Gadget Giveaway" required />
      </div>
      <div class="sfield" style="margin-bottom:11px;">
        <label for="gaPrize">Prize / Item *</label>
        <input type="text" id="gaPrize" name="prize_name" maxlength="160" placeholder="e.g., Brand New Blender Set" required />
      </div>
      <div class="sell-grid">
        <div class="sfield">
          <label for="gaCategory">Category</label>
          <select id="gaCategory" name="category">
            <?php foreach ($categories as $cat): ?>
              <option value="<?= e($cat) ?>"><?= e($cat) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="sfield">
          <label for="gaMaxWinners">Number of Winners</label>
          <input type="number" id="gaMaxWinners" name="max_winners" min="1" max="10" value="1" />
        </div>
      </div>
      <div class="sell-grid">
        <div class="sfield">
          <label for="gaLocation">Pickup Location *</label>
          <input type="text" id="gaLocation" name="location" value="<?= e(auth()->user() ? auth()->user()->communityLabel() : '') ?>" required />
        </div>
        <div class="sfield">
          <label for="gaEndsAt">Ends At (optional)</label>
          <input type="datetime-local" id="gaEndsAt" name="ends_at" />
        </div>
      </div>
      <div class="sfield" style="margin-bottom:11px;">
        <label for="gaDesc">Details</label>
        <textarea id="gaDesc" name="description" rows="3" placeholder="Any simple pickup rules or details for neighbors..."></textarea>
      </div>
      <div class="sfield" style="margin-bottom:12px;">
        <label for="gaImage">Prize Photo (optional)</label>
        <input type="file" id="gaImage" name="image" accept="image/jpeg,image/png,image/gif,image/webp" />
      </div>
      <div id="gaFormErr" style="color:var(--danger);font-size:12.5px;font-weight:600;margin-bottom:8px;display:none;"></div>
      <div style="display:flex;justify-content:flex-end;gap:10px;">
        <button type="button" class="btn-secondary" id="cancelHostGaBtn">Cancel</button>
        <button type="submit" class="btn-primary" id="submitHostGaBtn"><i class="fa-solid fa-paper-plane"></i> Publish Giveaway</button>
      </div>
    </form>
  </div>
</div>

<?php $this->section('scripts'); ?>
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const csrf = "<?= csrf_token() ?>";
    let activeGiveaways = <?= json_encode($activeGiveaways, JSON_UNESCAPED_UNICODE) ?>;
    let pastGiveaways   = <?= json_encode($pastGiveaways, JSON_UNESCAPED_UNICODE) ?>;

    const esc = (s) => String(s == null ? "" : s).replace(/[&<>"']/g, c => ({ "&":"&amp;","<":"&lt;",">":"&gt;","\"":"&quot;","'":"&#39;" }[c]));

    function toast(msg, isErr = false) {
      const el = document.createElement("div");
      el.className = "store-toast" + (isErr ? " error" : "");
      el.textContent = msg;
      document.body.appendChild(el);
      setTimeout(() => el.remove(), 3400);
    }

    // ── Section Tabs ───────────────────────────────────────────────────
    const tabBtns = document.querySelectorAll("#storeTabs .store-tab-btn");
    tabBtns.forEach(btn => {
      btn.addEventListener("click", () => {
        const key = btn.dataset.tab;
        tabBtns.forEach(b => b.classList.remove("active"));
        btn.classList.add("active");
        document.querySelectorAll(".store-pane").forEach(p => p.classList.toggle("active", p.id === `pane-${key}`));
        const url = new URL(window.location.href);
        url.searchParams.set("tab", key);
        window.history.replaceState({}, "", url.toString());
      });
    });

    // ── Buy Real-Time Filtering (Search + Select + Budget step=100) ────
    const buySearch = document.getElementById("buySearchInput");
    const buySelect = document.getElementById("buyFilterSelect");
    const buyBudget = document.getElementById("buyBudgetInput");
    const buyCount  = document.getElementById("buyCountLabel");
    const buyCards  = Array.from(document.querySelectorAll("#buyGrid .scard"));

    function filterBuyGrid() {
      const q = (buySearch?.value || "").trim().toLowerCase();
      const sel = buySelect?.value || "all";
      const budgetRaw = (buyBudget?.value || "").trim();
      const maxBudget = budgetRaw !== "" ? parseFloat(budgetRaw) : null;

      let visible = 0;
      buyCards.forEach(card => {
        const type = card.dataset.type || "";
        const cat = card.dataset.cat || "";
        const status = card.dataset.status || "";
        const price = parseFloat(card.dataset.price || "-1");
        const haystack = card.dataset.search || "";

        let matchSel = true;
        if (sel.startsWith("type:")) matchSel = type === sel.slice(5);
        else if (sel.startsWith("cat:")) matchSel = cat === sel.slice(4);
        else if (sel.startsWith("status:")) matchSel = status === sel.slice(7);

        const matchQ = !q || haystack.includes(q);
        const matchBudget = (maxBudget === null || isNaN(maxBudget))
          ? true
          : (price >= 0 && price <= maxBudget);

        const show = matchSel && matchQ && matchBudget;
        card.style.display = show ? "" : "none";
        if (show) visible++;
      });

      if (buyCount) buyCount.textContent = `${visible} item${visible === 1 ? "" : "s"}`;
    }

    buySearch?.addEventListener("input", filterBuyGrid);
    buySelect?.addEventListener("change", filterBuyGrid);
    buyBudget?.addEventListener("input", filterBuyGrid);
    filterBuyGrid();

    // ── Buy Action (Cannot buy own listing!) ───────────────────────────
    document.getElementById("buyGrid")?.addEventListener("click", async (e) => {
      const btn = e.target.closest(".js-buy-item-btn");
      if (!btn || btn.disabled) return;
      const id = btn.dataset.id;
      const title = btn.dataset.title || "this item";
      const price = btn.dataset.price || "";
      if (!confirm(`Confirm you want to buy/claim "${title}" (${price})?`)) return;

      btn.disabled = true;
      try {
        const res = await fetch(`/api/store/${id}/buy`, {
          method: "POST",
          credentials: "same-origin",
          headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrf },
          body: JSON.stringify({ _csrf_token: csrf })
        });
        const data = await res.json();
        if (!res.ok || !data.ok) {
          toast(data.error || "Could not complete purchase.", true);
          btn.disabled = false;
          return;
        }
        toast(data.message || "Purchased!");
        const card = btn.closest(".scard");
        if (card) {
          card.dataset.status = "sold";
          card.classList.add("is-sold");
          const media = card.querySelector(".scard-media");
          if (media && !media.querySelector(".scard-status-tag.sold")) {
            const tag = document.createElement("span");
            tag.className = "scard-status-tag sold";
            tag.textContent = "Sold";
            media.appendChild(tag);
          }
          btn.outerHTML = '<span class="scard-btn sold">Sold</span>';
        }
      } catch (err) {
        toast("Network error.", true);
        btn.disabled = false;
      }
    });

    // ── Inline Sell Tab Logic ──────────────────────────────────────────
    const sellOpts = document.querySelectorAll("#sellTypeSelector .sell-type-opt");
    const sellPriceGroup = document.getElementById("sellPriceGroup");
    const sellPriceInput = document.getElementById("sellPrice");
    sellOpts.forEach(opt => opt.addEventListener("click", () => {
      sellOpts.forEach(o => o.classList.remove("active"));
      opt.classList.add("active");
      const isSell = opt.dataset.type === "sell";
      if (sellPriceGroup) sellPriceGroup.style.display = isSell ? "" : "none";
      if (sellPriceInput) sellPriceInput.required = isSell;
    }));

    const sellImages = document.getElementById("sellImages");
    const sellPreview = document.getElementById("sellPreviewRow");
    sellImages?.addEventListener("change", () => {
      if (!sellPreview) return;
      sellPreview.innerHTML = "";
      Array.from(sellImages.files || []).slice(0, 5).forEach(f => {
        const reader = new FileReader();
        reader.onload = ev => {
          const img = document.createElement("img");
          img.src = ev.target.result;
          sellPreview.appendChild(img);
        };
        reader.readAsDataURL(f);
      });
    });

    // ── Giveaways Rendering, Details Overlay, Past Modal & Pick Winner ──
    const gaDetailModal = document.getElementById("gaDetailModal");
    const gaDetailBody  = document.getElementById("gaDetailBody");
    const pastGaModal   = document.getElementById("pastGaModal");
    let openDetailGaId  = null;

    function findGiveawayById(id) {
      const nid = Number(id);
      return activeGiveaways.find(x => Number(x.id) === nid)
        || pastGiveaways.find(x => Number(x.id) === nid)
        || null;
    }

    function avatarHtml(person, size = 30) {
      if (person.avatar) {
        return `<span class="ga-host-avatar" style="width:${size}px;height:${size}px;"><img src="${esc(person.avatar)}" alt="${esc(person.name || '')}" /></span>`;
      }
      return `<span class="ga-host-avatar" style="width:${size}px;height:${size}px;">${esc(person.initials || '?')}</span>`;
    }

    function renderGiveawayCard(g, isPast = false) {
      const banner = g.image_url
        ? `<img src="${esc(g.image_url)}" alt="${esc(g.title)}" loading="lazy" />`
        : `<i class="fa-solid fa-gift" style="font-size:2.9rem;color:rgba(255,255,255,0.34);"></i>`;

      const winnersHtml = (g.status === "ended" && Array.isArray(g.winners) && g.winners.length > 0)
        ? `<div class="ga-winners-box">
            <div style="font-size:11px;font-weight:800;text-transform:uppercase;color:#b45309;"><i class="fa-solid fa-trophy" style="margin-right:4px;"></i> Winner${g.winners.length === 1 ? '' : 's'}</div>
            ${g.winners.map(w => `
              <div class="ga-winner-row">
                ${avatarHtml(w, 24)}
                <span>${esc(w.name)}</span>
                ${w.handle ? `<span style="font-size:11.5px;color:var(--text-3);font-weight:500;">${esc(w.handle)}</span>` : ''}
              </div>
            `).join("")}
          </div>`
        : '';

      let actionHtml = '';
      if (g.status === "active") {
        if (g.is_host) {
          actionHtml = `<span class="ga-detail-link">Manage &amp; pick winner <i class="fa-solid fa-arrow-right"></i></span>`;
        } else {
          actionHtml = `<button type="button" class="${g.has_joined ? 'btn-secondary' : 'btn-primary'} js-join-ga" data-id="${g.id}" style="padding:6px 14px;border-radius:999px;font-size:12px;">
            <i class="fa-solid ${g.has_joined ? 'fa-check' : 'fa-gift'}"></i> ${g.has_joined ? 'Joined' : 'Join'}
          </button>`;
        }
      } else {
        actionHtml = `<span style="font-size:11.5px;color:var(--text-3);font-weight:600;">Ended ${esc(g.ended_label || '')}</span>`;
      }

      return `
        <article class="ga-card js-open-ga-detail" data-id="${g.id}" tabindex="0" role="button" aria-label="View ${esc(g.title)} details">
          <div class="ga-banner">
            ${banner}
            <div class="ga-banner-scrim"></div>
            <div class="ga-banner-top">
              <span class="ga-banner-pill ${esc(g.status)}">${g.status === 'active' ? 'Live' : 'Ended'}</span>
              <span class="ga-entrants-chip"><i class="fa-solid fa-users"></i> ${g.entries_count}</span>
            </div>
            <div class="ga-banner-prize">
              <i class="fa-solid fa-trophy"></i>
              <span>${esc(g.prize_name)}</span>
            </div>
          </div>
          <div class="ga-body">
            <h3 class="ga-title">${esc(g.title)}</h3>
            <p class="ga-desc">${esc(g.description)}</p>
            <div class="ga-host-row">
              ${avatarHtml({ name: g.host_name, initials: g.host_initials, avatar: g.host_avatar }, 30)}
              <div style="min-width:0;flex:1;">
                <div style="font-weight:700;color:var(--text-1);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                  ${esc(g.host_name)} ${g.host_verified ? '<i class="fa-solid fa-circle-check" style="color:#0ea5e9;font-size:11px;"></i>' : ''}
                </div>
                <div style="font-size:11px;color:var(--text-3);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                  <i class="fa-solid fa-location-dot" style="color:var(--accent);"></i> ${esc(g.location)}
                </div>
              </div>
            </div>
            ${winnersHtml}
            <div class="ga-footer">
              <span style="font-size:11.5px;color:var(--text-3);font-weight:600;"><i class="fa-regular fa-clock"></i> ${g.status === 'active' ? esc(g.ends_label) : ('Completed ' + esc(g.ended_label))}</span>
              ${actionHtml}
            </div>
          </div>
        </article>
      `;
    }

    function renderGiveawayDetailModal(g) {
      if (!g || !gaDetailBody) return;
      const participants = Array.isArray(g.participants) ? g.participants : [];
      const banner = g.image_url
        ? `<img src="${esc(g.image_url)}" alt="${esc(g.title)}" style="width:100%;max-height:230px;object-fit:cover;border-radius:14px;" />`
        : `<div style="height:140px;border-radius:14px;background:linear-gradient(135deg, hsl(140,56%,24%), hsl(140,62%,37%));display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.45);"><i class="fa-solid fa-gift" style="font-size:3rem;"></i></div>`;

      const participantsHtml = participants.length === 0
        ? `<div style="padding:18px;text-align:center;border:1.5px dashed var(--border);border-radius:12px;color:var(--text-3);font-size:13px;">No participants have joined yet. Share this giveaway with neighbors!</div>`
        : `<div class="ga-participant-list">${participants.map(p => `
            <div class="ga-participant-row${p.is_winner ? ' is-winner' : ''}">
              <div class="ga-participant-left">
                ${avatarHtml(p, 36)}
                <div style="min-width:0;">
                  <div style="font-weight:700;color:var(--text-1);font-size:13.5px;display:flex;align-items:center;gap:5px;">
                    <a href="/people/${p.id}" style="color:inherit;text-decoration:none;">${esc(p.name)}</a>
                    ${p.is_verified ? '<i class="fa-solid fa-circle-check" style="color:#0ea5e9;font-size:11px;"></i>' : ''}
                  </div>
                  <div style="font-size:11.5px;color:var(--text-3);">${p.handle ? esc(p.handle) + ' &bull; ' : ''}Joined ${esc(p.joined_at || '')}</div>
                </div>
              </div>
              ${p.is_winner
                ? `<span class="ga-winner-badge"><i class="fa-solid fa-trophy"></i> Winner</span>`
                : (g.is_host && g.status === "active"
                    ? `<button type="button" class="ga-pick-winner-btn js-pick-winner" data-ga-id="${g.id}" data-winner-id="${p.id}" data-winner-name="${esc(p.name)}" data-location="${esc(g.location)}">
                        <i class="fa-solid fa-trophy"></i> Winner
                      </button>`
                    : '')}
            </div>
          `).join("")}</div>`;

      let topActions = '';
      if (g.status === "active" && !g.is_host) {
        topActions = `<button type="button" class="${g.has_joined ? 'btn-secondary' : 'btn-primary'} js-join-ga" data-id="${g.id}" style="padding:9px 18px;border-radius:999px;font-size:13px;">
          <i class="fa-solid ${g.has_joined ? 'fa-check' : 'fa-gift'}"></i> ${g.has_joined ? 'Joined (Click to Leave)' : 'Join This Giveaway'}
        </button>`;
      }

      gaDetailBody.innerHTML = `
        <div style="display:flex;flex-direction:column;gap:14px;">
          ${banner}
          <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;">
            <span class="ga-banner-pill ${esc(g.status)}">${g.status === 'active' ? 'Active Giveaway' : 'Ended'}</span>
            <span style="font-size:12px;color:var(--text-3);font-weight:600;">${esc(g.category)}</span>
          </div>
          <div>
            <div style="font-size:12.5px;font-weight:700;color:var(--accent-dark);margin-bottom:4px;"><i class="fa-solid fa-trophy" style="color:#f59e0b;margin-right:5px;"></i>Prize: ${esc(g.prize_name)}</div>
            <h2 style="margin:0;font-size:1.35rem;font-weight:800;color:var(--text-1);line-height:1.25;">${esc(g.title)}</h2>
          </div>
          <p style="margin:0;font-size:13.5px;color:var(--text-2);line-height:1.65;white-space:pre-line;">${esc(g.description)}</p>
          <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:10px;">
            <div style="padding:10px 12px;border-radius:10px;background:var(--surface-2);border:1px solid var(--border-light);font-size:12.5px;">
              <div style="color:var(--text-3);font-size:11px;font-weight:700;text-transform:uppercase;">Host</div>
              <div style="font-weight:700;color:var(--text-1);margin-top:2px;">${esc(g.host_name)}</div>
            </div>
            <div style="padding:10px 12px;border-radius:10px;background:var(--surface-2);border:1px solid var(--border-light);font-size:12.5px;">
              <div style="color:var(--text-3);font-size:11px;font-weight:700;text-transform:uppercase;">Pickup Location</div>
              <div style="font-weight:700;color:var(--text-1);margin-top:2px;"><i class="fa-solid fa-location-dot" style="color:var(--accent);margin-right:4px;"></i>${esc(g.location)}</div>
            </div>
            <div style="padding:10px 12px;border-radius:10px;background:var(--surface-2);border:1px solid var(--border-light);font-size:12.5px;">
              <div style="color:var(--text-3);font-size:11px;font-weight:700;text-transform:uppercase;">${g.status === 'active' ? 'Ends' : 'Ended'}</div>
              <div style="font-weight:700;color:var(--text-1);margin-top:2px;">${esc(g.status === 'active' ? g.ends_label : g.ended_label)}</div>
            </div>
          </div>
          ${topActions ? `<div>${topActions}</div>` : ''}
          <div style="padding-top:12px;border-top:1px solid var(--border-light);">
            <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap;">
              <h4 style="margin:0;font-size:14.5px;color:var(--text-1);"><i class="fa-solid fa-users" style="color:var(--accent);margin-right:6px;"></i>Participants (${participants.length})</h4>
              ${g.is_host && g.status === "active" && participants.length > 0 ? `<span style="font-size:11.5px;color:var(--text-3);">Click <strong>Winner</strong> next to a participant to end the giveaway &amp; notify them</span>` : ''}
            </div>
            ${participantsHtml}
          </div>
        </div>
      `;
    }

    function openGiveawayDetail(gaId) {
      const g = findGiveawayById(gaId);
      if (!g) return;
      openDetailGaId = Number(g.id);
      renderGiveawayDetailModal(g);
      gaDetailModal.classList.add("open");
    }

    function closeGiveawayDetail() {
      openDetailGaId = null;
      gaDetailModal.classList.remove("open");
    }

    function renderGiveaways() {
      const activeEl = document.getElementById("activeGiveawaysGrid");
      const pastEl   = document.getElementById("pastGiveawaysGrid");
      document.getElementById("pastGaBadge").textContent = pastGiveaways.length;
      document.getElementById("tabGaCount").textContent = activeGiveaways.length;

      activeEl.innerHTML = activeGiveaways.length
        ? activeGiveaways.map(g => renderGiveawayCard(g, false)).join("")
        : `<div class="store-empty-box" style="padding:2.5rem;"><i class="fa-solid fa-gift" style="font-size:2.1rem;color:var(--accent);opacity:0.65;margin-bottom:8px;display:block;"></i><strong style="color:var(--text-1);display:block;margin-bottom:4px;">No active giveaways right now</strong><p style="margin:0;font-size:13px;">Host a giveaway for your neighborhood or check <strong>Past Giveaways</strong> for recent winners.</p></div>`;

      pastEl.innerHTML = pastGiveaways.length
        ? pastGiveaways.map(g => renderGiveawayCard(g, true)).join("")
        : `<div class="store-empty-box" style="padding:2.2rem;"><i class="fa-solid fa-trophy" style="font-size:1.8rem;color:#f59e0b;opacity:0.65;margin-bottom:8px;display:block;"></i><p style="margin:0;">No past giveaways yet.</p></div>`;

      if (openDetailGaId !== null && gaDetailModal.classList.contains("open")) {
        const current = findGiveawayById(openDetailGaId);
        if (current) renderGiveawayDetailModal(current);
      }
    }

    const gaModal = document.getElementById("hostGaModal");
    const gaForm  = document.getElementById("hostGaForm");
    const gaErr   = document.getElementById("gaFormErr");
    document.getElementById("openHostGaBtn")?.addEventListener("click", () => gaModal.classList.add("open"));
    document.getElementById("closeHostGaBtn")?.addEventListener("click", () => gaModal.classList.remove("open"));
    document.getElementById("cancelHostGaBtn")?.addEventListener("click", () => gaModal.classList.remove("open"));
    gaModal?.addEventListener("click", (e) => { if (e.target === gaModal) gaModal.classList.remove("open"); });

    document.getElementById("openPastGaBtn")?.addEventListener("click", () => {
      renderGiveaways();
      pastGaModal.classList.add("open");
    });
    document.getElementById("closePastGaBtn")?.addEventListener("click", () => pastGaModal.classList.remove("open"));
    pastGaModal?.addEventListener("click", (e) => { if (e.target === pastGaModal) pastGaModal.classList.remove("open"); });

    document.getElementById("closeGaDetailBtn")?.addEventListener("click", closeGiveawayDetail);
    gaDetailModal?.addEventListener("click", (e) => { if (e.target === gaDetailModal) closeGiveawayDetail(); });

    document.addEventListener("keydown", (e) => {
      if (e.key !== "Escape") return;
      if (gaDetailModal.classList.contains("open")) closeGiveawayDetail();
      else if (pastGaModal.classList.contains("open")) pastGaModal.classList.remove("open");
      else if (gaModal.classList.contains("open")) gaModal.classList.remove("open");
    });

    gaForm?.addEventListener("submit", async (e) => {
      e.preventDefault();
      gaErr.style.display = "none";
      const btn = document.getElementById("submitHostGaBtn");
      btn.disabled = true;
      try {
        const fd = new FormData(gaForm);
        fd.append("_csrf_token", csrf);
        const res = await fetch("/api/store/giveaways", {
          method: "POST", credentials: "same-origin",
          headers: { "X-CSRF-TOKEN": csrf },
          body: fd
        });
        const data = await res.json();
        if (!res.ok || !data.ok) {
          gaErr.textContent = data.error || "Could not create giveaway.";
          gaErr.style.display = "block";
          return;
        }
        activeGiveaways = data.active || [];
        pastGiveaways = data.past || [];
        gaForm.reset();
        gaModal.classList.remove("open");
        renderGiveaways();
        toast(data.message || "Giveaway live!");
      } finally {
        btn.disabled = false;
      }
    });

    document.addEventListener("click", async (e) => {
      // 1. Pick specific winner (inside Giveaway Detail overlay)
      const pickBtn = e.target.closest(".js-pick-winner");
      if (pickBtn) {
        e.stopPropagation();
        const gaId = pickBtn.dataset.gaId;
        const winnerId = Number(pickBtn.dataset.winnerId);
        const winnerName = pickBtn.dataset.winnerName || "this participant";
        const loc = pickBtn.dataset.location || "the pickup location";
        if (!confirm(`Pick ${winnerName} as the winner? This will end the giveaway and notify them to collect their prize at ${loc}.`)) return;

        pickBtn.disabled = true;
        const res = await fetch(`/api/store/giveaways/${gaId}/winner`, {
          method: "POST", credentials: "same-origin",
          headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrf },
          body: JSON.stringify({ _csrf_token: csrf, winner_id: winnerId })
        });
        const data = await res.json();
        if (res.ok && data.ok) {
          activeGiveaways = data.active || [];
          pastGiveaways = data.past || [];
          renderGiveaways();
          toast(data.message || "Winner selected & notified!");
          // Update notification badges if polling helper exists
          if (window.VicinityNotifications) window.VicinityNotifications.refresh();
        } else {
          toast(data.error || "Could not select winner.", true);
          pickBtn.disabled = false;
        }
        return;
      }

      // 2. Join / Leave giveaway
      const joinBtn = e.target.closest(".js-join-ga");
      if (joinBtn) {
        e.stopPropagation();
        joinBtn.disabled = true;
        const res = await fetch(`/api/store/giveaways/${joinBtn.dataset.id}/join`, {
          method: "POST", credentials: "same-origin",
          headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrf },
          body: JSON.stringify({ _csrf_token: csrf })
        });
        const data = await res.json();
        if (res.ok && data.ok) {
          activeGiveaways = data.active || [];
          pastGiveaways = data.past || [];
          renderGiveaways();
          toast(data.message || "Updated!");
        } else {
          toast(data.error || "Could not update entry.", true);
          joinBtn.disabled = false;
        }
        return;
      }

      // 3. Open giveaway details overlay when clicking any giveaway card
      const card = e.target.closest(".js-open-ga-detail");
      if (card) {
        openGiveawayDetail(Number(card.dataset.id));
      }
    });

    renderGiveaways();

    // If opened via a winner notification (?tab=giveaways&past=1), open Past Giveaways modal automatically
    const qs = new URLSearchParams(window.location.search);
    if (qs.get("past") === "1") {
      pastGaModal.classList.add("open");
    }
  });
</script>
<?php $this->endSection(); ?>
