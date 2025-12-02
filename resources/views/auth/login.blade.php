<!DOCTYPE html>
<html>

<head>
    <title>Login Admin</title>

   
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: "Poppins", sans-serif;
            background: #f4ede3;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-wrapper {
            width: 380px;
            background: #cbb799;
            padding: 40px;
            border-radius: 18px;
            box-shadow: 0px 8px 20px rgba(0,0,0,0.15);
            text-align: center;
            color: #ffffff;
        }

        h1 {
            margin-bottom: 25px;
            font-size: 30px;
            font-weight: 600;
        }

        .input-box {
            position: relative;
            margin-bottom: 20px;
        }

        .input-box input {
            width: 100%;
            padding: 12px 45px 12px 12px;
            border-radius: 10px;
            border: none;
            outline: none;
            font-size: 16px;
        }

        .input-box i {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 20px;
            color: #75695a;
        }

        .btn {
            width: 100%;
            padding: 12px;
            background: #4a3e36;
            border: none;
            border-radius: 10px;
            color: #ffffff;
            font-size: 18px;
            cursor: pointer;
            margin-top: 5px;
            transition: 0.3s;
        }

        .btn:hover {
            background: #2f2722;
        }
    </style>
</head>

<body>

<form action="{{ route('admin.login.submit') }}" method="POST">
    @csrf
    <h1>Login Admin</h1>

    <div class="input-box">
        <input type="email" name="email" placeholder="Email" required>
        <i class="bi bi-person-fill"></i>
    </div>

    <div class="input-box">
        <input type="password" name="password" placeholder="Password" required>
        <i class="bi bi-key"></i>
    </div>

    <button type="submit" class="btn">Login</button>

    @if ($errors->any())
        <p>{{ $errors->first() }}</p>
    @endif
</form>

</body>
</html>
