// JavaScript dasar untuk seluruh situs. Berkas eksternal (patuh CSP): tanpa onclick= dan tanpa <script> di dalam view.
// Cara memakai dari Blade, cukup tambah atribut data-*:
//   <button data-nav-toggle="site-nav" aria-expanded="false">  -> buka/tutup elemen #site-nav (menu di HP)
//   <form method="POST" data-confirm="Hapus lowongan ini?">    -> minta konfirmasi sebelum form dikirim
//   <div role="alert"> ... <button data-dismiss>              -> tutup notifikasi

document.addEventListener('click', (event) => {
    const toggle = event.target.closest('[data-nav-toggle]');
    if (toggle) {
        const target = document.getElementById(toggle.dataset.navToggle);
        if (target) {
            const nowHidden = target.classList.toggle('hidden');
            toggle.setAttribute('aria-expanded', nowHidden ? 'false' : 'true');
        }
        return;
    }

    const dismiss = event.target.closest('[data-dismiss]');
    if (dismiss) {
        const box = dismiss.closest('[role="alert"], [role="status"]');
        if (box) {
            box.remove();
        }
    }
});

document.addEventListener('submit', (event) => {
    const message = event.target instanceof HTMLFormElement ? event.target.dataset.confirm : undefined;
    if (message && !window.confirm(message)) {
        event.preventDefault();
    }
});
