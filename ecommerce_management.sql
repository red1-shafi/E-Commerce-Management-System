CREATE DATABASE IF NOT EXISTS ecommerce_management;
USE ecommerce_management;

DROP TABLE IF EXISTS Delivery;
DROP TABLE IF EXISTS Payment;
DROP TABLE IF EXISTS Order_Details;
DROP TABLE IF EXISTS Orders;
DROP TABLE IF EXISTS Product;
DROP TABLE IF EXISTS Category;
DROP TABLE IF EXISTS Customer;

CREATE TABLE Customer (
    Customer_ID INT PRIMARY KEY,
    Customer_Name VARCHAR(100) NOT NULL,
    Email VARCHAR(100) UNIQUE,
    Phone VARCHAR(20),
    Address VARCHAR(200)
);

CREATE TABLE Category (
    Category_ID INT PRIMARY KEY,
    Category_Name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE Product (
    Product_ID INT PRIMARY KEY,
    Product_Name VARCHAR(100) NOT NULL,
    Price DECIMAL(10,2) NOT NULL,
    Description VARCHAR(255),
    Stock_Quantity INT NOT NULL,
    Category_ID INT NOT NULL,
    FOREIGN KEY (Category_ID) REFERENCES Category(Category_ID)
);

CREATE TABLE Orders (
    Order_ID INT PRIMARY KEY,
    Customer_ID INT NOT NULL,
    Order_Date DATE NOT NULL,
    FOREIGN KEY (Customer_ID) REFERENCES Customer(Customer_ID)
);

CREATE TABLE Order_Details (
    Order_ID INT,
    Product_ID INT,
    Quantity INT NOT NULL,
    PRIMARY KEY (Order_ID, Product_ID),
    FOREIGN KEY (Order_ID) REFERENCES Orders(Order_ID),
    FOREIGN KEY (Product_ID) REFERENCES Product(Product_ID)
);

CREATE TABLE Payment (
    Payment_ID INT PRIMARY KEY,
    Order_ID INT NOT NULL UNIQUE,
    Payment_Method VARCHAR(50) NOT NULL,
    Payment_Status VARCHAR(30) NOT NULL DEFAULT 'Pending',
    FOREIGN KEY (Order_ID) REFERENCES Orders(Order_ID)
);

CREATE TABLE Delivery (
    Delivery_ID INT PRIMARY KEY,
    Order_ID INT NOT NULL UNIQUE,
    Delivery_Address VARCHAR(200) NOT NULL,
    Delivery_Status VARCHAR(30) NOT NULL DEFAULT 'Pending',
    FOREIGN KEY (Order_ID) REFERENCES Orders(Order_ID)
);

INSERT INTO Customer VALUES
(1, 'Rahim Ahmed', 'rahim@gmail.com', '01711111111', 'Dhaka'),
(2, 'Karim Hasan', 'karim@gmail.com', '01822222222', 'Chattogram'),
(3, 'Nusrat Jahan', 'nusrat@gmail.com', '01933333333', 'Dhaka'),
(4, 'Sakib Khan', 'sakib@gmail.com', '01644444444', 'Rajshahi'),
(5, 'Mim Akter', 'mim@gmail.com', '01555555555', 'Sylhet');

INSERT INTO Category VALUES
(1, 'Electronics'),
(2, 'Clothing'),
(3, 'Books'),
(4, 'Accessories');

INSERT INTO Product VALUES
(1, 'Wireless Mouse', 800.00, 'Basic wireless mouse', 30, 1),
(2, 'Keyboard', 1200.00, 'USB keyboard', 20, 1),
(3, 'T-Shirt', 700.00, 'Cotton T-shirt', 40, 2),
(4, 'Hoodie', 1500.00, 'Casual hoodie', 15, 2),
(5, 'Database Book', 600.00, 'Introduction to DBMS', 25, 3),
(6, 'Programming Book', 750.00, 'Basic programming book', 18, 3),
(7, 'Backpack', 1000.00, 'Student backpack', 20, 4),
(8, 'Water Bottle', 400.00, 'Reusable water bottle', 35, 4);

INSERT INTO Orders VALUES
(1001, 1, '2026-11-20'),
(1002, 2, '2026-11-21'),
(1003, 1, '2026-11-22'),
(1004, 3, '2026-11-22'),
(1005, 4, '2026-11-23');

INSERT INTO Order_Details VALUES
(1001, 1, 2),
(1001, 3, 1),
(1002, 2, 1),
(1002, 5, 2),
(1003, 7, 1),
(1003, 1, 1),
(1004, 3, 2),
(1004, 8, 1),
(1005, 1, 3),
(1005, 6, 1);

INSERT INTO Payment VALUES
(1, 1001, 'Cash', 'Paid'),
(2, 1002, 'Card', 'Paid'),
(3, 1003, 'Mobile Banking', 'Pending'),
(4, 1004, 'Cash', 'Paid'),
(5, 1005, 'Card', 'Pending');

INSERT INTO Delivery VALUES
(1, 1001, 'Dhaka', 'Delivered'),
(2, 1002, 'Chattogram', 'Shipped'),
(3, 1003, 'Dhaka', 'Pending'),
(4, 1004, 'Dhaka', 'Delivered'),
(5, 1005, 'Rajshahi', 'Pending');
