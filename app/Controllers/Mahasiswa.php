<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Mahasiswa extends BaseController
{
    protected MahasiswaModel $mahasiswaModel;

    public function __construct()
    {
        $this->mahasiswaModel = new MahasiswaModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        return view('mahasiswa/index', [
            'title' => 'Data Mahasiswa',
            'dataMahasiswa' => $this->mahasiswaModel
                ->orderBy('id', 'DESC')
                ->findAll(),
        ]);
    }

    public function create()
    {
        return $this->saveMahasiswa();
    }

    public function update()
    {
        return $this->saveMahasiswa((int) $this->request->getPost('id'));
    }

    private function saveMahasiswa(?int $id = null)
    {
        $rules = [
            'nim'     => 'required|max_length[20]',
            'nama'    => 'required|max_length[100]',
            'jurusan' => 'required|max_length[100]',
            'email'   => 'permit_empty|valid_email|max_length[100]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(site_url('/'))
                ->withInput()
                ->with('errors', $this->validator->getErrors())
                ->with('formData', $this->request->getPost());
        }

        if ($id !== null && $id <= 0) {
            return redirect()->to(site_url('/'))
                ->with('error', 'ID mahasiswa tidak valid.');
        }

        $nim = trim((string) $this->request->getPost('nim'));
        $existing = $this->mahasiswaModel
            ->where('nim', $nim)
            ->first();

        if ($existing && (int) $existing['id'] !== $id) {
            return redirect()->to(site_url('/'))
                ->withInput()
                ->with('error', 'NIM sudah terdaftar.');
        }

        $data = [
            'nim'     => $nim,
            'nama'    => trim((string) $this->request->getPost('nama')),
            'jurusan' => trim((string) $this->request->getPost('jurusan')),
            'email'   => trim((string) $this->request->getPost('email')) ?: null,
        ];

        if ($id === null) {
            $this->mahasiswaModel->insert($data);
            $message = 'Data mahasiswa berhasil ditambahkan.';
        } else {
            if (! $this->mahasiswaModel->find($id)) {
                throw PageNotFoundException::forPageNotFound('Data mahasiswa tidak ditemukan.');
            }

            $this->mahasiswaModel->update($id, $data);
            $message = 'Data mahasiswa berhasil diperbarui.';
        }

        return redirect()->to(site_url('/'))->with('success', $message);
    }

    public function delete()
    {
        $id = (int) $this->request->getPost('id');

        if ($id <= 0) {
            return redirect()->to(site_url('/'))
                ->with('error', 'ID mahasiswa tidak valid.');
        }

        if (! $this->mahasiswaModel->find($id)) {
            return redirect()->to(site_url('/'))
                ->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        $this->mahasiswaModel->delete($id);

        return redirect()->to(site_url('/'))
            ->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}
