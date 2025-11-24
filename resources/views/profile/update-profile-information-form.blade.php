<x-form-section submit="updateProfileInformation">
    <x-slot name="title">
    </x-slot>
    <x-slot name="description">
    </x-slot>

    <x-slot name="form">
        <!-- Profile Photo -->
        @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
            <div x-data="{photoName: null, photoPreview: null}" class="col-span-6 sm:col-span-4">
                <!-- Profile Photo File Input -->
                <input type="file" id="photo" class="hidden" wire:model.live="photo" x-ref="photo" x-on:change="
                                                        photoName = $refs.photo.files[0].name;
                                                        const reader = new FileReader();
                                                        reader.onload = (e) => {
                                                            photoPreview = e.target.result;
                                                        };
                                                        reader.readAsDataURL($refs.photo.files[0]);
                                                " />

                <x-label for="photo" value="{{ __('Photo') }}" />

                <!-- Current Profile Photo -->
                <div class="mt-2" x-show="! photoPreview">
                    <img src="{{ $this->user->profile_photo_url }}" alt="{{ $this->user->name }}"
                        class="rounded-full h-20 w-20 object-cover">
                </div>

                <!-- New Profile Photo Preview -->
                <div class="mt-2" x-show="photoPreview" style="display: none;">
                    <span class="block rounded-full w-20 h-20 bg-cover bg-no-repeat bg-center"
                        x-bind:style="'background-image: url(\'' + photoPreview + '\');'">
                    </span>
                </div>

                <x-secondary-button class="mt-2 me-2" type="button" x-on:click.prevent="$refs.photo.click()">
                    {{ __('Select A New Photo') }}
                </x-secondary-button>

                @if ($this->user->profile_photo_path)
                    <x-secondary-button type="button" class="mt-2" wire:click="deleteProfilePhoto">
                        {{ __('Remove Photo') }}
                    </x-secondary-button>
                @endif

                <x-input-error for="photo" class="mt-2" />
            </div>
        @endif

        <!-- Name -->
        <div class="row g-3 align-items-center">
            <div class="col-auto w-25 text-center">
                <x-label for="name" class="col-form-label" value="ชื่อผู้ใช้" />
            </div>
            <div class="col-auto w-75 text-center">
                <x-input id="name" type="text" class="form-control" wire:model="state.name" required
                    autocomplete="name" />
                <x-input-error for="name" class="mt-2" />
            </div>
        </div>
        <br>
        <!-- Email -->
        <div class="row g-3 align-items-center">
            <div class="col-auto w-25 text-center">
                <x-label for="email" class="col-form-label" value="อีเมล" />
            </div>
            <div class="col-auto w-75 text-center">
                <x-input id="email" type="email" class="form-control" wire:model="state.email" required
                    autocomplete="username" disabled/>
                <x-input-error for="email" class="mt-2" />
            </div>


            @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::emailVerification()) && !$this->user->hasVerifiedEmail())
                <p class="text-sm mt-2">
                    {{ __('Your email address is unverified.') }}

                    <button type="button"
                        class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                        wire:click.prevent="sendEmailVerification">
                        {{ __('Click here to re-send the verification email.') }}
                    </button>
                </p>

                @if ($this->verificationLinkSent)
                    <p class="mt-2 font-medium text-sm text-green-600">
                        {{ __('A new verification link has been sent to your email address.') }}
                    </p>
                @endif
            @endif
        </div>
    </x-slot>

    <x-slot name="actions" class="text-end">
        <x-button wire:loading.attr="disabled" wire:target="photo" class="btn btn-dark px-5 rounded-5">
            บันทึก
        </x-button>
        <br>
        <x-action-message on="saved" class="px-3 ">
            บันทึกแล้ว
        </x-action-message>
    </x-slot>
</x-form-section>