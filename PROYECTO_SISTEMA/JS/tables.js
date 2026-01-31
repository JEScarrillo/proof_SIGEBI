const tablefilter = document.getElementById("table-filter");
const statusfilter = document.getElementById("status-filter");
const rows = document.querySelectorAll("#table-body tr");

/* ================= FILTROS ================= */
function filterTable(){
    const searchValue = tablefilter.value.toLowerCase().trim();
    const statusValue = statusfilter.value.toLowerCase();
    const clearBtn = document.getElementById("clear-filters");

    clearBtn.addEventListener("click", () => {

      tablefilter.value = "";
      statusfilter.value = "";

      rows.forEach(row => row.style.display = "");
    })

    rows.forEach(row => {
        const rowText = row.textContent.toLowerCase();
        const rowStatus = row.cells[8].textContent.toLowerCase();

        const matchesSearch = rowText.includes(searchValue);
        const matchesStatus = statusValue === "" || rowStatus === statusValue;

        const isVisible = matchesSearch && matchesStatus;

        // 🔥 Solo marcamos, NO ocultamos aquí
        row.dataset.filtered = isVisible ? "true" : "false";
    });

    showPage(1);
}

tablefilter.addEventListener("input", filterTable);
statusfilter.addEventListener("change", filterTable);


/* ================= PAGINACION ================= */
const prevBtn = document.getElementById("prev-page");
const nextBtn = document.getElementById("next-page");
const pageInfo = document.getElementById("page-info");
const rowsSelect = document.getElementById("rows-per-page");
const rowCounter = document.getElementById("row-counter");

let currentPage = 1;
let rowsPerPage = parseInt(rowsSelect.value);

// Obtiene solo filas que pasaron el filtro
function getVisibleRows() {
  return Array.from(rows).filter(row => row.dataset.filtered !== "false");
}

function showPage(page) {
  const visibleRows = getVisibleRows();
  const totalRows = visibleRows.length;
  const totalPages = Math.ceil(totalRows / rowsPerPage) || 1;

  if (page < 1) page = 1;
  if (page > totalPages) page = totalPages;

  currentPage = page;

  const start = (currentPage - 1) * rowsPerPage;
  const end = start + rowsPerPage;

  // 🔥 Primero ocultamos TODAS
  rows.forEach(row => row.style.display = "none");

  // Mostramos solo las de la página actual
  visibleRows.forEach((row, index) => {
    if (index >= start && index < end) {
      row.style.display = "";
    }
  });

  const startRow = totalRows === 0 ? 0 : start + 1;
  const endRow = Math.min(end, totalRows);

  rowCounter.textContent = `Mostrando ${startRow}–${endRow} de ${totalRows} registros`;
  pageInfo.textContent = `Pág. ${currentPage} de ${totalPages}`;
}

prevBtn.addEventListener("click", () => showPage(currentPage - 1));
nextBtn.addEventListener("click", () => showPage(currentPage + 1));

rowsSelect.addEventListener("change", () => {
  rowsPerPage = parseInt(rowsSelect.value);
  showPage(1);
});

// Inicializa marcando todas como visibles
rows.forEach(row => row.dataset.filtered = "true");

showPage(1);
