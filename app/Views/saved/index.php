<?php $this->extend('layouts.main'); ?>

<?php $this->section('container_class'); ?>saved-container<?php $this->endSection(); ?>

<?php $this->section('styles'); ?>
<style>
  .saved-content {
    max-width: 1080px;
    margin: 0 auto;
    padding: 24px 20px;
  }
  .saved-col-strip {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 18px;
    align-items: center;
  }
  .col-chip {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 14px;
    border-radius: var(--r-full);
    border: 1.5px solid var(--border);
    background: var(--surface);
    color: var(--text-2);
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
    transition: all var(--t-fast);
  }
  .col-chip:hover { border-color: var(--accent); color: var(--accent); }
  .col-chip.active { background: var(--accent); border-color: var(--accent); color: #fff; }
  .col-chip.active i { color: #fff !important; }
  .col-chip-wrap {
    display: inline-flex;
    align-items: center;
    border: 1.5px solid var(--border);
    border-radius: var(--r-full);
    background: var(--surface);
    padding-right: 8px;
    transition: border-color var(--t-fast);
  }
  .col-chip-wrap .col-chip { border: none; background: transparent; padding-right: 6px; }
  .col-chip-wrap.is-active { background: var(--accent); border-color: var(--accent); }
  .col-chip-wrap.is-active .col-chip,
  .col-chip-wrap.is-active .col-chip i,
  .col-chip-wrap.is-active .js-del-col { color: #fff !important; }

  .saved-section-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin: 26px 0 14px;
  }
  .saved-section-head .saved-section-label { margin: 0; }
  .saved-section-pill {
    font-size: 11.5px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 999px;
    background: var(--surface-2);
    border: 1px solid var(--border-light);
    color: var(--text-2);
  }
  .saved-cards-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 12px;
  }
  @media (max-width: 1050px) { .saved-cards-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
  @media (max-width: 640px) { .saved-cards-grid { grid-template-columns: 1fr; } }

  .saved-posts-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 12px;
  }
  @media (max-width: 780px) { .saved-posts-grid { grid-template-columns: 1fr; } }

  .saved-post-card {
    background: var(--surface);
    border: 1.5px solid var(--border-light);
    border-radius: var(--r-xl);
    padding: 18px;
    box-shadow: var(--shadow-sm);
    display: flex;
    flex-direction: column;
    gap: 12px;
    transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
  }
  .saved-post-card:hover { border-color: var(--accent); box-shadow: var(--shadow-md); transform: translateY(-2px); }
  .saved-post-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; }
  .saved-post-author { display: flex; align-items: center; gap: 10px; min-width: 0; }
  .saved-post-avatar {
    width: 40px; height: 40px; border-radius: 50%;
    background: linear-gradient(135deg, var(--accent), var(--accent-dark));
    color: #fff; font-size: 13px; font-weight: 700;
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
  }
  .saved-post-author-info { min-width: 0; }
  .saved-post-author-name { font-size: 14.5px; font-weight: 700; color: var(--text-1); margin: 0; display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
  .saved-post-meta { font-size: 12px; color: var(--text-3); margin: 2px 0 0; }
  .saved-post-body { font-size: 13.8px; line-height: 1.55; color: var(--text-2); margin: 0; display: -webkit-box; -webkit-line-clamp: 4; -webkit-box-orient: vertical; overflow: hidden; }
  .saved-post-media { border-radius: var(--r-lg); overflow: hidden; max-height: 180px; border: 1px solid var(--border-light); }
  .saved-post-media img { width: 100%; height: 180px; object-fit: cover; display: block; }
  .saved-post-footer {
    margin-top: auto;
    padding-top: 12px;
    border-top: 1px solid var(--border-light);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    flex-wrap: wrap;
  }
  .saved-col-select {
    font-size: 11.5px;
    font-weight: 600;
    padding: 5px 8px;
    border-radius: var(--r-sm);
    border: 1px solid var(--border);
    background: var(--surface-2);
    color: var(--text-1);
    font-family: inherit;
    max-width: 145px;
  }
  .saved-card-cta {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 14px;
    border-radius: var(--r-md);
    background: var(--accent-light);
    color: var(--accent-dark);
    font-size: 12.5px;
    font-weight: 700;
    text-decoration: none;
    transition: all .18s ease;
  }
  [data-theme="dark"] .saved-card-cta { color: #4ade80; }
  .saved-card-cta:hover { background: var(--accent); color: #fff; }
  .saved-empty-box {
    background: var(--surface);
    border: 1.5px dashed var(--border);
    border-radius: var(--r-xl);
    padding: 3rem 1.5rem;
    text-align: center;
    color: var(--text-3);
  }
  .saved-empty-box i { font-size: 2.2rem; color: var(--accent); opacity: 0.7; margin-bottom: .75rem; display: block; }
  .saved-empty-box h3 { margin: 0 0 .4rem; color: var(--text-1); font-size: 1.1rem; }
  .saved-empty-box p { margin: 0 auto 1.25rem; max-width: 400px; font-size: .92rem; color: var(--text-2); line-height: 1.5; }
  .saved-empty-actions { display: flex; align-items: center; justify-content: center; gap: 10px; flex-wrap: wrap; }
</style>
<?php $this->endSection(); ?>

<?php
$savedPosts      = $savedPosts ?? [];
$savedBusinesses = $savedBusinesses ?? [];
$savedEvents     = $savedEvents ?? [];
$savedStore      = $savedStore ?? [];
$collections     = $collections ?? [];
$totalSaved      = (int) ($totalSaved ?? (count($savedPosts) + count($savedBusinesses) + count($savedEvents) + count($savedStore)));

$colSelectHtml = function (array $entry) use ($collections): string {
    $sid = (int) ($entry['saved_id'] ?? 0);
    $cid = $entry['collection_id'] ?? null;
    $out = '<select class="saved-col-select js-assign-col" data-saved-row-id="' . $sid . '" title="Move to folder">';
    $out .= '<option value=""' . ($cid === null ? ' selected' : '') . '>Uncategorized</option>';
    foreach ($collections as $col) {
        $sel = ($cid !== null && (int) $cid === (int) $col['id']) ? ' selected' : '';
        $out .= '<option value="' . (int) $col['id'] . '"' . $sel . '>' . e($col['name']) . '</option>';
    }
    $out .= '</select>';
    return $out;
};

$renderSavedPost = function (array $entry) use ($colSelectHtml): void {
    $post    = $entry['item'];
    $pid     = (int) $post->id;
    $colAttr = $entry['collection_id'] !== null ? (string) ((int) $entry['collection_id']) : 'none';
    $isAnon  = ((int) ($post->is_anonymous ?? 0)) === 1;
    $author  = $post->user();
    $name    = $isAnon ? 'Anonymous Neighbor' : ($author->name ?? 'Community Member');
    $init    = $isAnon ? '?' : strtoupper(substr($name, 0, 2));
    $comm    = (!$isAnon && $author) ? $author->communityLabel() : '';
    $group   = $post->feed === 'group' ? $post->community() : null;
    $viewUrl = $post->feed === 'group' ? "/community?post={$pid}#feed" : "/home?post={$pid}";
?>
  <article class="saved-post-card saved-item-card" data-saved-type="post" data-saved-id="<?= $pid ?>" data-saved-row-id="<?= (int) $entry['saved_id'] ?>" data-collection-id="<?= $colAttr ?>">
    <div class="saved-post-header">
      <div class="saved-post-author">
        <div class="saved-post-avatar"><?= e($init) ?></div>
        <div class="saved-post-author-info">
          <p class="saved-post-author-name">
            <span><?= e($name) ?></span>
            <?php if ($group): ?>
              <span class="saved-item-type-pill business"><?= e($group->name) ?></span>
            <?php elseif ($post->feed === 'group'): ?>
              <span class="saved-item-type-pill business">Group Post</span>
            <?php else: ?>
              <span class="saved-item-type-pill notice">Community</span>
            <?php endif; ?>
          </p>
          <p class="saved-post-meta">
            <?php if ($comm !== '' && $comm !== 'No community set'): ?>
              <?= e($comm) ?> &bull;
            <?php endif; ?>
            <?= date('M j, Y', strtotime((string) $post->created_at)) ?>
          </p>
        </div>
      </div>
      <button type="button" class="btn-unsave js-bookmark-btn saved is-saved" data-item-type="post" data-item-id="<?= $pid ?>" aria-pressed="true" title="Manage or remove bookmark">
        <i class="fa-solid fa-bookmark"></i>
      </button>
    </div>
    <?php if (!empty($post->title)): ?>
      <p style="margin:0;font-weight:700;font-size:15px;color:var(--text-1);"><?= e($post->title) ?></p>
    <?php endif; ?>
    <p class="saved-post-body"><?= nl2br(e((string) $post->content)) ?></p>
    <?php if (!empty($post->media_url)): ?>
      <div class="saved-post-media"><img src="<?= e($post->media_url) ?>" alt="Post media" /></div>
    <?php endif; ?>
    <div class="saved-post-footer">
      <?= $colSelectHtml($entry) ?>
      <a href="<?= e($viewUrl) ?>" class="saved-card-cta">View Post <i class="fa-solid fa-arrow-right"></i></a>
    </div>
  </article>
<?php };

$renderSavedBusiness = function (array $entry) use ($colSelectHtml): void {
    $biz     = $entry['item'];
    $bid     = (int) $biz->id;
    $colAttr = $entry['collection_id'] !== null ? (string) ((int) $entry['collection_id']) : 'none';
    $thumb   = $biz->cover_image ?: $biz->image ?: '/img/placeholder-cover.svg';
?>
  <div class="business-card saved-item-card" data-saved-type="business" data-saved-id="<?= $bid ?>" data-saved-row-id="<?= (int) $entry['saved_id'] ?>" data-collection-id="<?= $colAttr ?>">
    <div class="card-thumb">
      <img src="<?= e($thumb) ?>" alt="<?= e($biz->name) ?>" />
      <span class="card-badge"><i class="fa-solid fa-shop"></i> <?= e($biz->category) ?></span>
      <span class="card-status"><i class="fa-solid fa-circle"></i> <?= e($biz->status ?? 'Open Now') ?></span>
      <button type="button" class="card-save-btn js-bookmark-btn saved is-saved" data-item-type="business" data-item-id="<?= $bid ?>" aria-pressed="true" title="Manage or remove bookmark">
        <i class="fa-solid fa-bookmark"></i>
      </button>
    </div>
    <div class="card-body">
      <h3 class="card-title">
        <span><?= e($biz->name) ?></span>
        <?php if ($biz->isVerified()): ?>
          <i class="fa-solid fa-circle-check verified-badge" style="color:#0ea5e9;" title="Verified Local Business"></i>
        <?php endif; ?>
      </h3>
      <div class="card-rating">
        <i class="fa-solid fa-star"></i>
        <span><strong><?= number_format((float) ($biz->rating ?? 0), 1) ?></strong> (<?= (int) ($biz->reviews_count ?? 0) ?> reviews)</span>
      </div>
      <p class="card-location"><i class="fa-solid fa-location-dot"></i><span><?= e($biz->address) ?></span></p>
    </div>
    <div class="card-footer" style="flex-wrap:wrap;gap:8px;">
      <?= $colSelectHtml($entry) ?>
      <a href="/businesses/<?= $bid ?>" class="btn-view">View <i class="fa-solid fa-arrow-right"></i></a>
    </div>
  </div>
<?php };

$renderSavedEvent = function (array $entry) use ($colSelectHtml): void {
    $ev      = $entry['item'];
    $eid     = (int) $ev->id;
    $colAttr = $entry['collection_id'] !== null ? (string) ((int) $entry['collection_id']) : 'none';
    $day     = !empty($ev->event_date) ? date('d', strtotime($ev->event_date)) : '--';
    $mon     = !empty($ev->event_date) ? date('M', strtotime($ev->event_date)) : '';
    $banner  = $ev->banner ?: '/img/placeholder-event.svg';
?>
  <div class="event-card featured saved-item-card" data-saved-type="event" data-saved-id="<?= $eid ?>" data-saved-row-id="<?= (int) $entry['saved_id'] ?>" data-collection-id="<?= $colAttr ?>">
    <div class="event-card-thumb">
      <img src="<?= e($banner) ?>" alt="<?= e($ev->title) ?>" />
      <span class="event-date-badge"><span class="badge-day"><?= e($day) ?></span><span class="badge-month"><?= e($mon) ?></span></span>
      <span class="event-category-badge"><?= e($ev->categoryLabel()) ?></span>
      <button type="button" class="card-save-btn js-bookmark-btn saved is-saved" data-item-type="event" data-item-id="<?= $eid ?>" aria-pressed="true" title="Manage or remove bookmark">
        <i class="fa-solid fa-bookmark"></i>
      </button>
    </div>
    <div class="event-card-body">
      <h3 class="event-title"><?= e($ev->title) ?></h3>
      <div class="event-meta-row">
        <span><i class="fa-regular fa-clock"></i> <?= e($ev->formattedTime()) ?></span>
        <span><i class="fa-solid fa-location-dot"></i> <?= e($ev->displayLocation()) ?></span>
      </div>
      <div class="event-footer" style="flex-wrap:wrap;gap:8px;">
        <?= $colSelectHtml($entry) ?>
        <a href="/events?event=<?= $eid ?>" class="saved-card-cta">View <i class="fa-solid fa-arrow-right"></i></a>
      </div>
    </div>
  </div>
<?php };

$renderSavedStore = function (array $entry) use ($colSelectHtml): void {
    $si      = $entry['item'];
    $sid     = (int) $si->id;
    $colAttr = $entry['collection_id'] !== null ? (string) ((int) $entry['collection_id']) : 'none';
?>
  <div class="saved-post-card saved-item-card" data-saved-type="store" data-saved-id="<?= $sid ?>" data-saved-row-id="<?= (int) $entry['saved_id'] ?>" data-collection-id="<?= $colAttr ?>">
    <div style="position:relative;height:148px;border-radius:12px;overflow:hidden;background:var(--surface-2);">
      <img src="<?= e($si->primaryImage()) ?>" alt="<?= e($si->title) ?>" style="width:100%;height:100%;object-fit:cover;display:block;" />
      <button type="button" class="card-save-btn js-bookmark-btn saved is-saved" data-item-type="store" data-item-id="<?= $sid ?>" aria-pressed="true" title="Manage or remove bookmark" style="position:absolute;top:10px;right:10px;">
        <i class="fa-solid fa-bookmark"></i>
      </button>
    </div>
    <div style="font-weight:800;color:var(--accent);font-size:16px;"><?= e($si->formattedPrice()) ?></div>
    <div style="font-weight:700;color:var(--text-1);"><?= e($si->title) ?></div>
    <div style="font-size:12px;color:var(--text-3);"><i class="fa-solid fa-location-dot" style="color:var(--accent);"></i> <?= e($si->location) ?></div>
    <div class="saved-post-footer">
      <?= $colSelectHtml($entry) ?>
      <a href="/store/<?= $sid ?>" class="saved-card-cta">View <i class="fa-solid fa-arrow-right"></i></a>
    </div>
  </div>
<?php };
?>

<div class="saved-content">
  <div class="saved-page-header">
    <div class="saved-page-title">
      <h1><i class="fa-solid fa-bookmark"></i> Saved Items</h1>
      <p>Organize your bookmarked posts, businesses, events, and Store listings into custom folders.</p>
    </div>
    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
      <button type="button" id="openNewColBtn" class="btn-primary" style="display:inline-flex;align-items:center;gap:7px;padding:8px 16px;border-radius:999px;font-size:13px;">
        <i class="fa-solid fa-folder-plus"></i> New Folder
      </button>
      <span class="saved-total-badge" id="savedTotalBadge"><?= $totalSaved ?> item<?= $totalSaved === 1 ? '' : 's' ?></span>
    </div>
  </div>

  <!-- Custom Collections Strip (completely separate class from .saved-tab-btn!) -->
  <div class="saved-col-strip" id="collectionsBar">
    <button type="button" class="col-chip active js-col-filter" data-col-id="all">
      <i class="fa-solid fa-layer-group"></i> All Collections
    </button>
    <button type="button" class="col-chip js-col-filter" data-col-id="none">
      <i class="fa-regular fa-folder-open"></i> Uncategorized
    </button>
    <?php foreach ($collections as $col): ?>
      <div class="col-chip-wrap" data-col-id="<?= (int) $col['id'] ?>">
        <button type="button" class="col-chip js-col-filter" data-col-id="<?= (int) $col['id'] ?>">
          <i class="fa-solid <?= e($col['icon'] ?: 'fa-folder') ?>" style="color:<?= e($col['color'] ?: '#26a65b') ?>;"></i>
          <span><?= e($col['name']) ?></span>
        </button>
        <button type="button" class="js-del-col" data-col-id="<?= (int) $col['id'] ?>" title="Delete folder" style="border:none;background:transparent;color:var(--text-3);cursor:pointer;font-size:11px;padding:2px 4px;"><i class="fa-solid fa-xmark"></i></button>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Type Filter Tabs -->
  <div class="saved-tabs">
    <button type="button" class="saved-tab-btn active" data-tab="all" id="tab-btn-all">
      All <span class="saved-tab-count" id="count-all"><?= $totalSaved ?></span>
    </button>
    <button type="button" class="saved-tab-btn" data-tab="posts" id="tab-btn-posts">
      <i class="fa-solid fa-newspaper"></i> Posts
      <span class="saved-tab-count" id="count-posts"><?= count($savedPosts) ?></span>
    </button>
    <button type="button" class="saved-tab-btn" data-tab="businesses" id="tab-btn-businesses">
      <i class="fa-solid fa-store"></i> Businesses
      <span class="saved-tab-count" id="count-businesses"><?= count($savedBusinesses) ?></span>
    </button>
    <button type="button" class="saved-tab-btn" data-tab="events" id="tab-btn-events">
      <i class="fa-solid fa-calendar-days"></i> Events
      <span class="saved-tab-count" id="count-events"><?= count($savedEvents) ?></span>
    </button>
    <button type="button" class="saved-tab-btn" data-tab="store" id="tab-btn-store">
      <i class="fa-solid fa-bag-shopping"></i> Store
      <span class="saved-tab-count" id="count-store"><?= count($savedStore) ?></span>
    </button>
  </div>

  <!-- ALL TAB -->
  <section id="tab-all" class="saved-pane active">
    <?php if ($totalSaved === 0): ?>
      <div class="saved-empty-box">
        <i class="fa-regular fa-bookmark"></i>
        <h3>No saved items yet</h3>
        <p>Tap the bookmark icon on any post, business, event, or Store listing to save it here.</p>
        <div class="saved-empty-actions">
          <a href="/home" class="saved-card-cta"><i class="fa-solid fa-home"></i> Browse Feed</a>
          <a href="/businesses" class="saved-card-cta"><i class="fa-solid fa-store"></i> Businesses</a>
          <a href="/store" class="saved-card-cta"><i class="fa-solid fa-bag-shopping"></i> Store</a>
        </div>
      </div>
    <?php else: ?>
      <?php if (!empty($savedPosts)): ?>
        <div class="saved-section-head" data-section-type="post">
          <div class="saved-section-label"><i class="fa-solid fa-newspaper"></i> Saved Posts</div>
          <span class="saved-section-pill" data-section-count="post"><?= count($savedPosts) ?></span>
        </div>
        <div class="saved-posts-grid" data-list-scope="all" data-list-type="post">
          <?php foreach ($savedPosts as $entry) { $renderSavedPost($entry); } ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($savedBusinesses)): ?>
        <div class="saved-section-head" data-section-type="business">
          <div class="saved-section-label"><i class="fa-solid fa-store"></i> Saved Businesses</div>
          <span class="saved-section-pill" data-section-count="business"><?= count($savedBusinesses) ?></span>
        </div>
        <div class="saved-cards-grid" data-list-scope="all" data-list-type="business">
          <?php foreach ($savedBusinesses as $entry) { $renderSavedBusiness($entry); } ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($savedEvents)): ?>
        <div class="saved-section-head" data-section-type="event">
          <div class="saved-section-label"><i class="fa-solid fa-calendar-days"></i> Saved Events</div>
          <span class="saved-section-pill" data-section-count="event"><?= count($savedEvents) ?></span>
        </div>
        <div class="saved-cards-grid" data-list-scope="all" data-list-type="event">
          <?php foreach ($savedEvents as $entry) { $renderSavedEvent($entry); } ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($savedStore)): ?>
        <div class="saved-section-head" data-section-type="store">
          <div class="saved-section-label"><i class="fa-solid fa-bag-shopping"></i> Saved Store Listings</div>
          <span class="saved-section-pill" data-section-count="store"><?= count($savedStore) ?></span>
        </div>
        <div class="saved-cards-grid" data-list-scope="all" data-list-type="store">
          <?php foreach ($savedStore as $entry) { $renderSavedStore($entry); } ?>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </section>

  <!-- POSTS TAB -->
  <section id="tab-posts" class="saved-pane">
    <?php if (!empty($savedPosts)): ?>
      <div class="saved-posts-grid" data-list-scope="tab" data-list-type="post">
        <?php foreach ($savedPosts as $entry) { $renderSavedPost($entry); } ?>
      </div>
    <?php else: ?>
      <div class="saved-empty-box"><i class="fa-regular fa-newspaper"></i><h3>No saved posts yet</h3><p>Bookmark posts from your community feed to revisit them here.</p><a href="/home" class="saved-card-cta">Go to Feed</a></div>
    <?php endif; ?>
  </section>

  <!-- BUSINESSES TAB -->
  <section id="tab-businesses" class="saved-pane">
    <?php if (!empty($savedBusinesses)): ?>
      <div class="saved-cards-grid" data-list-scope="tab" data-list-type="business">
        <?php foreach ($savedBusinesses as $entry) { $renderSavedBusiness($entry); } ?>
      </div>
    <?php else: ?>
      <div class="saved-empty-box"><i class="fa-solid fa-store"></i><h3>No saved businesses yet</h3><p>Save your favorite neighborhood shops and services.</p><a href="/businesses" class="saved-card-cta">Browse Businesses</a></div>
    <?php endif; ?>
  </section>

  <!-- EVENTS TAB -->
  <section id="tab-events" class="saved-pane">
    <?php if (!empty($savedEvents)): ?>
      <div class="saved-cards-grid" data-list-scope="tab" data-list-type="event">
        <?php foreach ($savedEvents as $entry) { $renderSavedEvent($entry); } ?>
      </div>
    <?php else: ?>
      <div class="saved-empty-box"><i class="fa-regular fa-calendar-days"></i><h3>No saved events yet</h3><p>Bookmark upcoming neighborhood events so you never miss out.</p><a href="/events" class="saved-card-cta">Browse Events</a></div>
    <?php endif; ?>
  </section>

  <!-- STORE TAB -->
  <section id="tab-store" class="saved-pane">
    <?php if (!empty($savedStore)): ?>
      <div class="saved-cards-grid" data-list-scope="tab" data-list-type="store">
        <?php foreach ($savedStore as $entry) { $renderSavedStore($entry); } ?>
      </div>
    <?php else: ?>
      <div class="saved-empty-box"><i class="fa-solid fa-bag-shopping"></i><h3>No saved Store items yet</h3><p>Bookmark items for sale, swap, or free from the Vicinity Store.</p><a href="/store" class="saved-card-cta">Browse Store</a></div>
    <?php endif; ?>
  </section>
