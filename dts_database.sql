CREATE DATABASE IF NOT EXISTS dts_db;
USE dts_db;

DROP TABLE IF EXISTS routing;
DROP TABLE IF EXISTS documents;
DROP TABLE IF EXISTS employees;
DROP TABLE IF EXISTS departments;

CREATE TABLE departments (
    dept_id    INT AUTO_INCREMENT PRIMARY KEY,
    dept_name  VARCHAR(100) NOT NULL UNIQUE,
    dept_head  VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE employees (
    emp_id     INT AUTO_INCREMENT PRIMARY KEY,
    dept_id    INT NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name  VARCHAR(50) NOT NULL,
    email      VARCHAR(100) NOT NULL UNIQUE,
    position   VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (dept_id) REFERENCES departments(dept_id) ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE documents (
    doc_id      INT AUTO_INCREMENT PRIMARY KEY,
    created_by  INT NOT NULL,
    dept_id     INT NOT NULL,
    doc_title   VARCHAR(200) NOT NULL,
    doc_type    VARCHAR(50) NOT NULL,
    description TEXT,
    status      ENUM('Pending','In Transit','Received','Approved','Rejected','Archived') DEFAULT 'Pending',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES employees(emp_id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (dept_id)    REFERENCES departments(dept_id) ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE routing (
    route_id   INT AUTO_INCREMENT PRIMARY KEY,
    doc_id     INT NOT NULL,
    from_dept  INT NOT NULL,
    to_dept    INT NOT NULL,
    handled_by INT NOT NULL,
    action     ENUM('Forwarded','Received','Approved','Rejected','Returned') NOT NULL,
    remarks    TEXT,
    routed_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (doc_id)     REFERENCES documents(doc_id)    ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (from_dept)  REFERENCES departments(dept_id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (to_dept)    REFERENCES departments(dept_id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (handled_by) REFERENCES employees(emp_id)    ON DELETE CASCADE ON UPDATE CASCADE
);

INSERT INTO departments (dept_name, dept_head) VALUES
('Administration', 'Maria Santos'),
('Finance',        'Jose Reyes'),
('HR',             'Ana Cruz'),
('IT',             'Mark Lim');

INSERT INTO employees (dept_id, first_name, last_name, email, position) VALUES
(1, 'Maria', 'Santos', 'maria@dts.gov', 'Admin Officer'),
(2, 'Jose',  'Reyes',  'jose@dts.gov',  'Finance Head'),
(3, 'Ana',   'Cruz',   'ana@dts.gov',   'HR Manager'),
(4, 'Mark',  'Lim',    'mark@dts.gov',  'IT Head');

INSERT INTO documents (created_by, dept_id, doc_title, doc_type, description, status) VALUES
(1, 1, 'Budget Proposal FY2025',  'Memorandum', 'Annual budget proposal for FY2025',    'Approved'),
(2, 2, 'Leave Form - Ana Cruz',   'Request',    'Leave application for Ana Cruz',        'Pending'),
(3, 3, 'Server Upgrade Request',  'Technical',  'Request to upgrade IT infrastructure', 'In Transit'),
(4, 4, 'Procurement Request',     'Memorandum', 'Office supplies procurement request',  'Rejected');

INSERT INTO routing (doc_id, from_dept, to_dept, handled_by, action, remarks) VALUES
(1, 1, 2, 1, 'Forwarded', 'For finance review'),
(1, 2, 1, 2, 'Approved',  'Budget approved for FY2025'),
(3, 3, 4, 3, 'Forwarded', 'Forwarded to IT for review');