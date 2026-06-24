// Sistema de filtros para index y productos
document.addEventListener('DOMContentLoaded', function () {
  if (document.querySelector('[data-filter-cat]')) {
    initIndexFilters();
  }
  if (document.getElementById('products-catalog-container')) {
    initProductFilters();
  }
});

// Index: filtro por tabs de categoría en productos destacados
function initIndexFilters() {
  const tabBtns = document.querySelectorAll('[data-filter-cat]');
  if (!tabBtns.length) return;

  tabBtns.forEach(btn => {
    btn.addEventListener('click', function () {
      tabBtns.forEach(b => b.classList.remove('active'));
      this.classList.add('active');
      const cat = this.dataset.filterCat;
      document.querySelectorAll('.featured-product-item').forEach(item => {
        const show = cat === 'todos' || item.dataset.productCategory === cat;
        item.style.display = show ? '' : 'none';
      });
    });
  });
}

// Productos: filtros de sidebar (categoría, precio, rating, descuento, ordenar, búsqueda)
let productFiltersInitialized = false;

function initProductFilters() {
  // Evitar doble inicialización pero permitir re-aplicar filtros si es necesario
  const container = document.getElementById('products-catalog-container');
  if (!container) return;

  const getElements = (id) => [document.getElementById(id), document.getElementById('mobile-' + id)].filter(el => el !== null);

  const searchInputs   = getElements('product-search');
  const catFilters     = getElements('filter-category');
  const priceMinInputs = getElements('filter-price-min');
  const priceMaxInputs = getElements('filter-price-max');
  const ratingFilters  = getElements('filter-rating');
  const sortSels       = getElements('filter-sort');
  const resetBtns      = getElements('reset-filters');

  // 1. Cargar valores iniciales desde URL (solo la primera vez o si se llama explícitamente)
  const params = new URLSearchParams(window.location.search);
  const urlSearch = params.get('search');
  const urlCat = params.get('category');

  if (urlSearch) {
    searchInputs.forEach(i => i.value = urlSearch);
  }
  
  if (urlCat) {
    catFilters.forEach(sel => {
      for (let opt of sel.options) {
        if (opt.value.toLowerCase() === urlCat.toLowerCase() || opt.text.toLowerCase() === urlCat.toLowerCase()) {
          sel.value = opt.value;
          break;
        }
      }
    });
  }

    // 2. Definir función de filtrado
    const applyFilters = (e) => {
        // Sincronizar valores entre desktop y mobile
        if (e && e.target) {
            const val = e.target.type === 'checkbox' ? e.target.checked : e.target.value;
            const isMobile = e.target.id && e.target.id.startsWith('mobile-');
            const baseId = isMobile ? e.target.id.replace('mobile-', '') : e.target.id;
            const otherId = isMobile ? baseId : 'mobile-' + baseId;
            const otherEl = document.getElementById(otherId);
            if (otherEl) {
                if (e.target.type === 'checkbox') otherEl.checked = val;
                else otherEl.value = val;
            }
        }

        const search = (searchInputs[0]?.value || '').toLowerCase().trim();
        const cat = catFilters[0]?.value || 'todos';
        const minP = parseFloat(priceMinInputs[0]?.value) || 0;
        const maxP = parseFloat(priceMaxInputs[0]?.value) || Infinity;
        const minR = parseFloat(ratingFilters[0]?.value) || 0;
        const sortVal = sortSels[0]?.value || 'default';

        let visible = [];
        const cards = document.querySelectorAll('[data-product-id]');

        if (cards.length === 0) {
            if (!e && (urlSearch || urlCat)) setTimeout(() => applyFilters(), 200);
            return;
        }

        // Primero, restaurar a sus secciones originales si el orden es "default"
        if (sortVal === 'default') {
            cards.forEach(card => {
                const col = card.closest('.product-col');
                if (!col) return;
                const originalCat = card.dataset.productCategory;
                const section = document.getElementById(`cat-${originalCat.toLowerCase().replace(/\s+/g, '-')}`);
                if (section) {
                    const grid = section.querySelector('.row.g-4');
                    if (grid && col.parentElement !== grid) {
                        grid.appendChild(col);
                    }
                }
            });
            // Mostrar todos los headers
            document.querySelectorAll('.category-header').forEach(h => h.style.display = '');
        }

        cards.forEach(card => {
            const name = (card.dataset.productName || '').toLowerCase();
            const cardCat = (card.dataset.productCategory || '');
            const price = parseFloat(card.dataset.productPrice) || 0;
            const rating = parseFloat(card.dataset.productRating) || 0;

            const matchesSearch = !search || name.includes(search);
            const matchesCat = cat === 'todos' || cardCat === cat;
            const matchesPrice = price >= minP && price <= maxP;
            const matchesRating = rating >= minR;

            const ok = matchesSearch && matchesCat && matchesPrice && matchesRating;

            const col = card.closest('.product-col');
            if (col) {
                col.style.display = ok ? '' : 'none';
                if (ok) visible.push({ el: col, price, rating, name });
            }
        });

        // Si hay un orden específico, mover todos los visibles a la primera sección visible y ocultar headers
        if (sortVal !== 'default' && visible.length > 0) {
            // Ocultar todos los headers
            document.querySelectorAll('.category-header').forEach(h => h.style.display = 'none');
            
            // Ordenar el array
            visible.sort((a, b) => {
                if (sortVal === 'price-asc') return a.price - b.price;
                if (sortVal === 'price-desc') return b.price - a.price;
                if (sortVal === 'rating') return b.rating - a.rating;
                if (sortVal === 'name') return a.name.localeCompare(b.name);
                return 0;
            });

            // Mover todos a un contenedor común (usamos el del primer elemento visible para mantener el contexto)
            const firstSection = document.querySelector('.category-section');
            if (firstSection) {
                const globalGrid = firstSection.querySelector('.row.g-4');
                visible.forEach(v => globalGrid.appendChild(v.el));
                firstSection.style.display = ''; // Asegurar que sea visible
            }
        }

        // Manejo de visibilidad de secciones (solo si es default o si cat !== todos)
        const sections = document.querySelectorAll('.category-section');
        sections.forEach((sec, idx) => {
            const allCols = sec.querySelectorAll('.product-col');
            const visibleInSec = Array.from(allCols).filter(c => c.style.display !== 'none');
            const secCatTitle = sec.querySelector('.category-header')?.textContent.trim() || '';

            if (sortVal === 'default') {
                const isFilteredCat = cat !== 'todos' && (sec.id.includes(cat.toLowerCase().replace(/\s+/g, '-')) || secCatTitle === cat);
                if (cat !== 'todos') {
                    sec.style.display = isFilteredCat ? '' : 'none';
                } else {
                    sec.style.display = visibleInSec.length > 0 ? '' : 'none';
                }
            } else {
                // En modo sort, solo la primera sección actúa como contenedor global
                sec.style.display = (idx === 0) ? '' : 'none';
            }

            const emptyMsg = sec.querySelector('.cat-empty-msg');
            if (emptyMsg) {
                emptyMsg.style.display = (sec.style.display === '' && visibleInSec.length === 0 && sortVal === 'default') ? '' : 'none';
            }
        });

        const noResults = document.getElementById('no-results');
        if (noResults) noResults.classList.toggle('d-none', visible.length > 0);
    };

  // 3. Registrar eventos solo una vez
  if (!productFiltersInitialized) {
    const allControls = [...searchInputs, ...catFilters, ...priceMinInputs, ...priceMaxInputs, ...ratingFilters, ...sortSels];
    allControls.forEach(el => {
      const eventType = (el.tagName === 'SELECT') ? 'change' : 'input';
      el.addEventListener(eventType, applyFilters);
    });

    resetBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        [...searchInputs, ...priceMinInputs, ...priceMaxInputs].forEach(i => i.value = '');
        catFilters.forEach(i => i.value = 'todos');
        ratingFilters.forEach(i => i.value = '0');
        sortSels.forEach(i => i.value = 'default');
        applyFilters();
      });
    });

    productFiltersInitialized = true;
  }

  // 4. Aplicar filtros iniciales
  applyFilters();
}

// Hacerlo disponible globalmente
window.initProductFilters = initProductFilters;


