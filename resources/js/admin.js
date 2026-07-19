document.querySelectorAll('.toast').forEach(function(el) {
    const toast = new bootstrap.Toast(el, { delay: 4000 });
    toast.show();
});

initSectorAdvantagesManager();
initSectorCarouselManager();

//CONECTIVIDAD
initSortable('maritima-body', 'maritima');
initSortable('aerea-body', 'aerea');
initSortable('carretera-body', 'carretera');

window.addRow = function(tipo) {

        switch (tipo) {

        case 'maritima':
            addRowMaritima();
            break;

        case 'aerea':
            addRowAerea();
            break;

        case 'carretera':
            addRowCarretera();
            break;

        case 'bloques':
            addRowBloques();
            break;

        default:
            console.warn('Tipo no definido:', tipo);
    }

};

window.removeRow = function(btn) {
    btn.closest('tr').remove();
};
window.removeItemRow = function(btn) {
    btn.closest('.item-row').remove();
};

function addRowMaritima() {

    let row = '';
     row = `<tr>
            <td style="display:none"><input type="hidden" name="id_maritima[]" value=""></div>
            <td><input name="linea_maritima[]" class="form-control"></td>
            <td><input name="ruta_maritima[]" class="form-control"></td>
            <td><input name="frecuencia_maritima[]" class="form-control"></td>
            <td><input name="duracion_maritima[]" class="form-control"></td>
            <td><button type="button" onclick="removeRow(this)" class="btn btn-danger btn-sm">X</button></td>
        </tr>`;
        document.getElementById('maritima-body').insertAdjacentHTML('beforeend', row);

}
function addRowAerea() {

    let row = '';
    row = `<tr>
            <td style="display:none"><input type="hidden" name="id_aerea[]" value=""></div>
            <td><input name="mercado_aerea[]" class="form-control"></td>
            <td><input name="ruta_aerea[]" class="form-control"></td>
            <td><input name="duracion_aerea[]" class="form-control"></td>
            <td><input name="aerolinea_aerea[]" class="form-control"></td>
            <td><input type="file" name="logo_aerea[]" class="form-control"></td>
            <td><button type="button" onclick="removeRow(this)" class="btn btn-danger btn-sm">X</button></td>
        </tr>`;
        document.getElementById('aerea-body').insertAdjacentHTML('beforeend', row);

}
function addRowCarretera() {

    let row = '';
     row = `<tr>
           <td style="display:none"> <input type="hidden" name="id_carretera[]" value=""></div>
            <td><input type="color" name="color_carretera[]"></td>
            <td><input name="empresa_carretera[]" class="form-control"></td>
            <td><button type="button" onclick="removeRow(this)" class="btn btn-danger btn-sm">X</button></td>
        </tr>`;
        document.getElementById('carretera-body').insertAdjacentHTML('beforeend', row);

}
function addRowBloques() {

    const container = document.getElementById('items-container');

    if (!container) return;

    let html = `
    <div class="row mb-4 item-row">

        <input type="hidden" name="id_item[]">

        <div class="col-md-3">
            <div class="cursor-pointer js-item-image-picker" onclick="this.querySelector('input').click()">
                <div class="bg-light d-flex align-items-center justify-content-center rounded border js-item-image-preview" style="height:120px;">
                    <i class="ki-outline ki-image fs-2"></i>
                </div>
                <input type="file" name="imagen_item[]" class="d-none js-item-image-input" accept="image/*">
            </div>
        </div>

        <div class="col-md-8">
            <input name="titulo_item[]" class="form-control mb-2" placeholder="Título">
            <textarea name="descripcion_item[]" class="form-control" rows="3" placeholder="Descripción"></textarea>
        </div>

        <div class="col-md-1 d-flex align-items-center justify-content-center">
            <button type="button" class="btn btn-light-danger btn-sm" onclick="removeItemRow(this)">
                <i class="ki-duotone ki-trash">
                    <span class="path1"></span>
                    <span class="path2"></span>
                    <span class="path3"></span>
                    <span class="path4"></span>
                    <span class="path5"></span>
                </i>
            </button>
        </div>

    </div>`;

    container.insertAdjacentHTML('beforeend', html);
}

document.addEventListener('change', function (event) {
    const input = event.target;

    if (!input.classList.contains('js-item-image-input')) return;
    if (!input.files || !input.files[0]) return;

    const container = input.closest('.js-item-image-picker');
    if (!container) return;

    const preview = container.querySelector('.js-item-image-preview');
    if (!preview) return;

    const url = URL.createObjectURL(input.files[0]);
    preview.innerHTML = `<img src="${url}" class="w-100 h-100 rounded border" style="object-fit:cover;" alt="">`;
});

