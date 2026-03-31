@extends('layouts.pdf')

@section('content')
    <h2 style="text-align: center;">Veículos</h2>

    <table style="border-collapse: collapse; width: 100%;">
        <thead>
            <tr style="background-color: #adb5db">
                <th style="border: 1px solid #ccc;">ID</th>
                <th style="border: 1px solid #ccc;">Modelo</th>
                <th style="border: 1px solid #ccc;">Ano de Fabricação</th>
                <th style="border: 1px solid #ccc;">Cadastrado em</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($veiculos as $veiculo)
                <tr>
                    <td style="border: 1px solid #ccc; border-top: none;">{{ $veiculo->id }}</td>
                    <td style="border: 1px solid #ccc; border-top: none;">{{ $veiculo->model }}</td>
                    <td style="border: 1px solid #ccc; border-top: none;">{{ $veiculo->year }}</td>
                    <td style="border: 1px solid #ccc; border-top: none;">{{ $veiculo->created_at->format('d/m/Y H:i:s') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">
                        <div class="alert-warning">
                            Nenhum veículo encontrado.
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection