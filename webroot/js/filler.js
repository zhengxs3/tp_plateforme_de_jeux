document.addEventListener("DOMContentLoaded", () => {
    const LIGNES = 8;
    const COLONNES = 8;
    const NB_COULEURS = 6;

    let grille = [];
    let casesJoueur1 = [];
    let casesJoueur2 = [];
    let joueurActuel = 1;
    let partieTerminee = false;

    function initialiserJeu() {
        grille = genererGrille(LIGNES, COLONNES, NB_COULEURS);

        casesJoueur1 = [[0, 0]];
        casesJoueur2 = [[LIGNES - 1, COLONNES - 1]];
        joueurActuel = 1;
        partieTerminee = false;

        assurerCouleursDifferentes();

        document.getElementById("message").textContent = "";
        afficherGrille();
        afficherBoutons();
        mettreAJourScores();
        afficherTour();
    }

    function genererGrille(lignes, colonnes, nbCouleurs) {
        const resultat = [];

        for (let i = 0; i < lignes; i++) {
            const ligne = [];
            for (let j = 0; j < colonnes; j++) {
                ligne.push(Math.floor(Math.random() * nbCouleurs));
            }
            resultat.push(ligne);
        }

        return resultat;
    }

    function assurerCouleursDifferentes() {
        while (grille[0][0] === grille[LIGNES - 1][COLONNES - 1]) {
            grille[LIGNES - 1][COLONNES - 1] = Math.floor(Math.random() * NB_COULEURS);
        }
    }

    function afficherGrille() {
        const board = document.getElementById("board");
        board.innerHTML = "";

        for (let i = 0; i < LIGNES; i++) {
            for (let j = 0; j < COLONNES; j++) {
                const cell = document.createElement("div");
                cell.className = `cell color-${grille[i][j]}`;

                if (appartientJoueur1(i, j)) {
                    cell.classList.add("owned-p1");
                } else if (appartientJoueur2(i, j)) {
                    cell.classList.add("owned-p2");
                }

                board.appendChild(cell);
            }
        }
    }

    function afficherBoutons() {
        const controls = document.getElementById("controls");
        controls.innerHTML = "";

        const couleurActuelle = couleurJoueurActuel();
        const couleurAdverse = couleurJoueurAdverse();

        for (let c = 0; c < NB_COULEURS; c++) {
            const btn = document.createElement("button");
            btn.className = `color-btn color-${c}`;
            btn.disabled = partieTerminee || c === couleurActuelle || c === couleurAdverse;

            btn.addEventListener("click", () => jouerTour(c));

            controls.appendChild(btn);
        }
    }

    function appartientJoueur1(x, y) {
        return casesJoueur1.some(([cx, cy]) => cx === x && cy === y);
    }

    function appartientJoueur2(x, y) {
        return casesJoueur2.some(([cx, cy]) => cx === x && cy === y);
    }

    function casesActuelles() {
        return joueurActuel === 1 ? casesJoueur1 : casesJoueur2;
    }

    function casesAdverses() {
        return joueurActuel === 1 ? casesJoueur2 : casesJoueur1;
    }

    function couleurJoueurActuel() {
        const [x, y] = casesActuelles()[0];
        return grille[x][y];
    }

    function couleurJoueurAdverse() {
        const [x, y] = casesAdverses()[0];
        return grille[x][y];
    }

    function jouerTour(nouvelleCouleur) {
        if (partieTerminee) return;

        changerCouleur(nouvelleCouleur);
        etendreZone(nouvelleCouleur);

        afficherGrille();
        mettreAJourScores();

        if (verifierFin()) {
            afficherBoutons();
            return;
        }

        changerJoueur();
        afficherTour();
        afficherBoutons();
    }

    function changerCouleur(couleur) {
        casesActuelles().forEach(([x, y]) => {
            grille[x][y] = couleur;
        });
    }

    function etendreZone(couleur) {
        const file = [...casesActuelles()];
        const visite = new Set(casesActuelles().map(([x, y]) => `${x},${y}`));
        const ennemis = new Set(casesAdverses().map(([x, y]) => `${x},${y}`));

        while (file.length > 0) {
            const [x, y] = file.shift();

            const directions = [
                [1, 0],
                [-1, 0],
                [0, 1],
                [0, -1]
            ];

            for (const [dx, dy] of directions) {
                const nx = x + dx;
                const ny = y + dy;

                if (nx < 0 || ny < 0 || nx >= LIGNES || ny >= COLONNES) continue;

                const key = `${nx},${ny}`;

                if (visite.has(key) || ennemis.has(key)) continue;

                if (grille[nx][ny] === couleur) {
                    visite.add(key);
                    casesActuelles().push([nx, ny]);
                    file.push([nx, ny]);
                }
            }
        }
    }

    function mettreAJourScores() {
        document.getElementById("score-p1").textContent = casesJoueur1.length;
        document.getElementById("score-p2").textContent = casesJoueur2.length;
    }

    function afficherTour() {
        document.getElementById("current-player").textContent =
            joueurActuel === 1 ? "Joueur 1" : "Joueur 2";
    }

    function changerJoueur() {
        joueurActuel = joueurActuel === 1 ? 2 : 1;
    }

    function verifierFin() {
        const total = casesJoueur1.length + casesJoueur2.length;

        if (total === LIGNES * COLONNES) {
            partieTerminee = true;

            if (casesJoueur1.length > casesJoueur2.length) {
                message("Partie terminée : Joueur 1 gagne !");
            } else if (casesJoueur2.length > casesJoueur1.length) {
                message("Partie terminée : Joueur 2 gagne !");
            } else {
                message("Partie terminée : égalité !");
            }

            return true;
        }

        return false;
    }

    function message(txt) {
        document.getElementById("message").textContent = txt;
    }

    document.getElementById("restartBtn").addEventListener("click", initialiserJeu);

    initialiserJeu();
});