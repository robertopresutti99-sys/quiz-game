<?php
session_start();

// Determina se pre-selezionare la tab di registrazione in base ai parametri URL
$is_register_mode = isset($_GET['action']) && $_GET['action'] === 'register';
?>
<!DOCTYPE html>
<html lang="it" data-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Accedi o Registrati a CodeSprint per salvare i tuoi record.">
    <title>Accedi / Registrati — CodeSprint</title>
    <link rel="icon" type="image/png" href="./icons8-coding-48.png?v=2">
    <link rel="shortcut icon" href="./favicon.ico?v=2">

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <!-- Custom CSS (Statically compiled with Tailwind CLI) -->
    <link rel="stylesheet" href="dist/styles.css">
</head>

<body class="min-h-dvh bg-surface text-text-primary font-sans antialiased overflow-y-auto overflow-x-hidden">

    <!-- Fluid Aurora Background -->
    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none bg-surface" aria-hidden="true">
        <div class="absolute top-[-10%] left-[-10%] w-[50vw] h-[50vw] rounded-full bg-accent/15 blur-[120px] animate-aurora-blob-1"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[60vw] h-[60vw] rounded-full bg-brand/12 blur-[140px] animate-aurora-blob-2"></div>
        <div class="absolute top-[20%] left-[50%] w-[45vw] h-[45vw] rounded-full bg-danger/8 blur-[130px] animate-aurora-blob-3"></div>
        <div class="absolute bottom-[10%] left-[20%] w-[45vw] h-[45vw] rounded-full bg-success/10 blur-[130px] animate-aurora-blob-4"></div>
        <div class="absolute top-[40%] right-[10%] w-[50vw] h-[50vw] rounded-full bg-[oklch(0.80_0.18_75)]/8 blur-[120px] animate-aurora-blob-5"></div>
    </div>
    <div class="noise-overlay" aria-hidden="true"></div>

    <!-- Main layout -->
    <main class="relative z-10 min-h-dvh flex flex-col items-center justify-center px-4 py-8">

        <!-- Back to Dashboard button -->
        <a href="index.php"
            class="fixed top-5 left-5 z-50 px-4 h-11 rounded-full bg-surface-card border border-border-subtle backdrop-blur-md flex items-center justify-center gap-2 cursor-pointer transition-all duration-300 hover:scale-110 hover:border-brand/40 shadow-lg text-text-secondary hover:text-text-primary"
            aria-label="Torna al quiz">
            <svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span class="text-sm font-semibold">Indietro</span>
        </a>

        <!-- Centered Card Container -->
        <section class="quiz-card w-full max-w-md animate-slide-up">
            
            <!-- Tabs selection header -->
            <div class="flex border-b border-border-subtle mb-6 text-center">
                <button type="button" id="tab-login" 
                    class="flex-1 pb-3 text-sm font-bold border-b-2 transition-all duration-200 cursor-pointer <?= !$is_register_mode ? 'border-brand text-text-primary' : 'border-transparent text-text-secondary hover:text-text-primary' ?>">
                    Accedi
                </button>
                <button type="button" id="tab-register" 
                    class="flex-1 pb-3 text-sm font-bold border-b-2 transition-all duration-200 cursor-pointer <?= $is_register_mode ? 'border-brand text-text-primary' : 'border-transparent text-text-secondary hover:text-text-primary' ?>">
                    Registrati
                </button>
            </div>

            <!-- Error Alerts -->
            <?php if (isset($_SESSION['auth_error'])): ?>
                <div class="p-3 mb-6 rounded-xl bg-danger/10 border border-danger/30 text-sm text-danger font-semibold text-center backdrop-blur-sm animate-shake">
                    <?= htmlspecialchars($_SESSION['auth_error']) ?>
                    <?php unset($_SESSION['auth_error']); ?>
                </div>
            <?php endif; ?>

            <!-- Login Form -->
            <form id="form-login" action="auth" method="POST" class="space-y-4 <?= $is_register_mode ? 'hidden' : '' ?>">
                <input type="hidden" name="action" value="login">
                
                <div>
                    <label class="block text-xs font-semibold text-text-secondary uppercase tracking-wider mb-1.5">Username</label>
                    <input type="text" name="username" required placeholder="Inserisci il tuo username"
                        class="w-full px-4 py-3 rounded-xl bg-white/5 border border-border-subtle text-text-primary focus:outline-none focus:border-brand transition-all font-medium text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-text-secondary uppercase tracking-wider mb-1.5">Password</label>
                    <div class="relative">
                        <input type="password" id="login-password" name="password" required placeholder="Inserisci la tua password"
                            class="w-full pl-4 pr-16 py-3 rounded-xl bg-white/5 border border-border-subtle text-text-primary focus:outline-none focus:border-brand transition-all font-medium text-sm">
                        <button type="button" class="toggle-password absolute right-3 top-1/2 -translate-y-1/2 text-[10px] uppercase font-extrabold tracking-wider text-text-secondary hover:text-brand-light transition-all cursor-pointer select-none" data-target="login-password">
                            Mostra
                        </button>
                    </div>
                </div>

                <button type="submit" 
                    class="w-full py-3.5 px-6 mt-6 rounded-xl font-semibold text-white bg-gradient-to-r from-brand to-accent hover:brightness-110 active:scale-[0.98] transition-all duration-200 cursor-pointer shadow-lg shadow-brand/20">
                    Accedi all'Area Quiz →
                </button>
            </form>

            <!-- Register Form -->
            <form id="form-register" action="auth" method="POST" class="space-y-4 <?= !$is_register_mode ? 'hidden' : '' ?>">
                <input type="hidden" name="action" value="register">
                
                <div>
                    <label class="block text-xs font-semibold text-text-secondary uppercase tracking-wider mb-1.5">Scegli Username</label>
                    <input type="text" name="username" required placeholder="Scegli un username unico"
                        class="w-full px-4 py-3 rounded-xl bg-white/5 border border-border-subtle text-text-primary focus:outline-none focus:border-brand transition-all font-medium text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-text-secondary uppercase tracking-wider mb-1.5">Indirizzo Email</label>
                    <input type="email" name="email" required placeholder="Es: utente@esempio.com"
                        class="w-full px-4 py-3 rounded-xl bg-white/5 border border-border-subtle text-text-primary focus:outline-none focus:border-brand transition-all font-medium text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-text-secondary uppercase tracking-wider mb-1.5">Crea Password</label>
                    <div class="relative">
                        <input type="password" id="register-password" name="password" required placeholder="Minimo 6 caratteri"
                            class="w-full pl-4 pr-16 py-3 rounded-xl bg-white/5 border border-border-subtle text-text-primary focus:outline-none focus:border-brand transition-all font-medium text-sm">
                        <button type="button" class="toggle-password absolute right-3 top-1/2 -translate-y-1/2 text-[10px] uppercase font-extrabold tracking-wider text-text-secondary hover:text-brand-light transition-all cursor-pointer select-none" data-target="register-password">
                            Mostra
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-text-secondary uppercase tracking-wider mb-1.5">Conferma Password</label>
                    <div class="relative">
                        <input type="password" id="register-confirm-password" name="confirm_password" required placeholder="Ripeti la password"
                            class="w-full pl-4 pr-16 py-3 rounded-xl bg-white/5 border border-border-subtle text-text-primary focus:outline-none focus:border-brand transition-all font-medium text-sm">
                        <button type="button" class="toggle-password absolute right-3 top-1/2 -translate-y-1/2 text-[10px] uppercase font-extrabold tracking-wider text-text-secondary hover:text-brand-light transition-all cursor-pointer select-none" data-target="register-confirm-password">
                            Mostra
                        </button>
                    </div>
                </div>

                <button type="submit" 
                    class="w-full py-3.5 px-6 mt-6 rounded-xl font-semibold text-white bg-gradient-to-r from-brand to-accent hover:brightness-110 active:scale-[0.98] transition-all duration-200 cursor-pointer shadow-lg shadow-brand/20">
                    Crea Account e Gioca →
                </button>
            </form>

        </section>

        <!-- Footer -->
        <footer class="mt-8 text-center animate-fade-in">
            <p class="text-xs text-text-secondary/50">Realizzato con il 💜 e PHP</p>
        </footer>
    </main>

    <!-- Interactive Client Scripts -->
    <script>
        const tabLogin = document.getElementById('tab-login');
        const tabRegister = document.getElementById('tab-register');
        const formLogin = document.getElementById('form-login');
        const formRegister = document.getElementById('form-register');

        function selectLogin() {
            tabLogin.className = "flex-1 pb-3 text-sm font-bold border-b-2 transition-all duration-200 cursor-pointer border-brand text-text-primary";
            tabRegister.className = "flex-1 pb-3 text-sm font-bold border-b-2 transition-all duration-200 cursor-pointer border-transparent text-text-secondary hover:text-text-primary";
            formLogin.classList.remove('hidden');
            formRegister.classList.add('hidden');
        }

        function selectRegister() {
            tabRegister.className = "flex-1 pb-3 text-sm font-bold border-b-2 transition-all duration-200 cursor-pointer border-brand text-text-primary";
            tabLogin.className = "flex-1 pb-3 text-sm font-bold border-b-2 transition-all duration-200 cursor-pointer border-transparent text-text-secondary hover:text-text-primary";
            formRegister.classList.remove('hidden');
            formLogin.classList.add('hidden');
        }

        tabLogin.addEventListener('click', selectLogin);
        tabRegister.addEventListener('click', selectRegister);

        // Password visibility toggles
        const toggles = document.querySelectorAll('.toggle-password');
        toggles.forEach(btn => {
            btn.addEventListener('click', () => {
                const targetId = btn.getAttribute('data-target');
                const targetInput = document.getElementById(targetId);
                if (targetInput) {
                    if (targetInput.type === 'password') {
                        targetInput.type = 'text';
                        btn.textContent = 'Nascondi';
                    } else {
                        targetInput.type = 'password';
                        btn.textContent = 'Mostra';
                    }
                }
            });
        });
    </script>
</body>

</html>
