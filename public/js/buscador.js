// ==========================================================================
// ACTIVIDAD 15: JAVASCRIPT - BUSCADOR DE PRODUCTOS POR NOMBRE
// Proyecto: Red Comunitaria de Salud
// Archivo: public/js/buscador.js
// Descripción: Buscador interactivo en tiempo real coordinado con el filtrado
// por categorías y subcategorías sin perder estado ni afectar la navegación.
// ==========================================================================

// --------------------------------------------------------------------------
// 1. ENLACE A COMPONENTES MEDIANTE ById
// --------------------------------------------------------------------------
let inputBusqueda = document.getElementById("input-busqueda");
let btnLimpiar = document.getElementById("btn-limpiar");
let contadorResultados = document.getElementById("contador-resultados");
let mensajeSinResultados = document.getElementById("mensaje-sin-resultados");
let contenedorCatalogo = document.getElementById("catalogo-productos");

// --------------------------------------------------------------------------
// 2. ENLACE A DIVISIONES MEDIANTE ClassName
// --------------------------------------------------------------------------
let divisionesProductos = document.getElementsByClassName("producto");

// --------------------------------------------------------------------------
// 3. FUNCIONES EXPLÍCITAS PARA CADA ACCIÓN
// --------------------------------------------------------------------------
function mostrarDivision(division) {
    division.style.display = "";
    division.classList.remove("hidden");
}

function ocultarDivision(division) {
    division.style.display = "none";
    division.classList.add("hidden");
}

function actualizarContador(visibles, total) {
    if (contadorResultados) {
        contadorResultados.innerHTML =
            '<i class="fa-solid fa-layer-group text-accent-500"></i> Mostrando ' +
            visibles +
            " de " +
            total +
            " productos";
    }

    if (mensajeSinResultados) {
        if (visibles === 0) {
            mensajeSinResultados.style.display = "block";
            mensajeSinResultados.classList.remove("hidden");
        } else {
            mensajeSinResultados.style.display = "none";
            mensajeSinResultados.classList.add("hidden");
        }
    }
}

// Coordina búsqueda por palabras clave + filtros de subcategorías activos
window.actualizarVisibilidadCatalogo = function () {
    let visibles = 0;

    for (let i = 0; i < divisionesProductos.length; i++) {
        let division = divisionesProductos[i];
        let cumpleBusqueda = division.dataset.matchBusqueda !== "false";
        let cumpleSubcategorias = division.dataset.matchSubcategorias !== "false";

        if (cumpleBusqueda && cumpleSubcategorias) {
            mostrarDivision(division);
            visibles++;
        } else {
            ocultarDivision(division);
        }
    }

    actualizarContador(visibles, divisionesProductos.length);
};

function mostrarTodosLosProductos() {
    for (let i = 0; i < divisionesProductos.length; i++) {
        divisionesProductos[i].dataset.matchBusqueda = "true";
    }
    window.actualizarVisibilidadCatalogo();
}

function buscarProductos() {
    let textoBusqueda = inputBusqueda ? inputBusqueda.value.toLowerCase().trim() : "";

    if (textoBusqueda === "") {
        mostrarTodosLosProductos();
        return;
    }

    for (let i = 0; i < divisionesProductos.length; i++) {
        let division = divisionesProductos[i];
        let clasesDeDivision = division.className.toLowerCase();
        let textoContenido = division.textContent.toLowerCase();

        if (clasesDeDivision.indexOf(textoBusqueda) !== -1 || textoContenido.indexOf(textoBusqueda) !== -1) {
            division.dataset.matchBusqueda = "true";
        } else {
            division.dataset.matchBusqueda = "false";
        }
    }

    window.actualizarVisibilidadCatalogo();
}

function limpiarBusqueda() {
    if (inputBusqueda) {
        inputBusqueda.value = "";
        inputBusqueda.focus();
    }
    mostrarTodosLosProductos();
}

function buscarSugerencia(termino) {
    if (inputBusqueda) {
        inputBusqueda.value = termino;
        buscarProductos();
    }
}

// --------------------------------------------------------------------------
// 4. ASIGNACIÓN DE EVENTOS MEDIANTE addEventListener
// --------------------------------------------------------------------------
if (inputBusqueda) {
    inputBusqueda.addEventListener("input", buscarProductos);
    inputBusqueda.addEventListener("keyup", buscarProductos);
}

if (btnLimpiar) {
    btnLimpiar.addEventListener("click", limpiarBusqueda);
}

document.addEventListener("DOMContentLoaded", function () {
    window.actualizarVisibilidadCatalogo();
});
