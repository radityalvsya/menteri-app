
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Menteri Indonesia</title>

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
            max-width: 1200px;
            margin: auto;
        }

        h1 {
            color: #173b70;
            margin-bottom: 10px;
        }

        .description {
            color: #666;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 15px;
        }

        .header h2 {
            color: #173b70;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
            color: white;
        }

        .btn-primary {
            background: #173b70;
        }

        .btn-edit {
            background: #e59b19;
        }

        .btn-delete {
            background: #dc2626;
        }

        .btn:hover {
            opacity: 0.85;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #edf2f8;
            color: #173b70;
        }

        tr:hover {
            background: #f9fafb;
        }

        .action {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .action form {
            margin: 0;
        }

        .success {
            background: #d1fae5;
            color: #065f46;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .empty {
            text-align: center;
            color: #777;
            padding: 25px;
        }

        .pagination {
            margin-top: 20px;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Data Menteri Indonesia</h1>

    <p class="description">
        Sistem Informasi Pengelolaan Data Menteri Indonesia
    </p>

    <div class="card">

        <div class="header">
            <h2>Daftar Menteri</h2>

            <a href="{{ route('menteris.create') }}"
               class="btn btn-primary">
                + Tambah Menteri
            </a>
        </div>

        <!-- Notifikasi berhasil -->
        @if (session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Tabel data menteri -->
        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Menteri</th>
                        <th>Jabatan</th>
                        <th>Kementerian</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($menteris as $index => $menteri)

                        <tr>

                            <td>
                                {{ $menteris->firstItem() + $index }}
                            </td>

                            <td>
                                {{ $menteri->nama_menteri }}
                            </td>

                            <td>
                                {{ $menteri->jabatan }}
                            </td>

                            <td>
                                {{ $menteri->nama_kementerian }}
                            </td>

                            <td>
                                {{ $menteri->tanggal_mulai?->format('d-m-Y') ?? '-' }}
                            </td>

                            <td>
                                {{ $menteri->tanggal_selesai?->format('d-m-Y') ?? '-' }}
                            </td>

                            <td>

                                <div class="action">

                                    <a href="{{ route('menteris.show', $menteri->id) }}"
       class="btn btn-primary">
        Detail
    </a>

                                    <!-- Tombol Edit -->
                                    <a href="{{ route('menteris.edit', $menteri->id) }}"
                                       class="btn btn-edit">
                                        Edit
                                    </a>

                                    <!-- Tombol Delete -->
                                    <form
                                        action="{{ route('menteris.destroy', $menteri->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus data menteri ini?')"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-delete">
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="empty">
                                Belum ada data menteri.
                                Silakan tambahkan data terlebih dahulu.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- Pagination -->
        <div class="pagination">
            {{ $menteris->links() }}
        </div>

    </div>

</div>

</body>
</html>
