<?php

namespace App\Http\Controllers\Veiculos;

use App\Http\Controllers\Controller;
use App\Models\Veiculo;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class VeiculoReportController extends Controller
{
    public function pdfVeiculos(Request $request) {
        try {
            // $veiculos = Veiculo::orderBy('model')->get();

            $veiculos = Veiculo::when(
                request()->filled('model'),
                fn($query) => $query->whereLike('model', '%'. $request->model .'%')
            )->when(
                request()->filled('year'),
                fn($query) => $query->whereLike('year', '%'. $request->year .'%')
            )->when(
                $request->filled('data_inicio'),
                fn($query) => $query->whereDate('created_at', '>=', Carbon::parse($request->data_inicio))
            )->when(
                $request->filled('data_fim'),
                fn($query) => $query->whereDate('created_at', '<=', Carbon::parse($request->data_fim))
            )->orderBy('model', 'asc')->get();

            $totalGravacoes = $veiculos->count('id');

            $numberPermitidos = 500;

            if ($totalGravacoes > $numberPermitidos) {
                return redirect()->route('veiculos.index')->with('error', "Quantidade de Veículos excedeu o permitido de $numberPermitidos, favor diminuir a quantidade de veículos cadastrados!");
            }

            $pdf = Pdf::loadView('veiculos.veiculosPdf', ['veiculos'=>$veiculos])->setPaper('a4', 'portrait');

            return $pdf->download('list-veiculos.pdf');

        } catch (Exception $e) {
            return redirect()->route('veiculos.index')->with('error', 'Erro ao gerar PDF');
        }
    }

    public function csvVeiculos(Request $request) {
        try {
            // $veiculos = Veiculo::orderBy('model')->get();

            $veiculos = Veiculo::when(
                request()->filled('model'),
                fn($query) => $query->whereLike('model', '%'. $request->model .'%')
            )->when(
                request()->filled('year'),
                fn($query) => $query->whereLike('year', '%'. $request->year .'%')
            )->when(
                $request->filled('data_inicio'),
                fn($query) => $query->whereDate('created_at', '>=', Carbon::parse($request->data_inicio))
            )->when(
                $request->filled('data_fim'),
                fn($query) => $query->whereDate('created_at', '<=', Carbon::parse($request->data_fim))
            )->orderBy('model', 'asc')->get();

            $totalGravacoes = $veiculos->count('id');

            $numberPermitidos = 500;

            if ($totalGravacoes > $numberPermitidos) {
                return redirect()->route('veiculos.index')->with('error', "Quantidade de Veículos excedeu o permitido de $numberPermitidos, favor diminuir a quantidade de veículos cadastrados!");
            }

            // Cria o arquivo temporário
            $csvFileName = tempnam(sys_get_temp_dir(), 'csv_'. Str::ulid());

            // Abre arquivo para escrever
            $openFile = fopen($csvFileName, 'w');

            // Insere o cabeçalho
            $header = ['id', 'Modelo', 'Ano de Fabricação', 'Data de Cadastro'];

            // Escreve o cabeçalho
            fputcsv($openFile, $header, ";");

            // Insere os dados
            foreach ($veiculos as $veiculo) {
                $veiculoArray = [
                    'id' => $veiculo->id,
                    'model' => mb_convert_encoding($veiculo->model, 'ISO-8859-1', 'UTF-8'),
                    'year' => $veiculo->year,
                    'created_at' => $veiculo->created_at->format('d/m/Y H:i:s'),
                ];

                // preenche o arquivo com os dados
                fputcsv($openFile, $veiculoArray, ";");
            }

            // Fechar arquivo
            fclose($openFile);

            return response()->download($csvFileName, 'list_veiculos.csv');

        } catch (Exception $e) {
            return redirect()->route('veiculos.index')->with('error', 'Erro ao gerar Excel');
        }
    }
}
