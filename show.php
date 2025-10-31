<?php
  include_once("templates/header.php");
?>
  <div class="container" id="view-contact-container"> 
    <?php include_once("templates/backbtn.html"); ?>
    <h1 id="main-title"><?= $contact["user"] ?></h1>
    <p class="bold">Name:</p>
    <p class="form-control"><?= $contact["name"] ?></p>
    <p class="bold">Extra:</p>
    <textarea type="text" class="form-control" id="extra" name="extra" rows="3"><?= $contact['extra'] ?></textarea>
  </div>
<?php
  include_once("templates/footer.php");
?>
