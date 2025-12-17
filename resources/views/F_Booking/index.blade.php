<!DOCTYPE html>
<html lang="ar">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>قائمة الحجوزات</title>
  <link href="{{ asset('CSS/bootstrap.min.css') }}" rel="stylesheet">
</head>

<body class="bg-light">

  <div class="container mt-5">
    <h2 class="mb-4 text-center">قائمة الحجوزات</h2>
    <div class="mb-3 text-end">
      <a href="{{ route('Home') }}" class="btn btn-primary"> رجوع الى الصفحة الرئيسية </a>
    </div>
    <div class="mb-3 text-end">
      <a href="{{ route('C_booking.create') }}" class="btn btn-primary">إضافة حجز</a>
    </div>

    <table class="table table-bordered table-striped align-middle text-center">
      <thead class="table-dark">
        <tr>
          <th>اسم لعميل</th>
          <th>رقم الهاتف</th>
          <th>رقم الغرفة</th>
          <th>تاريخ الحجز</th>
          <th>العمليات</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($booked as $c)
          <tr>
            <td>{{ $c->clints->name_clint }}</td>
            <td>{{ $c->id_room }}</td>
            <td>{{ $c->rooms->price_room }}</td>
            <td>{{ $c->date_booking }}</td>
            <td>
              <a href="{{ route('C_booking.show', $c->id) }}" class="btn btn-info btn-sm">عرض</a>
              {{-- <a href="{{ route('checkup.edit', $p->id) }}" class="btn btn-warning btn-sm">تعديل</a> --}}
              <form action="{{ route('C_booking.destroy', $c->id) }}" method="post" class="d-inline">
                @csrf
                @method('delete')
                <button type="submit" class="btn btn-danger btn-sm"
                  onclick="return confirm('هل أنت متأكد من إلغاء الحجز')">إلغاء الحجز</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>