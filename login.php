<?php require_once __DIR__. "/templates/header.php" ?>



    <div id=form_tab>
        <form class="form_cad"  method="POST" action="">
            <h2 class=text>Se Connecte</h2>
            <label class="form_label" for="email">Votre email </label>
            <input class="form_input" type="text" id="email" name="email" placeholder="Entrez votre Email...">
            <br />
            <label class="form_label" for="password">Votre Password </label>
            <input class="form_input" type="password" id="pass" name="pass" placeholder="Entrez votre password..." >
            <br />
            <input class=form_btn type="submit" value="valider" name="ok">
            <br />
        </form>
    </div> 


<?php require_once __DIR__. "/templates/footer.php"  ?>



        