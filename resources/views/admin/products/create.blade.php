@extends('layouts.admin')

@section('content')
    <div class="container py-4" dir="rtl">
        <h1 class="h3 mb-4">إضافة منتج</h1>

        <form action="{{ route('admin.products.store') }}" method="post">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">اسم المنتج</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control"
                    value="{{ old('name') }}"
                />
            </div>

            <div class="mb-3">
                <label for="quantityFormControlInput" class="form-label">الكمية</label>
                <input
                    type="number"
                    id="quantity"
                    name="quantity"
                    class="form-control"
                    value="{{ old('quantity') }}"
                />
            </div>

            <div class="mb-3">
                <label for="priceFormControlInput" class="form-label">السعر</label>
                <input
                    type="number"
                    id="price"
                    name="price"
                    class="form-control"
                    value="{{ old('price') }}"
                    step="0.01"
                />
            </div>

            <div class="mb-3">
                <label for="descriptionFormControlTextarea" class="form-label">الوصف</label>
                <textarea id="description" name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
            </div>
            <div class="mb-3">
                <label for="category" class="form-label">الصنف</label>
                <select class="form-control" name="category" id="category" required>
                    <option value="" disabled {{ old('category') ? '' : 'selected' }}>اختر الصنف</option>
                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            {{ (string) old('category') === (string) $category->id ? 'selected' : '' }}
                        >{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">حفظ المنتج</button>
        </form>
    </div>
@endsection
