@extends('layouts.main')
@section('title', 'Home')
@section('content')

<h1>Produtos</h1>

<table border="1px">
    <thead>
        <tr>
            <th>Código</th>
            <th>Descrição</th>
            <th>Estoque</th>
            <th>SKU</th>
            <th>Imagem</th>
            <th>Preco</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($produtos as $produto)
            <tr>
                <td>{{$produto->id}}</td>
                <td>{{$produto->descricao}}</td>
                <td>{{$produto->estoque}}</td>
                <td>{{$produto->sku}}</td>
                <td>{{$produto->imagem}}</td>
                <td>{{$produto->preco}}</td>
            </tr>
        @endforeach
    </tbody>
</table>

@endsection