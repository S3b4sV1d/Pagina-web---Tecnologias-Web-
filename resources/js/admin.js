/**
 * Admin Panel Module - Handles dashboard data and management
 */

document.addEventListener('DOMContentLoaded', async () => {
    // 2. Inicializar componentes
    loadDashboardStats();
    loadProductsTable();
    loadCategories();
    loadAdminOrders();
    initTabs();

    // 3. Listener para limpiar cache - ELIMINADO (Ahora es automático)

    // 4. Buscador en tiempo real de productos
    document.getElementById('admin-product-search')?.addEventListener('input', function(e) {
        const term = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('#admin-products-table tr');
        rows.forEach(row => {
            const name = row.querySelector('.product-name')?.textContent.toLowerCase() || '';
            const cat = row.querySelector('.product-cat')?.textContent.toLowerCase() || '';
            row.style.display = (name.includes(term) || cat.includes(term)) ? '' : 'none';
        });
    });

    // 5. Buscador de pedidos
    document.getElementById('admin-order-search')?.addEventListener('input', function(e) {
        const term = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('#admin-orders-table tr');
        rows.forEach(row => {
            const orderNum = row.querySelector('.order-num')?.textContent.toLowerCase() || '';
            const customer = row.querySelector('.customer-name')?.textContent.toLowerCase() || '';
            row.style.display = (orderNum.includes(term) || customer.includes(term)) ? '' : 'none';
        });
    });

    // 6. Listener para abrir modal de nuevo producto
    document.getElementById('btn-nuevo-producto')?.addEventListener('click', () => {
        resetProductForm();
        const modalElement = document.getElementById('modalProducto');
        const modal = new bootstrap.Modal(modalElement);
        loadCategories();
        modal.show();
    });

    // 6. Listener para el formulario de nuevo producto
    document.getElementById('form-nuevo-producto')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(e.target);
        
        try {
            const res = await fetch((window.BASE_URL || '') + '/api/admin/add-product', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: formData
            });
            const data = await res.json();
            
            if (data.success) {
                showToast(data.message, 'success');
                const modalElement = document.getElementById('modalProducto');
                const modal = bootstrap.Modal.getInstance(modalElement) || new bootstrap.Modal(modalElement);
                modal.hide();
                localStorage.removeItem('truxup_products_cache');
                e.target.reset();
                loadProductsTable(); 
                loadDashboardStats();
            } else {
                showToast('Error: ' + data.message, 'danger');
            }
        } catch (err) {
            console.error('Error al registrar producto:', err);
            showToast('Error de conexión al servidor', 'danger');
        }
    });
});

function initTabs() {
    const tabs = document.querySelectorAll('.nav-link[data-bs-toggle="tab"]');
    tabs.forEach(tab => {
        tab.addEventListener('click', (e) => {
            e.preventDefault();
            const targetId = tab.getAttribute('href').replace('#', '');
            
            // Ocultar todas las secciones
            document.querySelectorAll('section.admin-section').forEach(s => {
                s.classList.add('d-none');
                s.classList.remove('show', 'active');
            });
            // Mostrar la seleccionada
            const target = document.getElementById(targetId);
            if (target) {
                target.classList.remove('d-none');
                target.classList.add('show', 'active');
            }
            
            // Actualizar clases active
            tabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
        });
    });
}

