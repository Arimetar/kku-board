<x-form-section submit="updatePassword">
    <x-slot name="title">
    </x-slot>

    <x-slot name="description">
    </x-slot>

    <x-slot name="form">
        <div class="row g-3 align-items-center">
            <div class="col-auto w-25 text-center">
                <x-label for="current_password" class="col-form-label" value="รหัสผ่านเก่า" />
            </div>
            <div class="col-auto w-75 text-center">
                <x-input id="current_password" type="password" class="form-control" wire:model="state.current_password"
                    autocomplete="current-password" />
                <x-input-error for="current_password" class="mt-2" />
            </div>
        </div>
        <br>
        <div class="row g-3 align-items-center">
            <div class="col-auto w-25 text-center">
                <x-label for="password" class="col-form-label" value="รหัสผ่านใหม่" />
            </div>
            <div class="col-auto w-75 text-center">
                <x-input id="password" type="password" class="form-control" wire:model="state.password"
                    autocomplete="new-password" />
                <x-input-error for="password" class="mt-2" />
            </div>
        </div>
        <br>
        <div class="row g-3 align-items-center">
            <div class="col-auto w-25 text-center">
                <x-label for="password_confirmation" class="col-form-label" value="ยืนยันรหัสผ่าน" />
            </div>
            <div class="col-auto w-75 text-center">
                <x-input id="password_confirmation" type="password" class="form-control"
                    wire:model="state.password_confirmation" autocomplete="new-password" />
                <x-input-error for="password_confirmation" class="mt-2" />
            </div>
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