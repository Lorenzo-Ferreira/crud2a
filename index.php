<?php
include 'config.php';
$result = mysqli_query($conn, "SELECT * FROM usuarios");
$pageTitle = "Usuários — CRUD PHP";
include 'header.php';
?>

  <div class="page-header">
    <h2 class="page-title"><span class="dot"></span> Usuários</h2>
    <a href="create.php" class="btn btn-primary">＋ Novo Usuário</a>
  </div>

  <div class="card">
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>#ID</th>
            <th>Nome</th>
            <th>E-mail</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $rows = [];
          while ($row = mysqli_fetch_assoc($result)) $rows[] = $row;
          if (empty($rows)):
          ?>
          <tr>
            <td colspan="4">
              <div class="empty-state">
                <div class="icon">👤</div>
                <p>Nenhum usuário cadastrado ainda.</p>
              </div>
            </td>
          </tr>
          <?php else: foreach ($rows as $row): ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['nome']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td>
              <div class="acoes">
                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">✏️ Editar</a>
                <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('Deseja excluir este usuário?')">🗑️ Excluir</a>
              </div>
            </td>
          </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>

<?php include 'footer.php'; ?>
