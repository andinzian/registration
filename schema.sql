/*CREATE TABLE Login*/
CREATE TABLE Login(customer_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL, 
Business_Name varchar(40), First_name varchar(20), Last_name varchar(20), 
Your_Role_at_the_Business varchar(50), Business_Email varchar(20), Business_Phone int, 
Srtreet_address varchar(10), Address_line_2 varchar(20), City varchar(15), 
State_or_province varchar(20), Postal_or_ZIP_code varchar(20),
 Business_Type varchar(50), Business_Website_or_Socal_Media_Link varchar(70),
  What_you_hope_from_the_subscription text, preferred_contract_method ENUM('email','phone'));

