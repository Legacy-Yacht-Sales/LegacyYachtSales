<?php
require_once __DIR__ . '/../lib/functions.php';
require_admin();

$id = $_GET['id'] ?? '';
$listings = load_json(listings_path(), []);
$current = null;
foreach ($listings as $idx => $l) {
    if (($l['id'] ?? '') === $id) { $current = $l; $current['_idx'] = $idx; break; }
}

$err = ''; $saved = false;

if (post_json_ok()) {
    verify_csrf();
    $id_in    = trim($_POST['id'] ?? '');
    $year     = (int)($_POST['year'] ?? 0);
    $make     = trim($_POST['make'] ?? '');
    $model    = trim($_POST['model'] ?? '');
    $type     = trim($_POST['type'] ?? '');
    $condition = trim($_POST['condition'] ?? 'Used');
    $price    = trim($_POST['price'] ?? '');
    $status   = trim($_POST['status'] ?? 'available');
    $length   = (float)($_POST['length_ft'] ?? 0);
    $hours    = (int)($_POST['engine_hours'] ?? 0);
    $location = trim($_POST['location'] ?? '');
    $broker_name = trim($_POST['broker_name'] ?? '');
    $broker_phone = trim($_POST['broker_phone'] ?? '');
    $broker_email = trim($_POST['broker_email'] ?? '');
    $featured = !empty($_POST['featured']);
    $reduced  = !empty($_POST['price_reduced']);
    $desc     = trim($_POST['overview'] ?? '');
    $engine_type = trim($_POST['engine_type'] ?? '');
    $beam_ft = trim($_POST['beam_ft'] ?? '');
    $draft_ft = trim($_POST['draft_ft'] ?? '');
    $weight_lbs = trim($_POST['weight_lbs'] ?? '');
    $fuel_gal = trim($_POST['fuel_gal'] ?? '');
    $water_gal = trim($_POST['water_gal'] ?? '');
    $hull = trim($_POST['hull'] ?? '');

    // Gallery: accept array from upload UI, fall back to legacy img1/img2/img3
    $gallery_raw = $_POST['gallery'] ?? [];
    if (!is_array($gallery_raw)) $gallery_raw = [];
    // Legacy fallback
    if (empty($gallery_raw)) {
        foreach (['img1','img2','img3'] as $k) {
            $v = trim($_POST[$k] ?? '');
            if ($v !== '') $gallery_raw[] = $v;
        }
    }
    $gallery = array_values(array_filter(array_map('trim', $gallery_raw), fn($x) => $x !== ''));

    if ($id_in === '' || $year === 0 || $make === '' || $model === '' || $type === '' || $length === 0.0 || $location === '') {
        $err = 'Please fill all required fields (marked with *).';
    } else {
        $entry = $current ?? [];
        $entry['id']           = $id_in;
        $entry['year']         = $year;
        $entry['make']         = $make;
        $entry['model']        = $model;
        $entry['title']        = $year . ' ' . $make . ' ' . $model;
        $entry['type']         = $type;
        $entry['condition']    = $condition;
        $entry['price']        = ($price === '') ? null : (float)$price;
        $entry['status']       = $status;
        $entry['length_ft']    = $length;
        $entry['engine_hours'] = $hours;
        $entry['location']      = $location;
        $entry['broker_name']   = $broker_name;
        $entry['broker_phone']  = $broker_phone;
        $entry['broker_email']  = $broker_email;
        $entry['featured']      = $featured;
        $entry['price_reduced'] = $reduced;
        $entry['listed_at']    = $entry['listed_at'] ?? date('Y-m-d');
        $entry['gallery']      = empty($gallery) ? ['/assets/img/placeholder-boat.svg'] : $gallery;

        $entry['engine_type'] = $engine_type;
        $entry['specs'] = $entry['specs'] ?? [];
        $entry['specs']['beam_ft'] = ($beam_ft === '') ? null : (float)$beam_ft;
        $entry['specs']['draft_ft'] = ($draft_ft === '') ? null : (float)$draft_ft;
        $entry['specs']['weight_lbs'] = ($weight_lbs === '') ? null : (int)$weight_lbs;
        $entry['specs']['fuel_gal'] = ($fuel_gal === '') ? null : (int)$fuel_gal;
        $entry['specs']['water_gal'] = ($water_gal === '') ? null : (int)$water_gal;
        $entry['specs']['hull'] = $hull;

        $entry['description'] = $entry['description'] ?? [];
        $entry['description']['overview'] = $desc;

        if ($current) {
            $listings[$current['_idx']] = $entry;
        } else {
            $listings[] = $entry;
        }
        save_json(listings_path(), $listings);
        header('Location: ' . url_path('/admin/listings.php'));
        exit;
    }
}

