-- Create Employee table
CREATE TABLE Employee (
    empno INT,
    ename VARCHAR(10),
    job VARCHAR(10),
    mgr INT,
    sal INT,
    commission INT
);

-- Insert five records
INSERT INTO Employee VALUES 
(101, 'abhi', 'manager', 1234, 10000, 70),
(102, 'rohith', 'analyst', 2345, 9000, 65),
(103, 'david', 'analyst', 3456, 9000, 65),
(104, 'rahul', 'clerk', 4567, 7000, 55),
(105, 'pramod', 'salesman', 5678, 5000, 50);

-- Update job for empno 103
UPDATE Employee SET job = 'trainee' WHERE empno = 103;

-- Rename column mgr to manager_no
ALTER TABLE Employee CHANGE mgr manager_no INT;

-- Delete employee with empno 105
DELETE FROM Employee WHERE empno = 105;

-- View final records
SELECT * FROM Employee;