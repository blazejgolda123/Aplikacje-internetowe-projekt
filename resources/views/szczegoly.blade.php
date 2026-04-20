<!DOCTYPE html>
<html lang="pl" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Szczegóły jednostki treningowej</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
      --bg-main: #f4f7fb;
      --bg-card: #ffffff;
      --bg-soft: #eef4ff;
      --text-main: #172033;
      --text-muted: #6b7280;
      --border-soft: rgba(23, 32, 51, 0.1);
      --accent: #0d6efd;
      --accent-soft: rgba(13, 110, 253, 0.12);
      --success-soft: rgba(25, 135, 84, 0.14);
      --warning-soft: rgba(255, 193, 7, 0.18);
      --shadow-soft: 0 18px 42px rgba(15, 23, 42, 0.08);
      --radius-xl: 1.25rem;
      --radius-lg: 1rem;
    }
    body {
      font-family: 'Inter', sans-serif;
      background: var(--bg-main);
      color: var(--text-main);
    }

    .navbar-shell,
    .hero-panel,
    .info-card,
    .side-card,
    .accordion-item,
    .table-wrap,
    .timeline-card {
      background: var(--bg-card);
      border: 1px solid var(--border-soft);
      box-shadow: var(--shadow-soft);
      border-radius: var(--radius-lg);
    }

    .navbar-shell {
      border-radius: 0 0 1.25rem 1.25rem;
    }

    .brand-mark {
      width: 42px;
      height: 42px;
      border-radius: 14px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, var(--accent), #78a9ff);
      color: white;
      font-weight: 800;
    }

    .hero-panel {
      padding: 2rem;
      overflow: hidden;
      position: relative;
    }

    .hero-panel::after {
      content: "";
      position: absolute;
      inset: auto -80px -80px auto;
      width: 220px;
      height: 220px;
      background: radial-gradient(circle, var(--accent-soft), transparent 65%);
      pointer-events: none;
    }

    .section-title {
      font-weight: 800;
      letter-spacing: -0.02em;
    }

    .hero-badges,
    .meta-list {
      display: flex;
      flex-wrap: wrap;
      gap: .6rem;
    }

    .hero-badge,
    .meta-chip {
      border-radius: 999px;
      padding: .48rem .8rem;
      font-size: .82rem;
      font-weight: 700;
    }

    .hero-badge {
      background: var(--accent-soft);
      color: var(--accent);
    }

    .meta-chip {
      background: var(--bg-soft);
      color: var(--text-muted);
      border: 1px solid var(--border-soft);
    }

    .info-card,
    .side-card,
    .table-wrap,
    .timeline-card {
      padding: 1.25rem;
      height: 100%;
    }

    .stat-box {
      border: 1px solid var(--border-soft);
      background: var(--bg-soft);
      border-radius: 1rem;
      padding: 1rem;
      height: 100%;
    }

    .stat-value {
      font-size: 1.5rem;
      font-weight: 800;
    }

    .nav-pills .nav-link {
      border-radius: .9rem;
      color: var(--text-muted);
      font-weight: 600;
      padding: .75rem 1rem;
    }

    .nav-pills .nav-link.active {
      background: var(--accent);
      color: white;
    }

    .tab-pane-inner {
      padding-top: 1rem;
    }

    .accordion {
      --bs-accordion-color: var(--text-main);
      --bs-accordion-bg: transparent;
      --bs-accordion-border-color: transparent;
      --bs-accordion-btn-color: var(--text-main);
      --bs-accordion-btn-bg: var(--bg-card);
      --bs-accordion-active-bg: var(--accent-soft);
      --bs-accordion-active-color: var(--accent);
      --bs-accordion-btn-focus-box-shadow: none;
    }

    .accordion-item {
      overflow: hidden;
      margin-bottom: .9rem;
    }

    .accordion-item:last-child {
      margin-bottom: 0;
    }

    .accordion-button:not(.collapsed) {
      box-shadow: none;
    }

    .exercise-table {
      --bs-table-bg: transparent;
      --bs-table-color: var(--text-main);
      --bs-table-border-color: var(--border-soft);
      margin-bottom: 0;
    }

    .exercise-table thead th {
      color: var(--text-muted);
      font-weight: 700;
      white-space: nowrap;
    }

    .note-box {
      border-left: 4px solid var(--accent);
      background: var(--bg-soft);
      border-radius: .85rem;
      padding: 1rem;
    }

    .timeline-step {
      display: flex;
      gap: 1rem;
      padding: .95rem 0;
      border-bottom: 1px solid var(--border-soft);
    }

    .timeline-step:last-child {
      border-bottom: 0;
      padding-bottom: 0;
    }

    .step-number {
      width: 34px;
      height: 34px;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: var(--accent-soft);
      color: var(--accent);
      font-weight: 800;
      flex-shrink: 0;
    }

    .btn,
    .form-select {
      border-radius: .9rem;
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

    .muted {
      color: var(--text-muted);
    }

    @media (max-width: 991.98px) {
      .hero-panel {
        padding: 1.5rem;
      }
    }
  </style>
</head>
<body>
  <div class="container py-3 py-lg-4">
    <nav class="navbar-shell d-flex justify-content-between align-items-center px-3 px-lg-4 py-3 mb-4">
      <a href="#" class="text-decoration-none d-flex align-items-center gap-3 text-reset fw-bold">
        <span class="brand-mark">F</span>
        <span>
          FitSet
          <small class="d-block fw-normal text-secondary">szczegóły jednostki treningowej</small>
        </span>
      </a>

      <div class="d-flex gap-2 align-items-center">
        <a href="#" class="btn btn-outline-secondary">← Wróć do listy</a>
        <button class="btn btn-outline-secondary" id="themeToggle">🌙</button>
      </div>
    </nav>

    <main>
      <section class="hero-panel mb-4 mb-lg-5">
        <div class="row g-4 align-items-center">
          <div class="col-lg-8">
            <h1 class="display-6 section-title mb-3">Kalistenika dla mocarnych</h1>
            <p class="lead text-secondary mb-4">Teraz ten widok jest ustawiony poprawnie pod pojedynczą gotową jednostkę treningową, a nie plan tygodniowy. Po kliknięciu w nazwę zestawu użytkownik widzi czas trwania, poziom, wymagania, przebieg sesji i listę ćwiczeń tej jednej jednostki.</p>
            <div class="meta-list mb-4">
              <span class="meta-chip">{{$zestaw->czas}}</span>
              <span class="meta-chip">Poziom: {{$zestaw->poziom}}</span>
              <span class="meta-chip">Cel: {{$zestaw->cel}}</span>
              <span class="meta-chip">Sprzęt: {{$zestaw->equ}}</span>
            </div>
            <div class="d-flex flex-wrap gap-2">
              <button class="btn btn-primary">Rozpocznij jednostkę</button>
              <button class="btn btn-soft">Dodaj do ulubionych</button>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="row g-3">
              <div class="col-6 col-lg-12">
                <div class="stat-box">
                  <div class="muted small mb-1">Poziom trudności</div>
                  <div class="stat-value">8/10</div>
                </div>
              </div>
              <div class="col-6 col-lg-12">
                <div class="stat-box">
                  <div class="muted small mb-1">Szacowany czas</div>
                  <div class="stat-value">45 min</div>
                </div>
              </div>
              <div class="col-12">
                <div class="stat-box">
                  <div class="muted small mb-1">Najlepszy dla</div>
                  <div class="fw-semibold">Osób, które chcą zrobić mocną sesję kalisteniczną z elementami siły, stabilizacji i core.</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="mb-4">
        <div class="row g-4">
          <div class="col-lg-8">
            <div class="info-card mb-4">
              <ul class="nav nav-pills gap-2 mb-2" id="setTabs" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="opis-tab" data-bs-toggle="pill" data-bs-target="#opis-pane" type="button" role="tab" aria-controls="opis-pane" aria-selected="true">Opis</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="cwiczenia-tab" data-bs-toggle="pill" data-bs-target="#cwiczenia-pane" type="button" role="tab" aria-controls="cwiczenia-pane" aria-selected="false">Ćwiczenia</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="przebieg-tab" data-bs-toggle="pill" data-bs-target="#przebieg-pane" type="button" role="tab" aria-controls="przebieg-pane" aria-selected="false">Przebieg sesji</button>
                </li>
              </ul>

              <div class="tab-content">
                <div class="tab-pane fade show active tab-pane-inner" id="opis-pane" role="tabpanel" aria-labelledby="opis-tab" tabindex="0">
                  <h2 class="h4 mb-3">O tej jednostce</h2>
                  <p class="muted">To gotowa sesja treningowa, którą użytkownik odpala jako pojedynczy trening. Nie jest to rozpiska na tydzień, tylko jedna kompletna jednostka: rozgrzewka, główna część, akcesoria i finisher.</p>
                </div>

                <div class="tab-pane fade tab-pane-inner" id="cwiczenia-pane" role="tabpanel" aria-labelledby="cwiczenia-tab" tabindex="0">
                  <h2 class="h4 mb-3">Lista ćwiczeń</h2>
                  <div class="table-wrap p-0 border-0 shadow-none">
                    <div class="table-responsive-lg">
                      <table class="table exercise-table align-middle">
                        <thead>
                          <tr>
                            <th>Ćwiczenie</th>
                            <th>Serie</th>
                            <th>Powtórzenia / czas</th>
                            <th>Uwagi</th>
                          </tr>
                        </thead>
                        <tbody>
                            @foreach($zestaw->cwiczenia as $cwiczenie)
                                <tr>
                                    <td>{{$cwiczenie->nazwa}}</td>
                                    <td>{{$cwiczenie->serie}}</td>
                                    <td>{{$cwiczenie->powtórzenia}}</td>
                                </tr>
                            @endforeach
                          {{-- <tr>
                            <td>Rozgrzewka</td>
                            <td>Scapula pull-ups</td>
                            <td>2</td>
                            <td>10</td>
                            <td>Aktywacja łopatek</td>
                          </tr>
                          <tr>
                            <td>Główne</td>
                            <td>Podciąganie nachwytem</td>
                            <td>5</td>
                            <td>5-8</td>
                            <td>Kontrolowane tempo</td>
                          </tr>
                          <tr>
                            <td>Główne</td>
                            <td>Dipy na poręczach</td>
                            <td>4</td>
                            <td>8-10</td>
                            <td>Pełny zakres</td>
                          </tr>
                          <tr>
                            <td>Akcesoria</td>
                            <td>Pike push-ups</td>
                            <td>3</td>
                            <td>10</td>
                            <td>Barki i stabilizacja</td>
                          </tr>
                          <tr>
                            <td>Finisher</td>
                            <td>Hollow body hold</td>
                            <td>3</td>
                            <td>30-40 s</td>
                            <td>Core</td>
                          </tr> --}}
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>

                <div class="tab-pane fade tab-pane-inner" id="przebieg-pane" role="tabpanel" aria-labelledby="przebieg-tab" tabindex="0">
                  <h2 class="h4 mb-3">Jak wygląda sesja</h2>
                  <div class="timeline-card border-0 shadow-none p-0">
                    <div class="timeline-step">
                      <span class="step-number">1</span>
                      <div>
                        <div class="fw-semibold">Rozgrzewka — 8-10 min</div>
                        <div class="muted">Mobilizacja barków, nadgarstków i aktywacja obręczy barkowej przed częścią główną.</div>
                      </div>
                    </div>
                    <div class="timeline-step">
                      <span class="step-number">2</span>
                      <div>
                        <div class="fw-semibold">Blok siłowy — 20-25 min</div>
                        <div class="muted">Najcięższa część treningu: podciągania i dipy w głównych seriach roboczych.</div>
                      </div>
                    </div>
                    <div class="timeline-step">
                      <span class="step-number">3</span>
                      <div>
                        <div class="fw-semibold">Akcesoria — 10-15 min</div>
                        <div class="muted">Ćwiczenia pomocnicze pod barki, stabilność i domknięcie objętości.</div>
                      </div>
                    </div>
                    <div class="timeline-step">
                      <span class="step-number">4</span>
                      <div>
                        <div class="fw-semibold">Finisher — 5 min</div>
                        <div class="muted">Krótka końcówka na core i napięcie całego ciała.</div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="info-card">
              <h2 class="h4 mb-3">Najczęstsze pytania</h2>
              <div class="accordion" id="faqAccordion">
                <div class="accordion-item">
                  <h3 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faqOne" aria-expanded="true" aria-controls="faqOne">
                      Czy to jest cały plan treningowy?
                    </button>
                  </h3>
                  <div id="faqOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                    <div class="accordion-body muted">Nie, to pojedyncza gotowa jednostka treningowa. Użytkownik może ją odpalić jako jeden trening w danym dniu.</div>
                  </div>
                </div>

                <div class="accordion-item">
                  <h3 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqTwo" aria-expanded="false" aria-controls="faqTwo">
                      Czy można skrócić trening do 30 minut?
                    </button>
                  </h3>
                  <div id="faqTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body muted">Tak, można obciąć część akcesoriów albo skrócić przerwy w lżejszych ćwiczeniach.</div>
                  </div>
                </div>

                <div class="accordion-item">
                  <h3 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqThree" aria-expanded="false" aria-controls="faqThree">
                      Jaki sprzęt jest potrzebny?
                    </button>
                  </h3>
                  <div id="faqThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body muted">Najlepiej drążek, poręcze i trochę miejsca do pracy z masą ciała.</div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-4">
            <div class="side-card mb-4">
              <h2 class="h5 mb-3">Szybkie informacje</h2>
              <div class="timeline-step">
                <span class="step-number">⏱</span>
                <div>
                  <div class="fw-semibold">Czas trwania</div>
                  <div class="muted">30-60 minut</div>
                </div>
              </div>
              <div class="timeline-step">
                <span class="step-number">🔥</span>
                <div>
                  <div class="fw-semibold">Typ jednostki</div>
                  <div class="muted">Siła + kalistenika</div>
                </div>
              </div>
              <div class="timeline-step">
                <span class="step-number">🏋</span>
                <div>
                  <div class="fw-semibold">Sprzęt</div>
                  <div class="muted">Drążek, poręcze, własne ciało</div>
                </div>
              </div>
              <div class="timeline-step">
                <span class="step-number">📈</span>
                <div>
                  <div class="fw-semibold">Poziom</div>
                  <div class="muted">Średniozaawansowany / zaawansowany</div>
                </div>
              </div>
            </div>

            <div class="side-card mb-4">
              <h2 class="h5 mb-3">Co można dodać później</h2>
              <ul class="list-group list-group-flush">
                <li class="list-group-item px-0" style="background: transparent; color: inherit; border-color: var(--border-soft);">Timer odpoczynku między seriami</li>
                <li class="list-group-item px-0" style="background: transparent; color: inherit; border-color: var(--border-soft);">Wideo do każdego ćwiczenia</li>
                <li class="list-group-item px-0" style="background: transparent; color: inherit; border-color: var(--border-soft);">Przycisk „oznacz jako wykonane”</li>
                <li class="list-group-item px-0" style="background: transparent; color: inherit; border-color: var(--border-soft);">Komentarze użytkowników</li>
              </ul>
            </div>

            <div class="side-card">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 mb-0">Akcje</h2>
                <span class="badge text-bg-success">Gotowe</span>
              </div>
              <div class="d-grid gap-2">
                <button class="btn btn-primary">Start treningu</button>
                <button class="btn btn-outline-secondary">Dodaj do planu</button>
                <button class="btn btn-soft">Udostępnij</button>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
