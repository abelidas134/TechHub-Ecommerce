<?php
require_once __DIR__ . '/config.php';

$error = $_SESSION['client_login_error'] ?? '';
$identity = $_SESSION['client_login_identity'] ?? '';
unset($_SESSION['client_login_error'], $_SESSION['client_login_identity']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identity = trim($_POST['identity'] ?? '');
    $password = $_POST['password'] ?? '';

    try {
        $stmt = $pdo->prepare("
            SELECT id, fullname, username, email, password, role
            FROM users
            WHERE email = ? OR username = ?
            LIMIT 1
        ");

        $stmt->execute([$identity, $identity]);
        $account = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($account && password_verify($password, $account['password'])) {

            if (strtolower((string)$account['role']) === 'admin') {
                $error = 'This is an administrator account. Please use the Admin Portal.';
            } else {
                session_regenerate_id(true);

                $_SESSION['user_id'] = (int)$account['id'];
                $_SESSION['fullname'] = $account['fullname'];
                $_SESSION['role'] = $account['role'];

                header('Location: ../overclock(UI)/client/index.php');
                exit;
            }

        } else {
            $error = 'Invalid email/username or password.';
        }

    } catch (Throwable $e) {
        error_log('Client login error: ' . $e->getMessage());
        $error = 'Unable to sign in right now. Please check the database connection.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $error !== '') {
    $_SESSION['client_login_error'] = $error;
    $_SESSION['client_login_identity'] = $identity;
    header('Location: login.php');
    exit;
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Sign In | Overclock</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="../overclock(UI)/assets/css/theme.css" rel="stylesheet">

    <style>

        body.login-page {
            min-height: 100vh;
            min-height: 100svh;
            margin: 0;
            background: #ffffff;
            font-family: Inter, "Segoe UI", system-ui, sans-serif;
            color: #0F172A;
        }

        .login-layout {
            min-height: 100vh;
            min-height: 100svh;
            display: grid;
            grid-template-columns: 1.05fr .95fr;
            overflow: hidden;
        }


        .login-visual {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: clamp(2rem, 5vw, 4.5rem);
            color: #ffffff;

            background:
                radial-gradient(circle at 15% 15%, rgba(0,102,255,.35), transparent 35%),
                radial-gradient(circle at 85% 80%, rgba(77,163,255,.20), transparent 35%),
                linear-gradient(145deg, #071426, #0A192F 55%, #102B52);
        }

        .login-visual::before {
            content: "";
            position: absolute;
            z-index: -1;
            width: 420px;
            height: 420px;
            right: -180px;
            top: 15%;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
            box-shadow:
                0 0 0 35px rgba(255,255,255,.025),
                0 0 0 75px rgba(255,255,255,.018);
        }

        .login-visual::after {
            content: "";
            position: absolute;
            z-index: -1;
            width: 300px;
            height: 300px;
            left: -120px;
            bottom: -100px;
            background: rgba(0,102,255,.2);
            filter: blur(75px);
            border-radius: 50%;
        }


        .login-brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            color: #ffffff;
            font-size: 1.05rem;
            font-weight: 800;
            letter-spacing: .15em;
        }

        .login-brand-icon {
            display: grid;
            place-items: center;
            width: 42px;
            height: 42px;
            border-radius: 12px;
            color: #ffffff;
            background: linear-gradient(135deg, #0066FF, #4DA3FF);
            box-shadow: 0 8px 25px rgba(0,102,255,.35);
            font-size: 1.1rem;
        }

        .login-panel-logo {
            display: block;
            width: 220px;
            max-width: 80%;
            height: auto;
            flex-shrink: 0;
        }


        .login-visual-content {
            max-width: 550px;
            padding: 4rem 0;
            animation: loginSlideIn .8s ease both;
        }

        .login-eyebrow {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #80B7FF;
            font-size: .72rem;
            font-weight: 800;
            letter-spacing: .16em;
            text-transform: uppercase;
            margin-bottom: 1.3rem;
        }

        .login-eyebrow::before {
            content: "";
            width: 25px;
            height: 2px;
            background: #4DA3FF;
        }

        .login-visual-content h1 {
            color: #ffffff;
            font-size: clamp(2.3rem, 4vw, 3.7rem);
            font-weight: 800;
            letter-spacing: -.045em;
            line-height: 1.08;
            margin-bottom: 1.3rem;
        }

        .login-visual-content h1 span {
            color: #4DA3FF;
        }

        .login-visual-content > p {
            max-width: 430px;
            color: #B8C7DC;
            font-size: .95rem;
            line-height: 1.8;
        }


        .login-features {
            display: grid;
            gap: 1rem;
            margin-top: 2.2rem;
        }

        .login-feature {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #DCE8F8;
            font-size: .85rem;
        }

        .login-feature i {
            display: grid;
            place-items: center;
            width: 38px;
            height: 38px;
            flex: none;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 11px;
            background: rgba(255,255,255,.07);
            color: #80B7FF;
        }

        .login-footer {
            color: #8198B8;
            font-size: .75rem;
        }


        .login-form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 0;
            padding: clamp(1.5rem, 5vw, 4rem);
            background:
                radial-gradient(circle at 100% 0%, rgba(0,102,255,.045), transparent 30%),
                #ffffff;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            animation: loginFadeIn .8s .1s ease both;
        }

        .login-heading {
            color: #0A192F;
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -.045em;
            margin-bottom: .55rem;
        }

        .login-subtitle {
            color: #718096;
            font-size: .9rem;
            line-height: 1.7;
            margin-bottom: 2rem;
        }


        .login-card .form-label {
            display: block;
            color: #26364D;
            font-size: .8rem;
            font-weight: 700;
            margin-bottom: .5rem;
        }

        .login-card .form-control {
            width: 100%;
            min-height: 50px;
            padding: .75rem .9rem;
            color: #0F172A;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            font-size: .88rem;
            transition: .2s ease;
        }

        .login-card .form-control::placeholder {
            color: #A0AEC0;
        }

        .login-card .form-control:hover {
            border-color: #BBD4FF;
        }

        .login-card .form-control:focus {
            background: #ffffff;
            border-color: #0066FF;
            box-shadow: 0 0 0 4px rgba(0,102,255,.10);
            outline: none;
        }

        .login-field {
            margin-bottom: 1.25rem;
        }


        .login-password-wrap {
            position: relative;
        }

        .login-password-wrap .form-control {
            padding-right: 3.2rem;
        }

        .login-password-toggle {
            position: absolute;
            top: 50%;
            right: 12px;
            transform: translateY(-50%);
            display: grid;
            place-items: center;
            width: 32px;
            height: 32px;
            border: none;
            background: transparent;
            color: #8291A6;
            cursor: pointer;
            transition: color .2s ease;
        }

        .login-password-toggle:hover {
            color: #0066FF;
        }


        .forgot-password-link {
            display: flex;
            justify-content: flex-end;
            margin-top: -.3rem;
            margin-bottom: 1.3rem;
        }

        .forgot-password-link a {
            color: #0066FF;
            font-size: .8rem;
            font-weight: 700;
            text-decoration: none;
        }

        .forgot-password-link a:hover {
            color: #0052CC;
            text-decoration: underline;
        }


        .login-submit {
            width: 100%;
            min-height: 51px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(110deg, #0059E8, #1683FF);
            color: #ffffff;
            font-size: .9rem;
            font-weight: 700;
            letter-spacing: .02em;
            box-shadow: 0 8px 20px rgba(0,102,255,.20);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .login-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 26px rgba(0,102,255,.28);
        }

        .login-submit:active {
            transform: scale(.99);
        }


        .login-register {
            color: #718096;
            font-size: .83rem;
            text-align: center;
            margin-top: 1.7rem;
        }

        .login-register a,
        .login-admin-link a {
            color: #0066FF;
            font-weight: 700;
            text-decoration: none;
        }

        .login-register a:hover,
        .login-admin-link a:hover {
            text-decoration: underline;
        }

        .login-admin-link {
            color: #94A3B8;
            font-size: .78rem;
            text-align: center;
            margin-top: 1rem;
        }


        .login-card .alert {
            border: 0;
            border-radius: 10px;
            font-size: .83rem;
            line-height: 1.6;
        }


        @keyframes loginFadeIn {
            from {
                opacity: 0;
                transform: translateY(16px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes loginSlideIn {
            from {
                opacity: 0;
                transform: translateX(-18px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }


        @media (max-width: 991px) {
            .login-layout {
                grid-template-columns: 1fr;
            }

            .login-visual {
                display: none;
            }

            .login-form-panel {
                min-height: 100vh;
                min-height: 100svh;
                padding: 2rem 1.25rem;
            }

            .login-card {
                max-width: 440px;
            }
        }

        @media (max-width: 480px) {
            .login-form-panel {
                padding: 1.5rem 1.1rem;
            }

            .login-heading {
                font-size: 1.8rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .login-card,
            .login-visual-content {
                animation: none !important;
            }

            .login-card *,
            .login-visual * {
                transition: none !important;
            }
        }



body.login-page {
    position: relative;
    isolation: isolate;
    overflow-x: hidden;
    color: #eaf2ff;
    background: #080e1c !important;
}

body.login-page::before {
    content: "";
    position: fixed;
    inset: -25%;
    z-index: -1;
    pointer-events: none;

    background:
        radial-gradient(
            ellipse at 15% 20%,
            rgba(37, 99, 235, .35),
            transparent 42%
        ),
        radial-gradient(
            ellipse at 85% 75%,
            rgba(14, 116, 224, .28),
            transparent 45%
        ),
        radial-gradient(
            ellipse at 50% 50%,
            rgba(30, 64, 175, .20),
            transparent 55%
        ),
        linear-gradient(
            135deg,
            #080e1c,
            #101d36 50%,
            #080e1c
        );

    background-size: 160% 160%;
    animation: loginAmbient 22s ease-in-out infinite alternate;
}

@keyframes loginAmbient {
    0% {
        background-position: 0% 0%;
    }

    50% {
        background-position: 100% 50%;
    }

    100% {
        background-position: 40% 100%;
    }
}

.login-layout {
    position: relative;
    min-height: 100vh;
    min-height: 100svh;
    background: transparent !important;
}


.login-visual {
    background:
        radial-gradient(
            circle at 15% 15%,
            rgba(37, 99, 235, .30),
            transparent 38%
        ),
        radial-gradient(
            circle at 85% 85%,
            rgba(56, 189, 248, .16),
            transparent 38%
        ),
        linear-gradient(
            145deg,
            rgba(7, 20, 42, .90),
            rgba(10, 25, 48, .76)
        ) !important;

    border-right: 1px solid rgba(125, 180, 255, .15);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
}

.login-visual::before {
    border-color: rgba(125, 180, 255, .17);
}

.login-visual::after {
    background: rgba(37, 99, 235, .25);
}

.login-brand {
    color: #ffffff;
}

.login-brand-icon {
    border: 1px solid rgba(147, 197, 253, .35);
    box-shadow:
        0 0 20px rgba(37, 99, 235, .30),
        0 8px 25px rgba(0, 102, 255, .25);
}

.login-visual-content h1 {
    text-shadow: 0 5px 25px rgba(0, 0, 0, .20);
}

.login-visual-content h1 span {
    color: #60a5fa;
}

.login-eyebrow {
    color: #93c5fd;
}

.login-feature i {
    background: rgba(59, 130, 246, .10);
    border-color: rgba(96, 165, 250, .25);
    box-shadow: inset 0 0 15px rgba(59, 130, 246, .06);
}


.login-form-panel {
    position: relative;
    background: transparent !important;
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
}

.login-form-content {
    display: flex;
    width: 100%;
    max-width: 420px;
    flex-direction: column;
    align-items: center;
    gap: 24px;
}

.login-card {
    position: relative;
    padding: clamp(26px, 4vw, 42px);

    background: rgba(13, 27, 49, .67) !important;
    border: 1px solid rgba(125, 180, 255, .24);
    border-radius: 24px;

    backdrop-filter: blur(24px);
    -webkit-backdrop-filter: blur(24px);

    box-shadow:
        0 25px 70px rgba(0, 0, 0, .32),
        0 0 35px rgba(37, 99, 235, .08),
        inset 0 1px 0 rgba(255, 255, 255, .08);

    transition:
        border-color .35s ease,
        box-shadow .35s ease;
}

.login-card:hover {
    border-color: rgba(96, 165, 250, .38);

    box-shadow:
        0 28px 75px rgba(0, 0, 0, .36),
        0 0 35px rgba(37, 99, 235, .12),
        inset 0 1px 0 rgba(255, 255, 255, .09);
}

.login-heading {
    color: #f1f6ff !important;
    font-size: clamp(1.8rem, 3vw, 2.15rem);
    text-shadow: 0 3px 20px rgba(59, 130, 246, .13);
}

.login-subtitle {
    color: #a9bad3 !important;
}


.login-card .form-label {
    color: #dce8fa !important;
}

.login-card .form-control {
    color: #f1f6ff !important;
    background: rgba(5, 16, 34, .72) !important;

    border: 1px solid rgba(125, 180, 255, .23) !important;
    border-radius: 12px !important;

    box-shadow:
        inset 0 2px 8px rgba(0, 0, 0, .12);

    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);

    transition:
        border-color .3s ease,
        background .3s ease,
        box-shadow .3s ease;
}

.login-card .form-control::placeholder {
    color: rgba(190, 205, 225, .48) !important;
}

.login-card .form-control:hover {
    background: rgba(10, 26, 49, .82) !important;
    border-color: rgba(96, 165, 250, .42) !important;
}

.login-card .form-control:focus {
    color: #ffffff !important;
    background: rgba(12, 30, 56, .95) !important;

    border-color: #60a5fa !important;

    box-shadow:
        0 0 0 3px rgba(59, 130, 246, .13),
        0 0 20px rgba(59, 130, 246, .16),
        inset 0 2px 8px rgba(0, 0, 0, .12) !important;
}

.login-card .form-control:-webkit-autofill,
.login-card .form-control:-webkit-autofill:hover,
.login-card .form-control:-webkit-autofill:focus {
    -webkit-text-fill-color: #f1f6ff !important;
    -webkit-box-shadow: 0 0 0 1000px #101e36 inset !important;
    transition: background-color 9999s ease-in-out 0s;
}


.login-password-toggle {
    color: #8fb9ed !important;
    border-radius: 8px;
}

.login-password-toggle:hover {
    color: #ffffff !important;
    background: rgba(59, 130, 246, .13);
}

.login-password-wrap input[type="password"]::-ms-reveal,
.login-password-wrap input[type="password"]::-ms-clear,
.login-password-wrap input[type="password"]::-webkit-credentials-auto-fill-button {
    display: none !important;
    visibility: hidden !important;
    pointer-events: none !important;
}


.forgot-password-link a {
    color: #60a5fa !important;
    transition: color .25s ease;
}

.forgot-password-link a:hover {
    color: #93c5fd !important;
}


.login-submit {
    position: relative;
    overflow: hidden;

    background: linear-gradient(
        110deg,
        #2563eb,
        #0878ed,
        #0891b2
    ) !important;

    border: 1px solid rgba(147, 197, 253, .32);

    box-shadow:
        0 8px 24px rgba(37, 99, 235, .24),
        inset 0 1px 0 rgba(255, 255, 255, .15);
}

.login-submit:hover {
    box-shadow:
        0 12px 30px rgba(37, 99, 235, .38),
        0 0 20px rgba(56, 189, 248, .12);
}

.login-submit:disabled {
    opacity: .75;
    cursor: wait;
    transform: none;
}


.login-register {
    color: #a9bad3 !important;
}

.login-register a,
.login-admin-link a {
    color: #60a5fa !important;
}

.login-register a:hover,
.login-admin-link a:hover {
    color: #93c5fd !important;
}

.login-admin-link {
    color: #8298b8 !important;
}

.login-brand.d-lg-none {
    color: #f1f6ff !important;
}


.login-card .alert-danger {
    color: #fecaca !important;
    background: rgba(127, 29, 29, .25) !important;
    border: 1px solid rgba(248, 113, 113, .30) !important;
    border-radius: 12px !important;
    backdrop-filter: blur(12px);
}


@media (max-width: 991px) {
    .login-form-panel {
        background: transparent !important;
    }

    .login-card {
        max-width: 460px;
    }
}

@media (max-width: 480px) {
    .login-card {
        padding: 24px 19px;
        border-radius: 19px;
    }
}

@media (prefers-reduced-motion: reduce) {
    body.login-page::before,
    body.login-page::after {
        animation: none !important;
    }

    .login-card,
    .login-visual-content {
        animation: none !important;
    }

    .login-card *,
    .login-visual * {
        transition: none !important;
    }
}

        
    </style>
</head>

<body class="login-page">

<div class="login-layout">

    

    <section class="login-visual">

        <div class="login-visual-content">

            <div class="login-eyebrow">
                Your technology destination
            </div>

            <h1>
                Power your setup.
                <span>Elevate your experience.</span>
            </h1>

            <p>
                Discover quality technology, essential accessories,
                and everything you need to build your ideal setup.
                Your next upgrade starts here.
            </p>

            <div class="login-features">

                <div class="login-feature">
                    <i class="bi bi-pc-display"></i>
                    <span>Quality technology products</span>
                </div>

                <div class="login-feature">
                    <i class="bi bi-shield-check"></i>
                    <span>Convenient and secure shopping</span>
                </div>

                <div class="login-feature">
                    <i class="bi bi-lightning-charge"></i>
                    <span>A better shopping experience</span>
                </div>

            </div>

        </div>

        <div class="login-footer">
            © 2026 OVERCLOCK. All rights reserved.
        </div>

    </section>


    

    <section class="login-form-panel">

        <div class="login-form-content">
            <img class="login-panel-logo"
                 src="../overclock(UI)/assets/brand_kit/overclock.solidtypeface-w.png"
                 alt="Overclock">

            <div class="login-card">

                <div class="mb-4">

                    <h2 class="login-heading">Welcome back</h2>

                    <p class="login-subtitle">
                        Sign in to your account to continue shopping.
                    </p>

                </div>

            <?php if ($error): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form method="POST" autocomplete="on">

                <div class="login-field">

                    <label class="form-label" for="identity">
                        Email or username
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        id="identity"
                        name="identity"
                        placeholder="Enter your email or username"
                        value="<?= htmlspecialchars($identity, ENT_QUOTES, 'UTF-8') ?>"
                        autocomplete="username"
                        required
                    >

                </div>


                <div class="login-field">

                    <label class="form-label" for="password">
                        Password
                    </label>

                    <div class="login-password-wrap">

                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="login-password-toggle"
                            id="toggleLoginPassword"
                            aria-label="Show password"
                            aria-pressed="false"
                        >
                            <i class="bi bi-eye"></i>
                        </button>

                    </div>

                </div>


                <div class="forgot-password-link">
                    <a href="forgot_password.php">
                        Forgot Password?
                    </a>
                </div>


               <button type="submit" class="login-submit" id="clientLoginButton">
    <span id="clientLoginText">Sign In</span>
    <i class="bi bi-arrow-right ms-1" id="clientLoginIcon"></i>
</button>

            </form>


            <div class="login-register">
                New to Overclock?
                <a href="register.php">Create an account</a>
            </div>

            <div class="login-admin-link">
                Administrator?
                <a href="admin-login.php">Go to Admin Portal</a>
            </div>

            </div>

        </div>

    </section>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="../overclock(UI)/client/client.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const passwordInput = document.getElementById('password');
    const toggleButton = document.getElementById('toggleLoginPassword');
    const clientLoginForm = document.querySelector('.login-card form');
const clientLoginButton = document.getElementById('clientLoginButton');
const clientLoginText = document.getElementById('clientLoginText');
const clientLoginIcon = document.getElementById('clientLoginIcon');

if (clientLoginForm && clientLoginButton) {
    clientLoginForm.addEventListener('submit', function () {
        if (!clientLoginForm.checkValidity()) {
            return;
        }

        clientLoginButton.disabled = true;
        clientLoginText.textContent = 'Signing in...';
        clientLoginIcon.className = 'spinner-border spinner-border-sm ms-1';
        clientLoginIcon.setAttribute('aria-hidden', 'true');
    });
}

    if (passwordInput && toggleButton) {

        toggleButton.addEventListener('click', function () {

            const isPassword = passwordInput.type === 'password';

            passwordInput.type = isPassword ? 'text' : 'password';

            toggleButton.innerHTML = isPassword
                ? '<i class="bi bi-eye-slash"></i>'
                : '<i class="bi bi-eye"></i>';

            toggleButton.setAttribute(
                'aria-label',
                isPassword ? 'Hide password' : 'Show password'
            );

            toggleButton.setAttribute('aria-pressed', String(isPassword));

        });

    }

});
</script>

</body>
</html>
