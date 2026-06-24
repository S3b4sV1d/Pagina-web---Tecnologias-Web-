// Aplicar tema inmediatamente para evitar FOUC
(function() {
    const theme = localStorage.getItem('truxup-theme') || 'light';
    document.documentElement.setAttribute('data-theme', theme);
})();

document.addEventListener('DOMContentLoaded', () => {
    _registerEventListeners();
    _initHomeFilters();
    _updateThemeIcon(document.documentElement.getAttribute('data-theme'));
});

const _registerEventListeners = () => {
    // Delegación de eventos global
    document.addEventListener('click', (e) => {
        // Toggle Modo Oscuro
        if (e.target.closest('#darkmode-toggle')) {
            _toggleTheme();
        }



        // Delegar a cart.js u otros si es necesario (ej: añadir al carrito)
        const addBtn = e.target.closest('[data-add-to-cart]');
        if (addBtn) {
            // El componente cart.js ya escucha esto por delegación en su propio archivo, 
            // pero podríamos centralizarlo aquí disparando un evento.
        }
        // Búsqueda Global
        if (e.target.closest('#btn-global-search')) {
            _handleGlobalSearch();
        }

        // Abrir Detalle de Producto
        const detailTrigger = e.target.closest('.card-img-top') || e.target.closest('.card-title');
        if (detailTrigger) {
            const card = detailTrigger.closest('[data-product-id]');
            if (card && !e.target.closest('button')) {
                _openProductDetail(card.dataset);
            }
        }
    });

    // Enter en búsqueda global
    document.addEventListener('keypress', (e) => {
        if (e.key === 'Enter' && e.target.id === 'global-search') {
            _handleGlobalSearch();
        }
    });
};

const _handleGlobalSearch = () => {
    const input = document.getElementById('global-search');
    if (!input) return;
    const term = input.value.trim();
    if (term) {
        window.location.href = (window.BASE_URL || '') + `/productos?search=${encodeURIComponent(term)}`;
    }
};


const _openProductDetail = (data) => {
    const modal = document.getElementById('productDetailModal');
    if (!modal) return;

    const imageUrl = data.productImage.startsWith('http') ? data.productImage : (window.BASE_URL || '') + '/' + data.productImage.replace(/^\//, '');
    document.getElementById('detail-img').src = imageUrl;
    document.getElementById('detail-name').textContent = data.productName;
    document.getElementById('detail-cat').textContent = data.productCategory;
    document.getElementById('detail-price').textContent = `S/. ${data.productPrice}`;
    document.getElementById('detail-rating').textContent = `(${data.productRating})`;
    document.getElementById('detail-desc').textContent = data.productName + " es un producto premium de nuestra categoría " + data.productCategory + ". Ofrece la mejor relación calidad-precio y garantía Trux-up.";
    
    // Estrellas
    const stars = document.getElementById('detail-stars');
    const r = parseFloat(data.productRating);
    stars.innerHTML = '<i class="fa-solid fa-star"></i>'.repeat(Math.floor(r)) + 
                      (r % 1 >= 0.5 ? '<i class="fa-solid fa-star-half-stroke"></i>' : '') +
                      '<i class="fa-regular fa-star"></i>'.repeat(5 - Math.ceil(r));
    
    const addBtn = document.getElementById('detail-add-btn');
    addBtn.onclick = () => {
        // Disparar evento para que cart.js lo capture
        const btn = document.querySelector(`[data-product-id="${data.productId}"] [data-add-to-cart]`);
        if (btn) btn.click();
        bootstrap.Modal.getInstance(modal).hide();
    };

    new bootstrap.Modal(modal).show();
};



const _toggleTheme = () => {
    const current = document.documentElement.getAttribute('data-theme') || 'light';
    const next = current === 'dark' ? 'light' : 'dark';
    
    document.documentElement.setAttribute('data-theme', next);
    localStorage.setItem('truxup-theme', next);
    
    _updateThemeIcon(next);
};

const _updateThemeIcon = (theme) => {
    const btn = document.getElementById('darkmode-toggle');
    if (!btn) return;
    
    btn.innerHTML = theme === 'dark' ? '<i class="fa-solid fa-sun fs-5"></i>' : '<i class="fa-solid fa-moon fs-5"></i>';
    btn.title = theme === 'dark' ? 'Cambiar a modo claro' : 'Cambiar a modo oscuro';
};

const _initHomeFilters = () => {
    const filters = document.querySelectorAll('.btn-filter');
    const items = document.querySelectorAll('.featured-product-item');
    if (filters.length === 0) return;

    filters.forEach(btn => {
        btn.addEventListener('click', () => {
            // UI
            filters.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            // Filtrado
            const cat = btn.dataset.filterCat;
            items.forEach(item => {
                if (cat === 'todos' || item.dataset.productCategory === cat) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
};
