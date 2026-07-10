// 1. IMPORTAZIONE DEI DATI DEL QUIZ
import { quizData } from './questions.js';

// 2. LO STATO DELL'APPLICAZIONE
// Variabili "let" perché il loro valore cambierà durante il gioco
let currentQuestionIndex = 0; // Tiene traccia della domanda attuale
let score = 0;                // Punteggio del giocatore
let secondsElapsed = 0;       // Secondi trascorsi dall'avvio
let timerInterval = null;     // ID dell'intervallo del timer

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
    const currentQuiz = quizData[currentQuestionIndex];

    // Inseriamo il testo della domanda nell'HTML 
    questionElement.innerText = currentQuiz.question;

    // Aggiorniamo la progress bar e i label
    const progress = ((currentQuestionIndex + 1) / quizData.length) * 100;
    progressBar.style.width = `${progress}%`;
    progressLabel.innerText = `Domanda ${currentQuestionIndex + 1} di ${quizData.length}`;
    scoreLabelEl.innerText = `Punti: ${score}`;

    // Generiamo i bottoni per le risposte ciclando l'array delle opzioni 
    currentQuiz.answers.forEach((answer, index) => {
        const button = document.createElement('button'); // Creiamo il bottone [cite: 9]
        button.innerText = answer;

        // Usiamo la classe CSS custom per lo stile del bottone
        button.className = 'answer-btn';

        // Aggiungiamo l'evento click a ogni singola risposta 
        button.addEventListener('click', () => selectAnswer(index, button));

        answersContainer.appendChild(button); // Appendiamo il bottone al contenitore [cite: 9]
    });

    // Nascondiamo il bottone "Successivo" finché l'utente non risponde
    nextButton.classList.add('hidden');
}

// 5. FUNZIONE GESTIONE CLICK RISPOSTA
function selectAnswer(selectedIndex, clickedButton) {
    const currentQuiz = quizData[currentQuestionIndex];

    // Controllo del flusso: la risposta è corretta? [cite: 28]
    if (selectedIndex === currentQuiz.correct) {
        score++; // Incrementiamo lo score [cite: 30]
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
    currentQuestionIndex++; // Passiamo alla prossima domanda [cite: 30]

    if (currentQuestionIndex < quizData.length) {
        loadQuestion(); // C'è un'altra domanda, caricala
    } else {
        showResults(); // Fine del quiz, mostra i risultati 
    }
});

// 7. FUNZIONE FINE QUIZ: Mostra il punteggio 
function showResults() {
    stopTimer(); // Ferma il cronometro

    // Nascondiamo l'area delle domande, il timer laterale e mostriamo la schermata finale 
    document.getElementById('quiz-box').classList.add('hidden');
    sideTimerEl.classList.add('hidden');
    scoreContainer.classList.remove('hidden');

    // Determiniamo l'emoji in base al punteggio
    const percentage = (score / quizData.length) * 100;
    let emoji = '🤔';
    let message = 'Puoi fare di meglio!';
    if (percentage === 100) {
        emoji = '🏆';
        message = 'Perfetto! Sei tutto javascript!';
    } else if (percentage >= 66) {
        emoji = '🎉';
        message = 'DAI UOMO 😡! Puoi fare di meglio!';
    } else if (percentage >= 33) {
        emoji = '💪';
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
                <span class="font-bold text-accent">${score}/${quizData.length}</span>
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
    document.getElementById('retry-btn').addEventListener('click', startQuiz);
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
    const totalQuestions = quizData.length;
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
            class: "Classe C (Saggio con Calma) 🐢",
            desc: "Ottima precisione, ma puoi spingere di più sulla velocità!"
        };
    }
}

// 8. GESTIONE SCHERMATE E AVVIO DEL QUIZ (SPA)
const startButton = document.getElementById('start-btn');
const introScreen = document.getElementById('intro-screen');
const homeButton = document.getElementById('home-btn');

function startQuiz() {
    introScreen.classList.add('hidden');
    scoreContainer.classList.add('hidden');
    document.getElementById('quiz-box').classList.remove('hidden');
    sideTimerEl.classList.remove('hidden'); // Mostra il timer laterale
    homeButton.classList.remove('hidden');

    // Resetta lo stato del quiz ad ogni avvio
    currentQuestionIndex = 0;
    score = 0;
    startTimer(); // Avvia il cronometro
    loadQuestion();
}

function goHome() {
    document.getElementById('quiz-box').classList.add('hidden');
    sideTimerEl.classList.add('hidden'); // Nasconde il timer laterale
    scoreContainer.classList.add('hidden');
    introScreen.classList.remove('hidden');
    homeButton.classList.add('hidden');
    stopTimer(); // Ferma il cronometro se si torna alla home
}

if (startButton) startButton.addEventListener('click', startQuiz);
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