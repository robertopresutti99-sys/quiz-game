<?php session_start(); ?>
<!DOCTYPE html>
<html lang="it" data-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Quiz Game interattivo su JavaScript — metti alla prova le tue conoscenze!">
    <title>CodeSprint — JavaScript Challenge</title>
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

        <!-- Login/Profile Nav Wrapper (top-left) -->
        <div id="login-nav-wrapper" class="fixed top-5 left-5 z-50 flex items-center gap-2.5 transition-all duration-300">
            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="px-4 h-11 rounded-full bg-surface-card border border-border-subtle backdrop-blur-md flex items-center justify-center gap-2 shadow-lg text-text-secondary select-none">
                    <span class="text-xs font-semibold text-text-secondary">Ciao, <strong class="text-brand-light"><?= htmlspecialchars($_SESSION['username']) ?></strong> ⚡</span>
                </div>
                <a href="logout"
                    class="px-4 h-11 rounded-full bg-surface-card border border-border-subtle backdrop-blur-md flex items-center justify-center gap-2 cursor-pointer transition-all duration-300 hover:scale-115 hover:border-brand/40 shadow-lg text-text-secondary hover:text-text-primary"
                    aria-label="Esci dall'account">
                    <span class="text-sm font-semibold text-danger">Logout</span>
                </a>
            <?php else: ?>
                <a href="login" id="login-nav-btn"
                    class="px-4 h-11 rounded-full bg-surface-card border border-border-subtle backdrop-blur-md flex items-center justify-center gap-2 cursor-pointer transition-all duration-300 hover:scale-115 hover:border-brand/40 shadow-lg text-text-secondary hover:text-text-primary"
                    aria-label="Accedi o Registrati">
                    <svg class="w-4 h-4 text-accent" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                    </svg>
                    <span class="text-sm font-semibold">Accedi</span>
                </a>
            <?php endif; ?>
        </div>

        <!-- Home button (hidden on welcome screen, shown during quiz) -->
        <button type="button" id="home-btn"
            class="fixed top-5 left-5 z-50 px-4 h-11 rounded-full bg-surface-card border border-border-subtle backdrop-blur-md flex items-center justify-center gap-2 cursor-pointer transition-all duration-300 hover:scale-110 hover:border-brand/40 shadow-lg text-text-secondary hover:text-text-primary hidden"
            aria-label="Torna alla Home">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            <span class="text-sm font-semibold">Home</span>
        </button>

        <!-- Theme toggle -->
        <button type="button" id="theme-toggle"
            class="fixed top-5 right-5 z-50 w-11 h-11 rounded-full bg-surface-card border border-border-subtle backdrop-blur-md flex items-center justify-center cursor-pointer transition-all duration-300 hover:scale-110 hover:border-brand/40 shadow-lg"
            aria-label="Cambia tema">
            <svg id="icon-sun" class="w-5 h-5 text-text-secondary hidden" fill="none" stroke="currentColor"
                stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="5" />
                <path
                    d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42" />
            </svg>
            <svg id="icon-moon" class="w-5 h-5 text-text-secondary" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
            </svg>
        </button>

        <!-- Header -->
        <header class="mb-8 text-center animate-fade-in">
            <div
                class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-brand/10 border border-brand/20 mb-4">
                <span class="w-2 h-2 rounded-full bg-brand animate-pulse"></span>
                <span class="text-sm font-medium text-brand-light tracking-wide uppercase">Sfida JavaScript</span>
            </div>
            <h1 class="text-4xl sm:text-5xl font-black tracking-tight">
                <span class="bg-gradient-to-r from-brand via-accent to-brand-light bg-clip-text text-transparent">
                    CodeSprint
                </span>
            </h1>
            <p class="mt-2 text-text-secondary text-sm sm:text-base font-medium">Metti alla prova le tue conoscenze di
                JS</p>
        </header>

        <!-- Intro screen -->
        <section id="intro-screen" class="quiz-card w-full max-w-xl text-center animate-slide-up">
            <div class="mb-6">
                <img src="src/assets/icons8-javascript-96.png" alt="coding-48 copia"
                    class="mx-auto mb-4 w-16 h-16 object-contain ">
                <h2 class="text-2xl font-bold mb-2 text-text-primary">Pronto per la sfida?</h2>
                <p class="text-text-secondary text-sm sm:text-base leading-relaxed">
                    Testa le tue capacità e scopri se sei una capra o un vero ninja di JavaScript!
                    Scopriamo insieme i segreti e le fondamenta di JavaScript! ✌🏼🚀🔥
                </p>
            </div>

            <!-- Quiz details -->
            <div class="space-y-3 mb-8 text-left bg-white/5 p-4 rounded-xl border border-border-subtle">
                <div class="flex items-center gap-3">
                    <span class="text-accent text-lg">📝</span>
                    <span class="text-sm text-text-primary font-medium">Domande a risposta multipla</span>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-accent text-lg">⚡</span>
                    <span class="text-sm text-text-primary font-medium">Feedback immediato dopo il click</span>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-accent text-lg">🏆</span>
                    <span class="text-sm text-text-primary font-medium">Valutazione finale personalizzata con
                        emoji</span>
                </div>
            </div>

            <!-- Start buttons -->
            <div class="flex flex-col sm:flex-row gap-4 w-full mt-4">
                <button type="button" id="start-btn" class="retry-btn flex-1 justify-center">
                    <span>Quiz Classico</span>
                    <span>→</span>
                </button>
                <button type="button" id="daily-btn" class="retry-btn flex-1 justify-center">
                    <span>Sfida Giornaliera ⚡</span>
                    <span>→</span>
                </button>
            </div>
        </section>

        <!-- Quiz box (hidden initially) -->
        <!-- Quiz Main Container Wrapper -->
        <div class="flex flex-col lg:flex-row items-stretch justify-center gap-6 w-full max-w-4xl">
            <!-- Quiz box (hidden initially) -->
            <section id="quiz-box" class="quiz-card flex-1 max-w-xl animate-slide-up hidden">

                <!-- Progress bar -->
                <div class="mb-6">
                    <div class="flex items-center justify-between mb-2">
                        <span id="progress-label"
                            class="text-xs font-semibold text-text-secondary uppercase tracking-wider">Domanda 1 di
                            18</span>
                        <span id="score-label" class="text-xs font-semibold text-accent">Punti: 0</span>
                    </div>
                    <div class="w-full h-1.5 rounded-full bg-white/5 overflow-hidden">
                        <div id="progress-bar"
                            class="h-full rounded-full bg-gradient-to-r from-brand to-accent transition-all duration-500 ease-out">
                        </div>
                    </div>
                </div>

                <!-- Quiz active contents with slide transitions -->
                <div id="quiz-active-area" class="transition-all duration-200 ease-out transform">
                    <!-- Question -->
                    <div class="mb-6">
                        <div id="question-tags" class="flex flex-wrap gap-1.5 mb-2.5"></div>
                        <p id="question" class="text-lg sm:text-xl font-semibold leading-relaxed text-text-primary">
                            Caricamento...
                        </p>
                    </div>

                    <!-- Answers -->
                    <div id="answers-container" class="space-y-3">
                        <!-- Buttons injected by JS -->
                    </div>
                </div>

                <!-- Next button -->
                <button type="button" id="next-btn"
                    class="hidden mt-6 w-full py-3 px-6 rounded-xl font-semibold text-white bg-gradient-to-r from-brand to-accent hover:brightness-110 active:scale-[0.98] transition-all duration-200 cursor-pointer shadow-lg shadow-brand/20">
                    Successivo →
                </button>
            </section>

            <!-- Side Timer Widget -->
            <div id="side-timer"
                class="quiz-card flex flex-col items-center justify-center p-6 w-full lg:w-48 text-center hidden animate-fade-in">
                <span class="text-xs font-bold text-text-secondary uppercase tracking-widest mb-3">Tempo Sprint</span>
                <div id="side-timer-value"
                    class="text-4xl font-mono font-black text-brand-light tracking-wider drop-shadow-[0_0_10px_rgba(6,182,212,0.4)]">
                    00:00</div>
                <div
                    class="text-[10px] text-text-secondary mt-3 font-semibold tracking-wider uppercase bg-brand/10 px-2.5 py-1 rounded-full border border-brand/20">
                    Sprint In Corso</div>
            </div>
        </div>

        <!-- Score screen (hidden initially) -->
        <div id="score-container" class="hidden quiz-card w-full max-w-xl text-center animate-slide-up">
            <!-- Populated by JS -->
        </div>

        <!-- Previous Results History Card -->
        <section id="history-box" class="quiz-card w-full max-w-xl mt-8 animate-slide-up">
            <h2 class="text-lg font-bold text-text-primary mb-4 flex items-center gap-2">
                <span>📊</span> Cronologia Sprint
            </h2>
            <div id="history-list" class="space-y-3 max-h-60 overflow-y-auto pr-2 custom-scrollbar">
                <!-- Injected via app.js -->
            </div>
        </section>

        <!-- Footer -->
        <footer class="mt-8 text-center animate-fade-in">
            <p class="text-xs text-text-secondary/50">Realizzato con il 💜 & Apache Friends &copy; 2026
            </p>
        </footer>
    </main>

    <!-- App logic (loaded as ES Module) -->
    <script src="src/js/app.js" type="module" defer></script>
</body>

</html>