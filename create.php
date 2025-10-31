<?php
  include_once("templates/header.php");
?>
  <div class="container">
    <?php include_once("templates/backbtn.html"); ?>
    <h1 id="main-title">Create Sword User</h1>
    <form id="create-form" action="<?= $BASE_URL ?>config/process.php" method="POST">
      <input type="hidden" name="type" value="create">
      <div class="form-group">
        <label for="name">Users Name:</label>
        <input type="text" class="form-control" id="user" name="user" placeholder="Insert the sword user name" required>
      </div>
      <div class="form-group">
        <label for="name">:</label>
        <input type="text" class="form-control" id="name" name="name" placeholder="Insert Swords Name" required>
      </div>
      <div class="form-group">
        <label for="email">Shilds (Swords Codes):</label>
        <input type="text" class="form-control" id="shilds" name="shilds" placeholder="Insert the shilds" required>
      </div>
      <div class="form-group">
        <label for="observations">Extra:</label>
        <textarea type="text" class="form-control" id="extra" name="extra" placeholder="Insert extra informations" rows="4"></textarea>
      </div>
      <button type="submit" class="btn btn-primary">Create</button>
    </form>
  </div>
<?php
  include_once("templates/footer.php");
?>
