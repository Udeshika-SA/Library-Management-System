DELIMITER $$

CREATE TRIGGER check_quantity
BEFORE INSERT ON borrow
FOR EACH ROW
BEGIN
    DECLARE qty INT;
    SELECT quantity INTO qty FROM books WHERE book_id=NEW.book_id;

    IF qty <= 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT='Book not available';
    END IF;
END $$

-- CREATE TRIGGER fine_trigger
-- AFTER UPDATE ON borrow
-- FOR EACH ROW
-- BEGIN
--     IF NEW.return_date > DATE_ADD(NEW.borrow_date, INTERVAL 7 DAY) THEN
--         INSERT INTO fines(borrow_id,amount)
--         VALUES(NEW.borrow_id,50.00);
--     END IF;
-- END $$

DELIMITER ;