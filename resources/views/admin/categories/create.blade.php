@extends('layouts.admin')

@section('content')
  <div class="container py-4" dir="rtl">
    <h1 class="h3 mb-4">إضافة صنف</h1>

    <form action="{{ route('admin.categories.store') }}" method="post">
      @csrf

      <div class="mb-3">
        <label for="name" class="form-label">اسم الصنف</label>
        <input
          type="text"
          id="name"
          name="name"
          class="form-control"
          value="{{ old('name') }}"
        />
      </div>

      <button type="submit" class="btn btn-primary">حفظ الصنيف</button>
    </form>
  </div>
@endsection
