<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class UserController extends Controller
{
    public function index(Request $request)
    {
        // $users = User::orderBy('id', 'desc')->paginate(10);

        Log::info('Listagem de Usuários', [
            'name' => $request->name,
            'email'=>$request->email,
            'data_inicio'=>$request->data_inicio,
            'data_fim'=>$request->data_fim,
            'action_id_user'=>Auth::id()
        ]);
        
        $users = User::where('id', '!=', auth()->id())->when(
            $request->filled('name'), 
            fn($query) => $query->whereLike('name', '%' . $request->name . '%')
        )->when(
            $request->filled('email'),
            fn($query) => $query->whereLike('email', '%'. $request->email .'%')
        )->when(
            $request->filled('data_inicio'),
            fn($query) => $query->whereDate('created_at', '>=', Carbon::parse($request->data_inicio))
        )->when(
            $request->filled('data_inicio'),
            fn($query) => $query->whereDate('created_at', '<=', Carbon::parse($request->data_fim))
        )->orderBy('id', 'desc')->paginate(10)->withQueryString();

        return Inertia::render('users/index', [
            'users' => $users,
            'name' => $request->name,
            'email'=>$request->email,
            'data_inicio'=>$request->data_inicio,
            'data_fim'=>$request->data_fim
        ]);
    }

    public function create(){
        Log::info('Formulário de Cadastro de Usuários', [
            'action_id_user'=>Auth::id()
        ]);

        return Inertia::render('users/create');
    }

    public function store(Request $request){

        try {
            $valida = $request->validate([
                'name'=>'required',
                'email'=>'required|email|unique:users,email',
                'password'=>'required|confirmed|min:8'
            ],
            [
                'name.required'=>'Campo nome é obrigatório',
                
                'email.required'=>'Campo e-mail é obrigatório',
                'email.email'=>'Necessário enviar e-mail válido!',
                'email.unique'=>'O e-mail já está cadastrado!',

                'password.required'=>'A Senha é obrigatória',
                'password.confirmed'=>'As senhas não são as mesmas',
                'password.min'=>'A senha deve ter pelo menos :min caracteres'
            ]);

            $insert = [
                'name'=> $valida['name'],
                'email'=>$valida['email'],
                'password'=>$valida['password']
            ];

            $user = User::create($insert);

            Log::info('Usuário Cadastrado', [
                'id'=>$user->id,
                'action_id_user'=>Auth::id()
            ]);

            return redirect()->route('users.show', ['user'=>$user->id])->with('success', 'Usuário Cadastrado com sucesso!'); 
        } catch (\Exception $e) {
            Log::error('Falha ao Cadastrar Usuário', [
                'erro'=>$e->getMessage(),
                'action_id_user'=>Auth::id()
            ]);

            return back()->withInput()->with('error', 'Falha ao cadastrar um novo usuário');
        }
    }

    public function show(User $user)
    {
        Log::info('Detalhes do Usuário', [
            'id'=> $user->id,
            'action_id_user'=>Auth::id()
        ]);

        return Inertia::render('users/show', [
            'user' => $user
        ]);
    }

    public function edit(User $user) {
        Log::info('Formulário de Edição do Usuário', [
            'id'=>$user->id,
            'action_id_user'=>Auth::id()
        ]);

        return Inertia::render('users/edit', ['user'=>$user]);
    }

    public function update(User $user, Request $request){
        try {
            $valida = $request->validate([
                'name'=>'required',
                'email'=>'required|email|unique:users,email, ' .$user->id
            ],
            [
                'name.required'=>'Campo nome é obrigatório',
                
                'email.required'=>'Campo e-mail é obrigatório',
                'email.email'=>'Necessário enviar e-mail válido!',
                'email.unique'=>'O e-mail já está cadastrado!',
            ]);
            
            $user->update([
                'name' => $valida['name'],
                'email' => $valida['email']
            ]);

            Log::info('Usuário Atualizado', [
                'id'=>$user->id,
                'action_id_user'=>Auth::id()
            ]);

            return redirect()->route('users.show', ['user'=>$user->id])->with('success', 'Usuário Atualizado com sucesso!');
        } catch (\Exception $e) {
            Log::error('Falha ao Atualizar Usuário', [
                'erro'=>$e->getMessage(),
                'id'=>$user->id,
                'action_id_user'=>Auth::id()
            ]);

            return back()->withInput()->with('error', 'Erro ao atualizar usuário');
        }
    }

    public function pass(User $user){
        Log::info('Formulário de Trocar a Senha do Usuário', [
            'id' => $user->id,
            'action_id_user'=>Auth::id()
        ]);

        return Inertia::render('users/editPass', ['user'=>$user]);
    }

    public function updatePass(User $user, Request $request){
        try {
            $valida = $request->validate([
                'password'=>'required|confirmed|min:8'
            ],
            [
                'password.required'=>'A Senha é obrigatória',
                'password.confirmed'=>'As senhas não são as mesmas',
                'password.min'=>'A senha deve ter pelo menos :min caracteres'
            ]);

            $user->update([
                'password' => $valida['password']
            ]);

            Log::info('Senha do Usuário Atualizada', [
                'id'=>$user->id,
                'action_id_user'=>Auth::id()
            ]);

            return redirect()->route('users.show', ['user'=>$user->id])->with('success', 'Senha Atualizada com sucesso!');
        } catch (\Exception $e) {
            Log::error('Falha ao Atualizar a Senha do Usuário', [
                'erro'=>$e->getMessage(),
                'id'=>$user->id,
                'action_id_user'=>Auth::id()
            ]);

            return back()->withInput()->with('error', 'Falha ao atualizar a senha!');
        }
    }

    public function destroy(User $user){
        $user->delete();

        Log::info('Usuário Deletado', [
            'id'=>$user->id,
            'action_id_user'=>Auth::id()
        ]);
        
        return redirect()->route('users.index')->with('success', 'Usuário excluido com sucesso!');
    }
}
