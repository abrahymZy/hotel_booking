<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> عرض معلومات موظف</title>
    <link href="{{ asset('CSS/bootstrap.min.css') }}" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow-sm mx-auto" style="max-width: 500px;">
            <div class="card-body">
                <h2 class="text-center mb-4">عرض  معلومات السيارة</h2>

                <table class="table table-bordered text-center align-middle">
                    <tr>
                        <th class="table-dark">موديل السيارة</th>
                        <td>{{ $emp->model }}</td>
                    </tr>
                    <tr>
                        <th class="table-dark">السعر</th>
                        <td>{{ $emp->price }}</td>
                    </tr>
                    <tr>
                        <th class="table-dark">الحالة</th>
                        <td>{{ $emp->status }}</td>
                    </tr>
                    {{-- <tr>
                        <th class="table-dark">المجموع </th>
                        <td>{{ $emp->salary1 + $emp->salary2 + $emp->salary3 }}</td>
                    </tr>
                    <tr>
                        <th class="table-dark">بدل سكن</th>
                        <td>{{  ($emp->salary1 + $emp->salary2 + $emp->salary3) / 3 }}</td>
                    </tr> --}}
                    {{-- <tr>
                        <th class="table-dark">التصنيف </th>
                        <td>
                            {{  
                             $sal = ($emp->salary1 + $emp->salary2 + $emp->salary3) 
                            @if ($sal <= 2000)
                                echo "التصنيف الأول";
                            @elseif ($sal <= 5000) 
                                echo "التصنيف الثاني";
                            @else
                                echo "التصنيف الثالثة";
                            @endif
                            }}
                        </td>
                    </tr> --}}
                </table>

                <div class="text-center mt-3">
                    <a href="{{ route('emp.index') }}" class="btn btn-secondary"> عودة </a>
                </div>
            </div>
        </div>
    </div>

    {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> --}}
</body>

</html>