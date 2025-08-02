@extends('xeaser.index')
<link rel="stylesheet" href="{{ asset('/style/auth.css') }}">
@section('content')
    <form class="app_auth_form" method="POST" action="{{ route('register')}}" >
        @csrf
        <div class="form_line"><label style="margin-right: 45">Name</label><span  class="symbol">➤</span> <input type="text" name="name"></div>

        <div class="form_line"><label style="margin-right: 37">Email</label><span  class="symbol">➤</span> <input type="email" name="email"></div>

        <div class="form_line"><label>Password</label> <span class="symbol">➤</span><input type="password" name="password"></div>



        <div><button type="submit">Register</button></div>
    @endsection
