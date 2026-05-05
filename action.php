<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php

$host = "localhost";
$dbname = "user"; 
$user = "root";
$pass = "";

try {
    $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

if (isset($_POST["Enregistrer"])) {
    
    if (empty($_POST["name"]) || empty($_POST["mp"])) {
        echo '<p style="color:red;">Tous les champs doivent être obligatoirement remplis</p>';
    } else {
        $mail = $_POST["name"];
        $mp = $_POST["mp"];
        
        try {
            $sql = "INSERT INTO login (mail, mp) VALUES (:mail, :mp)";
            $stmt = $db->prepare($sql);
            
            $stmt->execute([
                ':mail' => $mail,
                ':mp'   => $mp,
            ]);
            
            echo "<p style='color:green;'>Inscription réussie ! Redirection...</p>";
            header("refresh:1;url=aceuil.html");; 
            exit();
            
        } catch (PDOException $e) {
            echo "<p style='color:red;'>Erreur technique : " . $e->getMessage() . "</p>";
        }
    }
}
if(isset($_POST['connecter'])){
    if (empty($_POST['mail']) || empty($_POST['password'])){
        echo '<p style="color:red;">Tous les champs doivent être obligatoirement remplis</p>';
    }else{
        $mail=$_POST['mail'];
        $password = $_POST['password'];
        try{
            $sql= "SELECT * FROM login WHERE mail = :mail AND mp= :mp";
            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':mail' => $mail,
                ':mp'   => $password
            ]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                echo "<p style='color:green;'>Connexion réussie !</p>";
                // Redirection vers ton accueil
                echo '<meta http-equiv="refresh" content="1;url=aceuil.html">';
                exit();
            } else {
                echo '<p style="color:red;">Email ou mot de passe incorrect.</p>';
            }

        } catch (PDOException $e) {
            echo "<p style='color:red;'>Erreur technique : " . $e->getMessage() . "</p>";
        }
     }
}

