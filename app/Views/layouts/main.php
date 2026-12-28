<?php
  $currentUri       = request()->uri();
  $currentUser      = user();
  $unreadNotifCount = auth()->check()
    ? \App\Services\NotificationService::unreadCountForUser((int) auth()->id())
    : 0;
  $pendingRequestsCount = auth()->check()
    ? \App\Controllers\PeopleController::pendingRequestsCountForUser((int) auth()->id())
    : 0;
  $layoutPoints = auth()->check()
    ? \App\Services\PointsService::summaryForUser((int) auth()->id())
    : null;
  $layoutFlair = $layoutPoints['active_flair'] ?? null;
  $layoutFlairClass = $layoutFlair
    ? ' flair-ring-' . preg_replace('/[^a-z0-9_-]/', '', (string) $layoutFlair)
    : '';
  $layoutSettings   = auth()->check()
    ? \App\Services\UserSettingsService::getForUser((int) auth()->id())
    : ['preferences' => \App\Services\UserSettingsService::defaults()];
  $layoutCollections = auth()->check()
    ? \App\Controllers\SavedController::collectionsForUser((int) auth()->id())
    : [];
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
      .search-suggest-icon.people      { background: rgba(99, 102, 241, 0.14); color: #4f46e5; }
      .search-suggest-icon.store       { background: rgba(236, 72, 153, 0.14); color: #db2777; }
      .search-suggest-icon.businesses  { background: rgba(245, 158, 11, 0.15); color: #d97706; }
      .search-suggest-icon.events      { background: rgba(139, 92, 246, 0.14); color: #7c3aed; }
      .search-suggest-icon.news        { background: rgba(239, 68, 68, 0.14); color: #dc2626; }
      .search-suggest-icon.communities { background: rgba(14, 165, 233, 0.14); color: #0284c7; }
      .search-suggest-all-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 14px;
        border-top: 1px solid var(--border-light);
        font-size: 13px;
        font-weight: 700;
        color: var(--accent);
        text-decoration: none;
        background: var(--surface-2);
      }
      .search-suggest-all-link:hover { background: var(--accent-light); }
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

      /* Real-Time Slide-In Notification Toast Cards (Bottom Right, above Messages dock) */
      #notifToastStack {
        position: fixed;
        bottom: 64px;
        right: 20px;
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

      /* ── Docked Bottom Messages Bar & Side-by-Side Chat Modal ─────────── */
      .msg-dock-container {
        position: fixed;
        bottom: 0;
        right: 20px;
        z-index: 9100;
        display: flex;
        flex-direction: row-reverse;
        align-items: flex-end;
        gap: 14px;
        pointer-events: none;
      }
      .msg-dock,
      .msg-chat-popup {
        pointer-events: auto;
        background: var(--surface);
        border: 1px solid var(--border);
        border-bottom: none;
        border-radius: 16px 16px 0 0;
        box-shadow: 0 -6px 30px rgba(0, 0, 0, 0.14);
        display: flex;
        flex-direction: column;
        overflow: hidden;
      }
      .msg-dock {
        width: 300px;
        transform: translateY(0);
        transition: box-shadow var(--t-normal);
      }
      .msg-dock.open {
        box-shadow: 0 -10px 38px rgba(0, 0, 0, 0.2);
      }
      .msg-dock-header,
      .msg-chat-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 11px 14px;
        background: linear-gradient(135deg, var(--accent), var(--accent-dark));
        color: #fff;
        cursor: pointer;
        user-select: none;
        flex-shrink: 0;
      }
      .msg-dock-header-left,
      .msg-chat-header-left {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 0;
      }
      .msg-dock-icon {
        position: relative;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.18);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        flex-shrink: 0;
      }
      .msg-dock-title {
        font-size: 14px;
        font-weight: 700;
        letter-spacing: -0.01em;
        line-height: 1.2;
      }
      .msg-dock-counter {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 22px;
        height: 20px;
        padding: 0 7px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.22);
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        transition: background var(--t-fast), transform var(--t-fast);
      }
      .msg-dock-counter.has-unread {
        background: #ef4444;
        box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.35);
      }
      .msg-dock-chevron {
        font-size: 12px;
        opacity: 0.9;
        transition: transform 0.3s var(--ease-spring);
      }
      .msg-dock.open .msg-dock-chevron,
      .msg-chat-popup:not(.minimized) .msg-chat-chevron {
        transform: rotate(180deg);
      }
      .msg-dock-body {
        display: flex;
        flex-direction: column;
        max-height: 0;
        opacity: 0;
        overflow: hidden;
        transition: max-height 0.38s cubic-bezier(0.34, 1.32, 0.64, 1), opacity 0.22s ease;
        background: var(--surface);
      }
      .msg-dock.open .msg-dock-body {
        max-height: 430px;
        opacity: 1;
      }
      .msg-dock-search {
        padding: 10px 12px;
        border-bottom: 1px solid var(--border-light);
        position: relative;
        flex-shrink: 0;
        background: var(--surface);
      }
      .msg-dock-search-inner {
        position: relative;
        display: flex;
        align-items: center;
      }
      .msg-dock-search-inner > i {
        position: absolute;
        left: 11px;
        color: var(--text-3);
        font-size: 12px;
        pointer-events: none;
      }
      .msg-dock-search-input {
        width: 100%;
        padding: 8px 28px 8px 31px;
        border-radius: 999px;
        border: 1.5px solid var(--border);
        background: var(--surface-2);
        color: var(--text-1);
        font-size: 12.5px;
        font-family: inherit;
        transition: border-color var(--t-fast), background var(--t-fast);
      }
      .msg-dock-search-input:focus {
        outline: none;
        border-color: var(--accent);
        background: var(--surface);
      }
      .msg-dock-search-clear {
        position: absolute;
        right: 8px;
        border: none;
        background: transparent;
        color: var(--text-3);
        cursor: pointer;
        font-size: 11px;
        padding: 3px;
        border-radius: 50%;
        display: none;
      }
      .msg-dock-search-clear:hover {
        color: var(--text-1);
        background: var(--surface-3);
      }
      .msg-dock-list {
        flex: 1;
        overflow-y: auto;
        max-height: 360px;
        padding: 6px;
        display: flex;
        flex-direction: column;
        gap: 2px;
      }
      .msg-dock-contact {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 10px;
        border-radius: 12px;
        cursor: pointer;
        border-left: 3px solid transparent;
        transition: background var(--t-fast), border-color var(--t-fast);
      }
      .msg-dock-contact:hover {
        background: var(--surface-2);
      }
      .msg-dock-contact.active {
        background: var(--accent-light);
        border-left-color: var(--accent);
      }
      .msg-dock-avatar {
        position: relative;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        flex-shrink: 0;
      }
      .msg-dock-avatar-inner {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--accent), var(--accent-dark));
        color: #fff;
        font-size: 13px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
      }
      .msg-dock-avatar-inner img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
      }
      .msg-dock-contact-main {
        flex: 1;
        min-width: 0;
      }
      .msg-dock-contact-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
      }
      .msg-dock-contact-name {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--text-1);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
      }
      .msg-dock-contact-time {
        font-size: 10.5px;
        color: var(--text-3);
        flex-shrink: 0;
      }
      .msg-dock-contact-sub {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        margin-top: 2px;
      }
      .msg-dock-contact-preview {
        font-size: 12px;
        color: var(--text-3);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
      }
      .msg-dock-contact-preview.is-unread {
        color: var(--text-1);
        font-weight: 600;
      }

      /* Side-by-Side Floating Chat Popup */
      .msg-chat-popup {
        width: 345px;
        transform: translateY(110%);
        opacity: 0;
        transition: transform 0.36s cubic-bezier(0.34, 1.32, 0.64, 1), opacity 0.2s ease;
      }
      .msg-chat-popup[hidden] {
        display: none;
      }
      .msg-chat-popup.open {
        transform: translateY(0);
        opacity: 1;
      }
      .msg-chat-avatar {
        position: relative;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        flex-shrink: 0;
      }
      .msg-chat-avatar-inner {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.24);
        color: #fff;
        font-size: 11.5px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
      }
      .msg-chat-avatar-inner img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
      }
      .msg-chat-name-link {
        color: #fff;
        text-decoration: none;
        font-size: 13.5px;
        font-weight: 700;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        display: block;
        max-width: 185px;
      }
      .msg-chat-name-link:hover {
        text-decoration: underline;
      }
      .msg-chat-hdr-actions {
        display: flex;
        align-items: center;
        gap: 4px;
        flex-shrink: 0;
      }
      .msg-chat-hdr-btn {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        border: none;
        background: transparent;
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 12px;
        transition: background var(--t-fast);
      }
      .msg-chat-hdr-btn:hover {
        background: rgba(255, 255, 255, 0.2);
      }
      .msg-chat-body {
        display: flex;
        flex-direction: column;
        height: 430px;
        background: var(--surface);
        transition: height 0.3s cubic-bezier(0.34, 1.32, 0.64, 1), opacity 0.18s ease;
        overflow: hidden;
      }
      .msg-chat-popup.minimized .msg-chat-body {
        height: 0;
        opacity: 0;
      }
      .msg-chat-popup .msg-messages {
        flex: 1;
        overflow-y: auto;
        padding: 14px 12px 10px;
        display: flex;
        flex-direction: column;
        gap: 10px;
        background:
          radial-gradient(circle at 12% 10%, hsla(140, 62%, 39%, 0.055), transparent 45%),
          radial-gradient(circle at 88% 92%, hsla(140, 62%, 39%, 0.045), transparent 45%),
          var(--surface-2);
        scrollbar-width: thin;
        scrollbar-color: var(--border) transparent;
      }
      .msg-chat-popup .message {
        display: flex;
        flex-direction: column;
        max-width: 85%;
        position: relative;
        animation: msgPopIn 0.18s var(--ease-out);
      }
      @keyframes msgPopIn {
        from { opacity: 0; transform: translateY(6px) scale(0.98); }
        to   { opacity: 1; transform: translateY(0) scale(1); }
      }
      .msg-chat-popup .message.sent {
        align-self: flex-end;
        align-items: flex-end;
      }
      .msg-chat-popup .message.received {
        align-self: flex-start;
        align-items: flex-start;
      }
      .msg-bubble-row {
        display: flex;
        align-items: center;
        gap: 6px;
        max-width: 100%;
      }
      .msg-chat-popup .message.sent .msg-bubble-row {
        flex-direction: row-reverse;
      }
      .msg-chat-popup .msg-bubble {
        padding: 9px 13px;
        border-radius: 18px;
        font-size: 13.2px;
        line-height: 1.45;
        word-break: break-word;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
        max-width: 100%;
      }
      .msg-chat-popup .msg-bubble.has-media {
        padding: 5px;
      }
      .msg-chat-popup .msg-bubble.has-media .msg-caption {
        padding: 6px 8px 3px;
      }
      .msg-chat-popup .message.sent .msg-bubble {
        background: linear-gradient(135deg, var(--accent) 0%, var(--accent-dark) 100%);
        color: #fff;
        border-bottom-right-radius: 5px;
        box-shadow: 0 3px 10px hsla(140, 62%, 35%, 0.22);
      }
      .msg-chat-popup .message.received .msg-bubble {
        background: var(--surface);
        color: var(--text-1);
        border: 1px solid var(--border);
        border-bottom-left-radius: 5px;
      }
      .msg-chat-popup .msg-reply-quote {
        font-size: 11px;
        line-height: 1.35;
        padding: 5px 9px;
        margin-bottom: 5px;
        border-radius: 9px;
        border-left: 3px solid rgba(255, 255, 255, 0.72);
        background: rgba(255, 255, 255, 0.16);
        max-width: 220px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
      }
      .msg-chat-popup .message.received .msg-reply-quote {
        border-left-color: var(--accent);
        background: var(--accent-light);
        color: var(--text-2);
      }
      .msg-media-img {
        display: block;
        width: 100%;
        max-width: 230px;
        max-height: 210px;
        object-fit: cover;
        border-radius: 13px;
        cursor: zoom-in;
        background: rgba(0, 0, 0, 0.08);
      }
      .msg-media-video {
        display: block;
        width: 232px;
        max-width: 100%;
        max-height: 200px;
        border-radius: 13px;
        background: #000;
      }
      .msg-media-audio {
        display: block;
        width: 220px;
        max-width: 100%;
        height: 36px;
        margin: 2px 0;
      }
      .msg-doc-card {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 8px 10px;
        border-radius: 12px;
        text-decoration: none;
        background: rgba(255, 255, 255, 0.16);
        color: #fff;
        min-width: 175px;
        max-width: 235px;
        transition: background var(--t-fast);
      }
      .msg-doc-card:hover { background: rgba(255, 255, 255, 0.24); }
      .msg-chat-popup .message.received .msg-doc-card {
        background: var(--surface-2);
        color: var(--text-1);
        border: 1px solid var(--border);
      }
      .msg-chat-popup .message.received .msg-doc-card:hover {
        border-color: var(--accent);
        background: var(--accent-light);
      }
      .msg-doc-icon-box {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: rgba(255, 255, 255, 0.22);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
      }
      .msg-chat-popup .message.received .msg-doc-icon-box {
        background: var(--accent-light);
        color: var(--accent-dark);
      }
      [data-theme="dark"] .msg-chat-popup .message.received .msg-doc-icon-box {
        color: #4ade80;
      }
      .msg-doc-meta {
        flex: 1;
        min-width: 0;
      }
      .msg-doc-name {
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        line-height: 1.25;
      }
      .msg-doc-ext {
        font-size: 10px;
        opacity: 0.78;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-top: 1px;
      }
      .msg-share-card {
        display: block;
        padding: 8px 10px;
        border-radius: 11px;
        background: rgba(255, 255, 255, 0.16);
        color: #fff;
        text-decoration: none;
        font-size: 11.5px;
        min-width: 170px;
      }
      .msg-chat-popup .message.received .msg-share-card {
        background: var(--surface-2);
        border: 1px solid var(--border);
        color: var(--text-1);
      }
      .msg-reactions-row {
        display: flex;
        flex-wrap: wrap;
        gap: 3px;
        margin-top: -4px;
        padding: 0 6px;
        position: relative;
        z-index: 2;
      }
      .msg-rx-pill {
        border: 1px solid var(--border);
        background: var(--surface);
        color: var(--text-1);
        border-radius: 999px;
        padding: 1px 6px;
        font-size: 10.5px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
      }
      .msg-rx-pill.mine {
        border-color: var(--accent);
        background: var(--accent-light);
      }
      .msg-chat-popup .msg-time {
        font-size: 10px;
        color: var(--text-3);
        margin-top: 3px;
        padding: 0 4px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
      }
      .msg-chat-popup .msg-actions-row {
        display: inline-flex;
        align-items: center;
        gap: 2px;
        padding: 2px 5px;
        border-radius: 999px;
        background: var(--surface);
        border: 1px solid var(--border-light);
        box-shadow: var(--shadow-xs);
        opacity: 0;
        pointer-events: none;
        transform: scale(0.92);
        transition: opacity var(--t-fast), transform var(--t-fast);
        flex-shrink: 0;
      }
      .msg-chat-popup .message:hover .msg-actions-row,
      .msg-chat-popup .message:focus-within .msg-actions-row {
        opacity: 1;
        pointer-events: auto;
        transform: scale(1);
      }
      .msg-act-mini {
        width: 22px;
        height: 22px;
        border: none;
        background: transparent;
        color: var(--text-2);
        border-radius: 50%;
        cursor: pointer;
        font-size: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background var(--t-fast), color var(--t-fast);
      }
      .msg-act-mini:hover {
        background: var(--accent-light);
        color: var(--accent-dark);
      }
      .msg-act-mini.danger:hover {
        background: var(--danger-light);
        color: var(--danger);
      }
      .msg-typing-indicator {
        display: none;
        align-items: center;
        gap: 6px;
        padding: 5px 8px 0;
        font-size: 11px;
        font-weight: 600;
        color: var(--accent);
        background: transparent;
        line-height: 1.2;
      }
      .msg-typing-dots { display: inline-flex; gap: 3px; }
      .msg-typing-dots span {
        width: 5px; height: 5px; border-radius: 50%; background: var(--accent);
        animation: msgDotBounce 1.2s infinite ease-in-out;
      }
      .msg-typing-dots span:nth-child(2) { animation-delay: 0.15s; }
      .msg-typing-dots span:nth-child(3) { animation-delay: 0.3s; }
      @keyframes msgDotBounce {
        0%, 80%, 100% { transform: scale(0.7); opacity: 0.4; }
        40% { transform: scale(1.1); opacity: 1; }
      }
      .msg-chat-composer-bar {
        display: none;
        padding: 7px 12px;
        font-size: 11.5px;
        color: var(--text-1);
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        border-top: 1px solid var(--border-light);
      }
      .msg-chat-composer-bar.reply { background: var(--accent-light); }
      .msg-chat-composer-bar.attach {
        background: var(--surface);
        flex-direction: column;
        align-items: stretch;
        gap: 5px;
      }
      .msg-attach-row {
        display: flex;
        align-items: center;
        gap: 9px;
      }
      .msg-attach-thumb {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        background: var(--accent-light);
        color: var(--accent-dark);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
        font-size: 15px;
      }
      .msg-attach-thumb img, .msg-attach-thumb video {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
      }
      .msg-attach-info { flex: 1; min-width: 0; }
      .msg-attach-name {
        font-size: 12px;
        font-weight: 700;
        color: var(--text-1);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
      }
      .msg-attach-status {
        font-size: 10.5px;
        color: var(--text-3);
      }
      .msg-attach-status.err { color: var(--danger); font-weight: 600; }
      .msg-attach-status.ok  { color: var(--accent); font-weight: 600; }
      .msg-attach-progress {
        height: 3px;
        width: 100%;
        border-radius: 999px;
        background: var(--surface-3);
        overflow: hidden;
      }
      .msg-attach-progress > div {
        height: 100%;
        width: 0%;
        background: var(--accent);
        transition: width 0.14s ease;
      }

      /* Modern Pill Composer */
      .msg-chat-composer-wrap {
        padding: 9px 10px 10px;
        border-top: 1px solid var(--border-light);
        background: var(--surface);
        flex-shrink: 0;
      }
      .msg-chat-input-area {
        display: flex;
        align-items: center;
        gap: 4px;
        padding: 4px 4px 4px 6px;
        border-radius: 999px;
        border: 1.5px solid var(--border);
        background: var(--surface-2);
        transition: border-color var(--t-fast), background var(--t-fast), box-shadow var(--t-fast);
      }
      .msg-chat-input-area:focus-within {
        border-color: var(--accent);
        background: var(--surface);
        box-shadow: 0 0 0 3px var(--accent-light);
      }
      .msg-chat-attach-btn {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: var(--text-2);
        cursor: pointer;
        flex-shrink: 0;
        font-size: 13.5px;
        transition: background var(--t-fast), color var(--t-fast);
      }
      .msg-chat-attach-btn:hover {
        background: var(--accent-light);
        color: var(--accent-dark);
      }
      [data-theme="dark"] .msg-chat-attach-btn:hover { color: #4ade80; }
      .msg-chat-input {
        flex: 1;
        min-width: 0;
        padding: 6px 8px;
        border: none;
        background: transparent;
        color: var(--text-1);
        font-size: 13px;
        font-family: inherit;
      }
      .msg-chat-input:focus { outline: none; }
      .msg-chat-send-btn {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: none;
        background: linear-gradient(135deg, var(--accent), var(--accent-dark));
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
        font-size: 13px;
        box-shadow: 0 2px 8px hsla(140, 62%, 35%, 0.28);
        transition: transform var(--t-fast), filter var(--t-fast);
      }
      .msg-chat-send-btn:hover:not(:disabled) {
        transform: scale(1.06);
        filter: brightness(1.05);
      }
      .msg-chat-send-btn:disabled { opacity: 0.45; cursor: not-allowed; box-shadow: none; }

      /* Image Zoom Lightbox for Chat */
      #msgMediaLightbox {
        position: fixed;
        inset: 0;
        z-index: 9850;
        background: rgba(8, 12, 10, 0.86);
        backdrop-filter: blur(6px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        cursor: zoom-out;
      }
      #msgMediaLightbox.open { display: flex; }
      #msgMediaLightbox img {
        max-width: min(92vw, 960px);
        max-height: 88vh;
        border-radius: 14px;
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.5);
      }
      @media (max-width: 768px) {
        .msg-dock-container {
          right: 10px;
          left: 10px;
          bottom: 68px;
          justify-content: flex-end;
        }
        .msg-dock {
          width: min(100%, 300px);
        }
        .msg-chat-popup {
          position: fixed;
          left: 10px;
          right: 10px;
          bottom: 68px;
          width: auto;
          z-index: 9120;
        }
      }

      /* Header Right – Cohesive, Uncluttered Action Bar */
      .header-right {
        display: flex;
        align-items: center;
        gap: 8px;
      }
      .header-actions-group {
        display: flex;
        align-items: center;
        gap: 6px;
      }
      .header-divider {
        width: 1px;
        height: 22px;
        background: var(--border);
        margin: 0 2px;
        flex-shrink: 0;
        opacity: 0.85;
      }
      .header-right .create-wrapper {
        margin-left: 0;
      }
      .header-right .create-btn {
        height: 36px;
        padding: 0 14px;
        border-radius: var(--r-full);
        font-size: 13px;
        font-weight: 600;
        gap: 6px;
        box-shadow: 0 2px 10px hsla(140, 62%, 39%, 0.24);
      }
      .header-right .create-btn:hover {
        box-shadow: 0 4px 14px hsla(140, 62%, 39%, 0.34);
      }

      /* Header Store Link (Ghost pill matching 36px height) */
      .header-store-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        height: 36px;
        padding: 0 13px;
        border-radius: var(--r-full);
        border: 1px solid transparent;
        background: transparent;
        color: var(--text-2);
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: background var(--t-fast), color var(--t-fast), border-color var(--t-fast);
        white-space: nowrap;
      }
      .header-store-link i {
        color: var(--text-3);
        font-size: 13.5px;
        transition: color var(--t-fast);
      }
      .header-store-link:hover {
        background: var(--surface-2);
        color: var(--text-1);
      }
      .header-store-link:hover i {
        color: var(--accent);
      }
      .header-store-link.active {
        background: var(--accent-light);
        border-color: transparent;
        color: var(--accent-dark);
      }
      .header-store-link.active i {
        color: var(--accent);
      }
      [data-theme="dark"] .header-store-link:hover {
        background: rgba(255, 255, 255, 0.06);
        color: var(--text-1);
      }
      [data-theme="dark"] .header-store-link.active {
        color: #4ade80;
      }
      [data-theme="dark"] .header-store-link.active i {
        color: #4ade80;
      }

      /* Notification Bell (36x36 circle matching header rhythm) */
      .header-right .notification-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: var(--r-full);
        background: transparent;
        color: var(--text-2);
        position: relative;
        transition: background var(--t-fast), color var(--t-fast);
        flex-shrink: 0;
      }
      .header-right .notification-btn i {
        font-size: 16px;
        position: relative;
      }
      .header-right .notification-btn:hover {
        background: var(--surface-2);
        color: var(--text-1);
      }
      [data-theme="dark"] .header-right .notification-btn:hover {
        background: rgba(255, 255, 255, 0.06);
      }
      .header-right .notification-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--danger);
        border: 2px solid var(--surface);
        position: absolute;
        top: -2px;
        right: -2px;
        pointer-events: none;
      }

      /* Account Chip (clean ghost pill, no heavy outer box) */
      .header-right .account-profile {
        height: 36px;
        padding: 3px 10px 3px 4px;
        border: 1px solid transparent;
        border-radius: var(--r-full);
        background: transparent;
        box-shadow: none;
        gap: 8px;
        transition: background var(--t-fast), border-color var(--t-fast);
      }
      .header-right .account-profile:hover,
      .header-right .account-wrapper.open .account-profile {
        background: var(--surface-2);
        border-color: var(--border-light);
        box-shadow: none;
      }
      [data-theme="dark"] .header-right .account-profile:hover,
      [data-theme="dark"] .header-right .account-wrapper.open .account-profile {
        background: rgba(255, 255, 255, 0.06);
        border-color: var(--border);
      }
      .header-right .profile-initial {
        width: 28px;
        height: 28px;
      }
      .header-right .profile-name {
        font-size: 13px;
        font-weight: 600;
        max-width: 120px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
      }

      @media (max-width: 640px) {
        .header-right { gap: 4px; }
        .header-actions-group { gap: 2px; }
        .header-divider { display: none; }
        .header-store-link span { display: none; }
        .header-store-link { width: 36px; padding: 0; justify-content: center; }
        .header-right .create-btn { width: 36px; padding: 0; justify-content: center; }
        .header-right .account-profile { padding: 3px; gap: 0; }
        .header-right .acc-chevron { display: none; }
      }

      /* ── Grouped, Decluttered Sidebar Navigation ─────────────────── */
      .sidebar-group-label {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--text-3);
        padding: 10px 12px 4px;
        margin: 0;
        user-select: none;
      }
      .sidebar-divider {
        height: 1px;
        background: var(--border-light);
        margin: 8px 10px;
        border: none;
      }
      main aside a:not(.create-post):not(.sidebar-back-link):not(.sidebar-footer-link),
      .sidebar-nav a:not(.sidebar-footer-link) {
        padding: 8px 12px;
        gap: 10px;
      }
      main aside a:not(.create-post):not(.sidebar-back-link):not(.sidebar-footer-link) i,
      .sidebar-nav a:not(.sidebar-footer-link) i {
        color: var(--text-3);
      }
      main aside a.current:not(.create-post):not(.sidebar-footer-link),
      .sidebar-nav a.current:not(.sidebar-footer-link) {
        color: var(--accent-dark);
      }
      main aside a.current:not(.create-post):not(.sidebar-footer-link) i,
      .sidebar-nav a.current:not(.sidebar-footer-link) i {
        color: var(--accent) !important;
      }
      [data-theme="dark"] main aside a.current:not(.create-post):not(.sidebar-footer-link),
      [data-theme="dark"] .sidebar-nav a.current:not(.sidebar-footer-link) {
        color: #4ade80;
      }
      [data-theme="dark"] main aside a.current:not(.create-post):not(.sidebar-footer-link) i,
      [data-theme="dark"] .sidebar-nav a.current:not(.sidebar-footer-link) i {
        color: #4ade80 !important;
      }
      .sidebar-more-toggle {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        padding: 8px 12px;
        border: none;
        border-radius: var(--r-sm);
        background: transparent;
        color: var(--text-2);
        font-size: 13px;
        font-weight: 500;
        font-family: inherit;
        cursor: pointer;
        transition: background var(--t-fast), color var(--t-fast);
      }
      .sidebar-more-toggle:hover {
        background: var(--surface-2);
        color: var(--text-1);
      }
      .sidebar-more-toggle-left {
        display: inline-flex;
        align-items: center;
        gap: 10px;
      }
      .sidebar-more-toggle-left i {
        width: 18px;
        text-align: center;
        font-size: 14px;
        color: var(--text-3);
        transition: color var(--t-fast);
      }
      .sidebar-more-toggle:hover .sidebar-more-toggle-left i,
      .sidebar-more-toggle.is-open .sidebar-more-toggle-left i {
        color: var(--accent);
      }
      .sidebar-more-chevron {
        font-size: 11px;
        color: var(--text-3);
        transition: transform 0.2s ease;
      }
      .sidebar-more-toggle.is-open .sidebar-more-chevron {
        transform: rotate(180deg);
      }
      .sidebar-more-panel {
        display: none;
        flex-direction: column;
        gap: 2px;
        padding: 2px 0 2px 10px;
        margin-left: 10px;
        border-left: 1.5px solid var(--border-light);
      }
      .sidebar-more-panel.is-open {
        display: flex;
      }
      main aside .sidebar-more-panel a,
      .sidebar-nav .sidebar-more-panel a {
        font-size: 12.75px;
        padding: 6.5px 10px;
      }
      main aside .sidebar-footer-links,
      .mobile-sidebar .sidebar-footer-links {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 2px 6px;
        margin-top: auto;
        padding: 12px 10px 4px;
        font-size: 11px;
        color: var(--text-3);
      }
      main aside .sidebar-footer-links a.sidebar-footer-link,
      .mobile-sidebar .sidebar-footer-links a.sidebar-footer-link {
        display: inline;
        padding: 0;
        border-radius: 0;
        background: transparent !important;
        color: var(--text-3);
        font-size: 11px;
        font-weight: 500;
        text-decoration: none;
        line-height: 1.5;
      }
      main aside .sidebar-footer-links a.sidebar-footer-link:hover,
      .mobile-sidebar .sidebar-footer-links a.sidebar-footer-link:hover {
        color: var(--accent);
        text-decoration: underline;
      }
      .sidebar-footer-sep {
        opacity: 0.55;
        user-select: none;
      }
      .acc-verify-pill {
        margin-left: auto;
        font-size: 10px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: var(--r-full);
        text-transform: uppercase;
        letter-spacing: 0.04em;
        background: var(--surface-3);
        color: var(--text-2);
      }
      .acc-verify-pill.is-verified {
        background: var(--accent-light);
        color: var(--accent-dark);
      }
      [data-theme="dark"] .acc-verify-pill.is-verified {
        color: #4ade80;
      }

      /* Save-to-Folder Popover (beside clicked Save button) */
      .save-folder-popover {
        position: fixed;
        z-index: 9550;
        width: 245px;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--r-lg);
        box-shadow: var(--shadow-xl);
        padding: 8px;
      }
      .save-folder-popover[hidden] { display: none; }
      .save-folder-pop-title {
        padding: 6px 8px 6px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--text-3);
        border-bottom: 1px solid var(--border-light);
        margin-bottom: 4px;
      }
      .save-folder-opt {
        width: 100%;
        border: none;
        background: transparent;
        color: var(--text-1);
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        padding: 8px 10px;
        border-radius: var(--r-sm);
        display: flex;
        align-items: center;
        gap: 9px;
        cursor: pointer;
        text-align: left;
        transition: background var(--t-fast);
      }
      .save-folder-opt:hover { background: var(--accent-light); color: var(--accent-dark); }
      [data-theme="dark"] .save-folder-opt:hover { color: #4ade80; }
      .save-folder-opt.danger { color: var(--danger); }
      .save-folder-opt.danger:hover { background: var(--danger-light); color: var(--danger); }
      .save-folder-divider { height: 1px; background: var(--border-light); margin: 4px 0; }

      /* Vicinity Points & Profile Flair Rings */
      .flair-ring-emerald {
        box-shadow: 0 0 0 2.5px var(--surface), 0 0 0 4.5px #10b981 !important;
      }
      .flair-ring-gold {
        box-shadow: 0 0 0 2.5px var(--surface), 0 0 0 4.5px #f59e0b, 0 0 12px rgba(245, 158, 11, 0.35) !important;
      }
      .flair-ring-star {
        box-shadow: 0 0 0 2.5px var(--surface), 0 0 0 4.5px #8b5cf6, 0 0 12px rgba(139, 92, 246, 0.35) !important;
      }
      .acc-points-card {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin: 8px 10px 6px;
        padding: 10px 12px;
        border-radius: 12px;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.12), rgba(245, 158, 11, 0.08));
        border: 1px solid rgba(16, 185, 129, 0.28);
        text-decoration: none;
        color: var(--text-1);
        transition: transform 0.15s ease, border-color 0.15s ease;
      }
      .acc-points-card:hover {
        transform: translateY(-1px);
        border-color: var(--accent);
      }
      .acc-points-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
      }
      .acc-points-bal {
        font-size: 14px;
        font-weight: 800;
        color: var(--accent-dark);
        display: inline-flex;
        align-items: center;
        gap: 5px;
      }
      [data-theme="dark"] .acc-points-bal { color: #4ade80; }
      .acc-points-tier {
        font-size: 10.5px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 999px;
        background: var(--surface);
        color: var(--text-2);
        border: 1px solid var(--border);
      }
      .acc-points-sub {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 11px;
        font-weight: 600;
        color: var(--text-2);
      }
      .acc-points-shop-cta {
        color: var(--accent);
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
          <div class="header-actions-group">
            <a href="/store" class="header-store-link<?= str_starts_with($currentUri, '/store') ? ' active' : '' ?>" aria-label="Store" title="Vicinity Store">
              <i class="fa-solid fa-bag-shopping"></i>
              <span>Store</span>
            </a>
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
                <a href="/store/create" class="create-item" role="menuitem">
                  <i class="fa-solid fa-bag-shopping"></i>
                  <span>Store Listing</span>
                </a>
                <div class="create-divider"></div>
                <a href="/community/create" class="create-item" role="menuitem">
                  <i class="fa-solid fa-people-roof"></i>
                  <span>Community</span>
                </a>
              </div>
            </div>
            <a href="/notifications" class="notification-btn" aria-label="Notifications" title="Notifications" style="text-decoration:none;">
              <i class="fa-regular fa-bell"><span class="notification-dot" style="<?= $unreadNotifCount > 0 ? '' : 'display:none;' ?>"></span></i>
            </a>
          </div>
          <span class="header-divider" aria-hidden="true"></span>
          <div class="account-wrapper">
            <button
              class="account-profile"
              id="accountToggle"
              aria-label="Account menu"
              aria-haspopup="true"
              aria-expanded="false"
            >
              <p class="profile-initial<?= e($layoutFlairClass) ?>" id="headerProfileAvatar">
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
                <div class="acc-avatar<?= e($layoutFlairClass) ?>" id="dropdownUserAvatar">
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
              <?php if ($layoutPoints): ?>
                <a href="/points" class="acc-points-card" role="menuitem">
                  <div class="acc-points-top">
                    <span class="acc-points-bal">
                      <i class="fa-solid fa-coins" style="color:#f59e0b;"></i>
                      <?= (int) ($layoutPoints['balance'] ?? 0) ?> pts
                    </span>
                    <span class="acc-points-tier">
                      <i class="fa-solid <?= e($layoutPoints['tier']['icon'] ?? 'fa-seedling') ?>"></i>
                      <?= e($layoutPoints['tier']['label'] ?? 'New Neighbor') ?>
                    </span>
                  </div>
                  <div class="acc-points-sub">
                    <span><?= (int) ($layoutPoints['weekly'] ?? 0) ?> pts this week</span>
                    <span class="acc-points-shop-cta">Point Shop &rarr;</span>
                  </div>
                </a>
                <?php if ($currentUser): ?>
                  <a href="/people/<?= (int) $currentUser->id ?>" class="acc-item" role="menuitem">
                    <i class="fa-regular fa-id-badge"></i>
                    <span>My Profile</span>
                  </a>
                  <?php if (method_exists($currentUser, 'isStaff') && $currentUser->isStaff()): ?>
                    <a href="/admin" class="acc-item" role="menuitem" style="color:var(--accent-dark);font-weight:700;">
                      <i class="fa-solid fa-shield-halved" style="color:var(--accent);"></i>
                      <span>Admin Dashboard</span>
                    </a>
                  <?php endif; ?>
                <?php endif; ?>
              <?php endif; ?>
              <a
                href="/notifications"
                class="acc-item notifications"
                role="menuitem"
              >
                <i class="fa-solid fa-bell"></i>
                <span>Notifications</span>
                <span class="notif-count" style="<?= $unreadNotifCount > 0 ? '' : 'display:none;' ?>"><?= $unreadNotifCount ?></span>
              </a>
              <a href="/verification" class="acc-item" role="menuitem">
                <i class="fa-solid fa-circle-check"></i>
                <span>Verification</span>
                <?php $accIsVerified = !empty($currentUser->is_verified); ?>
                <span class="acc-verify-pill<?= $accIsVerified ? ' is-verified' : '' ?>">
                  <?= $accIsVerified ? 'Verified' : 'Verify' ?>
                </span>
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
        <form action="/search" method="GET" class="header-search" id="headerSearchForm" autocomplete="off">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input
            type="text"
            id="headerSearchInput"
            name="q"
            placeholder="Search posts, people, store, businesses, events, news..."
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
      <?php
        $moreRoutes = ['/admin', '/points', '/verification', '/about', '/help', '/contact', '/report-bug', '/guidelines', '/terms', '/privacy'];
        $moreIsActive = false;
        foreach ($moreRoutes as $mr) {
            if (str_starts_with($currentUri, $mr)) {
                $moreIsActive = true;
                break;
            }
        }
      ?>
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

        <p class="sidebar-group-label">Neighborhood</p>
        <a href="/home" class="<?= $currentUri === '/home' ? 'current' : '' ?>">
          <i class="fa-solid fa-home"></i>Home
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
        <a href="/news" class="<?= str_starts_with($currentUri, '/news') || str_starts_with($currentUri, '/pulse') ? 'current' : '' ?>">
          <i class="fa-solid fa-newspaper"></i>News
        </a>

        <hr class="sidebar-divider" />
        <p class="sidebar-group-label">Explore</p>
        <a href="/businesses" class="<?= str_starts_with($currentUri, '/businesses') ? 'current' : '' ?>">
          <i class="fa-solid fa-store"></i>Business
        </a>
        <a href="/saved" class="<?= $currentUri === '/saved' ? 'current' : '' ?>">
          <i class="fa-solid fa-bookmark"></i>Saved
        </a>

        <button type="button"
                class="sidebar-more-toggle js-sidebar-more-toggle<?= $moreIsActive ? ' is-open' : '' ?>"
                aria-expanded="<?= $moreIsActive ? 'true' : 'false' ?>"
                aria-controls="desktopSidebarMore">
          <span class="sidebar-more-toggle-left">
            <i class="fa-solid fa-ellipsis"></i>
            <span>More</span>
          </span>
          <i class="fa-solid fa-chevron-down sidebar-more-chevron"></i>
        </button>
        <div class="sidebar-more-panel<?= $moreIsActive ? ' is-open' : '' ?>" id="desktopSidebarMore">
          <?php if ($currentUser && method_exists($currentUser, 'isStaff') && $currentUser->isStaff()): ?>
            <a href="/admin" class="<?= str_starts_with($currentUri, '/admin') ? 'current' : '' ?>">
              <i class="fa-solid fa-shield-halved"></i>Admin Dashboard
            </a>
          <?php endif; ?>
          <a href="/points" class="<?= str_starts_with($currentUri, '/points') ? 'current' : '' ?>">
            <i class="fa-solid fa-coins"></i>Point Shop
          </a>
          <a href="/verification" class="<?= str_starts_with($currentUri, '/verification') ? 'current' : '' ?>">
            <i class="fa-solid fa-circle-check"></i>Verification
          </a>
          <a href="/about" class="<?= $currentUri === '/about' ? 'current' : '' ?>">
            <i class="fa-solid fa-info-circle"></i>About Vicinity
          </a>
          <a href="/help" class="<?= str_starts_with($currentUri, '/help') ? 'current' : '' ?>">
            <i class="fa-solid fa-circle-question"></i>Help Center
          </a>
          <a href="/contact" class="<?= str_starts_with($currentUri, '/contact') ? 'current' : '' ?>">
            <i class="fa-solid fa-envelope"></i>Contact
          </a>
          <a href="/report-bug" class="<?= str_starts_with($currentUri, '/report-bug') ? 'current' : '' ?>">
            <i class="fa-solid fa-bug"></i>Report a Bug
          </a>
        </div>

        <a href="/posts/create" class="create-post">
          <i class="fa-solid fa-leaf"></i>Create Post
        </a>

        <div class="sidebar-footer-links" aria-label="Secondary links">
          <a href="/about" class="sidebar-footer-link">About</a>
          <span class="sidebar-footer-sep">&middot;</span>
          <a href="/help" class="sidebar-footer-link">Help</a>
          <span class="sidebar-footer-sep">&middot;</span>
          <a href="/privacy" class="sidebar-footer-link">Privacy</a>
          <span class="sidebar-footer-sep">&middot;</span>
          <a href="/terms" class="sidebar-footer-link">Terms</a>
        </div>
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
          <?php
            $mobMoreRoutes = ['/admin', '/points', '/verification', '/about', '/help', '/contact', '/report-bug', '/guidelines', '/terms', '/privacy'];
            $mobMoreActive = false;
            foreach ($mobMoreRoutes as $mr) {
                if (str_starts_with($currentUri, $mr)) {
                    $mobMoreActive = true;
                    break;
                }
            }
          ?>
          <p class="sidebar-group-label">Neighborhood</p>
          <a href="/home" class="<?= $currentUri === '/home' ? 'current' : '' ?>">
            <i class="fa-solid fa-home"></i>Home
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
          <a href="/news" class="<?= str_starts_with($currentUri, '/news') || str_starts_with($currentUri, '/pulse') ? 'current' : '' ?>">
            <i class="fa-solid fa-newspaper"></i>News
          </a>

          <hr class="sidebar-divider" />
          <p class="sidebar-group-label">Explore</p>
          <a href="/businesses" class="<?= str_starts_with($currentUri, '/businesses') ? 'current' : '' ?>">
            <i class="fa-solid fa-store"></i>Business
          </a>
          <a href="/saved" class="<?= $currentUri === '/saved' ? 'current' : '' ?>">
            <i class="fa-solid fa-bookmark"></i>Saved
          </a>

          <button type="button"
                  class="sidebar-more-toggle js-sidebar-more-toggle<?= $mobMoreActive ? ' is-open' : '' ?>"
                  aria-expanded="<?= $mobMoreActive ? 'true' : 'false' ?>"
                  aria-controls="mobileSidebarMore">
            <span class="sidebar-more-toggle-left">
              <i class="fa-solid fa-ellipsis"></i>
              <span>More</span>
            </span>
            <i class="fa-solid fa-chevron-down sidebar-more-chevron"></i>
          </button>
          <div class="sidebar-more-panel<?= $mobMoreActive ? ' is-open' : '' ?>" id="mobileSidebarMore">
            <?php if ($currentUser && method_exists($currentUser, 'isStaff') && $currentUser->isStaff()): ?>
              <a href="/admin" class="<?= str_starts_with($currentUri, '/admin') ? 'current' : '' ?>">
                <i class="fa-solid fa-shield-halved"></i>Admin Dashboard
              </a>
            <?php endif; ?>
            <a href="/points" class="<?= str_starts_with($currentUri, '/points') ? 'current' : '' ?>">
              <i class="fa-solid fa-coins"></i>Point Shop
            </a>
            <a href="/verification" class="<?= str_starts_with($currentUri, '/verification') ? 'current' : '' ?>">
              <i class="fa-solid fa-circle-check"></i>Verification
            </a>
            <a href="/about" class="<?= $currentUri === '/about' ? 'current' : '' ?>">
              <i class="fa-solid fa-info-circle"></i>About Vicinity
            </a>
            <a href="/help" class="<?= str_starts_with($currentUri, '/help') ? 'current' : '' ?>">
              <i class="fa-solid fa-circle-question"></i>Help Center
            </a>
            <a href="/contact" class="<?= str_starts_with($currentUri, '/contact') ? 'current' : '' ?>">
              <i class="fa-solid fa-envelope"></i>Contact
            </a>
            <a href="/report-bug" class="<?= str_starts_with($currentUri, '/report-bug') ? 'current' : '' ?>">
              <i class="fa-solid fa-bug"></i>Report a Bug
            </a>
          </div>
        </div>

        <div class="sidebar-footer-links" aria-label="Secondary links">
          <a href="/about" class="sidebar-footer-link">About</a>
          <span class="sidebar-footer-sep">&middot;</span>
          <a href="/help" class="sidebar-footer-link">Help</a>
          <span class="sidebar-footer-sep">&middot;</span>
          <a href="/privacy" class="sidebar-footer-link">Privacy</a>
          <span class="sidebar-footer-sep">&middot;</span>
          <a href="/terms" class="sidebar-footer-link">Terms</a>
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

    <!-- Docked Bottom Messages Bar + Side-by-Side Chat Modal -->
    <?php if (auth()->check()): ?>
    <div class="msg-dock-container" id="msgDockContainer">
      <!-- Far-right resting dock: Messages + counter (springs up when clicked) -->
      <section class="msg-dock" id="msgDock" aria-label="Messages">
        <div class="msg-dock-header" id="msgDockToggle" role="button" tabindex="0" aria-expanded="false" aria-controls="msgDockBody">
          <div class="msg-dock-header-left">
            <span class="msg-dock-icon">
              <i class="fa-solid fa-comment-dots"></i>
            </span>
            <span class="msg-dock-title">Messages</span>
            <span class="msg-dock-counter" id="msgDockCounter" title="Friends / unread count">0</span>
          </div>
          <i class="fa-solid fa-chevron-up msg-dock-chevron" aria-hidden="true"></i>
        </div>
        <div class="msg-dock-body" id="msgDockBody">
          <div class="msg-dock-search">
            <div class="msg-dock-search-inner">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input
                type="text"
                class="msg-dock-search-input"
                id="msgContactSearch"
                placeholder="Search by name or @handle..."
                autocomplete="off"
                aria-label="Search friends by name or handle"
              />
              <button type="button" class="msg-dock-search-clear" id="msgContactSearchClear" aria-label="Clear search">
                <i class="fa-solid fa-xmark"></i>
              </button>
            </div>
          </div>
          <div class="msg-dock-list" id="msgContacts"></div>
        </div>
      </section>

      <!-- Side-by-side chat modal (opens to the left of Messages dock when a contact is clicked) -->
      <section class="msg-chat-popup" id="msgChatPopup" aria-label="Direct chat" hidden>
        <div class="msg-chat-header" id="msgChatHeader">
          <div class="msg-chat-header-left">
            <div class="msg-chat-avatar">
              <div class="msg-chat-avatar-inner" id="msgChatAvatar">?</div>
              <span class="contact-online-dot" id="msgChatAvatarDot"></span>
            </div>
            <div style="min-width:0;">
              <a href="/people" class="msg-chat-name-link" id="msgHeaderName" onclick="event.stopPropagation();">Chat</a>
              <div class="msg-header-status" id="msgHeaderStatus">
                <span class="msg-status-dot" id="msgHeaderStatusDot"></span>
                <span id="msgHeaderStatusText">Offline</span>
              </div>
            </div>
          </div>
          <div class="msg-chat-hdr-actions">
            <button type="button" class="msg-chat-hdr-btn" id="msgChatMinimize" aria-label="Minimize chat" title="Minimize">
              <i class="fa-solid fa-chevron-down msg-chat-chevron"></i>
            </button>
            <button type="button" class="msg-chat-hdr-btn" id="msgClose" aria-label="Close chat" title="Close">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
        </div>
        <div class="msg-chat-body" id="msgChatBody">
          <div class="msg-messages" id="msgMessages">
            <div class="msg-empty-state">Select a friend from Messages to start chatting.</div>
          </div>
          <div class="msg-chat-composer-bar reply" id="msgReplyBar">
            <span id="msgReplyText" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"></span>
            <button type="button" id="msgReplyCancel" style="border:none;background:transparent;color:var(--text-2);cursor:pointer;"><i class="fa-solid fa-xmark"></i></button>
          </div>
          <div class="msg-chat-composer-bar attach" id="msgAttachBar">
            <div class="msg-attach-row">
              <div class="msg-attach-thumb" id="msgAttachThumb"><i class="fa-solid fa-paperclip"></i></div>
              <div class="msg-attach-info">
                <div class="msg-attach-name" id="msgAttachText">Preparing attachment...</div>
                <div class="msg-attach-status" id="msgAttachStatus">0%</div>
              </div>
              <button type="button" id="msgAttachCancel" aria-label="Remove attachment" style="border:none;background:transparent;color:#ef4444;cursor:pointer;font-size:13px;padding:4px;"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="msg-attach-progress" id="msgAttachProgressWrap"><div id="msgAttachProgressFill"></div></div>
          </div>
          <div class="msg-chat-composer-wrap">
            <div class="msg-chat-input-area">
              <label for="msgMediaInput" class="msg-chat-attach-btn" title="Send photo or video">
                <i class="fa-solid fa-image"></i>
                <input type="file" id="msgMediaInput" accept="image/*,video/*,.mp4,.webm,.mov,.ogv,.mkv" style="display:none;" />
              </label>
              <label for="msgAttachInput" class="msg-chat-attach-btn" title="Attach document or audio">
                <i class="fa-solid fa-paperclip"></i>
                <input type="file" id="msgAttachInput" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.csv,audio/*,image/*,video/*" style="display:none;" />
              </label>
              <input type="text" class="msg-chat-input" id="msgInput" placeholder="Write a message..." />
              <button type="button" class="msg-chat-send-btn" id="msgSend" aria-label="Send message">
                <i class="fa-solid fa-paper-plane"></i>
              </button>
            </div>
            <div class="msg-typing-indicator" id="msgTypingBar" aria-live="polite">
              <span class="msg-typing-dots"><span></span><span></span><span></span></span>
              <span id="msgTypingText">typing...</span>
            </div>
          </div>
        </div>
      </section>
    </div>
    <div id="msgMediaLightbox" role="dialog" aria-modal="true" aria-label="Image preview">
      <img id="msgLightboxImg" src="" alt="Chat image preview" />
    </div>
    <?php endif; ?>

    <!-- Global External Share Modal -->
    <div id="globalExtShareOverlay" style="position:fixed;inset:0;z-index:9600;background:rgba(15,23,42,.55);backdrop-filter:blur(3px);display:none;align-items:center;justify-content:center;padding:16px;">
      <div style="width:100%;max-width:440px;background:var(--surface);border:1px solid var(--border);border-radius:18px;box-shadow:0 24px 60px rgba(0,0,0,.3);overflow:hidden;">
        <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 18px;border-bottom:1px solid var(--border-light);">
          <h3 style="margin:0;font-size:16px;color:var(--text-1);"><i class="fa-solid fa-share-nodes" style="color:var(--accent);margin-right:6px;"></i>Share</h3>
          <button type="button" id="extShareClose" style="width:30px;height:30px;border-radius:50%;border:1px solid var(--border);background:var(--surface-2);color:var(--text-1);cursor:pointer;"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div style="padding:18px;">
          <div id="extShareTitle" style="font-size:13.5px;font-weight:700;color:var(--text-1);margin-bottom:12px;"></div>
          <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-bottom:14px;">
            <a id="extShareWa" href="#" target="_blank" rel="noopener" style="display:flex;flex-direction:column;align-items:center;gap:6px;padding:10px 6px;border-radius:12px;background:rgba(37,211,102,.12);color:#16a34a;text-decoration:none;font-size:11.5px;font-weight:700;">
              <i class="fa-brands fa-whatsapp" style="font-size:20px;"></i><span>WhatsApp</span>
            </a>
            <a id="extShareX" href="#" target="_blank" rel="noopener" style="display:flex;flex-direction:column;align-items:center;gap:6px;padding:10px 6px;border-radius:12px;background:var(--surface-2);color:var(--text-1);text-decoration:none;font-size:11.5px;font-weight:700;">
              <i class="fa-brands fa-x-twitter" style="font-size:20px;"></i><span>X</span>
            </a>
            <a id="extShareFb" href="#" target="_blank" rel="noopener" style="display:flex;flex-direction:column;align-items:center;gap:6px;padding:10px 6px;border-radius:12px;background:rgba(24,119,242,.12);color:#1877f2;text-decoration:none;font-size:11.5px;font-weight:700;">
              <i class="fa-brands fa-facebook" style="font-size:20px;"></i><span>Facebook</span>
            </a>
            <button type="button" id="extShareNative" style="display:flex;flex-direction:column;align-items:center;gap:6px;padding:10px 6px;border-radius:12px;border:none;background:var(--accent-light);color:var(--accent-dark);cursor:pointer;font-family:inherit;font-size:11.5px;font-weight:700;">
              <i class="fa-solid fa-paper-plane" style="font-size:18px;"></i><span>More</span>
            </button>
          </div>
          <div style="display:flex;gap:8px;">
            <input type="text" id="extShareUrlInput" readonly style="flex:1;padding:9px 12px;border-radius:10px;border:1.5px solid var(--border);background:var(--surface-2);color:var(--text-1);font-size:12.5px;" />
            <button type="button" id="extShareCopyBtn" style="padding:9px 14px;border:none;border-radius:10px;background:var(--accent);color:#fff;font-weight:700;cursor:pointer;">Copy</button>
          </div>
          <div id="extShareFeedback" style="font-size:12px;font-weight:600;margin-top:8px;min-height:16px;color:#16a34a;"></div>
        </div>
      </div>
    </div>

    <!-- Save-to-Folder Popover (opens beside Save button when user has custom folders) -->
    <div id="saveFolderPopover" class="save-folder-popover" role="menu" hidden></div>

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

      // Real-Time Docked Messages Bar & Side-by-Side Chat Modal
      (function () {
        var authUserId    = <?= auth()->check() ? (int) auth()->id() : 0 ?>;
        var csrfToken     = "<?= csrf_token() ?>";
        var dockEl        = document.getElementById("msgDock");
        var dockToggle    = document.getElementById("msgDockToggle");
        var dockCounter   = document.getElementById("msgDockCounter");
        var searchInput   = document.getElementById("msgContactSearch");
        var searchClear   = document.getElementById("msgContactSearchClear");
        var contactsEl    = document.getElementById("msgContacts");

        var chatPopup     = document.getElementById("msgChatPopup");
        var chatHeader    = document.getElementById("msgChatHeader");
        var chatMinimize  = document.getElementById("msgChatMinimize");
        var closeBtn      = document.getElementById("msgClose");
        var chatAvatarEl  = document.getElementById("msgChatAvatar");
        var chatAvatarDot = document.getElementById("msgChatAvatarDot");
        var messagesEl    = document.getElementById("msgMessages");
        var inputEl       = document.getElementById("msgInput");
        var sendBtn       = document.getElementById("msgSend");
        var hdrName       = document.getElementById("msgHeaderName");
        var hdrStatus     = document.getElementById("msgHeaderStatus");
        var hdrDot        = document.getElementById("msgHeaderStatusDot");
        var hdrText       = document.getElementById("msgHeaderStatusText");

        if (!authUserId || !dockEl || !chatPopup) return;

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
            if (hdrName) { hdrName.textContent = "Chat"; hdrName.href = "/people"; }
            if (chatAvatarEl) chatAvatarEl.textContent = "?";
            if (chatAvatarDot) chatAvatarDot.classList.remove("online");
            if (hdrStatus) hdrStatus.style.display = "none";
            return;
          }
          if (hdrName) {
            hdrName.textContent = friend.name || "Neighbor";
            hdrName.href = "/people/" + Number(friend.id);
          }
          if (chatAvatarEl) {
            chatAvatarEl.innerHTML = friend.avatar
              ? '<img src="' + escHtml(friend.avatar) + '" alt="' + escHtml(friend.name || '') + '" />'
              : escHtml(friend.initials || "?");
          }
          if (chatAvatarDot) chatAvatarDot.classList.toggle("online", !!friend.is_online);
          if (hdrStatus) hdrStatus.style.display = "flex";
          if (hdrDot) hdrDot.classList.toggle("online", !!friend.is_online);
          if (hdrText) hdrText.textContent = friend.is_online ? "Online" : (friend.status_label || "Offline");
        }

        function setComposerEnabled(enabled, placeholderText) {
          if (inputEl) {
            inputEl.disabled = !enabled;
            inputEl.placeholder = placeholderText || (enabled ? "Write a message..." : "Select a friend...");
          }
          if (sendBtn) sendBtn.disabled = !enabled;
        }

        function syncMsgBadge(totalUnread) {
          var unread = Math.max(0, parseInt(totalUnread, 10) || 0);
          if (dockCounter) {
            if (unread > 0) {
              dockCounter.textContent = unread > 99 ? "99+" : String(unread);
              dockCounter.classList.add("has-unread");
              dockCounter.title = unread + " unread message" + (unread === 1 ? "" : "s");
            } else {
              var totalFriends = contacts.length;
              dockCounter.textContent = String(totalFriends);
              dockCounter.classList.remove("has-unread");
              dockCounter.title = totalFriends + " friend" + (totalFriends === 1 ? "" : "s");
            }
          }
        }

        function renderContacts() {
          if (!contactsEl) return;
          var q = (searchInput ? searchInput.value : "").trim().toLowerCase().replace(/^@+/, "");
          if (searchClear) searchClear.style.display = q.length > 0 ? "inline-flex" : "none";

          if (contacts.length === 0) {
            contactsEl.innerHTML = '<div class="msg-empty-state">No friends added yet.<br><a href="/people">Find neighbors on People</a> to start chatting!</div>';
            return;
          }

          var filtered = !q ? contacts : contacts.filter(function (c) {
            var name = String(c.name || "").toLowerCase();
            var handle = String(c.handle || "").replace(/^@+/, "").toLowerCase();
            return name.indexOf(q) !== -1 || handle.indexOf(q) !== -1;
          });

          if (filtered.length === 0) {
            contactsEl.innerHTML = '<div class="msg-empty-state">No matches for "<strong>' + escHtml(q) + '</strong>"</div>';
            return;
          }

          contactsEl.innerHTML = filtered.map(function (c) {
            var avatarHtml = c.avatar
              ? '<img src="' + escHtml(c.avatar) + '" alt="' + escHtml(c.name) + '" />'
              : escHtml(c.initials || "?");
            var preview = c.last_message
              ? escHtml(c.last_message)
              : (c.handle ? '@' + escHtml(c.handle) : escHtml(c.status_label || 'Say hello'));
            var badgeHtml = c.unread_count > 0
              ? '<span class="contact-unread-pill" style="margin-top:0;flex-shrink:0;">' + Number(c.unread_count) + '</span>'
              : '';
            return '<div class="msg-dock-contact' + (Number(c.id) === Number(currentFriendId) && !chatPopup.hidden ? ' active' : '') + '" data-id="' + Number(c.id) + '">' +
              '<div class="msg-dock-avatar">' +
                '<div class="msg-dock-avatar-inner">' + avatarHtml + '</div>' +
                '<span class="contact-online-dot' + (c.is_online ? ' online' : '') + '" title="' + escHtml(c.status_label || '') + '"></span>' +
              '</div>' +
              '<div class="msg-dock-contact-main">' +
                '<div class="msg-dock-contact-top">' +
                  '<span class="msg-dock-contact-name">' + escHtml(c.name) + '</span>' +
                  '<span class="msg-dock-contact-time">' + escHtml(c.last_time || '') + '</span>' +
                '</div>' +
                '<div class="msg-dock-contact-sub">' +
                  '<span class="msg-dock-contact-preview' + (c.unread_count > 0 ? ' is-unread' : '') + '">' + preview + '</span>' +
                  badgeHtml +
                '</div>' +
              '</div>' +
            '</div>';
          }).join("");

          contactsEl.querySelectorAll(".msg-dock-contact").forEach(function (el) {
            el.addEventListener("click", function () {
              openChatPopup(Number(el.getAttribute("data-id")));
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
            var hasMedia = !m.deleted && Boolean(
              m.attachment_url && (m.attachment_type === 'image' || m.attachment_type === 'video')
            );
            var body = '';
            if (m.deleted) {
              body = '<em style="opacity:0.65;">Message deleted</em>';
            } else {
              if (m.reply_to && m.reply_to.message) {
                body += '<div class="msg-reply-quote"><i class="fa-solid fa-reply" style="font-size:9px;margin-right:4px;"></i>' + escHtml(m.reply_to.message) + '</div>';
              }
              if (m.attachment_url) {
                var aUrl = escHtml(m.attachment_url);
                var aName = escHtml(m.attachment_name || 'Attachment');
                var ext = (String(m.attachment_name || m.attachment_url).split('.').pop() || 'file').toUpperCase().slice(0, 6);
                if (m.attachment_type === 'image') {
                  body += '<img src="' + aUrl + '" alt="' + aName + '" class="msg-media-img js-msg-zoom" loading="lazy" />';
                } else if (m.attachment_type === 'video') {
                  body += '<video src="' + aUrl + '" class="msg-media-video" controls playsinline preload="metadata"></video>';
                } else if (m.attachment_type === 'audio') {
                  body += '<audio src="' + aUrl + '" class="msg-media-audio" controls preload="metadata"></audio>';
                } else {
                  var iconCls = ext === 'PDF' ? 'fa-file-pdf' : (ext === 'DOC' || ext === 'DOCX' ? 'fa-file-word' : (ext === 'XLS' || ext === 'XLSX' || ext === 'CSV' ? 'fa-file-excel' : 'fa-file-lines'));
                  body += '<a href="' + aUrl + '" target="_blank" rel="noopener noreferrer" download class="msg-doc-card">' +
                    '<span class="msg-doc-icon-box"><i class="fa-solid ' + iconCls + '"></i></span>' +
                    '<span class="msg-doc-meta"><div class="msg-doc-name">' + aName + '</div><div class="msg-doc-ext">' + escHtml(ext) + ' &bull; Tap to download</div></span>' +
                    '<i class="fa-solid fa-download" style="opacity:.8;font-size:12px;"></i>' +
                  '</a>';
                }
              }
              if (m.share_card) {
                body += '<a href="' + escHtml(m.share_card.url) + '" class="msg-share-card"><strong><i class="fa-solid ' + escHtml(m.share_card.icon || 'fa-link') + '"></i> ' + escHtml(m.share_card.title) + '</strong><div style="opacity:.8;margin-top:2px;">' + escHtml(m.share_card.subtitle || '') + '</div></a>';
              }
              if (m.message) {
                body += hasMedia ? '<div class="msg-caption">' + escHtml(m.message) + '</div>' : escHtml(m.message);
              }
            }
            var rx = Array.isArray(m.reactions) && m.reactions.length > 0
              ? '<div class="msg-reactions-row">' + m.reactions.map(function (r) {
                  return '<button type="button" class="msg-rx-pill js-dm-react' + (r.mine ? ' mine' : '') + '" data-id="' + m.id + '" data-emoji="' + escHtml(r.emoji) + '">' + escHtml(r.emoji) + ' ' + r.count + '</button>';
                }).join('') + '</div>'
              : '';
            var receipt = m.sent ? (' ' + (m.is_read ? '<span style="color:#0ea5e9;font-weight:700;">✓✓</span>' : '<span style="opacity:.7;">✓</span>')) : '';
            var editedTag = m.edited ? ' · edited' : '';
            var actions = !m.deleted
              ? '<div class="msg-actions-row">' +
                  '<button type="button" class="msg-act-mini js-dm-reply" data-id="' + m.id + '" data-text="' + escHtml((m.message || m.attachment_name || 'Attachment').slice(0, 60)) + '" title="Reply"><i class="fa-solid fa-reply"></i></button>' +
                  '<button type="button" class="msg-act-mini js-dm-react" data-id="' + m.id + '" data-emoji="👍" title="Thumbs up">👍</button>' +
                  '<button type="button" class="msg-act-mini js-dm-react" data-id="' + m.id + '" data-emoji="❤️" title="Love">❤️</button>' +
                  (m.sent && m.message ? '<button type="button" class="msg-act-mini js-dm-edit" data-id="' + m.id + '" data-text="' + escHtml(m.message || '') + '" title="Edit"><i class="fa-solid fa-pen"></i></button>' : '') +
                  (m.sent ? '<button type="button" class="msg-act-mini danger js-dm-del" data-id="' + m.id + '" title="Delete"><i class="fa-solid fa-trash"></i></button>' : '') +
                '</div>'
              : '';
            return '<div class="message ' + (m.sent ? 'sent' : 'received') + '">' +
              '<div class="msg-bubble-row">' +
                '<div class="msg-bubble' + (hasMedia ? ' has-media' : '') + '">' + body + '</div>' +
                actions +
              '</div>' +
              rx +
              '<span class="msg-time">' + escHtml(m.time || "") + editedTag + receipt + '</span>' +
            '</div>';
          }).join("");

          if (scrollToBottom) {
            messagesEl.scrollTop = messagesEl.scrollHeight;
          }
        }

        messagesEl?.addEventListener("click", async function (e) {
          var reactBtn = e.target.closest(".js-dm-react");
          if (reactBtn) {
            var mid = Number(reactBtn.dataset.id);
            var emoji = reactBtn.dataset.emoji;
            var rRes = await fetch("/api/messages/" + mid + "/react", {
              method: "POST", credentials: "same-origin",
              headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrfToken },
              body: JSON.stringify({ _csrf_token: csrfToken, emoji: emoji })
            });
            var rData = await rRes.json().catch(function () { return {}; });
            if (rRes.ok && rData.ok) {
              var msgObj = activeMsgs.find(function (x) { return Number(x.id) === mid; });
              if (msgObj) { msgObj.reactions = rData.reactions; renderMessages(false); }
            }
            return;
          }
          var replyBtn = e.target.closest(".js-dm-reply");
          if (replyBtn) {
            window._vicinityReplyToId = Number(replyBtn.dataset.id);
            var rb = document.getElementById("msgReplyBar");
            var rt = document.getElementById("msgReplyText");
            if (rb) rb.style.display = "flex";
            if (rt) rt.textContent = "Replying: " + (replyBtn.dataset.text || "");
            if (inputEl) inputEl.focus();
            return;
          }
          var editBtn = e.target.closest(".js-dm-edit");
          if (editBtn) {
            var next = prompt("Edit message:", editBtn.dataset.text || "");
            if (next === null || !next.trim()) return;
            var eid = Number(editBtn.dataset.id);
            var eRes = await fetch("/api/messages/" + eid + "/edit", {
              method: "POST", credentials: "same-origin",
              headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrfToken },
              body: JSON.stringify({ _csrf_token: csrfToken, message: next.trim() })
            });
            if (eRes.ok) {
              var mo = activeMsgs.find(function (x) { return Number(x.id) === eid; });
              if (mo) { mo.message = next.trim(); mo.edited = true; renderMessages(false); }
            }
            return;
          }
          var delBtn = e.target.closest(".js-dm-del");
          if (delBtn) {
            if (!confirm("Delete this message?")) return;
            var did = Number(delBtn.dataset.id);
            var dRes = await fetch("/api/messages/" + did + "/delete", {
              method: "POST", credentials: "same-origin",
              headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrfToken },
              body: JSON.stringify({ _csrf_token: csrfToken })
            });
            if (dRes.ok) {
              var dm = activeMsgs.find(function (x) { return Number(x.id) === did; });
              if (dm) { dm.deleted = true; dm.message = ""; dm.attachment_url = null; renderMessages(false); }
            }
          }
        });

        document.getElementById("msgReplyCancel")?.addEventListener("click", function () {
          window._vicinityReplyToId = null;
          var rb = document.getElementById("msgReplyBar");
          if (rb) rb.style.display = "none";
        });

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
              closeChatPopup();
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
          var requestedFriendId = Number(currentFriendId);
          try {
            var url = "/api/messages/" + encodeURIComponent(requestedFriendId) + (incremental && lastMessageId > 0 ? "?since=" + lastMessageId : "");
            var res = await fetch(url, {
              credentials: "same-origin",
              headers: { "Accept": "application/json" }
            });
            if (!res.ok) return;
            var data = await res.json();
            if (!data || !data.ok) return;
            // Ignore stale response if user switched to another chat
            if (requestedFriendId !== Number(currentFriendId)) return;

            if (data.friend) {
              setHeaderFriend(data.friend);
              var idx = contacts.findIndex(function (c) { return Number(c.id) === requestedFriendId; });
              if (idx >= 0) {
                contacts[idx].is_online = data.friend.is_online;
                contacts[idx].status_label = data.friend.status_label;
                contacts[idx].unread_count = 0;
                renderContacts();
              }
            }

            var typingBar = document.getElementById("msgTypingBar");
            var typingText = document.getElementById("msgTypingText");
            if (typingBar) {
              // Strictly show only when the OTHER person is typing (never ourselves)
              var typerId = Number(data.typing_user_id || 0);
              var friendTyping = Boolean(data.is_typing) && typerId === requestedFriendId && typerId !== authUserId;
              if (friendTyping) {
                var typingName = data.typing_user_name || (data.friend && data.friend.name) || "Neighbor";
                if (typingText) typingText.textContent = typingName + " is typing...";
                typingBar.style.display = "flex";
              } else {
                typingBar.style.display = "none";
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
          window._vicinityActiveChatId = currentFriendId;
          lastMessageId = 0;
          activeMsgs = [];
          var tBar = document.getElementById("msgTypingBar");
          if (tBar) tBar.style.display = "none";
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
          if (window._vicinityAttachUploading) {
            return;
          }
          var text = inputEl.value.trim();
          var attach = window._vicinityPendingAttach || null;
          if (!text && !attach) return;

          var payload = {
            _csrf_token: csrfToken,
            message: text,
            reply_to_id: window._vicinityReplyToId || 0
          };
          if (attach) {
            payload.attachment_url = attach.attachment_url;
            payload.attachment_type = attach.attachment_type;
            payload.attachment_name = attach.attachment_name;
          }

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
              body: JSON.stringify(payload)
            });
            var data = await res.json().catch(function () { return {}; });
            if (res.ok && data.ok && data.message) {
              activeMsgs.push(data.message);
              if (Number(data.message.id) > lastMessageId) lastMessageId = Number(data.message.id);
              window._vicinityReplyToId = null;
              window._vicinityPendingAttach = null;
              var rb = document.getElementById("msgReplyBar");
              if (rb) rb.style.display = "none";
              if (typeof window._vicinityResetChatAttach === "function") {
                window._vicinityResetChatAttach();
              }
              renderMessages(true);
            } else {
              if (text) inputEl.value = text;
              var ab = document.getElementById("msgAttachBar");
              var st = document.getElementById("msgAttachStatus");
              var tx = document.getElementById("msgAttachText");
              if (ab && st) {
                ab.style.display = "flex";
                if (tx && !attach) tx.textContent = "Could not send message";
                st.textContent = (data && data.error) ? data.error : "Send failed. Please try again.";
                st.className = "msg-attach-status err";
              }
            }
          } finally {
            sending = false;
            inputEl.focus();
          }
        }

        function startActivePolling() {
          stopActivePolling();
          var tick = 0;
          msgPollTimer = setInterval(function () {
            tick++;
            if (!chatPopup.hidden && !chatPopup.classList.contains("minimized") && currentFriendId) {
              fetchMessages(true);
            }
            if (tick % 2 === 0 && (dockEl.classList.contains("open") || !chatPopup.hidden)) {
              refreshContacts();
            }
          }, 1200);
        }

        function stopActivePolling() {
          if (msgPollTimer) {
            clearInterval(msgPollTimer);
            msgPollTimer = null;
          }
        }

        function toggleDock(forceOpen) {
          var willOpen = typeof forceOpen === "boolean" ? forceOpen : !dockEl.classList.contains("open");
          dockEl.classList.toggle("open", willOpen);
          if (dockToggle) dockToggle.setAttribute("aria-expanded", willOpen ? "true" : "false");
          if (willOpen) {
            refreshContacts();
            startActivePolling();
            if (searchInput) {
              setTimeout(function () { searchInput.focus(); }, 220);
            }
          }
        }

        async function openChatPopup(friendId) {
          if (!friendId) return;
          window._vicinityActiveChatId = Number(friendId);
          chatPopup.hidden = false;
          chatPopup.classList.remove("minimized");
          requestAnimationFrame(function () {
            chatPopup.classList.add("open");
          });
          await selectContact(Number(friendId));
          startActivePolling();
          if (inputEl && !inputEl.disabled) {
            setTimeout(function () { inputEl.focus(); }, 180);
          }
        }

        function closeChatPopup() {
          chatPopup.classList.remove("open");
          chatPopup.classList.remove("minimized");
          setTimeout(function () {
            if (!chatPopup.classList.contains("open")) {
              chatPopup.hidden = true;
            }
          }, 260);
          currentFriendId = null;
          window._vicinityActiveChatId = null;
          renderContacts();
        }

        async function openMessengerWindow(friendId) {
          toggleDock(true);
          await refreshContacts();
          if (friendId) {
            await openChatPopup(Number(friendId));
          }
        }

        dockToggle?.addEventListener("click", function () { toggleDock(); });
        dockToggle?.addEventListener("keydown", function (e) {
          if (e.key === "Enter" || e.key === " ") { e.preventDefault(); toggleDock(); }
        });

        searchInput?.addEventListener("input", renderContacts);
        searchClear?.addEventListener("click", function () {
          if (searchInput) { searchInput.value = ""; searchInput.focus(); }
          renderContacts();
        });

        chatHeader?.addEventListener("click", function () {
          chatPopup.classList.toggle("minimized");
        });
        chatMinimize?.addEventListener("click", function (e) {
          e.stopPropagation();
          chatPopup.classList.toggle("minimized");
        });
        closeBtn?.addEventListener("click", function (e) {
          e.stopPropagation();
          closeChatPopup();
        });

        sendBtn?.addEventListener("click", sendMessage);
        inputEl?.addEventListener("keydown", function (e) { if (e.key === "Enter") sendMessage(); });

        window.VicinityMessenger = {
          openChat: openMessengerWindow,
          refreshContacts: refreshContacts,
          toggleDock: toggleDock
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
          { key: "people",      label: "People",      icon: "fa-solid fa-user-group" },
          { key: "store",       label: "Store",       icon: "fa-solid fa-bag-shopping" },
          { key: "posts",       label: "Posts",       icon: "fa-solid fa-message" },
          { key: "businesses",  label: "Businesses",  icon: "fa-solid fa-store" },
          { key: "events",      label: "Events",      icon: "fa-solid fa-calendar-days" },
          { key: "news",        label: "News",        icon: "fa-solid fa-newspaper" },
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
            dropdown.innerHTML = '<div class="search-suggest-state">No results found for "<strong>' + escHtml(query) + '</strong>"</div>';
          } else {
            html += '<a class="search-suggest-all-link" href="/search?q=' + encodeURIComponent(query) + '">' +
              '<span>See all results for &ldquo;' + escHtml(query) + '&rdquo;</span>' +
              '<i class="fa-solid fa-arrow-right"></i>' +
            '</a>';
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

      // Global real-time Bookmark (Save / Unsave + Save-to-Folder Popover) manager
      window.VicinityCollections = <?= json_encode(array_values($layoutCollections), JSON_UNESCAPED_UNICODE) ?>;
      (function () {
        var globalCsrf = "<?= csrf_token() ?>";
        var inFlight = {};
        var popover = document.getElementById("saveFolderPopover");
        var activeBtn = null;

        function escHtml(s) {
          return String(s == null ? "" : s).replace(/[&<>"']/g, function (c) {
            return ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", "\"": "&quot;", "'": "&#39;" })[c];
          });
        }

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

        function hidePopover() {
          if (popover) popover.hidden = true;
          activeBtn = null;
        }

        async function commitBookmark(itemType, itemId, collectionId, explicitSave) {
          var key = itemType + ":" + itemId;
          if (inFlight[key]) return;
          inFlight[key] = true;

          var body = "item_type=" + encodeURIComponent(itemType) +
                     "&item_id=" + encodeURIComponent(itemId) +
                     "&_csrf_token=" + encodeURIComponent(globalCsrf);
          if (explicitSave) {
            body += "&collection_id=" + encodeURIComponent(collectionId === null ? "none" : String(collectionId));
          }

          try {
            var res = await fetch("/api/saved/toggle", {
              method: "POST",
              credentials: "same-origin",
              headers: {
                "Content-Type": "application/x-www-form-urlencoded",
                "X-CSRF-TOKEN": globalCsrf
              },
              body: body
            });
            var data = await res.json();
            if (!res.ok || !data.ok) {
              throw new Error(data.error || "Could not update bookmark");
            }
            if (Array.isArray(data.collections)) {
              window.VicinityCollections = data.collections;
            }
            syncBookmarkButtons(itemType, itemId, Boolean(data.saved));
            document.dispatchEvent(new CustomEvent("vicinity:bookmark-changed", {
              detail: {
                itemType: itemType,
                itemId: String(itemId),
                saved: Boolean(data.saved),
                collectionId: data.collection_id,
                totalSaved: data.total_saved
              }
            }));
          } catch (err) {
          } finally {
            delete inFlight[key];
          }
        }

        function openFolderPopover(btn, itemType, itemId, isAlreadySaved) {
          if (!popover) return;
          activeBtn = btn;
          var cols = Array.isArray(window.VicinityCollections) ? window.VicinityCollections : [];

          var html = '<div class="save-folder-pop-title"><i class="fa-solid fa-folder-open" style="margin-right:5px;"></i>Save to folder</div>';
          cols.forEach(function (c) {
            html += '<button type="button" class="save-folder-opt" data-pop-col="' + Number(c.id) + '">' +
              '<i class="fa-solid ' + escHtml(c.icon || "fa-folder") + '" style="color:' + escHtml(c.color || "#26a65b") + ';width:16px;text-align:center;"></i>' +
              '<span style="flex:1;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">' + escHtml(c.name) + '</span>' +
            '</button>';
          });
          html += '<div class="save-folder-divider"></div>';
          html += '<button type="button" class="save-folder-opt" data-pop-col="none">' +
            '<i class="fa-regular fa-bookmark" style="color:var(--text-3);width:16px;text-align:center;"></i>' +
            '<span>Save normally (Uncategorized)</span>' +
          '</button>';
          if (isAlreadySaved) {
            html += '<button type="button" class="save-folder-opt danger" data-pop-action="unsave">' +
              '<i class="fa-solid fa-trash" style="width:16px;text-align:center;"></i>' +
              '<span>Remove from Saved</span>' +
            '</button>';
          }

          popover.innerHTML = html;
          popover.hidden = false;

          // Position right beside (or below) the clicked Save button within viewport bounds
          var rect = btn.getBoundingClientRect();
          var pw = popover.offsetWidth || 245;
          var ph = popover.offsetHeight || 200;
          var left = rect.right + 8;
          if (left + pw > window.innerWidth - 12) {
            left = Math.max(12, rect.left - pw - 8);
          }
          if (left < 12) {
            left = Math.min(window.innerWidth - pw - 12, Math.max(12, rect.left));
          }
          var top = rect.top;
          if (top + ph > window.innerHeight - 12) {
            top = Math.max(12, window.innerHeight - ph - 12);
          }
          popover.style.left = left + "px";
          popover.style.top = top + "px";

          popover.querySelectorAll("[data-pop-col]").forEach(function (opt) {
            opt.addEventListener("click", function () {
              var raw = opt.getAttribute("data-pop-col");
              var cid = raw === "none" ? null : Number(raw);
              hidePopover();
              commitBookmark(itemType, itemId, cid, true);
            });
          });
          var unsaveBtn = popover.querySelector('[data-pop-action="unsave"]');
          if (unsaveBtn) {
            unsaveBtn.addEventListener("click", function () {
              hidePopover();
              commitBookmark(itemType, itemId, null, false);
            });
          }
        }

        document.addEventListener("click", function (e) {
          if (popover && !popover.hidden && !popover.contains(e.target) && !e.target.closest(".js-bookmark-btn")) {
            hidePopover();
          }
        });
        document.addEventListener("keydown", function (e) { if (e.key === "Escape") hidePopover(); });
        window.addEventListener("scroll", hidePopover, { passive: true });

        document.addEventListener("click", async function (e) {
          var btn = e.target.closest(".js-bookmark-btn[data-item-type][data-item-id]");
          if (!btn) return;
          e.preventDefault();
          e.stopPropagation();

          var itemType = btn.getAttribute("data-item-type");
          var itemId   = btn.getAttribute("data-item-id");
          if (!itemType || !itemId) return;

          var wasSaved = btn.classList.contains("is-saved") || btn.classList.contains("saved");
          var onSavedPage = window.location.pathname.startsWith("/saved");
          var hasFolders = Array.isArray(window.VicinityCollections) && window.VicinityCollections.length > 0;

          // On Saved page, clicking the bookmark icon directly removes the bookmark (folders are assigned via the card dropdown).
          // On every other page: if the user HAS folders, open the Save-to-Folder popover right beside the button!
          if (!onSavedPage && hasFolders) {
            if (!popover.hidden && activeBtn === btn) {
              hidePopover();
            } else {
              openFolderPopover(btn, itemType, itemId, wasSaved);
            }
            return;
          }

          // No folders yet (or on Saved page): toggle normally — lands in All Collections & Uncategorized
          syncBookmarkButtons(itemType, itemId, !wasSaved);
          await commitBookmark(itemType, itemId, null, false);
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

      // Collapsible sidebar "More" section (desktop & mobile)
      (function () {
        document.querySelectorAll(".js-sidebar-more-toggle").forEach(function (btn) {
          btn.addEventListener("click", function () {
            var targetId = btn.getAttribute("aria-controls");
            var panel = targetId ? document.getElementById(targetId) : null;
            if (!panel) return;
            var willOpen = !panel.classList.contains("is-open");
            panel.classList.toggle("is-open", willOpen);
            btn.classList.toggle("is-open", willOpen);
            btn.setAttribute("aria-expanded", willOpen ? "true" : "false");
          });
        });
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
          giveaways: "Giveaway",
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

      // Global External Share Modal (Posts, Businesses, Events, Store)
      (function () {
        var overlay = document.getElementById("globalExtShareOverlay");
        var closeBtn = document.getElementById("extShareClose");
        var titleEl = document.getElementById("extShareTitle");
        var urlInput = document.getElementById("extShareUrlInput");
        var copyBtn = document.getElementById("extShareCopyBtn");
        var feedback = document.getElementById("extShareFeedback");
        var waLink = document.getElementById("extShareWa");
        var xLink = document.getElementById("extShareX");
        var fbLink = document.getElementById("extShareFb");
        var nativeBtn = document.getElementById("extShareNative");
        var currentShare = { url: "", title: "" };

        if (!overlay) return;

        function openShare(url, title) {
          var absUrl = url.startsWith("http") ? url : (window.location.origin + (url.startsWith("/") ? url : "/" + url));
          currentShare = { url: absUrl, title: title || "Check this out on Vicinity" };
          titleEl.textContent = currentShare.title;
          urlInput.value = absUrl;
          feedback.textContent = "";
          var encUrl = encodeURIComponent(absUrl);
          var encTxt = encodeURIComponent(currentShare.title + " — " + absUrl);
          waLink.href = "https://wa.me/?text=" + encTxt;
          xLink.href = "https://twitter.com/intent/tweet?text=" + encodeURIComponent(currentShare.title) + "&url=" + encUrl;
          fbLink.href = "https://www.facebook.com/sharer/sharer.php?u=" + encUrl;
          overlay.style.display = "flex";
        }

        function closeShare() { overlay.style.display = "none"; }

        document.addEventListener("click", function (e) {
          var btn = e.target.closest(".js-external-share");
          if (!btn) return;
          e.preventDefault();
          e.stopPropagation();
          openShare(btn.dataset.shareUrl || window.location.href, btn.dataset.shareTitle || document.title);
        });

        closeBtn?.addEventListener("click", closeShare);
        overlay.addEventListener("click", function (e) { if (e.target === overlay) closeShare(); });
        copyBtn?.addEventListener("click", async function () {
          try {
            if (navigator.clipboard && window.isSecureContext) await navigator.clipboard.writeText(urlInput.value);
            else { urlInput.select(); document.execCommand("copy"); }
            feedback.textContent = "Link copied to clipboard!";
          } catch (e) { feedback.textContent = "Press Ctrl+C to copy."; }
        });
        nativeBtn?.addEventListener("click", async function () {
          if (navigator.share) {
            try { await navigator.share({ title: currentShare.title, text: currentShare.title, url: currentShare.url }); } catch (e) {}
          } else {
            copyBtn.click();
          }
        });
        window.VicinityShare = { open: openShare };
      })();

      // Rich Messenger Enhancements (Chunked Image/Video/Audio/Doc Upload, Zoom Lightbox, Typing)
      (function () {
        var csrf         = "<?= csrf_token() ?>";
        var mediaInput   = document.getElementById("msgMediaInput");
        var attachInput  = document.getElementById("msgAttachInput");
        var attachBar    = document.getElementById("msgAttachBar");
        var attachThumb  = document.getElementById("msgAttachThumb");
        var attachText   = document.getElementById("msgAttachText");
        var attachStatus = document.getElementById("msgAttachStatus");
        var attachProgW  = document.getElementById("msgAttachProgressWrap");
        var attachProgF  = document.getElementById("msgAttachProgressFill");
        var attachCancel = document.getElementById("msgAttachCancel");
        var inputEl      = document.getElementById("msgInput");
        var sendBtn      = document.getElementById("msgSend");
        var lightbox     = document.getElementById("msgMediaLightbox");
        var lightboxImg  = document.getElementById("msgLightboxImg");
        var typingTimer  = null;
        var activeUploadToken = 0;

        function resetAttach() {
          activeUploadToken++;
          window._vicinityPendingAttach = null;
          window._vicinityAttachUploading = false;
          if (attachBar) attachBar.style.display = "none";
          if (attachProgW) attachProgW.style.display = "";
          if (attachProgF) attachProgF.style.width = "0%";
          if (attachStatus) { attachStatus.textContent = ""; attachStatus.className = "msg-attach-status"; }
          if (attachInput) attachInput.value = "";
          if (mediaInput) mediaInput.value = "";
          if (sendBtn && window._vicinityActiveChatId) sendBtn.disabled = false;
        }
        window._vicinityResetChatAttach = resetAttach;
        attachCancel?.addEventListener("click", resetAttach);

        function bufferToB64(buf) {
          var bytes = new Uint8Array(buf);
          var step = 0x8000;
          var bin = "";
          for (var i = 0; i < bytes.length; i += step) {
            bin += String.fromCharCode.apply(null, bytes.subarray(i, i + step));
          }
          return btoa(bin);
        }

        function sendChunk(fd) {
          return new Promise(function (resolve, reject) {
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "/api/messages/upload", true);
            xhr.withCredentials = true;
            xhr.setRequestHeader("X-CSRF-TOKEN", csrf);
            xhr.setRequestHeader("Accept", "application/json");
            xhr.onload = function () {
              var data = {};
              try { data = JSON.parse(xhr.responseText || "{}"); } catch (e) {}
              resolve({ ok: xhr.status >= 200 && xhr.status < 300, data: data });
            };
            xhr.onerror = function () { reject(new Error("Network error")); };
            xhr.send(fd);
          });
        }

        function showLocalThumb(file) {
          if (!attachThumb) return;
          var t = String(file.type || "");
          if (t.startsWith("image/")) {
            var url = URL.createObjectURL(file);
            attachThumb.innerHTML = '<img src="' + url + '" alt="" />';
          } else if (t.startsWith("video/")) {
            attachThumb.innerHTML = '<i class="fa-solid fa-film"></i>';
          } else if (t.startsWith("audio/")) {
            attachThumb.innerHTML = '<i class="fa-solid fa-music"></i>';
          } else {
            attachThumb.innerHTML = '<i class="fa-solid fa-file-lines"></i>';
          }
        }

        async function handleSelectedFile(file) {
          if (!file) return;
          var myToken = ++activeUploadToken;
          window._vicinityPendingAttach = null;
          window._vicinityAttachUploading = true;
          if (sendBtn) sendBtn.disabled = true;

          if (attachBar) attachBar.style.display = "flex";
          if (attachText) attachText.textContent = file.name;
          if (attachStatus) { attachStatus.textContent = "Uploading 0%..."; attachStatus.className = "msg-attach-status"; }
          if (attachProgW) attachProgW.style.display = "";
          if (attachProgF) attachProgF.style.width = "0%";
          showLocalThumb(file);

          var CHUNK_SIZE = 512 * 1024;
          var totalSize = Math.max(1, file.size);
          var totalChunks = Math.max(1, Math.ceil(totalSize / CHUNK_SIZE));
          var uploadId = "mc_" + Date.now().toString(36) + "_" + Math.random().toString(36).slice(2, 9);

          try {
            var finalData = null;
            for (var idx = 0; idx < totalChunks; idx++) {
              if (myToken !== activeUploadToken) return;
              var start = idx * CHUNK_SIZE;
              var end = Math.min(totalSize, start + CHUNK_SIZE);
              var buf = await file.slice(start, end).arrayBuffer();
              var b64 = bufferToB64(buf);

              var fd = new FormData();
              fd.append("_csrf_token", csrf);
              fd.append("filename", file.name);
              fd.append("upload_id", uploadId);
              fd.append("chunk_index", String(idx));
              fd.append("total_chunks", String(totalChunks));
              fd.append("chunk_b64", b64);

              var resp = await sendChunk(fd);
              if (myToken !== activeUploadToken) return;
              if (!resp.ok || !resp.data || !resp.data.ok) {
                throw new Error((resp.data && resp.data.error) || "Upload failed. Please try a smaller file.");
              }
              var pct = Math.min(100, Math.round((end / totalSize) * 100));
              if (attachProgF) attachProgF.style.width = pct + "%";
              if (attachStatus) attachStatus.textContent = pct < 100 ? ("Uploading " + pct + "%...") : "Processing...";
              finalData = resp.data;
            }

            if (myToken !== activeUploadToken) return;
            window._vicinityPendingAttach = finalData;
            window._vicinityAttachUploading = false;
            if (attachProgW) attachProgW.style.display = "none";
            if (attachStatus) {
              var kb = Math.max(1, Math.round(totalSize / 1024));
              var szLabel = kb >= 1024 ? (kb / 1024).toFixed(1) + " MB" : kb + " KB";
              attachStatus.textContent = "Ready to send • " + szLabel;
              attachStatus.className = "msg-attach-status ok";
            }
            if (finalData && finalData.attachment_type === "image" && finalData.attachment_url && attachThumb) {
              attachThumb.innerHTML = '<img src="' + finalData.attachment_url + '" alt="" />';
            }
            if (sendBtn && window._vicinityActiveChatId) sendBtn.disabled = false;
            if (inputEl) inputEl.focus();
          } catch (err) {
            if (myToken !== activeUploadToken) return;
            window._vicinityPendingAttach = null;
            window._vicinityAttachUploading = false;
            if (attachProgW) attachProgW.style.display = "none";
            if (attachStatus) {
              attachStatus.textContent = (err && err.message) ? err.message : "Could not upload attachment.";
              attachStatus.className = "msg-attach-status err";
            }
            if (sendBtn && window._vicinityActiveChatId) sendBtn.disabled = false;
          }
        }

        mediaInput?.addEventListener("change", function () { handleSelectedFile(this.files && this.files[0]); });
        attachInput?.addEventListener("change", function () { handleSelectedFile(this.files && this.files[0]); });

        // Image zoom lightbox inside chat
        document.addEventListener("click", function (e) {
          var img = e.target.closest(".js-msg-zoom");
          if (img && lightbox && lightboxImg) {
            lightboxImg.src = img.src;
            lightbox.classList.add("open");
            return;
          }
          if (lightbox && e.target === lightbox) {
            lightbox.classList.remove("open");
          }
        });
        document.addEventListener("keydown", function (e) {
          if (e.key === "Escape" && lightbox && lightbox.classList.contains("open")) {
            lightbox.classList.remove("open");
          }
        });

        var lastTypingSentAt = 0;
        var typingIdleTimer = null;

        function sendTypingState(isTyping) {
          var targetId = Number(window._vicinityActiveChatId || 0);
          if (!targetId) return;
          fetch("/api/messages/typing", {
            method: "POST",
            credentials: "same-origin",
            headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrf },
            body: JSON.stringify({ _csrf_token: csrf, scope: "dm", target_id: targetId, is_typing: Boolean(isTyping) })
          }).catch(function () {});
        }

        inputEl?.addEventListener("input", function () {
          var hasText = inputEl.value.trim().length > 0;
          if (!hasText) {
            lastTypingSentAt = 0;
            if (typingIdleTimer) { clearTimeout(typingIdleTimer); typingIdleTimer = null; }
            sendTypingState(false);
            return;
          }
          var now = Date.now();
          if (now - lastTypingSentAt >= 1800) {
            lastTypingSentAt = now;
            sendTypingState(true);
          }
          if (typingIdleTimer) clearTimeout(typingIdleTimer);
          typingIdleTimer = setTimeout(function () {
            lastTypingSentAt = 0;
            sendTypingState(false);
          }, 3200);
        });

        inputEl?.addEventListener("blur", function () {
          if (typingIdleTimer) { clearTimeout(typingIdleTimer); typingIdleTimer = null; }
          if (lastTypingSentAt > 0) {
            lastTypingSentAt = 0;
            sendTypingState(false);
          }
        });
      })();
    </script>
    <?= $this->yield('scripts') ?>
  </body>
</html>