</div>

<!-- Create Collection Modal -->
<div id="newColModal" style="position:fixed;inset:0;z-index:1250;background:rgba(15,23,42,.52);backdrop-filter:blur(3px);display:none;align-items:center;justify-content:center;padding:16px;">
  <div style="width:100%;max-width:420px;background:var(--surface);border:1px solid var(--border);border-radius:var(--r-xl);padding:22px;box-shadow:var(--shadow-xl);">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
      <h3 style="margin:0;color:var(--text-1);"><i class="fa-solid fa-folder-plus" style="color:var(--accent);margin-right:6px;"></i>New Folder</h3>
      <button type="button" id="closeNewColBtn" style="width:30px;height:30px;border-radius:50%;border:1px solid var(--border);background:var(--surface-2);color:var(--text-1);cursor:pointer;"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <form id="newColForm">
      <input type="text" id="newColName" maxlength="80" placeholder="e.g., Weekend Spots, Trusted Artisans" required style="width:100%;padding:10px 12px;border-radius:var(--r-md);border:1.5px solid var(--border);background:var(--surface-2);color:var(--text-1);font-family:inherit;margin-bottom:10px;" />
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px;">
        <select id="newColIcon" style="padding:8px 10px;border-radius:var(--r-md);border:1.5px solid var(--border);background:var(--surface-2);color:var(--text-1);">
          <option value="fa-folder">Folder</option>
          <option value="fa-star">Star</option>
          <option value="fa-heart">Heart</option>
          <option value="fa-utensils">Food</option>
          <option value="fa-wrench">Artisans</option>
          <option value="fa-calendar-check">Events</option>
          <option value="fa-bag-shopping">Store</option>
        </select>
        <input type="color" id="newColColor" value="#26a65b" style="width:100%;height:38px;border:1.5px solid var(--border);border-radius:var(--r-md);background:var(--surface-2);padding:2px;" />
      </div>
      <div id="newColErr" style="color:var(--danger);font-size:12px;margin-bottom:8px;display:none;"></div>
      <button type="submit" class="btn-primary" style="width:100%;padding:10px;border-radius:999px;">Create Folder</button>
    </form>
  </div>
