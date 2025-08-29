<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta http-equiv="Content-Security-Policy" content="default-src 'self'; script-src 'self' https://cdn.jsdelivr.net https://cdn.jsdelivr.net/npm; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdn.jsdelivr.net/npm; img-src 'self' data:; font-src 'self' https://cdn.jsdelivr.net https://cdn.jsdelivr.net/npm; connect-src 'self'; frame-ancestors 'self'; base-uri 'self'; form-action 'self'; upgrade-insecure-requests" />
  <meta name="referrer" content="no-referrer" />
  <meta name="description" content="Tienda Virtual - Proyecto Final ITI-523" />
  <meta name="robots" content="noindex,nofollow" />
  <title>Confirmación · Tienda Virtual</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.2/css/all.min.css" rel="stylesheet" />
  <link href="assets/css/styles.css" rel="stylesheet" />
</head>
<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top border-bottom">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">Tienda<span class="text-primary">CR</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExample">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarsExample">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="products.php">Productos</a></li>
        <li class="nav-item"><a class="nav-link" href="checkout.php">Pagar</a></li>
      </ul>
      <a class="btn btn-outline-primary position-relative" href="cart.php">
        <i class="fa-solid fa-cart-shopping me-1"></i> Carrito
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cart-count">0</span>
      </a>
    </div>
  </div>
</nav>
<main class="container my-5">
  <div class="text-center mb-4">
    <i class="fa-regular fa-circle-check display-4 text-success"></i>
    <h1 class="h3 mt-2">¡Pedido confirmado!</h1>
    <p class="text-muted">Gracias por tu compra. Te enviamos un correo con los detalles.</p>
  </div>
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card shadow-sm">
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <div><span class="text-muted">Número de pedido</span><div class="fw-bold" id="orderId">-</div></div>
            </div>
            <div class="col-md-6">
              <div><span class="text-muted">Núm. de seguimiento</span><div class="fw-bold" id="tracking">-</div></div>
            </div>
            <div class="col-md-6">
              <div><span class="text-muted">Fecha</span><div class="fw-bold" id="orderDate">-</div></div>
            </div>
            <div class="col-md-6">
              <div><span class="text-muted">Total</span><div class="fw-bold" id="orderTotal">₡0</div></div>
            </div>
          </div>
          <hr />
          <div id="itemsList" class="small"></div>
          <div class="d-flex gap-2 mt-3">
            <a class="btn btn-outline-secondary" href="products.php">Seguir comprando</a>
            <a class="btn btn-primary" id="invoiceBtn" href="#">Ver factura</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
<script type="module" src="assets/js/confirmacion.js"></script>

<footer class="border-top mt-5 py-4">
  <div class="container small text-muted d-flex flex-column flex-md-row justify-content-between">
    <div>© <span id="year"></span> TiendaCR — Proyecto Final ITI-523</div>
    <div>Hecho con Bootstrap 5.3 · <a href="README.md" class="link-secondary">Docs</a></div>
  </div>
</footer>
<script>document.getElementById('year').textContent = new Date().getFullYear();</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script type="module" src="assets/js/app.js"></script>
</body>
</html>
