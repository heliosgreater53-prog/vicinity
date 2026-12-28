<?php
  $q         = (string) ($query ?? '');
  $activeTab = (string) ($activeTab ?? 'all');
  $results   = $results ?? [];
  $total     = (int) ($totalCount ?? 0);

  $tabs = [
    ['key' => 'all',         'label' => 'All Results', 'icon' => 'fa-solid fa-layer-group',   'count' => $total],
    ['key' => 'posts',       'label' => 'Posts',       'icon' => 'fa-solid fa-message',       'count' => count($results['posts'] ?? [])],
    ['key' => 'people',      'label' => 'People',      'icon' => 'fa-solid fa-user-group',    'count' => count($results['people'] ?? [])],
    ['key' => 'store',       'label' => 'Store',       'icon' => 'fa-solid fa-bag-shopping',  'count' => count($results['store'] ?? [])],
    ['key' => 'businesses',  'label' => 'Businesses',  'icon' => 'fa-solid fa-store',         'count' => count($results['businesses'] ?? [])],
    ['key' => 'events',      'label' => 'Events',      'icon' => 'fa-solid fa-calendar-days', 'count' => count($results['events'] ?? [])],
    ['key' => 'news',        'label' => 'News',        'icon' => 'fa-solid fa-newspaper',     'count' => count($results['news'] ?? [])],
    ['key' => 'communities', 'label' => 'Communities', 'icon' => 'fa-solid fa-people-roof',   'count' => count($results['communities'] ?? [])],
  ];
