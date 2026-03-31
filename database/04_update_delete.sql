USE campus_event_management;

UPDATE events SET status='Cancelled' WHERE event_id=1;
DELETE FROM registrations WHERE event_id=1;