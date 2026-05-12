/**
 * Este script gestiona el comportamiento del modal de selección de localidades (modalLocality).
 * Permite seleccionar una única localidad (comportamiento similar a botones de radio pero con checkboxes)
 * y al guardar, actualiza la vista principal para mostrar la localidad elegida.
 */
document.addEventListener("DOMContentLoaded", function () {
    const modal = document.getElementById("modalLocality");
    const saveBtn = modal.querySelector(".modal-footer .btn-primary");
    const localityViewer = document.getElementById("locality");

    // Evento delegado en el modal para capturar clics en las opciones de localidad
    modal.addEventListener("click", function (e) {
        // Busca la fila más cercana que contenga la clase .locality-option
        const row = e.target.closest(".locality-option");
        if (row) {
            const checkbox = row.querySelector('input[type="checkbox"]');
            const allCheckboxes = modal.querySelectorAll('input[type="checkbox"]');
            const allRows = modal.querySelectorAll(".locality-option");

            // Desmarca todos los demás checkboxes para que solo quede uno activo
            allCheckboxes.forEach((cb) => {
                if (cb !== checkbox) cb.checked = false;
            });

            // Quita la clase de selección visual a todas las filas
            allRows.forEach((r) => r.classList.remove("is-selected"));

            // Marca el checkbox actual y añade la clase visual de selección a su fila
            checkbox.checked = true;
            row.classList.add("is-selected");
        }
    });

    // Evento de clic en el botón de guardar del modal
    if (saveBtn) {
        saveBtn.addEventListener("click", function () {
            // Busca la fila que ha sido seleccionada
            const selectedRow = modal.querySelector(".locality-option.is-selected");
            if (selectedRow && localityViewer) {
                // Extrae el texto (nombre de la localidad) de la etiqueta y limpia espacios
                const labelText = selectedRow.querySelector("label").textContent.trim();
                
                // Actualiza el visor en la pantalla principal con el nombre de la localidad
                localityViewer.textContent = labelText;
                
                // Cambia las clases de color para indicar que ya hay una localidad válida seleccionada
                localityViewer.classList.remove("text-danger");
                localityViewer.classList.add("text-secondary");
            }
        });
    }
});
