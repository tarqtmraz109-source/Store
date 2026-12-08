@extends('layouts.admin')

@section('content')
  <div class="container-fluid py-4" dir="rtl">
    <div class="mb-4">
      <h1 class="h3 mb-2">لوحة القيادة</h1>
      <p class="text-body-secondary mb-0">ملخص سريع لإدارة المنتجات والتصنيفات.</p>
    </div>

    <div class="row g-4">
      <div class="col-12 col-md-6">
        <section class="card h-100 shadow-sm">
          <div class="card-body">
            <h2 class="h6 text-body-secondary">إجمالي المنتجات</h2>
            <p class="display-6 fw-semibold mb-3">{{ number_format($productsCount) }}</p>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-primary">
              عرض المنتجات
            </a>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
              إضافة منتج
            </a>
          </div>
        </section>
      </div>

      <div class="col-12 col-md-6">
        <section class="card h-100 shadow-sm">
          <div class="card-body">
            <h2 class="h6 text-body-secondary">إجمالي التصنيفات</h2>
            <p class="display-6 fw-semibold mb-3">{{ number_format($categoriesCount) }}</p>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-primary">
              عرض التصنيفات
            </a>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
              إضافة تصنيف
            </a>
          </div>
        </section>
      </div>
    </div>
  </div>
@endsection
