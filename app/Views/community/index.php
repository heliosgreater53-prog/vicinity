<?php $this->extend('layouts.main'); ?>

<?php $this->section('container_class'); ?>community-container<?php $this->endSection(); ?>

<?php $this->section('styles'); ?>
<style>
/* ── Community Layout Widths ─────────────────────────────────────────── */
.community-content {
  max-width: 1260px;
  margin: 0 auto;
  padding: 24px 20px;
}
#tab-feed {
  max-width: 780px;
  margin: 0 auto;
}
#tab-my-groups,
#tab-invitations {
  max-width: 900px;
  margin: 0 auto;
}

/* ── Discover Header, Search & Filters ───────────────────────────────── */
.discover-top-bar {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 16px;
  flex-wrap: wrap;
  margin-bottom: 16px;
}
.discover-top-bar .pane-header {
  margin-bottom: 0;
}
.discover-toolbar {
  background: var(--surface);
  border: 1px solid var(--border-light);
  border-radius: var(--r-xl);
  padding: 14px 16px;
  margin-bottom: 20px;
  box-shadow: var(--shadow-xs);
  display: flex;
  flex-direction: column;
  gap: 12px;
}
.discover-toolbar-top {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  flex-wrap: wrap;
}
.discover-search-wrap {
  position: relative;
  flex: 1 1 260px;
  max-width: 400px;
}
.discover-search-icon {
  position: absolute;
  left: 14px;
  top: 50%;
  transform: translateY(-50%);
  color: var(--text-muted);
  font-size: 13px;
  pointer-events: none;
}
.discover-search-input {
  width: 100%;
  padding: 9px 36px 9px 38px;
  border: 1.5px solid var(--border);
  border-radius: var(--r-full);
  font-size: 13.5px;
  color: var(--text-1);
  background: var(--surface-2);
  transition: border-color var(--t-fast), box-shadow var(--t-fast), background var(--t-fast);
  font-family: inherit;
}
.discover-search-input:focus {
  outline: none;
  border-color: var(--accent);
  background: var(--surface);
  box-shadow: 0 0 0 3px var(--accent-light);
}
.discover-search-clear {
  position: absolute;
  right: 8px;
  top: 50%;
  transform: translateY(-50%);
  width: 26px;
  height: 26px;
  padding: 0;
  background: transparent;
  border: none;
  color: var(--text-muted);
  cursor: pointer;
  border-radius: var(--r-full);
  display: flex;
  align-items: center;
  justify-content: center;
}
.discover-search-clear:hover {
  background: var(--surface-3);
  color: var(--text-1);
}
.discover-filters {
  display: flex;
  align-items: center;
  gap: 8px;
  flex-wrap: wrap;
  margin: 0;
}
.discover-pill {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 7px 14px;
  border: 1px solid var(--border);
  border-radius: var(--r-full);
  font-size: 12.5px;
  font-weight: 500;
  color: var(--text-2);
  background: var(--surface);
  cursor: pointer;
  transition: all var(--t-fast);
  white-space: nowrap;
}
.discover-pill.active {
  border-color: var(--accent);
  color: var(--accent-dark);
  background: var(--accent-light);
  font-weight: 600;
}
.discover-pill:hover:not(.active) {
  border-color: var(--accent);
  color: var(--accent);
  background: var(--surface-2);
}
.discover-pill:focus-visible {
  outline: 2px solid var(--accent);
  outline-offset: 2px;
}
.discover-results-count {
  color: var(--text-3);
  font-size: 12.5px;
  font-weight: 500;
  margin: 0;
  white-space: nowrap;
}
.discover-empty {
  grid-column: 1 / -1;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  min-height: 32vh;
  padding: 2rem;
  text-align: center;
  color: var(--text-3);
}

.discover-empty i {
  font-size: 2rem;
  color: var(--text-muted);
  margin-bottom: 1rem;
  opacity: 0.5;
}

.discover-empty p {
  margin: 0 0 .5rem;
  color: var(--text-2);
  font-size: 1rem;
  line-height: 1.6;
  max-width: 340px;
}

.discover-empty p:first-of-type {
  font-weight: 600;
  font-size: 1.1rem;
  color: var(--text-1);
  margin-bottom: .5rem;
}

.discover-empty a {
  display: inline-flex;
  align-items: center;
  gap: .5rem;
  color: var(--accent);
  font-weight: 600;
  text-decoration: none;
  padding: .65rem 1.5rem;
  border: 1px solid var(--border);
  border-radius: var(--r-full);
  background: transparent;
  margin-top: .75rem;
  font-size: .9rem;
  transition: all var(--t-fast);
}

.discover-empty a:hover {
  background: var(--surface-2);
  border-color: var(--accent);
}

.discover-empty a:active {
  transform: scale(.97);
}

.discover-empty a i {
  font-size: .8rem;
}

/* ── 5-Column Group Cards Grid ───────────────────────────────────────── */
.group-grid {
  display: grid;
  grid-template-columns: repeat(5, minmax(0, 1fr));
  gap: 14px;
}
@media (max-width: 1150px) {
  .group-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
}
@media (max-width: 820px) {
  .group-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (max-width: 520px) {
  .group-grid { grid-template-columns: 1fr; }
}
.group-grid .group-banner {
  height: 112px;
}
.group-grid .group-category {
  top: 8px;
  left: 8px;
  font-size: 10px;
  padding: 3px 8px;
}
.group-grid .group-card-body {
  padding: 13px 14px 14px;
}
.group-grid .group-title {
  font-size: 14.5px;
  line-height: 1.3;
  margin-bottom: 5px;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
.group-grid .group-meta {
  font-size: 11.5px;
  margin-bottom: 8px;
}
.group-grid .group-desc {
  font-size: 12.5px;
  line-height: 1.45;
  margin-bottom: 12px;
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
.group-grid .btn-join {
  padding: 8px 12px;
  font-size: 12.5px;
}
.btn-join.is-joined {
  background: var(--surface-2);
  border-color: var(--border);
  color: var(--text-2);
}
.btn-join.is-joined:hover {
  background: rgba(239, 68, 68, 0.1);
  border-color: #ef4444;
  color: #dc2626;
}
.btn-join:disabled {
  opacity: .65;
  cursor: wait;
}
.btn-leave-group {
  font-size: .78rem;
  padding: .4rem .75rem;
  border-radius: var(--r-md);
  border: 1px solid var(--border);
  background: var(--surface-2);
  color: var(--text-2);
  font-weight: 600;
  cursor: pointer;
  transition: all .15s;
}
.btn-leave-group:hover {
  background: rgba(239, 68, 68, 0.1);
  border-color: #ef4444;
  color: #dc2626;
}

/* ── Group Moderation, Muted Composer & Invite Overlay ───────────────── */
.group-pane-topbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  margin-bottom: 1.25rem;
  flex-wrap: wrap;
}
.group-pane-topbar .group-pane-close {
  margin-bottom: 0;
}
.btn-invite-open {
  display: inline-flex;
  align-items: center;
  gap: .5rem;
  padding: .55rem 1.05rem;
  border-radius: var(--r-md);
  border: none;
  background: var(--accent);
  color: #fff;
  font-size: .88rem;
  font-weight: 600;
  cursor: pointer;
  transition: background .15s, transform .1s;
}
.btn-invite-open:hover { background: var(--accent-dark); }
.btn-invite-open:active { transform: scale(.97); }

.member-row {
  flex-wrap: wrap;
}
.member-actions {
  display: flex;
  align-items: center;
  gap: .35rem;
  margin-left: auto;
}
.btn-mod {
  border: 1px solid var(--border);
  background: var(--surface-2);
  color: var(--text-2);
  font-size: .7rem;
  font-weight: 600;
  padding: .24rem .52rem;
  border-radius: var(--r-sm);
  cursor: pointer;
  transition: all .15s;
  display: inline-flex;
  align-items: center;
  gap: .25rem;
}
.btn-mod.btn-mute:hover {
  border-color: #f59e0b;
  background: rgba(245, 158, 11, 0.12);
  color: #b45309;
}
.btn-mod.btn-mute.is-muted {
  border-color: #f59e0b;
  background: rgba(245, 158, 11, 0.15);
  color: #b45309;
}
.btn-mod.btn-ban:hover,
.btn-mod.btn-unban:hover {
  border-color: #ef4444;
  background: rgba(239, 68, 68, 0.12);
  color: #dc2626;
}
.btn-mod.btn-unban {
  border-color: var(--accent);
  background: var(--accent-light);
  color: var(--accent-dark);
}
.btn-mod.btn-unban:hover {
  border-color: var(--accent-dark);
  background: var(--accent);
  color: #fff;
}
.muted-badge {
  font-size: .66rem;
  font-weight: 700;
  padding: .12rem .42rem;
  border-radius: var(--r-full);
  background: rgba(245, 158, 11, 0.16);
  color: #b45309;
  text-transform: uppercase;
}
.banned-section {
  border-top: 1px solid var(--border-light);
  padding: .75rem 1rem .9rem;
  background: var(--surface-2);
}
.banned-section-title {
  font-size: .72rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .05em;
  color: var(--text-3);
  margin: 0 0 .5rem;
  display: flex;
  align-items: center;
  gap: .4rem;
}
.chat-muted-banner {
  display: flex;
  align-items: center;
  gap: .5rem;
  padding: .6rem 1rem;
  background: rgba(245, 158, 11, 0.14);
  border-top: 1px solid rgba(245, 158, 11, 0.3);
  color: #b45309;
  font-size: .82rem;
  font-weight: 600;
}
.chat-composer.is-muted {
  background: var(--surface-3);
  opacity: .72;
}
.chat-composer.is-muted .chat-input {
  background: var(--surface-2);
  cursor: not-allowed;
  color: var(--text-3);
}

/* Invite Users Modal Overlay */
.invite-modal-backdrop {
  position: fixed;
  inset: 0;
  background: rgba(15, 23, 42, 0.55);
  backdrop-filter: blur(4px);
  z-index: 550;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 16px;
}
.invite-modal-backdrop[hidden] {
  display: none;
}
.invite-modal {
  width: 100%;
  max-width: 480px;
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--r-xl);
  box-shadow: 0 24px 60px rgba(0, 0, 0, 0.25);
  overflow: hidden;
  display: flex;
  flex-direction: column;
  max-height: 80vh;
}
.invite-modal-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 1rem 1.25rem;
  border-bottom: 1px solid var(--border-light);
}
.invite-modal-header h3 {
  margin: 0;
  font-size: 1.05rem;
  font-weight: 700;
  color: var(--text-1);
}
.invite-modal-close {
  border: none;
  background: var(--surface-2);
  color: var(--text-2);
  width: 32px;
  height: 32px;
  border-radius: 50%;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
}
.invite-modal-close:hover {
  background: var(--surface-3);
  color: var(--text-1);
}
.invite-search-box {
  position: relative;
  padding: .85rem 1.25rem;
  border-bottom: 1px solid var(--border-light);
}
.invite-search-box i {
  position: absolute;
  left: 2.1rem;
  top: 50%;
  transform: translateY(-50%);
  color: var(--text-3);
  font-size: .85rem;
  pointer-events: none;
}
.invite-search-box input {
  width: 100%;
  padding: .6rem .9rem .6rem 2.3rem;
  border: 1.5px solid var(--border);
  border-radius: var(--r-full);
  background: var(--surface-2);
  color: var(--text-1);
  font-size: .88rem;
  font-family: inherit;
}
.invite-search-box input:focus {
  outline: none;
  border-color: var(--accent);
  background: var(--surface);
}
.invite-users-list {
  padding: .6rem .9rem;
  overflow-y: auto;
  display: flex;
  flex-direction: column;
  gap: .35rem;
}
.invite-user-row {
  display: flex;
  align-items: center;
  gap: .75rem;
  padding: .55rem .5rem;
  border-radius: var(--r-md);
}
.invite-user-row:hover {
  background: var(--surface-2);
}
.invite-user-info {
  flex: 1;
  min-width: 0;
}
.invite-user-name {
  font-size: .88rem;
  font-weight: 600;
  color: var(--text-1);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.invite-user-handle {
  font-size: .75rem;
  color: var(--text-3);
}
.btn-send-invite {
  padding: .38rem .85rem;
  border-radius: var(--r-md);
  border: none;
  background: var(--accent);
  color: #fff;
  font-size: .78rem;
  font-weight: 600;
  cursor: pointer;
  flex-shrink: 0;
  transition: background .15s;
}
.btn-send-invite:hover { background: var(--accent-dark); }
.btn-send-invite:disabled {
  background: var(--surface-3);
  color: var(--text-3);
  cursor: default;
}

/* Toast Notification */
.vicinity-toast-container {
  position: fixed;
  top: 1rem;
  right: 1rem;
  z-index: 9999;
  display: flex;
  flex-direction: column;
  gap: .5rem;
  pointer-events: none;
}
.vicinity-toast {
  pointer-events: auto;
  display: flex;
  align-items: center;
  gap: .65rem;
  padding: .85rem 1.25rem;
  border-radius: 10px;
  color: #fff;
  font-weight: 600;
  font-size: .9rem;
  box-shadow: 0 10px 28px rgba(0, 0, 0, 0.22);
  max-width: 380px;
  animation: paneFadeIn .2s ease;
}
.vicinity-toast.error   { background: hsl(0, 72%, 45%); }
.vicinity-toast.success { background: hsl(140, 62%, 35%); }

/* ── Group Pane Overlay ──────────────────────────────────────────── */
.group-pane-overlay {
  position: fixed;
  inset: 0;
  background: var(--bg);
  z-index: 400;
  overflow-y: auto;
  animation: paneFadeIn .2s var(--ease-out);
}
@keyframes paneFadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to   { opacity: 1; transform: translateY(0); }
}
.group-pane {
  max-width: 1200px;
  margin: 0 auto;
  padding: 1.5rem 1.5rem 3rem;
}
.group-pane-close {
  display: inline-flex;
  align-items: center;
  gap: .5rem;
  background: none;
  border: none;
  color: var(--accent);
  font-size: .95rem;
  font-weight: 600;
  cursor: pointer;
  padding: .5rem .75rem;
  border-radius: var(--r-md);
  margin-bottom: 1.25rem;
  transition: background .15s;
}
.group-pane-close:hover { background: var(--accent-light); }
.group-pane-body {
  display: grid;
  grid-template-columns: 320px 1fr;
  gap: 1.25rem;
  align-items: start;
}
@media (max-width: 768px) {
  .group-pane-body { grid-template-columns: 1fr; }
}
.group-card-panel {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--r-xl);
  box-shadow: var(--shadow-sm);
  overflow: hidden;
  display: flex;
  flex-direction: column;
}
.group-panel-header {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  padding: 1.25rem 1.25rem .75rem;
  border-bottom: 1px solid var(--border-light);
  gap: .75rem;
}
.group-panel-title {
  font-size: 1.1rem;
  font-weight: 700;
  color: var(--text-1);
  margin: 0 0 .15rem;
}
.group-panel-sub {
  font-size: .78rem;
  color: var(--accent);
  font-weight: 600;
  margin: 0;
  text-transform: uppercase;
  letter-spacing: .05em;
}
.group-panel-desc {
  font-size: .85rem;
  color: var(--text-2);
  padding: .75rem 1.25rem .5rem;
  margin: 0;
  line-height: 1.5;
  border-bottom: 1px solid var(--border-light);
}
.group-member-count {
  font-size: .78rem;
  background: var(--accent-light);
  color: var(--accent);
  font-weight: 700;
  padding: .2rem .6rem;
  border-radius: var(--r-full);
  white-space: nowrap;
  flex-shrink: 0;
}
.chat-live-dot {
  font-size: .78rem;
  color: var(--text-2);
  display: flex;
  align-items: center;
  gap: .35rem;
}
/* Members */
.members-list {
  padding: .5rem .75rem;
  display: flex;
  flex-direction: column;
  gap: .2rem;
  max-height: calc(100vh - 320px);
  overflow-y: auto;
}
.members-loading {
  text-align: center;
  padding: 1.5rem;
  color: var(--text-3);
}
.member-row {
  display: flex;
  align-items: center;
  gap: .75rem;
  padding: .55rem .5rem;
  border-radius: var(--r-md);
  transition: background .12s;
}
.member-row:hover { background: var(--surface-2); }
.member-avatar {
  position: relative;
  width: 38px;
  height: 38px;
  flex-shrink: 0;
}
.member-initials {
  width: 38px;
  height: 38px;
  border-radius: 50%;
  background: var(--accent-light);
  color: var(--accent-dark);
  font-size: .75rem;
  font-weight: 700;
  display: flex;
  align-items: center;
  justify-content: center;
}
.member-online-dot {
  position: absolute;
  bottom: 1px;
  right: 1px;
  width: 10px;
  height: 10px;
  border-radius: 50%;
  border: 2px solid var(--surface);
}
.member-online-dot.online  { background: #22c55e; }
.member-online-dot.offline { background: var(--border); }
.member-info { flex: 1; min-width: 0; }
.member-name {
  font-size: .88rem;
  font-weight: 600;
  color: var(--text-1);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.role-pill {
  font-size: .68rem;
  font-weight: 700;
  padding: .15rem .45rem;
  border-radius: var(--r-full);
  text-transform: uppercase;
  letter-spacing: .05em;
  flex-shrink: 0;
}
.role-pill.admin     { background: hsl(36,90%,93%); color: hsl(36,80%,35%); }
.role-pill.moderator { background: var(--info-light); color: var(--info); }
.role-pill.member    { background: var(--surface-3); color: var(--text-3); }
/* Chat */
.group-chat-panel {
  height: calc(100vh - 180px);
  min-height: 480px;
}
.chat-messages {
  flex: 1;
  overflow-y: auto;
  padding: 1rem 1.25rem;
  display: flex;
  flex-direction: column;
  gap: .75rem;
  scroll-behavior: smooth;
}
.chat-empty {
  text-align: center;
  color: var(--text-3);
  font-size: .88rem;
  padding: 2rem;
  margin: auto;
}
.chat-bubble-wrap {
  display: flex;
  align-items: flex-end;
  gap: .6rem;
}
.chat-bubble-wrap.mine { flex-direction: row-reverse; }
.chat-bubble-avatar {
  width: 30px;
  height: 30px;
  border-radius: 50%;
  background: var(--accent-light);
  color: var(--accent-dark);
  font-size: .68rem;
  font-weight: 700;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}
.chat-bubble-col { max-width: 70%; }
.chat-bubble-col.mine { align-items: flex-end; display: flex; flex-direction: column; }
.chat-name {
  font-size: .7rem;
  color: var(--text-3);
  margin-bottom: .2rem;
  padding: 0 .25rem;
}
.chat-bubble {
  background: var(--surface-2);
  color: var(--text-1);
  padding: .6rem .9rem;
  border-radius: 18px 18px 18px 4px;
  font-size: .88rem;
  line-height: 1.5;
  word-break: break-word;
  box-shadow: var(--shadow-xs);
}
.chat-bubble.mine {
  background: var(--accent);
  color: #fff;
  border-radius: 18px 18px 4px 18px;
}
.chat-bubble-time {
  font-size: .65rem;
  color: var(--text-3);
  margin-top: .2rem;
  padding: 0 .25rem;
}
.chat-composer {
  display: flex;
  gap: .5rem;
  padding: .75rem 1rem;
  border-top: 1px solid var(--border-light);
  background: var(--surface);
}
.chat-input {
  flex: 1;
  border: 1.5px solid var(--border);
  border-radius: var(--r-full);
  padding: .6rem 1rem;
  font-size: .9rem;
  background: var(--surface-2);
  color: var(--text-1);
  outline: none;
  transition: border-color .15s;
  font-family: inherit;
}
.chat-input:focus { border-color: var(--accent); background: var(--surface); }
.chat-send-btn {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  border: none;
  background: var(--accent);
  color: #fff;
  font-size: .95rem;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  transition: background .15s, transform .1s;
}
.chat-send-btn:hover  { background: var(--accent-dark); }
.chat-send-btn:active { transform: scale(.93); }
.chat-send-btn:disabled { opacity: .5; cursor: not-allowed; }
/* Dynamic my-groups items */
.my-group-item { cursor: pointer; transition: background .12s; }
.my-group-item:hover { background: var(--surface-2); border-radius: var(--r-md); }
.groups-loading { color: var(--text-3); font-size: .88rem; padding: 1rem .5rem; }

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
.comments-overlay[hidden] { display: none; }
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
  from { transform: translateX(24px); opacity: 0.7; }
  to { transform: translateX(0); opacity: 1; }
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
.comments-submit-btn:hover { background: var(--accent-dark); }
.comments-submit-btn:disabled { opacity: 0.6; cursor: wait; }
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
    from { transform: translateY(30px); opacity: 0.7; }
    to { transform: translateY(0); opacity: 1; }
  }
}

