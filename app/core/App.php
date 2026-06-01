<?php
declare(strict_types=1);

/**
 * Clase App
 * --------------------------------------------------------------
 * Router principal del sistema. Lee el parámetro "url" enviado
 * por el .htaccess (o por GET) y carga el controlador, el método
 * y los parámetros correspondientes.
 *
 * Formato de la URL:
 *   /controlador/metodo/parametro1/parametro2
 *
 * Si no se especifica controlador, se carga DashboardController.
 * Si no se especifica método, se llama a "index".
 * --------------------------------------------------------------
 */
class App
{
    /** @var string Controlador por defecto */
    private string $controlador = 'DashboardController';

    /** @var string Método por defecto */
    private string $metodo = 'index';

    /** @var array<int,string> Parámetros enviados al método */
    private array $parametros = [];

    public function __construct()
    {
        $url = $this->procesarUrl();

        // 1) Resolver controlador
        if (isset($url[0]) && $url[0] !== '') {
            $nombreControlador = ucfirst(strtolower($url[0])) . 'Controller';
            $rutaControlador   = '../app/controllers/' . $nombreControlador . '.php';

            if (file_exists($rutaControlador)) {
                $this->controlador = $nombreControlador;
                unset($url[0]);
            }
        }

        require_once '../app/controllers/' . $this->controlador . '.php';
        $instancia = new $this->controlador();

        // 2) Resolver método
        if (isset($url[1])) {
            if (method_exists($instancia, $url[1])) {
                $this->metodo = $url[1];
                unset($url[1]);
            }
        }

        // 3) Resolver parámetros restantes
        $this->parametros = $url ? array_values($url) : [];

        // 4) Ejecutar
        call_user_func_array([$instancia, $this->metodo], $this->parametros);
    }

    /**
     * Procesa la URL recibida y la transforma en un arreglo.
     *
     * @return array<int,string>
     */
    private function procesarUrl(): array
    {
        if (isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            return explode('/', $url);
        }
        return [];
    }
}
