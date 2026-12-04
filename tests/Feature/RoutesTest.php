<?php

namespace Tests\Feature;

use Tests\TestCase;

class RoutesTest extends TestCase
{
    /**
     * Verifica que todas las rutas principales respondan 200 OK y rendericen header y footer.
     */
    public function test_all_public_routes_return_successful_response(): void
    {
        $routes = [
            '/',
            '/inicio',
            '/directorio',
            '/guia-paciente',
            '/horarios',
            '/citas',
            '/servicios',
            '/noticias',
            '/preguntas',
            '/directorio-medico',
            '/nosotros',
            '/contacto',
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);
            $response->assertStatus(200);
            $response->assertSee('Clínicas Comunitarias');
            $response->assertSee('Red de Salud Pública Municipal Certificada');
        }
    }

    /**
     * Verifica que el catálogo de noticias incluya filtros por subcategorías, buscador y scripts.
     */
    public function test_noticias_catalog_includes_filters_search_and_effects(): void
    {
        $response = $this->get('/noticias');

        $response->assertStatus(200);
        $response->assertSee('id="input-busqueda"', false);
        $response->assertSee('id="btn-toggle-filtros"', false);
        $response->assertSee('id="check-todos"', false);
        $response->assertSee('js/subcategorias.js');
        $response->assertSee('js/buscador.js');
        $response->assertSee('js/efectos.js');
    }

    /**
     * Verifica que el catálogo de servicios incluya filtros y buscador por palabras clave.
     */
    public function test_servicios_catalog_includes_filters_and_search(): void
    {
        $response = $this->get('/servicios');

        $response->assertStatus(200);
        $response->assertSee('id="service-search"', false);
        $response->assertSee('filterServices(');
    }

    /**
     * Verifica que todos los assets referenciados en las vistas existan en public/.
     */
    public function test_all_referenced_public_assets_exist(): void
    {
        $viewFiles = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator(resource_path('views'))
        );

        $checked = [];
        foreach ($viewFiles as $file) {
            if (!$file->isFile() || $file->getExtension() !== 'php') {
                continue;
            }
            $content = file_get_contents($file->getPathname());
            if (preg_match_all("/asset\\(['\"]([^'\"]+)['\"]\\)/", $content, $matches)) {
                foreach ($matches[1] as $assetPath) {
                    if (isset($checked[$assetPath])) {
                        continue;
                    }
                    $checked[$assetPath] = true;
                    $this->assertFileExists(
                        public_path($assetPath),
                        "Falta el archivo public/{$assetPath} referenciado en {$file->getFilename()}"
                    );
                }
            }
        }

        $this->assertNotEmpty($checked);
    }
}
