<?php
require_once __DIR__ . '/../lib/functions.php';
require_admin();

$id      = $_GET['id'] ?? '';
$team    = load_json(team_path(), []);
$current = null;
foreach ($team as $idx => $m) {
    if (($m['id'] ?? '') === $id) { $current = $m; $current['_idx'] = $idx; break; }
}

$err = ''; $saved = false;

if (post_json_ok()) {
    verify_csrf();
    $id_in  = trim($_POST['id']    ?? '');
    $name   = trim($_POST['name']  ?? '');
    $role   = trim($_POST['role']  ?? '');
    $bio    = trim($_POST['bio']   ?? '');
    $order  = (int)($_POST['order'] ?? 0);
    $photo  = trim($_POST['photo'] ?? '');

    if ($id_in === '' || $name === '' || $role === '') {
        $err = 'Please fill all required fields (Name, Role).';
    } else {
        // Check for duplicate ID on new entries
        if (!$current) {
            foreach ($team as $m) {
                if (($m['id'] ?? '') === $id_in) {
                    $err = 'A team member with that ID already exists.';
                    break;
                }
            }
        }

        if ($err === '') {
            $entry = $current ?? [];
            unset($entry['_idx']);
            $entry['id']    = $id_in;
            $entry['name']  = $name;
            $entry['role']  = $role;
            $entry['bio']   = $bio;
            $entry['photo'] = $photo;
            $entry['order'] = $order;

            if ($current) {
                $team[$current['_idx']] = $entry;
            } else {
                $team[] = $entry;
            }
            save_json(team_path(), $team);
            header('Location: ' . url_path('/admin/team.php'));
            exit;
        }
    }
}

