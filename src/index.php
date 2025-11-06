<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Cadastro de Usuários</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }

    body {
      background: linear-gradient(135deg, #007bff, #6610f2);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .container {
      background: #fff;
      width: 400px;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.25);
      text-align: center;
      animation: fadeIn 0.6s ease-in-out;
    }

    @keyframes fadeIn { from {opacity: 0; transform: scale(0.9);} to {opacity: 1; transform: scale(1);} }

    h1 {
      color: #007bff;
      margin-bottom: 25px;
      font-size: 26px;
      font-weight: 700;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    label { text-align: left; color: #444; font-weight: 600; }

    input {
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 10px;
      font-size: 15px;
      transition: all 0.3s;
    }

    input:focus {
      border-color: #007bff;
      outline: none;
      box-shadow: 0 0 5px rgba(0,123,255,0.4);
    }

    button {
      margin-top: 10px;
      padding: 12px;
      background: linear-gradient(90deg, #007bff, #6610f2);
      color: #fff;
      font-weight: bold;
      font-size: 16px;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      transition: 0.2s;
    }

    button:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }

    .nav-link {
      display: inline-block;
      margin-top: 20px;
      color: #007bff;
      font-weight: 600;
      text-decoration: none;
      transition: 0.3s;
    }

    .nav-link:hover {
      color: #6610f2;
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Cadastro de Usuários</h1>
    <form action="process.php" method="POST">
      <label for="name">Nome:</label>
      <input type="text" id="name" name="name" placeholder="Digite o nome completo" required>

      <label for="email">E-mail:</label>
      <input type="email" id="email" name="email" placeholder="Digite o e-mail" required>

      <button type="submit">Cadastrar</button>
    </form>

    <a href="listas.php" class="nav-link">Ver usuários cadastrados →</a>
  </div>
</body>
</html>
