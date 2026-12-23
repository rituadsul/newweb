<div>
    <!-- Live as if you were to die tomorrow. Learn as if you were to live forever. - Mahatma Gandhi -->

    <div class="container">
        <form method="post" action="{{route('addproduct')}}">
            @csrf

            <div class="col-md-4">
                <label>Name</label>
                <input type="text" name="name">
            </div>
            <div class="col-md-4">
                <label>Price</label>
                <input type="number" name="price">
            </div>
            <div class="col-md-4">
                <label>Quantity</label>
                <input type="number" name="qty">
            </div>

            <input>

        </form>

    </div>
</div>
