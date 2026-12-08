@extends('layouts.app')

@section('content')
    @include('default')

    <div class="container-sm my-3">
        <p>Nama  : {{ Auth::user()->name }}</p>
        <p>Email : {{ Auth::user()->email }}</p>
    </div>
@endsection
