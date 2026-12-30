<?php
namespace App\Services;
use GuzzleHttp\Client;
use RuntimeException;

class EmployeeApi
{
    private Client $client;
    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => rtrim(env('API_BASE_URL', 'https://dummyjson.com/'), '/') . '/',
            'timeout' => 12,
            'connect_timeout' => 5,
            'headers' => ['Accept' => 'application/json'],
        ]);
    }

    private function request(string $method, string $path, ?array $data = null): array
    {
        $response = $this->client->request($method, $path, $data === null ? [] : ['json' => $data]);
        $json = json_decode((string) $response->getBody(), true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($json)) throw new RuntimeException('Respons API tidak valid.');
        return $json;
    }

    public function all(): array
    {
        $json = $this->request('GET', 'users?limit=0&select=id,firstName,lastName,email,age');
        if (!isset($json['users']) || !is_array($json['users'])) {
            throw new RuntimeException('Data users tidak ditemukan.');
        }
        $rows = [];
        foreach ($json['users'] as $user) $rows[$user['id']] = $user;
        // DummyJSON does not persist mutations. Overlay successful changes for this login session.
        foreach ($_SESSION['employee_changes'] ?? [] as $id => $row) {
            if ($row === null) unset($rows[$id]); else $rows[$id] = $row;
        }
        ksort($rows);
        $added = array_filter($rows, fn($row) => !empty($row['local']));
        $original = array_filter($rows, fn($row) => empty($row['local']));
        return array_values(array_reverse($added, true) + $original);
    }

    public function find(int $id): array
    {
        if (array_key_exists($id, $_SESSION['employee_changes'] ?? [])) {
            $row = $_SESSION['employee_changes'][$id];
            if ($row === null) throw new RuntimeException('Data sudah dihapus.');
            return $row;
        }
        return $this->request('GET', "users/$id");
    }

    public function create(array $data): void
    {
        $row = $this->request('POST', 'users/add', $data);
        if (!isset($row['id'])) throw new RuntimeException('API tidak mengembalikan ID.');
        // Simulated POST returns the same ID for subsequent adds, so use a unique session ID.
        $id = $_SESSION['next_local_id'] ?? 1000000;
        $_SESSION['next_local_id'] = $id + 1;
        $_SESSION['employee_changes'][$id] = array_merge($row, $data, ['id' => $id, 'local' => true]);
    }

    public function update(int $id, array $data): void
    {
        $current = $this->find($id);
        // A simulated create cannot be addressed on the remote server.
        $row = !empty($current['local']) ? $current : $this->request('PUT', "users/$id", $data);
        $_SESSION['employee_changes'][$id] = array_merge($current, $row, $data, ['id' => $id]);
    }

    public function delete(int $id): void
    {
        $current = $this->find($id);
        if (empty($current['local'])) $this->request('DELETE', "users/$id");
        $_SESSION['employee_changes'][$id] = null;
    }
}
