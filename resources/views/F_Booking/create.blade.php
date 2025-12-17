<!DOCTYPE html>
<html lang="ar">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>إضافة حجز</title>
  <link href="{{ asset('CSS/bootstrap.min.css') }}" rel="stylesheet">
</head>

<body class="bg-light">

  <div class="container mt-5">
    <div class="card shadow-sm mx-auto" style="max-width: 500px;">
      <div class="card-body">
        <h3 class="card-title text-center mb-4">إضافة حجز</h3>

        <form action="{{ route('C_booking.store') }}" method="post">
          @csrf

           <div class="mb-3">
            <label for="id_c" class="form-label">أسم العميل</label>
            <select name="id_clint" id="id_c" class="form-control">
              @foreach ($clint as $c)
                <option value="{{ $c->id }}">{{ $c->name_clint }}</option>
              @endforeach
            </select>
          </div>

          {{-- <div class="mb-3">
            <label for="id_r" class="form-label">الغرف</label>
            <select name="id_room" id="id_r" class="form-control">
              @foreach ($room as $r)
                <option value="{{ $r->id }}">{{ $r->type_room }}</option>
              @endforeach
            </select>
          </div> --}}

          <div class="mb-3">
            <label for="id_r" class="form-label">الغرف</label>
            <select name="id_room" id="id_r" class="form-control">
              @foreach ($room as $r)
              @if ( $r->status=='فارغة')
                  <option value="{{ $r->id }}">{{ $r->id }}</option>
              @endif  
              @endforeach
            </select>
          </div>


          <div class="mb-3">
            <label for="dt" class="form-label">تاريخ الحجز</label>
            <input type="date"  id="dt" name="date_booking" class="form-control">
          </div>


          <div class="d-grid">
            <button type="submit" class="btn btn-primary">حفظ</button>
          </div>
          <a style="margin-left: 410px; margin-top: -60px;"
          href="{{ route('C_booking.index') }}" class="btn btn-danger btn-sm">رجوع</a>
        </form>
      </div>
    </div>
  </div>

  {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> --}}
</body>

</html>