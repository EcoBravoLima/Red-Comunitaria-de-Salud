// ==========================================================================
// ACTIVIDAD 14: JAVASCRIPT - SUBCATEGORÍAS CON CHECKBOXES
// Proyecto: Red Comunitaria de Salud
// Descripción: Filtrado avanzado de artículos por múltiples categorías y subcategorías
// mediante checkboxes, implementando reglas de inclusión (OR dentro de la misma categoría)
// y exclusión (AND entre diferentes categorías) con JavaScript Vanilla,
// coordinado con el buscador por palabras clave.
// ==========================================================================

// --------------------------------------------------------------------------
// 1. ENLACE A COMPONENTES MEDIANTE ById
// --------------------------------------------------------------------------
let checkTodos = document.getElementById("check-todos");

// Categoría 1: Tipo de Atención / Especialidad
let checkVacunacion = document.getElementById("check-vacunacion");
let checkDental = document.getElementById("check-dental");
let checkAlerta = document.getElementById("check-alerta");

// Categoría 2: Población Dirigida
let checkInfantil = document.getElementById("check-infantil");
let checkAdultos = document.getElementById("check-adultos");
let checkMayor = document.getElementById("check-mayor");

// Categoría 3: Modalidad de Atención
let checkClinica = document.getElementById("check-clinica");
let checkBrigada = document.getElementById("check-brigada");
let checkEscuela = document.getElementById("check-escuela");

// --------------------------------------------------------------------------
// 2. ENLACE A DIVISIONES MEDIANTE ClassName
// --------------------------------------------------------------------------
let todosLosArticulos = document.getElementsByClassName("articulo");

// --------------------------------------------------------------------------
// 3. FUNCIONES EXPLÍCITAS PARA GESTIÓN DE VISIBILIDAD
// --------------------------------------------------------------------------
function aplicarVisibilidadSubcategorias() {
    if (typeof window.actualizarVisibilidadCatalogo === "function") {
        window.actualizarVisibilidadCatalogo();
        return;
    }

    for (let i = 0; i < todosLosArticulos.length; i++) {
        let articulo = todosLosArticulos[i];
        if (articulo.dataset.matchSubcategorias === "false") {
            articulo.classList.add("hidden");
            articulo.style.display = "none";
        } else {
            articulo.classList.remove("hidden");
            articulo.style.display = "";
        }
    }
}

function ocultarTodos() {
    for (let i = 0; i < todosLosArticulos.length; i++) {
        todosLosArticulos[i].dataset.matchSubcategorias = "false";
    }
}

function mostrarTodos() {
    for (let i = 0; i < todosLosArticulos.length; i++) {
        todosLosArticulos[i].dataset.matchSubcategorias = "true";
    }
    aplicarVisibilidadSubcategorias();
}

function desmarcarSubcategorias() {
    checkVacunacion.checked = false;
    checkDental.checked = false;
    checkAlerta.checked = false;

    checkInfantil.checked = false;
    checkAdultos.checked = false;
    checkMayor.checked = false;

    checkClinica.checked = false;
    checkBrigada.checked = false;
    checkEscuela.checked = false;
}

