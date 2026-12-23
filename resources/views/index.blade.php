
<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: #f4f6f9;
    }

    .navbar {
        background: #343a40;
        color: white;
        padding: 18px 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .navbar h2 {
        margin: 0;
    }

    .navbar a {
        color: white;
        text-decoration: none;
        background: #6366f1;
        padding: 10px 18px;
        border-radius: 6px;
    }

    .container {
        max-width: 750px;
        margin: 40px auto;
        padding: 30px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.07);
    }

    h1 {
        color: #333;
    }

    .form-group {
        margin-bottom: 18px;
    }

    label {
        display: block;
        margin-bottom: 7px;
        font-weight: bold;
    }

    input, select, textarea {
        width: 100%;
        padding: 11px;
        border: 1px solid #ddd;
        border-radius: 6px;
        box-sizing: border-box;
    }

    button {
        background: #6366f1;
        color: white;
        padding: 12px 25px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }
</style>

<nav class="navbar">
    <h2>My Dashboard</h2>
    <a href="#">Logout</a>
</nav>

<div class="container">

    <h1>User Logged in</h1>
    <!-- <p>I have not failed. I've just found 10,000 ways that won't work. - Thomas Edison</p> -->

    <hr>

    <h2>User Details</h2>

    <form action="{{route('createform')}}" method="post">
    @csrf

    @if($errors)

    @foreach($errors->all() as $err)
        <p style="color:Red">{{$err}}</p>
        @endforeach

        @endif

        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" placeholder="Enter your full name" value="{{$user->name}}">
        </div>

        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter your email" value="{{$user->email}}">
        </div>

        <div class="form-group">
            <label>Phone Number</label>
            <input type="tel" name="phone" placeholder="Enter your phone number" value="{{$user->phone}}">
        </div>

        <div class="form-group">
            <label>Date of Birth</label>
            <input type="date" name="dob" value="{{ $found->dob ?? ''}}">
        </div>

        <div class="form-group">
            <label>Gender</label>
            <select name="gender">
                <option value="">Select Gender</option>
                <option value="Male" {{ ($found->gender ?? '')=='Male' ? 'selected' : ''}}>Male</option>
                <option value="Female" {{ ($found->gender ?? '')=='Female' ? 'selected' : ''}}>Female</option>
                <option value="Other" {{ ($found->gender ?? '') == 'Other' ? 'selected' : ''}}">Other</option>
            </select>
        </div>

        <div class="form-group">
            <label>Address</label>
            <textarea name="address" rows="3" placeholder="Enter your address" value="">{{$found->address ?? ''}}</textarea>
        </div>

        <input type="hidden" name="user_id" value="{{$user->id}}">

        <button type="submit">Save Details</button>

    </form>

</div>
