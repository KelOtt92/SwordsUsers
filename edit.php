<?php
  include_once("templates/header.php");
?>
  <div class="container">
    <?php include_once("templates/backbtn.html"); ?>
    <h1 id="main-title">Edit Sword User</h1>
    <form id="create-form" action="<?= $BASE_URL ?>config/process.php" method="POST">
      <input type="hidden" name="type" value="edit">
      <input type="hidden" name="id" value="<?= $contact['id'] ?>">
      <div class="form-group">
        <label for="name">Users Name:</label>
        <input type="text" class="form-control" id="user" name="user" placeholder="Insert Swords User Name" value="<?= $contact['user'] ?>" required>
      </div>
      <div class="form-group">
        <label for="phone">Swords Name:</label>
        <input type="text" class="form-control" id="name" name="name" placeholder="Insert Swords Name" value="<?= $contact['name'] ?>" required>
      </div>
      <div class="form-group">
        <label for="observations">Extra:</label>
        <textarea type="text" class="form-control" id="extra" name="extra" placeholder="Insert Extra Informations" rows="3"><?= $contact['extra'] ?></textarea>
      </div>
      <button type="submit" class="btn btn-primary">Update</button>
    </form>
  </div>
<?php
  include_once("templates/footer.php");
?>
