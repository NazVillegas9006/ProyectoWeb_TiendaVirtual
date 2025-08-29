<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta http-equiv="Content-Security-Policy" content="default-src 'self'; script-src 'self' https://cdn.jsdelivr.net https://cdn.jsdelivr.net/npm; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdn.jsdelivr.net/npm; img-src 'self' data:; font-src 'self' https://cdn.jsdelivr.net https://cdn.jsdelivr.net/npm; connect-src 'self'; frame-ancestors 'self'; base-uri 'self'; form-action 'self'; upgrade-insecure-requests" />
  <title>Admin · Productos</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.2/css/all.min.css" rel="stylesheet" />
  <link href="assets/css/styles.css" rel="stylesheet" />
</head>
<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top border-bottom">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">Tienda<span class="text-primary">CR</span></a>
    <ul class="navbar-nav ms-3">
      <li class="nav-item"><a class="nav-link" href="products.php">Productos</a></li>
      <li class="nav-item"><a class="nav-link" href="cart.php">Carrito</a></li>
      <li class="nav-item"><a class="nav-link active" href="admin.php"><i class="fa fa-wrench me-1"></i>Admin</a></li>
    </ul>
  </div>
</nav>

<main class="container my-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Administración de productos</h1>
    <button class="btn btn-primary" id="btnNew"><i class="fa fa-plus me-1"></i> Nuevo producto</button>
  </div>

  <div class="alert alert-info small" id="modeNote">
    Modo: <strong id="modeLabel">Demo local</strong>. Puedes cambiar a API real en <code>assets/js/config.js</code> → <code>apiEnabled:true</code>.
  </div>

  <div class="table-responsive">
    <table class="table align-middle">
      <thead>
        <tr>
          <th>ID</th><th>Nombre</th><th>Categoría</th><th class="text-end">Precio</th><th>Imagen</th><th class="text-end">Acciones</th>
        </tr>
      </thead>
      <tbody id="prodTableBody"></tbody>
    </table>
  </div>
</main>

<!-- Modal -->
<div class="modal fade" id="prodModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <form id="prodForm">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTitle">Nuevo producto</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">ID</label>
              <input class="form-control" id="f_id" required />
            </div>
            <div class="col-md-8">
              <label class="form-label">Nombre</label>
              <input class="form-control" id="f_name" required maxlength="120" />
            </div>
            <div class="col-12">
              <label class="form-label">Descripción</label>
              <textarea class="form-control" id="f_desc" rows="2" maxlength="400"></textarea>
            </div>
            <div class="col-md-4">
              <label class="form-label">Precio (₡)</label>
              <input type="number" class="form-control" id="f_price" min="0" step="100" required />
            </div>
            <div class="col-md-4">
              <label class="form-label">Categoría</label>
              <select class="form-select" id="f_cat" required>
                <option value="electronica">Electrónica</option>
                <option value="ropa">Ropa</option>
                <option value="hogar">Hogar</option>
                <option value="viajes">Viajes</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">URL de imagen</label>
              <input class="form-control" id="f_img" placeholder="assets/img/mi-foto.jpg" />
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button class="btn btn-primary" type="submit" id="btnSave">Guardar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/adminProducts.bundle.js?v=1"></script>
</body>
</html>
