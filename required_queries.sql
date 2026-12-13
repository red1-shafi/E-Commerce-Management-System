USE ecommerce_management;

-- 8. Retrieve all orders placed by a particular customer
SELECT Orders.Order_ID, Orders.Order_Date, Customer.Customer_Name
FROM Orders
JOIN Customer ON Orders.Customer_ID = Customer.Customer_ID
WHERE Customer.Customer_ID = 1;

-- 9. Calculate the total value of individual orders
SELECT Orders.Order_ID,
       SUM(Product.Price * Order_Details.Quantity) AS Total_Order_Value
FROM Orders
JOIN Order_Details ON Orders.Order_ID = Order_Details.Order_ID
JOIN Product ON Order_Details.Product_ID = Product.Product_ID
GROUP BY Orders.Order_ID;

-- 10. Identify best-selling products
SELECT Product.Product_Name,
       SUM(Order_Details.Quantity) AS Total_Sold
FROM Order_Details
JOIN Product ON Order_Details.Product_ID = Product.Product_ID
GROUP BY Product.Product_ID, Product.Product_Name
ORDER BY Total_Sold DESC;

-- 11. Generate category-wise product information
SELECT Category.Category_Name,
       Product.Product_Name,
       Product.Price,
       Product.Stock_Quantity
FROM Category
JOIN Product ON Category.Category_ID = Product.Category_ID
ORDER BY Category.Category_Name, Product.Product_Name;

-- 12. Identify customers with the highest total purchase amounts
SELECT Customer.Customer_Name,
       SUM(Product.Price * Order_Details.Quantity) AS Total_Purchase
FROM Customer
JOIN Orders ON Customer.Customer_ID = Orders.Customer_ID
JOIN Order_Details ON Orders.Order_ID = Order_Details.Order_ID
JOIN Product ON Order_Details.Product_ID = Product.Product_ID
GROUP BY Customer.Customer_ID, Customer.Customer_Name
ORDER BY Total_Purchase DESC;

-- Useful basic DQL examples
SELECT * FROM Customer;
SELECT * FROM Category;
SELECT * FROM Product;
SELECT DISTINCT Payment_Status FROM Payment;
SELECT Product_Name, Price FROM Product WHERE Price > 700;
SELECT Product_Name, Price FROM Product ORDER BY Price DESC;
SELECT Product_Name, Stock_Quantity FROM Product WHERE Stock_Quantity BETWEEN 15 AND 30;