$admin_title = $current ? 'Edit Team Member' : 'Add Team Member';
require __DIR__ . '/partials/header.php';
?>
<div class="container" style="width:min(700px, calc(100% - 48px)); padding-bottom:60px;">
  <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:20px;">
    <h2 style="margin:0;"><?= e($admin_title) ?></h2>
    <a class="btn btn-ghost" href="<?= e(url_path('/admin/team.php')) ?>">← Back</a>
  </div>

  <?php if ($err): ?>
    <div class="notice warn" style="margin-bottom:16px;"><?= e($err) ?></div>
  <?php endif; ?>

  <div class="panel">
    <form class="form" method="post" id="teamForm">
      <?= csrf_field() ?>

      <!-- ID -->
      <div class="field light">
        <label for="id">Member ID * <span style="font-weight:400; text-transform:none; font-size:12px; color:var(--muted);">(unique, no spaces)</span></label>
        <input id="id" class="input" name="id"
               value="<?= e($current['id'] ?? 'tm-' . rand(100,999)) ?>"
               <?= $current ? 'readonly style="opacity:.6; cursor:not-allowed;"' : 'required' ?>
               placeholder="e.g. tm-001">
      </div>

      <!-- Name + Role -->
      <div class="split" style="grid-template-columns:1fr 1fr; gap:16px; margin-top:14px;">
        <div class="field light">
          <label for="name">Name *</label>
          <input id="name" class="input" name="name" required
                 value="<?= e($current['name'] ?? '') ?>"
                 placeholder="e.g. Alex Harbor">
        </div>
        <div class="field light">
          <label for="role">Role / Title *</label>
          <input id="role" class="input" name="role" required
                 value="<?= e($current['role'] ?? '') ?>"
                 placeholder="e.g. Lead Broker">
        </div>
      </div>

      <!-- Order -->
      <div class="field light" style="margin-top:14px;">
        <label for="order">Display Order <span style="font-weight:400; text-transform:none; font-size:12px; color:var(--muted);">(lower numbers appear first)</span></label>
        <input id="order" class="input" name="order" type="number" min="0"
               value="<?= e((string)($current['order'] ?? count($team) + 1)) ?>"
               placeholder="e.g. 1">
      </div>

      <!-- Bio -->
      <div class="field light" style="margin-top:14px;">
        <label for="bio">Bio / Description</label>
        <textarea id="bio" class="input" name="bio"
                  style="min-height:100px; resize:vertical;"
                  placeholder="Short bio shown on the About page…"><?= e($current['bio'] ?? '') ?></textarea>
      </div>

      <!-- ── Photo Upload ─────────────────────────────────── -->
      <div class="panel" style="margin-top:20px; padding:20px; background:var(--gray-50); border:1px solid var(--gray-200);">
        <h3 style="margin:0 0 4px; font-size:16px; color:var(--navy-900);">Profile Photo</h3>
        <p class="small" style="margin:0 0 16px;">Upload a headshot photo. JPG, PNG, or WebP · Max 15 MB.</p>

        <!-- Upload zone -->
        <div class="upload-zone" id="uploadZone" role="button" tabindex="0"
             aria-label="Click or drag a photo here to upload">
          <div class="upload-zone-icon">🖼️</div>
          <p>Click to choose a photo or drag &amp; drop here</p>
          <p class="upload-hint">JPG, PNG, WebP · Max 15 MB</p>
          <button type="button" class="btn btn-navy" id="uploadBtn" style="margin-top:4px;">
            Choose File
          </button>
          <input type="file" id="fileInput" accept="image/jpeg,image/png,image/webp,image/gif"
                 style="display:none;" aria-hidden="true">
        </div>

        <!-- Preview -->
        <div id="photoPreviewWrap" style="margin-top:16px; <?= empty($current['photo']) ? 'display:none;' : '' ?>">
          <div style="position:relative; display:inline-block;">
            <img id="photoPreview"
                 src="<?= e($current['photo'] ?? '') ?>"
                 alt="Profile photo preview"
                 style="width:120px; height:120px; object-fit:cover; border-radius:8px; display:block; border:2px solid var(--border);">
            <button type="button" id="removePhoto"
                    style="position:absolute; top:-8px; right:-8px; background:#c0392b; color:#fff; border:none; border-radius:50%; width:24px; height:24px; cursor:pointer; font-size:14px; line-height:1; display:flex; align-items:center; justify-content:center;"
                    aria-label="Remove photo">✕</button>
          </div>
          <p class="small" style="margin:8px 0 0; color:var(--muted);" id="photoName"></p>
        </div>

        <!-- Hidden field that holds the saved path -->
        <input type="hidden" name="photo" id="photoPath" value="<?= e($current['photo'] ?? '') ?>">
        <p class="small" id="uploadStatus" style="margin-top:8px; color:var(--muted);"></p>
      </div>
      <!-- ── End Photo Upload ─────────────────────────────── -->

      <div style="margin-top:24px; display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
        <button class="btn btn-gold" type="submit">💾 Save Member</button>
        <a class="btn btn-ghost" href="<?= e(url_path('/admin/team.php')) ?>">Cancel</a>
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
  const previewWrap   = document.getElementById('photoPreviewWrap');
  const previewImg    = document.getElementById('photoPreview');
  const removeBtn     = document.getElementById('removePhoto');
  const photoPath     = document.getElementById('photoPath');
  const photoName     = document.getElementById('photoName');
  const uploadStatus  = document.getElementById('uploadStatus');

  // ── Open file picker ──────────────────────────────────────
  uploadBtn.addEventListener('click', (e) => { e.stopPropagation(); fileInput.click(); });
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
    if (e.dataTransfer.files.length) uploadFile(e.dataTransfer.files[0]);
  });

  // ── File input change ─────────────────────────────────────
  fileInput.addEventListener('change', () => {
    if (fileInput.files.length) uploadFile(fileInput.files[0]);
    fileInput.value = '';
  });

  // ── Upload a single file via AJAX ─────────────────────────
  async function uploadFile(file) {
    if (file.size > 15 * 1024 * 1024) {
      alert('"' + file.name + '" is too large. Maximum size is 15 MB.');
      return;
    }

    uploadStatus.textContent = '⏳ Uploading…';
    uploadBtn.disabled = true;

    const formData = new FormData();
    formData.append('file', file);

    try {
      const resp = await fetch('upload_team_image.php', { method: 'POST', body: formData });
      if (!resp.ok) throw new Error('Server error ' + resp.status);
      const data = await resp.json();

      if (data.ok) {
        photoPath.value    = data.path;
        previewImg.src     = data.path;
        photoName.textContent = file.name;
        previewWrap.style.display = '';
        uploadStatus.textContent = '✅ Photo uploaded successfully.';
      } else {
        uploadStatus.textContent = '❌ ' + (data.error || 'Upload failed.');
      }
    } catch (err) {
      uploadStatus.textContent = '❌ Upload failed: ' + err.message;
    }

    uploadBtn.disabled = false;
  }

  // ── Remove photo ──────────────────────────────────────────
  removeBtn.addEventListener('click', () => {
    photoPath.value           = '';
    previewImg.src            = '';
    photoName.textContent     = '';
    previewWrap.style.display = 'none';
    uploadStatus.textContent  = '';
  });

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
