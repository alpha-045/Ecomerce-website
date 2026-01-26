@extends('pages.Admin.Dash')

@section('maint')
    <div class="container " style="display: flex;flex-direction:column;align-items:center">
        <h1>Client information</h1>
        <div class="card" style="width: 18rem;">
            <div class="card-body">
                <h5 class="card-title">id client :{{$client->id}}</h5>
                <p class="card-text">
                    name:{{$client->name}} <br>
                    email : {{$client->email}} <br>
                    phone:0645032299
                </p>
                <a href="/Users" class="btn btn-primary">comback to page</a>
            </div>
        </div>
    </div>
@endsection
