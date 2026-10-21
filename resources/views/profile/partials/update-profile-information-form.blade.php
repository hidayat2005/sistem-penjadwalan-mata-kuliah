<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            Informasi Profil
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            Perbarui informasi profil dan alamat email akun Anda.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="avatar" value="Foto Profil" />
            <div class="mt-2 flex flex-col gap-4">
                <div class="flex items-center gap-4">
                    @if($user->avatar)
                        <img id="avatarPreview" src="{{ asset('storage/' . $user->avatar) }}?v={{ time() }}" alt="Foto Profil"
                             class="w-20 h-20 rounded-full object-cover border-2 border-blue-100 shadow-sm">
                    @else
                        <div id="avatarPreviewPlaceholder" class="w-20 h-20 rounded-full flex items-center justify-center text-xl font-bold text-white shadow-sm"
                             style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </div>
                        <img id="avatarPreview" src="" alt="Foto Profil"
                             class="w-20 h-20 rounded-full object-cover border-2 border-blue-100 shadow-sm hidden">
                    @endif
                    
                    <div class="flex flex-col gap-2">
                        <div class="flex items-center gap-2">
                            <label for="avatar" class="cursor-pointer px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                                Pilih Foto
                                <input id="avatar" name="avatar" type="file" accept="image/*" class="hidden" 
                                       onchange="const file = this.files[0]; if(file) { const img = document.getElementById('avatarPreview'); const placeholder = document.getElementById('avatarPreviewPlaceholder'); const reader = new FileReader(); reader.onload = function(e) { img.src = e.target.result; img.classList.remove('hidden'); if(placeholder) placeholder.classList.add('hidden'); }; reader.readAsDataURL(file); }">
                            </label>
                            @if($user->avatar)
                                <form method="post" action="{{ route('profile.avatar.delete') }}" class="inline">
                                    @csrf
                                    @method('delete')
                                    <button type="submit" class="px-4 py-2 bg-white border border-red-300 rounded-lg text-sm font-medium text-red-600 hover:bg-red-50 transition-colors" 
                                            onclick="return confirm('Yakin ingin menghapus foto profil?')">
                                        Hapus Foto
                                    </button>
                                </form>
                            @endif
                        </div>
                        <p class="text-[10px] text-gray-400">JPG, PNG atau WebP. Maks 2MB.</p>
                    </div>
                </div>
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
        </div>

        <div>
            <x-input-label for="name" value="Nama" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        Alamat email Anda belum terverifikasi.

                        <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Klik di sini untuk mengirim ulang email verifikasi.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            Tautan verifikasi baru telah dikirim ke alamat email Anda.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>Simpan</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >Tersimpan.</p>
            @endif
        </div>
    </form>
</section>
