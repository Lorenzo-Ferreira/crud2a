<?php
include 'config.php';

$id     = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM usuarios WHERE id = $id");
$user   = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome  = $_POST['nome'];
    $email = $_POST['email'];
    mysqli_query($conn, "UPDATE usuarios SET nome='$nome', email='$email' WHERE id=$id");
    header("Location: index.php");
    exit;
}

$pageTitle = "Editar Usuário — CRUD PHP";
include 'header.php';
?>

  <div class="page-header">
    <h2 class="page-title"><span class="dot"></span> Editar Usuário</h2>
  </div>

  <div class="card">
    <div class="form-wrap">
      <form method="post">

        <div class="form-group">
          <label for="nome">Nome</label>
          <input type="text" id="nome" name="nome"
                 value="<?= htmlspecialchars($user['nome']) ?>" required>
        </div>

        <div class="form-group">
          <label for="email">E-mail</label>
          <input type="email" id="email" name="email"
                 value="<?= htmlspecialchars($user['email']) ?>" required>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn btn-primary">✅ Atualizar</button>
          <a href="index.php" class="btn btn-secondary">← Voltar</a>
        </div>

      </form>
    </div>
  </div>

<?php include 'footer.php'; ?>