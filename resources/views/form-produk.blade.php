<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Produk</title>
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

        label {
            font-weight: 500;
            display: block;
            margin-bottom: 6px;
        }

        input, select {
            width: 100%;
            padding: 10px 12px;
            border: none;
            border-radius: 8px;
            outline: none;
            font-size: 1rem;
            color: #333;
            margin-bottom: 15px;
        }

        input:focus, select:focus {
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
        <h2>Form Input Produk</h2>

        <form action="/kirim-produk" method="POST">
            @csrf

            <label for="nama">Nama Produk:</label>
            <input type="text" id="nama" name="nama" placeholder="Masukkan nama produk" required>

            <label for="harga">Harga Produk:</label>
            <input type="number" id="harga" name="harga" placeholder="Masukkan harga produk" required>

            <label for="kategori">Kategori:</label>
            <select id="kategori" name="kategori" required>
                <option value="" disabled selected>Pilih kategori</option>
                <option value="Makanan">Makanan</option>
                <option value="Minuman">Minuman</option>
                <option value="Elektronik">Elektronik</option>
            </select>

            <button type="submit">Kirim</button>
        </form>
    </div>
</body>
</html>
