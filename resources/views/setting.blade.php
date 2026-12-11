<x-layout title="Setting">
    <div class="container settings-page py-4">
        <x-flash-message />

        <div class="settings-heading">
            <p class="gallery-eyebrow mb-2">YOUR ACCOUNT</p>
            <h1>Settings</h1>
            <p class="mb-0">Manage your profile details and account security.</p>
        </div>

        <x-form action="{{ route('settings.update') }}" method="PUT" enctype="multipart/form-data" class="settings-form">
            <div class="row gx-5">
                <div class="col-lg-8 col-xl-7">
                    <fieldset>
                        <legend>Personal Data</legend>

                        <div class="mb-3">
                            <label class="form-label" for="username">Username</label>
                            <input
                                type="text"
                                name="user[username]"
                                id="username"
                                class="form-control @error('user.username') is-invalid @enderror"
                                value="{{ old('user.username', $user->username) }}"
                            >
                            @error('user.username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="name">Full Name</label>
                            <input
                                type="text"
                                name="user[name]"
                                id="name"
                                class="form-control @error('user.name') is-invalid @enderror"
                                value="{{ old('user.name', $user->name) }}"
                            >
                            @error('user.name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="profile_image">Profile Image</label>
                            <input
                                type="file"
                                name="user[profile_image]"
                                id="profile_image"
                                class="form-control @error('user.profile_image') is-invalid @enderror"
                                accept="image/*"
                            >
                            @error('user.profile_image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <img
                                src="{{ $user->profile_image ? \Illuminate\Support\Facades\Storage::url($user->profile_image) : asset('images/user-default.png') }}"
                                width="150"
                                alt="Profile image preview"
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="city">City</label>
                            <input
                                type="text"
                                name="user[city]"
                                id="city"
                                class="form-control @error('user.city') is-invalid @enderror"
                                value="{{ old('user.city', $user->city) }}"
                            >
                            @error('user.city')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="country">Country</label>
                            <input
                                type="text"
                                name="user[country]"
                                id="country"
                                class="form-control @error('user.country') is-invalid @enderror"
                                value="{{ old('user.country', $user->country) }}"
                            >
                            @error('user.country')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="about_me">About me</label>
                            <textarea
                                name="user[about_me]"
                                id="about_me"
                                rows="3"
                                class="form-control @error('user.about_me') is-invalid @enderror"
                                placeholder="In a few words, tell us about yourself"
                            >{{ old('user.about_me', $user->about_me) }}</textarea>
                            @error('user.about_me')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </fieldset>

                    <fieldset class="mt-3">
                        <legend>Cover Image</legend>
                        <div class="mb-3">
                            <label class="form-label" for="cover_image">Choose a cover image</label>
                            <input
                                type="file"
                                name="user[cover_image]"
                                id="cover_image"
                                class="form-control @error('user.cover_image') is-invalid @enderror"
                                accept="image/*"
                            >
                            @error('user.cover_image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <img
                                src="{{ $user->cover_image ? \Illuminate\Support\Facades\Storage::url($user->cover_image) : 'https://via.placeholder.com/600x250&text=Cover+Image' }}"
                                class="img-fluid"
                                alt="Cover image preview"
                            >
                        </div>
                    </fieldset>

                    <fieldset class="mt-3">
                        <legend>Account</legend>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email address</label>
                            <input
                                type="email"
                                name="account[email]"
                                id="email"
                                class="form-control @error('account.email') is-invalid @enderror"
                                value="{{ old('account.email', $user->email) }}"
                            >
                            @error('account.email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Current Password</label>
                            <input
                                type="password"
                                name="account[password]"
                                id="password"
                                class="form-control @error('account.password') is-invalid @enderror"
                                autocomplete="current-password"
                            >
                            @error('account.password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="new_password" class="form-label">New Password</label>
                            <input
                                type="password"
                                name="account[new_password]"
                                id="new_password"
                                class="form-control @error('account.new_password') is-invalid @enderror"
                                autocomplete="new-password"
                            >
                            @error('account.new_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="new_password_confirmation" class="form-label">New Password confirmation</label>
                            <input
                                type="password"
                                name="account[new_password_confirmation]"
                                id="new_password_confirmation"
                                class="form-control"
                                autocomplete="new-password"
                            >
                        </div>
                    </fieldset>
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-3">Save changes</button>
        </x-form>
    </div>
</x-layout>
