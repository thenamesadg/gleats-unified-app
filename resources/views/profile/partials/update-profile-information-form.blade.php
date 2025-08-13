<section>
    <h3>{{ __('Profile Information') }}</h3>
    <p class="text-muted">
        {{ __("Update your account's profile information and contact details.") }}
    </p>
    <form method="post" action="{{ route('profile.update') }}" class="mt-4">
        @csrf
        @method('patch')
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="name" class="form-label">{{ __('Name') }}</label>
                <input id="name" name="name" type="text" class="form-control" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
            </div>
            <div class="col-md-6 mb-3">
                <label for="email" class="form-label">{{ __('Email') }}</label>
                <input id="email" name="email" type="email" class="form-control" value="{{ old('email', $user->email) }}" required autocomplete="username">
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="phone" class="form-label">{{ __('Phone') }}</label>
                <input id="phone" name="phone" type="tel" class="form-control" value="{{ old('phone', $user->phone) }}">
            </div>
            <div class="col-md-6 mb-3">
                <label for="mobile" class="form-label">{{ __('Mobile') }}</label>
                <input id="mobile" name="mobile" type="tel" class="form-control" value="{{ old('mobile', $user->mobile) }}">
            </div>
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">{{ __('Address') }}</label>
            <textarea id="address" name="address" class="form-control" rows="3">{{ old('address', $user->address) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="role" class="form-label">{{ __('Role') }}</label>
            <input id="role" type="text" class="form-control" value="{{ $user->role }}" readonly disabled>
        </div>

        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <div class="mb-3">
                <p class="text-muted">
                    {{ __('Your email address is unverified.') }}
                    <button form="send-verification" class="btn btn-link p-0 m-0 align-baseline">{{ __('Click here to re-send the verification email.') }}</button>
                </p>
                @if (session('status') === 'verification-link-sent')
                    <p class="mt-2 text-success">
                        {{ __('A new verification link has been sent to your email address.') }}
                    </p>
                @endif
            </div>
        @endif

        <button type="submit" class="btn btn-primary">{{ __('Save Changes') }}</button>
       
        @if (session('status') === 'profile-updated')
            <div class="alert alert-success mt-3" role="alert">
                {{ __('Profile updated successfully.') }}
            </div>
        @endif
    </form>
   
    <form id="send-verification" method="post" action="{{ route('verification.send') }}" class="d-none">
        @csrf
    </form>
</section>