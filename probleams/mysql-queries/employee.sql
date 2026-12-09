
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL
);

INSERT INTO users (name, email) VALUES
('Amit',   'amit@gmail.com'),
('Ravi',   'ravi@gmail.com'),
('Neha',   'neha@gmail.com'),
('Aman',   'amit@gmail.com'),        -- duplicate
('Pooja',  'pooja@gmail.com'),
('Rahul',  'rahul@gmail.com'),
('Kiran',  'kiran@gmail.com'),
('Suman',  'neha@gmail.com'),        -- duplicate
('Vikas',  'vikas@gmail.com'),
('Anita',  'amit@gmail.com');        -- duplicate


SELECT email, COUNT(*) as count
FROM users
GROUP BY email
HAVING COUNT(*) > 1;



----------------------------------------------

CREATE TABLE department (
    id INT AUTO_INCREMENT PRIMARY KEY,
    dept_name VARCHAR(100) NOT NULL
);


CREATE TABLE employee (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    dept_id INT NOT NULL,
    manager_id INT DEFAULT NULL,
    CONSTRAINT fk_employee_dept FOREIGN KEY (dept_id) REFERENCES department(id),
    CONSTRAINT fk_employee_manager FOREIGN KEY (manager_id) REFERENCES employee(id)
);


INSERT INTO department (dept_name) VALUES
('HR'),
('IT'),
('Finance'),
('Marketing');


INSERT INTO employee (name, dept_id, manager_id) VALUES
('Alice', 1, NULL),   -- HR head
('Bob', 1, 1),        -- HR employee, manager = Alice
('Charlie', 2, NULL), -- IT head
('Carl', 2, 2), -- IT head
('David', 2, 3),      -- IT employee, manager = Charlie
('Eve', 3, NULL),     -- Finance head
('Frank', 3, 5),      -- Finance employee, manager = Eve
('Grace', 4, NULL);   -- Marketing head


-- Fetch manager name, manager id, count of employees reporting

SELECT 
    em.id AS manager_id, 
    em.name AS manager_name, 
    COUNT(e.id) AS employees_count
FROM employee AS em
LEFT JOIN employee AS e ON e.manager_id = em.id
WHERE em.manager_id IS NULL
GROUP BY em.id, em.name;


CREATE TABLE employees (
    id INT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    dept VARCHAR(10) NOT NULL,
    salary INT NOT NULL,
    city VARCHAR(50) NOT NULL
);

INSERT INTO employees (id, name, dept, salary, city) VALUES
(101, 'John',   'HR',  50000, 'New Delhi'),
(102, 'Robin',  'QA',  60000, 'Bangalore'),
(103, 'Alya',   'HR',  35000, 'Chennai'),
(104, 'Yusuf',  'SYS', 68000, 'Hyderabad'),
(105, 'Ravi',   'SYS', 62000, 'Bangalore'),
(106, 'Raj',    'HR',  45000, 'Chennai'),
(107, 'Jayant', 'SYS', 25000, 'Ranchi'),
(108, 'Pratik', 'OP',  35000, 'Ahmedabad'),
(109, 'Neil',   'HR',  25000, 'Bangalore');


select count(id), dept from employees group by dept;

select count(*) as emp_count, dept from employees group by dept having count(*) > 2;



-- Find employees working in the IT department.

select name, d.dept_name from employees as e left join departments as d on d.id = e.dept_id 
where d.dept_name = 'IT';


-- Find employees whose salary is between 30,000 and 60,000.

select name, salary from employees where salary between 30000 and 60000;


-- Find the second-highest salary.

select name, salary from employees order by salary desc limit 1 offset 1;


-- Find the third-highest salary without using LIMIT or OFFSET.

SELECT MAX(salary) AS third_highest_salary from employees WHERE salary < (
    SELECT MAX(salary)
    FROM employees
    WHERE salary < (
        SELECT MAX(salary)
        FROM employees
    )
);