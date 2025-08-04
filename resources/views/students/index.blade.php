<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar Siswa</title>
    <style>
        body {
            font-family: sans-serif;
            margin: 0;
            padding: 20px;
            background: #f5f5f5;
        }

        .layout {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        .container-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: space-between;
        }

        .container-grid > div {
            flex: 1 1 calc(50% - 20px);
            box-sizing: border-box;
        }

        @media (max-width: 768px) {
            .container-grid > div {
                flex: 1 1 100%;
            }
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
    <div class="layout">
        <div class="container-grid">
            @foreach ($students as $siswa)
                <div>
                    <x-card 
                        :nama="$siswa['nama']" 
                        :username="$siswa['username']" 
                        :foto="$siswa['foto']"
                        :deskripsi="$siswa['deskripsi']"
                    />
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>
