<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    // GET /users
    public function index()
    {
        $users = $this->db
            ->select('id, email')
            ->get('users')
            ->result();

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'status' => true,
                'data' => $users
            ]));
    }

    public function detail($id)
{
    $user = $this->db
        ->select('id, email')
        ->where('id', $id)
        ->get('users')
        ->row();

    // Jika user tidak ditemukan
    if (!$user) {

        return $this->output
            ->set_content_type('application/json')
            ->set_status_header(404)
            ->set_output(json_encode([
                'status' => false,
                'message' => 'User tidak ditemukan'
            ]));
    }

    // Response berhasil
    return $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode([
            'status' => true,
            'data' => $user
        ]));
}

// POST /users
public function create()
{
    // Ambil data JSON
    $input = json_decode(file_get_contents("php://input"));

    $email = $input->email ?? '';
    $password = $input->password ?? '';

    // Validasi sederhana
    if (!$email || !$password) {

        return $this->output
            ->set_content_type('application/json')
            ->set_status_header(400)
            ->set_output(json_encode([
                'status' => false,
                'message' => 'Email dan password wajib diisi'
            ]));
    }

    // Insert ke database
    $this->db->insert('users', [
        'email' => $email,
        'password' => $password
    ]);

    // Response
    return $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode([
            'status' => true,
            'message' => 'User berhasil ditambahkan'
        ]));
}

// PUT /users/{id}
public function update($id)
{
    // Ambil data JSON
    $input = json_decode(file_get_contents("php://input"));

    $email = $input->email ?? '';
    $password = $input->password ?? '';

    // Cek user ada atau tidak
    $user = $this->db
        ->where('id', $id)
        ->get('users')
        ->row();

    if (!$user) {

        return $this->output
            ->set_content_type('application/json')
            ->set_status_header(404)
            ->set_output(json_encode([
                'status' => false,
                'message' => 'User tidak ditemukan'
            ]));
    }

    // Data update
    $data = [];

    if ($email) {
        $data['email'] = $email;
    }

    if ($password) {
        $data['password'] = $password;
    }

    // Update database
    $this->db
        ->where('id', $id)
        ->update('users', $data);

    // Response
    return $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode([
            'status' => true,
            'message' => 'User berhasil diupdate'
        ]));
}

// DELETE /users/{id}
public function delete($id)
{
    // Cek user ada atau tidak
    $user = $this->db
        ->where('id', $id)
        ->get('users')
        ->row();

    if (!$user) {

        return $this->output
            ->set_content_type('application/json')
            ->set_status_header(404)
            ->set_output(json_encode([
                'status' => false,
                'message' => 'User tidak ditemukan'
            ]));
    }

    // Hapus user
    $this->db
        ->where('id', $id)
        ->delete('users');

    // Response
    return $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode([
            'status' => true,
            'message' => 'User berhasil dihapus'
        ]));
}

}