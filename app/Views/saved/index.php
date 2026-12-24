<?php $this->extend('layouts.main'); ?>

<?php $this->section('container_class'); ?>saved-container<?php $this->endSection(); ?>

<?php $this->section('styles'); ?>
<style>
  .saved-content {
    max-width: 1080px;
    margin: 0 auto;
    padding: 24px 20px;
  }

  .saved-section-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin: 26px 0 14px;
  }

  .saved-section-head .saved-section-label {
    margin: 0;
  }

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

  @media (max-width: 1050px) {
    .saved-cards-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (max-width: 640px) {
    .saved-cards-grid {
      grid-template-columns: 1fr;
    }
  }

  /* Rich Saved Post Cards */
  .saved-posts-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 12px;
  }

  @media (max-width: 780px) {
    .saved-posts-grid {
      grid-template-columns: 1fr;
    }
  }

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

  .saved-post-card:hover {
    border-color: var(--accent);
    box-shadow: var(--shadow-md);
    transform: translateY(-2px);
  }

  .saved-post-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
  }

  .saved-post-author {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
  }

  .saved-post-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--accent), var(--accent-dark));
    color: #fff;
    font-size: 13px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }

  .saved-post-author-info {
    min-width: 0;
  }

  .saved-post-author-name {
    font-size: 14.5px;
    font-weight: 700;
    color: var(--text-1);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
  }

  .saved-post-meta {
    font-size: 12px;
    color: var(--text-3);
    margin: 2px 0 0;
  }

  .saved-post-body {
    font-size: 13.8px;
    line-height: 1.55;
    color: var(--text-2);
    margin: 0;
    display: -webkit-box;
    -webkit-line-clamp: 4;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  .saved-post-media {
    border-radius: var(--r-lg);
    overflow: hidden;
    max-height: 180px;
    border: 1px solid var(--border-light);
  }

  .saved-post-media img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    display: block;
  }

  .saved-post-footer {
    margin-top: auto;
    padding-top: 12px;
    border-top: 1px solid var(--border-light);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
  }

  .saved-post-stats {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 12.5px;
    color: var(--text-3);
    font-weight: 500;
  }

  .saved-post-stats span {
    display: inline-flex;
    align-items: center;
    gap: 5px;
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

  .saved-card-cta:hover {
    background: var(--accent);
    color: #fff;
  }

  .saved-empty-box {
    background: var(--surface);
    border: 1.5px dashed var(--border);
    border-radius: var(--r-xl);
    padding: 3rem 1.5rem;
    text-align: center;
    color: var(--text-3);
  }

  .saved-empty-box i {
    font-size: 2.2rem;
    color: var(--accent);
    opacity: 0.7;
    margin-bottom: .75rem;
    display: block;
  }

  .saved-empty-box h3 {
    margin: 0 0 .4rem;
    color: var(--text-1);
    font-size: 1.1rem;
  }

  .saved-empty-box p {
    margin: 0 auto 1.25rem;
    max-width: 400px;
    font-size: .92rem;
    color: var(--text-2);
    line-height: 1.5;
  }

  .saved-empty-actions {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    flex-wrap: wrap;
  }
</style>
<?php $this->endSection(); ?>

<?php
$savedPosts      = $savedPosts ?? [];
$savedBusinesses = $savedBusinesses ?? [];
$savedEvents     = $savedEvents ?? [];
$totalSaved      = (int) ($totalSaved ?? (count($savedPosts) + count($savedBusinesses) + count($savedEvents)));
?>

<div class="saved-content">

  <!-- Page Header -->
  <div class="saved-page-header">
    <div class="saved-page-title">
      <h1><i class="fa-solid fa-bookmark"></i> Saved Items</h1>
      <p>All your bookmarked posts, businesses, and events in one place.</p>
    </div>
    <span class="saved-total-badge" id="savedTotalBadge"><?= $totalSaved ?> item<?= $totalSaved === 1 ? '' : 's' ?></span>
  </div>

  <!-- Filter Tabs -->
  <div class="saved-tabs">
    <button class="saved-tab-btn active" data-tab="all" id="tab-btn-all">
      All <span class="saved-tab-count" id="count-all"><?= $totalSaved ?></span>
    </button>
    <button class="saved-tab-btn" data-tab="posts" id="tab-btn-posts">
      <i class="fa-solid fa-newspaper"></i> Posts
      <span class="saved-tab-count" id="count-posts"><?= count($savedPosts) ?></span>
    </button>
    <button class="saved-tab-btn" data-tab="businesses" id="tab-btn-businesses">
      <i class="fa-solid fa-store"></i> Businesses
      <span class="saved-tab-count" id="count-businesses"><?= count($savedBusinesses) ?></span>
    </button>
    <button class="saved-tab-btn" data-tab="events" id="tab-btn-events">
      <i class="fa-solid fa-calendar-days"></i> Events
      <span class="saved-tab-count" id="count-events"><?= count($savedEvents) ?></span>
    </button>
  </div>

  <?php
  $renderSavedPost = function (array $entry): void {
    $post    = $entry['item'];
    $pid     = (int) $post->id;
    $isAnon  = ((int) ($post->is_anonymous ?? 0)) === 1;
    $author  = $post->user();
    $name    = $isAnon ? 'Anonymous Neighbor' : ($author->name ?? 'Community Member');
    $init    = $isAnon ? '?' : strtoupper(substr($name, 0, 2));
    $comm    = (!$isAnon && $author) ? $author->communityLabel() : '';
    $group   = $post->feed === 'group' ? $post->community() : null;
    $viewUrl = $post->feed === 'group' ? "/community?post={$pid}#feed" : "/home?post={$pid}";
  ?>
    <article class="saved-post-card saved-item-card" data-saved-type="post" data-saved-id="<?= $pid ?>">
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
        <button type="button"
          class="btn-unsave js-bookmark-btn saved is-saved"
          data-item-type="post"
          data-item-id="<?= $pid ?>"
          aria-pressed="true"
          title="Remove bookmark"
          aria-label="Remove bookmark">
          <i class="fa-solid fa-bookmark"></i>
        </button>
      </div>

      <?php if (!empty($post->title)): ?>
        <p style="margin:0 0 6px;font-weight:700;font-size:15px;color:var(--text-1);"><?= e($post->title) ?></p>
      <?php endif; ?>
      <p class="saved-post-body"><?= nl2br(e((string) $post->content)) ?></p>

      <?php if (!empty($post->media_url)): ?>
        <div class="saved-post-media">
          <img src="<?= e($post->media_url) ?>" alt="Post media" />
        </div>
      <?php endif; ?>
      <?php if (!empty($post->video_url)): ?>
        <div class="saved-post-media" style="background:#000;">
          <video src="<?= e($post->video_url) ?>" controls preload="metadata" style="width:100%;max-height:260px;display:block;"></video>
        </div>
      <?php endif; ?>
      <?php if (!empty($post->document_url)): ?>
        <a class="post-doc-link" href="<?= e($post->document_url) ?>" target="_blank" rel="noopener noreferrer" download>
          <div class="post-doc-info">
            <div class="post-doc-icon"><i class="fa-solid fa-file-lines"></i></div>
            <div style="min-width:0;">
              <div class="post-doc-name"><?= e($post->document_name ?: basename((string) $post->document_url)) ?></div>
              <div class="post-doc-sub">Attached document</div>
            </div>
          </div>
          <i class="fa-solid fa-download" style="color:var(--accent);"></i>
        </a>
      <?php endif; ?>

      <div class="saved-post-footer">
        <div class="saved-post-stats">
          <span><i class="fa-regular fa-thumbs-up"></i> <?= (int) ($post->likes_count ?? 0) ?></span>
          <span><i class="fa-regular fa-comment"></i> <?= (int) ($post->comments_count ?? 0) ?></span>
          <span>&bull; Saved <?= date('M j', strtotime($entry['created_at'])) ?></span>
        </div>
        <a href="<?= e($viewUrl) ?>" class="saved-card-cta">
          View Post <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>
    </article>
  <?php
  };

  $renderSavedBusiness = function (array $entry): void {
    $biz   = $entry['item'];
    $bid   = (int) $biz->id;
    $thumb = $biz->cover_image ?: $biz->image ?: '/img/placeholder-cover.svg';
  ?>
    <div class="business-card saved-item-card" data-saved-type="business" data-saved-id="<?= $bid ?>">
      <div class="card-thumb">
        <img src="<?= e($thumb) ?>" alt="<?= e($biz->name) ?>" />
        <span class="card-badge"><i class="fa-solid fa-shop"></i> <?= e($biz->category) ?></span>
        <span class="card-status"><i class="fa-solid fa-circle"></i> <?= e($biz->status ?? 'Open Now') ?></span>
        <button type="button"
          class="card-save-btn js-bookmark-btn saved is-saved"
          data-item-type="business"
          data-item-id="<?= $bid ?>"
          aria-pressed="true"
          title="Remove bookmark"
          aria-label="Remove bookmark">
          <i class="fa-solid fa-bookmark"></i>
        </button>
      </div>
      <div class="card-body">
        <h3 class="card-title">
          <span><?= e($biz->name) ?></span>
          <i class="fa-solid fa-circle-check verified-badge" title="Verified Local Business"></i>
        </h3>
        <div class="card-rating">
          <i class="fa-solid fa-star"></i>
          <span><strong><?= number_format((float) ($biz->rating ?? 5.0), 1) ?></strong> (<?= (int) ($biz->reviews_count ?? 0) ?> reviews)</span>
        </div>
        <p class="card-location">
          <i class="fa-solid fa-location-dot"></i>
          <span><?= e($biz->address) ?></span>
        </p>
        <p class="card-desc">
          <?= e($biz->description ?? 'Connect with verified local businesses and services right here in your neighborhood.') ?>
        </p>
      </div>
      <div class="card-footer">
        <span class="card-price-range"><?= e($biz->price_range ?? '₦₦ • Moderate') ?></span>
        <a href="/businesses/<?= $bid ?>" class="btn-view">
          View Business <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>
    </div>
  <?php
  };

  $renderSavedEvent = function (array $entry): void {
    $ev     = $entry['item'];
    $eid    = (int) $ev->id;
    $day    = !empty($ev->event_date) ? date('d', strtotime($ev->event_date)) : '--';
    $mon    = !empty($ev->event_date) ? date('M', strtotime($ev->event_date)) : '';
    $banner = $ev->banner ?: '/img/placeholder-event.svg';
  ?>
    <div class="event-card featured saved-item-card" data-saved-type="event" data-saved-id="<?= $eid ?>">
      <div class="event-card-thumb">
        <img src="<?= e($banner) ?>" alt="<?= e($ev->title) ?>" />
        <span class="event-date-badge">
          <span class="badge-day"><?= e($day) ?></span>
          <span class="badge-month"><?= e($mon) ?></span>
        </span>
        <span class="event-category-badge"><?= e($ev->categoryLabel()) ?></span>
        <button type="button"
          class="card-save-btn js-bookmark-btn saved is-saved"
          data-item-type="event"
          data-item-id="<?= $eid ?>"
          aria-pressed="true"
          title="Remove bookmark"
          aria-label="Remove bookmark">
          <i class="fa-solid fa-bookmark"></i>
        </button>
      </div>
      <div class="event-card-body">
        <h3 class="event-title"><?= e($ev->title) ?></h3>
        <div class="event-meta-row">
          <span><i class="fa-regular fa-clock"></i> <?= e($ev->formattedTime()) ?></span>
          <span><i class="fa-solid fa-location-dot"></i> <?= e($ev->displayLocation()) ?></span>
        </div>
        <p class="event-desc">
          <?= e($ev->description ?? 'Join your neighbors for this community event.') ?>
        </p>
        <div class="event-footer">
          <div class="event-attendees">
            <span class="attendee-count"><?= (int) ($ev->attendees_count ?? 1) ?> going</span>
          </div>
          <a href="/events?event=<?= $eid ?>" class="saved-card-cta">
            View Event <i class="fa-solid fa-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>
  <?php
  };
  ?>

  <!-- ─── ALL TAB ─── -->
  <section id="tab-all" class="saved-pane active">
    <?php if ($totalSaved === 0): ?>
      <div class="saved-empty-box">
        <i class="fa-regular fa-bookmark"></i>
        <h3>No saved items yet</h3>
        <p>Tap the bookmark icon on any post, business, or event to save it here for quick access.</p>
        <div class="saved-empty-actions">
          <a href="/home" class="saved-card-cta"><i class="fa-solid fa-home"></i> Browse Feed</a>
          <a href="/businesses" class="saved-card-cta"><i class="fa-solid fa-store"></i> Explore Businesses</a>
          <a href="/events" class="saved-card-cta"><i class="fa-solid fa-calendar-days"></i> Upcoming Events</a>
        </div>
      </div>
    <?php else: ?>
      <?php if (!empty($savedPosts)): ?>
        <div class="saved-section-head" data-section-type="post">
          <div class="saved-section-label"><i class="fa-solid fa-newspaper"></i> Saved Posts</div>
          <span class="saved-section-pill" data-section-count="post"><?= count($savedPosts) ?></span>
        </div>
        <div class="saved-posts-grid" data-list-scope="all" data-list-type="post">
          <?php foreach ($savedPosts as $entry) {
            $renderSavedPost($entry);
          } ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($savedBusinesses)): ?>
        <div class="saved-section-head" data-section-type="business">
          <div class="saved-section-label"><i class="fa-solid fa-store"></i> Saved Businesses</div>
          <span class="saved-section-pill" data-section-count="business"><?= count($savedBusinesses) ?></span>
        </div>
        <div class="saved-cards-grid" data-list-scope="all" data-list-type="business">
          <?php foreach ($savedBusinesses as $entry) {
            $renderSavedBusiness($entry);
          } ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($savedEvents)): ?>
        <div class="saved-section-head" data-section-type="event">
          <div class="saved-section-label"><i class="fa-solid fa-calendar-days"></i> Saved Events</div>
          <span class="saved-section-pill" data-section-count="event"><?= count($savedEvents) ?></span>
        </div>
        <div class="saved-cards-grid" data-list-scope="all" data-list-type="event">
          <?php foreach ($savedEvents as $entry) {
            $renderSavedEvent($entry);
          } ?>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </section>

  <!-- ─── POSTS TAB ─── -->
  <section id="tab-posts" class="saved-pane">
    <?php if (!empty($savedPosts)): ?>
      <div class="saved-posts-grid" data-list-scope="tab" data-list-type="post">
        <?php foreach ($savedPosts as $entry) {
          $renderSavedPost($entry);
        } ?>
      </div>
    <?php else: ?>
      <div class="saved-empty-box">
        <i class="fa-regular fa-newspaper"></i>
        <h3>No saved posts yet</h3>
        <p>Bookmark posts from your community or group feeds to revisit them here.</p>
        <div class="saved-empty-actions">
          <a href="/home" class="saved-card-cta"><i class="fa-solid fa-home"></i> Go to Feed</a>
        </div>
      </div>
    <?php endif; ?>
  </section>

  <!-- ─── BUSINESSES TAB ─── -->
  <section id="tab-businesses" class="saved-pane">
    <?php if (!empty($savedBusinesses)): ?>
      <div class="saved-cards-grid" data-list-scope="tab" data-list-type="business">
        <?php foreach ($savedBusinesses as $entry) {
          $renderSavedBusiness($entry);
        } ?>
      </div>
    <?php else: ?>
      <div class="saved-empty-box">
        <i class="fa-solid fa-store"></i>
        <h3>No saved businesses yet</h3>
        <p>Save your favorite neighborhood shops, cafes, and services for quick access.</p>
        <div class="saved-empty-actions">
          <a href="/businesses" class="saved-card-cta"><i class="fa-solid fa-store"></i> Browse Businesses</a>
        </div>
      </div>
    <?php endif; ?>
  </section>

  <!-- ─── EVENTS TAB ─── -->
  <section id="tab-events" class="saved-pane">
    <?php if (!empty($savedEvents)): ?>
      <div class="saved-cards-grid" data-list-scope="tab" data-list-type="event">
        <?php foreach ($savedEvents as $entry) {
          $renderSavedEvent($entry);
        } ?>
      </div>
    <?php else: ?>
      <div class="saved-empty-box">
        <i class="fa-regular fa-calendar-days"></i>
        <h3>No saved events yet</h3>
        <p>Bookmark upcoming neighborhood events so you never miss out.</p>
        <div class="saved-empty-actions">
          <a href="/events" class="saved-card-cta"><i class="fa-solid fa-calendar-days"></i> Browse Events</a>
        </div>
      </div>
    <?php endif; ?>
  </section>

