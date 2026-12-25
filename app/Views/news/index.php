<?php $this->extend('layouts.main'); ?>

<?php $this->section('container_class'); ?>news-page-container<?php $this->endSection(); ?>

<?php $this->section('styles'); ?>
<style>
  .news-page-container {
    max-width: 100%;
    padding: 20px 26px 52px;
  }
  .newsroom-wrap {
    max-width: 1380px;
    margin: 0 auto;
  }

  /* Modern News Blog Masthead */
  .news-masthead {
    background: var(--surface);
    border: 1px solid var(--border-light);
    border-radius: var(--r-2xl);
    padding: 26px 30px 22px;
    margin-bottom: 18px;
    box-shadow: var(--shadow-sm);
    position: relative;
    overflow: hidden;
  }
  .news-masthead::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--accent), var(--accent-dark), #16a34a);
  }
  .news-masthead-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--border-light);
  }
  .news-eyebrow {
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: var(--accent);
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 6px;
  }
  .news-masthead h1 {
    margin: 0;
    font-size: clamp(1.65rem, 2.8vw, 2.25rem);
    font-weight: 900;
    letter-spacing: -0.03em;
    color: var(--text-1);
    line-height: 1.15;
  }
  .news-masthead-sub {
    margin: 5px 0 0;
    font-size: 14px;
    color: var(--text-2);
    max-width: 560px;
  }
  .news-masthead-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
  }
  .news-search-wrap {
    position: relative;
    min-width: 240px;
  }
  .news-search-wrap i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-3);
    font-size: 13px;
  }
  .news-search-input {
    width: 100%;
    padding: 9px 14px 9px 38px;
    border: 1.5px solid var(--border);
    border-radius: var(--r-full);
    background: var(--surface-2);
    color: var(--text-1);
    font-size: 13px;
    font-family: inherit;
    transition: border-color var(--t-fast), background var(--t-fast);
  }
  .news-search-input:focus {
    outline: none;
    border-color: var(--accent);
    background: var(--surface);
    box-shadow: 0 0 0 3px var(--accent-light);
  }

  /* Category Filter Tabs Row */
  .news-cat-nav {
    display: flex;
    align-items: center;
    gap: 6px;
    overflow-x: auto;
    padding-top: 14px;
  }
  .news-cat-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 14px;
    border-radius: var(--r-full);
    border: 1px solid transparent;
    background: transparent;
    color: var(--text-2);
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    font-family: inherit;
    transition: all var(--t-fast);
  }
  .news-cat-btn:hover { background: var(--surface-2); color: var(--accent); }
  .news-cat-btn.active {
    background: var(--accent-light);
    border-color: var(--accent-muted);
    color: var(--accent-dark);
    font-weight: 700;
  }
  [data-theme="dark"] .news-cat-btn.active { color: #4ade80; }

  /* Editorial Section Headings + Carousel Controls */
  .news-section {
    margin-bottom: 34px;
  }
  .news-section-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 16px;
    padding-bottom: 10px;
    border-bottom: 2px solid var(--border-light);
  }
  .news-section-title-group {
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .news-section-title-group h2 {
    margin: 0;
    font-size: 1.28rem;
    font-weight: 800;
    letter-spacing: -0.02em;
    color: var(--text-1);
  }
  .news-live-dot {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    background: var(--danger);
    box-shadow: 0 0 0 4px hsla(4, 70%, 52%, 0.18);
    animation: newsPulse 1.6s infinite;
  }
  @keyframes newsPulse {
    0%, 100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(0.84); opacity: 0.55; }
  }
  .news-count-pill {
    font-size: 11.5px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 999px;
    background: var(--surface-2);
    border: 1px solid var(--border-light);
    color: var(--text-2);
  }
  .news-count-pill.breaking {
    background: var(--danger-light);
    border-color: hsla(4, 70%, 52%, 0.25);
    color: var(--danger);
  }
  .carousel-controls {
    display: flex;
    align-items: center;
    gap: 6px;
  }
  .carousel-arrow {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    border: 1.5px solid var(--border);
    background: var(--surface);
    color: var(--text-1);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 12px;
    transition: all var(--t-fast);
  }
  .carousel-arrow:hover {
    border-color: var(--accent);
    background: var(--accent-light);
    color: var(--accent-dark);
  }
  [data-theme="dark"] .carousel-arrow:hover { color: #4ade80; }

  /* Carousel Tracks */
  .news-carousel {
    display: flex;
    gap: 20px;
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    scroll-behavior: smooth;
    padding-bottom: 10px;
    scrollbar-width: thin;
    scrollbar-color: var(--border) transparent;
  }
  .news-carousel::-webkit-scrollbar { height: 6px; }
  .news-carousel::-webkit-scrollbar-thumb { background: var(--border); border-radius: 999px; }

  /* Breaking News: 2 cards per row in carousel */
  .news-carousel.breaking-track > .breaking-card {
    flex: 0 0 calc((100% - 20px) / 2);
    min-width: calc((100% - 20px) / 2);
    scroll-snap-align: start;
  }
  @media (max-width: 820px) {
    .news-carousel.breaking-track > .breaking-card {
      flex: 0 0 92%;
      min-width: 92%;
    }
  }

  /* Related News: 4 cards per row in carousel */
  .news-carousel.related-track > .related-card {
    flex: 0 0 calc((100% - 54px) / 4);
    min-width: calc((100% - 54px) / 4);
    scroll-snap-align: start;
    gap: 0;
  }
  .news-carousel.related-track { gap: 18px; }
  @media (max-width: 1180px) {
    .news-carousel.related-track > .related-card {
      flex: 0 0 calc((100% - 36px) / 3);
      min-width: calc((100% - 36px) / 3);
    }
  }
  @media (max-width: 840px) {
    .news-carousel.related-track > .related-card {
      flex: 0 0 calc((100% - 18px) / 2);
      min-width: calc((100% - 18px) / 2);
    }
  }
  @media (max-width: 520px) {
    .news-carousel.related-track > .related-card {
      flex: 0 0 88%;
      min-width: 88%;
    }
  }

  /* Breaking News Editorial Card */
  .breaking-card {
    background: var(--surface);
    border: 1px solid var(--border-light);
    border-radius: var(--r-2xl);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    box-shadow: var(--shadow-sm);
    cursor: pointer;
    transition: transform var(--t-fast), box-shadow var(--t-fast), border-color var(--t-fast);
  }
  .breaking-card:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-lg);
    border-color: var(--danger);
  }
  .breaking-media {
    position: relative;
    aspect-ratio: 16 / 9;
    background: linear-gradient(135deg, hsl(140, 48%, 22%), hsl(140, 62%, 34%));
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
  }
  .breaking-media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.35s ease;
  }
  .breaking-card:hover .breaking-media img { transform: scale(1.04); }
  .breaking-media-scrim {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(15, 23, 42, 0.38) 0%, rgba(15, 23, 42, 0.08) 45%, rgba(15, 23, 42, 0.72) 100%);
    pointer-events: none;
  }
  .breaking-top-badges {
    position: absolute;
    top: 14px;
    left: 14px;
    right: 14px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    z-index: 2;
  }
  .breaking-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 11px;
    border-radius: 999px;
    background: var(--danger);
    color: #fff;
    font-size: 10.5px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    box-shadow: 0 4px 12px rgba(220, 38, 38, 0.4);
  }
  .breaking-timer {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 999px;
    background: rgba(15, 23, 42, 0.72);
    backdrop-filter: blur(6px);
    color: #fff;
    font-size: 11px;
    font-weight: 600;
  }
  .breaking-overlay-title {
    position: absolute;
    bottom: 14px;
    left: 16px;
    right: 16px;
    z-index: 2;
    color: #fff;
  }
  .breaking-overlay-cat {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #86efac;
    margin-bottom: 4px;
    display: block;
  }
  .breaking-overlay-title h3 {
    margin: 0;
    font-size: 1.28rem;
    font-weight: 800;
    line-height: 1.26;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.35);
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }
  .breaking-body {
    padding: 16px 18px 14px;
    display: flex;
    flex-direction: column;
    gap: 12px;
    flex: 1;
  }
  .breaking-summary {
    margin: 0;
    font-size: 13.5px;
    line-height: 1.6;
    color: var(--text-2);
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  /* Related News Blog Card (4-up) */
  .related-card {
    background: var(--surface);
    border: 1px solid var(--border-light);
    border-radius: var(--r-xl);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    box-shadow: var(--shadow-xs);
    cursor: pointer;
    transition: transform var(--t-fast), box-shadow var(--t-fast), border-color var(--t-fast);
  }
  .related-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
    border-color: var(--accent);
  }
  .related-media {
    aspect-ratio: 16 / 10;
    background: linear-gradient(135deg, var(--surface-2), var(--accent-light));
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    position: relative;
  }
  .related-media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.3s ease;
  }
  .related-card:hover .related-media img { transform: scale(1.04); }
  .related-body {
    padding: 14px 15px 15px;
    display: flex;
    flex-direction: column;
    gap: 7px;
    flex: 1;
  }
  .related-eyebrow {
    font-size: 10.5px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: var(--accent);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 6px;
  }
  .related-title {
    margin: 0;
    font-size: 14.8px;
    font-weight: 800;
    line-height: 1.32;
    color: var(--text-1);
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }
  .related-summary {
    margin: 0;
    font-size: 12.6px;
    line-height: 1.5;
    color: var(--text-2);
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  /* Shared Card Meta Footer */
  .news-meta-footer {
    margin-top: auto;
    padding-top: 10px;
    border-top: 1px solid var(--border-light);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    font-size: 11.5px;
    color: var(--text-3);
  }
  .news-author {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    min-width: 0;
  }
  .news-avatar {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--accent), var(--accent-dark));
    color: #fff;
    font-size: 9.5px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .news-author-text {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    font-weight: 600;
    color: var(--text-2);
  }
  .news-actions { display: inline-flex; align-items: center; gap: 5px; flex-shrink: 0; }
  .news-act-btn {
    border: 1px solid var(--border);
    background: var(--surface-2);
    color: var(--text-2);
    border-radius: 999px;
    padding: 3px 8px;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    transition: all var(--t-fast);
  }
  .news-act-btn:hover, .news-act-btn.active {
    border-color: var(--accent);
    background: var(--accent-light);
    color: var(--accent-dark);
  }
  [data-theme="dark"] .news-act-btn.active { color: #4ade80; }

  .news-empty-card {
    width: 100%;
    background: var(--surface);
    border: 1.5px dashed var(--border);
    border-radius: var(--r-xl);
    padding: 2.6rem 1.5rem;
    text-align: center;
    color: var(--text-3);
  }

  /* Reader & Composer Modals */
  .news-modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 1250;
    background: rgba(15, 23, 42, 0.56);
    backdrop-filter: blur(4px);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 16px;
  }
  .news-modal-overlay.open { display: flex; }
  .news-modal {
    width: 100%;
    max-width: 720px;
    max-height: 90vh;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r-2xl);
    box-shadow: var(--shadow-xl);
    display: flex;
    flex-direction: column;
    overflow: hidden;
  }
  .news-modal-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px 22px;
    border-bottom: 1px solid var(--border-light);
  }
  .news-modal-head h3 { margin: 0; font-size: 16px; font-weight: 700; color: var(--text-1); }
  .news-modal-close {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    border: 1px solid var(--border);
    background: var(--surface-2);
    color: var(--text-1);
    cursor: pointer;
  }
  .news-modal-body {
    padding: 22px 26px;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 14px;
  }
  .news-field label { display: block; font-size: 12.5px; font-weight: 700; color: var(--text-2); margin-bottom: 5px; }
  .news-field input, .news-field select, .news-field textarea {
    width: 100%;
    padding: 10px 12px;
    border: 1.5px solid var(--border);
    border-radius: var(--r-md);
    background: var(--surface-2);
    color: var(--text-1);
    font-family: inherit;
    font-size: 13.5px;
  }
  .news-field input:focus, .news-field select:focus, .news-field textarea:focus {
    outline: none;
    border-color: var(--accent);
    background: var(--surface);
  }
