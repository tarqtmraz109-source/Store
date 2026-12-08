@extends('layouts.admin')

@section('content')
    <div class="container py-4" dir="rtl">
        <h1 class="h3 mb-4">تعديل المنتج</h1>

        @php
            $selectedCategoryId = old('category', $product->category);
        @endphp

        <form action="{{ route('admin.products.update', $product) }}" method="post">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">اسم المنتج</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control"
                    value="{{ old('name', $product->name) }}"
                />
            </div>

            <div class="mb-3">
                <label for="quantity" class="form-label">الكمية</label>
                <input
                    type="number"
                    id="quantity"
                    name="quantity"
                    class="form-control"
                    value="{{ old('quantity', $product->quantity) }}"
                />
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">السعر</label>
                <input
                    type="number"
                    id="price"
                    name="price"
                    class="form-control"
                    value="{{ old('price', $product->price) }}"
                    step="0.01"
                />
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">الوصف</label>
                <textarea
                    id="description"
                    name="description"
                    class="form-control"
                    rows="4"
                >{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label for="category" class="form-label">الصنف</label>
                <select class="form-control" name="category" id="category" required>
                    <option value="" disabled {{ $selectedCategoryId ? '' : 'selected' }}>اختر الصنف</option>
                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            {{ (string) $selectedCategoryId === (string) $category->id ? 'selected' : '' }}
                        >{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
        </form>
    </div>
@endsection
