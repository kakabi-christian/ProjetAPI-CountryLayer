<?php
// public/index.php
// Page principale — affiche la recherche, la liste de pays et le panneau de détail.
// Inclut header et footer réutilisables (includes/header.php, includes/footer.php)

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">

  <!-- Hero / Intro -->
  <div class="row mb-3">
    <div class="col-12">
      <div class="p-3 rounded-3" style="background:linear-gradient(90deg, rgba(11,110,246,0.08), rgba(255,184,107,0.03));">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
          <div>
            <h2 class="h4 mb-1">Country Explorer</h2>
            <p class="mb-0 text-muted small">Search countries by name, capital or region. Data provided by CountryLayer.</p>
          </div>

          <div class="d-flex gap-2 align-items-center">
            <button id="showAllBtn" class="btn btn-outline-primary btn-sm">Show all</button>
            <button id="randomBtn" class="btn btn-outline-secondary btn-sm">Random</button>
            <div class="form-check form-switch ms-2">
              <input class="form-check-input" type="checkbox" id="toggleCompact">
              <label class="form-check-label small text-muted" for="toggleCompact">Compact view</label>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Search row -->
  <div class="row mb-3">
    <div class="col-12">
      <div class="input-group">
        <select id="searchMode" class="form-select" style="max-width:170px;">
          <option value="name">Name</option>
          <option value="capital">Capital</option>
          <option value="region">Region</option>
          <option value="language">Language</option>
          <option value="currency">Currency</option>
        </select>

        <input id="searchInput" type="search" class="form-control" placeholder="Type a country, capital, region, language..." aria-label="Search input">

        <button id="searchBtn" class="btn btn-primary">Search</button>
      </div>
    </div>
  </div>

  <!-- Content: list + detail -->
  <div class="row g-3">
    <!-- Left: list -->
    <div class="col-lg-8">
      <div class="card h-100 bg-transparent border-0">
        <div class="card-body p-2">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <h3 class="h6 mb-0">Results</h3>
            <small id="totalCount" class="text-muted">—</small>
          </div>

          <!-- Grid of country cards (injected by JS) -->
          <div id="countryList" class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
            <!-- Cards will be rendered here by app.js -->
          </div>
        </div>
      </div>
    </div>

    <!-- Right: detail panel -->
    <div class="col-lg-4">
      <div id="countryDetail" class="card h-100">
        <div class="card-body">
          <p class="text-muted">Select a country to see details.</p>
        </div>
      </div>

      <!-- Extra small widgets: neighbors, map placeholder -->
      <div class="card mt-3">
        <div class="card-body">
          <h6 class="mb-2">Quick actions</h6>
          <div class="d-grid gap-2">
            <button id="showNeighborsBtn" class="btn btn-outline-secondary btn-sm" disabled>Show neighbors</button>
            <button id="openMapBtn" class="btn btn-outline-secondary btn-sm" disabled>Open on map</button>
            <button id="downloadCsvBtn" class="btn btn-outline-success btn-sm">Export CSV</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer small help -->
  <div class="row mt-3">
    <div class="col-12">
      <div class="text-muted small">Tip: use <code>Name</code> search for partial matches (e.g. "aus" returns Austria, Australia).</div>
    </div>
  </div>

</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
