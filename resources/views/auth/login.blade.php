@extends('layout')
@section('title', 'เข้าสู่ระบบ')
@section('content')
<!-- @session('status')
    <div class="mb-4 font-medium text-sm text-green-600">
        {{ $value }}
    </div>
@endsession -->

<div class="d-flex justify-content-center ">
    <div class="px-5 py-4 w-50 text-dark-emphasis bg-white rounded-3 " style="margin-top:50px;">
        <div class="container text-center" style="color: #000">
            <h3>เข้าสู่ระบบ</h3>
        </div>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <x-label for="email" value="{{ __('อีเมล') }}" class="form-label" />
                <x-input id="email" class="form-control rounded-5" type="email" name="email" :value="old('email')"
                    required autofocus autocomplete="username" placeholder="อีเมลของคุณ" />
            </div>

            <div class="mt-4">
                <x-label for="password" value="รหัสผ่าน" class="form-label" />
                <x-input id="password" class="form-control rounded-5" type="password" name="password" required
                    autocomplete="current-password" placeholder="รหัสผ่านของคุณ"/>
            </div>

            <!-- <div class="block mt-4">
                    <label for="remember_me" class="flex items-center">
                        <x-checkbox id="remember_me" name="remember" />
                        <span class="ms-2 text-sm text-gray-600">จดจำรหัสผ่านของฉัน</span>
                    </label>
                </div> -->

            <div class="flex items-center justify-end mt-4">
                <!-- @if (Route::has('password.request'))
                        <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                            href="{{ route('password.request') }}">
                            ฉันลืมรหัสผ่าน
                        </a>
                    @endif -->
                <div class="text-center">
                    <x-button class="btn btn-dark w-50 mb-3 rounded-5">
                        เข้าสู่ระบบ
                    </x-button>
                    <br>
                    <small class="mb-3 rounded-5">
                        คุณยังไม่มีบัญชีใช่ไหม? <i><a href="{{ route('register') }}">ลงทะเบียน</a></i>
                    </small>
                    
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
