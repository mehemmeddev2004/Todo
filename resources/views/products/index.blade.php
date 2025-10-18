@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Məhsullar</span>
                    <a href="{{ route('products.create') }}" class="btn btn-primary">
                        Yeni Məhsul Əlavə Et
                    </a>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($products->isEmpty())
                        <div class="alert alert-info">
                            Heç bir məhsul tapılmadı.
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Ad</th>
                                        <th>Stok</th>
                                        <th>Qiymət</th>
                                        <th>Təsvir</th>
                                        <th>Əməliyyatlar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($products as $product)
                                        <tr>
                                            <td>{{ $product->id }}</td>
                                            <td>{{ $product->name }}</td>
                                            <td>{{ $product->stock }}</td>
                                            <td>{{ number_format($product->price, 2) }} ₼</td>
                                            <td>{{ Str::limit($product->description, 50) }}</td>
                                            <td>
                                                <a href="#" class="btn btn-sm btn-info">Bax</a>
                                                <a href="#" class="btn btn-sm btn-warning">Düzəliş et</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
