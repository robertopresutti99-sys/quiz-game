# 🏆 Quiz Game — JavaScript Challenge

Un'applicazione web moderna, interattiva e visivamente straordinaria per mettere alla prova le tue conoscenze sui fondamenti di **JavaScript**. 

Il progetto è realizzato in pura programmazione frontend (Vanilla JS) arricchito con un design futuristico in stile **Glassmorphism**, animazioni fluide e pieno supporto per la modalità chiara e scura.

---

## ✨ Funzionalità principali

- 📝 **18 Domande Avanzate**: Copre argomenti fondamentali come Scope, Hoisting, Chiusure, Async/Await, manipolazione del DOM, operatori di uguaglianza e altro.
- 🎨 **Design System Premium**:
  - Sfondo animato a rete sfumata (*animated gradient mesh*).
  - Componenti con effetto vetro sfocato (*glassmorphism*).
  - Micro-animazioni interattive (stati di hover dinamici, animazioni di shake per risposte errate e rimbalzo per quelle corrette).
- 🌓 **Tema Chiaro / Scuro Dinamico**: Cambia il tema con un click; la tua preferenza viene salvata in locale (`localStorage`) e si sincronizza automaticamente tra tutte le pagine.
- 📱 **Totalmente Responsive**: Ottimizzato per dispositivi mobile, tablet e desktop.
- 🚀 **Server di Sviluppo Moderno**: Integrazione con **Vite** per un'esperienza di sviluppo velocissima con Hot Module Replacement (HMR).

---

## 🛠️ Tecnologie Utilizzate

- **Core**: HTML5, JavaScript (ES6+)
- **Styling**: [Tailwind CSS v4 CDN](https://tailwindcss.com/) & CSS personalizzato ([design.css](design.css))
- **Font**: [Inter (Google Fonts)](https://fonts.google.com/)
- **Tooling**: [Vite](https://vitejs.dev/) come bundler e dev server

---

## 📂 Struttura del Progetto

```text
quiz-game/
├── assets/                  # Icone e risorse grafiche (es. favicon, loghi)
├── index.html               # Pagina di benvenuto/introduzione
├── main.html                # Interfaccia principale del gioco dei quiz
├── app.js                   # Logica dell'applicazione (gestione stato, domande, DOM)
├── design.css               # Regole CSS personalizzate per il design system
├── package.json             # Gestione delle dipendenze e degli script npm
├── .gitignore               # Esclusione file per il controllo di versione Git
└── .prettierrc              # Configurazione per la formattazione automatica del codice
```

---

## 🚀 Avvio Locale del Progetto

Per eseguire questo progetto sul tuo computer, assicurati di avere installato [Node.js](https://nodejs.org/).

1. **Clona o scarica la cartella del progetto** ed entra nella directory:
   ```bash
   cd quiz-game
   ```

2. **Installa le dipendenze di sviluppo (Vite)**:
   ```bash
   npm install
   ```

3. **Avvia il server di sviluppo locale**:
   ```bash
   npm run dev
   ```

   Il terminale ti fornirà un indirizzo locale (solitamente `http://localhost:5173`). Aprilo nel tuo browser per iniziare a giocare!

4. **Compilazione per la produzione** (opzionale):
   ```bash
   npm run build
   ```
   Questo comando genererà una cartella `dist/` pronta per essere ospitata su qualsiasi servizio di hosting statico (come GitHub Pages, Netlify o Vercel).

---

## 📄 Licenza

Questo progetto è distribuito sotto licenza MIT. Libero di essere utilizzato e modificato!

---

*Realizzato con il 💜 e JavaScript.*
