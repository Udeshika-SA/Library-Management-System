CREATE VIEW borrowed_books AS
SELECT b.title, m.name, br.borrow_date, br.status
FROM borrow br
JOIN books b ON br.book_id=b.book_id
JOIN members m ON br.member_id=m.member_id;

CREATE VIEW book_summary AS
SELECT category, COUNT(*) total FROM books GROUP BY category;

CREATE INDEX idx_title 
ON books(title);

CREATE INDEX idx_author 
ON books(author);

CREATE INDEX idx_category 
ON books(category);