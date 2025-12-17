<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>قائمة الغرف</title>
  <link href="{{ asset('CSS/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body class="bg-light">
 
 <header id="home" class="header">
    <!-- Navigation -->
   
        <div class="menu">
          <ul class="nav-list">
            <li class="nav-item">
              <a href="{{ route('Home') }}"class="nav-link">الرئيسية</a>
            </li>
          </ul>
        </div>

        <a href="cart.html" class="cart-icon">
          <i class="fa fa-shopping-bag"></i>
        </a>

        <div class="hamburger">
          <i class="fa fa-menu"></i>
        </div>
      </div>
    </nav>

  </header>



<div class="container mt-5">
  <h2 class="mb-4 text-center">قائمة الغرف</h2>

   <div class="mb-3 text-end">
      <a href="{{ route('Home') }}" class="btn btn-primary"> رجوع الى الصفحة الرئيسية </a>
    </div>

  <div class="mb-3 text-end">
    <a href="{{ route('C_Rooms.create') }}" class="btn btn-primary">إضافة غرفة</a>
  </div>

  <table class="table table-bordered table-striped align-middle text-center">
    <thead class="table-dark">
      <tr>
        <th>نوغ الغرفة</th>
        <th>عدد الاسرة</th>
        <th>السعر</th>
        <th>حالة الغرفة</th>
        <th>العمليات</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($room as $c)
      @if ( $c->status=='فارغة')
      <tr>
        <td>{{ $c->type_room}}</td>
        <td>{{ $c->count_bed }}</td>
        <td>{{ $c->price_room }}</td>
        <td>{{ $c->status }}</td>
       
        <td>
          <a href="{{ route('C_booking.create', $c->id) }}" class="btn btn-danger btn-sm">طلب حجز</a>
          {{-- <a href="{{ route('C_Rooms.show', $c->id) }}" class="btn btn-info btn-sm">عرض</a> --}}
          {{-- <a href="{{ route('C_Rooms.edit', $c->id) }}" class="btn btn-warning btn-sm">تعديل</a>
          <form action="{{ route('C_Rooms.destroy', $c->id) }}" method="post" class="d-inline">
            @csrf
            @method('delete')
            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</button>
          </form> --}}
        </td>
      </tr>
       @endif
      @endforeach
    </tbody>
  </table>
</div>

</body>
</html>
