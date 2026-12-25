<?php $this->extend('layouts.main'); ?>

<?php $this->section('container_class'); ?>feed-container<?php $this->endSection(); ?>

<?php $this->section('styles'); ?>
<style>
  .store-type-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
  }
  .store-type-opt {
    border: 1.5px solid var(--border);
    border-radius: var(--r-lg);
    padding: 12px;
    text-align: center;
    cursor: pointer;
    background: var(--surface-2);
    transition: all var(--t-fast);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 5px;
    font-weight: 700;
    color: var(--text-1);
    font-size: 13px;
  }
  .store-type-opt input { display: none; }
  .store-type-opt i { font-size: 18px; color: var(--text-3); }
  .store-type-opt.active {
    border-color: var(--accent);
    background: var(--accent-light);
    color: var(--accent-dark);
  }
  .store-type-opt.active i { color: var(--accent); }
  .store-img-preview {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 10px;
  }
  .store-img-preview img {
    width: 88px;
    height: 88px;
    object-fit: cover;
    border-radius: var(--r-md);
    border: 1px solid var(--border);
  }
</style>
<?php $this->endSection(); ?>

<div class="feed-content">
  <section class="create-hero">
    <div class="create-hero-content">
      <h1>List an Item in Store</h1>
      <p class="create-hero-subtitle">Sell, swap, or give away items directly to trusted neighbors nearby</p>
    </div>
    <div class="create-hero-icon">
      <i class="fa-solid fa-bag-shopping"></i>
    </div>
  </section>

  <nav class="create-breadcrumbs" aria-label="Breadcrumb">
    <a href="/store">Store</a>
    <i class="fa-solid fa-chevron-right"></i>
    <a href="#">New Listing</a>
  </nav>

  <div class="create-form-container">
    <form action="/store" method="POST" enctype="multipart/form-data" class="create-form" id="storeCreateForm">
      <?= csrf_field() ?>

      <div class="form-section">
        <h3 class="section-title">Listing Type</h3>
        <div class="store-type-grid" id="storeTypeSelector">
          <label class="store-type-opt active" data-type="sell">
            <input type="radio" name="listing_type" value="sell" checked />
            <i class="fa-solid fa-naira-sign"></i>
            <span>For Sale</span>
          </label>
          <label class="store-type-opt" data-type="swap">
            <input type="radio" name="listing_type" value="swap" />
            <i class="fa-solid fa-arrows-rotate"></i>
            <span>Open to Swap</span>
          </label>
          <label class="store-type-opt" data-type="free">
            <input type="radio" name="listing_type" value="free" />
            <i class="fa-solid fa-gift"></i>
            <span>Give Away Free</span>
          </label>
        </div>
      </div>

      <div class="form-section">
        <h3 class="section-title">Item Details</h3>
        <div class="form-group">
          <label for="stTitle" class="field-label">Item Title *</label>
          <div class="field-container">
            <input type="text" id="stTitle" name="title" maxlength="150" value="<?= e(old('title')) ?>" placeholder="e.g., Samsung 43&quot; Smart TV, Standing Fan, Study Desk" required />
          </div>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;">
          <div class="form-group">
            <label for="stCategory" class="field-label">Category *</label>
            <div class="field-container">
              <select id="stCategory" name="category" required>
                <?php foreach ($categories as $cat): ?>
                  <option value="<?= e($cat) ?>" <?= old('category') === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

          <div class="form-group">
            <label for="stCondition" class="field-label">Condition *</label>
            <div class="field-container">
              <select id="stCondition" name="condition_state" required>
                <?php foreach ($conditions as $key => $label): ?>
                  <option value="<?= e($key) ?>"><?= e($label) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
        </div>

        <div class="form-group" id="priceGroup">
          <label for="stPrice" class="field-label">Price (₦) *</label>
          <div class="field-container">
            <input type="number" id="stPrice" name="price" min="0" step="50" value="<?= e(old('price')) ?>" placeholder="e.g., 45000" required />
          </div>
        </div>

        <div class="form-group">
          <label for="stDesc" class="field-label">Description *</label>
          <div class="field-container textarea-container">
            <textarea id="stDesc" name="description" rows="5" placeholder="Describe condition, dimensions, reason for selling, or what you'd swap for..." required><?= e(old('description')) ?></textarea>
          </div>
        </div>
      </div>

      <div class="form-section">
        <h3 class="section-title">Photos &amp; Pickup Info</h3>
        <div class="form-group">
          <label class="field-label">Item Photos (up to 5)</label>
          <input type="file" name="images[]" id="stImages" accept="image/jpeg,image/png,image/gif,image/webp" multiple />
          <div class="store-img-preview" id="storeImgPreview"></div>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;">
          <div class="form-group">
            <label for="stLocation" class="field-label">Pickup Area / Street *</label>
            <div class="field-container">
              <input type="text" id="stLocation" name="location" value="<?= e(old('location') ?: (auth()->user()->communityLabel() ?? '')) ?>" placeholder="e.g., Bode Thomas, Surulere" required />
            </div>
          </div>
          <div class="form-group">
            <label for="stPhone" class="field-label">Contact Phone (Optional)</label>
            <div class="field-container">
              <input type="text" id="stPhone" name="contact_phone" value="<?= e(old('contact_phone')) ?>" placeholder="e.g., 0801 234 5678" />
            </div>
          </div>
        </div>
      </div>

      <div class="form-actions">
        <a href="/store" class="btn-secondary">Cancel</a>
        <button type="submit" class="btn-primary">
          <i class="fa-solid fa-paper-plane"></i> Publish to Store
        </button>
      </div>
    </form>
  </div>
</div>

<?php $this->section('scripts'); ?>
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const typeOpts = document.querySelectorAll("#storeTypeSelector .store-type-opt");
    const priceGroup = document.getElementById("priceGroup");
    const priceInput = document.getElementById("stPrice");

    typeOpts.forEach(opt => opt.addEventListener("click", () => {
      typeOpts.forEach(o => o.classList.remove("active"));
      opt.classList.add("active");
      const val = opt.dataset.type;
      const isSell = val === "sell";
      if (priceGroup) priceGroup.style.display = isSell ? "" : "none";
      if (priceInput) priceInput.required = isSell;
    }));

    const imgInput = document.getElementById("stImages");
    const preview = document.getElementById("storeImgPreview");
    imgInput?.addEventListener("change", () => {
      if (!preview) return;
      preview.innerHTML = "";
      Array.from(imgInput.files || []).slice(0, 5).forEach(file => {
        const reader = new FileReader();
        reader.onload = (e) => {
          const img = document.createElement("img");
          img.src = e.target.result;
          preview.appendChild(img);
        };
        reader.readAsDataURL(file);
      });
    });
  });
</script>
<?php $this->endSection(); ?>
