<?php
declare(strict_types=1);

/**
 * DashboardController
 * Página de inicio con KPIs generales del gimnasio.
 */
class DashboardController extends Controller
{
    public function index(): void
    {
        $this->exigirLogin();

        /** @var Atleta $atletaModelo */
        $atletaModelo = $this->modelo('Atleta');
        /** @var Combate $combateModelo */
        $combateModelo = $this->modelo('Combate');
        /** @var Torneo $torneoModelo */
        $torneoModelo = $this->modelo('Torneo');
        /** @var Club $clubModelo */
        $clubModelo = $this->modelo('Club');

        $datos = [
            'titulo'           => 'Panel de Control',
            'atletas_activos'  => $atletaModelo->contarPorEstado('activo'),
            'combates_mes'     => $combateModelo->contarMesActual(),
            'torneos_proximos' => $torneoModelo->contarProximos(),
            'total_clubes'     => count($clubModelo->obtenerTodos()),
        ];

        $this->vista('dashboard/index', $datos);
    }
}
