<?php $this->extend('layouts.main'); ?>

<?php $this->section('container_class'); ?>settings-container<?php $this->endSection(); ?>

<?php
  use App\Models\User;
  $settings      = $settings ?? [];
  $prefs         = $settings['preferences'] ?? [];
  $extraAreas    = $settings['additional_areas'] ?? [];
  $blockedIds    = $settings['blocked_user_ids'] ?? [];
  $mutedKeywords = $settings['muted_keywords'] ?? [];
  $connectedApps = $settings['connected_apps'] ?? [];
  $blockedUsers  = $blockedUsers ?? [];
  $canChangeComm = (bool) ($settings['can_change_community'] ?? true);
  $nextChangeLbl = $settings['next_change_label'] ?? null;
  $daysRemaining = (int) ($settings['days_remaining'] ?? 0);

  $userAvatar   = $user->avatar ?? null;
  $userInitials = strtoupper(mb_substr((string) ($user->name ?? 'JD'), 0, 2));
  $currentLga   = strtolower(trim((string) ($user->lga ?? '')));
  $currentLoc   = trim((string) ($user->location ?? ''));

  $areaChoices = [
    'surulere'        => ['Surulere LGA', 'Adeniran Ogunsanya, Bode Thomas, National Stadium'],
    'yaba'            => ['Yaba LGA', 'Tech hub, universities, vibrant neighborhood'],
    'ikeja'           => ['Ikeja LGA', 'Commercial center, GRA, shopping districts'],
    'lagos-island'    => ['Lagos Island LGA', 'Marina, CMS, historic commercial center'],
    'lekki'           => ['Lekki LGA', 'Phase 1, coastal corridor, modern estates'],
    'victoria-island' => ['Victoria Island LGA', 'Business hubs, galleries, waterfronts'],
    'mushin'          => ['Mushin LGA', 'Markets, residential areas, local commerce'],
    'mainland'        => ['Mainland LGA', 'Ebute Metta, Sabo, Iddo business districts'],
    'apapa'           => ['Apapa LGA', 'Ports, logistics, industrial areas'],
  ];
?>

<?php $this->section('styles'); ?>
<style>
  .settings-toast-wrap {
    position: fixed;
    top: 84px;
    right: 24px;
    z-index: 9400;
    display: flex;
    flex-direction: column;
    gap: 8px;
    pointer-events: none;
  }
  .settings-toast {
    pointer-events: auto;
    background: var(--surface);
    color: var(--text-1);
    border: 1px solid var(--accent);
    border-left: 4px solid var(--accent);
    border-radius: 10px;
    padding: 10px 14px;
    font-size: 0.86rem;
    font-weight: 600;
    box-shadow: 0 10px 28px rgba(0, 0, 0, 0.22);
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .settings-toast.error {
    border-color: #ef4444;
    border-left-color: #ef4444;
    color: #fca5a5;
  }
  .avatar-preview img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
    display: block;
  }
  .cooldown-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 8px;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 600;
  }
  .cooldown-pill.unlocked {
    background: rgba(54, 160, 54, 0.14);
    color: var(--accent);
  }
  .cooldown-pill.locked {
    background: rgba(245, 158, 11, 0.16);
    color: #f59e0b;
  }
  .community-editor-box {
    margin-top: 16px;
    padding: 16px;
    border-radius: 12px;
    background: var(--surface-2);
    border: 1px solid var(--border);
  }
  .community-editor-box[hidden] {
    display: none;
  }
  .settings-modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 9600;
    background: rgba(8, 12, 10, 0.72);
    backdrop-filter: blur(4px);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 16px;
  }
  .settings-modal-overlay.open {
    display: flex;
  }
  .settings-modal {
    width: 100%;
    max-width: 520px;
    max-height: 86vh;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 16px;
    box-shadow: 0 24px 60px rgba(0, 0, 0, 0.4);
    display: flex;
    flex-direction: column;
    overflow: hidden;
  }
  .settings-modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 15px 18px;
    border-bottom: 1px solid var(--border);
  }
  .settings-modal-header h3 {
    margin: 0;
    font-size: 1.05rem;
    color: var(--text-1);
  }
  .settings-modal-close {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    border: 1px solid var(--border);
    background: var(--surface-2);
    color: var(--text-1);
    cursor: pointer;
  }
  .settings-modal-body {
    padding: 18px;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 12px;
  }
  .settings-list-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 10px 12px;
    border-radius: 10px;
    background: var(--surface-2);
    border: 1px solid var(--border);
  }
  .kw-chips-wrap {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
  }
  .kw-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 10px;
    border-radius: 999px;
    background: var(--surface-2);
    border: 1px solid var(--border);
    color: var(--text-1);
    font-size: 0.84rem;
    font-weight: 600;
  }
  .kw-chip button {
    border: none;
    background: transparent;
    color: var(--text-3);
    cursor: pointer;
    padding: 0;
    font-size: 0.85rem;
  }
  .kw-chip button:hover {
    color: #ef4444;
  }
</style>
<?php $this->endSection(); ?>

<div class="settings-toast-wrap" id="settingsToastWrap" aria-live="polite"></div>

