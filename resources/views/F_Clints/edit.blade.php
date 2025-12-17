<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>تعديل الغرف</title>
  <link href="{{ asset('CSS/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow-sm mx-auto" style="max-width: 500px;">
    <div class="card-body">
      <h3 class="card-title text-center mb-4">تعديل السيارة</h3>

      <form action="{{ route('emp.update',$emp->id) }}" method="post">
        @csrf

        <div class="mb-3">
          <label for="name" class="form-label">موديل السيارة</label>
          <input type="number" id="name" name="model" class="form-control" value="{{ $emp->model }}">
        </div>

        <div class="mb-3">
          <label for="price" class="form-label">السعر</label>
         <input type="number" name="price" id="" class="form-control" value="{{ $emp->price }}">
        </div>
     
        <div class="mb-3">
          <label for="price" class="form-label">الحالة</label>
         {{-- <input type="text" name="status" id="" class="form-control" value="{{ $emp->status }}"> --}}
           <select name="status" id=""  class="form-control">
              <option value="متاح"> متاح </option>
             <option value=" غيرمتاح "> غير متاح </option>
           </select>
        </div>
       

       @method('put')
        <div class="d-grid">
          <button type="submit" class="btn btn-primary">حفظ</button>
        </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>
