<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>
<div class="container main-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="page-title">Data Mahasiswa</h3>
            <p class="text-muted mb-0">Aplikasi CRUD CodeIgniter 4, MySQL dan DataTables</p>
        </div>

        <button class="btn btn-primary"
                type="button"
                data-bs-toggle="modal"
                data-bs-target="#mahasiswaModal"
                data-mode="create">
            + Tambah Mahasiswa
        </button>
    </div>

    <?php if ($success = session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= esc($success) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>

    <?php if ($error = session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= esc($error) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>

    <?php if ($errors = session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Periksa kembali input Anda:</strong>
            <ul class="mb-0">
                <?php foreach ($errors as $message): ?>
                    <li><?= esc($message) ?></li>
                <?php endforeach; ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table id="mahasiswaTable" class="table table-bordered table-hover align-middle w-100">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Jurusan</th>
                            <th>Email</th>
                            <th>Tanggal Input</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dataMahasiswa as $index => $row): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= esc($row['nim']) ?></td>
                                <td><?= esc($row['nama']) ?></td>
                                <td><?= esc($row['jurusan']) ?></td>
                                <td><?= esc($row['email'] ?? '') ?></td>
                                <td><?= esc($row['created_at'] ?? '') ?></td>
                                <td class="text-nowrap">
                                    <button type="button"
                                            class="btn btn-warning btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#mahasiswaModal"
                                            data-mode="edit"
                                            data-id="<?= (int) $row['id'] ?>"
                                            data-nim="<?= esc($row['nim'], 'attr') ?>"
                                            data-nama="<?= esc($row['nama'], 'attr') ?>"
                                            data-jurusan="<?= esc($row['jurusan'], 'attr') ?>"
                                            data-email="<?= esc($row['email'] ?? '', 'attr') ?>">
                                        Edit
                                    </button>

                                    <form action="<?= site_url('mahasiswa/delete') ?>"
                                          method="post"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->include('mahasiswa/modal_form') ?>

<?= $this->endSection() ?>