<div class="settings-content">
  <div class="settings-header">
    <h1>Settings</h1>
    <p class="settings-subtitle">Manage your account, preferences, and community settings</p>
  </div>

  <nav class="settings-nav" aria-label="Settings categories">
    <a href="#account" class="settings-nav-item active" data-section="account">
      <i class="fa-solid fa-user"></i>
      <span>Account</span>
    </a>
    <a href="#notifications" class="settings-nav-item" data-section="notifications">
      <i class="fa-solid fa-bell"></i>
      <span>Notifications</span>
    </a>
    <a href="#privacy" class="settings-nav-item" data-section="privacy">
      <i class="fa-solid fa-shield-halved"></i>
      <span>Privacy</span>
    </a>
    <a href="#appearance" class="settings-nav-item" data-section="appearance">
      <i class="fa-solid fa-palette"></i>
      <span>Appearance</span>
    </a>
    <a href="#community" class="settings-nav-item" data-section="community">
      <i class="fa-solid fa-location-dot"></i>
      <span>Community</span>
    </a>
  </nav>

  <div class="settings-body">
    <!-- Account Section -->
    <section id="section-account" class="settings-section active">
      <div class="settings-card">
        <div class="settings-card-header">
          <h2>Profile Information</h2>
          <p>Update your personal information visible to your community</p>
        </div>
        <form action="/settings" method="POST" class="settings-form" id="profileForm">
          <?= csrf_field() ?>
          <div class="form-row">
            <div class="form-group">
              <label for="display-name" class="field-label">Display Name</label>
              <div class="field-container">
                <input type="text" id="display-name" name="name" value="<?= e($user->name ?? '') ?>" placeholder="Your name" required />
              </div>
            </div>
            <div class="form-group">
              <label for="handleInput" class="field-label">Username</label>
              <div class="field-container">
                <span class="field-prefix">@</span>
                <input type="text" id="handleInput" name="handle" value="<?= e($user->handle ?? '') ?>" placeholder="username" />
              </div>
              <p class="field-hint">Your username is your unique identifier</p>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label for="email" class="field-label">Email Address</label>
              <div class="field-container">
                <input type="email" id="email" name="email" value="<?= e($user->email ?? '') ?>" placeholder="email@example.com" required />
              </div>
            </div>
            <div class="form-group">
              <label for="phone" class="field-label">Phone Number</label>
              <div class="field-container">
                <input type="tel" id="phone" name="phone" value="<?= e($user->phone ?? '') ?>" placeholder="+234 801 234 5678" />
              </div>
            </div>
          </div>
          <div class="form-group">
            <label for="bio" class="field-label">Bio</label>
            <div class="field-container textarea-container">
              <textarea id="bio" name="bio" rows="3" maxlength="160" placeholder="Tell your neighbors about yourself..."><?= e($user->bio ?? '') ?></textarea>
            </div>
            <p class="field-hint"><span id="bioCharCount"><?= mb_strlen((string) ($user->bio ?? '')) ?></span> / 160 characters</p>
          </div>
          <div class="form-actions">
            <button type="submit" class="btn-primary" id="saveProfileBtn">Save Changes</button>
          </div>
        </form>
      </div>

      <div class="settings-card">
        <div class="settings-card-header">
          <h2>Profile Photo</h2>
          <p>Upload a photo to help neighbors recognize you</p>
        </div>
        <div class="avatar-upload">
          <div class="avatar-preview" id="avatarPreview">
            <?php if (!empty($userAvatar)): ?>
              <img src="<?= e($userAvatar) ?>" alt="<?= e($user->name ?? 'Profile') ?>" />
            <?php else: ?>
              <div class="profile-initial large"><?= e($userInitials) ?></div>
            <?php endif; ?>
          </div>
          <div class="avatar-actions">
            <label class="btn-secondary file-input-label">
              <i class="fa-solid fa-camera"></i> Choose Photo
              <input type="file" accept="image/jpeg,image/png,image/gif,image/webp" class="file-input" id="avatarFileInput" />
            </label>
            <button type="button" class="btn-ghost" id="removeAvatarBtn">Remove Photo</button>
          </div>
          <p class="field-hint">JPG, PNG, GIF, or WebP. Max 5MB.</p>
          <div id="avatarUploadStatus" role="status" aria-live="polite" style="display:none;margin-top:8px;font-size:12.5px;color:var(--accent);font-weight:600;"></div>
        </div>
      </div>

      <div class="settings-card">
        <div class="settings-card-header">
          <h2>Password &amp; Security</h2>
          <p>Update your password to keep your account secure</p>
        </div>
        <form action="/settings/password" method="POST" class="settings-form" id="passwordForm">
          <?= csrf_field() ?>
          <div class="form-group">
            <label for="current_password" class="field-label">Current Password</label>
            <div class="field-container">
              <input type="password" id="current_password" name="current_password" required />
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label for="new_password" class="field-label">New Password</label>
              <div class="field-container">
                <input type="password" id="new_password" name="new_password" minlength="6" required />
              </div>
              <p class="field-hint">Minimum 6 characters</p>
            </div>
            <div class="form-group">
              <label for="confirm_password" class="field-label">Confirm New Password</label>
              <div class="field-container">
                <input type="password" id="confirm_password" name="confirm_password" minlength="6" required />
              </div>
            </div>
          </div>
          <div class="form-actions">
            <button type="submit" class="btn-primary" id="savePasswordBtn">Update Password</button>
          </div>
        </form>
      </div>

      <div class="settings-card danger-zone">
        <div class="settings-card-header">
          <h2>Danger Zone</h2>
          <p>Irreversible actions</p>
        </div>
        <div class="danger-item">
          <div class="danger-info">
            <h3>Delete Account</h3>
            <p>Permanently delete your account and all associated data. This cannot be undone.</p>
          </div>
          <button type="button" class="btn-danger" id="openDeleteAccountBtn">Delete Account</button>
        </div>
      </div>
    </section>

    <!-- Notifications Section -->
    <section id="section-notifications" class="settings-section">
      <div class="settings-card">
        <div class="settings-card-header">
          <h2>Push Notifications</h2>
          <p>Choose what notifications you receive on your device</p>
        </div>
        <div class="notification-options">
          <label class="notification-toggle">
            <div class="toggle-info">
              <i class="fa-solid fa-newspaper"></i>
              <div>
                <h4>New Posts in My Groups</h4>
                <p>Get notified when someone posts in groups you've joined</p>
              </div>
            </div>
            <input type="checkbox" class="login-checkbox js-pref-toggle" data-pref-key="push_group_posts" <?= !empty($prefs['push_group_posts']) ? 'checked' : '' ?> />
            <span class="custom-checkbox"></span>
          </label>

          <label class="notification-toggle">
            <div class="toggle-info">
              <i class="fa-solid fa-calendar-days"></i>
              <div>
                <h4>Upcoming Events</h4>
                <p>Reminders for events 1–3 days before start and new local events</p>
              </div>
            </div>
            <input type="checkbox" class="login-checkbox js-pref-toggle" data-pref-key="push_events" <?= !empty($prefs['push_events']) ? 'checked' : '' ?> />
            <span class="custom-checkbox"></span>
          </label>

          <label class="notification-toggle">
            <div class="toggle-info">
              <i class="fa-solid fa-comment"></i>
              <div>
                <h4>Comments &amp; Replies</h4>
                <p>When someone replies to your posts or comments</p>
              </div>
            </div>
            <input type="checkbox" class="login-checkbox js-pref-toggle" data-pref-key="push_comments" <?= !empty($prefs['push_comments']) ? 'checked' : '' ?> />
            <span class="custom-checkbox"></span>
          </label>

          <label class="notification-toggle">
            <div class="toggle-info">
              <i class="fa-solid fa-thumbs-up"></i>
              <div>
                <h4>Likes &amp; Reactions</h4>
                <p>When someone likes or reacts to your posts</p>
              </div>
            </div>
            <input type="checkbox" class="login-checkbox js-pref-toggle" data-pref-key="push_likes" <?= !empty($prefs['push_likes']) ? 'checked' : '' ?> />
            <span class="custom-checkbox"></span>
          </label>

          <label class="notification-toggle">
            <div class="toggle-info">
              <i class="fa-solid fa-user-plus"></i>
              <div>
                <h4>Group Invitations &amp; Members</h4>
                <p>When someone invites you to a group or joins your group</p>
              </div>
            </div>
            <input type="checkbox" class="login-checkbox js-pref-toggle" data-pref-key="push_group_invites" <?= !empty($prefs['push_group_invites']) ? 'checked' : '' ?> />
            <span class="custom-checkbox"></span>
          </label>

          <label class="notification-toggle">
            <div class="toggle-info">
              <i class="fa-solid fa-store"></i>
              <div>
                <h4>Businesses &amp; Followed Updates</h4>
                <p>When new businesses open or businesses you follow update details</p>
              </div>
            </div>
            <input type="checkbox" class="login-checkbox js-pref-toggle" data-pref-key="push_businesses" <?= !empty($prefs['push_businesses']) ? 'checked' : '' ?> />
            <span class="custom-checkbox"></span>
          </label>

          <label class="notification-toggle">
            <div class="toggle-info">
              <i class="fa-solid fa-shield-halved"></i>
              <div>
                <h4>Security Alerts</h4>
                <p>Important login and account security notices</p>
              </div>
            </div>
            <input type="checkbox" class="login-checkbox js-pref-toggle" data-pref-key="push_security" <?= !empty($prefs['push_security']) ? 'checked' : '' ?> />
            <span class="custom-checkbox"></span>
          </label>

          <label class="notification-toggle">
            <div class="toggle-info">
              <i class="fa-solid fa-bullhorn"></i>
              <div>
                <h4>Announcements from Vicinity</h4>
                <p>Product updates, feature announcements, and tips</p>
              </div>
            </div>
            <input type="checkbox" class="login-checkbox js-pref-toggle" data-pref-key="push_vicinity" <?= !empty($prefs['push_vicinity']) ? 'checked' : '' ?> />
            <span class="custom-checkbox"></span>
          </label>
        </div>
      </div>

      <div class="settings-card">
        <div class="settings-card-header">
          <h2>Email Notifications</h2>
          <p>Receive email summaries and important updates</p>
        </div>
        <div class="notification-options">
          <label class="notification-toggle">
            <div class="toggle-info">
              <i class="fa-solid fa-envelope"></i>
              <div>
                <h4>Weekly Digest</h4>
                <p>Summary of community activity every Monday</p>
              </div>
            </div>
            <input type="checkbox" class="login-checkbox js-pref-toggle" data-pref-key="email_weekly_digest" <?= !empty($prefs['email_weekly_digest']) ? 'checked' : '' ?> />
            <span class="custom-checkbox"></span>
          </label>

          <label class="notification-toggle">
            <div class="toggle-info">
              <i class="fa-solid fa-bell"></i>
              <div>
                <h4>Security &amp; Account Alerts</h4>
                <p>Login alerts, password changes, security notices</p>
              </div>
            </div>
            <input type="checkbox" class="login-checkbox js-pref-toggle" data-pref-key="email_security_alerts" <?= !empty($prefs['email_security_alerts']) ? 'checked' : '' ?> />
            <span class="custom-checkbox"></span>
          </label>

          <label class="notification-toggle">
            <div class="toggle-info">
              <i class="fa-solid fa-star"></i>
              <div>
                <h4>Featured Content</h4>
                <p>Hand-picked posts, events, and businesses you might like</p>
              </div>
            </div>
            <input type="checkbox" class="login-checkbox js-pref-toggle" data-pref-key="email_featured_content" <?= !empty($prefs['email_featured_content']) ? 'checked' : '' ?> />
            <span class="custom-checkbox"></span>
          </label>
        </div>
      </div>
    </section>

    <!-- Privacy Section -->
    <section id="section-privacy" class="settings-section">
      <div class="settings-card">
        <div class="settings-card-header">
          <h2>Profile Visibility</h2>
          <p>Control who can see your profile information</p>
        </div>
        <div class="privacy-options">
          <?php
            $visItems = [
              ['vis_profile', 'Profile Photo & Name', 'Visible to everyone on Vicinity', ['everyone' => 'Everyone', 'neighbors' => 'Verified Neighbors Only', 'groups' => 'Group Members Only']],
              ['vis_email',   'Email Address',        'Used for account recovery and notifications', ['private' => 'Private', 'neighbors' => 'Verified Neighbors Only', 'groups' => 'Group Members Only']],
              ['vis_phone',   'Phone Number',         'For direct contact with neighbors', ['private' => 'Private', 'neighbors' => 'Verified Neighbors Only', 'groups' => 'Group Members Only']],
              ['vis_groups',  "Groups You've Joined", 'List of communities you participate in', ['neighbors' => 'Verified Neighbors Only', 'everyone' => 'Everyone', 'private' => 'Private']],
              ['vis_events',  "Events You're Attending", "Your RSVP'd events visible to others", ['everyone' => 'Everyone', 'neighbors' => 'Verified Neighbors Only', 'private' => 'Private']],
              ['vis_saved',   'Saved Items',          "Posts, businesses, and events you've bookmarked", ['private' => 'Private', 'neighbors' => 'Verified Neighbors Only', 'everyone' => 'Everyone']],
            ];
            foreach ($visItems as [$key, $title, $desc, $opts]):
              $curVal = $prefs[$key] ?? array_key_first($opts);
          ?>
            <div class="privacy-option">
              <div class="privacy-info">
                <h4><?= e($title) ?></h4>
                <p><?= e($desc) ?></p>
              </div>
              <select class="privacy-select js-pref-select" data-pref-key="<?= e($key) ?>" aria-label="<?= e($title) ?>">
                <?php foreach ($opts as $val => $label): ?>
                  <option value="<?= e($val) ?>" <?= $curVal === $val ? 'selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="settings-card">
        <div class="settings-card-header">
          <h2>Data &amp; Activity</h2>
          <p>Manage your data and activity history</p>
        </div>
        <div class="data-actions">
          <div class="data-action">
            <div class="data-info">
              <h4>Download Your Data</h4>
              <p>Get a copy of your profile, posts, groups, and activity</p>
            </div>
            <button type="button" class="btn-secondary" id="exportDataBtn">Request Download</button>
          </div>

          <div class="data-action">
            <div class="data-info">
              <h4>Clear Search History</h4>
              <p>Remove all your past search queries</p>
            </div>
            <button type="button" class="btn-secondary" id="clearSearchHistoryBtn">Clear History</button>
          </div>

          <div class="data-action">
            <div class="data-info">
              <h4>Manage Connected Apps</h4>
              <p id="connectedAppsSummary"><?= count($connectedApps) ?> connected <?= count($connectedApps) === 1 ? 'app' : 'apps' ?> with account access</p>
            </div>
            <button type="button" class="btn-secondary" id="manageAppsBtn">Manage Apps</button>
          </div>
        </div>
      </div>

      <div class="settings-card">
        <div class="settings-card-header">
          <h2>Blocking &amp; Reporting</h2>
          <p>Manage blocked users and content preferences</p>
        </div>
        <div class="data-actions">
          <div class="data-action">
            <div class="data-info">
              <h4>Blocked Users</h4>
              <p id="blockedUsersSummary">View and manage users you've blocked (<?= count($blockedIds) ?> blocked)</p>
            </div>
            <button type="button" class="btn-secondary" id="manageBlockedBtn">Manage</button>
          </div>

          <div class="data-action">
            <div class="data-info">
              <h4>Content Preferences</h4>
              <p id="mutedKeywordsSummary">Hide posts containing specific keywords (<?= count($mutedKeywords) ?> muted)</p>
            </div>
            <button type="button" class="btn-secondary" id="manageKeywordsBtn">Set Keywords</button>
          </div>
        </div>
      </div>
    </section>

    <!-- Appearance Section -->
    <section id="section-appearance" class="settings-section">
      <div class="settings-card">
        <div class="settings-card-header">
          <h2>Theme</h2>
          <p>Choose how Vicinity looks on your device</p>
        </div>
        <div class="theme-options">
          <?php $curTheme = $prefs['theme'] ?? 'light'; ?>
          <label class="theme-option">
            <input type="radio" name="theme" value="light" <?= $curTheme === 'light' ? 'checked' : '' ?> />
            <div class="theme-preview light">
              <div class="theme-header"></div>
              <div class="theme-sidebar"></div>
              <div class="theme-feed"></div>
            </div>
            <span>Light</span>
          </label>

          <label class="theme-option">
            <input type="radio" name="theme" value="dark" <?= $curTheme === 'dark' ? 'checked' : '' ?> />
            <div class="theme-preview dark">
              <div class="theme-header"></div>
              <div class="theme-sidebar"></div>
              <div class="theme-feed"></div>
            </div>
            <span>Dark</span>
          </label>

          <label class="theme-option">
            <input type="radio" name="theme" value="system" <?= $curTheme === 'system' ? 'checked' : '' ?> />
            <div class="theme-preview system">
              <div class="theme-header"></div>
              <div class="theme-sidebar"></div>
              <div class="theme-feed"></div>
            </div>
            <span>System</span>
          </label>
        </div>
      </div>

      <div class="settings-card">
        <div class="settings-card-header">
          <h2>Display Density</h2>
          <p>Adjust spacing and content density</p>
        </div>
        <div class="density-options">
          <?php $curDensity = $prefs['density'] ?? 'comfortable'; ?>
          <label class="density-option">
            <input type="radio" name="density" value="comfortable" <?= $curDensity === 'comfortable' ? 'checked' : '' ?> />
            <div class="density-preview comfortable">
              <div class="density-line"></div>
              <div class="density-line"></div>
              <div class="density-line short"></div>
            </div>
            <span>Comfortable</span>
          </label>

          <label class="density-option">
            <input type="radio" name="density" value="compact" <?= $curDensity === 'compact' ? 'checked' : '' ?> />
            <div class="density-preview compact">
              <div class="density-line"></div>
              <div class="density-line"></div>
              <div class="density-line short"></div>
            </div>
            <span>Compact</span>
          </label>
        </div>
      </div>

      <div class="settings-card">
        <div class="settings-card-header">
          <h2>Language &amp; Region</h2>
          <p>Customize your language and regional settings</p>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label for="language" class="field-label">Language</label>
            <div class="field-container select-container">
              <?php $curLang = $prefs['language'] ?? 'en'; ?>
              <select id="language" class="js-pref-select" data-pref-key="language">
                <option value="en" <?= $curLang === 'en' ? 'selected' : '' ?>>English</option>
                <option value="yo" <?= $curLang === 'yo' ? 'selected' : '' ?>>Yoruba</option>
                <option value="ig" <?= $curLang === 'ig' ? 'selected' : '' ?>>Igbo</option>
                <option value="ha" <?= $curLang === 'ha' ? 'selected' : '' ?>>Hausa</option>
                <option value="pidgin" <?= $curLang === 'pidgin' ? 'selected' : '' ?>>Nigerian Pidgin</option>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label for="region" class="field-label">Region</label>
            <div class="field-container select-container">
              <?php $curReg = $prefs['region'] ?? 'ng'; ?>
              <select id="region" class="js-pref-select" data-pref-key="region">
                <option value="ng" <?= $curReg === 'ng' ? 'selected' : '' ?>>Nigeria</option>
                <option value="gh" <?= $curReg === 'gh' ? 'selected' : '' ?>>Ghana</option>
                <option value="ke" <?= $curReg === 'ke' ? 'selected' : '' ?>>Kenya</option>
                <option value="za" <?= $curReg === 'za' ? 'selected' : '' ?>>South Africa</option>
              </select>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Community Section -->
    <section id="section-community" class="settings-section">
      <div class="settings-card">
        <div class="settings-card-header">
          <h2>Your Community (LGA)</h2>
          <p>Set your primary neighborhood for localized content. Primary community can only be changed once every 3 months.</p>
        </div>
        <div class="community-setting">
          <div class="community-current">
            <div class="community-icon">
              <i class="fa-solid fa-location-dot"></i>
            </div>
            <div class="community-details">
              <h4 id="currentCommunityLabel"><?= e(method_exists($user, 'communityLabel') ? $user->communityLabel() : ($user->location ?? 'No community set')) ?></h4>
              <p>Your primary community for posts, events, and businesses</p>
              <span class="cooldown-pill <?= $canChangeComm ? 'unlocked' : 'locked' ?>" id="communityCooldownBadge">
                <i class="fa-solid <?= $canChangeComm ? 'fa-circle-check' : 'fa-clock' ?>"></i>
                <?php if ($canChangeComm): ?>
                  Available to change (once every 3 months)
                <?php else: ?>
                  Locked until <?= e((string) $nextChangeLbl) ?> (<?= $daysRemaining ?> <?= $daysRemaining === 1 ? 'day' : 'days' ?> remaining)
                <?php endif; ?>
              </span>
            </div>
          </div>
          <button type="button"
                  class="btn-secondary"
                  id="toggleCommunityEditorBtn"
                  <?= $canChangeComm ? '' : 'disabled' ?>>
            <?= $canChangeComm ? 'Change Community' : 'Locked (3-Month Limit)' ?>
          </button>
        </div>

        <div class="community-editor-box" id="changeCommunityPanel" hidden>
          <div class="form-row">
            <div class="form-group">
              <label for="communityLgaSelect" class="field-label">Primary LGA</label>
              <div class="field-container select-container">
                <select id="communityLgaSelect" name="lga">
                  <?php foreach (User::LGA_LABELS as $slug => $label): ?>
                    <option value="<?= e($slug) ?>" <?= $currentLga === $slug ? 'selected' : '' ?>><?= e($label) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="form-group">
              <label for="communityLocationInput" class="field-label">Neighborhood / Street</label>
              <div class="field-container">
                <input type="text" id="communityLocationInput" name="location" value="<?= e($currentLoc) ?>" placeholder="e.g. Bode Thomas" />
              </div>
            </div>
          </div>
          <p class="field-hint" style="margin:6px 0 12px;">
            <i class="fa-solid fa-circle-info"></i> Once changed, your primary community cannot be changed again for 3 months.
          </p>
          <div style="display:flex;gap:10px;justify-content:flex-end;">
            <button type="button" class="btn-secondary" id="cancelCommunityEditBtn">Cancel</button>
            <button type="button" class="btn-primary" id="saveCommunityBtn">Save Primary Community</button>
          </div>
        </div>
      </div>

      <div class="settings-card">
        <div class="settings-card-header">
          <h2>Additional Areas</h2>
          <p>Follow nearby communities for broader content in your Main Feed</p>
        </div>
        <div class="additional-areas">
          <?php foreach ($areaChoices as $slug => [$areaTitle, $areaDesc]): ?>
            <label class="area-toggle">
              <div class="area-info">
                <h4><?= e($areaTitle) ?></h4>
                <p><?= e($areaDesc) ?></p>
              </div>
              <input type="checkbox"
                     class="login-checkbox js-extra-area-toggle"
                     value="<?= e($slug) ?>"
                     <?= in_array($slug, $extraAreas, true) ? 'checked' : '' ?> />
              <span class="custom-checkbox"></span>
            </label>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="settings-card">
        <div class="settings-card-header">
          <h2>Community Preferences</h2>
          <p>Customize your community experience</p>
        </div>
        <div class="notification-options">
          <label class="notification-toggle">
            <div class="toggle-info">
              <i class="fa-solid fa-map-marker-alt"></i>
              <div>
                <h4>Show Distance</h4>
                <p>Display distance from your location on posts and businesses</p>
              </div>
            </div>
            <input type="checkbox" class="login-checkbox js-pref-toggle" data-pref-key="pref_show_distance" <?= !empty($prefs['pref_show_distance']) ? 'checked' : '' ?> />
            <span class="custom-checkbox"></span>
          </label>

          <label class="notification-toggle">
            <div class="toggle-info">
              <i class="fa-solid fa-globe"></i>
              <div>
                <h4>Auto-translate Posts</h4>
                <p>Translate posts in other languages to your preferred language</p>
              </div>
            </div>
            <input type="checkbox" class="login-checkbox js-pref-toggle" data-pref-key="pref_auto_translate" <?= !empty($prefs['pref_auto_translate']) ? 'checked' : '' ?> />
            <span class="custom-checkbox"></span>
          </label>

          <label class="notification-toggle">
            <div class="toggle-info">
              <i class="fa-solid fa-users-gear"></i>
              <div>
                <h4>Suggest Groups</h4>
                <p>Get recommendations for groups based on your activity</p>
              </div>
            </div>
            <input type="checkbox" class="login-checkbox js-pref-toggle" data-pref-key="pref_suggest_groups" <?= !empty($prefs['pref_suggest_groups']) ? 'checked' : '' ?> />
            <span class="custom-checkbox"></span>
          </label>
        </div>
      </div>
    </section>
  </div>
