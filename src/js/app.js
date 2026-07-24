// 1. IMPORTAZIONE DEI DATI DEL QUIZ
import { quizData } from './questions.js';

// 2. LO STATO DELL'APPLICAZIONE
// Variabili "let" perché il loro valore cambierà durante il gioco
let currentQuestionIndex = 0; // Tiene traccia della domanda attuale
let score = 0;                // Punteggio del giocatore
let secondsElapsed = 0;       // Secondi trascorsi dall'avvio
let timerInterval = null;     // ID dell'intervallo del timer
let activeQuizData = [];      // Domande attive (tutte o selezione giornaliera)
let quizMode = 'Classico';    // Modalità attiva
let databaseQuestions = [];   // Array per contenere le domande caricate asincronamente dal JSON

// Caricamento asincrono delle domande dal database JSON
async function loadDatabaseQuestions() {
    try {
        const response = await fetch('api/questions');
        if (!response.ok) throw new Error('Impossibile caricare il database JSON');
        databaseQuestions = await response.json();
        console.log('Database domande caricato con successo:', databaseQuestions.length);
    } catch (error) {
        console.warn('Errore nel caricamento del file remoto, utilizzo fallback locale:', error);
        databaseQuestions = [...quizData]; // fallback su questions.js in caso di errore
    }
}

// 3. ELEMENTI DEL DOM
// Selezioniamo gli elementi HTML in cui andremo a inserire i dati dinamicamente 
const questionElement = document.getElementById('question');
const answersContainer = document.getElementById('answers-container');
const nextButton = document.getElementById('next-btn');
const scoreContainer = document.getElementById('score-container');
const progressBar = document.getElementById('progress-bar');
const progressLabel = document.getElementById('progress-label');
const scoreLabelEl = document.getElementById('score-label');
const sideTimerEl = document.getElementById('side-timer');
const sideTimerValueEl = document.getElementById('side-timer-value');

// 4. FUNZIONE PRINCIPALE: Mostra la domanda corrente
function loadQuestion() {
    // Svuotiamo il contenitore delle risposte della domanda precedente
    answersContainer.innerHTML = '';

    // Prendiamo i dati della domanda corrente dall'array 
    const currentQuiz = activeQuizData[currentQuestionIndex];

    // Renderizzazione dei tag associati alla domanda
    const tagsContainer = document.getElementById('question-tags');
    if (tagsContainer) {
        tagsContainer.innerHTML = '';
        if (currentQuiz.tags && currentQuiz.tags.length > 0) {
            currentQuiz.tags.forEach(tag => {
                const tagSpan = document.createElement('span');
                tagSpan.className = 'px-2 py-0.5 rounded text-[10px] bg-brand/10 border border-brand/20 text-brand-light font-semibold uppercase tracking-wider';
                tagSpan.innerText = `#${tag}`;
                tagsContainer.appendChild(tagSpan);
            });
        }
    }

    // Inseriamo il testo della domanda nell'HTML 
    questionElement.innerText = currentQuiz.question;

    // Aggiorniamo la progress bar e i label
    const progress = ((currentQuestionIndex + 1) / activeQuizData.length) * 100;
    progressBar.style.width = `${progress}%`;
    progressLabel.innerText = `Domanda ${currentQuestionIndex + 1} di ${activeQuizData.length}`;
    scoreLabelEl.innerText = `Punti: ${score}`;

    // Generiamo i bottoni per le risposte ciclando l'array delle opzioni 
    currentQuiz.answers.forEach((answer, index) => {
        const button = document.createElement('button'); // Creiamo il bottone

        const letter = String.fromCharCode(65 + index); // 'A', 'B', 'C', 'D'
        button.innerHTML = `
            <span class="answer-badge">${letter}</span>
            <span class="answer-text">${answer}</span>
        `;

        // Usiamo la classe CSS custom per lo stile del bottone
        button.className = 'answer-btn group';

        // Aggiungiamo l'evento click a ogni singola risposta 
        button.addEventListener('click', () => selectAnswer(index, button));

        answersContainer.appendChild(button); // Appendiamo il bottone al contenitore [cite: 9]
    });

    // Nascondiamo il bottone "Successivo" finché l'utente non risponde
    nextButton.classList.add('hidden');
}

