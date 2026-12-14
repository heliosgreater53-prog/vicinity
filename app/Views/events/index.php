<?php $this->extend('layouts.main'); ?>

<?php $this->section('container_class'); ?>events-container<?php $this->endSection(); ?>

        <?php
          $events              = $events ?? [];
          $featuredEvents      = $featuredEvents ?? [];
          $nextSevenDaysEvents = $nextSevenDaysEvents ?? [];
          $allWeekByDay        = $allWeekByDay ?? [];
          $totalGoing          = (int) ($totalGoing ?? 0);
          $today               = $today ?? date('Y-m-d');
          $tomorrow            = date('Y-m-d', strtotime('+1 day', strtotime($today)));
          $savedEventIds       = $savedEventIds ?? [];
          $sidebarUser         = auth()->user();
          $communityLabel      = $sidebarUser ? $sidebarUser->communityLabel() : 'your neighborhood';
          if ($communityLabel === 'No community set') {
              $communityLabel = 'your neighborhood';
          }
        ?>

        <div class="events-content">

          <!-- Hero Section -->
          <section class="events-hero">
            <div class="events-hero-left">
              <span class="hero-tag">
                <i class="fa-solid fa-calendar-star"></i> Community Events
              </span>
              <h1>What's Happening Around You</h1>
              <p>
                Discover local meetups, markets, sports days, and neighbourhood
                gatherings happening in <?= e($communityLabel) ?>.
              </p>
              <a href="/events/create" class="hero-btn">
                <i class="fa-solid fa-plus"></i> Create an Event
              </a>
            </div>
            <div class="events-hero-right">
              <div class="events-hero-stat">
                <span class="stat-num"><?= count($events) ?></span>
                <span class="stat-label">Upcoming Events</span>
              </div>
              <div class="events-hero-divider"></div>
              <div class="events-hero-stat">
                <span class="stat-num"><?= count($featuredEvents) ?></span>
                <span class="stat-label">Happening Soon</span>
              </div>
              <div class="events-hero-divider"></div>
              <div class="events-hero-stat">
                <span class="stat-num"><?= $totalGoing ?></span>
                <span class="stat-label">Community Members Going</span>
              </div>
            </div>
          </section>

          <!-- Tab Navigation -->
          <div class="events-tabs">
            <button class="events-tab-btn active" data-tab="upcoming">
              <i class="fa-solid fa-clock"></i> Upcoming Events
            </button>
            <button class="events-tab-btn" data-tab="all">
              <i class="fa-solid fa-calendar-days"></i> All Events (7 Days)
            </button>
          </div>

          <!-- ─── TAB 1: UPCOMING EVENTS ─── -->
          <section id="tab-upcoming" class="events-pane active">

            <!-- Happening Soon (1–3 days away, or closest upcoming) -->
            <div class="events-section-label">
              <i class="fa-solid fa-bolt"></i> Happening Soon
            </div>
            <div class="events-featured-grid">
              <?php if (!empty($featuredEvents)): ?>
                <?php foreach ($featuredEvents as $index => $e): ?>
                  <?php
                    $eid          = (int) $e->id;
                    $isEventSaved = isset($savedEventIds[$eid]);
                    $banner       = $e->banner ?: '/img/placeholder-event.svg';
                  ?>
                  <div class="event-card featured" id="event-<?= $eid ?>" data-event-id="<?= $eid ?>">
                    <div class="event-card-thumb">
                      <img src="<?= e($banner) ?>" alt="<?= e($e->title) ?>" />
                      <span class="event-date-badge">
                        <span class="badge-day"><?= !empty($e->event_date) ? date('d', strtotime($e->event_date)) : '--' ?></span>
                        <span class="badge-month"><?= !empty($e->event_date) ? date('M', strtotime($e->event_date)) : '' ?></span>
                      </span>
                      <span class="event-category-badge"><?= e($e->categoryLabel()) ?></span>
                      <button type="button"
                              class="card-save-btn js-bookmark-btn<?= $isEventSaved ? ' saved is-saved' : '' ?>"
                              data-item-type="event"
                              data-item-id="<?= $eid ?>"
                              aria-pressed="<?= $isEventSaved ? 'true' : 'false' ?>"
                              title="<?= $isEventSaved ? 'Saved' : 'Save Event' ?>"
                              aria-label="<?= $isEventSaved ? 'Remove bookmark' : 'Save Event' ?>">
                        <i class="<?= $isEventSaved ? 'fa-solid' : 'fa-regular' ?> fa-bookmark"></i>
                      </button>
                    </div>
                    <div class="event-card-body">
                      <h3 class="event-title"><?= e($e->title) ?></h3>
                      <div class="event-meta-row">
                        <span><i class="fa-regular fa-clock"></i> <?= date('D, M j', strtotime($e->event_date)) ?> &bull; <?= e($e->formattedTime()) ?></span>
                        <span><i class="fa-solid fa-location-dot"></i> <?= e($e->displayLocation()) ?></span>
                      </div>
                      <p class="event-desc">
                        <?= e($e->description ?? 'Join your neighbors for this community event.') ?>
                      </p>
                      <div class="event-footer">
                        <div class="event-attendees">
                          <div class="attendee-avatars">
                            <span class="attendee-dot" style="background:#36a036;"></span>
                            <span class="attendee-dot" style="background:#2b7a78;"></span>
                            <span class="attendee-dot" style="background:#e07a5f;"></span>
                          </div>
                          <span class="attendee-count">+<?= (int) ($e->attendees_count ?? 1) ?> going</span>
                        </div>
                        <button class="btn-attend">RSVP <i class="fa-solid fa-arrow-right"></i></button>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              <?php else: ?>
                <div style="grid-column:1/-1;background:var(--surface);border:1px solid var(--border-light);border-radius:var(--r-xl);padding:2.5rem 1.5rem;text-align:center;color:var(--text-3);">
                  <i class="fa-regular fa-calendar-xmark" style="font-size:2rem;color:var(--accent);opacity:0.75;margin-bottom:.6rem;display:block;"></i>
                  <h3 style="margin:0 0 .35rem;color:var(--text-1);font-size:1.05rem;">No upcoming events right now</h3>
                  <p style="margin:0 auto 1.1rem;max-width:380px;font-size:.9rem;color:var(--text-2);">Be the first to host a gathering, workshop, or community meetup.</p>
                  <a href="/events/create" class="hero-btn" style="display:inline-flex;align-items:center;gap:.5rem;text-decoration:none;">
                    <i class="fa-solid fa-plus"></i> Create an Event
                  </a>
                </div>
              <?php endif; ?>
            </div>

            <!-- Next 7 Days -->
            <div class="events-section-label" style="margin-top:25px;">
              <i class="fa-solid fa-calendar-week"></i> Next 7 Days
            </div>
            <div class="events-list">
              <?php if (!empty($nextSevenDaysEvents)): ?>
                <?php foreach ($nextSevenDaysEvents as $e): ?>
                  <?php
                    $eid          = (int) $e->id;
                    $isListSaved  = isset($savedEventIds[$eid]);
                  ?>
                  <div class="event-list-item" id="event-next-<?= $eid ?>" data-event-id="<?= $eid ?>">
                    <div class="event-list-date">
                      <span class="list-day"><?= !empty($e->event_date) ? date('d', strtotime($e->event_date)) : '--' ?></span>
                      <span class="list-month"><?= !empty($e->event_date) ? date('M', strtotime($e->event_date)) : '' ?></span>
                    </div>
                    <div class="event-list-info">
                      <h4><?= e($e->title) ?></h4>
                      <div class="event-list-meta">
                        <span><i class="fa-regular fa-clock"></i> <?= date('D', strtotime($e->event_date)) ?>, <?= e($e->formattedTime()) ?></span>
                        <span><i class="fa-solid fa-location-dot"></i> <?= e($e->displayLocation()) ?></span>
                      </div>
                      <span class="event-list-tag"><?= e($e->categoryLabel()) ?></span>
                    </div>
                    <div class="event-list-action" style="display:flex;align-items:center;gap:8px;">
                      <span class="event-list-going"><?= (int) ($e->attendees_count ?? 1) ?> going</span>
                      <button type="button"
                              class="btn-unsave js-bookmark-btn<?= $isListSaved ? ' saved is-saved' : '' ?>"
                              data-item-type="event"
                              data-item-id="<?= $eid ?>"
                              aria-pressed="<?= $isListSaved ? 'true' : 'false' ?>"
                              title="<?= $isListSaved ? 'Saved' : 'Save Event' ?>"
                              aria-label="<?= $isListSaved ? 'Remove bookmark' : 'Save Event' ?>">
                        <i class="<?= $isListSaved ? 'fa-solid' : 'fa-regular' ?> fa-bookmark"></i>
                      </button>
                      <button class="btn-attend-sm">RSVP</button>
                    </div>
                  </div>
                <?php endforeach; ?>
              <?php else: ?>
                <div style="background:var(--surface);border:1px solid var(--border-light);border-radius:var(--r-lg);padding:1.5rem;text-align:center;color:var(--text-3);font-size:.9rem;">
                  No additional events scheduled for the rest of the next 7 days.
                </div>
              <?php endif; ?>
            </div>
          </section>

          <!-- ─── TAB 2: ALL EVENTS (grouped by day, up to 7 days) ─── -->
          <section id="tab-all" class="events-pane">
            <?php if (!empty($allWeekByDay)): ?>
              <?php foreach ($allWeekByDay as $dateStr => $dayEvents): ?>
                <?php
                  $dayLabel = date('l, j F Y', strtotime($dateStr));
                  if ($dateStr === $today) {
                      $dayLabel = 'Today — ' . $dayLabel;
                  } elseif ($dateStr === $tomorrow) {
                      $dayLabel = 'Tomorrow — ' . $dayLabel;
                  }
                ?>
                <div class="date-group">
                  <div class="date-group-label">
                    <span class="dg-day"><?= e($dayLabel) ?></span>
                  </div>
                  <div class="events-list">
                    <?php foreach ($dayEvents as $e): ?>
                      <?php
                        $eid          = (int) $e->id;
                        $isAllSaved   = isset($savedEventIds[$eid]);
                      ?>
                      <div class="event-list-item" id="event-all-<?= $eid ?>" data-event-id="<?= $eid ?>">
                        <div class="event-list-date">
                          <span class="list-day"><?= date('d', strtotime($dateStr)) ?></span>
                          <span class="list-month"><?= date('M', strtotime($dateStr)) ?></span>
                        </div>
                        <div class="event-list-info">
                          <h4><?= e($e->title) ?></h4>
                          <div class="event-list-meta">
                            <span><i class="fa-regular fa-clock"></i> <?= e($e->formattedTime()) ?></span>
                            <span><i class="fa-solid fa-location-dot"></i> <?= e($e->displayLocation()) ?></span>
                          </div>
                          <span class="event-list-tag"><?= e($e->categoryLabel()) ?></span>
                        </div>
                        <div class="event-list-action" style="display:flex;align-items:center;gap:8px;">
                          <span class="event-list-going"><?= (int) ($e->attendees_count ?? 1) ?> going</span>
                          <button type="button"
                                  class="btn-unsave js-bookmark-btn<?= $isAllSaved ? ' saved is-saved' : '' ?>"
                                  data-item-type="event"
                                  data-item-id="<?= $eid ?>"
                                  aria-pressed="<?= $isAllSaved ? 'true' : 'false' ?>"
                                  title="<?= $isAllSaved ? 'Saved' : 'Save Event' ?>"
                                  aria-label="<?= $isAllSaved ? 'Remove bookmark' : 'Save Event' ?>">
                            <i class="<?= $isAllSaved ? 'fa-solid' : 'fa-regular' ?> fa-bookmark"></i>
                          </button>
                          <button class="btn-attend-sm">RSVP</button>
                        </div>
                      </div>
                    <?php endforeach; ?>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <div style="background:var(--surface);border:1px solid var(--border-light);border-radius:var(--r-xl);padding:2.5rem 1.5rem;text-align:center;color:var(--text-3);">
                <i class="fa-regular fa-calendar" style="font-size:2rem;color:var(--accent);opacity:0.75;margin-bottom:.6rem;display:block;"></i>
                <h3 style="margin:0 0 .35rem;color:var(--text-1);font-size:1.05rem;">No events in the next 7 days</h3>
                <p style="margin:0 auto 1.1rem;max-width:380px;font-size:.9rem;color:var(--text-2);">Create an event to bring neighbors together this week.</p>
                <a href="/events/create" class="hero-btn" style="display:inline-flex;align-items:center;gap:.5rem;text-decoration:none;">
                  <i class="fa-solid fa-plus"></i> Create an Event
                </a>
              </div>
            <?php endif; ?>
          </section>

        </div>

