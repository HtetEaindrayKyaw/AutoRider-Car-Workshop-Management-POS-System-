<?php
require 'dbconnection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['appointment_id'])) {
    $appointmentId = $_POST['appointment_id'];

    $stmt = $conn->prepare("
        SELECT 
            a.AppointmentID, a.AppointmentDate, a.Status,
            CONCAT(c.FirstName, ' ', c.LastName) AS CustomerName,
            GROUP_CONCAT(DISTINCT s.ServiceName SEPARATOR ', ') AS ServiceNames,
            t.FirstName AS TechFirst, t.LastName AS TechLast,
            v.Make, v.Model, v.LicensePlate
        FROM appointment a
        LEFT JOIN customer c ON a.CustomerID = c.CustomerID
        LEFT JOIN service_appointment sa ON a.AppointmentID = sa.AppointmentID
        LEFT JOIN service s ON sa.ServiceID = s.ServiceID
        LEFT JOIN technician t ON a.TechnicianID = t.TechnicianID
        LEFT JOIN vehicle v ON v.CustomerID = c.CustomerID
        WHERE a.AppointmentID = ?
        GROUP BY a.AppointmentID
    ");
    $stmt->bind_param("s", $appointmentId);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment;filename="appointment_' . $appointmentId . '.csv"');

        $output = fopen('php://output', 'w');
        fputcsv($output, array_keys($row));
        fputcsv($output, $row);
        fclose($output);
        exit();
    } else {
        echo "Invalid appointment.";
    }
} else {
    echo "No appointment ID received.";
}
?>
