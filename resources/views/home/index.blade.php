<!doctype html>
<html lang="ar" dir="rtl" data-bs-theme="auto">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="تصفح المنتجات والتصنيفات المتاحة." />
    <title>المتجر</title>
    <link href="{{ asset('assets/dist/css/bootstrap.rtl.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/dist/css/carousel.rtl.css') }}" rel="stylesheet" />
  </head>
  <body>
    <header data-bs-theme="dark">
      <nav class="navbar navbar-expand-md fixed-top bg-dark">
        <div class="container-fluid">
          <a class="navbar-brand" href="{{ route('home') }}">شرائح العرض</a>
          <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarCollapse"
            aria-controls="navbarCollapse"
            aria-expanded="false"
            aria-label="تبديل التنقل"
          >
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarCollapse">
            <ul class="navbar-nav me-auto mb-2 mb-md-0">
              <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="{{ route('home') }}">
                  الصفحة الرئيسية
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#category-filter">التصنيفات</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#products">المنتجات</a>
              </li>
            </ul>
            <form class="d-flex" role="search" action="{{ route('home') }}" method="GET">
              @if ($selectedCategoryId !== null)
                <input type="hidden" name="category" value="{{ $selectedCategoryId }}" />
              @endif
              <input
                class="form-control me-2"
                type="search"
                name="search"
                placeholder="بحث"
                aria-label="بحث"
                value="{{ $search }}"
              />
              <button class="btn btn-outline-success" type="submit">بحث</button>
            </form>
          </div>
        </div>
      </nav>
    </header>

    <main>
      <div id="myCarousel" class="carousel slide mb-6" data-bs-ride="carousel">
        <div class="carousel-indicators">
          <button
            type="button"
            data-bs-target="#myCarousel"
            data-bs-slide-to="0"
            class="active"
            aria-current="true"
            aria-label="الشريحة الأولى"
          ></button>
          <button
            type="button"
            data-bs-target="#myCarousel"
            data-bs-slide-to="1"
            aria-label="الشريحة الثانية"
          ></button>
          <button
            type="button"
            data-bs-target="#myCarousel"
            data-bs-slide-to="2"
            aria-label="الشريحة الثالثة"
          ></button>
        </div>
        <div class="carousel-inner">
          <div class="carousel-item active">
            <svg
              aria-hidden="true"
              class="bd-placeholder-img"
              height="100%"
              preserveAspectRatio="xMidYMid slice"
              width="100%"
              xmlns="http://www.w3.org/2000/svg"
            >
              <rect width="100%" height="100%" fill="var(--bs-secondary-color)"></rect>
            </svg>
            <div class="container">
              <div class="carousel-caption text-start">
                <h1>تصفح أحدث المنتجات.</h1>
                <p class="opacity-75">اكتشف المنتجات المتاحة واختر ما يناسبك من تشكيلتنا.</p>
                <p><a class="btn btn-lg btn-primary" href="#products">عرض المنتجات</a></p>
              </div>
            </div>
          </div>
          <div class="carousel-item">
            <svg
              aria-hidden="true"
              class="bd-placeholder-img"
              height="100%"
              preserveAspectRatio="xMidYMid slice"
              width="100%"
              xmlns="http://www.w3.org/2000/svg"
            >
              <rect width="100%" height="100%" fill="var(--bs-secondary-color)"></rect>
            </svg>
            <div class="container">
              <div class="carousel-caption">
                <h1>تسوق حسب التصنيف.</h1>
                <p>استخدم قائمة التصنيفات للوصول بسرعة إلى ما تبحث عنه.</p>
                <p><a class="btn btn-lg btn-primary" href="#category-filter">اختر تصنيفاً</a></p>
              </div>
            </div>
          </div>
          <div class="carousel-item">
            <svg
              aria-hidden="true"
              class="bd-placeholder-img"
              height="100%"
              preserveAspectRatio="xMidYMid slice"
              width="100%"
              xmlns="http://www.w3.org/2000/svg"
            >
              <rect width="100%" height="100%" fill="var(--bs-secondary-color)"></rect>
            </svg>
            <div class="container">
              <div class="carousel-caption text-end">
                <h1>كل المنتجات في مكان واحد.</h1>
                <p>تعرّف على تفاصيل المنتجات المتوفرة في المتجر.</p>
                <p><a class="btn btn-lg btn-primary" href="#products">تصفح المنتجات</a></p>
              </div>
            </div>
          </div>
        </div>
        <button
          class="carousel-control-prev"
          type="button"
          data-bs-target="#myCarousel"
          data-bs-slide="prev"
        >
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">السابق</span>
        </button>
        <button
          class="carousel-control-next"
          type="button"
          data-bs-target="#myCarousel"
          data-bs-slide="next"
        >
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">التالي</span>
        </button>
      </div>

      <form
        id="category-filter"
        class="container mb-5"
        action="{{ route('home') }}"
        method="GET"
      >
        @if ($search !== '')
          <input type="hidden" name="search" value="{{ $search }}" />
        @endif
        <div class="row g-2 align-items-center">
          <div class="col-12 col-md-3">
            <label for="category" class="form-label mb-md-0">تصفية حسب التصنيف</label>
          </div>
          <div class="col-12 col-md-9">
            <select
              id="category"
              name="category"
              class="form-select"
              aria-label="تصفية المنتجات حسب التصنيف"
              onchange="this.form.submit()"
            >
              <option value="" {{ $selectedCategoryId === null ? 'selected' : '' }}>
                كل الأصناف
              </option>
              @foreach ($categories as $category)
                <option
                  value="{{ $category->id }}"
                  {{ (string) $selectedCategoryId === (string) $category->id ? 'selected' : '' }}
                >
                  {{ $category->name }}
                </option>
              @endforeach
            </select>
          </div>
        </div>
      </form>

      <div id="products" class="container marketing">
        <div class="row">
          @forelse ($products as $product)
            <div class="col-lg-4 col-md-6">
              <svg
                aria-label="صورة افتراضية للمنتج {{ $product->name }}"
                class="bd-placeholder-img rounded-circle mb-3"
                height="140"
                preserveAspectRatio="xMidYMid slice"
                role="img"
                width="140"
                xmlns="http://www.w3.org/2000/svg"
              >
                <rect width="100%" height="100%" fill="var(--bs-secondary-color)"></rect>
              </svg>
              <h2 class="fw-normal">{{ $product->name }}</h2>
              <p>{{ $product->description }}</p>
              <p class="text-body-secondary">
                الصنف: {{ $product->categoryRecord?->name ?? '—' }}
              </p>
              <p>
                <button
                  class="btn btn-secondary"
                  type="button"
                  data-bs-toggle="collapse"
                  data-bs-target="#product-details-{{ $product->id }}"
                  aria-expanded="false"
                  aria-controls="product-details-{{ $product->id }}"
                >
                  عرض التفاصيل
                </button>
              </p>
              <div class="collapse" id="product-details-{{ $product->id }}">
                <p>السعر: {{ number_format((float) $product->price, 2) }}</p>
                <p>الكمية: {{ $product->quantity }}</p>
              </div>
            </div>
          @empty
            <div class="col-12 text-center py-4">
              <p class="text-body-secondary mb-0">لا توجد منتجات ضمن هذا التصنيف حالياً.</p>
            </div>
          @endforelse
        </div>
      </div>
    </main>

    <script src="{{ asset('assets/dist/js/bootstrap.bundle.min.js') }}"></script>
  </body>
</html>