if(isset($_POST["valider"])){
    try{
        
            $name = $_POST["name"];
            $pn=$_POST["pn"];
            $sexe=$_POST["sexe"];
            $age=$_POST["age"];
            $Email=$_POST["mail"];
            $ville=$_POST["ville"];
            $telephone=$_POST["tel"];

            $sql= "INSERT INTO Client (nom,Prenom,Sexe,Age,Email,Ville,Telephone) VALUES (:nom,:Prenom,:Sexe,:Age,:Email,:Ville,:Telephone)"; 
            $stmt = $db->prepare($sql);
            $stmt -> execute([
                ':nom' => $name,
                ':Prenom' => $pn,
                ':Sexe' => $sexe ,
                ':Age' => $age,
                ':Email' => $Email,
                ':Ville' => $ville ,
                ':Telephone' => $telephone,
        
            ]);
        
        echo "<p style='color:green;'>Enregistrement reussie!</p>";
    }catch (PDOException $e) {
        echo "<p style='color:red;'>Erreur technique : " . $e->getMessage() . "</p>";
    }
}
/* le code pour afficher la liste des clients */
if(isset($_POST["client"])){
    $list_client= "SELECT * FROM Client ORDER BY nom ASC" ;
    $result = $db -> query($list_client);
    if (!$result){
        echo "lecture impossible";
    }else{
        
        $nbrligne= $result-> rowCount();//la variable nbrligne m'aide à conserver le nombre de ligne que ma requete a trouver le nombre ligne aue contient $result grace a num_rows//
        $clients = $result->fetchAll(PDO::FETCH_ASSOC);
        echo " <table boder ='1'>";
        echo " <tr>  <th> id_client </th> <th> Nom </th> <th> Prenom </th><th> Sexe </th><th> Age </th><th> Email </th><th> Ville </th> <th> Telephone </th> </tr>";/* j'ai créer les colones du tableau tr c'est une ligne et th c'est le nom d'une colone */
        foreach ($clients as $ligne) {
            echo "<tr>";
            foreach ($ligne as $valeur) {
                echo "<td>" . htmlspecialchars($valeur) . "</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
    }
}
if(isset($_POST["nouvel_article"])){
   try{
    $designation = $_POST["designation"];
    $prix= $_POST["prix"];
    $categorie= $_POST["categorie"];
    $sql="INSERT INTO Articles (designation,prix,categorie) VALUES (:designation,:prix,:categorie)";
    $stmt = $db -> prepare($sql);
    $stmt -> execute ([
        ':designation' => $designation,
        ':prix' => $prix,
        ':categorie'=>$categorie,
    ]);
    echo "<p style='color:green;'>Enregistrement reussie!</p>";
   }catch (PDOException $e) {
    echo "<p style='color:red;'>Erreur technique : " . $e->getMessage() . "</p>";
    }
}
if(isset($_POST["article"])){
    $liste_article= "SELECT * FROM Articles";
    $result = $db -> query($liste_article);
    if($result){
       
        $article=$result->fetchAll(PDO::FETCH_ASSOC);
        echo "<table boder='1'>";
        echo " <tr> <th>designation</th> <th>prix</th> <th>categorie</th> </tr> ";
        foreach($article as $ligne){
            foreach ($ligne as $valeur) {
                echo "<td>" . htmlspecialchars($valeur) . "</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
       
    } else{
        echo "lecture impossible!";
    }

}
if (isset($_POST["rechercher"])){
    try{
        $recherche=$_POST["recherche"];
        $sql="SELECT * FROM Articles WHERE designation = :designation";
        $result=$db-> prepare ($sql);
        $result->execute([
            ':designation'=> $recherche,
        ]);
        if($result){
            $article=$result->fetchAll(PDO::FETCH_ASSOC);
            echo "<table boder='1'>";
            echo " <tr> <th>designation</th> <th>prix</th> <th>categorie</th> </tr> ";
            foreach($article as $ligne){
                foreach ($ligne as $valeur) {
                    echo "<td>" . htmlspecialchars($valeur) . "</td>";
                }
                echo "</tr>";
            }
            echo "</table>";

        }elseif($result==null){
            echo "Nous ne possedons pas ce produit";
        }else{
            echo "la requete na pas pu etre envoyer";
        }
    }catch (PDOException $e) {
        echo "<p style='color:red;'>Erreur technique : " . $e->getMessage() . "</p>";
        }

}
if (isset($_POST["subclient"])){
    $c = $_POST["c"];

    $sql = "SELECT * FROM Client WHERE nom = :c";
    $result = $db->prepare($sql);
    $result->execute([':c' => $c]);

    if (!$result) {
        echo "Erreur dans la requête SQL.";
    } else {
        $clients = $result->fetchAll(PDO::FETCH_ASSOC);
        echo " <table boder ='1'>";
        echo " <tr>  <th> id_client </th> <th> Nom </th> <th> Prenom </th><th> Sexe </th><th> Age </th><th> Email </th><th> Ville </th> <th> Telephone </th> </tr>";/* j'ai créer les colones du tableau tr c'est une ligne et th c'est le nom d'une colone */
        foreach ($clients as $ligne) {
            echo "<tr>";
            foreach ($ligne as $valeur) {
                echo "<td>" . htmlspecialchars($valeur) . "</td>";
            }
            echo "</tr>";
        }
        echo "</table>";


    }
}
if (isset($_POST["r11"])){
    $r1 = $_POST["r1"];

    $sql = "SELECT * FROM Client WHERE nom = :r1";
    $result = $db->prepare($sql);
    $result->execute([':r1' => $r1]);

    if (!$result) {
        echo "Erreur dans la requête SQL.";
    } else {
        $clients = $result->fetchAll(PDO::FETCH_ASSOC);
        echo " <table boder ='1'>";
        echo " <tr>  <th> id_client </th> <th> Nom </th> <th> Prenom </th><th> Sexe </th><th> Age </th><th> Email </th><th> Ville </th> <th> Telephone </th> </tr>";/* j'ai créer les colones du tableau tr c'est une ligne et th c'est le nom d'une colone */
        foreach ($clients as $ligne) {
            echo "<tr>";
            foreach ($ligne as $valeur) {
                echo "<td>" . htmlspecialchars($valeur) . "</td>";
            }
            echo "</tr>";
        }
        echo "</table>";


    }
}
if (isset($_POST["r22"])){
    $r2=$_POST["r2"];
    try{
        $recherche=$_POST["recherche"];
        $sql="SELECT * FROM Articles WHERE designation = :r2";
        $result=$db-> prepare ($sql);
        $result->execute([
            ':r2'=>$r2,
        ]);
        if($result){
            $article=$result->fetchAll(PDO::FETCH_ASSOC);
            echo "<table boder='1'>";
            echo " <tr> <th>designation</th> <th>prix</th> <th>categorie</th> </tr> ";
            foreach($article as $ligne){
                foreach ($ligne as $valeur) {
                    echo "<td>" . htmlspecialchars($valeur) . "</td>";
                }
                echo "</tr>";
            }
            echo "</table>";

        }elseif($result==null){
            echo "Nous ne possedons pas ce produit";
        }else{
            echo "la requete na pas pu etre envoyer";
        }
    }catch (PDOException $e) {
        echo "<p style='color:red;'>Erreur technique : " . $e->getMessage() . "</p>";
        }
}

?>

</body>
</html>