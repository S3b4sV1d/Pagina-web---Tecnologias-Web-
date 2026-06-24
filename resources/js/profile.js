/**
 * Profile & Orders Module - Prepared for Backend Integration
 */

document.addEventListener('DOMContentLoaded', () => {
    // Determine which section to initialize based on presence of elements
    if (document.getElementById('recent-orders')) {
        _initProfileOrders();
    }
    if (document.getElementById('direcciones-list')) {
        _initAddresses();
    }
    if (document.getElementById('orders-list')) {
        _initOrdersHistory();
    }
});

/** 
 * --- ADDRESSES LOGIC --- 
 */
async function _initAddresses() {
    await renderAddresses();
}

async function fetchAddresses() {
    try {
        const response = await fetch('/api/user/addresses', {
            headers: { 'Accept': 'application/json' }
        });
        if (!response.ok) throw new Error('Network response was not ok');
        return await response.json();
    } catch (e) {
        console.error("Error fetching addresses:", e);
        return [];
    }
}

async function renderAddresses() {
    const container = document.getElementById('direcciones-list');
    if (!container) return;

    const addresses = await fetchAddresses();
    if (addresses.length === 0) {
        container.innerHTML = `
            <div class="d-flex flex-column align-items-center justify-content-center py-5 text-muted border rounded" style="border-style: dashed !important; background: rgba(var(--trux-primary-rgb), 0.02);">
                <i class="fa-solid fa-map-marker-alt fa-3x mb-3" style="opacity:0.3;"></i>
                <p class="mb-0 fw-bold">No tienes direcciones guardadas.</p>
                <small>Agrega una dirección para facilitar tus compras.</small>
            </div>`;
        return;
    }

    container.innerHTML = addresses.map(addr => `
        <div class="d-flex justify-content-between align-items-center p-3 mb-2 rounded border" style="background:var(--bg-card); border-color:var(--border-color) !important;">
            <div>
                <p class="fw-bold mb-0" style="color:var(--title-color);">${addr.nombre_direccion || 'Mi Dirección'}</p>
                <p class="small mb-0 text-muted">${addr.direccion}, ${addr.ciudad}</p>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-sm btn-outline-primary" onclick="editAddress(${addr.id})" title="Editar">
                    <i class="fa-solid fa-edit"></i>
                </button>
                <button class="btn btn-sm btn-outline-warning" onclick="deleteAddress(${addr.id})" title="Desactivar">
                    <i class="fa-solid fa-eye-slash"></i>
                </button>
            </div>
        </div>
    `).join('');
}

window.addAddress = async (data) => {
    try {
        const response = await fetch('/api/user/addresses', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                nombre_direccion: data.alias,
                direccion: data.address,
                ciudad: data.city
            })
        });
        const res = await response.json();
        if (response.ok && res.success) {
            showToast('Dirección agregada correctamente', 'success');
            renderAddresses();
        } else {
            showToast(res.message || 'Error al agregar dirección', 'danger');
        }
    } catch (e) {
        showToast('Error de conexión al agregar dirección', 'danger');
    }
};

window.editAddress = async (id) => {
    try {
        const response = await fetch('/api/user/addresses', {
            headers: { 'Accept': 'application/json' }
        });
        const addresses = await response.json();
        const addr = addresses.find(a => a.id == id);
        
        if (addr) {
            document.getElementById('edit-addr-id').value = addr.id;
            document.getElementById('edit-addr-alias').value = addr.nombre_direccion;
            document.getElementById('edit-addr-city').value = addr.ciudad;
            document.getElementById('edit-addr-address').value = addr.direccion;
            
            new bootstrap.Modal(document.getElementById('modalEditAddress')).show();
        }
    } catch (e) {
        showToast('Error al cargar datos de dirección', 'danger');
    }
};

window.updateAddress = async (id, data) => {
    try {
        const response = await fetch(`/api/user/addresses/${id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                nombre_direccion: data.alias,
                direccion: data.address,
                ciudad: data.city
            })
        });
        const res = await response.json();
        if (res.success) {
            showToast('Dirección actualizada correctamente', 'success');
            renderAddresses();
        } else {
            showToast(res.message || 'Error al actualizar', 'danger');
        }
    } catch (e) {
        showToast('Error de conexión al actualizar', 'danger');
    }
};

window.deleteAddress = async (id) => {
    showConfirm('Eliminar Dirección', '¿Estás seguro de que deseas eliminar esta dirección de forma permanente?', async () => {
        try {
            const response = await fetch(`/api/user/addresses/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            });
            const res = await response.json();
            if (res.success) {
                showToast('Dirección desactivada correctamente', 'warning');
                renderAddresses();
            } else {
                showToast(res.message || 'Error al desactivar', 'danger');
            }
        } catch (e) {
            showToast('Error de conexión', 'danger');
        }
    });
};