</div>

<!-- Connected Apps Modal -->
<div class="settings-modal-overlay" id="connectedAppsModal" role="dialog" aria-modal="true" aria-labelledby="connectedAppsModalTitle">
  <div class="settings-modal">
    <div class="settings-modal-header">
      <h3 id="connectedAppsModalTitle">Connected Apps</h3>
      <button type="button" class="settings-modal-close js-close-modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="settings-modal-body" id="connectedAppsList"></div>
  </div>
</div>

<!-- Blocked Users Modal -->
<div class="settings-modal-overlay" id="blockedUsersModal" role="dialog" aria-modal="true" aria-labelledby="blockedUsersModalTitle">
  <div class="settings-modal">
    <div class="settings-modal-header">
      <h3 id="blockedUsersModalTitle">Blocked Users</h3>
      <button type="button" class="settings-modal-close js-close-modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="settings-modal-body">
      <div class="field-container">
        <input type="text" id="blockUserSearchInput" placeholder="Search neighbors to block or unblock..." />
      </div>
      <div id="blockedUsersModalList" style="display:flex;flex-direction:column;gap:8px;"></div>
    </div>
  </div>
</div>

<!-- Muted Keywords Modal -->
<div class="settings-modal-overlay" id="mutedKeywordsModal" role="dialog" aria-modal="true" aria-labelledby="mutedKeywordsModalTitle">
  <div class="settings-modal">
    <div class="settings-modal-header">
      <h3 id="mutedKeywordsModalTitle">Muted Keywords</h3>
      <button type="button" class="settings-modal-close js-close-modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="settings-modal-body">
      <form id="addKeywordForm" style="display:flex;gap:8px;">
        <div class="field-container" style="flex:1;">
          <input type="text" id="newKeywordInput" placeholder="Enter a word or phrase to hide from feeds..." maxlength="50" />
        </div>
        <button type="submit" class="btn-primary">Add</button>
      </form>
      <div class="kw-chips-wrap" id="mutedKeywordsChips"></div>
    </div>
  </div>
