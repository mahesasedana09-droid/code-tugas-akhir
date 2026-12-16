// Matsu Printing — interaksi kecil tanpa dependensi.
(function () {
    'use strict';
    var $$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };

    /* ---------- Validasi formulir estimasi (Gambar 2.8b) ---------- */
    $$('form[data-estimate]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            var valid = true;
            $$('[data-rule]', form).forEach(function (input) {
                var raw = input.value.trim().replace(',', '.');
                var msg = '';
                if (raw === '') msg = 'Wajib diisi';
                else if (isNaN(Number(raw))) msg = 'Harus berupa angka';
                else if (input.dataset.rule === 'integer' && (!/^-?\d+$/.test(raw) || Number(raw) <= 0)) msg = 'Jumlah harus angka bulat lebih dari 0';
                else if (Number(raw) <= 0) msg = 'Harus lebih dari 0';

                var box = input.parentNode.querySelector('.emsg');
                input.classList.toggle('err', msg !== '');
                if (box) {
                    box.hidden = msg === '';
                    box.querySelector('span').textContent = msg;
                }
                if (msg) valid = false;
            });
            if (!valid) {
                e.preventDefault();
                var first = form.querySelector('.inp.err');
                if (first) first.focus();
            }
        });
        $$('[data-rule]', form).forEach(function (input) {
            input.addEventListener('input', function () {
                input.classList.remove('err');
                var box = input.parentNode.querySelector('.emsg');
                if (box) box.hidden = true;
            });
        });
    });

    /* ---------- Harga bahan mengikuti cabang yang dipilih ---------- */
    $$('select[data-branch]').forEach(function (branch) {
        var materials = branch.form.querySelector('select[data-materials]');
        if (!materials) return;
        var refresh = function () {
            var region = branch.options[branch.selectedIndex].dataset.region;
            var suffix = materials.dataset.suffix || '';
            var firstAvailable = null;
            $$('option', materials).forEach(function (opt) {
                var prices = JSON.parse(opt.dataset.prices || '{}');
                var price = prices[region];
                opt.disabled = !price;
                opt.textContent = opt.dataset.name + ' – ' + (price ? price + suffix : 'tidak tersedia di cabang ini');
                if (price && !firstAvailable) firstAvailable = opt;
            });
            var unit = document.querySelector('[data-unit-price]');
            if (unit) {
                var starts = JSON.parse(unit.dataset.prices || '{}');
                unit.textContent = starts[region] || 'hubungi admin';
                var label = document.querySelector('[data-unit-branch]');
                if (label) label.textContent = ' di ' + branch.options[branch.selectedIndex].text;
            }
            var current = materials.options[materials.selectedIndex];
            if ((!current || current.disabled) && firstAvailable) materials.value = firstAvailable.value;
        };
        branch.addEventListener('change', refresh);
    });

    /* ---------- Sidebar admin pada layar kecil ---------- */
    var side = document.querySelector('.side');
    var backdrop = document.querySelector('.side-backdrop');
    // Peta halaman Cabang: menampilkan lokasi cabang yang dipilih pelanggan.
    var mapFrame = document.querySelector('[data-map-frame]');
    if (mapFrame) {
        $$('[data-map-show]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var name = btn.getAttribute('data-map-name');
                mapFrame.src = btn.getAttribute('data-map-show');
                mapFrame.title = 'Peta lokasi ' + name;
                var label = document.querySelector('[data-map-label]');
                if (label) label.textContent = name;
                $$('[data-map-show]').forEach(function (b) {
                    b.setAttribute('aria-pressed', b === btn ? 'true' : 'false');
                    var card = b.closest('.outlet');
                    if (card) card.classList.toggle('on', b === btn);
                });
                if (window.innerWidth < 900) mapFrame.parentNode.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });
    }

    $$('[data-side-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            side.classList.toggle('open');
            backdrop.classList.toggle('open');
        });
    });
    if (backdrop) backdrop.addEventListener('click', function () {
        side.classList.remove('open');
        backdrop.classList.remove('open');
    });

    /* ---------- Modal tambah/ubah ---------- */
    function openModal(id, data) {
        var overlay = document.getElementById(id);
        if (!overlay) return;
        var form = overlay.querySelector('form');
        if (data && form) {
            if (data._action) form.action = data._action;
            var method = form.querySelector('input[name="_method"]');
            if (method) method.value = data._method || 'POST';
            var title = overlay.querySelector('[data-modal-title]');
            if (title && data._title) title.textContent = data._title;
            Object.keys(data).forEach(function (key) {
                if (key.charAt(0) === '_') return;
                var field = form.elements[key];
                if (!field) return;
                if (field.type === 'checkbox') field.checked = !!data[key];
                else field.value = data[key] == null ? '' : data[key];
            });
            $$('.emsg[data-server]', overlay).forEach(function (el) { el.remove(); });
            $$('.inp.err', overlay).forEach(function (el) { el.classList.remove('err'); });
        }
        overlay.classList.add('open');
        var first = overlay.querySelector('input:not([type=hidden]),textarea,select');
        if (first) setTimeout(function () { first.focus(); }, 30);
    }
    function closeModal(overlay) { overlay.classList.remove('open'); }

    $$('[data-modal-open]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            openModal(btn.dataset.modalOpen, btn.dataset.fill ? JSON.parse(btn.dataset.fill) : null);
        });
    });
    $$('.overlay').forEach(function (overlay) {
        overlay.addEventListener('click', function (e) { if (e.target === overlay) closeModal(overlay); });
        $$('[data-modal-close]', overlay).forEach(function (btn) {
            btn.addEventListener('click', function () { closeModal(overlay); });
        });
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') $$('.overlay.open').forEach(closeModal);
    });

    /* ---------- Konfirmasi hapus ---------- */
    $$('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!window.confirm(form.dataset.confirm)) e.preventDefault();
        });
    });

    /* ---------- Notifikasi (toast) ---------- */
    $$('.toast').forEach(function (toast) {
        setTimeout(function () { toast.classList.add('hide'); }, 4500);
        toast.addEventListener('click', function () { toast.classList.add('hide'); });
    });

    /* ---------- Tampilkan/sembunyikan kata sandi ---------- */
    $$('[data-eye]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = btn.parentNode.querySelector('input');
            input.type = input.type === 'password' ? 'text' : 'password';
        });
    });

    /* ---------- Indikator kekuatan kata sandi ---------- */
    $$('[data-strength]').forEach(function (input) {
        var bars = $$('.strength span', input.closest('.field'));
        var label = input.closest('.field').querySelector('.strength-label');
        var levels = [
            ['', '#E5E7EB'], ['Lemah', '#DC2626'], ['Sedang', '#F28C28'], ['Kuat', '#16A34A'], ['Sangat kuat', '#16A34A']
        ];
        input.addEventListener('input', function () {
            var v = input.value, score = 0;
            if (v.length >= 8) score++;
            if (/[a-zA-Z]/.test(v) && /\d/.test(v)) score++;
            if (/[a-z]/.test(v) && /[A-Z]/.test(v)) score++;
            if (/[^a-zA-Z0-9]/.test(v) || v.length >= 12) score++;
            if (v && score === 0) score = 1;
            bars.forEach(function (bar, i) { bar.style.background = i < score ? levels[score][1] : '#E5E7EB'; });
            label.textContent = v ? 'Kekuatan: ' + levels[score][0].toLowerCase() : '';
            label.style.color = levels[score][1];
        });
    });

    /* ---------- Pratinjau gambar produk ---------- */
    $$('input[type=file][data-preview]').forEach(function (input) {
        input.addEventListener('change', function () {
            var file = input.files[0];
            var target = document.getElementById(input.dataset.preview);
            var info = document.getElementById(input.dataset.preview + '-info');
            if (!file || !target) return;
            if (file.size > 2 * 1024 * 1024) {
                if (info) { info.textContent = 'Ukuran gambar melebihi 2 MB.'; info.style.color = '#DC2626'; }
                input.value = '';
                return;
            }
            var reader = new FileReader();
            reader.onload = function (ev) {
                target.innerHTML = '<div class="pimg" style="height:100%"><img src="' + ev.target.result + '" alt=""></div>';
            };
            reader.readAsDataURL(file);
            if (info) { info.textContent = file.name; info.style.color = ''; }
        });
    });

    /* ---------- Galeri contoh hasil di detail produk ---------- */
    $$('[data-gallery-src]').forEach(function (thumb) {
        thumb.addEventListener('click', function () {
            var main = document.querySelector('.detail .media img');
            if (main) main.src = thumb.dataset.gallerySrc;
            $$('[data-gallery-src]').forEach(function (t) { t.classList.toggle('on', t === thumb); });
        });
    });

    /* ---------- Lightbox: foto produk tampil utuh saat diklik ---------- */
    var lightbox = document.getElementById('lightbox');
    var mainImg = document.querySelector('.detail .media img');
    if (lightbox && mainImg) {
        var lbImg = lightbox.querySelector('img');
        var lbCount = lightbox.querySelector('.lb-count');
        var thumbs = $$('[data-gallery-src]');
        var srcs = thumbs.length ? thumbs.map(function (t) { return t.dataset.gallerySrc; }) : [mainImg.getAttribute('src')];
        var index = 0;
        var show = function (i) {
            index = (i + srcs.length) % srcs.length;
            lbImg.src = srcs[index];
            lbCount.textContent = srcs.length > 1 ? (index + 1) + ' / ' + srcs.length : '';
        };
        var close = function () { lightbox.classList.remove('open'); document.body.style.overflow = ''; };
        mainImg.addEventListener('click', function () {
            var i = srcs.indexOf(mainImg.getAttribute('src'));
            show(i < 0 ? 0 : i);
            lightbox.classList.add('open');
            document.body.style.overflow = 'hidden';
        });
        lightbox.addEventListener('click', function (e) {
            var action = e.target.dataset ? e.target.dataset.lb : null;
            if (action === 'prev') show(index - 1);
            else if (action === 'next') show(index + 1);
            else if (e.target !== lbImg) close();
        });
        document.addEventListener('keydown', function (e) {
            if (!lightbox.classList.contains('open')) return;
            if (e.key === 'Escape') close();
            else if (e.key === 'ArrowLeft' && srcs.length > 1) show(index - 1);
            else if (e.key === 'ArrowRight' && srcs.length > 1) show(index + 1);
        });
    }

    /* ---------- Jumlah foto tambahan yang dipilih ---------- */
    $$('input[type=file][data-count]').forEach(function (input) {
        input.addEventListener('change', function () {
            var info = document.getElementById(input.dataset.count);
            if (info) info.textContent = input.files.length ? input.files.length + ' foto dipilih' : 'Klik untuk menambah foto (bisa pilih beberapa)';
        });
    });

    /* ---------- Kirim otomatis saat pilihan berubah ---------- */
    $$('select[data-autosubmit]').forEach(function (select) {
        select.addEventListener('change', function () { select.form.submit(); });
    });
})();
