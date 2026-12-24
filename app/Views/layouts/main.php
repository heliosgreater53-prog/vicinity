<?php
  $currentUri       = request()->uri();
  $currentUser      = user();
  $unreadNotifCount = auth()->check()
    ? \App\Services\NotificationService::unreadCountForUser((int) auth()->id())
    : 0;
  $pendingRequestsCount = auth()->check()
    ? \App\Controllers\PeopleController::pendingRequestsCountForUser((int) auth()->id())
    : 0;
  $layoutSettings   = auth()->check()
    ? \App\Services\UserSettingsService::getForUser((int) auth()->id())
    : ['preferences' => \App\Services\UserSettingsService::defaults()];
  $layoutPrefs      = $layoutSettings['preferences'] ?? \App\Services\UserSettingsService::defaults();
  $layoutThemePref  = (string) ($layoutPrefs['theme'] ?? 'light');
  $layoutDensity    = (string) ($layoutPrefs['density'] ?? 'comfortable');
  $layoutLang       = (string) ($layoutPrefs['language'] ?? 'en');
  $showDistancePref = !empty($layoutPrefs['pref_show_distance']) ? 'true' : 'false';
?>
<!doctype html>
<html lang="<?= e($layoutLang) ?>"
      data-theme-pref="<?= e($layoutThemePref) ?>"
      <?= $layoutThemePref === 'dark' ? 'data-theme="dark"' : ($layoutThemePref === 'light' ? 'data-theme="light"' : '') ?>
      data-density="<?= e($layoutDensity) ?>"
      data-show-distance="<?= $showDistancePref ?>">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= e($title ?? 'Vicinity – Your Community Connected') ?></title>
    <script>
      (function () {
        var root = document.documentElement;
        var pref = root.getAttribute("data-theme-pref") || localStorage.getItem("vicinity_theme") || "light";
        if (pref === "system") {
          var isDark = window.matchMedia && window.matchMedia("(prefers-color-scheme: dark)").matches;
          root.setAttribute("data-theme", isDark ? "dark" : "light");
        } else {
          root.setAttribute("data-theme", pref === "dark" ? "dark" : "light");
        }
        var dens = root.getAttribute("data-density") || localStorage.getItem("vicinity_density") || "comfortable";
        root.setAttribute("data-density", dens === "compact" ? "compact" : "comfortable");
      })();
    </script>
    <link rel="stylesheet" href="<?= asset('modern.css') ?>" />
    <style>
      .header-bottom {
        position: relative;
      }
      .header-search-clear {
        border: none;
        background: transparent;
        color: var(--text-3);
        cursor: pointer;
        padding: 2px 4px;
        border-radius: var(--r-full);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        flex-shrink: 0;
        transition: color var(--t-fast), background var(--t-fast);
      }
      .header-search-clear:hover {
        color: var(--text-1);
        background: var(--surface-3);
      }
      .search-suggest-dropdown {
        position: absolute;
        top: calc(100% + 8px);
        left: 0;
        right: 0;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--r-xl);
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.14);
        max-height: min(72vh, 520px);
        overflow-y: auto;
        z-index: 1200;
        padding: 8px;
      }
      .search-suggest-dropdown[hidden] {
        display: none;
      }
      .search-suggest-group + .search-suggest-group {
        margin-top: 6px;
        padding-top: 6px;
        border-top: 1px solid var(--border-light);
      }
      .search-suggest-group-label {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 6px 10px 4px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--text-3);
      }
      .search-suggest-item {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 8px 10px;
        border-radius: var(--r-md);
        text-decoration: none;
        color: var(--text-1);
        transition: background var(--t-fast);
        cursor: pointer;
      }
      .search-suggest-item:hover,
      .search-suggest-item.is-active {
        background: var(--accent-light);
      }
      .search-suggest-icon {
        width: 34px;
        height: 34px;
        border-radius: var(--r-md);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
      }
      .search-suggest-icon.posts       { background: rgba(34, 197, 94, 0.14); color: #16a34a; }
      .search-suggest-icon.businesses  { background: rgba(245, 158, 11, 0.15); color: #d97706; }
      .search-suggest-icon.events      { background: rgba(139, 92, 246, 0.14); color: #7c3aed; }
      .search-suggest-icon.communities { background: rgba(14, 165, 233, 0.14); color: #0284c7; }
      .search-suggest-body {
        flex: 1;
        min-width: 0;
      }
      .search-suggest-title {
        font-size: 13.5px;
        font-weight: 600;
        color: var(--text-1);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        line-height: 1.3;
      }
      .search-suggest-sub {
        font-size: 12px;
        color: var(--text-3);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-top: 2px;
      }
      .search-suggest-arrow {
        color: var(--text-3);
        font-size: 11px;
        opacity: 0;
        transition: opacity var(--t-fast), transform var(--t-fast);
        flex-shrink: 0;
      }
      .search-suggest-item:hover .search-suggest-arrow,
      .search-suggest-item.is-active .search-suggest-arrow {
        opacity: 1;
        color: var(--accent);
        transform: translateX(2px);
      }
      .search-match {
        background: rgba(34, 197, 94, 0.22);
        color: inherit;
        border-radius: 3px;
        padding: 0 2px;
      }
      .search-suggest-state {
        padding: 18px 14px;
        text-align: center;
        color: var(--text-3);
        font-size: 13px;
      }
      .search-highlight-target {
        outline: 2.5px solid var(--accent);
        outline-offset: 2px;
        box-shadow: 0 0 0 6px var(--accent-light) !important;
        transition: box-shadow 0.4s ease, outline-color 0.4s ease;
      }
      .post-action-btn.js-bookmark-btn {
        margin-left: auto;
      }
      .post-action-btn.js-bookmark-btn.is-saved,
      .btn-bookmark-detail.is-saved {
        background: var(--accent-light);
        color: var(--accent-dark);
        font-weight: 700;
      }
      .btn-bookmark-detail {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: var(--r-md);
        border: 1.5px solid var(--border);
        background: var(--surface);
        color: var(--text-1);
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        font-family: inherit;
        transition: all var(--t-fast);
      }
      .btn-bookmark-detail:hover {
        border-color: var(--accent);
        color: var(--accent-dark);
        background: var(--accent-light);
      }
      .btn-bookmark-detail.is-saved {
        border-color: var(--accent);
      }

      /* Real-Time Slide-In Notification Toast Cards (Bottom Right) */
      #notifToastStack {
        position: fixed;
        bottom: 24px;
        right: 24px;
        z-index: 9500;
        display: flex;
        flex-direction: column-reverse;
        gap: 10px;
        max-width: 375px;
        width: calc(100vw - 32px);
        pointer-events: none;
      }
      @media (max-width: 768px) {
        #notifToastStack {
          bottom: 78px;
          right: 12px;
          left: 12px;
          width: auto;
          max-width: none;
        }
      }
      .notif-slide-card {
        pointer-events: auto;
        position: relative;
        overflow: hidden;
        background: var(--surface);
        border: 1px solid var(--border);
        border-left: 4px solid var(--accent);
        border-radius: var(--r-xl, 14px);
        box-shadow: 0 14px 36px rgba(0, 0, 0, 0.24);
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 13px 14px 15px;
        transform: translateX(118%);
        opacity: 0;
        transition: transform 0.34s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.26s ease;
      }
      .notif-slide-card.is-visible {
        transform: translateX(0);
        opacity: 1;
      }
      .notif-slide-card.is-leaving {
        transform: translateX(118%);
        opacity: 0;
      }
      .notif-slide-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        flex-shrink: 0;
      }
      .notif-slide-body {
        flex: 1;
        min-width: 0;
        text-decoration: none;
        color: inherit;
        cursor: pointer;
      }
      .notif-slide-tag {
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--accent);
        margin-bottom: 2px;
      }
      .notif-slide-title {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--text-1);
        line-height: 1.3;
        margin-bottom: 3px;
      }
      .notif-slide-msg {
        font-size: 12.5px;
        color: var(--text-2);
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
      }
      .notif-slide-close {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        border: none;
        background: transparent;
        color: var(--text-3);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
        font-size: 13px;
        transition: background 0.15s ease, color 0.15s ease;
      }
      .notif-slide-close:hover {
        background: var(--surface-3, rgba(128,128,128,0.16));
        color: var(--text-1);
      }
      .notif-slide-progress {
        position: absolute;
        left: 0;
        bottom: 0;
        height: 3px;
        width: 100%;
        background: var(--accent);
        transform-origin: left center;
        animation: notifToastTimer 9s linear forwards;
      }
      @keyframes notifToastTimer {
        from { transform: scaleX(1); }
        to   { transform: scaleX(0); }
      }

      /* Global Display Density (Comfortable vs Compact) */
      html[data-density="compact"] .main-container,
      html[data-density="compact"] .settings-content,
      html[data-density="compact"] .notifications-content {
        padding-top: 12px;
        padding-bottom: 14px;
      }
      html[data-density="compact"] .post-card,
      html[data-density="compact"] .settings-card,
      html[data-density="compact"] .notification-item,
      html[data-density="compact"] .event-list-item {
        padding: 11px 14px !important;
        margin-bottom: 10px !important;
      }
      html[data-density="compact"] aside > a {
        padding-top: 8px;
        padding-bottom: 8px;
      }
      html[data-density="compact"] .LGA {
        padding: 10px 12px;
        margin-bottom: 8px;
      }
      html[data-show-distance="false"] .js-distance-badge {
        display: none !important;
      }
      .profile-initial img,
      .acc-avatar img,
      .contact-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
        display: block;
      }

      /* Real-Time Messenger Contacts & Online Status */
      .msg-header-status {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 11px;
        font-weight: 500;
        opacity: 0.92;
      }
      .msg-status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.48);
        display: inline-block;
        flex-shrink: 0;
      }
      .msg-status-dot.online {
        background: #4ade80;
        box-shadow: 0 0 0 2px rgba(74, 222, 128, 0.3);
      }
      .contact-avatar-wrap {
        position: relative;
        width: 36px;
        height: 36px;
      }
      .contact-online-dot {
        position: absolute;
        bottom: 0;
        right: 0;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        border: 2px solid var(--surface);
        background: #9ca3af;
      }
      .contact-online-dot.online {
        background: #22c55e;
      }
      .contact-unread-pill {
        margin-top: 2px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 16px;
        height: 16px;
        padding: 0 4px;
        border-radius: 999px;
        background: var(--accent);
        color: #fff;
        font-size: 10px;
        font-weight: 700;
      }
      .msg-empty-state {
        margin: auto;
        text-align: center;
        padding: 18px 14px;
        color: var(--text-3);
        font-size: 12.5px;
        line-height: 1.45;
      }
      .msg-empty-state a {
        color: var(--accent);
        font-weight: 600;
        text-decoration: none;
      }
      .msg-badge.has-unread {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 16px;
        height: 16px;
        padding: 0 4px;
        border-radius: 999px;
        background: #ef4444;
        color: #fff;
        font-size: 10px;
        font-weight: 700;
      }
    </style>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css"
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <?= $this->yield('styles') ?>
  </head>
  <body>
    <!-- Flash Messages -->
    <?php if ($success = session()->getFlash('success')): ?>
      <div style="position:fixed;top:1rem;right:1rem;z-index:9999;background:hsl(140,62%,35%);color:#fff;padding:.85rem 1.4rem;border-radius:10px;font-weight:600;box-shadow:0 8px 24px rgba(0,0,0,0.2);display:flex;align-items:center;gap:.75rem;animation:fadeIn 0.3s ease;">
        <i class="fa-solid fa-circle-check"></i>
        <span><?= e($success) ?></span>
      </div>
    <?php endif; ?>

    <?php if ($error = session()->getFlash('error')): ?>
      <div style="position:fixed;top:1rem;right:1rem;z-index:9999;background:hsl(0,72%,45%);color:#fff;padding:.85rem 1.4rem;border-radius:10px;font-weight:600;box-shadow:0 8px 24px rgba(0,0,0,0.2);display:flex;align-items:center;gap:.75rem;animation:fadeIn 0.3s ease;">
        <i class="fa-solid fa-triangle-exclamation"></i>
        <span><?= e($error) ?></span>
      </div>
    <?php endif; ?>

    <header>
      <div class="header-top">
        <div class="logo">
          <button class="mobile-menu-btn" id="mobileMenuToggle" aria-label="Open menu" style="display:none;background:none;border:none;color:inherit;font-size:1.25rem;cursor:pointer;margin-right:0.5rem;">
            <i class="fa-solid fa-bars"></i>
          </button>
          <div class="logo-img">
            <i class="fa-solid fa-users"></i>
          </div>
          <div class="logo-text">
            <h2><a href="/home">Vicinity</a></h2>
          </div>
        </div>
        <div class="header-right">
          <div class="create-wrapper">
            <button
              class="create-btn"
              id="createToggle"
              aria-label="Create"
              aria-haspopup="true"
              aria-expanded="false"
            >
              <i class="fa-solid fa-plus plus-icon"></i>
              <span>Create</span>
              <i class="fa-solid fa-chevron-down chevron"></i>
            </button>
            <div class="create-dropdown" id="createDropdown" role="menu">
              <span class="create-section-label">Create</span>
              <a href="/posts/create" class="create-item" role="menuitem">
                <i class="fa-solid fa-pen"></i>
                <span>Post</span>
              </a>
              <a href="/events/create" class="create-item" role="menuitem">
                <i class="fa-solid fa-calendar-days"></i>
                <span>Event</span>
              </a>
              <a href="/businesses/create" class="create-item" role="menuitem">
                <i class="fa-solid fa-store"></i>
                <span>Business</span>
              </a>
              <div class="create-divider"></div>
              <a href="/community/create" class="create-item" role="menuitem">
                <i class="fa-solid fa-people-roof"></i>
                <span>Community</span>
              </a>
            </div>
          </div>
          <button
            class="messenger-btn"
            id="messengerToggle"
            aria-label="Messenger"
            title="Messenger"
          >
            <i class="fa-solid fa-comment-dots"></i>
            <span class="msg-badge"></span>
          </button>
          <a href="/notifications" class="notification-btn" aria-label="Notifications" style="text-decoration:none;">
            <i class="fa-regular fa-bell"><span class="notification-dot" style="<?= $unreadNotifCount > 0 ? '' : 'display:none;' ?>"></span></i>
          </a>
          <div class="account-wrapper">
            <button
              class="account-profile"
              id="accountToggle"
              aria-label="Account menu"
              aria-haspopup="true"
              aria-expanded="false"
            >
              <p class="profile-initial" id="headerProfileAvatar">
                <?php if (!empty($currentUser->avatar)): ?>
                  <img src="<?= e($currentUser->avatar) ?>" alt="<?= e($currentUser->name ?? 'Profile') ?>" />
                <?php else: ?>
                  <?= strtoupper(substr($currentUser->name ?? 'John Doe', 0, 2)) ?>
                <?php endif; ?>
              </p>
              <p class="profile-name" id="headerProfileName"><?= e($currentUser->name ?? 'John Doe') ?></p>
              <i class="fa-solid fa-chevron-down acc-chevron"></i>
            </button>
            <div class="account-dropdown" id="accountDropdown" role="menu">
              <div class="acc-user">
                <div class="acc-avatar" id="dropdownUserAvatar">
                  <?php if (!empty($currentUser->avatar)): ?>
                    <img src="<?= e($currentUser->avatar) ?>" alt="<?= e($currentUser->name ?? 'Profile') ?>" />
                  <?php else: ?>
                    <?= strtoupper(substr($currentUser->name ?? 'John Doe', 0, 2)) ?>
                  <?php endif; ?>
                </div>
                <div>
                  <div class="acc-name" id="dropdownUserName"><?= e($currentUser->name ?? 'John Doe') ?></div>
                  <div class="acc-email" id="dropdownUserEmail"><?= e($currentUser->email ?? 'john.doe@example.com') ?></div>
                </div>
              </div>
              <a
                href="/notifications"
                class="acc-item notifications"
                role="menuitem"
              >
                <i class="fa-solid fa-bell"></i>
                <span>Notifications</span>
                <span class="notif-count" style="<?= $unreadNotifCount > 0 ? '' : 'display:none;' ?>"><?= $unreadNotifCount ?></span>
              </a>
              <a href="/settings" class="acc-item" role="menuitem">
                <i class="fa-solid fa-gear"></i>
                <span>Settings</span>
              </a>
              <div class="acc-divider"></div>
              <?php if (auth()->check()): ?>
                <a href="/logout" class="acc-item danger" role="menuitem">
                  <i class="fa-solid fa-arrow-right-from-bracket"></i>
                  <span>Logout</span>
                </a>
              <?php else: ?>
                <a href="/login" class="acc-item" role="menuitem">
                  <i class="fa-solid fa-arrow-right-to-bracket"></i>
                  <span>Sign In</span>
                </a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
      <div class="header-bottom">
        <form action="/businesses" method="GET" class="header-search" id="headerSearchForm" autocomplete="off">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input
            type="text"
            id="headerSearchInput"
            name="q"
            placeholder="Search posts, businesses, events, communities..."
            value="<?= e(request('q', '')) ?>"
            aria-label="Global search"
            aria-autocomplete="list"
            aria-expanded="false"
            aria-controls="headerSearchDropdown"
          />
          <button type="button" class="header-search-clear" id="headerSearchClear" aria-label="Clear search" style="display:none;">
            <i class="fa-solid fa-xmark"></i>
          </button>
          <p class="kbd-shortcut" id="headerSearchKbd">/</p>
        </form>
        <div class="search-suggest-dropdown" id="headerSearchDropdown" role="listbox" hidden></div>
      </div>
    </header>

    <main>
      <?php if ($this->yield('sidebar')): ?>
        <?= $this->yield('sidebar') ?>
      <?php else: ?>
      <aside>
        <div class="LGA">
          <div class="LGA-icon">
            <i class="fa-solid fa-location-dot"></i>
          </div>
          <div class="LGA-info">
            <p class="LGA-title">My Community</p>
            <p class="LGA-name js-sidebar-community-label"><?= e($currentUser ? $currentUser->communityLabel() : 'No community set') ?></p>
          </div>
        </div>
        <a href="/home" class="<?= $currentUri === '/home' ? 'current' : '' ?>">
          <i class="fa-solid fa-home"></i>Home
        </a>
        <a href="/businesses" class="<?= str_starts_with($currentUri, '/businesses') ? 'current' : '' ?>">
          <i class="fa-solid fa-store"></i>Business
        </a>
        <a href="/community" class="<?= str_starts_with($currentUri, '/community') ? 'current' : '' ?>">
          <i class="fa-solid fa-people-roof"></i>Communities
        </a>
        <a href="/people" class="<?= str_starts_with($currentUri, '/people') ? 'current' : '' ?>">
          <i class="fa-solid fa-user-group"></i>People
          <span class="notif-count js-people-req-badge" style="<?= $pendingRequestsCount > 0 ? '' : 'display:none;' ?>"><?= $pendingRequestsCount ?></span>
        </a>
        <a href="/events" class="<?= str_starts_with($currentUri, '/events') ? 'current' : '' ?>">
          <i class="fa-solid fa-calendar-days"></i>Events
        </a>
        <a href="/saved" class="<?= $currentUri === '/saved' ? 'current' : '' ?>">
          <i class="fa-solid fa-bookmark"></i>Saved
        </a>
        <a href="/settings" class="<?= $currentUri === '/settings' ? 'current' : '' ?>">
          <i class="fa-solid fa-gear"></i>Settings
        </a>
        <a href="/notifications" class="<?= $currentUri === '/notifications' ? 'current' : '' ?>">
          <i class="fa-solid fa-bell"></i>Notifications
          <span class="notif-count" style="<?= $unreadNotifCount > 0 ? '' : 'display:none;' ?>"><?= $unreadNotifCount ?></span>
        </a>
        <a href="/about" class="<?= $currentUri === '/about' ? 'current' : '' ?>">
          <i class="fa-solid fa-info-circle"></i>About Vicinity
        </a>
        <a href="/posts/create" class="create-post">
          <i class="fa-solid fa-leaf"></i>Create Post
        </a>
      </aside>
      <?php endif; ?>

      <!-- Main Page Content Injected Here -->
      <div class="main-container<?= $this->yield('container_class') ? ' ' . $this->yield('container_class') : '' ?>">
        <?= $this->yield('content') ?>
      </div>

      <!-- Floating Bottom Nav for Mobile -->
      <nav class="floating-nav">
        <a href="/home" class="nav-item <?= $currentUri === '/home' ? 'active' : '' ?>">
          <i class="fa-solid fa-home"></i>
          <span>Home</span>
        </a>
        <a href="/businesses" class="nav-item <?= str_starts_with($currentUri, '/businesses') ? 'active' : '' ?>">
          <i class="fa-solid fa-store"></i>
          <span>Business</span>
        </a>
        <a href="/community" class="nav-item <?= str_starts_with($currentUri, '/community') ? 'active' : '' ?>">
          <i class="fa-solid fa-people-roof"></i>
          <span>Community</span>
        </a>
        <a href="/events" class="nav-item <?= str_starts_with($currentUri, '/events') ? 'active' : '' ?>">
          <i class="fa-solid fa-calendar-days"></i>
          <span>Event</span>
        </a>
        <a href="/saved" class="nav-item <?= $currentUri === '/saved' ? 'active' : '' ?>">
          <i class="fa-solid fa-bookmark"></i>
          <span>Saved</span>
        </a>
      </nav>
    </main>

    <!-- Mobile Sidebar -->
    <aside class="mobile-sidebar">
      <div class="sidebar-overlay"></div>
      <div class="sidebar-header">
        <div class="logo">
          <div class="logo-img">
            <i class="fa-solid fa-users"></i>
          </div>
          <div class="logo-text">
            <h2>Vicinity</h2>
          </div>
        </div>
        <button class="sidebar-close" id="sidebarClose">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <div class="sidebar-content">
        <div class="LGA">
          <div class="LGA-icon">
            <i class="fa-solid fa-location-dot"></i>
          </div>
          <div class="LGA-info">
            <p class="LGA-title">My Community</p>
            <p class="LGA-name js-sidebar-community-label"><?= e($currentUser ? $currentUser->communityLabel() : 'No community set') ?></p>
          </div>
        </div>

        <div class="sidebar-nav">
          <a href="/home" class="<?= $currentUri === '/home' ? 'current' : '' ?>">
            <i class="fa-solid fa-home"></i>Home
          </a>
          <a href="/businesses" class="<?= str_starts_with($currentUri, '/businesses') ? 'current' : '' ?>">
            <i class="fa-solid fa-store"></i>Business
          </a>
          <a href="/community" class="<?= str_starts_with($currentUri, '/community') ? 'current' : '' ?>">
            <i class="fa-solid fa-people-roof"></i>Communities
          </a>
          <a href="/people" class="<?= str_starts_with($currentUri, '/people') ? 'current' : '' ?>">
            <i class="fa-solid fa-user-group"></i>People
            <span class="notif-count js-people-req-badge" style="<?= $pendingRequestsCount > 0 ? '' : 'display:none;' ?>"><?= $pendingRequestsCount ?></span>
          </a>
          <a href="/events" class="<?= str_starts_with($currentUri, '/events') ? 'current' : '' ?>">
            <i class="fa-solid fa-calendar-days"></i>Events
          </a>
          <a href="/saved" class="<?= $currentUri === '/saved' ? 'current' : '' ?>">
            <i class="fa-solid fa-bookmark"></i>Saved
          </a>
          <a href="/settings" class="<?= $currentUri === '/settings' ? 'current' : '' ?>">
            <i class="fa-solid fa-gear"></i>Settings
          </a>
          <a href="/notifications" class="<?= $currentUri === '/notifications' ? 'current' : '' ?>">
            <i class="fa-solid fa-bell"></i>Notifications
            <span class="notif-count" style="<?= $unreadNotifCount > 0 ? '' : 'display:none;' ?>"><?= $unreadNotifCount ?></span>
          </a>
          <a href="/about" class="<?= $currentUri === '/about' ? 'current' : '' ?>">
            <i class="fa-solid fa-info-circle"></i>About Vicinity
          </a>
        </div>
      </div>

      <div class="sidebar-actions">
        <a href="/posts/create" class="create-post">
          <i class="fa-solid fa-leaf"></i>Create Post
        </a>
        <div class="sidebar-links">
          <a href="/settings"><i class="fa-solid fa-gear"></i>Settings</a>
          <?php if (auth()->check()): ?>
            <a href="/logout" class="sidebar-logout"><i class="fa-solid fa-arrow-right-from-bracket"></i>Logout</a>
          <?php else: ?>
            <a href="/login"><i class="fa-solid fa-arrow-right-to-bracket"></i>Sign In</a>
          <?php endif; ?>
        </div>
      </div>
    </aside>

    <!-- Messenger Popup Window -->
    <div class="msg-window" id="msgWindow">
      <div class="msg-header">
        <div class="msg-title">
          <i class="fa-solid fa-comments"></i>
          <div>
            <div id="msgHeaderName">Messenger</div>
            <div class="msg-header-status" id="msgHeaderStatus" style="display:none;">
              <span class="msg-status-dot" id="msgHeaderStatusDot"></span>
              <span id="msgHeaderStatusText">Offline</span>
            </div>
          </div>
        </div>
        <button class="msg-close" id="msgClose" aria-label="Close messenger">&times;</button>
      </div>
      <div class="msg-content">
        <div class="msg-contacts" id="msgContacts"></div>
        <div class="msg-chat">
          <div class="msg-messages" id="msgMessages">
            <div class="msg-empty-state">Select a friend to start chatting in real time.</div>
          </div>
          <div class="msg-input-area">
            <input type="text" id="msgInput" placeholder="Type a message..." />
            <button id="msgSend" aria-label="Send message">
              <i class="fa-solid fa-paper-plane"></i>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Global Real-Time Slide-In Notification Container -->
    <div id="notifToastStack" aria-live="polite" aria-label="Live notifications"></div>

    <!-- UI Scripts -->
    <script>
      // Create dropdown toggle
      (function () {
        const wrapper = document.querySelector(".create-wrapper");
        if (!wrapper) return;
        const btn = document.getElementById("createToggle");
        function toggle() { wrapper.classList.toggle("open"); }
        btn.addEventListener("click", function (e) { e.stopPropagation(); toggle(); });
        document.addEventListener("click", function (e) { if (!wrapper.contains(e.target)) wrapper.classList.remove("open"); });
        document.addEventListener("keydown", function (e) { if (e.key === "Escape") wrapper.classList.remove("open"); });
      })();

      // Account dropdown toggle
      (function () {
        const wrapper = document.querySelector(".account-wrapper");
        if (!wrapper) return;
        const btn = document.getElementById("accountToggle");
        function toggle() { wrapper.classList.toggle("open"); }
        btn.addEventListener("click", function (e) { e.stopPropagation(); toggle(); });
        document.addEventListener("click", function (e) { if (!wrapper.contains(e.target)) wrapper.classList.remove("open"); });
        document.addEventListener("keydown", function (e) { if (e.key === "Escape") wrapper.classList.remove("open"); });
      })();

      // Real-Time Friend Messenger & Online Presence
      (function () {
        var authUserId  = <?= auth()->check() ? (int) auth()->id() : 0 ?>;
        var csrfToken   = "<?= csrf_token() ?>";
        var toggleBtn   = document.getElementById("messengerToggle");
        var msgBadge    = toggleBtn ? toggleBtn.querySelector(".msg-badge") : null;
        var msgWindow   = document.getElementById("msgWindow");
        var closeBtn    = document.getElementById("msgClose");
        var contactsEl  = document.getElementById("msgContacts");
        var messagesEl  = document.getElementById("msgMessages");
        var inputEl     = document.getElementById("msgInput");
        var sendBtn     = document.getElementById("msgSend");
        var hdrName     = document.getElementById("msgHeaderName");
        var hdrStatus   = document.getElementById("msgHeaderStatus");
        var hdrDot      = document.getElementById("msgHeaderStatusDot");
        var hdrText     = document.getElementById("msgHeaderStatusText");

        if (!authUserId || !toggleBtn || !msgWindow) return;

        var contacts        = [];
        var currentFriendId = null;
        var lastMessageId   = 0;
        var activeMsgs      = [];
        var msgPollTimer    = null;
        var sending         = false;

        function escHtml(str) {
          return String(str == null ? "" : str).replace(/[&<>"']/g, function (c) {
            return ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", "\"": "&quot;", "'": "&#39;" })[c];
          });
        }

        function setHeaderFriend(friend) {
          if (!friend) {
            if (hdrName) hdrName.textContent = "Messenger";
            if (hdrStatus) hdrStatus.style.display = "none";
            return;
          }
          if (hdrName) hdrName.textContent = friend.name || "Messenger";
          if (hdrStatus) hdrStatus.style.display = "flex";
          if (hdrDot) hdrDot.classList.toggle("online", !!friend.is_online);
          if (hdrText) hdrText.textContent = friend.is_online ? "Online" : (friend.status_label || "Offline");
        }

        function setComposerEnabled(enabled, placeholderText) {
          if (inputEl) {
            inputEl.disabled = !enabled;
            inputEl.placeholder = placeholderText || (enabled ? "Type a message..." : "Select a friend to chat");
          }
          if (sendBtn) sendBtn.disabled = !enabled;
        }

        function syncMsgBadge(totalUnread) {
          if (!msgBadge) return;
          var count = Math.max(0, parseInt(totalUnread, 10) || 0);
          if (count > 0) {
            msgBadge.textContent = count > 99 ? "99+" : String(count);
            msgBadge.classList.add("has-unread");
            msgBadge.style.display = "";
          } else {
            msgBadge.textContent = "";
            msgBadge.classList.remove("has-unread");
            msgBadge.style.display = "none";
          }
        }

        function renderContacts() {
          if (!contactsEl) return;
          if (contacts.length === 0) {
            contactsEl.innerHTML = '<div style="padding:12px 6px;text-align:center;font-size:11px;color:var(--text-3);">No friends</div>';
            return;
          }
          contactsEl.innerHTML = contacts.map(function (c) {
            var avatarHtml = c.avatar
              ? '<img src="' + escHtml(c.avatar) + '" alt="' + escHtml(c.name) + '" />'
              : escHtml(c.initials || "?");
            var badgeHtml = c.unread_count > 0
              ? '<span class="contact-unread-pill">' + Number(c.unread_count) + '</span>'
              : '';
            return '<div class="contact-item' + (Number(c.id) === Number(currentFriendId) ? ' active' : '') + '" data-id="' + Number(c.id) + '">' +
              '<div class="contact-avatar-wrap">' +
                '<div class="contact-avatar">' + avatarHtml + '</div>' +
                '<span class="contact-online-dot' + (c.is_online ? ' online' : '') + '" title="' + escHtml(c.status_label || '') + '"></span>' +
              '</div>' +
              '<div class="contact-info">' +
                '<div class="contact-name">' + escHtml(c.name) + '</div>' +
                badgeHtml +
              '</div>' +
            '</div>';
          }).join("");

          contactsEl.querySelectorAll(".contact-item").forEach(function (el) {
            el.addEventListener("click", function () {
              selectContact(Number(el.getAttribute("data-id")));
            });
          });
        }

        function renderMessages(scrollToBottom) {
          if (!messagesEl) return;
          if (!currentFriendId) {
            messagesEl.innerHTML = contacts.length === 0
              ? '<div class="msg-empty-state">You have no friends added yet.<br><a href="/people">Find neighbors on People</a> to start chatting!</div>'
              : '<div class="msg-empty-state">Choose a friend on the left to start chatting in real time.</div>';
            return;
          }
          if (activeMsgs.length === 0) {
            var activeFriend = contacts.find(function (c) { return Number(c.id) === Number(currentFriendId); });
            messagesEl.innerHTML = '<div class="msg-empty-state">Say hello to <strong>' + escHtml(activeFriend ? activeFriend.name : "your friend") + '</strong>!</div>';
            return;
          }
          messagesEl.innerHTML = activeMsgs.map(function (m) {
            return '<div class="message ' + (m.sent ? 'sent' : 'received') + '">' +
              '<div class="msg-bubble">' + escHtml(m.message) + '</div>' +
              '<span class="msg-time">' + escHtml(m.time || "") + '</span>' +
            '</div>';
          }).join("");

          if (scrollToBottom) {
            messagesEl.scrollTop = messagesEl.scrollHeight;
          }
        }

        async function refreshContacts() {
          try {
            var res = await fetch("/api/messages/contacts", {
              credentials: "same-origin",
              headers: { "Accept": "application/json" }
            });
            if (!res.ok) return;
            var data = await res.json();
            if (!data || !data.ok) return;

            contacts = Array.isArray(data.contacts) ? data.contacts : [];
            syncMsgBadge(data.total_unread || 0);

            if (currentFriendId && !contacts.some(function (c) { return Number(c.id) === Number(currentFriendId); })) {
              currentFriendId = null;
              lastMessageId = 0;
              activeMsgs = [];
              setHeaderFriend(null);
            }
            if (!currentFriendId && contacts.length > 0 && msgWindow.classList.contains("open")) {
              await selectContact(Number(contacts[0].id));
              return;
            }
            if (currentFriendId) {
              var active = contacts.find(function (c) { return Number(c.id) === Number(currentFriendId); });
              if (active) setHeaderFriend(active);
              setComposerEnabled(true);
            } else {
              setComposerEnabled(false, contacts.length === 0 ? "Add a friend on People to chat" : "Select a friend...");
            }
            renderContacts();
            if (!currentFriendId) renderMessages(false);
          } catch (e) {}
        }

        async function fetchMessages(incremental) {
          if (!currentFriendId) return;
          try {
            var url = "/api/messages/" + encodeURIComponent(currentFriendId) + (incremental && lastMessageId > 0 ? "?since=" + lastMessageId : "");
            var res = await fetch(url, {
              credentials: "same-origin",
              headers: { "Accept": "application/json" }
            });
            if (!res.ok) return;
            var data = await res.json();
            if (!data || !data.ok) return;

            if (data.friend) {
              setHeaderFriend(data.friend);
              var idx = contacts.findIndex(function (c) { return Number(c.id) === Number(currentFriendId); });
              if (idx >= 0) {
                contacts[idx].is_online = data.friend.is_online;
                contacts[idx].status_label = data.friend.status_label;
                contacts[idx].unread_count = 0;
                renderContacts();
              }
            }

            var incoming = Array.isArray(data.messages) ? data.messages : [];
            if (!incremental) {
              activeMsgs = incoming;
              lastMessageId = activeMsgs.length > 0 ? Number(activeMsgs[activeMsgs.length - 1].id) : 0;
              renderMessages(true);
            } else if (incoming.length > 0) {
              var existingIds = new Set(activeMsgs.map(function (m) { return Number(m.id); }));
              var added = false;
              incoming.forEach(function (m) {
                if (!existingIds.has(Number(m.id))) {
                  activeMsgs.push(m);
                  existingIds.add(Number(m.id));
                  added = true;
                }
                if (Number(m.id) > lastMessageId) lastMessageId = Number(m.id);
              });
              if (added) renderMessages(true);
            }
          } catch (e) {}
        }

        async function selectContact(id) {
          currentFriendId = Number(id);
          lastMessageId = 0;
          activeMsgs = [];
          var found = contacts.find(function (c) { return Number(c.id) === currentFriendId; });
          setHeaderFriend(found || null);
          setComposerEnabled(true);
          renderContacts();
          if (messagesEl) {
            messagesEl.innerHTML = '<div class="msg-empty-state"><i class="fa-solid fa-spinner fa-spin"></i> Loading conversation...</div>';
          }
          await fetchMessages(false);
        }

        async function sendMessage() {
          if (sending || !currentFriendId || !inputEl) return;
          var text = inputEl.value.trim();
          if (!text) return;

          sending = true;
          inputEl.value = "";
          try {
            var res = await fetch("/api/messages/" + encodeURIComponent(currentFriendId), {
              method: "POST",
              credentials: "same-origin",
              headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrfToken,
                "Accept": "application/json"
              },
              body: JSON.stringify({ _csrf_token: csrfToken, message: text })
            });
            var data = await res.json().catch(function () { return {}; });
            if (res.ok && data.ok && data.message) {
              activeMsgs.push(data.message);
              if (Number(data.message.id) > lastMessageId) lastMessageId = Number(data.message.id);
              renderMessages(true);
            } else {
              inputEl.value = text;
            }
          } finally {
            sending = false;
            inputEl.focus();
          }
        }

        function startActivePolling() {
          stopActivePolling();
          msgPollTimer = setInterval(function () {
            if (!msgWindow.classList.contains("open")) return;
            if (currentFriendId) fetchMessages(true);
            refreshContacts();
          }, 2500);
        }

        function stopActivePolling() {
          if (msgPollTimer) {
            clearInterval(msgPollTimer);
            msgPollTimer = null;
          }
        }

        async function openMessengerWindow(friendId) {
          msgWindow.classList.add("open");
          toggleBtn.style.display = "none";
          await refreshContacts();
          if (friendId) {
            await selectContact(Number(friendId));
          } else if (!currentFriendId && contacts.length > 0) {
            await selectContact(Number(contacts[0].id));
          }
          startActivePolling();
          if (inputEl && !inputEl.disabled) {
            setTimeout(function () { inputEl.focus(); }, 120);
          }
        }

        function closeMessengerWindow() {
          msgWindow.classList.remove("open");
          toggleBtn.style.display = "";
          stopActivePolling();
        }

        toggleBtn.addEventListener("click", function () { openMessengerWindow(currentFriendId); });
        if (closeBtn) closeBtn.addEventListener("click", closeMessengerWindow);
        if (sendBtn) sendBtn.addEventListener("click", sendMessage);
        if (inputEl) inputEl.addEventListener("keydown", function (e) { if (e.key === "Enter") sendMessage(); });

        window.VicinityMessenger = {
          openChat: openMessengerWindow,
          refreshContacts: refreshContacts
        };

        // Presence heartbeat & contact/unread sync across pages
        function sendHeartbeat() {
          fetch("/api/groups/heartbeat", {
            method: "POST",
            credentials: "same-origin",
            headers: { "X-CSRF-TOKEN": csrfToken }
          }).catch(function () {});
        }

        refreshContacts();
        sendHeartbeat();
        setInterval(refreshContacts, 5000);
        setInterval(sendHeartbeat, 45000);
        document.addEventListener("visibilitychange", function () {
          if (document.visibilityState === "visible") {
            sendHeartbeat();
            refreshContacts();
          }
        });
      })();

      // Header global live search suggestions
      (function () {
        var form     = document.getElementById("headerSearchForm");
        var input    = document.getElementById("headerSearchInput");
        var dropdown = document.getElementById("headerSearchDropdown");
        var clearBtn = document.getElementById("headerSearchClear");
        var kbdEl    = document.getElementById("headerSearchKbd");
        var container = form ? form.closest(".header-bottom") : null;

        if (!form || !input || !dropdown) return;

        var debounceTimer = null;
        var activeAbort   = null;
        var activeIndex   = -1;
        var lastQuery     = "";

        var sections = [
          { key: "posts",       label: "Posts",       icon: "fa-solid fa-newspaper" },
          { key: "businesses",  label: "Businesses",  icon: "fa-solid fa-store" },
          { key: "events",      label: "Events",      icon: "fa-solid fa-calendar-days" },
          { key: "communities", label: "Communities", icon: "fa-solid fa-people-roof" }
        ];

        function escHtml(str) {
          return String(str).replace(/[&<>"']/g, function (c) {
            return ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", "\"": "&quot;", "'": "&#39;" })[c];
          });
        }

        function highlightMatch(text, query) {
          var safe = escHtml(text);
          if (!query) return safe;
          var escapedQ = query.replace(/[.*+?^${}()|[\]\\]/g, "\\$&");
          var re = new RegExp("(" + escapedQ + ")", "ig");
          return safe.replace(re, '<mark class="search-match">$1</mark>');
        }

        function syncInputControls() {
          var hasVal = input.value.trim().length > 0;
          if (clearBtn) clearBtn.style.display = hasVal ? "flex" : "none";
          if (kbdEl)    kbdEl.style.display    = hasVal ? "none" : "flex";
        }

        function hideDropdown() {
          dropdown.hidden = true;
          input.setAttribute("aria-expanded", "false");
          activeIndex = -1;
        }

        function showDropdown() {
          dropdown.hidden = false;
          input.setAttribute("aria-expanded", "true");
        }

        function setActiveItem(idx) {
          var items = dropdown.querySelectorAll(".search-suggest-item");
          items.forEach(function (el) { el.classList.remove("is-active"); });
          if (idx >= 0 && idx < items.length) {
            activeIndex = idx;
            items[idx].classList.add("is-active");
            items[idx].scrollIntoView({ block: "nearest" });
          } else {
            activeIndex = -1;
          }
        }

        function renderResults(data, query) {
          var html = "";
          var total = 0;

          sections.forEach(function (sec) {
            var list = Array.isArray(data[sec.key]) ? data[sec.key] : [];
            if (list.length === 0) return;
            total += list.length;

            html += '<div class="search-suggest-group">';
            html += '<div class="search-suggest-group-label"><span>' + sec.label + '</span><span>' + list.length + '</span></div>';

            list.forEach(function (item) {
              html += '<a class="search-suggest-item" role="option" href="' + escHtml(item.url) + '">' +
                '<div class="search-suggest-icon ' + sec.key + '"><i class="' + sec.icon + '"></i></div>' +
                '<div class="search-suggest-body">' +
                  '<div class="search-suggest-title">' + highlightMatch(item.title || "", query) + '</div>' +
                  (item.subtitle ? '<div class="search-suggest-sub">' + escHtml(item.subtitle) + '</div>' : '') +
                '</div>' +
                '<i class="fa-solid fa-arrow-right search-suggest-arrow"></i>' +
              '</a>';
            });

            html += '</div>';
          });

          if (total === 0) {
            dropdown.innerHTML = '<div class="search-suggest-state">No posts, businesses, events, or communities found for "<strong>' + escHtml(query) + '</strong>"</div>';
          } else {
            dropdown.innerHTML = html;
          }

          activeIndex = -1;
          showDropdown();
        }

        async function fetchSuggestions(query) {
          if (activeAbort) activeAbort.abort();
          activeAbort = new AbortController();

          dropdown.innerHTML = '<div class="search-suggest-state"><i class="fa-solid fa-spinner fa-spin"></i> Searching…</div>';
          showDropdown();

          try {
            var res = await fetch("/api/search?q=" + encodeURIComponent(query), {
              credentials: "same-origin",
              signal: activeAbort.signal
            });
            if (!res.ok) {
              hideDropdown();
              return;
            }
            var data = await res.json();
            if (input.value.trim() !== query) return;
            renderResults(data, query);
          } catch (err) {
            if (err && err.name === "AbortError") return;
            hideDropdown();
          }
        }

        input.addEventListener("input", function () {
          syncInputControls();
          var query = input.value.trim();

          clearTimeout(debounceTimer);
          if (query.length <= 1) {
            if (activeAbort) activeAbort.abort();
            lastQuery = "";
            hideDropdown();
            return;
          }

          debounceTimer = setTimeout(function () {
            lastQuery = query;
            fetchSuggestions(query);
          }, 180);
        });

        input.addEventListener("focus", function () {
          var query = input.value.trim();
          if (query.length > 1) {
            if (query === lastQuery && dropdown.innerHTML.trim() !== "") {
              showDropdown();
            } else {
              lastQuery = query;
              fetchSuggestions(query);
            }
          }
        });

        input.addEventListener("keydown", function (e) {
          if (dropdown.hidden) return;
          var items = dropdown.querySelectorAll(".search-suggest-item");

          if (e.key === "ArrowDown") {
            e.preventDefault();
            if (items.length > 0) setActiveItem((activeIndex + 1) % items.length);
          } else if (e.key === "ArrowUp") {
            e.preventDefault();
            if (items.length > 0) setActiveItem(activeIndex <= 0 ? items.length - 1 : activeIndex - 1);
          } else if (e.key === "Enter" && activeIndex >= 0 && items[activeIndex]) {
            e.preventDefault();
            window.location.href = items[activeIndex].getAttribute("href");
          } else if (e.key === "Escape") {
            hideDropdown();
          }
        });

        if (clearBtn) {
          clearBtn.addEventListener("click", function () {
            input.value = "";
            lastQuery = "";
            syncInputControls();
            hideDropdown();
            input.focus();
          });
        }

        document.addEventListener("click", function (e) {
          if (container && !container.contains(e.target)) {
            hideDropdown();
          }
        });

        // '/' keyboard shortcut focuses the header search bar
        document.addEventListener("keydown", function (e) {
          if (e.key !== "/" || e.ctrlKey || e.metaKey || e.altKey) return;
          var tag = (e.target && e.target.tagName) ? e.target.tagName.toLowerCase() : "";
          if (tag === "input" || tag === "textarea" || tag === "select" || e.target.isContentEditable) return;
          e.preventDefault();
          input.focus();
          input.select();
        });

        syncInputControls();

        // Deep-link highlight for ?post= or ?event= targets from search suggestions
        var params = new URLSearchParams(window.location.search);
        var postParam  = params.get("post");
        var eventParam = params.get("event");
        var targetEl = null;
        if (postParam) {
          targetEl = document.getElementById("post-" + postParam);
        } else if (eventParam) {
          targetEl = document.getElementById("event-" + eventParam);
        }
        if (targetEl && !window.location.pathname.startsWith("/community")) {
          setTimeout(function () {
            targetEl.scrollIntoView({ behavior: "smooth", block: "center" });
            targetEl.classList.add("search-highlight-target");
            setTimeout(function () { targetEl.classList.remove("search-highlight-target"); }, 2600);
          }, 80);
        }
      })();

      // Global real-time Bookmark (Save / Unsave) manager
      (function () {
        var globalCsrf = "<?= csrf_token() ?>";
        var inFlight = {};

        function syncBookmarkButtons(itemType, itemId, saved) {
          var selector = '.js-bookmark-btn[data-item-type="' + itemType + '"][data-item-id="' + itemId + '"]';
          document.querySelectorAll(selector).forEach(function (btn) {
            btn.classList.toggle("saved", saved);
            btn.classList.toggle("is-saved", saved);
            btn.setAttribute("aria-pressed", saved ? "true" : "false");
            btn.setAttribute("aria-label", saved ? "Remove bookmark" : "Save item");
            btn.setAttribute("title", saved ? "Saved" : "Save");

            var icon = btn.querySelector("i");
            if (icon) {
              icon.classList.toggle("fa-solid", saved);
              icon.classList.toggle("fa-regular", !saved);
            }
            var lbl = btn.querySelector(".js-bookmark-label");
            if (lbl) {
              lbl.textContent = saved ? "Saved" : "Save";
            }
          });
        }

        document.addEventListener("click", async function (e) {
          var btn = e.target.closest(".js-bookmark-btn[data-item-type][data-item-id]");
          if (!btn) return;
          e.preventDefault();
          e.stopPropagation();

          var itemType = btn.getAttribute("data-item-type");
          var itemId   = btn.getAttribute("data-item-id");
          var key      = itemType + ":" + itemId;
          if (!itemType || !itemId || inFlight[key]) return;

          var wasSaved = btn.classList.contains("is-saved") || btn.classList.contains("saved");
          var optimisticSaved = !wasSaved;

          inFlight[key] = true;
          syncBookmarkButtons(itemType, itemId, optimisticSaved);

          try {
            var res = await fetch("/api/saved/toggle", {
              method: "POST",
              credentials: "same-origin",
              headers: {
                "Content-Type": "application/x-www-form-urlencoded",
                "X-CSRF-TOKEN": globalCsrf
              },
              body: "item_type=" + encodeURIComponent(itemType) +
                    "&item_id=" + encodeURIComponent(itemId) +
                    "&_csrf_token=" + encodeURIComponent(globalCsrf)
            });
            var data = await res.json();
            if (!res.ok || !data.ok) {
              throw new Error(data.error || "Could not update bookmark");
            }
            syncBookmarkButtons(itemType, itemId, Boolean(data.saved));
            document.dispatchEvent(new CustomEvent("vicinity:bookmark-changed", {
              detail: {
                itemType: itemType,
                itemId: String(itemId),
                saved: Boolean(data.saved),
                totalSaved: data.total_saved
              }
            }));
          } catch (err) {
            syncBookmarkButtons(itemType, itemId, wasSaved);
          } finally {
            delete inFlight[key];
          }
        });
      })();

      // Mobile sidebar toggle
      (function () {
        var mobileMenuBtn = document.getElementById("mobileMenuToggle");
        var sidebar = document.querySelector(".mobile-sidebar");
        var sidebarClose = document.getElementById("sidebarClose");
        var sidebarOverlay = document.querySelector(".sidebar-overlay");

        if (!mobileMenuBtn || !sidebar) return;

        function openSidebar() { sidebar.classList.add("open"); }
        function closeSidebar() { sidebar.classList.remove("open"); }

        mobileMenuBtn.addEventListener("click", openSidebar);
        if (sidebarClose) sidebarClose.addEventListener("click", closeSidebar);
        if (sidebarOverlay) sidebarOverlay.addEventListener("click", closeSidebar);
        document.addEventListener("keydown", function (e) { if (e.key === "Escape") closeSidebar(); });
      })();

      // Global Real-Time Notifications Poller & Bottom-Right Slide-In Card
      (function () {
        var authUserId = <?= auth()->check() ? (int) auth()->id() : 0 ?>;
        var csrfToken  = "<?= csrf_token() ?>";
        var stackEl    = document.getElementById("notifToastStack");

        if (!authUserId || !stackEl) return;

        var SEEN_STORAGE_KEY = "vicinity_notif_toasted_v1_" + authUserId;
        var lastLatestId     = 0;
        var firstPollDone    = false;
        var pollTimer        = null;
        var isFetching       = false;

        var categoryLabels = {
          posts: "Posts",
          events: "Events",
          groups: "Groups",
          businesses: "Businesses",
          security: "Security",
          system: "Vicinity"
        };

        function escHtml(str) {
          return String(str == null ? "" : str).replace(/[&<>"']/g, function (c) {
            return ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", "\"": "&quot;", "'": "&#39;" })[c];
          });
        }

        function getSeenIds() {
          try {
            var raw = localStorage.getItem(SEEN_STORAGE_KEY);
            var parsed = raw ? JSON.parse(raw) : [];
            return Array.isArray(parsed) ? parsed.map(Number) : [];
          } catch (e) {
            return [];
          }
        }

        function saveSeenIds(ids) {
          try {
            var trimmed = ids.slice(-200);
            localStorage.setItem(SEEN_STORAGE_KEY, JSON.stringify(trimmed));
          } catch (e) {}
        }

        function syncBadges(unreadCount) {
          var count = Math.max(0, parseInt(unreadCount, 10) || 0);
          document.querySelectorAll(".notif-count").forEach(function (el) {
            el.textContent = count;
            el.style.display = count > 0 ? "" : "none";
          });
          var dot = document.querySelector(".notification-dot");
          if (dot) {
            dot.style.display = count > 0 ? "" : "none";
          }
          var unreadPill = document.getElementById("unreadCount");
          if (unreadPill) {
            unreadPill.textContent = count;
          }
        }

        function showSlideToast(n) {
          var card = document.createElement("div");
          card.className = "notif-slide-card";
          card.setAttribute("role", "status");
          var accent = n.iconColor || "#36a036";
          card.style.borderLeftColor = accent;
          var catLabel = categoryLabels[n.category] || "Notification";
          var href = n.link || "/notifications";

          card.innerHTML =
            '<div class="notif-slide-icon" style="background:' + escHtml(accent) + '1f;color:' + escHtml(accent) + ';">' +
              '<i class="' + escHtml(n.icon || "fa-solid fa-bell") + '"></i>' +
            '</div>' +
            '<a class="notif-slide-body" href="' + escHtml(href) + '">' +
              '<div class="notif-slide-tag">' + escHtml(catLabel) + '</div>' +
              '<div class="notif-slide-title">' + escHtml(n.title) + '</div>' +
              '<div class="notif-slide-msg">' + escHtml(n.message) + '</div>' +
            '</a>' +
            '<button type="button" class="notif-slide-close" aria-label="Dismiss notification" title="Close">' +
              '<i class="fa-solid fa-xmark"></i>' +
            '</button>' +
            '<div class="notif-slide-progress" style="background:' + escHtml(accent) + ';"></div>';

          var removed = false;
          var hideTimer = null;

          function dismiss() {
            if (removed) return;
            removed = true;
            if (hideTimer) clearTimeout(hideTimer);
            card.classList.remove("is-visible");
            card.classList.add("is-leaving");
            setTimeout(function () {
              if (card.parentNode) card.parentNode.removeChild(card);
            }, 340);
          }

          card.querySelector(".notif-slide-close").addEventListener("click", function (e) {
            e.preventDefault();
            e.stopPropagation();
            dismiss();
          });

          card.querySelector(".notif-slide-body").addEventListener("click", function () {
            try {
              fetch("/api/notifications/" + encodeURIComponent(n.id) + "/read", {
                method: "POST",
                keepalive: true,
                credentials: "same-origin",
                headers: {
                  "Content-Type": "application/json",
                  "X-CSRF-TOKEN": csrfToken
                },
                body: JSON.stringify({ _csrf_token: csrfToken })
              });
            } catch (err) {}
          });

          stackEl.appendChild(card);
          requestAnimationFrame(function () {
            requestAnimationFrame(function () {
              card.classList.add("is-visible");
            });
          });

          // Stay visible for 9 seconds (8-10s window), then slide out and remove
          hideTimer = setTimeout(dismiss, 9000);
        }

        async function pollNotifications() {
          if (isFetching) return;
          isFetching = true;
          try {
            var url = "/api/notifications/feed?limit=80" + (lastLatestId > 0 ? "&since_id=" + encodeURIComponent(lastLatestId) : "");
            var res = await fetch(url, {
              credentials: "same-origin",
              headers: { "Accept": "application/json" }
            });
            if (!res.ok) return;
            var data = await res.json();
            if (!data || !data.ok) return;

            syncBadges(data.unread_count);

            var incoming = Array.isArray(data.new_notifications) ? data.new_notifications : [];
            var seenList = getSeenIds();
            var seenSet  = new Set(seenList);

            var toToast = incoming.filter(function (item) {
              return item && !item.read && !seenSet.has(Number(item.id));
            });

            if (!firstPollDone && toToast.length > 3) {
              // On initial session burst, record older unread items so we only slide in the newest 3
              toToast.forEach(function (item) { seenSet.add(Number(item.id)); });
              toToast = toToast.slice(-3);
            } else {
              toToast.forEach(function (item) { seenSet.add(Number(item.id)); });
            }

            if (toToast.length > 0) {
              saveSeenIds(Array.from(seenSet));
              toToast.forEach(function (item, idx) {
                setTimeout(function () {
                  showSlideToast(item);
                }, idx * 240);
              });
            }

            if (data.latest_id && Number(data.latest_id) > lastLatestId) {
              lastLatestId = Number(data.latest_id);
            }

            if (firstPollDone && incoming.length > 0) {
              document.dispatchEvent(new CustomEvent("vicinity:notifications-updated", { detail: data }));
            }

            firstPollDone = true;
          } catch (e) {
            // fail silently
          } finally {
            isFetching = false;
          }
        }

        window.VicinityNotifications = {
          syncBadges: syncBadges,
          refresh: pollNotifications
        };

        pollNotifications();
        pollTimer = setInterval(pollNotifications, 4000);
        document.addEventListener("visibilitychange", function () {
          if (document.visibilityState === "visible") pollNotifications();
        });
        window.addEventListener("focus", pollNotifications);
      })();
    </script>
    <?= $this->yield('scripts') ?>
  </body>
</html>
