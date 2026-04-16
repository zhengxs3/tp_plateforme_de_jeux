document.addEventListener('DOMContentLoaded', function () {

    // Récupération des éléments DOM
    const palette = document.querySelectorAll('.color-choice');
    const guessSlots = document.querySelectorAll('.guess-slot');
    const validateBtn = document.getElementById('validate-btn');
    const scoreValue = document.getElementById('score-value');
    const startBtn = document.getElementById('start-btn');
    const startArea = document.getElementById('start-area');
    const resultRowContainer = document.getElementById('result-row');

    // Palette de couleurs disponibles
    const colors = ['red', 'yellow', 'dodgerblue', 'limegreen', 'orange', 'purple', 'black'];

    // État du jeu
    let selectedColor = null;
    let currentGuess = ['', '', '', ''];
    let score = 0;
    let gameStarted = false;
    let secretCode = [];

    // Générer un code secret aléatoire
    function generateSecretCode() {
        const code = [];
        for (let i = 0; i < 4; i++) {
            const randomIndex = Math.floor(Math.random() * colors.length);
            code.push(colors[randomIndex]);
        }
        return code;
    }

    // 5. Démarrer le jeu
    startBtn.addEventListener('click', function () {
        gameStarted = true;
        startArea.classList.add('hidden');

        // Générer le code après le clic
        secretCode = generateSecretCode();
        console.log('Code secret :', secretCode);

        score = 0;
        scoreValue.textContent = score;

        resetGuessRow();
        resultRowContainer.innerHTML = '';
    });

    // Sélection de la couleur
    palette.forEach(circle => {
        circle.addEventListener('click', function () {
            if (!gameStarted) {
                alert('Veuillez d\'abord démarrer le jeu');
                return;
            }

            selectedColor = this.dataset.color;

            palette.forEach(c => c.style.outline = 'none');

            this.style.outline = '3px solid black';
        });
    });

    // Cliquer pour remplir une case
    guessSlots.forEach(slot => {
        slot.addEventListener('click', function () {
            if (!gameStarted) {
                alert('Veuillez d\'abord démarrer le jeu');
                return;
            }

            if (!selectedColor) {
                alert('Veuillez sélectionner une couleur');
                return;
            }

            const index = parseInt(this.dataset.index, 10);
            currentGuess[index] = selectedColor;
            this.style.background = selectedColor;
        });
    });

    // Valider la tentative
    validateBtn.addEventListener('click', function () {
        if (!gameStarted) {
            alert('Veuillez d\'abord démarrer le jeu');
            return;
        }

        if (currentGuess.some(color => color === '')) {
            alert('Veuillez remplir les 4 cases');
            return;
        }

        console.log('Tentative du joueur :', currentGuess);

        const newRow = document.createElement('div');
        newRow.className = 'row-circles result-row';

        // Affichage de la tentative
        for (let i = 0; i < 4; i++) {
            const guessCircle = document.createElement('div');
            guessCircle.className = 'circle-2 guess-result';
            guessCircle.style.background = currentGuess[i];
            newRow.appendChild(guessCircle);
        }

        // Indices
        for (let i = 0; i < 4; i++) {
            const hintCircle = document.createElement('div');
            hintCircle.className = 'circle-1 hint-slot';
            hintCircle.style.background = 'var(--gris)';

            if (currentGuess[i] === secretCode[i]) {
                hintCircle.style.background = 'black';
            }

            newRow.appendChild(hintCircle);
        }

        resultRowContainer.prepend(newRow);

        score++;
        scoreValue.textContent = score;

        const isWin = currentGuess.every((color, index) => color === secretCode[index]);

        if (isWin) {
            alert(`Bravo ! Vous avez trouvé en ${score} essais`);
            gameStarted = false;
            startArea.classList.remove('hidden');
            startBtn.textContent = 'Recommencer';
        }

        resetGuessRow();
    });

    // Réinitialisation
    function resetGuessRow() {
        currentGuess = ['', '', '', ''];
        selectedColor = null;

        palette.forEach(c => {
            c.style.outline = 'none';
        });

        guessSlots.forEach(slot => {
            slot.style.background = 'var(--gris)';
        });
    }
});