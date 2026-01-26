@extends('pages.Admin.Dash')

@section('maint')
    <div class="container text-center">
        <div class="row">
            <p class="h1">All the categories</p>
            <form class="row" action="category/add" method="POST">
                @csrf
                <div class="col-9">
                    <input type="text" class="form-control" name='name' placeholder="new category...">
                   @error('name')
                        <span>{{$message}}</span>
                   @enderror
                </div>
                <button type="submit" class="btn btn-primary col-3">insert</button>
            </form>
            <div class="mt-3">
                <table class="table ">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Category Name</th>
                            <th scope="col">actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($all_category as $category)
                            <tr>
                                <th scope="row">{{ $category->id }}</th>
                                <td>{{ $category->name }}</td>
                                <td class="row">
                                    <a href="{{ '/Category/update/' . $category->id }}" class="btn btn-primary col">Update</a>
                                    <form action={{ '/Category/delete/' . $category->id }} method='post' class="col">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-primary" style="width:100%">
                                            delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
