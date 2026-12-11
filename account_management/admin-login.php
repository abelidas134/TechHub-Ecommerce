<?php
require_once __DIR__ . '/config.php';

$error = $_SESSION['admin_login_error'] ?? '';
$identity = $_SESSION['admin_login_identity'] ?? '';
unset($_SESSION['admin_login_error'], $_SESSION['admin_login_identity']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identity = trim($_POST['identity'] ?? '');
    $password = $_POST['password'] ?? '';

    try {
        $stmt = $pdo->prepare("
            SELECT id, fullname, username, email, password, role
            FROM users
            WHERE (email = ? OR username = ?)
            AND LOWER(role) = 'admin'
            LIMIT 1
        ");

        $stmt->execute([$identity, $identity]);
        $account = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($account && password_verify($password, $account['password'])) {
            session_regenerate_id(true);

            $_SESSION['user_id'] = (int)$account['id'];
            $_SESSION['fullname'] = $account['fullname'];
            $_SESSION['role'] = $account['role'];

            header('Location: ../overclock(UI)/admin/dashboard.php');
            exit;
        }

        $error = 'Invalid administrator email/username or password.';

    } catch (Throwable $e) {
        error_log('Admin login error: ' . $e->getMessage());
        $error = 'Unable to sign in right now. Please check the database connection.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $error !== '') {
    $_SESSION['admin_login_error'] = $error;
    $_SESSION['admin_login_identity'] = $identity;
    header('Location: admin-login.php');
    exit;
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Admin Portal | Overclock</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --oc-blue: #0066FF;
            --oc-navy: #0A192F;
            --oc-dark: #061326;
            --oc-text: #0F172A;
            --oc-muted: #64748B;
            --oc-border: #E2E8F0;
        }

        * {
            box-sizing: border-box;
        }

        body.admin-login-page {
            min-height: 100vh;
            margin: 0;
            font-family: "Inter", "Segoe UI", Arial, sans-serif;
            color: var(--oc-text);
            background: #F4F7FB;
            overflow-x: hidden;
        }


        .admin-login-layout {
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            min-height: 100vh;
        }


        .admin-visual {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 100vh;
            padding: 55px clamp(35px, 6vw, 90px);
            overflow: hidden;
            color: #fff;

            background:
                radial-gradient(circle at 80% 20%, rgba(0, 102, 255, 0.28), transparent 34%),
                radial-gradient(circle at 10% 90%, rgba(59, 130, 246, 0.16), transparent 38%),
                linear-gradient(145deg, #061326 0%, #0A192F 55%, #102B50 100%);
        }

        .admin-visual::before,
        .admin-visual::after {
            content: "";
            position: absolute;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 50%;
            pointer-events: none;
        }

        .admin-visual::before {
            width: 550px;
            height: 550px;
            right: -220px;
            top: 15%;
            box-shadow:
                0 0 0 45px rgba(255, 255, 255, 0.015),
                0 0 0 90px rgba(255, 255, 255, 0.012);
        }

        .admin-visual::after {
            width: 300px;
            height: 300px;
            left: -180px;
            bottom: 5%;
            border-color: rgba(0, 102, 255, 0.2);
        }

        .admin-visual-content {
            position: relative;
            z-index: 2;
            max-width: 550px;
            margin: auto 0;
            padding: 55px 0;
            animation: adminContentEnter 0.8s cubic-bezier(.22, 1, .36, 1) both;
        }


        .admin-brand {
            position: relative;
            z-index: 2;
            display: inline-flex;
            align-items: center;
            gap: 11px;
            color: #fff;
            font-size: 1.12rem;
            font-weight: 800;
            letter-spacing: 1.6px;
        }

        .admin-brand-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: var(--oc-blue);
            box-shadow: 0 8px 25px rgba(0, 102, 255, 0.35);
            transition: transform .35s ease, box-shadow .35s ease;
        }

        .admin-brand:hover .admin-brand-icon {
            transform: rotate(-7deg) scale(1.06);
            box-shadow: 0 12px 32px rgba(0, 102, 255, 0.45);
        }


        .admin-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 9px 14px;
            margin-bottom: 27px;
            border: 1px solid rgba(96, 165, 250, 0.25);
            border-radius: 30px;
            background: rgba(0, 102, 255, 0.12);
            color: #93C5FD;
            font-size: .76rem;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .admin-eyebrow i {
            color: #60A5FA;
        }

        .admin-visual h1 {
            max-width: 510px;
            margin-bottom: 22px;
            color: #fff;
            font-size: clamp(2.5rem, 4.3vw, 4.2rem);
            font-weight: 800;
            line-height: 1.12;
            letter-spacing: -2px;
        }

        .admin-visual h1 span {
            color: #60A5FA;
        }

        .admin-visual-description {
            max-width: 450px;
            margin-bottom: 35px;
            color: #A9BBD3;
            font-size: 1rem;
            line-height: 1.8;
        }


        .admin-features {
            display: grid;
            gap: 17px;
            max-width: 410px;
        }

        .admin-feature {
            display: flex;
            align-items: center;
            gap: 14px;
            transition: transform .25s ease;
        }

        .admin-feature:hover {
            transform: translateX(5px);
        }

        .admin-feature-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 43px;
            height: 43px;
            border: 1px solid rgba(96, 165, 250, 0.2);
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.07);
            color: #60A5FA;
            font-size: 1.1rem;
        }

        .admin-feature strong {
            display: block;
            color: #F8FAFC;
            font-size: .88rem;
        }

        .admin-feature span {
            display: block;
            margin-top: 3px;
            color: #94A3B8;
            font-size: .76rem;
        }


        .admin-visual-footer {
            position: relative;
            z-index: 2;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding-top: 22px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #8195B1;
            font-size: .76rem;
        }


        .admin-form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 0;
            padding: 55px 35px;
            background: #F8FAFD;
        }

        .admin-login-card {
            width: 100%;
            max-width: 425px;
            padding: 42px;
            border: 1px solid rgba(226, 232, 240, .85);
            border-radius: 22px;
            background: #fff;
            box-shadow:
                0 18px 55px rgba(15, 23, 42, .055),
                0 2px 8px rgba(15, 23, 42, .025);
            animation: adminCardEnter .75s cubic-bezier(.22, 1, .36, 1) both;
        }


        .admin-form-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 11px;
            margin-bottom: 22px;
            border-radius: 30px;
            background: #EFF6FF;
            color: var(--oc-blue);
            font-size: .72rem;
            font-weight: 800;
            letter-spacing: .7px;
            text-transform: uppercase;
        }

        .admin-form-badge i {
            font-size: .8rem;
        }

        .admin-login-card h2 {
            margin-bottom: 10px;
            color: var(--oc-navy);
            font-size: 1.85rem;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .admin-form-description {
            margin-bottom: 30px;
            color: var(--oc-muted);
            font-size: .9rem;
            line-height: 1.7;
        }


        .admin-field {
            margin-bottom: 21px;
        }

        .admin-field label {
            display: block;
            margin-bottom: 9px;
            color: #334155;
            font-size: .82rem;
            font-weight: 700;
        }

        .admin-input-wrap {
            position: relative;
        }

        .admin-input-wrap > i {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            color: #94A3B8;
            font-size: 1rem;
            pointer-events: none;
            transition: color .25s ease;
        }

        .admin-input {
            display: block;
            width: 100%;
            height: 51px;
            padding: 12px 15px 12px 43px;
            border: 1px solid #E2E8F0;
            border-radius: 11px;
            outline: none;
            background: #fff;
            color: #0F172A;
            font-size: .88rem;
            transition:
                border-color .25s ease,
                box-shadow .25s ease,
                background .25s ease;
        }

        .admin-input::placeholder {
            color: #A0AEC0;
        }

        .admin-input:focus {
            border-color: var(--oc-blue);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(0, 102, 255, .09);
        }

        .admin-input-wrap:focus-within > i {
            color: var(--oc-blue);
        }


        .admin-password-input {
            padding-right: 52px;
        }

        .admin-password-toggle {
            position: absolute;
            top: 50%;
            right: 13px;
            transform: translateY(-50%);
            display: flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            padding: 0;
            border: none;
            background: transparent;
            color: #94A3B8;
            cursor: pointer;
            transition: color .2s ease;
        }

        .admin-password-toggle:hover {
            color: var(--oc-blue);
        }


        .admin-forgot {
            display: flex;
            justify-content: flex-end;
            margin-top: -10px;
            margin-bottom: 23px;
        }

        .admin-forgot a {
            color: var(--oc-blue);
            font-size: .8rem;
            font-weight: 700;
            text-decoration: none;
            transition: color .2s ease;
        }

        .admin-forgot a:hover {
            color: #0047B3;
            text-decoration: underline;
        }


        .admin-submit {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            min-height: 52px;
            padding: 13px 18px;
            overflow: hidden;
            border: none;
            border-radius: 11px;
            background: linear-gradient(110deg, #0066FF, #145CE5);
            color: #fff;
            font-size: .9rem;
            font-weight: 800;
            letter-spacing: .25px;
            cursor: pointer;
            box-shadow: 0 7px 18px rgba(0, 102, 255, .18);
            transition:
                transform .25s ease,
                box-shadow .25s ease,
                filter .25s ease;
        }

        .admin-submit::before {
            content: "";
            position: absolute;
            top: 0;
            left: -110%;
            width: 70%;
            height: 100%;
            transform: skewX(-20deg);
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255,255,255,.2),
                transparent
            );
            transition: left .65s ease;
        }

        .admin-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 11px 25px rgba(0, 102, 255, .27);
            filter: brightness(1.04);
        }

        .admin-submit:hover::before {
            left: 140%;
        }

        .admin-submit:active {
            transform: translateY(0) scale(.99);
        }

        .admin-submit:disabled {
            opacity: .75;
            cursor: wait;
            transform: none;
        }


        .admin-error {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 23px;
            padding: 13px 15px;
            border: 1px solid #FECACA;
            border-radius: 11px;
            background: #FEF2F2;
            color: #B91C1C;
            font-size: .82rem;
            line-height: 1.5;
            animation: adminErrorEnter .3s ease both;
        }

        .admin-error i {
            margin-top: 1px;
            font-size: 1rem;
        }


        .admin-login-divider {
            display: flex;
            align-items: center;
            gap: 13px;
            margin: 27px 0 19px;
            color: #94A3B8;
            font-size: .72rem;
        }

        .admin-login-divider::before,
        .admin-login-divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #E8EDF4;
        }

        .admin-client-link {
            text-align: center;
            color: #64748B;
            font-size: .82rem;
        }

        .admin-client-link a {
            color: var(--oc-blue);
            font-weight: 700;
            text-decoration: none;
        }

        .admin-client-link a:hover {
            text-decoration: underline;
        }

        .admin-security-note {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            margin-top: 28px;
            color: #94A3B8;
            font-size: .72rem;
        }

        .admin-security-note i {
            color: #16A34A;
        }


        @keyframes adminCardEnter {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes adminContentEnter {
            from {
                opacity: 0;
                transform: translateY(22px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes adminErrorEnter {
            from {
                opacity: 0;
                transform: translateY(-6px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }


        @media (max-width: 991.98px) {
            .admin-login-layout {
                grid-template-columns: 1fr;
            }

            .admin-visual {
                display: none;
            }

            .admin-form-panel {
                min-height: 100vh;
                padding: 45px 24px;
            }

            .admin-login-card {
                max-width: 440px;
            }
        }

        @media (max-width: 575.98px) {
            .admin-form-panel {
                align-items: center;
                padding: 28px 16px;
            }

            .admin-login-card {
                padding: 30px 23px;
                border-radius: 17px;
            }

            .admin-login-card h2 {
                font-size: 1.65rem;
            }

            .admin-form-description {
                font-size: .84rem;
            }
        }


        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }
        }



:root {
    --oc-blue: #3b82f6;
    --oc-cyan: #38bdf8;
    --oc-navy: #080e1c;
    --oc-text: #eaf2ff;
    --oc-muted: #a9bad3;
    --oc-border: rgba(120, 170, 255, .24);
}

* {
    box-sizing: border-box;
}

html {
    min-height: 100%;
    background: var(--oc-navy);
}

body.admin-login-page {
    min-height: 100vh;
    margin: 0;
    position: relative;
    isolation: isolate;
    overflow-x: hidden;
    font-family: Inter, "Segoe UI", Arial, sans-serif;
    color: var(--oc-text);
    background: transparent !important;
}


body.admin-login-page::before {
    content: "";
    position: fixed;
    inset: -25%;
    z-index: -1;
    pointer-events: none;

    background:
        radial-gradient(
            ellipse at 15% 20%,
            rgba(37, 99, 235, .36),
            transparent 42%
        ),
        radial-gradient(
            ellipse at 85% 75%,
            rgba(14, 116, 224, .30),
            transparent 45%
        ),
        radial-gradient(
            ellipse at 50% 50%,
            rgba(30, 64, 175, .22),
            transparent 55%
        ),
        linear-gradient(
            135deg,
            #080e1c,
            #101d36 50%,
            #080e1c
        );

    background-size: 160% 160%;
    animation: adminAmbient 22s ease-in-out infinite alternate;
}

@keyframes adminAmbient {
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


.admin-login-layout {
    display: grid;
    grid-template-columns: 1.05fr .95fr;
    min-height: 100vh;
    position: relative;
    background: transparent !important;
}


.admin-visual {
    position: relative;
    isolation: isolate;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    min-height: 100vh;
    padding: 55px clamp(35px, 6vw, 90px);
    overflow: hidden;
    color: #ffffff;

    background:
        radial-gradient(
            circle at 80% 20%,
            rgba(37, 99, 235, .24),
            transparent 38%
        ),
        linear-gradient(
            145deg,
            rgba(7, 20, 42, .84),
            rgba(10, 25, 48, .68)
        ) !important;

    border-right: 1px solid rgba(125, 180, 255, .15);

    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
}

.admin-visual::before,
.admin-visual::after {
    content: "";
    position: absolute;
    z-index: -1;
    border: 1px solid rgba(125, 180, 255, .14);
    border-radius: 50%;
    pointer-events: none;
}

.admin-visual::before {
    width: 550px;
    height: 550px;
    right: -220px;
    top: 15%;

    box-shadow:
        0 0 0 45px rgba(255, 255, 255, .018),
        0 0 0 90px rgba(255, 255, 255, .012);
}

.admin-visual::after {
    width: 300px;
    height: 300px;
    left: -180px;
    bottom: 5%;
    border-color: rgba(59, 130, 246, .25);
    box-shadow: 0 0 80px rgba(37, 99, 235, .12);
}


.admin-brand {
    position: relative;
    z-index: 2;
    display: inline-flex;
    align-items: center;
    gap: 11px;
    color: #ffffff;
    font-size: 1.12rem;
    font-weight: 800;
    letter-spacing: 1.6px;
}

.admin-brand-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    border: 1px solid rgba(147, 197, 253, .30);
    border-radius: 13px;

    background: linear-gradient(135deg, #2563eb, #0891b2);

    box-shadow:
        0 8px 25px rgba(0, 102, 255, .30),
        0 0 18px rgba(59, 130, 246, .15);

    transition: transform .35s ease, box-shadow .35s ease;
}

.admin-brand:hover .admin-brand-icon {
    transform: rotate(-7deg) scale(1.06);
    box-shadow: 0 12px 32px rgba(0, 102, 255, .45);
}

.admin-brand-logo {
    display: block;
    width: 220px;
    max-width: 80%;
    height: auto;
}

.admin-form-content {
    display: flex;
    width: 100%;
    max-width: 425px;
    flex-direction: column;
    align-items: center;
    gap: 24px;
}


.admin-visual-content {
    position: relative;
    z-index: 2;
    max-width: 550px;
    margin: auto 0;
    padding: 55px 0;
    animation: adminContentEnter .8s cubic-bezier(.22, 1, .36, 1) both;
}

.admin-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 9px 14px;
    margin-bottom: 27px;

    border: 1px solid rgba(96, 165, 250, .28);
    border-radius: 30px;

    background: rgba(59, 130, 246, .12);
    color: #93c5fd;

    font-size: .76rem;
    font-weight: 700;
    letter-spacing: 1.2px;
    text-transform: uppercase;

    backdrop-filter: blur(10px);
}

.admin-eyebrow i {
    color: #60a5fa;
}

.admin-visual h1 {
    max-width: 510px;
    margin-bottom: 22px;
    color: #ffffff;
    font-size: clamp(2.5rem, 4.3vw, 4.2rem);
    font-weight: 800;
    line-height: 1.12;
    letter-spacing: -2px;

    text-shadow: 0 5px 25px rgba(0, 0, 0, .20);
}

.admin-visual h1 span {
    color: #60a5fa;
}

.admin-visual-description {
    max-width: 450px;
    margin-bottom: 35px;
    color: #b8c9e0;
    font-size: 1rem;
    line-height: 1.8;
}


.admin-features {
    display: grid;
    gap: 17px;
    max-width: 410px;
}

.admin-feature {
    display: flex;
    align-items: center;
    gap: 14px;
    transition: transform .25s ease;
}

.admin-feature:hover {
    transform: translateX(5px);
}

.admin-feature-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    width: 43px;
    height: 43px;

    border: 1px solid rgba(96, 165, 250, .25);
    border-radius: 12px;

    background: rgba(59, 130, 246, .10);
    color: #60a5fa;
    font-size: 1.1rem;

    box-shadow: inset 0 0 15px rgba(59, 130, 246, .06);
}

.admin-feature strong {
    display: block;
    color: #f8fafc;
    font-size: .88rem;
}

.admin-feature span {
    display: block;
    margin-top: 3px;
    color: #a9bad3;
    font-size: .76rem;
}


.admin-visual-footer {
    position: relative;
    z-index: 2;
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    padding-top: 22px;

    border-top: 1px solid rgba(125, 180, 255, .15);

    color: #91a7c4;
    font-size: .76rem;
}


.admin-form-panel {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 0;
    padding: 55px 35px;

    background: transparent !important;

    backdrop-filter: blur(5px);
    -webkit-backdrop-filter: blur(5px);
}


.admin-login-card {
    position: relative;
    width: 100%;
    max-width: 425px;
    padding: 42px;

    background: rgba(13, 27, 49, .68) !important;

    border: 1px solid rgba(125, 180, 255, .25);
    border-radius: 23px;

    backdrop-filter: blur(24px);
    -webkit-backdrop-filter: blur(24px);

    box-shadow:
        0 25px 70px rgba(0, 0, 0, .32),
        0 0 35px rgba(37, 99, 235, .09),
        inset 0 1px 0 rgba(255, 255, 255, .08);

    animation: adminCardEnter .8s cubic-bezier(.22, 1, .36, 1) both;

    transition: border-color .35s ease, box-shadow .35s ease;
}

.admin-login-card:hover {
    border-color: rgba(96, 165, 250, .42);

    box-shadow:
        0 28px 75px rgba(0, 0, 0, .36),
        0 0 35px rgba(37, 99, 235, .13),
        inset 0 1px 0 rgba(255, 255, 255, .09);
}


.admin-form-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 12px;
    margin-bottom: 22px;

    border: 1px solid rgba(96, 165, 250, .25);
    border-radius: 30px;

    background: rgba(59, 130, 246, .12);
    color: #93c5fd;

    font-size: .72rem;
    font-weight: 800;
    letter-spacing: .7px;
    text-transform: uppercase;
}

.admin-form-badge i {
    font-size: .8rem;
    color: #60a5fa;
}

.admin-login-card h2 {
    margin-bottom: 10px;
    color: #f1f6ff !important;
    font-size: 1.85rem;
    font-weight: 800;
    letter-spacing: -1px;

    text-shadow: 0 3px 20px rgba(59, 130, 246, .13);
}

.admin-form-description {
    margin-bottom: 30px;
    color: #a9bad3 !important;
    font-size: .9rem;
    line-height: 1.7;
}


.admin-field {
    margin-bottom: 21px;
}

.admin-field label {
    display: block;
    margin-bottom: 9px;
    color: #dce8fa !important;
    font-size: .82rem;
    font-weight: 700;
}

.admin-input-wrap {
    position: relative;
}

.admin-input-wrap > i {
    position: absolute;
    top: 50%;
    left: 15px;
    transform: translateY(-50%);
    color: #8fb9ed;
    font-size: 1rem;
    pointer-events: none;
    transition: color .25s ease;
}

.admin-input {
    display: block;
    width: 100%;
    height: 51px;
    padding: 12px 15px 12px 43px;

    border: 1px solid rgba(125, 180, 255, .25) !important;
    border-radius: 12px;

    outline: none;

    background: rgba(5, 16, 34, .74) !important;
    color: #f1f6ff !important;

    font-size: .88rem;

    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);

    box-shadow: inset 0 2px 8px rgba(0, 0, 0, .12);

    transition:
        border-color .3s ease,
        background .3s ease,
        box-shadow .3s ease;
}

.admin-input::placeholder {
    color: rgba(190, 205, 225, .48) !important;
}

.admin-input:hover {
    background: rgba(10, 26, 49, .85) !important;
    border-color: rgba(96, 165, 250, .45) !important;
}

.admin-input:focus {
    background: rgba(12, 30, 56, .96) !important;
    border-color: #60a5fa !important;
    color: #ffffff !important;

    box-shadow:
        0 0 0 3px rgba(59, 130, 246, .14),
        0 0 20px rgba(59, 130, 246, .17),
        inset 0 2px 8px rgba(0, 0, 0, .12) !important;
}

.admin-input-wrap:focus-within > i {
    color: #60a5fa;
}

.admin-input:-webkit-autofill,
.admin-input:-webkit-autofill:hover,
.admin-input:-webkit-autofill:focus {
    -webkit-text-fill-color: #f1f6ff !important;
    -webkit-box-shadow: 0 0 0 1000px #101e36 inset !important;
    transition: background-color 9999s ease-in-out 0s;
}


.admin-password-input {
    padding-right: 52px;
}

.admin-password-toggle {
    position: absolute;
    top: 50%;
    right: 13px;
    transform: translateY(-50%);

    display: flex;
    align-items: center;
    justify-content: center;

    width: 32px;
    height: 32px;
    padding: 0;

    border: none;
    border-radius: 8px;

    background: transparent;
    color: #8fb9ed;

    cursor: pointer;
    transition: color .25s ease, background .25s ease;
}

.admin-password-toggle:hover {
    color: #ffffff;
    background: rgba(59, 130, 246, .14);
}

.admin-password-input::-ms-reveal,
.admin-password-input::-ms-clear,
.admin-password-input::-webkit-credentials-auto-fill-button {
    display: none !important;
    visibility: hidden !important;
    pointer-events: none !important;
}


.admin-forgot {
    display: flex;
    justify-content: flex-end;
    margin-top: -10px;
    margin-bottom: 23px;
}

.admin-forgot a {
    color: #60a5fa;
    font-size: .8rem;
    font-weight: 700;
    text-decoration: none;
    transition: color .25s ease;
}

.admin-forgot a:hover {
    color: #93c5fd;
    text-decoration: underline;
}


.admin-submit {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;

    width: 100%;
    min-height: 52px;
    padding: 13px 18px;
    overflow: hidden;

    border: 1px solid rgba(147, 197, 253, .30);
    border-radius: 12px;

    background: linear-gradient(
        110deg,
        #2563eb,
        #0878ed,
        #0891b2
    );

    color: #ffffff;
    font-size: .9rem;
    font-weight: 800;
    letter-spacing: .25px;

    cursor: pointer;

    box-shadow:
        0 8px 24px rgba(37, 99, 235, .25),
        inset 0 1px 0 rgba(255, 255, 255, .15);

    transition:
        transform .25s ease,
        box-shadow .25s ease,
        filter .25s ease;
}

.admin-submit::before {
    content: "";
    position: absolute;
    top: 0;
    left: -110%;
    width: 70%;
    height: 100%;

    transform: skewX(-20deg);

    background: linear-gradient(
        90deg,
        transparent,
        rgba(255, 255, 255, .2),
        transparent
    );

    transition: left .65s ease;
}

.admin-submit:hover {
    transform: translateY(-2px);

    box-shadow:
        0 12px 30px rgba(37, 99, 235, .38),
        0 0 20px rgba(56, 189, 248, .13);

    filter: brightness(1.08);
}

.admin-submit:hover::before {
    left: 140%;
}

.admin-submit:active {
    transform: scale(.99);
}

.admin-submit:disabled {
    opacity: .75;
    cursor: wait;
    transform: none;
}


.admin-error {
    display: flex;
    align-items: flex-start;
    gap: 10px;

    margin-bottom: 23px;
    padding: 13px 15px;

    border: 1px solid rgba(248, 113, 113, .35);
    border-radius: 12px;

    background: rgba(127, 29, 29, .25);
    color: #fecaca;

    font-size: .82rem;
    line-height: 1.5;

    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);

    animation: adminErrorEnter .3s ease both;
}

