<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>إضافة عميل</title>
  <link href="{{ asset('CSS/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow-sm mx-auto" style="max-width: 500px;">
    <div class="card-body">
      <h3 class="card-title text-center mb-4">إضافة عميل</h3>

      <form action="{{ route('C_Clints.store') }}" method="post">
        @csrf

        <div class="mb-3">
          <label for="name" class="form-label">اسم العميل</label>
          <input type="text" id="name" name="name_clint" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="price" class="form-label">رقم الهاتف</label>
         <input  type="text" name="phone_clint" id="" class="form-control"></input>
        </div>
        <div class="mb-3">
          <label for="price" class="form-label">عدد الافراد</label>
         <input type="number" name="count_clint" id="" class="form-control"></input>
        </div>
        <div class="mb-3">
          <label for="price" class="form-label">نوع الدفع</label>
         <select name="type_pay" id="" class="form-control">
          <option value="كاش ">كاش</option>
          <option value="فيزة">فيزة</option>
         </select>
        </div>

       
        <div class="d-grid">
          <button type="submit" class="btn btn-primary">حفظ</button>
        </div>

         <a style="margin-left: 410px; margin-top: -60px; background-color: rgb(197, 4, 65);"
          href="{{ route('C_booking.index') }}" class="btn btn-primary btn-sm">رجوع</a>
      </form>
    </div>
  </div>
</div>

</body>
</html>
