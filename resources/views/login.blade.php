
<style>
    body {
        background: #f4f6f9;
        font-family: Arial, sans-serif;
    }

    .container {
        max-width: 420px;
        margin: 70px auto;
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

    .container input {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
        box-sizing: border-box;
    }

    .container p {
        text-align: center;
        margin-top: 22px;
        color: #555;
    }

    .container a {
        color: #6366f1;
        text-decoration: none;
        font-weight: bold;
    }
</style>

<div class="container">
    <h2>Login</h2>

    <form action="{{route('signin')}}" method="post">
    @csrf
    <label>Email</label>
    <input type="email" name="email">

    <label>Password</label>
    <input type="password" name="password">
    <label></label>
    <input type="submit" name="submit">
    </form>

    <p>Not logged in ? Register yourself here
        <a href="{{route('register')}}">Register here</a>
    </p>


</div>

