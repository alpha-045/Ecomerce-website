@extends('pages.Admin.Dash')

@section('maint')
    <div class="container text-center">
        <div class="row">
            <div class="text-center">
                <p class="h1">All Products</p>
                <a class="btn btn-primary col-3 " href="{{ route('Products.create') }}" style="width: 100%" id="btn">Add
                    New product</a>
                <div id="success">
                    @if (session()->has('success'))
                        <div class="alert alert-success">
                            {{ session()->get('success') }}
                        </div>
                    @endif
                </div>
            </div>
            <div class="mt-3">
                @if (count($products) > 0)
                    <table class="table ">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">product_Name</th>
                                <th scope="col">description</th>
                                <th scope="col">price </th>
                                <th scope="col"> quantity</th>
                                <th scope="col"> Category</th>
                                <th scope="col"> image</th>
                                <th scope="col"> action</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($products as $product)
                                <tr>
                                    <th scope="row">{{ $product->id }}</th>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ $product->description }}</td>
                                    <td>{{ $product->price }}</td>
                                    <td>{{ $product->quantity }}</td>
                                    <td>{{ $product->CategoryName?->name }}</td>
                                    <td><img src="{{ $product->image_url }}" alt="Product Image" width="100" style="border-radius: 25px;"></td>
                                    <td>
                                        <a href="{{ route("Products.edit",$product->id) }}" class="btn btn-primary ">update</a>
                                        <form action={{ route("Products.destroy",$product->id) }} method='post' class="m-2 delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger  w-100 " style="width:100%" >
                                                delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                @else
                    <h1>we dont have any products yet</h1>
                @endif
            </div>
        </div>
    </div>
    <script>
        setTimeout(() => {
            const alert = document.getElementById('success');
            if (alert) {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            }
        }, 3000);

         document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            if(!confirm('Are you sure you want to delete this product?')) {
                e.preventDefault(); 
            }
        });
    });
    </script>
@endsection
