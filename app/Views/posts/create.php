<?php $this->extend('layouts.main'); ?>

<?php $this->section('container_class'); ?>feed-container<?php $this->endSection(); ?>

<?php $this->section('styles'); ?>
<style>
  .media-preview-chip {
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 8px 12px;
    border-radius: 12px;
    background: var(--surface-2);
    border: 1px solid var(--border);
    color: var(--text-1);
    font-size: 13px;
    font-weight: 600;
    max-width: 100%;
  }
  .media-preview-chip video {
    width: 120px;
    height: 72px;
    border-radius: 8px;
    background: #000;
    object-fit: cover;
  }
  .media-preview-remove {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    border: none;
    background: rgba(0, 0, 0, 0.65);
    color: #fff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 12px;
    flex-shrink: 0;
  }
  .media-preview-remove:hover {
    background: #ef4444;
  }
  .post-video-wrap {
    margin: 14px -18px -12px;
    width: calc(100% + 36px);
    background: #000;
    border-top: 1px solid var(--border-light);
    overflow: hidden;
  }
  .post-video-wrap video {
    width: 100%;
    max-height: 520px;
    display: block;
  }
  .post-doc-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-top: 12px;
    padding: 12px 14px;
    border-radius: 12px;
    background: var(--surface-2);
    border: 1.5px solid var(--border-light);
    text-decoration: none;
    color: var(--text-1);
  }
  .post-doc-left {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 0;
  }
  .post-doc-icon {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: var(--accent-light);
    color: var(--accent-dark);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
  }
  .post-doc-name {
    font-size: 13.5px;
    font-weight: 700;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .post-doc-sub {
    font-size: 11.5px;
    color: var(--text-3);
  }
  .create-toast {
    position: fixed;
    top: 84px;
    right: 24px;
    z-index: 9400;
    background: var(--surface);
    color: var(--text-1);
    border: 1px solid var(--accent);
    border-left: 4px solid var(--accent);
    border-radius: 10px;
    padding: 10px 14px;
    font-size: 13px;
    font-weight: 600;
    box-shadow: 0 10px 26px rgba(0, 0, 0, 0.22);
  }
  .create-toast.error {
    border-color: #ef4444;
    border-left-color: #ef4444;
    color: #fca5a5;
  }
</style>
<?php $this->endSection(); ?>

        <div class="feed-content">
          <!-- Create Post Hero -->
          <section class="create-hero">
            <div class="create-hero-content">
              <h1>Create a Post</h1>
              <p class="create-hero-subtitle">
                Share updates, ask questions, or announce events to your
                neighbors
              </p>
            </div>
            <div class="create-hero-icon">
              <i class="fa-solid fa-pen-to-square"></i>
            </div>
          </section>

          <!-- Breadcrumbs -->
          <nav class="create-breadcrumbs" aria-label="Breadcrumb">
            <a href="/home">Home</a>
            <i class="fa-solid fa-chevron-right"></i>
            <a href="#">Create Post</a>
          </nav>

          <!-- Create Post Form -->
          <div class="create-form-container">
            <form action="/posts" method="POST" class="create-form" id="postForm" enctype="multipart/form-data">
              <?= csrf_field() ?>

              <div class="form-section">
                <h3 class="section-title">Post Content</h3>

                <div class="form-group">
                  <label for="postType" class="field-label">Post Type *</label>
                  <div class="field-container">
                    <select id="postType" name="type">
                      <option value="general">General Discussion</option>
                      <option value="notice">Notice / Announcement</option>
                      <option value="event">Event</option>
                      <option value="business">Local Business</option>
                      <option value="lostfound">Lost & Found</option>
                      <option value="recommendation">Recommendation</option>
                      <option value="question">Question</option>
                      <option value="safety">Safety Alert</option>
                    </select>
                  </div>
                </div>

                <div class="form-group">
                  <label for="postTitle" class="field-label">Title</label>
                  <div class="field-container">
                    <input
                      type="text"
                      id="postTitle"
                      name="title"
                      maxlength="120"
                      value="<?= e(old('title')) ?>"
                      placeholder="What's happening in your community?"
                    />
                  </div>
                  <p class="field-hint">
                    Clear, engaging title (max 120 characters)
                  </p>
                </div>

                <div class="form-group">
                  <label for="postContent" class="field-label">Content *</label>
                  <div class="field-container textarea-container">
                    <textarea
                      id="postContent"
                      name="content"
                      rows="6"
                      maxlength="2000"
                      placeholder="Write your post here..."
                      required
                    ><?= e(old('content')) ?></textarea>
                  </div>
                  <p class="field-hint">
                    Share details, ask questions, or start a discussion (max 2000 characters)
                  </p>
                </div>

                <div class="form-group">
                  <label class="field-label">Post To</label>
                  <div class="field-container">
                    <?php $selDest = (string) ($selectedDestination ?? 'feed'); ?>
                    <select id="postDestination" name="destination">
                      <option value="feed" <?= $selDest === 'feed' ? 'selected' : '' ?>>Main Community Feed</option>
                      <?php if (!empty($communities)): ?>
                        <optgroup label="Your Groups">
                          <?php foreach ($communities as $community): ?>
                            <option value="<?= (int) $community->id ?>" <?= $selDest === (string) ((int) $community->id) ? 'selected' : '' ?>>
                              <?= e($community->name) ?>
                            </option>
                          <?php endforeach; ?>
                        </optgroup>
                      <?php endif; ?>
                    </select>
                  </div>
                  <p class="field-hint">Choose where this post will appear</p>
                </div>
              </div>

              <div class="form-section">
                <h3 class="section-title">Attachments</h3>

                <div class="attachment-options">
                  <label class="attachment-btn">
                    <input
                      type="file"
                      id="postImages"
                      accept="image/jpeg,image/png,image/gif,image/webp"
                      class="file-input"
                    />
                    <i class="fa-solid fa-image"></i>
                    <span>Add Photo</span>
                  </label>
                  <label class="attachment-btn">
                    <input
                      type="file"
                      id="postVideo"
                      accept="video/mp4,video/webm,video/ogg,video/quicktime,.mp4,.webm,.ogv,.mov"
                      class="file-input"
                    />
                    <i class="fa-solid fa-video"></i>
                    <span>Add Video</span>
                  </label>
                  <label class="attachment-btn">
                    <input
                      type="file"
                      id="postDocument"
                      accept=".pdf,.doc,.docx,.txt,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                      class="file-input"
                    />
                    <i class="fa-solid fa-file"></i>
                    <span>Add Document</span>
                  </label>
                </div>

                <div id="uploadProgressMsg" role="status" aria-live="polite" style="display:none;margin-top:10px;padding:10px 12px;border-radius:10px;background:var(--surface-2);border:1px solid var(--border);font-size:12.5px;color:var(--text-1);"></div>
                <div class="media-preview" id="mediaPreview" style="display:flex;flex-wrap:wrap;gap:10px;margin-top:10px;"></div>

                <input type="hidden" name="media_url" id="postMediaUrl" value="" />
                <input type="hidden" name="media_data" id="postMediaData" value="" />
                <input type="hidden" name="video_url" id="postVideoUrl" value="" />
                <input type="hidden" name="document_url" id="postDocumentUrl" value="" />
                <input type="hidden" name="document_name" id="postDocumentName" value="" />

                <p class="field-hint">
                  Photos (JPG/PNG/GIF/WebP, max 6 MB), Video (MP4/WebM/MOV/OGG, max 50 MB), Document (PDF/DOC/DOCX/TXT, max 10 MB)
                </p>
              </div>

              <!-- Real-Time Poll Composer Section -->
              <div class="form-section" id="pollComposerSection">
                <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:10px;">
                  <h3 class="section-title" style="margin:0;"><i class="fa-solid fa-square-poll-vertical" style="color:var(--accent);margin-right:6px;"></i>Interactive Poll</h3>
                  <label class="checkbox-option" style="cursor:pointer;">
                    <input type="checkbox" id="pollEnabledChk" name="poll_enabled" value="1" />
                    <span class="checkbox-custom"></span>
                    <span style="font-weight:700;">Attach a Poll</span>
                  </label>
                </div>
                <div id="pollBuilderBody" style="display:none;background:var(--surface-2);border:1px solid var(--border);border-radius:14px;padding:16px;">
                  <div class="form-group" style="margin-bottom:12px;">
                    <label for="pollQuestionInput" class="field-label">Poll Question</label>
                    <div class="field-container">
                      <input type="text" id="pollQuestionInput" name="poll_question" maxlength="255" placeholder="e.g., What day works best for the estate cleanup?" />
                    </div>
                  </div>
                  <div class="form-group" style="margin-bottom:10px;">
                    <label class="field-label">Options (2 to 6)</label>
                    <div id="pollOptionsContainer" style="display:flex;flex-direction:column;gap:8px;">
                      <div class="poll-opt-row" style="display:flex;gap:8px;align-items:center;">
                        <input type="text" name="poll_options[]" maxlength="160" placeholder="Option 1" class="poll-opt-input" style="flex:1;padding:9px 12px;border-radius:10px;border:1.5px solid var(--border);background:var(--surface);color:var(--text-1);font-family:inherit;" />
                      </div>
                      <div class="poll-opt-row" style="display:flex;gap:8px;align-items:center;">
                        <input type="text" name="poll_options[]" maxlength="160" placeholder="Option 2" class="poll-opt-input" style="flex:1;padding:9px 12px;border-radius:10px;border:1.5px solid var(--border);background:var(--surface);color:var(--text-1);font-family:inherit;" />
                      </div>
                    </div>
                    <button type="button" id="addPollOptionBtn" style="margin-top:8px;padding:7px 14px;border-radius:999px;border:1.5px dashed var(--accent);background:transparent;color:var(--accent);font-weight:700;font-size:12.5px;cursor:pointer;font-family:inherit;">
                      <i class="fa-solid fa-plus"></i> Add Option
                    </button>
                  </div>
                  <div style="display:flex;flex-wrap:wrap;gap:14px;align-items:center;margin-top:12px;">
                    <label class="checkbox-option" style="font-size:13px;">
                      <input type="checkbox" id="pollMultipleChk" name="poll_multiple" value="1" />
                      <span class="checkbox-custom"></span>
                      <span>Allow multiple choices</span>
                    </label>
                    <div style="display:flex;align-items:center;gap:8px;margin-left:auto;">
                      <label for="pollDuration" style="font-size:12.5px;font-weight:600;color:var(--text-2);">Duration:</label>
                      <select id="pollDuration" name="poll_duration_hours" style="padding:6px 10px;border-radius:8px;border:1px solid var(--border);background:var(--surface);color:var(--text-1);font-family:inherit;font-size:12.5px;">
                        <option value="24" selected>1 day</option>
                        <option value="72">3 days</option>
                        <option value="168">7 days</option>
                        <option value="0">Never ends</option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>

              <div class="form-section">
                <h3 class="section-title">Post Settings</h3>

                <div class="setting-group">
                  <div class="setting-info">
                    <h4>Allow Comments</h4>
                    <p>Let neighbors reply to your post</p>
                  </div>
                  <div class="setting-control">
                    <label class="checkbox-option">
                      <input type="checkbox" id="allowCommentsChk" name="allowComments" value="1" checked />
                      <span class="checkbox-custom"></span>
                      <span>Enable comments</span>
                    </label>
                  </div>
                </div>

                <div class="setting-group">
                  <div class="setting-info">
                    <h4>Anonymous Post</h4>
                    <p>Hide your name and @handle from the post everywhere</p>
                  </div>
                  <div class="setting-control">
                    <label class="checkbox-option">
                      <input type="checkbox" id="anonymousPostChk" name="anonymousPost" value="1" />
                      <span class="checkbox-custom"></span>
                      <span>Post anonymously</span>
                    </label>
                  </div>
                </div>

                <div class="setting-group">
                  <div class="setting-info">
                    <h4>Notify Group Members</h4>
                    <p>Send real-time notifications when this post is published</p>
                  </div>
                  <div class="setting-control">
                    <label class="checkbox-option">
                      <input type="checkbox" id="notifyMembersChk" name="notifyMembers" value="1" checked />
                      <span class="checkbox-custom"></span>
                      <span>Send notifications</span>
                    </label>
                  </div>
                </div>
              </div>

              <div class="form-actions">
                <a href="/home" class="btn-secondary">Cancel</a>
                <button type="button" class="btn-ghost" id="saveDraft">
                  <i class="fa-solid fa-floppy-disk"></i> Save Draft
                </button>
                <button type="submit" class="btn-primary" id="publishPostBtn">
                  <i class="fa-solid fa-paper-plane"></i> Publish Post
                </button>
              </div>
            </form>
          </div>

          <!-- Preview Section -->
          <div class="preview-section" id="previewSection">
            <h2 class="preview-title">Post Preview</h2>
            <article class="post preview-card" id="previewCard">
              <div class="post-header">
                <div class="post-user-info">
                  <div class="post-profile" id="previewProfile">
                    <p class="profile-initials"><?= e(strtoupper(substr(auth()->user()->name ?? 'JD', 0, 2))) ?></p>
                  </div>
                  <div class="post-info">
                    <p class="name" id="previewAuthor"><?= e(auth()->user()->name ?? 'John Doe') ?></p>
                    <p class="post-meta" id="previewMeta">
                      Main Community Feed &bull; Just now
                    </p>
                  </div>
                </div>
                <span class="post-tag" id="previewTag">General Discussion</span>
              </div>
              <div class="post-content">
                <p class="post-text" id="previewText">
                  Start writing to see a preview...
                </p>
                <div class="post-image" id="previewMedia" style="display:none;"></div>
                <div class="post-video-wrap" id="previewVideoWrap" style="display:none;"></div>
                <div id="previewDocWrap" style="display:none;"></div>
                <div id="previewPollWrap" style="display:none;margin-top:12px;padding:14px;border-radius:12px;background:var(--surface-2);border:1px solid var(--border);"></div>
              </div>
              <div class="post-actions">
                <button type="button" class="post-action-btn">
                  <i class="fa-regular fa-thumbs-up"></i>
                  <span>0 Likes</span>
                </button>
                <button type="button" class="post-action-btn" id="previewCommentBtn">
                  <i class="fa-regular fa-comment"></i>
                  <span>0 Comments</span>
                </button>
                <button type="button" class="post-action-btn">
                  <i class="fa-solid fa-share-nodes"></i>
                  <span>Share</span>
                </button>
              </div>
            </article>
          </div>
        </div>

<?php $this->section('scripts'); ?>
<script>
  (function () {
    const csrfToken      = "<?= csrf_token() ?>";
    const DRAFT_KEY      = "vicinity_post_draft_v1_<?= (int) (auth()->id() ?? 0) ?>";
    const destSelect     = document.getElementById("postDestination");
    const postForm       = document.getElementById("postForm");
    const postType       = document.getElementById("postType");
    const postTitle      = document.getElementById("postTitle");
    const postContent    = document.getElementById("postContent");
    const allowCommChk   = document.getElementById("allowCommentsChk");
    const anonCheckbox   = document.getElementById("anonymousPostChk");
    const notifyMemChk   = document.getElementById("notifyMembersChk");
    const publishBtn     = document.getElementById("publishPostBtn");
    const saveDraftBtn   = document.getElementById("saveDraft");
    const progressEl     = document.getElementById("uploadProgressMsg");

    const postImages     = document.getElementById("postImages");
    const postVideo      = document.getElementById("postVideo");
    const postDocument   = document.getElementById("postDocument");
    const postMediaUrl   = document.getElementById("postMediaUrl");
    const postMediaData  = document.getElementById("postMediaData");
    const postVideoUrl   = document.getElementById("postVideoUrl");
    const postDocUrl     = document.getElementById("postDocumentUrl");
    const postDocName    = document.getElementById("postDocumentName");

    const mediaPreview     = document.getElementById("mediaPreview");
    const previewTag       = document.getElementById("previewTag");
    const previewText      = document.getElementById("previewText");
    const previewMeta      = document.getElementById("previewMeta");
    const previewAuthor    = document.getElementById("previewAuthor");
    const previewProfile   = document.getElementById("previewProfile");
    const previewMedia     = document.getElementById("previewMedia");
    const previewVideoWrap = document.getElementById("previewVideoWrap");
    const previewDocWrap   = document.getElementById("previewDocWrap");
    const previewCommBtn   = document.getElementById("previewCommentBtn");

    const defaultAuthor  = "<?= e(auth()->user()->name ?? 'John Doe') ?>";
    const defaultHandle  = "<?= e(!empty(auth()->user()->handle) ? '@' . ltrim((string) auth()->user()->handle, '@') : '') ?>";
    const defaultInitial = "<?= e(strtoupper(substr(auth()->user()->name ?? 'JD', 0, 2))) ?>";

    let pendingUploads = 0;

    const typeLabels = {
      "": "General Discussion",
      general: "General Discussion",
      notice: "Notice / Announcement",
      event: "Event",
      business: "Local Business",
      lostfound: "Lost & Found",
      recommendation: "Recommendation",
      question: "Question",
      safety: "Safety Alert"
    };

    function escapeHTML(str) {
      return String(str == null ? "" : str).replace(/[&<>'"]/g, tag => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;'
      }[tag] || tag));
    }

    function showToast(msg, isError = false) {
      const el = document.createElement("div");
      el.className = "create-toast" + (isError ? " error" : "");
      el.textContent = msg;
      document.body.appendChild(el);
      setTimeout(() => el.remove(), 3200);
    }

    function arrayBufferToBase64(buffer) {
      const bytes = new Uint8Array(buffer);
      const step = 0x8000;
      let binary = "";
      for (let i = 0; i < bytes.length; i += step) {
        binary += String.fromCharCode.apply(null, bytes.subarray(i, i + step));
      }
      return btoa(binary);
    }

    function setUploadBusy(delta, label, pct) {
      pendingUploads = Math.max(0, pendingUploads + delta);
      updateUploadProgressUI(label, pct);
    }

    function updateUploadProgressUI(label, pct) {
      const safePct = Math.max(0, Math.min(100, Math.round(Number(pct) || 0)));
      if (progressEl) {
        if (pendingUploads > 0) {
          progressEl.style.display = "block";
          progressEl.innerHTML =
            `<div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:6px;">` +
            `<span style="display:flex;align-items:center;gap:6px;font-weight:600;color:var(--accent);"><i class="fa-solid fa-spinner fa-spin"></i> ${escapeHTML(label || "Uploading attachment...")}</span>` +
            `<span style="font-weight:700;color:var(--text-1);">${safePct}%</span>` +
            `</div>` +
            `<div style="width:100%;height:6px;border-radius:999px;background:var(--surface);overflow:hidden;border:1px solid var(--border);">` +
            `<div style="width:${safePct}%;height:100%;background:var(--accent);border-radius:999px;transition:width 0.12s ease;"></div>` +
            `</div>`;
        } else {
          progressEl.style.display = "none";
          progressEl.innerHTML = "";
        }
      }
      if (publishBtn) {
        publishBtn.disabled = pendingUploads > 0;
        publishBtn.innerHTML = pendingUploads > 0
          ? `<i class="fa-solid fa-spinner fa-spin"></i> Uploading ${safePct}%`
          : '<i class="fa-solid fa-paper-plane"></i> Publish Post';
      }
    }

    function sendFormChunk(formData, onProgress) {
      return new Promise((resolve, reject) => {
        const xhr = new XMLHttpRequest();
        xhr.open("POST", "/api/posts/upload-media", true);
        xhr.withCredentials = true;
        xhr.setRequestHeader("X-CSRF-TOKEN", csrfToken);
        xhr.setRequestHeader("Accept", "application/json");
        xhr.upload.onprogress = function (e) {
          if (e.lengthComputable && typeof onProgress === "function") {
            onProgress(e.loaded, e.total);
          }
        };
        xhr.onload = function () {
          let data = {};
          try {
            data = JSON.parse(xhr.responseText || "{}");
          } catch (_) {}
          resolve({ status: xhr.status, ok: xhr.status >= 200 && xhr.status < 300, data });
        };
        xhr.onerror = function () {
          reject(new Error("Network error"));
        };
        xhr.send(formData);
      });
    }

    async function uploadAttachment(kind, file) {
      const CHUNK_SIZE = 512 * 1024;
      const totalSize = Math.max(1, file.size);
      const totalChunks = Math.max(1, Math.ceil(totalSize / CHUNK_SIZE));
      const uploadId = "u_" + Date.now().toString(36) + "_" + Math.random().toString(36).slice(2, 10);
      const label = `Uploading ${kind}: ${file.name}`;

      setUploadBusy(1, `${label} — 0%`, 0);
      try {
        let finalData = null;
        for (let idx = 0; idx < totalChunks; idx++) {
          const start = idx * CHUNK_SIZE;
          const end = Math.min(totalSize, start + CHUNK_SIZE);
          const sliceLen = end - start;
          const buf = await file.slice(start, end).arrayBuffer();
          const b64 = arrayBufferToBase64(buf);

          const fd = new FormData();
          fd.append("_csrf_token", csrfToken);
          fd.append("kind", kind);
          fd.append("filename", file.name);
          fd.append("upload_id", uploadId);
          fd.append("chunk_index", String(idx));
          fd.append("total_chunks", String(totalChunks));
          fd.append("chunk_b64", b64);

          const resp = await sendFormChunk(fd, (loaded, total) => {
            const ratio = total > 0 ? Math.min(1, loaded / total) : 0;
            const uploadedBytes = start + ratio * sliceLen;
            const pct = Math.min(99, Math.round((uploadedBytes / totalSize) * 100));
            updateUploadProgressUI(`${label} — ${pct}%`, pct);
          });

          if (!resp.ok || !resp.data || !resp.data.ok) {
            showToast((resp.data && resp.data.error) || `Could not upload ${kind}.`, true);
            return null;
          }

          const completedPct = idx === totalChunks - 1 ? 100 : Math.min(99, Math.round((end / totalSize) * 100));
          updateUploadProgressUI(`${label} — ${completedPct}%`, completedPct);
          finalData = resp.data;
        }
        return finalData;
      } catch (err) {
        showToast(`Network error uploading ${kind}.`, true);
        return null;
      } finally {
        setUploadBusy(-1, "", 0);
      }
    }

    function renderAttachmentTray() {
      if (!mediaPreview) return;
      const chips = [];

      const imgSrc = postMediaUrl?.value || postMediaData?.value || "";
      if (imgSrc) {
        chips.push(`
          <div class="media-preview-chip">
            <img src="${escapeHTML(imgSrc)}" alt="Photo" style="width:76px;height:56px;object-fit:cover;border-radius:8px;" />
            <span>Photo ready</span>
            <button type="button" class="media-preview-remove" data-clear="image" aria-label="Remove photo"><i class="fa-solid fa-xmark"></i></button>
          </div>
        `);
        if (previewMedia) {
          previewMedia.style.display = "";
          previewMedia.innerHTML = `<img src="${escapeHTML(imgSrc)}" alt="Post preview image" />`;
        }
      } else if (previewMedia) {
        previewMedia.style.display = "none";
        previewMedia.innerHTML = "";
      }

      const vidSrc = postVideoUrl?.value || "";
      if (vidSrc) {
        chips.push(`
          <div class="media-preview-chip">
            <video src="${escapeHTML(vidSrc)}" muted></video>
            <span>Video attached</span>
            <button type="button" class="media-preview-remove" data-clear="video" aria-label="Remove video"><i class="fa-solid fa-xmark"></i></button>
          </div>
        `);
        if (previewVideoWrap) {
          previewVideoWrap.style.display = "";
          previewVideoWrap.innerHTML = `<video src="${escapeHTML(vidSrc)}" controls preload="metadata"></video>`;
        }
      } else if (previewVideoWrap) {
        previewVideoWrap.style.display = "none";
        previewVideoWrap.innerHTML = "";
      }

      const docSrc  = postDocUrl?.value || "";
      const docLbl  = postDocName?.value || "Attached Document";
      if (docSrc) {
        chips.push(`
          <div class="media-preview-chip">
            <i class="fa-solid fa-file-lines" style="color:var(--accent);font-size:18px;"></i>
            <span>${escapeHTML(docLbl)}</span>
            <button type="button" class="media-preview-remove" data-clear="document" aria-label="Remove document"><i class="fa-solid fa-xmark"></i></button>
          </div>
        `);
        if (previewDocWrap) {
          previewDocWrap.style.display = "";
          previewDocWrap.innerHTML = `
            <div class="post-doc-card">
              <div class="post-doc-left">
                <div class="post-doc-icon"><i class="fa-solid fa-file-lines"></i></div>
                <div>
                  <div class="post-doc-name">${escapeHTML(docLbl)}</div>
                  <div class="post-doc-sub">Attachment ready</div>
                </div>
              </div>
              <i class="fa-solid fa-download" style="color:var(--text-3);"></i>
            </div>
          `;
        }
      } else if (previewDocWrap) {
        previewDocWrap.style.display = "none";
        previewDocWrap.innerHTML = "";
      }

      mediaPreview.innerHTML = chips.join("");
    }

    mediaPreview?.addEventListener("click", (e) => {
      const btn = e.target.closest(".media-preview-remove");
      if (!btn) return;
      const which = btn.dataset.clear;
      if (which === "image") {
        if (postImages) postImages.value = "";
        if (postMediaUrl) postMediaUrl.value = "";
        if (postMediaData) postMediaData.value = "";
      } else if (which === "video") {
        if (postVideo) postVideo.value = "";
        if (postVideoUrl) postVideoUrl.value = "";
      } else if (which === "document") {
        if (postDocument) postDocument.value = "";
        if (postDocUrl) postDocUrl.value = "";
        if (postDocName) postDocName.value = "";
      }
      renderAttachmentTray();
    });

    if (postImages) {
      postImages.addEventListener("change", async function () {
        const file = this.files && this.files[0];
        if (!file) return;
        if (file.size > 6 * 1024 * 1024) {
          showToast("Photo is too large (max 6 MB).", true);
          this.value = "";
          return;
        }
        const up = await uploadAttachment("image", file);
        if (up && up.url) {
          if (postMediaUrl) postMediaUrl.value = up.url;
          if (postMediaData) postMediaData.value = "";
          renderAttachmentTray();
        } else {
          this.value = "";
        }
      });
    }

    if (postVideo) {
      postVideo.addEventListener("change", async function () {
        const file = this.files && this.files[0];
        if (!file) return;
        if (file.size > 50 * 1024 * 1024) {
          showToast("Video exceeds 50 MB limit.", true);
          this.value = "";
          return;
        }
        const up = await uploadAttachment("video", file);
        if (up && up.url) {
          if (postVideoUrl) postVideoUrl.value = up.url;
          renderAttachmentTray();
          showToast("Video uploaded and ready.");
        } else {
          this.value = "";
        }
      });
    }

    if (postDocument) {
      postDocument.addEventListener("change", async function () {
        const file = this.files && this.files[0];
        if (!file) return;
        if (file.size > 10 * 1024 * 1024) {
          showToast("Document exceeds 10 MB limit.", true);
          this.value = "";
          return;
        }
        const up = await uploadAttachment("document", file);
        if (up && up.url) {
          if (postDocUrl) postDocUrl.value = up.url;
          if (postDocName) postDocName.value = up.file_name || file.name;
          renderAttachmentTray();
          showToast("Document attached.");
        } else {
          this.value = "";
        }
      });
    }

    function updatePreview() {
      if (!previewTag || !previewText) return;

      const selectedType = postType ? postType.value : "general";
      previewTag.textContent = typeLabels[selectedType] || "General Discussion";

      if (previewMeta && destSelect) {
        const selOpt    = destSelect.options[destSelect.selectedIndex];
        const destLabel = selOpt ? selOpt.text.trim() : "Main Community Feed";
        previewMeta.innerHTML = escapeHTML(destLabel) + " &bull; Just now";
      }

      const isAnon = Boolean(anonCheckbox && anonCheckbox.checked);
      if (previewAuthor) {
        previewAuthor.innerHTML = isAnon
          ? 'Anonymous Neighbor'
          : `${escapeHTML(defaultAuthor)}${defaultHandle ? ` <span style="font-weight:500;color:var(--text-3);font-size:12px;">${escapeHTML(defaultHandle)}</span>` : ''}`;
      }
      if (previewProfile) {
        previewProfile.innerHTML = `<p class="profile-initials">${isAnon ? '?' : escapeHTML(defaultInitial)}</p>`;
      }

      if (previewCommBtn) {
        const allowComm = !allowCommChk || allowCommChk.checked;
        previewCommBtn.style.opacity = allowComm ? "" : "0.55";
        previewCommBtn.innerHTML = allowComm
          ? '<i class="fa-regular fa-comment"></i><span>0 Comments</span>'
          : '<i class="fa-solid fa-comment-slash"></i><span>Comments off</span>';
      }

      const titleVal   = postTitle   ? postTitle.value.trim()   : "";
      const contentVal = postContent ? postContent.value.trim() : "";

      if (titleVal || contentVal) {
        let html = "";
        if (titleVal) {
          html += `<strong style="display:block;font-size:1.05rem;margin-bottom:0.4rem;color:var(--text-1);">${escapeHTML(titleVal)}</strong>`;
        }
        if (contentVal) {
          html += `<span style="white-space:pre-wrap;color:var(--text-2);">${escapeHTML(contentVal)}</span>`;
        }
        previewText.innerHTML = html;
      } else {
        previewText.innerHTML = "Start writing to see a preview...";
      }
    }

    if (postForm) {
      postForm.addEventListener("input",  updatePreview);
      postForm.addEventListener("change", updatePreview);
      postForm.addEventListener("submit", (e) => {
        if (pendingUploads > 0) {
          e.preventDefault();
          showToast("Please wait for your attachment to finish uploading.", true);
          return;
        }
        try { localStorage.removeItem(DRAFT_KEY); } catch (err) {}
      });
    }

    // Save Draft / Restore Draft
    if (saveDraftBtn) {
      saveDraftBtn.addEventListener("click", () => {
        const draft = {
          type:          postType?.value || "general",
          title:         postTitle?.value || "",
          content:       postContent?.value || "",
          destination:   destSelect?.value || "feed",
          allowComments: Boolean(allowCommChk?.checked),
          anonymousPost: Boolean(anonCheckbox?.checked),
          notifyMembers: Boolean(notifyMemChk?.checked)
        };
        try {
          localStorage.setItem(DRAFT_KEY, JSON.stringify(draft));
          showToast("Post draft saved locally!");
        } catch (err) {
          showToast("Could not save draft.", true);
        }
      });
    }

    try {
      const savedDraftRaw = localStorage.getItem(DRAFT_KEY);
      if (savedDraftRaw && !(postContent?.value || "").trim()) {
        const d = JSON.parse(savedDraftRaw);
        if (d && typeof d === "object") {
          if (postType && d.type) postType.value = d.type;
          if (postTitle && typeof d.title === "string") postTitle.value = d.title;
          if (postContent && typeof d.content === "string") postContent.value = d.content;
          if (destSelect && d.destination) destSelect.value = d.destination;
          if (allowCommChk && typeof d.allowComments === "boolean") allowCommChk.checked = d.allowComments;
          if (anonCheckbox && typeof d.anonymousPost === "boolean") anonCheckbox.checked = d.anonymousPost;
          if (notifyMemChk && typeof d.notifyMembers === "boolean") notifyMemChk.checked = d.notifyMembers;
        }
      }
    } catch (err) {}

    // ── Real-Time Poll Composer & Live Preview ────────────────────────
    const pollEnabledChk = document.getElementById("pollEnabledChk");
    const pollBuilderBody = document.getElementById("pollBuilderBody");
    const pollQuestionInput = document.getElementById("pollQuestionInput");
    const pollOptionsContainer = document.getElementById("pollOptionsContainer");
    const addPollOptionBtn = document.getElementById("addPollOptionBtn");
    const previewPollWrap = document.getElementById("previewPollWrap");

    function renderPollPreview() {
      if (!previewPollWrap) return;
      if (!pollEnabledChk?.checked) {
        previewPollWrap.style.display = "none";
        return;
      }
      const q = (pollQuestionInput?.value || "").trim() || "Your poll question appears here...";
      const opts = Array.from(pollOptionsContainer?.querySelectorAll(".poll-opt-input") || [])
        .map(el => el.value.trim())
        .filter(Boolean);
      const showOpts = opts.length > 0 ? opts : ["Option 1", "Option 2"];
      previewPollWrap.style.display = "block";
      previewPollWrap.innerHTML =
        `<div style="font-weight:700;color:var(--text-1);margin-bottom:8px;display:flex;align-items:center;gap:6px;"><i class="fa-solid fa-square-poll-vertical" style="color:var(--accent);"></i>${escapeHTML(q)}</div>` +
        showOpts.map(o => `<div style="padding:8px 12px;border-radius:10px;border:1px solid var(--border);background:var(--surface);margin-bottom:6px;font-size:13px;color:var(--text-1);display:flex;justify-content:space-between;"><span>${escapeHTML(o)}</span><span style="color:var(--text-3);font-size:12px;">0%</span></div>`).join("") +
        `<div style="font-size:11.5px;color:var(--text-3);margin-top:4px;">0 votes &bull; Live preview</div>`;
    }

    pollEnabledChk?.addEventListener("change", () => {
      if (pollBuilderBody) pollBuilderBody.style.display = pollEnabledChk.checked ? "block" : "none";
      renderPollPreview();
    });

    addPollOptionBtn?.addEventListener("click", () => {
      const current = pollOptionsContainer?.querySelectorAll(".poll-opt-row").length || 0;
      if (current >= 6) {
        showToast("Polls support up to 6 options.", true);
        return;
      }
      const row = document.createElement("div");
      row.className = "poll-opt-row";
      row.style.cssText = "display:flex;gap:8px;align-items:center;";
      row.innerHTML = `<input type="text" name="poll_options[]" maxlength="160" placeholder="Option ${current + 1}" class="poll-opt-input" style="flex:1;padding:9px 12px;border-radius:10px;border:1.5px solid var(--border);background:var(--surface);color:var(--text-1);font-family:inherit;" />` +
        `<button type="button" class="media-preview-remove" aria-label="Remove option"><i class="fa-solid fa-xmark"></i></button>`;
      row.querySelector("button").addEventListener("click", () => { row.remove(); renderPollPreview(); });
      pollOptionsContainer.appendChild(row);
      row.querySelector("input").focus();
    });

    pollBuilderBody?.addEventListener("input", renderPollPreview);

    updatePreview();
    renderPollPreview();
  })();
</script>
<?php $this->endSection(); ?>
