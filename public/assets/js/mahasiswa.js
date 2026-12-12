$(function () {
    $('#mahasiswaTable').DataTable({
        language: {
            url: 'https://cdn.datatables.net/plug-ins/2.1.8/i18n/id.json'
        },
        pageLength: 10,
        lengthMenu: [5, 10, 25, 50, 100],
        ordering: true,
        searching: true,
        responsive: true
    });

    const modalElement = document.getElementById('mahasiswaModal');
    if (!modalElement) return;

    modalElement.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const form = document.getElementById('mahasiswaForm');
        if (!button) return;

        const isEdit = button && button.dataset.mode === 'edit';

        form.reset();

        if (isEdit) {
            document.getElementById('modalTitle').textContent = 'Edit Data Mahasiswa';
            form.action = window.mahasiswaUpdateUrl;
            document.getElementById('id').value = button.dataset.id || '';
            document.getElementById('nim').value = button.dataset.nim || '';
            document.getElementById('nama').value = button.dataset.nama || '';
            document.getElementById('jurusan').value = button.dataset.jurusan || '';
            document.getElementById('email').value = button.dataset.email || '';
            document.getElementById('btnSubmit').textContent = 'Update Data';
        } else {
            document.getElementById('modalTitle').textContent = 'Tambah Mahasiswa';
            form.action = window.mahasiswaCreateUrl;
            document.getElementById('id').value = '';
            document.getElementById('btnSubmit').textContent = 'Simpan Data';
        }
    });
});