</div>

<?php $this->section('scripts'); ?>
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const tabBtns = document.querySelectorAll(".saved-tab-btn");
    const panes = document.querySelectorAll(".saved-pane");

    tabBtns.forEach((btn) => {
      btn.addEventListener("click", () => {
        const target = btn.getAttribute("data-tab");

        tabBtns.forEach((b) => b.classList.remove("active"));
        btn.classList.add("active");

        panes.forEach((p) => {
          p.classList.toggle("active", p.id === `tab-${target}`);
        });
      });
    });

    function syncSavedCounts() {
      const postsCount = document.querySelectorAll('#tab-posts .saved-item-card').length;
      const bizCount = document.querySelectorAll('#tab-businesses .saved-item-card').length;
      const evCount = document.querySelectorAll('#tab-events .saved-item-card').length;
      const total = postsCount + bizCount + evCount;

      const totalBadge = document.getElementById("savedTotalBadge");
      if (totalBadge) totalBadge.textContent = `${total} item${total === 1 ? "" : "s"}`;

      const cAll = document.getElementById("count-all");
      const cPosts = document.getElementById("count-posts");
      const cBiz = document.getElementById("count-businesses");
      const cEv = document.getElementById("count-events");
      if (cAll) cAll.textContent = total;
      if (cPosts) cPosts.textContent = postsCount;
      if (cBiz) cBiz.textContent = bizCount;
      if (cEv) cEv.textContent = evCount;

      const countsByType = {
        post: postsCount,
        business: bizCount,
        event: evCount
      };
      ["post", "business", "event"].forEach((t) => {
        const list = document.querySelector(`#tab-all [data-list-scope="all"][data-list-type="${t}"]`);
        const head = document.querySelector(`#tab-all .saved-section-head[data-section-type="${t}"]`);
        const pill = document.querySelector(`#tab-all [data-section-count="${t}"]`);
        if (pill) pill.textContent = countsByType[t];
        if (list && list.querySelectorAll(".saved-item-card").length === 0) {
          list.remove();
          if (head) head.remove();
        }
      });

      const emptyMap = {
        posts: {
          icon: "fa-regular fa-newspaper",
          title: "No saved posts yet",
          text: "Bookmark posts from your community or group feeds to revisit them here.",
          href: "/home",
          btn: "Go to Feed"
        },
        businesses: {
          icon: "fa-solid fa-store",
          title: "No saved businesses yet",
          text: "Save your favorite neighborhood shops, cafes, and services for quick access.",
          href: "/businesses",
          btn: "Browse Businesses"
        },
        events: {
          icon: "fa-regular fa-calendar-days",
          title: "No saved events yet",
          text: "Bookmark upcoming neighborhood events so you never miss out.",
          href: "/events",
          btn: "Browse Events"
        }
      };

      Object.keys(emptyMap).forEach((tabKey) => {
        const pane = document.getElementById(`tab-${tabKey}`);
        if (pane && pane.querySelectorAll(".saved-item-card").length === 0 && !pane.querySelector(".saved-empty-box")) {
          const cfg = emptyMap[tabKey];
          pane.innerHTML = `
            <div class="saved-empty-box">
              <i class="${cfg.icon}"></i>
              <h3>${cfg.title}</h3>
              <p>${cfg.text}</p>
              <div class="saved-empty-actions">
                <a href="${cfg.href}" class="saved-card-cta">${cfg.btn}</a>
              </div>
            </div>
          `;
        }
      });

      if (total === 0) {
        const allTab = document.getElementById("tab-all");
        if (allTab && !allTab.querySelector(".saved-empty-box")) {
          allTab.innerHTML = `
            <div class="saved-empty-box">
              <i class="fa-regular fa-bookmark"></i>
              <h3>No saved items yet</h3>
              <p>Tap the bookmark icon on any post, business, or event to save it here for quick access.</p>
              <div class="saved-empty-actions">
                <a href="/home" class="saved-card-cta"><i class="fa-solid fa-home"></i> Browse Feed</a>
                <a href="/businesses" class="saved-card-cta"><i class="fa-solid fa-store"></i> Explore Businesses</a>
                <a href="/events" class="saved-card-cta"><i class="fa-solid fa-calendar-days"></i> Upcoming Events</a>
              </div>
            </div>
          `;
        }
      }
    }

    document.addEventListener("vicinity:bookmark-changed", (e) => {
      const detail = e.detail || {};
      if (detail.saved) return;

      const selector = `.saved-item-card[data-saved-type="${detail.itemType}"][data-saved-id="${detail.itemId}"]`;
      document.querySelectorAll(selector).forEach((item) => {
        item.style.opacity = "0";
        item.style.transform = "scale(0.96)";
        item.style.transition = "opacity .22s ease, transform .22s ease";
        setTimeout(() => {
          item.remove();
          syncSavedCounts();
        }, 230);
      });
    });
  });
</script>
<?php $this->endSection(); ?>