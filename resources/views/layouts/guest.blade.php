<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISI Cloud Academy · Connexion</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
    <style>
        :root {
            --bg: #f5f7ff;
            --text: #0d1225;
            --text2: #4a526e;
            --text3: #8a93b8;
            --uahb: #1e40af;
            --orange: #f97316;
            --border: rgba(0,0,0,0.07);
            --border2: rgba(0,0,0,0.12);
            --shadow: 0 1px 3px rgba(0,0,0,0.07);
            --rs: 9px;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            font-size: 14.5px;
            line-height: 1.6;
        }
        #page-login {
            min-height: 100vh;
            display: flex;
        }
        .login-left {
            flex: 1;
            background: linear-gradient(150deg, #080d1e 0%, #0d1635 40%, #0a1128 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 3rem;
            position: relative;
            overflow: hidden;
        }
        .login-left::before {
            content: '';
            position: absolute;
            top: -100px;
            right: -100px;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(249,115,22,0.22) 0%, transparent 70%);
        }
        .login-left::after {
            content: '';
            position: absolute;
            bottom: -60px;
            left: -60px;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(30,64,175,0.18) 0%, transparent 70%);
        }
        .ll-deco {
            position: absolute;
            top: 50%;
            right: 2.5rem;
            transform: translateY(-50%);
            opacity: 0.04;
            font-size: 280px;
            font-weight: 800;
            color: #fff;
            pointer-events: none;
            letter-spacing: -10px;
            line-height: 1;
        }
        .ll-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 2.5rem;
            position: relative;
            z-index: 1;
        }
        .ll-logo-mark {
            width: 52px;
            height: 52px;
            border-radius: 13px;
            background: linear-gradient(135deg, #1e40af, #f97316);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 17px;
            color: #fff;
            box-shadow: 0 4px 14px rgba(249,115,22,0.4);
        }
        .ll-logo-text {
            font-size: 20px;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.3px;
        }
        .ll-logo-sub {
            font-size: 11px;
            color: rgba(255,255,255,0.4);
        }
        .ll-tagline {
            font-size: 30px;
            font-weight: 800;
            color: #fff;
            line-height: 1.25;
            margin-bottom: 1rem;
            position: relative;
            z-index: 1;
            letter-spacing: -0.5px;
        }
        .ll-tagline em {
            font-style: normal;
            color: #f97316;
        }
        .ll-desc {
            font-size: 13.5px;
            color: rgba(255,255,255,0.5);
            max-width: 340px;
            position: relative;
            z-index: 1;
            line-height: 1.75;
            margin-bottom: 2rem;
        }
        .ll-levels {
            display: flex;
            gap: 8px;
            margin-bottom: 1.5rem;
            position: relative;
            z-index: 1;
        }
        .ll-level {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .ll-level-bachelor {
            background: rgba(30,64,175,0.3);
            border: 1px solid rgba(30,64,175,0.45);
            color: #93c5fd;
        }
        .ll-level-master {
            background: rgba(249,115,22,0.15);
            border: 1px solid rgba(249,115,22,0.35);
            color: #fdba74;
        }
        .ll-topics {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            position: relative;
            z-index: 1;
        }
        .ll-topic {
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px;
            padding: 4px 10px;
            font-size: 11px;
            color: rgba(255,255,255,0.55);
            font-weight: 500;
        }
        .login-right {
            width: 460px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 2.5rem;
            background: #fff;
        }
        .login-box {
            width: 100%;
            max-width: 380px;
        }
        .lr-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #eef1fb;
            color: var(--uahb);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .8px;
            padding: 5px 12px;
            border-radius: 20px;
            margin-bottom: 1.25rem;
            border: 1px solid rgba(30,64,175,0.2);
        }
        .lr-title {
            font-size: 26px;
            font-weight: 800;
            color: var(--text);
            margin-bottom: .3rem;
            letter-spacing: -0.5px;
        }
        .lr-sub {
            font-size: 13px;
            color: var(--text2);
            margin-bottom: 2rem;
            line-height: 1.6;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-label {
            font-size: 11.5px;
            color: var(--text2);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
            margin-bottom: 5px;
            display: block;
        }
        .form-input {
            width: 100%;
            background: #fff;
            border: 1.5px solid var(--border2);
            border-radius: var(--rs);
            color: var(--text);
            padding: 11px 14px;
            font-family: inherit;
            font-size: 14px;
            outline: none;
            transition: border-color .15s, box-shadow .15s;
            box-shadow: var(--shadow);
        }
        .form-input:focus {
            border-color: var(--uahb);
            box-shadow: 0 0 0 3px rgba(30,64,175,0.1);
        }
        .btn-login {
            width: 100%;
            padding: 13px;
            border-radius: var(--rs);
            background: linear-gradient(135deg, #1e40af, #f97316);
            color: #fff;
            border: none;
            font-family: inherit;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all .15s;
            margin-top: .5rem;
            box-shadow: 0 4px 16px rgba(249,115,22,0.35);
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #1a37a0, #ea580c);
            transform: translateY(-1px);
            box-shadow: 0 6px 22px rgba(249,115,22,0.4);
        }
        .login-error {
            color: #dc2626;
            font-size: 12.5px;
            margin-top: .75rem;
            background: #fff5f5;
            border: 1px solid #fecaca;
            border-radius: var(--rs);
            padding: 8px 12px;
        }
        @media (max-width: 1024px) {
            .login-left { display: none; }
            .login-right { width: 100%; }
        }
    </style>
</head>
<body>
<div id="page-login">
    <div class="login-left">
        <div class="ll-deco">ISI</div>
        <div class="ll-logo">
            <div class="ll-logo-mark">ISI</div>
            <div>
                <div class="ll-logo-text">ISI Cloud Academy</div>
                <div class="ll-logo-sub">Institut Supérieur d'Informatique · Keur Massar</div>
            </div>
        </div>
        <div class="ll-tagline">Maîtrisez le <em>Cloud &amp; DevOps</em><br>à l'ISI.</div>
        <div class="ll-desc">
            Plateforme officielle de révision et d'évaluation Cloud & DevOps pour les étudiants de l'ISI Keur Massar.
            Quiz adaptatifs par niveau, suivi de progression et tableau de bord enseignant.
        </div>
        <div class="ll-levels">
            <div class="ll-level ll-level-bachelor">🎓 Licence (L1–L3)</div>
            <div class="ll-level ll-level-master">🏅 Master (M1–M2)</div>
        </div>
        <div class="ll-topics">
            <span class="ll-topic">☁️ Cloud Public/Privé</span>
            <span class="ll-topic">🔐 IAM &amp; Sécurité</span>
            <span class="ll-topic">💻 EC2 &amp; Compute</span>
            <span class="ll-topic">🌐 VPC &amp; Réseau</span>
            <span class="ll-topic">🐳 Docker &amp; Podman</span>
            <span class="ll-topic">🦊 GitLab CI/CD</span>
            <span class="ll-topic">🏗️ Terraform &amp; IaC</span>
        </div>
    </div>
    <div class="login-right">
        <div class="login-box">
            <div class="lr-badge">💻 ISI · Cloud Academy</div>
            <div class="lr-title">Connexion</div>
            <div class="lr-sub">Connectez-vous avec vos identifiants ISI pour accéder à la plateforme.</div>

            @yield('content')
        </div>
    </div>
</div>
</body>
</html>
