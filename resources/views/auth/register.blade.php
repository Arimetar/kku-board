@extends('layout')
@section('title', 'ลงทะเบียน')
@section('content')
<div class="d-flex justify-content-center">
    <div class="px-5 py-4 w-50 text-dark-emphasis bg-white rounded-3" style="margin-top:150px;">
        <div class="container text-center" style="color: #000">
            <h3>ลงทะเบียน</h3>
        </div>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div  class="mb-3">
                <x-label for="name" value="ชื่อผู้ใช้" class="form-label"/>
                <x-input id="name" class="form-control rounded-5" type="text" name="name" :value="old('name')" required
                    autofocus autocomplete="name" placeholder="ชื่อผู้ใช้ของคุณ"/>
            </div>

            <div class="mt-4">
                <x-label for="email" value="อีเมล" class="form-label" />
                <x-input id="email" class="form-control rounded-5" type="email" name="email" :value="old('email')" required
                    autocomplete="username" placeholder="อีเมลของคุณ"/>
            </div>

            <div class="mt-4">
                <x-label for="password" value="รหัสผ่าน" class="form-label"/>
                <x-input id="password" class="form-control rounded-5" type="password" name="password" required
                    autocomplete="new-password" placeholder="รหัสผ่านของคุณ"/>
            </div>

            <div class="mt-4">
                <x-label for="password_confirmation" value="ยืนยันรหัสผ่าน" class="form-label"/>
                <x-input id="password_confirmation" class="form-control rounded-5" type="password"
                    name="password_confirmation" required autocomplete="new-password" placeholder="ยืนยันรหัสผ่านของคุณ"/>
            </div>

            <!-- @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                        <div class="mt-4">
                            <x-label for="terms">
                                <div class="flex items-center">
                                    <x-checkbox name="terms" id="terms" required />

                                    <div class="ms-2">
                                        {!! __('I agree to the :terms_of_service and :privacy_policy', [
                    'terms_of_service' => '<a target="_blank" href="' . route('terms.show') . '" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">' . __('Terms of Service') . '</a>',
                    'privacy_policy' => '<a target="_blank" href="' . route('policy.show') . '" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">' . __('Privacy Policy') . '</a>',
                ]) !!}
                                    </div>
                                </div>
                            </x-label>
                        </div>
            @endif -->

            <div class="flex items-center justify-end mt-4">
                <!-- <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                    href="{{ route('login') }}">
                    ฉันลงทะเทียนแล้ว
                </a> -->
                

                <div class="text-center">
                    <x-button class="btn btn-dark w-50 mb-3 rounded-5">
                        ลงทะเบียน
                    </x-button>
                    <br>
                    <small class="mb-3">
                        คุณมีบัญชีแล้วใช่ไหม? <i><a href="{{ route('login') }}">เข้าสู่ระบบ</a></i>
                    </small>
                </div>
            </div>
        </form>
    </div>
</div>