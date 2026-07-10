// I DATI DEL QUIZ: Un array di oggetti
// Ogni oggetto ha una domanda, le opzioni e l'indice della risposta corretta
export const quizData = [
    {
        question: "Quale keyword si usa per dichiarare una variabile che non può essere riassegnata?",
        answers: ["let", "var", "const", "set"],
        correct: 2 // Corrisponde a "const"
    },
    {
        question: "Quale metodo degli array crea un nuovo array filtrando gli elementi?",
        answers: [".map()", ".filter()", ".reduce()", ".forEach()"],
        correct: 1 // Corrisponde a ".filter()"
    },
    {
        question: "Cosa significa che JavaScript è single-threaded?",
        answers: [
            "Esegue più istruzioni in parallelo",
            "Può essere usato solo sul frontend",
            "Esegue un'operazione alla volta",
            "Non supporta le funzioni"
        ],
        correct: 2 // Corrisponde a "Esegue un'operazione alla volta"
    },
    {
        question: "Quale costrutto JavaScript gestisce eccezioni ed operazioni di fallback?",
        answers: ["if/else", "for-loop", "switch-case", "try-catch"],
        correct: 3 // Corrisponde a "try-catch"
    },
    {
        question: "Quale operatore restituisce true se due operandi sono uguali e dello stesso tipo?",
        answers: ["==", "!=", "===", "!=="],
        correct: 2 // Corrisponde a "===" 
    },
    {
        question: "Come si definisce una funzione arrow in JavaScript?",
        answers: ["function myFunc()", "const myFunc = () =>", "def myFunc():", "myFunc =>"],
        correct: 1 // Corrisponde a "const myFunc = () =>" 
    },
    {
        question: "Quale keyword viene usata per ritornare un valore da una funzione?",
        answers: ["return", "yield", "break", "continue"],
        correct: 0 // Corrisponde a "return"
    },
    {
        question: "Cosa restituisce l'operatore 'typeof null' in JavaScript?",
        answers: ["'object'", "'null'", "'undefined'", "'primitive'"],
        correct: 0 // Corrisponde a "'object'"
    },
    {
        question: "Quale operatore viene utilizzato per aggiungere due operandi?",
        answers: ["-", "*", "+", "/"],
        correct: 2 // Corrisponde a "+"
    },
    {
        question: "Quale metodo si usa per convertire una stringa in un array?",
        answers: [".split()", ".slice()", ".splice()", ".join()"],
        correct: 0 // Corrisponde a ".split()"
    },
    {
        question: "Quale di queste dichiarazioni di variabile è soggetta a hoisting e può essere usata prima di essere definita?",
        answers: ["var", "let", "const", "Nessuna delle precedenti"],
        correct: 0 // Corrisponde a "var"
    },
    {
        question: "Quale carattere viene utilizzato per definire i Template Literals (stringhe interpolate) in JavaScript?",
        answers: ["Doppio apice (\")", "Singolo apice (\')", "Backtick (\`)", "Virgola (,)"],
        correct: 2 // Corrisponde a "Backtick (`)"
    },
    {
        question: "Cosa restituisce sempre una funzione dichiarata con la keyword 'async'?",
        answers: ["Un oggetto generico", "Una Promise", "Un valore booleano", "undefined"],
        correct: 1 // Corrisponde a "Una Promise"
    },
    {
        question: "Quale dei seguenti valori NON è considerato 'falsy' in JavaScript?",
        answers: ["0", "\"\" (stringa vuota)", "[] (array vuoto)", "undefined"],
        correct: 2 // Corrisponde a "[] (array vuoto)"
    },
    {
        question: "Quale operatore viene usato per copiare o unire array e oggetti (Spread Operator)?",
        answers: ["...", "&&", "++", "::"],
        correct: 0 // Corrisponde a "..."
    },
    {
        question: "All'interno di un metodo di un oggetto, a cosa si riferisce solitamente la keyword 'this'?",
        answers: ["Al documento HTML", "Alla funzione globale window", "All'oggetto stesso che ospita il metodo", "A undefined"],
        correct: 2 // Corrisponde all'oggetto stesso
    },
    {
        question: "Quale metodo del DOM viene utilizzato per selezionare un elemento tramite il suo selettore CSS?",
        answers: ["document.getElementById()", "document.querySelector()", "document.getElementsByTagName()", "document.cssSelect()"],
        correct: 1 // Corrisponde a "document.querySelector()"
    },
    {
        question: "Quale metodo globale viene utilizzato per convertire un valore JavaScript in una stringa JSON?",
        answers: ["JSON.parse()", "JSON.stringify()", "JSON.toString()", "Object.toJSON()"],
        correct: 1 // Corrisponde a "JSON.stringify()"
    },
    {
        question: "Cosa restituisce l'espressione '[] == ![]' in JavaScript?",
        answers: ["true", "false", "TypeError", "undefined"],
        correct: 0 // ![] è false, [] viene convertito a primitiva "" e quindi a 0; 0 == 0 è true.
    },
    {
        question: "Quale metodo di Object previene l'aggiunta o eliminazione di proprietà ma permette di modificare quelle esistenti?",
        answers: ["Object.freeze()", "Object.seal()", "Object.preventExtensions()", "Object.lock()"],
        correct: 1 // Object.seal() sigilla l'oggetto ma permette la modifica dei valori esistenti
    }
];
