let currentPage = 1,
    recordsPerPage = 20;
const apiBaseUrl = "/api";
let currentProducts = [];

/**
 * Carga la lista de productos desde la API y los ordena por nombre de usuario.
 */
function loadProducts() {
    fetch("/api/products")
        .then((e) => e.json())
        .then((e) => {
            currentProducts = e.sort((e, t) => {
                const n = (e.user_name || "").toLowerCase(),
                    d = (t.user_name || "").toLowerCase();
                return n.localeCompare(d);
            });
            renderProducts();
        });
}

/**
 * Renderiza la tabla de productos aplicando los filtros seleccionados
 * y la paginación correspondiente.
 */
function renderProducts() {
    const e = document.getElementById("productsTable");
    if (!e) return;
    e.innerHTML = "";
    const t = document.querySelector('input[data-column="name"]')?.value.toUpperCase() || "",
        n = document.querySelector('select[data-column="status"]')?.value.toUpperCase() || "",
        d = document.querySelector('select[data-column="type"]')?.value.toUpperCase() || "",
        o = document.querySelector('input[data-column="user_name"]')?.value.toUpperCase() || "",
        a = document.querySelector('select[data-column="localidad"]')?.value.toUpperCase() || "",
        r = currentProducts.filter((e) => {
            const r = (e.name || "").toUpperCase();
            let c = (e.status || "ASIGNADO").toUpperCase();
            "ACTIVO" === c && (c = "ASIGNADO");
            const i = (e.type || "PORTÁTIL").toUpperCase(),
                s = (e.user_name || "").toUpperCase(),
                l = (e.localidad || "").toUpperCase(),
                u = !t || r.includes(t),
                m = !n || c === n,
                p = !d || i === d,
                g = !o || s.includes(o);
            return u && m && p && g && (!a || l === a);
        }),
        c = Math.ceil(r.length / recordsPerPage);
    currentPage > c && (currentPage = c || 1);
    const i = (currentPage - 1) * recordsPerPage,
        s = i + recordsPerPage;
    r.slice(i, s).forEach((t) => {
        e.innerHTML += `\n            <tr>\n                <td class="d-flex justify-content-between align-items-center text-start">\n                    <span>${t.name}</span>\n                    <div class="d-flex gap-1 ms-2">\n                        <button class="btn btn-sm btn-info text-white py-0 px-1" onclick="openInfoModal(${t.id})" title="Info"><i class="bi bi-info-circle"></i></button>\n                        <button class="btn btn-sm btn-warning py-0 px-1" onclick="openEditModal(${t.id})" title="Editar"><i class="bi bi-pencil"></i></button>\n                        <button class="btn btn-sm btn-danger py-0 px-1" onclick="deleteProduct(${t.id})" title="Eliminar"><i class="bi bi-trash"></i></button>\n                    </div>\n                </td>\n                <td><span class="badge bg-${getStatusColor(t.status)}">${"ACTIVO" === (t.status || "ASIGNADO").toUpperCase() ? "ASIGNADO" : (t.status || "ASIGNADO").toUpperCase()}</span></td>\n                <td>${(t.type || "PORTÁTIL").toUpperCase()}</td>\n                <td class="d-flex justify-content-between align-items-center text-start">\n                    <span>${t.user_name}</span>\n                    <button class="btn btn-sm btn-secondary text-white py-0 px-1" onclick="openUserModal(this.getAttribute('data-user'))" data-user="${t.user_name}" title="User"><i class="bi bi-person-square"></i></button>\n                </td>\n                <td>${t.localidad || "Localidad"}</td>\n            </tr>\n        `;
    });
    renderPaginationControls(c);
}

/**
 * Genera los controles de paginación (botones de anterior, siguiente y números de página).
 * @param {number} e - Número total de páginas
 */
