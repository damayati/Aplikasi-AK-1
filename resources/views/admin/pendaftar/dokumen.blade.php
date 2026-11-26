<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Dokumen Pendaftar - AK/I
    </title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f3f6fa;
            color: #1f2937;
        }

        .topbar {
            height: 70px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
        }

        .title {
            font-size: 20px;
            font-weight: bold;
            color: #173f5f;
        }

        .container {
            width: 92%;
            max-width: 1100px;
            margin: 30px auto;
        }

        .card {
            background: white;
            border-radius: 12px;
            border: 1px solid #e1e6eb;
            overflow: hidden;
        }

        .card-header {
            background: #f8fafc;
            border-bottom: 1px solid #e5e7eb;
            padding: 18px 22px;
        }

        .card-header h2 {
            margin: 0;
            font-size: 18px;
            color: #173f5f;
        }

        .card-header p {
            margin: 7px 0 0;
            color: #64748b;
            font-size: 13px;
        }

        .card-body {
            padding: 25px;
        }

        .preview {
            width: 100%;
            min-height: 500px;
            border: 1px solid #dbe2e8;
            border-radius: 8px;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .preview img {
            max-width: 100%;
            max-height: 700px;
            object-fit: contain;
        }

        .preview iframe {
            width: 100%;
            height: 700px;
            border: none;
        }

        .file-info {
            margin-top: 18px;
            padding: 15px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
        }

        .file-info strong {
            display: block;
            color: #173f5f;
            margin-bottom: 5px;
        }

        .file-info span {
            color: #64748b;
            font-size: 13px;
            word-break: break-word;
        }

        .actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-top: 20px;
        }

        .right-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        .btn-back {
            background: #e5e7eb;
            color: #374151;
        }

        .btn-blue {
            background: #174f76;
            color: white;
        }

        .btn-green {
            background: #15803d;
            color: white;
        }

        .unsupported {
            text-align: center;
            padding: 60px 20px;
            color: #64748b;
        }

        .unsupported strong {
            display: block;
            font-size: 18px;
            color: #374151;
            margin-bottom: 8px;
        }

        @media (max-width: 700px) {

            .topbar {
                padding: 0 18px;
            }

            .container {
                width: 95%;
            }

            .preview iframe {
                height: 500px;
            }

            .actions {
                flex-direction: column;
                align-items: stretch;
            }

            .right-actions {
                display: flex;
                flex-direction: column;
            }

            .btn {
                text-align: center;
            }

        }

    </style>

</head>

<body>


<header class="topbar">

    <div class="title">
        Preview Dokumen Pendaftar
    </div>

    <div>
        AK/I
    </div>

</header>


<div class="container">

    <div class="card">

        <div class="card-header">

            <h2>
                {{ strtoupper($dokumen->jenisdokumen) }}
            </h2>

            <p>
                {{ $pencariKerja->namalengkap }}
                —
                {{ $pencariKerja->nomorpendaftaran }}
            </p>

        </div>


        <div class="card-body">

            @php

                $extension = strtolower(
                    pathinfo(
                        $dokumen->namafile,
                        PATHINFO_EXTENSION
                    )
                );

                $imageExtensions = [
                    'jpg',
                    'jpeg',
                    'png',
                    'webp',
                ];

                $pdfExtensions = [
                    'pdf',
                ];

            @endphp


            <div class="preview">

                @if(in_array($extension, $imageExtensions))

                   <img
    src="{{ asset('storage/' . $dokumen->path) }}"
    alt="{{ $dokumen->namafile }}"
>

                @elseif(in_array($extension, $pdfExtensions))

                    <iframe
    src="{{ asset('storage/' . $dokumen->path) }}"
    title="Preview PDF"
></iframe>

                @else

                    <div class="unsupported">

                        <strong>
                            Preview tidak tersedia
                        </strong>

                        Format file
                        <b>.{{ $extension }}</b>
                        belum mendukung preview langsung.

                    </div>

                @endif

            </div>


            <div class="file-info">

                <strong>
                    Nama File
                </strong>

                <span>
                    {{ $dokumen->namafile }}
                </span>

            </div>


            <div class="actions">

                <a
                    href="{{ route('admin.pendaftar.show', [
                        'pencariKerja' => $pencariKerja->id
                    ]) }}"
                    class="btn btn-back"
                >
                    ← Kembali ke Detail Pendaftar
                </a>


                <div class="right-actions">

                    <a
                        href="{{ route('admin.pendaftar.dokumen.file', [
                            'pencariKerja' => $pencariKerja->id,
                            'dokumen' => $dokumen->id
                        ]) }}"
                        target="_blank"
                        class="btn btn-blue"
                    >
                        Buka File
                    </a>


                    <a
                        href="{{ route('admin.pendaftar.dokumen.download', [
                            'pencariKerja' => $pencariKerja->id,
                            'dokumen' => $dokumen->id
                        ]) }}"
                        class="btn btn-green"
                    >
                        Download
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

</body>

</html>