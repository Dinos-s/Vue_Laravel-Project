@extends('layouts.pdf')

@section('content')
    <h2 style="text-align: center;">Usuários</h2>

    <table style="border-collapse: collapse; width: 100%;">
        <thead>
            <tr style="background-color: #adb5db">
                <th style="border: 1px solid #ccc;">ID</th>
                <th style="border: 1px solid #ccc;">Nome</th>
                <th style="border: 1px solid #ccc;">E-mail</th>
                <th style="border: 1px solid #ccc;">Cadastrado em</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
                <tr>
                    <td style="border: 1px solid #ccc; border-top: none;">{{ $user->id }}</td>
                    <td style="border: 1px solid #ccc; border-top: none;">{{ $user->name }}</td>
                    <td style="border: 1px solid #ccc; border-top: none;">{{ $user->email }}</td>
                    <td style="border: 1px solid #ccc; border-top: none;">{{ $user->created_at->format('d/m/Y H:i:s') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">
                        <div class="alert-warning">
                            Nenhum usuário encontrado.
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection