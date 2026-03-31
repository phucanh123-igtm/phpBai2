<div class="row mb-3">
    <div class="col-md-6">
        <label for="name" class="form-label"><i class="fas fa-cube"></i> Tên sản phẩm</label>
        <input type="text" id="name" name="name" value="{{ old('name', $product->name ?? '') }}" 
               class="form-control @error('name') is-invalid @enderror" 
               placeholder="Nhập tên sản phẩm..." required>
        @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="category" class="form-label"><i class="fas fa-tag"></i> Danh mục</label>
        <input type="text" id="category" name="category" value="{{ old('category', $product->category ?? '') }}" 
               class="form-control @error('category') is-invalid @enderror" 
               placeholder="Nhập danh mục..." required>
        @error('category')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-6">
        <label for="price" class="form-label"><i class="fas fa-dollar-sign"></i> Giá (đ)</label>
        <input type="number" step="0.01" id="price" name="price" value="{{ old('price', $product->price ?? '') }}" 
               class="form-control @error('price') is-invalid @enderror" 
               placeholder="Nhập giá..." required>
        @error('price')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="quantity" class="form-label"><i class="fas fa-cubes"></i> Số lượng</label>
        <input type="number" id="quantity" name="quantity" value="{{ old('quantity', $product->quantity ?? '') }}" 
               class="form-control @error('quantity') is-invalid @enderror" 
               placeholder="Nhập số lượng..." required>
        @error('quantity')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
</div>
