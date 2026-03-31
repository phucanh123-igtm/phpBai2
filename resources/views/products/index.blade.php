@extends('layouts.app')

@section('title', 'Danh sách sản phẩm')

@section('content')
<div class="card">
    <div class="card-body p-0">
        <div style="padding: 20px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e9ecef;">
            <h5 style="margin: 0;"><i class="fas fa-list"></i> Danh sách sản phẩm</h5>
            <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Thêm sản phẩm
            </a>
        </div>

        <div style="padding: 20px;">
            <form method="get" class="search-box">
                <input type="text" name="search" value="{{ old('search', $search) }}" class="form-control" 
                       placeholder="🔍 Tìm kiếm theo tên..." style="flex: 1;" />
                <button class="btn btn-primary">
                    <i class="fas fa-search"></i> Tìm kiếm
                </button>
            </form>
        </div>

        @if($products->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                    <tr>
                        <th><i class="fas fa-hashtag"></i> STT</th>
                        <th><i class="fas fa-box"></i> Tên sản phẩm</th>
                        <th><i class="fas fa-dollar-sign"></i> Giá</th>
                        <th><i class="fas fa-cubes"></i> Số lượng</th>
                        <th><i class="fas fa-tag"></i> Danh mục</th>
                        <th><i class="fas fa-info-circle"></i> Trạng thái</th>
                        <th style="text-align: center;"><i class="fas fa-cog"></i> Thao tác</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td><span class="badge bg-light text-dark">{{ $loop->iteration }}</span></td>
                            <td><strong>{{ $product->name }}</strong></td>
                            <td><span style="color: var(--primary-color); font-weight: 600;">{{ number_format($product->price, 0, ',', '.') }} đ</span></td>
                            <td>
                                <span class="badge bg-info">{{ $product->quantity }} </span>
                            </td>
                            <td>{{ $product->category }}</td>
                            <td>
                                @if($product->quantity <= 0)
                                    <span class="badge bg-danger"><i class="fas fa-times-circle"></i> Hết hàng</span>
                                @elseif($product->quantity < 5)
                                    <span class="badge bg-warning"><i class="fas fa-exclamation-triangle"></i> Sắp hết</span>
                                @else
                                    <span class="badge bg-success"><i class="fas fa-check-circle"></i> Còn hàng</span>
                                @endif
                            </td>
                            <td style="text-align: center;">
                                <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-primary" title="Sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('products.destroy', $product) }}" method="post" class="d-inline" 
                                      onsubmit="event.preventDefault(); showDeleteModal(this);">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit" title="Xóa">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-inbox" style="font-size: 3rem; color: #ccc; margin-bottom: 15px;"></i>
                <p class="text-muted mt-3">Chưa có sản phẩm nào.</p>
            </div>
        @endif
    </div>
</div>
@endsection