</style>
<?php $this->endSection(); ?>

<?php
  $articles   = $articles ?? [];
  $categories = $categories ?? [];
?>

<div class="newsroom-wrap">
  <!-- Signature Vicinity Hero Banner prompting users to create news -->
  <section class="business-hero" style="margin-bottom:20px;">
    <span class="hero-tag">
      <i class="fa-solid fa-newspaper"></i> Vicinity Newsroom &bull; <?= date('l, F j, Y') ?>
    </span>
    <h1>Got a Local Story or Breaking Update? Share It With Your Community</h1>
    <p>
      Publish neighborhood headlines, safety bulletins, utility reports, or community stories. Mark urgent updates as Breaking News to feature them at the top for 10 hours.
    </p>
    <div class="hero-actions">
      <button type="button" class="hero-btn" id="openWriteNewsBtn" style="border:none;cursor:pointer;font-family:inherit;">
        <i class="fa-solid fa-pen-nib"></i> Write a News Report
      </button>
      <a href="#breakingSection" class="hero-btn hero-btn-secondary">
        <i class="fa-solid fa-book-open"></i> Browse Headlines
      </a>
    </div>
  </section>

  <!-- Modern Newsroom Filter Bar -->
  <header class="news-masthead" style="padding:14px 20px;">
    <div style="display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;">
      <nav class="news-cat-nav" id="newsCategoryTabs" aria-label="News topics" style="padding-top:0;flex:1;min-width:220px;">
        <button type="button" class="news-cat-btn active" data-cat="all">All Stories</button>
        <?php foreach ($categories as $key => $meta): ?>
          <button type="button" class="news-cat-btn" data-cat="<?= e($key) ?>">
            <i class="fa-solid <?= e($meta['icon']) ?>"></i> <?= e($meta['label']) ?>
          </button>
        <?php endforeach; ?>
      </nav>
      <div class="news-search-wrap">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" class="news-search-input" id="newsSearchInput" placeholder="Search headlines or areas..." />
      </div>
    </div>
  </header>

  <!-- Section 1: Breaking News (2-up Carousel — auto-expires after 10 hours) -->
  <section class="news-section" id="breakingSection">
    <div class="news-section-head">
      <div class="news-section-title-group">
        <span class="news-live-dot" aria-hidden="true"></span>
        <h2>Breaking News</h2>
        <span class="news-count-pill breaking" id="breakingCountPill">0</span>
      </div>
      <div class="carousel-controls">
        <span style="font-size:11.5px;color:var(--text-3);margin-right:4px;">Moves to Related after 10h</span>
        <button type="button" class="carousel-arrow" data-scroll-target="breakingCarousel" data-dir="-1" aria-label="Previous breaking news">
          <i class="fa-solid fa-chevron-left"></i>
        </button>
        <button type="button" class="carousel-arrow" data-scroll-target="breakingCarousel" data-dir="1" aria-label="Next breaking news">
          <i class="fa-solid fa-chevron-right"></i>
        </button>
      </div>
    </div>
    <div class="news-carousel breaking-track" id="breakingCarousel"></div>
  </section>

  <!-- Section 2: Related News (4-up Carousel — non-breaking & expired breaking) -->
  <section class="news-section" id="relatedSection">
    <div class="news-section-head">
      <div class="news-section-title-group">
        <i class="fa-solid fa-layer-group" style="color:var(--accent);font-size:17px;"></i>
        <h2>Related News</h2>
        <span class="news-count-pill" id="relatedCountPill">0</span>
      </div>
      <div class="carousel-controls">
        <button type="button" class="carousel-arrow" data-scroll-target="relatedCarousel" data-dir="-1" aria-label="Previous related news">
          <i class="fa-solid fa-chevron-left"></i>
        </button>
        <button type="button" class="carousel-arrow" data-scroll-target="relatedCarousel" data-dir="1" aria-label="Next related news">
          <i class="fa-solid fa-chevron-right"></i>
        </button>
      </div>
    </div>
    <div class="news-carousel related-track" id="relatedCarousel"></div>
  </section>
