<?php
require_once __DIR__ . '/../../modelo/auth.php';
exigir_sesion_pagina('/proyecto/view/Paginas/login.php');

$articulo = $_SESSION['articulo'] ?? [
    'id_articulo' => '',
    'codigo'      => '',
    'nombre'      => '',
    'descripcion' => '',
    'precio'      => '',
    'stock'       => ''
];

$mensaje = $_SESSION['mensaje'] ?? '';
$tipoMensaje = $_SESSION['tipo_mensaje'] ?? 'info';

unset($_SESSION['articulo'], $_SESSION['mensaje'], $_SESSION['tipo_mensaje']);

function e($valor) {
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Artículos - HogarExpress</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <script src="https://code.jquery.com/jquery-3.3.1.js"></script>
    <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.0/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.0/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.2.1/js/buttons.print.min.js"></script>
    <link href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css" rel="stylesheet"/>
    <link href="https://cdn.datatables.net/buttons/1.6.0/css/buttons.dataTables.min.css" rel="stylesheet"/>

    <style>
        :root {
            --primary-color: #4a6fa5;
            --secondary-color: #ff7e5f;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
            --accent-color: #6bbd99;
        }
        .navbar { background-color: var(--primary-color) !important; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .navbar-brand { font-weight: 700; letter-spacing: 0.3px; display: flex; align-items: center; gap: 10px; }
        .navbar-brand svg { width: 38px; height: 38px; display: block; border-radius: 9px; box-shadow: 0 2px 6px rgba(0, 0, 0, 0.18); }
        .brand-light { font-weight: 400; opacity: 0.92; }
        .nav-link { font-weight: 500; transition: all 0.3s ease; }
        .nav-link:hover, .nav-link.active { color: var(--secondary-color) !important; font-weight: 600; }
        .card-header { background-color: var(--primary-color) !important; color: white; }
        .btn-primary { background-color: var(--secondary-color); border-color: var(--secondary-color); }
        .btn-primary:hover { background-color: #e06b4d; border-color: #e06b4d; }
        .btn-success { background-color: var(--accent-color); border-color: var(--accent-color); }
        .btn-success:hover { background-color: #5aa786; border-color: #5aa786; }
        .card, .table-card { border: none; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        body { background-color: var(--light-color); }
        .table-card { background-color: #ffffff; padding: 20px; }
        #articulosTable { width: 100% !important; box-sizing: border-box; margin: 0.75rem 0 !important; }
        #articulosTable th, #articulosTable td { box-sizing: border-box; vertical-align: middle; }
        #articulosTable thead { background-color: var(--primary-color); color: white; }
        #articulosTable tbody tr { cursor: pointer; transition: background-color 0.2s; }
        #articulosTable tbody tr:hover > td { box-shadow: inset 0 0 0 9999px rgba(74, 111, 165, 0.12); }
        #articulosTable tbody tr.selected > td { box-shadow: inset 0 0 0 9999px rgba(74, 111, 165, 0.22) !important; }
        .dataTables_wrapper .dt-buttons, .dataTables_wrapper .dataTables_filter { margin-bottom: 10px; }
        .dataTables_wrapper .table-responsive { clear: both; width: 100%; padding-top: 6px; }
        .form-check-input:checked { background-color: var(--secondary-color); border-color: var(--secondary-color); }
        .total-section { background-color: var(--light-color); padding: 15px; border-radius: 8px; margin-top: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .total-value { font-weight: bold; color: var(--primary-color); font-size: 1.2rem; }
        #ticketPrint { display: none; }
        @media print {
            body.en-ticket > *:not(#ticketPrint) { display: none !important; }
            body.en-ticket { background: #fff !important; }
            body.en-ticket #ticketPrint { display: block !important; padding: 16px; }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="/proyecto/view/Paginas/Articulos.php">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 40" width="38" height="38" aria-hidden="true">
                    <defs><linearGradient id="he-bg" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#ff8a6b"/><stop offset="100%" stop-color="#df5a3e"/></linearGradient></defs>
                    <rect width="40" height="40" rx="10" fill="url(#he-bg)"/>
                    <path d="M17.3 13.5a2.7 2.7 0 1 1 4.1 2.3c-.9.6-1.4 1.2-1.4 2.2v1.2M20 19.2 9.4 27.6c-.9.7-.4 2.2.8 2.2h19.6c1.2 0 1.7-1.5.8-2.2L20 19.2Z" fill="none" stroke="#fff" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>Hogar<span class="brand-light">Express</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    
                    <?php if (es_admin()): ?>
    <li class="nav-item">
        <a class="nav-link" href="Creacion_Usuario.php">
            Creación Usuarios
        </a>
    </li>
<?php endif; ?>
                    <li class="nav-item"><a class="nav-link active" href="Articulos.php">Gestión de Artículos</a></li>
                    <li class="nav-item"><a class="nav-link" href="Acerca.php">Acerca de</a></li>
                    <li class="nav-item"><a class="nav-link" href="/proyecto/controlador/controlador_usuarios/logout.php">Salir</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card shadow-sm">
                    <div class="card-header text-center">
                        <h4><i class="bi bi-box-seam me-2"></i>Gestión de Artículos</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($mensaje !== ''): ?>
                            <div class="alert alert-<?php echo e($tipoMensaje); ?> alert-dismissible fade show" role="alert">
                                <?php echo e($mensaje); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                            </div>
                        <?php endif; ?>

                        <div id="infoCargado" class="alert alert-info py-2 px-3 small mb-3 <?php echo $articulo['id_articulo'] === '' ? 'd-none' : ''; ?>">
                            <i class="bi bi-info-circle me-1"></i>
                            Artículo cargado (ID interno: <strong id="infoCargadoTexto"><?php echo e($articulo['id_articulo']); ?></strong>). Los botones <strong>Modificar</strong> y <strong>Eliminar</strong> se aplicarán a este registro.
                        </div>

                        <form action="../../controlador/controlador_articulo/controlador_articulo.php" method="POST" id="articuloForm">
                            <input type="hidden" name="id_articulo" id="id_articulo" value="<?php echo e($articulo['id_articulo']); ?>">
                            <div class="mb-3">
                                <label for="codigo" class="form-label">Código del Artículo</label>
                                <input type="text" placeholder="Ingrese el código del artículo (o el ID de la tabla)" class="form-control" name="codigo" id="codigo" value="<?php echo e($articulo['codigo']); ?>">
                            </div>
                            <div class="mb-3">
                                <label for="nombre" class="form-label">Nombre</label>
                                <input type="text" placeholder="Ingrese el nombre del artículo" class="form-control" name="nombre" id="nombre" value="<?php echo e($articulo['nombre']); ?>">
                            </div>
                            <div class="mb-3">
                                <label for="descripcion" class="form-label">Descripción</label>
                                <textarea class="form-control" name="descripcion" id="descripcion" rows="3" placeholder="Ingrese la descripción del artículo"><?php echo e($articulo['descripcion']); ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="stock" class="form-label">Stock</label>
                                <input type="text" inputmode="numeric" class="form-control" name="stock" id="stock" placeholder="Ingrese la cantidad de artículos" value="<?php echo e($articulo['stock']); ?>">
                            </div>
                            <div class="mb-3">
                                <label for="precio" class="form-label">Precio</label>
                                <input type="text" inputmode="decimal" class="form-control" name="precio" id="precio" placeholder="Ingrese el valor del artículo" value="<?php echo e($articulo['precio']); ?>">
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-center mt-4">
                                <button type="submit" name="accion" value="buscar" class="btn btn-primary me-md-2"><i class="bi bi-search me-1"></i>Buscar</button>
                                <button type="submit" name="accion" value="insertar" class="btn btn-success me-md-2"><i class="bi bi-plus-circle me-1"></i>Insertar</button>
                                <button type="submit" name="accion" value="modificar" class="btn btn-warning me-md-2"><i class="bi bi-pencil-square me-1"></i>Modificar</button>
                                <button type="submit" name="accion" value="eliminar" class="btn btn-danger me-md-2" onclick="return confirmarEliminacion();"><i class="bi bi-trash me-1"></i>Eliminar</button>
                                <button type="button" class="btn btn-secondary" onclick="limpiarFormulario();"><i class="bi bi-eraser me-1"></i>Limpiar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-4 mb-5">
        <div class="table-card">
            <p class="text-muted small mb-2">
                <i class="bi bi-hand-index me-1"></i>Haz clic en una fila para editarla o marca la casilla para agregarla al pedido.
            </p>
            <table class="table table-striped table-hover align-middle" id="articulosTable">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 38px;"></th>
                        <th>ID</th>
                        <th>CÓDIGO</th>
                        <th>NOMBRE</th>
                        <th>DESCRIPCIÓN</th>
                        <th>STOCK</th>
                        <th>PRECIO</th>
                    </tr>
                </thead>
            </table>
        </div>

        <div class="total-section">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <h5 class="mb-0">
                    <i class="bi bi-receipt me-1"></i>Pedido / Despacho
                    <span class="badge bg-secondary ms-1" id="totalItems">0</span>
                </h5>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="abrirHistorial();">
                        <i class="bi bi-clock-history me-1"></i>Historial de despachos
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="vaciarPedido();">
                        <i class="bi bi-x-circle me-1"></i>Vaciar
                    </button>
                </div>
            </div>

            <div id="listaPedido" class="small text-muted mb-3">Marca artículos en la tabla para armar el ticket.</div>

            <div class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label for="clienteNombre" class="form-label small mb-1">Nombre del cliente</label>
                    <input type="text" id="clienteNombre" class="form-control form-control-sm" placeholder="Ej. Boutique Central">
                </div>
                <div class="col-md-3">
                    <label for="clienteId" class="form-label small mb-1">Identificación</label>
                    <input type="text" id="clienteId" class="form-control form-control-sm" placeholder="Cédula / NIT / RUC">
                </div>
                <div class="col-md-5 text-md-end">
                    <div class="mb-1">
                        <span>Total: </span>
                        <span id="totalValue" class="total-value">$0.00</span>
                    </div>
                    <button type="button" class="btn btn-primary btn-sm" id="btnDespachar" onclick="despacharEImprimir();">
                        <i class="bi bi-printer me-1"></i>Confirmar, descontar e imprimir
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalHistorial" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-clock-history me-2"></i>Historial de Despachos</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-striped align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Orden</th>
                                    <th>Cliente</th>
                                    <th>Identificación</th>
                                    <th class="text-center">Und.</th>
                                    <th class="text-end">Total</th>
                                    <th>Fecha / Hora</th>
                                    <th class="text-end">Ticket</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyHistorial">
                                <tr><td colspan="7" class="text-center text-muted py-3">Cargando...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="ticketPrint"></div>

    <script>
        let tabla;
        const sel = new Map();
        const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[c]));
        const money = n => '$' + Number(n || 0).toLocaleString('en-US', {
            minimumFractionDigits: 2, maximumFractionDigits: 2
        });

        $(document).ready(function() {
            tabla = $('#articulosTable').DataTable({
                ajax: { url: '../../controlador/controlador_articulo/datatable.php', dataSrc: 'data' },
                order: [[1, 'asc']],
                dom: 'Bfr<"table-responsive"t>ip',
                autoWidth: false,
                buttons: ['copyHtml5', 'excelHtml5', 'pdfHtml5', 'print'].map(b => ({ extend: b, exportOptions: { columns: [1, 2, 3, 4, 5, 6] } })),
                columns: [
                    { data: null, orderable: false, searchable: false, className: 'text-center', render: (d, t, r) => `<input type="checkbox" class="form-check-input chk" data-id="${esc(r.id_articulo)}" ${sel.has(String(r.id_articulo)) ? 'checked' : ''}>` },
                    { data: 'id_articulo', render: $.fn.dataTable.render.text() },
                    { data: 'codigo', render: $.fn.dataTable.render.text() },
                    { data: 'nombre', render: $.fn.dataTable.render.text() },
                    { data: 'descripcion', render: $.fn.dataTable.render.text() },
                    { data: 'stock', render: $.fn.dataTable.render.text() },
                    { data: 'precio', render: (d, t, r) => (t === 'sort' || t === 'type') ? (parseFloat(d) || 0) : r.precio_tabla }
                ]
            });

            $('#articulosTable tbody').on('click', '.chk', e => e.stopPropagation());
            $('#articulosTable tbody').on('change', '.chk', function() {
                const d = tabla.row($(this).closest('tr')).data();
                if (!d) return;
                const id = String(d.id_articulo);
                const stock = parseInt(d.stock, 10) || 0;
                if (this.checked) {
                    sel.set(id, { id, codigo: d.codigo ?? '', nombre: d.nombre ?? '', stock, precio: parseFloat(d.precio) || 0, cant: stock > 0 ? 1 : 0 });
                } else {
                    sel.delete(id);
                }
                renderPedido();
            });

            $('#articulosTable tbody').on('click', 'tr', function(e) {
                if ($(e.target).closest('td').index() === 0) return;
                const d = tabla.row(this).data();
                if (!d) return;
                $('#articulosTable tbody tr').removeClass('selected');
                $(this).addClass('selected');
                ['id_articulo', 'codigo', 'nombre', 'descripcion', 'stock', 'precio'].forEach(k => document.getElementById(k).value = d[k] ?? '');
                document.getElementById('infoCargadoTexto').textContent = d.id_articulo;
                document.getElementById('infoCargado').classList.remove('d-none');
                document.getElementById('articuloForm').scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        });

        $(document).on('input', '.cant-item', function() {
            const i = sel.get(this.dataset.id);
            if (!i) return;
            const raw = parseInt(this.value, 10);
            const valido = isNaN(raw) || raw < 0 ? 0 : Math.min(raw, i.stock);
            i.cant = valido;
            $(this).toggleClass('is-invalid', isNaN(raw) || raw < 1 || raw > i.stock);
            $(this).closest('.pedido-row').find('.sub').text(money(valido * i.precio));
            calcTotal();
        });

        $(document).on('change', '.cant-item', function() {
            const i = sel.get(this.dataset.id);
            if (!i || i.stock <= 0) return;
            let val = parseInt(this.value, 10);
            if (isNaN(val) || val < 1) val = 1;
            if (val > i.stock) val = i.stock;
            i.cant = val;
            this.value = val;
            $(this).removeClass('is-invalid');
            $(this).closest('.pedido-row').find('.sub').text(money(val * i.precio));
            calcTotal();
        });

        $(document).on('click', '.btn-quitar', function() {
            const id = this.dataset.id;
            sel.delete(id);
            $('#articulosTable tbody .chk').filter((_, el) => el.dataset.id === id).prop('checked', false);
            renderPedido();
        });

        function renderPedido() {
            const box = document.getElementById('listaPedido');
            if (!sel.size) {
                box.textContent = 'Marca artículos en la tabla para armar el ticket.';
                return calcTotal();
            }
            box.innerHTML = [...sel.values()].map(i => `
                <div class="pedido-row d-flex flex-wrap align-items-center justify-content-between gap-2 bg-white border rounded px-2 py-1 mb-1">
                    <span><strong>${esc(i.codigo)}</strong> — ${esc(i.nombre)} <small class="text-muted">(stock: ${i.stock})</small></span>
                    <span class="d-flex align-items-center gap-2">
                        ${i.stock > 0 ? `<input type="number" min="1" max="${i.stock}" value="${i.cant}" data-id="${esc(i.id)}" class="form-control form-control-sm text-center cant-item" style="width:72px">` : '<span class="badge bg-danger">Sin stock</span>'}
                        <strong class="sub" style="min-width:78px;text-align:right">${money(i.cant * i.precio)}</strong>
                        <button type="button" class="btn btn-sm btn-link text-danger p-0 btn-quitar" data-id="${esc(i.id)}" title="Quitar"><i class="bi bi-trash"></i></button>
                    </span>
                </div>`).join('');
            calcTotal();
        }

        function calcTotal() {
            let total = 0;
            sel.forEach(i => total += i.cant * i.precio);
            document.getElementById('totalItems').textContent = sel.size;
            document.getElementById('totalValue').textContent = money(total);
        }

        function vaciarPedido() {
            sel.clear();
            $('#articulosTable tbody .chk').prop('checked', false);
            renderPedido();
        }

        function imprimirTicketHtml({ numeroOrden, fechaHora, cliente, doc, items, unidades, total }) {
            const filas = items.map(i => `
                <tr>
                    <td>${esc(i.codigo)}</td>
                    <td>${esc(i.nombre)}</td>
                    <td class="text-center">${i.cantidad}</td>
                    <td class="text-end">${money(i.precio_unitario)}</td>
                    <td class="text-end">${money(i.subtotal)}</td>
                </tr>`).join('');

            document.getElementById('ticketPrint').innerHTML = `
                <div style="max-width:720px;margin:0 auto">
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                        <div><h5 class="mb-0">HogarExpress</h5><small class="text-muted">Ticket de Pedido / Despacho Mayorista</small></div>
                        <div class="text-end small"><div><strong>Orden:</strong> ${esc(numeroOrden)}</div><div>${esc(fechaHora)}</div></div>
                    </div>
                    <div class="row small mb-3">
                        <div class="col-7"><strong>Cliente:</strong> ${esc(cliente)}</div>
                        <div class="col-5 text-end"><strong>Identificación:</strong> ${esc(doc)}</div>
                    </div>
                    <table class="table table-sm table-bordered">
                        <thead><tr><th>Código</th><th>Artículo</th><th class="text-center">Cant.</th><th class="text-end">P. Unit.</th><th class="text-end">Subtotal</th></tr></thead>
                        <tbody>${filas}</tbody>
                    </table>
                    <div class="text-end"><div class="small">Unidades: <strong>${unidades}</strong></div><h6 class="mt-1">Total: ${money(total)}</h6></div>
                    <div class="row mt-5 text-center small"><div class="col-5 border-top pt-1">Despachado por</div><div class="col-2"></div><div class="col-5 border-top pt-1">Recibido conforme (Cliente)</div></div>
                </div>`;

            document.body.classList.add('en-ticket');
            window.addEventListener('afterprint', () => document.body.classList.remove('en-ticket'), { once: true });
            setTimeout(() => window.print(), 100);
        }

        async function despacharEImprimir() {
            const items = [...sel.values()].filter(i => i.stock > 0 && i.cant > 0);
            const cli = document.getElementById('clienteNombre').value.trim();
            const doc = document.getElementById('clienteId').value.trim();

            if (!items.length) return alert('Marca al menos un artículo con stock disponible.');
            if (!cli || !doc) {
                alert('Ingresa el nombre y la identificación del cliente.');
                (!cli ? document.getElementById('clienteNombre') : document.getElementById('clienteId')).focus();
                return;
            }

            const unidades = items.reduce((acc, i) => acc + i.cant, 0);
            if (!confirm('¿Confirmar el despacho de ' + unidades + ' unidad(es) para ' + cli + '?\nSe descontará del stock y quedará registrado en el historial.')) return;

            const btn = document.getElementById('btnDespachar');
            btn.disabled = true;

            try {
                const resp = await fetch('../../controlador/controlador_articulo/despachar_pedido.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        cliente_nombre: cli,
                        cliente_identificacion: doc,
                        items: items.map(i => ({ id: i.id, codigo: i.codigo, cantidad: i.cant }))
                    })
                });
                const raw = await resp.text();
                let data;
                try {
                    data = JSON.parse(raw);
                } catch {
                    throw new Error('Respuesta inesperada del servidor: ' + raw.slice(0, 120));
                }
                if (!data.ok) throw new Error(data.error || 'No se pudo registrar el despacho.');

                let total = 0;
                const detalle = items.map(i => {
                    const subtotal = i.cant * i.precio;
                    total += subtotal;
                    return { codigo: i.codigo, nombre: i.nombre, cantidad: i.cant, precio_unitario: i.precio, subtotal };
                });

                if (items.some(i => i.id === document.getElementById('id_articulo').value)) limpiarFormulario();
                vaciarPedido();
                document.getElementById('clienteNombre').value = '';
                document.getElementById('clienteId').value = '';
                tabla.ajax.reload(null, false);

                imprimirTicketHtml({
                    numeroOrden: data.numero_orden,
                    fechaHora: data.fecha_hora,
                    cliente: cli,
                    doc,
                    items: detalle,
                    unidades,
                    total
                });
            } catch (err) {
                alert(err.message || 'Ocurrió un error al procesar el pedido.');
            } finally {
                btn.disabled = false;
            }
        }

        async function abrirHistorial() {
            const tbody = document.getElementById('tbodyHistorial');
            tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted py-3">Cargando...</td></tr>';
            const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalHistorial'));
            modal.show();

            try {
                const resp = await fetch('../../controlador/controlador_articulo/historial_despachos.php');
                const data = await resp.json();
                if (!data.ok) throw new Error(data.error || 'Error al cargar historial.');
                if (!data.ordenes.length) {
                    tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted py-3">Aún no hay despachos registrados.</td></tr>';
                    return;
                }
                tbody.innerHTML = data.ordenes.map(o => `
                    <tr>
                        <td class="fw-semibold">${esc(o.numero_orden)}</td>
                        <td>${esc(o.cliente_nombre)}</td>
                        <td>${esc(o.cliente_identificacion)}</td>
                        <td class="text-center">${o.total_unidades}</td>
                        <td class="text-end">${money(o.total_valor)}</td>
                        <td class="small">${esc(o.creado_en)}</td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="reimprimirOrden(${Number(o.id_despacho)})">
                                <i class="bi bi-printer"></i>
                            </button>
                        </td>
                    </tr>`).join('');
            } catch (err) {
                tbody.innerHTML = `<tr><td colspan="7" class="text-center text-danger py-3">${esc(err.message)}</td></tr>`;
            }
        }

        async function reimprimirOrden(id) {
            try {
                const resp = await fetch('../../controlador/controlador_articulo/historial_despachos.php?id=' + encodeURIComponent(id));
                const data = await resp.json();
                if (!data.ok) throw new Error(data.error || 'No se pudo cargar la orden.');
                const modalEl = document.getElementById('modalHistorial');
                bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                const o = data.orden;
                imprimirTicketHtml({
                    numeroOrden: o.numero_orden,
                    fechaHora: o.creado_en,
                    cliente: o.cliente_nombre,
                    doc: o.cliente_identificacion,
                    items: data.detalle,
                    unidades: o.total_unidades,
                    total: o.total_valor
                });
            } catch (err) {
                alert(err.message || 'Error al reimprimir.');
            }
        }

        function confirmarEliminacion() {
            const id = document.getElementById('id_articulo').value.trim();
            if (!id) return true;
            const nombre = document.getElementById('nombre').value.trim();
            return confirm('¿Seguro que deseas eliminar el artículo "' + (nombre || ('ID ' + id)) + '"? Esta acción no se puede deshacer.');
        }

        function limpiarFormulario() {
            ['id_articulo', 'codigo', 'nombre', 'descripcion', 'stock', 'precio'].forEach(k => document.getElementById(k).value = '');
            document.getElementById('infoCargado').classList.add('d-none');
            $('#articulosTable tbody tr').removeClass('selected');
            document.getElementById('codigo').focus();
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>