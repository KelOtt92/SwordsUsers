<?php

  session_start();

  include_once("connection.php");
  include_once("url.php");

  $data = $_POST;

  // MODIFICAÇÕES NO BANCO
  if(!empty($data)) {

    // Criar contato
    if($data["type"] === "create") {

      $user = $data["user"];
      $name = $data["name"];
      $shilds = $data["shilds"];
      $extra = $data["extra"];

      $query = "INSERT INTO contacts (user, name, shilds, extra ) VALUES (:user, :name, :shilds, :extra )";

      $stmt = $conn->prepare($query);

      $stmt->bindParam(":user", $user);
      $stmt->bindParam(":name", $name);
      $stmt->bindParam(":phone", $phone);
      $stmt->bindParam(":extra", $extra);
      

      try {

        $stmt->execute();
        $_SESSION["msg"] = "Sword User Created!";
    
      } catch(PDOException $e) {
        // erro na conexão
        $error = $e->getMessage();
        echo "Erro: $error";
      }

    } else if($data["type"] === "edit") {

      $user = $data["user"];
      $name = $data["name"];
      $shilds = $data["shilds"];
      $extra = $data["extra"];
      $id = $data["id"];
      

      $query = "UPDATE contacts 
                SET name = :user, name = :name, shilds = :shilds, extra = :extra
                WHERE id = :id";

      $stmt = $conn->prepare($query);

      $stmt->bindParam(":user", $user);
      $stmt->bindParam(":name", $name);
      $stmt->bindParam(":shilds", $shilds);
      $stmt->bindParam("extra", $extra);
      $stmt->bindParam(":id", $id);

      try {

        $stmt->execute();
        $_SESSION["msg"] = "Sword User updated!";
    
      } catch(PDOException $e) {
        // erro na conexão
        $error = $e->getMessage();
        echo "Erro: $error";
      }

    } else if($data["type"] === "delete") {

      $id = $data["id"];

      $query = "DELETE FROM contacts WHERE id = :id";

      $stmt = $conn->prepare($query);

      $stmt->bindParam(":id", $id);
      
      try {

        $stmt->execute();
        $_SESSION["msg"] = "Sword User Removeted!";
    
      } catch(PDOException $e) {
        // erro na conexão
        $error = $e->getMessage();
        echo "Erro: $error";
      }

    }

    // Redirect HOME
    header("Location:" . $BASE_URL . "../index.php");

  // SELEÇÃO DE DADOS
  } else {
    
    $id;

    if(!empty($_GET)) {
      $id = $_GET["id"];
    }

    // Retorna o dado de um contato
    if(!empty($id)) {

      $query = "SELECT * FROM contacts WHERE id = :id";

      $stmt = $conn->prepare($query);

      $stmt->bindParam(":id", $id);

      $stmt->execute();

      $contact = $stmt->fetch();

    } else {

      // Retorna todos os contatos
      $contacts = [];

      $query = "SELECT * FROM contacts";

      $stmt = $conn->prepare($query);

      $stmt->execute();
      
      $contacts = $stmt->fetchAll();

    }

  }

  // FECHAR CONEXÃO
  $conn = null;