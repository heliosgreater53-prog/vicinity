<?php $this->extend('layouts.main'); ?>

<?php $this->section('container_class'); ?>business-container<?php $this->endSection(); ?>

<?php
  $businesses       = $businesses ?? [];
  $savedBusinessIds = $savedBusinessIds ?? [];
  $totalBiz         = count($businesses);
  $verifiedCount    = 0;
  $categoriesSet    = [];
  foreach ($businesses as $bItem) {
      if (method_exists($bItem, 'isVerified') && $bItem->isVerified()) {
          $verifiedCount++;
      }
      if (!empty($bItem->category)) {
          $categoriesSet[(string) $bItem->category] = true;
      }
  }
  $me             = auth()->user();
  $communityLabel = ($me && $me->communityLabel() !== 'No community set') ? $me->communityLabel() : 'Your Neighborhood';
?>

<?php $this->section('styles'); ?>
<style>
  .business-content {
    max-width: 1220px;
    margin: 0 auto;
    padding: 20px 20px 56px;
  }

  /* ── Clean Vicinity Business Hero ── */
  .biz-hero {
    position: relative;
    overflow: hidden;
    border-radius: var(--r-2xl, 20px);
    background: linear-gradient(135deg, hsl(140, 56%, 22%) 0%, hsl(140, 62%, 33%) 55%, hsl(152, 54%, 38%) 100%);
    color: #fff;
    padding: 26px 28px;
    margin-bottom: 22px;
    display: grid;
    grid-template-columns: 1.45fr 0.75fr;
    gap: 22px;
    align-items: center;
    box-shadow: 0 14px 36px hsla(140, 60%, 16%, 0.22);
  }
  .biz-hero::before {
    content: "";
    position: absolute;
    width: 280px;
    height: 280px;
    right: -60px;
    top: -100px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.16), transparent 70%);
    pointer-events: none;
  }
  .biz-hero-left,
  .biz-hero-right { position: relative; z-index: 1; }
  .biz-hero-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 12px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.16);
    border: 1px solid rgba(255, 255, 255, 0.22);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    margin-bottom: 10px;
  }
  .biz-hero h1 {
    margin: 0 0 8px;
    font-size: 1.75rem;
    font-weight: 800;
    line-height: 1.18;
    color: #fff;
  }
  .biz-hero p {
    margin: 0 0 16px;
    font-size: 14px;
    line-height: 1.55;
    color: rgba(255, 255, 255, 0.88);
    max-width: 560px;
  }
  .biz-hero-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
  }
  .biz-hero-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 9px 18px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    transition: transform var(--t-fast), box-shadow var(--t-fast), background var(--t-fast);
  }
  .biz-hero-btn.primary {
    background: #fff;
    color: hsl(140, 62%, 22%);
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.16);
  }
  .biz-hero-btn.primary:hover { transform: translateY(-1px); box-shadow: 0 10px 22px rgba(0, 0, 0, 0.22); }
  .biz-hero-btn.secondary {
    background: rgba(255, 255, 255, 0.12);
    color: #fff;
    border: 1.5px solid rgba(255, 255, 255, 0.34);
  }
  .biz-hero-btn.secondary:hover { background: rgba(255, 255, 255, 0.22); }
  .biz-hero-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 9px;
  }
  .biz-stat-box {
    background: rgba(255, 255, 255, 0.14);
    border: 1px solid rgba(255, 255, 255, 0.18);
    border-radius: 14px;
    padding: 12px 10px;
    text-align: center;
    backdrop-filter: blur(6px);
  }
  .biz-stat-num { font-size: 1.3rem; font-weight: 800; line-height: 1.1; }
  .biz-stat-lbl { font-size: 10.5px; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.86; font-weight: 700; margin-top: 3px; }
  @media (max-width: 820px) {
    .biz-hero { grid-template-columns: 1fr; padding: 20px; }
  }

  /* ── Directory Toolbar ── */
  .biz-toolbar-card {
    background: var(--surface);
    border: 1px solid var(--border-light);
    border-radius: var(--r-xl);
    padding: 14px 16px;
    margin-bottom: 20px;
    box-shadow: var(--shadow-xs);
    display: flex;
    flex-direction: column;
    gap: 12px;
  }
  .biz-toolbar-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
  }
  .biz-search-wrap {
    position: relative;
    flex: 1 1 260px;
    max-width: 380px;
  }
  .biz-search-wrap > i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-3);
    font-size: 13px;
    pointer-events: none;
  }
  .biz-search-input {
    width: 100%;
    padding: 9px 34px 9px 38px;
    border: 1.5px solid var(--border);
    border-radius: 999px;
    background: var(--surface-2);
    color: var(--text-1);
    font-size: 13.5px;
    font-family: inherit;
    outline: none;
    transition: border-color var(--t-fast), background var(--t-fast);
  }
  .biz-search-input:focus { border-color: var(--accent); background: var(--surface); }
  .biz-search-clear {
    position: absolute;
    right: 8px;
    top: 50%;
    transform: translateY(-50%);
    width: 24px;
    height: 24px;
    border-radius: 50%;
    border: none;
    background: transparent;
    color: var(--text-3);
    cursor: pointer;
    display: none;
    align-items: center;
    justify-content: center;
  }
  .biz-search-clear:hover { background: var(--surface-3); color: var(--text-1); }
  .biz-controls-right {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
  }
  .biz-verified-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 13px;
    border-radius: 999px;
    border: 1px solid var(--border);
    background: var(--surface-2);
    color: var(--text-2);
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
    transition: all var(--t-fast);
  }
  .biz-verified-chip.active {
    background: rgba(14, 165, 233, 0.12);
    border-color: #0ea5e9;
    color: #0284c7;
  }
  [data-theme="dark"] .biz-verified-chip.active { color: #38bdf8; }
  .biz-sort-select {
    padding: 7px 13px;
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
  .biz-sort-select:focus { border-color: var(--accent); }
  .biz-count-lbl {
    font-size: 12.5px;
    font-weight: 600;
    color: var(--text-3);
  }
  .biz-pills-row {
    display: flex;
    align-items: center;
    gap: 7px;
    flex-wrap: wrap;
  }
  .biz-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 13px;
    border-radius: 999px;
    border: 1px solid var(--border);
    background: var(--surface-2);
    color: var(--text-2);
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
    transition: all var(--t-fast);
  }
  .biz-pill:hover:not(.active) { border-color: var(--accent); color: var(--text-1); }
  .biz-pill.active {
    background: var(--accent-light);
    border-color: var(--accent);
    color: var(--accent-dark);
    font-weight: 700;
  }
  [data-theme="dark"] .biz-pill.active { color: #4ade80; }

  /* ── Clean Business Cards Grid ── */
  .biz-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(285px, 1fr));
    gap: 18px;
  }
  .biz-card {
    background: var(--surface);
    border: 1px solid var(--border-light);
    border-radius: var(--r-xl, 16px);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    box-shadow: var(--shadow-sm);
    transition: transform var(--t-fast), border-color var(--t-fast), box-shadow var(--t-fast);
  }
  .biz-card:hover {
    transform: translateY(-3px);
    border-color: var(--accent);
    box-shadow: var(--shadow-lg);
  }
  .biz-card-thumb {
    position: relative;
    aspect-ratio: 16 / 10;
    background: var(--surface-2);
    overflow: hidden;
  }
  .biz-card-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.3s ease;
  }
  .biz-card:hover .biz-card-thumb img { transform: scale(1.04); }
  .biz-thumb-scrim {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(15, 23, 42, 0.25) 0%, transparent 45%, rgba(15, 23, 42, 0.45) 100%);
    pointer-events: none;
  }
  .biz-thumb-top {
    position: absolute;
    top: 10px;
    left: 10px;
    right: 10px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    z-index: 2;
  }
  .biz-status-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 10.5px;
    font-weight: 700;
    color: #fff;
    background: rgba(15, 23, 42, 0.72);
    backdrop-filter: blur(6px);
  }
  .biz-status-pill .dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #4ade80;
  }
  .biz-status-pill.is-closed .dot { background: #f87171; }
  .biz-save-overlay {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    border: none;
    background: rgba(15, 23, 42, 0.62);
    color: #fff;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(6px);
    transition: background var(--t-fast), transform var(--t-fast);
  }
  .biz-save-overlay:hover { background: var(--accent); transform: scale(1.06); }
  .biz-save-overlay.is-saved { background: var(--accent); color: #fff; }
  .biz-card-body {
    padding: 15px 16px 12px;
    display: flex;
    flex-direction: column;
    gap: 7px;
    flex: 1;
  }
  .biz-cat-chip {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    width: fit-content;
    padding: 3px 9px;
    border-radius: 999px;
    background: var(--accent-light);
    color: var(--accent-dark);
    font-size: 11px;
    font-weight: 700;
  }
  [data-theme="dark"] .biz-cat-chip { color: #4ade80; }
  .biz-card-title {
    margin: 0;
    font-size: 15.5px;
    font-weight: 800;
    color: var(--text-1);
    line-height: 1.3;
    display: flex;
    align-items: center;
    gap: 6px;
  }
  .biz-card-title a {
    color: inherit;
    text-decoration: none;
  }
  .biz-card-title a:hover { color: var(--accent); }
  .biz-meta-line {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    font-size: 12px;
    color: var(--text-2);
  }
  .biz-rating-inline {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-weight: 700;
    color: var(--text-1);
  }
  .biz-rating-inline i { color: #f59e0b; font-size: 12px; }
  .biz-loc-line {
    margin: 0;
    font-size: 12.5px;
    color: var(--text-3);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .biz-loc-line i { color: var(--accent); margin-right: 4px; }
  .biz-desc-line {
    margin: 2px 0 0;
    font-size: 12.5px;
    line-height: 1.5;
    color: var(--text-2);
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }
  .biz-card-footer {
    padding: 11px 16px;
    border-top: 1px solid var(--border-light);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    background: var(--surface);
  }
  .biz-price-tag {
    font-size: 12px;
    font-weight: 700;
    color: var(--text-3);
  }
  .biz-view-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 13px;
    border-radius: 999px;
    background: var(--surface-2);
    border: 1px solid var(--border);
    color: var(--text-1);
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    transition: all var(--t-fast);
  }
  .biz-card:hover .biz-view-link,
  .biz-view-link:hover {
    background: var(--accent);
    border-color: var(--accent);
    color: #fff;
  }
  .biz-empty-box {
    grid-column: 1 / -1;
    background: var(--surface);
    border: 1.5px dashed var(--border);
    border-radius: var(--r-xl);
    padding: 3rem 1.5rem;
    text-align: center;
    color: var(--text-3);
  }
</style>
<?php $this->endSection(); ?>

<div class="business-content">
  <!-- Clean Hero Section -->
  <section class="biz-hero">
    <div class="biz-hero-left">
      <span class="biz-hero-tag">
        <i class="fa-solid fa-store"></i> Neighborhood Business Directory
      </span>
      <h1>Discover Local Businesses in <?= e($communityLabel) ?></h1>
      <p>
        Explore trusted cafes, skilled artisans, retail shops, and essential neighborhood services reviewed by your neighbors.
      </p>
      <div class="biz-hero-actions">
        <a href="#directory" class="biz-hero-btn primary">
          <i class="fa-solid fa-compass"></i> Browse Directory
        </a>
        <a href="/businesses/create" class="biz-hero-btn secondary">
          <i class="fa-solid fa-plus"></i> List Your Business
        </a>
      </div>
    </div>
    <div class="biz-hero-right">
      <div class="biz-hero-stats">
        <div class="biz-stat-box">
          <div class="biz-stat-num"><?= $totalBiz ?></div>
          <div class="biz-stat-lbl">Businesses</div>
        </div>
        <div class="biz-stat-box">
          <div class="biz-stat-num"><?= $verifiedCount ?></div>
          <div class="biz-stat-lbl">Verified</div>
        </div>
        <div class="biz-stat-box">
          <div class="biz-stat-num"><?= count($categoriesSet) ?></div>
          <div class="biz-stat-lbl">Categories</div>
        </div>
      </div>
    </div>
  </section>

  <?php if (!empty($dbError)): ?>
    <div style="background:hsl(0,72%,95%);border:1px solid hsl(0,72%,75%);border-radius:12px;padding:1rem 1.25rem;margin-bottom:1.5rem;">
      <p style="color:hsl(0,72%,40%);font-weight:600;margin:0;"><i class="fa-solid fa-triangle-exclamation"></i> Database error: <?= e($dbError) ?></p>
    </div>
  <?php endif; ?>

  <!-- Search + Filter Toolbar -->
  <section id="directory">
    <div class="biz-toolbar-card">
      <div class="biz-toolbar-top">
        <div class="biz-search-wrap">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="text"
                 id="bizSearchInput"
                 class="biz-search-input"
                 value="<?= e((string) ($search ?? '')) ?>"
                 placeholder="Search by business name, category or street..."
                 autocomplete="off" />
          <button type="button" class="biz-search-clear" id="bizSearchClear" aria-label="Clear search">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
        <div class="biz-controls-right">
          <span class="biz-count-lbl" id="bizResultCount"><?= $totalBiz ?> Business<?= $totalBiz === 1 ? '' : 'es' ?></span>
          <button type="button" class="biz-verified-chip" id="bizVerifiedOnlyBtn" aria-pressed="false">
            <i class="fa-solid fa-circle-check" style="color:#0ea5e9;"></i> Verified Only
          </button>
          <select id="bizSortSelect" class="biz-sort-select" aria-label="Sort businesses">
            <option value="newest">Newest</option>
            <option value="rating">Top Rated</option>
            <option value="reviews">Most Reviewed</option>
          </select>
        </div>
      </div>
      <div class="biz-pills-row" id="bizCategoryPills" role="group" aria-label="Filter by category">
        <button type="button" class="biz-pill active" data-cat="all">All</button>
        <button type="button" class="biz-pill" data-cat="Cafes & Dining"><i class="fa-solid fa-utensils"></i> Cafes &amp; Dining</button>
        <button type="button" class="biz-pill" data-cat="Tech & Repairs"><i class="fa-solid fa-laptop-code"></i> Tech &amp; Repairs</button>
        <button type="button" class="biz-pill" data-cat="Groceries & Retail"><i class="fa-solid fa-basket-shopping"></i> Groceries &amp; Retail</button>
        <button type="button" class="biz-pill" data-cat="Beauty & Wellness"><i class="fa-solid fa-spa"></i> Beauty &amp; Wellness</button>
        <button type="button" class="biz-pill" data-cat="Fashion & Tailoring"><i class="fa-solid fa-scissors"></i> Fashion &amp; Tailoring</button>
        <button type="button" class="biz-pill" data-cat="Sports & Fitness"><i class="fa-solid fa-dumbbell"></i> Sports &amp; Fitness</button>
      </div>
    </div>

    <!-- Business Cards Grid -->
    <div class="biz-grid" id="bizGrid">
      <?php if (!empty($businesses)): ?>
        <?php
          $catIcons = [
            'Cafes & Dining'     => 'fa-utensils',
            'Tech & Repairs'     => 'fa-laptop-code',
            'Groceries & Retail' => 'fa-basket-shopping',
            'Beauty & Wellness'  => 'fa-spa',
            'Fashion & Tailoring'=> 'fa-scissors',
            'Sports & Fitness'   => 'fa-dumbbell',
            'Electronics & Tech' => 'fa-laptop-code',
            'Food Delivery'      => 'fa-bag-shopping',
            'Health & Pharmacy'  => 'fa-kit-medical',
            'Markets & Grocery'  => 'fa-basket-shopping',
            'Auto Services'      => 'fa-car',
            'Home & Garden'      => 'fa-house',
            'Repairs & Services' => 'fa-screwdriver-wrench',
            'Clothing & Fashion' => 'fa-shirt',
          ];
        ?>
        <?php foreach ($businesses as $idx => $b): ?>
          <?php
            $bid        = (int) $b->id;
            $catIcon    = $catIcons[$b->category] ?? 'fa-shop';
            $isBizSaved = isset($savedBusinessIds[$bid]);
            $isVerified = method_exists($b, 'isVerified') && $b->isVerified();
            $statusStr  = (string) ($b->status ?? 'Open Now');
            $isClosed   = stripos($statusStr, 'closed') !== false;
            $coverUrl   = $b->cover_image ?: $b->image ?: '/img/placeholder-cover.svg';
            $ratingVal  = (float) ($b->rating ?? 5.0);
            $revCnt     = (int) ($b->reviews_count ?? 0);
          ?>
          <article class="biz-card"
                   data-id="<?= $bid ?>"
                   data-order="<?= (int) $idx ?>"
                   data-category="<?= e(strtolower((string) $b->category)) ?>"
                   data-verified="<?= $isVerified ? '1' : '0' ?>"
                   data-rating="<?= number_format($ratingVal, 2, '.', '') ?>"
                   data-reviews="<?= $revCnt ?>"
                   data-search="<?= e(strtolower($b->name . ' ' . $b->category . ' ' . $b->address . ' ' . ($b->description ?? ''))) ?>">
            <a href="/businesses/<?= $bid ?>" class="biz-card-thumb" style="display:block;text-decoration:none;">
              <img src="<?= e($coverUrl) ?>" alt="<?= e($b->name) ?>" loading="lazy" />
              <div class="biz-thumb-scrim"></div>
              <div class="biz-thumb-top">
                <span class="biz-status-pill<?= $isClosed ? ' is-closed' : '' ?>">
                  <span class="dot"></span> <?= e($statusStr) ?>
                </span>
                <button type="button"
                        class="biz-save-overlay js-bookmark-btn<?= $isBizSaved ? ' saved is-saved' : '' ?>"
                        data-item-type="business"
                        data-item-id="<?= $bid ?>"
                        aria-pressed="<?= $isBizSaved ? 'true' : 'false' ?>"
                        title="<?= $isBizSaved ? 'Saved' : 'Save Business' ?>"
                        aria-label="<?= $isBizSaved ? 'Remove bookmark' : 'Save Business' ?>"
                        onclick="event.preventDefault();event.stopPropagation();">
                  <i class="<?= $isBizSaved ? 'fa-solid' : 'fa-regular' ?> fa-bookmark"></i>
                </button>
              </div>
            </a>
            <div class="biz-card-body">
              <span class="biz-cat-chip"><i class="fa-solid <?= $catIcon ?>"></i> <?= e($b->category) ?></span>
              <h3 class="biz-card-title">
                <a href="/businesses/<?= $bid ?>"><?= e($b->name) ?></a>
                <?php if ($isVerified): ?>
                  <i class="fa-solid fa-circle-check" style="color:#0ea5e9;font-size:13px;flex-shrink:0;" title="Verified Local Business"></i>
                <?php endif; ?>
              </h3>
              <div class="biz-meta-line">
                <span class="biz-rating-inline">
                  <i class="fa-solid fa-star"></i>
                  <?= number_format($ratingVal, 1) ?>
                  <span style="font-weight:500;color:var(--text-3);">(<?= $revCnt ?>)</span>
                </span>
                <?php if (!empty($b->opening_hours)): ?>
                  <span style="color:var(--text-3);font-size:11.5px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                    &bull; <?= e($b->opening_hours) ?>
                  </span>
                <?php endif; ?>
              </div>
              <p class="biz-loc-line">
                <i class="fa-solid fa-location-dot"></i><?= e($b->address) ?>
              </p>
              <p class="biz-desc-line">
                <?= e($b->description ?? 'Connect with verified local businesses and services right here in your neighborhood.') ?>
              </p>
            </div>
            <div class="biz-card-footer">
              <span class="biz-price-tag"><?= e($b->price_range ?? '₦₦ • Moderate') ?></span>
              <a href="/businesses/<?= $bid ?>" class="biz-view-link">
                View <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      <?php endif; ?>

      <div class="biz-empty-box" id="bizEmptyBox" <?= !empty($businesses) ? 'style="display:none;"' : '' ?>>
        <i class="fa-solid fa-store" style="font-size:2.4rem;color:var(--accent);opacity:0.65;margin-bottom:10px;display:block;"></i>
        <h3 style="margin:0 0 6px;color:var(--text-1);"><?= !empty($businesses) ? 'No matching businesses' : 'No businesses listed yet' ?></h3>
        <p style="margin:0 0 16px;font-size:13.5px;"><?= !empty($businesses) ? 'Try adjusting your category filter, verified toggle, or search text.' : 'Be the first neighbor to register your local business!' ?></p>
        <?php if (!empty($businesses)): ?>
          <button type="button" id="bizResetFiltersBtn" class="biz-hero-btn primary" style="border:none;cursor:pointer;background:var(--accent);color:#fff;">
            <i class="fa-solid fa-rotate-left"></i> Reset Filters
          </button>
        <?php else: ?>
          <a href="/businesses/create" class="biz-hero-btn primary" style="background:var(--accent);color:#fff;">
            <i class="fa-solid fa-plus"></i> List Your Business
          </a>
        <?php endif; ?>
      </div>
    </div>
  </section>
</div>

<?php $this->section('scripts'); ?>
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const grid = document.getElementById("bizGrid");
    const cards = Array.from(document.querySelectorAll("#bizGrid .biz-card"));
    const pills = document.querySelectorAll("#bizCategoryPills .biz-pill");
    const searchInput = document.getElementById("bizSearchInput");
    const clearBtn = document.getElementById("bizSearchClear");
    const verifiedBtn = document.getElementById("bizVerifiedOnlyBtn");
    const sortSelect = document.getElementById("bizSortSelect");
    const countLbl = document.getElementById("bizResultCount");
    const emptyBox = document.getElementById("bizEmptyBox");
    const resetBtn = document.getElementById("bizResetFiltersBtn");

    let activeCat = "all";
    let verifiedOnly = false;
    let sortMode = "newest";
    let query = (searchInput?.value || "").trim().toLowerCase();

    function syncClearBtn() {
      if (clearBtn) clearBtn.style.display = query.length > 0 ? "flex" : "none";
    }
    syncClearBtn();

    function applyDirectory() {
      const sorted = [...cards].sort((a, b) => {
        if (sortMode === "rating") {
          return parseFloat(b.dataset.rating || "0") - parseFloat(a.dataset.rating || "0")
            || parseInt(b.dataset.reviews || "0", 10) - parseInt(a.dataset.reviews || "0", 10);
        }
        if (sortMode === "reviews") {
          return parseInt(b.dataset.reviews || "0", 10) - parseInt(a.dataset.reviews || "0", 10)
            || parseFloat(b.dataset.rating || "0") - parseFloat(a.dataset.rating || "0");
        }
        return parseInt(a.dataset.order || "0", 10) - parseInt(b.dataset.order || "0", 10);
      });

      let visible = 0;
      sorted.forEach((card) => {
        const cat = (card.dataset.category || "").toLowerCase();
        const isVer = card.dataset.verified === "1";
        const hay = card.dataset.search || "";

        const okCat = activeCat === "all" || cat === activeCat || cat.includes(activeCat);
        const okVer = !verifiedOnly || isVer;
        const okQuery = !query || hay.includes(query);
        const show = okCat && okVer && okQuery;

        card.style.display = show ? "" : "none";
        if (show) visible++;
        if (grid) grid.appendChild(card);
      });
      if (grid && emptyBox) grid.appendChild(emptyBox);

      if (countLbl) {
        countLbl.textContent = `${visible} Business${visible === 1 ? "" : "es"}`;
      }
      if (emptyBox) {
        emptyBox.style.display = visible === 0 ? "block" : "none";
      }
    }

    pills.forEach((p) => {
      p.addEventListener("click", () => {
        pills.forEach((x) => x.classList.remove("active"));
        p.classList.add("active");
        activeCat = (p.dataset.cat || "all").toLowerCase();
        applyDirectory();
      });
    });

    verifiedBtn?.addEventListener("click", () => {
      verifiedOnly = !verifiedOnly;
      verifiedBtn.classList.toggle("active", verifiedOnly);
      verifiedBtn.setAttribute("aria-pressed", verifiedOnly ? "true" : "false");
      applyDirectory();
    });

    sortSelect?.addEventListener("change", () => {
      sortMode = sortSelect.value || "newest";
      applyDirectory();
    });

    let debounceTimer = null;
    searchInput?.addEventListener("input", () => {
      query = searchInput.value.trim().toLowerCase();
      syncClearBtn();
      clearTimeout(debounceTimer);
      debounceTimer = setTimeout(applyDirectory, 140);
    });

    clearBtn?.addEventListener("click", () => {
      if (searchInput) searchInput.value = "";
      query = "";
      syncClearBtn();
      applyDirectory();
      searchInput?.focus();
    });

    resetBtn?.addEventListener("click", () => {
      activeCat = "all";
      verifiedOnly = false;
      sortMode = "newest";
      query = "";
      if (searchInput) searchInput.value = "";
      if (sortSelect) sortSelect.value = "newest";
      verifiedBtn?.classList.remove("active");
      verifiedBtn?.setAttribute("aria-pressed", "false");
      pills.forEach((x) => x.classList.toggle("active", x.dataset.cat === "all"));
      syncClearBtn();
      applyDirectory();
    });

    if (query) applyDirectory();
  });
</script>
<?php $this->endSection(); ?>
