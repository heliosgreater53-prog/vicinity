<?php $this->extend('layouts.main'); ?>

<?php $this->section('container_class'); ?>about-container<?php $this->endSection(); ?>

<?php $this->section('styles'); ?>
<style>
  .support-wrap { max-width: 820px; margin: 0 auto; padding: 20px 10px 40px; }
  .support-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r-2xl);
    padding: 26px 28px;
    box-shadow: var(--shadow-sm);
    margin-bottom: 18px;
  }
  .support-tabs { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 14px; }
  .support-tab {
    padding: 7px 14px;
    border-radius: var(--r-full);
    border: 1px solid var(--border);
    background: var(--surface-2);
    color: var(--text-2);
    text-decoration: none;
    font-weight: 600;
    font-size: 13px;
  }
  .support-tab.active, .support-tab:hover { background: var(--accent); border-color: var(--accent); color: #fff; }
  .faq-item {
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    margin-bottom: 10px;
    overflow: hidden;
    background: var(--surface-2);
  }
  .faq-q {
    width: 100%;
    text-align: left;
    padding: 14px 16px;
    border: none;
    background: transparent;
    color: var(--text-1);
    font-weight: 700;
    font-size: 14px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
    font-family: inherit;
  }
  .faq-a { padding: 0 16px 14px; color: var(--text-2); font-size: 13.5px; line-height: 1.6; display: none; }
  .faq-item.open .faq-a { display: block; }
  .faq-item.open .faq-q i { transform: rotate(180deg); }
  .sup-field { margin-bottom: 14px; }
  .sup-field label { display: block; font-size: 12.5px; font-weight: 700; color: var(--text-2); margin-bottom: 6px; }
  .sup-field input, .sup-field select, .sup-field textarea {
    width: 100%;
    padding: 10px 12px;
    border: 1.5px solid var(--border);
    border-radius: var(--r-md);
    background: var(--surface-2);
    color: var(--text-1);
    font-family: inherit;
    font-size: 13.5px;
  }
</style>
<?php $this->endSection(); ?>

<?php
  $mode = $mode ?? 'help';
  $me = auth()->user();
?>

<div class="support-wrap">
  <div class="support-card">
    <h1 style="margin:0 0 6px;color:var(--text-1);">
      <?php if ($mode === 'contact'): ?>
        <i class="fa-solid fa-envelope" style="color:var(--accent);margin-right:8px;"></i>Contact Us
      <?php elseif ($mode === 'bug'): ?>
        <i class="fa-solid fa-bug" style="color:#ef4444;margin-right:8px;"></i>Report a Bug
      <?php else: ?>
        <i class="fa-solid fa-circle-question" style="color:var(--accent);margin-right:8px;"></i>Help Center
      <?php endif; ?>
    </h1>
    <p style="margin:0;color:var(--text-2);">Get quick answers, reach the Vicinity team, or report an issue directly to our database.</p>
    <div class="support-tabs">
      <a href="/help" class="support-tab<?= $mode === 'help' ? ' active' : '' ?>">Help Center / FAQ</a>
      <a href="/contact" class="support-tab<?= $mode === 'contact' ? ' active' : '' ?>">Contact Us</a>
      <a href="/report-bug" class="support-tab<?= $mode === 'bug' ? ' active' : '' ?>">Report a Bug</a>
      <a href="/terms" class="support-tab">Terms</a>
      <a href="/privacy" class="support-tab">Privacy</a>
    </div>
  </div>

  <?php if ($mode === 'help'): ?>
    <div class="support-card">
      <h2 style="margin:0 0 14px;font-size:1.1rem;color:var(--text-1);">Frequently Asked Questions</h2>
      <?php
        $faqs = [
          ['How do I sell or swap an item?', 'Open the Vicinity Store from the sidebar, click "List an Item", choose For Sale / Swap / Free, upload photos, and publish. Neighbors can message you directly or share your listing.'],
          ['How do verified badges work?', 'Visit the Verification Center (/verification) to submit proof for your personal profile or business. Badges are only displayed once approved — never hardcoded.'],
          ['How do polls work on posts?', 'When creating a post (/posts/create), toggle "Attach a Poll", add 2–6 options, and choose a duration. Votes update live across the community feed.'],
          ['How do Custom Saved Collections work?', 'Save any post, business, event, or Store listing, then go to your Saved page (/saved) to create custom folders (e.g., "Weekend Spots") and organize bookmarks.'],
          ['What is Community Pulse?', 'Community Pulse (/pulse) is the live utility & alert board for power, water, roads, internet, and security alerts. Neighbors tap "Still happening" or "Resolved" to keep status accurate.'],
          ['How do I leave a business review?', 'Open any business listing and scroll to the Customer Reviews section to rate 1–5 stars, write your review, and see replies from the business owner.'],
        ];
      ?>
      <?php foreach ($faqs as $idx => [$q, $a]): ?>
        <div class="faq-item<?= $idx === 0 ? ' open' : '' ?>">
          <button type="button" class="faq-q" onclick="this.parentElement.classList.toggle('open')">
            <span><?= e($q) ?></span>
            <i class="fa-solid fa-chevron-down" style="transition:transform .2s;"></i>
          </button>
          <div class="faq-a"><?= e($a) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="support-card">
      <form id="supportForm">
        <input type="hidden" id="supType" value="<?= e($mode === 'bug' ? 'bug' : 'contact') ?>" />
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
          <div class="sup-field">
            <label for="supName">Your Name *</label>
            <input type="text" id="supName" value="<?= e($me->name ?? '') ?>" required />
          </div>
          <div class="sup-field">
            <label for="supEmail">Email Address *</label>
            <input type="email" id="supEmail" value="<?= e($me->email ?? '') ?>" required />
          </div>
        </div>
        <div class="sup-field">
          <label for="supSubject"><?= $mode === 'bug' ? 'Bug Summary *' : 'Subject *' ?></label>
          <input type="text" id="supSubject" placeholder="<?= $mode === 'bug' ? 'e.g., Poll button did not respond on mobile' : 'How can we help?' ?>" required />
        </div>
        <?php if ($mode === 'bug'): ?>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            <div class="sup-field">
              <label for="supUrl">Page URL (optional)</label>
              <input type="text" id="supUrl" placeholder="/store or /home" />
            </div>
            <div class="sup-field">
              <label for="supSeverity">Severity</label>
              <select id="supSeverity">
                <option value="low">Low — minor visual quirk</option>
                <option value="medium" selected>Medium — feature hiccup</option>
                <option value="high">High — blocking issue</option>
              </select>
            </div>
          </div>
        <?php endif; ?>
        <div class="sup-field">
          <label for="supMessage"><?= $mode === 'bug' ? 'Steps to Reproduce & Details *' : 'Message *' ?></label>
          <textarea id="supMessage" rows="5" placeholder="Please share as much helpful detail as possible..." required></textarea>
        </div>
        <div id="supFeedback" style="font-size:13px;font-weight:600;margin-bottom:10px;display:none;"></div>
        <button type="submit" id="supSubmitBtn" class="support-tab active" style="border:none;cursor:pointer;padding:10px 20px;">
          <i class="fa-solid fa-paper-plane"></i> <?= $mode === 'bug' ? 'Submit Bug Report' : 'Send Message' ?>
        </button>
      </form>
    </div>
  <?php endif; ?>
</div>

<?php $this->section('scripts'); ?>
<script>
  document.getElementById("supportForm")?.addEventListener("submit", async (e) => {
    e.preventDefault();
    const btn = document.getElementById("supSubmitBtn");
    const fb = document.getElementById("supFeedback");
    btn.disabled = true;
    fb.style.display = "none";
    try {
      const payload = {
        type: document.getElementById("supType").value,
        name: document.getElementById("supName").value.trim(),
        email: document.getElementById("supEmail").value.trim(),
        subject: document.getElementById("supSubject").value.trim(),
        message: document.getElementById("supMessage").value.trim(),
        page_url: document.getElementById("supUrl")?.value.trim() || "",
        severity: document.getElementById("supSeverity")?.value || "medium"
      };
      const res = await fetch("/api/support/submit", {
        method: "POST",
        credentials: "same-origin",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(payload)
      });
      const data = await res.json();
      fb.style.display = "block";
      fb.style.color = res.ok ? "#16a34a" : "#ef4444";
      fb.textContent = data.message || data.error || "Submitted.";
      if (res.ok) document.getElementById("supportForm").reset();
    } finally {
      btn.disabled = false;
    }
  });
</script>
<?php $this->endSection(); ?>
