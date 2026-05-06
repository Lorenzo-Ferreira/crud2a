<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome  = $_POST['nome'];
    $email = $_POST['email'];
    mysqli_query($conn, "INSERT INTO usuarios (nome, email) VALUES ('$nome', '$email')");
    header("Location: index.php");
    exit;
}

$pageTitle = "Novo Usuário — CRUD PHP";
include 'header.php';
?>

  <div class="page-header">
    <h2 class="page-title"><span class="dot"></span> Novo Usuário</h2>
  </div>

  <div class="card">
    <div class="form-wrap">
      <form method="post">

        <div class="form-group">
          <label for="nome">Nome</label>
          <input type="text" id="nome" name="nome" placeholder="Digite o nome completo" required>
        </div>

        <div class="form-group">
          <label for="email">E-mail</label>
          <input type="email" id="email" name="email" placeholder="exemplo@email.com" required>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn btn-primary">💾 Salvar</button>
          <a href="index.php" class="btn btn-secondary">← Voltar</a>
        </div>

      </form>
    </div>
  </div>

<?php include 'footer.php'; ?>