<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Resep | QILMA COFFEE</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f7f6f2;
            color: #26342d;
            padding: 30px;
            font-size: 13px;
        }

        .container {
            max-width: 750px;
            margin: auto;
        }

        h1 {
            color: #183d2b;
            font-size: 25px;
            margin-bottom: 7px;
        }

        .subtitle {
            color: #888;
            margin-bottom: 24px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #183d2b;
            font-weight: bold;
        }

        select, input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 13px;
            background: white;
            outline: none;
        }

        select:focus, input:focus {
            border-color: #183d2b;
        }

        .info {
            background: #edf4ee;
            padding: 13px;
            border-radius: 8px;
            color: #315b3d;
            margin-bottom: 22px;
            line-height: 1.6;
        }

        .btn {
            padding: 11px 16px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            text-decoration: none;
            font-size: 12px;
            display: inline-block;
        }

        .btn-save {
            background: #183d2b;
            color: white;
        }

        .btn-back {
            background: #e9eee9;
            color: #183d2b;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .error {
            color: #c0392b;
            font-size: 11px;
            margin-top: 6px;
        }

        @media(max-width: 600px) {
            body {
                padding: 15px;
            }

            .card {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Edit Resep Produk</h1>

    <p class="subtitle">
        Perbarui komposisi bahan baku QILMA COFFEE.
    </p>

    <div class="card">

        <div class="info">
            Ubah produk, bahan baku, atau jumlah kebutuhan
            untuk satu porsi produk.
        </div>

        <form action="{{ route('product-recipes.update', $recipe->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">

                <label>Nama Produk</label>

                <select name="product_id" required>

                    @foreach($products as $product)
                        <option value="{{ $product->id }}"
                            {{ old('product_id', $recipe->product_id) == $product->id ? 'selected' : '' }}>

                            {{ $product->nama_produk }}

                        </option>
                    @endforeach

                </select>

                @error('product_id')
                    <p class="error">{{ $message }}</p>
                @enderror

            </div>

            <div class="form-group">

                <label>Bahan Baku</label>

                <select name="raw_material_id" required>

                    @foreach($rawMaterials as $material)
                        <option value="{{ $material->id }}"
                            {{ old('raw_material_id', $recipe->raw_material_id) == $material->id ? 'selected' : '' }}>

                            {{ $material->nama_bahan }}
                            ({{ $material->satuan }})

                        </option>
                    @endforeach

                </select>

                @error('raw_material_id')
                    <p class="error">{{ $message }}</p>
                @enderror

            </div>

            <div class="form-group">

                <label>Jumlah Kebutuhan per Porsi</label>

                <input
                    type="number"
                    name="jumlah"
                    step="0.01"
                    min="0.01"
                    value="{{ old('jumlah', $recipe->jumlah) }}"
                    required
                >

                @error('jumlah')
                    <p class="error">{{ $message }}</p>
                @enderror

            </div>

            <div class="buttons">

                <button type="submit" class="btn btn-save">
                    Simpan Perubahan
                </button>

                <a href="{{ route('product-recipes.index') }}"
                   class="btn btn-back">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>