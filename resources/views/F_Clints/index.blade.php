<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>قائمة العملاء</title>
  <link href="{{ asset('CSS/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h2 class="mb-4 text-center">قائمة العملاء</h2>
   <div class="mb-3 text-end">
      <a href="{{ route('Home') }}" class="btn btn-primary"> رجوع الى الصفحة الرئيسية </a>
    </div>
  <div class="mb-3 text-end">
    <a href="{{ route('C_Clints.create') }}" class="btn btn-primary">إضافة عميل</a>
  </div>

  <table class="table table-bordered table-striped align-middle text-center">
    <thead class="table-dark">
      <tr>
        <th>اسم العميل</th>
        <th>رقم الهاتف</th>
        <th>عدد الأفراد</th>
        <th>نوع الدفع</th>
        <th>العمليات</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($clint as $c)
      <tr>
        <td>{{ $c->name_clint}}</td>
        <td>{{ $c->phone_clint }}</td>
        <td>{{ $c->count_clint }}</td>
        <td>{{ $c->type_pay }}</td>
       
        <td>
          <a href="{{ route('C_booking.create', $c->id) }}" class="btn btn-info btn-sm">طلب حجز</a>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>

</body>
</html>
