<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Portfolio</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>

        <h1 class="logo">Mon Portfolio</h1>

        <nav>
            <a href="#accueil">Accueil</a>
            <a href="#competences">Compétences</a>
            <a href="#projets">Projets</a>
            <a href="#contact">Contact</a>
        </nav>

    </header>

    <!-- ACCUEIL -->

    <section id="accueil" class="accueil">

        <div class="presentation">

            <h2>À propos de moi</h2>

            <p>
                Je suis développeur passionné par la création de sites web et
                d'applications informatiques. Je possède des compétences en
                programmation web avec HTML, CSS, JavaScript et PHP ainsi qu’en
                développement d’applications avec Python, Java et gestion de bases
                de données MySQL.
            </p>

        </div>

        <div class="photo">

            <img src="152.JPG" alt="Ma photo">

        </div>

    </section>

    <!-- COMPETENCES -->

    <section id="competences">

        <h2>Mes compétences</h2>

        <div class="cards">

            <div class="card">
                <h3>HTML</h3>
                <p>Niveau : Intermédiaire</p>
            </div>

            <div class="card">
                <h3>CSS</h3>
                <p>Niveau : Intermédiaire</p>
            </div>

            <div class="card">
                <h3>JavaScript</h3>
                <p>Niveau : Débutant</p>
            </div>

            <div class="card">
                <h3>PHP</h3>
                <p>Niveau : Débutant</p>
            </div>

            <div class="card">
                <h3>Python</h3>
                <p>Niveau : Avancé</p>
            </div>

            <div class="card">
                <h3>Java</h3>
                <p>Niveau : Avancé</p>
            </div>

            <div class="card">
                <h3>MySQL</h3>
                <p>Niveau : Intermédiaire</p>
            </div>

        </div>

    </section>

    <!-- PROJETS -->

    <section id="projets">

        <h2>Mes projets</h2>

        <div class="cards">

            <div class="card">
                <h3>Application gestion des élèves</h3>
                <p>Application Python avec Tkinter permettant de gérer les inscriptions et paiements scolaires.</p>
            </div>

            <div class="card">
                <h3>Site KING PHONE</h3>
                <p>Site web pour la vente de téléphones et accessoires. <br>
                    réalisée avec du HTML, Css et un peu de JavaScript
                </p>
            </div>

            <div class="card">
                <h3>Gestion d'un restaurant</h3>
                <p>Application permettant de gérer les clients d'un restaurant, les entrées et sorties... <br>
                    Elle permet également de faire des réservations pour n'importe quelle cérémonie
                </p>
            </div>

            <div class="card">
                <h3>Gestion de stock d'un supermarché</h3>
                <p>Application permettant de stocker les produits, catégories etc... dans la base de données du supermarché <br>
                    Calculer les entrées et afficher ce qu'on a encaissé pendant la journéé... <br>
                    Elle permet aussi des consulter les archives de ventes.
                </p>
            </div>

        </div>

    </section>

    <!-- CONTACT -->

    <section id="contact">

        <h2>Contact</h2>

        <form action="contact.php" method="POST">

            <input type="text" name="nom" placeholder="Votre nom" required>

            <input type="email" name="email" placeholder="Votre email" required>

            <textarea name="message" placeholder="Votre message" required></textarea>

            <button type="submit">Envoyer</button>

        </form>

    </section>


    <footer>

        <p>© 2026 Mon Portfolio</p>

    </footer>

 
</body>
</html>