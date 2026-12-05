
<style>
    .settings-page {
        padding: 25px;
        background: #F8F9F3;
        min-height: 100vh;
        color: #414A24;
    }

    /* Header */
    .settings-header {
        margin-bottom: 25px;
    }

    .settings-header h3 {
        font-size: 27px;
        font-weight: 700;
        color: #414A24;
        margin-bottom: 7px;
    }

    .settings-header p {
        color: #7C8256;
        margin: 0;
    }

    /* Main Layout */
    .settings-layout {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
        align-items: start;
    }

    /* Cards */
    .settings-card {
        background: white;
        border: 1px solid #DDE1C5;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 5px 18px rgba(65, 74, 36, 0.07);
        min-width: 0;
    }

    .settings-card-heading {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-bottom: 20px;
    }

    .settings-icon {
        width: 42px;
        height: 42px;
        background: #E6E8C8;
        color: #414A24;
        border-radius: 12px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .settings-card-heading h5 {
        font-size: 18px;
        font-weight: 700;
        margin: 0 0 4px;
        color: #414A24;
    }

    .settings-card-heading p {
        font-size: 12px;
        color: #888;
        margin: 0;
    }

    /* Admin Profile Heading */
    .profile-heading {
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 20px;
    }

    .profile-heading > div:first-child {
        padding-top: 3px;
    }
    .profile-info {
        text-align: right;
        padding: 0;
        border: none;
        margin: 0;
        flex-shrink: 0;
    }
    .profile-info h4 {
        color: #414A24;
        font-weight: 700;
        font-size: 18px;
        margin-bottom: 4px;
    }
    .profile-info p {
        color: #888;
        margin-bottom: 8px;
        font-size: 12px;
        word-break: break-word;
    }

    .admin-badge {
        display: inline-block;
        background: #E6E8C8;
        color: #414A24;
        padding: 5px 14px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    /* Form */
    .settings-page .form-label {
        color: #414A24;
        font-weight: 600;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .settings-page .form-control {
        border: 1px solid #C5CA98;
        border-radius: 8px;
        height: 40px;
        padding: 8px 11px;
        font-size: 13px;
    }

    .settings-page .form-control:focus {
        border-color: #7C8256;
        box-shadow: 0 0 0 0.2rem rgba(124, 130, 86, 0.15);
    }

    .settings-btn {
        background: #7C8256;
        color: white;
        border: none;
        padding: 9px 18px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 13px;
        transition: 0.3s;
        width: 100%;
    }

    .settings-btn:hover {
        background: #414A24;
        color: white;
    }

    .settings-btn:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }

    .settings-card .mb-3,
    .settings-card .mb-4 {
        margin-bottom: 13px !important;
    }

    /* Password Card */
    .password-card {
        padding: 18px;
    }

    .password-card .settings-card-heading {
        margin-bottom: 15px;
    }

    .password-note {
        background: #F8F9F3;
        border: 1px solid #E6E8C8;
        border-radius: 9px;
        padding: 9px;
        margin-bottom: 14px;
        font-size: 12px;
        color: #7C8256;
    }

    .password-card .form-control {
        height: 38px;
        font-size: 13px;
    }

    .password-card .mb-3,
    .password-card .mb-4 {
        margin-bottom: 12px !important;
    }

    .password-card .settings-btn {
        padding: 8px 16px;
    }

    /* Success Popup */
    .success-popup {
        position: fixed;
        top: 20px;
        left: 50%;
        transform: translateX(-50%);
        background: #DDF1E3;
        color: #245B36;
        border: 1px solid #A8D5B5;
        padding: 12px 18px;
        border-radius: 8px;
        z-index: 99999;
        box-shadow: 0 3px 10px rgba(0,0,0,0.12);
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .success-popup button {
        background: transparent;
        border: none;
        color: #245B36;
        font-size: 22px;
        font-weight: bold;
        cursor: pointer;
        line-height: 1;
    }

    /* Alerts */
    .password-alert {
        position: fixed;
        top: 20px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 9999;
        min-width: 350px;
        text-align: center;
    }

    /* Responsive */
    @media(max-width: 900px) {
        .settings-layout {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 500px) {
        .settings-page {
            padding: 15px;
        }

        .settings-card {
            padding: 16px;
        }

        .profile-heading {
            flex-wrap: wrap;
        }

        .profile-info {
            width: 100%;
            text-align: left;
        }

        .password-alert {
            min-width: auto;
            width: 90%;
        }
    }
</style>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show password-alert" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show password-alert" role="alert">
        <strong>Password Error!</strong>
        <br>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show password-alert" role="alert">
        <strong>Validation Error!</strong>
        <br>
        {{ $errors->first() }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="settings-page">

    <!-- Page Header -->
    <div class="settings-header">
        <h3>
            <i class="bi bi-gear-wide-connected me-2"></i>
            Settings
        </h3>

        <p>Manage your profile information and account security.</p>
    </div>

    <div class="settings-layout">

        <!-- Admin Profile Card -->
        <div class="settings-card">

            <div class="settings-card-heading profile-heading">

                <div>
                    <h5>Admin Profile</h5>
                    <p>Manage your personal information</p>
                </div>

                <div class="profile-info">
                    <h4>{{ $admin->name }}</h4>

                    <p>{{ $admin->email }}</p>

                    <span class="admin-badge">
                        <i class="bi bi-shield-check me-1"></i>
                        Administrator
                    </span>
                </div>

            </div>

            <hr style="border-color: #E6E8C8; opacity: 1; margin: 0 0 20px;">

            <!-- Profile Update Form -->
            <form id="profileForm"
                  action="{{ route('updateAdminProfile') }}"
                  method="POST">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Full Name</label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ $admin->name }}"
                           required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Email Address</label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ $admin->email }}"
                           required>
                </div>

                <button type="submit"
                        class="settings-btn"
                        id="updateProfileBtn">

                    <i class="bi bi-check-circle me-2"></i>
                    Update Profile

                </button>

            </form>
        </div>

        <!-- Change Password Card -->
        <div class="settings-card password-card">

            <div class="settings-card-heading">

                <div class="settings-icon">
                    <i class="bi bi-shield-lock"></i>
                </div>

                <div>
                    <h5>Change Password</h5>
                    <p>Keep your account secure</p>
                </div>

            </div>
            <form action="{{ route('updateAdminPassword') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Current Password</label>

                    <input type="password"
                           name="current_password"
                           class="form-control"
                           placeholder="Enter current password"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">New Password</label>

                    <input type="password"
                           name="new_password"
                           class="form-control"
                           placeholder="Enter new password"
                           required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Confirm New Password</label>

                    <input type="password"
                           name="new_password_confirmation"
                           class="form-control"
                           placeholder="Confirm new password"
                           required>
                </div>

                <button type="submit" class="settings-btn">
                    <i class="bi bi-lock-fill me-2"></i>
                    Update Password
                </button>

            </form>
        </div>

    </div>
</div>

<script>
document.getElementById('profileForm').addEventListener('submit', function(e) {

    e.preventDefault();

    let form = this;
    let button = document.getElementById('updateProfileBtn');

    button.disabled = true;
    button.innerHTML = '<i class="bi bi-arrow-repeat me-2"></i>Updating...';

    fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })

    .then(async response => {

        let data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || 'Profile update failed!');
        }

        return data;
    })
    .then(data => {

        form.querySelector('[name="name"]').value = data.name;
        form.querySelector('[name="email"]').value = data.email;

        // Update profile details without reloading
        document.querySelector('.profile-info h4').textContent = data.name;
        document.querySelector('.profile-info p').textContent = data.email;

        let oldPopup = document.getElementById('successPopup');

        if (oldPopup) {
            oldPopup.remove();
        }

        let popup = document.createElement('div');
        popup.id = 'successPopup';
        popup.className = 'success-popup';

        let message = document.createElement('span');

        message.innerHTML = '<i class="bi bi-check-circle-fill me-2"></i>';
        message.appendChild(document.createTextNode(data.message));

        let closeButton = document.createElement('button');

        closeButton.type = 'button';
        closeButton.innerHTML = '&times;';
        closeButton.setAttribute('aria-label', 'Close');

        popup.appendChild(message);
        popup.appendChild(closeButton);

        document.body.appendChild(popup);

        closeButton.addEventListener('click', function() {
            popup.remove();
        });
        setTimeout(function() {
            popup.remove();
        }, 3000);
    })
    .catch(error => {
        alert(error.message);
    })
    .finally(() => {

        button.disabled = false;
        button.innerHTML = '<i class="bi bi-check-circle me-2"></i>Update Profile';
    });
});
</script>
