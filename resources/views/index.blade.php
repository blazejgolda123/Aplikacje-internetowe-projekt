<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <div class="container p-5 bg-dark text-white">
    <nav class="navbar navbar-expand-sm bg-light">

  <div class="container-fluid justify-content-center">
    <!-- Links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" href="#">Treningi</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#">Progress</a>
      </li>
    </ul>
  </div>

</nav>
<div class="container-fluid my-5">
    <form action="/action_page.php">
      <div class="row mb-4">
      <h4 class="text-primary">Dodaj trening</h4>
        <legend class="col-form-label col-sm-3 pt-0">Płeć</legend>
        <div class="col-sm-3">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" value="" id="checkDefault">
            <label class="form-check-label" for="checkDefault">
              mężczyzna
            </label>
          </div>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" value="" id="checkChecked" checked>
          <label class="form-check-label" for="checkChecked">
            kobieta
          </label>
        </div>
        </div>
        <legend class="col-form-label col-sm-3 pt-0">Cel treningowy</legend>
        <div class="col-sm-3">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" value="" id="checkDefault">
            <label class="form-check-label" for="checkDefault">
              spalanie tkanki tłusczowej
            </label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" value="" id="checkDefault">
            <label class="form-check-label" for="checkDefault">
              budowa masy mięśniowej
            </label>
          </div>
        </div>
        </div>
        <div class="row mb-4" id="jd">
        <legend class="col-form-label col-sm-3 pt-0">Preferowany trening</legend>
          <div class="col-sm-3">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" value="" id="checkDefault">
              <label class="form-check-label" for="checkDefault">
                ciężary
              </label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" value="" id="checkDefault">
              <label class="form-check-label" for="checkDefault">
                własna masa ciała
              </label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" value="" id="checkDefault">
              <label class="form-check-label" for="checkDefault">
                trening hybrydowy
              </label>
            </div>
          </div>
        <legend class="col-form-label col-sm-2 pt-0">Dostępny sprzęt</legend>
          <div class="col-sm-2">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" value="" id="checkDefault">
              <label class="form-check-label" for="checkDefault">
                Chodzę na siłownie
              </label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" value="" id="checkDefault1">
              <label class="form-check-label" for="checkDefault">
                Ćwicze w domu
              </label>
            </div>
          </div>
        </div>
  </form>
  <button type="submit" class="btn btn-primary mb-3">Filtruj</button>
</div>
<div class="container-fluid my-5">

  <h4 class="text-primary">Wybrane treningi</h4>
  <div class="row mb-4">
    @foreach ($zestawy as $zestaw)
    <div class="col-sm-4 d-flex justify-content-around">
    <div class="card" style="width: 16rem;">
      <img src="{{asset('img/kali.jpg')}}" class="card-img-top" alt="...">
        <div class="card-body">
          <div class="row mb-4">
            <h5 class="card-title">{{$zestaw->nazwa}}</h5>
            <!-- <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p> -->
            <legend class="col-form-label col-sm-6 pt-0 mb-2">Czas trwania</legend>
              <div class="col-sm-6 mb-2">
                <div class="text-end">
                <p class="card-text">{{$zestaw->czas}}</p>
                </div>
              </div>
            <legend class="col-form-label col-sm-6 pt-0 mb-2">Preferowany typ:</legend>
              <div class="col-sm-6 mb-2">
                <div class="text-end">
                <p class="card-text ">{{$zestaw->preferencja}}</p>
                </div>
              </div>
          </div>
          <a href="#" class="btn btn-primary">Więcej</a>
        </div>
      </div>
    </div>
    @endforeach
  </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="js/skrypt.js"></script>
  </body>
</html>
