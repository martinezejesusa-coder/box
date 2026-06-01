/* =====================================================
   Inicialización de DataTables en español + helpers
   ===================================================== */

const IDIOMA_DT = {
    url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json'
};

$(function () {
    // Inicializa cualquier tabla con la clase .tabla-datos
    $('.tabla-datos').each(function () {
        $(this).DataTable({
            language: IDIOMA_DT,
            responsive: true,
            dom: '<"row mb-3"<"col-md-6"B><"col-md-6"f>>' +
                 'rt' +
                 '<"row mt-3"<"col-md-6"i><"col-md-6"p>>',
            buttons: [
                { extend: 'copy',  text: '<i class="fa-solid fa-copy"></i> Copiar' },
                { extend: 'csv',   text: '<i class="fa-solid fa-file-csv"></i> CSV' },
                { extend: 'excel', text: '<i class="fa-solid fa-file-excel"></i> Excel' },
                { extend: 'pdf',   text: '<i class="fa-solid fa-file-pdf"></i> PDF' },
                { extend: 'print', text: '<i class="fa-solid fa-print"></i> Imprimir' }
            ],
            order: [[0, 'desc']],
            pageLength: 10,
            lengthChange: false
        });
    });
});

/**
 * Confirma una eliminación antes de seguir el enlace.
 */
function confirmarEliminar(url) {
    if (confirm('¿Está seguro de eliminar este registro? Esta acción no se puede deshacer.')) {
        window.location.href = url;
    }
    return false;
}