// 5. FUNZIONE GESTIONE CLICK RISPOSTA
function selectAnswer(selectedIndex, clickedButton) {
    const currentQuiz = activeQuizData[currentQuestionIndex];

    // Controllo del flusso: la risposta è corretta? 
    if (selectedIndex === currentQuiz.correct) {
        score++; // Incrementiamo lo score 
        clickedButton.classList.add('correct');
    } else {
        clickedButton.classList.add('wrong');

        // Mostra all'utente qual era la risposta corretta
        const allButtons = answersContainer.querySelectorAll('button');
        allButtons[currentQuiz.correct].classList.add('correct');
    }

    // Aggiorniamo il label del punteggio
    scoreLabelEl.innerText = `Punti: ${score}`;

    // Disabilitiamo tutti i bottoni delle risposte dopo il click per evitare cheat
    const allButtons = answersContainer.querySelectorAll('button');
    allButtons.forEach(btn => btn.disabled = true);

    // Mostriamo il bottone per andare avanti
    nextButton.classList.remove('hidden');
}

// 6. EVENTO CLICK SUL BOTTONE "SUCCESSIVO" 
nextButton.addEventListener('click', () => {
    const activeArea = document.getElementById('quiz-active-area');
    if (activeArea) {
        // Applica l'effetto slide out verso sinistra
        activeArea.classList.add('slide-out-left');
        setTimeout(() => {
            currentQuestionIndex++;
            if (currentQuestionIndex < activeQuizData.length) {
                loadQuestion();
                // Prepara l'area spostandola a destra e rimuovendo lo slide out
                activeArea.classList.remove('slide-out-left');
                activeArea.classList.add('slide-in-right');

                // Forza il reflow per caricare il posizionamento iniziale
                activeArea.offsetHeight;

                // Rimuovi la classe per far scivolare la domanda al centro
                activeArea.classList.remove('slide-in-right');
            } else {
                activeArea.classList.remove('slide-out-left');
                showResults();
            }
        }, 220); // durata allineata alla transizione di 200ms
    } else {
        // Fallback classico se il contenitore DOM non è presente
        currentQuestionIndex++;
        if (currentQuestionIndex < activeQuizData.length) {
            loadQuestion();
        } else {
            showResults();
        }
    }
});

// Funzione per generare una pioggia/esplosione di stelle colorate (Particle Burst)
function triggerStarsExplosion() {
    const container = document.createElement('div');
    container.className = 'fixed inset-0 pointer-events-none z-[9999] overflow-hidden';
    document.body.appendChild(container);

    const colors = [
        'oklch(0.65 0.28 270)', // brand
        'oklch(0.72 0.22 190)', // accent
        'oklch(0.72 0.19 155)', // success
        'oklch(0.80 0.18 75)',  // amber
        'oklch(0.62 0.22 25)'   // danger
    ];

    for (let i = 0; i < 40; i++) {
        const star = document.createElement('div');
        star.innerText = '✦';
        star.style.position = 'absolute';
        star.style.left = '50%';
        star.style.top = '50%';
        star.style.fontSize = `${Math.random() * 20 + 12}px`;
        star.style.color = colors[Math.floor(Math.random() * colors.length)];
        star.style.userSelect = 'none';
        star.style.pointerEvents = 'none';

        const angle = Math.random() * Math.PI * 2;
        const velocity = Math.random() * 320 + 180;
        const vx = Math.cos(angle) * velocity;
        const vy = Math.sin(angle) * velocity;

        container.appendChild(star);

        let startTime = null;
        function animate(timestamp) {
            if (!startTime) startTime = timestamp;
            const progress = (timestamp - startTime) / 1000;

            if (progress < 1.2) {
                const x = vx * progress;
                const y = vy * progress + 0.5 * 280 * progress * progress; // gravità

                star.style.transform = `translate(calc(-50% + ${x}px), calc(-50% + ${y}px)) rotate(${progress * 720}deg)`;
                star.style.opacity = 1 - progress / 1.2;
                requestAnimationFrame(animate);
            } else {
                star.remove();
            }
        }
        requestAnimationFrame(animate);
    }

    setTimeout(() => container.remove(), 1500);
}

