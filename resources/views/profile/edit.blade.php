<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="font-bold text-xl text-green-900">
                Profil Kasir
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Kelola informasi akun QILMA COFFEE.
            </p>
        </div>
    </x-slot>

    <div class="py-10" style="background:#f7f6f1; min-height:85vh;">

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- HEADER PROFIL -->
            <div class="bg-white rounded-2xl shadow-sm p-6 mb-6">

                <div class="flex items-center gap-5">

                    <div class="w-20 h-20 rounded-full flex items-center justify-center text-4xl"
                         style="background:#e8e1d0;">
                        ☕
                    </div>

                    <div>
                        <h1 class="text-2xl font-bold text-green-900">
                            {{ auth()->user()->name }}
                        </h1>

                        <p class="text-gray-500 mt-1">
                            {{ auth()->user()->email }}
                        </p>

                        <span class="inline-block mt-2 px-4 py-1 rounded-full text-sm font-semibold"
                              style="background:#e2f3e6; color:#183d2b;">
                            {{ ucfirst(auth()->user()->role) }}
                        </span>
                    </div>

                </div>

            </div>

            <!-- INFORMASI AKUN -->
            <div class="bg-white rounded-2xl shadow-sm p-6 mb-6">

                <div class="mb-5">
                    <h3 class="text-lg font-bold text-green-900">
                        Informasi Akun
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Perbarui nama dan alamat email akun kamu.
                    </p>
                </div>

                <div class="max-w-2xl">
                    @include('profile.partials.update-profile-information-form')
                </div>

            </div>

            <!-- GANTI PASSWORD -->
            <div class="bg-white rounded-2xl shadow-sm p-6 mb-6">

                <div class="mb-5">
                    <h3 class="text-lg font-bold text-green-900">
                        Keamanan Akun
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Ganti password untuk menjaga keamanan akun.
                    </p>
                </div>

                <div class="max-w-2xl">
                    @include('profile.partials.update-password-form')
                </div>

            </div>

            <!-- INFORMASI ROLE -->
            <div class="rounded-2xl p-6"
                 style="background:#183d2b; color:white;">

                <h3 class="font-bold text-lg mb-2">
                    ☕ QILMA COFFEE
                </h3>

                <p class="text-sm" style="color:#e0e8e1;">
                    Akun ini digunakan untuk mengelola transaksi dan
                    pelayanan pelanggan QILMA COFFEE.
                </p>

                <p class="text-xs mt-4" style="color:#c9d5cb;">
                    Fresh Coffee Everyday
                </p>

            </div>

        </div>

    </div>

</x-app-layout>