<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Thông tin người dùng</h1>
    <form action="{{ route('user.Updateprofile') }}" method="POST">
        @csrf
        <label for="name">Tên:</label>
        <input type="text" id="name" name="name" value="{{ $user->name }}" ><br><br>

        {{-- <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="{{ $user->email }}" ><br><br> --}}

        <label for="phone">Số điện thoại:</label>
        <input type="text" id="phone" name="phone" value="{{ $profile->phone }}" ><br><br>
        <button>Cập nhật thông tin</button>
    </form>
      <div>Địa chỉ: {{ $address->ward. ', '.$address->district . ', '. $address->province }}</div> 
     <a href="{{ route('user.add_address_view') }}"><button>Cập nhật địa chỉ</button></a> 
</body>
</html>