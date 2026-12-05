@extends('backend.layouts.app')
@section('main')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row align-items-center">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3">Product details</h1>
        </div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end mb-0">
              <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
              <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
              <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="mb-3">
        <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-secondary">
          <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>
          Back to products
        </a>
      </div>

      <div class="card border-0 shadow-sm">
        <div class="row g-0">
          <div class="col-lg-5 p-3 p-lg-4">
            <div class="d-flex align-items-center justify-content-center h-100 rounded bg-body-tertiary p-3" style="min-height: 300px">
              <img
                src="{{ asset($product->featured_photo) }}"
                alt="{{ $product->name }}"
                class="img-fluid rounded"
                style="max-height: 420px; object-fit: contain">
            </div>
          </div>

          <div class="col-lg-7">
            <div class="card-body p-4 p-lg-5">
              <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <span class="badge rounded-pill text-bg-light border">Product #{{ $product->id }}</span>
                @if ($product->quantity > 0)
                  <span class="badge rounded-pill text-bg-success">In stock</span>
                @else
                  <span class="badge rounded-pill text-bg-secondary">Out of stock</span>
                @endif
              </div>

              <h2 class="h3 fw-semibold mb-2">{{ $product->name }}</h2>
              <p class="fs-4 fw-semibold text-success mb-4">{{ $product->price }}</p>

              <hr class="my-4">

              <h3 class="h6 text-uppercase text-body-secondary mb-2">Description</h3>
              <p class="text-body-secondary mb-4" style="white-space: pre-line">{{ $product->description ?: 'No description available.' }}</p>

              <div class="d-flex align-items-center justify-content-between border-top pt-3">
                <span class="text-body-secondary">Quantity available</span>
                <span class="fw-semibold">{{ $product->quantity }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
:App Content-->
      </main>




@endsection