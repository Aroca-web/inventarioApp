/**
 * Exporta los datos de los productos cargados actualmente (respetando filtros si estuvieran aplicados,
 * aunque aquí toma todo `currentProducts`) a un archivo CSV.
 */
function exportarCSV() {
    // Se toma la lista completa de productos actual
    const data = currentProducts;

    // Define la relación entre los campos de los checkboxes y cómo obtener su valor
    const columnMapping = {
        name: { header: "Nombre del Equipo", getValue: (p) => p.name || "" },
        brand: { header: "Marca", getValue: (p) => (p.brand ? p.brand.toUpperCase() : "") },
        model: { header: "Modelo", getValue: (p) => (p.model ? p.model.toUpperCase() : "") },
        serial: { header: "Serial", getValue: (p) => (p.serial ? p.serial.toUpperCase() : "") },
        status: { header: "Estado", getValue: (p) => p.status || "Asignado" },
        type: { header: "Tipo", getValue: (p) => p.type || "Portátil" },
        user_name: { header: "Usuario Asignado", getValue: (p) => p.user_name || "" },
        ticket: { header: "Ticket", getValue: (p) => p.ticket || "" },
        description: { header: "Descripción", getValue: (p) => p.description || "" },
        f_compra: { header: "Fecha de compra", getValue: (p) => p.f_compra || "" },
        proveedor: { header: "Proveedor", getValue: (p) => (p.proveedor ? p.proveedor.toUpperCase() : "") },
        localidad: { header: "Localidad", getValue: (p) => p.localidad || "" },
    };

    // Recolecta qué columnas han sido seleccionadas en el modal
    const selectedColumns = [];
    document.querySelectorAll(".csv-column:checked").forEach((checkbox) => {
        if (columnMapping[checkbox.value]) {
            selectedColumns.push(columnMapping[checkbox.value]);
        }
    });

    if (selectedColumns.length === 0) {
        alert("Selecciona al menos una columna para exportar.");
        return;
    }

    // Crea la fila de cabeceras
    const headers = selectedColumns.map((col) => col.header);
    let csvString = headers.join(",") + "\n";

    // Recorre todos los equipos para construir las filas del CSV
    data.forEach((product) => {
        const row = selectedColumns.map((col) => col.getValue(product));
        
        // Aplica formato escapando comillas para evitar que corrompan el CSV
        const formattedRow = row
            .map((cell) => {
                let cellStr = String(cell).replace(/"/g, '""');
                return `"${cellStr}"`;
            })
            .join(",");
            
        csvString += formattedRow + "\n";
    });

    // Añade el BOM (Byte Order Mark) para forzar la codificación UTF-8 en Excel
    const blob = new Blob([new Uint8Array([0xef, 0xbb, 0xbf]), csvString], {
        type: "text/csv;charset=utf-8;",
    });

    // Crea una URL temporal para forzar la descarga del archivo
    const url = URL.createObjectURL(blob);
    const link = document.createElement("a");
    link.href = url;
    link.setAttribute("download", "inventario.csv");
    document.body.appendChild(link);
    link.click();

    // Limpia la URL y remueve el enlace oculto
    document.body.removeChild(link);
    URL.revokeObjectURL(url);

    // Cierra el modal automáticamente después de exportar
    const modalEl = document.getElementById("exportModal");
    if (modalEl) {
        const modal = bootstrap.Modal.getInstance(modalEl);
        if (modal) {
            modal.hide();
        }
    }
}

/**
 * Exporta el contenido visual del modal de información de usuario a un PDF.
 * Útil para entregar un "Acta de entrega de equipos".
 */
function exportarPDF() {
    // Comprueba si la librería se cargó correctamente en el HTML
    if (typeof html2pdf === "undefined") {
        alert("La librería para exportar a PDF (html2pdf) no está cargada correctamente.");
        return;
    }

    const modalContent = document.querySelector("#infoUserModal .modal-content");
    const btnPdfContainer = modalContent.querySelector(".mx-3");
    const btnClose = modalContent.querySelector(".btn-close");
    const userName = document.getElementById("infoUserTitleName").innerText || "Usuario";

    // Oculta temporalmente los botones (Cerrar y Exportar) para que no salgan en el PDF
    if (btnPdfContainer) btnPdfContainer.style.display = "none";
    if (btnClose) btnClose.style.display = "none";

    // Configuración de la librería html2pdf
    const opt = {
        margin: 0.5,
        filename: `Dispositivos_${userName.trim().replace(/\s+/g, "_")}.pdf`,
        image: { type: "jpeg", quality: 0.98 },
        html2canvas: { scale: 2, useCORS: true, logging: false },
        jsPDF: { unit: "in", format: "letter", orientation: "landscape" },
    };

    // Genera el PDF y al terminar restaura los botones
    html2pdf()
        .set(opt)
        .from(modalContent)
        .save()
        .then(() => {
            if (btnPdfContainer) btnPdfContainer.style.display = "";
            if (btnClose) btnClose.style.display = "";
        });
}
