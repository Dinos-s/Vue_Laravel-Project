<?php

namespace App\Http\Controllers\Veiculos;

use App\Http\Controllers\Controller;
use App\Models\Veiculo;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class VeiculoController extends Controller
{
    public function index(Request $request){
        // $veiculos = Veiculo::orderBy('id', 'desc')->paginate(10);

        Log::info('Listagem de Veiculos', [
            'model' => $request->model,
            'year'=>$request->year,
            'data_inicio'=>$request->data_inicio,
            'data_fim'=>$request->data_fim,
            'action_id_user'=>Auth::id()
        ]);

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
            $request->filled('data_inicio'),
            fn($query) => $query->whereDate('created_at', '<=', Carbon::parse($request->data_fim))
        )->orderBy('id', 'desc')->paginate(10)->withQueryString();

        return Inertia::render('veiculos/index', [
            'veiculos' => $veiculos,
            'model' => $request->model,
            'year' => $request->year,
            'data_inicio' => $request->data_inicio,
            'data_fim' => $request->data_fim
        ]);
    }

    public function create(){
        Log::info('Formulário de Cadastro de Veículo', [
            'action_id_user'=>Auth::id()
        ]);
        return Inertia::render('veiculos/create');
    }

    public function store(Request $request){

        $valida = $request->validate([
            'model'=>'required',
            'year'=>'required|integer|digits:4|between:1900,3001'
        ],
        [
            'model.required'=>'Campo modelo é obrigatório',

            'year.required'=>'Campo ano é obrigatório',
            'year.integer'=>'O ano deve ser um número inteiro',
            'year.digits'=>'O ano deve ter 4 digitos',
            'year.between'=>'O ano deve estar entre 1900 e o ano atual'
        ]);

        try { 
            $veiculo = Veiculo::create([
                'model' => $valida['model'],
                'year' => $valida['year']
            ]);

            Log::info('Veiculo Cadastrado', [
                'id'=>$veiculo->id,
                'action_id_user'=>Auth::id()
            ]);
            
            return redirect()->route('veiculos.show', ['veiculo'=>$veiculo->id])->with('success', 'Veiculo cadastrado com sucesso!');

        } catch (\Exception $e) {

            Log::error('Falha ao Cadastrar Veículos', [
                'erro'=>$e->getMessage(),
                'action_id_user'=>Auth::id()
            ]);

            return back()->withInput()->with('error', 'Erro ao cadastrar veiculo');
        }
    }

    public function show(Veiculo $veiculo){
        Log::info('Detalhes do Veículo', [
            'id'=>$veiculo->id,
            'action_id_user'=> Auth::id(),
        ]);

        return Inertia::render('veiculos/show', ['veiculo'=>$veiculo]);
    }

    public function edit(Veiculo $veiculo){
        Log::info('Formulário de Edição de Veículo', [
            'id'=>$veiculo->id,
            'action_id_user'=>Auth::id()
        ]);

        return Inertia::render('veiculos/edit', ['veiculo'=>$veiculo]);
    }

    public function update(Veiculo $veiculo, Request $request){
        $valida = $request->validate([
            'model'=>'required',
            'year'=>'required|integer|digits:4|between:1900,3001'
        ],
        [
            'model.required'=>'Campo modelo é obrigatório',

            'year.required'=>'Campo ano é obrigatório',
            'year.integer'=>'O ano deve ser um número inteiro',
            'year.digits'=>'O ano deve ter 4 digitos',
            'year.between'=>'O ano deve estar entre 1900 e o ano atual'
        ]);

        try { 
            $veiculo->update([
                'model' => $valida['model'],
                'year' => $valida['year']
            ]);

            Log::info('Veiculo Atualizado', [
                'id'=>$veiculo->id,
                'action_id_user'=>Auth::id()
            ]);
            
            return redirect()->route('veiculos.show', ['veiculo'=>$veiculo->id])->with('success', 'Veiculo atualizado com sucesso!');

        } catch (\Exception $e) {
            Log::error('Falha ao Atializar Veículo', [
                'erro'=>$e->getMessage(),
                'action_id_user'=>Auth::id()
            ]);

            return back()->withInput()->with('error', 'Erro ao atualizar veiculo');
        }
    }

    public function destroy(Veiculo $veiculo){
        $veiculo->delete();

        Log::info('Veículo Deletado', [
            'id'=>$veiculo->id,
            'action_id_user'=>Auth::id()
        ]);

        return redirect()->route('veiculos.index')->with('success', 'Veículo excluido com sucesso!');
    }
}
