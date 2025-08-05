<!DOCTYPE html>
<html>
<head>
    <title>Resultado de la Factura</title>
    <style>
        body {
            background-color: #fff0f5;
            font-family: 'Segoe UI', sans-serif;
            padding: 40px;
            color: #4d004d;
        }

        .container {
            background-color: #ffe6f0;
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

        p {
            font-size: 18px;
            margin-bottom: 10px;
        }

        strong {
            color: #cc0066;
        }

        .btn {
            display: block;
            width: 100%;
            margin-top: 20px;
            text-align: center;
            background-color: #ff66b2;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            text-decoration: none;
            cursor: pointer;
        }

        .btn:hover {
            background-color: #e60073;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Factura Generada</h1>
        <p><strong>Cliente:</strong> {{ $cliente }}</p>
        <p><strong>Producto:</strong> {{ $producto }}</p>
        <p><strong>Cantidad:</strong> {{ $cantidad }}</p>
        <p><strong>Precio unitario:</strong> ${{ number_format($precio, 2) }}</p>
        <p><strong>Subtotal:</strong> ${{ number_format($subtotal, 2) }}</p>
        <p><strong>IVA ({{ $iva }}%):</strong> ${{ number_format($valorIva, 2) }}</p>
        <p><strong>Total a pagar:</strong> ${{ number_format($total, 2) }}</p>

        <a href="/factura" class="btn">Volver al formulario</a>
    </div>
</body>
</html>
