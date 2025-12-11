-- Create Employee table with records
CREATE TABLE Employee (
    E_id INT,
    E_name VARCHAR(10),
    age INT,
    salary INT
);

-- Insert five records
INSERT INTO Employee VALUES 
(10, 'abhi', 25, 10000),
(20, 'rohith', 30, 9000),
(30, 'david', 28, 9000),
(40, 'rahul', 29, 7000),
(50, 'pramod', 31, 8000);

-- Count number of employee names
SELECT COUNT(E_name) AS employee_count FROM Employee;

-- Find maximum age
SELECT MAX(age) AS max_age FROM Employee;

-- Find minimum age
SELECT MIN(age) AS min_age FROM Employee;

-- Find salaries in ascending order
SELECT * FROM Employee ORDER BY salary ASC;

-- Find grouped salaries
SELECT salary, COUNT(*) AS count FROM Employee GROUP BY salary;