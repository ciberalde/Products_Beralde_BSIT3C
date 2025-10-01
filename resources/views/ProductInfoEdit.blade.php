@extends('layout')

@section('title', 'Edit Product Information')

@section('content')
  <div class="container my-5">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card shadow-sm">
          <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Edit Product Information</h4>
          </div>
          <div class="card-body">
            <form action="{{ route('product.update', $index) }}" method="POST" class="row g-3">
              @csrf
              <div class="col-md-6">
                <label class="form-label">Product ID</label>
                <input type="text" name="productID" class="form-control" value="{{ $product['productID'] }}" required>
                <small class="text-muted">Product ID cannot be changed</small>
              </div>
              <div class="col-md-6">
                <label class="form-label">Product Name</label>
                <input type="text" name="name"class="form-control" value="{{ $product['name'] }}" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Product Category</label>
                <input type="text" name="category" class="form-control" value="{{ $product['category'] }}" required>
              </div>
              <div class="col-md-3">
                <label class="form-label">Product Quantity</label>
                <input type="number" name="quantity" class="form-control" value="{{ $product['quantity'] }}" required>
              </div>
              <div class="col-md-3">
                <label class="form-label">Product Price</label>
                <input type="number" name="price" step="0.01" class="form-control" value="{{ $product['price'] }}" required>
              </div>
              <div class="col-12 d-flex justify-content-end">
                <a type="button" href="{{ route('product.list') }}" class="btn btn-secondary me-2">Cancel</a>
                <button type="submit" class="btn btn-success">Save Changes</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endsection
