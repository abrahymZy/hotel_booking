<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>إضافة غرفة</title>
  <link href="{{ asset('CSS/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body class="bg-light" style="ali">

<div class="container mt-5">
  <div class="card shadow-sm mx-auto" style="max-width: 500px;">
    <div class="card-body">
      <h3 class="card-title text-center mb-4">إضافة غرفة</h3>

      <form action="{{ route('C_Rooms.store') }}" method="post">
        @csrf

        <div class="mb-3">
          <label for="price" class="form-label">نوع الغرفة</label>
              <select name="type_room" id=""  class="form-control">
                  <option value="جناح">جناح</option>
                  <option value="عادي">عادي</option>
              </select>
        </div>

        </div>
        <div class="mb-3">
          <label for="price" class="form-label">عدد الإسرة</label>
              <select name="count_bed" id=""  class="form-control">
                  <option value="2">2</option>
                  <option value="3">3</option>
                  <option value="4">4</option>
                  <option value="5">5</option>
              </select>
        </div>
        <div class="mb-3">
          <label for="price" class="form-label">السعر</label>
          <input type="number" name="price_room" id="" class="form-control"></input>
        </div>
        <div class="mb-3">
          <label for="price" class="form-label">حالة الغرفة</label>
          <input type="text" name="status" value="فارغة" placeholder="فارغة" id="" class="form-control" readonly></input>
        </div>
        <div class="d-grid">
          <button type="submit" class="btn btn-primary">حفظ</button>
        </div>

         <a style="margin-left: 410px; margin-top: -40px; background-color: rgb(197, 4, 65);"
          href="{{ route('C_booking.index') }}" class="btn btn-primary">رجوع</a>
      </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>