</div>

<?php $this->section('scripts'); ?>
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const colCsrf = "<?= csrf_token() ?>";
    let activeColId = "all";

    const tabBtns = document.querySelectorAll(".saved-tab-btn");
    const panes = document.querySelectorAll(".saved-pane");
    tabBtns.forEach(btn => {
      btn.addEventListener("click", () => {
        const target = btn.getAttribute("data-tab");
        if (!target) return;
        tabBtns.forEach(b => b.classList.remove("active"));
        btn.classList.add("active");
        panes.forEach(p => p.classList.toggle("active", p.id === `tab-${target}`));
        applyCollectionFilter();
      });
    });

    function applyCollectionFilter() {
      document.querySelectorAll(".saved-item-card").forEach(card => {
        const cid = card.dataset.collectionId || "none";
        const show = activeColId === "all"
          || (activeColId === "none" ? (cid === "none" || cid === "") : String(cid) === String(activeColId));
        card.style.display = show ? "" : "none";
      });

      // Hide section headings in All tab if no visible cards remain for that type
      ["post", "business", "event", "store"].forEach(t => {
        const list = document.querySelector(`#tab-all [data-list-scope="all"][data-list-type="${t}"]`);
        const head = document.querySelector(`#tab-all .saved-section-head[data-section-type="${t}"]`);
        const pill = document.querySelector(`#tab-all [data-section-count="${t}"]`);
        if (!list) return;
        const vis = Array.from(list.querySelectorAll(".saved-item-card")).filter(c => c.style.display !== "none").length;
        if (pill) pill.textContent = vis;
        if (head) head.style.display = vis > 0 ? "" : "none";
        list.style.display = vis > 0 ? "" : "none";
      });
    }

    document.querySelectorAll(".js-col-filter").forEach(btn => {
      btn.addEventListener("click", () => {
        activeColId = btn.dataset.colId || "all";
        document.querySelectorAll(".js-col-filter").forEach(b => b.classList.remove("active"));
        document.querySelectorAll(".col-chip-wrap").forEach(w => w.classList.remove("is-active"));
        btn.classList.add("active");
        const wrap = btn.closest(".col-chip-wrap");
        if (wrap) wrap.classList.add("is-active");
        applyCollectionFilter();
      });
    });

    const modal = document.getElementById("newColModal");
    document.getElementById("openNewColBtn")?.addEventListener("click", () => { if (modal) modal.style.display = "flex"; });
    document.getElementById("closeNewColBtn")?.addEventListener("click", () => { if (modal) modal.style.display = "none"; });
    modal?.addEventListener("click", (e) => { if (e.target === modal) modal.style.display = "none"; });

    document.getElementById("newColForm")?.addEventListener("submit", async (e) => {
      e.preventDefault();
      const err = document.getElementById("newColErr");
      err.style.display = "none";
      const res = await fetch("/api/saved/collections", {
        method: "POST", credentials: "same-origin",
        headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": colCsrf },
        body: JSON.stringify({
          _csrf_token: colCsrf,
          name: document.getElementById("newColName").value.trim(),
          icon: document.getElementById("newColIcon").value,
          color: document.getElementById("newColColor").value
        })
      });
      const data = await res.json();
      if (!res.ok || !data.ok) {
        err.textContent = data.error || "Could not create folder.";
        err.style.display = "block";
        return;
      }
      window.location.reload();
    });

    document.querySelectorAll(".js-del-col").forEach(btn => {
      btn.addEventListener("click", async () => {
        if (!confirm("Delete this folder? Saved items will move to Uncategorized.")) return;
        const res = await fetch(`/api/saved/collections/${btn.dataset.colId}/delete`, {
          method: "POST", credentials: "same-origin",
          headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": colCsrf },
          body: JSON.stringify({ _csrf_token: colCsrf })
        });
        if (res.ok) window.location.reload();
      });
    });

    document.addEventListener("change", async (e) => {
      const sel = e.target.closest(".js-assign-col");
      if (!sel) return;
      const savedId = Number(sel.dataset.savedRowId);
      const colId = sel.value ? Number(sel.value) : null;
      const res = await fetch("/api/saved/assign", {
        method: "POST", credentials: "same-origin",
        headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": colCsrf },
        body: JSON.stringify({ _csrf_token: colCsrf, saved_id: savedId, collection_id: colId })
      });
      if (res.ok) {
        const nextVal = colId ? String(colId) : "none";
        document.querySelectorAll(`.saved-item-card[data-saved-row-id="${savedId}"]`).forEach(card => {
          card.dataset.collectionId = nextVal;
          const s = card.querySelector(".js-assign-col");
          if (s && s !== sel) s.value = colId ? String(colId) : "";
        });
        applyCollectionFilter();
      }
    });

    document.addEventListener("vicinity:bookmark-changed", (e) => {
      const detail = e.detail || {};
      if (detail.saved) return;
      document.querySelectorAll(`.saved-item-card[data-saved-type="${detail.itemType}"][data-saved-id="${detail.itemId}"]`).forEach(item => {
        item.style.opacity = "0";
        item.style.transform = "scale(0.96)";
        item.style.transition = "opacity .2s ease, transform .2s ease";
        setTimeout(() => {
          item.remove();
          const posts = document.querySelectorAll('#tab-posts .saved-item-card').length;
          const biz = document.querySelectorAll('#tab-businesses .saved-item-card').length;
          const ev = document.querySelectorAll('#tab-events .saved-item-card').length;
          const st = document.querySelectorAll('#tab-store .saved-item-card').length;
          const tot = posts + biz + ev + st;
          document.getElementById("count-all").textContent = tot;
          document.getElementById("count-posts").textContent = posts;
          document.getElementById("count-businesses").textContent = biz;
          document.getElementById("count-events").textContent = ev;
          document.getElementById("count-store").textContent = st;
          document.getElementById("savedTotalBadge").textContent = `${tot} item${tot === 1 ? "" : "s"}`;
          applyCollectionFilter();
        }, 210);
      });
    });

    applyCollectionFilter();
  });
</script>
<?php $this->endSection(); ?>