</div>

<!-- Article Reader Modal -->
<div class="news-modal-overlay" id="newsReaderModal" role="dialog" aria-modal="true">
  <div class="news-modal">
    <div class="news-modal-head">
      <h3 id="readerCatLabel"><i class="fa-solid fa-newspaper" style="color:var(--accent);margin-right:6px;"></i>News Report</h3>
      <button type="button" class="news-modal-close" id="closeReaderBtn" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="news-modal-body" id="readerBody"></div>
  </div>
</div>

<!-- Write / Edit Report Modal -->
<div class="news-modal-overlay" id="newsWriteModal" role="dialog" aria-modal="true">
  <div class="news-modal">
    <div class="news-modal-head">
      <h3 id="writeModalTitle"><i class="fa-solid fa-pen-nib" style="color:var(--accent);margin-right:6px;"></i>Write a News Report</h3>
      <button type="button" class="news-modal-close" id="closeWriteBtn" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <form class="news-modal-body" id="newsWriteForm" enctype="multipart/form-data">
      <input type="hidden" id="editArticleId" value="" />
      <div class="news-field">
        <label for="newsHeadline">Headline *</label>
        <input type="text" id="newsHeadline" name="headline" maxlength="180" placeholder="Write a sharp, factual headline..." required />
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <div class="news-field">
          <label for="newsCategory">Section / Topic</label>
          <select id="newsCategory" name="category">
            <?php foreach ($categories as $key => $meta): ?>
              <option value="<?= e($key) ?>"><?= e($meta['label']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="news-field">
          <label for="newsArea">Neighborhood / Street</label>
          <input type="text" id="newsArea" name="area" maxlength="150" value="<?= e(auth()->user() ? auth()->user()->communityLabel() : '') ?>" />
        </div>
      </div>
      <div class="news-field">
        <label for="newsSummary">Deck / Summary (optional)</label>
        <input type="text" id="newsSummary" name="summary" maxlength="360" placeholder="A concise 1–2 sentence lead..." />
      </div>
      <div class="news-field">
        <label for="newsBodyText">Full Article *</label>
        <textarea id="newsBodyText" name="body" rows="7" placeholder="Write the full report with key facts, location, and timing..." required></textarea>
      </div>
      <div class="news-field">
        <label for="newsCoverFile">Cover Photo (optional)</label>
        <input type="file" id="newsCoverFile" name="cover_image" accept="image/jpeg,image/png,image/gif,image/webp" />
      </div>
      <label style="display:inline-flex;align-items:center;gap:8px;font-size:13px;font-weight:600;color:var(--text-1);cursor:pointer;">
        <input type="checkbox" id="newsIsBreaking" name="is_breaking" value="1" />
        <span>Feature in <strong style="color:var(--danger);">Breaking News</strong> (automatically moves to Related News after 10 hours)</span>
      </label>
      <div id="newsWriteErr" style="color:var(--danger);font-size:12.5px;font-weight:600;display:none;"></div>
      <div style="display:flex;justify-content:flex-end;gap:10px;padding-top:8px;border-top:1px solid var(--border-light);">
        <button type="button" class="btn-secondary" id="cancelWriteBtn">Cancel</button>
        <button type="submit" class="btn-primary" id="submitNewsBtn"><i class="fa-solid fa-paper-plane"></i> Publish Report</button>
      </div>
    </form>
  </div>
</div>

<?php $this->section('scripts'); ?>
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const csrf = "<?= csrf_token() ?>";
    let articles = <?= json_encode($articles, JSON_UNESCAPED_UNICODE) ?>;
    let activeCat = "all";

    const breakingSection = document.getElementById("breakingSection");
    const breakingTrack = document.getElementById("breakingCarousel");
    const breakingPill = document.getElementById("breakingCountPill");
    const relatedTrack = document.getElementById("relatedCarousel");
    const relatedPill = document.getElementById("relatedCountPill");
    const searchInput = document.getElementById("newsSearchInput");

    const readerModal = document.getElementById("newsReaderModal");
    const readerBody = document.getElementById("readerBody");
    const readerCatLabel = document.getElementById("readerCatLabel");

    const writeModal = document.getElementById("newsWriteModal");
    const writeForm = document.getElementById("newsWriteForm");
    const writeErr = document.getElementById("newsWriteErr");
    const editIdInput = document.getElementById("editArticleId");

    const esc = (s) => String(s == null ? "" : s).replace(/[&<>"']/g, c => ({ "&":"&amp;","<":"&lt;",">":"&gt;","\"":"&quot;","'":"&#39;" }[c]));

    // Enforce the 10-hour breaking window live on the client too
    function syncExpiryStates() {
      const nowSec = Math.floor(Date.now() / 1000);
      let changed = false;
      articles.forEach(a => {
        if (a.is_breaking && a.breaking_expires_ts) {
          const rem = Number(a.breaking_expires_ts) - nowSec;
          if (rem <= 0) {
            a.is_breaking = false;
            a.breaking_remaining_label = "";
            changed = true;
          } else {
            const h = Math.floor(rem / 3600);
            const m = Math.floor((rem % 3600) / 60);
            a.breaking_remaining_label = h > 0 ? `${h}h ${m}m left` : `${m}m left`;
          }
        }
      });
      return changed;
    }

    function renderBreakingCard(a) {
      const media = a.cover_image
        ? `<img src="${esc(a.cover_image)}" alt="${esc(a.headline)}" loading="lazy" />`
        : `<i class="fa-solid ${esc(a.category_icon || 'fa-newspaper')}" style="font-size:3.2rem;color:rgba(255,255,255,0.28);"></i>`;
      return `
        <article class="breaking-card js-open-article" data-id="${a.id}">
          <div class="breaking-media">
            ${media}
            <div class="breaking-media-scrim"></div>
            <div class="breaking-top-badges">
              <span class="breaking-pill"><i class="fa-solid fa-circle" style="font-size:6px;"></i> Breaking</span>
              ${a.breaking_remaining_label ? `<span class="breaking-timer"><i class="fa-regular fa-clock"></i> ${esc(a.breaking_remaining_label)}</span>` : ''}
            </div>
            <div class="breaking-overlay-title">
              <span class="breaking-overlay-cat">${esc(a.category_label)}${a.area ? ' &bull; ' + esc(a.area) : ''}</span>
              <h3>${esc(a.headline)}</h3>
            </div>
          </div>
          <div class="breaking-body">
            <p class="breaking-summary">${esc(a.summary)}</p>
            <div class="news-meta-footer">
              <div class="news-author">
                <span class="news-avatar">${esc(a.author_initials)}</span>
                <span class="news-author-text">${esc(a.author_name)} ${a.author_verified ? '<i class="fa-solid fa-circle-check" style="color:#0ea5e9;"></i>' : ''}</span>
                <span>&bull; ${esc(a.time_ago)} &bull; ${a.read_minutes || 1}m read</span>
              </div>
              <div class="news-actions">
                <button type="button" class="news-act-btn js-helpful-btn${a.is_helpful ? ' active' : ''}" data-id="${a.id}">
                  <i class="fa-solid fa-thumbs-up"></i> <span>${a.helpful_count}</span>
                </button>
                <button type="button" class="news-act-btn js-external-share" data-share-url="/news?article=${a.id}" data-share-title="${esc(a.headline)}">
                  <i class="fa-solid fa-share-nodes"></i>
                </button>
              </div>
            </div>
          </div>
        </article>
      `;
    }

    function renderRelatedCard(a) {
      const media = a.cover_image
        ? `<img src="${esc(a.cover_image)}" alt="${esc(a.headline)}" loading="lazy" />`
        : `<i class="fa-solid ${esc(a.category_icon || 'fa-newspaper')}" style="font-size:2.1rem;color:var(--accent);opacity:0.6;"></i>`;
      return `
        <article class="related-card js-open-article" data-id="${a.id}">
          <div class="related-media">${media}</div>
          <div class="related-body">
            <div class="related-eyebrow">
              <span>${esc(a.category_label)}</span>
              <span style="color:var(--text-3);font-weight:600;text-transform:none;">${a.read_minutes || 1} min</span>
            </div>
            <h3 class="related-title">${esc(a.headline)}</h3>
            <p class="related-summary">${esc(a.summary)}</p>
            <div class="news-meta-footer">
              <div class="news-author">
                <span class="news-avatar">${esc(a.author_initials)}</span>
                <span class="news-author-text">${esc(a.time_ago)}</span>
              </div>
              <div class="news-actions">
                <button type="button" class="news-act-btn js-helpful-btn${a.is_helpful ? ' active' : ''}" data-id="${a.id}">
                  <i class="fa-solid fa-thumbs-up"></i> <span>${a.helpful_count}</span>
                </button>
                <button type="button" class="news-act-btn js-external-share" data-share-url="/news?article=${a.id}" data-share-title="${esc(a.headline)}">
                  <i class="fa-solid fa-share-nodes"></i>
                </button>
              </div>
            </div>
          </div>
        </article>
      `;
    }

    function render() {
      syncExpiryStates();
      const q = (searchInput?.value || "").trim().toLowerCase();
      const filtered = articles.filter(a => {
        const matchCat = activeCat === "all" || a.category === activeCat;
        const matchQ = !q || `${a.headline} ${a.summary} ${a.body} ${a.area} ${a.category_label}`.toLowerCase().includes(q);
        return matchCat && matchQ;
      });

      const breaking = filtered.filter(a => a.is_breaking);
      const related  = filtered.filter(a => !a.is_breaking);

      if (breakingPill) breakingPill.textContent = breaking.length;
      if (relatedPill) relatedPill.textContent = related.length;

      if (breaking.length === 0) {
        breakingSection.style.display = "none";
      } else {
        breakingSection.style.display = "";
        breakingTrack.innerHTML = breaking.map(renderBreakingCard).join("");
      }

      if (related.length === 0) {
        relatedTrack.innerHTML = `<div class="news-empty-card">
          <i class="fa-regular fa-newspaper" style="font-size:2.2rem;color:var(--accent);opacity:0.65;margin-bottom:8px;display:block;"></i>
          <strong style="color:var(--text-1);display:block;margin-bottom:4px;">No related stories yet</strong>
          <p style="margin:0 0 12px;font-size:13px;">Write a neighborhood report or wait for breaking stories to archive here after 10 hours.</p>
          <button type="button" class="btn-primary" onclick="document.getElementById('openWriteNewsBtn').click()">Write a Report</button>
        </div>`;
      } else {
        relatedTrack.innerHTML = related.map(renderRelatedCard).join("");
      }
    }

    // Carousel prev / next buttons
    document.querySelectorAll(".carousel-arrow[data-scroll-target]").forEach(btn => {
      btn.addEventListener("click", () => {
        const track = document.getElementById(btn.dataset.scrollTarget);
        if (!track) return;
        const dir = Number(btn.dataset.dir || 1);
        const step = Math.max(280, track.clientWidth * 0.85);
        track.scrollBy({ left: dir * step, behavior: "smooth" });
      });
    });

    async function openReader(articleId) {
      const aLocal = articles.find(x => Number(x.id) === Number(articleId));
      if (!aLocal) return;
      renderReader(aLocal);
      readerModal.classList.add("open");
      try {
        const res = await fetch(`/api/news/${articleId}`, { credentials: "same-origin" });
        const data = await res.json();
        if (res.ok && data.ok && data.article) {
          const idx = articles.findIndex(x => Number(x.id) === Number(articleId));
          if (idx >= 0) articles[idx] = data.article;
          renderReader(data.article);
        }
      } catch (e) {}
    }

    function renderReader(a) {
      readerCatLabel.innerHTML = `<i class="fa-solid ${esc(a.category_icon)}" style="color:var(--accent);margin-right:6px;"></i>${esc(a.category_label)}`;
      const paragraphs = String(a.body || "").split(/\r?\n\s*\r?\n/).map(p => `<p style="margin:0 0 14px;line-height:1.78;color:var(--text-2);font-size:15px;">${esc(p).replace(/\r?\n/g, '<br>')}</p>`).join("");
      readerBody.innerHTML = `
        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
          ${a.is_breaking ? `<span class="breaking-pill"><i class="fa-solid fa-circle" style="font-size:6px;"></i> Breaking</span>` : ''}
          ${a.area ? `<span class="news-count-pill"><i class="fa-solid fa-location-dot" style="color:var(--accent);margin-right:4px;"></i>${esc(a.area)}</span>` : ''}
          <span class="news-count-pill">${a.read_minutes || 1} min read</span>
        </div>
        <h2 style="margin:0;font-size:1.65rem;font-weight:900;color:var(--text-1);line-height:1.22;letter-spacing:-0.02em;">${esc(a.headline)}</h2>
        <p style="margin:0;font-size:15.5px;font-weight:500;color:var(--text-1);line-height:1.55;">${esc(a.summary)}</p>
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;padding:12px 0;border-top:1px solid var(--border-light);border-bottom:1px solid var(--border-light);font-size:12.5px;color:var(--text-3);">
          <div class="news-author">
            <span class="news-avatar">${esc(a.author_initials)}</span>
            <span class="news-author-text">${esc(a.author_name)} ${a.author_verified ? '<i class="fa-solid fa-circle-check" style="color:#0ea5e9;"></i>' : ''}</span>
            <span>&bull; ${esc(a.published_date)}</span>
          </div>
          <span><i class="fa-regular fa-eye"></i> ${a.views_count} reads</span>
        </div>
        ${a.cover_image ? `<img src="${esc(a.cover_image)}" alt="" style="width:100%;max-height:320px;object-fit:cover;border-radius:14px;" />` : ''}
        <div>${paragraphs}</div>
        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;padding-top:14px;border-top:1px solid var(--border-light);">
          <button type="button" class="news-act-btn js-helpful-btn${a.is_helpful ? ' active' : ''}" data-id="${a.id}" style="padding:7px 14px;font-size:13px;">
            <i class="fa-solid fa-thumbs-up"></i> Helpful (<span>${a.helpful_count}</span>)
          </button>
          <button type="button" class="news-act-btn js-external-share" data-share-url="/news?article=${a.id}" data-share-title="${esc(a.headline)}" style="padding:7px 14px;font-size:13px;">
            <i class="fa-solid fa-share-nodes"></i> Share Report
          </button>
          ${a.is_mine ? `
            <button type="button" class="news-act-btn js-edit-article" data-id="${a.id}" style="margin-left:auto;padding:7px 14px;font-size:13px;"><i class="fa-solid fa-pen"></i> Edit</button>
            <button type="button" class="news-act-btn js-del-article" data-id="${a.id}" style="padding:7px 14px;font-size:13px;color:var(--danger);"><i class="fa-solid fa-trash"></i> Delete</button>
          ` : ''}
        </div>
      `;
    }

    function openWriteModal(article = null) {
      writeErr.style.display = "none";
      writeForm.reset();
      if (article) {
        document.getElementById("writeModalTitle").innerHTML = '<i class="fa-solid fa-pen" style="color:var(--accent);margin-right:6px;"></i>Edit News Report';
        editIdInput.value = String(article.id);
        document.getElementById("newsHeadline").value = article.headline || "";
        document.getElementById("newsCategory").value = article.category || "local";
        document.getElementById("newsArea").value = article.area || "";
        document.getElementById("newsSummary").value = article.summary || "";
        document.getElementById("newsBodyText").value = article.body || "";
        document.getElementById("newsIsBreaking").checked = !!article.is_breaking;
        document.getElementById("submitNewsBtn").innerHTML = '<i class="fa-solid fa-check"></i> Save Changes';
      } else {
        document.getElementById("writeModalTitle").innerHTML = '<i class="fa-solid fa-pen-nib" style="color:var(--accent);margin-right:6px;"></i>Write a News Report';
        editIdInput.value = "";
        document.getElementById("submitNewsBtn").innerHTML = '<i class="fa-solid fa-paper-plane"></i> Publish Report';
      }
      writeModal.classList.add("open");
    }

    document.getElementById("newsCategoryTabs")?.addEventListener("click", (e) => {
      const btn = e.target.closest(".news-cat-btn");
      if (!btn) return;
      document.querySelectorAll("#newsCategoryTabs .news-cat-btn").forEach(b => b.classList.remove("active"));
      btn.classList.add("active");
      activeCat = btn.dataset.cat || "all";
      render();
    });

    searchInput?.addEventListener("input", render);

    document.addEventListener("click", async (e) => {
      const helpBtn = e.target.closest(".js-helpful-btn");
      if (helpBtn) {
        e.stopPropagation();
        const id = Number(helpBtn.dataset.id);
        const res = await fetch(`/api/news/${id}/helpful`, {
          method: "POST", credentials: "same-origin",
          headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrf },
          body: JSON.stringify({ _csrf_token: csrf })
        });
        const data = await res.json();
        if (res.ok && data.ok) {
          const item = articles.find(x => Number(x.id) === id);
          if (item) { item.is_helpful = data.is_helpful; item.helpful_count = data.helpful_count; }
          render();
          if (readerModal.classList.contains("open") && item) renderReader(item);
        }
        return;
      }
      const editBtn = e.target.closest(".js-edit-article");
      if (editBtn) {
        const item = articles.find(x => Number(x.id) === Number(editBtn.dataset.id));
        if (item) { readerModal.classList.remove("open"); openWriteModal(item); }
        return;
      }
      const delBtn = e.target.closest(".js-del-article");
      if (delBtn) {
        if (!confirm("Delete this news report permanently?")) return;
        const id = Number(delBtn.dataset.id);
        const res = await fetch(`/api/news/${id}/delete`, {
          method: "POST", credentials: "same-origin",
          headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrf },
          body: JSON.stringify({ _csrf_token: csrf })
        });
        const data = await res.json();
        if (res.ok && data.ok) {
          articles = data.articles || [];
          readerModal.classList.remove("open");
          render();
        }
        return;
      }
      if (e.target.closest(".js-external-share")) return;
      const openCard = e.target.closest(".js-open-article");
      if (openCard) openReader(Number(openCard.dataset.id));
    });

    document.getElementById("openWriteNewsBtn")?.addEventListener("click", () => openWriteModal());
    document.getElementById("closeWriteBtn")?.addEventListener("click", () => writeModal.classList.remove("open"));
    document.getElementById("cancelWriteBtn")?.addEventListener("click", () => writeModal.classList.remove("open"));
    document.getElementById("closeReaderBtn")?.addEventListener("click", () => readerModal.classList.remove("open"));
    writeModal?.addEventListener("click", (e) => { if (e.target === writeModal) writeModal.classList.remove("open"); });
    readerModal?.addEventListener("click", (e) => { if (e.target === readerModal) readerModal.classList.remove("open"); });

    writeForm?.addEventListener("submit", async (e) => {
      e.preventDefault();
      writeErr.style.display = "none";
      const submitBtn = document.getElementById("submitNewsBtn");
      submitBtn.disabled = true;
      try {
        const editId = editIdInput.value;
        let res;
        if (editId) {
          res = await fetch(`/api/news/${editId}/update`, {
            method: "POST", credentials: "same-origin",
            headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrf },
            body: JSON.stringify({
              _csrf_token: csrf,
              headline: document.getElementById("newsHeadline").value.trim(),
              category: document.getElementById("newsCategory").value,
              area: document.getElementById("newsArea").value.trim(),
              summary: document.getElementById("newsSummary").value.trim(),
              body: document.getElementById("newsBodyText").value.trim(),
              is_breaking: document.getElementById("newsIsBreaking").checked ? 1 : 0
            })
          });
        } else {
          const fd = new FormData(writeForm);
          fd.append("_csrf_token", csrf);
          res = await fetch("/api/news", {
            method: "POST", credentials: "same-origin",
            headers: { "X-CSRF-TOKEN": csrf },
            body: fd
          });
        }
        const data = await res.json();
        if (!res.ok || !data.ok) {
          writeErr.textContent = data.error || "Could not publish report.";
          writeErr.style.display = "block";
          return;
        }
        articles = data.articles || articles;
        writeModal.classList.remove("open");
        render();
      } finally {
        submitBtn.disabled = false;
      }
    });

    render();

    // Auto-check 10h expiry & live countdown every 30s
    setInterval(() => {
      if (syncExpiryStates()) render();
      else {
        document.querySelectorAll(".breaking-card").forEach(card => {
          const a = articles.find(x => Number(x.id) === Number(card.dataset.id));
          const timerEl = card.querySelector(".breaking-timer");
          if (a && timerEl && a.breaking_remaining_label) {
            timerEl.innerHTML = `<i class="fa-regular fa-clock"></i> ${esc(a.breaking_remaining_label)}`;
          }
        });
      }
    }, 30000);

    const params = new URLSearchParams(window.location.search);
    const articleParam = params.get("article");
    if (articleParam) openReader(Number(articleParam));
  });
</script>
<?php $this->endSection(); ?>
