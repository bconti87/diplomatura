<?php
  echo "<!DOCTYPE html>
  <html lang='es'>
  <head>
    <meta charset='UTF-8'>
    <title>En construcción</title>
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css'>
    <style>
      body {
        background: #222;
        color: #fff;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        font-family: Arial, sans-serif;
      }
      .box {
        text-align: center;
        background: rgba(0,0,0,0.7);
        padding: 40px;
        border-radius: 15px;
      }
      h1 {
        font-size: 2rem;
        margin-bottom: 10px;
      }
      p {
        margin-bottom: 20px;
      }
      .btn {
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        background: #4facfe;
        color: #fff;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
      }
      .btn:hover {
        background: #00c6ff;
      }
    </style>
  </head>
  <body>
    <div class='box'>
      <h1>🚧 Página en construcción 🚧</h1>
      <p>Estamos trabajando para vos...</p>
      <a href='index.html' class='btn'><i class='fas fa-home'></i> Volver al inicio</a>
    </div>
  </body>
  </html>";
?>