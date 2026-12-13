<section class="content-card profile-form-card">

    <div class="profile-section-heading">
        <div>
            <h2>Profile Picture</h2>
            <p>Choose a picture to represent your account.</p>
        </div>
    </div>

    <div class="profile-avatar-wrap">
        <div class="profile-avatar">

            @if($profile->avatar)
                <img
                    src="{{ asset('storage/' . $profile->avatar) }}"
                    alt="Profile picture"
                    id="profilePhotoPreview"
                >
            @else
                <span id="profileInitial">
                    {{ strtoupper(substr($profile->name, 0, 1)) }}
                </span>

                <img
                    src=""
                    alt="Profile picture preview"
                    id="profilePhotoPreview"
                    hidden
                >
            @endif

        </div>
    </div>

    <form
        action="{{ route('user.profile.avatar.update') }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf

        <div class="form-group">
            <label for="profile_photo">Choose Picture</label>

            <input
                type="file"
                id="profile_photo"
                name="profile_photo"
                accept=".jpg,.jpeg,.png,.webp"
                required
            >

            <span
                class="field-hint selected-file-name"
                id="selectedFileName"
            >
                JPG, PNG, WEBP. Maximum file size: 2 MB.
            </span>

            @error('profile_photo')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                Save Picture
            </button>
        </div>
    </form>

    @if($profile->avatar)
        <div class="profile-remove-picture">
            <form
                action="{{ route('user.profile.avatar.destroy') }}"
                method="POST"
                onsubmit="return confirm('Are you sure you want to remove your profile picture?')"
            >
                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-danger">
                    Remove Picture
                </button>
            </form>
        </div>
    @endif

</section>