// Existing gallery for edit mode
$existing_gallery = $current['gallery'] ?? [];
// Filter out placeholder
$existing_gallery = array_values(array_filter($existing_gallery, fn($p) => strpos($p, 'placeholder') === false));

$admin_title = $current ? 'Edit Listing' : 'Add Listing';
require __DIR__ . '/partials/header.php';
?>
<div class="container" style="width:min(900px, calc(100% - 48px)); padding-bottom: 60px;">
  <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:20px;">
    <h2 style="margin:0;"><?= e($admin_title) ?></h2>
    <a class="btn btn-ghost" href="<?= e(url_path('/admin/listings.php')) ?>">← Back</a>
  </div>

  <?php if ($err): ?><div class="notice warn" style="margin-bottom:16px;"><?= e($err) ?></div><?php endif; ?>

  <div class="panel">
    <form class="form" method="post" id="listingForm">
      <?= csrf_field() ?>

      <!-- Row: ID + Status -->
      <div class="split" style="grid-template-columns:1fr 1fr; gap:16px;">
        <div class="field light">
          <label for="id">Listing ID *</label>
          <input id="id" class="input" name="id"
                 value="<?= e($current['id'] ?? 'LYS-' . rand(2000,9999)) ?>" required
                 placeholder="e.g. LYS-2024">
        </div>
        <div class="field light">
          <label for="status">Status</label>
          <select id="status" class="select" name="status">
            <?php foreach (['available','pending','sold'] as $s): ?>
              <option value="<?= e($s) ?>" <?= (($current['status'] ?? 'available') === $s) ? 'selected' : '' ?>>
                <?= ucfirst(e($s)) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <!-- Row: Year + Price -->
      <div class="split" style="grid-template-columns:1fr 1fr; gap:16px; margin-top:14px;">
        <div class="field light">
          <label for="year">Year *</label>
          <input id="year" class="input" name="year" type="number" min="1900" max="2099"
                 value="<?= e($current['year'] ?? '') ?>" required placeholder="e.g. 2022">
        </div>
        <div class="field light">
          <label for="price">Price ($)</label>
          <input id="price" class="input" name="price"
                 value="<?= e($current['price'] ?? '') ?>" placeholder="Leave blank for 'Call for price'">
        </div>
      </div>

      <!-- Row: Make + Model -->
      <div class="split" style="grid-template-columns:1fr 1fr; gap:16px; margin-top:14px;">
        <div class="field light">
          <label for="make">Make *</label>
          <input id="make" class="input" name="make"
                 value="<?= e($current['make'] ?? '') ?>" required placeholder="e.g. Sea Ray">
        </div>
        <div class="field light">
          <label for="model">Model *</label>
          <input id="model" class="input" name="model"
                 value="<?= e($current['model'] ?? '') ?>" required placeholder="e.g. Sundancer 320">
        </div>
      </div>

      <!-- Row: Type + Condition -->
      <div class="split" style="grid-template-columns:1fr 1fr; gap:16px; margin-top:14px;">
        <div class="field light">
          <label for="type">Type *</label>
          <input id="type" class="input" name="type"
                 value="<?= e($current['type'] ?? '') ?>" required placeholder="Center Console, Pontoon, Sailboat…">
        </div>
        <div class="field light">
          <label for="condition">Condition</label>
          <select id="condition" class="select" name="condition">
            <option value="New"  <?= (($current['condition'] ?? '') === 'New')  ? 'selected' : '' ?>>New</option>
            <option value="Used" <?= (($current['condition'] ?? 'Used') === 'Used') ? 'selected' : '' ?>>Used</option>
          </select>
        </div>
      </div>

      <!-- Row: Length + Engine Hours -->
      <div class="split" style="grid-template-columns:1fr 1fr; gap:16px; margin-top:14px;">
        <div class="field light">
          <label for="length_ft">Length (ft) *</label>
          <input id="length_ft" class="input" name="length_ft" type="number" step="0.1"
                 value="<?= e($current['length_ft'] ?? '') ?>" required placeholder="e.g. 32">
        </div>
        <div class="field light">
          <label for="engine_hours">Engine Hours</label>
          <input id="engine_hours" class="input" name="engine_hours" type="number"
                 value="<?= e($current['engine_hours'] ?? '') ?>" placeholder="e.g. 450">
        </div>
      </div>

      <!-- Location -->
      <div class="field light" style="margin-top:14px;">
        <label for="location">Location *</label>
        <input id="location" class="input" name="location"
               value="<?= e($current['location'] ?? '') ?>" required placeholder="e.g. Miami, FL">
      </div>

      <div class="split" style="grid-template-columns:1fr 1fr 1fr; gap:16px; margin-top:14px;">
        <div class="field light">
          <label for="broker_name">Broker</label>
          <input id="broker_name" class="input" name="broker_name"
                 value="<?= e($current['broker_name'] ?? '') ?>" placeholder="e.g. John Smith">
        </div>
        <div class="field light">
          <label for="broker_phone">Broker Phone</label>
          <input id="broker_phone" class="input" name="broker_phone"
                 value="<?= e($current['broker_phone'] ?? '') ?>" placeholder="e.g. (555) 123-4567">
        </div>
        <div class="field light">
          <label for="broker_email">Broker Email</label>
          <input id="broker_email" class="input" type="email" name="broker_email"
                 value="<?= e($current['broker_email'] ?? '') ?>" placeholder="e.g. broker@example.com">
        </div>
      </div>

      <!-- Checkboxes -->
      <div class="split" style="grid-template-columns:1fr 1fr; gap:16px; margin-top:14px;">
        <div class="field light">
          <label style="display:flex; align-items:center; gap:8px; cursor:pointer; text-transform:none; letter-spacing:0; font-size:14px; font-weight:500; color:var(--text);">
            <input type="checkbox" name="featured" value="1" <?= !empty($current['featured']) ? 'checked' : '' ?>>
            Mark as Featured
          </label>
        </div>
        <div class="field light">
          <label style="display:flex; align-items:center; gap:8px; cursor:pointer; text-transform:none; letter-spacing:0; font-size:14px; font-weight:500; color:var(--text);">
            <input type="checkbox" name="price_reduced" value="1" <?= !empty($current['price_reduced']) ? 'checked' : '' ?>>
            Price Reduced
          </label>
        </div>
      </div>

      <!-- Key Specs (Optional) -->
      <?php $specs = $current['specs'] ?? []; ?>
      <div class="panel" style="margin-top:20px; padding:20px; background:var(--gray-50); border:1px solid var(--gray-200);">
        <h3 style="margin:0 0 8px; font-size:16px; color:var(--navy-900);">Key Specs (Optional)</h3>

        <div class="field light" style="margin-top:0;">
          <label for="engine_type">Engine Type</label>
          <input id="engine_type" class="input" name="engine_type"
                 value="<?= e($current['engine_type'] ?? '') ?>" placeholder="e.g. Twin Outboard">
        </div>

        <div class="split" style="grid-template-columns:1fr 1fr; gap:16px; margin-top:14px;">
          <div class="field light">
            <label for="beam_ft">Beam (ft)</label>
            <input id="beam_ft" class="input" name="beam_ft" type="number" step="0.1"
                   value="<?= e($specs['beam_ft'] ?? '') ?>" placeholder="e.g. 10.5">
          </div>
          <div class="field light">
            <label for="draft_ft">Draft (ft)</label>
            <input id="draft_ft" class="input" name="draft_ft" type="number" step="0.1"
                   value="<?= e($specs['draft_ft'] ?? '') ?>" placeholder="e.g. 2.8">
          </div>
        </div>

        <div class="split" style="grid-template-columns:1fr 1fr; gap:16px; margin-top:14px;">
          <div class="field light">
            <label for="weight_lbs">Weight (lbs)</label>
            <input id="weight_lbs" class="input" name="weight_lbs" type="number"
                   value="<?= e($specs['weight_lbs'] ?? '') ?>" placeholder="e.g. 8500">
          </div>
          <div class="field light">
            <label for="hull">Hull</label>
            <input id="hull" class="input" name="hull"
                   value="<?= e($specs['hull'] ?? '') ?>" placeholder="e.g. Fiberglass">
          </div>
        </div>

        <div class="split" style="grid-template-columns:1fr 1fr; gap:16px; margin-top:14px;">
          <div class="field light">
            <label for="fuel_gal">Fuel (gal)</label>
            <input id="fuel_gal" class="input" name="fuel_gal" type="number"
                   value="<?= e($specs['fuel_gal'] ?? '') ?>" placeholder="e.g. 220">
          </div>
          <div class="field light">
            <label for="water_gal">Water (gal)</label>
            <input id="water_gal" class="input" name="water_gal" type="number"
                   value="<?= e($specs['water_gal'] ?? '') ?>" placeholder="e.g. 35">
          </div>
        </div>
      </div>

      <!-- Overview -->
      <div class="field light" style="margin-top:14px;">
        <label for="overview">Overview / Description</label>
        <textarea id="overview" class="input" name="overview" style="min-height:120px; resize:vertical;"
                  placeholder="Brief description of the vessel…"><?= e($current['description']['overview'] ?? '') ?></textarea>
      </div>

      <!-- ── Gallery Upload ─────────────────────────────────── -->
      <div class="panel" style="margin-top:20px; padding:20px; background:var(--gray-50); border:1px solid var(--gray-200);">
        <h3 style="margin:0 0 4px; font-size:16px; color:var(--navy-900);">Gallery Images</h3>
        <p class="small" style="margin:0 0 16px;">Upload photos from your computer. First image is used as the cover photo.</p>

        <!-- Upload zone -->
        <div class="upload-zone" id="uploadZone" role="button" tabindex="0"
             aria-label="Click or drag images here to upload">
          <div class="upload-zone-icon">🖼️</div>
          <p>Click to choose images or drag &amp; drop here</p>
          <p class="upload-hint">JPG, PNG, WebP · Max 15 MB each · Up to 10 images</p>
          <button type="button" class="btn btn-navy" id="uploadBtn" style="margin-top:4px;">
            Choose Files
          </button>
          <input type="file" id="fileInput" accept="image/jpeg,image/png,image/webp,image/gif"
                 multiple style="display:none;" aria-hidden="true">
        </div>

        <!-- Preview grid -->
        <div class="upload-preview-grid" id="uploadPreview">
          <?php foreach ($existing_gallery as $i => $imgPath): ?>
            <div class="upload-preview-item" id="preview_existing_<?= $i ?>">
              <img src="<?= e($imgPath) ?>" alt="Gallery image <?= $i + 1 ?>">
              <button type="button" class="upload-remove"
                      data-preview-id="preview_existing_<?= $i ?>"
                      aria-label="Remove image">✕</button>
              <input type="hidden" name="gallery[]" value="<?= e($imgPath) ?>">
            </div>
          <?php endforeach; ?>
        </div>

        <p class="small" id="uploadCount" style="margin-top:10px; color:var(--muted);">
          <?= count($existing_gallery) ?> image(s) added
        </p>
      </div>
      <!-- ── End Gallery ──────────────────────────────────────── -->

      <div style="margin-top:24px; display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
        <button class="btn btn-gold" type="submit" id="saveBtn">
          💾 Save Listing
        </button>
        <a class="btn btn-ghost" href="<?= e(url_path('/admin/listings.php')) ?>">Cancel</a>
        <span id="saveStatus" style="font-size:13px; color:var(--muted);"></span>
      </div>

    </form>
  </div>