function renderPaginationControls(e) {
    const t = document.getElementById("paginationContainer");
    if (!t) return;
    if (((t.innerHTML = ""), e <= 1)) return;
    let n = '<nav><ul class="pagination justify-content-center">';
    n += `\n        <li class="page-item ${1 === currentPage ? "disabled" : ""}">\n            <a class="page-link" href="#" onclick="changePage(${currentPage - 1})">Anterior</a>\n        </li>\n    `;
    for (let t = 1; t <= e; t++)
        n += `\n            <li class="page-item ${t === currentPage ? "active" : ""}">\n                <a class="page-link" href="#" onclick="changePage(${t})">${t}</a>\n            </li>\n        `;
    n += `\n        <li class="page-item ${currentPage === e ? "disabled" : ""}">\n            <a class="page-link" href="#" onclick="changePage(${currentPage + 1})">Siguiente</a>\n        </li>\n    `;
    n += "</ul></nav>";
    t.innerHTML = n;
}

/**
 * Cambia la página actual y vuelve a renderizar los productos.
 * @param {number} e - Número de página seleccionada
 */
function changePage(e) {
    currentPage = e;
    renderProducts();
}

/**
 * Devuelve la clase CSS de Bootstrap para colorear el estado del equipo.
 * @param {string} e - Estado del producto
 * @returns {string} - Clase de color (ej. 'success', 'danger')
 */
function getStatusColor(e) {
    if (!e) return "secondary";
    switch (e.toUpperCase()) {
        case "ACTIVO":
        case "ASIGNADO":
            return "secondary";
        case "EN REPARACIÓN":
            return "warning text-dark";
        case "DADO DE BAJA":
            return "danger";
        case "DISPONIBLE":
            return "success";
        default:
            return "primary";
    }
}

/**
 * Abre el modal de edición para un producto específico y carga sus datos en el formulario.
 * @param {number} e - ID del producto a editar
 */
function openEditModal(e) {
    const t = currentProducts.find((t) => t.id === e);
    if (t) {
        document.getElementById("editProductId").value = t.id;
        document.getElementById("editName").value = t.name;
        document.getElementById("editDescription").value = t.description;
        document.getElementById("editTicket").value = t.ticket;
        document.getElementById("editUserName").value = t.user_name;
        document.getElementById("editBrand").value = t.brand;
        document.getElementById("editModel").value = t.model;
        document.getElementById("editSerial").value = t.serial;
        document.getElementById("editStatus").value = t.status || "ASIGNADO";
        document.getElementById("editType").value = t.type || "PORTÁTIL";
        if (document.getElementById("editF-compra")) document.getElementById("editF-compra").value = t.f_compra || "";
        if (document.getElementById("editProveedor")) document.getElementById("editProveedor").value = t.proveedor || "";
        if (document.getElementById("editLocalidad")) document.getElementById("editLocalidad").value = t.localidad || "";
        new bootstrap.Modal(document.getElementById("editProductModal")).show();
    }
}

/**
 * Abre el modal de información detallada de un producto, mostrando su historial de asignaciones.
 * @param {number} e - ID del producto
 */
