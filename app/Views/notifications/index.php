<?php $this->extend('layouts.main'); ?>

<?php $this->section('container_class'); ?>notifications-container<?php $this->endSection(); ?>

<?php $this->section('styles'); ?>
<style>
  .notification-visit {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 12px;
    font-weight: 600;
    color: var(--accent);
    text-decoration: none;
    margin-left: auto;
    padding: 2px 8px;
    border-radius: 999px;
    background: var(--accent-light, rgba(54, 160, 54, 0.12));
    transition: background 0.15s ease, color 0.15s ease;
  }
  .notification-visit:hover {
    background: var(--accent);
    color: #fff;
  }
  .notification-meta {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
  }
  .unread-dot {
    display: inline-block;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--accent);
    flex-shrink: 0;
  }
</style>
<?php $this->endSection(); ?>

        <div class="notifications-content">
          <div class="notifications-header">
            <div class="notifications-title-row">
              <h1>Notifications</h1>
              <div class="notifications-actions">
                <button type="button" class="btn-secondary mark-all-read" id="markAllRead">
                  <i class="fa-solid fa-check-double"></i> Mark All Read
                </button>
                <button type="button" class="btn-secondary" id="clearAll">
                  <i class="fa-solid fa-trash"></i> Clear All
                </button>
              </div>
            </div>
            <p class="notifications-subtitle">Stay updated with what's happening in your community</p>
          </div>

          <nav class="notifications-filter" aria-label="Notification filters">
            <button type="button" class="filter-btn active" data-filter="all">
              All <span class="filter-count" id="allCount"><?= count($notifications ?? []) ?></span>
            </button>
            <button type="button" class="filter-btn" data-filter="unread">
              Unread <span class="filter-count" id="unreadCount"><?= (int) ($unreadCount ?? 0) ?></span>
            </button>
            <button type="button" class="filter-btn" data-filter="posts">
              Posts <span class="filter-count" data-filter-count="posts">0</span>
            </button>
            <button type="button" class="filter-btn" data-filter="events">
              Events <span class="filter-count" data-filter-count="events">0</span>
            </button>
            <button type="button" class="filter-btn" data-filter="groups">
              Groups <span class="filter-count" data-filter-count="groups">0</span>
            </button>
            <button type="button" class="filter-btn" data-filter="businesses">
              Businesses <span class="filter-count" data-filter-count="businesses">0</span>
            </button>
            <button type="button" class="filter-btn" data-filter="giveaways">
              Giveaways <span class="filter-count" data-filter-count="giveaways">0</span>
            </button>
            <button type="button" class="filter-btn" data-filter="security">
              Security <span class="filter-count" data-filter-count="security">0</span>
            </button>
            <button type="button" class="filter-btn" data-filter="system">
              System <span class="filter-count" data-filter-count="system">0</span>
            </button>
          </nav>

          <div class="notifications-list" id="notificationsList">
            <!-- Notification items rendered by JS -->
          </div>

          <div class="notifications-empty" id="emptyState" style="display: none;">
            <i class="fa-regular fa-bell-slash"></i>
            <h3>No notifications</h3>
            <p id="emptyStateMsg">You're all caught up! New notifications will appear here.</p>
          </div>

          <div class="notifications-load-more" id="loadMoreContainer" style="display: none;">
            <button type="button" class="btn-secondary" id="loadMore">Load More</button>
          </div>
        </div>

