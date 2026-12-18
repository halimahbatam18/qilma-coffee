<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pembelian | QILMA COFFEE</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f6f2;
            color: #26352b;
            padding: 30px;
        }

        .container {
            max-width: 750px;
            margin: auto;
        }

        .header {
            margin-bottom: 25px;
        }

        h1 {
            color: #183d2b;
            font-size: 25px;
        }

        .subtitle {
            color: #777;
            margin-top: 7px;
            font-size: 14px;
        }

        .card {
            background: white;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
            color: #183d2b;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            font-family: Arial, sans-serif;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #183d2b;
        }

        textarea {
            resize: vertical;
            min-height: 90px;
        }

        .error {
            color: #c0392b;
            font-size: 13px;
            margin-top: 6px;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-save {
            background: #183d2b;
            color: white;
        }

        .btn-back {
            background: #e9eee9;
            color: #183d2b;
        }

        @media(max-width: 600px) {
            body {
                padding: 15px;
            }

            .card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Tambah Pembelian Bahan Baku</h1>
        <p class="subtitle">
            Catat pembelian bahan baku QILMA COFFEE
        </p>
    </div>

    <div class="card">

        <form action="{{ route('material-purchases.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Bahan Baku</label>

                <select name="raw_material_id" required>
                    <option value="">-- Pilih Bahan Baku --</option>

                     @foreach($rawMaterials as $material)
                         <option value="{{ $material->id }}"
                             {{ old('raw_material_id') == $material->id ? 'selected' : '' }}>
                             {{ $material->nama_bahan }}
                             - ID: {{ $material->id }}
                             - Stok: {{ $material->stok }} {{ $material->satuan }}
                     </option>
                 @endforeach
             </select>

                @error('raw_material_id')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Jumlah Pembelian</label>

                <input
                    type="number"
                    name="jumlah"
                    step="0.01"
                    min="0.01"
                    value="{{ old('jumlah') }}"
                    placeholder="Contoh: 5"
                    required
                >

                @error('jumlah')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Harga Total (Rp)</label>

                <input
                    type="number"
                    name="harga_total"
                    min="0.01"
                    step="0.01"
                    value="{{ old('harga_total') }}"
                    placeholder="Contoh: 150000"
                    required
                >

                @error('harga_total')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Tanggal Pembelian</label>

                <input
                    type="date"
                    name="tanggal_pembelian"
                    value="{{ old('tanggal_pembelian', date('Y-m-d')) }}"
                    required
                >

                @error('tanggal_pembelian')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Keterangan</label>

                <textarea
                    name="keterangan"
                    placeholder="Contoh: Pembelian biji kopi dari supplier">{{ old('keterangan') }}</textarea>

                @error('keterangan')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="buttons">
                <button type="submit" class="btn btn-save">
                    Simpan Pembelian
                </button>

                <a href="{{ route('material-purchases.index') }}" class="btn btn-back">
                    Kembali
                </a>
            </div>

        </form>

    </div>

</div>

</body>
</html>