/** 
 * --- ORDERS LOGIC --- 
 */
const statusLabel = { pendiente:'Pendiente', pagado:'Pagado', enviado:'Enviado', completado:'Completado', cancelado:'Cancelado' };
const statusClass = { pendiente:'status-processing', pagado:'status-delivered', enviado:'status-transit', completado:'status-delivered', cancelado:'status-cancelled' };
const statusIcon  = { pendiente:'fa-hourglass-half', pagado:'fa-check-circle', enviado:'fa-truck', completado:'fa-check-circle', cancelado:'fa-times-circle' };

async function fetchOrders() {
    try {
        const response = await fetch('/api/user/orders', {
            headers: { 'Accept': 'application/json' }
        });
        if (!response.ok) throw new Error('Network response was not ok');
        return await response.json();
    } catch (e) {
        console.error("Error fetching orders:", e);
        return [];
    }
}

async function _initProfileOrders() {
    const container = document.getElementById('recent-orders');
    if (!container) return;
    
    const orders = await fetchOrders();
    const recent = orders.slice(0, 3);

    if (recent.length === 0) {
        container.innerHTML = `
            <div class="d-flex flex-column align-items-center justify-content-center py-5 text-muted border rounded" style="border-style: dashed !important; background: rgba(var(--trux-primary-rgb), 0.02);">
                <i class="fa-solid fa-box-open fa-3x mb-3" style="color:var(--border-color);"></i>
                <p class="mb-0 fw-bold">No tienes pedidos recientes.</p>
                <small>¡Empieza a comprar para ver tus pedidos aquí!</small>
            </div>`;
        return;
    }

    container.innerHTML = recent.map(o => `
        <div class="d-flex justify-content-between align-items-center p-3 mb-2 rounded border text-start" style="background:var(--bg-card); border-color:var(--border-color) !important;">
            <div class="flex-grow-1">
                <p class="fw-bold mb-0" style="color:var(--title-color);">Pedido #${o.id}</p>
                <p class="small mb-0 text-muted">${o.date} - S/. ${o.total}</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="status-badge ${statusClass[o.status]} small">
                    <i class="fa-solid ${statusIcon[o.status]} me-1"></i>${statusLabel[o.status]}
                </span>
                <a href="/pedidos/${o.id}/boleta" target="_blank" class="btn btn-sm btn-outline-primary" title="Ver Boleta">
                    <i class="fa-solid fa-file-invoice"></i>
                </a>
            </div>
        </div>
    `).join('');
}

async function _initOrdersHistory() {
    renderOrders();
    document.getElementById('order-search')?.addEventListener('input', renderOrders);
    document.getElementById('order-status-filter')?.addEventListener('change', renderOrders);
}

window.renderOrders = async () => {
    const container = document.getElementById('orders-list');
    if (!container) return;

    const search = document.getElementById('order-search')?.value.toLowerCase() || '';
    const statusF = document.getElementById('order-status-filter')?.value || '';
    
    const all = await fetchOrders();
    const filtered = all.filter(o => {
        const orderIdStr = String(o.id);
        const matchSearch = !search || orderIdStr.toLowerCase().includes(search);
        const matchStatus = !statusF || o.status === statusF;
        return matchSearch && matchStatus;
    });

    if (!filtered.length) {
        container.innerHTML = `
            <div class="d-flex flex-column align-items-center justify-content-center py-5 text-muted">
                <i class="fa-solid fa-box-open fa-4x mb-3" style="opacity:0.3;"></i>
                <h5 class="fw-bold">No se encontraron pedidos.</h5>
                <p class="mb-4 text-center">Parece que aún no has realizado ninguna compra o no hay resultados para tu búsqueda.</p>
                <a href="/productos" class="btn btn-primary px-4 fw-bold">Ir a la tienda</a>
            </div>`;
        return;
    }

    container.innerHTML = filtered.map(o => `
        <div class="rounded-3 mb-4 overflow-hidden border" style="background:var(--bg-card); border-color:var(--border-color) !important;">
            <div class="p-4">
                <div class="row align-items-center g-3">
                    <div class="col-lg-8">
                        <div class="row g-2">
                            <div class="col-6 col-md-3">
                                <small class="text-muted d-block">Pedido</small>
                                <strong style="color:var(--title-color);">#${o.id}</strong>
                            </div>
                            <div class="col-6 col-md-3">
                                <small class="text-muted d-block">Fecha</small>
                                <span class="fw-bold text-secondary">${o.date}</span>
                            </div>
                            <div class="col-6 col-md-3">
                                <small class="text-muted d-block">Total</small>
                                <strong class="text-danger">S/. ${o.total}</strong>
                            </div>
                            <div class="col-6 col-md-3">
                                <small class="text-muted d-block">Estado</small>
                                <span class="status-badge ${statusClass[o.status]}">
                                    <i class="fa-solid ${statusIcon[o.status]} me-1"></i>${statusLabel[o.status]}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 d-flex flex-column gap-2">
                        <button class="btn btn-outline-primary fw-bold w-100" onclick="viewOrderDetails('${o.id}')">
                            <i class="fa-solid fa-eye me-2"></i>Ver Detalles
                        </button>
                        ${['pendiente', 'pagado'].includes(o.status) ? `
                            <button class="btn btn-outline-danger fw-bold w-100" onclick="cancelOrder('${o.id}')">
                                <i class="fa-solid fa-ban me-2"></i>Cancelar Pedido
                            </button>
                        ` : ''}
                        <a href="/pedidos/${o.id}/boleta" target="_blank" class="btn btn-primary fw-bold w-100">
                            <i class="fa-solid fa-file-invoice me-2"></i>Ver Boleta
                        </a>
                    </div>
                </div>
            </div>
        </div>`).join('');
}

