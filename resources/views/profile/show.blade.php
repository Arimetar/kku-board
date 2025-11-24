@extends('layout')
@section('title', 'จัดการบัญชี')
@section('content')
<div class="p-5 w-75 container text-dark-emphasis bg-white rounded-3" style="margin-top:130px; margin-bottom:50px">
    <x-slot name="header">
    </x-slot>

    <div class="container" style="color: #000">
        <h3>จัดการบัญชี</h3>
    </div>
    <br>
    <div>
        <div class="">
            <div class="col">
                <div class="card">
                    @if (Laravel\Fortify\Features::canUpdateProfileInformation())
                        @livewire('profile.update-profile-information-form')
                    @endif
                </div>
            </div>
            <br>
            <div class="col">
                <div class="card">
                    @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::updatePasswords()))
                        <div>
                            @livewire('profile.update-password-form')
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>