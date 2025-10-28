<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Harga Produk</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #6a0dad, #b57edc);
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .container {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 30px 40px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            font-weight: 600;
            font-size: 1.6rem;
        }

        p {
            margin: 8px 0;
            font-size: 1rem;
        }

        b {
            color: #ffd6ff;
        }

        label {
            font-weight: 500;
            display: block;
            margin-top: 15px;
            margin-bottom: 6px;
        }

        input {
            width: 100%;
            padding: 10px 12px;
            border: none;
            border-radius: 8px;
            outline: none;
            font-size: 1rem;
            color: #333;
            margin-bottom: 15px;
        }

        input:focus {
            box-shadow: 0 0 5px 2px rgba(186, 104, 200, 0.7);
        }

        button {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            background-color: #9b59b6;
            color: #fff;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
            background-color: #8e44ad;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Form Ubah Harga Produk</h2>

        <p>Nama Produk: <b>Laptop ASUS</b></p>
        <p>Kategori: <b>Elektronik</b></p>
        <p>Harga Saat Ini: <b>Rp 5.000.000</b></p>

        <form action="/produk/update-harga" method="POST">
            @csrf
            @method('PATCH')

            <label for="harga">Harga Baru:</label>
            <input type="number" id="harga" name="harga" value="5000000" required>

            <button type="submit">Perbarui Harga</button>
        </form>
    </div>
</body>
</html>
2