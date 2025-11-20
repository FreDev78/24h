<?php require_once __DIR__. "/templates/header.php" ?>


    <div id=form_tab>
        <form class="form_cad"  method="POST" action="">
            <h2 class=text>Se Connecte</h2>
            <label class="form_label" for="nom">Votre Nom </label>
            <input class="form_input" type="text" id="nom" name="nom" placeholder="Entrez votre Nom...">
            <br />
            <label class="form_label" for="prenom">Votre Prénom </label>
            <input class="form_input"type="text" id="prenom" name="prenom" placeholder="Entrez votre Prénom...">
            <br />
            <label class="form_label" for="pseudo">Votre Pseudo </label>
            <input class="form_input"type="text" id="pseudo" name="pseudo" placeholder="Entrez votre Pseudo...">
            <br />
            <label class="form_label" for="email">Votre email </label>
            <input class="form_input"type="text" id="email" name="email" placeholder="Entrez votre email...">
            <br />
            <label class="form_label" for="password">Votre Password </label>
            <input class="form_input"type="password" id="pass" name="pass" placeholder="Entrez votre Password...">
            <br />
            <input class=form_btn type="submit" value="M'inscrire" name="ok">
        </form>
    </div>   

<?php require_once __DIR__. "/templates/footer.php"  ?>



        