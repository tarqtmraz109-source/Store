@extends('layouts.admin')

@section('content')
  <div class="container-fluid py-4" dir="rtl">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="h3 mb-0">التصنيفات</h1>
      @if (Route::has('admin.categories.create'))
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
          إضافة تصنيف
        </a>
      @endif
    </div>

    @if (session('status'))
      <div class="alert alert-success" role="status">
        {{ session('status') }}
      </div>
    @endif

    <div class="table-responsive">
      <table class="table table-striped table-hover align-middle text-end">
        <caption class="visually-hidden">قائمة التصنيفات</caption>
        <thead>
          <tr>
            <th scope="col">#</th>
            <th scope="col">اسم الصنف</th>
            <th scope="col">الأحداث</th>
          </tr>
        </thead>
        <tbody>
          @if (isset($categories))
            @forelse ($categories as $category)
              <tr>
                <th scope="row">{{ $loop->iteration }}</th>
                <td>{{ $category->name }}</td>
                <td class="text-nowrap">
                  @if (Route::has('admin.categories.edit'))
                    <a
                      href="{{ route('admin.categories.edit', $category) }}"
                      class="btn btn-sm btn-outline-primary"
                    >
                      تعديل
                    </a>
                  @endif
                  @if (Route::has('admin.categories.destroy'))
                    <form
                      action="{{ route('admin.categories.destroy', $category) }}"
                      method="post"
                      class="d-inline"
                    >
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-outline-danger">
                        حذف
                      </button>
                    </form>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="3" class="text-center py-4">لا توجد تصنيفات حالياً.</td>
              </tr>
            @endforelse
          @else
            <tr>
              <td colspan="3" class="text-center py-4">لا توجد تصنيفات حالياً.</td>
            </tr>
          @endif
        </tbody>
      </table>
    </div>

    @if (isset($categories) && method_exists($categories, 'links'))
      {{ $categories->links() }}
    @endif
  </div>
@endsection