function openInfoModal(e) {
    const t = currentProducts.find((t) => t.id === e);
    if (t) {
        document.getElementById("infoDescription").innerText = (t.description || "Sin descripción").toUpperCase();
        document.getElementById("infoBrand").innerText = (t.brand || "").toUpperCase();
        document.getElementById("infoModel").innerText = (t.model || "").toUpperCase();
        document.getElementById("infoSerial").innerText = (t.serial || "").toUpperCase();
        document.getElementById("infoStatus").innerText = (t.status || "ASIGNADO").toUpperCase();
        document.getElementById("infoType").innerText = (t.type || "PORTÁTIL").toUpperCase();
        document.getElementById("infoF-compra").innerText = (t.f_compra || "Sin fecha").toUpperCase();
        document.getElementById("infoProveedor").innerText = (t.proveedor || "Sin proveedor").toUpperCase();
        document.getElementById("infolocalidad").innerText = (t.localidad || "Sin localidad").toUpperCase();
        const e_table = document.getElementById("historiesTable");
        if (e_table) {
            e_table.innerHTML = "";
            if (t.histories && t.histories.length > 0) {
                t.histories.forEach((hist) => {
                    const n = new Date(hist.assigned_at).toLocaleDateString(),
                        d = hist.returned_at ? new Date(hist.returned_at).toLocaleDateString() : "Actualmente asignado";
                    e_table.innerHTML += `\n                        <tr>\n                            <td>${hist.user_name}</td>\n                            <td>${n}</td>\n                            <td>${d}</td>\n                            <td>${hist.ticket || "-"}</td>\n                            <td><button class="btn btn-sm btn-danger py-0" onclick="deleteHistory(${hist.id})">Eliminar</button></td>\n                            <td>${hist.applied_by || "SISTEMA"}</td>\n                        </tr>\n                    `;
                });
            } else {
                e_table.innerHTML = '<tr><td colspan="6" class="text-center">No hay registros</td></tr>';
            }
        }
        new bootstrap.Modal(document.getElementById("infoProductModal")).show();
    }
}

/**
 * Abre el modal con la información de un usuario específico y los equipos que tiene asignados.
 * @param {string} e - Nombre del usuario
 */
function openUserModal(e) {
    if (!e) return;
    document.getElementById("infoUserTitleName").innerText = e;
    const t = document.getElementById("userProductsTable");
    if (!t) return;
    t.innerHTML = "";
    const n = currentProducts.filter((t) => t.user_name === e);
    if (n.length > 0) {
        n.forEach((p) => {
            t.innerHTML += `\n                <tr>\n                    <td>${p.name}</td>\n                    <td>${p.brand || "-"}</td>\n                    <td>${p.model || "-"}</td>\n                    <td>${p.serial || "-"}</td>\n                    <td>${p.type || "Portátil"}</td>\n                    <td><span class="badge bg-${getStatusColor(p.status)}">${p.status}</span></td>\n                    <td>${p.localidad || "-"}</td>\n                </tr>\n            `;
        });
    } else {
        t.innerHTML = '<tr><td colspan="7" class="text-center">No hay equipos asignados.</td></tr>';
    }
    new bootstrap.Modal(document.getElementById("infoUserModal")).show();
}

/**
 * Elimina un producto de la base de datos previa confirmación.
 * @param {number} e - ID del producto a eliminar
 */
function deleteProduct(e) {
    if (confirm("¿Estás seguro de que quieres eliminar este equipo?")) {
        fetch(`/api/products/${e}`, { method: "DELETE" }).then(() => loadProducts());
    }
}

/**
 * Elimina un registro de historial específico.
 * @param {number} e - ID del historial a eliminar
 */
function deleteHistory(e) {
    if (confirm("¿Estás seguro de que quieres eliminar este registro de historial?")) {
        fetch(`/api/histories/${e}`, {
            method: "DELETE",
            headers: { Accept: "application/json" },
        })
        .then((resp) => {
            if (resp.ok) {
                loadProducts();
                const modalEl = document.getElementById("infoProductModal"),
                    modal = bootstrap.Modal.getInstance(modalEl);
                if (modal) modal.hide();
            } else {
                alert("Error al eliminar el historial");
            }
        })
        .catch((err) => console.error("Error:", err));
    }
}

/**
 * Evento que se ejecuta al cargar el DOM.
 * Configura los registros por página, carga los productos e inicializa los filtros.
 */
document.addEventListener("DOMContentLoaded", function () {
    const e = document.getElementById("n-registros");
    if (e) recordsPerPage = parseInt(e.value);
    loadProducts();
    document.querySelectorAll(".filter-input").forEach((input) => {
        input.addEventListener("input", renderProducts);
        input.addEventListener("change", renderProducts);
    });
});

/**
 * Maneja el evento submit del formulario para añadir un nuevo equipo.
 */
