
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Menteri</title>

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
            max-width: 750px;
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

        .description {
            color: #666;
            margin-bottom: 25px;
        }

        .detail-item {
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .label {
            color: #777;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .value {
            color: #222;
            font-size: 16px;
            font-weight: bold;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            padding: 11px 18px;
            border-radius: 5px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            color: white;
            font-size: 14px;
        }

        .btn-primary {
            background: #173b70;
        }

        .btn-edit {
            background: #e59b19;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <h1>Detail Data Menteri</h1>

        <p class="description">
            Informasi lengkap data menteri Indonesia.
        </p>

        <div class="detail-item">
            <div class="label">ID Menteri</div>
            <div class="value">{{ $menteri->id }}</div>
        </div>

        <div class="detail-item">
            <div class="label">Nama Menteri</div>
            <div class="value">{{ $menteri->nama_menteri }}</div>
        </div>

        <div class="detail-item">
            <div class="label">Jabatan</div>
            <div class="value">{{ $menteri->jabatan }}</div>
        </div>

        <div class="detail-item">
            <div class="label">Nama Kementerian</div>
            <div class="value">{{ $menteri->nama_kementerian }}</div>
        </div>

        <div class="detail-item">
            <div class="label">Tanggal Mulai Menjabat</div>
            <div class="value">
                {{ $menteri->tanggal_mulai?->format('d-m-Y') ?? '-' }}
            </div>
        </div>

        <div class="detail-item">
            <div class="label">Tanggal Selesai Menjabat</div>
            <div class="value">
                {{ $menteri->tanggal_selesai?->format('d-m-Y') ?? '-' }}
            </div>
        </div>

        <div class="actions">

            <a href="{{ route('menteris.index') }}"
               class="btn btn-primary">
                Kembali
            </a>

            <a href="{{ route('menteris.edit', $menteri->id) }}"
               class="btn btn-edit">
                Edit Data
            </a>

        </div>

    </div>

</div>

</body>
</html>
