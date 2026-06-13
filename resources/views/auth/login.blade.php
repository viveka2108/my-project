<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Austro Carbon ERP Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/erp.css') }}">
</head>

<body>
    <div class="login-shell">
        <section class="login-visual">
            <div class="login-visual-orb login-visual-orb-top"></div>
            <div class="login-visual-orb login-visual-orb-bottom"></div>
            <div class="login-visual-grid"></div>
            <img
                id="loginVisualImage"
                class="login-visual-image"
                src="{{ asset('images/supervisor_bg_1779453250624.png') }}"
                alt="Austro Carbon ERP login visual">
            <div class="login-visual-frame"></div>
            <div class="login-visual-copy">
                <div class="login-visual-tag">Austro Carbon Private Limited</div>
                <h1>Plant operations in one focused workspace.</h1>
                <p>Track GRN, kiln, chemist, destone and dispatch roles through one secure ERP entry point.</p>
            </div>
        </section>

        <section class="login-panel">
            <div class="login-panel-aura"></div>
            <div class="login-card">
                <div class="login-brand-row">
                    <div class="login-logo-cluster">
                        <div class="login-logo-card">
                            <img src="{{ asset('images/image.png') }}" alt="Austro Carbon Logo" class="login-logo-main">
                        </div>
                        <div>
                            <div class="login-brand-name">Austro Carbon ERP</div>
                            <div class="login-brand-sub">Secure production access</div>
                        </div>
                    </div>
                </div>

                <div class="login-card-head">
                    <h5 class="login-title-main">Sign in to the plant workspace</h5>

                </div>

                <form action="{{ route('login.post') }}" method="POST" class="login-form" autocomplete="off">
                    @csrf
                    @if($errors->any())
                    <div style="grid-column:1 / -1;background:#fee2e2;border:1px solid #fecaca;color:#991b1b;border-radius:8px;padding:10px 12px;font-size:0.8rem;font-weight:700;">
                        {{ $errors->first() }}
                    </div>
                    @endif
                    <div class="login-form-grid">
                        <div class="login-field" style="margin-bottom: 12px;">
                            <label class="eyebrow">Email</label>
                            <input type="text" name="username" id="usernameInput" value="{{ old('username') }}" placeholder="Enter your email" required autocomplete="off">
                        </div>
                        <div class="login-field" style="margin-bottom: 8px;">
                            <label class="eyebrow">Password</label>
                            <div style="position: relative; display: flex; align-items: center;">
                                <input type="password" id="passwordInput" name="password" placeholder="Enter your password" required autocomplete="new-password" style="padding-right: 40px; margin-top: 8px;">
                                <i class="fa-regular fa-eye" id="togglePassword" style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); margin-top: 4px; color: #94a3b8; cursor: pointer;"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; margin-top: 8px; font-size: 0.85rem; font-weight: 600;">
                        <label style="display: flex; align-items: center; gap: 8px; color: var(--muted); cursor: pointer;">
                            <input type="checkbox" name="remember" style="width: 16px; height: 16px; min-height: auto; margin: 0; accent-color: var(--green);">
                            <span>Remember me</span>
                        </label>
                        <a href="#" style="color: var(--green); text-decoration: none;">Forgot password?</a>
                    </div>

                    <button class="btn login-submit" type="submit">Login Into The ERP</button>
                    
                    <div style="margin-top: 24px; font-size: 0.7rem; font-weight: 600; color: var(--muted); text-align: center; display: flex; align-items: center; justify-content: center; gap: 6px;">
                        <i class="fa-solid fa-lock" style="color: var(--green);"></i>
                        Your data is protected with enterprise-grade security.
                    </div>
                </form>
            </div>
        </section>
    </div>

    <script>
        // Toggle Password Visibility
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('passwordInput');

        if (togglePassword && passwordInput) {
            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
            });
        }

        const roleImages = {
            'supervisor': "{{ asset('images/supervisor_bg_1779453250624.png') }}",
            'destone': "{{ asset('images/destone_bg_1779453432778.png') }}",
            'chemist': "{{ asset('images/chemist_bg_1779453403282.png') }}",
            'default': "{{ asset('images/supervisor_bg_1779453250624.png') }}"
        };

        function changeBg(url) {
            const image = document.getElementById('loginVisualImage');
            if (image && image.src !== url && image.src !== window.location.origin + url) {
                image.classList.remove('is-animating');
                void image.offsetWidth;
                image.src = url;
                image.classList.add('is-animating');
            }
        }

        const usernameInput = document.getElementById('usernameInput');
        let checkTimeout;

        if (usernameInput) {
            usernameInput.addEventListener('input', function() {
                clearTimeout(checkTimeout);
                checkTimeout = setTimeout(() => {
                    const val = this.value.trim();
                    if (val.length > 2) {
                        fetch('{{ route("login.checkRole") }}?username=' + encodeURIComponent(val))
                            .then(res => res.json())
                            .then(data => {
                                if (data.role) {
                                    let match = 'default';
                                    if (data.role.includes('admin') || data.role.includes('supervisor')) match = 'supervisor';
                                    else if (data.role.includes('destone')) match = 'destone';
                                    else if (data.role.includes('chemist') || data.role.includes('lab')) match = 'chemist';

                                    changeBg(roleImages[match] || roleImages['default']);
                                }
                            })
                            .catch(err => console.error(err));
                    }
                }, 500);
            });
        }
    </script>
</body>

</html>