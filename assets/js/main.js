/**
 * dreamlink_tix - JavaScript vanilla.
 * Menu mobile, preview upload, konfirmasi hapus, papan testimoni.
 */
(function () {
    'use strict';

    /* ---------- Menu mobile ---------- */
    var toggle = document.getElementById('nav-toggle');
    var menu = document.getElementById('nav-menu');

    if (toggle && menu) {
        var setMenu = function (open) {
            menu.classList.toggle('is-open', open);
            toggle.setAttribute('aria-expanded', String(open));
            toggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
        };

        toggle.addEventListener('click', function () {
            setMenu(toggle.getAttribute('aria-expanded') !== 'true');
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') setMenu(false);
        });
    }

    /* ---------- Konfirmasi hapus ---------- */
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!window.confirm(form.getAttribute('data-confirm'))) e.preventDefault();
        });
    });

    /* ---------- Pesan error field ---------- */
    function errorBox(field) {
        var group = field.closest('.form-group');
        if (!group) return null;
        var box = group.querySelector('.form-error');
        if (!box) {
            box = document.createElement('p');
            box.className = 'form-error';
            group.appendChild(box);
        }
        return box;
    }

    function showError(field, message) {
        field.classList.add('is-invalid');
        var box = errorBox(field);
        if (box) box.textContent = message;
    }

    function clearError(field) {
        field.classList.remove('is-invalid');
        var group = field.closest('.form-group');
        var box = group && group.querySelector('.form-error');
        if (box) box.remove();
    }

    /* ---------- Preview gambar upload ---------- */
    var MAX_BYTES = 3 * 1024 * 1024;
    var ALLOWED = ['image/jpeg', 'image/png', 'image/webp'];

    document.querySelectorAll('input[type="file"][data-preview]').forEach(function (input) {
        var img = document.querySelector(input.getAttribute('data-preview'));
        if (!img) return;

        input.addEventListener('change', function () {
            var file = input.files && input.files[0];
            img.classList.remove('is-visible');
            clearError(input);

            if (!file) return;

            if (ALLOWED.indexOf(file.type) === -1) {
                input.value = '';
                showError(input, 'Format harus JPG, PNG, atau WEBP.');
                return;
            }
            if (file.size > MAX_BYTES) {
                input.value = '';
                showError(input, 'Ukuran file maksimal 3 MB.');
                return;
            }

            if (img.dataset.url) URL.revokeObjectURL(img.dataset.url);
            img.dataset.url = URL.createObjectURL(file);
            img.src = img.dataset.url;
            img.classList.add('is-visible');
        });
    });

    /* ---------- Papan testimoni (proof.php) ---------- */
    var board    = document.getElementById('testi-board');
    var composer = document.getElementById('form-testi');
    var errBox   = document.getElementById('testi-err');

    if (board && board.dataset.pollUrl && composer) {
        var POLL_MS  = 10000; // refresh daftar tiap 10 detik
        var editing  = false; // polling dijeda saat ada kartu yang diedit
        var sending  = false; // cegah kirim dobel
        var ta       = composer.elements['isi'];
        var sendBtn  = composer.querySelector('button[type="submit"]');
        var CSRF     = composer.elements['csrf_token'].value;
        var BASE_URL = board.dataset.pollUrl.split('?')[0];

        function showErr(msg) { if (errBox) { errBox.textContent = msg; errBox.hidden = false; } }
        function hideErr()    { if (errBox) errBox.hidden = true; }

        function postJson(body, ok, fail) {
            if (body.append && !body.get('csrf_token')) body.append('csrf_token', CSRF);
            fetch(BASE_URL, { method: 'POST', body: body, headers: { 'Accept': 'application/json' } })
                .then(function (res) { return res.text(); })
                .then(function (raw) {
                    var data;
                    try { data = JSON.parse(raw); }
                    catch (e) {
                        // Respons bukan JSON (umumnya 500/419)
                        if (fail) fail('Server tidak merespons dengan benar. Muat ulang halaman lalu coba lagi.');
                        return;
                    }
                    if (data && data.ok) { hideErr(); if (ok) ok(data); }
                    else if (data && data.error) { if (fail) fail(data.error); }
                    else if (fail) fail('Respon server tidak dikenal.');
                })
                .catch(function () { if (fail) fail('Koneksi bermasalah, coba lagi ya.'); });
        }

        function iconBtn(cls, title, d) {
            var b = document.createElement('button');
            b.type = 'button';
            b.className = 'icon-btn ' + cls;
            b.title = title;
            var NS = 'http://www.w3.org/2000/svg';
            var svg = document.createElementNS(NS, 'svg');
            svg.setAttribute('width', '16');
            svg.setAttribute('height', '16');
            svg.setAttribute('viewBox', '0 0 24 24');
            svg.setAttribute('fill', 'none');
            svg.setAttribute('stroke', 'currentColor');
            svg.setAttribute('stroke-width', '2');
            var p = document.createElementNS(NS, 'path');
            p.setAttribute('d', d);
            svg.appendChild(p);
            b.appendChild(svg);
            return b;
        }

        function buildCard(item) {
            var card = document.createElement('article');
            card.className = 'testi-card' + (item.saya ? ' is-mine' : '');
            card.dataset.id = item.id;

            var avatar = document.createElement('span');
            avatar.className = 'testi-avatar';
            avatar.textContent = (item.nama || '?').charAt(0).toUpperCase();

            var main = document.createElement('div');
            main.className = 'testi-main';

            var top = document.createElement('div');
            top.className = 'testi-top';
            var nama = document.createElement('h3');
            nama.className = 'testi-nama';
            nama.textContent = item.nama;
            var waktu = document.createElement('span');
            waktu.className = 'testi-waktu';
            waktu.textContent = item.waktu;
            top.appendChild(nama);
            top.appendChild(waktu);

            var text = document.createElement('p');
            text.className = 'testi-text';
            text.textContent = item.isi;

            main.appendChild(top);
            main.appendChild(text);

            card.appendChild(avatar);
            card.appendChild(main);
            if (item.saya) card.appendChild(buildActions(main, item, text, waktu));

            return card;
        }

        function buildActions(main, item, text, waktu) {
            var wrap = document.createElement('div');
            wrap.className = 'testi-actions';

            var editBtn = iconBtn('testi-edit', 'Ubah testimoni',
                'M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z');
            var delBtn = iconBtn('is-danger testi-delete', 'Hapus testimoni',
                'M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2');

            // Edit inline di kartu
            editBtn.addEventListener('click', function () {
                if (editing) return;
                editing = true;
                hideErr();

                var box = document.createElement('div');
                box.className = 'testi-editbox';
                var area = document.createElement('textarea');
                area.value = item.isi;
                area.maxLength = 500;
                var bar = document.createElement('div');
                bar.className = 'testi-editbar';
                var save = document.createElement('button');
                save.type = 'button';
                save.className = 'btn btn-primary btn-sm';
                save.textContent = 'Simpan';
                var cancel = document.createElement('button');
                cancel.type = 'button';
                cancel.className = 'btn btn-outline btn-sm';
                cancel.textContent = 'Batal';
                bar.appendChild(save);
                bar.appendChild(cancel);
                box.appendChild(area);
                box.appendChild(bar);
                
                text.style.display = 'none';
                main.appendChild(box);
                area.focus();

                cancel.addEventListener('click', function () {
                    box.remove();
                    text.style.display = '';
                    editing = false;
                });

                save.addEventListener('click', function () {
                    var isi = area.value.trim();
                    if (!isi) { showErr('Testimoni tidak boleh kosong.'); area.focus(); return; }

                    var form = new FormData();
                    form.append('action', 'testi_edit');
                    form.append('id', item.id);
                    form.append('isi', isi);
                    form.append('ajax', '1');

                    postJson(form, function (data) {
                        item.isi = data.item.isi;
                        text.textContent = item.isi;
                        waktu.textContent = data.item.waktu;
                        box.remove();
                        text.style.display = '';
                        editing = false;
                    }, showErr);
                });
            });

            // Hapus
            delBtn.addEventListener('click', function () {
                if (!window.confirm('Hapus testimoni ini?')) return;
                editing = true;
                var form = new FormData();
                form.append('action', 'testi_delete');
                form.append('id', item.id);
                form.append('ajax', '1');

                postJson(form, function () {
                    card.remove();
                    editing = false;
                    if (!board.children.length) renderEmpty();
                }, function (msg) {
                    editing = false;
                    showErr(msg);
                });
            });

            wrap.appendChild(editBtn);
            wrap.appendChild(delBtn);
            return wrap;
        }

        function renderEmpty() {
            var empty = document.createElement('p');
            empty.className = 'testi-empty';
            empty.textContent = 'Belum ada testimoni. Jadilah yang pertama tulis!';
            board.appendChild(empty);
        }

        function render(list) {
            board.textContent = '';
            if (!list.length) {
                renderEmpty();
            } else {
                list.forEach(function (m) { board.appendChild(buildCard(m)); });
            }
        }

        function poll() {
            fetch(board.dataset.pollUrl, { headers: { 'Accept': 'application/json' } })
                .then(function (res) { return res.ok ? res.json() : null; })
                .then(function (data) {
                    if (data && Array.isArray(data.pesan) && !editing && !sending) render(data.pesan);
                })
                .catch(function () { /* coba lagi di tick berikutnya */ });
        }

        poll();
        setInterval(poll, POLL_MS);

        // Kirim testimoni baru
        composer.addEventListener('submit', function (e) {
            e.preventDefault();
            if (sending) return;
            sending = true;
            if (sendBtn) sendBtn.disabled = true;
            hideErr();
            postJson(new FormData(composer), function () {
                ta.value = '';
                sending = false;
                if (sendBtn) sendBtn.disabled = false;
                poll(); // daftar terbaru dari server
            }, function (msg) {
                sending = false;
                if (sendBtn) sendBtn.disabled = false;
                showErr(msg);
            });
        });
    }
})();
