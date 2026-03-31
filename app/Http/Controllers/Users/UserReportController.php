<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Str;

use function Laravel\Prompts\form;

class UserReportController extends Controller
{
    public function pdfUsers(Request $request) {
        try {
            // $users = User::orderBy('name')->get();

            $users = User::when(
                 $request->filled('name'), 
                fn($query) => $query->whereLike('name', '%' . $request->name . '%')
            )->when(
                $request->filled('email'),
                fn($query) => $query->whereLike('email', '%'. $request->email .'%')
            )->when(
                $request->filled('data_inicio'),
                fn($query) => $query->whereDate('created_at', '>=', Carbon::parse($request->data_inicio))
            )->when(
                $request->filled('data_fim'),
                fn($query) => $query->whereDate('created_at', '<=', Carbon::parse($request->data_fim))
            )->orderBy('name', 'ASC')->get();

            $totalGravacoes = $users->count('id');

            $numberPermitidos = 500;

            if ($totalGravacoes > $numberPermitidos) {
                return redirect()->route('users.index')->with('error', "Quantidade de Usuários excedeu o permitido de $numberPermitidos, favor diminuir a quantidade de usuários cadastrados!");
            }

            $pdf = Pdf::loadView('users.usersPdf', ['users'=>$users])->setPaper('a4', 'portrait');

            return $pdf->download('list-users.pdf');

        } catch (Exception $e) {
            return redirect()->route('users.index')->with('error', 'Erro ao gerar PDF');
        }
    }

    public function csvUsers(Request $request) {
        try {
            // $users = User::orderBy('name')->get();

            $users = User::when(
                 $request->filled('name'), 
                fn($query) => $query->whereLike('name', '%' . $request->name . '%')
            )->when(
                $request->filled('email'),
                fn($query) => $query->whereLike('email', '%'. $request->email .'%')
            )->when(
                $request->filled('data_inicio'),
                fn($query) => $query->whereDate('created_at', '>=', Carbon::parse($request->data_inicio))
            )->when(
                $request->filled('data_fim'),
                fn($query) => $query->whereDate('created_at', '<=', Carbon::parse($request->data_fim))
            )->orderBy('name', 'ASC')->get();

            $totalGravacoes = $users->count('id');

            $numberPermitidos = 500;

            if ($totalGravacoes > $numberPermitidos) {
                return redirect()->route('users.index')->with('error', "Quantidade de Usuários excedeu o permitido de $numberPermitidos, favor diminuir a quantidade de usuários cadastrados!");
            }

            // Cria o arquivo temporário
            $csvFileName = tempnam(sys_get_temp_dir(), 'csv_'. Str::ulid());

            // Abre arquivo para escrever
            $openFile = fopen($csvFileName, 'w');

            // Insere o cabeçalho
            $header = ['id', 'Nome', 'E-mail', 'Data de Cadastro'];

            // Escreve o cabeçalho
            fputcsv($openFile, $header, ";");

            // Insere os dados
            foreach ($users as $user) {
                $userArray = [
                    'id' => $user->id,
                    'name' => mb_convert_encoding($user->name, 'ISO-8859-1', 'UTF-8'),
                    'email' => $user->email,
                    'created_at' => $user->created_at->format('d/m/Y H:i:s'),
                ];

                // preenche o arquivo com os dados
                fputcsv($openFile, $userArray, ";");
            }

            // Fechar arquivo
            fclose($openFile);

            return response()->download($csvFileName, 'list_users.csv');

        } catch (Exception $e) {
            return redirect()->route('users.index')->with('error', 'Erro ao gerar Excel');
        }
    }
}
