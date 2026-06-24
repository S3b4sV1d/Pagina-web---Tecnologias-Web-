<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Panel Cajero | Trux-up</title>

  <script>
    window.BASE_URL = "{{ url('/') }}";
  </script>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://kit.fontawesome.com/4df0087ba8.js" crossorigin="anonymous"></script>

  <style>
    :root {
      --trux-cajero-blue: #0056FF;
      --trux-cajero-dark: #002B5B;
      --trux-cajero-green: #198754;
    }

    body {
      background: #f8f9fa;
      font-family: 'Inter', sans-serif;
    }

    .cajero-navbar {
      background: var(--trux-cajero-dark);
      box-shadow: 0 2px 10px rgba(0,0,0,0.2);
      padding: 0.8rem 1rem;
    }

    .panel-title {
      color: var(--trux-cajero-dark);
      font-weight: 800;
    }

    .cajero-card {
      border: none;
      border-radius: 18px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.08);
      background: #fff;
    }

    #reader {
      width: 100%;
      max-width: 430px;
      margin: auto;
    }

    .producto-box {
      border-left: 5px solid var(--trux-cajero-green);
      background: #f8fff9;
      padding: 18px;
      border-radius: 12px;
    }

    .venta-item {
      border-bottom: 1px solid #eee;
      padding: 10px 0;
    }

    .total-box {
      background: var(--trux-cajero-dark);
      color: white;
      border-radius: 14px;
      padding: 18px;
    }

    .resumen-linea {
      display: flex;
      justify-content: space-between;
      font-size: 0.95rem;
      margin-bottom: 6px;
    }

    .resumen-linea strong {
      color: var(--trux-cajero-dark);
    }

    .producto-mini {
      border: 1px solid #e9ecef;
      border-radius: 14px;
      padding: 14px;
      background: #fff;
      transition: all 0.2s ease;
      height: 100%;
    }

    .producto-mini:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 18px rgba(0,0,0,0.08);
      border-color: var(--trux-cajero-blue);
    }

    .modal-productos .modal-content {
      border: none;
      border-radius: 18px;
      box-shadow: 0 20px 60px rgba(0,0,0,0.25);
    }

    .productos-scroll {
      max-height: 60vh;
      overflow-y: auto;
    }
  </style>
</head>

<body>

<nav class="navbar navbar-expand-lg cajero-navbar sticky-top">
  <div class="container-fluid">
    <a class="navbar-brand text-white fw-bold" href="#">
      <i class="fa-solid fa-cash-register me-2"></i>
      Panel Cajero
    </a>

    <div class="ms-auto d-flex align-items-center gap-3">
      <a href="{{ route('home') }}" class="text-white-50 text-decoration-none">
        <i class="fa-solid fa-house me-1"></i> Ver sitio
      </a>

      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-outline-light btn-sm">
          <i class="fa-solid fa-right-from-bracket me-1"></i> Salir
        </button>
      </form>
    </div>
  </div>
</nav>

