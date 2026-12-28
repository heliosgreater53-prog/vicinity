<?php $this->extend('layouts.main'); ?>

<?php $this->section('container_class'); ?>people-container<?php $this->endSection(); ?>

<?php
  $directory = $directory ?? [
    'may_know' => [],
    'discover' => [],
    'friends'  => [],
    'requests' => [],
    'counts'   => ['may_know' => 0, 'discover' => 0, 'friends' => 0, 'requests' => 0],
  ];
  $search = $search ?? '';
?>

<?php $this->section('styles'); ?>
<style>
  .people-container {
    flex: 1;
    min-width: 0;
  }
  .people-content {
    max-width: 920px;
    margin: 0 auto;
    padding: 24px 20px 60px;
  }
  .people-header {
    margin-bottom: 18px;
  }
  .people-header-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
  }
  .people-header h1 {
    font-size: 26px;
    font-weight: 800;
    color: var(--text-1);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .people-header h1 i {
    color: var(--accent);
  }
  .people-subtitle {
    margin: 6px 0 0;
    font-size: 13.5px;
    color: var(--text-3);
  }

  /* Tabs */
  .people-tabs {
    display: flex;
    gap: 8px;
    margin-bottom: 20px;
    border-bottom: 1.5px solid var(--border-light);
    padding-bottom: 12px;
    overflow-x: auto;
  }
  .people-tab-btn {
    padding: 9px 18px;
    border-radius: 999px;
    border: 1.5px solid var(--border-light);
    background: var(--surface);
    color: var(--text-2);
    font-size: 13.5px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    white-space: nowrap;
    font-family: inherit;
    transition: all 0.18s ease;
  }
  .people-tab-btn:hover {
    border-color: var(--accent);
    color: var(--accent);
  }
  .people-tab-btn.active {
    background: var(--accent);
    border-color: var(--accent);
    color: #fff;
    box-shadow: 0 3px 10px rgba(54, 160, 54, 0.25);
  }
  .people-tab-count {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 20px;
    height: 20px;
    padding: 0 6px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    background: var(--accent-light);
    color: var(--accent-dark);
  }
  .people-tab-btn.active .people-tab-count {
    background: rgba(255, 255, 255, 0.24);
    color: #fff;
  }
  .people-pane {
    display: none;
  }
  .people-pane.active {
    display: block;
  }

  /* Discover Search Bar */
  .people-search-bar {
    position: relative;
    margin-bottom: 20px;
    background: var(--surface);
    border: 1.5px solid var(--border-light);
    border-radius: var(--r-xl, 14px);
    display: flex;
    align-items: center;
    padding: 4px 14px;
    box-shadow: var(--shadow-sm);
    transition: border-color 0.18s ease, box-shadow 0.18s ease;
  }
  .people-search-bar:focus-within {
    border-color: var(--accent);
    box-shadow: 0 0 0 3px var(--accent-light);
  }
  .people-search-bar i.fa-magnifying-glass {
    color: var(--text-3);
    font-size: 14px;
    margin-right: 10px;
  }
  .people-search-bar input {
    flex: 1;
    border: none;
    background: transparent;
    padding: 10px 4px;
    font-size: 14px;
    color: var(--text-1);
    outline: none;
    font-family: inherit;
  }
  .people-search-clear {
    border: none;
    background: transparent;
    color: var(--text-3);
    width: 28px;
    height: 28px;
    border-radius: 50%;
    display: none;
    align-items: center;
    justify-content: center;
    cursor: pointer;
  }
  .people-search-clear:hover {
    background: var(--surface-2);
    color: var(--text-1);
  }

  /* Section Headings */
  .people-section-block {
    margin-bottom: 24px;
  }
  .people-section-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin: 0 0 10px;
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--text-3);
  }
  .people-section-heading span.heading-left {
    display: inline-flex;
    align-items: center;
    gap: 8px;
  }
  .people-section-heading i {
    color: var(--accent);
  }

  /* Styled List Container & Rows (List layout, NOT cards) */
  .people-list {
    background: var(--surface);
    border: 1.5px solid var(--border-light);
    border-radius: var(--r-xl, 16px);
    overflow: hidden;
    box-shadow: var(--shadow-sm);
  }
  .people-list-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    padding: 14px 18px;
    border-bottom: 1px solid var(--border-light);
    transition: background 0.15s ease;
  }
  .people-list-row:last-child {
    border-bottom: none;
  }
  .people-list-row:hover {
    background: var(--surface-2);
  }
  .people-row-main {
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
    flex: 1;
    text-decoration: none;
    color: inherit;
    cursor: pointer;
  }
  .people-row-main:hover .people-row-name {
    color: var(--accent);
    text-decoration: underline;
  }
  }
  .people-avatar-wrap {
    position: relative;
    width: 46px;
    height: 46px;
    flex-shrink: 0;
  }
  .people-avatar {
    width: 46px;
    height: 46px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--accent-light), var(--accent-muted));
    color: var(--accent-dark);
    font-weight: 800;
    font-size: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border: 1.5px solid var(--border-light);
  }
  .people-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }
  .people-status-dot {
    position: absolute;
    bottom: 1px;
    right: 1px;
    width: 11px;
    height: 11px;
    border-radius: 50%;
    border: 2px solid var(--surface);
    background: #9ca3af;
  }
  .people-status-dot.online {
    background: #22c55e;
  }
  .people-row-info {
    min-width: 0;
    flex: 1;
  }
  .people-row-title {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
  }
  .people-row-name {
    font-size: 14.5px;
    font-weight: 700;
    color: var(--text-1);
    line-height: 1.3;
  }
  .people-row-handle {
    font-size: 12.5px;
    font-weight: 500;
    color: var(--text-3);
  }
  .people-self-pill {
    display: inline-flex;
    align-items: center;
    padding: 2px 8px;
    border-radius: 999px;
    font-size: 10.5px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    background: var(--accent-light);
    color: var(--accent-dark);
  }
  [data-theme="dark"] .people-self-pill { color: #4ade80; }
  .people-list-row.is-self {
    background: linear-gradient(90deg, hsla(140, 62%, 39%, 0.06), transparent);
  }
  .people-online-tag {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 11.5px;
    font-weight: 600;
    color: var(--text-3);
  }
  .people-online-tag.online {
    color: #22c55e;
  }
  .people-row-sub {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: 3px;
    font-size: 12.5px;
    color: var(--text-2);
  }
  .people-row-sub span {
    display: inline-flex;
    align-items: center;
    gap: 5px;
  }
  .people-mutual-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 2px 8px;
    border-radius: 999px;
    background: var(--accent-light);
    color: var(--accent-dark);
    font-size: 11.5px;
    font-weight: 600;
  }
  .people-row-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
  }
  .btn-people {
    padding: 7px 14px;
    border-radius: 999px;
    border: 1.5px solid var(--border);
    background: var(--surface);
    color: var(--text-1);
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-family: inherit;
    transition: all 0.16s ease;
    white-space: nowrap;
  }
  .btn-people:disabled {
    opacity: 0.6;
    cursor: wait;
  }
  .btn-people-primary {
    background: var(--accent);
    border-color: var(--accent);
    color: #fff;
  }
  .btn-people-primary:hover:not(:disabled) {
    background: var(--accent-dark);
    border-color: var(--accent-dark);
  }
  .btn-people-subtle {
    background: var(--surface-2);
    border-color: var(--border);
    color: var(--text-2);
  }
  .btn-people-subtle:hover:not(:disabled) {
    border-color: var(--accent);
    color: var(--accent);
  }
  .btn-people-danger {
    background: transparent;
    border-color: rgba(239, 68, 68, 0.35);
    color: #ef4444;
  }
  .btn-people-danger:hover:not(:disabled) {
    background: rgba(239, 68, 68, 0.1);
    border-color: #ef4444;
  }
  .btn-people-friend {
    background: var(--accent-light);
    border-color: var(--accent);
    color: var(--accent-dark);
  }

  .people-empty {
    background: var(--surface);
    border: 1.5px solid var(--border-light);
    border-radius: var(--r-xl, 16px);
    padding: 36px 20px;
    text-align: center;
    color: var(--text-3);
  }
  .people-empty i {
    font-size: 2rem;
    color: var(--accent);
    opacity: 0.75;
    margin-bottom: 10px;
    display: block;
  }
  .people-empty h3 {
    margin: 0 0 4px;
    font-size: 16px;
    color: var(--text-1);
  }
  .people-empty p {
    margin: 0;
    font-size: 13.5px;
  }

  #peopleToastStack {
    position: fixed;
    top: 84px;
    right: 24px;
    z-index: 9400;
    display: flex;
    flex-direction: column;
    gap: 8px;
    pointer-events: none;
  }
  .people-toast {
    pointer-events: auto;
    background: var(--surface);
    color: var(--text-1);
    border: 1px solid var(--accent);
    border-left: 4px solid var(--accent);
    border-radius: 10px;
    padding: 10px 14px;
    font-size: 13px;
    font-weight: 600;
    box-shadow: 0 10px 26px rgba(0, 0, 0, 0.22);
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .people-toast.error {
    border-color: #ef4444;
    border-left-color: #ef4444;
    color: #fca5a5;
  }

  @media (max-width: 640px) {
    .people-list-row {
      flex-direction: column;
      align-items: stretch;
      gap: 10px;
    }
    .people-row-actions {
      justify-content: flex-end;
    }
  }
</style>
<?php $this->endSection(); ?>

<div id="peopleToastStack" aria-live="polite"></div>

<div class="people-content">
  <div class="people-header">
    <div class="people-header-top">
      <h1><i class="fa-solid fa-user-group"></i> People</h1>
    </div>
    <p class="people-subtitle">Discover neighbors, connect with friends, manage requests, and chat in real time</p>
  </div>

  <!-- Three Switchable Tabs -->
  <div class="people-tabs" role="tablist" aria-label="People sections">
    <button type="button" class="people-tab-btn active" data-tab="discover" role="tab" aria-selected="true">
      <i class="fa-solid fa-compass"></i> Discover
      <span class="people-tab-count" id="discoverCount"><?= (int) ($directory['counts']['discover'] ?? 0) ?></span>
    </button>
    <button type="button" class="people-tab-btn" data-tab="friends" role="tab" aria-selected="false">
      <i class="fa-solid fa-user-check"></i> Friends
      <span class="people-tab-count" id="friendsCount"><?= (int) ($directory['counts']['friends'] ?? 0) ?></span>
    </button>
    <button type="button" class="people-tab-btn" data-tab="requests" role="tab" aria-selected="false">
      <i class="fa-solid fa-user-plus"></i> Requests
      <span class="people-tab-count" id="requestsCount"><?= (int) ($directory['counts']['requests'] ?? 0) ?></span>
    </button>
  </div>

  <!-- TAB 1: DISCOVER -->
  <section id="tab-discover" class="people-pane active" role="tabpanel">
    <div class="people-search-bar">
      <i class="fa-solid fa-magnifying-glass"></i>
      <input type="text"
             id="peopleSearchInput"
             value="<?= e($search) ?>"
             placeholder="Search registered users by name or @handle..."
             aria-label="Search people by name or handle"
             autocomplete="off" />
      <button type="button" class="people-search-clear" id="peopleSearchClear" aria-label="Clear search">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <div id="peopleMayKnowSection" class="people-section-block" style="display:none;">
      <h2 class="people-section-heading">
        <span class="heading-left"><i class="fa-solid fa-people-arrows"></i> People you may know</span>
        <span id="mayKnowHeadingCount">0</span>
      </h2>
      <div class="people-list" id="mayKnowList"></div>
    </div>

    <div class="people-section-block">
      <h2 class="people-section-heading">
        <span class="heading-left"><i class="fa-solid fa-users"></i> All Registered Users</span>
        <span id="discoverHeadingCount">0</span>
      </h2>
      <div class="people-list" id="discoverList"></div>
      <div class="people-empty" id="discoverEmpty" style="display:none;">
        <i class="fa-regular fa-face-meh"></i>
        <h3>No matching users found</h3>
        <p>Try searching a different name or @handle.</p>
      </div>
    </div>
  </section>

  <!-- TAB 2: FRIENDS -->
  <section id="tab-friends" class="people-pane" role="tabpanel">
    <div class="people-section-block">
      <h2 class="people-section-heading">
        <span class="heading-left"><i class="fa-solid fa-user-check"></i> Your Friends</span>
        <span id="friendsHeadingCount">0</span>
      </h2>
      <div class="people-list" id="friendsList"></div>
      <div class="people-empty" id="friendsEmpty" style="display:none;">
        <i class="fa-regular fa-handshake"></i>
        <h3>No friends added yet</h3>
        <p>Explore the Discover tab and add neighbors to start chatting.</p>
      </div>
    </div>
  </section>

  <!-- TAB 3: REQUESTS -->
  <section id="tab-requests" class="people-pane" role="tabpanel">
    <div class="people-section-block">
      <h2 class="people-section-heading">
        <span class="heading-left"><i class="fa-solid fa-inbox"></i> Friend Requests</span>
        <span id="requestsHeadingCount">0</span>
      </h2>
      <div class="people-list" id="requestsList"></div>
      <div class="people-empty" id="requestsEmpty" style="display:none;">
        <i class="fa-regular fa-bell-slash"></i>
        <h3>No pending friend requests</h3>
        <p>New friend requests from community members will appear here in real time.</p>
      </div>
    </div>
  </section>
</div>

<?php $this->section('scripts'); ?>
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const csrfToken = "<?= csrf_token() ?>";
    let directory = <?= json_encode($directory, JSON_UNESCAPED_UNICODE) ?>;
    let activeTab = "discover";
    let searchQuery = (document.getElementById("peopleSearchInput")?.value || "").trim();

    function escHtml(str) {
      return String(str == null ? "" : str).replace(/[&<>"']/g, (c) => ({
        "&": "&amp;", "<": "&lt;", ">": "&gt;", "\"": "&quot;", "'": "&#39;"
      }[c]));
    }

    function showPeopleToast(msg, isError = false) {
      const stack = document.getElementById("peopleToastStack");
      if (!stack) return;
      const el = document.createElement("div");
      el.className = "people-toast" + (isError ? " error" : "");
      el.innerHTML = `<i class="fa-solid ${isError ? "fa-triangle-exclamation" : "fa-circle-check"}"></i><span>${escHtml(msg)}</span>`;
      stack.appendChild(el);
      setTimeout(() => el.remove(), 3400);
    }

    async function postAction(url) {
      const res = await fetch(url, {
        method: "POST",
        credentials: "same-origin",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": csrfToken,
          "Accept": "application/json"
        },
        body: JSON.stringify({ _csrf_token: csrfToken })
      });
      const data = await res.json().catch(() => ({}));
      return { ok: res.ok && !!data.ok, data };
    }

    function switchTab(tabName) {
      const valid = ["discover", "friends", "requests"].includes(tabName) ? tabName : "discover";
      activeTab = valid;
      document.querySelectorAll(".people-tab-btn").forEach((b) => {
        const isOn = b.dataset.tab === valid;
        b.classList.toggle("active", isOn);
        b.setAttribute("aria-selected", isOn ? "true" : "false");
      });
      document.querySelectorAll(".people-pane").forEach((p) => {
        p.classList.toggle("active", p.id === `tab-${valid}`);
      });
      if (window.location.hash !== `#${valid}`) {
        history.replaceState(null, "", `#${valid}`);
      }
    }

    document.querySelectorAll(".people-tab-btn").forEach((btn) => {
      btn.addEventListener("click", () => switchTab(btn.dataset.tab));
    });

    const initialHash = window.location.hash.replace("#", "").toLowerCase();
    if (["discover", "friends", "requests"].includes(initialHash)) {
      switchTab(initialHash);
    }

    function filterBySearch(items) {
      const q = searchQuery.trim().toLowerCase().replace(/^@+/, "");
      if (!q) return items;
      return items.filter((u) => {
        const nameMatch = (u.name || "").toLowerCase().includes(q);
        const handleMatch = u.handle && String(u.handle).toLowerCase().includes(q);
        return nameMatch || handleMatch;
      });
    }

    function renderAvatarHtml(u) {
      const avatarInner = u.avatar
        ? `<img src="${escHtml(u.avatar)}" alt="${escHtml(u.name)}" />`
        : escHtml(u.initials || "?");
      return `
        <div class="people-avatar-wrap">
          <div class="people-avatar">${avatarInner}</div>
          <span class="people-status-dot ${u.is_online ? "online" : ""}" title="${escHtml(u.status_label || "")}"></span>
        </div>
      `;
    }

    function renderMutualBadge(u) {
      if (!u.mutual_count || u.mutual_count <= 0) return "";
      const names = Array.isArray(u.mutual_names) && u.mutual_names.length > 0
        ? ` (${u.mutual_names.map(escHtml).join(", ")}${u.mutual_count > u.mutual_names.length ? ", ..." : ""})`
        : "";
      const label = `${u.mutual_count} mutual ${u.mutual_count === 1 ? "friend" : "friends"}${names}`;
      return `<span class="people-mutual-pill"><i class="fa-solid fa-user-group"></i> ${label}</span>`;
    }

    function renderDiscoverRow(u) {
      const isSelf = Boolean(u.is_self) || u.relation === "self";
      let actionsHtml = "";

      if (isSelf) {
        actionsHtml = `
          <a href="/people/${Number(u.id)}" class="btn-people btn-people-subtle" style="text-decoration:none;">
            <i class="fa-regular fa-user"></i> View Profile
          </a>
          <a href="/settings" class="btn-people btn-people-primary" style="text-decoration:none;">
            <i class="fa-solid fa-pen"></i> Edit Profile
          </a>
        `;
      } else {
        let primaryBtn = "";
        if (u.relation === "friend") {
          primaryBtn = `
            <button type="button" class="btn-people btn-people-friend js-open-chat" data-user-id="${Number(u.id)}">
              <i class="fa-solid fa-check"></i> Friends
            </button>
          `;
        } else if (u.relation === "outgoing_pending") {
          primaryBtn = `
            <button type="button" class="btn-people btn-people-subtle js-cancel-req" data-user-id="${Number(u.id)}" title="Click to cancel request">
              <i class="fa-solid fa-clock"></i> Requested
            </button>
          `;
        } else if (u.relation === "incoming_pending") {
          primaryBtn = `
            <button type="button" class="btn-people btn-people-primary js-accept-req" data-request-id="${Number(u.request_id)}">
              <i class="fa-solid fa-user-check"></i> Accept
            </button>
          `;
        } else {
          primaryBtn = `
            <button type="button" class="btn-people btn-people-primary js-add-friend" data-user-id="${Number(u.id)}">
              <i class="fa-solid fa-user-plus"></i> Add
            </button>
          `;
        }
        actionsHtml = `
          ${primaryBtn}
          <button type="button" class="btn-people btn-people-danger js-block-user" data-user-id="${Number(u.id)}">
            <i class="fa-solid fa-ban"></i> Block
          </button>
        `;
      }

      return `
        <div class="people-list-row${isSelf ? " is-self" : ""}" data-user-id="${Number(u.id)}">
          <a class="people-row-main" href="/people/${Number(u.id)}">
            ${renderAvatarHtml(u)}
            <div class="people-row-info">
              <div class="people-row-title">
                <span class="people-row-name">${escHtml(u.name)}</span>
                ${u.is_verified ? `<i class="fa-solid fa-circle-check" style="color:#0ea5e9;font-size:12px;" title="Verified Neighbor"></i>` : ""}
                ${isSelf ? `<span class="people-self-pill">You</span>` : ""}
                ${u.handle ? `<span class="people-row-handle">@${escHtml(u.handle)}</span>` : ""}
                <span class="people-online-tag ${u.is_online ? "online" : ""}">
                  &bull; ${escHtml(u.is_online ? "Online" : (u.status_label || "Offline"))}
                </span>
              </div>
              <div class="people-row-sub">
                <span><i class="fa-solid fa-location-dot" style="color:var(--accent);"></i> ${escHtml(u.community_label || "Neighborhood member")}</span>
                ${isSelf ? "" : renderMutualBadge(u)}
              </div>
            </div>
          </a>
          <div class="people-row-actions">
            ${actionsHtml}
          </div>
        </div>
      `;
    }

    function renderFriendRow(u) {
      return `
        <div class="people-list-row" data-user-id="${Number(u.id)}">
          <a class="people-row-main" href="/people/${Number(u.id)}">
            ${renderAvatarHtml(u)}
            <div class="people-row-info">
              <div class="people-row-title">
                <span class="people-row-name">${escHtml(u.name)}</span>
                ${u.handle ? `<span class="people-row-handle">@${escHtml(u.handle)}</span>` : ""}
                <span class="people-online-tag ${u.is_online ? "online" : ""}">
                  &bull; ${escHtml(u.is_online ? "Online" : (u.status_label || "Offline"))}
                </span>
              </div>
              <div class="people-row-sub">
                <span><i class="fa-solid fa-location-dot" style="color:var(--accent);"></i> ${escHtml(u.community_label || "Neighborhood member")}</span>
                ${renderMutualBadge(u)}
              </div>
            </div>
          </a>
          <div class="people-row-actions">
            <button type="button" class="btn-people btn-people-primary js-open-chat" data-user-id="${Number(u.id)}">
              <i class="fa-solid fa-comment-dots"></i> Chat
            </button>
            <button type="button" class="btn-people btn-people-danger js-unfriend-btn" data-user-id="${Number(u.id)}">
              <i class="fa-solid fa-user-minus"></i> Unfriend
            </button>
          </div>
        </div>
      `;
    }

    function renderRequestRow(u) {
      return `
        <div class="people-list-row" data-user-id="${Number(u.id)}" data-request-id="${Number(u.request_id)}">
          <a class="people-row-main" href="/people/${Number(u.id)}">
            ${renderAvatarHtml(u)}
            <div class="people-row-info">
              <div class="people-row-title">
                <span class="people-row-name">${escHtml(u.name)}</span>
                ${u.handle ? `<span class="people-row-handle">@${escHtml(u.handle)}</span>` : ""}
                ${u.requested_ago ? `<span class="people-online-tag">&bull; Requested ${escHtml(u.requested_ago)}</span>` : ""}
              </div>
              <div class="people-row-sub">
                <span><i class="fa-solid fa-location-dot" style="color:var(--accent);"></i> ${escHtml(u.community_label || "Neighborhood member")}</span>
                ${renderMutualBadge(u)}
              </div>
            </div>
          </a>
          <div class="people-row-actions">
            <button type="button" class="btn-people btn-people-primary js-accept-req" data-request-id="${Number(u.request_id)}">
              <i class="fa-solid fa-check"></i> Accept
            </button>
            <button type="button" class="btn-people btn-people-danger js-decline-req" data-request-id="${Number(u.request_id)}">
              <i class="fa-solid fa-xmark"></i> Decline
            </button>
          </div>
        </div>
      `;
    }

    function syncSidebarRequestsBadge(count) {
      document.querySelectorAll(".js-people-req-badge").forEach((el) => {
        el.textContent = count;
        el.style.display = count > 0 ? "" : "none";
      });
    }

    function renderAll() {
      const mayKnowAll  = Array.isArray(directory.may_know) ? directory.may_know : [];
      const discoverAll = Array.isArray(directory.discover) ? directory.discover : [];
      const friendsAll  = Array.isArray(directory.friends)  ? directory.friends  : [];
      const requestsAll = Array.isArray(directory.requests) ? directory.requests : [];

      const mayKnowFiltered  = filterBySearch(mayKnowAll);
      const discoverFiltered = filterBySearch(discoverAll);

      // Update Tab & Header Counters
      const totalDiscover = mayKnowAll.length + discoverAll.length;
      document.getElementById("discoverCount").textContent = totalDiscover;
      document.getElementById("friendsCount").textContent  = friendsAll.length;
      document.getElementById("requestsCount").textContent = requestsAll.length;
      syncSidebarRequestsBadge(requestsAll.length);

      // Render People You May Know (Mutual Friends)
      const mayKnowSec  = document.getElementById("peopleMayKnowSection");
      const mayKnowList = document.getElementById("mayKnowList");
      document.getElementById("mayKnowHeadingCount").textContent = mayKnowFiltered.length;
      if (mayKnowFiltered.length > 0) {
        mayKnowSec.style.display = "";
        mayKnowList.innerHTML = mayKnowFiltered.map(renderDiscoverRow).join("");
      } else {
        mayKnowSec.style.display = "none";
        mayKnowList.innerHTML = "";
      }

      // Render All Registered Users
      const discoverList  = document.getElementById("discoverList");
      const discoverEmpty = document.getElementById("discoverEmpty");
      document.getElementById("discoverHeadingCount").textContent = discoverFiltered.length;
      if (discoverFiltered.length > 0) {
        discoverList.style.display = "";
        discoverList.innerHTML = discoverFiltered.map(renderDiscoverRow).join("");
        discoverEmpty.style.display = "none";
      } else {
        discoverList.style.display = "none";
        discoverList.innerHTML = "";
        discoverEmpty.style.display = mayKnowFiltered.length === 0 ? "" : "none";
      }

      // Render Friends List
      const friendsList  = document.getElementById("friendsList");
      const friendsEmpty = document.getElementById("friendsEmpty");
      document.getElementById("friendsHeadingCount").textContent = friendsAll.length;
      if (friendsAll.length > 0) {
        friendsList.style.display = "";
        friendsList.innerHTML = friendsAll.map(renderFriendRow).join("");
        friendsEmpty.style.display = "none";
      } else {
        friendsList.style.display = "none";
        friendsList.innerHTML = "";
        friendsEmpty.style.display = "";
      }

      // Render Requests List
      const requestsList  = document.getElementById("requestsList");
      const requestsEmpty = document.getElementById("requestsEmpty");
      document.getElementById("requestsHeadingCount").textContent = requestsAll.length;
      if (requestsAll.length > 0) {
        requestsList.style.display = "";
        requestsList.innerHTML = requestsAll.map(renderRequestRow).join("");
        requestsEmpty.style.display = "none";
      } else {
        requestsList.style.display = "none";
        requestsList.innerHTML = "";
        requestsEmpty.style.display = "";
      }
    }

    // Event Delegation for All Real-Time People Actions
    document.querySelector(".people-content")?.addEventListener("click", async (e) => {
      const btn = e.target.closest("button");
      if (!btn || btn.disabled) return;

      if (btn.classList.contains("js-add-friend")) {
        const uid = btn.dataset.userId;
        btn.disabled = true;
        const { ok, data } = await postAction(`/api/people/${encodeURIComponent(uid)}/add`);
        if (!ok) {
          btn.disabled = false;
          showPeopleToast(data.error || "Could not send friend request.", true);
          return;
        }
        if (data.directory) directory = data.directory;
        renderAll();
        showPeopleToast(data.message || "Friend request sent.");
        if (window.VicinityMessenger) window.VicinityMessenger.refreshContacts();
        return;
      }

      if (btn.classList.contains("js-cancel-req")) {
        const uid = btn.dataset.userId;
        btn.disabled = true;
        const { ok, data } = await postAction(`/api/people/${encodeURIComponent(uid)}/cancel`);
        if (!ok) {
          btn.disabled = false;
          showPeopleToast(data.error || "Could not cancel request.", true);
          return;
        }
        if (data.directory) directory = data.directory;
        renderAll();
        showPeopleToast(data.message || "Request cancelled.");
        return;
      }

      if (btn.classList.contains("js-block-user")) {
        const uid = btn.dataset.userId;
        btn.disabled = true;
        const { ok, data } = await postAction(`/api/people/${encodeURIComponent(uid)}/block`);
        if (!ok) {
          btn.disabled = false;
          showPeopleToast(data.error || "Could not block user.", true);
          return;
        }
        if (data.directory) directory = data.directory;
        renderAll();
        showPeopleToast(data.message || "User blocked.");
        if (window.VicinityMessenger) window.VicinityMessenger.refreshContacts();
        return;
      }

      if (btn.classList.contains("js-accept-req")) {
        const rid = btn.dataset.requestId;
        btn.disabled = true;
        const { ok, data } = await postAction(`/api/people/requests/${encodeURIComponent(rid)}/accept`);
        if (!ok) {
          btn.disabled = false;
          showPeopleToast(data.error || "Could not accept request.", true);
          return;
        }
        if (data.directory) directory = data.directory;
        renderAll();
        showPeopleToast(data.message || "Friend added!");
        if (window.VicinityMessenger) window.VicinityMessenger.refreshContacts();
        return;
      }

      if (btn.classList.contains("js-decline-req")) {
        const rid = btn.dataset.requestId;
        btn.disabled = true;
        const { ok, data } = await postAction(`/api/people/requests/${encodeURIComponent(rid)}/decline`);
        if (!ok) {
          btn.disabled = false;
          showPeopleToast(data.error || "Could not decline request.", true);
          return;
        }
        if (data.directory) directory = data.directory;
        renderAll();
        showPeopleToast(data.message || "Friend request declined.");
        return;
      }

      if (btn.classList.contains("js-unfriend-btn")) {
        const uid = btn.dataset.userId;
        btn.disabled = true;
        const { ok, data } = await postAction(`/api/people/${encodeURIComponent(uid)}/unfriend`);
        if (!ok) {
          btn.disabled = false;
          showPeopleToast(data.error || "Could not remove friend.", true);
          return;
        }
        if (data.directory) directory = data.directory;
        renderAll();
        showPeopleToast(data.message || "Removed from friends.");
        if (window.VicinityMessenger) window.VicinityMessenger.refreshContacts();
        return;
      }

      if (btn.classList.contains("js-open-chat")) {
        const uid = Number(btn.dataset.userId);
        if (window.VicinityMessenger && typeof window.VicinityMessenger.openChat === "function") {
          window.VicinityMessenger.openChat(uid);
        }
      }
    });

    // Real-Time Search Filtering (instant client-side by name or @handle)
    const searchInput = document.getElementById("peopleSearchInput");
    const searchClear = document.getElementById("peopleSearchClear");

    function syncSearchClear() {
      if (searchClear && searchInput) {
        searchClear.style.display = searchInput.value.trim().length > 0 ? "flex" : "none";
      }
    }

    if (searchInput) {
      searchInput.addEventListener("input", () => {
        searchQuery = searchInput.value.trim();
        syncSearchClear();
        renderAll();
      });
    }
    if (searchClear && searchInput) {
      searchClear.addEventListener("click", () => {
        searchInput.value = "";
        searchQuery = "";
        syncSearchClear();
        renderAll();
        searchInput.focus();
      });
    }

    // Background Real-Time State & Presence Sync (every 4s)
    async function refreshPeopleState() {
      try {
        const res = await fetch("/api/people/state", {
          credentials: "same-origin",
          headers: { "Accept": "application/json" }
        });
        if (!res.ok) return;
        const data = await res.json();
        if (data && data.ok) {
          directory = {
            may_know: data.may_know || [],
            discover: data.discover || [],
            friends:  data.friends  || [],
            requests: data.requests || [],
            counts:   data.counts   || {}
          };
          renderAll();
        }
      } catch (e) {
        // silent background retry
      }
    }

    syncSearchClear();
    renderAll();
    setInterval(refreshPeopleState, 4000);
    window.addEventListener("focus", refreshPeopleState);
  });
</script>
<?php $this->endSection(); ?>
