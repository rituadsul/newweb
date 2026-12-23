
<style>
    body {
        background: #f4f6f9;
        font-family: Arial, sans-serif;
    }

    .container {
        max-width: 450px;
        margin: 40px auto;
        padding: 30px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }

    .container h2 {
        text-align: center;
        margin-bottom: 25px;
    }

    .container label {
        display: block;
        margin: 15px 0 7px;
        font-weight: 600;
    }

    .container input:not([type="submit"]) {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
        box-sizing: border-box;
    }

    .container input[type="submit"] {
        width: 100%;
        padding: 12px;
        margin-top: 22px;
        background: #6366f1;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }
</style>

<div class="container">
    <h2>Register</h2>

    <form method="post" action="{{route('formsubmit')}}">
        @csrf

        @if($errors->any())
        @foreach($errors->all() as $error)
        <p style="color:red">{{$error}}</p>
        @endforeach
        @endif
        
        <label>Name</label>
        <input type="name" name="name">

        <label>Phone</label>
        <input type="phone" name="phone">

        <label>Email</label>
        <input type="email" name="email">

        <label>Password</label>
        <input type="password" name="password">

        <input type="submit" name="submit">


        <p>Already Registered ?
        <a href="{{route('login')}}">Login here</a>
    </p>
    </form>
</div>