?>
<?php $this->section('styles'); ?>
<style>
  .search-page-wrap {
    max-width: 1080px;
    margin: 0 auto;
    padding: 4px 0 40px;
  }
  .search-hero {
    background: var(--surface);
    border: 1px solid var(--border-light);
    border-radius: var(--r-xl);
    padding: 20px 22px;
    box-shadow: var(--shadow-sm);
    margin-bottom: 16px;
  }
  .search-hero-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 14px;
  }
  .search-hero-top h1 {
    margin: 0;
    font-size: 1.3rem;
    font-weight: 800;
    color: var(--text-1);
    display: flex;
    align-items: center;
    gap: 9px;
  }
  .search-hero-count {
    font-size: 12.5px;
    font-weight: 700;
    color: var(--text-2);
    background: var(--surface-2);
    border: 1px solid var(--border-light);
    padding: 5px 12px;
    border-radius: 999px;
  }
  .search-big-form {
    display: flex;
    gap: 10px;
    align-items: center;
    flex-wrap: wrap;
  }
  .search-big-input-wrap {
    position: relative;
    flex: 1;
    min-width: 240px;
  }
  .search-big-input-wrap i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-3);
    font-size: 14px;
  }
  .search-big-input {
    width: 100%;
    padding: 11px 14px 11px 40px;
    border-radius: var(--r-lg);
    border: 1.5px solid var(--border);
    background: var(--surface-2);
    color: var(--text-1);
    font-family: inherit;
    font-size: 14.5px;
    font-weight: 500;
    transition: border-color var(--t-fast), background var(--t-fast);
  }
  .search-big-input:focus {
    outline: none;
    border-color: var(--accent);
    background: var(--surface);
    box-shadow: 0 0 0 3px var(--accent-light);
  }
  .search-big-submit {
    padding: 11px 22px;
    border: none;
    border-radius: var(--r-lg);
    background: var(--accent);
    color: #fff;
    font-family: inherit;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    transition: background var(--t-fast);
  }
  .search-big-submit:hover { background: var(--accent-dark); }

  .search-tabs {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 18px;
  }
  .search-tab-btn {
    border: 1px solid var(--border);
    background: var(--surface);
    color: var(--text-2);
    padding: 7px 13px;
    border-radius: 999px;
    font-family: inherit;
    font-size: 12.5px;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all var(--t-fast);
  }
  .search-tab-btn:hover {
    border-color: var(--accent);
    color: var(--accent-dark);
  }
  [data-theme="dark"] .search-tab-btn:hover { color: #4ade80; }
  .search-tab-btn.active {
    background: var(--accent);
    border-color: var(--accent);
    color: #fff;
  }
  .search-tab-cnt {
    font-size: 11px;
    padding: 1px 6px;
    border-radius: 999px;
    background: rgba(15, 23, 42, 0.08);
  }
  .search-tab-btn.active .search-tab-cnt {
    background: rgba(255, 255, 255, 0.24);
    color: #fff;
  }

  .search-section-card {
    background: var(--surface);
    border: 1px solid var(--border-light);
    border-radius: var(--r-xl);
    padding: 18px 20px;
    box-shadow: var(--shadow-sm);
    margin-bottom: 16px;
  }
  .search-section-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 14px;
    padding-bottom: 10px;
    border-bottom: 1px solid var(--border-light);
  }
  .search-section-head h2 {
    margin: 0;
    font-size: 15px;
    font-weight: 800;
    color: var(--text-1);
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .search-section-head h2 i { color: var(--accent); }
  .search-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 10px;
  }
  .search-res-card {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 11px 12px;
    border-radius: 12px;
    border: 1px solid var(--border-light);
    background: var(--surface-2);
    text-decoration: none;
    color: inherit;
    transition: border-color var(--t-fast), transform var(--t-fast), background var(--t-fast);
  }
  .search-res-card:hover {
    border-color: var(--accent);
    background: var(--surface);
    transform: translateY(-1px);
  }
  .search-res-thumb {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    background: var(--accent-light);
    color: var(--accent-dark);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 14px;
    overflow: hidden;
    flex-shrink: 0;
  }
  .search-res-thumb.round { border-radius: 50%; }
  .search-res-thumb img { width: 100%; height: 100%; object-fit: cover; }
  .search-res-body { min-width: 0; flex: 1; }
  .search-res-title {
    font-size: 13.5px;
    font-weight: 700;
    color: var(--text-1);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    display: flex;
    align-items: center;
    gap: 5px;
  }
  .search-res-sub {
    font-size: 12px;
    color: var(--text-3);
    margin-top: 2px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .search-res-excerpt {
    font-size: 12.5px;
    color: var(--text-2);
    margin-top: 3px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    line-height: 1.4;
  }
  .search-badge {
    font-size: 10.5px;
    font-weight: 800;
    padding: 2px 7px;
    border-radius: 999px;
    background: var(--accent-light);
    color: var(--accent-dark);
    flex-shrink: 0;
  }
  [data-theme="dark"] .search-badge { color: #4ade80; }
  .search-badge.breaking { background: rgba(239, 68, 68, 0.14); color: #dc2626; }
  [data-theme="dark"] .search-badge.breaking { color: #f87171; }
  .search-empty-box {
    background: var(--surface);
    border: 1.5px dashed var(--border);
    border-radius: var(--r-xl);
    padding: 42px 20px;
    text-align: center;
    color: var(--text-3);
  }
</style>
<?php $this->endSection(); ?>

<div class="search-page-wrap">
  <section class="search-hero">
    <div class="search-hero-top">
      <h1>
        <i class="fa-solid fa-magnifying-glass" style="color:var(--accent);"></i>
        <span><?= $q !== '' ? 'Search Results for "' . e($q) . '"' : 'Search Vicinity' ?></span>
      </h1>
      <?php if ($q !== ''): ?>
        <span class="search-hero-count"><?= $total ?> match<?= $total === 1 ? '' : 'es' ?> found</span>
      <?php endif; ?>
    </div>
    <form action="/search" method="GET" class="search-big-form">
      <input type="hidden" name="tab" id="searchTabHidden" value="<?= e($activeTab) ?>" />
      <div class="search-big-input-wrap">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text"
               name="q"
               class="search-big-input"
               value="<?= e($q) ?>"
               placeholder="Search posts, neighbors, store items, businesses, events, news..."
               autofocus />
      </div>
      <button type="submit" class="search-big-submit">
        <i class="fa-solid fa-magnifying-glass"></i> Search
      </button>
    </form>
  </section>

  <?php if ($q === ''): ?>
    <div class="search-empty-box">
      <i class="fa-solid fa-compass" style="font-size:2.3rem;color:var(--accent);opacity:0.7;margin-bottom:10px;display:block;"></i>
      <h2 style="margin:0 0 6px;font-size:1.1rem;color:var(--text-1);">Find anything in your neighborhood</h2>
      <p style="margin:0;font-size:13.5px;color:var(--text-2);">Try searching for a neighbor, store listing, local business, upcoming event, news headline, or community group.</p>
    </div>
  <?php else: ?>
    <div class="search-tabs" id="searchTabsBar" role="tablist">
      <?php foreach ($tabs as $t): ?>
        <button type="button"
                class="search-tab-btn<?= $activeTab === $t['key'] ? ' active' : '' ?>"
                data-tab="<?= e($t['key']) ?>"
                role="tab"
                aria-selected="<?= $activeTab === $t['key'] ? 'true' : 'false' ?>">
          <i class="<?= e($t['icon']) ?>"></i>
          <span><?= e($t['label']) ?></span>
          <span class="search-tab-cnt"><?= (int) $t['count'] ?></span>
        </button>
      <?php endforeach; ?>
    </div>

    <?php if ($total === 0): ?>
      <div class="search-empty-box">
        <i class="fa-regular fa-face-meh" style="font-size:2.2rem;color:var(--accent);opacity:0.65;margin-bottom:10px;display:block;"></i>
        <h2 style="margin:0 0 6px;font-size:1.1rem;color:var(--text-1);">No matches for "<?= e($q) ?>"</h2>
        <p style="margin:0;font-size:13.5px;color:var(--text-2);">Try a shorter keyword or browse Posts, Store, or Businesses directly.</p>
      </div>
    <?php endif; ?>

    <!-- People -->
    <?php if (!empty($results['people'])): ?>
      <section class="search-section-card js-search-sec" data-sec="people">
        <div class="search-section-head">
          <h2><i class="fa-solid fa-user-group"></i> People (<?= count($results['people']) ?>)</h2>
          <a href="/people" style="font-size:12.5px;font-weight:700;color:var(--accent);text-decoration:none;">People Directory &rarr;</a>
        </div>
        <div class="search-grid">
          <?php foreach ($results['people'] as $p): ?>
            <?php $fl = !empty($p['profile_flair']) ? ' flair-ring-' . preg_replace('/[^a-z0-9_-]/', '', (string) $p['profile_flair']) : ''; ?>
            <a href="<?= e($p['url']) ?>" class="search-res-card">
              <div class="search-res-thumb round<?= e($fl) ?>">
                <?php if (!empty($p['avatar'])): ?>
                  <img src="<?= e($p['avatar']) ?>" alt="<?= e($p['title']) ?>" />
                <?php else: ?>
                  <?= e($p['initials']) ?>
                <?php endif; ?>
              </div>
              <div class="search-res-body">
                <div class="search-res-title">
                  <span><?= e($p['title']) ?></span>
                  <?php if (!empty($p['is_verified'])): ?>
                    <i class="fa-solid fa-circle-check" style="color:#0ea5e9;font-size:12px;"></i>
                  <?php endif; ?>
                </div>
                <div class="search-res-sub"><?= e($p['subtitle']) ?></div>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>

    <!-- Store -->
    <?php if (!empty($results['store'])): ?>
      <section class="search-section-card js-search-sec" data-sec="store">
        <div class="search-section-head">
          <h2><i class="fa-solid fa-bag-shopping"></i> Store Listings (<?= count($results['store']) ?>)</h2>
          <a href="/store" style="font-size:12.5px;font-weight:700;color:var(--accent);text-decoration:none;">Open Store &rarr;</a>
        </div>
        <div class="search-grid">
          <?php foreach ($results['store'] as $st): ?>
            <a href="<?= e($st['url']) ?>" class="search-res-card">
              <div class="search-res-thumb">
                <img src="<?= e($st['thumb']) ?>" alt="<?= e($st['title']) ?>" />
              </div>
              <div class="search-res-body">
                <div class="search-res-title">
                  <span style="overflow:hidden;text-overflow:ellipsis;"><?= e($st['title']) ?></span>
                  <span class="search-badge"><?= e($st['price_label']) ?></span>
                </div>
                <div class="search-res-sub"><?= e($st['category']) ?> &bull; <?= e($st['location']) ?></div>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>

    <!-- Posts -->
    <?php if (!empty($results['posts'])): ?>
      <section class="search-section-card js-search-sec" data-sec="posts">
        <div class="search-section-head">
          <h2><i class="fa-solid fa-message"></i> Posts (<?= count($results['posts']) ?>)</h2>
          <a href="/home" style="font-size:12.5px;font-weight:700;color:var(--accent);text-decoration:none;">Go to Feed &rarr;</a>
        </div>
        <div style="display:flex;flex-direction:column;gap:10px;">
          <?php foreach ($results['posts'] as $po): ?>
            <a href="<?= e($po['url']) ?>" class="search-res-card" style="align-items:flex-start;">
              <div class="search-res-thumb"><i class="fa-solid fa-align-left"></i></div>
              <div class="search-res-body">
                <div class="search-res-title">
                  <span><?= e($po['heading'] ?: $po['author']) ?></span>
                  <span class="search-badge"><?= e($po['where']) ?></span>
                </div>
                <div class="search-res-excerpt"><?= e($po['excerpt']) ?></div>
                <div class="search-res-sub">
                  <?= e($po['author']) ?> &bull; <?= e($po['date']) ?> &bull;
                  <i class="fa-regular fa-thumbs-up"></i> <?= (int) $po['likes'] ?> &bull;
                  <i class="fa-regular fa-comment"></i> <?= (int) $po['comments'] ?>
                </div>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>

    <!-- Businesses -->
    <?php if (!empty($results['businesses'])): ?>
      <section class="search-section-card js-search-sec" data-sec="businesses">
        <div class="search-section-head">
          <h2><i class="fa-solid fa-store"></i> Businesses (<?= count($results['businesses']) ?>)</h2>
          <a href="/businesses?q=<?= urlencode($q) ?>" style="font-size:12.5px;font-weight:700;color:var(--accent);text-decoration:none;">All Businesses &rarr;</a>
        </div>
        <div class="search-grid">
          <?php foreach ($results['businesses'] as $biz): ?>
            <a href="<?= e($biz['url']) ?>" class="search-res-card">
              <div class="search-res-thumb">
                <img src="<?= e($biz['thumb']) ?>" alt="<?= e($biz['title']) ?>" />
              </div>
              <div class="search-res-body">
                <div class="search-res-title">
                  <span><?= e($biz['title']) ?></span>
                  <?php if (!empty($biz['is_verified'])): ?>
                    <i class="fa-solid fa-circle-check" style="color:#0ea5e9;font-size:12px;"></i>
                  <?php endif; ?>
                </div>
                <div class="search-res-sub"><?= e($biz['subtitle']) ?></div>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>

    <!-- Events -->
    <?php if (!empty($results['events'])): ?>
      <section class="search-section-card js-search-sec" data-sec="events">
        <div class="search-section-head">
          <h2><i class="fa-solid fa-calendar-days"></i> Events (<?= count($results['events']) ?>)</h2>
          <a href="/events" style="font-size:12.5px;font-weight:700;color:var(--accent);text-decoration:none;">All Events &rarr;</a>
        </div>
        <div class="search-grid">
          <?php foreach ($results['events'] as $ev): ?>
            <a href="<?= e($ev['url']) ?>" class="search-res-card">
              <div class="search-res-thumb">
                <img src="<?= e($ev['banner']) ?>" alt="<?= e($ev['title']) ?>" />
              </div>
              <div class="search-res-body">
                <div class="search-res-title"><?= e($ev['title']) ?></div>
                <div class="search-res-sub"><?= e($ev['subtitle']) ?> &bull; <?= (int) $ev['attendees_count'] ?> going</div>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>

    <!-- News -->
    <?php if (!empty($results['news'])): ?>
      <section class="search-section-card js-search-sec" data-sec="news">
        <div class="search-section-head">
          <h2><i class="fa-solid fa-newspaper"></i> Local News (<?= count($results['news']) ?>)</h2>
          <a href="/news" style="font-size:12.5px;font-weight:700;color:var(--accent);text-decoration:none;">Open News &rarr;</a>
        </div>
        <div style="display:flex;flex-direction:column;gap:10px;">
          <?php foreach ($results['news'] as $nw): ?>
            <a href="<?= e($nw['url']) ?>" class="search-res-card" style="align-items:flex-start;">
              <div class="search-res-thumb"><i class="fa-solid fa-newspaper"></i></div>
              <div class="search-res-body">
                <div class="search-res-title">
                  <span><?= e($nw['title']) ?></span>
                  <?php if (!empty($nw['is_breaking'])): ?>
                    <span class="search-badge breaking"><i class="fa-solid fa-bolt"></i> Breaking</span>
                  <?php endif; ?>
                </div>
                <?php if (!empty($nw['summary'])): ?>
                  <div class="search-res-excerpt"><?= e($nw['summary']) ?></div>
                <?php endif; ?>
                <div class="search-res-sub"><?= e($nw['subtitle']) ?> &bull; By <?= e($nw['author']) ?></div>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>

    <!-- Communities -->
    <?php if (!empty($results['communities'])): ?>
      <section class="search-section-card js-search-sec" data-sec="communities">
        <div class="search-section-head">
          <h2><i class="fa-solid fa-people-roof"></i> Communities (<?= count($results['communities']) ?>)</h2>
          <a href="/community#discover" style="font-size:12.5px;font-weight:700;color:var(--accent);text-decoration:none;">Discover Groups &rarr;</a>
        </div>
        <div class="search-grid">
          <?php foreach ($results['communities'] as $cm): ?>
            <a href="<?= e($cm['url']) ?>" class="search-res-card">
              <div class="search-res-thumb">
                <img src="<?= e($cm['banner']) ?>" alt="<?= e($cm['title']) ?>" />
              </div>
              <div class="search-res-body">
                <div class="search-res-title"><?= e($cm['title']) ?></div>
                <div class="search-res-sub"><?= e($cm['subtitle']) ?></div>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>

    <div class="search-empty-box" id="searchTabEmpty" style="display:none;">
      <p style="margin:0;font-size:14px;color:var(--text-2);">No results in this category for "<strong><?= e($q) ?></strong>". Try switching to <strong>All Results</strong>.</p>
    </div>
  <?php endif; ?>
</div>

<?php $this->section('scripts'); ?>
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const tabsBar = document.getElementById("searchTabsBar");
    const hiddenInp = document.getElementById("searchTabHidden");
    const sections = document.querySelectorAll(".js-search-sec");
    const tabEmpty = document.getElementById("searchTabEmpty");

    function applyTab(tabKey) {
      if (!tabsBar) return;
      tabsBar.querySelectorAll(".search-tab-btn").forEach((b) => {
        const on = b.dataset.tab === tabKey;
        b.classList.toggle("active", on);
        b.setAttribute("aria-selected", on ? "true" : "false");
      });
      if (hiddenInp) hiddenInp.value = tabKey;

      let shown = 0;
      sections.forEach((sec) => {
        const match = tabKey === "all" || sec.dataset.sec === tabKey;
        sec.style.display = match ? "" : "none";
        if (match) shown++;
      });
      if (tabEmpty) {
        tabEmpty.style.display = (tabKey !== "all" && shown === 0) ? "block" : "none";
      }

      const url = new URL(window.location.href);
      if (tabKey === "all") url.searchParams.delete("tab");
      else url.searchParams.set("tab", tabKey);
      window.history.replaceState({}, "", url.toString());
    }

    tabsBar?.addEventListener("click", (e) => {
      const btn = e.target.closest(".search-tab-btn");
      if (!btn) return;
      applyTab(btn.dataset.tab || "all");
    });

    applyTab(<?= json_encode($activeTab) ?>);
  });
</script>
<?php $this->endSection(); ?>
