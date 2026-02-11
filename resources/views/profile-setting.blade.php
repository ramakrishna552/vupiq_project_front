@extends('layouts.user')

@section('content')

<div style="height: 80px; width: 100%; background:#000;"></div>

<section class="faq-hero-wrapper">
    <div class="faq-hero-container d-flex align-items-start justify-content-between">

        <!-- LEFT CONTENT -->
        <div class="faq-content">
            <p class="faq-subtitle">
                Profile Setting
            </p>

            <h1 class="faq-title text-white">
                Manage your personal details.
            </h1>

            <div class="faq-breadcrumb">
                <span>Home</span>
                <span class="mx-2">»</span>
                <span class="active">Profile Setting</span>
            </div>
        </div>

        <!-- RIGHT IMAGE -->
        <div class="faq-image">
            <img src="{{ asset('images/ai-hand.png') }}" alt="AI Hand">
        </div>

    </div>
</section>

<div style="height: 80px; width: 100%; background:#000;"></div>

<section class="profile-section">
    <div class="profile-container">

        <!-- PROFILE IMAGE -->
        <div class="profile-avatar">
            <div class="avatar-wrapper">
                <svg width="64" height="64" viewBox="0 0 24 24" fill="none">
                    <path d="M12 12C14.761 12 17 9.761 17 7C17 4.239 14.761 2 12 2C9.239 2 7 4.239 7 7C7 9.761 9.239 12 12 12Z" fill="#232323" />
                    <path d="M4 22C4 18.134 7.582 15 12 15C16.418 15 20 18.134 20 22" fill="#232323" />
                </svg>

                <span class="edit-icon">
                    ✎
                    <input 
    type="file" 
    id="avatarInput" 
    accept="image/*" 
    style="display:none;"
>

                </span>
            </div>
        </div>

        <!-- FORM -->
        <form class="profile-form">
            <div class="form-grid">

                <div class="form-group">
                    <label>First Name <span>*</span></label>
                    <input type="text" value="Bhargav">
                </div>

                <div class="form-group">
                    <label>Last Name <span>*</span></label>
                    <input type="text" value="Bhema">
                </div>

                <div class="form-group">
                    <label>E-mail Address</label>
                    <input type="email" value="bharagav123@gmail.com">
                </div>

                <div class="form-group">
                    <label>Mobile Number</label>
                    <input type="text" value="7768899845">
                </div>

                <div class="form-group">
                    <label>Address</label>
                    <input type="text" value="201, Sai Sri Homes">
                </div>

                <div class="form-group">
                    <label>State</label>
                    <select class="stateop">
                        <option>Telangana</option>
                        <option>Vizag</option>
                    </select>
                </div>

                <div class="form-group ">
                    <label>Zip Code</label>
                    <input type="text" value="500011">
                </div>

                <div class="form-group">
                    <label>City</label>
                    <input type="text" value="Hyderabad">
                </div>

                <div class="form-group">
                    <label>Country</label>
                    <input type="text" value="India">
                </div>

            </div>

            <button class="submit-btn">Submit</button>
        </form>

    </div>
</section>

<script>
    const editIcon = document.querySelector('.edit-icon');
    const avatarInput = document.getElementById('avatarInput');
    const avatarWrapper = document.querySelector('.avatar-wrapper');

    editIcon.addEventListener('click', () => {
        avatarInput.click();
    });

    avatarInput.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function (e) {

            // Remove existing SVG if present
            const svg = avatarWrapper.querySelector('svg');
            if (svg) svg.remove();

            // Check if image already exists
            let img = avatarWrapper.querySelector('img');
            if (!img) {
                img = document.createElement('img');
                img.style.width = '100%';
                img.style.height = '100%';
                img.style.objectFit = 'cover';
                img.style.borderRadius = '50%';
                avatarWrapper.insertBefore(img, editIcon);
            }

            img.src = e.target.result;
        };

        reader.readAsDataURL(file);
    });
</script>

<div style="height: 80px; width: 100%; background:#000;"></div>


@endsection