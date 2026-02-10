<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 hidden">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            Berikut adalah informasi akun Anda. Untuk perubahan data, silakan hubungi administrator.
        </p>
    </header>

    <div class="mt-6 space-y-6">
        <div>
            <x-input-label for="name" :value="__('Nama Lengkap')" />
            <div class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-gray-100 rounded-md text-gray-700 shadow-sm sm:text-sm">
                {{ $user->name }}
            </div>
        </div>

        <div>
            <x-input-label for="email" :value="__('Alamat Email')" />
            <div class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-gray-100 rounded-md text-gray-700 shadow-sm sm:text-sm">
                {{ $user->email }}
            </div>
            
            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2">
                    <p class="text-sm text-red-600 italic">
                        {{ __('Email belum terverifikasi.') }}
                    </p>
                </div>
            @endif
        </div>
    </div>
</section>
