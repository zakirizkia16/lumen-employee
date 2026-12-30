<?php
namespace App\Http\Controllers;
use App\Services\EmployeeApi;
use Illuminate\Http\Request;
use Throwable;

class EmployeeController
{
    private EmployeeApi $api;
    public function __construct() { $this->api = new EmployeeApi(); }

    private function error(Throwable $e)
    {
        error_log($e->getMessage());
        return response(view('error', ['message' => 'Data tidak dapat diproses. Periksa koneksi API atau pastikan data masih tersedia.'])->render(), 502);
    }

    private function validToken(Request $request): bool
    {
        $token = $request->input('_token');
        return is_string($token) && hash_equals($_SESSION['csrf'], $token);
    }

    private function validateData(Request $request): array
    {
        $data = [];
        $errors = [];
        foreach (['firstName', 'lastName', 'email', 'age'] as $key) {
            $value = $request->input($key);
            $data[$key] = is_string($value) ? trim($value) : '';
        }
        foreach (['firstName', 'lastName'] as $key) {
            if ($data[$key] === '' || strlen($data[$key]) > 80) $errors[] = 'Nama wajib diisi, maksimal 80 karakter.';
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || strlen($data['email']) > 150) $errors[] = 'Email tidak valid.';
        if (!ctype_digit($data['age']) || (int)$data['age'] < 18 || (int)$data['age'] > 100) $errors[] = 'Usia harus 18 sampai 100 tahun.';
        if (!$errors) $data['age'] = (int)$data['age'];
        return [$data, $errors];
    }

    public function index(Request $request)
    {
        try {
            $employees = $this->api->all();
            $query = $request->query('q', '');
            $q = is_string($query) ? trim($query) : '';
            if ($q !== '') $employees = array_values(array_filter($employees, fn($row) =>
                stripos(($row['firstName'] ?? '') . ' ' . ($row['lastName'] ?? '') . ' ' . ($row['email'] ?? ''), $q) !== false));
            $flash = $_SESSION['flash'] ?? null;
            unset($_SESSION['flash']);
            return view('employees.index', compact('employees', 'q', 'flash'));
        } catch (Throwable $e) { return $this->error($e); }
    }

    public function create() { return view('employees.form', ['employee' => [], 'editing' => false, 'errors' => []]); }

    public function show($id)
    {
        try { return view('employees.show', ['employee' => $this->api->find((int)$id)]); }
        catch (Throwable $e) { return $this->error($e); }
    }

    public function edit($id)
    {
        try { return view('employees.form', ['employee' => $this->api->find((int)$id), 'editing' => true, 'errors' => []]); }
        catch (Throwable $e) { return $this->error($e); }
    }

    public function store(Request $request)
    {
        if (!$this->validToken($request)) return response('Token CSRF tidak valid.', 419);
        [$data, $errors] = $this->validateData($request);
        if ($errors) return response(view('employees.form', ['employee' => $data, 'editing' => false, 'errors' => $errors])->render(), 422);
        try {
            $this->api->create($data);
            $_SESSION['flash'] = 'Data berhasil ditambahkan.';
            return redirect('/employees');
        } catch (Throwable $e) { return $this->error($e); }
    }

    public function update(Request $request, $id)
    {
        if (!$this->validToken($request)) return response('Token CSRF tidak valid.', 419);
        [$data, $errors] = $this->validateData($request);
        if ($errors) return response(view('employees.form', ['employee' => array_merge($data, ['id' => $id]), 'editing' => true, 'errors' => $errors])->render(), 422);
        try {
            $this->api->update((int)$id, $data);
            $_SESSION['flash'] = 'Data berhasil diperbarui.';
            return redirect('/employees');
        } catch (Throwable $e) { return $this->error($e); }
    }

    public function destroy(Request $request, $id)
    {
        if (!$this->validToken($request)) return response('Token CSRF tidak valid.', 419);
        try {
            $this->api->delete((int)$id);
            $_SESSION['flash'] = 'Data berhasil dihapus.';
            return redirect('/employees');
        } catch (Throwable $e) { return $this->error($e); }
    }
}
