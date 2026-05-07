<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use Firebase\JWT\JWT;

class Auth extends CI_Controller {

    private $secret_key = "JWT_SECRET_KEY";

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function login()
    {
        // Ambil data JSON dari body request
        $input = json_decode(file_get_contents("php://input"));

        $email = $input->email ?? '';
        $password = $input->password ?? '';

        // Cari user berdasarkan email
        $user = $this->db
            ->where('email', $email)
            ->get('users')
            ->row();

        // Validasi user
        if (!$user || $user->password != $password) {

            return $this->output
                ->set_content_type('application/json')
                ->set_status_header(401)
                ->set_output(json_encode([
                    'status' => false,
                    'message' => 'Email atau password salah'
                ]));
        }

        // Payload JWT
        $payload = [
            'id' => $user->id,
            'email' => $user->email,
            'iat' => time(),
            'exp' => time() + 3600
        ];

        // Generate token
        $token = JWT::encode($payload, $this->secret_key, 'HS256');

        // Response
        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'status' => true,
                'message' => 'Login berhasil',
                'token' => $token
            ]));
    }
}