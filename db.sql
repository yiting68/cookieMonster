-- Creating the database
CREATE DATABASE IF NOT EXISTS cookiemonster CHARACTER SET utf8 COLLATE utf8_general_ci;

-- Using the database
USE cookiemonster;

-- Creating the product table
CREATE TABLE product (
	product_id INT(10) AUTO_INCREMENT PRIMARY KEY,
	product_name VARCHAR(50) NOT NULL,
	product_desc TEXT,
	product_price DECIMAL(10, 2) NOT NULL,
	product_image VARCHAR(255) NOT NULL
);

-- Inserting into product table
INSERT INTO product (product_name, product_desc, product_price, product_image) VALUES
('Signature Mix Butter Cookies','330g+- Flavour: Original Butter + Coffee + Callebaut Chocolate', 55,'../cookiemonster/images/Signature Mix Butter Cookie-1.jpg'),
('Nutty Cookies Set','Cookies 72g+- Pack Flavor', 40,'../cookiemonster/images/Nutty Cookies Set.jpg'),
('Cranberry Cheese Butter Cookies','Cookies 150g+- Pack Flavor',20 ,'../cookiemonster/images/Cranberry Cookie.jpg'),
('Handcrafted Butter Cookies Gift Box','620g+- 18 Pcs x Handcrafted Butter Cookies', 55,'../cookiemonster/images/Handcrafted Butter Cookies Gift Box - 18 Pcs.jpg'),
('Shortbread Cookies','250g+- served with newzealand berries', 25,'../cookiemonster/images/shortbread_cookies.jpg'),
('Peanut Butter Cookies','250g+- served with toasted peanut', 22,'../cookiemonster/images/peanut_butter_cookies.jpg'),
('Spritz Cookies','250g+- Seasonal series, served with apple and peach flavour', 30,'../cookiemonster/images/spritz_cookies.jpg'),
('Gingersnaps','250g+- mixture of ginger and lemon flavour', 22,'../cookiemonster/images/gingersnaps.jpg'),
('Whoopie Pies','350g+- served with marshmellow and chocolate', 30,'../cookiemonster/images/whoopie_pies.jpg');

CREATE TABLE Users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE discoveryCookies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    image_path VARCHAR(255) NOT NULL
);
INSERT INTO discoveryCookies (image_path) VALUES
('/images/discoveryCookie1.png'),
('/images/discoveryCookie2.jpg'),
('/images/discoveryCookie4.png');

CREATE TABLE contact_form (
    id INT(6) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    email VARCHAR(50) NOT NULL,
    message TEXT NOT NULL,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
