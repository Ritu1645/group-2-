SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;

CREATE TABLE account (
    account_no INT(11) NOT NULL AUTO_INCREMENT,
    customer_id INT(11) NOT NULL,
    balance FLOAT DEFAULT 0,
    pin_code INT(11) DEFAULT NULL,
    status VARCHAR(20) DEFAULT 'pending',
    PRIMARY KEY (account_no)
);

INSERT INTO account (account_no, customer_id, balance, pin_code, status)
VALUES
(100130, 100101, 0, 9999, 'active'),
(100132, 100103, 0, 1234, 'active'),
(100133, 100104, 0, 1234, 'active'),
(100135, 100106, 0, 1234, 'pending'),
(100136, 100107, 0, 1234, 'pending'),
(100137, 100107, 0, 1234, 'pending');


CREATE TABLE beneficiary (
  source_acc_no INT(11),
  ben_acc_no INT(11),
  ben_name TEXT NOT NULL
);

INSERT INTO beneficiary (source_acc_no, ben_acc_no, ben_name)
VALUES
(100130, 100135, 'pppp');

CREATE TABLE customer (
  customer_id INT(11) NOT NULL AUTO_INCREMENT,
  nid VARCHAR(255) NOT NULL,
  first_name VARCHAR(255),
  last_name VARCHAR(255),
  picture TEXT,
  email VARCHAR(255),
  phone VARCHAR(100) NOT NULL,
  gender VARCHAR(10),
  address TEXT,
  division VARCHAR(50),
  district VARCHAR(50),
  dob DATE,
  PRIMARY KEY (customer_id, nid)
);

INSERT INTO customer 
(customer_id, nid, first_name, last_name, picture, email, phone, gender, address, division, district, dob)
VALUES
(100101, '123456789123456', 'Nabila', 'Tasnim', NULL, 'nabila@gmail.com', '01756895645', 'Male', 'adsfasdf', 'asdfasd', 'asdfasdf', '0000-00-00'),
(100103, '123456789548652', 'Nabila', 'N', NULL, 'nnabila2862@gmail.com', '0171757845', 'Female', 'hajipara,rangpur', 'Rangpur', 'Rangpur', '0000-00-00'),
(100105, '555555555555555', 'ab', 'ou', NULL, 'ab@gmail.com', '0145894', 'Male', 'rg', 'Rangpur', 'Rangpur', '0000-00-00'),
(100106, '154897654825655', 'aaa', 'bbb', NULL, 'abb@gmail.com', '01554865894', 'Male', 'rrrr', 'r', 'd', '0000-00-00'),
(100107, '2547895465255652', 'pp', 'pp', NULL, 'rukaiaritu@gmail.com', '125', 'Female', 'qq', 'qq', 'qq', '0000-00-00'),
(100108, '2547895465255652', 'pp', 'pp', NULL, 'rukaiaritu@gmail.com', '125', 'Female', 'qq', 'qq', 'qq', '0000-00-00');

CREATE TABLE employee (
  employee_id INT(11) NOT NULL,
  first_name VARCHAR(50),
  last_name VARCHAR(50),
  nid VARCHAR(30),
  phone VARCHAR(20),
  email VARCHAR(255),
  gender VARCHAR(10),
  address TEXT,
  designation VARCHAR(50),
  employee_type INT(11) NOT NULL,
  salary FLOAT,
  dob DATE,
  password VARCHAR(255) NOT NULL,
  PRIMARY KEY (employee_id)
);

INSERT INTO employee 
(employee_id, first_name, last_name, nid, phone, email, gender, address, designation, employee_type, salary, dob, password)
VALUES
(100053, 'MD', 'MD', '1234567890', '01712345678', 'MD@gmail.com', 'Male', 'Dhaka', 'Manager', 1, 50000, NULL, '1234'),
(100054, 'Neyna', 'Khan', '0123456789', '01098765432', 'khan@gmail.com', 'Female', 'Rangpur', 'Officer', 2, 40000, NULL, '1234');
SELECT * FROM account WHERE account_no = '100130'; 
SELECT * FROM customer WHERE customer_id ='100101';

CREATE TABLE transaction (
  transaction_id INT(11) NOT NULL,
  account_no INT(11),
  trx_type VARCHAR(11),
  amount FLOAT,
  date DATE,
  PRIMARY KEY (transaction_id),
  KEY account_no (account_no)
);

COMMIT;
