
<?php
$oldId = old('id');
$isEdit = !empty($oldId);
?>

<div class="modal fade" id="mahasiswaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form method="post"
                  id="mahasiswaForm"
                  action="<?= site_url($isEdit ? 'mahasiswa/update' : 'mahasiswa/create') ?>">

                <?= csrf_field() ?>

                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">
                        <?= $isEdit ? 'Edit Data Mahasiswa' : 'Tambah Mahasiswa' ?>
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Tutup">
                    </button>
                </div>

                <div class="modal-body">

                    <input type="hidden"
                           name="id"
                           id="id"
                           value="<?= esc($oldId ?? '') ?>">

                    <div class="mb-3">
                        <label for="nim" class="form-label">NIM</label>
                        <input type="text"
                               name="nim"
                               id="nim"
                               class="form-control"
                               maxlength="20"
                               required
                               value="<?= esc(old('nim') ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Mahasiswa</label>
                        <input type="text"
                               name="nama"
                               id="nama"
                               class="form-control"
                               maxlength="100"
                               required
                               value="<?= esc(old('nama') ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label for="jurusan" class="form-label">Jurusan</label>
                        <input type="text"
                               name="jurusan"
                               id="jurusan"
                               class="form-control"
                               maxlength="100"
                               required
                               value="<?= esc(old('jurusan') ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email"
                               name="email"
                               id="email"
                               class="form-control"
                               maxlength="100"
                               value="<?= esc(old('email') ?? '') ?>">
                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit"
                            class="btn btn-primary"
                            id="btnSubmit">
                        <?= $isEdit ? 'Update Data' : 'Simpan Data' ?>
                    </button>

                </div>

            </form>
        </div>
    </div>
</div>

<?php if (
    session()->getFlashdata('errors') ||
    session()->getFlashdata('error') ||
    old('nim') !== null
): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalElement = document.getElementById('mahasiswaModal');

    if (modalElement && window.bootstrap) {
        bootstrap.Modal.getOrCreateInstance(modalElement).show();
    }
});
</script>
<?php endif; ?>
