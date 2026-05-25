<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>FitSet - Strona główna zestawów</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
      --bg-main: #f5f7fb;
      --bg-card: #ffffff;
      --bg-soft: #eef2ff;
      --text-main: #1f2937;
      --text-muted: #6b7280;
      --border-soft: rgba(31, 41, 55, 0.1);
      --accent: #0d6efd;
      --accent-soft: rgba(13, 110, 253, 0.12);
      --success-soft: rgba(25, 135, 84, 0.12);
      --warning-soft: rgba(255, 193, 7, 0.18);
      --shadow-soft: 0 16px 40px rgba(15, 23, 42, 0.08);
      --radius-xl: 1.25rem;
      --radius-lg: 1rem;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: var(--bg-main);
      color: var(--text-main);
    }

    .navbar,
    .hero-box,
    .filter-panel,
    .set-card,
    .tip-card,
    .stats-card {
      background: var(--bg-card);
      border: 1px solid var(--border-soft);
      box-shadow: var(--shadow-soft);
    }

    .navbar {
      border-radius: 0 0 1.25rem 1.25rem;
    }

    .brand-mark {
      width: 42px;
      height: 42px;
      border-radius: 14px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, var(--accent), #6ea8fe);
      color: #fff;
      font-weight: 800;
      box-shadow: 0 10px 24px rgba(13, 110, 253, 0.22);
    }

    .hero-box {
      border-radius: var(--radius-xl);
      padding: 2rem;
      position: relative;
      overflow: hidden;
    }

    .hero-box::after {
      content: "";
      position: absolute;
      inset: auto -70px -70px auto;
      width: 220px;
      height: 220px;
      background: radial-gradient(circle, var(--accent-soft), transparent 65%);
      pointer-events: none;
    }

    .hero-kicker {
      display: inline-flex;
      gap: .5rem;
      align-items: center;
      padding: .45rem .85rem;
      border-radius: 999px;
      background: var(--accent-soft);
      color: var(--accent);
      font-weight: 600;
      font-size: .9rem;
    }

    .filter-panel,
    .tip-card,
    .stats-card,
    .set-card {
      border-radius: var(--radius-lg);
    }

    .filter-panel {
      position: sticky;
      top: 1.5rem;
    }

    .set-card {
      overflow: hidden;
      transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
      height: 100%;
    }

    .set-card:hover {
      transform: translateY(-4px);
      border-color: rgba(13, 110, 253, 0.25);
      box-shadow: 0 20px 35px rgba(15, 23, 42, 0.12);
    }

    .set-cover {
      min-height: 170px;
      background: linear-gradient(135deg, #dbeafe, #eff6ff);
      display: flex;
      align-items: flex-end;
      justify-content: space-between;
      padding: 1rem;
    }

    [data-theme="dark"] .set-cover {
      background: linear-gradient(135deg, #172554, #1e293b);
    }

    .level-pill,
    .tag-pill {
      border-radius: 999px;
      font-size: .78rem;
      padding: .4rem .7rem;
      font-weight: 600;
    }

    .level-pill {
      background: var(--warning-soft);
      color: #8a5b00;
    }

    [data-theme="dark"] .level-pill {
      color: #ffd666;
    }

    .tag-pill {
      background: var(--bg-soft);
      color: var(--text-muted);
    }

    .meta-line {
      display: flex;
      flex-wrap: wrap;
      gap: .5rem;
    }

    .meta-badge {
      background: var(--bg-soft);
      border: 1px solid var(--border-soft);
      color: var(--text-muted);
      border-radius: 999px;
      padding: .42rem .75rem;
      font-size: .82rem;
    }

    .stats-card {
      padding: 1rem;
      height: 100%;
    }

    .stats-value {
      font-size: 1.6rem;
      font-weight: 800;
      margin-bottom: .2rem;
    }

    .tip-card {
      padding: 1.25rem;
      background: linear-gradient(180deg, var(--bg-card), var(--bg-soft));
    }

    .form-control,
    .form-select {
      border-radius: .9rem;
      border-color: var(--border-soft);
      padding: .8rem .95rem;
      background-color: var(--bg-card);
      color: var(--text-main);
    }

    .form-control::placeholder {
      color: var(--text-muted);
    }

    .form-check-input:checked {
      background-color: var(--accent);
      border-color: var(--accent);
    }

    .btn {
      border-radius: .9rem;
      font-weight: 600;
      padding: .75rem 1rem;
    }

    .btn-soft {
      background: var(--accent-soft);
      color: var(--accent);
      border: 1px solid transparent;
    }

    .btn-soft:hover {
      background: var(--accent);
      color: #fff;
    }

    .section-title {
      font-weight: 800;
      letter-spacing: -0.02em;
    }

    .empty-state {
      display: none;
      border: 1px dashed var(--border-soft);
      border-radius: var(--radius-lg);
      padding: 2rem;
      text-align: center;
      background: var(--bg-card);
      color: var(--text-muted);
    }

    .set-card.is-hidden {
      display: none;
    }

    .footer-note {
      color: var(--text-muted);
      font-size: .95rem;
    }

    @media (max-width: 991.98px) {
      .filter-panel {
        position: static;
      }

      .hero-box {
        padding: 1.5rem;
      }
    }
    .set-cover {
  min-height: 170px;
  position: relative;
  overflow: hidden;
}

.set-cover img {
  width: 80%;
  height: 80%;
  object-fit: cover;
  display: block;
}
  </style>
</head>
<body>
  <a href="#main-content" class="visually-hidden-focusable position-absolute top-0 start-0 m-3 btn btn-primary">Przejdź do treści</a>

  <div class="container py-3 py-lg-4">
    <nav class="navbar navbar-expand-lg px-3 px-lg-4 py-3 mb-4">
      <div class="container-fluid px-0">
        <a class="navbar-brand d-flex align-items-center gap-3 fw-bold" href="#">
          <span class="brand-mark">F</span>
          <span>
            FitSet
            <small class="d-block fw-normal text-secondary">Twój codzienny trener</small>
          </span>
        </a>

        <div class="d-flex align-items-center gap-2 ms-auto">
          <button class="btn btn-soft d-none d-md-inline-flex" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileFilters" aria-controls="mobileFilters">Filtry</button>
        </div>
      </div>
    </nav>

    <main id="main-content">
      <section class="hero-box mb-4 mb-lg-5">
        <div class="row align-items-center g-4">
          <div class="col-lg-7">
            <span class="hero-kicker mb-3">Plany treningowe dla każdego</span>
            <h1 class="display-6 fw-bold section-title mb-3">Darmowa strona z gotowymi planami</h1>
            <p class="lead text-secondary mb-4">Nie masz pomysłu na trening? Wykorzystuj plany ułożone przez naszych, doświadczonych trenerów.</p>
            <div class="d-flex flex-wrap gap-2">
              <a href="#zestawy" class="btn btn-primary">Zobacz zestawy</a>
              <button class="btn btn-outline-secondary" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileFilters">Otwórz filtry</button>
            </div>
          </div>
          <div class="col-lg-5">
            <div class="row g-3">
              <div class="col-6">
                <div class="stats-card">
                  <div class="stats-value" id="visibleCount">6</div>
                  <div class="text-secondary">Widoczne zestawy</div>
                </div>
              </div>
              <div class="col-6">
                <div class="stats-card">
                  <div class="stats-value">4</div>
                  <div class="text-secondary">Kategorie celu</div>
                </div>
              </div>
              <div class="col-12">
                <div class="tip-card">
                  <div class="d-flex align-items-center justify-content-between gap-3 mb-2">
                    <h2 class="h5 mb-0">Co dla ciebie?</h2>
                  </div>
                  <p class="mb-0 text-secondary">Różnorodność treningów została ułożona w sposób przystępny dla każdego. Znajdziesz tutaj plany ułożone pod prawie każdy cel treningowy.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="mb-4">
        <div class="row g-4">
          <div class="col-lg-3 d-none d-lg-block">
            <aside class="filter-panel p-3 p-xl-4">
              <div class="d-flex align-items-center justify-content-between mb-3">
                <h2 class="h5 mb-0">Filtry</h2>
                <button class="btn btn-sm btn-link text-decoration-none px-0" id="resetDesktop">Reset</button>
              </div>

              <div class="mb-3">
                <label for="searchDesktop" class="form-label">Szukaj zestawu</label>
                <input type="text" class="form-control filter-input" id="searchDesktop" data-filter="search" placeholder="Np. spalanie, siła, starter">
              </div>

              <div class="mb-3">
                <label for="genderDesktop" class="form-label">Płeć</label>
                <select class="form-select filter-input" id="genderDesktop" data-filter="gender">
                  <option value="all">Wszyscy</option>
                  <option value="male">Mężczyzna</option>
                  <option value="female">Kobieta</option>
                  <option value="unisex">Uniwersalne</option>
                </select>
              </div>

              <div class="mb-3">
                <label for="goalDesktop" class="form-label">Cel</label>
                <select class="form-select filter-input" id="goalDesktop" data-filter="goal">
                  <option value="all">Każdy cel</option>
                  <option value="mass">Masa</option>
                  <option value="reduction">Redukcja</option>
                  <option value="strength">Siła</option>
                  <option value="health">Zdrowie / start</option>
                </select>
              </div>

              <div class="mb-3">
                <label for="levelDesktop" class="form-label">Poziom</label>
                <select class="form-select filter-input" id="levelDesktop" data-filter="level">
                  <option value="all">Każdy poziom</option>
                  <option value="beginner">Początkujący</option>
                  <option value="intermediate">Średniozaawansowany</option>
                  <option value="advanced">Zaawansowany</option>
                </select>
              </div>

              <div>
                <label class="form-label d-block">Opcje</label>
                <div class="form-check mb-2">
                  <input class="form-check-input filter-input" type="checkbox" value="yes" id="premiumDesktop" data-filter="premium">
                  <label class="form-check-label" for="premiumDesktop">Tylko premium</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input filter-input" type="checkbox" value="yes" id="featuredDesktop" data-filter="featured">
                  <label class="form-check-label" for="featuredDesktop">Tylko polecane</label>
                </div>
              </div>
            </aside>
          </div>

          <div class="col-lg-9">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3" id="zestawy">
              <div>
                <h2 class="section-title h3 mb-1">Dostępne zestawy</h2>
                <p class="text-secondary mb-0">Każda karta ma krótki opis, tagi i przyciski pod przyszłe akcje typu „szczegóły” albo „dodaj do planu”.</p>
              </div>
              <div class="d-flex gap-2">
                <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileFilters">Filtruj</button>
                <button class="btn btn-soft">+ Dodaj nowy zestaw</button>
              </div>
            </div>

            <div class="row g-3 mb-4">
              <div class="col-md-4">
                <div class="stats-card">
                  <div class="text-secondary small mb-1">Najczęstszy cel</div>
                  <div class="fw-bold">Budowa siły</div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="stats-card">
                  <div class="text-secondary small mb-1">Średni czas</div>
                  <div class="fw-bold">45-60 min</div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="stats-card">
                  <div class="text-secondary small mb-1">Tryb wdrożenia</div>
                  <div class="fw-bold">Blade / komponenty</div>
                </div>
              </div>
            </div>
            <div class="row g-4" id="setsContainer">
{{--Tutaj zaczynają sie karty--}}
            @foreach ($zestawy as $zestaw)
              <div class="col-md-6 col-xl-4 set-item" data-search="starter fit zdrowie mobilnosc poczatek" data-gender="unisex" data-goal="health" data-level="beginner" data-days="2" data-premium="no" data-featured="yes">
                <article class="set-card card border-0">
                  <div class="set-cover position-relative">
                      <img
                            src="{{$zestaw->zdjęcie}}"
                            class="w-100 h-100 object-fit-cover"
                            alt="Kalistenika dla mocarnych"
                            loading="lazy"
                        >
                  </div>
                  <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                      <h3 class="h5 mb-0">{{$zestaw->nazwa}}</h3>
                    </div>
                    <p class="text-secondary">Lekki zestaw na wejście, skupiony na ruchu całego ciała, technice i regularności.</p>
                    <div class="meta-line mb-3">
                      <span class="meta-badge">{{$zestaw->czas}}</span>
                      <span class="meta-badge">{{$zestaw->cel}}</span>
                      <span class="meta-badge">{{$zestaw->equ}}</span>
                        <span class="meta-badge">{{$zestaw->poziom}}</span>
                    </div>
                    <div class="d-flex gap-2">
                      <a href="{{$zestaw->id}}" class="btn btn-primary btn-sm">Szczegóły</a>
                      <a href="#" class="btn btn-outline-secondary btn-sm">Zapisz</a>
                    </div>
                  </div>
                </article>
              </div>
            @endforeach
            </div>
            <div class="empty-state mt-4" id="emptyState">
              <h3 class="h4 mb-2">Brak wyników</h3>
              <p class="mb-3">Nie znaleziono zestawu dla wybranych filtrów. Spróbuj zmienić płeć, poziom albo usuń filtr premium.</p>
              <button class="btn btn-primary" id="resetEmpty">Wyczyść filtry</button>
            </div>
          </div>
        </div>
      </section>

      <section class="pb-4 pb-lg-5">
        <div class="tip-card">
          <div class="row g-4 align-items-center">
            <div class="col-lg-12">
              <h2 class="h4 mb-2">Jak to potem przenieść do Laravel</h2>
              <p class="text-secondary mb-0">Możesz zrobić z tego sekcję Blade, a zestawy ładować pętlą</p>
            </div>
            {{-- <div class="col-lg-4">
              <div class="d-grid gap-2">
                <button class="btn btn-primary">Przycisk CTA</button>
                <button class="btn btn-outline-secondary">Panel administratora</button>
              </div>
            </div> --}}
          </div>
        </div>
      </section>
    </main>

    <footer class="pt-2 pb-4 text-center footer-note">
      Szablon HTML pod stronę główną katalogu zestawów. Gotowy do pocięcia na komponenty Blade.
    </footer>
  </div>

  <div class="offcanvas offcanvas-end" tabindex="-1" id="mobileFilters" aria-labelledby="mobileFiltersLabel">
    <div class="offcanvas-header">
      <h2 class="offcanvas-title h5" id="mobileFiltersLabel">Filtry zestawów</h2>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Zamknij"></button>
    </div>
    <div class="offcanvas-body">
      <div class="mb-3">
        <label for="searchMobile" class="form-label">Szukaj zestawu</label>
        <input type="text" class="form-control filter-input" id="searchMobile" data-filter="search" placeholder="Np. masa, siła, starter">
      </div>

      <div class="mb-3">
        <label for="genderMobile" class="form-label">Płeć</label>
        <select class="form-select filter-input" id="genderMobile" data-filter="gender">
          <option value="all">Wszyscy</option>
          <option value="male">Mężczyzna</option>
          <option value="female">Kobieta</option>
          <option value="unisex">Uniwersalne</option>
        </select>
      </div>

      <div class="mb-3">
        <label for="goalMobile" class="form-label">Cel</label>
        <select class="form-select filter-input" id="goalMobile" data-filter="goal">
          <option value="all">Każdy cel</option>
          <option value="mass">Masa</option>
          <option value="reduction">Redukcja</option>
          <option value="strength">Siła</option>
          <option value="health">Zdrowie / start</option>
        </select>
      </div>

      <div class="mb-3">
        <label for="levelMobile" class="form-label">Poziom</label>
        <select class="form-select filter-input" id="levelMobile" data-filter="level">
          <option value="all">Każdy poziom</option>
          <option value="beginner">Początkujący</option>
          <option value="intermediate">Średniozaawansowany</option>
          <option value="advanced">Zaawansowany</option>
        </select>
      </div>

      <div class="mb-3">
        <label for="daysMobile" class="form-label">Dni w tygodniu</label>
        <select class="form-select filter-input" id="daysMobile" data-filter="days">
          <option value="all">Dowolnie</option>
          <option value="2">2 dni</option>
          <option value="3">3 dni</option>
          <option value="4">4 dni</option>
          <option value="5">5 dni</option>
        </select>
      </div>

      <div class="form-check mb-2">
        <input class="form-check-input filter-input" type="checkbox" value="yes" id="premiumMobile" data-filter="premium">
        <label class="form-check-label" for="premiumMobile">Tylko premium</label>
      </div>

      <div class="form-check mb-4">
        <input class="form-check-input filter-input" type="checkbox" value="yes" id="featuredMobile" data-filter="featured">
        <label class="form-check-label" for="featuredMobile">Tylko polecane</label>
      </div>

      <div class="d-grid gap-2">
        <button class="btn btn-primary" id="resetMobile">Resetuj filtry</button>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const filters = {
      search: 'all',
      gender: 'all',
      goal: 'all',
      level: 'all',
      days: 'all',
      premium: false,
      featured: false
    };

    const filterInputs = document.querySelectorAll('.filter-input');
    const setItems = document.querySelectorAll('.set-item');
    const visibleCount = document.getElementById('visibleCount');
    const emptyState = document.getElementById('emptyState');
    const html = document.documentElement;
    const themeToggle = document.getElementById('themeToggle');

    function syncFilterGroup(filterName, value, isCheckbox = false) {
      document.querySelectorAll(`[data-filter="${filterName}"]`).forEach(input => {
        if (isCheckbox) {
          input.checked = value;
        } else {
          input.value = value;
        }
      });
    }

    function applyFilters() {
      let visible = 0;

      setItems.forEach(item => {
        const searchMatch = filters.search === 'all' || item.dataset.search.includes(filters.search);
        const genderMatch = filters.gender === 'all' || item.dataset.gender === filters.gender;
        const goalMatch = filters.goal === 'all' || item.dataset.goal === filters.goal;
        const levelMatch = filters.level === 'all' || item.dataset.level === filters.level;
        const daysMatch = filters.days === 'all' || item.dataset.days === filters.days;
        const premiumMatch = !filters.premium || item.dataset.premium === 'yes';
        const featuredMatch = !filters.featured || item.dataset.featured === 'yes';

        const isVisible = searchMatch && genderMatch && goalMatch && levelMatch && daysMatch && premiumMatch && featuredMatch;
        item.classList.toggle('is-hidden', !isVisible);

        if (isVisible) visible++;
      });

      visibleCount.textContent = visible;
      emptyState.style.display = visible === 0 ? 'block' : 'none';
    }

    function resetFilters() {
      filters.search = 'all';
      filters.gender = 'all';
      filters.goal = 'all';
      filters.level = 'all';
      filters.days = 'all';
      filters.premium = false;
      filters.featured = false;

      syncFilterGroup('search', '', false);
      syncFilterGroup('gender', 'all', false);
      syncFilterGroup('goal', 'all', false);
      syncFilterGroup('level', 'all', false);
      syncFilterGroup('days', 'all', false);
      syncFilterGroup('premium', false, true);
      syncFilterGroup('featured', false, true);

      applyFilters();
    }

    filterInputs.forEach(input => {
      input.addEventListener('input', event => {
        const key = event.target.dataset.filter;
        if (key === 'search') {
          filters.search = event.target.value.trim().toLowerCase() || 'all';
          syncFilterGroup('search', event.target.value, false);
        }
        applyFilters();
      });

      input.addEventListener('change', event => {
        const key = event.target.dataset.filter;

        if (key === 'search') return;

        if (event.target.type === 'checkbox') {
          filters[key] = event.target.checked;
          syncFilterGroup(key, event.target.checked, true);
        } else {
          filters[key] = event.target.value;
          syncFilterGroup(key, event.target.value, false);
        }

        applyFilters();
      });
    });

    document.getElementById('resetDesktop')?.addEventListener('click', resetFilters);
    document.getElementById('resetMobile')?.addEventListener('click', resetFilters);
    document.getElementById('resetEmpty')?.addEventListener('click', resetFilters);
    applyFilters();
  </script>
</body>
</html>
