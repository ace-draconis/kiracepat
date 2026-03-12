<!DOCTYPE html>
<html>
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        Kira Cepat Quiz Generator
        <?= $this->fetch('title') ?>
    </title>
    <?= $this->Html->meta('icon') ?>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Quicksand:wght@500;600;700&family=Baloo+2:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script defer src="https://use.fontawesome.com/releases/v6.4.0/js/all.js"></script>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
    
    <style>
        :root {
            --kid-orange: #FF6B35;
            --kid-yellow: #FFD23F;
            --kid-green: #4ECB71;
            --kid-blue: #4A90E2;
            --kid-purple: #9B59B6;
            --kid-pink: #FF6EB4;
            --kid-cyan: #00D9FF;
        }
        
        body {
            font-family: 'Quicksand', 'Baloo 2', sans-serif;
            background: linear-gradient(135deg, #FF6B35 0%, #F7931E 25%, #FFD23F 50%, #4ECB71 75%, #4A90E2 100%);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
            min-height: 100vh;
            font-size: 16px;
        }
        
        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        
        .title, .subtitle, h1, h2, h3, h4 {
            font-family: 'Fredoka One', cursive !important;
            letter-spacing: 1px;
        }
        
        .box {
            border-radius: 25px !important;
            box-shadow: 0 15px 50px rgba(0,0,0,0.2) !important;
            border: 5px solid white;
        }
        
        .button {
            border-radius: 25px !important;
            font-family: 'Baloo 2', sans-serif !important;
            font-weight: 700 !important;
            font-size: 1.3em !important;
            padding: 1.5em 2.2em !important;
            border: 4px solid transparent !important;
            transition: all 0.3s ease !important;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .button.is-small {
            font-size: 0.9em !important;
            padding: 0.8em 1.2em !important;
        }
        
        .button.is-medium {
            font-size: 1.1em !important;
            padding: 1.2em 1.8em !important;
        }
        
        .button:hover {
            transform: scale(1.1) rotate(-2deg) !important;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3) !important;
        }
        
        .button.is-primary {
            background: linear-gradient(135deg, var(--kid-orange), var(--kid-pink)) !important;
            border-color: white !important;
        }
        
        .button.is-success {
            background: linear-gradient(135deg, var(--kid-green), var(--kid-cyan)) !important;
            border-color: white !important;
        }
        
        .button.is-info {
            background: linear-gradient(135deg, var(--kid-blue), var(--kid-purple)) !important;
            border-color: white !important;
        }
        
        .quiz-expression {
            font-size: 3em !important;
            font-weight: 800 !important;
            font-family: 'Fredoka One', cursive !important;
            color: #2d3748;
            text-shadow: 3px 3px 0px rgba(255,255,255,0.8);
            letter-spacing: 3px;
        }
        
        .option-choice {
            transition: all 0.3s ease;
            border-radius: 15px !important;
            font-size: 1.4em !important;
            border-width: 4px !important;
            font-weight: 700 !important;
        }
        
        .option-choice:hover {
            transform: translateY(-8px) scale(1.05) !important;
            box-shadow: 0 15px 30px rgba(0,0,0,0.25) !important;
        }
        
        input[type="radio"] {
            display: none;
        }
        
        input[type="radio"]:checked + span,
        input[type="radio"]:checked ~ div {
            color: white !important;
        }
        
        label:has(input[type="radio"]:checked) {
            background: linear-gradient(135deg, var(--kid-green), var(--kid-cyan)) !important;
            color: white !important;
            border-color: white !important;
            transform: scale(1.05) !important;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2) !important;
        }
        
        .progress {
            height: 25px !important;
            border-radius: 15px !important;
            border: 4px solid white;
        }
        
        .progress::-webkit-progress-value {
            background: linear-gradient(90deg, var(--kid-green), var(--kid-cyan)) !important;
            border-radius: 12px;
        }
        
        .tag {
            border-radius: 12px !important;
            font-size: 0.85em !important;
            padding: 0.5em 0.8em !important;
            font-weight: 600 !important;
        }
        
        .notification {
            border-radius: 25px !important;
            border: 4px solid white;
            font-size: 1.2em;
        }
        
        .input, .textarea {
            border-radius: 20px !important;
            border-width: 4px !important;
            font-family: 'Baloo 2', sans-serif;
            font-size: 1.3em !important;
        }
        
        .level-item {
            flex-wrap: wrap;
        }
        
        /* Flash Notifications */
        .flash-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            max-width: 500px;
            padding: 1.5rem;
            border-radius: 25px;
            box-shadow: 0 15px 50px rgba(0,0,0,0.3);
            border: 5px solid white;
            cursor: pointer;
            font-family: 'Baloo 2', sans-serif;
        }
        
        .flash-success {
            background: linear-gradient(135deg, var(--kid-green), var(--kid-cyan));
            color: white;
        }
        
        .flash-error {
            background: linear-gradient(135deg, #E74C3C, #C0392B);
            color: white;
        }
        
        .flash-info {
            background: linear-gradient(135deg, var(--kid-blue), var(--kid-purple));
            color: white;
        }
        
        .flash-warning {
            background: linear-gradient(135deg, var(--kid-yellow), var(--kid-orange));
            color: #2d3748;
        }
        
        @keyframes slideInDown {
            from {
                transform: translate3d(0, -100%, 0);
                opacity: 0;
            }
            to {
                transform: translate3d(0, 0, 0);
                opacity: 1;
            }
        }
        
        @keyframes fadeOut {
            from {
                opacity: 1;
            }
            to {
                opacity: 0;
                transform: translate3d(100%, 0, 0);
            }
        }
        
        @media (max-width: 768px) {
            body { font-size: 18px; }
            .quiz-expression { font-size: 3em !important; }
            .button { font-size: 1.1em !important; padding: 1.5em 2em !important; }
            
            .flash-notification {
                top: 10px;
                right: 10px;
                left: 10px;
                max-width: none;
            }
        }
    </style>
</head>
<body>
    <?= $this->element('user_selector', ['users' => $users ?? []]) ?>
    <section class="section">
        <div class="container">
            <?= $this->Flash->render() ?>
            <?= $this->fetch('content') ?>
        </div>
    </section>
</body>
</html>