/** 
 * --- ORDER DETAILS MODAL --- 
 */
window.viewOrderDetails = async (orderId) => {
    const orders = await fetchOrders();
    const order = orders.find(o => o.id === orderId);
    if (!order) return;

    const modalId = 'orderDetailModal';
    let modalEl = document.getElementById(modalId);
    
    if (!modalEl) {
        // Create modal if it doesn't exist
        const modalHtml = `
            <div class="modal fade" id="${modalId}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header navbar-truxup text-white">
                            <h5 class="modal-title"><i class="fa-solid fa-file-invoice me-2"></i>Detalle de Pedido</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body" id="order-detail-body">
                            <!-- JS content -->
                        </div>
                        <div class="modal-footer border-top-0 d-flex justify-content-between">
                            <div>
                                ${['pendiente', 'pagado'].includes(order.status) ? `
                                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="cancelOrder('${order.id}')">
                                        <i class="fa-solid fa-ban me-1"></i>Cancelar
                                    </button>
                                ` : ''}
                            </div>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                <button type="button" class="btn btn-primary" id="btn-download-invoice">
                                    <i class="fa-solid fa-file-pdf me-2"></i>Ver Boleta
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>`;
        document.body.insertAdjacentHTML('beforeend', modalHtml);
        modalEl = document.getElementById(modalId);
    }

    const body = document.getElementById('order-detail-body');
    body.innerHTML = `
        <div class="mb-3 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0 text-dark">ID: #${order.id}</h6>
            <span class="status-badge ${statusClass[order.status]}">${statusLabel[order.status]}</span>
        </div>
        <div class="table-responsive">
            <table class="table table-sm table-borderless align-middle">
                <thead>
                    <tr class="text-muted small border-bottom">
                        <th>Producto</th>
                        <th class="text-center">Cant.</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    ${(order.items || []).map(i => `
                        <tr>
                            <td class="py-2 text-dark">${i.name}</td>
                            <td class="text-center">${i.qty}</td>
                            <td class="text-end">S/. ${(i.price || 0) * i.qty}</td>
                        </tr>
                    `).join('')}
                </tbody>
                <tfoot>
                    <tr class="border-top">
                        <td colspan="2" class="pt-3 fw-bold">TOTAL</td>
                        <td class="pt-3 text-end fw-bold text-danger" style="font-size:1.1rem;">S/. ${order.total}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    `;

    document.getElementById('btn-download-invoice').onclick = () => {
        window.open(`/pedidos/${order.id}/boleta`, '_blank');
    };

    new bootstrap.Modal(modalEl).show();
};

window.cancelOrder = async (orderId) => {
    if (!window.showConfirm) {
        if (!confirm('¿Estás seguro de que deseas cancelar este pedido?')) return;
    } else {
        window.showConfirm('Cancelar Pedido', '¿Estás seguro de que deseas cancelar este pedido? Esta acción no se puede deshacer.', async () => {
            try {
                const response = await fetch(`/api/user/orders/${orderId}/cancel`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                });
                const res = await response.json();
                if (res.success) {
                    showToast('Pedido cancelado correctamente', 'warning');
                    
                    // Cerrar modal si está abierto
                    const modalEl = document.getElementById('orderDetailModal');
                    if (modalEl) {
                        const modal = bootstrap.Modal.getInstance(modalEl);
                        if (modal) modal.hide();
                    }
                    
                    renderOrders();
                } else {
                    showToast(res.message || 'Error al cancelar', 'danger');
                }
            } catch (e) {
                showToast('Error de conexión', 'danger');
            }
        });
        return;
    }

    // Fallback if no showConfirm
    try {
        const response = await fetch(`/api/user/orders/${orderId}/cancel`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        });
        const res = await response.json();
        if (res.success) {
            showToast('Pedido cancelado correctamente', 'warning');
            renderOrders();
        }
    } catch (e) {
        showToast('Error de conexión', 'danger');
    }
};
