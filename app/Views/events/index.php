<?php $this->extend('layouts.main'); ?>

<?php $this->section('styles'); ?>
<style>
  .events-tab-btn .events-tab-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 20px;
    height: 20px;
    padding: 0 6px;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 700;
    background: var(--accent-light, rgba(54, 160, 54, 0.14));
    color: var(--accent);
    margin-left: 4px;
  }
  .events-tab-btn.active .events-tab-badge {
    background: rgba(255, 255, 255, 0.22);
    color: #fff;
  }
  .btn-attend.attending,
  .btn-attend-sm.attending {
    background: var(--accent) !important;
    color: #fff !important;
    border-color: var(--accent) !important;
  }
  .btn-attend:disabled,
  .btn-attend-sm:disabled {
    opacity: 0.65;
    cursor: wait;
  }
  .my-events-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
    gap: 18px;
  }
  .my-event-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r-xl, 16px);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    cursor: pointer;
    transition: transform 0.16s ease, border-color 0.16s ease, box-shadow 0.16s ease;
  }
  .my-event-card:hover,
  .my-event-card:focus-visible {
    transform: translateY(-2px);
    border-color: var(--accent);
    box-shadow: 0 10px 26px rgba(0, 0, 0, 0.14);
    outline: none;
  }
  .my-event-card-top {
    position: relative;
    height: 150px;
    background: var(--surface-2);
    overflow: hidden;
  }
  .my-event-card-top img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }
  .my-event-badges {
    position: absolute;
    top: 10px;
    left: 10px;
    right: 10px;
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    justify-content: space-between;
    pointer-events: none;
  }
  .my-event-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 700;
    background: rgba(15, 23, 20, 0.78);
    color: #fff;
    backdrop-filter: blur(6px);
  }
  .my-event-pill.upcoming {
    background: var(--accent);
    color: #fff;
  }
  .my-event-pill.past {
    background: rgba(90, 98, 106, 0.85);
    color: #e5e7eb;
  }
  .my-event-body {
    padding: 16px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    flex: 1;
  }
  .my-event-title {
    margin: 0;
    font-size: 1.05rem;
    font-weight: 700;
    color: var(--text-1);
    line-height: 1.35;
  }
  .my-event-meta {
    display: flex;
    flex-direction: column;
    gap: 5px;
    font-size: 0.84rem;
    color: var(--text-2);
  }
  .my-event-meta span {
    display: flex;
    align-items: center;
    gap: 7px;
  }
  .my-event-meta i {
    color: var(--accent);
    width: 14px;
    text-align: center;
  }
  .my-event-settings-row {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-top: 2px;
  }
  .my-event-chip {
    font-size: 0.72rem;
    font-weight: 600;
    padding: 3px 8px;
    border-radius: 999px;
    background: var(--surface-2);
    border: 1px solid var(--border);
    color: var(--text-2);
  }
  .my-event-footer {
    margin-top: auto;
    padding-top: 12px;
    border-top: 1px solid var(--border-light, var(--border));
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
  }
  .my-event-going-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.84rem;
    font-weight: 700;
    color: var(--accent);
  }
  .btn-event-details {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 13px;
    border-radius: 999px;
    border: 1px solid var(--border);
    background: var(--surface-2);
    color: var(--text-1);
    font-size: 0.8rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease;
  }
  .my-event-card:hover .btn-event-details,
  .btn-event-details:hover {
    background: var(--accent);
    border-color: var(--accent);
    color: #fff;
  }

  /* My Event Details & Attendees Modal */
  .my-event-modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 1200;
    background: rgba(8, 12, 10, 0.72);
    backdrop-filter: blur(4px);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 16px;
  }
  .my-event-modal-overlay.open {
    display: flex;
  }
  .my-event-modal {
    width: 100%;
    max-width: 720px;
    max-height: 90vh;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r-xl, 18px);
    box-shadow: 0 24px 60px rgba(0, 0, 0, 0.4);
    display: flex;
    flex-direction: column;
    overflow: hidden;
  }
  .my-event-modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 16px 20px;
    border-bottom: 1px solid var(--border);
    background: var(--surface);
  }
  .my-event-modal-header h3 {
    margin: 0;
    font-size: 1.12rem;
    color: var(--text-1);
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .my-event-modal-close {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    border: 1px solid var(--border);
    background: var(--surface-2);
    color: var(--text-1);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
  }
  .my-event-modal-close:hover {
    border-color: var(--accent);
    color: var(--accent);
  }
  .my-event-modal-body {
    padding: 20px;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 18px;
  }
  .my-event-modal-banner {
    width: 100%;
    height: 190px;
    border-radius: 12px;
    object-fit: cover;
    background: var(--surface-2);
  }
  .my-event-detail-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
  }
  @media (max-width: 600px) {
    .my-event-detail-grid {
      grid-template-columns: 1fr;
    }
  }
  .my-event-detail-item {
    background: var(--surface-2);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 10px 12px;
  }
  .my-event-detail-label {
    font-size: 0.72rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: var(--text-3);
    font-weight: 700;
    margin-bottom: 4px;
  }
  .my-event-detail-value {
    font-size: 0.9rem;
    color: var(--text-1);
    font-weight: 600;
    word-break: break-word;
  }
  .my-event-desc-box {
    background: var(--surface-2);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 12px 14px;
    color: var(--text-2);
    font-size: 0.9rem;
    line-height: 1.55;
    white-space: pre-wrap;
  }
  .my-event-attendees-section h4 {
    margin: 0 0 10px;
    font-size: 0.96rem;
    color: var(--text-1);
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .my-event-attendees-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
  }
  .my-event-attendee-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 10px 12px;
    background: var(--surface-2);
    border: 1px solid var(--border);
    border-radius: 10px;
  }
  .my-event-attendee-left {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
  }
  .my-event-attendee-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: var(--accent);
    color: #fff;
    font-weight: 700;
    font-size: 0.84rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .my-event-attendee-name {
    font-size: 0.9rem;
    font-weight: 700;
    color: var(--text-1);
  }
  .my-event-attendee-sub {
    font-size: 0.78rem;
    color: var(--text-3);
  }
  .my-event-attendee-time {
    font-size: 0.76rem;
    color: var(--text-3);
    white-space: nowrap;
  }
  #eventsToastContainer {
    position: fixed;
    bottom: 24px;
    right: 24px;
    z-index: 1400;
    display: flex;
    flex-direction: column;
    gap: 8px;
    pointer-events: none;
  }
  .events-toast {
    background: var(--surface);
    color: var(--text-1);
    border: 1px solid var(--accent);
    border-radius: 10px;
    padding: 10px 14px;
    font-size: 0.86rem;
    font-weight: 600;
    box-shadow: 0 10px 26px rgba(0, 0, 0, 0.25);
    pointer-events: auto;
  }
  .events-toast.error {
    border-color: #ef4444;
    color: #fca5a5;
  }

  /* Add to Calendar (.ics) Button */
  .btn-ics-sm {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    padding: 7px 11px;
    border-radius: 999px;
    border: 1px solid var(--border);
    background: var(--surface-2);
    color: var(--text-2);
    font-size: 0.78rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.15s ease;
    white-space: nowrap;
  }
  .btn-ics-sm:hover {
    border-color: var(--accent);
    color: var(--accent);
    background: var(--accent-light);
  }

  /* Month Calendar View */
  .ev-cal-layout {
    display: grid;
    grid-template-columns: 1.3fr 0.9fr;
    gap: 20px;
    align-items: start;
  }
  @media (max-width: 900px) {
    .ev-cal-layout { grid-template-columns: 1fr; }
  }
  .ev-cal-card {
    background: var(--surface);
    border: 1px solid var(--border-light);
    border-radius: var(--r-xl, 16px);
    padding: 18px;
    box-shadow: var(--shadow-sm);
  }
  .ev-cal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 14px;
  }
  .ev-cal-month-title {
    margin: 0;
    font-size: 1.08rem;
    font-weight: 800;
    color: var(--text-1);
  }
  .ev-cal-nav {
    display: flex;
    align-items: center;
    gap: 6px;
  }
  .ev-cal-nav button {
    padding: 6px 11px;
    border-radius: 999px;
    border: 1px solid var(--border);
    background: var(--surface-2);
    color: var(--text-1);
    font-size: 0.8rem;
    font-weight: 700;
    cursor: pointer;
    font-family: inherit;
  }
  .ev-cal-nav button:hover {
    border-color: var(--accent);
    color: var(--accent);
  }
  .ev-cal-weekdays,
  .ev-cal-grid {
    display: grid;
    grid-template-columns: repeat(7, minmax(0, 1fr));
    gap: 6px;
  }
  .ev-cal-weekdays {
    margin-bottom: 6px;
  }
  .ev-cal-weekdays span {
    text-align: center;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    color: var(--text-3);
    padding: 4px 0;
  }
  .ev-cal-cell {
    min-height: 62px;
    padding: 6px;
    border-radius: 11px;
    border: 1px solid var(--border-light);
    background: var(--surface-2);
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    justify-content: space-between;
    cursor: pointer;
    transition: border-color 0.14s ease, background 0.14s ease;
  }
  .ev-cal-cell.is-outside {
    opacity: 0.4;
    cursor: default;
  }
  .ev-cal-cell:not(.is-outside):hover {
    border-color: var(--accent);
  }
  .ev-cal-cell.is-today {
    border-color: var(--accent);
    background: var(--accent-light);
  }
  .ev-cal-cell.is-selected {
    border-color: var(--accent);
    box-shadow: 0 0 0 2px hsla(140, 62%, 39%, 0.25);
  }
  .ev-cal-day-num {
    font-size: 0.82rem;
    font-weight: 700;
    color: var(--text-1);
  }
  .ev-cal-dots {
    display: flex;
    flex-wrap: wrap;
    gap: 3px;
    width: 100%;
  }
  .ev-cal-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--accent);
  }
  .ev-cal-count-tag {
    font-size: 0.66rem;
    font-weight: 800;
    color: var(--accent-dark);
  }
  [data-theme="dark"] .ev-cal-count-tag { color: #4ade80; }
  .ev-cal-agenda-item {
    padding: 12px;
    border-radius: 12px;
    background: var(--surface-2);
    border: 1px solid var(--border-light);
    display: flex;
    flex-direction: column;
    gap: 8px;
  }
</style>
<?php $this->endSection(); ?>

<?php $this->section('container_class'); ?>events-container<?php $this->endSection(); ?>

        <?php
          $events              = $events ?? [];
          $myEvents            = $myEvents ?? [];
          $featuredEvents      = $featuredEvents ?? [];
          $nextSevenDaysEvents = $nextSevenDaysEvents ?? [];
          $allWeekByDay        = $allWeekByDay ?? [];
          $totalGoing          = (int) ($totalGoing ?? 0);
          $today               = $today ?? date('Y-m-d');
          $tomorrow            = date('Y-m-d', strtotime('+1 day', strtotime($today)));
          $savedEventIds       = $savedEventIds ?? [];
          $rsvpedEventIds      = $rsvpedEventIds ?? [];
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
                <span class="stat-num" id="heroTotalGoing"><?= $totalGoing ?></span>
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
            <button class="events-tab-btn" data-tab="calendar">
              <i class="fa-regular fa-calendar"></i> Calendar
            </button>
            <button class="events-tab-btn" data-tab="my-events">
              <i class="fa-solid fa-user-check"></i> My Events
              <span class="events-tab-badge" id="myEventsCount"><?= count($myEvents) ?></span>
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
                        <?php $isGoingFeatured = isset($rsvpedEventIds[$eid]); ?>
                        <div class="event-attendees">
                          <div class="attendee-avatars">
                            <span class="attendee-dot" style="background:#36a036;"></span>
                            <span class="attendee-dot" style="background:#2b7a78;"></span>
                            <span class="attendee-dot" style="background:#e07a5f;"></span>
                          </div>
                          <span class="attendee-count" data-rsvp-count-for="<?= $eid ?>"><?= (int) ($e->attendees_count ?? 0) ?> going</span>
                        </div>
                        <div style="display:flex;align-items:center;gap:6px;">
                          <a href="/events/<?= $eid ?>/ics" class="btn-ics-sm" title="Download .ics calendar file" aria-label="Add to calendar">
                            <i class="fa-regular fa-calendar-plus"></i> .ics
                          </a>
                          <button type="button"
                                  class="btn-attend js-rsvp-btn<?= $isGoingFeatured ? ' attending' : '' ?>"
                                  data-event-id="<?= $eid ?>"
                                  data-variant="featured"
                                  aria-pressed="<?= $isGoingFeatured ? 'true' : 'false' ?>">
                            <?php if ($isGoingFeatured): ?>
                              <i class="fa-solid fa-check"></i> Going
                            <?php else: ?>
                              RSVP <i class="fa-solid fa-arrow-right"></i>
                            <?php endif; ?>
                          </button>
                        </div>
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
                    <?php $isGoingNext = isset($rsvpedEventIds[$eid]); ?>
                    <div class="event-list-action" style="display:flex;align-items:center;gap:8px;">
                      <span class="event-list-going" data-rsvp-count-for="<?= $eid ?>"><?= (int) ($e->attendees_count ?? 0) ?> going</span>
                      <a href="/events/<?= $eid ?>/ics" class="btn-ics-sm" title="Add to calendar (.ics)" aria-label="Add to calendar">
                        <i class="fa-regular fa-calendar-plus"></i>
                      </a>
                      <button type="button"
                              class="btn-unsave js-bookmark-btn<?= $isListSaved ? ' saved is-saved' : '' ?>"
                              data-item-type="event"
                              data-item-id="<?= $eid ?>"
                              aria-pressed="<?= $isListSaved ? 'true' : 'false' ?>"
                              title="<?= $isListSaved ? 'Saved' : 'Save Event' ?>"
                              aria-label="<?= $isListSaved ? 'Remove bookmark' : 'Save Event' ?>">
                        <i class="<?= $isListSaved ? 'fa-solid' : 'fa-regular' ?> fa-bookmark"></i>
                      </button>
                      <button type="button"
                              class="btn-attend-sm js-rsvp-btn<?= $isGoingNext ? ' attending' : '' ?>"
                              data-event-id="<?= $eid ?>"
                              data-variant="compact"
                              aria-pressed="<?= $isGoingNext ? 'true' : 'false' ?>">
                        <?php if ($isGoingNext): ?>
                          <i class="fa-solid fa-check"></i> Going
                        <?php else: ?>
                          RSVP
                        <?php endif; ?>
                      </button>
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
                        <?php $isGoingAll = isset($rsvpedEventIds[$eid]); ?>
                        <div class="event-list-action" style="display:flex;align-items:center;gap:8px;">
                          <span class="event-list-going" data-rsvp-count-for="<?= $eid ?>"><?= (int) ($e->attendees_count ?? 0) ?> going</span>
                          <a href="/events/<?= $eid ?>/ics" class="btn-ics-sm" title="Add to calendar (.ics)" aria-label="Add to calendar">
                            <i class="fa-regular fa-calendar-plus"></i>
                          </a>
                          <button type="button"
                                  class="btn-unsave js-bookmark-btn<?= $isAllSaved ? ' saved is-saved' : '' ?>"
                                  data-item-type="event"
                                  data-item-id="<?= $eid ?>"
                                  aria-pressed="<?= $isAllSaved ? 'true' : 'false' ?>"
                                  title="<?= $isAllSaved ? 'Saved' : 'Save Event' ?>"
                                  aria-label="<?= $isAllSaved ? 'Remove bookmark' : 'Save Event' ?>">
                            <i class="<?= $isAllSaved ? 'fa-solid' : 'fa-regular' ?> fa-bookmark"></i>
                          </button>
                          <button type="button"
                                  class="btn-attend-sm js-rsvp-btn<?= $isGoingAll ? ' attending' : '' ?>"
                                  data-event-id="<?= $eid ?>"
                                  data-variant="compact"
                                  aria-pressed="<?= $isGoingAll ? 'true' : 'false' ?>">
                            <?php if ($isGoingAll): ?>
                              <i class="fa-solid fa-check"></i> Going
                            <?php else: ?>
                              RSVP
                            <?php endif; ?>
                          </button>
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

          <!-- ─── TAB 3: MONTH CALENDAR VIEW ─── -->
          <section id="tab-calendar" class="events-pane">
            <div class="ev-cal-layout">
              <div class="ev-cal-card">
                <div class="ev-cal-header">
                  <h3 class="ev-cal-month-title" id="evCalMonthTitle">Month</h3>
                  <div class="ev-cal-nav">
                    <button type="button" id="evCalPrevBtn" aria-label="Previous month"><i class="fa-solid fa-chevron-left"></i></button>
                    <button type="button" id="evCalTodayBtn">Today</button>
                    <button type="button" id="evCalNextBtn" aria-label="Next month"><i class="fa-solid fa-chevron-right"></i></button>
                  </div>
                </div>
                <div class="ev-cal-weekdays">
                  <span>Sun</span><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span>
                </div>
                <div class="ev-cal-grid" id="evCalGrid"></div>
              </div>
              <div class="ev-cal-card">
                <div class="ev-cal-header" style="margin-bottom:10px;">
                  <h3 class="ev-cal-month-title" id="evCalAgendaTitle" style="font-size:0.98rem;">Events</h3>
                </div>
                <div id="evCalAgendaList" style="display:flex;flex-direction:column;gap:10px;"></div>
              </div>
            </div>
          </section>

          <!-- ─── TAB 4: MY EVENTS (CREATED BY ME) ─── -->
          <section id="tab-my-events" class="events-pane">
            <div class="events-section-label">
              <i class="fa-solid fa-user-check"></i> Events You Created
            </div>
            <?php if (!empty($myEvents)): ?>
              <div class="my-events-grid">
                <?php foreach ($myEvents as $myEv): ?>
                  <?php
                    $myId       = (int) $myEv->id;
                    $myBanner   = $myEv->banner ?: '/img/placeholder-event.svg';
                    $isPastEv   = !empty($myEv->event_date) && $myEv->event_date < $today;
                    $costText   = match ($myEv->cost_type ?? 'free') {
                      'paid'     => !empty($myEv->cost_amount) ? '₦' . number_format((float) $myEv->cost_amount) : 'Paid',
                      'donation' => 'Donation',
                      default    => 'Free',
                    };
                    $isDiscover = ((int) ($myEv->is_discoverable ?? 1)) === 1;
                    $isRecur    = ((int) ($myEv->is_recurring ?? 0)) === 1;
                    $modeText   = match ((string) ($myEv->is_online ?? 'no')) {
                      'yes'    => 'Online',
                      'hybrid' => 'Hybrid',
                      default  => 'In-person',
                    };
                  ?>
                  <article class="my-event-card js-open-my-event"
                           id="my-event-<?= $myId ?>"
                           data-event-id="<?= $myId ?>"
                           tabindex="0"
                           role="button"
                           aria-label="Inspect details and attendees for <?= e($myEv->title) ?>">
                    <div class="my-event-card-top">
                      <img src="<?= e($myBanner) ?>" alt="<?= e($myEv->title) ?>" />
                      <div class="my-event-badges">
                        <span class="my-event-pill <?= $isPastEv ? 'past' : 'upcoming' ?>">
                          <i class="fa-solid <?= $isPastEv ? 'fa-clock-rotate-left' : 'fa-calendar-check' ?>"></i>
                          <?= $isPastEv ? 'Past' : 'Upcoming' ?>
                        </span>
                        <span class="my-event-pill">
                          <i class="fa-solid <?= $isDiscover ? 'fa-eye' : 'fa-eye-slash' ?>"></i>
                          <?= $isDiscover ? 'Discoverable' : 'Hidden' ?>
                        </span>
                      </div>
                    </div>
                    <div class="my-event-body">
                      <h3 class="my-event-title"><?= e($myEv->title) ?></h3>
                      <div class="my-event-meta">
                        <span>
                          <i class="fa-regular fa-clock"></i>
                          <?= !empty($myEv->event_date) ? date('D, M j, Y', strtotime($myEv->event_date)) : 'TBD' ?>
                          &bull; <?= e($myEv->formattedTime()) ?>
                        </span>
                        <span>
                          <i class="fa-solid fa-location-dot"></i>
                          <?= e($myEv->displayLocation()) ?>
                        </span>
                      </div>
                      <div class="my-event-settings-row">
                        <span class="my-event-chip"><?= e($myEv->categoryLabel()) ?></span>
                        <span class="my-event-chip"><?= e($modeText) ?></span>
                        <span class="my-event-chip"><?= e($costText) ?></span>
                        <?php if ($isRecur): ?>
                          <span class="my-event-chip"><i class="fa-solid fa-repeat"></i> Recurring</span>
                        <?php endif; ?>
                      </div>
                      <div class="my-event-footer">
                        <span class="my-event-going-pill" data-rsvp-count-for="<?= $myId ?>">
                          <i class="fa-solid fa-users"></i> <?= (int) ($myEv->attendees_count ?? 0) ?> going
                        </span>
                        <button type="button" class="btn-event-details">
                          View Details &amp; Attendees <i class="fa-solid fa-chevron-right"></i>
                        </button>
                      </div>
                    </div>
                  </article>
                <?php endforeach; ?>
              </div>
            <?php else: ?>
              <div style="background:var(--surface);border:1px solid var(--border-light);border-radius:var(--r-xl);padding:2.5rem 1.5rem;text-align:center;color:var(--text-3);">
                <i class="fa-regular fa-calendar-plus" style="font-size:2rem;color:var(--accent);opacity:0.75;margin-bottom:.6rem;display:block;"></i>
                <h3 style="margin:0 0 .35rem;color:var(--text-1);font-size:1.05rem;">You haven't created any events yet</h3>
                <p style="margin:0 auto 1.1rem;max-width:380px;font-size:.9rem;color:var(--text-2);">Host a neighborhood gathering and track every RSVP and attendee right here.</p>
                <a href="/events/create" class="hero-btn" style="display:inline-flex;align-items:center;gap:.5rem;text-decoration:none;">
                  <i class="fa-solid fa-plus"></i> Create an Event
                </a>
              </div>
            <?php endif; ?>
          </section>

        </div>

        <!-- My Event Details & Attendees Overlay -->
        <div class="my-event-modal-overlay"
             id="myEventModalOverlay"
             role="dialog"
             aria-modal="true"
             aria-labelledby="myEventModalTitle">
          <div class="my-event-modal">
            <div class="my-event-modal-header">
              <h3 id="myEventModalTitle"><i class="fa-solid fa-calendar-check" style="color:var(--accent);"></i> Event Details</h3>
              <button type="button" class="my-event-modal-close" id="closeMyEventModal" aria-label="Close event details">
                <i class="fa-solid fa-xmark"></i>
              </button>
            </div>
            <div class="my-event-modal-body" id="myEventModalBody">
              <p style="color:var(--text-3);margin:0;">Loading event details...</p>
            </div>
          </div>
        </div>
        <div id="eventsToastContainer" aria-live="polite"></div>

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

    const csrfToken = '<?= csrf_token() ?>';

    const showEventsToast = (msg, isError = false) => {
      const container = document.getElementById("eventsToastContainer");
      if (!container) return;
      const toast = document.createElement("div");
      toast.className = "events-toast" + (isError ? " error" : "");
      toast.textContent = msg;
      container.appendChild(toast);
      setTimeout(() => toast.remove(), 3400);
    };

    const escapeHtml = (val) => {
      const div = document.createElement("div");
      div.textContent = val == null ? "" : String(val);
      return div.innerHTML;
    };

    const syncRsvpUi = (eventId, going, count, delta) => {
      document.querySelectorAll(`.js-rsvp-btn[data-event-id="${eventId}"]`).forEach((btn) => {
        btn.classList.toggle("attending", !!going);
        btn.setAttribute("aria-pressed", going ? "true" : "false");
        if (going) {
          btn.innerHTML = '<i class="fa-solid fa-check"></i> Going';
        } else {
          btn.innerHTML = btn.dataset.variant === "featured"
            ? 'RSVP <i class="fa-solid fa-arrow-right"></i>'
            : 'RSVP';
        }
      });

      document.querySelectorAll(`[data-rsvp-count-for="${eventId}"]`).forEach((el) => {
        if (el.classList.contains("my-event-going-pill")) {
          el.innerHTML = `<i class="fa-solid fa-users"></i> ${count} going`;
        } else {
          el.textContent = `${count} going`;
        }
      });

      const heroTotal = document.getElementById("heroTotalGoing");
      if (heroTotal && delta !== 0) {
        const cur = parseInt(heroTotal.textContent.trim(), 10) || 0;
        heroTotal.textContent = Math.max(0, cur + delta);
      }
    };

    // Persistent RSVP Buttons toggle (delegated for static + calendar views)
    document.addEventListener("click", async (e) => {
      const btn = e.target.closest(".js-rsvp-btn");
      if (!btn || btn.disabled) return;
      e.preventDefault();
      const eventId = btn.dataset.eventId;
      if (!eventId) return;

      const wasGoing = btn.classList.contains("attending");
      document.querySelectorAll(`.js-rsvp-btn[data-event-id="${eventId}"]`).forEach((b) => {
        b.disabled = true;
      });

      try {
        const res = await fetch(`/api/events/${encodeURIComponent(eventId)}/rsvp`, {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": csrfToken,
            "Accept": "application/json"
          },
          body: JSON.stringify({ _csrf_token: csrfToken })
        });

        const data = await res.json().catch(() => ({}));
        if (!res.ok || !data.ok) {
          showEventsToast(data.error || "Could not update RSVP status.", true);
          return;
        }

        const nowGoing = !!data.going;
        const count = Number.isFinite(data.attendees_count) ? data.attendees_count : parseInt(data.attendees_count, 10) || 0;
        const delta = nowGoing === wasGoing ? 0 : (nowGoing ? 1 : -1);
        syncRsvpUi(eventId, nowGoing, count, delta);
        // Sync calendar cache as well
        const calEv = calendarEventsData.find((item) => Number(item.id) === Number(eventId));
        if (calEv) {
          calEv.going = nowGoing;
          calEv.attendees_count = count;
        }
        showEventsToast(nowGoing ? "You're going to this event!" : "RSVP removed.");
      } catch (err) {
        showEventsToast("Network error while updating RSVP.", true);
      } finally {
        document.querySelectorAll(`.js-rsvp-btn[data-event-id="${eventId}"]`).forEach((b) => {
          b.disabled = false;
        });
      }
    });

    // ── Interactive Month Calendar & Day Agenda ─────────────────────────
    const calendarEventsData = <?= json_encode($calendarEvents ?? [], JSON_UNESCAPED_SLASHES) ?>;
    const calGridEl = document.getElementById("evCalGrid");
    const calMonthTitleEl = document.getElementById("evCalMonthTitle");
    const calAgendaTitleEl = document.getElementById("evCalAgendaTitle");
    const calAgendaListEl = document.getElementById("evCalAgendaList");
    const todayStr = <?= json_encode($today) ?>;
    let calCursor = new Date(todayStr + "T00:00:00");
    let selectedCalDate = todayStr;

    const eventsByDate = {};
    calendarEventsData.forEach((ev) => {
      if (!ev.event_date) return;
      (eventsByDate[ev.event_date] = eventsByDate[ev.event_date] || []).push(ev);
    });

    function fmtIsoDate(d) {
      const y = d.getFullYear();
      const m = String(d.getMonth() + 1).padStart(2, "0");
      const day = String(d.getDate()).padStart(2, "0");
      return `${y}-${m}-${day}`;
    }

    function renderCalAgenda(dateStr) {
      if (!calAgendaListEl || !calAgendaTitleEl) return;
      const dObj = new Date(dateStr + "T00:00:00");
      calAgendaTitleEl.textContent = dObj.toLocaleDateString(undefined, { weekday: "short", month: "long", day: "numeric", year: "numeric" });
      const list = eventsByDate[dateStr] || [];
      if (list.length === 0) {
        calAgendaListEl.innerHTML = `<div style="padding:18px;text-align:center;color:var(--text-3);font-size:0.88rem;border:1.5px dashed var(--border);border-radius:12px;">No events scheduled for this date.</div>`;
        return;
      }
      calAgendaListEl.innerHTML = list.map((ev) => `
        <div class="ev-cal-agenda-item">
          <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap;">
            <strong style="font-size:0.95rem;color:var(--text-1);">${escapeHtml(ev.title)}</strong>
            <span class="my-event-chip">${escapeHtml(ev.category)}</span>
          </div>
          <div style="font-size:0.82rem;color:var(--text-2);display:flex;flex-direction:column;gap:3px;">
            <span><i class="fa-regular fa-clock" style="color:var(--accent);width:16px;"></i> ${escapeHtml(ev.time_label)}</span>
            <span><i class="fa-solid fa-location-dot" style="color:var(--accent);width:16px;"></i> ${escapeHtml(ev.location)}</span>
          </div>
          <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;padding-top:6px;border-top:1px solid var(--border-light);">
            <span style="font-size:0.8rem;font-weight:700;color:var(--text-3);" data-rsvp-count-for="${ev.id}">${ev.attendees_count} going</span>
            <div style="display:flex;align-items:center;gap:6px;">
              <a href="/events/${ev.id}/ics" class="btn-ics-sm" title="Add to calendar (.ics)">
                <i class="fa-regular fa-calendar-plus"></i> .ics
              </a>
              <button type="button"
                      class="btn-attend-sm js-rsvp-btn${ev.going ? ' attending' : ''}"
                      data-event-id="${ev.id}"
                      data-variant="compact"
                      aria-pressed="${ev.going ? 'true' : 'false'}">
                ${ev.going ? '<i class="fa-solid fa-check"></i> Going' : 'RSVP'}
              </button>
            </div>
          </div>
        </div>
      `).join("");
    }

    function renderCalendar() {
      if (!calGridEl || !calMonthTitleEl) return;
      const year = calCursor.getFullYear();
      const month = calCursor.getMonth();
      calMonthTitleEl.textContent = new Date(year, month, 1).toLocaleDateString(undefined, { month: "long", year: "numeric" });

      const firstDow = new Date(year, month, 1).getDay();
      const daysInMonth = new Date(year, month + 1, 0).getDate();
      const cells = [];

      for (let i = 0; i < firstDow; i++) {
        cells.push(`<div class="ev-cal-cell is-outside"></div>`);
      }
      for (let day = 1; day <= daysInMonth; day++) {
        const iso = fmtIsoDate(new Date(year, month, day));
        const evList = eventsByDate[iso] || [];
        const isToday = iso === todayStr;
        const isSel = iso === selectedCalDate;
        const dots = evList.slice(0, 3).map(() => `<span class="ev-cal-dot"></span>`).join("");
        cells.push(`
          <div class="ev-cal-cell${isToday ? ' is-today' : ''}${isSel ? ' is-selected' : ''}" data-cal-date="${iso}" role="button" tabindex="0">
            <span class="ev-cal-day-num">${day}</span>
            <div class="ev-cal-dots">
              ${dots}
              ${evList.length > 0 ? `<span class="ev-cal-count-tag">${evList.length}</span>` : ''}
            </div>
          </div>
        `);
      }
      calGridEl.innerHTML = cells.join("");
      renderCalAgenda(selectedCalDate);
    }

    calGridEl?.addEventListener("click", (e) => {
      const cell = e.target.closest(".ev-cal-cell[data-cal-date]");
      if (!cell) return;
      selectedCalDate = cell.dataset.calDate;
      renderCalendar();
    });
    document.getElementById("evCalPrevBtn")?.addEventListener("click", () => {
      calCursor = new Date(calCursor.getFullYear(), calCursor.getMonth() - 1, 1);
      renderCalendar();
    });
    document.getElementById("evCalNextBtn")?.addEventListener("click", () => {
      calCursor = new Date(calCursor.getFullYear(), calCursor.getMonth() + 1, 1);
      renderCalendar();
    });
    document.getElementById("evCalTodayBtn")?.addEventListener("click", () => {
      calCursor = new Date(todayStr + "T00:00:00");
      selectedCalDate = todayStr;
      renderCalendar();
    });
    renderCalendar();

    // My Event Details & Attendees Modal
    const modalOverlay = document.getElementById("myEventModalOverlay");
    const modalTitle = document.getElementById("myEventModalTitle");
    const modalBody = document.getElementById("myEventModalBody");
    const closeModalBtn = document.getElementById("closeMyEventModal");

    const closeMyEventModal = () => {
      if (modalOverlay) modalOverlay.classList.remove("open");
    };

    if (closeModalBtn) {
      closeModalBtn.addEventListener("click", closeMyEventModal);
    }
    if (modalOverlay) {
      modalOverlay.addEventListener("click", (e) => {
        if (e.target === modalOverlay) closeMyEventModal();
      });
    }
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && modalOverlay && modalOverlay.classList.contains("open")) {
        closeMyEventModal();
      }
    });

    const openMyEventModal = async (eventId) => {
      if (!modalOverlay || !modalBody || !modalTitle) return;
      modalTitle.innerHTML = '<i class="fa-solid fa-calendar-check" style="color:var(--accent);"></i> Event Details';
      modalBody.innerHTML = '<p style="color:var(--text-3);margin:0;">Loading event details and attendees...</p>';
      modalOverlay.classList.add("open");

      try {
        const res = await fetch(`/api/events/${encodeURIComponent(eventId)}/details`, {
          headers: { "Accept": "application/json" }
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok || !data.ok || !data.event) {
          modalBody.innerHTML = `<p style="color:#fca5a5;margin:0;">${escapeHtml(data.error || "Unable to load event details.")}</p>`;
          return;
        }

        const ev = data.event;
        const attendees = Array.isArray(data.attendees) ? data.attendees : [];
        modalTitle.innerHTML = `<i class="fa-solid fa-calendar-check" style="color:var(--accent);"></i> ${escapeHtml(ev.title)}`;

        const endSchedule = [ev.end_date, ev.end_time].filter(Boolean).join(" • ");
        const scheduleText = `${ev.event_date || "TBD"}${ev.event_time ? " • " + ev.event_time : ""}${endSchedule ? " → " + endSchedule : ""}`;
        const capacityText = ev.max_attendees ? `${ev.attendees_count} / ${ev.max_attendees} spots` : `${ev.attendees_count} going (Unlimited)`;
        const rsvpSettingText = ev.rsvp_required ? "RSVP Required" : "Open (No RSVP required)";
        const visibilityText = ev.is_discoverable ? "Discoverable in community" : "Hidden / Direct link only";
        const recurringText = ev.is_recurring ? "Recurring event" : "One-time event";
        const statusText = ev.is_past ? "Past Event" : "Upcoming";

        const attendeesHtml = attendees.length > 0
          ? attendees.map((a) => `
              <div class="my-event-attendee-row">
                <div class="my-event-attendee-left">
                  <span class="my-event-attendee-avatar">${escapeHtml(a.initials || "?")}</span>
                  <div>
                    <div class="my-event-attendee-name">${escapeHtml(a.name)}</div>
                    <div class="my-event-attendee-sub">${a.handle ? "@" + escapeHtml(a.handle) + " &bull; " : ""}${escapeHtml(a.community_label || "")}</div>
                  </div>
                </div>
                <span class="my-event-attendee-time">RSVP'd ${escapeHtml(a.rsvped_at || "")}</span>
              </div>
            `).join("")
          : '<div style="padding:14px;border-radius:10px;background:var(--surface-2);border:1px solid var(--border);color:var(--text-3);font-size:0.88rem;">No one has RSVP\'d to this event yet.</div>';

        const onlineLinkHtml = ev.online_link
          ? `<div class="my-event-detail-item"><div class="my-event-detail-label">Online Link</div><div class="my-event-detail-value">${escapeHtml(ev.online_link)}</div></div>`
          : "";

        modalBody.innerHTML = `
          <img class="my-event-modal-banner" src="${escapeHtml(ev.banner || "/img/placeholder-event.svg")}" alt="${escapeHtml(ev.title)}" />
          <div style="display:flex;justify-content:flex-end;">
            <a href="/events/${encodeURIComponent(ev.id)}/ics" class="btn-ics-sm">
              <i class="fa-regular fa-calendar-plus"></i> Add to Calendar (.ics)
            </a>
          </div>
          <div class="my-event-detail-grid">
            <div class="my-event-detail-item">
              <div class="my-event-detail-label">Schedule</div>
              <div class="my-event-detail-value">${escapeHtml(scheduleText)}</div>
            </div>
            <div class="my-event-detail-item">
              <div class="my-event-detail-label">Category &amp; Status</div>
              <div class="my-event-detail-value">${escapeHtml(ev.category)} &bull; ${escapeHtml(statusText)}</div>
            </div>
            <div class="my-event-detail-item">
              <div class="my-event-detail-label">Venue / Location</div>
              <div class="my-event-detail-value">${escapeHtml(ev.display_location || ev.location || "Neighborhood")}</div>
            </div>
            <div class="my-event-detail-item">
              <div class="my-event-detail-label">Format &amp; Cost</div>
              <div class="my-event-detail-value">${escapeHtml(ev.mode)} &bull; ${escapeHtml(ev.cost_label)}</div>
            </div>
            <div class="my-event-detail-item">
              <div class="my-event-detail-label">Attendance &amp; Capacity</div>
              <div class="my-event-detail-value">${escapeHtml(capacityText)}</div>
            </div>
            <div class="my-event-detail-item">
              <div class="my-event-detail-label">Settings</div>
              <div class="my-event-detail-value">${escapeHtml(rsvpSettingText)} &bull; ${escapeHtml(visibilityText)} &bull; ${escapeHtml(recurringText)}</div>
            </div>
            ${onlineLinkHtml}
          </div>
          <div>
            <div class="my-event-detail-label" style="margin-bottom:6px;">Description</div>
            <div class="my-event-desc-box">${escapeHtml(ev.description || "No description provided.")}</div>
          </div>
          <div class="my-event-attendees-section">
            <h4>
              <span><i class="fa-solid fa-users" style="color:var(--accent);margin-right:6px;"></i>People Going</span>
              <span style="color:var(--accent);">${attendees.length} ${attendees.length === 1 ? "person" : "people"}</span>
            </h4>
            <div class="my-event-attendees-list">${attendeesHtml}</div>
          </div>
        `;
      } catch (err) {
        modalBody.innerHTML = '<p style="color:#fca5a5;margin:0;">Network error while loading event details.</p>';
      }
    };

    document.querySelectorAll(".js-open-my-event").forEach((card) => {
      card.addEventListener("click", () => {
        const eventId = card.dataset.eventId;
        if (eventId) openMyEventModal(eventId);
      });
      card.addEventListener("keydown", (e) => {
        if (e.key === "Enter" || e.key === " ") {
          e.preventDefault();
          const eventId = card.dataset.eventId;
          if (eventId) openMyEventModal(eventId);
        }
      });
    });
  });
</script>
<?php $this->endSection(); ?>
