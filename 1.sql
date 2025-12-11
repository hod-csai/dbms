-- EXPERIMENT 1: Employee Table Operations (MySQL)

-- Create Table
CREATE TABLE employee (
    empno INT,
    ename VARCHAR(10),
    job VARCHAR(10),
    mgr_no INT,
    sal DECIMAL(10,2),
    commission DECIMAL(10,2)
);

-- Insert Records
INSERT INTO employee VALUES
(101, 'abhi', 'manager', 1234, 10000, 70),
(102, 'rohith', 'analyst', 2345, 9000, 65),
(103, 'david', 'analyst', 3456, 9000, 65),
(104, 'rahul', 'clerk', 4567, 7000, 55),
(105, 'pramod', 'salesman', 5678, 5000, 50);

-- 1. Create User & Grant Permissions
CREATE USER 'dbms'@'localhost' IDENTIFIED BY 'dbms403';
GRANT ALL PRIVILEGES ON *.* TO 'dbms'@'localhost';
FLUSH PRIVILEGES;

-- 2. Insert & Rollback
START TRANSACTION;
INSERT INTO employee VALUES(106, 'shashi', 'HR', 5509, 50000, 80);
ROLLBACK;

-- 3. Add Constraints
ALTER TABLE employee MODIFY empno INT PRIMARY KEY;
ALTER TABLE employee MODIFY ename VARCHAR(10) NOT NULL;

-- 4. Test NULL Insertion (these succeed)
INSERT INTO employee VALUES(108, 'kumar', 'clerk', 1234, NULL, 50);
INSERT INTO employee VALUES(109, 'vijay', 'analyst', 2345, 8000, NULL);