<?php $this->section('scripts'); ?>
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const tabBtns = document.querySelectorAll(".events-tab-btn");
    const panes = document.querySelectorAll(".events-pane");

    tabBtns.forEach((btn) => {
      btn.addEventListener("click", () => {
        const target = btn.getAttribute("data-tab");

        tabBtns.forEach((b) => b.classList.remove("active"));
        btn.classList.add("active");

        panes.forEach((p) => {
          if (p.id === `tab-${target}`) {
            p.classList.add("active");
          } else {
            p.classList.remove("active");
          }
        });
      });
    });

    // If deep-linking to an event that isn't in tab-upcoming, fallback to tab-all
    const eventParam = new URLSearchParams(window.location.search).get("event");
    if (eventParam) {
      const el = document.getElementById(`event-${eventParam}`) || document.getElementById(`event-next-${eventParam}`);
      if (!el) {
        const allEl = document.getElementById(`event-all-${eventParam}`);
        if (allEl) {
          document.querySelector('.events-tab-btn[data-tab="all"]')?.click();
          setTimeout(() => {
            allEl.scrollIntoView({ behavior: "smooth", block: "center" });
            allEl.classList.add("search-highlight-target");
            setTimeout(() => allEl.classList.remove("search-highlight-target"), 2600);
          }, 80);
        }
      } else if (el.id.startsWith("event-next-")) {
        setTimeout(() => {
          el.scrollIntoView({ behavior: "smooth", block: "center" });
          el.classList.add("search-highlight-target");
          setTimeout(() => el.classList.remove("search-highlight-target"), 2600);
        }, 80);
      }
    }

    // RSVP Buttons toggle
    document.querySelectorAll(".btn-attend, .btn-attend-sm").forEach((btn) => {
      btn.addEventListener("click", (e) => {
        e.preventDefault();
        const isAttending = btn.classList.toggle("attending");
        const parent = btn.closest(".event-card, .event-list-item");
        const countEl = parent ? parent.querySelector(".attendee-count, .event-list-going") : null;

        if (isAttending) {
          btn.innerHTML = '<i class="fa-solid fa-check"></i> Going';
          btn.style.background = "var(--accent)";
          btn.style.color = "#fff";
          if (countEl) {
            const match = countEl.textContent.match(/\d+/);
            if (match) {
              const num = parseInt(match[0], 10) + 1;
              countEl.textContent = `${num} going`;
            }
          }
        } else {
          btn.innerHTML = btn.classList.contains("btn-attend")
            ? 'RSVP <i class="fa-solid fa-arrow-right"></i>'
            : 'RSVP';
          btn.style.background = "";
          btn.style.color = "";
          if (countEl) {
            const match = countEl.textContent.match(/\d+/);
            if (match) {
              const num = Math.max(0, parseInt(match[0], 10) - 1);
              countEl.textContent = `${num} going`;
            }
          }
        }
      });
    });
  });
</script>
<?php $this->endSection(); ?>
