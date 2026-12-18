<style>
    .judul-kartu { font-size: 1.1rem; font-weight: 600; margin: 0; }
    .info-kartu { font-size: .78rem; color: var(--teks-pudar); }
    .tabel-crm { border: 1px solid #f3d3e0; border-radius: 14px; overflow: hidden; }
    .tabel-crm table { margin: 0; }
    .tabel-crm thead th {
        background: #fff; font-size: .78rem; font-weight: 500; color: var(--teks-pudar);
        border-bottom: 1px solid #f3d3e0; padding: .7rem 1rem; white-space: nowrap;
    }
    .tabel-crm tbody td { font-size: .85rem; padding: .7rem 1rem; border-bottom: 1px solid #f7e3ec; }
    .tabel-crm tbody tr:last-child td { border-bottom: 0; }
    .kartu-ringkas {
        background: #fff; border: 1px solid #f9e1ea; border-radius: 16px;
        padding: 1rem 1.25rem; height: 100%; box-shadow: 0 2px 10px rgba(168, 23, 79, .07);
    }
    .kartu-ringkas.utama { background: var(--pink-100); border-color: #f3c5d6; }
    .kartu-ringkas .label { font-size: .8rem; color: var(--teks-pudar); }
    .kartu-ringkas .nilai { font-size: 1.9rem; font-weight: 600; line-height: 1.2; margin: .15rem 0; }
    .kartu-ringkas.utama .nilai { color: #b01453; font-weight: 700; }
    .kartu-kosong { text-align: center; padding: 2.5rem 1rem; }
    .teks-pudar { font-size: .8rem; color: var(--teks-pudar); }
    .daftar-penerima {
        border: 1px solid #f3d3e0; border-radius: 14px; max-height: 340px; overflow-y: auto;
    }
    .item-penerima {
        display: flex; align-items: center; gap: .75rem; padding: .6rem 1rem;
        border-bottom: 1px solid #f7e3ec; cursor: pointer; margin: 0;
    }
    .item-penerima:last-child { border-bottom: 0; }
    .item-penerima:hover { background: var(--pink-100); }
    .item-penerima input { accent-color: var(--primary); width: 1.05rem; height: 1.05rem; flex-shrink: 0; }
    .avatar-besar {
        width: 56px; height: 56px; border-radius: 50%; background: var(--pink-300); color: var(--primary);
        display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.4rem; flex-shrink: 0;
    }
</style>