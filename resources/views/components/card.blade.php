@props(['nama', 'username', 'foto', 'deskripsi', 'active' => false])

<style>
    /* card wrapper */
    .student-card {
        background: #ffffff;
        border: 2px solid rgba(0,0,0,0.12);
        border-radius: 14px;
        padding: 18px 22px;
        display: flex;
        align-items: center;
        gap: 18px;
        box-shadow: none;
        transition: border-color 0.18s ease, box-shadow 0.18s ease;
        min-height: 120px;
    }

    /* highlight (active) */
    .student-card.active {
        border-color: #2f95ff;      /* biru tegas */
        box-shadow: 0 6px 18px rgba(47,149,255,0.12);
    }

    /* image */
    .student-card .avatar {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        overflow: hidden;
        flex-shrink: 0;
        background: #eee;
        display: inline-block;
    }
    .student-card .avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover; /* menjaga proporsi */
        display: block;
    }

    /* content */
    .student-card .info {
        flex: 1 1 auto;
    }
    .student-card .info h3 {
        margin: 0 0 4px 0;
        font-size: 18px;
        font-weight: 700;
        color: #111827;
    }
    .student-card .info .username {
        display:block;
        color: #9aa1a8;
        font-size: 13px;
        margin-bottom: 8px;
    }
    .student-card .info p {
        margin: 0;
        color: #374151;
        font-size: 14px;
    }

    /* small responsive tweak */
    @media (max-width: 420px) {
        .student-card { padding: 12px; gap: 12px; }
        .student-card .avatar { width: 54px; height: 54px; }
    }
</style>

<div class="student-card {{ $active ? 'active' : '' }}">
    <div class="avatar">
        {{-- $foto bisa berupa URL penuh (asset(...) atau url(...)) atau path relatif --}}
        <img src="{{ $foto }}" alt="Foto {{ $nama }}">
    </div>

    <div class="info">
        <h3>{{ $nama }}</h3>
        <span class="username">{{ '@' . $username }}</span>
        <p>{{ $deskripsi }}</p>
    </div>
</div>