async function loadDashboardStats() {
    try {
        const res = await fetch((window.BASE_URL || '') + '/api/admin/stats');
        const data = await res.json();
        
        if (data.success) {
            // Actualizar Tarjetas Numéricas
            const totalVentasEl = document.querySelector('#estadisticas .stat-card h3[style*="color: #0056FF"]');
            if (totalVentasEl) totalVentasEl.textContent = 'S/. ' + parseFloat(data.totalVentas).toLocaleString('es-PE', { minimumFractionDigits: 2 });

            const prodVendidosEl = document.querySelector('#estadisticas .stat-card h3[style*="color: #FF7A00"]');
            if (prodVendidosEl) prodVendidosEl.textContent = data.productosVendidos + ' unidades';

            const pedidosCompEl = document.querySelector('#estadisticas .stat-card h3[style*="color: #28a745"]');
            if (pedidosCompEl) pedidosCompEl.textContent = data.pedidosCompletados + ' pedidos';

            const pedidosPendEl = document.querySelector('#estadisticas .stat-card h3[style*="color: #D32F2F"]');
            if (pedidosPendEl) pedidosPendEl.textContent = data.pedidosPendientes + ' pedidos';

            // Actualizar Barras por Categoría
            const container = document.querySelector('#estadisticas .card .row.g-4');
            if (container && data.categorias) {
                // Calcular porcentajes reales para las barras
                const maxUnits = Math.max(...data.categorias.map(c => c.units)) || 1;
                
                container.innerHTML = data.categorias.map(cat => {
                    const percentage = Math.round((cat.units / (data.productosVendidos || 1)) * 100);
                    return `
                        <div class="col-md-6 mb-3">
                            <div class="category-label"><span>${cat.name}</span><span class="text-primary">${percentage}%</span></div>
                            <div class="progress"><div class="progress-bar" style="width: ${percentage}%"></div></div>
                            <small class="text-muted">${cat.units} unidades vendidas</small>
                        </div>
                    `;
                }).join('');
            }
        }
    } catch (err) {
        console.error('Error al cargar estadísticas:', err);
    }
}