/* Report Modal */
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
.feed-modal-backdrop[hidden] { display: none; }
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
.report-reason-opt:hover { background: var(--surface-2); }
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
.post-edited-tag {
  font-size: 11px;
  color: var(--text-3);
  font-weight: 500;
  margin-left: 4px;
}
.edit-post-input {
  width: 100%;
  padding: 9px 12px;
  border: 1.5px solid var(--border);
  border-radius: var(--r-md);
  background: var(--surface-2);
  color: var(--text-1);
  font-size: 13.5px;
  font-family: inherit;
  outline: none;
}
.edit-post-input:focus { border-color: var(--accent); background: var(--surface); }
.top-neighbors-card {
  background: var(--surface);
  border: 1px solid var(--border-light);
  border-radius: var(--r-xl);
  padding: 13px 15px;
  margin-bottom: 14px;
  box-shadow: var(--shadow-xs);
}
.top-neighbors-head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
  margin-bottom: 10px;
}
.top-neighbors-title {
  display: flex;
  align-items: center;
  gap: 7px;
  font-size: 13.5px;
  font-weight: 800;
  color: var(--text-1);
  margin: 0;
}
.top-neighbors-period {
  font-size: 11px;
  font-weight: 700;
  padding: 2px 9px;
  border-radius: 999px;
  background: var(--accent-light);
  color: var(--accent-dark);
}
[data-theme="dark"] .top-neighbors-period { color: #4ade80; }
.top-neighbors-row {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
  gap: 9px;
}
.top-neighbor-pill {
  display: flex;
  align-items: center;
  gap: 9px;
  padding: 8px 10px;
  border-radius: var(--r-lg);
  background: var(--surface-2);
  border: 1px solid var(--border-light);
  text-decoration: none;
  color: inherit;
  min-width: 0;
  transition: border-color var(--t-fast), transform var(--t-fast);
}
.top-neighbor-pill:hover { border-color: var(--accent); transform: translateY(-1px); }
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
  width: 30px;
  height: 30px;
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
</style>
<?php $this->endSection(); ?>

<?php $this->section('sidebar'); ?>
<aside class="community-sidebar">
  <!-- Back to Main Feed link -->
  <a href="/home" class="sidebar-back-link">
    <i class="fa-solid fa-arrow-left"></i> Back to Main Feed
  </a>

  <!-- Community Sidebar Title -->
  <div class="community-sidebar-brand">
    <div class="community-brand-icon">
      <i class="fa-solid fa-people-roof"></i>
    </div>
    <div class="community-brand-text">
      <h3>Communities</h3>
      <?php $sidebarUser = auth()->user(); ?>
      <p><?= e($sidebarUser ? $sidebarUser->communityLabel() : 'Your Neighborhood') ?></p>
    </div>
  </div>

  <!-- 4 Custom Navigation Items -->
  <a href="#feed" class="tab-nav current" data-tab="feed">
    <i class="fa-solid fa-square-rss"></i> Feed
  </a>
  <a href="#discover" class="tab-nav" data-tab="discover">
    <i class="fa-solid fa-compass"></i> Discover
  </a>
  <a href="#my-groups" class="tab-nav" data-tab="my-groups">
    <i class="fa-solid fa-users"></i> My Groups
    <span class="notif-count" id="myGroupsCount"><?= (int) ($myGroupsCount ?? 0) ?></span>
  </a>
  <a href="#invitations" class="tab-nav" data-tab="invitations">
    <i class="fa-solid fa-envelope-open-text"></i> Invitations
    <span class="notif-count" id="invitationsCount"><?= (int) ($pendingInvitationsCount ?? 0) ?></span>
  </a>

  <a href="/community/create" class="create-post" style="border: none; margin-top: 10px; text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 8px;">
    <i class="fa-solid fa-plus"></i> Create Group
  </a>
</aside>
<?php $this->endSection(); ?>

<div class="community-content">
  <!-- 1. FEED TAB -->
  <section id="tab-feed" class="community-tab-pane active">
    <!-- Composer for Community Posts -->
    <div class="composer">
      <div class="composer-upper">
        <div class="composer-profile">
          <p class="profile-initial"><?= strtoupper(substr(user()->name ?? 'JD', 0, 2)) ?></p>
        </div>
        <div class="composer-link">
          <a href="/posts/create">Post an update to your groups...</a>
        </div>
      </div>
      <div class="composer-lower">
        <button type="button" class="composer-button" onclick="window.location.href='/posts/create'">
          <i class="fa-solid fa-image"></i>
          <span>Photo</span>
        </button>
        <button type="button" class="composer-button" onclick="window.location.href='/events/create'">
          <i class="fa-solid fa-calendar-days"></i>
          <span>Event</span>
        </button>
        <button type="button" class="composer-button" onclick="window.location.href='/posts/create'">
          <i class="fa-solid fa-pen-to-square"></i>
          <span>Post</span>
        </button>
      </div>
    </div>

    <?php if (!empty($topNeighbors)): ?>
      <section class="top-neighbors-card" aria-label="Top Neighbors This Week">
        <div class="top-neighbors-head">
          <h2 class="top-neighbors-title">
            <i class="fa-solid fa-trophy" style="color:#f59e0b;"></i>
            Top Neighbors This Week
          </h2>
          <span class="top-neighbors-period">Past 7 days</span>
        </div>
        <div class="top-neighbors-row">
          <?php foreach ($topNeighbors as $tn): ?>
            <a href="/people/<?= (int) $tn['id'] ?>" class="top-neighbor-pill" title="<?= e($tn['summary'] ?: $tn['community_label']) ?>">
              <span class="top-neighbor-rank r<?= (int) $tn['rank'] ?>"><?= (int) $tn['rank'] ?></span>
              <span class="top-neighbor-av">
                <?php if (!empty($tn['avatar'])): ?>
                  <img src="<?= e($tn['avatar']) ?>" alt="<?= e($tn['name']) ?>" />
                <?php else: ?>
                  <?= e($tn['initials']) ?>
                <?php endif; ?>
              </span>
              <div style="min-width:0;flex:1;">
                <div style="font-size:12.5px;font-weight:700;color:var(--text-1);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                  <?= e($tn['name']) ?>
                  <?php if (!empty($tn['is_verified'])): ?>
                    <i class="fa-solid fa-circle-check" style="color:#0ea5e9;font-size:10px;"></i>
                  <?php endif; ?>
                </div>
                <div style="font-size:11px;color:var(--text-3);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                  <?= (int) $tn['score'] ?> pts<?= !empty($tn['summary']) ? ' · ' . e($tn['summary']) : '' ?>
                </div>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>

    <!-- Feed Posts -->
    <div class="posts" id="groupFeedPosts">
      <?php if (!empty($communityPosts)): ?>
        <?php
          $authUserId = (int) (auth()->id() ?? 0);
          $postBoostCost = \App\Services\PointsService::perkCost('boost_post', 30);
        ?>
        <?php foreach ($communityPosts as $postIndex => $post): ?>
          <?php
            $pid           = (int) $post->id;
            $isMine        = $authUserId > 0 && (int) $post->user_id === $authUserId;
            $isEdited      = !empty($post->edited_at);
            $meta          = ($postMeta ?? [])[$pid] ?? [];
            $userReaction  = $meta['reaction'] ?? null;
            $isPinned      = !empty($meta['pinned']);
            $isReported    = !empty($meta['reported']);
            $postAuthor    = $post->user();
            $postGroup     = $post->community();
            $isAnon        = ((int) ($post->is_anonymous ?? 0)) === 1;
            $allowComments = ((int) ($post->allow_comments ?? 1)) === 1;
            $authorName    = $isAnon ? 'Anonymous Neighbor' : ($postAuthor->name ?? 'Community Member');
            $authorHandle  = (!$isAnon && $postAuthor && !empty($postAuthor->handle)) ? '@' . ltrim((string) $postAuthor->handle, '@') : '';
            $authorInit    = $isAnon ? '?' : strtoupper(substr($authorName, 0, 2));
            $postTypeKey   = strtolower(trim((string) ($post->post_type ?? 'general')));
            $postTypeLabel = method_exists($post, 'typeLabel') ? $post->typeLabel() : 'General';
            $isGroupPostSaved = isset($savedPostIds[$pid]);
            $isBoosted        = !empty($post->boosted_until) && strtotime((string) $post->boosted_until) > time();
            $authorFlairCls   = (!$isAnon && $postAuthor && !empty($postAuthor->profile_flair))
                ? ' flair-ring-' . preg_replace('/[^a-z0-9_-]/', '', (string) $postAuthor->profile_flair)
                : '';
          ?>
          <article class="post<?= $isPinned ? ' is-pinned' : '' ?>"
                   id="post-<?= $pid ?>"
                   data-post-id="<?= $pid ?>"
                   data-community-id="<?= (int) ($post->community_id ?? 0) ?>"
                   data-allow-comments="<?= $allowComments ? '1' : '0' ?>"
                   data-reaction="<?= e((string) ($userReaction ?? '')) ?>"
                   data-pinned="<?= $isPinned ? '1' : '0' ?>"
                   data-reported="<?= $isReported ? '1' : '0' ?>"
                   data-order="<?= (int) $postIndex ?>">
            <div class="post-header">
              <div class="post-user-info">
                <div class="post-profile">
                  <p class="profile-initials<?= e($authorFlairCls) ?>"><?= e($authorInit) ?></p>
                </div>
                <div class="post-info">
                  <p class="name">
                    <?= e($authorName) ?>
                    <?php if ($authorHandle !== ''): ?>
                      <span class="post-handle-inline"><?= e($authorHandle) ?></span>
                    <?php endif; ?>
                    <?php if ($postGroup): ?>
                      <span class="community-group-badge">
                        <i class="fa-solid fa-users"></i> <?= e($postGroup->name) ?>
                      </span>
                    <?php endif; ?>
                    <?php if ($postTypeKey !== '' && $postTypeKey !== 'general'): ?>
                      <span class="post-type-pill"><?= e($postTypeLabel) ?></span>
                    <?php endif; ?>
                  </p>
                  <p class="post-meta"><?= date('M j, Y', strtotime($post->created_at)) ?><span class="post-edited-tag"<?= $isEdited ? '' : ' hidden' ?>>&bull; edited</span></p>
                </div>
              </div>
              <div class="post-header-right">
                <?php if ($isBoosted): ?>
                  <span class="post-boosted-badge">
                    <i class="fa-solid fa-bolt"></i> Boosted
                  </span>
                <?php endif; ?>
                <span class="post-pinned-badge"<?= $isPinned ? '' : ' hidden' ?>>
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
                      <button type="button" role="menuitem" class="post-menu-item js-boost-post-btn" data-boosted="<?= $isBoosted ? '1' : '0' ?>" data-cost="<?= $postBoostCost ?? 30 ?>"<?= $isBoosted ? ' disabled style="opacity:0.65;"' : '' ?>>
                        <i class="fa-solid fa-bolt" style="color:#f59e0b;"></i>
                        <span><?= $isBoosted ? 'Boosted (24h active)' : 'Boost post (' . ($postBoostCost ?? 30) . ' pts)' ?></span>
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
              <?php $postPoll = ($pollsByPost ?? [])[(int) $post->id] ?? null; ?>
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
              <button type="button"
                      class="post-action-btn js-comment-btn<?= $allowComments ? '' : ' post-comments-disabled-pill' ?>"
                      aria-label="<?= $allowComments ? 'View comments' : 'Comments disabled' ?>">
                <i class="<?= $allowComments ? 'fa-regular fa-comment' : 'fa-solid fa-comment-slash' ?>"></i>
                <span class="js-comment-label"><?= $allowComments ? ((int) ($post->comments_count ?? 0) . ' Comments') : 'Comments off' ?></span>
              </button>
              <button type="button"
                      class="post-action-btn js-external-share"
                      data-share-url="/community?group=<?= (int) ($post->community_id ?? 0) ?>&amp;post=<?= $pid ?>"
                      data-share-title="<?= e($post->title ?: mb_substr(strip_tags((string) $post->content), 0, 70)) ?>"
                      data-share-type="post"
                      data-share-id="<?= $pid ?>"
                      aria-label="Share post">
                <i class="fa-solid fa-share-nodes"></i>
                <span>Share</span>
              </button>
              <button type="button"
                      class="post-action-btn js-bookmark-btn<?= $isGroupPostSaved ? ' saved is-saved' : '' ?>"
                      data-item-type="post"
                      data-item-id="<?= $pid ?>"
                      aria-pressed="<?= $isGroupPostSaved ? 'true' : 'false' ?>"
                      aria-label="<?= $isGroupPostSaved ? 'Remove bookmark' : 'Save post' ?>"
                      title="<?= $isGroupPostSaved ? 'Saved' : 'Save' ?>">
                <i class="<?= $isGroupPostSaved ? 'fa-solid' : 'fa-regular' ?> fa-bookmark"></i>
                <span class="js-bookmark-label"><?= $isGroupPostSaved ? 'Saved' : 'Save' ?></span>
              </button>
            </div>
          </article>
        <?php endforeach; ?>
      <?php endif; ?>

      <div class="discover-empty" id="groupFeedEmpty" <?= !empty($communityPosts) ? 'style="display:none;"' : '' ?>>
        <i class="fa-solid fa-comments"></i>
        <p>No group posts to show yet</p>
        <p style="font-size:.9rem;color:var(--text-3);">Join a group in Discover to see its posts here, or post an update to one of your groups.</p>
      </div>
    </div>
  </section>

  <!-- 2. DISCOVER TAB -->
  <section id="tab-discover" class="community-tab-pane">
    <div class="discover-top-bar">
      <div class="pane-header">
        <h2>Discover Groups</h2>
        <p class="pane-subtitle">
          Find and join active communities tailored to your interests in Surulere
        </p>
      </div>
      <a href="/community/create" class="btn-create-group">
        <i class="fa-solid fa-plus"></i> Create Group
      </a>
    </div>

    <!-- Search + Filter bar -->
    <div class="discover-toolbar">
      <div class="discover-toolbar-top">
        <div class="discover-search-wrap">
          <i class="fa-solid fa-magnifying-glass discover-search-icon"></i>
          <input
            type="text"
            id="discoverSearch"
            class="discover-search-input"
            placeholder="Search groups by name, category or description…"
            autocomplete="off"
          />
          <button type="button" class="discover-search-clear" id="discoverClear" aria-label="Clear search" style="display:none;">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
        <p class="discover-results-count" id="discoverCount"><?= count($communities) ?> group<?= count($communities) === 1 ? '' : 's' ?> available</p>
      </div>

      <div class="discover-filters" id="discoverFilters" role="group" aria-label="Filter by category">
        <button type="button" class="discover-pill active" data-filter="all">All</button>
        <button type="button" class="discover-pill" data-filter="Sports & Fitness" data-slug="sports"><i class="fa-solid fa-dumbbell"></i> Sports &amp; Fitness</button>
        <button type="button" class="discover-pill" data-filter="Business & Trade" data-slug="business"><i class="fa-solid fa-briefcase"></i> Business &amp; Trade</button>
        <button type="button" class="discover-pill" data-filter="Environment" data-slug="environment"><i class="fa-solid fa-leaf"></i> Environment</button>
        <button type="button" class="discover-pill" data-filter="Arts & Culture" data-slug="arts"><i class="fa-solid fa-palette"></i> Arts &amp; Culture</button>
        <button type="button" class="discover-pill" data-filter="Technology" data-slug="tech"><i class="fa-solid fa-laptop-code"></i> Technology</button>
        <button type="button" class="discover-pill" data-filter="Health" data-slug="health"><i class="fa-solid fa-heart-pulse"></i> Health</button>
        <button type="button" class="discover-pill" data-filter="Education" data-slug="education"><i class="fa-solid fa-graduation-cap"></i> Education</button>
      </div>
    </div>

    <?php
      $categoryLabels = [
        'sports'      => 'Sports & Fitness',
        'business'    => 'Business & Trade',
        'environment' => 'Environment',
        'arts'        => 'Arts & Culture',
        'food'        => 'Food & Cooking',
        'tech'        => 'Technology',
        'education'   => 'Education',
        'health'      => 'Health',
        'security'    => 'Security & Safety',
        'faith'       => 'Faith & Spirituality',
        'hobby'       => 'Hobbies & Interests',
        'other'       => 'Other',
      ];
      $joinedSet = array_flip(array_map('intval', $joinedCommunityIds ?? []));
    ?>

    <div class="group-grid" id="discoverGrid">
      <?php if (!empty($communities)): ?>
        <?php foreach ($communities as $c): ?>
          <?php
            $cid      = (int) $c->id;
            $isJoined = isset($joinedSet[$cid]);
            $rawCat   = (string) ($c->category ?? '');
            $catLabel = $categoryLabels[strtolower($rawCat)] ?? $rawCat;
          ?>
          <div class="group-card"
               data-gid="<?= $cid ?>"
               data-name="<?= e(strtolower($c->name)) ?>"
               data-category="<?= e(strtolower($rawCat)) ?>"
               data-category-label="<?= e(strtolower($catLabel)) ?>"
               data-desc="<?= e(strtolower($c->description ?? '')) ?>">
            <div class="group-banner">
              <img
                src="<?= e($c->banner ?: '/img/placeholder-community.svg') ?>"
                alt="<?= e($c->name) ?>"
              />
              <span class="group-category"><?= e($catLabel) ?></span>
            </div>
            <div class="group-card-body">
              <h3 class="group-title"><?= e($c->name) ?></h3>
              <p class="group-meta">
                <i class="fa-solid fa-users"></i>
                <span class="group-member-num"><?= (int) ($c->members_count ?? 1) ?></span> members &bull; <?= e(ucfirst($c->privacy ?? 'public')) ?>
              </p>
              <p class="group-desc">
                <?= e($c->description ?? 'A welcoming neighborhood circle in Surulere.') ?>
              </p>
              <button
                type="button"
                class="btn-join<?= $isJoined ? ' is-joined' : '' ?>"
                data-gid="<?= $cid ?>"
                data-joined="<?= $isJoined ? '1' : '0' ?>">
                <?php if ($isJoined): ?>
                  <i class="fa-solid fa-right-from-bracket"></i> Leave Group
                <?php else: ?>
                  <i class="fa-solid fa-user-plus"></i> Join Group
                <?php endif; ?>
              </button>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <!-- Group 1 -->
        <div class="group-card" data-name="surulere runners fitness club" data-category="Sports & Fitness" data-desc="weekend 5k and 10k morning jogs around national stadium nutrition tips and fitness challenges">
          <div class="group-banner">
            <img
              src="/img/placeholder-community.svg"
              alt="Sports"
            />
            <span class="group-category">Sports &amp; Fitness</span>
          </div>
          <div class="group-card-body">
            <h3 class="group-title">Surulere Runners &amp; Fitness Club</h3>
            <p class="group-meta">
              <i class="fa-solid fa-users"></i> 340 members &bull; 15 posts/week
            </p>
            <p class="group-desc">
              Weekend 5K and 10K morning jogs around National Stadium,
              nutrition tips, and fitness challenges.
            </p>
            <button class="btn-join">
              <i class="fa-solid fa-user-plus"></i> Join Group
            </button>
          </div>
        </div>

        <!-- Group 2 -->
        <div class="group-card" data-name="surulere entrepreneurs network" data-category="Business & Trade" data-desc="collaboration networking cross-promotions business resources local shop owners freelancers">
          <div class="group-banner">
            <img
              src="/img/placeholder-community.svg"
              alt="Small Business"
            />
            <span class="group-category">Business &amp; Trade</span>
          </div>
          <div class="group-card-body">
            <h3 class="group-title">Surulere Entrepreneurs Network</h3>
            <p class="group-meta">
              <i class="fa-solid fa-users"></i> 512 members &bull; 28 posts/week
            </p>
            <p class="group-desc">
              Collaboration, networking, cross-promotions, and business
              resources for local shop owners and freelancers.
            </p>
            <button class="btn-join">
              <i class="fa-solid fa-user-plus"></i> Join Group
            </button>
          </div>
        </div>

        <!-- Group 3 -->
        <div class="group-card" data-name="clean green surulere initiative" data-category="Environment" data-desc="neighborhood tree planting community drainage clearing drives urban gardening enthusiasts">
          <div class="group-banner">
            <img
              src="/img/placeholder-community.svg"
              alt="Gardening"
            />
            <span class="group-category">Environment</span>
          </div>
          <div class="group-card-body">
            <h3 class="group-title">Clean &amp; Green Surulere Initiative</h3>
            <p class="group-meta">
              <i class="fa-solid fa-users"></i> 210 members &bull; 8 posts/week
            </p>
            <p class="group-desc">
              Neighborhood tree planting, community drainage clearing
              drives, and urban gardening enthusiasts.
            </p>
            <button class="btn-join">
              <i class="fa-solid fa-user-plus"></i> Join Group
            </button>
          </div>
        </div>

        <!-- Group 4 -->
        <div class="group-card" data-name="surulere book literature club" data-category="Arts & Culture" data-desc="monthly book reviews african contemporary fiction discussions creative writing exchange">
          <div class="group-banner">
            <img
              src="/img/placeholder-community.svg"
              alt="Book Club"
            />
            <span class="group-category">Arts &amp; Culture</span>
          </div>
          <div class="group-card-body">
            <h3 class="group-title">Surulere Book &amp; Literature Club</h3>
            <p class="group-meta">
              <i class="fa-solid fa-users"></i> 185 members &bull; 6 posts/week
            </p>
            <p class="group-desc">
              Monthly book reviews, African contemporary fiction
              discussions, and creative writing exchange.
            </p>
            <button class="btn-join">
              <i class="fa-solid fa-user-plus"></i> Join Group
            </button>
          </div>
        </div>
      <?php endif; ?>

      <!-- Empty state (shown by JS when no results match) -->
      <div class="discover-empty" id="discoverEmpty" style="display:none;">
        <i class="fa-solid fa-magnifying-glass" style="font-size:2rem;color:var(--text-3);margin-bottom:.75rem;"></i>
        <p>No groups match "<span id="discoverEmptyTerm"></span>".</p>
        <a href="/community/create" class="btn-create-group" style="margin-top:.75rem;">
          <i class="fa-solid fa-plus"></i> Create this group
        </a>
      </div>
    </div>
  </section>

  <!-- 3. MY GROUPS TAB -->
  <section id="tab-my-groups" class="community-tab-pane">
    <div class="pane-header">
      <h2>My Groups</h2>
      <p class="pane-subtitle">Groups you are actively participating in</p>
    </div>

    <div class="pane-actions">
      <a href="/community/create" class="btn-create-group">
        <i class="fa-solid fa-plus"></i> Create Group
      </a>
    </div>

    <div class="my-groups-list" id="myGroupsList">
      <div class="groups-loading" id="groupsLoading">
        <i class="fa-solid fa-spinner fa-spin"></i> Loading your groups...
      </div>
    </div>
  </section>

  <!-- 4. INVITATIONS TAB -->
  <section id="tab-invitations" class="community-tab-pane">
    <div class="pane-header">
      <h2>Group Invitations</h2>
      <p class="pane-subtitle">
        Invitations you have received from neighbors and friends
      </p>
    </div>

    <div class="invitations-list" id="invitationsList">
      <div class="groups-loading" id="invitationsLoading">
        <i class="fa-solid fa-spinner fa-spin"></i> Loading invitations...
      </div>
    </div>
  </section>
</div>

<!-- ── Group Page Pane (dynamic overlay, no reload) ──────────────── -->
<div class="group-pane-overlay" id="groupPaneOverlay" style="display:none;" aria-hidden="true">
  <div class="group-pane">
    <div class="group-pane-topbar">
      <button class="group-pane-close" id="closePaneBtn" aria-label="Back to communities">
        <i class="fa-solid fa-arrow-left"></i> Back to Communities
      </button>
      <button type="button" class="btn-invite-open" id="openInviteOverlayBtn" style="display:none;">
        <i class="fa-solid fa-user-plus"></i> Invite Users
      </button>
    </div>

    <div class="group-pane-body">
      <!-- LEFT CARD: Group info + Members -->
      <div class="group-card-panel group-members-panel">
        <div class="group-panel-header">
          <div style="min-width:0;">
            <h2 class="group-panel-title" id="panelGroupName">Group</h2>
            <p class="group-panel-sub"  id="panelGroupCategory"></p>
          </div>
          <span class="group-member-count" id="panelMemberCount"></span>
        </div>
        <p class="group-panel-desc" id="panelGroupDesc"></p>
        <div class="members-list" id="panelMembersList">
          <div class="members-loading"><i class="fa-solid fa-spinner fa-spin"></i></div>
        </div>
        <div class="banned-section" id="panelBannedSection" style="display:none;">
          <p class="banned-section-title">
            <i class="fa-solid fa-ban"></i> Banned Users
          </p>
          <div id="panelBannedList"></div>
        </div>
      </div>

      <!-- RIGHT CARD: Chat -->
      <div class="group-card-panel group-chat-panel">
        <div class="group-panel-header">
          <h2 class="group-panel-title">Group Chat</h2>
          <span class="chat-live-dot">
            <i class="fa-solid fa-circle" style="color:var(--accent);font-size:.5rem;"></i> Live
          </span>
        </div>
        <div class="chat-messages" id="chatMessages">
          <div class="chat-empty">No messages yet. Be the first to say hello! 👋</div>
        </div>
        <div class="chat-muted-banner" id="chatMutedBanner" style="display:none;">
          <i class="fa-solid fa-volume-xmark"></i>
          <span>You have been muted by the group admin. You can view messages, but cannot send messages.</span>
        </div>
        <div class="chat-composer" id="chatComposer">
          <input
            type="text"
            class="chat-input"
            id="chatInput"
            placeholder="Write a message..."
            autocomplete="off"
            maxlength="1000"
          />
          <button class="chat-send-btn" id="chatSendBtn" aria-label="Send">
            <i class="fa-solid fa-paper-plane"></i>
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ── Invite Users Modal Overlay ──────────────────────────────────── -->
<div class="invite-modal-backdrop" id="inviteModalOverlay" hidden>
  <div class="invite-modal" role="dialog" aria-modal="true" aria-labelledby="inviteModalTitle">
    <div class="invite-modal-header">
      <h3 id="inviteModalTitle">Invite Users to Group</h3>
      <button type="button" class="invite-modal-close" id="closeInviteModalBtn" aria-label="Close">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>
    <div class="invite-search-box">
      <i class="fa-solid fa-magnifying-glass"></i>
      <input
        type="text"
        id="inviteUserSearch"
        placeholder="Search users by name, handle or email..."
        autocomplete="off"
      />
    </div>
    <div class="invite-users-list" id="inviteCandidatesList">
      <div class="members-loading"><i class="fa-solid fa-spinner fa-spin"></i></div>
    </div>
  </div>
</div>

<!-- ── Comments Drawer / Mobile Sheet ──────────────────────────────── -->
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

<!-- ── Report Post Overlay ─────────────────────────────────────────── -->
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

<!-- ── Edit Post Modal Overlay ────────────────────────────────────── -->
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
        <input type="text" id="editPostTitleInput" class="edit-post-input" maxlength="160" placeholder="Optional headline..." />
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

<!-- ── Toast Container ─────────────────────────────────────────────── -->
<div class="vicinity-toast-container" id="vicinityToastContainer" aria-live="polite"></div>

<?php $this->section('scripts'); ?>
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const tabLinks = document.querySelectorAll(".community-sidebar .tab-nav");
    const tabPanes = document.querySelectorAll(".community-tab-pane");

    tabLinks.forEach((link) => {
      link.addEventListener("click", (e) => {
        e.preventDefault();
        const targetTab = link.getAttribute("data-tab");

        tabLinks.forEach((l) => l.classList.remove("current"));
        link.classList.add("current");

        tabPanes.forEach((pane) => {
          if (pane.id === `tab-${targetTab}`) {
            pane.classList.add("active");
          } else {
            pane.classList.remove("active");
          }
        });

        history.replaceState(null, null, `#${targetTab}`);
      });
    });

    const urlParams = new URLSearchParams(window.location.search);
    const targetGroupId = urlParams.get("group");
    const targetPostId  = urlParams.get("post");

    const currentHash = window.location.hash.replace("#", "");
    const initialTab = targetGroupId ? "discover" : (targetPostId ? "feed" : currentHash);
    if (initialTab) {
      const matchingLink = document.querySelector(
        `.community-sidebar .tab-nav[data-tab="${initialTab}"]`
      );
      if (matchingLink) matchingLink.click();
    }

    if (targetGroupId) {
      const card = document.querySelector(`#discoverGrid .group-card[data-gid="${targetGroupId}"]`);
      if (card) {
        setTimeout(() => {
          card.scrollIntoView({ behavior: "smooth", block: "center" });
          card.classList.add("search-highlight-target");
          setTimeout(() => card.classList.remove("search-highlight-target"), 2600);
        }, 80);
      }
    } else if (targetPostId) {
      const postEl = document.getElementById(`post-${targetPostId}`);
      if (postEl) {
        setTimeout(() => {
          postEl.scrollIntoView({ behavior: "smooth", block: "center" });
          postEl.classList.add("search-highlight-target");
          setTimeout(() => postEl.classList.remove("search-highlight-target"), 2600);
        }, 80);
      }
    }
  });

  // ── Group Pane / Chatroom ──────────────────────────────────────────
  (function () {
    const overlay      = document.getElementById('groupPaneOverlay');
    const closeBtn     = document.getElementById('closePaneBtn');
    const panelName    = document.getElementById('panelGroupName');
    const panelCat     = document.getElementById('panelGroupCategory');
    const panelDesc    = document.getElementById('panelGroupDesc');
    const panelCount   = document.getElementById('panelMemberCount');
    const membersList  = document.getElementById('panelMembersList');
    const chatMessages = document.getElementById('chatMessages');
    const chatInput    = document.getElementById('chatInput');
    const sendBtn      = document.getElementById('chatSendBtn');
    const myGroupsList         = document.getElementById('myGroupsList');
    const myGroupsCount        = document.getElementById('myGroupsCount');
    const discoverGrid         = document.getElementById('discoverGrid');
    const groupFeedEl          = document.getElementById('groupFeedPosts');
    const groupFeedEmpty       = document.getElementById('groupFeedEmpty');
    const openInviteBtn        = document.getElementById('openInviteOverlayBtn');
    const bannedSection        = document.getElementById('panelBannedSection');
    const bannedList           = document.getElementById('panelBannedList');
    const chatMutedBanner      = document.getElementById('chatMutedBanner');
    const chatComposer         = document.getElementById('chatComposer');
    const inviteModalOverlay   = document.getElementById('inviteModalOverlay');
    const closeInviteModalBtn  = document.getElementById('closeInviteModalBtn');
    const inviteModalTitle     = document.getElementById('inviteModalTitle');
    const inviteUserSearch     = document.getElementById('inviteUserSearch');
    const inviteCandidatesList = document.getElementById('inviteCandidatesList');
    const invitationsListEl    = document.getElementById('invitationsList');
    const invitationsCountEl   = document.getElementById('invitationsCount');
    const toastContainer       = document.getElementById('vicinityToastContainer');

    let currentGroupId  = null;
    let currentIsAdmin  = false;
    let currentIsMuted  = false;
    let lastMessageId   = 0;
    let pollTimer       = null;
    let memberTimer     = null;
    let heartTimer      = null;
    let inviteSearchTimer = null;
    const meId          = <?= (int)(auth()->id() ?? 0) ?>;
    const csrfToken     = '<?= csrf_token() ?>';

    // ── Utility ────────────────────────────────────────────────────────
    function esc(s) {
      return String(s).replace(/[&<>"']/g, c =>
        ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])
      );
    }
    function cap(s) { return s ? s.charAt(0).toUpperCase() + s.slice(1) : ''; }

    function showToast(message, type = 'error') {
      if (!toastContainer || !message) return;
      const toast = document.createElement('div');
      toast.className = `vicinity-toast ${type}`;
      toast.innerHTML = `<i class="fa-solid ${type === 'success' ? 'fa-circle-check' : 'fa-triangle-exclamation'}"></i><span>${esc(message)}</span>`;
      toastContainer.appendChild(toast);
      setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transition = 'opacity .25s ease';
        setTimeout(() => toast.remove(), 260);
      }, 3800);
    }

    function applyMuteState(isMuted) {
      currentIsMuted = Boolean(isMuted);
      if (chatComposer) chatComposer.classList.toggle('is-muted', currentIsMuted);
      if (chatMutedBanner) chatMutedBanner.style.display = currentIsMuted ? 'flex' : 'none';
      if (chatInput) {
        chatInput.disabled = currentIsMuted;
        chatInput.placeholder = currentIsMuted
          ? 'You are muted in this group'
          : 'Write a message...';
      }
      if (sendBtn) {
        sendBtn.disabled = currentIsMuted;
      }
    }

    function handleBannedKickout(gid, message) {
      closeGroupPane();
      if (groupFeedEl) {
        groupFeedEl.querySelectorAll(`article.post[data-community-id="${gid}"]`)
          .forEach(el => el.remove());
        syncFeedEmptyState();
      }
      syncDiscoverCard(gid, false);
      loadMyGroups();
      document.querySelector('.community-sidebar .tab-nav[data-tab="discover"]')?.click();
      showToast(message || 'You have been banned from this group.', 'error');
    }

    function updateInvitationsCounter(count) {
      if (!invitationsCountEl) return;
      invitationsCountEl.textContent = String(Math.max(0, parseInt(count, 10) || 0));
    }

    function updateMyGroupsCounter(count) {
      if (!myGroupsCount) return;
      myGroupsCount.textContent = String(Math.max(0, parseInt(count, 10) || 0));
    }

    function syncFeedEmptyState() {
      if (!groupFeedEl || !groupFeedEmpty) return;
      const hasPosts = groupFeedEl.querySelectorAll('article.post').length > 0;
      groupFeedEmpty.style.display = hasPosts ? 'none' : '';
    }

    function renderPollHtml(p) {
      if (!p || !Array.isArray(p.options)) return '';
      const showPct = p.has_voted || p.is_expired;
      const optionsHtml = p.options.map(o => `
        <button type="button"
                class="post-poll-opt js-poll-vote-btn${o.voted ? ' is-voted' : ''}"
                data-poll-id="${p.id}"
                data-option-id="${o.id}"
                ${p.is_expired ? 'disabled' : ''}>
          <div class="post-poll-fill" style="width:${showPct ? o.percent : 0}%;"></div>
          <span>${o.voted ? '<i class="fa-solid fa-circle-check" style="color:var(--accent);margin-right:5px;"></i>' : ''}${esc(o.label)}</span>
          <span style="font-size:12px;color:var(--text-2);font-weight:700;">${showPct ? (o.percent + '%') : ''}</span>
        </button>
      `).join('');
      return `
        <div class="post-poll-card js-poll-card" data-poll-id="${p.id}">
          <p class="post-poll-question">
            <i class="fa-solid fa-square-poll-vertical" style="color:var(--accent);"></i>
            <span>${esc(p.question)}</span>
          </p>
          <div class="js-poll-options">${optionsHtml}</div>
          <div class="post-poll-meta js-poll-meta">
            <span>${p.total_votes} vote${p.total_votes === 1 ? '' : 's'}${p.allows_multiple ? ' &bull; Multiple choice' : ''}</span>
            <span>${esc(p.ends_label)}</span>
          </div>
        </div>
      `;
    }

    function buildPostElement(post) {
      const article = document.createElement('article');
      const isPinned = Boolean(post.is_pinned);
      const isReported = Boolean(post.is_reported);
      const userReaction = post.user_reaction || '';
      const allowComm = post.allow_comments !== false;
      article.className = `post${isPinned ? ' is-pinned' : ''}`;
      article.id = `post-${post.id}`;
      article.dataset.postId = String(post.id);
      article.dataset.communityId = String(post.community_id);
      article.dataset.allowComments = allowComm ? '1' : '0';
      article.dataset.reaction = userReaction;
      article.dataset.pinned = isPinned ? '1' : '0';
      article.dataset.reported = isReported ? '1' : '0';
      article.dataset.order = String(Date.now());

      const titleHtml = `<h3 class="post-card-title"${post.title ? '' : ' hidden'}>${esc(post.title || '')}</h3>`;
      const isMine = Boolean(post.is_mine) || Number(post.user_id) === meId;
      const isEdited = Boolean(post.is_edited);
      const shareTitle = post.title || String(post.content || '').replace(/<[^>]*>/g, '').slice(0, 70);
      const formattedContent = esc(post.content || '').replace(/\r?\n/g, '<br>');
      const mediaHtml = post.media_url
        ? `<div class="post-image"><img src="${esc(post.media_url)}" alt="Post image" /></div>`
        : '';
      const videoHtml = post.video_url
        ? `<div class="post-video"><video src="${esc(post.video_url)}" controls preload="metadata" playsinline></video></div>`
        : '';
      const docHtml = post.document_url
        ? `<a class="post-doc-link" href="${esc(post.document_url)}" target="_blank" rel="noopener noreferrer" download>
             <div class="post-doc-info">
               <div class="post-doc-icon"><i class="fa-solid fa-file-lines"></i></div>
               <div style="min-width:0;">
                 <div class="post-doc-name">${esc(post.document_name || 'Document')}</div>
                 <div class="post-doc-sub">Click to view or download document</div>
               </div>
             </div>
             <i class="fa-solid fa-download" style="color:var(--accent);"></i>
           </a>`
        : '';
      const groupBadge = post.group_name
        ? `<span class="community-group-badge"><i class="fa-solid fa-users"></i> ${esc(post.group_name)}</span>`
        : '';
      const typePill = post.post_type && post.post_type !== 'general' && post.post_type_label
        ? `<span class="post-type-pill">${esc(post.post_type_label)}</span>`
        : '';
      const handleHtml = post.author_handle
        ? `<span class="post-handle-inline">@${esc(String(post.author_handle).replace(/^@+/, ''))}</span>`
        : '';

      article.innerHTML = `
        <div class="post-header">
          <div class="post-user-info">
            <div class="post-profile">
              <p class="profile-initials">${esc(post.initials || 'U')}</p>
            </div>
            <div class="post-info">
              <p class="name">
                ${esc(post.author_name || 'Community Member')}
                ${handleHtml}
                ${groupBadge}
                ${typePill}
              </p>
              <p class="post-meta">${esc(post.formatted_date || '')}<span class="post-edited-tag"${isEdited ? '' : ' hidden'}>&bull; edited</span></p>
            </div>
          </div>
          <div class="post-header-right">
            <span class="post-pinned-badge"${isPinned ? '' : ' hidden'}>
              <i class="fa-solid fa-thumbtack"></i> Pinned
            </span>
            <div class="post-menu">
              <button type="button" class="post-menu-btn" aria-label="Post options" aria-haspopup="menu" aria-expanded="false">
                <i class="fa-solid fa-ellipsis"></i>
              </button>
              <div class="post-menu-dropdown" role="menu">
                ${isMine ? `
                  <button type="button" role="menuitem" class="post-menu-item js-edit-post-btn">
                    <i class="fa-solid fa-pen"></i>
                    <span>Edit post</span>
                  </button>
                  <button type="button" role="menuitem" class="post-menu-item js-boost-post-btn" data-boosted="0" data-cost="<?= (int) ($postBoostCost ?? \App\Services\PointsService::perkCost('boost_post', 30)) ?>">
                    <i class="fa-solid fa-bolt" style="color:#f59e0b;"></i>
                    <span>Boost post (<?= (int) ($postBoostCost ?? \App\Services\PointsService::perkCost('boost_post', 30)) ?> pts)</span>
                  </button>
                  <button type="button" role="menuitem" class="post-menu-item danger js-delete-post-btn">
                    <i class="fa-solid fa-trash"></i>
                    <span>Delete post</span>
                  </button>
                ` : ''}
                <button type="button" role="menuitem" class="post-menu-item js-pin-btn">
                  <i class="fa-solid fa-thumbtack"></i>
                  <span>${isPinned ? 'Unpin post' : 'Pin post'}</span>
                </button>
                <button type="button" role="menuitem" class="post-menu-item danger js-report-btn">
                  <i class="fa-solid fa-flag"></i>
                  <span>${isReported ? 'Reported' : 'Report'}</span>
                </button>
              </div>
            </div>
          </div>
        </div>
        <div class="post-content">
          ${titleHtml}
          <p class="post-text">${formattedContent}</p>
          ${mediaHtml}
          ${videoHtml}
          ${docHtml}
          ${renderPollHtml(post.poll)}
        </div>
        <div class="post-actions">
          <button type="button"
                  class="post-action-btn js-react-btn${userReaction === 'like' ? ' is-active-like' : ''}"
                  data-reaction="like"
                  aria-pressed="${userReaction === 'like' ? 'true' : 'false'}"
                  aria-label="Like post">
            <i class="${userReaction === 'like' ? 'fa-solid' : 'fa-regular'} fa-thumbs-up"></i>
            <span class="js-like-count">${parseInt(post.likes_count, 10) || 0}</span>
            <span>Like</span>
          </button>
          <button type="button"
                  class="post-action-btn js-react-btn${userReaction === 'dislike' ? ' is-active-dislike' : ''}"
                  data-reaction="dislike"
                  aria-pressed="${userReaction === 'dislike' ? 'true' : 'false'}"
                  aria-label="Dislike post">
            <i class="${userReaction === 'dislike' ? 'fa-solid' : 'fa-regular'} fa-thumbs-down"></i>
            <span class="js-dislike-count">${parseInt(post.dislikes_count, 10) || 0}</span>
          </button>
          <button type="button"
                  class="post-action-btn js-comment-btn${allowComm ? '' : ' post-comments-disabled-pill'}"
                  aria-label="${allowComm ? 'View comments' : 'Comments disabled'}">
            <i class="${allowComm ? 'fa-regular fa-comment' : 'fa-solid fa-comment-slash'}"></i>
            <span class="js-comment-label">${allowComm ? ((parseInt(post.comments_count, 10) || 0) + ' Comments') : 'Comments off'}</span>
          </button>
          <button type="button"
                  class="post-action-btn js-external-share"
                  data-share-url="/community?group=${encodeURIComponent(post.community_id || 0)}&post=${encodeURIComponent(post.id)}"
                  data-share-title="${esc(shareTitle)}"
                  data-share-type="post"
                  data-share-id="${post.id}"
                  aria-label="Share post">
            <i class="fa-solid fa-share-nodes"></i>
            <span>Share</span>
          </button>
          <button type="button"
                  class="post-action-btn js-bookmark-btn${post.is_saved ? ' saved is-saved' : ''}"
                  data-item-type="post"
                  data-item-id="${post.id}"
                  aria-pressed="${post.is_saved ? 'true' : 'false'}"
                  aria-label="${post.is_saved ? 'Remove bookmark' : 'Save post'}"
                  title="${post.is_saved ? 'Saved' : 'Save'}">
            <i class="${post.is_saved ? 'fa-solid' : 'fa-regular'} fa-bookmark"></i>
            <span class="js-bookmark-label">${post.is_saved ? 'Saved' : 'Save'}</span>
          </button>
        </div>
      `;
      return article;
    }

    function syncDiscoverCard(gid, joined, membersCount) {
      if (!discoverGrid) return;
      const card = discoverGrid.querySelector(`.group-card[data-gid="${gid}"]`);
      if (!card) return;

      const btn = card.querySelector('.btn-join');
      if (btn) {
        btn.dataset.joined = joined ? '1' : '0';
        btn.classList.toggle('is-joined', joined);
        btn.innerHTML = joined
          ? '<i class="fa-solid fa-right-from-bracket"></i> Leave Group'
          : '<i class="fa-solid fa-user-plus"></i> Join Group';
      }

      if (typeof membersCount === 'number') {
        const numEl = card.querySelector('.group-member-num');
        if (numEl) numEl.textContent = String(membersCount);
      }
    }

    async function joinGroup(gid, triggerBtn) {
      if (triggerBtn) triggerBtn.disabled = true;
      try {
        const res = await fetch(`/api/groups/${gid}/join`, {
          method: 'POST',
          credentials: 'same-origin',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-CSRF-TOKEN': csrfToken,
          },
          body: `_csrf_token=${encodeURIComponent(csrfToken)}`,
        });
        const data = await res.json();
        if (!res.ok || !data.ok) {
          showToast(data.error || 'Could not join this group.', 'error');
          return;
        }

        syncDiscoverCard(gid, true, data.members_count);
        updateMyGroupsCounter(data.my_groups_count);

        // Instantly add this group's posts to the group feed
        if (groupFeedEl && Array.isArray(data.posts)) {
          // Iterate backwards so newest post ends up at the top when prepended
          for (let i = data.posts.length - 1; i >= 0; i--) {
            const p = data.posts[i];
            if (!groupFeedEl.querySelector(`article.post[data-post-id="${p.id}"]`)) {
              groupFeedEl.prepend(buildPostElement(p));
            }
          }
          syncFeedEmptyState();
        }

        await loadMyGroups();
        await loadInvitations();
      } catch (err) {
        console.warn('joinGroup error', err);
      } finally {
        if (triggerBtn) triggerBtn.disabled = false;
      }
    }

    async function leaveGroup(gid, triggerBtn) {
      if (triggerBtn) triggerBtn.disabled = true;
      try {
        const res = await fetch(`/api/groups/${gid}/leave`, {
          method: 'POST',
          credentials: 'same-origin',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-CSRF-TOKEN': csrfToken,
          },
          body: `_csrf_token=${encodeURIComponent(csrfToken)}`,
        });
        const data = await res.json();
        if (!res.ok || !data.ok) return;

        syncDiscoverCard(gid, false, data.members_count);
        updateMyGroupsCounter(data.my_groups_count);

        // Instantly remove all posts belonging to this group from the group feed
        if (groupFeedEl) {
          groupFeedEl.querySelectorAll(`article.post[data-community-id="${gid}"]`)
            .forEach(el => el.remove());
          syncFeedEmptyState();
        }

        await loadMyGroups();
      } catch (err) {
        console.warn('leaveGroup error', err);
      } finally {
        if (triggerBtn) triggerBtn.disabled = false;
      }
    }

    // ── Real-Time Poll Voting Delegation ───────────────────────────────
    if (groupFeedEl) {
      groupFeedEl.addEventListener('click', async (e) => {
        const voteBtn = e.target.closest('.js-poll-vote-btn');
        if (!voteBtn || voteBtn.disabled) return;
        const pollId = voteBtn.dataset.pollId;
        const optId  = voteBtn.dataset.optionId;
        const card   = voteBtn.closest('.js-poll-card');
        if (!pollId || !optId || !card) return;

        let pollExpired = false;
        card.querySelectorAll('.js-poll-vote-btn').forEach(b => b.disabled = true);
        try {
          const res = await fetch(`/api/polls/${pollId}/vote`, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ _csrf_token: csrfToken, option_id: Number(optId) }),
          });
          const data = await res.json();
          if (!res.ok || !data.ok || !data.poll) {
            showToast(data.error || 'Could not record vote.', 'error');
            return;
          }
          const p = data.poll;
          pollExpired = Boolean(p.is_expired);
          const showPct = p.has_voted || p.is_expired;
          const optsWrap = card.querySelector('.js-poll-options');
          if (optsWrap) {
            optsWrap.innerHTML = p.options.map(o => `
              <button type="button"
                      class="post-poll-opt js-poll-vote-btn${o.voted ? ' is-voted' : ''}"
                      data-poll-id="${p.id}"
                      data-option-id="${o.id}"
                      ${p.is_expired ? 'disabled' : ''}>
                <div class="post-poll-fill" style="width:${showPct ? o.percent : 0}%;"></div>
                <span>${o.voted ? '<i class="fa-solid fa-circle-check" style="color:var(--accent);margin-right:5px;"></i>' : ''}${esc(o.label)}</span>
                <span style="font-size:12px;color:var(--text-2);font-weight:700;">${showPct ? (o.percent + '%') : ''}</span>
              </button>
            `).join('');
          }
          const metaEl = card.querySelector('.js-poll-meta');
          if (metaEl) {
            metaEl.innerHTML = `<span>${p.total_votes} vote${p.total_votes === 1 ? '' : 's'}${p.allows_multiple ? ' &bull; Multiple choice' : ''}</span><span>${esc(p.ends_label)}</span>`;
          }
        } catch (err) {
          showToast('Could not record vote. Please try again.', 'error');
        } finally {
          if (!pollExpired) {
            card.querySelectorAll('.js-poll-vote-btn').forEach(b => b.disabled = false);
          }
        }
      });
    }

    // Wire Discover Join / Leave buttons via delegation
    if (discoverGrid) {
      discoverGrid.addEventListener('click', (e) => {
        const btn = e.target.closest('.btn-join[data-gid]');
        if (!btn) return;
        const gid = btn.dataset.gid;
        if (!gid) return;
        if (btn.dataset.joined === '1') {
          leaveGroup(gid, btn);
        } else {
          joinGroup(gid, btn);
        }
      });
    }

    // ── Load My Groups ─────────────────────────────────────────────────
    async function loadMyGroups() {
      try {
        const res  = await fetch('/api/groups/mine', { credentials: 'same-origin' });
        const data = await res.json();
        if (!myGroupsList) return;

        if (!Array.isArray(data)) {
          myGroupsList.innerHTML = '<p style="color:var(--text-3);font-size:.88rem;padding:.75rem .5rem;">Could not load groups.</p>';
          return;
        }

        updateMyGroupsCounter(data.length);

        if (data.length === 0) {
          myGroupsList.innerHTML = '<p style="color:var(--text-3);font-size:.88rem;padding:.75rem .5rem;">You have not joined any groups yet. Browse <a href="#discover" class="js-go-discover" style="color:var(--accent);font-weight:600;">Discover</a> or <a href="/community/create" style="color:var(--accent);font-weight:600;">create a group</a>!</p>';
          const goDiscover = myGroupsList.querySelector('.js-go-discover');
          if (goDiscover) {
            goDiscover.addEventListener('click', (ev) => {
              ev.preventDefault();
              document.querySelector('.community-sidebar .tab-nav[data-tab="discover"]')?.click();
            });
          }
          return;
        }

        const colors = ['#2b7a78','#e07a5f','#36a036','#6d597a','#e27d60','#1a6b8a'];
        myGroupsList.innerHTML = data.map((g, i) => `
          <div class="my-group-item" style="display:flex;align-items:center;gap:.75rem;padding:.75rem .9rem;border-radius:var(--r-lg);" data-gid="${g.id}">
            <div class="my-group-icon" style="background-color:${colors[i % colors.length]};width:42px;height:42px;border-radius:var(--r-md);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1rem;flex-shrink:0;">
              <i class="fa-solid fa-users"></i>
            </div>
            <div class="my-group-info" style="flex:1;min-width:0;">
              <h4 style="font-size:.9rem;font-weight:600;margin:0 0 .15rem;color:var(--text-1);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${esc(g.name)}</h4>
              <p style="font-size:.75rem;color:var(--text-3);margin:0;">
                <span class="role-pill ${g.role || 'member'}">${cap(g.role || 'member')}</span>
                &bull; ${parseInt(g.members_count, 10) || 1} members
              </p>
            </div>
            <div style="display:flex;align-items:center;gap:.5rem;flex-shrink:0;">
              <button type="button" class="btn-open-group" data-gid="${g.id}" style="font-size:.78rem;padding:.4rem .85rem;">Visit Group</button>
              <button type="button" class="btn-leave-group" data-leave-gid="${g.id}">Leave Group</button>
            </div>
          </div>
        `).join('');

        myGroupsList.querySelectorAll('.my-group-item[data-gid]').forEach(el => {
          el.addEventListener('click', e => {
            if (e.target.closest('[data-leave-gid]')) return;
            const gid = e.currentTarget.dataset.gid;
            if (gid) openGroup(gid);
          });
        });

        myGroupsList.querySelectorAll('[data-leave-gid]').forEach(btn => {
          btn.addEventListener('click', e => {
            e.stopPropagation();
            const gid = btn.getAttribute('data-leave-gid');
            if (gid) leaveGroup(gid, btn);
          });
        });
      } catch (err) {
        console.warn('loadMyGroups error', err);
        if (myGroupsList) myGroupsList.innerHTML = '<p style="color:var(--text-3);font-size:.88rem;padding:.75rem .5rem;">Could not load groups.</p>';
      }
    }

    // ── Open Group Pane ────────────────────────────────────────────────
    function closeGroupPane() {
      overlay.style.display = 'none';
      overlay.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
      clearTimers();
      closeInviteModal();
      currentGroupId = null;
      currentIsAdmin = false;
      applyMuteState(false);
      if (openInviteBtn) openInviteBtn.style.display = 'none';
      if (bannedSection) bannedSection.style.display = 'none';
    }

    async function openGroup(gid) {
      currentGroupId = gid;
      currentIsAdmin = false;
      lastMessageId  = 0;

      overlay.style.display = 'block';
      overlay.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
      overlay.scrollTop = 0;

      panelName.textContent  = 'Loading…';
      panelCat.textContent   = '';
      panelDesc.textContent  = '';
      panelCount.textContent = '';
      if (openInviteBtn) openInviteBtn.style.display = 'none';
      if (bannedSection) bannedSection.style.display = 'none';
      applyMuteState(false);
      membersList.innerHTML  = '<div class="members-loading"><i class="fa-solid fa-spinner fa-spin"></i></div>';
      chatMessages.innerHTML = '<div class="chat-empty"><i class="fa-solid fa-spinner fa-spin"></i> Loading…</div>';

      // Group info
      try {
        const r = await fetch(`/api/groups/${gid}`, { credentials: 'same-origin' });
        const g = await r.json();
        if (r.status === 403 && g.banned) {
          handleBannedKickout(gid, g.error);
          return;
        }
        panelName.textContent  = g.name        || 'Group';
        panelCat.textContent   = g.category    || '';
        panelDesc.textContent  = g.description || '';
        panelCount.textContent = (g.members_count || 0) + ' members';
        currentIsAdmin = Boolean(g.is_admin);
        if (openInviteBtn) openInviteBtn.style.display = currentIsAdmin ? 'inline-flex' : 'none';
        applyMuteState(Boolean(g.is_muted));
      } catch(e) {}

      await loadMembers(gid);
      if (currentGroupId !== gid) return;
      await loadMessages(gid, true);
      if (currentGroupId !== gid) return;

      clearTimers();
      pollTimer   = setInterval(() => loadMessages(gid, false), 2000);
      memberTimer = setInterval(() => loadMembers(gid), 5000);
      heartTimer  = setInterval(heartbeat, 25000);
      heartbeat();
    }

    function clearTimers() {
      clearInterval(pollTimer);
      clearInterval(memberTimer);
      clearInterval(heartTimer);
    }

    // ── Close pane ─────────────────────────────────────────────────────
    closeBtn.addEventListener('click', closeGroupPane);
    document.addEventListener('keydown', e => {
      if (e.key === 'Escape') {
        if (inviteModalOverlay && !inviteModalOverlay.hidden) {
          closeInviteModal();
          return;
        }
        if (overlay.style.display !== 'none') closeGroupPane();
      }
    });

    // ── Members + Moderation (Mute / Ban / Unban) ──────────────────────
    async function loadMembers(gid) {
      try {
        const r    = await fetch(`/api/groups/${gid}/members`, { credentials: 'same-origin' });
        const data = await r.json();
        if (r.status === 403 && data.banned) {
          if (currentGroupId == gid) handleBannedKickout(gid, data.error);
          return;
        }

        const members = Array.isArray(data) ? data : (data.members || []);
        const banned  = Array.isArray(data.banned_users) ? data.banned_users : [];
        if (typeof data.is_admin === 'boolean') {
          currentIsAdmin = data.is_admin;
          if (openInviteBtn) openInviteBtn.style.display = currentIsAdmin ? 'inline-flex' : 'none';
        }

        membersList.innerHTML = members.length === 0
          ? '<p style="color:var(--text-3);font-size:.85rem;text-align:center;padding:1rem;">No members yet.</p>'
          : members.map(m => {
              const canModerate = currentIsAdmin && m.id != meId && m.role !== 'admin';
              return `
                <div class="member-row" data-uid="${m.id}">
                  <div class="member-avatar">
                    <div class="member-initials">${esc(m.initials)}</div>
                    <span class="member-online-dot ${m.is_online ? 'online' : 'offline'}" title="${m.is_online ? 'Online' : 'Offline'}"></span>
                  </div>
                  <div class="member-info">
                    <div class="member-name">${esc(m.name)}</div>
                  </div>
                  ${m.is_muted ? '<span class="muted-badge">Muted</span>' : ''}
                  <span class="role-pill ${m.role}">${cap(m.role)}</span>
                  ${canModerate ? `
                    <div class="member-actions">
                      <button type="button" class="btn-mod btn-mute${m.is_muted ? ' is-muted' : ''}" data-action="${m.is_muted ? 'unmute' : 'mute'}" data-uid="${m.id}">
                        <i class="fa-solid ${m.is_muted ? 'fa-volume-high' : 'fa-volume-xmark'}"></i>
                        ${m.is_muted ? 'Unmute' : 'Mute'}
                      </button>
                      <button type="button" class="btn-mod btn-ban" data-action="ban" data-uid="${m.id}">
                        <i class="fa-solid fa-ban"></i> Ban
                      </button>
                    </div>
                  ` : ''}
                </div>
              `;
            }).join('');

        if (bannedSection && bannedList) {
          if (currentIsAdmin && banned.length > 0) {
            bannedSection.style.display = 'block';
            bannedList.innerHTML = banned.map(b => `
              <div class="member-row" style="padding:.4rem .25rem;">
                <div class="member-avatar" style="width:30px;height:30px;">
                  <div class="member-initials" style="width:30px;height:30px;font-size:.68rem;">${esc(b.initials)}</div>
                </div>
                <div class="member-info">
                  <div class="member-name" style="font-size:.82rem;">${esc(b.name)}</div>
                </div>
                <button type="button" class="btn-mod btn-unban" data-action="unban" data-uid="${b.id}">
                  <i class="fa-solid fa-rotate-left"></i> Unban
                </button>
              </div>
            `).join('');
          } else {
            bannedSection.style.display = 'none';
            bannedList.innerHTML = '';
          }
        }
      } catch(e) {}
    }

    async function handleModAction(action, targetUid, btn) {
      if (!currentGroupId || !targetUid) return;
      if (btn) btn.disabled = true;
      try {
        const r = await fetch(`/api/groups/${currentGroupId}/members/${targetUid}/${action}`, {
          method: 'POST',
          credentials: 'same-origin',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-CSRF-TOKEN': csrfToken,
          },
          body: `_csrf_token=${encodeURIComponent(csrfToken)}`,
        });
        const data = await r.json();
        if (!r.ok || !data.ok) {
          showToast(data.error || 'Action failed.', 'error');
          return;
        }
        if (action === 'ban' && typeof data.members_count === 'number') {
          panelCount.textContent = `${data.members_count} members`;
          syncDiscoverCard(currentGroupId, true, data.members_count);
        }
        await loadMembers(currentGroupId);
      } catch (e) {
        showToast('Network error performing action.', 'error');
      } finally {
        if (btn) btn.disabled = false;
      }
    }

    if (membersList) {
      membersList.addEventListener('click', (e) => {
        const btn = e.target.closest('.btn-mod[data-action][data-uid]');
        if (!btn) return;
        handleModAction(btn.dataset.action, btn.dataset.uid, btn);
      });
    }
    if (bannedList) {
      bannedList.addEventListener('click', (e) => {
        const btn = e.target.closest('.btn-mod[data-action][data-uid]');
        if (!btn) return;
        handleModAction(btn.dataset.action, btn.dataset.uid, btn);
      });
    }

    // ── Messages (with real-time mute & ban status) ────────────────────
    function isNearBottom() {
      const el = chatMessages;
      return el.scrollHeight - el.scrollTop - el.clientHeight < 80;
    }

    async function loadMessages(gid, full) {
      try {
        const url  = full
          ? `/api/groups/${gid}/messages`
          : `/api/groups/${gid}/messages?since=${lastMessageId}`;
        const r    = await fetch(url, { credentials: 'same-origin' });
        const data = await r.json();

        if (r.status === 403 && data.banned) {
          if (currentGroupId == gid) handleBannedKickout(gid, data.error);
          return;
        }

        if (typeof data.is_muted === 'boolean') {
          applyMuteState(data.is_muted);
        }

        const msgs = Array.isArray(data) ? data : (data.messages || []);
        if (msgs.length === 0) return;

        const bottom = isNearBottom();
        if (full) chatMessages.innerHTML = '';
        const empty = chatMessages.querySelector('.chat-empty');
        if (empty) empty.remove();

        msgs.forEach(msg => {
          if (msg.id > lastMessageId) lastMessageId = msg.id;
          const mine = msg.user_id == meId;
          const wrap = document.createElement('div');
          wrap.className = 'chat-bubble-wrap' + (mine ? ' mine' : '');
          wrap.innerHTML = `
            <div class="chat-bubble-avatar">${esc(msg.initials)}</div>
            <div class="chat-bubble-col${mine ? ' mine' : ''}">
              ${!mine ? `<div class="chat-name">${esc(msg.name)}</div>` : ''}
              <div class="chat-bubble${mine ? ' mine' : ''}">${esc(msg.message)}</div>
              <div class="chat-bubble-time">${esc(msg.time_ago)}</div>
            </div>
          `;
          chatMessages.appendChild(wrap);
        });

        if (full || bottom) chatMessages.scrollTop = chatMessages.scrollHeight;
      } catch(e) {}
    }

    // ── Send message ───────────────────────────────────────────────────
    async function doSend() {
      if (currentIsMuted) return;
      const text = chatInput.value.trim();
      if (!text || !currentGroupId) return;
      chatInput.value  = '';
      sendBtn.disabled = true;
      try {
        const r = await fetch(`/api/groups/${currentGroupId}/messages`, {
          method: 'POST',
          credentials: 'same-origin',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-CSRF-TOKEN': csrfToken,
          },
          body: `message=${encodeURIComponent(text)}&_csrf_token=${encodeURIComponent(csrfToken)}`,
        });
        const msg = await r.json();
        if (r.status === 403) {
          if (msg.banned) {
            handleBannedKickout(currentGroupId, msg.error);
            return;
          }
          if (msg.is_muted) {
            applyMuteState(true);
            showToast(msg.error || 'You are muted in this group.', 'error');
            return;
          }
        }
        if (msg.id) {
          if (msg.id > lastMessageId) lastMessageId = msg.id;
          const empty = chatMessages.querySelector('.chat-empty');
          if (empty) empty.remove();
          const wrap = document.createElement('div');
          wrap.className = 'chat-bubble-wrap mine';
          wrap.innerHTML = `
            <div class="chat-bubble-avatar">${esc(msg.initials)}</div>
            <div class="chat-bubble-col mine">
              <div class="chat-bubble mine">${esc(msg.message)}</div>
              <div class="chat-bubble-time">${esc(msg.time_ago)}</div>
            </div>
          `;
          chatMessages.appendChild(wrap);
          chatMessages.scrollTop = chatMessages.scrollHeight;
        }
      } catch(e) {}
      if (!currentIsMuted) {
        sendBtn.disabled = false;
        chatInput.focus();
      }
    }

    sendBtn.addEventListener('click', doSend);
    chatInput.addEventListener('keydown', e => {
      if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); doSend(); }
    });

    // ── Invite Users Overlay ───────────────────────────────────────────
    function openInviteModal() {
      if (!inviteModalOverlay || !currentGroupId) return;
      if (inviteModalTitle) inviteModalTitle.textContent = `Invite Users to ${panelName.textContent || 'Group'}`;
      if (inviteUserSearch) inviteUserSearch.value = '';
      inviteModalOverlay.hidden = false;
      loadInviteCandidates('');
      setTimeout(() => inviteUserSearch?.focus(), 40);
    }

    function closeInviteModal() {
      if (!inviteModalOverlay) return;
      inviteModalOverlay.hidden = true;
    }

    async function loadInviteCandidates(q) {
      if (!inviteCandidatesList || !currentGroupId) return;
      inviteCandidatesList.innerHTML = '<div class="members-loading"><i class="fa-solid fa-spinner fa-spin"></i></div>';
      try {
        const r = await fetch(`/api/groups/${currentGroupId}/invite-candidates?q=${encodeURIComponent(q || '')}`, {
          credentials: 'same-origin'
        });
        const users = await r.json();
        if (!Array.isArray(users) || users.length === 0) {
          inviteCandidatesList.innerHTML = '<p style="text-align:center;color:var(--text-3);font-size:.88rem;padding:1.25rem;">No matching users found.</p>';
          return;
        }

        inviteCandidatesList.innerHTML = users.map(u => {
          let btnHtml = `<button type="button" class="btn-send-invite" data-invite-uid="${u.id}"><i class="fa-solid fa-paper-plane"></i> Invite</button>`;
          if (u.is_member) {
            btnHtml = `<button type="button" class="btn-send-invite" disabled>Member</button>`;
          } else if (u.is_banned) {
            btnHtml = `<button type="button" class="btn-send-invite" disabled>Banned</button>`;
          } else if (u.is_invited) {
            btnHtml = `<button type="button" class="btn-send-invite" disabled>Invited</button>`;
          }
          return `
            <div class="invite-user-row">
              <div class="member-avatar" style="width:36px;height:36px;">
                <div class="member-initials" style="width:36px;height:36px;">${esc(u.initials)}</div>
              </div>
              <div class="invite-user-info">
                <div class="invite-user-name">${esc(u.name)}</div>
                ${u.handle ? `<div class="invite-user-handle">@${esc(u.handle)}</div>` : ''}
              </div>
              ${btnHtml}
            </div>
          `;
        }).join('');
      } catch (e) {
        inviteCandidatesList.innerHTML = '<p style="text-align:center;color:var(--text-3);font-size:.88rem;padding:1.25rem;">Could not load users.</p>';
      }
    }

    if (openInviteBtn) openInviteBtn.addEventListener('click', openInviteModal);
    if (closeInviteModalBtn) closeInviteModalBtn.addEventListener('click', closeInviteModal);
    if (inviteModalOverlay) {
      inviteModalOverlay.addEventListener('click', (e) => {
        if (e.target === inviteModalOverlay) closeInviteModal();
      });
    }
    if (inviteUserSearch) {
      inviteUserSearch.addEventListener('input', () => {
        clearTimeout(inviteSearchTimer);
        inviteSearchTimer = setTimeout(() => {
          loadInviteCandidates(inviteUserSearch.value.trim());
        }, 180);
      });
    }
    if (inviteCandidatesList) {
      inviteCandidatesList.addEventListener('click', async (e) => {
        const btn = e.target.closest('.btn-send-invite[data-invite-uid]');
        if (!btn || !currentGroupId) return;
        const uid = btn.getAttribute('data-invite-uid');
        btn.disabled = true;
        btn.textContent = 'Sending…';
        try {
          const r = await fetch(`/api/groups/${currentGroupId}/invite`, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
              'Content-Type': 'application/x-www-form-urlencoded',
              'X-CSRF-TOKEN': csrfToken,
            },
            body: `user_id=${encodeURIComponent(uid)}&_csrf_token=${encodeURIComponent(csrfToken)}`,
          });
          const data = await r.json();
          if (r.ok && data.ok) {
            btn.textContent = 'Invited';
            showToast('Invitation sent!', 'success');
          } else {
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Invite';
            showToast(data.error || 'Could not send invitation.', 'error');
          }
        } catch (err) {
          btn.disabled = false;
          btn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Invite';
        }
      });
    }

    // ── Real-Time Invitations Tab ─────────────────────────────────────
    async function loadInvitations() {
      if (!invitationsListEl) return;
      try {
        const r = await fetch('/api/invitations', { credentials: 'same-origin' });
        const data = await r.json();
        if (!Array.isArray(data)) return;

        updateInvitationsCounter(data.length);

        if (data.length === 0) {
          invitationsListEl.innerHTML = `
            <div class="discover-empty" style="min-height:28vh;">
              <i class="fa-solid fa-envelope-open"></i>
              <p>No pending invitations</p>
              <p style="font-size:.9rem;color:var(--text-3);">When a group admin invites you, the invitation will appear here in real time.</p>
            </div>
          `;
          return;
        }

        const colors = ['#6d597a','#e27d60','#2b7a78','#36a036','#1a6b8a'];
        invitationsListEl.innerHTML = data.map((inv, idx) => `
          <div class="invitation-card" data-invite-id="${inv.id}">
            <div class="invitation-avatar" style="background-color: ${colors[idx % colors.length]}">
              <i class="fa-solid fa-users"></i>
            </div>
            <div class="invitation-body">
              <div class="invitation-header">
                <h4>${esc(inv.group_name)}</h4>
                <span class="invitation-time">${esc(inv.time_ago)}</span>
              </div>
              <p class="invitation-text">
                <strong>${esc(inv.inviter_name)}</strong> invited you to join this group.
              </p>
              <p class="invitation-desc">${esc(inv.description)}</p>
              <p class="invitation-members">
                <i class="fa-solid fa-user-group"></i> ${parseInt(inv.members_count, 10) || 1} members
              </p>
              <div class="invitation-actions">
                <button type="button" class="btn-accept" data-accept-id="${inv.id}">
                  <i class="fa-solid fa-check"></i> Accept Invitation
                </button>
                <button type="button" class="btn-decline" data-decline-id="${inv.id}">Decline</button>
              </div>
            </div>
          </div>
        `).join('');
      } catch (e) {}
    }

    if (invitationsListEl) {
      invitationsListEl.addEventListener('click', async (e) => {
        const acceptBtn  = e.target.closest('[data-accept-id]');
        const declineBtn = e.target.closest('[data-decline-id]');

        if (acceptBtn) {
          const invId = acceptBtn.getAttribute('data-accept-id');
          acceptBtn.disabled = true;
          try {
            const r = await fetch(`/api/invitations/${invId}/accept`, {
              method: 'POST',
              credentials: 'same-origin',
              headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-CSRF-TOKEN': csrfToken,
              },
              body: `_csrf_token=${encodeURIComponent(csrfToken)}`,
            });
            const data = await r.json();
            if (!r.ok || !data.ok) {
              showToast(data.error || 'Could not accept invitation.', 'error');
              acceptBtn.disabled = false;
              return;
            }

            syncDiscoverCard(data.community_id, true, data.members_count);
            updateMyGroupsCounter(data.my_groups_count);

            if (groupFeedEl && Array.isArray(data.posts)) {
              for (let i = data.posts.length - 1; i >= 0; i--) {
                const p = data.posts[i];
                if (!groupFeedEl.querySelector(`article.post[data-post-id="${p.id}"]`)) {
                  groupFeedEl.prepend(buildPostElement(p));
                }
              }
              syncFeedEmptyState();
            }

            showToast('Joined group!', 'success');
            await loadMyGroups();
            await loadInvitations();
          } catch (err) {
            acceptBtn.disabled = false;
          }
        } else if (declineBtn) {
          const invId = declineBtn.getAttribute('data-decline-id');
          declineBtn.disabled = true;
          try {
            const r = await fetch(`/api/invitations/${invId}/decline`, {
              method: 'POST',
              credentials: 'same-origin',
              headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-CSRF-TOKEN': csrfToken,
              },
              body: `_csrf_token=${encodeURIComponent(csrfToken)}`,
            });
            if (r.ok) {
              await loadInvitations();
            } else {
              declineBtn.disabled = false;
            }
          } catch (err) {
            declineBtn.disabled = false;
          }
        }
      });
    }

    // ── Heartbeat ──────────────────────────────────────────────────────
    async function heartbeat() {
      try {
        await fetch('/api/groups/heartbeat', {
          method: 'POST',
          credentials: 'same-origin',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-CSRF-TOKEN': csrfToken,
          },
          body: `_csrf_token=${encodeURIComponent(csrfToken)}`,
        });
      } catch(e) {}
    }

    // ── Boot ───────────────────────────────────────────────────────────
    loadMyGroups();
    loadInvitations();
    setInterval(loadInvitations, 3000);

    // ── Community Feed Post Interactions (Like, Dislike, Comment, Pin, Report, Menu) ──
    const commentsOverlay  = document.getElementById('commentsDrawerOverlay');
    const closeCommentsBtn = document.getElementById('closeCommentsDrawerBtn');
    const drawerPostPrev   = document.getElementById('drawerPostPreview');
    const commentsList     = document.getElementById('commentsList');
    const commentsHeading  = document.getElementById('commentsHeading');
    const commentForm      = document.getElementById('commentComposerForm');
    const commentInput     = document.getElementById('commentInput');
    const commentSubmit    = document.getElementById('commentSubmitBtn');
    const commentError     = document.getElementById('commentErrorText');
    const replyingBanner   = document.getElementById('replyingBanner');
    const replyingText     = document.getElementById('replyingText');
    const cancelReplyBtn   = document.getElementById('cancelReplyBtn');

    const reportOverlay    = document.getElementById('reportModalOverlay');
    const closeReportBtn   = document.getElementById('closeReportModalBtn');
    const cancelReportBtn  = document.getElementById('cancelReportBtn');
    const reportForm       = document.getElementById('reportPostForm');
    const reportDetails    = document.getElementById('reportDetailsInput');
    const submitReportBtn  = document.getElementById('submitReportBtn');

    const editPostOverlay    = document.getElementById('editPostModalOverlay');
    const closeEditPostBtn   = document.getElementById('closeEditPostModalBtn');
    const cancelEditPostBtn  = document.getElementById('cancelEditPostBtn');
    const editPostForm       = document.getElementById('editPostForm');
    const editPostTitleInp   = document.getElementById('editPostTitleInput');
    const editPostContentInp = document.getElementById('editPostContentInput');
    const saveEditPostBtn    = document.getElementById('saveEditPostBtn');

    let activeCommentsPostId = null;
    let activeReplyParentId  = null;
    let currentCommentsData  = [];
    let activeReportPostId   = null;
    let activeEditPostId     = null;
    let lastFocusedTrigger   = null;
    const reactInFlight      = new Set();

    function clearReplyTarget() {
      activeReplyParentId = null;
      if (replyingBanner) replyingBanner.hidden = true;
      if (commentInput) commentInput.placeholder = 'Write a comment...';
    }
    cancelReplyBtn?.addEventListener('click', clearReplyTarget);

    function closeAllPostMenus(exceptMenu = null) {
      document.querySelectorAll('.post-menu.open').forEach(menu => {
        if (menu !== exceptMenu) {
          menu.classList.remove('open');
          const btn = menu.querySelector('.post-menu-btn');
          if (btn) btn.setAttribute('aria-expanded', 'false');
        }
      });
    }

    function getPostCard(postId) {
      return groupFeedEl ? groupFeedEl.querySelector(`article.post[data-post-id="${postId}"]`) : null;
    }

    function applyReactionToContainer(container, reaction, likes, dislikes) {
      if (!container) return;
      const likeBtn = container.querySelector('.js-react-btn[data-reaction="like"]');
      const dislikeBtn = container.querySelector('.js-react-btn[data-reaction="dislike"]');

      if (likeBtn) {
        const active = reaction === 'like';
        likeBtn.classList.toggle('is-active-like', active);
        likeBtn.setAttribute('aria-pressed', active ? 'true' : 'false');
        const icon = likeBtn.querySelector('i');
        if (icon) {
          icon.classList.toggle('fa-solid', active);
          icon.classList.toggle('fa-regular', !active);
        }
        const cnt = likeBtn.querySelector('.js-like-count');
        if (cnt) cnt.textContent = String(Math.max(0, likes));
      }

      if (dislikeBtn) {
        const active = reaction === 'dislike';
        dislikeBtn.classList.toggle('is-active-dislike', active);
        dislikeBtn.setAttribute('aria-pressed', active ? 'true' : 'false');
        const icon = dislikeBtn.querySelector('i');
        if (icon) {
          icon.classList.toggle('fa-solid', active);
          icon.classList.toggle('fa-regular', !active);
        }
        const cnt = dislikeBtn.querySelector('.js-dislike-count');
        if (cnt) cnt.textContent = String(Math.max(0, dislikes));
      }
    }

    function computeNextReactionState(prevReaction, clicked, likes, dislikes) {
      let nextReaction = clicked;
      let nextLikes = likes;
      let nextDislikes = dislikes;

      if (prevReaction === clicked) {
        nextReaction = null;
        if (clicked === 'like') nextLikes = Math.max(0, nextLikes - 1);
        else nextDislikes = Math.max(0, nextDislikes - 1);
      } else if (prevReaction === 'like' && clicked === 'dislike') {
        nextLikes = Math.max(0, nextLikes - 1);
        nextDislikes += 1;
      } else if (prevReaction === 'dislike' && clicked === 'like') {
        nextDislikes = Math.max(0, nextDislikes - 1);
        nextLikes += 1;
      } else {
        if (clicked === 'like') nextLikes += 1;
        else nextDislikes += 1;
      }
      return { nextReaction, nextLikes, nextDislikes };
    }

    async function handleReaction(postId, clickedReaction) {
      const pid = String(postId);
      if (reactInFlight.has(pid)) return;
      const card = getPostCard(pid);
      if (!card) return;

      const prevReaction = card.dataset.reaction || null;
      const prevLikes    = parseInt(card.querySelector('.js-like-count')?.textContent || '0', 10) || 0;
      const prevDislikes = parseInt(card.querySelector('.js-dislike-count')?.textContent || '0', 10) || 0;

      const { nextReaction, nextLikes, nextDislikes } = computeNextReactionState(
        prevReaction || null, clickedReaction, prevLikes, prevDislikes
      );

      card.dataset.reaction = nextReaction || '';
      applyReactionToContainer(card, nextReaction, nextLikes, nextDislikes);
      if (activeCommentsPostId == pid) {
        applyReactionToContainer(drawerPostPrev, nextReaction, nextLikes, nextDislikes);
      }

      reactInFlight.add(pid);
      try {
        const res = await fetch(`/api/posts/${pid}/react`, {
          method: 'POST',
          credentials: 'same-origin',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-CSRF-TOKEN': csrfToken,
          },
          body: `reaction=${encodeURIComponent(clickedReaction)}&_csrf_token=${encodeURIComponent(csrfToken)}`,
        });
        const data = await res.json();
        if (!res.ok || !data.ok) {
          throw new Error(data.error || 'Reaction failed');
        }
        card.dataset.reaction = data.user_reaction || '';
        applyReactionToContainer(card, data.user_reaction, data.likes_count, data.dislikes_count);
        if (activeCommentsPostId == pid) {
          applyReactionToContainer(drawerPostPrev, data.user_reaction, data.likes_count, data.dislikes_count);
        }
      } catch (err) {
        card.dataset.reaction = prevReaction || '';
        applyReactionToContainer(card, prevReaction, prevLikes, prevDislikes);
        if (activeCommentsPostId == pid) {
          applyReactionToContainer(drawerPostPrev, prevReaction, prevLikes, prevDislikes);
        }
        showToast(err.message || 'Could not save reaction. Please try again.', 'error');
      } finally {
        reactInFlight.delete(pid);
      }
    }

    function sortFeedCards() {
      if (!groupFeedEl) return;
      const cards = Array.from(groupFeedEl.querySelectorAll('article.post'));
      cards.sort((a, b) => {
        const pinA = a.dataset.pinned === '1' ? 1 : 0;
        const pinB = b.dataset.pinned === '1' ? 1 : 0;
        if (pinA !== pinB) return pinB - pinA;
        return (parseInt(a.dataset.order || '0', 10)) - (parseInt(b.dataset.order || '0', 10));
      });
      cards.forEach(c => groupFeedEl.appendChild(c));
      if (groupFeedEmpty) groupFeedEl.appendChild(groupFeedEmpty);
    }

    function applyPinState(card, pinned) {
      if (!card) return;
      card.dataset.pinned = pinned ? '1' : '0';
      card.classList.toggle('is-pinned', pinned);
      const badge = card.querySelector('.post-pinned-badge');
      if (badge) badge.hidden = !pinned;
      const pinBtnSpan = card.querySelector('.js-pin-btn span');
      if (pinBtnSpan) pinBtnSpan.textContent = pinned ? 'Unpin post' : 'Pin post';
      sortFeedCards();
    }

    async function handlePinToggle(postId) {
      const card = getPostCard(postId);
      if (!card) return;
      const prevPinned = card.dataset.pinned === '1';
      applyPinState(card, !prevPinned);

      try {
        const res = await fetch(`/api/posts/${postId}/pin`, {
          method: 'POST',
          credentials: 'same-origin',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-CSRF-TOKEN': csrfToken,
          },
          body: `_csrf_token=${encodeURIComponent(csrfToken)}`,
        });
        const data = await res.json();
        if (!res.ok || !data.ok) {
          throw new Error(data.error || 'Could not update pin state.');
        }
        applyPinState(card, Boolean(data.pinned));
        showToast(data.pinned ? 'Post pinned to top of feed.' : 'Post unpinned.', 'success');
      } catch (err) {
        applyPinState(card, prevPinned);
        showToast(err.message || 'Could not update pin state.', 'error');
      }
    }

    function updateCommentCountUI(postId, count) {
      const card = getPostCard(postId);
      if (card) {
        const lbl = card.querySelector('.js-comment-label');
        if (lbl) lbl.textContent = `${count} Comment${count === 1 ? '' : 's'}`;
      }
      if (activeCommentsPostId == postId) {
        const stat = drawerPostPrev?.querySelector('.js-drawer-comment-stat');
        if (stat) stat.textContent = `${count} Comment${count === 1 ? '' : 's'}`;
        if (commentsHeading) commentsHeading.textContent = `Comments (${count})`;
      }
    }

    function renderSingleCommentHtml(c, isReply = false) {
      const verifiedIcon = c.author_verified ? ' <i class="fa-solid fa-circle-check" style="color:#0ea5e9;font-size:11px;" title="Verified Neighbor"></i>' : '';
      return `
        <div class="comment-item" data-comment-id="${c.id}">
          <div class="comment-avatar" style="${isReply ? 'width:28px;height:28px;font-size:10.5px;' : ''}">${esc(c.initials || 'U')}</div>
          <div class="comment-bubble" style="flex:1;min-width:0;">
            <div class="comment-meta-row">
              <span class="comment-author">${esc(c.author_name || 'Community Member')}${verifiedIcon}</span>
              <span class="comment-time">${esc(c.time_ago || '')}${c.is_edited ? ' &bull; edited' : ''}</span>
            </div>
            <p class="comment-body" id="comment-body-${c.id}">${esc(c.content || '').replace(/\r?\n/g, '<br>')}</p>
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
          (children.length > 0 ? `<div class="comment-replies">${children.map(ch => renderSingleCommentHtml(ch, true)).join('')}</div>` : '') +
        `</div>`;
      }).join('');
    }

    async function openCommentsDrawer(postId, triggerEl) {
      if (!commentsOverlay) return;
      lastFocusedTrigger = triggerEl || document.activeElement;
      activeCommentsPostId = String(postId);
      clearReplyTarget();

      commentsOverlay.hidden = false;
      document.body.style.overflow = 'hidden';
      if (commentError) commentError.hidden = true;

      drawerPostPrev.innerHTML = '<div class="comments-state"><i class="fa-solid fa-spinner fa-spin"></i> Loading post…</div>';
      commentsList.innerHTML = '<div class="comments-state"><i class="fa-solid fa-spinner fa-spin"></i> Loading comments…</div>';

      setTimeout(() => closeCommentsBtn?.focus(), 40);

      try {
        const res = await fetch(`/api/posts/${postId}/comments`, { credentials: 'same-origin' });
        const data = await res.json();
        if (!res.ok || !data.post) {
          throw new Error(data.error || 'Could not load comments.');
        }

        const p = data.post;
        const cardEl = getPostCard(p.id);
        const isDrawerSaved = Boolean(cardEl && cardEl.querySelector('.js-bookmark-btn.is-saved'));
        const metaParts = [];
        if (p.community_label && p.community_label !== 'No community set') metaParts.push(p.community_label);
        if (p.created_label) metaParts.push(p.created_label);

        drawerPostPrev.innerHTML = `
          <div class="post-user-info">
            <div class="post-profile">
              <p class="profile-initials">${esc(p.initials || 'U')}</p>
            </div>
            <div class="post-info">
              <p class="name">
                ${esc(p.author_name || 'Community Member')}
                ${p.author_handle ? `<span class="post-handle-inline">@${esc(String(p.author_handle).replace(/^@+/, ''))}</span>` : ''}
              </p>
              <p class="post-meta">${esc(metaParts.join(' • '))}</p>
            </div>
          </div>
          ${p.title ? `<h3 class="post-card-title" style="margin-top:10px;">${esc(p.title)}</h3>` : ''}
          <p class="post-text">${esc(p.content || '').replace(/\r?\n/g, '<br>')}</p>
          ${p.media_url ? `<div class="post-image" style="margin:10px 0 0;width:100%;"><img src="${esc(p.media_url)}" alt="Post image" /></div>` : ''}
          ${p.video_url ? `<div class="post-video" style="margin:10px 0 0;width:100%;border-radius:var(--r-md);"><video src="${esc(p.video_url)}" controls preload="metadata" playsinline></video></div>` : ''}
          ${p.document_url ? `<a class="post-doc-link" href="${esc(p.document_url)}" target="_blank" rel="noopener noreferrer" download><div class="post-doc-info"><div class="post-doc-icon"><i class="fa-solid fa-file-lines"></i></div><div style="min-width:0;"><div class="post-doc-name">${esc(p.document_name || 'Document')}</div><div class="post-doc-sub">Click to view or download</div></div></div><i class="fa-solid fa-download" style="color:var(--accent);"></i></a>` : ''}
          <div class="drawer-engagement-row">
            <button type="button"
                    class="post-action-btn js-react-btn${p.user_reaction === 'like' ? ' is-active-like' : ''}"
                    data-reaction="like"
                    aria-pressed="${p.user_reaction === 'like' ? 'true' : 'false'}"
                    aria-label="Like post">
              <i class="${p.user_reaction === 'like' ? 'fa-solid' : 'fa-regular'} fa-thumbs-up"></i>
              <span class="js-like-count">${p.likes_count}</span>
            </button>
            <button type="button"
                    class="post-action-btn js-react-btn${p.user_reaction === 'dislike' ? ' is-active-dislike' : ''}"
                    data-reaction="dislike"
                    aria-pressed="${p.user_reaction === 'dislike' ? 'true' : 'false'}"
                    aria-label="Dislike post">
              <i class="${p.user_reaction === 'dislike' ? 'fa-solid' : 'fa-regular'} fa-thumbs-down"></i>
              <span class="js-dislike-count">${p.dislikes_count}</span>
            </button>
            <button type="button"
                    class="post-action-btn js-bookmark-btn${isDrawerSaved ? ' saved is-saved' : ''}"
                    data-item-type="post"
                    data-item-id="${p.id}"
                    aria-pressed="${isDrawerSaved ? 'true' : 'false'}"
                    aria-label="${isDrawerSaved ? 'Remove bookmark' : 'Save post'}">
              <i class="${isDrawerSaved ? 'fa-solid' : 'fa-regular'} fa-bookmark"></i>
              <span class="js-bookmark-label">${isDrawerSaved ? 'Saved' : 'Save'}</span>
            </button>
            <span class="drawer-engagement-stat js-drawer-comment-stat">${p.comments_count} Comment${p.comments_count === 1 ? '' : 's'}</span>
          </div>
        `;

        if (commentForm) {
          const allowComm = p.allow_comments !== false;
          commentInput.disabled = !allowComm;
          commentSubmit.disabled = !allowComm;
          commentInput.placeholder = allowComm ? 'Write a comment...' : 'Comments have been disabled by the author.';
          if (commentError) {
            if (!allowComm) {
              commentError.textContent = 'Comments are disabled for this post.';
              commentError.hidden = false;
            } else {
              commentError.hidden = true;
            }
          }
        }

        if (commentsHeading) commentsHeading.textContent = `Comments (${p.comments_count})`;
        renderCommentsList(data.comments || []);
      } catch (err) {
        drawerPostPrev.innerHTML = '';
        commentsList.innerHTML = `<p class="comments-state" style="color:var(--danger);">${esc(err.message || 'Failed to load comments.')}</p>`;
      }
    }

    function closeCommentsDrawer() {
      if (!commentsOverlay || commentsOverlay.hidden) return;
      commentsOverlay.hidden = true;
      document.body.style.overflow = '';
      activeCommentsPostId = null;
      clearReplyTarget();
      if (lastFocusedTrigger && typeof lastFocusedTrigger.focus === 'function') {
        lastFocusedTrigger.focus();
      }
    }

    drawerPostPrev?.addEventListener('click', (e) => {
      const reactBtn = e.target.closest('.js-react-btn');
      if (!reactBtn || !activeCommentsPostId) return;
      handleReaction(activeCommentsPostId, reactBtn.dataset.reaction);
    });

    commentForm?.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (!activeCommentsPostId) return;
      const text = commentInput.value.trim();
      if (!text) {
        if (commentError) {
          commentError.textContent = 'Please enter a comment before posting.';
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
          method: 'POST',
          credentials: 'same-origin',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-CSRF-TOKEN': csrfToken,
          },
          body: bodyStr,
        });
        const data = await res.json();
        if (!res.ok || !data.ok || !data.comment) {
          throw new Error(data.error || 'Could not post comment.');
        }

        commentInput.value = '';
        clearReplyTarget();
        currentCommentsData.push(data.comment);
        renderCommentsList(currentCommentsData);
        const scrollWrap = document.getElementById('commentsDrawerScroll');
        if (scrollWrap) scrollWrap.scrollTop = scrollWrap.scrollHeight;

        updateCommentCountUI(activeCommentsPostId, data.comments_count);
      } catch (err) {
        if (commentError) {
          commentError.textContent = err.message || 'Could not post comment.';
          commentError.hidden = false;
        }
      } finally {
        commentSubmit.disabled = false;
      }
    });

    commentsList?.addEventListener('click', async (e) => {
      const likeBtn = e.target.closest('.js-comment-like-btn');
      if (likeBtn) {
        const cid = Number(likeBtn.dataset.commentId);
        const res = await fetch(`/api/comments/${cid}/like`, {
          method: 'POST',
          credentials: 'same-origin',
          headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
          body: JSON.stringify({ _csrf_token: csrfToken }),
        });
        const data = await res.json();
        if (res.ok && data.ok) {
          const item = currentCommentsData.find(x => Number(x.id) === cid);
          if (item) { item.is_liked = data.liked; item.likes_count = data.likes_count; }
          renderCommentsList(currentCommentsData);
        }
        return;
      }

      const replyBtn = e.target.closest('.js-comment-reply-btn');
      if (replyBtn) {
        activeReplyParentId = Number(replyBtn.dataset.commentId);
        if (replyingBanner) replyingBanner.hidden = false;
        if (replyingText) replyingText.textContent = `Replying to ${replyBtn.dataset.author || 'neighbor'}`;
        if (commentInput) {
          commentInput.placeholder = `Reply to ${replyBtn.dataset.author || 'neighbor'}...`;
          commentInput.focus();
        }
        return;
      }

      const editBtn = e.target.closest('.js-comment-edit-btn');
      if (editBtn) {
        const cid = Number(editBtn.dataset.commentId);
        const item = currentCommentsData.find(x => Number(x.id) === cid);
        if (!item) return;
        const nextText = prompt('Edit your comment:', item.content);
        if (nextText === null || !nextText.trim()) return;
        const res = await fetch(`/api/comments/${cid}/edit`, {
          method: 'POST',
          credentials: 'same-origin',
          headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
          body: JSON.stringify({ _csrf_token: csrfToken, content: nextText.trim() }),
        });
        const data = await res.json();
        if (res.ok && data.ok) {
          item.content = data.content;
          item.is_edited = true;
          renderCommentsList(currentCommentsData);
          showToast('Comment updated.', 'success');
        }
        return;
      }

      const delBtn = e.target.closest('.js-comment-del-btn');
      if (delBtn) {
        const cid = Number(delBtn.dataset.commentId);
        if (!confirm('Delete this comment and its replies?')) return;
        const res = await fetch(`/api/comments/${cid}/delete`, {
          method: 'POST',
          credentials: 'same-origin',
          headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
          body: JSON.stringify({ _csrf_token: csrfToken }),
        });
        const data = await res.json();
        if (res.ok && data.ok) {
          currentCommentsData = currentCommentsData.filter(x => Number(x.id) !== cid && Number(x.parent_id) !== cid);
          renderCommentsList(currentCommentsData);
          updateCommentCountUI(data.post_id, data.comments_count);
          showToast('Comment deleted.', 'success');
        }
      }
    });

    closeCommentsBtn?.addEventListener('click', closeCommentsDrawer);
    commentsOverlay?.addEventListener('click', (e) => {
      if (e.target === commentsOverlay) closeCommentsDrawer();
    });

    function openReportModal(postId, triggerEl) {
      if (!reportOverlay) return;
      lastFocusedTrigger = triggerEl || document.activeElement;
      activeReportPostId = String(postId);
      if (reportDetails) reportDetails.value = '';
      const firstRadio = reportForm?.querySelector('input[name="reason"][value="spam"]');
      if (firstRadio) firstRadio.checked = true;
      reportOverlay.hidden = false;
      setTimeout(() => closeReportBtn?.focus(), 30);
    }

    function closeReportModal() {
      if (!reportOverlay || reportOverlay.hidden) return;
      reportOverlay.hidden = true;
      activeReportPostId = null;
      if (lastFocusedTrigger && typeof lastFocusedTrigger.focus === 'function') {
        lastFocusedTrigger.focus();
      }
    }

    reportForm?.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (!activeReportPostId) return;
      const reason = reportForm.querySelector('input[name="reason"]:checked')?.value || 'inappropriate';
      const details = reportDetails ? reportDetails.value.trim() : '';

      submitReportBtn.disabled = true;
      try {
        const res = await fetch(`/api/posts/${activeReportPostId}/report`, {
          method: 'POST',
          credentials: 'same-origin',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-CSRF-TOKEN': csrfToken,
          },
          body: `reason=${encodeURIComponent(reason)}&details=${encodeURIComponent(details)}&_csrf_token=${encodeURIComponent(csrfToken)}`,
        });
        const data = await res.json();
        if (!res.ok || !data.ok) {
          throw new Error(data.error || 'Could not submit report.');
        }

        const card = getPostCard(activeReportPostId);
        if (card) {
          card.dataset.reported = '1';
          const repSpan = card.querySelector('.js-report-btn span');
          if (repSpan) repSpan.textContent = 'Reported';
        }

        closeReportModal();
        showToast(data.message || 'Thank you. Your report has been submitted for review.', 'success');
      } catch (err) {
        showToast(err.message || 'Could not submit report. Please try again.', 'error');
      } finally {
        submitReportBtn.disabled = false;
      }
    });

    closeReportBtn?.addEventListener('click', closeReportModal);
    cancelReportBtn?.addEventListener('click', closeReportModal);
    reportOverlay?.addEventListener('click', (e) => {
      if (e.target === reportOverlay) closeReportModal();
    });

    function openEditPostModal(postId, triggerEl) {
      const card = getPostCard(postId);
      if (!card || !editPostOverlay) return;
      lastFocusedTrigger = triggerEl || document.activeElement;
      activeEditPostId = String(postId);
      const titleEl = card.querySelector('.post-card-title');
      const textEl = card.querySelector('.post-text');
      editPostTitleInp.value = titleEl && !titleEl.hidden ? titleEl.textContent.trim() : '';
      editPostContentInp.value = textEl ? textEl.innerText.trim() : '';
      editPostOverlay.hidden = false;
      setTimeout(() => editPostContentInp?.focus(), 30);
    }

    function closeEditPostModal() {
      if (!editPostOverlay || editPostOverlay.hidden) return;
      editPostOverlay.hidden = true;
      activeEditPostId = null;
      if (lastFocusedTrigger && typeof lastFocusedTrigger.focus === 'function') {
        lastFocusedTrigger.focus();
      }
    }

    editPostForm?.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (!activeEditPostId) return;
      const titleVal = editPostTitleInp.value.trim();
      const contentVal = editPostContentInp.value.trim();
      if (!contentVal) {
        showToast('Post content cannot be empty.', 'error');
        return;
      }
      saveEditPostBtn.disabled = true;
      try {
        const res = await fetch(`/api/posts/${activeEditPostId}/edit`, {
          method: 'POST',
          credentials: 'same-origin',
          headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
          body: JSON.stringify({ _csrf_token: csrfToken, title: titleVal, content: contentVal }),
        });
        const data = await res.json();
        if (!res.ok || !data.ok) {
          throw new Error(data.error || 'Could not update post.');
        }
        const card = getPostCard(activeEditPostId);
        if (card) {
          const titleEl = card.querySelector('.post-card-title');
          if (titleEl) {
            if (data.title) {
              titleEl.textContent = data.title;
              titleEl.hidden = false;
            } else {
              titleEl.textContent = '';
              titleEl.hidden = true;
            }
          }
          const textEl = card.querySelector('.post-text');
          if (textEl) {
            textEl.innerHTML = esc(data.content).replace(/\r?\n/g, '<br>');
          }
          const editedTag = card.querySelector('.post-edited-tag');
          if (editedTag) editedTag.hidden = false;
        }
        closeEditPostModal();
        showToast('Post updated.', 'success');
      } catch (err) {
        showToast(err.message || 'Could not update post.', 'error');
      } finally {
        saveEditPostBtn.disabled = false;
      }
    });

    closeEditPostBtn?.addEventListener('click', closeEditPostModal);
    cancelEditPostBtn?.addEventListener('click', closeEditPostModal);
    editPostOverlay?.addEventListener('click', (e) => {
      if (e.target === editPostOverlay) closeEditPostModal();
    });

    async function handleDeletePost(postId) {
      if (!confirm('Delete this post? It will be removed from the feed.')) return;
      try {
        const res = await fetch(`/api/posts/${postId}/delete`, {
          method: 'POST',
          credentials: 'same-origin',
          headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
          body: JSON.stringify({ _csrf_token: csrfToken }),
        });
        const data = await res.json();
        if (!res.ok || !data.ok) {
          throw new Error(data.error || 'Could not delete post.');
        }
        const card = getPostCard(postId);
        if (card) {
          card.style.transition = 'opacity .2s ease, transform .2s ease';
          card.style.opacity = '0';
          card.style.transform = 'scale(0.98)';
          setTimeout(() => { card.remove(); syncFeedEmptyState(); }, 210);
        }
        showToast('Post deleted.', 'success');
      } catch (err) {
        showToast(err.message || 'Could not delete post.', 'error');
      }
    }

    if (groupFeedEl) {
      groupFeedEl.addEventListener('click', (e) => {
        const card = e.target.closest('article.post[data-post-id]');
        if (!card) return;
        const postId = card.dataset.postId;

        const reactBtn = e.target.closest('.js-react-btn');
        if (reactBtn) {
          handleReaction(postId, reactBtn.dataset.reaction);
          return;
        }

        const commentBtn = e.target.closest('.js-comment-btn');
        if (commentBtn) {
          openCommentsDrawer(postId, commentBtn);
          return;
        }

        const menuBtn = e.target.closest('.post-menu-btn');
        if (menuBtn) {
          e.stopPropagation();
          const menu = menuBtn.closest('.post-menu');
          const willOpen = !menu.classList.contains('open');
          closeAllPostMenus(willOpen ? menu : null);
          menu.classList.toggle('open', willOpen);
          menuBtn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
          if (willOpen) {
            menu.querySelector('[role="menuitem"]')?.focus();
          }
          return;
        }

        const editBtn = e.target.closest('.js-edit-post-btn');
        if (editBtn) {
          closeAllPostMenus();
          openEditPostModal(postId, card.querySelector('.post-menu-btn'));
          return;
        }

        const delBtn = e.target.closest('.js-delete-post-btn');
        if (delBtn) {
          closeAllPostMenus();
          handleDeletePost(postId);
          return;
        }

        const pinBtn = e.target.closest('.js-pin-btn');
        if (pinBtn) {
          closeAllPostMenus();
          handlePinToggle(postId);
          return;
        }

        const boostBtn = e.target.closest('.js-boost-post-btn');
        if (boostBtn && !boostBtn.disabled) {
          closeAllPostMenus();
          (async () => {
            const boostCost = Number(boostBtn.dataset.cost || 30);
            if (!confirm(`Spend ${boostCost} Vicinity Points to boost this post?`)) return;
            boostBtn.disabled = true;
            try {
              const res = await fetch('/api/points/redeem', {
                method: 'POST',
                credentials: 'same-origin',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({ _csrf_token: csrfToken, perk_key: 'boost_post', target_id: Number(postId) })
              });
              const data = await res.json();
              if (!res.ok || !data.ok) {
                throw new Error(data.error || 'Could not boost post.');
              }
              const hdrRight = card.querySelector('.post-header-right');
              if (hdrRight && !hdrRight.querySelector('.post-boosted-badge')) {
                const badge = document.createElement('span');
                badge.className = 'post-boosted-badge';
                badge.innerHTML = '<i class="fa-solid fa-bolt"></i> Boosted';
                hdrRight.insertBefore(badge, hdrRight.firstChild);
              }
              const sp = boostBtn.querySelector('span');
              if (sp) sp.textContent = 'Boosted (24h active)';
              boostBtn.style.opacity = '0.65';
              const hdrPts = document.querySelector('.acc-points-bal');
              if (hdrPts && data.summary && typeof data.summary.balance !== 'undefined') {
                hdrPts.innerHTML = `<i class="fa-solid fa-coins" style="color:#f59e0b;"></i> ${Number(data.summary.balance)} pts`;
              }
              showToast(data.message || 'Post boosted for 24 hours!', 'success');
            } catch (err) {
              boostBtn.disabled = false;
              showToast(err.message || 'Could not boost post.', 'error');
            }
          })();
          return;
        }

        const reportBtn = e.target.closest('.js-report-btn');
        if (reportBtn) {
          closeAllPostMenus();
          openReportModal(postId, card.querySelector('.post-menu-btn'));
        }
      });

      groupFeedEl.addEventListener('keydown', (e) => {
        const openMenu = e.target.closest('.post-menu.open');
        if (!openMenu) return;
        const items = Array.from(openMenu.querySelectorAll('[role="menuitem"]'));
        if (items.length === 0) return;

        if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
          e.preventDefault();
          const idx = items.indexOf(document.activeElement);
          const next = e.key === 'ArrowDown'
            ? (idx + 1) % items.length
            : (idx <= 0 ? items.length - 1 : idx - 1);
          items[next].focus();
        }
      });
    }

    document.addEventListener('click', (e) => {
      if (!e.target.closest('.post-menu')) {
        closeAllPostMenus();
      }
    });

    document.addEventListener('keydown', (e) => {
      if (e.key !== 'Escape') return;
      if (editPostOverlay && !editPostOverlay.hidden) {
        closeEditPostModal();
        return;
      }
      if (reportOverlay && !reportOverlay.hidden) {
        closeReportModal();
        return;
      }
      if (commentsOverlay && !commentsOverlay.hidden) {
        closeCommentsDrawer();
        return;
      }
      if (document.querySelector('.post-menu.open')) {
        const activeMenuBtn = document.querySelector('.post-menu.open .post-menu-btn');
        closeAllPostMenus();
        activeMenuBtn?.focus();
      }
    });
  })();

  // ── Discover Tab Filtering ──────────────────────────────────────────
  (function () {
    const searchInput  = document.getElementById('discoverSearch');
    const clearBtn     = document.getElementById('discoverClear');
    const pills        = document.querySelectorAll('#discoverFilters .discover-pill');
    const grid         = document.getElementById('discoverGrid');
    const countEl      = document.getElementById('discoverCount');
    const emptyEl      = document.getElementById('discoverEmpty');
    const emptyTermEl  = document.getElementById('discoverEmptyTerm');

    let debounceTimer = null;

    function filterGroups() {
      const activePill = document.querySelector('#discoverFilters .discover-pill.active');
      const selectedCategory = (activePill ? activePill.getAttribute('data-filter') : 'all').toLowerCase();
      const selectedSlug     = (activePill ? (activePill.getAttribute('data-slug') || '') : '').toLowerCase();
      const activeLabel      = activePill ? activePill.textContent.trim() : '';
      const query = searchInput ? searchInput.value.trim().toLowerCase() : '';

      const cards = grid ? grid.querySelectorAll('.group-card') : [];
      let visibleCount = 0;
      let hasVisible = false;

      cards.forEach((card) => {
        const name          = (card.getAttribute('data-name') || '').toLowerCase();
        const category      = (card.getAttribute('data-category') || '').toLowerCase();
        const categoryLabel = (card.getAttribute('data-category-label') || category).toLowerCase();
        const desc          = (card.getAttribute('data-desc') || '').toLowerCase();

        const matchesCategory = selectedCategory === 'all'
          || category === selectedCategory
          || categoryLabel === selectedCategory
          || (selectedSlug && (category === selectedSlug || categoryLabel === selectedSlug));
        const matchesQuery = !query
          || name.includes(query)
          || desc.includes(query)
          || category.includes(query)
          || categoryLabel.includes(query);

        const show = matchesCategory && matchesQuery;

        if (show) {
          card.style.display = '';
          card.classList.remove('hidden-card');
          visibleCount++;
          hasVisible = true;
        } else {
          card.style.display = 'none';
          card.classList.add('hidden-card');
        }
      });

      if (countEl) {
        if (visibleCount > 0) {
          countEl.textContent = `${visibleCount} group${visibleCount === 1 ? '' : 's'} found`;
          countEl.style.display = '';
        } else {
          countEl.style.display = 'none';
        }
      }

      if (emptyEl) {
        if (!hasVisible) {
          emptyTermEl.textContent = query || activeLabel;
          emptyEl.style.display = '';
        } else {
          emptyEl.style.display = 'none';
        }
      }
    }

    pills.forEach((pill) => {
      pill.addEventListener('click', function () {
        pills.forEach((p) => p.classList.remove('active'));
        pill.classList.add('active');
        filterGroups();
      });
    });

    if (searchInput) {
      searchInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(filterGroups, 150);

        // Show/hide clear button
        if (clearBtn) {
          if (searchInput.value.trim().length > 0) {
            clearBtn.style.display = 'flex';
          } else {
            clearBtn.style.display = 'none';
          }
        }
      });
    }

    if (clearBtn) {
      clearBtn.addEventListener('click', function () {
        searchInput.value = '';
        clearBtn.style.display = 'none';
        filterGroups();
        searchInput.focus();
      });
    }
  })();
</script>
<?php $this->endSection(); ?>
