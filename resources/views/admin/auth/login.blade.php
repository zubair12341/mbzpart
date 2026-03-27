<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Login — MB Parts Store</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/admin.css'])
    <style>
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body>

    <div style="width:100%;max-width:420px;padding:20px;">

        {{-- Logo --}}
        <div style="text-align:center;margin-bottom:32px;">
            <div style="font-size:1.8rem;font-weight:700;color:#fff;letter-spacing:-.01em;">
                MB<span style="color:#c8960c;">Parts</span>
            </div>
            <div
                style="font-size:12px;color:rgba(255,255,255,.4);margin-top:4px;text-transform:uppercase;letter-spacing:.1em;">
                Admin Panel
            </div>
        </div>

        {{-- Card --}}
        <div style="background:#fff;border-radius:16px;padding:36px 32px;box-shadow:0 20px 60px rgba(0,0,0,.4);">

            <h5 style="font-weight:700;color:#1e293b;margin-bottom:4px;font-size:1.15rem;">Administrator Sign In</h5>
            <p style="font-size:13px;color:#64748b;margin-bottom:24px;">Restricted access. Authorised personnel only.
            </p>

            @if (session('success'))
                <div
                    style="background:#dcfce7;color:#15803d;padding:10px 14px;border-radius:8px;font-size:13px;margin-bottom:16px;">
                    <i class="fa fa-check-circle me-2"></i>{{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div
                    style="background:#fee2e2;color:#b91c1c;padding:10px 14px;border-radius:8px;font-size:13px;margin-bottom:16px;">
                    <i class="fa fa-circle-exclamation me-2"></i>{{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.post') }}">
                @csrf

                <div style="margin-bottom:16px;">
                    <label style="display:block;font-size:12px;font-weight:600;color:#374151;margin-bottom:5px;">
                        Email Address
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        style="width:100%;border:1.5px solid #e2e8f0;border-radius:8px;padding:10px 12px;font-size:14px;color:#1e293b;font-family:inherit;outline:none;transition:border-color .15s;box-sizing:border-box;"
                        placeholder="admin@mbparts.com" required autofocus onfocus="this.style.borderColor='#c8960c'"
                        onblur="this.style.borderColor='#e2e8f0'">
                </div>

                <div style="margin-bottom:20px;">
                    <label style="display:block;font-size:12px;font-weight:600;color:#374151;margin-bottom:5px;">
                        Password
                    </label>
                    <div style="position:relative;">
                        <input type="password" name="password" id="adm-pwd"
                            style="width:100%;border:1.5px solid #e2e8f0;border-radius:8px;padding:10px 40px 10px 12px;font-size:14px;color:#1e293b;font-family:inherit;outline:none;transition:border-color .15s;box-sizing:border-box;"
                            placeholder="••••••••" required onfocus="this.style.borderColor='#c8960c'"
                            onblur="this.style.borderColor='#e2e8f0'">
                        <button type="button" onclick="toggleAdmPwd()"
                            style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#94a3b8;cursor:pointer;padding:0;line-height:1;font-size:14px;">
                            <i class="fa fa-eye" id="adm-pwd-icon"></i>
                        </button>
                    </div>
                </div>

                <div style="display:flex;align-items:center;gap:8px;margin-bottom:20px;">
                    <input type="checkbox" name="remember" id="adm-remember"
                        style="width:15px;height:15px;accent-color:#c8960c;cursor:pointer;">
                    <label for="adm-remember" style="font-size:13px;color:#64748b;cursor:pointer;margin:0;">
                        Keep me signed in
                    </label>
                </div>

                <button type="submit"
                    style="width:100%;background:#1a1a2e;color:#fff;border:none;border-radius:8px;padding:12px;font-size:15px;font-weight:600;font-family:inherit;cursor:pointer;transition:background .15s;"
                    onmouseover="this.style.background='#c8960c'" onmouseout="this.style.background='#1a1a2e'">
                    Sign In <i class="fa fa-arrow-right ms-2"></i>
                </button>
            </form>
        </div>

        <div style="text-align:center;margin-top:20px;">
            <a href="{{ route('home') }}" style="font-size:12px;color:rgba(255,255,255,.4);text-decoration:none;"
                onmouseover="this.style.color='rgba(255,255,255,.7)'"
                onmouseout="this.style.color='rgba(255,255,255,.4)'">
                <i class="fa fa-arrow-left me-1"></i> Back to Store
            </a>
        </div>

    </div>

    <script>
        function toggleAdmPwd() {
            const inp = document.getElementById('adm-pwd');
            const icon = document.getElementById('adm-pwd-icon');
            inp.type = inp.type === 'password' ? 'text' : 'password';
            icon.className = inp.type === 'password' ? 'fa fa-eye' : 'fa fa-eye-slash';
        }
    </script>

</body>

</html>