async function loadProductsTable() {
    const container = document.getElementById('admin-products-table');
    if (!container) return;

    try {
        const res = await fetch((window.BASE_URL || '') + '/api/admin/products');
        const products = await res.json();

        container.innerHTML = products.map(p => {
            const stock = p.stock || 0;
            const stockClass = stock < 10 ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success';
            return `
                <tr>
                    <td class="ps-4"><img src="${(window.BASE_URL || '') + '/' + p.image}" width="45" height="45" style="object-fit:cover; border-radius:8px; border: 1px solid #eee;" onerror="this.src='${(window.BASE_URL || '')}/img/placeholder.png'"></td>
                    <td>
                        <div class="fw-bold product-name" style="color: var(--trux-admin-dark);">${p.name}</div>
                        <small class="text-muted">ID: #${p.id}</small>
                    </td>
                    <td><span class="badge bg-light text-dark border product-cat">${p.category}</span></td>
                    <td class="fw-bold text-primary">S/. ${p.price}</td>
                    <td><span class="badge ${stockClass} rounded-pill px-3">${stock} disp.</span></td>
                    <td>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" checked onchange="toggleStatus('${p.id}')">
                            <span class="small text-muted">Activo</span>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <button class="btn btn-sm btn-outline-primary" onclick="editProduct('${p.id}')" title="Editar"><i class="fa-solid fa-pen"></i></button>
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteProduct('${p.id}')" title="Eliminar"><i class="fa-solid fa-trash"></i></button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
    } catch (err) {
        container.innerHTML = '<tr><td colspan="7" class="text-center text-danger">Error al cargar productos</td></tr>';
    }
}

async function loadAdminOrders() {
    const container = document.getElementById('admin-orders-table');
    if (!container) return;

    try {
        const res = await fetch((window.BASE_URL || '') + '/api/admin/orders');
        const orders = await res.json();

        if (orders.length === 0) {
            container.innerHTML = '<tr><td colspan="6" class="text-center py-4 text-muted">No hay pedidos registrados</td></tr>';
            return;
        }

        container.innerHTML = orders.map(order => {
            const statusInfo = getStatusBadge(order.status);
            return `
                <tr>
                    <td class="ps-3"><span class="fw-bold text-primary order-num">#${order.order_number}</span></td>
                    <td>
                        <div class="fw-bold customer-name">${order.customer_name || 'Usuario'}</div>
                        <small class="text-muted">ID Cliente: #${order.user_id}</small>
                    </td>
                    <td>${new Date(order.date).toLocaleDateString()}</td>
                    <td class="fw-bold">S/. ${parseFloat(order.total).toFixed(2)}</td>
                    <td><span class="badge ${statusInfo.class} px-3 rounded-pill d-flex align-items-center gap-1" style="cursor:pointer; width: fit-content;" onclick="openStatusModal('${order.id}')">${statusInfo.text} <i class="fa-solid fa-chevron-down small" style="font-size: 0.6rem;"></i></span></td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-dark" onclick="viewOrderDetails('${order.id}')"><i class="fa-solid fa-eye"></i></button>
                    </td>
                </tr>
            `;
        }).join('');
    } catch (err) {
        console.error('Error al cargar pedidos:', err);
        container.innerHTML = '<tr><td colspan="6" class="text-center text-danger">Error de conexión</td></tr>';
    }
}

function getStatusBadge(status) {
    switch(status) {
        case 'pagado':     return { text: 'Pagado', class: 'bg-warning-subtle' };
        case 'enviado':    return { text: 'Enviado', class: 'bg-info-subtle' };
        case 'completado': return { text: 'Completado', class: 'bg-success-subtle' };
        case 'cancelado':  return { text: 'Cancelado', class: 'bg-danger-subtle' };
        default:           return { text: 'Pendiente', class: 'bg-secondary-subtle text-secondary' };
    }
}

window.openStatusModal = (id) => {
    document.getElementById('status-order-id').value = id;
    const modalElement = document.getElementById('modalStatus');
    const modal = new bootstrap.Modal(modalElement);
    modal.show();
};

window.updateOrderStatus = async (newStatus) => {
    const id = document.getElementById('status-order-id').value;
    try {
        const res = await fetch((window.BASE_URL || '') + '/api/admin/update-order-status', {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            },
            body: JSON.stringify({ id, status: newStatus })
        });
        const data = await res.json();

        if (data.success) {
            showToast('Estado actualizado correctamente', 'success');
            const modal = bootstrap.Modal.getInstance(document.getElementById('modalStatus'));
            if (modal) modal.hide();
            loadAdminOrders();
        } else {
            alert('Error al actualizar estado');
        }
    } catch (err) {
        console.error('Error updating order status:', err);
    }
};

async function loadCategories() {
    const select = document.getElementById('select-categorias');
    if (!select) return;

    try {
        const res = await fetch((window.BASE_URL || '') + '/api/admin/categories');
        const categories = await res.json();
        
        select.innerHTML = '<option value="">Selecciona una categoría...</option>' + 
                          categories.map(c => `<option value="${c.id}">${c.name}</option>`).join('');
    } catch (err) {
        select.innerHTML = '<option value="">Error al cargar categorías</option>';
    }
}

window.editProduct = async (id) => {
    try {
        const res = await fetch((window.BASE_URL || '') + '/api/admin/products/' + id);
        const p = await res.json();
        
        document.getElementById('prod-id').value = p.id;
        document.querySelector('[name="name"]').value = p.name;
        document.querySelector('[name="price"]').value = p.price;
        document.querySelector('[name="stock"]').value = p.stock;
        document.querySelector('[name="description"]').value = p.description;
        
        // Cargar categorías y seleccionar la correcta
        await loadCategories();
        document.getElementById('select-categorias').value = p.category_id;
        
        // Imagen: opcional al editar
        const imgInput = document.getElementById('prod-image');
        imgInput.removeAttribute('required');
        imgInput.value = '';
        document.getElementById('image-help-text').classList.remove('d-none');

        // Mostrar preview de imagen actual
        const folderMap = {
            'Ropa': 'Ropa', 'Electrónica': 'Electronica',
            'Computadoras y Laptops': 'Computadoras y laptops',
            'Accesorios de Cómputo': 'Accesorios de computo',
            'Periféricos': 'Perifericos', 'Telefonía': 'Telefonia',
            'Hogar y Oficina': 'Hogar y oficina', 'Audio y Sonido': 'Audio y sonido',
            'Gaming': 'Gaming', 'Accesorios Personales': 'Accesorios personales'
        };
        const catName = document.getElementById('select-categorias').options[document.getElementById('select-categorias').selectedIndex]?.text || '';
        const folder = folderMap[catName] || 'uploads';
        const thumb = document.getElementById('current-image-thumb');
        thumb.src = (window.BASE_URL || '') + '/img/' + folder + '/' + (p.image ? p.image.split('/').pop() : '');
        thumb.onerror = () => { thumb.src = (window.BASE_URL || '') + '/img/' + p.image; };
        document.getElementById('current-image-preview').classList.remove('d-none');

        // Cambiar título del modal
        document.querySelector('#modalProducto .modal-title').innerHTML = '<i class="fa-solid fa-pen me-2"></i>Editar Producto';

        const modalElement = document.getElementById('modalProducto');
        const modal = new bootstrap.Modal(modalElement);
        modal.show();
    } catch (err) {
        console.error('Error loading product for edit:', err);
        showToast('Error al cargar datos del producto', 'danger');
    }
};

function resetProductForm() {
    document.getElementById('prod-id').value = '';
    document.getElementById('form-nuevo-producto').reset();
    document.querySelector('#modalProducto .modal-title').innerHTML = '<i class="fa-solid fa-plus-circle me-2"></i>Nuevo Producto';

    const imgInput = document.getElementById('prod-image');
    imgInput.setAttribute('required', 'required');
    document.getElementById('image-help-text').classList.add('d-none');
    document.getElementById('current-image-preview').classList.add('d-none');
}

window.deleteProduct = (id) => {
    const executeDelete = async () => {
        try {
            const res = await fetch((window.BASE_URL || '') + '/api/admin/products/' + id, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                }
            });
            const data = await res.json();
            if (data.success) {
                showToast(data.message, 'success');
                localStorage.removeItem('truxup_products_cache');
                loadProductsTable();
                loadDashboardStats();
            }
        } catch (err) {
            console.error('Error deleting product:', err);
            showToast('Error al eliminar producto', 'danger');
        }
    };

    if (window.showConfirm) {
        window.showConfirm(
            'Eliminar Producto',
            '¿Estás seguro de que deseas eliminar este producto? Esta acción no se puede deshacer.',
            executeDelete
        );
    } else {
        if (confirm('¿Estás seguro de eliminar este producto?')) {
             executeDelete();
        }
    }
};

window.viewOrderDetails = async (id) => {
    try {
        console.log('Fetching order details for ID:', id);
        const res = await fetch((window.BASE_URL || '') + '/api/admin/orders/' + id);
        if (!res.ok) throw new Error('Error en la respuesta del servidor: ' + res.status);
        
        const data = await res.json();
        console.log('Order data received:', data);
        
        if (data.success) {
            document.getElementById('det-nro-pedido').textContent = '#' + (data.order_number || id);
            document.getElementById('det-cliente-nombre').textContent = data.customer?.name || 'Invitado';
            document.getElementById('det-cliente-email').textContent = data.customer?.email || 'N/A';
            document.getElementById('det-cliente-tel').textContent = data.customer?.phone || 'N/A';
            document.getElementById('det-direccion').textContent = data.shipping?.address || 'N/A';
            document.getElementById('det-fecha').textContent = data.date || 'N/A';
            
            const tbody = document.getElementById('det-items-tabla');
            if (!data.items || data.items.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4" class="text-center py-3">No hay productos en este pedido</td></tr>';
            } else {
                tbody.innerHTML = data.items.map(item => `
                    <tr>
                        <td>${item.name || 'Producto desconocido'}</td>
                        <td class="text-center">${item.qty || 0}</td>
                        <td class="text-end">S/. ${(item.price || 0).toFixed(2)}</td>
                        <td class="text-end fw-bold">S/. ${(item.subtotal || 0).toFixed(2)}</td>
                    </tr>
                `).join('');
            }
            
            document.getElementById('det-subtotal').textContent = 'S/. ' + parseFloat(data.subtotal || 0).toFixed(2);
            document.getElementById('det-total').textContent = 'S/. ' + parseFloat(data.total || 0).toFixed(2);
            
            // Configurar el botón de imprimir para que abra la boleta real en nueva pestaña
            const printBtn = document.getElementById('btn-imprimir-boleta');
            if (printBtn) {
                printBtn.href = (window.BASE_URL || '') + '/pedidos/' + id + '/boleta';
            }

            const modalElement = document.getElementById('modalDetallePedido');
            const modal = bootstrap.Modal.getInstance(modalElement) || new bootstrap.Modal(modalElement);
            modal.show();
        } else {
            showToast('Error: ' + (data.message || 'No se pudieron cargar los detalles'), 'danger');
        }
    } catch (err) {
        console.error('Error fetching order details:', err);
        showToast('Error de conexión al servidor: ' + err.message, 'danger');
    }
};

window.toggleStatus = (id) => {
    showToast('Estado del producto actualizado (ID: ' + id + ')', 'success');
};