</div>

<!-- Delete Account Confirmation Modal -->
<div class="settings-modal-overlay" id="deleteAccountModal" role="dialog" aria-modal="true" aria-labelledby="deleteAccountModalTitle">
  <div class="settings-modal">
    <div class="settings-modal-header">
      <h3 id="deleteAccountModalTitle" style="color:#ef4444;">Confirm Account Deletion</h3>
      <button type="button" class="settings-modal-close js-close-modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="settings-modal-body">
      <p style="margin:0;color:var(--text-2);font-size:0.9rem;">
        Enter your current password to permanently delete your account, posts, groups, and data.
      </p>
      <form id="deleteAccountForm">
        <div class="field-container" style="margin-bottom:14px;">
          <input type="password" id="deleteConfirmPassword" placeholder="Current password" required />
        </div>
        <div style="display:flex;justify-content:flex-end;gap:10px;">
          <button type="button" class="btn-secondary js-close-modal">Cancel</button>
          <button type="submit" class="btn-danger" id="confirmDeleteAccountBtn">Permanently Delete</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php $this->section('scripts'); ?>
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const csrfToken = "<?= csrf_token() ?>";
    let connectedApps = <?= json_encode(array_values($connectedApps), JSON_UNESCAPED_UNICODE) ?>;
    let blockedIds    = <?= json_encode(array_values($blockedIds), JSON_UNESCAPED_UNICODE) ?>;
    let mutedKeywords = <?= json_encode(array_values($mutedKeywords), JSON_UNESCAPED_UNICODE) ?>;

    function escHtml(str) {
      return String(str == null ? "" : str).replace(/[&<>"']/g, (c) => ({
        "&": "&amp;", "<": "&lt;", ">": "&gt;", "\"": "&quot;", "'": "&#39;"
      }[c]));
    }

    function showToast(message, isError = false) {
      const wrap = document.getElementById("settingsToastWrap");
      if (!wrap) return;
      const el = document.createElement("div");
      el.className = "settings-toast" + (isError ? " error" : "");
      el.innerHTML = `<i class="fa-solid ${isError ? "fa-triangle-exclamation" : "fa-circle-check"}"></i><span>${escHtml(message)}</span>`;
      wrap.appendChild(el);
      setTimeout(() => el.remove(), 3400);
    }

    async function postJson(url, payload) {
      const res = await fetch(url, {
        method: "POST",
        credentials: "same-origin",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": csrfToken,
          "Accept": "application/json"
        },
        body: JSON.stringify(Object.assign({ _csrf_token: csrfToken }, payload || {}))
      });
      const data = await res.json().catch(() => ({}));
      return { ok: res.ok && !!data.ok, status: res.status, data };
    }

    // ── Section Navigation ───────────────────────────────────────────────────
    const navItems = document.querySelectorAll(".settings-nav-item");
    const sections = document.querySelectorAll(".settings-section");

    navItems.forEach((item) => {
      item.addEventListener("click", (e) => {
        e.preventDefault();
        const target = item.getAttribute("data-section");
        navItems.forEach((n) => n.classList.remove("active"));
        item.classList.add("active");
        sections.forEach((s) => s.classList.toggle("active", s.id === `section-${target}`));
        history.replaceState(null, "", `#${target}`);
      });
    });

    const currentHash = window.location.hash.replace("#", "");
    if (currentHash) {
      const matchingItem = document.querySelector(`.settings-nav-item[data-section="${currentHash}"]`);
      if (matchingItem) matchingItem.click();
    }

    // ── Live Bio Counter & Real-Time Profile Update ──────────────────────────
    const bioInput = document.getElementById("bio");
    const bioCounter = document.getElementById("bioCharCount");
    if (bioInput && bioCounter) {
      bioInput.addEventListener("input", () => {
        bioCounter.textContent = bioInput.value.length;
      });
    }

    const profileForm = document.getElementById("profileForm");
    if (profileForm) {
      profileForm.addEventListener("submit", async (e) => {
        e.preventDefault();
        const btn = document.getElementById("saveProfileBtn");
        if (btn) btn.disabled = true;
        try {
          const payload = {
            name:   document.getElementById("display-name")?.value || "",
            handle: document.getElementById("handleInput")?.value || "",
            email:  document.getElementById("email")?.value || "",
            phone:  document.getElementById("phone")?.value || "",
            bio:    document.getElementById("bio")?.value || ""
          };
          const { ok, data } = await postJson("/api/settings/profile", payload);
          if (!ok) {
            showToast(data.error || "Could not update profile.", true);
            return;
          }
          if (data.user) {
            const hName = document.getElementById("headerProfileName");
            const dName = document.getElementById("dropdownUserName");
            const dMail = document.getElementById("dropdownUserEmail");
            if (hName) hName.textContent = data.user.name;
            if (dName) dName.textContent = data.user.name;
            if (dMail) dMail.textContent = data.user.email;
            if (!data.user.avatar) {
              const hAv = document.getElementById("headerProfileAvatar");
              const dAv = document.getElementById("dropdownUserAvatar");
              const pAv = document.getElementById("avatarPreview");
              if (hAv) hAv.textContent = data.user.initials;
              if (dAv) dAv.textContent = data.user.initials;
              if (pAv) pAv.innerHTML = `<div class="profile-initial large">${escHtml(data.user.initials)}</div>`;
            }
          }
          showToast(data.message || "Profile saved.");
          if (window.VicinityNotifications) window.VicinityNotifications.refresh();
        } finally {
          if (btn) btn.disabled = false;
        }
      });
    }

    // ── Avatar Upload & Remove (Real-Time) ───────────────────────────────────
    const avatarFileInput = document.getElementById("avatarFileInput");
    const avatarPreview   = document.getElementById("avatarPreview");
    const removeAvatarBtn = document.getElementById("removeAvatarBtn");

    function applyAvatarToHeader(avatarUrl, initials) {
      const hAv = document.getElementById("headerProfileAvatar");
      const dAv = document.getElementById("dropdownUserAvatar");
      if (avatarUrl) {
        const imgTag = `<img src="${escHtml(avatarUrl)}" alt="Profile" />`;
        if (avatarPreview) avatarPreview.innerHTML = imgTag;
        if (hAv) hAv.innerHTML = imgTag;
        if (dAv) dAv.innerHTML = imgTag;
      } else {
        if (avatarPreview) avatarPreview.innerHTML = `<div class="profile-initial large">${escHtml(initials)}</div>`;
        if (hAv) hAv.textContent = initials;
        if (dAv) dAv.textContent = initials;
      }
    }

    if (avatarFileInput) {
      const avatarUploadStatus = document.getElementById("avatarUploadStatus");
      const setAvatarProgress = (show, pct) => {
        if (!avatarUploadStatus) return;
        if (!show) {
          avatarUploadStatus.style.display = "none";
          avatarUploadStatus.innerHTML = "";
          return;
        }
        const safePct = Math.max(0, Math.min(100, Math.round(Number(pct) || 0)));
        avatarUploadStatus.style.display = "block";
        avatarUploadStatus.innerHTML =
          `<div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:4px;">` +
          `<span><i class="fa-solid fa-spinner fa-spin"></i> Uploading photo — ${safePct}%</span>` +
          `<span>${safePct}%</span></div>` +
          `<div style="width:100%;max-width:240px;height:5px;border-radius:999px;background:var(--surface-2);overflow:hidden;border:1px solid var(--border);">` +
          `<div style="width:${safePct}%;height:100%;background:var(--accent);transition:width 0.12s ease;"></div></div>`;
      };

      avatarFileInput.addEventListener("change", (e) => {
        const file = e.target.files?.[0];
        if (!file) return;
        if (file.size > 5 * 1024 * 1024) {
          showToast("Profile photo is too large (max 5 MB).", true);
          avatarFileInput.value = "";
          return;
        }
        setAvatarProgress(true, 0);
        const reader = new FileReader();
        reader.onload = (ev) => {
          const dataUrl = ev.target?.result || "";
          if (!dataUrl) {
            setAvatarProgress(false, 0);
            showToast("Could not read selected image.", true);
            return;
          }
          const fd = new FormData();
          fd.append("_csrf_token", csrfToken);
          fd.append("avatar_data", dataUrl);

          const xhr = new XMLHttpRequest();
          xhr.open("POST", "/api/settings/avatar", true);
          xhr.withCredentials = true;
          xhr.setRequestHeader("X-CSRF-TOKEN", csrfToken);
          xhr.setRequestHeader("Accept", "application/json");
          xhr.upload.onprogress = (pe) => {
            if (pe.lengthComputable) {
              const pct = Math.min(99, Math.round((pe.loaded / Math.max(1, pe.total)) * 100));
              setAvatarProgress(true, pct);
            }
          };
          xhr.onload = () => {
            let data = {};
            try { data = JSON.parse(xhr.responseText || "{}"); } catch (_) {}
            if (xhr.status < 200 || xhr.status >= 300 || !data.ok) {
              setAvatarProgress(false, 0);
              showToast(data.error || "Failed to upload photo.", true);
              return;
            }
            setAvatarProgress(true, 100);
            setTimeout(() => setAvatarProgress(false, 0), 350);
            applyAvatarToHeader(data.avatar, data.initials);
            showToast(data.message || "Profile photo updated!");
          };
          xhr.onerror = () => {
            setAvatarProgress(false, 0);
            showToast("Network error uploading photo.", true);
          };
          xhr.send(fd);
        };
        reader.onerror = () => {
          setAvatarProgress(false, 0);
          showToast("Could not read selected image.", true);
        };
        reader.readAsDataURL(file);
      });
    }

    if (removeAvatarBtn) {
      removeAvatarBtn.addEventListener("click", async () => {
        const { ok, data } = await postJson("/api/settings/avatar/remove", {});
        if (!ok) {
          showToast(data.error || "Could not remove photo.", true);
          return;
        }
        if (avatarFileInput) avatarFileInput.value = "";
        applyAvatarToHeader(null, data.initials || "JD");
        showToast(data.message || "Profile photo removed.");
      });
    }

    // ── Password Update (Real-Time + Security Notification) ──────────────────
    const passwordForm = document.getElementById("passwordForm");
    if (passwordForm) {
      passwordForm.addEventListener("submit", async (e) => {
        e.preventDefault();
        const current_password = document.getElementById("current_password")?.value || "";
        const new_password     = document.getElementById("new_password")?.value || "";
        const confirm_password = document.getElementById("confirm_password")?.value || "";

        if (new_password.length < 6) {
          showToast("New password must be at least 6 characters.", true);
          return;
        }
        if (new_password !== confirm_password) {
          showToast("New password and confirmation do not match.", true);
          return;
        }

        const btn = document.getElementById("savePasswordBtn");
        if (btn) btn.disabled = true;
        try {
          const { ok, data } = await postJson("/api/settings/password", {
            current_password,
            new_password,
            confirm_password
          });
          if (!ok) {
            showToast(data.error || "Could not update password.", true);
            return;
          }
          passwordForm.reset();
          showToast(data.message || "Password updated.");
          if (window.VicinityNotifications) window.VicinityNotifications.refresh();
        } finally {
          if (btn) btn.disabled = false;
        }
      });
    }

    // ── Instant Real-Time Preferences (Notifications, Privacy, Language, Community Prefs) ──
    document.querySelectorAll(".js-pref-toggle").forEach((chk) => {
      chk.addEventListener("change", async () => {
        const key = chk.dataset.prefKey;
        const val = chk.checked;
        if (!key) return;

        if (key === "pref_show_distance") {
          document.documentElement.setAttribute("data-show-distance", val ? "true" : "false");
        }
        const { ok, data } = await postJson("/api/settings/preferences", {
          preferences: { [key]: val }
        });
        if (!ok) {
          chk.checked = !val;
          showToast(data.error || "Failed to save setting.", true);
          return;
        }
        showToast("Preference saved.");
      });
    });

    document.querySelectorAll(".js-pref-select").forEach((sel) => {
      sel.addEventListener("change", async () => {
        const key = sel.dataset.prefKey;
        const val = sel.value;
        if (!key) return;

        if (key === "language") {
          document.documentElement.lang = val;
        }
        const { ok, data } = await postJson("/api/settings/preferences", {
          preferences: { [key]: val }
        });
        if (!ok) {
          showToast(data.error || "Failed to save setting.", true);
          return;
        }
        showToast("Preference saved.");
      });
    });

    // ── Additional Areas Checkboxes (Real-Time) ──────────────────────────────
    document.querySelectorAll(".js-extra-area-toggle").forEach((chk) => {
      chk.addEventListener("change", async () => {
        const checkedAreas = Array.from(document.querySelectorAll(".js-extra-area-toggle:checked"))
          .map(el => el.value);
        const { ok, data } = await postJson("/api/settings/preferences", {
          additional_areas: checkedAreas
        });
        if (!ok) {
          chk.checked = !chk.checked;
          showToast(data.error || "Could not update additional areas.", true);
          return;
        }
        showToast("Additional areas updated for your Main Feed.");
      });
    });

    // ── Appearance: Theme & Display Density (Real-Time Across App) ───────────
    function applyThemeImmediately(theme) {
      const root = document.documentElement;
      root.setAttribute("data-theme-pref", theme);
      localStorage.setItem("vicinity_theme", theme);
      if (theme === "system") {
        const prefersDark = window.matchMedia && window.matchMedia("(prefers-color-scheme: dark)").matches;
        root.setAttribute("data-theme", prefersDark ? "dark" : "light");
      } else {
        root.setAttribute("data-theme", theme === "dark" ? "dark" : "light");
      }
    }

    document.querySelectorAll('input[name="theme"]').forEach((radio) => {
      radio.addEventListener("change", async () => {
        const val = radio.value;
        applyThemeImmediately(val);
        const { ok } = await postJson("/api/settings/preferences", { preferences: { theme: val } });
        showToast(ok ? `Theme set to ${val}.` : "Saved theme locally.");
      });
    });

    document.querySelectorAll('input[name="density"]').forEach((radio) => {
      radio.addEventListener("change", async () => {
        const val = radio.value;
        document.documentElement.setAttribute("data-density", val);
        localStorage.setItem("vicinity_density", val);
        const { ok } = await postJson("/api/settings/preferences", { preferences: { density: val } });
        showToast(ok ? `Display density set to ${val}.` : "Saved density locally.");
      });
    });

    // ── Primary Community Change (Once Every 3 Months) ───────────────────────
    const toggleCommBtn   = document.getElementById("toggleCommunityEditorBtn");
    const commEditorPanel = document.getElementById("changeCommunityPanel");
    const cancelCommBtn   = document.getElementById("cancelCommunityEditBtn");
    const saveCommBtn     = document.getElementById("saveCommunityBtn");

    if (toggleCommBtn && commEditorPanel) {
      toggleCommBtn.addEventListener("click", () => {
        if (toggleCommBtn.disabled) return;
        commEditorPanel.hidden = !commEditorPanel.hidden;
      });
    }
    if (cancelCommBtn && commEditorPanel) {
      cancelCommBtn.addEventListener("click", () => {
        commEditorPanel.hidden = true;
      });
    }
    if (saveCommBtn) {
      saveCommBtn.addEventListener("click", async () => {
        const lga = document.getElementById("communityLgaSelect")?.value || "";
        const location = document.getElementById("communityLocationInput")?.value || "";
        saveCommBtn.disabled = true;

        try {
          const { ok, data } = await postJson("/api/settings/community", { lga, location });
          if (!ok) {
            showToast(data.error || "Could not change community.", true);
            return;
          }

          const lbl = document.getElementById("currentCommunityLabel");
          if (lbl && data.community_label) lbl.textContent = data.community_label;
          document.querySelectorAll(".js-sidebar-community-label").forEach((el) => {
            if (data.community_label) el.textContent = data.community_label;
          });

          if (data.settings && !data.settings.can_change_community) {
            const badge = document.getElementById("communityCooldownBadge");
            if (badge) {
              badge.className = "cooldown-pill locked";
              badge.innerHTML = `<i class="fa-solid fa-clock"></i> Locked until ${escHtml(data.settings.next_change_label || "")} (${Number(data.settings.days_remaining || 90)} days remaining)`;
            }
            if (toggleCommBtn) {
              toggleCommBtn.disabled = true;
              toggleCommBtn.textContent = "Locked (3-Month Limit)";
            }
          }
          if (commEditorPanel) commEditorPanel.hidden = true;
          showToast(data.message || "Primary community updated.");
        } finally {
          saveCommBtn.disabled = false;
        }
      });
    }

    // ── Modals Helpers ───────────────────────────────────────────────────────
    function closeAllModals() {
      document.querySelectorAll(".settings-modal-overlay.open").forEach(m => m.classList.remove("open"));
    }
    document.querySelectorAll(".js-close-modal").forEach(btn => btn.addEventListener("click", closeAllModals));
    document.querySelectorAll(".settings-modal-overlay").forEach(ov => {
      ov.addEventListener("click", (e) => {
        if (e.target === ov) closeAllModals();
      });
    });
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape") closeAllModals();
    });

    // ── Data & Activity (Export, Clear Search History, Connected Apps) ───────
    document.getElementById("exportDataBtn")?.addEventListener("click", () => {
      window.location.href = "/api/settings/export-data";
      showToast("Preparing your data export download...");
    });

    document.getElementById("clearSearchHistoryBtn")?.addEventListener("click", () => {
      Object.keys(localStorage).forEach((k) => {
        if (k.toLowerCase().includes("search")) localStorage.removeItem(k);
      });
      const headerSearch = document.getElementById("headerSearchInput");
      if (headerSearch) {
        headerSearch.value = "";
        headerSearch.dispatchEvent(new Event("input"));
      }
      showToast("Search history cleared.");
    });

    const connectedAppsModal = document.getElementById("connectedAppsModal");
    const connectedAppsList  = document.getElementById("connectedAppsList");
    function renderConnectedApps() {
      const summary = document.getElementById("connectedAppsSummary");
      if (summary) summary.textContent = `${connectedApps.length} connected ${connectedApps.length === 1 ? "app" : "apps"} with account access`;
      if (!connectedAppsList) return;
      if (connectedApps.length === 0) {
        connectedAppsList.innerHTML = '<p style="color:var(--text-3);margin:0;">No connected apps right now.</p>';
        return;
      }
      connectedAppsList.innerHTML = connectedApps.map(app => `
        <div class="settings-list-row">
          <div>
            <div style="font-weight:700;color:var(--text-1);">${escHtml(app.name)}</div>
            <div style="font-size:0.8rem;color:var(--text-3);">${escHtml(app.scope || "")} &bull; Since ${escHtml(app.connected || "")}</div>
          </div>
          <button type="button" class="btn-secondary js-revoke-app" data-app-id="${escHtml(app.id)}">Revoke</button>
        </div>
      `).join("");

      connectedAppsList.querySelectorAll(".js-revoke-app").forEach(btn => {
        btn.addEventListener("click", async () => {
          const appId = btn.dataset.appId;
          const { ok, data } = await postJson("/api/settings/connected-apps/revoke", { app_id: appId });
          if (!ok) {
            showToast(data.error || "Could not revoke app.", true);
            return;
          }
          connectedApps = Array.isArray(data.connected_apps) ? data.connected_apps : [];
          renderConnectedApps();
          showToast(data.message || "App access revoked.");
        });
      });
    }

    document.getElementById("manageAppsBtn")?.addEventListener("click", () => {
      renderConnectedApps();
      connectedAppsModal?.classList.add("open");
    });

    // ── Blocked Users Modal (Real-Time Search + Block/Unblock) ───────────────
    const blockedModal = document.getElementById("blockedUsersModal");
    const blockedList  = document.getElementById("blockedUsersModalList");
    const blockSearch  = document.getElementById("blockUserSearchInput");

    function updateBlockedSummary(count) {
      const s = document.getElementById("blockedUsersSummary");
      if (s) s.textContent = `View and manage users you've blocked (${count} blocked)`;
    }

    async function loadBlockCandidates(query = "") {
      if (!blockedList) return;
      blockedList.innerHTML = '<p style="color:var(--text-3);margin:0;">Loading users...</p>';
      const res = await fetch("/api/settings/block-candidates?q=" + encodeURIComponent(query), {
        credentials: "same-origin",
        headers: { "Accept": "application/json" }
      });
      const data = await res.json().catch(() => ({}));
      if (!res.ok || !data.ok) {
        blockedList.innerHTML = '<p style="color:#fca5a5;margin:0;">Could not load users.</p>';
        return;
      }
      const users = Array.isArray(data.users) ? data.users : [];
      if (users.length === 0) {
        blockedList.innerHTML = '<p style="color:var(--text-3);margin:0;">No matching users found.</p>';
        return;
      }
      blockedList.innerHTML = users.map(u => `
        <div class="settings-list-row">
          <div style="min-width:0;">
            <div style="font-weight:700;color:var(--text-1);">${escHtml(u.name)}${u.handle ? ' <span style="color:var(--text-3);font-weight:400;">@' + escHtml(u.handle) + '</span>' : ''}</div>
            <div style="font-size:0.78rem;color:var(--text-3);">${escHtml(u.community_label || "")}</div>
          </div>
          <button type="button"
                  class="${u.blocked ? "btn-primary" : "btn-secondary"} js-toggle-block"
                  data-user-id="${Number(u.id)}"
                  data-blocked="${u.blocked ? "1" : "0"}">
            ${u.blocked ? "Unblock" : "Block"}
          </button>
        </div>
      `).join("");

      blockedList.querySelectorAll(".js-toggle-block").forEach(btn => {
        btn.addEventListener("click", async () => {
          const targetId = Number(btn.dataset.userId);
          const currentlyBlocked = btn.dataset.blocked === "1";
          const action = currentlyBlocked ? "unblock" : "block";
          const { ok, data } = await postJson("/api/settings/blocked-users", {
            action,
            target_user_id: targetId
          });
          if (!ok) {
            showToast(data.error || "Could not update block list.", true);
            return;
          }
          blockedIds = Array.isArray(data.blocked_user_ids) ? data.blocked_user_ids : [];
          updateBlockedSummary(blockedIds.length);
          showToast(data.message || "Updated.");
          loadBlockCandidates(blockSearch?.value || "");
        });
      });
    }

    document.getElementById("manageBlockedBtn")?.addEventListener("click", () => {
      blockedModal?.classList.add("open");
      loadBlockCandidates(blockSearch?.value || "");
    });
    if (blockSearch) {
      let blockTimer = null;
      blockSearch.addEventListener("input", () => {
        clearTimeout(blockTimer);
        blockTimer = setTimeout(() => loadBlockCandidates(blockSearch.value), 200);
      });
    }

    // ── Muted Keywords Modal (Real-Time) ─────────────────────────────────────
    const keywordsModal = document.getElementById("mutedKeywordsModal");
    const keywordsChips = document.getElementById("mutedKeywordsChips");
    const addKwForm     = document.getElementById("addKeywordForm");

    function renderMutedKeywords() {
      const summary = document.getElementById("mutedKeywordsSummary");
      if (summary) summary.textContent = `Hide posts containing specific keywords (${mutedKeywords.length} muted)`;
      if (!keywordsChips) return;
      if (mutedKeywords.length === 0) {
        keywordsChips.innerHTML = '<p style="color:var(--text-3);margin:0;font-size:0.86rem;">No keywords muted yet.</p>';
        return;
      }
      keywordsChips.innerHTML = mutedKeywords.map(kw => `
        <span class="kw-chip">
          ${escHtml(kw)}
          <button type="button" class="js-remove-kw" data-kw="${escHtml(kw)}" aria-label="Remove keyword">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </span>
      `).join("");

      keywordsChips.querySelectorAll(".js-remove-kw").forEach(btn => {
        btn.addEventListener("click", async () => {
          const kw = btn.dataset.kw || "";
          const { ok, data } = await postJson("/api/settings/muted-keywords", { action: "remove", keyword: kw });
          if (!ok) {
            showToast(data.error || "Could not remove keyword.", true);
            return;
          }
          mutedKeywords = Array.isArray(data.muted_keywords) ? data.muted_keywords : [];
          renderMutedKeywords();
          showToast(data.message || "Keyword removed.");
        });
      });
    }

    document.getElementById("manageKeywordsBtn")?.addEventListener("click", () => {
      renderMutedKeywords();
      keywordsModal?.classList.add("open");
    });

    if (addKwForm) {
      addKwForm.addEventListener("submit", async (e) => {
        e.preventDefault();
        const inp = document.getElementById("newKeywordInput");
        const kw = (inp?.value || "").trim();
        if (!kw) return;
        const { ok, data } = await postJson("/api/settings/muted-keywords", { action: "add", keyword: kw });
        if (!ok) {
          showToast(data.error || "Could not mute keyword.", true);
          return;
        }
        if (inp) inp.value = "";
        mutedKeywords = Array.isArray(data.muted_keywords) ? data.muted_keywords : [];
        renderMutedKeywords();
        showToast(data.message || "Keyword muted.");
      });
    }

    // ── Delete Account Confirmation Modal ────────────────────────────────────
    const deleteModal = document.getElementById("deleteAccountModal");
    document.getElementById("openDeleteAccountBtn")?.addEventListener("click", () => {
      deleteModal?.classList.add("open");
    });

    document.getElementById("deleteAccountForm")?.addEventListener("submit", async (e) => {
      e.preventDefault();
      const pw = document.getElementById("deleteConfirmPassword")?.value || "";
      const btn = document.getElementById("confirmDeleteAccountBtn");
      if (btn) btn.disabled = true;
      try {
        const { ok, data } = await postJson("/api/settings/delete-account", { password: pw });
        if (!ok) {
          showToast(data.error || "Could not delete account.", true);
          return;
        }
        showToast(data.message || "Account deleted.");
        window.location.href = data.redirect || "/signup";
      } finally {
        if (btn) btn.disabled = false;
      }
    });
  });
</script>
<?php $this->endSection(); ?>
