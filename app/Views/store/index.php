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
  .scard-status-tag.boosted { background: linear-gradient(135deg, #f59e0b, #d97706); color: #fff; }
  .scard.is-boosted { border-color: rgba(245, 158, 11, 0.45); box-shadow: 0 2px 10px rgba(245, 158, 11, 0.08); }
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
  .scard-actions-row {
    display: flex;
    align-items: center;
    gap: 5px;
    width: 100%;
  }
  .scard-actions-row .scard-btn { flex: 1; min-width: 0; }
  .scard-btn-boost {
    background: rgba(245, 158, 11, 0.14);
    color: #b45309;
    border: 1px solid rgba(245, 158, 11, 0.35);
  }
  .scard-btn-boost:hover:not(:disabled) { background: rgba(245, 158, 11, 0.24); }
  .scard-btn-boost:disabled { opacity: 0.72; cursor: default; }
  [data-theme="dark"] .scard-btn-boost { color: #fbbf24; }
  .scard-btn-subtle {
    background: var(--surface-2);
    color: var(--text-1);
    border: 1px solid var(--border);
  }
  .scard-btn-subtle:hover:not(:disabled) { border-color: var(--accent); color: var(--accent); background: var(--surface); }
  .scard-actions-row .scard-btn-icon {
    flex: 0 0 30px;
    width: 30px;
    padding: 6px 0;
    background: var(--surface-2);
    color: var(--text-1);
    border: 1px solid var(--border);
  }
  .scard-actions-row .scard-btn-icon:hover { border-color: var(--accent); color: var(--accent); background: var(--surface); }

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
  .ga-live-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #bbf7d0;
    box-shadow: 0 0 0 0 rgba(187, 247, 208, 0.85);
    animation: gaPulse 1.7s infinite;
  }
  @keyframes gaPulse {
    0%   { box-shadow: 0 0 0 0 rgba(187, 247, 208, 0.85); }
    70%  { box-shadow: 0 0 0 7px rgba(187, 247, 208, 0); }
    100% { box-shadow: 0 0 0 0 rgba(187, 247, 208, 0); }
  }
  .ga-trending-pill {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 4px 9px;
    border-radius: var(--r-full);
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #78350f;
    background: linear-gradient(135deg, #fde68a, #f59e0b);
    box-shadow: 0 3px 10px rgba(245, 158, 11, 0.35);
  }

  /* ── Featured Giveaway Spotlight Hero ── */
  .ga-spotlight {
    position: relative;
    overflow: hidden;
    border-radius: var(--r-2xl);
    background: linear-gradient(135deg, hsl(140, 56%, 20%) 0%, hsl(140, 60%, 30%) 52%, hsl(148, 56%, 36%) 100%);
    color: #fff;
    padding: 22px 24px;
    margin-bottom: 16px;
    display: grid;
    grid-template-columns: 1.35fr 0.65fr;
    gap: 20px;
    align-items: center;
    box-shadow: 0 14px 36px hsla(140, 60%, 16%, 0.24);
  }
  .ga-spotlight::before {
    content: "";
    position: absolute;
    width: 300px;
    height: 300px;
    right: -70px;
    top: -110px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(250, 204, 21, 0.24), transparent 70%);
    pointer-events: none;
  }
  .ga-spotlight::after {
    content: "";
    position: absolute;
    width: 220px;
    height: 220px;
    left: -60px;
    bottom: -95px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(74, 222, 128, 0.22), transparent 70%);
    pointer-events: none;
  }
  .ga-spotlight-left,
  .ga-spotlight-right {
    position: relative;
    z-index: 1;
  }
  .ga-spotlight-kicker {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 11px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.16);
    border: 1px solid rgba(255, 255, 255, 0.22);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    margin-bottom: 10px;
    backdrop-filter: blur(6px);
  }
  .ga-spotlight-prize {
    font-size: 1.55rem;
    font-weight: 800;
    line-height: 1.18;
    margin: 0 0 6px;
    display: flex;
    align-items: center;
    gap: 9px;
    flex-wrap: wrap;
  }
  .ga-spotlight-title {
    margin: 0 0 14px;
    font-size: 14px;
    color: rgba(255, 255, 255, 0.88);
    line-height: 1.45;
  }
  .ga-spotlight-meta {
    display: flex;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;
    margin-bottom: 16px;
  }
  .ga-spotlight-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
  }
  .ga-spot-cta {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 9px 18px;
    border-radius: 999px;
    border: none;
    background: #fff;
    color: hsl(140, 62%, 22%);
    font-size: 13px;
    font-weight: 800;
    cursor: pointer;
    font-family: inherit;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.18);
    transition: transform var(--t-fast), box-shadow var(--t-fast);
  }
  .ga-spot-cta:hover { transform: translateY(-1px); box-shadow: 0 10px 22px rgba(0, 0, 0, 0.24); }
  .ga-spot-ghost {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 9px 16px;
    border-radius: 999px;
    border: 1.5px solid rgba(255, 255, 255, 0.35);
    background: rgba(255, 255, 255, 0.1);
    color: #fff;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    font-family: inherit;
    transition: background var(--t-fast);
  }
  .ga-spot-ghost:hover { background: rgba(255, 255, 255, 0.2); }
  .ga-spotlight-right {
    display: flex;
    flex-direction: column;
    gap: 12px;
    align-items: stretch;
  }
  .ga-spot-media {
    width: 100%;
    height: 126px;
    border-radius: 14px;
    overflow: hidden;
    border: 1.5px solid rgba(255, 255, 255, 0.22);
    background: rgba(255, 255, 255, 0.08);
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .ga-spot-media img { width: 100%; height: 100%; object-fit: cover; display: block; }
  .ga-stats-row {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 8px;
  }
  .ga-stat-pill {
    background: rgba(255, 255, 255, 0.14);
    border: 1px solid rgba(255, 255, 255, 0.18);
    border-radius: 12px;
    padding: 8px 10px;
    text-align: center;
    backdrop-filter: blur(6px);
  }
  .ga-stat-num {
    font-size: 1.15rem;
    font-weight: 800;
    line-height: 1.1;
  }
  .ga-stat-lbl {
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    opacity: 0.85;
    font-weight: 700;
    margin-top: 2px;
  }
  @media (max-width: 780px) {
    .ga-spotlight { grid-template-columns: 1fr; padding: 18px; }
    .ga-spot-media { display: none; }
  }

  /* ── Recent Winner Ticker Pill ── */
  .ga-recent-winner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 9px 14px;
    margin-bottom: 14px;
    border-radius: var(--r-full);
    background: linear-gradient(90deg, rgba(245, 158, 11, 0.13), rgba(251, 191, 36, 0.06));
    border: 1px solid rgba(245, 158, 11, 0.34);
    color: var(--text-1);
    font-size: 12.5px;
    cursor: pointer;
    transition: border-color var(--t-fast), background var(--t-fast);
  }
  .ga-recent-winner:hover {
    border-color: #f59e0b;
    background: linear-gradient(90deg, rgba(245, 158, 11, 0.2), rgba(251, 191, 36, 0.1));
  }
  .ga-recent-winner-left {
    display: flex;
    align-items: center;
    gap: 8px;
    min-width: 0;
    flex-wrap: wrap;
  }
  .ga-recent-winner strong { color: #b45309; }
  [data-theme="dark"] .ga-recent-winner strong { color: #fbbf24; }

  /* ── Filter & Sort Toolbar ── */
  .ga-filter-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    background: var(--surface);
    border: 1px solid var(--border-light);
    border-radius: var(--r-xl);
    padding: 10px 14px;
    margin-bottom: 18px;
    box-shadow: var(--shadow-xs);
  }
  .ga-chips {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
  }
  .ga-chip {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 12px;
    border-radius: 999px;
    border: 1px solid var(--border);
    background: var(--surface-2);
    color: var(--text-2);
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
    transition: all var(--t-fast);
  }
  .ga-chip:hover { border-color: var(--accent); color: var(--text-1); }
  .ga-chip.active {
    background: var(--accent-light);
    border-color: var(--accent);
    color: var(--accent-dark);
    font-weight: 700;
  }
  [data-theme="dark"] .ga-chip.active { color: #4ade80; }
  .ga-filter-controls {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    flex: 1 1 260px;
    justify-content: flex-end;
  }
  .ga-search-wrap {
    position: relative;
    flex: 1 1 170px;
    max-width: 240px;
  }
  .ga-search-wrap i {
    position: absolute;
    left: 11px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 12px;
    color: var(--text-3);
    pointer-events: none;
  }
  .ga-search-wrap input {
    width: 100%;
    padding: 7px 11px 7px 31px;
    border-radius: 999px;
    border: 1px solid var(--border);
    background: var(--surface-2);
    color: var(--text-1);
    font-size: 12.5px;
    font-family: inherit;
    outline: none;
  }
  .ga-search-wrap input:focus { border-color: var(--accent); background: var(--surface); }
  .ga-sort-select {
    padding: 7px 11px;
    border-radius: 999px;
    border: 1px solid var(--border);
    background: var(--surface-2);
    color: var(--text-1);
    font-size: 12.5px;
    font-weight: 600;
    font-family: inherit;
    outline: none;
    cursor: pointer;
  }
  .ga-sort-select:focus { border-color: var(--accent); }

  /* ── Stacked Participant Avatars ── */
  .ga-avatar-stack-row {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 2px;
  }
  .ga-avatar-stack {
    display: inline-flex;
    align-items: center;
  }
  .ga-avatar-stack .ga-host-avatar {
    margin-left: -8px;
    border: 2px solid var(--surface);
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.12);
    font-size: 9.5px;
  }
  .ga-spotlight .ga-avatar-stack .ga-host-avatar {
    border-color: hsl(140, 56%, 24%);
  }
  .ga-avatar-stack .ga-host-avatar:first-child { margin-left: 0; }
  .ga-avatar-more {
    margin-left: 5px;
    font-size: 11.5px;
    font-weight: 700;
    color: var(--text-2);
  }
  .ga-spotlight .ga-avatar-more { color: rgba(255, 255, 255, 0.92); }

  /* ── Live Countdown Pill ── */
  .ga-countdown {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 11.5px;
    font-weight: 700;
    color: var(--text-3);
    white-space: nowrap;
  }
  .ga-countdown.is-soon { color: #b45309; }
  [data-theme="dark"] .ga-countdown.is-soon { color: #fbbf24; }
  .ga-countdown.is-urgent { color: #dc2626; animation: gaBlink 1.3s ease-in-out infinite; }
  [data-theme="dark"] .ga-countdown.is-urgent { color: #f87171; }
  @keyframes gaBlink {
    0%, 100% { opacity: 1; }
    50%      { opacity: 0.6; }
  }

  /* ── Winner Celebration Banner & Confetti ── */
  .ga-winner-celebration {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px 16px;
    border-radius: 14px;
    background: linear-gradient(135deg, rgba(245, 158, 11, 0.18), rgba(16, 185, 129, 0.14));
    border: 1.5px solid rgba(245, 158, 11, 0.48);
    animation: gaPopIn 0.35s var(--ease-spring);
  }
  @keyframes gaPopIn {
    from { opacity: 0; transform: scale(0.92); }
    to   { opacity: 1; transform: scale(1); }
  }
  .ga-winner-celebration-trophy {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
    box-shadow: 0 6px 16px rgba(245, 158, 11, 0.35);
  }
  #gaConfettiCanvas {
    position: fixed;
    inset: 0;
    width: 100vw;
    height: 100vh;
    pointer-events: none;
    z-index: 12000;
  }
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

  /* ── Entry Mode Pills, Tips, Challenges & Referral Badges ── */
  .ga-mode-pill {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 9px;
    border-radius: 999px;
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: 0.02em;
    border: 1px solid var(--border);
    background: var(--surface-2);
    color: var(--text-2);
    width: fit-content;
  }
  .ga-mode-pill.mode-open     { background: var(--accent-light); color: var(--accent-dark); border-color: transparent; }
  .ga-mode-pill.mode-question { background: rgba(14, 165, 233, 0.12); color: #0369a1; border-color: rgba(14, 165, 233, 0.28); }
  .ga-mode-pill.mode-verified { background: rgba(99, 102, 241, 0.12); color: #4338ca; border-color: rgba(99, 102, 241, 0.28); }
  .ga-mode-pill.mode-invite   { background: rgba(245, 158, 11, 0.13); color: #b45309; border-color: rgba(245, 158, 11, 0.3); }
  .ga-mode-pill.mode-share    { background: rgba(236, 72, 153, 0.12); color: #be185d; border-color: rgba(236, 72, 153, 0.28); }
  [data-theme="dark"] .ga-mode-pill.mode-open     { color: #4ade80; }
  [data-theme="dark"] .ga-mode-pill.mode-question { color: #38bdf8; }
  [data-theme="dark"] .ga-mode-pill.mode-verified { color: #a5b4fc; }
  [data-theme="dark"] .ga-mode-pill.mode-invite   { color: #fbbf24; }
  [data-theme="dark"] .ga-mode-pill.mode-share    { color: #f472b6; }

  .ga-mode-tip {
    margin-top: 6px;
    padding: 8px 11px;
    border-radius: 10px;
    background: var(--accent-light);
    color: var(--accent-dark);
    font-size: 12px;
    line-height: 1.45;
    display: flex;
    align-items: flex-start;
    gap: 7px;
  }
  [data-theme="dark"] .ga-mode-tip { color: #86efac; }

  .ga-entry-box {
    padding: 13px 15px;
    border-radius: 12px;
    background: var(--surface-2);
    border: 1.5px solid var(--border);
    display: flex;
    flex-direction: column;
    gap: 10px;
  }
  .ga-entry-box-title {
    font-size: 12.5px;
    font-weight: 800;
    color: var(--text-1);
    display: flex;
    align-items: center;
    gap: 7px;
  }
  .ga-entry-answer-input {
    width: 100%;
    padding: 9px 12px;
    border-radius: 10px;
    border: 1.5px solid var(--border);
    background: var(--surface);
    color: var(--text-1);
    font-size: 13px;
    font-family: inherit;
    outline: none;
  }
  .ga-entry-answer-input:focus { border-color: var(--accent); }
  .ga-ref-link-row {
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .ga-ref-link-row input {
    flex: 1;
    min-width: 0;
    padding: 8px 11px;
    border-radius: 9px;
    border: 1px solid var(--border);
    background: var(--surface);
    color: var(--text-1);
    font-size: 12px;
    font-family: inherit;
  }
  .ga-participant-answer {
    margin-top: 5px;
    padding: 6px 9px;
    border-radius: 8px;
    background: var(--surface);
    border-left: 3px solid var(--accent);
    font-size: 12px;
    color: var(--text-2);
    line-height: 1.4;
    word-break: break-word;
  }
  .ga-ref-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    margin-left: 6px;
    padding: 1px 7px;
    border-radius: 999px;
    background: rgba(245, 158, 11, 0.16);
    color: #b45309;
    font-size: 10.5px;
    font-weight: 800;
  }
  [data-theme="dark"] .ga-ref-badge { color: #fbbf24; }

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
        <?php $storeBoostCost = \App\Services\PointsService::perkCost('boost_store', 50); ?>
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
            $isSaved   = isset($savedStoreIds[$sid]);
            $isBoosted = $status !== 'sold' && !empty($it['boosted_until']) && strtotime((string) $it['boosted_until']) > time();
          ?>
          <article class="scard<?= $status === 'sold' ? ' is-sold' : '' ?><?= $isBoosted ? ' is-boosted' : '' ?>"
                   data-id="<?= $sid ?>"
                   data-type="<?= e($ltype) ?>"
                   data-cat="<?= e(strtolower((string) $it['category'])) ?>"
                   data-status="<?= e($status) ?>"
                   data-boosted="<?= $isBoosted ? '1' : '0' ?>"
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
              <?php if ($isBoosted): ?>
                <span class="scard-status-tag boosted" style="<?= ($ltype === 'free' || $ltype === 'swap') ? 'top:31px;' : '' ?>"><i class="fa-solid fa-bolt"></i> Featured</span>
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
              <?php $sellerId = (int) $it['user_id']; ?>
              <div class="scard-footer">
                <?php if ($status !== 'active'): ?>
                  <?php if ($isOwner && $status === 'reserved'): ?>
                    <a href="/store/<?= $sid ?>" class="scard-btn sold">Reserved &middot; Manage</a>
                  <?php else: ?>
                    <span class="scard-btn sold"><?= e(ucfirst($status)) ?></span>
                  <?php endif; ?>
                <?php elseif ($isOwner): ?>
                  <div class="scard-actions-row">
                    <button type="button"
                            class="scard-btn scard-btn-boost js-boost-store-btn"
                            data-id="<?= $sid ?>"
                            data-title="<?= e($it['title']) ?>"
                            data-cost="<?= $storeBoostCost ?>"
                            <?= $isBoosted ? 'disabled' : '' ?>
                            title="<?= $isBoosted ? 'Featured' : "Boost listing ({$storeBoostCost} pts)" ?>">
                      <i class="fa-solid fa-bolt"></i> <?= $isBoosted ? 'Featured' : 'Boost' ?>
                    </button>
                    <button type="button"
                            class="scard-btn scard-btn-subtle js-mark-sold-btn"
                            data-id="<?= $sid ?>"
                            data-title="<?= e($it['title']) ?>"
                            title="Mark listing as Sold">
                      <i class="fa-solid fa-check"></i> Sold
                    </button>
                  </div>
                <?php else: ?>
                  <div class="scard-actions-row">
                    <?php if ($ltype === 'swap'): ?>
                      <a href="/store/<?= $sid ?>" class="scard-btn"><i class="fa-solid fa-arrows-rotate"></i> Swap</a>
                    <?php else: ?>
                      <button type="button" class="scard-btn js-buy-item-btn" data-id="<?= $sid ?>" data-title="<?= e($it['title']) ?>" data-price="<?= e($priceTxt) ?>">
                        <i class="fa-solid fa-bag-shopping"></i> <?= $ltype === 'free' ? 'Claim' : 'Buy' ?>
                      </button>
                    <?php endif; ?>
                    <?php if (isset($friendIds[$sellerId])): ?>
                      <button type="button"
                              class="scard-btn scard-btn-icon js-store-chat-btn"
                              data-seller-id="<?= $sellerId ?>"
                              title="Chat with <?= e($it['seller_name']) ?>">
                        <i class="fa-regular fa-comment-dots"></i>
                      </button>
                    <?php else: ?>
                      <a href="/store/<?= $sid ?>#offers"
                         class="scard-btn scard-btn-icon"
                         title="Offer / message <?= e($it['seller_name']) ?>">
                        <i class="fa-regular fa-paper-plane"></i>
                      </a>
                    <?php endif; ?>
                  </div>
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
    <!-- 1. Featured Giveaway Spotlight + Live Stats -->
    <div id="gaSpotlightWrap"></div>

    <!-- 2. Recent Winner Ticker Pill (opens Past Giveaways) -->
    <div id="gaRecentWinnerWrap"></div>

    <!-- 3. Header Actions -->
    <div class="ga-topbar" style="margin-bottom:12px;">
      <div>
        <h2 style="margin:0 0 2px;font-size:18px;font-weight:800;color:var(--text-1);">Active Giveaways</h2>
        <p style="margin:0;font-size:12.5px;color:var(--text-3);">Click any card to view full details, participants, or crown a winner.</p>
      </div>
      <div class="ga-topbar-actions">
        <button type="button" class="ga-past-btn" id="openPastGaBtn">
          <i class="fa-solid fa-clock-rotate-left" style="color:var(--accent);"></i>
          <span>Past Giveaways</span>
          <span class="store-tab-count" id="pastGaBadge"><?= count($pastGiveaways) ?></span>
        </button>
        <button type="button" class="btn-primary" id="openHostGaBtn" style="display:inline-flex;align-items:center;gap:8px;padding:9px 18px;border-radius:999px;">
          <i class="fa-solid fa-gift"></i> Host a Giveaway
        </button>
      </div>
    </div>

    <!-- 4. Lightweight Filter & Sort Toolbar -->
    <div class="ga-filter-bar" id="gaFilterBar">
      <div class="ga-chips" role="group" aria-label="Filter giveaways">
        <button type="button" class="ga-chip active" data-ga-filter="all">All</button>
        <button type="button" class="ga-chip" data-ga-filter="trending"><i class="fa-solid fa-fire" style="color:#f59e0b;"></i> Trending</button>
        <button type="button" class="ga-chip" data-ga-filter="ending_soon"><i class="fa-regular fa-clock"></i> Ending Soon</button>
        <button type="button" class="ga-chip" data-ga-filter="joined"><i class="fa-solid fa-ticket"></i> Joined</button>
        <button type="button" class="ga-chip" data-ga-filter="hosted"><i class="fa-solid fa-crown"></i> Hosted by Me</button>
      </div>
      <div class="ga-filter-controls">
        <div class="ga-search-wrap">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="text" id="gaSearchInput" placeholder="Search giveaways..." autocomplete="off" />
        </div>
        <select id="gaSortSelect" class="ga-sort-select" aria-label="Sort giveaways">
          <option value="newest">Newest</option>
          <option value="entries">Most Entries</option>
          <option value="ending">Ending Soon</option>
        </select>
      </div>
    </div>

    <div class="ga-grid" id="activeGiveawaysGrid"></div>
  </section>
</div>

<canvas id="gaConfettiCanvas" aria-hidden="true"></canvas>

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
        <label for="gaEntryMode">Entry Mode</label>
        <select id="gaEntryMode" name="entry_mode">
          <option value="open" selected>Open Entry (1-Click Join)</option>
          <option value="question">Quick Question</option>
          <option value="verified">Verified Neighbors Only</option>
          <option value="invite">Invite a Friend (Referral Bonus)</option>
          <option value="share">Share to Enter</option>
        </select>
        <div class="ga-mode-tip" id="gaEntryModeTip">
          <i class="fa-solid fa-lightbulb" style="margin-top:2px;flex-shrink:0;"></i>
          <span>Best for quick giveaways with maximum neighborhood turnout.</span>
        </div>
      </div>
      <div class="sfield" id="gaQuestionField" style="margin-bottom:11px;display:none;">
        <label for="gaEntryQuestion">Your Question for Participants *</label>
        <input type="text" id="gaEntryQuestion" name="entry_question" maxlength="255" placeholder="e.g., What's your favorite local spot in Surulere?" />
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

    // ── Buy, Chat & Owner Quick-Actions ────────────────────────────────
    document.getElementById("buyGrid")?.addEventListener("click", async (e) => {
      const chatBtn = e.target.closest(".js-store-chat-btn");
      if (chatBtn) {
        const sid = Number(chatBtn.dataset.sellerId || 0);
        if (sid && window.VicinityMessenger && typeof window.VicinityMessenger.openChat === "function") {
          window.VicinityMessenger.openChat(sid);
        }
        return;
      }

      const boostBtn = e.target.closest(".js-boost-store-btn");
      if (boostBtn && !boostBtn.disabled) {
        const id = boostBtn.dataset.id;
        const title = boostBtn.dataset.title || "this listing";
        const boostCost = Number(boostBtn.dataset.cost || 50);
        if (!confirm(`Spend ${boostCost} Vicinity Points to Feature "${title}" at the top of the Store?`)) return;
        boostBtn.disabled = true;
        try {
          const res = await fetch("/api/points/redeem", {
            method: "POST",
            credentials: "same-origin",
            headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrf },
            body: JSON.stringify({ _csrf_token: csrf, perk_key: "boost_store", target_id: Number(id) })
          });
          const data = await res.json();
          if (!res.ok || !data.ok) {
            toast(data.error || "Could not boost listing.", true);
            boostBtn.disabled = false;
            return;
          }
          toast(data.message || "Listing boosted for 48h!");
          const card = boostBtn.closest(".scard");
          if (card) {
            card.classList.add("is-boosted");
            card.dataset.boosted = "1";
            const media = card.querySelector(".scard-media");
            if (media && !media.querySelector(".scard-status-tag.boosted")) {
              const tag = document.createElement("span");
              tag.className = "scard-status-tag boosted";
              if (card.dataset.type === "free" || card.dataset.type === "swap") tag.style.top = "31px";
              tag.innerHTML = '<i class="fa-solid fa-bolt"></i> Featured';
              media.appendChild(tag);
            }
          }
          boostBtn.innerHTML = '<i class="fa-solid fa-bolt"></i> Featured';
          const hdrPts = document.querySelector(".acc-points-bal");
          if (hdrPts && data.summary && typeof data.summary.balance !== "undefined") {
            hdrPts.innerHTML = `<i class="fa-solid fa-coins" style="color:#f59e0b;"></i> ${Number(data.summary.balance)} pts`;
          }
        } catch {
          toast("Network error.", true);
          boostBtn.disabled = false;
        }
        return;
      }

      const soldBtn = e.target.closest(".js-mark-sold-btn");
      if (soldBtn && !soldBtn.disabled) {
        const id = soldBtn.dataset.id;
        const title = soldBtn.dataset.title || "this listing";
        if (!confirm(`Mark "${title}" as Sold?`)) return;
        soldBtn.disabled = true;
        try {
          const res = await fetch(`/api/store/${id}/status`, {
            method: "POST",
            credentials: "same-origin",
            headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrf },
            body: JSON.stringify({ _csrf_token: csrf, status: "sold" })
          });
          const data = await res.json();
          if (!res.ok || !data.ok) {
            toast(data.error || "Could not mark as sold.", true);
            soldBtn.disabled = false;
            return;
          }
          toast("Listing marked as Sold.");
          const card = soldBtn.closest(".scard");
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
            const footer = card.querySelector(".scard-footer");
            if (footer) footer.innerHTML = '<span class="scard-btn sold">Sold</span>';
          }
        } catch {
          toast("Network error.", true);
          soldBtn.disabled = false;
        }
        return;
      }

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
          const footer = btn.closest(".scard-footer");
          if (footer) footer.innerHTML = '<span class="scard-btn sold">Sold</span>';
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

    // ── Giveaways: Spotlight, Avatars, Countdowns, Filters & Confetti ──
    const gaDetailModal = document.getElementById("gaDetailModal");
    const gaDetailBody  = document.getElementById("gaDetailBody");
    const pastGaModal   = document.getElementById("pastGaModal");
    const gaSearchInput = document.getElementById("gaSearchInput");
    const gaSortSelect  = document.getElementById("gaSortSelect");
    const spotlightWrap = document.getElementById("gaSpotlightWrap");
    const recentWinWrap = document.getElementById("gaRecentWinnerWrap");
    let openDetailGaId  = null;
    let gaFilter        = "all";
    let gaSort          = "newest";
    let gaQuery         = "";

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

    function stackedAvatarsHtml(participants, size = 24, maxShow = 4) {
      const list = Array.isArray(participants) ? participants : [];
      if (list.length === 0) {
        return `<span style="font-size:11.5px;opacity:0.78;">Be the first neighbor to enter!</span>`;
      }
      const shown = list.slice(0, maxShow);
      const extra = list.length - shown.length;
      return `
        <div class="ga-avatar-stack-row">
          <div class="ga-avatar-stack">
            ${shown.map(p => avatarHtml(p, size)).join("")}
          </div>
          <span class="ga-avatar-more">${extra > 0 ? `+${extra} more joined` : `${list.length} joined`}</span>
        </div>
      `;
    }

    function isTrendingGa(g) {
      if (g.status !== "active") return false;
      const cnt = Number(g.entries_count || 0);
      if (cnt >= 3) return true;
      const maxCnt = activeGiveaways.reduce((m, x) => Math.max(m, Number(x.entries_count || 0)), 0);
      return maxCnt >= 2 && cnt === maxCnt;
    }

    function formatCountdown(endsAtMs, fallbackLabel) {
      if (!endsAtMs) return { text: fallbackLabel || "Until host picks winner", cls: "" };
      const diff = Number(endsAtMs) - Date.now();
      if (diff <= 0) return { text: "Ending soon", cls: "is-urgent" };
      const totalSec = Math.floor(diff / 1000);
      const d = Math.floor(totalSec / 86400);
      const h = Math.floor((totalSec % 86400) / 3600);
      const m = Math.floor((totalSec % 3600) / 60);
      const s = totalSec % 60;
      const pad = (n) => String(n).padStart(2, "0");
      if (d > 0) return { text: `${d}d ${pad(h)}h left`, cls: d <= 1 ? "is-soon" : "" };
      if (h > 0) return { text: `${pad(h)}h ${pad(m)}m ${pad(s)}s left`, cls: h < 1 ? "is-urgent" : "is-soon" };
      return { text: `${pad(m)}m ${pad(s)}s left`, cls: "is-urgent" };
    }

    function updateLiveCountdowns() {
      document.querySelectorAll(".js-ga-countdown[data-ends-ms]").forEach(el => {
        const ms = Number(el.dataset.endsMs);
        if (!ms) return;
        const info = formatCountdown(ms);
        el.className = `ga-countdown js-ga-countdown ${info.cls}`;
        el.innerHTML = `<i class="fa-regular fa-clock"></i> ${esc(info.text)}`;
      });
    }

    // ── Canvas Confetti Burst on Winner Reveal ──
    function launchConfetti() {
      const canvas = document.getElementById("gaConfettiCanvas");
      if (!canvas) return;
      const ctx = canvas.getContext("2d");
      if (!ctx) return;
      const W = canvas.width = window.innerWidth;
      const H = canvas.height = window.innerHeight;
      const colors = ["#10b981", "#34d399", "#f59e0b", "#fbbf24", "#ffffff", "#38bdf8"];
      const pieces = Array.from({ length: 130 }, () => ({
        x: W * (0.2 + Math.random() * 0.6),
        y: H * (0.18 + Math.random() * 0.15),
        w: 6 + Math.random() * 7,
        h: 4 + Math.random() * 5,
        vx: (Math.random() - 0.5) * 11,
        vy: -6 - Math.random() * 9,
        rot: Math.random() * Math.PI * 2,
        vrot: (Math.random() - 0.5) * 0.25,
        color: colors[Math.floor(Math.random() * colors.length)],
        life: 1,
      }));
      const start = performance.now();
      function frame(now) {
        const elapsed = now - start;
        ctx.clearRect(0, 0, W, H);
        let alive = false;
        pieces.forEach(p => {
          p.vy += 0.28;
          p.x += p.vx;
          p.y += p.vy;
          p.rot += p.vrot;
          p.life = Math.max(0, 1 - elapsed / 2600);
          if (p.life > 0 && p.y < H + 30) {
            alive = true;
            ctx.save();
            ctx.globalAlpha = p.life;
            ctx.translate(p.x, p.y);
            ctx.rotate(p.rot);
            ctx.fillStyle = p.color;
            ctx.fillRect(-p.w / 2, -p.h / 2, p.w, p.h);
            ctx.restore();
          }
        });
        if (alive && elapsed < 2700) requestAnimationFrame(frame);
        else ctx.clearRect(0, 0, W, H);
      }
      requestAnimationFrame(frame);
    }

    function renderSpotlightAndTicker() {
      const totalEntries = activeGiveaways.reduce((sum, g) => sum + Number(g.entries_count || 0), 0);
      const totalWinners = pastGiveaways.reduce((sum, g) => sum + ((Array.isArray(g.winners) ? g.winners.length : 0)), 0);

      if (spotlightWrap) {
        if (activeGiveaways.length === 0) {
          spotlightWrap.innerHTML = `
            <div class="ga-spotlight" style="grid-template-columns:1.4fr 0.6fr;">
              <div class="ga-spotlight-left">
                <span class="ga-spotlight-kicker"><i class="fa-solid fa-gift"></i> Neighborhood Giveaways</span>
                <h2 class="ga-spotlight-prize">Share Something Special With Your Community</h2>
                <p class="ga-spotlight-title">Host a free giveaway, watch neighbors join live, and crown a winner with one click.</p>
                <div class="ga-spotlight-actions">
                  <button type="button" class="ga-spot-cta" id="spotHostBtn"><i class="fa-solid fa-gift"></i> Host First Giveaway</button>
                  <button type="button" class="ga-spot-ghost" id="spotPastBtn"><i class="fa-solid fa-trophy"></i> View Past Winners</button>
                </div>
              </div>
              <div class="ga-spotlight-right">
                <div class="ga-stats-row">
                  <div class="ga-stat-pill"><div class="ga-stat-num">0</div><div class="ga-stat-lbl">Active</div></div>
                  <div class="ga-stat-pill"><div class="ga-stat-num">0</div><div class="ga-stat-lbl">Entries</div></div>
                  <div class="ga-stat-pill"><div class="ga-stat-num">${totalWinners}</div><div class="ga-stat-lbl">Winners</div></div>
                </div>
              </div>
            </div>
          `;
        } else {
          const featured = [...activeGiveaways].sort((a, b) =>
            (Number(b.entries_count || 0) - Number(a.entries_count || 0)) ||
            (Number(b.created_at_ms || 0) - Number(a.created_at_ms || 0))
          )[0];
          const cd = formatCountdown(featured.ends_at_ms, featured.ends_label);
          const spotMedia = featured.image_url
            ? `<div class="ga-spot-media"><img src="${esc(featured.image_url)}" alt="${esc(featured.title)}" /></div>`
            : `<div class="ga-spot-media"><i class="fa-solid fa-gift" style="font-size:2.6rem;color:rgba(255,255,255,0.45);"></i></div>`;
          const ctaBtn = featured.is_host
            ? `<button type="button" class="ga-spot-cta js-open-ga-detail" data-id="${featured.id}"><i class="fa-solid fa-crown"></i> Manage Giveaway</button>`
            : `<button type="button" class="ga-spot-cta js-join-ga" data-id="${featured.id}"><i class="fa-solid ${featured.has_joined ? 'fa-check' : 'fa-ticket'}"></i> ${featured.has_joined ? 'Joined' : 'Enter Now'}</button>`;
          spotlightWrap.innerHTML = `
            <div class="ga-spotlight">
              <div class="ga-spotlight-left">
                <span class="ga-spotlight-kicker"><span class="ga-live-dot"></span> Featured Giveaway</span>
                <h2 class="ga-spotlight-prize"><i class="fa-solid fa-trophy" style="color:#fde047;"></i> ${esc(featured.prize_name)}</h2>
                <p class="ga-spotlight-title">${esc(featured.title)} &bull; Hosted by <strong>${esc(featured.host_name)}</strong></p>
                <div class="ga-spotlight-meta">
                  ${stackedAvatarsHtml(featured.participants, 26, 4)}
                  <span style="font-size:12px;opacity:0.9;font-weight:600;">
                    <i class="fa-regular fa-clock"></i> ${esc(cd.text)}
                  </span>
                </div>
                <div class="ga-spotlight-actions">
                  ${ctaBtn}
                  <button type="button" class="ga-spot-ghost js-open-ga-detail" data-id="${featured.id}"><i class="fa-regular fa-eye"></i> View Details</button>
                </div>
              </div>
              <div class="ga-spotlight-right">
                ${spotMedia}
                <div class="ga-stats-row">
                  <div class="ga-stat-pill"><div class="ga-stat-num">${activeGiveaways.length}</div><div class="ga-stat-lbl">Active</div></div>
                  <div class="ga-stat-pill"><div class="ga-stat-num">${totalEntries}</div><div class="ga-stat-lbl">Entries</div></div>
                  <div class="ga-stat-pill"><div class="ga-stat-num">${totalWinners}</div><div class="ga-stat-lbl">Winners</div></div>
                </div>
              </div>
            </div>
          `;
        }
        document.getElementById("spotHostBtn")?.addEventListener("click", () => gaModal.classList.add("open"));
        document.getElementById("spotPastBtn")?.addEventListener("click", () => pastGaModal.classList.add("open"));
      }

      if (recentWinWrap) {
        const latestWithWinner = pastGiveaways.find(g => Array.isArray(g.winners) && g.winners.length > 0);
        if (latestWithWinner) {
          const w = latestWithWinner.winners[0];
          recentWinWrap.innerHTML = `
            <div class="ga-recent-winner js-open-past-ga" role="button" tabindex="0">
              <div class="ga-recent-winner-left">
                <i class="fa-solid fa-trophy" style="color:#f59e0b;font-size:14px;"></i>
                <span>Recent winner: <strong>${esc(w.handle || w.name)}</strong> won <strong>${esc(latestWithWinner.prize_name)}</strong>${latestWithWinner.ended_label ? ` &bull; ${esc(latestWithWinner.ended_label)}` : ''}</span>
              </div>
              <span style="font-size:12px;font-weight:700;color:var(--accent);white-space:nowrap;">See all <i class="fa-solid fa-chevron-right" style="font-size:10px;"></i></span>
            </div>
          `;
        } else {
          recentWinWrap.innerHTML = "";
        }
      }
    }

    function getFilteredActiveGiveaways() {
      const q = gaQuery.trim().toLowerCase();
      let list = activeGiveaways.filter(g => {
        if (gaFilter === "trending" && !isTrendingGa(g)) return false;
        if (gaFilter === "ending_soon") {
          if (!g.ends_at_ms) return false;
          const diff = Number(g.ends_at_ms) - Date.now();
          if (diff <= 0 || diff > 48 * 3600 * 1000) return false;
        }
        if (gaFilter === "joined" && !g.has_joined) return false;
        if (gaFilter === "hosted" && !g.is_host) return false;
        if (q) {
          const hay = `${g.title} ${g.prize_name} ${g.description} ${g.host_name} ${g.location} ${g.category}`.toLowerCase();
          if (!hay.includes(q)) return false;
        }
        return true;
      });
      if (gaSort === "entries") {
        list.sort((a, b) => Number(b.entries_count || 0) - Number(a.entries_count || 0));
      } else if (gaSort === "ending") {
        list.sort((a, b) => {
          const am = a.ends_at_ms ? Number(a.ends_at_ms) : Number.MAX_SAFE_INTEGER;
          const bm = b.ends_at_ms ? Number(b.ends_at_ms) : Number.MAX_SAFE_INTEGER;
          return am - bm;
        });
      } else {
        list.sort((a, b) => Number(b.created_at_ms || b.id || 0) - Number(a.created_at_ms || a.id || 0));
      }
      return list;
    }

    const ENTRY_MODE_META = {
      open: {
        label: "1-Click",
        icon: "fa-bolt",
        tip: "Best for quick giveaways with maximum neighborhood turnout."
      },
      question: {
        label: "Question",
        icon: "fa-comment-dots",
        tip: "Best for personal giveaways where you want to read answers before picking a winner."
      },
      verified: {
        label: "Verified Only",
        icon: "fa-circle-check",
        tip: "Best for high-value prizes when you want to avoid spam or fake accounts."
      },
      invite: {
        label: "Invite Bonus",
        icon: "fa-user-plus",
        tip: "Best for growing your giveaway — entrants get a personal referral link and earn a bonus badge when friends join."
      },
      share: {
        label: "Share",
        icon: "fa-share-nodes",
        tip: "Best for spreading the word fast on WhatsApp, X, or Facebook — Join unlocks right after sharing."
      }
    };

    const gaModeSelect   = document.getElementById("gaEntryMode");
    const gaModeTip      = document.getElementById("gaEntryModeTip");
    const gaQuestionWrap = document.getElementById("gaQuestionField");
    const gaQuestionInp  = document.getElementById("gaEntryQuestion");
    const unlockedShares = new Set();
    const capturedRefs   = {};

    function syncHostEntryModeUI() {
      if (!gaModeSelect) return;
      const mode = gaModeSelect.value || "open";
      const meta = ENTRY_MODE_META[mode] || ENTRY_MODE_META.open;
      if (gaModeTip) {
        gaModeTip.innerHTML = `<i class="fa-solid fa-lightbulb" style="margin-top:2px;flex-shrink:0;"></i><span>${esc(meta.tip)}</span>`;
      }
      if (gaQuestionWrap) {
        const showQ = mode === "question";
        gaQuestionWrap.style.display = showQ ? "block" : "none";
        if (gaQuestionInp) gaQuestionInp.required = showQ;
      }
    }
    gaModeSelect?.addEventListener("change", syncHostEntryModeUI);
    syncHostEntryModeUI();

    function modePillHtml(mode) {
      const key = ENTRY_MODE_META[mode] ? mode : "open";
      const m = ENTRY_MODE_META[key];
      return `<span class="ga-mode-pill mode-${key}"><i class="fa-solid ${m.icon}"></i> ${esc(m.label)}</span>`;
    }

    function renderGiveawayCard(g, isPast = false) {
      const banner = g.image_url
        ? `<img src="${esc(g.image_url)}" alt="${esc(g.title)}" loading="lazy" />`
        : `<i class="fa-solid fa-gift" style="font-size:2.9rem;color:rgba(255,255,255,0.34);"></i>`;

      const trendingPill = (!isPast && isTrendingGa(g))
        ? `<span class="ga-trending-pill"><i class="fa-solid fa-fire"></i> Trending</span>`
        : '';

      const cdInfo = g.status === "active" ? formatCountdown(g.ends_at_ms, g.ends_label) : null;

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

      const footerLeft = g.status === "active"
        ? (g.ends_at_ms
            ? `<span class="ga-countdown js-ga-countdown ${cdInfo.cls}" data-ends-ms="${g.ends_at_ms}"><i class="fa-regular fa-clock"></i> ${esc(cdInfo.text)}</span>`
            : `<span class="ga-countdown"><i class="fa-regular fa-clock"></i> ${esc(g.ends_label)}</span>`)
        : `<span class="ga-countdown"><i class="fa-regular fa-calendar-check"></i> Completed ${esc(g.ended_label)}</span>`;

      return `
        <article class="ga-card js-open-ga-detail" data-id="${g.id}" tabindex="0" role="button" aria-label="View ${esc(g.title)} details">
          <div class="ga-banner">
            ${banner}
            <div class="ga-banner-scrim"></div>
            <div class="ga-banner-top">
              <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
                <span class="ga-banner-pill ${esc(g.status)}">${g.status === 'active' ? '<span class="ga-live-dot"></span> Live' : 'Ended'}</span>
                ${trendingPill}
              </div>
              <span class="ga-entrants-chip"><i class="fa-solid fa-users"></i> ${g.entries_count}</span>
            </div>
            <div class="ga-banner-prize">
              <i class="fa-solid fa-trophy"></i>
              <span>${esc(g.prize_name)}</span>
            </div>
          </div>
          <div class="ga-body">
            <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap;">
              ${modePillHtml(g.entry_mode)}
              <span style="font-size:11px;color:var(--text-3);font-weight:600;">${esc(g.category)}</span>
            </div>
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
            ${!isPast ? stackedAvatarsHtml(g.participants, 24, 4) : ''}
            ${winnersHtml}
            <div class="ga-footer">
              ${footerLeft}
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
              <div class="ga-participant-left" style="flex:1;">
                ${avatarHtml(p, 36)}
                <div style="min-width:0;flex:1;">
                  <div style="font-weight:700;color:var(--text-1);font-size:13.5px;display:flex;align-items:center;gap:5px;flex-wrap:wrap;">
                    <a href="/people/${p.id}" style="color:inherit;text-decoration:none;">${esc(p.name)}</a>
                    ${p.is_verified ? '<i class="fa-solid fa-circle-check" style="color:#0ea5e9;font-size:11px;"></i>' : ''}
                    ${p.has_multiplier ? '<span class="ga-ref-badge" style="background:rgba(245,158,11,0.16);color:#b45309;border-color:rgba(245,158,11,0.35);"><i class="fa-solid fa-dice"></i> 2&times; Lucky</span>' : ''}
                    ${Number(p.referred_count || 0) > 0 ? `<span class="ga-ref-badge"><i class="fa-solid fa-handshake"></i> +${Number(p.referred_count)} referred</span>` : ''}
                  </div>
                  <div style="font-size:11.5px;color:var(--text-3);">${p.handle ? esc(p.handle) + ' &bull; ' : ''}Joined ${esc(p.joined_at || '')}</div>
                  ${p.entry_answer ? `<div class="ga-participant-answer">&ldquo;${esc(p.entry_answer)}&rdquo;</div>` : ''}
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

      const mode = g.entry_mode || "open";
      let entryChallengeHtml = '';
      if (g.status === "active" && !g.is_host) {
        if (g.has_joined) {
          const refUrl = `${window.location.origin}/store?tab=giveaways&ga=${g.id}&ref=${g.viewer_id || ''}`;
          const viewerEntry = participants.find(p => Number(p.id) === Number(g.viewer_id));
          const hasLucky = Boolean(viewerEntry && viewerEntry.has_multiplier);
          const luckyNoteHtml = hasLucky
            ? `<span class="ga-ref-badge" style="background:rgba(245,158,11,0.16);color:#b45309;border-color:rgba(245,158,11,0.35);padding:5px 11px;"><i class="fa-solid fa-dice"></i> 2&times; Lucky Entry Active</span>`
            : `<a href="/points" style="font-size:12px;font-weight:700;color:var(--accent);text-decoration:none;display:inline-flex;align-items:center;gap:5px;"><i class="fa-solid fa-coins" style="color:#f59e0b;"></i> Get 2&times; Lucky Entry in Point Shop &rarr;</a>`;
          entryChallengeHtml = mode === "invite"
            ? `<div class="ga-entry-box">
                <div class="ga-entry-box-title"><i class="fa-solid fa-user-plus" style="color:#f59e0b;"></i> Share Your Invite Link for Bonus Entry Badges</div>
                <div class="ga-ref-link-row">
                  <input type="text" value="${esc(refUrl)}" readonly id="gaRefLinkInput" />
                  <button type="button" class="btn-secondary js-copy-ref" data-url="${esc(refUrl)}" style="padding:8px 13px;border-radius:9px;font-size:12px;white-space:nowrap;">
                    <i class="fa-regular fa-copy"></i> Copy Link
                  </button>
                </div>
                <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                  <button type="button" class="btn-secondary js-join-ga" data-id="${g.id}" style="width:fit-content;padding:7px 14px;border-radius:999px;font-size:12px;">
                    <i class="fa-solid fa-check"></i> Joined (Click to Leave)
                  </button>
                  ${luckyNoteHtml}
                </div>
              </div>`
            : `<div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                <button type="button" class="btn-secondary js-join-ga" data-id="${g.id}" style="padding:9px 18px;border-radius:999px;font-size:13px;">
                  <i class="fa-solid fa-check"></i> Joined (Click to Leave)
                </button>
                ${luckyNoteHtml}
              </div>`;
        } else if (mode === "verified" && !g.viewer_is_verified) {
          entryChallengeHtml = `<div class="ga-entry-box" style="border-color:rgba(99,102,241,0.35);">
            <div class="ga-entry-box-title"><i class="fa-solid fa-circle-check" style="color:#6366f1;"></i> Verified Neighbors Only</div>
            <p style="margin:0;font-size:12.5px;color:var(--text-2);line-height:1.5;">This giveaway requires a verified Vicinity account to keep entries fair and spam-free.</p>
            <a href="/verification" class="btn-primary" style="width:fit-content;padding:8px 16px;border-radius:999px;font-size:12.5px;text-decoration:none;display:inline-flex;align-items:center;gap:6px;">
              <i class="fa-solid fa-shield-halved"></i> Get Verified
            </a>
          </div>`;
        } else if (mode === "question") {
          entryChallengeHtml = `<div class="ga-entry-box">
            <div class="ga-entry-box-title"><i class="fa-solid fa-comment-dots" style="color:#0ea5e9;"></i> Answer to Enter</div>
            <div style="font-size:13px;font-weight:700;color:var(--text-1);">${esc(g.entry_question || 'Tell the host why you would like this prize!')}</div>
            <input type="text" class="ga-entry-answer-input" id="gaDetailAnswerInput" maxlength="500" placeholder="Type your short answer..." />
            <button type="button" class="btn-primary js-submit-ga-answer" data-id="${g.id}" style="width:fit-content;padding:9px 18px;border-radius:999px;font-size:13px;">
              <i class="fa-solid fa-paper-plane"></i> Submit Answer &amp; Join
            </button>
          </div>`;
        } else if (mode === "share") {
          const isUnlocked = unlockedShares.has(Number(g.id));
          const shareUrl = `${window.location.origin}/store?tab=giveaways&ga=${g.id}`;
          entryChallengeHtml = `<div class="ga-entry-box">
            <div class="ga-entry-box-title"><i class="fa-solid fa-share-nodes" style="color:#ec4899;"></i> Share to Unlock Entry</div>
            <p style="margin:0;font-size:12.5px;color:var(--text-2);line-height:1.45;">Help spread the word with your neighbors, then click Join!</p>
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
              <button type="button"
                      class="btn-secondary js-ga-share-unlock js-external-share"
                      data-ga-id="${g.id}"
                      data-share-url="${esc(shareUrl)}"
                      data-share-title="${esc(g.title + ' – Win ' + g.prize_name)}"
                      data-share-type="giveaway"
                      data-share-id="${g.id}"
                      style="padding:8px 15px;border-radius:999px;font-size:12.5px;">
                <i class="fa-solid fa-share-nodes"></i> ${isUnlocked ? 'Shared!' : '1. Share Giveaway'}
              </button>
              <button type="button"
                      class="btn-primary js-join-ga"
                      data-id="${g.id}"
                      data-shared="${isUnlocked ? '1' : '0'}"
                      ${isUnlocked ? '' : 'disabled'}
                      style="padding:8px 16px;border-radius:999px;font-size:12.5px;${isUnlocked ? '' : 'opacity:0.55;cursor:not-allowed;'}">
                <i class="fa-solid fa-gift"></i> 2. Join Giveaway
              </button>
            </div>
          </div>`;
        } else if (mode === "invite") {
          entryChallengeHtml = `<div class="ga-entry-box">
            <div class="ga-entry-box-title"><i class="fa-solid fa-user-plus" style="color:#f59e0b;"></i> Join &amp; Invite Friends for Bonus Badges</div>
            <p style="margin:0;font-size:12.5px;color:var(--text-2);line-height:1.45;">Join now to get your personal referral link. Every friend who enters through your link earns you a <strong>+1 referred</strong> badge!</p>
            <button type="button" class="btn-primary js-join-ga" data-id="${g.id}" style="width:fit-content;padding:9px 18px;border-radius:999px;font-size:13px;">
              <i class="fa-solid fa-gift"></i> Join &amp; Get Referral Link
            </button>
          </div>`;
        } else {
          entryChallengeHtml = `<div><button type="button" class="btn-primary js-join-ga" data-id="${g.id}" style="padding:9px 18px;border-radius:999px;font-size:13px;">
            <i class="fa-solid fa-gift"></i> Join This Giveaway
          </button></div>`;
        }
      }

      const celebrationHtml = (g.status === "ended" && Array.isArray(g.winners) && g.winners.length > 0)
        ? `<div class="ga-winner-celebration">
            <div class="ga-winner-celebration-trophy"><i class="fa-solid fa-trophy"></i></div>
            <div style="min-width:0;">
              <div style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:0.05em;color:#b45309;">Winner Crowned!</div>
              <div style="font-size:14.5px;font-weight:800;color:var(--text-1);">Congrats to ${g.winners.map(w => esc(w.handle || w.name)).join(", ")}</div>
              <div style="font-size:12px;color:var(--text-2);">Pickup at <strong>${esc(g.location)}</strong></div>
            </div>
          </div>`
        : '';

      gaDetailBody.innerHTML = `
        <div style="display:flex;flex-direction:column;gap:14px;">
          ${banner}
          ${celebrationHtml}
          <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;">
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
              <span class="ga-banner-pill ${esc(g.status)}">${g.status === 'active' ? 'Active Giveaway' : 'Ended'}</span>
              ${modePillHtml(g.entry_mode)}
            </div>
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
          ${entryChallengeHtml}
          <div style="padding-top:12px;border-top:1px solid var(--border-light);">
            <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap;">
              <h4 style="margin:0;font-size:14.5px;color:var(--text-1);"><i class="fa-solid fa-users" style="color:var(--accent);margin-right:6px;"></i>Participants (${participants.length})</h4>
              ${g.is_host && g.status === "active" && participants.length > 0 ? `<div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                <span style="font-size:11.5px;color:var(--text-3);">Winners: <strong>${(g.winners || []).length}/${g.max_winners || 1}</strong></span>
                ${(g.winners || []).length >= 1 ? `<button type="button" class="btn-secondary js-end-ga-now" data-ga-id="${g.id}" style="padding:4px 10px;border-radius:999px;font-size:11.5px;">End Giveaway Now</button>` : ''}
              </div>` : ''}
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

      renderSpotlightAndTicker();

      const filteredActive = getFilteredActiveGiveaways();
      activeEl.innerHTML = filteredActive.length
        ? filteredActive.map(g => renderGiveawayCard(g, false)).join("")
        : (activeGiveaways.length > 0
            ? `<div class="store-empty-box" style="padding:2.2rem;grid-column:1/-1;"><i class="fa-solid fa-magnifying-glass" style="font-size:1.8rem;color:var(--accent);opacity:0.65;margin-bottom:8px;display:block;"></i><strong style="color:var(--text-1);display:block;margin-bottom:4px;">No giveaways match your filter</strong><p style="margin:0;font-size:13px;">Try switching to <strong>All</strong> or clearing your search.</p></div>`
            : `<div class="store-empty-box" style="padding:2.5rem;grid-column:1/-1;"><i class="fa-solid fa-gift" style="font-size:2.1rem;color:var(--accent);opacity:0.65;margin-bottom:8px;display:block;"></i><strong style="color:var(--text-1);display:block;margin-bottom:4px;">No active giveaways right now</strong><p style="margin:0;font-size:13px;">Host a giveaway for your neighborhood or check <strong>Past Giveaways</strong> for recent winners.</p></div>`);

      pastEl.innerHTML = pastGiveaways.length
        ? pastGiveaways.map(g => renderGiveawayCard(g, true)).join("")
        : `<div class="store-empty-box" style="padding:2.2rem;grid-column:1/-1;"><i class="fa-solid fa-trophy" style="font-size:1.8rem;color:#f59e0b;opacity:0.65;margin-bottom:8px;display:block;"></i><p style="margin:0;">No past giveaways yet.</p></div>`;

      if (openDetailGaId !== null && gaDetailModal.classList.contains("open")) {
        const current = findGiveawayById(openDetailGaId);
        if (current) renderGiveawayDetailModal(current);
      }
    }

    // Filter chips, search, sort listeners
    document.querySelectorAll(".ga-chip[data-ga-filter]").forEach(chip => {
      chip.addEventListener("click", () => {
        document.querySelectorAll(".ga-chip[data-ga-filter]").forEach(c => c.classList.remove("active"));
        chip.classList.add("active");
        gaFilter = chip.dataset.gaFilter || "all";
        renderGiveaways();
      });
    });
    gaSearchInput?.addEventListener("input", () => {
      gaQuery = gaSearchInput.value || "";
      renderGiveaways();
    });
    gaSortSelect?.addEventListener("change", () => {
      gaSort = gaSortSelect.value || "newest";
      renderGiveaways();
    });
    setInterval(updateLiveCountdowns, 1000);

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
        syncHostEntryModeUI();
        gaModal.classList.remove("open");
        renderGiveaways();
        toast(data.message || "Giveaway live!");
      } finally {
        btn.disabled = false;
      }
    });

    document.addEventListener("click", async (e) => {
      // 1a. End multi-winner giveaway early
      const endBtn = e.target.closest(".js-end-ga-now");
      if (endBtn) {
        e.stopPropagation();
        if (!confirm("End this giveaway now and move it to Past Giveaways?")) return;
        endBtn.disabled = true;
        const res = await fetch(`/api/store/giveaways/${endBtn.dataset.gaId}/end`, {
          method: "POST", credentials: "same-origin",
          headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrf },
          body: JSON.stringify({ _csrf_token: csrf })
        });
        const data = await res.json();
        if (res.ok && data.ok) {
          activeGiveaways = data.active || [];
          pastGiveaways = data.past || [];
          renderGiveaways();
          toast(data.message || "Giveaway ended.");
        } else {
          toast(data.error || "Could not end giveaway.", true);
          endBtn.disabled = false;
        }
        return;
      }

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
          launchConfetti();
          toast(data.message || "Winner selected & notified!");
          // Update notification badges if polling helper exists
          if (window.VicinityNotifications) window.VicinityNotifications.refresh();
        } else {
          toast(data.error || "Could not select winner.", true);
          pickBtn.disabled = false;
        }
        return;
      }

      // 1b. Submit Question Answer & Join
      const ansBtn = e.target.closest(".js-submit-ga-answer");
      if (ansBtn) {
        e.stopPropagation();
        const gaId = Number(ansBtn.dataset.id);
        const inp = document.getElementById("gaDetailAnswerInput");
        const answer = inp ? inp.value.trim() : "";
        if (!answer) {
          toast("Please type a short answer before joining.", true);
          inp?.focus();
          return;
        }
        ansBtn.disabled = true;
        const res = await fetch(`/api/store/giveaways/${gaId}/join`, {
          method: "POST", credentials: "same-origin",
          headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrf },
          body: JSON.stringify({ _csrf_token: csrf, entry_answer: answer, ref: capturedRefs[gaId] || 0 })
        });
        const data = await res.json();
        if (res.ok && data.ok) {
          activeGiveaways = data.active || [];
          pastGiveaways = data.past || [];
          renderGiveaways();
          toast(data.message || "Answer submitted & joined!");
        } else {
          toast(data.error || "Could not submit entry.", true);
          ansBtn.disabled = false;
        }
        return;
      }

      // 1c. Copy Referral Link
      const copyRefBtn = e.target.closest(".js-copy-ref");
      if (copyRefBtn) {
        e.stopPropagation();
        const url = copyRefBtn.dataset.url || "";
        try {
          await navigator.clipboard.writeText(url);
        } catch (err) {
          const inp = document.getElementById("gaRefLinkInput");
          inp?.select();
          try { document.execCommand("copy"); } catch (e2) {}
        }
        copyRefBtn.innerHTML = '<i class="fa-solid fa-check"></i> Copied!';
        toast("Personal invite link copied!");
        setTimeout(() => { copyRefBtn.innerHTML = '<i class="fa-regular fa-copy"></i> Copy Link'; }, 2000);
        return;
      }

      // 1d. Mark Share-to-Enter giveaway as unlocked
      const shareUnlockBtn = e.target.closest(".js-ga-share-unlock");
      if (shareUnlockBtn) {
        const gaId = Number(shareUnlockBtn.dataset.gaId);
        if (gaId) {
          unlockedShares.add(gaId);
          setTimeout(() => {
            const g = findGiveawayById(gaId);
            if (g && openDetailGaId === gaId) renderGiveawayDetailModal(g);
          }, 350);
        }
        // Let event continue to global .js-external-share modal handler!
        return;
      }

      // 2. Join / Leave giveaway
      const joinBtn = e.target.closest(".js-join-ga");
      if (joinBtn) {
        e.stopPropagation();
        const gaId = Number(joinBtn.dataset.id);
        const gObj = findGiveawayById(gaId);
        // If joining (not leaving) a giveaway that requires a tiny challenge, open its detail overlay
        if (gObj && !gObj.has_joined) {
          const mode = gObj.entry_mode || "open";
          const isFromDetail = Boolean(joinBtn.closest("#gaDetailBody"));
          if (mode === "question" || (mode === "share" && !unlockedShares.has(gaId)) || (mode === "verified" && !gObj.viewer_is_verified)) {
            if (!isFromDetail) {
              openGiveawayDetail(gaId);
              return;
            }
          }
        }
        joinBtn.disabled = true;
        const res = await fetch(`/api/store/giveaways/${gaId}/join`, {
          method: "POST", credentials: "same-origin",
          headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrf },
          body: JSON.stringify({
            _csrf_token: csrf,
            shared: unlockedShares.has(gaId) || joinBtn.dataset.shared === "1",
            ref: capturedRefs[gaId] || 0
          })
        });
        const data = await res.json();
        if (res.ok && data.ok) {
          activeGiveaways = data.active || [];
          pastGiveaways = data.past || [];
          renderGiveaways();
          toast(data.message || "Updated!");
        } else {
          if (data.needs_answer || data.needs_share || data.needs_verification) {
            openGiveawayDetail(gaId);
          }
          toast(data.error || "Could not update entry.", true);
          joinBtn.disabled = false;
        }
        return;
      }

      // 3. Recent Winner pill opens Past Giveaways modal
      if (e.target.closest(".js-open-past-ga")) {
        renderGiveaways();
        pastGaModal.classList.add("open");
        return;
      }

      // 4. Open giveaway details overlay when clicking any giveaway card
      const card = e.target.closest(".js-open-ga-detail");
      if (card) {
        openGiveawayDetail(Number(card.dataset.id));
      }
    });

    renderGiveaways();

    // Handle deep links: ?tab=giveaways&past=1 or ?tab=giveaways&ga=ID&ref=USER_ID
    const qs = new URLSearchParams(window.location.search);
    const deepGaId = Number(qs.get("ga") || 0);
    const deepRef  = Number(qs.get("ref") || 0);
    if (deepGaId > 0 && deepRef > 0) {
      capturedRefs[deepGaId] = deepRef;
    }
    if (qs.get("past") === "1") {
      pastGaModal.classList.add("open");
    } else if (deepGaId > 0) {
      openGiveawayDetail(deepGaId);
    }
  });
</script>
<?php $this->endSection(); ?>
