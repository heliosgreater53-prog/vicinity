<?php $this->extend('layouts.main'); ?>

<?php $this->section('styles'); ?>
<style>
  /* Click-controlled post options menu (prevents sticky :hover) */
  .post-menu:hover .post-menu-dropdown {
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
  }

  .post-menu.open .post-menu-dropdown,
  .post-menu.open:hover .post-menu-dropdown {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
    transform: translateY(0) scale(1);
  }

  .post-menu-dropdown button.post-menu-item {
    width: 100%;
    border: none;
    background: transparent;
    text-align: left;
    cursor: pointer;
    font-family: inherit;
  }

  .post-menu-dropdown button.post-menu-item:disabled {
    opacity: 0.6;
    cursor: default;
  }

  /* Pinned post visual indicator */
  .post.is-pinned {
    border-color: var(--accent);
    box-shadow: 0 4px 16px rgba(38, 124, 38, 0.08);
  }

  .post-header-right {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
  }

  .post-pinned-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3px 9px;
    border-radius: var(--r-full);
    background: var(--accent-light);
    color: var(--accent-dark);
    font-size: 11px;
    font-weight: 700;
  }

  .post-pinned-badge[hidden] {
    display: none;
  }

  .post-boosted-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 9px;
    border-radius: var(--r-full);
    background: rgba(245, 158, 11, 0.14);
    color: #b45309;
    border: 1px solid rgba(245, 158, 11, 0.32);
    font-size: 11px;
    font-weight: 700;
  }
  [data-theme="dark"] .post-boosted-badge {
    color: #fbbf24;
  }

  /* Like / Dislike active states */
  .post-action-btn.is-active-like {
    background: var(--accent-light);
    color: var(--accent-dark);
    font-weight: 700;
  }

  .post-action-btn.is-active-dislike {
    background: var(--danger-light);
    color: var(--danger);
    font-weight: 700;
  }

  .post-action-btn.js-react-btn[data-reaction="dislike"]:hover {
    background: var(--danger-light);
    color: var(--danger);
  }

  /* Responsive Comments Drawer / Mobile Bottom Sheet */
  .comments-overlay {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.45);
    backdrop-filter: blur(2px);
    z-index: 1100;
    display: flex;
    justify-content: flex-end;
  }

  .comments-overlay[hidden] {
    display: none;
  }

  .comments-drawer {
    width: min(460px, 92vw);
    height: 100vh;
    height: 100dvh;
    background: var(--surface);
    border-left: 1px solid var(--border);
    box-shadow: -12px 0 36px rgba(0, 0, 0, 0.16);
    display: flex;
    flex-direction: column;
    animation: drawerSlideIn 0.22s ease-out;
  }

  @keyframes drawerSlideIn {
    from {
      transform: translateX(24px);
      opacity: 0.7;
    }

    to {
      transform: translateX(0);
      opacity: 1;
    }
  }

  .comments-drawer-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 18px;
    border-bottom: 1px solid var(--border-light);
    flex-shrink: 0;
  }

  .comments-drawer-header h2 {
    margin: 0;
    font-size: 16px;
    font-weight: 700;
    color: var(--text-1);
  }

  .comments-close-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 11px;
    border-radius: var(--r-md);
    border: 1px solid var(--border);
    background: var(--surface-2);
    color: var(--text-2);
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
  }

  .comments-close-btn:hover {
    background: var(--surface-3);
    color: var(--text-1);
  }

  .comments-drawer-scroll {
    flex: 1;
    overflow-y: auto;
    padding: 16px 18px;
    display: flex;
    flex-direction: column;
    gap: 14px;
  }

  .drawer-post-preview {
    background: var(--surface-2);
    border: 1px solid var(--border-light);
    border-radius: var(--r-lg);
    padding: 14px;
  }

  .drawer-post-preview .post-text {
    margin-top: 10px;
    font-size: 13.5px;
  }

  .drawer-post-preview .post-image {
    margin: 10px 0 0;
    width: 100%;
    border-radius: var(--r-md);
    border: 1px solid var(--border-light);
  }

  .drawer-post-preview .post-image img {
    max-height: 220px;
    width: 100%;
    object-fit: cover;
    border-radius: var(--r-md);
  }

  .drawer-engagement-row {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 12px;
    padding-top: 10px;
    border-top: 1px solid var(--border-light);
    flex-wrap: wrap;
  }

  .drawer-engagement-stat {
    font-size: 12.5px;
    color: var(--text-3);
    margin-left: auto;
    font-weight: 500;
  }

  .comments-list-heading {
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--text-3);
    margin: 2px 0 0;
  }

  .comments-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
  }

  .comment-item {
    display: flex;
    align-items: flex-start;
    gap: 10px;
  }

  .comment-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: var(--accent-light);
    color: var(--accent-dark);
    font-size: 11px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }

  .comment-bubble {
    flex: 1;
    min-width: 0;
    background: var(--surface-2);
    border: 1px solid var(--border-light);
    border-radius: var(--r-lg);
    padding: 9px 12px;
  }

  .comment-meta-row {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 3px;
  }

  .comment-author {
    font-size: 13px;
    font-weight: 700;
    color: var(--text-1);
  }

  .comment-time {
    font-size: 11px;
    color: var(--text-3);
    flex-shrink: 0;
  }

  .comment-body {
    font-size: 13px;
    line-height: 1.45;
    color: var(--text-2);
    margin: 0;
    word-break: break-word;
  }

  .comments-state {
    text-align: center;
    color: var(--text-3);
    font-size: 13px;
    padding: 20px 10px;
  }

  .comments-composer {
    border-top: 1px solid var(--border-light);
    padding: 12px 16px;
    background: var(--surface);
    flex-shrink: 0;
  }

  .comments-composer-row {
    display: flex;
    align-items: flex-end;
    gap: 8px;
  }

  .comments-composer textarea {
    flex: 1;
    min-height: 40px;
    max-height: 110px;
    resize: vertical;
    border: 1.5px solid var(--border);
    border-radius: var(--r-lg);
    padding: 9px 12px;
    font-size: 13.5px;
    font-family: inherit;
    background: var(--surface-2);
    color: var(--text-1);
    line-height: 1.4;
  }

  .comments-composer textarea:focus {
    outline: none;
    border-color: var(--accent);
    background: var(--surface);
  }

  .comments-submit-btn {
    padding: 10px 15px;
    border: none;
    border-radius: var(--r-lg);
    background: var(--accent);
    color: #fff;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }

  .comments-submit-btn:hover {
    background: var(--accent-dark);
  }

  .comments-submit-btn:disabled {
    opacity: 0.6;
    cursor: wait;
  }

  .comments-error-text {
    margin: 6px 0 0;
    font-size: 12px;
    color: var(--danger);
  }

  @media (max-width: 768px) {
    .comments-overlay {
      align-items: flex-end;
      justify-content: stretch;
    }

    .comments-drawer {
      width: 100%;
      height: 92vh;
      height: 92dvh;
      border-left: none;
      border-top: 1px solid var(--border);
      border-radius: 20px 20px 0 0;
      animation: sheetSlideUp 0.22s ease-out;
    }

    @keyframes sheetSlideUp {
      from {
        transform: translateY(30px);
        opacity: 0.7;
      }

      to {
        transform: translateY(0);
        opacity: 1;
      }
    }
  }

  /* Share & Report Modals */
  .feed-modal-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.5);
    backdrop-filter: blur(2px);
    z-index: 1150;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
  }

  .feed-modal-backdrop[hidden] {
    display: none;
  }

  .feed-modal {
    width: 100%;
    max-width: 440px;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r-xl);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.22);
    overflow: hidden;
  }

  .feed-modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 18px;
    border-bottom: 1px solid var(--border-light);
  }

  .feed-modal-header h3 {
    margin: 0;
    font-size: 16px;
    font-weight: 700;
    color: var(--text-1);
  }

  .feed-modal-body {
    padding: 16px 18px 18px;
  }

  .share-link-row {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 10px;
  }

  .share-link-input {
    flex: 1;
    padding: 9px 12px;
    border: 1.5px solid var(--border);
    border-radius: var(--r-md);
    background: var(--surface-2);
    color: var(--text-1);
    font-size: 13px;
    font-family: inherit;
    min-width: 0;
  }

  .share-link-input:focus {
    outline: none;
    border-color: var(--accent);
  }

  .share-copy-btn {
    padding: 9px 14px;
    border: none;
    border-radius: var(--r-md);
    background: var(--accent);
    color: #fff;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    flex-shrink: 0;
  }

  .share-copy-btn:hover {
    background: var(--accent-dark);
  }

  .share-feedback {
    margin: 8px 0 0;
    font-size: 12.5px;
    font-weight: 600;
    min-height: 18px;
  }

  .share-feedback.success {
    color: #16a34a;
  }

  .share-feedback.error {
    color: var(--danger);
  }

  .report-reasons {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin: 10px 0 12px;
  }

  .report-reason-opt {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 10px;
    border: 1px solid var(--border-light);
    border-radius: var(--r-md);
    cursor: pointer;
    font-size: 13px;
    color: var(--text-1);
  }

  .report-reason-opt:hover {
    background: var(--surface-2);
  }

  .report-details-input {
    width: 100%;
    min-height: 68px;
    padding: 8px 10px;
    border: 1.5px solid var(--border);
    border-radius: var(--r-md);
    background: var(--surface-2);
    color: var(--text-1);
    font-family: inherit;
    font-size: 13px;
    resize: vertical;
  }

  .report-actions {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    margin-top: 14px;
  }

  /* Interactive Poll Card Styles */
  .post-poll-card {
    margin-top: 12px;
    padding: 14px 16px;
    border-radius: var(--r-lg);
    background: var(--surface-2);
    border: 1px solid var(--border);
  }
  .post-poll-question {
    font-size: 14.5px;
    font-weight: 700;
    color: var(--text-1);
    margin: 0 0 10px;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .post-poll-opt {
    position: relative;
    width: 100%;
    text-align: left;
    border: 1.5px solid var(--border);
    background: var(--surface);
    color: var(--text-1);
    border-radius: 10px;
    padding: 9px 12px;
    margin-bottom: 7px;
    cursor: pointer;
    overflow: hidden;
    font-family: inherit;
    font-size: 13.5px;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    transition: border-color var(--t-fast);
  }
  .post-poll-opt:hover:not(:disabled) { border-color: var(--accent); }
  .post-poll-opt.is-voted { border-color: var(--accent); }
  .post-poll-fill {
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    background: var(--accent-light);
    transition: width 0.35s var(--ease-out);
    z-index: 0;
  }
  .post-poll-opt.is-voted .post-poll-fill { background: hsla(140, 62%, 39%, 0.24); }
  .post-poll-opt > span { position: relative; z-index: 1; }
  .post-poll-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 11.5px;
    color: var(--text-3);
    margin-top: 6px;
  }

  /* Threaded Comment Replies & Actions */
  .comment-replies {
    margin-left: 42px;
    margin-top: 8px;
    padding-left: 12px;
    border-left: 2px solid var(--border);
    display: flex;
    flex-direction: column;
    gap: 8px;
  }
  .comment-actions-bar {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-top: 5px;
    font-size: 11.5px;
  }
  .comment-act-btn {
    border: none;
    background: transparent;
    color: var(--text-3);
    font-weight: 600;
    cursor: pointer;
    padding: 0;
    font-family: inherit;
    font-size: 11.5px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
  }
  .comment-act-btn:hover, .comment-act-btn.is-liked { color: var(--accent); }
  .comment-act-btn.danger:hover { color: var(--danger); }
  .replying-banner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 6px 10px;
    margin-bottom: 6px;
    border-radius: 8px;
    background: var(--accent-light);
    color: var(--accent-dark);
    font-size: 12px;
    font-weight: 600;
  }
  [data-theme="dark"] .replying-banner { color: #4ade80; }

  /* Toast feedback */
  .feed-toast-container {
    position: fixed;
    top: 1rem;
    right: 1rem;
    z-index: 9999;
    display: flex;
    flex-direction: column;
    gap: 8px;
    pointer-events: none;
  }

  .feed-toast {
    pointer-events: auto;
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 11px 16px;
    border-radius: 10px;
    color: #fff;
    font-size: 13.5px;
    font-weight: 600;
    box-shadow: 0 10px 26px rgba(0, 0, 0, 0.22);
    max-width: 360px;
  }

  .feed-toast.success {
    background: hsl(140, 62%, 35%);
  }

  .feed-toast.error {
    background: hsl(0, 72%, 45%);
  }

  .post-edited-tag {
    font-size: 11px;
    color: var(--text-3);
    font-weight: 500;
    margin-left: 4px;
  }

  /* Weekly Top Neighbors Leaderboard & Live Right Sidebar */
  .home-feed-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 332px;
    gap: 22px;
    max-width: 1120px;
    margin: 0 auto;
    align-items: start;
  }
  .home-feed-layout > .feed-content {
    max-width: 100%;
    width: 100%;
    margin: 0;
  }
  .feed-right-sidebar {
    display: flex;
    flex-direction: column;
    gap: 14px;
    position: sticky;
    top: calc(var(--header-h, 72px) + 16px);
  }
  @media (max-width: 1060px) {
    .home-feed-layout {
      grid-template-columns: 1fr;
      max-width: 720px;
    }
    .feed-right-sidebar {
      position: static;
    }
  }
  .rs-card {
    background: var(--surface);
    border: 1px solid var(--border-light);
    border-radius: var(--r-xl, 16px);
    padding: 15px 16px;
    box-shadow: var(--shadow-xs);
  }
  .rs-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 12px;
  }
  .rs-title {
    margin: 0;
    font-size: 13.5px;
    font-weight: 800;
    color: var(--text-1);
    display: flex;
    align-items: center;
    gap: 7px;
  }
  .rs-link {
    font-size: 11.5px;
    font-weight: 700;
    color: var(--accent);
    text-decoration: none;
    white-space: nowrap;
  }
  .rs-link:hover { text-decoration: underline; }
  .rs-refresh-btn {
    border: 1px solid var(--border);
    background: var(--surface-2);
    color: var(--text-2);
    border-radius: 999px;
    padding: 3px 9px;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    font-family: inherit;
    display: inline-flex;
    align-items: center;
    gap: 4px;
  }
  .rs-refresh-btn:hover { border-color: var(--accent); color: var(--accent); }
  .rs-pulse-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #22c55e;
    display: inline-block;
    box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7);
    animation: rsPulse 1.8s infinite;
  }
  @keyframes rsPulse {
    0%   { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7); }
    70%  { box-shadow: 0 0 0 7px rgba(34, 197, 94, 0); }
    100% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
  }
  .rs-online-strip {
    display: flex;
    align-items: center;
    gap: 7px;
    flex-wrap: wrap;
  }
  .rs-online-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 9px 4px 4px;
    border-radius: 999px;
    background: var(--surface-2);
    border: 1px solid var(--border-light);
    text-decoration: none;
    color: var(--text-1);
    font-size: 12px;
    font-weight: 600;
    transition: border-color var(--t-fast);
  }
  .rs-online-chip:hover { border-color: var(--accent); }
  .rs-mini-av {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--accent), var(--accent-dark));
    color: #fff;
    font-size: 10px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    flex-shrink: 0;
  }
  .rs-mini-av img { width: 100%; height: 100%; object-fit: cover; }

  .rs-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
  }
  .rs-row-link {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 10px;
    border-radius: var(--r-lg);
    background: var(--surface-2);
    border: 1px solid var(--border-light);
    text-decoration: none;
    color: inherit;
    min-width: 0;
    transition: border-color var(--t-fast), transform var(--t-fast);
  }
  .rs-row-link:hover {
    border-color: var(--accent);
    transform: translateY(-1px);
  }
  .top-neighbor-rank {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    font-size: 11px;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    background: var(--surface-3);
    color: var(--text-2);
  }
  .top-neighbor-rank.r1 { background: #f59e0b; color: #fff; }
  .top-neighbor-rank.r2 { background: #94a3b8; color: #fff; }
  .top-neighbor-rank.r3 { background: #c2783a; color: #fff; }
  .top-neighbor-av {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--accent), var(--accent-dark));
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    flex-shrink: 0;
  }
  .top-neighbor-av img { width: 100%; height: 100%; object-fit: cover; }

  .rs-ga-item {
    display: block;
    padding: 10px 12px;
    border-radius: 12px;
    background: linear-gradient(135deg, hsla(140, 56%, 24%, 0.08), hsla(140, 62%, 37%, 0.14));
    border: 1px solid hsla(140, 62%, 39%, 0.28);
    text-decoration: none;
    color: inherit;
    transition: border-color var(--t-fast), transform var(--t-fast);
  }
  .rs-ga-item:hover { border-color: var(--accent); transform: translateY(-1px); }
  .rs-breaking-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 1px 6px;
    border-radius: 999px;
    background: rgba(239, 68, 68, 0.14);
    color: #dc2626;
    font-size: 9.5px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.04em;
  }
  [data-theme="dark"] .rs-breaking-badge { color: #f87171; }
  .rs-date-box {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: var(--accent-light);
    color: var(--accent-dark);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    line-height: 1.05;
  }
  [data-theme="dark"] .rs-date-box { color: #4ade80; }
</style>
<?php $this->endSection(); ?>

<div class="home-feed-layout">
<div class="feed-content">
  <div class="composer">
    <div class="composer-upper">
      <div class="composer-profile">
        <p class="profile-initial"><?= e(strtoupper(substr(auth()->user()->name ?? 'JD', 0, 2))) ?></p>
      </div>
      <div class="composer-link">
        <a href="/posts/create"> What's happening in your community? </a>
      </div>
    </div>
    <div class="composer-lower">
      <button type="button" class="composer-button" onclick="window.location.href='/posts/create'">
        <i class="fa-solid fa-image"></i>
        <span>Image</span>
      </button>
      <button type="button" class="composer-button" onclick="window.location.href='/posts/create'">
        <i class="fa-solid fa-video"></i>
        <span>Video</span>
      </button>
      <button type="button" class="composer-button" onclick="window.location.href='/events/create'">
        <i class="fa-solid fa-calendar-days"></i>
        <span>Event</span>
      </button>
    </div>
  </div>
  <div class="posts" id="mainFeedPosts">
            <?php if (!empty($posts)): ?>
              <?php
                $authUserId = (int) (auth()->id() ?? 0);
                $postBoostCost = \App\Services\PointsService::perkCost('boost_post', 30);
              ?>
              <?php foreach ($posts as $idx => $post): ?>
                <?php
                $pid             = (int) $post->id;
                $isMine          = $authUserId > 0 && (int) $post->user_id === $authUserId;
                $isEdited        = !empty($post->edited_at);
                $isAnon          = ((int) ($post->is_anonymous ?? 0)) === 1;
                $allowComments   = ((int) ($post->allow_comments ?? 1)) === 1;
                $postAuthor      = $post->user();
                $authorName      = $isAnon ? 'Anonymous Neighbor' : ($postAuthor->name ?? 'Community Member');
                $authorHandle    = (!$isAnon && $postAuthor && !empty($postAuthor->handle)) ? '@' . ltrim((string) $postAuthor->handle, '@') : '';
                $authorInitials  = $isAnon ? '?' : strtoupper(substr($authorName, 0, 2));
                $authorCommunity = (!$isAnon && $postAuthor) ? $postAuthor->communityLabel() : '';
                $postTypeKey     = strtolower(trim((string) ($post->post_type ?? 'general')));
                $postTypeLabel   = method_exists($post, 'typeLabel') ? $post->typeLabel() : 'General';
                $meta            = $postMeta[$pid] ?? ['reaction' => null, 'pinned' => false, 'reported' => false, 'saved' => false];
                $userReaction    = $meta['reaction'];
                $isPinned        = (bool) $meta['pinned'];
                $isReported      = (bool) $meta['reported'];
                $isSaved         = (bool) ($meta['saved'] ?? false);
                $isBoosted       = !empty($post->boosted_until) && strtotime((string) $post->boosted_until) > time();
                $authorFlairCls  = (!$isAnon && $postAuthor && !empty($postAuthor->profile_flair))
                    ? ' flair-ring-' . preg_replace('/[^a-z0-9_-]/', '', (string) $postAuthor->profile_flair)
                    : '';
                ?>
                <article class="post<?= $isPinned ? ' is-pinned' : '' ?>"
                  id="post-<?= $pid ?>"
                  data-post-id="<?= $pid ?>"
                  data-pinned="<?= $isPinned ? '1' : '0' ?>"
                  data-reported="<?= $isReported ? '1' : '0' ?>"
                  data-saved="<?= $isSaved ? '1' : '0' ?>"
                  data-allow-comments="<?= $allowComments ? '1' : '0' ?>"
                  data-reaction="<?= e($userReaction ?? '') ?>"
                  data-order="<?= (int) $idx ?>">
                  <div class="post-header">
                    <div class="post-user-info">
                      <div class="post-profile">
                        <p class="profile-initials<?= e($authorFlairCls) ?>"><?= e($authorInitials) ?></p>
                      </div>
                      <div class="post-info">
                        <p class="name">
                          <?= e($authorName) ?>
                          <?php if (!$isAnon && $postAuthor && $postAuthor->isVerified()): ?>
                            <i class="fa-solid fa-circle-check" style="color:#0ea5e9;font-size:12px;" title="Verified Neighbor"></i>
                          <?php endif; ?>
                          <?php if ($authorHandle !== ''): ?>
                            <span class="post-handle-inline"><?= e($authorHandle) ?></span>
                          <?php endif; ?>
                          <?php if ($postTypeKey !== '' && $postTypeKey !== 'general'): ?>
                            <span class="post-type-pill"><?= e($postTypeLabel) ?></span>
                          <?php endif; ?>
                        </p>
                        <p class="post-meta">
                          <?php if ($authorCommunity !== '' && $authorCommunity !== 'No community set'): ?>
                            <?= e($authorCommunity) ?> &bull;
                          <?php endif; ?>
                          <?= date('M j, Y', strtotime($post->created_at)) ?>
                          <span class="post-edited-tag"<?= $isEdited ? '' : ' hidden' ?>>&bull; edited</span>
                        </p>
                      </div>
                    </div>
                    <div class="post-header-right">
                      <?php if ($isBoosted): ?>
                        <span class="post-boosted-badge">
                          <i class="fa-solid fa-bolt"></i> Boosted
                        </span>
                      <?php endif; ?>
                      <span class="post-pinned-badge" <?= $isPinned ? '' : ' hidden' ?>>
                        <i class="fa-solid fa-thumbtack"></i> Pinned
                      </span>
                      <div class="post-menu">
                        <button type="button"
                          class="post-menu-btn"
                          aria-label="Post options"
                          aria-haspopup="menu"
                          aria-expanded="false">
                          <i class="fa-solid fa-ellipsis"></i>
                        </button>
                        <div class="post-menu-dropdown" role="menu">
                          <?php if ($isMine): ?>
                            <button type="button" role="menuitem" class="post-menu-item js-edit-post-btn">
                              <i class="fa-solid fa-pen"></i>
                              <span>Edit post</span>
                            </button>
                            <button type="button" role="menuitem" class="post-menu-item js-boost-post-btn" data-boosted="<?= $isBoosted ? '1' : '0' ?>" data-cost="<?= $postBoostCost ?>"<?= $isBoosted ? ' disabled style="opacity:0.65;"' : '' ?>>
                              <i class="fa-solid fa-bolt" style="color:#f59e0b;"></i>
                              <span><?= $isBoosted ? 'Boosted (24h active)' : "Boost post ({$postBoostCost} pts)" ?></span>
                            </button>
                            <button type="button" role="menuitem" class="post-menu-item danger js-delete-post-btn">
                              <i class="fa-solid fa-trash"></i>
                              <span>Delete post</span>
                            </button>
                          <?php endif; ?>
                          <button type="button" role="menuitem" class="post-menu-item js-pin-btn">
                            <i class="fa-solid fa-thumbtack"></i>
                            <span><?= $isPinned ? 'Unpin post' : 'Pin post' ?></span>
                          </button>
                          <button type="button" role="menuitem" class="post-menu-item danger js-report-btn">
                            <i class="fa-solid fa-flag"></i>
                            <span><?= $isReported ? 'Reported' : 'Report' ?></span>
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="post-content">
                    <h3 class="post-card-title"<?= !empty($post->title) ? '' : ' hidden' ?>><?= e($post->title ?? '') ?></h3>
                    <p class="post-text"><?= nl2br(e($post->content)) ?></p>
                    <?php if (!empty($post->media_url)): ?>
                      <div class="post-image">
                        <img src="<?= e($post->media_url) ?>" alt="Post image" />
                      </div>
                    <?php endif; ?>
                    <?php if (!empty($post->video_url)): ?>
                      <div class="post-video">
                        <video src="<?= e($post->video_url) ?>" controls preload="metadata" playsinline></video>
                      </div>
                    <?php endif; ?>
                    <?php if (!empty($post->document_url)): ?>
                      <a class="post-doc-link" href="<?= e($post->document_url) ?>" target="_blank" rel="noopener noreferrer" download>
                        <div class="post-doc-info">
                          <div class="post-doc-icon"><i class="fa-solid fa-file-lines"></i></div>
                          <div style="min-width:0;">
                            <div class="post-doc-name"><?= e($post->document_name ?: basename((string) $post->document_url)) ?></div>
                            <div class="post-doc-sub">Click to view or download document</div>
                          </div>
                        </div>
                        <i class="fa-solid fa-download" style="color:var(--accent);"></i>
                      </a>
                    <?php endif; ?>
                    <?php $postPoll = ($pollsByPost ?? [])[$pid] ?? null; ?>
                    <?php if ($postPoll): ?>
                      <div class="post-poll-card js-poll-card" data-poll-id="<?= (int) $postPoll['id'] ?>">
                        <p class="post-poll-question">
                          <i class="fa-solid fa-square-poll-vertical" style="color:var(--accent);"></i>
                          <span><?= e($postPoll['question']) ?></span>
                        </p>
                        <div class="js-poll-options">
                          <?php foreach ($postPoll['options'] as $opt): ?>
                            <button type="button"
                                    class="post-poll-opt js-poll-vote-btn<?= !empty($opt['voted']) ? ' is-voted' : '' ?>"
                                    data-poll-id="<?= (int) $postPoll['id'] ?>"
                                    data-option-id="<?= (int) $opt['id'] ?>"
                                    <?= !empty($postPoll['is_expired']) ? 'disabled' : '' ?>>
                              <div class="post-poll-fill" style="width:<?= $postPoll['has_voted'] || $postPoll['is_expired'] ? (int) $opt['percent'] : 0 ?>%;"></div>
                              <span>
                                <?php if (!empty($opt['voted'])): ?>
                                  <i class="fa-solid fa-circle-check" style="color:var(--accent);margin-right:5px;"></i>
                                <?php endif; ?>
                                <?= e($opt['label']) ?>
                              </span>
                              <span style="font-size:12px;color:var(--text-2);font-weight:700;">
                                <?= $postPoll['has_voted'] || $postPoll['is_expired'] ? ((int) $opt['percent'] . '%') : '' ?>
                              </span>
                            </button>
                          <?php endforeach; ?>
                        </div>
                        <div class="post-poll-meta js-poll-meta">
                          <span><?= (int) $postPoll['total_votes'] ?> vote<?= (int) $postPoll['total_votes'] === 1 ? '' : 's' ?><?= !empty($postPoll['allows_multiple']) ? ' &bull; Multiple choice' : '' ?></span>
                          <span><?= e($postPoll['ends_label']) ?></span>
                        </div>
                      </div>
                    <?php endif; ?>
                  </div>
                  <div class="post-actions">
                    <button type="button"
                      class="post-action-btn js-react-btn<?= $userReaction === 'like' ? ' is-active-like' : '' ?>"
                      data-reaction="like"
                      aria-pressed="<?= $userReaction === 'like' ? 'true' : 'false' ?>"
                      aria-label="Like post">
                      <i class="<?= $userReaction === 'like' ? 'fa-solid' : 'fa-regular' ?> fa-thumbs-up"></i>
                      <span class="js-like-count"><?= (int) ($post->likes_count ?? 0) ?></span>
                      <span>Like</span>
                    </button>
                    <button type="button"
                      class="post-action-btn js-react-btn<?= $userReaction === 'dislike' ? ' is-active-dislike' : '' ?>"
                      data-reaction="dislike"
                      aria-pressed="<?= $userReaction === 'dislike' ? 'true' : 'false' ?>"
                      aria-label="Dislike post">
                      <i class="<?= $userReaction === 'dislike' ? 'fa-solid' : 'fa-regular' ?> fa-thumbs-down"></i>
                      <span class="js-dislike-count"><?= (int) ($post->dislikes_count ?? 0) ?></span>
                    </button>
                    <button type="button" class="post-action-btn js-comment-btn<?= $allowComments ? '' : ' post-comments-disabled-pill' ?>" aria-label="<?= $allowComments ? 'View comments' : 'Comments disabled' ?>">
                      <i class="<?= $allowComments ? 'fa-regular fa-comment' : 'fa-solid fa-comment-slash' ?>"></i>
                      <span class="js-comment-label"><?= $allowComments ? ((int) ($post->comments_count ?? 0) . ' Comments') : 'Comments off' ?></span>
                    </button>
                    <button type="button"
                            class="post-action-btn js-external-share"
                            data-share-url="/home?post=<?= $pid ?>"
                            data-share-title="<?= e($post->title ?: mb_substr(strip_tags((string) $post->content), 0, 70)) ?>"
                            data-share-type="post"
                            data-share-id="<?= $pid ?>"
                            aria-label="Share post">
                      <i class="fa-solid fa-share-nodes"></i>
                      <span>Share</span>
                    </button>
                    <button type="button"
                            class="post-action-btn js-bookmark-btn<?= $isSaved ? ' saved is-saved' : '' ?>"
                            data-item-type="post"
                            data-item-id="<?= $pid ?>"
                            aria-pressed="<?= $isSaved ? 'true' : 'false' ?>"
                            aria-label="<?= $isSaved ? 'Remove bookmark' : 'Save post' ?>"
                            title="<?= $isSaved ? 'Saved' : 'Save' ?>">
                      <i class="<?= $isSaved ? 'fa-solid' : 'fa-regular' ?> fa-bookmark"></i>
                      <span class="js-bookmark-label"><?= $isSaved ? 'Saved' : 'Save' ?></span>
                    </button>
                  </div>
                </article>
              <?php endforeach; ?>
            <?php else: ?>
              <?php
              $me = auth()->user();
              $myCommunity = $me ? $me->communityLabel() : 'No community set';
              ?>
              <div style="background:var(--surface);border:1px solid var(--border-light);border-radius:var(--r-xl);padding:3rem 1.5rem;text-align:center;color:var(--text-3);">
                <i class="fa-solid fa-house-chimney-user" style="font-size:2.2rem;color:var(--accent);opacity:0.75;margin-bottom:.75rem;display:block;"></i>
                <h3 style="margin:0 0 .4rem;color:var(--text-1);font-size:1.1rem;">No posts in your community yet</h3>
                <p style="margin:0 auto 1.25rem;max-width:400px;font-size:.92rem;color:var(--text-2);line-height:1.5;">
                  <?php if ($myCommunity === 'No community set'): ?>
                    You haven't set a community yet. Update your community in Settings or share the first post!
                  <?php else: ?>
                    Be the first neighbor in <strong><?= e($myCommunity) ?></strong> to share an update!
                  <?php endif; ?>
                </p>
                <a href="/posts/create" class="btn-create-group" style="display:inline-flex;align-items:center;gap:.5rem;padding:.65rem 1.35rem;background:var(--accent);color:#fff;border-radius:var(--r-md);text-decoration:none;font-weight:600;font-size:.9rem;">
                  <i class="fa-solid fa-pen"></i> Create Post
                </a>
              </div>
            <?php endif; ?>
          </div>
</div>

<!-- ── Lively Right Sidebar (Leaderboard, Live Activity, Giveaways, News, Events, Businesses) ── -->
<div class="feed-right-sidebar" role="complementary" aria-label="Neighborhood Activity Sidebar">
  <!-- 1. Active Neighbors Right Now -->
  <section class="rs-card">
    <div class="rs-head">
      <h2 class="rs-title">
        <span class="rs-pulse-dot" aria-hidden="true"></span>
        Active Now
        <span style="font-size:11.5px;font-weight:700;color:var(--accent);">(<?= (int) ($onlineCount ?? 0) ?>)</span>
      </h2>
      <a href="/people" class="rs-link">Directory</a>
    </div>
    <?php if (!empty($onlineNeighbors)): ?>
      <div class="rs-online-strip">
        <?php foreach ($onlineNeighbors as $on): ?>
          <?php $onFlair = !empty($on['profile_flair']) ? ' flair-ring-' . preg_replace('/[^a-z0-9_-]/', '', (string) $on['profile_flair']) : ''; ?>
          <a href="/people/<?= (int) $on['id'] ?>" class="rs-online-chip" title="View <?= e($on['name']) ?>'s profile">
            <span class="rs-mini-av<?= e($onFlair) ?>">
              <?php if (!empty($on['avatar'])): ?>
                <img src="<?= e($on['avatar']) ?>" alt="<?= e($on['name']) ?>" />
              <?php else: ?>
                <?= e($on['initials']) ?>
              <?php endif; ?>
            </span>
            <span><?= e(explode(' ', $on['name'])[0]) ?></span>
            <?php if (!empty($on['is_verified'])): ?>
              <i class="fa-solid fa-circle-check" style="color:#0ea5e9;font-size:10px;"></i>
            <?php endif; ?>
          </a>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p style="margin:0;font-size:12.5px;color:var(--text-3);">Neighbors active in the last 5 minutes appear here.</p>
    <?php endif; ?>
  </section>

  <!-- 2. Weekly Top Neighbors Leaderboard -->
  <section class="rs-card" aria-label="Top Neighbors This Week">
    <div class="rs-head">
      <h2 class="rs-title">
        <i class="fa-solid fa-trophy" style="color:#f59e0b;"></i>
        Top Neighbors
      </h2>
      <div style="display:flex;align-items:center;gap:6px;">
        <a href="/points" class="rs-link" title="Earn &amp; spend Vicinity Points">Points</a>
        <button type="button" class="rs-refresh-btn" id="refreshLeaderboardBtn" title="Refresh weekly standings">
          <i class="fa-solid fa-rotate"></i> 7d
        </button>
      </div>
    </div>
    <div class="rs-list" id="homeLeaderboardList">
      <?php if (!empty($topNeighbors)): ?>
        <?php foreach ($topNeighbors as $tn): ?>
          <?php $tnFlair = !empty($tn['profile_flair']) ? ' flair-ring-' . preg_replace('/[^a-z0-9_-]/', '', (string) $tn['profile_flair']) : ''; ?>
          <a href="/people/<?= (int) $tn['id'] ?>" class="rs-row-link" title="<?= e($tn['summary'] ?: $tn['community_label']) ?>">
            <span class="top-neighbor-rank r<?= (int) $tn['rank'] ?>"><?= (int) $tn['rank'] ?></span>
            <span class="top-neighbor-av<?= e($tnFlair) ?>">
              <?php if (!empty($tn['avatar'])): ?>
                <img src="<?= e($tn['avatar']) ?>" alt="<?= e($tn['name']) ?>" />
              <?php else: ?>
                <?= e($tn['initials']) ?>
              <?php endif; ?>
            </span>
            <div style="min-width:0;flex:1;">
              <div style="font-size:12.5px;font-weight:700;color:var(--text-1);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;display:flex;align-items:center;gap:4px;">
                <span><?= e($tn['name']) ?></span>
                <?php if (!empty($tn['is_verified'])): ?>
                  <i class="fa-solid fa-circle-check" style="color:#0ea5e9;font-size:10px;"></i>
                <?php endif; ?>
              </div>
              <div style="font-size:11px;color:var(--text-3);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                <strong style="color:var(--accent);"><?= (int) $tn['score'] ?> pts</strong><?= !empty($tn['summary']) ? ' · ' . e($tn['summary']) : '' ?>
              </div>
            </div>
          </a>
        <?php endforeach; ?>
      <?php else: ?>
        <p style="margin:0;font-size:12.5px;color:var(--text-3);">Post, review, host giveaways or events to climb this week's board!</p>
      <?php endif; ?>
    </div>
  </section>

  <!-- 3. Live Giveaways -->
  <?php if (!empty($liveGiveaways)): ?>
  <section class="rs-card">
    <div class="rs-head">
      <h2 class="rs-title">
        <i class="fa-solid fa-gift" style="color:var(--accent);"></i>
        Live Giveaways
      </h2>
      <a href="/store?tab=giveaways" class="rs-link">See all</a>
    </div>
    <div class="rs-list">
      <?php foreach ($liveGiveaways as $ga): ?>
        <a href="/store?tab=giveaways&amp;ga=<?= (int) $ga['id'] ?>" class="rs-ga-item">
          <div style="display:flex;align-items:center;justify-content:space-between;gap:6px;margin-bottom:4px;">
            <span style="font-size:11px;font-weight:800;color:var(--accent);text-transform:uppercase;display:inline-flex;align-items:center;gap:5px;">
              <span class="rs-pulse-dot" style="width:6px;height:6px;"></span> Live
            </span>
            <span style="font-size:11px;font-weight:700;color:var(--text-2);">
              <i class="fa-solid fa-users"></i> <?= (int) $ga['entries_count'] ?> joined
            </span>
          </div>
          <div style="font-size:13px;font-weight:800;color:var(--text-1);margin-bottom:2px;"><?= e($ga['prize_name']) ?></div>
          <div style="font-size:11.5px;color:var(--text-3);display:flex;align-items:center;justify-content:space-between;gap:6px;">
            <span style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">By <?= e($ga['host_name']) ?></span>
            <?php if (!empty($ga['ends_at_ms'])): ?>
              <span class="js-rs-countdown" data-ends-ms="<?= (int) $ga['ends_at_ms'] ?>" style="font-weight:700;color:var(--accent);white-space:nowrap;"></span>
            <?php endif; ?>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <!-- 4. Local News & Headlines -->
  <?php if (!empty($latestNews)): ?>
  <section class="rs-card">
    <div class="rs-head">
      <h2 class="rs-title">
        <i class="fa-solid fa-newspaper" style="color:var(--accent);"></i>
        Local News
      </h2>
      <a href="/news" class="rs-link">Read all</a>
    </div>
    <div class="rs-list">
      <?php foreach ($latestNews as $nw): ?>
        <a href="/news" class="rs-row-link" style="align-items:flex-start;">
          <div style="min-width:0;flex:1;">
            <div style="display:flex;align-items:center;gap:6px;margin-bottom:3px;flex-wrap:wrap;">
              <?php if (!empty($nw['is_breaking'])): ?>
                <span class="rs-breaking-badge"><i class="fa-solid fa-bolt"></i> Breaking</span>
              <?php endif; ?>
              <span style="font-size:11px;color:var(--text-3);font-weight:600;"><?= e($nw['time_ago']) ?></span>
            </div>
            <div style="font-size:12.5px;font-weight:700;color:var(--text-1);line-height:1.35;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
              <?= e($nw['headline']) ?>
            </div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <!-- 5. Upcoming Events -->
  <?php if (!empty($events)): ?>
  <section class="rs-card">
    <div class="rs-head">
      <h2 class="rs-title">
        <i class="fa-solid fa-calendar-days" style="color:var(--accent);"></i>
        Upcoming Events
      </h2>
      <a href="/events" class="rs-link">Calendar</a>
    </div>
    <div class="rs-list">
      <?php foreach ($events as $ev): ?>
        <?php $evTs = !empty($ev->event_date) ? strtotime((string) $ev->event_date) : time(); ?>
        <a href="/events?event=<?= (int) $ev->id ?>" class="rs-row-link">
          <div class="rs-date-box">
            <span style="font-size:13px;font-weight:800;"><?= date('d', $evTs) ?></span>
            <span style="font-size:9.5px;font-weight:700;text-transform:uppercase;"><?= date('M', $evTs) ?></span>
          </div>
          <div style="min-width:0;flex:1;">
            <div style="font-size:12.5px;font-weight:700;color:var(--text-1);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= e($ev->title) ?></div>
            <div style="font-size:11px;color:var(--text-3);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
              <?= e($ev->formattedTime()) ?> &bull; <?= (int) ($ev->attendees_count ?? 0) ?> going
            </div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <!-- 6. Featured Local Businesses -->
  <?php if (!empty($businesses)): ?>
  <section class="rs-card">
    <div class="rs-head">
      <h2 class="rs-title">
        <i class="fa-solid fa-store" style="color:var(--accent);"></i>
        Local Businesses
      </h2>
      <a href="/businesses" class="rs-link">Directory</a>
    </div>
    <div class="rs-list">
      <?php foreach (array_slice($businesses, 0, 3) as $bz): ?>
        <a href="/businesses/<?= (int) $bz->id ?>" class="rs-row-link">
          <div class="rs-mini-av" style="width:34px;height:34px;border-radius:10px;">
            <?php $bzImg = $bz->logo ?: $bz->cover_image ?: $bz->image; ?>
            <?php if (!empty($bzImg)): ?>
              <img src="<?= e($bzImg) ?>" alt="<?= e($bz->name) ?>" />
            <?php else: ?>
              <i class="fa-solid fa-shop" style="font-size:13px;"></i>
            <?php endif; ?>
          </div>
          <div style="min-width:0;flex:1;">
            <div style="font-size:12.5px;font-weight:700;color:var(--text-1);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;display:flex;align-items:center;gap:4px;">
              <span><?= e($bz->name) ?></span>
              <?php if (method_exists($bz, 'isVerified') && $bz->isVerified()): ?>
                <i class="fa-solid fa-circle-check" style="color:#0ea5e9;font-size:10px;"></i>
              <?php endif; ?>
            </div>
            <div style="font-size:11px;color:var(--text-3);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
              <i class="fa-solid fa-star" style="color:#f59e0b;"></i> <?= number_format((float) ($bz->rating ?? 5.0), 1) ?> &bull; <?= e($bz->category) ?>
            </div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>
</div>
</div>
<!-- Responsive Comments Drawer / Mobile Sheet -->
<div class="comments-overlay" id="commentsDrawerOverlay" role="dialog" aria-modal="true" aria-labelledby="commentsDrawerTitle" hidden>
  <aside class="comments-drawer" id="commentsDrawer">
    <div class="comments-drawer-header">
      <h2 id="commentsDrawerTitle">Comments</h2>
      <button type="button" class="comments-close-btn" id="closeCommentsDrawerBtn" aria-label="Close comments">
        <i class="fa-solid fa-xmark"></i> Close
      </button>
    </div>
    <div class="comments-drawer-scroll" id="commentsDrawerScroll">
      <div class="drawer-post-preview" id="drawerPostPreview"></div>
      <p class="comments-list-heading" id="commentsHeading">Comments</p>
      <div class="comments-list" id="commentsList"></div>
    </div>
    <form class="comments-composer" id="commentComposerForm">
      <div class="replying-banner" id="replyingBanner" hidden>
        <span id="replyingText">Replying...</span>
        <button type="button" id="cancelReplyBtn" style="border:none;background:transparent;color:inherit;cursor:pointer;font-weight:700;"><i class="fa-solid fa-xmark"></i></button>
      </div>
      <div class="comments-composer-row">
        <textarea id="commentInput" placeholder="Write a comment..." maxlength="1000" aria-label="Write a comment" required></textarea>
        <button type="submit" class="comments-submit-btn" id="commentSubmitBtn">
          <i class="fa-solid fa-paper-plane"></i> Post
        </button>
      </div>
      <p class="comments-error-text" id="commentErrorText" hidden></p>
    </form>
  </aside>
</div>

<!-- Share Post Overlay -->
<div class="feed-modal-backdrop" id="shareModalOverlay" role="dialog" aria-modal="true" aria-labelledby="shareModalTitle" hidden>
  <div class="feed-modal">
    <div class="feed-modal-header">
      <h3 id="shareModalTitle">Share Post</h3>
      <button type="button" class="comments-close-btn" id="closeShareModalBtn" aria-label="Close share dialog">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>
    <div class="feed-modal-body">
      <p style="margin:0;font-size:13.5px;color:var(--text-2);">Copy the direct link to this post:</p>
      <div class="share-link-row">
        <input type="text" class="share-link-input" id="shareUrlInput" readonly aria-label="Shareable post link" />
        <button type="button" class="share-copy-btn" id="copyShareUrlBtn">
          <i class="fa-regular fa-copy"></i> <span>Copy</span>
        </button>
      </div>
      <p class="share-feedback" id="shareFeedback" role="status" aria-live="polite"></p>
    </div>
  </div>
</div>

<!-- Report Post Overlay -->
<div class="feed-modal-backdrop" id="reportModalOverlay" role="dialog" aria-modal="true" aria-labelledby="reportModalTitle" hidden>
  <div class="feed-modal">
    <div class="feed-modal-header">
      <h3 id="reportModalTitle">Report Post</h3>
      <button type="button" class="comments-close-btn" id="closeReportModalBtn" aria-label="Close report dialog">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>
    <form class="feed-modal-body" id="reportPostForm">
      <p style="margin:0;font-size:13.5px;color:var(--text-2);">Why are you reporting this post?</p>
      <div class="report-reasons">
        <label class="report-reason-opt">
          <input type="radio" name="reason" value="spam" checked />
          <span>Spam or misleading promotion</span>
        </label>
        <label class="report-reason-opt">
          <input type="radio" name="reason" value="harassment" />
          <span>Harassment or abusive behavior</span>
        </label>
        <label class="report-reason-opt">
          <input type="radio" name="reason" value="misinformation" />
          <span>False or misleading local information</span>
        </label>
        <label class="report-reason-opt">
          <input type="radio" name="reason" value="inappropriate" />
          <span>Inappropriate content</span>
        </label>
        <label class="report-reason-opt">
          <input type="radio" name="reason" value="other" />
          <span>Other</span>
        </label>
      </div>
      <textarea class="report-details-input" id="reportDetailsInput" maxlength="500" placeholder="Additional context (optional)..."></textarea>
      <div class="report-actions">
        <button type="button" class="comments-close-btn" id="cancelReportBtn">Cancel</button>
        <button type="submit" class="comments-submit-btn" id="submitReportBtn" style="background:var(--danger);">
          <i class="fa-solid fa-flag"></i> Submit Report
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Edit Post Modal -->
<div class="feed-modal-backdrop" id="editPostModalOverlay" role="dialog" aria-modal="true" aria-labelledby="editPostModalTitle" hidden>
  <div class="feed-modal">
    <div class="feed-modal-header">
      <h3 id="editPostModalTitle">Edit Post</h3>
      <button type="button" class="comments-close-btn" id="closeEditPostModalBtn" aria-label="Close edit dialog">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>
    <form class="feed-modal-body" id="editPostForm" style="display:flex;flex-direction:column;gap:10px;">
      <div>
        <label for="editPostTitleInput" style="display:block;font-size:12px;font-weight:700;color:var(--text-2);margin-bottom:4px;">Title (optional)</label>
        <input type="text" id="editPostTitleInput" class="share-link-input" style="width:100%;" maxlength="160" placeholder="Optional headline..." />
      </div>
      <div>
        <label for="editPostContentInput" style="display:block;font-size:12px;font-weight:700;color:var(--text-2);margin-bottom:4px;">Content *</label>
        <textarea id="editPostContentInput" class="report-details-input" style="min-height:110px;" maxlength="5000" required></textarea>
      </div>
      <div class="report-actions">
        <button type="button" class="comments-close-btn" id="cancelEditPostBtn">Cancel</button>
        <button type="submit" class="comments-submit-btn" id="saveEditPostBtn">
          <i class="fa-solid fa-check"></i> Save Changes
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Toast Feedback Container -->
<div class="feed-toast-container" id="feedToastContainer" aria-live="polite"></div>

<?php $this->section('scripts'); ?>
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const feedEl = document.getElementById("mainFeedPosts");
    const csrfToken = "<?= csrf_token() ?>";
    const toastContainer = document.getElementById("feedToastContainer");

    // Comments drawer refs
    const commentsOverlay = document.getElementById("commentsDrawerOverlay");
    const closeCommentsBtn = document.getElementById("closeCommentsDrawerBtn");
    const drawerPostPrev = document.getElementById("drawerPostPreview");
    const commentsList = document.getElementById("commentsList");
    const commentsHeading = document.getElementById("commentsHeading");
    const commentForm = document.getElementById("commentComposerForm");
    const commentInput = document.getElementById("commentInput");
    const commentSubmit = document.getElementById("commentSubmitBtn");
    const commentError = document.getElementById("commentErrorText");

    // Share modal refs
    const shareOverlay = document.getElementById("shareModalOverlay");
    const closeShareBtn = document.getElementById("closeShareModalBtn");
    const shareUrlInput = document.getElementById("shareUrlInput");
    const copyShareBtn = document.getElementById("copyShareUrlBtn");
    const shareFeedback = document.getElementById("shareFeedback");

    // Report modal refs
    const reportOverlay = document.getElementById("reportModalOverlay");
    const closeReportBtn = document.getElementById("closeReportModalBtn");
    const cancelReportBtn = document.getElementById("cancelReportBtn");
    const reportForm = document.getElementById("reportPostForm");
    const reportDetails = document.getElementById("reportDetailsInput");
    const submitReportBtn = document.getElementById("submitReportBtn");

    // Edit post modal refs
    const editPostOverlay = document.getElementById("editPostModalOverlay");
    const closeEditPostBtn = document.getElementById("closeEditPostModalBtn");
    const cancelEditPostBtn = document.getElementById("cancelEditPostBtn");
    const editPostForm = document.getElementById("editPostForm");
    const editPostTitleInp = document.getElementById("editPostTitleInput");
    const editPostContentInp = document.getElementById("editPostContentInput");
    const saveEditPostBtn = document.getElementById("saveEditPostBtn");

    let activeCommentsPostId = null;
    let activeReplyParentId = null;
    let currentCommentsData = [];
    let activeReportPostId = null;
    let activeEditPostId = null;
    let lastFocusedTrigger = null;
    const reactInFlight = new Set();

    const replyingBanner = document.getElementById("replyingBanner");
    const replyingText = document.getElementById("replyingText");
    const cancelReplyBtn = document.getElementById("cancelReplyBtn");

    function clearReplyTarget() {
      activeReplyParentId = null;
      if (replyingBanner) replyingBanner.hidden = true;
      if (commentInput) commentInput.placeholder = "Write a comment...";
    }
    cancelReplyBtn?.addEventListener("click", clearReplyTarget);

    function esc(s) {
      return String(s).replace(/[&<>"']/g, c =>
        ({
          "&": "&amp;",
          "<": "&lt;",
          ">": "&gt;",
          "\"": "&quot;",
          "'": "&#39;"
        } [c])
      );
    }

    function showToast(msg, type = "success") {
      if (!toastContainer || !msg) return;
      const el = document.createElement("div");
      el.className = `feed-toast ${type}`;
      el.innerHTML = `<i class="fa-solid ${type === "success" ? "fa-circle-check" : "fa-triangle-exclamation"}"></i><span>${esc(msg)}</span>`;
      toastContainer.appendChild(el);
      setTimeout(() => {
        el.style.opacity = "0";
        el.style.transition = "opacity .25s ease";
        setTimeout(() => el.remove(), 260);
      }, 3600);
    }

    function closeAllPostMenus(exceptMenu = null) {
      document.querySelectorAll(".post-menu.open").forEach(menu => {
        if (menu !== exceptMenu) {
          menu.classList.remove("open");
          const btn = menu.querySelector(".post-menu-btn");
          if (btn) btn.setAttribute("aria-expanded", "false");
        }
      });
    }

    function getPostCard(postId) {
      return feedEl ? feedEl.querySelector(`article.post[data-post-id="${postId}"]`) : null;
    }

    // ── Reaction UI Sync (single reaction: 'like' | 'dislike' | null) ──
    function applyReactionToContainer(container, reaction, likes, dislikes) {
      if (!container) return;
      const likeBtn = container.querySelector('.js-react-btn[data-reaction="like"]');
      const dislikeBtn = container.querySelector('.js-react-btn[data-reaction="dislike"]');

      if (likeBtn) {
        const active = reaction === "like";
        likeBtn.classList.toggle("is-active-like", active);
        likeBtn.setAttribute("aria-pressed", active ? "true" : "false");
        const icon = likeBtn.querySelector("i");
        if (icon) {
          icon.classList.toggle("fa-solid", active);
          icon.classList.toggle("fa-regular", !active);
        }
        const cnt = likeBtn.querySelector(".js-like-count");
        if (cnt) cnt.textContent = String(Math.max(0, likes));
      }

      if (dislikeBtn) {
        const active = reaction === "dislike";
        dislikeBtn.classList.toggle("is-active-dislike", active);
        dislikeBtn.setAttribute("aria-pressed", active ? "true" : "false");
        const icon = dislikeBtn.querySelector("i");
        if (icon) {
          icon.classList.toggle("fa-solid", active);
          icon.classList.toggle("fa-regular", !active);
        }
        const cnt = dislikeBtn.querySelector(".js-dislike-count");
        if (cnt) cnt.textContent = String(Math.max(0, dislikes));
      }
    }

    function computeNextReactionState(prevReaction, clicked, likes, dislikes) {
      let nextReaction = clicked;
      let nextLikes = likes;
      let nextDislikes = dislikes;

      if (prevReaction === clicked) {
        nextReaction = null;
        if (clicked === "like") nextLikes = Math.max(0, nextLikes - 1);
        else nextDislikes = Math.max(0, nextDislikes - 1);
      } else if (prevReaction === "like" && clicked === "dislike") {
        nextLikes = Math.max(0, nextLikes - 1);
        nextDislikes += 1;
      } else if (prevReaction === "dislike" && clicked === "like") {
        nextDislikes = Math.max(0, nextDislikes - 1);
        nextLikes += 1;
      } else {
        if (clicked === "like") nextLikes += 1;
        else nextDislikes += 1;
      }

      return {
        nextReaction,
        nextLikes,
        nextDislikes
      };
    }

    async function handleReaction(postId, clickedReaction) {
      const pid = String(postId);
      if (reactInFlight.has(pid)) return;

      const card = getPostCard(pid);
      if (!card) return;

      const prevReaction = card.dataset.reaction || null;
      const prevLikes = parseInt(card.querySelector(".js-like-count")?.textContent || "0", 10) || 0;
      const prevDislikes = parseInt(card.querySelector(".js-dislike-count")?.textContent || "0", 10) || 0;

      const {
        nextReaction,
        nextLikes,
        nextDislikes
      } = computeNextReactionState(
        prevReaction || null, clickedReaction, prevLikes, prevDislikes
      );

      // Immediate optimistic UI update
      card.dataset.reaction = nextReaction || "";
      applyReactionToContainer(card, nextReaction, nextLikes, nextDislikes);
      if (activeCommentsPostId == pid) {
        applyReactionToContainer(drawerPostPrev, nextReaction, nextLikes, nextDislikes);
      }

      reactInFlight.add(pid);
      try {
        const res = await fetch(`/api/posts/${pid}/react`, {
          method: "POST",
          credentials: "same-origin",
          headers: {
            "Content-Type": "application/x-www-form-urlencoded",
            "X-CSRF-TOKEN": csrfToken,
          },
          body: `reaction=${encodeURIComponent(clickedReaction)}&_csrf_token=${encodeURIComponent(csrfToken)}`,
        });
        const data = await res.json();
        if (!res.ok || !data.ok) {
          throw new Error(data.error || "Reaction failed");
        }

        card.dataset.reaction = data.user_reaction || "";
        applyReactionToContainer(card, data.user_reaction, data.likes_count, data.dislikes_count);
        if (activeCommentsPostId == pid) {
          applyReactionToContainer(drawerPostPrev, data.user_reaction, data.likes_count, data.dislikes_count);
        }
      } catch (err) {
        // Roll back on failure
        card.dataset.reaction = prevReaction || "";
        applyReactionToContainer(card, prevReaction, prevLikes, prevDislikes);
        if (activeCommentsPostId == pid) {
          applyReactionToContainer(drawerPostPrev, prevReaction, prevLikes, prevDislikes);
        }
        showToast(err.message || "Could not save reaction. Please try again.", "error");
      } finally {
        reactInFlight.delete(pid);
      }
    }

    // ── Pin Ordering & State ────────────────────────────────────────────
    function sortFeedCards() {
      if (!feedEl) return;
      const cards = Array.from(feedEl.querySelectorAll("article.post"));
      cards.sort((a, b) => {
        const pinA = a.dataset.pinned === "1" ? 1 : 0;
        const pinB = b.dataset.pinned === "1" ? 1 : 0;
        if (pinA !== pinB) return pinB - pinA;
        return (parseInt(a.dataset.order || "0", 10)) - (parseInt(b.dataset.order || "0", 10));
      });
      cards.forEach(c => feedEl.appendChild(c));
    }

    function applyPinState(card, pinned) {
      if (!card) return;
      card.dataset.pinned = pinned ? "1" : "0";
      card.classList.toggle("is-pinned", pinned);
      const badge = card.querySelector(".post-pinned-badge");
      if (badge) badge.hidden = !pinned;
      const pinBtnSpan = card.querySelector(".js-pin-btn span");
      if (pinBtnSpan) pinBtnSpan.textContent = pinned ? "Unpin post" : "Pin post";
      sortFeedCards();
    }

    async function handlePinToggle(postId) {
      const card = getPostCard(postId);
      if (!card) return;

      const prevPinned = card.dataset.pinned === "1";
      applyPinState(card, !prevPinned);

      try {
        const res = await fetch(`/api/posts/${postId}/pin`, {
          method: "POST",
          credentials: "same-origin",
          headers: {
            "Content-Type": "application/x-www-form-urlencoded",
            "X-CSRF-TOKEN": csrfToken,
          },
          body: `_csrf_token=${encodeURIComponent(csrfToken)}`,
        });
        const data = await res.json();
        if (!res.ok || !data.ok) {
          throw new Error(data.error || "Could not update pin state.");
        }
        applyPinState(card, Boolean(data.pinned));
        showToast(data.pinned ? "Post pinned to top of feed." : "Post unpinned.", "success");
      } catch (err) {
        applyPinState(card, prevPinned);
        showToast(err.message || "Could not update pin state.", "error");
      }
    }

    // ── Comments Drawer ─────────────────────────────────────────────────
    function updateCommentCountUI(postId, count) {
      const card = getPostCard(postId);
      if (card) {
        const lbl = card.querySelector(".js-comment-label");
        if (lbl) lbl.textContent = `${count} Comment${count === 1 ? "" : "s"}`;
      }
      if (activeCommentsPostId == postId) {
        const stat = drawerPostPrev.querySelector(".js-drawer-comment-stat");
        if (stat) stat.textContent = `${count} Comment${count === 1 ? "" : "s"}`;
        if (commentsHeading) commentsHeading.textContent = `Comments (${count})`;
      }
    }

    function renderSingleCommentHtml(c, isReply = false) {
      const verifiedIcon = c.author_verified ? ' <i class="fa-solid fa-circle-check" style="color:#0ea5e9;font-size:11px;" title="Verified Neighbor"></i>' : '';
      return `
        <div class="comment-item" data-comment-id="${c.id}">
          <div class="comment-avatar" style="${isReply ? 'width:28px;height:28px;font-size:10.5px;' : ''}">${esc(c.initials || "U")}</div>
          <div class="comment-bubble" style="flex:1;min-width:0;">
            <div class="comment-meta-row">
              <span class="comment-author">${esc(c.author_name || "Community Member")}${verifiedIcon}</span>
              <span class="comment-time">${esc(c.time_ago || "")}${c.is_edited ? ' &bull; edited' : ''}</span>
            </div>
            <p class="comment-body" id="comment-body-${c.id}">${esc(c.content || "").replace(/\r?\n/g, "<br>")}</p>
            <div class="comment-actions-bar">
              <button type="button" class="comment-act-btn js-comment-like-btn${c.is_liked ? ' is-liked' : ''}" data-comment-id="${c.id}">
                <i class="${c.is_liked ? 'fa-solid' : 'fa-regular'} fa-heart"></i>
                <span>${Number(c.likes_count || 0)}</span>
              </button>
              ${!isReply ? `<button type="button" class="comment-act-btn js-comment-reply-btn" data-comment-id="${c.id}" data-author="${esc(c.author_name || 'Neighbor')}">
                <i class="fa-solid fa-reply"></i> Reply
              </button>` : ''}
              ${c.is_mine ? `
                <button type="button" class="comment-act-btn js-comment-edit-btn" data-comment-id="${c.id}">Edit</button>
                <button type="button" class="comment-act-btn danger js-comment-del-btn" data-comment-id="${c.id}">Delete</button>
              ` : ''}
            </div>
          </div>
        </div>
      `;
    }

    function renderCommentsList(comments) {
      if (!commentsList) return;
      currentCommentsData = Array.isArray(comments) ? comments : [];
      if (currentCommentsData.length === 0) {
        commentsList.innerHTML = '<p class="comments-state">No comments yet. Be the first to share your thoughts!</p>';
        return;
      }
      const roots = [];
      const repliesByParent = {};
      currentCommentsData.forEach(c => {
        if (c.parent_id) {
          (repliesByParent[c.parent_id] = repliesByParent[c.parent_id] || []).push(c);
        } else {
          roots.push(c);
        }
      });

      commentsList.innerHTML = roots.map(root => {
        const children = repliesByParent[root.id] || [];
        return `<div class="comment-thread-group">` +
          renderSingleCommentHtml(root, false) +
          (children.length > 0 ? `<div class="comment-replies">${children.map(ch => renderSingleCommentHtml(ch, true)).join("")}</div>` : '') +
        `</div>`;
      }).join("");
    }

    async function openCommentsDrawer(postId, triggerEl) {
      if (!commentsOverlay) return;
      lastFocusedTrigger = triggerEl || document.activeElement;
      activeCommentsPostId = String(postId);

      commentsOverlay.hidden = false;
      document.body.style.overflow = "hidden";
      if (commentError) commentError.hidden = true;

      drawerPostPrev.innerHTML = '<div class="comments-state"><i class="fa-solid fa-spinner fa-spin"></i> Loading post…</div>';
      commentsList.innerHTML = '<div class="comments-state"><i class="fa-solid fa-spinner fa-spin"></i> Loading comments…</div>';

      setTimeout(() => closeCommentsBtn?.focus(), 40);

      try {
        const res = await fetch(`/api/posts/${postId}/comments`, {
          credentials: "same-origin"
        });
        const data = await res.json();
        if (!res.ok || !data.post) {
          throw new Error(data.error || "Could not load comments.");
        }

        const p = data.post;
        const cardEl = getPostCard(p.id);
        const isDrawerSaved = Boolean(cardEl && cardEl.querySelector('.js-bookmark-btn.is-saved'));
        const metaParts = [];
        if (p.community_label && p.community_label !== "No community set") metaParts.push(p.community_label);
        if (p.created_label) metaParts.push(p.created_label);

        drawerPostPrev.innerHTML = `
          <div class="post-user-info">
            <div class="post-profile">
              <p class="profile-initials">${esc(p.initials || "U")}</p>
            </div>
            <div class="post-info">
              <p class="name">
                ${esc(p.author_name || "Community Member")}
                ${p.author_handle ? `<span class="post-handle-inline">@${esc(String(p.author_handle).replace(/^@+/, ""))}</span>` : ""}
              </p>
              <p class="post-meta">${esc(metaParts.join(" • "))}</p>
            </div>
          </div>
          ${p.title ? `<h3 class="post-card-title" style="margin-top:10px;">${esc(p.title)}</h3>` : ""}
          <p class="post-text">${esc(p.content || "").replace(/\r?\n/g, "<br>")}</p>
          ${p.media_url ? `<div class="post-image" style="margin:10px 0 0;width:100%;"><img src="${esc(p.media_url)}" alt="Post image" /></div>` : ""}
          ${p.video_url ? `<div class="post-video" style="margin:10px 0 0;width:100%;border-radius:var(--r-md);"><video src="${esc(p.video_url)}" controls preload="metadata" playsinline></video></div>` : ""}
          ${p.document_url ? `<a class="post-doc-link" href="${esc(p.document_url)}" target="_blank" rel="noopener noreferrer" download><div class="post-doc-info"><div class="post-doc-icon"><i class="fa-solid fa-file-lines"></i></div><div style="min-width:0;"><div class="post-doc-name">${esc(p.document_name || "Document")}</div><div class="post-doc-sub">Click to view or download</div></div></div><i class="fa-solid fa-download" style="color:var(--accent);"></i></a>` : ""}
          <div class="drawer-engagement-row">
            <button type="button"
                    class="post-action-btn js-react-btn${p.user_reaction === "like" ? " is-active-like" : ""}"
                    data-reaction="like"
                    aria-pressed="${p.user_reaction === "like" ? "true" : "false"}"
                    aria-label="Like post">
              <i class="${p.user_reaction === "like" ? "fa-solid" : "fa-regular"} fa-thumbs-up"></i>
              <span class="js-like-count">${p.likes_count}</span>
            </button>
            <button type="button"
                    class="post-action-btn js-react-btn${p.user_reaction === "dislike" ? " is-active-dislike" : ""}"
                    data-reaction="dislike"
                    aria-pressed="${p.user_reaction === "dislike" ? "true" : "false"}"
                    aria-label="Dislike post">
              <i class="${p.user_reaction === "dislike" ? "fa-solid" : "fa-regular"} fa-thumbs-down"></i>
              <span class="js-dislike-count">${p.dislikes_count}</span>
            </button>
            <button type="button"
                    class="post-action-btn js-bookmark-btn${isDrawerSaved ? " saved is-saved" : ""}"
                    data-item-type="post"
                    data-item-id="${p.id}"
                    aria-pressed="${isDrawerSaved ? "true" : "false"}"
                    aria-label="${isDrawerSaved ? "Remove bookmark" : "Save post"}">
              <i class="${isDrawerSaved ? "fa-solid" : "fa-regular"} fa-bookmark"></i>
              <span class="js-bookmark-label">${isDrawerSaved ? "Saved" : "Save"}</span>
            </button>
            <span class="drawer-engagement-stat js-drawer-comment-stat">${p.comments_count} Comment${p.comments_count === 1 ? "" : "s"}</span>
          </div>
        `;

        if (commentForm) {
          const allowComm = p.allow_comments !== false;
          commentInput.disabled = !allowComm;
          commentSubmit.disabled = !allowComm;
          commentInput.placeholder = allowComm ? "Write a comment..." : "Comments have been disabled by the author.";
          if (commentError) {
            if (!allowComm) {
              commentError.textContent = "Comments are disabled for this post.";
              commentError.hidden = false;
            } else {
              commentError.hidden = true;
            }
          }
        }

        if (commentsHeading) commentsHeading.textContent = `Comments (${p.comments_count})`;
        renderCommentsList(data.comments || []);
      } catch (err) {
        drawerPostPrev.innerHTML = "";
        commentsList.innerHTML = `<p class="comments-state" style="color:var(--danger);">${esc(err.message || "Failed to load comments.")}</p>`;
      }
    }

    function closeCommentsDrawer() {
      if (!commentsOverlay || commentsOverlay.hidden) return;
      commentsOverlay.hidden = true;
      document.body.style.overflow = "";
      activeCommentsPostId = null;
      if (lastFocusedTrigger && typeof lastFocusedTrigger.focus === "function") {
        lastFocusedTrigger.focus();
      }
    }

    if (drawerPostPrev) {
      drawerPostPrev.addEventListener("click", (e) => {
        const reactBtn = e.target.closest(".js-react-btn");
        if (!reactBtn || !activeCommentsPostId) return;
        handleReaction(activeCommentsPostId, reactBtn.dataset.reaction);
      });
    }

    if (commentForm) {
      commentForm.addEventListener("submit", async (e) => {
        e.preventDefault();
        if (!activeCommentsPostId) return;
        const text = commentInput.value.trim();
        if (!text) {
          if (commentError) {
            commentError.textContent = "Please enter a comment before posting.";
            commentError.hidden = false;
          }
          commentInput.focus();
          return;
        }
        if (commentError) commentError.hidden = true;
        commentSubmit.disabled = true;

        try {
          const bodyStr = `content=${encodeURIComponent(text)}&_csrf_token=${encodeURIComponent(csrfToken)}` +
            (activeReplyParentId ? `&parent_id=${encodeURIComponent(activeReplyParentId)}` : '');

          const res = await fetch(`/api/posts/${activeCommentsPostId}/comments`, {
            method: "POST",
            credentials: "same-origin",
            headers: {
              "Content-Type": "application/x-www-form-urlencoded",
              "X-CSRF-TOKEN": csrfToken,
            },
            body: bodyStr,
          });
          const data = await res.json();
          if (!res.ok || !data.ok || !data.comment) {
            throw new Error(data.error || "Could not post comment.");
          }

          commentInput.value = "";
          clearReplyTarget();
          currentCommentsData.push(data.comment);
          renderCommentsList(currentCommentsData);
          const scrollWrap = document.getElementById("commentsDrawerScroll");
          if (scrollWrap) scrollWrap.scrollTop = scrollWrap.scrollHeight;

          updateCommentCountUI(activeCommentsPostId, data.comments_count);
        } catch (err) {
          if (commentError) {
            commentError.textContent = err.message || "Could not post comment.";
            commentError.hidden = false;
          }
        } finally {
          commentSubmit.disabled = false;
        }
      });
    }

    // ── Threaded Comment Actions (Like, Reply, Edit, Delete) ──────────
    commentsList?.addEventListener("click", async (e) => {
      const likeBtn = e.target.closest(".js-comment-like-btn");
      if (likeBtn) {
        const cid = Number(likeBtn.dataset.commentId);
        const res = await fetch(`/api/comments/${cid}/like`, {
          method: "POST",
          credentials: "same-origin",
          headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrfToken },
          body: JSON.stringify({ _csrf_token: csrfToken })
        });
        const data = await res.json();
        if (res.ok && data.ok) {
          const item = currentCommentsData.find(x => Number(x.id) === cid);
          if (item) { item.is_liked = data.liked; item.likes_count = data.likes_count; }
          renderCommentsList(currentCommentsData);
        }
        return;
      }

      const replyBtn = e.target.closest(".js-comment-reply-btn");
      if (replyBtn) {
        activeReplyParentId = Number(replyBtn.dataset.commentId);
        if (replyingBanner) replyingBanner.hidden = false;
        if (replyingText) replyingText.textContent = `Replying to ${replyBtn.dataset.author || "neighbor"}`;
        if (commentInput) {
          commentInput.placeholder = `Reply to ${replyBtn.dataset.author || "neighbor"}...`;
          commentInput.focus();
        }
        return;
      }

      const editBtn = e.target.closest(".js-comment-edit-btn");
      if (editBtn) {
        const cid = Number(editBtn.dataset.commentId);
        const item = currentCommentsData.find(x => Number(x.id) === cid);
        if (!item) return;
        const nextText = prompt("Edit your comment:", item.content);
        if (nextText === null || !nextText.trim()) return;
        const res = await fetch(`/api/comments/${cid}/edit`, {
          method: "POST",
          credentials: "same-origin",
          headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrfToken },
          body: JSON.stringify({ _csrf_token: csrfToken, content: nextText.trim() })
        });
        const data = await res.json();
        if (res.ok && data.ok) {
          item.content = data.content;
          item.is_edited = true;
          renderCommentsList(currentCommentsData);
          showToast("Comment updated.");
        }
        return;
      }

      const delBtn = e.target.closest(".js-comment-del-btn");
      if (delBtn) {
        const cid = Number(delBtn.dataset.commentId);
        if (!confirm("Delete this comment and its replies?")) return;
        const res = await fetch(`/api/comments/${cid}/delete`, {
          method: "POST",
          credentials: "same-origin",
          headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrfToken },
          body: JSON.stringify({ _csrf_token: csrfToken })
        });
        const data = await res.json();
        if (res.ok && data.ok) {
          currentCommentsData = currentCommentsData.filter(x => Number(x.id) !== cid && Number(x.parent_id) !== cid);
          renderCommentsList(currentCommentsData);
          updateCommentCountUI(data.post_id, data.comments_count);
          showToast("Comment deleted.");
        }
      }
    });

    // ── Real-Time Poll Voting Delegation ──────────────────────────────
    feedEl?.addEventListener("click", async (e) => {
      const voteBtn = e.target.closest(".js-poll-vote-btn");
      if (!voteBtn || voteBtn.disabled) return;
      const pollId = voteBtn.dataset.pollId;
      const optId = voteBtn.dataset.optionId;
      const card = voteBtn.closest(".js-poll-card");
      if (!pollId || !optId || !card) return;

      card.querySelectorAll(".js-poll-vote-btn").forEach(b => b.disabled = true);
      try {
        const res = await fetch(`/api/polls/${pollId}/vote`, {
          method: "POST",
          credentials: "same-origin",
          headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrfToken },
          body: JSON.stringify({ _csrf_token: csrfToken, option_id: Number(optId) })
        });
        const data = await res.json();
        if (!res.ok || !data.ok || !data.poll) {
          showToast(data.error || "Could not record vote.", "error");
          return;
        }
        const p = data.poll;
        const showPct = p.has_voted || p.is_expired;
        const optsWrap = card.querySelector(".js-poll-options");
        if (optsWrap) {
          optsWrap.innerHTML = p.options.map(o => `
            <button type="button" class="post-poll-opt js-poll-vote-btn${o.voted ? ' is-voted' : ''}" data-poll-id="${p.id}" data-option-id="${o.id}" ${p.is_expired ? 'disabled' : ''}>
              <div class="post-poll-fill" style="width:${showPct ? o.percent : 0}%;"></div>
              <span>${o.voted ? '<i class="fa-solid fa-circle-check" style="color:var(--accent);margin-right:5px;"></i>' : ''}${esc(o.label)}</span>
              <span style="font-size:12px;color:var(--text-2);font-weight:700;">${showPct ? (o.percent + '%') : ''}</span>
            </button>
          `).join("");
        }
        const metaEl = card.querySelector(".js-poll-meta");
        if (metaEl) {
          metaEl.innerHTML = `<span>${p.total_votes} vote${p.total_votes === 1 ? '' : 's'}${p.allows_multiple ? ' &bull; Multiple choice' : ''}</span><span>${esc(p.ends_label)}</span>`;
        }
      } finally {
        card.querySelectorAll(".js-poll-vote-btn").forEach(b => b.disabled = false);
      }
    });

    if (closeCommentsBtn) closeCommentsBtn.addEventListener("click", closeCommentsDrawer);
    if (commentsOverlay) {
      commentsOverlay.addEventListener("click", (e) => {
        if (e.target === commentsOverlay) closeCommentsDrawer();
      });
    }

    // ── Share Modal ─────────────────────────────────────────────────────
    function openShareModal(postId, triggerEl) {
      if (!shareOverlay || !shareUrlInput) return;
      lastFocusedTrigger = triggerEl || document.activeElement;
      const postUrl = `${window.location.origin}/home?post=${encodeURIComponent(postId)}`;
      shareUrlInput.value = postUrl;
      if (shareFeedback) {
        shareFeedback.textContent = "";
        shareFeedback.className = "share-feedback";
      }
      if (copyShareBtn) {
        copyShareBtn.innerHTML = '<i class="fa-regular fa-copy"></i> <span>Copy</span>';
      }
      shareOverlay.hidden = false;
      setTimeout(() => {
        shareUrlInput.focus();
        shareUrlInput.select();
      }, 30);
    }

    function closeShareModal() {
      if (!shareOverlay || shareOverlay.hidden) return;
      shareOverlay.hidden = true;
      if (lastFocusedTrigger && typeof lastFocusedTrigger.focus === "function") {
        lastFocusedTrigger.focus();
      }
    }

    if (shareUrlInput) {
      shareUrlInput.addEventListener("click", () => shareUrlInput.select());
    }

    if (copyShareBtn) {
      copyShareBtn.addEventListener("click", async () => {
        const text = shareUrlInput.value;
        let copied = false;

        try {
          if (navigator.clipboard && window.isSecureContext) {
            await navigator.clipboard.writeText(text);
            copied = true;
          }
        } catch (e) {}

        if (!copied) {
          try {
            shareUrlInput.focus();
            shareUrlInput.select();
            copied = document.execCommand("copy");
          } catch (e) {}
        }

        if (copied) {
          copyShareBtn.innerHTML = '<i class="fa-solid fa-check"></i> <span>Copied!</span>';
          if (shareFeedback) {
            shareFeedback.textContent = "Post link copied to clipboard.";
            shareFeedback.className = "share-feedback success";
          }
          setTimeout(() => {
            copyShareBtn.innerHTML = '<i class="fa-regular fa-copy"></i> <span>Copy</span>';
          }, 2200);
        } else {
          shareUrlInput.focus();
          shareUrlInput.select();
          if (shareFeedback) {
            shareFeedback.textContent = "Could not copy automatically. Please press Ctrl+C / Cmd+C to copy.";
            shareFeedback.className = "share-feedback error";
          }
        }
      });
    }

    if (closeShareBtn) closeShareBtn.addEventListener("click", closeShareModal);
    if (shareOverlay) {
      shareOverlay.addEventListener("click", (e) => {
        if (e.target === shareOverlay) closeShareModal();
      });
    }

    // ── Report Modal ────────────────────────────────────────────────────
    function openReportModal(postId, triggerEl) {
      if (!reportOverlay) return;
      lastFocusedTrigger = triggerEl || document.activeElement;
      activeReportPostId = String(postId);
      if (reportDetails) reportDetails.value = "";
      const firstRadio = reportForm?.querySelector('input[name="reason"][value="spam"]');
      if (firstRadio) firstRadio.checked = true;
      reportOverlay.hidden = false;
      setTimeout(() => closeReportBtn?.focus(), 30);
    }

    function closeReportModal() {
      if (!reportOverlay || reportOverlay.hidden) return;
      reportOverlay.hidden = true;
      activeReportPostId = null;
      if (lastFocusedTrigger && typeof lastFocusedTrigger.focus === "function") {
        lastFocusedTrigger.focus();
      }
    }

    if (reportForm) {
      reportForm.addEventListener("submit", async (e) => {
        e.preventDefault();
        if (!activeReportPostId) return;
        const reason = reportForm.querySelector('input[name="reason"]:checked')?.value || "inappropriate";
        const details = reportDetails ? reportDetails.value.trim() : "";

        submitReportBtn.disabled = true;
        try {
          const res = await fetch(`/api/posts/${activeReportPostId}/report`, {
            method: "POST",
            credentials: "same-origin",
            headers: {
              "Content-Type": "application/x-www-form-urlencoded",
              "X-CSRF-TOKEN": csrfToken,
            },
            body: `reason=${encodeURIComponent(reason)}&details=${encodeURIComponent(details)}&_csrf_token=${encodeURIComponent(csrfToken)}`,
          });
          const data = await res.json();
          if (!res.ok || !data.ok) {
            throw new Error(data.error || "Could not submit report.");
          }

          const card = getPostCard(activeReportPostId);
          if (card) {
            card.dataset.reported = "1";
            const repSpan = card.querySelector(".js-report-btn span");
            if (repSpan) repSpan.textContent = "Reported";
          }

          closeReportModal();
          showToast(data.message || "Thank you. Your report has been submitted for review.", "success");
        } catch (err) {
          showToast(err.message || "Could not submit report. Please try again.", "error");
        } finally {
          submitReportBtn.disabled = false;
        }
      });
    }

    if (closeReportBtn) closeReportBtn.addEventListener("click", closeReportModal);
    if (cancelReportBtn) cancelReportBtn.addEventListener("click", closeReportModal);
    if (reportOverlay) {
      reportOverlay.addEventListener("click", (e) => {
        if (e.target === reportOverlay) closeReportModal();
      });
    }

    // ── Edit & Delete Post Handlers ─────────────────────────────────────
    function openEditPostModal(postId, triggerEl) {
      const card = getPostCard(postId);
      if (!card || !editPostOverlay) return;
      lastFocusedTrigger = triggerEl || document.activeElement;
      activeEditPostId = String(postId);
      const titleEl = card.querySelector(".post-card-title");
      const textEl = card.querySelector(".post-text");
      editPostTitleInp.value = titleEl && !titleEl.hidden ? titleEl.textContent.trim() : "";
      editPostContentInp.value = textEl ? textEl.innerText.trim() : "";
      editPostOverlay.hidden = false;
      setTimeout(() => editPostContentInp?.focus(), 30);
    }

    function closeEditPostModal() {
      if (!editPostOverlay || editPostOverlay.hidden) return;
      editPostOverlay.hidden = true;
      activeEditPostId = null;
      if (lastFocusedTrigger && typeof lastFocusedTrigger.focus === "function") {
        lastFocusedTrigger.focus();
      }
    }

    editPostForm?.addEventListener("submit", async (e) => {
      e.preventDefault();
      if (!activeEditPostId) return;
      const titleVal = editPostTitleInp.value.trim();
      const contentVal = editPostContentInp.value.trim();
      if (!contentVal) {
        showToast("Post content cannot be empty.", "error");
        return;
      }
      saveEditPostBtn.disabled = true;
      try {
        const res = await fetch(`/api/posts/${activeEditPostId}/edit`, {
          method: "POST",
          credentials: "same-origin",
          headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrfToken },
          body: JSON.stringify({ _csrf_token: csrfToken, title: titleVal, content: contentVal })
        });
        const data = await res.json();
        if (!res.ok || !data.ok) {
          throw new Error(data.error || "Could not update post.");
        }
        const card = getPostCard(activeEditPostId);
        if (card) {
          const titleEl = card.querySelector(".post-card-title");
          if (titleEl) {
            if (data.title) {
              titleEl.textContent = data.title;
              titleEl.hidden = false;
            } else {
              titleEl.textContent = "";
              titleEl.hidden = true;
            }
          }
          const textEl = card.querySelector(".post-text");
          if (textEl) {
            textEl.innerHTML = esc(data.content).replace(/\r?\n/g, "<br>");
          }
          const editedTag = card.querySelector(".post-edited-tag");
          if (editedTag) editedTag.hidden = false;
        }
        closeEditPostModal();
        showToast("Post updated.", "success");
      } catch (err) {
        showToast(err.message || "Could not update post.", "error");
      } finally {
        saveEditPostBtn.disabled = false;
      }
    });

    closeEditPostBtn?.addEventListener("click", closeEditPostModal);
    cancelEditPostBtn?.addEventListener("click", closeEditPostModal);
    editPostOverlay?.addEventListener("click", (e) => {
      if (e.target === editPostOverlay) closeEditPostModal();
    });

    async function handleDeletePost(postId) {
      if (!confirm("Delete this post? It will be removed from the feed.")) return;
      try {
        const res = await fetch(`/api/posts/${postId}/delete`, {
          method: "POST",
          credentials: "same-origin",
          headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrfToken },
          body: JSON.stringify({ _csrf_token: csrfToken })
        });
        const data = await res.json();
        if (!res.ok || !data.ok) {
          throw new Error(data.error || "Could not delete post.");
        }
        const card = getPostCard(postId);
        if (card) {
          card.style.transition = "opacity .2s ease, transform .2s ease";
          card.style.opacity = "0";
          card.style.transform = "scale(0.98)";
          setTimeout(() => card.remove(), 210);
        }
        showToast("Post deleted.", "success");
      } catch (err) {
        showToast(err.message || "Could not delete post.", "error");
      }
    }

    // ── Feed Event Delegation ───────────────────────────────────────────
    if (feedEl) {
      feedEl.addEventListener("click", (e) => {
        const card = e.target.closest("article.post[data-post-id]");
        if (!card) return;
        const postId = card.dataset.postId;

        // 1. Reaction (Like / Dislike)
        const reactBtn = e.target.closest(".js-react-btn");
        if (reactBtn) {
          handleReaction(postId, reactBtn.dataset.reaction);
          return;
        }

        // 2. Comments drawer
        const commentBtn = e.target.closest(".js-comment-btn");
        if (commentBtn) {
          openCommentsDrawer(postId, commentBtn);
          return;
        }

        // 3. Share overlay
        const shareBtn = e.target.closest(".js-share-btn");
        if (shareBtn) {
          openShareModal(postId, shareBtn);
          return;
        }

        // 4. Three-dot menu toggle
        const menuBtn = e.target.closest(".post-menu-btn");
        if (menuBtn) {
          e.stopPropagation();
          const menu = menuBtn.closest(".post-menu");
          const willOpen = !menu.classList.contains("open");
          closeAllPostMenus(willOpen ? menu : null);
          menu.classList.toggle("open", willOpen);
          menuBtn.setAttribute("aria-expanded", willOpen ? "true" : "false");
          if (willOpen) {
            menu.querySelector('[role="menuitem"]')?.focus();
          }
          return;
        }

        // 5. Edit post (author only)
        const editBtn = e.target.closest(".js-edit-post-btn");
        if (editBtn) {
          closeAllPostMenus();
          openEditPostModal(postId, card.querySelector(".post-menu-btn"));
          return;
        }

        // 6. Delete post (author only)
        const delBtn = e.target.closest(".js-delete-post-btn");
        if (delBtn) {
          closeAllPostMenus();
          handleDeletePost(postId);
          return;
        }

        // 7. Pin / Unpin menu action
        const pinBtn = e.target.closest(".js-pin-btn");
        if (pinBtn) {
          closeAllPostMenus();
          handlePinToggle(postId);
          return;
        }

        // 7b. One-click Boost Post (24h · 30 pts)
        const boostBtn = e.target.closest(".js-boost-post-btn");
        if (boostBtn && !boostBtn.disabled) {
          closeAllPostMenus();
          (async () => {
            const boostCost = Number(boostBtn.dataset.cost || 30);
            if (!confirm(`Spend ${boostCost} Vicinity Points to boost this post?`)) return;
            boostBtn.disabled = true;
            try {
              const res = await fetch("/api/points/redeem", {
                method: "POST",
                credentials: "same-origin",
                headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrfToken },
                body: JSON.stringify({ _csrf_token: csrfToken, perk_key: "boost_post", target_id: Number(postId) })
              });
              const data = await res.json();
              if (!res.ok || !data.ok) {
                throw new Error(data.error || "Could not boost post.");
              }
              const hdrRight = card.querySelector(".post-header-right");
              if (hdrRight && !hdrRight.querySelector(".post-boosted-badge")) {
                const badge = document.createElement("span");
                badge.className = "post-boosted-badge";
                badge.innerHTML = '<i class="fa-solid fa-bolt"></i> Boosted';
                hdrRight.insertBefore(badge, hdrRight.firstChild);
              }
              const sp = boostBtn.querySelector("span");
              if (sp) sp.textContent = "Boosted (24h active)";
              boostBtn.style.opacity = "0.65";
              const hdrPts = document.querySelector(".acc-points-bal");
              if (hdrPts && data.summary && typeof data.summary.balance !== "undefined") {
                hdrPts.innerHTML = `<i class="fa-solid fa-coins" style="color:#f59e0b;"></i> ${Number(data.summary.balance)} pts`;
              }
              showToast(data.message || "Post boosted for 24 hours!", "success");
            } catch (err) {
              boostBtn.disabled = false;
              showToast(err.message || "Could not boost post.", "error");
            }
          })();
          return;
        }

        // 8. Report menu action
        const reportBtn = e.target.closest(".js-report-btn");
        if (reportBtn) {
          closeAllPostMenus();
          openReportModal(postId, card.querySelector(".post-menu-btn"));
        }
      });

      // Keyboard navigation inside post menus
      feedEl.addEventListener("keydown", (e) => {
        const openMenu = e.target.closest(".post-menu.open");
        if (!openMenu) return;
        const items = Array.from(openMenu.querySelectorAll('[role="menuitem"]'));
        if (items.length === 0) return;

        if (e.key === "ArrowDown" || e.key === "ArrowUp") {
          e.preventDefault();
          const idx = items.indexOf(document.activeElement);
          const next = e.key === "ArrowDown" ?
            (idx + 1) % items.length :
            (idx <= 0 ? items.length - 1 : idx - 1);
          items[next].focus();
        }
      });
    }

    // Outside click and Escape dismissal
    document.addEventListener("click", (e) => {
      if (!e.target.closest(".post-menu")) {
        closeAllPostMenus();
      }
    });

    document.addEventListener("keydown", (e) => {
      if (e.key !== "Escape") return;
      if (editPostOverlay && !editPostOverlay.hidden) {
        closeEditPostModal();
        return;
      }
      if (reportOverlay && !reportOverlay.hidden) {
        closeReportModal();
        return;
      }
      if (shareOverlay && !shareOverlay.hidden) {
        closeShareModal();
        return;
      }
      if (commentsOverlay && !commentsOverlay.hidden) {
        closeCommentsDrawer();
        return;
      }
      if (document.querySelector(".post-menu.open")) {
        const activeMenuBtn = document.querySelector(".post-menu.open .post-menu-btn");
        closeAllPostMenus();
        activeMenuBtn?.focus();
      }
    });

    // ── Right Sidebar: Live Giveaway Countdowns & Leaderboard Refresh ──
    function tickSidebarCountdowns() {
      document.querySelectorAll(".js-rs-countdown[data-ends-ms]").forEach((el) => {
        const ms = Number(el.dataset.endsMs || 0);
        if (!ms) return;
        const diff = ms - Date.now();
        if (diff <= 0) {
          el.textContent = "Ending soon";
          return;
        }
        const sec = Math.floor(diff / 1000);
        const d = Math.floor(sec / 86400);
        const h = Math.floor((sec % 86400) / 3600);
        const m = Math.floor((sec % 3600) / 60);
        const s = sec % 60;
        const pad = (n) => String(n).padStart(2, "0");
        el.textContent = d > 0 ? `${d}d ${pad(h)}h left` : `${pad(h)}h ${pad(m)}m ${pad(s)}s`;
      });
    }
    tickSidebarCountdowns();
    setInterval(tickSidebarCountdowns, 1000);

    const refreshLbBtn = document.getElementById("refreshLeaderboardBtn");
    const lbListEl = document.getElementById("homeLeaderboardList");
    refreshLbBtn?.addEventListener("click", async () => {
      if (!lbListEl) return;
      refreshLbBtn.disabled = true;
      try {
        const res = await fetch("/api/leaderboard/weekly?limit=5", { credentials: "same-origin" });
        const data = await res.json();
        if (!res.ok || !data.ok || !Array.isArray(data.neighbors)) return;
        if (data.neighbors.length === 0) {
          lbListEl.innerHTML = `<p style="margin:0;font-size:12.5px;color:var(--text-3);">Post, review, host giveaways or events to climb this week's board!</p>`;
          return;
        }
        lbListEl.innerHTML = data.neighbors.map((tn) => {
          const flairCls = tn.profile_flair ? ` flair-ring-${String(tn.profile_flair).replace(/[^a-z0-9_-]/gi, '')}` : '';
          return `
          <a href="/people/${Number(tn.id)}" class="rs-row-link" title="${esc(tn.summary || tn.community_label || '')}">
            <span class="top-neighbor-rank r${Number(tn.rank)}">${Number(tn.rank)}</span>
            <span class="top-neighbor-av${flairCls}">${tn.avatar ? `<img src="${esc(tn.avatar)}" alt="${esc(tn.name)}" />` : esc(tn.initials || '?')}</span>
            <div style="min-width:0;flex:1;">
              <div style="font-size:12.5px;font-weight:700;color:var(--text-1);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;display:flex;align-items:center;gap:4px;">
                <span>${esc(tn.name)}</span>
                ${tn.is_verified ? '<i class="fa-solid fa-circle-check" style="color:#0ea5e9;font-size:10px;"></i>' : ''}
              </div>
              <div style="font-size:11px;color:var(--text-3);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                <strong style="color:var(--accent);">${Number(tn.score)} pts</strong>${tn.summary ? ' · ' + esc(tn.summary) : ''}
              </div>
            </div>
          </a>`;
        }).join("");
        showToast("Leaderboard refreshed.", "success");
      } catch (err) {
        showToast("Could not refresh leaderboard.", "error");
      } finally {
        refreshLbBtn.disabled = false;
      }
    });
  });
</script>
<?php $this->endSection(); ?>