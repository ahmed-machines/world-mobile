<?php

declare(strict_types=1);

namespace App\Models;

class ContactMessage extends BaseModel
{
    protected string $table = 'contact_messages';

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO contact_messages (name, email, subject, message)
             VALUES (:name, :email, :subject, :message)'
        );
        $stmt->execute([
            'name'    => $data['name'],
            'email'   => $data['email'],
            'subject' => $data['subject'],
            'message' => $data['message'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function allNewest(): array
    {
        return $this->db->query('SELECT * FROM contact_messages ORDER BY is_read ASC, id DESC')->fetchAll();
    }

    public function markRead(int $id): bool
    {
        $stmt = $this->db->prepare('UPDATE contact_messages SET is_read = 1 WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function countUnread(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0')->fetchColumn();
    }
}