// 7. FUNZIONE FINE QUIZ: Mostra il punteggio 
function showResults() {
    stopTimer(); // Ferma il cronometro

    // Nascondiamo l'area delle domande, il timer laterale e mostriamo la schermata finale 
    document.getElementById('quiz-box').classList.add('hidden');
    sideTimerEl.classList.add('hidden');
    scoreContainer.classList.remove('hidden');

    // Determiniamo l'emoji in base al punteggio
    const percentage = (score / activeQuizData.length) * 100;

    // Se il punteggio è alto, attiva l'esplosione di stelle trionfale!
    if (percentage >= 66) {
        triggerStarsExplosion();
        setTimeout(triggerStarsExplosion, 350); // seconda ondata
    }
    let emoji = '🤔';
    let message = 'Puoi fare di meglio!';
    if (percentage === 100) {
        emoji = '🏆';
        message = 'Perfetto! Sei tutto javascript!';
    } else if (percentage >= 66) {
        emoji = '💪🏼';
        message = 'DAI UOMO 😡! Puoi fare di meglio!';
    } else if (percentage >= 33) {
        emoji = '😤';
        message = 'SEI UNA CAPRA CAPRA, CAPRA IGNORANTE!';
    }

    const timeFormatted = formatTime(secondsElapsed);
    const rank = calculateSprintRank(score, secondsElapsed);

    // Inseriamo il testo del punteggio finale con statistiche e Sprint Rank
    scoreContainer.innerHTML = `
        <div class="score-emoji mb-4">${emoji}</div>
        <h2 class="text-2xl font-bold mb-1 text-text-primary">Quiz Completato!</h2>
        <p class="text-text-secondary text-sm mb-4">${message}</p>
        
        <div class="space-y-2 mb-6 max-w-sm mx-auto bg-white/5 p-4 rounded-xl border border-border-subtle text-left">
            <div class="flex justify-between items-center text-sm">
                <span class="text-text-secondary">Punteggio:</span>
                <span class="font-bold text-accent">${score}/${activeQuizData.length}</span>
            </div>
            <div class="flex justify-between items-center text-sm">
                <span class="text-text-secondary">Tempo Impiegato:</span>
                <span class="font-bold text-text-primary font-mono">${timeFormatted}</span>
            </div>
            <div class="flex justify-between items-center text-sm">
                <span class="text-text-secondary">Sprint Rank:</span>
                <span class="font-bold text-brand-light">${rank.class}</span>
            </div>
            <p class="text-xs text-text-secondary/80 mt-2 italic text-center w-full block border-t border-white/5 pt-2">${rank.desc}</p>
        </div>

        <button id="retry-btn" class="retry-btn w-full justify-center">
            <span>Riprova Lo Sprint</span>
            <span>→</span>
        </button>
    `;
    document.getElementById('retry-btn').addEventListener('click', () => {
        startQuiz(quizMode === 'Classico' ? 'classic' : 'daily');
    });

    // Salva il punteggio in localStorage e aggiorna la cronologia
    saveResult(score, secondsElapsed, rank.class);

    // Scorriamo automaticamente verso la cronologia dei risultati
    setTimeout(() => {
        const historyBox = document.getElementById('history-box');
        if (historyBox) {
            historyBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    }, 350);
}

// --- LOGICA TIMER & SPRINT RANK CON START TIMER ---
function startTimer() {
    stopTimer(); // Evita timer duplicati in esecuzione
    secondsElapsed = 0;
    sideTimerValueEl.innerText = "00:00";
    timerInterval = setInterval(() => {
        secondsElapsed++;
        const minutes = Math.floor(secondsElapsed / 60);
        const seconds = secondsElapsed % 60;
        const mm = String(minutes).padStart(2, '0');
        const ss = String(seconds).padStart(2, '0');
        sideTimerValueEl.innerText = `${mm}:${ss}`;

        // Effetto micro-pulse animato sui secondi
        sideTimerValueEl.style.transform = 'scale(1.08)';
        sideTimerValueEl.style.transition = 'transform 0.1s ease-out';
        setTimeout(() => {
            sideTimerValueEl.style.transform = 'scale(1)';
        }, 120);
    }, 1000);
}

// FERMA IL CRONOMETRO: si ferma non appena viene completata l'ultima domanda
function stopTimer() {
    if (timerInterval) {
        clearInterval(timerInterval);
        timerInterval = null;
    }
}

function formatTime(totalSeconds) {
    const minutes = Math.floor(totalSeconds / 60);
    const seconds = totalSeconds % 60;
    if (minutes > 0) {
        return `${minutes}m ${seconds}s`;
    }
    return `${seconds}s`;
}

function calculateSprintRank(scoreVal, totalSeconds) {
    const totalQuestions = activeQuizData.length;
    const correctPercent = (scoreVal / totalQuestions) * 100;

    if (correctPercent >= 85 && totalSeconds < 45) {
        return {
            class: "Classe S (Super-Sonic) 🏆",
            desc: "Sei un fulmine! Un vero ninja di JavaScript!"
        };
    } else if (correctPercent >= 70 && totalSeconds < 90) {
        return {
            class: "Classe A (Sprint Master) 🚀",
            desc: "Impressionante! Veloce e molto accurato!"
        };
    } else if (totalSeconds < 150) {
        return {
            class: "Classe B (Celerità) 🏎️",
            desc: "Ottima velocità e buone basi!"
        };
    } else {
        return {
            class: "Classe C (Non ancora saggio) 🐢",
            desc: "Ottima precisione, ma puoi spingere di più sulla velocità!"
        };
    }
}

// 8. GESTIONE SCHERMATE E AVVIO DEL QUIZ (SPA)
const startButton = document.getElementById('start-btn');
const dailyButton = document.getElementById('daily-btn');
const introScreen = document.getElementById('intro-screen');
const homeButton = document.getElementById('home-btn');

function getSeededRandom(seed) {
    return function () {
        seed = (seed * 9301 + 49297) % 233280;
        return seed / 233280;
    };
}

function getDailyQuestions() {
    const today = new Date();
    const seed = today.getFullYear() * 10000 + (today.getMonth() + 1) * 100 + today.getDate();
    const rng = getSeededRandom(seed);

    // Shuffle and slice 10
    const shuffled = [...databaseQuestions];
    for (let i = shuffled.length - 1; i > 0; i--) {
        const j = Math.floor(rng() * (i + 1));
        [shuffled[i], shuffled[j]] = [shuffled[j], shuffled[i]];
    }
    return shuffled.slice(0, 10);
}

async function startQuiz(mode) {
    // Se le domande del database JSON non sono ancora state caricate, le attendiamo
    if (databaseQuestions.length === 0) {
        await loadDatabaseQuestions();
    }

    quizMode = mode === 'daily' ? 'Sfida Giornaliera ⚡' : 'Classico';
    activeQuizData = mode === 'daily' ? getDailyQuestions() : [...databaseQuestions];

    introScreen.classList.add('hidden');
    scoreContainer.classList.add('hidden');
    document.getElementById('quiz-box').classList.remove('hidden');
    sideTimerEl.classList.remove('hidden'); // Mostra il timer laterale
    homeButton.classList.remove('hidden');

    // Nasconde il pannello di login durante il gioco
    const loginNav = document.getElementById('login-nav-wrapper');
    if (loginNav) loginNav.classList.add('hidden');

    // Resetta lo stato del quiz ad ogni avvio
    currentQuestionIndex = 0;
    score = 0;
    startTimer(); // Avvia il cronometro
    loadQuestion();

    // Aggiorna l'etichetta del timer laterale
    const modeLabelEl = sideTimerEl.querySelector('div:last-child');
    if (modeLabelEl) {
        modeLabelEl.innerText = mode === 'daily' ? 'Sfida Giornaliera' : 'Sprint Classico';
    }
}

function goHome() {
    document.getElementById('quiz-box').classList.add('hidden');
    sideTimerEl.classList.add('hidden'); // Nasconde il timer laterale
    scoreContainer.classList.add('hidden');
    introScreen.classList.remove('hidden');
    homeButton.classList.add('hidden');
    stopTimer(); // Ferma il cronometro se si torna alla home

    // Mostra nuovamente il pannello di login sulla landing page
    const loginNav = document.getElementById('login-nav-wrapper');
    if (loginNav) loginNav.classList.remove('hidden');
}

if (startButton) startButton.addEventListener('click', () => startQuiz('classic'));
if (dailyButton) dailyButton.addEventListener('click', () => startQuiz('daily'));
if (homeButton) homeButton.addEventListener('click', goHome);

// 9. THEME TOGGLE — Switch tra tema scuro e chiaro
const themeToggle = document.getElementById('theme-toggle');
const iconSun = document.getElementById('icon-sun');
const iconMoon = document.getElementById('icon-moon');

// Carichiamo la preferenza salvata (se esiste)
const savedTheme = localStorage.getItem('quiz-theme');
if (savedTheme) {
    document.documentElement.setAttribute('data-theme', savedTheme);
    updateThemeIcon(savedTheme);
}

themeToggle.addEventListener('click', () => {
    const currentTheme = document.documentElement.getAttribute('data-theme');
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

    document.documentElement.setAttribute('data-theme', newTheme);
    localStorage.setItem('quiz-theme', newTheme);
    updateThemeIcon(newTheme);
});

function updateThemeIcon(theme) {
    if (theme === 'light') {
        iconSun.classList.remove('hidden');
        iconMoon.classList.add('hidden');
    } else {
        iconSun.classList.add('hidden');
        iconMoon.classList.remove('hidden');
    }
}

// --- SPRINT ATTEMPT HISTORY LOG (LOCALSTORAGE) ---
function saveResult(scoreVal, totalSeconds, rankClass) {
    const history = JSON.parse(localStorage.getItem('codesprint_history') || '[]');
    const newRecord = {
        date: new Date().toLocaleString('it-IT', { dateStyle: 'short', timeStyle: 'short' }),
        score: scoreVal,
        totalQuestions: activeQuizData.length,
        time: formatTime(totalSeconds),
        rank: rankClass,
        mode: quizMode
    };

    history.unshift(newRecord);

    if (history.length > 10) {
        history.pop();
    }

    localStorage.setItem('codesprint_history', JSON.stringify(history));
    renderHistory();
}

function renderHistory() {
    const historyList = document.getElementById('history-list');
    if (!historyList) return;

    const history = JSON.parse(localStorage.getItem('codesprint_history') || '[]');

    if (history.length === 0) {
        historyList.innerHTML = `
            <div class="text-center py-6 text-sm text-text-secondary/60">
                Nessun tentativo precedente. Completa il quiz per iniziare a tracciare la tua cronologia sprint!
            </div>
        `;
        return;
    }

    historyList.innerHTML = history.map((record, index) => `
        <div class="flex items-center justify-between p-3 rounded-xl border border-border-subtle bg-white/5 text-sm transition-all duration-200 hover:bg-white/10 ${index === 0 ? 'border-brand/40 shadow-sm shadow-brand/10' : ''}">
            <div class="flex flex-col gap-1">
                <span class="text-xs text-text-secondary flex items-center gap-1.5">
                    <span>${record.date}</span>
                    <span class="px-1.5 py-0.5 rounded text-[10px] bg-white/10 font-medium">${record.mode || 'Classico'}</span>
                </span>
                <span class="font-semibold text-text-primary">Sprint Rank: <span class="text-brand-light">${record.rank}</span></span>
            </div>
            <div class="text-right">
                <div class="font-bold text-accent">${record.score}/${record.totalQuestions}</div>
                <div class="text-xs text-text-secondary font-mono">${record.time}</div>
            </div>
        </div>
    `).join('');
}

// Inizializza la cronologia e avvia il caricamento delle domande dal database JSON
renderHistory();
loadDatabaseQuestions();