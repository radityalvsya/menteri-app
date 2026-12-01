
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Menteri</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            max-width: 700px;
            margin: auto;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        h1 {
            color: #173b70;
            margin-bottom: 10px;
        }

        p {
            color: #666;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .btn {
            padding: 11px 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-primary {
            background: #173b70;
            color: white;
        }

        .btn-secondary {
            background: #ddd;
            color: #333;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <h1>Tambah Data Menteri</h1>
        <p>Silakan isi formulir berikut untuk menambahkan data menteri.</p>

        @if ($errors->any())
            <div style="color: #dc2626; margin-bottom: 20px;">
                <strong>Periksa kembali data yang kamu masukkan:</strong>
                <ul style="margin-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('menteris.store') }}" method="POST">

            @csrf

            <div class="form-group">
                <label>Nama Menteri</label>
                <input
                    type="text"
                    name="nama_menteri"
                    value="{{ old('nama_menteri') }}"
                    placeholder="Masukkan nama menteri"
                    required
                >
            </div>

            <div class="form-group">
                <label>Jabatan</label>
                <input
                    type="text"
                    name="jabatan"
                    value="{{ old('jabatan') }}"
                    placeholder="Contoh: Menteri"
                    required
                >
            </div>

            <div class="form-group">
                <label>Nama Kementerian</label>
                <input
                    type="text"
                    name="nama_kementerian"
                    value="{{ old('nama_kementerian') }}"
                    placeholder="Masukkan nama kementerian"
                    required
                >
            </div>

            <div class="form-group">
                <label>Tanggal Mulai Menjabat</label>
                <input
                    type="date"
                    name="tanggal_mulai"
                    value="{{ old('tanggal_mulai') }}"
                >
            </div>

            <div class="form-group">
                <label>Tanggal Selesai Menjabat</label>
                <input
                    type="date"
                    name="tanggal_selesai"
                    value="{{ old('tanggal_selesai') }}"
                >
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-primary">
                    Simpan Data
                </button>

                <a href="{{ route('menteris.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </form>

    </div>

</div>

</body>
</html>