document.getElementById("addProductForm")?.addEventListener("submit", function (e) {
    e.preventDefault();
    const t = {
        name: document.getElementById("name").value,
        description: document.getElementById("description").value,
        ticket: document.getElementById("ticket").value,
        user_name: document.getElementById("user_name").value.split("\\").pop().toUpperCase(),
        brand: document.getElementById("brand").value,
        model: document.getElementById("model").value,
        serial: document.getElementById("serial").value,
        status: document.getElementById("status").value,
        type: document.getElementById("type").value,
        f_compra: document.getElementById("fCompra")?.value || "",
        proveedor: document.getElementById("proveedor")?.value || "",
        localidad: document.getElementById("locality")?.innerText === "Localidad" ? "" : document.getElementById("locality")?.innerText,
    };
    fetch("/api/products", {
        method: "POST",
        headers: { "Content-Type": "application/json", Accept: "application/json" },
        body: JSON.stringify(t),
    })
    .then(async (resp) => {
        if (!resp.ok) {
            const data = await resp.json();
            throw new Error(JSON.stringify(data.errors || data.message));
        }
        return resp.json();
    })
    .then(() => {
        loadProducts();
        document.getElementById("addProductForm").reset();
    })
    .catch((err) => alert("Error al añadir equipo: " + err.message));
});

/**
 * Maneja el evento submit del formulario para editar un equipo existente.
 */
document.getElementById("editProductForm")?.addEventListener("submit", function (e) {
    e.preventDefault();
    const t = document.getElementById("editProductId").value,
        n = {
            name: document.getElementById("editName").value,
            description: document.getElementById("editDescription").value,
            ticket: document.getElementById("editTicket").value,
            user_name: document.getElementById("editUserName").value.split("\\").pop().toUpperCase(),
            brand: document.getElementById("editBrand").value,
            model: document.getElementById("editModel").value,
            serial: document.getElementById("editSerial").value,
            status: document.getElementById("editStatus").value || "ASIGNADO",
            type: document.getElementById("editType").value || "OTRO",
        };
    if (document.getElementById("editF-compra")) n.f_compra = document.getElementById("editF-compra").value;
    if (document.getElementById("editProveedor")) n.proveedor = document.getElementById("editProveedor").value;
    if (document.getElementById("editLocalidad")) n.localidad = document.getElementById("editLocalidad").value;

    fetch(`/api/products/${t}`, {
        method: "PUT",
        headers: { "Content-Type": "application/json", Accept: "application/json" },
        body: JSON.stringify(n),
    })
    .then(async (resp) => {
        if (!resp.ok) {
            const data = await resp.json();
            throw new Error(JSON.stringify(data.errors || data.message));
        }
        return resp.json();
    })
    .then(() => {
        loadProducts();
        const modal = bootstrap.Modal.getInstance(document.getElementById("editProductModal"));
        if (modal) modal.hide();
    })
    .catch((err) => alert("Error al editar equipo: " + err.message));
});

/**
 * Maneja el cambio de estado en el formulario de agregar/editar producto.
 * Asigna "DADO DE BAJA" o "DISPONIBLE" automáticamente al usuario según corresponde.
 */
document.getElementById("status")?.addEventListener("change", function () {
    if ("Dado de Baja" === this.value) {
        document.getElementById("user_name").value = "DADO DE BAJA";
    } else if ("Disponible" === this.value) {
        document.getElementById("user_name").value = "DISPONIBLE";
    }
});

/**
 * Evento para cambiar la cantidad de registros visibles por página.
 */
document.getElementById("n-registros")?.addEventListener("change", function () {
    recordsPerPage = parseInt(this.value);
    currentPage = 1;
    renderProducts();
});

/**
 * Evento global que fuerza el texto en mayúsculas en los inputs y textareas,
 * excepto en algunos casos donde el navegador o framework lo maneje distinto.
 */
document.addEventListener("input", function (e) {
    if ((e.target.tagName === "INPUT" || e.target.tagName === "TEXTAREA") && e.target.type === "text") {
        e.target.value = e.target.value.toUpperCase();
    }
});
