<!DOCTYPE html>
<html>
<head>
    <title>Factura Rosa</title>
    <style>
        body {
            background-color: #ffe6f0;
            font-family: 'Segoe UI', sans-serif;
            padding: 40px;
            color: #4d004d;
        }

        .container {
            background-color: #fff0f5;
            border: 2px solid #ff99cc;
            padding: 30px;
            border-radius: 15px;
            max-width: 500px;
            margin: auto;
            box-shadow: 0 0 10px #ff99cc;
        }

        h1 {
            text-align: center;
            color: #cc0066;
        }

        label {
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ffb3d9;
            border-radius: 5px;
        }

        button {
            background-color: #ff66b2;
            color: white;
            padding: 10px 20px;
            border: none;
            width: 100%;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s ease;
        }

        button:hover {
            background-color: #e60073;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Factura</h1>

        <form action="/factura" method="POST">
            @csrf

            <label>Nombre del cliente:</label>
            <input type="text" name="cliente" required>

            <label>Nombre del producto:</label>
            <input type="text" name="producto" required>

            <label>Cantidad:</label>
            <input type="number" name="cantidad" min="1" required>

            <label>Precio unitario:</label>
            <input type="number" name="precio" step="0.01" min="0" required>

            <label>IVA (%):</label>
            <input type="number" name="iva" step="0.01" min="0" max="100" placeholder="12 si se deja vacío">

            <button type="submit">Calcular Total</button>
        </form>
    </div>
</body>
</html>