</div>

<script>
(function () {
  'use strict';

  const uploadZone    = document.getElementById('uploadZone');
  const uploadBtn     = document.getElementById('uploadBtn');
  const fileInput     = document.getElementById('fileInput');
  const previewGrid   = document.getElementById('uploadPreview');
  const uploadCount   = document.getElementById('uploadCount');
  const MAX_IMAGES    = 10;

  // ── Open file picker ──────────────────────────────────────
  uploadBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    fileInput.click();
  });
  uploadZone.addEventListener('click', () => fileInput.click());
  uploadZone.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); fileInput.click(); }
  });

  // ── Drag & drop ───────────────────────────────────────────
  uploadZone.addEventListener('dragover', (e) => {
    e.preventDefault();
    uploadZone.classList.add('drag-over');
  });
  ['dragleave', 'dragend'].forEach(ev =>
    uploadZone.addEventListener(ev, () => uploadZone.classList.remove('drag-over'))
  );
  uploadZone.addEventListener('drop', (e) => {
    e.preventDefault();
    uploadZone.classList.remove('drag-over');
    processFiles(e.dataTransfer.files);
  });

  // ── File input change ─────────────────────────────────────
  fileInput.addEventListener('change', () => {
    processFiles(fileInput.files);
    fileInput.value = ''; // reset so same file can be re-selected
  });

  // ── Process selected files ────────────────────────────────
  function processFiles(fileList) {
    const current = previewGrid.querySelectorAll('.upload-preview-item').length;
    const remaining = MAX_IMAGES - current;
    if (remaining <= 0) {
      alert('Maximum of ' + MAX_IMAGES + ' images reached. Remove one to add more.');
      return;
    }
    const files = Array.from(fileList).slice(0, remaining);
    files.forEach(uploadFile);
  }

  // ── Upload a single file via AJAX ─────────────────────────
  async function uploadFile(file) {
    // Client-side size check (15 MB)
    if (file.size > 15 * 1024 * 1024) {
      alert('"' + file.name + '" is too large. Maximum size is 15 MB.');
      return;
    }

    // Create loading placeholder
    const previewId = 'preview_' + Date.now() + '_' + Math.random().toString(36).slice(2);
    const item = document.createElement('div');
    item.className = 'upload-preview-item loading';
    item.id = previewId;
    item.innerHTML = '<div class="upload-spinner">⏳</div><div class="upload-progress"></div>';
    previewGrid.appendChild(item);
    updateCount();

    const formData = new FormData();
    formData.append('file', file);

    try {
      const resp = await fetch('upload_image.php', {
        method: 'POST',
        body: formData,
      });

      if (!resp.ok) throw new Error('Server error ' + resp.status);

      const data = await resp.json();

      if (data.ok) {
        // Replace loading state with preview
        item.className = 'upload-preview-item';
        item.innerHTML =
          '<img src="' + escHtml(data.path) + '" alt="Uploaded image" loading="lazy">' +
          '<button type="button" class="upload-remove" data-preview-id="' + escHtml(previewId) + '" aria-label="Remove image">✕</button>' +
          '<input type="hidden" name="gallery[]" value="' + escHtml(data.path) + '">';
      } else {
        item.remove();
        alert('Upload failed: ' + (data.error || 'Unknown error'));
      }
    } catch (err) {
      item.remove();
      alert('Upload failed: ' + err.message + '. Please try again.');
    }

    updateCount();
  }

  // ── Remove image ──────────────────────────────────────────
  previewGrid.addEventListener('click', (e) => {
    const btn = e.target.closest('.upload-remove');
    if (!btn) return;
    const previewId = btn.dataset.previewId;
    const el = document.getElementById(previewId) || btn.closest('.upload-preview-item');
    if (el) {
      el.remove();
      updateCount();
    }
  });

  // ── Update count label ────────────────────────────────────
  function updateCount() {
    const n = previewGrid.querySelectorAll('.upload-preview-item').length;
    uploadCount.textContent = n + ' image(s) added';
  }

  // ── HTML escape helper ────────────────────────────────────
  function escHtml(str) {
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '<')
      .replace(/>/g, '>')
      .replace(/"/g, '"')
      .replace(/'/g, '&#39;');
  }

})();
</script>

<?php require __DIR__ . '/partials/footer.php'; ?>