<div class="container-fluid p-lg-5 p-4">

  <div class="mb-4">
    <h1 class="panel-title">
      <i class="fa-solid fa-barcode text-primary me-3"></i>
      Registro de Venta
    </h1>
    <p class="text-muted fs-5">
      Escanea el código de barras o selecciona productos manualmente.
    </p>
  </div>

  <div class="row g-4">
    <div class="col-lg-5">
      <div class="card cajero-card p-4">
        <h4 class="fw-bold mb-3">
          <i class="fa-solid fa-camera me-2 text-primary"></i>
          Cámara
        </h4>

        <div id="reader"></div>

        <hr>

        <label class="form-label fw-bold">Código manual</label>
        <div class="input-group">
          <input type="text" id="codigoManual" class="form-control" placeholder="Ingrese código de barras">
          <button class="btn btn-primary" onclick="buscarManual()">Buscar</button>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card cajero-card p-4 mb-4">
        <h4 class="fw-bold mb-3">
          <i class="fa-solid fa-box me-2 text-success"></i>
          Producto encontrado
        </h4>

        <div id="resultado">
          <p class="text-muted">Todavía no se escaneó ningún producto.</p>
        </div>
      </div>

      <div class="card cajero-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h4 class="fw-bold mb-0">
            <i class="fa-solid fa-boxes-stacked me-2 text-primary"></i>
            Productos
          </h4>

          <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalProductos">
            Ver más
          </button>
        </div>

        <div class="row g-3" id="productosPreview">
          <div class="col-12 text-muted">Cargando productos...</div>
        </div>
      </div>
    </div>

    <div class="col-lg-3">
      <div class="card cajero-card p-4">
        <h4 class="fw-bold mb-3">
          <i class="fa-solid fa-cart-shopping me-2 text-primary"></i>
          Venta actual
        </h4>

        <div id="listaVenta">
          <p class="text-muted">No hay productos agregados.</p>
        </div>

        <div class="total-box mt-3">
          <div class="d-flex justify-content-between">
            <span>Total:</span>
            <strong id="totalVenta">S/ 0.00</strong>
          </div>
        </div>

        <button class="btn btn-success w-100 mt-3" onclick="registrarVenta()">
          <i class="fa-solid fa-check me-1"></i>
          Registrar venta
        </button>

        <button class="btn btn-outline-danger w-100 mt-2" onclick="limpiarVenta()">
          Cancelar
        </button>
      </div>
    </div>
  </div>

  <div class="row g-4 mt-2">
    <div class="col-lg-6">
      <div class="card cajero-card p-4">
        <h4 class="fw-bold mb-3">
          <i class="fa-solid fa-file-invoice me-2 text-primary"></i>
          Comprobante y comprador
        </h4>

        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label fw-bold">Comprobante</label>
            <select id="tipoComprobante" class="form-select" onchange="actualizarTipoComprobante()">
              <option value="Boleta">Boleta</option>
              <option value="Factura">Factura</option>
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label fw-bold">Tipo</label>
            <select id="tipoCliente" class="form-select" onchange="actualizarDocumentoLabel()">
              <option value="Persona">Persona</option>
              <option value="Empresa">Empresa</option>
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label fw-bold" id="documentoLabel">DNI</label>
            <input type="text" id="documentoCliente" class="form-control" placeholder="Ingrese DNI">
          </div>

          <div class="col-md-6">
            <label class="form-label fw-bold">Nombre / Razón social</label>
            <input type="text" id="nombreCliente" class="form-control" placeholder="Cliente">
          </div>

          <div class="col-md-3">
            <label class="form-label fw-bold">Correo</label>
            <input type="email" id="correoCliente" class="form-control" placeholder="correo@gmail.com">
          </div>

          <div class="col-md-3">
            <label class="form-label fw-bold">WhatsApp</label>
            <input type="text" id="telefonoCliente" class="form-control" placeholder="999999999">
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="card cajero-card p-4">
        <h4 class="fw-bold mb-3">
          <i class="fa-solid fa-money-bill-wave me-2 text-success"></i>
          Pago e IGV
        </h4>

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label fw-bold">Método de pago</label>
            <select id="metodoPago" class="form-select" onchange="actualizarMetodoPago()">
              <option value="Efectivo">Efectivo</option>
              <option value="Yape">Yape</option>
              <option value="Plin">Plin</option>
              <option value="Tarjeta">Tarjeta</option>
            </select>
          </div>

          <div class="col-md-6" id="montoRecibidoBox">
            <label class="form-label fw-bold">Monto recibido</label>
            <input type="number" step="0.01" id="montoRecibido" class="form-control" placeholder="0.00" oninput="calcularTotales()">
          </div>
        </div>

        <hr>

        <div class="resumen-linea">
          <span>Subtotal sin IGV:</span>
          <strong id="subtotalVenta">S/ 0.00</strong>
        </div>

        <div class="resumen-linea">
          <span>IGV 18%:</span>
          <strong id="igvVenta">S/ 0.00</strong>
        </div>

        <div class="resumen-linea">
          <span>Total con IGV:</span>
          <strong id="totalVentaPago">S/ 0.00</strong>
        </div>

        <div class="resumen-linea">
          <span>Vuelto:</span>
          <strong id="vueltoVenta">S/ 0.00</strong>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade modal-productos" id="modalProductos" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title fw-bold">
          <i class="fa-solid fa-boxes-stacked me-2"></i>
          Buscar productos
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body p-4">
        <div class="input-group mb-4">
          <span class="input-group-text bg-white">
            <i class="fa-solid fa-search text-muted"></i>
          </span>
          <input type="text" id="buscarProductoLista" class="form-control" placeholder="Buscar por nombre o categoría..." oninput="filtrarProductosLista()">
        </div>

        <div class="productos-scroll">
          <div class="row g-3" id="listaProductosModal">
            <div class="col-12 text-center text-muted py-4">Cargando productos...</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/html5-qrcode"></script>

