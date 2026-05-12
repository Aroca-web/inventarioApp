/**
 * Maneja el evento de importación de equipos desde un archivo CSV.
 * Este script lee el archivo localmente, lo divide en lotes y lo envía al backend
 * para su procesamiento en masa.
 */
document.getElementById("btnDoImport")?.addEventListener("click", async function () {
    const fileInput = document.getElementById("csv_file");
    const file = fileInput?.files[0];

    // Validación de que exista un archivo seleccionado
    if (!file) {
        alert("Por favor,selecciona un archivo CSV.");
        return;
    }

    const reader = new FileReader();

    // Evento que se dispara al terminar de leer el archivo
    reader.onload = async function (e) {
        const text = e.target.result;
        // Divide el texto en líneas, ignorando las vacías
        const lines = text.split(/\r?\n/).filter((line) => line.trim() !== "");

        // Verifica que tenga datos además de los encabezados
        if (lines.length <= 1) {
            alert("El archivo está vacío o solo contiene la cabecera.");
            return;
        }

        const progressContainer = document.getElementById("importProgress");
        const progressBar = document.getElementById("importProgressBar");
        const statusText = document.getElementById("importStatusText");
        const importBtn = document.getElementById("btnDoImport");

        // Muestra la barra de progreso y deshabilita el botón
        if (progressContainer) progressContainer.classList.remove("d-none");
        if (importBtn) importBtn.disabled = true;

        const allProducts = [];

        // Parseo básico del CSV (se salta la fila 0 de encabezados)
        for (let i = 1; i < lines.length; i++) {
            const columns = [];
            let current = "";
            let inQuotes = false;
            const line = lines[i];

            for (let j = 0; j < line.length; j++) {
                const char = line[j];
                // Lógica simple para evitar comas dentro de comillas
                if (char === '"') {
                    inQuotes = !inQuotes;
                } else if (char === "," && !inQuotes) {
                    columns.push(current.trim());
                    current = "";
                } else {
                    current += char;
                }
            }
            columns.push(current.trim());

            // Limpieza de comillas restantes
            const cleanCols = columns.map((col) => col.replace(/^"|"$/g, ""));

            // Formatea el equipo si tiene las columnas necesarias (mínimo 4)
            if (cleanCols.length >= 4) {
                allProducts.push({
                    name: (cleanCols[0] || "").toUpperCase(),
                    // Si trae usuario con dominio, extrae solo el nombre, por defecto DISPONIBLE
                    user_name: (cleanCols[1] || "DISPONIBLE").split("\\").pop().toUpperCase(),
                    model: (cleanCols[2] || "").toUpperCase(),
                    serial: (cleanCols[3] || "").toUpperCase(),
                    type: (cleanCols[4] || "OTRO").toUpperCase(),
                    brand: (cleanCols[5] || "").toUpperCase(),
                    description: "Importado vía CSV",
                });
            }
        }

        let importedCount = 0;
        let errorCount = 0;
        const lastImportedIds = [];
        const batchSize = 50; // Envía los datos de 50 en 50 para no colapsar el servidor

        // Procesa los equipos en lotes (batches)
        for (let i = 0; i < allProducts.length; i += batchSize) {
            const batch = allProducts.slice(i, i + batchSize);
            try {
                // Llama al endpoint de subida masiva
                const response = await fetch(`${apiBaseUrl}/products/bulk`, {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        Accept: "application/json",
                    },
                    body: JSON.stringify({ products: batch }),
                });

                const result = await response.json();
                
                // HTTP 207 Multi-Status indica éxito parcial o HTTP 200 éxito total
                if (response.ok || response.status === 207) {
                    importedCount += result.imported_count || 0;
                    if (result.imported_ids) {
                        lastImportedIds.push(...result.imported_ids);
                    }
                    if (result.errors && result.errors.length > 0) {
                        errorCount += result.errors.length;
                        console.warn("Algunas filas fallaron:", result.errors);
                    }
                } else {
                    console.error("Error en el servidor al procesar el lote:", result);
                    errorCount += batch.length;
                }
            } catch (error) {
                console.error("Error de conexión al importar:", error);
                errorCount += batch.length;
            }

            // Actualiza la barra de progreso
            if (progressBar) {
                const percent = Math.min(100, Math.round(((i + batch.length) / allProducts.length) * 100));
                progressBar.style.width = percent + "%";
            }
            if (statusText) {
                statusText.innerText = `Procesando: ${Math.min(i + batch.length, allProducts.length)} de ${allProducts.length}...`;
            }
        }

        // Finalización del proceso de importación
        alert(`Importación finalizada.\nÉxito: ${importedCount}\nErrores: ${errorCount}`);
        
        // Limpieza de UI
        if (fileInput) fileInput.value = "";
        if (progressContainer) progressContainer.classList.add("d-none");
        if (progressBar) progressBar.style.width = "0%";
        if (importBtn) importBtn.disabled = false;
        
        loadProducts(); // Refresca la tabla
        
        // Oculta el modal de importación
        const modalImportEl = document.getElementById("importModal");
        if (modalImportEl) {
            const modalImport = bootstrap.Modal.getInstance(modalImportEl);
            if (modalImport) modalImport.hide();
        }

        // Si se importaron equipos exitosamente, pregunta por la localidad general
        if (lastImportedIds.length > 0) {
            const modalLocalityEl = document.getElementById("modalLocality");
            if (modalLocalityEl) {
                const modalLocality = new bootstrap.Modal(modalLocalityEl);
                // Guarda los IDs recién creados en los atributos data del modal
                modalLocalityEl.dataset.importedIds = JSON.stringify(lastImportedIds);
                modalLocality.show();
            }
        }
    };
    reader.readAsText(file); // Inicia la lectura del archivo
});

/**
 * Evento al terminar la selección de localidad después de una importación masiva.
 * Asigna la localidad seleccionada a todos los equipos recién creados.
 */
document.addEventListener("DOMContentLoaded", function () {
    const modalLocalityEl = document.getElementById("modalLocality");
    const saveBtn = modalLocalityEl?.querySelector(".modal-footer .btn-primary");
    
    if (saveBtn) {
        saveBtn.addEventListener("click", async function () {
            // Recupera los IDs guardados en el modal de localidad
            const importedIdsStr = modalLocalityEl.dataset.importedIds;
            if (!importedIdsStr) return;
            
            const importedIds = JSON.parse(importedIdsStr);
            const selectedRow = modalLocalityEl.querySelector(".locality-option.is-selected");
            
            if (selectedRow) {
                const localityName = selectedRow.querySelector("label").textContent.trim();
                try {
                    // Actualización masiva de la localidad para todos los IDs
                    const response = await fetch(`${apiBaseUrl}/products/batch-update-locality`, {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            Accept: "application/json",
                        },
                        body: JSON.stringify({
                            ids: importedIds,
                            localidad: localityName,
                        }),
                    });

                    if (response.ok) {
                        // Limpia los datos temporales del modal y recarga la tabla
                        delete modalLocalityEl.dataset.importedIds;
                        loadProducts();
                    } else {
                        console.error("Error al actualizar las localidades.");
                    }
                } catch (error) {
                    console.error("Error en la petición de actualización:", error);
                }
            }
        });
    }
});