.admin-error i {
    margin-top: 1px;
    color: #f87171;
}


.admin-login-divider {
    display: flex;
    align-items: center;
    gap: 13px;

    margin: 27px 0 19px;

    color: #8298b8;
    font-size: .72rem;
}

.admin-login-divider::before,
.admin-login-divider::after {
    content: "";
    flex: 1;
    height: 1px;
    background: rgba(125, 180, 255, .18);
}

.admin-client-link {
    text-align: center;
    color: #a9bad3;
    font-size: .82rem;
}

.admin-client-link a {
    color: #60a5fa;
    font-weight: 700;
    text-decoration: none;
}

.admin-client-link a:hover {
    color: #93c5fd;
    text-decoration: underline;
}

.admin-security-note {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;

    margin-top: 28px;

    color: #91a7c4;
    font-size: .72rem;
}

.admin-security-note i {
    color: #34d399;
}


@keyframes adminCardEnter {
    from {
        opacity: 0;
        transform: translateY(20px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes adminContentEnter {
    from {
        opacity: 0;
        transform: translateY(22px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes adminErrorEnter {
    from {
        opacity: 0;
        transform: translateY(-6px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}


@media (max-width: 991.98px) {
    .admin-login-layout {
        grid-template-columns: 1fr;
    }

    .admin-visual {
        display: none;
    }

    .admin-form-panel {
        min-height: 100vh;
        padding: 45px 24px;
    }

    .admin-login-card {
        max-width: 440px;
    }
}

@media (max-width: 575.98px) {
    .admin-form-panel {
        align-items: center;
        padding: 28px 16px;
    }

    .admin-login-card {
        padding: 30px 23px;
        border-radius: 19px;
    }

    .admin-login-card h2 {
        font-size: 1.65rem;
    }

    .admin-form-description {
        font-size: .84rem;
    }
}


@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        scroll-behavior: auto !important;
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
    }
}

    </style>
</head>

<body class="admin-login-page">

    <main class="admin-login-layout">

        

        <section class="admin-visual">

            <div class="admin-visual-content">

                <div class="admin-eyebrow">
                    <i class="bi bi-shield-lock-fill"></i>
                    ADMINISTRATION PORTAL
                </div>

                <h1>
                    Control your store.
                    <span>Own your performance.</span>
                </h1>

                <p class="admin-visual-description">
                    Access your Overclock administration workspace.
                    Manage products, monitor orders, oversee inventory,
                    and keep your store running smoothly.
                </p>

                <div class="admin-features">

                    <div class="admin-feature">
                        <div class="admin-feature-icon">
                            <i class="bi bi-speedometer2"></i>
                        </div>

                        <div>
                            <strong>Store Overview</strong>
                            <span>Monitor your store operations.</span>
                        </div>
                    </div>

                    <div class="admin-feature">
                        <div class="admin-feature-icon">
                            <i class="bi bi-box-seam"></i>
                        </div>

                        <div>
                            <strong>Product & Inventory Control</strong>
                            <span>Manage your catalog and stock.</span>
                        </div>
                    </div>

                    <div class="admin-feature">
                        <div class="admin-feature-icon">
                            <i class="bi bi-clipboard-check"></i>
                        </div>

                        <div>
                            <strong>Order Management</strong>
                            <span>Keep track of customer orders.</span>
                        </div>
                    </div>

                </div>
            </div>

            <div class="admin-visual-footer">
                <span>© 2026 Overclock Store</span>
                <span>Built for performance.</span>
            </div>

        </section>

        

        <section class="admin-form-panel">

            <div class="admin-form-content">
                <img class="admin-brand-logo"
                     src="../overclock(UI)/assets/brand_kit/overclock.solidtypeface-w.png"
                     alt="Overclock">

                <div class="admin-login-card">

                    <div class="admin-form-badge">
                        <i class="bi bi-shield-check"></i>
                        Authorized Access Only
                    </div>

                    <h2>Welcome back.</h2>

                <p class="admin-form-description">
                    Sign in to your administrator account
                    to access your dashboard.
                </p>

                <?php if ($error): ?>
                    <div class="admin-error" role="alert">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        <span><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                <?php endif; ?>

                <form method="post" action="admin-login.php">

                    <div class="admin-field">

                        <label for="identity">Admin email or username</label>

                        <div class="admin-input-wrap">
                            <i class="bi bi-person"></i>

                            <input
                                class="admin-input"
                                id="identity"
                                name="identity"
                                type="text"
                                placeholder="Enter your admin email or username"
                                value="<?= htmlspecialchars($identity, ENT_QUOTES, 'UTF-8') ?>"
                                autocomplete="username"
                                required>
                        </div>

                    </div>

                    <div class="admin-field">

                        <label for="password">Password</label>

                        <div class="admin-input-wrap">
                            <i class="bi bi-lock"></i>

                            <input
                                class="admin-input admin-password-input"
                                id="password"
                                type="password"
                                name="password"
                                placeholder="Enter your password"
                                autocomplete="current-password"
                                required>

                            <button
                                class="admin-password-toggle"
                                type="button"
                                id="togglePassword"
                                aria-label="Show password"
                                aria-pressed="false">

                                <i class="bi bi-eye" id="passwordIcon"></i>
                            </button>
                        </div>

                    </div>

                    <div class="admin-forgot">
                        <a href="forgot_password.php?type=admin">
                            Forgot Password?
                        </a>
                    </div>

                    <button class="admin-submit" type="submit" id="adminLoginButton">
    <span id="adminLoginText">Sign In to Dashboard</span>
    <i class="bi bi-arrow-right" id="adminLoginIcon"></i>
</button>

                </form>

                <div class="admin-login-divider">
                    OR
                </div>

                <p class="admin-client-link mb-0">
                    Not an administrator?
                    <a href="login.php">Go to Client Sign In</a>
                </p>

                <div class="admin-security-note">
                    <i class="bi bi-shield-lock-fill"></i>
                    Your administrator session is protected.
                </div>

                </div>

            </div>

        </section>

    </main>

    <script>
        document.addEventListener("DOMContentLoaded", function () {

            const password = document.getElementById("password");
            const toggle = document.getElementById("togglePassword");
            const icon = document.getElementById("passwordIcon");
            const adminLoginForm = document.querySelector('.admin-login-card form');
const adminLoginButton = document.getElementById('adminLoginButton');
const adminLoginText = document.getElementById('adminLoginText');
const adminLoginIcon = document.getElementById('adminLoginIcon');

if (adminLoginForm && adminLoginButton) {
    adminLoginForm.addEventListener('submit', function () {
        if (!adminLoginForm.checkValidity()) {
            return;
        }

        adminLoginButton.disabled = true;
        adminLoginText.textContent = 'Authenticating...';
        adminLoginIcon.className = 'spinner-border spinner-border-sm';
        adminLoginIcon.setAttribute('aria-hidden', 'true');
    });
}

            if (password && toggle && icon) {
                toggle.addEventListener("click", function () {

                    const showPassword = password.type === "password";

                    password.type = showPassword ? "text" : "password";

                    icon.className = showPassword
                        ? "bi bi-eye-slash"
                        : "bi bi-eye";

                    toggle.setAttribute(
                        "aria-label",
                        showPassword ? "Hide password" : "Show password"
                    );

                    toggle.setAttribute(
                        "aria-pressed",
                        showPassword ? "true" : "false"
                    );
                });
            }

        });
    </script>

    <script src="../overclock(UI)/admin/account.js"></script>

</body>
</html>
