@extends('pages.Admin.Dash')

@section('maint')
    <div class="container text-center">
        <div class="row">
            <p class="h1">All the Clients</p>
            <form class="row">
                <div class="col-9">
                    <input class="form-control" list="datalistOptions" id="exampleDataList" placeholder="Type to search...">
                    <datalist id="datalistOptions">
                        @foreach ($clients as $item)
                            <option value="{{$item->email}}">             
                        @endforeach         
                    </datalist>
                </div>
                <button type="submit" class="btn btn-primary col-3">Search</button>
            </form>
            <div class="mt-3">
                <table class="table ">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">fullName</th>
                            <th scope="col">Email</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($clients as $client)
                            <tr>
                                <th scope="row">{{ $client->id }}</th>
                                <td>{{ $client->name }}</td>
                                <td>{{ $client->email }}</td>

                                <td class="row">
                                    <a href="{{ '/User/show/' . $client->id }}" class="btn btn-primary col">show</a>
                                    <form action={{ '/User/delete/' . $client->id }} method='post' class="col">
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
