<section>
    <header>
        <h2 class="text-lg font-medium text-gray-100">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-400">
            {{ __("Update your account's profile information, email address, and profile photo.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        {{-- Profile Photo --}}
        <div>
            <x-input-label for="profile_photo" :value="__('Profile Photo')" />
            <div class="mt-2 flex items-center gap-6">
                {{-- Photo preview --}}
                <div class="shrink-0">
                    <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}"
                         class="w-20 h-20 rounded-full object-cover border-2 border-gray-700"
                         id="profile-photo-preview">
                </div>

                {{-- Upload controls --}}
                <div class="flex-1">
                    <input type="file" name="profile_photo" id="profile_photo" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                           class="block w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-red-600 file:text-white hover:file:bg-red-700 file:cursor-pointer cursor-pointer">
                    <p class="text-xs text-gray-500 mt-1">JPEG, PNG, GIF, or WebP. Max 2MB.</p>
                    <x-input-error class="mt-2" :messages="$errors->get('profile_photo')" />
                </div>
            </div>
        </div>

        {{-- Name --}}
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        {{-- Email --}}
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-300">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm text-gray-400 hover:text-gray-200 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-400">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <button type="button" id="profile-save-btn"
                    class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 focus:ring-offset-gray-900 transition ease-in-out duration-150">
                {{ __('Save') }}
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-400"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>

    {{-- Confirmation modal --}}
    <div id="profile-confirm-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm">
        <div class="bg-gray-900 rounded-2xl border border-gray-800 shadow-2xl max-w-md w-full mx-4 p-6 animate-modal-in">
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-red-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-100 mb-2">Save Profile Changes?</h3>
                <p class="text-gray-400 text-sm">
                    Are you sure you want to save your profile changes? Your name, email, and photo will be updated.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                <button type="button" id="profile-go-back-btn"
                        class="flex-1 px-4 py-3 text-sm font-medium rounded-xl border border-gray-700 text-gray-300 hover:bg-gray-800 transition">
                    Go Back
                </button>
                <button type="button" id="profile-continue-btn"
                        class="flex-1 px-4 py-3 text-sm font-medium rounded-xl bg-red-600 text-white hover:bg-red-700 transition">
                    Continue
                </button>
            </div>
        </div>
    </div>

    <style>
        @keyframes modal-in {
            from { opacity: 0; transform: scale(0.95) translateY(10px); }
            to   { opacity: 1; transform: scale(1) translateY(0); }
        }
        .animate-modal-in {
            animation: modal-in 0.2s ease-out;
        }
    </style>

    <script>
        const profileSaveBtn = document.getElementById('profile-save-btn');
        const profileConfirmModal = document.getElementById('profile-confirm-modal');
        const profileGoBackBtn = document.getElementById('profile-go-back-btn');
        const profileContinueBtn = document.getElementById('profile-continue-btn');
        const profileForm = document.querySelector('form[action="{{ route('profile.update') }}"]');

        // Open confirmation modal on Save click
        profileSaveBtn.addEventListener('click', function() {
            profileConfirmModal.classList.remove('hidden');
            profileConfirmModal.classList.add('flex');
        });

        // Go Back — close the modal
        profileGoBackBtn.addEventListener('click', function() {
            profileConfirmModal.classList.add('hidden');
            profileConfirmModal.classList.remove('flex');
        });

        // Close modal on backdrop click
        profileConfirmModal.addEventListener('click', function(e) {
            if (e.target === profileConfirmModal) {
                profileConfirmModal.classList.add('hidden');
                profileConfirmModal.classList.remove('flex');
            }
        });

        // Continue — submit the form
        profileContinueBtn.addEventListener('click', function() {
            profileContinueBtn.disabled = true;
            profileContinueBtn.innerHTML = '<span class="inline-flex items-center gap-2"><svg class="animate-spin h-4 w-4" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg> Saving...</span>';
            profileForm.submit();
        });
    </script>

    {{-- Live preview on file select --}}
    <script>
        document.getElementById('profile_photo')?.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('profile-photo-preview').src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</section>
