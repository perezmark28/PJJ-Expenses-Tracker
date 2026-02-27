CREATE DATABASE pjj_tracker;
USE pjj_tracker;

CREATE TABLE expenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    amount DECIMAL(10,2),
    category ENUM(
        'Room Materials','Cleaning Supplies','Toiletries & Amenities',
        'Furniture & Fixtures','Appliances & Electronics',
        'Maintenance & Repair','Utilities (Electric/Water/Internet)',
        'Laundry','Food & Groceries','Transportation',
        'Marketing & Platform Fees','Other'
    ),
    expense_type ENUM('Daily','Monthly','One-time'),
    date DATE,
    payment_method ENUM('Cash','GCash','Maya','Credit Card','Debit Card','Bank Transfer'),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE revenues (
    id INT AUTO_INCREMENT PRIMARY KEY,
    guest_name VARCHAR(255),
    amount DECIMAL(10,2),
    check_in DATE,
    check_out DATE,
    platform ENUM('Airbnb','Booking.com','Direct','Other'),
    nights INT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);