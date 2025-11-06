<?php
require 'db.php';
$stmt = $pdo->query("SELECT * FROM usuarios ORDER BY id DESC");
$usuarios = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Lista de Usuários</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }

    body {
      background: linear-gradient(135deg, #6610f2, #007bff);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .container {
      background: #fff;
      width: 90%;
      max-width: 900px;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
      animation: slideUp 0.5s ease;
    }

    @keyframes slideUp {
      from {opacity: 0; transform: translateY(30px);}
      to {opacity: 1; transform: translateY(0);}
    }

    h2 {
      text-align: center;
      color: #007bff;
      margin-bottom: 25px;
      font-size: 28px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      overflow: hidden;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    th, td {
      padding: 15px;
      text-align: left;
    }

    th {
      background: linear-gradient(90deg, #007bff, #6610f2);
      color: white;
    }

    tr:nth-child(even) { background: #f9f9f9; }
    tr:hover { background: #eef5ff; transition: 0.3s; }

    .no-data {
      text-align: center;
      color: #888;
      padding: 20px;
      font-style: italic;
    }

    .buttons {
      margin-top: 25px;
      text-align: center;
    }

    .btn {
      display: inline-block;
      padding: 12px 20px;
      margin: 0 10px;
      background: linear-gradient(90deg, #007bff, #6610f2);
      color: #fff;
      border: none;
      border-radius: 10px;
      text-decoration: none;
      font-weight: 600;
      transition: all 0.2s;
    }

    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Usuários Cadastrados</h2>

    <?php if (count($usuarios) > 0): ?>
      <table>
        <tr>
          <th>ID</th>
          <th>Nome</th>
          <th>E-mail</th>
          <th>Data de Cadastro</th>
        </tr>
        <?php foreach ($usuarios as $u): ?>
          <tr>
            <td><?= htmlspecialchars($u['id']) ?></td>
            <td><?= htmlspecialchars($u['nome']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= htmlspecialchars($u['criado_em']) ?></td>
          </tr>
        <?php endforeach; ?>
      </table>
    <?php else: ?>
      <p class="no-data">Nenhum usuário cadastrado ainda.</p>
    <?php endif; ?>

    <div class="buttons">
      <a href="index.php" class="btn">← Voltar ao Cadastro</a>
    </div>
  </div>
</body>
</html>
