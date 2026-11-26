<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Pendaftar AK/I</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f1f5f9;
            color: #0f172a;
        }

        .container {
            width: 100%;
            padding: 18px 14px 40px;
        }

        .card {
            background: #ffffff;
            border: 1px solid #dbe2ea;
            border-radius: 11px;
            overflow: hidden;
        }

        .header {
            padding: 17px 18px;
            border-bottom: 1px solid #e2e8f0;
        }

        .header h2 {
            margin: 0 0 5px;
            font-size: 18px;
            color: #0f172a;
        }

        .header p {
            margin: 0;
            font-size: 13px;
            color: #475569;
        }

        .message {
            margin: 15px 18px 0;
            padding: 11px 13px;
            border-radius: 6px;
            font-size: 13px;
        }

        .message-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .message-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .toolbar {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            padding: 17px 18px;
            border-bottom: 1px solid #e2e8f0;
        }

        .filter-btn {
            display: inline-block;
            padding: 8px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #ffffff;
            color: #173f63;
            text-decoration: none;
            font-size: 12px;
            cursor: pointer;
        }

        .filter-btn:hover {
            background: #f8fafc;
        }

        .filter-btn.active {
            background: #15557d;
            border-color: #15557d;
            color: #ffffff;
        }

        .delete-form {
            margin-left: auto;
        }

        .delete-selected {
            padding: 8px 14px;
            border: none;
            border-radius: 6px;
            background: #dc2626;
            color: #ffffff;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        .delete-selected:hover {
            background: #b91c1c;
        }

        .delete-selected:disabled {
            background: #cbd5e1;
            color: #64748b;
            cursor: not-allowed;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        thead th {
            background: #f8fafc;
            color: #173f63;
            font-size: 12px;
            font-weight: bold;
            text-align: left;
            padding: 13px 13px;
            border-bottom: 1px solid #dbe2ea;
            white-space: nowrap;
        }

        tbody td {
            padding: 13px 13px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 12px;
            color: #0f172a;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .checkbox-column {
            width: 45px;
            text-align: center !important;
        }

        .checkbox {
            width: 16px;
            height: 16px;
            cursor: pointer;
            accent-color: #15557d;
        }

        .nomor {
            color: #15557d;
            font-weight: bold;
        }

        .lihat-btn {
            display: inline-block;
            padding: 8px 13px;
            background: #15557d;
            color: #ffffff;
            text-decoration: none;
            border-radius: 6px;
            font-size: 12px;
            font-weight: bold;
        }

        .lihat-btn:hover {
            background: #0f4261;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
            white-space: nowrap;
        }

        .status-menunggu {
            background: #fff3d6;
            color: #a16207;
        }

        .status-perbaikan {
            background: #fef3c7;
            color: #92400e;
        }

        .status-terbit {
            background: #dcfce7;
            color: #166534;
        }

        .status-ditolak {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-default {
            background: #e2e8f0;
            color: #475569;
        }

        .empty {
            text-align: center;
            padding: 35px 15px;
            color: #64748b;
        }

        .pagination {
            padding: 15px 18px;
        }

        @media (max-width: 700px) {
            .toolbar {
                align-items: stretch;
            }

            .filter-btn {
                text-align: center;
            }

            .delete-form {
                width: 100%;
                margin-left: 0;
            }

            .delete-selected {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        {{-- HEADER --}}
        <div class="header">
            <h2>Daftar Pendaftar AK/I</h2>

            <p>
                Daftar seluruh masyarakat yang telah melakukan pendaftaran
                Kartu Tanda Bukti Pendaftaran Pencari Kerja (AK/I).
            </p>
        </div>


        {{-- PESAN BERHASIL --}}
        @if(session('success'))
            <div class="message message-success">
                {{ session('success') }}
            </div>
        @endif


        {{-- PESAN ERROR --}}
        @if(session('error'))
            <div class="message message-error">
                {{ session('error') }}
            </div>
        @endif


        {{-- TOOLBAR --}}
        <div class="toolbar">

            {{-- SEMUA --}}
            <a
                href="{{ route('admin.pendaftar.index') }}"
                class="filter-btn {{ request()->routeIs('admin.pendaftar.index') ? 'active' : '' }}"
            >
                Semua
            </a>


            {{-- MENUNGGU VERIFIKASI --}}
            <a
                href="{{ route('admin.pendaftar.menunggu') }}"
                class="filter-btn {{ request()->routeIs('admin.pendaftar.menunggu') ? 'active' : '' }}"
            >
                Menunggu Verifikasi
            </a>


            {{-- PERLU PERBAIKAN --}}
            <a
                href="{{ route('admin.pendaftar.perbaikan') }}"
                class="filter-btn {{ request()->routeIs('admin.pendaftar.perbaikan') ? 'active' : '' }}"
            >
                Perlu Perbaikan
            </a>


            {{-- AK/I TERBIT --}}
            <a
                href="{{ route('admin.pendaftar.terbit') }}"
                class="filter-btn {{ request()->routeIs('admin.pendaftar.terbit') ? 'active' : '' }}"
            >
                AK/I Terbit
            </a>


            {{-- DITOLAK --}}
            <a
                href="{{ route('admin.pendaftar.ditolak') }}"
                class="filter-btn {{ request()->routeIs('admin.pendaftar.ditolak') ? 'active' : '' }}"
            >
                Ditolak
            </a>


            {{-- FORM HAPUS TERPILIH --}}
            <form
                id="deleteSelectedForm"
                class="delete-form"
                action="{{ route('admin.pendaftar.deleteSelected') }}"
                method="POST"
            >

                @csrf

                @method('DELETE')

                <div id="selectedInputs"></div>

                <button
                    type="submit"
                    id="deleteSelectedButton"
                    class="delete-selected"
                    disabled
                >
                    Hapus yang Dipilih
                </button>

            </form>

        </div>


        {{-- TABEL --}}
        <div class="table-wrapper">

            <table>

                <thead>

                    <tr>

                        {{-- CHECKBOX PILIH SEMUA --}}
                        <th class="checkbox-column">
                            <input
                                type="checkbox"
                                id="checkAll"
                                class="checkbox"
                                title="Pilih semua data"
                            >
                        </th>

                        <th>No</th>

                        <th>Nomor Pendaftaran</th>

                        <th>Nama Lengkap</th>

                        <th>NIK</th>

                        <th>Tanggal Daftar</th>

                        <th>Status</th>

                        <th>Aksi</th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($pendaftar as $index => $item)

                        <tr>

                            {{-- CHECKBOX --}}
                            <td class="checkbox-column">

                                <input
                                    type="checkbox"
                                    class="checkbox applicant-checkbox"
                                    value="{{ $item->id }}"
                                >

                            </td>


                            {{-- NO --}}
                            <td>
                                {{ $pendaftar->firstItem() + $index }}
                            </td>


                            {{-- NOMOR PENDAFTARAN --}}
                            <td>

                                <span class="nomor">
                                    {{ $item->nomorpendaftaran }}
                                </span>

                            </td>


                            {{-- NAMA --}}
                            <td>
                                {{ $item->namalengkap }}
                            </td>


                            {{-- NIK --}}
                            <td>
                                {{ $item->nik }}
                            </td>


                            {{-- TANGGAL DAFTAR --}}
                            <td>

                                @if($item->created_at)

                                    {{ $item->created_at->format('d-m-Y H:i') }}

                                @else

                                    -

                                @endif

                            </td>


                            {{-- STATUS --}}
                            <td>

                                @if($item->status === 'MENUNGGU VERIFIKASI')

                                    <span class="status status-menunggu">
                                        Menunggu Verifikasi
                                    </span>

                                @elseif($item->status === 'PERLU PERBAIKAN')

                                    <span class="status status-perbaikan">
                                        Perlu Perbaikan
                                    </span>

                                @elseif($item->status === 'AK/I TERBIT')

                                    <span class="status status-terbit">
                                        AK/I Terbit
                                    </span>

                                @elseif($item->status === 'DITOLAK')

                                    <span class="status status-ditolak">
                                        Ditolak
                                    </span>

                                @else

                                    <span class="status status-default">
                                        {{ $item->status }}
                                    </span>

                                @endif

                            </td>


                            {{-- AKSI --}}
                            <td>

                                <a
                                    href="{{ route('admin.pendaftar.show', $item) }}"
                                    class="lihat-btn"
                                >
                                    Lihat
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="8"
                                class="empty"
                            >
                                Belum ada data pendaftar.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINATION --}}
        @if($pendaftar->hasPages())

            <div class="pagination">

                {{ $pendaftar->links() }}

            </div>

        @endif

    </div>

</div>


<script>

    const checkAll =
        document.getElementById('checkAll');

    const checkboxes =
        document.querySelectorAll('.applicant-checkbox');

    const deleteButton =
        document.getElementById('deleteSelectedButton');

    const deleteForm =
        document.getElementById('deleteSelectedForm');

    const selectedInputs =
        document.getElementById('selectedInputs');


    /*
    |--------------------------------------------------------------------------
    | UPDATE TOMBOL HAPUS
    |--------------------------------------------------------------------------
    */

    function updateDeleteButton() {

        const selected =
            document.querySelectorAll(
                '.applicant-checkbox:checked'
            );

        const jumlah =
            selected.length;


        if (jumlah === 0) {

            deleteButton.disabled = true;

            deleteButton.textContent =
                'Hapus yang Dipilih';

        } else {

            deleteButton.disabled = false;

            deleteButton.textContent =
                'Hapus yang Dipilih (' + jumlah + ')';

        }

    }


    /*
    |--------------------------------------------------------------------------
    | CHECKBOX PILIH SEMUA
    |--------------------------------------------------------------------------
    */

    checkAll.addEventListener(
        'change',
        function () {

            checkboxes.forEach(
                function (checkbox) {

                    checkbox.checked =
                        checkAll.checked;

                }
            );

            updateDeleteButton();

        }
    );


    /*
    |--------------------------------------------------------------------------
    | CHECKBOX INDIVIDUAL
    |--------------------------------------------------------------------------
    */

    checkboxes.forEach(
        function (checkbox) {

            checkbox.addEventListener(
                'change',
                function () {

                    const checkedCount =
                        document.querySelectorAll(
                            '.applicant-checkbox:checked'
                        ).length;


                    checkAll.checked =
                        checkedCount === checkboxes.length &&
                        checkboxes.length > 0;


                    checkAll.indeterminate =
                        checkedCount > 0 &&
                        checkedCount < checkboxes.length;


                    updateDeleteButton();

                }
            );

        }
    );


    /*
    |--------------------------------------------------------------------------
    | KONFIRMASI HAPUS
    |--------------------------------------------------------------------------
    */

    deleteForm.addEventListener(
        'submit',
        function (event) {

            const selected =
                document.querySelectorAll(
                    '.applicant-checkbox:checked'
                );


            if (selected.length === 0) {

                event.preventDefault();

                alert(
                    'Silakan pilih data pendaftar terlebih dahulu.'
                );

                return;

            }


            const konfirmasi =
                confirm(
                    'Apakah Anda yakin ingin menghapus ' +
                    selected.length +
                    ' data pendaftar yang dipilih?\n\n' +
                    'Data yang dihapus tidak dapat dikembalikan.'
                );


            if (!konfirmasi) {

                event.preventDefault();

                return;

            }


            /*
            |--------------------------------------------------------------------------
            | MASUKKAN ID KE FORM
            |--------------------------------------------------------------------------
            */

            selectedInputs.innerHTML = '';


            selected.forEach(
                function (checkbox) {

                    const input =
                        document.createElement('input');

                    input.type = 'hidden';

                    input.name = 'ids[]';

                    input.value =
                        checkbox.value;

                    selectedInputs.appendChild(input);

                }
            );

        }
    );


    /*
    |--------------------------------------------------------------------------
    | KONDISI AWAL
    |--------------------------------------------------------------------------
    */

    updateDeleteButton();

</script>

</body>
</html>