<script>
let ultimoCodigo = "";
let venta = [];
let productosDisponibles = [];

document.addEventListener('DOMContentLoaded', function () {
  cargarProductosDisponibles();
  actualizarTipoComprobante();
  actualizarMetodoPago();
  calcularTotales();
});

function cargarProductosDisponibles() {
  fetch("{{ route('cajero.productos') }}")
    .then(response => response.json())
    .then(data => {
      productosDisponibles = data;
      renderProductosPreview();
      renderProductosModal(data);
    })
    .catch(() => {
      document.getElementById('productosPreview').innerHTML = `<div class="col-12 text-danger">Error al cargar productos.</div>`;
      document.getElementById('listaProductosModal').innerHTML = `<div class="col-12 text-danger">Error al cargar productos.</div>`;
    });
}

function productoCard(p, small = false) {
  const nombreSeguro = String(p.name).replace(/'/g, "\\'");
  return `
    <div class="${small ? 'col-12' : 'col-md-6 col-lg-4'}">
      <div class="producto-mini">
        <div class="fw-bold mb-1">${p.name}</div>
        <div class="small text-muted mb-2">${p.category}</div>
        <div class="d-flex justify-content-between mb-2">
          <span>Precio:</span>
          <strong>S/ ${parseFloat(p.price).toFixed(2)}</strong>
        </div>
        <div class="d-flex justify-content-between mb-3">
          <span>Stock:</span>
          <strong>${p.stock}</strong>
        </div>
        <button class="btn btn-success btn-sm w-100"
          onclick="agregarProductoDirecto(${p.id}, '${nombreSeguro}', ${p.price}, ${p.stock})">
          <i class="fa-solid fa-plus me-1"></i>
          Seleccionar
        </button>
      </div>
    </div>
  `;
}

function renderProductosPreview() {
  const contenedor = document.getElementById('productosPreview');
  const dosProductos = productosDisponibles.slice(0, 2);

  if (!dosProductos.length) {
    contenedor.innerHTML = `<div class="col-12 text-muted">No hay productos disponibles.</div>`;
    return;
  }

  contenedor.innerHTML = dosProductos.map(p => productoCard(p, true)).join('');
}

function renderProductosModal(productos) {
  const contenedor = document.getElementById('listaProductosModal');

  if (!productos.length) {
    contenedor.innerHTML = `<div class="col-12 text-center text-muted py-4">No hay productos disponibles.</div>`;
    return;
  }

  contenedor.innerHTML = productos.map(p => productoCard(p, false)).join('');
}

function filtrarProductosLista() {
  const texto = document.getElementById('buscarProductoLista').value.toLowerCase();

  const filtrados = productosDisponibles.filter(p =>
    p.name.toLowerCase().includes(texto) ||
    p.category.toLowerCase().includes(texto)
  );

  renderProductosModal(filtrados);
}

function agregarProductoDirecto(id, nombre, precio, stock) {
  const existe = venta.find(item => item.id === id);

  if (existe) {
    if (existe.cantidad + 1 > stock) {
      alert("Stock insuficiente para " + nombre);
      return;
    }
    existe.cantidad += 1;
  } else {
    venta.push({
      id: id,
      nombre: nombre,
      precio: precio,
      cantidad: 1
    });
  }

  renderVenta();
}

function obtenerTotalVenta() {
  return venta.reduce((total, item) => total + (item.precio * item.cantidad), 0);
}

function calcularTotales() {
  const total = obtenerTotalVenta();
  const subtotal = total / 1.18;
  const igv = total - subtotal;

  const montoRecibido = parseFloat(document.getElementById('montoRecibido')?.value || 0);
  const metodoPago = document.getElementById('metodoPago')?.value || 'Efectivo';

  let vuelto = 0;

  if (metodoPago === 'Efectivo' && total > 0) {
    vuelto = montoRecibido - total;
    if (vuelto < 0) vuelto = 0;
  }

  document.getElementById('subtotalVenta').innerText = "S/ " + subtotal.toFixed(2);
  document.getElementById('igvVenta').innerText = "S/ " + igv.toFixed(2);
  document.getElementById('totalVentaPago').innerText = "S/ " + total.toFixed(2);
  document.getElementById('vueltoVenta').innerText = "S/ " + vuelto.toFixed(2);
}

function actualizarMetodoPago() {
  const metodo = document.getElementById('metodoPago').value;
  const box = document.getElementById('montoRecibidoBox');

  if (metodo === 'Efectivo') {
    box.style.display = 'block';
  } else {
    box.style.display = 'none';
    document.getElementById('montoRecibido').value = '';
  }

  calcularTotales();
}

function actualizarTipoComprobante() {
  const comprobante = document.getElementById('tipoComprobante').value;
  const tipoCliente = document.getElementById('tipoCliente');

  if (comprobante === 'Factura') {
    tipoCliente.value = 'Empresa';
    tipoCliente.disabled = true;
  } else {
    tipoCliente.value = 'Persona';
    tipoCliente.disabled = false;
  }

  actualizarDocumentoLabel();
}

function actualizarDocumentoLabel() {
  const tipo = document.getElementById('tipoCliente').value;
  const label = document.getElementById('documentoLabel');
  const input = document.getElementById('documentoCliente');

  if (tipo === 'Empresa') {
    label.innerText = 'RUC';
    input.placeholder = 'Ingrese RUC';
  } else {
    label.innerText = 'DNI';
    input.placeholder = 'Ingrese DNI';
  }
}

function buscarProducto(codigo) {
  if (!codigo) return;

  document.getElementById('codigoManual').value = codigo;

  fetch("{{ route('cajero.buscarCodigo') }}", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
    },
    body: JSON.stringify({ codigo: codigo })
  })
  .then(response => response.json())
  .then(data => {
    const resultado = document.getElementById("resultado");

    if (!data.success) {
      resultado.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
      return;
    }

    const p = data.producto;

    resultado.innerHTML = `
      <div class="producto-box">
        <h5 class="fw-bold">${p.nombre}</h5>
        <p class="mb-1"><b>Precio:</b> S/ ${parseFloat(p.precio).toFixed(2)}</p>
        <p class="mb-3"><b>Stock:</b> ${p.stock}</p>

        <label class="form-label fw-bold">Cantidad</label>
        <input type="number" id="cantidadProducto" class="form-control" value="1" min="1" max="${p.stock}">

        <button class="btn btn-success w-100 mt-3" onclick="agregarAVenta(${p.id}, '${String(p.nombre).replace(/'/g, "\\'")}', ${p.precio}, ${p.stock})">
          Agregar a venta
        </button>
      </div>
    `;
  });
}

