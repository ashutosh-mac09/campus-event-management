SELECT * FROM students;

SELECT COUNT(*) FROM registrations;

SELECT s.full_name,e.event_name FROM students s JOIN registrations r ON s.student_id=r.student_id JOIN events e ON e.event_id=r.event_id;