// --------------------------------------------------------------------------
// 4. FUNCIÓN EXPLÍCITA DE FILTRADO (INCLUSIÓN OR Y EXCLUSIÓN AND)
// --------------------------------------------------------------------------
function filtrarArticulos() {
    if (checkTodos && checkTodos.checked) {
        mostrarTodos();
        return;
    }

    let cat1Activa = checkVacunacion.checked || checkDental.checked || checkAlerta.checked;
    let cat2Activa = checkInfantil.checked || checkAdultos.checked || checkMayor.checked;
    let cat3Activa = checkClinica.checked || checkBrigada.checked || checkEscuela.checked;

    if (!cat1Activa && !cat2Activa && !cat3Activa) {
        if (checkTodos) checkTodos.checked = true;
        mostrarTodos();
        return;
    }

    ocultarTodos();

    for (let i = 0; i < todosLosArticulos.length; i++) {
        let articulo = todosLosArticulos[i];

        // Categoría 1 (OR interno)
        let cumpleCat1 = !cat1Activa || (
            (checkVacunacion.checked && articulo.classList.contains("sub-vacunacion")) ||
            (checkDental.checked && articulo.classList.contains("sub-dental")) ||
            (checkAlerta.checked && articulo.classList.contains("sub-alerta"))
        );

        // Categoría 2 (OR interno)
        let cumpleCat2 = !cat2Activa || (
            (checkInfantil.checked && articulo.classList.contains("sub-infantil")) ||
            (checkAdultos.checked && articulo.classList.contains("sub-adultos")) ||
            (checkMayor.checked && articulo.classList.contains("sub-mayor"))
        );

        // Categoría 3 (OR interno)
        let cumpleCat3 = !cat3Activa || (
            (checkClinica.checked && articulo.classList.contains("sub-clinica")) ||
            (checkBrigada.checked && articulo.classList.contains("sub-brigada")) ||
            (checkEscuela.checked && articulo.classList.contains("sub-escuela"))
        );

        // Exclusión global (AND entre categorías distintas)
        if (cumpleCat1 && cumpleCat2 && cumpleCat3) {
            articulo.dataset.matchSubcategorias = "true";
        }
    }

    aplicarVisibilidadSubcategorias();
}

// --------------------------------------------------------------------------
// 5. FUNCIONES EXPLÍCITAS MANEJADORAS DE EVENTOS
// --------------------------------------------------------------------------
function accionCambioTodos() {
    if (checkTodos.checked) {
        desmarcarSubcategorias();
        mostrarTodos();
    } else {
        filtrarArticulos();
    }
}

function accionCambioSubcategoria() {
    if (checkTodos) checkTodos.checked = false;
    filtrarArticulos();
}

// --------------------------------------------------------------------------
// 6. ASIGNACIÓN DE EVENTOS MEDIANTE addEventListener
// --------------------------------------------------------------------------
if (checkTodos) {
    checkTodos.addEventListener("change", accionCambioTodos);
}

[checkVacunacion, checkDental, checkAlerta,
 checkInfantil, checkAdultos, checkMayor,
 checkClinica, checkBrigada, checkEscuela].forEach(function (checkbox) {
    if (checkbox) {
        checkbox.addEventListener("change", accionCambioSubcategoria);
    }
});

// --------------------------------------------------------------------------
// 7. CONTROL DEL PANEL RETRÁCTIL (MÓVILES Y ESCRITORIO)
// --------------------------------------------------------------------------
let btnToggleFiltros = document.getElementById("btn-toggle-filtros");
let contenedorSubcategorias = document.getElementById("contenedor-subcategorias");
let textoToggleFiltros = document.getElementById("texto-toggle-filtros");
let iconoToggleFiltros = document.getElementById("icono-toggle-filtros");

if (btnToggleFiltros && contenedorSubcategorias) {
    btnToggleFiltros.addEventListener("click", function () {
        let estaOculto = contenedorSubcategorias.classList.contains("hidden");
        if (estaOculto) {
            contenedorSubcategorias.classList.remove("hidden");
            contenedorSubcategorias.classList.add("grid");
            if (textoToggleFiltros) textoToggleFiltros.textContent = "Ocultar Filtros";
            if (iconoToggleFiltros) iconoToggleFiltros.classList.add("rotate-180");
        } else {
            contenedorSubcategorias.classList.add("hidden");
            contenedorSubcategorias.classList.remove("grid");
            if (textoToggleFiltros) textoToggleFiltros.textContent = "Mostrar Filtros";
            if (iconoToggleFiltros) iconoToggleFiltros.classList.remove("rotate-180");
        }
    });
}
