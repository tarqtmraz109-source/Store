@extends('layouts.admin')

@section('content')
  <div class="container-fluid py-4" dir="rtl">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="h3 mb-0">المنتجات</h1>
      <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
        إضافة منتج
      </a>
    </div>

    @if (session('status'))
      <div class="alert alert-success" role="status">
        {{ session('status') }}
      </div>
    @endif

    <div class="table-responsive">
      <table class="table table-striped table-hover align-middle text-end">
        <caption class="visually-hidden">قائمة المنتجات</caption>
        <thead>
          <tr>
            <th scope="col">#</th>
            <th scope="col">اسم المنتج</th>
            <th scope="col">الصنف</th>
            <th scope="col">السعر</th>
            <th scope="col">الكمية</th>
            <th scope="col">الأحداث</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($products as $product)
            <tr>
              <th scope="row">{{ $products->firstItem() + $loop->index }}</th>
              <td>{{ $product->name }}</td>
              <td>{{ $product->categoryRecord?->name ?? '—' }}</td>
              <td>{{ number_format((float) $product->price, 2) }}</td>
              <td>{{ $product->quantity }}</td>
              <td class="text-nowrap">
                <a
                  href="{{ route('admin.products.edit', $product) }}"
                  class="btn btn-sm btn-outline-primary"
                >
                  تعديل
                </a>
                <form
                  action="{{ route('admin.products.destroy', $product) }}"
                  method="post"
                  class="d-inline"
                >
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-outline-danger">
                    حذف
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center py-4">لا توجد منتجات حالياً.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{ $products->links() }}
  </div>
@endsection
