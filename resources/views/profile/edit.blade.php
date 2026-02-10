<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Left Column: Profile Card -->
                <div class="md:col-span-1">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg text-center p-6">
                        <div class="mx-auto h-24 w-24 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-3xl border-4 border-indigo-50 mb-4">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">{{ $user->name }}</h3>
                        <p class="text-sm text-gray-500 mb-4">{{ $user->email }}</p>
                        
                        <div class="border-t border-gray-100 pt-4 text-left">
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Role</p>
                            <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs font-bold">{{ $user->role ?? 'User' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Forms -->
                <div class="md:col-span-2 space-y-6">
                    <!-- Edit Profile Info -->
                    <div class="bg-white p-4 sm:p-8 shadow sm:rounded-lg">
                        <h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Informasi Pribadi</h3>
                        @include('profile.partials.update-profile-information-form')
                    </div>

                    <!-- Change Password (Collapsible or just a Card) -->
                    <div x-data="{ open: false }" class="bg-white shadow sm:rounded-lg overflow-hidden">
                         <div class="p-6 cursor-pointer hover:bg-gray-50 flex justify-between items-center" @click="open = !open">
                            <h3 class="text-lg font-medium text-gray-900">Keamanan Akun</h3>
                            <button class="text-indigo-600 text-sm font-semibold hover:underline bg-white px-3 py-1 rounded border border-indigo-200">
                                Ubah Password
                            </button>
                         </div>
                         
                         <div x-show="open" x-transition class="border-t border-gray-100 p-6 bg-gray-50">
                            @include('profile.partials.update-password-form')
                         </div>
                    </div>

                    <!-- Delete Account (Subtle) -->
                    <!-- <div class="bg-white p-4 sm:p-8 shadow sm:rounded-lg">
                         @include('profile.partials.delete-user-form')
                    </div> -->
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
