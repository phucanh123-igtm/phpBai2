@extends('layouts.app')

@section('title', 'Sửa sản phẩm')

@section('content')
<div class="header-section">
    <div>
        <h1><i class="fas fa-edit"></i> Sửa sản phẩm</h1>
        <p class="text-muted mt-2">Cập nhật thông tin sản phẩm #{{ $product->id }}</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('products.update', $product) }}" method="post" novalidate id="productForm">
                    @csrf
                    @method('PUT')
                    @include('products.form')
                    <div class="mt-4">
                        <button type="button" class="btn btn-primary w-100" onclick="showSubmitModal(document.getElementById('productForm'), {title: 'Xác nhận cập nhật', message: 'Bạn có chắc chắn muốn cập nhật sản phẩm này?', confirmText: 'Cập nhật ngay'})">
                            <i class="fas fa-check"></i> Cập nhật
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
