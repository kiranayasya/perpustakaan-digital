(function () {
    'use strict';

    var REGEX_EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    // Kotak pesan error milik sebuah kolom
    function kotak(field) {
        return document.querySelector('[data-feedback-for="' + field.id + '"]');
    }

    // Cek file cover: format dan ukuran
    function cekFile(field) {
        var file = field.files && field.files[0];
        if (!file) return '';
        var label = (field.dataset.label || 'File').toLowerCase();
        if (!/\.(jpe?g|png|webp)$/i.test(file.name) || file.type.indexOf('image/') !== 0) {
            return 'Format ' + label + ' harus JPG, PNG, atau WEBP.';
        }
        if (file.size > 2 * 1024 * 1024) {
            return 'Ukuran ' + label + ' maksimal 2MB (file ini ' + (file.size / 1048576).toFixed(1) + 'MB).';
        }
        return '';
    }

    // Kembalikan pesan error untuk sebuah kolom ('' kalau valid)
    function cek(field) {
        if (field.type === 'file') return cekFile(field);
        var v = field.value;
        var label = field.dataset.label || 'Kolom ini';
        if (field.type === 'number' && field.validity.badInput) {
            return label + ' harus berupa angka.';
        }
        var kosong = field.type === 'password' ? v === '' : v.trim() === '';
        if (kosong) return field.required ? label + ' wajib diisi.' : '';

        if (field.type === 'email' && !REGEX_EMAIL.test(v)) {
            return 'Format email tidak valid.';
        }
        if (field.type === 'number') {
            var n = Number(v);
            if (!Number.isInteger(n)) return label + ' harus berupa bilangan bulat.';

            var min = field.min !== '' ? Number(field.min) : null;
            var max = field.max !== '' ? Number(field.max) : null;
            if ((min !== null && n < min) || (max !== null && n > max)) {
                if (min !== null && max !== null) return label + ' harus antara ' + min + ' sampai ' + max + '.';
                if (min !== null) return label + ' minimal ' + min + '.';
                return label + ' maksimal ' + max + '.';
            }
            return '';
        }
        if (field.minLength > 0 && v.length < field.minLength) {
            return label + ' minimal ' + field.minLength + ' karakter.';
        }
        if (field.maxLength > 0 && v.length > field.maxLength) {
            return label + ' maksimal ' + field.maxLength + ' karakter.';
        }
        if (field.dataset.pattern && !new RegExp(field.dataset.pattern, 'u').test(v)) {
            return field.dataset.msgPattern || (label + ' tidak sesuai format.');
        }
        if (field.dataset.match) {
            var lain = document.getElementById(field.dataset.match);
            if (lain && v !== lain.value) return 'Konfirmasi password tidak cocok.';
        }
        return '';
    }

    // Tampilkan hasil cek di kolom
    function tampil(field, pesan) {
        var box = kotak(field);
        if (box) box.textContent = pesan;

        field.classList.toggle('is-invalid', pesan !== '');
        field.classList.toggle('is-valid', pesan === '' && field.type !== 'file' && field.value.trim() !== '');
        field.setAttribute('aria-invalid', pesan !== '' ? 'true' : 'false');
    }

    function validasi(field) {
        var pesan = cek(field);
        tampil(field, pesan);
        return pesan === '';
    }

    // Meter kekuatan password
    function skor(p) {
        var s = 0;
        if (p.length >= 8) s++;
        if (/[A-Za-z]/.test(p) && /\d/.test(p)) s++;
        if (/[A-Z]/.test(p) && /[a-z]/.test(p)) s++;
        if (/[^A-Za-z0-9]/.test(p) || p.length >= 12) s++;
        return s;
    }

    function pasangMeter(field) {
        var meter = document.querySelector('[data-strength-for="' + field.id + '"]');
        if (!meter) return;

        var label = meter.querySelector('.strength-label');
        var nama = ['', 'Lemah', 'Cukup', 'Baik', 'Kuat'];

        field.addEventListener('input', function () {
            var s = field.value ? Math.max(1, skor(field.value)) : 0;
            meter.className = 'strength' + (s ? ' show s' + s : '');
            label.textContent = s ? 'Kekuatan password: ' + nama[s] : '';
        });
    }

    // Preview cover
    function preview(field) {
        var tujuan = field.dataset.preview ? document.getElementById(field.dataset.preview) : null;
        var file = field.files && field.files[0];
        if (tujuan && file) {
            tujuan.innerHTML = '<img src="' + URL.createObjectURL(file) + '" alt="Preview cover" class="cover-preview-img">';
        }
    }

    // Ringkasan error di atas form
    function ringkasan(form, jumlah) {
        var box = form.querySelector('[data-summary]');
        if (!box) return;

        if (jumlah > 0) {
            box.querySelector('[data-summary-text]').textContent =
                'Ada ' + jumlah + ' isian yang perlu diperbaiki.';
            box.classList.remove('d-none');
        } else {
            box.classList.add('d-none');
        }
    }

    document.querySelectorAll('form[data-validate]').forEach(function (form) {
        form.setAttribute('novalidate', '');

        var fields = Array.prototype.slice.call(
            form.querySelectorAll('input:not([type=hidden]), select, textarea')
        );

        fields.forEach(function (field) {
            // Kode buku otomatis huruf besar
            if (field.dataset.uppercase !== undefined) {
                field.addEventListener('input', function () {
                    var pos = field.selectionStart;
                    field.value = field.value.toUpperCase();
                    field.setSelectionRange(pos, pos);
                });
            }

            if (field.type === 'password') pasangMeter(field);

            // Kolom file
            if (field.type === 'file') {
                field.addEventListener('change', function () {
                    var pesan = cek(field);
                    if (pesan) {
                        field.value = ''; // buang file yang nggak valid
                    } else {
                        preview(field);
                    }
                    tampil(field, pesan);
                });
                return;
            }

            field.addEventListener('blur', function () {
                validasi(field);
            });

            // Cek langsung saat mengetik (setelah kolom pernah dicek)
            field.addEventListener('input', function () {
                if (field.classList.contains('is-invalid') || field.classList.contains('is-valid')) {
                    validasi(field);
                }

                // Kalau password berubah, cek ulang kolom konfirmasinya
                if (field.type === 'password') {
                    var konfirmasi = fields.filter(function (f) {
                        return f.dataset.match === field.id;
                    })[0];
                    if (konfirmasi && konfirmasi.value !== '') validasi(konfirmasi);
                }
            });
        });

        form.addEventListener('submit', function (e) {
            var salah = fields.filter(function (f) {
                return !validasi(f);
            });

            ringkasan(form, salah.length);

            if (salah.length) {
                e.preventDefault();
                salah[0].focus();
                salah[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }

            // Cegah klik ganda
            var tombol = form.querySelector('button[type=submit]');
            if (tombol && tombol.dataset.loading) {
                tombol.dataset.asli = tombol.innerHTML;
                tombol.innerHTML = '<span class="spinner-border spinner-border-sm"></span> ' + tombol.dataset.loading;
                tombol.disabled = true;
            }
        });
    });

    // Kalau user menekan tombol Back, kembalikan tombol seperti semula
    window.addEventListener('pageshow', function () {
        document.querySelectorAll('form[data-validate] button[type=submit]').forEach(function (b) {
            if (b.dataset.asli) {
                b.innerHTML = b.dataset.asli;
                b.disabled = false;
            }
        });
    });
})();