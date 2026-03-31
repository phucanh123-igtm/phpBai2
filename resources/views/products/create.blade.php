@extends('layouts.app')

@section('title', 'Thêm sản phẩm')

@section('content')
<div class="header-section">
    <div>
        <h1><i class="fas fa-plus-circle"></i> Thêm sản phẩm mới</h1>
        <p class="text-muted mt-2">Nhập thông tin sản phẩm để thêm vào kho</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('products.store') }}" method="post" novalidate id="productForm">
                    @csrf
                    @include('products.form')
                    <div class="mt-4">
                        <button type="button" class="btn btn-success w-100" onclick="showSubmitModal(document.getElementById('productForm'), {title: 'Xác nhận thêm sản phẩm', message: 'Bạn có chắc chắn muốn thêm sản phẩm này?', confirmText: 'Thêm ngay'})">
                            <i class="fas fa-save"></i> Lưu sản phẩm
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
