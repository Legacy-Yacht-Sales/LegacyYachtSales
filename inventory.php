<?php
$page_title = "Yacht Sales — Legacy Yacht Sales";
require __DIR__ . '/partials/header.php';
?>

<?php
$q = $_GET;
$all  = array_values(array_filter(get_listings(), fn($l) => ($l['status'] ?? '') !== 'sold'));
$list = filter_listings($all, $q);
$page = (int)($_GET['page'] ?? 1);
$perPage = 9;
$p = paginate($list, $page, $perPage);

function option_selected($value, $current): string {
  return ((string)$value === (string)$current) ? ' selected' : '';
}
?>
<section class="section">
  <div class="container">
    <h2>Yacht Sales</h2>
    <p class="lead">Search, filter, and compare with standardized specs.</p>

    <div class="catalog">
      <aside class="panel filters" aria-label="Filters">
        <h3>Filters</h3>
        <form class="form" method="get" action="<?= e(url_path('/inventory.php')) ?>">
          <div class="field">
            <label for="q">Search</label>
            <input id="q" class="input" name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Make, model, keyword, location">
          </div>

          <div class="field">
            <label for="sort">Sort</label>
            <select id="sort" class="select" name="sort">
              <option value="newest"<?= option_selected('newest', $_GET['sort'] ?? 'newest') ?>>Newest</option>
              <option value="price_asc"<?= option_selected('price_asc', $_GET['sort'] ?? '') ?>>Price low → high</option>
              <option value="price_desc"<?= option_selected('price_desc', $_GET['sort'] ?? '') ?>>Price high → low</option>
              <option value="length"<?= option_selected('length', $_GET['sort'] ?? '') ?>>Length</option>
              <option value="year"<?= option_selected('year', $_GET['sort'] ?? '') ?>>Year</option>
            </select>
          </div>

          <div class="filter-grid">
            <div class="field">
              <label for="min_price">Min price</label>
              <input id="min_price" class="input" type="number" name="min_price" value="<?= e($_GET['min_price'] ?? '') ?>" placeholder="0">
            </div>
            <div class="field">
              <label for="max_price">Max price</label>
              <input id="max_price" class="input" type="number" name="max_price" value="<?= e($_GET['max_price'] ?? '') ?>" placeholder="250000">
            </div>
            <div class="field">
              <label for="min_len">Min length (ft)</label>
              <input id="min_len" class="input" type="number" step="0.1" name="min_len" value="<?= e($_GET['min_len'] ?? '') ?>" placeholder="18">
            </div>
            <div class="field">
              <label for="max_len">Max length (ft)</label>
              <input id="max_len" class="input" type="number" step="0.1" name="max_len" value="<?= e($_GET['max_len'] ?? '') ?>" placeholder="45">
            </div>
            <div class="field">
              <label for="min_year">Min year</label>
              <input id="min_year" class="input" type="number" name="min_year" value="<?= e($_GET['min_year'] ?? '') ?>" placeholder="2010">
            </div>
            <div class="field">
              <label for="max_year">Max year</label>
              <input id="max_year" class="input" type="number" name="max_year" value="<?= e($_GET['max_year'] ?? '') ?>" placeholder="<?= date('Y') ?>">
            </div>

            <div class="field">
              <label for="condition">Condition</label>
              <select id="condition" class="select" name="condition">
                <option value="">Any</option>
                <option value="New"<?= option_selected('New', $_GET['condition'] ?? '') ?>>New</option>
                <option value="Used"<?= option_selected('Used', $_GET['condition'] ?? '') ?>>Used</option>
              </select>
            </div>

            <div class="field">
              <label for="type">Boat type</label>
              <select id="type" class="select" name="type">
                <option value="">Any</option>
                <?php foreach (['Center Console','Pontoon','Bowrider','Sailboat','Cruiser','Yacht'] as $t): ?>
                  <option value="<?= e($t) ?>"<?= option_selected($t, $_GET['type'] ?? '') ?>><?= e($t) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="field">
              <label for="make">Make</label>
              <input id="make" class="input" name="make" value="<?= e($_GET['make'] ?? '') ?>" placeholder="e.g., Sea Ray">
            </div>

            <div class="field">
              <label>
                <input type="checkbox" name="featured" value="1" <?= (($_GET['featured'] ?? '')==='1') ? 'checked' : '' ?>>
                Only Featured
              </label>
            </div>

            <div class="field">
              <label>
                <input type="checkbox" name="reduced" value="1" <?= (($_GET['reduced'] ?? '')==='1') ? 'checked' : '' ?>>
                Only Price Reduced
              </label>
            </div>

            <div class="field">
              <label>
                <input type="checkbox" name="hide_pending" value="1" <?= (($_GET['hide_pending'] ?? '')==='1') ? 'checked' : '' ?>>
                Hide Pending
              </label>
            </div>
          </div>

          <div class="filter-actions">
            <button class="btn btn-primary" type="submit">Apply</button>
            <a class="btn btn-ghost" href="<?= e(url_path('/inventory.php')) ?>">Reset</a>
          </div>
        </form>
      </aside>

      <section>
        <div class="result-top" aria-label="Results header">
          <div class="small">
            <strong><?= (int)$p['total'] ?></strong> results
            <?php if (!empty($_GET)): ?><span style="color:var(--muted)">• filters active</span><?php endif; ?>
          </div>
          <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a class="btn btn-secondary" href="<?= e(url_path('/sell.php')) ?>">List your boat</a>
            <a class="btn btn-ghost" href="<?= e(url_path('/contact.php')) ?>">Ask about a boat</a>
          </div>
        </div>

        <div class="grid cards">
          <?php foreach ($p['items'] as $l): ?>
            <article class="card">
              <div class="card-img">
                <img src="<?= e(url_path($l['gallery'][0] ?? '/assets/img/placeholder-boat.svg')) ?>" alt="<?= e($l['title']) ?> photo" loading="lazy">
              </div>
              <div class="card-body">
                <div style="display:flex; justify-content:space-between; gap:12px; align-items:center;">
                  <h3 class="card-title"><?= e($l['title']) ?></h3>
                  <?php if (($l['status'] ?? '')==='pending'): ?><span class="badge">Pending</span><?php endif; ?>
                  <?php if (($l['status'] ?? '')==='sold'): ?><span class="badge">Sold</span><?php endif; ?>
                </div>
                <div class="card-sub">
                  <span class="price"><?= e(money($l['price'] ?? null)) ?></span>
                  <span><?= e($l['location'] ?? '') ?></span>
                </div>
                <div class="specs">
                  <span><?= e($l['length_ft']) ?> ft</span>
                  <span><?= e($l['year']) ?></span>
                  <span><?= e($l['engine_hours']) ?> hrs</span>
                </div>
                <div class="card-actions">
                  <a class="btn btn-secondary" href="<?= e(url_path('/boat.php')) ?>?id=<?= e($l['id']) ?>">View details</a>
                  <button class="btn btn-ghost icon-btn" data-fav="<?= e($l['id']) ?>" aria-pressed="false">Save</button>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

        <?php if ($p['pages'] > 1): ?>
          <nav class="pagination" aria-label="Pagination">
            <?php
              $qs = $_GET;
              for ($i=1; $i<=$p['pages']; $i++):
              $qs['page'] = $i;
              $href = url_path('/inventory.php') . '?' . http_build_query($qs);
            ?>
              <a href="<?= e($href) ?>"<?= $i===$p['page'] ? ' aria-current="page"' : '' ?>><?= $i ?></a>
            <?php endfor; ?>
          </nav>
        <?php endif; ?>
      </section>
    </div>
  </div>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
