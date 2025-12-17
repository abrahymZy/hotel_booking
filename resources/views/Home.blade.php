<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>لوحة التحكم</title>
  <link rel="stylesheet" href="{{ asset('CSS/bootstrap.min.css') }}">
</head>
<body class="bg-light">

  <!-- رأس الصفحة -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container d-flex justify-content-between">
      <a class="navbar-brand" href="#">لوحة التحكم</a>

      <!-- زر تسجيل الخروج -->
      {{-- <form action="{{ route('logout') }}" method="POST" class="mb-0"> --}}
        @csrf
        <button type="submit" class="btn btn-outline-light btn-sm">تسجيل الخروج</button>
      </form>
    </div>
  </nav>

  <!-- المحتوى -->
  <div class="container py-5">
    <div class="text-center mb-5">
      <h2> مرحباً بك في فندق وليد الشراعي  </h2>
      <p class="text-muted"> اختر القسم   </p>
    </div>

    <div class="row justify-content-center g-4">
      
      <!-- بطاقة المنتجات -->
      <div class="col-md-4">
        <div class="card text-center border-0 shadow-sm">
          <div class="card-body">
            <h4 class="card-title mb-3">إدارة الغرف</h4>
           
            <a href="{{ route('C_Rooms.index') }}" class="btn btn-primary w-100">الانتقال إلى عرض الغرف</a>
          </div>
        </div>
      </div>

      <!-- بطاقة الفئات -->
      <div class="col-md-4">
        <div class="card text-center border-0 shadow-sm">
          <div class="card-body">
            <h4 class="card-title mb-3">إدارة العملاء</h4>
            <a href="{{ route('C_Clints.index') }}" class="btn btn-danger w-100">الانتقال إلى عرض العملاء</a>
          </div>
        </div>
      </div>

      <!-- بطاقة الفئات -->
      <div class="col-md-4">
        <div class="card text-center border-0 shadow-sm">
          <div class="card-body">
            <h4 class="card-title mb-3">إدارة الحجوزات</h4>
            <a href="{{ route('C_booking.index') }}" class="btn btn-success w-100">الانتقال إلى عرض الحجوزات</a>
          </div>
        </div>
      </div>

    </div>
  </div>

</body>
</html>
