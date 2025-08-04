<style>
    /* Container utama */
    .container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 300px; /* agar container penuh tinggi layar */
        background-color: #f0f4f8;
        padding: 20px;
    }

    /* Kartu */
    .card {
        display: flex;
        align-items: center;
        border: 1px solid #ccc;
        border-radius: 8px;
        padding: 20px;
        width: 100%;
        max-width: 800px;
        background-color: #98f6fbff;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .card img {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        margin-right: 20px;
    }

    .card-content {
        flex-grow: 1;
    }

    .card-content h3 {
        margin: 0;
        font-size: 22px;
    }

    .card-content small {
        color: gray;
    }

    .card-content p {
        margin-top: 8px;
        color: #333;
    }

    .bg-1 { background-color: #ffffff; } /* pink muda */
</style>

<!-- Container utama -->
<div class="container bg-1">
    <div class="card">
        <img src="{{ asset('anjing.jpg') }}" alt="Foto Siswa">
        <div class="card-content">
            <h3>{{ $nama }}</h3>
            <small>{{ '@' . $username }}</small>
            <p>{{ $deskripsi }}</p>
        </div>
    </div>
</div>

