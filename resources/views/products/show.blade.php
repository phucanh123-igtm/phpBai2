@extends('layouts.app')

@section('title', 'Chi tiết sản phẩm')

@section('content')
<div class="header-section">
    <div>
        <h1><i class="fas fa-info-circle"></i> Chi tiết sản phẩm</h1>
        <p class="text-muted mt-2">ID: {{ $product->id }}</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body p-4">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-2"><i class="fas fa-cube"></i> Tên sản phẩm</h6>
                        <p class="h5 mb-3">{{ $product->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted mb-2"><i class="fas fa-tag"></i> Danh mục</h6>
                        <p class="h5 mb-3">{{ $product->category }}</p>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-2"><i class="fas fa-dollar-sign"></i> Giá</h6>
                        <p class="h5 mb-3 text-primary" style="font-weight: 700;">{{ number_format($product->price, 0, ',', '.') }} đ</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted mb-2"><i class="fas fa-cubes"></i> Số lượng</h6>
                        <p class="h5 mb-3">
                            <span class="badge bg-info" style="font-size: 1rem; padding: 8px 16px;">{{ $product->quantity }}</span>
                        </p>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-12">
                        <h6 class="text-muted mb-2"><i class="fas fa-info-circle"></i> Trạng thái kho</h6>
                        <p class="mb-3">
                            @if($product->quantity <= 0)
                                <span class="badge bg-danger p-2" style="font-size: 0.95rem;"><i class="fas fa-times-circle"></i> Hết hàng</span>
                            @elseif($product->quantity < 5)
                                <span class="badge bg-warning p-2 text-dark" style="font-size: 0.95rem;"><i class="fas fa-exclamation-triangle"></i> Sắp hết hàng</span>
                            @else
                                <span class="badge bg-success p-2" style="font-size: 0.95rem;"><i class="fas fa-check-circle"></i> Còn hàng</span>
                            @endif
                        </p>
                    </div>
                </div>

                <hr class="my-4">

                <div class="row text-muted small">
                    <div class="col-md-6">
                        <p><i class="fas fa-calendar"></i> <strong>Ngày tạo:</strong> {{ $product->created_at->format('H:i, d/m/Y') }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><i class="fas fa-sync"></i> <strong>Cập nhật:</strong> {{ $product->updated_at->format('H:i, d/m/Y') }}</p>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <a href="{{ route('products.edit', $product) }}" class="btn btn-primary flex-grow-1">
                        <i class="fas fa-edit"></i> Chỉnh sửa
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary flex-grow-1">
                        <i class="fas fa-list"></i> Danh sách
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