function buscarManual() {
  const codigo = document.getElementById('codigoManual').value;
  buscarProducto(codigo);
}

function agregarAVenta(id, nombre, precio, stock) {
  const cantidad = parseInt(document.getElementById('cantidadProducto').value);

  if (cantidad < 1 || cantidad > stock) {
    alert("Cantidad inválida o stock insuficiente");
    return;
  }

  const existe = venta.find(item => item.id === id);

  if (existe) {
    if (existe.cantidad + cantidad > stock) {
      alert("Stock insuficiente para " + nombre);
      return;
    }
    existe.cantidad += cantidad;
  } else {
    venta.push({
      id: id,
      nombre: nombre,
      precio: precio,
      cantidad: cantidad
    });
  }

  renderVenta();
}

function renderVenta() {
  const lista = document.getElementById('listaVenta');
  const totalTexto = document.getElementById('totalVenta');

  if (venta.length === 0) {
    lista.innerHTML = `<p class="text-muted">No hay productos agregados.</p>`;
    totalTexto.innerText = "S/ 0.00";
    calcularTotales();
    return;
  }

  let html = "";
  let total = 0;

  venta.forEach((item, index) => {
    const subtotal = item.precio * item.cantidad;
    total += subtotal;

    html += `
      <div class="venta-item">
        <div class="fw-bold">${item.nombre}</div>
        <div class="small text-muted">
          ${item.cantidad} x S/ ${parseFloat(item.precio).toFixed(2)}
        </div>
        <div class="d-flex justify-content-between mt-1">
          <strong>S/ ${subtotal.toFixed(2)}</strong>
          <button class="btn btn-sm btn-outline-danger" onclick="quitarItem(${index})">
            <i class="fa-solid fa-trash"></i>
          </button>
        </div>
      </div>
    `;
  });

  lista.innerHTML = html;
  totalTexto.innerText = "S/ " + total.toFixed(2);
  calcularTotales();
}

