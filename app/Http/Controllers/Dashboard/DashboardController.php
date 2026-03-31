<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Veiculo;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            // $usersMeses = [
            //     'Janeiro',
            //     'Fevereiro',
            //     'Março',
            //     'Abril',
            //     'Maio',
            //     'Junho',
            //     'Julho',
            //     'Agosto',
            //     'Setembro',
            //     'Outubro',
            //     'Novembro',
            //     'Dezembro',
            // ];
            // $usersData = [100, 120, 110, 150, 130, 140, 180, 120, 100, 110, 180, 190, 200];
            $startDate = Carbon::now()->subMonths(11)->startOfMonth();
            $endDate = Carbon::now()->endOfMonth();

            // Pega os usuários criados nos últimos 12 meses
            // DATE_FORMAT(created_at, '%Y-%m') data 'ano-mês'
            // COUNT(*) total de usuários criados
            $userByMonth = User::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as total")
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

            $usersMeses = [];
            $usersData = [];

            // Percorre os 12 meses
            for ($i = 0; $i < 12; $i++) {
                // percorre os dias de 12 meses
                $month = $startDate->copy()->addMonths($i);
                
                // Formata a data
                $key = $month->format('Y-m');

                //  Traduz os meses colocando a primeira letra maiúscula
                $usersMeses[] = ucfirst($month->translatedFormat('F'));

                // Pega o total de usuários criados no mês, se não tiver cria 0;
                $usersData[] = $userByMonth->get($key, 0);
            }

            // $veiculosMeses = [
            //     'Janeiro',
            //     'Fevereiro',
            //     'Março',
            //     'Abril',
            //     'Maio',
            //     'Junho',
            //     'Julho',
            //     'Agosto',
            //     'Setembro',
            //     'Outubro',
            //     'Novembro',
            //     'Dezembro',
            // ];
            // $veiculosData = [80, 90, 95, 120, 130, 160, 240, 250, 105, 170, 180, 210];

            $veiculosByMonth = Veiculo::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as total")
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

            $veiculosMeses = [];
            $veiculosData = [];

            for ($i = 0; $i < 12; $i++) {
                $month = $startDate->copy()->addMonths($i);
                $key = $month->format('Y-m');
                $veiculosMeses[] = ucfirst($month->translatedFormat('F'));
                $veiculosData[] = $veiculosByMonth->get($key, 0);
            }

            Log::info('Carregando Gráficos na dashboard',[
                'action_id_user'=>Auth::id()
            ]);

            return Inertia::render('dashboard/index', [
                'usersMeses' => $usersMeses,
                'usersData' => $usersData,
                'veiculosMeses' => $veiculosMeses,
                'veiculosData' => $veiculosData
            ]);
        } catch (\Exception $e) {

            Log::error('Error ao carregar dashboard',[
                $e->getMessage(),
                'action_id_user'=>Auth::id()
            ]);

            return redirect()->route('home')->with('error', 'Ocorreu um erro ao carregar o dashboard.');
        }
    }
}
