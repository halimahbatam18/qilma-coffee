<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Resep | QILMA COFFEE</title>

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
            max-width: 850px;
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
            outline: none;
            background: white;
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

        .ingredient-row {
            display: grid;
            grid-template-columns: 2fr 1fr auto;
            gap: 10px;
            align-items: end;
            margin-bottom: 12px;
        }

        .ingredient-row label {
            font-size: 12px;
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

        .btn-add {
            background: #e4f2e9;
            color: #216438;
            margin-top: 5px;
        }

        .btn-remove {
            background: #fde8e8;
            color: #b52d2d;
            height: 39px;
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

        .search-hint {
            color: #888;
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

            .ingredient-row {
                grid-template-columns: 1fr;
                border: 1px solid #eee;
                padding: 12px;
                border-radius: 8px;
            }

            .btn-remove {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Tambah Resep Produk</h1>

    <p class="subtitle">
        Atur semua komposisi bahan baku untuk satu menu.
    </p>

    <div class="card">

        <div class="info">
            Pilih satu produk, kemudian cari dan tambahkan semua
            bahan baku yang diperlukan untuk membuat satu porsi produk.
            Ketik nama bahan untuk mencari bahan yang sudah terdaftar.
        </div>

        <form action="{{ route('product-recipes.store') }}"
              method="POST"
              id="recipe-form">

            @csrf

            <div class="form-group">
                <label>Nama Produk</label>

                <select name="product_id" required>
                    <option value="">-- Pilih Produk --</option>

                    @foreach($products as $product)
                        <option value="{{ $product->id }}"
                            {{ old('product_id') == $product->id ? 'selected' : '' }}>
                            {{ $product->nama_produk }}
                        </option>
                    @endforeach
                </select>

                @error('product_id')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">

                <label>Komposisi Bahan Baku</label>

                <datalist id="material-list">
                    @foreach($rawMaterials as $material)
                        <option value="{{ $material->nama_bahan }} ({{ $material->satuan }})"></option>
                    @endforeach
                </datalist>

                <div id="ingredient-container">

                    @php
                        $oldMaterials = old('raw_material_ids', ['']);
                        $oldAmounts = old('jumlahs', ['']);
                    @endphp

                    @foreach($oldMaterials as $index => $oldMaterial)

                        @php
                            $selectedMaterial = $rawMaterials->firstWhere('id', $oldMaterial);
                            $selectedLabel = $selectedMaterial
                                ? $selectedMaterial->nama_bahan . ' (' . $selectedMaterial->satuan . ')'
                                : '';
                        @endphp

                        <div class="ingredient-row">

                            <div>
                                @if($loop->first)
                                    <label>Bahan Baku</label>
                                @endif

                                <input
                                    type="text"
                                    class="material-search"
                                    list="material-list"
                                    placeholder="Ketik nama bahan, contoh: Espresso"
                                    value="{{ $selectedLabel }}"
                                    autocomplete="off"
                                    required
                                >

                                <input
                                    type="hidden"
                                    name="raw_material_ids[]"
                                    class="material-id"
                                    value="{{ $oldMaterial }}"
                                >
                            </div>

                            <div>
                                @if($loop->first)
                                    <label>Jumlah per Porsi</label>
                                @endif

                                <input
                                    type="number"
                                    name="jumlahs[]"
                                    step="0.01"
                                    min="0.01"
                                    placeholder="Contoh: 18"
                                    value="{{ $oldAmounts[$index] ?? '' }}"
                                    required
                                >
                            </div>

                            <div>
                                @if($loop->first)
                                    <label>Aksi</label>
                                @endif

                                <button type="button"
                                        class="btn btn-remove"
                                        onclick="removeIngredient(this)">
                                    Hapus
                                </button>
                            </div>

                        </div>

                    @endforeach

                </div>

                <p class="search-hint">
                    Ketik nama bahan dan pilih bahan yang muncul.
                    Bahan harus sudah terdaftar di menu Stok Bahan Baku.
                </p>

                <button type="button"
                        class="btn btn-add"
                        onclick="addIngredient()">
                    + Tambah Bahan
                </button>

                @error('raw_material_ids')
                    <p class="error">{{ $message }}</p>
                @enderror

                @error('jumlahs')
                    <p class="error">{{ $message }}</p>
                @enderror

                @foreach($errors->get('raw_material_ids.*') as $messages)
                    @foreach($messages as $message)
                        <p class="error">{{ $message }}</p>
                    @endforeach
                @endforeach

                @foreach($errors->get('jumlahs.*') as $messages)
                    @foreach($messages as $message)
                        <p class="error">{{ $message }}</p>
                    @endforeach
                @endforeach

            </div>

            <div class="buttons">
                <button type="submit" class="btn btn-save">
                    Simpan Semua Resep
                </button>

                <a href="{{ route('product-recipes.index') }}"
                   class="btn btn-back">
                    Kembali
                </a>
            </div>

        </form>

    </div>
</div>

<script>
    const materials = @json(
        $rawMaterials->map(function ($material) {
            return [
                'id' => $material->id,
                'label' => $material->nama_bahan . ' (' . $material->satuan . ')'
            ];
        })->values()
    );

    function connectMaterialSearch(row) {
        const searchInput = row.querySelector('.material-search');
        const hiddenInput = row.querySelector('.material-id');

        function matchMaterial() {
            const typedValue = searchInput.value.trim().toLowerCase();

            const match = materials.find(material =>
                material.label.toLowerCase() === typedValue
            );

            hiddenInput.value = match ? match.id : '';

            if (!match && typedValue !== '') {
                searchInput.setCustomValidity(
                    'Pilih bahan baku yang tersedia di daftar.'
                );
            } else {
                searchInput.setCustomValidity('');
            }
        }

        searchInput.addEventListener('input', matchMaterial);
        searchInput.addEventListener('change', matchMaterial);

        matchMaterial();
    }

    function addIngredient() {
        const container = document.getElementById('ingredient-container');
        const firstRow = container.querySelector('.ingredient-row');
        const newRow = firstRow.cloneNode(true);

        newRow.querySelectorAll('input').forEach(function(field) {
            field.value = '';
            field.setCustomValidity('');
        });

        newRow.querySelectorAll('label').forEach(function(label) {
            label.remove();
        });

        container.appendChild(newRow);

        connectMaterialSearch(newRow);
    }

    function removeIngredient(button) {
        const container = document.getElementById('ingredient-container');

        if (container.querySelectorAll('.ingredient-row').length <= 1) {
            alert('Minimal harus ada satu bahan baku.');
            return;
        }

        button.closest('.ingredient-row').remove();
    }

    document.querySelectorAll('.ingredient-row').forEach(function(row) {
        connectMaterialSearch(row);
    });

    document.getElementById('recipe-form').addEventListener('submit', function(event) {
        const rows = document.querySelectorAll('.ingredient-row');

        for (const row of rows) {
            const searchInput = row.querySelector('.material-search');
            const hiddenInput = row.querySelector('.material-id');

            if (!hiddenInput.value) {
                searchInput.setCustomValidity(
                    'Silakan pilih bahan baku dari daftar.'
                );
                searchInput.reportValidity();
                event.preventDefault();
                return;
            }
        }
    });
</script>

</body>
</html>