function quitarItem(index) {
  venta.splice(index, 1);
  renderVenta();
}

function limpiarVenta() {
  venta = [];
  renderVenta();
}

function registrarVenta() {
  if (venta.length === 0) {
    alert("Agrega productos antes de registrar la venta.");
    return;
  }

  const nombreCliente = document.getElementById('nombreCliente').value.trim();
  const metodoPago = document.getElementById('metodoPago').value;
  const montoRecibido = parseFloat(document.getElementById('montoRecibido').value || 0);
  const total = obtenerTotalVenta();

  if (!nombreCliente) {
    alert("Ingresa el nombre o razón social del comprador.");
    return;
  }

  if (metodoPago === 'Efectivo' && montoRecibido < total) {
    alert("El monto recibido es menor al total.");
    return;
  }

  fetch("{{ route('cajero.registrarVenta') }}", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
    },
    body: JSON.stringify({
      productos: venta.map(item => ({
        id: item.id,
        cantidad: item.cantidad
      })),

      tipo_comprobante: document.getElementById('tipoComprobante').value,
      tipo_cliente: document.getElementById('tipoCliente').value,
      documento_cliente: document.getElementById('documentoCliente').value,
      nombre_cliente: nombreCliente,
      correo_cliente: document.getElementById('correoCliente').value,
      telefono_cliente: document.getElementById('telefonoCliente').value,

      metodo_pago: metodoPago,
      monto_recibido: metodoPago === 'Efectivo' ? montoRecibido : null
    })
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      alert(
        "Venta registrada correctamente.\n" +
        "Subtotal: S/ " + parseFloat(data.subtotal).toFixed(2) + "\n" +
        "IGV: S/ " + parseFloat(data.igv).toFixed(2) + "\n" +
        "Total: S/ " + parseFloat(data.total).toFixed(2) + "\n" +
        "Vuelto: S/ " + parseFloat(data.vuelto).toFixed(2)
      );

      limpiarVenta();
      document.getElementById("resultado").innerHTML = `<p class="text-muted">Todavía no se escaneó ningún producto.</p>`;
      document.getElementById("codigoManual").value = "";
      document.getElementById("documentoCliente").value = "";
      document.getElementById("nombreCliente").value = "";
      document.getElementById("correoCliente").value = "";
      document.getElementById("telefonoCliente").value = "";
      document.getElementById("montoRecibido").value = "";
      calcularTotales();
      cargarProductosDisponibles();
    } else {
      alert(data.message);
    }
  });
}

function onScanSuccess(decodedText) {
  if (decodedText !== ultimoCodigo) {
    ultimoCodigo = decodedText;
    buscarProducto(decodedText);
  }
}

const scanner = new Html5QrcodeScanner("reader", {
  fps: 10,
  qrbox: 250
});

scanner.render(onScanSuccess);
</script>

</body>
</html>