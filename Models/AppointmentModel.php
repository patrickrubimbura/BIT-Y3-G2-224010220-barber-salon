<?php
class AppointmentModel {
    public function __construct(private PDO $pdo) {}

    public function all(): array {
        return $this->pdo->query(
            "SELECT a.*, s.name AS service_name, st.full_name AS staff_name
             FROM appointments a
             JOIN services s ON a.service_id = s.service_id
             JOIN staff st ON a.staff_id = st.staff_id
             ORDER BY a.appointment_time DESC"
        )->fetchAll();
    }

    public function create(array $d): void {
        $stmt = $this->pdo->prepare(
            "INSERT INTO appointments
             (client_name, client_phone, service_id, staff_id, appointment_time, status)
             VALUES (?, ?, ?, ?, ?, 'pending')"
        );
        $stmt->execute([$d['client_name'], $d['client_phone'],
                        $d['service_id'], $d['staff_id'], $d['appointment_time']]);
    }

    public function updateStatus(int $id, string $status): void {
        $stmt = $this->pdo->prepare(
            "UPDATE appointments SET status = ? WHERE appointment_id = ?"
        );
        $stmt->execute([$status, $id]);
    }

    public function delete(int $id): void {
        $stmt = $this->pdo->prepare("DELETE FROM appointments WHERE appointment_id = ?");
        $stmt->execute([$id]);
    }
}