<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= e($title ?? 'Vicinity – Your Community Connected') ?></title>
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
    <?php $currentUri = request()->uri(); ?>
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
            <i class="fa-regular fa-bell"><span class="notification-dot"></span></i>
          </a>
          <div class="account-wrapper">
            <button
              class="account-profile"
              id="accountToggle"
              aria-label="Account menu"
              aria-haspopup="true"
              aria-expanded="false"
            >
              <?php $currentUser = user(); ?>
              <p class="profile-initial"><?= strtoupper(substr($currentUser->name ?? 'John Doe', 0, 2)) ?></p>
              <p class="profile-name"><?= e($currentUser->name ?? 'John Doe') ?></p>
              <i class="fa-solid fa-chevron-down acc-chevron"></i>
            </button>
            <div class="account-dropdown" id="accountDropdown" role="menu">
              <div class="acc-user">
                <div class="acc-avatar"><?= strtoupper(substr($currentUser->name ?? 'John Doe', 0, 2)) ?></div>
                <div>
                  <div class="acc-name"><?= e($currentUser->name ?? 'John Doe') ?></div>
                  <div class="acc-email"><?= e($currentUser->email ?? 'john.doe@example.com') ?></div>
                </div>
              </div>
              <a
                href="/notifications"
                class="acc-item notifications"
                role="menuitem"
              >
                <i class="fa-solid fa-bell"></i>
                <span>Notifications</span>
                <span class="notif-count">2</span>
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
            <p class="LGA-name"><?= e($currentUser ? $currentUser->communityLabel() : 'No community set') ?></p>
          </div>
        </div>
        <?php $currentUri = request()->uri(); ?>
        <a href="/home" class="<?= $currentUri === '/home' ? 'current' : '' ?>">
          <i class="fa-solid fa-home"></i>Home
        </a>
        <a href="/businesses" class="<?= str_starts_with($currentUri, '/businesses') ? 'current' : '' ?>">
          <i class="fa-solid fa-store"></i>Business
        </a>
        <a href="/community" class="<?= str_starts_with($currentUri, '/community') ? 'current' : '' ?>">
          <i class="fa-solid fa-people-roof"></i>Communities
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
          <span class="notif-count">2</span>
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
            <p class="LGA-name"><?= e($currentUser ? $currentUser->communityLabel() : 'No community set') ?></p>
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
            <span class="notif-count">2</span>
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
          <span>Messenger</span>
        </div>
        <button class="msg-close" id="msgClose">&times;</button>
      </div>
      <div class="msg-content">
        <div class="msg-contacts" id="msgContacts"></div>
        <div class="msg-chat">
          <div class="msg-messages" id="msgMessages">
            <div class="message received">
              <div class="msg-bubble">Hey! How's your community project going?</div>
              <span class="msg-time">10:24 AM</span>
            </div>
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

      // Messenger popup logic
      (function () {
        var toggleBtn = document.getElementById("messengerToggle");
        var msgWindow = document.getElementById("msgWindow");
        var closeBtn = document.getElementById("msgClose");
        var contactsEl = document.getElementById("msgContacts");
        var messagesEl = document.getElementById("msgMessages");
        var inputEl = document.getElementById("msgInput");
        var sendBtn = document.getElementById("msgSend");

        if (!toggleBtn || !msgWindow) return;

        var contacts = [
          { id: "sarah", name: "Sarah M.", initial: "S", lastMsg: "See you at the event tomorrow!", messages: [{ text: "Hey! How's your community project going?", time: "10:24 AM", sent: false }, { text: "Going well, thanks! Just finished the new group.", time: "10:25 AM", sent: true }] },
          { id: "michael", name: "Michael R.", initial: "M", lastMsg: "The event is confirmed for Saturday.", messages: [{ text: "Did you finalize the event details?", time: "9:10 AM", sent: false }, { text: "Yes, it's confirmed for Saturday at 2pm.", time: "9:12 AM", sent: true }] },
          { id: "aisha", name: "Aisha K.", initial: "A", lastMsg: "The market is open every Thursday now.", messages: [{ text: "Have you seen the new market schedule?", time: "8:30 AM", sent: false }, { text: "Yes, it's every Thursday starting next week.", time: "8:35 AM", sent: true }] }
        ];

        var currentContact = "sarah";

        function renderContacts() {
          if (!contactsEl) return;
          contactsEl.innerHTML = contacts.map(function (c) {
            return '<div class="contact-item' + (c.id === currentContact ? ' active' : '') + '" data-id="' + c.id + '">' +
                   '<div class="contact-avatar">' + c.initial + '</div>' +
                   '<div class="contact-info"><div class="contact-name">' + c.name + '</div><div class="contact-last-msg">' + c.lastMsg + '</div></div>' +
                   '</div>';
          }).join('');
          contactsEl.querySelectorAll('.contact-item').forEach(function (el) {
            el.addEventListener('click', function () { selectContact(this.getAttribute('data-id')); });
          });
        }

        function selectContact(id) {
          currentContact = id;
          renderContacts();
          var contact = contacts.find(function (c) { return c.id === id; });
          if (!contact || !messagesEl) return;
          messagesEl.innerHTML = contact.messages.map(function (m) {
            return '<div class="message ' + (m.sent ? 'sent' : 'received') + '"><div class="msg-bubble">' + m.text + '</div><span class="msg-time">' + m.time + '</span></div>';
          }).join('');
          messagesEl.scrollTop = messagesEl.scrollHeight;
        }

        function sendMessage() {
          var text = inputEl.value.trim();
          if (!text || !currentContact) return;
          var contact = contacts.find(function (c) { return c.id === currentContact; });
          if (!contact) return;
          var now = new Date();
          var time = now.getHours() + ':' + (now.getMinutes() < 10 ? '0' : '') + now.getMinutes();
          contact.messages.push({ text: text, time: time, sent: true });
          contact.lastMsg = text;
          inputEl.value = '';
          selectContact(currentContact);
          renderContacts();
        }

        toggleBtn.addEventListener('click', function () { msgWindow.classList.add('open'); toggleBtn.style.display = 'none'; });
        closeBtn.addEventListener('click', function () { msgWindow.classList.remove('open'); toggleBtn.style.display = ''; });
        if (sendBtn) sendBtn.addEventListener('click', sendMessage);
        if (inputEl) inputEl.addEventListener('keydown', function (e) { if (e.key === 'Enter') sendMessage(); });

        renderContacts();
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
    </script>
    <?= $this->yield('scripts') ?>
  </body>
</html>