function initSortable(tableId, tipo) {

    const SortableLib = window.Sortable;
    if (!SortableLib) return;

    const el = document.getElementById(tableId);

    if (!el) return;

    SortableLib.create(el, {
        animation: 150,
        handle: '.handle',

        onEnd: function () {

            let orden = [];

            el.querySelectorAll('tr').forEach((row, index) => {
                orden.push({
                    id: row.dataset.id,
                    orden: index
                });
            });

            fetch('/adminSETY/conectividad/orden', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    tipo: tipo,
                    orden: orden
                })
            })
            .then(res => res.json())
            .then(() => {
                toastr.success('Orden actualizado');
            })
            .catch(err => console.error(err));
        }
    });
}
window.openDeleteModal = function(id, name) {

    const form = document.getElementById('deleteUserForm');
    const text = document.getElementById('deleteUserText');

    form.action = '/adminSETY/usuarios/' + id;

    text.innerText = `¿Estás seguro de eliminar a ${name}?`;

    const modal = new bootstrap.Modal(document.getElementById('modalDeleteUser'));
    modal.show();
};

function initSectorAdvantagesManager() {
    const manager = document.querySelector('[data-sector-advantages-manager]');

    if (!manager) return;

    const addButton = document.querySelector('[data-sector-advantages-add]');
    const removeButton = document.querySelector('[data-sector-advantages-remove]');
    const counter = document.querySelector('[data-sector-advantages-counter]');
    const countInput = manager.querySelector('[data-sector-advantages-count-input]');
    const cards = Array.from(manager.querySelectorAll('[data-sector-advantage-card]'));
    const minItems = Number(manager.dataset.minItems || 1);
    const maxItems = Number(manager.dataset.maxItems || 6);

    if (!countInput || cards.length === 0) return;

    const clampCount = (value) => Math.min(maxItems, Math.max(minItems, Number(value) || minItems));

    const render = () => {
        const count = clampCount(countInput.value);
        countInput.value = count;

        cards.forEach((card, index) => {
            card.style.display = index < count ? '' : 'none';
        });

        if (counter) {
            counter.textContent = `${count} / ${maxItems} ventajas`;
        }

        if (addButton) {
            addButton.disabled = count >= maxItems;
        }

        if (removeButton) {
            removeButton.disabled = count <= minItems;
        }
    };

    addButton?.addEventListener('click', () => {
        countInput.value = clampCount(Number(countInput.value) + 1);
        render();
    });

    removeButton?.addEventListener('click', () => {
        countInput.value = clampCount(Number(countInput.value) - 1);
        render();
    });

    render();
}

function initSectorCarouselManager() {
    const manager = document.querySelector('[data-sector-carousel-manager]');

    if (!manager) return;

    const list = manager.querySelector('[data-sector-carousel-list]');
    const template = manager.querySelector('[data-sector-carousel-template]');
    const addButton = document.querySelector('[data-sector-carousel-add]');
    const counter = document.querySelector('[data-sector-carousel-counter]');
    const maxItems = Number(manager.dataset.maxItems || 12);
    let nextIndex = Number(manager.dataset.nextIndex || 0);

    if (!list || !template) return;

    const getCards = () => Array.from(list.querySelectorAll('[data-sector-carousel-card]'));

    const render = () => {
        const count = getCards().length;

        if (counter) {
            counter.textContent = `${count} ${count === 1 ? 'imagen' : 'imágenes'}`;
        }

        if (addButton) {
            addButton.disabled = count >= maxItems;
        }
    };

    addButton?.addEventListener('click', () => {
        if (getCards().length >= maxItems) return;

        const slotIndex = nextIndex;
        nextIndex += 1;

        const html = template.innerHTML
            .replaceAll('__INDEX__', String(slotIndex))
            .replaceAll('__NUMBER__', String(slotIndex + 1));

        list.insertAdjacentHTML('beforeend', html);
        manager.dataset.nextIndex = String(nextIndex);
        render();
    });

    list.addEventListener('click', (event) => {
        const target = event.target;

        if (!(target instanceof Element)) return;

        const removeButton = target.closest('[data-sector-carousel-remove]');

        if (!removeButton) return;

        removeButton.closest('[data-sector-carousel-card]')?.remove();
        render();
    });

    render();
}
const input = document.querySelector('[data-kt-search-element="input"]');
const results = document.querySelector('[data-kt-search-element="results"]');
const empty = document.querySelector('[data-kt-search-element="empty"]');

if (input && results && empty) {
input.addEventListener('keyup', function () {

    let q = input.value;

    if (q.length < 2) {
        results.classList.add('d-none');
        empty.classList.add('d-none');
        return;
    }

    fetch(`/adminSETY/search?q=${q}`)
        .then(res => res.json())
        .then(data => {

            if (data.length === 0) {
                results.classList.add('d-none');
                empty.classList.remove('d-none');
                return;
            }

            let html = '';

            data.forEach(item => {
                html += `
                    <a href="${item.route}" 
                       class="d-flex text-gray-900 text-hover-primary align-items-center mb-5">
                        <div class="symbol symbol-40px me-4">
                            <span class="symbol-label bg-light">
                                <i class="ki-outline ki-setting fs-2 text-primary"></i>
                            </span>
                        </div>
                        <div class="d-flex flex-column fw-semibold">
                            <span class="fs-6">${item.title}</span>
                        </div>
                    </a>
                `;
            });

            results.innerHTML = html;
            results.classList.remove('d-none');
            empty.classList.add('d-none');
        });

});
}