<?php $this->section('scripts'); ?>
<script>
  const notifCsrf = '<?= csrf_token() ?>';
  let notificationsData = <?= json_encode(array_values($notifications ?? []), JSON_UNESCAPED_UNICODE) ?>;
  if (!Array.isArray(notificationsData)) {
    notificationsData = [];
  }

  let currentFilter = "all";
  let displayedCount = 15;
  const batchSize = 15;

  function escHtml(str) {
    return String(str == null ? "" : str).replace(/[&<>"']/g, (c) => ({
      "&": "&amp;",
      "<": "&lt;",
      ">": "&gt;",
      "\"": "&quot;",
      "'": "&#39;"
    }[c]));
  }

  function getCategoryLabel(category) {
    const labels = {
      posts: "Post",
      events: "Event",
      groups: "Group",
      businesses: "Business",
      giveaways: "Giveaway",
      security: "Security",
      system: "System"
    };
    return labels[category] || "Notification";
  }

  function updateCounters() {
    const unreadCount = notificationsData.filter(n => !n.read).length;
    const allCountEl = document.getElementById("allCount");
    const unreadCountEl = document.getElementById("unreadCount");

    if (allCountEl) allCountEl.textContent = notificationsData.length;
    if (unreadCountEl) unreadCountEl.textContent = unreadCount;

    const categories = ["posts", "events", "groups", "businesses", "giveaways", "security", "system"];
    categories.forEach((cat) => {
      const catEl = document.querySelector(`[data-filter-count="${cat}"]`);
      if (catEl) {
        const count = notificationsData.filter(n => n.category === cat).length;
        catEl.textContent = count;
        catEl.style.display = count > 0 ? "" : "none";
      }
    });

    if (window.VicinityNotifications && typeof window.VicinityNotifications.syncBadges === "function") {
      window.VicinityNotifications.syncBadges(unreadCount);
    } else {
      document.querySelectorAll(".notif-count").forEach(el => {
        el.textContent = unreadCount;
        el.style.display = unreadCount > 0 ? "" : "none";
      });
      const notifDot = document.querySelector(".notification-dot");
      if (notifDot) notifDot.style.display = unreadCount > 0 ? "" : "none";
    }
  }

  function renderNotifications() {
    const list = document.getElementById("notificationsList");
    const emptyState = document.getElementById("emptyState");
    const emptyStateMsg = document.getElementById("emptyStateMsg");
    const loadMoreContainer = document.getElementById("loadMoreContainer");

    updateCounters();

    let filtered = notificationsData;
    if (currentFilter === "unread") {
      filtered = notificationsData.filter(n => !n.read);
    } else if (currentFilter !== "all") {
      filtered = notificationsData.filter(n => n.category === currentFilter);
    }

    const displayItems = filtered.slice(0, displayedCount);

    if (displayItems.length === 0) {
      list.innerHTML = "";
      emptyState.style.display = "flex";
      if (emptyStateMsg) {
        emptyStateMsg.textContent = currentFilter === "all"
          ? "You're all caught up! New notifications will appear here."
          : `No ${currentFilter} notifications right now.`;
      }
      loadMoreContainer.style.display = "none";
      return;
    }

    emptyState.style.display = "none";

    list.innerHTML = displayItems.map(n => {
      const iconColor = n.iconColor || "#36a036";
      const iconClass = n.icon || "fa-solid fa-bell";
      const safeLink  = n.link ? escHtml(n.link) : "";
      return `
        <article class="notification-item ${!n.read ? "unread" : ""}"
                 data-id="${Number(n.id)}"
                 data-category="${escHtml(n.category)}"
                 tabindex="0">
          <div class="notification-icon" style="background: ${escHtml(iconColor)}15;">
            <i class="${escHtml(iconClass)}" style="color: ${escHtml(iconColor)};"></i>
          </div>
          <div class="notification-content">
            <div class="notification-header">
              <h4 class="notification-title">${escHtml(n.title)}</h4>
              <span class="notification-time">${escHtml(n.time)}</span>
              ${!n.read ? '<span class="unread-dot" aria-label="Unread"></span>' : ''}
            </div>
            <p class="notification-message">${escHtml(n.message)}</p>
            <div class="notification-meta">
              ${n.avatar ? `
                <div class="notification-avatar" style="background: ${escHtml(n.avatarColor || '#36a036')};">
                  ${escHtml(n.avatar)}
                </div>
              ` : ''}
              <span class="notification-type">${escHtml(getCategoryLabel(n.category))}</span>
              ${safeLink ? `<a class="notification-visit" href="${safeLink}" data-notif-id="${Number(n.id)}">Open <i class="fa-solid fa-arrow-right"></i></a>` : ''}
            </div>
          </div>
          <button type="button"
                  class="notification-action"
                  title="${n.read ? 'Mark as unread' : 'Mark as read'}"
                  aria-label="${n.read ? 'Mark as unread' : 'Mark as read'}">
            <i class="fa-solid ${n.read ? 'fa-circle' : 'fa-circle-check'}"></i>
          </button>
        </article>
      `;
    }).join("");

    loadMoreContainer.style.display = displayedCount < filtered.length ? "block" : "none";

    document.querySelectorAll(".notification-item").forEach(item => {
      item.addEventListener("click", (e) => {
        if (e.target.closest(".notification-action") || e.target.closest(".notification-visit")) return;
        const id = parseInt(item.dataset.id, 10);
        const notification = notificationsData.find(n => Number(n.id) === id);
        if (notification && !notification.read) {
          markAsRead(id);
        }
      });

      item.addEventListener("keydown", (e) => {
        if ((e.key === "Enter" || e.key === " ") && !e.target.closest("a, button")) {
          e.preventDefault();
          const id = parseInt(item.dataset.id, 10);
          const notification = notificationsData.find(n => Number(n.id) === id);
          if (notification && !notification.read) {
            markAsRead(id);
          }
        }
      });

      item.querySelector(".notification-visit")?.addEventListener("click", () => {
        const id = parseInt(item.dataset.id, 10);
        const notification = notificationsData.find(n => Number(n.id) === id);
        if (notification && !notification.read) {
          notification.read = true;
          fetch(`/api/notifications/${encodeURIComponent(id)}/read`, {
            method: "POST",
            keepalive: true,
            credentials: "same-origin",
            headers: {
              "Content-Type": "application/json",
              "X-CSRF-TOKEN": notifCsrf
            },
            body: JSON.stringify({ _csrf_token: notifCsrf })
          }).catch(() => {});
        }
      });

      item.querySelector(".notification-action")?.addEventListener("click", (e) => {
        e.stopPropagation();
        const id = parseInt(item.dataset.id, 10);
        toggleRead(id);
      });
    });
  }

  async function markAsRead(id) {
    const notification = notificationsData.find(n => Number(n.id) === id);
    if (!notification || notification.read) return;

    notification.read = true;
    renderNotifications();

    try {
      const res = await fetch(`/api/notifications/${encodeURIComponent(id)}/read`, {
        method: "POST",
        credentials: "same-origin",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": notifCsrf,
          "Accept": "application/json"
        },
        body: JSON.stringify({ _csrf_token: notifCsrf })
      });
      const data = await res.json().catch(() => ({}));
      if (!res.ok || !data.ok) {
        notification.read = false;
        renderNotifications();
      } else if (window.VicinityNotifications && typeof data.unread_count === "number") {
        window.VicinityNotifications.syncBadges(data.unread_count);
      }
    } catch (err) {
      notification.read = false;
      renderNotifications();
    }
  }

  async function toggleRead(id) {
    const notification = notificationsData.find(n => Number(n.id) === id);
    if (!notification) return;

    const previous = !!notification.read;
    notification.read = !previous;
    renderNotifications();

    try {
      const res = await fetch(`/api/notifications/${encodeURIComponent(id)}/toggle`, {
        method: "POST",
        credentials: "same-origin",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": notifCsrf,
          "Accept": "application/json"
        },
        body: JSON.stringify({ _csrf_token: notifCsrf })
      });
      const data = await res.json().catch(() => ({}));
      if (!res.ok || !data.ok) {
        notification.read = previous;
        renderNotifications();
      } else {
        notification.read = !!data.read;
        renderNotifications();
      }
    } catch (err) {
      notification.read = previous;
      renderNotifications();
    }
  }

  async function markAllRead() {
    if (notificationsData.length === 0) return;
    const prevStates = notificationsData.map(n => !!n.read);
    notificationsData.forEach(n => { n.read = true; });
    renderNotifications();

    try {
      const res = await fetch("/api/notifications/read-all", {
        method: "POST",
        credentials: "same-origin",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": notifCsrf,
          "Accept": "application/json"
        },
        body: JSON.stringify({ _csrf_token: notifCsrf })
      });
      const data = await res.json().catch(() => ({}));
      if (!res.ok || !data.ok) {
        notificationsData.forEach((n, i) => { n.read = prevStates[i]; });
        renderNotifications();
      }
    } catch (err) {
      notificationsData.forEach((n, i) => { n.read = prevStates[i]; });
      renderNotifications();
    }
  }

  async function clearAll() {
    if (notificationsData.length === 0) return;
    const backup = notificationsData.slice();
    notificationsData = [];
    displayedCount = batchSize;
    renderNotifications();

    try {
      const res = await fetch("/api/notifications/clear", {
        method: "POST",
        credentials: "same-origin",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": notifCsrf,
          "Accept": "application/json"
        },
        body: JSON.stringify({ _csrf_token: notifCsrf })
      });
      const data = await res.json().catch(() => ({}));
      if (!res.ok || !data.ok) {
        notificationsData = backup;
        renderNotifications();
      }
    } catch (err) {
      notificationsData = backup;
      renderNotifications();
    }
  }

  function filterNotifications(filter) {
    currentFilter = filter;
    displayedCount = batchSize;
    document.querySelectorAll(".filter-btn").forEach(btn => {
      btn.classList.toggle("active", btn.dataset.filter === filter);
    });
    renderNotifications();
  }

  function loadMore() {
    displayedCount += batchSize;
    renderNotifications();
  }

  document.addEventListener("DOMContentLoaded", () => {
    renderNotifications();

    document.querySelectorAll(".filter-btn").forEach(btn => {
      btn.addEventListener("click", () => filterNotifications(btn.dataset.filter));
    });

    document.getElementById("markAllRead")?.addEventListener("click", markAllRead);
    document.getElementById("clearAll")?.addEventListener("click", clearAll);
    document.getElementById("loadMore")?.addEventListener("click", loadMore);

    // Live updates from global real-time poller
    document.addEventListener("vicinity:notifications-updated", (e) => {
      const payload = e.detail;
      if (payload && Array.isArray(payload.notifications)) {
        notificationsData = payload.notifications;
        renderNotifications();
      }
    });
  });
</script>
<?php $this->endSection(); ?>
