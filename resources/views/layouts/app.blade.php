<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>@yield('title')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <style>
    .todo-item {
    background: #f8fafc;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 16px;
    margin-bottom: 12px;
  }
  .todo-item:hover {
    background: #e0f2fe;
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    transform: translateY(-2px);
    transition: all 0.2s ease-in-out;
  }
  .todo-text {
    flex: 1;
    font-size: 16px;
    margin: 0 10px;
  }
  .todo-date {
    background: #fff8e1;
    color: #d97706;
    border: 1px solid #fbbf24;
    border-radius: 6px;
    padding: 4px 8px;
    font-size: 14px;
    margin-right: 12px;
    display: flex;
    align-items: center;
  }
    * {
      box-sizing: border-box;
      font-family: 'Roboto', sans-serif;
    }
    body {
      margin-top: -35px;
      background: #f2f5f9;
      display: block;
      justify-content: center;
      padding: 40px;
      padding-top: 80px; /* ارتفاع الناف بار */
      padding-bottom: 40px;

    }
    .container {
      background: #fff;
      width: 800px;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    h1 {
      text-align: center;
      color: #2563eb;
      font-weight: 700;
      margin-bottom: 20px;
    }
    h1 i {
      margin-right: 8px;
    }
    .add-box {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
      display: flex;
      align-items: center;
      padding: 12px;
      margin-bottom: 20px;
    }
    .add-box input {
      border: none;
      flex: 1;
      font-size: 16px;
      outline: none;
    }
    .add-box button {
      background: #2563eb;
      color: #fff;
      border: none;
      padding: 10px 18px;
      border-radius: 6px;
      font-weight: 500;
      cursor: pointer;
      margin-left: 10px;
      box-shadow: 0 3px 6px rgba(0,0,0,0.15);
    }
    .controls {
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      margin-bottom: 20px;
    }
    .card {
      transition: 0.2s ease-in-out;
    }
    .card:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 16px rgba(0,0,0,0.15);
    }
    .card-title {
      font-size: 18px;
    }
    .dropdown-item:hover{
      background-color: gainsboro;
      border-radius: 5px;
    }
    .controls select {
      padding: 6px;
      border-radius: 6px;
      border: 1px solid #ccc;
    }
    ul {
      list-style: none;
      padding: 0;
    }
    li {
      background: #f8fafc;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 12px 16px;
      margin: auto;
    }
    li input[type="checkbox"] {
      margin-right: 10px;
      transform: scale(1.2);
    }
    .task {
      flex: 1;
      display: flex;
      align-items: center;
      font-size: 16px;
    }
    .date {
      background: #fff8e1;
      color: #d97706;
      border: 1px solid #fbbf24;
      border-radius: 6px;
      padding: 4px 8px;
      font-size: 14px;
      margin-left: 12px;
    }
    .icons {
      display: flex;
      gap: 10px;
      color: #6b7280;
    }
    .icons i {
      cursor: pointer;
    }
    .icons .edit { color: #2563eb; }
    .icons .delete { color: #dc2626; }
    .icons .info { color: #6b7280; }
  </style>
</head>
<body>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://kit.fontawesome.com/yourcode.js" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
  
  
  <div class="container">
    @yield('content')
  </div>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-0DLMkzUQxUHw7n5nK88C9U3uH6O7uo8Go1jBjrT6pxF7f4I29H+PZy7YOfh2zEtd" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-ZMNHYwnyz8xr+fGddg0lV6nyfGXYaCJ3Qx+K3Uty6kHwV7Fv51tnDJCJcNayR2Hn" crossorigin="anonymous"></script>
</body>
</html>
