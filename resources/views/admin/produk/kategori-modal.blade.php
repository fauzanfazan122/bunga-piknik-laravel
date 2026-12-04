<div class="modal fade" id="modalTambahKategori" tabindex="-1" aria-labelledby="judulModalKategori" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="formTambahKategori" action="{{ route('admin.kategori.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="judulModalKategori">Tambah Kategori Baru</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <label for="namaKategori" class="form-label">Nama kategori</label>
                    <input type="text" name="nama" id="namaKategori" class="form-control"
                        maxlength="100" placeholder="Contoh: dekorasi meja" required>
                    <div id="errorKategori" class="invalid-feedback"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="tombolSimpanKategori" class="btn btn-primary">Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const kategoriSelect = document.getElementById('kategori');
        const modalKategori = document.getElementById('modalTambahKategori');
        const formKategori = document.getElementById('formTambahKategori');
        const inputNama = document.getElementById('namaKategori');
        const pesanError = document.getElementById('errorKategori');
        const tombolSimpan = document.getElementById('tombolSimpanKategori');
        const pilihanTambah = '__tambah_kategori__';
        let pilihanSebelumnya = kategoriSelect.value;

        kategoriSelect.addEventListener('change', function () {
            if (this.value === pilihanTambah) {
                this.value = pilihanSebelumnya;
                bootstrap.Modal.getOrCreateInstance(modalKategori).show();
                return;
            }

            pilihanSebelumnya = this.value;
        });

        modalKategori.addEventListener('shown.bs.modal', function () {
            inputNama.focus();
        });

        formKategori.addEventListener('submit', async function (event) {
            event.preventDefault();
            pesanError.textContent = '';
            inputNama.classList.remove('is-invalid');
            tombolSimpan.disabled = true;

            try {
                const response = await fetch(formKategori.action, {
                    method: 'POST',
                    body: new FormData(formKategori),
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                const hasil = await response.json();

                if (!response.ok) {
                    inputNama.classList.add('is-invalid');
                    pesanError.textContent = hasil.errors?.nama?.[0] || hasil.message || 'Kategori gagal disimpan.';
                    return;
                }

                const opsi = new Option(hasil.kategori.label, hasil.kategori.nama, true, true);
                kategoriSelect.add(opsi);
                pilihanSebelumnya = hasil.kategori.nama;
                formKategori.reset();
                bootstrap.Modal.getOrCreateInstance(modalKategori).hide();
            } catch (error) {
                inputNama.classList.add('is-invalid');
                pesanError.textContent = 'Terjadi kesalahan. Silakan coba lagi.';
            } finally {
                tombolSimpan.disabled = false;
            }
        });
    });
</script>
