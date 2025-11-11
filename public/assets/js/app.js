// public/assets/js/app.js
// NOTE: loaded as module in footer; uses jQuery (globally available from header)

(function () {
  const apiBase = './api.php';

  // DOM refs
  const $searchInput = $('#searchInput');
  const $searchBtn = $('#searchBtn');
  const $showAllBtn = $('#showAllBtn');
  const $searchMode = $('#searchMode');
  const $countryList = $('#countryList');
  const $countryDetail = $('#countryDetail');
  const $totalCount = $('#totalCount');
  const $btnToggleTheme = $('#btnToggleTheme');

  // Theme toggle
  $btnToggleTheme.on('click', () => {
    const body = $('body');
    if (body.attr('data-theme') === 'dark') {
      body.attr('data-theme', 'light').removeClass('bg-dark text-light').addClass('bg-light text-dark');
      localStorage.setItem('theme', 'light');
    } else {
      body.attr('data-theme', 'dark').removeClass('bg-light text-dark').addClass('bg-dark text-light');
      localStorage.setItem('theme', 'dark');
    }
  });

  // restore theme
  const savedTheme = localStorage.getItem('theme');
  if (savedTheme) {
    const body = $('body');
    if (savedTheme === 'light') {
      body.attr('data-theme', 'light').removeClass('bg-dark text-light').addClass('bg-light text-dark');
    } else {
      body.attr('data-theme', 'dark').removeClass('bg-light text-dark').addClass('bg-dark text-light');
    }
  }

  // Helpers
  function renderCard(country) {
    const name = country.name || '';
    const capital = country.capital || '—';
    const region = country.region || '';
    const population = country.population ? Number(country.population).toLocaleString() : 'N/A';

    // 🔹 Construire URL du drapeau via alpha2Code
    const alpha2 = (country.alpha2Code || 'xx').toLowerCase();
    const flag = `https://flagcdn.com/w320/${alpha2}.png`;

    const $col = $(`
      <div class="col">
        <div class="card h-100 bg-dark text-light" data-alpha="${country.alpha3Code}">
          <img src="${flag}" class="card-img-top" alt="Flag of ${name}" style="height:120px;object-fit:cover;">
          <div class="card-body">
            <h5 class="card-title">${name}</h5>
            <p class="card-text small text-muted mb-1">${capital} • ${region}</p>
            <p class="card-text small">Population: <strong>${population}</strong></p>
          </div>
        </div>
      </div>
    `);

    $col.find('.card').on('click', function () {
      renderDetail(country);
    });

    return $col;
  }

  function renderList(data) {
    $countryList.empty();
    if (!Array.isArray(data) || data.length === 0) {
      $countryList.html('<div class="col"><div class="alert alert-secondary">No results</div></div>');
      $totalCount.text('0');
      return;
    }

    data.forEach(c => $countryList.append(renderCard(c)));
    $totalCount.text(data.length);
  }

  function renderDetail(country) {
    const languages = (country.languages || []).map(l => l.name).join(', ');
    const currencies = (country.currencies || []).map(c => c.name + (c.symbol ? ' (' + c.symbol + ')' : '')).join(', ');

    const alpha2 = (country.alpha2Code || 'xx').toLowerCase();
    const flag = `https://flagcdn.com/w320/${alpha2}.png`;

    const html = `
      <img src="${flag}" class="img-fluid mb-2" alt="flag">
      <h5>${country.name}</h5>
      <p class="small text-muted">${country.region} — ${country.subregion || ''}</p>
      <ul class="list-unstyled">
        <li><strong>Capital:</strong> ${country.capital || '—'}</li>
        <li><strong>Population:</strong> ${country.population ? Number(country.population).toLocaleString() : 'N/A'}</li>
        <li><strong>Area:</strong> ${country.area ? country.area.toLocaleString() + ' km²' : 'N/A'}</li>
        <li><strong>Density:</strong> ${country.area && country.population ? (country.population / country.area).toFixed(2) + ' /km²' : 'N/A'}</li>
        <li><strong>Languages:</strong> ${languages || '—'}</li>
        <li><strong>Currencies:</strong> ${currencies || '—'}</li>
        <li><strong>Calling Codes:</strong> ${country.callingCodes ? country.callingCodes.join(', ') : '—'}</li>
      </ul>
    `;
    $countryDetail.find('.card-body').html(html);
  }

  function apiFetch(action, query) {
    return $.ajax({
      url: apiBase,
      method: 'GET',
      dataType: 'json',
      data: { action: action, query: query }
    }).fail((jqXHR, textStatus, errorThrown) => {
      console.error('API request failed:', textStatus, errorThrown);
      $countryList.html('<div class="col"><div class="alert alert-danger">API request failed</div></div>');
      $totalCount.text('0');
    });
  }

  // Event bindings
  $searchBtn.on('click', () => {
    const q = $searchInput.val().trim();
    if (!q) return alert('Please enter a search term');
    const mode = $searchMode.val();
    apiFetch(mode, q).done(data => {
      const list = Array.isArray(data) ? data : [data];
      renderList(list);
    });
  });

  $showAllBtn.on('click', () => {
    apiFetch('all', '').done(data => {
      const list = Array.isArray(data) ? data : [data];
      renderList(list);
    });
  });

  $searchInput.on('keypress', function (e) {
    if (e.which === 13) $searchBtn.trigger('click');
  });

})();
